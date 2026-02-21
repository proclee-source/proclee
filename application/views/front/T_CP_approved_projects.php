<!DOCTYPE html>
<html lang="en">
<head>
  <!--<title>TNCP Approved Projects | Town Planning Approved Properties – Proclee</title>-->
  <!--<meta name="description" content="Browse TNCP-approved properties and colonies in Madhya Pradesh. 100% compliant with town planning laws and layouts.">-->
  <meta name="robots" content="index, follow">
  <meta property="og:title" content="TNCP Approved Projects – Verified Town Planning Layouts">
  <meta property="og:description" content="Ensure your property is town planning approved. View TNCP-approved plots and colonies now.">
  <meta property="og:url" content="https://proclee.com/tncp-approved-projects">
  <meta property="og:type" content="website">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="TNCP Approved Colonies & Layouts – Proclee">
  <meta name="twitter:description" content="Secure your investment with TNCP-approved properties. 100% verified town planning layouts.">

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
  <link href="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />

  <style>
    .select2-container--default .select2-selection--single {
      border: 1px solid #ced4da!important;
    }
    @media (min-width: 992px){
      .modal-lg, .modal-xl {
        max-width: 75%!important;
      }
    }
    .select2-container .select2-selection--single {
      height: 36px!important;
      padding-top: 3px;
    }
    .fa-info-circle{
      color:#00597b;
    }
    .blur {
      filter: blur(5px);
      pointer-events: none;  
    }
    .overlay {
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.3);
      z-index: 999;
      display: none;
    }
    .tncp-box {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      padding: 20px;
      border-radius: 15px;
      font-family: 'Arial', sans-serif;
      max-width: 100%;
      margin: 20px auto;
      box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
      transition: box-shadow 0.3s ease, transform 0.3s ease;
    }
    .tncp-box:hover {
      box-shadow: 0 16px 50px rgba(0, 0, 0, 0.2);
    }
    .tncp-box h2 {
      color: #2c5282;
      font-size: 28px;
      font-weight: bold;
      text-align: center;
      margin-bottom: 40px;
      line-height: 1.3;
    }
    .tncp-features {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }
    .tncp-feature {
      background: rgba(255, 255, 255, 0.95);
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
      border-left: 4px solid #2c5282;
      transition: box-shadow 0.3s ease, transform 0.3s ease;
    }
    .tncp-feature:hover {
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
      transform: translateY(-4px);
    }
    .tncp-feature h4 {
      color: #2c5282;
      font-size: 18px;
      font-weight: bold;
      margin-bottom: 15px;
      line-height: 1.4;
      transition: color 0.3s ease;
    }
    .tncp-feature p {
      color: #4a5568;
      font-size: 14px;
      line-height: 1.6;
      margin: 0;
    }
    @media (max-width: 768px) {
      .tncp-box {
        padding: 25px;
        margin: 10px;
      }
      .tncp-box h2 {
        font-size: 24px;
      }
      .tncp-features {
        grid-template-columns: 1fr;
        gap: 20px;
      }
      .tncp-feature {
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
    #tncpResultSearch {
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
    #tncpResultSearch:focus {
      box-shadow: 0 4px 12px rgba(40, 167, 69, 0.2);
      border-color: #28a745;
      outline: none;
    }
    #resultCount {
      font-size: 0.9rem;
      color: #007bff;
    }
    /* Results Container */
    .t_cp_response {
      padding: 0 15px;
    }
    /* Responsive Design */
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
      .t_cp_response {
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
    0%, 100% {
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

#projectSuggestion {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 1050;

    max-height: 240px;          /* 👈 fixed height */
    overflow-y: auto;           /* 👈 scroll */
    
    background: #fff;
    border: 1px solid #ced4da;
    border-radius: 4px;

    box-shadow: 0 4px 8px rgba(0,0,0,0.08);
}

/* each item */
#projectSuggestion .list-group-item {
    cursor: pointer;
    padding: 8px 12px;
    font-size: 14px;
}

/* hover effect like select dropdown */
#projectSuggestion .list-group-item:hover {
    background-color: #f1f1f1;
}

   
.search-box{
    border: 1px solid #dcdcdc;
    background: #EAF8FF;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.search-box .or-text{
    text-align: center;
    font-weight: 600;
    margin: 12px 0;
    color: #aa9b9bff;
}

  </style>
</head>
<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script>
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
    <div class="tncp-box">
      <h2>TNCP Verification – How You Benefit with Proclee.com</h2>
      <div class="tncp-features">
        <div class="tncp-feature">
          <h4>1. Check TNCP Approved Project</h4>
          <p>Quickly verify if the project or layout is legally approved by the TNCP Department — ensuring you're buying in government-approved areas.</p>
        </div>
        <div class="tncp-feature">
          <h4>2. Detect Illegally Split Plots</h4>
          <p>Ensure that your plot isn’t illegally split from a larger layout — even if the colony is TNCP-approved. Avoid hidden land frauds.</p>
        </div>
        <div class="tncp-feature">
          <h4>3. Get TNCP Colony Map & Letter</h4>
          <p>Access official TNCP documents, including the colony map and approval letter, for 100% clarity on road width, plot alignment, and open space.</p>
        </div>
      </div>
    </div>

    <div class="row ">
      <div class="col-lg-7">
        <div class="row">
          <?php if (!empty($usp_data)) {
            foreach($usp_data as $value){ ?>
              <div class="col-12">
                <div class="icon-text">
                  <div class="icon-box">
                    <img src=<?=base_url()."allimgs/legalServices/services/".$value->img ?> class="img-fluid" alt="<?=$value->title?>" height="40" width="40">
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
              foreach($testimonial as $testi){ ?>
                <li>
                  <div class="wrapper">
                    <div class="img-box">
                      <img src=<?=base_url()."allimgs/legalServices/testimonial/".$testi->img ?> class="img-fluid" alt="<?=$testi->title?>" height="80" width="80">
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

<section class="search_notice bg-blue pt-3" id="">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10 col-sm-12">
        <div class="heading text-center mb-4">
          <h2>Search T&CP Approved Projects</h2>
          <p>Fill up the basic property details as mentioned below</p>
        </div>
        <div class="formsection">
          <?= csrftoken() ?>
          <input type="hidden" name="categoryname" id="cat" value="">
          <div class="row">

          <div class="col-12">
<!--<div  class="alert alert-danger p-2">
    <strong>Note:-</strong>
    Only One Field Required (Project Name, Plot/Flat/Shop/Office No., Khasra No.)
</div>-->
</div>
<div class="search-box">
<div class="col-12"><b>Search using any ONE of the following</b></div>
            <div class="col-12">
              <div class="form-group mb-3">
                  <label for="plot_no"><b>Project Name</b><span class="required-asterisk">*</span></label><div class="position-relative">
                <input type="text" name="p_tittle" id="p_tittle" placeholder="Project Name" class="form-control" autocomplete="off">
                <span class="text-danger invalid"></span>
                <div id="projectSuggestion" class="list-group"></div>
              </div>
              </div>
            </div>

           <!-- <div class="col-12 text-center">
              <label><b>Or</b></label>
            </div>-->

             <div class="col-12">
              <div class="form-group mb-3">
                <label for="plot_no"><b>Plot No. Or Khasra No.</b><span class="required-asterisk">*</span></label>
                <div class="position-relative">
                  <input type="text" class="form-control" id="plot_or_khasra" placeholder="Plot/Flat/Shop/Office or Khasra no." name="plot_or_khasra">
                  <i class="fa fa-info-circle position-absolute" style="top: 10px; right: 15px;" data-toggle="tooltip" data-placement="top" title="Plot-1,Plot-MIG-100,Flat-G-100,Shop-SF-100,Office-F-10 (No Space, Comma treated as Separator)"></i>
                </div>
                <span class="text-danger invalid_plot_no_or_khasra_no_name"></span>
              </div>
              <p class="mt-2"><b>Enter only one field. Filling more may reduce accuracy.</b></p>

            </div></div>
           <!-- <div class="col-12">
              <div class="form-group mb-3">
                <label for="plot_no"><b>Plot/Flat/Shop/Office No.</b> (Eg. Plot-1, Plot-MIG-100)</label>
                <div class="position-relative">
                  <input type="text" class="form-control" id="plot_no" placeholder="Plot / Flat / Shop / Office No." name="plot_no">
                  <i class="fa fa-info-circle position-absolute" style="top: 10px; right: 15px;" data-toggle="tooltip" data-placement="top" title="Plot-1,Plot-MIG-100,Flat-G-100,Shop-SF-100,Office-F-10 (No Space, Comma treated as Separator)"></i>
                </div>
                <span class="text-danger invalid_plot_no"></span>
              </div>
            </div>
            <div class="col-12 text-center mb-2">
              <label><b>Or</b></label>
            </div>
            <div class="col-12">
              <div class="form-group mb-3">
                <label for="khasra_no"><b>Khasra No.</b> (Eg. 100/1, 62/2)</label>
                <div class="position-relative">
                  <input type="text" class="form-control" id="khasra_no" placeholder="Khasra No."  name="khasra_no">
                  <i class="fa fa-info-circle position-absolute" style="top: 10px; right: 15px;" data-toggle="tooltip" data-placement="top" title="1/100,60/2 (No Space, Comma treated as Separator)"></i>
                </div>
                <span class="text-danger invalid_khasra_no"></span>
                <span class="text-danger invalid_plot_no_or_khasra_no_name"></span>
              </div>
            </div>-->
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label for="colony_name"><b>Colony Name / Area / Locality</b></label>
                <input class="form-control" id="colony_name" placeholder="Colony Name / Area / Locality" name="colony_name">
              </div>
            </div>
          <!--  <div class="col-md-6 col-12">
              <div class="form-group mb-3">
                <input class="form-control" id="area" placeholder="Area / Locality / Town" name="area">
              </div>
            </div>-->
            <!--<div class="col-md-4 col-12">-->
            <!--  <div class="form-group mb-3">-->
            <!--    <input class="form-control" id="tehsil" placeholder="Tehsil" name="tehsil">-->
            <!--  </div>-->
            <!--</div>-->
               <div class="col-lg-6">
  <div class="form-group mb-3">
    <label for="state_id"><b>Select State</b><span class="required-asterisk">*</span></label>
    <select class="form-control" name="state_id" id="state_id">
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
           <!-- <div class="col-12">
              <div class="form-group mb-3">
                <label for="address"><strong>Project Address</strong></label>
                <textarea class="form-control" placeholder="Project address" id="address" name="address"></textarea>
              </div>
            </div>-->
<div class="col-lg-12 text-center mb-3 action-wrapper" style="max-width: 765px;">
              <!--<p style="font-size: 20px;">
               👉 Click here to download sample -->
                <a  id="tncpSampleBtn" href="<?= base_url('/assets/sample_reports/tncp_Sample_certificate.pdf') ?>" target="_blank" class="live-auction-btn" title="Download Sample Property Verification Report">
                 <span class="la-icon">⬇</span> View Sample TNCP Approved Project Verification report
                </a>
              <!--</p>-->
              <p class="mb-sm-2 mb-0" style="display:none;"><strong>Search By:</strong></p>
              <div class="ms-sm-3 form-group mb-0">
                <span style="display:none;">
                  <input type="radio" checked name="word" id="match_word_any1" value="anyword" style="display:none;">
                  <label for="match_word_any1" style="display:none;">Matches on any word</label>
                </span>
              </div>
              <div class="ms-sm-3 form-group mb-1" style="display:none;">
                <span>
                  <input style="display:none;" type="radio" name="word" id="match_word_any2" value="exactword">
                  <label style="display:none;" for="match_word_any2">An exact phrase match</label>
                </span>
              </div>
            </div>
            <div class="col-12 text-center mb-3" style="max-width: 760px;">
              <button type="button" class="btn btn-primary" id="submit_btn" onclick="SearchTCP()">Search</button>
              <span id="loadingGif" style="display:none;">
               <img src="<?= base_url() ?>assets/images/85891-search.gif" style="width:96px; height:90px; padding:5px 0px 0px 0px;">
              </span>
            </div>
            <div class="search-bar-container mt-3" id="resultSearchBar" style="    margin-top: 4rem !important; width:230px;">
              <div class="search-bar">
                <h4>Search your property from below results</h4>
                <textarea id="tncpResultSearch" class="form-control" placeholder="Enter name/plot no/khasra no/colony/town or address.." style="height: 60px; font-size: 13px; padding: 8px; resize: none;"></textarea>
                <div id="resultCount" class="mt-2"></div>
              </div>
            </div>
            <div class="t_cp_response mt-4" style="margin-top: 3.5rem !important; margin-left: 20px;"></div>
          </div> 
        </div> 
      </div> 
    </div> 
  </div> 
</section>

<div class="modal fade" id="viewnotice" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <button class="btn btn-defaut text-danger btn-sm" onclick='closeModal()' style="max-width:35px;font-weight:bold" title="Close"> X </button>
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
        <form action="<?= base_url('Welcome/paymentService') ?>" method="get" id="paymentForm">
          <input type="hidden" id="service_order_id" name="service_order_id">
          <input type="hidden" id="detailtype" name="detailtype">
          <input type="hidden" id="nid" name="nid">
          <input type="hidden" id="plot" name="plot">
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

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
$(document).on('click', '.view-tncp-btn', function(e) {
  e.preventDefault();
  var nid = $('#nid').val();  
  var auctionId = $(this).data('id');
  var detailType = $(this).data('type');
  $.ajax({
    url: "<?= base_url('Welcome/viewtcp') ?>",
    type: "GET",
    data: { id: auctionId, detailtype: detailType },
    success: function(response) {
      $('#viewnotice .modal-body').html(response);
      var myModal = new bootstrap.Modal(document.getElementById('viewnotice'), { keyboard: false });
      myModal.show();
      $('.center-text[data-id="' + auctionId + '"]').remove();
    },
    error: function(xhr, status, error) {
      alert("Something went wrong. Please try again.");
    }
  });
});

var currentAuctionId = null;

$(document).on('click', '.center-text', function (e) {
    e.preventDefault();
    var auctionId = $(this).data('id');
    var detailType = $(this).data('type');
    var payAmount = parseInt(amount) * 100;
    currentAuctionId = auctionId;

    // Check free unlocks first
    $.ajax({
        url: '<?= base_url('subscription/check_free_payment_limit'); ?>',
        type: 'POST',
        dataType: 'json',
        data: {
            category_id: 7, // 7 for TNCP
            [csrfTokenName]: csrfHash
        },
        success: function(response) {
            if (response.status === 'success') {
                Swal.fire('Unlocked!', 'You have used ' + response.used + ' out of ' + response.limit + ' free unlocks.', 'success');
                // Unblur the content
                $('.blur-content-' + auctionId).css({
                    filter: 'none',
                    pointerEvents: 'auto',
                    userSelect: 'auto'
                });
                $('.center-text[data-id="' + auctionId + '"]').remove();
                // Insert into tbl_paid_data_tncp
                $.ajax({
                    url: '<?= base_url('Welcome/save_paid_data_tncp') ?>',
                    type: 'POST',
                    data: {
                        tncp_id: auctionId,
                        user_id: '<?= $this->session->userdata('userLoginID') ?>',
                        payment_status: 1,
                        status: 1,
                        [csrfTokenName]: csrfHash
                    },
                    success: function() {
                        console.log('Saved to tbl_paid_data_tncp');
                    },
                    error: function() {
                        console.log('Failed to save to tbl_paid_data_tncp');
                    }
                });
            } else if (
                response.status === 'error' &&
                (
                    (response.message && response.message.indexOf('free unlock limit') !== -1) ||
                    (response.message && response.message.indexOf('No active subscription found') !== -1)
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
            category_id: 7, // 7 for TNCP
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
                description: "Payment for TNCP Report",
                order_id: order.id,
                handler: function (response) {
                    $.ajax({
                        url: '<?= base_url('Welcome/Noticeviewpayment') ?>',
                        type: 'POST',
                        data: {
                            formData: {
                                payment_id: response.razorpay_payment_id,
                                service_order_id: response.razorpay_order_id,
                                signature: response.razorpay_signature,
                                category_id: 7 // 7 for TNCP
                            },
                            [csrfTokenName]: csrfHash
                        },
                        dataType: 'json',
                        success: function (data) {
                            if (data.csrfTokenName && data.csrfHash) {
                                updateCsrfTokens(data.csrfTokenName, data.csrfHash);
                            }
                            if (data.status === 'success' || data.status === '1') {
                                // Unblur the content
                            /*   $('.blur-content-' + currentAuctionId).css({
                                    filter: 'none',
                                    pointerEvents: 'auto',
                                    userSelect: 'auto'
                                });
                            $('.center-text[data-id="' + currentAuctionId + '"]').remove();*/

    $('.blur-content-' + currentAuctionId)
    .removeClass('blur')
    .css({
        filter: 'none',
        pointerEvents: 'auto',
        userSelect: 'auto' });

                              $('.unlock-wrapper[data-id="' + currentAuctionId + '"]').remove();

                                // Save to tbl_paid_data_tncp
                                $.ajax({
                                    url: '<?= base_url('Welcome/save_paid_data_tncp') ?>',
                                    type: 'POST',
                                    data: {
                                        tncp_id: currentAuctionId,
                                        user_id: '<?= $this->session->userdata('userLoginID') ?>',
                                        payment_status: 1,
                                        status: 1,
                                        [csrfTokenName]: csrfHash
                                    },
                                    success: function() {
                                        console.log('Saved to tbl_paid_data_tncp');
                                    },
                                    error: function() {
                                        console.log('Failed to save to tbl_paid_data_tncp');
                                    }
                                });
                                // Show success message
                                showAlert('Success', 'Thank you for choosing Proclee.com! Your TNCP data is now unlocked. For quick help, reach us anytime at info@proclee.com', 'success');
                            } else {
                                // Log failed transaction and show error
                                  // Unblur the content
                                /*$('.blur-content-' + currentAuctionId).css({
                                    filter: 'none',
                                    pointerEvents: 'auto',
                                    userSelect: 'auto'
                                });*/
     $('.blur-content-' + currentAuctionId)
    .removeClass('blur')
    .css({
        filter: 'none',
        pointerEvents: 'auto',
        userSelect: 'auto'
    });
   $('.center-text[data-id="' + currentAuctionId + '"]').remove();
                                // Save to tbl_paid_data_tncp
                                $.ajax({
                                    url: '<?= base_url('Welcome/save_paid_data_tncp') ?>',
                                    type: 'POST',
                                    data: {
                                        tncp_id: currentAuctionId,
                                        user_id: '<?= $this->session->userdata('userLoginID') ?>',
                                        payment_status: 1,
                                        status: 1,
                                        [csrfTokenName]: csrfHash
                                    },
                                    success: function() {
                                        console.log('Saved to tbl_paid_data_tncp');
                                    },
                                    error: function() {
                                        console.log('Failed to save to tbl_paid_data_tncp');
                                    }
                                });
                                // Show success message
                                showAlert('Success', 'Thank you for choosing Proclee.com! Your TNCP data is now unlocked. For quick help, reach us anytime at info@proclee.com', 'success');
                            }
                        },
                        error: function (xhr, status, error) {
                            // Log failed transaction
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

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.14.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script type="text/javascript">


function myFunction() {
  let x = document.getElementById("plot_no");
  let y = document.getElementById("khasra_no");
  if(x.value=='') {
    document.getElementById("khasra_no").placeholder = "Khasra No. (Eg. 1) *";
  } else {
    document.getElementById("khasra_no").placeholder='Khasra No.';
  }
  if(y.value=='') {
    document.getElementById("plot_no").placeholder = "Plot / Flat / Shop / Office No. (Eg. Plot-1) *";
  } else {
    document.getElementById("plot_no").placeholder='Plot / Flat / Shop / Office No. (Eg. Plot-1) ';
  }
}

$(document).ready(function () {
  $('#bank_name').select2();

  // Initialize Select2 for city
  $('#city_id').select2({
    placeholder: "Select City",
    allowClear: true,
    width: '100%'
  });

  // Load cities for selected state
  //selectcity($('#state_id').val());

   // Load cities whenever state changes
  $('#state_id').on('change', function () {
    selectcity($(this).val());
  });

  // Handle auto-select if only 1 result visible
  $('#city_id').on('select2:open', function () {
    setTimeout(function () {
      const searchField = $('.select2-search__field');

      searchField.off('input').on('input', function () {
        setTimeout(function () {
          const $visible = $('.select2-results__option').not('.select2-results__message');

          if ($visible.length === 1) {
            const optionValue = $visible.attr('id')?.split('-').pop();

            // Just select the value normally – this preserves the Select2 UI
            $('#city_id').val(optionValue).trigger('change').select2('close');
          }
        }, 150);
      });
    }, 100);
  });
});

// Function to load cities based on selected state
/*function selectcity(stateId) {
  if (!stateId) return;
  $.ajax({
    url: "<?//= base_url('welcome/city') ?>",
    type: "GET",
    data: { state_id: stateId },
success: function (data) {
  $('#city_id').html(data);
  $('#city_id').select2({
    placeholder: "Select City",
    allowClear: true,
    width: '100%'
  });

  // Auto-select if only 1 city available
  if ($('#city_id option').length === 2) {
    $('#city_id').val($('#city_id option:last').val()).trigger('change');
  }

  const savedData = sessionStorage.getItem('tncpSearchData');
  if (savedData) {
    const form = JSON.parse(savedData);
    if (form.city_id) {
      $('#city_id').val(form.city_id).trigger('change');
    }
  }
},
    error: function () {
      console.log("Failed to load cities.");
    }
  });
}*/


function selectcity(stateId) {
    if (!stateId) return;

    // Clear city before reload
    $('#city_id').val(null).trigger('change');
    $('#city_id').html('<option value="">Loading...</option>');

    $.ajax({
        url: "<?= base_url('welcome/city') ?>",
        type: "GET",
        data: { state_id: stateId },
       success: function (data) {
    $('#city_id').html(data);

    const savedData = sessionStorage.getItem('tncpSearchData');
    if (savedData) {
        const form = JSON.parse(savedData);

        if (form.city_id) {
            $('#city_id').val(form.city_id).trigger('change'); // ✅ select2 city set
        }
    }
},
        error: function () {
            console.log("Failed to load cities.");
        }
    });
}

function SearchTCP(isAuto = false) {
  if (isAuto) return;
  $('.invalid').html('');
  $('.invalid_plot_no_or_khasra_no_name').html('');

   /* if ($('#plot_no').val() === '' && $('#khasra_no').val() === '' && $('#p_tittle').val() === '') {
    $('.invalid_plot_no_or_khasra_no_name').html('Either Project Name or Plot No. or Khasra No. field is required.');
    return false;
  }*/

  if ($('#plot_or_khasra').val() === '' && $('#p_tittle').val() === '') {
    $('.invalid_plot_no_or_khasra_no_name').html('Either Project Name or Plot No. or Khasra No. field is required.');
    return false;
  }
  if ($('#city_id').val() == '') {
    $('#city_id').siblings('.invalid').html('City field is required.');
    return false;
  }
  $('#city_id').siblings('.invalid').html('');
  var plot_or_khasra = $('#plot_or_khasra').val().trim();
  var p_tittle = $('#p_tittle').val();
  var state = $('#state_id').val();
  var city = $('#city_id').val();
  var plot_no = $('#plot_no').val();
  var khasra_no = $('#khasra_no').val();
  var colony_name = $('#colony_name').val();
  var area = $('#area').val();
  var tehsil = $('#tehsil').val();
  var address = $('#address').val();
  var word = $('input[name="word"]:checked').val();
  $("#submit_btn").prop("disabled", true);
  $("#loadingGif").show();


  $.ajax({
    url: '<?= base_url('welcome/search_tncp') ?>',
    type: 'GET',
    data: {
      plot_or_khasra: plot_or_khasra,
      p_tittle: p_tittle,
      state_id: state,
      city_id: city,
      plot_no: plot_no,
      khasra_no: khasra_no,
      colony_name: colony_name,
      area: area,
      tehsil: tehsil,
      address: address,
      word_type: word,
    },
success: function(data) {
    $("#submit_btn").prop("disabled", false);
    $("#loadingGif").hide();

    let jsonResponse = null;
    try { jsonResponse = JSON.parse(data); } catch (e) {}
if (jsonResponse && jsonResponse.status === "login_required") {

    // Save search form temporarily
    const formData = {
        plot_or_khasra: $('#plot_or_khasra').val(),
        p_tittle: $('#p_tittle').val(),
        plot_no: $('#plot_no').val(),
        khasra_no: $('#khasra_no').val(),
        colony_name: $('#colony_name').val(),
        area: $('#area').val(),
        tehsil: $('#tehsil').val(),
        address: $('#address').val(),
        city_id: $('#city_id').val(),
        state_id: $('#state_id').val()
    };

    sessionStorage.setItem('tncpSearchData', JSON.stringify(formData));

    window.location.href = "<?= base_url('user-login') ?>";
    return;
}


    $('.t_cp_response').html(data);
    $('[data-toggle="tooltip"]').tooltip();
    if (data.trim().length > 0 && $('.t_cp_response .row').length > 0) {
        $('#resultSearchBar').css('display', 'block');
    } else {
        $('#resultSearchBar').css('display', 'none');
    }

    $('#tncpResultSearch').val('');
    filterTNCPResultCards();
}
  });
}

// function selectcity(id) {
//   $.ajax({
//     url: "<?//= base_url('welcome/city') ?>",
//     type: "get",
//     data: {state_id:id},
//     success: function(data) {
//       $('#city_id').html(data);
//     }
//   });
// }

$(function(){
  $('#approval_date').datepicker();
});

function viewnotice(id, detailtype, plot="") {
  $.ajax({
    url:'<?= base_url('welcome/viewtcp') ?>',
    type:'GET',
    data:{id:id, detailtype:detailtype, plot:plot},
    success:function(data) {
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
      } else if(status == 2) {
        $('#service_order_id').val(insert_service);
        $('#detailtype').val(detailtype);
        $('#plot').val(plot);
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


selectcity($('#state_id').val());

$(function () {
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
  var allowedEmail = ["manoj.snginfo@gmail.com","nishant.snginfo@gmail.com","praveshpandey@proclee.com"];
  function removeBlur() {
    document.querySelectorAll('[class^="blur-content-"], [class^="blurred-"], [class^="blurred-content-"], [class^="btn btn-primary generate-tncp-certificate-btn blur-content-"]').forEach(function(el) {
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

$(document).on('click', '.generate-tncp-certificate-btn', function() {
  var tncpId = $(this).data('id');
  var btn = $(this);
  var customerInput = {
    p_tittle: $('#p_tittle').val(),
    plot_no: $('#plot_no').val(),
    khasra_no: $('#khasra_no').val(),
    colony_name: $('#colony_name').val(),
    area: $('#area').val(),
    tehsil: $('#tehsil').val(),
    address: $('#address').val(),
    city_name: $('#city_id option:selected').text(),
    state_name: $('#state_id option:selected').text()
  };

  btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Generating...');

  $.ajax({
    url: "<?= base_url('welcome/generate_tncp_certificate') ?>",
    type: "POST",
    data: {
      tncp_id: tncpId,
      customer_input: customerInput
    },
    dataType: "json",
    success: function(response) {
      btn.prop('disabled', false).text('Generate Certificate');
      if (response.status === 'success') {
        // Open generated certificate in a new tab
        // window.open(response.download_url, '_blank');
        window.location.href = response.download_url;
      } else {
        alert(response.message || 'Could not generate certificate.');
      }
        // Replace the button with the "report already generated" message
                btn.replaceWith('<span style="font-size: 20px; color: #0A475F; font-weight: bold; padding: 14px 0px;">This report already generated. Please Check your Profile</span>');
    },
    error: function() {
      btn.prop('disabled', false).text('Generate Certificate');
      alert('Error generating certificate.');
    }
  });
});


function loadPage(page) {
    var p_tittle = $('#p_tittle').val();
    var plot_no = $('#plot_no').val();
    var khasra_no = $('#khasra_no').val();
    var colony_name = $('#colony_name').val();
    var area = $('#area').val();
    var tehsil = $('#tehsil').val();
    var address = $('#address').val();
    var city_id = $('#city_id').val();
    var state_id = $('#state_id').val();
    var word_type = $('input[name="word"]:checked').val();
    var search_query = $('#tncpResultSearch').val().trim();

    $("#submit_btn").prop("disabled", true);
    $("#loadingGif").show();

    $.ajax({
        url: '<?= base_url('welcome/search_tncp') ?>',
        type: 'GET',
        data: {
            p_tittle: p_tittle,
            plot_no: plot_no,
            khasra_no: khasra_no,
            colony_name: colony_name,
            area: area,
            tehsil: tehsil,
            address: address,
            city_id: city_id,
            state_id: state_id,
            word_type: word_type,
            page: page,
            search_query: search_query
        },
         success: function(data) {
    $("#submit_btn").prop("disabled", false);
    $("#loadingGif").hide();

    // 🟢 LOGIN CHECK HANDLING
    let jsonResponse = null;
    try { jsonResponse = JSON.parse(data); } catch (e) {}

    if (jsonResponse && jsonResponse.status === "login_required") {
        window.location.href = "<?= base_url('user-login') ?>";
        return;
    }

    // Existing rendering code continues below
    $('.t_cp_response').html(data);
    $('[data-toggle="tooltip"]').tooltip();

    if (data.trim().length > 0 && $('.t_cp_response .row:not(.mt-4)').length > 0) {
        $('#resultSearchBar').css('display', 'block');

        var cards = $('.t_cp_response .row:not(.mt-4)');
        var totalResults = parseInt($('.pagination').data('total-records') || cards.length);
        var visibleCount = cards.length;
        document.getElementById('resultCount').innerHTML =
            `<small class="text-info">Showing ${visibleCount} of ${totalResults} results</small>`;
    } else {
        $('#resultSearchBar').css('display', 'none');
    }

    $('#tncpResultSearch').val(search_query);

    $('html, body').animate({
        scrollTop: $('.t_cp_response').offset().top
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

function filterTNCPResultCards() {
    var input = document.getElementById('tncpResultSearch');
    if (!input) return;
    var filter = input.value.toLowerCase().trim();
    var container = document.querySelector('.t_cp_response');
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
        document.getElementById('resultCount').innerHTML = `<small class="text-info">Showing ${visibleCount} of ${totalResults} results</small>`;
        return;
    }

    // Perform server-side search
    var p_tittle = $('#p_tittle').val();
    var plot_no = $('#plot_no').val();
    var khasra_no = $('#khasra_no').val();
    var colony_name = $('#colony_name').val();
    var area = $('#area').val();
    var tehsil = $('#tehsil').val();
    var address = $('#address').val();
    var city_id = $('#city_id').val();
    var state_id = $('#state_id').val();
    var word_type = $('input[name="word"]:checked').val();

    $("#submit_btn").prop("disabled", true);
    $("#loadingGif").show();

    $.ajax({
        url: '<?= base_url('welcome/search_tncp') ?>',
        type: 'GET',
        data: {
            p_tittle: p_tittle,
            plot_no: plot_no,
            khasra_no: khasra_no,
            colony_name: colony_name,
            area: area,
            tehsil: tehsil,
            address: address,
            city_id: city_id,
            state_id: state_id,
            word_type: word_type,
            page: 1, // Reset to first page for search
            search_query: filter
        },
  success: function(data) {
    $("#submit_btn").prop("disabled", false);
    $("#loadingGif").hide();

    // 🟢 LOGIN CHECK HANDLING
    let jsonResponse = null;
    try { jsonResponse = JSON.parse(data); } catch (e) {}

    if (jsonResponse && jsonResponse.status === "login_required") {
        window.location.href = "<?= base_url('user-login') ?>";
        return;
    }

    // Continue rendering normally
    $('.t_cp_response').html(data);
            $('[data-toggle="tooltip"]').tooltip();
            if (data.trim().length > 0 && $('.t_cp_response .row:not(.mt-4)').length > 0) {
                $('#resultSearchBar').css('display', 'block');
                // Update result count
                var cards = $('.t_cp_response .row:not(.mt-4)');
                var totalResults = parseInt($('.pagination').data('total-records') || cards.length);
                var visibleCount = cards.length;
                document.getElementById('resultCount').innerHTML = `<small class="text-info">Showing ${visibleCount} of ${totalResults} results</small>`;
            } else {
                $('#resultSearchBar').css('display', 'none');
            }
            // Scroll to top of results
            $('html, body').animate({
                scrollTop: $('.t_cp_response').offset().top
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
  var searchInput = document.getElementById('tncpResultSearch');
  if (searchInput) {
    searchInput.addEventListener('input', function() {
      filterTNCPResultCards();
    });
  }
});

document.addEventListener("DOMContentLoaded", function () {
    const savedData = sessionStorage.getItem('tncpSearchData');
    if (savedData) {
        const form = JSON.parse(savedData);

        $('#p_tittle').val(form.p_tittle);
        $('#plot_no').val(form.plot_no);
        $('#khasra_no').val(form.khasra_no);
        $('#colony_name').val(form.colony_name);
        $('#area').val(form.area);
        $('#tehsil').val(form.tehsil);
        $('#address').val(form.address);
        $('#state_id').val(form.state_id).trigger('change');

        setTimeout(() => {
            $('#city_id').val(form.city_id).trigger('change');

           // SearchTCP(); // Auto execute search
            SearchTCP(true);

            setTimeout(() => {
                $('html, body').animate({
                    scrollTop: $('.t_cp_response').offset().top - 120
                }, 600);
            }, 600);

        }, 500);

        sessionStorage.removeItem('tncpSearchData');
    }
});

document.addEventListener('DOMContentLoaded', function () {

    const btn = document.getElementById('tncpSampleBtn');

    if (btn) {
        btn.addEventListener('click', function () {

            fetch("<?= base_url('welcome/sampleReportClick') ?>", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    report_type: "TNCP_SAMPLE"
                })
            }).catch(err => console.error(err));

        });
    }

});

</script>

<script>
const input = document.getElementById('p_tittle');
const box   = document.getElementById('projectSuggestion');

document.addEventListener('click', function (e) {
    if (!input || !box) return;
    if (!input.contains(e.target) && !box.contains(e.target)) {
        box.style.display = 'none';
    }
});

input.addEventListener('keyup', function () {
    let keyword = this.value.trim();

    if (keyword.length < 2) {
        box.innerHTML = '';
        box.style.display = 'none';
        return;
    }

    fetch("<?= base_url('welcome/searchProjectName') ?>", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ keyword })
    })
    .then(res => res.json())
    .then(data => {
        box.innerHTML = '';
        if (!data.length) {
            box.style.display = 'none';
            return;
        }

        data.forEach(item => {
            let a = document.createElement('a');
            a.className = 'list-group-item list-group-item-action';
            a.href = "javascript:void(0)";
            //a.innerHTML = `<strong>${item.name}</strong>`;
    a.innerHTML = `<strong>${item.project_name}</strong> <small class="text-muted">(${item.city_name})</small>`;


/*a.onclick = function (e) {
    e.stopPropagation();

    input.value = item.project_name;

    sessionStorage.setItem('tncpSearchData', JSON.stringify({
        state_id: item.state_id,
        city_id: item.city_id
    }));

    $('#state_id').val(item.state_id);
    selectcity(item.state_id);
    box.style.display = 'none';
};*/

a.onclick = function (e) {
    e.stopPropagation();

    input.value = item.project_name;

    sessionStorage.setItem('tncpSearchData', JSON.stringify({
        state_id: item.state_id,
        city_id: item.city_id
    }));

    $('#state_id').val(item.state_id).trigger('change');  // ✅ important

    selectcity(item.state_id);

    // ✅ wait for ajax options to load then set city
    setTimeout(function () {
        $('#city_id').val(item.city_id).trigger('change'); // ✅ for select2
    }, 500);

    box.style.display = 'none';
};


            box.appendChild(a);
        });

        box.style.display = 'block';
    });
});

$('#state_id').on('change', function () {
    selectcity(this.value);
});

</script>