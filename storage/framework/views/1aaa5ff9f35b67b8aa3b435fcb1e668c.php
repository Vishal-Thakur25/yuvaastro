<?php
    $donationCustomer = systemflag('donation_customer_name');
    $donationAmount = systemflag('donation_display_amount');
    $currency = systemflag('currencySymbol');
?>

<?php if($donationCustomer && $donationAmount): ?>
<div class="announcement-bar py-1 text-white" style="background: linear-gradient(90deg, #6f42c1, #e83e8c); z-index: 1060; position: fixed; top: 0; width: 100%; display: flex; align-items: center; min-height: 45px;">
    <div class="mx-auto frontend-shell-container w-100 d-flex align-items-center">
        <!-- Left Side (Empty to balance) -->
        <div class="d-none d-md-block" style="flex: 1;"></div>
        
        <!-- Center Side (Content) -->
        <div class="announcement-content d-flex align-items-center justify-content-center" style="flex: 2;">
            <i class="fas fa-bullhorn animate-bounce mr-2" style="font-size: 16px;"></i>
            <span class="font-medium text-sm sm:text-base text-center" style="line-height: normal;">
                Recent Donation: <strong><?php echo e($donationCustomer); ?></strong> donated <strong><?php echo e($currency); ?><?php echo e($donationAmount); ?></strong>!
            </span>
        </div>
        
        <!-- Right Side (Button) -->
        <div class="announcement-action d-flex justify-content-end align-items-center" style="flex: 1;">
            <a href="<?php echo e(route('front.donations')); ?>" class="btn btn-sm btn-light font-bold rounded-pill px-3 shadow-sm hover-scale" style="white-space: nowrap; font-size: 12px; font-weight: 700; height: 32px; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                Donate Now
            </a>
        </div>
    </div>
</div>

<style>
    .announcement-bar {
        height: 45px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .hover-scale {
        transition: transform 0.2s ease;
    }
    .hover-scale:hover {
        transform: scale(1.05);
    }
    @media (max-width: 991px) {
        .announcement-bar .frontend-shell-container {
            justify-content: center !important;
            padding-left: 10px;
            padding-right: 10px;
        }
        .announcement-content {
            padding-right: 0 !important;
            width: auto !important;
            flex-grow: 1;
        }
        .announcement-action {
            position: static !important;
            margin-left: 10px;
        }
    }
    @media (max-width: 768px) {
        .announcement-bar {
            height: auto;
            min-height: 48px;
            padding: 4px 0;
        }
        .announcement-content span {
            font-size: 11px;
            line-height: 1.3;
        }
    }
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }
    .animate-bounce {
        animation: bounce 1.5s infinite;
    }
</style>
<?php endif; ?>
<?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/components/announcement-bar.blade.php ENDPATH**/ ?>