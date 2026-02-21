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
    <button class="btn" id="rzp-button1">Your Payment has been 
    Cancelled</button>
</div>
<script>
    window.onload = function(e){ 
        setTimeout(function() {
            window.location.href='<?php echo base_url("certificates") ?>';
        },1000);
    
 }
</script>


