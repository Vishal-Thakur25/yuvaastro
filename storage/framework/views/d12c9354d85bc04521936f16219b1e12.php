
<?php $__env->startSection('content'); ?>

<div class="max-w-7xl mx-auto pb-5 ">
  <div class="container">

    <!-- Section Title -->
    <div class="text-center mb-4 mt-4">
      <h2 class="display-6 fw-bold text-decoration-underline">Products</h2>
      <p class="mt-3">
        See new products and how <?php echo e(ucfirst($appname)); ?> helped them find their path to happiness!
      </p>
    </div>

    <!-- Category Slider -->
    <div class="category-wrapper mb-4 mt-2">
      <div class="category-slider">
        <a href="<?php echo e(route('front.getproducts', ['productCategoryId' => 0])); ?>" 
           class="category-item <?php echo e($productCategoryId == 0 ? 'active' : ''); ?>">
          <div class="category-icon-box">
             <i class="fa fa-th-large"></i>
          </div>
          <span>All</span>
        </a>
        <?php $__currentLoopData = $getproductCategory['recordList']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <a href="<?php echo e(route('front.getproducts', ['productCategoryId' => $category['id']])); ?>" 
             class="category-item <?php echo e($productCategoryId == $category['id'] ? 'active' : ''); ?>">
            <div class="category-icon-box">
               <img src="<?php echo e(full_asset_path($category['categoryImage'])); ?>" alt="<?php echo e($category['name']); ?>" onerror="this.src='/build/assets/images/person.png'">
            </div>
            <span><?php echo e($category['name']); ?></span>
          </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>

    <!-- Subcategory Pills -->
    <?php if(count($subCategories) > 0): ?>
    <div class="subcategory-wrapper mb-4">
      <div class="subcategory-list">
        <?php $__currentLoopData = $subCategories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subcat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <a href="<?php echo e(route('front.getproducts', ['productCategoryId' => $productCategoryId, 'productSubCategoryId' => $subcat->id])); ?>" 
             class="subcategory-pill <?php echo e($productSubCategoryId == $subcat->id ? 'active' : ''); ?>">
             <?php echo e($subcat->name); ?>

          </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Products Grid -->
    <div class="row row-cols-2 row-cols-md-4 row-cols-lg-4 g-4 mt-4">
      <?php if(count($productlist) > 0): ?>
        <?php
          $colors = ['fuchsia', 'slate', 'purple', 'lime', 'rose', 'green', 'sky'];
        ?>
        <?php $__currentLoopData = $productlist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $products): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="col mb-4" data-aos="fade-up">
            <div class="ib-product-card">
              <a href="<?php echo e(route('front.getproductDetails', ['slug' => $products->slug])); ?>" class="text-decoration-none">
                <div class="ib-product-img-wrapper">
                  <img
                    class="ib-product-img"
                    src="<?php echo e(full_asset_path($products->productImage)); ?>"
                    onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                    alt="<?php echo e($products->name); ?>"
                  />
                  <h3 class="ib-product-name"><?php echo e($products->name); ?></h3>
                </div>
              </a>
              <div class="ib-product-content">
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
                  <a href="<?php echo e(route('front.getproductDetails', ['slug' => $products->slug])); ?>" class="ib-btn-buy">
                    <span class="ib-btn-buy-desktop">BUY NOW</span>
                    <span class="ib-btn-buy-mobile"><i class="fa fa-shopping-bag mr-1"></i>Add</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<style>
    .category-wrapper {
        overflow-x: auto;
        white-space: nowrap;
        -ms-overflow-style: none;
        scrollbar-width: none;
        padding-bottom: 10px;
    }
    .category-wrapper::-webkit-scrollbar { display: none; }
    
    .category-slider {
        display: flex;
        gap: 20px;
        padding: 5px 2px;
    }
    
    .category-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-decoration: none !important;
        color: #555;
        transition: all 0.3s ease;
        min-width: 80px;
    }
    
    .category-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 8px;
        border: 2px solid transparent;
        transition: all 0.3s ease;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    
    .category-icon-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .category-icon-box i {
        font-size: 24px;
        color: #6f42c1;
    }
    
    .category-item span {
        font-size: 13px;
        font-weight: 600;
        text-align: center;
    }
    
    .category-item.active .category-icon-box {
        border-color: #6f42c1;
        background: #fff;
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(111, 66, 193, 0.2);
    }
    
    .category-item.active span {
        color: #6f42c1;
    }
    
    /* Subcategory Styles */
    .subcategory-wrapper {
        overflow-x: auto;
        white-space: nowrap;
        scrollbar-width: none;
        -ms-overflow-style: none;
        padding: 5px 0;
    }
    .subcategory-wrapper::-webkit-scrollbar { display: none; }
    
    .subcategory-list {
        display: flex;
        gap: 12px;
    }
    
    .subcategory-pill {
        padding: 8px 18px;
        background: #f1f3f5;
        color: #495057;
        border-radius: 50px;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none !important;
        transition: all 0.2s ease;
        border: 1px solid #e9ecef;
    }
    
    .subcategory-pill:hover {
        background: #e9ecef;
        color: #212529;
    }
    
    .subcategory-pill.active {
        background: #6f42c1;
        color: #fff;
        border-color: #6f42c1;
        box-shadow: 0 4px 10px rgba(111, 66, 193, 0.2);
    }

    .ib-product-card {
        background: #fff; border: 1px solid #e2d9f3; border-radius: 12px;
        overflow: hidden; transition: all 0.3s ease; height: 100%; width: 100%;
        display: flex; flex-direction: column; 
    }
    .ib-product-card:hover { box-shadow: 0 10px 25px rgba(111, 66, 193, 0.1); border-color: var(--primary-purple); }
    .ib-product-img-wrapper { 
        padding: 0; background: #fff; width: 100%; height: auto; 
        overflow: hidden; position: relative;
    }
    .ib-product-img { width: 100%; height: auto; object-fit: containe; transition: transform 0.5s ease; }
    .ib-product-card:hover .ib-product-img { transform: scale(1.05); }
    
    .ib-product-content { padding: 15px; text-align: left; flex-grow: 1; display: flex; flex-direction: column; }
    .ib-product-name { 
        font-size: 16px; font-weight: 700; color: #222; 
        padding: 10px 15px 0px 15px; margin-bottom: 5px; line-height: 1.3;
        display: block; width: 100%; position: static;
    }
    .ib-product-price { font-size: 18px; font-weight: 700; color: #6f42c1; margin-bottom: 10px; padding: 0 15px; }
    
    .ib-product-meta { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding: 0 15px; }
    .ib-stars { color: #ffbc00; font-size: 14px; display: flex; align-items: center; gap: 2px; }
    .ib-review-count { color: #999; font-size: 12px; margin-left: 5px; }
    .ib-comments { color: #444; font-size: 12px; font-weight: 500; }

    .ib-btn-buy {
        background: #6f42c1; color: #fff !important; border: none;
        border-radius: 8px; width: 100%; padding: 12px; font-weight: 800;
        text-transform: uppercase; font-size: 13px; letter-spacing: 0.5px;
        transition: all 0.2s; display: block; text-align: center;
    }
    .ib-btn-buy-mobile { display: none; }
    .ib-btn-buy:hover { background: #5a32a3; box-shadow: 0 4px 12px rgba(111, 66, 193, 0.3); text-decoration: none; }

    @media (max-width: 576px) {
        .ib-product-img-wrapper { min-height: 160px; }
        .ib-product-name { font-size: 14px; }
        .ib-product-price { font-size: 16px; }
        .ib-btn-buy { padding: 10px; font-size: 11px; }
    }

    @media (max-width: 991.98px) {
        .ib-product-card {
            border: 0;
            /*border-radius: 22px;*/
            box-shadow: 0 10px 32px rgba(34, 24, 64, 0.08);
        }

        .ib-product-img-wrapper {
            padding: 0;
            height: auto;
            min-height: auto;
            align-items: stretch;
            position: relative;
            overflow: hidden;
        }

        .ib-product-img {
            width: 100%;
            height: auto;
            max-width: none;
            max-height: none;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 0;
            background: #f8f4ee;
        }

        .ib-product-name {
            grid-column: 1 / -1;
            grid-row: 1;
            font-size: 11px !important;
            font-weight: 700;
            line-height: 1.3;
            color: #fff !important;
            padding: 6px 10px;
            background: rgba(0, 0, 0, 0.7);
            margin-bottom: 0;
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .ib-product-content {
            padding: 10px 0 12px;
            display: grid;
            grid-template-columns: 1fr auto;
            /*row-gap: 4px;*/
            align-items: start;
        }

        .ib-product-price {
            grid-column: 1;
            grid-row: 2;
            align-self: end;
            margin-bottom: 2px;
            font-size: 10px !important;
            font-weight: 800;
            color: #13100e;
            display: flex;
            align-items: center;
            gap: 2px;
        }

        .ib-product-meta {
            grid-column: 1;
            grid-row: 3;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 0;
            gap: 4px;
            padding: 0;
        }

        .ib-stars {
            color: #ffbf3f;
            font-size: 8px;
            gap: 1px;
        }

        .ib-review-count {
            color: #5f5851;
            font-size: 8px;
            margin-left: 3px;
        }

        .ib-comments {
            display: none;
        }

        .ib-product-footer {
            grid-column: 2;
            grid-row: 2 / span 2;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            align-self: center;
            margin-top: 0 !important;
        }

        .ib-btn-buy {
         
        /* width: auto; */
        /* min-width: 70px; */
        padding: 8px 12px;
        border-radius: 7px;
        background: #111;
        margin-right: 4px;
        font-size: 9px;
        letter-spacing: 0;
        text-transform: none;
        box-shadow: none;
        }

        .ib-btn-buy:hover {
            background: #111;
            box-shadow: none;
        }

        .ib-btn-buy-desktop { display: none; }
        .ib-btn-buy-mobile {
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .ib-product-price {
           grid-column: 1;
        align-self: center;
        margin-bottom: 0;
        font-size: 10px !important;
        font-weight: 800;
        color: #13100e;
        display: flex;
        align-items: center;
        gap: 2px;
        }

        .ib-product-footer {
            grid-column: 2;
            align-self: center;
            margin-top: 0 !important;
        }
    }
</style>


    <!-- Pagination Controls -->
<div class="mt-8 d-flex justify-content-center pt-5 pb-5">
    <?php echo e($productlist->appends(request()->query())->links()); ?>

</div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
    <script>
    function onFilterProductCategoryList() {
        var productCategoryId = $('#psychicCategories').val();
        var url = new URL(window.location.href);
        url.searchParams.set('productCategoryId', productCategoryId);
        window.location.href = url.toString();
    }
    </script>

    <?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/products.blade.php ENDPATH**/ ?>