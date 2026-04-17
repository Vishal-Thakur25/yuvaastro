@extends('frontend.layout.master')

@section('content')
<section class="puja-details-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <div class="card-header bg-primary text-white p-4">
                        <h2 class="mb-0">Offerings (Chadhava) for {{ $groupPuja->puja_name }}</h2>
                        <p class="mb-0 opacity-75">Select additional offerings to enhance your puja experience</p>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('front.bookGroupChadhava') }}" method="POST" id="chadhavaForm">
                            @csrf
                            <input type="hidden" name="group_puja_id" value="{{ $groupPuja->id }}">
                            
                            <div class="chadhava-list mb-4">
                                @forelse($groupPuja->chadhavas as $chadhava)
                                    <div class="chadhava-item d-flex align-items-center p-3 mb-3 border rounded-3 hover-shadow transition">
                                        <div class="chadhava-img me-3">
                                            @if($chadhava->chadhava_image)
                                                <img src="{{ asset($chadhava->chadhava_image) }}" alt="{{ $chadhava->chadhava_name }}" class="rounded-3" style="width: 80px; height: 80px; object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                                    <i class="fas fa-image text-muted"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="chadhava-info flex-grow-1">
                                            <h5 class="mb-1">{{ $chadhava->chadhava_name }}</h5>
                                            <p class="text-primary fw-bold mb-0">{{ $currency }}{{ number_format($chadhava->chadhava_price, 2) }}</p>
                                        </div>
                                        <div class="chadhava-check ms-3">
                                            <div class="form-check">
                                                <input class="form-check-input chadhava-cb" type="checkbox" name="chadhava_ids[]" value="{{ $chadhava->id }}" data-price="{{ $chadhava->chadhava_price }}" id="chadhava_{{ $chadhava->id }}">
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-5">
                                        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">No offerings available for this Puja at the moment.</p>
                                    </div>
                                @endforelse
                            </div>

                            @if($groupPuja->chadhavas->count() > 0)
                                <div class="order-summary bg-light p-4 rounded-4">
                                    <h4 class="mb-3">Order Summary</h4>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal</span>
                                        <span id="subtotal">{{ $currency }}0.00</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>GST ({{ $gst }}%)</span>
                                        <span id="gst-amount">{{ $currency }}0.00</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between mb-4">
                                        <span class="h5 mb-0">Total Amount</span>
                                        <span class="h5 mb-0 text-primary" id="total-amount">{{ $currency }}0.00</span>
                                    </div>
                                    <button type="submit" class="btn btn-primary w-100 py-3 fw-bold rounded-3" id="bookBtn" disabled>
                                        Proceed to Book Chadhava
                                    </button>
                                </div>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .hover-shadow:hover {
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.05)!important;
        border-color: var(--bs-primary)!important;
    }
    .transition {
        transition: all 0.3s ease;
    }
    .chadhava-item {
        cursor: pointer;
    }
    .form-check-input {
        width: 1.5em;
        height: 1.5em;
        cursor: pointer;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkboxes = document.querySelectorAll('.chadhava-cb');
        const subtotalEl = document.getElementById('subtotal');
        const gstEl = document.getElementById('gst-amount');
        const totalEl = document.getElementById('total-amount');
        const bookBtn = document.getElementById('bookBtn');
        const gstRate = {{ $gst }};
        const currency = "{{ $currency }}";

        function updateTotals() {
            let subtotal = 0;
            let count = 0;
            checkboxes.forEach(cb => {
                if (cb.checked) {
                    subtotal += parseFloat(cb.dataset.price);
                    count++;
                }
            });

            const gstAmount = (subtotal * gstRate) / 100;
            const total = subtotal + gstAmount;

            subtotalEl.innerText = currency + subtotal.toFixed(2);
            gstEl.innerText = currency + gstAmount.toFixed(2);
            totalEl.innerText = currency + total.toFixed(2);

            bookBtn.disabled = count === 0;
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', updateTotals);
        });

        // Make the whole item clickable
        document.querySelectorAll('.chadhava-item').forEach(item => {
            item.addEventListener('click', function(e) {
                if (e.target.type !== 'checkbox') {
                    const cb = this.querySelector('.chadhava-cb');
                    cb.checked = !cb.checked;
                    updateTotals();
                }
            });
        });

        // AJAX Submission
        $('#chadhavaForm').on('submit', function(e) {
            e.preventDefault();
            
            const btn = $('#bookBtn');
            const originalText = btn.text();
            btn.text('Processing...');
            btn.prop('disabled', true);
            
            $.ajax({
                url: $(this).attr('action'),
                method: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status === 200) {
                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                title: 'Participated!',
                                text: 'You have participated!! Our team will connect with you soon',
                                icon: 'success',
                                confirmButtonColor: '#3e2a5e',
                                confirmButtonText: 'Great!'
                            }).then((result) => {
                                if (response.redirect) {
                                    window.location.href = response.redirect;
                                } else {
                                    window.location.href = "{{ route('front.getMypujalist') }}";
                                }
                            });
                        } else {
                            toastr.success('You have participated!! Our team will connect with you soon');
                            setTimeout(() => {
                                if (response.redirect) {
                                    window.location.href = response.redirect;
                                } else {
                                    window.location.href = "{{ route('front.getMypujalist') }}";
                                }
                            }, 2000);
                        }
                    } else {
                        toastr.error(response.message || 'Something went wrong');
                        btn.text(originalText);
                        btn.prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    const msg = xhr.responseJSON ? xhr.responseJSON.message : 'Error processing request';
                    toastr.error(msg);
                    btn.text(originalText);
                    btn.prop('disabled', false);
                }
            });
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection
