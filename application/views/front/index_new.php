<?php //$this->load->view('front/header'); ?>
<html>
<head>
    <meta name="facebook-domain-verification" content="tpgguxitjwf8c1nwhetsisu3pvh4j3" />
    <meta name="description" content="Verify property ownership online with quick legal checks, document review, and risk assessment. Proclee helps you confirm ownership details before you buy now.">
</head>
<body>

    <?php 
    // Preload first hero image for faster Largest Contentful Paint (LCP)
    if(!empty($homebanner)) {
        $firstBanner = $homebanner[0];
        $ext = strtolower(pathinfo($firstBanner->slidepic, PATHINFO_EXTENSION));
        if($ext !== 'webm' && $ext !== 'mp4'){ ?>
    <link rel="preload" as="image" href="<?= base_url("allimgs/home_images/banner/".$firstBanner->slidepic) ?>"
        fetchpriority="high">
    <?php } } ?>
    <script>
    // Defer non-critical scripts
    document.addEventListener('DOMContentLoaded', function() {
        // Load jQuery and other scripts after DOM is ready
        const script = document.createElement('script');
        script.src = 'https://code.jquery.com/jquery-3.6.0.min.js';
        script.defer = true;
        document.head.appendChild(script);
    });
    </script>

    <section class="hero_section">
        <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <?php 
      if(!empty($homebanner)){
          $i = 0;
          foreach($homebanner as $value){
              $ext = strtolower(pathinfo($value->slidepic, PATHINFO_EXTENSION));
              $activeClass = ($i == 0) ? 'active' : '';?>
                <div class="carousel-item <?= $activeClass ?>">
                    <?php 
                     $ext = strtolower(pathinfo($value->slidepic, PATHINFO_EXTENSION));
                        if($ext === 'webm' || $ext === 'mp4'){ ?>
                    <video class="d-block w-100" autoplay muted playsinline preload="none" poster="">
                        <source src="<?= base_url("allimgs/home_images/banner/".$value->slidepic) ?>"
                            type="video/<?= $ext ?>">
                        Your browser does not support the video tag.
                    </video>
                    <?php } else { ?>
                    <img src="<?= base_url("allimgs/home_images/banner/".$value->slidepic) ?>" class="d-block w-100"
                        alt="<?= $value->title ?>">
                    <?php } ?>

                    <div class="container">
                        <div class="carousel-caption custom-caption d-flex flex-column" style=" position: absolute;top: 85%; left: 20%; transform: translate(-50%, -50%); padding: 0; width: 12%; ">
                            <!-- DROPDOWN -->
                           <div class="d-flex flex-column flex-md-row gap-3 align-items-center justify-content-center">
                                <div class="dropdown hover-dropdown dropup d-none d-md-block w-100">
                                   <!--<button
                                        class="btn btn-lg service-btn w-100 d-flex justify-content-between align-items-center"
                                        type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                        aria-expanded="false" style="width: 71% !important;font-weight:700;">
                                        Our Services
                                     <span>▼</span>
                                    </button>-->
                                    <ul class="dropdown-menu shadow rounded" aria-labelledby="dropdownMenuButton">
                                        <li><a class="dropdown-item" href="<?= base_url('certificates') ?>">📊
                                                Comprehensive
                                                Verification Report</a></li>
                                        <li><a class="dropdown-item" href="<?= base_url('legal/publicnotice') ?>">📄
                                                Public Notices in Newspapers</a></li>
                                        <li><a class="dropdown-item"
                                                href="<?= base_url('legal/auction-notices') ?>">🔨  Property
                                               Auction Notices</a></li>
                                        <li><a class="dropdown-item"
                                                href="<?= base_url('legal/property-court-cases') ?>">⚖️  Property Court Cases
                                                </a></li>
                                        <li><a class="dropdown-item"
                                                href="<?= base_url('legal/rera-approved-projects') ?>">🏢 RERA Property-Wise Verification
                                                </a></li>
                                        <li><a class="dropdown-item" href="<?= base_url('legal/tncp-approved-projects') ?>">🏗️ T&CP Property-Wise Verification
                                            </a></li>
                                        <li><a class="dropdown-item" href="<?= base_url('welcome/ed_list') ?>">🏛️  Property Attached by Govt
                                        </a></li>
                                    </ul>
                                </div>

                                <!-- Live Auction Button -->
                               <!-- <a href="<?//= base_url('welcome/live_auctions') ?>"
                                    class="btn btn-lg live-auction-btn w-100">
                                    <span class="pulse-dot"></span>
                                    <span class="auction-main text">Live Property Auction</span>
                                </a>-->

    <a href="<?= base_url('video') ?>" class="btn btn-lg hero-btn">
        <span class="btn-icon">👉</span>
        Watch Tutorials
    </a>

    <a href="<?= base_url('welcome/live_auctions') ?>" class="btn btn-lg hero-btn live">
        <span class="pulse-dot"></span>
        Live Property Auction
    </a>



                            </div>
                        </div>
                    </div>
                </div>
                <?php 
          $i++;
          } // end foreach
      } // end if
      ?>
            </div>
        </div>
    </section>

    
 <section class="cloud-hero">
  <div class="cloud-container">

    <!-- LEFT CONTENT -->
    <div class="cloud-content">
      <h2>Step-by-Step Guide to Property Verification</h2>

      <p>This video walks you through how to generate a property verification report on Proclee, from start to finish. It is simple, fast, and designed for anyone buying, selling, or verifying a property. Verify Public notice, Auction notice, Court cases, TNCP and RERA in one click.</p>

      <a href="<?php echo base_url();?>certificates" class="cloud-btn" >Start Property Verification</a>
    </div>

    <!-- RIGHT YOUTUBE VIDEO -->
    <div class="cloud-media">
      <div class="video-frame">
        <div class="video-responsive">
          <iframe
            src="https://www.youtube.com/embed/RFXuqZjMrio?si=S8k0TtNAMKMJ2fby"
            title="YouTube video"
            frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen>
          </iframe>
        </div>
      </div>
    </div>

  </div>
</section>


<section class="d-none d-md-block" style="padding: 60px; position: relative; overflow: hidden;">
    <h4 style="justify-self: center; margin-bottom: 65px; text-align: center; text-transform: uppercase; color: #333; position: relative; z-index: 2;">
            <b>Individual Verification Certificates You Can Generate</b>
            </h4>
            <div class="parallax-bg"></div>

            <div class="wave-container">
                <!-- Top Row: 3 Cards -->

                <a href="<?= base_url('legal/auction-notices') ?>" style="text-decoration: none; color: inherit;">
                    <div class="card-box theme-4">
                        <div class="card-header">Property Auction Verification<br><span style="font-size:12px;">Report Preview</span></div>
                        <div class="record-row">
                            <div class="label">Name of Newspaper</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #009688, #a8afae);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Date of Publication</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #009688, #a8afae);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Bank/FI Name</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #009688, #a8afae);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Auction PDF File</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #009688, #a8afae);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="view-btn-container" style="margin-top: 15px; text-align: center;">
                            <button style=" display: block; background: linear-gradient(45deg, #009688, #a8afae); border: none;color: #333; padding: 8px 20px; border-radius: 5px; width: 86%;cursor: pointer;font-weight: bold; ">
                                Start Verification
                            </button>
                        </div>
                    </div>
                </a>
                <a href="<?= base_url('legal/publicnotice') ?>" style="text-decoration: none; color: inherit;">
                    <div class="card-box theme-3">
                        <div class="card-header">Public Notice Verification<br><span style="font-size:12px;">Report Preview</span></div>
                        <div class="record-row">
                            <div class="label">Type of Notice</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #3f51b5, #9299bf);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Name of Newspaper</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #3f51b5, #9299bf);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Date of Publication</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #3f51b5, #9299bf);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Publishing Advocate</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #3f51b5, #9299bf);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Notice PDF File</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #3f51b5, #9299bf);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="view-btn-container" style="margin-top: 15px; text-align: center;">
                            <button style="display: block;background: linear-gradient(45deg, #3f51b5, #9299bf);border: none;color: #333;
          padding: 8px 20px;border-radius: 5px;width: 86%;cursor: pointer;font-weight: bold;">
                                Start Verification
                            </button>
                        </div>
                    </div>
                </a>

                <!--<div class="card-box theme-9">-->

                <!--  <div class="record-row"><div class="label">Property Address</div><div class="value" style="background: linear-gradient(45deg, #d81ad5ff, #de93ddff);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;"></div></div>-->
                <!--  <div class="record-row"><div class="label">Name of Seller</div><div class="value" style="background: linear-gradient(45deg, #d81ad5ff, #de93ddff);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;"></div></div>-->
                <!--  <div class="record-row"><div class="label">Date of Purchaser</div><div class="value" style="background: linear-gradient(45deg, #d81ad5ff, #de93ddff);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;"></div></div>-->
                <!--  <div class="record-row"><div class="label">Registration Number</div><div class="value" style="background: linear-gradient(45deg, #d81ad5ff, #de93ddff);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;"></div></div>-->
                <!--  <div class="record-row"><div class="label">Title Check PDF File</div><div class="value" style="background: linear-gradient(45deg, #d81ad5ff, #de93ddff);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;"></div></div>-->
                <!--  <div class="view-btn-container" style="margin-top: 15px; text-align: center;">-->
                <!--    <button style="-->
                <!--      display: block;-->
                <!--      background: linear-gradient(45deg, #d81ad5ff, #de93ddff);-->
                <!--      border: none;-->
                <!--      color: #333;-->
                <!--      padding: 8px 20px;-->
                <!--      border-radius: 5px;-->
                <!--      width: 86%;-->
                <!--      cursor: pointer;-->
                <!--      font-weight: bold;-->
                <!--    ">-->
                <!--      View-->
                <!--    </button>-->
                <!--  </div>-->
                <!--</div>-->
                </a>
                <!-- Card 2 -->
                <a href="<?= base_url('legal/rera-approved-projects') ?>"
                    style="text-decoration: none; color: inherit;">
                    <div class="card-box theme-2">
                        <div class="card-header">RERA Verification<br><span style="font-size:12px;">Report Preview</span></div>
                        <div class="record-row">
                            <div class="label">Name of Project</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #c16fe1, #ddc9db);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">RERA registration no.</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #c16fe1, #ddc9db);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Plot no.</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #c16fe1, #ddc9db);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">RERA PDF File</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #c16fe1, #ddc9db);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="view-btn-container" style="margin-top: 15px; text-align: center;">
                            <button style="display: block;background: linear-gradient(45deg, #c16fe1, #ddc9db);
          border: none;color: #333;padding: 8px 20px;border-radius: 5px;width: 86%;cursor: pointer;font-weight: bold;">
                                Start Verification
                            </button>
                        </div>
                    </div>
                </a>

                <!-- Card 3 -->

            </div>

            <div class="wave-container" style="margin-top: 20px;">
                <!-- Bottom Row: 4 Cards -->
                <!-- Card 1 -->
                <a href="<?= base_url('legal/tncp-approved-projects') ?>"
                    style="text-decoration: none; color: inherit;">
                    <div class="card-box theme-1">
                        <div class="card-header">TNCP Verification<br><span style="font-size:12px;">Report Preview</span></div>
                        <div class="record-row">
                            <div class="label">Name of Project</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #e91e63, #dfb3c2);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Plot no.</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #e91e63, #dfb3c2);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">TNCP PDF File</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #e91e63, #dfb3c2);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="view-btn-container" style="margin-top: 15px; text-align: center;">
                            <button style="display: block;background: linear-gradient(45deg, #e91e63, #dfb3c2);border: none;color: #333;padding: 8px 20px;border-radius: 5px;width: 86%;cursor: pointer;font-weight: bold;">
                                Start Verification
                            </button>
                        </div>
                    </div>
                </a>
                <!-- Card 4 -->


                <!-- Card 5 -->
                <a href="<?= base_url('legal/property-court-cases') ?>" style="text-decoration: none; color: inherit;">
                    <div class="card-box theme-5">
                        <div class="card-header">Court Case Verification<br><span style="font-size:12px;">Report Preview</span></div>
                        <div class="record-row">
                            <div class="label">Case No./Year</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #ffb74d, #efe1cb);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Court Name</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #ffb74d, #efe1cb);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Petitioner</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #ffb74d, #efe1cb);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Respondent</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #ffb74d, #efe1cb);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Court Case PDF File</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #ffb74d, #efe1cb);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="view-btn-container" style="margin-top: 15px; text-align: center;">
                            <button style="display: block;background: linear-gradient(45deg, #ffb74d, #efe1cb);border: none;color: #333;padding: 8px 20px;border-radius: 5px;width: 86%;cursor: pointer;font-weight: bold;">
                                Start Verification
                            </button>
                        </div>
                    </div>
                </a>

                <!-- Card 7 -->
                <a href="<?= base_url('legal/rera-litigation') ?>" style="text-decoration: none; color: inherit;">
                    <div class="card-box theme-7">
                        <div class="card-header">Rera Litigation Verification<br><span style="font-size:12px;">Report Preview</span></div>
                        <div class="record-row">
                            <div class="label">Name of Project</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #f44336, #ef5350);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">RERA registration no</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #f44336, #ef5350);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Plot No.</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #f44336, #ef5350);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">RERA Ref No.</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #f44336, #ef5350);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Rera Litigation PDF File</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #f44336, #ef5350);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="view-btn-container" style="margin-top: 15px; text-align: center;">
                            <button style="display: block;background: linear-gradient(45deg, #f44336, #f59291ff);border: none;color: #333;padding: 8px 20px;border-radius: 5px;width: 86%;cursor: pointer;font-weight: bold;">
                                Start Verification
                            </button>
                        </div>
                    </div>
                </a>

                <!-- Card 8 -->
                <a href="<?= base_url('welcome/ed_list') ?>" style="text-decoration: none; color: inherit;">
                    <div class="card-box theme-8">
                        <div class="card-header">Govt. Attached Verification<br><span style="font-size:12px;">Report Preview</div>
                        <div class="record-row">
                            <div class="label">Attachment Order Date</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #2196f3, #64b5f6);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Order No.</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #2196f3, #64b5f6);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">Current Status</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #2196f3, #64b5f6);width: 40%;margin-top: 8px; margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="view-btn-container" style="margin-top: 15px; text-align: center;">
                            <button style="display: block;background: linear-gradient(45deg, #2196f3, #8cc2efff);border: none;color: #333;padding: 8px 20px;border-radius: 5px;width: 86%;cursor: pointer;font-weight: bold;">
                                Start Verification
                            </button>
                        </div>
                    </div>
                </a>
            </div>
        </section>


        
        
    <section class="about_us pt-4 pb-4 d-none d-md-block">
        <div class="row mt-4 align-items-center justify-content-center">
            <div class="col-lg-12">
                <hr>
                <h4 class="text-center">“Every verified property is a step towards a fraud-free India.”</h4>
                <hr>
                <h1 class="text-center mb-3" style="font-size:50px;">Proclee.com Impact At a Glance </h1>
                <div class="counter-container">
                    <?php
          // Fetch the count of entries in tbl_search_thing and add 12000
          $this->db->from('tbl_search_thing');
          $total_properties = $this->db->count_all_results() + 12000;
          ?>
                    <div class="counter-box">
                        <div class="icon-box"><img src="<?= base_url('allimgs/icon1.webp')?>" style="width: 32px;"
                                alt="<?=$value->title?>" loading="lazy"></div>
                        <!-- <div class="label">Total Properties Verified</div> -->
                        <div class="counter"><span class="number" data-target="<?= $total_properties ?>">0</span>+</div>
                        <div class="label"> verified property searches Empowering confident decision</div>
                    </div>
                    <div class="counter-box">
                        <div class="icon-box"><img src="<?php echo base_url();?>allimgs/icon2.webp" style="width: 32px;"
                                alt="<?=$value->title?>" loading="lazy"></div>
                        <div class="label" style="font-size:20px;font-weight: 800; margin-bottom:0;">Immediate
                            verification </div>
                        <!-- <div class="counter"><span class="number" data-target="53">0</span> +</div> -->
                        <div class="label">turnaround time fast and reliable property verification </div>
                    </div>
                    <div class="counter-box">
                        <div class="icon-box"><img src="<?php echo base_url();?>allimgs/icon3.webp" style="width: 32px;"
                                alt="<?=$value->title?>" loading="lazy"></div>
                        <!-- <div class="label">Total Value Saved</div> -->
                        <div class="counter"><span class="number" data-target="99.9">0</span> %</div>
                        <div class="label">Accuracy and compliance in document validation </div>
                    </div>
                    <div class="counter-box">
                        <div class="icon-box"><img src="<?php echo base_url();?>allimgs/icon4.webp" style="width: 32px;"
                                alt="<?=$value->title?>" loading="lazy"></div>
                        <!-- <div class="label"></div> -->
                        <div class="counter"><span class="number" data-target="95">0</span>% +</div>
                        <div class="label">Customer satisfaction rate consistently high satisfaction based on verified
                            user feed back</div>
                    </div>

                    <div class="counter-box">
                        <div class="icon-box"><img src="<?php echo base_url();?>allimgs/icon55.webp" style="width: 32px;"
                                alt="<?=$value->title?>" loading="lazy"></div>
                        <!-- <div class="label">Customer Support </div> -->
                        <div class="counter"><span class="number" data-target="24">0</span>/7</div>
                        <div class="label"> Dedicated expert Customer support whenever you need it.</div>
                    </div>
                </div>

                <hr>

                <h5 class="text-success text-center" style="font-size:30px;color: #0a475f !important;font-weight: 700;">
                    Trusted by - General public, financial institutions, Bankers, Advocates and Professionals</h5>
                <hr>
            </div>
        </div>
    </div>
</section>


     <!--Add App download section--->


    <!-- <?php $i=1; if(!empty($homeservice)){  ?>
<section class="solutions_sec_2 pt-4 pb-4">
  <div class="container">
    <div class="sec_title_wrap style_2 text-center">
      <h2 class="sec_title">Our Services </h2>
      <p class="sec_desc"></p>                            
    </div>
    <div class="row">
      <?php foreach($homeservice as $value){ ?>
        <div class="col-lg-4 col-md-6">
          <div class="solutions_block_one mb_20">
            <h4 class="solutions_title"><a href="<?php echo base_url($value->button_url); ?>"><?= $value->title ?></a></h4>
            <div class="solutions_icon_box">
              <img src="<?=base_url()."allimgs/home_images/services/".$value->image ?>" alt="<?=$value->title?>" style="height: 70px;">
            </div>                        
            <div class="solutions_text p-3" style="list-style: none;">
                <?= htmlspecialchars(implode(' ', array_slice(explode(' ', strip_tags($value->content)), 0, 10))) . '...'; ?>
            </div>
            <div class="solutions_link_btn"><a href="<?php echo base_url($value->button_url); ?>" class="read_more_2_btn"><?= $value->button_text ?></a></div>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
</section>
<?php } ?> -->


<section class="download-section">
  <div class="content-box">

    <div class="left-content">
      <h2>Download the Proclee app now!</h2>
      <p><strong>Experience Seamless Online Property Verification and Live Property Auction with the Proclee App.</strong></p>

      <div class="stores">
        <a href="https://play.google.com/store/apps/details?id=com.ginfosoft.procleeandroid" target="_blank">
          <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play">
        </a>
      </div>
    </div>

    <div class="phone-half">
      <div class="scan-text">Scan the QR code to download the Proclee app</div>
      <img src="<?= base_url('assets/images/proclee_qr.png') ?>" alt="QR Code">
    </div>

  </div>
</section>

   <!-- <div class="container d-none d-md-block">
        <div class="row align-items-start">-->
            <!-- Latest Property News -->
           <!-- <div class="col-lg-6 mb-4">
                <div class="holder" style="border: 1px solid #ccc; padding: 15px; border-radius: 8px;margin-top:20px;">
                    <h4>Latest Property News</h4>
                    <div class="ticker-wrap">
                        <ul id="tickerNews" class="vertical-ticker">
                            <?php
           /* $news = array_reverse($news);
            foreach ($homeLeatestNewsslide as $news) { ?>
                            <li>
                                <span><?= date('d-m-Y', strtotime($news->date)); ?></span>
                                <a href="<?= base_url('allimgs/home_images/propertynews/' . $news->pn_img); ?>"
                                    target="_blank">
                                    <img src="<?= base_url('allimgs/home_images/propertynews/' . $news->pn_img); ?>"
                                        alt="<?= htmlspecialchars($news->title); ?>" loading="lazy"
                                        style="display:none;">
                                    <?= htmlspecialchars($news->title); ?>
                                </a>

                            </li>
                            <?php } ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Latest Blogs -->
            <div class="col-lg-6 mb-4">
                <div class="holder" style="border: 1px solid #ccc; padding: 15px; border-radius: 8px;margin-top:20px;">
                    <h4>Latest Blogs</h4>
                    <div class="ticker-wrap">
                        <ul id="tickerBlogs" class="vertical-ticker">
                            <?php
            $i = 1;
            $blogs = array_reverse($blogs);
            foreach ($blogs as $value) { ?>
                            <li>
                                <span><?= date('d-m-Y', strtotime($value->date1)); ?></span>
                                <a href="<?= base_url('blog/' . $value->slug) ?>">
                                    <?= $value->title ?>
                                </a>
                            </li>
                            <?php } */?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>-->
      


    <section class="keyframess d-none d-md-block">
        <div class="container">
            <div class="row">
                <div class="headings text-center">
                    <h4>Other Key Services</h4>
                    <p>Our other Important Key Features which will help you out regarding property legality.</p>
                </div>
                <?php if(!empty($homeusb)){
      foreach($homeusb as $value){?>
                <div class="col-lg-4">
                    <div class="key">
                        <img src="<?=base_url()."allimgs/home_images/usp/".$value->image ?>" class="img-fluid"
                            width="80" alt="<?=$value->title?>" loading="lazy">
                        <h5><?= $value->title ?></h5>
                        <p><?= $value->content ?></p>
                    </div>
                </div>
                <?php } }?>
            </div>
        </div>
    </section>

    <?php $i = 1; if (!empty($homehilight)) {
foreach ($homehilight as $value) { ?>
    <section
        class="premium-highlight position-relative z-1 d-none d-md-block <?php echo ($i % 2 != 0) ? 'bg-vibrant' : 'bg-light'; ?>">
        <div class="container-fluid px-lg-5 px-4 py-5 position-relative z-2">
            <div class="row align-items-center g-5 flex-lg-nowrap flex-wrap">

                <!-- Image -->
                <div class="col-lg-6 <?php if ($i % 2 != 0) echo 'order-lg-2'; ?>"
                    data-aos="fade-<?php echo ($i % 2 != 0) ? 'left' : 'right'; ?>">
                    <div class="highlight-img-wrapper text-center">
                        <img src="<?= base_url("allimgs/home_images/services/" . $value->image) ?>"
                            class="img-fluid rounded-4 shadow-4 hover-scale" alt="<?= $value->title ?>" loading="lazy">
                    </div>
                </div>

                <!-- Content -->
                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="highlight-content glass-box px-lg-5 px-3 py-4 rounded-4 shadow-lg">
                        <h2 class="fw-bold text-white mb-4 display-5">Proclee Property Verification Report</h2>
                        <div class="rich-text fs-5 text-light mb-4">
                            <?= $value->content ?>
                        </div>
                        <?php if (!empty($value->button_text)) { ?>
                        <a href="<?= base_url('certificates') ?>"
                            class="btn btn-lg btn-light text-primary rounded-pill shadow px-5 py-2">
                            <?= $value->button_text ?>
                        </a>
                        <?php } ?>
                    </div>
                </div>

            </div>
        </div>

        <!-- Optional angled background -->
        <div class="angled-bg"></div>

    </section>
    <?php $i++; } } ?>



    <!-- One Glance, All Truth Section - Mobile Responsive -->
    <section class="hidden-risk-section py-4 py-md-5 d-md-none">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12">

                    <div class="mobile-live-auction-card">
                        <a href="https://www.proclee.com/welcome/live_auctions" class="live-auction-3d-btn">
                            <div class="card-content">
                                <div class="card-icon">
                                    <i class="fas fa-gavel"></i>
                                </div>
                                <div class="card-text">
                                    <h4>Live Property Auction</h4>
                                </div>
                            </div>
                            <div class="card-arrow">
                                <i class="fas fa-arrow-right"></i>
                            </div>
                            <div class="card-shine"></div>
                        </a>
                    </div>


            <div class="text-center mb-4 mb-md-5">
                <h2 class="hidden-risk-title mb-3"><b>Individual Verification Certificates You Can Generate</b></h2>
            </div>

                    <!-- Desktop Cards Grid -->
                    <div class="row g-3 g-md-4 d-none d-md-flex">
                        <!-- Property Auction Verification Card -->
                        <div class="col-md-6 col-lg-4">
                            <a href="<?= base_url('legal/auction-notices') ?>" class="risk-card-link">
                                <div class="risk-card">
                                    <div class="risk-card-header">
                                        <div class="risk-card-icon">
                                            <i class="fas fa-gavel"></i>
                                        </div>
                                        <h4>Property Auction Verification<br><span style="font-size:12px;">Report Preview</span></h4>
                                    </div>
                                    <div class="risk-card-content">
                                        <div class="risk-item">
                                            <span class="risk-label">Name of Newspaper</span>
                                            <div class="risk-bar risk-bar-1"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Date of Publication</span>
                                            <div class="risk-bar risk-bar-1"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Bank/FI Name</span>
                                            <div class="risk-bar risk-bar-1"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Auction PDF File</span>
                                            <div class="risk-bar risk-bar-1"></div>
                                        </div>
                                    </div>
                                    <div class="risk-card-footer">
                                        <button class="risk-btn risk-btn-1">View Details</button>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Public Notice Verification Card -->
                        <div class="col-md-6 col-lg-4">
                            <a href="<?= base_url('legal/publicnotice') ?>" class="risk-card-link">
                                <div class="risk-card">
                                    <div class="risk-card-header">
                                        <div class="risk-card-icon">
                                            <i class="fas fa-newspaper"></i>
                                        </div>
                                        <h4>Public Notice Verification<br><span style="font-size:12px;">Report Preview</span></h4>
                                    </div>
                                    <div class="risk-card-content">
                                        <div class="risk-item">
                                            <span class="risk-label">Type of Notice</span>
                                            <div class="risk-bar risk-bar-2"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Name of Newspaper</span>
                                            <div class="risk-bar risk-bar-2"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Date of Publication</span>
                                            <div class="risk-bar risk-bar-2"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Publishing Advocate</span>
                                            <div class="risk-bar risk-bar-2"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Notice PDF File</span>
                                            <div class="risk-bar risk-bar-2"></div>
                                        </div>
                                    </div>
                                    <div class="risk-card-footer">
                                        <button class="risk-btn risk-btn-2">View Details</button>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- RERA Verification Card -->
                        <div class="col-md-6 col-lg-4">
                            <a href="<?= base_url('legal/rera-approved-projects') ?>" class="risk-card-link">
                                <div class="risk-card">
                                    <div class="risk-card-header">
                                        <div class="risk-card-icon">
                                            <i class="fas fa-building"></i>
                                        </div>
                                        <h4>RERA Verification<br><span style="font-size:12px;">Report Preview</span></h4>
                                    </div>
                                    <div class="risk-card-content">
                                        <div class="risk-item">
                                            <span class="risk-label">Name of Project</span>
                                            <div class="risk-bar risk-bar-3"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">RERA registration no.</span>
                                            <div class="risk-bar risk-bar-3"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Plot no.</span>
                                            <div class="risk-bar risk-bar-3"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">RERA PDF File</span>
                                            <div class="risk-bar risk-bar-3"></div>
                                        </div>
                                    </div>
                                    <div class="risk-card-footer">
                                        <button class="risk-btn risk-btn-3">View Details</button>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- TNCP Verification Card -->
                        <div class="col-md-6 col-lg-4">
                            <a href="<?= base_url('legal/tncp-approved-projects') ?>" class="risk-card-link">
                                <div class="risk-card">
                                    <div class="risk-card-header">
                                        <div class="risk-card-icon">
                                            <i class="fas fa-file-contract"></i>
                                        </div>
                                        <h4>TNCP Verification<br><span style="font-size:12px;">Report Preview</span></h4>
                                    </div>
                                    <div class="risk-card-content">
                                        <div class="risk-item">
                                            <span class="risk-label">Name of Project</span>
                                            <div class="risk-bar risk-bar-4"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Plot no.</span>
                                            <div class="risk-bar risk-bar-4"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">TNCP PDF File</span>
                                            <div class="risk-bar risk-bar-4"></div>
                                        </div>
                                    </div>
                                    <div class="risk-card-footer">
                                        <button class="risk-btn risk-btn-4">View Details</button>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Court Case Verification Card -->
                        <div class="col-md-6 col-lg-4">
                            <a href="<?= base_url('legal/property-court-cases') ?>" class="risk-card-link">
                                <div class="risk-card">
                                    <div class="risk-card-header">
                                        <div class="risk-card-icon">
                                            <i class="fas fa-balance-scale"></i>
                                        </div>
                                        <h4>Court Case Verification<br><span style="font-size:12px;">Report Preview</span></h4>
                                    </div>
                                    <div class="risk-card-content">
                                        <div class="risk-item">
                                            <span class="risk-label">Case No./Year</span>
                                            <div class="risk-bar risk-bar-5"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Court Name</span>
                                            <div class="risk-bar risk-bar-5"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Petitioner</span>
                                            <div class="risk-bar risk-bar-5"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Respondent</span>
                                            <div class="risk-bar risk-bar-5"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Court Case PDF File</span>
                                            <div class="risk-bar risk-bar-5"></div>
                                        </div>
                                    </div>
                                    <div class="risk-card-footer">
                                        <button class="risk-btn risk-btn-5">View Details</button>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Govt. Attached Verification Card -->
                        <div class="col-md-6 col-lg-4">
                            <a href="<?= base_url('welcome/ed_list') ?>" class="risk-card-link">
                                <div class="risk-card">
                                    <div class="risk-card-header">
                                        <div class="risk-card-icon">
                                            <i class="fas fa-landmark"></i>
                                        </div>
                                        <h4>Govt. Attached Verification<br><span style="font-size:12px;">Report Preview</span></h4>
                                    </div>
                                    <div class="risk-card-content">
                                        <div class="risk-item">
                                            <span class="risk-label">Attachment Order Date</span>
                                            <div class="risk-bar risk-bar-6"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Order No.</span>
                                            <div class="risk-bar risk-bar-6"></div>
                                        </div>
                                        <div class="risk-item">
                                            <span class="risk-label">Current Status</span>
                                            <div class="risk-bar risk-bar-6"></div>
                                        </div>
                                    </div>
                                    <div class="risk-card-footer">
                                        <button class="risk-btn risk-btn-6">View Details</button>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Mobile Horizontal Scroll Cards -->
                    <div class="d-block d-md-none">
                        <div class="mobile-risk-scroll">
                            <div class="mobile-risk-cards">
                                <!-- Property Auction Verification Card -->
                                <div class="mobile-risk-card">
                                    <a href="<?= base_url('legal/auction-notices') ?>" class="mobile-risk-link">
                                        <div class="mobile-risk-header">
                                            <div class="mobile-risk-icon">
                                                <i class="fas fa-gavel"></i>
                                            </div>
                                            <h5>Property Auction</h5>
                                        </div>
                                        <div class="mobile-risk-content">
                                            <div class="mobile-risk-item">
                                                <span>Name of Newspaper</span>
                                                <div class="mobile-risk-bar mobile-bar-1"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Date of Publication</span>
                                                <div class="mobile-risk-bar mobile-bar-1"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Bank/FI Name</span>
                                                <div class="mobile-risk-bar mobile-bar-1"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Auction PDF File</span>
                                                <div class="mobile-risk-bar mobile-bar-1"></div>
                                            </div>
                                        </div>
                                        <div class="mobile-risk-footer">
                                            <button class="mobile-risk-btn mobile-btn-1">View</button>
                                        </div>
                                    </a>
                                </div>

                                <!-- Public Notice Verification Card -->
                                <div class="mobile-risk-card">
                                    <a href="<?= base_url('legal/publicnotice') ?>" class="mobile-risk-link">
                                        <div class="mobile-risk-header">
                                            <div class="mobile-risk-icon">
                                                <i class="fas fa-newspaper"></i>
                                            </div>
                                            <h5>Public Notice</h5>
                                        </div>
                                        <div class="mobile-risk-content">
                                            <div class="mobile-risk-item">
                                                <span>Type of Notice</span>
                                                <div class="mobile-risk-bar mobile-bar-2"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Name of Newspaper</span>
                                                <div class="mobile-risk-bar mobile-bar-2"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Date of Publication</span>
                                                <div class="mobile-risk-bar mobile-bar-2"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Publishing Advocate</span>
                                                <div class="mobile-risk-bar mobile-bar-2"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Notice PDF File</span>
                                                <div class="mobile-risk-bar mobile-bar-2"></div>
                                            </div>
                                        </div>
                                        <div class="mobile-risk-footer">
                                            <button class="mobile-risk-btn mobile-btn-2">View</button>
                                        </div>
                                    </a>
                                </div>

                                <!-- RERA Verification Card -->
                                <div class="mobile-risk-card">
                                    <a href="<?= base_url('legal/rera-approved-projects') ?>" class="mobile-risk-link">
                                        <div class="mobile-risk-header">
                                            <div class="mobile-risk-icon">
                                                <i class="fas fa-building"></i>
                                            </div>
                                            <h5>RERA Verification</h5>
                                        </div>
                                        <div class="mobile-risk-content">
                                            <div class="mobile-risk-item">
                                                <span>Name of Project</span>
                                                <div class="mobile-risk-bar mobile-bar-3"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>RERA registration no.</span>
                                                <div class="mobile-risk-bar mobile-bar-3"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Plot no.</span>
                                                <div class="mobile-risk-bar mobile-bar-3"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>RERA PDF File</span>
                                                <div class="mobile-risk-bar mobile-bar-3"></div>
                                            </div>
                                        </div>
                                        <div class="mobile-risk-footer">
                                            <button class="mobile-risk-btn mobile-btn-3">View</button>
                                        </div>
                                    </a>
                                </div>

                                <!-- TNCP Verification Card -->
                                <div class="mobile-risk-card">
                                    <a href="<?= base_url('legal/tncp-approved-projects') ?>" class="mobile-risk-link">
                                        <div class="mobile-risk-header">
                                            <div class="mobile-risk-icon">
                                                <i class="fas fa-file-contract"></i>
                                            </div>
                                            <h5>TNCP Verification</h5>
                                        </div>
                                        <div class="mobile-risk-content">
                                            <div class="mobile-risk-item">
                                                <span>Name of Project</span>
                                                <div class="mobile-risk-bar mobile-bar-4"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Plot no.</span>
                                                <div class="mobile-risk-bar mobile-bar-4"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>TNCP PDF File</span>
                                                <div class="mobile-risk-bar mobile-bar-4"></div>
                                            </div>
                                        </div>
                                        <div class="mobile-risk-footer">
                                            <button class="mobile-risk-btn mobile-btn-4">View</button>
                                        </div>
                                    </a>
                                </div>

                                <!-- Court Case Verification Card -->
                                <div class="mobile-risk-card">
                                    <a href="<?= base_url('legal/property-court-cases') ?>" class="mobile-risk-link">
                                        <div class="mobile-risk-header">
                                            <div class="mobile-risk-icon">
                                                <i class="fas fa-balance-scale"></i>
                                            </div>
                                            <h5>Court Case</h5>
                                        </div>
                                        <div class="mobile-risk-content">
                                            <div class="mobile-risk-item">
                                                <span>Case No./Year</span>
                                                <div class="mobile-risk-bar mobile-bar-5"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Court Name</span>
                                                <div class="mobile-risk-bar mobile-bar-5"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Petitioner</span>
                                                <div class="mobile-risk-bar mobile-bar-5"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Respondent</span>
                                                <div class="mobile-risk-bar mobile-bar-5"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Court Case PDF File</span>
                                                <div class="mobile-risk-bar mobile-bar-5"></div>
                                            </div>
                                        </div>
                                        <div class="mobile-risk-footer">
                                            <button class="mobile-risk-btn mobile-btn-5">View</button>
                                        </div>
                                    </a>
                                </div>

                                <!-- Govt. Attached Verification Card -->
                                <div class="mobile-risk-card">
                                    <a href="<?= base_url('welcome/ed_list') ?>" class="mobile-risk-link">
                                        <div class="mobile-risk-header">
                                            <div class="mobile-risk-icon">
                                                <i class="fas fa-landmark"></i>
                                            </div>
                                            <h5>Govt. Attached</h5>
                                        </div>
                                        <div class="mobile-risk-content">
                                            <div class="mobile-risk-item">
                                                <span>Attachment Order Date</span>
                                                <div class="mobile-risk-bar mobile-bar-6"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Order No.</span>
                                                <div class="mobile-risk-bar mobile-bar-6"></div>
                                            </div>
                                            <div class="mobile-risk-item">
                                                <span>Current Status</span>
                                                <div class="mobile-risk-bar mobile-bar-6"></div>
                                            </div>
                                        </div>
                                        <div class="mobile-risk-footer">
                                            <button class="mobile-risk-btn mobile-btn-6">View</button>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pt-5 pb-5">
        <div class="container">
            <div class="sec_title_wrap style_2 text-center">
                <h2 class="sec_title">
                    <a href="<?= base_url('blog') ?>" style="text-decoration: none; color: inherit;">Our Blogs</a>
                </h2>
                <p class="sec_desc">Smart Property Blogs for Smarter Decisions.</p>
            </div>

            <!-- Mobile Blogs Carousel -->
            <div class="d-block d-lg-none">
                <div id="blogCarouselMobile" class="carousel slide" data-bs-ride="carousel">
                    <button class="carousel-control-prev" type="button" data-bs-target="#blogCarouselMobile"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"
                            style="background-color: #000;"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#blogCarouselMobile"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"
                            style="background-color: #000;"></span>
                        <span class="visually-hidden">Next</span>
                    </button>

                    <div class="carousel-inner">
                        <?php
                        if (!empty($blogs)) {
                          $chunkSizeMobile = 1;
                          $chunksMobile = array_chunk($blogs, $chunkSizeMobile);

                          foreach ($chunksMobile as $index => $chunkMobile) { ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <div class="row list-layout">
                                <?php foreach ($chunkMobile as $blog) {
                      $blogUrl = base_url('blog/' . $blog->slug); ?>
                                <div class="col-12 mb-3">
                                    <a href="<?= $blogUrl ?>" style="text-decoration: none; color: inherit;">
                                        <div class="property-listing property-1 bg-white p-2 rounded border h-100">
                                            <div class="listing-img-wrapper">
                                                <img src="<?= strpos($blog->blogpic, 'http') === 0 
                    ? $blog->blogpic 
                    : base_url('allimgs/home_images/blog/'.$blog->blogpic) ?>" class="img-fluid mx-auto rounded"
                                                    alt="<?= htmlspecialchars($blog->title ?? 'Blog Title', ENT_QUOTES, 'UTF-8') ?>"
                                                    loading="lazy">
                                            </div>

                                            <div class="listing-content">
                                                <div class="listing-detail-wrapper-box">
                                                    <div
                                                        class="listing-detail-wrapper d-flex align-items-center justify-content-between">
                                                        <div class="listing-short-detail">
                                                            <span
                                                                class="label bg-light-danger text-danger d-inline-flex mb-2"><?= date('d-m-Y', strtotime($blog->date1)) ?></span>
                                                            <h4 class="listing-name mb-2">
                                                                <?= $blog->title ?? 'Blog Title' ?></h4>
                                                            <p>
                                                                <?php
                                      $words = explode(' ', strip_tags($blog->content));
                                      echo implode(' ', array_slice($words, 0, 10)) . (count($words) > 10 ? '...' : '');
                                      ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="listing-footer-wrapper" style="border:none;">
                                                    <div class="listing-detail-btn">
                                                        <span class="btn btn-sm px-4 fw-medium btn-primary">Read
                                                            more</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                        <?php }
                        } ?>
                    </div>
                </div>
            </div>

            <!-- Desktop Blogs Carousel -->
            <div class="d-none d-lg-block">
                <div id="blogCarouselDesktop" class="carousel slide" data-bs-ride="carousel">
                    <button class="carousel-control-prev" type="button" data-bs-target="#blogCarouselDesktop"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"
                            style="background-color: #000;"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#blogCarouselDesktop"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"
                            style="background-color: #000;"></span>
                        <span class="visually-hidden">Next</span>
                    </button>

                    <div class="carousel-inner">
                        <?php
                        if (!empty($blogs)) {
                          $chunkSizeDesktop = 4;
                          $chunksDesktop = array_chunk($blogs, $chunkSizeDesktop);

                          foreach ($chunksDesktop as $index => $chunkDesktop) { ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <div class="row list-layout">
                                <?php foreach ($chunkDesktop as $blog) {
                      $blogUrl = base_url('blog/' . $blog->slug); ?>
                                <div class="col-xl-6 col-lg-6 col-md-12 mb-3">
                                    <a href="<?= $blogUrl ?>" style="text-decoration: none; color: inherit;">
                                        <div class="property-listing property-1 bg-white p-2 rounded border h-100">
                                            <div class="listing-img-wrapper">
                                                <img src="<?= strpos($blog->blogpic, 'http') === 0 
                    ? $blog->blogpic 
                    : base_url('allimgs/home_images/blog/'.$blog->blogpic) ?>" class="img-fluid mx-auto rounded"
                                                    alt="<?= htmlspecialchars($blog->title ?? 'Blog Title', ENT_QUOTES, 'UTF-8') ?>"
                                                    loading="lazy">
                                            </div>

                                            <div class="listing-content">
                                                <div class="listing-detail-wrapper-box">
                                                    <div
                                                        class="listing-detail-wrapper d-flex align-items-center justify-content-between">
                                                        <div class="listing-short-detail">
                                                            <span
                                                                class="label bg-light-danger text-danger d-inline-flex mb-2"><?= date('d-m-Y', strtotime($blog->date1)) ?></span>
                                                            <h4 class="listing-name mb-2">
                                                                <?= $blog->title ?? 'Blog Title' ?></h4>
                                                            <p>
                                                                <?php
                                      $words = explode(' ', strip_tags($blog->content));
                                      echo implode(' ', array_slice($words, 0, 10)) . (count($words) > 10 ? '...' : '');
                                      ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="listing-footer-wrapper" style="border:none;">
                                                    <div class="listing-detail-btn">
                                                        <span class="btn btn-sm px-4 fw-medium btn-primary">Read
                                                            more</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                        <?php }
                        } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="news-section">
       <!-- <div class="bg_layer" style="background-image: url('allimgs/testimonials_bg.webp');"></div>-->
        <div class="bg_layer" style="background-color:#bde0ff;"></div>
        <div class="container">
            <div class="row">
                <div class="col-md-9">
                    <div class="text-center mb-4">
                        <h2 class="text-black">Property News</h2>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="filter-container">
                        <select id="cityFilter" class="form-select w-100 d-inline-block">
                            <option value="all">All Cities</option>
                            <?php if (!empty($newsCities)) {
              foreach ($newsCities as $city) {
                $citySlug = strtolower(str_replace(' ', '', $city->name));
                echo '<option value="' . $citySlug . '">' . $city->name . '</option>';
              }
            } ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row mt-4" id="newsCardsContainer">
                <?php if (!empty($homeLeatestNews)) {
        foreach ($homeLeatestNews as $news) {
          $cityKey = isset($cityMap[$news->city_id]) ? strtolower(str_replace(' ', '', $cityMap[$news->city_id])) : '';
      ?>
                <div class="col-md-4 news-card-wrapper" data-city="<?php echo $cityKey; ?>"
                    style="transition: opacity 0.3s ease;">
                    <div class="news-card mb-4">
                        <a href="<?= base_url('allimgs/home_images/propertynews/' . $news->pn_img); ?>" target="_blank">

                            <img src="<?= base_url('allimgs/home_images/propertynews/' . $news->pn_img); ?>"
                                alt="News Image" class="img-fluid" style="height:300px;" loading="lazy">
                        </a>
                        <div class="top">
                            <span class="flag-tag primary"><?php echo date("d-m-Y", strtotime($news->date)); ?></span>
                        </div>
                        <p>Name of Newspaper: <?php echo !empty($news->news_paper) ? $news->news_paper : ''; ?></p>
                        <h5>
                            <a href="<?= base_url('allimgs/home_images/propertynews/' . $news->pn_img); ?>"
                                target="_blank" style="text-decoration: none; color: inherit;">
                                <?php
                  $words = explode(' ', $news->title);
                  echo implode(' ', array_slice($words, 0, 10)) . (count($words) > 10 ? '...' : '');
                ?>
                            </a>
                        </h5>
                    </div>
                </div>
                <?php }
      } ?>
            </div>
        </div>
    </section>

    <section class="lat_blog" id="lats_blog" style="background:linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%)">
        <div class="container">
            <div class="headings text-center mt-4">
                <h2>Our Testimonials</h2>
            </div>

            <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php
        if (!empty($testimonial)) {
          $chunks = array_chunk($testimonial, 3);
          foreach ($chunks as $index => $chunk) {
        ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <div class="row justify-content-center">
                            <?php foreach ($chunk as $test) { ?>
                            <div class="col-lg-4 mb-3">
                                <div class="card border-1 text-center d-flex flex-column align-items-center p-3">
                                    <i class="fa fa-quote-left quote-icon mb-3"></i>
                                    <div class="top_head mb-3">
                                        <a href="#">
                                            <img src="<?= base_url('allimgs/home_images/home_testimonial/' . $test->blogpic) ?>"
                                                alt="<?= htmlspecialchars($test->title); ?> "
                                                style="height:142px; width:149px; object-fit:cover;" loading="lazy">
                                        </a>
                                    </div>
                                    <h5 class="card-title mb-2">
                                        <a href="#"
                                            style="text-decoration: none; color: inherit;"><?= htmlspecialchars($test->title); ?></a>
                                    </h5>
                                    <div class="meta mb-3">
                                        <span class="post-date"><?= htmlspecialchars($test->designation); ?></span>
                                    </div>
                                    <p class="mb-0">
                                        <strong data-full="<?= htmlspecialchars(strip_tags($test->content)); ?>">
                                            <?= strip_tags($test->content); ?>
                                        </strong>
                                    </p>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                    <?php
          }
        }
        ?>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </section>

    <section class="center_content text-center mt-3">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="imgbox">
                        <img src="<?= base_url('assets/images/safe-hands-new.png') ?>" class="img-fluid"
                            alt="<?=$value->title?>" loading="lazy">
                    </div>

                   <!-- <p style="font-size: 17px;margin-top: 20px;line-height:30px;">Before buying a property, it is important to confirm ownership, check due diligence, legal status, and regulatory compliance to avoid future disputes. Proclee allows you to perform <b>property verification online,</b> Live Property Auctions, <b>provide property act & by-laws and check legality of property.</b> Our platform also helps with <b>legal verification of property,</b> by verifying Public notices, Auction notices, RERA Property Verification, TNCP Property Verification, Court case Verification and Govt. Attachments. This helps you stay confident and legally secure during any transaction.</p>-->

                   <!-- <h4><?//=$securityinfo->securityinfo?></h4>
                    <p><a href="<?//= base_url('certificates') ?>" class="sssp">Generate Property Verification Report</a></p>-->

<h4 class="fw-bold mb-3 text-center ">
    Why Property Verification Matters
</h4>

<!-- Description -->
<p class="mb-4 section-text text-center">
    A single overlooked detail can lead to legal disputes, financial loss, or stalled property transactions.
    Proclee helps you verify property records online so you can make informed decisions with confidence.
</p>

<!-- Checklist -->
<ul class="list-unstyled row mx-auto section-list">
    <li class="col-md-6 mb-2">Ownership and due diligence checks</li>
    <li class="col-md-6 mb-2">Public and bank auction notices</li>
    <li class="col-md-6 mb-2">RERA and TNCP property verification</li>
    <li class="col-md-6 mb-2">Court case and litigation search</li>
    <li class="col-md-6 mb-2">Government attachment records</li>
</ul>

<!-- Closing line -->
<p class="closing-line text-center mt-3">
    Stay legally secure and move forward with clarity using Proclee.
</p>

                </div>
            </div>
        </div>
    </section>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const cityFilter = document.getElementById("cityFilter");
        const cards = document.querySelectorAll(".news-card-wrapper");

        function filterAndLimitCards(city) {
            let visibleCount = 0;

            cards.forEach(card => {
                const cardCity = card.getAttribute("data-city");

                if (city === "all" || cardCity === city) {
                    if (visibleCount < 3) {
                        card.style.display = "block";
                        card.style.opacity = "1";
                        visibleCount++;
                    } else {
                        card.style.display = "none";
                        card.style.opacity = "0";
                    }
                } else {
                    card.style.display = "none";
                    card.style.opacity = "0";
                }
            });
        }

        filterAndLimitCards("all");

        cityFilter.addEventListener("change", function() {
            const selectedCity = this.value;
            filterAndLimitCards(selectedCity);
        });
    });
    </script>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        let carousel = new bootstrap.Carousel(document.querySelector("#blogCarousel"), {
            interval: 6000,
            ride: "carousel",
            wrap: true
        });
    });
    </script>

    <script>
    function startTicker(tickerId) {
        const $ul = $("#" + tickerId);
        const itemHeight = $ul.find("li").outerHeight(true);
        const $originalItems = $ul.find("li").slice(0);

        $ul.css("top", "0").stop(true);
        $ul.empty().append($originalItems).append($originalItems.clone());

        let scrollPosition = 0;
        const totalItems = $originalItems.length;

        function scroll() {
            scrollPosition++;

            $ul.find("li").removeClass("animate-ticker");
            $ul.find("li").eq(scrollPosition).addClass("animate-ticker");

            $ul.animate({
                top: -(scrollPosition * itemHeight) + "px"
            }, 1200, function() {
                if (scrollPosition >= totalItems) {
                    scrollPosition = 0;
                    $ul.css("top", "0");
                }
            });
        }

        if ($ul.data("intervalId")) {
            clearInterval($ul.data("intervalId"));
        }

        const intervalId = setInterval(scroll, 3500);
        $ul.data("intervalId", intervalId);
    }

    $(document).ready(function() {
        startTicker("tickerNews");

        $(".tab-menu li").click(function() {
            $(".tab-menu li").removeClass("active");
            $(this).addClass("active");
            const target = $(this).data("target");
            $(".tab-content").hide();
            $("#" + target).show();

            if (target === "news") {
                startTicker("tickerNews");
            } else {
                startTicker("tickerBlogs");
            }
        });
    });

    let tickerIntervals = {};

    function startTicker(id) {
        clearInterval(tickerIntervals[id]);

        const $ticker = $("#" + id);
        if (!$ticker.length) return;
        tickerIntervals[id] = setInterval(function() {
           // if (!$ticker.is(":hover")) {
             if (!$ticker[0].matches(':hover')) {
                const $first = $ticker.find("li:first");
                $first.slideUp(300, function() {
                    $first.appendTo($ticker).show();
                });
            }
        }, 3000);
    }

    $(document).ready(function() {
        startTicker("tickerNews");

        $(".tab-menu li").click(function() {
            $(".tab-menu li").removeClass("active");
            $(this).addClass("active");

            const target = $(this).data("target");
            $(".tab-content").removeClass("active").hide();
            $("#" + target).addClass("active").show();

            startTicker(target === "news" ? "tickerNews" : "tickerBlogs");
        });
    });
    </script>

    <script>
    const numbers = document.querySelectorAll('.number');
    const speed = 100;

    numbers.forEach(num => {
        const updateCount = () => {
            const target = +num.getAttribute('data-target');
            const count = +num.innerText;
            const increment = target / speed;

            if (count < target) {
                num.innerText = Math.ceil(count + increment);
                setTimeout(updateCount, 20);
            } else {
                num.innerText = target;
            }
        };

        updateCount();
    });
    

    /*document.getElementById('goCityBtn').addEventListener('click', function() {
        const select = document.getElementById('cityFilter');
        const selectedOption = select.options[select.selectedIndex];
        const selectedValue = selectedOption.value;
        
        const baseUrl = '<?//= base_url("property-news/"); ?>';

        if (selectedValue === 'all') {
            window.location.href = baseUrl + 'MQ==';
        } else {
            const cityId = selectedOption.getAttribute('data-cityid');
            if (cityId) {
                function toBase64(str) {
                    return window.btoa(unescape(encodeURIComponent(str)));
                }
                const encodedCityId = toBase64(cityId);
                window.location.href = baseUrl + encodedCityId;
            } else {
                alert('Invalid city selected');
            }
        }
    });*/
    document.addEventListener('DOMContentLoaded', function () {

    const goCityBtn = document.getElementById('goCityBtn');
    const select = document.getElementById('cityFilter');

    // 🔒 safety checks (logic same)
    if (!goCityBtn || !select) return;

    goCityBtn.addEventListener('click', function () {
        const selectedOption = select.options[select.selectedIndex];
        const selectedValue = selectedOption.value;

        const baseUrl = '<?= base_url("property-news/"); ?>';

        if (selectedValue === 'all') {
            window.location.href = baseUrl + 'MQ==';
        } else {
            const cityId = selectedOption.getAttribute('data-cityid');
            if (cityId) {
                function toBase64(str) {
                    return window.btoa(unescape(encodeURIComponent(str)));
                }
                const encodedCityId = toBase64(cityId);
                window.location.href = baseUrl + encodedCityId;
            } else {
                alert('Invalid city selected');
            }
        }
    });

});

    </script>


<?php //$this->load->view('front/footer'); ?>
</body>
</html>