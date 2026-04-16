

<?php $__env->startSection('content'); ?>
<?php
     $countries = DB::table('countries')
    ->orderByRaw("CASE WHEN phonecode = 91 THEN 0 ELSE 1 END")
    ->get();
?>

<style>
    :root {
        --theme-purple: #3e2a5e;
        --theme-purple-dark: #2a1c40;
        --theme-purple-light: #5e428c;
        --theme-purple-xlight: #f3f0f7;
        --accent-purple: #a855f7;
        --white: #ffffff;
        --text-main: #333333;
        --text-muted: #6b7280;
        --border-color: #e5e7eb;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
    }

    /* General Modernization */
    .expert-profile-page-new {
        background: linear-gradient(135deg, var(--theme-purple) 0%, var(--theme-purple-dark) 100%) !important;
        padding-top: 3rem !important;
        padding-bottom: 3rem !important;
        border-radius: 0 0 40px 40px;
        color: white;
    }

    .astroway-breadcrumb {
        background-color: var(--theme-purple-dark) !important;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    .profile-image {
        border-radius: 20px;
        overflow: hidden;
        border: 4px solid rgba(255,255,255,0.2) !important;
        background: white;
        transition: transform 0.3s ease;
        box-shadow: var(--shadow-lg);
    }

    .profile-image:hover {
        transform: scale(1.02);
    }

    .profile-image img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover;
    }

    .status-badge {
        width: 14px;
        height: 14px;
        border: 2px solid white;
        position: absolute;
        bottom: 25px;
        right: 15px;
        border-radius: 50%;
        box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }

    .status-badge.online { background-color: #10b981; }
    .status-badge.busy { background-color: #ef4444; }
    .status-badge.offline { background-color: #9ca3af; }

    .expert-info-container {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .expert-name {
        font-size: 2.2rem !important;
        font-weight: 800 !important;
        letter-spacing: -0.5px;
        margin-bottom: 0.5rem !important;
        color: white !important;
    }

    .expert-skills {
        color: rgba(255,255,255,0.85) !important;
        font-size: 1rem !important;
        margin-bottom: 1rem !important;
    }

    .expert-stats {
        display: flex;
        gap: 20px;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(8px);
        padding: 12px 20px;
        border-radius: 12px;
        width: fit-content;
        margin-top: 15px;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.95rem;
        color: white;
    }

    .stat-item i {
        color: #ffb400; /* Gold for stars */
    }

    /* Action Buttons */
    .btn-action-premium {
        background: white;
        color: var(--theme-purple) !important;
        border: none;
        border-radius: 15px;
        padding: 18px 24px;
        font-weight: 700;
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 100%;
        margin-bottom: 15px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none !important;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        position: relative;
        overflow: hidden;
    }

    .btn-action-premium:hover:not(.disabled) {
        transform: translateY(-4px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.25);
        background: var(--theme-purple-xlight);
    }

    .btn-action-premium .btn-label {
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .btn-action-premium .btn-price {
        text-align: right;
        display: flex;
        flex-direction: column;
    }

    .btn-price .price {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--theme-purple);
    }

    .btn-price .original-price {
        font-size: 0.85rem;
        text-decoration: line-through;
        color: var(--text-muted);
        opacity: 0.7;
    }

    .btn-action-premium.expert-busy {
        opacity: 0.9;
        border-left: 6px solid #f59e0b;
    }

    .btn-action-premium.expert-offline {
        background: #f3f4f6;
        color: #9ca3af !important;
        border-left: 6px solid #9ca3af;
        cursor: not-allowed;
    }

    .btn-action-premium.expert-offline .price {
        color: #9ca3af;
    }

    /* Tabs & Content Sections */
    .profile-tabs-container {
        margin-top: -40px;
        position: relative;
        z-index: 10;
        margin-bottom: 50px;
    }

    .modern-card {
        background: white;
        border-radius: 24px;
        box-shadow: var(--shadow-lg);
        padding: 2.5rem;
        border: 1px solid var(--border-color);
        margin-bottom: 30px;
    }

    .section-title {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--theme-purple-dark);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 2px solid var(--theme-purple-xlight);
        padding-bottom: 15px;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 60px;
        height: 2px;
        background: var(--theme-purple);
    }

    /* Skills Badges */
    .skill-list {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        list-style: none;
        padding: 0;
    }

    .skill-badge {
        background: var(--theme-purple-xlight);
        color: var(--theme-purple);
        padding: 8px 18px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 600;
        border: 1px solid var(--theme-purple-light);
        transition: all 0.2s;
    }

    .skill-badge:hover {
        background: var(--theme-purple);
        color: white;
    }

    /* Gift Section */
    .gift-card-scroller {
        display: flex;
        overflow-x: auto;
        gap: 20px;
        padding: 10px 5px 25px;
        scrollbar-width: thin;
        scrollbar-color: var(--theme-purple-light) var(--theme-purple-xlight);
    }

    .gift-item {
        flex: 0 0 120px;
        background: white;
        border-radius: 18px;
        padding: 15px;
        text-align: center;
        border: 1px solid var(--border-color);
        transition: all 0.3s;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .gift-item:hover, .gift-item.selected {
        border-color: var(--accent-purple);
        box-shadow: 0 8px 15px rgba(168, 85, 247, 0.1);
        transform: translateY(-5px);
    }

    .gift-item img {
        width: 60px;
        height: 60px;
        object-fit: contain;
        margin-bottom: 10px;
    }

    .gift-name {
        font-size: 0.85rem;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .gift-amount {
        font-size: 0.9rem;
        font-weight: 800;
        color: var(--theme-purple);
    }

    /* Review Section */
    .review-item {
        background: var(--theme-purple-xlight);
        border-radius: 20px;
        padding: 20px;
        margin-bottom: 20px;
        border: 1px solid var(--border-color);
        box-shadow: var(--shadow-sm);
    }

    .review-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .user-meta {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .user-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--theme-purple) 0%, var(--theme-purple-light) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 2px solid white;
        box-shadow: var(--shadow-sm);
    }
    
    .user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .user-name {
        font-weight: 700;
        font-size: 1rem;
        color: var(--text-main);
    }

    .review-rating {
        color: #ffb400;
        font-size: 0.85rem;
    }

    .review-text {
        color: var(--text-muted);
        line-height: 1.6;
        font-size: 0.95rem;
    }

    /* Scroll animations and fixes */
    .smooth-scroll {
        scroll-behavior: smooth;
    }

    .btn-follow-premium {
        background: rgba(255,255,255,0.2) !important;
        border: 1px solid rgba(255,255,255,0.4) !important;
        color: white !important;
        padding: 8px 24px !important;
        border-radius: 30px !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 8px !important;
        transition: all 0.3s !important;
    }

    .btn-follow-premium:hover {
        background: white !important;
        color: var(--theme-purple) !important;
        transform: translateY(-2px);
    }
    
    .text-purple {
        color: var(--theme-purple) !important;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .expert-name { font-size: 1.8rem !important; text-align: center; }
        .expert-skills { text-align: center; }
        .expert-stats { margin-left: auto; margin-right: auto; }
        .modern-card { padding: 1.5rem; }
        .profile-tabs-container { margin-top: -20px; }
        .profile-image { margin-bottom: 20px; }
        
        .action-buttons-grid .btn-price .price {
            font-size: 1.1rem;
        }
    }

    /* Saver Pack Cards */
    .saver-cards-container {
        display: flex;
        gap: 15px;
        margin-bottom: 25px;
    }
    
    .saver-pack-card {
        flex: 1;
        background: #fff;
        border-radius: 12px;
        border: 1px solid #e0e0e0;
        position: relative;
        overflow: visible; /* To allow badges to overflow */
        display: flex;
        flex-direction: column;
    }

    .saver-pack-card:hover {
        border-color: var(--accent-purple);
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    /* Left Ribbon */
    .saver-ribbon {
        position: absolute;
        top: 20px;
        left: -8px;
        padding: 5px 12px;
        color: white;
        font-size: 0.75rem;
        font-weight: 700;
        z-index: 2;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    .saver-ribbon::after {
        content: '';
        position: absolute;
        bottom: -6px;
        left: 0;
        border-top: 6px solid #b32a76; /* Darker shade of pink/purple for fold */
        border-left: 8px solid transparent;
        z-index: -1;
    }
    .saver-ribbon.premium { background: var(--theme-purple); }
    .saver-ribbon.premium::after { border-top-color: var(--theme-purple-dark); }
    .saver-ribbon.instant { background: #d946ef; /* Magenta */ }
    .saver-ribbon.instant::after { border-top-color: #a21caf; }

    /* Green Star Badge */
    .discount-badge-star {
        position: absolute;
        top: -15px;
        right: -10px;
        width: 60px;
        height: 60px;
        background: #4ade80;
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        font-weight: 800;
        line-height: 1.1;
        z-index: 2;
        /* create a saw-tooth star using clip-path */
        clip-path: polygon(50% 0%, 61% 10%, 75% 7%, 82% 21%, 95% 25%, 95% 40%, 100% 50%, 95% 60%, 95% 75%, 82% 79%, 75% 93%, 61% 90%, 50% 100%, 39% 90%, 25% 93%, 18% 79%, 5% 75%, 5% 60%, 0% 50%, 5% 40%, 5% 25%, 18% 21%, 25% 7%, 39% 10%);
        font-size: 1rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .discount-badge-star span { font-size: 0.75rem; font-weight: 600; }

    .saver-card-body {
        padding: 45px 15px 15px 15px;
    }

    .saver-card-title {
        font-size: 1.4rem;
        font-weight: 800;
        color: #000;
        margin-bottom: 2px;
    }

    .saver-card-subtitle {
        font-size: 0.85rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .saver-card-divider {
        height: 1px;
        background: #e0e0e0;
        margin: 15px 0;
    }

    .saver-card-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .saver-meta-item {
        display: flex;
        flex-direction: column;
    }

    .saver-meta-label {
        font-size: 0.65rem;
        text-transform: uppercase;
        color: var(--text-muted);
        letter-spacing: 0.5px;
        margin-bottom: 3px;
    }

    .saver-meta-value {
        font-size: 0.85rem;
        font-weight: 700;
        color: #000;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .saver-meta-value i.fa-star {
        color: #ffb400;
        font-size: 0.8rem;
    }

    .saver-card-footer {
        background: #ef4444;
        color: white;
        text-align: center;
        padding: 12px;
        border-radius: 0 0 11px 11px;
        margin-top: auto; /* Push to bottom */
        cursor: pointer;
        transition: background 0.2s;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
    }
    .saver-card-footer:hover { background: #dc2626; }

    .saver-price-new { font-weight: 800; font-size: 1.25rem; }
    .saver-price-old { font-weight: 500; font-size: 0.95rem; text-decoration: line-through; opacity: 0.8; }

</style>

    <div class="pt-1 pb-1 astroway-breadcrumb">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">

                    <span style="text-transform: capitalize; ">


                        <span class="text-white breadcrumbs" style="font-size: 14px; opacity: 0.9;">
                            <a href="<?php echo e(route('front.home')); ?>" style="color:white;text-decoration:none">
                                <i class="fa fa-home" style="margin-right: 5px;"></i> Home
                            </a>
                            <i class="fa fa-chevron-right mx-2" style="font-size: 10px;"></i> 
                            <span class="breadcrumbtext"><?php echo e($getAstrologer['recordList'][0]['name']); ?></span>
                        </span>

                    </span>

                </div>
            </div>
        </div>
    </div>


    <!--Report and block modal-->
     <div id="reportBlockModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-sm h-100 d-flex align-items-center">

            <!-- Modal content-->
            <div class="modal-content p-3">
                <div class="modal-header">
                    <h4 class="modal-title font-weight-bold">
                        Reason
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="reportBlockForm">
                         <?php if(authcheck()): ?>
                        <input type="hidden" name="userId" id="userId" value="<?php echo e(authcheck()['id']); ?>">
                        <?php endif; ?>
                        <input type="hidden" id="astrologerId" name="astrologerId" value="<?php echo e($getAstrologer['recordList'][0]['id']); ?>">
                        <div class="text-center">
                            <div class="form-group mt-1">

                                <textarea class="form-control" id="review" name="reason" rows="3" placeholder="Enter your reason"><?php echo e(isset($getUserHistoryReview['recordList'][0]['review']) ? $getUserHistoryReview['recordList'][0]['review'] : ''); ?></textarea>
                            </div>
                            <button class="btn btn-chat" id="reportBlockBtn">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!--End-->




    
    <style>
        /* Modern Purple Mockup Redesign for Intake Modal */
        #intake.modal .modal-content {
            border-radius: 24px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            background: #fff;
        }

        #intake.modal .modal-header {
            background: #613994; /* Primary Purple from Mockup */
            border: none;
            padding: 1.2rem 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        #intake.modal .modal-title {
            font-size: 1.5rem;
            color: #ffffff;
            font-weight: 700;
            margin-bottom: 0;
        }

        #intake.modal .btn-close-modal {
            background: rgba(255, 255, 255, 0.2);
            border: 1.5px solid rgba(255, 255, 255, 0.4);
            color: #ffffff;
            padding: 6px 20px;
            border-radius: 30px;
            font-weight: 700;
            font-size: 0.9rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        #intake.modal .btn-close-modal:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: scale(1.05);
        }

        #intake.modal .modal-body {
            padding: 2.5rem;
        }

        #intake.modal .form-group label {
            font-weight: 700;
            color: #333;
            font-size: 1rem;
            margin-bottom: 10px;
            display: block;
        }

        #intake.modal .form-control {
            height: 52px;
            border-radius: 16px;
            border: 1.5px solid #eaeaea;
            font-size: 1rem;
            color: #444;
            padding: 0 20px;
            transition: all 0.3s;
            background-color: #fff;
        }

        #intake.modal .form-control:focus {
            border-color: #613994;
            box-shadow: 0 0 0 4px rgba(97, 57, 148, 0.1);
        }

        #intake.modal .country-code-container {
            display: flex;
            border: 1.5px solid #eaeaea;
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
            height: 52px;
        }

        #intake.modal .country-code-container select {
            border: none !important;
            border-right: 1px solid #eee !important;
            border-radius: 0 !important;
            width: 90px !important;
            background: #fcfcfc !important;
            font-weight: 600;
        }

        #intake.modal .country-code-container input {
            border: none !important;
            flex: 1;
            font-weight: 500;
        }

        /* Duration Chips Styling */
        #intake.modal .duration-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 15px;
        }

        #intake.modal .duration-chips label.btn {
            border: 2px solid #ffcc29; /* Yellow Border from Mockup */
            background: #fff;
            color: #333;
            border-radius: 30px;
            padding: 10px 24px;
            font-size: 0.9rem;
            font-weight: 700;
            margin: 0;
            cursor: pointer;
            transition: all 0.3s ease;
            flex: 0 0 auto;
            text-align: center;
        }

        #intake.modal .duration-chips label.btn:hover {
            background: #ffcc29;
            color: #000;
        }

        #intake.modal .duration-chips label.btn.active {
            background: #ffcc29 !important;
            border-color: #ffcc29 !important;
            color: #000 !important;
            box-shadow: 0 4px 15px rgba(255, 204, 41, 0.3);
        }

        #intake.modal .duration-chips label.btn input {
            display: none;
        }

        /* Action Buttons */
        #intake.modal #intakeBtn {
            background: #613994; /* Theme Purple */
            border: none;
            color: #ffffff;
            font-weight: 700;
            font-size: 1.1rem;
            padding: 16px;
            border-radius: 20px;
            transition: all 0.3s;
            width: 100%;
            margin-top: 2rem;
            box-shadow: 0 8px 25px rgba(97, 57, 148, 0.3);
        }

        #intake.modal #intakeBtn:hover {
            background: #4e2e77;
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(97, 57, 148, 0.4);
        }
    </style>
    <div class="modal fade rounded mt-2 mt-md-5 " id="intake" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title font-weight-bold">Birth Details</h4>
                    <button type="button" class="btn-close-modal" data-dismiss="modal">Close</button>
                </div>
                <div class="modal-body">
                    <div class="body">
                        <div class="row ">

                            <div class="col-lg-12 col-12 ">
                                <div class="mb-3 ">

                                    <form class="px-3 font-14" method="get" action="javascript:void(0)" id="intakeForm" onsubmit="return false;">

                                        <?php if(authcheck()): ?>
                                            <input type="hidden" name="userId" value="<?php echo e(authcheck()['id']); ?>">
                                            <input type="hidden" name="countryCode"
                                                value="<?php echo e(authcheck()['countryCode']); ?>">
                                        <?php endif; ?>
                                        <input type="hidden" name="astrologerId"
                                            value="<?php echo e($getAstrologer['recordList'][0]['id']); ?>">
                                        <div class="row">
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="Name">Name<span class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                        id="Name" name="name" placeholder="Enter Name"
                                                        type="text"
                                                        value="<?php echo e($getIntakeForm['recordList'][0]['name'] ?? ''); ?>" pattern="^[a-zA-Z\s]{2,50}$" title="Name should contain only letters and be between 2 and 50 characters long." required
                                                        oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <label for="contact">Contact No<span class="color-red">*</span></label>
                                                <div class="country-code-container">
                                                    <!-- Country Code Dropdown -->
                                                    <select class="form-control" id="countryCode" name="countryCode">
                                                        <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option value="<?php echo e($country->phonecode); ?>"
                                                                <?php echo e((isset($getIntakeForm['recordList'][0]['countryCode']) && $getIntakeForm['recordList'][0]['countryCode'] == $country->phonecode) || $country->phonecode == '91' ? 'selected' : ''); ?>>
                                                                +<?php echo e($country->phonecode); ?>

                                                            </option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                                    <!-- Mobile Number Input -->
                                                    <input class="form-control" id="contact" maxlength="12"
                                                        name="phoneNumber" type="number"
                                                        value="<?php echo e($getIntakeForm['recordList'][0]['phoneNumber'] ?? ''); ?>"
                                                        placeholder="Mobile Number" required>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group">
                                                    <label for="Gender">Gender <span class="color-red">*</span></label>
                                                    <select class="form-control" id="Gender" name="gender" required>
                                                        <option value="Male"
                                                            <?php echo e(isset($getIntakeForm['recordList'][0]['gender']) && $getIntakeForm['recordList'][0]['gender'] == 'Male' ? 'selected' : ''); ?>>
                                                            Male</option>
                                                        <option value="Female"
                                                            <?php echo e(isset($getIntakeForm['recordList'][0]['gender']) && $getIntakeForm['recordList'][0]['gender'] == 'Female' ? 'selected' : ''); ?>>
                                                            Female</option>
                                                        <option value="Other"
                                                            <?php echo e(isset($getIntakeForm['recordList'][0]['gender']) && $getIntakeForm['recordList'][0]['gender'] == 'Other' ? 'selected' : ''); ?>>
                                                            Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <input type="hidden" id="latitude" name="latitude" value="<?php echo e($getIntakeForm['recordList'][0]['latitude'] ?? ''); ?>">
                                                        <input type="hidden" id="longitude" name="longitude" value="<?php echo e($getIntakeForm['recordList'][0]['longitude'] ?? ''); ?>">
                                                        <input type="hidden" id="timezone" name="timezone" value="<?php echo e($getIntakeForm['recordList'][0]['timezone'] ?? '5.5'); ?>">
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="BirthDate">Birthdate<span class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                        id="BirthDate" name="birthDate" placeholder="Enter Birthdate"
                                                        type="date" required
                                                        value="<?php echo e(isset($getIntakeForm['recordList'][0]['birthDate']) ? date('Y-m-d', strtotime($getIntakeForm['recordList'][0]['birthDate'])) : ''); ?>">
                                                </div>
                                            </div>

                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="BirthTime">Birthtime<span class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                        id="BirthTime" name="birthTime" placeholder="Enter Birthtime"
                                                        type="time"
                                                        value="<?php echo e($getIntakeForm['recordList'][0]['birthTime'] ?? ''); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="BirthPlace">Birthplace<span
                                                            class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                        id="BirthPlace" name="birthPlace" placeholder="Enter Birthplace"
                                                        type="text"
                                                        value="<?php echo e($getIntakeForm['recordList'][0]['birthPlace'] ?? ''); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="MaritalStatus">Marital Status<span
                                                            class="color-red">*</span></label>
                                                    <select class="form-control" id="MaritalStatus" name="maritalStatus" required>
                                                        <option value="Single"
                                                            <?php echo e(isset($getIntakeForm['recordList'][0]['maritalStatus']) && $getIntakeForm['recordList'][0]['maritalStatus'] == 'Single' ? 'selected' : ''); ?>>
                                                            Single</option>
                                                        <option value="Married"
                                                            <?php echo e(isset($getIntakeForm['recordList'][0]['maritalStatus']) && $getIntakeForm['recordList'][0]['maritalStatus'] == 'Married' ? 'selected' : ''); ?>>
                                                            Married</option>
                                                        <option value="Divorced"
                                                            <?php echo e(isset($getIntakeForm['recordList'][0]['maritalStatus']) && $getIntakeForm['recordList'][0]['maritalStatus'] == 'Divorced' ? 'selected' : ''); ?>>
                                                            Divorced</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="Occupation">Occupation</label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                        id="Occupation" name="occupation" placeholder="Enter Occupation"
                                                        type="text"
                                                        value="<?php echo e($getIntakeForm['recordList'][0]['occupation'] ?? ''); ?>">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="TopicOfConcern">Topic Of Concern *</label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                        id="TopicOfConcern" name="topicOfConcern"
                                                        placeholder="Enter Topic Of Concern" type="text"
                                                        value="<?php echo e($getIntakeForm['recordList'][0]['topicOfConcern'] ?? ''); ?>" required>
                                                </div>
                                            </div>

                                            <?php if(authcheck()): ?>
                                                <?php if($getAstrologer['recordList'][0]['isFreeAvailable'] != true): ?>
                                                    <input type="hidden" name="isFreeSession" value="0">
                                                    <div class="col-12 py-3">
                                                        <div class="form-group mb-0">
                                                            <label>Select Duration<span class="color-red">*</span></label>
                                                            <div class="duration-chips btn-group-toggle"
                                                                data-toggle="buttons">
                                                                <label class="btn btn-info">
                                                                    <input type="radio" name="chat_duration"
                                                                        value="300" required> 5 mins
                                                                </label>
                                                                <label class="btn btn-info">
                                                                    <input type="radio" name="chat_duration"
                                                                        value="600" required> 10 mins
                                                                </label>
                                                                <label class="btn btn-info">
                                                                    <input type="radio" name="chat_duration"
                                                                        value="900" required> 15 mins
                                                                </label>
                                                                <label class="btn btn-info">
                                                                    <input type="radio" name="chat_duration"
                                                                        value="1200" required> 20 mins
                                                                </label>
                                                                <label class="btn btn-info">
                                                                    <input type="radio" name="chat_duration"
                                                                        value="1500" required> 25 mins
                                                                </label>
                                                                <label class="btn btn-info">
                                                                    <input type="radio" name="chat_duration"
                                                                        value="1800" required> 30 mins
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php else: ?>
                                                    <input type="hidden" name="chat_duration"
                                                        value="<?php echo e($getIntakeForm['default_time']); ?>">
                                                    <input type="hidden" name="isFreeSession" value="1">
                                                <?php endif; ?>
                                            <?php endif; ?>



                                        </div>

                                        <div class="col-12 col-md-12 py-3">
                                            <div class="row">

                                                <div class="col-12 pt-md-3 text-center mt-2">
                                                    <button class="font-weight-bold ml-0 w-100 btn btn-chat"
                                                        id="loaderintakeBtn" type="button" style="display:none;"
                                                        disabled>
                                                        <span class="spinner-border spinner-border-sm" role="status"
                                                            aria-hidden="true"></span> Loading...
                                                    </button>
                                                    <button type="submit"
                                                        class="btn btn-block btn-chat px-4 px-md-5 mb-2"
                                                        id="intakeBtn">Start Chat</button>
                                                </div>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    

    

    <div class="modal fade rounded mt-2 mt-md-5 " id="callintake" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title font-weight-bold">
                        Birth Details
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body pt-0 pb-0">
                    <div class="bg-white body">
                        <div class="row ">

                            <div class="col-lg-12 col-12 ">
                                <div class="mb-3 ">

                                    <form class="px-3 font-14" method="get" action="javascript:void(0)" id="callintakeForm" onsubmit="return false;">

                                        <?php if(authcheck()): ?>
                                            <input type="hidden" name="userId" value="<?php echo e(authcheck()['id']); ?>">
                                            <input type="hidden" name="countryCode"
                                                value="<?php echo e(authcheck()['countryCode']); ?>">
                                        <?php endif; ?>
                                        <input type="hidden" name="astrologerId"
                                            value="<?php echo e($getAstrologer['recordList'][0]['id']); ?>">

                                        <input type="hidden" name="call_type" id="call_type" value="">
                                        <input type="hidden" name="astrocharge" id="astrocharge" value="">
                                        <div class="row">
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="Name">Name<span class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                        id="Name" name="name" placeholder="Enter Name"
                                                        type="text"
                                                        value="<?php echo e($getIntakeForm['recordList'][0]['name'] ?? ''); ?>" pattern="^[a-zA-Z\s]{2,50}$" title="Name should contain only letters and be between 2 and 50 characters long." required
                                                        oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <label for="profileImage">Contact No*</label>
                                                <div class="d-flex inputform country-dropdown-container" style="border: 1px solid #ddd; border-radius: 4px; overflow: hidden;">

                                                    <!-- Country Code Dropdown -->
                                                    <select class="form-control select2" id="countryCode1" name="countryCode" style="border: none; border-right: 1px solid #ddd; border-radius: 0; width: 20%;">
                                                        <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option data-country="in" value="<?php echo e($getIntakeForm['recordList'][0]['countryCode'] ?? $country->phonecode); ?>" data-ucname="India">
                                                                +<?php echo e($country->phonecode); ?> <?php echo e($country->iso); ?>

                                                            </option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                                    <!-- Mobile Number Input -->
                                                    <input class="form-control mobilenumber text-box single-line" id="contact" maxlength="12" name="phoneNumber"  type="number" value="<?php echo e($getIntakeForm['recordList'][0]['phoneNumber'] ?? ''); ?>" style="border: none; border-radius: 0; width: 130%;" required>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group">
                                                    <label for="Gender">Gender <span class="color-red">*</span></label>
                                                    <select class="form-control" id="Gender" name="gender" required>
                                                        <option value="Male"
                                                            <?php echo e(isset($getIntakeForm['recordList'][0]['gender']) && $getIntakeForm['recordList'][0]['gender'] == 'Male' ? 'selected' : ''); ?>>
                                                            Male</option>
                                                        <option value="Female"
                                                            <?php echo e(isset($getIntakeForm['recordList'][0]['gender']) && $getIntakeForm['recordList'][0]['gender'] == 'Female' ? 'selected' : ''); ?>>
                                                            Female</option>
                                                        <option value="Other"
                                                            <?php echo e(isset($getIntakeForm['recordList'][0]['gender']) && $getIntakeForm['recordList'][0]['gender'] == 'Other' ? 'selected' : ''); ?>>
                                                            Other</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="BirthDate">Birthdate<span
                                                            class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                        id="BirthDate" name="birthDate" placeholder="Enter Birthdate"
                                                        type="date"
                                                        value="<?php echo e(isset($getIntakeForm['recordList'][0]['birthDate']) ? date('Y-m-d', strtotime($getIntakeForm['recordList'][0]['birthDate'])) : ''); ?>" required>
                                                </div>
                                            </div>

                                            <input type="hidden" id="latitude1" name="latitude" value="<?php echo e($getIntakeForm['recordList'][0]['latitude'] ?? ''); ?>">
                                            <input type="hidden" id="longitude1" name="longitude" value="<?php echo e($getIntakeForm['recordList'][0]['longitude'] ?? ''); ?>">
                                            <input type="hidden" id="timezone1" name="timezone" value="<?php echo e($getIntakeForm['recordList'][0]['timezone'] ?? '5.5'); ?>">

                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="BirthTime">Birthtime<span
                                                            class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                        id="BirthTime" name="birthTime" placeholder="Enter Birthtime"
                                                        type="time"
                                                        value="<?php echo e($getIntakeForm['recordList'][0]['birthTime'] ?? ''); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="BirthPlace">Birthplace<span
                                                            class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                        id="BirthPlace1" name="birthPlace" placeholder="Enter Birthplace"
                                                        type="text"
                                                        value="<?php echo e($getIntakeForm['recordList'][0]['birthPlace'] ?? ''); ?>" required>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="MaritalStatus">Marital Status<span
                                                            class="color-red">*</span></label>
                                                    <select class="form-control" id="MaritalStatus" name="maritalStatus" required>
                                                        <option value="Single"
                                                            <?php echo e(isset($getIntakeForm['recordList'][0]['maritalStatus']) && $getIntakeForm['recordList'][0]['maritalStatus'] == 'Single' ? 'selected' : ''); ?>>
                                                            Single</option>
                                                        <option value="Married"
                                                            <?php echo e(isset($getIntakeForm['recordList'][0]['maritalStatus']) && $getIntakeForm['recordList'][0]['maritalStatus'] == 'Married' ? 'selected' : ''); ?>>
                                                            Married</option>
                                                        <option value="Divorced"
                                                            <?php echo e(isset($getIntakeForm['recordList'][0]['maritalStatus']) && $getIntakeForm['recordList'][0]['maritalStatus'] == 'Divorced' ? 'selected' : ''); ?>>
                                                            Divorced</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="Occupation">Occupation</label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                        id="Occupation" name="occupation" placeholder="Enter Occupation"
                                                        type="text"
                                                        value="<?php echo e($getIntakeForm['recordList'][0]['occupation'] ?? ''); ?>">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="TopicOfConcern">Topic Of Concern</label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                        id="TopicOfConcern" name="topicOfConcern"
                                                        placeholder="Enter Topic Of Concern" type="text"
                                                        value="<?php echo e($getIntakeForm['recordList'][0]['topicOfConcern'] ?? ''); ?>">
                                                </div>
                                            </div>

                                            <?php if(authcheck()): ?>
                                                <?php if($getAstrologer['recordList'][0]['isFreeAvailable'] != true): ?>
                                                <input type="hidden" name="isFreeSession"
                                                value="0">
                                                    <div class="col-12 py-3">
                                                        <div class="form-group mb-0">
                                                            <label>Select Time You want to call<span
                                                                    class="color-red">*</span></label><br>
                                                            <div class="btn-group-toggle" data-toggle="buttons">
                                                                <label class="btn btn-info btn-sm mt-2">
                                                                    <input type="radio" name="call_duration"
                                                                        id="call_duration300" value="300" required> 5 mins
                                                                </label>
                                                                <label class="btn btn-info btn-sm mt-2">
                                                                    <input type="radio" name="call_duration"
                                                                        id="call_duration600" value="600" required> 10 mins
                                                                </label>
                                                                <label class="btn btn-info btn-sm mt-2">
                                                                    <input type="radio" name="call_duration"
                                                                        id="call_duration900" value="900" required> 15 mins
                                                                </label>
                                                                <label class="btn btn-info btn-sm mt-2">
                                                                    <input type="radio" name="call_duration"
                                                                        id="call_duration1200" value="1200" required> 20 mins
                                                                </label>
                                                                <label class="btn btn-info btn-sm mt-2">
                                                                    <input type="radio" name="call_duration"
                                                                        id="call_duration1500" value="1500" required> 25 mins
                                                                </label>
                                                                <label class="btn btn-info btn-sm mt-2">
                                                                    <input type="radio" name="call_duration"
                                                                        id="call_duration1800" value="1800" required> 30 mins
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php else: ?>
                                                    <input type="hidden" name="call_duration"
                                                        value="<?php echo e($getIntakeForm['default_time']); ?>">
                                                    <input type="hidden" name="isFreeSession"
                                                    value="1">
                                                <?php endif; ?>
                                            <?php endif; ?>



                                        </div>

                                        <div class="col-12 col-md-12 py-3">
                                            <div class="row">

                                                <div class="col-12 pt-md-3 text-center mt-2">
                                                    <button class="font-weight-bold ml-0 w-100 btn btn-chat"
                                                        id="callloaderintakeBtn" type="button" style="display:none;"
                                                        disabled>
                                                        <span class="spinner-border spinner-border-sm" role="status"
                                                            aria-hidden="true"></span> Loading...
                                                    </button>
                                                    <button type="submit"
                                                        class="btn btn-block btn-chat px-4 px-md-5 mb-2"
                                                        id="callintakeBtn">Start Call</button>
                                                </div>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    




    <div class="expert-profile-page-new">
        <div class="container">

            <div class="row align-items-center">
                <div class="col-lg-7 col-md-12">
                    <div class="d-block d-md-flex align-items-center">
                        <!--Expert profile image and badge -->
                        <div class="profile-image position-relative mb-3 mb-md-0 mx-auto mx-md-0" style="width: 180px; height: 180px;">
                            <?php if($getAstrologer['recordList'][0]['profileImage']): ?>
                            <img class="psychicpic img-fluid" src="<?php echo e(full_asset_path($getAstrologer['recordList'][0]['profileImage'])); ?>" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="<?php echo e($getAstrologer['recordList'][0]['name']); ?>" onclick="openImage('<?php echo e($getAstrologer['recordList'][0]['profileImage']); ?>')" style="width: 100%; height: 100%; object-fit: cover;" loading="lazy"/>
                            <?php else: ?>
                                <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png')); ?>"
                                    class="psychicpic img-fluid" alt="<?php echo e($getAstrologer['recordList'][0]['name']); ?>"
                                    width="180" height="180" />
                            <?php endif; ?>
                            
                            <?php
                                $statusClass = 'offline';
                                if(($getAstrologer['recordList'][0]['chatStatus'] ?? '') == 'Online') $statusClass = 'online';
                                elseif(($getAstrologer['recordList'][0]['chatStatus'] ?? '') == 'Busy') $statusClass = 'busy';
                            ?>
                            <div class="status-badge <?php echo e($statusClass); ?>"></div>
                            
                            <div class="position-absolute" style="top: -10px; right: -10px;">
                                <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/images/deals/seal.png')); ?>"
                                    width="50" height="50" />
                            </div>
                        </div>

                        <!-- Expert Information -->
                        <div class="ml-md-4 expert-info-container text-center text-md-left">
                            <div class="d-flex align-items-center justify-content-center justify-content-md-start mb-2">
                                <h1 class="expert-name mb-0 text-white">
                                    <?php echo e($getAstrologer['recordList'][0]['name']); ?>

                                </h1>
                                
                                <div class="follow-actions ml-3">
                                    <?php if(authcheck()): ?>
                                        <?php if(!$getfollower): ?>
                                        <form id="followastro" class="m-0">
                                            <input type="hidden" name="astrologerId"
                                            value="<?php echo e($getAstrologer['recordList'][0]['id']); ?>">
                                            <a class="btn-follow-premium" role="button" id="btnFollow" >
                                                <i class="fas fa-plus"></i> <span>Follow</span>
                                            </a>
                                        </form>
                                        <?php else: ?>
                                        <form id="unfollowfollowastro" class="m-0">
                                            <input type="hidden" name="astrologerId"
                                            value="<?php echo e($getAstrologer['recordList'][0]['id']); ?>">
                                            <a class="btn-follow-premium" role="button" id="btnUnFollow" >
                                                <i class="fas fa-check"></i> <span>Unfollow</span>
                                            </a>
                                        </form>
                                        <?php endif; ?>
                                        
                                        <?php if($getAstrologer['recordList'][0]['isBlock']==true): ?>
                                        <form id="unblockastrologer" class="mt-2">
                                            <input type="hidden" name="astrologerId" value="<?php echo e($getAstrologer['recordList'][0]['id']); ?>">
                                            <a class="btn-follow-premium" role="button" id="btnunBlock">
                                                <span>Unblock</span>
                                            </a>
                                        </form>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="expert-skills">
                                <?php $__currentLoopData = $getAstrologer['recordList'][0]['primarySkill']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $primarySkill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="mr-2"><?php echo e($primarySkill['name']); ?></span> <?php if(!$loop->last): ?> | <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <div class="languages mb-3 opacity-75 list-inline" style="font-size: 0.95rem;">
                                <i class="fas fa-language mr-1"></i>
                                <?php $__currentLoopData = $getAstrologer['recordList'][0]['languageKnown']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="list-inline-item mr-1 text-white"><?php echo e($language['languageName']); ?><?php echo e(!$loop->last ? ',' : ''); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>

                            <div class="expert-stats">
                                <div class="stat-item">
                                    <i class="fas fa-star"></i>
                                    <?php
                                        $totalReviews = count($getAstrologer['recordList'][0]['review']);
                                        $totalRating = 0;
                                        foreach ($getAstrologer['recordList'][0]['review'] as $review) { $totalRating += $review['rating']; }
                                        $averageRating = ($totalReviews > 0) ? round($totalRating / $totalReviews, 1) : 0;
                                    ?>
                                    <strong><?php echo e($averageRating); ?></strong> (<?php echo e($getAstrologer['recordList'][0]['ratingcount']); ?> reviews)
                                </div>
                                <div class="stat-item">
                                    <i class="fas fa-briefcase"></i>
                                    <span><?php echo e($getAstrologer['recordList'][0]['experienceInYears']); ?> Years Exp.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 col-md-12 mt-4 mt-lg-0">
                    <div class="action-buttons-grid">
                        <!-- Chat Button Logic -->
                        <?php if($getAstrologer['recordList'][0]['chatStatus']=='Busy' || $getAstrologer['recordList'][0]['chatStatus']=='Offline' || empty($getAstrologer['recordList'][0]['chatStatus'])): ?>
                            <div class="btn-action-premium expert-<?php echo e(strtolower($getAstrologer['recordList'][0]['chatStatus'] ?? 'offline')); ?> disabled">
                                <span class="btn-label">
                                    <i class="fas fa-comment-dots"></i>
                                    <span>Chat (<?php echo e($getAstrologer['recordList'][0]['chatStatus'] ?? 'Offline'); ?>)</span>
                                </span>
                                <span class="btn-price">
                                    <span class="price">
                                        <?php if($walletType == 'coin'): ?> <img src="<?php echo e(asset($coinIcon)); ?>" width="15"> <?php else: ?> <?php echo e($currency['value']); ?> <?php endif; ?>
                                        <?php echo e($getAstrologer['recordList'][0]['charge']); ?>/min
                                    </span>
                                </span>
                            </div>
                        <?php elseif($getAstrologer['recordList'][0]['chat_sections']==0 || $chatsection['value']==0): ?>
                            <div class="btn-action-premium expert-busy disabled">
                                <span class="btn-label">
                                    <i class="fas fa-comment-dots"></i> <span>Chat</span>
                                </span>
                                <span class="btn-price">
                                    <span class="price">Disabled</span>
                                </span>
                            </div>
                        <?php else: ?>
                            <a class="btn-action-premium" data-toggle="modal" role="button" id="chat-btn"
                                <?php if(!authcheck()): ?> data-target="#loginSignUp" <?php else: ?> data-target="#intake" <?php endif; ?>>
                                <span class="btn-label">
                                    <i class="fas fa-comment-dots"></i> <span>Chat Now</span>
                                </span>
                                <span class="btn-price">
                                    <?php if($getAstrologer['recordList'][0]['isFreeAvailable'] == true): ?>
                                        <span class="original-price">
                                            <?php if($walletType == 'coin'): ?> <img src="<?php echo e(asset($coinIcon)); ?>" width="12"> <?php else: ?> <?php echo e($currency['value']); ?> <?php endif; ?>
                                            <?php echo e($getAstrologer['recordList'][0]['charge']); ?>/min
                                        </span>
                                        <span class="price text-success">FREE</span>
                                    <?php else: ?>
                                        <span class="price">
                                            <?php if($walletType == 'coin'): ?> <img src="<?php echo e(asset($coinIcon)); ?>" width="15"> <?php else: ?> <?php echo e($currency['value']); ?> <?php endif; ?>
                                            <?php echo e($getAstrologer['recordList'][0]['charge']); ?>/min
                                        </span>
                                    <?php endif; ?>
                                </span>
                            </a>
                        <?php endif; ?>

                        <!-- Audio Call Button Logic -->
                        <?php if($getAstrologer['recordList'][0]['callStatus']=='Busy' || $getAstrologer['recordList'][0]['callStatus']=='Offline' || empty($getAstrologer['recordList'][0]['callStatus'])): ?>
                            <div class="btn-action-premium expert-<?php echo e(strtolower($getAstrologer['recordList'][0]['callStatus'] ?? 'offline')); ?> disabled">
                                <span class="btn-label">
                                    <i class="fas fa-phone-alt"></i>
                                    <span>Audio Call (<?php echo e($getAstrologer['recordList'][0]['callStatus'] ?? 'Offline'); ?>)</span>
                                </span>
                                <span class="btn-price">
                                    <span class="price">
                                        <?php if($walletType == 'coin'): ?> <img src="<?php echo e(asset($coinIcon)); ?>" width="15"> <?php else: ?> <?php echo e($currency['value']); ?> <?php endif; ?>
                                        <?php echo e($getAstrologer['recordList'][0]['charge']); ?>/min
                                    </span>
                                </span>
                            </div>
                        <?php elseif($getAstrologer['recordList'][0]['call_sections']==0 || $callsection['value']==0): ?>
                            <div class="btn-action-premium expert-busy disabled">
                                <span class="btn-label">
                                    <i class="fas fa-phone-alt"></i> <span>Audio Call</span>
                                </span>
                                <span class="btn-price">
                                    <span class="price">Disabled</span>
                                </span>
                            </div>
                        <?php else: ?>
                            <a class="btn-action-premium" role="button" data-toggle="modal" id="audio-call-btn"
                                <?php if(!authcheck()): ?> data-target="#loginSignUp" <?php else: ?> data-target="#callintake" <?php endif; ?>>
                                <span class="btn-label">
                                    <i class="fas fa-phone-alt"></i> <span>Audio Call</span>
                                </span>
                                <span class="btn-price">
                                    <?php if($getAstrologer['recordList'][0]['isFreeAvailable'] == true): ?>
                                        <span class="original-price">
                                            <?php if($walletType == 'coin'): ?> <img src="<?php echo e(asset($coinIcon)); ?>" width="12"> <?php else: ?> <?php echo e($currency['value']); ?> <?php endif; ?>
                                            <?php echo e($getAstrologer['recordList'][0]['charge']); ?>/min
                                        </span>
                                        <span class="price text-success">FREE</span>
                                    <?php else: ?>
                                        <span class="price">
                                            <?php if($walletType == 'coin'): ?> <img src="<?php echo e(asset($coinIcon)); ?>" width="15"> <?php else: ?> <?php echo e($currency['value']); ?> <?php endif; ?>
                                            <?php echo e($getAstrologer['recordList'][0]['charge']); ?>/min
                                        </span>
                                    <?php endif; ?>
                                </span>
                            </a>
                        <?php endif; ?>

                        <!-- Video Call Button Logic -->
                        <?php if($getAstrologer['recordList'][0]['callStatus']=='Busy' || $getAstrologer['recordList'][0]['callStatus']=='Offline' || empty($getAstrologer['recordList'][0]['callStatus'])): ?>
                            <div class="btn-action-premium expert-<?php echo e(strtolower($getAstrologer['recordList'][0]['callStatus'] ?? 'offline')); ?> disabled">
                                <span class="btn-label">
                                    <i class="fas fa-video"></i>
                                    <span>Video Call (<?php echo e($getAstrologer['recordList'][0]['callStatus'] ?? 'Offline'); ?>)</span>
                                </span>
                                <span class="btn-price">
                                    <span class="price">
                                        <?php if($walletType == 'coin'): ?> <img src="<?php echo e(asset($coinIcon)); ?>" width="15"> <?php else: ?> <?php echo e($currency['value']); ?> <?php endif; ?>
                                        <?php echo e($getAstrologer['recordList'][0]['videoCallRate']); ?>/min
                                    </span>
                                </span>
                            </div>
                        <?php elseif($getAstrologer['recordList'][0]['call_sections']==0 || $callsection['value']==0): ?>
                            <div class="btn-action-premium expert-busy disabled">
                                <span class="btn-label">
                                    <i class="fas fa-video"></i> <span>Video Call</span>
                                </span>
                                <span class="btn-price">
                                    <span class="price">Disabled</span>
                                </span>
                            </div>
                        <?php else: ?>
                            <a class="btn-action-premium" role="button" data-toggle="modal" id="video-call-btn"
                                <?php if(!authcheck()): ?> data-target="#loginSignUp" <?php else: ?> data-target="#callintake" <?php endif; ?>>
                                <span class="btn-label">
                                    <i class="fas fa-video"></i> <span>Video Call</span>
                                </span>
                                <span class="btn-price">
                                    <?php if($getAstrologer['recordList'][0]['isFreeAvailable'] == true): ?>
                                        <span class="original-price">
                                            <?php if($walletType == 'coin'): ?> <img src="<?php echo e(asset($coinIcon)); ?>" width="12"> <?php else: ?> <?php echo e($currency['value']); ?> <?php endif; ?>
                                            <?php echo e($getAstrologer['recordList'][0]['videoCallRate']); ?>/min
                                        </span>
                                        <span class="price text-success">FREE</span>
                                    <?php else: ?>
                                        <span class="price">
                                            <?php if($walletType == 'coin'): ?> <img src="<?php echo e(asset($coinIcon)); ?>" width="15"> <?php else: ?> <?php echo e($currency['value']); ?> <?php endif; ?>
                                            <?php echo e($getAstrologer['recordList'][0]['videoCallRate']); ?>/min
                                        </span>
                                    <?php endif; ?>
                                </span>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dropdown for Report/Block -->
    <?php if(authcheck() && $getAstrologer['recordList'][0]['isBlock']==false): ?>
    <div class="container text-right py-2 mr-3" style="margin-top: -30px; position: relative; z-index: 100;">
        <span class="dropdown">
            <a href="#" class="text-white opacity-75" id="optionsDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="font-size: 1.2rem;">
                <i class="fas fa-ellipsis-h"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow-lg border-0" aria-labelledby="optionsDropdown" style="border-radius: 12px;">
                <a class="dropdown-item py-2" id="reportBlock" href="#" data-toggle="modal" data-target="#reportBlockModal">
                    <i class="fas fa-flag mr-2 text-danger"></i> Report and Block
                </a>
            </div>
        </span>
    </div>
    <?php endif; ?>

    <div class="container profile-tabs-container">
        <div class="row">
            <div class="col-lg-8">
                <!-- About Section -->
                <div class="modern-card">
                    <h2 class="section-title">
                        <i class="fas fa-info-circle"></i> About <?php echo e($getAstrologer['recordList'][0]['name']); ?>

                    </h2>
                    <div class="profile-about-text mb-4" style="color: var(--text-muted); line-height: 1.8; font-size: 1.05rem;">
                        <?php echo $getAstrologer['recordList'][0]['loginBio'] ?? 'Information not available'; ?>

                    </div>

                    <h3 class="section-title mt-5">
                        <i class="fas fa-award"></i> Specialization
                    </h3>
                    <div class="skill-list">
                        <?php $__currentLoopData = $getAstrologer['recordList'][0]['astrologerCategoryId']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span class="skill-badge"><?php echo e($category['name']); ?></span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                    <h3 class="section-title mt-5">
                        <i class="fas fa-graduation-cap"></i> Experience & Qualification
                    </h3>
                    <div class="qualification-text" style="color: var(--text-muted); line-height: 1.8; font-size: 1.05rem;">
                        <p>
                            I am a practicing Astrology in 
                            <strong>
                                <?php if(!empty($getAstrologer['recordList'][0]['primarySkill'])): ?>
                                    <?php echo e(collect($getAstrologer['recordList'][0]['primarySkill'])->pluck('name')->implode(', ')); ?>

                                <?php endif; ?>
                            </strong>
                            with an experience of more than <strong><?php echo e($getAstrologer['recordList'][0]['experienceInYears']); ?></strong> years now. 
                            I obtained my <strong><?php echo e($getAstrologer['recordList'][0]['degree']); ?></strong> degree from 
                            <strong><?php echo e($getAstrologer['recordList'][0]['college']); ?></strong> college.
                        </p>
                    </div>

                    <!-- Reviews Section -->
                    <div class="mt-5 pt-4" id="review">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="section-title m-0 border-0 p-0">
                                <i class="fas fa-star text-warning"></i> Reviews (<?php echo e($getAstrologer['recordList'][0]['ratingcount']); ?>)
                            </h3>
                            <?php if($getAstrologer['recordList'][0]['rating'] > 0): ?>
                            <div class="overall-rating text-warning font-weight-bold" style="font-size: 1.2rem;">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <?php if($i <= $averageRating): ?>
                                        <i class="fas fa-star"></i>
                                    <?php else: ?>
                                        <i class="far fa-star"></i>
                                    <?php endif; ?>
                                <?php endfor; ?>
                                <span class="ml-2 text-dark"><?php echo e(round($averageRating, 1)); ?></span>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="review-list">
                            <?php if($getAstrologer['recordList'][0]['rating'] > 0): ?>
                                <?php $__currentLoopData = $getAstrologer['recordList'][0]['review']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="review-item">
                                        <div class="review-header">
                                            <div class="user-meta">
                                                <div class="user-avatar">
                                                    <?php if($review['profile']): ?>
                                                        <img src="<?php echo e(full_asset_path($review['profile'])); ?>" alt="<?php echo e($review['userName']); ?>">
                                                    <?php else: ?>
                                                        <span class="text-white font-weight-bold"><?php echo e(substr($review['userName'] ?? 'A', 0, 1)); ?></span>
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <div class="user-name"><?php echo e($review['userName'] ? $review['userName'] : 'Anonymous'); ?></div>
                                                    <div class="review-rating">
                                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                                            <?php if($i <= $review['rating']): ?>
                                                                <small class="fas fa-star"></small>
                                                            <?php else: ?>
                                                                <small class="far fa-star"></small>
                                                            <?php endif; ?>
                                                        <?php endfor; ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="review-date small text-muted">Verified</div>
                                        </div>
                                        <p class="review-text m-0 mt-2">
                                            <?php echo e($review['review']); ?>

                                        </p>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <div class="text-center py-4 bg-light rounded-lg">
                                    <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">No reviews found for this expert yet.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                
                <!-- Package Cards (Dynamically Calculated) -->
                <div class="saver-cards-container">
                    <?php
                        $astrologerCharge = floatval($getAstrologer['recordList'][0]['charge'] ?? 0);
                        $rating = $getAstrologer['recordList'][0]['rating'] ?? 5;
                        
                        // Premium Saver Pack values
                        $premiumMins = $getAstrologer['recordList'][0]['premium_pack_mins'] ?? 30;
                        $premiumDiscount = $getAstrologer['recordList'][0]['premium_pack_discount'] ?? 10;
                        $premiumOriginal = $astrologerCharge * $premiumMins;
                        $premiumNew = $premiumOriginal - ($premiumOriginal * $premiumDiscount / 100);
                        
                        // Instant Saver Deal values
                        $instantMins = $getAstrologer['recordList'][0]['instant_pack_mins'] ?? 15;
                        $instantDiscount = $getAstrologer['recordList'][0]['instant_pack_discount'] ?? 5;
                        $instantOriginal = $astrologerCharge * $instantMins;
                        $instantNew = $instantOriginal - ($instantOriginal * $instantDiscount / 100);
                    ?>

                    <!-- Card 1: Premium Saver Pack -->
                    <div class="saver-pack-card">
                        <div class="saver-ribbon premium">Premium Saver Pack</div>
                        <div class="discount-badge-star">
                            <?php echo e($premiumDiscount); ?>% <span>Off</span>
                        </div>
                        <div class="saver-card-body">
                            <h4 class="saver-card-title"><?php echo e($premiumMins); ?> Minutes</h4>
                            <div class="saver-card-subtitle">
                                <i class="far fa-clock"></i> Session
                            </div>
                            <div class="saver-card-divider"></div>
                            <div class="saver-card-meta">
                                <div class="saver-meta-item">
                                    <span class="saver-meta-label">RATING</span>
                                    <span class="saver-meta-value">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <?php if($i <= $rating): ?>
                                                <i class="fas fa-star"></i>
                                            <?php else: ?>
                                                <i class="far fa-star" style="color:#d1d5db;"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </span>
                                </div>
                                <div class="saver-meta-item text-right">
                                    <span class="saver-meta-label">CONNECT VIA</span>
                                    <span class="saver-meta-value"><i class="fas fa-comments"></i> Chat</span>
                                </div>
                            </div>
                        </div>
                        <div class="saver-card-footer" onclick="window.location.href='#intake'" data-toggle="modal">
                            <span class="saver-price-new"><?php if($walletType == 'coin'): ?><img src="<?php echo e(asset($coinIcon)); ?>" width="15"><?php else: ?><?php echo e($currency['value']); ?><?php endif; ?><?php echo e(round($premiumNew)); ?></span>
                            <span class="saver-price-old"><?php if($walletType == 'coin'): ?><img src="<?php echo e(asset($coinIcon)); ?>" width="12"><?php else: ?><?php echo e($currency['value']); ?><?php endif; ?><?php echo e(round($premiumOriginal)); ?></span>
                        </div>
                    </div>

                    <!-- Card 2: Instant Saver Deal -->
                    <div class="saver-pack-card">
                        <div class="saver-ribbon instant">Instant Saver Deal</div>
                        <div class="discount-badge-star">
                            <?php echo e($instantDiscount); ?>% <span>Off</span>
                        </div>
                        <div class="saver-card-body">
                            <h4 class="saver-card-title"><?php echo e($instantMins); ?> Minutes</h4>
                            <div class="saver-card-subtitle">
                                <i class="far fa-clock"></i> Session
                            </div>
                            <div class="saver-card-divider"></div>
                            <div class="saver-card-meta">
                                <div class="saver-meta-item">
                                    <span class="saver-meta-label">RATING</span>
                                    <span class="saver-meta-value">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <?php if($i <= $rating): ?>
                                                <i class="fas fa-star"></i>
                                            <?php else: ?>
                                                <i class="far fa-star" style="color:#d1d5db;"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </span>
                                </div>
                                <div class="saver-meta-item text-right">
                                    <span class="saver-meta-label">CONNECT VIA</span>
                                    <span class="saver-meta-value"><i class="fas fa-comments"></i> Chat</span>
                                </div>
                            </div>
                        </div>
                        <div class="saver-card-footer" onclick="window.location.href='#intake'" data-toggle="modal">
                            <span class="saver-price-new"><?php if($walletType == 'coin'): ?><img src="<?php echo e(asset($coinIcon)); ?>" width="15"><?php else: ?><?php echo e($currency['value']); ?><?php endif; ?><?php echo e(round($instantNew)); ?></span>
                            <span class="saver-price-old"><?php if($walletType == 'coin'): ?><img src="<?php echo e(asset($coinIcon)); ?>" width="12"><?php else: ?><?php echo e($currency['value']); ?><?php endif; ?><?php echo e(round($instantOriginal)); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Gift Section -->
                <div class="modern-card p-4">
                    <h3 class="section-title" style="font-size: 1.15rem;">
                        <i class="fas fa-gift text-danger"></i> Send Gift
                        <a href="javascript:void(0);" data-toggle="modal" data-target="#giftInfoModal" class="ml-auto text-muted" style="font-size: 0.9rem;">
                            <i class="fas fa-info-circle"></i>
                        </a>
                    </h3>
                    
                    <form id="giftForm">
                        <div class="gift-card-scroller gift-horizontal-scroll">
                            <?php $__currentLoopData = $getGift['recordList']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gift): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="gift-item loadGiftItem" data-gift-id="<?php echo e($gift['id']); ?>" data-gift-amount="<?php echo e($gift['amount']); ?>">
                                    <img src="<?php echo e(full_asset_path($gift['image'])); ?>" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="<?php echo e($gift['name']); ?>" loading="lazy"/>
                                    <div class="gift-name"><?php echo e($gift['name']); ?></div>
                                    <div class="gift-amount text-nowrap">
                                        <?php if($walletType == 'coin'): ?> <img src="<?php echo e(asset($coinIcon)); ?>" width="12"> <?php else: ?> <?php echo e($currency['value']); ?> <?php endif; ?>
                                        <?php echo e($gift['amount']); ?>

                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        
                        <input type="hidden" name="astrologerId" value="<?php echo e($getAstrologer['recordList'][0]['id']); ?>">
                        <input type="hidden" name="giftId" value="">
                        <input type="hidden" name="giftamount" id="giftamount" value="">

                        <div class="text-center mt-3">
                            <?php if(authcheck()): ?>
                                <button type="button" class="btn btn-chat btn-block py-3 font-weight-bold shadow-sm send-gift" id="send-gift" style="border-radius: 12px; background: var(--theme-purple); color: white;">
                                    Send Gift
                                </button>
                                <button class="btn btn-chat btn-block py-3 font-weight-bold shadow-sm send-gift" id="send-giftBtn" type="button" style="display:none; border-radius: 12px;" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...
                                </button>
                            <?php else: ?>
                                <a class="btn btn-chat btn-block py-3 font-weight-bold shadow-sm send-gift" id="send-gift" role="button" data-toggle="modal" data-target="#loginSignUp" style="border-radius: 12px; background: var(--theme-purple); color: white;">
                                    Login to Send Gift
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- Availability Section -->
                <div class="modern-card p-4 mt-4">
                    <h3 class="section-title" style="font-size: 1.15rem;">
                        <i class="fas fa-calendar-alt text-primary"></i> Availability
                    </h3>
                    <div class="availability-list mt-3">
                        <?php if(!empty($getAstrologer['recordList']) && !empty($getAstrologer['recordList'][0]['astrologerAvailability'])): ?>
                            <?php $__currentLoopData = $getAstrologer['recordList'][0]['astrologerAvailability']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $astrologerAvailability): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $dayName = \Carbon\Carbon::parse($astrologerAvailability['day'])->format('l');
                                    $date = \Carbon\Carbon::parse($astrologerAvailability['day'])->format('M d');
                                    $isToday = \Carbon\Carbon::parse($astrologerAvailability['day'])->isToday();
                                ?>
                                <div class="d-flex align-items-center justify-content-between mb-3 p-2 rounded <?php echo e($isToday ? 'bg-light border' : ''); ?>">
                                    <div>
                                        <div class="font-weight-bold <?php echo e($isToday ? 'text-purple' : ''); ?>"><?php echo e($dayName); ?></div>
                                        <div class="small text-muted"><?php echo e($date); ?></div>
                                    </div>
                                    <div class="text-right">
                                        <?php if(!empty($astrologerAvailability['time']) && !empty($astrologerAvailability['time'][0])): ?>
                                            <div class="badge badge-success px-3 py-2" style="border-radius: 50px; background: var(--theme-purple-light);">
                                                <?php echo e($astrologerAvailability['time'][0]['fromTime']); ?> - <?php echo e($astrologerAvailability['time'][0]['toTime']); ?>

                                            </div>
                                        <?php else: ?>
                                            <div class="badge badge-light text-muted px-3 py-2">Offline</div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Verified Badge Card -->
                <div class="modern-card p-4 mt-4 text-center border-0" style="background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%); color: white;">
                    <i class="fas fa-shield-alt fa-3x mb-3 opacity-75"></i>
                    <h4 class="font-weight-bold">100% Verified Profile</h4>
                    <p class="small mb-0 opacity-75">All details and certifications of this expert have been verified by our team for accurate consultations.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Gift Info Modal -->
    <div id="giftInfoModal" class="modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 20px; overflow: hidden; border: none;">
                <div class="modal-header bg-light">
                    <h4 class="modal-title font-weight-bold">How does it work?</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4">
                    <ul class="list-unstyled">
                        <li class="d-flex mb-3">
                            <i class="fas fa-check-circle text-success mt-1 mr-3"></i>
                            <p class="mb-0">Users can send virtual gifts to the <?php echo e(ucfirst($professionTitle)); ?>s voluntarily.</p>
                        </li>
                        <li class="d-flex mb-3">
                            <i class="fas fa-check-circle text-success mt-1 mr-3"></i>
                            <p class="mb-0">The company does not guarantee any service in exchange of these gifts.</p>
                        </li>
                        <li class="d-flex mb-3">
                            <i class="fas fa-check-circle text-success mt-1 mr-3"></i>
                            <p class="mb-0">These gifts are non-refundable and non-transferable.</p>
                        </li>
                    </ul>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-chat btn-block py-2" data-dismiss="modal" style="background: var(--theme-purple); color: white; border-radius: 12px;">Got it</button>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<?php
$apikey = DB::table('systemflag')->where('name', 'googleMapApiKey')->first();
?>
<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo e($apikey->value); ?>&libraries=places">
</script>
<script>
        <?php if(authcheck()): ?>
         $(document).ready(function() {
            $('.select2').select2({
                width: '100%' // Ensure Select2 dropdown takes full width of the parent
            });
        });
        <?php endif; ?>
        function initializeAutocomplete(inputId, latitudeId, longitudeId) {
    var input = document.getElementById(inputId);
    var autocomplete = new google.maps.places.Autocomplete(input);
    var latitude = document.getElementById(latitudeId);
    var longitude = document.getElementById(longitudeId);

    autocomplete.addListener('place_changed', function() {
        var place = autocomplete.getPlace();
        if (place.hasOwnProperty('place_id')) {
            if (!place.geometry) {
                return;
            }
            latitude.value = place.geometry.location.lat();
            longitude.value = place.geometry.location.lng();
        } else {
            var service = new google.maps.places.PlacesService(document.createElement('div'));
            service.textSearch({
                query: place.name
            }, function(results, status) {
                if (status == google.maps.places.PlacesServiceStatus.OK) {
                    latitude.value = results[0].geometry.location.lat();
                    longitude.value = results[0].geometry.location.lng();
                }
            });
        }
    });
}

// Initialize when the page loads
initializeAutocomplete('BirthPlace', 'latitude', 'longitude');
initializeAutocomplete('BirthPlace1', 'latitude1', 'longitude1');


</script>

    <script>

        $(document).ready(function() {
            const openRequestType = "<?php echo e(request('open')); ?>";

            if (openRequestType === 'chat') {
                <?php if(authcheck()): ?>
                    $('#intake').modal('show');
                <?php else: ?>
                    $('#loginSignUp').modal('show');
                <?php endif; ?>
            }

            if (openRequestType === 'call') {
                <?php if(authcheck()): ?>
                    $('#callintake').modal('show');
                <?php else: ?>
                    $('#loginSignUp').modal('show');
                <?php endif; ?>
            }

            $('.loadGiftItem').on('click', function() {
                $('.loadGiftItem').css({
                    'box-shadow': '',
                    'background': ''
                });
                $(this).css({
                    'box-shadow': '0px 3px 6px #E7F1FF',
                    'background': '#E7F1FF'
                });

                var selectedGiftId = $(this).data('gift-id');
                 var giftamount = $(this).data('gift-amount');

                $('input[name="giftId"]').val(selectedGiftId);
                $('input[name="giftamount"]').val(giftamount);
            });



            $('#send-gift').click(function(e) {
                e.preventDefault();

                var textarea = document.getElementById("giftamount").value;
                // Check if textarea is empty and prevent form submission
                if (textarea.trim() === "") {
                    toastr.error('Please select a gift🎁');
                    event.preventDefault(); // Prevent form submission if empty
                    return;
                }
                var giftamount=$("#giftamount").val();
                // console.log(giftamount);return false;
                <?php
                    use Symfony\Component\HttpFoundation\Session\Session;
                    $session = new Session();
                    $token = $session->get('token');

                $wallet_amount = '';
                if (authcheck()) {
                    $wallet_amount = $walletAmount;
                }

                ?>

                var wallet_amount = "<?php echo e($wallet_amount); ?>";

                $('#send-gift').hide();
                $('#send-giftBtn').show();
                setTimeout(function() {
                    $('#send-gift').show();
                    $('#send-giftBtn').hide();
                }, 7000);


                var formData = $('#giftForm').serialize();

                // console.log(parseInt(giftamount),'giftamnt');
                // console.log(parseInt(wallet_amount), 'waltamnt');
              if (parseInt(giftamount) > parseInt(wallet_amount)) {
                  toastr.error('Insufficient Balance');
                  window.location.href="<?php echo e(route('front.walletRecharge')); ?>"
                //   console.log("hhh");
              return false;

              }

                $.ajax({
                    url: '<?php echo e(route('api.sendGifts', ['token' => $token])); ?>',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        toastr.success('Gift Sent Successfully');
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                    },
                    error: function(xhr, status, error) {
                        toastr.error(xhr.responseText);
                    }
                });
            });

            // Follow
            $('#btnFollow').click(function(e) {
                e.preventDefault();

                <?php
                    $token = $session->get('token');
                ?>

                var formData = $('#followastro').serialize();
                $.ajax({
                    url: '<?php echo e(route('api.addFollowing', ['token' => $token])); ?>',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        toastr.success('Followed Successfully');
                        setTimeout(function() {
                            window.location.reload();
                        }, 1000);
                    },
                    error: function(xhr, status, error) {
                        toastr.error(xhr.responseText);
                    }
                });
            });

            // Unfollow
            $('#btnUnFollow').click(function(e) {
                e.preventDefault();
                <?php
                    $token = $session->get('token');
                ?>

                var formData = $('#unfollowfollowastro').serialize();
                $.ajax({
                    url: '<?php echo e(route('api.updateFollowing', ['token' => $token])); ?>',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        toastr.success('UnFollowed Successfully');
                        setTimeout(function() {
                            window.location.reload();
                        }, 1000);
                    },
                    error: function(xhr, status, error) {
                        toastr.error(xhr.responseText);
                    }
                });
            });


        });
    </script>

    
    <script>
        const firestore = firebase.firestore();
        // Function to send a message
        function sendMessage(senderId, receiverId, message, isEndMessage, attachementPath) {
            const chatRef = firestore.collection('chats').doc(`${receiverId}_${senderId}`).collection('userschat').doc(
                receiverId).collection('messages');
            const timestamp = new Date();
            // Generate a unique ID for the message
            const messageId = chatRef.doc().id;

            chatRef.doc(messageId).set({
                    id: null,
                    createdAt: timestamp,
                    invitationAcceptDecline: null,
                    isDelete: false,
                    isEndMessage: isEndMessage,
                    isRead: false,
                    messageId: messageId,
                    reqAcceptDecline: null,
                    status: null,
                    updatedAt: timestamp,
                    url: null,
                    userId1: senderId,
                    userId2: receiverId,
                    message: message,
                    attachementPath: attachementPath, // Pass attachementPath to the message object
                })
                .then(() => {
                    // console.log("Message sent with ID: ", messageId);
                })
                .catch((error) => {
                    console.error("Error sending message: ", error);
                });
        }




        $(document).ready(function() {
            $('#intakeBtn').click(function(e) {
                e.preventDefault();

                var form = document.getElementById('intakeForm');
                if (form.checkValidity() === false) {
                    form.reportValidity();
                    return;
                }

                $('#intakeBtn').hide();
                $('#loaderintakeBtn').show();
                setTimeout(function() {
                    $('#intakeBtn').show();
                    $('#loaderintakeBtn').hide();
                }, 3000);

                var astrocharge = <?php echo e($getAstrologer['recordList'][0]['charge']); ?>;
                
                <?php
                $wallet_amount = 0;
                if (authcheck()) {
                    $wallet_amount = $walletAmount ?? 0;
                }
                ?>

                var formData = $('#intakeForm').serialize();

                // Parse form data as URL parameters
                var urlParams = new URLSearchParams(formData);
                var chat_duration = parseInt(urlParams.get('chat_duration'));
                var chat_duration_minutes = Math.ceil(chat_duration / 60);

                var total_charge = Number(astrocharge) * Number(chat_duration_minutes);
                var isFreeAvailable = "<?php echo e($getAstrologer['recordList'][0]['isFreeAvailable']); ?>";
                var wallet_amount = Number("<?php echo e($wallet_amount); ?>");

                // for message send (prepared but not sent here as we redirect anyway)
                var astrologerId="<?php echo e($getAstrologer['recordList'][0]['id']); ?>";

                $.ajax({
                    url: "<?php echo e(route('api.checkChatSessionTaken', ['token' => $token])); ?>",
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (!response.recordList)
                            chatRequestWallet();
                        else
                            toastr.error('Your request is already there');
                    },
                    error: function(xhr, status, error) {
                        toastr.error(xhr.responseText);
                    }
                });

                function chatRequestWallet() {
                    // Check if free chat is available and wallet has sufficient balance
                    if (isFreeAvailable != true) {
                        if (total_charge <= wallet_amount) {
                            AddChatRequestFunc(formData);
                        } else {
                            toastr.error('Insufficient balance. Please recharge your wallet.');
                            window.location.href="<?php echo e(route('front.walletRecharge')); ?>"
                        }
                    } else {
                        AddChatRequestFunc(formData);
                    }
                }

                function AddChatRequestFunc(formData) {
                    $.ajax({
                        url: "<?php echo e(route('api.addChatRequest', ['token' => $token])); ?>",
                        type: 'POST',
                        data: formData,
                        success: function(response) {
                            $.ajax({
                                url: "<?php echo e(route('api.intakeForm', ['token' => $token])); ?>",
                                type: 'POST',
                                data: formData,
                                success: function(intakeResponse) {
                                    toastr.success('Chat request sent successfully.');
                                    window.location.href = "<?php echo e(route('front.chat')); ?>" + "?astrologerId=<?php echo e($getAstrologer['recordList'][0]['id']); ?>&chatId=" + response.chatId;
                                },
                                error: function(xhr, status, error) {
                                    if (xhr.responseJSON && xhr.responseJSON.recordList && xhr.responseJSON.recordList.message) {
                                        toastr.error(xhr.responseJSON.recordList.message);
                                    } else {
                                        toastr.error(xhr.responseText);
                                    }
                                }
                            });
                        },
                        error: function(xhr, status, error) {
                            if (xhr.responseJSON && xhr.responseJSON.recordList && xhr.responseJSON.recordList.message) {
                                toastr.error(xhr.responseJSON.recordList.message);
                            } else {
                                toastr.error(xhr.responseText);
                            }
                        }
                    });
                }
            });
        });
    </script>

    <script>
        $(document).ready(function() {


            $('#audio-call-btn').click(function() {
                $("#call_type").val("10");
                $("#astrocharge").val("<?php echo e($getAstrologer['recordList'][0]['charge']); ?>");

            });

            $('#video-call-btn').click(function() {
                $("#call_type").val("11");
                $("#astrocharge").val("<?php echo e($getAstrologer['recordList'][0]['videoCallRate']); ?>");

            });



            $('#callintakeBtn').click(function(e) {
                e.preventDefault();

                var form = document.getElementById('callintakeForm');
                if (form.checkValidity() === false) {
                    form.reportValidity();
                    return;
                }

                <?php if(authcheck()): ?>
                    var sessionAvailable = "<?php echo e($isCallSessionavailable); ?>";
                <?php endif; ?>


                if (sessionAvailable == false) {
                    toastr.error('Your request is already there');
                    return false;
                }

                $('#callintakeBtn').hide();
                $('#callloaderintakeBtn').show();
                setTimeout(function() {
                    $('#callintakeBtn').show();
                    $('#callloaderintakeBtn').hide();
                }, 3000);

                astrocharge = $("#astrocharge").val();



                <?php
                $wallet_amount = 0;
                if (authcheck()) {
                    $wallet_amount = $walletAmount ?? 0;
                }
                ?>

                var formData = $('#callintakeForm').serialize();

                // Parse form data as URL parameters
                var urlParams = new URLSearchParams(formData);
                var call_duration = parseInt(urlParams.get('call_duration'));
                var call_duration_minutes = Math.ceil(call_duration / 60);

                var total_charge = Number(astrocharge) * Number(call_duration_minutes);

                var isFreeAvailable = "<?php echo e($getAstrologer['recordList'][0]['isFreeAvailable']); ?>";

                var wallet_amount = Number("<?php echo e($wallet_amount); ?>");



                // Check if free chat is available and wallet has sufficient balance
                if (isFreeAvailable != true) {
                    if (total_charge <= wallet_amount) {
                        $.ajax({
                            url: "<?php echo e(route('api.addCallRequest', ['token' => $token])); ?>",
                            type: 'POST',
                            data: formData,
                            success: function(response) {
                               $.ajax({
                                    url: "<?php echo e(route('api.intakeForm', ['token' => $token])); ?>",
                                    type: 'POST',
                                    data: formData,
                                    success: function(intakeResponse) {
                                        toastr.success('Call request sent successfully.');
                                        window.location.href = "<?php echo e(route('front.call')); ?>" + "?astrologerId=<?php echo e($getAstrologer['recordList'][0]['id']); ?>&callId=" + response.callId + "&call_type=" + urlParams.get('call_type');
                                    },
                                    error: function(xhr, status, error) {
                                        toastr.error(xhr.responseText);
                                    }
                                });
                            },
                            error: function(xhr, status, error) {
                                if (xhr.responseJSON && xhr.responseJSON.recordList && xhr.responseJSON.recordList.message) {
                                    toastr.error(xhr.responseJSON.recordList.message);
                                } else {
                                    toastr.error(xhr.responseText);
                                    }
                            }
                        });

                    } else {
                        toastr.error('Insufficient balance. Please recharge your wallet.');
                        window.location.href="<?php echo e(route('front.walletRecharge')); ?>"
                    }
                } else {

                    $.ajax({
                        url: "<?php echo e(route('api.addCallRequest', ['token' => $token])); ?>",
                        type: 'POST',
                        data: formData,
                        success: function(response) {
                            $.ajax({
                                url: "<?php echo e(route('api.intakeForm', ['token' => $token])); ?>",
                                type: 'POST',
                                data: formData,
                                success: function(intakeResponse) {
                                    toastr.success('Call request sent successfully.');
                                    window.location.href = "<?php echo e(route('front.call')); ?>" + "?astrologerId=<?php echo e($getAstrologer['recordList'][0]['id']); ?>&callId=" + response.callId + "&call_type=" + urlParams.get('call_type');
                                },
                                error: function(xhr, status, error) {
                                    toastr.error(xhr.responseText);
                                }
                            });
                        },
                        error: function(xhr, status, error) {
                            if (xhr.responseJSON && xhr.responseJSON.recordList && xhr.responseJSON.recordList.message) {
                                    toastr.error(xhr.responseJSON.recordList.message);
                                } else {
                                    toastr.error(xhr.responseText);
                                    }
                        }
                    });


                }
            });
        });
    </script>

     <script>
        $(document).ready(function() {
            $('#reportBlockBtn').click(function(e) {
                e.preventDefault();

                var textarea = document.getElementById("review");
                if (textarea.value.trim() === "") {
                    toastr.error('Please enter your reason.');
                    event.preventDefault(); // Prevent form submission if empty
                }

                <?php
                    $token = $session->get('token');

                ?>

                    var formData = $('#reportBlockForm').serialize();
                    $.ajax({
                        url: '<?php echo e(route('api.reportBlockAstrologer', ['token' => $token])); ?>',
                        type: 'POST',
                        data: formData,
                        success: function(response) {
                            toastr.success('Reported Successfully');
                            setTimeout(function() {
                                window.location.reload()
                            }, 1000);
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = JSON.parse(xhr.responseText).error.paymentMethod[0];
                            toastr.error(errorMessage);
                        }
                    });

            });
        });


        $(document).ready(function() {
            $('#btnunBlock').click(function(e) {
                e.preventDefault();

                <?php
                    $token = $session->get('token');
                ?>

                    var formData = $('#unblockastrologer').serialize();
                    $.ajax({
                        url: '<?php echo e(route('api.unblockAstrologer', ['token' => $token])); ?>',
                        type: 'POST',
                        data: formData,
                        success: function(response) {
                            toastr.success('Unblocked Successfully ');
                            setTimeout(function() {
                                window.location.reload()
                            }, 1000);
                        },
                        error: function(xhr, status, error) {
                            var errorMessage = JSON.parse(xhr.responseText).error.paymentMethod[0];
                            toastr.error(errorMessage);
                        }
                    });

            });
        });
    </script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/astrologer-details.blade.php ENDPATH**/ ?>