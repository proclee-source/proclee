<!DOCTYPE html>
<html lang="en">
<head>
<!--    <title>RERA Litigation & Approved Projects in MP | Verified Info – Proclee</title>-->
<!--<meta name="description" content="Explore detailed litigation records and RERA-approved projects in Madhya Pradesh. Get verified information on legal compliance and project status.">-->
<meta name="robots" content="index, follow">

<!-- Open Graph (Facebook, LinkedIn, etc.) -->
<meta property="og:title" content="RERA Litigation & Project Approvals in Madhya Pradesh">
<meta property="og:description" content="Track RERA project litigation history and see approved developments across MP. Stay informed before investing.">
<meta property="og:url" content="https://proclee.com/rera-litigation">
<meta property="og:type" content="website">

<!-- Twitter Cards -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="RERA Litigation Info & Approvals – MP Real Estate">
<meta name="twitter:description" content="Access official data on RERA litigation, stay ahead of legal disputes, and explore compliant projects in MP.">

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
</style>
<style>
        .auction-box {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    padding: 20px;
    border-radius: 15px;
    font-family: 'Arial', sans-serif;
    max-width: 100%;
    
    margin: 20px 0;
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}

.auction-box:hover {
    box-shadow: 0 16px 50px rgba(0, 0, 0, 0.2);
    /* transform: translateY(-5px); */
}

.auction-box h2 {
    color: #2c5282;
    font-size: 28px;
    font-weight: bold;
    text-align: center;
    margin-bottom: 40px;
    line-height: 1.3;
}

.auction-features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

.auction-feature {
    background: rgba(255, 255, 255, 0.95);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    border-left: 4px solid #2c5282;
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}

.auction-feature:hover {
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    transform: translateY(-4px);
}

.auction-feature h4 {
    color: #2c5282;
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 15px;
    line-height: 1.4;
}

.auction-feature p {
    color: #4a5568;
    font-size: 14px;
    line-height: 1.6;
    margin: 0;
}

@media (max-width: 768px) {
    .auction-box {
        padding: 25px;
        margin: 10px;
    }

    .auction-box h2 {
        font-size: 24px;
    }

    .auction-features {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .auction-feature {
        padding: 20px;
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


/* parent fix */
.form-group {
    overflow: visible !important;
}

.position-relative {
    position: relative;
}

/* dropdown */
#projectSuggestion {
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    z-index: 9999;

    max-height: 260px;       /* 👈 10+ records → scroll */
    overflow-y: auto;

    background: #fff;
    border: 1px solid #dcdcdc;
    border-radius: 4px;
    box-shadow: 0 6px 12px rgba(0,0,0,0.12);

    display: none;
}

/* items */
#projectSuggestion .list-group-item {
    padding: 10px 14px;
    font-size: 14px;
    cursor: pointer;
    border: none;
    border-bottom: 1px solid #eee;
}

/* hover */
#projectSuggestion .list-group-item:hover {
    background-color: #f5f5f5;
}


    </style>
    </head>
<script>
  var csrfTokenName = '<?= $this->security->get_csrf_token_name(); ?>';
  var csrfHash = '<?= $this->security->get_csrf_hash(); ?>';
   var amount = '<?= $document_amount ? $document_amount : '200'; ?>';
</script>
<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>

<?php
require(APPPATH.'/third_party/raz/vendor/autoload.php');
use Razorpay\Api\Api;
$api = new Api(RAZOR_PAY_KEY_ID, RAZOR_KEY_SCRIPT);
?>
<?php $this->load->view('front/header'); ?>

<section class="banner_section">
    <div class="container">
        <h1 style="text-align:center">
            Search RERA Litigation Projects
        </h1>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= base_url('legal') ?>">Legal</a></li>
                    <li><a href="<?= current_url() ?>">
                            Search RERA Litigation Projects
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>
<div class="container">
<div class="auction-box">
  <h2>RERA Litigation Check – How You Benefit with Proclee.com</h2>
<div class="auction-feature">
  <p>Many homebuyers assume that a RERA-approved project is completely safe, but disputes between builders, customers, or authorities can still arise. A <b>RERA project litigation check</b> helps you find whether a project has any active complaint, regulatory action, or court matter that may affect possession timelines, pricing, or documentation.
With Proclee, you don’t need to browse legal portals or review complex paperwork. We gather verified litigation records and present them in a simple, readable format so you can understand the situation before paying an advance or signing an agreement. If a project has a clean record, it increases confidence and helps you proceed without stress. If ongoing litigation exists, you can ask the seller for clarity, request supporting documents, or consider a safer alternative.
By checking litigation early, you avoid hidden risks and make more informed real estate decisions.</p>
</div><br>
  <div class="auction-features">
    <div class="auction-feature">
      <h4>1. Verify if the Project or Builder Is Involved in RERA Litigation</h4>
      <p>Proclee.com checks official RERA portals to identify if the project, builder, or developer is facing any legal action or complaints under RERA.</p>
      <p>Avoid legally troubled or blacklisted projects.</p>
    </div>
    <div class="auction-feature">
      <h4>2. Get Access to Official RERA Case Details</h4>
      <p>You receive direct access to scanned case summaries, complaint status, and orders issued by RERA authorities.</p>
      <p>know the legal history before investing.</p>
    </div>
    <div class="auction-feature">
      <h4>3. Prevent Losses Due to Stalled or Penalized Projects</h4>
      <p>Buying into a litigated project can result in delays, financial losses, or denied possession. Proclee.com gives you legal clarity up front.</p>
      <p>Buy smart. Stay legally secure.</p>
    </div>
  </div>
</div>
</div>

<section class="search_notice bg-blue pt-4" id="">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="heading text-center">
          <h2>Search RERA Litigation Projects</h2>
          <p>Fill up the basic property details as mentioned below</p>
        </div>
      </div>
      <div class="col-12 col-md-10 col-lg-8 offset-md-1 offset-lg-2">
        <div class="formsection m-auto">
           <div class="search-box" >
          <div class="row">
           
            <div class="col-12"><b>Search using any ONE of the following</b></div>
            <div class="col-12 mt-2">
              <div class="form-group mb-3 position-relative">
                <label for="p_tittle"><b class="">Project Name</b></label>
                <input type="text" name="p_tittle" required id="p_tittle" placeholder="Project Name" class="form-control">
                <span class="text-danger invalid"></span>
                <div id="projectSuggestion" class="list-group"></div>
              </div>
            </div>
            <div class="col-12">
              <div class="form-group mb-3">
                <label for="khasra_no"><b class="">Khasra No</b></label>
                <input type="text" name="khasra_no" id="khasra_no" placeholder="Khasra No" class="form-control">
                <span class="text-danger invalid"></span>
                <span class="text-danger invalid_plot_no_or_khasra_no_name"></span>
              </div>
              <p class="mt-2"><b>Enter only one field. Filling more may reduce accuracy.</b></p>
            </div>
          
           <!-- <div class="col-12">
              <div class="form-group mb-3">
                <label for="area"><b class="">Area / Town / Locality</b></label>
                <input type="text" name="area" id="area" placeholder="Area / Town / Locality" class="form-control">
                <span class="text-danger invalid"></span>
              </div>
            </div>-->
            <div class="col-12">
              <div class="form-group mb-3">
                <label for="colony_name"><b class="">Colony Name / Area / Town / Locality</b></label>
                <input type="text" name="colony_name" id="colony_name" placeholder="Colony Name / Area / Town / Locality" class="form-control">
                <span class="text-danger invalid"></span>
              </div>
            </div>

            <!-- <div class="col-12 col-md-4">
              <div class="form-group mb-3">
                <label for="tehsil"><b class="">Tehsil</b></label>
                <input class="form-control" id="tehsil" placeholder="Tehsil" name="tehsil">
              </div>
            </div>-->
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
           
            <!--<div class="col-12">
              <div class="form-group mb-3">
                <label for="address"><b class="">Project Address</b></label>
                <textarea class="form-control" placeholder="Project Address" id="address" name="address"></textarea>
              </div>
            </div>-->
            <div class="col-12 d-flex flex-column flex-sm-row align-items-start mb-3">
              <p class="mb-2 mb-sm-0"><strong>Search By:</strong></p>
              <div class="ms-0 ms-sm-3 mt-2 mt-sm-0">
                <span class="">
                  <input type="radio" checked name="word" id="match_word_any1" value="anyword"> 
                  <label for="match_word_any1">Matches on any word</label>
                </span> 
              </div>
              <div class="ms-0 ms-sm-3 mt-2 mt-sm-0">
                <span class="">
                  <input type="radio" name="word" id="match_word_any2" value="exactword"> 
                  <label for="match_word_any2">An exact phrase match</label>
                </span> 
              </div>
            </div>

             </div>
          </div>
        </div>
        </div>
            <div class="col-lg-12 text-center mb-3">
              <button type="submit" class="btn" id="submit_btn" onclick="searchLitigation()">Search</button>
              <span id="loadingGif" style="display:none;">
                <img src="<?= base_url() ?>assets/images/85891-search.gif" style="width: 96px; height: 90px; padding: 5px 0px 0px 0px;">
              </span>
            </div>
            <!-- Search Bar (Hidden by Default, Relative Position) -->
            <div class="search-bar-container mt-3" style="display: none;">
             <!-- <div class="search-bar" style="background:#fff; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.07); padding:12px;">
                <input type="text" id="litigationResultSearch" class="form-control"
                  placeholder="Search in results (Project Name, Khasra No., Colony Name)..." style="padding:10px 14px; font-size:16px; border-radius:6px; border:1px solid #ced4da;">
              </div>-->
              <div style="display:flex; justify-content:center; margin-top:12px;">
    <div class="search-bar"
         style="background:#fff; border-radius:8px;
                box-shadow:0 2px 8px rgba(0,0,0,0.07);
                padding:8px; width:770px;">
        <input type="text"
               id="litigationResultSearch"
               class="form-control"
               placeholder="Search in results (Project Name, Khasra No., Colony Name)..."
               style="padding:6px 12px; font-size:14px;
                      border-radius:6px; border:1px solid #ced4da;">
    </div>
</div>

            </div>
          </div>
        </div>
        <div class="t_cp_response mt-4"></div>
      </div>
    </div>
  </div>
</section>




<!-- view notice -->
<div class="modal fade" id="viewnotice" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
         <button class="btn btn-defaut text-danger btn-sm" onclick='closeModal()' style="max-width:35px;font-weight:bold" title="Close"> X </button>
      <div class="modal-body">
         
      </div>
    </div>
  </div>
</div>
<!-- view notice -->
<?php $this->load->view('front/footer'); ?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.14.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
 
  $(document).on('click', '.view-litigation-btn', function(e) {
    e.preventDefault();
 var nid = $('#nid').val();  
    var auctionId = $(this).data('id');
    var detailType = $(this).data('type');

    $.ajax({
        url: "<?= base_url('Welcome/viewlitigation') ?>",
        type: "GET",
        data: {
            id: auctionId,
            detailtype: detailType
        },
        success: function(response) {
            // Show the response in the modal
            $('#viewnotice .modal-body').html(response);
            var myModal = new bootstrap.Modal(document.getElementById('viewnotice'), {
                keyboard: false
            });
            myModal.show();
            console.log('Trying to remove: .center-text[data-id="' + auctionId + '"]');
$('.center-text[data-id="' + auctionId + '"]').remove();
        },
        error: function(xhr, status, error) {
            alert("Something went wrong. Please try again.");
        }
    });
});

// ...existing code...

var currentAuctionId = null;

$(document).on('click', '.center-text', function (e) {
    e.preventDefault();
    var auctionId = $(this).data('id');
    var detailType = $(this).data('type');
    var payAmount = parseInt(amount) * 100;

    currentAuctionId = auctionId; // Store for use after payment

    // 1. First, create the payment record and set session
    $.ajax({
        url: '<?= base_url('Welcome/viewlitigation') ?>',
        type: 'GET',
        data: { id: auctionId, detailtype: detailType , [csrfTokenName]: csrfHash },
        success: function(data) {
            if (data.csrfTokenName && data.csrfHash) {
        updateCsrfTokens(data.csrfTokenName, data.csrfHash);
    }
            // Expect data like: "123,2"
            var parts = data.split(',');
            var service_payment_id = parts[0];
            // 2. Now call RazorPayOrder as before
           createRazorpayOrder(payAmount);
        },
        error: function(xhr, status, error) {
            alert("Could not initiate payment. Please try again.");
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
                description: "Payment",
                order_id: order.id,
                handler: function (response) {
                    // Step 3: Verify the payment via AJAX
                    $.ajax({
                        url: '<?= base_url('Welcome/Noticeviewpayment') ?>',
                        type: 'POST',
                        data: {
                            formData: {
                                payment_id: response.razorpay_payment_id,
                                service_order_id: response.razorpay_order_id,
                                signature: response.razorpay_signature
                            },
                            [csrfTokenName]: csrfHash
                        },
                        dataType: 'json',
                        success: function (data) {
                            if (data.csrfTokenName && data.csrfHash) {
                                updateCsrfTokens(data.csrfTokenName, data.csrfHash);
                            }
                            if (data.status === 'success' || data.status === '1') {
                                 showAlert('Success', 'Thank you for choosing Proclee.com! Your property data is now unlocked. For quick help, reach us anytime at info@proclee.com', 'success');
                                // Unblur the content for this auction/document
                              /*  $('#blur-content-' + currentAuctionId).css({
                                    filter: 'none',
                                    pointerEvents: 'auto',
                                    userSelect: 'auto'
                                });
                                // Optionally, remove the unlock button
                                $('.center-text[data-id="' + currentAuctionId + '"]').remove();*/
/*$('.blur-content-' + currentAuctionId).css({
    filter: 'none',
    pointerEvents: 'auto',
    userSelect: 'auto'
});
$('.center-text[data-id="' + currentAuctionId + '"]').remove();*/
// Remove the pay banner
  $('.blur-content-' + currentAuctionId)
                                    .removeClass('blur')
                                    .css({
                                        filter: 'none',
                                        pointerEvents: 'auto',
                                        userSelect: 'auto' });
                                    $('.unlock-wrapper[data-id="' + currentAuctionId + '"]').remove();


                            } else {
                                showAlert('Error', 'Payment verification failed: ' + (data.message || 'Unknown error'), 'error');
                            }
                        },
                        error: function (xhr, status, error) {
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


</script>
<script type="text/javascript">
     $(document).ready(function () {
  $('#bank_name').select2();

  // Initialize Select2 for city
  $('#city_id').select2({
    placeholder: "Select City",
    allowClear: true,
    width: '100%'
  });

  // Load cities for selected state
  selectcity($('#state_id').val());

  // Load cities whenever state changes
  $('#state_id').on('change', function () {
    selectcity($(this).val());
  });

    $('#city_id').on('change', function () {
        if ($(this).val() != '') {
            $(this).siblings('.invalid').html('');
        }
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
    url: "<//= base_url('welcome/city') ?>",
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
      if ($('#city_id option').length === 2) { // 1 default + 1 city
        $('#city_id').val($('#city_id option:last').val()).trigger('change');
      }
    },
    error: function () {
      console.log("Failed to load cities.");
    }
  });
}*/

function selectcity(stateId,callback = null) {
    if (!stateId) return;

    // Clear city before reload
    $('#city_id').val(null).trigger('change');
    $('#city_id').html('<option value="">Loading...</option>');

    $.ajax({
        url: "<?= base_url('welcome/city') ?>",
        type: "GET",
        data: { state_id: stateId },
        success: function (data) {

            // Replace options ONLY
            $('#city_id').html(data);

  const savedData = localStorage.getItem('rera_form_data');

            if (savedData) {
                const form = JSON.parse(savedData);
                if (form.city_id) {
                    // 🔥 delay REQUIRED for Select2 to pick new options
                    setTimeout(function () {
                        $('#city_id').val(form.city_id).trigger('change');
                    }, 100);
                }
            }
        },
        error: function () {
            console.log("Failed to load cities.");
        }
    });
}

    function searchLitigation() {
        $('.invalid').html('');
        // if ($('#khasra_no').val() === '' && $('#p_tittle').val() === '') {
        // $('.invalid_plot_no_or_khasra_no_name').html('Either Project Name or Khasra No. field is required.');
        
        // return false;
        // }
        $('.invalid_plot_no_or_khasra_no_name').html('');
        if($('#city_id').val()==''){
            $('#city_id').siblings('.invalid').html('City field is required.');
            return false;
        }
        $('#city_id').siblings('.invalid').html('');
       
       
        var p_tittle = $('#p_tittle').val();
        var state = $('#state_id').val();
        var city = $('#city_id').val();
        var khasra_no = $('#khasra_no').val();
        var colony_name = $('#colony_name').val();
        var area = $('#area').val();
        var tehsil = $('#tehsil').val();
        var address = $('#address').val();
        var word = $('input[name="word"]:checked').val();


        $("#submit_btn").prop("disabled", true);
        $("#loadingGif").show();
        $.ajax({
            url: '<?= base_url('welcome/search_litigation') ?>',
            type: 'GET',
            data: {
                p_tittle:p_tittle,
                state_id: state,
                city_id: city,
                khasra_no: khasra_no,
                colony_name: colony_name,
                area:area,
                tehsil: tehsil,
                address: address,
                word_type: word,
            },
            success: function (data) {
                $("#submit_btn").prop("disabled", false);
                $("#loadingGif").hide();
                $('.t_cp_response').html(data);

                $('[data-toggle="tooltip"]').tooltip();
            }
        });
    }

    function viewnotice(id,detailtype,khasra=""){
        $.ajax({
            url:'<?= base_url('welcome/viewlitigation') ?>',
            type:'GET',
            data:{id:id,detailtype:detailtype,khasra:khasra},
            success:function(data){
            $('#viewnotice .modal-body').html(data);
            var myModal = new bootstrap.Modal(document.getElementById('viewnotice'), {
                keyboard: false
            })
            myModal.show();

            }
        })
    }

    function closeModal(){
     $('#viewnotice').modal('hide');
    //myModal.hide();
    }


    $(function () {
        $('#from_date').datepicker();
        $('#to_date').datepicker();
        $('#from_date').datepicker().on("changeDate", function () {
            var startDate = $('#from_date').datepicker('getDate');
            var oneDayFromStartDate = moment(startDate).add(1, 'days').toDate();
            $('#to_date').datepicker('setStartDate', oneDayFromStartDate);
            $('#to_date').datepicker('setDate', oneDayFromStartDate);
        });

        $('#to_date').datepicker().on("show", function () {
            var startDate = $('#from_date').datepicker('getDate');
            $('.day.disabled').filter(function (index) {
                return $(this).text() === moment(startDate).format('D');
            }).addClass('active');
        });
    });

    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });

    selectcity($('#state_id').val());

</script>
<script>
(function() {
    var userEmail = "<?= isset($user_email) ? $user_email : '' ?>";
    var allowedEmail = ["manoj.snginfo@gmail.com", "amanrajput79644@gmail.com","procleemarketing@gmail.com","praveshpandey@proclee.com","nishant.snginfo@gmail.com"]; // Add more as needed
    function removeBlur() {
        // For all possible blur-content IDs
        document.querySelectorAll('[id^="blur-content-"], [id^="blurred-"], [id^="blurred-content-"]').forEach(function(el) {
            el.style.filter = '';
            el.style.pointerEvents = '';
            el.style.userSelect = '';
        });
        document.querySelectorAll('.center-text').forEach(function(el) {
    el.style.pointerEvents = 'none';
    el.style.userSelect = 'none';
    el.style.cursor = 'default';
    el.style.opacity = '0.8'; // Optional
});
    }

    if (allowedEmail.includes(userEmail)) {
        // Remove blur on initial load
        removeBlur();

        // Observe DOM changes and remove blur from new elements
        var observer = new MutationObserver(function(mutations) {
            removeBlur();
        });
        observer.observe(document.body, { childList: true, subtree: true });
    }
})();
function filterLitigationResultCards() {
  var input = document.getElementById('litigationResultSearch');
  if (!input) return;
  var filter = input.value.toLowerCase();
  var container = document.querySelector('.t_cp_response');
  if (!container) return;
  var cards = container.querySelectorAll('.row');
  cards.forEach(function(card) {
    var text = card.textContent || card.innerText;
    if (text.toLowerCase().indexOf(filter) > -1) {
      card.style.display = "";
    } else {
      card.style.display = "none";
    }
  });
}

function searchLitigation() {
  $('.invalid').html('');
  // if ($('#khasra_no').val() === '' && $('#p_tittle').val() === '') {
  //   $('.invalid_plot_no_or_khasra_no_name').html('Either Project Name or Khasra No. field is required.');
  //   return false;
  // }
  $('.invalid_plot_no_or_khasra_no_name').html('');
  if($('#city_id').val()==''){
    $('#city_id').siblings('.invalid').html('City field is required.');
    return false;
  }

  $('#city_id').siblings('.invalid').html('');
  var p_tittle = $('#p_tittle').val();
  var state = $('#state_id').val();
  var city = $('#city_id').val();
  var khasra_no = $('#khasra_no').val();
  var colony_name = $('#colony_name').val();
  var area = $('#area').val();
  var tehsil = $('#tehsil').val();
  var address = $('#address').val();
  var word = $('input[name="word"]:checked').val();
  $("#submit_btn").prop("disabled", true);
  $("#loadingGif").show();
  $.ajax({
    url: '<?= base_url('welcome/search_litigation') ?>',
    type: 'GET',
    data: {
      p_tittle: p_tittle,
      state_id: state,
      city_id: city,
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
        p_tittle: $('#p_tittle').val(),
        khasra_no: $('#khasra_no').val(),
        colony_name: $('#colony_name').val(),
        area: $('#area').val(),
        tehsil: $('#tehsil').val(),
        address: $('#address').val(),
        city_id: $('#city_id').val(),
        state_id: $('#state_id').val()
    };
    localStorage.setItem('rera_form_data', JSON.stringify(formData));

    window.location.href = "<?= base_url('user-login') ?>";
    return;
}


      $('.t_cp_response').html(data);
      $('[data-toggle="tooltip"]').tooltip();
      // Show search bar if results are present
      if (data.trim().length > 0 && $('.t_cp_response .row').length > 0) {
        $('.search-bar-container').css('display', 'block');
      } else {
        $('.search-bar-container').css('display', 'none');
      }
      // Reset search input
      $('#litigationResultSearch').val('');
      filterLitigationResultCards();
    }
  });
}

document.addEventListener('DOMContentLoaded', function() {
  var searchInput = document.getElementById('litigationResultSearch');
  if (searchInput) {
    searchInput.addEventListener('input', function() {
      filterLitigationResultCards();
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

    fetch("<?= base_url('welcome/searchProjectName_rera_litigation') ?>", {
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
            //a.innerHTML = `<strong>${item.project_name}</strong>`;
          a.innerHTML = `<strong>${item.project_name}</strong> <small class="text-muted">(${item.city_name})</small>`;

a.onclick = function (e) {
    e.stopPropagation();

    input.value = item.project_name;

  localStorage.setItem('rera_form_data', JSON.stringify({
        state_id: item.state_id,
        city_id: item.city_id
    }));

   $('#state_id').val(item.state_id);
    selectcity(item.state_id);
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


document.addEventListener("DOMContentLoaded", function () {
    const savedData = localStorage.getItem('rera_form_data');
    if (savedData) {
        const form = JSON.parse(savedData);

        $('#p_tittle').val(form.p_tittle);
        $('#khasra_no').val(form.khasra_no);
        $('#colony_name').val(form.colony_name);
        $('#area').val(form.area);
        $('#tehsil').val(form.tehsil);
        $('#address').val(form.address);
        $('#state_id').val(form.state_id).trigger('change');

        setTimeout(() => {
            $('#city_id').val(form.city_id).trigger('change');

            searchLitigation(); // Auto execute search

            setTimeout(() => {
                $('html, body').animate({
                    scrollTop: $('.t_cp_response').offset().top - 120
                }, 600);
            }, 600);

        }, 500);

        localStorage.removeItem('rera_form_data');
    }
});
</script>
