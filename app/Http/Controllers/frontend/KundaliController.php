<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\UserModel\Kundali;
use App\Traits\InternalApiTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Session\Session;
use Illuminate\Support\Facades\Auth;


class KundaliController extends Controller
{
    use InternalApiTrait;
    
     public function getPanchang(Request $request)
{
    Artisan::call('cache:clear');

    $panchangDate = $request->panchangDate ?: Carbon::now();

    $api_key = DB::table('systemflag')->where('name', 'vedicAstroAPI')->first();
    $ip = $request->ip();
    if ($ip === '127.0.0.1' || $ip === '::1' || !$ip) {
        $ip = '103.238.108.209';
    }
    
    $geoResponse = Http::timeout(10)->get("http://ip-api.com/json/{$ip}");
    $geoData = $geoResponse->json();
    $latitude = $geoData['lat'] ?? 28.6139;
    $longitude = $geoData['lon'] ?? 77.2090;
    $timezone = $geoData['timezone'] ?? 'Asia/Kolkata';

    $date = date('d/m/Y');
    if ($request->panchangDate) {
        $date = date('d/m/Y', strtotime($request->panchangDate));
    }

    // FIX: Ensure HH:MM format
    $time = Carbon::now($timezone)->format('H:i');

    $Todayspanchang = Http::timeout(10)->get('https://api.vedicastroapi.com/v3-json/panchang/panchang', [
        'date'    => $date,
        'time'    => $time,  // no urlencode
        'tz'      => $this->getTimezoneOffset($timezone),
        'lat'     => $latitude,
        'lon'     => $longitude,
        'api_key' => $api_key->value,
        'lang'    => 'en'
    ]);

    $getPanchang = $Todayspanchang->json();
// dd($getPanchang);
    return view('frontend.pages.panchang', [
        'getPanchang' => $getPanchang,
    ]);
}
    
     private function getTimezoneOffset($timezone)
    {
        $time = new \DateTime('now', new \DateTimeZone($timezone));
        return $time->getOffset() / 3600; // Convert seconds to hours
    }

    public function getkundali(Request $request)
    {
        Artisan::call('cache:clear');

        $user = Auth::user();
        if (!$user && authcheck()) {
            $user = (object) authcheck();
        }

        $userId = $user->id ?? 0;

        // Use internal methods instead of HTTP calls to avoid timeouts
        $getkundaliprice = $this->getInternalKundaliPrice($userId);

        $getkundali = $this->getInternalKundalis($userId);

        $getsystemflag = $this->getInternalSystemFlag();
        
        $getsystemflag_list = collect($getsystemflag['recordList']);
        $currency = $getsystemflag_list->where('name', 'currencySymbol')->first();

        return view('frontend.pages.kundali', [
            'getkundali' => $getkundali,
            'getkundaliprice' => $getkundaliprice,
            'currency' => $currency,
            'getsystemflag' => $getsystemflag_list,
        ]);
    }

    public function kundaliMatch(Request $request)
    {
        $getsystemflag = $this->getInternalSystemFlag();
        $getsystemflag_list = collect($getsystemflag['recordList']);
        $apikey = $getsystemflag_list->where('name', 'googleMapApiKey')->first();

        return view('frontend.pages.kundali-matching', [
            'apikey' => $apikey,
        ]);
    }

    public function kundaliMatchReport(Request $request)
    {
        $KundaliMatching = $this->getInternalKundaliMatchReport(
            $request->male_kundli_id,
            $request->female_kundli_id
        );

        $kundalimale = Kundali::where('id', $request->male_kundli_id)->first();
        $kundalifemale = Kundali::where('id', $request->female_kundli_id)->first();
       

        // dd($kundalimale);
        // return $KundaliMatching;
        return view('frontend.pages.kundali-match-report', [
            'KundaliMatching' => $KundaliMatching,
            'kundalimale' => $kundalimale,
            'kundalifemale' => $kundalifemale,

        ]);
    }


    public function kundaliReport(Request $request)
    {
        // Initialize session
        $session = new Session();
 
        // Create unique session key based on request parameters
        $sessionKey = 'kundali_report_' . $request->kundali_id . '_' . ($request->lang ?? 'en');
        if ($session->has($sessionKey)) {
            $KundaliReport = $session->get($sessionKey);
        } else {
            // Use internal method instead of HTTP call
            $KundaliReport = $this->getInternalKundaliReport([
                'kundali_id' => $request->kundali_id,
                'lang' => $request->lang,
                'userId' => $request->userId
            ]);
    
            // Store in session for subsequent requests
            $session->set($sessionKey, $KundaliReport);
        }
    
        return view('frontend.pages.kundali-report', compact('KundaliReport'));
    }


}
