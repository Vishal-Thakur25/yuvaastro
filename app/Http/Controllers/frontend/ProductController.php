<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\AdminModel\SystemFlag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Session\Session;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Traits\InternalApiTrait;

class ProductController extends Controller
{
    use InternalApiTrait;

    private function getDecodedQuantityDeals($product): array
    {
        $deals = $product->quantity_deals ?? [];

        if (is_string($deals)) {
            $deals = json_decode($deals, true) ?? [];
        }

        return is_array($deals) ? $deals : [];
    }

    private function resolveProductPricing($product, int $quantity): array
    {
        $quantity = max(1, $quantity);
        $unitPrice = $product ? (float) $product->getRawOriginal('amount') : 0;
        $deals = $this->getDecodedQuantityDeals($product);

        $matchedDeal = collect($deals)->first(function ($deal) use ($quantity) {
            return (int) ($deal['quantity'] ?? 0) === $quantity;
        });

        $discountPercent = (float) ($matchedDeal['discount'] ?? 0);
        $totalPayable = round($unitPrice * $quantity * (1 - ($discountPercent / 100)), 2);

        return [
            'quantity' => $quantity,
            'unitPrice' => $unitPrice,
            'discountPercent' => $discountPercent,
            'totalPayable' => $totalPayable,
            'deals' => $deals,
        ];
    }

    public function getproducts(Request $request)
    {
        Artisan::call('cache:clear');
        $getproductCategory = $this->getInternalProductCategory();

        $productCategoryId = $request->productCategoryId ? (int)$request->productCategoryId : ($getproductCategory[0]['id'] ?? null);
        $productSubCategoryId = $request->productSubCategoryId ? (int)$request->productSubCategoryId : null;
        $searchTerm = $request->input('s');

        $subCategories = [];
        if ($productCategoryId) {
            $subCategories = \App\Models\UserModel\ProductSubCategory::where('product_category_id', $productCategoryId)
                ->where('isActive', 1)
                ->get();
            
            // If no subcategory selected, and we have subcategories, pick the first one by default
            if (!$productSubCategoryId && count($subCategories) > 0) {
                $productSubCategoryId = $subCategories[0]->id;
            }
        }

        $getsystemflag = SystemFlag::all();
        $currency = $getsystemflag->where('name', 'currencySymbol')->first();

        $productlist = Product::query()->where(function($q) {
            $q->where('isDelete', '=', 0)
              ->orWhereNull('isDelete');
        });
        if ($productSubCategoryId) {
            $productlist->where('productSubCategoryId', '=', $productSubCategoryId);
        } elseif ($productCategoryId) {
            $productlist->where('productCategoryId', '=', $productCategoryId);
        }

        if ($searchTerm) {
            $productlist->where('name', 'LIKE', '%' . $searchTerm . '%');
        }

        $productlist = $productlist->where('isActive', 1)
            ->whereNotNull('id')
            ->orderBy('created_at', 'desc')
            ->paginate(16);

        return view('frontend.pages.products', [
            'getproductCategory' => $getproductCategory,
            'subCategories' => $subCategories,
            'productCategoryId' => $productCategoryId,
            'productSubCategoryId' => $productSubCategoryId,
            'searchTerm' => $searchTerm,
            'currency' => $currency,
            'productlist' => $productlist,
        ]);
    }
    #-----------------------------------------------------------------------------------------------------------------------------------
    public function getproductDetails(Request $request)
    {
        Artisan::call('cache:clear');
        $getAstromallProduct = $this->getInternalAstromallProduct();

        // if(isset($request->ref))
        //     $cookie = cookie('productref_'.$request->id, $request->ref, 1440);
        $productdet = Product::where('slug', $request->slug)->first();
        if (isset($request->ref)) {
            setcookie('productref_' . $productdet->id, $request->ref, time() + (1440 * 60), "/");
        }



        // $getproductdetails = Http::withoutVerifying()->post(url('/') . '/api/getAstromallProductById', [
        //     'id' => $request->id,])->json();
        $getproductdetails = Product::leftJoin('product_categories', 'product_categories.id', '=', 'astromall_products.productCategoryId')
            ->where('astromall_products.slug', '=', $request->slug)
            ->select('astromall_products.*', 'product_categories.name as productCategory')
            ->first();
        // dd($getproductdetails);
        $productfaq = DB::table('product_details')->where('astromallProductId', $getproductdetails->id)->get();
        $getsystemflag = SystemFlag::all();
        $currency = $getsystemflag->where('name', 'currencySymbol')->first();

        $productlist = Product::query()->where('isActive', 1)
            ->where(function($q) {
                $q->where('isDelete', '=', 0)
                  ->orWhereNull('isDelete');
            })
            ->where('astromall_products.id', '!=', $getproductdetails->id)->orderBy('created_at', 'desc')->take(4)->get();

        $productReview = DB::table('user_reviews')
            ->join('users', 'users.id', '=', 'user_reviews.userId')
            ->where('astromallProductId', '=', $getproductdetails->id)
            ->select('user_reviews.*', 'users.name as userName', 'users.profile')
            ->get();


        return view('frontend.pages.product-details', [
            'getproductdetails' => $getproductdetails,
            'getAstromallProduct' => $getAstromallProduct,
            'currency' => $currency,
            'productlist' => $productlist,
            'productfaq' => $productfaq,
            'productReview' => $productReview,
        ]);
    }
    public function checkout(Request $request)
    {
        Artisan::call('cache:clear');
        if (!authcheck())
            return redirect()->route('front.home');

        $userId = authcheck()['id'];


        $getAstromallProduct = $this->getInternalAstromallProduct();
        $getOrderAddress = $this->getInternalOrderAddress($userId);

        $getproductdetails = Product::leftJoin('product_categories', 'product_categories.id', '=', 'astromall_products.productCategoryId')
            ->where('astromall_products.id', '=', $request->id)
            ->select('astromall_products.*', 'product_categories.name as productCategory')
            ->first();

        if (!$getproductdetails) {
            return redirect()->route('front.getproducts');
        }

        $getsystemflag = SystemFlag::all();
        $gstvalue = $getsystemflag->where('name', 'Gst')->first();

        $currency = $getsystemflag->where('name', 'currencySymbol')->first();
        $deals = $this->getDecodedQuantityDeals($getproductdetails);
        $defaultDeal = collect($deals)->first(function ($deal) {
            return !empty($deal['is_popular']);
        }) ?? ($deals[0] ?? null);
        $selectedQuantity = max(1, (int) ($request->quantity ?? ($defaultDeal['quantity'] ?? 1)));
        $pricing = $this->resolveProductPricing($getproductdetails, $selectedQuantity);

        return view('frontend.pages.checkout', [
            'getproductdetails' => $getproductdetails,
            'getAstromallProduct' => $getAstromallProduct,
            'getOrderAddress' => $getOrderAddress,
            'gstvalue' => $gstvalue,
            'currency' => $currency,
            'selectedQuantity' => $pricing['quantity'],
            'selectedDiscountPercent' => $pricing['discountPercent'],
            'selectedTotalPayable' => $pricing['totalPayable'],
            'productDeals' => $pricing['deals'],
        ]);
    }

    public function prepareCheckoutPayment(Request $request)
    {
        if (!authcheck()) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }

        $data = $request->validate([
            'productCategoryId' => 'required',
            'productId' => 'required',
            'orderAddressId' => 'required',
            'quantity' => 'required|integer|min:1',
            'gstPercent' => 'nullable',
            'coupon_code' => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->productId);
        $pricing = $this->resolveProductPricing($product, (int) $data['quantity']);

        // Coupon Logic
        $couponDiscount = 0;
        $couponAstrologerId = null;
        if (!empty($data['coupon_code'])) {
            $astrologer = DB::table('astrologers')->where('coupon_code', $data['coupon_code'])->first();
            if ($astrologer && $astrologer->coupon_discount_percentage > 0) {
                $couponDiscount = round($pricing['totalPayable'] * ($astrologer->coupon_discount_percentage / 100), 2);
                $couponAstrologerId = $astrologer->id;
            }
        }

        $data['userId'] = authcheck()['id'];
        $data['checkoutProductId'] = $request->productId;
        $data['productCategoryId'] = $product->productCategoryId;
        $data['payableAmount'] = $pricing['unitPrice'];
        $data['discountPercent'] = $pricing['discountPercent'];
        $data['totalPayable'] = $pricing['totalPayable'] - $couponDiscount;
        $data['coupon_code'] = $data['coupon_code'] ?? null;
        $data['coupon_discount_amount'] = $couponDiscount;
        $data['coupon_astrologer_id'] = $couponAstrologerId;

        session(['pending_astromall_checkout' => $data]);

        return response()->json([
            'status' => 200,
            'message' => 'Checkout payment prepared successfully',
        ]);
    }

    public function validateCoupon(Request $request)
    {
        $couponCode = $request->coupon_code;
        $totalPayable = (float) ($request->total_payable ?? 0);
        
        $astrologer = DB::table('astrologers')->where('coupon_code', $couponCode)->first();

        if ($astrologer && $astrologer->coupon_discount_percentage > 0) {
            $discountPercentage = (float) $astrologer->coupon_discount_percentage;
            $discountAmount = round($totalPayable * ($discountPercentage / 100), 2);
            $newTotal = $totalPayable - $discountAmount;

            return response()->json([
                'status' => 200,
                'success' => true,
                'recordList' => [
                    'discount_percentage' => $discountPercentage,
                    'discount_amount' => $discountAmount,
                    'total_amount' => $newTotal,
                ],
                'message' => "Coupon Applied: {$discountPercentage}% off!"
            ]);
        }

        return response()->json([
            'status' => 400,
            'success' => false,
            'message' => 'Invalid Coupon Code'
        ]);
    }

    public function myOrders(Request $request)
    {
        Artisan::call('cache:clear');

        if (!authcheck())
            return redirect()->route('front.home');

        $session = new Session();
        $token = $session->get('token');


        $getUserById = $this->getInternalUserById(authcheck()['id']);

        $currency = SystemFlag::where('name', 'currencySymbol')->first();



        return view('frontend.pages.my-orders', [
            'getUserById' => $getUserById,
            'currency' => $currency

        ]);
    }
}
