

<?php $__env->startSection('content'); ?>
<style>
    :root {
        --theme-purple: #3e2a5e;
        --theme-purple-dark: #2a1c40;
        --theme-purple-light: #523a7a;
        --accent-yellow: #ffbc00;
        --border-color: #eaeaea;
    }

    /* Breadcrumbs */
    .ib-breadcrumb { background: var(--theme-purple-dark); padding: 12px 0; }
    .ib-breadcrumb .breadcrumbs a, .ib-breadcrumb .breadcrumbs { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 13px; }
    .ib-breadcrumb a:hover { color: #fff; }

    /* Page Header */
    .puja-categories-sec { background: rgba(82, 58, 122, 0.05); padding: 40px 0; border-bottom: 1px solid var(--border-color); }
    .category-heading-main { font-size: 28px; font-weight: 800; color: var(--theme-purple-dark); margin: 0; }

    /* Card List */
    .puja-cards-container {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        padding-bottom: 40px;
    }

    .puja-card {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        aspect-ratio: 1.08 / 1;
        background: #c9a06f;
        box-shadow: 0 10px 28px rgba(0,0,0,0.12);
        transition: transform 0.28s ease, box-shadow 0.28s ease;
    }

    .puja-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 40px rgba(0,0,0,0.2);
    }

    .puja-card-link {
        position: relative;
        display: block;
        width: 100%;
        height: 100%;
        color: inherit;
        text-decoration: none !important;
    }

    .img-box-wrapper {
        position: relative;
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    .img-box-wrapper img {
        transition: transform 0.45s ease;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .puja-card:hover .img-box-wrapper img {
        transform: scale(1.06);
    }

    .img-box-wrapper::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0,0,0,0.02) 46%, rgba(0,0,0,0.9) 100%);
        z-index: 1;
    }

    .puja-card-book {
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

    .puja-card-body {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 2;
        padding: 16px 16px 14px;
    }

    .puja-card-title {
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

    .puja-card-price {
        margin: 0;
        color: #fff;
        font-size: 0.95rem;
        font-weight: 500;
        text-shadow: 0 2px 8px rgba(0,0,0,0.35);
    }

    @media (max-width: 1199px) { .puja-cards-container { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 991px) { .puja-cards-container { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 575px) {
        .puja-cards-container { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        .puja-card { aspect-ratio: 1.15 / 1; }
    }

    .puja-card {
        padding: 0;
    }

    .puja-card::before {
        content: "Book";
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

    .puja-card > a.text-decoration-none {
        display: block;
        width: 100%;
        height: 100%;
        color: inherit;
        text-decoration: none !important;
        position: relative;
    }

    .puja-card .img-box-wrapper {
        width: 100%;
        height: 100%;
        border-radius: 0;
    }

    .puja-card .img-box-wrapper::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(0,0,0,0.02) 46%, rgba(0,0,0,0.9) 100%);
        z-index: 1;
    }

    .puja-card .puja-card-title,
    .puja-card .puja-card-subtitle {
        position: absolute;
        left: 16px;
        right: 16px;
        z-index: 2;
        color: #fff;
        text-align: left;
        text-shadow: 0 2px 8px rgba(0,0,0,0.35);
        margin: 0;
    }

    .puja-card .puja-card-title {
        bottom: 38px;
        font-size: 1.18rem;
        font-weight: 800;
        line-height: 1.28;
        min-height: auto;
    }

    .puja-card .puja-card-subtitle {
        bottom: 14px;
        font-size: 0.95rem;
        font-weight: 500;
        line-height: 1.35;
        min-height: auto;
        color: rgba(255,255,255,0.96);
    }

    .puja-card .mt-auto {
        display: none;
    }

    /* How It Works */
    .anytime-puja-work { background: rgba(82, 58, 122, 0.05); padding: 60px 0; }
    .main-heading h2 { font-size: 32px; color: var(--theme-purple-dark); margin-bottom: 15px; }

    /* Accordion */
    .accordion-button { font-weight: 700 !important; color: var(--theme-purple-dark) !important; padding: 20px 0; }
    .accordion-button:not(.collapsed) { background-color: transparent; box-shadow: none; color: var(--theme-purple) !important; }
    .accordion-button::after { filter: grayscale(1); }
    .accordion-item { border-bottom: 1px solid var(--border-color) !important; }
    .accordion-body p { color: #555; font-size: 15px; line-height: 1.6; }

    /* Bottom CTA */
    .chat-call-section { background: var(--theme-purple-dark); padding: 60px 0; border-radius: 20px; margin: 40px 15px; }
    .btn-chat { background: #fff; color: var(--theme-purple-dark) !important; border-radius: 50px; padding: 12px 30px; font-size: 16px; transition: all 0.3s; border: none; }
    .btn-chat:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
</style>

<main role="main">
    
    <div class="ib-breadcrumb d-none d-md-block">
        <div class="container">
            <div class="row">
                <div class="col-md-12 d-flex align-items-center">
                    <span style="text-transform: capitalize;">
                        <span class="breadcrumbs">
                            <a href="<?php echo e(route('front.home')); ?>"><i class="fa fa-home"></i> Home</a>
                            <i class="fa fa-chevron-right text-white opacity-50 mx-2" style="font-size: 10px;"></i>
                            <span class="text-white">Products</span>
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>

  <div class="puja-categories-sec">
        <div class="container">
            <div class="puja-categories-inner">
                <?php
                    $pujaCategoryName = $pujaCategory->name ?? 'Explore Our E-Puja Options';
                    $pujaCategoryDescription = $pujaCategory->card_description ?? 'Choose a spiritual path that matches your intention and explore puja options with a cleaner, image-first browsing experience.';
                ?>
                <h2 class="text-center text-md-left text-capitalize category-heading-main"><?php echo e($pujaCategoryName); ?></h2>
                <p class="text-center text-md-left category-subtitle"><?php echo e($pujaCategoryDescription); ?></p>
            </div>
        </div>
    </div>

    <div class="puja-products pt-4">
        <div class="container">
            <div class="row justify-content-between align-items-center mb-4">
                <div class="col-sm-6">
                    <p class="font-weight-bold mb-0 text-muted" style="font-size: 14px;">Showing <?php echo e($pujalists->count()); ?> records</p>
                </div>
            </div>
        </div>
    </div>

    <div class="pujaoptions-sec">
        <div class="container">
            
            <?php if($pujalists->isEmpty()): ?>
                <div class="text-center py-5">
                    <img src="<?php echo e(asset('frontend/homeimage/360.png')); ?>" alt="No Puja Found" class="img-fluid mb-4" style="max-width: 250px;" />
                    <h3 style="color: var(--theme-purple-dark); font-weight: 700;">No Puja Found!</h3>
                    <p class="text-muted">Stay tuned for upcoming exclusive pujas.</p>
                </div>
            <?php else: ?>
                <div class="puja-cards-container">
                    <?php $__currentLoopData = $pujalists; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $puja): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                        $startDatetime = $puja->puja_start_datetime ? \Carbon\Carbon::parse($puja->puja_start_datetime) : null;
                        $endDatetime = $puja->puja_end_datetime ? \Carbon\Carbon::parse($puja->puja_end_datetime) : null;
            
                        // If start or end are identical skip
                        if($startDatetime && $endDatetime && $startDatetime->eq($endDatetime)) continue;
            
                        $images = $puja->puja_images;
                        $firstImage = !empty($images) ? $images[0] : 'path/to/default/image.jpg';
                        $packages = $puja->package();
                        $startingPrice = null;
                        if ($packages instanceof \Illuminate\Support\Collection && $packages->isNotEmpty()) {
                            $startingPrice = $packages->min('package_price');
                        }
                        if ($startingPrice === null && !empty($puja->puja_price)) {
                            $startingPrice = $puja->puja_price;
                        }
            
                        $startDateDisplay = $startDatetime ? $startDatetime->format('j M, D') : 'Date not available';
                        $endDateDisplay = $endDatetime ? $endDatetime->format('j M, D') : '';
                        $startTimeDisplay = $startDatetime ? $startDatetime->format('H:i') : '';
                        $endTimeDisplay = $endDatetime ? $endDatetime->format('H:i') : '';
                        $sameDate = $startDatetime && $endDatetime ? $startDatetime->isSameDay($endDatetime) : true;
                        ?>
                        
                        <div class="puja-card">
                            <a class="text-decoration-none" href="<?php echo e(route('front.pujaDetails', $puja->slug)); ?>">
                                <div class="img-box-wrapper shadow-sm">
                                    <img src="<?php echo e(Str::startsWith($firstImage, ['http://','https://']) ? $firstImage : '/' . $firstImage); ?>" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="<?php echo e($puja->puja_title); ?>">
                                </div>
                                
                                <h3 class="puja-card-title"><?php echo e(\Illuminate\Support\Str::limit($puja->puja_title, 55, '...')); ?></h3>
                                <p class="puja-card-subtitle"><?php echo e($startingPrice !== null ? 'Starting from ₹ ' . number_format((float) $startingPrice, 0) : 'Book now'); ?></p>
                            </a>

                            <div class="mt-auto">
                                <div class="meta-info">
                                    <i class="fa fa-calendar"></i> <?php echo e($startDatetime && $endDatetime ? ($sameDate ? $startDateDisplay.' '.$startTimeDisplay : $startDateDisplay.' '.$startTimeDisplay.' '.$endTimeDisplay) : 'Date not available'); ?>

                                </div>
                                <div class="meta-info text-truncate">
                                    <i class="fa fa-map-marker-alt"></i> <?php echo e(\Illuminate\Support\Str::limit($puja->puja_place, 35, '...')); ?>

                                </div>
                                
                                
                                

                                <a href="<?php echo e(route('front.pujaDetails', $puja->slug)); ?>" class="btn-choose-option">
                                    Choose Options
                                </a>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                           <?php endif; ?>

            <div class="mt-4 text-center pb-5">
                <?php echo e($pujalists->links('pagination::bootstrap-4')); ?>

            </div>
        </div>
    </div>

    <div class="anytime-puja-work mt-4">
        <div class="container">
            <div class="row">
                <div class="col-12 main-heading text-center">
                    <h2 class="font-weight-bold pb-2">HOW ONLINE PUJA WORKS</h2>
                </div>
            </div>
            <div class="row py-3 align-items-center">
                <div class="col-md-6 order-md-0 order-1 mt-md-0 mt-5">
                    <p class="mb-5 font-16" style="color: #444; line-height: 1.6;">Booking an online Puja session is just a few clicks away. Simply browse through our Puja services, select the one that resonates with your requirements, and immerse yourself in the spiritual vibrations of the Puja.</p>
                    <ul class="list-unstyled p-0 mb-4">
                        <li class="mb-4 d-flex align-items-start">
                            <div class="mr-3 mt-1 text-center" style="width: 40px; height: 40px; border-radius: 50%; background: #fff; line-height: 40px; color: var(--theme-purple); font-weight: 800; font-size: 18px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); flex-shrink: 0;">1</div>
                            <div>
                                <p class="font-weight-bold mb-1" style="font-size: 18px; color: var(--text-dark);">Select a Puja</p>
                                <p class="mb-0 text-muted">Select the puja based on your need (health, wealth, career, etc.)</p>
                            </div>
                        </li>
                        <li class="mb-4 d-flex align-items-start">
                            <div class="mr-3 mt-1 text-center" style="width: 40px; height: 40px; border-radius: 50%; background: #fff; line-height: 40px; color: var(--theme-purple); font-weight: 800; font-size: 18px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); flex-shrink: 0;">2</div>
                            <div>
                                <p class="font-weight-bold mb-1" style="font-size: 18px; color: var(--text-dark);">Enter Your Details</p>
                                <p class="mb-0 text-muted">Provide your name, gotra, and intention for the puja.</p>
                            </div>
                        </li>
                        <li class="mb-4 d-flex align-items-start">
                            <div class="mr-3 mt-1 text-center" style="width: 40px; height: 40px; border-radius: 50%; background: #fff; line-height: 40px; color: var(--theme-purple); font-weight: 800; font-size: 18px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); flex-shrink: 0;">3</div>
                            <div>
                                <p class="font-weight-bold mb-1" style="font-size: 18px; color: var(--text-dark);">Select Date & Time</p>
                                <p class="mb-0 text-muted">Pick a convenient slot or get an auspicious Muhurat.</p>
                            </div>
                        </li>
                         <li class="mb-4 d-flex align-items-start">
                            <div class="mr-3 mt-1 text-center" style="width: 40px; height: 40px; border-radius: 50%; background: #fff; line-height: 40px; color: var(--theme-purple); font-weight: 800; font-size: 18px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); flex-shrink: 0;">4</div>
                            <div>
                                <p class="font-weight-bold mb-1" style="font-size: 18px; color: var(--text-dark);">Pandit Assigned</p>
                                <p class="mb-0 text-muted">A verified and experienced pandit is assigned to your puja.</p>
                            </div>
                        </li>
                         <li class="mb-4 d-flex align-items-start">
                            <div class="mr-3 mt-1 text-center" style="width: 40px; height: 40px; border-radius: 50%; background: #fff; line-height: 40px; color: var(--theme-purple); font-weight: 800; font-size: 18px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); flex-shrink: 0;">5</div>
                            <div>
                                <p class="font-weight-bold mb-1" style="font-size: 18px; color: var(--text-dark);">Puja is Performed</p>
                                <p class="mb-0 text-muted">Pandit performs the complete ritual with proper Vedic vidhi.</p>
                            </div>
                        </li>
                        <li class="mb-4 d-flex align-items-start">
                            <div class="mr-3 mt-1 text-center" style="width: 40px; height: 40px; border-radius: 50%; background: #fff; line-height: 40px; color: var(--theme-purple); font-weight: 800; font-size: 18px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); flex-shrink: 0;">6</div>
                            <div>
                                <p class="font-weight-bold mb-1" style="font-size: 18px; color: var(--text-dark);">Join Live or Watch Later</p>
                                <p class="mb-0 text-muted">Attend the puja via live video or receive the recording.</p>
                            </div>
                        </li>
                        <li class="mb-4 d-flex align-items-start">
                            <div class="mr-3 mt-1 text-center" style="width: 40px; height: 40px; border-radius: 50%; background: #fff; line-height: 40px; color: var(--theme-purple); font-weight: 800; font-size: 18px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); flex-shrink: 0;">7</div>
                            <div>
                                <p class="font-weight-bold mb-1" style="font-size: 18px; color: var(--text-dark);">Sankalp in Your Name</p>
                                <p class="mb-0 text-muted">Receive Prasad - Prasad can be delivered to your home.</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="col-md-6 order-md-1 order-0 text-center">
                    <img src="<?php echo e(asset('frontend/homeimage/360.png')); ?>" class="img-fluid" style="max-width: 80%; border-radius: 20px;" alt="pujastep">
                </div>
            </div>
        </div>
    </div>

    <div class="collapsible-sec py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 main-heading text-center">
                    <h2 class="font-weight-bold pb-2">WHY PERFORM ONLINE PUJA WITH US?</h2>
                    <p class="m-auto text-muted" style="max-width: 700px; font-size: 15px; line-height: 1.6;">Our team is committed to providing you with the best service and following all authentic Vedic procedures while performing the Puja with full dedication - just as you would!</p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="accordion" id="accordionExample">
                        
                        <div class="card border-0 border-bottom mb-2 bg-transparent">
                            <div class="card-header bg-transparent border-0 p-0" id="headingOne">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left accordion-button px-0 font-weight-bold text-decoration-none" style="color:var(--theme-purple-dark);" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        Verified & Experienced Pandits
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                                <div class="card-body px-0 pt-0 text-muted" style="line-height: 1.6;">
                                   Skilled professionals performing authentic Vedic rituals.
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 border-bottom mb-2 bg-transparent">
                            <div class="card-header bg-transparent border-0 p-0" id="headingTwo">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left accordion-button collapsed px-0 font-weight-bold text-decoration-none" style="color:var(--theme-purple-dark);" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Live & Transparent Process
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                                <div class="card-body px-0 pt-0 text-muted" style="line-height: 1.6;">
                                    Join your puja live or receive complete recordings.
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 border-bottom mb-2 bg-transparent">
                            <div class="card-header bg-transparent border-0 p-0" id="headingThree">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left accordion-button collapsed px-0 font-weight-bold text-decoration-none" style="color:var(--theme-purple-dark);" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Personalized Sankalp
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordionExample">
                                <div class="card-body px-0 pt-0 text-muted" style="line-height: 1.6;">
                                    Puja done in your name with your gotra and intention.
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 border-bottom mb-2 bg-transparent">
                            <div class="card-header bg-transparent border-0 p-0" id="headingFour">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left accordion-button collapsed px-0 font-weight-bold text-decoration-none" style="color:var(--theme-purple-dark);" type="button" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                        Proper Vedic Vidhi
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordionExample">
                                <div class="card-body px-0 pt-0 text-muted" style="line-height: 1.6;">
                                    Rituals performed with correct mantras and samagri.
                                </div>
                            </div>
                        </div>
                         <div class="card border-0 border-bottom mb-2 bg-transparent">
                            <div class="card-header bg-transparent border-0 p-0" id="headingFive">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left accordion-button collapsed px-0 font-weight-bold text-decoration-none" style="color:var(--theme-purple-dark);" type="button" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                         Flexible Scheduling
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseFive" class="collapse" aria-labelledby="headingFive" data-parent="#accordionExample">
                                <div class="card-body px-0 pt-0 text-muted" style="line-height: 1.6;">
                                    Book as per your convenience or get auspicious muhurat.
                                </div>
                            </div>
                        </div>
                         <div class="card border-0 border-bottom mb-2 bg-transparent">
                            <div class="card-header bg-transparent border-0 p-0" id="headingSix">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left accordion-button collapsed px-0 font-weight-bold text-decoration-none" style="color:var(--theme-purple-dark);" type="button" data-toggle="collapse" data-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                                        Focused on Real Problems
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseSix" class="collapse" aria-labelledby="headingSix" data-parent="#accordionExample">
                                <div class="card-body px-0 pt-0 text-muted" style="line-height: 1.6;">
                                    Pujas designed for health, wealth, career, and relationships.
                                </div>
                            </div>
                        </div>
                         <div class="card border-0 border-bottom mb-2 bg-transparent">
                            <div class="card-header bg-transparent border-0 p-0" id="headingSeven">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left accordion-button collapsed px-0 font-weight-bold text-decoration-none" style="color:var(--theme-purple-dark);" type="button" data-toggle="collapse" data-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                                        Prasad Delivery Available
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseSeven" class="collapse" aria-labelledby="headingSeven" data-parent="#accordionExample">
                                <div class="card-body px-0 pt-0 text-muted" style="line-height: 1.6;">
                                    Receive blessed prasad at your home.
                                </div>
                            </div>
                        </div>
                         <div class="card border-0 border-bottom mb-2 bg-transparent">
                            <div class="card-header bg-transparent border-0 p-0" id="headingFour">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left accordion-button collapsed px-0 font-weight-bold text-decoration-none" style="color:var(--theme-purple-dark);" type="button" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                        Easy Booking Process
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordionExample">
                                <div class="card-body px-0 pt-0 text-muted" style="line-height: 1.6;">
                                    Simple, fast, and hassle-free experience.
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 border-bottom mb-2 bg-transparent">
                            <div class="card-header bg-transparent border-0 p-0" id="headingEight">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left accordion-button collapsed px-0 font-weight-bold text-decoration-none" style="color:var(--theme-purple-dark);" type="button" data-toggle="collapse" data-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                                       Do Puja from Anywhere
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseEight" class="collapse" aria-labelledby="headingEight" data-parent="#accordionExample">
                                <div class="card-body px-0 pt-0 text-muted" style="line-height: 1.6;">
                                    No need to travel—connect spiritually from home.
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 border-bottom mb-2 bg-transparent">
                            <div class="card-header bg-transparent border-0 p-0" id="headingNine">
                                <h2 class="mb-0">
                                    <button class="btn btn-link btn-block text-left accordion-button collapsed px-0 font-weight-bold text-decoration-none" style="color:var(--theme-purple-dark);" type="button" data-toggle="collapse" data-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                                      Trusted & Growing Platform
                                    </button>
                                </h2>
                            </div>
                            <div id="collapseNine" class="collapse" aria-labelledby="headingNine" data-parent="#accordionExample">
                                <div class="card-body px-0 pt-0 text-muted" style="line-height: 1.6;">
                                    Dedicated to bringing positivity, peace, and results in your life.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const accordion = document.getElementById('accordionExample');
            if (!accordion) {
                return;
            }

            const cards = Array.from(accordion.querySelectorAll('.card'));
            cards.forEach((card, index) => {
                const heading = card.querySelector('.card-header');
                const button = card.querySelector('.accordion-button');
                const collapse = card.querySelector('.collapse');

                if (!heading || !button || !collapse) {
                    return;
                }

                const headingId = `puja-accordion-heading-${index + 1}`;
                const collapseId = `puja-accordion-collapse-${index + 1}`;

                heading.id = headingId;
                button.setAttribute('data-target', `#${collapseId}`);
                button.setAttribute('aria-controls', collapseId);
                collapse.id = collapseId;
                collapse.setAttribute('aria-labelledby', headingId);
            });
        });
    </script>

    <div class="container">
        <div class="chat-call-section">
            <div class="row mx-lg-2 align-items-center px-4">
                <div class="col-lg-7 mb-4 mb-lg-0">
                    <h2 class="text-white font-weight-bold text-center text-lg-left mb-3" style="line-height: 1.3;">Need Instant Guidance? <br>Connect With Our Astrologers <span style="color: var(--accent-gold, #ffbc00);">On Live Chat</span></h2>
                    <p class="text-white text-center text-lg-left m-0 d-none d-md-block" style="opacity: 0.9;">Get online Astrology consultation on chat from the best Astrologers in India and find answers to all your life problems.</p>
                </div>
                <div class="col-lg-5">
                    <div class="bg-white p-4" style="border-radius:16px;">
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <i class="fa-solid fa-comments p-3 rounded-circle" style="background: rgba(82, 58, 122, 0.1); color: var(--theme-purple); font-size: 24px;"></i>
                            </div>
                            <div class="ml-3">
                                <p class="font-weight-bold mb-1" style="font-size: 18px; color: var(--theme-purple-dark);">Chat With Our <span style="color: var(--theme-purple);">Astrologers</span></p>
                                <p class="text-muted m-0" style="font-size: 13px; line-height: 1.5;">Love problems? Money troubles? Finding a better career path? Our Astrologers will help you find the solutions to your concerns.</p>
                            </div>
                        </div>
                        <div class="text-right mt-2">
                            <a class="btn btn-chat shadow-sm font-weight-bold" href="<?php echo e(route('front.chatList')); ?>">Chat Now <i class="fa-solid fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/puja-list.blade.php ENDPATH**/ ?>