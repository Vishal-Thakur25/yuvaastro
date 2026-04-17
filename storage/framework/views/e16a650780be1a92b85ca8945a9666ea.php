<style>
    :root {
        --theme-purple: #6f42c1;
        --theme-purple-dark:#2a1c40;
        --theme-purple-light: #f3f0ff;
        --text-dark: #2c3e50;
        --text-muted: #6c757d;
        --border-color: #eaeaea;
    }
    .ib-km-breadcrumb { background: var(--theme-purple-dark); padding: 12px 0; }
    .ib-km-breadcrumb .breadcrumbs, .ib-km-breadcrumb a { color: rgba(255,255,255,0.85); text-decoration: none; font-size: 13px; }
    .ib-km-breadcrumb a:hover { color: #fff; }
    .ib-page-container { padding: 40px 0; }
    .ib-heading-box { margin-bottom: 25px; }
    .ib-heading-box h1 { font-weight: 800; color: var(--text-dark); font-size: 28px; margin-bottom: 5px; }
    .ib-heading-box p { color: var(--text-muted); font-size: 15px; margin: 0; }
    .ib-table-wrapper { background: #fff; border-radius: 16px; padding: 25px; box-shadow: 0 4px 25px rgba(0,0,0,0.04); border: 1px solid var(--border-color); }
    .ib-table-title { font-size: 20px; font-weight: 800; color: var(--theme-purple-dark); margin-bottom: 20px; border-bottom: 2px dashed var(--border-color); padding-bottom: 15px; }
    .ib-chat-table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
    .ib-chat-table th { background: var(--theme-purple-light); color: var(--theme-purple-dark); font-weight: 700; font-size: 13px; padding: 12px 20px; text-transform: uppercase; letter-spacing: 0.5px; border: none; }
    .ib-chat-table th:first-child { border-radius: 10px 0 0 10px; }
    .ib-chat-table th:last-child { border-radius: 0 10px 10px 0; }
    .ib-chat-table td { padding: 18px 20px; background: #fff; border-top: 1px solid var(--border-color); border-bottom: 1px solid var(--border-color); vertical-align: middle; transition: all 0.3s; }
    .ib-chat-table td:first-child { border-left: 1px solid var(--border-color); border-radius: 10px 0 0 10px; }
    .ib-chat-table td:last-child { border-right: 1px solid var(--border-color); border-radius: 0 10px 10px 0; }
    .ib-chat-table tr:hover td { background: var(--theme-purple-light); border-color: transparent; }
    .ib-row-name { font-size: 16px; font-weight: 700; color: var(--text-dark); margin-bottom: 5px; }
    .ib-row-meta { font-size: 13px; color: var(--text-muted); margin-top: 4px; }
    .ib-rate-receive { color: #28a745; font-weight: 700; font-size: 16px; }
    .ib-empty-state { text-align: center; padding: 40px 0; color: var(--text-muted); }
    .loadGiftItems a.selected { box-shadow: 0px 3px 6px rgba(111,66,193,0.2) !important; background: var(--theme-purple-light) !important; }
</style>
<?php $__env->startSection('content'); ?>
    <div class="ib-km-breadcrumb d-none d-md-block">
        <div class="container">
            <div class="row afterLoginDisplay">
                <div class="col-md-12 d-flex align-items-center">
                    <span class="breadcrumbs">
                        <a href="<?php echo e(route('front.astrologerindex')); ?>"><i class="fa fa-home"></i> Home</a>
                        <i class="fa fa-chevron-right mx-2" style="font-size:10px;opacity:.6"></i>
                        <a href="<?php echo e(route('front.getAstrologerChat')); ?>">My Chats</a>
                    </span>
                </div>
            </div>
        </div>
    </div>

 <div class="modal fade rounded modalcenter" id="puja_popup" tabindex="-1" aria-labelledby="myModel_puja_popup"
style="display: none;" aria-hidden="true">
<div class="modal-dialog">


    <form id="pujaForm">
        <div class="modal-content">
            <button type="button" class="close text-right mr-3 mt-1" data-dismiss="modal">×</button>
            <!-- Modal body -->
            <div class="modal-body px-0">
                <div class="position-relative  text-center w-100">
                    <h3 class="d-block font-weight-bold font-20" id="leave-expert-name">Send Puja</h3>

                </div>

                <?php if(count($pujas)>0): ?>

                <input type="hidden" name="astrologerId" value="<?php echo e(astroauthcheck()['astrologerId']); ?>">
                <input type="hidden" name="userId" value="">
                <input type="hidden" name="puja_id" value="">

                <div class="bg-white text-center p-2">
                    <div id="loadGiftItems" class="loadGiftItems d-flex flex-wrap" style="height: 400px;">
                        <?php $__currentLoopData = $pujas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $puja): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="loadGiftItem d-flex align-items-center justify-content-center"
                                id="user-puja-<?php echo e($puja->id); ?>" data-puja-id="<?php echo e($puja->id); ?>"  style="height: 150px;width: 50%;">
                                <a href="javascript:void(0)"
                                    style="width:100%;height:100%;max-width:100%;">
                                    <?php
                                    $firstImage = $puja->puja_images[0] ?? 'public/frontend/homeimage/360.png';
                                     ?>
                                    <img src="<?php echo e(full_asset_path($firstImage)); ?>" class="mt-1"
                                        style="width: 70px;height:70px;border-radius:15%">
                                    <p style="margin-bottom: 0;font-size:14px" class="gift-name text-wrap">
                                        <?php echo e(\Illuminate\Support\Str::limit($puja->puja_title, 58, '...')); ?></p>
                                    <p><?php echo e($currency->value); ?> <?php echo e($puja->puja_price); ?></p>
                                </a>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php else: ?>
                <p class="text-center p-5">No Puja Found</p>
                <?php endif; ?>
            </div>

            <?php if(count($pujas)>0): ?>
            <div class="d-flex align-items-center justify-content-center pb-4">
                    <a class="btn btn-Waitlist send-puja  active">Send</a>
            </div>
            <?php endif; ?>

        </div>
    </form>

</div>
</div>




    <div class="ib-page-container">
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div class="ib-heading-box">
                        <h1>My Chats</h1>
                        <p>Check your complete chat history here.</p>
                    </div>
                    <div class="ib-table-wrapper">
                        <h3 class="ib-table-title"><i class="fa-solid fa-comment-dots"></i> Chat History</h3>
                        <div class="table-responsive">
                            <table class="ib-chat-table">
                                <thead>
                                    <tr>
                                        <th>Transaction Details</th>
                                        <th>Chat Rate</th>
                                        <th>Send Puja</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $hasData = false; ?>
                                    <?php $__currentLoopData = $getAstrologerChat['recordList'][0]['chatHistory']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chatdata): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php if(!empty($chatdata)): ?>
                                            <?php $hasData = true; ?>
                                            <tr>
                                                <td>
                                                    <div class="ib-row-name">
                                                        <i class="fa-solid fa-message" style="color:var(--theme-purple);font-size:13px"></i>
                                                        &nbsp;Chat with <?php echo e($chatdata['name']); ?> for <?php echo e($chatdata['totalMin']); ?> minutes
                                                    </div>
                                                    <div class="ib-row-meta"><i class="fa-regular fa-clock"></i>&nbsp;<?php echo e(date('j-F-Y H:i a', strtotime($chatdata['created_at']))); ?></div>
                                                    <div class="mt-1">
                                                        <span style="display:inline-block;padding:3px 10px;background:rgba(40,167,69,0.1);color:#28a745;border-radius:50px;font-size:11px;font-weight:700;text-transform:uppercase;">Completed</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="ib-rate-receive">(+) <?php echo e($currency['value']); ?><?php echo e(number_format($chatdata['deduction'],2)); ?></div>
                                                </td>
                                                <td>
                                                    <a data-target="#puja_popup" data-user-id="<?php echo e($chatdata['userId']); ?>" data-toggle="modal" class="btn btn-chat pujapopup">Puja</a>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php if(!$hasData): ?>
                                    <tr><td colspan="3" class="ib-empty-state">No chat records found in your history.</td></tr>
                                    <?php endif; ?>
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
        $(document).ready(function() {
            $('.loadGiftItems a').on('click', function(e) {
                e.preventDefault(); // Prevent default anchor behavior

                $('.loadGiftItems a').removeClass('selected');

                $(this).addClass('selected');

                // Get the puja-id from the parent div
                var selectedPujaId = $(this).closest('div').data('puja-id');
                $('input[name="puja_id"]').val(selectedPujaId);
            });

            $('.pujapopup').on('click',function(e){
                e.preventDefault();
                $('.loadGiftItems a').removeClass('selected');
                var selectedUserId = $(this).data('user-id');
                $('input[name="userId"]').val(selectedUserId);
            })
        });
</script>

<script>
      $('.send-puja').click(function(e) {
                e.preventDefault();
                    // Check if a puja is selected
                var pujaId = $('input[name="puja_id"]').val();
                if (!pujaId) {
                    toastr.error('Please select a puja first');
                    return false;
                }
                var formData = $('#pujaForm').serialize();
                $.ajax({
                    url: "<?php echo e(route('api.sendPujatoUser')); ?>",
                    type: 'POST',
                    data: formData,
                    success: function(response) {
                        toastr.success('Puja Sent Successfully');
                        $('#puja_popup').modal('hide');
                    },
                    error: function(xhr, status, error) {
                        var response = JSON.parse(xhr.responseText);
                        toastr.error(response.message);
                    }
                });
            });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('frontend.astrologers.layout.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Vishal Singh\Downloads\yuvaastroupdate\resources\views/frontend/astrologers/pages/astrologer-chats.blade.php ENDPATH**/ ?>