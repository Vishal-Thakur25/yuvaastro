

<?php $__env->startSection('subhead'); ?>
<title><?php echo e(isset($groupPuja) ? 'Edit' : 'Add'); ?> Group Puja</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 mt-2">
        <div class="intro-y box">
            <div class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                <h2 class="font-medium text-base mr-auto"><?php echo e(isset($groupPuja) ? 'Edit' : 'Add'); ?> Group Puja</h2>
            </div>
            <div class="p-5">
                <form action="<?php echo e(isset($groupPuja) ? route('group-puja.update', $groupPuja->id) : route('group-puja.store')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="existing_image" value="<?php echo e($groupPuja->puja_image ?? ''); ?>">
                    <div class="grid grid-cols-12 gap-6">
                        <div class="col-span-12 sm:col-span-6">
                            <label for="puja_name" class="form-label">Puja Name <span class="text-danger">*</span></label>
                            <input type="text" name="puja_name" id="puja_name" class="form-control w-full" required value="<?php echo e(old('puja_name', @$groupPuja->puja_name)); ?>" placeholder="Enter puja name">
                        </div>
                        <div class="col-span-12 sm:col-span-6">
                            <label for="puja_price" class="form-label">Puja Price <span class="text-danger">*</span></label>
                            <input type="number" min="0" step="0.01" name="puja_price" id="puja_price" class="form-control w-full" required value="<?php echo e(old('puja_price', @$groupPuja->puja_price)); ?>" placeholder="Enter puja price">
                        </div>
                    </div>

                    <div class="grid grid-cols-12 gap-6 mt-5">
                        <div class="col-span-12 sm:col-span-6">
                            <label for="place" class="form-label">Place <span class="text-danger">*</span></label>
                            <input type="text" name="place" id="place" class="form-control w-full" required value="<?php echo e(old('place', @$groupPuja->place)); ?>" placeholder="Enter place">
                        </div>
                        <div class="col-span-12 sm:col-span-6">
                            <label for="zoom_link" class="form-label">Zoom Link</label>
                            <input type="url" name="zoom_link" id="zoom_link" class="form-control w-full" value="<?php echo e(old('zoom_link', @$groupPuja->zoom_link)); ?>" placeholder="Enter Zoom meeting link later">
                            <small class="text-slate-500">Optional. You can add or update this before the puja starts.</small>
                        </div>
                    </div>

                    <div class="grid grid-cols-12 gap-6 mt-5">
                        <div class="col-span-12 sm:col-span-6">
                            <label for="puja_start_time" class="form-label">Puja Start Time</label>
                            <input type="datetime-local" name="puja_start_time" id="puja_start_time" class="form-control w-full" value="<?php echo e(old('puja_start_time', isset($groupPuja->puja_start_time) ? date('Y-m-d\TH:i', strtotime($groupPuja->puja_start_time)) : '')); ?>">
                        </div>
                        <div class="col-span-12 sm:col-span-6">
                            <label for="puja_image" class="form-label">Puja Image <?php echo e(isset($groupPuja) ? '' : '*'); ?></label>
                            <input type="file" name="puja_image" id="puja_image" class="form-control w-full" accept="image/*" <?php echo e(isset($groupPuja) ? '' : 'required'); ?>>
                        </div>
                    </div>

                    <div class="mt-5">
                        <label for="puja_description" class="form-label">Puja Description <span class="text-danger">*</span></label>
                        <textarea name="puja_description" id="puja_description" class="form-control w-full" rows="5" required placeholder="Enter puja description"><?php echo e(old('puja_description', @$groupPuja->puja_description)); ?></textarea>
                    </div>

                    <div class="mt-5">
                        <label for="puja_benefits" class="form-label">Puja Benefits</label>
                        <textarea name="puja_benefits" id="puja_benefits" class="form-control w-full" rows="4" placeholder="Enter puja benefits"><?php echo e(old('puja_benefits', @$groupPuja->puja_benefits)); ?></textarea>
                    </div>

                    <div class="mt-5">
                        <label for="extra_images" class="form-label">Extra Images (Max 3)</label>
                        <input type="file" name="extra_images[]" id="extra_images" class="form-control w-full" accept="image/*" multiple>
                        <small class="text-slate-500">Optional. You can upload up to 3 additional gallery images.</small>
                    </div>

                    <?php if(isset($groupPuja) && !empty($groupPuja->extra_images)): ?>
                        <div class="mt-5">
                            <label class="form-label">Current Extra Images</label>
                            <div class="flex flex-wrap gap-4 mt-2">
                                <?php $__currentLoopData = $groupPuja->extra_images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $extraImg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php
                                        $extraUrl = \Illuminate\Support\Str::startsWith($extraImg, ['http://', 'https://']) ? $extraImg : asset($extraImg);
                                    ?>
                                    <div class="relative">
                                        <img src="<?php echo e($extraUrl); ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;" class="border border-slate-200">
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if(isset($groupPuja) && $groupPuja->puja_image): ?>
                        <div class="mt-5">
                            <label class="form-label">Current Image</label>
                            <div class="mt-2">
                                <?php
                                    $currentImage = $groupPuja->puja_image;
                                    $currentImageUrl = \Illuminate\Support\Str::startsWith($currentImage, ['http://', 'https://']) ? $currentImage : asset($currentImage);
                                ?>
                                <img src="<?php echo e($currentImageUrl); ?>" alt="Group Puja" style="max-width: 220px; border-radius: 12px;">
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="mt-5">
                        <button type="submit" class="btn btn-primary"><?php echo e(isset($groupPuja) ? 'Update' : 'Submit'); ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    <?php if($errors->any()): ?>
        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            toastr.error("<?php echo e($error); ?>");
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/pages/add-group-puja.blade.php ENDPATH**/ ?>