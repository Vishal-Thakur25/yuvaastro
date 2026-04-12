@extends('../layout/' . $layout)

@section('subhead')
    <title>Add Product</title>
@endsection

@section('subcontent')
    <div class="grid grid-cols-11 gap-x-6 mt-5 pb-20">
        <div class="intro-y col-span-12 2xl:col-span-12">
            <div class="intro-y box">
                <div
                    class="flex flex-col sm:flex-row items-center p-5 border-b border-slate-200/60 dark:border-darkmode-400">
                    <h2 class="font-medium text-base mr-auto">Add Product</h2>
                </div>
                <form action="{{ route('addProductApi') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div id="input" class="p-5">
                        <div class="preview">
                        <!-- Name and Amount Fields (each occupying col-span-6) -->
                        <div class="sm:grid grid-cols-12 gap-2">
                            <div class="col-span-6">
                                <label for="name" class="form-label">Name</label>
                                <input id="name" name="name" type="text" class="form-control"
                                    placeholder="Name" required onkeypress="return Validate(event);">
                            </div>

                            <div class="col-span-6">
                                <label for="productCategoryId" class="form-label">Product Category</label>
                                <select class="form-control" id="productCategoryId" name="productCategoryId" required onchange="fetchSubCategories(this.value)">
                                    <option disabled selected value="">--Select Category--</option>
                                    @foreach ($result as $category)
                                        <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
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

                        <!-- Product Category and USD Amount (each occupying col-span-6) -->
                        <div class="sm:grid grid-cols-12 gap-2 mt-3">
                            <div class="col-span-4">
                                <label for="product_color" class="form-label">Color</label>
                                <input type="text" id="product_color" name="product_color" class="form-control"
                                    placeholder="e.g. Brown">
                            </div>
                            <div class="col-span-4">
                                <label for="product_size" class="form-label">Size</label>
                                <input type="text" id="product_size" name="product_size" class="form-control"
                                    placeholder="e.g. 20-25 mm">
                            </div>
                            <div class="col-span-4">
                                <label for="product_weight" class="form-label">Weight</label>
                                <input type="text" id="product_weight" name="product_weight" class="form-control"
                                    placeholder="e.g. 4-10 gms">
                            </div>
                        </div>

                        <div class="sm:grid grid-cols-12 gap-2 mt-3">
                            <div class="col-span-6">
                                <label for="amount" class="form-label">Amount (INR)</label>
                                <input type="text" id="amount" name="amount" class="form-control"
                                    placeholder="Enter Amount In INR" required onkeydown="numbersOnly(event)">
                            </div>
                            <div class="col-span-6">
                                <label for="usd_amount" class="form-label">Amount (USD)</label>
                                <input type="text" id="usd_amount" name="usd_amount" class="form-control"
                                    placeholder="Enter Amount In USD" required onkeydown="numbersOnly(event)">
                            </div>
                        </div>

                        <!-- Features Field -->
                        <div class="mt-3">
                            <label for="features" class="form-label">Features</label>
                            <textarea id="features" class="form-control"
                                name="features" placeholder="Features" minlength="10" required></textarea>
                        </div>

                        <!-- Product Image Upload -->
                        <div class="sm:grid grid-cols-3 gap-4 mt-3">
                            <div>
                                <label for="productImage" class="form-label">Product Image 1 (Main)</label>
                                <img id="thumb" width="150px" alt="productImage" style="display:none" class="mb-2" />
                                <input type="file" name="productImage" class="p-2" id="productImage"
                                    onchange="preview('thumb', event)" accept="image/*" required>
                            </div>
                            <div>
                                <label for="productImage2" class="form-label">Product Image 2</label>
                                <img id="thumb2" width="150px" alt="productImage2" style="display:none" class="mb-2" />
                                <input type="file" name="productImage2" class="p-2" id="productImage2"
                                    onchange="preview('thumb2', event)" accept="image/*">
                            </div>
                            <div>
                                <label for="productImage3" class="form-label">Product Image 3</label>
                                <img id="thumb3" width="150px" alt="productImage3" style="display:none" class="mb-2" />
                                <input type="file" name="productImage3" class="p-2" id="productImage3"
                                    onchange="preview('thumb3', event)" accept="image/*">
                            </div>
                        </div>

                        <!-- Product Quantity Deals Section -->
                        <div class="mt-8 pt-5 border-t">
                            <h3 class="font-medium text-base mb-4">Quantity Deals</h3>
                            <div id="deals-container">
                                <!-- Deals will be added here -->
                            </div>
                            <button type="button" id="add-deal-btn" class="btn btn-outline-primary btn-sm mt-2">
                                + Add New Deal
                            </button>
                        </div>

                        <!-- Submit Button -->
                        <div class="mt-8 pt-5 border-t text-right">
                            <button type="submit" class="btn btn-primary shadow-md mr-2">Add Product</button>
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

        function numbersOnly(e) {
            var keycode = e.keyCode;
            if ((keycode < 48 || keycode > 57) && (keycode < 96 || keycode > 105) && keycode !=
                9 && keycode != 8 && keycode != 37 && keycode != 38 && keycode != 39 && keycode != 40 && keycode != 46) {
                e.preventDefault();
            }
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

        function fetchSubCategories(categoryId) {
            if(!categoryId) return;
            
            jQuery.ajax({
                url: "{{ route('getSubCategories') }}",
                type: 'GET',
                data: { category_id: categoryId },
                success: function(data) {
                    let html = '<option value="">--Select Sub Category--</option>';
                    data.forEach(function(subcat) {
                        html += `<option value="${subcat.id}">${subcat.name}</option>`;
                    });
                    $('#productSubCategoryId').html(html);
                }
            });
        }
    </script>
    <script>
      window.addEventListener('load', function() {
        if (typeof CKEDITOR !== 'undefined') {
            CKEDITOR.replace('features');
        }
      });
      document.addEventListener('DOMContentLoaded', function() {
        const dealsContainer = document.getElementById('deals-container');
        const addDealBtn = document.getElementById('add-deal-btn');
        let dealIndex = 0;

        addDealBtn.addEventListener('click', function() {
            const dealHtml = `
                <div class="deal-item mb-4 p-4 border rounded relative bg-slate-50">
                    <div class="grid grid-cols-12 gap-4">
                        <div class="col-span-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity_deals[${dealIndex}][quantity]" 
                                class="form-control" placeholder="Buy X" required>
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

        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-deal-btn')) {
                e.target.closest('.deal-item').remove();
            }
        });
      });
    </script>
@endsection
