<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\GroupPuja;
use Carbon\Carbon;
use Illuminate\Http\Request;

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
}
