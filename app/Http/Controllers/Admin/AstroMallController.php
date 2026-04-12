<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Helpers\StorageHelper;
use App\Models\UserModel\AstromallProduct;
use App\Models\UserModel\ProductCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
if (!defined('LOGINPATH')) if (!defined('LOGINPATH')) define('LOGINPATH', '/admin/login');

class AstroMallController extends Controller
{
    public $path;
    public $limit = 8;
    public $paginationStart;
    public function addAstroMall()
    {
        return view('pages.astroMall');
    }

    public function addAstroMallApi(Request $req)
    {
        try {
            $validator = Validator::make($req->all(), [
                'name' => 'required|unique:product_categories',
                'categoryImage' => 'required',
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'error' => $validator->getMessageBag()->toArray(),
                ]);
            }
            if (Auth::guard('web')->check()) {
                if (request('categoryImage')) {
                    $image = base64_encode(file_get_contents($req->file('categoryImage')));
                } else {
                    $image = null;
                }
                $productCategory = ProductCategory::create([
                    'name' => $req->name,
                    'displayOrder' => null,
                    'categoryImage' => '',
                    'createdBy' => Auth()->user()->id,
                    'modifiedBy' => Auth()->user()->id,
                ]);

                // Handle categoryImage upload
                $path = null;
                $time = Carbon::now()->timestamp;
        
                if ($req->hasFile('categoryImage')) {
                    $imageContent = file_get_contents($req->file('categoryImage')->getRealPath());
                    $extension = $req->file('categoryImage')->getClientOriginalExtension() ?? 'png';
                    $imageName = 'catimg_' . $time . '.' . $extension;
        
                    try {
                        // Upload to active storage (local / external)
                        $path = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'categoryImage');
                    } catch (\Exception $ex) {
                        return response()->json(['error' => $ex->getMessage()]);
                    }
                }

                $productCategory->categoryImage = $path;
                $productCategory->update();
                return redirect()->route('productCategories');
            } else {
                return redirect(LOGINPATH);
            }
        } catch (\Exception $e) {
            return dd($e->getMessage());
        }
    }

    //Get AstroMall
    public function getastroMall(Request $request)
    {

        try {
            if (Auth::guard('web')->check()) {
                $page = $request->page ? $request->page : 1;
                $paginationStart = ($page - 1) * $this->limit;
                $productCategory = ProductCategory::query();
                $searchString = $request->searchString ? $request->searchString : null;
                if ($searchString) {
                    $productCategory->whereRaw(sql:"name LIKE '%" . $request->searchString . "%' ");
                }
                $productCategoryCount = $productCategory->count();
                $productCategory = $productCategory->skip($paginationStart);
                $productCategory = $productCategory->take($this->limit);
                $totalPages = ceil($productCategoryCount / $this->limit);
                $totalRecords = $productCategoryCount;
                $productCategory->orderBy('id', 'DESC');
                $astroMall = $productCategory->get();
                $start = ($this->limit * ($page - 1)) + 1;
                $end = ($this->limit * ($page - 1)) + $this->limit < $totalRecords ? ($this->limit * ($page - 1)) + $this->limit : $totalRecords;
                return view('pages.astroMall', compact('astroMall', 'searchString', 'totalPages', 'totalRecords', 'start', 'end', 'page'));
            } else {
                return redirect(LOGINPATH);
            }
        } catch (\Exception $e) {
            return dd($e->getMessage());
        }
    }

    //Get AstroMall Category

    public function getastroMallCategory(Request $request)
    {

        try {
            if (Auth::guard('web')->check()) {
                $productCategory = ProductCategory::query()->get();
                return view('pages.add-product')->with(['result' => $productCategory]);
            } else {
                return redirect(LOGINPATH);
            }
        } catch (\Exception $e) {
            return dd($e->getMessage());
        }
    }

    // Subcategories management
    public function getProductSubCategories(Request $request)
    {
        try {
            if (Auth::guard('web')->check()) {
                $page = $request->page ? $request->page : 1;
                $paginationStart = ($page - 1) * $this->limit;
                
                $query = \App\Models\UserModel\ProductSubCategory::with('category');
                
                $searchString = $request->searchString ? $request->searchString : null;
                if ($searchString) {
                    $query->where('name', 'LIKE', '%' . $searchString . '%');
                }
                
                $totalRecords = $query->count();
                $subCategories = $query->orderBy('id', 'DESC')
                    ->skip($paginationStart)
                    ->take($this->limit)
                    ->get();
                
                $totalPages = ceil($totalRecords / $this->limit);
                $start = ($this->limit * ($page - 1)) + 1;
                $end = min(($this->limit * ($page - 1)) + $this->limit, $totalRecords);
                
                $categories = ProductCategory::where('isActive', 1)->get();
                
                return view('pages.productSubCategory', compact('subCategories', 'categories', 'searchString', 'totalPages', 'totalRecords', 'start', 'end', 'page'));
            } else {
                return redirect(LOGINPATH);
            }
        } catch (\Exception $e) {
            return dd($e->getMessage());
        }
    }

    public function addProductSubCategoryApi(Request $req)
    {
        try {
            if (Auth::guard('web')->check()) {
                $validator = Validator::make($req->all(), [
                    'name' => 'required',
                    'product_category_id' => 'required',
                    'subCategoryImage' => 'nullable|image',
                ]);
                
                if ($validator->fails()) {
                    return response()->json(['error' => $validator->getMessageBag()->toArray()]);
                }

                $path = null;
                if ($req->hasFile('subCategoryImage')) {
                    $imageContent = file_get_contents($req->file('subCategoryImage')->getRealPath());
                    $extension = $req->file('subCategoryImage')->getClientOriginalExtension() ?? 'png';
                    $time = Carbon::now()->timestamp;
                    $imageName = 'subcatimg_' . $time . '.' . $extension;
                    $path = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'subCategoryImage');
                }

                \App\Models\UserModel\ProductSubCategory::create([
                    'name' => $req->name,
                    'product_category_id' => $req->product_category_id,
                    'subCategoryImage' => $path,
                    'isActive' => 1,
                    'createdBy' => Auth::user()->id,
                    'modifiedBy' => Auth::user()->id,
                ]);

                return response()->json(['success' => 'Subcategory added successfully']);
            } else {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function editProductSubCategoryApi(Request $request)
    {
        try {
            if (Auth::guard('web')->check()) {
                $subCategory = \App\Models\UserModel\ProductSubCategory::find($request->filed_id);
                if (!$subCategory) {
                    return response()->json(['error' => 'Subcategory not found'], 404);
                }

                $path = $subCategory->subCategoryImage;
                if ($request->hasFile('subCategoryImage')) {
                    $imageContent = file_get_contents($request->file('subCategoryImage')->getRealPath());
                    $extension = $request->file('subCategoryImage')->getClientOriginalExtension() ?? 'png';
                    $time = Carbon::now()->timestamp;
                    $imageName = 'subcatimg_' . $time . '.' . $extension;
                    $path = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'subCategoryImage');
                }

                $subCategory->update([
                    'name' => $request->name,
                    'product_category_id' => $request->product_category_id,
                    'subCategoryImage' => $path,
                    'modifiedBy' => Auth::user()->id,
                ]);

                return redirect()->back()->with('success', 'Subcategory updated successfully');
            } else {
                return redirect(LOGINPATH);
            }
        } catch (\Exception $e) {
            return dd($e->getMessage());
        }
    }

    public function productSubCategoryStatusApi(Request $request)
    {
        try {
            if (Auth::guard('web')->check()) {
                $subCategory = \App\Models\UserModel\ProductSubCategory::find($request->status_id);
                if ($subCategory) {
                    $subCategory->isActive = !$subCategory->isActive;
                    $subCategory->update();
                }
                return redirect()->back();
            } else {
                return redirect(LOGINPATH);
            }
        } catch (\Exception $e) {
            return dd($e->getMessage());
        }
    }

    public function getCategoryById(Request $req)
    {
        try {
            if (Auth::guard('web')->check()) {
                $productDetail = DB::table('astromall_products')
                    ->join('product_categories', 'product_categories.id', '=', 'astromall_products.productCategoryId')
                    ->leftJoin('product_sub_categories', 'product_sub_categories.id', '=', 'astromall_products.productSubCategoryId')
                    ->where('astromall_products.id', '=', $req->id)
                    ->select('astromall_products.*', 'product_categories.name as productCategory', 'product_sub_categories.name as productSubCategory')
                    ->get();
                $questionAnswer = DB::Table('product_details')
                    ->where('astromallProductId', '=', $req->id)
                    ->where('isActive', '=', 1)
                    ->select('question', 'answer', 'id')
                    ->get();
                $productDetail[0]->questionAnswer = $questionAnswer;

                $productReview = DB::table('user_reviews')
                    ->join('users', 'users.id', '=', 'user_reviews.userId')
                    ->where('astromallProductId', '=', $req->id)
                    ->select('user_reviews.*', 'users.name as userName', 'users.profile')
                    ->get();
                $productDetail[0]->productReview = $productReview;
                $astroMallDetail = $productDetail;
                return view('pages.product-detail', compact('astroMallDetail'));
            } else {
                return redirect(LOGINPATH);
            }
           
        } catch (\Exception$e) {
            return dd($e->getMessage());
        }
    }

    //Delete AstroMall

    //Update AstroMall

    public function editAstroMall()
    {
        return view('pages.astroMall');
    }

    public function editAstroMallApi(Request $request)
{
    try {
        if (Auth::guard('web')->check()) {
            $astromallProduct = DB::table('product_categories')
                ->where('id', '=', $request->filed_id)
                ->first();

            // Default image handling
            if ($request->hasFile('categoryImage')) {
                $imageContent = file_get_contents($request->file('categoryImage')->getRealPath());
            } elseif ($astromallProduct && $astromallProduct->categoryImage) {
                $imageContent = null; // keep old image
            } else {
                $imageContent = null;
            }

            $productCategory = ProductCategory::find($request->filed_id);
            if (!$productCategory) {
                return response()->json(['error' => 'Product category not found.'], 404);
            }

            $path = $productCategory->categoryImage; // default to old path

            // Upload category image if new file is provided
            if ($imageContent) {
                try {
                    $extension = $request->file('categoryImage')->getClientOriginalExtension();
                    $time = Carbon::now()->timestamp;
                    $imageName = 'catimg_' . $time . '.' . $extension;
                    $path = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'categoryImage');
                } catch (\Exception $ex) {
                    return response()->json(['error' => $ex->getMessage()]);
                }
            }

            // Update category data
            $productCategory->name = $request->name;
            $productCategory->displayOrder = null;
            $productCategory->categoryImage = $path;
            $productCategory->update();

            return redirect()->route('productCategories');
        } else {
            return redirect(LOGINPATH);
        }
    } catch (\Exception $e) {
        return dd($e->getMessage());
    }
}


    //Get Product

    public function getProduct(Request $request)
    {
        try {
            if (Auth::guard('web')->check()) {
                $page = $request->page ? $request->page : 1;
                $paginationStart = ($page - 1) * $this->limit;
                $astromallProduct = AstromallProduct::query()
                    ->where(function($q) {
                        $q->where('astromall_products.isDelete', '=', false)
                          ->orWhereNull('astromall_products.isDelete');
                    })
                    ->leftJoin('product_categories','product_categories.id','=','astromall_products.productCategoryId')
                    ->select('astromall_products.*','product_categories.name as productCategory');
                $astromallProduct = $astromallProduct->orderBy('id', 'DESC');
                $searchString = $request->searchString ? $request->searchString : null;
                if ($searchString) {
                    $astromallProduct->whereRaw(sql:"astromall_products.name LIKE '%" . $request->searchString . "%' ");
                }
                $astromallProductCount = $astromallProduct->count();
                $astromallProduct->skip($paginationStart);
                $astromallProduct->take($this->limit);
                $astromallProduct = $astromallProduct->get();
                  // Fetch product details for each product
                foreach ($astromallProduct as $product) {
                    $product->details = DB::table('product_details')
                        ->where('astromallProductId', $product->id)
                        ->get();
                }
                // dd($astromallProduct);
                $totalPages = ceil($astromallProductCount / $this->limit);
                $totalRecords = $astromallProductCount;
                $start = ($this->limit * ($page - 1)) + 1;
                $end = ($this->limit * ($page - 1)) + $this->limit < $totalRecords ? ($this->limit * ($page - 1)) + $this->limit : $totalRecords;
                return view('pages.product', compact('astromallProduct', 'searchString', 'totalPages', 'totalRecords', 'start', 'end', 'page'));
            } else {
                return redirect(LOGINPATH);
            }
        } catch (\Exception $e) {
            return dd($e->getMessage());
        }
    }

    public function getSubCategories(Request $request)
    {
        $subCategories = \App\Models\UserModel\ProductSubCategory::where('product_category_id', $request->category_id)
            ->where('isActive', 1)
            ->get();
        return response()->json($subCategories);
    }

    //Add Product

    public function addProduct()
    {
        return view('pages.add-product');
    }

    public function addProductApi(Request $req)
    {
        try {
            if (Auth::guard('web')->check()) {
                $slug = Str::slug($req->name, '-');
                $originalSlug = $slug;
                $counter = 1;
                while (DB::table('astromall_products')->where('slug', $slug)->exists()) {
                    $slug = $originalSlug . '-' . $counter;
                    $counter++;
                }

                $path = null;
                if ($req->hasFile('productImage')) {
                    $file = $req->file('productImage');
                    $imageContent = file_get_contents($file->getRealPath());
                    $extension = $file->getClientOriginalExtension() ?? 'png';
                    $time = Carbon::now()->timestamp;
                    $imageName = 'astromallProduct_' . $time . '_1.' . $extension;
                    $path = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'images');
                }

                $path2 = null;
                if ($req->hasFile('productImage2')) {
                    $file2 = $req->file('productImage2');
                    $imageContent2 = file_get_contents($file2->getRealPath());
                    $extension2 = $file2->getClientOriginalExtension() ?? 'png';
                    $time = Carbon::now()->timestamp;
                    $imageName2 = 'astromallProduct_' . $time . '_2.' . $extension2;
                    $path2 = StorageHelper::uploadToActiveStorage($imageContent2, $imageName2, 'images');
                }

                $path3 = null;
                if ($req->hasFile('productImage3')) {
                    $file3 = $req->file('productImage3');
                    $imageContent3 = file_get_contents($file3->getRealPath());
                    $extension3 = $file3->getClientOriginalExtension() ?? 'png';
                    $time = Carbon::now()->timestamp;
                    $imageName3 = 'astromallProduct_' . $time . '_3.' . $extension3;
                    $path3 = StorageHelper::uploadToActiveStorage($imageContent3, $imageName3, 'images');
                }

                $astromallProduct = AstromallProduct::create([
                    'name' => $req->name,
                    'features' => $req->features,
                    'slug' => $slug,
                    'productImage' => $path,
                    'productImage2' => $path2,
                    'productImage3' => $path3,
                    'productCategoryId' => $req->productCategoryId,
                    'productSubCategoryId' => $req->productSubCategoryId,
                    'amount' => $req->amount,
                    'usd_amount' => $req->usd_amount,
                    'description' => $req->description ?? $req->features,
                    'product_color' => $req->product_color,
                    'product_size' => $req->product_size,
                    'product_weight' => $req->product_weight,
                    'quantity_deals' => collect($req->quantity_deals ?? [])
                        ->map(function ($deal) {
                            return [
                                'quantity' => $deal['quantity'] ?? null,
                                'discount' => $deal['discount'] ?? null,
                                'is_popular' => !empty($deal['is_popular']) ? '1' : '0',
                            ];
                        })
                        ->filter(function ($deal) {
                            return $deal['quantity'] !== null && $deal['quantity'] !== ''
                                && $deal['discount'] !== null && $deal['discount'] !== '';
                        })
                        ->values()
                        ->all(),
                    'isActive' => '1',
                    'isDelete' => '0',
                    'createdBy' => Auth()->user()->id,
                    'modifiedBy' => Auth()->user()->id,
                ]);
                return redirect()->route('products');
            } else {
                return redirect(LOGINPATH);
            }
        } catch (\Exception $e) {
            return dd($e->getMessage());
        }
    }

    public function astroMallStatus(Request $request)
    {
        return view('pages.astroMall');
    }

    public function astroMallStatusApi(Request $request)
    {
        try {
            if (Auth::guard('web')->check()) {
                $productCategory = ProductCategory::find($request->status_id);
                if ($productCategory) {
                    $productCategory->isActive = !$productCategory->isActive;
                    $productCategory->update();
                }
                return redirect()->back();
            } else {
                return redirect(LOGINPATH);
            }
        } catch (\Exception $e) {
            return dd($e->getMessage());
        }
    }

    public function productStatus(Request $request)
    {
        return view('pages.product');
    }

    public function productStatusApi(Request $request)
    {
        try {
            if (Auth::guard('web')->check()) {
                $astromallProduct = AstromallProduct::find($request->status_id);
                if ($astromallProduct) {
                    $astromallProduct->isActive = !$astromallProduct->isActive;
                    $astromallProduct->update();
                }
                return redirect()->route('products');
            } else {
                return redirect(LOGINPATH);
            }
        } catch (\Exception $e) {
            return dd($e->getMessage());
        }
    }

    public function deleteProduct(Request $request)
    {
        try {
            if (Auth::guard('web')->check()) {
                $product = AstromallProduct::find($request->product_id);
                if ($product) {
                    $product->isDelete = true;
                    $product->modifiedBy = Auth::user()->id;
                    $product->save();
                    return redirect()->route('products')->with('success', 'Product deleted successfully!');
                }

                return redirect()->route('products')->with('error', 'Product not found.');
            } else {
                return redirect(LOGINPATH);
            }
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function editProduct(Request $req)
    {
        $product = AstromallProduct::find($req->id);
        $product_faqs=DB::table('product_details')->where('astromallProductId',$product->id)->get();
        $productCategory = ProductCategory::query()->where('isActive', '=', true)->get();
        return view('pages.edit-product')->with(['product' => $product, 'result' => $productCategory,'product_faqs'=>$product_faqs]);
    }

    public function editProductApi(Request $request)
    {
        try {
            // dd($request->all());
            if (Auth::guard('web')->check()) {
                $product = AstromallProduct::find($request->field_id);
                if ($product) {
                    $path = $product->productImage;

                    if ($request->hasFile('productImage')) {
                        $file = $request->file('productImage');
                        $imageContent = file_get_contents($file->getRealPath());
                        $extension = $file->getClientOriginalExtension() ?? 'png';
                        $time = Carbon::now()->timestamp;
                        $imageName = 'product_' . $time . '_1.' . $extension;
                        $path = StorageHelper::uploadToActiveStorage($imageContent, $imageName, 'images');
                    }

                    $path2 = $product->productImage2;
                    if ($request->hasFile('productImage2')) {
                        $file2 = $request->file('productImage2');
                        $imageContent2 = file_get_contents($file2->getRealPath());
                        $extension2 = $file2->getClientOriginalExtension() ?? 'png';
                        $time = Carbon::now()->timestamp;
                        $imageName2 = 'product_' . $time . '_2.' . $extension2;
                        $path2 = StorageHelper::uploadToActiveStorage($imageContent2, $imageName2, 'images');
                    }

                    $path3 = $product->productImage3;
                    if ($request->hasFile('productImage3')) {
                        $file3 = $request->file('productImage3');
                        $imageContent3 = file_get_contents($file3->getRealPath());
                        $extension3 = $file3->getClientOriginalExtension() ?? 'png';
                        $time = Carbon::now()->timestamp;
                        $imageName3 = 'product_' . $time . '_3.' . $extension3;
                        $path3 = StorageHelper::uploadToActiveStorage($imageContent3, $imageName3, 'images');
                    }

                    $slug = Str::slug($request->name, '-');
                    $originalSlug = $slug;
                    $counter = 1;
                    while (DB::table('astromall_products')->where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                        $slug = $originalSlug . '-' . $counter;
                        $counter++;
                    }

                    $product->name = $request->name;
                    $product->slug = $slug;
                    $product->features = $request->features;
                    $product->productImage = $path;
                    $product->productImage2 = $path2;
                    $product->productImage3 = $path3;
                    $product->productCategoryId = $request->productCategoryId;
                    $product->productSubCategoryId = $request->productSubCategoryId;
                    $product->amount = $request->amount;
                    $product->usd_amount = $request->usd_amount;
                    $product->description = $request->description ?? $request->features;
                    $product->product_color = $request->product_color;
                    $product->product_size = $request->product_size;
                    $product->product_weight = $request->product_weight;
                    $product->quantity_deals = collect($request->quantity_deals ?? [])
                        ->map(function ($deal) {
                            return [
                                'quantity' => $deal['quantity'] ?? null,
                                'discount' => $deal['discount'] ?? null,
                                'is_popular' => !empty($deal['is_popular']) ? '1' : '0',
                            ];
                        })
                        ->filter(function ($deal) {
                            return $deal['quantity'] !== null && $deal['quantity'] !== ''
                                && $deal['discount'] !== null && $deal['discount'] !== '';
                        })
                        ->values()
                        ->all();
                    $product->update();

                }
                

              // Get all existing FAQ IDs for this product
                    $existingDbFaqs = DB::table('product_details')
                    ->where('astromallProductId', $product->id)
                    ->pluck('id')
                    ->toArray();

                    // Array to track which FAQs we're keeping
                    $faqsToKeep = [];

                    // Update or Add FAQs that were sent in the request
                    foreach ($request->faqs ?? [] as $faqData) {
                        if (!empty($faqData['id'])) {
                            DB::table('product_details')
                                ->where('id', $faqData['id'])
                                ->update([
                                    'question' => $faqData['question'],
                                    'answer' => $faqData['answer']
                                ]);
                            
                            $faqsToKeep[] = $faqData['id'];
                        } else {
                            // New FAQ
                            $newId = DB::table('product_details')->insertGetId([
                                'astromallProductId' => $product->id,
                                'question' => $faqData['question'],
                                'answer' => $faqData['answer'],
                                'isActive' => 1
                            ]);
                            $faqsToKeep[] = $newId;
                        }
                    }

                    // Determine which FAQs to delete (exist in DB but not in request)
                    $faqsToDelete = array_diff($existingDbFaqs, $faqsToKeep);

                    // Delete the obsolete FAQs
                    if (!empty($faqsToDelete)) {
                    DB::table('product_details')
                        ->where('astromallProductId', $product->id)
                        ->whereIn('id', $faqsToDelete)
                        ->delete();
                    }


                return redirect()->route('products');
            } else {
                return redirect(LOGINPATH);
            }
        } catch (\Exception $e) {
            return dd($e->getMessage());
        }
    }

    public function addProductDetailApi(Request $req)
    {
        try {
            if (Auth::guard('web')->check()) {
                $productDetail = array(
                    'astromallProductId' => $req->astromallProductId,
                    'question' => $req->question,
                    'answer' => $req->answer,
                );
                DB::Table('product_details')->insert($productDetail);
                return redirect()->back();
            } else {
                return redirect(LOGINPATH);
            }
        } catch (\Exception $e) {
            return dd($e->getMessage());
        }
    }

}
