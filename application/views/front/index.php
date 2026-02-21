<?php $this->load->view('front/header'); ?>
<html>

<head>
    <meta name="facebook-domain-verification" content="tpgguxitjwf8c1nwhetsisu3pvh4j3" />
    <meta name="description"
        content="Verify property ownership online with quick legal checks, document review, and risk assessment. Proclee helps you confirm ownership details before you buy now.">
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->

</head>

<body>

    <link rel="stylesheet" type="text/css" href="https://html.tonatheme.com/2023/inventive/assets/css/icomoon.css">

    <?php 
    // Preload first hero image for faster Largest Contentful Paint (LCP)
    if(!empty($homebanner)) {
        $firstBanner = $homebanner[0];
        $ext = strtolower(pathinfo($firstBanner->slidepic, PATHINFO_EXTENSION));
        if($ext !== 'webm' && $ext !== 'mp4'){ ?>
    <link rel="preload" as="image" href="<?= base_url("allimgs/home_images/banner/".$firstBanner->slidepic) ?>"
        fetchpriority="high">
    <?php } } ?>
    <style>
    .carousel-item {
        transition: transform 1.5s ease-in-out !important;
        /* Slower transition (1.5 seconds) */
    }

    .news-section .carousel-item {
        transition: opacity 0.2s ease-in-out !important;
        /* Fast and smooth */
        opacity: 1;
    }

    .solutions_sec_2 {
        background-size: cover;
        background-position: center;
    }

    /* news ticker  */
    .holder {
        background-color: #ffffff;
        width: auto;
        padding: 0;
        font-family: inherit;
        border-radius: 10px;
    }

    h4.solutions_title1 {
        font-size: 20px;
        background: #03343b;
        color: #fff;
        text-align: center;
        padding: 5px 0;
        margin: 0;
        border-radius: 5px 5px 0 0;
    }

    .tab-menu {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        cursor: pointer;
        justify-content: center;
    }

    .tab-menu li {
        background: #ddd;
        margin-right: 5px;
        border-radius: 5px 5px 0 0;
        font-weight: 500;
        padding: 5px 50px;
    }

    .card strong {
        position: relative;
        display: inline-block;
        cursor: pointer;
    }

    .card strong::after {
        content: attr(data-full);
        position: absolute;
        bottom: 120%;
        left: 50%;
        transform: translateX(-50%);
        background: #333;
        color: #fff;
        padding: 10px;
        white-space: normal;
        width: 250px;
        border-radius: 5px;
        font-size: 14px;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.3s ease;
        z-index: 999;
    }

    .card strong:hover::after {
        opacity: 1;
    }

    .tab-menu li.active {
        background: #03343b;
        color: white;
    }

    .tab-content {
        display: none;
        height: 280px;
        overflow: hidden;
        padding: 10px 20px;
        border: 2px solid #ddd;
        border-radius: 10px;
    }

    .tab-content.active {
        display: block;
    }

    .ticker-wrap {
        position: relative;
        height: 260px;
        overflow: hidden;
    }

    .vertical-ticker {
        position: absolute;
        width: 100%;
        margin: 0;
        padding: 0;
    }

    .vertical-ticker li {
        list-style: none;
        padding: 10px 0;
        border-bottom: 1px dotted #ccc;
        font-size: 15px;
    }

    .vertical-ticker li span {
        color: #333;
        font-size: 13px;
    }

    .vertical-ticker li a {
        color: #0A475F;
        text-decoration: underline;
        text-underline-offset: 3px;
        font-weight: 500;
        margin-left: 7px;
    }

    .carousel-control-prev,
    .carousel-control-next {
        width: 40px;
        height: 40px;
        background: #03343b;
        border-radius: 50%;
        opacity: 1;
        top: 50%;
        transform: translateY(-50%);
    }

    .carousel-control-prev {
        left: -50px;
    }

    .carousel-control-next {
        right: -50px;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        width: 20px;
        height: 20px;
    }

    @media (max-width: 1200px) {
        .carousel-control-prev {
            left: 0;
        }

        .carousel-control-next {
            right: 0;
        }
    }

    .lat_blog .card {
        height: 100%;
        display: flex;
        flex-direction: column;
        margin-bottom: 20px;
        position: relative;
        padding: 20px;
    }

    .lat_blog .card .top_head {
        text-align: center;
        margin-bottom: 15px;
    }

    .lat_blog .card .top_head img {
        border-radius: 50%;
        height: 142px;
        width: 142px;
        object-fit: cover;
    }

    .lat_blog .card-title {
        margin: 15px 0;
        font-size: 18px;
    }

    .lat_blog .card .meta {
        margin-bottom: 15px;
    }

    .lat_blog .card span strong {
        display: block;
        font-size: 14px;
        line-height: 1.6;
        margin-top: 10px;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
    }

    .lat_blog .carousel-item .row {
        display: flex;
        flex-wrap: wrap;
    }

    .lat_blog .carousel-item .col-lg-4 {
        display: flex;
        margin-bottom: 20px;
    }

    @keyframes fadeSlideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-ticker {
        animation: fadeSlideUp 0.6s ease-in-out;
    }

.news-section {
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
    background-color: #c3cfe2; /* SAME as testimonials end */
}


#lats_blog {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    padding: 2px 0;   /* top-bottom spacing */
    margin: 0 !important;
}

#lats_blog::before {
    content: "";
    display: block;
    height: 1px;
    background: inherit;
}


#lats_blog {
    margin-top: -1px;
}

    .lat_blog .quote-icon {
        position: absolute;
        top: 0px;
        left: 20px;
        font-size: 60px;
        color: rgba(252, 207, 143, 0.4);
        z-index: 1;
    }

    .solutions_link_wrap {
        display: block;
        text-decoration: none;
        color: inherit;
    }

    .solutions_link_wrap:hover .solutions_block_one {
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        cursor: pointer;
    }

    .vertical-ticker {
        max-height: 240px;
        overflow-y: auto;
        list-style: none;
        padding: 0;
        margin: 0;
        scroll-behavior: smooth;
    }

    .vertical-ticker li {
        padding: 8px 0;
        border-bottom: 1px solid #eee;
    }

    .vertical-ticker::-webkit-scrollbar {
        width: 6px;
    }

    .vertical-ticker::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .vertical-ticker::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    .vertical-ticker::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
    }

/* === Final Responsive Hero Section Fix === */
/* Ensure no horizontal scroll and edge-to-edge carousel */
body, html {
  overflow-x: hidden;
  margin: 0;
  padding: 0;
}

/* Remove padding on container-fluid if used */
.container-fluid {
  padding-left: 0 !important;
  padding-right: 0 !important;
}

.hero_section {
  position: relative;
  width: 100vw;
  overflow: visible;
  margin: 0;
  padding: 0;
}

.hero_section .carousel,
.hero_section .carousel-inner,
.hero_section .carousel-item {
  width: 100vw;
  margin: 0;
  padding: 0;
}

.hero_section .carousel-item img,
.hero_section .carousel-item video {
  width: 100vw;
  height: auto;
  object-fit: cover;
  object-position: center;
  display: block;
}

/* Ensure caption stays centered */
.carousel-caption.custom-caption {
  position: absolute !important;
  left: 20% !important;   /* Adjusted back to your old position */
  top: 85% !important;
  transform: translate(-50%, -50%) !important;
  right: auto !important;
  width: 12% !important;
  padding: 0;
}


@media (max-width: 768px) {
    .hero_section .carousel,
    .hero_section .carousel-inner,
    .hero_section .carousel-item {
        height: auto !important;
    }

    .hero_section .carousel-item img,
    .hero_section .carousel-item video {
        height: auto !important;
    }
}

body, html {
    overflow-x: hidden; /* Prevents horizontal scrollbars */
}


    .counter-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
        margin: 0 auto;
        padding: 8px 15px;
    }

    .counter-box {
        background: #DEF1F4;
        padding: 20px 15px;
        text-align: center;
        border-radius: 16px;
        box-shadow: 1px 6px 10px rgba(0, 0, 0, 0.09);
        border: 1px solid #ddd;
        flex: 1 1 200px;
        max-width: 300px;
        transition: transform 0.3s ease;
    }

    .counter-box:hover {
        transform: translateY(-8px);
    }

    .icon-box {
        width: 60px;
        height: 60px;
        margin: 0 auto 10px;
        background-color: #0A475F;
        color: #fff;
        font-size: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 10px rgba(10, 71, 95, 0.2);
    }

    .counter {
        font-size: 45px;
        font-weight: bold;
        color: #0A475F;
        line-height: 40px;
        margin: 0px 0;
    }

    .counter span.number {
        font-size: 45px;
        font-weight: bold;
        color: #0A475F;
    }

    .counter-box .label {
        font-size: 16px;
        color: #0A475F;
        line-height: 1.3;
        margin: 5px 0 0px;
    }

    @media (max-width: 768px) {
        .counter-container {
            flex-direction: column;
            align-items: center;
        }

        .live-auction-btn {
            display: none !important;
        }

        .counter-box {
            max-width: 90%;
        }
    }
    </style>
     <style>
/* HERO BACKGROUND */
.cloud-hero {
  background: linear-gradient(135deg, #151a3b, #1e2557);
  padding: 80px 0;
  color: #fff;
  font-family: "Segoe UI", sans-serif;
  position: relative;
  overflow: hidden;
}

/* Diagonal Accent */
.cloud-hero::after {
  content: "";
  position: absolute;
  right: -120px;
  top: 0;
  width: 45%;
  height: 100%;
  background: linear-gradient(135deg, #00a0c8, #5b5fc7);
  transform: skewX(-15deg);
}

.cloud-container {
  max-width: 1200px;
  margin: auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: relative;
  z-index: 2;
  padding: 0 20px;
}

/* Text */
.cloud-content {
  max-width: 520px;
}

.cloud-content h1 {
  font-size: 42px;
  font-weight: 300;
  margin-bottom: 20px;
}

.cloud-content p {
  font-size: 16px;
  line-height: 1.6;
  color: #d6d8ff;
  margin-bottom: 30px;
}

/* Button */
.cloud-btn {
  display: inline-block;
  padding: 12px 28px;
  border: 1px solid #aab0ff;
  color: #fff;
  text-decoration: none;
  font-size: 14px;
  letter-spacing: 1px;
  transition: 0.3s;
}

.cloud-btn:hover {
  background: #fff;
  color: #1e2557;
}

/* Video */
.cloud-media {
  width: 520px;
}

.video-frame {
  background: #000;
  padding: 8px;
  border-radius: 4px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.4);
}

/* Responsive iframe */
.video-responsive {
  position: relative;
  padding-bottom: 56.25%; /* 16:9 */
  height: 0;
}

.video-responsive iframe {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  border-radius: 3px;
}

/* RESPONSIVE */
@media (max-width: 992px) {
  .cloud-container {
    flex-direction: column;
    text-align: center;
  }

  .cloud-media {
    width: 100%;
    max-width: 560px;
    margin-top: 40px;
  }

  .cloud-hero::after {
    display: none;
  }

  .cloud-content h1 {
    font-size: 32px;
  }
}

@media (max-width: 576px) {
  .cloud-content h1 {
    font-size: 28px;
  }

  .cloud-content p {
    font-size: 15px;
  }
}


    </style>
    <style>
/* Section spacing */
.center_content {
    padding-top: 24px;
    padding-bottom: 28px;
}

/* Paragraph text */
.center_content p {
    font-size: 15.5px;
    line-height: 24px;
    max-width: 750px;
    margin: 0 auto 14px auto;
}

/* Wrapper to center the checklist block */
.center_content .section-list-wrapper {
    display: flex;
    justify-content: center;
}

/* Checklist container */
.center_content .section-list {
    max-width: 720px; /* visually balanced center width */
    margin: 12px auto 18px auto;
    font-size: 15.5px;
    line-height: 24px;
}

/* Checklist items */
.center_content .section-list li {
    position: relative;
    padding-left: 26px;
    margin-bottom: 10px;
    text-align: left;
    font-weight: 500;
}

/* Tick icon */
.center_content .section-list li::before {
    content: "✓";
    position: absolute;
    left: 0;
    top: 1px;
    color: #0d6efd;
    font-weight: 600;
    font-size: 15px;
}

/* Closing line */
.center_content .closing-line {
    font-weight: 400;
    opacity: 0.9;
    margin-top: 6px;
}

    </style>

    <style>
    @media (max-width: 767px) {

        /* Reduce padding on sections for tighter mobile layout */
        section.pt-5.pb-5 {
            padding-top: 2rem !important;
            padding-bottom: 2rem !important;
        }

        section.pt-4.pb-4 {
            padding-top: 1.5rem !important;
            padding-bottom: 1.5rem !important;
        }

        /* Reduce margins on rows and containers */
        .container .row.mb-4 {
            margin-bottom: 1rem !important;
        }

        .container .row.mt-4 {
            margin-top: 1rem !important;
        }

        /* Adjust carousel controls for better mobile fit */
        .carousel-control-prev,
        .carousel-control-next {
            width: 30px;
            height: 30px;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            width: 15px;
            height: 15px;
        }

        /* Remove background image from newspaper section on mobile */
        .bg_layer {
            display: none !important;
        }

        /* Reduce separation between blogs and newspaper sections on mobile */
        .news-section {
            margin-top: 3rem !important;
        }

        /* Make Property News heading visible on mobile */
        .news-section h2 {
            color: #000 !important;
        }
    }

    @media (min-width: 768px) {
        .hidden-risk-section {
            display: none !important;
        }
    }


    
   /* ===============================
   BUTTON GROUP CONTAINER
================================ */
.hero-btn-group {
    display: flex;
    gap: 20px;
    margin-top: 30px;
}

@media (max-width: 768px) {
    .hero-btn-group {
        flex-direction: column;
        align-items: flex-start;
    }
}

/* ===============================
   COMMON BUTTON STYLE
================================ */
.hero-btn {
    min-width: 240px;
    height: 64px;

    background: #0A475F;
    color: #ffffff !important;

    border: none;
    border-radius: 12px;          /* square with slight rounding */
    font-weight: 700;
    font-size: 18px;
    font-family: 'Inter', sans-serif;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;

    text-decoration: none;
    white-space: nowrap;          /* text ek line me */

    box-shadow: 0 6px 20px rgba(0,0,0,0.35);
    position: relative;
    overflow: hidden;

    cursor: pointer;
    transition: background 0.3s ease,
                color 0.3s ease,
                box-shadow 0.3s ease,
                transform 0.3s ease;
}

/* ===============================
   SHIMMER EFFECT (NORMAL STATE)
================================ */
.hero-btn::before {
    content: "";
    position: absolute;
    inset: 0;
    left: -100%;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255,255,255,0.4),
        transparent
    );
    animation: shimmer 2.5s infinite;
    z-index: 0;
    pointer-events: none;
}

/* Keep text & dot above shimmer */
.hero-btn > * {
    position: relative;
    z-index: 1;
}

/* ===============================
   HOVER / FOCUS STATE
   (NO BLACK / NO GREY TEXT)
================================ */
.hero-btn:hover,
.hero-btn:focus {
    background: #0A475F !important;
    color: #ffffff !important;
    text-decoration: none;
    box-shadow: 0 8px 24px rgba(0,0,0,0.45);
    transform: translateY(-2px);
}

/* Disable shimmer on hover */
.hero-btn:hover::before,
.hero-btn:focus::before {
    display: none;
}

/* Force text color on hover (Bootstrap override safe) */
.hero-btn:hover > *,
.hero-btn:focus > * {
    color: #000000 !important;
    opacity: 1 !important;
}

/* ===============================
   LIVE PROPERTY RED DOT
================================ */
.hero-btn.live .pulse-dot {
    width: 8px;
    height: 8px;
    background: red;
    border-radius: 50%;
    flex-shrink: 0;
}

/* ===============================
   SHIMMER ANIMATION
================================ */
@keyframes shimmer {
    0% {
        left: -100%;
    }
    100% {
        left: 100%;
    }
}
    </style>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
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
                        <div class="carousel-caption custom-caption d-flex flex-column" style="
                position: absolute;
                top: 85%;
                left: 20%;
                transform: translate(-50%, -50%);
                padding: 0;
                width: 12%;
            ">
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

                                                        <div class="hero-btn-group">
    <a href="<?= base_url('video') ?>" class="btn btn-lg hero-btn"><span style="margin-left: -24px;">👉 </span>Watch Tutorials
    </a>

    <a href="<?= base_url('welcome/live_auctions') ?>" class="btn btn-lg hero-btn live">
        <span class="pulse-dot"></span>
        Live Property Auction
    </a>
</div>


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

    


    <style>
    /* --- Mobile Live Auction Card --- */
    .mobile-live-auction-card {
        text-align: center;
        margin-top: 30px;
        margin-bottom: 60px;
    }

    /* --- Button Styling --- */
    .mobile-live-auction-card .live-auction-3d-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        /* text and arrow at ends */
        max-width: 320px;
        margin: 0 auto;
        padding: 8px 12px;
        background: #0A475F;
        color: #fff;
        border-radius: 12px;
        text-decoration: none;
        border: 1px solid rgba(0, 0, 0, 0.1);
        box-shadow:
            0 5px 15px rgba(0, 0, 0, 0.1),
            0 2px 8px rgba(0, 0, 0, 0.08),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        overflow: hidden;
        -webkit-tap-highlight-color: transparent;
        touch-action: manipulation;
        -webkit-user-select: none;
        -webkit-touch-callout: none;
        -webkit-appearance: none;
        outline: none;
    }

    /* --- Hover Effect --- */
    .mobile-live-auction-card .live-auction-3d-btn:hover {
        transform: translateY(-4px);
        box-shadow:
            0 8px 20px rgba(0, 0, 0, 0.15),
            0 4px 12px rgba(0, 0, 0, 0.1),
            inset 0 1px 0 rgba(255, 255, 255, 0.3);
    }

    /* --- Card Content --- */
    .mobile-live-auction-card .card-content {
        display: flex;
        align-items: center;
        gap: 4px;
        /* smaller gap between icon and text */
        flex: 1;
    }

    .mobile-live-auction-card .card-text h4 {
        margin: 0;
        font-size: 12px;
        font-weight: 600;
        color: #fff;
        line-height: 1.2;
        white-space: nowrap;
    }

    /* --- Icon Circle --- */
    .mobile-live-auction-card .card-icon {
        width: 28px;
        height: 28px;
        background: linear-gradient(145deg, #0A475F, #03343b);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow:
            0 3px 8px rgba(10, 71, 95, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
        animation: pulse 2s infinite;
    }

    .mobile-live-auction-card .card-icon i {
        font-size: 12px;
        color: #fff;
    }

    /* --- Right Arrow --- */
    .mobile-live-auction-card .card-arrow {
        width: 22px;
        height: 22px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }

    .mobile-live-auction-card .card-arrow i {
        color: #fff;
        font-size: 10px;
        transition: transform 0.3s ease;
    }

    /* Hover arrow movement */
    .mobile-live-auction-card .live-auction-3d-btn:hover .card-arrow {
        background: rgba(255, 255, 255, 0.3);
        transform: translateX(3px);
    }

    .mobile-live-auction-card .live-auction-3d-btn:hover .card-arrow i {
        transform: translateX(3px);
    }

    /* --- Shine Effect --- */
    .mobile-live-auction-card .card-shine {
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        transition: left 0.6s ease;
        z-index: 1;
    }

    .mobile-live-auction-card .live-auction-3d-btn:hover .card-shine {
        left: 100%;
    }

    /* --- Pulse Animation --- */
    @keyframes pulse {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.05);
        }
    }

    /* --- Responsive Tweaks --- */
    @media (max-width: 576px) {
        .mobile-live-auction-card .card-icon {
            width: 26px;
            height: 26px;
        }

        .mobile-live-auction-card .card-icon i {
            font-size: 11px;
        }

        .mobile-live-auction-card .card-text h4 {
            font-size: 11px;
        }

        .mobile-live-auction-card .card-arrow {
            width: 20px;
            height: 20px;
        }

        .mobile-live-auction-card .card-arrow i {
            font-size: 9px;
        }
    }


    /* Hidden Risk Section Styles */
    .hidden-risk-section {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        position: relative;
        overflow: hidden;
    }

    .hidden-risk-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('<?= base_url("allimgs/services_home.webp") ?>') no-repeat center center;
        background-size: cover;
        opacity: 0.1;
        z-index: 0;
    }

    .hidden-risk-section .container {
        position: relative;
        z-index: 1;
    }

    .hidden-risk-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #0A475F;
        text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        line-height: 1.2;
    }

    .hidden-risk-subtitle {
        font-size: 1.1rem;
        color: #6c757d;
        font-weight: 500;
    }

    .risk-card-link {
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
    }

    .risk-card {
        background: #fff;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .risk-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }

    .risk-card-header {
        background: linear-gradient(135deg, #0A475F, #03343b);
        color: white;
        padding: 20px;
        text-align: center;
        position: relative;
    }

    .risk-card-icon {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 20px;
    }

    .risk-card-header h4 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
        line-height: 1.3;
    }

    .risk-card-content {
        padding: 20px;
        flex: 1;
    }

    .risk-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #f0f0f0;
    }

    .risk-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }

    .risk-label {
        font-size: 0.9rem;
        color: #555;
        font-weight: 500;
        flex: 1;
    }

    .risk-bar {
        width: 40%;
        height: 8px;
        border-radius: 4px;
        margin-left: 10px;
    }

    .risk-bar-1 {
        background: linear-gradient(45deg, #009688, #4db6ac);
    }

    .risk-bar-2 {
        background: linear-gradient(45deg, #3f51b5, #7986cb);
    }

    .risk-bar-3 {
        background: linear-gradient(45deg, #9c27b0, #ba68c8);
    }

    .risk-bar-4 {
        background: linear-gradient(45deg, #e91e63, #f06292);
    }

    .risk-bar-5 {
        background: linear-gradient(45deg, #ff9800, #ffb74d);
    }

    .risk-bar-6 {
        background: linear-gradient(45deg, #2196f3, #64b5f6);
    }

    .risk-card-footer {
        padding: 15px 20px 20px;
        text-align: center;
    }

    .risk-btn {
        width: 100%;
        padding: 12px 20px;
        border: none;
        border-radius: 25px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .risk-btn-1 {
        background: linear-gradient(45deg, #009688, #4db6ac);
        color: white;
    }

    .risk-btn-2 {
        background: linear-gradient(45deg, #3f51b5, #7986cb);
        color: white;
    }

    .risk-btn-3 {
        background: linear-gradient(45deg, #9c27b0, #ba68c8);
        color: white;
    }

    .risk-btn-4 {
        background: linear-gradient(45deg, #e91e63, #f06292);
        color: white;
    }

    .risk-btn-5 {
        background: linear-gradient(45deg, #ff9800, #ffb74d);
        color: white;
    }

    .risk-btn-6 {
        background: linear-gradient(45deg, #2196f3, #64b5f6);
        color: white;
    }

    .risk-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    /* Mobile Horizontal Scroll Styles */
    .mobile-risk-scroll {
        overflow-x: auto;
        overflow-y: hidden;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        -ms-overflow-style: none;
        padding: 10px 0;
    }

    .mobile-risk-scroll::-webkit-scrollbar {
        display: none;
    }

    .mobile-risk-cards {
        display: flex;
        gap: 15px;
        padding: 0 15px;
        width: max-content;
    }

    .mobile-risk-card {
        flex: 0 0 280px;
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }

    .mobile-risk-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .mobile-risk-link {
        text-decoration: none;
        color: inherit;
        display: block;
        height: 100%;
    }

    .mobile-risk-header {
        background: linear-gradient(135deg, #0A475F, #03343b);
        color: white;
        padding: 15px;
        text-align: center;
        border-radius: 12px 12px 0 0;
    }

    .mobile-risk-icon {
        width: 35px;
        height: 35px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 8px;
        font-size: 14px;
    }

    .mobile-risk-header h5 {
        margin: 0;
        font-size: 0.9rem;
        font-weight: 600;
        line-height: 1.2;
    }

    .mobile-risk-content {
        padding: 12px 15px;
    }

    .mobile-risk-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
        padding-bottom: 6px;
        border-bottom: 1px solid #f0f0f0;
    }

    .mobile-risk-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
    }

    .mobile-risk-item span {
        font-size: 0.75rem;
        color: #555;
        font-weight: 500;
        flex: 1;
    }

    .mobile-risk-bar {
        width: 30%;
        height: 4px;
        border-radius: 2px;
        margin-left: 8px;
    }

    .mobile-bar-1 {
        background: linear-gradient(45deg, #009688, #4db6ac);
    }

    .mobile-bar-2 {
        background: linear-gradient(45deg, #3f51b5, #7986cb);
    }

    .mobile-bar-3 {
        background: linear-gradient(45deg, #9c27b0, #ba68c8);
    }

    .mobile-bar-4 {
        background: linear-gradient(45deg, #e91e63, #f06292);
    }

    .mobile-bar-5 {
        background: linear-gradient(45deg, #ff9800, #ffb74d);
    }

    .mobile-bar-6 {
        background: linear-gradient(45deg, #2196f3, #64b5f6);
    }

    .mobile-risk-footer {
        padding: 8px 15px 12px;
        text-align: center;
    }

    .mobile-risk-btn {
        width: 100%;
        padding: 8px 12px;
        border: none;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.7rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        box-sizing: border-box;
    }

    .mobile-btn-1 {
        background: linear-gradient(45deg, #009688, #4db6ac);
        color: white;
    }

    .mobile-btn-2 {
        background: linear-gradient(45deg, #3f51b5, #7986cb);
        color: white;
    }

    .mobile-btn-3 {
        background: linear-gradient(45deg, #9c27b0, #ba68c8);
        color: white;
    }

    .mobile-btn-4 {
        background: linear-gradient(45deg, #e91e63, #f06292);
        color: white;
    }

    .mobile-btn-5 {
        background: linear-gradient(45deg, #ff9800, #ffb74d);
        color: white;
    }

    .mobile-btn-6 {
        background: linear-gradient(45deg, #2196f3, #64b5f6);
        color: white;
    }

    .mobile-risk-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.2);
    }

    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
        .hidden-risk-title {
            font-size: 1.8rem;
            line-height: 1.3;
        }

        .hidden-risk-subtitle {
            font-size: 1rem;
        }
    }

    @media (max-width: 576px) {
        .hidden-risk-title {
            font-size: 1.5rem;
        }

        .hidden-risk-subtitle {
            font-size: 0.9rem;
        }

        .mobile-risk-card {
            flex: 0 0 260px;
        }

        .mobile-risk-header {
            padding: 12px;
        }

        .mobile-risk-icon {
            width: 30px;
            height: 30px;
            font-size: 12px;
        }

        .mobile-risk-header h5 {
            font-size: 0.8rem;
        }

        .mobile-risk-content {
            padding: 10px 12px;
        }

        .mobile-risk-item {
            margin-bottom: 6px;
            padding-bottom: 4px;
        }

        .mobile-risk-item span {
            font-size: 0.7rem;
        }

        .mobile-risk-bar {
            width: 25%;
            height: 3px;
        }

        .mobile-risk-footer {
            padding: 6px 12px 10px;
        }

        .mobile-risk-btn {
            padding: 6px 10px;
            font-size: 0.65rem;
        }
    }

    /* Button Styling */
    .service-btn {
        background-color: #03343b;
        color: #fff;
        border: none;
        border-radius: 30px;
        text-align: left;
        padding: 12px 20px;
        font-size: 18px;
        transition: all 0.3s ease-in-out;
    }

    .service-btn:hover {
        background-color: #04525c;
        color: #fff;
    }

    /* Dropdown Menu Styling */
    .dropdown-menu {
        background-color: #fff;
        border: none;
        padding: 0.5rem 0;
    }

    .dropdown-menu .dropdown-item {
        padding: 10px 20px;
        font-size: 16px;
        color: #333;
        transition: all 0.2s ease-in-out;
    }

    .dropdown-menu .dropdown-item:hover {
        background-color: #f2f2f2;
        color: #03343b;
    }

    /* Hover to open dropdown */
    .hover-dropdown:hover .dropdown-menu {
        display: block;
        margin-top: 0;
    }

    /* Ensure caption & dropdown on top */
    .carousel-caption {
        z-index: 20;
    }

    .dropdown-menu {
        z-index: 30;
    }

    .carousel-inner,
    .carousel-item {
        overflow: visible;
    }

    .live-auction-btn {
        position: absolute;
        width: 170% !important;
        left: 230px;
        background: #0A475F;
        color: #fff !important;
        border: none;
        border-radius: 20rem;
        font-weight: 700;
        padding: 20px 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        overflow: hidden;
        font-family: 'Inter', sans-serif;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
        transition: all 0.3s ease;
        font-size: 18px;
    }

    .live-auction-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        animation: shimmer 2s infinite;
        border-radius: inherit;
    }

    @keyframes shimmer {
        0% {
            left: -100%;
        }

        100% {
            left: 100%;
        }
    }

    .live-auction-btn:hover {
        background: #03343b;
        transform: scale(1.05);
    }

    .pulse-dot {
        width: 10px;
        height: 10px;
        background-color: #ff0000;
        border-radius: 50%;
        display: inline-block;
        margin-right: 10px;
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% {
            transform: scale(1);
            opacity: 1;
        }
        50% {
            transform: scale(1.2);
            opacity: 0.7;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    @media (min-width: 768px) {
        .live-auction-btn {
            border-radius: 10px;
        }
    }

    </style>


        <section class="d-none d-md-block" style="padding: 30px; position: relative; overflow: hidden;">
            <style>
            .wave-container {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 20px;
                flex-wrap: wrap;
                position: relative;
                z-index: 1;
                /* max-width: 1200px; */
                margin: 0 auto;
            }

            .card-box {
                background: #fff;
                border-radius: 8px;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
                width: 300px;
                padding: 4px;
                font-family: Arial, sans-serif;
            }

            .card-header {
                font-weight: bold;
                margin-bottom: 12px;
                text-transform: uppercase;
                font-size: 14px;
                color: #fff;
                padding: 6px 10px;
                border-radius: 4px;
            }

            .record-row {
                display: flex;
                justify-content: space-between;
                font-size: 16px;
                margin: 6px 0;
                position: relative;
                padding-left: 8px;
            }

            .record-row::before {
                content: "";
                position: absolute;
                left: 0;
                top: 0;
                bottom: 0;
                width: 4px;
                border-radius: 4px;
            }

            .label {
                color: #444;
                font-weight: bold;
            }

            .value {
                color: #999;
            }

            /* Themes */
            .theme-1 .card-header {
                background: linear-gradient(45deg, #e91e63, #f06292);
            }

            .theme-1 .record-row::before {
                background: linear-gradient(45deg, #e91e63, #f06292);
            }

            .theme-2 .card-header {
                background: linear-gradient(45deg, #9c27b0, #ba68c8);
            }

            .theme-2 .record-row::before {
                background: linear-gradient(45deg, #9c27b0, #ba68c8);
            }

            .theme-3 .card-header {
                background: linear-gradient(45deg, #3f51b5, #7986cb);
            }

            .theme-3 .record-row::before {
                background: linear-gradient(45deg, #3f51b5, #7986cb);
            }

            .theme-4 .card-header {
                background: linear-gradient(45deg, #009688, #4db6ac);
            }

            .theme-4 .record-row::before {
                background: linear-gradient(45deg, #009688, #4db6ac);
            }

            .theme-5 .card-header {
                background: linear-gradient(45deg, #ff9800, #ffb74d);
            }

            .theme-5 .record-row::before {
                background: linear-gradient(45deg, #ff9800, #ffb74d);
            }

            .theme-6 .card-header {
                background: linear-gradient(45deg, #4caf50, #81c784);
            }

            .theme-6 .record-row::before {
                background: linear-gradient(45deg, #4caf50, #81c784);
            }

            .theme-7 .card-header {
                background: linear-gradient(45deg, #f44336, #eda7a6ff);
            }

            .theme-7 .record-row::before {
                background: linear-gradient(45deg, #f44336, #e9b9b8ff);
            }

            .theme-8 .card-header {
                background: linear-gradient(45deg, #2196f3, #aed4f2ff);
            }

            .theme-8 .record-row::before {
                background: linear-gradient(45deg, #2196f3, #b3d2ecff);
            }

            .theme-9 .card-header {
                background: linear-gradient(45deg, #d81ad5ff, #de93ddff);
            }

            .theme-9 .record-row::before {
                background: linear-gradient(45deg, #d81ad5ff, #de93ddff);
            }

            /* Optional: Parallax BG */
            .parallax-bg {
                position: absolute;
                inset: 0;
                background: url('<?= base_url("allimgs/services_home_new.webp") ?>') no-repeat center center;
                background-size: cover;
                background-attachment: fixed;
                z-index: 0;
                opacity: 0.7;
            }

            .card-box {
                cursor: pointer;
                transition: transform 0.2s, box-shadow 0.2s;
            }

            .card-box:hover {
                transform: translateY(-5px);
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            }


.wave-container1{
    display: flex;
    justify-content: center;
    align-items: center;     /* ✅ sab cards same height */
    gap: 20px;
    flex-wrap: wrap;
    margin: 0 auto;
}
.card-box1{
    width: 100%;
    height: 100%;
    border-radius: 8px;
    padding: 4px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.10);
    transition: 0.25s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    font-family: Arial, sans-serif;
    
}

.card-box1:hover{
    transform: translateY(-6px);
}
@media(max-width: 992px){
    .wave-container1 a{
        width: calc(50% - 20px); /* ✅ tablet = 2 cards */
    }
}

@media(max-width: 576px){
    .wave-container1 a{
        width: 100%; /* ✅ mobile = 1 card */
    }
}


            
            </style>


            <h4
                style="justify-self: center; margin-bottom: 65px; text-align: center; text-transform: uppercase; color: #333; position: relative; z-index: 2;">
                Individual Verification Certificates You Can Generate
            </h4>
            <div class="parallax-bg"></div>

            <div class="wave-container">
                <!-- Top Row: 3 Cards -->

                <a href="<?= base_url('legal/auction-notices') ?>" style="text-decoration: none; color: inherit;">
                    <div class="card-box theme-4">
                        <div class="card-header">Property Auction Verification<br>Report Preview</div>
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
                            <button style="
          display: block;
          background: linear-gradient(45deg, #009688, #a8afae);
          border: none;
          color: #333;
          padding: 8px 20px;
          border-radius: 5px;
          width: 86%;
          cursor: pointer;
          font-weight: bold;
        ">
                                View
                            </button>
                        </div>
                    </div>
                </a>
                <a href="<?= base_url('legal/publicnotice') ?>" style="text-decoration: none; color: inherit;">
                    <div class="card-box theme-3">
                        <div class="card-header">Public Notice Verification<br>Report Preview</div>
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
                            <button style="
          display: block;
          background: linear-gradient(45deg, #3f51b5, #9299bf);
          border: none;
          color: #333;
          padding: 8px 20px;
          border-radius: 5px;
          width: 86%;
          cursor: pointer;
          font-weight: bold;
        ">
                                View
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
                        <div class="card-header">RERA Verification<br>Report Preview</div>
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
                            <button style="
          display: block;
          background: linear-gradient(45deg, #c16fe1, #ddc9db);
          border: none;
          color: #333;
          padding: 8px 20px;
          border-radius: 5px;
          width: 86%;
          cursor: pointer;
          font-weight: bold;
        ">
                                View
                            </button>
                        </div>
                    </div>
                </a>

                <!-- Card 3 -->

            </div>

            <div class="wave-container1" style="margin-top: 20px;">
                <!-- Bottom Row: 4 Cards -->
                <!-- Card 1 -->
                <a href="<?= base_url('legal/tncp-approved-projects') ?>"
                    style="text-decoration: none; color: inherit;">
                    <div class="card-box1 theme-1">
                        <div class="card-header">TNCP Verification<br>Report Preview</div>
                        <div class="record-row">
                            <div class="label">Name of Project</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #e91e63, #dfb3c2);width: 58%;margin-top: 8px; border-radius: 26px;height: 11px;">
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
                                style="background: linear-gradient(45deg, #e91e63, #dfb3c2);width: 56%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="view-btn-container" style="margin-top: 15px; text-align: center;">
                            <button style="
          display: block;
          background: linear-gradient(45deg, #e91e63, #dfb3c2);
          border: none;
          color: #333;
          padding: 8px 9px;
          border-radius: 5px;
          width: 86%;
          cursor: pointer;
          font-weight: bold;
          margin: 0 auto; 
        ">
                                View
                            </button>
                        </div>
                    </div>
                </a>
                <!-- Card 4 -->


                <!-- Card 5 -->
                <a href="<?= base_url('legal/property-court-cases') ?>" style="text-decoration: none; color: inherit;">
                    <div class="card-box1 theme-5">
                        <div class="card-header">Court Case Verification<br>Report Preview</div>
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
                                style="background: linear-gradient(45deg, #ffb74d, #efe1cb);width: 50%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="view-btn-container" style="margin-top: 15px; text-align: center;">
                            <button style="
          display: block;
          background: linear-gradient(45deg, #ffb74d, #efe1cb);
          border: none;
          color: #333;
          padding: 8px 14px;
          border-radius: 5px;
          width: 86%;
          cursor: pointer;
          font-weight: bold;
        ">
                                View
                            </button>
                        </div>
                    </div>
                </a>

                <!-- Card 7 -->
                <a href="<?= base_url('legal/rera-litigation') ?>" style="text-decoration: none; color: inherit;">
                    <div class="card-box1 theme-7">
                        <div class="card-header">Rera Litigation Verification<br>Report Preview</div>
                        <div class="record-row">
                            <div class="label">Name of Project</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #f44336, #ef5350);width: 40%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="record-row">
                            <div class="label">RERA registration no</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #f44336, #ef5350);width: 44%;margin-top: 8px; border-radius: 26px;height: 11px;">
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
                                style="background: linear-gradient(45deg, #f44336, #ef5350);width: 48%;margin-top: 8px; border-radius: 26px;height: 11px;">
                            </div>
                        </div>
                        <div class="view-btn-container" style="margin-top: 15px; text-align: center;">
                            <button style="
          display: block;
          background: linear-gradient(45deg, #f44336, #f59291ff);
          border: none;
          color: #333;
          padding: 8px 16px;
          border-radius: 5px;
          width: 86%;
          cursor: pointer;
          font-weight: bold;
        ">
                                View
                            </button>
                        </div>
                    </div>
                </a>

                <!-- Card 8 -->
                <a href="<?= base_url('welcome/ed_list') ?>" style="text-decoration: none; color: inherit;">
                    <div class="card-box1 theme-8">
                        <div class="card-header">Govt. Attached Verification<br><span style="font-size:14px;">Report Preview</span></div>
                        <div class="record-row">
                            <div class="label">Attachment Order Date</div>
                            <div class="value"
                                style="background: linear-gradient(45deg, #2196f3, #64b5f6);width: 48%;margin-top: 8px; border-radius: 26px;height: 11px;">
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
                            <button style="
          display: block;
          background: linear-gradient(45deg, #2196f3, #8cc2efff);
          border: none;
          color: #333;
          padding: 8px 17px;
          border-radius: 5px;
          width: 86%;
          cursor: pointer;
          font-weight: bold;
        ">
                                View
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
                        <div class="icon-box"><img src="allimgs/icon1.webp" style="width: 32px;"
                                alt="<?=$value->title?>" loading="lazy"></div>
                        <!-- <div class="label">Total Properties Verified</div> -->
                        <div class="counter"><span class="number" data-target="<?= $total_properties ?>">0</span>+</div>
                        <div class="label"> verified property searches Empowering confident decision</div>
                    </div>
                    <div class="counter-box">
                        <div class="icon-box"><img src="allimgs/icon2.webp" style="width: 32px;"
                                alt="<?=$value->title?>" loading="lazy"></div>
                        <div class="label" style="font-size:20px;font-weight: 800; margin-bottom:0;">Immediate
                            verification </div>
                        <!-- <div class="counter"><span class="number" data-target="53">0</span> +</div> -->
                        <div class="label">turnaround time fast and reliable property verification </div>
                    </div>
                    <div class="counter-box">
                        <div class="icon-box"><img src="allimgs/icon3.webp" style="width: 32px;"
                                alt="<?=$value->title?>" loading="lazy"></div>
                        <!-- <div class="label">Total Value Saved</div> -->
                        <div class="counter"><span class="number" data-target="99.9">0</span> %</div>
                        <div class="label">Accuracy and compliance in document validation </div>
                    </div>
                    <div class="counter-box">
                        <div class="icon-box"><img src="allimgs/icon4.webp" style="width: 32px;"
                                alt="<?=$value->title?>" loading="lazy"></div>
                        <!-- <div class="label"></div> -->
                        <div class="counter"><span class="number" data-target="95">0</span>% +</div>
                        <div class="label">Customer satisfaction rate consistently high satisfaction based on verified
                            user feed back</div>
                    </div>

                    <div class="counter-box">
                        <div class="icon-box"><img src="allimgs/icon55.webp" style="width: 32px;"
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
<style>
* { box-sizing: border-box; }

/* Main Section */
.download-section {
  background: #bde0ff;
  padding: 40px 20px;
  display: flex;
  justify-content: center;
}

/* Desktop content box */
.content-box {
  background: white;
  border-radius: 20px;
  padding: 40px 40px 0 40px;
  max-width: 1080px;
  width: 100%;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 24px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

/* Left content */
.left-content {
  /*flex: 1 1 520px;*/
  flex: -3 1 520px;
  min-width: 260px;
}

.left-content h2 {
  font-size: 2.5rem;
  margin: -35px 0 8px 0;   /* Desktop perfect look */
  line-height: 1.05;
}

.left-content p {
  font-size: 22px;
  margin: 30px 0;
  color: #555;
}

.stores img {
  height: 65px;
  margin-right: 15px;
  cursor: pointer;
  max-width: 100%;
}

/* Phone mockup */
.phone-half {
    width: 360px;
    height: 300px;
    background: #fff;
    border-radius: 48px 48px 0 0;
    border: 10px solid #000;
    border-bottom: none;
    padding: 20px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    align-items: center;
    margin-top: 20px;
    flex-shrink: 0;
}

/* Notch */
.phone-half::before {
    content: '';
    width: 120px;
    height: 20px;
    background: #000;
    border-radius: 0 0 14px 14px;
    position: absolute;
    top: -1px;
    left: 50%;
    transform: translateX(-50%);
}

/* QR text */
.phone-half .scan-text {
    margin-top: 40px;
    font-size: 15px;
    font-weight: 600;
    color: #444;
    text-align: center;
}

/* QR image */
.phone-half img {
    width: 170px;
    margin-top: 10px;
    border-radius: 12px;
    max-width: 100%;
}


/* -----------------------------------------------------
   RESPONSIVE FIX — MOBILE & TABLET (NO SPACE ISSUES)
----------------------------------------------------- */
@media (max-width: 900px) {

  .download-section {
    padding: 22px 12px;
  }

  .content-box {
    flex-direction: column;
    text-align: center;
    padding: 20px 18px 14px 18px;
    gap: 12px;
    align-items: center;
  }

  .left-content {
    width: 100%;
    min-width: 0;
    padding: 0 6px;
  }

  .left-content h2 {
    margin: 6px 0 6px 0;   /* Remove negative margin for mobile */
    font-size: 2rem;
    line-height: 1.06;
  }

  .left-content p {
    font-size: 18px;
    margin: 10px 0 12px 0;
  }

  .stores img {
    height: 52px;
  }

  .phone-half {
    width: 300px;
    height: 240px;
    border-radius: 40px 40px 0 0;
    border-width: 8px;
    padding: 14px;
    margin-top: 6px;      /* Tight spacing – NO big gap */
  }

  .phone-half::before {
    width: 96px;
    height: 12px;
  }

  .phone-half .scan-text {
    margin-top: 14px;
    font-size: 14px;
  }

  .phone-half img {
    width: 140px;
    margin-top: 8px;
  }
}


/* --------------- Extra small screens --------------- */
@media (max-width: 480px) {

  .download-section {
    padding: 16px 10px;
  }

  .content-box {
    padding: 12px 10px 10px;
    border-radius: 14px;
    gap: 8px;
  }

  .left-content h2 {
    font-size: 1.45rem;
    margin: 0 0 6px;
  }

  .left-content p {
    font-size: 15px;
    margin: 8px 0 10px 0;
  }

  .stores img {
    height: 40px;
  }

  .phone-half {
    width: 220px;
    height: 180px;
    border-width: 6px;
    padding: 10px;
    margin-top: 6px;
  }

  .phone-half::before {
    width: 70px;
    height: 10px;
  }

  .phone-half .scan-text {
    margin-top: 10px;
    font-size: 13px;
  }

  .phone-half img {
    width: 110px;
  }
}
</style>




        <!---end---->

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


    <style>
    /* Background Variants */
    .bg-vibrant {
        /* background: linear-gradient(135deg, #1f3b75 0%, #3498db 100%); */
        background: linear-gradient(170deg, #ffffff 0%, #3498db 100%);
        position: relative;
        overflow: hidden;
    }

    .bg-light {
        background: #f8f9fa;
    }

    /* Glassmorphism Box */
    .glass-box {
        background: linear-gradient(135deg, #264687 0%, #3498db 100%);
        border: 1px solid rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(20px);
    }

    /* Hover image */
    .hover-scale {
        transition: transform 0.4s ease;
    }

    .hover-scale:hover {
        transform: scale(1.05);
    }

    /* Image depth */
    .shadow-4 {
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    /* Angled background */
    .angled-bg {
        position: absolute;
        bottom: -40px;
        left: 0;
        width: 100%;
        height: 100px;
        background: #fff;
        clip-path: polygon(50% 49%, 100% 0, 100% 99%, 0 100%, 0 0);
        z-index: 1;
    }

    /* Typography */
    .rich-text p {
        margin-bottom: 1rem;
        line-height: 1.7;
    }

    .rich-text strong {
        color: #ffd700;
        font-weight: 600;
    }
    
    .premium-highlight .glass-box {
  margin-left: 40px;  /* shift right side */
  transition: all 0.3s ease;
}

/* Move image slightly to the left */
.premium-highlight .highlight-img-wrapper {
  margin-right: 40px; /* shift image left */
  transition: all 0.3s ease;
}

    /* Responsive tweaks */
    @media (max-width: 767.98px) {
        .glass-box {
            text-align: center;
        }
    }
    </style>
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
                        <h2 class="hidden-risk-title mb-3">Individual Verification Certificates You Can Generate</h2>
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
            <div class="headings text-center mb-4">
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

    <section class="center_content text-center">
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

<h4 class="fw-bold mb-3 text-center">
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


   

    <!-- Modal HTML -->
   <!-- <div id="liveAuctionModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>-->

            <!-- Modal Heading -->
           <!-- <h2>🔥 Get Free Live Property Auction Alerts!</h2>-->

            <!-- Modal Description with line breaks -->
            <!--<p>
                Get direct access to live auctions with simple email alerts.<br><br>
                See 40–50% below-market opportunities in your chosen area and budget.
            </p>

            <a href="https://www.proclee.com/LiveAuctionSubscriptionController" class="join-btn">
                <span class="shimmer-text">Subscribe Now</span>
            </a>
        </div>
    </div>-->


    <!-- CSS -->
    <!--<style>
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.7);
    }

    /* Slide-in + Glow effect for modal */
    .modal-content {
        background-color: #fff;
        margin: 8% auto;
        padding: 50px 35px;
        border-radius: 18px;
        width: 90%;
        max-width: 550px;
        min-height: 320px;
        text-align: center;
        position: relative;
        box-shadow: 0 0 15px rgba(255, 106, 0, 0.4), 0 0 30px rgba(238, 9, 121, 0.4);
        transform: translateY(-50px);
        opacity: 0;
        animation: slideInGlow 0.6s forwards;
    }

    /* Slide-in + glow animation */
    @keyframes slideInGlow {
        0% {
            transform: translateY(-50px);
            opacity: 0;
            box-shadow: 0 0 10px rgba(255, 106, 0, 0.3), 0 0 20px rgba(238, 9, 121, 0.3);
        }

        100% {
            transform: translateY(0);
            opacity: 1;
            box-shadow: 0 0 18px rgba(255, 106, 0, 0.5), 0 0 35px rgba(238, 9, 121, 0.5);
        }
    }

    /* Close button top-right corner */
    .close-btn {
        color: #aaa;
        font-size: 32px;
        font-weight: bold;
        position: absolute;
        top: 10px;
        right: 15px;
        cursor: pointer;
    }

    .close-btn:hover {
        color: #000;
    }

    /* Join button with shimmer */
    .join-btn {
        display: inline-block;
        margin-top: 25px;
        padding: 16px 35px;
        background: linear-gradient(45deg, #ff6a00, #ee0979);
        color: #fff;
        font-weight: bold;
        text-decoration: none;
        border-radius: 50px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 0 18px #ff6a00;
    }

    .shimmer-text {
        position: relative;
        display: inline-block;
        background: linear-gradient(90deg, #fff 0%, #ffd9b3 40%, #fff 60%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-size: 200% auto;
        animation: shimmerMove 2s linear infinite alternate;
    }

    @keyframes shimmerMove {
        0% {
            background-position: -100% 0;
        }

        100% {
            background-position: 200% 0;
        }
    }
    </style>-->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" defer></script>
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

        tickerIntervals[id] = setInterval(function() {
            if (!$ticker.is(":hover")) {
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

    document.getElementById('goCityBtn').addEventListener('click', function() {
        const select = document.getElementById('cityFilter');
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
    </script>


    <script>
  /*  const modal = document.getElementById("liveAuctionModal");
    const closeBtn = document.querySelector(".close-btn");

    // Get stored timestamp
    const lastShown = localStorage.getItem("liveAuctionLastShown");
    const now = new Date().getTime();

    // Check if modal was shown today (24 hours)
    if (!lastShown || now - lastShown > 24 * 60 * 60 * 1000) {

        // Show modal on page load
        window.onload = function() {
            modal.style.display = "block";
        }

        // Function to close modal and store timestamp
        function closeModal() {
            modal.style.display = "none";
            localStorage.setItem("liveAuctionLastShown", now);
        }

        // Close modal on clicking "×"
        closeBtn.onclick = closeModal;

        // Close modal if clicking outside
        window.onclick = function(event) {
            if (event.target === modal) {
                closeModal();
            }
        }

    } else {
        // Modal already shown today, do nothing
        modal.style.display = "none";
    }*/
    </script>




    <?php $this->load->view('front/footer'); ?>
</body>

</html>