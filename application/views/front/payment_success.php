<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
<style>
    .paymentbox.text-center {
    text-align: center;
    margin: auto;
    display: flex;
    flex-direction: column;
    align-items: center;
}

button#rzp-button1 {
    margin-top: 40px;
    font-size: 21px;
    background: #0a475f;
    color: #fff;
    padding: 10px 19px;
    border: none;
    border-radius: 5%;
        cursor: pointer;
}
</style>
<div class="paymentbox text-center">
    <img src="<?= base_url('assets/images/logo-proclee.png') ?>" class="img-fluid">
    <button class="btn" id="rzp-button1">Thank You For Contacting Proclee!</button>
    <br>
    <p>Note: The verification report will be sent on your email id and mobile no.!</p>
    <div style="text-align: center; margin-top: 50px;">
        <p>Redirecting in <span id="countdown">10</span> seconds...</p>
    </div>

</div>

<script>
    // Set the initial countdown value
    let countdownValue = 10;

    // Function to update the countdown and redirect after 0 seconds
    function updateCountdown() {
        document.getElementById('countdown').textContent = countdownValue;
        if (countdownValue === 0) {
            // Change the URL to the desired destination
            window.location.href = '<?php echo base_url("certificate") ?>';
        } else {
            countdownValue--;
            // Call the function again after 1 second
            setTimeout(updateCountdown, 1000);
        }
    }

    // Initial call to start the countdown
    updateCountdown();
</script>




