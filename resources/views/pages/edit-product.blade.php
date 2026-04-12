@extends('../layout/' . $layout)

@section('subhead')
    <title>Edit Product</title>
@endsection

@section('subcontent')
    <div class="grid grid-cols-11 gap-x-6 mt-5 pb-20">
        <div class="intro-y col-span-12 2xl:col-span-12">
            <div class="intro-y box">
                <div
                    class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                    <h2 class="font-medium text-base mr-auto">Edit Product</h2>
                </div>
                <form action="{{ route('editProductApi') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div id="input" class="p-5">
                        <div class="preview">
                            <!-- Name and Amount Fields (each occupying col-span-6) -->
                            <div class="sm:grid grid-cols-12 gap-2">
                                <div class="col-span-6">
                                    <input type="hidden" name="field_id" id="field_id" class="form-control"
                                        value="{{ $product['id'] }}">
                                    <label for="name" class="form-label">Name</label>
                                    <input id="name" name="name" type="text" class="form-control"
                                        placeholder="Name" value="{{ $product['name'] }}" required
                                        onkeypress="return Validate(event);">
                                </div>
                                <div class="col-span-6">
                                    <label for="productCategoryId" class="form-label">Product Category</label>
                                    <select class="form-control" id="productCategoryId" name="productCategoryId" onchange="fetchSubCategories(this.value)">
                                        <option disabled selected value="">--Select Category--</option>
                                        @foreach ($result as $category)
                                            <option value="{{ $category['id'] }}"
                                                {{ $product->productCategoryId == $category['id'] ? 'selected' : '' }}>
                                                {{ $category['name'] }}
                                            </option>
                                        @endforeach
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
                                        placeholder="e.g. Brown" value="{{ $product['product_color'] ?? '' }}">
                                </div>
                                <div class="col-span-4">
                                    <label for="product_size" class="form-label">Size</label>
                                    <input type="text" id="product_size" name="product_size" class="form-control"
                                        placeholder="e.g. 20-25 mm" value="{{ $product['product_size'] ?? '' }}">
                                </div>
                                <div class="col-span-4">
                                    <label for="product_weight" class="form-label">Weight</label>
                                    <input type="text" id="product_weight" name="product_weight" class="form-control"
                                        placeholder="e.g. 4-10 gms" value="{{ $product['product_weight'] ?? '' }}">
                                </div>
                            </div>

                            <!-- Product Category and USD Amount Fields (each occupying col-span-6) -->
                            <div class="sm:grid grid-cols-12 gap-2 mt-3">

                                <div class="col-span-6">
                                    <label for="amount" class="form-label">Amount (INR)</label>
                                    <input type="text" id="amount" name="amount" class="form-control"
                                        placeholder="Amount" value="{{ $product['amount'] }}" required
                                        onkeydown="numbersOnly(event)">
                                </div>

                                <div class="col-span-6">
                                    <label for="usd_amount" class="form-label">Amount (USD)</label>
                                    <input type="text" id="usd_amount" name="usd_amount" class="form-control"
                                        placeholder="USD Amount" value="{{ $product['usd_amount'] ?? '' }}" required
                                        onkeydown="numbersOnly(event)">
                                </div>
                            </div>

                            <div class="mt-3">
                                <label for="features" class="form-label">Features</label>
                                <textarea id="features" class="form-control" name="features" placeholder="Features"
                                    minlength="10" required>{{ $product['features'] }}</textarea>
                            </div>

                            <!-- Product Image Upload -->
                            <div class="sm:grid grid-cols-3 gap-4 mt-3">
                                <div>
                                    <label for="productImage" class="form-label">Product Image 1 (Main)</label>
                                    <img id="thumb" width="150px" src="{{ full_asset_path($product['productImage']) }}" alt="Product image"
                                        onerror="this.style.display='none'; shadow-none" class="mb-2" />
                                    <input type="file" class="mt-2" name="productImage" id="productImage"
                                        onchange="preview('thumb', event)" accept="image/*">
                                </div>
                                <div>
                                    <label for="productImage2" class="form-label">Product Image 2</label>
                                    <img id="thumb2" width="150px" src="{{ full_asset_path($product['productImage2']) }}" alt="Product image 2"
                                        onerror="this.style.display='none';" class="mb-2" />
                                    <input type="file" class="mt-2" name="productImage2" id="productImage2"
                                        onchange="preview('thumb2', event)" accept="image/*">
                                </div>
                                <div>
                                    <label for="productImage3" class="form-label">Product Image 3</label>
                                    <img id="thumb3" width="150px" src="{{ full_asset_path($product['productImage3']) }}" alt="Product image 3"
                                        onerror="this.style.display='none';" class="mb-2" />
                                    <input type="file" class="mt-2" name="productImage3" id="productImage3"
                                        onchange="preview('thumb3', event)" accept="image/*">
                                </div>
                            </div>



                             <!-- Product Quantity Deals Section -->
                        <div class="mt-8 pt-5 border-t">
                            <h3 class="font-medium text-base mb-4">Quantity Deals</h3>
                            <div id="deals-container">
                                @php
                                    $deals = $product->quantity_deals ?? [];
                                    if (is_string($deals)) {
                                        $deals = json_decode($deals, true) ?? [];
                                    }
                                    $deals = is_array($deals) ? $deals : [];
                                @endphp
                                @foreach($deals as $index => $deal)
                                <div class="deal-item mb-4 p-4 border rounded relative bg-slate-50">
                                    <div class="grid grid-cols-12 gap-4">
                                        <div class="col-span-3">
                                            <label class="form-label">Quantity</label>
                                            <input type="number" name="quantity_deals[{{$index}}][quantity]" 
                                                class="form-control" placeholder="Buy X items" 
                                                value="{{ $deal['quantity'] ?? '' }}" required>
                                        </div>
                                        <div class="col-span-3">
                                            <label class="form-label">Discount %</label>
                                            <input type="number" name="quantity_deals[{{$index}}][discount]" 
                                                class="form-control" placeholder="Y % Off" 
                                                value="{{ $deal['discount'] ?? '' }}" required step="0.01">
                                        </div>
                                        <div class="col-span-4 flex items-center mt-5">
                                            <div class="form-check">
                                                <input id="popular-{{$index}}" class="form-check-input" type="checkbox" name="quantity_deals[{{$index}}][is_popular]" value="1" {{ !empty($deal['is_popular']) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="popular-{{$index}}">Mark as "Top Choice"</label>
                                            </div>
                                        </div>
                                        <div class="col-span-2 flex items-end justify-end">
                                            <button type="button" class="btn btn-danger btn-sm remove-deal-btn">
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <button type="button" id="add-deal-btn" class="btn btn-outline-primary btn-sm mt-2">
                                + Add New Deal
                            </button>
                        </div>

                             <!-- Product FAQs Section -->
                        <div class="mt-8 pt-5 border-t">
                            <h3 class="font-medium text-base mb-4">Product FAQs</h3>
                            <div id="faqs-container">
                                @foreach($product_faqs as $index => $faq)
                                <div class="faq-item mb-3 p-3 border rounded">
                                    <input type="hidden" name="faqs[{{$index}}][id]" value="{{ $faq->id }}">
                                    <div class="grid grid-cols-12 gap-2">
                                        <div class="col-span-12 sm:col-span-5">
                                            <label class="form-label">Question</label>
                                            <input type="text" name="faqs[{{$index}}][question]" 
                                                class="form-control" placeholder="Question" 
                                                value="{{ $faq->question }}" required>
                                        </div>
                                        <div class="col-span-12 sm:col-span-5">
                                            <label class="form-label">Answer</label>
                                            <input type="text" name="faqs[{{$index}}][answer]" 
                                                class="form-control" placeholder="Answer" 
                                                value="{{ $faq->answer }}" required>
                                        </div>
                                        <div class="col-span-12 sm:col-span-2 flex items-end">
                                            <button type="button" class="btn btn-danger remove-faq-btn w-full" 
                                                    data-faq-id="{{ $faq->id }}">
                                                Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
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
@endsection

@section('script')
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
                url: "{{ route('getSubCategories') }}",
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

        @if($product->productCategoryId)
            window.onload = function() {
                fetchSubCategories({{ $product->productCategoryId }}, {{ $product->productSubCategoryId ?? 'null' }});
            };
        @endif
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
    let dealIndex = {{ count($deals) }};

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
    let faqIndex = {{ count($product_faqs) }};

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
@endsection
