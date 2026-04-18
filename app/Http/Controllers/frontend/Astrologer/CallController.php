<?php

namespace App\Http\Controllers\frontend\Astrologer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Session\Session;
use App\Traits\InternalApiTrait;

class CallController extends Controller
{
    use InternalApiTrait;
    public function astrologercall(Request $request)
    {

        if(!astroauthcheck())
            return redirect()->route('front.astrologerlogin');

            $callrequest=DB::table('callrequest')->where('id',$request->callId)->first();

            if(!$callrequest || $callrequest->callStatus=='Completed' || $callrequest->callStatus=='Pending')
                return redirect()->route('front.astrologerindex');

            // Add fallback for channelName if missing
            if (empty($callrequest->channelName)) {
                $callrequest->channelName = 'AstroWayGuru' . $callrequest->id;
            }

            $session = new Session();
            $token = $session->get('astrotoken');

        Artisan::call('cache:clear');


        // $getUserNotification = Http::withoutVerifying()->post(url('/') . '/api/getUserNotification', [
        //     'token' => $token,
        // ])->json();



        $getUser = $this->getInternalUserById($callrequest->userId);

        $agoraAppIdValue = DB::table('systemflag')
        ->where('name', 'AgoraAppId')
        ->select('value')
        ->first();



        return view('frontend.astrologers.pages.astrologer-callpage', [
            'getUser' => $getUser,
            'callrequest' => $callrequest,
            'agoraAppIdValue' => $agoraAppIdValue,
            'astrologerId' => $callrequest->astrologerId,
            'call_type' => $callrequest->call_type,
            'token' => $token,
        ]);
    }

    public function callStatus(Request $request)
    {
        $callId = $request->query('callId');

        $call = DB::table('callrequest')->where('id', $callId)->first();

        if ($call) {
            $call->updated_at = \Carbon\Carbon::parse($call->updated_at)->toIso8601String();
        }

        return response()->json(['call' => $call]);
    }
}
