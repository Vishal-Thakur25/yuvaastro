
<?php $__env->startSection('content'); ?>
<style>

:root{
    --theme-purple: #3e2a5e;
    --theme-purple-dark: #2a1c40;
    --theme-purple-light: #523a7a
}
    select[name="country"].select2 + .select2-container,
    select[name="state"].select2 + .select2-container,
    select[name="city"].select2 + .select2-container {
        border: 1px solid #ced4da;
        border-radius: 5px;
    }
   .card {
  box-shadow: 0 4px 20px #f5f5f5;
}
 .puja-item img{
        width: 80px; height: 80px; object-fit: cover;
    }
@media(max-width:991px){
    .puja-item{
        display: flex;
        flex-direction: column;
    }
    .puja-item img{
        width:100%;
        height:auto;
    }
    h6{
        font-size:15px !important;
    }
    p{
        font-size:10px;
    }
    .puja-item .text-right{
        display: flex;
        justify-content: space-between;
    }
}
</style>
<?php
        $countries = DB::table('countries2')
    ->get();

    $countries2 = DB::table('countries')
    ->orderByRaw("CASE WHEN phonecode = 91 THEN 0 ELSE 1 END")
    ->get();
?>
   


    <div class="ds-head-populararticle cat-pages" style="background:var(--theme-purple-dark_">
        <div class="containers">
            <div class="row">
                <div class="col-sm-12 mt-4">
                    <div class="row">
                        <div class="col-12 mb-5">
                            <h2 class="cat-heading font-24 font-weight-bold">Puja Checkout <span class="color-red">Form</span>
                            </h2>

                        </div>
                        <div class="col-12">
                             <form class="font-14" method="POST" id="orderForm" action="javascript:void(0);" onsubmit="return false;" autocomplete="off">
                                <input type="hidden" name="astrologer_id" value="<?php echo e($astrologer->id ?? ''); ?>">
                                <input type="hidden" name="orderAddressId" value="0">
                                <input type="hidden" name="pujaId" value="<?php echo e($PujaDetails->id); ?>">
                                <?php if(isset($isGroup) && $isGroup): ?>
                                    <input type="hidden" name="group_puja_id" value="<?php echo e($PujaDetails->id); ?>">
                                <?php endif; ?>
                                <?php if(isset($PujaDetails->packages->id)): ?>
                                    <input type="hidden" name="packageId" value="<?php echo e($PujaDetails->packages->id); ?>">
                                <?php endif; ?>
                                <input type="hidden" value="<?php echo e(number_format($basePrice, 2, '.', '')); ?>" name="payableAmount">
                                <input type="hidden" value="<?php echo e(number_format($totalAmount, 2, '.', '')); ?>" name="totalPayable" id="totalPayable">

                                <div class="row">
                                    <!-- Left Column: Details & Items -->
                                    <div class="col-lg-8">
                                        <!-- Execution Details -->
                                        <div class="card shadow-lg border-0 mb-4 rounded-lg">
                                            <div class="card-body">
                                                <h6 class="font-weight-bold mb-3" style="color: var(--theme-purple-dark)">1. Execution Details</h6>
                                                <div class="form-group mb-2">
                                                    <label for="puja_start_datetime" class="font-weight-bold text-dark">Preferred Puja Date & Time <span class="text-danger">*</span></label>
                                                    <input type="datetime-local" name="puja_start_datetime" id="puja_start_datetime" class="form-control border-light shadow-none py-4 bg-light" 
                                                    value="<?php echo e(isset($isGroup) && $isGroup && $PujaDetails->puja_start_datetime ? $PujaDetails->puja_start_datetime->format('Y-m-d\TH:i') : ''); ?>" 
                                                    <?php echo e(isset($isGroup) && $isGroup ? 'readonly' : ''); ?> required>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Item List (Payment Details) -->
                                        <div class="card shadow-lg border-0 mb-4 rounded-lg">
                                            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                                <h6 class="font-weight-bold mb-2" style="color: var(--theme-purple-dark)">2. Payment Details</h6>
                                            </div>
                                            <div class="card-body p-4">
                                                <div class="puja-item d-flex align-items-center mb-0">
                                                    <div class="position-relative">
                                                        <img src="<?php echo e(!empty($PujaDetails->puja_images) ? Str::startsWith($PujaDetails->puja_images[0], ['http://','https://']) ? $PujaDetails->puja_images[0] : '/' . $PujaDetails->puja_images[0] : asset('frontend/homeimage/360.png')); ?>" class="rounded shadow-sm">
                                                    </div>
                                                    <div class="flex-grow-1 px-3">
                                                        <h6 class="font-weight-bold mb-1 text-black"><?php echo e($PujaDetails->puja_title); ?></h6>
                                                        <?php if(isset($PujaDetails->packages->id)): ?>
                                                            <p class="text-black font-weight-bold small mb-0"><?php echo e($PujaDetails->packages->title); ?> (<?php echo e($PujaDetails->packages->person); ?> Person)</p>
                                                        <?php endif; ?>
                                                        
                                                        <!-- Quantity Control -->
                                                        <!--<div class="d-flex align-items-center mt-2">-->
                                                        <!--    <div class="input-group input-group-sm mb-0" style="width: 100px;">-->
                                                        <!--        <div class="input-group-prepend">-->
                                                        <!--            <button class="btn btn-outline-secondary border-light bg-light" type="button" onclick="updateQty(-1)">-</button>-->
                                                        <!--        </div>-->
                                                        <!--        <input type="text" class="form-control text-center bg-white border-light font-weight-bold" value="1" readonly id="pujaQty" name="quantity">-->
                                                        <!--        <div class="input-group-append">-->
                                                        <!--            <button class="btn btn-outline-secondary border-light bg-light" type="button" onclick="updateQty(1)">+</button>-->
                                                        <!--        </div>-->
                                                        <!--    </div>-->
                                                        <!--</div>-->
                                                    </div>
                                                    <div class="text-right">
                                                        <div class="mb-3">
                                                            <a href="javascript:void(0);" onclick="confirmRemove()" class="text-muted"><i class="far fa-trash-alt font-18"></i></a>
                                                        </div>
                                                        <div class="font-weight-bold text-dark h6 mb-0"><?php echo e($currency->value); ?><?php echo e(number_format($basePrice, 2)); ?></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- Puja Chadhava Section -->
                                        <?php if(isset($PujaDetails->chadhavas) && count($PujaDetails->chadhavas) > 0): ?>
                                        <div class="card shadow-lg border-0 mb-4 rounded-lg">
                                            <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                                                <h6 class="font-weight-bold mb-2" style="color: var(--theme-purple-dark)">3. Puja Chadhava (Optional Offerings)</h6>
                                            </div>
                                            <div class="card-body p-4">
                                                <?php $__currentLoopData = $PujaDetails->chadhavas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $chadhava): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <div class="d-flex align-items-center mb-3 p-2 border rounded chadhava-row" style="cursor: pointer;">
                                                    <div class="custom-control custom-checkbox mr-3">
                                                        <input type="checkbox" class="custom-control-input chadhava-checkbox" 
                                                            id="chadhava_<?php echo e($chadhava->id); ?>" 
                                                            name="chadhava_ids[]" 
                                                            value="<?php echo e($chadhava->id); ?>"
                                                            data-price="<?php echo e($chadhava->chadhava_price); ?>"
                                                            data-name="<?php echo e($chadhava->chadhava_name); ?>">
                                                        <label class="custom-control-label" for="chadhava_<?php echo e($chadhava->id); ?>"></label>
                                                    </div>
                                                    <img src="<?php echo e($chadhava->chadhava_image ? asset($chadhava->chadhava_image) : asset('frontend/homeimage/360.png')); ?>" class="rounded mr-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                    <div class="flex-grow-1">
                                                        <h6 class="font-weight-bold mb-0"><?php echo e($chadhava->chadhava_name); ?></h6>
                                                        <p class="text-muted small mb-0">+<?php echo e($currency->value); ?><?php echo e(number_format($chadhava->chadhava_price, 2)); ?></p>
                                                    </div>
                                                </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                    </div>

                                    <!-- Right Column: Summary & Coupon -->
                                    <div class="col-lg-4">
                                        <!-- Coupon Section -->
                                        <div class="card shadow-lg border-0 mb-4 rounded-lg">
                                            <div class="card-body">
                                                <h6 class="font-weight-bold mb-3">Coupon Code</h6>
                                                <div class="d-flex mb-1">
                                                    <div class="flex-grow-1 mr-2 mt-1">
                                                        <p class="text-black small mb-1">Have a promo code?</p>
                                                        <input type="text" id="couponInput" name="coupon_code" class="form-control bg-light border-0 py-4 shadow-none" placeholder="Enter Coupon Code">
                                                    </div>
                                                    <div class="align-self-end mb-1">
                                                        <button type="button" id="applyCouponBtn" class="btn btn-outline-secondary px-3 py-2 rounded-pill font-12 font-weight-bold">Apply Now</button>
                                                    </div>
                                                </div>
                                                <div id="couponMessage" class="mt-2 small font-weight-bold"></div>
                                            </div>
                                        </div>

                                        <!-- Final Summary -->
                                        <div class="card shadow-lg border-0 rounded-lg overflow-hidden">
                                            <div class="card-body p-4">
                                                <div class="d-flex justify-content-between mb-3 text-black">
                                                    <span>Subtotal</span>
                                                    <span class="font-weight-semi-bold"><?php echo e($currency->value); ?><span id="subtotalDisplay"><?php echo e(number_format($basePrice, 2)); ?></span></span>
                                                </div>
                                                <div id="discountRow" class="justify-content-between mb-3 text-success font-weight-bold" style="display: none;">
                                                    <span>Discount (<span id="discountPercentDisplay">0</span>%)</span>
                                                    <span>- <?php echo e($currency->value); ?><span id="discountAmountDisplay">0.00</span></span>
                                                </div>
                                                <div class="d-flex justify-content-between mb-4 text-black">
                                                    <span>Fees & Taxes (<?php echo e($gstPercentage); ?>%)</span>
                                                    <span class="font-weight-semi-bold"><?php echo e($currency->value); ?><span id="taxDisplay"><?php echo e(number_format($gstAmount, 2)); ?></span></span>
                                                </div>
                                                <hr class="my-3">
                                                <div class="d-flex justify-content-between mb-4 h4 font-weight-bold" style="color: var(--theme-purple-dark)">
                                                    <span>Total</span>
                                                    <span><?php echo e($currency->value); ?><span id="totalDisplay"><?php echo e(number_format($totalAmount, 2)); ?></span></span>
                                                </div>
                                                <button type="submit" class="btn btn-warning btn-block py-3 font-weight-bold text-uppercase rounded-pill shadow-sm mt-2"
                                                    id="orderBtn" style="background: var(--theme-purple-dark); border: none; color: #fff; letter-spacing: 1px;">
                                                    Pay Now
                                                </button>
                                            </div>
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
                if (form.checkValidity() === false) {
                    form.reportValidity();
                    return;  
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
        const unitPrice = <?php echo e($basePrice); ?>;
        const gstPercent = <?php echo e($gstPercentage); ?>;
        let currentQty = 1;
        let appliedDiscountPercent = 0;

        function updateQty(delta) {
            currentQty = Math.max(1, currentQty + delta);
            $('#pujaQty').val(currentQty);
            
            let chadhavaTotal = 0;
            $('.chadhava-checkbox:checked').each(function() {
                chadhavaTotal += parseFloat($(this).data('price'));
            });

            const subtotal = (unitPrice * currentQty) + chadhavaTotal;
            const discountAmount = ((unitPrice * currentQty) * appliedDiscountPercent) / 100;
            const discountedSubtotal = subtotal - discountAmount;
            const tax = (discountedSubtotal * gstPercent) / 100;
            const total = discountedSubtotal + tax;

            $('#subtotalDisplay').text(subtotal.toLocaleString(undefined, {minimumFractionDigits: 2}));
            
            if (appliedDiscountPercent > 0) {
                $('#discountRow').css('display', 'flex');
                $('#discountAmountDisplay').text(discountAmount.toLocaleString(undefined, {minimumFractionDigits: 2}));
                $('#discountPercentDisplay').text(appliedDiscountPercent);
            } else {
                $('#discountRow').hide();
            }

            $('#taxDisplay').text(tax.toLocaleString(undefined, {minimumFractionDigits: 2}));
            $('#totalDisplay').text(total.toLocaleString(undefined, {minimumFractionDigits: 2}));
            
            $('#totalPayable').val(total.toFixed(2));
            $('input[name="payableAmount"]').val(subtotal.toFixed(2));
        }

        $('.chadhava-checkbox').on('change', function() {
            updateQty(0);
        });

        $(document).on('click', '.chadhava-row', function(e) {
            if ($(e.target).hasClass('chadhava-checkbox') || $(e.target).hasClass('custom-control-label')) {
                return;
            }
            const cb = $(this).find('.chadhava-checkbox');
            cb.prop('checked', !cb.prop('checked'));
            updateQty(0);
        });

        $('#applyCouponBtn').click(function() {
            const code = $('#couponInput').val();
            if (!code) {
                $('#couponMessage').text('Please enter a coupon code').removeClass('text-success').addClass('text-danger');
                return;
            }

            $(this).prop('disabled', true).text('Checking...');

            $.ajax({
                url: '<?php echo e(route('front.validateCoupon')); ?>',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    coupon_code: code,
                    base_price: unitPrice * currentQty
                },
                success: function(response) {
                    $('#applyCouponBtn').prop('disabled', false).text('Apply Now');
                    if (response.status === 200) {
                        appliedDiscountPercent = response.recordList.discount_percentage;
                        $('#couponMessage').text('Coupon Applied: ' + appliedDiscountPercent + '% Off').removeClass('text-danger').addClass('text-success');
                        updateQty(0);
                        toastr.success('Coupon Applied Successfully');
                    } else {
                        appliedDiscountPercent = 0;
                        $('#couponMessage').text('Invalid Coupon Code').removeClass('text-success').addClass('text-danger');
                        updateQty(0);
                    }
                },
                error: function(xhr) {
                    $('#applyCouponBtn').prop('disabled', false).text('Apply Now');
                    appliedDiscountPercent = 0;
                    $('#couponMessage').text('Invalid Coupon Code').removeClass('text-success').addClass('text-danger');
                    updateQty(0);
                    toastr.error('Invalid Coupon Code');
                }
            });
        });

        function confirmRemove() {
            Swal.fire({
                title: 'Remove Item?',
                text: "Are you sure you want to remove this puja from checkout?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, remove it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "<?php echo e(route('front.home')); ?>";
                }
            });
        }

        $(document).ready(function() {
            $('#orderBtn').click(function(e) {
                e.preventDefault();
                var token = "<?php echo e($token); ?>";
                
                if (!token) {
                    Swal.fire({
                        title: 'Login Required',
                        text: 'Your session has expired. Please login again to continue.',
                        icon: 'warning',
                        confirmButtonColor: '#FFD200',
                        confirmButtonText: 'Login Now'
                    }).then((result) => {
                        window.location.href = "<?php echo e(route('login.index')); ?>";
                    });
                    return;
                }

                var pujaStartDatetime = $('#puja_start_datetime').val();

                if (!pujaStartDatetime) {
                    toastr.error('Preferred Puja Date & Time is required.');
                    $('#puja_start_datetime').focus();
                    return;
                }

                Swal.fire({
                    title: 'Proceed to Payment?',
                    text: "Total Amount: <?php echo e($currency->value); ?>" + $('#totalDisplay').text(),
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonColor: '#FFD200',
                    confirmButtonText: 'Yes, Pay Now',
                    cancelButtonColor: '#d33',
                }).then((result) => {
                    if (result.isConfirmed) {
                        var formData = $('#orderForm').serialize();
                        formData += '&paymentMethod=online&payment_method=zwitch'; 

                        $.ajax({
                            url: '<?php echo e(route('front.addUserPujaOrder', ['token' => ''])); ?>' + token,
                            type: 'POST',
                            data: formData,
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
                                } else if(response.redirect) {
                                    window.location.href = response.redirect;
                                } else {
                                    <?php if(isset($isGroup) && $isGroup): ?>
                                        Swal.fire({
                                            title: 'Participated!',
                                            text: 'You have participated!! Our team will connect with you soon',
                                            icon: 'success',
                                            confirmButtonColor: '#3e2a5e',
                                            confirmButtonText: 'Great!'
                                        }).then((result) => {
                                            window.location.href = '<?php echo e(route('front.home')); ?>';
                                        });
                                    <?php else: ?>
                                        toastr.success('Puja Ordered Successfully');
                                        setTimeout(function() {
                                            window.location.href = '<?php echo e(route('front.home')); ?>';
                                        }, 2000);
                                    <?php endif; ?>
                                }
                            },
                            error: function(xhr) {
                                if (xhr.status === 401 && xhr.responseJSON.redirect) {
                                    window.location.href = xhr.responseJSON.redirect;
                                    return;
                                }
                                let errorMsg = 'Failed to place order.';
                                if (xhr.responseJSON && xhr.responseJSON.error) {
                                    errorMsg = Object.values(xhr.responseJSON.error)[0][0];
                                }
                                toastr.error(errorMsg);
                            }
                        });
                    }
                });
            });
        });

    </script>
    
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/puja-checkout.blade.php ENDPATH**/ ?>