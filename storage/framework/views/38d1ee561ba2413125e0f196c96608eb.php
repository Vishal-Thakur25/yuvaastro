

<?php $__env->startSection('content'); ?>
<style>
    :root {
        --theme-purple-dark: #2a1c40;
        --theme-purple: #523a7a;
        --border-color: #eaeaea;
    }

    .group-puja-sec {
        padding: 28px 0 52px;
        background:
            radial-gradient(circle at top right, rgba(82, 58, 122, 0.08), transparent 26%),
            linear-gradient(180deg, rgba(42, 28, 64, 0.04) 0%, #ffffff 30%);
    }

    .group-puja-head {
        background: rgba(82, 58, 122, 0.05);
        padding: 40px 0;
        border-bottom: 1px solid var(--border-color);
    }

    .group-puja-heading-main {
        font-size: 28px;
        font-weight: 800;
        color: var(--theme-purple-dark);
        margin: 0;
    }

    .group-puja-subtitle {
        margin: 10px 0 0;
        color: #6b6380;
    }

    .group-puja-cards-container {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        padding-bottom: 20px;
    }

    .group-puja-card {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        aspect-ratio: 1.08 / 1;
        background: #c9a06f;
        box-shadow: 0 10px 28px rgba(0,0,0,0.12);
        transition: transform 0.28s ease, box-shadow 0.28s ease;
    }

    .group-puja-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(0,0,0,0.2);
    }

    .group-puja-card-link {
        position: relative;
        display: block;
        width: 100%;
        height: 100%;
        color: inherit;
        text-decoration: none !important;
    }

    .group-puja-img-box {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .group-puja-img-box img {
        transition: transform 0.45s ease;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .group-puja-card:hover .group-puja-img-box img {
        transform: scale(1.06);
    }

    .group-puja-img-box::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0,0,0,0.02) 46%, rgba(0,0,0,0.9) 100%);
        z-index: 1;
    }

    .group-puja-card-body {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 2;
        padding: 16px 16px 14px;
    }

    .group-puja-title {
        margin: 0 0 6px;
        font-size: 1.18rem;
        font-weight: 800;
        color: #fff;
        line-height: 1.28;
        text-shadow: 0 2px 8px rgba(0,0,0,0.35);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .group-puja-meta {
        margin: 0;
        color: rgba(255,255,255,0.95);
        font-size: 0.95rem;
        text-shadow: 0 2px 8px rgba(0,0,0,0.35);
    }

    .group-puja-pill {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 3;
        min-width: 72px;
        padding: 6px 18px;
        border: 2px solid #ffeb3b;
        border-radius: 999px;
        color: #fff;
        font-size: 0.95rem;
        text-align: center;
        line-height: 1;
        background: rgba(35, 20, 12, 0.28);
        backdrop-filter: blur(3px);
    }

    @media (max-width: 1199px) {
        .group-puja-cards-container { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }

    @media (max-width: 991px) {
        .group-puja-cards-container { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    @media (max-width: 575px) {
        .group-puja-cards-container { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .group-puja-card { aspect-ratio: 1.15 / 1; }
    }
</style>

<main role="main">
    <div class="group-puja-head d-none d-md-block">
        <div class="container">
            <div class="row">
                <div class="col-md-12 d-flex align-items-center">
                    <span class="breadcrumbs">
                        <a href="<?php echo e(route('front.home')); ?>"><i class="fa fa-home"></i> Home</a>
                        <i class="fa fa-chevron-right text-white opacity-50 mx-2" style="font-size: 10px;"></i>
                        <a href="<?php echo e(route('front.groupPujaCategory')); ?>" class="text-white text-decoration-none">Group Puja</a>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="group-puja-sec">
        <div class="container">
            <div class="mb-4">
                <h2 class="text-center text-md-left category-heading-main">Group Puja</h2>
                <p class="text-center text-md-left group-puja-subtitle">
                    Browse active group puja sessions and choose the one that matches your intention.
                </p>
            </div>

            <?php if($groupPujalists->isEmpty()): ?>
                <div class="text-center py-5">
                    <img src="<?php echo e(asset('frontend/homeimage/360.png')); ?>" alt="No Group Puja Found" class="img-fluid mb-4" style="max-width: 250px;" />
                    <h3 style="color: var(--theme-purple-dark); font-weight: 700;">No Group Puja Found!</h3>
                    <p class="text-muted">Stay tuned for upcoming group pujas in this category.</p>
                </div>
            <?php else: ?>
                <div class="group-puja-cards-container">
                    <?php $__currentLoopData = $groupPujalists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupPuja): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $startTime = $groupPuja->puja_start_time ? \Carbon\Carbon::parse($groupPuja->puja_start_time) : null;
                            $image = $groupPuja->puja_image;
                            $imageUrl = $image ? (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://']) ? $image : asset($image)) : asset('build/assets/images/person.png');
                            $startDateDisplay = $startTime ? $startTime->format('j M, D') : 'Date not available';
                            $startTimeDisplay = $startTime ? $startTime->format('H:i') : '';
                        ?>

                        <div class="group-puja-card">
                            <div class="group-puja-img-box">
                                <a href="<?php echo e(route('front.groupPujaDetails', $groupPuja->slug)); ?>">
                                    <img src="<?php echo e($imageUrl); ?>"
                                        onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                                        alt="<?php echo e($groupPuja->puja_name); ?>">
                                </a>
                            </div>

                            <span class="group-puja-pill">Book</span>

                            <div class="group-puja-card-body">
                                <a href="<?php echo e(route('front.groupPujaDetails', $groupPuja->slug)); ?>" class="text-white text-decoration-none">
                                    <h3 class="group-puja-title"><?php echo e(\Illuminate\Support\Str::limit($groupPuja->puja_name, 55, '...')); ?></h3>
                                </a>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <p class="group-puja-meta mb-0">
                                        <?php echo e($startTime ? $startDateDisplay : 'Date not available'); ?>

                                    </p>
                                    <a href="<?php echo e(route('front.groupPujaChadhava', $groupPuja->slug)); ?>" class="btn btn-sm py-1 px-3" style="background: #ffc107; color: #000; border-radius: 8px; font-size: 10px; font-weight: 800; text-transform: uppercase; border: none; z-index: 10;">
                                        Offerings
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <div class="mt-4 text-center pb-5">
                <?php echo e($groupPujalists->links('pagination::bootstrap-4')); ?>

            </div>
        </div>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/group-puja-list.blade.php ENDPATH**/ ?>