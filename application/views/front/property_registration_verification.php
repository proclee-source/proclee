    <?php $this->load->view('front/header'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Property Registration Check in MP | Verified Records – Proclee</title>
    <meta name="description" content="Verify property registration details including registration number, date, seller, purchaser, and address. Verified by official records.">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="Property Registration Check – Official Records">
    <meta property="og:description" content="Check verified property registration details across MP. Ensure safe property transactions.">
    <meta property="og:url" content="https://proclee.com/property-registration-verification">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Property Registration Records – Verified Details">
    <meta name="twitter:description" content="Verify property registration details to avoid risky deals.">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <link href="<?= base_url('new_assets/libs/sweetalert2/sweetalert2.min.css') ?>" rel="stylesheet" type="text/css" />

    <style>
        .select2-container--default .select2-selection--single {
            border: 1px solid #ced4da !important;
        }
        .select2-container .select2-selection--single {
            height: 36px !important;
            padding-top: 3px;
        }
        .fa-info-circle {
            color: #00597b;
        }
        .blur {
            filter: blur(5px);
            pointer-events: none;
        }
        .overlay {
            position: fixed;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            z-index: 999;
            display: none;
        }
        .court-box {
            background: linear-gradient(135deg, #f5f7fa 0%, #dbe9f4 100%);
            padding: 20px;
            border-radius: 15px;
            font-family: 'Arial', sans-serif;
            max-width: 100%;
            margin: 20px 0;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }
        .court-box:hover {
            box-shadow: 0 16px 50px rgba(0, 0, 0, 0.2);
        }
        .court-box h2 {
            color: #1a365d;
            font-size: 28px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 40px;
            line-height: 1.3;
        }
        .court-features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }
        .court-feature {
            background: rgba(255, 255, 255, 0.95);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            border-left: 4px solid #1a365d;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }
        .court-feature:hover {
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
            transform: translateY(-4px);
        }
        .court-feature h4 {
            color: #1a365d;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            line-height: 1.4;
        }
        .court-feature h5 {
            color: #2a4365;
            font-size: 16px;
            font-weight: 600;
            margin: 10px 0;
        }
        .court-feature p {
            color: #4a5568;
            font-size: 14px;
            line-height: 1.6;
            margin: 0;
        }
        @media (max-width: 768px) {
            .court-box {
                padding: 25px;
                margin: 10px;
            }
            .court-box h2 {
                font-size: 24px;
            }
            .court-features {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            .court-feature {
                padding: 20px;
            }
        }
        .search-bar-container {
            display: none;
            position: sticky;
            top: 320px;
            z-index: 1000;
            background-color: #0A475F;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
            margin-left: -1035px;
            width: 250px;
            height: 180px;
            margin-top: 5rem !important;
        }
        .search-bar h4 {
            font-size: 1.2rem;
            margin-bottom: 15px;
            color: #fff;
            font-weight: 600;
            text-align: left;
        }
        #regResultSearch {
            width: 100%;
            padding: 10px 14px;
            font-size: 1rem;
            border: 1px solid #ced4da;
            border-radius: 4px;
            transition: box-shadow 0.2s ease-in-out, border-color 0.2s ease-in-out;
            height: 60px;
            font-size: 13px;
            resize: none;
        }
        #regResultSearch:focus {
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.2);
            border-color: #28a745;
            outline: none;
        }
        #resultCount {
            font-size: 0.9rem;
            color: #007bff;
        }
        .property_reg_response {
            padding: 0 15px;
        }
        @media (max-width: 991px) {
            .search-bar-container {
                position: static;
                width: 100%;
                margin-left: 0;
                border-radius: 0;
                box-shadow: none;
                border-bottom: 1px solid #ddd;
            }
        }
        @media (max-width: 767px) {
            .property_reg_response {
                padding: 0;
            }
        }
        .required-asterisk {
            color: #ff0000;
            font-size: 1.2rem;
            margin-left: 4px;
            display: inline-block;
            animation: zoomInOut 1.5s ease-in-out infinite;
        }
        @keyframes zoomInOut {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.3); }
        }
          /* Existing styles remain unchanged, adding new animation for smaller zoom */
    @keyframes smallZoomInOut {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); } /* Reduced from 1.3 to 1.1 for smaller zoom */
    }
    @media (max-width: 991px) {
        .live-banner-container {
            position: static;
            width: 100%;
            margin-left: 0;
            border-radius: 0;
            box-shadow: none;
            border-bottom: 1px solid #ddd;
        }
    }
    </style>
    <style>
/* Autocomplete dropdown box */
.ui-autocomplete {
    z-index: 1051 !important; /* Above modals */
    max-height: 200px;
    overflow-y: auto;
    background-color: #fff;
    border: 1px solid #ced4da;
    border-radius: 0.375rem;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    font-family: 'Segoe UI', sans-serif;
    font-size: 14px;
}

/* Each item in the list */
.ui-menu-item-wrapper {
    padding: 8px 12px;
    cursor: pointer;
    color: #212529;
}

/* Hover/focus effect */
.ui-menu-item-wrapper.ui-state-active {
    background-color: #0d6efd;
    color: #fff;
    border-radius: 0.375rem;
}
</style>

</head>
<body>
    <script src="<?= base_url('new_assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>
    <script>
        var csrfTokenName = '<?= $this->security->get_csrf_token_name(); ?>';
        var csrfHash = '<?= $this->security->get_csrf_hash(); ?>';
        var amount = '<?= $document_amount ? $document_amount : '200'; ?>';
    </script>
    <?php
    require(APPPATH . '/third_party/raz/vendor/autoload.php');
    use Razorpay\Api\Api;
    $api = new Api(RAZOR_PAY_KEY_ID, RAZOR_KEY_SCRIPT);
    ?>

    <section class="banner_section">
        <div class="container">
            <h2>Property Title Verification</h2>
            <div id="main">
                <div class="content">
                    <ul class="breadcrumb comman">
                        <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                        <li><a href="<?= base_url('legal') ?>">Legal</a></li>
                        <li><a href="<?= current_url() ?>">Property Title Verification</a></li>
                    </ul>
                    <?php if ($this->session->flashdata('msg')): ?>
                        <?= $this->session->flashdata('msg'); ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="legal_section" id="singleservice" style="padding: 0px 0 60px 0;">
        <div class="container">
            <div class="court-box">
                <h2>Start Your Title Check Now — One Click. Full Clarity. Zero Risk.</h2>
                <div class="court-features">
                    <div class="court-feature">
                        <h4>1. Importance of Title Check</h4>
                        <p>Verifying a property title is crucial to ensure rightful ownership and protect yourself from legal disputes, fraud, or hidden mortgages. Traditionally, this process is tedious, time-consuming, and requires visits to offices and scrutiny of complex legal documents.</p>
                    </div>
                    <div class="court-feature">
                        <h4>2. Smart Title Check Solution</h4>
                        <!-- <h5>Access Verified Registration Documents</h5> -->
                        <p>Proclee.com simplifies this with its smart Title Check feature—offering instant access to ownership records, registration details.  One click, full clarity.</p>
                    </div>
                </div>
            </div>
            
        </div>
    </section>

   <section class="search_notice bg-blue pt-4" id="">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10 col-sm-12">
                <div class="heading">
                    <h2>Verify Property Title</h2>
                    <p>Fill up the property registration details as mentioned below</p>
                </div>
                <div class="formsection m-auto">
                    <?= csrftoken() ?>
                    <div class="row">
                        <div class="col-lg-12">
    <div class="form-group mb-3 position-relative">
        <label for="property_address"><b>Property Address</b></label>
       <input type="text" id="property_address" name="property_address" class="form-control" placeholder="Enter Property Address *">

        <i class="fa fa-info-circle position-absolute" 
           data-toggle="tooltip" 
           data-placement="top" 
           title="enter plot/khasra/colony/village/district of the property"
           style="color: #0A475F; right: 15px; top: 67%; transform: translateY(-50%); cursor: pointer;font-size: 19px;"></i>
    </div>
    <span class="text-danger invalid_property_address"></span>
</div>

                         
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="property_address"><b>Name of Seller(Party From)</b>
                                <!-- <span class="required-asterisk">*</span> -->
                            </label>
                                <input class="form-control" id="seller_name" placeholder="Name of Seller(Party From) *" name="seller_name">
                                <span class="text-danger invalid_seller_name"></span>
                            </div>
                        </div>
                         
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="property_address"><b>Name of Purchaser(Party To)</b>
                                <!-- <span class="required-asterisk">*</span> -->
                            </label>
                                <input class="form-control" id="purchaser_name" placeholder="Name of Purchaser(Party To) *" name="purchaser_name">
                                <span class="text-danger invalid_purchaser_name"></span>
                            </div>
                        </div>
                       <div class="col-lg-6">
    <div class="form-group mb-3 position-relative">
        <label for="reg_no"><b>Registration No.</b></label>

        <input class="form-control pr-5" id="reg_no" placeholder="Registration No. *" name="reg_no">

        <i class="fa fa-info-circle position-absolute"
           data-toggle="tooltip"
           data-placement="top"
           title="E.g. MP059712015A1143418"
           style="color: #0A475F; right: 15px; top: 65%; transform: translateY(-50%); cursor: pointer; font-size: 18px;"></i>

        <span class="text-danger invalid_reg_no"></span>
    </div>
</div>
        <div class="col-lg-6">
    <div class="form-group mb-3">
        <label for="deed_type"><b>Deed Type</b></label>
        <select class="form-control" id="deed_type" name="deed_type">
            <option value="" selected>All</option>
            <option value="Conveyance">Conveyance</option>
            <option value="Lease Deed">Lease Deed</option>
            <option value="Mortgage">Mortgage</option>
        </select>
        <span class="text-danger invalid_deed_type"></span>
    </div>
</div>

                       <div class="col-lg-6">
    <div class="form-group mb-3">
        <label for="reg_date_from"><b>From Date</b></label>
        <input class="form-control" id="reg_date_from" placeholder="From Date (DD/MM/YYYY)" name="reg_date_from">
        <span class="text-danger invalid_reg_date_from"></span>
    </div>
</div>
<div class="col-lg-6">
    <div class="form-group mb-3">
        <label for="reg_date_to"><b>To Date</b></label>
        <input class="form-control" id="reg_date_to" placeholder="To Date (DD/MM/YYYY)" name="reg_date_to">
        <span class="text-danger invalid_reg_date_to"></span>
    </div>
</div>
                        
             

                        
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="state_id"><b>Select State</b><span class="required-asterisk">*</span></label>
                                <select class="form-control" name="state_id" id="state_id" onfocus="selectcity(this.value)">
                                    <?php if (!empty($statedata)): ?>
                                        <?php foreach ($statedata as $value): ?>
                                            <option value="<?= $value->st_id ?>"><?= $value->st_name ?></option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="city_id"><b>Select City</b><span class="required-asterisk">*</span></label>
                                <select class="form-select" name="city_id" id="city_id" onclick="selectcity($('#state_id').val())">
                                    <option value="">Select City</option>
                                </select>
                                <span class="text-danger invalid_city_id"></span>
                            </div>
                        </div>
                        <div class="col-lg-12 d-sm-flex">
                            <p>
                                👉 Click here to download sample
                                <a href="<?= base_url('assets/sample_reports/property_title_verify_sample.pdf') ?>" target="_blank" title="Download Sample Property Registration Check Report">
                                    Property Title Verify Report
                                </a>
                            </p>
                        </div>
                        <div class="col-lg-12 text-center mb-3" style="max-width: 765px;">
                            <button id="submit_btn" onclick="SearchPropertyReg()" class="btn">Search</button>
                            <span id="loadingGif" style="display:none;">
                                <img src="<?= base_url('assets/images/85891-search.gif') ?>" style="width: 96px; height: 90px; padding: 5px 0px 0px 0px;">
                            </span>
                        </div>
                        <!-- <div class="live-banner-container mt-3" style="position: relative; bottom: 330px; z-index: 1000; background: linear-gradient(135deg, #1a365d 0%, #528FF0 100%); padding: 15px; border-radius: 12px; box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1); margin-left: -1035px; width: 250px; height: auto;text-align: center; color: #fff; font-family: 'Arial', sans-serif; animation: smallZoomInOut 1.5s ease-in-out infinite;">
    <h4 style="font-size: 1.1rem; font-weight: bold; margin: 0;">Property Title Check for Indore and Bhopal is now live</h4>
    <p style="font-size: 0.8rem; margin: 8px 0 0;">fast, reliable, and one click away</p>
</div> -->
                        <div class="search-bar-container mt-3" id="resultSearchBar" style="width: 250px; height: 180px; margin-top: 4.5rem !important;">
                            <div class="search-bar">
                                <h4>Search your property from below results</h4>
                                <textarea id="regResultSearch" class="form-control" placeholder="Enter registration no/seller/purchaser/address..." style="height: 60px; font-size: 13px; padding: 8px; resize: none;"></textarea>
                                <div id="resultCount" class="mt-2"></div>
                            </div>
                        </div>
                        <div class="property_reg_response mt-4" style="margin-top: 3.5rem !important; margin-left: 20px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="viewnotice" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <button class="btn btn-defaut text-danger btn-sm" onclick="closeModal()" style="max-width:35px;font-weight:bold" title="Close"> X </button>
                <div class="modal-body"></div>
            </div>
        </div>
    </div>

    <div id="paymentModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentModalLabel">Payment</h5>
                    <button type="button" class="close" data-dismiss="modal" id="closePaymentModal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('welcome/paymentService') ?>" method="get" id="paymentForm">
                        <input type="hidden" id="service_order_id" name="service_order_id">
                        <input type="hidden" id="detailtype" name="detailtype">
                        <input type="hidden" id="nid" name="nid">
                        <input type="hidden" value="" id="paymentid" name="payment_id" />
                    </form>
                    <div class="paymentbox text-center">
                        <img src="<?= base_url('assets/images/logo-proclee.png') ?>" class="img-fluid" width="20%">
                        <h3>To view this document, you need to make a payment of ₹ <?= $document_amount ? $document_amount : '200'; ?>/-</h3>
                        <button class="btn btn-primary" id="rzp-button1">₹ <?= $document_amount ? $document_amount : '200'; ?> Pay Now</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $this->load->view('front/footer'); ?>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.14.1/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
    $(document).on('click', '.view-regnotice-btn', function(e) {
        e.preventDefault();
        var nid = $('#nid').val();
        var regId = $(this).data('id');
        var detailType = $(this).data('type');
        $.ajax({
            url: "<?= base_url('welcome/viewregistration') ?>",
            type: "GET",
            data: { id: regId, detailtype: detailType },
            success: function(response) {
                $('#viewnotice .modal-body').html(response);
                var myModal = new bootstrap.Modal(document.getElementById('viewnotice'), { keyboard: false });
                myModal.show();
                $('.center-text[data-id="' + regId + '"]').remove();
            },
            error: function(xhr, status, error) {
                showAlert('Error', 'Something went wrong. Please try again.', 'error');
            }
        });
    });

    var currentRegId = null;

    $(document).on('click', '.center-text', function (e) {
        e.preventDefault();
        var regId = $(this).data('id');
        var detailType = $(this).data('type');
        var payAmount = parseInt(amount) * 100;
        currentRegId = regId;

        $.ajax({
            url: '<?= base_url('subscription/check_free_payment_limit'); ?>',
            type: 'POST',
            dataType: 'json',
            data: {
                category_id: 9, // 9 for registration verification
                [csrfTokenName]: csrfHash
            },
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire('Unlocked!', 'You have used ' + response.used + ' out of ' + response.limit + ' free unlocks.', 'success');
                    $('.blur-content-' + regId).css({
                        filter: 'none',
                        pointerEvents: 'auto',
                        userSelect: 'auto'
                    });
                    $('.center-text[data-id="' + regId + '"]').remove();
                    $.ajax({
                        url: '<?= base_url('welcome/save_paid_data_registration') ?>',
                        type: 'POST',
                        data: {
                            registration_id: regId,
                            user_id: '<?= $this->session->userdata('userLoginID') ?>',
                            payment_status: 1,
                            status: 1,
                            [csrfTokenName]: csrfHash
                        },
                        success: function() {
                            console.log('Saved to tbl_paid_data_registration');
                        },
                        error: function() {
                            console.log('Failed to save to tbl_paid_data_registration');
                        }
                    });
                } else if (response.status === 'error' && (response.message.includes('free unlock limit') || response.message.includes('No active subscription found'))) {
                    createRazorpayOrder(payAmount);
                } else {
                    alert(response.message || 'Error processing your request.');
                }
            },
            error: function(xhr, status, error) {
                alert('Error checking free payment limit. Please try again.');
            }
        });
    });

    function createRazorpayOrder(amount) {
        function updateCsrfTokens(tokenName, tokenHash) {
            csrfTokenName = tokenName;
            csrfHash = tokenHash;
            $('meta[name="csrf-token"]').attr('content', csrfHash);
        }

        $.ajax({
            url: '<?= base_url('welcome/RazorPayOrder') ?>',
            type: 'POST',
            data: {
                amount: amount,
                category_id: 9,
                [csrfTokenName]: csrfHash
            },
            dataType: 'json',
            success: function (order) {
                if (order.error) {
                    alert("Order creation failed: " + order.error);
                    return;
                }
                if (order.csrfTokenName && order.csrfHash) {
                    updateCsrfTokens(order.csrfTokenName, order.csrfHash);
                }
                var options = {
                    key: "<?= RAZOR_PAY_KEY_ID ?>",
                    amount: amount,
                    currency: "INR",
                    name: "Proclee",
                    image: "https://res.cloudinary.com/proclee-insignia/image/upload/c_scale,h_80/v1/proclee/309604173",
                    description: "Payment for Property Registration Report",
                    order_id: order.id,
                    handler: function (response) {
                        $.ajax({
                            url: '<?= base_url('welcome/Noticeviewpayment') ?>',
                            type: 'POST',
                            data: {
                                formData: {
                                    payment_id: response.razorpay_payment_id,
                                    service_order_id: response.razorpay_order_id,
                                    signature: response.razorpay_signature,
                                    category_id: 9
                                },
                                [csrfTokenName]: csrfHash
                            },
                            dataType: 'json',
                            success: function (data) {
                                if (data.csrfTokenName && data.csrfHash) {
                                    updateCsrfTokens(data.csrfTokenName, data.csrfHash);
                                }
                                if (data.status === 'success' || data.status === '1') {
                                    $('.blur-content-' + currentRegId).css({
                                        filter: 'none',
                                        pointerEvents: 'auto',
                                        userSelect: 'auto'
                                    });
                                    $('.center-text[data-id="' + currentRegId + '"]').remove();
                                    $.ajax({
                                        url: '<?= base_url('welcome/save_paid_data_registration') ?>',
                                        type: 'POST',
                                        data: {
                                            registration_id: currentRegId,
                                            user_id: '<?= $this->session->userdata('userLoginID') ?>',
                                            payment_status: 1,
                                            status: 1,
                                            [csrfTokenName]: csrfHash
                                        },
                                        success: function() {
                                            console.log('Saved to tbl_paid_data_registration');
                                        },
                                        error: function() {
                                            console.log('Failed to save to tbl_paid_data_registration');
                                        }
                                    });
                                    showAlert('Success', 'Thank you for choosing Proclee.com! Your registration data is now unlocked.', 'success');
                                } else {
                                    saveFailedTransaction(
                                        response.razorpay_payment_id,
                                        response.razorpay_order_id,
                                        data.message || 'Payment verification failed'
                                    );
                                    showAlert('Error', 'Payment verification failed: ' + (data.message || 'Unknown error'), 'error');
                                }
                            },
                            error: function (xhr, status, error) {
                                saveFailedTransaction(
                                    response.razorpay_payment_id,
                                    response.razorpay_order_id,
                                    'AJAX request failed: ' + error
                                );
                                showAlert('Error', 'Payment verification request failed. Please contact support.', 'error');
                            }
                        });
                    },
                    theme: { color: "#528FF0" },
                    prefill: {
                        name: "<?= $this->session->userdata('name') ?? '' ?>",
                        email: "<?= $this->session->userdata('email') ?? '' ?>",
                        contact: "<?= $this->session->userdata('mobile') ?? '' ?>"
                    },
                    modal: {
                        ondismiss: function() {
                            console.log('[Razorpay] Payment modal dismissed');
                        }
                    }
                };
                var rzp = new Razorpay(options);
                rzp.open();
            },
            error: function (xhr, status, error) {
                showAlert('Error', 'Error creating order. Please try again later.', 'error');
            }
        });
    }

    function showAlert(title, message, type) {
        Swal.fire({
            icon: type,
            title: title,
            text: message,
            confirmButtonText: 'OK'
        });
    }

    function saveFailedTransaction(payment_id, service_order_id, reason) {
        $.ajax({
            url: '<?= base_url('welcome/saveFailedTransaction') ?>',
            type: 'POST',
            data: {
                payment_id: payment_id,
                service_order_id: service_order_id,
                reason: reason,
                [csrfTokenName]: csrfHash
            },
            success: function(response) {
                console.log("Failed transaction logged successfully.");
            },
            error: function() {
                console.log("Failed to log transaction.");
            }
        });
    }

   $(document).ready(function () {
    $('#city_id').select2({
        placeholder: "Select City",
        allowClear: true,
        width: '100%'
    });

    selectcity($('#state_id').val());

    $('#city_id').on('select2:open', function () {
        setTimeout(function () {
            const searchField = $('.select2-search__field');
            searchField.off('input').on('input', function () {
                setTimeout(function () {
                    const $visible = $('.select2-results__option').not('.select2-results__message');
                    if ($visible.length === 1) {
                        const optionValue = $visible.attr('id')?.split('-').pop();
                        $('#city_id').val(optionValue).trigger('change').select2('close');
                    }
                }, 150);
            });
        }, 100);
    });

    // Initialize datepickers for both fields
    $('#reg_date_from, #reg_date_to').datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true
    });

    // Ensure To Date is not earlier than From Date
    $('#reg_date_from').on('changeDate', function (selected) {
        var startDate = selected.date;
        $('#reg_date_to').datepicker('setStartDate', startDate);
    });

    $('#reg_date_to').on('changeDate', function (selected) {
        var endDate = selected.date;
        $('#reg_date_from').datepicker('setEndDate', endDate);
    });
});

    // function selectcity(id) {
    //     $.ajax({
    //         url: "<?= base_url('welcome/city') ?>",
    //         type: "get",
    //         data: { state_id: id },
    //         success: function (data) {
    //             $('#city_id').html(data);
    //             $('#city_id').select2({
    //                 placeholder: "Select City",
    //                 allowClear: true,
    //                 width: '100%'
    //             });
    //         }
    //     });
    // }

   function SearchPropertyReg() {
    $('.invalid').html('');
    if (
        $('#property_address').val().trim() === '' &&
        $('#seller_name').val().trim() === '' &&
        $('#reg_no').val().trim() === '' &&
        $('#purchaser_name').val().trim() === ''
    ) {
        $('.invalid_property_address').html('At least one of Property Address, Seller Name,  Purchaser Name, or registration number is required.');
        return false;
    }
    if ($('#city_id').val() === '') {
        $('.invalid_city_id').html('City field is required.');
        return false;
    }

    var reg_no = $('#reg_no').val();
    var reg_date_from = $('#reg_date_from').val();
    var reg_date_to = $('#reg_date_to').val();
    var seller_name = $('#seller_name').val();
    var purchaser_name = $('#purchaser_name').val();
    var property_address = $('#property_address').val();
    var district = $('#district').val();
    var state = $('#state_id').val();
    var city = $('#city_id').val();
    var deed_type = $('#deed_type').val();
    $("#submit_btn").prop("disabled", true);
    $("#loadingGif").show();
    $.ajax({
        url: '<?= base_url('welcome/property_registration_verification') ?>',
        type: 'GET',
        data: {
            reg_no: reg_no,
            reg_date_from: reg_date_from,
            reg_date_to: reg_date_to,
            seller_name: seller_name,
            purchaser_name: purchaser_name,
            property_address: property_address,
            district: district,
            state_id: state,
            city_id: city,
            deed_type: deed_type,
            page: 1 // Reset to first page on new search
        },
        success: function(data) {
            $("#submit_btn").prop("disabled", false);
            $("#loadingGif").hide();
            $('.property_reg_response').html(data);
            $('[data-toggle="tooltip"]').tooltip();
            if (data.trim().length > 0 && $('.property_reg_response .row').length > 0) {
                $('#resultSearchBar').css('display', 'block');
            } else {
                $('#resultSearchBar').css('display', 'none');
            }
            $('#regResultSearch').val('');
            filterRegResultCards();
        }
    });
}

    function viewnotice(id, detailtype) {
        $.ajax({
            url: '<?= base_url('welcome/viewregistration') ?>',
            type: 'GET',
            data: { id: id, detailtype: detailtype },
            success: function(data) {
                if (data.indexOf(',') !== -1) {
                    var response = data.split(',');
                    var insert_service = response[0];
                    var status = response[1];
                } else {
                    var insert_service = data;
                    var status = null;
                }
                if (status == 1) {
                    window.location = '<?= base_url("user-login") ?>';
                } else if (status == 2) {
                    $('#service_order_id').val(insert_service);
                    $('#detailtype').val(detailtype);
                    $('#nid').val(id);
                    $('#paymentModal').modal('show');
                    $('body').css('overflow', '');
                } else {
                    $('#viewnotice .modal-body').html(data);
                    var myModal = new bootstrap.Modal(document.getElementById('viewnotice'), { keyboard: false });
                    myModal.show();
                }
            }
        });
    }

    function closeModal() {
        $('#viewnotice').modal('hide');
    }

    function myFunction() {
        let x = document.getElementById("reg_no");
        if (x.value == '') {
            document.getElementById("reg_no").placeholder = "Registration Number (Eg. 12345/2023) *";
        } else {
            document.getElementById("reg_no").placeholder = 'Registration Number';
        }
    }

    $(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });

    $(document).ready(function() {
        $('#closePaymentModal').click(function() {
            $('#paymentModal').modal('hide');
            $('body').css('overflow', '');
            $('body').css('padding-right', '');
        });
    });

    (function() {
        var userEmail = "<?= isset($user_email) ? $user_email : '' ?>";
            console.log('userEmail:', userEmail);
console.log('removeBlur called');
        var allowedEmail = ["manoj.snginfo@gmail.com", "nishant.snginfo@gmail.com", "amanrajput79644@gmail.com", "procleemarketing@gmail.com", "praveshpandey@proclee.com"];
        function removeBlur() {
            document.querySelectorAll('[class^="blur-content-"], [class^="blurred-"], [class^="blurred-content-"], [class^="btn btn-primary generate-certificate-btn blur-content-"]').forEach(function(el) {
                el.style.filter = '';
                el.style.pointerEvents = '';
                el.style.userSelect = '';
            });
            document.querySelectorAll('.center-text').forEach(function(el) {
                el.style.pointerEvents = 'none';
                el.style.userSelect = 'none';
                el.style.cursor = 'default';
                el.style.opacity = '0.8';
            });
        }
        if (allowedEmail.includes(userEmail)) {
            removeBlur();
            var observer = new MutationObserver(function(mutations) {
                removeBlur();
            });
            observer.observe(document.body, { childList: true, subtree: true });
        }
    })();


 $(document).on('click', '.generate-certificate-btn', function() {
    var btn = $(this);
    if (btn.prop('disabled')) return; // Prevent multiple clicks
    var registration_id = $(this).data('id');
    console.log('Registration ID:', registration_id); // Debug
    if (!registration_id) {
        alert('Error: No registration ID provided.');
        btn.prop('disabled', false).html('<i class="fas fa-file-pdf"></i> Generate Report');
        return;
    }

    // Collect form inputs
    var formData = {
        registration_id: registration_id,
        reg_no: $('#reg_no').val(),
        reg_date: $('#reg_date').val(),
        deed_type: $('#deed_type').val(),
        seller_name: $('#seller_name').val(),
        purchaser_name: $('#purchaser_name').val(),
        property_address: $('#property_address').val(),
        state_id: $('#state_id').val(),
        city_id: $('#city_id').val(),
        [csrfTokenName]: csrfHash // Include CSRF token
    };

    console.log('Form Data:', formData); // Debug

    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Generating...');

    $.ajax({
        url: '<?= base_url('welcome/generate_registration_certificate') ?>',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
    console.log('Response:', response); // Debug
    btn.prop('disabled', false).html('<i class="fas fa-file-pdf"></i> Generate Report');
    
    if (response.status === 'success') {
        // Update CSRF token if provided in response
        if (response.csrfTokenName && response.csrfHash) {
            csrfTokenName = response.csrfTokenName;
            csrfHash = response.csrfHash;
            $('meta[name="csrf-token"]').attr('content', csrfHash);
        }

        // Directly start the download without showing alert
        window.location.href = response.download_url;
        
    } else {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: response.message || 'Failed to generate certificate.',
            confirmButtonText: 'OK'
        });
    }
}
,
        error: function(xhr, status, error) {
            console.log('AJAX Error:', xhr, status, error); // Debug
            btn.prop('disabled', false).html('<i class="fas fa-file-pdf"></i> Generate Report');
            Swal.fire({
                icon: 'error',
                title: 'Request Failed',
                text: 'Request failed: ' + error,
                confirmButtonText: 'OK'
            });
        }
    });
});

   function filterRegResultCards() {
    var input = document.getElementById('regResultSearch');
    if (!input) return;
    var filter = input.value.toLowerCase().trim();
    var container = document.querySelector('.property_reg_response');
    if (!container) return;

    // If search query is empty, perform client-side filtering on current page
    if (!filter) {
        var cards = container.querySelectorAll('.row:not(.mt-4)'); // Exclude pagination row
        var visibleCount = 0;
        cards.forEach(function(card) {
            card.style.display = "";
            visibleCount++;
        });
        var totalResults = cards.length;
        document.getElementById('resultCount').innerHTML = `<small class="text-info">Showing ${visibleCount} of ${totalResults} results</small>`;
        return;
    }

    // Perform server-side search
    var reg_no = $('#reg_no').val();
    var reg_date_from = $('#reg_date_from').val();
    var reg_date_to = $('#reg_date_to').val();
    var seller_name = $('#seller_name').val();
    var purchaser_name = $('#purchaser_name').val();
    var property_address = $('#property_address').val();
    var district = $('#district').val();
    var state = $('#state_id').val();
    var city = $('#city_id').val();
    var deed_type = $('#deed_type').val();
    
    $("#submit_btn").prop("disabled", true);
    $("#loadingGif").show();
    
    $.ajax({
        url: '<?= base_url('welcome/property_registration_verification') ?>',
        type: 'GET',
        data: {
            reg_no: reg_no,
            reg_date_from: reg_date_from,
            reg_date_to: reg_date_to,
            seller_name: seller_name,
            purchaser_name: purchaser_name,
            property_address: property_address,
            district: district,
            state_id: state,
            city_id: city,
            deed_type: deed_type,
            page: 1, // Reset to first page for search
            search_query: filter // Add search query
        },
        success: function(data) {
            $("#submit_btn").prop("disabled", false);
            $("#loadingGif").hide();
            $('.property_reg_response').html(data);
            $('[data-toggle="tooltip"]').tooltip();
            if (data.trim().length > 0 && $('.property_reg_response .row:not(.mt-4)').length > 0) {
                $('#resultSearchBar').css('display', 'block');
                // Update result count
                var cards = $('.property_reg_response .row:not(.mt-4)');
                var totalResults = parseInt($('.pagination').data('total-records') || cards.length);
                var visibleCount = cards.length;
                document.getElementById('resultCount').innerHTML = `<small class="text-info">Showing ${visibleCount} of ${totalResults} results</small>`;
            } else {
                $('#resultSearchBar').css('display', 'none');
            }
            // Scroll to top of results
            $('html, body').animate({
                scrollTop: $('.property_reg_response').offset().top
            }, 500);
        },
        error: function(xhr, status, error) {
            $("#submit_btn").prop("disabled", false);
            $("#loadingGif").hide();
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to fetch search results. Please try again.',
                confirmButtonText: 'OK'
            });
        }
    });
}

// Update the loadPage function to include search_query
function loadPage(page) {
    var reg_no = $('#reg_no').val();
    var reg_date_from = $('#reg_date_from').val();
    var reg_date_to = $('#reg_date_to').val();
    var seller_name = $('#seller_name').val();
    var purchaser_name = $('#purchaser_name').val();
    var property_address = $('#property_address').val();
    var district = $('#district').val();
    var state = $('#state_id').val();
    var city = $('#city_id').val();
    var deed_type = $('#deed_type').val();
    var search_query = $('#regResultSearch').val().trim();
    
    $("#submit_btn").prop("disabled", true);
    $("#loadingGif").show();
    
    $.ajax({
        url: '<?= base_url('welcome/property_registration_verification') ?>',
        type: 'GET',
        data: {
            reg_no: reg_no,
            reg_date_from: reg_date_from,
            reg_date_to: reg_date_to,
            seller_name: seller_name,
            purchaser_name: purchaser_name,
            property_address: property_address,
            district: district,
            state_id: state,
            city_id: city,
            deed_type: deed_type,
            page: page,
            search_query: search_query
        },
        success: function(data) {
            $("#submit_btn").prop("disabled", false);
            $("#loadingGif").hide();
            $('.property_reg_response').html(data);
            $('[data-toggle="tooltip"]').tooltip();
            if (data.trim().length > 0 && $('.property_reg_response .row:not(.mt-4)').length > 0) {
                $('#resultSearchBar').css('display', 'block');
                // Update result count
                var cards = $('.property_reg_response .row:not(.mt-4)');
                var totalResults = parseInt($('.pagination').data('total-records') || cards.length);
                var visibleCount = cards.length;
                document.getElementById('resultCount').innerHTML = `<small class="text-info">Showing ${visibleCount} of ${totalResults} results</small>`;
            } else {
                $('#resultSearchBar').css('display', 'none');
            }
            $('#regResultSearch').val(search_query); // Restore search query
            $('html, body').animate({
                scrollTop: $('.property_reg_response').offset().top
            }, 500);
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('regResultSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterRegResultCards();
        });
    }
});
    </script>
    <!-- Include jQuery & jQuery UI -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize autocomplete for property_address
    $("#property_address").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "<?php echo base_url('welcome/get_address_suggestions'); ?>",
                dataType: "json",
                data: {
                    term: request.term
                },
                success: function(data) {
                    response(data);
                }
            });
        },
        minLength: 2, // Start suggesting after 2 characters
        select: function(event, ui) {
            // Set the input value to the selected address
            $("#property_address").val(ui.item.value);

            // Set the state dropdown
            $("#state_id").val(ui.item.state_id).trigger('change');

            // Fetch and set the city dropdown with the selected city
            selectcity(ui.item.state_id, ui.item.city_id);

            return false; // Prevent default behavior
        }
    });

    // Initialize Select2 for city dropdown
    $('#city_id').select2({
        placeholder: "Select City",
        allowClear: true,
        width: '100%'
    });

    // Handle Select2 search to auto-select single result
    $('#city_id').on('select2:open', function() {
        setTimeout(function() {
            const searchField = $('.select2-search__field');
            searchField.off('input').on('input', function() {
                setTimeout(function() {
                    const $visible = $('.select2-results__option').not('.select2-results__message');
                    if ($visible.length === 1) {
                        const optionValue = $visible.attr('id')?.split('-').pop();
                        $('#city_id').val(optionValue).trigger('change').select2('close');
                    }
                }, 150);
            });
        }, 100);
    });

    // Initialize datepickers
    $('#reg_date_from, #reg_date_to').datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true
    });

    // Ensure To Date is not earlier than From Date
    $('#reg_date_from').on('changeDate', function(selected) {
        var startDate = selected.date;
        $('#reg_date_to').datepicker('setStartDate', startDate);
    });

    $('#reg_date_to').on('changeDate', function(selected) {
        var endDate = selected.date;
        $('#reg_date_from').datepicker('setEndDate', endDate);
    });

    // Call selectcity with the initial state value
    selectcity($('#state_id').val());
});
function selectcity(state_id, selected_city_id = null) {
    $.ajax({
        url: "<?= base_url('welcome/city') ?>",
        type: "get",
        data: { state_id: state_id },
        success: function(data) {
            $('#city_id').html(data);
            $('#city_id').select2({
                placeholder: "Select City",
                allowClear: true,
                width: '100%'
            });
            if (selected_city_id) {
                // Set the selected city after the dropdown is populated
                $('#city_id').val(selected_city_id).trigger('change');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching cities:', error);
            $('#city_id').html('<option value="">Select City</option>');
            $('#city_id').select2({
                placeholder: "Select City",
                allowClear: true,
                width: '100%'
            });
        }
    });
}
function loadPage(page) {
    var reg_no = $('#reg_no').val();
    var reg_date_from = $('#reg_date_from').val();
    var reg_date_to = $('#reg_date_to').val();
    var seller_name = $('#seller_name').val();
    var purchaser_name = $('#purchaser_name').val();
    var property_address = $('#property_address').val();
    var district = $('#district').val();
    var state = $('#state_id').val();
    var city = $('#city_id').val();
    var deed_type = $('#deed_type').val();
    
    $("#submit_btn").prop("disabled", true);
    $("#loadingGif").show();
    
    $.ajax({
        url: '<?= base_url('welcome/property_registration_verification') ?>',
        type: 'GET',
        data: {
            reg_no: reg_no,
            reg_date_from: reg_date_from,
            reg_date_to: reg_date_to,
            seller_name: seller_name,
            purchaser_name: purchaser_name,
            property_address: property_address,
            district: district,
            state_id: state,
            city_id: city,
            deed_type: deed_type,
            page: page
        },
        success: function(data) {
            $("#submit_btn").prop("disabled", false);
            $("#loadingGif").hide();
            $('.property_reg_response').html(data);
            $('[data-toggle="tooltip"]').tooltip();
            if (data.trim().length > 0 && $('.property_reg_response .row').length > 0) {
                $('#resultSearchBar').css('display', 'block');
            } else {
                $('#resultSearchBar').css('display', 'none');
            }
            $('#regResultSearch').val('');
            filterRegResultCards();
            // Scroll to top of results
            $('html, body').animate({
                scrollTop: $('.property_reg_response').offset().top
            }, 500);
        }
    });
}
</script>

</body>
</html>