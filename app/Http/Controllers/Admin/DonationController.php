<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::with('user')->orderBy('created_at', 'desc')->paginate(10);
        return view('pages.donations.index', compact('donations'));
    }

    public function announcementBar()
    {
        $settings = DB::table('systemflag')->where('flagGroupId', 100)->get();
        return view('pages.donations.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        foreach ($request->settings as $name => $value) {
            DB::table('systemflag')->where('name', $name)->update(['value' => $value]);
        }
        return redirect()->back()->with('success', 'Settings updated successfully');
    }
}
