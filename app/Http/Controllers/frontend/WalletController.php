<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\AdminModel\SystemFlag;
use App\Models\UserModel\UserWallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Session\Session;
use App\Traits\InternalApiTrait;

class WalletController extends Controller
{
    use InternalApiTrait;

    public function getMyWallet(Request $request)
    {
        Artisan::call('cache:clear');

        if (!authcheck())
            return redirect()->route('front.home');

        $session = new Session();
        $token = $session->get('token');

        $getUserById = $this->getInternalUserById(authcheck()['id']);

        $getProfile = $this->getInternalProfile(authcheck()['id']);


        $getsystemflag = SystemFlag::all();
        $currency = $getsystemflag->where('name', 'currencySymbol')->first();
        $walletAmount = UserWallet::where('userId', authcheck()['id'])->value('amount') ?? 0;



        return view('frontend.pages.my-wallet', [
            'getUserById' => $getUserById,
            'getProfile' => $getProfile,
            'currency' => $currency,
            'walletAmount' => $walletAmount,

        ]);
    }

    public function walletRecharge(Request $request)
    {
        Artisan::call('cache:clear');

        if (!authcheck())
            return redirect()->route('front.home');

        $session = new Session();
        $token = $session->get('token');


        $getRechargeAmount = $this->getInternalRechargeAmount();
        $getsystemflag = SystemFlag::all();


        $gstvalue = $getsystemflag->where('name', 'Gst')->first();
        $currency = $getsystemflag->where('name', 'currencySymbol')->first();

        $getamount = collect($getRechargeAmount['recordList']);
        $selectedamount = $getamount->first();

        $getProfile = $this->getInternalProfile(authcheck()['id']);
        $walletAmount = UserWallet::where('userId', authcheck()['id'])->value('amount') ?? 0;


        return view('frontend.pages.wallet-recharge', [
            'getRechargeAmount' => $getRechargeAmount,
            'gstvalue' => $gstvalue,
            'currency' => $currency,
            'selectedamount' => $selectedamount,
            'getProfile' => $getProfile,
            'walletAmount' => $walletAmount,

        ]);
    }
}
