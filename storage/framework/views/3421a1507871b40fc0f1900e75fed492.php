

<?php $__env->startSection('content'); ?>
<style>
    .puja-detail-page {
        background:
            radial-gradient(circle at top right, rgba(42, 28, 64, 0.18), transparent 24%),
            linear-gradient(180deg, rgba(42, 28, 64, 0.06) 0%, #ffffff 32%);
        padding: 34px 0 56px;
    }

    .puja-detail-page .hero-card,
    .puja-detail-page .tab-shell,
    .puja-detail-page .package-card,
    .puja-detail-page .faq-shell {
        background: #fff;
        border: 1px solid rgba(42, 28, 64, 0.1);
        border-radius: 24px;
        box-shadow: 0 18px 46px rgba(42, 28, 64, 0.08);
        padding:10px;
    }

    .puja-detail-page .hero-card {
        padding: 24px;
    }

    .puja-detail-page .hero-layout {
        display: grid;
        grid-template-columns: minmax(90px, 110px) minmax(0, 1.1fr) minmax(300px, 0.9fr);
        gap: 18px;
        align-items: start;
    }

    .puja-detail-page .gallery-rail {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .puja-detail-page .main-image {
        width: auto;
        height: auto;
        min-height: 440px;
        max-height: 440px;
        object-fit: cover;
        object-position: center;
        border-radius: 22px;
        display: block;
        background: #f4effc;
        border: 1px solid rgba(42, 28, 64, 0.08);
    }

    .puja-detail-page .thumb-list {
        display: contents;
    }

    .puja-detail-page .thumb-image {
        width: 100%;
        aspect-ratio: 1 / 1;
        object-fit: cover;
        border-radius: 14px;
        border: 2px solid transparent;
        cursor: pointer;
        transition: transform 0.2s ease, border-color 0.2s ease;
        background: #f4effc;
    }

    .puja-detail-page .thumb-image.active,
    .puja-detail-page .thumb-image:hover {
        border-color: var(--theme-purple-dark);
        transform: translateY(-2px);
    }

    .puja-detail-page .hero-title {
        margin: 0 0 14px;
        color: var(--theme-purple-dark);
        font-size: clamp(2rem, 3vw, 3rem);
        font-weight: 800;
        line-height: 1.08;
    }

    .puja-detail-page .countdown-badge,
    .puja-detail-page .live-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 999px;
        font-size: 0.9rem;
        font-weight: 700;
    }

    .puja-detail-page .countdown-badge {
        background: #ffe6a6;
        color: #674400;
    }

    .puja-detail-page .live-badge {
        background: #dff7ea;
        color: #067647;
    }

    .puja-detail-page .hero-benefits {
        margin: 0 0 20px;
        padding: 0;
        list-style: none;
    }

    .puja-detail-page .hero-benefits li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 8px;
        color: #5d5570;
        font-size: 1rem;
        line-height: 1.55;
    }

    .puja-detail-page .hero-benefits li::before {
        content: "✦";
        color: var(--theme-purple-dark);
        font-weight: 800;
        flex: 0 0 auto;
        margin-top: 1px;
    }

    .puja-detail-page .hero-description {
        color: #544c65;
        font-size: 1.08rem;
        line-height: 1.72;
        margin-bottom: 18px;
    }

    .puja-detail-page .hero-price {
        color: var(--theme-purple-dark);
        font-size: 2rem;
        font-weight: 800;
        margin: 10px 0 16px;
    }

    .puja-detail-page .hero-price small {
        font-size: 1rem;
        font-weight: 700;
        color: #665d7a;
        display: block;
        margin-bottom: 6px;
    }

    .puja-detail-page .select-package-btn {
        margin-top: 0;
        width: auto;
        min-width: 156px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 15px 18px;
        border: 0;
        border-radius: 14px;
        background: var(--theme-purple-dark);
        color: #fff !important;
        font-weight: 800;
        text-decoration: none !important;
        box-shadow: 0 16px 28px rgba(42, 28, 64, 0.2);
    }

    .puja-detail-page .tab-shell {
        margin-top: 30px;
        padding: 18px;
    }

    .puja-detail-page .product-info {
        border: 0;
    }

    .puja-detail-page .product-info .nav-link {
        border: 0;
        border-radius: 999px;
        padding: 10px 18px;
        color: #615578;
        font-weight: 700;
        cursor: pointer;
    }

    .puja-detail-page .product-info .nav-link.active {
        background: var(--theme-purple-dark);
        color: #fff;
    }

    .puja-detail-page .section {
        display: none;
        padding: 10px 6px 4px;
    }

    .puja-detail-page .section.active {
        display: block;
    }

    .puja-detail-page .section h2 {
        color: var(--theme-purple-dark);
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 16px;
    }

    .puja-detail-page .benefit-card {
        height: 100%;
        padding: 18px;
        border-radius: 18px;
        background: #faf8ff;
        border: 1px solid rgba(42, 28, 64, 0.08);
    }

    .puja-detail-page .package-card {
        overflow: hidden;
        height: auto;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .puja-detail-page .package-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 22px 40px rgba(42, 28, 64, 0.14);
    }

    .puja-detail-page .package-head {
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #56357e 100%);
        padding: 20px 18px;
        color: #fff;
        text-align: center;
    }

    .puja-detail-page .package-head h4,
    .puja-detail-page .package-head p,
    .puja-detail-page .package-head h3 {
        color: #fff;
        margin-bottom: 8px;
    }

    .puja-detail-page .package-body {
        padding: 16px 18px 4px;
        flex: 0 0 auto;
    }

    .puja-detail-page .package-price {
        font-size: 1.85rem;
        font-weight: 800;
    }

    .puja-detail-page .package-action {
        padding: 0 18px 16px;
        margin-top: 0;
    }

    .puja-detail-page .package-btn {
        width: 100%;
        border-radius: 999px;
        background: var(--theme-purple-dark);
        border: 0;
        color: #fff !important;
        font-weight: 800;
        padding: 12px 16px;
        text-decoration: none !important;
        display: inline-flex;
        justify-content: center;
        align-items: center;
    }

    .puja-detail-page .faq-item {
        margin-bottom: 24px;
        padding-bottom: 12px;
    }

    .puja-detail-page .faq-question {
        font-weight: 700;
        font-size: 1.15rem;
        color: #333;
        margin-bottom: 8px;
        display: block;
    }

    .puja-detail-page .faq-answer {
        color: #666;
        line-height: 1.7;
        font-size: 1rem;
        display: block;
    }

    .puja-detail-page .accordion-body {
        padding: 0 24px 24px;
        color: #6c647d;
        line-height: 1.7;
        font-size: 1rem;
    }

    @media (max-width: 991.98px) {
        .puja-detail-page .hero-layout {
            grid-template-columns: 1fr;
        }

        .puja-detail-page .gallery-rail {
            order: 2;
            flex-direction: row;
            overflow-x: auto;
        }

        .puja-detail-page .thumb-image {
            width: 84px;
            min-width: 84px;
        }

        .puja-detail-page .main-image {
            min-height: 420px;
        }

        .puja-detail-page .hero-content {
            order: 3;
        }
    }

    @media (min-width: 992px) and (max-width: 1399.98px) {
        .puja-detail-page .hero-layout {
            grid-template-columns: minmax(80px, 96px) minmax(0, 0.9fr) minmax(300px, 1fr);
        }

        .puja-detail-page .main-image {
            min-height: 470px;
        }
    }

    @media (max-width: 767.98px) {
        .puja-detail-page {
            padding: 20px 0 40px;
        }

        .puja-detail-page .hero-card {
            padding: 16px;
        }

        .puja-detail-page .hero-title {
            font-size: 1.65rem;
        }

        /*.puja-detail-page .main-image {*/
        /*    min-height: 280px;*/
        /*}*/

        .puja-detail-page .hero-description {
            font-size: 1rem;
        }

        .puja-detail-page .hero-price {
            font-size: 1.6rem;
        }
    }
</style>

<main role="main" class="puja-detail-page">
    <div class="container">
        <div class="hero-card">
            <div class="hero-layout">
                <div class="gallery-rail">
                    <?php
                        $images = $puja->puja_images ?? [];
                        if (is_string($images)) {
                            $images = json_decode($images, true) ?? [];
                        }
                        $images = is_array($images) ? array_values(array_filter($images)) : [];
                        if (empty($images)) {
                            $images = ['build/assets/images/person.png'];
                        }
                        $normalizeImageUrl = function ($imagePath) {
                            return Str::startsWith($imagePath, ['http://', 'https://'])
                                ? $imagePath
                                : asset(ltrim($imagePath, '/'));
                        };
                        $firstImageUrl = $normalizeImageUrl($images[0]);
                    ?>

                    <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $thumbUrl = $normalizeImageUrl($image);
                        ?>
                        <img class="thumb-image <?php echo e($index === 0 ? 'active' : ''); ?>"
                            src="<?php echo e($thumbUrl); ?>"
                            onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                            alt="<?php echo e($puja->puja_title); ?>"
                            onclick="changeImage(this)">
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div>
                    <img id="mainImage" class="main-image"
                        src="<?php echo e($firstImageUrl); ?>"
                        onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                        alt="<?php echo e($puja->puja_title); ?>">
                </div>

                <div class="hero-content">
                    <?php
                        $startDatetime = $puja->puja_start_datetime ? \Carbon\Carbon::parse($puja->puja_start_datetime) : null;
                        $endDatetime = $puja->puja_end_datetime ? \Carbon\Carbon::parse($puja->puja_end_datetime) : null;
                        $now = \Carbon\Carbon::now();
                        $isFutureEvent = $startDatetime ? $now->lt($startDatetime) : false;
                        $benefits = $puja->puja_benefits ?? [];
                        if (is_string($benefits)) {
                            $benefits = json_decode($benefits, true) ?? [];
                        }
                        $benefits = is_array($benefits) ? array_values(array_filter($benefits)) : [];
                        $heroPoints = collect($benefits)->map(function ($benefit) {
                            return $benefit['title'] ?? $benefit['description'] ?? null;
                        })->filter()->take(4)->values();
                        $descriptionParts = preg_split('/\n\s*\n/', strip_tags($puja->long_description ?? ''), -1, PREG_SPLIT_NO_EMPTY);
                        $descriptionParts = array_values(array_filter(array_map('trim', $descriptionParts)));
                        if (empty($descriptionParts) && !empty($puja->long_description)) {
                            $descriptionParts = [trim(strip_tags($puja->long_description))];
                        }
                        $startingPrice = null;
                        if ($package instanceof \Illuminate\Support\Collection && $package->isNotEmpty()) {
                            $startingPrice = $package->min('package_price');
                        }
                        if ($startingPrice === null && !empty($puja->puja_price)) {
                            $startingPrice = $puja->puja_price;
                        }
                    ?>

                    <h1 class="hero-title"><?php echo e($puja->puja_title); ?></h1>

                    <?php if($heroPoints->isNotEmpty()): ?>
                        <ul class="hero-benefits">
                            <?php $__currentLoopData = $heroPoints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($point); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>

                    <?php $__currentLoopData = array_slice($descriptionParts, 0, 3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paragraph): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p class="hero-description"><?php echo e($paragraph); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <?php if($startDatetime): ?>
                        <?php if($isFutureEvent): ?>
                            <div class="countdown-timer mb-3" data-start-datetime="<?php echo e($startDatetime->toIso8601String()); ?>">
                                <span class="countdown-badge">
                                    Puja starts in
                                    <span class="days">0</span>d
                                    <span class="hours">0</span>h
                                    <span class="minutes">0</span>m
                                    <span class="seconds">0</span>s
                                </span>
                            </div>
                        <?php else: ?>
                            <span class="live-badge mb-3">Puja is ongoing</span>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if($startingPrice !== null): ?>
                        <div class="hero-price">
                            <small>Starting from</small>
                            <?php echo e($currency->value ?? '₹'); ?> <?php echo e(number_format((float) $startingPrice, 0)); ?>

                        </div>
                    <?php endif; ?>

                    <a href="#packages" class="select-package-btn" id="selectPackageTrigger">
                        Book Now
                    </a>
                </div>
            </div>
        </div>

        <div class="tab-shell">
            <div class="py-2 product-info justify-content-center d-flex w-100">
                <ul class="nav flex-wrap justify-content-center gap-2" id="pujaTabs">
                    <li class="nav-item"><a class="nav-link active" data-target="about">About Puja</a></li>
                    <li class="nav-item"><a class="nav-link" data-target="benefits">Benefits</a></li>
                    <li class="nav-item"><a class="nav-link" data-target="process">Process</a></li>
                    <li class="nav-item"><a class="nav-link" data-target="packages">Packages</a></li>
                    <li class="nav-item"><a class="nav-link" data-target="faqs">FAQs</a></li>
                </ul>
            </div>

            <div class="tab-content mt-4">
                <div id="about" class="section active">
                    <h2>About Puja</h2>
                    <p class="text-justify mb-0">
                        <?php echo e($puja->long_description ?? 'Detailed description about the Puja will appear here.'); ?>

                    </p>
                </div>

                <div id="benefits" class="section">
                    <h2>Puja Benefits</h2>
                    <div class="row mt-2 g-3">
                        <?php $__empty_1 = true; $__currentLoopData = $benefits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $benefit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="benefit-card">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-3" style="background-color:rgba(42,28,64,0.08);border-radius:50%;height:52px;width:52px;display:flex;align-items:center;justify-content:center;">
                                        <i class="fa fa-star text-warning fs-5"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-2 text-black"><?php echo e($benefit['title'] ?? 'Spiritual Benefit'); ?></h6>
                                        <p class="text-muted mb-0"><?php echo e($benefit['description'] ?? 'Benefit details will be updated soon.'); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-12">
                            <div class="benefit-card">
                                Benefits for this puja will be updated soon.
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div id="process" class="section">
                    <h2>Puja Process</h2>
                    <div class="row mt-2 g-3">
                        <div class="col-md-4 mb-4">
                            <div class="benefit-card">
                                <h6 class="fw-bold text-black">1. Select Puja</h6>
                                <p class="text-muted mb-0">Choose the puja based on your need (health, money, career, etc.)</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="benefit-card">
                                <h6 class="fw-bold text-black">2. Share Your Details</h6>
                                <p class="text-muted mb-0">Enter your name, gotra, and specific problem/intention.</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="benefit-card ">
                                <h6 class="fw-bold text-black">3. Choose Date & Time</h6>
                                <p class="text-muted mb-0">Pick a convenient slot or get a suggested muhurat.</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="benefit-card ">
                                <h6 class="fw-bold text-black">4. Pandit Assigned</h6>
                                <p class="text-muted mb-0">A verified and experienced pandit is assigned to your pujap.</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="benefit-card ">
                                <h6 class="fw-bold text-black">5. Puja Begins</h6>
                                <p class="text-muted mb-0">Rituals are performed as per Vedic vidhi with proper samagri.</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="benefit-card ">
                                <h6 class="fw-bold text-black">6. Join Live (Optional)</h6>
                                <p class="text-muted mb-0">Attend via live video or receive recorded video later.</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="benefit-card ">
                                <h6 class="fw-bold text-black">7. Havan (if included)</h6>
                                <p class="text-muted mb-0">Sacred fire ritual performed for deeper results.</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="benefit-card ">
                                <h6 class="fw-bold text-black">8. Sankalp in Your Name</h6>
                                <p class="text-muted mb-0">Your name & intention are included during the puja.</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="benefit-card ">
                                <h6 class="fw-bold text-black">9. Receive Prasad (Optional)</h6>
                                <p class="text-muted mb-0">Prasad delivered to your home (if selected).</p>
                            </div>
                        </div>
                         <div class="col-md-4 mb-4">
                            <div class="benefit-card ">
                                <h6 class="fw-bold text-black">10. Get Blessings & Guidance</h6>
                                <p class="text-muted mb-0">Receive completion updates, video & simple guidance.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="packages" class="section">
                    <h2>Select Puja Package</h2>
                    <div class="row mt-2 g-4">
                        <?php $__empty_1 = true; $__currentLoopData = $package; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $packageDetail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="package-card">
                                <div class="package-head">
                                    <h4><?php echo e($packageDetail['title']); ?></h4>
                                    <p class="mb-0">For <?php echo e($packageDetail['person']); ?> Person</p>
                                    <div class="package-price mt-2">
                                        <?php if(systemflag('walletType') == 'Coin'): ?>
                                            <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="18">
                                        <?php else: ?>
                                            ₹
                                        <?php endif; ?>
                                        <?php echo e($packageDetail['package_price']); ?>

                                    </div>
                                </div>
                                <div class="package-body">
                                    <ul class="text-start list-unstyled small mb-0">
                                        <?php $__currentLoopData = $packageDetail['description']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li class="mb-2"><i class="fa-solid fa-hand-point-right text-warning me-2"></i><?php echo e($point); ?></li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                </div>
                                <div class="package-action">
                                    <a
                                        <?php if(!authcheck()): ?>
                                            data-toggle="modal" data-target="#loginSignUp"
                                        <?php else: ?>
                                            href="<?php echo e(route('front.pujacheckout', ['slug' => $puja->slug, 'id' => $puja->id, 'package_id' => $packageDetail['id']])); ?>"
                                        <?php endif; ?>
                                        class="package-btn">
                                        Book Now
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="col-12">
                            <div class="benefit-card">No packages available for this puja right now.</div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div id="faqs" class="section">
                    <div class="d-flex align-items-center mb-4 text-center justify-content-center">
                        <h2 class="mb-0 fw-bold" style="font-size: 1.8rem; color: #000;">Frequently Asked Questions</h2>
                    </div>
                    <div class="faq-shell mt-4">
                        <?php $__currentLoopData = $FAQ; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faqItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="faq-item">
                            <span class="faq-question"><?php echo e($faqItem->title); ?></span>
                            <span class="faq-answer"><?php echo e($faqItem->description); ?></span>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function changeImage(img) {
        const mainImage = document.getElementById('mainImage');
        if (mainImage) {
            mainImage.src = img.src;
        }

        document.querySelectorAll('.thumb-image').forEach((thumb) => thumb.classList.remove('active'));
        img.classList.add('active');
    }

    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('#pujaTabs .nav-link');
        const sections = document.querySelectorAll('.section');
        const packageTrigger = document.getElementById('selectPackageTrigger');

        function activateTab(targetId) {
            tabs.forEach((item) => item.classList.remove('active'));
            sections.forEach((section) => section.classList.remove('active'));

            const activeTab = document.querySelector(`#pujaTabs .nav-link[data-target="${targetId}"]`);
            const target = document.getElementById(targetId);

            if (activeTab) {
                activeTab.classList.add('active');
            }

            if (target) {
                target.classList.add('active');
                window.scrollTo({
                    top: document.querySelector('.tab-shell').offsetTop - 100,
                    behavior: 'smooth'
                });
            }
        }

        tabs.forEach((tab) => {
            tab.addEventListener('click', function () {
                activateTab(this.getAttribute('data-target'));
            });
        });

        if (packageTrigger) {
            packageTrigger.addEventListener('click', function (event) {
                event.preventDefault();
                activateTab('packages');
            });
        }

        const countdownElements = document.querySelectorAll('.countdown-timer');

        function updateCountdown() {
            countdownElements.forEach((element) => {
                const startDatetime = new Date(element.dataset.startDatetime);
                const now = new Date();
                const diff = startDatetime - now;

                if (diff <= 0) {
                    element.innerHTML = '<span class="live-badge">Puja has started</span>';
                    return;
                }

                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
                const minutes = Math.floor((diff / (1000 * 60)) % 60);
                const seconds = Math.floor((diff / 1000) % 60);

                element.querySelector('.days').textContent = days;
                element.querySelector('.hours').textContent = hours;
                element.querySelector('.minutes').textContent = minutes;
                element.querySelector('.seconds').textContent = seconds;
            });
        }

        if (countdownElements.length) {
            updateCountdown();
            setInterval(updateCountdown, 1000);
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/puja-details.blade.php ENDPATH**/ ?>