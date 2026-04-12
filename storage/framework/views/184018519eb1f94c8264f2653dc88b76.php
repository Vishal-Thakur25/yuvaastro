<?php $__env->startSection('subhead'); ?>
    <title>Announcement Bar Settings</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">Announcement Bar Management</h2>
    </div>
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 lg:col-span-8">
            <!-- BEGIN: Form Validation -->
            <div class="intro-y box">
                <div class="p-5">
                    <form method="POST" action="<?php echo e(route('update.donation.settings')); ?>">
                        <?php echo csrf_field(); ?>
                        <?php $__currentLoopData = $settings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $setting): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="mt-3">
                                <label for="<?php echo e($setting->name); ?>" class="form-label"><?php echo e($setting->displayName); ?></label>
                                <?php if($setting->name == 'donation_chips'): ?>
                                    <input id="<?php echo e($setting->name); ?>" type="text" name="settings[<?php echo e($setting->name); ?>]" class="form-control" value="<?php echo e($setting->value); ?>" placeholder="e.g. 10, 50, 100, 500">
                                    <div class="form-help text-gray-500">Comma separated values for chips.</div>
                                <?php elseif($setting->name == 'donation_gst_percentage'): ?>
                                    <input id="<?php echo e($setting->name); ?>" type="number" step="0.01" name="settings[<?php echo e($setting->name); ?>]" class="form-control" value="<?php echo e($setting->value); ?>">
                                <?php else: ?>
                                    <input id="<?php echo e($setting->name); ?>" type="text" name="settings[<?php echo e($setting->name); ?>]" class="form-control" value="<?php echo e($setting->value); ?>">
                                <?php endif; ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <div class="mt-5">
                            <button type="submit" class="btn btn-primary w-24">Save</button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- END: Form Layout -->
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/pages/donations/settings.blade.php ENDPATH**/ ?>