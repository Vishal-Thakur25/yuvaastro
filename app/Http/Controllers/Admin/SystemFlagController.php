<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminModel\Language;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Models\MstControl;

class SystemFlagController extends Controller
{
    public function getSystemFlag(Request $req)
    {
    // dd('hello systemflag')
    try {
        if (Auth::guard('web')->check()) {
            $flagGroup = DB::table('flaggroup')->whereNull('parentFlagGroupId')->get();

            for ($i = 0; $i < count($flagGroup); $i++) {
                $subGroup = DB::table('flaggroup')
                    ->where('viewenable', 1)
                    ->where('parentFlagGroupId', $flagGroup[$i]->id)
                    ->get();

                if ($subGroup && count($subGroup) > 0) {
                    for ($j = 0; $j < count($subGroup); $j++) {
                        $systemFlag = DB::table('systemflag')
                            ->where('isActive', 1)
                            ->where('flagGroupId', $subGroup[$j]->id)
                            ->get();
                        $subGroup[$j]->systemFlag = $systemFlag;
                    }

                    $flagGroup[$i]->subGroup = $subGroup;

                    $systemFlag = DB::table('systemflag')
                        ->where('flagGroupId', $flagGroup[$i]->id)
                        ->get();
                    $flagGroup[$i]->systemFlag = $systemFlag;
                } else {
                    $systemFlag = DB::table('systemflag')
                        ->where('flagGroupId', $flagGroup[$i]->id)
                        ->get();
                    $flagGroup[$i]->systemFlag = $systemFlag;
                    $flagGroup[$i]->subGroup = [];
                }
            }
            $language = Language::query()->get();
            $mstData = MstControl::query()->get();
            $astroApiCallType = isset($mstData[0]) ? $mstData[0]->astro_api_call_type : null;

            return view('pages.system-flag', compact('flagGroup', 'language', 'astroApiCallType'));
        } else {
            return redirect('/admin/login');
        }
    } catch (\Exception $e) {
        return $e->getMessage();
    }
    }

    public function editSystemFlag(Request $req)
    {
        // dd($req);
        try {
            if (Auth::guard('web')->check()) {
                $flaggroups = $req->input('flaggroups');
                foreach ($flaggroups as $subGroupId => $data) {
                    $isActive = $data['isActive'] ?? 0; // Default to 0 if not present

                    DB::table('flaggroup')
                        ->where('id', '=', $data['id'])
                        ->update(['isActive' => $isActive]);
                }
                \Log::debug('SystemFlag Full Request', ['all' => $req->all(), 'files' => $req->allFiles()]);
                foreach ($req->group as $groupIndex => $flag) {
                    if (array_key_exists('systemFlag', $flag) && count($flag['systemFlag']) > 0) {
                        foreach ($flag['systemFlag'] as $systemFlagIndex => $flagvalue) {
                            $filePath = "group.{$groupIndex}.systemFlag.{$systemFlagIndex}.value";
                            if (array_key_exists('valueType', $flagvalue) && $flagvalue['valueType'] == 'File') {
                                \Log::debug("Checking file at {$filePath}", [
                                    'hasFile' => $req->hasFile($filePath),
                                    'fileData' => $req->file($filePath)
                                ]);
                            }
                            if (array_key_exists('value', $flagvalue)) {

                                // --- STORAGE PROVIDER LOGIC START ---
                            if ($flagvalue['name'] === 'storege_provider') {
                                // Reset all providers to isActive = 0
                                DB::table('flaggroup')
                                    ->whereIn('flagGroupName', ['google_bucket', 'aws_bucket', 'digital_ocean'])
                                    ->update(['isActive' => 0]);

                                // Set selected provider to isActive = 1
                                DB::table('flaggroup')
                                    ->where('flagGroupName', $flagvalue['value'])
                                    ->update(['isActive' => 1]);
                            }
                            // --- STORAGE PROVIDER LOGIC END ---
                            
                                if (array_key_exists('valueType', $flagvalue)) {
                                    if ($flagvalue['valueType'] == 'File') {
                                        if ($req->hasFile("group.{$groupIndex}.systemFlag.{$systemFlagIndex}.value")) {
                                            $file = $req->file("group.{$groupIndex}.systemFlag.{$systemFlagIndex}.value");
                                            $sysFile = DB::Table('systemflag')->where('name', $flagvalue['name'])->first();
                                            $time = Carbon::now()->timestamp;
                                            $destinationpath = 'public/storage/images/';
                                            $imageName = $flagvalue['name'];
                                            $path = $destinationpath . $imageName . $time . '.png';
                                            if ($sysFile && $sysFile->value && File::exists($sysFile->value)) {
                                                File::delete($sysFile->value);
                                            }
                                            $file->move(base_path($destinationpath), $imageName . $time . '.png');
                                            $flagvalue['value'] = $path;
                                        } else {
                                            $flagvalue['value'] = DB::Table('systemflag')->where('name', $flagvalue['name'])->value('value');
                                        }
                                    }
                                    if ($flagvalue['valueType'] == 'MultiSelect') {
                                        $flagvalue['value'] = implode(',', $flagvalue['value']);
                                    }
                                    if ($flagvalue['valueType'] == 'Video') {
                                        if ($req->hasFile("group.{$groupIndex}.systemFlag.{$systemFlagIndex}.value")) {
                                            $file = $req->file("group.{$groupIndex}.systemFlag.{$systemFlagIndex}.value");
                                            $sysFile = DB::Table('systemflag')->where('name', $flagvalue['name'])->first();
                                            $time = Carbon::now()->timestamp;
                                            $destinationpath = 'public/storage/images/';
                                            $imageName = $flagvalue['name'];
                                            $path = $destinationpath . $imageName . $time . '.mp4';
                                            if ($sysFile && $sysFile->value && File::exists($sysFile->value)) {
                                                File::delete($sysFile->value);
                                            }
                                            $file->move(base_path($destinationpath), $imageName . $time . '.mp4');
                                            $flagvalue['value'] = $path;
                                        } else {
                                            // Handle cases where video might be disabled or value is empty
                                            $existingValue = DB::Table('systemflag')->where('name', $flagvalue['name'])->value('value');
                                            $flagvalue['value'] = $flagvalue['value'] ?? $existingValue;
                                        }
                                    }

                                }
                                $flagData = array(
                                    'value' => $flagvalue['value'],
                                );
                                DB::Table('systemflag')
                                    ->where('name', '=', $flagvalue['name'])
                                    ->update($flagData);
                            }
                        }
                    }
                    if (array_key_exists('subGroup', $flag) && count($flag['subGroup']) > 0) {
                        foreach ($flag['subGroup'] as $subGroupIndex => $flagvalue) {
                            foreach ($flagvalue['systemFlag'] as $sysInd => $sys) {
                                if (array_key_exists('value', $sys)) {
                                    if (array_key_exists('valueType', $sys)) {
                                        if ($sys['valueType'] == 'File') {
                                            if ($req->hasFile("group.{$groupIndex}.subGroup.{$subGroupIndex}.systemFlag.{$sysInd}.value")) {
                                                $val = $req->file("group.{$groupIndex}.subGroup.{$subGroupIndex}.systemFlag.{$sysInd}.value");
                                                $sysFile = DB::Table('systemflag')->where('name', $sys['name'])->first();
                                                $time = Carbon::now()->timestamp;
                                                $destinationpath = 'public/storage/images/';
                                                $imageName = $sys['name'];
                                                $path = $destinationpath . $imageName . $time . '.png';
                                                if ($sysFile && $sysFile->value && File::exists($sysFile->value)) {
                                                    File::delete($sysFile->value);
                                                }
                                                $val->move(base_path($destinationpath), $imageName . $time . '.png');
                                                $sys['value'] = $path;
                                            } else {
                                                $sys['value'] = DB::Table('systemflag')->where('name', $sys['name'])->value('value');
                                            }
                                        }
                                        if ($sys['valueType'] == 'MultiSelect') {
                                            $sys['value'] = implode(',', $sys['value']);
                                        }
                                        if ($sys['valueType'] == 'Video') {
                                            if ($req->hasFile("group.{$groupIndex}.subGroup.{$subGroupIndex}.systemFlag.{$sysInd}.value")) {
                                                $val = $req->file("group.{$groupIndex}.subGroup.{$subGroupIndex}.systemFlag.{$sysInd}.value");
                                                $sysFile = DB::Table('systemflag')->where('name', $sys['name'])->first();
                                                $time = Carbon::now()->timestamp;
                                                $destinationpath = 'public/storage/images/';
                                                $imageName = $sys['name'];
                                                $path = $destinationpath . $imageName . $time . '.mp4';
                                                if ($sysFile && $sysFile->value && File::exists($sysFile->value)) {
                                                    File::delete($sysFile->value);
                                                }
                                                $val->move(base_path($destinationpath), $imageName . $time . '.mp4');
                                                $sys['value'] = $path;
                                            } else {
                                                // Handle cases where video might be disabled or value is empty
                                                $existingValue = DB::Table('systemflag')->where('name', $sys['name'])->value('value');
                                                $sys['value'] = $sys['value'] ?? $existingValue;
                                            }
                                        }
                                    }
                                    $flagData = array(
                                        'value' => $sys['value'],
                                    );
                                    DB::Table('systemflag')
                                        ->where('name', '=', $sys['name'])
                                        ->update($flagData);
                                }
                            }
                        }
                    }
                }

                return response()->json([
                    'success' => "SystemFlag Update",
                ]);
            } else {
                return redirect('/admin/login');
            }
        } catch (\Exception$e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
