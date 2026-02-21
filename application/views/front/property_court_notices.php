<!DOCTYPE html>
<html lang="en">

<head>
    <!--<title>Property Court Notices in MP | Verified Legal Disputes – Proclee</title>-->
    <!--<meta name="description"-->
    <!--    content="Stay aware of ongoing property court cases, legal disputes, and injunction notices. Verified by official records.">-->
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="Property Legal Notices – Court Disputes & Updates">
    <meta property="og:description"
        content="Browse active property court notices across MP. Stay safe from disputed properties.">
    <meta property="og:url" content="https://proclee.com/property-court-notice">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Court Cases on Properties – Verified Notices">
    <meta name="twitter:description"
        content="Check court-related property disputes and legal warnings to avoid risky deals.">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <link href="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />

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

    /* Search Bar Container */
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

    #courtResultSearch {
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

    #courtResultSearch:focus {
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.2);
        border-color: #28a745;
        outline: none;
    }

    #resultCount {
        font-size: 0.9rem;
        color: #007bff;
    }

    /* Results Container */
    .property_case_response {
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
        .property_case_response {
            padding: 0;
        }
    }

    /* Animated red asterisk for required fields */
    .required-asterisk {
        color: #ff0000;
        font-size: 1.2rem;
        margin-left: 4px;
        display: inline-block;
        animation: zoomInOut 1.5s ease-in-out infinite;
    }

    @keyframes zoomInOut {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.3);
        }
    }

    
   .live-auction-btn{
    display:inline-flex;                 /* changed from inline-block */
    align-items:center;
    gap:8px;
    padding:10px 26px;
    background:#ffd67a;
    color:#000000;
    font-size:14px;
    font-weight:600;
    border-radius:30px;
    text-decoration:none;
    box-shadow:0 4px 8px rgba(0,0,0,0.15);
    transition:all 0.25s ease;
}

/* ICON STYLE */
.live-auction-btn .la-icon{
    width:18px;
    height:18px;
    border-radius:50%;
    background:#000000;
    color:#ffd67a;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:12px;
    line-height:1;
}

.live-auction-btn:hover{
    background:#ffc94d;
    color:#000000;
    box-shadow:0 6px 14px rgba(0,0,0,0.2);
    transform:translateY(-1px);
}

/* optional: icon hover animation */
.live-auction-btn:hover .la-icon{
    transform:translateY(2px);
}

.action-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
}

 .search-note-box {
    background-color: aliceblue;          /* theme same */
    border: 1px solid rgba(0,0,0,0.15);      /* light border */
    border-radius: 6px;
    padding: 16px 18px;
    margin-bottom: 20px;
}
.search-note-box h5 {
    margin-bottom: 6px;
}

.search-note-box p {
    font-size: 14px;
    margin-bottom: 14px;
}


.form-group {
    overflow: visible !important;
}


#villageSuggestion {
    position: absolute;
    z-index: 999999;
    max-height: 220px;
    overflow-y: auto;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 4px;
    display: none;
}

#villageSuggestion .list-group-item {
    cursor: pointer;
    font-size: 14px;
    padding: 8px 12px;
}

#villageSuggestion .list-group-item:hover {
    background-color: #f5f5f5;
}

.readonly-select {
    pointer-events: none;
}

    </style>
</head>

<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script>
let isVillageAutoSelect = false;
var csrfTokenName = '<?= $this->security->get_csrf_token_name(); ?>';
var csrfHash = '<?= $this->security->get_csrf_hash(); ?>';
var amount = '<?= $document_amount ? $document_amount : '200'; ?>';
</script>
<?php
require(APPPATH.'/third_party/raz/vendor/autoload.php');
use Razorpay\Api\Api;
$api = new Api(RAZOR_PAY_KEY_ID, RAZOR_KEY_SCRIPT);
?>
<?php $this->load->view('front/header'); ?>

<section class="banner_section">
    <div class="container">
        <h1 style="text-align:center"><?= $aboutdetail->title ?></h1>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= base_url('legal') ?>">Legal</a></li>
                    <li><a href="<?= current_url() ?>"><?= $aboutdetail->title ?></a></li>
                </ul>
                <?php if($this->session->flashdata('msg')!="") { ?>
                <?php echo $this->session->flashdata('msg');?>
                <?php } ?>
            </div>
        </div>
    </div>
</section>

<section class="legal_section" id="singleservice" style="padding: 0px 0 60px 0;">
    <div class="container">
        <div class="court-box">
            <h2>Court Case Verification – How You Benefit with Proclee.com</h2>
            <div class="court-features">
                <div class="court-feature">
                    <h4>1. Check if the Property is Involved in Court Cases</h4>
                    <p>Proclee.com scans district courts, high court, consumer court and tribunal records across Madhya Pradesh to instantly tell you whether a property is linked to any ongoing or past litigation. Just enter Khasra number, petitioner name or respondent name to get verified results.</p>
                </div>
                <div class="court-feature">
                    <h4>2. Protect Yourself from Risky Transactions</h4>
                    <p>Get direct access to scanned court case details connected with your property. View case numbers, party names, case status, court names and petition details — all matched with the property’s Khasra number or party names, so you know exactly what you are dealing with.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-7">
                <div class="row">
                    <?php if (!empty($usp_data)) {
                        foreach($usp_data as $value) { ?>
                    <div class="col-12">
                        <div class="icon-text">
                            <div class="icon-box">
                                <img src="<?= base_url() . "allimgs/legalServices/services/" . $value->img ?>"
                                    class="img-fluid" alt="<?= $value->title ?>" height="40" width="40">
                            </div>
                            <div class="text">
                                <h4><?= $value->title ?></h4>
                                <p><?= $value->description ?></p>
                            </div>
                        </div>
                    </div>
                    <?php } } ?>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="innerslide">
                    <ul id="lightSlider">
                        <?php if (!empty($testimonial)) {
                            foreach($testimonial as $testi) { ?>
                        <li>
                            <div class="wrapper">
                                <div class="img-box">
                                    <img src="<?= base_url() . "allimgs/legalServices/testimonial/" . $testi->img ?>"
                                        class="img-fluid" alt="<?= $testi->title ?>" height="80" width="80">
                                </div>
                                <h5><?= $testi->title ?></h5>
                                <div class="content">
                                    <p><?= $testi->description ?></p>
                                </div>
                            </div>
                        </li>
                        <?php } } ?>
                    </ul>
                    <div></div>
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
                    <h2>Search Property Court Case Verification</h2>
                    <p>Fill up the basic property details as mentioned below</p>
                </div>
                <div class="formsection m-auto">
                    <?= csrftoken() ?>
                    <div class="row">

                    
    <div class="col-lg-12">
    <div class="search-note-box">
        <!-- NOTE -->
        <div class="mb-2"><b>Search using any ONE of the following.</b></div>
        <!-- KHASRA NO -->
        <div class="form-group mb-3">
            <label for="khasra_no"><b>Khasra Number</b></label>
            <div class="pos-rel">
               <!-- <input class="form-control" id="khasra_no" placeholder="Example: 100/1,62/2" name="khasra_no">-->
                 <input class="form-control" id="khasra_no" placeholder="Example: 100/1,62/2" onblur="myFunction()" name="khasra_no" required>
                <i class="fa fa-info-circle" data-toggle="tooltip" title="1/100,60/2 (No Space, Comma treated as Separator)"></i>
            </div>
        </div>
        <!-- PETITIONER -->
        <div class="form-group">
            <label><b>Petitioner or Respondent Name</b></label>
            <input type="text" name="ptitnr_respndnt" id="ptitnr_respndnt"   placeholder="Petitioner Or Respondent" class="form-control">
            <span class="text-danger invalid_plot_no_or_khasra_no_name"></span>
        </div>
        <p class="mt-2"><b>Enter only one field. Filling more may reduce accuracy.</b></p>
    </div>
</div>

                       <!-- <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label for="khasra_no"><b>Khasra No.</b> (Eg. 100/1, 62/2) (No Space, Comma treated as
                                    Separator)<span class="required-asterisk">*</span></label>
                                <div class="pos-rel">
                                    <input class="form-control" id="khasra_no" placeholder="Khasra No.*"
                                        onblur="myFunction()" name="khasra_no" required>
                                    <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="top"
                                        title="1/100,60/2 (No Space, Comma treated as Separator)"></i>
                                </div>
                                <span class="text-danger invalid_khasra_no"></span>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group text-center">
                                <label><b>Or</b></label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label for="khasra_no"><b>Petitioner</b> <span
                                        class="required-asterisk">*</span></label>
                                <input type="text" name="name" id="petitioner" placeholder="Petitioner"
                                    class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group text-center">
                                <label><b>Or</b></label>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label for="khasra_no"><b>Respondant</b> <span
                                        class="required-asterisk">*</span></label>
                                <input class="form-control" name="respondant" id="respondant" placeholder="Respondant">
                                <span class="text-danger invalid_plot_no_or_khasra_no_name"></span>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <input class="form-control" name="property_address" id="property_address"
                                    placeholder="Property address">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <input type="text" name="case_no" id="case_no" placeholder="Case Number"
                                    class="form-control">
                            </div>
                        </div>
                          <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <input class="form-control" id="area" placeholder="Area / Locality / Town" name="area">
                            </div>
                        </div> -->
                        
                        <div class="col-lg-6">
                          <div class="form-group mb-3 position-relative">
                                <input class="form-control" id="area" placeholder="Village / Locality" name="area">
                            </div>
                            <div id="villageSuggestion" class="list-group"></div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <input class="form-control" name="crn_no" id="crn_no" placeholder="CRN Number">
                            </div>
                        </div>
                       <!-- <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <input class="form-control" name="court_name" id="court_name" placeholder="Court Name">
                            </div>
                        </div>-->
                      
                        <!--<div class="col-lg-6">-->
                        <!--    <div class="form-group mb-3">-->
                        <!--        <input class="form-control" id="tehsil" placeholder="Tehsil" name="tehsil">-->
                        <!--    </div>-->
                        <!--</div>-->
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="state_id"><b>Select State</b><span
                                        class="required-asterisk">*</span></label>
                                <select class="form-control readonly-select" name="state_id" id="state_id" >
                                    <?php if (!empty($statedata)) {
        foreach ($statedata as $value) { ?>
                                    <option value="<?= $value->st_id ?>"><?= $value->st_name ?></option>
                                    <?php } } ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="city_id"><b>Select City</b><span class="required-asterisk">*</span></label>
                                <select class="form-select" name="city_id" id="city_id">
                                    <option value="">Select City</option>
                                </select>
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>

                        <div class="col-lg-12 text-center mb-3 action-wrapper" style="max-width: 765px;">
                          <!--  <p> 👉 Click here to download sample-->
                                <a class="live-auction-btn" id="propertyCourtSampleBtn" href="<?= base_url('/assets/sample_reports/courtcase_sample1_certificate.pdf') ?>"
                                    target="_blank" title="Download Sample Property Verification Report">
                                    <span class="la-icon">⬇</span>View Sample Property Court Case Verification report
                                </a>
                            <!--</p>-->
                            <p class="mb-sm-2 mb-0" style="display:none;"><strong>Search By:</strong></p>
                            <div class="ms-sm-3 form-group mb-0">
                                <span style="display:none;">
                                    <input type="radio" checked name="word" id="match_word_any1" value="anyword"
                                        style="display:none;">
                                    <label for="match_word_any1" style="display:none;">Matches on any word</label>
                                </span>
                            </div>
                            <div class="ms-sm-3 form-group mb-1" style="display:none;">
                                <span>
                                    <input style="display:none;" type="radio" name="word" id="match_word_any2"
                                        value="exactword">
                                    <label style="display:none;" for="match_word_any2">An exact phrase match</label>
                                </span>
                            </div>
                        </div>
                        <div class="col-lg-12 text-center mb-3" style="max-width: 760px;">
                            <button id="submit_btn" class="btn btn-primary"  onclick="SearchPropertyCort()" >Search</button>
                            <span id="loadingGif" style="display:none;">
                                <img src="<?= base_url() ?>assets/images/85891-search.gif"
                                    style="width: 96px; height: 90px; padding: 5px 0px 0px 0px;">
                            </span>
                        </div>
                        <div class="search-bar-container mt-3" id="resultSearchBar" style=" width: 250px;height: 180px;margin-top: 5rem !important;">
                            <div class="search-bar">
                                <h4>Search your property from below results</h4>
                                <textarea id="courtResultSearch" class="form-control"
                                    placeholder="Enter khasra no/petitioner/respondent/case no/address.."
                                    style="height: 60px; font-size: 13px; padding: 8px; resize: none;"></textarea>
                                <div id="resultCount" class="mt-2"></div>
                            </div>
                        </div>
                        <div class="property_case_response mt-4"
                            style="margin-top: 3.5rem !important; margin-left: 20px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="viewnotice" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <button class="btn btn-defaut text-danger btn-sm" onclick="closeModal()"
                style="max-width:35px;font-weight:bold" title="Close"> X </button>
            <div class="modal-body"></div>
        </div>
    </div>
</div>

<div id="paymentModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentModalLabel">Payment</h5>
                <button type="button" class="close" data-dismiss="modal" id="closePaymentModal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('Welcome/paymentService') ?>" method="get" id="paymentForm">
                    <input type="hidden" id="service_order_id" name="service_order_id">
                    <input type="hidden" id="detailtype" name="detailtype">
                    <input type="hidden" id="nid" name="nid">
                    <input type="hidden" value="" id="paymentid" name="payment_id" />
                </form>
                <div class="paymentbox text-center">
                    <img src="<?= base_url('assets/images/logo-proclee.png') ?>" class="img-fluid" width="20%">
                    <h3>To view this document, you need to make a payment of ₹
                        <?= $document_amount ? $document_amount : '200'; ?>/-</h3>
                    <button class="btn btn-primary" id="rzp-button1">₹
                        <?= $document_amount ? $document_amount : '200'; ?> Pay Now</button>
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
$(document).on('click', '.view-courtnotice-btn', function(e) {
    e.preventDefault();
    var nid = $('#nid').val();
    var auctionId = $(this).data('id');
    var detailType = $(this).data('type');
    $.ajax({
        url: "<?= base_url('Welcome/viewcaurtcase') ?>",
        type: "GET",
        data: {
            id: auctionId,
            detailtype: detailType
        },
        success: function(response) {
            $('#viewnotice .modal-body').html(response);
            var myModal = new bootstrap.Modal(document.getElementById('viewnotice'), {
                keyboard: false
            });
            myModal.show();
            $('.center-text[data-id="' + auctionId + '"]').remove();
        },
        error: function(xhr, status, error) {
            showAlert('Error', 'Something went wrong. Please try again.', 'error');
        }
    });
});

var currentAuctionId = null;

$(document).on('click', '.center-text', function(e) {
    e.preventDefault();
    var courtCaseId = $(this).data('id');
    var detailType = $(this).data('type');
    var payAmount = parseInt(amount) * 100;
    currentCourtCaseId = courtCaseId;

    // Check free unlocks first
    $.ajax({
        url: '<?= base_url('subscription/check_free_payment_limit'); ?>',
        type: 'POST',
        dataType: 'json',
        data: {
            category_id: 8, // 8 for court cases
            [csrfTokenName]: csrfHash
        },
        success: function(response) {
            if (response.status === 'success') {
                Swal.fire('Unlocked!', 'You have used ' + response.used + ' out of ' + response
                    .limit + ' free unlocks.', 'success');
                // Unblur the content
                $('.blur-content-' + courtCaseId).css({
                    filter: 'none',
                    pointerEvents: 'auto',
                    userSelect: 'auto'
                });
                $('.center-text[data-id="' + courtCaseId + '"]').remove();
                // Insert into tbl_paid_data_courtcase
                $.ajax({
                    url: '<?= base_url('Welcome/save_paid_data_courtcase') ?>',
                    type: 'POST',
                    data: {
                        courtcase_id: courtCaseId,
                        user_id: '<?= $this->session->userdata('userLoginID') ?>',
                        payment_status: 1,
                        status: 1,
                        [csrfTokenName]: csrfHash
                    },
                    success: function() {
                        console.log('Saved to tbl_paid_data_courtcase');
                    },
                    error: function() {
                        console.log('Failed to save to tbl_paid_data_courtcase');
                    }
                });
            } else if (
                response.status === 'error' &&
                (
                    (response.message && response.message.indexOf('free unlock limit') !== -1) ||
                    (response.message && response.message.indexOf(
                        'No active subscription found') !== -1)
                )
            ) {
                // No subscription or limit reached: proceed to payment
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

// Create Razorpay order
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
            category_id: 8, // For court cases
            [csrfTokenName]: csrfHash
        },
        dataType: 'json',
        success: function(order) {
            if (order.status === 0 || order.message) {
                console.error('Order creation failed:', order.message);
                showAlert('Error', 'Order creation failed: ' + (order.message || 'Unknown error'), 'error');
                return;
            }
            if (order.csrfTokenName && order.csrfHash) {
                updateCsrfTokens(order.csrfTokenName, order.csrfHash);
            }
            var options = {
                key: "<?= RAZOR_PAY_KEY_ID ?>",
                amount: amount * 100, // Convert to paise
                currency: "INR",
                name: "Proclee",
                image: "https://res.cloudinary.com/proclee-insignia/image/upload/c_scale,h_80/v1/proclee/309604173",
                description: "Payment for Court Case Report",
                order_id: order.id,
                handler: function(response) {
                    console.log('Form data sent to Noticeviewpayment:', {
                        formData: {
                            payment_id: response.razorpay_payment_id,
                            service_order_id: response.razorpay_order_id,
                            signature: response.razorpay_signature,
                            category_id: 8
                        },
                        [csrfTokenName]: csrfHash
                    });
                    $.ajax({
                        url: '<?= base_url('Welcome/Noticeviewpayment') ?>',
                        type: 'POST',
                        data: {
                            formData: {
                                payment_id: response.razorpay_payment_id,
                                service_order_id: response.razorpay_order_id,
                                signature: response.razorpay_signature,
                                category_id: 8 // Fixed: Changed from 4 to 8
                            },
                            [csrfTokenName]: csrfHash
                        },
                        dataType: 'json',
                        success: function(data) {
                            console.log('Noticeviewpayment response:', data);
                            if (data.csrfTokenName && data.csrfHash) {
                                updateCsrfTokens(data.csrfTokenName, data.csrfHash);
                            }
                            if (data.status === 'success' || data.status === '1') {
                                $('.blur-content-' + currentCourtCaseId).css({
                                    filter: 'none',
                                    pointerEvents: 'auto',
                                    userSelect: 'auto'
                                });
                                $('.center-text[data-id="' + currentCourtCaseId + '"]')
                                    .remove();
                                $.ajax({
                                    url: '<?= base_url('Welcome/save_paid_data_courtcase') ?>',
                                    type: 'POST',
                                    data: {
                                        courtcase_id: currentCourtCaseId,
                                        user_id: '<?= $this->session->userdata('userLoginID') ?>',
                                        payment_status: 1,
                                        status: 1,
                                        [csrfTokenName]: csrfHash
                                    },
                                    success: function() {
                                        console.log(
                                            'Saved to tbl_paid_data_courtcase'
                                            );
                                    },
                                    error: function() {
                                        console.log(
                                            'Failed to save to tbl_paid_data_courtcase'
                                            );
                                    }
                                });
                                showAlert('Success',
                                    'Thank you for choosing Proclee.com! Your court case data is now unlocked. For quick help, reach us anytime at info@proclee.com',
                                    'success');
                            } else {
                                saveFailedTransaction(
                                    response.razorpay_payment_id,
                                    response.razorpay_order_id,
                                    data.message || 'Payment verification failed'
                                );
                                showAlert('Error', 'Payment verification failed: ' + (
                                    data.message || 'Unknown error'), 'error');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('Noticeviewpayment AJAX error:', error);
                            saveFailedTransaction(
                                response.razorpay_payment_id,
                                response.razorpay_order_id,
                                'AJAX request failed: ' + error
                            );
                            showAlert('Error',
                                'Payment verification request failed. Please contact support.',
                                'error');
                        }
                    });
                },
                theme: {
                    color: "#528FF0"
                },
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
        error: function(xhr, status, error) {
            console.error('RazorPayOrder AJAX error:', error);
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
        url: '<?= base_url('Welcome/saveFailedTransaction') ?>',
        type: 'POST',
        data: {
            payment_id: payment_id,
            service_order_id: service_order_id,
            reason: reason,
            [csrfTokenName]: csrfHash
        },
        success: function(response) {
            console.log("Failed transaction logged successfully.");
            return false;
        },
        error: function() {
            console.log("Failed to log transaction.");
        }
    });
}
</script>

<script type="text/javascript">
$(document).ready(function() {
    $('#bank_name').select2();

    // Initialize Select2 for city
    $('#city_id').select2({
        placeholder: "Select City",
        allowClear: true,
        width: '100%'
    });

     setTimeout(function () {
        selectcity($('#state_id').val());
    }, 300);
    // Load cities for selected state
    //selectcity($('#state_id').val());

      // Load cities whenever state changes
 /* $('#state_id').on('change', function () {
    selectcity($(this).val());
  });*/
   $('#state_id').on('change', function () {
    if (isVillageAutoSelect) return;   // 🔥 ONLY SAFETY CHECK
    selectcity($(this).val());
});



    // Handle auto-select if only 1 result visible
    $('#city_id').on('select2:open', function() {
        setTimeout(function() {
            const searchField = $('.select2-search__field');

            searchField.off('input').on('input', function() {
                setTimeout(function() {
                    const $visible = $('.select2-results__option').not(
                        '.select2-results__message');

                    if ($visible.length === 1) {
                        const optionValue = $visible.attr('id')?.split('-')
                        .pop();

                        // Just select the value normally – this preserves the Select2 UI
                        $('#city_id').val(optionValue).trigger('change')
                            .select2('close');
                    }
                }, 150);
            });
        }, 100);
    });
});

// Function to load cities based on selected state
function selectcity(stateId, callback = null) {

    if (isVillageAutoSelect && !callback) return;

  if (!stateId) return;

  $.ajax({
    url: "<?= base_url('welcome/city') ?>",
    type: "GET",
    data: { state_id: stateId },
    success: function(data) {
      $('#city_id').html(data);
      $('#city_id').select2({
        placeholder: "Select City",
        allowClear: true,
        width: '100%'
      });

      if ($('#city_id option').length === 2) {
        $('#city_id').val($('#city_id option:last').val()).trigger('change');
      }

      if (callback) callback();  // Run after city options are fully ready
    },
    error: function() {
      console.log("Failed to load cities.");
    }
  });
}


function SearchPropertyCort() {
    $('.invalid').html('');
    $('.invalid_plot_no_or_khasra_no_name').html('');

    /*if ($('#petitioner').val() === '' && $('#khasra_no').val() === '' && $('#respondant').val() === '') {
        $('.invalid_plot_no_or_khasra_no_name').html(
        'Either Khasra No. or Petitioner or Respondant field is required.');
        return false;
    }*/

    if ($('#ptitnr_respndnt').val() === '' && $('#khasra_no').val() === '') {
        $('.invalid_plot_no_or_khasra_no_name').html(
        'Either Khasra No. or Petitioner or Respondent field is required.');
        return false;
    }

    if ($('#city_id').val() == '') {
        $('#city_id').siblings('.invalid').html('City field is required.');
        return false;
    }
    var ptitnr_respndnt = $('#ptitnr_respndnt').val();
    var petit = $('#petitioner').val();
    var resp = $('#respondant').val();
    var pro_add = $('#property_address').val();
    var case_no = $('#case_no').val();
    var crn = $('#crn_no').val();
    var court = $('#court_name').val();
    var state = $('#state_id').val();
    var city = $('#city_id').val();
    var khasra_no = $('#khasra_no').val();
    var area = $('#area').val();
    var tehsil = $('#tehsil').val();
    var word = $('input[name="word"]:checked').val();
    $("#submit_btn").prop("disabled", true);
    $("#loadingGif").show();
    $.ajax({
        url: '<?= base_url('welcome/search_property_court_notices') ?>',
        type: 'GET',
        data: {
            ptitnr_respndnt: ptitnr_respndnt,
            petitioner: petit,
            respondant: resp,
            property_address: pro_add,
            case_no: case_no,
            crn_no: crn,
            court_name: court,
            state_id: state,
            city_id: city,
            khasra_no: khasra_no,
            area: area,
            tehsil: tehsil,
            word_type: word
        },
       success: function(data) {
    $("#submit_btn").prop("disabled", false);
    $("#loadingGif").hide();

    let json = null;
    try { json = JSON.parse(data); } catch(e) {}

if (json && json.status === "login_required") {

    // Save form data temporarily
    const formData = {
        ptitnr_respndnt: $('#ptitnr_respndnt').val(),
        petitioner: $('#petitioner').val(),
        respondant: $('#respondant').val(),
        property_address: $('#property_address').val(),
        case_no: $('#case_no').val(),
        crn_no: $('#crn_no').val(),
        court_name: $('#court_name').val(),
        area: $('#area').val(),
        tehsil: $('#tehsil').val(),
        khasra_no: $('#khasra_no').val(),
        state_id: $('#state_id').val(),
        city_id: $('#city_id').val()
    };

    sessionStorage.setItem('courtSearchData', JSON.stringify(formData));

    window.location.href = "<?= base_url('user-login') ?>";
    return;
}


    $('.property_case_response').html(data);

            $('[data-toggle="tooltip"]').tooltip();
            if (data.trim().length > 0 && $('.property_case_response .row').length > 0) {
                $('#resultSearchBar').css('display', 'block');
            } else {
                $('#resultSearchBar').css('display', 'none');
            }
            $('#courtResultSearch').val('');
            filterCourtResultCards();
        }
    });
}

$(function() {
    $('#from_date').datepicker();
    $('#to_date').datepicker();
    $('#from_date').datepicker().on("changeDate", function() {
        var startDate = $('#from_date').datepicker('getDate');
        var oneDayFromStartDate = moment(startDate).add(1, 'days').toDate();
        $('#to_date').datepicker('setStartDate', oneDayFromStartDate);
        $('#to_date').datepicker('setDate', oneDayFromStartDate);
    });
    $('#to_date').datepicker().on("show", function() {
        var startDate = $('#from_date').datepicker('getDate');
        $('.day.disabled').filter(function(index) {
            return $(this).text() === moment(startDate).format('D');
        }).addClass('active');
    });
});

function viewnotice(id, detailtype) {
    $.ajax({
        url: '<?= base_url('welcome/viewcaurtcase') ?>',
        type: 'GET',
        data: {
            id: id,
            detailtype: detailtype
        },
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
                var myModal = new bootstrap.Modal(document.getElementById('viewnotice'), {
                    keyboard: false
                });
                myModal.show();
            }
        }
    });
}

function closeModal() {
    $('#viewnotice').modal('hide');
}

function myFunction() {
    let x = document.getElementById("khasra_no");
    if (x.value == '') {
        document.getElementById("khasra_no").placeholder = "Khasra No. (Eg. 1) *";
    } else {
        document.getElementById("khasra_no").placeholder = 'Khasra No.';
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
    var allowedEmail = ["manoj.snginfo@gmail.com", "nishant.snginfo@gmail.com", "procleemarketing@gmail.com",
        "praveshpandey@proclee.com"
    ];

    function removeBlur() {
        document.querySelectorAll(
            '[class^="blur-content-"], [class^="blurred-"], [class^="blurred-content-"], [class^="btn btn-primary generate-certificate-btn blur-content-"]'
            ).forEach(function(el) {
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
        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }
})();

$(document).on('click', '.generate-certificate-btn', function() {
    var caseId = $(this).data('id');
    var btn = $(this);
    var customerInput = {
        ptitnr_respndnt: $('#ptitnr_respndnt').val(),
        petitioner: $('#petitioner').val(),
        respondant: $('#respondant').val(),
        property_address: $('#property_address').val(),
        case_no: $('#case_no').val(),
        crn_no: $('#crn_no').val(),
        court_name: $('#court_name').val(),
        area: $('#area').val(),
        tehsil: $('#tehsil').val(),
        khasra_no: $('#khasra_no').val(),
        city_name: $('#city_id option:selected').text(),
        state_name: $('#state_id option:selected').text()
    };

    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Generating...');

    $.ajax({
        url: "<?= base_url('welcome/generate_courtcase_certificate') ?>",
        type: "POST",
        data: {
            case_id: caseId,
            customer_input: customerInput
        },
        dataType: "json",
        success: function(response) {
            btn.prop('disabled', false).text('Generate Certificate');
            if (response.status === 'success') {
                // Open in same tab
                //   window.open(response.download_url, '_blank');
                window.location.href = response.download_url;
            } else {
                showAlert('Error', response.message || 'Could not generate certificate.', 'error');
            }
            btn.replaceWith(
                '<span style="font-size: 20px; color: #0A475F; font-weight: bold; padding: 14px 0px;">This report already generated. Please Check your Profile</span>'
                );

        },
        error: function() {
            btn.prop('disabled', false).text('Generate Certificate');
            showAlert('Error', 'Error generating certificate.', 'error');
        }
    });
});


// Load page for pagination
function loadPage(page) {
    var ptitnr_respndnt = $('#ptitnr_respndnt').val();
    var petitioner = $('#petitioner').val();
    var respondant = $('#respondant').val();
    var property_address = $('#property_address').val();
    var case_no = $('#case_no').val();
    var crn_no = $('#crn_no').val();
    var court_name = $('#court_name').val();
    var state_id = $('#state_id').val();
    var city_id = $('#city_id').val();
    var khasra_no = $('#khasra_no').val();
    var area = $('#area').val();
    var tehsil = $('#tehsil').val();
    var colony_name = $('#colony_name').val();
    var word_type = $('input[name="word"]:checked').val();
    var search_query = $('#courtResultSearch').val().trim();

    $("#submit_btn").prop("disabled", true);
    $("#loadingGif").show();

    $.ajax({
        url: '<?= base_url('welcome/search_property_court_notices') ?>',
        type: 'GET',
        data: {
            ptitnr_respndnt: ptitnr_respndnt,
            petitioner: petitioner,
            respondant: respondant,
            property_address: property_address,
            case_no: case_no,
            crn_no: crn_no,
            court_name: court_name,
            state_id: state_id,
            city_id: city_id,
            khasra_no: khasra_no,
            area: area,
            tehsil: tehsil,
            colony_name: colony_name,
            word_type: word_type,
            page: page,
            search_query: search_query
        },
       success: function(data) {
    $("#submit_btn").prop("disabled", false);
    $("#loadingGif").hide();

    let json = null;
    try { json = JSON.parse(data); } catch(e) {}

    if (json && json.status === "login_required") {
        window.location.href = "<?= base_url('user-login') ?>";
        return;
    }

    $('.property_case_response').html(data);

            $('[data-toggle="tooltip"]').tooltip();
            if (data.trim().length > 0 && $('.property_case_response .row:not(.mt-4)').length > 0) {
                $('#resultSearchBar').css('display', 'block');
                // Update result count
                var cards = $('.property_case_response .row:not(.mt-4)');
                var totalResults = parseInt($('.pagination').data('total-records') || cards.length);
                var visibleCount = cards.length;
                document.getElementById('resultCount').innerHTML =
                    `<small class="text-info">Showing ${visibleCount} of ${totalResults} results</small>`;
            } else {
                $('#resultSearchBar').css('display', 'none');
            }
            $('#courtResultSearch').val(search_query); // Restore search query
            // Scroll to top of results
            $('html, body').animate({
                scrollTop: $('.property_case_response').offset().top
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

// Updated filterCourtResultCards to handle server-side search with pagination
function filterCourtResultCards() {
    var input = document.getElementById('courtResultSearch');
    if (!input) return;
    var filter = input.value.toLowerCase().trim();
    var container = document.querySelector('.property_case_response');
    if (!container) return;

    // If search query is empty, perform client-side filtering on current page
    if (!filter) {
        var cards = container.querySelectorAll('.row:not(.mt-4)'); // Exclude pagination row
        var visibleCount = 0;
        cards.forEach(function(card) {
            card.style.display = "";
            visibleCount++;
        });
        var totalResults = parseInt($('.pagination').data('total-records') || cards.length);
        document.getElementById('resultCount').innerHTML =
            `<small class="text-info">Showing ${visibleCount} of ${totalResults} results</small>`;
        return;
    }

    // Perform server-side search 
    var ptitnr_respndnt = $('#ptitnr_respndnt').val();
    var petitioner = $('#petitioner').val();
    var respondant = $('#respondant').val();
    var property_address = $('#property_address').val();
    var case_no = $('#case_no').val();
    var crn_no = $('#crn_no').val();
    var court_name = $('#court_name').val();
    var state_id = $('#state_id').val();
    var city_id = $('#city_id').val();
    var khasra_no = $('#khasra_no').val();
    var area = $('#area').val();
    var tehsil = $('#tehsil').val();
    var colony_name = $('#colony_name').val();
    var word_type = $('input[name="word"]:checked').val();

    $("#submit_btn").prop("disabled", true);
    $("#loadingGif").show();

    $.ajax({
        url: '<?= base_url('welcome/search_property_court_notices') ?>',
        type: 'GET',
        data: {
            ptitnr_respndnt: ptitnr_respndnt,
            petitioner: petitioner,
            respondant: respondant,
            property_address: property_address,
            case_no: case_no,
            crn_no: crn_no,
            court_name: court_name,
            state_id: state_id,
            city_id: city_id,
            khasra_no: khasra_no,
            area: area,
            tehsil: tehsil,
            colony_name: colony_name,
            word_type: word_type,
            page: 1, // Reset to first page for search
            search_query: filter
        },
     success: function(data) {
    $("#submit_btn").prop("disabled", false);
    $("#loadingGif").hide();

    let json = null;
    try { json = JSON.parse(data); } catch(e) {}

    if (json && json.status === "login_required") {
        window.location.href = "<?= base_url('user-login') ?>";
        return;
    }

    $('.property_case_response').html(data);

            $('[data-toggle="tooltip"]').tooltip();
            if (data.trim().length > 0 && $('.property_case_response .row:not(.mt-4)').length > 0) {
                $('#resultSearchBar').css('display', 'block');
                // Update result count
                var cards = $('.property_case_response .row:not(.mt-4)');
                var totalResults = parseInt($('.pagination').data('total-records') || cards.length);
                var visibleCount = cards.length;
                document.getElementById('resultCount').innerHTML =
                    `<small class="text-info">Showing ${visibleCount} of ${totalResults} results</small>`;
            } else {
                $('#resultSearchBar').css('display', 'none');
            }
            // Scroll to top of results
            $('html, body').animate({
                scrollTop: $('.property_case_response').offset().top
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

document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('courtResultSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterCourtResultCards();
        });
    }
});

// Restore form after login
// Restore form after login
const savedCourtData = sessionStorage.getItem('courtSearchData');
if (savedCourtData) {
    const form = JSON.parse(savedCourtData);

    $('#ptitnr_respndnt').val(form.ptitnr_respndnt);
    $('#petitioner').val(form.petitioner);
    $('#respondant').val(form.respondant);
    $('#property_address').val(form.property_address);
    $('#case_no').val(form.case_no);
    $('#crn_no').val(form.crn_no);
    $('#court_name').val(form.court_name);
    $('#area').val(form.area);
    $('#tehsil').val(form.tehsil);
    $('#khasra_no').val(form.khasra_no);
    $('#state_id').val(form.state_id);

    // Wait until city list loads then apply value
    selectcity(form.state_id, function () {
        setTimeout(() => {   // Wait for AJAX + Select2 render
            $('#city_id').val(form.city_id).trigger('change');

            SearchPropertyCort();

            setTimeout(() => {
                $('html, body').animate({
                    scrollTop: $('.property_case_response').offset().top - 50
                }, 700);
            }, 600);

        }, 500);
    });

    sessionStorage.removeItem('courtSearchData');
}


document.addEventListener('DOMContentLoaded', function () {

    const btn = document.getElementById('propertyCourtSampleBtn');

    if (btn) {
        btn.addEventListener('click', function () {

            fetch("<?= base_url('welcome/sampleReportClick_court') ?>", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    report_type: "Property_Court_SAMPLE"
                })
            }).catch(err => console.error(err));

        });
    }

});

</script>
<script>
    const villageInput = document.getElementById('area');
const villageBox   = document.getElementById('villageSuggestion');

villageInput.addEventListener('keyup', function () {

    let keyword = this.value.trim();

    if (keyword.length < 2) {
        villageBox.style.display = 'none';
        return;
    }

    fetch("<?= base_url('welcome/searchVillage') ?>", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ keyword })
    })
    .then(res => res.json())
    .then(data => {

        villageBox.innerHTML = '';

        if (!data.length) {
            villageBox.style.display = 'none';
            return;
        }

        // 🔥 position below input
        const rect = villageInput.getBoundingClientRect();
        villageBox.style.top  = (rect.bottom + window.scrollY) + 'px';
        villageBox.style.left = rect.left + 'px';
        villageBox.style.width = rect.width + 'px';

        data.forEach(item => {
            let div = document.createElement('div');
            div.className = 'list-group-item list-group-item-action';
            //div.textContent = item.town;
            div.textContent = item.town + ' (' + item.district_name + ')';

div.onclick = function () {

    isVillageAutoSelect = true;

    villageInput.value = item.town;
    

    $('#state_id').val(item.state_id).trigger('change');

    selectcity(item.state_id, function () {

        $('#city_id')
            .val(item.city_id)
            .trigger('change.select2');

        $('#state_id').addClass('readonly-select');

        isVillageAutoSelect = false;
    });

    villageBox.style.display = 'none';
};

            villageBox.appendChild(div);
        });

        villageBox.style.display = 'block';
    });
});

/* Hide on outside click */
document.addEventListener('click', function (e) {
    if (!villageInput.contains(e.target) && !villageBox.contains(e.target)) {
        villageBox.style.display = 'none';
    }
});


</script>