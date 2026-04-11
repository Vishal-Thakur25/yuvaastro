<?php

namespace App\Http\Controllers\frontend\Astrologer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Session\Session;
use App\Traits\InternalApiTrait;

class ProfileBoostController extends Controller
{
    use InternalApiTrait;

    public function history(Request $request)
    {
        try {
            if (!astroauthcheck()) {
                return back()->with('error', 'Unauthenticated');
            }
            $session = new Session();
            $token = $session->get('astrotoken');
            $profileBoostHistory = $this->getInternalProfileBoostHistory(astroauthcheck()['astrologerId']);

            return view('frontend.astrologers.pages.profile-boost', compact('profileBoostHistory'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function profileBoostStore(Request $request)
    {
        try {
            if (!astroauthcheck()) {
                return back()->with('error', 'Unauthenticated');
            }
            $session = new Session();
            $token = $session->get('astrotoken');
            $response = $this->getInternalProfileBoostStore(astroauthcheck()['astrologerId']);

            if (isset($response['status']) && $response['status'] == 200) {
                return response()->json([
                    'success' => true,
                    'message' => 'Profile boosted successfully!',
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => $response['error'] ?? ($response['message'] ?? 'Profile boost failed'),
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }
}
