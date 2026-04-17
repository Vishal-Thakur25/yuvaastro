<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<?php $__env->startSection('content'); ?>

<style>
    :root {
        --theme-purple-dark: #2a1c40;
        --theme-purple: #2a1c40;
        --theme-purple-light: #4c3575;
        --theme-gold: #ffc107;
        --bg-light: #f8f9fa;
        --border-color: #e9ecef;
    }

    .step { display: none; }
    .step.active { display: block; animation: fadeIn 0.4s ease-out; }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .profile-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
    }

    .step-header {
        border-bottom: 2px solid var(--bg-light);
        margin-bottom: 25px;
        padding-bottom: 15px;
    }

    .step-header h2 {
        color: var(--theme-purple);
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .form-control {
        border-radius: 10px;
        padding: 12px 15px;
        border: 1px solid #ced4da;
        font-size: 14px;
        transition: all 0.2s;
    }

    .form-control:focus {
        border-color: var(--theme-purple-light);
        box-shadow: 0 0 0 0.2rem rgba(42, 28, 64, 0.15);
    }

    label {
        font-weight: 600;
        color: #495057;
        font-size: 13px;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .input-group-text {
        border-radius: 10px 0 0 10px;
        background-color: var(--bg-light);
    }

    .btn-chat {
        background: var(--theme-purple);
        color: white;
        border-radius: 12px;
        transition: all 0.3s;
        border: none;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .btn-chat:hover {
        background: var(--theme-purple-light);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(42, 28, 64, 0.2);
    }

    .btn-outline-purple {
        border: 2px solid var(--theme-purple);
        color: var(--theme-purple);
        border-radius: 12px;
        background: transparent;
    }

    /* Progress Tracker */
    .steps-tracker {
        display: flex;
        justify-content: space-between;
        margin-bottom: 40px;
        position: relative;
    }

    .steps-tracker::before {
        content: '';
        position: absolute;
        top: 15px;
        left: 0;
        width: 100%;
        height: 2px;
        background: var(--border-color);
        z-index: 1;
    }

    .tracker-item {
        position: relative;
        z-index: 2;
        text-align: center;
        flex: 1;
    }

    .tracker-circle {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid var(--border-color);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 8px;
        font-weight: bold;
        color: #adb5bd;
        transition: all 0.3s;
    }

    .tracker-item.active .tracker-circle {
        background: var(--theme-purple);
        border-color: var(--theme-purple);
        color: #fff;
    }

    .tracker-item.completed .tracker-circle {
        background: #28a745;
        border-color: #28a745;
        color: #fff;
    }

    .tracker-label {
        font-size: 11px;
        font-weight: 600;
        color: #adb5bd;
        text-transform: uppercase;
    }

    .tracker-item.active .tracker-label {
        color: var(--theme-purple);
    }

    .info-card {
        background: linear-gradient(135deg, var(--theme-purple) 0%, #4c3575 100%);
        color: white;
        border-radius: 20px;
        padding: 30px;
    }

    .verified-badge {
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s;
    }

    .verified-badge:hover {
        background: rgba(255,255,255,0.2);
    }
</style>
<div class="pt-1 pb-1 bg-red d-none d-md-block astroway-breadcrumb">
    <div class="container">
        <div class="row afterLoginDisplay">
            <div class="col-md-12 d-flex align-items-center">

                <span style="text-transform: capitalize; ">
                    <span class="text-white breadcrumbs">
                        <a href="<?php echo e(route('front.home')); ?>" style="color:white;text-decoration:none">
                            <i class="fa fa-home font-18"></i>
                        </a>
                        <i class="fa fa-chevron-right"></i> <span class="breadcrumbtext"><?php echo e(ucfirst($professionTitle)); ?> Profile Update</span>
                    </span>
                </span>

            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    <div class="row pt-3 pb-lg-5">
        <div class="col-lg-8 mx-auto">
            <!-- Progress Tracker -->
            <div class="steps-tracker mb-5">
                <div class="tracker-item active" id="track-step1">
                    <div class="tracker-circle">1</div>
                    <div class="tracker-label">Personal</div>
                </div>
                <div class="tracker-item" id="track-step2">
                    <div class="tracker-circle">2</div>
                    <div class="tracker-label">Skills</div>
                </div>
                <div class="tracker-item" id="track-step3">
                    <div class="tracker-circle">3</div>
                    <div class="tracker-label">Verification</div>
                </div>
                <div class="tracker-item" id="track-step4">
                    <div class="tracker-circle">4</div>
                    <div class="tracker-label">Bank</div>
                </div>
            </div>

            <div class="col-12 p-0">
                <form action="<?php echo e(route('front.updateAstrologer')); ?>" method="POST" enctype="multipart/form-data" id="profileUpdateForm">
                    <?php echo csrf_field(); ?>
                    <!-- Step 1 -->
                    <input type="hidden" name="userId" value="<?php echo e($getAstrologer['recordList']['0']['userId']); ?>">
                    <input type="hidden" name="id" value="<?php echo e($getAstrologer['recordList']['0']['id']); ?>">
                    <div id="step1" class="profile-card p-4 step active">
                        <div class="step-header">
                            <h2>Personal Details</h2>
                            <p class="text-muted small">Update your basic information and profile picture.</p>
                        </div>
                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label for="name">Name<span class="color-red font-weight-bold">*</span></label>
                                <input type="text" id="name" value="<?php echo e($getAstrologer['recordList']['0']['name']); ?>"
                                    name="name" class="form-control rounded" required>

                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email">Email Address<span
                                        class="color-red font-weight-bold">*</span></label>
                                <input type="email" id="email" value="<?php echo e($getAstrologer['recordList']['0']['email']); ?>"
                                    name="email" class="form-control rounded" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="contactNo">Phone No<span class="color-red font-weight-bold">*</span></label>
                                <div class="input-group">
                                    <input type="text" id="countryCode1" value="<?php echo e($user->countryCode); ?>"
                                        name="countryCode" class="form-control rounded-left" style="max-width: 60px;" required>
                                    <input type="number" value="<?php echo e($getAstrologer['recordList']['0']['contactNo']); ?>"
                                        id="contactNo" name="contactNo" class="form-control rounded-right" oninput="enforceMaxLength(this, 10)" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="whatsappNo">Whatsapp No<span class="color-red font-weight-bold">*</span></label>
                                <div class="input-group">

                                    <input type="text" value="<?php echo e($getAstrologer['recordList']['0']['whatsappNo']); ?>" id="whatsappNo" name="whatsappNo" class="form-control rounded-right"
                                        pattern="\d{10}"
                                        inputmode="numeric" title="Whatsapp number should contain only numbers." oninput="enforceMaxLength(this, 10)" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="country">Country<span class="color-red font-weight-bold">*</span></label>
                                <select class="form-control  " required name="country" id="country" <?php echo e(!empty($getAstrologer['recordList'][0]['country']) ? 'disabled' : ''); ?>>
                                    <option>Select Country</option>
                                    <?php $__currentLoopData = $country; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $countryName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($countryName->nicename); ?>" <?php echo e(($getAstrologer['recordList']['0']['country'] ==$countryName->nicename) ? 'selected' : ''); ?>><?php echo e($countryName->nicename); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="profileImage">Profile<span
                                        class="color-red font-weight-bold">*</span></label>
                                <input type="file" class="form-control" id="profileImage" name="profileImage"
                                    style="height: 44px">

                                <?php if($getAstrologer['recordList'][0]['profileImage']): ?>
                                <div id="imagePreviewContainer" class="mt-2">
                                    <img id="imagePreview" src="<?php echo e(full_asset_path($getAstrologer['recordList'][0]['profileImage'])); ?>"
                                        alt="Current Profile Image" style="width:90px;height:90px">
                                    <input type="hidden" id="oldProfileImage" name="oldProfileImage" value="<?php echo e($getAstrologer['recordList'][0]['profileImage'] ?? ''); ?>">
                                </div>
                                <?php else: ?>
                                <div id="imagePreviewContainer" class="mt-2" style="display: none;">
                                    <img id="imagePreview" src="#" alt="Profile Image Preview"
                                        style="width:90px;height:90px">
                                </div>
                                <?php endif; ?>
                            </div>


                            <?php $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $document): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                            $inputName = Str::snake($document->name);
                            $existingImage = $getAstrologer['recordList'][0][$inputName] ?? null;
                            ?>

                            <div class="col-md-6 mb-3">
                                <label for="<?php echo e($inputName); ?>"><?php echo e($document->name); ?></label>
                                <input type="file" class="form-control" id="<?php echo e($inputName); ?>" name="<?php echo e($inputName); ?>" style="height: 44px" accept="image/*">

                                <?php if($existingImage): ?>
                                <div id="previewContainer_<?php echo e($inputName); ?>" class="mt-2">
                                    <img src="<?php echo e(full_asset_path($existingImage)); ?>" alt="<?php echo e($document->name); ?> Image" style="width:90px;height:90px">
                                    <input type="hidden" name="old_<?php echo e($inputName); ?>" value="<?php echo e($existingImage); ?>">
                                </div>
                                <?php else: ?>
                                <div id="previewContainer_<?php echo e($inputName); ?>" class="mt-2" style="display: none;">
                                    <img id="preview_<?php echo e($inputName); ?>" src="#" alt="<?php echo e($document->name); ?> Preview" style="width:90px;height:90px">
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <?php if(!empty($getAstrologer['recordList'][0]['coupon_code'])): ?>
                            <div class="col-md-6 mb-4">
                                <label for="coupon_code" class="text-success">Referral Coupon</label>
                                <div class="input-group">
                                    <input type="text" value="<?php echo e($getAstrologer['recordList'][0]['coupon_code']); ?>" id="coupon_code" class="form-control bg-light font-weight-bold" readonly style="border: 2px dashed #28a745;">
                                    <div class="input-group-append">
                                        <span class="input-group-text bg-success text-white">10% OFF</span>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-12 text-center mt-4">
                            <button type="button" class="btn btn-chat px-5 py-3" onclick="nextStep('step1', 'step2')">Continue to Skills</button>
                        </div>
                    </div>
                    <!-- Step 2 -->
                    <div id="step2" class="profile-card p-4 step">
                        <div class="step-header">
                            <h2>Skill Details</h2>
                            <p class="text-muted small">Let us know about your expertise and primary skills.</p>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="gender">Gender<span class="color-red font-weight-bold">*</span></label>
                                <select class="form-control" name="gender" id="gender" disabled>
                                    <option value="Male" <?php echo e($getAstrologer['recordList'][0]['gender'] === 'Male' ? 'selected' : ''); ?>>Male</option>
                                    <option value="Female" <?php echo e($getAstrologer['recordList'][0]['gender'] === 'Female' ? 'selected' : ''); ?>>Female</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="birthDate">Birth Date<span
                                        class="color-red font-weight-bold">*</span></label>
                                <input type="date"
                                    value="<?php echo e(date('Y-m-d', strtotime($getAstrologer['recordList'][0]['birthDate']))); ?>"
                                    name="birthDate" id="birthDate" class="form-control rounded border-pink " required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="aadharNo">Aadhar No<span class="color-red font-weight-bold">*</span></label>
                                <div class="input-group">

                                    <input type="text" value="<?php echo e($getAstrologer['recordList']['0']['aadharNo']); ?>" id="aadharNo" name="aadharNo" class="form-control rounded-right"
                                       
                                        inputmode="numeric" title="Aadhar number should contain only numbers."
                                        oninput="enforceMaxLength(this, 12)" required>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="pancardNo">Pan No<span class="color-red font-weight-bold">*</span></label>
                                <div class="input-group">

                                    <input type="text" value="<?php echo e($getAstrologer['recordList']['0']['pancardNo']); ?>" id="pancardNo" name="pancardNo" maxlength="10" class="form-control rounded-right"
                                        oninput="enforceMaxLength(this, 10)"
                                        required>
                                </div>
                            </div>


                            <div class="col-md-6 mb-3">
                                <label for="astrologerCategoryId">Category<span
                                        class="color-red font-weight-bold">*</span></label>
                                <select class="form-control select2" name="astrologerCategoryId[]"
                                    id="astrologerCategoryId" multiple>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($category['id']); ?>" <?php echo e(in_array($category['id'], array_column($getAstrologer['recordList'][0]['astrologerCategoryId'], 'id')) ? 'selected' : ''); ?>><?php echo e($category['name']); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <!-- Add more categories as needed -->
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="primarySkill">Primary Skills<span class="color-red font-weight-bold">*</span></label>
                                <select class="form-control" name="primarySkill[]" id="primarySkill">
                                    <?php $__currentLoopData = $skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($skill['id']); ?>"
                                        <?php if(in_array($skill['id'], array_column($getAstrologer['recordList'][0]['primarySkill'], 'id' ))): ?>
                                        selected
                                        <?php endif; ?>>
                                        <?php echo e($skill['name']); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="allSkill">All Skills<span class="color-red font-weight-bold">*</span></label>
                                <select class="form-control select2" required name="allSkill[]" id="allSkill" multiple>
                                    <?php $__currentLoopData = $skills; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $skill): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($skill['id']); ?>"
                                        <?php if(in_array($skill['id'], array_column($getAstrologer['recordList'][0]['allSkill'], 'id' ))): ?>
                                        selected
                                        <?php endif; ?>>
                                        <?php echo e($skill['name']); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="languageKnown">Language<span
                                        class="color-red font-weight-bold">*</span></label>
                                <select class="form-control  select2" required name="languageKnown[]" id="languageKnown" multiple>
                                    <?php $__currentLoopData = $languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($language->id); ?>" <?php echo e(in_array($language->id, array_column($getAstrologer['recordList'][0]['languageKnown'], 'id')) ? 'selected' : ''); ?>>
                                        <?php echo e($language->languageName); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <!-- Add more categories as needed -->
                                </select>
                            </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="hearAboutAstroguru">Where did you hear about <?php echo e($appname); ?>?<span
                                        class="color-red font-weight-bold">*</span></label>
                                <input type="text" value="<?php echo e($getAstrologer['recordList'][0]['hearAboutAstroguru']); ?>"
                                    id="hearAboutAstroguru" name="hearAboutAstroguru" class="form-control rounded">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label>Are you working on any other platform?<span class="color-red font-weight-bold">*</span></label><br>
                                <input type="radio" id="astro-yes" name="isWorkingOnAnotherPlatform" value="1" <?php echo e(isset($getAstrologer['recordList'][0]['isWorkingOnAnotherPlatform']) && $getAstrologer['recordList'][0]['isWorkingOnAnotherPlatform'] == '1' ? 'checked' : ''); ?>> Yes
                                <input type="radio" id="astro-no" name="isWorkingOnAnotherPlatform" value="0" <?php echo e(isset($getAstrologer['recordList'][0]['isWorkingOnAnotherPlatform']) && $getAstrologer['recordList'][0]['isWorkingOnAnotherPlatform'] == '0' ? 'checked' : ''); ?>> No
                            </div>
                            
                            <!-- Container for the two input fields with a dotted border -->
                            <div id="platform-details-container" style="border: 2px dotted gray; padding: 15px; margin-bottom: 20px; <?php echo e(isset($getAstrologer['recordList'][0]['isWorkingOnAnotherPlatform']) && $getAstrologer['recordList'][0]['isWorkingOnAnotherPlatform'] == '1' ? '' : 'display: none;'); ?>">
                                <div class="row">
                                    <!-- Platform Name Input -->
                                    <div class="col-md-6 mb-3">
                                        <label for="platform-name">Name of Platform</label>
                                        <input type="text" id="platform-name" name="nameofplateform" class="form-control" value="<?php echo e(isset($getAstrologer['recordList'][0]['nameofplateform']) ? $getAstrologer['recordList'][0]['nameofplateform'] : ''); ?>" <?php echo e(isset($getAstrologer['recordList'][0]['isWorkingOnAnotherPlatform']) && $getAstrologer['recordList'][0]['isWorkingOnAnotherPlatform'] == '1' ? '' : 'disabled'); ?>>
                                    </div>
                            
                                    <!-- Monthly Earning Input -->
                                    <div class="col-md-6 mb-3">
                                        <label for="monthly-earning">Monthly Earning</label>
                                        <input type="number" id="monthly-earning" name="monthlyEarning" class="form-control" value="<?php echo e(isset($getAstrologer['recordList'][0]['monthlyEarning']) ? $getAstrologer['recordList'][0]['monthlyEarning'] : ''); ?>" <?php echo e(isset($getAstrologer['recordList'][0]['isWorkingOnAnotherPlatform']) && $getAstrologer['recordList'][0]['isWorkingOnAnotherPlatform'] == '1' ? '' : 'disabled'); ?>>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 text-center mt-4">
                            <button type="button" class="btn btn-outline-purple px-5 py-3 mr-2" onclick="previousStep('step2', 'step1')">Previous</button>
                            <button type="button" class="btn btn-chat px-5 py-3" onclick="nextStep('step2', 'step3')">Continue to Verification</button>
                        </div>
                    </div>

                    <!-- Step 3 (Combined Verification & Other) -->
                    <div id="step3" class="profile-card p-4 step">
                        <div class="step-header">
                            <h2>Verification & Other Details</h2>
                            <p class="text-muted small">Identity proof and additional professional information.</p>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="aadharNo">Aadhar Number<span class="color-red font-weight-bold">*</span></label>
                                <input type="number" id="aadharNo" name="aadharNo" class="form-control rounded" 
                                    value="<?php echo e($getAstrologer['recordList'][0]['aadharNo']); ?>" oninput="enforceMaxLength(this, 12)" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="pancardNo">PAN Number<span class="color-red font-weight-bold">*</span></label>
                                <input type="text" id="pancardNo" name="pancardNo" class="form-control rounded" 
                                    value="<?php echo e($getAstrologer['recordList'][0]['pancardNo']); ?>" maxlength="10" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="whyOnBoard">Why should we onboard you?<span class="color-red font-weight-bold">*</span></label>
                                <input type="text" id="whyOnBoard" name="whyOnBoard" class="form-control rounded"
                                    value="<?php echo e($getAstrologer['recordList'][0]['whyOnBoard']); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="currentCity">Current City<span class="color-red font-weight-bold">*</span></label>
                                <input type="text" id="currentCity" name="currentCity" class="form-control rounded"
                                    value="<?php echo e($getAstrologer['recordList'][0]['currentCity']); ?>" maxlength="100" required>
                                <input type="hidden" name="latitude" id="latitude" value="<?php echo e($getAstrologer['recordList'][0]['latitude'] ?? ''); ?>">
                                <input type="hidden" name="longitude" id="longitude" value="<?php echo e($getAstrologer['recordList'][0]['longitude'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="mainSourceOfBusiness">Main Source of business<span class="color-red font-weight-bold">*</span></label>
                                <select class="form-control" name="mainSourceOfBusiness" id="mainSourceOfBusiness">
                                    <?php $__currentLoopData = $mainSourceBusiness; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $source): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($source->jobName); ?>" <?php echo e($getAstrologer['recordList'][0]['mainSourceOfBusiness'] == $source->jobName ? 'selected' : ''); ?>>
                                        <?php echo e($source->jobName); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="currentlyworkingfulltimejob">Current working a fulltime job?<span class="color-red font-weight-bold">*</span></label>
                                <select class="form-control" name="currentlyworkingfulltimejob" id="currentlyworkingfulltimejob">
                                    <?php $__currentLoopData = $jobs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $working): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($working->workName); ?>" <?php echo e($getAstrologer['recordList'][0]['currentlyworkingfulltimejob'] == $working->workName ? 'selected' : ''); ?>>
                                        <?php echo e($working->workName); ?>

                                    </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label for="loginBio">Long Bio<span class="color-red font-weight-bold">*</span></label>
                                <textarea id="loginBio" oninput="countWords()" name="loginBio" class="form-control rounded" rows="3" required><?php echo e($getAstrologer['recordList'][0]['loginBio']); ?></textarea>
                                <small id="wordCount">0 words</small>
                            </div>
                            <div class="col-12 mb-3">
                                <label>Did anybody referred you?<span class="color-red font-weight-bold">*</span></label><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="refer-yes" name="isAnyBodyRefer" value="1" <?php echo e((isset($getAstrologer['recordList'][0]['isAnyBodyRefer']) && $getAstrologer['recordList'][0]['isAnyBodyRefer'] == '1') ? 'checked' : ''); ?>>
                                    <label class="form-check-label" for="refer-yes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="refer-no" name="isAnyBodyRefer" value="0" <?php echo e((isset($getAstrologer['recordList'][0]['isAnyBodyRefer']) && $getAstrologer['recordList'][0]['isAnyBodyRefer'] == '0') ? 'checked' : ''); ?>>
                                    <label class="form-check-label" for="refer-no">No</label>
                                </div>
                            </div>
                            
                            <div id="refer-details-container" class="col-12" style="border: 2px dashed #ddd; padding: 15px; margin-bottom: 20px; border-radius:10px; <?php echo e((isset($getAstrologer['recordList'][0]['isAnyBodyRefer']) && $getAstrologer['recordList'][0]['isAnyBodyRefer'] == '1') ? '' : 'display: none;'); ?>">
                                <label for="referred-person-name">Name of the person who referred you</label>
                                <input type="text" id="referred-person-name" name="referedPerson" class="form-control" value="<?php echo e($getAstrologer['recordList'][0]['referedPerson'] ?? ''); ?>" <?php echo e((isset($getAstrologer['recordList'][0]['isAnyBodyRefer']) && $getAstrologer['recordList'][0]['isAnyBodyRefer'] == '1') ? '' : 'disabled'); ?>>
                            </div>
                        </div>
                        <div class="col-12 text-center mt-4">
                            <button type="button" class="btn btn-outline-purple px-5 py-3 mr-2" onclick="previousStep('step3', 'step2')">Previous</button>
                            <button type="button" class="btn btn-chat px-5 py-3" onclick="nextStep('step3', 'step4')">Continue to Bank</button>
                        </div>
                    </div>



                    <!--Bank Details -->
                    <div id="step4" class="profile-card p-4 step">
                        <div class="step-header">
                            <h2>Bank Details</h2>
                            <p class="text-muted small">Your payout information for consultations.</p>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="ifscCode">IFSC Code<span
                                        class="color-red font-weight-bold">*</span></label>
                                <input type="text" value="<?php echo e($getAstrologer['recordList'][0]['ifscCode']); ?>" id="ifscCode" name="ifscCode"
                                    class="form-control rounded" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="bankName">Bank Name<span
                                        class="color-red font-weight-bold">*</span></label>
                                <input type="text" value="<?php echo e($getAstrologer['recordList'][0]['bankName']); ?>" id="bankName" name="bankName"
                                    class="form-control rounded" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="bankBranch">Bank Branch<span
                                        class="color-red font-weight-bold">*</span></label>
                                <input type="text" value="<?php echo e($getAstrologer['recordList'][0]['bankBranch']); ?>" id="bankBranch" name="bankBranch"
                                    class="form-control rounded" required>
                            </div>



                            <div class="col-md-6 mb-3">
                                <label for="accountType">Account Type<span class="color-red font-weight-bold">*</span></label>
                                <select class="form-control" name="accountType" id="accountType">
                                    <option value="Saving" <?php echo e(old('accountType', $getAstrologer['recordList'][0]['accountType'] ?? '') == 'Saving' ? 'selected' : ''); ?>>
                                        Saving
                                    </option>
                                    <option value="Current" <?php echo e(old('accountType', $getAstrologer['recordList'][0]['accountType'] ?? '') == 'Current' ? 'selected' : ''); ?>>
                                        Current
                                    </option>
                                </select>
                            </div>



                            <div class="col-md-6 mb-3">
                                <label for="accountNumber">Bank Account No<span
                                        class="color-red font-weight-bold">*</span></label>
                                <input type="text" value="<?php echo e($getAstrologer['recordList'][0]['accountNumber']); ?>" id="accountNumber" name="accountNumber"
                                    class="form-control rounded" oninput="enforceMaxLength(this, 20)" required>
                            </div>
                            
                             <div class="col-md-6 mb-3">
                                <label for="accountHolderName">Account holder Name<span class="red-color font-weight-bold">*</span></label>
                                <input type="text" value="<?php echo e($getAstrologer['recordList'][0]['accountHolderName']); ?>" id="accountHolderName" name="accountHolderName"
                                       class="form-control rounded" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="upi">Upi Id<span
                                        class="color-red font-weight-bold">*</span></label>
                                <input type="text" value="<?php echo e($getAstrologer['recordList'][0]['upi']); ?>" id="upi" name="upi"
                                    class="form-control rounded">
                            </div>

                        </div>
                        <div class="col-12 text-center mt-4">
                            <button type="button" class="btn btn-outline-purple px-5 py-3 mr-2" onclick="previousStep('step4', 'step3')">Previous</button>
                            <button class="btn btn-chat px-5 py-3">Save Profile</button>
                        </div>
                    </div>







                </form>
            </div>
            <div class="col-lg-12">
                <!-- Benefits Section -->
                <div class="info-card mt-5">
                    <div class="row text-center align-items-center">
                        <div class="col-md-4 mb-3 mb-md-0 border-right border-white-50">
                            <h4 class="font-weight-bold mb-1" style="font-size: 16px;">Verified Expert</h4>
                            <p class="small text-white-50 mb-0">Join the top-notch team</p>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0 border-right border-white-50">
                            <div class="verified-badge mx-auto py-2" style="max-width: 150px;">
                                <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/verified-icon.svg')); ?>" class="mb-2" height="25">
                                <span class="d-block font-weight-bold small">YUVA Verified</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="verified-badge mx-auto py-2" style="max-width: 150px;">
                                <img src="<?php echo e(asset('frontend/astrowaycdn/dashaspeaks/web/content/images/24-availability-icon.svg')); ?>" class="mb-2" height="25">
                                <span class="d-block font-weight-bold small">24/7 Support</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $__env->stopSection(); ?>
    <?php $__env->startSection('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                width: '100%' // Ensure Select2 dropdown takes full width of the parent
            });
        });
    </script>
    <script>
        function nextStep(currentStepId, nextStepId) {

            var emailValid = validateEmail();
            var mobileValid = validateMobileNumber();
            var countryCodeValid = validateCountryCode();
            var isValid = true;
            var requiredFields = document.querySelectorAll('#' + currentStepId + ' [required]');

            var linkFields = [
                'instaProfileLink',
                'facebookProfileLink',
                'linkedInProfileLink',
                'youtubeChannelLink',
                'websiteProfileLink'
            ];

            // Validate required fields
            requiredFields.forEach(function(field) {
                if (field.tagName.toLowerCase() === 'select') {
                    if (field.value === '' || field.value === 'Select Country') {
                        isValid = false;
                        showError(field, 'This field is required.');
                    } else {
                        clearError(field);
                    }
                } else if (field.tagName.toLowerCase() === 'textarea' && field.id === 'loginBio') {
                    // Validate word count for textarea (Login Bio)
                    var wordCount = field.value.trim().split(/\s+/).length;
                    if (wordCount < 50) {
                        isValid = false;
                        showError(field, 'Long Bio must have at least 50 words.');
                    } else {
                        clearError(field);
                    }
                } else if (field.type === 'checkbox' && field.id === 'tandc') {
                    // Validate checkbox (Terms and Conditions)
                    if (!field.checked) {
                        isValid = false;
                        showError(field, 'You must agree to the Terms of Use and Privacy Policy.');
                    } else {
                        clearError(field);
                    }
                } else if (!field.value.trim()) {
                    // Validate other required fields
                    isValid = false;
                    showError(field, 'This field is required.');
                } else {
                    clearError(field);
                }
            });

            // Validate bank account number (only for step 4)
            if (currentStepId === 'step4') {
                var accountNumberValid = validateBankAccountNumber();
            }

            if (currentStepId === 'step3') {
                // Validate Aadhar No and Pan No for Step 3
                var aadharField = document.getElementById('aadharNo');
                if (aadharField && aadharField.value.trim().length !== 12) {
                    isValid = false;
                    showError(aadharField, 'Aadhar No must be exactly 12 digits.');
                } else {
                    clearError(aadharField);
                }

                var panField = document.getElementById('pancardNo');
                if (panField && panField.value.trim().length !== 10) {
                    isValid = false;
                    showError(panField, 'Pan No must be exactly 10 characters.');
                } else {
                    clearError(panField);
                }
            }

            // Validate social links
            linkFields.forEach(function(id) {
                var field = document.getElementById(id);
                if (field) {
                    if (!validateLink(field.value)) {
                        isValid = false;
                        showError(field, 'Please enter a valid URL.');
                    } else {
                        clearError(field);
                    }
                }
            });

            // Proceed to the next step if all validations pass
            if (isValid && emailValid && mobileValid && countryCodeValid) {
                document.getElementById(currentStepId).classList.remove('active');
                document.getElementById(nextStepId).classList.add('active');
                
                // Update Tracker UI
                const currentTracker = document.getElementById('track-' + currentStepId);
                const nextTracker = document.getElementById('track-' + nextStepId);
                
                if(currentTracker) {
                    currentTracker.classList.add('completed');
                    currentTracker.classList.remove('active');
                }
                if(nextTracker) {
                    nextTracker.classList.add('active');
                }
                
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }

        function previousStep(currentStepId, previousStepId) {
            document.getElementById(currentStepId).classList.remove('active');
            document.getElementById(previousStepId).classList.add('active');
            
            // Update Tracker UI
            const currentTracker = document.getElementById('track-' + currentStepId);
            const prevTracker = document.getElementById('track-' + previousStepId);
            
            if(currentTracker) {
                currentTracker.classList.remove('active');
            }
            if(prevTracker) {
                prevTracker.classList.add('active');
                prevTracker.classList.remove('completed');
            }
            
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Function to validate URLs
        function validateLink(value) {
            var urlPattern = /^(https?:\/\/[^\s]+|www\.[^\s]+|#|)$/;
            return urlPattern.test(value.trim());
        }

        // Function to display error messages
        function showError(field, message) {
            // Remove any existing error message
            clearError(field);

            // Create a new error message element
            var errorMessage = document.createElement('div');
            errorMessage.className = 'error-message';
            errorMessage.style.color = '#dc3545';
            errorMessage.style.fontSize = '0.875rem';
            errorMessage.style.marginTop = '0.25rem';
            errorMessage.innerText = message;

            var container = field.closest('.country-dropdown-container'); // Use the closest container

            // Insert the error message after the field or its container
            if (field.type === 'checkbox') {
                // For checkboxes, insert the error message after the label
                var label = field.closest('label') || field.nextElementSibling;
                if (label) {
                    label.parentNode.insertBefore(errorMessage, label.nextSibling);
                } else {
                    field.parentNode.insertBefore(errorMessage, field.nextSibling);
                }
            } else if ($(field).hasClass('select2-hidden-accessible')) {
                // Insert the error message below the Select2 container
                var select2Container = $(field).data('select2').$container;
                $(select2Container).after(errorMessage);
            } else if (container) {
                container.parentNode.insertBefore(errorMessage, container.nextSibling);

            } else {
                // For other fields, insert the error message after the field itself
                field.parentNode.insertBefore(errorMessage, field.nextSibling);
            }



            // Add invalid class to the field
            field.classList.add('is-invalid');
        }

        // Function to clear error messages
        function clearError(field) {
            // Remove the error message if it exists
            var errorMessage = field.parentNode.querySelector('.error-message');
            if (errorMessage) {
                errorMessage.remove();
            }

            // Remove invalid class from the field
            field.classList.remove('is-invalid');
        }

        // Function to validate country code
        function validateCountryCode() {
            var countryCodeField = document.getElementById('countryCode1');
            var countryCodeValue = countryCodeField.value.trim();
            var countryCodePattern = /^\+?[0-9]{1,4}$/;

            if (!countryCodePattern.test(countryCodeValue)) {
                showError(countryCodeField, 'Please enter a valid country code (e.g., +91 or 9).');
                return false;
            } else {
                clearError(countryCodeField);
                return true;
            }
        }

        // Function to validate email
        function validateEmail() {
            var emailField = document.getElementById('email');
            var emailValue = emailField.value;
            var emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;

            if (!emailPattern.test(emailValue)) {
                showError(emailField, 'Please enter a valid email address.');
                return false;
            } else {
                clearError(emailField);
                return true;
            }
        }

        // Function to validate mobile number
        function validateMobileNumber() {
            var mobileField = document.getElementById('contactNo');
            var mobileValue = mobileField.value;
            var mobilePattern = /^[0-9]{10}$/;

            if (!mobilePattern.test(mobileValue)) {
                showError(mobileField, 'Please enter a valid 10-digit mobile number.');
                return false;
            } else {
                clearError(mobileField);
                return true;
            }
        }

        function enforceMaxLength(input, maxLength) {
            input.value = input.value.replace(/[^0-9]/g, '');

            if (input.value.length > maxLength) {
                input.value = input.value.slice(0, maxLength);
            }
        }

        function validateBankAccountNumber() {
            var accountNumberField = document.getElementById('accountNumber');
            var accountNumberValue = accountNumberField.value.trim();

            if (!accountNumberValue) {
                showError(accountNumberField, 'Bank Account No is required.');
                return false;

            } else {
                clearError(accountNumberField);
                return true;
            }
        }



        function countWords() {
            const text = document.getElementById('loginBio').value;
            const words = text.trim().split(/\s+/).filter(word => word.length > 0);
            document.getElementById('wordCount').innerText = `${words.length} word${words.length !== 1 ? 's' : ''}`;
        }

        // Function to go to the previous step without validation
        function previousStep(currentStepId, previousStepId) {
            document.getElementById(currentStepId).classList.remove('active');
            document.getElementById(previousStepId).classList.add('active');
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const profileImageInput = document.getElementById('profileImage');
            const imagePreview = document.getElementById('imagePreview');
            const imagePreviewContainer = document.getElementById('imagePreviewContainer');

            profileImageInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        imagePreviewContainer.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                } else {
                    imagePreview.src = '#';
                    imagePreviewContainer.style.display = 'none';
                }
            });
        });
        
        
         document.getElementById('ifscCode').addEventListener('change', function(e) {
            var ifsccode = e.target.value;
            if (/^[A-Z]{4}0[A-Z0-9]{6}$/.test(ifsccode.toUpperCase())) {
                fetch(`https://ifsc.razorpay.com/${ifsccode.toUpperCase()}`)
                    .then(response => {
                        if (!response.ok) {
                            alert('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        document.getElementById('bankName').value = data.BANK;
                        document.getElementById('bankBranch').value = data.BRANCH;
                    })
                    .catch(error => {
                        alert(`There was a problem with the fetch operation: ${error}`);
                    });
            } else {
                alert('Wrong IFSC code, please try again with the correct code');
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
    const yesRadio = document.getElementById('astro-yes');
    const noRadio = document.getElementById('astro-no');
    const platformDetailsContainer = document.getElementById('platform-details-container');
    const platformNameInput = document.getElementById('platform-name');
    const monthlyEarningInput = document.getElementById('monthly-earning');

    // Check the initial state of the radio button
    if (yesRadio.checked) {
        platformDetailsContainer.style.display = 'block';
        platformNameInput.disabled = false;
        monthlyEarningInput.disabled = false;
    }

    yesRadio.addEventListener('change', function () {
        if (this.checked) {
            platformDetailsContainer.style.display = 'block';
            platformNameInput.disabled = false;
            monthlyEarningInput.disabled = false;
        }
    });

    noRadio.addEventListener('change', function () {
        if (this.checked) {
            platformDetailsContainer.style.display = 'none';
            platformNameInput.disabled = true;
            monthlyEarningInput.disabled = true;
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const referYesRadio = document.getElementById('refer-yes');
    const referNoRadio = document.getElementById('refer-no');
    const referDetailsContainer = document.getElementById('refer-details-container');
    const referredPersonNameInput = document.getElementById('referred-person-name');

    // Check the initial state of the radio button
    if (referYesRadio.checked) {
        referDetailsContainer.style.display = 'block';
        referredPersonNameInput.disabled = false;
    }

    referYesRadio.addEventListener('change', function () {
        if (this.checked) {
            referDetailsContainer.style.display = 'block';
            referredPersonNameInput.disabled = false;
        }
    });

    referNoRadio.addEventListener('change', function () {
        if (this.checked) {
            referDetailsContainer.style.display = 'none';
            referredPersonNameInput.disabled = true;
        }
    });
});
        
    </script>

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
        if (!input) return;

        // Failsafe: PERIODICALLY re-enable the field if Google Maps disables it due to API errors
        // This avoids infinite loops that can happen with MutationObservers
        setInterval(function() {
            if (input.disabled) {
                input.disabled = false;
            }
            if (input.getAttribute('placeholder') === "Oops! Something went wrong.") {
                input.setAttribute('placeholder', "City");
            }
            if (input.classList.contains('gm-err-autocomplete')) {
                input.classList.remove('gm-err-autocomplete');
            }
        }, 1000);

        var autocomplete = new google.maps.places.Autocomplete(input, {
             types: ['(cities)']
        });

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
    initializeAutocomplete('currentCity');

</script>

    <?php $__env->stopSection(); ?>
<?php echo $__env->make('frontend.astrologers.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/astrologers/pages/profileupdate.blade.php ENDPATH**/ ?>