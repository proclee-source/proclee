<?php  $this->load->view('front/header'); ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.theme.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.transitions.css">
 
<style>
    section.banner_section h4{
        text-align: left!important;
        color: #0a475f;
    font-family: 'Gilroy';
    font-size: 1.5rem;
    font-weight: 700;
    }
    section.banner_section h5{
        font-size: 19px;
    margin-block-start: 0em;
    margin-block-end: 0em;
    text-align: center;
    padding-bottom: 15px;
    line-height: 1.4;
    padding-left: 5px;
    padding-right: 5px;
    color: #7A7A7A;
    }
    section.banner_section h6{
    margin-block-start: 0em;
    margin-block-end: 0em;
    text-align: center;
    line-height: 1.4;
    padding-left: 5px;
    padding-right: 5px;
    color: #0a475f;
    font-weight:bold;
    }
    section.banner_section ul.breadcrumb{
        /* justify-content: left!important; */
    }
    .banner_li{
        font-weight:bold;
        color:#0a475f;
        padding: 12px;
    font-size: 20px;
    }
    .banner_form{
    background: white;
    padding: 20px 16px;
    border-radius: 10px;
    box-shadow: 0px 30px 60px 0px rgb(164 172 179 / 20%);

    }

    section.banner_section button.btn.btn-block.btn-primary {
    width: 100%!important;
}
section.services {
    /* padding: 21px 0px 40px 0px; */
}
section.banner_section {
    padding-top: 60px;
    padding-bottom:60px;
}
/*.grid-container {*/
/*  display: grid;*/
/*  grid-template-columns: auto auto auto;*/
/*  padding: 10px;*/
/*}*/
.grid {
  background-color: rgba(255, 255, 255, 0.8);
  border: 1px solid #dddd;
  padding: 20px;
  font-size: 35px;
  text-align: center;
  color:#0a475f;
  line-height: 28px;
    font-family: 'Poppins';
  
}
.grid h5{
    font-weight: 600;
    font-family: 'Gilroy';
    

}
.grid:nth-child(odd) {
    background-color: #F7F8FA;
}
.grid:hover {
  background-color: #f8a62d;
  opacity: 1;
  color: white;
  box-shadow: 0px 30px 60px 0px rgb(164 172 179 / 20%);
}

.grid-img{
  text-align:center!important;
    padding-bottom: 14px;"
}

 
/* .demo{ background: #3d3d3d; } */
.testimonial{
    padding: 35px 50px;
    margin: 0 20px 30px;
    border-radius: 0 70px 0 70px;
    border: 5px solid #0a475f;
    border-left: none;
    border-right: none;
    text-align: center;
}
.testimonial .pic{
    display: inline-block;
    width: 100px;
    height: 100px;
    border-radius: 50%;
    margin-bottom: 20px;
    overflow: hidden;
}
.testimonial .pic img{
    width: 100%;
    height: auto;
}
.testimonial .title{
    display: block;
    margin: 0 0 7px 0;
    font-size: 20px;
    font-weight: 600;
    color: #000;
    letter-spacing: 1px;
    text-transform: uppercase;
}
.testimonial .post{
    display: block;
    font-size: 15px;
    color: #000;
    text-transform: capitalize;
    margin-bottom: 20px;
}
.testimonial .description{
    font-size: 16px;
    color: #000;
    line-height: 30px;
}
.owl-theme .owl-controls{ margin-top: 0; }
.owl-theme .owl-controls .owl-page span{
    background: #fff;
    opacity: 0.8;
    transition: all 0.3s ease 0s;
}
.owl-theme .owl-controls .owl-page.active span{ background: #0a475f; }

.services-block-three{
  margin-bottom: 30px;
 
}
.services-block-three i {
    font-size: 32px;
}
.services-block-three>a {
    display: block;
    border: 2px solid #d5d5d5;
    border-radius: 10px;
    text-align: center;
    /* background: #fff; */
    background-color: #F7F8FA;
    padding: 20px;
    position: relative;
  margin-bottom:30px;
  text-decoration:none;

}
.services-block-three>a:before {
    display: block;
    content: "";
    width: 9%;
    height: 17%;
    position: absolute;
    bottom: -2px;
    right: -2px;
    border-bottom-right-radius: 10px;
    border-top-left-radius: 10px!important;
    border-bottom: 2px solid #f8a62d;
    border-right: 2px solid #f8a62d;
    transition: all 0.5s ease 0s;
    -webkit-transition: all 0.5s ease 0s;
}
.services-block-three>a:after {
    display: block;
    content: "";
    width: 9%;
    height: 17%;
    position: absolute;
    top: -2px;
    left: -2px;
    border-top: 2px solid #f8a62d;
    border-left: 2px solid #f8a62d;
    border-bottom-right-radius: 10px;
    border-top-left-radius: 10px!important;
    transition: all 0.5s ease 0s;
    -webkit-transition: all 0.5s ease 0s;
}
.padding-15px-bottom {
    padding-bottom: 15px;
}
.services-block-three h4 {
    color: #0a475f;
    font-size: 24px;
    margin-bottom: 19px;
    font-weight: 600;
}
.services-block-three p {
    margin-bottom: 0;
  color: #0a475f;
  font-size:24px;
  font-weight:bold;
}
.services-block-three>a:hover {
    opacity: 1;
    border-color: #d5d5d5;
}
a:hover, a:active {
    color: #03a9f5;
    text-decoration: none;
}

.services-block-three>a:hover:before, .services-block-three>a:hover:after {
    width: 95%;
    height: 90%;
}
.legal-service h2{
    color:#0a475f;
}
.hover p {
     display: -webkit-box; 
     -webkit-line-clamp: 9!important; 
     -webkit-box-orient: vertical; 

</style>
<section class="banner_section" style="background-image: url(<?=base_url()?>allimgs/propertyServices/propertymanagement/<?= $aboutdetail->img ?>);background-position:center;background-size: cover;">
    <div class="container">
        
     <div id="main">
      <div class="content">
       
        <div class="row">
            <div class="col-md-8">
         <?= $aboutdetail->caption ?>
        <!-- End col-md-8 -->
        </div>

        <div class="col-md-4">
            <form class="banner_form"  action="<?= base_url('property_enquiry') ?>" method='post'>
            <?= csrftoken(); ?>
                <h4 style="text-align:center!important; padding-bottom: 17px; ">To Manage your Property </h4>
                <h5>Get in touch with our Home expert</h5>
                <?php if ($this->session->flashdata('error')){ ?>
                    <div class="text-danger">
                        <?= $this->session->flashdata('error'); ?>
                    </div>
                <?php } ?>

                <?php if ($this->session->flashdata('success')){ ?>
                    <div class="text-primary">
                        <?= $this->session->flashdata('success'); ?>
                    </div>
                <?php } ?>
                <div class="row">
                    <div class="form-group mb-2">
                        <input class="form-control" type="text" name="name" placeholder="Name*" required="" value="">
                    </div>
                    <div class="form-group mb-2">
                        <input class="form-control" type="email" name="email" placeholder="Email*" required="" value="">
                    </div>
                    <div class="form-group mb-2">
                        <input class="form-control" type="text" name="phone" placeholder="Phone*" required="" value="">
                    </div>
                    <div class="form-group  mb-2">
                      <input type="text" name="location" id="location" class="form-control" placeholder="Location*" required>
                      </div>
                    <input type='hidden' name='section' value='Property' />
                    <input type="hidden" name="subject" value="Management">
                    <div class="form-group mb-2" style="text-align: center;">
                        <button class="btn btn-primary btn-block btn-small" type="submit">Manage My Home</button>
                    </div>
                </div>
                <h6><i class="fa fa-phone"></i> Call us +91 788 012 7123</h6>
            </form>
            <!-- End col-md-4 -->
        </div>
        <!-- End Row -->
        </div>
        <!-- End content -->
      </div> 
      <!-- End Main -->
     </div>
     <!-- End Container -->
    </div>
</section>
<section class="banner_section  services" id="singleservice">
    <div class="container">
    <div id="main">
        <div class="content">
        <h2 class="text-center " style="font-weight: bold;"><?php //echo $aboutdetail->title; 
                            $ff= $this->uri->segment(2);
                            if($ff=='property-management'){
                                echo 'Property Management';
                            }else{
                                echo 'Property Portfolio Management';
                            }
                        ?></h2>
                <ul class="breadcrumb comman">
                <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                <!-- <li><a href="<?= base_url('legal') ?>">Legal</a></li> -->
                <li><a href="<?= current_url() ?>"><?php $ff= $this->uri->segment(2);
                                if($ff=='property-management'){
                                    echo 'Property Management';
                                }else{
                                    echo 'Property Portfolio Management';
                                }//$aboutdetail->title ?></a></li>
                </ul>
                <div class="row mb-lg-5 mb-2">
                    <div class="col m-auto">
                       
                        <p class="desc"><?= $aboutdetail->description ?></p>
                    </div>
                </div>
                        </div>
                        </div>
            <div class="row">
                <div class="col-12 text-center legal-service py-4">
                     <h2 style="font-weight: bold;">Services</h2>
                </div>
                <div class="col-lg-12">
                    <div class="row">
                        <?php foreach($usp_data as $services){ ?>
                            <div class="col-6 col-lg-4 col-md-4 mb-2 mb-lg-0">
                                <a class="wrap-href" href="#." target="">
                                    <div class="unordered prop-mngmnt">
                                        <div class="card-img">
                                        <img src="<?=base_url()."allimgs/propertyServices/propertymanagement/".$services->img ?>" class="img-fluid" alt="<?=$services->title?>">
                                        </div>
                                        <div class="card-heading"><h5 class="services_title"><?= $services->title ?></h5></div>
                                        
                                        <!--<p class="img-arrow-box"><img class="img-arrow" src="<?//= base_url('assets/images/arrow.png') ?>" alt=""></p>-->
                                        <div class="d-flex flex-column hover justify-content-center">
                                            <!--<p class="hover-title"><?//= $services->title ?></p>-->
                                            <p><?= $services->description ?></p>
                                            <div class="">
                                            <!--<a type='' class="button" data-bs-toggle="modal" data-bs-target="#mymodal<?//= $services->d_id ?>">View</a>-->
                                                <span class="hover-img-arrow-box">
                                              
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>

                          <!-- form section -->
                            <div class="propertymodel modal fade text-center" id="mymodal<?= $services->d_id ?>">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-body">
                                            <div class="container">
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                <form action="<?=base_url('property_enquiry')?>" method="post">
                                                    <?= csrftoken() ?>
                                                        <div class="row">
                                                            <div class="col-lg-4 d-flex flex-column justify-content-center border-end">
                                                                <a href="<?= base_url() ?>">
                                                                    <img class="img-fluid" src="<?= base_url('assets/images/logo-proclee.png') ?>" style="width: 120px;"  >
                                                                </a>
                                                                <p class="mb-0">Kindly fill up basic enquiry detail to download the file.</p>
                                                            </div>
                                                            <div class="col-lg-8">
                                                                <div class="form">
                                                                    <h3>Contact Form</h3>
                                                                    <?php if ($this->session->flashdata('err')){ ?>
                                                                        <div class="text-danger">
                                                                            <?= $this->session->flashdata('err'); ?>
                                                                        </div>
                                                                    <?php } ?>

                                                                    <?php if ($this->session->flashdata('succ')){ ?>
                                                                        <div class="text-primary">
                                                                            <?= $this->session->flashdata('succ'); ?>
                                                                        </div>
                                                                    <?php } ?>
                                                                    <input type='hidden' name='section' value='Property' >
                                                                    <input type="hidden" name="subject" value="<?= $services->title ?>">
                                                                    <div class="form-group mb-3">
                                                                    <label for="name"><i class="fas fa-user"></i></label>
                                                                    <input type="text" name="name" id="name" class="form-control" placeholder="Name*" required >
                                                                    </div>
                                                                    <div class="form-group mb-3">
                                                                        <label for="mobile"><i class="fas fa-phone"></i></label>
                                                                        <input type="text" name="phone" id="mobile" class="form-control" placeholder="Mobile*" required>
                                                                    </div>
                                                                        <div class="form-group mb-3">
                                            <label for="email"><i class="fas fa-envelope"></i></label>     
                                              <input type="email" name="email" id="email" class="form-control" placeholder="Email">
                                                                    </div>
                                                                    
                                                                    <div class="form-group  mb-3">
                                                 <label for="location"><i class="fa-map-marker-alt fas"></i></label>
                                                 <input type="text" name="location" id="location" class="form-control" placeholder="City*" required>
                                             </div>

                                                                </div>
                                                                <button type="submit" class="btn">Submit</button>
                                                        </div>
                                                        </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- form section -->   
                            <?php if($this->session->flashdata('error') || $this->session->flashdata('success'))
                            { ?>
                                <script>>var myModal = new bootstrap.Modal(document.getElementById('mymodal<?= $services->d_id ?>'), {
                                keyboard: false
                                });
                                myModal.show();
                                </script>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div> 
    </div>
</section>


<section class="services_section paddingbt-0">
    <div class="col-12 text-center legal-service py-4">
        <h2 style="font-weight: bold;">How Proclee Works ?</h2>
    </div>
    <div class="container">
        <div class="row">
            <?php $i=1; foreach($process_data as $process){ ?>
                <div class="grid col-lg-4 col-sm-6 col-6">
                    <div class="grid-img"> <img src="<?=base_url()."allimgs/propertyServices/propertymanagement/".$process->img ?>" class="img-fluid" alt="<?=$process->title?>" width="150"> </div>
                    <div class="row">
                        <h4><?=$i?></h4>
                        <h5><?=$process->title?></h5>
                        <p><?=$process->description?></p>
                    </div>
                </div>
            <?php $i ++ ;} ?>
        </div>
    </div>
</section>

<section class="legal_section" id="singleservice" style="padding-bottom:60px">
    <div class="col-12 text-center legal-service py-4">
        <h2 style="font-weight: bold;">Testimonials</h2>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="innerslide" style=" padding: 34px;">
                    <ul id="lightSlider">
                        <?php  if (!empty($testimonial)) { 
                            foreach($testimonial as $testi){ ?>
                        <li>
                            <div class="wrapper">
                                <div class="img-box">
                                <img src="<?=base_url()."allimgs/propertyServices/propertymanagement/".$testi->img ?>" class="img-fluid" alt="<?=$testi->title?>" style="height:80px;width:80px">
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
<?php $this->load->view('front/footer'); ?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/owl-carousel/1.3.3/owl.carousel.min.js"></script>

<script type="text/javascript">
    function selectcategary(value){
        $.ajax({
            url:"<?= base_url('Welcome/searchcategory') ?>",
            type:"get",
            data:{value:value ,sid:1},
            success: function(data){
             $('#barid').html(data);
            }
        });
    }
</script>
<script type="text/javascript">
   $(document).ready(function(){
    $("#testimonial-slider").owlCarousel({
        items:1,
        itemsDesktop:[1000,1],
        itemsDesktopSmall:[979,1],
        itemsTablet:[768,1],
        pagination:true,
        transitionStyle:"backSlide",
        autoPlay:true
    });
});

 $('.propertymodel').on('shown.bs.modal', function () {
      $(".modal-backdrop").hide();
   });
</script>


