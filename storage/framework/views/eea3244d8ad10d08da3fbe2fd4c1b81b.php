<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto pb-5">
    <div class="container">
        <!-- Section Title -->
        <div class="text-center mb-5 mt-4">
            <h2 class="display-6 fw-bold text-decoration-underline" style="color: var(--theme-purple-dark);">Donate Now</h2>
            <p class="mt-3 text-muted">
                Your small contribution can make a big difference. Choose a cause or enter a custom amount to support.
            </p>
        </div>

        <div class="row">
            <!-- Left Side: Donation Options Grid -->
            <div class="col-lg-8">
                <div class="row row-cols-1 row-cols-md-2 g-4">
                    <?php $__currentLoopData = $donationOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col">
                            <div class="donation-card h-100" onclick="selectOption(this, <?php echo e($option->amount ?: 0); ?>)" data-id="<?php echo e($option->id); ?>">
                                <div class="donation-img-wrapper">
                                    <img src="<?php echo e($option->image ? full_asset_path($option->image) : asset('frontend/homeimage/group-puja.jpeg')); ?>" 
                                         class="donation-img" 
                                         alt="<?php echo e($option->title); ?>"
                                         onerror="this.src='<?php echo e(asset('frontend/homeimage/group-puja.jpeg')); ?>'">
                                    <div class="donation-overlay">
                                        <?php if($option->amount): ?>
                                            <span class="badge bg-purple shadow-sm"><?php echo e(systemflag('currencySymbol')); ?><?php echo e(number_format($option->amount, 0)); ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-pink shadow-sm">Custom</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="donation-card-body p-3">
                                    <h5 class="card-title fw-bold mb-1"><?php echo e($option->title); ?></h5>
                                    <p class="card-text text-muted small text-truncate-2">
                                        <?php echo e($option->description ?: 'Support this cause and help us bring a positive change.'); ?>

                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Right Side: Payment Sticky Summary -->
            <div class="col-lg-4 mt-4 mt-lg-0">
                <div class="payment-summary-card shadow-sm border-0 sticky-top" style="top: 100px; z-index: 10;">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4" style="color: var(--theme-purple-dark);">Donation Summary</h4>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold text-muted small text-uppercase">Donation Amount</label>
                            <div class="input-group input-group-lg border rounded-3 overflow-hidden">
                                <span class="input-group-text bg-light border-0"><?php echo e(systemflag('currencySymbol')); ?></span>
                                <input type="number" id="customAmount" class="form-control border-0 fw-bold" placeholder="Enter amount" min="1">
                            </div>
                            <div id="amountWarning" class="text-danger small mt-2 d-none">Please enter a valid amount.</div>
                        </div>

                        <ul class="list-unstyled mb-4 border-top pt-3">
                            <li class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal</span>
                                <span id="summarySubtotal" class="fw-bold"><?php echo e(systemflag('currencySymbol')); ?>0</span>
                            </li>
                            <?php
                                $gstPercent = systemflag('donation_gst_percentage') ?: 0;
                            ?>
                            <?php if($gstPercent > 0): ?>
                            <li class="d-flex justify-content-between mb-2">
                                <span class="text-muted">GST (<?php echo e($gstPercent); ?>%)</span>
                                <span id="summaryGST" class="fw-bold"><?php echo e(systemflag('currencySymbol')); ?>0</span>
                            </li>
                            <?php endif; ?>
                            <li class="d-flex justify-content-between border-top mt-3 pt-3">
                                <h5 class="fw-bold">Total</h5>
                                <h5 id="summaryTotal" class="fw-bold text-pink"><?php echo e(systemflag('currencySymbol')); ?>0</h5>
                            </li>
                        </ul>

                        <button onclick="handlePayment()" id="proceedBtn" class="btn btn-purple-lg w-100 py-3 rounded-pill fw-bold shadow-md">
                            Proceed to Pay
                        </button>
                        
                        <div class="text-center mt-3 text-muted small">
                            <i class="fa fa-shield-alt mr-1"></i> Secure Payment Gateway
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --theme-purple: #2d1a4e;
        --theme-purple-dark: #2d1a4e;
        --theme-pink: #e83e8c;
    }

    .donation-card {
        cursor: pointer;
        border: 2px solid #f0f0f0;
        border-radius: 20px;
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #fff;
    }

    .donation-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(111, 66, 193, 0.1);
        border-color: rgba(111, 66, 193, 0.3);
    }

    .donation-card.selected {
        border-color: var(--theme-purple);
        background: rgba(111, 66, 193, 0.02);
        box-shadow: 0 15px 30px rgba(111, 66, 193, 0.15);
    }

    .donation-img-wrapper {
        position: relative;
        height: 200px;
        overflow: hidden;
    }

    .donation-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .donation-card:hover .donation-img {
        transform: scale(1.1);
    }

    .donation-overlay {
        position: absolute;
        bottom: 15px;
        right: 15px;
    }

    .bg-purple { background-color: var(--theme-purple-dark); color: #fff; }
    .bg-pink { background-color: var(--theme-pink); color: #fff; }
    .text-pink { color: var(--theme-pink); }

    .payment-summary-card {
        border-radius: 24px;
        background: #fff;
        border: 1px solid #f0f0f0;
    }

    .btn-purple-lg {
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #8d63d2 100%);
        color: #fff;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-purple-lg:hover {
        background: linear-gradient(135deg, #5a32a3 0%, var(--theme-purple) 100%);
        color: #fff;
        transform: scale(1.02);
        box-shadow: 0 8px 20px rgba(111, 66, 193, 0.3);
    }

    .input-group-text {
        font-weight: 700;
        color: var(--theme-purple-dark);
        font-size: 1.25rem;
    }

    #customAmount:focus {
        box-shadow: none;
        outline: none;
    }

    .text-truncate-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    @media (max-width: 991px) {
        .sticky-top { position: static !important; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    let selectedAmount = 0;
    const gstPercent = <?php echo e(systemflag('donation_gst_percentage') ?: 0); ?>;

    function selectOption(element, amount) {
        // Remove selection from all cards
        document.querySelectorAll('.donation-card').forEach(card => {
            card.classList.remove('selected');
        });

        // Add selection to clicked card
        element.classList.add('selected');

        if (amount > 0) {
            selectedAmount = amount;
            document.getElementById('customAmount').value = amount;
        } else {
            selectedAmount = 0;
            document.getElementById('customAmount').value = '';
            document.getElementById('customAmount').focus();
        }
        updateSummary();
    }

    document.getElementById('customAmount').addEventListener('input', function() {
        selectedAmount = parseFloat(this.value) || 0;
        updateSummary();
    });

    function updateSummary() {
        const amount = selectedAmount;
        const gst = (amount * gstPercent) / 100;
        const total = amount + gst;

        const currency = "<?php echo e(systemflag('currencySymbol')); ?>";
        
        document.getElementById('summarySubtotal').innerText = currency + amount.toLocaleString('en-IN');
        if (document.getElementById('summaryGST')) {
            document.getElementById('summaryGST').innerText = currency + gst.toLocaleString('en-IN');
        }
        document.getElementById('summaryTotal').innerText = currency + total.toLocaleString('en-IN');
        
        if (amount > 0) {
            document.getElementById('amountWarning').classList.add('d-none');
        }
    }

    function handlePayment() {
        const amount = parseFloat(document.getElementById('customAmount').value);
        
        if (!amount || amount <= 0) {
            document.getElementById('amountWarning').classList.remove('d-none');
            return;
        }

        const proceedBtn = document.getElementById('proceedBtn');
        proceedBtn.disabled = true;
        proceedBtn.innerHTML = '<span class="spinner-border spinner-border-sm mr-2"></span>Processing...';

        $.ajax({
            url: "<?php echo e(route('front.donateNow')); ?>",
            type: 'POST',
            data: {
                _token: "<?php echo e(csrf_token()); ?>",
                amount: amount
            },
            success: function(response) {
                if (response.success && response.redirect) {
                    window.location.href = response.redirect;
                } else {
                    alert('Something went wrong. Please try again.');
                    resetBtn();
                }
            },
            error: function() {
                alert('Connection error. Please try again.');
                resetBtn();
            }
        });
    }

    function resetBtn() {
        const proceedBtn = document.getElementById('proceedBtn');
        proceedBtn.disabled = false;
        proceedBtn.innerHTML = 'Proceed to Pay';
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/donations.blade.php ENDPATH**/ ?>