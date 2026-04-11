<?php $__env->startSection('subhead'); ?>
    <title>Donation Transactions</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">Donation Transactions</h2>
    </div>
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
            <table class="table table-report -mt-2">
                <thead>
                    <tr>
                        <th class="whitespace-nowrap">USER</th>
                        <th class="whitespace-nowrap">AMOUNT</th>
                        <th class="whitespace-nowrap">GST</th>
                        <th class="whitespace-nowrap">TOTAL</th>
                        <th class="whitespace-nowrap">TRANSACTION ID</th>
                        <th class="whitespace-nowrap">STATUS</th>
                        <th class="whitespace-nowrap text-center">DATE</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $donations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $donation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="intro-x">
                            <td>
                                <a href="" class="font-medium whitespace-nowrap"><?php echo e($donation->user->name ?? 'N/A'); ?></a>
                                <div class="text-slate-500 text-xs whitespace-nowrap mt-0.5"><?php echo e($donation->user->contactNo ?? ''); ?></div>
                            </td>
                            <td>₹<?php echo e(number_format($donation->amount, 2)); ?></td>
                            <td>₹<?php echo e(number_format($donation->gst_amount, 2)); ?> (<?php echo e($donation->gst_percentage); ?>%)</td>
                            <td>₹<?php echo e(number_format($donation->total_amount, 2)); ?></td>
                            <td><?php echo e($donation->transaction_id ?? '-'); ?></td>
                            <td>
                                <?php if($donation->status == 'success'): ?>
                                    <span class="text-success">Success</span>
                                <?php elseif($donation->status == 'pending'): ?>
                                    <span class="text-warning">Pending</span>
                                <?php else: ?>
                                    <span class="text-danger">Failed</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?php echo e($donation->created_at->format('d M Y, h:i A')); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-row sm:flex-nowrap items-center">
            <?php echo e($donations->links()); ?>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/pages/donations/index.blade.php ENDPATH**/ ?>