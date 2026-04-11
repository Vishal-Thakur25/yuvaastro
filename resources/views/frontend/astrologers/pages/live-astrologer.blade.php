@extends('frontend.astrologers.layout.master')
@section('content')

<style>
:root{
    --theme-purple-dark: #2a1c40;
}
.VFa21T9RLFCP0goDE198{
    margin-right:15rem !important;
}
</style>
 <div class="pt-1 pb-1 bg-red d-none d-md-block astroway-breadcrumb">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">
                    <span style="text-transform: capitalize; ">
                        <span class="text-white breadcrumbs">
                            <a href="{{ route('front.astrologerindex') }}" style="color:white;text-decoration:none">
                                <i class="fa fa-home font-18"></i>
                            </a>
                            <i class="fa fa-chevron-right"></i>Live {{ucfirst($professionTitle)}}s
                        </span><span style="color: #fff"><small>   &nbsp;&nbsp;(Note : You wont get any request from user in web for that download our app)</small></span>
                    </span>
                </div>
            </div>
        </div>
    </div>


    @if(!$liveAstrologer)
    <div class="live-stream-astrologer p-3">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="bg-white rounded shadow-sm text-center p-4 p-md-5">
                        <h3 class="d-block font-weight-bold mb-3">You are not live right now</h3>
                        <p class="mb-4 text-muted">Start a live session to begin streaming for users.</p>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="modal fade rounded modalcenter" id="gift_popup" tabindex="-1" aria-labelledby="myModel_gift_popup"
    style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <form id="giftForm">
            <div class="modal-content">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <!-- Modal body -->
                <div class="modal-body px-0">
                    <div class="position-relative  text-center w-100">
                        <h3 class="d-block font-weight-bold font-20" id="leave-expert-name">Recommend Products</h3>

                    </div>

                    <div class="bg-white text-center p-2">
                        <div id="loadGiftItems" class="loadGiftItems d-flex flex-wrap" style="height: 500px;">
                            @foreach ($astromallProduct as $product)
                                <div class="loadGiftItem d-flex align-items-center justify-content-center"
                                    id="user-gift-{{ $product->id }}" style="width:50%">
                                    <a href="javascript:void(0)" onclick="copyReferralLink({{ $product->id }}, '{{ url('product-details/'.$product->id.'?ref='.encrypt_to(astroauthcheck()['astrologerId'])) }}')" style="width:100%;height:100%;max-width:100%;">
                                        <img src="{{ full_asset_path($product->productImage)}}" class="mt-1" style="width: 70px;height:70px;border-radius:15%">
                                        <p style="margin-bottom: 0;font-size:14px" class="gift-name text-wrap">{{ $product->name }}</p>
                                        {{$currency['value']}} {{ $product->amount }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>


    <div class="live-stream-astrologer p-3">
        <div class="container">
            <div class="row">
                <div class="col-12 p-0">
                    <div class="d-block d-md-flex bg-white remote-playerlist-container">
                        <div class="remote-playerlist-inner position-relative  p-2">


                            <div id="remote-playerlist" class="remote-playerlist position-relative">
                                <div
                                    class="user-gift-expert position-absolute d-none align-items-center justify-content-center w-100">
                                    <div id="usergift-animation" class="h-100">
                                    </div>
                                </div>


                                <div id="remote-playerlist-controls" class="remote-playerlist-controls position-absolute">
                                    <div
                                        class="playerlist-control-top-left d-flex align-items-center justify-content-center position-absolute">
                                       
                                        <span id="cohost-timer" class="text-white ml-xxl-3 mi-1 position-relative d-none"
                                            style="line-height: 12px;">
                                            | <span style="width:30px; position:relative; display:inline-block">
                                                <span class="now playing" id="cohostName-music">
                                                    <span class="bar n1">A</span>
                                                    <span class="bar n2">B</span>
                                                    <span class="bar n4">D</span>
                                                </span>
                                            </span>
                                            <span id="wait-timer"></span>
                                        </span>
                                    </div>
                                    <div
                                        class="playerlist-control-top-right d-flex align-items-center justify-content-center position-absolute">
                                        <span class="text-white ml-1"><i class="fa fa-eye mr-1"></i><span
                                                id="view-count"></span></span>
                                    </div>
                                    <div
                                        class="playerlist-control-top-right-2 d-flex align-items-center justify-content-center position-absolute">
                                        <a href="#" class="text-white Endlivesession " >
                                            <i class="fa-solid fa-arrow-left"></i></a>
                                    </div>
                                    <button class="VFa21T9RLFCP0goDE198  " id="ZegoLiveButton">Go Live</button>
                                    <div
                                        class="playerlist-control-bottom-right-share align-items-center justify-content-center position-absolute d-none">
                                        <div class="btn-group dropleft">
                                            <span data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i
                                                    class="fa fa-share-alt text-white"></i></span>
                                            <div class="dropdown-menu dropdown-menu-right p-0 m-0 mr-2">
                                                <a href=""><i class="fa fa-facebook text-white"></i></a>
                                                <a href=""><i class="fa fa-twitter text-white"></i></a>
                                                <a href=""><i class="fa fa-whatsapp text-white"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="playerlist-control-bottom-right-fav align-items-center justify-content-center position-absolute d-none">
                                        <a href=""><i class="fa fa-heart text-white"></i></a>
                                    </div>
                                </div>
                                <div id="host" class="row d-block h-100">

                                    <div id="hostVideo" class="d-block h-100">
                                        <div class="content h-100" id="remote-playerlists">

                                        </div>
                                    </div>
                                </div>
                                <div id="cohost" class="row d-block h-100">

                                    <div id="coHostVideo">
                                        <div class="content1 h-100" id="content1"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="dispMobileChat" class="remote-playerlist-chat m-2 position-relative">
                            <!--<h3 class="font-weight-bold font-24 d-md-block d-none pb-2 border-bottom">CHAT <span-->
                            <!--        class="color-red">ROOM</span> <span> <a href="javascript:void(0)" data-toggle="modal"-->
                            <!--            @if (!astroauthcheck()) data-target="#loginSignUp" @else data-target="#gift_popup" @endif-->
                            <!--            class="btn btn-raised  waves-effect waves-light ml-2  d-inline align-items-center justify-content-center"-->
                            <!--            id="send_gift">-->
                            <!--            <img src="{{asset('frontend/homeimage/shareproduct.png') }}" style="height: 25px" alt="">-->
                            <!--        </a></span></h3>-->

                            <div class="log-container position-relative font-14" id="log"
                                style="background:url({{ asset('frontend/astrowaycdn/dashaspeaks/web/content/astroway/images/livestream/stream-chat-bg.png') }})">



                            </div>
                            <div class="input-field channel-padding d-flex align-items-center justify-content-between">
                                <div class="position-relative w-100">
                                    <input type="text" placeholder="Say Hi...!" autocomplete="off"
                                        class="channel-input w-100" id="channelMessage">

                                </div>
                                <button
                                    class=" btn btn-raised btn-primary waves-effect waves-light ml-2 bg-red d-flex align-items-center justify-content-center"
                                    id="send_channel_message">
                                    <i class="fa-solid fa-paper-plane"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="waitlist-item-htm" class="d-none">

        </div>
        <div class="modal fade rounded modalcenter" id="waitlist">
            <div class="modal-dialog">
                <div class="modal-content">
                    <button type="button" class="close" data-dismiss="modal">×</button>
                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h4 class="modal-title text-center w-100 ml-auto font-weight-bold">Waitlist</h4>

                    </div>

                    <!-- Modal body -->
                    <div class="modal-body overflow-auto">
                        <p class="font-weight-bold m-0">In this room</p>
                        <div id="room-item">
                        </div>
                        <div class="text-center">
                            <span class="m-0 text-center text-white playerlist-control-top-right"
                                style=" background: #D8D8D8; color: #000 !important; padding: 1px 10px 2px;border-radius:unset;">Others
                                are waiting</span>
                        </div>
                        <div id="waitlist-items"></div>
                    </div>
                    <div class="modal-footer p-0">
                        <div class="w-100 text-center">
                            <a onclick="joinwaitlist(0);" id="Waitlist-join-wait" class="btn btn-Waitlist">Connect
                                Now</a>
                            <a onclick="LeaveWaitlistConfirm();" id="Waitlist-exit-wait"
                                class="btn btn-Waitlist d-none">Exit Waitlist</a>

                            <p class="font-weight-bold mb-0">Wait time - <span id="waiting-time"
                                    class="color-red">00:00</span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade rounded modalcenter" id="endSessionConfirm" data-bs-backdrop="static"
            data-bs-keyboard="false">
            <div class="modal-dialog">
                <div class="modal-content">
                    <!-- Modal body -->
                    <div class="modal-body">

                        <div class="position-relative  text-center w-100 mt-5">
                            <h2>Confirmation</h2>
                            <p>Are you sure you want to end the current session?</p>
                        </div>
                    </div>
                    <div class="modal-footer p-0">
                        <div class="w-100 text-center d-flex m-0">
                            <a class="btn col-6 bg-red text-white close rounded-0 d-flex align-items-center justify-content-center"
                                data-dismiss="modal">No</a>
                            <a onclick="LeaveAudioCall(true, false);"
                                class="btn col-6 bg-green text-white rounded-0 d-flex align-items-center justify-content-center">Yes</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade rounded modalcenter" id="ModelleaveQueue" tabindex="-1" role="dialog"
            aria-labelledby="myModelModelleaveQueue" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <!-- Modal body -->
                    <div class="modal-body px-0">
                        <div class="position-relative  text-center w-100">
                            <div class=" astro-prfile-section">
                                <div class="bg-white d-inline-block expert-porfile-pic">
                                    <img id="leave-expert-image" class="rounded-circle"
                                        src="{{ full_asset_path($liveAstrologer->profileImage)}}" width="90" height="90">
                                </div>
                            </div>
                            <h3 class="d-block font-weight-bold font-24" id="leave-expert-name">
                                {{ $liveAstrologer->name }}</h3>
                        </div>
                        <div class="bg-pink text-center p-2" style="box-shadow: inset 0px 0px 3px #ffbbbb !important ">
                            <p class="mb-2">Your call will be connected in </p>
                            <p class="mb-0">
                                <span><span id="leave-hh" class="color-red font-weight-bold"
                                        style="font-size:30px;"></span><span>Hrs</span></span>
                                <span><span id="leave-mm" class="color-red font-weight-bold"
                                        style="font-size:30px;"></span><span>Min</span></span>
                                <span><span id="leave-ss" class="color-red font-weight-bold"
                                        style="font-size:30px;"></span><span>Sec</span></span>
                            </p>
                        </div>
                        <div class="text-center py-2">
                            Are you sure you want to leave the waitlist? You will be added at the end of the queue if you
                            join again.
                        </div>
                    </div>
                    <div class="d-flex align-items-center justify-content-center pb-4">

                        <button type="button" class="btn btn-cancel colorblack px-5 mr-2"
                            data-dismiss="modal">Cancel</button>
                        <a onclick="LeaveWaitlist();" id="join-wait" class="btn btn-Waitlist">Exit Waitlist</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade rounded modalcenter" id="gift_popup" tabindex="-1" aria-labelledby="myModel_gift_popup"
            style="display: none;" aria-hidden="true">
            <div class="modal-dialog">
                <form id="giftForm">
                    <div class="modal-content">
                        <button type="button" class="close" data-dismiss="modal">×</button>
                        <!-- Modal body -->
                        <div class="modal-body px-0">
                            <div class="position-relative  text-center w-100">
                                <h3 class="d-block font-weight-bold font-20" id="leave-expert-name">Send a Gift</h3>
                                <div style="box-shadow: inset 0px 0px 3px #ccc !important ">
                                    <h4 class="d-block font-weight-bold  py-2 font-16" id="leave-expert-name">Available
                                        Wallet
                                        Balance <span class="color-red">{{$currency['value']}} <span id="gift-wallet-balance"
                                                class="font-weight-bold">{{ $wallet_amount }}</span></span></h4>
                                </div>
                            </div>

                            <div class="bg-white text-center p-2">
                                <div id="loadGiftItems" class="loadGiftItems d-flex flex-wrap">
                                    @foreach ($getGift['recordList'] as $gift)
                                        <div class="loadGiftItem d-flex align-items-center justify-content-center rounded"
                                            id="user-gift-8">
                                            <a data-gift-id="{{ $gift['id'] }}">
                                                <img src="{{ full_asset_path($gift['image'])}}" style="width: 60px;height:60px;">
                                                <p style="margin-bottom: 0;" class="gift-name text-nowrap">
                                                    {{ $gift['name'] }}</p>{{$currency['value']}} {{ $gift['amount'] }}
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>



                        </div>

                        <input type="hidden" name="astrologerId" value="{{ $liveAstrologer->astrologerId }}">
                        <input type="hidden" name="giftId" value="">
                        <input type="hidden" id="giftAmount" value="{{ $gift['amount'] }}">




                        <div class="d-flex align-items-center justify-content-center pb-4">
                            @if ($wallet_amount > 0)
                                <a class="btn btn-Waitlist recharge-gift active"
                                    href="{{ route('front.walletRecharge') }}">Recharge</a>
                                <a id="send-gift" class="btn btn-Waitlist send-gift active">Send</a>
                                <button class="btn btn-Waitlist send-gift active" id="send-giftBtn" type="button"
                                    style="display:none;" disabled>
                                    <span class="spinner-border spinner-border-sm" role="status"
                                        aria-hidden="true"></span> Loading...
                                </button>
                            @else
                                <a href="{{ route('front.walletRecharge') }}" id="recharge-gift"
                                    class="btn btn-Waitlist recharge-gift active">Recharge</a>
                                <a class="btn btn-Waitlist send-gift ">Send</a>
                            @endif

                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
    
      <!-- Fullscreen Loader -->
<div id="overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.5); z-index: 9999;">
    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
        <div class="spinner-border text-primary" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
</div>
    @endif
@endsection

@section('scripts')
    @if($liveAstrologer)
    @if($stream_method === 'zegocloud')
        <script src="https://unpkg.com/@zegocloud/zego-uikit-prebuilt/zego-uikit-prebuilt.js"></script>
    @endif

    @if($stream_method === 'agora')
        <script src="{{ asset('frontend/agora/AgoraRTC_N-4.20.2.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/agora-rtm-sdk@1.6.0/index.js"></script>
    @endif

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js" crossorigin="anonymous"></script>


    <script>
        var streamMethod = "{{ $stream_method }}";
        var token = "{{ $liveAstrologer->token }}";
        var channelNameRTC = "{{ $liveAstrologer->channelName }}";
        var agoraAppId = "{{ $agoraAppIdValue }}";
        var zegoAppId = "{{ $zegoAppId }}";
        var zegoServerSecret = "{{ $zegoServerSecret }}";
        var RtmToken = "{{ $RtmToken['rtmToken'] ?? '' }}";

        // Rtm Section
        function copyReferralLink(productId, referralLink) {
            navigator.clipboard.writeText(referralLink).then(function() {
                const chatInput = document.getElementById('channelMessage');
                chatInput.value = referralLink;
                // Close the modal
                $('#gift_popup').modal('hide');
            }, function(err) {
                // Error occurred
                console.error("Failed to copy the referral link: ", err);
            });
        }

        // Form Click Event
        $(document).ready(function() {
            if (streamMethod === 'agora') {
                initializeAgoraRTM();
            }
        });

        function initializeAgoraRTM() {
            var accountName = '';
            @if (astroauthcheck())
                accountName = "liveAstrologer_{{ astroauthcheck()['id'] }}";
            @endif

            // RtmClient
            const rTmclient = AgoraRTM.createInstance(agoraAppId, {
                enableLogUpload: false
            });

            // Login
            rTmclient.login({
                uid: accountName,
                token: RtmToken,
            }).then(() => {
                console.log('AgoraRTM client login success. Username: ' + accountName);
                
                // Channel Join
                var channelName = "liveAstrologer_{{ $liveAstrologer->astrologerId }}";
                var channel = rTmclient.createChannel(channelName);

                channel.join().then(() => {
                    console.log('AgoraRTM client channel join success.');
                    $("#send_channel_message").prop("disabled", false);

                    sendMSG('Joined!');

                    function sendMessageHandler() {
                        var singleMessage = $('#channelMessage').val();
                        if (singleMessage.trim() !== '') {
                            sendMSG(singleMessage);
                        }
                    }

                    $("#send_channel_message").click(sendMessageHandler);

                    $('#channelMessage').keypress((e) => {
                        if (e.which === 13) {
                            sendMessageHandler();
                        }
                    });

                    // Event listener for receiving messages
                    channel.on('ChannelMessage', (message, senderId) => {
                        var messageParts = message.text.split('&&');
                        var senderName = messageParts[0];
                        var messageContent = messageParts[1];
                        var imageUrl = messageParts[2] ? messageParts[2] : "{{ asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png') }}";
                        var senderId = messageParts[4];
                        messageContent = messageContent.replace("GIF_MSG::", "");

                        // Construct the HTML for the received message
                        var receivedMessageHtml = `
                            <div class="chatmsg d-flex mb-2" user="${senderId}">
                                <span class="user-profile-pic">
                                    <img src="${imageUrl}" style="width:40px;height:40px; border-radius:50%; margin-right:5px;">
                                </span>
                                <span>
                                    <span class="font-weight-bold d-block">${senderName}</span>
                                    <span class="d-block">${messageContent}</span>
                                </span>
                            </div>
                        `;
                        $("#log").append(receivedMessageHtml);
                    });

                    function sendMSG(singleMessage) {
                        var accountName = '';
                        var imageUrl = '';
                        @if (astroauthcheck())
                            accountName = "{{ astroauthcheck()['name'] }}";
                            @if(astroauthcheck()['profile'])
                                imageUrl = "{{ url('/') }}/{{ astroauthcheck()['profile'] }}";
                            @else
                                imageUrl = "{{ asset('frontend/astrowaycdn/dashaspeaks/web/content/images/user-img-new.png') }}";
                            @endif
                        @endif

                        // Construct the message string with delimiters '&&'
                        var message = accountName + "&&" + singleMessage + "&&" + imageUrl + "&&null&&" + accountName;

                        channel.sendMessage({ text: message }).then(() => {
                            var sentMessageHtml = `
                                <div class="chatmsg d-flex mb-2" user="${accountName}">
                                    <span class="user-profile-pic">
                                        <img src="${imageUrl}" style="width:40px;height:40px; border-radius:50%; margin-right:5px;">
                                    </span>
                                    <span>
                                        <span class="font-weight-bold d-block">${accountName}</span>
                                        <span class="d-block">${singleMessage}</span>
                                    </span>
                                </div>
                            `;
                            $("#log").append(sentMessageHtml);
                            $('#channelMessage').val('');
                        }).catch(error => {
                            toastr.error("Message wasn't sent due to an error: ", error);
                        });
                    }

                    channel.on('MemberJoined', memberId => {
                        channel.getMembers().then((value) => { $("#view-count").text(value.length); });
                    });

                    channel.on('MemberLeft', memberId => {
                        channel.getMembers().then((value) => { $("#view-count").text(value.length); });
                    });

                    channel.getMembers().then((value) => { $("#view-count").text(value.length); });

                }).catch(error => {
                    console.log('AgoraRTM client channel join failed: ', error);
                });
            }).catch(err => {
                console.log('AgoraRTM client login failure: ', err);
            });
        }

        // RTC Section Section
        var client = null;
        var zegoInstance = null;
        var localTracks = { videoTrack: null, audioTrack: null };
        var remoteUsers = {};
        var options = {
            appid: agoraAppId,
            channel: channelNameRTC,
            uid: null,
            token: token,
            role: "host"
        };

        $(document).ready(async function() {
            await join();
        });

        $("#leave").click(function(e) {
            leave();
        })

        async function join() {
            if (streamMethod === 'agora') {
                await joinAgora();
            } else if (streamMethod === 'zegocloud') {
                await joinZego();
            }
        }

        async function leave() {
            if (streamMethod === 'agora') {
                await leaveAgora();
            } else if (streamMethod === 'zegocloud') {
                await leaveZego();
            }
        }

        // --- Agora Implementation ---
        async function joinAgora() {
            client = AgoraRTC.createClient({ mode: "live", codec: "vp8" });
            client.setClientRole(options.role);
            
            client.on("user-published", handleUserPublished);
            client.on("user-joined", handleUserJoined);
            client.on("user-left", handleUserLeft);

            options.uid = await client.join(options.appid, options.channel, options.token);
            
            localTracks.audioTrack = await AgoraRTC.createMicrophoneAudioTrack();
            localTracks.videoTrack = await AgoraRTC.createCameraVideoTrack();

            const player = $(`<div id="player-${options.uid}" class="player d-inline"></div>`);
            $("#remote-playerlists").append(player);
            localTracks.videoTrack.play(`player-${options.uid}`);

            await client.publish(Object.values(localTracks));
            console.log("Agora: Successfully published.");
        }

        async function leaveAgora() {
            for (trackName in localTracks) {
                var track = localTracks[trackName];
                if (track) {
                    track.stop();
                    track.close();
                    localTracks[trackName] = undefined;
                }
            }
            remoteUsers = {};
            $("#remote-playerlists").html("");
            if (client) await client.leave();
            console.log("Agora: Left channel.");
        }

        // --- ZegoCloud Implementation ---
        async function joinZego() {
            try {
                // IMPORTANT: generateKitTokenForTest is for test only. For production, please generate token on your server.
                const kitToken = ZegoUIKitPrebuilt.generateKitTokenForTest(
                    parseInt(zegoAppId),
                    zegoServerSecret,
                    channelNameRTC,
                    "{{ (string)astroauthcheck()['astrologerId'] }}",
                    "{{ $liveAstrologer->name }}"
                );

                zegoInstance = ZegoUIKitPrebuilt.create(kitToken);
                
                zegoInstance.joinRoom({
                    container: document.querySelector("#remote-playerlists"),
                    scenario: {
                        mode: ZegoUIKitPrebuilt.LiveStreaming,
                        config: { role: ZegoUIKitPrebuilt.Host }
                    },
                    showPreJoinView: false,
                    turnOnCameraWhenJoining: true,
                    turnOnMicrophoneWhenJoining: true,
                    onJoinRoom: () => {
                        console.log("ZegoCloud: Joined room successfully");
                    },
                    onLeaveRoom: () => {
                        console.log("ZegoCloud: Left room");
                        if (typeof endLiveSession === 'function') {
                            endLiveSession();
                        }
                    }
                });
            } catch (err) {
                console.error("ZegoCloud Join Error:", err);
                if (typeof toastr !== 'undefined') {
                    toastr.error("Failed to join ZegoCloud: " + err.message);
                }
            }
        }

        async function leaveZego() {
            if (zegoInstance) {
                zegoInstance.destroy();
                zegoInstance = null;
            }
            console.log("ZegoCloud: Destroyed instance.");
        }

        async function subscribe(user, mediaType) {
            const uid = user.uid;
            await client.subscribe(user, mediaType);
            if (mediaType === 'video') {
                const player = $(`<div id="player-${uid}" class="player d-inline"></div>`);
                $("#remote-playerlists").append(player);
                user.videoTrack.play(`player-${uid}`);
            }
            if (mediaType === 'audio') {
                user.audioTrack.play();
            }
        }

        function handleUserPublished(user, mediaType) {
            const id = user.uid;
            remoteUsers[id] = user;
            subscribe(user, mediaType);
        }

        function handleBroadcastEnd() {
            window.location.href = "{{ route('front.getLiveAstro') }}";
        }

        function handleUserJoined(user, mediaType) {
            const id = user.uid;
            remoteUsers[id] = user;
            subscribe(user, mediaType);
        }

        function handleUserLeft(user) {
            const id = user.uid;
            delete remoteUsers[id];
            $(`#player-wrapper-${id}`).remove();
            if (Object.keys(remoteUsers).length === 0) {
                handleBroadcastEnd();
            }
        }
    </script>
    <script>
  $(document).ready(function () {
        var endingSession = false;

       function showLoader() {
            $('#overlay').fadeIn();
        }

        function hideLoader() {
            $('#overlay').fadeOut();
        }

        function endLiveSession() {
            if (endingSession) {
                return;
            }
            endingSession = true;
            showLoader(); // Show loader while processing

            $.ajax({
                url: '{{ route("api.endLiveSession") }}',
                type: 'POST',
                data: {
                    astrologerId: '{{ astroauthcheck()["astrologerId"] }}',
                },
                success: function (response) {
                    toastr.success('Live Session Ended Successfully');
                    window.location.href = "{{ route('front.astrologerindex') }}";
                },
                error: function (xhr, status, error) {
                    console.error(xhr.responseText);
                },
                complete: function () {
                    endingSession = false;
                    hideLoader();
                }
            });
        }

        $('.Endlivesession').click(function (e) {
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure you want to end the live stream?',
                showCancelButton: true,
                confirmButtonColor: '#3085D6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes'
            }).then((result) => {
                if (result.isConfirmed) {
                    endLiveSession();
                }
            });
        });

        $(window).on('beforeunload', function () {
            if (!endingSession) {
                endLiveSession();
            }
        });
    });
    </script>
    @endif
@endsection
