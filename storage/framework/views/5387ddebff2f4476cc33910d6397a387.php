<style>
    .my-orders-page {
        padding: 32px 0 56px;
        background:
            radial-gradient(circle at top right, rgba(88, 39, 138, 0.12), transparent 30%),
            linear-gradient(180deg, rgba(88, 39, 138, 0.05) 0%, #ffffff 28%);
    }

    body.my-orders-fullwidth-layout .header .top-navbar > .container,
    body.my-orders-fullwidth-layout #footer .container {
        max-width: 100% !important;
        width: 100% !important;
        padding-left: 24px !important;
        padding-right: 24px !important;
    }

    .my-orders-page .orders-hero {
        background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #7646b8 100%);
        border-radius: 28px;
        padding: 28px 30px;
        color: #fff;
        box-shadow: 0 20px 50px rgba(52, 24, 84, 0.16);
        margin-bottom: 28px;
    }

    .my-orders-page .orders-hero h1 {
        margin: 0 0 8px;
        font-size: 2rem;
        font-weight: 800;
        color: #fff;
    }

    .my-orders-page .orders-hero p {
        margin: 0;
        color: rgba(255, 255, 255, 0.88);
        font-size: 0.98rem;
    }

    .my-orders-page .orders-history-card {
        background: #fff;
        border: 1px solid rgba(83, 39, 133, 0.1);
        border-radius: 26px;
        overflow: hidden;
        box-shadow: 0 20px 50px rgba(49, 22, 79, 0.08);
    }

    .my-orders-page .orders-history-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 20px 24px;
        background: linear-gradient(135deg, rgba(88, 39, 138, 0.08) 0%, rgba(88, 39, 138, 0.03) 100%);
        border-bottom: 1px solid rgba(83, 39, 133, 0.08);
    }

    .my-orders-page .orders-history-head h3 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--theme-purple-dark);
    }

    .my-orders-page .orders-history-head span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 110px;
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(88, 39, 138, 0.1);
        color: var(--theme-purple-dark);
        font-size: 0.85rem;
        font-weight: 700;
    }

    .my-orders-page .orders-table-wrap {
        padding: 20px 22px 24px;
    }

    .my-orders-page .orders-table {
        margin: 0;
        border-collapse: separate;
        border-spacing: 0 14px;
    }

    .my-orders-page .orders-table thead th {
        background: var(--theme-purple-dark);
        color: #fff;
        border: 0;
        padding: 14px 12px;
        font-size: 0.9rem;
        font-weight: 700;
        white-space: nowrap;
        text-align: center;
    }

    .my-orders-page .orders-table thead th:first-child {
        border-top-left-radius: 14px;
        border-bottom-left-radius: 14px;
    }

    .my-orders-page .orders-table thead th:last-child {
        border-top-right-radius: 14px;
        border-bottom-right-radius: 14px;
    }

    .my-orders-page .orders-table tbody tr {
        background: #fcfbff;
        box-shadow: inset 0 0 0 1px #ebe2f8;
    }

    .my-orders-page .orders-table td,
    .my-orders-page .orders-table th {
        vertical-align: middle !important;
    }

    .my-orders-page .orders-table tbody td {
        padding: 18px 12px;
        text-align: center;
        color: #2f2441;
        border-top: 0;
        border-bottom: 0;
    }

    .my-orders-page .invoice-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 44px;
        height: 44px;
        border-radius: 14px;
        background: rgba(88, 39, 138, 0.08);
        box-shadow: none;
        border: 1px solid rgba(88, 39, 138, 0.12);
        padding: 0;
    }

    .my-orders-page .invoice-btn i {
        font-size: 1.1rem;
        color: #d94155;
    }

    .my-orders-page .order-product-name {
        font-weight: 700;
        color: #241639;
        min-width: 180px;
    }

    .my-orders-page .order-thumb {
        width: 72px;
        height: 72px;
        object-fit: cover;
        border-radius: 18px;
        border: 1px solid #eadff8;
        background: #fff;
        box-shadow: 0 10px 24px rgba(52, 24, 84, 0.08);
    }

    .my-orders-page .amount-cell {
        white-space: nowrap;
        font-weight: 700;
    }

    .my-orders-page .amount-cell .amount-prefix {
        color: #7a6b92;
        margin-right: 4px;
    }

    .my-orders-page .status-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 110px;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 700;
    }

    .my-orders-page .status-pill.pending {
        color: #936000;
        background: #fff3cd;
    }

    .my-orders-page .status-pill.cancelled {
        color: #b42318;
        background: #fde8e8;
    }

    .my-orders-page .status-pill.success {
        color: #067647;
        background: #dff7ea;
    }

    .my-orders-page .order-date {
        white-space: nowrap;
        font-size: 0.9rem;
        color: #5b4d73;
    }

    .my-orders-page .btn-cancel {
        background: linear-gradient(135deg, #ffd76a 0%, #f6b100 100%) !important;
        color: #332400 !important;
        box-shadow: 0 10px 20px rgba(246, 177, 0, 0.22) !important;
        font-size: 0.88rem !important;
        font-weight: 700 !important;
        border-radius: 999px !important;
        padding: 9px 18px !important;
        white-space: nowrap !important;
        border: 0 !important;
    }

    .my-orders-page .orders-empty {
        text-align: center;
        padding: 40px 16px;
        color: #6a5e7f;
        font-weight: 500;
    }

    @media (max-width: 991.98px) {
        .my-orders-page .orders-hero {
            padding: 24px 22px;
        }

        .my-orders-page .orders-table-wrap {
            padding: 16px;
        }
    }

    @media (max-width: 767.98px) {
        .my-orders-page {
            padding: 20px 0 40px;
        }

        body.my-orders-fullwidth-layout .header .top-navbar > .container,
        body.my-orders-fullwidth-layout #footer .container {
            padding-left: 16px !important;
            padding-right: 16px !important;
        }

        .my-orders-page .orders-hero h1 {
            font-size: 1.55rem;
        }

        .my-orders-page .orders-history-head {
            flex-direction: column;
            align-items: flex-start;
        }

        .my-orders-page .orders-table {
            min-width: 980px;
        }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.body.classList.add('my-orders-fullwidth-layout');
    });
</script>
<?php $__env->startSection('content'); ?>
    <!-- <div class="pt-1 pb-1 bg-red d-none d-md-block astroway-breadcrumb">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">
                    <span style="text-transform: capitalize; ">
                        <span class="text-white breadcrumbs">
                            <a href="<?php echo e(route('front.home')); ?>" style="color:white;text-decoration:none">
                                <i class="fa fa-home font-18"></i>
                            </a>
                            <i class="fa fa-chevron-right"></i> <a href="<?php echo e(route('front.getMyWallet')); ?>"
                                style="color:white;text-decoration:none">My Orders</a>
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div> -->
    <div class="my-orders-page">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="inpage">
                    <div class="orders-hero">
                        <h1>My Orders</h1>
                        <p>Review invoice links, product details, payment amounts, and current delivery status from one place.</p>
                    </div>

                    <div class="orders-history-card">
                        <div class="orders-history-head">
                            <h3>Orders History</h3>
                            <span><?php echo e(count($getUserById['recordList'][0]['orders']['order'] ?? [])); ?> Orders</span>
                        </div>

                    <div class="table-responsive orders-table-wrap">
                        <table class="table orders-table">
                            <thead>
                                <tr>
                                    <th class="font-weight-semi-bold text-center">
                                      Invoice
                                    </th>
                                    <th class="font-weight-semi-bold text-center">
                                        Product Name
                                    </th>

                                    <th class="font-weight-semi-bold text-center">
                                        Image

                                    </th>

                                    <th class="font-weight-semi-bold text-center">
                                        Price

                                    </th>
                                    
                                    <th class="font-weight-semi-bold text-center">
                                        Total
                                    </th>

                                    <th class="font-weight-semi-bold text-center">
                                        Status
                                    </th>
                                    <th class="font-weight-semi-bold text-center">
                                        Tracking
                                    </th>
                                    <th class="font-weight-semi-bold text-center">
                                        Date
                                    </th>
                                    <th class="font-weight-semi-bold text-center">
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $getUserById['recordList'][0]['orders']['order'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $orderdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <?php if(!empty($orderdata)): ?>
                                    <tr>
                                        <td>
                                            <?php if(!empty($orderdata['invoice_link'])): ?>
                                                <a class="colorblack btn invoice-btn" href="<?php echo e($orderdata['invoice_link']); ?>">
                                                    <i class="fa-solid fa-file-pdf color-red"></i>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="order-product-name"><?php echo e($orderdata['productName']); ?></td>
                                        <td>
                                            <img class="order-thumb" src="<?php echo e(Str::startsWith($orderdata['productImage'], ['http://','https://']) ? $orderdata['productImage'] : '/' . $orderdata['productImage']); ?>" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="Customer image" onclick="openImage('<?php echo e($orderdata['productImage']); ?>')" /></td>
                                        <td class="amount-cell"><span class="amount-prefix">(-)</span>
                                                <?php if($walletType == 'coin'): ?>
                                                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                                    <?php else: ?>
                                                        <?php echo e($currency['value']); ?>

                                                    <?php endif; ?>
                                        <?php echo e(number_format($orderdata['payableAmount'],2)); ?></td>
                                        
                                        <td class="amount-cell"><span class="amount-prefix">(-)</span> <?php if($walletType == 'coin'): ?>
                                                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                                    <?php else: ?>
                                                        <?php echo e($currency['value']); ?>

                                                    <?php endif; ?><?php echo e(number_format($orderdata['totalPayable'],2)); ?></td>
                                        <?php if($orderdata['orderStatus']=='Pending'): ?>
                                            <td><span class="status-pill pending"><?php echo e($orderdata['orderStatus']); ?></span></td>
                                        <?php elseif($orderdata['orderStatus']=='Cancelled'): ?>
                                            <td><span class="status-pill cancelled"><?php echo e($orderdata['orderStatus']); ?></span></td>
                                        <?php else: ?>
                                            <td><span class="status-pill success"><?php echo e($orderdata['orderStatus']); ?></span></td>
                                        <?php endif; ?>
                                        <td>
                                            <?php if(!empty($orderdata['awb_code'])): ?>
                                                <div class="d-flex flex-column align-items-center">
                                                    <a href="https://shiprocket.co/tracking/<?php echo e($orderdata['awb_code']); ?>" target="_blank" class="btn btn-sm btn-info text-white mb-1" style="border-radius: 20px; font-size: 11px;">
                                                        <i class="fa-solid fa-truck-fast mr-1"></i> Track
                                                    </a>
                                                    <span class="text-muted" style="font-size: 10px;"><?php echo e($orderdata['awb_code']); ?></span>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted small">--</span>
                                            <?php endif; ?>
                                        </td>
                                       <td class="order-date"><?php echo e(\Carbon\Carbon::parse($orderdata['created_at'])->format('d-m-Y h:i a')); ?></td>

                                        <td>
                                            <?php if($orderdata['orderStatus']!='Cancelled' && $orderdata['orderStatus']!='Delivered' && $orderdata['orderStatus']!='Dispatched'): ?>
                                                <form class="cancel-form">
                                                    <input type="hidden" value="<?php echo e($orderdata['id']); ?>" name="id">
                                                    <a class="btn btn-cancel cancel-btn">Cancel</a>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="8" class="orders-empty">No orders found yet.</td>
                                    </tr>
                                <?php endif; ?>


                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>

                <input type="hidden" value="0" id="flag">
            </div>
        </div>
    </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

<script>
$(document).ready(function() {
    $('.cancel-btn').click(function(e) {
        e.preventDefault();



        <?php
            use Symfony\Component\HttpFoundation\Session\Session;
            $session = new Session();
            $token = $session->get('token');
        ?>

        Swal.fire({
            title: 'Are you sure you want to cancel the order?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, cancel it!'
        }).then((result) => {
            if (result.isConfirmed) {
                var formData = $(this).closest('.cancel-form').serialize();
                // console.log(formData);

                $.ajax({
                    url: '<?php echo e(route("api.cancelOrder",['token' => $token])); ?>',
                    type: 'POST',
                    data: formData,

                    success: function(response) {
                        toastr.success('Order Cancelled Successfully');
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                    },
                    error: function(xhr, status, error) {
                        var errorMessage = JSON.parse(xhr.responseText).error.paymentMethod[0];
                        toastr.error(errorMessage);
                    }
                });
            }
        });
    });
});

</script>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/my-orders.blade.php ENDPATH**/ ?>