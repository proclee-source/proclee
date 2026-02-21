<?php $this->load->view('front/header'); ?>
<style>
    .select2-container--default .select2-selection--single {
    border: 1px solid #ced4da!important;
}
.select2-container .select2-selection--single {
    height: 36px!important;
    padding-top: 3px;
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
        <?php if($this->session->flashdata('msg')!="") { ?>  
        <?php echo $this->session->flashdata('msg');?>
        <?php } ?>
      </div>
     </div>
    </div>
</section>


<section class="legal_section" id="singleservice">
    <div class="container">
    <div class="auction-box">
        <!-- <h2>Public Notice Verification – How You Benefit with Proclee.com</h2> -->
        <div class="auction-features">
            <div class="auction-feature">
                <h4>1. What is a Property Public Notice?</h4>
                <p>A Property Public Notice is a legal announcement published in newspapers regarding property transactions (sale, mortgage, lease, gift, inheritance, etc.), inheritance/other disputes, lost documents, fake documents, nominations, Power of Attorney, and government attachments (e.g., GST, Income Tax). A 15-day objection period is usually given to raise any claims. But it plays a vital role in property verification.</p>
            </div>
            <div class="auction-feature">
                <h4>2. Why Public Notices Matter Before Property Deals</h4>
                <p>Checking for any past public notice linked to a property is essential to avoid legal risks like disputes, forged ownership claims, or court cases. Public notices help ensure a clear deal before buying or selling property.</p>
            </div>
            <div class="auction-feature">
                <h4>3. How Proclee.com Helps You</h4>
                <p>Manually searching newspapers is tedious and unreliable. Proclee.com provides a simplified, searchable database of real estate public notices from the more than last 6 years — covering all the newspapers — making property verification fast, reliable, and risk-free.</p>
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
   
<section class="docdownload_section ptop mt-0">
<div class="container">
<div class="row">
    <?php 
    // Array of 9 static sample images (replace with your actual image names)
    $static_samples = [
        'other_notice.webp',
        'property_dispute_notice.webp',
        'sale_purchase.webp',
        'possession_notice.webp',
        'mortgage_notice.webp',
        'lost_document.webp',
        'power_of_attorney.webp',
        'court_notice.webp',
        'nomination_notice.webp',
        'other_notice.webp'
    ];

    if (!empty($service_data)) {
       foreach($service_data as $index => $value){
         $staticImage = $static_samples[$index] ?? $static_samples[0];
        ?>
      <div class="col-12 col-lg-4 col-md-6 col-sm-6 mb-lg-0">
        <a href="<?= base_url('notice/').urlencode(url_title($value->title, '-', true)) ?>" style="text-decoration: none;">
            <div class="unordered">
                <div class="card-img" style="justify-content: space-evenly;">
                    <!-- Static sample image from array -->
                   <!-- <img src="<?//= base_url('allimgs/legalServices/noticeType/'.$static_samples[$index]) ?>" -->
                    <img src="<?= base_url('allimgs/legalServices/noticeType/'.$staticImage) ?>" 
                         class="img-fluid" alt="<?= $value->title ?>" 
                         height="80" width="80" 
                         style="object-fit: fill; border: 4px solid #0A475F; height: 250px;">
                    
                    <!-- Dynamic second image -->
                    <img src="<?= base_url('allimgs/legalServices/noticeType/'.$value->img) ?>" 
                         class="img-fluid" alt="<?= $value->title ?>" 
                         height="80" width="80" 
                         style="margin-top: 50px;">
                </div>
                <div class="card-heading" style="margin-left: 25px;">
                   <h5 class="services_title"><?= $value->title ?></h5>
                </div>
                <p class="desc" style="margin-left: 25px;"><?= $value->description ?></p>
                <div>
                    <a class="button" href="<?= base_url('notice/').urlencode(url_title($value->title, '-', true)) ?>" 
                       style="margin-left: 100px;">View Notice</a>
               </div>
            </div>
        </a>
     </div>
     <?php } } ?>
</div>


</section>

<?php $this->load->view('front/footer'); ?>