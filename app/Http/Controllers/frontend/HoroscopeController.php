<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Horoscope;
use App\Models\MstControl;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use App\Traits\InternalApiTrait;
use DateTime;

class HoroscopeController extends Controller
{
    use InternalApiTrait;

    public function horoScope(Request $request)
    {
        Artisan::call('cache:clear');
        $gethoroscopesign = $this->getInternalHoroscopeSign();

        return view('frontend.pages.horoscopesign', [
            'gethoroscopesign' => $gethoroscopesign,
        ]);
    }

    public function dailyHoroscope(Request $request, $slug)
    {
        $horoscopeSignId = DB::table('hororscope_signs')->where('slug', $slug)->first();

        if (!$horoscopeSignId) {
            abort(404);
        }

        Artisan::call('cache:clear');
        $gethoroscopesign = $this->getInternalHoroscopeSign();

        $horoscope = $this->getFrontendHoroscopeData($horoscopeSignId->id);

        $signRcd = DB::table('hororscope_signs')->where('id', $horoscopeSignId->id)->get();
        foreach ($signRcd as $sign) {
            if ($sign->image) {
                if (!preg_match('/^https?:\/\//', $sign->image)) {
                    $imagePath = str_replace('public/', '', $sign->image);
                    $sign->image = asset($imagePath);
                }
            }
        }

        return view('frontend.pages.dailyhoroscope', [
            'horoscope' => $horoscope,
            'gethoroscopesign' => $gethoroscopesign,
            'signRcd' => $signRcd,
        ]);
    }

    private function getFrontendHoroscopeData($horoscopeSignId, $langcode = 'en')
    {
        $dt = Carbon::now()->format('Y-m-d');
        $mstData = MstControl::first();
        $astroApiCallType = $mstData->astro_api_call_type ?? null;

        $signRcd = DB::table('hororscope_signs')->where('id', $horoscopeSignId)->first();
        if (!$signRcd) {
            return ['message' => 'Sign not found', 'status' => 404];
        }

        $signName = $signRcd->name;
        $currentDate = new DateTime();
        $currentYear = $currentDate->format('Y');
        $currentDate->setISODate((int) $currentDate->format('o'), (int) $currentDate->format('W'), 1);
        $startOfWeekFormatted = $currentDate->format('Y-m-d');
        $currentDate->modify('+6 days');
        $endOfWeekFormatted = $currentDate->format('Y-m-d');

        $startOfYear = new DateTime("$currentYear-01-01");
        $startOfYearFormatted = $startOfYear->format('Y-m-d');
        $endOfYear = new DateTime("$currentYear-12-31");
        $endOfYearFormatted = $endOfYear->format('Y-m-d');

        $todayHoroscope = Horoscope::selectRaw('horoscopes.*, REPLACE(lucky_color_code, "#", "0xff") AS color_code')
            ->where('zodiac', $signName)
            ->whereDate('date', $dt)
            ->where('type', config('constants.DAILY_HORSCOPE'))
            ->where('langcode', $langcode)
            ->get();

        if ($todayHoroscope->isEmpty() && $langcode !== 'en') {
            $todayHoroscope = Horoscope::selectRaw('horoscopes.*, REPLACE(lucky_color_code, "#", "0xff") AS color_code')
                ->where('zodiac', $signName)
                ->whereDate('date', $dt)
                ->where('type', config('constants.DAILY_HORSCOPE'))
                ->where('langcode', 'en')
                ->get();
        }

        if ($todayHoroscope->isEmpty()) {
            $todayHoroscope = Horoscope::selectRaw('horoscopes.*, REPLACE(lucky_color_code, "#", "0xff") AS color_code')
                ->where('zodiac', $signName)
                ->where('type', config('constants.DAILY_HORSCOPE'))
                ->where('langcode', $langcode)
                ->orderByDesc('date')
                ->limit(1)
                ->get();
        }

        $weeklyHoroScope = Horoscope::selectRaw('horoscopes.*, REPLACE(lucky_color_code, "#", "0xff") AS color_code')
            ->where('zodiac', $signName)
            ->where('start_date', '>=', $startOfWeekFormatted)
            ->where('end_date', '<=', $endOfWeekFormatted)
            ->where('type', config('constants.WEEKLY_HORSCOPE'))
            ->where('langcode', $langcode)
            ->get();

        if ($weeklyHoroScope->isEmpty() && $langcode !== 'en') {
            $weeklyHoroScope = Horoscope::selectRaw('horoscopes.*, REPLACE(lucky_color_code, "#", "0xff") AS color_code')
                ->where('zodiac', $signName)
                ->where('start_date', '>=', $startOfWeekFormatted)
                ->where('end_date', '<=', $endOfWeekFormatted)
                ->where('type', config('constants.WEEKLY_HORSCOPE'))
                ->where('langcode', 'en')
                ->get();
        }

        $yearlyHoroScope = Horoscope::selectRaw('horoscopes.*, REPLACE(lucky_color_code, "#", "0xff") AS color_code')
            ->where('zodiac', $signName)
            ->whereYear('date', $currentYear)
            ->whereNotNull('month_range')
            ->where('type', config('constants.YEARLY_HORSCOPE'))
            ->where('langcode', $langcode)
            ->get();

        if ($yearlyHoroScope->isEmpty() && $langcode !== 'en') {
            $yearlyHoroScope = Horoscope::selectRaw('horoscopes.*, REPLACE(lucky_color_code, "#", "0xff") AS color_code')
                ->where('zodiac', $signName)
                ->whereYear('date', $currentYear)
                ->whereNotNull('month_range')
                ->where('type', config('constants.YEARLY_HORSCOPE'))
                ->where('langcode', 'en')
                ->get();
        }

        return [
            'message' => 'get daily Horoscope',
            'astroApiCallType' => $astroApiCallType,
            'vedicList' => [
                'todayHoroscope' => $todayHoroscope,
                'weeklyHoroScope' => $weeklyHoroScope,
                'yearlyHoroScope' => $yearlyHoroScope,
            ],
            'status' => 200,
        ];
    }
}
