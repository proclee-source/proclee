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
<?php
// require(APPPATH.'/third_party/raz/vendor/razorpay/razorpay/Razorpay.php');
require(APPPATH.'/third_party/raz/vendor/autoload.php');

use Razorpay\Api\Api;

$api = new Api(RAZOR_PAY_KEY_ID, RAZOR_KEY_SCRIPT);
    $orderData = [
        'receipt'         => $payment->order_id,
        'amount'          => $payment->amount*100, // 39900 rupees in paise
        'currency'        => RAZOR_PAY_CURRENCY
    ];
$razorpayOrder = $api->order->create($orderData);
// var_dump($razorpayOrder);
?>
<!--<div class="paymentbox text-center">-->
<!--    <img src="<?//= base_url('assets/images/logo-proclee.png') ?>" class="img-fluid">-->
<!--    <button class="btn" id="rzp-button1">Pay Now</button>-->
<!--</div>-->
<form action="<?= base_url('Welcome/paymentvarify') ?>" method="get" id="myForm">
   
    <input type="hidden" value="" id="paymentid" name="payment_id" />
</form>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    "key": "<?= RAZOR_PAY_KEY_ID ?>", // Enter the Key ID generated from the Dashboard
    "amount": <?= $razorpayOrder->amount ?>, // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise
    "currency": "<?= $razorpayOrder->currency ?>",
    "name": "Proclee",
    "description": "",
    "image": "https://res.cloudinary.com/proclee-insignia/image/upload/c_scale,h_80/v1/proclee/309604173",
    "order_id":"<?= $razorpayOrder->id ?>", //This is a sample Order ID. Pass the `id` obtained in the response of Step 1
    "handler": function (response){
        // document.getElementById('payment_id').value=response.razorpay_payment_id;
        document.getElementById("paymentid").value =response.razorpay_payment_id
        document.getElementById("myForm").submit();
        // alert(response.razorpay_payment_id);
        // alert(response.razorpay_order_id);
        // alert(response.razorpay_signature)
    },
   
    "prefill": {
        "name": "<?= $payment->name ?>",
        "email": "<?= $payment->email ?>",
        "contact": "<?= $payment->mobile ?>"
    },
    "notes": {
        "address": "Razorpay Corporate Office"
    },
    "theme": {
        "color": "#3399cc"
    }
};
options.modal = {
        ondismiss: function() {
        
        window.location = '<?=base_url("welcome/certifiate_cancel")?>';
        },
        // Boolean indicating whether pressing escape key
        // should close the checkout form. (default: true)
        escape: true,
        // Boolean indicating whether clicking translucent blank
        // space outside checkout form should close the form. (default: false)
        backdropclose: false
    };
var rzp1 = new Razorpay(options);
// document.getElementById('rzp-button1').onclick = function(e){
    rzp1.open();
    e.preventDefault();
// }
</script>
