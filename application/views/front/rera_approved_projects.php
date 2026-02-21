
<!-- Canonical URL -->
<link rel="canonical" href="<?= current_url(); ?>">

<!-- Structured Data: JSON-LD for RERA Approved Projects -->


<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
<link href="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />


<style>
   .select2-container--default .select2-selection--single {
   border: 1px solid #ced4da!important;
   }
   .select2-container .select2-selection--single {
   height: 36px!important;
   padding-top: 3px;
   }
   @media (min-width: 992px){
   .modal-lg, .modal-xl {
   max-width: 75%!important;
   }
   }
   .fa-info-circle{
   color:#00597b;
   }
</style>
<!------------------------------ style & token initiate 23-04-2025 ------------------------------>
<style>
.blur {
    filter: blur(5px);
    pointer-events: none;  
}
.overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.3);
    z-index: 999;
    display: none; /* Hidden by default */
}
</style>
<style>
   .rera-box {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    padding: 20px;
    border-radius: 15px;
    font-family: 'Arial', sans-serif;
        /* max-width: 100%; */

    margin: 20px auto;
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
    transition: box-shadow 0.3s ease, transform 0.3s ease;
}

.rera-box:hover {
    box-shadow: 0 16px 50px rgba(0, 0, 0, 0.2);
    /* transform: translateY(-5px); */
}

.rera-box h2 {
    color: #2c5282;
    font-size: 28px;
    font-weight: bold;
    text-align: center;
    margin-bottom: 40px;
    line-height: 1.3;
}

.rera-features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

.rera-feature {
    background: rgba(255, 255, 255, 0.95);
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    border-left: 4px solid #2c5282;
    transition: box-shadow 0.3s ease, transform 0.3s ease;
    cursor: default;
}

.rera-feature:hover {
    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
    transform: translateY(-4px);
}

.rera-feature h4 {
    color: #2c5282;
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 15px;
    line-height: 1.4;
    transition: color 0.3s ease;
}

.rera-feature p {
    color: #4a5568;
    font-size: 14px;
    line-height: 1.6;
    margin: 0 0 10px;
}

@media (max-width: 768px) {
    .rera-box {
        padding: 25px;
        margin: 10px;
    }

    .rera-box h2 {
        font-size: 24px;
    }

    .rera-features {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .rera-feature {
        padding: 20px;
    }
}
/* Remove Sidebar Styles */
.left-sidebar, .main-content-wrapper {
    /* No longer needed */
}

/* Search Bar Container */
.search-bar-container {
    display: none; /* Hidden by default, shown when results load */
    position: sticky;
    top: 320px; /* Adjust based on header height */
    z-index: 1000;
    background-color: #0A475F; /* Match sidebar background */
    padding: 20px;
    border-radius: 20px;
    box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
    /* max-width: 250px; */
    margin-left: -1035px; /* Align with container padding */
}

.search-bar h4 {
    font-size: 1.2rem;
    margin-bottom: 15px;
    color: #fff;
    font-weight: 600;
    text-align: left;
}

#reraResultSearch {
    width: 100%;
    padding: 10px 14px;
    font-size: 1rem;
    border: 1px solid #ced4da;
    border-radius: 4px;
    transition: box-shadow 0.2s ease-in-out, border-color 0.2s ease-in-out;
}

#reraResultSearch:focus {
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.2);
    border-color: #28a745;
    outline: none;
}

#resultCount {
    font-size: 0.9rem;
    color: #007bff;
}

/* Results Container */
.view-noticeafter {
    padding: 0 15px;
}
.view-noticeafter {
    width: 100%;
    overflow-x: hidden;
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
    .view-noticeafter {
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

<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script>
    var csrfTokenName = '<?= $this->security->get_csrf_token_name(); ?>';
    var csrfHash = '<?= $this->security->get_csrf_hash(); ?>';
    var amount = '<?= $document_amount ? $document_amount : '200'; ?>';

    document.addEventListener('DOMContentLoaded', function () {
    $('.invalid').html('').hide();
    $('.invalid_plot_no_or_khasra_no_name').html('').hide();
});

</script>
<?php
require(APPPATH.'/third_party/raz/vendor/autoload.php');
use Razorpay\Api\Api;
$api = new Api(RAZOR_PAY_KEY_ID, RAZOR_KEY_SCRIPT);
?>
<!------------------------------ end style & token initiate 23-04-2025 -------------------------->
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
<section class="legal_section" id="singleservice">
   <div class="container">
   <div class="rera-box">
        <h2>RERA Verification – How You Benefit with Proclee.com</h2>

        <div class="rera-features">
            <div class="rera-feature">
                <h4>1. Check RERA Registered Project</h4>
                <p>Easily verify whether the project or property you're considering is officially registered under RERA. This ensures the builder is compliant with legal norms, protecting you from unauthorized developments.</p>
            </div>
            <div class="rera-feature">
                <h4>2. Detect Split Plots from RERA Approved Layouts</h4>
                <p>Many buyers fall into the trap of buying split plots from larger RERA-approved plots that are not individually authorized. Proclee.com helps you spot these discrepancies — ensuring your plot isn't part of an illegal subdivision.</p>
            </div>
            <div class="rera-feature">
                <h4>3. Access Scanned RERA Registration Certificate</h4>
                <p>Get direct access to the authentic scanned RERA certificate through Proclee.com.</p>
                <p>only verified official records to support your property decision.</p>
            </div>
        </div>
    </div>
   <div class="row">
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
            <?php  if (!empty($testimonial)) { 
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
         <div>
         </div>
      </div>
   </div>
</section>





<!-- <div style="text-align: center; margin: 0 0 20px 0;">
  <a href="<?= base_url('certificates') ?>" class="btn btn-success" style="padding: 10px 20px; font-size: 16px; border-radius: 6px; text-decoration: none; display: inline-block;">
    <i class="fas fa-file-alt"></i> Get full insights and legal verification – click here to get your Property Verification Report.
  </a>
</div> -->
<section class="search_notice bg-blue pt-3" id="">
   <div class="container">
      <div class="row justify-content-center">
         <div class="col-12 col-md-10 col-lg-8">
            <div class="heading text-center">
               <h2>Search RERA Approved Projects</h2>
               <p>Fill up the basic property details as mentioned below</p>
            </div>
            <div class="formsection m-auto form">
               <?= csrftoken() ?> 
               <input type="hidden" name="categoryname" id="cat" value="">
           
               <div class="row"><div class="search-box" id="searchdiv">
                <div class="col-12"><b>Search using any ONE of the following</b></div>
                  <div class="col-lg-12">
                     <div class="form-group mb-3 position-relative">
                         <label for="plot_no"><b>Project Name</b><span class="required-asterisk">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" placeholder="Project Name *">
                        <span class="text-danger invalid"></span>
                       <div id="projectSuggestion" class="list-group"></div>
                     </div>
                  </div>

                   <div class="col-lg-12">
                     <div class="form-group mb-3">
                        <label for="plot_no"><b> Plot no. or khasra no.</b></label>
                        <div class="pos-rel">
                           <input class="form-control" id="plot_or_khasra" placeholder="Plot/Flat/Shop/Office or Khasra no.*" onblur="myFunction()" name="plot_or_khasra">
                           <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="top" title="Plot-1,Plot-MIG-100,Flat-G-100,Shop-SF-100,Office-F-10 (No Space, Comma treated as Separator)"></i>
                        </div>
                        <span class="text-danger invalid_plot_no_or_khasra_no_name"></span>
                     </div>
                    <p class="mt-2"><b>Enter only one field. Filling more may reduce accuracy.</b></p>
                  </div>
              
                  <!--<div class="col-lg-12">
                     <div class="form-group mb-3">
                        <label for="plot_no"><b>Plot/Flat/Shop/Office No.</b> (Eg. Plot-1, Plot-MIG-100) (No Space, Comma treated as Separator)<span class="required-asterisk">*</span></label>
                        <div class="pos-rel">
                           <input class="form-control" id="plot_no" placeholder="Plot / Flat / Shop / Office No. (Eg. Plot-1) *" onblur="myFunction()" name="plot_no">
                           <i class="fa fa-info-circle" data-bs-toggle="tooltip" data-placement="top" title="Plot-1,Plot-MIG-100,Flat-G-100,Shop-SF-100,Office-F-10 (No Space, Comma treated as Separator)"></i>
                        </div>
                        <span class="text-danger invalid_plot_no"></span>
                     </div>
                  </div>
                  <div class="col-lg-12">
                     <div class="form-group text-center">
                        <label for="plot_no"><b>Or</b></label>
                     </div>
                  </div>
                  <div class="col-lg-12">
                     <div class="form-group mb-3">
                        <label for="khasra_no"><b>Khasra No.</b> (Eg. 100/1, 62/2) (No Space, Comma treated as Separator)<span class="required-asterisk">*</span></label>
                        <div class="pos-rel">
                           <input class="form-control" id="khasra_no" placeholder="Khasra No. *" onblur="myFunction()" name="khasra_no">
                           <i class="fa fa-info-circle" data-bs-toggle="tooltip" data-placement="top" title="1/100,60/2 (No Space, Comma treated as Separator)"></i>
                        </div>
                        <span class="text-danger invalid_khasra_no"></span>
                        <span class="text-danger invalid_plot_no_or_khasra_no_name"></span>
                     </div>
                  </div>-->
                  <div class="col-lg-12">
                     <div class="form-group mb-3">
                         <label for="colony_name"><b>Colony Name / Area / Locality</b></label>
                        <input class="form-control" id="colony_name" placeholder="Colony Name / Area / Locality" name="colony_name">
                     </div>
                  </div>
                  <!--<div class="col-lg-6">
                     <div class="form-group mb-3">
                        <input class="form-control" id="area" placeholder="Area / Locality / Town" name="area">
                     </div>
                  </div>-->
                  <!--<div class="col-lg-4">-->
                  <!--   <div class="form-group mb-3">-->
                  <!--      <input class="form-control" id="tehsil" placeholder="Tehsil" name="tehsil">-->
                  <!--   </div>-->
                  <!--</div>-->
                  <div class="row">
                  <div class="col-lg-4">
                     <div class="form-group mb-3">
                        <label for="city_id"><b>RERA Registration No</b></label>
                        <input class="form-control" id="rera_reg_no" placeholder="RERA Registration No." name="rera_reg_no">
                     </div>
                  </div>
                  
        <div class="col-lg-4">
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

<div class="col-lg-4">
  <div class="form-group mb-3">
    <label for="city_id"><b>Select City</b><span class="required-asterisk">*</span></label>
    <select class="form-select" name="city_id" id="city_id">
      <option value="">Select City</option>
    </select>
    <span class="text-danger invalid"></span>
  </div>
</div>
        </div>
        </div>

                 <!-- <div class="col-lg-12">
                     <div class="form-group mb-3">
                        <label for="address"><strong>Project Address</strong></label>
                        <textarea class="form-control" id="address" placeholder="Project Address" name="address"></textarea>
                     </div>
                  </div>-->
                    <div class="col-lg-12 text-center mb-3 action-wrapper" style="max-width: 765px;">
                         <!--   <p> 👉 Click here to download sample -->
    <a class="live-auction-btn" id="reraSamplebtn" href="<?= base_url('/assets/sample_reports/rera_Sample_certificate.pdf') ?>" target="_blank" title="Download Sample Property Verification Report">
      <span class="la-icon">⬇</span> View Sample RERA Approved Project Verification report</a>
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
                  <div class="col-lg-12 text-center mb-3" style="max-width: 760px;">
                     <button type="button" id="submit_btn" onclick="SearchReraNotice()" class="btn btn-primary">Search</button>
                     <span id="loadingGif" style="display:none;">
                        <img src="<?= base_url() ?>assets/images/85891-search.gif" style="width: 96px; height: 90px; padding: 5px 0px 0px 0px;">
                     </span>
                  </div>
                 <div class="search-bar-container mt-3" id="resultSearchBar" style="display: none; width: 250px; height: 180px;margin-top: 5rem !important;">
   <div class="search-bar">
      <h4>Search your property from below results</h4>
      <textarea
         id="reraResultSearch"
         class="form-control"
         placeholder="Enter name/plot no/khasra no/colony/town or address.."
         style="height: 60px; font-size: 13px; padding: 8px; resize: none;"></textarea>
      <div id="resultCount" class="mt-2"></div>
   </div>
</div>


                  <div class="view-noticeafter mt-4" style="margin-top: 3.5rem !important;margin-left: 20px;">
                    
                  </div>
               </div>
            </div>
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
<!----------------payment modal (23-04-2025)------------------------------->
<div id="paymentModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="paymentModalLabel">Payment</h5>
                <button type="button" class="close" data-dismiss="modal" id="closePaymentModal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
              <form action="<?= base_url('Welcome/paymentService') ?>" method="get" id="paymentForm">
                  <input type="hidden"  id="service_order_id" name="service_order_id">
                  <input type="hidden"  id="detailtype" name="detailtype">
                  <input type="hidden"  id="nid" name="nid">
                  <input type="hidden"  id="plot" name="plot">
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
<!--------------- end payment modal (23-04-2025) ---------------------------->
<?php $this->load->view('front/footer'); ?>
<!---------------- payment script -------------------------------->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
$(document).on('click', '.view-rera-btn', function(e) {
    e.preventDefault();
 var nid = $('#nid').val();  
    var auctionId = $(this).data('id');
    var detailType = $(this).data('type');

    $.ajax({
        url: "<?= base_url('Welcome/viewrera') ?>",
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

// Signup Modal
$(document).ready(function() {
    // Show signup modal
    $('#openSignupModal').click(function() {
        $('#signupModal').modal('show');
    });

    // Handle signup form submit
    $('#signupForm').submit(function(e) {
        e.preventDefault();
        var formData = {
            name: $('#signup_name').val(),
            email: $('#signup_email').val(),
            mobile: $('#signup_mobile').val(),
            <?= $this->security->get_csrf_token_name(); ?>: '<?= $this->security->get_csrf_hash(); ?>'
        };
        $.ajax({
            url: "<?= base_url('welcome/subscribe') ?>", // You must create this controller method
            type: "POST",
            data: formData,
            dataType: "json",
            success: function(res) {
                if(res.status === 'success') {
                    Swal.fire('Success', 'You have successfully subscribed! Enjoy 4 free RERA project views.', 'success');
                    localStorage.setItem('rera_free_views', 0); // Reset free views
                    $('#signupModal').modal('hide');
                } else {
                    Swal.fire('Error', res.message || 'Subscription failed.', 'error');
                }
            },
            error: function() {
                Swal.fire('Error', 'Could not subscribe. Please try again.', 'error');
            }
        });
    });
});
  // Track free RERA project views using localStorage
  function getFreeViews() {
      var v = localStorage.getItem('rera_free_views');
      return v ? parseInt(v) : 0;
  }
  function incrementFreeViews() {
      var v = getFreeViews() + 1;
      localStorage.setItem('rera_free_views', v);
      return v;
  }

  var currentAuctionId = null;

 // ...existing code...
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
                // Optionally, insert into tbl_paid_data via AJAX
                $.ajax({
                    url: '<?= base_url('Welcome/save_paid_data') ?>',
                    type: 'POST',
                    data: {
                        rera_id: auctionId,
                        user_id: '<?= $this->session->userdata('userLoginID') ?>',
                        payment_status: 1,
                        status: 1,
                        [csrfTokenName]: csrfHash
                    },
                    success: function() {
                        console.log('Saved to tbl_paid_data');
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
                                // Unblur the content
                              /*  $('.blur-content-' + currentAuctionId).css({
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

                                // Save to tbl_paid_data
                                $.ajax({
                                    url: '<?= base_url('Welcome/save_paid_data') ?>',
                                    type: 'POST',
                                    data: {
                                        rera_id: currentAuctionId,
                                        user_id: '<?= $this->session->userdata('userLoginID') ?>',
                                        payment_status: 1,
                                        status: 1,
                                        [csrfTokenName]: csrfHash
                                    },
                                    success: function() {
                                        console.log('Saved to tbl_paid_data');
                                    },
                                    error: function() {
                                        console.log('Failed to save to tbl_paid_data');
                                    }
                                });
                                // Show success message
                                showAlert('Success', 'Thank you for choosing Proclee.com! Your property data is now unlocked. For quick help, reach us anytime at info@proclee.com', 'success');
                            } else {
                                  $('.blur-content-' + currentAuctionId).css({
                                    filter: 'none',
                                    pointerEvents: 'auto',
                                    userSelect: 'auto'
                                });
                                $('.center-text[data-id="' + currentAuctionId + '"]').remove();
                                // Save to tbl_paid_data
                                $.ajax({
                                    url: '<?= base_url('Welcome/save_paid_data') ?>',
                                    type: 'POST',
                                    data: {
                                        rera_id: currentAuctionId,
                                        user_id: '<?= $this->session->userdata('userLoginID') ?>',
                                        payment_status: 1,
                                        status: 1,
                                        [csrfTokenName]: csrfHash
                                    },
                                    success: function() {
                                        console.log('Saved to tbl_paid_data');
                                    },
                                    error: function() {
                                        console.log('Failed to save to tbl_paid_data');
                                    }
                                });
                                // Show success message
                                showAlert('Success', 'Thank you for choosing Proclee.com! Your property data is now unlocked. For quick help, reach us anytime at info@proclee.com', 'success');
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
  
  function saveFailedTransaction(payment_id, service_order_id,reason) {

    $.ajax({
        url: '<?= base_url('Welcome/saveFailedTransaction') ?>', // Change this to your failure logging endpoint
        type: 'POST',
        data: {
            payment_id: payment_id,
            service_order_id: service_order_id,
            reason:reason ,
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
<!---------------- end payment script ---------------------------->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.14.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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


// Function to load cities based on selected state
/*function selectcity(stateId, callback) {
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

      // Auto-select if only 1 city exists
      if ($('#city_id option').length === 2) {
        $('#city_id').val($('#city_id option:last').val()).trigger('change');
      }

      // 🔥 Run callback AFTER city data is loaded
      if (callback) callback();
    },
    error: function () {
      console.log("Failed to load cities.");
    }
  });
}*/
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
  const savedData = localStorage.getItem('rera_form_data');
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

  const savedData = localStorage.getItem('rera_form_data');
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

   $(function(){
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
   
   function viewnotice(id,detailtype,plot=""){
   $.ajax({
   url:'<?= base_url('welcome/viewrera') ?>',
   type:'GET',
   data:{id:id,detailtype:detailtype,plot:plot},
    success:function(data){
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
        }        
        else if(status == 2) {
            $('#service_order_id').val(insert_service);
            $('#detailtype').val(detailtype);
            $('#plot').val(plot);
            $('#nid').val(id);
            $('#paymentModal').modal('show'); 
            $('body').css('overflow', '');            
        }
        else{
          $('#viewnotice .modal-body').html(data);
          var myModal = new bootstrap.Modal(document.getElementById('viewnotice'), {
            keyboard: false
          })
          myModal.show();
        }      
      }
   })
   }
   
   function closeModal(){
    $('#viewnotice').modal('hide');
   //myModal.hide();
   }
   
   
   
   function SearchReraNotice(){
   /* $('.invalid').html('');
    $('.invalid_plot_no_or_khasra_no_name').html('');

   /* if ($('#plot_no').val() === '' &&  $('#khasra_no').val() === '' && $('#name').val() === '') {
        $('.invalid_plot_no_or_khasra_no_name').html('Either Project Name or Plot No. or Khasra No. field is required.');
        return false;
    }*/

/*if ($('#plot_or_khasra').val() === '' && $('#name').val() === '') {
        $('.invalid_plot_no_or_khasra_no_name').html('Either Project Name or Plot No. or Khasra No. field is required.').show();
        return false;
    }

   if($('#city_id').val()==''){
       $('#city_id').siblings('.invalid').html('City field is required.').show();
       return false;
   }*/
$('.invalid_plot_no_or_khasra_no_name').html('').hide();
$('#city_id').siblings('.invalid').html('').hide();

if ($('#plot_or_khasra').val() === '' && $('#name').val() === '') {
    $('.invalid_plot_no_or_khasra_no_name').html('Either Project Name or Plot No. or Khasra No. field is required.').show();
    return false;
}

if ($('#city_id').val() === '') {
    $('#city_id').siblings('.invalid').html('City field is required.').show();
    return false;
}
   
   $('#city_id').siblings('.invalid').html('');
   var plot_or_khasra = $('#plot_or_khasra').val();
   var pro_name = $('#name').val();
   var district = $('#district').val();
   var state_id = $('#state_id').val();
   var city_id = $('#city_id').val();
   var plot_no = $('#plot_no').val();
   var khasra_no = $('#khasra_no').val();
   var colony_name = $('#colony_name').val();
   var area = $('#area').val();
   var tehsil = $('#tehsil').val();
   var rera_reg_no = $('#rera_reg_no').val();
   var address = $('#address').val();
   var word = $('input[name="word"]:checked').val();
   // $('.view-noticeafter').load(document.URL + ' .view-noticeafter');
   $("#submit_btn").prop("disabled", true);
   $("#loadingGif").show();
   
   $.ajax({
       url:'<?= base_url('welcome/search_rera') ?>',
       type:'GET',
       data:{
           plot_or_khasra:plot_or_khasra,
           p_name:pro_name,
           district:district,
           state_id:state_id,
           city_id:city_id,
           plot_no:plot_no,
           khasra_no:khasra_no,
           colony_name:colony_name,
           area:area,
           tehsil:tehsil,
           rera_reg_no:rera_reg_no,
           address:address,
           word_type:word,
       },
       success:function(data){
           $("#submit_btn").prop("disabled", false);
           $("#loadingGif").hide();
           $('.view-noticeafter').html(data);
           $('[data-toggle="tooltip"]').tooltip();
       }
   });
   }
   /*function myFunction() {
   let x = document.getElementById("plot_no");
   let y = document.getElementById("khasra_no");
   if(x.value==''){
   document.getElementById("khasra_no").placeholder = "Khasra No. (Eg. 1) *";
   }else{
   document.getElementById("khasra_no").placeholder='Khasra No.';
   }
   
   if(y.value==''){
   document.getElementById("plot_no").placeholder = "Plot / Flat / Shop / Office No. (Eg. Plot-1) *";
   }else{
   document.getElementById("plot_no").placeholder='Plot / Flat / Shop / Office No. (Eg. Plot-1) ';
   }
   }*/
  function myFunction() {
    let field = document.getElementById("plot_or_khasra");

    if (!field) return;

    if (field.value.trim() === '') {
        field.placeholder = "Plot / Khasra No. (Eg. Plot-1 or 12/3) *";
    } else {
        field.placeholder = "Plot / Khasra No.";
    }
}

   selectcity($('#state_id').val());
   $(function () {
   $('[data-toggle="tooltip"]').tooltip()
   })
</script>
<!-------------------------- modal close code ----------------------------------->
<script>
$(document).ready(function() {
   
    $('#closePaymentModal').click(function() {
        $('#paymentModal').modal('hide');  
        $('body').css('overflow', '');
    });
});  

$(document).on('hidden.bs.modal', '#closeRefundModal', function () {
    alert("Modal closed!");
    $('body').css('overflow', '');
    $('body').css('padding-right', '');
});
    
</script>
<script>
function initTooltips() {
    if (typeof bootstrap === 'undefined') return;
    document.querySelectorAll('[data-bs-toggle="tooltip"]')
        .forEach(el => new bootstrap.Tooltip(el));
}


(function() {
    var userEmail = "<?= isset($user_email) ? $user_email : '' ?>";
    var allowedEmail = ["manoj.snginfo@gmail.com","nishant.snginfo@gmail.com","praveshpandey@proclee.com"];
    function removeBlur() {
        // For all possible blur-content IDs
        document.querySelectorAll('[class^="blur-content-"], [class^="blurred-"], [class^="blurred-content-"], [class^="btn btn-primary generate-rera-certificate-btn blur-content-"]').forEach(function(el) {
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
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "RERA Approved Projects - Proclee",
  "url": "<?= current_url(); ?>",
  "description": "Find verified RERA approved real estate projects across India with Proclee. Verify your property legally and get complete information.",
  "publisher": {
    "@type": "Organization",
    "name": "Proclee",
    "logo": {
      "@type": "ImageObject",
      "url": "<?= base_url('assets/images/logo.png'); ?>"
    }
  }
}
</script>
<script>
$(document).on('click', '.generate-rera-certificate-btn', function() {
    var reraId = $(this).data('id');
    var btn = $(this);

    // Collect user input fields from the search form
    var customerInput = {
        plot_or_khasra: $('#plot_or_khasra').val() || '',
        name: $('#name').val() || '',
        plot_no: $('#plot_no').val() || '',
        khasra_no: $('#khasra_no').val() || '',
        colony_name: $('#colony_name').val() || '',
        town: $('#area').val() || '',
        tehsil: $('#tehsil').val() || '',
        address: $('#address').val() || '',
        city_name: $('#city_id option:selected').text() || '',
        state_name: $('#state_id option:selected').text() || ''
    };

    // Validate required fields (e.g., plot_no)
    // if (!customerInput.plot_no) {
    //     Swal.fire('Error', 'Please enter a valid Plot Number.', 'error');
    //     return;
    // }

    // Disable button and show loading state
    btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Generating...');

    $.ajax({
        url: "<?= base_url('welcome/generate_rera_certificate') ?>",
        type: "POST",
        data: {
            rera_id: reraId,
            customer_input: customerInput
        },
        dataType: "json",
        success: function(response) {
            // Re-enable button
            btn.prop('disabled', false).html('<i class="fas fa-file-pdf"></i> Generate Report');

            if (response.status === 'success') {
                // Open the PDF in a new tab
                // var newTab = window.open(response.download_url, '_blank');
                window.location.href = response.download_url;
                if (newTab) {
                    newTab.focus();
                } else {
                    window.location.href = response.download_url;
                }

                // Replace the button with the "report already generated" message
                btn.replaceWith('<span style="font-size: 20px; color: #0A475F; font-weight: bold; padding: 14px 0px;">This report already generated. Please Check your Profile</span>');

                // Show success message
                Swal.fire('Success', 'Certificate generated successfully! It has been opened in a new tab.', 'success');
            } else {
                Swal.fire('Error', response.message || 'Could not generate certificate.', 'error');
            }
        },
        error: function(xhr, status, error) {
            btn.prop('disabled', false).html('<i class="fas fa-file-pdf"></i> Generate Report');
            Swal.fire('Error', 'Error generating certificate. Please try again.', 'error');
            console.error('AJAX Error:', xhr.responseText);
        }
    });
});
function filterReraResultCards() {
    var input = document.getElementById('reraResultSearch');
    if (!input) return;
    var filter = input.value.toLowerCase().trim();
    var container = document.querySelector('.view-noticeafter');
    if (!container) return;
    var cards = container.querySelectorAll('.row');
    var visibleCount = 0;

    cards.forEach(function(card) {
        var text = card.textContent || card.innerText;
        if (text.toLowerCase().indexOf(filter) > -1) {
            card.style.display = "";
            visibleCount++;
        } else {
            card.style.display = "none";
        }
    });

    // Update result count
    var totalResults = cards.length;
    var countText = `Showing ${visibleCount} of ${totalResults} results`;
    document.getElementById('resultCount').innerHTML = `<small class="text-info">${countText}</small>`;
}

function SearchReraNotice() {
    $('.invalid').html('');
    $('.invalid_plot_no_or_khasra_no_name').html('');

    /*if ($('#plot_no').val() === '' && $('#khasra_no').val() === '' && $('#name').val() === '') {
        $('.invalid_plot_no_or_khasra_no_name').html('Either Project Name or Plot No. or Khasra No. field is required.');
        return false;
    }*/
   /*if ($('#plot_or_khasra').val() === '' && $('#name').val() === '') {
        $('.invalid_plot_no_or_khasra_no_name').html('Either Project Name or Plot No. or Khasra No. field is required.');
        return false;
    }

    if ($('#city_id').val() === '') {
        $('#city_id').siblings('.invalid').html('City field is required.');
        return false;
    }*/

$('.invalid_plot_no_or_khasra_no_name').html('').hide();
$('#city_id').siblings('.invalid').html('').hide();

if ($('#plot_or_khasra').val() === '' && $('#name').val() === '') {
    $('.invalid_plot_no_or_khasra_no_name').html('Either Project Name or Plot No. or Khasra No. field is required.').show();
    return false;
}

if ($('#city_id').val() === '') {
    $('#city_id').siblings('.invalid').html('City field is required.').show();
    return false;
}

    $('#city_id').siblings('.invalid').html('');
    var plot_or_khasra = $('#plot_or_khasra').val();
    var pro_name = $('#name').val();
    var district = $('#district').val();
    var state_id = $('#state_id').val();
    var city_id = $('#city_id').val();
    var plot_no = $('#plot_no').val();
    var khasra_no = $('#khasra_no').val();
    var colony_name = $('#colony_name').val();
    var area = $('#area').val();
    var tehsil = $('#tehsil').val();
    var rera_reg_no = $('#rera_reg_no').val();
    var address = $('#address').val();
    var word = $('input[name="word"]:checked').val();
    $("#submit_btn").prop("disabled", true);
    $("#loadingGif").show();
    $.ajax({
        url: '<?= base_url('welcome/search_rera') ?>',
        type: 'GET',
        data: {
            plot_or_khasra: plot_or_khasra,
            p_name: pro_name,
            district: district,
            state_id: state_id,
            city_id: city_id,
            plot_no: plot_no,
            khasra_no: khasra_no,
            colony_name: colony_name,
            area: area,
            tehsil: tehsil,
            rera_reg_no: rera_reg_no,
            address: address,
            word_type: word,
        },
     success:function(data){
    $("#submit_btn").prop("disabled", false);
    $("#loadingGif").hide();

    let jsonResponse = null;
    try {
        jsonResponse = JSON.parse(data);
    } catch (e) {
        jsonResponse = null;
    }

if (jsonResponse && jsonResponse.status === "login_required") {

    const formData = {
        plot_or_khasra: $('#plot_or_khasra').val(),
        name: $('#name').val(),
        plot_no: $('#plot_no').val(),
        khasra_no: $('#khasra_no').val(),
        colony_name: $('#colony_name').val(),
        area: $('#area').val(),
        address: $('#address').val(),
        rera_reg_no: $('#rera_reg_no').val(),
        state_id: $('#state_id').val(),
        city_id: $('#city_id').val()
    };

    localStorage.setItem("rera_form_data", JSON.stringify(formData));

    window.location.href = "<?= base_url('user-login') ?>";
    return;
}

  $('.view-noticeafter').html(data);

setTimeout(() => {
    $('html, body').animate({
        scrollTop: $('.view-noticeafter').offset().top - 120
    }, 600);
}, 400);

    //$('[data-toggle="tooltip"]').tooltip();
    initTooltips();

    if (data.trim().length > 0 && $('.view-noticeafter .row').length > 0) {
        $('#resultSearchBar').css('display', 'block');
    } else {
        $('#resultSearchBar').css('display', 'none');
    }

    $('#reraResultSearch').val('');
    filterReraResultCards();
}

    });
}

document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('reraResultSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterReraResultCards();
        });
    }
});
document.addEventListener("DOMContentLoaded", function () {
    const savedData = localStorage.getItem("rera_form_data");

    if (savedData) {
        const form = JSON.parse(savedData);
        $('#plot_or_khasra').val(form.plot_or_khasra);
        $('#name').val(form.name);
        $('#plot_no').val(form.plot_no);
        $('#khasra_no').val(form.khasra_no);
        $('#colony_name').val(form.colony_name);
        $('#area').val(form.area);
        $('#address').val(form.address);
        $('#rera_reg_no').val(form.rera_reg_no);
        $('#state_id').val(form.state_id);

        // Restore city after load
        selectcity(form.state_id, function () {
            $('#city_id').val(form.city_id).trigger('change');
        });

        // run auto search after restore
        setTimeout(() => {
            SearchReraNotice();
            localStorage.removeItem("rera_form_data");
        }, 800);
    }
});

document.addEventListener('DOMContentLoaded', function () {

    const btn = document.getElementById('reraSamplebtn');

    if (btn) {
        btn.addEventListener('click', function () {

            fetch("<?= base_url('welcome/sampleReportClick_rera') ?>", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    report_type: "Rera_Approved_SAMPLE"
                })
            }).catch(err => console.error(err));

        });
    }

});

</script>
<script>
const input = document.getElementById('name');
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

    fetch("<?= base_url('welcome/searchProjectName_r') ?>", {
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

a.onclick = function (e) {
    e.stopPropagation();
    input.value = item.project_name;
localStorage.setItem('rera_form_data', JSON.stringify({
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
<script>
window.addEventListener('beforeunload', function () {
    localStorage.removeItem('rera_form_data');
});
</script>

