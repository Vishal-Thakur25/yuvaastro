<?php $__env->startSection('content'); ?>
<style>
    :root {
        --offering-purple: #6a1b9a;
        --offering-purple-light: #f3e5f5;
        --offering-gold: #ffc107;
        --offering-text-dark: #2c2638;
        --offering-text-muted: #6b7280;
        --offering-border: rgba(106, 27, 154, 0.1);
    }

    .all-offerings-wrapper {
        background-color: #fcfaff;
        padding: 40px 0 80px;
        min-height: 100vh;
    }

    .offering-header {
        margin-bottom: 40px;
        text-align: center;
    }

    .offering-heading {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--offering-text-dark);
        margin-bottom: 10px;
    }

    .offering-subtext {
        color: var(--offering-text-muted);
        font-size: 1.1rem;
        max-width: 600px;
        margin: 0 auto;
    }

    .puja-group-section {
        margin-bottom: 60px;
    }

    .puja-header-banner {
        display: flex;
        align-items: center;
        gap: 20px;
        background: #fff;
        padding: 20px;
        border-radius: 20px;
        margin-bottom: 25px;
        border-left: 6px solid var(--offering-purple);
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }

    .puja-mini-img {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        object-fit: cover;
    }

    .puja-header-info h2 {
        font-size: 1.4rem;
        font-weight: 700;
        margin: 0;
        color: var(--offering-text-dark);
    }

    .puja-header-info span {
        font-size: 0.9rem;
        color: var(--offering-purple);
        font-weight: 600;
    }

    .offerings-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
    }

    .offering-card {
        background: #fff;
        border-radius: 24px;
        padding: 24px;
        border: 1px solid var(--offering-border);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
    }

    .offering-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(106, 27, 154, 0.08);
        border-color: var(--offering-purple);
    }

    .offering-img {
        width: 100%;
        height: 180px;
        border-radius: 18px;
        object-fit: cover;
        margin-bottom: 20px;
    }

    .offering-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--offering-text-dark);
        margin-bottom: 8px;
    }

    .offering-desc {
        color: var(--offering-text-muted);
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 20px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .offering-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 15px;
        border-top: 1px dashed var(--offering-border);
    }

    .offering-price {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--offering-purple);
    }

    .btn-offering-select {
        background: var(--offering-purple);
        color: #fff !important;
        padding: 8px 20px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.95rem;
        border: none;
        transition: all 0.2s;
    }

    .btn-offering-select:hover {
        background: #4a148c;
        transform: scale(1.05);
    }

    .offering-badges {
        position: absolute;
        top: 35px;
        right: 35px;
        display: flex;
        gap: 8px;
    }

    .badge-premium {
        background: rgba(255, 193, 7, 0.9);
        color: #000;
        padding: 4px 10px;
        border-radius: 100px;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        backdrop-filter: blur(4px);
    }

    @media (max-width: 768px) {
        .offering-heading { font-size: 2rem; }
        .puja-header-banner { flex-direction: column; text-align: center; }
        .offerings-grid { grid-template-columns: 1fr; }
    }
</style>

<main class="all-offerings-wrapper">
    <div class="container">
        <div class="offering-header">
            <h1 class="offering-heading">Divine Offerings (Chadhava)</h1>
            <p class="offering-subtext">Enhance your spiritual journey by booking special offerings independently for your preferred Group Pujas.</p>
        </div>

        <?php $__empty_1 = true; $__currentLoopData = $groupPujas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="puja-group-section" id="puja-<?php echo e($gp->id); ?>">
                <div class="puja-header-banner">
                    <img src="<?php echo e($gp->puja_image ? (Str::startsWith($gp->puja_image, 'http') ? $gp->puja_image : asset($gp->puja_image)) : asset('build/assets/images/person.png')); ?>" alt="<?php echo e($gp->puja_name); ?>" class="puja-mini-img">
                    <div class="puja-header-info">
                        <h2><?php echo e($gp->puja_name); ?></h2>
                        <span>Available Offerings for this Puja</span>
                    </div>
                    <div class="ml-auto d-none d-md-block">
                        <a href="<?php echo e(route('front.groupPujaDetails', $gp->slug)); ?>" class="btn btn-outline-primary btn-sm rounded-pill">View Puja Details</a>
                    </div>
                </div>

                <div class="offerings-grid">
                    <?php $__currentLoopData = $gp->chadhavas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="offering-card">
                            <?php if($ch->chadhava_image): ?>
                                <img src="<?php echo e(Str::startsWith($ch->chadhava_image, 'http') ? $ch->chadhava_image : asset($ch->chadhava_image)); ?>" alt="<?php echo e($ch->chadhava_name); ?>" class="offering-img">
                            <?php else: ?>
                                <div class="offering-img" style="background: var(--offering-purple-light); display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-om fa-3x" style="color: var(--offering-purple);"></i>
                                </div>
                            <?php endif; ?>

                            <div class="offering-badges">
                                <span class="badge-premium">Recommended</span>
                            </div>

                            <div>
                                <h3 class="offering-name"><?php echo e($ch->chadhava_name); ?></h3>
                                <p class="offering-desc"><?php echo e($ch->chadhava_description ?? 'Participate in this divine offering to receive special blessings.'); ?></p>
                            </div>

                            <div class="offering-footer">
                                <div class="offering-price">
                                    <?php echo e($currency); ?><?php echo e(number_format($ch->chadhava_price, 2)); ?>

                                </div>
                                <a href="<?php echo e(route('front.groupPujaChadhava', $gp->slug)); ?>" class="btn-offering-select">
                                    Book Now
                                </a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-4x mb-3" style="color: var(--offering-purple); opacity: 0.3;"></i>
                <h3>No active offerings at the moment.</h3>
                <p>Please check back later for upcoming rituals.</p>
                <a href="<?php echo e(route('front.groupPujaCategory')); ?>" class="btn btn-primary mt-3 rounded-pill">Explore Group Pujas</a>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/all-offerings.blade.php ENDPATH**/ ?>