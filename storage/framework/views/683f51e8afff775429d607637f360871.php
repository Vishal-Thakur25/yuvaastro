<?php $__env->startSection('subhead'); ?>
    <title>All Transactions | Admin</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
<div class="loader"></div>
<h2 class="intro-y text-lg font-medium mt-10">All Transactions</h2>

<div class="grid grid-cols-12 gap-6 mt-5">
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
        <!-- Download Buttons -->
        <div class="flex flex-wrap items-center">
            <form action="<?php echo e(route('exportTransactionsCSV')); ?>" method="GET" class="mr-2 mb-2">
                <?php $__currentLoopData = request()->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($val); ?>">
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <button type="submit" class="btn btn-primary shadow-md">
                    <i data-lucide="file-text" class="w-4 h-4 mr-2"></i> Export CSV
                </button>
            </form>

            <form action="<?php echo e(route('exportTransactionsPDF')); ?>" method="GET" class="mr-2 mb-2">
                <?php $__currentLoopData = request()->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <input type="hidden" name="<?php echo e($key); ?>" value="<?php echo e($val); ?>">
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <button type="submit" class="btn btn-danger shadow-md text-white">
                    <i data-lucide="file" class="w-4 h-4 mr-2"></i> Export PDF
                </button>
            </form>
        </div>

        <!-- Search & Filters -->
        <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0 flex flex-wrap items-center gap-2">
            <form action="<?php echo e(route('all-transactions')); ?>" method="GET" class="flex flex-wrap items-center gap-2">
                <div class="w-56 relative text-slate-500">
                    <input value="<?php echo e(request('searchString')); ?>" type="text" class="form-control w-56 box pr-10"
                           placeholder="Search name or contact..." name="searchString">
                    <i class="w-4 h-4 absolute my-auto inset-y-0 mr-3 right-0" data-lucide="search"></i>
                </div>

                <select name="transactionType" class="form-control w-48 box">
                    <option value="">All Types</option>
                    <option value="User Deposit" <?php echo e(request('transactionType') == 'User Deposit' ? 'selected' : ''); ?>>User Deposit</option>
                    <option value="Puja Booking" <?php echo e(request('transactionType') == 'Puja Booking' ? 'selected' : ''); ?>>Puja Booking</option>
                    <option value="Group Puja Booking" <?php echo e(request('transactionType') == 'Group Puja Booking' ? 'selected' : ''); ?>>Group Puja Booking</option>
                    <option value="Product Purchase" <?php echo e(request('transactionType') == 'Product Purchase' ? 'selected' : ''); ?>>Product Purchase</option>
                    <option value="Astrologer Withdrawal" <?php echo e(request('transactionType') == 'Astrologer Withdrawal' ? 'selected' : ''); ?>>Astrologer Withdrawal</option>
                </select>

                <div class="flex items-center gap-2">
                    <input type="date" name="from_date" value="<?php echo e(request('from_date')); ?>" class="form-control w-40 box">
                    <span>to</span>
                    <input type="date" name="to_date" value="<?php echo e(request('to_date')); ?>" class="form-control w-40 box">
                </div>

                <button type="submit" class="btn btn-primary shadow-md">Filter</button>
                <a href="<?php echo e(route('all-transactions')); ?>" class="btn btn-secondary shadow-md">
                    <i data-lucide="rotate-ccw" class="w-4 h-4 mr-1"></i> Clear
                </a>
            </form>
        </div>
    </div>

    <!-- BEGIN: Data List -->
    <div class="intro-y col-span-12 overflow-auto lg:overflow-visible mt-5">
        <?php if($transactions->count() > 0): ?>
        <table class="table table-report mt-2">
            <thead>
                <tr>
                    <th class="whitespace-nowrap">#</th>
                    <th class="whitespace-nowrap">DATE</th>
                    <th class="whitespace-nowrap">TYPE</th>
                    <th class="whitespace-nowrap">PARTY NAME</th>
                    <th class="whitespace-nowrap">CONTACT</th>
                    <th class="whitespace-nowrap">AMOUNT</th>
                    <th class="whitespace-nowrap text-center">STATUS</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $transaction): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="intro-x">
                        <td class="w-10"><?php echo e($start + $index); ?></td>
                        <td>
                            <div class="font-medium whitespace-nowrap"><?php echo e(date('d-m-Y', strtotime($transaction->created_at))); ?></div>
                            <div class="text-slate-500 text-xs whitespace-nowrap mt-0.5"><?php echo e(date('h:i A', strtotime($transaction->created_at))); ?></div>
                        </td>
                        <td>
                            <span class="px-2 py-1 rounded-full text-xs font-medium 
                                <?php if($transaction->type == 'User Deposit'): ?> bg-success/20 text-success 
                                <?php elseif($transaction->type == 'Astrologer Withdrawal'): ?> bg-danger/20 text-danger
                                <?php elseif($transaction->type == 'Group Puja Booking'): ?> bg-warning/20 text-warning
                                <?php else: ?> bg-primary/20 text-primary <?php endif; ?>">
                                <?php echo e($transaction->type); ?>

                            </span>
                        </td>
                        <td>
                            <div class="font-medium whitespace-nowrap"><?php echo e($transaction->party_name); ?></div>
                        </td>
                        <td>
                            <div class="text-slate-500"><?php echo e($transaction->contact); ?></div>
                        </td>
                        <td>
                            <div class="font-medium">
                                <?php if($transaction->type == 'User Deposit'): ?> 
                                    <span class="text-success">+ <?php echo e($currencySymbol); ?><?php echo e(number_format($transaction->amount, 2)); ?></span>
                                <?php else: ?> 
                                    <span class="text-danger">- <?php echo e($currencySymbol); ?><?php echo e(number_format($transaction->amount, 2)); ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="font-bold <?php if($transaction->status == 'Released' || $transaction->status == 'Success'): ?> text-success <?php elseif($transaction->status == 'Pending'): ?> text-warning <?php else: ?> text-danger <?php endif; ?>">
                                <?php echo e(strtoupper($transaction->status)); ?>

                            </span>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="text-center p-10 bg-white rounded-lg shadow-sm">
            <img src="<?php echo e(asset('build/assets/images/nodata.png')); ?>" class="w-48 mx-auto" alt="No Data">
            <h3 class="text-lg font-medium mt-5">No transactions found</h3>
        </div>
        <?php endif; ?>
    </div>

    <!-- BEGIN: Pagination -->
    <?php if($totalPages > 1): ?>
    <div class="intro-y col-span-12 flex flex-wrap sm:flex-row sm:flex-nowrap items-center mt-5">
        <nav class="w-full sm:w-auto sm:mr-auto">
            <ul class="pagination">
                <li class="page-item <?php echo e($page == 1 ? 'disabled' : ''); ?>">
                    <a class="page-link" href="<?php echo e(route('all-transactions', array_merge(request()->all(), ['page' => $page - 1]))); ?>">
                        <i class="w-4 h-4" data-lucide="chevron-left"></i>
                    </a>
                </li>
                <?php for($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?php echo e($page == $i ? 'active' : ''); ?>">
                        <a class="page-link" href="<?php echo e(route('all-transactions', array_merge(request()->all(), ['page' => $i]))); ?>"><?php echo e($i); ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?php echo e($page == $totalPages ? 'disabled' : ''); ?>">
                    <a class="page-link" href="<?php echo e(route('all-transactions', array_merge(request()->all(), ['page' => $page + 1]))); ?>">
                        <i class="w-4 h-4" data-lucide="chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <div class="text-slate-500 ml-auto">Showing <?php echo e($start); ?> to <?php echo e($end); ?> of <?php echo e($totalRecords); ?> entries</div>
    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    $(window).on('load', function() {
        $('.loader').hide();
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/pages/all-transactions.blade.php ENDPATH**/ ?>