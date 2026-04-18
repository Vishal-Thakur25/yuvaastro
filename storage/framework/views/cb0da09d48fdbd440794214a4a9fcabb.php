<!-- <link rel="stylesheet" href="<?php echo e(asset('frontend/agora/index.css')); ?>"> -->
<style>
:root{
        --theme-purple-dark:#2a1c40;
}
    /* Same CSS as user page */
    @media only screen and (max-width: 767px) {
        #local-player div:first-child,
        #remote-playerlist div:first-child {
            min-height: 0px !important;
            position: unset !important;
        }
    }
    .dIzgYQV4CBbzZxzJbwbS{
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

    .player, video {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .name-tag {
        position: absolute;
        bottom: 10px;
        left: 10px;
        background: rgba(0,0,0,0.7);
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
    .agora-container, .hms-container, .zegocloud-container {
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
        background: rgba(0,0,0,0.8);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: white;
        z-index: 9999;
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
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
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

    .btn-kundali {
        background: linear-gradient(45deg, #FFD700, #FFA500);
        color: #000;
        border: none;
        font-weight: bold;
    }
</style>

<?php $__env->startSection('content'); ?>
<?php
use Symfony\Component\HttpFoundation\Session\Session;
?>
<?php if(astroauthcheck()): ?>
<?php
$session = new Session();
$token = $session->get('astrotoken');
$userId = $callrequest->userId;
$astrologerId = astroauthcheck()['astrologerId'];
$callId = request()->query('callId');
$call_type = request()->query('call_type');
?>
<?php endif; ?>

<div class="pt-1 pb-1 bg-red d-none d-md-block astroway-breadcrumb">
    <div class="container">
        <div class="row afterLoginDisplay">
            <div class="col-md-12 d-flex align-items-center">
                <span style="text-transform: capitalize;">
                    <span class="text-white breadcrumbs">
                        <a href="<?php echo e(route('front.astrologerindex')); ?>" style="color:white;text-decoration:none">
                            <i class="fa fa-home font-18"></i>
                        </a>
                        <i class="fa fa-chevron-right"></i> <span class="breadcrumbtext">Call</span>
                    </span>
                </span>
            </div>
        </div>
    </div>
</div>

<!-- Kundali Report Modal -->
<div class="modal fade" id="kundaliModal" tabindex="-1" role="dialog" aria-labelledby="kundaliModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="kundaliModalLabel">Kundali Report</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="kundaliContent">
                <!-- Content will be loaded here via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden inputs -->
<input id="appid" type="hidden" value="<?php echo e($agoraAppIdValue->value); ?>">
<input id="token" type="hidden" value="<?php echo e($callrequest->token); ?>">
<input id="channel" type="hidden" value="<?php echo e($callrequest->channelName); ?>">
<input id="callMethod" type="hidden" value="<?php echo e($callrequest->call_method); ?>">
<input id="astrologerId" type="hidden" value="<?php echo e($astrologerId); ?>">
<input id="callType" type="hidden" value="<?php echo e($call_type); ?>">

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
    <p id="loadingText">Initializing call...</p>
</div>

<section class="container">
    <div class="row">
        <div class="col-md-2 col-sm-12 order-md-0 order-2 bottom-sm-0 bottom-buttons">
            <div class="navigation flex-sm-column h-100">
                <span id="remainingTime" class="color-red"><?php echo e($callrequest->call_duration); ?></span>
                
                <!-- Agora Controls -->
                <div id="agoraControls" class="agora-container">
                    <button class="video-action-button mic" onclick="toggleMic()" id="mic-icon">
                        <i class="fas fa-microphone"></i>
                    </button>
                    <?php if($call_type==11): ?>
                    <button class="video-action-button camera" onclick="toggleVideo()" id="video-icon">
                        <i class="fas fa-video"></i>
                    </button>
                    <?php endif; ?>
                    <button class="video-action-button endcall" onclick="endCall()" id="leave">Leave</button>
                </div>

                <!-- Zegocloud UIKit Controls -->
                <div id="zegocloudControls" class="zegocloud-container" style="display: none;">
                    <!-- Zegocloud UIKit provides its own controls -->
                    <button class="video-action-button endcall" onclick="endCall()">Leave Call</button>
                </div>

                <button type="button" class="btn btn-kundali mb-2" id="kundaliButton">
                    <i class="fa-solid fa-file"></i> Kundali
                </button>
            </div>
        </div>

        <div class="app-main col-md-9 col-sm-12 order-sm-0">
            <!-- Agora Video Container -->
            <div class="video-call-wrapper shadow agora-container" id="agoraContainer">
                <div class="video-participant">
                    <a href="javascript:void(0);" class="name-tag" id="local-player-name"><?php echo e(astroauthcheck()['name']); ?></a>
                    <div id="local-player" class="player"></div>
                    <div class="avatar-fallback" id="local-avatar">
                        <?php echo e(substr(astroauthcheck()['name'], 0, 1)); ?>

                    </div>
                </div>
                <div class="video-participant">
                    <a href="javascript:void(0);" class="name-tag" id="remote-player-name">User</a>
                    <div id="remote-playerlist"></div>
                    <div class="avatar-fallback" id="remote-avatar">
                        U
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
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="<?php echo e(asset('frontend/agora/AgoraRTC_N-4.20.2.js')); ?>"></script>
<script src="https://unpkg.com/@zegocloud/zego-uikit-prebuilt/zego-uikit-prebuilt.js"></script>

<script>
    // Unified global variables for astrologer
    let currentProvider = <?php echo json_encode($callrequest->call_method ?? 'agora', 15, 512) ?>;
    let callDuration = parseInt("<?php echo e($callrequest->call_duration); ?>") || 0;
    let remainingTime = callDuration;
    let timerInterval = null;
    let callEnded = false;
    let statusCheckInterval = null;
    let timerStarted = false;

    // Agora variables
    let client = AgoraRTC.createClient({ mode: "rtc", codec: "vp8" });
    let localTracks = { videoTrack: null, audioTrack: null };
    let options = {
        appid: "<?php echo e($agoraAppIdValue->value); ?>",
        token: "<?php echo e($callrequest->token); ?>",
        channel: "<?php echo e($callrequest->channelName); ?>",
        uid: null
    };

    // Zegocloud variables
    let zegoUIKit = null;
    let zegoJoined = false;

    $(document).ready(function() {
        console.log('Initializing astrologer call. Provider:', currentProvider);
        updateTimerUI();
        initializeProvider();
        startStatusPolling();
        setupLayoutControls();
        setupKundaliButton();
    });

    function initializeProvider() {
        showLoading('Connecting...');
        if (currentProvider === 'zegocloud') {
            initializeZegocloudUIKit();
        } else {
            initializeAgora();
        }
    }

    async function initializeAgora() {
        try {
            showProviderUI('agora');
            client.on("user-published", handleUserPublished);
            client.on("user-unpublished", handleUserUnpublished);
            options.uid = await client.join(options.appid, options.channel, options.token || null);
            console.log('Joined Agora channel. UID:', options.uid);

            const call_type = "<?php echo e($call_type); ?>";
            localTracks.audioTrack = await AgoraRTC.createMicrophoneAudioTrack();
            let tracksToPublish = [localTracks.audioTrack];
            
            if (call_type == "11") {
                localTracks.videoTrack = await AgoraRTC.createCameraVideoTrack();
                localTracks.videoTrack.play("local-player");
                tracksToPublish.push(localTracks.videoTrack);
                $("#local-avatar").hide();
            }

            await client.publish(tracksToPublish);
            console.log("Agora: Tracks published successfully");
            hideLoading();
        } catch (error) {
            console.error("Agora initialization failed:", error);
            showError("Agora initialization failed: " + error.message);
            hideLoading();
        }
    }

    async function handleUserPublished(user, mediaType) {
        await client.subscribe(user, mediaType);
        if (mediaType === 'video') {
            const playerWrapper = $(`<div id="player-wrapper-${user.uid}"><div id="player-${user.uid}" class="player"></div></div>`);
            $("#remote-playerlist").html(playerWrapper);
            user.videoTrack.play(`player-${user.uid}`);
            $("#remote-avatar").hide();
        }
        if (mediaType === 'audio') {
            user.audioTrack.play();
        }
    }

    function handleUserUnpublished(user) {
        $(`#player-wrapper-${user.uid}`).remove();
        $("#remote-avatar").show();
    }

    async function initializeZegocloudUIKit() {
        try {
            showProviderUI('zegocloud');
            const appID = Number("<?php echo e(systemflag('zegoAppId')); ?>");
            const serverSecret = "<?php echo e(systemflag('zegoServerSecret')); ?>";
            const roomID = options.channel || "AstroWayGuru<?php echo e($callrequest->id); ?>";
            const userID = "astro_<?php echo e($astrologerId); ?>"; // Ensure unique ID prefix
            const userName = <?php echo json_encode(astroauthcheck()['name'] ?? 'Astrologer', 15, 512) ?>;

            const kitToken = ZegoUIKitPrebuilt.generateKitTokenForTest(appID, serverSecret, roomID, userID, userName);
            zegoUIKit = ZegoUIKitPrebuilt.create(kitToken);

            zegoUIKit.joinRoom({
                container: document.querySelector("#zegocloudUIKitContainer"),
                scenario: { 
                    mode: ZegoUIKitPrebuilt.OneONoneCall
                },
                showPreJoinView: false,
                turnOnCameraWhenJoining: "<?php echo e($call_type); ?>" == "11",
                turnOnMicrophoneWhenJoining: true,
                useFrontFacingCamera: true,
                showMyCameraToggleButton: true,
                showMyMicrophoneToggleButton: true,
                showAudioVideoSettingsButton: true,
                showScreenSharingButton: false,
                showUserList: false,
                maxUsers: 2,
                layout: "Auto",
                onJoinRoom: () => { 
                    console.log('✅ Zegocloud joined'); 
                    zegoJoined = true; 
                    hideLoading(); 
                },
                onLeaveRoom: () => { 
                    console.log('Zegocloud leave'); 
                    endCall('Zego-onLeaveRoom'); 
                },
                onUserJoin: (users) => {
                    console.log('Remote user joined room:', users);
                },
                onUserLeave: (users) => {
                    console.log('Remote user left room:', users);
                    // End call if other user leaves
                    setTimeout(() => { if (zegoJoined) endCall('Zego-onUserLeave'); }, 2000);
                }
            });
        } catch (error) {
            console.error('Zegocloud initialization failed:', error);
            showError('Zegocloud error: ' + error.message);
            hideLoading();
        }
    }

    function startStatusPolling() {
        if (statusCheckInterval) clearInterval(statusCheckInterval);
        statusCheckInterval = setInterval(function() {
            $.ajax({
                url: '<?php echo e(route('front.callStatus', ['callId' => $callrequest->id])); ?>',
                type: 'GET',
                success: function(response) {
                    // Start timer if call is Accepted or Confirmed
                    const isLive = response.call && (response.call.callStatus === 'Confirmed' || response.call.callStatus === 'Accepted' || response.call.callStatus === 'Ongoing');
                    if (isLive && !timerStarted) {
                        console.log('Call is live. Status:', response.call.callStatus);
                        clearInterval(statusCheckInterval);
                        syncTimerWithServer(response.call.updated_at);
                    }
                },
                error: function(err) {
                    console.error('Status polling error:', err);
                }
            });
        }, 3000);
    }

    function syncTimerWithServer(updatedAt) {
        $.get("<?php echo e(route('front.getDateTime')); ?>", function(serverTime) {
            try {
                // Ensure browser compatible date format (ISO 8601)
                const now = new Date(serverTime).getTime();
                const start = new Date(new Date(updatedAt.replace(/-/g, "/")).toISOString()).getTime();
                const elapsed = Math.floor((now - start) / 1000);
                
                remainingTime = callDuration - elapsed;
                if (remainingTime < 0) remainingTime = 0;
                
                console.log('Timer synced. Remaining:', remainingTime);
                startTimer();
            } catch (e) {
                console.error('Timer sync calc error:', e);
                startTimer();
            }
        }).fail(function() { 
            console.warn('Failed to fetch server time, using local fallback');
            startTimer(); 
        });
    }

    function startTimer() {
        if (timerInterval) clearInterval(timerInterval);
        timerStarted = true;
        updateTimerUI();
        timerInterval = setInterval(function() {
            if (remainingTime > 0) {
                remainingTime--;
                updateTimerUI();
            } else if (remainingTime <= 0 && timerStarted) {
                // Only end if it was already running and reached 0
                endCall('Timer-Countdown');
            }
        }, 1000);
        setupFirebaseListener();
    }

    function updateTimerUI() {
        const mins = Math.floor(remainingTime / 60);
        const secs = remainingTime % 60;
        $("#remainingTime").text((mins < 10 ? '0' : '') + mins + ':' + (secs < 10 ? '0' : '') + secs);
    }

    function setupFirebaseListener() {
        if (typeof firebase !== 'undefined') {
            const db = firebase.firestore();
            db.collection('updatecall').doc("<?php echo e($callId); ?>").onSnapshot((doc) => {
                if (doc.exists) {
                    const data = doc.data();
                    if (data.status === 'Ended' && timerStarted) {
                        console.log("Call ended by user (Firebase signal)");
                        endCall('Firebase-Signal');
                        return;
                    }
                    if (data.duration > callDuration) {
                        remainingTime += (data.duration - callDuration);
                        callDuration = data.duration;
                        updateTimerUI();
                    }
                }
            });
        }
    }

    async function endCall(source = 'unknown') {
        if (callEnded) return;
        console.log('--- END CALL TRIGGERED --- Source:', source);
        callEnded = true;
        clearInterval(timerInterval);
        clearInterval(statusCheckInterval);
        try {
            if (localTracks.audioTrack) localTracks.audioTrack.close();
            if (localTracks.videoTrack) localTracks.videoTrack.close();
            await client.leave();
            if (zegoUIKit && zegoJoined) zegoUIKit.leaveRoom();
        } catch (e) { console.error('Cleanup error:', e); }
        $.ajax({
            url: "<?php echo e(route('api.addCallStatus')); ?>",
            type: 'POST',
            data: { status: 'Online', token: "<?php echo e($token); ?>", astrologerId: "<?php echo e($astrologerId); ?>" }
        });
        toastr.success('Call ended successfully');
        setTimeout(() => window.location.href = "<?php echo e(route('front.astrologerindex')); ?>", 1500);
    }

    function showProviderUI(p) {
        $('.agora-container, .zegocloud-container').hide();
        if (p === 'zegocloud') $('#zegocloudContainer, #zegocloudControls').show();
        else $('#agoraContainer, #agoraControls').css('display', 'grid').show();
    }
    function showLoading(m) { $('#loadingOverlay').show(); $('#loadingText').text(m); }
    function hideLoading() { $('#loadingOverlay').hide(); }
    function showError(m) { alert(m); }
    function toggleMic() { if (localTracks.audioTrack) { localTracks.audioTrack.setEnabled(!localTracks.audioTrack.enabled); $("#mic-icon i").toggleClass('fa-microphone fa-microphone-slash'); } }
    function toggleVideo() { if (localTracks.videoTrack) { localTracks.videoTrack.setEnabled(!localTracks.videoTrack.enabled); $("#video-icon i").toggleClass('fa-video fa-video-slash'); if (!localTracks.videoTrack.enabled) $("#local-avatar").show(); else $("#local-avatar").hide(); } }
    window.addEventListener('beforeunload', () => { if (!callEnded) endCall('Page-Unload'); });

    function setupLayoutControls() {
        $('button.mode-switch').click(() => $('body').toggleClass('dark'));
        $(".btn-close-right").click(() => { $(".right-side").removeClass("show"); $(".expand-btn").addClass("show"); });
        $(".expand-btn").click(() => { $(".right-side").addClass("show"); $(".expand-btn").removeClass("show"); });
    }
    function setupKundaliButton() {
        $('#kundaliButton').on('click', function() {
            const userId = "<?php echo e($userId); ?>";
            $('#kundaliContent').html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Fetching Kundali Report...</p></div>');
            $('#kundaliModal').modal('show');

            $.ajax({
                url: "<?php echo e(url('/api/kundali/getKundaliReport')); ?>",
                type: "POST",
                data: { userId: userId },
                headers: { "X-CSRF-TOKEN": "<?php echo e(csrf_token()); ?>" },
                success: function(response) {
                    if (!response || (response.planet && (response.planet.status == 400 || response.planet.status == 402))) {
                        $('#kundaliContent').html('<h3 class="text-center mt-5 mb-5">No Kundali Found for this user.</h3>');
                        return;
                    }
                    const html = generateKundaliReportHTML(response);
                    $('#kundaliContent').html(html);
                },
                error: function() {
                    $('#kundaliContent').html('<div class="alert alert-danger m-3">Error fetching Kundali report. Please check if the user has provided birth details.</div>');
                }
            });
        });
    }

    // Kundali Report Generation Helpers
    function generateKundaliReportHTML(response) {
        return `
            <ul class="nav nav-tabs" id="kundaliTab" role="tablist" style="flex-wrap: nowrap; overflow-x: auto;">
                <li class="nav-item"><a class="nav-link active" id="basic-tab" data-toggle="tab" href="#basic" role="tab">Basic Details</a></li>
                <li class="nav-item"><a class="nav-link" id="planetaryposition-tab" data-toggle="tab" href="#planetaryposition" role="tab">Planetary Position</a></li>
                <li class="nav-item"><a class="nav-link" id="predictions-tab" data-toggle="tab" href="#predictions" role="tab">Predictions</a></li>
                <li class="nav-item"><a class="nav-link" id="shodashvarga-tab" data-toggle="tab" href="#shodashvarga" role="tab">Shodashvarga</a></li>
                <li class="nav-item"><a class="nav-link" id="ashtakvarga-tab" data-toggle="tab" href="#ashtakvarga" role="tab">Ashtakvarga</a></li>
                <li class="nav-item"><a class="nav-link" id="mahadasha-tab" data-toggle="tab" href="#mahadasha" role="tab">Mahadasha</a></li>
                <li class="nav-item"><a class="nav-link" id="yogini-tab" data-toggle="tab" href="#yogini" role="tab">Yogini Dasha</a></li>
                <li class="nav-item"><a class="nav-link" id="dosha-tab" data-toggle="tab" href="#dosha" role="tab">Dosha</a></li>
                <li class="nav-item"><a class="nav-link" id="report-tab" data-toggle="tab" href="#report" role="tab">Report</a></li>
            </ul>
            <div class="tab-content mt-3" id="kundaliTabContent">
                <div class="tab-pane fade show active" id="basic" role="tabpanel">${generateBasicDetailsHTML(response)}</div>
                <div class="tab-pane fade" id="planetaryposition" role="tabpanel">${generatePlanetaryPositionHTML(response)}</div>
                <div class="tab-pane fade" id="predictions" role="tabpanel">${generatePredictionsHTML(response)}</div>
                <div class="tab-pane fade" id="shodashvarga" role="tabpanel">${generateShodashvargaHTML(response)}</div>
                <div class="tab-pane fade" id="ashtakvarga" role="tabpanel">${generateAshtakvargaHTML(response)}</div>
                <div class="tab-pane fade" id="mahadasha" role="tabpanel">${generateMahadashaHTML(response)}</div>
                <div class="tab-pane fade" id="yogini" role="tabpanel">${generateYoginiDashaHTML(response)}</div>
                <div class="tab-pane fade" id="dosha" role="tabpanel">${generateDoshaHTML(response)}</div>
                <div class="tab-pane fade" id="report" role="tabpanel">${generateReportHTML(response)}</div>
            </div>`;
    }

    function generateBasicDetailsHTML(response) {
        const list = response.recordList || {};
        const rasi = (response.planet && response.planet.response) ? response.planet.response.rasi : 'N/A';
        return `
            <div class="table-responsive p-2">
                <table class="table table-bordered font-14">
                    <tbody>
                        <tr><th>Name</th><td>${list.name || 'N/A'}</td></tr>
                        <tr><th>Birth Date</th><td>${list.birthDate || 'N/A'}</td></tr>
                        <tr><th>Birth Time</th><td>${list.birthTime || 'N/A'}</td></tr>
                        <tr><th>Birth Place</th><td>${list.birthPlace || 'N/A'}</td></tr>
                        <tr><th>Rasi</th><td>${rasi}</td></tr>
                    </tbody>
                </table>
            </div>`;
    }

    function generatePlanetaryPositionHTML(response) {
        if (!response.planet || !response.planet.response) return '<p class="p-3">No planetary data available.</p>';
        const planets = Object.keys(response.planet.response).filter(k => !isNaN(k)).map(k => response.planet.response[k]);
        let rows = planets.map(p => `<tr><td>${p.full_name}</td><td>${p.is_combust?'Y':''}</td><td>${p.retro?'Y':''}</td><td>${p.zodiac}</td><td>${p.local_degree}°</td><td>${p.nakshatra}</td></tr>`).join('');
        return `<div class="table-responsive p-2"><table class="table table-bordered font-12"><thead><tr class="bg-light"><th>Planet</th><th>C</th><th>R</th><th>Rasi</th><th>Degree</th><th>Nakshatra</th></tr></thead><tbody>${rows}</tbody></table></div>`;
    }

    function generatePredictionsHTML(response) {
        if (!response.personal || !response.personal.response) return '<p class="p-3">No predictions available.</p>';
        return `<div class="p-2">${response.personal.response.map((p, i) => `<div class="card mb-2"><div class="card-header font-weight-bold">House ${i+1}</div><div class="card-body py-2 font-13">${p.personalised_prediction}</div></div>`).join('')}</div>`;
    }

    function generateShodashvargaHTML(response) {
        if (!response.charts) return '<p class="p-3">No charts available.</p>';
        let charts = Object.keys(response.charts).map(k => `<div class="col-md-6 mb-3 text-center"><h6 class="font-14">${k}</h6><div style="max-width:300px; margin:auto;">${response.charts[k]}</div></div>`).join('');
        return `<div class="row p-2">${charts}</div>`;
    }

    function generateAshtakvargaHTML(response) {
        return '<p class="p-3">Ashtakvarga data available in full report.</p>';
    }

    function generateMahadashaHTML(response) {
        if (!response.mahaDasha || !response.mahaDasha.response) return '<p class="p-3">No dasha data available.</p>';
        const dashas = response.mahaDasha.response.mahadasha || [];
        const orders = response.mahaDasha.response.mahadasha_order || [];
        let rows = dashas.map((d, i) => `<tr><td>${d}</td><td>${orders[i]}</td></tr>`).join('');
        return `<div class="table-responsive p-2"><table class="table table-bordered font-14"><thead><tr><th>Dasha</th><th>End Date</th></tr></thead><tbody>${rows}</tbody></table></div>`;
    }

    function generateYoginiDashaHTML(response) {
        return '<p class="p-3">Yogini dasha data available in full report.</p>';
    }

    function generateDoshaHTML(response) {
        const doshas = ['mangalDosh', 'kaalsarpDosh', 'manglikDosh', 'pitraDosh'];
        let html = doshas.map(d => {
            const data = response[d];
            if (!data || data.status != 200) return '';
            return `<div class="alert alert-info py-2 font-13 mb-2"><strong>${d.replace(/([A-Z])/g, ' $1')}:</strong> ${data.response.bot_response}</div>`;
        }).join('');
        return `<div class="p-2">${html || 'No major doshas found.'}</div>`;
    }

    function generateReportHTML(response) {
        return '<p class="p-3 text-center">Detailed written report is being processed...</p>';
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.astrologers.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Desktop\yuvaastro\resources\views/frontend/astrologers/pages/astrologer-callpage.blade.php ENDPATH**/ ?>