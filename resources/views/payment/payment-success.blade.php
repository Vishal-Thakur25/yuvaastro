<?php
// include header file
// include 'header.php';
define('PAY_PAGE_CONFIG', config('paypage-payment'));
// Get config data
$configData = configItem();
?>
<!DOCTYPE html>
<!-- Html Start -->
<html>
<!-- Head Start -->

<head>
    <!-- Page Title -->
    <title>Pay Page</title>
    <!-- /Page Title -->
    <!-- Load load bootstrap and fontawesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- /Load load bootstrap and fontawesome -->
</head>
<!-- /Head End -->
<!-- Body Start -->
@php
    if (!isset($redirectUrl)) {
        if(astroauthcheck()){
            $redirectUrl = route('front.getAstrologerWallet');
        } else {
            $redirectUrl = route('front.getMyWallet');
        }
    }
@endphp

<body>
    <div class="text-center mt-5">
        <div class="col-lg-12 text-center">
            <!-- Thanks message -->
            <h3>Thanks for your payment</h3>
            <!-- Success Icon -->
            <i class="fa fa-check-square-o fa-5x text-success"></i>
            <!-- /Success Icon -->
            <h1>Payment succeed</h1>
            @if (!empty($pendingAstromallOrder['success']))
                <p class="mt-3 text-success font-weight-bold">Your order has been placed successfully.</p>
            @elseif (!empty($pendingAstromallOrder['message']))
                <p class="mt-3 text-warning font-weight-bold">{{ $pendingAstromallOrder['message'] }}</p>
            @endif

            @if (!empty($pendingPujaOrder['success']))
                <p class="mt-3 text-success font-weight-bold">Your booking has been confirmed successfully.</p>
            @elseif (!empty($pendingPujaOrder['message']))
                <p class="mt-3 text-warning font-weight-bold">{{ $pendingPujaOrder['message'] }}</p>
            @endif
            <!-- /Thanks message -->
            <p>You will be redirected in <span id="countdown">5</span> seconds...</p>
            <!-- URL for back to checkout form -->
            <a href="<?= $redirectUrl ?>" title="Back to Checkout Form">Back to Checkout Form</a>
            <!-- /URL for back to checkout form -->
        </div>
    </div>

    <script>
        let countdown = 5;
        const countdownElement = document.getElementById("countdown");

        @if(!empty($isGroupPuja) && !empty($pendingPujaOrder['success']))
            countdown = 10; // Give user more time to see the modal
            Swal.fire({
                title: 'Participated!',
                text: 'You have participated!! Our team will connect with you soon',
                icon: 'success',
                confirmButtonColor: '#3e2a5e',
                confirmButtonText: 'Great!'
            });
        @endif

        const timer = setInterval(() => {
            countdown--;
            if (countdownElement) {
                countdownElement.textContent = countdown;
            }
            if (countdown <= 0) {
                clearInterval(timer);
                window.location.href = "<?= $redirectUrl ?>";
            }
        }, 1000);
    </script>
</body>

<!-- /Body Start -->

<script>
      setTimeout(function() {
        if (window.opener) {
            window.close();
        }
    }, 3000);  // Close after 5 seconds
</script>


</html>
<!-- /Html End -->
