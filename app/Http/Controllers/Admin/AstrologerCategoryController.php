<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AstrologerCategory;
use App\Models\CourseCategory;
use App\Models\PujaCategory;
use App\Models\PujaSubCategory;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Helpers\StorageHelper;

class AstrologerCategoryController extends Controller
{
    public $limit = 15;
    public $paginationStart;
    public $path;
    public function addAstrolgerCategory()
    {
        return view('pages.astrologer-category-list');
    }


public function addAstrolgerCategoryApi(Request $req)
{
    try {
        // Validate input
        $validator = Validator::make($req->all(), [
            'name' => 'required|unique:astrologer_categories',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => $validator->getMessageBag()->toArray(),
            ]);
        }

        // Check if user is logged in
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }

        // Create category first (to get the ID)
        $astrologerCategory = AstrologerCategory::create([
            'name' => $req->name,
            'image' => '',
            'displayOrder' => null,
            'isActive' => 0,
            'isDelete' => 0,
            'createdBy' => Auth()->user()->id,
            'modifiedBy' => Auth()->user()->id,
        ]);

        $path = null;

        // If image uploaded, handle upload via StorageHelper
        if ($req->hasFile('image')) {
            $file = $req->file('image');
            $extension = $file->getClientOriginalExtension();
            $time = Carbon::now()->timestamp;
            $fileName = "astrologerCategory_{$astrologerCategory->id}_{$time}." . $extension;

            $uploadedPath = StorageHelper::uploadToActiveStorage(
                file_get_contents($file->getRealPath()),
                $fileName,
                'images'
            );
            $path = $uploadedPath;
        }

        // Save final image path
        $astrologerCategory->image = $path;
        $astrologerCategory->update();

        return redirect()->route('astrologerCategories')->with('message', 'Data added Successfully');
    } catch (Exception $e) {
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}


    public function getAstrolgerCategory(Request $request)
    {
        try {
            if (Auth::guard('web')->check()) {
                $page = $request->page ? $request->page : 1;
                $paginationStart = ($page - 1) * $this->limit;
                $categories = AstrologerCategory::query();
                $categoryCount = $categories->count();
                $categories->orderBy('id', 'DESC');
                $categories->skip($paginationStart);
                $categories->take($this->limit);
                $categories = $categories->get();
                $totalPages = ceil($categoryCount / $this->limit);
                $totalRecords = $categoryCount;
                $start = ($this->limit * ($page - 1)) + 1;
                $end = ($this->limit * ($page - 1)) + $this->limit < $totalRecords
                ? ($this->limit * ($page - 1)) + $this->limit : $totalRecords;
                return view(
                    'pages.astrologer-category-list',
                    compact('categories', 'totalPages', 'totalRecords', 'start', 'end', 'page'));
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
            return dd($e->getMessage());
        }
    }

    public function editAstrolgerCategory()
    {
        return view('pages.astrologer-category-list');
    }



public function editAstrolgerCategoryApi(Request $request)
{
    try {
        // Check login
        if (!Auth::guard('web')->check()) {
            return redirect('/admin/login');
        }

        // Find the category
        $astrologerCategory = AstrologerCategory::find($request->filed_id);
        if (!$astrologerCategory) {
            return back()->with('error', 'Astrologer category not found!');
        }

        $path = $astrologerCategory->image; // default old image

        // Handle new image upload
        if ($request->hasFile('image')) {
            // Delete old image from external storage (if exists)
            if ($astrologerCategory->image) {
                $this->deleteStoredFile($astrologerCategory->image);
            }

            // Prepare new file name
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $time = Carbon::now()->timestamp;
            $fileName = "astrologerCategory_{$astrologerCategory->id}_{$time}." . $extension;

            $path = StorageHelper::uploadToActiveStorage(
                file_get_contents($file->getRealPath()),
                $fileName,
                'images'
            );
        }

        // Update data
        $astrologerCategory->update([
            'name' => $request->name,
            'image' => $path,
            'displayOrder' => null,
            'modifiedBy' => Auth()->user()->id,
        ]);

        return redirect()->route('astrologerCategories')->with('message', 'Category updated successfully');
    } catch (Exception $e) {
        return back()->with('error', 'Something went wrong: ' . $e->getMessage());
    }
}

    public function astrologyCategoryStatus(Request $request)
    {
        return view('pages.astrologer-category-list');
    }

    public function astrologyCategoryStatusApi(Request $request)
    {
        try {
            $astrologerCategory = AstrologerCategory::find($request->status_id);
            if (Auth::guard('web')->check()) {
                $astrologerCategory->isActive = !$astrologerCategory->isActive;
                $astrologerCategory->update();
                return redirect()->route('astrologerCategories');
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
            return dd($e->getMessage());
        }
    }

    #--------------------------------------------------------------------------------------------------------------------------------

    public function pujaCategoryList(Request $request)
    {


        try {
            if (Auth::guard('web')->check()) {
                $page = $request->page ? $request->page : 1;
                $paginationStart = ($page - 1) * $this->limit;
                $categories = PujaCategory::query();
                $categoryCount = $categories->count();
                $categories->orderBy('sequence', 'ASC')->orderBy('id', 'DESC');
                $categories->skip($paginationStart);
                $categories->take($this->limit);
                $categories = $categories->get();
                $totalPages = ceil($categoryCount / $this->limit);
                $totalRecords = $categoryCount;
                $start = ($this->limit * ($page - 1)) + 1;
                $end = ($this->limit * ($page - 1)) + $this->limit < $totalRecords
                ? ($this->limit * ($page - 1)) + $this->limit : $totalRecords;
                return view(
                    'pages.puja-category',
                    compact('categories', 'totalPages', 'totalRecords', 'start', 'end', 'page'));
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
            return dd($e->getMessage());
        }

    }

    #-------------------------------------------------------------------------------------------------------------------------
    public function addPujaCategory(Request $req)
    {
        try {

            $validator = Validator::make($req->all(), [
                'name' => 'required|unique:puja_categories',
                'card_badge_text' => 'nullable|string|max:100',
                'card_description' => 'nullable|string|max:255',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'error' => $validator->getMessageBag()->toArray(),
                ]);
            }
            if (Auth::guard('web')->check()) {
                $pujaCategory = PujaCategory::create([
                    'name' => $req->name,
                    'image' => '',
                    'card_badge_text' => $req->card_badge_text,
                    'card_description' => $req->card_description,
                    'sequence' => $req->sequence ?? 0,
                    'displayOrder' => null,
                    'createdBy' => Auth()->user()->id,
                    'modifiedBy' => Auth()->user()->id,
                ]);

                $path = null;
                if ($req->hasFile('image')) {
                    $file = $req->file('image');
                    $time = Carbon::now()->timestamp;
                    $extension = $file->getClientOriginalExtension();
                    $fileName = "pujaCategory_{$pujaCategory->id}_{$time}.{$extension}";
                    
                    // Use StorageHelper to handle the upload (it will decide between local/S3 based on DB)
                    $path = StorageHelper::uploadToActiveStorage(file_get_contents($file), $fileName, 'images');
                }

                $pujaCategory->image = $path;
                $pujaCategory->card_badge_text = $req->card_badge_text;
                $pujaCategory->card_description = $req->card_description;
                $pujaCategory->update();
                
                return redirect()->route('puja-categories-list')->with('message', 'Data added Successfully');
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
            return dd($e->getMessage());
        }
    }

    #----------------------------------------------------------------------------------------------------------------------------------
    public function editPujaCategory(Request $request)
    {
        try {
            // return back()->with('error', 'This Option is disabled for Demo!');
            if (Auth::guard('web')->check()) {
                $pujaCategory = PujaCategory::find($request->filed_id);
                if (!$pujaCategory) {
                    return back()->with('error', 'Puja category not found!');
                }

                $path = $pujaCategory->image;

                if ($request->hasFile('image')) {
                    // Delete old image if it exists
                    if ($path && !Str::contains($path, 'default')) {
                        // If it's a local path like 'public/storage/images/...'
                        if (Str::startsWith($path, 'public/')) {
                             File::delete(base_path($path));
                        } else {
                             // Dynamic deletion for S3 etc would go here if StorageHelper supports it
                             // For now we focus on fixing the upload error
                        }
                    }

                    $file = $request->file('image');
                    $time = Carbon::now()->timestamp;
                    $extension = $file->getClientOriginalExtension();
                    $fileName = "pujaCategory_{$pujaCategory->id}_{$time}.{$extension}";
                    
                    $path = StorageHelper::uploadToActiveStorage(file_get_contents($file), $fileName, 'images');
                }

                $pujaCategory->name = $request->name;
                $pujaCategory->image = $path;
                $pujaCategory->card_badge_text = $request->card_badge_text;
                $pujaCategory->card_description = $request->card_description;
                $pujaCategory->sequence = $request->sequence ?? 0;
                $pujaCategory->update();
                
                return redirect()->route('puja-categories-list')->with('message', 'Category updated successfully');
            } else {
                return redirect('/admin/login');
            }

        } catch (Exception $e) {
            return dd($e->getMessage());
        }
    }

    #-----------------------------------------------------------------------------------------------------------------------------------
    public function PujaCategoryStatus(Request $request)
    {
        try {
            $astrologerCategory = PujaCategory::find($request->status_id);
            if (Auth::guard('web')->check()) {
                $astrologerCategory->isActive = !$astrologerCategory->isActive;
                $astrologerCategory->update();
                return redirect()->route('puja-categories-list');
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
          return back()->with('error',$e->getMessage());
        }
    }

    public function deletePujaCategory(Request $request)
    {
        try {
            if (!Auth::guard('web')->check()) {
                return redirect('/admin/login');
            }

            $pujaCategory = PujaCategory::find($request->del_id);
            if (!$pujaCategory) {
                return redirect()->route('puja-categories-list')->with('error', 'Puja category not found.');
            }

            foreach (PujaSubCategory::where('category_id', $pujaCategory->id)->get() as $subCategory) {
                $this->deleteStoredFile($subCategory->image);
                $subCategory->delete();
            }

            $this->deleteStoredFile($pujaCategory->image);
            $pujaCategory->delete();

            return redirect()->route('puja-categories-list')->with('message', 'Puja category deleted successfully.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    #------------------------------------------------------------------------------------------------------------------------------------
    public function pujaSubCategories(Request $request)
    {
        try {
            if (Auth::guard('web')->check()) {
                $page = $request->page ? $request->page : 1;
                $paginationStart = ($page - 1) * $this->limit;


                $AllCategories= PujaCategory::all();

                // Query to join partnerCategory with partnerSubCategory
                $categories = PujaSubCategory::query()
                ->join('puja_categories', 'puja_categories.id', '=', 'puja_subcategories.category_id')
                ->select('puja_categories.name as category_name', 'puja_subcategories.*')
                ->orderBy('puja_categories.id', 'DESC')
                ->skip($paginationStart)
                ->take($this->limit)
                ->get();

                $categoryCount = PujaSubCategory::count();
                $totalPages = ceil($categoryCount / $this->limit);
                $totalRecords = $categoryCount;
                $start = ($this->limit * ($page - 1)) + 1;
                $end = min(($this->limit * ($page - 1)) + $this->limit, $totalRecords);

                return view('pages.puja-subcategory', compact('AllCategories','categories', 'totalPages', 'totalRecords', 'start', 'end', 'page'));
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
           return back()->with('error',$e->getMessage());
        }
    }
    #------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

    public function addPujaSubCategory(Request $req)
    {

        try {
            $validator = Validator::make($req->all(), [
                'categoriesId' => 'required',
                'name' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'error' => $validator->getMessageBag()->toArray(),
                ]);
            }
            if (Auth::guard('web')->check()) {
                if (request('image')) {
                    $image = base64_encode(file_get_contents($req->file('image')));
                } else {
                    $image = null;
                }
                $pujaCategory = PujaSubCategory::create([
                    'category_id'=>$req->categoriesId,
                    'name' => $req->name,
                    'image' => '',
                ]);
                if ($image) {
                    $time = Carbon::now()->timestamp;
                    $imageName = 'pujaSubCategory_' . $pujaCategory->id . '_' . $time . '.png';
                    
                    try {
                        $path = StorageHelper::uploadToActiveStorage(base64_decode($image), $imageName, 'images');
                    } catch (\Exception $e) {
                         return back()->with('error', $e->getMessage());
                    }
                } else {
                    $path = null;
                }
                $pujaCategory->image = $path;
                $pujaCategory->update();
                return redirect()->route('puja-subcategories-list')->with('message', 'Data added Successfully');
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
           return back()->with('error',$e->getMessage());
        }
    }
    #--------------------------------------------------------------------------------------------------------------------------------------------------------

    public function editPujaSubCategory(Request $request)
    {
        try {
            if (Auth::guard('web')->check()) {
                $PujaSubCategory = PujaSubCategory::find($request->filed_id);
                if (request('image')) {
                    $image = base64_encode(file_get_contents($request->file('image')));
                } elseif ($PujaSubCategory->image) {
                    $image = $PujaSubCategory->image;
                } else {
                    $image = null;
                }

                if ($PujaSubCategory) {
                    if ($image) {
                        if (Str::contains($image, 'storage') || Str::contains($image, 'http')) {
                            $path = $image;
                        } else {
                            $time = Carbon::now()->timestamp;
                            $imageName = 'PujaSubCategory_' . $request->filed_id . '_' . $time . '.png';
                            
                            // Delete old image
                            if ($PujaSubCategory->image) {
                                $oldPath = public_path(str_replace('public/', '', $PujaSubCategory->image));
                                if (file_exists($oldPath) && is_file($oldPath)) {
                                    unlink($oldPath);
                                }
                            }

                            try {
                                $path = StorageHelper::uploadToActiveStorage(base64_decode($image), $imageName, 'images');
                            } catch (\Exception $e) {
                                return back()->with('error', $e->getMessage());
                            }
                        }
                    } else {
                        $path = null;
                    }
                    // dd($request->categoriesId);
                    $PujaSubCategory->category_id = $request->categoriesId;
                    $PujaSubCategory->name = $request->name;
                    $PujaSubCategory->image = $path;
                    $PujaSubCategory->update();
                    return redirect()->route('puja-subcategories-list');
                }
            } else {
                return redirect('/admin/login');
            }

        } catch (Exception $e) {
           return back()->with('error',$e->getMessage());
        }
    }

    #----------------------------------------------------------------------------------------------------------------------------------------------------------
    public function PujaSubCategoryStatus(Request $request)
    {

        try {
            $PujaSubCategory = PujaSubCategory::find($request->status_id);
            if (Auth::guard('web')->check()) {
                $PujaSubCategory->isActive = !$PujaSubCategory->isActive;
                $PujaSubCategory->update();
                return redirect()->route('puja-subcategories-list');
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
            return back()->with('error',$e->getMessage());
        }
    }

    public function deletePujaSubCategory(Request $request)
    {
        try {
            if (!Auth::guard('web')->check()) {
                return redirect('/admin/login');
            }

            $pujaSubCategory = PujaSubCategory::find($request->del_id);
            if (!$pujaSubCategory) {
                return redirect()->route('puja-subcategories-list')->with('error', 'Puja subcategory not found.');
            }

            $this->deleteStoredFile($pujaSubCategory->image);
            $pujaSubCategory->delete();

            return redirect()->route('puja-subcategories-list')->with('message', 'Puja subcategory deleted successfully.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    private function deleteStoredFile($path)
    {
        if (!$path) {
            return;
        }

        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return;
        }

        if (File::exists(base_path($path))) {
            File::delete(base_path($path));
        }

        if (File::exists(public_path(ltrim($path, '/')))) {
            File::delete(public_path(ltrim($path, '/')));
        }
    }
    #-----------------------------------------------------------------------------------------------------------------------------------------

     #--------------------------------------------------------------------------------------------------------------------------------

     public function courseCategoryList(Request $request)
     {


         try {
             if (Auth::guard('web')->check()) {
                 $page = $request->page ? $request->page : 1;
                 $paginationStart = ($page - 1) * $this->limit;
                 $categories = CourseCategory::query();
                 $categoryCount = $categories->count();
                 $categories->orderBy('id', 'DESC');
                 $categories->skip($paginationStart);
                 $categories->take($this->limit);
                 $categories = $categories->get();
                 $totalPages = ceil($categoryCount / $this->limit);
                 $totalRecords = $categoryCount;
                 $start = ($this->limit * ($page - 1)) + 1;
                 $end = ($this->limit * ($page - 1)) + $this->limit < $totalRecords
                 ? ($this->limit * ($page - 1)) + $this->limit : $totalRecords;
                 return view(
                     'pages.course-category',
                     compact('categories', 'totalPages', 'totalRecords', 'start', 'end', 'page'));
             } else {
                 return redirect('/admin/login');
             }
         } catch (Exception $e) {
             return back()->with('error',$e->getMessage());
         }

     }

     #-------------------------------------------------------------------------------------------------------------------------
     public function addCourseCategory(Request $req)
     {
         try {

             $validator = Validator::make($req->all(), [
                 'name' => 'required|unique:course_categories',
             ]);
             if ($validator->fails()) {
                 return response()->json([
                     'error' => $validator->getMessageBag()->toArray(),
                 ]);
             }
             if (Auth::guard('web')->check()) {
                 if (request('image')) {
                     $image = base64_encode(file_get_contents($req->file('image')));
                 } else {
                     $image = null;
                 }
                 $courseCategory = CourseCategory::create([
                     'name' => $req->name,
                     'image' => '',
                     'created_at' => Carbon::now(),
                     'updated_at' => Carbon::now(),
                 ]);
                 if ($image) {
                     $time = Carbon::now()->timestamp;
                     $imageName = 'courseCategory_' . $courseCategory->id . '_' . $time . '.png';
                     
                     try {
                         $path = StorageHelper::uploadToActiveStorage(base64_decode($image), $imageName, 'images');
                     } catch (\Exception $e) {
                          return back()->with('error', $e->getMessage());
                     }
                 } else {
                     $path = null;
                 }
                 $courseCategory->image = $path;
                 $courseCategory->update();
                 return redirect()->route('course-categories-list')->with('message', 'Data added Successfully');
             } else {
                 return redirect('/admin/login');
             }
         } catch (Exception $e) {
             return back()->with('error',$e->getMessage());
         }
     }

     #----------------------------------------------------------------------------------------------------------------------------------

    public function editCourseCategory(Request $request)
    {
        try {
            // return back()->with('error', 'This Option is disabled for Demo!');
            if (Auth::guard('web')->check()) {

                $courseCategory = CourseCategory::find($request->filed_id);
                if (request('image')) {
                    $image = base64_encode(file_get_contents($request->file('image')));
                } elseif ($courseCategory->image) {
                    $image = $courseCategory->image;
                } else {
                    $image = null;
                }

                if ($courseCategory) {
                    if ($image) {
                        if (Str::contains($image, 'storage') || Str::contains($image, 'http')) {
                            $path = $image;
                        } else {
                            $time = Carbon::now()->timestamp;
                            $imageName = 'courseCategory_' . $request->filed_id . '_' . $time . '.png';
                            
                            // Delete old image
                            if ($courseCategory->image) {
                                $oldPath = public_path(str_replace('public/', '', $courseCategory->image));
                                if (file_exists($oldPath) && is_file($oldPath)) {
                                    unlink($oldPath);
                                }
                            }

                            try {
                                $path = StorageHelper::uploadToActiveStorage(base64_decode($image), $imageName, 'images');
                            } catch (\Exception $e) {
                                return back()->with('error', $e->getMessage());
                            }
                        }
                    } else {
                        $path = null;
                    }
                    $courseCategory->name = $request->name;
                    $courseCategory->image = $path;
                    $courseCategory->update();
                    return redirect()->route('course-categories-list');
                }
            } else {
                return redirect('/admin/login');
            }

        } catch (Exception $e) {
            return back()->with('error',$e->getMessage());
        }
    }

    #-----------------------------------------------------------------------------------------------------------------------------------
    public function CourseCategoryStatus(Request $request)
    {
        try {
            $astrologerCategory = CourseCategory::find($request->status_id);
            if (Auth::guard('web')->check()) {
                $astrologerCategory->isActive = !$astrologerCategory->isActive;
                $astrologerCategory->update();
                return redirect()->route('course-categories-list');
            } else {
                return redirect('/admin/login');
            }
        } catch (Exception $e) {
            return back()->with('error',$e->getMessage());
        }
    }

    #------------------------------------------------------------------------------------------------------------------------------------


}
