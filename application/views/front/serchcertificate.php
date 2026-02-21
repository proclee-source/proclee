<?php $this->load->view('front/header'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

<style>
section.search_notice button.btn1 {
    color: #fab850;
    margin-top: 10px;
    width: unset;
    padding: 10px 20px;
    text-decoration: none;
    font-size: 16px;
    font-family: 'Poppins';
    text-align: center;
    border-radius: 10px;
    background: #fff;
    border: 1px solid #fab850;
}

.noticeafter strong {
    font-size: 16px;
    min-width: 100px;
}

.noticeafter {
    word-wrap: break-word;
    overflow-wrap: break-word;
    padding: 15px;
}

.noticeafter p {
    margin-bottom: 10px;
    word-break: break-word;
}

section.search_notice .modal-content {
    border-radius: 22px;
    padding: 10px;
}

section.search_notice .modal-content label {
    font-size: 13px;
}

.grid-container {
    display: grid;
    grid-template-columns: auto auto;
}

.grid-item {
    background-color: rgba(255, 255, 255, 0.8);
    border: 1px solid #dddd;
    padding: 10px;
    font-size: 35px;
    text-align: center;
    color: #0a475f;
    line-height: 28px;
    font-family: 'Poppins';
}

.grid-item h5 {
    font-weight: 600;
    font-family: 'Gilroy';
}

.grid-item:nth-child(12n + 2) {
    background-color: #F7F8FA;
}

.grid-item:nth-child(12n + 3) {
    background-color: #F7F8FA;
}

.grid-item:hover {
    background-color: #f8a62d;
    opacity: 1;
    color: white;
    box-shadow: 0px 30px 60px 0px rgb(164 172 179 / 20%);
}

.grid-img {
    text-align: center !important;
    padding-bottom: 14px;
}

.services_title {
    text-transform: capitalize;
    font-size: 30px;
    font-weight: 600;
    line-height: 40px;
    color: #0a475f;
    text-align: left;
    display: flex;
    align-self: end;
    letter-spacing: 0.1px;
    font-family: 'Gilroy';
}

.hover p {
    display: -webkit-box;
    -webkit-line-clamp: 9 !important;
    -webkit-box-orient: vertical;
}

.plot_wrap {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.khasra_wrap {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.d-flex {
    flex-wrap: nowrap;
    align-content: center;
    justify-content: space-evenly;
    align-items: baseline;
}

.fa-info-circle {
    color: #00597b;
}

.plot-wrap {
    display: inline-block;
    max-width: calc(100% - 150px);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    vertical-align: bottom;
}

.search-section {
    background-color: #f8f9fa;
    padding: 40px 20px;
    text-align: center;
}

.search-section h2 {
    font-size: 2rem;
    margin-bottom: 25px;
    color: #333;
    font-weight: 600;
}

#searchInput {
    font-size: 1.2rem;
    border-radius: 50px;
    padding: 14px 24px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    border: 1px solid #ced4da;
    transition: box-shadow 0.2s ease-in-out, border-color 0.2s ease-in-out;
}

#searchInput:focus {
    box-shadow: 0 4px 12px rgba(40, 167, 69, 0.2);
    border-color: #28a745;
}
.loader {
    display: inline-block;
    border: 2px solid #fff;
    border-top: 2px solid #0A475F;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    animation: spin 1s linear infinite;
    margin-right: 8px;
    vertical-align: middle;
}
@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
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
    margin-bottom: 4px;
}

.search-box .or-text{
    text-align: center;
    font-weight: 600;
    margin: 12px 0;
    color: #aa9b9bff;
}

.readonly-select {
    pointer-events: none;      /* user change nahi kar payega */
    background-color: #ffff; /* disabled jaisa look */
}
</style>
 <style>
                .search_notice.notice-pad label {
                    display: inline-block;
                    margin-bottom: 3px;
                    color: black;
                }

                .search_notice.notice-pad .tandc:hover {
                    color: #ff9800;
                }

                .search_notice.notice-pad .iaccept:hover {
                    color: #ff9800;
                }

                #result>div {
                    opacity: 1;
                    transition: opacity 0.5s ease-in-out;
                }

                #result>div.show {
                    opacity: 1;
                }

                 .live-auction-btn{
    display:inline-flex;                 /* changed from inline-block */
   /*align-items:center;*/
    align-items: flex-start;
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
<section class="banner_section">
    <div class="container">
        <h1 style="text-align:center">Complete Property Verification Report</h1>
        <span style="display:block; text-align:center;">Public Notices, Court Cases, RERA, TNCP, Auctions & Attachments, all in one report.</span>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="#!">Proclee Comprehensive property check Report</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="page-functionality" style="background:linear-gradient(135deg, #f5f7fa 0%, #dbe9f4 100%); padding: 20px 0; text-align: center;">
    <div class="container" style="max-width: 900px;">
       <!-- <p style="font-weight: 500; font-size: 18px; color: #333; font-family: 'Roboto', sans-serif;">
            <strong>Proclee.com’s </strong> Property Verification Report offers a comprehensive, one-stop verification
            covering<strong> Public Notices, RERA, TNCP, Court Cases, Property Attachments, and Auction
                Listings.</strong>
            Ensure complete legal clarity and risk-free property decisions—all in a single, professionally consolidated
            report.
        </p>-->
        <p style="font-weight: 500; font-size: 18px; color:#1a365d; font-family: 'Roboto', sans-serif;">Buying or investing in property?
This comprehensive report checks everything that could impact ownership, legality, or future risk — all in one place.<br>
We verify public notices, court cases, RERA & TNCP approvals, auction listings, and government attachments so you can move forward with confidence.</p>
    </div>
</section>

<section class="search_notice notice-pad bg-blue" id="">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 mx-auto mb-lg-5">
                <div class="heading">
                    <h2>Enter basic property details to start verification</h2>
                </div>
                <form class="formsection m-auto" method="post">
                    <?= csrftoken() ?>
                    <div class="row">
                        <div class="search-box">

                       <!-- <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label for="plot_no">
                                    <b>Plot/Flat/Shop/Office No.</b>
                                    (Eg. Plot-1, Plot-MIG-100) (No Space, Comma treated as Separator)
                                </label>
                                <div class="pos-rel">
                                    <input type="text" class="form-control" name="plot_no" id="plot_no"
                                        placeholder="Plot / Flat / Shop / Office No. (Eg. Plot-1)"
                                        oninput="this.value = this.value.toLowerCase();" onblur="myFunction()">
                                    <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="top"
                                        title="Plot-1,Plot-MIG-100,Flat-G-100,Shop-SF-100,Office-F-10 (No Space, Comma treated as Separator)">
                                    </i>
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
                                    Separator)</label>
                                <div class="pos-rel">
                                    <input type="text" class="form-control" name="khasra_no" id="khasra_no"
                                         placeholder="Khasra No." onblur="myFunction()">
                                    <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="top"
                                        title="1/100,60/2 (No Space, Comma treated as Separator)"></i>
                                </div>
                                <span class="text-danger invalid_khasra_no"></span>
                                <span class="text-danger invalid_plot_no_or_khasra_no"></span>
                            </div>
                        </div>-->

                        <div class="col-lg-6" style="display:none">
                            <div class="form-group mb-3">
                                <div class="d-flex">
                                    <input type="text" class="form-control" name="name" id="name" placeholder="Name">
                                </div>
                            </div>
                        </div>
                       <!-- <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <div class="d-flex">
                                    <input type="text" class="form-control" placeholder="Colony Name" name="colony_name"
                                        id="colony_name">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <div class="d-flex">
                                    <input class="form-control" id="town" placeholder="Village / Area / Locality / Town"
                                        name="town">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <div class="d-flex">
                                    <input type="text" class="form-control" placeholder="Tehsil" name="tehsil"
                                        id="tehsil">
                                </div>
                            </div>
                        </div>-->

                         <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label for="plot_no">
                                    <b>Plot No. Or Khasra No.</b><span class="required-asterisk">*</span>
                                </label>
                                <div class="pos-rel">
                                    <input type="text" class="form-control" name="plot_or_khasra" id="plot_or_khasra"
                                        placeholder="Plot / Flat / Shop / Office No. Or Khasra No."
                                        oninput="this.value = this.value.toLowerCase();" >
                                        <!---onblur="myFunction()"---->
                                    <i class="fa fa-info-circle" data-toggle="tooltip" data-placement="top"
                                        title="Plot-1,Plot-MIG-100,Flat-G-100,Shop-SF-100,Office-F-10 (No Space, Comma treated as Separator)">
                                    </i>
                                </div>
                                <span class="text-danger invalid_plot_no_or_khasra_no"></span>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                 <label for="colony_name"><b>Colony Name / Village / Area / Locality</b></label>
                                <div class="d-flex">
                                    <input type="text" class="form-control" placeholder="Colony Name / Village / Area / Locality" name="colony_or_town"
                                        id="colony_or_town">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                               <label for="city_id"><b>Select State</b><span class="required-asterisk">*</span></label>
                                    <select class="form-select readonly-select" name="state_id" id="state_id"
                                        onfocus="selectcity(this.value)" >
                                        <?php if (!empty($statedata)) {
                                            foreach ($statedata as $value) { ?>
                                        <option value="<?= $value->st_id ?>">
                                            <?= $value->st_name ?>
                                        </option>
                                        <?php }
                                        } ?>
                                    </select>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="city_id"><b>Select City</b><span class="required-asterisk">*</span></label>
                                
                                <select class="form-select" name="city_id" id="city_id" onclick="selectcity($('#state_id').val())">
                                    <option value="">Select City</option>
                                </select>
                                <span class="text-danger invalid"></span>
                           </div>
                        </div>
                    </div>
               </div>
<div class="col-lg-12 d-sm-flex justify-content-center"> <span style="font-size:12px;">✔ Verified Government & Newspaper Records &nbsp;✔ Used by Buyers, Advocates & Banks
&nbsp;✔ Instant PDF | Email & SMS Delivery</span></div>
                                         
                        <label for="iaccept" style="margin-top:10px;
                            display: flex;
                            align-items: flex-start;
                            gap: 14px;
                            padding: 10px;
                            background: rgba(255, 255, 255, 0.1);
                            border: 1px solid rgba(0,0,0,0.1);
                            border-radius: 6px;
                            backdrop-filter: blur(4px);
                            font-size: 15px;
                            line-height: 1.6;
                            font-family: 'Helvetica Neue', sans-serif;
                            cursor: pointer;
                        ">
                            <input type="checkbox" id="iaccept" name="iaccept" required
                                style="width: 20px; height: 20px; accent-color: #007bff; margin-top: 3px; cursor: pointer;">
                            <span style="color: #444;">
                                I accept the 
                                <a href="https://www.proclee.com/terms-and-conditions" target="_blank" style="color: #007bff; text-decoration: underline;">
                                    Terms & Conditions</a> and 
                                <a href="https://www.proclee.com/privacy-policy" target="_blank" style="color: #007bff; text-decoration: underline;">
                                    Privacy Policy</a>.
                                <br>
                                <span class="text-danger invalid_accept" style="font-size: 12px;"></span>
                            </span>
                        </label>
                <div class="col-lg-12"><span style="color: #444;font-size:13px;">
                    <i class="fas fa-check-circle" style="color:green;"></i>
Your data is secure and used only for verification.</span></div>
                
                <div class="col-lg-12 d-sm-flex justify-content-center">
                   <!-- <p>Click here to download sample-->
                        <a class="live-auction-btn" target="_blank" id="procleeSampleBtn"
                            href="<?= base_url()."assets/uploads/sample1.pdf"; ?>"><span class="la-icon">⬇</span>
View Sample Proclee Verification Report. </a> 
                        <!-- </p>-->
                </div>
                
        <div class="col-lg-12 text-center">
            <div id="loadingGif" style="display:none"><img alt="error" src="./assets/images/85891-search.gif"style="width: 28%;"></div>

             <button type="button" class="btn" id="submit_btn" style="width: 214px;">🔍 Start Property Verification</button><br>
                <span id="loadingtext" style="display:none;font-size:16px;color:#007bff;">Fetching verified records. This may take a few seconds</span>

                        </div>


                    </div>
                </form>
                
            </div>
        </div>
    </div>
</section>
<section class="search_notice notice-pad bg-light mt-5" id="">
    <div class="container">

<div id="filterContainer"></div>
<div class="row" id="result"></div>
<div class="col-lg-12 text-center mt-4" id="pagination"></div>

        <div class="row">
            <div class="col-lg-12 pt-sm-3 pt-lg-0 mt-5 services">
                <div class="heading ">
                    <h2 style="">How it Works ?</h2>
                </div>
                <div class="">
                    <div class="row">
                        <?php if(isset($process_data)){
                                   $i=1;
                                  foreach($process_data as $steps){ if($i==5){break;} ?>
                        <div class="col-6 col-lg-3 col-md-6 mb-2 mb-lg-0">
                            <a class="wrap-href" href="<?= base_url('certificates') ?>" target="">
                                <div class="unordered">
                                    <div class="card-img">
                                        <img src="<?=base_url()."allimgs/home_images/certificate/".$steps->image ?>"
                                            class="img-fluid" alt="">
                                    </div>
                                    <div class="card-heading">
                                        <h5 class="services_title"><?=$i?>. <?=$steps->title?></h5>
                                    </div>
                                    <div class="d-flex flex-column hover justify-content-center">
                                        <p style="line-height: 26px;"><?=$steps->content?></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <?php $i++; } } ?>
                    </div>
                </div>
            </div>
        </div>
      

    </div>
</section>

<div class="modal fade exampleModalCertificateSeeDetails" tabindex="-1" aria-labelledby="exampleModalLabel1"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel1">See Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <h5>Please wait...</h5>
                <div class="spinner-border text-primary mt-3" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('front/footer'); ?>
<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.14.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
     window.totalResults = 0;
    var userData = {
        uname: '<?php echo $this->session->userdata('userLoginName') ?: ''; ?>',
        email: '<?php echo $this->session->userdata('userLoginEmail') ?: ''; ?>',
        mobile: '<?php echo $this->session->userdata('userLoginPhone') ?: ''; ?>',
        city_id: '<?php echo $this->session->userdata('userLoginCity') ?: ''; ?>'
    };
</script>

<script>

//function openModalCertificateSeeDetails(plot_no, khasra_no, colony_name, city_id, town) {
function openModalCertificateSeeDetails(plot_or_khasra, colony_or_town, city_id) {
    $('.exampleModalCertificateSeeDetails').modal('show');
    $.ajax({
        url: "<?php echo base_url('welcome/get_certificate_see_details_ajax') ?>",
        type: "GET",
        data: {
            //sel_plot_no: plot_no,
            //sel_khasra_no: khasra_no,
            //sel_colony_name: colony_name,
            //sel_town: town
            //sel_plot_no: plot_or_khasra,
            sel_khasra_no: plot_or_khasra,
            sel_city_id: city_id,
            sel_colony_name: colony_or_town,
        },
        success: function(response) {
            var reps = JSON.parse(response);
            $('.exampleModalCertificateSeeDetails .modal-body').html(reps.htmldata);
        },
        error: function(xhr, status, error) {
            $('.exampleModalCertificateSeeDetails .modal-body').html(
                '<p class="text-danger">Failed to load details.</p>');
        }
    });
}

/*function addSearchFilter() {
    const searchHtml = `
        <div class="search-section" style="background-color: #00597b; padding: 12px 15px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); max-width: 600px; margin: 17px 350px;">
            <h4 style="text-align: center; margin-bottom: 20px; color: #fff; font-weight: 600;">🔍Search your property by typing address or any related keyword </h4>
            <div class="row justify-content-center">
                <div class="col-12">
                    <input 
                        type="text" 
                        class="form-control" 
                        id="searchInput"
                        style="height: 50px; font-size: 16px; padding: 10px 20px; border: 1px solid #ced4da; border-radius: 8px;"
                        placeholder="Enter name, plot no, khasra no, colony, town, or address..." 
                    />
                </div>
            </div>
           <div id="resultCount" class="text-center mt-2">
                <small class="text-info"></small>
            </div>
        </div>
    `;
  $('#filterContainer').html(searchHtml);

    
    // Initialize the result count immediately after adding the search section
    updateResultCount();
    
    
    $('#searchInput').on('input', function() {
        const searchTerm = $(this).val().toLowerCase();
        if (searchTerm === '') {
            $('.noticeafter').parent().show();
        } else {
            $('.noticeafter').parent().each(function() {
                const resultText = $(this).text().toLowerCase();
                if (resultText.includes(searchTerm)) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        }
        updateResultCount();
    });
}

function updateResultCount() {
    const visibleResults = $('.noticeafter').parent(':visible').length;
    let totalResults = window.totalResults || visibleResults;

    let countText = totalResults === 0
        ? 'No results found'
        : `Showing ${visibleResults} of ${totalResults} results`;

    $('#resultCount').find('small').html(countText);
}*/




function addSearchFilter() {

    const searchHtml = `
        <div class="search-section" style="background-color: #00597b; padding: 12px 15px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); max-width: 600px; margin: 17px 350px;">
            <h4 style="text-align: center; margin-bottom: 20px; color: #fff; font-weight: 600;">🔍Search your property by typing address or any related keyword </h4>
            <div class="row justify-content-center">
                <div class="col-12">
                    <input 
                        type="text" 
                        class="form-control" 
                        id="searchInput"
                        style="height: 50px; font-size: 16px; padding: 10px 20px; border: 1px solid #ced4da; border-radius: 8px;"
                        placeholder="Enter name, plot no, khasra no, colony, town, or address..." 
                    />
                </div>
            </div>
           <div id="resultCount" class="text-center mt-2">
                <small class="text-info"></small>
            </div>
        </div>
    `;
    $('#filterContainer').html(searchHtml);

     updateResultCount();

    let typingTimer;
    $('#searchInput').on('input', function () {
        clearTimeout(typingTimer);
        const searchTerm = $(this).val().trim();

        typingTimer = setTimeout(function () {
            callSearchApi(1, searchTerm);
        }, 500);
    });
    updateResultCount();
}

function callSearchApi(page = 1, search = '') {
    showSearchLoading();

    //$("#submit_btn").prop("disabled", true);
    $("#submit_btn").prop("disabled", false).text("🔍 Start Property Verification");
    //$("#loadingGif").show();
    $("#result").html("");

    $.ajax({
        type: "GET",
        url: "<?php echo base_url('get_serchcertificate'); ?>",
        data: {
           // plot_no: $("#plot_no").val(),
           // khasra_no: $("#khasra_no").val(),
           // colony_name: $("#colony_name").val(),
            //town: $("#town").val(),
            plot_or_khasra: $("#plot_or_khasra").val(),
            colony_or_town: $("#colony_or_town").val(),
            city_id: $("#city_id").val(),
            search: search,
            page: page
        },
        success: function (result) {

           // $("#submit_btn").prop("disabled", false);
            $("#submit_btn").prop("disabled", false).text("🔍 Start Property Verification");
            $("#loadingGif").hide();

            const rep = (typeof result === "string") ? JSON.parse(result) : result;

            if (rep.status === 'login_required') {
                window.location.href = rep.redirect;
                return;
            }

            const records = rep.data.filter[0] || [];

            // 🔹 total records from server
            window.totalResults = rep.data.pagination.total_records;

            renderResults(records);
            updateResultCount(records.length);
            renderPagination(rep.data.pagination, search);
        }
    });
}

$(document).on('click', '.page-btn', function () {
    const page = $(this).data('page');
    const searchTerm = $('#searchInput').val() || '';
    callSearchApi(page, searchTerm);
});

function hasValidValue(val) {
    if (val === null || val === undefined) return false;

    val = val.toString().trim().toLowerCase();

    return val !== '' &&
           val !== 'not mentioned' &&
           val !== 'na' &&
           val !== 'null';
}

function renderResults(data) {

    $("#result").html("");

    if (!data || data.length === 0) {
        $("#result").html(`
            <div class="col-12 text-center">
                <div class="alert alert-warning">No records found</div>
            </div>
        `);
        return;
    }

   // data.forEach(function (activity) {
     data.forEach(function (activity, j) {

        let fullAddress = activity.address ?? '-';
        let shortAddress = fullAddress.length > 50
            ? fullAddress.substring(0, 50) + '...'
            : fullAddress;
        let safeFull = fullAddress.replace(/"/g, "&quot;").replace(/'/g, "&#39;");

        let displayPlotNo = activity.plot_no ?? '-';
        let shortPlotNo = displayPlotNo.length > 50
    ? displayPlotNo.substring(0, 50) + '...'
    : displayPlotNo;

     let displaykhasraNo = activity.khasra_no ?? '-';
        let shortkhasraNo = displaykhasraNo.length > 50
    ? displaykhasraNo.substring(0, 50) + '...'
    : displaykhasraNo;

        const certificateUrl = "<?= base_url('certificate-contact') ?>";

      let modalCodev = `
        <div class="d-flex gap-2">
            <button type="button"
                    class="btn btn-primary btn1"
                    data-bs-toggle="modal"
                    data-bs-target="#exampleModal_${j}">
                Generate Report
            </button>
        </div>

        <div class="modal fade" id="exampleModal_${j}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Contact Form</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form method="post" action="${certificateUrl}">
                        <div class="modal-body">
                            <input type="hidden" name="property_id" value="${activity.id}">
                            <input type="hidden" name="sel_plot_no" value="${displayPlotNo}">
                            <input type="hidden" name="sel_khasra_no" value="${activity.khasra_no}">
                            <input type="hidden" name="sel_colony_name" value="${activity.colony_name}">
                            <input type="hidden" name="sel_town" value="${activity.town}">
                            <input type="hidden" name="sel_address" value="${activity.address}">
                            <input type="hidden" name="sel_tehsil" value="${activity.tehsil}">
                            <input type="hidden" name="sel_city_id" value="${activity.city_id}">

                            <div class="form-group my-2">
                            <label for='uname'>Name</label><input type='text' class='form-control' id='uname' placeholder='Enter name' name='uname' required>
                            </div>

                            <div class="form-group my-2">
                              <label for='email'>Email <span class='text-danger' style='font-size:16px;'>*</span></label><input type='email' class='form-control' id='email' placeholder='Enter email' name='email' required>
                            </div>

                            <div class="form-group my-2">
                                <label for='mobile'>Mobile <span class='text-danger' style='font-size:16px;'>*</span></label><input type='text' class='form-control' id='mobile' placeholder='Enter mobile' name='mobile' pattern='[1-9]{1}[0-9]{9}' required>
                            </div>

                            <div class="form-group my-2">
                              <label for='purpose'>Purpose of Verification <span class='text-danger' style='font-size:16px;'></span></label>
                              <select class='form-control' name='purpose' id='purpose'>     
                              <option value="" disabled selected>Select Purpose</option>
                                    <option value="Purchase">Purchase</option>
                                    <option value="Sale">Sale</option>
                                    <option value="Loan">Loan</option>
                                    <option value="Legal Due Diligence">Legal Due Diligence</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>

                            <span class="text-info" style="font-size:14px;">
                                Note: The verification report will be sent on email and mobile.
                            </span>
                        </div>

                        <div class="modal-footer border-top-0 d-flex justify-content-center">
                            <button type="submit" class="btn btn-success">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    `;
/* <span class="plot-short">${shortkhasraNo}</span>
    <span class="plot-full d-none">${displaykhasraNo}</span>
    ${displaykhasraNo.length > 50
        ? `<a href="javascript:void(0)" class="read-more-plot" data-full="${displaykhasraNo}" data-toggle="tooltip" data-placement="top" title="${displaykhasraNo}"> Read More</a>`
        : ``}
</p>
        /* <p><strong>Plot No:</strong> ${displayPlotNo}</p>
       <p><strong>Khasra No:</strong> ${activity.khasra_no ?? '-'}</p>
       <p><strong>Colony:</strong> ${activity.colony_name ?? '-'}</p>
        */

        $("#result").append(`
            <div class="col-md-4 mb-3">
                <div class="noticeafter p-3 border rounded">
                    <p><strong>Name:</strong> ${activity.name ?? '-'}</p>

  ${hasValidValue(displayPlotNo)
                ? `<p><strong>Plot No:</strong> ${shortPlotNo}</p>`
 : ``}
${hasValidValue(displaykhasraNo)
    ? `
<p><strong>Khasra No:</strong>
<span class="plot-short">${shortkhasraNo}</span>
    <span class="plot-full d-none">${displaykhasraNo}</span>
    ${displaykhasraNo.length > 50
        ? `<a href="javascript:void(0)" class="read-more-plot" data-full="${displaykhasraNo}" data-toggle="tooltip" data-placement="top" title="${displaykhasraNo}"> Read More</a>`
        : ``}
</p>                    
      `
    : ``
}
  ${hasValidValue(activity.colony_name)
                ? `<p><strong>Colony:</strong> ${activity.colony_name}</p>`
 : ``}

                    <p><strong>Area/Locality/Town:</strong> ${activity.town ?? '-'}</p>
                    <p><strong>Tehsil:</strong> ${activity.tehsil ?? '-'}</p>
                    <p><strong>District:</strong> ${activity.city_name ?? '-'}</p>

                    

                    <p>
                        <strong>Address:</strong>
                        <span class="address-short">${shortAddress}</span>
                        <span class="address-full d-none">${fullAddress}</span>
                        ${fullAddress.length > 50
                            ? `<a href="javascript:void(0)" class="read-more-address" data-full="${safeFull}" data-toggle="tooltip" data-placement="top" title="${fullAddress}"> Read More</a>`
                            : ``}
                    </p>
                    <p> ${modalCodev}</p>
                </div>
            </div>
        `);
    });
   
}


function renderPagination(pagination, search) {

    if (!pagination || pagination.total_pages <= 1) {
        $("#pagination").html('');
        return;
    }

    const totalPages = pagination.total_pages;
    const currentPage = pagination.current_page;

    let html = `<ul class="pagination justify-content-center">`;

    // Previous
    if (currentPage > 1) {
        html += `
        <li class="page-item" style="cursor: pointer;">
            <a class="page-link page-btn" data-page="${currentPage - 1}">Previous</a>
        </li>`;
    }

    let startPage = Math.max(1, currentPage - 1);
    let endPage = Math.min(totalPages, currentPage + 1);

    // First page
    if (startPage > 1) {
        html += `
        <li class="page-item" style="cursor: pointer;">
            <a class="page-link page-btn" data-page="1">1</a>
        </li>`;
        if (startPage > 2) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
    }

    // Middle pages
    for (let i = startPage; i <= endPage; i++) {
        html += `
        <li class="page-item ${i === currentPage ? 'active' : ''}" style="cursor: pointer;">
            <a class="page-link page-btn" data-page="${i}">${i}</a>
        </li>`;
    }

    // Last page
    if (endPage < totalPages) {
        if (endPage < totalPages - 1) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
        html += `
        <li class="page-item" style="cursor: pointer;">
            <a class="page-link page-btn" data-page="${totalPages}">${totalPages}</a>
        </li>`;
    }

    // Next
    if (currentPage < totalPages) {
        html += `
        <li class="page-item" style="cursor: pointer;">
            <a class="page-link page-btn" data-page="${currentPage + 1}">Next</a>
        </li>`;
    }

    html += `</ul>`;
    $("#pagination").html(html);
}


function showSearchLoading() {
    $('#resultCount small').html('Searching records...');
}

function updateResultCount() {
    const visibleResults = $('.noticeafter').parent(':visible').length;
    let totalResults = window.totalResults || visibleResults;

    let countText = totalResults === 0
        ? 'No results found'
        : `Showing ${visibleResults} of ${totalResults} results`;

    $('#resultCount').find('small').html(countText);
}

 function selectcity(id) {
        $.ajax({
            url: "<?= base_url('welcome/city') ?>",
            type: "get",
            data: { state_id: id },
            success: function(data) {
                $('#city_id').html(data);
            }
        });
    }

function clearSearch() {
    $('#searchInput').val('');
    $('.noticeafter').parent().show();
    updateResultCount();
}

$(document).ready(function() {
    $('#bank_name').select2();
    $('#city_id').select2();

    selectcity($('#state_id').val());

     $('#state_id').on('change', function () {
    selectcity($(this).val());
  });

    $('#city_id').select2({
        placeholder: "Select City",
        allowClear: false,
        width: '100%'
    });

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

   


    $("#submit_btn").click(function(e) {

        $('.invalid').html('');
        $('.invalid_plot_no_or_khasra_no').html('');
        $('.invalid_district').html('');
        $('.invalid_accept').html('');

        /*if ($('#plot_no').val() === '' && $('#khasra_no').val() === '') {
            $('.invalid_plot_no_or_khasra_no').html('Either Plot No. or Khasra No. field is required.');
            return false;
        }*/

      /* if ($('#plot_or_khasra').val() === '') {
            $('.invalid_plot_no_or_khasra_no').html('Either Plot No. or Khasra No. field is required.');
            return false;
        }*/
        if ($('#city_id').val() == '') {
            $('.invalid').html('City field is required.');
            return false;
        }
        if ($("#iaccept").prop('checked') == false) {
            $('.invalid_accept').html('Accept');
            return false;
        }
        
        //var plot_no = $("#plot_no").val();
        //var khasra_no = $("#khasra_no").val();
        //var colony_name = $("#colony_name").val();
        //var town = $("#town").val();
        var plot_or_khasra = $("#plot_or_khasra").val();
        var colony_or_town = $("#colony_or_town").val();
        var city_id = $("#city_id").val();
        var iaccept = $("#iaccept").val();

//if (plot_no != '' || khasra_no != '' || colony_name != '' || tehsil != '' || city_id != '' || town != '') {
        if (plot_or_khasra != '' || colony_or_town != '' || city_id != '') {         
            //$("#submit_btn").prop("disabled", true);
$("#submit_btn").prop("disabled", true).html('<i class="fas fa-search search-animate" style="font-size:16px;"></i> Searching records...');

            $("#loadingtext").show();
            //$("#loadingGif").show();
            $("#result").html("");
            var realDataFound = false;

       
            $.ajax({
                type: "GET",
                url: "<?php echo base_url('get_serchcertificate'); ?>",
                data: {
                    //plot_no: plot_no,
                    //khasra_no: khasra_no,
                    //colony_name: colony_name,
                    //town: town,
                    plot_or_khasra: plot_or_khasra,
                    colony_or_town: colony_or_town,
                    city_id: city_id,

                },
                success: function(result) {
                   $("#submit_btn").prop("disabled", false).text("🔍 Start Property Verification");
                    //$("#submit_btn").prop("disabled", false)
                    $("#loadingtext").hide();
                    //$("#loadingGif").hide();
                    $('html, body').animate({
                        scrollTop: $('#result').offset().top - 100
                    }, 'slow');

                    //var rep = JSON.parse(result);

                    var rep = (typeof result === "string") ? JSON.parse(result): result;

                    if (rep.status === 'login_required') {

    // ALWAYS save before redirect
const formData = {
    //plot_no: $('#plot_no').val() || '',
    //khasra_no: $('#khasra_no').val() || '',
    //colony_name: $('#colony_name').val() || '',
    //town: $('#town').val() || '',
    state_id: $('#state_id').val() || '',
    city_id: $('#city_id').val() || '',
    plot_or_khasra: $('#plot_or_khasra').val() || '',
    colony_or_town: $('#colony_or_town').val() || '',
    iaccept: $('#iaccept').is(':checked') ? 1 : 0
};
console.log('Saving formData:', formData);
localStorage.setItem('auction_form_data', JSON.stringify(formData));
// redirect
window.location.href = rep.redirect;
return;
}

                    window.totalResults = rep.data['pagination'].total_records;
        

                    if (rep.data['filter'] != null && typeof rep.data['filter'] != 'undefined' && rep.data['filter'].length > 0) {
                        Object.keys(rep.data['filter']).map(function(i) {
                            if (rep.data['filter'][i] != null && typeof rep.data['filter'] != 'undefined' && rep.data['filter'] != null) {
                                Object.keys(rep.data['filter'][i]).map(function(j) {
                                    var activity = rep.data['filter'][i][j];
                                    realDataFound = true;
                                    var displayPlotNo = activity.plot_no; // Show all plot numbers from DB
                                    var truncatedPlotNo = displayPlotNo.length > 50 ? displayPlotNo.substring(0, 50) + '...' : displayPlotNo;
                                    var address1 = activity.address.substring(0, 50);
                                    var tooltipTextAddress = activity.address;


                                  /*  var htmlCodeAddress = '<p><strong> Address: </strong>' + address1;
                                    if (activity.address.length > 50) {
                                        htmlCodeAddress += '<a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="' + tooltipTextAddress + '"> Read More</a>';
                                    }
                                    htmlCodeAddress += '</p>';*/

                                    var fullAddress = activity.address;
                                    var shortAddress = fullAddress.substring(0, 50);
                                    var safeFull = fullAddress.replace(/"/g, "&quot;").replace(/'/g, "&#39;");

                                    var htmlCodeAddress = '<p><strong> Address: </strong>' +'<span class="address-short">' + shortAddress + '</span>'+'<span class="address-full d-none">'+ fullAddress +'</span>';
                                    if (fullAddress.length > 50) {
                                        htmlCodeAddress +=
                                            '<a href="javascript:void(0)" class="read-more-address" ' +
                                            'data-full="' + safeFull + '" data-toggle="tooltip" data-placement="top" title="' + fullAddress + '"> Read More</a>';
                                    }
                                    htmlCodeAddress += '</p>';

                                    var tooltipTextkhasra_no = activity.khasra_no;
                                    var khasra_no1 = activity.khasra_no.substring(0, 50);                                    
                                    var htmlCodekhasra_no = '<p ><strong> Khasra No.: </strong>'+'<span class="plot-short">' + khasra_no1 + '</span>'+'<span class="plot-full d-none">'+ tooltipTextkhasra_no +'</span>';
                                    if (tooltipTextkhasra_no.length > 50) {
                                        htmlCodekhasra_no += '<a href="javascript:void(0)"  class="read-more-plot"'  +
                                            'data-full="' + tooltipTextkhasra_no + '" data-toggle="tooltip" data-placement="top" title="' + tooltipTextkhasra_no + '"> Read More</a>';
                                    }
                                    htmlCodekhasra_no += '</p>';
                
                                   //var htmlCodeplot_no = '<p><strong> Plot/Flat/Office/Shop No.: </strong>' +'<span class="plot-short">' + truncatedPlotNo + '</span>'+'<span class="plot-full d-none">'+ displayPlotNo +'</span>';
                                   /* if (displayPlotNo.length > 50) {
                                        htmlCodeplot_no +=
                                            '<a href="javascript:void(0)" class="read-more-plot"'  +
                                            'data-full="' + displayPlotNo + '" data-toggle="tooltip" data-placement="top" title="' + displayPlotNo + '" > Read More</a>';
                                    }*/
var htmlCodeplot_no ='';                                   
if (hasValidValue(activity.plot_no)) {
 var htmlCodeplot_no = '<p><strong> Plot/Flat/Office/Shop No.: </strong>' +'<span class="plot-short">' + truncatedPlotNo + '</span>'+'<span class="plot-full d-none">'+ displayPlotNo +'</span>';
}

var htmlCodekhasra_no = '';
if (hasValidValue(activity.khasra_no)) {
    var khasra_no1 = activity.khasra_no.substring(0, 50);
    var tooltipTextkhasra_no = activity.khasra_no;
    htmlCodekhasra_no = '<p ><strong> Khasra No.: </strong>'+'<span class="plot-short">' + khasra_no1 + '</span>'+'<span class="plot-full d-none">'+ tooltipTextkhasra_no +'</span>';

    if (tooltipTextkhasra_no.length > 50) {
    htmlCodekhasra_no += '<a href="javascript:void(0)"  class="read-more-plot"'  +
    'data-full="' + tooltipTextkhasra_no + '" data-toggle="tooltip" data-placement="top" title="' + tooltipTextkhasra_no + '"> Read More</a>';
     }
    htmlCodekhasra_no += '</p>';
}


var htmlcolony_name = '';

if (hasValidValue(activity.colony_name)) {
    htmlcolony_name ='<p><strong>Colony: </strong>' + activity.colony_name + '</p>';
}



                                  //  var htmlCodeplot_no = '<p><strong> Plot/Flat/Office/Shop No.: </strong><span class="plot-wrap" title="' + displayPlotNo + '">' + truncatedPlotNo + '</span></p>';
                                    var html = "<div class='col-md-4 m-auto'><div class='noticeafter'>";
                                    if (activity.source) {
                                        html += "<p><strong>Source: </strong>" + activity.source + "</p>";
                                    }
                                    html += "<p><strong>Name: </strong>" + activity.name + "</p>" + htmlCodeplot_no + " " + htmlCodekhasra_no +
                                        " " + htmlcolony_name +
                                        "<p><strong>Area/Locality/Town: </strong>" + activity.town +
                                        "</p><p><strong>Tehsil: </strong>" + activity.tehsil +
                                        "</p><p><strong>District: </strong>" + activity.city_name + "</p>" + htmlCodeAddress +
                                        "<div class='d-flex gap-2'><button type='button' class='btn btn-primary btn1' data-bs-toggle='modal' data-bs-target='#exampleModal_" + j +
                                        "'>Generate Report</button></div></div></div><div class='modal fade' id='exampleModal_" + j +
                                        "' tabindex='-1' aria-labelledby='exampleModalLabel' aria-hidden='true'><div class='modal-dialog modal-dialog-centered'><div class='modal-content'><div class='modal-header'><h5 class='modal-title' id='exampleModalLabel'>Contact Form</h5><button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button></div><form method='post' action='<?php echo base_url("certificate-contact")?>'>" +
                                        "<div class='modal-body'>" +
                                        "<input type='hidden' value='" + activity.id + "' name='property_id'>" +
                                        "<input type='hidden' value='" + displayPlotNo + "' name='sel_plot_no'>" +
                                        "<input type='hidden' value='" + activity.khasra_no + "' name='sel_khasra_no'>" +
                                        "<input type='hidden' value='" + activity.colony_name + "' name='sel_colony_name'>" +
                                        "<input type='hidden' value='" + activity.town + "' name='sel_town'>" +
                                        "<input type='hidden' value='" + activity.address + "' name='sel_address'>" +
                                        "<input type='hidden' value='" + activity.tehsil + "' name='sel_tehsil'>" +
                                        "<input type='hidden' value='" + activity.city_id + "' name='sel_city_id'>" +
                                        "<div class='form-group my-2'><label for='uname'>Name</label><input type='text' class='form-control' id='uname' placeholder='Enter name' name='uname' required></div>" +
                                        "<div class='form-group my-2'><label for='email'>Email <span class='text-danger' style='font-size:16px;'>*</span></label><input type='email' class='form-control' id='email' placeholder='Enter email' name='email' required></div>" +
                                        "<div class='form-group my-2'><label for='mobile'>Mobile <span class='text-danger' style='font-size:16px;'>*</span></label><input type='text' class='form-control' id='mobile' placeholder='Enter mobile' name='mobile' pattern='[1-9]{1}[0-9]{9}' required></div>" +
                                        "<div class='form-group my-2'><label for='purpose'>Purpose of Verification <span class='text-danger' style='font-size:16px;'></span></label>" +
                                        "<select class='form-control' name='purpose' id='purpose'>" +
                                        "<option value='' disabled selected>Select Purpose</option>" +
                                        "<option value='Purchase'>Purchase</option>" +
                                        "<option value='Sale'>Sale</option>" +
                                        "<option value='Loan'>Loan</option>" +
                                        "<option value='Legal Due Diligence'>Legal Due Diligence</option>" +
                                        "<option value='Other'>Other</option>" +
                                        "</select></div>" +
                                        "<span class='text-info' style='font-size:14px;color:#0A475F !important;'>Note: The verification report will be sent on email id and mobile no. entered by you!</span>" +
                                        "</div><div class='modal-footer border-top-0 d-flex justify-content-center'>" +
                                        "<button type='submit' class='btn btn-success'>Submit</button></div></form></div></div></div>";
                                    $("#result").append(html);
                                });
                            }
                            if (rep.data['filter'][i].length <= 0) {
                                generateFakeData();
                            }
                        });
                        // =================== CREATE PAGINATION BUTTONS ===================
var pagination = rep.data['pagination'];
var totalPages = pagination.total_pages;
var currentPage = pagination.current_page;

var pagination_html = `<nav><ul class="pagination justify-content-center">`;

if (currentPage > 1) {
    pagination_html += `<li class="page-item" style="cursor: pointer;"><a class="page-link page-btn" data-page="${currentPage - 1}">Previous</a></li>`;
}

let startPage = Math.max(1, currentPage - 2);
let endPage = Math.min(totalPages, currentPage + 2);

// Add first page link with ellipsis
if (startPage > 1) {
    pagination_html += `<li class="page-item" style="cursor: pointer;"><a class="page-link page-btn" data-page="1">1</a></li>`;
    pagination_html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
}

// Loop through small window range
for (let p = startPage; p <= endPage; p++) {
    pagination_html += `<li class="page-item ${p == currentPage ? 'active' : ''}" style="cursor: pointer;">
        <a class="page-link page-btn" data-page="${p}">${p}</a>
    </li>`;
}

// Add last page link with ellipsis
if (endPage < totalPages) {
    pagination_html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
    pagination_html += `<li class="page-item" style="cursor: pointer;"><a class="page-link page-btn" data-page="${totalPages}">${totalPages}</a></li>`;
}

if (currentPage < totalPages) {
    pagination_html += `<li class="page-item" style="cursor: pointer;"><a class="page-link page-btn" data-page="${currentPage + 1}">Next</a></li>`;
}

pagination_html += `</ul></nav>`;

$("#pagination").html(pagination_html);

                        addSearchFilter();
                    } else {
                        generateFakeData();
                    }

                    function generateFakeData() {
                        var searchedPlotNo = $("#plot_no").val().trim() || 'plot-123';
                        var searchedKhasraNo = $("#khasra_no").val().trim() || '456/7';
                        var searchedColony = $("#colony_name").val().trim() || 'Sample Colony';
                        var searchedTown = $("#town").val().trim() || 'Sample Town';
                        var searchedplotKhasraNo = $("#plot_or_khasra").val().trim() || '456/7';
                        var searchedcolonyTown = $("#colony_or_town").val().trim() || 'Sample Town';
                        var fakeActivity = {
                            id: 'fake_1',
                            name: 'Rajesh Kumar Sharma',
                            plot_no: searchedPlotNo,
                            khasra_no: searchedKhasraNo,
                            colony_name: searchedColony,
                            town: searchedTown,
                            tehsil: 'Central Tehsil',
                            plot_or_khasra: searchedplotKhasraNo,
                            colony_or_town: searchedcolonyTown,
                            city_name: 'Bhopal',
                            address: 'Near Main Market, Behind State Bank, Sample Area, Bhopal, Madhya Pradesh - 462001',
                            source: 'Revenue Department Records'
                        };
                        var modalId = 'exampleModal_fake_auto';
                        var modalHtml = "<div class='modal fade' id='" + modalId +
                            "' tabindex='-1' aria-labelledby='exampleModalLabel' aria-hidden='true'>" +
                            "<div class='modal-dialog modal-dialog-centered'>" +
                            "<div class='modal-content'><div class='modal-header'>" +
                            "<h5 class='modal-title' id='exampleModalLabel'>Contact Form</h5>" +
                            "<button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>" +
                            "</div><form method='post' action='<?php echo base_url("certificate-contact")?>'>" +
                            "<div class='modal-body'>" +
                            "<input type='hidden' value='" + fakeActivity.id + "' name='property_id'>" +
                            //"<input type='hidden' value='" + fakeActivity.plot_or_khasra + "' name='sel_plot_or_khasra'>" +
                            "<input type='hidden' value='" + fakeActivity.plot_no + "' name='sel_plot_no'>" +
                            "<input type='hidden' value='" + fakeActivity.khasra_no + "' name='sel_khasra_no'>" +
                            //"<input type='hidden' value='" + fakeActivity.colony_or_town + "' name='sel_colony_or_town'>" +
                            "<input type='hidden' value='" + fakeActivity.colony_name + "' name='sel_colony_name'>" +
                            "<input type='hidden' value='" + fakeActivity.town + "' name='sel_town'>" +
                            "<input type='hidden' value='" + fakeActivity.address + "' name='sel_address'>" +
                            "<input type='hidden' value='" + fakeActivity.tehsil + "' name='sel_tehsil'>" +
                            "<input type='hidden' value='1' name='sel_city_id'>" +
                            "<div class='form-group my-2'><label for='uname'>Name</label><input type='text' class='form-control' id='uname' placeholder='Enter name' name='uname' required></div>" +
                            "<div class='form-group my-2'><label for='email'>Email <span class='text-danger' style='font-size:16px;'>*</span></label><input type='email' class='form-control' id='email' placeholder='Enter email' name='email' required></div>" +
                            "<div class='form-group my-2'><label for='mobile'>Mobile <span class='text-danger' style='font-size:16px;'>*</span></label><input type='text' class='form-control' id='mobile' placeholder='Enter mobile' name='mobile' pattern='[1-9]{1}[0-9]{9}' required></div>" +
                            "<div class='form-group my-2'><label for='city'>City</label><input type='text' class='form-control' id='city' placeholder='Enter city' name='city' required></div>" +
                            "<div class='form-group my-2'><label for='purpose'>Purpose of Verification <span class='text-danger' style='font-size:16px;'>*</span></label>" +
                            "<select class='form-control' name='purpose' id='purpose' required>" +
                            "<option value='' disabled selected>Select Purpose</option>" +
                            "<option value='Purchase'>Purchase</option>" +
                            "<option value='Sale'>Sale</option>" +
                            "<option value='Loan'>Loan</option>" +
                            "<option value='Legal Due Diligence'>Legal Due Diligence</option>" +
                            "<option value='Other'>Other</option>" +
                            "</select></div>" +
                            "<div class='form-group my-2'><label for='address'>Address</label><textarea name='addressn' class='form-control' rows='3' cols='20' placeholder='Enter address'></textarea></div>" +
                            "<span class='text-info' style='font-size:14px;color:#0A475F !important;'>Note: The verification report will be sent on email id and mobile no. entered by you!</span>" +
                            "</div><div class='modal-footer border-top-0 d-flex justify-content-center'>" +
                            "<button type='submit' class='btn btn-success'>Submit</button></div></form></div></div></div>";
                        $('body').append(modalHtml);
                        $("#result").html(`
                            <div class="col-lg-12 col-md-12 m-auto text-center mt-3">
                                <div class="alert alert-warning">
                                    <h6><i class="fas fa-info-circle"></i> Property Verification</h6>
                                    <p class="mb-0">Your input has been successfully forwarded to our data bank. You will be redirected to Property detailed form in 5 seconds.</p>
                                </div>
                            </div>
                        `);
                        setTimeout(function() {
                            window.location.href = "<?= base_url('welcome/certificate_form') ?>";
                        }, 0);
                    }
                },
                error: function(result) {
                    alert('error');
                }
            });
        } else {
            alert("Either Plot No. or Khasra No. field is required.");
        }
    });

   /* function myFunction() {
        let plotField = document.getElementById("plot_no");
        let khasraField = document.getElementById("khasra_no");
        let plotValue = plotField.value.trim().toLowerCase();
        let khasraValue = khasraField.value.trim();
        plotField.value = plotValue;
        if (plotValue === '') {
            khasraField.placeholder = "Khasra No. (Eg. 1) *";
        } else {
            khasraField.placeholder = 'Khasra No.';
        }
        if (khasraValue === '') {
            plotField.placeholder = "Plot / Flat / Shop / Office No. (Eg. Plot-1) *";
        } else {
            plotField.placeholder = 'Plot / Flat / Shop / Office No. (Eg. Plot-1)';
        }
        document.getElementById("result").innerHTML = "";
    }*/

    function myFunction() {
    let field = document.getElementById("plot_or_khasra");
    let value = field.value.trim().toLowerCase();
    field.value = value;

    // Optional: dynamic placeholder
    if (value === '') {
        field.placeholder = "Plot / Flat / Shop / Office No. or Khasra No. (Eg. Plot-1 / 1) *";
    } else {
        field.placeholder = "Plot / Flat / Shop / Office No.";
    }

    document.getElementById("result").innerHTML = "";
}

 function validateColonyOrTown() {
        //const colony = document.getElementById('colony_name').value.trim();
        //const town = document.getElementById('town').value.trim();
        const colony_or_town = document.getElementById('colony_or_town').value.trim();
        const errorSpan = document.querySelector('.invalid_colony_or_town');
        if (colony_or_town === '') {
            errorSpan.textContent = 'Please enter either Colony Name or Town.';
            return false;
        } else {
            errorSpan.textContent = '';
            return true;
        }
    }

     $(document).ready(function() {
        $('#plot_or_khasra').on('input blur', myFunction);
        document.getElementById('colony_or_town').addEventListener('blur', validateColonyOrTown);
        document.querySelector('form').addEventListener('submit', function(e) {
            if (!validateColonyOrTown()) {
                e.preventDefault();
                document.getElementById('colony_or_town').focus();
            }
        });
    });

   /* $(document).ready(function() {
        $('#plot_no').on('input blur', myFunction);
        document.getElementById('colony_name').addEventListener('blur', validateColonyOrTown);
        document.getElementById('town').addEventListener('blur', validateColonyOrTown);
        document.querySelector('form').addEventListener('submit', function(e) {
            if (!validateColonyOrTown()) {
                e.preventDefault();
                document.getElementById('colony_name').focus();
            }
        });
    });*/

    $(document).on('shown.bs.modal', '.modal', function() {
        var $modal = $(this);
        var $form = $modal.find('form');

        if (!userData || Object.keys(userData).length === 0) {
            $form.prepend(
                '<div class="alert alert-info alert-dismissible fade show" role="alert">' +
                'Log in to autofill your details! <a href="<?php echo base_url('user-login'); ?>" class="alert-link">Click here to log in</a>.' +
                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
            );
            return;
        }

        $form.find('#uname').val(userData.uname);
        $form.find('#email').val(userData.email);
        $form.find('#mobile').val(userData.mobile);

        if (userData.city_id) {
            $.ajax({
                url: '<?php echo base_url("welcome/get_city_name"); ?>',
                type: 'GET',
                data: { city_id: userData.city_id },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        $form.find('#city').val(response.city_name);
                    }
                },
                error: function() {
                    console.log('Error fetching city name');
                }
            });
        }
    });


  $(document).on('submit', '.modal form', function(e) {
    if ($(this).data('checked')) {
        $(this).removeData('checked');
        return true;
    }
    e.preventDefault();
    var $form = $(this);
    var $submitButton = $form.find('button[type="submit"]');
    
    // Disable button and show loader indefinitely
    $submitButton.prop('disabled', true).html('<span class="loader"></span> Submitting...');

    $.ajax({
        url: '<?= base_url('subscription/check_free_certificate_limit'); ?>',
        type: 'POST',
        data: {
            '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
        },
        dataType: 'json',
        success: function(response) {
            console.log('AJAX Success:', response); // Log response for debugging
            // Loader persists; no restoration of button state
            if (response.status === 'success') {
                $form.data('checked', true);
                $form.submit(); // Proceed with form submission
            } else if (response.status === 'error' && (
                (response.message && response.message.indexOf('free certificate unlock limit') !== -1) ||
                (response.message && response.message.indexOf('No active subscription found') !== -1)
            )) {
                $form.data('checked', true);
                $form.submit(); // Proceed with form submission
            } else {
                console.warn('Error response:', response.message);
                alert(response.message || 'Error processing your request.');
            }
        },
        error: function(xhr, status, error) {
            console.error('AJAX error:', {
                status: status,
                error: error,
                responseText: xhr.responseText
            }); // Detailed error logging
            alert('Error processing your request. Check the console for details.');
        },
        complete: function() {
            // Re-initialize Select2 for city dropdown to ensure it remains functional
            $('#city_id').select2({
                placeholder: "Select City",
                allowClear: false,
                width: '100%'
            });
            console.log('AJAX request completed, loader persists. Use restoreSubmitButton() to revert manually.');
        }
    });
});

// Function to manually restore the submit button (for debugging or specific cases)
window.restoreSubmitButton = function() {
    $('.modal form').find('button[type="submit"]').prop('disabled', false).text('Submit');
    console.log('Submit button restored manually.');
};
$(document).on("click", ".page-btn", function () {
    let page = $(this).data("page");

    $("#result").html("<h4 class='text-center'>Loading...</h4>");

    $.ajax({
        type: "GET",
        url: "<?php echo base_url('get_serchcertificate'); ?>",
        data: {
           // plot_no: $("#plot_no").val(),
           // khasra_no: $("#khasra_no").val(),
            //colony_name: $("#colony_name").val(),
           // town: $("#town").val(),
            plot_or_khasra: $("#plot_or_khasra").val(),
            colony_or_town: $("#colony_or_town").val(),
            city_id: $("#city_id").val(),
            page: page,
            per_page: 12
        },
        success: function(result) {
            $("#result").html("");
            $("#pagination").html("");

          //  var rep = JSON.parse(result);

 var rep = (typeof result === "string") ? JSON.parse(result): result;

                   if (rep.status === 'login_required') {

    // ALWAYS save before redirect
const formData = {
    //plot_no: $('#plot_no').val() || '',
    //khasra_no: $('#khasra_no').val() || '',
    //colony_name: $('#colony_name').val() || '',
    //town: $('#town').val() || '',
    state_id: $('#state_id').val() || '',
    city_id: $('#city_id').val() || '',
    plot_or_khasra: $('#plot_or_khasra').val() || '',
    colony_or_town: $('#colony_or_town').val() || '',
    iaccept: $('#iaccept').is(':checked') ? 1 : 0
};

console.log('Saving formData:', formData);
localStorage.setItem('auction_form_data', JSON.stringify(formData));
window.location.href = rep.redirect;
return;

}

            window.totalResults = rep.data['pagination'].total_records;
        

            // -------- Re-render results here (copied from original loop) --------
            Object.keys(rep.data['filter']).map(function(i) {
                if (rep.data['filter'][i] != null && typeof rep.data['filter'][i] != 'undefined') {
                    Object.keys(rep.data['filter'][i]).map(function(j) {

                        var activity = rep.data['filter'][i][j];
                        var displayPlotNo = activity.plot_no;
                        var truncatedPlotNo = displayPlotNo.length > 50 ? displayPlotNo.substring(0, 50) + '...' : displayPlotNo;

                        var address1 = activity.address.substring(0, 50);
                        var tooltipTextAddress = activity.address;
                        var fullAddress = activity.address;
                        var shortAddress = fullAddress.substring(0, 50);
                        var safeFull = fullAddress.replace(/"/g, "&quot;").replace(/'/g, "&#39;");

                        var displaykhasraNo = activity.khasra_no;
                        var truncatedkhasraNo = displaykhasraNo.length > 50 ? displaykhasraNo.substring(0, 50) + '...' : displaykhasraNo;
                        

                        var html = "<div class='col-md-4 m-auto'><div class='noticeafter'>";

                        html += "<p><strong>Name: </strong>" + activity.name + "</p>";

                     
if (hasValidValue(truncatedPlotNo)) {
    html += "<p><strong>Plot: </strong>" + truncatedPlotNo + "</p>";
}
if (hasValidValue(activity.khasra_no)) {
 html +='<p><strong> Khasra No.: </strong>' +'<span class="plot-short">' + truncatedkhasraNo + '</span>'+'<span class="plot-full d-none">'+ displaykhasraNo +'</span>';
   if (displaykhasraNo.length > 50) {
                               html +='<a href="javascript:void(0)" class="read-more-plot"' +
        'data-full="' + displaykhasraNo + '" data-toggle="tooltip" data-placement="top" title="' + displaykhasraNo + '"> Read More</a>';
                        }
}

if (hasValidValue(activity.colony_name)) {
    html += "<p><strong>Colony: </strong>" + activity.colony_name + "</p>";
}

                       /* html += "<p><strong>Plot: </strong>" + truncatedPlotNo + "</p>";
                         html +='<p><strong> Plot/Flat/Office/Shop No.: </strong>' +'<span class="plot-short">' + truncatedPlotNo + '</span>'+'<span class="plot-full d-none">'+ displayPlotNo +'</span>';
                        if (displayPlotNo.length > 50) {
                               html +='<a href="javascript:void(0)" class="read-more-plot"' +
        'data-full="' + displayPlotNo + '" data-toggle="tooltip" data-placement="top" title="' + displayPlotNo + '"> Read More</a>';
                        }
                        html +='<p><strong> Khasra No.: </strong>' +'<span class="plot-short">' + truncatedkhasraNo + '</span>'+'<span class="plot-full d-none">'+ displaykhasraNo +'</span>';
                        if (displaykhasraNo.length > 50) {
                               html +='<a href="javascript:void(0)" class="read-more-plot"' +
        'data-full="' + displaykhasraNo + '" data-toggle="tooltip" data-placement="top" title="' + displaykhasraNo + '"> Read More</a>';
                        }
                        html += "<p><strong>Khasra: </strong>" + activity.khasra_no + "</p>";
                        html += "<p><strong>Colony: </strong>" + activity.colony_name + "</p>";*/




                        html += "<p><strong>Town: </strong>" + activity.town + "</p>";
                        html += "<p><strong>Tehsil: </strong>" + activity.tehsil + "</p>";
                        html += "<p><strong>District: </strong>" + activity.city_name + "</p>";


                         html += '<p><strong>Address: </strong>'+'<span class="address-short">' + shortAddress + '</span>'+'<span class="address-full d-none">'+ fullAddress +'</span>';
                        if (fullAddress.length > 50) {
                        html +='<a href="javascript:void(0)" class="read-more-address" ' +
        'data-full="' + safeFull + '" data-toggle="tooltip" data-placement="top" title="' + safeFull + '"> Read More</a>';
                        }
                        html +="</p>";

                         html +="<div class='d-flex gap-2'><button type='button' class='btn btn-primary btn1' data-bs-toggle='modal' data-bs-target='#exampleModal_" + j +
                                        "'>Generate Report</button></div></div></div><div class='modal fade' id='exampleModal_" + j +
                                        "' tabindex='-1' aria-labelledby='exampleModalLabel' aria-hidden='true'><div class='modal-dialog modal-dialog-centered'><div class='modal-content'><div class='modal-header'><h5 class='modal-title' id='exampleModalLabel'>Contact Form</h5><button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button></div><form method='post' action='<?php echo base_url("certificate-contact")?>'>" +
                                        "<div class='modal-body'>" +
                                        "<input type='hidden' value='" + activity.id + "' name='property_id'>" +
                                        "<input type='hidden' value='" + displayPlotNo + "' name='sel_plot_no'>" +
                                        "<input type='hidden' value='" + activity.khasra_no + "' name='sel_khasra_no'>" +
                                        "<input type='hidden' value='" + activity.colony_name + "' name='sel_colony_name'>" +
                                        "<input type='hidden' value='" + activity.town + "' name='sel_town'>" +
                                        "<input type='hidden' value='" + activity.address + "' name='sel_address'>" +
                                        "<input type='hidden' value='" + activity.tehsil + "' name='sel_tehsil'>" +
                                        "<input type='hidden' value='" + activity.city_id + "' name='sel_city_id'>" +
                                        "<div class='form-group my-2'><label for='uname'>Name</label><input type='text' class='form-control' id='uname' placeholder='Enter name' name='uname' required></div>" +
                                        "<div class='form-group my-2'><label for='email'>Email <span class='text-danger' style='font-size:16px;'>*</span></label><input type='email' class='form-control' id='email' placeholder='Enter email' name='email' required></div>" +
                                        "<div class='form-group my-2'><label for='mobile'>Mobile <span class='text-danger' style='font-size:16px;'>*</span></label><input type='text' class='form-control' id='mobile' placeholder='Enter mobile' name='mobile' pattern='[1-9]{1}[0-9]{9}' required></div>" +
                                        "<div class='form-group my-2'><label for='purpose'>Purpose of Verification <span class='text-danger' style='font-size:16px;'></span></label>" +
                                        "<select class='form-control' name='purpose' id='purpose'>" +
                                        "<option value='' disabled selected>Select Purpose</option>" +
                                        "<option value='Purchase'>Purchase</option>" +
                                        "<option value='Sale'>Sale</option>" +
                                        "<option value='Loan'>Loan</option>" +
                                        "<option value='Legal Due Diligence'>Legal Due Diligence</option>" +
                                        "<option value='Other'>Other</option>" +
                                        "</select></div>" +
                                        "<span class='text-info' style='font-size:14px;color:#0A475F !important;'>Note: The verification report will be sent on email id and mobile no. entered by you!</span>" +
                                        "</div><div class='modal-footer border-top-0 d-flex justify-content-center'>" +
                                        "<button type='submit' class='btn btn-success'>Submit</button></div></form></div></div></div>";

                       // html += "</div></div>";

                        $("#result").append(html);
                    });
                }
            });
            addSearchFilter();
            updateResultCount();

            // -------- Pagination Buttons Rendering --------
            var pagination = rep.data['pagination'];
            var totalPages = pagination.total_pages;
            var currentPage = pagination.current_page;

            var pagination_html = `<nav><ul class="pagination justify-content-center">`;

            if (currentPage > 1) {
                pagination_html += `<li class="page-item" style="cursor: pointer;"><a class="page-link page-btn" data-page="${currentPage - 1}">Previous</a></li>`;
            }

            /*for (var p = 1; p <= totalPages; p++) {
                pagination_html += `<li class="page-item ${p == currentPage ? 'active' : ''}">
                    <a class="page-link page-btn" data-page="${p}">${p}</a>
                </li>`;
            }

            if (currentPage < totalPages) {
                pagination_html += `<li class="page-item"><a class="page-link page-btn" data-page="${currentPage + 1}">Next</a></li>`;
            }*/

                 let startPage = Math.max(1, currentPage - 2);
            let endPage = Math.min(totalPages, currentPage + 2);

            // Add first page link with ellipsis
            if (startPage > 1) {
                pagination_html += `<li class="page-item" style="cursor: pointer;"><a class="page-link page-btn" data-page="1">1</a></li>`;
                pagination_html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
            }


                // Loop through small window range
                for (let p = startPage; p <= endPage; p++) {
                    pagination_html += `<li class="page-item ${p == currentPage ? 'active' : ''}" style="cursor: pointer;">
                        <a class="page-link page-btn" data-page="${p}">${p}</a>
                    </li>`;
                }

                // Add last page link with ellipsis
                if (endPage < totalPages) {
                    pagination_html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
                    pagination_html += `<li class="page-item"  style="cursor: pointer;"><a class="page-link page-btn" data-page="${totalPages}">${totalPages}</a></li>`;
                }

                if (currentPage < totalPages) {
                    pagination_html += `<li class="page-item" style="cursor: pointer;"><a class="page-link page-btn" data-page="${currentPage + 1}">Next</a></li>`;
                }

            pagination_html += `</ul></nav>`;
            $("#pagination").html(pagination_html);

        }
    });

    $('html, body').animate({ scrollTop: $("#result").offset().top - 100 }, "slow");
});


});


/*$(document).on("click", ".read-more-address", function () {
    var full = $(this).attr("data-full");
    // find the short address span and replace its text
    var container = $(this).closest('p').find('.address-short');
    container.text(full);   // Replace the short address
    $(this).remove();       // Remove Read More link
});*/


$(document).on("click", ".read-more-address", function () {
    let p = $(this).closest("td");

    p.find(".address-short").toggleClass("d-none");
    p.find(".address-full").toggleClass("d-none");

    $(this).text(
        $(this).text().trim() === "Read More" ? "Read Less" : "Read More"
    );
});


$(document).on("click", ".read-more-plot", function () {
    let p = $(this).closest("td");

    p.find(".plot-short").toggleClass("d-none");
    p.find(".plot-full").toggleClass("d-none");

    $(this).text(
        $(this).text().trim() === "Read More" ? "Read Less" : "Read More"
    );
});


// AUTO RESTORE SEARCH AFTER LOGIN
document.addEventListener("DOMContentLoaded", function () {
    const savedData = localStorage.getItem("auction_form_data");

    if (savedData) {
        const form = JSON.parse(savedData);
         $('#iaccept').prop('checked', form.iaccept == 1);

        $('#state_id').val(form.state_id);
        $('#city_id').val(form.city_id);
       // $('#plot_no').val(form.plot_no);
       // $('#khasra_no').val(form.khasra_no);
       // $('#colony_name').val(form.colony_name);
        //$('#town').val(form.town);
        $('#plot_or_khasra').val(form.plot_or_khasra);
        $('#colony_or_town').val(form.colony_or_town);
        $('#iaccept').val(form.iaccept);

// Load city and apply AFTER ajax completes
/*selectcity(form.state_id, function() {
    $('#city_id').val(form.city_id).trigger('change');
});*/


setTimeout(() => {
   // SearchAuctionNotice();
   $('#submit_btn').trigger('click');
    localStorage.removeItem("auction_form_data");
}, 800);


    }
});

document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('procleeSampleBtn');

    if (btn) {
        btn.addEventListener('click', function () {

            fetch("<?= base_url('welcome/sampleReportClick_pc') ?>", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    report_type: "Proclee_Varification_SAMPLE"
                })
            }).catch(err => console.error(err));

        });
    }
});
</script>