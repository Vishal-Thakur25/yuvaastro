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
        
        // Create donation record
        $donation = Donation::create([
            'user_id' => $user['id'],
            'amount' => $amount,
            'gst_percentage' => $gst_percent,
            'gst_amount' => $gst_amount,
            'total_amount' => $total_amount,
            'status' => 'pending'
        ]);

        // Create universal payment record for dynamic gateway selection
        $payment = \App\Models\UserModel\Payment::create([
            'userId' => $user['id'],
            'amount' => $total_amount,
            'paymentStatus' => 'pending',
            'payment_for' => 'donation',
            'createdBy' => $user['id'],
            'modifiedBy' => $user['id'],
            'payment_order_info' => ['donation_id' => $donation->id],
            'created_at' => now(),
            'updated_at' => now()
        ]);

        // Prepare user details for payment processing
        $userRecord = \App\Models\UserModel\User::find($user['id']);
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
            'customer_id' => 'CUSTOMER' . $userRecord->id,
            'item_name' => 'Donation',
            'item_qty' => 1,
            'item_id' => 'DON' . $donation->id,
            'payer_email' => $userRecord->email,
            'payer_name' => $userRecord->name,
            'payer_mobile' => $userRecord->contactNo,
            'mobile_code' => '91',
            'mobile_number' => $userRecord->contactNo,
            'ip_address' => $request->ip(),
            'pay_id' => $payment->id,
            'amount' => $payment->amount // Added for flat access
        ];

        return response()->json([
            'success' => true,
            'donation_id' => $donation->id,
            'payment_id' => $payment->id,
            'userDetails' => $userDetails,
            'redirect' => route('payment') . "?payid=" . $payment->id
        ]);
    }

    public function myDonations()
    {
        $donations = Donation::where('user_id', authcheck()->id)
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
            $user = \App\Models\UserModel\User::find($donation->user_id);
            if ($user) {
                DB::table('systemflag')->where('name', 'donation_customer_name')->update(['value' => $user->name]);
                DB::table('systemflag')->where('name', 'donation_display_amount')->update(['value' => $donation->amount]);
            }

            return response()->json(['success' => true, 'amount' => $donation->total_amount]);
        }
        return response()->json(['success' => false]);
    }
}
