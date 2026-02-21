<!DOCTYPE html>
<html lang="en">

<head>
    <title>Live Property Auctions – How to Check Property Legality | Proclee</title>
    <meta name="description" content="Learn how to check live property auctions and verify property legality online. Step-by-step guide to avoid fraud in bank & government property auctions with Proclee.">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="Live Property Auctions – Property Check Guide">
    <meta property="og:description" content="Learn how to verify property legality in live bank & government auctions. Watch the Proclee guide.">
    <meta property="og:url" content="<?= base_url('welcome/video') ?>">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Live Property Auctions – Property Check Guide">
    <meta name="twitter:description" content="Learn how to verify property legality in live bank & government auctions. Watch the Proclee guide.">
    <meta name="twitter:image" content="<?= base_url('assets/images/live-property-auctions.jpg') ?>">
    <link rel="icon" type="image/x-icon" href="<?= base_url() ?>/assets/images/favicon.ico">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/css/bootstrap.min.css">
    <link href="<?= base_url('new_assets/libs/sweetalert2/sweetalert2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
    html {
        overflow-y: scroll;
    }

/* Wrapper */
.auction-features {
  max-width: 1200px;
  margin: 40px auto;
  padding: 0 20px;
}

/* Card */
.auction-feature {
  background: #0A475F;
  border-radius: 24px;
  box-shadow: 0 12px 40px rgba(0,0,0,0.2);
  padding: 30px;          /* ✅ CARD INNER GAP */
}


/* Equal height columns */
.video-text-card .row {
  min-height: 320px;
}

/* Common column */
.text-blue-col {
  padding: 20px;          /* inside spacing */
  display: flex;
  flex-direction: column;
  justify-content: center;
}


/* Text */
.text-blue-col h3,
.text-blue-col p {
  color: #ffffff;
}

.text-blue-col h3 {
  margin-bottom: 40px;
  font-size: 24px;
}

.text-blue-col p {
  font-size: 16px;
  margin-bottom: 25px;
}

/* Video */
.video-frame {
  background: #000;
  width: 100%;
  border-radius: 10px;
  box-shadow: 0 14px 32px rgba(0,0,0,0.45);
}


.video-responsive {
  position: relative;
  padding-bottom: 50.25%;
  height: 0;
}

.video-responsive iframe {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  border-radius: 8px;
}

/* Button */
.cloud-btn {
  display: inline-block;
  padding: 10px 22px;
  border: 1px solid #aab0ff;
  color: #fff;
  text-decoration: none;
  font-size: 14px;
  transition: 0.3s;
  max-width: fit-content;
}

.cloud-btn:hover {
  background: #fff;
  color: #1e2557;
}

/* Mobile */
@media (max-width: 768px) {
  .text-blue-col {
    padding: 20px;
  }
}
</style>

</head>
<body>
    <?php $this->load->view('front/header'); ?>

 <div class="auction-features">
  <div class="auction-feature video-text-card">
    <div class="row g-4 align-items-stretch">

      <div class="col-lg-6 text-blue-col">
        <div class="video-frame">
          <div class="video-responsive">
            <iframe src="https://www.youtube.com/embed/RFXuqZjMrio"
              allowfullscreen></iframe>
          </div>
        </div>
      </div>

      <div class="col-lg-6 text-blue-col">
        <h3>Step-by-Step Guide to Property Verification</h3>
        <p>
This video walks you through how to generate a property verification report on Proclee, from start to finish. It is simple, fast, and designed for anyone buying, selling, or verifying a property. Verify Public notice, Auction notice, Court cases, TNCP and RERA in one click.
        </p>
        <a class="cloud-btn" href="<?= base_url('welcome/certificates') ?>">Start Property Verification</a>
      </div>

    </div>
  </div>
</div>


<div class="auction-features">
  <div class="auction-feature video-text-card">
    <div class="row g-4 align-items-stretch">

      <div class="col-lg-6 text-blue-col">
        <div class="video-frame">
          <div class="video-responsive">
            <iframe src="https://www.youtube.com/embed/SXve6ccAsRU"
              allowfullscreen></iframe>
          </div>
        </div>
      </div>

      <div class="col-lg-6 text-blue-col">
        <h3>Step-by-Step Guide to Live Property Auctions</h3>
        <p>
         This video walks you through how to generate a property verification report on Proclee, from start to finish. It is simple, fast, and designed for anyone buying, selling, or verifying a property. Verify Public notice, Auction notice, Court cases, TNCP and RERA in one click.
        </p>
        <a class="cloud-btn" href="<?= base_url('welcome/live_auctions') ?>">Start Property Verification</a>
      </div>

    </div>
  </div>
</div>




<?php $this->load->view('front/footer'); ?>
</body>
</html>