<?php
namespace App\Http\Controllers\frontend\Astrologer;
use App\Http\Controllers\Controller;
use App\Models\AdminModel\SystemFlag;
use App\Models\AstrologerModel\Blog;
use App\Models\Contactus;
use App\Models\UserModel\Kundali;
use App\Traits\InternalApiTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Session\Session;
use Illuminate\Support\Facades\Auth;


class HoroscopeController extends Controller
{
    use InternalApiTrait;
    public function getkundali(Request $request)
    {
        if(!astroauthcheck())
        return redirect()->route('front.astrologerlogin');

        Artisan::call('cache:clear');
        $session = new Session();
        
        $astrologerId = astroauthcheck()['astrologerId'] ?? null;
        // In the original, it uses $token to call api, and API uses Auth::guard('api')->user()->id.
        // For astrologers, we might need a different way to get the relevant user ID if they are viewing user kundalis.
        // But the original code just passed the token.
        // Let's assume for now they want THEIR user ID if applicable, or we use null and let the trait handle it.
        // Actually, KundaliController uses Auth::user() or authcheck().
        
        $user = Auth::user();
        if (!$user && authcheck()) {
            $user = (object) authcheck();
        }
        $userId = $user->id ?? null;

        $getkundaliprice = $this->getInternalKundaliPrice($userId);
        $getkundali = $this->getInternalKundalis($userId);
        
        $getsystemflag = $this->getInternalSystemFlag();
        $getsystemflag_list = collect($getsystemflag['recordList']);
        $currency = $getsystemflag_list->where('name', 'currencySymbol')->first();

        return view('frontend.astrologers.pages.kundali', [
            'getkundali' => $getkundali,
            'getkundaliprice' => $getkundaliprice,
            'currency' => $currency,
            'getsystemflag' => $getsystemflag_list,
        ]);
    }
    public function kundaliMatch(Request $request)
    {
        if(!astroauthcheck())
        return redirect()->route('front.astrologerlogin');

        $getsystemflag = $this->getInternalSystemFlag();
        $getsystemflag_list = collect($getsystemflag['recordList']);
        $apikey = $getsystemflag_list->where('name', 'googleMapApiKey')->first();

        return view('frontend.astrologers.pages.kundali-matching', [
            'apikey' => $apikey,
        ]);
    }
    #------------------------------------------------------------------------------------------------------------------------------------------------------------------
    public function kundaliMatchReport(Request $request)
    {
        if(!astroauthcheck())
        return redirect()->route('front.astrologerlogin');

        $KundaliMatching = $this->getInternalKundaliMatchReport(
            $request->male_kundli_id,
            $request->female_kundli_id
        );
        $kundalimale = Kundali::where('id', $request->male_kundli_id)->first();
        $kundalifemale = Kundali::where('id', $request->female_kundli_id)->first();
       
        
        // dd($kundalimale);
        return view('frontend.astrologers.pages.kundali-match-report', [
            'KundaliMatching' => $KundaliMatching,
            'kundalimale' => $kundalimale,
            'kundalifemale' => $kundalifemale,
        ]);
    }

    #------------------------------------------------------------------------------------------------------------------------------------------------------
    public function kundaliReport(Request $request)
    {
        // Initialize session
        $session = new Session();
 
        // Create unique session key based on request parameters
        $sessionKey = 'kundali_report_' . $request->kundali_id . '_' . ($request->lang ?? 'en');
       
        // Check if data exists in session
        if ($session->has($sessionKey)) {
            $KundaliReport = $session->get($sessionKey);
        } else {
            // Use internal method
            $KundaliReport = $this->getInternalKundaliReport([
                'kundali_id' => $request->kundali_id,
                'lang' => $request->lang,
                'userId' => $request->userId ?? Auth::id()
            ]);
    
            // Store in session for subsequent requests
            $session->set($sessionKey, $KundaliReport);
        }
        
        // dd($KundaliReport);
        return view('frontend.astrologers.pages.kundali-report',compact('KundaliReport'));
    }
    #------------------------------------------------------------------------------------------------------------------------------------------------------
    public function getPanchang(Request $request)
    {
        if(!astroauthcheck())
            return redirect()->route('front.astrologerlogin');

        Artisan::call('cache:clear');
        $api_key=DB::table('systemflag')->where('name','vedicAstroAPI')->first();
        $ip = $request->ip();
            if ($ip === '127.0.0.1' || $ip === '::1' || !$ip) {
                $ip = '103.238.108.209';
            }

        $geoResponse = Http::timeout(10)->get("http://ip-api.com/json/{$ip}");
        $geoData = $geoResponse->json();




        $latitude = $geoData['lat'];
        $longitude = $geoData['lon'];
        $timezone = $geoData['timezone'];

        $date = date('d/m/Y');
            if($request->panchangDate){
                $date = date('d/m/Y',strtotime($request->panchangDate));
            }
        $time = now($timezone)->format('H:i');



        $Todayspanchang = Http::timeout(10)->get('https://api.vedicastroapi.com/v3-json/panchang/panchang', [
            'date' => $date,
            'time' => urlencode($time),
            'tz' => $this->getTimezoneOffset($timezone),
            'lat' => $latitude,
            'lon' => $longitude,
             'api_key' => $api_key->value,
            'lang' => 'en'
        ]);

        $getPanchang = $Todayspanchang->json();
        // if($getPanchang['status']==400){
        //     print_r('out of api calls - renew subscription');die;
        // }

        return view('frontend.astrologers.pages.panchang', [
            'getPanchang' => $getPanchang,
        ]);
    }

     private function getTimezoneOffset($timezone)
    {
        $time = new \DateTime('now', new \DateTimeZone($timezone));
        return $time->getOffset() / 3600; // Convert seconds to hours
    }
    #--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    public function horoScope(Request $request)
    {
        if(!astroauthcheck())
        return redirect()->route('front.astrologerlogin');

        Artisan::call('cache:clear');
        $gethoroscopesign = $this->getInternalHoroscopeSign();
        return view('frontend.astrologers.pages.horoscopesign', [
            'gethoroscopesign' => $gethoroscopesign,
        ]);
    }
     #--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    public function dailyHoroscope(Request $request,$slug)
    {
        if(!astroauthcheck())
        return redirect()->route('front.astrologerlogin');

        $horoscopeSignId=DB::table('hororscope_signs')->where('slug',$slug)->first();
        Artisan::call('cache:clear');
        $gethoroscopesign = $this->getInternalHoroscopeSign();
        $horoscope = $this->getInternalDailyHoroscope($horoscopeSignId->id);


        $signRcd = DB::table('hororscope_signs')->where('id', $horoscopeSignId->id)->get();
        return view('frontend.astrologers.pages.dailyhoroscope', [
            'horoscope' => $horoscope,
            'gethoroscopesign' => $gethoroscopesign,
            'signRcd' => $signRcd,
        ]);
    }
     #--------------------------------------------------------------------------------------------------------------------------------------------------------------------------
    public function aboutus(Request $request)
    {
        try {
            if(!astroauthcheck())
            return redirect()->route('front.astrologerlogin');

            $aboutus=DB::table('pages')->where('type','aboutus')->first();
            return view('frontend.astrologers.pages.aboutus',compact('aboutus'));
        } catch (\Exception$e) {
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }
    #-------------------------------------------------------------------------------------------------------------------------
    public function privacyPolicy(Request $request)
    {
        try {
            if(!astroauthcheck())
            return redirect()->route('front.astrologerlogin');

            $privacy=DB::table('pages')->where('type','privacy')->first();
            return view('frontend.astrologers.pages.privacy-policy',compact('privacy'));
        } catch (\Exception$e) {
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }

     #-------------------------------------------------------------------------------------------------------------------------
     public function refundPolicy(Request $request)
     {
         try {
             if(!astroauthcheck())
             return redirect()->route('front.astrologerlogin');

             $refundpolicy=DB::table('pages')->where('type','refundpolicy')->first();
             return view('frontend.astrologers.pages.refund-policy',compact('refundpolicy'));
         } catch (\Exception$e) {
             return response()->json([
                 'error' => false,
                 'message' => $e->getMessage(),
                 'status' => 500,
             ], 500);
         }
     }
    #-------------------------------------------------------------------------------------------------------------------------
    public function termscondition(Request $request)
    {
        try {
            if(!astroauthcheck())
            return redirect()->route('front.astrologerlogin');

            $terms=DB::table('pages')->where('type','terms')->first();
            return view('frontend.astrologers.pages.terms-condition',compact('terms'));
        } catch (\Exception$e) {
            return response()->json([
                'error' => false,
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }
    #--------------------------------------------------------------------------------------------------------------------------------------
    public function getBlog(Request $request)
    {
        $bloglist = Blog::query()->where('isActive', 1)->orderBy('created_at', 'desc')->paginate(6);
        return view('frontend.astrologers.pages.blogs', [
            'bloglist' => $bloglist
        ]);
    }
     #--------------------------------------------------------------------------------------------------------------------------------------
     public function getBlogDetails(Request $request,$slug)
     {
        $blog = Blog::where('slug',$slug)->first();

        $blog->viewer = $blog->viewer + 1;
        $blog->update();

         $latestBlogs = Blog::where('slug','!=', $slug)->where('isActive', 1)->latest()->take(5)->get();
         return view('frontend.astrologers.pages.blog-details', [
             'blog' => $blog,
             'latestBlogs'=>$latestBlogs

         ]);
     }
    #------------------------------------------------------------------------------------------------------------------------------------------
    public function contactUS(Request $request)
    {
        try {
            if(!astroauthcheck())
            return redirect()->route('front.astrologerlogin');

            $sitenumber = DB::table('systemflag')
                ->where('name', 'sitenumber')
                ->value('value');
            $siteemail = DB::table('systemflag')
                ->where('name', 'siteemail')
                ->value('value');
            $siteaddress = DB::table('systemflag')
                ->where('name', 'siteaddress')
                ->value('value');
                $appName = DB::table('systemflag')
            ->where('name', 'AppName')
            ->select('value')
            ->first();
            return view('frontend.astrologers.pages.contact', compact('sitenumber', 'siteemail', 'siteaddress','appName'));
        } catch (\Exception $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }
    #-------------------------------------------------------------------------------------------------------------------------
    public function SavecontactUS(Request $request)
    {
        $request->validate([
            'contact_name' => 'required',
            'contact_email' => 'required|email',
            'contact_message' => 'required',
        ]);
        Contactus::create([
            'contact_name' => $request->contact_name,
            'contact_email' => $request->contact_email,
            'contact_message' => $request->contact_message,
        ]);
        return response()->json(['success' => 'Form submitted successfully!'], 200);
    }
    #-------------------------------------------------------------------------------------------------------------------------
    public function followerslist(Request $request)
    {
        if(!astroauthcheck())
            return redirect()->route('front.astrologerlogin');

            $astrologerId=astroauthcheck()['astrologerId'];
            $session = new Session();
            $getastrologerfollower = $this->getInternalAstrologerFollowers($astrologerId);
            // dd($getastrologerfollower);
        return view('frontend.astrologers.pages.followers',compact('getastrologerfollower'));
    }
}
