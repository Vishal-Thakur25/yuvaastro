<?php

namespace App\Http\Controllers\Admin;

use App\Models\PujaChadhava;
use App\Helpers\StorageHelper;
use App\Http\Controllers\Controller;
use App\Models\GroupPuja;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

if (!defined('LOGINPATH')) {
    define('LOGINPATH', '/admin/login');
}

class GroupPujaController extends Controller
{
    public $limit = 15;

    public function addGroupPuja()
    {
        return view('pages.add-group-puja');
    }

    public function getGroupPujaList(Request $request)
    {
        try {
            if (!Auth::guard('web')->check()) {
                return redirect(LOGINPATH);
            }

            $page = $request->page ?? 1;
            $paginationStart = ($page - 1) * $this->limit;
            $query = GroupPuja::orderBy('id', 'DESC');

            $totalRecords = $query->count();
            $totalPages = (int) ceil($totalRecords / $this->limit);
            $start = ($this->limit * ($page - 1)) + 1;
            $end = min(($this->limit * $page), $totalRecords);

            $groupPujalist = $query->skip($paginationStart)->take($this->limit)->get();

            return view('pages.group-puja-list', compact('groupPujalist', 'totalPages', 'totalRecords', 'start', 'end', 'page'));
        } catch (Exception $e) {
            return dd($e->getMessage());
        }
    }

    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'puja_name' => 'required|string|max:255',
                'puja_description' => 'required|string',
                'place' => 'required|string|max:255',
                'puja_start_time' => 'nullable|date',
                'puja_benefits' => 'nullable|string',
                'puja_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
                'puja_price' => 'required|numeric|min:0',
                'category_id' => 'nullable|integer',
                'zoom_link' => 'nullable|url',
                'extra_images' => 'nullable|array|max:3',
                'extra_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput()->with('error', 'Please fix the errors below.');
            }

            if (!Auth::guard('web')->check()) {
                return redirect(LOGINPATH);
            }

            $imagePath = null;
            if ($request->hasFile('puja_image')) {
                $file = $request->file('puja_image');
                $imageContent = file_get_contents($file->getRealPath());
                $extension = $file->getClientOriginalExtension() ?? 'png';
                $imageName = 'group_puja_' . time() . rand() . '.' . $extension;
                $imagePath = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'group_puja_images');
            }

            $extraImagePaths = [];
            if ($request->hasFile('extra_images')) {
                foreach ($request->file('extra_images') as $file) {
                    if (count($extraImagePaths) >= 3) {
                        break;
                    }
                    $imageContent = file_get_contents($file->getRealPath());
                    $extension = $file->getClientOriginalExtension() ?? 'png';
                    $imageName = 'group_puja_extra_' . time() . rand() . '.' . $extension;
                    $extraImagePaths[] = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'group_puja_images');
                }
            }

            $slug = Str::slug($request->puja_name, '-');
            $originalSlug = $slug;
            $counter = 1;

            while (DB::table('group_pujas')->where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            $newGroupPuja = GroupPuja::create([
                'puja_name' => $request->puja_name,
                'slug' => $slug,
                'puja_description' => $request->puja_description,
                'place' => $request->place,
                'puja_start_time' => $request->puja_start_time ? Carbon::parse($request->puja_start_time) : null,
                'puja_benefits' => $request->puja_benefits,
                'puja_image' => $imagePath,
                'puja_status' => 1,
                'created_by' => 'admin',
                'puja_price' => $request->puja_price,
                'category_id' => $request->category_id,
                'zoom_link' => $request->zoom_link,
                'extra_images' => $extraImagePaths,
            ]);

            // Handle Chadhava
            if ($request->has('chadhava_name')) {
                foreach ($request->chadhava_name as $index => $name) {
                    if ($name) {
                        $chadhavaImagePath = null;
                        if ($request->hasFile("chadhava_image.$index")) {
                            $file = $request->file("chadhava_image.$index");
                            $imageContent = file_get_contents($file->getRealPath());
                            $extension = $file->getClientOriginalExtension() ?? 'png';
                            $imageName = 'chadhava_' . time() . rand() . '.' . $extension;
                            $chadhavaImagePath = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'group_puja_images');
                        }

                        PujaChadhava::create([
                            'group_puja_id' => $newGroupPuja->id,
                            'chadhava_name' => $name,
                            'chadhava_price' => $request->chadhava_price[$index] ?? 0,
                            'chadhava_image' => $chadhavaImagePath,
                            'isActive' => 1,
                        ]);
                    }
                }
            }

            return redirect()->route('group-puja-list')->with('success', 'Group Puja added successfully!');
        } catch (Exception $e) {
            return dd($e->getMessage());
        }
    }

    public function editGroupPuja($id)
    {
        $groupPuja = GroupPuja::findOrFail($id);

        return view('pages.add-group-puja', compact('groupPuja'));
    }

    public function viewGroupPuja($id)
    {
        $groupPuja = GroupPuja::with('category')->findOrFail($id);

        return view('pages.view-group-puja', compact('groupPuja'));
    }

    public function update(Request $request, $id)
    {
        try {
            $validator = Validator::make($request->all(), [
                'puja_name' => 'required|string|max:255',
                'puja_description' => 'required|string',
                'place' => 'required|string|max:255',
                'puja_start_time' => 'nullable|date',
                'puja_benefits' => 'nullable|string',
                'puja_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
                'puja_price' => 'required|numeric|min:0',
                'category_id' => 'nullable|integer',
                'zoom_link' => 'nullable|url',
                'extra_images' => 'nullable|array|max:3',
                'extra_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput()->with('error', 'Please fix the errors below.');
            }

            if (!Auth::guard('web')->check()) {
                return redirect(LOGINPATH);
            }

            $groupPuja = GroupPuja::findOrFail($id);
            $imagePath = $request->input('existing_image', $groupPuja->puja_image);

            if ($request->hasFile('puja_image')) {
                $this->deletePujaImage($groupPuja->puja_image);
                $file = $request->file('puja_image');
                $imageContent = file_get_contents($file->getRealPath());
                $extension = $file->getClientOriginalExtension() ?? 'png';
                $imageName = 'group_puja_' . time() . rand() . '.' . $extension;
                $imagePath = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'group_puja_images');
            }

            $extraImagePaths = $groupPuja->extra_images ?? [];
            if ($request->hasFile('extra_images')) {
                foreach ($extraImagePaths as $oldExtraPath) {
                    $this->deletePujaImage($oldExtraPath);
                }
                $extraImagePaths = [];
                foreach ($request->file('extra_images') as $file) {
                    if (count($extraImagePaths) >= 3) {
                        break;
                    }
                    $imageContent = file_get_contents($file->getRealPath());
                    $extension = $file->getClientOriginalExtension() ?? 'png';
                    $imageName = 'group_puja_extra_' . time() . rand() . '.' . $extension;
                    $extraImagePaths[] = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'group_puja_images');
                }
            }

            $slug = Str::slug($request->puja_name, '-');
            $originalSlug = $slug;
            $counter = 1;

            while (DB::table('group_pujas')->where('slug', $slug)->where('id', '!=', $id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            $groupPuja->update([
                'puja_name' => $request->puja_name,
                'slug' => $slug,
                'puja_description' => $request->puja_description,
                'place' => $request->place,
                'puja_start_time' => $request->puja_start_time ? Carbon::parse($request->puja_start_time) : null,
                'puja_benefits' => $request->puja_benefits,
                'puja_image' => $imagePath,
                'puja_price' => $request->puja_price,
                'category_id' => $request->category_id,
                'zoom_link' => $request->zoom_link,
                'extra_images' => $extraImagePaths,
            ]);

            // Sync Chadhava
            $submittedIds = $request->chadhava_id ?? [];
            PujaChadhava::where('group_puja_id', $groupPuja->id)->whereNotIn('id', $submittedIds)->delete();

            if ($request->has('chadhava_name')) {
                foreach ($request->chadhava_name as $index => $name) {
                    if ($name) {
                        $chadhavaId = $request->chadhava_id[$index] ?? null;
                        $chadhavaData = [
                            'group_puja_id' => $groupPuja->id,
                            'chadhava_name' => $name,
                            'chadhava_price' => $request->chadhava_price[$index] ?? 0,
                            'isActive' => 1,
                        ];

                        if ($request->hasFile("chadhava_image.$index")) {
                            $file = $request->file("chadhava_image.$index");
                            $imageContent = file_get_contents($file->getRealPath());
                            $extension = $file->getClientOriginalExtension() ?? 'png';
                            $imageName = 'chadhava_' . time() . rand() . '.' . $extension;
                            $chadhavaData['chadhava_image'] = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'group_puja_images');
                        }

                        if ($chadhavaId) {
                            PujaChadhava::where('id', $chadhavaId)->update($chadhavaData);
                        } else {
                            PujaChadhava::create($chadhavaData);
                        }
                    }
                }
            }

            return redirect()->route('group-puja-list')->with('success', 'Group Puja updated successfully!');
        } catch (Exception $e) {
            return dd($e->getMessage());
        }
    }

    public function GroupPujaStatus(Request $request)
    {
        try {
            if (!Auth::guard('web')->check()) {
                return redirect(LOGINPATH);
            }

            $groupPuja = GroupPuja::findOrFail($request->status_id);
            $groupPuja->puja_status = !((bool) $groupPuja->puja_status);
            $groupPuja->save();

            return redirect()->route('group-puja-list');
        } catch (Exception $e) {
            return dd($e->getMessage());
        }
    }

    public function deleteGroupPuja(Request $request)
    {
        try {
            if (!Auth::guard('web')->check()) {
                return redirect(LOGINPATH);
            }

            $groupPuja = GroupPuja::find($request->del_id);
            if ($groupPuja) {
                $this->deletePujaImage($groupPuja->puja_image);
                if (!empty($groupPuja->extra_images)) {
                    foreach ($groupPuja->extra_images as $extraPath) {
                        $this->deletePujaImage($extraPath);
                    }
                }
                $groupPuja->delete();
            }

            return redirect()->back();
        } catch (Exception $e) {
            return dd($e->getMessage());
        }
    }

    private function deletePujaImage($path): void
    {
        if (empty($path)) {
            return;
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            $parsedPath = parse_url($path, PHP_URL_PATH);
            if (empty($parsedPath)) {
                return;
            }
            $path = ltrim($parsedPath, '/');
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        $candidates = [
            $path,
            base_path($path),
            public_path(ltrim($path, '/')),
            public_path(str_replace('public/', '', ltrim($path, '/'))),
        ];

        foreach ($candidates as $candidate) {
            if ($candidate && !filter_var($candidate, FILTER_VALIDATE_URL) && File::exists($candidate)) {
                File::delete($candidate);
                return;
            }
        }
    }
}
