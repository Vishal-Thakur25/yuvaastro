<?php

namespace App\Models\UserModel;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ChatRequest extends Model
{
    use HasFactory;
    protected $table = 'chatrequest';
    public $timestamps = false;
    protected $fillable = [
        'astrologerId',
        'chatStatus',
        'userId',
        'senderId',
        'chatRate',
        'totalMin',
        'deductionFromAstrologer',
        'deduction',
        'isFreeSession',
        'is_emergency',
        'chat_duration',
        'created_at',
        'updated_at'
    ];

    public $appends = ['deduction', 'chatRate'];
    public function getDeductionAttribute($val)
    {
        $usdtoinrvalue = convertinrtousd($this->attributes['deduction'] ?? 0, $this->inr_usd_conversion_rate ?: 1);
        $country = 'india';
        $user = authcheck() ?: Auth::guard('api')->user();
        
        if ($user) {
            $authCountryCode = $user->countryCode ?? '';
            $country = strtolower($authCountryCode) == '+91' ? 'india' : 'international';
        } elseif (Auth::guard('web')->user()) {
            $country = 'india';
        }

        $amount = $country != 'india' ? $usdtoinrvalue : ($this->attributes['deduction'] ?? 0);
        
        if (systemflag('walletType') == 'Coin') {
            $amount = $country != 'india' ? convertusdtocoin($usdtoinrvalue) : convertinrtocoin($this->attributes['deduction'] ?? 0);
        }
        return $amount;
    }

    public function getChatRateAttribute($val)
    {
        $usdtoinrvalue = convertinrtousd($this->attributes['chatRate'] ?? 0, $this->inr_usd_conversion_rate ?: 1);
        $country = 'india';
        $user = authcheck() ?: Auth::guard('api')->user();

        if ($user) {
            $authCountryCode = $user->countryCode ?? '';
            $country = strtolower($authCountryCode) == '+91' ? 'india' : 'international';
        } elseif (Auth::guard('web')->user()) {
            $country = 'india';
        }

        $amount = $country != 'india' ? $usdtoinrvalue : ($this->attributes['chatRate'] ?? 0);
        
        if (systemflag('walletType') == 'Coin') {
            $amount = $country != 'india' ? convertusdtocoin($usdtoinrvalue) : convertinrtocoin($this->attributes['chatRate'] ?? 0);
        }
        return $amount;
    }
}
