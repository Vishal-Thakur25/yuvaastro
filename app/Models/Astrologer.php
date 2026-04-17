<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Astrologer extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'astrologers';
    protected $fillable = [
        'userId',
        'is_pinned',
        'name',
        'email',
        'contactNo',
        'gender',
        'birthDate',
        'primarySkill',
        'allSkill',
        'languageKnown',
        'profileImage',
        'charge',
        'experienceInYears',
        'dailyContribution',
        'hearAboutAstroguru',
        'isWorkingOnAnotherPlatform',
        'whyOnBoard',
        'interviewSuitableTime',
        'currentCity',
        'mainSourceOfBusiness',
        'highestQualification',
        'degree',
        'college',
        'learnAstrology',
        'astrologerCategoryId',
        'instaProfileLink',
        'facebookProfileLink',
        'linkedInProfileLink',
        'youtubeChannelLink',
        'websiteProfileLink',
        'isAnyBodyRefer',
        'minimumEarning',
        'maximumEarning',
        'loginBio',
        'NoofforeignCountriesTravel',
        'currentlyworkingfulltimejob',
        'goodQuality',
        'biggestChallenge',
        'whatwillDo',
        'isVerified',
        'videoCallRate',
        'reportRate',
        'nameofplateform',
        'monthlyEarning',
        'referedPerson',
        'charge_usd',
        'videoCallRate_usd',
        'reportRate_usd',
        'country',
        'slug',
        'whatsappNo',
        'pancardNo',
        'aadharNo',
        'ifscCode',
        'bankBranch',
        'bankName',
        'accountType',
        'accountNumber',
        'upi',
        'emergency_chat_charge',
        'emergency_audio_charge',
        'emergency_video_charge',
        'emergencyCallStatus',
        'emergencyChatStatus',
        'accountHolderName',
        'call_sections',
        'chat_sections',
        'live_sections',
        'coupon_code',
        'coupon_discount_percentage'
    ];

    public $appends = ['charge', 'videoCallRate', 'reportRate'];

    public function getChargeAttribute($val)
    {
        /*
        $country = '';
        if(authcheck() || Auth::guard('api')->user()){
            $authCountry = isset(authcheck()['country'])?authcheck()['country']:Auth::guard('api')->user()->country;
            $country = strtolower($authCountry) == 'india' ? 'india' : 'international';
        }
        elseif(astroauthcheck() ){
            $astroCountry = isset(astroauthcheck()['country'])?astroauthcheck()['country']:Auth::guard('api')->user()->country;
            $country = strtolower($astroCountry) == 'india' ? 'india' : 'international';
        }
        return ($country=='international'?$this->charge_usd:$this->attributes['charge']);
        */

        $country = '';
        if (authcheck() || Auth::guard('api')->user()) {
            $authCountryCode = isset(authcheck()['countryCode']) ? authcheck()['countryCode'] : Auth::guard('api')->user()->countryCode;
            $country = strtolower($authCountryCode) == '+91' ? 'india' : 'international';
        } elseif (astroauthcheck()) {
            $astroCountryCode = isset(astroauthcheck()['countryCode']) ? astroauthcheck()['countryCode'] : Auth::guard('api')->user()->countryCode;
            $country = strtolower($astroCountryCode) == '+91' ? 'india' : 'international';
        }
        $amount = $country == 'international' ? $this->charge_usd : $this->attributes['charge'];
        if (systemflag('walletType') == 'Coin') {
            $amount = $country == 'international' ? convertusdtocoin($this->charge_usd) : convertinrtocoin($this->attributes['charge']);
        }
        return $amount;
    }



    public function getVideoCallRateAttribute($val)
    {
        /*
        $country = '';
        if(authcheck() || Auth::guard('api')->user()){
            $authCountry = isset(authcheck()['country'])?authcheck()['country']:Auth::guard('api')->user()->country;
            $country = strtolower($authCountry) == 'india' ? 'india' : 'international';
        }
        elseif(astroauthcheck()){
            $astroCountry = isset(astroauthcheck()['country'])?astroauthcheck()['country']:Auth::guard('api')->user()->country;
            $country = strtolower($astroCountry) == 'india' ? 'india' : 'international';
        }
        return ($country=='international'?$this->videoCallRate_usd:$this->attributes['videoCallRate']);
        */

        $country = '';
        if (authcheck() || Auth::guard('api')->user()) {
            $authCountryCode = isset(authcheck()['countryCode']) ? authcheck()['countryCode'] : Auth::guard('api')->user()->countryCode;
            $country = strtolower($authCountryCode) == '+91' ? 'india' : 'international';
        } elseif (astroauthcheck()) {
            $astroCountryCode = isset(astroauthcheck()['countryCode']) ? astroauthcheck()['countryCode'] : Auth::guard('api')->user()->countryCode;
            $country = strtolower($astroCountryCode) == '+91' ? 'india' : 'international';
        }

        $amount = $country == 'international' ? $this->videoCallRate_usd : $this->attributes['videoCallRate'];
        if (systemflag('walletType') == 'Coin') {
            $amount = $country == 'international' ? convertusdtocoin($this->videoCallRate_usd) : convertinrtocoin($this->attributes['videoCallRate']);
        }
        return $amount;
    }

    public function getReportRateAttribute($val)
    {
        /*
        $country = '';
        if(authcheck() || Auth::guard('api')->user()){
            $authCountry = isset(authcheck()['country'])?authcheck()['country']:Auth::guard('api')->user()->country;
            $country = strtolower($authCountry) == 'india' ? 'india' : 'international';
        }
        elseif(astroauthcheck()){
            $astroCountry = isset(astroauthcheck()['country'])?astroauthcheck()['country']:Auth::guard('api')->user()->country;
            $country = strtolower($astroCountry) == 'india' ? 'india' : 'international';
        }
        return ($country=='international'?$this->reportRate_usd:$this->attributes['reportRate']);
        */

        $country = '';
        if (authcheck() || Auth::guard('api')->user()) {
            $authCountryCode = isset(authcheck()['countryCode']) ? authcheck()['countryCode'] : Auth::guard('api')->user()->countryCode;
            $country = strtolower($authCountryCode) == '+91' ? 'india' : 'international';
        } elseif (astroauthcheck()) {
            $astroCountryCode = isset(astroauthcheck()['countryCode']) ? astroauthcheck()['countryCode'] : Auth::guard('api')->user()->countryCode;
            $country = strtolower($astroCountryCode) == '+91' ? 'india' : 'international';
        }
        $amount = $country == 'international' ? $this->reportRate_usd : $this->attributes['reportRate'];
        if (systemflag('walletType') == 'Coin') {
            $amount = $country == 'international' ? convertusdtocoin($this->reportRate_usd) : convertinrtocoin($this->attributes['reportRate']);
        }
        return $amount;
    }

    /**
     * Automatically generate a unique 10% discount coupon code for the astrologer.
     *
     * @return bool
     */
    public function generateCouponCode()
    {
        if ($this->isVerified) {
            if (empty($this->coupon_code)) {
                $namePart = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $this->name), 0, 5));
                $randomPart = strtoupper(Str::random(4));
                $code = "ASTRO_" . $namePart . "_" . $randomPart;

                // Ensure the coupon code is unique in the database
                while (self::where('coupon_code', $code)->exists()) {
                    $randomPart = strtoupper(Str::random(4));
                    $code = "ASTRO_" . $namePart . "_" . $randomPart;
                }

                $this->coupon_code = $code;
            }
            // Always ensure the discount is fixed at 10% as per requirements
            $this->coupon_discount_percentage = 10;
            return $this->save();
        }
        return false;
    }
}
