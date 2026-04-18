<?php $__env->startSection('content'); ?>
<?php
$countries = DB::table('countries')
->orderByRaw("CASE WHEN phonecode = 91 THEN 0 ELSE 1 END")
->get();


use Symfony\Component\HttpFoundation\Session\Session;
$session = new Session();
$token = $session->get('token');

?>

    <style>
        .modal-content {
            background-clip: border-box !important;
            border: none !important;
            border-radius: 0 !important;
        }
        .detailed-link:hover{
            color: #fff !important;
        }

        .read-more
        {
            color :blue;
        }

        h2.heading span[aria-expanded="true"] .fa-chevron-up {
            border: 2px solid #65a9fd;
            border-radius: 50%;
            padding: 5px;
            -webkit-text-stroke: 2px #fff5f6;
            font-size: 24px;
        }



    /* Center items only for web (screens wider than 768px) */
    @media (min-width: 768px) {
            .astrology-video-carousel {
                justify-items: center;
            }
        }

        .video-title{
            height:60px;
        }


        #videoModal .close {
        font-size: 2rem; /* Use relative units (30px equivalent) */
        position: absolute; /* Position absolutely */
        right: 0; /* Adjust position */
        top: -2.5rem; /* Adjust position */
        z-index: 1; /* Ensure it's above the video */
        color: #fff; /* White color for visibility */
        opacity: 1; /* Ensure it's fully visible */
        transition: color 0.3s ease; /* Smooth hover effect */
        }

        #videoModal .close:hover {
        color: #ccc; /* Light gray on hover */
        }

        /* Responsive adjustments for smaller screens */
        @media (max-width: 768px) {
        #videoModal .close {
            font-size: 1.5rem; /* Smaller font size for mobile */
            top: -2rem; /* Adjust position for mobile */
        }
        }

        @media (max-width: 576px) {
        #videoModal .close {
            font-size: 1.25rem; /* Even smaller font size for very small screens */
            top: -0.5rem; /* Adjust position for very small screens */
        }
        }

      #videoModal .modal-header {
        padding: 0; /* Remove padding */
        border: none; /* Remove border */
      }

      #videoModal .modal-body {
        padding: 0; /* Remove padding */
      }

      /* ── Kundali Matching Section (Added) ── */
      :root {
        --primary-purple: #6f42c1;
        --purple: #6f42c1;
        --accent-gold: #ffca2c;
      }
      .error { color: red; font-size: 12px; display: none; }

      .ib-matching-wrapper {
          padding: 80px 0;
          background-color: #ebeaeaff;
          position: relative;
          
      }
      .ib-matching-box {
          position: relative;
          max-width: 1000px;
          margin: 0 auto;
      }
      /* Accents behind the card */
      .ib-matching-box::before {
          content: ''; position: absolute; top: -20px; left: 10%; right: 10%; height: 100px;
          background: var(--primary-purple); border-radius: 15px; z-index: 0;
      }
      .ib-matching-box::after {
          content: ''; position: absolute; bottom: -20px; left: 10%; right: 10%; height: 100px;
          background: var(--primary-purple); border-radius: 15px; z-index: 0;
      }

      .ib-matching-card {
          background: #fff;
          border: 1px solid #eee;
          border-radius: 20px;
          padding: 50px 30px;
          position: relative;
          z-index: 1;
          box-shadow: 0 15px 35px rgba(0,0,0,0.1);
      }

      .ib-divider {
          position: absolute;
          left: 50%; top: 80px; bottom: 80px;
          width: 1px; border-left: 2px dashed var(--primary-purple);
          transform: translateX(-50%);
          display: none;
      }
      @media (min-width: 768px) { .ib-divider { display: block; } }

      .ib-divider-circle {
          position: absolute;
          left: 50%; top: 50%; transform: translate(-50%, -50%);
          width: 60px; height: 60px;
          background: #fff; border: 2px solid var(--primary-purple);
          border-radius: 50%; display: flex; align-items: center; justify-content: center;
          z-index: 2;
          box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      }
      .ib-divider-circle img { width: 35px; }

      .ib-form-header { margin-bottom: 40px; }
      .ib-form-header h4 { font-weight: 700; font-size: 22px; }
      .ib-boy-heading { color: #8e7cc3; }
      .ib-girl-heading { color: #f06292; }

      @media (max-width: 767.98px) {
          .ib-matching-card .row > .col-md-6 + .col-md-6 {
              margin-top: 96px;
          }
      }

      .ib-form-group { margin-bottom: 25px; }
      .ib-form-group label { display: block; font-weight: 600; font-size: 14px; margin-bottom: 8px; color: #555; }

      .ib-input-container { position: relative; }
      .ib-input {
          width: 100%; border: 1px solid #e0e0e0; border-radius: 50px;
          padding: 12px 20px; font-size: 14px; transition: all 0.3s;
          height: 48px;
      }
      .ib-input:focus { border-color: var(--primary-purple); outline: none; box-shadow: 0 0 0 3px rgba(111, 66, 193, 0.1); }
      .ib-input-icon {
          position: absolute; right: 20px; top: 50%; transform: translateY(-50%);
          color: #ccc; font-size: 16px;
      }

      .ib-search-btn {
          background: var(--primary-purple); color: #fff; border: none;
          width: 48px; height: 48px; position: absolute; right: 0; top: 0;
          border-radius: 0 50px 50px 0; display: flex; align-items: center; justify-content: center;
      }

      .ib-submit-container {
          position: absolute; bottom: -28px; left: 50%;
          transform: translateX(-50%); z-index: 5;
      }
      .ib-btn-submit {
          background: var(--primary-purple); color: #fff; border: none;
          padding: 16px 45px; border-radius: 50px; font-weight: 700;
          text-transform: uppercase; letter-spacing: 1px; font-size: 14px;
          box-shadow: 0 10px 20px rgba(111, 66, 193, 0.3);
          transition: all 0.3s;
      }
      .ib-btn-submit:hover { background: var(--primary-purple); transform: translateY(-2px); }

      .ib-btn-login {
          background: var(--primary-purple); color: #fff; border: none;
          padding: 16px 45px; border-radius: 50px; font-weight: 700;
          text-transform: uppercase; font-size: 14px; cursor: not-allowed; opacity: 0.8;
      }

      /* ── Product Section (New Design) ── */
      .ib-product-section {
          padding: 80px 0;
          background: #fff;
      }
      .ib-product-header {
          text-align: center;
          margin-bottom: 50px;
          position: relative;
      }
      .ib-product-title {
          font-size: 36px;
          font-weight: 800;
          color: #222;
          margin-bottom: 5px;
      }
      .ib-product-title span {
          color: var(--primary-purple);
      }
      .ib-product-subtitle {
          color: #666;
          font-size: 15px;
          letter-spacing: 0.5px;
      }
      .ib-currency-selector {
          position: absolute;
          top: 0;
          right: 0;
      }
      .ib-currency-btn {
          background: var(--primary-purple); color: #fff; border: none;
          padding: 5px 15px; border-radius: 4px; font-weight: 700; font-size: 12px;
          display: inline-flex; align-items: center; gap: 8px;
          text-decoration: none;
      }

      .ib-products-carousel .owl-nav {
          display: block !important;
      }
      .ib-products-carousel .owl-nav button {
          position: absolute;
          top: 50%;
          transform: translateY(-50%);
          width: 40px;
          height: 40px;
          background: #fff !important;
          border: 1px solid #eee !important;
          border-radius: 50% !important;
          color: var(--primary-purple) !important;
          font-size: 20px !important;
          box-shadow: 0 4px 10px rgba(0,0,0,0.05);
          transition: all 0.3s;
          display: flex !important;
          align-items: center;
          justify-content: center;
      }
      .ib-products-carousel .owl-nav button:hover {
          background: var(--primary-purple) !important;
          color: #fff !important;
          border-color: var(--primary-purple) !important;
      }
      .ib-products-carousel .owl-nav .owl-prev { left: -60px; }
      .ib-products-carousel .owl-nav .owl-next { right: -60px; }

      /* Ensure all carousel items have equal height */
      .ib-products-carousel .owl-stage {
          display: flex;
          align-items: stretch;
      }
      .ib-products-carousel .owl-item {
          display: flex;
      }
      .ib-products-carousel .item {
          width: 100%;
          display: flex; /* Changed from display: block to flex to support alignment */
          justify-content: center;
          padding: 30px;
      }

      @media (max-width: 1200px) {
          .ib-products-carousel .owl-nav .owl-prev { left: -20px; }
          .ib-products-carousel .owl-nav .owl-next { right: -20px; }
      }

      .ib-product-card {
          background: #fff;
          border: 1px solid #c7c2c2ff;
          border-radius: 15px;
          overflow: hidden;
          transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
          height: 100%;
          width: 100%; /* Ensure it fills the carousel item */
          min-width: 0; /* Fix for ellipsis in flexbox */
          display: flex;
          flex-direction: column;
          margin: 10px 0; /* Removed horizontal margin to avoid uneven width */
      }
      .ib-product-card:hover {
          /* transform: translateY(-8px); */
          box-shadow: 0 15px 30px rgba(0,0,0,0.08);
          border-color: rgba(111, 66, 193, 0.2);
      }

      .ib-product-img-wrapper {
          background: #fff;
          display: flex;
          align-items: center;
          justify-content: center;
          position: relative;
      }
      .ib-product-img {
          max-width: 100%;
          /*max-height: auto;*/
          object-fit: contain;
          transition: transform 0.5s ease;
      }
      .ib-product-card:hover .ib-product-img {
          transform: scale(1.08);
      }

      .ib-product-content {
          padding: 15px 20px;
          text-align: left;
          flex-grow: 1;
          display: flex;
          flex-direction: column;
          width: 100%;
          min-width: 0; /* Fix for ellipsis in flexbox */
      }
      .ib-product-name {
          font-size: 16px;
          font-weight: 700;
          color: #222;
          margin-bottom: 6px;
          white-space: nowrap;
          overflow: hidden;
          text-overflow: ellipsis;
      }
      .ib-product-price {
          font-size: 17px;
          font-weight: 800;
          color: var(--primary-purple);
          margin-bottom: 8px;
      }
      .ib-product-meta {
          display: flex;
          justify-content: space-between;
          align-items: center;
      }
      .ib-stars { color: #ffbc00; font-size: 12px; display: flex; gap: 2px; }
      .ib-review-count { color: #999; font-size: 11px; font-weight: 500; }

      .ib-product-footer {
          margin-top: 5px;
      }
      .ib-btn-buy {
          background: var(--primary-purple);
          color: #fff;
          border: none;
          border-radius:4px;
          width: 100%;
          padding: 12px;
          font-weight: 800;
          text-transform: uppercase;
          font-size: 13px;
          letter-spacing: 1px;
          transition: all 0.3s;
          display: block;
          text-align: center;
      }
      .ib-btn-buy:hover {
          background: #522f96;
          color: #fff;
          text-decoration: none;
          box-shadow: inset 0 0 100px rgba(0,0,0,0.1);
      }

      /* ── Home Page Slider ── */
      .ib-home-slider-section {
          width: 100%;
          position: relative;
          z-index: 10;
          margin-top: 90px; /* Account for fixed compact header */
          margin-bottom: 0;
          
      }
      .ib-main-slider {
          border-radius: 16px;
          overflow: hidden;
          border-radius: 4px;
          
      }
      .ib-main-slider .item {
          width: 100%;
          position: relative;
          overflow: hidden;
      }
      .ib-main-slider img {
          width: 100%;
          height: 500px;
          object-fit: contain;
          border-radius: 10px;
          display: block;
      }
      /* .ib-main-slider .owl-nav { display: none !important; } */
      /* .ib-main-slider .owl-nav { display: none !important; } */
      /* .ib-main-slider .owl-dots { display: none !important; } */

      @media (max-width: 991px) {
          .ib-home-slider-section {
          margin-top: 57px; /* Account for fixed compact header */
          margin-bottom: -26px;
      }
          .ib-main-slider img { height: 220px; object-fit: contain; }
      }
      @media (max-width: 768px) {
          .ib-main-slider img { height: 200px; object-fit: contain; }
          .ib-main-slider .owl-nav { display: none !important; }
      }
      @media (max-width: 576px) {
          .ib-main-slider img { height: 170px; object-fit: contain; }
      }
    </style>


     <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> -->
  <!-- Modal -->
<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

// Random astrologer select karo
$randomAstrologer = DB::table('astrologers')
->where('callStatus', 'Online')
    ->inRandomOrder()
    ->first();

$token = session('token');
$wallet_amount = $walletAmount ?? 0;
?>

<?php if(Auth::check()): ?>
<?php if($isFreeAvailable == true): ?>
<div class="modal fade p-4" id="autoModal" tabindex="-1" aria-labelledby="autoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-m">
        <div class="modal-content">
            <div class="modal-header">
          <h5 class="modal-title">Would you like to connect with an astrologer now?</h5>
          <!-- <button type="button" class="btn btn-sm btn-danger" id="doNotShowmodule">Hide</button> -->
          <button type="button" class="btn btn-sm btn-primary" id="closeModalBtn">Close</button>
        </div>

            <div class="modal-body p-4">
                <form class="px-3 font-14" method="get" action="javascript:void(0)" id="callintakeForm" onsubmit="return false;">

                    <?php if(authcheck()): ?>
                    <input type="hidden" name="userId" value="<?php echo e(authcheck()['id']); ?>">
                    <?php endif; ?>

                    <input type="hidden" name="call_type" id="call_type" value="10">
                    <input type="hidden" name="astrocharge" id="astrocharge" value="">
                    <input type="hidden" name="astrologerId" id="astroId" value="<?php echo e($randomAstrologer->id ?? ''); ?>">

                    <div class="row">
                        <div class="col-12 col-md-6 py-2">
                            <div class="form-group mb-0">
                                <label for="Name">Name<span class="color-red">*</span></label>
                                <input class="form-control border-pink matchInTxt shadow-none" id="Name" name="name"
                                    placeholder="Enter Name" type="text"
                                    value="<?php echo e($getIntakeForm['recordList'][0]['name'] ?? ''); ?>"
                                    pattern="^[a-zA-Z\s]{2,50}$" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 py-2">
                            <label for="profileImage">Contact No*</label>
                            <div class="d-flex inputform country-dropdown-container"
                                style="border: 1px solid #ddd; border-radius: 4px;">
                                <select class="form-control select2" id="countryCode1" name="countryCode"
                                    style="border: none; border-right: 1px solid #ddd;">
                                    <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($country->phonecode); ?>">+<?php echo e($country->phonecode); ?>

                                        <?php echo e($country->iso); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <input class="form-control mobilenumber" id="contact" maxlength="12" name="phoneNumber"
                                    type="number"
                                    value="<?php echo e($getIntakeForm['recordList'][0]['phoneNumber'] ?? ''); ?>" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6 py-2">
                            <label>Gender<span class="color-red">*</span></label>
                            <select class="form-control" id="Gender" name="gender" required>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6 py-2">
                            <label>Birthdate<span class="color-red">*</span></label>
                            <input class="form-control" id="BirthDate" name="birthDate" type="date"
                                value="<?php echo e(isset($getIntakeForm['recordList'][0]['birthDate']) ? date('Y-m-d', strtotime($getIntakeForm['recordList'][0]['birthDate'])) : ''); ?>"
                                required>
                        </div>

                        <div class="col-12 col-md-6 py-2">
                            <label>Birthtime</label>
                            <input class="form-control" id="BirthTime" name="birthTime" type="time"
                                value="<?php echo e($getIntakeForm['recordList'][0]['birthTime'] ?? ''); ?>">
                        </div>

                        <input type="hidden" id="latitude" name="latitude"
                            value="<?php echo e($getIntakeForm['recordList'][0]['latitude'] ?? ''); ?>">
                        <input type="hidden" id="longitude" name="longitude"
                            value="<?php echo e($getIntakeForm['recordList'][0]['longitude'] ?? ''); ?>">
                        <input type="hidden" id="timezone" name="timezone"
                            value="<?php echo e($getIntakeForm['recordList'][0]['timezone'] ?? '5.5'); ?>">

                        <div class="col-12 col-md-6 py-2">
                            <label>Birthplace<span class="color-red">*</span></label>
                            <input class="form-control" id="BirthPlace" name="birthPlace" type="text"
                                value="<?php echo e($getIntakeForm['recordList'][0]['birthPlace'] ?? ''); ?>" required>
                        </div>

                        <div class="col-12 col-md-6 py-2">
                            <label>Marital Status<span class="color-red">*</span></label>
                            <select class="form-control" id="MaritalStatus" name="maritalStatus" required>
                                <option value="Single">Single</option>
                                <option value="Married">Married</option>
                                <option value="Divorced">Divorced</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-6 py-2">
                            <label>Occupation</label>
                            <input class="form-control" id="Occupation" name="occupation" type="text"
                                value="<?php echo e($getIntakeForm['recordList'][0]['occupation'] ?? ''); ?>">
                        </div>

                        <div class="col-12 col-md-6 py-2">
                            <label>Topic Of Concern</label>
                            <input class="form-control" id="TopicOfConcern" name="topicOfConcern" type="text"
                                value="<?php echo e($getIntakeForm['recordList'][0]['topicOfConcern'] ?? ''); ?>">
                        </div>
                        <?php if(authcheck()): ?>
                         <?php if($isFreeAvailable == false): ?>
                         <input type="hidden" name="isFreeSession" value="0">
                         <?php else: ?>
                         <input type="hidden" name="call_duration" value="<?php echo e($getIntakeForm['default_time']); ?>">
                         <input type="hidden" name="isFreeSession" value="1">
                         <?php endif; ?>
                         <?php endif; ?>
                    </div>

                    <div class="col-12 py-3">
                        <label class="mr-3">
                            <input type="radio" name="call_option" value="10" class="callOptionRadio" checked> Audio Call
                        </label>
                        <label class="mr-3">
                            <input type="radio" name="call_option" value="11" class="callOptionRadio"> Video Call
                        </label>
                        <!-- <label>
                            <input type="radio" name="call_option" value="12" class="callOptionRadio" > Chat
                        </label> -->
                    </div>  

                    <div class="col-12 col-md-12 py-3">
                        <div class="row">
                            <div class="col-12 text-center mt-2" style="display: flex;">
                                <button class="font-weight-bold ml-0 w-100 btn btn-chat" id="callloaderintakeBtn"
                                    type="button" style="display:none;" disabled>
                                    <span class="spinner-border spinner-border-sm"></span> Loading...
                                </button>
                                 <button type="submit" class="btn btn-block btn-chat" id="callintakeBtn">
                                    Start Audio Call
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<?php endif; ?>
<?php endif; ?>

<script>
$(document).ready(function() {
    $('input[name="call_option"]').change(function() {
        let selectedVal = $(this).val();
        let callText = "Chat";

        if (selectedVal == "10") callText = "Audio Call";
        else if (selectedVal == "11") callText = "Video Call";
        else callText = "Chat";

        $('#call_type').val(selectedVal);
        $('#callintakeBtn').text(`Start ${callText}`);
    });

    $('#callintakeForm').submit(function(e) {
        e.preventDefault();
        let callType = $('#call_type').val();
        console.log("Selected Call Type:", callType);
    });
});
</script>

<script>
    $(document).ready(function() {
        let nextPageUrl = "<?php echo e($getAstrologer->nextPageUrl()); ?>";
        $('#load-more').click(function() {
            let $btn = $(this);
            if (!nextPageUrl) {
                console.log("No more pages to load!");
                return;
            }
            $btn.prop('disabled', true).html('<span class="loader"></span> Loading...');
            authcheck = <?php echo json_encode(authcheck() ? true : false, 15, 512) ?>;
            // Get current filters
            let sortBy = $('select[name="sortBy"]').val(); // Sorting dropdown
            let astrologerCategoryId = $('input[name="astrologerCategoryId"]').val(); // Hidden input or category filter
            let searchTerm = $('input[name="s"]').val(); // Search box

            // Add filters to the nextPageUrl if not already there
            let url = new URL(nextPageUrl, window.location.origin);
            if (sortBy) url.searchParams.set('sortBy', sortBy);
            if (astrologerCategoryId) url.searchParams.set('astrologerCategoryId', astrologerCategoryId);
            if (searchTerm) url.searchParams.set('s', searchTerm);
            $.ajax({
                url: url.toString(),
                type: "GET",
                success: function(response) {

                    if (response.getAstrologer && response.getAstrologer.data.length > 0) {
                        var html = '';
                        response.getAstrologer.data.forEach(function(astrologer) {
                            html += `
                            <div id="ATAAIOfferTile" class="psychic-card overflow-hidden expertOnline ask-guruji" data-astrologer-id="${astrologer.id}">
                                <a href="${astrologer.slug ? '/astrologer-details/' + astrologer.slug : '#'}" class="text-decoration-none">
                                    ${astrologer.is_boosted == 1 ? `
                                        <span class="must-try-badge font-10 position-absolute font-weight-semi text-center align-items-center justify-content-center text-white">Sponsored</span>
                                    ` : ''}
                                    <ul class="list-unstyled d-flex mb-0">
                                        <li class="mr-3 position-relative psychic-presence status-online" data-status="online">
                                            <div class="psyich-img position-relative">
                                                ${astrologer.profileImage ? `
                                                    <img src="/${astrologer.profileImage}" width="85" height="85" style="border-radius:50%;" loading="lazy">
                                                ` : `
                                                    <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png')); ?>" width="85" height="85" style="border-radius:50%;">
                                                `}
                                            </div>
                                               ${astrologer.callStatus === 'Busy' ? `
                                                <div class="status-badge specific-Clr-Busy" title="Online"></div>
                                                <div class="status-badge-txt text-center specific-Clr-Busy">
                                                    <span class="status-badge-txt specific-Clr-Busy tooltipex">${astrologer.callStatus}</span>
                                                </div>
                                            ` : (astrologer.callStatus === 'Offline' && astrologer.emergencyCallStatus) ?`
                                              <div class="status-badge specific-Clr-Busy" title="Online"></div>
                                                <div class="status-badge-txt text-center specific-Clr-Busy">
                                                    <span class="status-badge-txt specific-Clr-Busy tooltipex">Emergency</span>
                                                </div>
                                            ` : (astrologer.callStatus === 'Offline' || !astrologer.callStatus) ? `
                                                <div class="status-badge specific-Clr-Offline" title="Offline"></div>
                                                <div class="status-badge-txt text-center specific-Clr-Offline">
                                                    <span class="status-badge-txt specific-Clr-Offline tooltipex">${astrologer.callStatus || 'Offline'}</span>
                                                </div>
                                            
                                            ` : `
                                                <div class="status-badge specific-Clr-Online" title="Online"></div>
                                                <div class="status-badge-txt text-center specific-Clr-Online">
                                                    <span class="status-badge-txt specific-Clr-Online tooltipex">${astrologer.callStatus}</span>
                                                </div>
                                            `}
                                        </li>
                                        <li class="w-100 colorblack">
                                            <span class="colorblack font-weight-bold font16 mt-0 ml-0 mr-0 mb-0 p-0 text-capitalize d-block" data-toggle="tooltip" title="" style="font-weight: bold;color: #495057 !important;">
                                                ${astrologer.name}
                                                <svg id="Layer_1" fill="#495057" height="16" width="16" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 106.11 122.88">
                                                    <path class="cls-1" d="M56.36,2.44A104.34,104.34,0,0,0,79.77,13.9a48.25,48.25,0,0,0,19.08,2.57l6.71-.61.33,6.74c1.23,24.79-2.77,46.33-11.16,63.32C86,103.6,72.58,116.37,55.35,122.85l-4.48,0c-16.84-6.15-30.16-18.57-39-36.47C3.62,69.58-.61,47.88.07,22l.18-6.65,6.61.34A64.65,64.65,0,0,0,28.23,13.5,60.59,60.59,0,0,0,48.92,2.79L52.51,0l3.85,2.44ZM52.93,19.3C66.46,27.88,78.68,31.94,89.17,31,91,68,77.32,96.28,53.07,105.41c-23.43-8.55-37.28-35.85-36.25-75,12.31.65,24.4-2,36.11-11.11ZM45.51,61.61a28.89,28.89,0,0,1,2.64,2.56,104.48,104.48,0,0,1,8.27-11.51c8.24-9.95,5.78-9.3,17.21-9.3L72,45.12a135.91,135.91,0,0,0-11.8,15.3,163.85,163.85,0,0,0-10.76,17.9l-1,1.91-.91-1.94a47.17,47.17,0,0,0-6.09-9.87,33.4,33.4,0,0,0-7.75-7.12c1.49-4.89,8.59-2.38,11.77.31Zm7.38-53.7c17.38,11,33.07,16.22,46.55,15,2.35,47.59-15.23,82.17-46.37,93.9C23,105.82,5.21,72.45,6.53,22.18,22.34,23,37.86,19.59,52.89,7.91Z"/>
                                                </svg>
                                            </span>
                                            <span class="font-13 d-block color-red">
                                                <img src="<?php echo e(asset('frontend/homeimage/horoscope2.svg')); ?>" height="16" width="16" alt="">&nbsp;
                                                ${astrologer.primarySkill ? astrologer.primarySkill.split(',').slice(0, 3).join(' | ') : ''}
                                            </span>
                                            <span class="font-13 d-block exp-language">
                                                <img src="<?php echo e(asset('frontend/homeimage/language-icon.svg')); ?>" height="16" width="16" alt="">&nbsp;
                                                ${astrologer.languageKnown ? astrologer.languageKnown.split(',').slice(0, 3).join(' • ') : ''}
                                            </span>
                                            <span class="font-13 d-block">
                                                <img src="<?php echo e(asset('frontend/homeimage/experience-expert-icon.svg')); ?>" height="16" width="16" alt="">&nbsp; Experience : ${astrologer.experienceInYears} Years
                                            </span>
                                            ${astrologer.emergencyCallStatus ? `
                                              <span class="font-13 font-weight-semi-bold d-flex">
                                                    <img src="<?php echo e(asset('frontend/homeimage/rupee-coin-outline-icon.svg')); ?>" height="16" width="16" alt="">&nbsp; &nbsp;
                                                    <span class="exprt-price mr-2">
                                                        <i class="fa-solid fa-phone mr-1"></i>${astrologer.emergency_audio_charge}
                                                    </span>
                                                    <i class="fa-solid fa-video mt-1 mr-1"></i>${astrologer.emergency_video_charge}
                                                </span>
                                            `: (astrologer.isFreeAvailable) ? `
                                                <span class="font-13 font-weight-semi-bold d-flex">
                                                    <span class="exprt-price">
                                                        <img src="<?php echo e(asset('frontend/homeimage/rupee-coin-outline-icon.svg')); ?>" height="16" width="16" alt="">&nbsp; <del> ${astrologer.charge}</del>/Min
                                                    </span>
                                                    <span class="free-badge text-uppercase color-red ml-2">Free</span>
                                                </span>
                                            ` : `
                                                <span class="font-13 font-weight-semi-bold d-flex">
                                                    <img src="<?php echo e(asset('frontend/homeimage/rupee-coin-outline-icon.svg')); ?>" height="16" width="16" alt="">&nbsp; &nbsp;
                                                    <span class="exprt-price mr-2">
                                                        <i class="fa-solid fa-phone mr-1"></i>${astrologer.charge}
                                                    </span>
                                                    <i class="fa-solid fa-video mt-1 mr-1"></i>${astrologer.videoCallRate}
                                                </span>
                                            `}
                                        </li>
                                    </ul>
                                    <div class="d-flex align-items-end position-relative">
                                        <div class="d-block">
                                            <div class="row">
                                                <div class="psy-review-section col-12">
                                                    <div>
                                                        <span class="colorblack font-12 m-0 p-0 d-block">
                                                            <span style="color: #495057;font-size: 14px;font-weight: bold;">${astrologer.rating}</span>
                                                            <span>
                                                                ${Array.from({ length: 5 }, (_, i) => `
                            ${
                                i < astrologer.rating ? `
                                                                        <i class="fas fa-star filled-star" style="font-size:10px"></i>
                                                                    ` : `
                                                                        <i class="far fa-star empty-star" style="font-size:10px"></i>
                                                                    `
                            }
                            `).join('')}
                                                            </span>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span style="color: gray;font-size: 12px">${astrologer.totalOrder || 0} Sessions</span>
                                                    </div>
                                                </div>
                                                <div class="col-3 responsiveCallBtn mt-1">
                                                      ${
                                                      astrologer.callStatus === 'Offline' && astrologer.emergencyCallStatus ? `
                                                          <a class="btn-block btn btn-call btn-audio-call align-items-center" role="button" data-toggle="modal" ${!authcheck ? 'data-target="#loginSignUp"' : 'data-target="#callintake"'}>
                                                              <i class="fa-solid fa-phone"></i>&nbsp;Call
                                                          </a>
                                                      ` : (
                                                          astrologer.callStatus === 'Busy' || astrologer.callStatus === 'Offline' || !astrologer.callStatus ? `
                                                              <a class="btn-block btn btn-call align-items-center" style="font-size: 14px !important;">
                                                                  ${astrologer.callStatus || 'Offline'}
                                                              </a>
                                                          ` : `
                                                              <a class="btn-block btn btn-call btn-audio-call align-items-center" role="button" data-toggle="modal" ${!authcheck ? 'data-target="#loginSignUp"' : 'data-target="#callintake"'}>
                                                                  <i class="fa-solid fa-phone"></i>&nbsp;Call
                                                              </a>
                                                          `
                                                      )
                                                    }
                                                </div>
                                                <div class="col-3 responsiveVideoBtn mt-1">
                                                    ${
                                                    astrologer.callStatus === 'Offline' && astrologer.emergencyCallStatus ? `
                                                        <a class="btn-block btn btn-call btn-video-call align-items-center" role="button" data-toggle="modal" ${!authcheck ? 'data-target="#loginSignUp"' : 'data-target="#callintake"'}>
                                                            <i class="fa-solid fa-video"></i>&nbsp;Call
                                                        </a>
                                                    ` : (
                                                        astrologer.callStatus === 'Busy' || astrologer.callStatus === 'Offline' || !astrologer.callStatus ? `
                                                            <a class="btn-block btn btn-call align-items-center" style="font-size: 14px !important;">
                                                                ${astrologer.callStatus || 'Offline'}
                                                            </a>
                                                        ` : `
                                                            <a class="btn-block btn btn-call btn-video-call align-items-center" role="button" data-toggle="modal" ${!authcheck ? 'data-target="#loginSignUp"' : 'data-target="#callintake"'}>
                                                                <i class="fa-solid fa-video"></i>&nbsp;Call
                                                            </a>
                                                        `
                                                    )
                                                   }
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        `;
                        });
                        $('#expert-list').append(html);

                        // Update the nextPageUrl for the next request
                        nextPageUrl = response.getAstrologer.next_page_url;

                        // If there's no next page, remove the button
                        if (!response.getAstrologer.next_page_url) {
                            $btn.remove();
                        } else {
                            $btn.prop('disabled', false).html('Load More');
                        }
                    } else {
                        $btn.remove();
                    }
                },
                error: function(xhr) {
                    console.log("Error:", xhr.responseText);
                }
            });
        });
    });

    function initializeAutocomplete(inputId, latId, lngId) {
        var input = document.getElementById(inputId);
        if (!input || !window.google || !google.maps || !google.maps.places) return;

        var autocomplete = new google.maps.places.Autocomplete(input);
        var latitude = document.getElementById(latId || 'latitude');
        var longitude = document.getElementById(lngId || 'longitude');

        autocomplete.addListener('place_changed', function() {
            var place = autocomplete.getPlace();
            if (place.geometry) {
                if (latitude && longitude) {
                    latitude.value = place.geometry.location.lat();
                    longitude.value = place.geometry.location.lng();
                }
            } else {
                // If geometry is not available, try to search for it using text search
                var service = new google.maps.places.PlacesService(document.createElement('div'));
                service.textSearch({
                    query: input.value
                }, function(results, status) {
                    if (status == google.maps.places.PlacesServiceStatus.OK && latitude && longitude) {
                        latitude.value = results[0].geometry.location.lat();
                        longitude.value = results[0].geometry.location.lng();
                    }
                });
            }
        });

        // Clear coordinates if input is cleared
        input.addEventListener('input', function() {
            if (this.value === '') {
                if (latitude) latitude.value = '';
                if (longitude) longitude.value = '';
            }
        });
    }
    // Initialize when the page loads
    initializeAutocomplete('BirthPlace', 'latitude', 'longitude');

    // Initialize Main Banner Slider
    $('.ib-main-slider').owlCarousel({
        loop: true,
        margin: 0,
        nav: true,
        dots: true,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
        responsive: {
            0: { items: 1 },
            600: { items: 1 },
            1000: { items: 1 }
        }
    });
</script>


<script>
    $(document).ready(function() {


        <?php if($getAstrologer): ?>
        $(document).on('click', '.btn-audio-call', function() {

            var astrologerCard = $(this).closest('.psychic-card');
            var astrologerId = astrologerCard.data('astrologer-id');

            $('#astroId').val(astrologerId);
            var astrologerId = $('#astroId').val();

            $("#call_type").val(10);
            var astroChargeText = astrologerCard.find('.exprt-price').text().trim();

            // Extract numerical value from the charge text
            var astroCharge = parseFloat(astroChargeText.match(/[\d.]+/));

            $('#astroCharge').val(astroCharge);

        });


        $(document).on('click', '.btn-video-call', function() {
            var astrologerCard = $(this).closest('.psychic-card');
            var astrologerId = astrologerCard.data('astrologer-id');
            $('#astroId').val(astrologerId);
            var astrologerId = $('#astroId').val();

            $("#call_type").val(11);
            var astroChargeText = astrologerCard.find('.exprt-price').text().trim();

            // Extract numerical value from the charge text
            var astroCharge = parseFloat(astroChargeText.match(/[\d.]+/));

            $('#astroCharge').val(astroCharge);

        });

        $(document).on('click', '.btn-chat', function() {
            var astrologerCard = $(this).closest('.psychic-card');
            var astrologerId = astrologerCard.data('astrologer-id');
            $('#astroId').val(astrologerId);
            var astrologerId = $('#astroId').val();
            $("#call_type").val(12);
            var astroChargeText = astrologerCard.find('.exprt-price').text().trim();
            var astroCharge = parseFloat(astroChargeText.match(/[\d.]+/));

            $('#astroCharge').val(astroCharge);
        });
        <?php endif; ?>


        $('#callintakeBtn').click(function(e) {
            e.preventDefault();

            var form = document.getElementById('callintakeForm');
            if (form.checkValidity() === false) {
                form.reportValidity();
                return;
            }

            // Location Validation
            var lat = $('#latitude').val();
            var lon = $('#longitude').val();
            if (!lat || !lon) {
                toastr.error('Please select a valid birthplace from the suggested list to continue.');
                $('#BirthPlace').focus();
                return;
            }

            <?php

            $session = new Session();
            $token = $session->get('token');
            ?>



            $('#callintakeBtn').hide();
            $('#callloaderintakeBtn').show();
            setTimeout(function() {
                $('#callintakeBtn').show();
                $('#callloaderintakeBtn').hide();
            }, 3000);

            astrocharge = $("#astrocharge").val();



            <?php
            $wallet_amount = '';
            if (authcheck()) {
                $wallet_amount = $walletAmount ?? 0;
            }
            ?>

            var formData = $('#callintakeForm').serialize();

            // Parse form data as URL parameters
            var urlParams = new URLSearchParams(formData);
            var call_duration = parseInt(urlParams.get('call_duration'));

            var call_duration_minutes = Math.ceil(call_duration / 60);

            var total_charge = astrocharge * call_duration_minutes;

            <?php if($getAstrologer): ?>
            var isFreeAvailable = "<?php echo e($isFreeAvailable); ?>";

            var wallet_amount = "<?php echo e($wallet_amount); ?>";
            <?php endif; ?>

            $.ajax({
                url: "<?php echo e(route('api.checkCallSessionTaken', ['token' => $token])); ?>",
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (!response.recordList)
                        callRequestWallet();
                    else
                        toastr.error('Your request is already there');

                },
                error: function(xhr, status, error) {
                    toastr.error(xhr.responseText);
                }
            });

            function callRequestWallet() {
                // Check if free chat is available and wallet has sufficient balance
                if (isFreeAvailable != true) {
                    if (total_charge <= wallet_amount) {
                        AddCallRequestFunc(formData)
                    } else {
                        toastr.error('Insufficient balance. Please recharge your wallet.');
                        window.location.href = "<?php echo e(route('front.walletRecharge')); ?>";
                    }
                } else {
                    AddCallRequestFunc(formData)
                }
            }


            function AddCallRequestFunc(formData) {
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
                                $('#callintakeForm').modal('hide');
                                const astrologer_id = urlParams.get('astrologerId');
                                const call_type = urlParams.get('call_type');
                                window.location.href = "<?php echo e(route('front.call')); ?>" + "?astrologerId=" +
                                    astrologer_id + "&callId=" + response.callId + "&call_type=" + call_type;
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

    const clearButton = document.getElementById('clearButton');
    if (clearButton) {
        clearButton.addEventListener('click', function() {
            window.location.href = "<?php echo e(route('front.talkList')); ?>";
        });
    }
</script>



  <style>
    :root {
      --ib-primary: #ffb400;
      --ib-bg-glow: radial-gradient(circle at 50% 50%, rgba(255, 136, 0, 0.25) 0%, rgba(0, 0, 0, 0.8) 100%);
    }

    /* ── Hero Banner Section ───────────────────────────── */
    .ib-banner {
      position: relative;
      min-height: auto;
      width: 100%;
      background: #0b0213; /*Dark fallback*/
      color: #ffffff;
      padding: 0 0 40px; /* Reduced bottom padding */
      overflow: hidden;
      display: flex;
      align-items: center;
    }

    .ib-banner__bg {
      position: absolute;
      inset: 0;
      background-image: url("<?php echo e(asset('frontend/homeimage/home-banner.png')); ?>"); /* The image from the project */
      background-size: cover;
      background-position: center;
      opacity: 0.6;
      filter: brightness(0.6) contrast(1.1);
      z-index: 0;
    }

    .ib-banner__overlay {
      position: absolute;
      inset: 0;
       /* background: linear-gradient(to right, rgba(0,0,0,0.6) 0%, rgba(0,0,0,0.2) 50%, rgba(0,0,0,0.6) 100%),
                  linear-gradient(to bottom, rgba(0,0,0,0.4) 0%, transparent 50%, transparent 80%, rgba(0,0,0,0.4) 100%);  */
      z-index: 1;
    }

    .ib-banner__inner {
      position: relative;
      z-index: 2;
    }

    /* ── Right Column: Panchang Card ────────────────────── */
    .ib-right .panchang-card {
      background: var(--theme-purple); /* Professional pink/burgundy from image */
      border-radius: 20px;
      padding: 25px;
      box-shadow: 0 10px 40px rgba(0,0,0,0.4);
      border: 1px solid rgba(255,255,255,0.1);
    }

    .ib-right .time-card {
      background: #ffffff;
      color: #333;
      border-radius: 12px;
      padding: 12px 10px;
      text-align: center;
      font-weight: 600;
      font-size: 13px;
    }

    .ib-btn-detailed {
      background: #ffecb3; 
      color: #880e4f;
      display: block;
      width: 100%;
      padding: 12px;
      border-radius: 30px;
      text-align: center;
      font-weight: bold;
      text-decoration: none;
      margin-top: 15px;
      transition: transform 0.2s;
    }
    .ib-btn-detailed:hover { transform: scale(1.02); color: #880e4f; text-decoration: none; }

    /* ── Left Column: Content ──────────────────────────── */
    .ib-trust {
      background: rgba(255,255,255,0.08);
      padding: 5px 15px;
      border-radius: 50px;
      display: inline-flex;
      font-size: 14px;
      backdrop-filter: blur(4px);
      margin-bottom: 20px;
    }

    .ib-headline {
      font-size: clamp(2rem, 5vw, 3.5rem);
      font-weight: 800;
      line-height: 1.1;
      margin-bottom: 15px;
    }

    .ib-sub {
      font-size: 1.1rem;
      opacity: 0.9;
      margin-bottom: 30px;
    }

    .ib-cta {
      background: #ffecb3;
      color: #c2185b;
      padding: 12px 30px;
      border-radius: 10px;
      font-weight: bold;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    /* ── Zodiac Grid ───────────────────────────────────── */
    .ib-zodiac-grid {
      display: grid;
      grid-template-columns: repeat(6, 1fr);
      gap: 8px;
      margin-top: 20px;
      max-width: 800px; /* Bring cards closer together on wide screens */
    }

    .ib-zodiac-card {
      background: #ffffff;
      border-radius: 12px;
      padding: 10px 4px;
      text-align: center;
      color: #333;
      transition: all 0.3s ease;
      cursor: pointer;
      text-decoration: none !important;
    }

    .ib-zodiac-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 6px 15px rgba(255, 180, 0, 0.35);
    }

    .ib-zodiac-icon {
      width: 36px;
      height: 36px;
      background: #fff5f8;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 6px;
      color: #c2185b;
      font-size: 1.15rem;
    }

    .ib-zodiac-name {
      font-size: 10.5px;
      font-weight: bold;
      color: #d81b60;
    }

    /* ── Top Online Astrologers ────────────────────────── */
    .ib-section-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 30px;
      border-bottom: 1px solid #eee;
      padding-bottom: 15px;
    }
    .ib-section-title {
      font-size: 24px;
      font-weight: 700;
      color: #333;
      margin: 0;
    }
    .ib-view-all {
      border: 1px solid var(--primary-purple);
      color: var(--primary-purple) !important;
      padding: 6px 20px;
      border-radius: 50px;
      font-weight: 600;
      font-size: 14px;
      transition: all 0.3s;
      text-decoration: none !important;
    }
    .ib-view-all:hover { background: var(--primary-purple); color: #fff !important; }

    .ib-astro-card {
    width: 100%;
    height: auto;
      border: 1px solid #e0e0e0;
      border-radius: 12px;
      padding: 15px;
      background: linear-gradient(to bottom, #9f86ceff 0%, #a88fd4ff 10%, #b8a3ddff 20%, #ffffff 100%);
    border: 1px solid #e0e0e0;
      transition: box-shadow 0.3s; 
      margin-bottom: 20px;
      position: relative;
      text-align: left;
    }
    .ib-astro-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.08); }

    .ib-astro-card__top {
      display: flex;
      gap: 15px;
      margin-bottom: 15px;
    }

    .ib-astro-thumb-box {
      position: relative;
      flex-shrink: 0;
    }
    .ib-astro-thumb {
      width: 75px;
      height: 75px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .ib-online-dot {
      width: 12px;
      height: 12px;
      background: #4caf50;
      border: 2px solid #fff;
      border-radius: 50%;
      position: absolute;
      top: 5px;
      right: 5px;
    }
    .ib-rating-badge {
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      background: #fff;
      border: 1px solid #eee;
      padding: 1px 8px;
      border-radius: 50px;
      font-size: 11px;
      white-space: nowrap;
      font-weight: 700;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
      color: #333;
    }

    .ib-astro-info { flex-grow: 1; overflow: hidden; }
    .ib-astro-name { font-size: 16px; font-weight: 700; color: #000; margin-bottom: 5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .ib-btn-follow {
      border: 1px solid #009688;
      color: #009688;
      background: transparent;
      padding: 2px 12px;
      border-radius: 50px;
      font-size: 11px;
      font-weight: 700;
      cursor: pointer;
    }

    .ib-astro-meta-list { list-style: none; padding: 0; margin: 0; }
    .ib-astro-meta-item {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 12px;
      color: #000;
      margin-bottom: 3px;
    }
    .ib-astro-meta-item i { width: 14px; text-align: center; color: #000; }

    .ib-astro-card__bottom {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding-top: 15px;
      border-top: 1px solid #f5f5f5;
    }
    .ib-price-box { line-height: 1.2; flex-grow: 1; }
    .ib-current-price { font-size: 15px; font-weight: 700; color: #333; }
    .ib-old-price { font-size: 11px; color: #999; text-decoration: line-through; margin-left: 5px; }
    .ib-flat-deal { font-size: 10px; font-weight: 800; color: #ff5722; text-transform: uppercase; margin-top: 2px; }

    .ib-action-btns { display: flex; gap: 8px; flex-shrink: 0; }
    .ib-btn-action {
      border: 1px solid #000;
      color: #fff !important;
      background: var(--theme-purple);
      padding: 5px 12px;
      border-radius: 50px;
      font-size: 12px;
      font-weight: 800;
      display: flex;
      align-items: center;
      gap: 5px;
      transition: all 0.2s;
      text-decoration: none !important;
    }
    .ib-btn-action:hover { background: var(--theme-purple-dark); color: #fff !important; border-color: #6f42c1; }
    .ib-btn-action:hover i { color: #fff; }
    .ib-btn-action.offline { border-color: #ccc; color: #ccc !important; }
    .ib-btn-action.offline i { color: #ccc; }

    .ib-stories-section {
      padding: 48px 0 56px;
      background:
        radial-gradient(circle at top right, rgba(111, 66, 193, 0.12), transparent 22%),
        linear-gradient(180deg, #ffffff 0%, #f8f3ff 100%);
    }
    .ib-stories-shell {
      background: #fff;
      border: 1px solid rgba(111, 66, 193, 0.12);
      border-radius: 24px;
      padding: 26px 24px 22px;
      box-shadow: 0 20px 50px rgba(84, 46, 128, 0.08);
    }
    .ib-stories-copy {
      color: #6c6180;
      margin: 10px 0 0;
      font-size: 15px;
    }
    .stories-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
      gap: 18px;
      margin-top: 26px;
    }
    .story {
      position: relative;
      background: linear-gradient(180deg, #ffffff 0%, #f8f2ff 100%);
      border: 1px solid rgba(111, 66, 193, 0.14);
      border-radius: 22px;
      padding: 16px 12px 14px;
      text-align: center;
      cursor: pointer;
      transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
      overflow: hidden;
    }
    .story::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(145deg, rgba(255,255,255,0.25), transparent 55%);
      pointer-events: none;
    }
    .story:hover {
      transform: translateY(-6px);
      box-shadow: 0 16px 28px rgba(111, 66, 193, 0.14);
      border-color: rgba(111, 66, 193, 0.28);
    }
    .story img {
      width: 84px;
      height: 84px;
      border-radius: 50%;
      object-fit: cover;
      display: block;
      margin: 0 auto 12px;
      border: 3px solid #fff;
      box-shadow: 0 10px 18px rgba(111, 66, 193, 0.12);
      outline: 2px solid rgba(111, 66, 193, 0.26);
    }
    .story.viewed img {
      outline-color: rgba(160, 160, 160, 0.32);
      opacity: 0.88;
    }
    .story p {
      margin: 0;
      font-size: 13px;
      font-weight: 700;
      color: #3b3050;
      line-height: 1.35;
      word-break: break-word;
    }

    /* ── Live Shows Section ────────────────────────────── */
    .ib-live-card {
      background: #1a0f2e url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><g fill="white" fill-opacity="0.05"><circle cx="20" cy="20" r="1"/><circle cx="50" cy="40" r="1.5"/><circle cx="80" cy="15" r="1"/><circle cx="10" cy="80" r="1.5"/><circle cx="35" cy="55" r="1"/><circle cx="70" cy="85" r="1"/><path d="M20 20 L50 40 L80 15" stroke="white" stroke-opacity="0.03" fill="none"/></g></svg>') repeat;
      border-radius: 12px;
      overflow: hidden;
      position: relative;
      text-align: center;
      padding: 30px 15px 0;
      color: #fff;
      width:100%;
      margin-bottom: 20px;
      border: 1px solid rgba(255,255,255,0.08);
      box-shadow: 0 10px 30px rgba(0,0,0,0.3);
      transition: transform 0.3s;
    }
    .ib-live-card:hover { transform: translateY(-5px); }

    .ib-live-badge {
      position: absolute;
      top: 12px;
      right: 12px;
      background: var(--primary-purple);
      color: #fff;
      padding: 3px 12px;
      border-radius: 4px;
      font-size: 13px;
      font-weight: 800;
      text-transform: uppercase;
      display: flex;
      align-items: center;
      gap: 6px;
      z-index: 2;
    }
    .ib-live-badge::before {
       content: '';
       width: 6px;
       height: 6px;
       background: #fff;
       border-radius: 50%;
       display: inline-block;
       animation: ib-pulse 1.5s infinite;
    }
    @keyframes ib-pulse { 0% { opacity: 1; } 50% { opacity: 0.3; } 100% { opacity: 1; } }

    .ib-live-thumb-box {
      margin-bottom: 5px;
      width: 110px;
      height: 110px;
      position: relative;
      display: inline-block;
    }
    .ib-live-thumb {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      border: 3px solid rgba(255,255,255,0.2);
      object-fit: cover;
      box-shadow: 0 4px 15px rgba(0,0,0,0.4);
    }
    .ib-live-follow {
      background: #fff;
      color: var(--primary-purple);
      border: none;
      padding: 4px 20px;
      border-radius: 50px;
      font-size: 11px;
      font-weight: 800;
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      white-space: nowrap;
      box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    }

    .ib-live-name { 
      font-size: 17px; 
      font-weight: 800; 
      margin-top: 25px; 
      margin-bottom: 8px; 
      color: #fff; 
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    
    .ib-live-tag {
      background: #ffe3e3;
      color: #333;
      padding: 7px 18px;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      margin: 5px auto 30px;
      display: inline-block;
      max-width: 90%;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .ib-live-footer {
      background: var(--primary-purple);
      color: #fff !important;
      display: block;
      font-weight: 800;
      text-transform: uppercase;
      font-size: 16px;
      padding: 12px;
      text-decoration: none !important;
      letter-spacing: 1px;
      margin: 0 -15px;
      transition: background 0.2s;
    }
    .ib-live-footer:hover { background: #ff4040; }

    /* Carousel Nav Styling */
    .astroway-live-carousel { padding: 0 10px; }
    .astroway-live-carousel .owl-nav button.owl-prev, 
    .astroway-live-carousel .owl-nav button.owl-next {
      position: absolute;
      top: 45%;
      transform: translateY(-50%);
      width: 44px;
      height: 44px;
      background: #fff !important;
      color: var(--primary-purple) !important;
      border: 1px solid rgba(0,0,0,0.1) !important;
      border-radius: 50% !important;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      font-size: 18px !important;
    }
    .astroway-live-carousel .owl-nav button.owl-prev:hover, 
    .astroway-live-carousel .owl-nav button.owl-next:hover {
      background: var(--primary-purple) !important;
      color: #fff !important;
    }
    .astroway-live-carousel .owl-nav button.owl-prev { left: -20px; }
    .astroway-live-carousel .owl-nav button.owl-next { right: -20px; }
    .astroway-live-carousel .item { padding: 15px 5px; }

    /* ── Astrologer Slider Custom Nav ────────────────── */
    .astroway-astrologers .owl-carousel .owl-stage {
        display: flex;
        align-items: stretch;
    }
    .astroway-astrologers .owl-carousel .item {
        height: 93%%;
    }
    .astroway-astrologers .owl-nav {
        display: block !important;
    }
    .astroway-astrologers .owl-nav button.owl-prev,
    .astroway-astrologers .owl-nav button.owl-next {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 40px;
        height: 40px;
        background: #fff !important;
        color: var(--theme-purple) !important;
        border-radius: 50% !important;
        box-shadow: 0 4px 10px rgba(0,0,0,0.15) !important;
        display: flex !important;
        align-items: center;
        justify-content: center;
        z-index: 10;
        border: 1px solid #eee !important;
        transition: all 0.3s;
    }
    .astroway-astrologers .owl-nav button.owl-prev:hover,
    .astroway-astrologers .owl-nav button.owl-next:hover {
        background: var(--theme-purple) !important;
        color: #fff !important;
    }
    .astroway-astrologers .owl-nav button.owl-prev { left: -15px; }
    .astroway-astrologers .owl-nav button.owl-next { right: -15px; }

    @media (max-width: 768px) {
        .astroway-astrologers .owl-nav button.owl-prev { left: 0px; }
        .astroway-astrologers .owl-nav button.owl-next { right: 0px; }
    }

    /* ── Horoscope Section ────────────────────────────── */
    .ib-horo-item {
      text-align: center;
      margin-bottom: 30px;
      transition: transform 0.2s;
    }
    .ib-horo-item:hover { transform: translateY(-5px); }
    .ib-horo-item img {
      width: 80px;
      height: 80px;
      margin-bottom: 12px;
      object-fit: contain;
      image-rendering: -webkit-optimize-contrast;
      /* Filter to achieve #6f42c1 with better clarity */
      filter: brightness(0) saturate(100%) invert(31%) sepia(91%) saturate(1912%) hue-rotate(244deg) brightness(87%) contrast(101%);
    }
    .ib-horo-name {
      font-size: 14px;
      font-weight: 500;
      color: #333;
    }

    @media (max-width: 991px) {
      .ib-banner { padding-top: 0; min-height: auto; }
      .ib-banner__inner { text-align: center; }
      .ib-trust { margin-bottom: 15px; }
      .ib-headline { font-size: 2.8rem; margin: 0 auto 15px; }
      .ib-sub { margin: 0 auto 25px; max-width: 90%; }
      .ib-cta { margin: 0 auto; }
      .ib-zodiac-grid { margin: 30px auto 0; grid-template-columns: repeat(4, 1fr); max-width: 100%; }
      .ib-right { margin-top: 50px; }
      .ib-astro-card { padding: 14px; }
      .ib-astro-card__top { gap: 12px; }
      .ib-astro-thumb { width: 68px; height: 68px; }
      .ib-astro-name { font-size: 15px; }
      .ib-astro-meta-item { font-size: 11px; }
      .ib-astro-card__bottom { gap: 10px; align-items: flex-start; }
      .ib-action-btns { width: 100%; }
      .ib-btn-action { flex: 1; justify-content: center; padding: 7px 10px; }
    }

    @media (max-width: 768px) {
      .ib-headline { font-size: 2.4rem; }
      .ib-zodiac-grid { grid-template-columns: repeat(3, 1fr); gap: 6px; }
      .ib-section-header {
        gap: 12px;
        align-items: flex-start;
        flex-direction: column;
      }
      .ib-section-title { font-size: 22px; }
      .astroway-astrologers { padding: 42px 0 !important; }
      .astroway-astrologers .owl-carousel .item { padding: 8px 10px 20px; }
      .ib-astro-card {
        border-radius: 16px;
        padding: 14px 12px;
        margin-bottom: 0px;
        height: 100%;
        display: flex;
        flex-direction: column;
      }
      .ib-astro-card__top {
        align-items: center;
        margin-bottom: 12px;
        flex-grow: 1;
      }
      .ib-astro-card__bottom {
        flex-direction: column;
        align-items: stretch;
        margin-top: auto;
      }
      .ib-price-box {
        width: 100%;
        text-align: center;
        margin-bottom: 10px;
      }
      .ib-action-btns {
        width: 100%;
        display: flex;
        gap: 8px;
      }
      .ib-btn-action {
        width: 100%;
        flex: 1;
        justify-content: center;
      }
      .ib-stories-section {
        padding: 36px 0 42px;
      }
      .ib-stories-shell {
        border-radius: 18px;
        padding: 20px 16px 18px;
      }
      .stories-container {
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        margin-top: 18px;
      }
      .story {
        border-radius: 18px;
        padding: 14px 8px 12px;
      }
      .story img {
        width: 68px;
        height: 68px;
        margin-bottom: 10px;
      }
      .story p {
        font-size: 12px;
      }
    }

    @media (max-width: 480px) {
      .ib-banner { padding-top: 0; }
      .ib-headline { font-size: 2rem; }
      .service-grid { grid-template-columns: repeat(3, 1fr); }
      .ib-zodiac-grid { grid-template-columns: repeat(3, 1fr); }
      .ib-zodiac-card { padding: 8px 3px; }
      .ib-zodiac-icon { width: 32px; height: 32px; font-size: 1rem; }
      .ib-zodiac-name { font-size: 9.5px; }
      .stories-container { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    /* ── Services Section ─────────────────────────────── */
    .ib-services {
      padding: 1px 0 15px; /* No bottom padding here to align with next section */
    }
    .service-grid {
      display: grid;
      gap: 15px;
      text-align: center;
    }
    
    .service-card {
      background: #fff;
      border-radius: 12px;
      padding: 20px 10px;
      text-align: center;
      text-decoration: none !important;
      transition: all 0.3s ease;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.02);
      border: 1px solid #f0f0f0;
      position: relative;
      height: 100%;
    }
    .service-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(111, 66, 193, 0.1); border-color: rgba(111, 66, 193, 0.3); }
    .service-icon-wrapper { width: 55px; height: 55px; display: flex; align-items: center; justify-content: center; }
    .service-title { font-size: 14px; font-weight: 700; color: #333; margin: 0; }
    
    .service-badge {
      position: absolute;
      top: -8px;
      right: 5px;
      background: var(--primary-purple);
      color: #fff;
      font-size: 10px;
      padding: 3px 10px;
      border-radius: 50px;
      font-weight: 800;
      text-transform: uppercase;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .service-badge.new { background: #ff5722; }

       @media (max-width: 991px) {
      .service-grid { grid-template-columns: repeat(4, 1fr); }
    }

    @media (max-width: 768px) {
      .service-grid { grid-template-columns: repeat(3, 1fr); gap: 12px; }
      .service-card { padding: 10px 5px; }
      .service-title { font-size: 12px; }
    }

    @media (max-width: 576px) {
      .service-grid { grid-template-columns: repeat(3, 1fr); }
    }
  </style>
  
 <?php if(isset($banner) && count($banner) > 0): ?>
  <div class="container">
      <section class="ib-home-slider-section">
          <div class="owl-carousel owl-theme ib-main-slider">
              <?php $__currentLoopData = $banner; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <a href="<?php echo e($b->bannerLink ?? '#'); ?>"> <div class="item">
                  <img src="<?php echo e(full_asset_path($b->bannerImage)); ?>" alt="Banner">
              </div>
              </a>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
      </section>
  </div>
  <?php endif; ?>
  <section class="ib-services" style="background-color: #ebeaeaff">
    <div class="container ">
        <div class="service-grid">
             <a href="<?php echo e(route('front.talkList')); ?>" class="service-card">
                <div class="service-icon-wrapper">
                    <img src="<?php echo e(asset('frontend/homeimage/report.png')); ?>" alt="Reports" width="45">
                </div>
                <h4 class="service-title">Astrologer</h4>
            </a>
              <a href="<?php echo e(route('front.pujaCategory')); ?>" class="service-card">
                <div class="service-icon-wrapper">
                    <img src="<?php echo e(asset('frontend/homeimage/POOJA.png')); ?>" alt="Puja" width="45">
                </div>
                <h4 class="service-title">Puja</h4>
                <span class="service-badge new">New</span>
            </a>
             <a href="<?php echo e(route('front.getproducts')); ?>" class="service-card">
                <div class="service-icon-wrapper">
                    <img src="<?php echo e(asset('frontend/homeimage/SHOP.png')); ?>" alt="Shop" width="45">
                </div>
                <h4 class="service-title">Shop</h4>
            </a>
            <a href="<?php echo e(route('front.getkundali')); ?>" class="service-card">
                <div class="service-icon-wrapper">
                    <img src="<?php echo e(asset('frontend/homeimage/kundli.png')); ?>" alt="Kundali" width="45">
                </div>
                <h4 class="service-title">Kundali</h4>
            </a>
              <a href="<?php echo e(route('front.horoScope')); ?>" class="service-card">
                <div class="service-icon-wrapper">
                    <img src="<?php echo e(asset('frontend/homeimage/horoscope.png')); ?>" alt="Horoscope" width="45">
                </div>
                <h4 class="service-title">Horoscope</h4>
            </a>

            
            <a href="<?php echo e(route('front.getPanchang')); ?>" class="service-card">
                <div class="service-icon-wrapper">
                    <img src="<?php echo e(asset('frontend/homeimage/panchang.png')); ?>" alt="Panchang" width="45">
                </div>
                <h4 class="service-title">Panchang</h4>
            </a>

          

            <!--<a href="<?php echo e(route('front.groupPujaCategory')); ?>" class="service-card">-->
            <!--    <div class="service-icon-wrapper">-->
            <!--        <img src="<?php echo e(asset('frontend/homeimage/360.png')); ?>" alt="Group Puja" width="45">-->
            <!--    </div>-->
            <!--    <h4 class="service-title">Group Puja</h4>-->
            <!--    <span class="service-badge new">New</span>-->
            <!--</a>-->

           

          
           

            <a href="<?php echo e(route('front.getBlog')); ?>" class="service-card">
                <div class="service-icon-wrapper">
                    <img src="<?php echo e(asset('frontend/homeimage/blog.png')); ?>" alt="Blog" width="45">
                </div>
                <h4 class="service-title">Blog</h4>
            </a>
        </div>
    </div>
</section>
  
  <section class="ib-banner">
    <div class="ib-banner__bg"></div>
    <div class="ib-banner__overlay"></div>
    <div class="container ib-banner__inner">
        <div class="row align-items-center">
            <!-- Left Column -->
            <div class="col-lg-8">
                
                <h1 class="ib-headline text-white">Understand your Life and <br>Times better</h1>
                <p class="ib-sub text-white">Get your Premium Life Kundali Report with Current Year Predictions.</p>
                <a href="<?php echo e(route('front.talkList')); ?>" class="btn ib-cta">
                    Get Started <i class="fas fa-arrow-right ml-2"></i>
                </a>

                <h5 class="mt-5 mb-3 font-weight-bold text-white">Check Your Free Daily Moon Sign Report.</h5>
                <div class="ib-zodiac-grid">
                    <?php $__currentLoopData = $horosign; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $zodiac): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(url('dailyhoroscope/'.$zodiac->slug)); ?>" class="ib-zodiac-card">
                        <div class="ib-zodiac-icon">
                            <img src="<?php echo e(full_asset_path($zodiac->image)); ?>" alt="<?php echo e($zodiac->name); ?>" style="width: 42px;">
                        </div>
                        <div class="ib-zodiac-name"><?php echo e($zodiac->name); ?></div>
                    </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Right Column: Panchang -->
            <div class="col-lg-4 ib-right">
                <div class="panchang-card">
                    <h3 class="text-white font-weight-bold mb-1">Today's Panchang</h3>
                    <p class="text-white-50 small mb-4"><?php echo e($Tpanchangs['response']['date'] ?? date('d-m-Y h:i a')); ?></p>

                    <div class="row g-2 mb-4">
                        <div class="col-6 mb-2">
                            <div class="time-card">
                                🌅 Sunrise: <?php echo e($Tpanchangs['response']['advanced_details']['sun_rise'] ?? '7:00:50 AM'); ?>

                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="time-card">
                                🌇 Sunset: <?php echo e($Tpanchangs['response']['advanced_details']['sun_set'] ?? '6:44:15 PM'); ?>

                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="time-card">
                                🌙 Moonrise: <?php echo e($Tpanchangs['response']['advanced_details']['moon_rise'] ?? '7:45:26 AM'); ?>

                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="time-card">
                                🌓 Moonset: <?php echo e($Tpanchangs['response']['advanced_details']['moon_set'] ?? '8:09:49 PM'); ?>

                            </div>
                        </div>
                    </div>

                    <div class="panchang-details small text-white mt-3">
                        <div class="d-flex justify-content-between py-1 border-bottom border-secondary">
                            <span>Month</span>
                            <span class="text-right">Amanta : <?php echo e($Tpanchangs['response']['advanced_details']['masa']['amanta_name'] ?? 'Phalguna'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-secondary">
                            <span>Samvat</span>
                            <span class="text-right">Vikram <?php echo e($Tpanchangs['response']['advanced_details']['years']['vikram_samvaat'] ?? '2081'); ?> - <?php echo e($Tpanchangs['response']['advanced_details']['years']['vikram_samvaat_name'] ?? 'Pingala'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-secondary">
                            <span>Tithi</span>
                            <span class="text-right"><?php echo e($Tpanchangs['response']['tithi']['name'] ?? 'Dwitiya'); ?> till <?php echo e($Tpanchangs['response']['tithi']['end'] ?? date('D M d Y')." 1:18:41 PM"); ?></span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-secondary">
                            <span>Nakshatra</span>
                            <span class="text-right"><?php echo e($Tpanchangs['response']['nakshatra']['name'] ?? 'PurvaBhadra'); ?> till <?php echo e($Tpanchangs['response']['nakshatra']['end'] ?? date('D M d Y')." 11:44:39 PM"); ?></span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-secondary">
                            <span>Karan</span>
                            <span class="text-right"><?php echo e($Tpanchangs['response']['karana']['name'] ?? 'Balava'); ?> till <?php echo e($Tpanchangs['response']['karana']['end'] ?? date('D M d Y')." 10:57:29 AM"); ?></span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom border-secondary">
                            <span>Yog</span>
                            <span class="text-right"><?php echo e($Tpanchangs['response']['yoga']['name'] ?? 'Sadhya'); ?> till <?php echo e($Tpanchangs['response']['yoga']['end'] ?? date('D M d Y')." 3:58:31 PM"); ?></span>
                        </div>
                    </div>

                    <a href="<?php echo e(route('front.getPanchang')); ?>" class="ib-btn-detailed">
                        Detailed Panchang <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
  </section>
  

        

    <?php if(isset($liveAstrologer ) && count($liveAstrologer)>0): ?>
    <section class="pb-5 " style="background-color: #ebeaeaff;padding-top: 20px;">
        <div class="container">
            <div class="ib-section-header">
                <h2 class="ib-section-title">Live Shows</h2>
                <a href="<?php echo e(route('front.getLiveAstro')); ?>" class="ib-view-all">View All</a>
            </div>

            <div class="owl-carousel owl-theme astroway-live-carousel">
                <?php $__currentLoopData = $liveAstrologer; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $live): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="item">
                        <div class="ib-live-card">
                            <div class="ib-live-badge <?php echo e($live->is_live_now ? 'bg-red' : 'bg-primary'); ?>">
                                <?php echo e($live->is_live_now ? 'Live' : 'Scheduled'); ?>

                            </div>
                            
                            <div class="ib-live-thumb-box">
                                <img src="<?php echo e(full_asset_path($live->profileImage)); ?>" class="ib-live-thumb" alt="<?php echo e($live->name); ?>">
                                <button class="ib-live-follow">+ Follow</button>
                            </div>

                            <h4 class="ib-live-name"><?php echo e($live->name); ?></h4>
                            
                            <div class="ib-live-tag">
                                <?php echo e(explode(',', $live->skill_names)[0]); ?>

                            </div>

                            <?php if($live->is_live_now): ?>
                                <a href="<?php echo e(route('front.LiveAstroDetails', ['astrologerId' => $live->astrologerId])); ?>" class="ib-live-footer">
                                    WATCH NOW <i class="fas fa-chevron-right ml-1"></i>
                                </a>
                            <?php else: ?>
                                <a href="<?php echo e(route('front.astrologerDetails', ['slug' => $live->slug ?? '#'])); ?>" class="ib-live-footer" style="background: var(--primary-purple);">
                                    VIEW PROFILE <i class="fas fa-chevron-right ml-1"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ================= HOROSCOPE SECTION START ================= -->
    <!-- <?php if(isset($horosign) && count($horosign) > 0): ?>
    <section class="py-5" id="redirecthoroscope">
        <div class="container">
            <div class="ib-section-header">
                <h2 class="ib-section-title">Horoscope Prediction</h2>
            </div>
            
            <div class="row">
                <?php $__currentLoopData = $horosign; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sign): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-6 col-md-3 col-lg-2">
                        <a href="<?php echo e(route('front.dailyHoroscope', ['slug' => $sign->slug])); ?>" class="text-decoration-none">
                            <div class="ib-horo-item">
                                <img src="<?php echo e(full_asset_path($sign->image)); ?>" alt="<?php echo e($sign->name); ?>">
                                <div class="ib-horo-name"><?php echo e($sign->name); ?></div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
    <?php endif; ?> -->
<style>
    /*Horoscope style start */
    .as_padderBottom30 {
        padding-bottom: 30px;
    }

    .as_padderTop80 {
        padding-top: 80px;
    }

    .daily_horoscope_box {
        text-align: center;
        padding-bottom: 10px;
        display: block;
        box-shadow: 0 0 12px #9289894f;
        margin-top: 65px;
        border-radius: 5px 30px 5px 30px;
        cursor: pointer;
        background: azure;
    }

    .daily_horoscope_box img {
        height: 90px;
        margin-top: -45px;
        filter: drop-shadow(0.35px 0.35px 4.4px rgba(0, 0, 0, 0.3));
        border-radius: 100px;
        border: 1px solid rosybrown;
        padding: 5px;
    }

    /*Horoscope style end*/
</style>
<!-- ================= HOROSCOPE SECTION END ================= -->

    <?php if(isset($astrologer) && count($astrologer )>0): ?>
    <div class="astroway-astrologers py-5 bg-white">
        <div class="container">
            <div class="ib-section-header" data-aos="fade-up">
                <h2 class="ib-section-title">Top Online Astrologers</h2>
                <a href="<?php echo e(route('front.talkList')); ?>" class="ib-view-all">View All</a>
            </div>

            <div class="row pt-3">
                <div class="col-sm-12" data-aos="fade-up">
                    <div class="owl-carousel owl-theme owl-blur owl-mobile">
                        <?php $__currentLoopData = $astrologer; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $astrologer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="item expertOnline psychic-card" data-psychic-id="<?php echo e($astrologer->id); ?>">
                                <div class="ib-astro-card">
                                    <?php if($astrologer->is_boosted == 1): ?>
                                        <span class="must-try-badge font-11 position-absolute text-white" style="top: 10px; right: 10px; z-index: 2; background: #ff9800; padding: 2px 8px; border-radius: 4px;">Sponsored</span>
                                    <?php endif; ?>

                                    <div class="ib-astro-card__top">
                                        <div class="ib-astro-thumb-box">
                                            <a href="<?php echo e(route('front.astrologerDetails', ['slug' => $astrologer['slug']])); ?>">
                                                <img class="ib-astro-thumb" 
                                                     src="<?php echo e($astrologer->profileImage ? full_asset_path($astrologer->profileImage) : asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png')); ?>" 
                                                     onerror="this.onerror=null;this.src='/build/assets/images/person.png';" 
                                                     alt="<?php echo e($astrologer->name); ?>">
                                                
                                                <?php if($astrologer->chatStatus == 'Online' || $astrologer->callStatus == 'Online'): ?>
                                                    <span class="ib-online-dot"></span>
                                                <?php endif; ?>
                                            </a>
                                            <div class="ib-rating-badge">
                                                <i class="fas fa-star text-warning"></i> <?php echo e(number_format($astrologer->rating, 1)); ?> | <?php echo e($astrologer->reviews); ?>

                                            </div>
                                        </div>

                                        <div class="ib-astro-info">
                                            <div class="d-flex justify-content-between align-items-start mb-1">
                                                <h5 class="ib-astro-name" title="<?php echo e($astrologer->name); ?>"><?php echo e($astrologer->name); ?></h5>
                                                <!-- <button class="ib-btn-follow">+ Follow</button> -->
                                            </div>
                                            <ul class="ib-astro-meta-list">
                                                <li class="ib-astro-meta-item">
                                                    <i class="fas fa-language"></i> <?php echo e(\Str::limit($astrologer->languageKnown, 20)); ?>

                                                </li>
                                                <li class="ib-astro-meta-item">
                                                    <i class="fas fa-graduation-cap"></i> <?php echo e($astrologer->experienceInYears); ?> Years
                                                </li>
                                                <li class="ib-astro-meta-item">
                                                    <i class="fas fa-certificate"></i> <?php echo e(\Str::limit($astrologer->primarySkill, 20)); ?>

                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="ib-astro-card__bottom">
                                        <div class="ib-price-box">
                                            <span class="ib-current-price">₹<?php echo e($astrologer->charge); ?>/Min</span>
                                            <?php if(isset($astrologer->actual_charge) && $astrologer->actual_charge > $astrologer->charge): ?>
                                                <span class="ib-old-price">₹<?php echo e($astrologer->actual_charge); ?>/Min</span>
                                            <?php endif; ?>
                                        </div>

                                        <div class="ib-action-btns">
                                            <a href="<?php echo e(route('front.astrologerDetails', ['slug' => $astrologer['slug'], 'open' => 'chat'])); ?>" class="ib-btn-action">
                                                <i class="fab fa-whatsapp"></i> CHAT
                                            </a>
                                            <?php if($astrologer->callStatus == 'Online'): ?>
                                                <a href="<?php echo e(route('front.astrologerDetails', ['slug' => $astrologer['slug'], 'open' => 'call'])); ?>" class="ib-btn-action">
                                                    <i class="fas fa-phone"></i> CALL
                                                </a>
                                            <?php else: ?>
                                                <button class="ib-btn-action offline" disabled>
                                                    <i class="fas fa-phone-slash"></i> OFFLINE
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- ================= KUNDALI MATCHING SECTION START ================= -->
    <section class="ib-matching-wrapper py-5">
        <div class="container">
            <div class="ib-section-header mb-5 text-center">
                <h2 class="ib-section-title text-black">Kundali Matching</h2>
                
            </div>
            
            <div class="ib-matching-box">
                <div class="ib-matching-card">
                    <div class="ib-divider"></div>
                    <div class="ib-divider-circle">
                        <img src="https://astromanch.com/public/assets/img/inner/matching.svg" alt="Couple">
                    </div>

                    <form id="kundalimatchForm" autocomplete="off">
                        <div class="row">
                            <!-- Boy's Section -->
                            <div class="col-md-6 pr-md-5">
                                <div class="ib-form-header text-center ib-boy-heading">
                                    <h4>Enter Boy's Details</h4>
                                </div>

                                <div class="ib-form-group">
                                    <label>Name</label>
                                    <div class="ib-input-container ib-boy-heading">
                                        <input class="ib-input" name="kundali[0][name]" placeholder="Full Name" type="text" required pattern="^[a-zA-Z\s]{2,50}$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                                        <i class="far fa-user ib-input-icon"></i>
                                    </div>
                                </div>

                                <div class="ib-form-group">
                                    <label>Date of Birth</label>
                                    <div class="ib-input-container">
                                        <input type="date" name="kundali[0][birthDate]" class="ib-input" required>
                                    </div>
                                </div>

                                <div class="ib-form-group">
                                    <label>Time of Birth</label>
                                    <div class="ib-input-container">
                                        <input type="time" id="birthTimeBoy" name="kundali[0][birthTime]" class="ib-input">
                                        <div id="birthTimeErrorBoy" class="error">Required if checkbox is off.</div>
                                    </div>
                                    <div class="mt-2 font-12">
                                        <input type="checkbox" id="dontKnowTimeBoy"> Don't know birth time
                                    </div>
                                </div>

                                <div class="ib-form-group">
                                    <label>Place of Birth</label>
                                    <div class="ib-input-container">
                                        <input class="ib-input" placeholder="City, State, Country" id="boyaddress" name="kundali[0][birthPlace]" type="text" required>
                                        <button type="button" class="ib-search-btn"><i class="fa fa-search"></i></button>
                                    </div>
                                </div>

                                <div class="ib-form-group">
                                    <label>Type</label>
                                    <select name="kundali[0][match_type]" class="ib-input" required>
                                        <option value="North">North</option>
                                        <option value="South">South</option>
                                    </select>
                                </div>

                                <!-- Hidden fields -->
                                <input type="hidden" value="Male" name="kundali[0][gender]">
                                <input type="hidden" id="boylatitude" name="kundali[0][latitude]">
                                <input type="hidden" id="boypdftype" name="kundali[0][pdf_type]" value="basic">
                                <input type="hidden" id="boylongitude" name="kundali[0][longitude]">
                                <input type="hidden" id="boytimezone" name="kundali[0][timezone]" value="5.5">
                                <input type="hidden" value="en" name="kundali[0][lang]">
                                <input type="hidden" value="1" name="kundali[0][forMatch]">
                                <input type="hidden" value="true" name="is_match">
                                <input type="hidden" value="0" name="amount">
                            </div>

                            <!-- Girl's Section -->
                            <div class="col-md-6 pl-md-5">
                                <div class="ib-form-header text-center ib-girl-heading">
                                    <h4>Enter Girl's Details</h4>
                                </div>

                                <div class="ib-form-group">
                                    <label>Name</label>
                                    <div class="ib-input-container ib-girl-heading">
                                        <input class="ib-input" name="kundali[1][name]" placeholder="Full Name" type="text" required pattern="^[a-zA-Z\s]{2,50}$" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">
                                        <i class="far fa-user ib-input-icon"></i>
                                    </div>
                                </div>

                                <div class="ib-form-group">
                                    <label>Date of Birth</label>
                                    <div class="ib-input-container">
                                        <input type="date" name="kundali[1][birthDate]" class="ib-input" required>
                                    </div>
                                </div>

                                <div class="ib-form-group">
                                    <label>Time of Birth</label>
                                    <div class="ib-input-container">
                                        <input type="time" id="birthTimeGirl" name="kundali[1][birthTime]" class="ib-input">
                                        <div id="birthTimeErrorGirl" class="error">Required if checkbox is off.</div>
                                    </div>
                                    <div class="mt-2 font-12">
                                        <input type="checkbox" id="dontKnowTimeGirl"> Don't know birth time
                                    </div>
                                </div>

                                <div class="ib-form-group">
                                    <label>Place of Birth</label>
                                    <div class="ib-input-container">
                                        <input class="ib-input" placeholder="City, State, Country" id="girladdress" name="kundali[1][birthPlace]" type="text" required>
                                        <button type="button" class="ib-search-btn"><i class="fa fa-search"></i></button>
                                    </div>
                                </div>

                                <div class="ib-form-group">
                                    <label>Type</label>
                                    <select name="kundali[1][match_type]" class="ib-input" required>
                                        <option value="North">North</option>
                                        <option value="South">South</option>
                                    </select>
                                </div>

                                <!-- Hidden fields -->
                                <input type="hidden" value="Female" name="kundali[1][gender]">
                                <input type="hidden" id="girllatitude" name="kundali[1][latitude]">
                                <input type="hidden" id="girlpdftype" name="kundali[1][pdf_type]" value="basic">
                                <input type="hidden" id="girllongitude" name="kundali[1][longitude]">
                                <input type="hidden" id="girltimezone" name="kundali[1][timezone]" value="5.5">
                                <input type="hidden" value="en" name="kundali[1][lang]">
                                <input type="hidden" value="1" name="kundali[1][forMatch]">
                            </div>
                        </div>

                        <div class="ib-submit-container">
                            <?php if(authcheck()): ?>
                            <button class="ib-btn-submit" id="kundalimatchloaderbtn" type="button" style="display:none;" disabled>
                                <span class="spinner-border spinner-border-sm" role="status"></span> Loading...
                            </button>
                            <button type="submit" id="showKundalimatchbtn" class="ib-btn-submit">CHECK YOUR COMPATIBILITY</button>
                            <?php else: ?>
                            <button type="button" class="ib-btn-login" data-toggle="modal" data-target="#loginSignUp">Login To View</button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!-- ================= KUNDALI MATCHING SECTION END ================= -->

    <?php if(isset($stories) && count($stories)>0): ?>
        <section class="ib-stories-section">
            <div class="container">
                <div class="ib-stories-shell">
                    <div class="ib-section-header border-0 mb-0 pb-0">
                        <h2 class="ib-section-title">Stories</h2>
                    </div>
                    <p class="ib-stories-copy">See stories from top-rated <?php echo e(ucfirst($professionTitle)); ?>s in a cleaner, easier-to-browse layout.</p>
                    <div class="stories-container">
                        <?php $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="story <?php echo e($story->allStoriesViewed > 0 ? 'viewed' : ''); ?>" data-astrologer-id="<?php echo e($story->astrologerId); ?>" data-astrologer-name="<?php echo e($story->name); ?>" data-astrologer-profile="<?php echo e($story->profileImage); ?>">
                            <?php if($story->profileImage): ?>
                            <img src="<?php echo e(full_asset_path($story->profileImage)); ?>" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="Customer image" onclick="openImage('<?php echo e($story->profileImage); ?>')" />
                            <?php else: ?>
                            <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png')); ?>" alt="<?php echo e($story->name); ?>">
                            <?php endif; ?>
                            <p><?php echo e($story->name); ?></p>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- Story Modal -->
        <div class="modal fade" id="storyModal" tabindex="-1" aria-labelledby="storyModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <img id="astrologerProfileImage" src="" alt="Astrologer Profile Image" class="rounded-circle" style="height: 40px;width:40px">
                        <span class="modal-title mt-2 ml-2" id="astrologerName"></span>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                            <ol class="carousel-indicators" id="carouselIndicators"></ol>
                            <div class="carousel-inner" id="carouselInner"></div>
                            <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev" style="margin-top:82px;">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                            </a>
                            <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next"  style="margin-top:82px;">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <?php if(isset($astrologyVideo) && count($astrologyVideo) > 0): ?>
        <section class="py-5 bg-white" id="calculator"
            style="background: url('<?php echo e(asset('frontend/homeimage/videobackground.jpeg')); ?>');">
            <div class="container-fluid">
                <h2 class="text-center text-black py-3 font-28">Astrology Videos</h2>
        
                <!-- Marquee Container -->
                <div class="marquee-wrapper overflow-hidden position-relative">
                    <div class="marquee d-flex">
                        <?php $__currentLoopData = $astrologyVideo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="javascript:;" 
                               class="video-link mx-2" 
                               data-video="<?php echo e($video->youtubeLink); ?>" 
                               data-description="<?php echo e(\Illuminate\Support\Str::words($video->description, 30, '...')); ?>"
                               data-toggle="modal" 
                               data-target="#videoModal">
                                <div class="video-card position-relative">
                                    <img class="video-thumbnail img-fluid" style="height:160px" src="<?php echo e(full_asset_path($video->coverImage)); ?>" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="Customer image" onclick="openImage('<?php echo e($video->coverImage); ?>')" />

                                    <img style="cursor: pointer;" class="position-absolute youtube-icon"
                                        src="<?php echo e(asset('frontend/homeimage/youtube.svg')); ?>" alt="">
                                    <div class="video-title text-center mt-2"><?php echo e($video->videoTitle); ?></div>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        
                        <!-- Duplicate for infinite loop -->
                        <?php $__currentLoopData = $astrologyVideo; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $video): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="javascript:;" 
                               class="video-link mx-2" 
                               data-video="<?php echo e($video->youtubeLink); ?>" 
                               data-description="<?php echo e(\Illuminate\Support\Str::words($video->description, 30, '...')); ?>"
                               data-toggle="modal" 
                               data-target="#videoModal">
                                <div class="video-card position-relative">
                                    <img class="video-thumbnail img-fluid" style="height:160px"  src="<?php echo e(full_asset_path($video->coverImage)); ?>" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="Customer image" onclick="openImage('<?php echo e($video->coverImage); ?>')" />

                                    <img style="cursor: pointer;" class="position-absolute youtube-icon"
                                        src="<?php echo e(asset('frontend/homeimage/youtube.svg')); ?>" alt="">
                                    <div class="video-title text-center mt-2"><?php echo e($video->videoTitle); ?></div>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>

        <!-- Modal -->
        <div class="modal fade mt-5" id="videoModal" tabindex="-1" role="dialog" aria-labelledby="videoModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header border-0">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="font-size: 30px;">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body p-0">
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" id="videoIframe" src="" allowfullscreen></iframe>
                        </div>
                        <h3 class="p-3 bg-success text-white">Video Description</h3>
                        <div class="video-description mt-2 p-3" id="videoDescription"></div>
                    </div>
                </div>
            </div>
        </div>





    <?php if(isset($Productlist) && count($Productlist) > 0): ?>
    <section class="ib-product-section" data-aos="fade-up">
        <div class="container">
            <div class="ib-product-header">
                <h2 class="ib-product-title">Our <span>Products</span></h2>
                <p class="ib-product-subtitle">Get Genuine Astrological Products.</p>
                
                <div class="ib-currency-selector d-none d-md-block">
                    <a href="<?php echo e(route('front.getproducts')); ?>" class="ib-currency-btn">
                        <?php echo e($currency['value'] ?? 'INR'); ?> <i class="fa fa-chevron-down"></i>
                    </a>
                </div>
            </div>

            <div class="owl-carousel owl-theme ib-products-carousel">
                <?php $__currentLoopData = $Productlist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="item">
                        <div class="ib-product-card">
                            <div class="ib-product-img-wrapper">
                                <img class="ib-product-img" src="<?php echo e(full_asset_path($product->productImage)); ?>" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="<?php echo e($product->name); ?>" onclick="openImage('<?php echo e($product->productImage); ?>')">
                            </div>
                            <div class="ib-product-content">
                                <h3 class="ib-product-name"><?php echo e($product->name); ?></h3>
                                <div class="ib-product-price">
                                    <?php if($walletType == 'coin'): ?>
                                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                    <?php else: ?>
                                        <?php echo e($currency['value']); ?>

                                    <?php endif; ?>
                                    <?php echo e(number_format($product->amount, 2)); ?>

                                </div>
                                <div class="ib-product-meta">
                                    <div class="ib-stars">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star-half-alt"></i>
                                        <span class="ml-1 text-muted">(2)</span>
                                    </div>
                                    <div class="ib-comments">
                                        0 Comments
                                    </div>
                                </div>
                                <div class="ib-product-footer">
                                    <a href="<?php echo e(route('front.getproductDetails', ['slug' => $product->slug])); ?>" class="ib-btn-buy">Buy Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <div class="text-center mt-5">
                <a href="<?php echo e(route('front.getproducts')); ?>" class="btn px-5 py-2" style="border: 2px solid var(--primary-purple); color: var(--primary-purple); font-weight: 700; border-radius: 30px;">See All Products</a>
            </div>
        </div>
    </section>
    <?php endif; ?>


    <?php if(isset($astrotalkInNews) && count($astrotalkInNews) > 0): ?>
        <section class="ib-testimonial-section py-5">
            <div class="container text-center">
                <div class="ib-section-header border-0 mb-4 text-center d-block">
                    <h2 class="ib-section-title text-white">What Our Happy Users Say</h2>
                    <p class="text-white-50 mt-2">Real experiences from our global community</p>
                </div>

                <div class="owl-carousel owl-theme ib-testi-carousel mt-5">
                    <?php $__currentLoopData = $astrotalkInNews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="item">
                            <div class="ib-testi-card">
                                <div class="ib-testi-quote">
                                    <i class="fas fa-quote-left"></i>
                                </div>
                                <p class="ib-testi-text text-muted"><?php echo e((strip_tags($testi->description))); ?></p>
                                <div class="ib-testi-stars">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <div class="ib-testi-user mt-4">
                                    <img src="<?php echo e(full_asset_path($testi->bannerImage)); ?>" 
                                         onerror="this.onerror=null;this.src='/build/assets/images/person.png';" 
                                         class="ib-testi-user-img" 
                                         alt="<?php echo e($testi->channel); ?>">
                                    <div class="ib-testi-user-info ml-3 text-left">
                                        <h5 class="ib-testi-user-name mb-0"><?php echo e($testi->channel); ?></h5>
                                        <small class="text-muted">Verified User</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
<style>
    .ib-testimonial-section {
        background: linear-gradient(135deg, var(--theme-purple), #5e35b1);
        padding: 80px 0;
        position: relative;
        overflow: hidden;
    }
    .ib-testimonial-section::before {
        content: "";
        position: absolute;
        top: -10%;
        right: -5%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        z-index: 1;
    }
    .ib-testi-card {
        background: #fff;
        border-radius: 24px;
        padding: 40px 30px 30px;
        position: relative;
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        margin: 20px 10px;
        height: 100%;
        border: 1px solid rgba(255,255,255,0.2);
    }
    .ib-testi-quote {
        position: absolute;
        top: -20px;
        left: 40px;
        width: 44px;
        height: 44px;
        background: #ffbc00;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        box-shadow: 0 8px 15px rgba(255,188,0,0.3);
    }
    .ib-testi-text {
        font-size: 15px;
        line-height: 1.7;
        font-style: italic;
        margin-bottom: 20px;
    }
    .ib-testi-stars {
        margin-bottom: 15px;
        font-size: 13px;
    }
    .ib-testi-user {
        display: flex;
        align-items: center;
        border-top: 1px solid #f0f0f0;
        padding-top: 20px;
    }
    .ib-testi-user-img {
        width: 55px !important;
        height: 55px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #f8f9fa;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    .ib-testi-user-name {
        font-size: 16px;
        font-weight: 800;
        color: #333;
    }
    
    /* Carousel Navigation */
    .ib-testi-carousel .owl-dots {
        margin-top: 30px;
    }
    .ib-testi-carousel .owl-dot span {
        background: rgba(255,255,255,0.3) !important;
    }
    .ib-testi-carousel .owl-dot.active span {
        background: #fff !important;
    }

<style>
    /* ── Blogs Section (New Design) ── */
    .ib-blog-section {
        padding: 50px 0;
        background: #fff;
    }
    .ib-blog-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }
    .ib-blog-title {
        font-size: 24px;
        font-weight: 800;
        color: #000;
        margin: 0;
    }
    .ib-blog-view-all {
        border: 1px solid var(--theme-purple);
        color: #333 !important;
        padding: 5px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s;
        text-decoration: none !important;
    }
    .ib-blog-view-all:hover { background: var(--theme-purple); color: #fff !important; }

    .ib-blog-card {
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.3s ease;
        border: 1px solid #f0f0f0;
    }
    .ib-blog-card:hover { transform: translateY(-5px); }
    
    .ib-blog-img-wrapper {
        position: relative;
        width: 100%;
        padding-top: 56.25%; /* 16:9 Aspect Ratio */
        overflow: hidden;
    }
    .ib-blog-img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .ib-blog-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        width: 25px;
        height: 25px;
        background: var(--theme-purple);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 12px;
        color: #fff;
        z-index: 2;
    }

    .ib-blog-content {
        padding: 15px;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .ib-blog-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #222;
        line-height: 1.4;
        margin-bottom: 15px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        height: 45px;
    }
    .ib-blog-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: auto;
        padding-top: 10px;
        border-top: 1px solid #f5f5f5;
    }
    .ib-blog-author-info {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        color: #666;
    }
    .ib-blog-author-img {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #eee;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .ib-blog-author-img img { width: 100%; height: 100%; object-fit: cover; }
    
    .ib-blog-arrow-btn {
        width: 24px;
        height: 24px;
        background: var(--theme-purple);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 10px;
        border: none;
    }
</style>
<?php if(isset($blog) && count($blog) > 0): ?>
    <section class="ib-blog-section">
        <div class="container">
            <div class="ib-blog-header">
                <h2 class="ib-blog-title">Blogs</h2>
                <a href="<?php echo e(route('front.getBlog')); ?>" class="ib-blog-view-all">View All</a>
            </div>
            
            <div class="row">
                <?php $__currentLoopData = $blog; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bloglist): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="col-md-4 mb-4">
                        <a href="<?php echo e(route('front.getBlogDetails', ['slug' => $bloglist->slug])); ?>" class="text-decoration-none">
                            <div class="ib-blog-card">
                                <div class="ib-blog-img-wrapper">
                                    <div class="ib-blog-badge">A</div>
                                    <img class="ib-blog-img" src="<?php echo e(full_asset_path($bloglist->blogImage)); ?>" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="<?php echo e($bloglist->title); ?>" />
                                </div>
                                
                                <div class="ib-blog-content">
                                    <h3 class="ib-blog-card-title"><?php echo e($bloglist->title); ?></h3>
                                    
                                    <div class="ib-blog-footer">
                                        <div class="ib-blog-author-info">
                                            <div class="ib-blog-author-img">
                                                <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="author">
                                            </div>
                                            <span><?php echo e($bloglist->author ?: 'Yuva Astro Team'); ?> | <?php echo e(date('D, M d, Y h:i A', strtotime($bloglist->postedOn ?: $bloglist->created_at))); ?></span>
                                        </div>
                                        <button class="ib-blog-arrow-btn">
                                            <i class="fas fa-chevron-right"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
<?php endif; ?>
     <div class="py-5 bg-pink-light">
            <div class="container">
                <div class="row ">
                    <div class="col-sm-12">
                        <h2 class="heading text-center">What Is Astrology?<span onclick="toggleIcon(this)" class="ml-3" data-toggle="collapse"
                                href="#collapse-faq" role="button" aria-expanded="false"
                                aria-controls="collapse-faq"><i class="fa fa-chevron-down color-red"></i></span></h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="collapse py-4 font-14" id="collapse-faq">
                            <h3 class="font-weight-bold">Astrology Is The Language Of The Universe</h3>
                            <p>Astrology predictions are based on the position and movements of planets and
                                celestial bodies in the Universe that impact our life quality. This can be studied
                                by creating an offline or online horoscope of individuals. This affects not only the
                                people but also controls the occurrence of certain events happening in the sublunar
                                world.</p>
                            <p>Some may call it pseudo-science, and others call it predictive science. The science
                                that is Astrology inspires people to know the various aspects of their life and take
                                it in the right direction. From making life predictions on the basis of a detailed
                                Kundali or telling you about the near future through daily, weekly and monthly
                                horoscopes, Astrology is the medium through which you can get a glimpse of what the
                                future will bring for you.</p>
                            <p>There is one aspect of offline and online Astrology prediction where the impacts of
                                planetary transition can be seen. And when it is related to the Zodiacs, it happens
                                as various planets cross the sectors of each zodiac in the sky. It impacts the
                                natives of different zodiacs differently. And one more way is by analyzing the
                                planetary position in various houses of one&#39;s Kundli.</p>
                            <p>Astrology reading is quite extensive. It is all about studying the 9 planets placed
                                in the twelve houses of one&#39;s Kundli and their impact on their life. These
                                planets are the Sun, Moon, Mercury, Venus, Mars, Jupiter, Saturn, Rahu, and Ketu.
                                Some of these planets positively impact human life, and others affect it adversely.
                                It depends on their house placement.</p>
                            <p>For example, it is not always a compulsion that Saturn will bring negative impacts or
                                Jupiter will be a positive one.</p>
                            <p>Every house in the Kundli represents a different aspect of one&#39;s life. Similarly,
                                Sun Signs, Moon Signs, Ascendants, and Descendants have their own significance. So
                                it is not a confined subject, and the best way to know your future through the power
                                of Astrology is to talk to an online <?php echo e(ucfirst($professionTitle)); ?> and get a detailed analysis of your
                                online horoscope covering every aspect of your life.</p>

                            <h3 class="font-weight-bold">Astrology Predictions And Its Benefits</h3>
                            <p>Offline and online Astrology predictions have the power to forecast the future by
                                analyzing the positions of the planets as they move and studying their impact on
                                your life.</p>
                            <p>An online horoscope is essentially a blueprint of your life that can help you gain
                                clarity about the different aspects of your life, your personality and your future.
                                Although there are several benefits of Astrological predictions, the best one
                                remains timely guidance, and remedial suggestions to help avoid any unfavorable
                                events coming your way. Or even if not eliminate them altogether, the offline and
                                online Astro remedies can at least minimize their impacts. It is best if the
                                guidance comes from the best <?php echo e(ucfirst($professionTitle)); ?> in India.</p>
                            <p>You can take advantage of staying a step ahead of time in every aspect of your life,
                                be it love, money, career, marriage, family, or anything else. Online Astrology has
                                the power to show you the right path that will lead you towards a successful and
                                happy life.</p>

                            <h3 class="font-weight-bold">How Online Astrology Services Can Benefit You</h3>
                            <p>You know how well you can take your life in the right direction with right Astro
                                guidance, so why not get it from the comfort of your home.</p>

                            <p>Keeping the convenience, comfort and flexibility in mind, <?php echo e(ucfirst($appname)); ?> has
                                introduced the best online Astrology consultation services. You can choose from
                                online <?php echo e(ucfirst($professionTitle)); ?>s, numerologists, palmists, and <a href="#" target="_blank">tarot
                                    reading experts</a> to get answers for your concerns.
                                This has been done while keeping various factors in mind that can benefit you.</p>
                            <ul class="pl-3">
                                <li>It is the most hassle-free way to connect with the best <?php echo e(ucfirst($professionTitle)); ?>s.</li>
                                <li>Online Astrology services are the most time-saving and affordable way to connect
                                    with top <?php echo e(ucfirst($professionTitle)); ?>s and get consultations, anytime and anywhere.</li>
                                <li>It makes it convenient for people to talk to an <?php echo e(ucfirst($professionTitle)); ?> openly as your
                                    privacy and confidentiality is strictly maintained.</li>
                                <li>You can choose the best <?php echo e(ucfirst($professionTitle)); ?> online among nearly 100+ <?php echo e(ucfirst($professionTitle)); ?>s that you
                                    think matches your requirements perfectly.</li>
                            </ul>


                            <h3 class="font-weight-bold">Online Astrology Consultation Services By <?php echo e(ucfirst($appname)); ?>

                            </h3>
                            <p><?php echo e(ucfirst($appname)); ?> has established its footprints in the online Astrology services,
                                helping people get through their life problems. This is done by the best online
                                <?php echo e(ucfirst($professionTitle)); ?>s who are experienced and renowned in this domain. Our <?php echo e(ucfirst($professionTitle)); ?>s are
                                available 24/7 to help people with their Astro advice on the best website for
                                Astrology.</p>
                            <p><?php echo e(ucfirst($appname)); ?> strives to provide the best Astrology consultation services by the best
                                <?php echo e(ucfirst($professionTitle)); ?>s. Our professional <?php echo e(ucfirst($professionTitle)); ?>s are not only limited to providing guidance
                                and insights into various aspects of your life. They are also your friend and
                                partner to get you through difficult situations. Another thing is that they are not
                                only traditional <?php echo e(ucfirst($professionTitle)); ?>s. There are also tarot reading experts and <a href="#"
                                    target="_blank">numerologists</a> to give you a range of Astrology services.
                            </p>
                            <p>You know that you need an online Astrology reading session at <?php echo e(ucfirst($appname)); ?>, so you
                                should understand how it works.</p>
                            <p>Here are the steps you can follow to reach the expert <?php echo e(ucfirst($professionTitle)); ?>s on the best
                                <?php echo e(ucfirst($professionTitle)); ?> site.</p>
                            <ul class="pl-3">
                                <li>Download the <?php echo e(ucfirst($appname)); ?> app</li>
                                <li>Sign up with your basic details</li>
                                <li>Enjoy your free session of online Astrology consultation</li>
                                <li>Recharge your wallet</li>
                                <li>Choose the best <?php echo e(ucfirst($professionTitle)); ?> online with whom you want to consult</li>
                                <li>Enjoy your live chat/call session with the best online <?php echo e(ucfirst($professionTitle)); ?>s</li>
                            </ul>
                            <p>So are you now confused about how you can choose the best <?php echo e(ucfirst($professionTitle)); ?> for your
                                session? The one who can make the most accurate online horoscope? Here are the
                                things to consider.</p>
                            <p>First of all, categorize your query based on various issues like love, finance,
                                family, etc. Then look for the expert <?php echo e(ucfirst($professionTitle)); ?>s of that particular aspect and
                                choose them based on the ratings they get from their clients. These ratings are
                                based on the quality of the session. Or you can go a step further and read their
                                descriptions where their experience and expertise are mentioned.</p>
                            <p>That&#39;s how you will get in touch with the expert <?php echo e(ucfirst($professionTitle)); ?> that will provide the
                                guidance you need for all your life problems along with the most effective
                                solutions.</p>


                            <h3 class="font-weight-bold">Online <?php echo e(ucfirst($professionTitle)); ?>s Of <?php echo e(ucfirst($appname)); ?></h3>
                            <p><?php echo e(ucfirst($appname)); ?> connects you with India&#39;s top <?php echo e(ucfirst($professionTitle)); ?>s!</p>
                            <p>We at <?php echo e(ucfirst($appname)); ?> consider it our responsibility to connect you with India&#39;s
                                best online <?php echo e(ucfirst($professionTitle)); ?>s. And to make sure that you get the most satisfactory
                                experience after each session, whether through live chat or call, we are highly
                                particular about choosing our <?php echo e(ucfirst($professionTitle)); ?>s.</p>
                            <p>There are a lot of factors that we consider before an <?php echo e(ucfirst($professionTitle)); ?> comes on board with
                                us.</p>
                            <ul class="pl-3">
                                <li>Educational qualifications</li>
                                <li>Area of expertise</li>
                                <li>Years of experience</li>
                                <li>Method of practice (Astrology, numerology, tarot card reading, etc.)</li>
                            </ul>
                            <p>We make sure that our clients get what they expect. So, we ensure that only the best
                                and the most knowledgeable <?php echo e(ucfirst($professionTitle)); ?>s are associated with us. <?php echo e(ucfirst($professionTitle)); ?>s go
                                through a multi-layer screening process to become a part of our community. And they
                                come from all over the country. All the <?php echo e(ucfirst($professionTitle)); ?>s who are associated with us are
                                certified and verified for their area of expertise. We leave no stone unturned to
                                ensure you get the best guidance by the best <?php echo e(ucfirst($professionTitle)); ?>s.</p>
                            <p>You can get their guidance regarding <a href="#" target="_blank">your online
                                    horoscope</a>, Kundli matching, general online
                                predictions, etc.</p>
                            <p>Search for the phrase &#39;the best <?php echo e(ucfirst($professionTitle)); ?> near me,&#39; and you will get the
                                relevant results wherever you are. But with <?php echo e(ucfirst($appname)); ?>, you will still find the
                                best <?php echo e(ucfirst($professionTitle)); ?>s and get their guidance from the comfort of your home.</p>
                            <p>So whenever you consult with an expert <?php echo e(ucfirst($professionTitle)); ?> at <?php echo e(ucfirst($appname)); ?>, you get only the
                                best!</p>


                            <h3 class="font-weight-bold">Online Astrology Predictions Categories</h3>
                            <p>You can discuss anything troubling you with a professional <?php echo e(ucfirst($professionTitle)); ?>. Still, in case
                                you need clarity, here are the buckets of specific categories in which you can put
                                your queries.</p>

                            <ul class="pl-3">
                                <li>
                                    <p class="font-weight-bold mb-0">Love and relationships</p>
                                    <p>Here, you can <a href="#" target="_blank">ask an <?php echo e(ucfirst($professionTitle)); ?> any question
                                            related to your
                                            relationship</a>, whether past, present, or future. It also answers the
                                        question about your ex's feelings or maybe issues related to cheating, etc.
                                    </p>
                                </li>
                                <li>
                                    <p class="font-weight-bold mb-0">Marriage and family</p>

                                    <p><a href="#" target="_blank">Ask questions related to your married life</a>.
                                        It
                                        taps the issues related to infidelity, general future, or even second
                                        marriage.</p>
                                </li>
                                <li>
                                    <p class="font-weight-bold mb-0">Career and job</p>
                                    <p>Under this category, all the questions related to your work will be placed.
                                        It can be anything from workplace conflicts to promotions to being confused
                                        between two options.</p>
                                </li>
                                <li>
                                    <p class="font-weight-bold mb-0">Money and finance</p>
                                    <p>This category will have questions that concern money. It may be related to
                                        your current financial position or the future, or maybe the reasons
                                        affecting it or how you can improve.</p>
                                </li>
                            </ul>
                            <p>These are the four primary and basic categories under which almost every question can
                                be put. Then it will be convenient for you to choose the expert <?php echo e(ucfirst($professionTitle)); ?>s who will
                                answer your question. It will be done through Vedic Astrology predictions, tarot
                                reading, numerology, and palmistry to give you the best insights.</p>
                            <p><?php echo e(ucfirst($appname)); ?> is your ultimate destination for all your online Astrology consultation
                                needs. Here you can get the best guidance from the top <?php echo e(ucfirst($professionTitle)); ?>s who will help you
                                make the best and the most beneficial decisions in life.</p>

                            <h3 class="font-weight-bold pt-4 pb-3">FAQs Related To Astrology &amp; <?php echo e(ucfirst($appname)); ?>

                            </h3>
                            <div itemscope itemtype='https://schema.org/FAQPage'>
                                <ol class="pl-3">
                                    <li>
                                        <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                            <p itemprop="name" class="font-weight-bold mb-0">What are Astrology
                                                predictions based on?</p>
                                            <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                                <p itemprop="text">Astrology predictions are basically the
                                                    analysis of the position of planets and stars and how they move
                                                    to impact the world and each individual existing there. So the
                                                    basis of offline and online Astrology predictions is the
                                                    movement and transits of the planets in the Universe.</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                            <p itemprop="name" class="font-weight-bold mb-0">What are Astrology
                                                and zodiac?</p>
                                            <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                                <p itemprop="text">Zodiac signs are the signs that develop the
                                                    internal and external personality of someone, and Astrology
                                                    defines the changes in that personality concerning the planetary
                                                    movements.</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                            <p itemprop="name" class="font-weight-bold mb-0">How do Astrology
                                                predictions help me to deal with my problems?</p>
                                            <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                                <p itemprop="text">Astrology predictions can keep you a step ahead
                                                    of time where you can know what is waiting for you in the
                                                    future. And with proper guidance, you can be better prepared to
                                                    deal with the problems and challenges you might face in the
                                                    future.</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                            <p itemprop="name" class="font-weight-bold mb-0">How can online
                                                Astrology predictions be so accurate? Is there any scientific reason
                                                behind it?</p>
                                            <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                                <p itemprop="text">Astrology services are based on
                                                    pseudo-scientific practice that provides Astrology predictions
                                                    to individuals based on the movements of planets. These offline
                                                    and online Astrology predictions can be general and specific
                                                    depending on the type of reading.</p>
                                            </div>
                                        </div>
                                    </li>

                                    <li>
                                        <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                            <p itemprop="name" class="font-weight-bold mb-0">How reliable are
                                                the <?php echo e(ucfirst($appname)); ?> <?php echo e(ucfirst($professionTitle)); ?>s?</p>
                                            <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                                <p itemprop="text">The credibility of <?php echo e(ucfirst($appname)); ?>&#39;s
                                                    <?php echo e(ucfirst($professionTitle)); ?>s can be seen through the reviews and the ratings they
                                                    get from people like you after their session with them. All our
                                                    <?php echo e(ucfirst($professionTitle)); ?>s are verified for their experience and expertise.</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                            <p itemprop="name" class="font-weight-bold mb-0">Can I ask personal
                                                questions?</p>
                                            <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                                <p itemprop="text"><?php echo e(ucfirst($appname)); ?>&#39;s <?php echo e(ucfirst($professionTitle)); ?>s have expertise
                                                    in every aspect of life. This includes both personal and general
                                                    queries. So you can very well ask an <?php echo e(ucfirst($professionTitle)); ?> online any
                                                    question related to the issue that is troubling you.</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                            <p itemprop="name" class="font-weight-bold mb-0">What type of a
                                                question can I ask an <?php echo e(ucfirst($professionTitle)); ?>?</p>
                                            <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                                <p itemprop="text">A good <?php echo e(ucfirst($professionTitle)); ?> is there to solve all your
                                                    queries and concerns regarding life. So you can ask an
                                                    <?php echo e(ucfirst($professionTitle)); ?> any question except those that break the sanctity of
                                                    this spiritual practice. It includes queries related to black
                                                    magic, death, afterlife, etc.</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                            <p itemprop="name" class="font-weight-bold mb-0">Can I speak to the
                                                same <?php echo e(ucfirst($professionTitle)); ?> when I call again?</p>
                                            <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                                <p itemprop="text">Yes, you can always choose the <?php echo e(ucfirst($professionTitle)); ?> of
                                                    your choice. And if you want to talk to the same <?php echo e(ucfirst($professionTitle)); ?>

                                                    again, you have to select them again for your session through
                                                    the defined process.</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                            <p itemprop="name" class="font-weight-bold mb-0">Can I talk to an
                                                <?php echo e(ucfirst($professionTitle)); ?> for free?</p>
                                            <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                                <p itemprop="text">You can connect with the best <?php echo e(ucfirst($professionTitle)); ?>s
                                                    without paying anything for your first session. After that, you
                                                    need to recharge your wallet with a basic amount to connect with
                                                    them. You can either chat with an <?php echo e(ucfirst($professionTitle)); ?> or call them.</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                            <p itemprop="name" class="font-weight-bold mb-0">How much does it
                                                cost to see an <?php echo e(ucfirst($professionTitle)); ?>?</p>
                                            <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                                <div itemprop="text">
                                                    <p>You can connect with the <?php echo e(ucfirst($professionTitle)); ?>s through live chat or
                                                        call. You need to sign up and register absolutely for free
                                                        to get there. After that, you can also avail your first free
                                                        chat session but moving forward, you need to recharge your
                                                        wallet.</p>
                                                    <p>The rates of each <?php echo e(ucfirst($professionTitle)); ?> vary. These are based on their
                                                        expertise, experience, and exposure. So how much you will
                                                        pay will depend on the <?php echo e(ucfirst($professionTitle)); ?> you choose.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
                                            <p itemprop="name" class="font-weight-bold mb-0">Who is the best
                                                online <?php echo e(ucfirst($professionTitle)); ?>?</p>
                                            <div itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                                                <p itemprop="text">Every <?php echo e(ucfirst($professionTitle)); ?> at <?php echo e(ucfirst($appname)); ?> is the best.
                                                    Still, the one who can cater to your specific requirements based
                                                    on the area of expertise will be the best for you. At Anytime
                                                    Astro, you can connect with the best <?php echo e(ucfirst($professionTitle)); ?>s in India.</p>
                                            </div>
                                        </div>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="astroway-about d-none d-md-block py-4 py-md-5">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <h2 class="text-md-center heading">WHY <?php echo e(ucfirst($appname)); ?>?</h2>
                        <p class="text-md-center">One of the best online Astrology platforms to connect with
                            experienced and verified <?php echo e(ucfirst($professionTitle)); ?>s</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="accordion" id="faq">

                            <?php foreach ($webfaqs as $index => $faqItem): ?>
                            <div class="card">
                                <div class="card-header" id="faqhead<?php echo $index + 1; ?>">
                                    <h3 class="panel-title mb-0">
                                        <a href="#" class="btn btn-header-link collapsed font-18" data-toggle="collapse"
                                        data-target="#faq<?php echo $index + 1; ?>" aria-expanded="false"
                                        aria-controls="faq<?php echo $index + 1; ?>">
                                        <?php echo e($faqItem->title); ?>

                                        </a>
                                    </h3>
                                </div>

                                <div id="faq<?php echo $index + 1; ?>" class="collapse" aria-labelledby="faqhead<?php echo $index + 1; ?>"
                                    data-parent="#faq">
                                    <div class="card-body">
                                    <?php echo e($faqItem->description); ?>

                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="astroway-about-mobile d-md-none bg-pink py-4">
            <div class="container">
                <h2 class="heading text-center">WHY <?php echo e(ucfirst($appname)); ?>?</h2>
                <div class="row pt-4 pb-2">
                    <div class="col-4 text-center">
                        <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/images/about1.svg')); ?>"
                            class="img-fluid" />
                        <p class="font-weight-semi-bold pt-3 font-14">Verified <?php echo e(ucfirst($professionTitle)); ?>s</p>
                    </div>
                    <div class="col-4 text-center">
                        <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/images/about2.svg')); ?>"
                            class="img-fluid" />
                        <p class="font-weight-semi-bold pt-3 font-14">Ask An <?php echo e(ucfirst($professionTitle)); ?> Via Multiple Ways</p>
                    </div>
                    <div class="col-4 text-center">
                        <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/images/about3.svg')); ?>"
                            class="img-fluid" />
                        <p class="font-weight-semi-bold pt-3 font-14">100% Privacy Guaranteed</p>
                    </div>
                </div>
            </div>
        </div>



<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

<style>
.marquee-wrapper {
    width: 100%;
    overflow: hidden;
}

.marquee {
    display: flex;
    animation: marquee 10s linear infinite;
}

.marquee a {
    flex-shrink: 0;
    text-decoration: none;
}

/* Pause marquee on hover */
.marquee a:hover,
.marquee:hover {
    animation-play-state: paused;
}

@keyframes marquee {
    0% { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}

.youtube-icon {
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 40px;
    height: 40px;
}
.video-card {
    position: relative;
}
</style>

<script>
$(document).ready(function() {
    // Open modal with selected video and description
    $('.video-link').on('click', function() {
        var videoUrl = $(this).data('video');
        var description = $(this).data('description');
        $('#videoIframe').attr('src', videoUrl + "?autoplay=1");
        $('#videoDescription').html(description);
    });

    // Stop video when modal is closed
    $('#videoModal').on('hidden.bs.modal', function () {
        $('#videoIframe').attr('src', '');
    });
});
</script>
<script>
    $(document).ready(function() {
        var owl = $('.astroway-astrologers .owl-carousel');
        owl.owlCarousel({
            loop: true,
            margin: 20,
            nav: true,
            dots: false,
            autoplay: true,
            autoplayTimeout: 4000,
            autoplayHoverPause: true,
            smartSpeed: 800,
            navText: ["<i class='fa fa-chevron-left d-none'></i>", "<i class='fa fa-chevron-right d-none'></i>"],
            responsive: {
                0: {
                    items: 1,
                    center: true,
                    margin: 10,
                    stagePadding: 30
                },
                576: {
                    items: 2,
                    margin: 15
                },
                768: {
                    items: 2,
                    margin: 20
                },
                992: {
                    items: 3,
                    margin: 25
                },
                1200: {
                    items: 4,
                    margin: 25
                }
            }
        });
        owl.removeClass('owl-blur');

        $('#main_nav').on('shown.bs.collapse', function() {
            $('#navbarDropdown').dropdown('toggle');
        });

        $(".news-sections, .ib-news-carousel").owlCarousel({
            loop: false,
            nav: true,
            dots: true,
            responsive: {
                0: { items: 1 },
                600: { items: 2 },
                1000: { items: 5 }
            }
        });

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

        $(".astroway-live-carousel").owlCarousel({
            margin: 25,
            nav: true,
            dots: false,
            responsive: {
                0: { items: 1 },
                576: { items: 1.5 },
                768: { items: 2 },
                992: { items: 2.5 },
                1200: { items: 4 }
            }
        });
    });

    $(document).ready(function() {
      $(".astrology-video-carousel").owlCarousel({
            loop: false,
            nav: true,
            dots: true,
            autoplay: true,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            margin: 15,
            responsive: {
                0: {
                    items: 1
                },
                600: {
                    items: 2
                },
                1000: {
                    items: 3
                }
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('.story').on('click', function() {
            var astrologerId = $(this).data('astrologer-id');
            var astrologerName = $(this).data('astrologer-name');
            var astrologerProfile = $(this).data('astrologer-profile');
            // console.log(astrologerProfile);

            if (!astrologerProfile) {
                astrologerProfile = 'public/frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png';
            }
            // Make an AJAX request to get the stories
            $.ajax({
                url: '/astrologer/' + astrologerId + '/stories',
                method: 'GET',
                success: function(response) {
                    openStoryModal(response, astrologerName,astrologerProfile);
                },
                error: function(error) {
                    console.error('Error fetching stories:', error);
                }
            });
        });
    });

    function openStoryModal(stories, name , profileImage) {
        var modal = $('#storyModal');
        var astrologerProfileImage = $('#astrologerProfileImage');
        var astrologerName = $('#astrologerName');
        var carouselIndicators = $('#carouselIndicators');
        var carouselInner = $('#carouselInner');
        var modalTitle=$('#astrologerName');

        // Clear existing slides and indicators
        carouselIndicators.empty();
        carouselInner.empty();

        // Add new slides and indicators
        stories.forEach((story, index) => {
            var indicator = $('<li>')
                .attr('data-target', '#carouselExampleIndicators')
                .attr('data-slide-to', index);
            if (index === 0) {
                indicator.addClass('active');
            }
            carouselIndicators.append(indicator);

            var carouselItem = $('<div>')
                .addClass('carousel-item');
            if (index === 0) {
                carouselItem.addClass('active');
            }

            if (story.mediaType === 'image') {
                var img = $('<img>')
                    .addClass('d-block w-100')
                    .attr('src', story.media);
                carouselItem.append(img);
            } else if (story.mediaType === 'video') {
                var video = $('<video>')
                    .addClass('d-block w-100')
                    .attr('controls', true);
                var source = $('<source>')
                    .attr('src', story.media)
                    .attr('type', 'video/mp4');
                video.append(source);
                carouselItem.append(video);
            } else if (story.mediaType === 'text') {
                var text = $('<div>')
                    .addClass('d-block w-100 text-center')
                    .css({
                        'padding': '20px',
                        'font-size': calculateFontSize(story.media)
                    })
                    .text(story.media);
                carouselItem.append(text);
            }
            <?php if(authcheck()): ?>
            trackStoryView(story.id);
            <?php endif; ?>
            carouselInner.append(carouselItem);
        });

        modalTitle.text(name);
        astrologerProfileImage.attr('src', profileImage);

        modal.modal('show');

        // Stop auto sliding
            $('.carousel').carousel('pause');


        function calculateFontSize(text) {
            var baseFontSize = 30;
            var maxLength = 200;
            var fontSize = baseFontSize;

            if (text.length > maxLength) {
                fontSize = baseFontSize - ((text.length - maxLength) / 10);
            }

            return fontSize + 'px';
        }


        function trackStoryView(storyId) {
            $.ajax({
                url: "<?php echo e(route('front.viewstory')); ?>",
                method: 'POST',
                data: {
                    storyId: storyId
                },
                success: function(response) {
                    console.log(response.message);
                },
                error: function(error) {
                    console.error('Error viewing story:', error);
                }
            });
     }
}


</script>
<script>
$(document).ready(function() {
    $('a[data-video]').click(function(e) {
        e.preventDefault();
        var videoUrl = $(this).data('video');
        var videoId = '';

        // Handle shorts
        if (videoUrl.includes('youtube.com/shorts/')) {
            videoId = videoUrl.split('/shorts/')[1];
            var qmark = videoId.indexOf('?');
            if (qmark !== -1) {
                videoId = videoId.substring(0, qmark);
            }
        }
        // Handle normal YouTube link
        else if (videoUrl.includes('youtube.com/watch')) {
            videoId = videoUrl.split('v=')[1];
            var ampersandPosition = videoId.indexOf('&');
            if (ampersandPosition !== -1) {
                videoId = videoId.substring(0, ampersandPosition);
            }
        }
        // Handle short youtu.be link
        else if (videoUrl.includes('youtu.be')) {
            videoId = videoUrl.split('/').pop();
        }
        else {
            videoId = videoUrl; // assume already video ID
        }

        var embedUrl = 'https://www.youtube.com/embed/' + videoId + '?autoplay=1';
        $('#videoIframe').attr('src', embedUrl);
        $('#videoModal').modal('show');
    });

    $('#videoModal').on('hidden.bs.modal', function() {
        $('#videoIframe').attr('src', '');
    });
});

</script>
 <?php if(request('error')): ?>
  <script>

            toastr.error("<?php echo e(request('error')); ?>");

        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.pathname);
        }
    </script>
     <?php endif; ?>

<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo e($apikey->value ?? ''); ?>&libraries=places"></script>
<script>
    $(document).ready(function() {
        initializeAutocomplete('boyaddress', 'boylatitude', 'boylongitude');
        initializeAutocomplete('girladdress', 'girllatitude', 'girllongitude');

        $('#showKundalimatchbtn').click(function(e) {
            e.preventDefault();
            var bTimeVal = $('#birthTimeBoy').val();
            var gTimeVal = $('#birthTimeGirl').val();
            var bTimeChecked = $('#dontKnowTimeBoy').is(':checked');
            var gTimeChecked = $('#dontKnowTimeGirl').is(':checked');

            if (!bTimeVal && !bTimeChecked) {
                $('#birthTimeErrorBoy').show();
                return;
            } else { $('#birthTimeErrorBoy').hide(); }

            if (!gTimeVal && !gTimeChecked) {
                $('#birthTimeErrorGirl').show();
                return;
            } else { $('#birthTimeErrorGirl').hide(); }

            var form = document.getElementById('kundalimatchForm');
            if (form.checkValidity() === false) {
                form.reportValidity();
                return;
            }

            $('#showKundalimatchbtn').hide();
            $('#kundalimatchloaderbtn').show();

            $.ajax({
                url: "<?php echo e(route('api.addKundali', ['token' => $token])); ?>",
                type: 'POST',
                data: $('#kundalimatchForm').serialize(),
                success: function(response) {
                    toastr.success('Form Submitted Successfully');
                    var mId = response.recordList[0].id;
                    var fId = response.recordList[1].id;
                    window.location.href = "<?php echo e(route('front.kundaliMatchReport')); ?>?male_kundli_id=" + mId + "&female_kundli_id=" + fId;
                },
                error: function(xhr) {
                    toastr.error("An error occurred. Please try again.");
                    $('#showKundalimatchbtn').show();
                    $('#kundalimatchloaderbtn').hide();
                }
            });
        });

        // Initialize Live Shows Carousel
        if ($('.astroway-live-carousel').length) {
            $('.astroway-live-carousel').owlCarousel({
                loop: false,
                margin: 20,
                nav: true,
                dots: false,
                navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>'],
                responsive: {
                    0: { items: 2, margin: 10 },
                    576: { items: 3, margin: 15 },
                    768: { items: 4 },
                    992: { items: 5 },
                    1200: { items: 6 }
                }
            });
        }

        // Initialize Home Slider
        if ($('.ib-main-slider').length) {
    $('.ib-main-slider').owlCarousel({
        loop: true,
        margin: 0,
        nav: false,
        dots: false,
        autoplay: true,
        autoplayTimeout: 5000,
        smartSpeed: 800,   // smooth sliding speed
        autoplayHoverPause: true,
        items: 1
    });
}

        // Initialize Testimonials Carousel
        if ($('.ib-testi-carousel').length) {
            $('.ib-testi-carousel').owlCarousel({
                loop: true,
                margin: 20,
                nav: false,
                dots: true,
                autoplay: true,
                autoplayTimeout: 6000,
                responsive: {
                    0: { items: 1 },
                    768: { items: 2 },
                    1200: { items: 3 }
                }
            });
        }
    });
</script>
<?php $__env->stopSection(); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <?php if(Auth::check()): ?>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      if (!localStorage.getItem("hidemyModal")) {
        var modalElement = document.getElementById('autoModal');
        if (modalElement) {
          var myModal = new bootstrap.Modal(modalElement);
          myModal.show();

          var closeModalBtn = document.getElementById('closeModalBtn');
          if (closeModalBtn) {
            closeModalBtn.addEventListener('click', function() {
              myModal.hide();
            });
          }
        }
      }
    });
  </script>
  <?php endif; ?>


</body>
</html>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Desktop\yuvaastro\resources\views/frontend/pages/index.blade.php ENDPATH**/ ?>