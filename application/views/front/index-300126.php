  <!-- Top Banner -->
 <header class="hero">
  <div class="hero-overlay">
    <div class="container hero-content">
      <a href="<?= base_url('certificates') ?>" class="btn primary1">Complete Verification Report</a>
      <a href="<?= base_url('welcome/live_auctions') ?>" class="btn primary1">Live Property Report</a>
    </div>
  </div>
</header>

<!--<section class="section">
    <div class="container">
      <h2 class="title">
        Most Property Buyers Lose Money Not Because of Price <br />
        But Because of Hidden Risks.
      </h2>

      <div class="grid-5">
        <div class="icon-row">

      <div class="icon-card">
        <div class="icon">
            <img src="<?//=base_url().'assets-new/img/icon-1.webp'?>" alt="">
        </div>
        <p>RERA and TNCP Violation</p>
    </div>

    <div class="icon-card">
        <div class="icon">
            <img src="<?//=base_url().'assets-new/img/icon-2.webp'?>" alt="">
        </div>
        <p>Property Auction History</p>
    </div>

    <div class="icon-card">
        <div class="icon">
            <img src="<?//=base_url().'assets-new/img/icon-3.webp'?>" alt="">
        </div>
        <p>Pending Court Case</p>
    </div>


    <div class="icon-card">
        <div class="icon">
            <img src="<?//=base_url().'assets-new/img/icon-4.webp'?>" alt="">
        </div>
        <p>Disputed Ownership</p>
    </div>


<div class="icon-card">
        <div class="icon">
            <img src="<?//=base_url().'assets-new/img/icon-5.webp'?>" alt="">
        </div>
        <p>Bank and Govt. Attachments</p>
    </div>

</div>
</div>

      </div>
    </div>
  </section>-->

  

  <!-- Section 3 -->
  <section class="section">
    <div class="container">
      <h2 class="title">Real Buyers. Real Risks. Real Decisions.</h2>

      <div class="grid-3">
        <div class="card">
          <img src="<?=base_url().'assets-new/img/property-dispute.png'?>" alt="">
        </div>

        <div class="card">
          <img src="<?=base_url().'assets-new/img/bank-auction.png'?>" alt="">
        </div>

        <div class="card">
          <img src="<?=base_url().'assets-new/img/rera-and-tncp-violation.png'?>" alt="">
        </div>

         <div class="card">
          <img src="<?=base_url().'assets-new/img/court_case.png'?>" alt="">
        </div>

         <div class="card">
          <img src="<?=base_url().'assets-new/img/govt-attachment.png'?>" alt="">
        </div>

      </div>
    </div>
  </section>

  <!-- Section 2 -->
  <section class="section light">
    <div class="container">
      <h2 class="title1"><b>What Proclee Verifies For You</b></h2>

      <div class="grid-6">
        <div class="icon-card1">
         <div class="icon">    
        <img src="<?=base_url().'assets-new/img/service-1.webp'?>" alt="">
        <a  href="<?= base_url('verify-public-notices-in-newspapers') ?>"><p>Public Notices in Newspapers</p></a></div></div>
      
       <div class="icon-card1">
         <div class="icon">    
        <img src="<?=base_url().'assets-new/img/service-2.webp'?>" alt="">
        <a href="<?= base_url('legal/auction-notices') ?>"><p>Archived Property Auction Notices </p></a></div></div>

         <div class="icon-card1">
         <div class="icon">    
        <img src="<?=base_url().'assets-new/img/icon-3.webp'?>" alt="">
         <a href="<?= base_url('legal/property-court-cases') ?>"><p>Property court case verification</p></a></div></div>

         <div class="icon-card1">
         <div class="icon">    
        <img src="<?=base_url().'assets-new/img/service-4.webp'?>" alt="">
        <a href="<?= base_url('legal/rera-approved-projects') ?>"><p>RERA Property-wise Verification</p></a></div></div>

        <div class="icon-card1">
         <div class="icon">    
        <img src="<?=base_url().'assets-new/img/service-5.webp'?>" alt="">
        <a href="<?= base_url('legal/tncp-approved-projects') ?>"><p>T&CP Property-wise Verification</p></a></div></div>

         <div class="icon-card1">
         <div class="icon">    
        <img src="<?=base_url().'assets-new/img/service-6.webp'?>" alt="">
        <a href="<?= base_url('welcome/property-attached-by-govt') ?>"> <p>Property Attached by Govt.</p></a></div></div>

      </div>

      <div class="center mt-20">
        <a href="<?= base_url('certificates') ?>" class="btn primary" >Complete Verification</a>
      </div>
    </div>
  </section>

<!----video part---->

   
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
<!--- imapt section---->
  <section class="about_us pb-4 d-none d-md-block">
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
                        <div class="icon-box"><img src="allimgs/icon1.webp" style="width: 32px;"
                                alt="" loading="lazy"></div>
                        <div class="counter"><span class="number" data-target="<?= $total_properties ?>">0</span>+</div>
                        <div class="label"> verified property searches Empowering confident decision</div>
                    </div>
                    <div class="counter-box">
                        <div class="icon-box"><img src="allimgs/icon2.webp" style="width: 32px;"
                                alt="" loading="lazy"></div>
                        <div class="label" style="font-size:20px;font-weight: 800; margin-bottom:0;">Immediate
                            verification </div>
                        <!-- <div class="counter"><span class="number" data-target="53">0</span> +</div> -->
                        <div class="label">turnaround time fast and reliable property verification </div>
                    </div>
                    <div class="counter-box">
                        <div class="icon-box"><img src="allimgs/icon3.webp" style="width: 32px;"
                                alt="" loading="lazy"></div>
                        <!-- <div class="label">Total Value Saved</div> -->
                        <div class="counter"><span class="number" data-target="99.9">0</span> %</div>
                        <div class="label">Accuracy and compliance in document validation </div>
                    </div>
                    <div class="counter-box">
                        <div class="icon-box"><img src="allimgs/icon4.webp" style="width: 32px;"
                                alt="" loading="lazy"></div>
                        <!-- <div class="label"></div> -->
                        <div class="counter"><span class="number" data-target="95">0</span>% +</div>
                        <div class="label">Customer satisfaction rate consistently high satisfaction based on verified
                            user feed back</div>
                    </div>

                    <div class="counter-box">
                        <div class="icon-box"><img src="allimgs/icon55.webp" style="width: 32px;"
                                alt="" loading="lazy"></div>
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


<!---app download-->
  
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
<!---------Testimonials--------->
 <section class="lat_blog" id="lats_blog" >
        <div class="container">
            <div class="headings text-center">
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

  <!-- Bottom CTA -->
  <section class="cta">
    <div class="container cta-box" style="max-width: 1000px;">
      <h2>Why Property Verification Matters</h2>
<p>A single overlooked detail can lead to legal disputes, financial loss, or stalled property transactions.
<br>Proclee helps you verify property records online so you can make informed decisions with confidence.</p>
      <div class="cta-points">
        <p>✅ Ownership and due diligence checks</p>
        <p>✅ Public and bank auction notices</p>
        <p>✅ RERA and TNCP property verification</p>
        <p>✅ Court case and litigation search</p>
        <p style="margin-left: -32px;">✅ Government attachment records</p>
      </div>
<p>Stay legally secure and move forward with clarity using Proclee.</p>
      <div class="center mt-20">
        <a href="#" class="btn primary big">Verify My Property</a>
      </div>
    </div>
  </section>