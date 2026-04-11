@extends('frontend.layout.master')
<style>
    /* ── Kundali Matching Master Redesign ── */
    :root {
        --theme-purple: #6f42c1; /* Fallback if not globally defined */
        --theme-purple-dark: #5a32a3;
        --theme-purple-light: #f3f0ff;
        --accent-yellow: #ffbc00;
    }

    .error { color: #dc3545; font-size: 12px; display: none; margin-top: 5px; }
    
    /* Breadcrumb & Hero Header */
    .ib-km-breadcrumb {
        background: var(--theme-purple-dark);
        padding: 12px 0;
    }
    .ib-km-breadcrumb .breadcrumb-item, 
    .ib-km-breadcrumb a,
    .ib-km-breadcrumb .fa-home { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 13px; }
    .ib-km-breadcrumb a:hover { color: #fff; }

    .ib-km-hero {
        /* background: linear-gradient(135deg, var(--theme-purple) 0%, var(--theme-purple-dark) 100%); */
        padding: 60px 0;
        color: #fff;
        text-align: center;
    }
    .ib-km-hero h1 { 
        font-size: 42px; 
        font-weight: 800; 
        margin-bottom: 20px;
        letter-spacing: -0.5px;
    }
    .ib-km-hero p { font-size: 18px; color: #000; max-width: 800px; margin: 0 auto; line-height: 1.6; }

    /* Content Cards */
    .ib-km-card {
        background: #fff;
        border-radius: 20px;
        padding: 40px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        margin-bottom: 30px;
        border: 1px solid #f0f0f0;
    }
    .ib-km-section-title {
        font-size: 28px;
        font-weight: 800;
        color: #222;
        margin-bottom: 25px;
        position: relative;
        padding-bottom: 15px;
    }
    .ib-km-section-title::after {
        content: ''; position: absolute; bottom: 0; left: 0;
        width: 60px; height: 4px; background: var(--theme-purple);
        border-radius: 2px;
    }
    .text-center.ib-km-section-title::after { left: 50%; transform: translateX(-50%); }

    /* Step Cards */
    .ib-step-card {
        text-align: center;
        padding: 30px 20px;
        background: linear-gradient(to bottom, #9f86ceff 0%, #a88fd4ff 10%, #b8a3ddff 20%, #ffffff 100%);
        border-radius: 24px;
        border: 1px solid var(--theme-purple);
        height: 100%;
        transition: all 0.3s ease;
    }
    .ib-step-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(111, 66, 193, 0.1); border-color: var(--theme-purple); }
    .ib-step-icon {
        width: 60px; height: 60px;
        border: 2px solid var(--theme-purple-dark); 
        color: var(--theme-purple);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-weight: 800; font-size: 24px;
        margin: 0 auto 20px;
    }

    /* Benefits List */
    .ib-benefit-item {
        display: flex; gap: 15px; margin-bottom: 20px; align-items: flex-start;
    }
    .ib-benefit-icon {
        background: var(--theme-purple);
        color: #fff;
        min-width: 24px; height: 24px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; margin-top: 4px;
    }

    /* Original Section Preserved (Custom Styling from Snippet) */
    .ib-matching-wrapper { padding: 40px 0; background: transparent; }
    .ib-matching-box { position: relative; max-width: 1000px; margin: 0 auto; }
    .ib-matching-card {
        background: #fff; border: 1px solid var(--theme-purple);
        border-radius: 20px; padding: 50px 30px; position: relative; z-index: 1;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
    }
    .ib-divider {
        position: absolute; left: 50%; top: 80px; bottom: 80px;
        width: 1px; border-left: 2px dashed var(--theme-purple);
        transform: translateX(-50%); display: none;
    }
    @media (min-width: 768px) { .ib-divider { display: block; } }
    .ib-divider-circle {
        display: none;
        /*position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%);*/
        /*width: 60px; height: 60px; background: #fff; border: 2px solid var(--theme-purple);*/
        /*border-radius: 50%; display: flex; align-items: center; justify-content: center;*/
        /*z-index: 2; box-shadow: 0 4px 10px rgba(0,0,0,0.1);*/
    }
    .ib-divider-circle img { display:none; }
    .ib-form-header { margin-bottom: 35px; }
    .ib-boy-heading { color: #5a32a3; }
    .ib-girl-heading { color: #d63384; }
    .ib-input {
        width: 100%; border: 1px solid #e0e0e0; border-radius: 50px;
        padding: 12px 20px; font-size: 14px; transition: all 0.3s; height: 48px;
    }
    .ib-search-btn {
        background: var(--theme-purple); color: #fff; border: none;
        width: 48px; height: 48px; position: absolute; right: 0; top: 0;
        border-radius: 0 50px 50px 0; display: flex; align-items: center; justify-content: center;
    }
    .ib-submit-container { margin-top: 30px; text-align: center; }
    .ib-btn-submit {
        background: var(--theme-purple); color: #fff; border: none;
        padding: 16px 45px; border-radius: 50px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 1px; font-size: 14px;
        box-shadow: 0 10px 20px rgba(111, 66, 193, 0.2); transition: all 0.3s;
    }
    .ib-btn-submit:hover { background: var(--theme-purple-dark); transform: translateY(-2px); box-shadow: 0 12px 25px rgba(111, 66, 193, 0.3); }
    .ib-btn-login {
        background: var(--theme-purple); color: #fff; border: none;
        padding: 16px 45px; border-radius: 50px; font-weight: 700;
        text-transform: uppercase; font-size: 14px;
    }

    /* CTA Banner */
    .ib-km-cta {
        background: linear-gradient(rgba(111, 66, 193, 0.95), rgba(90, 50, 163, 0.95)), url('https://www.transparenttextures.com/patterns/cubes.png');
        padding: 60px 30px; border-radius: 30px; color: #fff; text-align: center; margin-top: 50px;
    }
    .ib-km-cta h2 { font-weight: 800; font-size: 32px; margin-bottom: 15px; }
    .ib-km-cta .btn-chat {
        background: #fff; color: var(--theme-purple); border-radius: 50px; font-weight: 700;
        padding: 12px 40px; margin-top: 20px; border: none; transition: all 0.3s;
    }
    .ib-km-cta .btn-chat:hover { background: var(--accent-yellow); color: #000; transform: scale(1.05); }

    @media (max-width: 768px) {
        .ib-km-hero h1 { font-size: 30px; }
        .ib-km-hero p { font-size: 16px; }
        .ib-matching-card { padding: 40px 15px; }
    }
</style>
@section('content')
    <!-- Breadcrumb -->
    <div class="ib-km-breadcrumb d-none d-md-block">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb m-0 p-0" style="background:transparent;">
                    <li class="breadcrumb-item"><a href="{{ route('front.home') }}"><i class="fa fa-home"></i> Home</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Kundali Matching</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Hero Header -->
    <section class="ib-km-hero">
        <div class="container">
            <h1>Kundali Matching</h1>
            <p>Accurate Gun Milan and Horoscope Compatibility for a Happy & Prosperous Marriage Life.</p>
        </div>
    </section>

    <!-- Introductory Content -->
    <div class="py-5 bg-white">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="ib-km-card">
                        <h2 class="ib-km-section-title">Gun Milan & Horoscope Compatibility</h2>
                        <div class="text-muted" style="line-height: 1.8;">
                            <p>Kundli milan or kundali matching is an important consideration to make when you decide to get married. Kundli matching, also called Gun matching or Horoscope matching is the first step towards marriage when the parents decide to match the kundlis of the girl and the boy to ensure the couple is compatible. The gun milan exercise has been a part of India's culture for 1000s of years now and continues to be so.</p>
                            <p>So, if you too are the lucky one who is planning to get married, the online software on Myastro has been prepared by the top astrologers. The software caters to the free Kundli milan needs and gives you insights into compatibility scores, future prospects, and more.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
                        <div class="col-12 py-5">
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
                                                        <!--<i class="far fa-user ib-input-icon"></i>-->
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
                                                        <!--<i class="far fa-user ib-input-icon"></i>-->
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
                                            @if (authcheck())
                                            <button class="ib-btn-submit" id="kundalimatchloaderbtn" type="button" style="display:none;" disabled>
                                                <span class="spinner-border spinner-border-sm" role="status"></span> Loading...
                                            </button>
                                            <button type="submit" id="showKundalimatchbtn" class="ib-btn-submit">CHECK YOUR COMPATIBILITY</button>
                                            @else
                                            <button type="button" class="ib-btn-login" data-toggle="modal" data-target="#loginSignUp">Login To View</button>
                                            @endif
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

    <!-- How It Works Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="ib-km-section-title text-center">How It Works?</h2>
            <div class="row mt-4">
                @php
                    $steps = [
                        ['id' => '01', 'title' => 'Enter Details', 'desc' => 'Fill names, birth dates, and exact birth times for both partners.'],
                        ['id' => '02', 'title' => 'Algorithmic Matching', 'desc' => 'Our system analyzes Ashtakoots based on established Vedic patterns.'],
                        ['id' => '03', 'title' => 'Gun Milan Score', 'desc' => 'A detailed score out of 36 points is generated instantly.'],
                        ['id' => '04', 'title' => 'Instant Report', 'desc' => 'Receive a comprehensive compatibility report with deep insights.']
                    ];
                @endphp
                @foreach ($steps as $step)
                    <div class="col-md-3 mb-4">
                        <div class="ib-step-card">
                            <div class="ib-step-icon">{{ $step['id'] }}</div>
                            <h4 class="font-weight-bold">{{ $step['title'] }}</h4>
                            <p class="text-muted small mb-0">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="ib-km-section-title">Why Choose Online Matching?</h2>
                    <div class="mt-4">
                        @php
                            $benefits = [
                                'Save Time & Effort: No need to travel to meet experts in person.',
                                'Scientific Algorithms: 100% accurate calculations based on Vedic rules.',
                                'Comprehensive Analysis: Deep dive into all 8 vital compatibility factors.',
                                '24/7 Accessibility: Check your compatibility at your convenience.',
                                'Complete Privacy: Your personal details are safe and encrypted.'
                            ];
                        @endphp
                        @foreach ($benefits as $benefit)
                            <div class="ib-benefit-item">
                                <div class="ib-benefit-icon"><i class="fa fa-check"></i></div>
                                <p class="mb-0">{{ $benefit }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-6">
                    <!-- CTA Banner -->
                    <div class="ib-km-cta">
                        <h2>Ask Our Expert {{ ucfirst($professionTitle) }}s</h2>
                        <p>Have specific doubts about your compatibility? Get a personalized consultation now.</p>
                        <a href="{{ route('front.chatList') }}" class="btn btn-chat shadow-lg mt-3">CONSULT NOW</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://maps.googleapis.com/maps/api/js?key={{ $apikey['value'] }}&libraries=places">
</script>

<script>

    // var autocomplete;

    function initializeAutocomplete(inputId, latitudeId, longitudeId) {
        var input = document.getElementById(inputId);
        var latitude = document.getElementById(latitudeId);
        var longitude = document.getElementById(longitudeId);

        const autocomplete = new google.maps.places.Autocomplete(input);
        

        autocomplete.addListener('place_changed', function(event) {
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
    initializeAutocomplete('boyaddress', 'boylatitude', 'boylongitude');
    initializeAutocomplete('girladdress', 'girllatitude', 'girllongitude');
</script>


<script>
   $(document).ready(function() {
    $('#showKundalimatchbtn').click(function(e) {

        var birthTimeInputBoy = document.getElementById("birthTimeBoy");
        var dontKnowTimeRadioBoy = document.getElementById("dontKnowTimeBoy");
        const birthTimeErrorBoy = document.getElementById('birthTimeErrorBoy');

        
        var birthTimeInputGirl = document.getElementById("birthTimeGirl");
        var dontKnowTimeRadioGirl = document.getElementById("dontKnowTimeGirl");
        const birthTimeErrorGirl = document.getElementById('birthTimeErrorGirl');

        if (!birthTimeInputBoy.value && !dontKnowTimeRadioBoy.checked) {
            birthTimeErrorBoy.style.display = 'block';
            birthTimeInputBoy.style.borderColor = 'red';
            e.preventDefault(); // Prevent form submission
            return;
        } else {
            birthTimeErrorBoy.style.display = 'none';
            birthTimeInputBoy.style.borderColor = '';
        }

        if (!birthTimeInputGirl.value && !dontKnowTimeRadioGirl.checked) {
            birthTimeErrorGirl.style.display = 'block';
                birthTimeInputGirl.style.borderColor = 'red';
                e.preventDefault(); // Prevent form submission
                return;
            } else {
                birthTimeErrorGirl.style.display = 'none';
                birthTimeInputGirl.style.borderColor = '';
        }

        e.preventDefault();

        // var place = autocomplete.getPlace();
        // if (!place || !place.geometry) {
        //     alert("Please select a birthplace from the dropdown.");
        //     return; // Stop further execution
        // }

         var form = document.getElementById('kundalimatchForm');
         if (form.checkValidity() === false) {
             form.reportValidity();
             return; 
         }

        $('#showKundalimatchbtn').hide();
        $('#kundalimatchloaderbtn').show();

        @php
            use Symfony\Component\HttpFoundation\Session\Session;
            $session = new Session();
            $token = $session->get('token');
        @endphp
        var formData = $('#kundalimatchForm').serialize();
        // console.log(formData);

        $.ajax({
            url: "{{ route('api.addKundali', ['token' => $token]) }}",
            type: 'POST',
            data: formData,
            success: function(response) {
                toastr.success('Form Submitted Successfully');
                $('#showKundalimatchbtn').show();
                $('#kundalimatchloaderbtn').hide();

                var maleKundliId = response.recordList[0].id;
                var femaleKundliId = response.recordList[1].id;

                var url = "{{ route('front.kundaliMatchReport') }}?male_kundli_id=" + maleKundliId + "&female_kundli_id=" + femaleKundliId;
                window.location.href = url;
            },

            error: function(xhr, status, error) {
                 try {
                    var response = JSON.parse(xhr.responseText);
                    console.log(response);
                    // Check if the error is related to authorization
                    if (xhr.status === 401) {
                        toastr.error(response.error || "Unauthorized access. Please log in.");
                    } else {
                        toastr.error(response.message || "An unexpected error occurred. Please try again later or select location from dropdown.");
                    }
                } catch (e) {
                    toastr.error("An unexpected error occurred. Please try again later or select location from dropdown.");
                }
                
                
                
                // try {
                //     var response = JSON.parse(xhr.responseText);
                //     toastr.error(response.message);
                // } catch (e) {
                //     toastr.error("An unexpected error occurred. Please try again later.");
                // }
                $('#showKundalimatchbtn').show();
                $('#kundalimatchloaderbtn').hide();
            }
        });
    });
});


</script>

<script>
    $(document).ready(function() {
        // Save form data when clicking the login button
        $('.ib-btn-login').on('click', function() {
            var formData = {};
            $('#kundalimatchForm').find(':input').each(function() {
                if (this.name) {
                    if (this.type === 'checkbox') {
                        formData[this.name] = this.checked;
                    } else {
                        formData[this.name] = $(this).val();
                    }
                }
            });
            localStorage.setItem('pending_kundali_match_page_form', JSON.stringify(formData));
        });

        // Restore and submit if data exists and user is logged in
        @if(authcheck())
            var savedData = localStorage.getItem('pending_kundali_match_page_form');
            if (savedData) {
                var data = JSON.parse(savedData);
                localStorage.removeItem('pending_kundali_match_page_form');
                
                Object.keys(data).forEach(function(key) {
                    var element = $('#kundalimatchForm').find('[name="' + key + '"]');
                    if (element.length) {
                        if (element.attr('type') === 'checkbox') {
                            element.prop('checked', data[key]);
                        } else {
                            element.val(data[key]);
                        }
                        element.trigger('change');
                    }
                });
                
                // Small delay to ensure any dependent scripts (like Google Places) are ready
                setTimeout(function() {
                    $('#showKundalimatchbtn').click();
                }, 500);
            }
        @endif
    });
</script>

@endsection
