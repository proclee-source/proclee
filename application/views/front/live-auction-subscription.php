<?php $this->load->view('front/header'); ?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Property Auction Alerts Subscription</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/css/bootstrap.min.css">
    <link href="<?= base_url('new_assets/libs/sweetalert2/sweetalert2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="<?= base_url('new_assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>

    <style>
    /* GLOBAL */
    body {
        margin: 0;
        padding: 0;
        background: #F5F7FB;
        font-family: "Inter", sans-serif;
    }

    /* HERO */
    .hero {
        text-align: center;
        max-width: 900px;
        margin: 55px auto 20px;
    }

    .hero h1 {
        font-size: 36px;
        font-weight: 800;
        color: #0C2340;
        margin-bottom: 18px;
    }

    .hero p {
        font-size: 17px;
        line-height: 1.55;
        color: #4A5562;
        max-width: 800px;
        margin: 18px auto;
        /* keep center alignment but do NOT collapse vertical spacing */
    }

    /* TITLE */
    .section-title {
        text-align: center;
        font-size: 24px;
        font-weight: 800;
        margin-top: 40px;
    }

    .pricing-subtitle {
        text-align: center;
        font-size: 14px;
        color: #5D6A75;
        margin-top: 4px;
    }

    /* WRAPPER */
    .plans {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 24px;
        max-width: 1180px;
        margin: 40px auto;
    }

    /* CARD */
    .plan {
        background: white;
        padding: 20px;
        border-radius: 16px;
        border: 1px solid #E3E9F2;
        display: flex;
        flex-direction: column;
        min-height: 520px;
        /* adjust as needed */
        justify-content: flex-start;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        transition: .25s;
    }

    .plan .badge {
        margin-bottom: 22px;
        /* equal space below badge */
    }


    .plan h4 {
        margin: 0 0 18px 0;
        min-height: 60px;
        /* same height across all cards */
        display: flex;
        align-items: center;
        text-align: left;
    }


    .plan:hover {
        transform: translateY(-5px);
        border-color: #7FAFFF;
        box-shadow: 0 16px 40px rgba(0, 0, 0, 0.1);
    }

    /* BADGE */
    .badge {
        padding: 5px 12px;
        border-radius: 14px;
        font-size: 12px;
        font-weight: 600;
        color: white;
        width: fit-content;
    }

    .free {
        background: #666;
    }

    .m3 {
        background: #0D63C6;
    }

    .m6 {
        background: #137854;
    }

    .year {
        background: #7A4FF8;
    }

    .price {
        font-size: 30px;
        font-weight: 800;
        margin-top: 5px;
        color: #083A85;
    }

    /* Subtitle */
    .plan small {
        min-height: 48px;
        margin-bottom: 22px;
        display: flex;
        align-items: center;
    }

    .features {
        margin-bottom: auto;
    }

    .features li {
        font-size: 14px;
        display: flex;
        align-items: flex-start;
        /* important */
        gap: 8px;
        margin-bottom: 8px;
        line-height: 1.35;
    }

    .features li i {
        background: #EAFBF0;
        color: #19A44A;
        width: 20px;
        height: 20px;
        min-width: 20px;
        min-height: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
        font-size: 11px;
    }

    /* NOTE */
    .meta-note {
        font-size: 12px;
        font-weight: 600;
        background: #F6FAFF;
        padding: 5px 10px;
        border-radius: 6px;
    }

    .btn-buy {
        width: 100%;
        padding: 14px 0;
        border: none;
        border-radius: 50px;
        font-size: 16px;
        font-weight: 700;
        cursor: pointer;
        transition: 0.3s ease;
        color: white;
        margin-top: auto;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.08);
    }

    /* Free plan stays neutral */
    .free-btn {
        background: #4d4d4d;
    }

    /* Gradient Buttons */
    .m3-btn,
    .m6-btn,
    .y-btn {
        background: linear-gradient(135deg, #0D63C6, #19A44A);
    }

    /* Hover effect */
    .btn-buy:hover {
        transform: translateY(-3px);
        opacity: 0.95;
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
    }

    /* Press/click animation */
    .btn-buy:active {
        transform: scale(0.97);
    }


    .upgrade-section {
        max-width: 960px;
        margin: 70px auto;
        padding: 0 20px;
    }

    .upgrade-content {
        background: #fff;
        border-radius: 22px;
        padding: 55px 45px;
        text-align: center;
        border-left: 6px solid #083A85;
        box-shadow: 0 22px 50px rgba(0, 0, 0, 0.06);
        position: relative;
        transition: 0.3s ease;
    }

    .upgrade-content:hover {
        box-shadow: 0 32px 70px rgba(0, 0, 0, 0.09);
        transform: translateY(-4px);
    }

    /* Icon Styling */
    .upgrade-icon {
        width: 62px;
        height: 62px;
        border-radius: 50%;
        background: linear-gradient(135deg, #0D63C6, #19A44A, #7A4FF8);
        display: flex;
        justify-content: center;
        align-items: center;
        margin: -35px auto 20px;
        color: #fff;
        font-size: 26px;
    }

    /* Text Styling */
    .upgrade-content h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 18px;
        color: #0C2340;
    }

    .upgrade-content p {
        font-size: 16px;
        line-height: 1.8;
        color: #4A5562;
        max-width: 780px;
        margin: 10px auto;
    }

    /* Responsive */
    @media(max-width:600px) {
        .upgrade-content {
            padding: 40px 25px;
        }

        .upgrade-content h2 {
            font-size: 22px;
        }

        .upgrade-content p {
            font-size: 14px;
        }

        .upgrade-icon {
            width: 48px;
            height: 48px;
            font-size: 20px;
        }
    }

    .gradient-text {
        font-size: 22px;
        font-weight: 800;
        background: linear-gradient(90deg, #0D63C6, #19A44A, #7A4FF8);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
        margin-bottom: 25px;
        /* space below gradient */
    }

    .hero-group {
        max-width: 800px;
        font-size: 17px;
        line-height: 1.6;
        color: #4A5562;
        margin-top: 25px;
        /* gap between sections */
        margin-bottom: 0px;
        /* remove extra below */
    }

    /* spacing inside groups */
    .hero-group br {

        margin-bottom: 6px;
    }

    .pricing-intro {
        text-align: center;
        max-width: 900px;
        margin: 50px auto 10px;
    }

    .pricing-intro h2 {
        font-size: 26px;
        font-weight: 800;
        color: #0C2340;
        margin-bottom: 10px;
    }

    .pricing-intro p {
        font-size: 16px;
        color: #4A5562;
        line-height: 1.55;
        margin: 4px 0;
    }


    /* Responsive */
    @media(max-width:1024px) {
        .plans {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width:600px) {
        .plans {
            grid-template-columns: repeat(1, 1fr);
        }
    }
    </style>
    
<style>
 /* MAIN PRICE RANGE CONTAINER */
#price_range_box {
    width: 468px;
    background: #fff;
    padding: 18px;
    border-radius: 30px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    font-family: "Segoe UI", Roboto, Arial, sans-serif;
    color: #222;
}

/* Top labels (₹0 — ₹5 Cr+) */
#price_range_box .range-top-labels {
    display: flex;
    justify-content: space-between;
    font-size: 13px;
    color: #333;
    margin-bottom: -8px;
}

/* DOUBLE RANGE SLIDER AREA */
#price_range_box .double-range {
    position: relative;
    height: 66px;
    margin-bottom: -6px;
}

/* Invisible native track */
#price_range_box input[type=range] {
    -webkit-appearance: none;
    appearance: none;
    position: absolute;
    left: 0;
    right: 0;
    top: 29px;
    height: 0;
    pointer-events: none;
}

/* THUMBS */
#price_range_box input[type=range]::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #fff;
    border: 4px solid #ff7a00;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    pointer-events: auto;
    position: relative;
    z-index: 3;
}
#price_range_box input[type=range]::-moz-range-thumb {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #fff;
    border: 4px solid #ff7a00;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    pointer-events: auto;
}

/* TRACK (COLORED FILLED RANGE) */
#price_range_box .range-track {
    position: absolute;
    left: 0;
    right: 0;
    top: 28px;
    height: 2px;
    background: linear-gradient(to right, #e6f2ff 0%, #17a2b8 0%, #17a2b8 100%, #e6f2ff 100%);
    border-radius: 6px;
    z-index: 1;
    overflow: hidden;
    box-shadow: inset 0 1px 0 rgba(0,0,0,0.03);
}

/* Number ticks below (optional) */
#price_range_box .range-ticks {
    position: absolute;
    left: 0;
    right: 0;
    top: 44px;
    height: 14px;
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: #e57f00;
}

/* Min/Max input boxes */
#price_range_box .inputs-row {
    display: flex;
    gap: 16px;
    align-items: flex-start;
    margin-top: 6px;
}

#price_range_box .single-input {
    flex: 1 1 0;
}

#price_range_box .single-input label {
    display: block;
    font-size: 12px;
    color: #333;
    margin-bottom: 6px;
}

#price_range_box .single-input input[type="text"] {
    width: 100%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #ddd;
    font-size: 14px;
    box-sizing: border-box;
}

/* Mobile responsiveness */
@media (max-width: 480px) {
    #price_range_box {
        width: 95%;
        padding: 14px;
    }
    #price_range_box .inputs-row {
        flex-direction: column;
        gap: 10px;
    }
}

.page-live-subscription #mega_menu,
#mega_menu dropdown-item {
   font-size: 12px !important;
}

</style>
</head>

<body class="page-live-subscription ">


    <div class="hero">
        <h1>Property Live Auction Premium Membership</h1>

        <p class="gradient-text">
            Buy smarter. Find properties priced 40–50% below market value — and act before anyone else.
        </p>

        <p class="hero-group">
            Stop hunting for deals. Let verified auction opportunities reach you effortlessly.<br>
            As a Premium Member, you’ll receive fresh, verified listings twice daily, delivered straight to your inbox.
        </p>

        <p class="hero-group">
            Alerts continue until the auction closes — ensuring nothing slips through the cracks.<br>
            <strong>Early notice gives you a real advantage — see valuable deals before the crowd.</strong>
        </p>
    </div>


    <div class="pricing-intro">
        <h2>Choose the plan that fits your needs</h2>
        <p>Transparent pricing. Instant activation. No hidden conditions.</p>
        <p>Clean, reliable auction alerts that save you time and help you win the right deals.</p>
    </div>



    <!-- PLANS -->
    <div class="plans">

        <div class="plan">
            <span class="badge free">FREE</span>
            <h4>Perfect for first-time users</h4>
            <div class="price">₹0</div>
            <small>Best for casual browsing</small>
            <ul class="features">
                <li><i class="fa-solid fa-check"></i> Email alerts twice a day for 10 days only</li>
                <li><i class="fa-solid fa-check"></i> No archive auction access</li>
                <li><i class="fa-solid fa-check"></i> Filters: city, area & budget wise</li>
                <li><i class="fa-solid fa-check"></i> Five auction details access </li>
            </ul>
            </ul>
            <button class="btn-buy free-btn"
                data-plan='{"name":"Free","amount":0,"duration":1,"total":5,"is_unlimited":0}'>
                Get Free Alerts
            </button>
        </div>

        <div class="plan">
            <span class="badge m3">3-Month Plan</span>
            <h4>Ideal for active buyers</h4>
            <div class="price">₹1,500</div>
            <small>For short-term acquisition goals</small>
            <ul class="features">
                <li><i class="fa-solid fa-check"></i>Email alerts twice a day</li>
                <li><i class="fa-solid fa-check"></i> Last 6-month archive auction access</li>
                <li><i class="fa-solid fa-check"></i> Filters: city, area & budget wise</li>
                <li><i class="fa-solid fa-check"></i> All auction details access </li>
            </ul>
            </ul>
            <button class="btn-buy m3-btn"
                data-plan='{"name":"3-Month","amount":1,"duration":3,"total":null,"is_unlimited":1}'>
                Subscribe — 3 Months
            </button>


        </div>

        <div class="plan">
            <span class="badge m6">6-Month Plan</span>
            <h4>Best for brokers & investors</h4>
            <div class="price">₹2,500</div>
            <small>Great for consistent deal tracking</small>
            <ul class="features">
                <li><i class="fa-solid fa-check"></i>Email alerts twice a day</li>
                <li><i class="fa-solid fa-check"></i> Last 12-month archive auction access</li>
                <li><i class="fa-solid fa-check"></i> Filters: city, area & budget wise</li>
                <li><i class="fa-solid fa-check"></i> Auction follow-up (Optional)</li>
                <li><i class="fa-solid fa-check"></i> All auction details access </li>
            </ul>
            </ul>
            <button class="btn-buy m6-btn"
                data-plan='{"name":"6-Month","amount":1,"duration":6,"total":null,"is_unlimited":1}'>
                Subscribe — 6 Months
            </button>



        </div>

        <div class="plan">
            <span class="badge year">Annual Plan</span>
            <h4>Top value package</h4>
            <div class="price">₹4,500</div>
            <small>Best value with advanced access</small>
            <ul class="features">
                <li><i class="fa-solid fa-check"></i> Email alerts twice a day</li>
                <li><i class="fa-solid fa-check"></i> Last 24-month archive auction access</li>
                <li><i class="fa-solid fa-check"></i> Filters: city, area & budget wise</li>
                <li><i class="fa-solid fa-check"></i> Auction follow-up (Optional)</li>
                <li><i class="fa-solid fa-check"></i> All auction details access </li>
            </ul>
            <button class="btn-buy y-btn"
                data-plan='{"name":"Annual","amount":1,"duration":12,"total":null,"is_unlimited":1}'>
                Subscribe — 12 Months
            </button>


        </div>

    </div>


    <div class="upgrade-section">
        <div class="upgrade-content">
            <span class="upgrade-icon"><i class="fa-solid fa-crown"></i></span>
            <h2>Why Choose Membership and Upgrade?</h2>
            <p>
                Never miss an auction again, even when listings relist or change. You get verified data,
                smart reminders, past-auction insights, and automated follow-ups that keep you a step ahead.
            </p>
            <p>
                Affordable plans, a free trial to test everything, and instant activation right after payment —
                simple and seamless.
            </p>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="subscriptionModal" class="modal-overlay" style="display:none;">
        <div class="modal-box">
            <button class="close-modal-btn">&times;</button>

            <div class="modal-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <h2>Subscription Activated!</h2>

            <p id="subscriptionMessage" style="font-weight:600;color:#14532D;margin-bottom:10px;">
                Thank you for subscribing! Your plan is now active.
            </p>

            <p id="subscriptionPlanText"></p>
            <p id="subscriptionArchiveAccess"></p>
            <p id="subscriptionDates"></p>

            <button id="goToAuctionBtn" class="modal-btn">Go to Live Auctions</button>
            <button id="goToArchiveAuctionBtn" class="modal-btn" style="margin-top:12px;">
                Go to Archive Auctions
            </button>

        </div>
    </div>

    <style>
    /* ============================
   SUCCESS SUBSCRIPTION MODAL
   ============================ */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.45);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        backdrop-filter: blur(4px);
    }

    .modal-box {
        background: #fff;
        border-radius: 18px;
        padding: 35px 40px;
        width: 95%;
        max-width: 420px;
        text-align: center;
        position: relative;
        animation: slideDown .35s ease-out;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
    }

    .modal-icon {
        font-size: 60px;
        color: #19A44A;
        margin-bottom: 10px;
    }

    .modal-box h2 {
        font-size: 26px;
        font-weight: 800;
        margin-bottom: 10px;
        color: #0C2340;
    }

    #subscriptionPlanText,
    #subscriptionDates {
        font-size: 15px;
        color: #333;
        font-weight: 600;
        margin: 5px 0;
    }

    #subscriptionMessage {
        font-size: 15px;
        color: #14532D;
        font-weight: 600;
    }

    /* BUTTON STYLE */
    .modal-btn {
        background: linear-gradient(135deg, #0D63C6, #19A44A);
        border: none;
        color: #fff;
        font-weight: 700;
        padding: 14px 20px;
        border-radius: 50px;
        margin-top: 25px;
        width: 100%;
        box-sizing: border-box;
        /* <<< prevents width overflow */
        cursor: pointer;
        font-size: 16px;
        word-wrap: break-word;
        /* <<< forces wrap if needed */
        white-space: normal;
        /* <<< prevents single-line overflow */
        transition: 0.3s ease;
        display: block;
    }


    .modal-btn:hover {
        transform: translateY(-3px);
        opacity: 0.95;
    }

    /* Close (X) button */
    .close-modal-btn {
        position: absolute;
        top: 12px;
        right: 14px;
        background: none;
        border: none;
        font-size: 30px;
        color: #444;
        cursor: pointer;
        font-weight: bold;
        line-height: 20px;
        transition: 0.25s ease;
    }

    .close-modal-btn:hover {
        color: #000;
        transform: scale(1.15);
    }

    /* OPEN ANIMATION */
    @keyframes slideDown {
        from {
            transform: translateY(-30px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    /* RESPONSIVE */
    @media (max-width: 480px) {
        .modal-box {
            padding: 25px 20px;
        }

        .modal-box h2 {
            font-size: 22px;
        }

        .modal-btn {
            font-size: 15px;
            padding: 12px 15px;
        }

        .modal-icon {
            font-size: 48px;
        }

        #subscriptionPlanText,
        #subscriptionDates {
            font-size: 14px;
        }
    }
    </style>




    <!-- FUNCTIONAL PAYMENT SCRIPT -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <div class="hero">
        <h1>Property Live Auction Premium Membership</h1>

        <p class="gradient-text">
            Buy smarter. Find properties priced 40–50% below market value — and act before anyone else.
        </p>

        <p class="hero-group">
            Stop hunting for deals. Let verified auction opportunities reach you effortlessly.<br>
            As a Premium Member, you’ll receive fresh, verified listings twice daily, delivered straight to your inbox.
        </p>

        <p class="hero-group">
            Alerts continue until the auction closes — ensuring nothing slips through the cracks.<br>
            <strong>Early notice gives you a real advantage — see valuable deals before the crowd.</strong>
        </p>
    </div>

<!-- Already Subscribed Popup -->
<div id="alreadySubscribedModal" class="modal-overlay" style="display:none;">
    <div class="modal-box">
       <!-- <button class="closeAlready">&times;</button>-->

        <div class="modal-icon">
            <i class="fa-solid fa-circle-info"></i>
        </div>

        <h2>Plan Already Active</h2>

        <p style="font-weight:600;color:#7a3f00;margin-bottom:10px;">
            You already have this membership active.  
            Please choose a different plan.
        </p>

        <button class="modal-btn closeAlready">OK</button>
    </div>
</div>


<script>
$(document).ready(function() {

    $('.btn-buy').on('click', function() {

        var plan = $(this).data('plan');
        var planObj = typeof plan === 'string' ? JSON.parse(plan) : plan;

        var button = $(this);

        // Free plan direct redirect
        if (parseInt(planObj.amount) === 0) {
            window.location.href = "<?php echo base_url('welcome/live_auctions'); ?>";
            return;
        }

        // Button lock
        var originalText = button.text();
        button.data("original-text", originalText);
        button.prop("disabled", true).text("Processing...");

        // Check login
        var isLoggedIn =
            "<?php echo $this->session->userdata('userLoginName') ? 'true' : 'false'; ?>";

        if (isLoggedIn !== 'true') {
            window.location.href = '<?php echo base_url("user-login"); ?>';
            return;
        }

        //-------------------------------
        // ⭐ NEW: CHECK IF PLAN ALREADY ACTIVE
        //-------------------------------
        $.ajax({
            url: '<?php echo base_url("LiveAuctionSubscriptionController/check_plan_status"); ?>',
            type: 'POST',
            data: {
                plan_name: planObj.name,
                '<?php echo $this->security->get_csrf_token_name(); ?>': 
                '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            dataType: 'json',
            success: function(res) {

                if (res.active === true) {

                    // Restore button
                    button.prop("disabled", false)
                        .text(button.data("original-text"));

                    // Show popup
                    $("#alreadySubscribedModal").fadeIn();

                    return;   // ❌ STOP → DO NOT OPEN RAZORPAY
                }

                // If not active → Create RazorPay order
                createRazorpayOrder(planObj, button);
            }
        });

        //-------------------------------------
        // Function Razorpay (your original code)
        //-------------------------------------
        function createRazorpayOrder(planObj, button) {
            $.ajax({
                url: '<?php echo base_url("welcome/RazorPayOrder"); ?>',
                type: 'POST',
                data: {
                    amount: parseInt(planObj.amount) * 100,
                    category_id: 8,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': 
                    '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'json',
                success: function(order) {

                    var options = {
                        "key": "<?= defined('RAZOR_PAY_KEY_ID') ? RAZOR_PAY_KEY_ID : '' ?>",
                        "amount": parseInt(planObj.amount) * 100,
                        "currency": "INR",
                        "name": "Proclee Live Auction Subscription",
                        "description": planObj.name + " subscription",
                        "order_id": order.id,

                        "modal": {
                            "ondismiss": function() {
                                button.prop("disabled", false)
                                    .text(button.data("original-text"));
                            }
                        },

                        "handler": function(response) {

                            $.ajax({
                                url: '<?php echo base_url("LiveAuctionSubscriptionController/subscribe"); ?>',
                                type: 'POST',
                                data: {
                                    plan_name: planObj.name,
                                    total_unlocks: planObj.total,
                                    is_unlimited: planObj.is_unlimited,
                                    amount: planObj.amount,
                                    duration_months: planObj.duration,
                                    order_id: order.id,
                                    payment_id: response.razorpay_payment_id,
                                    '<?php echo $this->security->get_csrf_token_name(); ?>': 
                                    '<?php echo $this->security->get_csrf_hash(); ?>'
                                },
                                dataType: 'json',
                                success: function(res) {

                                    if (res.status === 'success') {

window.subData = {
  plan_type: planObj.name,
  plan_amount: planObj.amount,
  razorpay_order_id: order.id,
  razorpay_payment_id: response.razorpay_payment_id,
  valid_from: res.valid_from,
  valid_until: res.valid_until
};

                                        $("#subscriptionPlanText").html(
                                            "You subscribed to the <strong>" +
                                            planObj.name +
                                            "</strong> plan."
                                        );

                                        var archiveAccessMonths =
                                            (planObj.duration == 3) ? 6 :
                                            (planObj.duration == 6) ? 12 :
                                            (planObj.duration == 12) ? 24 : 0;

                                        $("#subscriptionArchiveAccess").html(
                                            "You can now access archive auctions for last <strong>" +
                                            archiveAccessMonths + " months</strong>."
                                        );

                                        $("#subscriptionDates").html(
                                            "Valid from <strong>" +
                                            res.valid_from + "</strong> until <strong>" +
                                            res.valid_until + "</strong>."
                                        );

                                        //$("#subscriptionModal").fadeIn();
                                        $('#alertFormModal').modal('show');

                                        button.prop("disabled", false)
                                            .text(button.data("original-text"));

                                    } else {
                                        alert('⚠ Subscription saving error. Contact support.');
                                    }
                                },
                                error: function() {
                                    alert('⚠ Payment done but failed to save subscription.');
                                }
                            });
                        },

                        "prefill": {
                            "name": "<?php echo $this->session->userdata('userLoginName'); ?>",
                            "email": "<?php echo $this->session->userdata('userLoginEmail'); ?>",
                        },

                        "theme": {
                            "color": "#0A475F"
                        }
                    };

                    var rzp = new Razorpay(options);
                    rzp.open();
                },

                error: function() {
                    alert('❌ Unable to create payment order. Try again.');
                    button.prop("disabled", false).text(button.data("original-text"));
                }
            });
        }

    });

    $(".closeAlready").on("click", function () {
    $("#alreadySubscribedModal").fadeOut(250);
   });

    $("#goToAuctionBtn").on("click", function() {
        window.location.href = "https://www.proclee.com/welcome/live_auctions";
    });
    $("#goToArchiveAuctionBtn").on("click", function() {
        window.location.href = "https://www.proclee.com/legal/auction-notices";
    });

    $(".close-modal-btn").on("click", function() {
        $("#subscriptionModal").fadeOut(250);
    });


});
</script>

    <?php $this->load->view('front/footer'); ?>


   <div class="modal fade" id="alertFormModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content rounded-4 shadow-lg border-0"
                style="background: linear-gradient(145deg, #dce9ffff, #c2e9fb);">
                <button type="button" class="btn-close position-absolute"
                    style="top: 15px; right: 15px; transform: scale(0.8);" data-bs-dismiss="modal"
                    aria-label="Close"></button>
                <h5 class="modal-title text-center mb-4 fw-bold mt-3" style="color:#034078;">Get Regular Property
                    Auction Alerts</h5>

                <!-- Step 1 -->
                <div id="step1" class="px-3">
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" id="name" class="form-control rounded-pill" placeholder="Enter your name"
                            required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" id="phone" class="form-control rounded-pill" placeholder="Enter your phone"
                            required maxlength="10">
                    </div>
                    <div class="col-12 mb-2 text-center">
                        <button type="button" id="sendOtpBtn" class="btn btn-primary btn-full">
                            <span class="btn-text">Send OTP</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status"
                                aria-hidden="true"></span>
                        </button>
                    </div>

                    <div class="mt-2 d-none " id="otpDiv">
                        <label class="form-label fw-semibold">Enter OTP</label>
                        <input type="text" id="otp" name="otp_verify" class="form-control rounded-pill mb-2"
                            maxlength="4">

   <div class="mb-2">
        <span id="resendOtpBtn"  style="cursor:pointer;color:#0d6efd;font-weight:600;"> Resend OTP</span>
    </div>
    
    <div class="col-12 text-center">
                            <button type="button" id="verifyOtpBtn" class="btn btn-success btn-full">Verify OTP</button>
                        </div>
                        
                    </div>
                </div>

                <!-- Step 2 -->
                <div id="step2" class="d-none px-3">
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" class="form-control rounded-pill" placeholder="Enter your email"
                            required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold">Preferred City</label>
                        <select id="district" class="form-select rounded-pill" required>
                            <option value="">Select City</option>
                        </select>
                    </div>


           <div class="mb-2">
    <label class="form-label fw-semibold">Preferred Price Range</label>

    <!-- hidden input where final value will be saved -->
    <input type="hidden" id="price_range" name="price_range" value="Any Range">

    <div id="price_range_box">
        <div class="range-top-labels">
            <div class="left-label">₹0</div>
            <div class="right-label">₹5 Cr+</div>
        </div>

        <div class="double-range">
            <input type="range" id="range-min" min="0" max="50000000" step="10000" value="0">
            <input type="range" id="range-max" min="0" max="50000000" step="10000" value="50000000">

            <div class="range-track"></div>

            <div class="range-ticks">
                <span>0</span><span>1Cr</span><span>2Cr</span><span>3Cr</span><span>4Cr</span><span>5Cr+</span>
            </div>
        </div>

        <div class="inputs-row">
            <div class="single-input">
                <label for="input-min">Min</label>
                <input type="text" id="input-min" value="0">
            </div>
            <div class="single-input">
                <label for="input-max">Max</label>
                <input type="text" id="input-max" value="50000000">
            </div>
        </div>
    </div>
</div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold">Location Preference</label>
                        <div class="d-flex gap-3 mb-2">
                            <div>
                                <input type="radio" name="location_type" id="anywhere_in_city" value="city">
                                <label for="anywhere_in_city">Anywhere in City</label>
                            </div>
                            <div>
                                <input type="radio" name="location_type" id="specific_location_check" value="specific">
                                <label for="specific_location_check">Enter Specific Locations</label>
                            </div>
                        </div>

                        <div class="mt-2 d-none" id="specific_locations_div">
                            <div class="input-group mb-2">
                                <input type="text" id="specific_locations_input" class="form-control rounded-pill"
                                    placeholder="Enter location">
                                <button class="btn btn-primary rounded-pill px-3" type="button" id="addLocationBtn">Add
                                    more</button>
                            </div>
                            <div id="locations_list" class="d-flex flex-wrap gap-2"></div>
                        </div>
                    </div>

                    <!-- Submit Button with Loader -->
                    <div class="col-12 text-center">
                        <button type="button" id="submitAlertBtn" class="btn btn-success btn-full">
                            <span class="btn-text">Submit</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status"
                                aria-hidden="true"></span>
                        </button>
                    </div>
                </div>

                <div class="mt-2 text-center" id="formMsg"></div>
            </div>
        </div>
    </div>  

<script>
      function showAlert(title, message, type) {
            Swal.fire({
                icon: type,
                title: title,
                text: message,
                confirmButtonText: 'OK'
            });
        }
  // Load districts dynamically for alert form
        $.ajax({
            url: "<?= base_url('auction-alert/districts') ?>",
            method: "GET",
            dataType: "json",
            success: function(data) {
                data.forEach(function(d) {
                    if (d.name) $('#district').append('<option value="' + d.name + '">' + d
                        .name + '</option>');
                });
            },
            error: function() {
                console.warn('Could not load districts for alert form.');
            }
        });

        // Send OTP
        $('#sendOtpBtn').click(function() {
            var phone = $('#phone').val().trim();
            var name = $('#name').val().trim();

            if (!name) {
                Swal.fire('Oops', 'Enter your Name', 'warning');
                return;
            }
            if (!phone || !/^\d{10}$/.test(phone)) {
                Swal.fire('Oops', 'Enter valid 10-digit Phone', 'warning');
                return;
            }

            // Show loader
            $(this).addClass('btn-loading');
            $(this).find('.btn-loader').removeClass('d-none');
            $(this).find('.btn-text').text('Sending...');

            $.post("<?= base_url('auction-alert/send-otp') ?>", {
                phone: phone
            }, function(res) {
                $('#otpDiv').removeClass('d-none');
                $('#formMsg').html('<span class="' + (res.status ? 'text-success' :
                    'text-danger') + '">' + res.message + '</span>');
            }, "json").fail(function(xhr, status, error) {
                console.error("Send OTP Error:", xhr.responseText);
                $('#formMsg').html(
                    '<span class="text-danger">Failed to send OTP. Try again.</span>');
            }).always(function() {
                // Hide loader
                $('#sendOtpBtn').removeClass('btn-loading');
                $('#sendOtpBtn').find('.btn-loader').addClass('d-none');
                $('#sendOtpBtn').find('.btn-text').text('Send OTP');
            });
        });


        // Resend otp
$('#resendOtpBtn').on('click', function () {
    var name = $('#name').val();
    var phone = $('#phone').val();

    if (!phone) {
        Swal.fire('Oops', 'Phone number missing!', 'warning');
        return;
    }

    $.post("<?= base_url('auction-alert/resend-otp') ?>", {
        name: name,
        phone: phone
    }, function (res) {

        if (res.status) {
            Swal.fire('Success', 'New OTP sent successfully!', 'success');
            startResendTimer();
        } else {
            Swal.fire('Error', res.message || 'Failed to resend OTP', 'error');
        }

    }, "json").fail(function (xhr) {
        console.error("Resend OTP Error:", xhr.responseText);
        Swal.fire('Error', 'Server error while resending OTP', 'error');
    });
});


        // Verify OTP
        $('#verifyOtpBtn').click(function() {
            var name = $('#name').val();
            var phone = $('#phone').val();
            var otp = $('#otp').val();
            if (!otp) {
                Swal.fire('Oops', 'Enter OTP', 'warning');
                return;
            }

            $.post("<?= base_url('auction-alert/verify-otp') ?>", {
                name: name,
                phone: phone,
                otp: otp
            }, function(res) {
                if (res.status) {
                    $('#step1').hide();
                    $('#step2').removeClass('d-none');
                    $('#formMsg').html('');
                } else {
                    $('#formMsg').html('<span class="text-danger">' + res.message + '</span>');
                }
            }, "json").fail(function(xhr, status, error) {
                console.error("Verify OTP Error:", xhr.responseText);
                $('#formMsg').html(
                    '<span class="text-danger">OTP verification failed. Try again.</span>');
            });
        });

        // Show/hide specific locations
        $('input[name="location_type"]').change(function() {
            if ($('#specific_location_check').is(':checked')) {
                $('#specific_locations_div').removeClass('d-none');
            } else {
                $('#specific_locations_div').addClass('d-none');
                $('#locations_list').empty();
            }
        });

        // Add location dynamically
        $('#addLocationBtn').click(function() {
            let loc = $('#specific_locations_input').val().trim();
            if (loc) {
                let locBadge = $('<span class="badge bg-primary d-flex align-items-center gap-1">' +
                    $('<div>').text(loc).html() +
                    '<button type="button" class="btn-close btn-close-white btn-sm ms-1 remove-location"></button></span>'
                );
                $('#locations_list').append(locBadge);
                $('#specific_locations_input').val('');
            }
        });

        // Remove location
        $(document).on('click', '.remove-location', function() {
            $(this).parent().remove();
        });

        $('#submitAlertBtn').click(function(e) {
            e.preventDefault();

            var name = $('#name').val().trim();
            var phone = $('#phone').val().trim();
            var email = $('#email').val().trim();
            var district = $('#district').val();
            var price_range = $('#price_range').val();
            var anywhere_in_city = $('#anywhere_in_city').is(':checked');
            var specific_locations = [];
            $('#locations_list span').each(function() {
                let txt = $(this).clone().children().remove().end().text().trim();
                if (txt) specific_locations.push(txt);
            });
            var inputLoc = $('#specific_locations_input').val().trim();
            if (inputLoc) specific_locations.push(inputLoc);

            // --- VALIDATIONS ---
            if (!name) return Swal.fire('Oops', 'Enter Name', 'warning');
            if (!phone || !/^\d{10}$/.test(phone)) return Swal.fire('Oops',
                'Enter valid 10-digit Phone', 'warning');
            if (!email || !/^\S+@\S+\.\S+$/.test(email)) return Swal.fire('Oops', 'Enter valid Email',
                'warning');
            if (!district) return Swal.fire('Oops', 'Select District', 'warning');
            if (!price_range) return Swal.fire('Oops', 'Select Price Range', 'warning');
            if (!anywhere_in_city && specific_locations.length == 0)
                return Swal.fire('Oops', 'Enter specific locations or select Anywhere in City',
                    'warning');

            // --- Prepare global form data ---
            window.alertFormData = {
                name: name,
                phone: phone,
                email: email,
                district: district,
                price_range: price_range,
                anywhere_in_city: anywhere_in_city ? 1 : 0,
                specific_locations: specific_locations.join(',')
            };

            // --- NEW: Send data to backend before opening payment modal ---
            $.ajax({
                url: "<?= base_url('auctionAlertController/submitFormSubcription') ?>",
                type: "POST",
                //data: window.alertFormData,
                data: { ...window.alertFormData, ...window.subData },
                dataType: "json",
                beforeSend: function() {
                    $('#submitAlertBtn .btn-text').text('Saving...');
                    $('#submitAlertBtn').prop('disabled', true);
                },
                success: function(res) {
                    if (res.status) {
                        console.log('✅ Alert record updated successfully.');
                        $('#alertFormModal').modal('hide');
                        //setTimeout(() => $('#thankYouModal').modal('show'), 300);
                        setTimeout(() => $("#subscriptionModal").fadeIn(), 300);
                        resetAlertForm();

                    } else {
                        Swal.fire('Error', res.message || 'Failed to save details',
                            'error');
                    }
                },
                error: function(xhr) {
                    console.error('SubmitForm Error:', xhr.responseText);
                    Swal.fire('Error', 'Could not save alert data. Try again.', 'error');
                },
                complete: function() {
                    $('#submitAlertBtn .btn-text').text('Submit');
                    $('#submitAlertBtn').prop('disabled', false);
                }
            });
        });
</script>

</body>
</html>