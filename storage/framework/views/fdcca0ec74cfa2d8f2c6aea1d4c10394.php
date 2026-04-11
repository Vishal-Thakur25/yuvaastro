<?php
    $chips = systemflag('donation_chips');
    $chipValues = $chips ? explode(',', $chips) : [10, 50, 100, 500, 1000];
    $currency = systemflag('currencySymbol');
    
    // Fetch enabled gateways
    $configData = configItem();
    $enabledGateways = [];
    $zwitchTestMode = true;
    if ($configData && isset($configData['payments']['gateway_configuration'])) {
        foreach ($configData['payments']['gateway_configuration'] as $key => $config) {
            if (isset($config['enable']) && $config['enable']) {
                $enabledGateways[$key] = $config;
                if ($key == 'zwitch') {
                    $zwitchTestMode = $config['testMode'] ?? true;
                }
            }
        }
    }
    $adminLogo = DB::table('systemflag')->where('name', 'AdminLogo')->value('value');
?>

<?php if(isset($enabledGateways['zwitch'])): ?>
    <script src="<?php echo e($zwitchTestMode ? 'https://sandbox-payments.open.money/layer' : 'https://payments.open.money/layer'); ?>"></script>
<?php endif; ?>
<?php if(isset($enabledGateways['razorpay'])): ?>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<?php endif; ?>

<div class="modal fade" id="donationModal" tabindex="-1" role="dialog" aria-labelledby="donationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header border-0 bg-light p-4">
                <div class="flex flex-col">
                    <h5 class="modal-title font-bold text-xl" id="donationModalLabel">Support Our Cause</h5>
                    <p class="text-gray-500 mb-0">Choose an amount to donate</p>
                </div>
                <button type="button" class="close text-3xl" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <div class="donation-chips-container grid grid-cols-3 gap-3">
                    <?php $__currentLoopData = $chipValues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button class="donation-chip-btn flex items-center justify-center p-3 border-2 border-purple-100 rounded-xl hover:bg-purple-50 hover:border-purple-500 transition-all font-bold text-purple-700" onclick="selectAmount(<?php echo e(trim($value)); ?>, this)">
                            <?php echo e($currency); ?><?php echo e(trim($value)); ?>

                        </button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                
                <div class="mt-4">
                    <label class="font-medium text-gray-700 mb-2 block">Or enter custom amount</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-right-0"><?php echo e($currency); ?></span>
                        <input type="number" id="customDonationAmount" class="form-control border-left-0" placeholder="Enter amount" oninput="clearAmountSelection()">
                    </div>
                </div>

                <div class="mt-4">
                    <label class="font-medium text-gray-700 mb-2 block">Select Payment Method</label>
                    <div class="gateway-selection-container flex flex-wrap gap-3">
                        <?php $__currentLoopData = $enabledGateways; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $config): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="gateway-item flex-1 min-w-[100px]">
                                <input type="radio" name="donationGateway" id="gateway_<?php echo e($key); ?>" value="<?php echo e($key); ?>" class="hidden peer">
                                <label for="gateway_<?php echo e($key); ?>" class="flex flex-col items-center justify-center p-3 border-2 border-gray-100 rounded-xl cursor-copy hover:bg-gray-50 peer-checked:border-purple-500 peer-checked:bg-purple-50 transition-all">
                                    <img src="/assets-pg/imgs/payment-images/<?php echo e($key); ?>-small.png" alt="<?php echo e($key); ?>" class="h-8 object-contain mb-1">
                                    <span class="text-[10px] font-bold uppercase text-gray-500"><?php echo e($key); ?></span>
                                </label>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="mt-4">
                    <button class="btn btn-primary btn-block btn-lg rounded-xl font-bold shadow-lg py-3" onclick="handleDonation()">
                        Donate Now
                    </button>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 bg-gray-50">
                <p class="text-xs text-center text-gray-400 w-full mb-0">
                    Your donation helps us grow. Thank you for your support!
                </p>
            </div>
        </div>
    </div>
</div>

<script>
let selectedDonationAmount = 0;

function selectAmount(amount, button) {
    selectedDonationAmount = amount;
    $('#customDonationAmount').val('');
    $('.donation-chip-btn').removeClass('bg-purple-500 text-white border-purple-500').addClass('bg-white border-purple-100 text-purple-700');
    $(button).removeClass('bg-white border-purple-100 text-purple-700').addClass('bg-purple-500 text-white border-purple-500');
}

function clearAmountSelection() {
    selectedDonationAmount = 0;
    $('.donation-chip-btn').removeClass('bg-purple-500 text-white border-purple-500').addClass('bg-white border-purple-100 text-purple-700');
}

function handleDonation() {
    let amount = selectedDonationAmount || $('#customDonationAmount').val();
    let gateway = $('input[name="donationGateway"]:checked').val();

    if (!amount || amount <= 0) {
        toastr.error('Please select or enter an amount');
        return;
    }

    if (!gateway) {
        // Auto-select first if none selected
        gateway = $('input[name="donationGateway"]').first().val();
        if(!gateway) {
            toastr.error('No payment methods available');
            return;
        }
    }

    processDonation(amount, gateway);
}

$(document).ready(function() {
    $('input[name="donationGateway"]').first().prop('checked', true);
});

function processDonation(amount, gateway) {
    // Check if user is logged in
    <?php if(!authcheck()): ?>
        $('#donationModal').modal('hide');
        $('#loginSignUp').modal('show');
        toastr.info('Please login to continue donation');
        return;
    <?php endif; ?>

    Swal.fire({
        title: 'Processing...',
        text: 'Please wait while we initiate your payment',
        allowOutsideClick: false,
        showConfirmButton: false,
        willOpen: () => {
            Swal.showLoading();
        }
    });

    $.ajax({
        url: "<?php echo e(route('front.donateNow')); ?>",
        type: 'POST',
        data: {
            amount: amount,
            gateway: gateway,
            _token: "<?php echo e(csrf_token()); ?>"
        },
        success: function(response) {
            if (response.success && response.userDetails) {
                // Call payment-process directly
                $.ajax({
                    type: 'post',
                    url: '<?php echo e(route('payment-process')); ?>',
                    dataType: "JSON",
                    data: {
                        paymentOption: gateway,
                        _token: "<?php echo e(csrf_token()); ?>",
                        ...response.userDetails
                    },
                    success: function(processResponse) {
                        Swal.close();
                        if (processResponse.paymentOption == "zwitch") {
                            if (processResponse.status == 'success') {
                                $('#donationModal').modal('hide');
                                Layer.checkout({
                                    token: processResponse.payment_token,
                                    accesskey: processResponse.access_key,
                                    theme: {
                                        logo: "<?php echo e($adminLogo ? url($adminLogo) : ''); ?>",
                                        color: "#3d9080",
                                        error_color: "#ff2b2b"
                                    }
                                }, function(layerResponse) {
                                    if (layerResponse.status === "captured") {
                                         window.location.href = '<?php echo e(route('payment-response')); ?>?paymentOption=zwitch&payment_id=' + layerResponse.payment_id + '&status=success&order_id=' + processResponse.order_id + '&pay_id=' + processResponse.pay_id + '&amount=' + processResponse.amount;
                                    } else if (layerResponse.status === "failed") {
                                         window.location.href = '<?php echo e(route('payment-response')); ?>?paymentOption=zwitch&payment_id=' + layerResponse.payment_id + '&status=failed&order_id=' + processResponse.order_id + '&pay_id=' + processResponse.pay_id + '&amount=' + processResponse.amount;
                                    }
                                });
                            } else {
                                toastr.error(processResponse.errorMessage || 'Failed to initiate Zwitch payment');
                            }
                        } else if (processResponse.paymentOption == "razorpay") {
                             $('#donationModal').modal('hide');
                             var options = {
                                "key": processResponse.razorpayKeyId,
                                "amount": processResponse.razorpayAmount,
                                "currency": "INR",
                                "name": "<?php echo e(systemflag('AppName')); ?>",
                                "handler": function(res) {
                                    window.location.href = '<?php echo e(route('payment-response')); ?>?paymentOption=razorpay&payment_id=' + res.razorpay_payment_id + '&status=success&pay_id=' + processResponse.pay_id;
                                }
                            };
                            var rzp1 = new Razorpay(options);
                            rzp1.open();
                        } else if (processResponse.payment_url) {
                            window.location.href = processResponse.payment_url;
                        } else if (processResponse.redirect_url) {
                            window.location.href = processResponse.redirect_url;
                        } else if (processResponse.checkoutUrl) {
                            window.location.href = processResponse.checkoutUrl;
                        } else {
                            // Fallback to the selection page if we can't handle it directly
                            window.location.href = response.redirect + '&gateway=' + gateway;
                        }
                    },
                    error: function(err) {
                        Swal.close();
                        toastr.error('Failed to process payment');
                    }
                });
            } else {
                Swal.close();
                toastr.error(response.message || 'Something went wrong');
            }
        },
        error: function() {
            Swal.close();
            toastr.error('Failed to initiate donation');
        }
    });
}
</script>

<style>
    .donation-chip-btn {
        background: white;
        text-decoration: none;
    }
    .donation-chip-btn:focus {
        outline: none;
    }
    .donation-chip-btn.bg-purple-500 {
        background-color: #6f42c1 !important;
        border-color: #6f42c1 !important;
        color: white !important;
    }
    .gateway-selection-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 12px;
    }
    .cursor-copy {
        cursor: pointer;
    }
</style>
<?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/components/donation-modal.blade.php ENDPATH**/ ?>