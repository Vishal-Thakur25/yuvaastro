<?php
    $donationCustomer = systemflag('donation_customer_name');
    $donationAmount = systemflag('donation_display_amount');
    $currency = systemflag('currencySymbol');
?>

<?php if($donationCustomer && $donationAmount): ?>
<div class="announcement-bar py-1 text-white" style="background: linear-gradient(90deg, #6f42c1, #e83e8c); z-index: 1060; position: fixed; top: 0; width: 100%; display: flex; align-items: center; min-height: 45px;">
    <div class="mx-auto d-flex justify-content-between align-items-center frontend-shell-container w-100">
        <div class="announcement-text d-flex align-items-center">
            <i class="fas fa-bullhorn animate-bounce mr-2" style="font-size: 16px;"></i>
            <span class="font-medium text-sm sm:text-base" style="line-height: normal;">
                Recent Donation: <strong><?php echo e($donationCustomer); ?></strong> donated <strong><?php echo e($currency); ?><?php echo e($donationAmount); ?></strong>!
            </span>
        </div>
        <div class="announcement-action ml-2">
            <button class="btn btn-sm btn-light font-bold rounded-pill px-3 shadow-sm" data-toggle="modal" data-target="#donationModal" style="white-space: nowrap; font-size: 12px; font-weight: 700; height: 32px; display: flex; align-items: center; justify-content: center;">
                Donate Now
            </button>
        </div>
    </div>
</div>

<style>
    .announcement-bar {
        height: 45px;
    }
    nav.navbar.top-navbar {
        top: 45px !important;
    }
    body.non-home-page-layout {
        padding-top: 135px !important; /* 90px original + 45px bar */
    }
    body.home-page-layout {
        padding-top: 45px !important;
    }
    @media (max-width: 768px) {
        .announcement-bar {
            height: auto;
            min-height: 45px;
            padding: 5px 0;
        }
        .announcement-text span {
            font-size: 11px;
            line-height: 1.2;
        }
        nav.navbar.top-navbar {
            top: 45px !important;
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