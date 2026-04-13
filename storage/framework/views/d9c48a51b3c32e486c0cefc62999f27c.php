<?php $__env->startSection('subhead'); ?>
    <title>Add Donation Option</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
    <div class="intro-y flex items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">Add Donation Option</h2>
    </div>
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12">
            <div class="intro-y box">
                <div class="p-5">
                    <form action="<?php echo e(route('donation-options.store')); ?>" method="POST" enctype="multipart/form-data">
                        <?php echo csrf_field(); ?>
                        <div class="grid grid-cols-12 gap-4 gap-y-5">
                            <div class="intro-y col-span-12 sm:col-span-6">
                                <label for="title" class="form-label">Title</label>
                                <input id="title" name="title" type="text" class="form-control" placeholder="e.g. Save a Cow" required>
                            </div>
                            <div class="intro-y col-span-12 sm:col-span-6">
                                <label for="amount" class="form-label">Amount (Leave blank for custom enter by user)</label>
                                <input id="amount" name="amount" type="number" class="form-control" placeholder="e.g. 501">
                            </div>
                            <div class="intro-y col-span-12 sm:col-span-6">
                                <label for="display_order" class="form-label">Display Order</label>
                                <input id="display_order" name="display_order" type="number" class="form-control" value="0">
                            </div>
                            <div class="intro-y col-span-12 sm:col-span-6">
                                <label for="image" class="form-label">Image</label>
                                <input id="image" name="image" type="file" class="form-control">
                            </div>
                            <div class="intro-y col-span-12 flex items-center justify-center mt-5">
                                <button type="button" class="btn btn-outline-secondary w-24 mr-1" onclick="window.history.back()">Cancel</button>
                                <button type="submit" class="btn btn-primary w-24">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/pages/donations/create.blade.php ENDPATH**/ ?>