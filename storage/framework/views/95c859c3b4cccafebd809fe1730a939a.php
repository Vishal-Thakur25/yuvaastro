<?php $__env->startSection('content'); ?>
<?php
     $countries = DB::table('countries')
    ->orderByRaw("CASE WHEN phonecode = 91 THEN 0 ELSE 1 END")
    ->get();
?>
    <style>
        .my-account-page {
            min-height: 100vh;
            background:
                radial-gradient(circle at top right, rgba(90, 50, 163, 0.14), transparent 24%),
                linear-gradient(180deg, #f7f3ff 0%, #ffffff 42%);
            padding-bottom: 3rem;
        }

        .my-account-page .astroway-breadcrumb {
            box-shadow: 0 10px 24px rgba(90, 50, 163, 0.18);
        }

        .my-account-page .account-shell {
            padding-top: 1.5rem;
        }

        .my-account-page .account-header {
            margin-bottom: 1.4rem;
        }

        .my-account-page .account-header h1 {
            color: var(--theme-purple-dark);
            font-size: 2rem;
            line-height: 1.15;
            margin-bottom: 0.45rem;
        }

        .my-account-page .account-header p {
            color: #6d6878;
            max-width: 720px;
        }

        .my-account-page .account-tab-label {
            display: inline-flex;
            align-items: center;
            padding: 0.9rem 1.2rem;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #7445b6 100%);
            color: #fff !important;
            font-weight: 700;
            letter-spacing: 0.01em;
            box-shadow: 0 12px 24px rgba(90, 50, 163, 0.18);
            border: 0 !important;
        }

        .my-account-page .account-form-card,
        .my-account-page .account-info-card {
            background: #fff;
            border: 1px solid rgba(90, 50, 163, 0.1);
            border-radius: 28px;
            box-shadow: 0 16px 34px rgba(30, 12, 56, 0.08);
        }

        .my-account-page .account-form-card {
            padding: 1.75rem;
        }

        .my-account-page #frmUpdateProfile .container {
            max-width: 100%;
            padding-left: 0;
            padding-right: 0;
        }

        .my-account-page #frmUpdateProfile .row {
            margin-left: -10px;
            margin-right: -10px;
        }

        .my-account-page #frmUpdateProfile .row > [class*="col-"] {
            padding-left: 10px;
            padding-right: 10px;
            margin-bottom: 0.5rem;
        }

        .my-account-page .form-label {
            color: #4f455d;
            font-weight: 700;
            margin-bottom: 0.45rem;
        }

        .my-account-page .form-control,
        .my-account-page select.form-control {
            min-height: 48px;
            border-radius: 14px;
            border: 1px solid rgba(90, 50, 163, 0.14);
            box-shadow: none;
        }

        .my-account-page .form-control:focus,
        .my-account-page select.form-control:focus {
            border-color: rgba(90, 50, 163, 0.45);
            box-shadow: 0 0 0 4px rgba(90, 50, 163, 0.08);
        }

        .my-account-page .input-group {
            flex-wrap: nowrap;
        }

        .my-account-page #countryCode1 {
            max-width: 108px !important;
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .my-account-page #ContactMobile {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .my-account-page .profile-preview {
            width: 88px;
            height: 88px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid rgba(255, 255, 255, 0.96);
            box-shadow: 0 10px 24px rgba(90, 50, 163, 0.16);
            margin-top: 0.9rem;
        }

        .my-account-page .account-submit-row {
            margin-top: 0.5rem;
        }

        .my-account-page #btnSave {
            min-height: 50px;
            border-radius: 16px;
            padding: 0 1.5rem;
            background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #7445b6 100%);
            color: #fff;
            font-weight: 800;
            border: 0;
            box-shadow: 0 14px 28px rgba(90, 50, 163, 0.22);
        }

        .my-account-page .account-info-card {
            padding: 1.5rem;
            height: 100%;
        }

        .my-account-page .account-info-card .card-title,
        .my-account-page .account-info-card .font-weight-bold {
            color: var(--theme-purple-dark);
        }

        .my-account-page .account-info-card p {
            color: #5f586a;
            line-height: 1.6;
        }

        .my-account-page .account-info-card .input-group-text {
            background: linear-gradient(135deg, var(--theme-purple-dark) 0%, #7445b6 100%);
            border-color: transparent !important;
            color: #fff;
            cursor: pointer;
        }

        .my-account-page .account-info-card .input-group-text svg path {
            fill: currentColor;
        }

        @media (max-width: 767px) {
            .my-account-page .account-shell {
                padding-top: 1rem;
            }

            .my-account-page .account-header h1 {
                font-size: 1.6rem;
            }

            .my-account-page .account-form-card,
            .my-account-page .account-info-card {
                border-radius: 20px;
            }

            .my-account-page .account-form-card {
                padding: 1.1rem;
            }
        }
    </style>
    <div class="my-account-page">
    <!-- <div class="pt-1 pb-1 bg-red d-none d-md-block astroway-breadcrumb">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">
                    <span style="text-transform: capitalize; ">
                        <span class="text-white breadcrumbs">
                            <a href="<?php echo e(route('front.home')); ?>" style="color:white;text-decoration:none">
                                <i class="fa fa-home font-18"></i>
                            </a>
                            <i class="fa fa-chevron-right"></i> <a href="<?php echo e(route('front.getLiveAstro')); ?>"
                                style="color:white;text-decoration:none">My Account</a>
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div> -->


    <div class="container-fluid container-xl mt-3 email-prefrences account-shell" data-select2-id="select2-data-9-7lve">
        <div class="inpage" data-select2-id="select2-data-8-zrys">
            <div class="tab-content py-3" data-select2-id="select2-data-7-dgci">
                <div data-select2-id="select2-data-6-lle8">
                    <div class="text-left account-header">
                        <h1 class="h2 font-weight-bold colorblack">My Account</h1>

                        


                        <p>
                            View and update your profile, change password in your Astroway account.
                        </p>
                    </div>

                    <div class="form-group  mb-o mt-0 mt-lg-4 p-0">
                        <!-- <div class="d-flex flex-nowrap">
                            <a
                                class="text-decoration-none colorbrown weight500 mb-4 mt-1 py-2 py-sm-3 px-2 px-sm-3 d-inline-block border-bottom borderbrown account-tab-label">
                                Update Profile</a>

                        </div> -->

                        <div class="account-form-card">
                        <form id="frmUpdateProfile" enctype="multipart/form-data">
                            <?php echo csrf_field(); ?>
                            <div class="container" data-select2-id="select2-data-5-q5pn">

                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <div class="form-group">
                                            <label class="pb-1 pb-md-0 form-label">Name <b class="req">*</b></label>
                                            <input autocomplete="off" class="form-control inputtext" data-val="true"
                                                id="FirstName" maxlength="30" name="name" placeholder="Enter First Name"
                                                type="text" value="<?php echo e($getuserdetails['userDetails']['name']); ?>"
                                                pattern="^[a-zA-Z\s]{2,50}$"
                                                title="Name should contain only letters and be between 2 and 30 characters long."
                                                required oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')">

                                            <span class="field-validation-valid text-danger" data-valmsg-for="FirstName"
                                                data-valmsg-replace="true"></span>
                                        </div>


                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <div class="form-group">
                                            <label class="pb-1 pb-md-0 form-label">Email <b class="req">*</b></label>
                                            <input autocomplete="off" class="form-control inputtext" id="EmailAddress"
                                                maxlength="50" name="email" placeholder="Enter Email" type="email"
                                                value="<?php echo e($getuserdetails['userDetails']['email']); ?>" required>

                                        </div>
                                    </div>



                                </div>
                                <div class="row">

                                    <div class="col-sm-6 col-12">
                                        <!--<div class="form-group">-->
                                        <label class="pb-1 pb-md-0 form-label">Mobile <b class="req">*</b></label>
                                        <div class="input-group">
                                                <!-- Country Code Dropdown -->
                                                <div class="input-group">
                                                    <!-- Country Code Dropdown -->
                                                    <select class="form-control select2 rounded-left" id="countryCode1" name="countryCode" style="max-width: 100px;">
                                                        <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $country): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <option data-country="in" value="<?php echo e($getuserdetails['userDetails']['countryCode'] ?? $country->phonecode); ?>" data-ucname="India">
                                                                +<?php echo e($country->phonecode); ?> <?php echo e($country->iso); ?>

                                                            </option>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </select>
                                                    
                                                    <!-- Mobile Number Input -->
                                                    <input autocomplete="off" class="form-control rounded-right" id="ContactMobile" name="contactNo" type="tel" 
                                                           value="<?php echo e($getuserdetails['userDetails']['contactNo']); ?>" pattern="\d{10}" inputmode="numeric" 
                                                           title="Phone number should contain only numbers." required maxlength="10" 
                                                           oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                                </div>
                                                <span class="field-validation-valid text-danger" data-valmsg-for="ContactMobile" data-valmsg-replace="true"></span>
                                        </div>
                                        <!--</div>-->
                                    </div>


                                    <div class="col-sm-6 col-12">
                                        <div class="form-group">
                                            <label class="pb-1 pb-md-0 form-label">Gender<b class="req">*</b></label>
                                            <select class="form-control" data-val="true" id="Gender" name="gender"
                                                required>
                                                <option value=""
                                                    <?php echo e($getuserdetails['userDetails']['gender'] == 0 ? 'selected' : ''); ?>>
                                                    --Select--</option>
                                                <option value="Male"
                                                    <?php echo e($getuserdetails['userDetails']['gender'] == 'Male' ? 'selected' : ''); ?>>
                                                    Male</option>
                                                <option value="Female"
                                                    <?php echo e($getuserdetails['userDetails']['gender'] == 'Female' ? 'selected' : ''); ?>>
                                                    Female</option>
                                                <option value="Other"
                                                    <?php echo e($getuserdetails['userDetails']['gender'] == 'Other' ? 'selected' : ''); ?>>
                                                    Other</option>
                                            </select>
                                            <span class="field-validation-valid text-danger" data-valmsg-for="Gender"
                                                data-valmsg-replace="true"></span>
                                        </div>
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <label class="pb-1 pb-md-0 form-label">Birth Date<b class="req">*</b></label>
                                        <input type="date" name="birthDate" class="form-control"
                                            value="<?php echo e(date('Y-m-d', strtotime($getuserdetails['userDetails']['birthDate']))); ?>" required>
                                        <span class="field-validation-valid text-danger" data-valmsg-for="POB"
                                            data-valmsg-replace="true"></span>
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <div class="form-group">
                                            <label class="pb-1 pb-md-0 form-label">Birth Time</label>

                                            <div class="md-form md-outline input-with-post-icon timepicker position-relative"
                                                default="now">
                                                <input type="time" name="birthTime" class="form-control"
                                                    value="<?php echo e($getuserdetails['userDetails']['birthTime']); ?>">
                                                <span class="field-validation-valid text-danger" data-valmsg-for="POB"
                                                    data-valmsg-replace="true"></span>

                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <div class="form-group">
                                            <label class="pb-1 pb-md-0 form-label">Place Of Birth<b class="req">*</b></label>
                                            <input autocomplete="off" name="birthPlace"
                                                class="form-control inputtext ui-autocomplete-input" id="address"
                                                placeholder="Enter Place Of Birth" type="text"
                                                value="<?php echo e($getuserdetails['userDetails']['birthPlace']); ?>" required>
                                            <span class="field-validation-valid text-danger" data-valmsg-for="POB"
                                                data-valmsg-replace="true"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <div class="form-group">
                                            <label class="pb-1 pb-md-0 form-label">Current Address</label>
                                            <input class="form-control inputtext" id="CurrentAddress"
                                                value="<?php echo e($getuserdetails['userDetails']['addressLine1']); ?>"
                                                maxlength="300" name="addressLine1" placeholder="Enter Current Address"
                                                type="text" value="">
                                            <span class="field-validation-valid text-danger"
                                                data-valmsg-for="CurrentAddress" data-valmsg-replace="true"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <div class="form-group">
                                            <label class="pb-1 pb-md-0 form-label">Location (City/State/Country)</label>
                                            <input autocomplete="off" class="form-control inputtext ui-autocomplete-input"
                                                id="CurrentPlace" name="location" placeholder="Enter Current City"
                                                type="text" value="<?php echo e($getuserdetails['userDetails']['location']); ?>">
                                            <span class="field-validation-valid text-danger"
                                                data-valmsg-for="CurrentPlace" data-valmsg-replace="true"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-12">
                                        <div class="form-group">
                                            <label class="pb-1 pb-md-0 form-label">Pin Code</label>
                                            <input autocomplete="off" class="form-control inputtext" id="PinCode"
                                                name="pincode" pattern="\d{6}" inputmode="numeric"
                                                title="Pincode should be a 6 digit number." required
                                                oninput="this.value = this.value.replace(/[^0-9]/g, '')" maxlength="6"
                                                placeholder="Enter Pin Code" type="tel"
                                                value="<?php echo e($getuserdetails['userDetails']['pincode']); ?>">
                                            <span class="field-validation-valid text-danger" data-valmsg-for="PinCode"
                                                data-valmsg-replace="true"></span>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-6 col-12">
                                        <div class="form-group">
                                            <label class="pb-1 pb-md-0 form-label">Profile </label>
                                            <input class="form-control" id="profilepic" name="profilepic"
                                                style="height:44px;" type="file" value="" accept="image/*">
                                            <span class="field-validation-valid text-danger" data-valmsg-for="FirstName"
                                                data-valmsg-replace="true"></span>
                                            <?php if($getuserdetails['userDetails']['profile']): ?>
                                            <img class="profile-preview" src="<?php echo e(Str::startsWith($getuserdetails['userDetails']['profile'], ['http://','https://']) ? $getuserdetails['userDetails']['profile'] : '/' . $getuserdetails['userDetails']['profile']); ?>" onerror="this.onerror=null;this.src='/build/assets/images/person.png';" alt="Customer image" onclick="openImage('<?php echo e($getuserdetails['userDetails']['profile']); ?>')" />
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>

                                <div class="row account-submit-row">
                                    <div class="col-sm-12 col-12 text-center pt-2">
                                        <div class="form-group text-right">
                                            <input type="button" id="btnSave" value="Update Profile"
                                                class="btn btn-chat font-weight-semi">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="card account-info-card">
                                <div class="card-body p-0">
                                    <div class="card-title">
                                        <b> Share Link</b>
                                    </div>
                                    <p class="font-16 mb-5">
                                        Invite your friends by simply copying &amp; sharing the referral link and earn
                                        referral bonus for you as well as your friends.
                                    </p>
                                    <p>
                                    </p>
                                    <div class="input-group">
                                        <input class="form-control" type="url" readonly="" id="referralLink"
                                            value="<?php echo e(env('APP_URL') . '?ref=' . $getuserdetails['userDetails']['referral_token']); ?>">
                                        <div class="input-group-append" >
                                            <span class="input-group-text" style="border: 1px solid #495057" onclick="copyToClipboard('referralLink')"
                                                style="cursor: pointer">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="24"
                                                    viewBox="0 0 21 26">
                                                    <path id="Icon_material-content-copy"
                                                        data-name="Icon material-content-copy"
                                                        d="M8.526,1.5H21.789A2.3,2.3,0,0,1,24,3.864V20.409H21.789V3.864H8.526ZM5.211,6.227H17.368a2.3,2.3,0,0,1,2.211,2.364V25.136A2.3,2.3,0,0,1,17.368,27.5H5.211A2.3,2.3,0,0,1,3,25.136V8.591A2.3,2.3,0,0,1,5.211,6.227Zm0,18.909H17.368V8.591H5.211Z"
                                                        transform="translate(-3 -1.5)"></path>
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                    <p></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="card account-info-card">
                                <div class="card-body p-0">
                                    <div class="card-title">
                                        <p class="font-weight-bold">How It Works :</p>
                                    </div>
                                    <p>Your friend must sign up on <?php echo e($appname); ?> using your referral code.</p>
                                    <p>Your friend must be a first time user of <?php echo e($appname); ?></p>
                                    <p>You will get <?php echo e($currency->value); ?><?php echo e($referral_settings->amount); ?> when your
                                        friend sign up on <?php echo e($appname); ?> using your referral code.</p>
                                </div>
                            </div>
                        </div>
                    </div>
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
        // $(document).ready(function() {
        //     $('.select2').select2({
        //         width: '100%' // Ensure Select2 dropdown takes full width of the parent
        //     });
        // });
    function initializeAutocomplete(inputId) {
        var input = document.getElementById(inputId);
        var autocomplete = new google.maps.places.Autocomplete(input);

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
    initializeAutocomplete('address');
    initializeAutocomplete('CurrentAddress');

</script>
        <script>
            function isNumberKey(evt) {
                var e = event || evt;
                var CharCode = e.which || e.keyCode;
                if (CharCode == 13) {
                    $("#btnVerify").click();
                    return false;
                }
                if (CharCode > 31 && (CharCode < 48 || CharCode > 57))
                    return false;
            }
        </script>
        <script>
            $(document).ready(function() {
                $('#btnSave').click(function(e) {
                    var form = document.getElementById('frmUpdateProfile');
                    if (form.checkValidity() === false) {
                        form.reportValidity();
                        return;
                    }
                    e.preventDefault();

                    <?php
                        $id = authcheck()['id'];
                    ?>
                    var formData = new FormData($('#frmUpdateProfile')[0]);
                    formData.append('profilepic', $('#profilepic')[0].files[0]);

                    $.ajax({
                        url: '<?php echo e(route('user.update', ['id' => $id])); ?>',
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            toastr.success('Profile Updated Successfully');
                            setTimeout(function() {
                                window.location.reload();
                            }, 2000);
                        },
                        error: function(xhr, status, error) {
                            const response = typeof xhr.responseJSON === 'object' ? xhr.responseJSON : JSON.parse(xhr.responseText);
                            $.each(response.error, function(key, value) {
                                // Check if the value is an array (multiple errors per field)
                                if (Array.isArray(value)) {
                                    // Display all error messages for this field
                                    $.each(value, function(i, errorMsg) {
                                        toastr.error(errorMsg);
                                    });
                                } else {
                                    // Single error message for this field
                                    toastr.error(value);
                                }
                            });
                            // toastr.error(xhr.responseText);
                        }
                    });
                });
            });
        </script>
        <script>
            function confirmDelete(event) {
                event.preventDefault(); // Prevent the default link behavior

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Redirect to the delete account route
                        window.location.href = "<?php echo e(route('front.deleteAccount')); ?>";
                    }
                });
            }

            function copyToClipboard(elementId) {
                const input = document.getElementById(elementId);
                navigator.clipboard.writeText(input.value).then(() => {
                    toastr.success('Copied Successfully');
                }).catch(err => {
                    console.error('Could not copy text: ', err);
                });
            }
        </script>
    <?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/my-account.blade.php ENDPATH**/ ?>