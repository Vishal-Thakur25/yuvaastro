
<?php $__env->startSection('content'); ?>
<style>
    .checkout-page {
        padding: 28px 0 52px;
        background:
            radial-gradient(circle at top right, rgba(102, 51, 153, 0.12), transparent 28%),
            linear-gradient(180deg, rgba(102, 51, 153, 0.06) 0%, #fff 28%);
    }

    .checkout-page .checkout-page-title {
        font-size: 2rem;
        font-weight: 800;
        color: var(--theme-purple-dark);
        margin-bottom: 0.35rem;
    }

    .checkout-page .checkout-page-subtitle {
        margin-bottom: 0;
        color: #5f5872;
        font-size: 0.98rem;
    }

    .checkout-page .checkout-panel,
    .checkout-page .checkout-summary-card,
    .checkout-page .modal-content {
        border: 1px solid rgba(64, 26, 102, 0.1);
        border-radius: 24px;
        background: #fff;
        box-shadow: 0 18px 48px rgba(49, 18, 80, 0.08);
        overflow: hidden;
    }

    .checkout-page .checkout-panel-head,
    .checkout-page .checkout-summary-head,
    .checkout-page .modal-header {
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #7a48bd 100%);
        color: #fff;
        border-bottom: 0;
    }

    .checkout-page .checkout-panel-head,
    .checkout-page .checkout-summary-head {
        padding: 16px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .checkout-page .checkout-panel-head h3,
    .checkout-page .checkout-summary-head h3,
    .checkout-page .modal-title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 700;
        color: #fff;
    }

    .checkout-page .modal-dialog {
        max-width: 760px;
    }

    .checkout-page .modal-body {
        padding: 22px 24px 18px;
    }

    select[name="country"].select2 + .select2-container,
    select[name="state"].select2 + .select2-container,
    select[name="city"].select2 + .select2-container {
        border: 1px solid #dac9f4;
        border-radius: 14px;
        min-height: 48px;
    }

    .checkout-page .form-control,
    .checkout-page .select2-container--default .select2-selection--single {
        min-height: 48px;
        border-radius: 14px !important;
        border: 1px solid #dac9f4 !important;
        box-shadow: none !important;
        font-size: 0.95rem;
    }

    .checkout-page .select2-container--default .select2-selection--single {
        display: flex;
        align-items: center;
        padding: 0 12px;
    }

    .checkout-page .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #2f2442;
        line-height: 1.4;
        padding-left: 0;
    }

    .checkout-page .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100%;
    }

    .checkout-page label {
        font-weight: 700;
        color: #30214a;
        margin-bottom: 8px;
        font-size: 0.92rem;
    }

    .checkout-page .country-dropdown-container {
        display: flex;
        align-items: stretch;
        border: 1px solid #dac9f4 !important;
        border-radius: 14px !important;
        overflow: hidden;
        background: #fff;
    }

    .checkout-page #countryCode,
    .checkout-page .country-dropdown-container .select2-container {
        width: 112px !important;
        min-width: 112px;
        max-width: 112px;
    }

    .checkout-page #contact {
        flex: 1 1 auto;
        width: auto !important;
        min-width: 0;
    }

    .checkout-page .country-dropdown-container .select2-selection--single {
        border: 0 !important;
        border-right: 1px solid #e0d4f6 !important;
        border-radius: 0 !important;
        justify-content: center;
        font-weight: 700;
    }

    .checkout-page .checkout-add-address-btn,
    .checkout-page .btn-chat,
    .checkout-page .checkout-buy-btn,
    .checkout-page #addressBtn {
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #7a48bd 100%);
        color: #fff !important;
        border: 0;
        border-radius: 14px;
        min-height: 52px;
        font-weight: 700;
        font-size: 1rem;
        box-shadow: 0 10px 24px rgba(85, 40, 135, 0.2);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .checkout-page #addressBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 14px 28px rgba(85, 40, 135, 0.28);
    }

    .checkout-page .checkout-buy-btn {
        background: var(--theme-purple-dark);
    }

    .checkout-page .checkout-buy-btn:hover,
    .checkout-page .checkout-buy-btn:focus {
        background: var(--theme-purple-dark);
        color: #fff !important;
    }

    .checkout-page .checkout-add-address-btn {
        padding: 9px 18px;
        min-height: auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        font-size: 0.9rem;
    }

    .checkout-page .checkout-address-wrap,
    .checkout-page .checkout-summary-body {
        padding: 20px 22px 22px;
    }

    .checkout-page .checkout-table {
        margin: 0;
        border-collapse: separate;
        border-spacing: 0 12px;
    }

    .checkout-page .checkout-table thead th {
        background: rgba(102, 51, 153, 0.08);
        color: var(--theme-purple-dark);
        font-weight: 800;
        border: 0;
        padding: 14px 12px;
        white-space: nowrap;
    }

    .checkout-page .checkout-table tbody tr {
        background: #fbf9ff;
        box-shadow: inset 0 0 0 1px #ece3fb;
    }

    .checkout-page .checkout-table tbody td {
        border-top: 0;
        border-bottom: 0;
        padding: 16px 12px;
        vertical-align: middle;
        color: #36284f;
    }

    .checkout-page .checkout-table input[type="radio"] {
        accent-color: var(--theme-purple-dark);
        width: 18px;
        height: 18px;
    }

    .checkout-page .checkout-empty {
        padding: 24px !important;
        border-radius: 16px;
        background: #fbf9ff;
    }

    .checkout-page .checkout-summary-product {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .checkout-page .checkout-summary-image {
        width: 100%;
        aspect-ratio: 1 / 1;
        object-fit: cover;
        border-radius: 18px;
        border: 1px solid #eadffd;
        background: #fff;
    }

    .checkout-page .checkout-product-name {
        margin: 0;
        color: #27183d;
        font-size: 1.08rem;
        font-weight: 800;
    }

    .checkout-page .checkout-product-desc {
        color: #6a5c80;
        font-size: 0.92rem;
        line-height: 1.6;
        margin: 0;
    }

    .checkout-page .checkout-summary-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px dashed #decef6;
    }

    .checkout-page .checkout-summary-row:last-of-type {
        border-bottom: 0;
    }

    .checkout-page .checkout-summary-label {
        font-weight: 700;
        color: #4e3d68;
    }

    .checkout-page .checkout-summary-value {
        text-align: right;
        color: var(--theme-purple-dark);
        font-weight: 800;
    }

    .checkout-page .checkout-quantity-input {
        width: 92px;
        min-height: 44px;
        text-align: center;
        font-weight: 700;
        color: var(--theme-purple-dark);
        border: 1px solid #dac9f4;
        border-radius: 12px;
    }

    .checkout-page .checkout-summary-note {
        display: block;
        color: #7c6f92;
        font-size: 0.8rem;
        font-weight: 500;
        margin-top: 4px;
    }

    .checkout-page .checkout-cta-note {
        margin: 0 0 12px;
        color: #6f6187;
        font-size: 0.89rem;
        text-align: center;
    }

    .checkout-page .modal-header .close {
        color: #fff;
        opacity: 1;
        text-shadow: none;
    }

    @media (max-width: 991.98px) {
        .checkout-page .checkout-panel-head,
        .checkout-page .checkout-summary-head {
            padding: 14px 18px;
        }

        .checkout-page .checkout-address-wrap,
        .checkout-page .checkout-summary-body,
        .checkout-page .modal-body {
            padding: 18px;
        }
    }

    @media (max-width: 767.98px) {
        .checkout-page {
            padding: 18px 0 40px;
        }

        .checkout-page .checkout-page-title {
            font-size: 1.55rem;
        }

        .checkout-page .checkout-panel-head,
        .checkout-page .checkout-summary-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .checkout-page #countryCode,
        .checkout-page .country-dropdown-container .select2-container {
            width: 96px !important;
            min-width: 96px;
            max-width: 96px;
        }

        .checkout-page .checkout-table {
            min-width: 640px;
        }
    }
</style>
<?php
        $countries = DB::table('countries2')
    ->get();

     $countries2 = DB::table('countries')
    ->orderByRaw("CASE WHEN phonecode = 91 THEN 0 ELSE 1 END")
    ->get();

    $orderAddresses = $getOrderAddress['recordList'] ?? [];
    $orderAddressError = $getOrderAddress['status'] ?? 200;
?>
    <div class="pt-1 pb-1 bg-red d-none d-md-block astroway-breadcrumb">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">
                    <span style="text-transform: capitalize; ">
                        <span class="text-white breadcrumbs">
                            <a href="<?php echo e(route('front.home')); ?>" style="color:white;text-decoration:none">
                                <i class="fa fa-home font-18"></i>
                            </a>
                             <i class="fa fa-chevron-right"></i> <a href="<?php echo e(route('front.checkout',['id' => $getproductdetails->id])); ?>"
                                style="color:white;text-decoration:none">Checkout </a>

                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade rounded mt-2 mt-md-5 login-offer" id="checkout" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title font-weight-bold">
                        SHIPPING DETAILS
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body pt-0 pb-0">

                    <div class="bg-white body">
                        <div class="row ">

                            <div class="col-lg-12 col-12 ">
                                <div class="mb-3 ">

                                    <form class="font-14" method="POST" id="orderAddress" action="javascript:void(0);" onsubmit="return false;" autocomplete="off">
                                        <input type="hidden" name="userId" value="<?php echo e(authcheck()['id']); ?>">
                                        
                                        <div class="row">
                                            <!-- Row 1: Name and Phone -->
                                            <div class="col-md-6 mb-4">
                                                <div class="form-group mb-0">
                                                    <label for="Name">Full Name <span class="color-red">*</span></label>
                                                    <input class="form-control" id="Name" name="name" placeholder="E.g. John Doe"
                                                        type="text" pattern="^[a-zA-Z\s]{2,50}$" required
                                                        oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-4">
                                                <div class="form-group mb-0">
                                                    <label for="contact">Phone Number <span class="color-red">*</span></label>
                                                    <div class="country-dropdown-container">
                                                        <select class="form-control select2" id="countryCode" name="countryCode">
                                                            <?php $__currentLoopData = $countries2; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <option value="<?php echo e($country->phonecode); ?>" <?php echo e($country->phonecode == 91 ? 'selected' : ''); ?>>
                                                                    +<?php echo e($country->phonecode); ?>

                                                                </option>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </select>
                                                        <input class="form-control mobilenumber" id="contact" maxlength="10" name="phoneNumber" placeholder="9876543210" type="number" required>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Row 2: Flat No and Locality -->
                                            <div class="col-md-6 mb-4">
                                                <div class="form-group mb-0">
                                                    <label for="flatNo">Flat / House / Office No <span class="color-red">*</span></label>
                                                    <input class="form-control" id="flatNo" name="flatNo" placeholder="Apartment, Studio, or Floor"
                                                        type="text" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-4">
                                                <div class="form-group mb-0">
                                                    <label for="locality">Street / Locality <span class="color-red">*</span></label>
                                                    <input class="form-control" id="locality" name="locality" placeholder="Area or Colony"
                                                        type="text" required>
                                                </div>
                                            </div>

                                            <!-- Row 3: Landmark (Full Width) -->
                                            <div class="col-12 mb-4">
                                                <div class="form-group mb-0">
                                                    <label for="landmark">Landmark <span class="color-red">*</span></label>
                                                    <input class="form-control" id="landmark" name="landmark" placeholder="Near hospital, school etc."
                                                        type="text" required>
                                                </div>
                                            </div>

                                            <!-- Row 4: Country and State -->
                                            <div class="col-md-6 mb-4">
                                                <div class="form-group mb-0">
                                                    <label for="country">Country <span class="color-red">*</span></label>
                                                    <select class="form-control select2" name="country" required>
                                                        <option value="">Select Country</option>
                                                        <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($country->id); ?>"><?php echo e($country->name); ?></option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-4">
                                                <div class="form-group mb-0">
                                                    <label for="state">State <span class="color-red">*</span></label>
                                                    <select class="form-control select2" name="state" required>
                                                        <option value="">Select State</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <!-- Row 5: City and Pincode -->
                                            <div class="col-md-6 mb-4">
                                                <div class="form-group mb-0">
                                                    <label for="city">City / District <span class="color-red">*</span></label>
                                                    <select class="form-control select2" name="city" required>
                                                        <option value="">Select City</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-4">
                                                <div class="form-group mb-0">
                                                    <label for="pincode">Pincode <span class="color-red">*</span></label>
                                                    <input class="form-control" id="pincode" name="pincode" placeholder="6 Digit Code"
                                                        type="text" pattern="\d{6}" inputmode="numeric" required
                                                        oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                </div>
                                            </div>

                                            <!-- Submit Button -->
                                            <div class="col-12 mt-2">
                                                <button type="submit" class="btn btn-block text-white" style="background:var(--theme-purple-dark);"id="addressBtn">
                                                    <i class="fa fa-save mr-2"></i> Save Shipping Address
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <div class="ds-head-populararticle bg-white cat-pages checkout-page">
        <div class="container">
            <div class="row py-3">
                <div class="col-sm-12 mt-4">
                    <div class="row">
                        <div class="col-12 mb-5">
                            <h1 class="checkout-page-title">Secure Checkout</h1>
                            <p class="checkout-page-subtitle">Review your delivery details, complete payment, and place your order safely.</p>
                        </div>
                        <div class="col-lg-8 col-12 ">
                            <div class="mb-3 checkout-panel">
                                <div class="checkout-panel-head">
                                    <h3>Select Delivery Address</h3>
                                    <a role="button" data-toggle="modal" data-target="#checkout"
                                        class="checkout-add-address-btn">
                                        Add Address
                                    </a>
                                </div>

                                <form class="px-3 font-14" method="POST" id="orderForm" action="javascript:void(0);" onsubmit="return false;" autocomplete="off">
                                    <div class="checkout-address-wrap">
                                    <div class="table-responsive">
                                        <table class="table checkout-table font-14 mb-0 text-center">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Phone</th>
                                                    <th>Address</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php $__empty_1 = true; $__currentLoopData = $orderAddresses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $getOrderAddress): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                    <tr>
                                                        <td> <input type="radio" name="orderAddressId"
                                                                value="<?php echo e($getOrderAddress['id']); ?>"></td>
                                                        <td><?php echo e($getOrderAddress['name']); ?></td>
                                                        <td><?php echo e($getOrderAddress['phoneNumber']); ?></td>
                                                        <td><?php echo e($getOrderAddress['flatNo']); ?>,<?php echo e($getOrderAddress['locality']); ?>,<?php echo e($getOrderAddress['landmark']); ?>,<?php echo e($getOrderAddress['city']); ?>,<?php echo e($getOrderAddress['state']); ?>,<?php echo e($getOrderAddress['country']); ?>,<?php echo e($getOrderAddress['pincode']); ?>

                                                        </td>

                                                    </tr>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <tr>
                                                        <td colspan="4" class="text-center py-4 text-muted checkout-empty">
                                                            <?php if($orderAddressError === 200): ?>
                                                                No saved address found. Please add an address to continue.
                                                            <?php else: ?>
                                                                Address list could not be loaded right now. Please add an address and try again.
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endif; ?>



                                            </tbody>
                                        </table>
                                    </div>
                                    </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <!-- Coupon Section -->
                            <div class="checkout-summary-card mb-4">
                                <div class="checkout-summary-head" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                                    <h3>Astrologer Coupon</h3>
                                </div>
                                <div class="checkout-summary-body">
                                    <div class="d-flex flex-column gap-3">
                                        <div class="form-group mb-0">
                                            <label class="x-small text-muted text-uppercase fw-bold mb-2">Have a code from your astrologer?</label>
                                            <div class="input-group">
                                                <input type="text" id="couponInput" name="coupon_code" class="form-control" placeholder="Enter Code" style="border-radius: 12px 0 0 12px !important;">
                                                <button class="btn btn-success px-3" type="button" id="applyCouponBtn" style="border-radius: 0 12px 12px 0 !important; font-weight: 700;">Apply</button>
                                            </div>
                                        </div>
                                        <div id="couponMessage" class="small fw-bold" style="display:none;"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="checkout-summary-card">
                                <div class="checkout-summary-head">
                                    <h3>Order Summary</h3>
                                </div>
                                <div class="checkout-summary-body">
                                    <div class="checkout-summary-product">
                                        <img class="checkout-summary-image" src="<?php echo e(full_asset_path($getproductdetails->productImage)); ?>" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="Customer image" onclick="openImage('<?php echo e($getproductdetails->productImage); ?>')"/>
                                        <div>
                                            <p class="checkout-product-name"><?php echo e($getproductdetails->name); ?></p>
                                            <p class="checkout-product-desc"><?php echo \Illuminate\Support\Str::limit($getproductdetails->features, 200); ?></p>
                                            <input type="hidden" name="productCategoryId"
                                                value="<?php echo e($getproductdetails->productCategoryId); ?>">
                                            <input type="hidden" name="productId"
                                                value="<?php echo e($getproductdetails->id); ?>">
                                            <input type="hidden" name="payableAmount"
                                                value="<?php echo e(number_format($getproductdetails->amount, 2, '.', '')); ?>"
                                                id="payableAmount">
                                            <input type="hidden" id="productDeals" value='<?php echo json_encode($productDeals ?? [], 15, 512) ?>'>
                                        </div>
                                        <div class="checkout-summary-row">
                                            <div class="checkout-summary-label">Price</div>
                                            <div class="checkout-summary-value">
                                                    <span id="unitPriceDisplay">
                                                    <?php if($walletType == 'coin'): ?>
                                                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                                    <?php else: ?>
                                                        <?php echo e($currency['value']); ?>

                                                    <?php endif; ?>
                                                    <?php echo e(number_format($getproductdetails->amount, 2)); ?>

                                                    </span>
                                                <span class="checkout-summary-note">Inclusive of all taxes</span>
                                            </div>
                                        </div>
                                        <div class="checkout-summary-row">
                                            <div class="checkout-summary-label">Quantity</div>
                                            <div class="checkout-summary-value">
                                                <input type="number" min="1" step="1" value="<?php echo e($selectedQuantity ?? 1); ?>" name="quantity"
                                                    id="quantity" class="checkout-quantity-input">
                                            </div>
                                        </div>
                                        <div class="checkout-summary-row" id="discountRow" style="<?php echo e(empty($selectedDiscountPercent) ? 'display:none;' : ''); ?>">
                                            <div class="checkout-summary-label">Deal Discount</div>
                                            <div class="checkout-summary-value" id="discountDisplay">
                                                <?php echo e(number_format($selectedDiscountPercent ?? 0, 2)); ?>%
                                            </div>
                                        </div>

                                        <div class="checkout-summary-row" id="couponDiscountRow" style="display:none;">
                                            <div class="checkout-summary-label text-success">Coupon Discount</div>
                                            <div class="checkout-summary-value text-success" id="couponDiscountDisplay">
                                                - 0%
                                            </div>
                                        </div>

                                        
                                        <div class="checkout-summary-row mb-0">
                                            <div class="checkout-summary-label">Total Price</div>
                                            <div class="checkout-summary-value">
                                                    <span id="totalPriceDisplay">
                                                    <?php if($walletType == 'coin'): ?>
                                                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                                    <?php else: ?>
                                                        <?php echo e($currency['value']); ?>

                                                    <?php endif; ?>
                                                    <?php echo e(number_format($selectedTotalPayable ?? $getproductdetails->amount, 2)); ?>

                                                    </span>
                                               <input type="hidden"
                                                   value="<?php echo e(number_format($selectedTotalPayable ?? $getproductdetails->amount, 2, '.', '')); ?>"
                                                   name="totalPayable" id="totalPayable">

                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-12 py-3">
                                <div class="row">

                                    <div class="col-12 pt-md-3 text-center mt-2">
                                        <p class="checkout-cta-note">Payment will be completed first. Your order will be placed only after successful payment.</p>
                                        <button type="submit" class="btn btn-block checkout-buy-btn px-4 px-md-5 mb-2"
                                            id="orderBtn">Buy Now</button>
                                    </div>
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<?php
    $paymentConfig = configItem();
    $checkoutLogo = systemflag('AdminLogo');
?>
<?php if(getArrayItem($paymentConfig, 'payments.gateway_configuration.zwitch.testMode', [])): ?>
    <script src="https://sandbox-payments.open.money/layer"></script>
<?php else: ?>
    <script src="https://payments.open.money/layer"></script>
<?php endif; ?>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%' // Ensure Select2 dropdown takes full width of the parent
        });
    });
    $(document).ready(function () {
        // Get references to the dropdowns using their name attributes
        const $countryDropdown = $('select[name="country"]');
        const $stateDropdown = $('select[name="state"]');
        const $cityDropdown = $('select[name="city"]');
    
        // Add event listener to the country dropdown
        $countryDropdown.on('change', function () {
            const countryId = $(this).val();
    
            // Clear the state and city dropdowns
            $stateDropdown.html('<option value="">Select State</option>');
            $cityDropdown.html('<option value="">Select City</option>');
    
            if (countryId) {
                // Fetch states based on the selected country
                $.ajax({
                    url: `/get-states/${countryId}`,
                    type: 'GET',
                    success: function (data) {
                        $stateDropdown.html('<option value="">Select State</option>');
                        $.each(data, function (key, value) {
                            $stateDropdown.append(`<option value="${value.id}">${value.name}</option>`);
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching states:', error);
                    }
                });
            }
        });
    
        // Add event listener to the state dropdown
        $stateDropdown.on('change', function () {
            const stateId = $(this).val();
     
            // Clear the city dropdown
            $cityDropdown.html('<option value="">Select City</option>');
    
            if (stateId) {
                // Fetch cities based on the selected state
                $.ajax({
                    url: `/get-cities/${stateId}`,
                    type: 'GET',
                    success: function (data) {
                        $cityDropdown.html('<option value="">Select City</option>');
                        $.each(data, function (key, value) {
                            $cityDropdown.append(`<option value="${value.id}">${value.name}</option>`);
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error('Error fetching cities:', error);
                    }
                });
            }
        });
    });
                </script>
    <script>
        $(document).ready(function() {
            $('#addressBtn').click(function(e) {
                e.preventDefault();

                var form = document.getElementById('orderAddress');
                // Check if the form is valid according to HTML5 validation rules
                if (form.checkValidity() === false) {
                    // If the form is invalid, trigger native HTML5 validation
                    form.reportValidity();
                    return;  // Exit if validation fails
                }

                <?php
                    use Symfony\Component\HttpFoundation\Session\Session;
                    $session = new Session();
                    $token = $session->get('token');

                ?>

                var formData = $('#orderAddress').serialize();
                // console.log(formData);

                $.ajax({
                    url: '<?php echo e(route('api.addOrderAddress', ['token' => $token])); ?>',
                    type: 'POST',
                    data: formData,

                    success: function(response) {
                        toastr.success('Address Added Successfully');
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                    },
                    error: function(xhr, status, error) {
                        toastr.error(xhr.responseText);
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            const unitPrice = parseFloat($('#payableAmount').val()) || 0;
            const quantityInput = $('#quantity');
            const totalPayableInput = $('#totalPayable');
            const totalPriceDisplay = $('#totalPriceDisplay');
            const discountRow = $('#discountRow');
            const discountDisplay = $('#discountDisplay');
            const productDeals = JSON.parse($('#productDeals').val() || '[]');

            let appliedCouponDiscount = 0;
            let couponCode = '';

            function formatAmount(amount) {
                return Number(amount).toLocaleString('en-IN', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                });
            }

            function updateCheckoutTotal() {
                let quantity = parseInt(quantityInput.val(), 10) || 1;
                if (quantity < 1) {
                    quantity = 1;
                    quantityInput.val(1);
                }

                const matchedDeal = productDeals.find((deal) => parseInt(deal.quantity, 10) === quantity);
                const discountPercent = matchedDeal ? parseFloat(matchedDeal.discount || 0) : 0;
                const dealDiscountedTotal = unitPrice * quantity * (1 - (discountPercent / 100));
                
                // New logic: Apply coupon discount on top of deal discounted total
                const finalTotal = dealDiscountedTotal * (1 - (appliedCouponDiscount / 100));
                
                totalPayableInput.val(finalTotal.toFixed(2));
                
                if (discountPercent > 0) {
                    discountDisplay.text(`${discountPercent.toFixed(2)}%`);
                    discountRow.show();
                } else {
                    discountRow.hide();
                }

                // Show/Hide Coupon Discount Row
                if (appliedCouponDiscount > 0) {
                    $('#couponDiscountRow').css('display', 'flex');
                    $('#couponDiscountDisplay').text(`- ${appliedCouponDiscount.toFixed(2)}%`);
                } else {
                    $('#couponDiscountRow').hide();
                }

                totalPriceDisplay.html(`
                    <?php if($walletType == 'coin'): ?>
                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                    <?php else: ?>
                        <?php echo e($currency['value']); ?>

                    <?php endif; ?>
                    ${formatAmount(finalTotal)}
                `);
            }

            // Coupon Implementation
            $('#applyCouponBtn').click(function() {
                const code = $('#couponInput').val().trim();
                if (!code) {
                    $('#couponMessage').text('Please enter a coupon code').css('color', '#dc3545').show();
                    return;
                }

                let quantity = parseInt(quantityInput.val(), 10) || 1;
                const matchedDeal = productDeals.find((deal) => parseInt(deal.quantity, 10) === quantity);
                const discountPercent = matchedDeal ? parseFloat(matchedDeal.discount || 0) : 0;
                const currentDealTotal = unitPrice * quantity * (1 - (discountPercent / 100));

                $(this).prop('disabled', true).text('...');

                $.ajax({
                    url: '<?php echo e(route('front.validateProductCoupon')); ?>',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        coupon_code: code,
                        total_payable: currentDealTotal
                    },
                    success: function(response) {
                        $('#applyCouponBtn').prop('disabled', false).text('Apply');
                        if (response.status === 200) {
                            appliedCouponDiscount = response.recordList.discount_percentage;
                            couponCode = code;
                            $('#couponMessage').text(response.message).css('color', '#059669').show();
                            updateCheckoutTotal();
                            toastr.success(response.message);
                        } else {
                            appliedCouponDiscount = 0;
                            couponCode = '';
                            $('#couponMessage').text(response.message).css('color', '#dc3545').show();
                            updateCheckoutTotal();
                        }
                    },
                    error: function(xhr) {
                        $('#applyCouponBtn').prop('disabled', false).text('Apply');
                        appliedCouponDiscount = 0;
                        couponCode = '';
                        $('#couponMessage').text('Invalid coupon code').css('color', '#dc3545').show();
                        updateCheckoutTotal();
                    }
                });
            });

            quantityInput.on('input change', updateCheckoutTotal);
            updateCheckoutTotal();

            $('#orderBtn').click(function(e) {
                e.preventDefault();

                <?php
                    $token = $session->get('token');

                    $wallet = DB::table('user_wallets')
                    ->where('userId', '=', authcheck()['id'])
                    ->first();

                    if (!$wallet) {
                        $wallet = (object) ['amount' => 0];
                    }

                ?>

                var paymentMethod = 'wallet';

                if (!$("input[name='orderAddressId']:checked").val()) {
                    toastr.error('Please select an address.');
                    return;
                }

                updateCheckoutTotal();

                var payableAmount=$("#totalPayable").val();
                var walletamount="<?php echo e($wallet->amount); ?>";

                newpayableAmount=(parseFloat(payableAmount.replace(/,/g, '')));

                if(walletamount < newpayableAmount){
                    var pendingOrderData = $('#orderForm').serialize();
                    if (couponCode) {
                        pendingOrderData += '&coupon_code=' + encodeURIComponent(couponCode);
                    }
                    $.ajax({
                        url: '<?php echo e(route('front.checkout.preparePayment')); ?>',
                        type: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        data: pendingOrderData,
                        success: function() {
                            toastr.info('Opening payment. Your order will be placed after successful payment.');
                            $.ajax({
                                url: '<?php echo e(route('user.addpayment', ['token' => $token])); ?>',
                                type: 'POST',
                                data: {
                                    'amount':newpayableAmount,
                                    'cashback_amount':0,
                                    'payment_for':'astromall_checkout',
                                    'payment_method':'zwitch'
                                },
                                success: function(response) {
                                    if (response.status === 200 && response.zwitch_sdk) {
                                        Layer.checkout({
                                            token: response.zwitch_sdk.payment_token,
                                            accesskey: response.zwitch_sdk.access_key,
                                            theme: {
                                                logo: "<?php echo e($checkoutLogo ? url($checkoutLogo) : ''); ?>",
                                                color: "#3d9080",
                                                error_color: "#ff2b2b"
                                            }
                                        }, function(layerResponse) {
                                            if (layerResponse.status === "captured") {
                                                window.location.href = '<?php echo e(route('payment-response')); ?>?paymentOption=zwitch&status=success&payment_id=' + layerResponse.payment_id + '&order_id=' + response.recordList.orderId + '&pay_id=' + response.recordList.id + '&amount=' + response.recordList.amount;
                                            } else if (layerResponse.status === "failed") {
                                                window.location.href = '<?php echo e(route('payment-response')); ?>?paymentOption=zwitch&status=failed&payment_id=' + layerResponse.payment_id + '&order_id=' + response.recordList.orderId + '&pay_id=' + response.recordList.id + '&amount=' + response.recordList.amount;
                                            }
                                        });
                                        return;
                                    }

                                    window.location.href = response.url;
                                },

                                error: function(xhr, status, error) {
                                    toastr.error(xhr.responseJSON?.message || 'Unable to initiate payment.');
                                }
                            });
                        },
                        error: function(xhr) {
                            toastr.error(xhr.responseJSON?.message || 'Unable to prepare checkout payment.');
                        }
                    });
                    return false;
                }


                // var formData = $('#orderForm').serialize();
                // formData += '&paymentMethod=' + encodeURIComponent(paymentMethod);
                // console.log(formData);


                // Show SweetAlert confirmation dialog
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to proceed with the order?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, order now!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // User confirmed, proceed with the order
                        var paymentMethod = 'wallet';
                        var formData = $('#orderForm').serialize();
                        formData += '&paymentMethod=' + encodeURIComponent(paymentMethod);
                        if (couponCode) {
                            formData += '&coupon_code=' + encodeURIComponent(couponCode);
                        }

                        $.ajax({
                            url: '<?php echo e(route('api.addUserOrder', ['token' => $token])); ?>',
                            type: 'POST',
                            data: formData,
                            success: function(response) {
                                toastr.success('Product Ordered Successfully');
                                setTimeout(function() {
                                    window.location.href = '<?php echo e(route('front.home')); ?>';
                                }, 2000);
                            },
                            error: function(xhr, status, error) {
                                var errorMessage = JSON.parse(xhr.responseText).error.paymentMethod[0];
                                toastr.error(errorMessage);
                            }
                        });
                    }
                });
            });

            // Handle Enter key for orderForm
            $('#orderForm').on('submit', function(e) {
                e.preventDefault();
                $('#orderBtn').click();
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/checkout.blade.php ENDPATH**/ ?>