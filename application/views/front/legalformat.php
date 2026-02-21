<?php $this->load->view('front/header'); ?>
<style>
    .hover p {
    display: -webkit-box;
    -webkit-line-clamp: 5;
    -webkit-box-orient: vertical;
    overflow: hidden;}
    .split-shadow-box {
        background: #ffffff;
        border-radius: 16px;
        padding: 40px;
        box-shadow: 10px 10px 25px rgba(0, 0, 0, 0.1),
                    -5px -5px 15px rgba(255, 255, 255, 0.6);
        border-left: 5px solid #0d6efd;
        font-size: 1.5rem;
        line-height: 1.8;
        color: #333;
    }
    .split-shadow-box p {
        margin-bottom: 20px;
        font-size: 1.2rem;
        line-height: 1.5;
        color: #555;
    }
    .split-shadow-box span {
        font-size: 1.2rem;
        line-height: 1.5;
        font-weight: 600;
        color: #0d6efd;
    }
    .auction-box {
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      padding: 20px;
      border-radius: 15px;
      font-family: 'Arial', sans-serif;
      max-width: 100%;
      margin: 20px 0 60px 0;
      /* margin-bottom: 40px; */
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
</style>
<section class="banner_section">
    <div class="container">
     <h2>Search Legal Formats</h2>
     <div id="main">
      <div class="content">
        <ul class="breadcrumb comman">
          <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
          <li><a href="<?= base_url('legal') ?>">Legal</a></li>
        <li><a href="<?= current_url() ?>">Search Legal Formats</a></li>
         </ul>
      </div>
     </div>
    </div>
</section>
<section class="legal_section" id="singleservice">
  
<div class="container">
   <div class="auction-box">
      <h2>Legal Document Formats You Can Trust – Just Download & Edit</h2>
      <div class="auction-features">
        <div class="auction-feature">
          <h4>1. Ready-Made Legal Formats – Just Download, Edit & Use!</h4>
          <p>At Proclee.com, we’ve crafted tailor-made formats for Agreements, Affidavits, Wills, Deeds, Lease Deeds, Power of Attorney, Legal Notices, and more – all in editable .doc format.
Download Absolutely FREE.</p>
        </div>
        <div class="auction-feature">
          <h4>2. Customize to Your Needs</h4>
          <p>No Legal Hassles – Just Ready Templates!.</p>
          <p>Your Legal Paperwork Just Got Easier – Only at Proclee.com!.</p>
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
                                        <img alt="error" src=<?=base_url()."allimgs/legalServices/services/".$value->img ?> class="img-fluid" alt="<?=$value->title?>" height="40" width="40">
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
                                <img alt="error" src=<?=base_url()."allimgs/legalServices/testimonial/".$testi->img ?> class="img-fluid" alt="<?=$testi->title?>" height="80" width="80">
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
            <!-- </div> -->

    </div>
</section>
<section class="services">
    <div class="container">
    <div class="row">
        <?php if (!empty($service_data)) {
        foreach($service_data as $value) { ?>
        <div class="col-6 col-lg-4 col-md-6 mb-2 mb-lg-0">
             <a class="wrap-href" href="<?= base_url('legalformat/').base64_encode($value->d_id) ?>" target="">
                <div class="unordered">
                    <div class="card-img">
                        <img alt="error" src="<?= base_url('allimgs/legalServices/category/').$value->img ?>" class="img-fluid" alt="">
                    </div>
                    <div class="card-heading"><h5 class="services_title"><?= $value->title ?></h5></div>
                    <p class="img-arrow-box"><img alt="error" class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></p>
                    <div class="d-flex flex-column hover justify-content-center">
                        <a style="text-decoration:none"; href="<?= base_url('legalformat/'.url_title($value->title, '-', true)) ?>">
                            <p ><?= $value->description ?></p>
                        </a>
                        <div class="">
                            <a class="button" href="<?= base_url('legalformat/'.url_title($value->title, '-', true)) ?>">View Details</a>
                            <span class="hover-img-arrow-box">
                                <a href="<?= base_url('legalformat/'.url_title($value->title, '-', true)) ?>"></a>
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        <!-- form section -->
        <div class="propertymodel modal fade text-center" id="mymodal<?= $value->d_id ?>">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="container">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            <form action="<?= base_url('download_form') ?>" method="post">
                                <?= csrftoken() ?>
                                     <div class="row">
                                        <div class="col-lg-4 d-flex flex-column justify-content-center border-end">
                                            <a href="<?= base_url() ?>">
                                                <img alt="error" class="img-fluid" src="<?= base_url('assets/images/logo-proclee.png') ?>" style="width: 120px;"  >
                                            </a>
                                            <p class="mb-0">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod.</p>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="form">
                                                <h3>Contact Proclee</h3>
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
                                                 <input type="hidden" name="pg" value="category" id="pg">
                                                 <input type="hidden" name="sid" value="<?= $value->sid ?>">
                                                 <input type="hidden" name="cat_id" value="<?= $value->d_id ?>">
                                                 <input type="hidden" name="categoryname" id="cat<?= $value->d_id ?>"  required value="<?= $value->title ?>">
                                                <div class="form-group mb-3">
                                                   <label for="name"><i class="fas fa-user"></i></label>
                                                   <input type="text" name="name" id="name" class="form-control" placeholder="Name*" required >
                                                </div>
                                                <div class="form-group mb-3">
                                                     <label for="mobile"><i class="fas fa-phone"></i></label>
                                                     <input type="text" name="mobile" id="mobile" class="form-control" placeholder="Mobile*" required>
                                                </div>
                                                <div class="form-group mb-3">
                                                     <label for="email"><i class="fas fa-envelope"></i></label>     
                                                     <input type="email" name="email" id="email" class="form-control" placeholder="Email">
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="location"><i class="fa-map-marker-alt fas"></i></label>
                                                    <input type="text" name="location" id="location" class="form-control" placeholder="Location*" required>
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
        <?php } } ?>
    </div>
    </div>
</section>
<?php $this->load->view('front/footer'); ?>
<script type="text/javascript">
    <?php if($this->session->flashdata('error') || $this->session->flashdata('success')){ ?>
        var myModal = new bootstrap.Modal(document.getElementById('mymodal<?= $value->d_id ?>'), {
        keyboard: false
        });
        myModal.show()
    <?php } ?>

 $('.propertymodel').on('shown.bs.modal', function () {
      $(".modal-backdrop").hide();
   });
</script>

