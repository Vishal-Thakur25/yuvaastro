<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UserModel\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\UserModel\UserWallet;
use App\Models\UserModel\UserOrder;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Session\Session;

// for payment Response
use App\Components\Payment\CoingateResponse;
use App\Components\Payment\PaytmResponse;
use App\Components\Payment\PaystackResponse;
use App\Components\Payment\StripeResponse;
use App\Components\Payment\RazorpayResponse;
use App\Components\Payment\InstamojoResponse;
use App\Components\Payment\IyzicoResponse;
use App\Components\Payment\PaypalIpnResponse;
use App\Components\Payment\MercadopagoResponse;
use App\Components\Payment\PayUmoneyResponse;
use App\Components\Payment\MollieResponse;
use App\Components\Payment\RavepayResponse;
use App\Components\Payment\PagseguroResponse;
// use App\Models\Course;
// use App\Models\CourseOrder;
use App\Models\UserModel\User;
use App\Models\UserModel\AstromallProduct;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Http;
use App\Models\PujaOrder;
use App\Models\GroupPuja;
use App\Models\Puja;
use App\Models\Pujapackage;

class PaymentController extends Controller
{

   public function payment(Request $req)
   {
      $payment = Payment::where('payment.id', $req->payid)
         ->where('payment.paymentStatus', 'pending')
         ->first();

      if (!$payment) {
         dd("Invalid Payment Id");
      }

      $user = null;
      if ($payment->userId) {
         $user = Payment::where('payment.id', $req->payid)
            ->join('users', 'users.id', 'payment.userId')
            ->select('payment.*', 'payment.amount as rechargeAmount', 'users.id as userId', 'users.name', 'users.email', 'users.contactNo', 'users.countryCode')
            ->first();
      } else {
         // Guest user - likely a donation
         $orderInfo = $payment->payment_order_info;
         if (is_string($orderInfo)) {
            $orderInfo = json_decode($orderInfo, true);
         }

         if (isset($orderInfo['donation_id'])) {
            $donation = \App\Models\Donation::find($orderInfo['donation_id']);
            if ($donation) {
               $payment->rechargeAmount = $payment->amount;
               $payment->userId = null;
               $payment->name = $donation->guest_name;
               $payment->email = $donation->guest_email;
               $payment->contactNo = $donation->guest_mobile;
               $payment->countryCode = "+91"; // Default for guest or handle differently if needed
               $user = $payment;
            }
         }
      }

      if ($user) {
         $session = new Session();
         $session->set('pay_id', $req->payid);
         return view('payment.payment', compact('user'));
      } else {
         dd("Invalid Payment Id or User/Order Record Missing");
      }
   }

   public function paymentprocess()
   {

    return view('payment.payment-process');
   }


   public function paymentsresponse(Request $request)
   {

      $requestData = $_REQUEST;
      $payload = @file_get_contents('php://input');

      // Get Config Data
      $configData = configItem();


      if (isset($requestData['payment_source']) && $requestData['payment_source']=='payu'){
         $requestData['order_id']=$requestData['txnid'];
         $payUmoneyResponse = new PayUmoneyResponse();
         $payUmoneyResponseData = $payUmoneyResponse->getPayUmoneyPaymentResponse($requestData);

         [$requestData['udf5'],$pay_id] = explode('`',$requestData['udf5']);
         // dd($payUmoneyResponseData);
         session(['pay_id' => $pay_id]);

         if ($payUmoneyResponseData['status'] == 'success') {
            $paymentResponseData = [
                  'status'    => true,
                  'order_id'  => $payUmoneyResponseData['raw_Data'],
                  'rawData'   => $payUmoneyResponseData['raw_Data'],
                  'data'      => $this->preparePaymentData($payUmoneyResponseData['order_id'], $payUmoneyResponseData['amount'], $payUmoneyResponseData['txn_id'], 'payumoney')
            ];
         } elseif ($payUmoneyResponseData['status'] == 'failed') {
            $paymentResponseData = [
                  'status'    => false,
                  'order_id'  => '',
                  'rawData'   => $payUmoneyResponseData['raw_Data'],
                  'data'      => $this->preparePaymentData($payUmoneyResponseData['order_id'], $payUmoneyResponseData['amount'], $payUmoneyResponseData['txn_id'], 'payumoney')
            ];
         }

         return redirect()->to($this->payment_Response($paymentResponseData));
      }

      // Get Request Data when payment success or failed
      // $requestData = $_REQUEST;
      // $payload = @file_get_contents('php://input');
         if (isset($requestData['paymentOption'])) {
             if ($requestData['paymentOption'] == 'phonepe') {
                 // Get PhonePe credentials from database
                 $phonepeMerchantId = DB::table('systemflag')
                     ->where('name', 'phonepeMerchantId')
                     ->select('value')
                     ->first();

                 $phonepeClientId = DB::table('systemflag')
                     ->where('name', 'phonepeMerchantUserId')
                     ->select('value')
                     ->first();

                 $phonepeClientSecret = DB::table('systemflag')
                     ->where('name', 'phonepeSaltKey')
                     ->select('value')
                     ->first();

                 $clientId = $phonepeClientId->value ?? '';
                 $clientSecret = $phonepeClientSecret->value ?? '';
                 $merchantId = $phonepeMerchantId->value ?? '';

                 // Get gateway configuration for test mode check
                 $configItem = $configData['payments']['gateway_configuration']['phonepe'] ?? [];
                 $isTestMode = $configItem['testMode'] ?? true;

                 // Step 1: Get Access Token
                 $authUrl = $isTestMode 
                     ? "https://api-preprod.phonepe.com/apis/identity-manager/v1/oauth/token" 
                     : "https://api.phonepe.com/apis/identity-manager/v1/oauth/token";

                 $authResponse = Http::asForm()->withHeaders([
                     'Accept' => 'application/json'
                 ])->post($authUrl, [
                     'client_id' => $clientId,
                     'client_secret' => $clientSecret,
                     'grant_type' => 'client_credentials',
                     'client_version' => '1'
                 ]);

                 if (!$authResponse->successful()) {
                     $errorResponse = $authResponse->json();
                     error_log("PhonePe Auth Error: " . json_encode($errorResponse));
                     echo "Failed to authenticate with PhonePe. Error: " . ($errorResponse['message'] ?? 'Unknown error');
                     return;
                 }

                 $authData = $authResponse->json();
                 $accessToken = $authData['access_token'] ?? null;

                 if (!$accessToken) {
                     echo "Failed to get access token from PhonePe";
                     return;
                 }

                 // Step 2: Check Payment Status using V2 Checkout API
                 $orderId = session('phonepe_merchant_order_id');

                 if (!$orderId) {
                     echo "No transaction ID provided";
                     return;
                 }

                 // PhonePe V2 Status Check URL
                 $phonePeStatusUrl = $isTestMode 
                     ? "https://api-preprod.phonepe.com/apis/pg-sandbox/checkout/v2/order/{$orderId}/status"
                     : "https://api.phonepe.com/apis/pg/checkout/v2/order/{$orderId}/status";
          
                 $statusResponse = Http::withHeaders([
                     'Authorization' => 'O-Bearer ' . $accessToken,
                     'Accept' => 'application/json'
                 ])->get($phonePeStatusUrl);

                 if ($statusResponse->successful()) {
                     $api_response = $statusResponse->json();

                     if (isset($api_response['state']) && $api_response['state'] == 'COMPLETED') {
                         $paymentResponseData = [
                             'status' => true,
                             'data' => $this->preparePaymentData(
                                 $api_response['orderId'] ?? $orderId,
                                 ($api_response['amount'] ?? 0) / 100,
                                 $api_response['paymentDetails'][0]['transactionId'] ?? $orderId,
                                 'phonepe'
                             )
                         ];
                         return redirect()->to($this->payment_Response($paymentResponseData));
                     } else {
                         $paymentResponseData = [
                             'status'   => false,
                             'rawData'   => $requestData,
                             'data'     => $this->preparePaymentData($api_response['orderId'] ?? $orderId, ($api_response['amount'] ?? 0) / 100, $api_response['paymentDetails'][0]['transactionId'] ?? $orderId, 'phonepe')
                         ];
                         return redirect()->to($this->payment_Response($paymentResponseData));
                     }
                 } else {
                     echo "Failed to check payment status. Status: " . $statusResponse->status();
                     return;
                 }
             } elseif ($requestData['paymentOption'] == 'zwitch') {
                 // Handle Zwitch response
                 $zwitchStatus = $requestData['status'] ?? 'failed';
                 $paymentId = $requestData['payment_id'] ?? null;
                 $orderId = $requestData['order_id'] ?? 'N/A';
                 $amount = $requestData['amount'] ?? 0;

                 if ($zwitchStatus == 'success' && $paymentId) {
                     // Verify payment on server side
                     $zwitchService = new \App\Service\ZwitchService();
                     $verifyResponse = $zwitchService->verifyZwitchPayment($paymentId);

                     if ($verifyResponse['status'] == 'success') {
                         $paymentResponseData = [
                             'status' => true,
                             'data' => $this->preparePaymentData(
                                 $orderId,
                                 $amount,
                                 $paymentId,
                                 'zwitch'
                             )
                         ];
                     } else {
                         // Verification failed
                         $paymentResponseData = [
                             'status' => false,
                             'rawData' => $requestData,
                             'data' => $this->preparePaymentData($orderId, $amount, $paymentId, 'zwitch')
                         ];
                     }
                 } else {
                     // Status not success
                     $paymentResponseData = [
                         'status' => false,
                         'rawData' => $requestData,
                         'data' => $this->preparePaymentData($orderId, $amount, $paymentId ?? 'N/A', 'zwitch')
                     ];
                 }
                 return redirect()->to($this->payment_Response($paymentResponseData));
             }
         }




      if ($requestData['paymentOption'] == 'coingate') {
         if ($requestData['status'] == 'success') {
            // Create payment success response data.
            $paymentResponseData = [
                  'status'   => true
            ];
            // Send data to payment response.
            return redirect()->to($this->payment_Response($paymentResponseData));
         } else if ($requestData['status'] == 'cancel') {
            // Create payment failed response data.
            $paymentResponseData = [
                  'status'   => false
            ];
            // Send data to payment response function
            return redirect()->to($this->payment_Response($paymentResponseData));
         }
      } else if ($requestData['paymentOption'] == 'coingate' && !empty($payload)) {

         if (isset($payload['status']) && $payload['status'] == 'paid') {
            // Then create a data for success paypal data
            $paymentResponseData = [
                  'status'    => true,
                  'rawData'   => (array) $payload,
                  'data'     => $this->preparePaymentData($payload['order_id'], $payload['price_amount'], $payload['id'], 'coingate')
            ];
            // Send data to payment response function for further process
            return redirect()->to($this->payment_Response($paymentResponseData));

         }else{
            $paymentResponseData = [
                  'status'    => $payload['status'],
                  'rawData'   => (array) $payload,
                  'data'     => $this->preparePaymentData($payload['order_id'], $payload['price_amount'], $payload['id'], 'coingate')
            ];
            // Send data to payment response function for further process
            return redirect()->to($this->payment_Response($paymentResponseData));
         }
      }



      // Check payment Method is paytm
      if ($requestData['paymentOption'] == 'paytm') {
         // Get Payment Response instance
         $paytmResponse  = new PaytmResponse();

         // Fetch payment data using payment response instance
         $paytmData = $paytmResponse->getPaytmPaymentData($requestData);

         // Check if payment status is success
         if ($paytmData['STATUS'] == 'TXN_SUCCESS') {
            // Create payment success response data.
            $paymentResponseData = [
                  'status'   => true,
                  'rawData'  => $paytmData,
                  'data'     => $this->preparePaymentData($paytmData['ORDERID'], $paytmData['TXNAMOUNT'], $paytmData['TXNID'], 'paytm')
            ];
            // Send data to payment response.
            return redirect()->to($this->payment_Response($paymentResponseData));
         } else {
            // Create payment failed response data.
            $paymentResponseData = [
                  'status'   => false,
                  'rawData'  => $paytmData,
                  'data'     => $this->preparePaymentData($paytmData['ORDERID'], $paytmData['TXNAMOUNT'], $paytmData['TXNID'], 'paytm')
            ];
            // Send data to payment response function
            return redirect()->to($this->payment_Response($paymentResponseData));
         }
         // Check payment method is instamojo
      } elseif ($requestData['paymentOption'] == 'instamojo') {
         // Check if payment successfully procced
         if ($requestData['payment_status'] == "Credit") {
            // Get Instance of instamojo response service
            $instamojoResponse  = new InstamojoResponse();

            // fetch payment data from instamojo response instance
            $instamojoData = $instamojoResponse->getInstamojoPaymentData($requestData);

            // Prepare data for payment response
            $paymentResponseData = [
                  'status'   => true,
                  'rawData'  => $instamojoData,
                  'data'     => $this->preparePaymentData($requestData['orderId'], $instamojoData['amount'], $instamojoData['payment_id'], 'instamojo')
            ];
            // Send data to payment response
            return redirect()->to($this->payment_Response($paymentResponseData));
            // Check if payment failed then send failed response
         } else {
            // Prepare data for failed response data
            $paymentResponseData = [
                  'status'   => false,
                  'rawData'  => $requestData,
                  'data'     => $this->preparePaymentData($requestData['orderId'], $instamojoData['amount'], null, 'instamojo')
            ];
            // Send data to payment response function
            return redirect()->to($this->payment_Response($paymentResponseData));
         }

         // Check if payment method is iyzico.
      } elseif ($requestData['paymentOption'] == 'iyzico') {
         // Check if payment status is success for iyzico.
         if ($requestData['status'] == 'success') {
            // Get iyzico response.
            $iyzicoResponse  = new IyzicoResponse();

            // fetch payment data using iyzico response instance.
            $iyzicoData = $iyzicoResponse->getIyzicoPaymentData($requestData);
            $rawResult = json_decode($iyzicoData->getRawResult(), true);

            // Check if iyzico payment data is success
            // Then create a array for success data
            if ($iyzicoData->getStatus() == 'success') {
                  $paymentResponseData = [
                     'status'   => true,
                     'rawData'  => (array) $iyzicoData,
                     'data'     => $this->preparePaymentData($requestData['orderId'], $rawResult['price'], $rawResult['conversationId'], 'iyzico')
                  ];
                  // Send data to payment response
                  return redirect()->to($this->payment_Response($paymentResponseData));
                  // If payment failed then create data for failed
            } else {
                  // Prepare failed payment data
                  $paymentResponseData = [
                     'status'   => false,
                     'rawData'  => (array) $iyzicoData,
                     'data'     => $this->preparePaymentData($requestData['orderId'], $rawResult['price'], $rawResult['conversationId'], 'iyzico')
                  ];
                  // Send data to payment response
                  return redirect()->to($this->payment_Response($paymentResponseData));
            }
            // Check before 3d payment process payment failed
         } else {
            // Prepare failed payment data
            $paymentResponseData = [
                  'status'   => false,
                  'rawData'  => $requestData,
                  'data'     => $this->preparePaymentData($requestData['orderId'], $rawResult['price'], null, 'iyzico')
            ];
            // Send data to process response
            return redirect()->to($this->payment_Response($paymentResponseData));
         }

         // Check Paypal payment process
      }  elseif ($requestData['paymentOption'] == 'paypal') {



        //   dd($request->all());

        //  // Get instance of paypal
        //  $paypalIpnResponse  = new PaypalIpnResponse();

        //  // fetch paypal payment data
        //  $paypalIpnData = $paypalIpnResponse->getPaypalPaymentData();
        //  $rawData = json_decode($paypalIpnData, true);


          if (!isset($requestData['payment_status'])) {
              return redirect()->route("front.home");
          }

        $rawData = $requestData;

        $datapp = json_encode($rawData);
        if(isset($rawData['custom'])){
             $custom = json_decode($rawData['custom'],true);
        }


         // Note : IPN and redirects will come here
         // Check if payment status exist and it is success
         if (isset($requestData['payment_status']) and $requestData['payment_status'] == "Completed") {
            // Then create a data for success paypal data
            $paymentResponseData = [
                  'status'    => true,
                  'rawData'   => (array) $datapp,
                  'data'     => $this->preparePaymentData($rawData['invoice'], $rawData['payment_gross'], $rawData['txn_id'], 'paypal',$custom['pay_id'])
            ];

            // Send data to payment response function for further process
            return redirect()->to($this->payment_Response($paymentResponseData));
            // Check if payment not successful
         } else {
            // Prepare payment failed data
            $paymentResponseData = [
                  'status'   => false,
                  'rawData'  => [],
                  'data'     => $this->preparePaymentData($rawData['invoice'], $rawData['payment_gross'], null, 'paypal',$custom['pay_id'])
            ];
            // Send data to payment response function for further process
            return redirect()->to($this->payment_Response($paymentResponseData));
         }

         // Check Paystack payment process
      } elseif ($requestData['paymentOption'] == 'paystack') {
         $requestData = json_decode($requestData['response'], true);

         // Check if status key exists and payment is successfully completed
         if (isset($requestData['status']) and $requestData['status'] == "success") {

            // Create data for payment success
            $paymentResponseData = [
                  'status'   => true,
                  'rawData'   => $requestData,
                  'data'     => $this->preparePaymentData($requestData['data']['reference'], $requestData['data']['amount'], $requestData['data']['reference'], 'paystack')
            ];
            // Send data to payment response for further process
            return redirect()->to($this->payment_Response($paymentResponseData));

            // If paystack payment is failed
         } else {

            // Prepare data for failed payment
            $paymentResponseData = [
                  'status'   => false,
                  'rawData'   => $requestData,
                  'data'     => $this->preparePaymentData($requestData['data']['reference'], $requestData['data']['amount'], $requestData['data']['reference'], 'paystack')
            ];
            // Send data to payment response to further process
            return redirect()->to($this->payment_Response($paymentResponseData));
         }

         // Check Stripe payment process
      } elseif ($requestData['paymentOption'] == 'stripe') {
         $stripeResponse = new StripeResponse();

         $stripeData = $stripeResponse->retrieveStripePaymentData($requestData['stripe_session_id']);

         // Check if payment charge status key exist in stripe data and it success
         if (isset($stripeData['status']) and $stripeData['status'] == "succeeded") {
            // Prepare data for success
            $paymentResponseData = [
                  'status'   => true,
                  'rawData'   => $stripeData,
                  'data'     => $this->preparePaymentData($requestData['orderId'], $stripeData->amount, $stripeData->charges->data[0]['balance_transaction'], 'stripe')
            ];

            // Check if stripe data is failed
         } else {
            // Prepare failed payment data
            $paymentResponseData = [
                  'status'   => false,
                  'rawData'   => $stripeData,
                  'data'     => $this->preparePaymentData($requestData['orderId'], $stripeData[0]->amount_total, null, 'stripe',$requestData['pay_id'])
            ];
         }

         // Send data to payment response for further process
         return redirect()->to($this->payment_Response($paymentResponseData));

         // Check Razorpay payment process
      } elseif ($requestData['paymentOption'] == 'razorpay') {

         $orderId = $requestData['orderId'];

         $requestData = json_decode($requestData['response'], true);

         // Check if razorpay status exist and status is success
         if (isset($requestData['status']) and $requestData['status'] == 'captured') {
            // prepare payment data
            $paymentResponseData = [
                  'status'   => true,
                  'rawData'   => $requestData,
                  'data'     => $this->preparePaymentData($orderId, $requestData['amount'], $requestData['id'], 'razorpay')
            ];
            // send data to payment response
            return redirect()->to($this->payment_Response($paymentResponseData));
            // razorpay status is failed
         } else {
            // prepare payment data for failed payment
            $paymentResponseData = [
                  'status'   => false,
                  'rawData'   => $requestData,
                  'data'     => $this->preparePaymentData($orderId, $requestData['amount'], $requestData['id'], 'razorpay')
            ];
            // send data to payment response
            return redirect()->to($this->payment_Response($paymentResponseData));
         }
      } elseif ($requestData['paymentOption'] == 'authorize-net') {
         $orderId = $requestData['order_id'];

         $requestData = json_decode($requestData['response'], true);

         // Check if razorpay status exist and status is success
         if (isset($requestData['status']) and $requestData['status'] == 'success') {
            // prepare payment data
            $paymentResponseData = [
                  'status'   => true,
                  'rawData'   => $requestData,
                  'data'     => $this->preparePaymentData($orderId, $requestData['amount'], $requestData['transaction_id'], 'authorize-net')
            ];
            // send data to payment response
            return redirect()->to($this->payment_Response($paymentResponseData));
            // razorpay status is failed
         } else {
            // prepare payment data for failed payment
            $paymentResponseData = [
                  'status'   => false,
                  'rawData'   => $requestData,
                  'data'     => $this->preparePaymentData($orderId, $requestData['amount'], $requestData['transaction_id'], 'authorize-net')
            ];
            // send data to payment response
            return redirect()->to($this->payment_Response($paymentResponseData));
         }
      } elseif ($requestData['paymentOption'] == 'mercadopago') {
         if ($requestData['collection_status'] == 'approved') {
            $paymentResponseData = [
                  'status'   => true,
                  'rawData'   => $requestData,
                  'data'     => $this->preparePaymentData($requestData['order_id'], $requestData['amount'], $requestData['collection_id'], 'mercadopago')
            ];
         } elseif ($requestData['collection_status'] == 'pending') {
            $paymentResponseData = [
                  'status'   => 'pending',
                  'rawData'   => $requestData,
                  'data'     => $this->preparePaymentData($requestData['order_id'], $requestData['amount'], $requestData['collection_id'], 'mercadopago')
            ];
         } else {
            $paymentResponseData = [
                  'status'   => false,
                  'rawData'   => $requestData,
                  'data'     => $this->preparePaymentData($requestData['order_id'], $requestData['amount'], $requestData['collection_id'], 'mercadopago')
            ];
         }
         return redirect()->to($this->payment_Response($paymentResponseData));
      } elseif ($requestData['paymentOption'] == 'mercadopago-ipn') {
         $mercadopagoResponse = new MercadopagoResponse();
         $mercadopagoIpnData = $mercadopagoResponse->getMercadopagoPaymentData($requestData);

         // Ipn data recieved here are as following
         //$mercadopagoIpnData['status'] = 'total_paid or not_paid';
         //$mercadopagoIpnData['message'] = 'Message';
         //$mercadopagoIpnData['raw_data'] = 'Raw Ipn Data';
      } elseif ($requestData['paymentOption'] == 'payumoney') {





         $payUmoneyResponse = new PayUmoneyResponse();
         $payUmoneyResponseData = $payUmoneyResponse->getPayUmoneyPaymentResponse($requestData);

         [$requestData['udf5'],$pay_id] = explode('`',$requestData['udf5']);

        session(['pay_id' => $pay_id]);

         if ($payUmoneyResponseData['status'] == 'success') {
            $paymentResponseData = [
                  'status'    => true,
                  'order_id'  => $payUmoneyResponseData['raw_Data'],
                  'rawData'   => $payUmoneyResponseData['raw_Data'],
                  'data'      => $this->preparePaymentData($payUmoneyResponseData['order_id'], $payUmoneyResponseData['amount'], $payUmoneyResponseData['txn_id'], 'payumoney')
            ];
         } elseif ($payUmoneyResponseData['status'] == 'failed') {
            $paymentResponseData = [
                  'status'    => false,
                  'order_id'  => '',
                  'rawData'   => $payUmoneyResponseData['raw_Data'],
                  'data'      => $this->preparePaymentData($payUmoneyResponseData['order_id'], $payUmoneyResponseData['amount'], $payUmoneyResponseData['txn_id'], 'payumoney')
            ];
         }

         return redirect()->to($this->payment_Response($paymentResponseData));
      } elseif ($requestData['paymentOption'] == 'mollie') {
         $paymentResponseData = [
            'status'    => true,
            'order_id'  => $requestData['order_id'],
            'rawData'   => $requestData,
            'data'      => $this->preparePaymentData($requestData['order_id'], $requestData['amount'], null, 'mollie')
         ];

         return redirect()->to($this->payment_Response($paymentResponseData));
      } elseif ($requestData['paymentOption'] == 'mollie-webhook') {
         $mollieResponse = new MollieResponse();
         $webhookData = $mollieResponse->retrieveMollieWebhookData($requestData);

         // mollie webhook data received here with following option
         // $webhookData['status']; - payment status (paid|open|pending|failed|expired|canceled|refund|chargeback)
         // $webhookData['raw_data']; - webhook all raw data
         // $webhookData['message']; - if payment failed then message

         // Check Ravepay payment process
      } elseif ($requestData['paymentOption'] == 'ravepay') {
         $requestData = json_decode($requestData['response'], true);

         //Check if status key exists and payment is successfully completed
         if (isset($requestData['body']['status']) and $requestData['body']['status'] == "success") {
            // Create data for payment success
            $paymentResponseData = [
                  'status'   => true,
                  'rawData'   => $requestData,
                  'data'     => $this->preparePaymentData($requestData['body']['data']['txref'], $requestData['body']['data']['amount'], $requestData['body']['data']['txid'], 'ravepay')
            ];
            // Send data to payment response for further process
            return redirect()->to($this->payment_Response($paymentResponseData));
            // If ravepay payment is failed
         } else {
            // Prepare data for failed payment
            $paymentResponseData = [
                  'status'   => false,
                  'rawData'   => $requestData,
                  'data'     => $this->preparePaymentData($requestData['body']['data']['txref'], $requestData['body']['data']['amount'], $requestData['body']['data']['txid'], 'ravepay')
            ];
            // Send data to payment response to further process
            return redirect()->to($this->payment_Response($paymentResponseData));
         }

         // Check Pagseguro payment process
      } elseif ($requestData['paymentOption'] == 'pagseguro') {
         // Get Payment Response instance
         $pagseguroResponse  = new PagseguroResponse();

         // Fetch payment data using payment response instance
         $pagseguroData = $pagseguroResponse->fetchTransactionByRefrenceId($requestData['reference_id']);

         //handling errors
         if (isset($pagseguroData['status']) and $pagseguroData['status'] == 'error') {
            //throw exception when generate errors
            throw new Exception($pagseguroData['message']);
         }

         //transaction status
         //1 - Awaiting payment, 2 - In analysis, 3 - Pay, 4 - Available, 5 - In dispute,
         //6 - Returned, 7 - Canceled
         $txnStatus = $pagseguroData['responseData']->getTransactions()[0]->getStatus();

         //collect transaction code
         $transactionCode = $pagseguroData['responseData']->getTransactions()[0]->getCode();

         // Fetch transaction data by transaction code
         $transactionData = $pagseguroResponse->fetchTransactionByTxnCode($transactionCode);

         // Check if payment status is success
         if ($transactionData['status'] == 'success' and $txnStatus == 3 and $transactionData['responseData']->getReference() == $requestData['reference_id']) {
            // Create payment success response data.
            $paymentResponseData = [
                  'status'   => true,
                  'rawData'  => $transactionData['responseData'],
                  'data'     => $this->preparePaymentData(
                     $transactionData['responseData']->getReference(),
                     $transactionData['responseData']->getGrossAmount(),
                     $transactionData['responseData']->getCode(),
                     'pagseguro'
                  )
            ];
            // Send data to payment response.
            return redirect()->to($this->payment_Response($paymentResponseData));
         } else {
            // Create payment failed response data.
            $paymentResponseData = [
                  'status'   => false,
                  'rawData'  => $paytmData,
                  'data'     => $this->preparePaymentData(
                     $transactionData['responseData']->getReference(),
                     $transactionData['responseData']->getGrossAmount(),
                     $transactionData['responseData']->getCode(),
                     'pagseguro'
                  )
            ];
            // Send data to payment response function
            return redirect()->to($this->payment_Response($paymentResponseData));
         }
      } else if ($requestData['paymentOption'] == 'paypal-checkout') {

         $rawData = json_decode($requestData['response'], true);
         $amount = $rawData['purchase_units'][0]['payments']['captures'][0]['amount']['value'];

         // Check if payment status exist and it is success
         if (isset($rawData['status']) and $rawData['status'] == "COMPLETED") {
            // Then create a data for success paypal data
            $paymentResponseData = [
                  'status'    => true,
                  'rawData'   => (array) $requestData,
                  'data'     => $this->preparePaymentData($requestData['orderId'], $amount, $rawData['id'], 'paypal-checkout')
            ];
            // Send data to payment response function for further process
            return redirect()->to($this->payment_Response($paymentResponseData));
            // Check if payment not successful
         } else {
            // Prepare payment failed data
            $paymentResponseData = [
                  'status'   => false,
                  'rawData'  => [],
                  'data'     => $this->preparePaymentData($requestData['orderId'], $amount, null, 'paypal-checkout')
            ];
            // Send data to payment response function for further process
            return redirect()->to($this->payment_Response($paymentResponseData));
            // return redirect()->to($this->payment_Response($paymentResponseData));
         }
      } else if ($requestData['paymentOption'] == 'zwitch') {
         // Zwitch (Open.money) callback handling
         // Status can be 'captured', 'success', 'failed', etc.
         if (isset($requestData['status']) && ($requestData['status'] == 'captured' || $requestData['status'] == 'success')) {
            $paymentResponseData = [
                  'status'   => true,
                  'rawData'  => $requestData,
                  'data'     => $this->preparePaymentData($requestData['order_id'] ?? '', $requestData['amount'] ?? 0, $requestData['payment_id'] ?? '', 'zwitch', $requestData['pay_id'] ?? 0)
            ];
            return redirect()->to($this->payment_Response($paymentResponseData));
         } else {
            $paymentResponseData = [
                  'status'   => false,
                  'rawData'  => $requestData,
                  'data'     => $this->preparePaymentData($requestData['order_id'] ?? '', $requestData['amount'] ?? 0, $requestData['payment_id'] ?? '', 'zwitch', $requestData['pay_id'] ?? 0)
            ];
            return redirect()->to($this->payment_Response($paymentResponseData));
         }
      }


   //  return view('payment.payment-response',compact('requestData','payload'));
   }


   /*
 * This payment used for get Success / Failed data for any payment method.
 *
 * @param array $paymentResponseData - contains : status and rawData
 *
 */


 public function payment_Response($paymentResponseData)
 {

    // $session = new Session();
    // $pay_id = $session->get('pay_id');
    $pay_id = $paymentResponseData['data']['pay_id'];

     // payment status success
     if ($paymentResponseData['status'] === true) {
         // Show payment success page or do whatever you want, like send email, notify to user etc

      if (empty($pay_id) || $pay_id === 'undefined') {
         $payment = Payment::where('payment.orderId', $paymentResponseData['data']['order_id'])
            ->leftJoin('users', 'users.id', 'payment.userId')
            ->select('payment.*', 'users.id as userId', 'users.name', 'users.email', 'users.contactNo')
            ->where('payment.paymentStatus', 'pending')
            ->first();
      } else {
         $payment = Payment::where('payment.id', $pay_id)
            ->leftJoin('users', 'users.id', 'payment.userId')
            ->select('payment.*', 'users.id as userId', 'users.name', 'users.email', 'users.contactNo')
            ->where('payment.paymentStatus', 'pending')
            ->first();
      }

      if (!$payment) {
         return redirect()->route('front.home')->with('error', 'Payment record not found.');
      }

      if ($payment->userId) {
         $user_country = User::where('id', $payment->userId)->where('countryCode', '+91')->first();
         $user = \App\Models\User::find($payment->userId);

         if ($user) {
            // Log the user in and set the token for authcheck()
            $logtoken = \Tymon\JWTAuth\Facades\JWTAuth::fromUser($user);
             session(['token' => $logtoken]);
          }
       }
       
       session()->forget('phonepe_merchant_order_id');
      $inr_usd_conv_rate = DB::table('systemflag')->where('name', 'UsdtoInr')->select('value')->first();

       if ($payment) {
          $payment->update([
             'paymentMode' => $paymentResponseData['data']['payment_gateway'],
             'paymentReference' =>  $paymentResponseData['data']['payment_reference_id'],
             'paymentStatus' => 'success',
            'orderId' => $paymentResponseData['data']['order_id'],
          ]);

          // If it's a donation, update the donation record and skip wallet credit
          if ($payment->payment_for == 'donation') {
              $orderInfo = $payment->payment_order_info;
              if (is_string($orderInfo)) {
                  $orderInfo = json_decode($orderInfo, true);
              }
              
              if (isset($orderInfo['donation_id'])) {
                  \App\Models\Donation::where('id', $orderInfo['donation_id'])->update([
                      'status' => 'success',
                      'payment_method' => $paymentResponseData['data']['payment_gateway'],
                      'transaction_id' => $paymentResponseData['data']['payment_reference_id']
                  ]);
              }
          } else {
              $gst_percent = DB::table('systemflag')->where('name', 'Gst')->first();
              $original_amount = $payment->amount / (1 + ($gst_percent->value / 100));
              $gst_amount = $original_amount * ($gst_percent->value / 100);

              $userWallet = UserWallet::query()
                  ->where('userId', '=', $payment->userId)
                  ->get();
              if ($userWallet && count($userWallet) > 0) {
                  $userWallet[0]->amount = $userWallet[0]->amount + $payment->amount + $payment->cashback_amount - $gst_amount;
                  $userWallet[0]->update();
              } else {
                  $wallet = UserWallet::create([
                      'userId' => $payment->userId,
                      'amount' => $payment->amount + $payment->cashback_amount - $gst_amount,
                      'createdBy' => $payment->userId,
                      'modifiedBy' => $payment->userId,
                  ]);
              }

              $transaction = array(
                  'userId' => $payment->userId,
                  'amount' => $payment->cashback_amount,
                  'isCredit' => true,
                  "transactionType" => 'Cashback',
                  'created_at' => Carbon::now(),
                  'updated_at' => Carbon::now(),
                  'inr_usd_conversion_rate' => $inr_usd_conv_rate->value,
              );
              if ($payment->cashback_amount != null) {
                  DB::table('wallettransaction')->insert($transaction);
              }
          }

           session()->forget('pay_id');
           session()->forget('phonepe_merchant_order_id');
        }
          return getAppUrl('payment-success');

     } elseif ($paymentResponseData['status'] === 'pending') {
         // Show payment pending page or do whatever you want, like send email, notify to user etc
         return getAppUrl('payment-pending');
     } else {
         // Show payment error page or do whatever you want, like send email, notify to user etc
         $payment = Payment::where('payment.id',$pay_id)
         ->join('users','users.id','payment.userId')
         ->select('payment.*','users.id as userId','users.name','users.email','users.contactNo')
         ->where('payment.paymentStatus','pending')
         ->first();

         $user = \App\Models\User::find($payment->userId);

         // Log the user in using JWT
         $logtoken=\Illuminate\Support\Facades\Auth::guard('api')->login($user);
         $session = new Session();
           $token = $session->set('token',$logtoken);

         if ($payment) {
            $payment->update([
               'paymentMode' => $paymentResponseData['data']['payment_gateway'],
               'paymentReference' =>  $paymentResponseData['data']['payment_reference_id'],
               'paymentStatus' => 'failed',
               'orderId' => $paymentResponseData['data']['order_id'],
            ]);

            }
            $session = new Session();
          $session->remove('pay_id');
          $session->remove('phonepe_merchant_order_id');
         return getAppUrl('payment-failed');
     }
 }

/*
* Prepare Payment Data.
*
* @param array $paymentData
*
*/
public function preparePaymentData($orderId, $amount, $txnId, $paymentGateway,$pay_id=0)
{

    if($pay_id==0)
    {
         $pay_id = session('pay_id');
    }

   return [
      'order_id'              => $orderId,
      'amount'                => $amount,
      'payment_reference_id'  => $txnId,
      'payment_gateway'        => $paymentGateway,
      'pay_id'        => $pay_id
   ];
}


   public function paymentpending()
   {
    return view('payment.payment-pending');
   }

   public function paymentfailed()
   {
      $user = authcheck();
      if (!$user) {
          return redirect()->route('front.home');
      }

      $payment = Payment::where('userId',$user['id'])
         ->where('payment_for','topupchat')->latest()->first();

      $paymentcall = Payment::where('userId',$user['id'])
      ->where('payment_for','topupcall')->latest()->first();

      return view('payment.payment-failed',compact('payment','paymentcall'));
   }

   public function paymentsuccess(Request $req)
   {
         $user = authcheck();
         if (!$user) {
             return redirect()->route('front.home');
         }

         $payment = Payment::where('userId',$user['id'])
         ->where('payment_for','topupchat')->latest()->first();

         if($payment && $payment->chatId){
            $addchatminute = Http::withoutVerifying()->post(url('/') . '/api/updatechatMinute', [
               'chat_duration' => $payment->durationchat,
               'chatId' => $payment->chatId,
               ])->json();
         }

         $paymentcall = Payment::where('userId',$user['id'])
         ->where('payment_for','topupcall')->latest()->first();

         if($paymentcall && $paymentcall->callId){
            $addchatminute = Http::withoutVerifying()->post(url('/') . '/api/updatecallMinute', [
               'call_duration' => $paymentcall->durationcall,
               'callId' => $paymentcall->callId,
               ])->json();
         }

         $pendingAstromallOrder = $this->completePendingAstromallCheckoutFromSession();
         $pendingPujaOrder = $this->completePendingPujaCheckoutFromSession();
         $isGroupPuja = $pendingPujaOrder['isGroup'] ?? false;
         
         $lastPayment = Payment::where('userId', $user['id'])->latest()->first();
         if ($lastPayment && $lastPayment->payment_for == 'donation') {
             $redirectUrl = route('front.myDonations');
         } elseif ($pendingPujaOrder['success']) {
             $redirectUrl = route('front.getMypujalist');
         } else {
             $redirectUrl = $pendingAstromallOrder['success']
                ? route('front.myOrders')
                : (astroauthcheck() ? route('front.getAstrologerWallet') : route('front.getMyWallet'));
         }

         return view('payment.payment-success', compact('payment', 'paymentcall', 'redirectUrl', 'pendingAstromallOrder', 'pendingPujaOrder', 'isGroupPuja'));
   }

   private function completePendingAstromallCheckoutFromSession(): array
   {
      $pendingCheckout = session('pending_astromall_checkout');

      if (!$pendingCheckout || !authcheck()) {
         return ['success' => false];
      }

      if ((int) $pendingCheckout['userId'] !== (int) authcheck()['id']) {
         return ['success' => false];
      }

      try {
         $result = DB::transaction(function () use ($pendingCheckout) {
            $userId = (int) $pendingCheckout['userId'];
            $user = User::findOrFail($userId);

            $inrUsdRate = DB::table('systemflag')->where('name', 'UsdtoInr')->select('value')->first();
            $product = AstromallProduct::findOrFail((int) $pendingCheckout['productId']);
            $quantity = max(1, (int) ($pendingCheckout['quantity'] ?? 1));
            $deals = $product->quantity_deals ?? [];
            if (is_string($deals)) {
               $deals = json_decode($deals, true) ?? [];
            }
            $matchedDeal = collect(is_array($deals) ? $deals : [])->first(function ($deal) use ($quantity) {
               return (int) ($deal['quantity'] ?? 0) === $quantity;
            });
            $discountPercent = (float) ($matchedDeal['discount'] ?? 0);
            $payableAmount = (float) $product->getRawOriginal('amount');
            $totalPayable = round($payableAmount * $quantity * (1 - ($discountPercent / 100)), 2);

            // Coupon Logic
            $couponCode = $pendingCheckout['coupon_code'] ?? null;
            $couponDiscount = (float) ($pendingCheckout['coupon_discount_amount'] ?? 0);
            $couponAstrologerId = $pendingCheckout['coupon_astrologer_id'] ?? null;

            if ($couponCode && $couponDiscount > 0) {
               $totalPayable = $totalPayable - $couponDiscount;
            }

            $wallet = DB::table('user_wallets')->where('userId', $userId)->first();
            if (!$wallet || (float) $wallet->amount < $totalPayable) {
               throw new Exception('Wallet balance is still insufficient after payment.');
            }

            $recommendation = DB::table('product_recommends')
               ->where('userId', $userId)
               ->where('productId', $pendingCheckout['productId'])
               ->where('recommDateTime', '>=', Carbon::now()->subDay())
               ->latest()
               ->first();

            $order = new UserOrder([
               'userId' => $userId,
               'productCategoryId' => $pendingCheckout['productCategoryId'],
               'productId' => $pendingCheckout['productId'],
               'orderAddressId' => $pendingCheckout['orderAddressId'],
               'pro_recommend_id' => $recommendation ? $recommendation->id : null,
               'payableAmount' => $payableAmount,
               'orderType' => 'astromall',
               'gstPercent' => $pendingCheckout['gstPercent'] ?? null,
               'totalPayable' => $totalPayable,
               'paymentMethod' => 'wallet',
               'orderStatus' => 'Pending',
               'inr_usd_conversion_rate' => $inrUsdRate->value ?? 1,
               'coupon_code' => $couponCode,
               'coupon_discount_amount' => $couponDiscount,
               'coupon_astrologer_id' => $couponAstrologerId,
            ]);
            $order->created_at = now();
            $order->updated_at = now();
            $order->save();

            DB::table('user_wallets')
               ->where('id', $wallet->id)
               ->update([
                  'amount' => (float) $wallet->amount - $totalPayable,
               ]);

            DB::table('wallettransaction')->insert([
               'userId' => $userId,
               'amount' => $totalPayable,
               'isCredit' => false,
               'transactionType' => 'astromallOrder',
               'orderId' => $order->id,
               'created_at' => Carbon::now(),
               'updated_at' => Carbon::now(),
               'inr_usd_conversion_rate' => $inrUsdRate->value ?? 1,
            ]);

            // Credit discount to astrologer
            if ($couponDiscount > 0 && $couponAstrologerId) {
                $astro = DB::table('astrologers')->where('id', $couponAstrologerId)->first();
                if ($astro && $astro->userId) {
                    $astroWallet = DB::table('user_wallets')->where('userId', $astro->userId)->first();
                    if ($astroWallet) {
                        DB::table('user_wallets')->where('id', $astroWallet->id)->increment('amount', $couponDiscount);
                    } else {
                        DB::table('user_wallets')->insert([
                            'userId' => $astro->userId,
                            'amount' => $couponDiscount,
                            'createdBy' => $astro->userId,
                            'modifiedBy' => $astro->userId,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    // Add credit transaction for astrologer
                    DB::table('wallettransaction')->insert([
                        'userId' => $astro->userId,
                        'astrologerId' => $couponAstrologerId,
                        'amount' => $couponDiscount,
                        'isCredit' => true,
                        'transactionType' => 'couponDiscountCredit',
                        'orderId' => $order->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            return $order;
         });

         session()->forget('pending_astromall_checkout');

         return [
            'success' => true,
            'orderId' => $result->id,
         ];
      } catch (\Throwable $e) {
         return [
            'success' => false,
            'message' => $e->getMessage(),
         ];
      }
   }

   private function completePendingPujaCheckoutFromSession(): array
   {
      $pendingCheckout = session('pujaOrderRequest');

      if (!$pendingCheckout || !authcheck()) {
         return ['success' => false, 'isGroup' => false];
      }

      try {
         $result = DB::transaction(function () use ($pendingCheckout) {
            $user = authcheck();
            $id = $user['id'];

            $inr_usd_conv_rate = DB::table('systemflag')->where('name', 'UsdtoInr')->select('value')->first();
            $conversion_rate = $inr_usd_conv_rate ? $inr_usd_conv_rate->value : 1;
            $gstPercentage = DB::table('systemflag')->where('name', 'Gst')->value('value') ?? 0;

            $totalPayable = $pendingCheckout['totalPayable'];
            $payableAmount = $pendingCheckout['payableAmount'] ?? ($totalPayable / (1 + ($gstPercentage / 100)));
            $gstAmount = $pendingCheckout['gstAmount'] ?? ($totalPayable - $payableAmount);

            $wallet = DB::table('user_wallets')->where('userId', $id)->first();
            if (!$wallet || (float) $wallet->amount < $totalPayable) {
                throw new Exception('Wallet balance is still insufficient after payment.');
            }

            $order = PlacePujaOrder($pendingCheckout, $id);

            if ($order) {
               // Deduct from wallet
               DB::table('user_wallets')
                  ->where('id', $wallet->id)
                  ->update([
                     'amount' => (float) $wallet->amount - $totalPayable,
                  ]);

               $orderRequest = array(
                  'userId' => $id,
                  'orderType' => 'puja',
                  'puja_id' => $pendingCheckout['pujaId'] ?? 0,
                  'group_puja_id' => $pendingCheckout['group_puja_id'] ?? null,
                  'package_id' => $pendingCheckout['packageId'] ?? null,
                  'orderAddressId' => $pendingCheckout['orderAddressId'] ?? null,
                  'payableAmount' => $payableAmount,
                  'gstPercent' => $gstPercentage,
                  'totalPayable' => $totalPayable,
                  'orderStatus' => 'Complete',
                  'inr_usd_conversion_rate' => $conversion_rate,
                  'created_at' => Carbon::now(),
                  'updated_at' => Carbon::now(),
               );

               if (isset($pendingCheckout['coupon_code'])) {
                  $orderRequest['coupon_code'] = $pendingCheckout['coupon_code'];
                  $orderRequest['coupon_discount_amount'] = $pendingCheckout['coupon_discount_amount'] ?? 0;
                  $orderRequest['coupon_astrologer_id'] = $pendingCheckout['coupon_astrologer_id'] ?? null;
               }

               DB::Table('order_request')->insert($orderRequest);
               $Orderid = DB::getPdo()->lastInsertId();

               $transactionData = [
                  'userId' => $id,
                  'orderId' => $Orderid,
                  'amount' => $totalPayable,
                  'isCredit' => false,
                  'transactionType' => 'pujaOrder',
                  'created_at' => Carbon::now(),
                  'updated_at' => Carbon::now(),
                  'inr_usd_conversion_rate' => $conversion_rate,
               ];
               DB::table('wallettransaction')->insert($transactionData);

               return $order;
            }
            throw new Exception('Failed to place puja order');
         });

         session()->forget('pujaOrderRequest');

         return [
            'success' => true,
            'orderId' => $result->id,
            'isGroup' => isset($pendingCheckout['group_puja_id']) && $pendingCheckout['group_puja_id'] > 0,
         ];
      } catch (\Throwable $e) {
         return [
            'success' => false,
            'message' => $e->getMessage(),
            'isGroup' => isset($pendingCheckout['group_puja_id']) && $pendingCheckout['group_puja_id'] > 0,
         ];
      }
   }
}
