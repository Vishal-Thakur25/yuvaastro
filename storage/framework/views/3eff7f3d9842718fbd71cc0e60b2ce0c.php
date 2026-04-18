<?php
use Symfony\Component\HttpFoundation\Session\Session;
$session = new Session();
$token = $session->get('token');
?>
<?php
    $call_method = $callrequest->call_method ?? 'agora';
?>
<!-- <link rel="stylesheet" href="<?php echo e(asset('frontend/agora/index.css')); ?>"> -->
<style>
    @media only screen and (max-width: 767px) {

        #local-player div:first-child,
        #remote-playerlist div:first-child {
            min-height: 0px !important;
            position: unset !important;
        }
    }

    .dIzgYQV4CBbzZxzJbwbS {
        display: none !important;
    }
    .eLS4omBUBKIdRuH3vIbv{
        display: none!important;
    }
    .QeMJj1LEulq1ApqLHxuM{
        display: none!important;
    }

    .video-call-wrapper {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        height: 500px;
        background: #000;
        border-radius: 10px;
        overflow: hidden;
    }

    .video-participant {
        position: relative;
        background: #2a2a2a;
        border-radius: 8px;
        overflow: hidden;
    }

    .player,
    video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .name-tag {
        position: absolute;
        bottom: 10px;
        left: 10px;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        z-index: 10;
    }

    .video-action-button {
        margin: 5px;
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        background: #007bff;
        color: white;
        cursor: pointer;
    }

    .video-action-button.muted,
    .video-action-button.off {
        background-color: #f44336 !important;
    }

    .video-action-button.endcall {
        background: #dc3545;
    }

    .navigation {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 20px 0;
    }

    #remainingTime {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 20px;
        color: #dc3545;
    }

    /* Provider containers */
    .agora-container,
    .hms-container,
    .zegocloud-container {
        display: none;
    }

    /* Zegocloud UIKit Container */
    #zegocloudUIKitContainer {
        width: 100%;
        height: 500px;
        border-radius: 10px;
        overflow: hidden;
    }

    /* Loading states */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.8);
        display: none; /* Changed from flex */
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: white;
        z-index: 1040; /* Lowered from 9999 to be behind modals (1050) but on top of page content */
    }

    .spinner {
        border: 4px solid #f3f3f3;
        border-top: 4px solid #3498db;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 1s linear infinite;
        margin-bottom: 20px;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    .avatar-fallback {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(45deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        font-weight: bold;
    }

    #wait-overlay {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        z-index: 100000 !important;
        display: flex; /* Removed !important */
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        color: white !important;
        background: rgba(0, 0, 0, 0.92) !important;
        text-align: center !important;
    }

    #auto-cancel-timer {
        font-size: 3rem;
        font-weight: 800;
        color: #ffba00;
        margin-top: 15px;
        text-shadow: 0 0 15px rgba(255, 186, 0, 0.4);
    }

    .modal-content {
        border-radius: 15px;
        overflow: hidden;
    }

    .btn-chat {
        background: #ffba00;
        color: white;
        font-weight: 600;
    }

    .chat-waiting-astro-image-wrapper {
        position: relative;
        width: 160px;
        height: 160px;
        margin: 0 auto 24px;
    }

    .chat-waiting-spinner-wrap {
        position: absolute;
        inset: -10px;
        z-index: 1;
    }

    .chat-waiting-spinner-wrap .spinner-border {
        width: 180px;
        height: 180px;
        border-width: 4px;
        color: #ffba00;
        border-top-color: transparent;
    }

</style>

<?php $__env->startSection('content'); ?>
<?php if(authcheck()): ?>
<?php
$userId = authcheck()['id'];
$astrologerId = request()->query('astrologerId');
$callId = request()->query('callId');
$call_type = request()->query('call_type');
?>
<?php endif; ?>

<?php if($isWaitingForAcceptance): ?>
    <div id="wait-overlay">
        <?php
            $astroData = (isset($getAstrologer['recordList']) && count($getAstrologer['recordList']) > 0) ? $getAstrologer['recordList'][0] : null;
            $astroName = $astroData['name'] ?? 'Astrologer';
            $rawAstroImage = $astroData['profileImage'] ?? '';
            $defaultAstroImage = asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png');
            
            if (empty($rawAstroImage)) {
                $astroImage = $defaultAstroImage;
            } elseif (\Illuminate\Support\Str::startsWith($rawAstroImage, ['http://', 'https://'])) {
                $astroImage = $rawAstroImage;
            } else {
                $s3Url = rtrim(config('filesystems.disks.s3.url'), '/');
                if ($s3Url && !empty($s3Url)) {
                    $astroImage = $s3Url . '/' . ltrim($rawAstroImage, '/');
                } else {
                    $astroImage = asset(ltrim($rawAstroImage, '/'));
                }
            }
        ?>
        <div class="chat-waiting-astro-image-wrapper">
            <img src="<?php echo e($astroImage); ?>" 
                 alt="Astrologer" 
                 class="chat-waiting-astro-image"
                 style="width: 160px; height: 160px; border-radius: 50%; border: 4px solid #ffba00; object-fit: cover; box-shadow: 0 0 30px rgba(255, 186, 0, 0.6); position: relative; z-index: 2;">
            <div class="chat-waiting-spinner-wrap">
                <div class="spinner-border" role="status" aria-hidden="true"></div>
            </div>
        </div>
        <h2 style="font-weight: 600; margin-bottom: 10px; color: #fff;">Waiting for <?php echo e($astroName); ?>...</h2>
        <p style="font-size: 1.2rem; opacity: 0.9; margin-bottom: 30px; color: #eee; max-width: 80%;">Please keep this screen open. The astrologer is being notified of your request.</p>
        
        <div class="timer-container" style="margin-bottom: 40px;">
            <div id="auto-cancel-timer">02:00</div>
            <span style="font-size: 1rem; opacity: 0.8; color: #ffba00;">Time remaining for acceptance</span>
        </div>

        <button id="cancel-call-request" class="btn btn-danger" style="padding: 15px 40px; border-radius: 50px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(220, 53, 69, 0.4); border: none;">
            <i class="fa fa-times-circle mr-2"></i> Cancel My Request
        </button>
    </div>

    <!-- Acceptance Modal -->
    <div class="modal fade" id="acceptanceModal" tabindex="-1" role="dialog" aria-labelledby="acceptanceModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 15px; border: none; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
                <div class="modal-header" style="background: #ffba00; color: #000; border: none; padding: 20px;">
                    <h5 class="modal-title font-weight-bold" id="acceptanceModalLabel">Call Request Accepted!</h5>
                </div>
                <div class="modal-body text-center p-4">
                    <div class="mb-3">
                        <img src="<?php echo e($astroImage); ?>" 
                             alt="Astrologer" 
                             style="width: 100px; height: 100px; border-radius: 50%; border: 3px solid #ffba00; object-fit: cover;">
                    </div>
                    <p class="font-weight-bold mb-1" style="font-size: 1.2rem;"><?php echo e($astroName); ?> is ready!</p>
                    <p class="text-muted">Do you want to start the call now?</p>
                </div>
                <div class="modal-footer border-none p-3 justify-content-center">
                    <button type="button" class="btn btn-secondary px-4 py-2" id="reject-accepted-call" style="border-radius: 30px; font-weight: 600;">Decline</button>
                    <button type="button" class="btn btn-success px-4 py-2" id="confirm-accepted-call" style="border-radius: 30px; background: #28a745; border: none; font-weight: 600; box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);">Accept Call</button>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="pt-1 pb-1 bg-red d-none d-md-block astroway-breadcrumb">
    <div class="container">
        <div class="row afterLoginDisplay">
            <div class="col-md-12 d-flex align-items-center">
                <span style="text-transform: capitalize;">
                    <span class="text-white breadcrumbs">
                        <a href="<?php echo e(route('front.home')); ?>" style="color:white;text-decoration:none">
                            <i class="fa fa-home font-18"></i>
                        </a>
                        <i class="fa fa-chevron-right"></i> <span class="breadcrumbtext">Call</span>
                    </span>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Intake Form Modal -->
<div class="modal fade mt-2 mt-md-5" id="intake" tabindex="-1" role="dialog" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title font-weight-bold">Intake Form</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body pt-0 pb-0">
                <form class="px-3 font-14" method="get" id="intakeForm">
                    <input type="hidden" name="astrologerId" value="<?php echo e($astrologerId); ?>">
                    <?php if(authcheck()): ?>
                    <input type="hidden" name="userId" value="<?php echo e(authcheck()['id']); ?>">
                    <?php endif; ?>
                    <div class="col-12 py-3">
                        <div class="form-group mb-0">
                            <label>Select Time You want to call<span class="color-red">*</span></label><br>
                            <div class="btn-group-toggle" data-toggle="buttons">
                                <label class="btn btn-info btn-sm">
                                    <input type="radio" name="call_duration" value="180"> 3 mins
                                </label>
                                <label class="btn btn-info btn-sm">
                                    <input type="radio" name="call_duration" value="300"> 5 mins
                                </label>
                                <label class="btn btn-info btn-sm">
                                    <input type="radio" name="call_duration" value="600"> 10 mins
                                </label>
                                <label class="btn btn-info btn-sm">
                                    <input type="radio" name="call_duration" value="900"> 15 mins
                                </label>
                                <label class="btn btn-info btn-sm">
                                    <input type="radio" name="call_duration" value="1200"> 20 mins
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-12 py-3">
                        <div class="row">
                            <div class="col-12 pt-md-3 text-center mt-2">
                                <button class="font-weight-bold ml-0 w-100 btn btn-chat" id="loaderintakeBtn" type="button" style="display:none;" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...
                                </button>
                                <button type="submit" class="btn btn-block btn-chat px-4 px-md-5 mb-2" id="intakeBtn">Continue Call</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Hidden inputs -->
<input id="appid" type="hidden" value="<?php echo e($agoraAppIdValue); ?>">
<input id="token" type="hidden" value="<?php echo e($callrequest->token); ?>">
<input id="channel" type="hidden" value="<?php echo e($callrequest->channelName); ?>">
<input id="callMethod" type="hidden" value="<?php echo e($callrequest->call_method); ?>">
<input id="userId" type="hidden" value="<?php echo e($userId); ?>">
<input id="callType" type="hidden" value="<?php echo e($call_type); ?>">

<!-- Loading Overlay -->
<!-- Static Loading Overlay (Hidden by default) -->
<div class="loading-overlay" id="loadingOverlayStatic">
    <div class="spinner"></div>
    <p>Initializing call...</p>
</div>

<section class="container" style="margin-top:2rem !important;margin-bottom:2rem !important">
    <div class="row">
        <div class="col-md-2 col-sm-12 order-md-0 order-2 bottom-sm-0 bottom-buttons">
            <div class="navigation flex-sm-column h-100">
                <span id="remainingTime" class="color-red"><?php echo e($callrequest->call_duration); ?></span>
                <?php if($call_method == 'agora'): ?>
                    <button class="video-action-button mic" onclick="toggleMic()" id="mic-icon">
                        <i class="fas fa-microphone"></i>
                    </button>
                    <?php if($call_type == 11): ?>
                        <button class="video-action-button camera" onclick="toggleVideo()" id="video-icon">
                            <i class="fas fa-video"></i>
                        </button>
                    <?php endif; ?>
                <?php else: ?>
                    <span></span>
                <?php endif; ?>


                <!-- <a 
                    data-toggle="modal" 
                    data-target="#intake" 
                    class="btn btn-report mr-3 mb-2 add-topup-btnn" 
                    id="addTopupLink">
                    Add Topup
                </a> -->
                <form id="endCallForm" class="d-inline-block">
                    <input type="hidden" name="callId" value="<?php echo e($callId); ?>">
                    <input type="hidden" name="totalMin" id="totalMin" value="">
                    <button type="button" class="video-action-button endcall" id="leave" onclick="endCall()">Leave</button>
                    <small style="display:block">Note : call can be end after 1 min</small>
                </form>
                <div class="video-call-actions"></div>
            </div>
        </div>

        <div class="app-main col-md-9 col-sm-12 order-sm-0">
            <!-- Agora Video Container -->
            <div class="video-call-wrapper shadow agora-container" id="agoraContainer">
                <div class="video-participant">
                    <a href="javascript:void(0);" class="name-tag" id="local-player-name"><?php echo e(authcheck()['name']); ?></a>
                    <div id="local-player" class="player"></div>
                    <div class="avatar-fallback" id="local-avatar">
                        <?php echo e(substr(authcheck()['name'], 0, 1)); ?>

                    </div>
                </div>
                <div class="video-participant">
                    <a href="javascript:void(0);" class="name-tag" id="remote-player-name">Astrologer</a>
                    <div id="remote-playerlist"></div>
                    <div class="avatar-fallback" id="remote-avatar">
                        A
                    </div>
                </div>
            </div>

            <!-- Zegocloud UIKit Container -->
            <div class="shadow zegocloud-container" id="zegocloudContainer" style="display: none;">
                <div id="zegocloudUIKitContainer"></div>
            </div>
        </div>
    </div>
</section>

<!-- Insufficient TopUp Modal -->
<div class="modal fade" id="insufficientTopUpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">Update Top Up</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body text-center">
                <p>Your current session will expire soon. Please Top Up Now.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-warning text-white" data-dismiss="modal" data-toggle="modal" data-target="#intake">
                    Top Up Now
                </button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://unpkg.com/@zegocloud/zego-uikit-prebuilt/zego-uikit-prebuilt.js"></script>





<div id="loadingOverlay" 
     style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; 
            background:rgba(0,0,0,0.5); z-index:1040; justify-content:center; align-items:center; flex-direction:column;">
    <div id="loadingText" style="color:white; font-size:18px;">Loading...</div>
</div>


<?php if($call_method == 'agora'): ?>
    
    <script src="<?php echo e(asset('frontend/agora/AgoraRTC_N-4.20.2.js')); ?>"></script>
    <script src="<?php echo e(asset('frontend/agora/index.js')); ?>"></script>

    <script>
        // Global call variables to avoid redeclaration errors
        window.currentProvider = "<?php echo e($callrequest->call_method); ?>";
        window.callDuration = "<?php echo e($callrequest->call_duration); ?>";
        window.remainingTime = window.callDuration;
        window.timerInterval = null;
        window.callEnded = false;
        window.agoraClient = null;
        window.localAudioTrack = null;
        window.localVideoTrack = null;
        window.zegoUIKit = null;
        window.zegoJoined = false;
    </script>

<?php elseif($call_method == 'zegocloud'): ?>
    
<script>
        currentProvider = "<?php echo e($callrequest->call_method); ?>";
        callDuration = "<?php echo e($callrequest->call_duration); ?>";
        remainingTime = callDuration;
        // timerInterval is already declared globally

        $(document).ready(function() {
            <?php if(!$isWaitingForAcceptance): ?>
                console.log('Initializing call with provider:', currentProvider);
                initializeCall();
                startTimer();
            <?php endif; ?>
        });


        function initializeCall() {
            showLoading('Initializing call...');
            if (currentProvider === 'agora') {
                initializeAgora();
            } else if (currentProvider === 'zegocloud') {
                initializeZegocloudUIKit();
            } else {
                currentProvider = 'agora';
                initializeAgora();
            }
        }

        async function initializeZegocloudUIKit() {
            try {
                showProviderUI('zegocloud');
                showLoading('Connecting to Zegocloud...');

                if (typeof ZegoUIKitPrebuilt === 'undefined') {
                    throw new Error('Zegocloud SDK failed to load');
                }

                const appID = Number("<?php echo e(systemflag('zegoAppId')); ?>");
                const serverSecret = "<?php echo e(systemflag('zegoServerSecret')); ?>";
                const userID = "<?php echo e($userId); ?>";
                const userName = <?php echo json_encode(authcheck()['name'] ?? 'User', 15, 512) ?>;
                const roomID = document.getElementById('channel').value || "AstroWayGuru<?php echo e($callrequest->id); ?>";
                const isVideoCall = "<?php echo e($call_type); ?>" == "11";
                const scenarioMode = ZegoUIKitPrebuilt.OneONoneCall || ZegoUIKitPrebuilt.GroupCall;

                if (!appID) throw new Error('Zegocloud App ID is missing');
                if (!serverSecret || serverSecret === '') throw new Error('Zegocloud Server Secret is missing or invalid');
                if (!roomID) throw new Error('Room ID is missing');
                if (!scenarioMode) throw new Error('Zegocloud call scenario is unavailable in this SDK version');

                const kitToken = ZegoUIKitPrebuilt.generateKitTokenForTest(
                    appID,
                    serverSecret,
                    String(roomID),
                    String(userID),
                    userName
                );

                zegoUIKit = ZegoUIKitPrebuilt.create(kitToken);

                const config = {
                    container: document.querySelector("#zegocloudUIKitContainer"),
                    scenario: {
                        mode: scenarioMode,
                    },
                    showPreJoinView: false,
                    turnOnCameraWhenJoining: isVideoCall,
                    turnOnMicrophoneWhenJoining: true,
                    useFrontFacingCamera: true,
                    showMyCameraToggleButton: isVideoCall,
                    showMyMicrophoneToggleButton: true,
                    showAudioVideoSettingsButton: true,
                    showTextChat: false,
                    showUserList: false,
                    showRoomTimer: true,
                    maxUsers: 2,
                    layout: "Auto",
                    showLayoutButton: false,
                    showScreenSharingButton: false,
                    videoResolutionDefault: ZegoUIKitPrebuilt.VideoResolution_360P,
                    showMyCameraStateControl: isVideoCall,
                    showMyMicrophoneStateControl: true,

                    onJoinRoom: () => {
                        console.log('✅ Zegocloud UIKit: Joined room successfully');
                        zegoJoined = true;
                        hideLoading();
                    },

                    onLeaveRoom: () => {
                        console.log('Zegocloud UIKit: Left room');
                        if (zegoJoined) endCall();
                    },

                    onUserLeave: (users) => {
                        console.log('User left:', users);
                        setTimeout(() => {
                            if (zegoJoined) {
                                console.log('Other user left, ending call...');
                                endCall();
                            }
                        }, 1000);
                    },

                    onError: (error) => {
                        console.error('Zegocloud UIKit Error:', error);
                        showError('Zegocloud error: ' + error.message);
                    }
                };

                zegoUIKit.joinRoom(config);
            } catch (error) {
                console.error('Zegocloud UIKit initialization failed:', error);
                showError('Failed to initialize Zegocloud: ' + (error.message || 'Unknown error'));
                hideLoading();
            }
        }

        function showProviderUI(provider) {
            document.querySelectorAll('.agora-container, .zegocloud-container').forEach(el => {
                el.style.display = 'none';
            });
            if (provider === 'zegocloud') {
                document.getElementById('zegocloudContainer').style.display = 'block';
            } else {
                document.getElementById(provider + 'Container').style.display = 'block';
            }
        }

        function showLoading(message) {
            const overlay = document.getElementById('loadingOverlay');
            const text = document.getElementById('loadingText');
            if (overlay) {
                overlay.style.display = 'flex';
                if (text && message) text.textContent = message;
            }
        }

        function hideLoading() {
            const overlay = document.getElementById('loadingOverlay');
            if (overlay) overlay.style.display = 'none';
        }

        function showError(message) {
            console.error('Error:', message);
            alert('Error: ' + message);
        }



        function toggleMic() {
            if (window.localAudioTrack) {
                window.localAudioTrack.setEnabled(!window.localAudioTrack.enabled);
                const micBtn = document.getElementById('mic-icon');
                if (window.localAudioTrack.enabled) {
                    micBtn.classList.remove('muted');
                    micBtn.innerHTML = '<i class="fas fa-microphone"></i>';
                } else {
                    micBtn.classList.add('muted');
                    micBtn.innerHTML = '<i class="fas fa-microphone-slash"></i>';
                }
            }
        }

        function toggleVideo() {
            if (window.localVideoTrack) {
                window.localVideoTrack.setEnabled(!window.localVideoTrack.enabled);
                const videoBtn = document.getElementById('video-icon');
                if (window.localVideoTrack.enabled) {
                    videoBtn.classList.remove('off');
                    videoBtn.innerHTML = '<i class="fas fa-video"></i>';
                    document.getElementById('local-avatar').style.display = 'none';
                } else {
                    videoBtn.classList.add('off');
                    videoBtn.innerHTML = '<i class="fas fa-video-slash"></i>';
                    document.getElementById('local-avatar').style.display = 'flex';
                }
            }
        }
  </script>
<?php endif; ?>

<script>
    async function endCall() {
        if (window.callEnded) return;
        window.callEnded = true;
        
        if (window.timerInterval) clearInterval(window.timerInterval);

        // Update Firebase status to notify astrologer
        try {
            const db = firebase.firestore();
            await db.collection('updatecall').doc("<?php echo e($callId); ?>").set({
                status: 'Ended'
            }, { merge: true });
            console.log("Firebase status updated to Ended");
        } catch (e) {
            console.error("Error updating Firebase status:", e);
        }

        if (window.agoraClient) {
            try {
                if (window.localAudioTrack) window.localAudioTrack.close();
                if (window.localVideoTrack) window.localVideoTrack.close();
                await window.agoraClient.leave();
            } catch (e) { console.error('Agora cleanup error:', e); }
        }

        if (window.zegoUIKit && window.zegoJoined) {
            try {
                window.zegoUIKit.leaveRoom();
                window.zegoJoined = false;
            } catch (e) { console.error('Zego cleanup error:', e); }
        }

        var totalSeconds = (parseInt(window.callDuration) || 0) - (parseInt(window.remainingTime) || 0);
        $("#totalMin").val(totalSeconds);

        try {
            const response = await fetch("<?php echo e(route('api.endCall', ['token' => $token])); ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify({
                    callId: "<?php echo e($callId); ?>",
                    totalMin: totalSeconds
                })
            });
            if (response.ok) console.log('Call ended successfully on server');
        } catch (err) {
            console.error('Error ending call on server:', err);
        }

        toastr.success('Call ended successfully');
        setTimeout(() => window.location.href = "<?php echo e(route('front.home')); ?>", 2000);
    }

    window.addEventListener('beforeunload', function(e) {
        if (!window.callEnded) endCall();
    });
</script>


<script>
    $(document).ready(function() {
        $('#intakeBtn').click(function(e) {
            e.preventDefault();

            // Show loader and hide button
            $('#intakeBtn').hide();
            $('#loaderintakeBtn').show();

            setTimeout(function() {
                $('#intakeBtn').show();
                $('#loaderintakeBtn').hide();
            }, 3000);

            // Variables from PHP
            var astrocharge = "<?php echo e($call_type == 11 ? $getAstrologer['recordList'][0]['videoCallRate'] : $getAstrologer['recordList'][0]['charge']); ?>";
            var wallet_amount = "<?php echo e($walletAmount ?? 0); ?>";
            var callId = "<?php echo e($callId); ?>";
            var token = "<?php echo e(session('token')); ?>";
            var astrologerId = "<?php echo e($getAstrologer['recordList'][0]['id']); ?>";
            var userId = "<?php echo e(authcheck() ? authcheck()['id'] : 'null'); ?>";

            // AJAX to get current chat duration
            $.ajax({
                url: "<?php echo e(route('api.getcurrentCallDuration', ['callId' => $callId])); ?>",
                type: 'POST',
                success: function(response) {
                    if (response.callDuration) {
                        // Calculate the remaining wallet amount
                        let callDurationMinutes = response.callDuration / 60;
                        let remainingWalletAmount = wallet_amount - (callDurationMinutes * astrocharge);
                        remainingWalletAmount = remainingWalletAmount.toFixed(2);

                        // Form data
                        var formData = $('#intakeForm').serialize();
                        var urlParams = new URLSearchParams(formData);
                        var call_duration = $('input[name="call_duration"]:checked').val();
                        var call_duration_minutes = Math.ceil(call_duration / 60);
                        var total_charge = astrocharge * call_duration_minutes;
                        console.log('Call duration:'+call_duration);
                        console.log('call_duration_minutes:'+call_duration_minutes);
                        console.log('total_charge:'+total_charge);
                        console.log('remainingWalletAmount:'+remainingWalletAmount);
                        
                        if (total_charge <= remainingWalletAmount) {
                            // Continue call
                            $.ajax({
                                url: "<?php echo e(route('api.updatecallMinute')); ?>",
                                type: 'POST',
                                data: {
                                    call_duration: call_duration,
                                    callId: callId,
                                },
                                success: function() {
                                    toastr.success('Call Continued');
                                    $('#intake').modal('hide');
                                    $('.modal-backdrop').remove(); // Ensure backdrop removal
                                    $('body').removeClass('modal-open'); // Re-enable scrolling

                                },
                                error: function(xhr) {
                                    toastr.error(xhr.responseText);
                                },
                            });
                        } else {
                            // Redirect to payment
                            $.ajax({
                                url: "<?php echo e(route('user.addpayment', ['token' => $token])); ?>",
                                type: 'POST',
                                data: {
                                    amount: total_charge,
                                    payment_for: "topupcall",
                                    durationcall: call_duration,
                                    callId: callId,
                                },
                                success: function(response) {
                                    $('#intake').modal('hide');
                                    $('.modal-backdrop').remove(); // Ensure backdrop removal
                                    $('body').removeClass('modal-open'); // Re-enable scrolling
                                    window.open(response.url, '_blank', 'width=800,height=600,resizable=yes,scrollbars=yes');
                                },
                                error: function(xhr) {
                                    toastr.error(xhr.responseText);
                                },
                            });
                        }
                    } else {
                        toastr.error('Invalid call duration.');
                    }
                },
                error: function(xhr) {
                    let errorMessage = xhr.responseJSON ? xhr.responseJSON.message : xhr.responseText;
                    toastr.error(errorMessage || 'An error occurred while fetching the call duration.');
                },
            });
        });
    });
    $(document).ready(function() {
        $('button.mode-switch').click(function() {
            $('body').toggleClass('dark');
        });

        $(".btn-close-right").click(function() {
            $(".right-side").removeClass("show");
            $(".expand-btn").addClass("show");
        });

        $(".expand-btn").click(function() {
            $(".right-side").addClass("show");
            $(this).removeClass("show");
        });
    });
</script>
<script>
    let updateTime = new Date("<?php echo e(\Carbon\Carbon::parse($callrequest->updated_at)->toIso8601String()); ?>").getTime();
    window.callDuration = parseInt("<?php echo e($callrequest->call_duration); ?>") || 0;
    window.remainingTime = window.callDuration;

    $.get("<?php echo e(route('front.getDateTime')); ?>", function(response) {
        let currentTimeAtServer = new Date(response).getTime();
        let elapsedTime = Math.floor((currentTimeAtServer - updateTime) / 1000);
        window.remainingTime = (parseInt(window.callDuration) || 0) - elapsedTime;

        if (window.remainingTime < 0) {
            window.remainingTime = 0;
        }

        startTimer();
        setupFirebaseListener();
    }).fail(function() {
        console.error("Error fetching server time");
        // Fallback to local time if server time fails
        let currentTimeAtLocal = new Date().getTime();
        let elapsedTime = Math.floor((currentTimeAtLocal - updateTime) / 1000);
        window.remainingTime = (parseInt(window.callDuration) || 0) - elapsedTime;

        if (window.remainingTime < 0) {
            window.remainingTime = 0;
        }

        startTimer();
        setupFirebaseListener();
    });

    $("#local-player-name").text(<?php echo json_encode(authcheck()['name'] ?? 'User', 15, 512) ?>);
    $("#remote-player-name").text(<?php echo json_encode($getAstrologer['recordList'][0]['name'] ?? 'Astrologer', 15, 512) ?>);

    function updateTimer() {
        var minutes = Math.floor(window.remainingTime / 60);
        var seconds = window.remainingTime % 60;
        var formattedTime = (minutes < 10 ? '0' : '') + minutes + ':' + (seconds < 10 ? '0' : '') + seconds;
        var timerDisplay = document.getElementById('remainingTime');
        if (timerDisplay) {
            timerDisplay.innerHTML = formattedTime;
        }
    }

    function startTimer() {
        if (window.timerInterval) clearInterval(window.timerInterval);
        updateTimer();

        window.timerInterval = setInterval(function() {
            window.remainingTime--;
            if (window.remainingTime < 0) {
                window.remainingTime = 0;
            }
            updateTimer();

            if (window.remainingTime <= 0) {
                endCall();
                clearInterval(window.timerInterval);
            }

            if (window.remainingTime == 90 || window.remainingTime == 30) {
                $('#insufficientTopUpModal').modal('show');
            }

            var totalSeconds = (parseInt(window.callDuration) || 0) - window.remainingTime;
            $("#leave").prop("disabled", true);
            if (totalSeconds >= 60) {
                $("#leave").prop("disabled", false);
            }
        }, 1000);
    }

    function setupFirebaseListener() {
        const callId = '<?php echo e($callId); ?>';
        const db = firebase.firestore();

        db.collection('updatecall').doc(callId)
            .onSnapshot((doc) => {
                if (doc.exists) {
                    const firebaseData = doc.data();
                    const newDuration = firebaseData.duration;
                    const previousDuration = callDuration;

                    callDuration = newDuration;

                    // Recalculate remaining time based on current server time and new total duration
                    $.get("<?php echo e(route('front.getDateTime')); ?>", function(response) {
                        const currentTime = new Date(response).getTime();
                        const updateTime = new Date("<?php echo e(\Carbon\Carbon::parse($callrequest->updated_at)->toIso8601String()); ?>").getTime();
                        const elapsedTime = Math.floor((currentTime - updateTime) / 1000);

                        remainingTime = callDuration - elapsedTime;

                        if (remainingTime < 0) {
                            remainingTime = 0;
                        }

                        console.log("Firebase update - New duration:", callDuration, "Remaining time:", remainingTime);
                        updateTimer();
                    }).fail(function() {
                        console.error("Error fetching server time for Firebase update");
                    });
                }
            }, (error) => {
                console.error("Firebase listener error:", error);
            });
    }

    function refreshTimer() {
        $.get("<?php echo e(route('front.getDateTime')); ?>", function(response) {
            const currentTime = new Date(response).getTime();
            const updateTime = new Date("<?php echo e(\Carbon\Carbon::parse($callrequest->updated_at)->toIso8601String()); ?>").getTime();
            const elapsedTime = Math.floor((currentTime - updateTime) / 1000);

            // Get the latest call duration from backend
            $.ajax({
                url: "<?php echo e(route('api.getcurrentCallDuration', ['callId' => $callId])); ?>",
                type: 'POST',
                success: function(response) {
                    if (response.callDuration) {
                        callDuration = response.callDuration;
                        remainingTime = callDuration - elapsedTime;

                        if (remainingTime < 0) {
                            remainingTime = 0;
                        }

                        updateTimer();
                        console.log("Timer refreshed - Duration:", callDuration, "Remaining:", remainingTime);
                    }
                },
                error: function(xhr) {
                    console.error("Error refreshing timer:", xhr);
                }
            });
        }).fail(function() {
            console.error("Error fetching server time for timer refresh");
        });
    }
</script>

<script>
    <?php if($isWaitingForAcceptance): ?>
    $(document).ready(function() {
        console.log('Waiting for astrologer acceptance...');
        initializeWaitingLogic();
    });

    function initializeWaitingLogic() {
        let timeLeft = 120; // 2 minutes
        const timerDisplay = $('#auto-cancel-timer');
        const callId = '<?php echo e($callrequest->id); ?>';
        const requestToken = '<?php echo e($token); ?>';

        function updateTimer() {
            let minutes = Math.floor(timeLeft / 60);
            let seconds = timeLeft % 60;
            timerDisplay.text(`${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`);
            
            if (timeLeft <= 0) {
                toastr.warning('Astrologer did not respond. Request canceled.');
                cancelRequest(true);
                return;
            }
            timeLeft--;
        }

        const timerInterval = setInterval(updateTimer, 1000);

        function cancelRequest(isAuto = false) {
            clearInterval(timerInterval);
            clearInterval(pollInterval);
            
            $.ajax({
                url: '<?php echo e(route('api.rejectCallRequestFromCustomer')); ?>',
                type: 'POST',
                data: { callId: callId },
                headers: {
                    'Authorization': 'Bearer ' + requestToken
                },
                success: function(response) {
                    if (response.status == 200) {
                        if(!isAuto) toastr.info('Request canceled');
                        window.location.href = '<?php echo e(route('front.talkList')); ?>';
                    } else {
                        if(!isAuto) toastr.error('Failed to cancel request');
                    }
                },
                error: function() {
                    if(!isAuto) toastr.error('Failed to cancel request');
                }
            });
        }

        $('#cancel-call-request').on('click', function() {
            if(confirm('Are you sure you want to cancel the request?')) {
                cancelRequest();
            }
        });

        function pollStatus() {
            $.ajax({
                url: '<?php echo e(url('api/getCallById')); ?>',
                type: 'POST',
                data: { callId: callId },
                success: function(response) {
                    console.log("Poll response status:", response.status);
                    if (response.status == 200 && response.recordList && response.recordList.length > 0 && response.recordList[0]) {
                        const status = response.recordList[0].callStatus;
                        console.log("Call status:", status);
                        if (status === 'Accepted') {
                            if (!$('#acceptanceModal').hasClass('show')) {
                                clearInterval(pollInterval);
                                clearInterval(timerInterval);
                                $('#wait-overlay').hide();
                                $('#loadingOverlay').css('display', 'flex');
                                if (typeof showLoading === 'function') {
                                    showLoading('Initializing call...'); 
                                }
                                $('#acceptanceModal').modal('show');
                            }
                        } else if (status === 'Confirmed' || status === 'Started' || status === 'In Progress') {
                            // If it's already confirmed/ongoing, hide waiting UI and show call UI
                            if ($('#wait-overlay').is(':visible') || $('#acceptanceModal').hasClass('show')) {
                                clearInterval(pollInterval);
                                clearInterval(timerInterval);
                                $('#wait-overlay').hide();
                                $('#loadingOverlay').hide();
                                $('#acceptanceModal').modal('hide');
                                window.location.reload(); 
                            }
                        } else if (status === 'Rejected' || status === 'Canceled') {
                            clearInterval(pollInterval);
                            clearInterval(timerInterval);
                            toastr.info('Request was rejected or canceled.');
                            setTimeout(() => { window.location.href = '<?php echo e(route('front.home')); ?>'; }, 2000);
                        }
                    }
                }
            });
        }

        const pollInterval = setInterval(pollStatus, 2000);
        
        $('#confirm-accepted-call').on('click', function() {
            const btn = $(this);
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Joining...');
            $.ajax({
                url: '<?php echo e(route('api.acceptCallRequestFromCustomer')); ?>',
                type: 'POST',
                data: { callId: callId },
                headers: {
                    'Authorization': 'Bearer ' + requestToken
                },
                success: function(response) {
                    if (response.success || response.status == 200) {
                        window.location.reload();
                    } else {
                        toastr.error(response.message || 'Failed to join call');
                        btn.prop('disabled', false).text('Accept Call');
                    }
                },
                error: function() {
                    toastr.error('Connection error');
                    btn.prop('disabled', false).text('Accept Call');
                }
            });
        });

        $('#reject-accepted-call').on('click', function() {
            if(confirm('Are you sure you want to decline? This will cancel the request.')) {
                cancelRequest();
            }
        });
    }
    <?php endif; ?>
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Desktop\yuvaastro\resources\views/frontend/pages/callpage.blade.php ENDPATH**/ ?>