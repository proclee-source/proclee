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
  /* background-color: #2196F3; */
  /*padding: 10px;*/
}
.grid-item {
  background-color: rgba(255, 255, 255, 0.8);
  border: 1px solid #dddd;
  padding: 10px;
  font-size: 35px;
  text-align: center;
  color:#0a475f;
  line-height: 28px;
    font-family: 'Poppins';
  
}
.grid-item h5{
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

.grid-img{
  text-align:center!important;
    padding-bottom: 14px;
}
/*.hide{*/
/*        display:none!important;*/
/*    }*/
.services_title{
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
     -webkit-line-clamp: 9!important; 
     -webkit-box-orient: vertical; 
}
.services .unordered .hover {
    padding-top: 2rem!important;
}
.card-img img {
    height: 112px;
    width: 112px;
}
</style>
<section class="banner_section">
    <div class="container">
        <h2>Certificate</h2>
     <div id="main">
      <div class="content">
        <ul class="breadcrumb comman">
          <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
          <li><a href="#">Certificate</a></li>
        </ul>
      </div>
     </div>
    </div>
</section>
<section class="search_notice" id="">
  <div class="container">
       <div class="row">
            <div class="col-lg-5">
              <div class="heading">
                  <h2>Search Certificate</h2>
                </div>
              <form class="formsection m-auto" method="post">
                <?= csrftoken() ?>
                   <div class="row">
                      <div class="col-lg-12">
                          <div class="form-group mb-3">
                               <input type="text"  class="form-control" name="plot_no" id="plot_no" placeholder="Plot No." >
                          </div>
                      </div>
                       <div class="col-lg-12">
                          <div class="form-group mb-3">
                            <input type="text"  class="form-control" name="khasra_no" id="khasra_no" placeholder="Khasra No.">
                          </div>
                      </div>
                      <div class="col-lg-12">
                          <div class="form-group mb-3">
                            <input  type="text"  class="form-control" name="name" id="name" placeholder="Name">
                          </div>
                      </div>
                     
                      <div class="col-lg-12">
                          <div class="form-group mb-3">
                               <input type="text"  class="form-control" placeholder="Colony Name" name="colony_name" id="colony_name"> 
                          </div>
                      </div>
                      <div class="col-lg-12">
                          <div class="form-group mb-3">
                               <input type="text"  class="form-control" placeholder="Address" name="address" id="address"> 
                          </div>
                      </div>
                      <div class="col-lg-12">
                          <div class="form-group mb-3">
                               <input type="text"  class="form-control" placeholder="Tehsil" name="tehsil" id="tehsil"> 
                          </div>
                      </div>
                      <div class="col-lg-12">
                          <div class="form-group mb-3">
                               <input type="text"  class="form-control" placeholder="District" name="district" id="district"> 
                          </div>
                      </div>
                      <div class="col-lg-12">
                        <div id="loadingGif" style="display:none" ><img src="./assets/images/85891-search.gif" style="width: 28%;"></div>
                        <button type="button" class="btn" id="submit_btn">Search</button>
                      </div>
                  </div>
              </form>
                
            </div>
            <div class="col-lg-7 services">
         <div class="heading ">
        <h2 style="">How it Works ?</h2>
    </div>
    <div class="container ">
        <div class="row">
                        <div class="col-12 col-lg-6 col-md-6 mb-2 mb-lg-0">
                            <a class="wrap-href" href="<?= base_url('legal/act-laws') ?>" target="">
                                <div class="unordered">
                                    <div class="card-img">
                                        <img src="<?=base_url()."allimgs/fill_form.png" ?>"  class="img-fluid" alt="" width="80">
                                    </div>
                                    <div class="card-heading"><h5 class="services_title">Fill Basic property address form</h5></div>

                                    <div class="d-flex flex-column hover justify-content-center">
                                        <!--<p class="hover-title">title</p>-->
                                        <p>Fill basic form such as Plot No., Khasra No., Colony Name, Locality, Village, Tehsil & District for proper and correct property verification certificate.</p>
                                        <div class="">
                                            
                                            <span class="hover-img-arrow-box">
                                            
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-12 col-lg-6 col-md-6 mb-2 mb-lg-0">
                            <a class="wrap-href" href="<?= base_url('legal/act-laws') ?>" target="">
                                <div class="unordered">
                                    <div class="card-img">
                                        <img src="<?=base_url()."allimgs/select_add.png" ?>" width="80" class="img-fluid" alt="">
                                    </div>
                                    <div class="card-heading"><h5 class="services_title">Select Your Address</h5></div>
                                    
                                    <div class="d-flex flex-column hover justify-content-center">
                                        <!--<p class="hover-title">title</p>-->
                                        <p>Select your proper address from the identical address list displayed</p>
                                        <div class="">
                                         
                                            <span class="hover-img-arrow-box">
                                            
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                         <div class="col-12 col-lg-6 col-md-6 mb-2 mb-lg-0">
                            <a class="wrap-href" href="<?= base_url('legal/act-laws') ?>" target="">
                                <div class="unordered">
                                    <div class="card-img">
                                        <img src="<?=base_url()."allimgs/basic_detail.png" ?>" width="80"  class="img-fluid" alt="">
                                    </div>
                                    <div class="card-heading"><h5 class="services_title">Fill Basic Details</h5></div>
                                    
                                    <div class="d-flex flex-column hover justify-content-center">
                                        <!--<p class="hover-title">title</p>-->
                                        <p>Fill out basic personal details for proper delivery of property verification certificate</p>
                                        <div class="">
                                            
                                            <span class="hover-img-arrow-box">
                                            
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                         <div class="col-12 col-lg-6 col-md-6 mb-2 mb-lg-0">
                            <a class="wrap-href" href="<?= base_url('legal/act-laws') ?>" target="">
                                <div class="unordered">
                                    <div class="card-img">
                                        <img src="<?=base_url()."allimgs/payment.png" ?>"  class="img-fluid" width="80" alt="">
                                    </div>
                                    <div class="card-heading"><h5 class="services_title">Payment</h5></div>
                                    
                                    <div class="d-flex flex-column hover justify-content-center">
                                        <!--<p class="hover-title">title</p>-->
                                        <p>Then go to payment gateway and after successful payment, then you will get SMS and mail immediately for generation of property verification certificate and in a short while, your certificate will be delivered.</p>
                                        <div class="">
                                            
                                            <span class="hover-img-arrow-box">
                                            
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        </div>
    </div>
            </div>
            
            <div id="result">
                    
                </div>
      </div>
 </div>
</section>

<style>

  
</style>
<?php $this->load->view('front/footer'); ?>
<script>
  $('#myModal').modal({
    backdrop: 'static',
    keyboard: false
})
</script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.14.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script type="text/javascript">
$("#submit_btn").click(function(e) {
  var plot_no=$("#plot_no").val();
  var khasra_no=$("#khasra_no").val();
  var name=$("#name").val();
  var colony_name=$("#colony_name").val();
  var address=$("#address").val();
  var tehsil=$("#tehsil").val();
  var district=$("#district").val();
  if(plot_no!='' || khasra_no!='' || name!='' || colony_name!='' || address!='' || tehsil!='' || district!=''){
    //   $("#submit_btn").addClass('hide');
    // $('#result').load(document.URL + ' #result');
    $("#submit_btn").prop("disabled", true);
    $("#loadingGif").show();
    $.ajax({
        type: "GET",
        url: "<?php echo base_url('get_serchcertificate'); ?>",
        data: {plot_no:plot_no,khasra_no:khasra_no,name:name,colony_name:colony_name,
          address:address,tehsil:tehsil,district:district}, 
        success: function(result) {
            $("#submit_btn").prop("disabled", false);
            $("#loadingGif").hide();
            $('html, body').animate({ scrollTop: $('#result').offset().top - 100 }, 'slow');
            
            $("#result").html(result);
            
        //     setTimeout(function() {
        //     $("#submit_btn").removeClass('hide');
        // },1000);
          //  console.log(result);
        },
        error: function(result) {
            alert('error');
        }
    });
  }else{
    alert("please enter at least one input value");
  }
    // e.preventDefault();

});
</script>