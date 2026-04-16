<?php

namespace App\Http\Controllers\frontend\Astrologer;

use App\Http\Controllers\Controller;
use App\Models\AdminModel\DegreeOrDiploma;
use App\Models\AdminModel\FulltimeJob;
use App\Models\AdminModel\HighestQualification;
use App\Models\AdminModel\Language;
use App\Models\AdminModel\MainSourceOfBusiness;
use App\Models\AdminModel\TravelCountry;
use App\Models\User;
use App\Models\AstrologerDocument;
use App\Models\AstrologerCategory;
use App\Models\AstrologerModel\Astrologer;
use App\Models\AstrologerModel\AstrologerAvailability;
use App\Models\Skill;
use App\Models\UserModel\UserDeviceDetail;
use App\Models\UserModel\UserRole;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Session\Session;
use App\Models\Country;
use App\Models\EmailTemplate;
use Exception;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Mail;
use App\Traits\InternalApiTrait;
use App\services\SmsService;

class AuthController extends Controller
{
    use InternalApiTrait;

    public function astrologerlogin()
    {

        if (authcheck())
            return redirect()->back();

        if (astroauthcheck())
            return redirect()->route('front.astrologerindex');

        $getsystemflag_res = $this->getInternalSystemFlag();
        $getsystemflag = collect($getsystemflag_res['recordList']);

        $otplessAppId = $getsystemflag->where('name', 'otplessPartnerAppId')->first();
        $logo = $getsystemflag->where('name', 'AdminLogo')->first();
        $appname = $getsystemflag->where('name', 'AppName')->first();

        return view('frontend.astrologers.pages.astrologers-login', compact('otplessAppId', 'logo', 'appname'));
    }



    public function verifyOTLAstro(Request $request)
    {

        if (!empty($request->fromWeb)) {

            if (!empty($request->isGoogleLogin)) {

                $login = $this->getInternalLoginAstrologer([
                    'email' => $request->email,
                ]);

                if ($login['status'] != 400) {

                    $session = new Session();
                    $session->set('astrotoken', $login['token']);

                    return response()->json([
                        'status' => 200,
                        'message' => "Astrologer login Successfully",
                    ], 200);
                } else {
                    return response()->json([
                        'status' => 400,
                        'message' => $login['message'],
                    ], 400);
                }
            } else {
                $formsgcountryCode = ltrim($request->countryCode, '+');
                $fullMobile = (string)$formsgcountryCode . $request->contactNo;
                
                $smsService = new SmsService();
                $result = $smsService->verifyOtp($fullMobile, $request->otp);

                if ($result['success']) {
                    $login = $this->getInternalLoginAstrologer([
                        'contactNo' => $request->contactNo
                    ]);

                    if ($login['status'] != 400) {

                        $session = new Session();
                        $session->set('astrotoken', $login['token']);

                        return response()->json([
                            'status' => 200,
                            'message' => "Astrologer login Successfully",
                        ], 200);
                    } else {
                        return response()->json([
                            'status' => 400,
                            'message' => $login['message'],
                        ], 400);
                    }
                }else {
                    // Log or handle error
                    return response()->json([
                        'status' => 400,
                        'message' => $result['message'],
                        'details' => $result['data'] ?? null
                    ], 400);
                }
            }
        }
    }

    // registration part
    public function astrologerregister()
    {
        if (authcheck())
            return redirect()->back();

        $categories = AstrologerCategory::all();
        $skills = Skill::all();
        $country = Country::all();
        $languages = DB::table('languages')->get();
        $mainSourceBusiness = MainSourceOfBusiness::query()->get();
        $highestQualification = HighestQualification::query()->get();
        $qualifications = DegreeOrDiploma::query()->get();
        $jobs = FulltimeJob::query()->get();
        $countryTravel = TravelCountry::query()->get();
        $getsystemflag_res = $this->getInternalSystemFlag();
        $getsystemflag = collect($getsystemflag_res['recordList']);
        $appname = $getsystemflag->where('name', 'AppName')->first();
        $documents = AstrologerDocument::query()->get();


        return view('frontend.astrologers.pages.astrologers-registration', compact('categories', 'skills', 'languages', 'mainSourceBusiness', 'qualifications', 'jobs', 'countryTravel', 'highestQualification', 'appname', 'country', 'documents'));
    }


    public function astrologerstore(Request $request)
    {
        // dd($request->all());
        DB::beginTransaction();
        try {

            $validator = Validator::make($request->all(), [
                'name' => 'required|string',
                'contactNo' => 'required|unique:users,contactNo',
                'email' => 'required|unique:users,email',
                'gender' => 'required',
                'birthDate' => 'required',
                'dailyContribution' => 'nullable',
                'languageKnown' => 'required',
                'primarySkill' => 'required',
                'allSkill' => 'required',
                'interviewSuitableTime' => 'nullable',
                'mainSourceOfBusiness' => 'required',
                'minimumEarning' => 'nullable',
                'maximumEarning' => 'nullable',
                'charge' => 'nullable',
                'whyOnBoard' => 'required',
                'highestQualification' => 'nullable',
                'country' => 'required',
                'countryCode' => 'required',
                'whatsappNo' => 'required',
                'aadharNo' => 'required',
                'pancardNo' => 'required',
                'ifscCode' => 'required',
                'bankBranch' => 'required',
                'bankName' => 'required',
                'accountNumber' => 'required',
                'videoCallRate' => 'nullable',
                'reportRate' => 'nullable'

            ]);
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

            // Create User
            $user = new User();
            $user->name = $request->name;
            $user->contactNo = $request->contactNo;
            $user->email = $request->email;
            $user->birthDate = $request->birthDate;
            $user->gender = $request->gender;
            $user->location = $request->currentCity;
            $user->countryCode = $request->countryCode;
            $user->country = $request->country;
            $user->save();

            // Get the last inserted ID of the user
            $userId = $user->id;

            // Handle Profile Image Upload
            if ($request->hasFile('profileImage')) {
                $profileFile = $request->file('profileImage');
                $time = Carbon::now()->timestamp;
                $imageName = 'astrologer_' . $userId . '_' . $time . '.' . $profileFile->getClientOriginalExtension();
                $path = \App\Helpers\StorageHelper::uploadToActiveStorage(
                    file_get_contents($profileFile->getRealPath()), 
                    $imageName, 
                    'images'
                );
                
                $user->profile = $path;
                $user->save();
            } else {
                $path = null;
            }


            // Generate a random 6-character alphanumeric string for the prefix
            $referral_token = "REF" . numberToCharacterString($user->id);
            $user->referral_token = $referral_token;
            $user->save();

            UserRole::create([
                'userId' => $userId,
                'roleId' => 2,
            ]);

            $slug = Str::slug($request->name, '-');
            $originalSlug = $slug;
            $counter = 1;
            while (DB::table('astrologers')->where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            // Create Astrologer
            $astrologer = new Astrologer();
            $astrologer->name = $request->name;
            $astrologer->slug = $slug;
            $astrologer->userId = $userId;
            $astrologer->email = $request->email;
            $astrologer->contactNo = $request->contactNo;
            $astrologer->gender = $request->gender;
            $astrologer->birthDate = $request->birthDate;
            $astrologer->primarySkill = implode(',', $request->primarySkill);
            $astrologer->allSkill = implode(',', $request->allSkill);
            $astrologer->languageKnown = implode(',', $request->languageKnown);
            $astrologer->profileImage = $path;
            $astrologer->charge = $request->charge ?? 0;
            $astrologer->experienceInYears = $request->experienceInYears;
            $astrologer->dailyContribution = $request->dailyContribution ?? 0;
            $astrologer->hearAboutAstroguru = $request->hearAboutAstroguru;
            $astrologer->isWorkingOnAnotherPlatform = $request->isWorkingOnAnotherPlatform;
            $astrologer->whyOnBoard = $request->whyOnBoard;
            $astrologer->interviewSuitableTime = $request->interviewSuitableTime ?? '';
            $astrologer->currentCity = $request->currentCity;
            $astrologer->mainSourceOfBusiness = $request->mainSourceOfBusiness;
            $astrologer->highestQualification = $request->highestQualification ?? '';
            $astrologer->degree = $request->degree;
            $astrologer->college = $request->college;
            $astrologer->learnAstrology = $request->learnAstrology;
            $astrologer->astrologerCategoryId = implode(',', $request->astrologerCategoryId);
            $astrologer->instaProfileLink = $request->instaProfileLink;
            $astrologer->linkedInProfileLink = $request->linkedInProfileLink;
            $astrologer->facebookProfileLink = $request->facebookProfileLink;
            $astrologer->websiteProfileLink = $request->websiteProfileLink;
            $astrologer->youtubeChannelLink = $request->youtubeChannelLink;
            $astrologer->isAnyBodyRefer = $request->isAnyBodyRefer;
            $astrologer->minimumEarning = $request->minimumEarning ?? 0;
            $astrologer->maximumEarning = $request->maximumEarning ?? 0;
            $astrologer->loginBio = $request->loginBio;
            $astrologer->NoofforeignCountriesTravel = $request->NoofforeignCountriesTravel;
            $astrologer->currentlyworkingfulltimejob = $request->currentlyworkingfulltimejob;
            $astrologer->goodQuality = $request->goodQuality;
            $astrologer->biggestChallenge = $request->biggestChallenge;
            $astrologer->whatwillDo = $request->whatwillDo;
            $astrologer->videoCallRate = $request->videoCallRate ?? 0;
            $astrologer->reportRate = $request->reportRate ?? 0;
            $astrologer->nameofplateform = $request->nameofplateform;
            $astrologer->monthlyEarning = $request->monthlyEarning;
            $astrologer->referedPerson = $request->referedPerson;
            $astrologer->country = $request->country;
            $astrologer->charge_usd = $request->charge_usd;
            $astrologer->videoCallRate_usd = $request->videoCallRate_usd;
            $astrologer->reportRate_usd = $request->reportRate_usd;
            $astrologer->countryCode = $request->countryCode;

            $astrologer->whatsappNo = $request->whatsappNo;
            $astrologer->aadharNo = $request->aadharNo;
            $astrologer->pancardNo = $request->pancardNo;
            $astrologer->ifscCode = $request->ifscCode;
            $astrologer->bankBranch = $request->bankBranch;
            $astrologer->bankName = $request->bankName;
            $astrologer->accountNumber = $request->accountNumber;
            $astrologer->accountHolderName = $request->accountHolderName;
            $astrologer->upi = $request->upi;


            $documents = AstrologerDocument::query()->get();
            foreach ($documents as $document) {
                $columnName = Str::snake($document->name);

                if (!Schema::hasColumn('astrologers', $columnName)) {
                    Schema::table('astrologers', function (Blueprint $table) use ($columnName) {
                        $table->string($columnName)->nullable();
                    });
                }

                if ($request->hasFile($columnName)) {
                    $docFile = $request->file($columnName);
                    $time = Carbon::now()->timestamp;
                    $imageName = $columnName . '_' . $userId . '_' . $time . '.' . $docFile->getClientOriginalExtension();
                    
                    $docPath = \App\Helpers\StorageHelper::uploadToActiveStorage(
                        file_get_contents($docFile->getRealPath()), 
                        $imageName, 
                        'images/documents'
                    );
                    
                    $astrologer->$columnName = $docPath;
                }
            }

            $astrologer->isVerified = 0;
            $astrologer->isActive = 1;
            $astrologer->isDelete = 0;
            $astrologer->save();

            $astroId = $astrologer->id;

            // Additional processing for availability if required

            if ($request->astrologerAvailability) {
                $availability = DB::Table('astrologer_availabilities')
                    ->where('astrologerId', '=', $request->id)->delete();
                foreach ($request->astrologerAvailability as $astrologeravailable) {
                    if (array_key_exists('time', $astrologeravailable)) {
                        foreach ($astrologeravailable['time'] as $availability) {
                            if ($availability['fromTime']) {
                                $availability['fromTime'] = Carbon::createFromFormat('H:i', $availability['fromTime'])->format('h:i A');
                            }
                            if ($availability['toTime']) {
                                $availability['toTime'] = Carbon::createFromFormat('H:i', $availability['toTime'])->format('h:i A');
                            }
                            AstrologerAvailability::create([
                                'astrologerId' => $astroId,
                                'day' => $astrologeravailable['day'],
                                'fromTime' => $availability['fromTime'],
                                'toTime' => $availability['toTime'],
                                'createdBy' => $astroId,
                                'modifiedBy' => $astroId,
                            ]);
                        }
                    }
                }
            }

            if ($request->userDeviceDetails) {
                UserDeviceDetail::create([
                    'userId' => $user->id,
                    'appId' => $request->appId,
                    'deviceId' => $request->deviceId,
                    'fcmToken' => $request->fcmToken,
                    'deviceLocation' => $request->deviceLocation,
                    'deviceManufacturer' => $request->deviceManufacturer,
                    'deviceModel' => $request->deviceModel,
                    'appVersion' => $request->appVersion,
                ]);
            } else {
                UserDeviceDetail::create([
                    'userId' => $user->id,
                    'appId' => 1,

                ]);
            }

            DB::commit();

            $register = EmailTemplate::where('name', 'partner_registration')->first();
            if ($register) {
                try {
                    $logo = DB::table('systemflag')->where('name', 'AdminLogo')->select('value')->first();
                    $astrologerName = $astrologer->name;
                    $body = str_replace(
                        ['{{$username}}', '{{$logo}}'],
                        [$astrologerName, asset($logo->value)],
                        $register->description
                    );

                    $body = html_entity_decode($body);
                    Mail::send([], [], function ($message) use ($astrologer, $register, $body) {
                        $message->to($astrologer->email)
                            ->subject($register->subject)
                            ->html($body);
                    });
                } catch (\Exception $e) {
                    // Log email failure but don't stop the registration success
                    \Illuminate\Support\Facades\Log::error('Registration email failed for ' . $astrologer->email . ': ' . $e->getMessage());
                }
            }

            return redirect()->back()->with('success', 'Form Submitted Successfully, You can login after verification');
        } catch (\Exception $e) {
            DB::rollback();
            \Illuminate\Support\Facades\Log::error('Astrologer registration failed: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'status' => 500,
            ], 500);
        }
    }

    public function logout(Request $request)
    {
        if (!astroauthcheck())
            return redirect()->route('front.astrologerindex');
        $session = new Session();
        $token = $session->get('astrotoken');
        // $logout = Http::withoutVerifying()->post(url('/') . '/api/logout', [
        //     'token' => $token,
        // ])->json();
        $userDeviceDetail = UserDeviceDetail::where('userId', astroauthcheck()['id'])->first();
        if ($userDeviceDetail) {
            $userDeviceDetail->subscription_id_web = null;
            $userDeviceDetail->fcmToken = null;
            $userDeviceDetail->updated_at = Carbon::now()->timestamp;
            $userDeviceDetail->update();
        }
        $session = new Session();
        $session->remove('astrotoken');
        $session->remove('token');

        $request->session()->forget(['astrotoken', 'token', 'referrel_token']);
        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            "message" => "Logout User Successfully",
        ], 200);
    }
}
