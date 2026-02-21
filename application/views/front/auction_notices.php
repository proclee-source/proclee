<!DOCTYPE html>
<html lang="en">
<head>
  <!--<title>Upcoming Property Auctions in MP | Verified Auction Notices – Proclee</title>-->
  <!--<meta name="description" content="Get notified about upcoming real estate auctions including bank and government property sales. Verified auction listings.">-->
  <meta name="robots" content="index, follow">
  <meta property="og:title" content="Property Auction Notices – Verified Bank & Govt Auctions">
  <meta property="og:description" content="View all current and upcoming property auctions across MP. Trusted source for auction buyers.">
  <meta property="og:url" content="https://proclee.com/auction-notice">
  <meta property="og:type" content="website">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="MP Property Auctions – Verified Bank & Govt Listings">
  <meta name="twitter:description" content="Check out verified auction notices from banks and government authorities. Buy properties legally and affordably.">
  <style>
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
    #mymodal_auction {
      opacity: 1;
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
    #noticeResultSearch {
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
    #noticeResultSearch:focus {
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
    /* From Uiverse.io by OliverZeros */ 
button {
  all: unset;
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


.live-auction-link1 {
    display: inline-block;
    padding: 8px 18px;
    border-radius: 999px;           
    text-decoration: none;
    color: #0d6efd;
    transition: all 0.3s ease;
    margin-left:23px;
}

.live-auction-link1:hover {
    background-color: #0a475f;     
    color: #d9ecff;
    box-shadow: 0 2px 6px rgba(13,110,253,0.25);
}

   
.search-box{
    border: 1px solid #dcdcdc;
    background: #EAF8FF;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 1px;
}

.search-box .or-text{
    text-align: center;
    font-weight: 600;
    margin: 12px 0;
    color: #aa9b9bff;
}

  </style>
</head>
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
    <h1 style="text-align:center">Auction Notice</h1>
    <div id="main">
      <div class="content">
        <ul class="breadcrumb comman">
          <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
          <li><a href="<?= base_url('legal') ?>">Legal</a></li>
          <li><a href="<?= current_url() ?>">Auction Notice</a></li>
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
    <div class="auction-box">
      <h2>Auction Property Verification – Check Auction Notices for Any Property in Seconds</h2>
      <div class="auction-features">
        <div class="auction-feature">
          <h4>1. Check if the Property is Under Auction</h4>
          <p>Proclee.com lets you instantly verify whether any property has ever been listed for auction by a bank, NBFC, housing finance company or government authority in the last six years. You get clear, accurate information before making any decision.</p>
        </div>
        <div class="auction-feature">
          <h4>2. Access Verified Auction Notices & Documents</h4>
          <p>All auction notices are collected from trusted public sources, including newspapers and official disclosures.</p>
          <p>You can view dates, borrower names, bank names, reserve prices and full PDF/image copies. This helps you make informed decisions with complete transparency.</p>
        </div>
        <div class="auction-feature">
          <h4>3. Protect Yourself from Risky Transactions</h4>
          <p>Auction-listed properties may carry unpaid loans, disputes or repossession history. Our verification helps you avoid such risks and protects your investment.</p>
          <p>Know the true financial background of the property before you buy.</p>
        </div>
      </div>
    </div>
    <div class="row ">
      <div class="col-lg-7">
        <div class="row">
          <?php if (!empty($usp_data)) {
            foreach ($usp_data as $item) { 
              $category_id = 4;
              $is_unlocked = false;
              if ($this->session->userdata('userLoginID')) {
                $is_unlocked = $this->Mainmodel->gettablerow('tbl_service_payment', [
                  'user_id' => $this->session->userdata('userLoginID'),
                  'category_id' => $category_id,
                  'payment_status' => 1,
                  'status' => 1
                ]);
              }
          ?>
            <div id="blur-content-style="<?= $is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : '' ?>">
              <div class="icon-text">
                <div class="icon-box">
                  <img src=<?= base_url() . "allimgs/legalServices/services/" . $item->img ?> class="img-fluid" alt="<?= $item->title ?>" height="40" width="40">
                </div>
                <div class="text">
                  <h4><?= $item->title ?></h4>
                  <p><?= $item->description ?></p>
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
              foreach ($testimonial as $testi) { ?>
                <li>
                  <div class="wrapper">
                    <div class="img-box">
                      <img src=<?= base_url() . "allimgs/legalServices/testimonial/" . $testi->img ?> class="img-fluid" alt="<?= $testi->title ?>" height="80" width="80">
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

        <!--<div class="top" style="display: flex; justify-content: space-around; align-items: center;">
          <div class="heading text-center mb-4" style="
    margin-top: 40px;
">
            <h2>Search Auction Notice</h2>
            <p>Fill up the basic property details as mentioned below</p>

        </div>-->
        <!-- From Uiverse.io by OliverZeros --> 
        <!-- <a href="<?//= base_url('welcome/live_auctions') ?>">
<button  class="button button-item" >
  <span class="button-bg">
    <span class="button-bg-layers">
      <span class="button-bg-layer button-bg-layer-1 -purple"></span>
      <span class="button-bg-layer button-bg-layer-2 -turquoise"></span>
      <span class="button-bg-layer button-bg-layer-3 -yellow"></span>
    </span>
  </span>
  <span class="button-inner">
    <span class="button-inner-static" >Click Here to view Live Auctions</span>
    <span class="button-inner-hover">Click Here to view Live Auctions</span>
  </span>
</button>
</a>
</div>-->

 <!--<div class="col-12 text-center mb-4" style="margin-top:40px;">
    <a href="<?//= base_url('welcome/live_auctions') ?>" class="d-inline-block">
        <button class="button button-item">
            <span class="button-bg">
                <span class="button-bg-layers">
                    <span class="button-bg-layer button-bg-layer-1 -purple"></span>
                    <span class="button-bg-layer button-bg-layer-2 -turquoise"></span>
                    <span class="button-bg-layer button-bg-layer-3 -yellow"></span>
                </span>
            </span>
            <span class="button-inner">
                <span class="button-inner-static">Click Here to view Live Auctions</span>
                <span class="button-inner-hover">Click Here to view Live Auctions</span>
            </span>
        </button>
    </a>
</div>

<div class="col-12 text-center mb-4">
    <h2 style="margin-left: 16px;">Search Auction Notice</h2>
  <p style="font-size:20px;margin-left: 24px;">Search auction notices using property details, borrower name, or bank name</p>
  </div>-->

  
<div class="col-12 mb-4">
    <div class="row align-items-center">
        <!-- LEFT -->
        <div class="col-6"> <h2 style="margin-right: 94px;">Search Auction Notice</h2> </div>
        <!-- RIGHT -->
        <div class="col-6 text-end">
      <h2>
    <a href="<?= base_url('welcome/live_auctions') ?>" class="live-auction-link1"> View Live Auctions →</a>
</h2>
        </div>
    </div>
    <!-- PARAGRAPH BELOW BOTH -->
<p style="font-size:20px;"> Search auction notices using property details, borrower name, or bank name</p>
  </div>


        <div class="formsection m-auto">
          <?= csrftoken() ?>
          <input type="hidden" name="categoryname" id="cat" value="">
          <div class="row"><div class="search-box">

              <!--<div class="col-lg-12 mt-3">
  <h5 style="display:inline;">Want to search live auctions ?</h5>
  <a class="live-auction-btn" style="margin-left: 30px;" href="<?//= base_url('welcome/live_auctions') ?>"> Click here</a>
</div>-->
<div class="col-12"><b style="color:#16A;">Search using any ONE of the following</b></div>
             <div class="col-lg-12 mt-2">
              <div class="form-group mb-3">
                <label for="plot_no"><b>Plot No Or Khasra No.</b></label>
                <div class="pos-rel">
                  <input type="text" class="form-control" placeholder="Plot/Flat/Shop/Office or Khasra no." name="plot_or_khasra" id="plot_or_khasra">
                  <span class="text-danger invalid"></span>
                  <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="top" title="Plot-1,Plot-MIG-100,Flat-G-100,Shop-SF-100,Office-F-10 (No Space, Comma treated as Separator)"></i>
                </div>
              </div>
            </div>

           <!-- <div class="col-lg-12 mt-3">
              <div class="form-group mb-3">
                <label for="plot_no"><b>Plot/Flat/Shop/Office No.</b> (Eg. Plot-1, Plot-MIG-100)</label>
                <div class="pos-rel">
                  <input type="text" class="form-control" placeholder="Plot / Flat / Shop / Office No. (Eg. Plot-1)" name="plot_no" id="plot_no">
                  <span class="text-danger invalid"></span>
                  <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="top" title="Plot-1,Plot-MIG-100,Flat-G-100,Shop-SF-100,Office-F-10 (No Space, Comma treated as Separator)"></i>
                </div>
              </div>
            </div>-->
            <!--<div class="col-lg-12 text-center mb-2">-->
              <!--<label><b>Or</b></label>-->
            <!--</div>
            <div class="col-lg-12">
              <div class="form-group mb-3">
                <label for="khasra_no"><b>Khasra No.</b> (Eg. 100/1, 62/2)</label>
                <div class="pos-rel">
                  <input type="text" class="form-control" placeholder="Khasra No." name="khasra_no" id="khasra_no">
                  <span class="text-danger invalid"></span>
                  <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="top" title="1/100,60/2 (No Space, Comma treated as Separator)"></i>
                </div>
              </div>
            </div>
            <div class="col-lg-12 text-center mb-2">-->
              <!--<label><b>Or</b></label>-->
            <!--</div>-->

            <div class="col-lg-12">
              <div class="form-group mb-3">
                <input type="text" class="form-control" name="name" id="borrower_name" placeholder="Borrower Name">
                <span class="text-danger invalid"></span>
                <span class="text-danger invalid_plot_no_or_khasra_no_borrower_name"></span>
              </div>
            </div>

              <div class="col-lg-12">
              <div class="form-group mb-3">
                 <label for="plot_no"><b>Colony Name / Area / Locality</b> </label>
                <input type="text" class="form-control" name="colony_name" id="colony_name" placeholder="Enter Colony Name / Area / Locality">
              </div>
            </div>

           <div class="d-flex align-items-center justify-content-between mb-2">
    <label><b>Advanced Filters</b></label>
    <i id="toggleExtraFields"
       class="bi bi-plus-circle"
       style="cursor:pointer; font-size:20px;"></i>
</div>

<div id="extraFields" style="display:none;">

    <div class="row">
        <div class="col-lg-12">
            <div class="form-group mb-3">
                <select class="form-select" name="bank_name" id="bank_name">
                    <option value="">Bank/FII Name</option>
                    <?php if (!empty($bank)) {
                        foreach ($bank as $value) { ?>
                            <option value="<?= $value->bank_name ?>">
                                <?= $value->bank_name ?>
                            </option>
                    <?php } } ?>
                </select>
                <span class="text-danger invalid"></span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group mb-3">
                  <input type="text" class="form-control datepicker" name="from_date" id="from_date" placeholder="Date of Notice (From)">
            </div>
        </div>

        <div class="col-lg-6">
            <div class="form-group mb-3">
               <input type="text" class="form-control datepicker" name="to_date" id="to_date" placeholder="Date of Notice (To)">
            </div>
        </div>
    </div>

</div>

           <!-- <div class="col-lg-12">
              <div class="form-group mb-3">
                <select class="form-select" name="bank_name" id="bank_name" required>
                  <option value="">Bank/FII Name</option>
                  <?php /*if (!empty($bank)) {
                    foreach ($bank as $value) { ?>
                      <option value="<?= $value->bank_name ?>"><?= $value->bank_name ?></option>
                  <?php } } */?>
                </select>
                <span class="text-danger invalid"></span>
              </div>
            </div>
          </div>
            <div class="col-lg-6">
              <div class="form-group mb-3">
                <input type="text" class="form-control datepicker" name="from_date" id="from_date" placeholder="Date of Notice (From)">
              </div>
            </div>
            <div class="col-lg-6">
              <div class="form-group mb-3">
                <input type="text" class="form-control datepicker" name="to_date" id="to_date" placeholder="Date of Notice (To)">
              </div>
            </div>-->
   
            <!--<div class="col-lg-6">
              <div class="form-group mb-3">
                <input type="text" class="form-control" name="town" id="area" placeholder="Area / Locality / Town">
              </div>
            </div>-->
            <!--<div class="col-lg-6">-->
            <!--  <div class="form-group mb-3">-->
            <!--    <input type="text" class="form-control" name="tehsil" id="tehsil" placeholder="Tehsil">-->
            <!--  </div>-->
            <!--</div>-->
            <div class="row">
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
</div></div>
        </div>
            <!--<div class="col-lg-12">
              <div class="form-group mb-3">
                <textarea class="form-control" name="address" id="address" placeholder="Address"></textarea>
              </div>
            </div>-->
 <div class="col-lg-12  text-center"> <span style="font-size:13px;"><b>✔ Verified Government & Newspaper Records &nbsp;✔ Used by Buyers, Advocates & Banks
&nbsp;✔ Instant PDF | Email & SMS Delivery</b></span></div>

      <!-- <div class="col-lg-12 d-sm-flex justify-content-center">-->
        <div class="col-lg-12 text-center mb-3 action-wrapper mt-1" >
              <!-- <p> 👉 Click here to download sample -->
  <a class="live-auction-btn" id="auctionSampleBtn" href="<?= base_url('/assets/sample_reports/auction_Sample_certificate.pdf') ?>" target="_blank" title="Download Sample Property Verification Report">
    <span class="la-icon">⬇</span>View Sample Property Auction Notice Verification report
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
            <div class="col-lg-12 text-center mb-3" style="max-width: 760px;">
              <button style="margin-left: 23px;" class="btn btn-primary" id="submit_btn" onclick="SearchAuctionNotice()">Search</button>


              <span id="loadingGif" style="display:none;">
                <img src="<?= base_url() ?>assets/images/85891-search.gif" style="width: 96px; height: 90px; padding: 5px 0px 0px 0px;">
              </span>
            </div>
            <div class="search-bar-container mt-3" id="resultSearchBar" style=" width: 250px; height: 180px;
    margin-top: 5rem !important;">
              <div class="search-bar">
                <h4>Search your property from below results</h4>
                <textarea id="noticeResultSearch" class="form-control" placeholder="Enter plot no/khasra no/borrower name/colony/town or address.." style="height: 60px; font-size: 13px; padding: 8px; resize: none;"></textarea>
                <div id="resultCount" class="mt-2"></div>
              </div>
            </div>
            <div class="view-noticeafter mt-4" style="margin-top: 3.5rem !important; margin-left: 20px;"></div>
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

<!------payment gateway loader html--->
<div id="paymentLoader" style="display:none;position: fixed;top:0; left:0;width:100%; height:100%;background: rgba(255,255,255,0.75);
  z-index: 99999;justify-content: center;align-items: center;">
  <div style="text-align:center;">
    <div class="spinner-border text-primary" role="status" style="width:3rem;height:3rem;"></div>
    <p style="margin-top:12px;font-weight:600;">Please wait... Opening payment gateway</p>
  </div>
</div>



<?php $this->load->view('front/footer'); ?>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
$(document).on('click', '.view-auction-btn', function(e) {
  e.preventDefault();
  var nid = $('#nid').val();  
  var auctionId = $(this).data('id');
  var detailType = $(this).data('type');
  $.ajax({
    url: "<?= base_url('Welcome/viewauction') ?>",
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

 function showPaymentLoader() {
  $("#paymentLoader").css("display", "flex");
}

function hidePaymentLoader() {
  $("#paymentLoader").hide();
}

var currentAuctionId = null;

$(document).on('click', '.center-text', function (e) {
    e.preventDefault();
    showPaymentLoader();

   var auctionId = $(this).data('id');
    var isArchive = $(this).data('archive');

    //  Auto unlock for archive
    if(isArchive == 1){
        autoUnlockAuction(auctionId);
        return;
    }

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
            category_id: 4, // 4 for auction notice
            [csrfTokenName]: csrfHash
        },
        success: function(response) {
            if (response.status === 'success') {
                  hidePaymentLoader();
                Swal.fire('Unlocked!', 'You have used ' + response.used + ' out of ' + response.limit + ' free unlocks.', 'success');
                // Unblur the content
                $('.blur-content-' + auctionId).css({
                    filter: 'none',
                    pointerEvents: 'auto',
                    userSelect: 'auto'
                });
                $('.center-text[data-id="' + auctionId + '"]').remove();
                // Insert into tbl_paid_data_auction
                $.ajax({
                    url: '<?= base_url('Welcome/save_paid_data_auction') ?>',
                    type: 'POST',
                    data: {
                        auction_id: auctionId,
                        user_id: '<?= $this->session->userdata('userLoginID') ?>',
                        payment_status: 1,
                        status: 1,
                        [csrfTokenName]: csrfHash
                    },
                    success: function() {
                        console.log('Saved to tbl_paid_data_auction');
                    },
                    error: function() {
                        console.log('Failed to save to tbl_paid_data_auction');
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
            hidePaymentLoader();
            alert('Error checking free payment limit. Please try again.');
        }
    });
});

function autoUnlockAuction(auctionId){
    $.post("<?= base_url('LiveAuctionSubscriptionController/use_unlock') ?>", {
        auction_id: auctionId,
        archive_unlock: 1
    }, function(response){

        // remove blur
      $('.blur-content-' + auctionId + ', .blurred-content-' + auctionId)

            .css({ filter:'none', pointerEvents:'auto', userSelect:'auto' });

        // remove unlock button
        $('.center-text[data-id="'+auctionId+'"]').remove();

        Swal.fire('Unlocked!', 'Unlocked using Archive Access from Subscription.', 'success');
    }, 'json');
}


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
            category_id: 4, // 4 for auction notice
            [csrfTokenName]: csrfHash
        },
        dataType: 'json',
        success: function (order) {
           // hidePaymentLoader();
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
                description: "Payment for Auction Notice Report",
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
                                category_id: 4 // 4 for auction notice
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
/*$('.blur-content-' + currentAuctionId + ', .blurred-content-' + currentAuctionId).css({
    filter: 'none',
    pointerEvents: 'auto',
    userSelect: 'auto'
});

$('.center-text[data-id="' + currentAuctionId + '"]').remove();*/
                        $('.blur-content-' + currentAuctionId + ', .blurred-content-' + currentAuctionId)
                            .removeClass('blur')
                            .css({
                                filter: 'none',
                                pointerEvents: 'auto',
                                userSelect: 'auto' });

                              $('.unlock-wrapper[data-id="' + currentAuctionId + '"]').remove();

                                // Save to tbl_paid_data_auction
                                $.ajax({
                                    url: '<?= base_url('Welcome/save_paid_data_auction') ?>',
                                    type: 'POST',
                                    data: {
                                        auction_id: currentAuctionId,
                                        user_id: '<?= $this->session->userdata('userLoginID') ?>',
                                        payment_status: 1,
                                        status: 1,
                                        [csrfTokenName]: csrfHash
                                    },
                                    success: function() {
                                        console.log('Saved to tbl_paid_data_auction');
                                    },
                                    error: function() {
                                        console.log('Failed to save to tbl_paid_data_auction');
                                    }
                                });
                                // Show success message
                                //showAlert('Success', 'Thank you for choosing Proclee.com! Your auction notice data is now unlocked. For quick help, reach us anytime at info@proclee.com', 'success');
showAlert('Success', 'Thank you for choosing Proclee.com!<br>Auction notice details for your selected property are now unlocked<br>You can now review the details and click “Generate Report” to create the full auction notice verification report.', 'success');

                            } else {
                                // Unblur the content
                                $('.blur-content-' + currentAuctionId).css({
                                    filter: 'none',
                                    pointerEvents: 'auto',
                                    userSelect: 'auto'
                                });
                                $('.center-text[data-id="' + currentAuctionId + '"]').remove();
                                // Save to tbl_paid_data_auction
                                $.ajax({
                                    url: '<?= base_url('Welcome/save_paid_data_auction') ?>',
                                    type: 'POST',
                                    data: {
                                        auction_id: currentAuctionId,
                                        user_id: '<?= $this->session->userdata('userLoginID') ?>',
                                        payment_status: 1,
                                        status: 1,
                                        [csrfTokenName]: csrfHash
                                    },
                                    success: function() {
                                        console.log('Saved to tbl_paid_data_auction');
                                    },
                                    error: function() {
                                        console.log('Failed to save to tbl_paid_data_auction');
                                    }
                                });
                                // Show success message
                               // showAlert('Success', 'Thank you for choosing Proclee.com! Your auction notice data is now unlocked. For quick help, reach us anytime at info@proclee.com', 'success');
                    showAlert('Success', 'Thank you for choosing Proclee.com!Auction notice details for your selected property are now unlocked<br>You can now review the details and click “Generate Report” to create the full auction notice verification report.', 'success');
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
                      hidePaymentLoader();
                      console.log('[Razorpay] Payment modal dismissed');
                    }
                }
            };

            var rzp = new Razorpay(options);
            rzp.on('payment.failed', function () {
});

rzp.on('modal.closed', function () {
  hidePaymentLoader();  // when user closes Razorpay popup manually
});
            rzp.open();
              hidePaymentLoader();
        },
        error: function (xhr, status, error) {
          hidePaymentLoader();
            showAlert('Error', 'Error creating order. Please try again later.', 'error');
        }
    });
}

function showAlert(title, message, type) {
  Swal.fire({
    icon: type,
    title: title,
    text: message,
    //confirmButtonText: 'OK' 
    confirmButtonText: 'Continue'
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
$(document).ready(function () {
  //$('#bank_name').select2();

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

            // Just select the value normally � this preserves the Select2 UI
            $('#city_id').val(optionValue).trigger('change').select2('close');
          }
        }, 150);
      });
    }, 100);
  });


// Function to load cities based on selected state
function selectcity(stateId, callback) {
  if (!stateId) return;
  $.ajax({
    url: "<?= base_url('welcome/city') ?>",
    type: "GET",
    data: { state_id: stateId },
    success: function (data) {
      $('#city_id').html(data);
      $('#city_id').select2({
        placeholder: "Select City",
        allowClear: true,
        width: '100%'
      });

      if (callback) callback(); // <-- perfect here

      if ($('#city_id option').length === 2) {
        $('#city_id').val($('#city_id option:last').val()).trigger('change');
      }
    }
  });

}

function SearchAuctionNotice() {
  $('.invalid').html('');
  <!--if ($('#plot_no').val() === '' && $('#khasra_no').val() === '' && $('#borrower_name').val() === '') {-->
  <!--  $('.invalid_plot_no_or_khasra_no_borrower_name').html('Either Plot No. or Khasra No. or Borrower Name field is required.');-->
  <!--  return false;-->
  <!--}-->

  $('.invalid_plot_no_or_khasra_no_borrower_name').html('');
  if ($('#city_id').val() == '') {
    $('#city_id').siblings('.invalid').html('City field is required.');
    return false;
  }

  var plot_or_khasra = $('#plot_or_khasra').val();
  var brrow_name = $('#borrower_name').val();
  var bank = $('#bank_name').val();
  var state = $('#state_id').val();
  var city = $('#city_id').val();
  var f_date = $('#from_date').val();
  var to_date = $('#to_date').val();
  var plot_no = $('#plot_no').val();
  var khasra_no = $('#khasra_no').val();
  var colony_name = $('#colony_name').val();
  var area = $('#area').val();
  var address = $('#address').val();
  var tehsil = $('#tehsil').val();
  var word = $('input[name="word"]:checked').val();
  $("#submit_btn").prop("disabled", true);
  $("#loadingGif").show();
  $.ajax({
    url: '<?= base_url('welcome/search_auction') ?>',
    type: 'GET',
    data: {
      plot_or_khasra: plot_or_khasra,
      b_name: brrow_name,
      bank_name: bank,
      state_id: state,
      city_id: city,
      from_date: f_date,
      to_date: to_date,
      plot_no: plot_no,
      khasra_no: khasra_no,
      colony_name: colony_name,
      area: area,
      address: address,
      tehsil: tehsil,
      word_type: word,
    },
   success: function(data) {
    $("#submit_btn").prop("disabled", false);
    $("#loadingGif").hide();

    let jsonResponse = null;
    try {
        jsonResponse = JSON.parse(data);
    } catch (e) {
        jsonResponse = null;
    }

   if (jsonResponse && jsonResponse.status === "login_required") {

    // Save search form values before redirecting to login
    const formData = {
        plot_or_khasra: $('#plot_or_khasra').val(),
        b_name: $('#borrower_name').val(),
        bank_name: $('#bank_name').val(),
        state_id: $('#state_id').val(),
        city_id: $('#city_id').val(),
        from_date: $('#from_date').val(),
        to_date: $('#to_date').val(),
        plot_no: $('#plot_no').val(),
        khasra_no: $('#khasra_no').val(),
        colony_name: $('#colony_name').val(),
        area: $('#area').val(),
        address: $('#address').val(),
        tehsil: $('#tehsil').val(),
    };

    localStorage.setItem('auction_form_data', JSON.stringify(formData));

    window.location.href = "<?= base_url('user-login') ?>";
    return;
}

    $('.view-noticeafter').html(data);
    $('html, body').animate({
    scrollTop: $('.view-noticeafter').offset().top - 120
}, 300);

    $('[data-toggle="tooltip"]').tooltip();

    if (data.trim().length > 0 && $('.view-noticeafter .row').length > 0) {
        $('#resultSearchBar').css('display', 'block');
    } else {
        $('#resultSearchBar').css('display', 'none');
    }

    $('#noticeResultSearch').val('');
    filterNoticeResultCards();
}

  });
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

function viewnotice(id, detailtype) {
  $.ajax({
    url: '<?= base_url('welcome/viewauction') ?>',
    type: 'GET',
    data: { id: id, detailtype: detailtype },
    success: function (data) {
      $('#viewnotice .modal-body').html(data);
      var myModal = new bootstrap.Modal(document.getElementById('viewnotice'), { keyboard: false });
      myModal.show();
    }
  });
}

function viewfullimg(id) {
  $.ajax({
    url: '<?= base_url('welcome/viewimg') ?>',
    type: 'GET',
    data: { id: id },
    success: function (data) {
      $('#viewnotice .modal-body').html(data);
      var myModal = new bootstrap.Modal(document.getElementById('viewnotice'), { keyboard: false });
      myModal.show();
    }
  });
}

function showform() {
  $('#mymodal_advocate').click(function() {
    alert("hiii");
  });
}

function closeModal() {
  $('#viewnotice').modal('hide');
}

$(function () {
  $('[data-toggle="tooltip"]').tooltip();
});

selectcity($('#state_id').val());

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
  function removeAllBlur() {
    var modal = document.getElementById('viewnotice');
    if (modal) {
      modal.querySelectorAll('*').forEach(function(el) {
        if (el.style.filter && el.style.filter.includes('blur')) el.style.filter = '';
        if (el.classList.contains('blur')) el.classList.remove('blur');
        el.style.pointerEvents = '';
        el.style.userSelect = '';
      });
    }
    document.querySelectorAll('[class^="blur-content-"], [class^="blurred-"], [class^="blurred-content-"],[class^="btn btn-primary generate-auction-certificate-btn blur-content-"]').forEach(function(el) {
      el.style.filter = '';
      el.style.pointerEvents = '';
      el.style.userSelect = '';
      el.classList.remove('blur');
    });
    document.querySelectorAll('.center-text').forEach(function(el) {
      el.style.pointerEvents = 'none';
      el.style.userSelect = 'none';
      el.style.cursor = 'not-allowed';
      el.style.opacity = '0.8';
    });
  }
  if (allowedEmail.includes(userEmail)) {
    removeAllBlur();
    var observer = new MutationObserver(function() {
      removeAllBlur();
    });
    observer.observe(document.body, { childList: true, subtree: true });
    $(document).on('shown.bs.modal', '#viewnotice', function() {
      setTimeout(removeAllBlur, 100);
    });
  }
})();

$(document).on('click', '.generate-auction-certificate-btn', function() {
  var auctionId = $(this).data('id');
  var btn = $(this);
  var customerInput = {
    plot_no: $('#plot_no').val(),
    khasra_no: $('#khasra_no').val(),
    borrower_name: $('#borrower_name').val(),
    bank_name: $('#bank_name').val(),
    colony_name: $('#colony_name').val(),
    tehsil: $('#tehsil').val(),
    town: $('#area').val(),
    address: $('#address').val(),
    city_name: $('#city_id option:selected').text(),
    state_name: $('#state_id option:selected').text()
  };

  btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Generating...');

  $.ajax({
    url: "<?= base_url('welcome/generate_auction_certificate') ?>",
    type: "POST",
    data: {
      auction_id: auctionId,
      customer_input: customerInput
    },
    dataType: "json",
    success: function(response) {
      btn.prop('disabled', false).text('Generate Certificate');
      if (response.status === 'success') {
        // Open in same tab
        <!--window.open(response.download_url, '_blank');-->
        window.location.href = response.download_url;
      } else {
        alert(response.message || 'Could not generate certificate.');
      }
       //btn.replaceWith('<span style="font-size: 20px; color: #0A475F; font-weight: bold; padding: 14px 0px;">This report already generated. Please Check your Profile</span>');

    },

    error: function() {
      btn.prop('disabled', false).text('Generate Certificate');
      alert('Error generating certificate.');
    }
  });
});

// Load page for pagination
function loadPage(page) {
  var b_name = $('#borrower_name').val();
  var bank_name = $('#bank_name').val();
  var state_id = $('#state_id').val();
  var city_id = $('#city_id').val();
  var from_date = $('#from_date').val();
  var to_date = $('#to_date').val();
  var plot_no = $('#plot_no').val();
  var khasra_no = $('#khasra_no').val();
  var colony_name = $('#colony_name').val();
  var area = $('#area').val();
  var address = $('#address').val();
  var tehsil = $('#tehsil').val();
  var word_type = $('input[name="word"]:checked').val();
  var search_query = $('#noticeResultSearch').val().trim();

  $("#submit_btn").prop("disabled", true);
  $("#loadingGif").show();

  $.ajax({
    url: '<?= base_url('welcome/search_auction') ?>',
    type: 'GET',
    data: {
      b_name: b_name,
      bank_name: bank_name,
      state_id: state_id,
      city_id: city_id,
      from_date: from_date,
      to_date: to_date,
      plot_no: plot_no,
      khasra_no: khasra_no,
      colony_name: colony_name,
      area: area,
      address: address,
      tehsil: tehsil,
      word_type: word_type,
      page: page,
      search_query: search_query
    },
 success: function(data) {
    $("#submit_btn").prop("disabled", false);
    $("#loadingGif").hide();

    let jsonResponse = null;
    try {
        jsonResponse = JSON.parse(data);
    } catch (e) {
        jsonResponse = null;
    }

    if (jsonResponse && jsonResponse.status === "login_required") {
        window.location.href = "<?= base_url('user-login') ?>";
        return;
    }

    $('.view-noticeafter').html(data);
    $('[data-toggle="tooltip"]').tooltip();

    if (data.trim().length > 0 && $('.view-noticeafter .row:not(.mt-4)').length > 0) {
        $('#resultSearchBar').css('display', 'block');
    } else {
        $('#resultSearchBar').css('display', 'none');
    }
}
,
    error: function(xhr, status, error) {
      $("#submit_btn").prop("disabled", false);
      $("#loadingGif").hide();
      Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'Failed to fetch search results. Please try again.',
        //confirmButtonText: 'OK'
        confirmButtonText: 'Continue'
      });
    }
  });
}

// Updated filterNoticeResultCards to handle server-side search with pagination
function filterNoticeResultCards() {
  var input = document.getElementById('noticeResultSearch');
  if (!input) return;
  var filter = input.value.toLowerCase().trim();
  var container = document.querySelector('.view-noticeafter');
  if (!container) return;

  // If search query is empty, perform client-side filtering on current page
  if (!filter) {
    var cards = container.querySelectorAll('.row:not(.mt-4)'); // Exclude pagination row
    var visibleCount = 0;
    cards.forEach(function(card) {
      card.style.display = "";
      visibleCount++;
    });
/*var totalResults = $('.pagination').data('total-records');
var visibleCount = cards.length;

document.getElementById('resultCount').innerHTML =
`<small class="text-info">Showing ${visibleCount} of ${totalResults} results</small>`;
    return;*/
var visibleCount = cards.length;
var totalResults = $('.pagination').length
    ? $('.pagination').data('total-records')
    : visibleCount;

document.getElementById('resultCount').innerHTML =
`<small class="text-info">Showing ${visibleCount} of ${totalResults} results</small>`;
return;
  }

  // Perform server-side search
  var b_name = $('#borrower_name').val();
  var bank_name = $('#bank_name').val();
  var state_id = $('#state_id').val();
  var city_id = $('#city_id').val();
  var from_date = $('#from_date').val();
  var to_date = $('#to_date').val();
  var plot_no = $('#plot_no').val();
  var khasra_no = $('#khasra_no').val();
  var colony_name = $('#colony_name').val();
  var area = $('#area').val();
  var address = $('#address').val();
  var tehsil = $('#tehsil').val();
  var word_type = $('input[name="word"]:checked').val();

  $("#submit_btn").prop("disabled", true);
  $("#loadingGif").show();

  $.ajax({
    url: '<?= base_url('welcome/search_auction') ?>',
    type: 'GET',
    data: {
      b_name: b_name,
      bank_name: bank_name,
      state_id: state_id,
      city_id: city_id,
      from_date: from_date,
      to_date: to_date,
      plot_no: plot_no,
      khasra_no: khasra_no,
      colony_name: colony_name,
      area: area,
      address: address,
      tehsil: tehsil,
      word_type: word_type,
      page: 1, // Reset to first page for search
      search_query: filter
    },
  success: function(data) {
    $("#submit_btn").prop("disabled", false);
    $("#loadingGif").hide();

    let jsonResponse = null;
    try { jsonResponse = JSON.parse(data); } catch (e) { jsonResponse = null; }

    if (jsonResponse && jsonResponse.status === "login_required") {
        window.location.href = "<?= base_url('user-login') ?>";
        return;
    }

    $('.view-noticeafter').html(data);

      $('[data-toggle="tooltip"]').tooltip();
      if (data.trim().length > 0 && $('.view-noticeafter .row:not(.mt-4)').length > 0) {
        $('#resultSearchBar').css('display', 'block');
        // Update result count
        var cards = $('.view-noticeafter .row:not(.mt-4)');
        var totalResults = parseInt($('.pagination').data('total-records') || cards.length);
        var visibleCount = cards.length;
        document.getElementById('resultCount').innerHTML = `<small class="text-info">Showing ${visibleCount} of ${totalResults} results</small>`;
      } else {
        $('#resultSearchBar').css('display', 'none');
      }
      // Scroll to top of results
      $('html, body').animate({
        scrollTop: $('.view-noticeafter').offset().top
      }, 500);
    },
    error: function(xhr, status, error) {
      $("#submit_btn").prop("disabled", false);
      $("#loadingGif").hide();
      Swal.fire({
        icon: 'error',
        title: 'Error',
        text: 'Failed to fetch search results. Please try again.',
        //confirmButtonText: 'OK'
        onfirmButtonText: 'Continue'
      });
    }
  });
}

document.addEventListener('DOMContentLoaded', function() {
  var searchInput = document.getElementById('noticeResultSearch');
  if (searchInput) {
    searchInput.addEventListener('input', function() {
      filterNoticeResultCards();
    });
  }
});


// AUTO RESTORE SEARCH AFTER LOGIN
document.addEventListener("DOMContentLoaded", function () {
    const savedData = localStorage.getItem("auction_form_data");

    if (savedData) {
        const form = JSON.parse(savedData);

        $('#borrower_name').val(form.b_name);
        $('#bank_name').val(form.bank_name).trigger('change');
       $('#state_id').val(form.state_id);

// Load city and apply AFTER ajax completes
selectcity(form.state_id, function() {
    $('#city_id').val(form.city_id).trigger('change');
});


        $('#from_date').val(form.from_date);
        $('#to_date').val(form.to_date);
        $('#plot_no').val(form.plot_no);
        $('#khasra_no').val(form.khasra_no);
        $('#colony_name').val(form.colony_name);
        $('#area').val(form.area);
        $('#address').val(form.address);
        $('#tehsil').val(form.tehsil);

setTimeout(() => {
    SearchAuctionNotice();
    localStorage.removeItem("auction_form_data");
}, 800);

    }
});

document.addEventListener('DOMContentLoaded', function () {

    const btn = document.getElementById('auctionSampleBtn');

    if (btn) {
        btn.addEventListener('click', function () {

            fetch("<?= base_url('welcome/sampleReportClick_a') ?>", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    report_type: "Auction_SAMPLE"
                })
            }).catch(err => console.error(err));

        });
    }

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const toggle = document.getElementById('toggleExtraFields');
    const box    = document.getElementById('extraFields');

    let select2Init = false;   // 🔥 important

    toggle.addEventListener('click', function () {

        if (box.style.display === 'none') {

            box.style.display = 'block';
            toggle.classList.remove('bi-plus-circle');
            toggle.classList.add('bi-dash-circle');

            // ✅ init select2 ONLY once & ONLY when visible
            if (!select2Init) {
                $('#bank_name').select2({
                    width: '100%',
                    placeholder: 'Bank/FII Name'
                });
                select2Init = true;
            }

        } else {

            box.style.display = 'none';
            toggle.classList.remove('bi-dash-circle');
            toggle.classList.add('bi-plus-circle');

            // optional reset
            // $('#bank_name').val(null).trigger('change');
        }

    });

});
</script>

