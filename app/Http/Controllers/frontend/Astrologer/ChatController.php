<?php

namespace App\Http\Controllers\frontend\Astrologer;

use App\Http\Controllers\Controller;
use App\Models\Puja;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use App\Models\UserModel\AstromallProduct;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Session\Session;
use App\Traits\InternalApiTrait;

class ChatController extends Controller
{
    use InternalApiTrait;

    public function astrologerchat(Request $request)
    {
        if (!astroauthcheck())
            return redirect()->route('front.astrologerlogin');

        $chatrequest = DB::table('chatrequest')->where('userId', $request->partnerId)->where('id', $request->chatId)->first();

        $session = new Session();
        $token = $session->get('astrotoken');

        Artisan::call('cache:clear');

        $getUser = $this->getInternalUserById($request->partnerId);

        $userId = $request->partnerId;
        $astrologerId = astroauthcheck()['astrologerId'];
        $astroId = astroauthcheck()['id'];
        $firebaseChatId = $request->chatId;

        $astromallProduct = AstromallProduct::where('isActive', 1)->where('isDelete', 0)->get();

        $getsystemflag = DB::table('systemflag')->get();
        $currency = $getsystemflag->where('name', 'currencySymbol')->first();

        $pujalists = Puja::where('puja_status', 1)->where('created_by', 'admin')->get();

        return view('frontend.astrologers.pages.astrologer-chatpage', [
            'chatrequest' => $chatrequest,
            'getUser' => $getUser,
            'astromallProduct' => $astromallProduct,
            'currency' => $currency,
            'pujalists' => $pujalists,
            'userId' => $userId,
            'astrologerId' => $astrologerId,
            'astroId' => $astroId,
            'firebaseChatId' => $firebaseChatId,
        ]);
    }

    public function chatStatus(Request $request)
    {
        $chatId = $request->query('chatId');
        $chat = DB::table('chatrequest')->where('id', $chatId)->first();
        return response()->json(['chatStatus' => $chat->chatStatus]);
    }
}
