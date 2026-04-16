<?php $__env->startSection('content'); ?>
<section class="puja-details-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="card-header bg-primary text-white p-4">
                        <h2 class="mb-0">Offerings (Chadhava) for <?php echo e($groupPuja->puja_name); ?></h2>
                        <p class="mb-0 opacity-75">Select additional offerings to enhance your puja experience</p>
                    </div>
                    <div class="card-body p-4">
                        <form action="<?php echo e(route('front.bookGroupChadhava')); ?>" method="POST" id="chadhavaForm">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="group_puja_id" value="<?php echo e($groupPuja->id); ?>">
                            
                            <div class="chadhava-list mb-4">
                                <?php $__empty_1 = true; $__currentLoopData = $groupPuja->chadhavas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chadhava): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="chadhava-item d-flex align-items-center p-3 mb-3 border rounded-3 hover-shadow transition">
                                        <div class="chadhava-img me-3">
                                            <?php if($chadhava->chadhava_image): ?>
                                                <img src="<?php echo e(asset($chadhava->chadhava_image)); ?>" alt="<?php echo e($chadhava->chadhava_name); ?>" class="rounded-3" style="width: 80px; height: 80px; object-fit: cover;">
                                            <?php else: ?>
                                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="chadhava-info flex-grow-1">
                                            <h5 class="mb-1"><?php echo e($chadhava->chadhava_name); ?></h5>
                                            <p class="text-primary fw-bold mb-0"><?php echo e($currency); ?><?php echo e(number_format($chadhava->chadhava_price, 2)); ?></p>
                                        </div>
                                        <div class="chadhava-check ms-3">
                                            <div class="form-check">
                                                <input class="form-check-input chadhava-cb" type="checkbox" name="chadhava_ids[]" value="<?php echo e($chadhava->id); ?>" data-price="<?php echo e($chadhava->chadhava_price); ?>" id="chadhava_<?php echo e($chadhava->id); ?>">
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="text-center py-5">
                                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No offerings available for this Puja at the moment.</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <?php if($groupPuja->chadhavas->count() > 0): ?>
                                <div class="order-summary bg-light p-4 rounded-4">
                                    <h4 class="mb-3">Order Summary</h4>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal</span>
                                        <span id="subtotal"><?php echo e($currency); ?>0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>GST (<?php echo e($gst); ?>%)</span>
                                        <span id="gst-amount"><?php echo e($currency); ?>0.00</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between mb-4">
                                        <span class="h5 mb-0">Total Amount</span>
                                        <span class="h5 mb-0 text-primary" id="total-amount"><?php echo e($currency); ?>0.00</span>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3" id="bookBtn" disabled>
                                        Proceed to Book Chadhava
                                    </button>
                                </div>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .hover-shadow:hover {
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.05)!important;
        border-color: var(--bs-primary)!important;
    }
    .transition {
        transition: all 0.3s ease;
    }
    .chadhava-item {
        cursor: pointer;
    }
    .form-check-input {
        width: 1.5em;
        height: 1.5em;
        cursor: pointer;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('.chadhava-cb');
        const subtotalEl = document.getElementById('subtotal');
        const gstEl = document.getElementById('gst-amount');
        const totalEl = document.getElementById('total-amount');
        const bookBtn = document.getElementById('bookBtn');
        const gstRate = <?php echo e($gst); ?>;
        const currency = "<?php echo e($currency); ?>";

        function updateTotals() {
            let subtotal = 0;
            let count = 0;
            checkboxes.forEach(cb => {
                if (cb.checked) {
                    subtotal += parseFloat(cb.dataset.price);
                    count++;
                }
            });

            const gstAmount = (subtotal * gstRate) / 100;
            const total = subtotal + gstAmount;

            subtotalEl.innerText = currency + subtotal.toFixed(2);
            gstEl.innerText = currency + gstAmount.toFixed(2);
            totalEl.innerText = currency + total.toFixed(2);

            bookBtn.disabled = count === 0;
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateTotals);
        });

        // Make the whole item clickable
        document.querySelectorAll('.chadhava-item').forEach(item => {
            item.addEventListener('click', function(e) {
                if (e.target.type !== 'checkbox') {
                    const cb = this.querySelector('.chadhava-cb');
                    cb.checked = !cb.checked;
                    updateTotals();
                }
            });
        });

        // AJAX Submission
        $('#chadhavaForm').on('submit', function(e) {
            e.preventDefault();
            
            const btn = $('#bookBtn');
            const originalText = btn.text();
            btn.text('Processing...');
            btn.prop('disabled', true);
            
            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status === 200) {
                        toastr.success(response.message);
                        
                        setTimeout(() => {
                            if (response.redirect) {
                                window.location.href = response.redirect;
                            } else {
                                window.location.href = "<?php echo e(route('front.getMypujalist')); ?>";
                            }
                        }, 1000);
                    } else {
                        toastr.error(response.message || 'Something went wrong');
                        btn.text(originalText);
                        btn.prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Error processing request';
                    toastr.error(msg);
                    btn.text(originalText);
                    btn.prop('disabled', false);
                }
            });
        });
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/group-puja-chadhava.blade.php ENDPATH**/ ?>