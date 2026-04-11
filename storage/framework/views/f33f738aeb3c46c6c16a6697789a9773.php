

<?php $__env->startSection('subhead'); ?>
<title>Group Puja list</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
<div class="loader"></div>

<h2 class="intro-y text-lg font-medium mt-10 d-inline">Group Puja list</h2>

<a class="btn btn-primary shadow-md mr-2 mt-10 d-inline addbtn" href="<?php echo e(route('add-group-puja')); ?>">Add Group Puja</a>

<div class="intro-y col-span-12 mt-4 mb-2">
    <div class="flex flex-wrap justify-end items-center gap-2">
        <div class="relative w-full sm:w-80">
            <input type="search" id="groupPujaSearchInput" class="form-control w-full box pr-10" placeholder="Search group puja by name, place">
            <i class="w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0" data-lucide="search"></i>
        </div>
        <button type="button" id="clearGroupPujaSearch" class="btn btn-outline-secondary">Clear</button>
    </div>
</div>

<?php if($totalRecords > 0): ?>
    <div class="intro-y col-span-12 overflow-auto lg:overflow-visible list-table">
        <table class="table table-report mt-2" aria-label="group-puja-list">
            <thead class="sticky-top">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Place</th>
                    <th>Start Time</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 0; ?>
                <?php $__currentLoopData = $groupPujalist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupPuja): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $image = $groupPuja->puja_image;
                        $imageUrl = $image ? (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://']) ? $image : asset($image)) : asset('build/assets/images/person.png');
                    ?>
                    <tr class="intro-x group-puja-row" data-search="<?php echo e(strtolower(trim(($groupPuja->puja_name ?? '') . ' ' . ($groupPuja->place ?? '') . ' ' . ($groupPuja->puja_benefits ?? '')))); ?>">
                        <td><?php echo e(($page - 1) * 15 + ++$no); ?></td>
                        <td>
                            <div class="image-fit zoom-in" style="height:2.8rem;width:2.8rem;">
                                <img class="rounded-full cursor-pointer" src="<?php echo e($imageUrl); ?>" alt="Group Puja image">
                            </div>
                        </td>
                        <td><?php echo e($groupPuja->puja_name); ?></td>
                        <td><?php echo e($groupPuja->place); ?></td>
                        <td><?php echo e($groupPuja->puja_start_time ? date('d-m-Y h:i a', strtotime($groupPuja->puja_start_time)) : '--'); ?></td>
                        <td class="text-center">
                            <div class="flex justify-center items-center">
                                <div class="form-check form-switch justify-center w-full sm:w-auto sm:ml-auto mt-3 sm:mt-0 mr-3">
                                    <input class="toggle-class show-code form-check-input mr-3 ml-3" type="checkbox" <?php echo e($groupPuja->puja_status ? 'checked' : ''); ?> onclick="editGroupPuja(<?php echo e($groupPuja->id); ?>, <?php echo e($groupPuja->puja_status ? 1 : 0); ?>)">
                                </div>
                            </div>
                        </td>
                        <td class="table-report__action w-56 text-center">
                            <div class="flex justify-center items-center">
                                <a class="flex items-center mr-3" href="<?php echo e(route('edit-group-puja', $groupPuja->id)); ?>">
                                    <i data-lucide="check-square" class="w-4 h-4 mr-1"></i>Edit
                                </a>
                                <a class="flex items-center mr-3" href="<?php echo e(route('view-group-puja', $groupPuja->id)); ?>">
                                    <i data-lucide="eye" class="w-4 h-4 mr-1"></i>View
                                </a>
                                <a type="button" href="javascript:;" class="flex items-center deletebtn text-danger" onclick="delbtn(<?php echo e($groupPuja->id); ?>)" data-tw-toggle="modal" data-tw-target="#deleteModal">
                                    <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i>Delete
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>

    <?php if($totalRecords > 0): ?>
        <div class="d-inline text-slate-500 pagecount">Showing <?php echo e($start); ?> to <?php echo e($end); ?> of <?php echo e($totalRecords); ?> entries</div>
    <?php endif; ?>

    <div class="d-inline addbtn intro-y col-span-12">
        <nav class="w-full sm:w-auto sm:mr-auto">
            <ul class="pagination">
                <li class="page-item <?php echo e($page == 1 ? 'disabled' : ''); ?>">
                    <a class="page-link" href="<?php echo e(route('group-puja-list', ['page' => $page - 1])); ?>"><i class="w-4 h-4" data-lucide="chevron-left"></i></a>
                </li>
                <?php for($i = 0; $i < $totalPages; $i++): ?>
                    <li class="page-item <?php echo e($page == $i + 1 ? 'active' : ''); ?>">
                        <a class="page-link" href="<?php echo e(route('group-puja-list', ['page' => $i + 1])); ?>"><?php echo e($i + 1); ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?php echo e($page == $totalPages ? 'disabled' : ''); ?>">
                    <a class="page-link" href="<?php echo e(route('group-puja-list', ['page' => $page + 1])); ?>"><i class="w-4 h-4" data-lucide="chevron-right"></i></a>
                </li>
            </ul>
        </nav>
    </div>
<?php else: ?>
    <div class="intro-y mt-5" style="height:100%">
        <div style="display:flex;align-items:center;height:100%;">
            <div style="margin:auto">
                <img src="<?php echo e(asset('build/assets/images/nodata.png')); ?>" style="height:290px" alt="noData">
                <h3 class="text-center">No Data Available</h3>
            </div>
        </div>
    </div>
<?php endif; ?>

<div id="deleteModal" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body p-0">
                <div class="p-5 text-center">
                    <i data-lucide="x-circle" class="w-16 h-16 text-danger mx-auto mt-3"></i>
                    <div class="text-3xl mt-5">Are you sure?</div>
                    <div class="text-slate-500 mt-2">Do you really want to delete this record? This process cannot be undone.</div>
                </div>
                <form action="<?php echo e(route('deleteGroupPuja')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <input type="hidden" id="del_id" name="del_id">
                    <div class="px-5 pb-8 text-center">
                        <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-24 mr-1">Cancel</button>
                        <button class="btn btn-danger w-24">Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div id="verified" class="modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body p-0">
                <div class="p-5 text-center">
                    <div class="text-3xl mt-5">Are You Sure?</div>
                    <div class="text-slate-500 mt-2" id="active">You want Active!</div>
                </div>
                <form action="<?php echo e(route('GroupPujaStatus')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" id="status_id" name="status_id">
                    <div class="px-5 pb-8 text-center">
                        <button class="btn btn-primary mr-3" id="btnActive">Yes, Active it!</button>
                        <a type="button" data-tw-dismiss="modal" class="btn btn-secondary btn-submit w-24" onclick="location.reload();">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    $(window).on('load', function () {
        $('.loader').hide();
    });

    function delbtn(id) {
        $('#del_id').val(id);
    }

    function editGroupPuja(id, isActive) {
        const active = isActive ? 'Inactive' : 'Active';
        document.getElementById('active').innerHTML = 'You want to ' + active;
        document.getElementById('btnActive').innerHTML = 'Yes, ' + active + ' it';
        $('#status_id').val(id);
    }

    (function () {
        const searchInput = document.getElementById('groupPujaSearchInput');
        const clearButton = document.getElementById('clearGroupPujaSearch');
        const rows = Array.from(document.querySelectorAll('.group-puja-row'));

        if (!searchInput || !clearButton || !rows.length) {
            return;
        }

        const filterRows = () => {
            const query = searchInput.value.trim().toLowerCase();
            rows.forEach((row) => {
                const searchableText = (row.dataset.search || '').toLowerCase();
                row.style.display = !query || searchableText.includes(query) ? '' : 'none';
            });
        };

        searchInput.addEventListener('input', filterRows);
        clearButton.addEventListener('click', () => {
            searchInput.value = '';
            filterRows();
            searchInput.focus();
        });
    })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/pages/group-puja-list.blade.php ENDPATH**/ ?>