

<?php $__env->startSection('content'); ?>
<style>
    :root {
        --puja-bg: #fff5f1;
        --puja-card-shadow: 0 18px 45px rgba(61, 24, 8, 0.16);
        --puja-ribbon: #df4d4d;
        --puja-text: #ffffff;
        --puja-subtext: rgba(255, 255, 255, 0.88);
    }

    .puja-categories-page {
        padding: 18px 0 48px;
    }

    .puja-categories-sec {
        padding: 26px 0 20px;
    }

    .category-heading-main {
        margin: 0;
        font-size: 32px;
        font-weight: 800;
        color: #5c2310;
        letter-spacing: -0.03em;
    }

    .category-subtitle {
        margin: 10px 0 0;
        color: #8b5f52;
        font-size: 0.98rem;
        max-width: 700px;
    }

    .puja-list-container {
        display: grid;
        grid-template-columns: repeat(6, minmax(0, 1fr));
        gap: 22px;
        padding: 10px 0 8px;
    }

    .puja-category-card {
        position: relative;
        aspect-ratio: 1 / 1;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: var(--puja-card-shadow);
        background: #d7c2b8;
        transition: transform 0.28s ease, box-shadow 0.28s ease;
    }

    .puja-category-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 24px 52px rgba(61, 24, 8, 0.22);
    }

    .puja-category-link {
        position: relative;
        display: block;
        width: 100%;
        height: 100%;
        text-decoration: none !important;
        color: inherit;
    }

    .img-box-wrapper {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
        background: linear-gradient(135deg, #ead7cb, #c9967f);
    }

    .img-box-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
        transition: transform 0.45s ease;
    }

    .puja-category-card:hover .img-box-wrapper img {
        transform: scale(1.06);
    }

    .img-box-wrapper::before {
        content: "";
        position: absolute;
        inset: 0;
        background:
            radial-gradient(circle at left top, rgba(255, 243, 238, 0.85), transparent 38%),
            linear-gradient(180deg, rgba(42, 14, 7, 0) 30%, rgba(24, 8, 4, 0.18) 56%, rgba(10, 3, 1, 0.94) 100%);
        z-index: 1;
    }

    .category-ribbon {
        position: absolute;
        top: 0;
        left: 0;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        padding: 7px 12px 8px;
        background: var(--puja-ribbon);
        color: #fff;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-radius: 0 0 12px 0;
        box-shadow: 0 10px 20px rgba(192, 54, 54, 0.28);
    }

    .category-card-body {
        position: absolute;
        right: 0;
        bottom: 0;
        left: 0;
        z-index: 2;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        gap: 6px;
        padding: 18px 16px 14px;
    }

    .category-title {
        margin: 0;
        color: var(--puja-text);
        font-size: 1.28rem;
        font-weight: 800;
        line-height: 1.25;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .category-description {
        margin: 0;
        color: var(--puja-subtext);
        font-size: 0.94rem;
        line-height: 1.45;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.28);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    @media (max-width: 1199.98px) {
        .puja-list-container {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
          .category-title{
            font-size: 1rem;
        }
        .category-description{
            font-size: 0.5rem;
        }
    }

    @media (max-width: 991.98px) {
        .puja-list-container {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .category-heading-main {
            font-size: 28px;
        }
          .category-title{
            font-size:0.8rem;
        }
        .category-description{
            font-size:0.5rem;
        }
    }

    @media (max-width: 575.98px) {
        .puja-categories-sec {
            padding: 32px 0 16px;
        }

        .puja-list-container {
            
            grid-template-columns: repeat(2, minmax(0, 1fr));
        
            gap: 18px;
        }
        .category-title{
            font-size:0.7rem;
        }
        .category-description{
            font-size:0.6rem;
        }

        .category-heading-main {
            font-size: 26px;
        }

        .category-card-body {
            padding: 16px;
        }

        .puja-category-card,
        .puja-category-link {
            aspect-ratio: 1 / 1;
        }
    }
</style>

<?php if($pujaCategories->isEmpty() && empty($hasGroupPuja)): ?>
<div class="container mt-5 mb-5 justify-content-center">
    <div class="text-center">
        <img src="<?php echo e(asset('frontend/homeimage/group-puja.jpeg')); ?>" alt="No Puja Found" class="img-fluid" style="max-width: 250px;" />
        <h3 class="mt-4" style="color: var(--theme-purple-dark); font-weight: 700;">No Puja Category Found !</h3>
    </div>
</div>
<?php else: ?>
<div class="puja-categories-page">
    <div class="puja-categories-sec">
        <div class="container">
            <div class="text-center mb-3">
                <a href="<?php echo e(route('front.groupPujaCategory')); ?>" class="btn btn-outline-secondary" style="border-radius: 999px; padding: 10px 18px; font-weight: 700;">
                    Browse Group Puja
                </a>
            </div>
            <h2 class="text-center text-md-left text-capitalize category-heading-main">Browse Puja Categories</h2>
            <p class="category-subtitle text-center text-md-left">Choose a spiritual path that matches your intention and explore puja options with a cleaner, image-first browsing experience.</p>
        </div>
    </div>

    <div class="container">
        <div class="puja-list-container">
            <?php if(!empty($hasGroupPuja)): ?>
            <div class="puja-category-card">
                <a href="<?php echo e(route('front.groupPujaCategory')); ?>" class="puja-category-link">
                    <span class="category-ribbon" style="background:#6b4ca0;">Group Puja</span>
                    <div class="img-box-wrapper">
                        <img src="<?php echo e(asset('frontend/homeimage/group-puja.jpeg')); ?>"
                            onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                            alt="Group Puja">
                    </div>

                    <div class="category-card-body">
                        <h3 class="category-title">Group Puja</h3>
                    </div>
                </a>
            </div>
            <?php endif; ?>

            <?php $__currentLoopData = $pujaCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="puja-category-card">
                <?php
                    $image = $category->image;
                    $displayImage = !empty($image) ? $image : 'build/assets/images/person.png';
                    $displayImageUrl = Str::startsWith($displayImage, ['http://', 'https://']) ? $displayImage : '/' . ltrim($displayImage, '/');
                    $categoryRibbon = $category->card_badge_text ?: 'Puja Category';
                    $categorySummary = $category->card_description ?: 'Explore puja options, remedies, and rituals in this category.';
                ?>

                <a href="<?php echo e(route('front.pujaList', $category->id)); ?>" class="puja-category-link">
                    <span class="category-ribbon"><?php echo e($categoryRibbon); ?></span>
                    <div class="img-box-wrapper">
                        <img src="<?php echo e($displayImageUrl); ?>"
                            onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                            alt="<?php echo e($category->name); ?>">
                    </div>

                    <div class="category-card-body">
                        <h3 class="category-title"><?php echo e($category->name); ?></h3>
                        <!--<p class="category-description"><?php echo e(\Illuminate\Support\Str::limit($categorySummary, 62)); ?></p>-->
                    </div>
                </a>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="mt-4 text-center pb-5">
    <?php echo e($pujaCategories->links()); ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/puja-category-list.blade.php ENDPATH**/ ?>