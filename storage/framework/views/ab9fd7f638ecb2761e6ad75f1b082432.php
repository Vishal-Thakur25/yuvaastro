<style>
    :root {
        --theme-purple: #6f42c1;
       --theme-purple-dark:#2a1c40;
        --theme-purple-light: #f3f0ff;
        --text-dark: #2c3e50;
        --text-muted: #6c757d;
        --border-color: #eaeaea;
    }
    .ib-km-breadcrumb { background: var(--theme-purple-dark); padding: 12px 0; }
    .ib-km-breadcrumb .breadcrumbs, .ib-km-breadcrumb a { color: rgba(255,255,255,0.85); text-decoration: none; font-size: 13px; }
    .ib-km-breadcrumb a:hover { color: #fff; }
    .ib-page-container { padding: 40px 0; }
    .ib-heading-box { margin-bottom: 25px; }
    .ib-heading-box h1 { font-weight: 800; color: var(--text-dark); font-size: 28px; margin-bottom: 5px; }
    .ib-heading-box p { color: var(--text-muted); font-size: 15px; margin: 0; }
    .ib-table-wrapper { background: #fff; border-radius: 16px; padding: 25px; box-shadow: 0 4px 25px rgba(0,0,0,0.04); border: 1px solid var(--border-color); }
    .ib-table-title-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px dashed var(--border-color); padding-bottom: 15px; }
    .ib-table-title { font-size: 20px; font-weight: 800; color: var(--theme-purple-dark); margin: 0; }
    .ib-puja-table { width: 100%; border-collapse: separate; border-spacing: 0 8px; }
    .ib-puja-table th { background: var(--theme-purple-light); color: var(--theme-purple-dark); font-weight: 700; font-size: 12px; padding: 12px 15px; text-transform: uppercase; letter-spacing: 0.5px; border: none; }
    .ib-puja-table th:first-child { border-radius: 10px 0 0 10px; }
    .ib-puja-table th:last-child { border-radius: 0 10px 10px 0; }
    .ib-puja-table td { padding: 14px 15px; background: #fff; border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color); vertical-align: middle; transition: all 0.3s; font-size: 14px; }
    .ib-puja-table td:first-child { border-left: 1px solid var(--border-color); border-radius: 10px 0 0 10px; }
    .ib-puja-table td:last-child { border-right: 1px solid var(--border-color); border-radius: 0 10px 10px 0; }
    .ib-puja-table tr:hover td { background: var(--theme-purple-light); border-color: transparent; }
    .ib-puja-img { width: 45px; height: 45px; border-radius: 10px; object-fit: cover; border: 2px solid var(--theme-purple-light); }
    .ib-add-btn { background: var(--theme-purple); color: #fff; border: none; border-radius: 50px; padding: 8px 20px; font-size: 13px; font-weight: 600; text-decoration: none; transition: all 0.25s; }
    .ib-add-btn:hover { background: var(--theme-purple-dark); color: #fff; text-decoration: none; }
    .ib-badge-pending { background: rgba(255,193,7,0.15); color: #856404; border-radius: 50px; padding: 3px 10px; font-size: 11px; font-weight: 700; }
    .ib-badge-approved { background: rgba(40,167,69,0.12); color: #28a745; border-radius: 50px; padding: 3px 10px; font-size: 11px; font-weight: 700; }
    .ib-badge-rejected { background: rgba(220,53,69,0.12); color: #dc3545; border-radius: 50px; padding: 3px 10px; font-size: 11px; font-weight: 700; }
    .ib-empty-state { text-align: center; padding: 40px 0; color: var(--text-muted); }
</style>
<?php $__env->startSection('content'); ?>
    <div class="ib-km-breadcrumb d-none d-md-block">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">
                    <span class="breadcrumbs">
                        <a href="<?php echo e(route('front.astrologerindex')); ?>"><i class="fa fa-home"></i> Home</a>
                        <i class="fa fa-chevron-right mx-2" style="font-size:10px;opacity:.6"></i>
                        <a href="<?php echo e(route('front.astrologers.puja-list')); ?>">My Puja List</a>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="ib-page-container">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="ib-heading-box">
                        <h1>My Pujas</h1>
                        <p>Manage and track all your created pujas here.</p>
                    </div>
                    <div class="ib-table-wrapper">
                        <div class="ib-table-title-row">
                            <h3 class="ib-table-title"><i class="fa-solid fa-om"></i> Puja List</h3>
                            <a href="<?php echo e(route('front.astrologers.create-puja')); ?>" class="ib-add-btn">
                                <i class="fa-solid fa-plus"></i> Add Puja
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="ib-puja-table">
                                <thead>
                                    <tr>
                                        <th>Puja Title</th>
                                        <th>Image</th>
                                        <th>Price</th>
                                        <th>Place</th>
                                        <th>Start Date</th>
                                        <th>Duration</th>
                                        <th>Status</th>
                                        <th class="text-center">Action</th> 
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $hasData = false; ?>
                                    <?php $__currentLoopData = $pujas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $puja): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(!empty($puja)): ?>
                                            <?php $hasData = true; ?>
                                            <tr>
                                                <td><strong><?php echo e($puja->puja_title); ?></strong></td>
                                                <td>
                                                    <?php $firstImage = $puja->puja_images[0] ?? null; ?>
                                                    <img src="<?php echo e(full_asset_path($firstImage)); ?>" alt="" class="ib-puja-img">
                                                </td>
                                                <td><?php echo e($currency->value); ?><?php echo e($puja->puja_price); ?></td>
                                                <td><?php echo e($puja->puja_place); ?></td>
                                                <td><?php echo e(date('d-m-Y h:i a', strtotime($puja->puja_start_datetime))); ?></td>
                                                <td><?php echo e($puja->puja_duration); ?> mins</td>
                                                <td>
                                                    <?php if($puja->isAdminApproved == 'Pending'): ?>
                                                        <span class="ib-badge-pending">Pending</span>
                                                    <?php elseif($puja->isAdminApproved == 'Approved'): ?>
                                                        <span class="ib-badge-approved">Approved</span>
                                                    <?php else: ?>
                                                        <span class="ib-badge-rejected"><?php echo e($puja->isAdminApproved); ?></span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <?php if(\Carbon\Carbon::now()->lt(\Carbon\Carbon::parse($puja->puja_start_datetime)) && $puja->isAdminApproved=='Pending'): ?>
                                                    <a href="<?php echo e(route("front.astrologers.edit-puja",['id' => $puja->id])); ?>" class="btn btn-sm btn-primary mx-1" title="Edit" style="border-radius:50px;">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <?php endif; ?>
                                                    <form action="<?php echo e(route('front.astrologers.delete-puja',['id' => $puja->id])); ?>" method="POST" style="display: inline;">
                                                        <?php echo csrf_field(); ?>
                                                        <?php echo method_field('DELETE'); ?>
                                                        <button type="submit" class="btn btn-sm btn-danger mx-1" title="Delete" style="border-radius:50px;"
                                                                onclick="return confirm('Are you sure you want to delete this puja?')">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(!$hasData): ?>
                                    <tr><td colspan="8" class="ib-empty-state">No pujas found. Click "Add Puja" to create one.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.astrologers.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/astrologers/pages/my-puja-list.blade.php ENDPATH**/ ?>