
<style>
    :root {
        --theme-purple: #6f42c1;
        --theme-purple-dark: #2a1c40;
        --theme-purple-light: #f3f0ff;
        --text-dark: #2c3e50;
        --text-muted: #6c757d;
        --border-color: #eaeaea;
        --purple-theme-dark: var(--theme-purple-dark);
        --request-surface: #fbfaff;
        --request-border: rgba(42, 28, 64, 0.12);
        --request-shadow: 0 18px 40px rgba(42, 28, 64, 0.10);
    }

    .astro-dashboard {
        padding: 18px 0 28px;
    }

    .astro-dashboard-intro {
        background: linear-gradient(135deg, var(--purple-theme-dark) 0%, #4a3270 100%);
        color: #fff;
        border-radius: 28px;
        padding: 28px 24px;
        box-shadow: var(--request-shadow);
    }

    .astro-dashboard-intro h2 {
        color: #fff !important;
        font-size: 30px;
        margin-bottom: 10px;
    }

    .astro-dashboard-intro p {
        color: rgba(255, 255, 255, 0.78) !important;
        margin-bottom: 0;
    }

    .request-panel {
        border: 1px solid var(--request-border) !important;
        border-radius: 24px !important;
        overflow: hidden;
        background: #fff;
        box-shadow: var(--request-shadow);
        height: 100%;
    }

    .request-panel .card-body {
        background: linear-gradient(135deg, var(--purple-theme-dark) 0%, #563986 100%);
        padding: 18px 20px !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .card-title {
        font-size: 22px;
        font-weight: 700;
        color: #fff;
        letter-spacing: 0.01em;
    }

    .request-panel .list-group-item {
        border: 0 !important;
        border-bottom: 1px solid rgba(42, 28, 64, 0.08) !important;
        padding: 18px 16px;
        background: #fff;
    }

    .request-panel .list-group-item:last-child {
        border-bottom: 0 !important;
    }

    .request-card-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        width: 100%;
    }

    .request-user-info {
        display: flex;
        flex-direction: column;
        flex: 1;
        gap: 6px;
        min-width: 0;
    }

    .request-user-name {
        font-size: 16px;
        font-weight: 700;
        color: var(--purple-theme-dark);
        word-break: break-word;
    }

    .request-meta {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #6d6881;
        font-size: 13px;
    }

    .request-avatar-wrap {
        width: 72px;
        min-width: 72px;
    }

    .request-avatar {
        width: 72px !important;
        height: 72px !important;
        border-radius: 18px !important;
        object-fit: cover;
        border: 2px solid rgba(42, 28, 64, 0.08);
    }

    .status {
        display: flex;
        flex-direction: column;
        justify-content: center;
        gap: 10px;
        min-width: 110px;
    }

    .status a {
        border-radius: 999px !important;
        font-weight: 600;
        text-align: center;
    }

    .nodata{
        color: rgba(42, 28, 64, 0.35);
        font-size: 28px;
        font-weight: 700;
    }
    .astrorequests{
        overflow-y: auto;
        max-height: 420px;
        min-height: 260px;
        height: 420px;
        background: var(--request-surface);
    }

    .report-type-label {
        display: inline-flex;
        align-items: center;
        margin: 14px 16px 0;
        padding: 6px 12px;
        border-radius: 999px;
        background: rgba(42, 28, 64, 0.08);
        color: var(--purple-theme-dark);
        font-size: 12px;
        font-weight: 700;
    }


/*New*/
.status-container {
    width: 220px;
    position: fixed;
    bottom: 12px;
    right: 12px;
    background-color: #fff;
    border: 1px solid rgba(42, 28, 64, 0.14);
    border-radius: 18px;
    padding: 14px;
    margin: 0;
    box-shadow: 0 16px 35px rgba(42, 28, 64, 0.18);
    z-index: 1000;
}
/* Mobile view adjustments */
@media screen and (max-width: 768px) {
    .status-container {
        position: static;
        width: 100%;
        margin: 0 0 18px;
    }
}

.status-section {
    margin-bottom: 10px;
}

.status-section label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

select {
    width: 100%;
    padding: 5px;
    border-radius: 4px;
    border: 1px solid #ccc;
    background-color: #f8f8f8;
    color: #333;
    font-size: 14px;
}

select option {
    padding: 5px;
}


.status-dropdown select {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
    background-color: #fff; /* Default background color */
    color: #000; /* Default text color */
}

/* Optional: Styling for dropdown container */
.status-dropdown {
    position: relative;
}

.status-dropdown::after {
    content: ' ';
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    border-width: 0 5px 5px 5px;
    border-style: solid;
    border-color: #000 transparent transparent transparent;
}

.test-sound-btn {
    font-size: 14px;
    width:100%;
    background-color: var(--purple-theme-dark);
    color: #fff;
    border: none;
    padding: 10px 12px;
    border-radius: 12px;
    cursor: pointer;
}
    .test-sound-btn:hover {
        background-color: #3a2758;
    }

    @media (max-width: 991.98px) {
        .astrorequests {
            height: auto;
            max-height: none;
            min-height: 220px;
        }
    }

    @media (max-width: 767.98px) {
        .astro-dashboard {
            padding: 10px 0 24px;
        }

        .astro-dashboard .container,
        .astro-dashboard .row {
            margin-left: 0;
            margin-right: 0;
        }

        .astro-dashboard .row.p-3 {
            padding: 0 !important;
        }

        .astro-dashboard .col-12,
        .astro-dashboard [class*="col-sm-"],
        .astro-dashboard [class*="col-md-"],
        .astro-dashboard [class*="col-xl-"] {
            padding-left: 0;
            padding-right: 0;
        }

        .astro-dashboard-intro {
            border-radius: 20px;
            padding: 22px 18px;
        }

        .astro-dashboard-intro h2 {
            font-size: 24px;
        }

        .request-panel {
            border-radius: 20px !important;
            margin-bottom: 16px;
        }

        .request-card-row {
            flex-direction: column;
            align-items: flex-start;
        }

        .request-user-info,
        .status,
        .request-avatar-wrap {
            width: 100%;
        }

        .request-avatar-wrap {
            min-width: 0;
        }

        .request-avatar {
            width: 64px !important;
            height: 64px !important;
        }

        .status {
            min-width: 0;
        }

        .status a {
            width: 100%;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }

        .nodata {
            font-size: 22px;
        }
    }
</style>
<?php $__env->startSection('content'); ?>
<?php
     use Symfony\Component\HttpFoundation\Session\Session;
     use Illuminate\Support\Facades\DB;
     $getAstrologer = DB::table('astrologers')->where('id', astroauthcheck()['astrologerId'])->first();
?>

<?php if($getAstrologer): ?>


<div class="status-container">
       <div class="status-section">
        <span class="status-label">Chat Status:</span>
        <div class="status-dropdown">
            <select id="chat-status" class="status-select">
                <option value="Online" <?php echo e($getAstrologer->chatStatus == 'Online' ? 'selected' : ''); ?>>Online</option>
                <option value="Offline" <?php echo e($getAstrologer->chatStatus == 'Offline' || empty($getAstrologer->chatStatus) ? 'selected' : ''); ?>>Offline</option>
            </select>
        </div>
    </div>
    <div class="status-section">
        <span class="status-label">Call Status:</span>
        <div class="status-dropdown">
            <select id="call-status" class="status-select">
                <option value="Online" <?php echo e($getAstrologer->callStatus == 'Online' ? 'selected' : ''); ?>>Online</option>
                <option value="Offline" <?php echo e($getAstrologer->callStatus == 'Offline' || empty($getAstrologer->callStatus) ? 'selected' : ''); ?>>Offline</option>
            </select>
        </div>
    </div>

    <!-- Add the Test Sounds button here -->
    <div class="status-section">
        <button id="test-sound-btn" class="test-sound-btn"><i class="fa-solid fa-play"></i> Test Sounds</button>
        <audio id="sound-player" src="<?php echo e(asset('sound/ringtone-126505.mp3')); ?>"></audio>
    </div>
</div>
<?php else: ?>
<div class="status-container" style="background: #fff5f5; border-color: #feb2b2; text-align: center; color: #c53030; position: static; width: 100%; margin-bottom: 20px;">
    <strong>Profile Warning:</strong> Your account is not properly linked to an astrologer record. please contact the administrator.
</div>
<?php endif; ?>

<div class="container mt-2 astro-dashboard">
    <div class="row p-3">
        <div class="col-12 mb-4">
            <div class="astro-dashboard-intro text-center">
                <h2 class="font-weight-bold">Explore Your Path with Astrology</h2>
                <?php if($getAstrologer->coupon_code): ?>
                <div class="coupon-box mt-3 mb-2" style="background: rgba(255,255,255,0.12); border: 1px dashed rgba(255,255,255,0.4); border-radius: 14px; padding: 12px 24px; display: inline-block;">
                    <span style="font-size: 14px; color: rgba(255,255,255,0.9); font-weight: 500;">Your Coupon:</span>
                    <strong style="font-size: 20px; margin-left: 12px; color: #fff; letter-spacing: 1px;"><?php echo e($getAstrologer->coupon_code); ?></strong>
                    <span class="ml-2 py-1 px-2 border border-white-50 text-white" style="font-size: 11px; border-radius: 6px; background: rgba(0,0,0,0.1);">10% DISCOUNT</span>
                </div>
                <?php endif; ?>
                <div>
                    <p class="pt-2">Explore the mysteries of the zodiac, uncover your birth chart's secrets, and navigate planetary alignments.</p>
                    <p class="mt-2 text-white-50">Delve into the intricate tapestry of astrology with personalized horoscopes, insightful birth charts, and transformative guidance.</p>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4 mb-3">
            <div class="card request-panel m-0 px-0">
                <div class="card-body text-center py-3">
                    <span class="card-title">Chat Request</span>
                </div>
                <ul class="list-group list-group-flush astrorequests"  id="chatRequests">

                    <?php if(isset($getChatRequest['recordList']['chatRequest']) && count($getChatRequest['recordList']['chatRequest']) > 0): ?>
                    <?php $__currentLoopData = $getChatRequest['recordList']['chatRequest']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

                    <form action="" id="chatForm">
                        <li class="list-group-item d-flex justify-content-center align-items-center">
                            <input type="hidden" name="chatId" id="chatId" value="<?php echo e($request['chatId']); ?>">
                            <input type="hidden" name="partnerId" id="partnerId" value="<?php echo e($request['userId']); ?>">
                            <input type="hidden" name="userId" id="userId" value="<?php echo e($request['astrologerId']); ?>">
                            <div class="request-card-row">
                                <div class="request-avatar-wrap">
                                    <?php if($request['profile']): ?>
                                    <img src="<?php echo e(full_asset_path($request['profile'])); ?>" class="img-fluid request-avatar" alt="Avatar">
                                    <?php else: ?>
                                    <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/blank-profile.png')); ?>" class="img-fluid request-avatar" alt="Avatar">
                                    <?php endif; ?>
                                </div>
                                <div class="request-user-info">
                                    <span class="request-user-name"><?php echo e($request['name'] ?:'User'); ?></span>
                                    <div class="request-meta">
                                        <i class="fa fa-calendar mt-1" aria-hidden="true"></i>&nbsp;<span><?php echo e(date('d-m-Y', strtotime($request['chatcreatedat']))); ?></span>
                                    </div>
                                </div>
                                <div class="status">
                                    <a class="bg-light-success text-dark border border-success px-3 py-2 acceptchat">Accept</a>
                                    <a class="badge bg-light-danger text-dark border border-danger px-3 py-2 rejectchat">Reject</a>
                                </div>
                            </div>
                        </li>
                    </form>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <li class="list-group-item d-flex justify-content-center align-items-center h-100">
                        <div class="d-flex justify-content-between">
                        <p class="text-center card-title nodata">No Record Found !</p>
                        </div>
                    </li>
                <?php endif; ?>

                </ul>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4 mb-3">
            <div class="card request-panel m-0 px-0">
                <div class="card-body text-center py-3">
                    <span class="card-title">Call Request</span>
                </div>
                <ul class="list-group list-group-flush astrorequests"  id="callRequests">
                    <?php if(isset($getCallRequest['recordList']) && count($getCallRequest['recordList']) > 0): ?>
                    <?php $__currentLoopData = $getCallRequest['recordList']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <form  id="callForm">
                        <li class="list-group-item d-flex justify-content-center align-items-center">
                            <input type="hidden" name="callId" id="callId" value="<?php echo e($request['callId']); ?>">
                            <input type="hidden" name="partnerId" id="partnerId" value="<?php echo e($request['userId']); ?>">
                            <input type="hidden" name="userId" id="userId" value="<?php echo e($request['astrologerId']); ?>">
                            <input type="hidden" id="call_type" name="call_type" value="<?php echo e($request['call_type']); ?>">
                            <input type="hidden" id="call_method" name="call_method" value="<?php echo e(@$request['call_method']); ?>">
                            <div class="request-card-row">
                                <div class="request-avatar-wrap">
                                    <?php if($request['profile']): ?>
                                    <img src="<?php echo e(full_asset_path($request['profile'])); ?>" class="img-fluid request-avatar" alt="Avatar">
                                    <?php else: ?>
                                    <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/blank-profile.png')); ?>" class="img-fluid request-avatar" alt="Avatar">
                                    <?php endif; ?>
                                </div>
                                <div class="request-user-info">
                                    <span class="request-user-name"><?php echo e($request['name']?:'User'); ?></span>
                                    <div class="request-meta">
                                        <i class="fa fa-calendar mt-1" aria-hidden="true"></i>&nbsp;<span><?php echo e(date('d-m-Y', strtotime($request['callcreatedat']))); ?></span>
                                    </div>
                                    <?php if($request['call_type']==10): ?>
                                    <div class="request-meta">
                                        <i class="fa-solid fa-phone mt-1"></i>&nbsp;<span>Audio Call</span>
                                    </div>
                                    <?php else: ?>
                                    <div class="request-meta">
                                        <i class="fas fa-video mt-1"></i>&nbsp;<span>Video Call</span>
                                    </div>
                                    <?php endif; ?>

                                </div>
                                <div class="status">
                                    <a class="badge bg-light-success text-dark border border-success px-3 py-2 acceptcall">Accept</a>
                                    <a class="badge bg-light-danger text-dark border border-danger px-3 py-2 rejectcall" >Reject</a>
                                </div>
                            </div>
                        </li>
                    </form>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <li class="list-group-item d-flex justify-content-center align-items-center h-100">
                        <div class="d-flex justify-content-between">
                        <p class="text-center card-title nodata">No Record Found !</p>
                        </div>
                    </li>
                <?php endif; ?>


                </ul>
            </div>
        </div>
        <div class="col-12 col-md-6 col-xl-4 mb-3">
            <div class="card request-panel m-0 px-0">
                <div class="card-body text-center py-3">
                    <span class="card-title">Report Request</span>
                </div>
                <ul class="list-group list-group-flush astrorequests" id="reportRequests">
                    <?php if(isset($getUserReport['recordList']) && count($getUserReport['recordList']) > 0): ?>
                    <?php $__currentLoopData = $getUserReport['recordList']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $getUserReport): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>
                    <span class="report-type-label"><?php echo e($getUserReport['reportType']); ?></span>
                    </div>
                    <li class="list-group-item d-flex justify-content-center align-items-center reportList"
                    data-toggle="modal" data-target="#reportModal" data-id="<?php echo e($getUserReport['id']); ?>" style="cursor: pointer;">
                        <div class="request-card-row">
                            <div class="request-avatar-wrap">
                                <img src="<?php echo e(full_asset_path($getUserReport['profile'])); ?>" class="img-fluid request-avatar" alt="Avatar">
                            </div>
                            <div class="request-user-info">
                                <span class="request-user-name"><?php echo e($getUserReport['firstName']); ?> <?php echo e($getUserReport['lastName']); ?></span>
                                <div class="request-meta">
                                    <i class="fa fa-calendar mt-1 " aria-hidden="true"></i>&nbsp;<span><?php echo e(date('d-m-Y', strtotime($getUserReport['birthDate']))); ?></span>
                                </div>
                                <div class="request-meta">
                                <i class="fa fa-clock mt-1"></i>&nbsp;<span><?php echo e($getUserReport['birthTime']); ?></span>
                                </div>
                            </div>
                        </div>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                    <li class="list-group-item d-flex justify-content-center align-items-center h-100">
                        <div class="d-flex justify-content-between">
                        <p class="text-center card-title nodata">No Record Found !</p>
                        </div>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="reportModal" tabindex="-1" role="dialog" aria-labelledby="reportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xs" role="document">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 0px;">
                <h3 class="modal-title" id="reportModalLabel">Report Details</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="reportForm" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <!-- User details and file upload form elements will be populated here -->
                </div>
                <div class="modal-footer "style="border-top : 0px;">
                    <button type="submit" style="font-weight: 600;" class="btn btn-warning">Upload</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>

<script>
    var isPlaying = false; // Track if the sound is playing
    var sound = document.getElementById('sound-player');
    var button = document.getElementById('test-sound-btn');

       button.addEventListener('click', function() {
        if (!isPlaying) {
            sound.play();
            button.innerHTML = '<i class="fa-solid fa-stop"></i> Stop Sounds'; // Change button text with icon
        } else {
            sound.pause();
            sound.currentTime = 0; // Reset the sound
            button.innerHTML = '<i class="fa-solid fa-play"></i> Test Sounds'; // Change button text back to "Test"
        }
        isPlaying = !isPlaying; // Toggle play status
    });


    // Stop the sound automatically when it ends
    sound.addEventListener('ended', function() {
        button.textContent = 'Test Sounds'; // Reset button text
        isPlaying = false; // Reset play status
    });
</script>

<script>

    // ------------------------------------Chat Section----------------------------------------------------------------------
    $(document).on('click','.acceptchat',function(e) {
            e.preventDefault();

            <?php
                $session = new Session();
                $token = $session->get('astrotoken');
                $astrologerId=astroauthcheck()['astrologerId'];
            ?>

            var form = $(this).closest('form');
            var formData = form.serialize();

            var astrologerId="<?php echo e(astroauthcheck()['astrologerId']); ?>";


            var chatId = formData.split("chatId=")[1];
            chatId = parseInt(chatId, 10);

            var partnerId = formData.split("partnerId=")[1];
            partnerId = parseInt(partnerId, 10);

            $.ajax({
                url: "<?php echo e(route('api.insertChatRequest', ['token' => $token,'astrologerId' =>$astrologerId])); ?>",
                type: 'POST',
                data: formData,
                success: function(response) {
                      $.ajax({
                            url: "<?php echo e(route('api.acceptChatRequest', ['token' => $token])); ?>",
                            type: 'POST',
                            data: formData,
                            success: function(response) {
                                 console.log(response);
                                toastr.success('Chat Started Successfully..Wait');
                                window.location.href = "<?php echo e(route('front.astrologerchat')); ?>" + "?partnerId=" +
                                partnerId + "&chatId=" + chatId;
                            },
                            error: function(xhr, status, error) {
                                toastr.error(xhr.responseText);
                            }
                        });
                },
                error: function(xhr, status, error) {
                    toastr.error(xhr.responseText);
                }
            });
        });

        // Reject Chat

        $(document).on('click','.rejectchat',function(e) {
            e.preventDefault();

            <?php
                $token = $session->get('astrotoken');
            ?>

            var form = $(this).closest('form');
            var formData = form.serialize();

            $.ajax({
                url: "<?php echo e(route('api.rejectChatRequest', ['token' => $token])); ?>",
                type: 'POST',
                data: formData,
                success: function(response) {
                    toastr.success('Chat Rejected Successfully.');
                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);
                },
                error: function(xhr, status, error) {
                    toastr.error(xhr.responseText);
                }
            });
        });

</script>



<script>

        $(document).on('click','.acceptcall',function(e) {
            e.preventDefault();

            <?php
                $session = new Session();
                $token = $session->get('astrotoken');
                $astrologerId=astroauthcheck()['astrologerId'];
            ?>

            var form = $(this).closest('form');
            var formData = form.serialize();

            var astrologerId="<?php echo e(astroauthcheck()['astrologerId']); ?>";


            var callId = formData.split("callId=")[1];
            callId = parseInt(callId, 10);

            var partnerId = formData.split("partnerId=")[1];
            partnerId = parseInt(partnerId, 10);
            var call_type = formData.split("call_type=")[1];
            partnerId = parseInt(call_type, 10);
            var call_method = formData.split("call_method=")[1];


            function handleCallAcceptance(callId, formData, token, channelName, call_method,callType, agoraAppIdValue = null, agorCertificateValue = null) {
                $.ajax({
                    url: "<?php echo e(route('api.acceptCallRequest', ['token' => $token])); ?>",
                    type: 'POST',
                    headers: {
                        Authorization: 'Bearer ' + token
                    },
                    data: formData,
                    success: function(response) {
                        toastr.success('Please wait...');

                        // Check if the call method is 'exotel'
                        if (call_method === 'exotel' || call_method === 'hms' || call_method === 'zegocloud') {
                            storeCallToken(callId,call_method,callType);
                        } else {
                            generateRtcToken(channelName, agoraAppIdValue, agorCertificateValue, callId, callType);
                        }
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseText);
                    }
                });
            }

    // Store token for 'exotel' calls
            function storeCallToken(callId,call_method,callType) {
                $.ajax({
                    url: "<?php echo e(route('api.storeToken')); ?>",
                    type: 'POST',
                    data: {
                        callId: callId,
                        fromWeb:1
                    },
                    success: function(response_call) {
                       // Remove this if not needed
                       if(call_method == 'hms' || call_method == 'zegocloud'){
                          toastr.success('Call accepted successfully');
                          window.location.href = "<?php echo e(route('front.astrologercall')); ?>" + "?callId=" + callId + "&call_type=" + callType+ "&call_method=" + call_method;
                       }else{
                           toastr.success('Call accepted successfully..You will get Phone Call Soon');
                       }
                    },
                    error: function(xhr) {
                        let msg = 'An error occurred';
                        try {
                            const response = JSON.parse(xhr.responseText);
                            msg = response.message || response.error || msg;
                        } catch (e) {
                            msg = xhr.statusText || msg;
                        }
                        toastr.error(msg);
                    }
                });
            }

    // Generate RTC token and store for non-'exotel' calls
    function generateRtcToken(channelName, agoraAppIdValue, agorCertificateValue, callId, callType) {
        $.ajax({
            url: "<?php echo e(route('api.generateRtcToken')); ?>",
            type: 'POST',
            data: {
                appID: agoraAppIdValue,
                appCertificate: agorCertificateValue,
                channelName: channelName
            },
            success: function(response) {
                var RtcToken = response.rtcToken;

                // Store RTC token
                $.ajax({
                    url: "<?php echo e(route('api.storeToken')); ?>",
                    type: 'POST',
                    data: {
                        channelName: channelName,
                        token: RtcToken,
                        callId: callId
                    },
                    success: function(response_call) {
                        toastr.success('Call accepted successfully');
                        window.location.href = "<?php echo e(route('front.astrologercall')); ?>" + "?callId=" + callId + "&call_type=" + callType;
                    },
                    error: function(xhr) {
                        let msg = 'An error occurred';
                        try {
                            const response = JSON.parse(xhr.responseText);
                            msg = response.message || response.error || msg;
                        } catch (e) {
                            msg = xhr.statusText || msg;
                        }
                        toastr.error(msg);
                    }
                });
            },
            error: function(xhr) {
                toastr.error(xhr.responseText);
            }
        });
    }

    // Example usage
    handleCallAcceptance(callId, formData, '<?php echo e($token); ?>', '<?php echo e($channel_name); ?>', call_method,call_type, '<?php echo e($agoraAppIdValue->value ?? ''); ?>', '<?php echo e($agorcertificateValue->value ?? ''); ?>');


        });

        // Reject Chat

        $(document).on('click','.rejectcall',function(e) {

            // e.preventDefault();

            <?php
                $token = $session->get('astrotoken');
            ?>

            var form = $(this).closest('form');
            var formData = form.serialize();

            $.ajax({
                url: "<?php echo e(route('api.rejectCallRequest', ['token' => $token])); ?>",
                type: 'POST',
                data: formData,
                success: function(response) {
                    toastr.success('Call Rejected Successfully.');
                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);
                },
                error: function(xhr, status, error) {
                    toastr.error(xhr.responseText);
                }
            });
        });
</script>

<script>

    $(document).ready(function() {
            function fetchChatRequests() {
                $.ajax({
                    url: '<?php echo e(route('astrologer.chat.requests')); ?>',
                    method: 'POST',
                    data: { astrologerId: '<?php echo e(astroauthcheck()['astrologerId']); ?>' },
                    success: function(data) {
                        updateChatRequests(data.recordList.chatRequest);
                    }
                });
            }

            function fetchCallRequests() {
                $.ajax({
                    url: '<?php echo e(route('astrologer.call.requests')); ?>',
                    method: 'POST',
                    data: { astrologerId: '<?php echo e(astroauthcheck()['astrologerId']); ?>' },
                    success: function(data) {
                        updateCallRequests(data.recordList);
                    }
                });
            }

            function fetchReportRequests() {
                $.ajax({
                    url: '<?php echo e(route('astrologer.report.requests')); ?>',
                    method: 'POST',
                    data: { astrologerId: '<?php echo e(astroauthcheck()['astrologerId']); ?>' },
                    success: function(data) {

                        updateReportRequests(data.recordList);
                    }
                });
            }

            function updateChatRequests(requests) {
                const chatRequests = $('#chatRequests');
                chatRequests.empty();
                if (requests && requests.length > 0) {
                    requests.forEach(request => {
                        const profileImg = request.profile ? `/${request.profile}` : '<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/blank-profile.png')); ?>';
                        const name=request.name ? `${request.name}` : 'User';
                        chatRequests.append(`
                            <form id="chatForm">
                                <li class="list-group-item d-flex justify-content-center align-items-center">
                                    <input type="hidden" name="chatId" id="chatId" value="${request.chatId}">
                                    <input type="hidden" name="partnerId" id="partnerId" value="${request.userId}">
                                    <input type="hidden" name="userId" id="userId" value="${request.astrologerId}">
                                    <div class="request-card-row">
                                        <div class="request-avatar-wrap">
                                            <img src="${profileImg}" class="img-fluid request-avatar" alt="Avatar">
                                        </div>
                                        <div class="request-user-info">
                                            <span class="request-user-name">${name}</span>
                                            <div class="request-meta">
                                                <i class="fa fa-calendar mt-1" aria-hidden="true"></i>&nbsp;<span>${new Date(request.chatcreatedat).toLocaleDateString()}</span>
                                            </div>
                                        </div>
                                        <div class="status">
                                            <a class="badge bg-light-success text-dark border border-success  px-3 py-2 acceptchat">Accept</a>
                                            <a class="badge bg-light-danger text-dark border border-danger  px-3 py-2 rejectchat">Reject</a>
                                        </div>
                                    </div>
                                </li>
                            </form>
                        `);
                    });
                } else {
                    chatRequests.append('<li class="list-group-item d-flex justify-content-center align-items-center h-100"><p class="text-center card-title nodata">No Record Found !</p></li>');
                }
            }

            function updateCallRequests(requests) {
                const callRequests = $('#callRequests');
                callRequests.empty();
                if (requests && requests.length > 0) {
                    requests.forEach(request => {
                        const profileImg = request.profile ? `/${request.profile}` : '<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/blank-profile.png')); ?>';
                        const name=request.name ? `${request.name}` : 'User';
                        callRequests.append(`
                            <form id="callForm">
                                <li class="list-group-item d-flex justify-content-center align-items-center">
                                    <input type="hidden" name="callId" id="callId" value="${request.callId}">
                                    <input type="hidden" name="partnerId" id="partnerId" value="${request.userId}">
                                    <input type="hidden" name="userId" id="userId" value="${request.astrologerId}">
                                    <input type="hidden" id="call_type" name="call_type" value="${request.call_type}">
                                    <input type="hidden" id="call_method" name="call_method" value="${request.call_method}">
                                    <div class="request-card-row">
                                        <div class="request-avatar-wrap">
                                            <img src="${profileImg}" class="img-fluid request-avatar" alt="Avatar">
                                        </div>
                                        <div class="request-user-info">
                                             <span class="request-user-name">${name}</span>
                                            <div class="request-meta">
                                                <i class="fa fa-calendar mt-1" aria-hidden="true"></i>&nbsp;<span>${new Date(request.callcreatedat).toLocaleDateString()}</span>
                                            </div>
                                            ${request.call_type == 10 ?
                                            '<div class="request-meta"><i class="fa-solid fa-phone mt-1"></i>&nbsp;<span>Audio Call</span></div>' :
                                            '<div class="request-meta"><i class="fas fa-video mt-1"></i>&nbsp;<span>Video Call</span></div>'}
                                        </div>
                                        <div class="status">
                                            <a class="badge bg-light-success text-dark border border-success  px-3 py-2 acceptcall">Accept</a>
                                            <a class="badge bg-light-danger text-dark border border-danger  px-3 py-2 rejectcall">Reject</a>
                                        </div>
                                    </div>
                                </li>
                            </form>
                        `);
                    });
                } else {
                    callRequests.append('<li class="list-group-item d-flex justify-content-center align-items-center h-100"><p class="text-center card-title nodata">No Record Found !</p></li>');
                }
            }

            function updateReportRequests(requests) {
                const reportRequests = $('#reportRequests');
                reportRequests.empty();
                if (requests && requests.length > 0) {
                    requests.forEach(request => {
                        const profileImg = request.profile ? `/${request.profile}` : '<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/blank-profile.png')); ?>';
                        const lastName = request.lastName ? request.lastName : '';
                        reportRequests.append(`
                            <div><span class="report-type-label">${request.reportType}</span></div>
                            <li class="list-group-item d-flex justify-content-center align-items-center reportList"  data-toggle="modal" data-target="#reportModal" data-id="${request.id}" style="cursor: pointer;">
                                <div class="request-card-row">
                                    <div class="request-avatar-wrap">
                                        <img src="${profileImg}" class="img-fluid request-avatar" alt="Avatar">
                                    </div>
                                    <div class="request-user-info">
                                        <span class="request-user-name">${request.firstName} ${lastName}</span>
                                        <div class="request-meta">
                                            <i class="fa fa-calendar mt-1 " aria-hidden="true"></i>&nbsp;<span>${new Date(request.birthDate).toLocaleDateString()}</span>
                                        </div>
                                        <div class="request-meta">
                                            <i class="fa fa-clock mt-1"></i>&nbsp;<span>${request.birthTime}</span>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        `);
                    });
                } else {
                    reportRequests.append('<li class="list-group-item d-flex justify-content-center align-items-center h-100"><p class="text-center card-title nodata">No Record Found !</p></li>');
                }
            }

            // Call the fetch functions to load data initially
            fetchChatRequests();
            fetchCallRequests();
            fetchReportRequests();


            setInterval(fetchChatRequests, 6000);
            setInterval(fetchCallRequests, 6000);
            setInterval(fetchReportRequests, 6000);
        });
    </script>
<script>
    $(document).ready(function() {
        // Click event handler for list items (assuming .list-group-item is the class of your list items)
            $(document).on('click','.reportList',function(e) {
                e.preventDefault();
            var reportId = $(this).data('id');

            $.ajax({
                url: '/api/getUserReportRequestById',
                method: 'POST',
                data: {
                    id: reportId
                },
                success: function(response) {
                    if (response.status === 200 && response.recordList.length > 0) {
                        var record = response.recordList[0];

                        var profileImage = record.profile ? '/' + record.profile : '<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/blank-profile.png')); ?>';

                        var html = `
                            <div>
                                <div class="user-card">
                                    <input type="hidden" id="id" name="id" value="${record.id}">
                                    <div class="user-card-img">
                                        <img src="${profileImage}" alt="Report Image" class="img-fluid style="height: 100% !important;" rounded-circle">
                                    </div>
                                    <div class="user-card-info">
                                        <h2>${record.firstName} ${record.lastName}</h2>
                                        <p><span>Gender:</span> ${record.gender}</p>
                                        <p><span>Birth Date:</span> ${record.birthDate}</p>
                                        <p><span>Birth Time:</span> ${record.birthTime}</p>
                                        <p><span>Birth Place:</span> ${record.birthPlace}</p>
                                        <p><span>Occupation:</span> ${record.occupation}</p>
                                        <p><span>Marital Status:</span> ${record.maritalStatus}</p>
                                        <p><span>Report Type:</span> ${record.reportType}</p>
                                        <p><span>Comments:</span> ${record.comments}</p>
                                        <!-- Add any additional details here -->
                                    </div>
                                </div>
                                <div class="mt-3 mb-3 container">
                                    <label for="reportFile" class="form-label">Upload PDF</label>
                                    <input type="file" accept=".pdf" class="form-control" id="reportFile"  style="height: 44px">
                                    <input type="hidden" class="form-control" id="Base64reportFile" name="reportFile">
                                </div>
                            </div>`;
                        $('.modal-body').html(html);
                        $('#reportModal').modal('show');
                    } else {
                        console.log('Error: No record found or unexpected status ' + response.status);
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        });
        $(document).on('change','#reportFile', function(event) {
            var file = event.target.files[0];
            if (file) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var binaryString = e.target.result;
                    var base64String = btoa(binaryString);
                    $('#Base64reportFile').val(base64String);
                };
                reader.readAsBinaryString(file);
            }
        });
        // Form submission handler
        $('#reportForm').submit(function(event) {
            event.preventDefault();
            const reportId = $('#id').val();
            const reportFileBase64 = $('#Base64reportFile').val();

            if (!reportId || !reportFileBase64) {
                toastr.error('Please select a PDF before uploading');
                return;
            }

            $.ajax({
                url: '<?php echo e(route("api.addUserReportFile")); ?>',
                method: 'POST',
                data: {
                    id: reportId,
                    reportFile: reportFileBase64
                },
                success: function(response) {
                    console.log(response);
                    if (response.status === 200) {
                        toastr.success('Pdf Uploded Successfully');
                        window.location.href="<?php echo e(route('front.astrologerindex')); ?>";
                    } else {
                        toastr.error(response.message || 'Unable to upload PDF');
                    }
                },
                error: function(xhr) {
                    toastr.error(xhr?.responseJSON?.message || 'PDF upload failed');
                    console.log(xhr.responseText);
                }
            });
        });
    });
    </script>
     <script>
        $(document).ready(function() {

            <?php
                $session = new Session();
                $token = $session->get('astrotoken');
                $astrologerId=astroauthcheck()['astrologerId'];
            ?>

        $('#chat-status').on('change', function() {
            let chatStatus = $(this).val();
            $.ajax({
                url: "<?php echo e(route('api.addChatStatus')); ?>",
                type: 'POST',
                data: {
                    status: chatStatus,
                    token:"<?php echo e($token); ?>",
                    astrologerId:"<?php echo e($astrologerId); ?>"
                },
                success: function(response) {
                    toastr.success('Chat status updated');
                },
                error: function(xhr, status, error) {
                    console.error('Error updating chat status:', error);
                }
            });
        });

    $('#call-status').on('change', function() {
        let callStatus = $(this).val();
        $.ajax({
            url: "<?php echo e(route('api.addCallStatus')); ?>",
            type: 'POST',
            data: {
                status: callStatus,
                token:"<?php echo e($token); ?>",
                astrologerId:"<?php echo e($astrologerId); ?>"
            },
            success: function(response) {

                 toastr.success('Call status updated');
            },
            error: function(xhr, status, error) {
                console.error('Error updating call status:', error);
            }
        });
    });


});

    </script>


<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.astrologers.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/astrologers/pages/index.blade.php ENDPATH**/ ?>