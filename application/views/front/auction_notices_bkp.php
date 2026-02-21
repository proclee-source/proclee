<?php $this->load->view('front/header'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
<style>
    .select2-container--default .select2-selection--single {
   
    border: 1px solid #ced4da!important;
    
}
.select2-container .select2-selection--single {
    
    height: 36px!important;
    padding-top: 3px;
}
</style>
<section class="banner_section">
    <div class="container">
        <h2><?= $aboutdetail->title ?></h2>
     <div id="main">
      <div class="content">
        <ul class="breadcrumb comman">
          <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
          <li><a href="<?= base_url('legal') ?>">Legal</a></li>
        <li><a href="<?= current_url() ?>"><?= $aboutdetail->title ?></a></li>
        </ul>
      </div>
     </div>
    </div>
</section>


<section class="legal_section" id="singleservice">
    <div class="container">
            <div class="row mb-lg-5 mb-2">
                <div class="col m-auto">
                    <p class="desc"><?= $aboutdetail->description ?></p>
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
<section class="search_notice" id="">
  <div class="container">
    <div class="row">
           <div class="col-lg-12">
              <div class="heading">
                  <h2>Search Auction Notices</h2>
                   <p>Fill up the basic property details as mentioned below</p>
                </div>
              <div class="formsection m-auto" >
                  <input type="hidden" name="categoryname" id="cat" value="">
                   <div class="row">
                     <div class="col-lg-6">
                          <div class="form-group mb-3">
                              <input type="text" name="name" id="borrower_name" placeholder="Borrower Name *" class="form-control">
                              <span class="text-danger invalid"></span>
                          </div>
                      </div>
                       <div class="col-lg-6">
                          <div class="form-group mb-3">
                               <select class="form-select" name="bank_name" id="bank_name" required>
                                   
                                     <option value="">Bank Name</option>
                                     <?php if (!empty($bank)) {
                                      foreach($bank as $value) { ?>
                                        <option value="<?= $value->bank_name ?>"><?= $value->bank_name ?></option>
                                      <?php } }?>
                               </select>
                               <span class="text-danger invalid"></span>
                          </div>
                      </div>
                      
                      <div class="col-lg-6">
                          <div class="form-group mb-3">
                            <select class="form-control" name="state_id" id="state_id" onfocus="selectcity(this.value)">
                              <?php if (!empty($statedata)) {
                              foreach($statedata as $value) { ?>
                                <option  value="<?= $value->st_id ?>"><?= $value->st_name ?></option>
                              <?php } }?>
                            </select>
                          </div>
                      </div>
                      <div class="col-lg-6">
                          <div class="form-group mb-3">
                            <select class="form-select" onclick="selectcity($('#state_id').val())" name="city_id" id="city_id">
                              <option value="">Select City</option>
                            </select>
                            <span class="text-danger invalid"></span>
                          </div>
                      </div>
                      
                      <div class="col-lg-6">
                          <div class="form-group mb-3">
                               <input type="text" class="form-control datepicker" name="from_date" id="from_date" placeholder="Date of Notice (From)" value="">
                          </div>
                      </div>
                      <div class="col-lg-6">
                          <div class="form-group mb-3">
                               <input type="text" class="form-control datepicker" name="to_date" id="to_date" placeholder="Date of Notice (To)" value="">
                          </div>
                      </div>
                      <div class="col-lg-4">
                          <div class="form-group mb-3">
                               <input class="form-control" id="plot_no" placeholder="Plot / Flat / Shop / Office No. (Eg. Plot-1) *" name="plot_no"> 
                               <span class="text-danger invalid"></span>
                          </div>
                      </div>
                      <div class="col-lg-4">
                          <div class="form-group mb-3">
                               <input class="form-control" id="khasra_no" placeholder="Khasra No. *" name="khasra_no"> 
                               <span class="text-danger invalid"></span>
                          </div>
                      </div>
                      <div class="col-lg-4">
                          <div class="form-group mb-3">
                               <input class="form-control" id="colony_name" placeholder="Colony Name" name="colony_name"> 
                          </div>
                      </div>
                      <div class="col-lg-6">
                          <div class="form-group mb-3">
                               <input class="form-control" id="area" placeholder="Area / Locality / Town" name="area"> 
                          </div>
                      </div>
                      <div class="col-lg-6">
                          <div class="form-group mb-3">
                               <input class="form-control" id="tehsil" placeholder="Tehsil" name="tehsil"> 
                          </div>
                      </div>

                      <div class="col-lg-12">
                          <div class="form-group mb-3">
                               <textarea class="form-control" placeholder="Address" id="address" name="address"></textarea> 
                          </div>
                      </div>
                      <div class="col-lg-12 d-sm-flex">
                        <p class="mb-sm-2 mb-0"><strong>Search By:</strong></p>
                          <div class="ms-sm-3 form-group mb-0">
                            <span class="">
                              <input type="radio" name="word" id="match_word_any" value="anyword"> Matches on any word</span> 
                          </div>
                          <div class="ms-sm-3 form-group mb-1">
                            <span class="">
                              <input type="radio" checked name="word" id="match_word_any" value="exactword"> An exact phrase match</span> 
                          </div>
                      </div>
                      <div class="col-lg-12">
                        <button class="btn" id="submit_btn" onclick="SearchAuctionNotice()">Search</button>
                        <span id="loadingGif" style="display:none;"><img  src="<?= base_url() ?>assets/images/85891-search.gif" style=" width: 96px; height: 90px; padding: 5px 0px 0px 0px;"></span>
                      </div>
                  </div>
              </div>
             
              <div class="view-noticeafter">
                  
              </div>
              
            </div>
     </div>
  
    </div>
</section>
<!-- view notice -->
<div class="modal fade" id="viewnotice" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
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

<script type="text/javascript">
    $(document).ready(function() {
        //$('#name').select2();
        $('#bank_name').select2();
        $('#city_id').select2();
    });

    function selectcity(id){
          $.ajax({
            url: "<?= base_url('welcome/city') ?>",
            type: "get",
            data: {state_id:id},
            success: function(data){
                
              $('#city_id').html(data);
            }
      });
  }
function SearchAuctionNotice(){
     $('.invalid').html('');
    if($('#borrower_name').val()==''){
        $('#borrower_name').siblings('.invalid').html('Borrower name field is required.');
        return false;
    }
    if(($('#plot_no').val()=='') && ($('#khasra_no').val()=='')){
        $('#plot_no').siblings('.invalid').html('Plot No. field is required.');
        $('#khasra_no').siblings('.invalid').html('Khasra No. field is required.');
        return false;
    }
    if($('#city_id').val()==''){
        $('#city_id').siblings('.invalid').html('City field is required.');
        return false;
    }
    // if($('#bank_name').val()==''){
    //     $('#bank_name').siblings('.invalid').html('Bank name field is required.');
    //     return false;
    // }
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
    var tehsil = $('#tehsil').val();
    var word = $('input[name="word"]:checked').val();
    // $('.view-noticeafter').load(document.URL + ' .view-noticeafter');
    $("#submit_btn").prop("disabled", true);
    $("#loadingGif").show();
    
    $.ajax({
        url:'<?= base_url('welcome/search_auction') ?>',
        type:'GET',
        data:{
            b_name:brrow_name,
            bank_name:bank,
            state_id:state,
            city_id:city,
            from_date:f_date,
            to_date:to_date,
             plot_no:plot_no,
            khasra_no:khasra_no,
            colony_name:colony_name,
            area:area,
            tehsil:tehsil,
            word_type:word,
        },
        success:function(data){
            $("#submit_btn").prop("disabled", false);
            $("#loadingGif").hide();
            $('.view-noticeafter').html(data);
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
function viewnotice(id,detailtype){
  $.ajax({
    url:'<?= base_url('welcome/viewauction') ?>',
    type:'GET',
    data:{id:id,detailtype:detailtype},
    success:function(data){
      $('#viewnotice .modal-body').html(data);
      var myModal = new bootstrap.Modal(document.getElementById('viewnotice'), {
        keyboard: false
      })
      myModal.show();

    }
  })
}
selectcity($('#state_id').val());
</script>