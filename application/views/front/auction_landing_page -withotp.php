<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proclee Live Property Auctions</title>
    <!-- Bootstrap 5 CDN -->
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

    .btn-loading {
        pointer-events: none;
        opacity: 0.7;
    }
    </style>
</head>

<body class="bg-white text-dark">
    <!-- Hero Section -->
    <section class="text-dark text-center p-5"
        style="background: linear-gradient(to right, #fbcfe8, #fed7aa, #fef9c3);">
        <h1 class="fw-bold display-6">Proclee Live Property Auctions </h1>
        <p class="mt-3 fs-5">
            Proclee brings every property live auctions — clear, updated, and ready to explore.
            <br class="d-none d-md-block"> Stop scrolling through newspapers and bank sites.
        </p>
           
        <p class="mt-3 fs-5">
           Stay updated with live property auction alerts on your email or WhatsApp - at <strong> No cost.</strong>
        </p>
        <p class="highlight-text mt-3">
            Get properties for <span class="fw-bold">30–40% less</span> than market value
        </p>

        <!-- Hero Buttons -->
        <div class="mt-4 d-flex justify-content-center gap-2 flex-wrap">
            <a href="https://www.proclee.com/welcome/live_auctions" class="btn btn-danger fw-bold shadow hero-btn">
                👉 Explore Live Auctions Now
            </a>

            <button class="btn btn-success fw-bold shadow hero-btn" data-bs-toggle="modal"
                data-bs-target="#alertFormModal">
                📩 Get Regular Auction Alert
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
                <h5 class="modal-title text-center mb-4 fw-bold mt-3" style="color:#6b21a8;">Get Regular Auction Alerts</h5>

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
                    <!-- Professional gradient button -->
                    <button class="btn btn-gradient w-100 fw-bold mb-2" id="sendOtpBtn"
                        style="background: linear-gradient(90deg,#4f46e5,#3b82f6);color:white;">
                        <span class="btn-loader d-none"></span>
                        <span class="btn-text">Send OTP</span>
                    </button>

                    <div class="mt-2 d-none" id="otpDiv">
                        <label class="form-label fw-semibold">Enter OTP</label>
                        <input type="text" id="otp"   name="otp_verify"  class="form-control rounded-pill mb-2" maxlength="4">
                        <button class="btn btn-success w-100 fw-bold" id="verifyOtpBtn">Verify OTP</button>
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
                    </div>

                    <!-- Professional gradient button -->
                    <button class="btn btn-gradient w-100 fw-bold" id="submitAlertBtn"
                        style="background: linear-gradient(90deg,#2563eb,#3b82f6); color:white;">
                        <span class="btn-loader d-none"></span>
                        <span class="btn-text">Submit</span>
                    </button>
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
                <h4 class="text-success fw-bold mb-3">🎉 Thank You!</h4>
                <p>Your subscription is confirmed. You’ll now get instant WhatsApp & mobile updates for properties in your chosen area and price range.</p>
                <p class="mb-0">For comprehensive property verification and detailed auction information, visit 
                    <a href="https://proclee.com" target="_blank" class="fw-bold text-primary">Proclee.com</a>.
                </p>
                <button type="button" class="btn btn-success px-4 mt-3" data-bs-dismiss="modal">Close</button>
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
    $('#submitAlertBtn').click(function() {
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
    });

});
    </script>
</body>
</html>