<?php $__env->startSection('subhead'); ?>
    <title>Donation Options</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
    <div class="intro-y flex flex-col sm:flex-row items-center mt-8">
        <h2 class="text-lg font-medium mr-auto">Donation Options</h2>
        <div class="w-full sm:w-auto flex mt-4 sm:mt-0">
            <button class="btn btn-primary shadow-md mr-2" data-tw-toggle="modal" data-tw-target="#add-modal">Add Option</button>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible">
            <table class="table table-report mt-2">
                <thead>
                    <tr>
                        <th class="whitespace-nowrap">IMAGE</th>
                        <th class="whitespace-nowrap">TITLE</th>
                        <th class="whitespace-nowrap">DESCRIPTION</th>
                        <th class="whitespace-nowrap text-center">AMOUNT</th>
                        <th class="whitespace-nowrap text-center">DISPLAY ORDER</th>
                        <th class="text-center whitespace-nowrap">STATUS</th>
                        <th class="text-center whitespace-nowrap">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $donationOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="intro-y">
                            <td class="w-40">
                                <div class="flex">
                                    <div class="w-10 h-10 image-fit zoom-in">
                                        <img alt="Option Image" class="tooltip rounded-full"
                                            src="<?php echo e($option->image ? full_asset_path($option->image) : asset('build/assets/images/product.png')); ?>"
                                            onerror="this.onerror=null;this.src='/build/assets/images/product.png';">
                                    </div>
                                </div>
                            </td>
                            <td>
                                <a href="javascript:;" class="font-medium whitespace-nowrap"><?php echo e($option->title); ?></a>
                            </td>
                            <td class="text-slate-500 text-xs">
                                <?php echo e(Str::limit($option->description, 50)); ?>

                            </td>
                            <td class="text-center"><?php echo e($option->amount ?: 'Custom'); ?></td>
                            <td class="text-center"><?php echo e($option->display_order); ?></td>
                            <td class="w-40">
                                <div class="form-check form-switch justify-center">
                                    <input class="form-check-input" type="checkbox"
                                        <?php echo e($option->status ? 'checked' : ''); ?>

                                        onclick="changeStatus(<?php echo e($option->id); ?>, <?php echo e($option->status); ?>)">
                                </div>
                            </td>
                            <td class="table-report__action w-56">
                                <div class="flex justify-center items-center">
                                    <a class="flex items-center mr-3" href="javascript:;"
                                        onclick="editOption(<?php echo e($option); ?>)" data-tw-toggle="modal"
                                        data-tw-target="#edit-modal">
                                        <i data-lucide="check-square" class="w-4 h-4 mr-1"></i> Edit
                                    </a>
                                    <a class="flex items-center mr-3 text-primary" href="<?php echo e(route('donation-options.duplicate', $option->id)); ?>">
                                        <i data-lucide="copy" class="w-4 h-4 mr-1"></i> Duplicate
                                    </a>
                                    <a class="flex items-center text-danger" href="javascript:;"
                                        onclick="deleteOption(<?php echo e($option->id); ?>)" data-tw-toggle="modal"
                                        data-tw-target="#delete-modal">
                                        <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Modal -->
    <div id="add-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto">Add Donation Option</h2>
                </div>
                <form action="<?php echo e(route('donation-options.store')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body p-5">
                        <div class="grid grid-cols-12 gap-4 gap-y-3">
                            <div class="col-span-12">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. Save a Cow" required>
                            </div>
                            <div class="col-span-12">
                                <label for="amount" class="form-label">Amount (Leave blank for custom)</label>
                                <input type="number" name="amount" class="form-control" placeholder="e.g. 501">
                            </div>
                            <div class="col-span-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Describe this donation option..."></textarea>
                            </div>
                            <div class="col-span-12">
                                <label for="display_order" class="form-label">Display Order</label>
                                <input type="number" name="display_order" class="form-control" value="0">
                            </div>
                            <div class="col-span-12">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer text-right">
                        <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-20 mr-1">Cancel</button>
                        <button type="submit" class="btn btn-primary w-20">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div id="edit-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto">Edit Donation Option</h2>
                </div>
                <form action="<?php echo e(route('donation-options.update')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PUT'); ?>
                    <input type="hidden" name="id" id="edit_id">
                    <div class="modal-body p-5">
                        <div class="grid grid-cols-12 gap-4 gap-y-3">
                            <div class="col-span-12">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" name="title" id="edit_title" class="form-control" required>
                            </div>
                            <div class="col-span-12">
                                <label for="amount" class="form-label">Amount (Leave blank for custom)</label>
                                <input type="number" name="amount" id="edit_amount" class="form-control">
                            </div>
                            <div class="col-span-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-span-12">
                                <label for="display_order" class="form-label">Display Order</label>
                                <input type="number" name="display_order" id="edit_display_order" class="form-control">
                            </div>
                            <div class="col-span-12">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" name="image" class="form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer text-right">
                        <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-20 mr-1">Cancel</button>
                        <button type="submit" class="btn btn-primary w-20">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div id="delete-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <div class="p-5 text-center">
                        <i data-lucide="x-circle" class="w-16 h-16 text-danger mx-auto mt-3"></i>
                        <div class="text-3xl mt-5">Are you sure?</div>
                        <div class="text-slate-500 mt-2">Do you really want to delete this option? <br>This action cannot be undone.</div>
                    </div>
                    <div class="px-5 pb-8 text-center">
                        <form id="delete-form" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-24 mr-1">Cancel</button>
                            <button type="submit" class="btn btn-danger w-24">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script>
        function editOption(option) {
            $('#edit_id').val(option.id);
            $('#edit_title').val(option.title);
            $('#edit_amount').val(option.amount);
            $('#edit_description').val(option.description);
            $('#edit_display_order').val(option.display_order);
        }

        function deleteOption(id) {
            const url = "<?php echo e(route('donation-options.destroy', ':id')); ?>".replace(':id', id);
            $('#delete-form').attr('action', url);
        }

        function changeStatus(id, status) {
            const newStatus = status ? 0 : 1;
            $.ajax({
                url: "<?php echo e(route('donation-options.status')); ?>",
                type: 'POST',
                data: {
                    _token: "<?php echo e(csrf_token()); ?>",
                    id: id,
                    status: newStatus
                },
                success: function(response) {
                    location.reload();
                }
            });
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/pages/donations/options.blade.php ENDPATH**/ ?>