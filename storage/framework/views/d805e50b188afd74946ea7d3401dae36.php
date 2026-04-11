
<?php $__env->startSection('content'); ?>
    <style>
        /* Direct Payment Flow Styling */
        .recharge-container-v3 {
            max-width: 1100px;
            margin: 0 auto;
            padding: 2rem 1rem;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #fff;
        }

        .main-title-v3 {
            font-size: 1.5rem;
            font-weight: 800;
            color: #111;
            text-align: center;
            margin-bottom: 2rem;
        }

        /* Available Balance Bar */
        .balance-bar-v3 {
            background: #fff9e6;
            border-radius: 4px;
            padding: 12px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            margin-bottom: 2rem;
            font-weight: 700;
            font-size: 1.05rem;
            color: #333;
            border: 1px solid #fee6b1;
        }

        .balance-bar-v3 i.fa-chevron-up {
            position: absolute;
            right: 20px;
            font-size: 0.9rem;
            color: #666;
        }

        /* Amount Cards Grid */
        .amount-grid-v3 {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3.5rem;
        }

        .amount-card-v3 {
            position: relative;
            background: #fff;
            border: 1px solid #ccc;
            border-radius: 12px;
            overflow: visible;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            flex-direction: column;
            text-align: center;
            min-height: 90px;
        }

        .amount-card-v3 .top-amt {
            padding: 15px 10px;
            font-size: 1.3rem;
            font-weight: 700;
            color: #111;
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .amount-card-v3 .bottom-get {
            background: #fdf1d6;
            padding: 8px 10px;
            font-size: 0.9rem;
            font-weight: 600;
            color: #555;
            border-bottom-left-radius: 11px;
            border-bottom-right-radius: 11px;
            border-top: 1px solid #eee;
        }

        .amount-card-v3.active {
            border-color: #f43f5e;
            box-shadow: 0 0 0 1px #f43f5e;
        }

        /* Badges */
        .card-badge-v3 {
            position: absolute;
            top: -12px;
            left: 50%;
            transform: translateX(-50%);
            background: #6ab04c;
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 2px 12px;
            border-radius: 4px;
            z-index: 5;
            white-space: nowrap;
        }

        /* Separator */
        .divider-v3 {
            border-top: 1px dashed #fcdce2;
            margin: 3.5rem 0;
            width: 100%;
        }

        /* Section Headers */
        .payment-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .payment-header-row h2 {
            font-size: 1.15rem;
            font-weight: 700;
            color: #111;
            margin: 0;
        }

        .pay-safely-badge-v3 {
            background: #ecfdf5;
            color: #059669;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.65rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
            border: 1px solid #d1fae5;
        }

        /* Individual Method Cards */
        .method-card-v3 {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 8px;
            padding: 1rem 1.25rem;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            transition: all 0.2s;
        }

        .method-card-v3:hover { background: #fafafa; }
        .method-card-v3.active { border-color: #ef4444; }

        .method-card-v3 .left {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .method-card-v3 .icon-box {
            width: 40px;
            display: flex;
            justify-content: center;
        }

        .method-card-v3 .name {
            font-weight: 500;
            color: #333;
            font-size: 0.95rem;
        }

        .radio-circle-v3 {
            width: 18px;
            height: 18px;
            border: 1.5px solid #ccc;
            border-radius: 50%;
            position: relative;
        }

        .method-card-v3.active .radio-circle-v3 {
            border-color: #ef4444;
        }

        .method-card-v3.active .radio-circle-v3::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 10px;
            height: 10px;
            background: #ef4444;
            border-radius: 50%;
        }

        /* Right Column Cards */
        .summary-card-v3 {
            background: #fff;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            border: 1px solid #eee;
            margin-bottom: 1rem;
        }

        .summary-card-v3 h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #111;
            margin-bottom: 1.25rem;
        }

        .summary-row-v3 {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 0.95rem;
            color: #666;
        }

        .summary-row-v3 .label { flex: 1; }
        .summary-row-v3 .dots { flex: 0 0 30px; text-align: center; }
        .summary-row-v3 .value { flex: 0 0 100px; text-align: right; color: #111; font-weight: 500; }

        .total-row-v3 {
            border-top: 1px solid #f0f0f0;
            padding-top: 1rem;
            margin-top: 0.5rem;
            font-weight: 800;
            color: #000;
            font-size: 1.1rem;
        }

        /* Banner Style */
        .coupon-banner-v3 {
            background: #76bd43;
            border-radius: 4px;
            display: flex;
            color: #fff;
            margin: 1.5rem 0;
            overflow: hidden;
        }

        .banner-side-v3 {
            width: 32px;
            background: transparent;
            border-right: 1.5px dashed rgba(255,255,255,0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-size: 10px;
            font-weight: 700;
            padding: 8px 0;
        }

        .banner-main-v3 {
            flex: 1;
            padding: 8px 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .banner-title-v3 {
            font-weight: 700;
            font-size: 0.95rem;
        }

        .banner-sub-v3 {
            font-size: 0.8rem;
            opacity: 0.9;
        }

        .banner-applied-v3 {
            font-weight: 700;
            font-size: 1rem;
            display: flex;
            align-items: center; gap: 6px;
        }

        /* Final Proceed Button */
        .btn-proceed-v3 {
            background: #f53d56;
            color: #fff !important;
            width: 100%;
            border-radius: 40px;
            border: none;
            padding: 1.1rem;
            font-size: 1.25rem;
            font-weight: 700;
            margin-top: 1rem;
            box-shadow: 0 6px 20px rgba(245, 61, 86, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-proceed-v3:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(245, 61, 86, 0.4); text-decoration: none; }

        .fine-print-v3 {
            margin-top: 1.25rem;
            text-align: center;
            font-size: 0.75rem;
            color: #888;
            line-height: 1.4;
        }

        .fine-print-v3 a { color: #f53d56; font-weight: 600; }

        /* Custom Amount Card */
        .custom-input-card-v3 {
            background: #fff;
            border-radius: 12px;
            padding: 1.5rem;
            border: 1px solid #eee;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            margin-bottom: 2rem;
            text-align: center;
        }

        .custom-input-card-v3 h4 {
            font-size: 1rem;
            font-weight: 700;
            color: #555;
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .input-wrapper-v3 {
            max-width: 400px;
            margin: 0 auto;
            position: relative;
        }

        .currency-prefix-v3 {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-weight: 700;
            font-size: 1.4rem;
            color: #888;
        }

        .custom-recharge-field-v3 {
            width: 100%;
            padding: 15px 15px 15px 45px;
            font-size: 1.4rem;
            font-weight: 800;
            border: 2px solid #f0f0f0;
            border-radius: 40px;
            outline: none;
            transition: all 0.3s;
            color: #111;
            background: #fafafa;
        }

        .custom-recharge-field-v3:focus {
            border-color: #f53d56;
            background: #fff;
            box-shadow: 0 0 10px rgba(245, 61, 86, 0.1);
        }

        /* Interface is now visible by default */
        #paymentInterfaceV3 { display: block; }
  

        @media (max-width: 991px) {
            .wallet-recharge-page #plan-item {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
            }
            .wallet-recharge-page #dashaspeaksplanpoup .page-body {
                padding: 1.4rem;
            }

            .wallet-recharge-page #planTitle {
                font-size: 1.6rem;
            }
        }

        @media (max-width: 575px) {
            .wallet-recharge-page .wallet-recharge-shell {
                padding-top: 1rem;
            }
            .pprice {
                width:100% !important;
            }

            .wallet-recharge-page #dashaspeaksplanpoup .page-body {
                padding: 1rem;
            }


            .wallet-recharge-page #plan-item {
                display: grid !important;
                grid-template-columns: 2fr 2fr !important;
                gap: 0.85rem;
            }

            .wallet-recharge-page .wallet-recharge-order {
                padding: 1rem;
                border-radius: 18px;
            }

            .wallet-recharge-page .astroway-calc-section {
                padding: 1rem;
                border-radius: 16px;
            }
        }
        @media (max-width: 991px) {
    #proceedbtn {
        text-align: center !important;
        justify-content: center !important;
        display: flex !important;
        width: 100% !important;
    }

    #proceedbtn span {
        text-align: center !important;
    }
}
    </style>

    <div class="wallet-recharge-page">
    <div class="pt-1 pb-1 bg-red d-none d-md-block astroway-breadcrumb">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">
                    <span style="text-transform: capitalize; ">
                        <span class="text-white breadcrumbs">
                            <a href="<?php echo e(route('front.home')); ?>" style="color:white;text-decoration:none">
                                <i class="fa fa-home font-18"></i>
                            </a>
                            <i class="fa fa-chevron-right"></i> <a href="<?php echo e(route('front.getMyWallet')); ?>"
                                style="color:white;text-decoration:none">My Wallet</a>
                        </span>
                    </span>
                </div>
            </div>
        </div>
    </div>


    <div class="ds-head-body">

    <div class="recharge-container-v3">
        <h1 class="main-title-v3">Add Money To Your Wallet</h1>

        <div class="balance-bar-v3">
            Available Balance : <?php echo e($currency['value']); ?><?php echo e(number_format((float)($walletAmount ?? 0), 0)); ?>

            <i class="fa fa-chevron-up"></i>
        </div>

        <!-- Integrated Custom Amount Logic -->
        <div class="custom-input-card-v3">
            <h4>Enter Custom Recharge Amount</h4>
            <div class="input-wrapper-v3">
                <span class="currency-prefix-v3"><?php echo e($currency['value']); ?></span>
                <input type="number" id="customAmount" class="custom-recharge-field-v3" placeholder="0.00">
            </div>
        </div>

        <div class="amount-grid-v3" id="plan-item">
            <?php
                $sortedAmounts = collect($getRechargeAmount['recordList'] ?? [])->sortBy('amount')->values()->all();
            ?>
            <?php $__currentLoopData = $sortedAmounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $amount): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $badge = null;
                    if($amount['amount'] == 500) $badge = "Most Popular";
                    if($amount['amount'] == 2000) $badge = "Recommended";
                ?>
                <div id="pln-d<?php echo e($amount['id']); ?>" class="amount-card-v3 add-plan" 
                     data-amount="<?php echo e($amount['amount']); ?>" 
                     data-cashback="<?php echo e($amount['cashback']); ?>">
                    
                    <?php if($badge): ?>
                        <div class="card-badge-v3"><?php echo e($badge); ?></div>
                    <?php endif; ?>

                    <div class="top-amt">
                        <?php echo e($currency['value']); ?><?php echo e($amount['amount']); ?>

                    </div>
                    <div class="bottom-get">
                        <?php
                            $getAmount = $amount['amount'] + ($amount['amount'] * ($amount['cashback'] / 100));
                        ?>
                        Secure Pay
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="divider-v3"></div>

        <!-- Correctly Structured Payment Section -->
        <div class="payment-interface-v3" id="paymentInterfaceV3">
            <div class="payment-header-row">
                <h2>Select your preferred payment method</h2>
                <div class="pay-safely-badge-v3">
                    <i class="fa fa-lock"></i> PAY SAFELY
                </div>
            </div>
            
            <div class="row">
                <!-- Left: Payment Selection Cards -->
                <div class="col-md-7">
                    <div class="method-card-v3 active" data-method="upi">
                        <div class="left">
                            <div class="icon-box"><img src="https://cdn.iconscout.com/icon/free/png-512/free-upi-logo-icon-svg-download-png-1747946.png?f=webp&w=256" width="36"></div>
                            <div class="name">UPI</div>
                        </div>
                        <div class="radio-circle-v3"></div>
                    </div>
                    <div class="method-card-v3" data-method="card">
                        <div class="left">
                            <div class="icon-box"><img src="https://img.icons8.com/color/48/visa.png" width="30"></div>
                            <div class="name">Debit/Credit Card</div>
                        </div>
                        <div class="radio-circle-v3"></div>
                    </div>
                    <div class="method-card-v3" data-method="paytm">
                        <div class="left">
                            <div class="icon-box"><img src="https://img.icons8.com/color/48/paytm.png" width="28"></div>
                            <div class="name">Paytm Wallet + Postpaid</div>
                        </div>
                        <div class="radio-circle-v3"></div>
                    </div>
                    <div class="method-card-v3" data-method="nb">
                        <div class="left">
                            <div class="icon-box"><img src="https://img.icons8.com/office/40/bank.png" width="26"></div>
                            <div class="name">Net Banking</div>
                        </div>
                        <div class="radio-circle-v3"></div>
                    </div>
                    <div class="method-card-v3" data-method="phonepe">
                        <div class="left">
                            <div class="icon-box"><img src="https://cdn.iconscout.com/icon/free/png-512/free-phonepe-icon-svg-download-png-14548817.png?f=webp&w=256" width="30"></div>
                            <div class="name">Phone Pe</div>
                        </div>
                        <div class="radio-circle-v3"></div>
                    </div>
                    <div class="method-card-v3" data-method="wallets">
                        <div class="left">
                            <div class="icon-box"><img src="https://img.icons8.com/color/48/wallet.png" width="30"></div>
                            <div class="name">Wallets</div>
                        </div>
                        <div class="radio-circle-v3"></div>
                    </div>
                </div>

                <!-- Right: Coupon & Order Card -->
                <div class="col-md-5">
                    <!-- Card 1: Coupon Code -->
                    <div class="summary-card-v3">
                        <h3>Coupon Code</h3>
                        <p class="small text-muted mb-3">Have a promo code?</p>
                        <div class="d-flex gap-2">
                            <input type="text" class="form-control" placeholder="Enter Coupon Code" style="height: 42px; border-radius: 6px; background: #fafafa;">
                            <button class="btn btn-outline-secondary" style="border-radius: 25px; font-size: 0.85rem; padding: 0 20px; color: #888; border-color: #ddd;">Apply Now</button>
                        </div>
                    </div>

                    <!-- Card 2: Your Order (Consolidated) -->
                    <div class="summary-card-v3">
                        <h3>Your Order</h3>
                        
                        <div class="summary-row-v3">
                            <span class="label">Plan Value</span>
                            <span class="dots">:</span>
                            <span class="value" id="v-plan-value">₹0.00</span>
                        </div>
                        <div class="summary-row-v3">
                            <span class="label">Fees & Taxes</span>
                            <span class="dots">:</span>
                            <span class="value" id="v-tax-value">₹0.00</span>
                        </div>
                        
                        <div class="summary-row-v3 total-row-v3">
                            <span class="label">Total</span>
                            <span class="dots">:</span>
                            <span class="value" id="v-total-value">₹0.00</span>
                        </div>

                        <!-- Ticket Banner Inside Card -->
                        <div class="coupon-banner-v3">
                            <div class="banner-side-v3">COUPON</div>
                            <div class="banner-main-v3">
                                <div class="d-flex flex-column">
                                    <span class="banner-title-v3"><i class="fa fa-percent"></i> <span id="v-cashback-text">0% cashback</span></span>
                                    <span class="banner-sub-v3" id="v-extra-text">₹0 Extra</span>
                                </div>
                                <div class="banner-applied-v3">
                                    <i class="fa fa-check"></i> Applied
                                </div>
                            </div>
                        </div>

                        <!-- Consolidated Proceed Button -->
                        <form id="prcdtopayform">
                            <input type="hidden" id="payamount" name="amount" value="0">
                            <input type="hidden" id="paycashback" name="cashback_amount" value="0">
                            <input type="hidden" id="selected_payment_method" name="payment_method" value="zwitch">
                            <button type="submit" class="btn-proceed-v3" style="background:var(--theme-purple-dark)" id="proceedbtn">
                                Proceed to Pay <span id="v-btn-amt" class="ml-2">₹0.00</span>
                            </button>
                        </form>

                        <div class="fine-print-v3">
                            By confirming this payment, you agree to our 
                            <a href="<?php echo e(route('front.privacyPolicy')); ?>" target="_blank">Privacy Policy</a> and 
                            <a href="<?php echo e(route('front.termscondition')); ?>" target="_blank">Terms Of Use</a>.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </div>


        <div class="bg-pink-light py-5 payment-icons-section">
            <div class="container">
                <div class="row pb-2">
                    <div class="col-sm-12 text-center">
                        <h2 class="heading">100% SECURE &amp; SAFE PAYMENT</h2>
                        <p class="mb-1">Your details are secure with 3rd party payment</p>
                    </div>
                </div>
            </div>
        </div>


    </div>
    </div>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('scripts'); ?>
<?php
    $configData = configItem();
    $zwitchTestMode = $configData['payments']['gateway_configuration']['zwitch']['testMode'] ?? true;
    $logo = DB::table('systemflag')->where('name', 'AdminLogo')->value('value');
    $user = Auth::user();
    $userDetails = [
        'amounts' => [
            'INR' => 0, 'USD' => 0, 'NGN' => 0, 'TRY' => 0, 'EUR' => 0, 'BRL' => 0, 'ZAR' => 0
        ],
        'order_id' => 'ORDS' . uniqid(),
        'customer_id' => 'CUSTOMER' . uniqid(),
        'item_name' => 'Wallet Recharge',
        'item_qty' => 1,
        'item_id' => 'ITEM' . uniqid(),
        'payer_email' => $user->email ?? '',
        'payer_name' => $user->name ?? '',
        'payer_mobile' => $user->contactNo ?? '',
        'mobile_code' => '91',
        'mobile_number' => $user->contactNo ?? '',
    ];
?>

    <script src="https://<?php echo e($zwitchTestMode ? 'sandbox-' : ''); ?>payments.open.money/layer"></script>

    <script>
        $(document).ready(function() {
            var currencySymbol = `<?php if(systemflag('walletType') == 'Coin'): ?>
                                    <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                  <?php else: ?>
                                    ₹
                                  <?php endif; ?>`;
            var gstPercent = <?php echo e($gstvalue['value']); ?>;

            function updateOrderValues(planAmount, gstPercent, currencySymbol, cashbackPercent, cashbackAmount) {
                planAmount = parseFloat(planAmount) || 0;
                var gstAmount = (planAmount * parseFloat(gstPercent)) / 100;
                var totalAmount = planAmount + gstAmount;
                cashbackAmount = parseFloat(cashbackAmount) || 0;

                // Update New UI elements
                $('#v-plan-value').html(currencySymbol + planAmount.toFixed(2));
                $('#v-tax-value').html(currencySymbol + gstAmount.toFixed(2));
                $('#v-total-value').html(currencySymbol + totalAmount.toFixed(2));
                $('#v-btn-amt').html(currencySymbol + totalAmount.toFixed(2));
                $('#v-cashback-text').text(cashbackPercent + "% cashback");
                $('#v-extra-text').html(currencySymbol + cashbackAmount.toFixed(2) + " Extra");

                // Set values for hidden input fields
                $('#payamount').val(totalAmount.toFixed(2));
                $('#paycashback').val(cashbackAmount.toFixed(2));
            }

            // Handle selection from grid
            $('.add-plan').click(function() {
                $('.amount-card-v3').removeClass('active');
                $(this).addClass('active');
                $('#customAmount').val(''); // Clear custom when picking plan

                var planAmount = parseFloat($(this).data('amount'));
                var cashbackPercent = parseFloat($(this).data('cashback')) || 0;
                var cashbackAmount = (planAmount * cashbackPercent) / 100;

                updateOrderValues(planAmount, gstPercent, currencySymbol, cashbackPercent, cashbackAmount);
            });

            // Handle Custom Amount Input with live updates
            $('#customAmount').on('input', function() {
                $('.amount-card-v3').removeClass('active');
                var planAmount = parseFloat($(this).val()) || 0;
                var cashbackPercent = 0; // Custom amounts typically don't have auto-cashback
                var cashbackAmount = 0;

                updateOrderValues(planAmount, gstPercent, currencySymbol, cashbackPercent, cashbackAmount);
            });

            // Handle Payment Method Selection
            $('.method-card-v3').click(function() {
                $('.method-card-v3').removeClass('active');
                $(this).addClass('active');
                
                var method = $(this).data('method');
                var backendMethod = method;
                // Map UI methods to backend supported gateways for direct web intent
                if(method === 'upi' || method === 'card' || method === 'nb' || method === 'wallets' || method === 'phonepe' || method === 'paytm') {
                    backendMethod = 'zwitch';
                }
                $('#selected_payment_method').val(backendMethod);
            });
        });

        $(document).ready(function() {
            $('#proceedbtn').click(function(e) {
                e.preventDefault();
                
                var btn = $(this);
                var originalHtml = btn.html();
                
                // Finalize the payment method before serialization
                var rawMethod = $('.method-card-v3.active').data('method') || 'upi';
                var backendMethod = rawMethod;
                if(['upi','card','nb','wallets','phonepe','paytm'].includes(rawMethod)) {
                    backendMethod = 'zwitch';
                }
                $('#selected_payment_method').val(backendMethod);
                
                if (parseFloat($('#payamount').val()) <= 0) {
                    toastr.error('Please select a plan or enter an amount.');
                    return;
                }

                btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-2"></i> Processing...');

                var formData = $('#prcdtopayform').serialize();
                var baseUserDetails = <?php echo json_encode($userDetails, 15, 512) ?>;

                $.ajax({
                    url: '<?php echo e(route('user.addpayment', ['token' => session('token')])); ?>',
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.status === 200) {
                            if (response.zwitch_sdk) {
                                // Direct Zwitch (Open.money) SDK flow
                                Layer.checkout({
                                    token: response.zwitch_sdk.payment_token,
                                    accesskey: response.zwitch_sdk.access_key,
                                    theme: {
                                        logo: "<?php echo e($logo ? url($logo) : ''); ?>",
                                        color: "#3d9080",
                                        error_color: "#ff2b2b"
                                    }
                                }, function(layerResponse) {
                                    if (layerResponse.status === "captured") {
                                         window.location.href = '<?php echo e(route('payment-response')); ?>?paymentOption=zwitch&status=success&payment_id=' + layerResponse.payment_id + '&order_id=' + response.recordList.orderId + '&pay_id=' + response.recordList.id + '&amount=' + response.recordList.amount;
                                    } else if (layerResponse.status === "failed") {
                                         window.location.href = '<?php echo e(route('payment-response')); ?>?paymentOption=zwitch&status=failed&payment_id=' + layerResponse.payment_id + '&order_id=' + response.recordList.orderId + '&pay_id=' + response.recordList.id + '&amount=' + response.recordList.amount;
                                    } else {
                                        btn.prop('disabled', false).html(originalHtml);
                                    }
                                });
                            } else {
                                // Direct Gateway flow via payment-process
                                // 1. Hit the intermediate URL silently to set the session for 'pay_id'
                                $.get(response.url, function() {
                                    var paymentOption = $('#selected_payment_method').val();
                                    var finalAmt = $('#payamount').val();
                                    
                                    // Update userDetails amounts
                                    for(var curr in baseUserDetails.amounts) {
                                        baseUserDetails.amounts[curr] = finalAmt;
                                    }
                                    baseUserDetails.pay_id = response.recordList.id;
                                    baseUserDetails.paymentOption = paymentOption;

                                    // 2. Call the payment process logic
                                    $.ajax({
                                        url: '<?php echo e(route('payment-process')); ?>',
                                        type: 'POST',
                                        data: $.param({ paymentOption: paymentOption }) + '&' + $.param(baseUserDetails),
                                        success: function(procResponse) {
                                            try {
                                                var res = (typeof procResponse === 'string') ? JSON.parse(procResponse) : procResponse;
                                                
                                                if (res.payment_url) {
                                                    window.location.href = res.payment_url;
                                                } else if (res.payment_token) {
                                                    // Handle Zwitch response from payment-process
                                                    Layer.checkout({
                                                        token: res.payment_token,
                                                        accesskey: res.access_key,
                                                        theme: {
                                                            logo: "<?php echo e($logo ? url($logo) : ''); ?>",
                                                            color: "#3d9080",
                                                            error_color: "#ff2b2b"
                                                        }
                                                    }, function(layerResponse) {
                                                        if (layerResponse.status === "captured") {
                                                            window.location.href = '<?php echo e(route('payment-response')); ?>?paymentOption=zwitch&status=success&payment_id=' + layerResponse.payment_id + '&order_id=' + (res.order_id || '') + '&pay_id=' + (response.recordList ? response.recordList.id : '') + '&amount=' + (res.amount || '');
                                                        } else if (layerResponse.status === "failed") {
                                                            window.location.href = '<?php echo e(route('payment-response')); ?>?paymentOption=zwitch&status=failed&payment_id=' + layerResponse.payment_id + '&order_id=' + (res.order_id || '') + '&pay_id=' + (response.recordList ? response.recordList.id : '') + '&amount=' + (res.amount || '');
                                                        } else {
                                                            btn.prop('disabled', false).html(originalHtml);
                                                        }
                                                    });
                                                } else if (res.paypalUrl) {
                                                    window.location.href = res.paypalUrl;
                                                } else if (res.checkoutUrl) {
                                                    window.location.href = res.checkoutUrl;
                                                } else if (res.redirect_url) {
                                                    window.location.href = res.redirect_url;
                                                } else if (res.merchantForm) {
                                                    $('body').append(res.merchantForm);
                                                    $('body form').last().submit();
                                                } else {
                                                    window.location.href = response.url;
                                                }
                                            } catch(e) {
                                                if (procResponse.indexOf('<form') !== -1) {
                                                    $('body').html(procResponse);
                                                } else {
                                                    window.location.href = response.url;
                                                }
                                            }
                                        },
                                        error: function() {
                                            window.location.href = response.url;
                                        }
                                    });
                                });
                            }
                        } else {
                            toastr.error(response.message || 'Error occurred');
                            btn.prop('disabled', false).html(originalHtml);
                        }
                    },
                    error: function(xhr) {
                        toastr.error('Process failed. Please try again.');
                        btn.prop('disabled', false).html(originalHtml);
                    }
                });
            });
        });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/pages/wallet-recharge.blade.php ENDPATH**/ ?>