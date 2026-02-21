
    <style type="text/css">
    section.search_notice {
        padding-top: 60px;
    }

    @media(max-width: 991px) {
        section.search_notice {
            padding-top: 100px;
        }
    }

    @media (min-width: 992px) {

        .modal-lg,
        .modal-xl {
            max-width: 75% !important;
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

    .sticky-search-bar-container {
        position: sticky !important;
        top: 100px;
        z-index: 1000;
        background-color: #0A475F;
        padding: 20px;
        border-radius: 20px;
        box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
        margin-left: -1035px;
        width: 250px;
        height: 180px;
        margin-top: 5rem !important;
        display: none;
    }

       .search-bar h4 {
        font-size: 1.2rem;
        margin-bottom: 15px;
        color: #fff;
        font-weight: 600;
        text-align: left;
    }

    .sticky-search-bar-container h4 {
        font-size: 1.2rem;
        margin-bottom: 15px;
        color: #fff;
        font-weight: 600;
        text-align: left;
    }

    .search-bar-container{
    display:none;
    position: sticky;
    top: 120px;
    z-index: 1000;
    background-color: #0A475F;
    padding: 20px;
    border-radius: 20px;
    width: 250px;
    height: auto;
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

    @media (max-width: 991px) {
        .sticky-search-bar-container {
            position: static;
            width: 100%;
            margin-left: 0;
            border-radius: 0;
            box-shadow: none;
            border-bottom: 1px solid #ddd;
        }
    }

.view-noticeafter{
    width: 100%;
    margin-left: 0 !important;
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
    .banner_section h1 {
    text-align: center;
    margin-top: 0 !important;
    margin-bottom: 15px !important;
    /* font-size: 32px; */
    font-weight: 600;
}

.page-subtitle {
    font-size: 17px;
    color: #4a5568;
    line-height: 1.7;
   /* text-align: center;
    max-width: 900px;*/
    margin: 15px auto 30px auto;
}
    /* Search Bar Container */
 .result-wrapper{
    display: flex;
    gap: 30px;
    align-items: flex-start;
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

.search-animate{
  display:inline-block;
  font-size:16px;
  margin-right:6px;
  animation: zoom 0.9s ease-in-out infinite;
}

@keyframes zoom{
  0%,100% { transform: scale(1); }
  50%     { transform: scale(1.25); }
}

    </style>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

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
        <h1><?= $singledata->title ?></h1>

    <?php if ($singledata->title == "Property Dispute Notice") { ?>
    
                <p class="page-subtitle">
A hidden dispute can delay registration or block a deal. With <strong>property dispute check online</strong> through Proclee, you can instantly see if a property has ongoing litigation or legal restrictions. If an issue appears, you can request clarity from the seller or avoid payment, reducing financial risk and improving decision-making.</p>
    <?php } elseif ($singledata->title == "Property Purchase Notice") { ?>

                <p class="page-subtitle">
                    Checking public notices is an essential part of <strong>due diligence property purchase,</strong> especially when dealing with resale properties, inherited land, disputed assets or unclear ownership.
Many buyers skip this verification and later face registration delays, legal objections or financial loss. With Proclee, you can instantly check whether a property has been declared for sale, mortgage, dispute, inheritance, attachment or possession. Instead of searching multiple newspapers manually or trusting verbal information, you get verified records in one place. This simple step protects your investment, reduces legal risk and ensures a transparent, confident property purchase.

</p>
<?php } elseif ($singledata->title == "Possession Notice") { ?>

<p class="page-subtitle">
A <strong>Legal Possession Notice</strong> is issued when a bank or financial authority takes control of a property due to loan defaults or unpaid dues. Many buyers are not aware of these notices and sometimes enter into deals that later get rejected during registration or cause legal trouble. With Proclee, you can easily verify whether a property has a possession notice before you sign an agreement or pay an advance. You don’t have to check multiple websites, visit departments, or search through old records. We collect verified notices from reliable sources and present them in a clear, simple format.
If a property you plan to buy has an active possession notice, it is safer to pause, ask the seller for clarity, or avoid the deal completely. Early verification protects your money and gives you peace of mind during purchase.
</p>

<?php } elseif ($singledata->title == "Property Mortgage Notice") { ?>
<p class="page-subtitle">
    Property Mortgage Notice is a public record indicating that certain property has been pledged to a bank or any other financial institution in respect of loan availed from the same. Most of the buyers do not verify the mortgage status before their purchase. This may result in legal or registration problems afterwards. If a property is already mortgaged, it cannot be transferred or sold freely unless the loan is cleared and proper permissions are obtained.
It is always safer to verify whether a Property Mortgage Notice exists before finalizing a deal. This helps you understand the financial liabilities on the property and saves you from future disputes. On <a href="https://www.proclee.com/">Proclee.com,</a> buyers can easily search and confirm mortgage notices online without running to different departments. It provides clarity of vision with great convenience and ensures moving forward with a safe and crystal-clear real estate transaction.
</p>

<?php } ?>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= base_url('legal') ?>">Legal</a></li>
                    <li><a href="<?= base_url('legal/publicnotice') ?>">Public Notice in Newspapers</a></li>
                    <li><a href="<?= current_url() ?>"><?= $singledata->title ?></a></li>
                </ul>
            </div>
        </div>
    </div>
</section>
<section class="search_notice" id="<?= $singledata->d_id ?>">
    <div class="container">
        <div class="auction-box">
            <h2>Public Notice Verification – How You Benefit with Proclee.com</h2>

           <!-- <p>A <b>Legal Possession Notice</b> is issued when a bank or financial authority takes control of a property due to loan defaults or unpaid dues. Many buyers are not aware of these notices and sometimes enter into deals that later get rejected during registration or cause legal trouble. With Proclee, you can easily verify whether a property has a possession notice before you sign an agreement or pay an advance. You don’t have to check multiple websites, visit departments, or search through old records. We collect verified notices from reliable sources and present them in a clear, simple format.
<br>If a property you plan to buy has an active possession notice, it is safer to pause, ask the seller for clarity, or avoid the deal completely. Early verification protects your money and gives you peace of mind during purchase
</p>-->

            <div class="auction-features">
                <div class="auction-feature">
                    <h4>1. Check if the Property is in Any Public Notice</h4>
                    <p>Proclee.com scans thousands of newspapers to identify if your property has been mentioned in any
                        legal notice, auction notice, loan default, possession notice, or objection claim.</p>
                    <p>Instantly alerts you to hidden legal or ownership risks.</p>
                </div>
                <div class="auction-feature">
                    <h4>2. Access Scanned Public Notices in One Click</h4>
                    <p>Get access to the actual scanned copy of public notices linked to the property — including bank
                        auctions, legal disputes, will objections, and more.</p>
                    <p>Real documents. No assumptions. Total clarity.</p>
                </div>
                <div class="auction-feature">
                    <h4>3. Avoid High-Risk Transactions & Future Disputes</h4>
                    <p>Ignoring public notices can lead to legal entanglements, loss of money, or loss of possession.
                        Proclee.com helps you avoid these costly mistakes by verifying all public disclosures before you
                        buy.</p>
                    <p>Buy smart. Stay legally secure.</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4">
                <h2>Notice Type</h2>
                <ul class="noticeype">
                    <?php if (!empty($noticetype)) { 
            foreach ($noticetype as $value) {
                $slug = url_title($value->title, 'dash', true);
                $current_slug = url_title($singledata->title, 'dash', true);
        ?>
                    <li class="<?= ($current_slug == $slug) ? 'active' : '' ?>">
                        <a href="<?= base_url('notice/'.$slug) ?>"><?= $value->title ?></a>
                    </li>
                    <?php } } ?>
                </ul>
            </div>
            <div class="col-lg-8 pt-4 pb-3">
                <div class="heading">
                    <h2><?= $singledata->title ?></h2>
                    <p><?= $singledata->description ?></p>
                </div>
                <div class="formsection m-auto">
                    <?= csrftoken() ?>
                    <input type="hidden" name="categoryname" id="cat<?= $singledata->d_id ?>"
                        value="<?= $singledata->title ?>">
                    <div class="row">

                       <!-- <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b>Plot/Flat/Shop/Office No.</b> (Eg. Plot-1, Plot-MIG-100) (No
                                    Space, Comma treated as Separator)<span class="required-asterisk">*</span></label>
                                <div class="pos-rel">
                                    <input class="form-control" id="plot_no"
                                        placeholder="Plot / Flat / Shop / Office No. (Eg. Plot-1) *"
                                        onblur="myFunction()" name="plot_no">
                                    <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="top"
                                        title="Plot-1,Plot-MIG-100,Flat-G-100,Shop-SF-100,Office-F-10 (No Space, Comma treated as Separator)"></i>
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
                                <label for="khasra_no"><b>Khasra No.</b> (Eg. 100/1, 62/2) (No Space, Comma treated as
                                    Separator)<span class="required-asterisk">*</span></label>
                                <div class="pos-rel">
                                    <input class="form-control" id="khasra_no" placeholder="Khasra No. *"
                                        onblur="myFunction()" name="khasra_no">
                                    <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="top"
                                        title="1/100,60/2 (No Space, Comma treated as Separator)"></i>
                                </div>
                                <span class="text-danger invalid_khasra_no"></span>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group text-center">
                                <label for="plot_no"><b>Or</b></label>
                            </div>
                        </div>-->
<div class="search-box">
    <div class="mb-2"><b>Search using any ONE of the following.</b></div>
                         <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b>Plot No. Or Khasra No.</b><span class="required-asterisk">*</span></label>
                                <div class="pos-rel">
                                    <input class="form-control" id="search_value" placeholder="Plot/Flat/Shop/Office or Khasra no.*"
    onblur="myFunction()" name="search_value">
                                    <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="top"
                                        title="Plot-1,Plot-MIG-100,Flat-G-100,Shop-SF-100,Office-F-10 (No Space, Comma treated as Separator)"></i>
                                </div>
                                <!--<span class="text-danger invalid_plot_no_or_khasra_no_name"></span>-->
                            </div>
                        </div>
                           <!-- <div class="form-group text-center">
                                <label for="plot_no"><b>Or</b></label>
                            </div>-->
                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label for="khasra_no"><b>Name</b><span class="required-asterisk">*</span></label>
                                <input class="form-control" id="name" placeholder="Name" name="name">
                                <span class="text-danger invalid_plot_no_or_khasra_no_name"></span>
                            </div>
                           <p class="mt-2"><b>Enter only one field. Filling more may reduce accuracy.</b></p>
                        </div>
            
            
                      <div class="col-lg-12">
                            <div class="form-group mb-3">
                               <label for="colony_name"><b>Colony Name /Area / Locality</b></label>
                                <input class="form-control" id="colony_name" placeholder="Colony Name/Area/Locality"
                                    name="colony_name">
                            </div>
                        </div>

            <div class=row>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <select class="form-select" name="news_id" id="newspaper">
                                    <option value="">All Newspaper *</option>
                                    <?php if (!empty($newspapers)) {
                                      foreach($newspapers as $value) { ?>
                                    <option value="<?= $value->news_id ?>"><?= $value->name ?></option>
                                    <?php } }?>
                                </select>
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <select class="form-select" name="nt_id" id="purpose" required>
                                    <?php
            if (!empty($noticetype)) {
                $topOption = null;
                $otherOptions = [];

                // Separate the d_id == 108 option
                foreach ($noticetype as $value) {
                    if ($value->d_id == 108) {
                        $topOption = $value;
                    } else {
                        $otherOptions[] = $value;
                    }
                }

                // Output the top option first
                if ($topOption) {
                    $sel = ($topOption->title == $singledata->title) ? 'selected' : '';
                    echo '<option ' . $sel . ' value="">' . $topOption->title . '</option>';
                }

                // Output the rest
                foreach ($otherOptions as $value) {
                    $sel = ($value->title == $singledata->title) ? 'selected' : '';
                    echo '<option ' . $sel . ' value="' . $value->d_id . '">' . $value->title . '</option>';
                }
            }
            ?>
                                </select>
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>
        </div>

                       
                        <!--<div class="col-lg-6">
                            <div class="form-group mb-3">
                                <input class="form-control" id="area" placeholder="Area / Locality / Town" name="area">
                            </div>
                        </div>-->
                        <!--<div class="col-lg-4">-->
                        <!--    <div class="form-group mb-3">-->
                        <!--         <input class="form-control" id="tehsil" placeholder="Tehsil" name="tehsil"> -->
                        <!--    </div>-->
                        <!--</div>-->
                        <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="state_id"><b>Select State</b><span
                                        class="required-asterisk">*</span></label>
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
        </div>
        </div>                        
                        <!--<div class="col-lg-12">
                            <div class="form-group mb-3">
                                <textarea class="form-control" id="address" placeholder="Address"
                                    name="address"></textarea>
                            </div>
                        </div>-->
                        <div class="col-lg-12 text-center">
                         <!--   <div class="col-lg-12  d-sm-flex justify-content-center"><p style="font-size:20px">
                                👉 Click here to download sample-->
                                <a class="live-auction-btn" id="noticeSampleBtn" href="<?= base_url('/assets/sample_reports/Notice_Sample_certificate.pdf') ?>"
                                    target="_blank" title="Download Sample Property Verification Report">
                                    <span class="la-icon">⬇</span>View Sample Public Notice Verification Report
                                </a>
                          <!--  </p>-->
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

                        <div class="col-lg-12 text-center" >
                            <span id="loadingGif" style="display:none;"><img src="<?= base_url() ?>assets/images/85891-search.gif"
                                    style="width: 96px; height: 90px; padding: 5px 0px 0px 0px;"></span>
                        <button class="btn" id="submit_btn" onclick="SearchNotice()" style="width:170px;">🔍 Search</button><br>
                <span id="loadingtext" style="display:none;font-size:16px;color:#007bff;">Fetching verified records. This may take a few seconds</span>
                        </div>

 <div class="result-wrapper">
    <div class="search-bar-container mt-4" id="resultSearchBar" style=" width: 302px;margin-top: 2rem !important; margin-left: -342px;">
        <div class="search-bar"><h4>Search your property from displayed property list</h4>
            <textarea id="noticeResultSearch" class="form-control" placeholder="Enter name/plot no/khasra no/colony/town or address.."
                style="height: 60px; font-size: 13px; padding: 8px; resize: none;"></textarea>
                    <div id="resultCount" class="mt-2"></div>
        </div>
    </div>
    <div class="view-noticeafter mt-4" ></div>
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
            <button class="btn btn-defaut text-danger btn-sm" onclick='closeModal()'
                style="max-width:35px;font-weight:bold" title="Close"> X </button>
            <div class="modal-body"></div>
        </div>
    </div>
</div>
<!-- Payment Modal -->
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
                    <button class="btn btn-primary" id="rzp-button1">Pay Now ₹
                        <?= $document_amount ? $document_amount : '200'; ?></button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="paymentLoader" style="
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.55);
  z-index: 99999;
  display: none;
  display: flex;
  justify-content: center;
  align-items: center;
  opacity: 0;
  pointer-events: none;
  transition: opacity .25s ease;
">
  <div class="spinner-border text-light" style="width: 4rem; height: 4rem;"></div>
</div>

<?php $this->load->view('front/footer'); ?>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
$(document).on('click', '.view-noticeform-btn', function(e) {
    e.preventDefault();
    var nid = $('#nid').val();
    var auctionId = $(this).data('id');
    var detailType = $(this).data('type');
    $.ajax({
        url: "<?= base_url('Welcome/viewnotice') ?>",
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
            alert("Something went wrong. Please try again.");
        }
    });
});

function showPaymentLoader() {
  $("#paymentLoader").css({ opacity: 1, pointerEvents: "auto" });
}

function hidePaymentLoader() {
  $("#paymentLoader").css({ opacity: 0, pointerEvents: "none" });
}


function unblurNotice(publicNoticeId) {
    // Unblur all relevant content inside the notice card
    $('.blur-content-' + publicNoticeId + ', .blurred-content-' + publicNoticeId).css({
        filter: 'none',
        pointerEvents: 'auto',
        userSelect: 'auto'
    });

    // Remove the "Unlock / Pay" button
   // $('.center-text[data-id="' + publicNoticeId + '"]').remove();
    $('.unlock-wrapper[data-id="' + publicNoticeId + '"]').remove();
}


var currentAuctionId = null;
$(document).on('click', '.center-text', function(e) {
    e.preventDefault();
      showPaymentLoader()
    var publicNoticeId = $(this).data('id');
    var payAmount = parseInt(amount) * 100; // Assuming 'amount' is defined globally or passed appropriately
    currentPublicNoticeId = publicNoticeId;

    // Check free unlocks first
    $.ajax({
        url: '<?= base_url('subscription/check_free_payment_limit') ?>',
        type: 'POST',
        dataType: 'json',
        data: {
            category_id: 9, // 9 for public notices
            [csrfTokenName]: csrfHash
        },
        success: function(response) {
            hidePaymentLoader();
            if (response.status === 'success') {
                Swal.fire('Unlocked!', 'You have used ' + response.used + ' out of ' + response
                    .limit + ' free unlocks.', 'success');
                // Unblur the content
                $('.blurred-content-' + publicNoticeId).css({
                    filter: 'none',
                    pointerEvents: 'auto',
                    userSelect: 'auto'
                });
                $('.center-text[data-id="' + publicNoticeId + '"]').remove();
                // Insert into tbl_paid_data_publicnotice
                $.ajax({
                    url: '<?= base_url('Welcome/save_paid_data_publicnotice') ?>',
                    type: 'POST',
                    data: {
                        publicnotice_id: publicNoticeId,
                        user_id: '<?= $this->session->userdata('userLoginID') ?>',
                        payment_status: 1,
                        status: 1,
                        [csrfTokenName]: csrfHash
                    },
                    success: function() {
                        console.log('Saved to tbl_paid_data_publicnotice');
                    },
                    error: function() {
                        console.log('Failed to save to tbl_paid_data_publicnotice');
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
                Swal.fire('Error', response.message || 'Error processing your request.', 'error');
            }
        },
        error: function(xhr, status, error) {
            Swal.fire('Error', 'Error checking free payment limit. Please try again.', 'error');
        }
    });
});

// Create Razorpay order
function createRazorpayOrder(amount) {
    //showPaymentLoader();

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
            category_id: 9, // 9 for public notices
            [csrfTokenName]: csrfHash
        },
        dataType: 'json',
        success: function(order) {
            if (order.error) {
                Swal.fire('Error', 'Order creation failed: ' + order.error, 'error');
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
                description: "Payment for Public Notice Report",
                order_id: order.id,
                handler: function(response) {
                   // showPaymentLoader();
                    $.ajax({
                        url: '<?= base_url('Welcome/Noticeviewpayment') ?>',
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
                        success: function(data) {
                            if (data.csrfTokenName && data.csrfHash) {
                                csrfTokenName = data.csrfTokenName;
                                csrfHash = data.csrfHash;
                                $('meta[name="csrf-token"]').attr('content', csrfHash);
                            }

                            if (data.status === 'success' || data.status === '1') {
                                // ✅ Unblur everything in the card
                                unblurNotice(currentPublicNoticeId);

                                // Save to tbl_paid_data_publicnotice
                                $.ajax({
                                    url: '<?= base_url('Welcome/save_paid_data_publicnotice') ?>',
                                    type: 'POST',
                                    data: {
                                        publicnotice_id: currentPublicNoticeId,
                                        user_id: '<?= $this->session->userdata('userLoginID') ?>',
                                        payment_status: 1,
                                        status: 1,
                                        [csrfTokenName]: csrfHash
                                    },
                                    success: function() {
                                        console.log(
                                            'Saved to tbl_paid_data_publicnotice'
                                        );
                                    },
                                    error: function() {
                                        console.log(
                                            'Failed to save to tbl_paid_data_publicnotice'
                                        );
                                    }
                                });

                               /* Swal.fire(
                                    'Success',
                                    'Thank you! Public notice details for your property are now unlocked.<br>You can now review the details and click “Generate Report” to create the full verification report.',
                                    'success'
                                );*/
                                Swal.fire(
                                    'Success',
                                    'Thank you! Your public notice data is now unlocked.',
                                    'success'
                                );
                            } else {
                                // Also unblur in case of partial success/fallback
                                unblurNotice(currentPublicNoticeId);
                                Swal.fire(
                                    'Success',
                                    'Your public notice data is now unlocked.',
                                    'success'
                                );
                            }
                        },
                        error: function(xhr, status, error) {
                            saveFailedTransaction(
                                response.razorpay_payment_id,
                                response.razorpay_order_id,
                                'AJAX request failed: ' + error
                            );
                            Swal.fire(
                                'Error',
                                'Payment verification failed. Please contact support.',
                                'error'
                            );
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
                        hidePaymentLoader();  
                    }
                }
            };
           

            var rzp = new Razorpay(options);
            rzp.open();
        },
        error: function(xhr, status, error) {
            Swal.fire('Error', 'Error creating order. Please try again later.', 'error');
        }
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
<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.14.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
$(document).ready(function() {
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
    $('#state_id').on('change', function() {
        selectcity($(this).val());
    });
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

                    // Just select the value normally   this preserves the Select2 UI
                    $('#city_id').val(optionValue).trigger('change')
                        .select2('close');
                }
            }, 150);
        });
    }, 100);
});


// Function to load cities based on selected state
function selectcity(stateId) {
    if (!stateId) return;
    $.ajax({
        url: "<?= base_url('welcome/city') ?>",
        type: "GET",
        data: {
            state_id: stateId
        },
        success: function(data) {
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
        error: function() {
            console.log("Failed to load cities.");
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

function getField(val) {
    var name_val = $('#plot_no').val();
    var subject_val = $('#khasra_no').val();
    if (val == 'plot_no' && name_val != '') {
        $("#khasra_no").removeAttr('required');
    } else if (val == 'khasra_no' && subject_val != '') {
        $("#plot_no").removeAttr('required');
    } else {
        $("#plot_no").attr('required', 'required');
        $("#khasra_no").attr('required', 'required');
    }
}

function SearchNotice() {
    $('.invalid').html('');
    $('.invalid_plot_no_or_khasra_no_name').html('');
   /* if ($('#plot_no').val() === '' && $('#khasra_no').val() === '' && $('#name').val() === '') {
        $('.invalid_plot_no_or_khasra_no_name').html('Either Plot No. or Khasra No. or Name field is required.');
        return false;
    }*/

    if ($('#search_value').val() === '' && $('#name').val() === '') {
        $('.invalid_plot_no_or_khasra_no_name').html('Enter any one detail to search — Plot No., Khasra No., or Name.');
        return false;
    }
    if ($('#city_id').val() == '') {
        $('#city_id').siblings('.invalid').html('City field is required.');
        return false;
    }
    $('#city_id').siblings('.invalid').html('');

    var search_value = $('#search_value').val();
    var news_paper = $('#newspaper').val();
    var purpose = $('#purpose').val();
    var state = $('#state_id').val();
    var city = $('#city_id').val();
    var f_date = $('#from_date').val();
    var to_date = $('#to_date').val();
    var name = $('#name').val();
    var plot_no = $('#plot_no').val();
    var khasra_no = $('#khasra_no').val();
    var colony_name = $('#colony_name').val();
    var area = $('#area').val();
    var tehsil = $('#tehsil').val();
    var address = $('#address').val();
    var word = $('input[name="word"]:checked').val();

    // Get city_name and state_name from dropdown text
    var city_name = $('#city_id option:selected').text().trim();
    var state_name = $('#state_id option:selected').text().trim();

    // Log for debugging
    console.log('City Name:', city_name, 'State Name:', state_name);

    $.ajax({
        url: '<?= base_url('welcome/save_form_data') ?>',
        type: 'POST',
        data: {
            search_value: search_value,
            plot_no: plot_no,
            khasra_no: khasra_no,
            name: name,
            colony_name: colony_name,
            area: area,
            tehsil: tehsil,
            address: address,
            city_id: city,
            state_id: state,
            city_name: city_name, // Add city_name
            state_name: state_name, // Add state_name
            [csrfTokenName]: csrfHash
        },
        success: function(response) {
            var data = JSON.parse(response);
            csrfTokenName = data.csrfTokenName;
            csrfHash = data.csrfHash;
            $('meta[name="csrf-token"]').attr('content', csrfHash);
            console.log('Form data saved:', response);
        },
        error: function(xhr, status, error) {
            console.log('Failed to save form data:', error);
        }
    });

    //$("#submit_btn").prop("disabled", true);
    $("#submit_btn").prop("disabled", true).html('<i class="fas fa-search search-animate" style="font-size:16px;"></i> Searching notices…');
    //$("#loadingGif").show();
    $("#loadingtext").show();
    $.ajax({
        url: '<?= base_url('welcome/searchnoticeform') ?>',
        type: 'GET',
        data: {
            search_value: search_value,
            n_name: news_paper,
            purpose: purpose,
            state_id: state,
            city_id: city,
            from_date: f_date,
            to_date: to_date,
            name: name,
            plot_no: plot_no,
            khasra_no: khasra_no,
            colony_name: colony_name,
            area: area,
            tehsil: tehsil,
            address: address,
            word_type: word,
        },
     success: function(data) {

    // FIRST: JSON login check
    let jsonResponse = null;
    try { jsonResponse = JSON.parse(data); } catch (e) {}

    if (jsonResponse && jsonResponse.status === "login_required") {
        window.location.href = "<?= base_url('user-login') ?>";
        return;
    }

    // NORMAL HTML RESPONSE PART AFTER LOGIN CHECK
    //$("#submit_btn").prop("disabled", false);
    $("#submit_btn").prop("disabled", false).text("🔍 Search");
    //$("#loadingGif").hide();
    $("#loadingtext").hide();
    $('.view-noticeafter').html(data);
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

function viewnotice(id, detailtype) {
    $.ajax({
        url: '<?= base_url('welcome/viewnotice') ?>',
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
    let x = document.getElementById("search_value");

    if (x.value.trim() === '') {
        x.placeholder = "Plot/Flat/Shop/Office or Khasra No.*";
    } else {
        x.placeholder = "Search value";
    }
}

/*
function myFunction() {
    let x = document.getElementById("plot_no");
    let y = document.getElementById("khasra_no");
    if (x.value == '') {
        document.getElementById("khasra_no").placeholder = "Khasra No. (Eg. 1) *";
    } else {
        document.getElementById("khasra_no").placeholder = 'Khasra No.';
    }
    if (y.value == '') {
        document.getElementById("plot_no").placeholder = "Plot / Flat / Shop / Office No. (Eg. Plot-1) *";
    } else {
        document.getElementById("plot_no").placeholder = 'Plot / Flat / Shop / Office No. (Eg. Plot-1) ';
    }
}*/
selectcity($('#state_id').val());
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
        "amanrajput79654@gmail.com", "praveshpandey@proclee.com"
    ];

    function removeBlur() {
        var modal = document.getElementById('viewnotice');
        if (modal) {
            modal.querySelectorAll('*').forEach(function(el) {
                if (el.style.filter && el.style.filter.includes('blur')) el.style.filter = '';
                if (el.classList.contains('blur')) el.classList.remove('blur');
                el.style.pointerEvents = '';
                el.style.userSelect = '';
            });
        }
        document.querySelectorAll(
            '[id^="blur-content-"], [id^="blurred-"], [class^="blurred-content-"], [class^="btn btn-warning generate-report-btn blurred-content-"]'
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
$(document).on('click', '.generate-report-btn', function() {
    var $button = $(this);
    var noticeId = $button.data('id');
    if (!noticeId) {
        Swal.fire('Error', 'Invalid notice ID.', 'error');
        return;
    }
    $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Generating...');
    var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
    var csrfToken = '<?php echo $this->security->get_csrf_hash(); ?>';
    $.ajax({
        url: "<?php echo base_url('welcome/generate_certificate_pdf'); ?>",
        type: 'POST',
        data: {
            pn_id: noticeId,
            [csrfName]: csrfToken
        },
        dataType: 'json',
        success: function(response) {
            $button.prop('disabled', false).text('Generate Report');
            if (response.status === 'success' && response.download_url) {
                // window.open(response.download_url, '_blank');
                window.location.href = response.download_url;
            } else {
                Swal.fire('Error', response.message || 'Failed to generate certificate.', 'error');
            }

            btn.replaceWith(
                '<span style="font-size: 20px; color: #0A475F; font-weight: bold; padding: 14px 0px;">This report already generated. Please Check your Profile</span>'
            );
        },
        error: function(xhr, status, error) {
            $button.prop('disabled', false).text('Generate Report');
            Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong.', 'error');
        }
    });
});

function loadPage(page) {
    var plot_no = $('#plot_no').val();
    var khasra_no = $('#khasra_no').val();
    var name = $('#name').val();
    var colony_name = $('#colony_name').val();
    var area = $('#area').val();
    var tehsil = $('#tehsil').val();
    var address = $('#address').val();
    var city_id = $('#city_id').val();
    var state_id = $('#state_id').val();
    var news_id = $('#n_name').val();
    var purpose = $('#purpose').val();
    var from_date = $('#from_date').val();
    var to_date = $('#to_date').val();
    var word_type = $('input[name="word"]:checked').val();
    var search_query = $('#noticeResultSearch').val().trim();

    //$("#submit_btn").prop("disabled", true);
    $("#submit_btn").prop("disabled", true).html('<i class="fa fa-spinner fa-spin" style="font-size:16px;"></i> Searching notices…');
    //$("#loadingGif").show();
    $("#loadingtext").show();

    $.ajax({
        url: '<?= base_url('welcome/searchnoticeform') ?>',
        type: 'GET',
        data: {
            plot_no: plot_no,
            khasra_no: khasra_no,
            name: name,
            colony_name: colony_name,
            area: area,
            tehsil: tehsil,
            address: address,
            city_id: city_id,
            state_id: state_id,
            n_name: news_id,
            purpose: purpose,
            from_date: from_date,
            to_date: to_date,
            word_type: word_type,
            page: page,
            search_query: search_query
        },
        success: function(data) {
            //$("#submit_btn").prop("disabled", false);
            $("#submit_btn").prop("disabled", false).text("🔍 Search");
            //$("#loadingGif").hide();
            $("#loadingtext").hide();

            $('.view-noticeafter').html(data);
            $('[data-toggle="tooltip"]').tooltip();
            if (data.trim().length > 0 && $('.view-noticeafter .row:not(.mt-4)').length > 0) {
                $('#resultSearchBar').css('display', 'block');
                // Update result count
                var cards = $('.view-noticeafter .row:not(.mt-4)');
                var totalResults = parseInt($('.pagination').data('total-records') || cards.length);
                var visibleCount = cards.length;
                document.getElementById('resultCount').innerHTML =
                    `<small class="text-info">Showing ${visibleCount} of ${totalResults} results</small>`;
            } else {
                $('#resultSearchBar').css('display', 'none');
            }
            $('#noticeResultSearch').val(search_query); // Restore search query
            // Scroll to top of results
            $('html, body').animate({
                scrollTop: $('.view-noticeafter').offset().top
            }, 500);
        },
        error: function(xhr, status, error) {
            //$("#submit_btn").prop("disabled", false);
            //$("#loadingGif").hide();
            $("#submit_btn").prop("disabled", false).text("🔍 Search");
            $("#loadingtext").hide();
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

function filterNoticeResultCards() {
    var input = document.getElementById('noticeResultSearch');
    if (!input) return;
    var filter = input.value.toLowerCase().trim();
    var container = document.querySelector('.view-noticeafter');
    if (!container) return;

    // If search query is empty, perform client-side filtering on current page
    if (!filter) {
        var cards = container.querySelectorAll('.row:not(.mt-3)'); // Exclude pagination row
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
    var plot_no = $('#plot_no').val();
    var khasra_no = $('#khasra_no').val();
    var name = $('#name').val();
    var colony_name = $('#colony_name').val();
    var area = $('#area').val();
    var tehsil = $('#tehsil').val();
    var address = $('#address').val();
    var city_id = $('#city_id').val();
    var state_id = $('#state_id').val();
    var news_id = $('#n_name').val();
    var purpose = $('#purpose').val();
    var from_date = $('#from_date').val();
    var to_date = $('#to_date').val();
    var word_type = $('input[name="word"]:checked').val();

    
   // $("#submit_btn").prop("disabled", true);
    $("#submit_btn").prop("disabled", true).html('<i class="fas fa-search search-animate" style="font-size:16px;"></i> Searching notices…');
    //$("#loadingGif").show();
    $("#loadingtext").show();

    $.ajax({
        url: '<?= base_url('welcome/searchnoticeform') ?>',
        type: 'GET',
        data: {
            plot_no: plot_no,
            khasra_no: khasra_no,
            name: name,
            colony_name: colony_name,
            area: area,
            tehsil: tehsil,
            address: address,
            city_id: city_id,
            state_id: state_id,
            n_name: news_id,
            purpose: purpose,
            from_date: from_date,
            to_date: to_date,
            word_type: word_type,
            page: 1, // Reset to first page for search
            search_query: filter
        },
        success: function(data) {
            //$("#submit_btn").prop("disabled", false);
            //$("#loadingGif").hide();
            $("#submit_btn").prop("disabled", false).text("🔍 Search");
            $("#loadingtext").hide();
            $('.view-noticeafter').html(data);
            $('[data-toggle="tooltip"]').tooltip();
            if (data.trim().length > 0 && $('.view-noticeafter .row:not(.mt-4)').length > 0) {
                $('#resultSearchBar').css('display', 'block');
                // Update result count
                var cards = $('.view-noticeafter .row:not(.mt-4)');
                var totalResults = parseInt($('.pagination').data('total-records') || cards.length);
                var visibleCount = cards.length;
                document.getElementById('resultCount').innerHTML =
                    `<small class="text-info">Showing ${visibleCount} of ${totalResults} results</small>`;
            } else {
                $('#resultSearchBar').css('display', 'none');
            }
            // Scroll to top of results
            $('html, body').animate({
                scrollTop: $('.view-noticeafter').offset().top
            }, 500);
        },
        error: function(xhr, status, error) {
            //$("#submit_btn").prop("disabled", false);
            $("#submit_btn").prop("disabled", false).text("🔍 Search");
            //$("#loadingGif").hide();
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
document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('noticeResultSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterNoticeResultCards();
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {

    const btn = document.getElementById('noticeSampleBtn');

    if (btn) {
        btn.addEventListener('click', function () {

            fetch("<?= base_url('welcome/sampleReportClick_n') ?>", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    report_type: "Public_Notice_SAMPLE"
                })
            }).catch(err => console.error(err));

        });
    }

});
</script>