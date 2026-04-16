<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\GroupPuja;
use App\Models\PujaChadhava;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GroupPujaController extends Controller
{
    public function groupPujaCategory(Request $request)
    {
        return $this->groupPujaList($request);
    }

    public function groupPujaList(Request $request, $id = null)
    {
        $groupPujalists = GroupPuja::where('puja_status', 1)
            ->orderBy('puja_start_time', 'ASC')
            ->orderBy('id', 'DESC')
            ->paginate(12);

        return view('frontend.pages.group-puja-list', compact('groupPujalists'));
    }

    public function groupPujaDetails($slug)
    {
        $groupPuja = GroupPuja::with('category')
            ->where('slug', $slug)
            ->where('puja_status', 1)
            ->firstOrFail();

        return view('frontend.pages.group-puja-details', compact('groupPuja'));
    }

    public function groupPujaChadhava($slug)
    {
        $groupPuja = GroupPuja::where('slug', $slug)
            ->where('puja_status', 1)
            ->firstOrFail();

        $chadhavas = PujaChadhava::where('group_puja_id', $groupPuja->id)
            ->where('isActive', 1)
            ->get();

        $gst = DB::table('systemflag')->where('name', 'Gst')->value('value') ?? 0;
        $currency = DB::table('systemflag')->where('name', 'currencySymbol')->value('value') ?? '₹';

        return view('frontend.pages.group-puja-chadhava', compact('groupPuja', 'chadhavas', 'gst', 'currency'));
    }

    public function allOfferings()
    {
        $groupPujas = GroupPuja::where('puja_status', 1)
            ->with(['chadhavas' => function($query) {
                $query->where('isActive', 1);
            }])
            ->has('chadhavas')
            ->orderBy('puja_start_time', 'ASC')
            ->get();

        $gst = DB::table('systemflag')->where('name', 'Gst')->value('value') ?? 0;
        $currency = DB::table('systemflag')->where('name', 'currencySymbol')->value('value') ?? '₹';

        return view('frontend.pages.all-offerings', compact('groupPujas', 'gst', 'currency'));
    }
}
