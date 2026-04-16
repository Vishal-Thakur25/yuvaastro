<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;

class DonationController extends Controller
{
    public function donationList()
    {
        $donationOptions = \App\Models\DonationOption::where('status', 1)->orderBy('display_order', 'asc')->get();
        return view('frontend.pages.donations', compact('donationOptions'));
    }

    public function donateNow(Request $request)
    {
        $amount = $request->amount;
        $gst_percent = DB::table('systemflag')->where('name', 'donation_gst_percentage')->value('value') ?? 0;
        
        $gst_amount = ($amount * $gst_percent) / 100;
        $total_amount = $amount + $gst_amount;

        $user = authcheck();
        
        if (!$user && !$request->guest_name) {
            return response()->json([
                'success' => false,
                'message' => 'Please login or provide your details to continue.'
            ]);
        }

        $userId = $user ? $user['id'] : null;
        
        // Create donation record
        $donation = Donation::create([
            'user_id' => $userId,
            'guest_name' => $request->guest_name,
            'guest_email' => $request->guest_email,
            'guest_mobile' => $request->guest_mobile,
            'is_public' => $request->is_public ?? 1,
            'amount' => $amount,
            'gst_percentage' => $gst_percent,
            'gst_amount' => $gst_amount,
            'total_amount' => $total_amount,
            'status' => 'pending'
        ]);
 
        // Create universal payment record for dynamic gateway selection
        $payment = \App\Models\UserModel\Payment::create([
            'userId' => $userId,
            'amount' => $total_amount,
            'paymentStatus' => 'pending',
            'payment_for' => 'donation',
            'createdBy' => $userId,
            'modifiedBy' => $userId,
            'payment_order_info' => ['donation_id' => $donation->id],
            'created_at' => now(),
            'updated_at' => now()
        ]);
 
        // Prepare user details for payment processing
        if ($userId) {
            $userRecord = \App\Models\UserModel\User::find($userId);
            $payerEmail = $userRecord->email;
            $payerName = $userRecord->name;
            $payerMobile = $userRecord->contactNo;
            $customerId = 'CUSTOMER' . $userRecord->id;
        } else {
            $payerEmail = $request->guest_email;
            $payerName = $request->guest_name;
            $payerMobile = $request->guest_mobile;
            $customerId = 'GUEST' . $donation->id;
        }

        $userDetails = [
            'amounts' => [
                'INR' => $payment->amount,
                'USD' => $payment->amount,
                'NGN' => $payment->amount,
                'TRY' => $payment->amount,
                'EUR' => $payment->amount,
                'BRL' => $payment->amount,
                'ZAR' => $payment->amount,
            ],
            'order_id' => 'ORDS' . uniqid(),
            'customer_id' => $customerId,
            'item_name' => 'Donation',
            'item_qty' => 1,
            'item_id' => 'DON' . $donation->id,
            'payer_email' => $payerEmail,
            'payer_name' => $payerName,
            'payer_mobile' => $payerMobile,
            'mobile_code' => '91',
            'mobile_number' => $payerMobile,
            'ip_address' => $request->ip(),
            'pay_id' => $payment->id,
            'amount' => $payment->amount // Added for flat access
        ];

        // Find active payment gateway to process directly
        $configData = configItem();
        $activeGateway = null;
        if (isset($configData['payments']['gateway_configuration'])) {
            $gateways = $configData['payments']['gateway_configuration'];
            // Priority to Zwitch if enabled, else first enabled one
            if (isset($gateways['zwitch']) && $gateways['zwitch']['enable']) {
                $activeGateway = 'zwitch';
            } else {
                foreach ($gateways as $key => $gw) {
                    if (isset($gw['enable']) && $gw['enable']) {
                        $activeGateway = $key;
                        break;
                    }
                }
            }
        }

        $zwitchData = null;
        if ($activeGateway === 'zwitch') {
            $zwitchService = new \App\Service\ZwitchService();
            $zwitchResponse = $zwitchService->processZwitchRequest([
                'amount' => $payment->amount,
                'pay_id' => $payment->id,
                'payer_email' => $payerEmail,
                'payer_name' => $payerName,
                'payer_mobile' => $payerMobile,
            ]);

            if (isset($zwitchResponse['status']) && $zwitchResponse['status'] === 'success') {
                $zwitchData = [
                    'payment_token' => $zwitchResponse['payment_token'],
                    'access_key' => $zwitchResponse['access_key'],
                    'order_id' => $zwitchResponse['order_id'],
                    'amount' => $zwitchResponse['amount'],
                    'pay_id' => $zwitchResponse['pay_id'],
                ];
            }
        }

        $redirectUrl = route('payment') . "?payid=" . $payment->id;
        if ($activeGateway) {
            $redirectUrl .= "&gateway=" . $activeGateway;
        }

        return response()->json([
            'success' => true,
            'donation_id' => $donation->id,
            'payment_id' => $payment->id,
            'userDetails' => $userDetails,
            'redirect' => $redirectUrl,
            'zwitch_data' => $zwitchData,
            'active_gateway' => $activeGateway
        ]);
    }

    public function myDonations()
    {
        $user = authcheck();
        if (!$user) {
            return redirect()->route('front.home');
        }

        $donations = Donation::where('user_id', $user->id)
            ->where('status', 'success')
            ->orderBy('created_at', 'desc')
            ->get();
        return view('frontend.pages.donated-transactions', compact('donations'));
    }

    public function donationSuccess(Request $request)
    {
        $donation = Donation::find($request->donation_id);
        if ($donation) {
            $donation->update([
                'status' => 'success',
                'payment_method' => 'Razorpay',
                'transaction_id' => $request->razorpay_payment_id
            ]);

            // Update Announcement Bar flags
            $displayName = 'Anonymous';
            if ($donation->is_public) {
                if ($donation->user_id) {
                    $user = \App\Models\UserModel\User::find($donation->user_id);
                    $displayName = $user ? $user->name : 'Anonymous';
                } else {
                    $displayName = $donation->guest_name ?: 'Anonymous';
                }
            }

            DB::table('systemflag')->where('name', 'donation_customer_name')->update(['value' => $displayName]);
            DB::table('systemflag')->where('name', 'donation_display_amount')->update(['value' => $donation->amount]);

            return response()->json(['success' => true, 'amount' => $donation->total_amount]);
        }
        return response()->json(['success' => false]);
    }
}
