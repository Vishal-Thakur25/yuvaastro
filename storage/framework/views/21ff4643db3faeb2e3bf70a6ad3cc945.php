

<?php $__env->startSection('subhead'); ?>
    <title>Puja Category</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
    <div class="loader"></div>
    <h2 class="intro-y text-lg font-medium mt-10 d-inline">Puja Categories</h2>
    <a href="javascript:;" data-tw-toggle="modal" data-tw-target="#add-gift"
        class="btn btn-primary shadow-md mr-2 mt-10 d-inline addbtn"
        onclick="document.getElementById('add-data').reset();document.getElementById('thumb').style.display = 'none'">Add
        Puja Category</a>

    <!-- BEGIN: Grid Data List -->
    <?php if(count($categories) > 0): ?>
        <div class="grid grid-cols-12 gap-6 mt-5 grid-table">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $astroCat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="intro-y col-span-12 md:col-span-6 lg:col-span-4 xl:col-span-3">
                    <div class="box">
                        <div class="p-5">
                            <div
                                class="h-40 2xl:h-56 image-fit rounded-md overflow-hidden before:block before:absolute before:w-full before:h-full before:top-0 before:left-0 before:z-10 before:bg-gradient-to-t before:from-black before:to-black/10">
                                <img alt="Category image" class="rounded-md" src="<?php echo e((Str::startsWith($astroCat->image, ['http://','https://']) || Str::startsWith($astroCat->image, '/')) ? $astroCat->image : '/' . $astroCat->image); ?>"
                                    onerror="this.src='/build/assets/images/person.png'">
                                <div class="absolute bottom-0 text-white px-5 pb-6 z-10">
                                    <a href="javascript:;" class="block font-medium text-base"><?php echo e($astroCat['name']); ?></a>
                                    <?php if(!empty($astroCat->card_badge_text)): ?>
                                        <div class="text-xs mt-1"><?php echo e($astroCat->card_badge_text); ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <div
                            class="flex justify-center lg:justify-center items-center p-5 border-t border-slate-200/60 dark:border-darkmode-400">

                            <a id="editbtn" href="javascript:;"
                                onclick='editbtn(
                                    <?php echo e($astroCat['id']); ?>,
                                    <?php echo json_encode($astroCat['name'], 15, 512) ?>,
                                    <?php echo json_encode($astroCat['image'], 15, 512) ?>,
                                    <?php echo json_encode($astroCat['card_badge_text'], 15, 512) ?>,
                                    <?php echo json_encode($astroCat['card_description'], 15, 512) ?>,
                                    <?php echo json_encode($astroCat['sequence'], 15, 512) ?>
                                )'
                                class="flex items-center mr-3" data-tw-target="#edit-modal" data-tw-toggle="modal">
                                <i data-lucide="check-square" class="editbtn w-4 h-4 mr-1"></i>Edit
                            </a>

                            <a href="javascript:;" class="flex items-center mr-3 text-danger"
                                data-tw-target="#delete-category-modal" data-tw-toggle="modal"
                                onclick="setDeleteCategoryId(<?php echo e($astroCat['id']); ?>)">
                                <i data-lucide="trash-2" class="w-4 h-4 mr-1"></i>Delete
                            </a>

                            <div class="form-check form-switch justify-center w-full sm:w-auto sm:ml-auto mt-3 sm:mt-0">
                                <input class="toggle-class show-code form-check-input mr-0 ml-3" type="checkbox"
                                    href="javascript:;" data-tw-toggle="modal" data-onstyle="success"
                                    data-offstyle="danger" data-toggle="toggle" data-on="Active" data-off="InActive"
                                    <?php echo e($astroCat['isActive'] ? 'checked' : ''); ?>

                                    onclick="editAstrologyCategory(<?php echo e($astroCat['id']); ?>,<?php echo e($astroCat['isActive']); ?>)"
                                    data-tw-target="#verified">
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
    <!-- END: Grid Data List -->

    <!-- Add Puja Category Modal -->
    <div id="add-gift" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto">Add Puja Category</h2>
                </div>
                <form id="add-data" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="p-5">
                        <div class="mt-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Name"
                                onkeypress="return Validate(event);" required>
                            <div class="text-danger print-name-error-msg mb-2" style="display:none">
                                <ul></ul>
                            </div>
                        </div>
                        <div class="mt-4">
                            <label for="image" class="form-label">Category Image</label>
                            <img id="thumb" width="150px" alt="astrologer-category" style="display:none">
                            <input type="file" class="mt-2" name="image" id="image" onchange="preview()"
                                accept="image/*" required>
                        </div>
                        <div class="mt-4">
                            <label for="card_badge_text" class="form-label">Card Ribbon Text</label>
                            <input type="text" name="card_badge_text" id="card_badge_text" class="form-control" placeholder="e.g. Starts at INR 1100">
                        </div>
                        <div class="mt-4">
                            <label for="card_description" class="form-label">Card Description</label>
                            <textarea name="card_description" id="card_description" class="form-control" rows="3" placeholder="Short text shown on the category card"></textarea>
                        </div>
                        <div class="mt-4">
                            <label for="sequence" class="form-label">Sequence</label>
                            <input type="number" name="sequence" id="sequence" class="form-control" placeholder="0" value="0">
                        </div>
                        <div class="mt-5">
                            <button class="btn btn-submit btn-primary shadow-md mr-2">Add Puja Category</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Puja Category Modal -->
    <div id="edit-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="font-medium text-base mr-auto">Edit Puja Category</h2>
                </div>
                <form method="POST" enctype="multipart/form-data" action="<?php echo e(route('editPujaCategory')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="p-5">
                        <input type="hidden" id="filed_id" name="filed_id">
                        <div class="mt-3">
                            <label for="editName" class="form-label">Name</label>
                            <input type="text" name="name" id="editName" class="form-control" placeholder="Name"
                                onkeypress="return Validate(event);" required>
                            <div class="text-danger print-edit-name-error-msg mb-2" style="display:none">
                                <ul></ul>
                            </div>
                        </div>
                        <div class="mt-4">
                            <img id="thumbs" width="150px" alt="astrologer-category" onerror="this.style.display='none';">
                            <input type="file" class="mt-2" name="image" onchange="previews()" accept="image/*">
                        </div>
                        <div class="mt-4">
                            <label for="editCardBadgeText" class="form-label">Card Ribbon Text</label>
                            <input type="text" name="card_badge_text" id="editCardBadgeText" class="form-control" placeholder="e.g. Starts at INR 1100">
                        </div>
                        <div class="mt-4">
                            <label for="editCardDescription" class="form-label">Card Description</label>
                            <textarea name="card_description" id="editCardDescription" class="form-control" rows="3" placeholder="Short text shown on the category card"></textarea>
                        </div>
                        <div class="mt-4">
                            <label for="editSequence" class="form-label">Sequence</label>
                            <input type="number" name="sequence" id="editSequence" class="form-control" placeholder="0">
                        </div>
                        <div class="mt-5">
                            <button class="btn edit-btn-submit btn-primary shadow-md mr-2">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="delete-category-modal" class="modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <div class="p-5 text-center">
                        <i data-lucide="x-circle" class="w-16 h-16 text-danger mx-auto mt-3"></i>
                        <div class="text-3xl mt-5">Are you sure?</div>
                        <div class="text-slate-500 mt-2">This will delete the puja category and its linked puja subcategories from the admin and website.</div>
                    </div>
                    <form action="<?php echo e(route('deletePujaCategory')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <input type="hidden" id="delete_category_id" name="del_id">
                        <div class="px-5 pb-8 text-center">
                            <button type="button" data-tw-dismiss="modal" class="btn btn-outline-secondary w-24 mr-1">Cancel</button>
                            <button class="btn btn-danger w-24">Delete</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Fullscreen Image Viewer -->
  <div class="image-overlay" id="imageOverlay">
                <img src="your-image.jpg" id="popupImage" alt="Full Screen Image">
                <span class="closebtn" id="closeBtn">&times;</span>
            </div>
            <script>
            const overlay = document.getElementById('imageOverlay');
            const closeBtn = document.getElementById('closeBtn');
            function openImage(src) {
                document.getElementById('popupImage').src = src;
                overlay.classList.add('active');
            }
            closeBtn.addEventListener('click', () => {
                overlay.classList.remove('active');
            });
            overlay.addEventListener('click', (e) => {
                if(e.target === overlay) {
                    overlay.classList.remove('active');
                }
            });
            </script>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    <?php if(Session::has('error')): ?>
        toastr.options = { "closeButton": true, "progressBar": true }
        toastr.warning("<?php echo e(session('error')); ?>");
    <?php endif; ?>

    function editbtn($id, $name, $image, $cardBadgeText, $cardDescription, $sequence) {
        $('#filed_id').val($id);
        $('#editName').val($name);
        $('#editCardBadgeText').val($cardBadgeText ?? '');
        $('#editCardDescription').val($cardDescription ?? '');
        $('#editSequence').val($sequence ?? 0);
        if (!$image) {
            document.getElementById("thumbs").style.display = 'none';
            document.getElementById("thumbs").src = '';
        } else if ($image.startsWith('http') || $image.startsWith('/')) {
            document.getElementById("thumbs").style.display = 'block';
            document.getElementById("thumbs").src = $image;
        } else {
            document.getElementById("thumbs").style.display = 'block';
            document.getElementById("thumbs").src = "/" + $image;
        }
    }

    function Validate(event) {
        var regex = new RegExp("^[0-9-!@#$%&<>*?]");
        var key = String.fromCharCode(event.charCode ? event.which : event.charCode);
        if (regex.test(key)) { event.preventDefault(); return false; }
    }

    function editAstrologyCategory($id, $isActive) {
        var active = $isActive ? 'Inactive' : 'Active';
        document.getElementById('active').innerHTML = "You want to " + active;
        document.getElementById('btnActive').innerHTML = "Yes, " + active + " it";
        $('#status_id').val($id);
    }

    function preview() { document.getElementById("thumb").style.display = "block"; thumb.src = URL.createObjectURL(event.target.files[0]); }
    function previews() { document.getElementById("thumbs").style.display = "block"; thumbs.src = URL.createObjectURL(event.target.files[0]); }
    function setDeleteCategoryId(id) { $('#delete_category_id').val(id); }

    function openImage(src) { document.getElementById("viewImage").src = src; document.getElementById("imageViewer").classList.remove("hidden"); document.body.style.overflow = "hidden"; }
    function closeImage() { document.getElementById("imageViewer").classList.add("hidden"); document.body.style.overflow = "auto"; }

    $(window).on('load', function() { $('.loader').hide(); });
</script>

<script type="module">
    jQuery.ajaxSetup({ headers:{ 'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content') } })
    jQuery("#add-data").submit(function(e) {
        e.preventDefault();
        jQuery.ajax({
            type: 'POST',
            url: "<?php echo e(route('addPujaCategory')); ?>",
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function(data) {
                if (jQuery.isEmptyObject(data.error)) {
                    toastr.options = { "closeButton": true, "progressBar": true }
                    location.reload();
                } else { printErrorMsg(data.error); }
            }
        });
    });

    function printErrorMsg(msg) {
        jQuery(".print-name-error-msg").find("ul").html('');
        jQuery.each(msg, function(key, value) {
            if(key == 'name') {
                jQuery(".print-name-error-msg").css('display','block');
                jQuery(".print-name-error-msg").find("ul").append('<li>'+value+'</li>');
            } else { toastr.warning(value) }
        });
    }

    function printEditErrorMsg(msg) {
        jQuery(".print-edit-name-error-msg").find("ul").html('');
        jQuery.each(msg, function(key, value) {
            if(key == 'name') {
                jQuery(".print-edit-name-error-msg").css('display','block');
                jQuery(".print-edit-name-error-msg").find("ul").append('<li>'+value+'</li>');
            }
        });
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/pages/puja-category.blade.php ENDPATH**/ ?>