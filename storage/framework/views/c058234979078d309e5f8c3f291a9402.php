<?php $__env->startSection('subhead'); ?>
    <title>Group Puja Order List</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
    <div class="loader"></div>
    <h2 class="intro-y text-lg font-medium mt-10 d-inline">Group Puja Order List</h2>
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-auto">
                <form action="<?php echo e(route('group-puja-order-list')); ?>" method="GET" id="filterForm">
                    <label for="from_date" class="font-bold">From :</label>
                    <input type="date" name="from_date" value="<?php echo e($from_date ?? ''); ?>" class="form-control w-56 box mr-2">

                    <label for="to_date" class="font-bold">To :</label>
                    <input type="date" name="to_date" value="<?php echo e($to_date ?? ''); ?>" class="form-control w-56 box mr-2">

                    <button class="btn btn-primary shadow-md mr-2">Filter</button>
                    <button type="button" id="clearButton" class="btn btn-secondary">
                        <i data-lucide="x" class="w-4 h-4 mr-1"></i> Clear
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php if($totalRecords > 0): ?>
        <!-- BEGIN: Data List -->
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible list-table">
            <table class="table table-report mt-2" aria-label="group-puja-order-list">
                <thead class="sticky-top">
                    <tr>
                        <th class="whitespace-nowrap">#</th>
                        <th class="whitespace-nowrap">User</th>
                        <th class="text-center whitespace-nowrap">Contact</th>
                        <th class="text-center whitespace-nowrap">Address</th>
                        <th class="text-center whitespace-nowrap">Puja</th>
                        <th class="text-center whitespace-nowrap">Chadhava</th>
                        <th class="text-center whitespace-nowrap">Price</th>
                        <th class="text-center whitespace-nowrap">Order Date</th>
                        <th class="text-center whitespace-nowrap">Puja Date</th>
                        <th class="text-center whitespace-nowrap">Join Link</th>
                        <th class="text-center whitespace-nowrap">Status</th>
                    </tr>
                </thead>
                <tbody id="todo-list">
                    <?php
                        $no = 0;
                    ?>
                    <?php $__currentLoopData = $pujaOrderlist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="intro-x">
                            <td><?php echo e(($page - 1) * 15 + ++$no); ?></td>
                            <td>
                                <div class="flex items-center">
                                    <div class="image-fit zoom-in" style="height:2.3rem;width:2.3rem;">
                                        <?php if(@$order->user->profileImage != null): ?>
                                            <img class="rounded-full cursor-pointer"
                                                src="<?php echo e(Str::startsWith(@$order->user->profileImage, ['http://','https://']) ? @$order->user->profileImage : '/' . @$order->user->profileImage); ?>"
                                                onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                                                alt="User image"
                                                onclick="openImage('<?php echo e(Str::startsWith(@$order->user->profileImage, ['http://','https://']) ? @$order->user->profileImage : '/' . @$order->user->profileImage); ?>')" />
                                        <?php else: ?>
                                            <img class="rounded-full" src="/build/assets/images/person.png"
                                                onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                                                alt="image" />
                                        <?php endif; ?>
                                    </div>
                                    <div class="ml-2">
                                        <?php echo e(@$order->user->name ?? 'N/A'); ?>

                                    </div>
                                </div>
                            </td>
                            <td class="text-center"><?php echo e($order->address_number); ?></td>
                            <td class="text-center">
                                <?php echo e($order->address_flatno); ?>, <?php echo e($order->address_locality); ?>, <?php echo e($order->address_city); ?>

                            </td>
                            <td class="text-center"><?php echo e($order->puja_name); ?></td>
                            <td class="text-center">
                                <?php if(!empty($order->selected_chadhava)): ?>
                                    <?php $__currentLoopData = $order->selected_chadhava; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chadhava): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="whitespace-nowrap"><?php echo e($chadhava['name']); ?> (<?php echo e($currency->value); ?><?php echo e($chadhava['price']); ?>)</div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    --
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?php echo e($currency->value); ?> <?php echo e(number_format($order->order_total_price, 2)); ?></td>
                            <td class="text-center">
                                <?php echo e($order->created_at ? date('d-m-Y h:i a', strtotime($order->created_at)) : '--'); ?>

                            </td>
                            <td class="text-center">
                                <?php echo e($order->puja_start_datetime ? date('d-m-Y h:i a', strtotime($order->puja_start_datetime)) : '--'); ?>

                            </td>
                            <td class="text-center">
                                <?php if(@$order->groupPuja->zoom_link): ?>
                                    <a href="<?php echo e($order->groupPuja->zoom_link); ?>" target="_blank" class="btn btn-sm btn-primary">Join</a>
                                <?php else: ?>
                                    <span class="text-slate-500 text-xs italic">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?php echo e($order->puja_order_status); ?></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <!-- BEGIN: Pagination -->
        <div class="d-inline text-slate-500 mt-5">Showing <?php echo e($start); ?> to <?php echo e($end); ?> of <?php echo e($totalRecords); ?> entries</div>
        <div class="d-inline intro-y col-span-12 mt-5">
            <nav class="w-full sm:w-auto sm:mr-auto">
                <ul class="pagination">
                    <li class="page-item <?php echo e($page == 1 ? 'disabled' : ''); ?>">
                        <a class="page-link" href="<?php echo e(route('group-puja-order-list', ['page' => $page - 1])); ?>">
                            <i class="w-4 h-4" data-lucide="chevron-left"></i>
                        </a>
                    </li>
                    <?php for($i = 0; $i < $totalPages; $i++): ?>
                        <li class="page-item <?php echo e($page == $i + 1 ? 'active' : ''); ?>">
                            <a class="page-link" href="<?php echo e(route('group-puja-order-list', ['page' => $i + 1])); ?>"><?php echo e($i + 1); ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo e($page == $totalPages ? 'disabled' : ''); ?>">
                        <a class="page-link" href="<?php echo e(route('group-puja-order-list', ['page' => $page + 1])); ?>">
                            <i class="w-4 h-4" data-lucide="chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php else: ?>
        <div class="intro-y mt-20" style="height:100%">
            <div style="display:flex;align-items:center;height:100%;">
                <div style="margin:auto">
                    <img src="<?php echo e(asset('build/assets/images/nodata.png')); ?>" style="height:290px" alt="noData">
                    <h3 class="text-center mt-5">No Group Puja Orders Available</h3>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Fullscreen Image Viewer -->
    <div class="image-overlay" id="imageOverlay">
        <img src="" id="popupImage" alt="Full Screen Image">
        <span class="closebtn" id="closeBtn">&times;</span>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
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
            if (e.target === overlay) {
                overlay.classList.remove('active');
            }
        });

        $(window).on('load', function() {
            $('.loader').hide();
        });

        document.getElementById('clearButton').addEventListener('click', function () {
            window.location.href = "<?php echo e(route('group-puja-order-list')); ?>";
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/pages/group-puja-order.blade.php ENDPATH**/ ?>