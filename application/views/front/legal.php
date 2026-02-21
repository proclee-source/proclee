<?php $this->load->view('front/header'); ?>
<section class="banner_section">
    <div class="container">
        <h2>Legal Service</h2>
     <div id="main">
      <div class="content">
        <ul class="breadcrumb comman">
          <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
          <li><a href="#">Legal Service</a></li>
        </ul>
      </div>
     </div>
    </div>
</section>
<section class="services">
        <div class="container">
            <p class="descrip">Proclee is one and only site to check the credibility of the property. Here at Proclee you can check whether the property is legally suit to you before purchasing. We offer legal services which help the property buyer to verify the property thoroughly before purchasing. Most purchasers skip important verification factors which are crucial before purchasing the property. We cover those factors to help you not to fall in property frauds.
          </p>

            <div class="row">
                <!--<div class="col-12 text-center legal-service py-4">-->
                <!--</div>-->

                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-6 col-lg-6 col-md-6 mb-2 mb-lg-0">
                            <a class="wrap-href" href="<?= base_url('legal/act-laws') ?>" target="">
                                <div class="unordered">
                                    <div class="card-img">
                                        <img src=<?=base_url()."allimgs/legalServices/propertyAct/".$service_data[0]->img ?> class="img-fluid" alt="<?=$service_data[0]->title?>">
                                    </div>
                                    <div class="card-heading"><h5 class="services_title"><?= $service_data[0]->title ?></h5></div>
                                    <p class="img-arrow-box"><img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></p>
                                    <div class="d-flex flex-column hover justify-content-center">
                                        <p class="hover-title"><?= $service_data[0]->title ?></p>
                                        <p><?= $service_data[0]->caption ?></p>
                                        <div class="">
                                            <a class="button" href="<?= base_url('legal/act-laws') ?>">View Details</a>
                                            <span class="hover-img-arrow-box">
                                            <a href="<?= base_url('legal/act-laws') ?>">
                                                <img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt="">
                                             </a>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-lg-6 col-md-6 mb-2 mb-lg-0">
                            <a class="wrap-href" href="<?= base_url('legal/advocate') ?>" target="">
                                <div class="unordered">
                                    <div class="card-img">
                                        <img src=<?=base_url()."allimgs/legalServices/members/".$service_data[2]->img ?> class="img-fluid" alt="<?=$service_data[2]->title?>">
                                    </div>
                                    <div class="card-heading"><h5 class="services_title"><?= $service_data[2]->title ?></h5></div>
                                    <p class="img-arrow-box"><img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></p>
                                    <div class="d-flex flex-column hover justify-content-center">
                                        <p class="hover-title"><?= $service_data[2]->title ?></p>
                                        <p><?= $service_data[2]->caption ?></p>
                                        <div class="">
                                            <a class="button" href="<?= base_url('legal/advocate') ?>">View Details</a>
                                            <span class="hover-img-arrow-box"><a href="<?= base_url('legal/advocate') ?>"><img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></a></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-lg-6 col-md-6 mb-2 mb-lg-0">
                            <a class="wrap-href" href="<?= base_url('legal/publicnotice') ?>" target="">
                                <div class="unordered">
                                    <div class="card-img">
                                        <img src=<?=base_url()."allimgs/legalServices/publicNotice/".$service_data[1]->img ?> class="img-fluid" alt="<?=$service_data[1]->title?>">
                                    </div>
                                    <div class="card-heading"><h5 class="services_title"><?= $service_data[1]->title ?></h5></div>
                                    <p class="img-arrow-box">
                                        <img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></p>
                                    <div class="d-flex flex-column hover justify-content-center">
                                        <p class="hover-title"><?= $service_data[1]->title ?></p>
                                        <p><?= $service_data[1]->caption ?></p>
                                        <div class="">
                                            <a class="button" href="<?= base_url('legal/publicnotice') ?>">View Details</a>
                                            <span class="hover-img-arrow-box"><a href="<?= base_url('legal/publicnotice') ?>"><img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></a></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-lg-6 col-md-6 mb-2 mb-lg-0">
                            <a class="wrap-href" href="<?= base_url('legal/legalformat') ?>" target="">
                                <div class="unordered">
                                    <div class="card-img">
                                         <img src=<?=base_url()."allimgs/legalServices/legalformat/".$service_data[3]->img ?> class="img-fluid" alt="<?=$service_data[3]->title?>">
                                    </div>
                                    <div class="card-heading"><h5 class="services_title"><?= $service_data[3]->title ?></h5></div>
                                    <p class="img-arrow-box"><img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></p>
                                    <div class="d-flex flex-column hover justify-content-center">
                                        <p class="hover-title"><?= $service_data[3]->title ?></p>
                                        <p><?= $service_data[3]->caption ?></p>
                                        <div class="">
                                            <a class="button" href="<?= base_url('legal/legalformat') ?>">View Details</a>
                                            <span class="hover-img-arrow-box"><a href="<?= base_url('legal/legalformat') ?>"><img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></a></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-lg-6 col-md-6 mb-2 mb-lg-0">
                            <a class="wrap-href" href="<?= base_url('legal/rera-approved-projects') ?>" target="">
                                <div class="unordered">
                                    <div class="card-img">
                                         <img src=<?=base_url()."allimgs/legalServices/reraNotice/".$service_data[5]->img ?> class="img-fluid" alt="<?=$service_data[5]->title?>">
                                    </div>
                                    <div class="card-heading"><h5 class="services_title"><?= $service_data[5]->title ?></h5></div>
                                    <p class="img-arrow-box"><img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></p>
                                    <div class="d-flex flex-column hover justify-content-center">
                                        <p class="hover-title"><?= $service_data[5]->title ?></p>
                                        <p><?= $service_data[5]->caption ?></p>
                                        <div class="">
                                            <a class="button" href="<?= base_url('legal/rera-approved-projects') ?>">View Details</a>
                                            <span class="hover-img-arrow-box"><a href="<?= base_url('legal/rera-approved-projects') ?>"><img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></a></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-lg-6 col-md-6 mb-2 mb-lg-0">
                            <a class="wrap-href" href="<?= base_url('legal/tncp-approved-projects') ?>" target="">
                                <div class="unordered">
                                    <div class="card-img">
                                         <img src=<?=base_url()."allimgs/legalServices/tncpNotice/".$service_data[6]->img ?> class="img-fluid" alt="<?=$service_data[6]->title?>">
                                    </div>
                                    <div class="card-heading"><h5 class="services_title"><?= $service_data[6]->title ?></h5></div>
                                    <p class="img-arrow-box"><img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></p>
                                    <div class="d-flex flex-column hover justify-content-center">
                                        <p class="hover-title"><?= $service_data[6]->title ?></p>
                                        <p><?= $service_data[6]->caption ?></p>
                                        <div class="">
                                            <a class="button" href="<?= base_url('legal/tncp-approved-projects') ?>">View Details</a>
                                            <span class="hover-img-arrow-box"><a href="<?= base_url('legal/tncp-approved-projects') ?>"><img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></a></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-lg-6 col-md-6 mb-2 mb-lg-0">
                            <a class="wrap-href" href="<?= base_url('legal/auction-notices') ?>" target="">
                                <div class="unordered">
                                    <div class="card-img">
                                        <img src=<?=base_url()."allimgs/legalServices/auctionNotice/".$service_data[7]->img ?> class="img-fluid" alt="<?=$service_data[7]->title?>">
                                    </div>
                                    <div class="card-heading"><h5 class="services_title"><?= $service_data[7]->title ?></h5></div>
                                    <p class="img-arrow-box"><img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></p>
                                    <div class="d-flex flex-column hover justify-content-center">
                                        <p class="hover-title"><?= $service_data[7]->title ?></p>
                                        <p><?= $service_data[7]->caption ?></p>
                                        <div class="">
                                            <a class="button" href="<?= base_url('legal/auction-notices') ?>">View Details</a>
                                            <span class="hover-img-arrow-box"><a href="<?= base_url('legal/auction-notices') ?>"><img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></a></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="col-6 col-lg-6 col-md-6 mb-2 mb-lg-0">
                            <a class="wrap-href" href="<?= base_url('legal/property-court-cases') ?>" target="">
                                <div class="unordered">
                                    <div class="card-img">
                                         <img src=<?=base_url()."allimgs/legalServices/courtNotice/".$service_data[8]->img ?> class="img-fluid" alt="<?=$service_data[8]->title?>">
                                    </div>
                                    <div class="card-heading"><h5 class="services_title"><?= $service_data[8]->title ?></h5></div>
                                    <p class="img-arrow-box"><img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></p>
                                    <div class="d-flex flex-column hover justify-content-center">
                                        <p class="hover-title"><?= $service_data[8]->title ?></p>
                                        <p><?= $service_data[8]->caption ?></p>
                                        <div class="">
                                            <a class="button" href="<?= base_url('legal/property-court-cases') ?>">View Details</a>
                                            <span class="hover-img-arrow-box"><a href="<?= base_url('legal/property-court-cases') ?>"><img class="img-arrow" src="<?= base_url('assets/images/arrow.png') ?>" alt=""></a></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                 </div>
                </div>


                <div class="col-lg-4 right-side-content">
                    <div class="right-side">
                        <h2 class="title">Our Legal Services</h2>
                        <p class="description">Initiative to save hard earned money and don't get trapped in property fraud or One and only site in India to check your property credibility.</p>
                    </div>
                </div>


            </div>
        </div>
</section>
<?php $this->load->view('front/footer'); ?>
