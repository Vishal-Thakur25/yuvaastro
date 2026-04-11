<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Session\Session;
use App\Models\UserModel\UserWallet;
use App\Traits\InternalApiTrait;

class AstrologerController extends Controller
{
    use InternalApiTrait;
    public function astrologerDetails(Request $request,$slug)
    {
        Artisan::call('cache:clear');
        // $astrologerId = $request->input('id');

        $session = new Session();
        $token = $session->get('token');

    	$userId='';
		if(authcheck()){
		$userId=authcheck()['id'];
		}

        $getAstrologerId = DB::table('astrologers')
            ->where('slug', $slug)
            ->where('isDelete', 0)
            ->first();

        if (!$getAstrologerId) {
            abort(404);
        }

        $astrologerId = $getAstrologerId->id;

        $getAstrologer = $this->getInternalAstrologerById($astrologerId, $userId);

        if (
            empty($getAstrologer['recordList']) ||
            empty($getAstrologer['recordList'][0])
        ) {
            abort(404);
        }


        $getIntakeForm = $this->getInternalIntakeForm($userId);

        $getfollower = DB::table('astrologer_followers')
                ->where('userId', '=', $userId)
                ->where('astrologerId', '=', $astrologerId)
                ->first();


        $session = DB::table('callrequest')
        ->where('userId', '=', $userId)
        ->where('astrologerId', '=', $astrologerId)
        ->where('callStatus', '=', 'Pending')
        ->get();
        $isCallSessionavailable = true;
        if ($session && count($session) > 0) {
            $isCallSessionavailable = false;
        }

        $session = DB::table('chatrequest')
        ->where('userId', '=', $userId)
        ->where('astrologerId', '=', $astrologerId)
        ->where('chatStatus', '=', 'Pending')
        ->get();
            $isChatSessionavailable = true;
            if ($session && count($session) > 0) {
                $isChatSessionavailable = false;
            }


        $getGift = $this->getInternalGifts();

        $getsystemflag = $this->getInternalSystemFlag();
        $getsystemflag = collect($getsystemflag['recordList']);
        $currency = $getsystemflag->where('name', 'currencySymbol')->first();
        $chatsection = $getsystemflag->where('name', 'Chatsection')->first();
        $callsection = $getsystemflag->where('name', 'Callsection')->first();


         $userWalletAmount = 0;
        if (authcheck()) {
            $userWalletAmount = UserWallet::where('userId', authcheck()->id)->value('amount') ?? 0;
        }
        return view('frontend.pages.astrologer-details', [
            'getAstrologer' => $getAstrologer,
            'getGift' => $getGift,
            'getIntakeForm' => $getIntakeForm,
            'isCallSessionavailable' => $isCallSessionavailable,
            'isChatSessionavailable' => $isChatSessionavailable,
            'currency' => $currency,
            'chatsection' => $chatsection,
            'callsection' => $callsection,
            'getfollower'=> $getfollower,
            'walletAmount' => $userWalletAmount

        ]);
    }

    public function getLiveAstro(Request $request)
    {
        Artisan::call('cache:clear');
        $userId = authcheck() ? authcheck()['id'] : null;
        $liveastro = $this->getInternalLiveAstrologer($userId);

        $now = \Carbon\Carbon::now();
        $schedules = DB::table('liveastro')
            ->join('astrologers', 'astrologers.id', '=', 'liveastro.astrologerId')
            ->where('liveastro.isActive', '=', false)
            ->where(function($query) use ($now) {
                $query->where('liveastro.schedule_live_date', '>', $now->toDateString())
                      ->orWhere(function($q) use ($now) {
                          $q->where('liveastro.schedule_live_date', '=', $now->toDateString())
                            ->where('liveastro.schedule_live_time', '>=', $now->toTimeString());
                      });
            })
            ->select('astrologers.name', 'astrologers.profileImage', 'astrologers.slug', 'liveastro.*')
            ->orderBy('liveastro.schedule_live_date', 'asc')
            ->orderBy('liveastro.schedule_live_time', 'asc')
            ->get();


        return view('frontend.pages.live-astrologers', [
            'liveastro' => $liveastro,
            'schedules' => $schedules,
        ]);
    }
    public function LiveAstroDetails(Request $request)
    {
        Artisan::call('cache:clear');


            $liveAstrologer = DB::table('liveastro')
                ->join('astrologers', 'astrologers.id', '=', 'liveastro.astrologerId')
                ->where('liveastro.isActive', '=', true)
                ->select('astrologers.name', 'astrologers.profileImage', 'liveastro.*', 'astrologers.charge', 'astrologers.videoCallRate')
                ->orderBy('id', 'DESC')
                ->where('liveastro.astrologerId',$request->astrologerId)
                ->first();

                if(!$liveAstrologer)
                    return redirect()->route('front.home');

                $wallet_amount = 0;
                if (authcheck()) {
                    $wallet_amount = UserWallet::where('userId', authcheck()->id)->value('amount') ?? 0;
                }


                $getGift = $this->getInternalGifts();

                $getSystemFlag = $this->getInternalSystemFlag();
                $recordList = $getSystemFlag['recordList'];

                $agoraAppIdValue = $agorcertificateValue = $agorsecretValue = null;

                foreach ($recordList as $item) {
                    switch ($item['name']) {
                        case 'AgoraAppId':
                            $agoraAppIdValue = $item['value'];
                            break;
                        case 'AgoraAppCertificate':
                            $agorcertificateValue = $item['value'];
                            break;
                        case 'AgoraSecret':
                            $agorsecretValue = $item['value'];
                            break;
                    }
                }

                // dd($agoraAppIdValue, $agorcertificateValue, $agorsecretValue);



        $getLiveUser = $this->getInternalLiveUser($liveAstrologer->channelName);

        $id='';
        if(authcheck()){
            $id=authcheck()['id'];
        }


        $RtmToken = $this->getInternalGenerateRtmToken($agoraAppIdValue, $agorcertificateValue, 'liveAstrologer_' . $id, $liveAstrologer->channelName);

        $getsystemflag = $this->getInternalSystemFlag();
        $getsystemflag = collect($getsystemflag['recordList']);
        $currency = $getsystemflag->where('name', 'currencySymbol')->first();


        // dd($generateRtmToken);



        $zegoAppId = DB::table('systemflag')->where('name', 'zegoAppId')->value('value');
        $zegoServerSecret = DB::table('systemflag')->where('name', 'zegoServerSecret')->value('value');
        $stream_method = $liveAstrologer->stream_method ?: 'agora';


        return view('frontend.pages.live-astrologer-details', [
            'liveAstrologer' => $liveAstrologer,
            'wallet_amount' => $wallet_amount,
            'getGift' => $getGift,
            'agoraAppIdValue' => $agoraAppIdValue,
            'getLiveUser' => $getLiveUser,
            'RtmToken' => $RtmToken,
            'currency' => $currency,
            'stream_method' => $stream_method,
            'zegoAppId' => $zegoAppId ?: '',
            'zegoServerSecret' => $zegoServerSecret ?: '',
        ]);
    }
}
