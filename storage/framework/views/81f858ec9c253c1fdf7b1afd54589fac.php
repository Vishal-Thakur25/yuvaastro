<style>
    :root {
        --theme-purple: #6f42c1;
        --theme-purple-dark:#2a1c40;
        --theme-purple-light: #f3f0ff;
        --text-dark: #2c3e50;
        --text-muted: #6c757d;
        --border-color: #eaeaea;
    }
    .table-container { max-height: 400px; overflow-y: auto; }
    /* Breadcrumb */
    .ib-km-breadcrumb { background: var(--theme-purple-dark); padding: 12px 0; }
    .ib-km-breadcrumb .breadcrumbs, .ib-km-breadcrumb a { color: rgba(255,255,255,0.85); text-decoration: none; font-size: 13px; }
    .ib-km-breadcrumb a:hover { color: #fff; }
    /* Wallet Stats */
    .ib-wallet-stat-card { background:#fff; border:1px solid var(--border-color); border-radius:16px; padding:20px 24px; box-shadow:0 4px 18px rgba(111,66,193,0.07); display:flex; align-items:center; gap:16px; transition:all 0.3s; }
    .ib-wallet-stat-card:hover { box-shadow:0 8px 25px rgba(111,66,193,0.15); transform:translateY(-3px); border-color:var(--theme-purple); }
    .ib-wallet-stat-icon { width:52px; height:52px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:22px; }
    .ib-stat-balance .ib-wallet-stat-icon { background:var(--theme-purple-light); color:var(--theme-purple); }
    .ib-stat-earning .ib-wallet-stat-icon { background:rgba(23,162,184,0.1); color:#17a2b8; }
    .ib-stat-withdraw .ib-wallet-stat-icon { background:rgba(40,167,69,0.1); color:#28a745; }
    .ib-stat-pending .ib-wallet-stat-icon { background:rgba(255,193,7,0.15); color:#856404; }
    .ib-wallet-stat-value { font-size:22px; font-weight:800; color:var(--text-dark); line-height:1.2; }
    .ib-wallet-stat-label { font-size:13px; color:var(--text-muted); }
    /* Heading */
    .ib-wallet-heading h1 { font-weight:800; color:var(--text-dark); font-size:28px; margin-bottom:5px; }
    .ib-wallet-heading p { color:var(--text-muted); font-size:15px; }
    /* Withdraw Button */
    .ib-withdraw-btn { background: linear-gradient(135deg, var(--theme-purple), var(--theme-purple-dark)); color:#fff; border:none; border-radius:50px; padding:10px 24px; font-weight:700; font-size:14px; transition:all 0.25s; }
    .ib-withdraw-btn:hover { opacity:0.9; color:#fff; }
</style>

<?php

use Symfony\Component\HttpFoundation\Session\Session;
$session = new Session();
$token = $session->get('astrotoken');

?>
<?php $__env->startSection('content'); ?>
    <div class="ib-km-breadcrumb d-none d-md-block">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">
                    <span class="breadcrumbs">
                        <a href="<?php echo e(route('front.astrologerindex')); ?>"><i class="fa fa-home"></i> Home</a>
                        <i class="fa fa-chevron-right mx-2" style="font-size:10px;opacity:.6"></i>
                        <a href="<?php echo e(route('front.getAstrologerWallet')); ?>">My Wallet</a>
                    </span>
                </div>
            </div>
        </div>
    </div>

    

    <div class="modal fade rounded mt-2 mt-md-5 " id="withdraw" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title font-weight-bold">
                        Withdrawal Form
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body pt-0 pb-0">
                    <div class="bg-white body">
                        <div class="row ">

                            <div class="col-lg-12 col-12 ">
                                <div class="mb-3 ">

                                    <form class="px-3 font-14" method="post" id="withdrawForm">
                                        <div class="row">
                                            <div class="col-12 col-md-12 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="Amount">Amount<span class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                           id="Amount" name="withdrawAmount" placeholder="Enter Amount"
                                                           type="text" required
                                                          >
                                                          <input type="hidden" name="astrologerId" value="<?php echo e(astroauthcheck()['astrologerId']); ?>">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-12 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="Method">Method<span class="color-red">*</span></label>
                                                    <div style="display: flex; gap: 10px;">
                                                        <?php $__currentLoopData = $withdrawMethod; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <div>
                                                                <input type="radio" name="paymentMethod" value="<?php echo e($method->method_id); ?>" id="method_<?php echo e($method->id); ?>" class="method-radio" data-method-id="<?php echo e($method->method_id); ?>" required>
                                                                <label for="method_<?php echo e($method->id); ?>"><?php echo e($method->method_name); ?></label>
                                                            </div>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="bankDetails" class="col-12 col-md-12 py-2" style="display: none;">
                                                <div class="form-group mb-0">
                                                    <label for="AccountNumber">Account Number<span class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                           id="AccountNumber" name="accountNumber" value="<?php echo e($getAstrologer['recordList'][0]['accountNumber']); ?>" placeholder="Enter Account Number"
                                                           type="text">
                                                </div>
                                                <div class="form-group mb-0">
                                                    <label for="IFSCCode">IFSC Code<span class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                           id="ifscCode" name="ifscCode" value="<?php echo e($getAstrologer['recordList'][0]['ifscCode']); ?>" placeholder="Enter IFSC Code"
                                                           type="text">
                                                </div>
                                                <div class="form-group mb-0">
                                                    <label for="HolderName">Holder Name<span class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                           id="HolderName" name="accountHolderName"  value="<?php echo e($getAstrologer['recordList'][0]['accountHolderName']); ?>" placeholder="Enter Holder Name"
                                                           type="text">
                                                </div>
                                            </div>

                                            <div id="upiDetails" class="col-12 col-md-12 py-2" style="display: none;">
                                                <div class="form-group mb-0">
                                                    <label for="UPIId">UPI Id<span class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                           id="UPIId" name="upiId" value="<?php echo e($getAstrologer['recordList'][0]['upi']); ?>" placeholder="Enter UPI Id"
                                                           type="text">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-12 py-3">
                                            <div class="row">
                                                <div class="col-12 pt-md-3 text-center mt-2">
                                                    <button class="font-weight-bold ml-0 w-100 btn btn-chat"
                                                            id="withdrawalloader" type="button" style="display:none;"
                                                            disabled>
                                                        <span class="spinner-border spinner-border-sm" role="status"
                                                              aria-hidden="true"></span> Loading...
                                                    </button>
                                                    <button type="submit"
                                                            class="btn btn-block btn-chat px-4 px-md-5 mb-2"
                                                            id="withdrawalbtn">Send Withdraw Request</button>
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

    

    

    <div class="modal fade rounded mt-2 mt-md-5 " id="editwithdraw" tabindex="-1" role="dialog"
        aria-labelledby="myLargeModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-md modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">

                    <h4 class="modal-title font-weight-bold">
                       Edit Withdrawal Form
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body pt-0 pb-0">
                    <div class="bg-white body">
                        <div class="row ">

                            <div class="col-lg-12 col-12 ">
                                <div class="mb-3 ">

                                    <form class="px-3 font-14" method="post" id="editwithdrawForm">
                                        <div class="row">
                                            <div class="col-12 col-md-12 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="Amount">Amount<span class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                           id="Amount" name="withdrawAmount" placeholder="Enter Amount"
                                                           type="text"
                                                          >
                                                          <input type="hidden" name="astrologerId" value="<?php echo e(astroauthcheck()['astrologerId']); ?>">
                                                          <input type="hidden" name="id" value="<?php echo e($method->id); ?>">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-12 py-2">
                                                <div class="form-group mb-0">
                                                    <label for="Method">Method<span class="color-red">*</span></label>
                                                    <div style="display: flex; gap: 10px;">
                                                        <?php $__currentLoopData = $withdrawMethod; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <div>
                                                                <input type="radio" name="paymentMethod" value="<?php echo e($method->method_id); ?>" id="method_<?php echo e($method->id); ?>" class="method-radio" data-method-id="<?php echo e($method->method_id); ?>">
                                                                <label for="method_<?php echo e($method->id); ?>"><?php echo e($method->method_name); ?></label>
                                                            </div>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>
                                                </div>
                                            </div>

                                            <div id="bankDetails" class="col-12 col-md-12 py-2" style="display: none;">
                                                <div class="form-group mb-0">
                                                    <label for="AccountNumber">Account Number<span class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                           id="AccountNumber" name="accountNumber" placeholder="Enter Account Number"
                                                           type="text">
                                                </div>
                                                <div class="form-group mb-0">
                                                    <label for="IFSCCode">IFSC Code<span class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                           id="IFSCCode" name="ifscCode" placeholder="Enter IFSC Code"
                                                           type="text">
                                                </div>
                                                <div class="form-group mb-0">
                                                    <label for="HolderName">Holder Name<span class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                           id="HolderName" name="accountHolderName" placeholder="Enter Holder Name"
                                                           type="text">
                                                </div>
                                            </div>

                                            <div id="upiDetails" class="col-12 col-md-12 py-2" style="display: none;">
                                                <div class="form-group mb-0">
                                                    <label for="UPIId">UPI Id<span class="color-red">*</span></label>
                                                    <input class="form-control border-pink matchInTxt shadow-none"
                                                           id="UPIId" name="upiId" placeholder="Enter UPI Id"
                                                           type="text">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-12 py-3">
                                            <div class="row">
                                                <div class="col-12 pt-md-3 text-center mt-2">
                                                    <button class="font-weight-bold ml-0 w-100 btn btn-chat"
                                                            id="editwithdrawalloader" type="button" style="display:none;"
                                                            disabled>
                                                        <span class="spinner-border spinner-border-sm" role="status"
                                                              aria-hidden="true"></span> Loading...
                                                    </button>
                                                    <button type="submit"
                                                            class="btn btn-block btn-chat px-4 px-md-5 mb-2"
                                                            id="editwithdrawalbtn">Edit Withdraw Request</button>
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

    

    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <!-- Wallet Heading -->
                <div class="ib-wallet-heading mb-4">
                    <h1>My Wallet</h1>
                    <p>Check your balance and see your complete transaction history here.</p>
                </div>
                <!-- Stat Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3 col-6">
                        <div class="ib-wallet-stat-card ib-stat-balance">
                            <div class="ib-wallet-stat-icon"><i class="fa-solid fa-wallet"></i></div>
                            <div>
                                <div class="ib-wallet-stat-value" id="wallbalance">
                                    <?php if($walletType == 'coin'): ?><img src="<?php echo e(asset($coinIcon)); ?>" width="16"><?php else: ?><?php echo e($currency['value']); ?><?php endif; ?>
                                    <?php echo e($getProfile['data']['totalWalletAmount']); ?>

                                </div>
                                <div class="ib-wallet-stat-label">Current Balance</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="ib-wallet-stat-card ib-stat-earning">
                            <div class="ib-wallet-stat-icon"><i class="fa-solid fa-arrow-trend-up"></i></div>
                            <div>
                                <div class="ib-wallet-stat-value">
                                    <?php if($walletType == 'coin'): ?><img src="<?php echo e(asset($coinIcon)); ?>" width="16"><?php else: ?><?php echo e($currency['value']); ?><?php endif; ?>
                                    <?php echo e($withdrawlrequest['recordList']['totalEarning']); ?>

                                </div>
                                <div class="ib-wallet-stat-label">Total Earning</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="ib-wallet-stat-card ib-stat-withdraw">
                            <div class="ib-wallet-stat-icon"><i class="fa-solid fa-money-bill-transfer"></i></div>
                            <div>
                                <div class="ib-wallet-stat-value">
                                    <?php if($walletType == 'coin'): ?><img src="<?php echo e(asset($coinIcon)); ?>" width="16"><?php else: ?><?php echo e($currency['value']); ?><?php endif; ?>
                                    <?php echo e($withdrawlrequest['recordList']['withdrawAmount']); ?>

                                </div>
                                <div class="ib-wallet-stat-label">Total Withdrawal</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="ib-wallet-stat-card ib-stat-pending">
                            <div class="ib-wallet-stat-icon"><i class="fa-solid fa-clock"></i></div>
                            <div>
                                <div class="ib-wallet-stat-value">
                                    <?php if($walletType == 'coin'): ?><img src="<?php echo e(asset($coinIcon)); ?>" width="16"><?php else: ?><?php echo e($currency['value']); ?><?php endif; ?>
                                    <?php echo e($withdrawlrequest['recordList']['totalPending']); ?>

                                </div>
                                <div class="ib-wallet-stat-label">Total Pending</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Action Buttons -->
                <div class="d-flex gap-2 flex-wrap mb-4 withdrawButton">
                    <a class="ib-withdraw-btn" data-toggle="modal" data-target="#withdraw" id="btnWithdrawMoney">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i> Withdraw Money
                    </a>
                    <a href="<?php echo e(route('front.AstrologerWalletRecharge')); ?>" class="ib-withdraw-btn" id="btnAddMoney" style="background:linear-gradient(135deg,#28a745,#1e7e34);">
                        <i class="fa-solid fa-plus"></i> Add Money
                    </a>
                </div>

                    <div class="d-flex flex-nowrap nav nav-tabs">
                        <a data-toggle="tab" id="paymentLog" href="#paymentLogsTable"
                            class="text-decoration-none  colorbrown weight500 py-2 py-sm-3 px-2 px-sm-3 d-inline-block border-bottom borderbrown">
                            Payment Logs
                        </a>
                        <a data-toggle="tab" id="walletTransaction" href="#walletTransactionTable"
                            class="text-decoration-none text-dark py-2 py-sm-3 px-2 px-sm-3 d-inline-block">
                            Wallet Transaction
                        </a>
                        <a data-toggle="tab" id="withdrawTransaction" href="#withdrawTransactionTable"
                            class="text-decoration-none text-dark py-2 py-sm-3 px-2 px-sm-3 d-inline-block">
                            Withdraw Request
                        </a>
                    </div>



                    <div class="tab-content mt-3">
                        <div class="table-responsive  tab-pane fade show active" id="paymentLogsTable">
                            <div class="row pt-1 pb-3" id="historydate">
                                <div class="col-md-12">
                                    <h3 class="font16 font-weight-bold py-4">Payment Logs</h3>

                                </div>
                            </div>
                            <div class="table-container">
                            <table class="table">
                                <!-- Payment Logs Table Content -->
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Payment Mode</th>
                                        <th>Amount</th>
                                        <th>Cashback Amount</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $getAstrologer['recordList'][0]['payment']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $walletdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(!empty($walletdata)): ?>
                                            <tr>
                                                <td><?php echo e($walletdata['orderId']); ?></td>
                                                <td><?php echo e($walletdata['paymentMode']); ?></td>
                                                <td>(+) 
                                                    <?php if($walletType == 'coin'): ?>
                                                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                                    <?php else: ?>
                                                        <?php echo e($currency['value']); ?>

                                                    <?php endif; ?>
                                                    <?php echo e(number_format($walletdata['amount'], 2)); ?>

                                                </td>
                                                <td>(+) 
                                                    <?php if($walletType == 'coin'): ?>
                                                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                                    <?php else: ?>
                                                        <?php echo e($currency['value']); ?>

                                                    <?php endif; ?>
                                                    <?php echo e(number_format($walletdata['cashback_amount'], 2)); ?>

                                                </td>
                                                <?php if($walletdata['paymentStatus'] == 'success'): ?>
                                                    <td class="text-success"><?php echo e($walletdata['paymentStatus']); ?></td>
                                                <?php else: ?>
                                                    <td class="text-danger"><?php echo e($walletdata['paymentStatus']); ?></td>
                                                <?php endif; ?>
                                                <td><?php echo e(date("d-m-Y h:i a" , strtotime($walletdata['created_at']))); ?></td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                        </div>

                        <div class="table-responsive  tab-pane fade" id="walletTransactionTable">
                            <div class="row pt-1 pb-3" id="historydate">
                                <div class="col-md-12">
                                    <h3 class="font16 font-weight-bold py-4">Transaction History</h3>

                                </div>
                            </div>
                            <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Transaction Details</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $getAstrologer['recordList'][0]['wallet']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $walletdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(!empty($walletdata)): ?>
                                            <tr>
                                                <td>
                                                    <div>
                                                        <h5>
                                                            <?php if($walletdata['transactionType'] == 'Call' || $walletdata['transactionType'] == 'Chat' || $walletdata['transactionType'] == 'VideoCall'): ?>
                                                                <?php echo e($walletdata['transactionType']); ?> with
                                                                <?php echo e($walletdata['name']?:'User'); ?> for
                                                                <?php echo e($walletdata['totalMin']); ?> minutes
                                                            <?php elseif($walletdata['transactionType'] == 'astromallOrder' && $walletdata['isCredit']==0): ?>
                                                                Product Ordered
                                                            <?php elseif($walletdata['transactionType'] == 'courseOrder' && $walletdata['isCredit']==0): ?>
                                                                Course Purchased
                                                            <?php elseif($walletdata['transactionType'] == 'pujaOrder' && $walletdata['isCredit']==1): ?>
                                                                Puja Ordered Recevied
                                                            <?php elseif($walletdata['transactionType'] == 'astromallOrder' && $walletdata['isCredit']==1): ?>
                                                            Product Cancelled
                                                            <?php elseif($walletdata['transactionType'] == 'Gift'): ?>
                                                                Received <?php echo e($walletdata['transactionType']); ?> From
                                                                <?php echo e($walletdata['name']); ?>

                                                            <?php elseif($walletdata['transactionType'] == 'ProductRefCommission'): ?>
                                                            Commission received for the product referred to
                                                            <?php echo e($walletdata['productRefName'] ?:'User'); ?>

                                                            <?php else: ?>
                                                                <?php echo e($walletdata['transactionType']); ?> Received
                                                            <?php endif; ?>
                                                        </h5>
                                                    </div>
                                                    <div class="font-12 text-muted">
                                                        <?php echo e(date('d-m-Y h:i a', strtotime($walletdata['created_at']))); ?>

                                                    </div>
                                                </td>
                                                <?php if($walletdata['transactionType'] == 'Cashback'): ?>
                                                <td class="text-success">
                                                    <div class="font-medium">(+) 
                                                        <?php if($walletType == 'coin'): ?>
                                                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                                    <?php else: ?>
                                                        <?php echo e($currency['value']); ?>

                                                    <?php endif; ?>
                                                <?php echo e($walletdata['amount']); ?></div>
                                                </td>
                                                <?php elseif($walletdata['transactionType'] == 'KundliView' || $walletdata['transactionType'] == 'courseOrder'): ?>
                                                <td class="text-danger">
                                                    <div class="font-medium">(-) 
                                                        <?php if($walletType == 'coin'): ?>
                                                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                                    <?php else: ?>
                                                        <?php echo e($currency['value']); ?>

                                                    <?php endif; ?>
                                                <?php echo e(number_format($walletdata['amount'],2)); ?></div>
                                                </td>

                                                <?php elseif($walletdata['transactionType'] == 'astromallOrder' && $walletdata['isCredit']==1): ?>
                                                <td class="text-success">
                                                    <div class="font-medium">(+) 
                                                        <?php if($walletType == 'coin'): ?>
                                                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                                    <?php else: ?>
                                                        <?php echo e($currency['value']); ?>

                                                    <?php endif; ?>
                                                <?php echo e(number_format($walletdata['amount'],2)); ?></div>
                                                </td>
                                                 <?php else: ?>
                                                 <td class="text-success">
                                                    <div class="font-medium">(+) 
                                                        <?php if($walletType == 'coin'): ?>
                                                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                                    <?php else: ?>
                                                        <?php echo e($currency['value']); ?>

                                                    <?php endif; ?>
                                                <?php echo e(number_format($walletdata['amount'],2)); ?></div>
                                                </td>
                                                 <?php endif; ?>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                        </div>
                        <div class="table-responsive  tab-pane fade" id="withdrawTransactionTable">
                            <div class="row pt-1 pb-3" id="historydate">
                                <div class="col-md-12">
                                    <h3 class="font16 font-weight-bold py-4">Withdrawal History</h3>

                                </div>
                            </div>
                            <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>

                                        <th>Amount</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th class="text-center">Edit</th>
                                        <th class="text-center">Note</th>
                                    </tr>
                                </thead>
                                <tbody>
                                     <?php $__currentLoopData = $withdrawlrequest['recordList']['withdrawl']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $withdrawl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(!empty($withdrawl)): ?>

                                            <tr>
                                                <td><?php if($walletType == 'coin'): ?>
                                                        <img src="<?php echo e(asset($coinIcon)); ?>" alt="Wallet Icon" width="15">
                                                    <?php else: ?>
                                                        <?php echo e($currency['value']); ?>

                                                    <?php endif; ?>
                                                    <?php echo e(number_format($withdrawl['withdrawAmount'], 2)); ?>

                                                </td>
                                                <td><?php echo e(date("d-m-Y h:i a" ,strtotime($withdrawl['created_at']))); ?></td>


                                                <?php if($withdrawl['status'] == 'Pending'): ?>
                                                    <td class="text-warning"><?php echo e($withdrawl['status']); ?></td>
                                                <?php elseif($withdrawl['status'] == 'Cancelled'): ?>
                                                    <td class="text-danger"><?php echo e($withdrawl['status']); ?></td>
                                                    <?php else: ?>
                                                    <td class="text-success"><?php echo e($withdrawl['status']); ?></td>
                                                <?php endif; ?>
                                                <?php if($withdrawl['status'] == 'Pending'): ?>
                                                <td class="text-center">

                                                    <a data-toggle="modal"  data-target="#editwithdraw" id="editwithdraw"  class="btn btn-chat editwithdraw" data-field='<?php echo json_encode($withdrawl, 15, 512) ?>'>Edit</a>
                                                </td>
                                                <?php else: ?>
                                                <td class="text-center">-</td>
                                                <?php endif; ?>

                                                <td class="text-nowrap text-center"><?php echo e($withdrawl['Note']); ?>

                                                </td>

                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>

<script>
    $(document).ready(function(){
        $("#paymentLog").on('click',function(){
            $('#paymentLog').addClass("border-bottom borderbrown colorbrown");
            $('#paymentLog').removeClass("text-dark");
            $('#walletTransaction').removeClass("border-bottom borderbrown colorbrown");
            $('#walletTransaction').addClass("text-dark");
            $('#withdrawTransaction').removeClass("border-bottom borderbrown colorbrown");
            $('#withdrawTransaction').addClass("text-dark");
        });

        $("#walletTransaction").on('click',function(){
            $('#walletTransaction').addClass("border-bottom borderbrown colorbrown ");
            $('#walletTransaction').removeClass("text-dark");
            $('#paymentLog').removeClass("border-bottom borderbrown colorbrown");
            $('#paymentLog').addClass("text-dark");
            $('#withdrawTransaction').removeClass("border-bottom borderbrown colorbrown");
            $('#withdrawTransaction').addClass("text-dark");
        });

        $("#withdrawTransaction").on('click',function(){
            $('#withdrawTransaction').addClass("border-bottom borderbrown colorbrown ");
            $('#withdrawTransaction').removeClass("text-dark");
            $('#paymentLog').removeClass("border-bottom borderbrown colorbrown");
            $('#paymentLog').addClass("text-dark");
            $('#walletTransaction').removeClass("border-bottom borderbrown colorbrown");
            $('#walletTransaction').addClass("text-dark");
        });
    });
</script>
<script>



    $(document).ready(function() {
        $('input[name="paymentMethod"]').change(function() {
            var methodId = $(this).data('method-id');
            var modal = (this).closest('.modal');
            $('#bankDetails',modal).hide();
            $('#upiDetails',modal).hide();

            if (methodId == '1') {
                $('#bankDetails',modal).show();
            } else if (methodId == '2') {
                $('#upiDetails',modal).show();
            }
        });
    });
    </script>

<script>
    $(document).ready(function() {
        $('#withdrawalbtn').click(function(e) {
            // var form = document.getElementById('frmUpdateProfile');
            // if (form.checkValidity() === false) {
            //     form.reportValidity();
            //     return;
            // }
            e.preventDefault();
            $('#withdrawalbtn').hide();
                $('#withdrawalloader').show();
                setTimeout(function() {
                    $('#withdrawalbtn').show();
                    $('#withdrawalloader').hide();
                }, 3000);
            var formData = $('#withdrawForm').serialize();
            $.ajax({
                url: "<?php echo e(route('api.sendWithdrawRequest', ['token' => $token])); ?>",
                type: 'POST',
                data: formData,
                success: function(response) {
                    toastr.success('Withdrawal Request Sent Successfully')
                    window.location.reload();
                    // console.log(response);
                },

                error: function(xhr, status, error) {
                    toastr.error(xhr.responseText);
                }
            });
        });
    });
</script>
<script>
     $(document).on('click','.editwithdraw',function(e){
        var fields = $(this).data('field');
        $('#editwithdraw [name="withdrawAmount"]').val(fields.withdrawAmount);
        $('#editwithdraw [name="paymentMethod"][value="'+fields.paymentMethod+'"]').click();
        $('#editwithdraw [name="accountNumber"]').val(fields.accountNumber);
        $('#editwithdraw [name="accountNumber"]').val(fields.accountNumber);
        $('#editwithdraw [name="accountHolderName"]').val(fields.accountHolderName);
        $('#editwithdraw [name="ifscCode"]').val(fields.ifscCode);
        $('#editwithdraw [name="upiId"]').val(fields.upiId);
        $('#editwithdraw [name="astrologerId"]').val(fields.astrologerId);
        $('#editwithdraw [name="id"]').val(fields.id);
        });
</script>
<script>
    $(document).ready(function() {
        $('#editwithdrawalbtn').click(function(e) {
            e.preventDefault();
            $('#editwithdrawalbtn').hide();
                $('#editwithdrawalloader').show();
                setTimeout(function() {
                    $('#editwithdrawalbtn').show();
                    $('#editwithdrawalloader').hide();
                }, 3000);

            var formData = $('#editwithdrawForm').serialize();
            // console.log(formData);return false;

            $.ajax({
                url: "<?php echo e(route('api.updateWithdrawRequest', ['token' => $token])); ?>",
                type: 'POST',
                data: formData,
                success: function(response) {
                    toastr.success('Withdrawal Request Updated Successfully')
                    window.location.reload();
                    // console.log(response);
                },

                error: function(xhr, status, error) {
                    toastr.error(xhr.responseText);
                }
            });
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
                // document.getElementById('bankName').value = data.BANK;
                // document.getElementById('bankBranch').value = data.BRANCH;
            })
            .catch(error => {
                alert(`There was a problem with the fetch operation: ${error}`);
            });
    } else {
        alert('Wrong IFSC code, please try again with the correct code');
    }
});
</script>



<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.astrologers.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/astrologers/pages/astrologer-wallet.blade.php ENDPATH**/ ?>