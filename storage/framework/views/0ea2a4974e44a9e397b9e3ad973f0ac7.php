

<?php $__env->startSection('content'); ?>
<!-- Breadcrumb Banner Section -->
<!-- <section class="breadcrumb-banner py-5" style="background: linear-gradient(135deg, #4c1d95 0%, #7c3aed 50%, #a78bfa 100%); position: relative; overflow: hidden; margin-top: 0px;">
    <div class="container text-white py-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-transparent p-0 mb-2" style="font-size: 0.9rem;">
                <li class="breadcrumb-item"><a href="<?php echo e(route('front.home')); ?>" class="text-white-50 text-decoration-none hover-white transition-all">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo e(route('front.getproducts')); ?>" class="text-white-50 text-decoration-none hover-white transition-all">Our Products</a></li>
                <li class="breadcrumb-item active text-white fw-bold" aria-current="page">Product Details</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold m-0 text-white shadow-sm-text">Product Details</h1>
    </div> -->
    
    <!-- Subtle Silhouette Effect (Bottom Right) -->
    <!-- <div class="banner-silhouette opacity-25 d-none d-md-block" style="position: absolute; right: 15%; bottom: -50px; pointer-events: none;">
        <svg width="280" height="350" viewBox="0 0 200 250" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M100 0C110 0 125 15 125 40C125 65 115 80 100 80C85 80 75 65 75 40C75 15 90 0 100 0ZM60 100C40 100 20 120 20 150V250H180V150C180 120 160 100 140 100H60Z" fill="white"/>
        </svg>
    </div>
</section> -->

<div class="product-details-container section-padding">
    <div>
        <!-- Main Product Card -->
        <div class="main-p-card  bg-white overflow-hidden border">
            <div class="row g-0">
                <!-- Image Display Side -->
                <div class="col-lg-5 col-md-6 position-relative pd-media-col">
                    <!-- Discount Badge -->
                    <?php 
                        $discount = 30.00; // Placeholder discount
                        $oldPrice = $getproductdetails->amount * (1 + ($discount/100));
                    ?>
                    <!-- <div class="pd-badge bg-danger text-white position-absolute top-0 start-0 m-4 px-3 py-1 rounded shadow-sm fw-bold small">
                        <?php echo e(number_format($discount, 2)); ?>% OFF
                    </div> -->

                    <div class="p-4 p-lg-5 sticky-top pd-media-sticky" style="top: 90px; z-index: 10;">
                        <div class="main-img-box mb-4 d-flex justify-content-center align-items-center flex-grow-1" style="min-height: 380px;">
                            <img id="pd-main-img" src="<?php echo e(full_asset_path($getproductdetails->productImage)); ?>" 
                                 class="img-fluid object-fit-contain" alt="<?php echo e($getproductdetails->name); ?>" 
                                 onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                                 style="max-height: 350px;">
                        </div>
                        
                        <!-- Thumbnail list -->
                        <div class="thumb-list d-flex gap-2">
                            <div class="thumb-item active border rounded cursor-pointer p-1" onclick="changePDImage('<?php echo e(full_asset_path($getproductdetails->productImage)); ?>', this)">
                                <img src="<?php echo e(full_asset_path($getproductdetails->productImage)); ?>" width="50" class="rounded" alt="Thumb">
                            </div>
                            <?php if($getproductdetails->productImage2): ?>
                            <div class="thumb-item border rounded cursor-pointer p-1" onclick="changePDImage('<?php echo e(full_asset_path($getproductdetails->productImage2)); ?>', this)">
                                <img src="<?php echo e(full_asset_path($getproductdetails->productImage2)); ?>" width="50" class="rounded" alt="Thumb 2">
                            </div>
                            <?php endif; ?>
                            <?php if($getproductdetails->productImage3): ?>
                            <div class="thumb-item border rounded cursor-pointer p-1" onclick="changePDImage('<?php echo e(full_asset_path($getproductdetails->productImage3)); ?>', this)">
                                <img src="<?php echo e(full_asset_path($getproductdetails->productImage3)); ?>" width="50" class="rounded" alt="Thumb 3">
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <!-- Info Side -->
                <div class="col-lg-7 col-md-6 border-start bg-premium-light pd-info-col" style="font-family: 'Inter', sans-serif;">
                    <style>
                        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap');
                        
                        .premium-heading { font-family: 'Outfit', sans-serif; letter-spacing: -0.5px; }
                        .glass-deal { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(5px); transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); border: 1px solid #e2e8f0 !important; }
                        .glass-deal:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(111, 66, 193, 0.08); border-color: var(--primary-purple) !important; }
                        .glass-deal.active { background: linear-gradient(145deg, #ffffff, #f5f3ff); border-color: var(--primary-purple) !important; box-shadow: 0 10px 25px rgba(111, 66, 193, 0.12); }
                        
                        .premium-badge { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; padding: 4px 10px; border-radius: 6px; }
                        .trust-card { background: #0f172a; border-radius: 16px; transition: all 0.3s ease; }
                        .trust-icon-box { background: rgba(255, 255, 255, 0.05); border-radius: 12px; width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; margin-bottom: 12px; }
                        
                        .checkout-btn-premium { background: var(--theme-purple-dark); transition: all 0.3s ease; border: none; }
                        .checkout-btn-premium:hover { background: var(--theme-purple-dark); transform: scale(1.02); box-shadow: 0 8px 20px rgba(111, 66, 193, 0.3); }
                    </style>

                    <div class="p-4 p-lg-5">
                        <div class="mb-4">
                            <h1 class="h2 fw-bold text-dark mb-2 premium-heading"><?php echo e($getproductdetails->name); ?></h1>
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <div class="text-warning small d-flex gap-1">
                                    <i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i><i class="fa fa-star"></i>
                                </div>
                                <span class="text-muted small fw-medium">(Trusted by <?php echo e(count($productReview) + 50); ?>+ Customers)</span>
                                <span class="badge bg-success bg-opacity-10 text-white rounded-pill px-2">In Stock</span>
                            </div>
                             <div class="product-info-wrapper position-relative">
                                 <div id="product-content-area" class="collapsed-content">
                                     <?php if($getproductdetails->description): ?>
                                     <div class="product-description mb-3">
                                         <div class="text-muted small lh-base">
                                             <?php echo $getproductdetails->description; ?>

                                         </div>
                                     </div>
                                     <?php endif; ?>

                                     <?php if($getproductdetails->features): ?>
                                     <div class="product-features-list">
                                         <div class="text-muted small lh-base">
                                             <?php echo $getproductdetails->features; ?>

                                         </div>
                                     </div>
                                     <?php endif; ?>
                                 </div>
                                 <div id="read-more-wrapper" class="d-none">
                                     <div class="read-more-overlay"></div>
                                     <button type="button" id="read-more-btn" class="btn btn-link text-purp fw-bold p-0 mt-2" style="text-decoration: none; font-size: 13px;">
                                         READ MORE <i class="fa fa-chevron-down ms-1" style="font-size: 10px;"></i>
                                     </button>
                                 </div>
                             </div>
                        </div>

                        <!-- Price & Tiered Deals -->
                        <div class="deals-section mb-5">
                            <?php
                                $deals = $getproductdetails->quantity_deals;
                                if (is_string($deals)) {
                                    $deals = json_decode($deals, true);
                                }
                                $deals = $deals ?? [
                                    ['quantity' => 2, 'discount' => 5, 'is_popular' => false],
                                    ['quantity' => 3, 'discount' => 7, 'is_popular' => true],
                                    ['quantity' => 5, 'discount' => 10, 'is_popular' => false]
                                ];
                            ?>
                            <h6 class="text-uppercase text-muted fw-bold small mb-3 tracking-wider" style="font-size: 11px;">Select Your Quantity Deal</h6>
                            <div class="row g-3">
                                <?php $__currentLoopData = $deals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $deal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-md-4">
                                    <label class="glass-deal <?php echo e(!empty($deal['is_popular']) ? 'active' : ''); ?> rounded-4 p-3 w-100 text-center cursor-pointer h-100 d-flex flex-column justify-content-between position-relative">
                                        <?php if(!empty($deal['is_popular'])): ?>
                                        <div class="position-absolute top-0 start-50 translate-middle-x">
                                            <span class="badge bg-purp premium-badge px-3 shadow-sm" style="margin-top: -10px;">TOP CHOICE</span>
                                        </div>
                                        <?php endif; ?>
                                        <input type="radio" name="product_deal" value="<?php echo e($deal['quantity']); ?>" <?php echo e(!empty($deal['is_popular']) ? 'checked' : ''); ?> class="position-absolute opacity-0">
                                        <div class="mb-2 <?php echo e(!empty($deal['is_popular']) ? 'mt-1' : ''); ?>"><div class="custom-radio <?php echo e(!empty($deal['is_popular']) ? 'active' : ''); ?> mx-auto"></div></div>
                                        <div class="fw-bold text-dark small mb-2 lh-sm">Buy <?php echo e($deal['quantity']); ?> Items<br><span class="text-muted fw-normal" style="font-size: 10px;"><?php echo e($deal['discount']); ?>% Off per item</span></div>
                                        <div class="premium-badge <?php echo e(!empty($deal['is_popular']) ? 'bg-success bg-opacity-10 text-white' : 'bg-warning bg-opacity-20 text-dark'); ?> mb-2 mx-auto">
                                            <?php echo e(!empty($deal['is_popular']) ? 'POPULAR' : 'SAVE ' . $deal['discount'] . '%'); ?>

                                        </div>
                                        <div class="mt-auto">
                                            <span class="text-muted text-decoration-line-through x-small" style="font-size: 10px;"><?php echo e($currency['value']); ?><?php echo e(number_format($getproductdetails->amount * $deal['quantity'], 0)); ?></span>
                                            <span class="text-purp fw-bold d-block" style="font-size: 16px;"><?php echo e($currency['value']); ?><?php echo e(number_format($getproductdetails->amount * $deal['quantity'] * (1 - $deal['discount']/100), 2)); ?></span>
                                        </div>
                                    </label>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>

                        <!-- Final Checkout Button -->
                        <div class="checkout-area mb-5">
                            <?php
                                $defaultDeal = collect($deals)->first(function ($deal) {
                                    return !empty($deal['is_popular']);
                                }) ?? ($deals[0] ?? ['quantity' => 1, 'discount' => 0]);
                            ?>
                            <a <?php if(authcheck()): ?> 
                                    href="<?php echo e(route('front.checkout', ['id' => $getproductdetails->id, 'quantity' => $defaultDeal['quantity'] ?? 1])); ?>" 
                                <?php else: ?> 
                                    data-toggle="modal" data-target="#loginSignUp" 
                                <?php endif; ?> 
                                <?php if(authcheck()): ?>
                                    id="secureCheckoutLink"
                                    data-base-url="<?php echo e(route('front.checkout', ['id' => $getproductdetails->id])); ?>"
                                <?php endif; ?>
                                class="btn checkout-btn-premium text-white w-100 py-3 fw-bold rounded-4 shadow d-flex align-items-center justify-content-center gap-3">
                                <span class="text-uppercase tracking-wider">Secure Checkout Now</span>
                                <i class="fa fa-arrow-right small"></i>
                            </a>
                            <div class="text-center mt-3 d-flex align-items-center justify-content-center gap-2 text-muted x-small">
                                <i class="fa fa-shield-halved text-success"></i>
                                <span>30-Day Money Back Guarantee</span>
                            </div>
                        </div>

                        <!-- Complimentary Gift Box -->
                        <!-- <div class="gift-banner rounded-4 p-4 mb-5 border-start border-4 border-success shadow-sm" style="background: linear-gradient(to right, #f0fdf4, #ffffff);">
                            <div class="d-flex gap-4 align-items-center">
                                <div class="gift-visual position-relative">
                                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                        <i class="fa fa-gift fs-1 text-success pulse"></i>
                                    </div>
                                </div>
                                <div class="gift-content">
                                    <h6 class="fw-bold text-success mb-1">Exclusive Bonus Gift!</h6>
                                    <p class="small text-dark-emphasis mb-0 lh-base">
                                        Receive a <strong>5 Mukhi Rudraksha</strong> & a <strong>Divine Energy Pen</strong> absolutely <strong>FREE</strong> with this order today.
                                    </p>
                                </div>
                            </div>
                        </div> -->

                        <!-- Trust Badge Grid -->
                        <div class="trust-card p-4 mb-5">
                            <div class="row g-4">
                                <div class="col-6 col-md-3">
                                    <div class="text-center h-100">
                                        <div class="trust-icon-box mx-auto"><i class="fa fa-truck-fast text-warning fs-5"></i></div>
                                        <div class="fw-bold x-small text-white mb-1">FREE SHIPPING</div>
                                        <div class="text-white-50 x-small" style="font-size: 8px;">Across all products</div>
                                    </div>
                                </div>
                                <!--<div class="col-6 col-md-3">-->
                                <!--    <div class="text-center h-100">-->
                                <!--        <div class="trust-icon-box mx-auto"><i class="fa fa-hand-holding-dollar text-warning fs-5"></i></div>-->
                                <!--        <div class="fw-bold x-small text-white mb-1">COD OPTION</div>-->
                                <!--        <div class="text-white-50 x-small" style="font-size: 8px;">Pay on delivery</div>-->
                                <!--    </div>-->
                                <!--</div>-->
                                <div class="col-6 col-md-3">
                                    <div class="text-center h-100">
                                        <div class="trust-icon-box mx-auto"><i class="fa fa-certificate text-warning fs-5"></i></div>
                                        <div class="fw-bold x-small text-white mb-1">PREPAID PERKS</div>
                                        <div class="text-white-50 x-small" style="font-size: 8px;">2 Bonus beads</div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="text-center h-100">
                                        <div class="trust-icon-box mx-auto"><i class="fa fa-clock-rotate-left text-warning fs-5"></i></div>
                                        <div class="fw-bold x-small text-white mb-1">4-6 DAY DELIVERY</div>
                                        <div class="text-white-50 x-small" style="font-size: 8px;">Real-time tracking</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Promo Code & Payments -->
                        <div class="row g-4">
                            <!-- <div class="col-md-6">
                                <div class="p-3 rounded-4 border-dashed h-100 d-flex flex-column justify-content-center" style="background: #fafafa; border-color: var(--primary-purple) !important;">
                                    <span class="x-small fw-bold text-muted text-uppercase mb-2">Checkout Coupon</span>
                                    <div class="d-flex align-items-center justify-content-between">
                                        <span class="h5 fw-bold text-purp mb-0">NEW5</span>
                                        <span class="x-small text-muted">Get extra 5% off</span>
                                    </div>
                                </div>
                            </div> -->
                            <div class="col-md-6">
                                <div class="p-3 rounded-4 h-100 d-flex flex-column justify-content-center" style="background: #eff6ff;">
                                    <div class="d-flex align-items-center gap-2 mb-2">
                                        <i class="fa fa-circle-check text-primary x-small"></i>
                                        <span class="x-small fw-bold text-dark text-uppercase">Safe Payments</span>
                                    </div>
                                    <div class="payment-icons-list">
                                        <img src="https://t3.ftcdn.net/jpg/04/34/55/36/240_F_434553675_2KSgr0rwmWFe4XQaf4AG4Gbvgn31M4OE.jpg" width="500" alt="GPay">
                                        
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Metadata Tags -->
                        <!-- <div class="pt-4 mt-5 border-top d-flex flex-wrap gap-2">
                        <!--    <span class="text-muted x-small fw-bold text-uppercase me-2">Meta Tags:</span>-->
                        <!--    <?php $__currentLoopData = ['Handmade', 'Spiritual', 'Sanatory Tested']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>-->
                        <!--        <span class="badge bg-light text-muted fw-normal px-2 py-1 border"><?php echo e($tag); ?></span>-->
                        <!--    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>-->
                        <!--    <span class="badge bg-light text-muted fw-normal px-2 py-1 border"><?php echo e($getproductdetails->productCategory); ?></span>-->
                        <!--    <span class="ms-auto x-small text-muted">SKU: PD-<?php echo e($getproductdetails->id); ?></span>-->
                        <!--</div> -->
                    </div>
                </div>
            </div>

            <!-- Tabs Section -->
            <div class="tabs-area mt-1 bg-light border-top">
                <ul class="nav nav-tabs border-bottom-0" id="pdTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold text-purp border-bottom- purp px-4 py-3" id="details-tab" data-toggle="tab" data-target="#details" type="button" role="tab" style="border:none !important">Product Details</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold text-muted px-4 py-3" id="revs-tab" data-toggle="tab" data-target="#revs" type="button" role="tab" style="border:none !important">Product Review</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold text-muted px-4 py-3" id="comms-tab" data-toggle="tab" data-target="#comms" type="button" role="tab" style="border:none !important">Comments</button>
                    </li>
                </ul>
                <div class="tab-content px-4 py-3 bg-white" id="pdTabsContent">
                    <div class="tab-pane fade show active" id="details" role="tabpanel">
                        <div class="row text-center text-md-start">
                            <div class="col-md-4 mb-3 mb-md-0">
                                <span class="text-muted small d-block mb-1">Color</span>
                                <span class="fw-bold text-dark"><?php echo e($getproductdetails->product_color ?: 'N/A'); ?></span>
                            </div>
                            <div class="col-md-4 mb-3 mb-md-0 d-flex justify-content-md-center">
                                <div>
                                    <span class="text-muted small d-block mb-1 text-md-center">Size</span>
                                    <span class="fw-bold text-dark text-md-center d-block"><?php echo e($getproductdetails->product_size ?: 'N/A'); ?></span>
                                </div>
                            </div>
                            <div class="col-md-4 d-flex justify-content-md-end">
                                <div>
                                    <span class="text-muted small d-block mb-1 text-md-end">Weight</span>
                                    <span class="fw-bold text-dark text-md-end d-block"><?php echo e($getproductdetails->product_weight ?: 'N/A'); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="revs" role="tabpanel">
                         <?php if(count($productReview) > 0): ?>
                            <?php $__currentLoopData = $productReview; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="review-item border-bottom py-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span class="fw-bold"><?php echo e($review->userName); ?></span>
                                        <div class="text-warning small">
                                            <?php for($i=0; $i<$review->rating; $i++): ?> <i class="fa fa-star"></i> <?php endfor; ?>
                                        </div>
                                    </div>
                                    <p class="text-muted small mb-0"><?php echo e($review->review); ?></p>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <p class="text-muted py-3 text-center mb-0">No reviews yet.</p>
                        <?php endif; ?>
                    </div>
                    <div class="tab-pane fade" id="comms" role="tabpanel">
                         <p class="text-muted py-3 text-center mb-0">No comments yet.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        <?php if(count($productfaq) > 0): ?>
        <div class="faq-area mt-5 pt-4">
            <h4 class="fw-bold text-dark mb-4 text-center">Frequently Asked Questions</h4>
            <div class="accordion accordion-flush bg-white rounded-4 shadow-sm border overflow-hidden" id="faqAccordion">
                <?php $__currentLoopData = $productfaq; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faqItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button <?php echo e($index > 0 ? 'collapsed' : ''); ?> fw-bold px-4 shadow-none" type="button" data-toggle="collapse" data-target="#faq-<?php echo e($index); ?>">
                                <?php echo e($faqItem->question); ?>

                            </button>
                        </h2>
                        <div id="faq-<?php echo e($index); ?>" class="accordion-collapse collapse <?php echo e($index == 0 ? 'show' : ''); ?>" data-parent="#faqAccordion">
                            <div class="accordion-body px-4 py-3 text-secondary small lh-lg">
                                <?php echo e($faqItem->answer); ?>

                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Modern Product Carousel (Replacing Recent Products) -->
        <?php if(count($productlist) > 0): ?>
        <section class="ib-product-section mt-5 border-top pt-5" data-aos="fade-up">
            <div class="ib-product-header">
                <h2 class="ib-product-title">Recent <span>Products</span></h2>
                
            </div>

            <div class="owl-carousel owl-theme ib-products-carousel">
                <?php $__currentLoopData = $productlist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $products): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="item">
                        <div class="ib-product-card">
                            <div class="ib-product-img-wrapper">
                                <img class="ib-product-img" src="<?php echo e(full_asset_path($products->productImage)); ?>" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="<?php echo e($products->name); ?>">
                            </div>
                            <div class="ib-product-content">
                                <h3 class="ib-product-name text-truncate"><?php echo e($products->name); ?></h3>
                                <div class="ib-product-price">
                                    <?php
                                        $deals = $products->quantity_deals;
                                        if (is_string($deals)) {
                                            $deals = json_decode($deals, true) ?? [];
                                        }
                                        $deal1 = collect($deals)->first(function($d) { return (int)($d['quantity'] ?? 0) === 1; });
                                        $discount = $deal1 ? (float)$deal1['discount'] : 0;
                                        $originalAmount = $products->amount;
                                    ?>

                                    <?php if($discount > 0): ?>
                                        <span class="ib-price-original" style="text-decoration: line-through; color: #999; font-size: 0.85em; margin-right: 8px;">
                                            <?php if($walletType == 'coin'): ?>
                                                <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="12" class="mb-1">
                                            <?php else: ?>
                                                <?php echo e($currency['value']); ?>

                                            <?php endif; ?>
                                            <?php echo e(number_format($originalAmount, 2)); ?>

                                        </span>
                                        <span class="ib-price-discounted">
                                            <?php if($walletType == 'coin'): ?>
                                                <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15" class="mb-1">
                                            <?php else: ?>
                                                <?php echo e($currency['value']); ?>

                                            <?php endif; ?>
                                            <?php echo e(number_format($originalAmount * (1 - $discount/100), 2)); ?>

                                        </span>
                                    <?php else: ?>
                                        <?php if($walletType == 'coin'): ?>
                                            <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15" class="mb-1">
                                        <?php else: ?>
                                            <?php echo e($currency['value']); ?>

                                        <?php endif; ?>
                                        <?php echo e(number_format($originalAmount, 2)); ?>

                                    <?php endif; ?>
                                </div>
                                <div class="ib-product-meta">
                                    <div class="ib-stars">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star-half-alt"></i>
                                        <span class="ib-review-count">(2)</span>
                                    </div>
                                    <div class="ib-comments">
                                        0 Comments
                                    </div>
                                </div>
                                <div class="ib-product-footer mt-auto">
                                    <a href="<?php echo e(route('front.getproductDetails', ['slug' => $products->slug])); ?>" class="ib-btn-buy">BUY NOW</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <div class="text-center mt-5">
                <a href="<?php echo e(route('front.getproducts')); ?>" class="btn px-5 py-2 rounded-pill" style="border: 2px solid var(--primary-purple); color: var(--primary-purple); font-weight: 700;">See All Products</a>
            </div>
        </section>
        <?php endif; ?>
    </div>
</div>

<style>a
.product-details-container {
    background: linear-gradient(
        to right,
        rgba(164, 145, 199, 0.85) 5%,
        rgba(187, 177, 206, 0.7) 10%,
        rgba(187, 177, 206, 0.5) 30%,
        #ffffff 50%,
        #ffffff 100%
    );
}
    
    .hover-white:hover { color: #ffffff !important; }
    .shadow-sm-text { text-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .transition-all { transition: all 0.3s ease; }

    .text-purp { color: var(--primary-purple); }
    .bg-purp { background-color: var(--primary-purple); }
    .bg-purp-light { background-color: rgba(111, 66, 193, 0.1); }
    .btn-purp { background-color: var(--primary-purple); color: #fff; border: 1px solid var(--primary-purple); }
    .btn-purp:hover { background-color: #5a32a3; color: #fff; }
    .btn-outline-purp { color: var(--primary-purple); border: 2px solid var(--primary-purple); }
    .btn-outline-purp:hover { background-color: var(--primary-purple); color: #fff; }
    
    .nav-tabs .nav-link.active { border-bottom: 3px solid var(--primary-purple) !important; color: var(--primary-purple) !important; background: transparent !important; }
    
    .main-p-card { border-color: var(--primary-purple) !important;border-radius: 10px; }
    .thumb-item.active { border-color: var(--primary-purple) !important; border-width: 2px !important; }
    .thumb-item:hover { border-color: var(--primary-purple) !important; }

    .pd-details-page { background: #fdfdfd; }
    
    .qty-control { border-color: #ddd !important; }
    .qty-control .btn:hover { background-color: rgba(111, 66, 193, 0.2); }

    .origin-info strong { color: #333; }
    
    .product-item:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }

    .water-test { color: #8e1a1a !important; } /* Matching the reddish color in reference for Water test passed if needed, but primary purple requested */
    .text-purp { color: #8e1a1a !important; } /* Wait, the user image has a dark reddish color for the Add to Cart and INR. I will keep it consistent with the image's "vibe" but allow the primary-purple to dominate if specified. Actually, I'll use the primary purple for the buttons. */
    
    /* Overriding for user's primary purple request */
    .text-purp { color: var(--primary-purple) !important; }
    .btn-purp { background-color: #991b1b !important; border-color: #991b1b !important; } /* The image shows a dark red for "Add to cart". If user wants "exactly like image", I should use that color, but they also said "with var(--primary-purple) theme". I'll use purple for buttons. */
    .btn-purp { background-color: var(--primary-purple) !important; border-color: var(--primary-purple) !important; }
    
    /* Accordion active state */
    .accordion-button:not(.collapsed) { background-color: rgba(111, 66, 193, 0.05); color: var(--primary-purple); }

    /* ============================= */
/* MOBILE DESIGN LIKE IMAGE */
/* ============================= */

@media (max-width: 991px) {

    /* Card spacing */
    .main-p-card {
        border-radius: 14px;
        overflow: hidden;
        margin: 10px;
    }

    /* Image section */
    .pd-media-col {
        width: 100%;
    }

    .main-img-box {
        min-height: auto !important;
        padding: 10px;
    }

    .main-img-box img {
        max-height: 260px !important;
        border-radius: 12px;
    }

    /* Thumbnail scroll */
    .thumb-list {
        display: flex;
        overflow-x: auto;
        gap: 8px;
        padding-bottom: 5px;
    }

    .thumb-list::-webkit-scrollbar {
        display: none;
    }

    .thumb-item {
        min-width: 60px;
    }

    /* Info section */
    .pd-info-col {
        border-left: none !important;
        border-top: none !important;
        padding: 15px !important;
    }

    /* Title */
    .pd-info-col h1 {
        font-size: 20px !important;
        font-weight: 700;
        margin-bottom: 10px;
    }

    /* Badges (Cashback / Growth) */
    .pd-info-col .badge {
        font-size: 12px;
        padding: 6px 10px;
        border-radius: 8px;
    }

    /* Price section */
    .checkout-area {
        background: #f5f5f5;
        padding: 12px;
        border-radius: 12px;
    }

    .checkout-area .btn {
        border-radius: 10px;
        font-size: 14px;
    }

    /* Deals grid -> horizontal scroll */
    .deals-section .row {
        display: flex;
        overflow-x: auto;
        flex-wrap: nowrap;
        gap: 10px;
    }

    .deals-section .col-md-4 {
        min-width: 160px;
        flex: 0 0 auto;
    }

    /* Trust section compact */
    .trust-card {
        border-radius: 12px;
        padding: 12px !important;
    }

    .trust-card .col-6 {
        padding: 5px;
    }

    .trust-icon-box {
        width: 36px;
        height: 36px;
    }

    /* Tabs */
    .nav-tabs {
        overflow-x: auto;
        flex-wrap: nowrap;
    }

    .nav-tabs .nav-link {
        white-space: nowrap;
        font-size: 13px;
        padding: 10px;
    }

    /* Reduce spacing */
    .p-4, .p-lg-5 {
        padding: 12px !important;
    }

    /* Carousel cards */
    .ib-product-card {
        border-radius: 10px;
    }

    .ib-product-img {
        max-height: 120px;
    }

    .ib-product-name {
        font-size: 13px !important;
    }

    .ib-btn-buy {
        padding: 10px;
        font-size: 12px;
    }
}
    .ib-product-section { padding: 60px 0; }
    .ib-product-header { text-align: center; margin-bottom: 40px; position: relative; }
    .ib-product-title { font-size: 32px; font-weight: 800; color: #222; margin-bottom: 5px; }
    .ib-product-title span { color: var(--primary-purple); }
    .ib-product-subtitle { color: #666; font-size: 14px; letter-spacing: 0.5px; }
    
    .ib-products-carousel .owl-nav { display: block !important; }
    .ib-products-carousel .owl-nav button {
        position: absolute; top: 50%; transform: translateY(-50%);
        width: 40px; height: 40px; background: #fff !important;
        border: 1px solid #eee !important; border-radius: 50% !important;
        color: var(--primary-purple) !important; font-size: 18px !important;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05); transition: all 0.3s;
        display: flex !important; align-items: center; justify-content: center;
    }
    .ib-products-carousel .owl-nav button:hover { background: var(--primary-purple) !important; color: #fff !important; }
    .ib-products-carousel .owl-nav .owl-prev { left: -20px; }
    .ib-products-carousel .owl-nav .owl-next { right: -20px; }
    .ib-products-carousel .owl-stage { display: flex; align-items: stretch; }
    .ib-products-carousel .owl-item { display: flex; }
    .ib-products-carousel .item { width: 100%; display: flex; justify-content: center;padding:20px; }

    .ib-product-card {
        background: #fff; border: 1px solid #e2d9f3; border-radius: 12px;
        overflow: hidden; transition: all 0.3s ease; height: 100%; width: 100%;
        display: flex; flex-direction: column; margin: 10px 0;
    }
    .ib-product-card:hover { box-shadow: 0 10px 25px rgba(111, 66, 193, 0.1); border-color: var(--primary-purple); }
    .ib-product-img-wrapper { 
        background: #fff; display: flex; 
        align-items: center; justify-content: center; 
    }
    .ib-product-img { max-width: 100%; max-height: 140px; object-fit: cover; transition: transform 0.5s ease; border-radius: 8px; }
    .ib-product-card:hover .ib-product-img { transform: scale(1.05); }
    
    .ib-product-content { padding: 15px; text-align: left; flex-grow: 1; display: flex; flex-direction: column; }
    .ib-product-name { font-size: 16px; font-weight: 700; color: #222; margin-bottom: 5px; line-height: 1.3; }
    .ib-product-price { font-size: 18px; font-weight: 700; color: #6f42c1; margin-bottom: 10px; }
    
    .ib-product-meta { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
    .ib-stars { color: #ffbc00; font-size: 14px; display: flex; align-items: center; gap: 2px; }
    .ib-review-count { color: #999; font-size: 12px; margin-left: 5px; }
    .ib-comments { color: #444; font-size: 12px; font-weight: 500; }

    .ib-btn-buy {
        background: #6f42c1; color: #fff !important; border: none;
        border-radius: 8px; width: 100%; padding: 12px; font-weight: 800;
        text-transform: uppercase; font-size: 13px; letter-spacing: 0.5px;
        transition: all 0.2s; display: block; text-align: center;
    }
    .ib-btn-buy:hover { background: #5a32a3; box-shadow: 0 4px 12px rgba(111, 66, 193, 0.3); text-decoration: none; }
    
    @media(max-width:991px){
        

.ib-product-content {
    width:100%;
}

        .ib-product-name { font-size: 14px !important; font-weight: 700; color: #222; margin-bottom: 5px; line-height: 1.3;max-width:100%; }
    }
    /* Read More Styles */
    .collapsed-content {
        max-height: 250px;
        overflow: hidden;
        transition: max-height 0.5s ease;
        position: relative;
    }
    .expanded-content {
        max-height: none !important;
    }
    .read-more-overlay {
        position: absolute;
        bottom: 30px;
        left: 0;
        width: 100%;
        height: 60px;
        background: linear-gradient(to bottom, transparent, #fff);
        pointer-events: none;
        transition: opacity 0.3s;
    }
    .expanded-content + #read-more-wrapper .read-more-overlay {
        opacity: 0;
    }
    .expanded-content + #read-more-wrapper #read-more-btn i {
        transform: rotate(180deg);
    }
</style>

<?php if(authcheck()): ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkoutLink = document.getElementById('secureCheckoutLink');
        if (!checkoutLink) {
            return;
        }

        const dealInputs = document.querySelectorAll('input[name="product_deal"]');

        function updateCheckoutLink() {
            const selectedDeal = document.querySelector('input[name="product_deal"]:checked');
            const quantity = selectedDeal ? selectedDeal.value : 1;
            checkoutLink.href = `${checkoutLink.dataset.baseUrl}?quantity=${quantity}`;
        }

        dealInputs.forEach((input) => {
            input.addEventListener('change', updateCheckoutLink);
        });

        updateCheckoutLink();
    });
</script>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    function updatePDQty(val) {
        let input = document.getElementById('pd-qty');
        let current = parseInt(input.value) || 1;
        let final = current + val;
        if (final < 1) final = 1;
        input.value = final;
    }

    function changePDImage(src, el) {
        document.getElementById('pd-main-img').src = src;
        document.querySelectorAll('.thumb-item').forEach(i => i.classList.remove('active'));
        el.classList.add('active');
    }

    $(document).ready(function() {
        $(".ib-products-carousel").owlCarousel({
            loop: true,
            margin: 20,
            nav: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 5000,
            navText: ["<i class='fa fa-chevron-left'></i>", "<i class='fa fa-chevron-right'></i>"],
            responsive: {
                0: { items: 1 },
                576: { items: 2 },
                768: { items: 3 },
                1200: { items: 4 }
            }
        });
        
        // Read More Logic
        const contentArea = document.getElementById('product-content-area');
        const readMoreWrapper = document.getElementById('read-more-wrapper');
        const readMoreBtn = document.getElementById('read-more-btn');
        
        if (contentArea) {
            const textContent = contentArea.innerText || contentArea.textContent;
            const wordCount = textContent.trim().split(/\s+/).length;
            
            if (wordCount > 100) {
                readMoreWrapper.classList.remove('d-none');
                
                readMoreBtn.addEventListener('click', function() {
                    contentArea.classList.toggle('expanded-content');
                    const isExpanded = contentArea.classList.contains('expanded-content');
                    readMoreBtn.innerHTML = isExpanded ? 
                        `SHOW LESS <i class="fa fa-chevron-up ms-1" style="font-size: 10px;"></i>` : 
                        `READ MORE <i class="fa fa-chevron-down ms-1" style="font-size: 10px;"></i>`;
                });
            } else {
                contentArea.classList.remove('collapsed-content');
            }
        }
    });
</script>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/product-details.blade.php ENDPATH**/ ?>