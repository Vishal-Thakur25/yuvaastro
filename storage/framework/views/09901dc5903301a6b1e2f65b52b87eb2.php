

<?php $__env->startSection('subhead'); ?>
    <title>Edit Product</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
    <div class="grid grid-cols-11 gap-x-6 mt-5 pb-20">
        <div class="intro-y col-span-12 2xl:col-span-12">
            <div class="intro-y box">
                <div
                    class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                    <h2 class="font-medium text-base mr-auto">Edit Product</h2>
                </div>
                <form action="<?php echo e(route('editProductApi')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div id="input" class="p-5">
                        <div class="preview">
                            <!-- Name and Amount Fields (each occupying col-span-6) -->
                            <div class="sm:grid grid-cols-12 gap-2">
                                <div class="col-span-6">
                                    <input type="hidden" name="field_id" id="field_id" class="form-control"
                                        value="<?php echo e($product['id']); ?>">
                                    <label for="name" class="form-label">Name</label>
                                    <input id="name" name="name" type="text" class="form-control"
                                        placeholder="Name" value="<?php echo e($product['name']); ?>" required
                                        onkeypress="return Validate(event);">
                                </div>
                                <div class="col-span-6">
                                    <label for="productCategoryId" class="form-label">Product Category</label>
                                    <select class="form-control" id="productCategoryId" name="productCategoryId" onchange="fetchSubCategories(this.value)">
                                        <option disabled selected value="">--Select Category--</option>
                                        <?php $__currentLoopData = $result; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($category['id']); ?>"
                                                <?php echo e($product->productCategoryId == $category['id'] ? 'selected' : ''); ?>>
                                                <?php echo e($category['name']); ?>

                                            </option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>
                                </div>
                            </div>

                            <div class="sm:grid grid-cols-12 gap-2 mt-3">
                                <div class="col-span-12">
                                    <label for="productSubCategoryId" class="form-label">Product Sub Category</label>
                                    <select class="form-control" id="productSubCategoryId" name="productSubCategoryId">
                                        <option value="">--Select Sub Category--</option>
                                    </select>
                                </div>
                            </div>

                            <div class="sm:grid grid-cols-12 gap-2 mt-3">
                                <div class="col-span-4">
                                    <label for="product_color" class="form-label">Color</label>
                                    <input type="text" id="product_color" name="product_color" class="form-control"
                                        placeholder="e.g. Brown" value="<?php echo e($product['product_color'] ?? ''); ?>">
                                </div>
                                <div class="col-span-4">
                                    <label for="product_size" class="form-label">Size</label>
                                    <input type="text" id="product_size" name="product_size" class="form-control"
                                        placeholder="e.g. 20-25 mm" value="<?php echo e($product['product_size'] ?? ''); ?>">
                                </div>
                                <div class="col-span-4">
                                    <label for="product_weight" class="form-label">Weight</label>
                                    <input type="text" id="product_weight" name="product_weight" class="form-control"
                                        placeholder="e.g. 4-10 gms" value="<?php echo e($product['product_weight'] ?? ''); ?>">
                                </div>
                            </div>

                            <!-- Product Category and USD Amount Fields (each occupying col-span-6) -->
                            <div class="sm:grid grid-cols-12 gap-2 mt-3">

                                <div class="col-span-6">
                                    <label for="amount" class="form-label">Amount (INR)</label>
                                    <input type="text" id="amount" name="amount" class="form-control"
                                        placeholder="Amount" value="<?php echo e($product['amount']); ?>" required
                                        onkeydown="numbersOnly(event)">
                                </div>

                                <div class="col-span-6">
                                    <label for="usd_amount" class="form-label">Amount (USD)</label>
                                    <input type="text" id="usd_amount" name="usd_amount" class="form-control"
                                        placeholder="USD Amount" value="<?php echo e($product['usd_amount'] ?? ''); ?>" required
                                        onkeydown="numbersOnly(event)">
                                </div>
                            </div>

                            <div class="mt-3">
                                <label for="features" class="form-label">Features</label>
                                <textarea id="features" class="form-control" name="features" placeholder="Features"
                                    minlength="10" required><?php echo e($product['features']); ?></textarea>
                            </div>

                            <!-- Product Image Upload -->
                            <div class="sm:grid grid-cols-3 gap-4 mt-3">
                                <div>
                                    <label for="productImage" class="form-label">Product Image 1 (Main)</label>
                                    <img id="thumb" width="150px" src="<?php echo e(full_asset_path($product['productImage'])); ?>" alt="Product image"
                                        onerror="this.style.display='none'; shadow-none" class="mb-2" />
                                    <input type="file" class="mt-2" name="productImage" id="productImage"
                                        onchange="preview('thumb', event)" accept="image/*">
                                </div>
                                <div>
                                    <label for="productImage2" class="form-label">Product Image 2</label>
                                    <img id="thumb2" width="150px" src="<?php echo e(full_asset_path($product['productImage2'])); ?>" alt="Product image 2"
                                        onerror="this.style.display='none';" class="mb-2" />
                                    <input type="file" class="mt-2" name="productImage2" id="productImage2"
                                        onchange="preview('thumb2', event)" accept="image/*">
                                </div>
                                <div>
                                    <label for="productImage3" class="form-label">Product Image 3</label>
                                    <img id="thumb3" width="150px" src="<?php echo e(full_asset_path($product['productImage3'])); ?>" alt="Product image 3"
                                        onerror="this.style.display='none';" class="mb-2" />
                                    <input type="file" class="mt-2" name="productImage3" id="productImage3"
                                        onchange="preview('thumb3', event)" accept="image/*">
                                </div>
                            </div>



                             <!-- Product Quantity Deals Section -->
                        <div class="mt-8 pt-5 border-t">
                            <h3 class="font-medium text-base mb-4">Quantity Deals</h3>
                            <div id="deals-container">
                                <?php
                                    $deals = $product->quantity_deals ?? [];
                                    if (is_string($deals)) {
                                        $deals = json_decode($deals, true) ?? [];
                                    }
                                    $deals = is_array($deals) ? $deals : [];
                                ?>
                                <?php $__currentLoopData = $deals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $deal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="deal-item mb-4 p-4 border rounded relative bg-slate-50">
                                    <div class="grid grid-cols-12 gap-4">
                                        <div class="col-span-3">
                                            <label class="form-label">Quantity</label>
                                            <input type="number" name="quantity_deals[<?php echo e($index); ?>][quantity]" 
                                                class="form-control" placeholder="Buy X items" 
                                                value="<?php echo e($deal['quantity'] ?? ''); ?>" required>
                                        </div>
                                        <div class="col-span-3">
                                            <label class="form-label">Discount %</label>
                                            <input type="number" name="quantity_deals[<?php echo e($index); ?>][discount]" 
                                                class="form-control" placeholder="Y % Off" 
                                                value="<?php echo e($deal['discount'] ?? ''); ?>" required step="0.01">
                                        </div>
                                        <div class="col-span-4 flex items-center mt-5">
                                            <div class="form-check">
                                                <input id="popular-<?php echo e($index); ?>" class="form-check-input" type="checkbox" name="quantity_deals[<?php echo e($index); ?>][is_popular]" value="1" <?php echo e(!empty($deal['is_popular']) ? 'checked' : ''); ?>>
                                                <label class="form-check-label" for="popular-<?php echo e($index); ?>">Mark as "Top Choice"</label>
                                            </div>
                                        </div>
                                        <div class="col-span-2 flex items-end justify-end">
                                            <button type="button" class="btn btn-danger btn-sm remove-deal-btn">
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <button type="button" id="add-deal-btn" class="btn btn-outline-primary btn-sm mt-2">
                                + Add New Deal
                            </button>
                        </div>

                             <!-- Product FAQs Section -->
                        <div class="mt-8 pt-5 border-t">
                            <h3 class="font-medium text-base mb-4">Product FAQs</h3>
                            <div id="faqs-container">
                                <?php $__currentLoopData = $product_faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="faq-item mb-3 p-3 border rounded">
                                    <input type="hidden" name="faqs[<?php echo e($index); ?>][id]" value="<?php echo e($faq->id); ?>">
                                    <div class="grid grid-cols-12 gap-2">
                                        <div class="col-span-12 sm:col-span-5">
                                            <label class="form-label">Question</label>
                                            <input type="text" name="faqs[<?php echo e($index); ?>][question]" 
                                                class="form-control" placeholder="Question" 
                                                value="<?php echo e($faq->question); ?>" required>
                                        </div>
                                        <div class="col-span-12 sm:col-span-5">
                                            <label class="form-label">Answer</label>
                                            <input type="text" name="faqs[<?php echo e($index); ?>][answer]" 
                                                class="form-control" placeholder="Answer" 
                                                value="<?php echo e($faq->answer); ?>" required>
                                        </div>
                                        <div class="col-span-12 sm:col-span-2 flex items-end">
                                            <button type="button" class="btn btn-danger remove-faq-btn w-full" 
                                                    data-faq-id="<?php echo e($faq->id); ?>">
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                            <button type="button" id="add-faq-btn" class="btn btn-outline-primary btn-sm mt-2">
                                + Add New FAQ
                            </button>
                        </div>

                            <!-- Save Button -->
                            <div class="mt-5 text-right">
                                <button type="submit" class="btn btn-primary shadow-md mr-2">Save</button>
                            </div>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script type="text/javascript">
        function preview(id, event) {
            var thumb = document.getElementById(id);
            thumb.style.display = "block";
            thumb.src = URL.createObjectURL(event.target.files[0]);
        }

        function Validate(event) {
            var regex = new RegExp("^[0-9-!@#$%&<>*?]");
            var key = String.fromCharCode(event.charCode ? event.which : event.charCode);
            if (regex.test(key)) {
                event.preventDefault();
                return false;
            }
        }

        function validateJavascript(event) {
            var regex = new RegExp("^[<>]");
            var key = String.fromCharCode(event.charCode ? event.which : event.charCode);
            if (regex.test(key)) {
                event.preventDefault();
                return false;
            }
        }

        function numbersOnly(e) {
            var keycode = e.keyCode;
            if ((keycode < 48 || keycode > 57) && (keycode < 96 || keycode > 105) && keycode !=
                9 && keycode != 8 && keycode != 37 && keycode != 38 && keycode != 39 && keycode != 40 && keycode != 46) {
                e.preventDefault();
            }
        }
        function fetchSubCategories(categoryId, selectedSubId = null) {
            if(!categoryId) return;
            
            jQuery.ajax({
                url: "<?php echo e(route('getSubCategories')); ?>",
                type: 'GET',
                data: { category_id: categoryId },
                success: function(data) {
                    let html = '<option value="">--Select Sub Category--</option>';
                    data.forEach(function(subcat) {
                        let selected = (selectedSubId && subcat.id == selectedSubId) ? 'selected' : '';
                        html += `<option value="${subcat.id}" ${selected}>${subcat.name}</option>`;
                    });
                    $('#productSubCategoryId').html(html);
                }
            });
        }

        <?php if($product->productCategoryId): ?>
            window.onload = function() {
                fetchSubCategories(<?php echo e($product->productCategoryId); ?>, <?php echo e($product->productSubCategoryId ?? 'null'); ?>);
            };
        <?php endif; ?>
    </script>
    <script>
      window.addEventListener('load', function() {
        if (typeof CKEDITOR !== 'undefined') {
            CKEDITOR.replace('features');
        }
      });
      document.addEventListener('DOMContentLoaded', function() {
    // FAQ removal already handled below

    // Add Deal functionality
    const dealsContainer = document.getElementById('deals-container');
    const addDealBtn = document.getElementById('add-deal-btn');
    let dealIndex = <?php echo e(count($deals)); ?>;

    addDealBtn.addEventListener('click', function() {
        const dealHtml = `
            <div class="deal-item mb-4 p-4 border rounded relative bg-slate-50">
                <div class="grid grid-cols-12 gap-4">
                    <div class="col-span-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity_deals[${dealIndex}][quantity]" 
                            class="form-control" placeholder="Buy X items" required>
                    </div>
                    <div class="col-span-3">
                        <label class="form-label">Discount %</label>
                        <input type="number" name="quantity_deals[${dealIndex}][discount]" 
                            class="form-control" placeholder="Y % Off" required step="0.01">
                    </div>
                    <div class="col-span-4 flex items-center mt-5">
                        <div class="form-check">
                            <input id="popular-${dealIndex}" class="form-check-input" type="checkbox" name="quantity_deals[${dealIndex}][is_popular]" value="1">
                            <label class="form-check-label" for="popular-${dealIndex}">Mark as "Top Choice"</label>
                        </div>
                    </div>
                    <div class="col-span-2 flex items-end justify-end">
                        <button type="button" class="btn btn-danger btn-sm remove-deal-btn">
                            Remove
                        </button>
                    </div>
                </div>
            </div>
        `;
        dealsContainer.insertAdjacentHTML('beforeend', dealHtml);
        dealIndex++;
    });

    // Add FAQ functionality
    const faqsContainer = document.getElementById('faqs-container');
    const addFaqBtn = document.getElementById('add-faq-btn');
    let faqIndex = <?php echo e(count($product_faqs)); ?>;

    addFaqBtn.addEventListener('click', function() {
        const faqHtml = `
            <div class="faq-item mb-3 p-3 border rounded bg-slate-50">
                <div class="grid grid-cols-12 gap-2">
                    <div class="col-span-12 sm:col-span-10">
                        <div class="grid grid-cols-12 gap-2">
                            <div class="col-span-6">
                                <label class="form-label">Question</label>
                                <input type="text" name="faqs[${faqIndex}][question]" class="form-control" placeholder="Question" required>
                            </div>
                            <div class="col-span-6">
                                <label class="form-label">Answer</label>
                                <input type="text" name="faqs[${faqIndex}][answer]" class="form-control" placeholder="Answer" required>
                            </div>
                        </div>
                    </div>
                    <div class="col-span-12 sm:col-span-2 flex items-end">
                        <button type="button" class="btn btn-danger remove-faq-btn w-full">
                            Remove
                        </button>
                    </div>
                </div>
            </div>
        `;
        faqsContainer.insertAdjacentHTML('beforeend', faqHtml);
        faqIndex++;
    });

    // Remove Deal/FAQ functionality
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-deal-btn')) {
            e.target.closest('.deal-item').remove();
        }
        if (e.target.classList.contains('remove-faq-btn')) {
            e.preventDefault();
            const faqId = e.target.dataset.faqId;
            if (faqId) {
                const deleteInput = document.createElement('input');
                deleteInput.type = 'hidden';
                deleteInput.name = 'deleted_faqs[]';
                deleteInput.value = faqId;
                document.querySelector('form').appendChild(deleteInput);
            }
            e.target.closest('.faq-item').remove();
        }
    });

    // Handle adding new FAQ
    // (Optional: You could add a button for this too if needed, but following current UI pattern)
});
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/pages/edit-product.blade.php ENDPATH**/ ?>