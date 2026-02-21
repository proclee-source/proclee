<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proclee Live Property Auctions</title>
    <!-- Bootstrap 5 CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    /* Card 3D effect */
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 12px;
    }

    .card:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.18);
    }

    /* Skeleton shimmer effect */
    .placeholder-glow .placeholder {
        border-radius: 6px;
        height: 1em;
    }

    @media (max-width: 576px) {
        .placeholder {
            height: 0.7em;
            width: 40% !important;
        }
    }

    .placeholder {
        height: 1em;
        border-radius: 6px;
    }

    /* Gradient text */
    .highlight-text {
        font-size: 1.3rem;
        font-weight: 700;
        background: linear-gradient(90deg, #ff4646ff, #3600ccff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        display: inline-block;
        animation: zoomInOut 2s infinite ease-in-out;
    }

    @keyframes zoomInOut {
        0%,
        100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.07);
        }
    }

    .hero-btn {
        flex: 0 1 auto;
        padding: 0.5rem 1rem;
        text-align: center;
        white-space: normal;
    }

    #locations_list .badge {
        cursor: pointer;
        transition: all 0.2s;
    }

    #locations_list .badge:hover {
        transform: scale(1.05);
        opacity: 0.85;
    }

    .modal-content .btn-close {
    right: 1rem !important;
    left: auto !important;
}

    @media (max-width: 576px) {
        .hero-btn {
            font-size: 0.85rem;
            flex: 1 1 auto;
            min-width: 120px;
        }
    }

    #alertFormModal .form-control,
    #alertFormModal .form-select {
        padding: 0.35rem 0.75rem;
    }

    /* Simple Loader Styles */
    .btn-loader {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 1s ease-in-out infinite;
        margin-right: 8px;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }
        .highlight-text {
        animation: zoomInOut 3s infinite ease-in-out;
        }

    .btn-loading {
        pointer-events: none;
        opacity: 0.7;
    }

    .required-asterisk {
    color: #ff0000;
    font-size: 1.2rem;
    margin-left: 4px;
    display: inline-block;
    animation: zoomInOut 1.5s ease-in-out infinite;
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


</style>

</head>
<body class="bg-white text-dark">
    <!-- Hero Section --><!-----  Verified Bank & Government Property Auctions in Madhya Pradesh------>
    <section class="text-dark text-center p-5"
        style="background: linear-gradient(to right, #fbcfe8, #fed7aa, #fef9c3);">
        <!--<h1 class="fw-bold display-6">Proclee Live Property Auctions </h1>-->
        <h1 class="fw-bold display-6">
  Buy Bank & Government Auction Properties 30–40% Below Market Price in Madhya Pradesh
</h1>
<p class="mt-2 fs-5">
Daily verified auctions from banks, NBFCs & government portals.
Filter by city, price & bank. Bid directly with official links.
</p>
<p class="highlight-text mt-3">
          <!--  Get properties for <span class="fw-bold">30–40% less</span> than market value-->
            🔥 Real auction properties selling 30–40% below market value
        </p>
        
           
        <p class="mt-3 fs-5">
           Stay updated with live property auction alerts on your email or WhatsApp - at <strong> No cost.</strong>
        </p>
        

        <!-- Hero Buttons -->
        <p class="mt-3 small text-muted">
  Used by bankers, advocates, property consultants, investors & developers across MP.
</p>

        <div class="mt-4 d-flex justify-content-center gap-2 flex-wrap">
            <a href="https://www.proclee.com/welcome/live_auctions" class="btn btn-danger fw-bold shadow hero-btn">
                👉 See Live Auction Properties
            </a>

            <button class="btn btn-success fw-bold shadow hero-btn" data-bs-toggle="modal"
                data-bs-target="#alertFormModal">
                🔔 Get Free Auction Alerts
            </button>
        </div>
    </section>

    <!-- Why Proclee -->
    <section class="p-5">
        <h2 class="fw-bold text-center mb-4">Why Proclee?</h2>
        <div class="row g-4 text-center">
            <div class="col-6 col-lg-3">
                <div class="card h-100 shadow-sm p-3 bg-light">
                    <div class="text-danger mb-2 fs-4">🔍</div>
                    <p class="fw-medium small">Smart Search by Address & Locality</p>
                </div>
            </div>
            

            <div class="col-6 col-lg-3">
                <div class="card h-100 shadow-sm p-3 bg-light">
                    <div class="text-danger mb-2 fs-4">📑</div>
                    <p class="fw-medium small">Verified Auction Information</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card h-100 shadow-sm p-3 bg-light">
                    <div class="text-danger mb-2 fs-4">👥</div>
                    <p class="fw-medium small">Trusted by consultants, investors & lawyers</p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card h-100 shadow-sm p-3 bg-light">
                    <div class="text-danger mb-2 fs-4">🔒</div>
                    <p class="fw-medium small">Secure Investment Opportunities</p>
                </div>
                
            </div>
            <p class="text-center small text-muted mt-3">
  Data sourced from bank notices, government portals & official publications.
</p>
        </div>
    </section>

    <!-- What You'll See in Seconds -->
    <section class="p-4">
        <h2 class="fw-bold text-center mb-4">What You'll See in Seconds</h2>
        <div class="container" style="max-width: 600px;">
            <div class="card shadow border-0 p-4"
                style="background: linear-gradient(to bottom right, #fdf2f8, #fff7ed, #fefce8);">
                <p class="text-muted text-center mb-4" style="font-size: 1rem;">
                    Here's a snapshot of the details you'll unlock inside every Live Auction report.
                </p>
                <ul class="list-unstyled mb-4 placeholder-glow" style="font-size: 1.05rem;">
                    <li class="d-flex justify-content-between align-items-center mb-3">👤 Name of Borrower:
                        <span class="placeholder w-50 d-block"></span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center mb-3">🏠 Auctioned Property:
                        <span class="placeholder w-50 d-block"></span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center mb-3">🏦 Bank / Institution:
                        <span class="placeholder w-50 d-block"></span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center mb-3">📍 Location:
                        <span class="placeholder w-50 d-block"></span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center mb-3">💰 Reserved Amount:
                        <span class="placeholder w-50 d-block"></span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center mb-3">📅 Auction Date:
                        <span class="placeholder w-50 d-block"></span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center mb-3">📰 Newspaper Name:
                        <span class="placeholder w-50 d-block"></span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center mb-3">🕒 Notice Date:
                        <span class="placeholder w-50 d-block"></span>
                    </li>
                    <li class="d-flex justify-content-between align-items-center mb-3">🔗 Participation Link:
                        <span class="placeholder w-50 d-block"></span>
                    </li>
                </ul>
                <div class="text-center">
                    <a href="https://www.proclee.com/welcome/live_auctions"
                        class="btn btn-danger fw-bold px-3 py-2 shadow-sm">
                        👉 Explore Live Auctions Now
                    </a>
                </div>
                <div class="border-top mt-3 pt-2 text-center small fw-semibold text-muted">
                    📌 Quick access: 🔖 Auction Notice | 📑 Auction Details
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="p-3 text-center text-white"
        style="background: linear-gradient(to right, #4b5563, #374151, #4b5563);">
        © 2025 Proclee. All rights reserved.
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Auction Alert Modal -->
    <div class="modal fade" id="alertFormModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content rounded-4 shadow-lg border-0"
                style="background: linear-gradient(145deg, #fdf6fb, #fff6eb);">
                   <!-- Close Button on Right -->
            <button type="button" class="btn-close position-absolute"style="top: 15px; right: 15px; transform: scale(0.8);"  data-bs-dismiss="modal"
                aria-label="Close"></button>
                <h5 class="modal-title text-center mb-4 fw-bold mt-3" style="color:#6b21a8;">Get Free Auction Alerts</h5>
<p style="margin-left:10px;">Get notified by email whenever a new bank or government property auction is published in your selected district</p>
                <!-- Step 1 -->
                <div id="step1" class="px-3">
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Name<span class="required-asterisk">*</span></label>
                        <input type="text" id="name" class="form-control rounded-pill" placeholder="Enter your name"
                            required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Phone<span class="required-asterisk">*</span></label>
                        <input type="text" id="phone" class="form-control rounded-pill" placeholder="Enter your phone"
                            required maxlength="10">
                    </div>

                     <div class="mb-2">
                        <label class="form-label fw-semibold">Email<span class="required-asterisk">*</span></label>
                        <input type="email" id="email" class="form-control rounded-pill" placeholder="Enter your email"
                            required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold">District<span class="required-asterisk">*</span></label>
                        <select id="district" class="form-select rounded-pill" required>
                            <option value="">Select District</option>
                        </select>
                        <p>You’ll receive auction alerts only for properties listed in this district</p>
                    </div>

                    <!-- Professional gradient button -->
                   <!--19-01-26  <button class="btn btn-gradient w-100 fw-bold mb-2" id="sendOtpBtn"
                        style="background: linear-gradient(90deg,#4f46e5,#3b82f6);color:white;">
                        <span class="btn-loader d-none"></span>
                        <span class="btn-text">Send OTP</span>
                    </button>

                    <div class="mt-2 d-none" id="otpDiv">
                        <label class="form-label fw-semibold">Enter OTP</label>
                        <input type="text" id="otp"   name="otp_verify"  class="form-control rounded-pill mb-2" maxlength="4">
                        <button class="btn btn-success w-100 fw-bold" id="verifyOtpBtn">Verify OTP</button>
                    </div>
                </div> 19-01-26-->

                <!-- Step 2 -->
             <!--19-01-26  <div id="step2" class="d-none px-3">
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" class="form-control rounded-pill" placeholder="Enter your email"
                            required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold">District</label>
                        <select id="district" class="form-select rounded-pill" required>
                            <option value="">Select District</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold">Price Range</label>
                        <select id="price_range" class="form-select rounded-pill" required>
                            <option value="">Select Range</option>
                            <option value="0-20 lakhs">0-20 lakhs</option>
                            <option value="20-40 lakhs">20-40 lakhs</option>
                            <option value="40-80 lakhs">40-80 lakhs</option>
                            <option value="80-1 Cr">80 lakhs-1 Crore</option>
                            <option value="Above 1 Cr">Above 1 Crore</option>
                            <option value="Any Range">Any Range</option>
                        </select>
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
                                <button class="btn btn-primary rounded-pill px-3" type="button"
                                    id="addLocationBtn">+</button>
                            </div>
                            <div id="locations_list" class="d-flex flex-wrap gap-2"></div>
                        </div>
                    </div>19-01-26-->

    <div class="d-flex align-items-center justify-content-between mb-2">
    <label><b>Advanced Filters</b></label>
    <i id="toggleExtraFields"
       class="bi bi-plus-circle"
       style="cursor:pointer; font-size:20px;"></i>
</div>

<div id="extraFields" style="display:none;">                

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

</div>

                    <!-- Professional gradient button -->
                    <button class="btn btn-gradient w-100 fw-bold" id="submitAlertBtn"
                        style="background: linear-gradient(90deg,#2563eb,#3b82f6); color:white;">
                        <span class="btn-loader d-none"></span>
                        <span class="btn-text">Get Free Alerts</span>                       
                    </button>
                    <p class="text-center fw-semibold mb-0" style="font-size:14px;">No payment required. Alerts are completely free.<br>
                🔒 Official bank & government auction notices only</p>
                </div>

                <div class="mt-2 text-center" id="formMsg"></div>
            </div>
        </div>
    </div>
    
<!-- Thank You Modal -->
<div class="modal fade" id="thankYouModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4 border-0 shadow-lg rounded-4">
            <div class="modal-body">
                <h4 class="text-success fw-bold mb-3">🎉 You’re all set!</h4>
                <p>Your auction alert subscription is confirmed.</p>
                <p class="mb-0">You’ll now receive verified bank & government property auction alerts by email, based on the district you selected.</p>
                <br><p><b>Want to explore current live auctions right now?</b><br>
                <a href="https://www.proclee.com/welcome/live_auctions" class="btn btn-sm px-4 fw-medium btn-primary mt-2" >👉 View Live Auction Listings</a>
            </p>
                <button type="button" class="btn btn-success px-4 mt-2" style="width: 186px;" data-bs-dismiss="modal">Close</button>
                <p style="font-size:12px;">🔒 Official auction notices only. You can unsubscribe anytime.</p>
            </div>
        </div>
    </div>
</div>


    <!-- JS Logic -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
$(document).ready(function() {

    // Load districts dynamically
    $.ajax({
        url: "<?= base_url('auction-alert/districts') ?>",
        method: "GET",
        dataType: "json",
        success: function(data) {
            data.forEach(function(d) {
                if (d.name) $('#district').append('<option value="' + d.name + '">' + d.name + '</option>');
            });
        }
    });

    // Send OTP
    $('#sendOtpBtn').click(function() {
        var phone = $('#phone').val().trim();
        var name = $('#name').val().trim();

        if (!name) { alert('Enter your Name'); return; }
        if (!phone || !/^\d{10}$/.test(phone)) { alert('Enter valid 10-digit Phone'); return; }

        // Show loader
        $(this).addClass('btn-loading');
        $(this).find('.btn-loader').removeClass('d-none');
        $(this).find('.btn-text').text('Sending...');

        $.post("<?= base_url('auction-alert/send-otp') ?>", { phone: phone }, function(res) {
            $('#otpDiv').removeClass('d-none');
          $('#formMsg').html('<span class="' + (res.status ? 'text-success' : 'text-danger') + '">' + res.message + '</span>');
        }, "json").fail(function(xhr, status, error) {
            console.error("Send OTP Error:", xhr.responseText);
            $('#formMsg').html('<span class="text-danger">Failed to send OTP. Try again.</span>');
        }).always(function() {
            // Hide loader
            $('#sendOtpBtn').removeClass('btn-loading');
            $('#sendOtpBtn').find('.btn-loader').addClass('d-none');
            $('#sendOtpBtn').find('.btn-text').text('Send OTP');
        });
    });

    // Verify OTP
    $('#verifyOtpBtn').click(function() {
        var phone = $('#phone').val().trim();
        var otp = $('#otp').val().trim();

        if (!otp) { alert('Enter OTP'); return; }

        $.post("<?= base_url('auction-alert/verify-otp') ?>", { phone: phone, otp: otp }, function(res) {
            if (res.status) {
                $('#step1').hide();
                $('#step2').removeClass('d-none');
                $('#formMsg').html('');
            } else {
               $('#formMsg').html('<span class="' + (res.status ? 'text-success' : 'text-danger') + '">' + res.message + '</span>');
            }
        }, "json").fail(function(xhr, status, error) {
            console.error("Verify OTP Error:", xhr.responseText);
            $('#formMsg').html('<span class="text-danger">OTP verification failed. Try again.</span>');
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
                loc +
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

    // Submit final form
  /*19/01/26 $('#submitAlertBtn').click(function() {
        var name = $('#name').val().trim();
        var phone = $('#phone').val().trim();
        var email = $('#email').val().trim();
        var district = $('#district').val();
        var price_range = $('#price_range').val();
        var anywhere_in_city = $('#anywhere_in_city').is(':checked');
        var specific_locations = [];
$('#locations_list span').each(function() {
    let loc = $(this).text().replace('×','').trim();
    if(loc) specific_locations.push(loc);
});
var inputLoc = $('#specific_locations_input').val().trim();
if(inputLoc) specific_locations.push(inputLoc);

        if (!name) { alert('Enter Name'); return; }
        if (!phone || !/^\d{10}$/.test(phone)) { alert('Enter valid 10-digit Phone'); return; }
        if (!email || !/^\S+@\S+\.\S+$/.test(email)) { alert('Enter valid Email'); return; }
        if (!district) { alert('Select District'); return; }
        if (!price_range) { alert('Select Price Range'); return; }
        if (!anywhere_in_city && specific_locations.length == 0) { alert('Enter specific locations or select Anywhere in City'); return; }

        var data = {
            name: name,
            phone: phone,
            email: email,
            district: district,
            price_range: price_range,
            anywhere_in_city: anywhere_in_city ? 1 : 0,
            specific_locations: specific_locations.join(',')
        };

        // Show loader
        $(this).addClass('btn-loading');
        $(this).find('.btn-loader').removeClass('d-none');
        $(this).find('.btn-text').text('Submitting...');

        $.post("<?= base_url('auction-alert/submit') ?>", data, function(res) {
            if (res.status) {
                $('#alertFormModal').modal('hide');
                setTimeout(function() { $('#thankYouModal').modal('show'); }, 500);

                // Reset form
                $('#step1').show();
                $('#step2').addClass('d-none');
                $('#otpDiv').addClass('d-none');
                $('#name, #phone, #otp, #email').val('');
                $('#district, #price_range').val('');
                $('input[name="location_type"]').prop('checked', false);
                $('#specific_locations_div').addClass('d-none');
                $('#locations_list').empty();
                $('#formMsg').html('');
            } else {
               $('#formMsg').html('<span class="' + (res.status ? 'text-success' : 'text-danger') + '">' + res.message + '</span>');
            }
        }, "json").fail(function(xhr, status, error) {
            console.error("Submit Form Error:", xhr.responseText);
            $('#formMsg').html('<span class="text-danger">Failed to submit form. Try again.</span>');
        }).always(function() {
            // Hide loader
            $('#submitAlertBtn').removeClass('btn-loading');
            $('#submitAlertBtn').find('.btn-loader').addClass('d-none');
            $('#submitAlertBtn').find('.btn-text').text('Submit');
        });
    });*/

});


</script>

</body>
</html>

<script>

$(document).ready(function () {

    $('#submitAlertBtn').click(function () {

        var name     = $('#name').val().trim();
        var phone    = $('#phone').val().trim();
        var email    = $('#email').val().trim();
        var district = $('#district').val();
        var price_range = $('#price_range').val();

        // ✅ Basic Validation
        if (!name) {
            alert('Enter Name');
            return;
        }

        if (!phone || !/^\d{10}$/.test(phone)) {
            alert('Enter valid 10-digit Phone');
            return;
        }

        if (!email || !/^\S+@\S+\.\S+$/.test(email)) {
            alert('Enter valid Email');
            return;
        }

        if (!district) {
            alert('Select District');
            return;
        }

        // ✅ Final Data
        var data = {
            name: name,
            phone: phone,
            email: email,
            price_range: price_range,
            district: district
        };

        // ✅ Loader start
        $('#submitAlertBtn').prop('disabled', true);
        $('#submitAlertBtn').addClass('btn-loading');
        $('#submitAlertBtn').find('.btn-loader').removeClass('d-none');
        $('#submitAlertBtn').find('.btn-text').text('Submitting...');

        // ✅ Direct submit
        $.post("<?= base_url('auctionAlertController/submitFormlandingpage') ?>", data, function (res) {

            if (res.status == true) {

                $('#alertFormModal').modal('hide');

                setTimeout(function () {
                    $('#thankYouModal').modal('show');
                }, 500);

                // ✅ Reset form
                $('#name').val('');
                $('#phone').val('');
                $('#email').val('');
                $('#price_range').val('');
                $('#district').val('');

                $('#formMsg').html('');

            } else {
                $('#formMsg').html('<span class="text-danger">' + res.message + '</span>');
            }

        }, "json")

        .fail(function () {
            $('#formMsg').html('<span class="text-danger">Failed to submit form. Try again.</span>');
        })

        .always(function () {
            // ✅ Loader stop
            $('#submitAlertBtn').prop('disabled', false);
            $('#submitAlertBtn').removeClass('btn-loading');
            $('#submitAlertBtn').find('.btn-loader').addClass('d-none');
            $('#submitAlertBtn').find('.btn-text').text('Submit');
        });

    });

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('toggleExtraFields');
    const box    = document.getElementById('extraFields');

    box.style.display = "none"; // default hidden

    toggle.addEventListener('click', function () {

        if (box.style.display === 'none' || box.style.display === '') {

            // ✅ show fields
            box.style.display = 'block';
            toggle.classList.remove('bi-plus-circle');
            toggle.classList.add('bi-dash-circle');

        } else {

            // ✅ hide fields
            box.style.display = 'none';
            toggle.classList.remove('bi-dash-circle');
            toggle.classList.add('bi-plus-circle');
        }

    });

});


(function(){
    const container = document.getElementById('price_range_box');

    const rangeMin = container.querySelector('#range-min');
    const rangeMax = container.querySelector('#range-max');
    const inputMin = container.querySelector('#input-min');
    const inputMax = container.querySelector('#input-max');
    const track = container.querySelector('.range-track');
    const hidden = document.getElementById('price_range'); // <-- value stored here

    const MIN = parseInt(rangeMin.min,10);
    const MAX = parseInt(rangeMin.max,10);
    const STEP = parseInt(rangeMin.step,10);

    // Indian formatting
    function formatIN(x){
        if (x === '' || x === null || isNaN(x)) return '';
        x = Math.round(Number(x));
        const s = x.toString();
        let last3 = s.slice(-3);
        let rest = s.slice(0, s.length - 3);
        if (rest !== '') {
        last3 = ',' + last3;
        return rest.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + last3;
        }
        return last3;
    }

    function valueFromFormatted(str){
        return parseInt((str||'').replace(/[^\d]/g,'')) || 0;
    }

    function updateTrack(){
        const minVal = parseInt(rangeMin.value,10);
        const maxVal = parseInt(rangeMax.value,10);
        const percentMin = ((minVal - MIN) / (MAX - MIN)) * 100;
        const percentMax = ((maxVal - MIN) / (MAX - MIN)) * 100;

        track.style.background =
        `linear-gradient(to right,
        #e6f2ff ${percentMin}%,
        #17a2b8 ${percentMin}%,
        #17a2b8 ${percentMax}%,
        #e6f2ff ${percentMax}%)`;
    }

    function updateHidden(){
        const minNum = parseInt(rangeMin.value,10);
        const maxNum = parseInt(rangeMax.value,10);

        // full range → Any Range
        if (minNum === MIN && maxNum === MAX) {
            hidden.value = "Any Range";
            return;
        }

        hidden.value = `${formatIN(minNum)} - ${formatIN(maxNum)}`;
    }

    function syncFromSlider(){
        let a = parseInt(rangeMin.value,10);
        let b = parseInt(rangeMax.value,10);

        if (a > b - STEP) a = b - STEP;
        if (b < a + STEP) b = a + STEP;

        rangeMin.value = a;
        rangeMax.value = b;

        inputMin.value = formatIN(a);
        inputMax.value = formatIN(b);

        updateTrack();
        updateHidden();
    }

    // Drag slider
    rangeMin.addEventListener('input', syncFromSlider);
    rangeMax.addEventListener('input', syncFromSlider);

    // Manual input
    inputMin.addEventListener('change', ()=>{
        let val = valueFromFormatted(inputMin.value);
        val = Math.max(MIN, Math.min(MAX-STEP,val));
        val = Math.round(val/STEP)*STEP;
        rangeMin.value = val;
        inputMin.value = formatIN(val);
        syncFromSlider();
    });

    inputMax.addEventListener('change', ()=>{
        let val = valueFromFormatted(inputMax.value);
        val = Math.max(MIN+STEP, Math.min(MAX,val));
        val = Math.round(val/STEP)*STEP;
        rangeMax.value = val;
        inputMax.value = formatIN(val);
        syncFromSlider();
    });

    inputMin.addEventListener('blur', ()=> inputMin.value = formatIN(valueFromFormatted(inputMin.value)));
    inputMax.addEventListener('blur', ()=> inputMax.value = formatIN(valueFromFormatted(inputMax.value)));

    // initialize
    syncFromSlider();

})();

</script>