<!DOCTYPE html>
<html lang="en">

<head>
    <!--<title>Live Property Auctions | Proclee</title>-->
    <!--<meta name="description" content="See all live property auctions in MP. Last date not passed.">-->
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="Live Property Auctions – Verified Bank & Govt Auctions">
    <meta property="og:description" content="View all current live property auctions across MP with verified details.">
    <meta property="og:url" content="<?= base_url('welcome/live_auctions') ?>">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Live Property Auctions in MP – Proclee">
    <meta name="twitter:description"
        content="Explore verified live property auctions from banks and government authorities in MP.">
    <link rel="icon" type="image/x-icon" href="<?= base_url() ?>/assets/images/favicon.ico">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/css/bootstrap.min.css">
    <link href="<?= base_url('new_assets/libs/sweetalert2/sweetalert2.min.css') ?>" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
    html {
        overflow-y: scroll;
    }

    .modal-open {
        padding-right: 0 !important;
    }

    /* Existing styles retained (copied from your file) */
    .noticeafter {
        backdrop-filter: blur(8px);
        background: rgba(255, 255, 255, 0.85);
        border: 1px solid #ddd;
        padding: 12px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        cursor: default;
        margin-bottom: 15px;
        display: flex;
        flex-direction: column;
        flex: 1;
        height: 100%;
    }

    .center-text {
        background: #ffeaa7;
        display: ruby;
        color: #2d3436;
        font-size: 14px;
        font-weight: 500;
        padding: 8px;
        border-radius: 8px;
        text-align: center;
        margin-top: auto;
        cursor: pointer;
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
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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

    .auction-image {
        max-width: 100%;
        max-height: 80vh;
        object-fit: contain;
        display: block;
        margin: 0 auto;
    }

    .auction-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(420px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .auction-card {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 12px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s;
        max-width: 100%;
        min-height: 400px;
        display: flex;
        flex-direction: column;
    }

    .auction-card h4 {
        font-size: 18px;
        margin-bottom: 8px;
        color: #000;
    }

    .auction-card p {
        font-size: 14px;
        margin: 8px 0;
        color: #000;
    }

    .auction-card .btn {
        padding: 6px 10px;
        font-size: 12px;
        width: 140px;
        border-radius: 4px;
    }

    .d-flex {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-top: auto;
    }

    .filter-container {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .filter-container select,
    .filter-container input {
        padding: 8px;
        border-radius: 5px;
        border: 1px solid #ddd;
        font-size: 16px;
    }

    .filter-container select {
        width: 100%;
    }

    .filter-container input {
        flex-grow: 1;
        min-width: 200px;
    }

    .select2-container--default .select2-selection--single {
        border: 1px solid #ddd;
        border-radius: 5px;
        height: 38px;
        padding: 8px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 22px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 38px;
    }

    #viewnotice .modal-header .btn-close {
        pointer-events: auto !important;
        z-index: 1055;
        /* above any overlay */
    }

    @media (max-width: 768px) {
        .auction-box {
            padding: 15px;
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
            padding: 15px;
        }

        .auction-grid {
            grid-template-columns: 1fr;
        }

        .auction-card {
            min-height: 350px;
            max-width: 100%;
        }

        .filter-container {
            flex-direction: column;
        }

        .filter-container select,
        .filter-container input {
            width: 100%;
        }
    }

    #searchBar::placeholder {
        color: black;
        opacity: 1;
    }

    /* --- ADDITION: styles for the Alert modal & loader (from landing page) --- */
    #alertFormModal .form-control,
    #alertFormModal .form-select {
        padding: 0.35rem 0.75rem;
    }

    .btn-loader {
        display: inline-block;
        width: 16px;
        height: 16px;
        border: 2px solid #ffffff;
        border-radius: 50%;
        border-top-color: transparent;
        animation: spin 1s ease-in-out infinite;
        margin-right: 8px;
    }

    .btn-full {
        margin-top: 12px;
        border-radius: 89px;
        /* margin-left:6px; */
        width: 93%;
        /* ensures it matches input width */
    }

    .card-text {
        line-height: 1.4;
    }

    .btn-success {
        background: #00695c;
        /* Dark teal to match page theme */
        border-radius: 25px;
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        background: #004d40;
    }

    /* NORMAL modal width */
    #imageModal .modal-dialog {
        max-width: 900px;
    }

    /* Reduce modal padding */
    #imageModal .modal-body {
        padding: 0;
        overflow: hidden;
    }

    /* The image area */
    #panzoomContainer {
        width: 100%;
        max-height: 65vh;
        /* <-- THIS FIXES OVERFLOW */
        display: flex;
        justify-content: center;
        align-items: center;
        overflow: hidden;
        background: #fff;
    }

    #panzoomContainer {
        width: 100%;
        height: auto;
        max-height: 70vh;
        overflow: hidden;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #fff;
    }

    #auctionImage {
        max-width: 100%;
        max-height: 70vh;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
    }

    #panzoomContainer {
        width: 100%;
        height: 100%;
        overflow: hidden;
    }


    /* Prevent scrollbars and layout shift when modal is open */
    body.modal-open {
        overflow: hidden !important;
    }

    /* Position toolbar above the image inside the modal */
    .image-toolbar {
        position: absolute;
        top: 10px;
        /* distance from modal header */
        left: 0;
        width: 100%;
        padding: 0 20px;
        z-index: 10;
    }

    /* Keep the image spaced below the toolbar */
    #panzoomContainer {
        margin-top: 20px;
    }

    #imageModal .btn {
        font-weight: 500;
    }




    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .btn-loading {
        pointer-events: none;
        opacity: 0.7;
    }

    #locations_list .badge {
        cursor: pointer;
        transition: all 0.2s;
    }

    #locations_list .badge:hover {
        transform: scale(1.05);
        opacity: 0.85;
    }

    .modal-content .btn-close {
        right: 1rem !important;
        left: auto !important;
    }

    /* Professional Shimmer Button Style */
    .shimmer-btn {
        display: inline-block;
        padding: 12px 24px;
        font-size: 16px;
        font-weight: 600;
        text-align: center;
        text-decoration: none;
        color: #ffffff;
        background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        border: none;
        border-radius: 50px;
        box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }

    .shimmer-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
        transition: left 0.5s;
    }

    .shimmer-btn:hover::before {
        left: 100%;
    }

    .shimmer-btn:hover {
        background: linear-gradient(135deg, #0056b3 0%, #004085 100%);
        box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
        transform: translateY(-2px);
    }

    .shimmer-btn:active {
        transform: translateY(0);
        box-shadow: 0 2px 10px rgba(0, 123, 255, 0.3);
    }

    /* ========= Reference UI ========= */

    /* Panel */
    #amountWrapper {
        position: relative;
    }

    /* FINAL PERFECT PANEL */
    #amountPanel {
        position: absolute;

        top: 80px;
        /* 👈 pushes panel BELOW the dropdown */
        left: 50%;
        transform: translateX(-50%);

        width: 140%;
        /* 👈 Wider than dropdown */
        max-width: 460px;
        min-width: 340px;

        background: #fff;
        border-radius: 12px;
        padding: 18px 20px 16px 20px;
        border: 1px solid #ddd;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);

        display: none;
        z-index: 9999;
    }

    #amountPanel .col-6 {
        padding: 0 8px;
        /* give space between inputs */
    }

    .amount-input {
        width: 100%;
        height: 36px;
        border: 1px solid #ccc !important;
        border-radius: 8px !important;
        background: #fff;
        padding: 6px 10px !important;
        font-size: 14px;
        box-sizing: border-box;
    }

    /* Label text */
    .amount-label {
        font-size: 13px;
        margin-bottom: 4px;
    }

    /* Fix slider top spacing */
    #amountSlider {
        margin-top: 8px;
        margin-bottom: 25px;
    }

    /* Fix label row */
    .amount-range-labels {
        font-size: 12px;
        color: #666;
        display: flex;
        justify-content: space-between;
        margin-bottom: 6px;
    }


    /* Align 0 and 250Cr gracefully */
    .slider-label-left {
        font-size: 12px;
        color: #777;
    }

    .slider-label-right {
        font-size: 12px;
        color: #777;
        float: right;
        margin-top: -18px;
    }


    /* Track */
    .noUi-target {
        background: #e0e0e0;
        height: 12px !important;
        border-radius: 4px;
        border: none;
    }

    /* Active Track */
    .noUi-connect {
        background: #ff7a00;
    }

    /* Handles */
    .noUi-handle {
        width: 25px !important;
        height: 25px !important;
        top: -7px !important;
        border-radius: 50% !important;
        /* ROUND SHAPE */
        background: #fff;
        border: 3px solid #ff7a00 !important;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }


    .noUi-handle:before,
    .noUi-handle:after {
        display: none !important;
    }

    #amountPanel .row {
        width: 100%;
        max-width: 100%;
        display: flex;
        gap: 10px;
        margin: 0;
    }

    #amountPanel .col-6 {
        flex: 1;
        padding: 0;
    }

    /* --- FULLSCREEN WHITE IMAGE MODAL FIX --- */
    #imageModal .modal-dialog {
        max-width: none;
        width: 100vw;
        height: 100vh;
        margin: 0;
        padding: 0;
    }

    #imageModal .modal-content {
        width: 100%;
        height: 100%;
        border: none;
        border-radius: 0;
        overflow: hidden;
        background: #fff;
        /* white background */
        margin: 0;
        display: flex;
        flex-direction: column;
    }

    #imageModal .modal-body {
        flex: 1;
        width: 100%;
        height: 100%;
        padding: 0;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        /* white background */
        overflow: hidden;
    }

    #panzoomContainer {
        width: 100%;
        height: 100%;
        overflow: hidden;
    }

    #auctionImage {
        width: 100%;
        height: 100%;
        object-fit: contain;
        /* keeps aspect ratio */
        background: #fff;
    }

    /* Prevent scrollbars and layout shift when modal is open */
    body.modal-open {
        overflow: hidden !important;
    }

    /* Position toolbar above the image inside the modal */
    .image-toolbar {
        position: absolute;
        top: 10px;
        /* distance from modal header */
        left: 0;
        width: 100%;
        padding: 0 20px;
        z-index: 10;
    }

    /* Keep the image spaced below the toolbar */
    #panzoomContainer {
        margin-top: 20px;
    }

    #imageModal .btn {
        font-weight: 500;
    }

    .noUi-pips {
        color: #333;
        font-size: 12px;
        margin-top: 10px;

    }

    .noUi-marker-large {
        background: #ff7a00;
        height: 10px;
    }

    .noUi-value {
        color: #ff7a00 !important;
        font-weight: 600;
        margin-top: 10px;
    }

    .clamp {
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 3;
    overflow: hidden;
}

.expanded {
    -webkit-line-clamp: unset;
}

    </style>


<style>
 /* MAIN PRICE RANGE CONTAINER */
#price_range_box {
    width: 468px;
    background: #fff;
    padding: 18px;
    border-radius: 30px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    font-family: "Segoe UI", Roboto, Arial, sans-serif;
    color: #222;
}

/* Top labels (₹0 — ₹5 Cr+) */
#price_range_box .range-top-labels {
    display: flex;
    justify-content: space-between;
    font-size: 13px;
    color: #333;
    margin-bottom: -8px;
}

/* DOUBLE RANGE SLIDER AREA */
#price_range_box .double-range {
    position: relative;
    height: 66px;
    margin-bottom: -6px;
}

/* Invisible native track */
#price_range_box input[type=range] {
    -webkit-appearance: none;
    appearance: none;
    position: absolute;
    left: 0;
    right: 0;
    top: 29px;
    height: 0;
    pointer-events: none;
}

/* THUMBS */
#price_range_box input[type=range]::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #fff;
    border: 4px solid #ff7a00;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    pointer-events: auto;
    position: relative;
    z-index: 3;
}
#price_range_box input[type=range]::-moz-range-thumb {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #fff;
    border: 4px solid #ff7a00;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    pointer-events: auto;
}

/* TRACK (COLORED FILLED RANGE) */
#price_range_box .range-track {
    position: absolute;
    left: 0;
    right: 0;
    top: 28px;
    height: 2px;
    background: linear-gradient(to right, #e6f2ff 0%, #17a2b8 0%, #17a2b8 100%, #e6f2ff 100%);
    border-radius: 6px;
    z-index: 1;
    overflow: hidden;
    box-shadow: inset 0 1px 0 rgba(0,0,0,0.03);
}

/* Number ticks below (optional) */
#price_range_box .range-ticks {
    position: absolute;
    left: 0;
    right: 0;
    top: 44px;
    height: 14px;
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: #e57f00;
}

/* Min/Max input boxes */
#price_range_box .inputs-row {
    display: flex;
    gap: 16px;
    align-items: flex-start;
    margin-top: 6px;
}

#price_range_box .single-input {
    flex: 1 1 0;
}

#price_range_box .single-input label {
    display: block;
    font-size: 12px;
    color: #333;
    margin-bottom: 6px;
}

#price_range_box .single-input input[type="text"] {
    width: 100%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #ddd;
    font-size: 14px;
    box-sizing: border-box;
}

/* Mobile responsiveness */
@media (max-width: 480px) {
    #price_range_box {
        width: 95%;
        padding: 14px;
    }
    #price_range_box .inputs-row {
        flex-direction: column;
        gap: 10px;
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

</head>

<body>
    <?php $this->load->view('front/header'); ?>

    <div class="container">
        <div class="auction-box">
            <h1 style="text-align:center">Live Property Auctions – How You Benefit with Proclee.com</h1>

            <p>A <b>Live property auction</b> is a great way to buy real estate at a discount of <b>upto 40-50% lower price than the market value,</b> but many buyers feel unsure about the process because information is scattered and not always transparent. Proclee makes this easier by collecting verified auction listings from banks, government authorities, and financial institutions in one place. You no longer need to search multiple portals or check newspaper ads every day. Each auction listing is displayed in a simple format with basic property details and the institution handling the sale.
<br>Before participating, you can also verify whether the property has any disputes, unpaid loans, or attachment orders. Some auction properties are safe, while others may come with legal or physical risks that are not clearly visible in the notice. With Proclee, you can review the listing, check its legal background, and make confident bidding decisions.
</p>

            <div class="auction-features">
                <div class="auction-feature">
                    <h4>1. Discover Active Auctions</h4>
                    <p>View all live property auctions in MP with final dates not yet passed, sourced from verified bank
                        and government listings.</p>
                </div>
                <div class="auction-feature">
                    <h4>2. Access Verified Details</h4>
                    <p>Get detailed auction information, including reserve prices, locations, and official notices to
                        make informed bidding decisions.</p>
                </div>
                <div class="auction-feature">
                    <h4>3. Secure Investment Opportunities</h4>
                    <p>Unlock verified auction details to safely participate in auctions and avoid risky transactions.
                    </p>
                </div>
            </div>
        </div>

        
<section class="cloud-hero mt-4">
  <div class="cloud-container">
    <!-- LEFT CONTENT -->
    <div class="cloud-content">
      <h2 style="margin-bottom:25px;">Step-by-Step Guide to Live Property Auctions</h2>
      <p>This video walks you through how to check live property auctions on Proclee. From searching auction listings to reviewing notices, you will know exactly how to get started without confusion</p>
    </div>
    <!-- RIGHT YOUTUBE VIDEO -->
    <div class="cloud-media">
      <div class="video-frame">
        <div class="video-responsive">
          <iframe
            src="https://www.youtube.com/embed/SXve6ccAsRU?si=yijNT-93h4M8QQMvy"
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



        <div class="container mt-4">
            <div class="row justify-content-center g-4">
                <div class="col-md-6">
                    <div class="card shadow-lg text-center"
                        style="background: linear-gradient(145deg, #dce9ffff, #c2e9fb); border-radius: 25px; min-height: 100%;">
                        <div class="card-body py-4 px-4 d-flex flex-column justify-content-between">
                            <h3 style="color: #034078; font-weight: 700; margin-bottom: 15px;">
                                Get Regular Property Auction Alerts
                            </h3>
                            <p class="card-text mb-3"
                                style="color: #034078; font-size: 16px; line-height: 1.5; font-weight: 500;">
                                Never miss an auction! Subscribe now to get alerts for properties in your preferred
                                location directly on your E-mail.
                            </p>
                            <button class="shimmer-btn mt-auto" data-bs-toggle="modal" data-bs-target="#alertFormModal">
                                🔔 Get Alerts
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-lg text-center"
                        style="background: linear-gradient(145deg, #dce9ffff, #c2e9fb); border-radius: 25px; min-height: 100%;">
                        <div class="card-body py-4 px-4 d-flex flex-column justify-content-between">
                            <h3 style="color: #034078; font-weight: 700; margin-bottom: 15px;">
                                Upload Your Property Auction Notices
                            </h3>
                            <p class="card-text mb-3"
                                style="color: #034078; font-size: 16px; line-height: 1.5; font-weight: 500;">
                                Upload your Auction Notices absolutely <strong>FREE</strong>, at one click.
                                Faster, simpler, and more effective for lenders.
                            </p>
                            <a href="http://localhost/myciapp/BankAuctionController/index" class="shimmer-btn mt-auto"
                                style="text-decoration: none; color: white;">
                                📤 Upload Now
                            </a>
                        </div>
                    </div>
                </div>



            </div>
        </div>


        <!-- City Filter, Reserved Amount Filter, and Search Bar -->
        <div class="filter-container" style="
    background-color: #0A475F;
    border-radius: 20px;
    padding: 20px;
    margin: 20px 0;
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
">

            <div style="flex:1;">
                <label for="stateFilter" style="color: #fff; display: block; margin-bottom: 5px;">Select State:</label>
                <select id="stateFilter" name="state_id" style="width:100%;">
                    <option value="all">All States</option>

                    <!-- Put state id=1 on top if it exists -->
                    <?php foreach($states as $state): ?>
                    <?php if ($state->st_id == 1): ?>
                    <option value="<?= $state->st_id ?>" <?= ($selected_state == $state->st_id) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($state->st_name) ?>
                    </option>
                    <?php endif; ?>
                    <?php endforeach; ?>

                    <!-- Then list all other states except id=1 -->
                    <?php foreach($states as $state): ?>
                    <?php if ($state->st_id != 1): ?>
                    <option value="<?= $state->st_id ?>" <?= ($selected_state == $state->st_id) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($state->st_name) ?>
                    </option>
                    <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- City Dropdown -->
            <div style="flex:1;">
                <label for="cityFilter" style="color: #fff; display: block; margin-bottom: 5px;">Select City:</label>
                <select id="cityFilter" name="city" style="width:100%;">
                    <option value="all" <?= ($selected_city === 'all') ? 'selected' : '' ?>>All Cities</option>
                    <?php foreach($cities as $city): ?>
                    <?php 
                // Get ID and name correctly whether $city is object or string
                $city_id = is_object($city) ? $city->cid : $city; 
                $city_name = is_object($city) ? $city->name : $city; 
            ?>
                    <option value="<?= $city_id ?>"
                        <?= ((string)$selected_city === (string)$city_id) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($city_name) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Property Type Filter -->
            <div style="flex:1;">
                <label for="typeFilter" style="color: #fff; display: block; margin-bottom: 5px;">Property Type:</label>
                <select id="typeFilter" name="typeFilter" style="width:100%;">
                    <option value="all">All Types</option>
                    <option value="Plot">Plot</option>
                    <option value="Land">Land</option>
                    <option value="Flat">Flat</option>
                    <option value="Shop">Shop</option>
                    <option value="Office">Office</option>
                    <option value="House">House</option>
                </select>
            </div>




            <div id="amountWrapper" style="flex:1; position:relative;">

                <label style="color:#fff; display:block; margin-bottom:5px;">Select Amount Range</label>

                <!-- Dropdown button -->
                <div id="amountDropdown" style="
            background:#fff;
            padding:10px 14px;
            border-radius:8px;
            border:1px solid #ff7a00;
            cursor:pointer;
           width:100%;
min-width: 230px; /* Makes it look balanced like screenshot */

            font-size:14px;
            color:#333;
              margin-bottom:12px;
         ">
                    <span id="amountLabel">₹0 – ₹10Cr</span>
                    <span id="amountArrow" style="float:right; font-size:13px;">▼</span>
                </div>

                <div id="amountPanel">


                    <div
                        style="margin-bottom:12px; display:flex; justify-content:space-between; font-size:12px; color:#666;">
                        <span>0</span>
                        <span>₹5 Cr+</span>
                    </div>

                    <div id="amountSlider" style="width:100%; margin-bottom:20px;"></div>

                    <div class="row g-2">
                        <div class="col-6">
                            <label class="amount-label" style="margin-top:35px;">Min</label>
                            <input type="text" id="minAmount" class="amount-input">
                        </div>
                        <div class="col-6">
                            <label class="amount-label">Max</label>
                            <input type="text" id="maxAmount" class="amount-input">
                        </div>
                    </div>


                </div>

            </div>




            <!-- Search Bar -->
            <div style="flex: 2;">
                <label for="searchBar" style="color: #fff; display: block; margin-bottom: 5px;">Search Auctions:</label>
                <input type="text" id="searchBar" placeholder="Search Auctions by Address, Name, City or Bank"
                    value="<?= htmlspecialchars($search_query) ?>" style="width: 100%; color: black;">
            </div>
        </div>

        <div id="auctionContainer"><?= $auction_cards ?></div>
    </div>

    <!-- viewnotice modal -->
    <div id="viewnotice" class="modal fade" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Auction Details</h5>
                    <button type="button" class="btn-close text-danger" onclick="closeModal()" aria-label="Close"
                        title="Close"></button>
                </div>
                <div class="modal-body"></div>
            </div>
        </div>
    </div>

    <!-- Image View Modal -->
    <div id="imageModal" class="modal fade" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-body position-relative text-center" style="padding-top: 60px;">
                    <div class="image-toolbar d-flex justify-content-between align-items-center px-4">

                        <div class="d-flex gap-2" style="gap: 12px; margin-left: 130px;">
                            <button type="button" class="btn btn-sm btn-primary" id="zoomInBtn">+</button>
                            <button type="button" class="btn btn-sm btn-primary" id="zoomOutBtn">-</button>
                            <button type="button" class="btn btn-sm btn-secondary" id="resetZoomBtn">Reset</button>
                        </div>

                        <div class="d-flex align-items-center" style="margin-top:10px; margin-right: 150px;">
                            <a id="downloadBtn" class="btn btn-sm btn-success" download>Download</a>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                    </div>
                    <div id="panzoomContainer" style="overflow:hidden; display:inline-block; cursor: grab;">
                        <img id="auctionImage" src="" alt="Auction Image"
                            style="cursor:grab; max-width:100%; height:auto;">
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- paymentModal (unchanged) -->
    <div id="paymentModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="paymentModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentModalLabel">Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="closePaymentModal"></button>
                </div>
                <div class="modal-body">
                    <form action="<?= base_url('Welcome/paymentService') ?>" method="get" id="paymentForm">
                        <input type="hidden" id="service_order_id" name="service_order_id">
                        <input type="hidden" id="detailtype" name="detailtype">
                        <input type="hidden" id="nid" name="nid">
                        <input type="hidden" value="" id="paymentid" name="payment_id" />
                    </form>
                    <div class="paymentbox text-center">
                        <img src="<?= base_url('assets/images/logo-proclee.png') ?>" class="img-fluid" width="20%">
                        <h3>To view this document, you need to make a payment of ₹ 99/-</h3>
                        <button class="btn btn-primary" id="rzp-button1">₹ 99 Pay Now</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========== INSERTED: Alert Form Modal (from Landing Page) ========== -->
    <div class="modal fade" id="alertFormModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content rounded-4 shadow-lg border-0"
                style="background: linear-gradient(145deg, #dce9ffff, #c2e9fb);">
                <button type="button" class="btn-close position-absolute"
                    style="top: 15px; right: 15px; transform: scale(0.8);" data-bs-dismiss="modal"
                    aria-label="Close"></button>
                <h5 class="modal-title text-center mb-4 fw-bold mt-3" style="color:#034078;">Get Regular Property
                    Auction Alerts</h5>

                <!-- Step 1 -->
                <div id="step1" class="px-3">
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Name</label>
                        <input type="text" id="name" class="form-control rounded-pill" placeholder="Enter your name"
                            required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" id="phone" class="form-control rounded-pill" placeholder="Enter your phone"
                            required maxlength="10">
                    </div>
                    <div class="col-12 mb-2">
                        <button type="button" id="sendOtpBtn" class="btn btn-primary btn-full">
                            <span class="btn-text">Send OTP</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status"
                                aria-hidden="true"></span>
                        </button>
                    </div>

                    <div class="mt-2 d-none" id="otpDiv">
                        <label class="form-label fw-semibold">Enter OTP</label>
                        <input type="text" id="otp" name="otp_verify" class="form-control rounded-pill mb-2"
                            maxlength="4">

                            <div class="mb-2">
        <span id="resendOtpBtn"  style="cursor:pointer;color:#0d6efd;font-weight:600;"> Resend OTP</span>
    </div>

                        <div class="col-12">
                            <button type="button" id="verifyOtpBtn" class="btn btn-success btn-full">Verify OTP</button>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div id="step2" class="d-none px-3">
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" id="email" class="form-control rounded-pill" placeholder="Enter your email"
                            required>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold">Preferred City</label>
                        <select id="district" class="form-select rounded-pill" required>
                            <option value="">Select City</option>
                        </select>
                    </div>

                  <!--  <div class="mb-2">
                        <label class="form-label fw-semibold">Preferred Price Range</label>
                        <select id="price_range" class="form-select rounded-pill" required>
                            <option value="Any Range" selected>Any Range</option>
                            <option value="0-20 lakhs">0–20 Lakhs</option>
                            <option value="20-40 lakhs">20–40 Lakhs</option>
                            <option value="40-80 lakhs">40–80 Lakhs</option>
                            <option value="80-1 Cr">80 Lakhs–1 Crore</option>
                            <option value="Above 1 Cr">Above 1 Crore</option>
                        </select>
                    </div>-->

                     <div class="mb-2">
    <label class="form-label fw-semibold">Preferred Price Range</label>

    <!-- hidden input where final value will be saved -->
    <input type="hidden" id="price_range" name="price_range" value="Any Range">

    <div id="price_range_box">
        <div class="range-top-labels">
            <div class="left-label">₹0</div>
            <div class="right-label">₹5 Cr+</div>
        </div>

        <div class="double-range">
            <input type="range" id="range-min" min="0" max="50000000" step="10000" value="0">
            <input type="range" id="range-max" min="0" max="50000000" step="10000" value="50000000">

            <div class="range-track"></div>

            <div class="range-ticks">
                <span>0</span><span>1Cr</span><span>2Cr</span><span>3Cr</span><span>4Cr</span><span>5Cr+</span>
            </div>
        </div>

        <div class="inputs-row">
            <div class="single-input">
                <label for="input-min">Min</label>
                <input type="text" id="input-min" value="0">
            </div>
            <div class="single-input">
                <label for="input-max">Max</label>
                <input type="text" id="input-max" value="50000000">
            </div>
        </div>
    </div>
</div>


                    <div class="mb-2">
                        <label class="form-label fw-semibold">Location Preference</label>
                        <div class="d-flex gap-3 mb-2">
                            <div>
                                <input type="radio" name="location_type" id="anywhere_in_city" value="city">
                                <label for="anywhere_in_city">Anywhere in City</label>
                            </div>
                            <div>
                                <input type="radio" name="location_type" id="specific_location_check" value="specific">
                                <label for="specific_location_check">Enter Specific Locations</label>
                            </div>
                        </div>

                        <div class="mt-2 d-none" id="specific_locations_div">
                            <div class="input-group mb-2">
                                <input type="text" id="specific_locations_input" class="form-control rounded-pill"
                                    placeholder="Enter location">
                                <button class="btn btn-primary rounded-pill px-3" type="button" id="addLocationBtn">Add
                                    more</button>
                            </div>
                            <div id="locations_list" class="d-flex flex-wrap gap-2"></div>
                        </div>
                    </div>

                    <!-- Submit Button with Loader -->
                    <div class="col-12">
                        <button type="button" id="submitAlertBtn" class="btn btn-success btn-full">
                            <span class="btn-text">Submit</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status"
                                aria-hidden="true"></span>
                        </button>
                    </div>
                </div>

                <div class="mt-2 text-center" id="formMsg"></div>
            </div>
        </div>
    </div>

    <!-- Thank You Modal (Alert Flow) -->
    <!--<div class="modal fade" id="thankYouModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4 border-0 shadow-lg rounded-4">
                <div class="modal-body">
                    <h4 class="text-success fw-bold mb-3">🎉 Thank You!</h4>
                    <p>
                        Your subscription is confirmed. You’ll now receive instant alerts for live property auctions,
                        tailored to your preferences on your entered E-mail ID.
                    </p>
                    <p class="mt-3">
                        For detailed auction insights and comprehensive property verification, visit 👉
                        <a href="https://www.proclee.com/" target="_blank">Proclee.com</a>.
                    </p>
                    <button type="button" class="btn btn-success px-4 mt-3" data-bs-dismiss="modal">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>-->

    <div class="modal fade" id="thankYouModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center p-4 border-0 shadow-lg rounded-4">
            <div class="modal-body">
                <h4 class="text-success fw-bold mb-3">🎉 You’re all set!</h4>
                <p>Your auction alert subscription is confirmed.</p>
                <p class="mb-0">You’ll now receive verified bank & government property auction alerts by email, based on the district you selected.</p>
                <br><p><b>Want to explore current live auctions right now?</b><br>
                <a href="https://www.proclee.com/welcome/live_auctions" class="btn btn-sm px-4 fw-medium btn-primary mt-2 "  >👉 View Live Auction Listings</a>
            </p>
                <button type="button" class="btn btn-sm px-4 fw-medium btn-success mt-2" data-bs-dismiss="modal" style="width: 186px;">Close</button>
                <p style="font-size:12px;">🔒 Official auction notices only. You can unsubscribe anytime.</p>
            </div>
        </div>
    </div>
</div>

    <!-- ========== END INSERTED: Alert Modals ========== -->
    <!-- Premium Gradient Membership Modal (Full Themed Redesign) -->
    <div class="modal fade" id="subscriptionPlanModal" tabindex="-1" aria-labelledby="subscriptionPlanLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content rounded-4 border-0 shadow-lg p-4 premium-modal">
                <div class="modal-header border-0 text-center">
                    <h4 class="modal-title text-center w-100 fw-bold" id="subscriptionPlanLabel">
                        Membership Plans & Pricing
                    </h4>
                    <button type="button" class="btn-close position-absolute end-0 me-3" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div id="planOptions" class="row g-4 justify-content-center text-center">

                        <!-- Monthly -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="plan-card plan-blue" data-amount="400" data-plan="monthly">
                                <div class="plan-inner">
                                    <h5 class="fw-bold mb-2">Monthly Plan</h5>
                                    <p class="text-light small">Coverage: 1 City</p>
                                    <ul class="list-unstyled text-start small text-light">
                                        <li><i class="bi bi-check2-circle text-warning me-2"></i>SMS + Email Alerts</li>
                                        <li><i class="bi bi-check2-circle text-warning me-2"></i>Direct Links</li>
                                        <li><i class="bi bi-check2-circle text-warning me-2"></i>Verified Property
                                            Source</li>
                                    </ul>
                                    <h5 class="fw-bold plan-price">₹400 / month</h5>
                                    <button class="btn plan-btn mt-3 pay-now-btn">Subscribe</button>
                                </div>
                            </div>
                        </div>

                        <!-- 3-Month -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="plan-card plan-purple" data-amount="1000" data-plan="quarterly">
                                <div class="plan-inner">
                                    <h5 class="fw-bold mb-2">3-Month Plan</h5>
                                    <p class="text-light small">Coverage: 1 City</p>
                                    <ul class="list-unstyled text-start small text-light">
                                        <li><i class="bi bi-check2-circle text-warning me-2"></i>All Monthly Features
                                        </li>
                                        <li><i class="bi bi-check2-circle text-warning me-2"></i>Priority Updates</li>
                                        <li><i class="bi bi-check2-circle text-warning me-2"></i>Real-Time Alerts</li>
                                    </ul>
                                    <h5 class="fw-bold plan-price">₹1,000 / 3 months</h5>
                                    <button class="btn plan-btn mt-3 pay-now-btn">Subscribe</button>
                                </div>
                            </div>
                        </div>

                        <!-- 6-Month -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="plan-card plan-green" data-amount="1800" data-plan="halfyearly">
                                <div class="plan-inner">
                                    <h5 class="fw-bold mb-2">6-Month Plan</h5>
                                    <p class="text-light small">Coverage: 1 City</p>
                                    <ul class="list-unstyled text-start small text-light">
                                        <li><i class="bi bi-check2-circle text-warning me-2"></i>All Above Features</li>
                                        <li><i class="bi bi-check2-circle text-warning me-2"></i>Bank Auction Alerts
                                        </li>
                                        <li><i class="bi bi-check2-circle text-warning me-2"></i>Real-Time Email + SMS
                                        </li>
                                    </ul>
                                    <h5 class="fw-bold plan-price">₹1,800 / 6 months</h5>
                                    <button class="btn plan-btn mt-3 pay-now-btn">Subscribe</button>
                                </div>
                            </div>
                        </div>

                        <!-- Yearly -->
                        <div class="col-12 col-sm-6 col-lg-3">
                            <div class="plan-card plan-gold popular" data-amount="3200" data-plan="yearly">
                                <div class="popular-badge">🌟 Most Popular</div>
                                <div class="plan-inner">
                                    <h5 class="fw-bold mb-2">Yearly Premium</h5>
                                    <p class="text-light small">Coverage: 2 Cities</p>
                                    <ul class="list-unstyled text-start small text-light">
                                        <li><i class="bi bi-check2-circle text-warning me-2"></i>Unlimited Notifications
                                        </li>
                                        <li><i class="bi bi-check2-circle text-warning me-2"></i>Custom Filters</li>
                                        <li><i class="bi bi-check2-circle text-warning me-2"></i>Premium Support</li>
                                    </ul>
                                    <h5 class="fw-bold plan-price">₹3,200 / year</h5>
                                    <button class="btn plan-btn-gold mt-3 pay-now-btn">Subscribe</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-premium text-center my-4">
                        🎉 <strong>Get 1 extra month free</strong> on Annual Subscription!
                    </div>

                    <div class="info-section-dark text-center mx-auto mt-4">
                        <h5 class="fw-bold text-light mb-3">Get What You Need — When You Need It!</h5>
                        <ul class="list-unstyled text-start d-inline-block text-light mb-3">
                            <li>• Area-wise Auction Updates (City, Zone, Locality)</li>
                            <li>• Price Range Matching — Only What Fits Your Budget</li>
                            <li>• Direct Link to Participate in Auctions Instantly</li>
                            <li>• Bank & Private Property Auction Notices</li>
                            <li>• Real-time SMS + Email Alerts — No Delays, No Missed Deals</li>
                        </ul>
                        <h5 class="fw-bold text-warning mt-4">WHY JOIN?</h5>
                        <p class="text-light small mb-2">Because one missed auction could mean losing your dream
                            property!</p>
                        <p class="text-light small">
                            <strong>Proclee</strong> brings every verified auction directly to your inbox and mobile —
                            so you
                            never miss an opportunity again.
                        </p>
                        <h6 class="fw-bold text-info mt-4">CALL TO ACTION:</h6>
                        <p class="text-light fw-semibold mb-1">
                            Join Now at
                            <a href="https://www.proclee.com" target="_blank"
                                class="text-decoration-none text-warning">www.proclee.com</a>
                        </p>
                    </div>
                </div>

                <div class="modal-footer border-0 justify-content-center">
                    <small class="text-muted">Proclee.com — India’s Trusted Property Verification Platform.</small>
                </div>
            </div>
        </div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
    /* Modal Base */
    .premium-modal {
        background: radial-gradient(circle at top, #222a36, #11161d);
        color: #fafafa;
        font-family: 'Poppins', sans-serif;
        border: 1px solid rgba(255, 255, 255, 0.06);
    }

    /* Plan Cards with Gradients */
    .plan-card {
        border-radius: 18px;
        padding: 1.5rem;
        position: relative;
        color: white;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
        transition: 0.4s;
    }

    .plan-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.45);
    }

    .plan-blue {
        background: linear-gradient(135deg, #283048, #485563);
    }

    .plan-purple {
        background: linear-gradient(135deg, #42275a, #734b6d);
    }

    .plan-green {
        background: linear-gradient(135deg, #093028, #237a57);
    }

    .plan-gold {
        background: linear-gradient(135deg, #3a1c00, #d4af37);
    }

    /* Pop Badge */
    .popular-badge {
        position: absolute;
        top: -12px;
        right: -10px;
        background: linear-gradient(90deg, #ffaf00, #ff6f00);
        color: white;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 20px;
        box-shadow: 0 3px 8px rgba(255, 140, 0, 0.5);
    }

    /* Price */
    .plan-price {
        font-size: 1.4rem;
        margin-top: 1rem;
        color: #ffeaa7;
    }

    /* Buttons */
    .plan-btn {
        background: linear-gradient(120deg, #f1f1f1, #d1d1d1);
        color: #1a1a1a;
        border-radius: 40px;
        font-weight: 600;
        transition: 0.3s;
    }

    .plan-btn:hover {
        background: #ffeaa7;
        color: #000;
    }

    .plan-btn-gold {
        background: linear-gradient(120deg, #ffb347, #ffcc33);
        color: #1a1a1a;
        font-weight: 600;
        border-radius: 40px;
    }

    .plan-btn-gold:hover {
        background: linear-gradient(120deg, #ffcc33, #ffb347);
    }

    /* Alert Section */
    .alert-premium {
        background: linear-gradient(90deg, #0f2027, #203a43, #2c5364);
        border: none;
        color: #ffe07d;
        border-radius: 12px;
        font-weight: 600;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
    }

    /* Info Section */
    .info-section-dark {
        background: rgba(255, 255, 255, 0.08);
        padding: 2rem;
        border-radius: 20px;
        backdrop-filter: blur(10px);
        box-shadow: 0 5px 20px rgba(255, 255, 255, 0.05);
        max-width: 850px;
    }

    /* Responsive */
    @media(max-width: 992px) {
        .plan-price {
            font-size: 1.3rem;
        }
    }


    /* Adjust toolbar spacing and button size */
    .image-toolbar {
        top: 25px !important;
        /* more space from top */
    }

    /* Bigger buttons */
    #zoomInBtn,
    #zoomOutBtn,
    #resetZoomBtn,
    #downloadBtn {
        padding: 8px 14px !important;
        font-size: 15px !important;
        border-radius: 8px !important;
    }

    /* Close (X) button improvements */
    #imageModal .btn-close {
        font-size: 22px !important;
        /* bigger */
        margin-right: 20px !important;
        /* space from right */
        filter: brightness(0.3);
        /* soft gray look */
    }

    #imageModal .btn-close:hover {
        filter: brightness(0.1);
        /* darker on hover */
    }
    </style>


    <?php $this->load->view('front/footer'); ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.2.3/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="<?= base_url('new_assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>
    <script src="https://unpkg.com/@panzoom/panzoom/dist/panzoom.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.1/nouislider.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/noUiSlider/15.7.1/nouislider.min.js"></script>


    <script>
    var csrfTokenName = '<?= $this->security->get_csrf_token_name(); ?>';
    var csrfHash = '<?= $this->security->get_csrf_hash(); ?>';
    var amount = 99;

    function closeModal() {
        $('#viewnotice').modal('hide');
    }

    $(document).ready(function() {



        function formatIndianNumber(x) {
            x = x.toString().replace(/,/g, "");
            let lastThree = x.substring(x.length - 3);
            let otherNumbers = x.substring(0, x.length - 3);
            if (otherNumbers !== "") lastThree = "," + lastThree;
            return otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + lastThree;
        }

        function unformatIndian(x) {
            return x.toString().replace(/,/g, "");
        }

        function debounce(fn, delay) {
            let timeout;
            return function(...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => fn.apply(this, args), delay);
            };
        }

        /// Format rupee in lakhs/crores
        function formatAmount(num) {
            if (num >= 50000000) return "₹5Cr+";
            if (num >= 10000000) return "₹" + (num / 10000000).toFixed(1) + "Cr";
            if (num >= 100000) return "₹" + (num / 100000).toFixed(1) + "L";
            return "₹" + num;
        }
        var amountSlider = document.getElementById('amountSlider');

        noUiSlider.create(amountSlider, {
            start: [0, 50000000], // 0 to 5 Crore
            connect: true,
            step: 100000, // ₹1 Lakh
            range: {
                min: 0,
                max: 50000000
            },
            pips: {
                mode: 'values',
                values: [0, 10000000, 20000000, 30000000, 40000000, 50000000],
                density: 4,
                format: {
                    to: value => {
                        if (value === 0) return '0';
                        if (value >= 50000000) return '5Cr+';
                        return (value / 10000000) + 'Cr';
                    }
                }
            }

        });

        let debouncedAuctionUpdate = debounce(() => updateAuctions(0), 600);

        amountSlider.noUiSlider.on('update', function(values) {
            let minA = parseInt(values[0]);
            let maxA = parseInt(values[1]);

            // 🛑 Prevent overwriting while user manually typing
            if ($('#minAmount').is(':focus') || $('#maxAmount').is(':focus')) return;

           /* $('#minAmount').val(formatIndianNumber(minA));
            $('#maxAmount').val(formatIndianNumber(maxA));
            $('#amountLabel').text(formatAmount(minA) + " – " + formatAmount(maxA));*/

            $('#minAmount').val(formatIndianNumber(minA));
            if (maxA === 50000000) { $('#maxAmount').val('Any Range');
            } else { $('#maxAmount').val(formatIndianNumber(maxA));} 
            $('#amountLabel').text(formatAmount(minA) + " – " + formatAmount(maxA));


           // debouncedAuctionUpdate();
           amountSlider.noUiSlider.on('change', function () {
    updateAuctions(0);
});
        });

        $('.amount-input').on('input', debounce(function() {

            // STEP 1: Get values after removing commas
            let minVal = unformatIndian($('#minAmount').val());
            let maxVal = unformatIndian($('#maxAmount').val());

            if (minVal === "" || maxVal === "") return;

            minVal = Number(minVal);
            maxVal = Number(maxVal);

            if (isNaN(minVal) || isNaN(maxVal)) return;
            if (minVal > maxVal) return;

            // STEP 2: Format the input boxes (Indian format)
            $('#minAmount').val(formatIndianNumber(minVal));
            $('#maxAmount').val(formatIndianNumber(maxVal));

            // STEP 3: Dynamic slider expansion
            let currentMax = amountSlider.noUiSlider.options.range.max;

            if (maxVal > currentMax) {
                amountSlider.noUiSlider.updateOptions({
                    range: {
                        min: 0,
                        max: maxVal
                    }
                });
            }

            // STEP 4: Update slider with clean (unformatted) numeric values
            amountSlider.noUiSlider.set([minVal, maxVal]);

            // STEP 5: Update range label
            $('#amountLabel').text(formatAmount(minVal) + " – " + formatAmount(maxVal));

            // STEP 6: Trigger filtering
            debouncedAuctionUpdate();

        }, 400));



        // Toggle the amount panel
        $('#amountDropdown').on('click', function(e) {
            e.stopPropagation();

            // Just toggle – let CSS handle width, position, alignment
            $('#amountPanel').toggle();
        });


        // Close when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('#amountWrapper').length) {
                $('#amountPanel').hide();
            }
        });




        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function(el) {
            new bootstrap.Tooltip(el);
        });
        // Global modal cleanup to prevent backdrop accumulation and whitespace on right side
        $('.modal').on('hidden.bs.modal', function() {
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open').css({
                'overflow': '',
                'padding-right': ''
            });
        });

        // ---------- Existing Live Auctions code (unchanged) ----------
        // Initialize Select2 for city and reserved amount dropdowns
        $('#stateFilter, #cityFilter').select2({
            placeholder: "Select or search",
            allowClear: true,
            width: '100%'
        });

        $('#typeFilter').select2({
            placeholder: "Property type",
            allowClear: true,
            width: '100%'
        });

        // Handle Select2 change event for both filters
        $('#cityFilter').on('select2:select select2:unselect', function() {
            updateAuctions(0);
        });



        $('#stateFilter').on('change', function() {
            var state = $(this).val();

            $.ajax({
                url: '<?= base_url("welcome/get_cities_by_state") ?>',
                type: 'POST',
                data: {
                    state_id: state,
                    [csrfTokenName]: csrfHash
                },
                dataType: 'json',
                success: function(response) {
                    // Reset city dropdown
                    $('#cityFilter').empty().append(
                        '<option value="all">All Cities</option>');

                    // Populate new cities
                    $.each(response.cities, function(i, city) {
                        // ✅ Use city.cid as value, city.name as text
                        $('#cityFilter').append('<option value="' + city.cid +
                            '">' + city.name + '</option>');
                    });

                    // 🔄 Update CSRF tokens for next request
                    csrfTokenName = response.csrfTokenName;
                    csrfHash = response.csrfHash;

                    // ✅ Reinitialize Select2 so it uses correct city IDs
                    $('#cityFilter').val('all').trigger('change.select2');
                    $('#cityFilter').select2();

                    // ✅ Now safely refresh auction data
                    updateAuctions(0);
                },

                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                    alert('Error: ' + error);
                }
            });
        });

        $('#typeFilter').on('select2:select select2:unselect change', function() {
            updateAuctions(0);
        });



        // City, reserved amount filter, and search handler
        function updateAuctions(page = 0) {
            var state = $('#stateFilter').val();
            var city = $('#cityFilter').val();
            var typeFilter = $('#typeFilter').val();
            //var reserved_amount_min = unformatIndian($('#minAmount').val());
           // var reserved_amount_max = unformatIndian($('#maxAmount').val());

            var reserved_amount_min = unformatIndian($('#minAmount').val());
            var maxRaw = $('#maxAmount').val();

            // ✅ KEY FIX
            var reserved_amount_max = '';
            if (maxRaw && maxRaw !== 'Any Range') {
                reserved_amount_max = unformatIndian(maxRaw);
            }



            var search = $('#searchBar').val();
            $.ajax({
                url: '<?= base_url('welcome/filter_auctions') ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    state: state,
                    city: city,
                    type: typeFilter,
                    reserved_amount_min: reserved_amount_min,
                    reserved_amount_max: reserved_amount_max,

                    search: search,
                    page: page,
                    [csrfTokenName]: csrfHash
                },
                success: function(response) {
                    $('#auctionContainer').html(response.html);
                    csrfTokenName = response.csrfTokenName;
                    csrfHash = response.csrfHash;
                    var tooltipTriggerList = [].slice.call(document.querySelectorAll(
                        '[data-bs-toggle="tooltip"]'));
                    tooltipTriggerList.forEach(function(el) {
                        new bootstrap.Tooltip(el);
                    });
                    // Update URL without reloading
                    var url = '<?= base_url('welcome/live_auctions') ?>';
                    if (page > 0) {
                        url += '/' + page;
                    }
                    var params = [];
                    if (state && state !== 'all') params.push('state=' + encodeURIComponent(state));
                    if (city && city !== 'all') params.push('city=' + encodeURIComponent(city));
                    if (typeFilter && typeFilter !== 'all') params.push('type=' +
                        encodeURIComponent(typeFilter));
                    if (reserved_amount_min) params.push('min=' + reserved_amount_min);
                    if (reserved_amount_max) params.push('max=' + reserved_amount_max);

                    if (search) params.push('search=' + encodeURIComponent(search));
                    if (params.length) url += '?' + params.join('&');
                    window.history.pushState({}, '', url);
                },
                error: function() {
                    alert('Error loading auctions. Please try again.');
                }
            });
        }

        $('#searchBar').on('input', function() {
            updateAuctions(0); // Reset to page 1 on search
        });

        // Handle pagination clicks
        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault();
            var href = $(this).attr('href');
            var page = 0;
            if (href) {
                var pageMatch = href.match(/\/(\d+)(?:\?|$)/);
                if (pageMatch) {
                    page = parseInt(pageMatch[1]);
                }
            }
            updateAuctions(page);
        });

        $(document).on('click', '.view-auction-btn', function(e) {
            e.preventDefault();
            var auctionId = $(this).data('id');
            var detailType = $(this).data('type');
            $.ajax({
                url: "<?= base_url('Welcome/viewauction') ?>",
                type: "GET",
                data: {
                    id: auctionId,
                    detailtype: detailType,
                    news_id: $(this).data('newsid')
                },
                success: function(response) {
                    $('#viewnotice .modal-body').html(response);
                    var myModal = new bootstrap.Modal(document.getElementById(
                        'viewnotice'), {
                        keyboard: false
                    });
                    myModal.show();
                    // Prevent accumulating backdrops
                    $('#viewnotice').off('hidden.bs.modal').on('hidden.bs.modal',
                        function() {
                            $('.modal-backdrop').remove();
                            $('body').removeClass('modal-open').css('overflow', '');
                        });
                },
                error: function(xhr, status, error) {
                    alert("Something went wrong. Please try again.");
                }
            });
        });

        $(document).on('click', '.view-auction-image-btn, .view-full-image-btn', function(e) {
            e.preventDefault();
            var imageUrl = $(this).data('image');
            if (imageUrl) {
                $('#auctionImage').attr('src', imageUrl);
                var myModal = new bootstrap.Modal(document.getElementById('imageModal'), {
                    keyboard: false
                });
                myModal.show();
            } else {
                alert('No image available for this auction.');
            }
        });

        // ---------- REPLACEMENT: unified unlock flow using LiveAuctionSubscriptionController/use_unlock ----------
        var currentAuctionId = null;
        $(document).on('click', '.center-text', function(e) {
            e.preventDefault();

            currentAuctionId = $(this).data('id');
            if (!currentAuctionId) {
                console.warn('Missing auction id on unlock button');
                return;
            }

            // Amount in paise for Razorpay
            var payAmount = 99 * 100;

            // Disable button while processing to prevent double clicks
            var $btn = $('.center-text[data-id="' + currentAuctionId + '"]');
            $btn.prop('disabled', true).css('opacity', .7).text('Processing...');

            $.ajax({
                url: "<?= base_url('LiveAuctionSubscriptionController/use_unlock') ?>",
                type: "POST",
                dataType: "json",
                data: {
                    auction_id: currentAuctionId,
                    "<?= $this->security->get_csrf_token_name() ?>": "<?= $this->security->get_csrf_hash() ?>"
                },
                success: function(res) {
                    console.log('use_unlock response:', res);

                    // Normalize response keys (be liberal with truthy values)
                    var status = res.status || res.result || '';
                    var method = res.method_used || res.method || res.unlock_method || '';
                    var message = res.message || res.msg || '';

                    // 1) SUCCESS (free or subscription) — just unblur and record if necessary
                    if (status === 'success' || status === 1 || method === 'free' ||
                        method === 'subscription') {
                        // UI: unblur
                        $('.blur-content-' + currentAuctionId).css({
                            filter: 'none',
                            pointerEvents: 'auto',
                            userSelect: 'auto'
                        });
                        // Remove unlock button
                        $btn.remove();

                        // If API returned subscription_id or similar, include it when saving (optional)
                        var subscription_id = res.subscription_id || res.sub_id || null;

                        // Friendly notification
                        if (method === 'subscription') {
                            Swal.fire('Unlocked',
                                'Unlocked via subscription — enjoy full details.',
                                'success');
                        } else {
                            Swal.fire('Unlocked', message || 'Auction details unlocked.',
                                'success');
                        }
                        return;
                    }

                    // 2) NOT AVAILABLE — SERVER asks to let user pay single ₹99
                    // We allow the server to indicate this by returning method_used === 'pay99' or show_payment true
                    if (method === 'pay99' || res.show_payment === true || res
                        .require_payment === true) {
                        // Show existing payment modal and attach handler (keeps your Razorpay flow)
                        var myModal = new bootstrap.Modal(document.getElementById(
                            'paymentModal'));
                        myModal.show();

                        // Ensure hidden field has auction id so backend knows which auction is paid for
                        $('#paymentForm #nid').val(currentAuctionId);

                        // attach the click to the Pay button so Razorpay flow starts
                        $('#rzp-button1').off('click').on('click', function(e) {
                            e.preventDefault();
                            createRazorpayOrder(payAmount);
                        });

                        // restore button state visually (modal open takes over)
                        $btn.prop('disabled', false).text(
                            '🔒 Click here to Unlock Full Details');
                        return;
                    }

                    // Save current URL before redirecting
                    localStorage.setItem("returnUrl", window.location.href);

                    // redirect to login with return URL parameter
                    window.location.href = "<?= base_url('user-login') ?>?return=" +
                        encodeURIComponent(window.location.href);

                    return;
                },
                error: function(xhr, status, err) {
                    console.error('use_unlock AJAX error:', status, err, xhr.responseText);
                    Swal.fire('Error', 'Error processing unlock. Please try again.',
                        'error');
                    $btn.prop('disabled', false).text(
                        '🔒 Click here to Unlock Full Details');
                }
            });
        });


        // Razorpay functions (unchanged)
        function createRazorpayOrder(amount) {
            function updateCsrfTokens(tokenName, tokenHash) {
                csrfTokenName = tokenName;
                csrfHash = tokenHash;
                $('meta[name="csrf-token"]').attr('content', csrfHash);
            }

            $.ajax({
                url: '<?= base_url('welcome/RazorPayOrder') ?>',
                type: 'POST',
                data: {
                    amount: amount,
                    category_id: 4,
                    [csrfTokenName]: csrfHash
                },
                dataType: 'json',
                success: function(order) {
                    if (order.error) {
                        alert("Order creation failed: " + order.error);
                        return;
                    }
                    if (order.csrfTokenName && order.csrfHash) {
                        updateCsrfTokens(order.csrfTokenName, order.csrfHash);
                    }

                    console.log('Order created:', order);

                    var options = {
                        key: "<?= RAZOR_PAY_KEY_ID ?>",
                        amount: amount,
                        currency: "INR",
                        name: "Proclee",
                        image: "https://res.cloudinary.com/proclee-insignia/image/upload/c_scale,h_80/v1/proclee/309604173",
                        description: "Payment for Auction Notice Report",
                        order_id: order.id,
                        handler: function(response) {
                            console.log('Razorpay handler response', response);
                            // existing verification flow
                            $.ajax({
                                url: '<?= base_url('Welcome/Noticeviewpayment') ?>',
                                type: 'POST',
                                data: {
                                    formData: {
                                        payment_id: response.razorpay_payment_id,
                                        service_order_id: response
                                            .razorpay_order_id,
                                        signature: response.razorpay_signature,
                                        category_id: 4
                                    },
                                    auction_id: currentAuctionId,
                                    [csrfTokenName]: csrfHash
                                },
                                dataType: 'json',
                                success: function(data) {
                                    if (data.csrfTokenName && data.csrfHash) {
                                        updateCsrfTokens(data.csrfTokenName,
                                            data.csrfHash);
                                    }
                                    // existing success/unlock logic (unchanged)
                                    if (data.status === 'success' || data
                                        .status === '1') {
                                        $('.blur-content-' + currentAuctionId)
                                            .css({
                                                filter: 'none',
                                                pointerEvents: 'auto',
                                                userSelect: 'auto'
                                            });
                                        $('.center-text[data-id="' +
                                                currentAuctionId + '"]')
                                            .remove();

                                        showAlert('Success',
                                            'Thank you for choosing Proclee.com! Your auction notice data is now unlocked. For quick help, reach us anytime at info@proclee.com',
                                            'success');
                                    } else {
                                        $('.blur-content-' + currentAuctionId)
                                            .css({
                                                filter: 'none',
                                                pointerEvents: 'auto',
                                                userSelect: 'auto'
                                            });
                                        $('.center-text[data-id="' +
                                                currentAuctionId + '"]')
                                            .remove();

                                        showAlert('Success',
                                            'Thank you for choosing Proclee.com! Your auction notice data is now unlocked. For quick help, reach us anytime at info@proclee.com',
                                            'success');
                                    }
                                },
                                error: function(xhr, status, error) {
                                    saveFailedTransaction(
                                        response.razorpay_payment_id,
                                        response.razorpay_order_id,
                                        'AJAX request failed: ' + error
                                    );
                                    showAlert('Error',
                                        'Payment verification request failed. Please contact support.',
                                        'error');
                                }
                            });
                        },
                        theme: {
                            color: "#528FF0"
                        },
                        prefill: {
                            name: "<?= $this->session->userdata('name') ?? '' ?>",
                            email: "<?= $this->session->userdata('email') ?? '' ?>",
                            contact: "<?= $this->session->userdata('mobile') ?? '' ?>"
                        },
                        modal: {
                            ondismiss: function() {
                                console.log('[Razorpay] Payment modal dismissed by user');
                            }
                        }
                    };

                    // create razorpay instance
                    var rzp = new Razorpay(options);

                    // optional: handle payment failures
                    rzp.on('payment.failed', function(resp) {
                        console.error('Razorpay payment.failed', resp);
                        saveFailedTransaction(resp.error ? resp.error.metadata : '', order
                            .id, 'Payment failed');
                        showAlert('Error', 'Payment failed. Please try again.', 'error');
                    });

                    // Close any open bootstrap modal first, then open Razorpay
                    var openModalEl = document.querySelector('.modal.show');
                    var opened = false;

                    function openRzpNow() {
                        if (opened) return;
                        opened = true;
                        // cleanup backdrops just in case
                        setTimeout(function() {
                            document.body.classList.remove('modal-open');
                            document.querySelectorAll('.modal-backdrop').forEach(function(
                                el) {
                                el.remove();
                            });
                        }, 50);
                        console.log('Opening Razorpay checkout now');
                        try {
                            rzp.open();
                        } catch (err) {
                            console.error('rzp.open() error', err);
                            // As fallback, show a message so user can retry
                            showAlert('Error',
                                'Unable to open payment popup. Please try again or use another browser.',
                                'error');
                        }
                    }

                    if (openModalEl) {
                        console.log('Modal open, hiding it before launching Razorpay');
                        var modalInstance = bootstrap.Modal.getOrCreateInstance(openModalEl);

                        // Listen for hidden event (runs when modal fully hidden)
                        var hiddenHandler = function() {
                            openModalEl.removeEventListener('hidden.bs.modal', hiddenHandler);
                            openRzpNow();
                        };
                        openModalEl.addEventListener('hidden.bs.modal', hiddenHandler);

                        // trigger hide
                        modalInstance.hide();

                        // Fallback — if hidden event doesn't fire in 700ms open anyway
                        setTimeout(function() {
                            if (!opened) {
                                console.warn(
                                    'hidden.bs.modal did not fire in time — opening Razorpay as fallback'
                                );
                                openRzpNow();
                            }
                        }, 700);
                    } else {
                        // no modal open — safe to open directly
                        openRzpNow();
                    }
                },
                error: function(xhr, status, error) {
                    alert('Error creating order. Please try again later.');
                    console.error('createRazorpayOrder AJAX error:', status, error, xhr
                        .responseText);
                }
            });
        }

        function showAlert(title, message, type) {
            Swal.fire({
                icon: type,
                title: title,
                text: message,
                confirmButtonText: 'OK'
            });
        }

        function saveFailedTransaction(payment_id, service_order_id, reason) {
            $.ajax({
                url: '<?= base_url('Welcome/saveFailedTransaction') ?>',
                type: 'POST',
                data: {
                    payment_id: payment_id,
                    service_order_id: service_order_id,
                    reason: reason,
                    [csrfTokenName]: csrfHash
                },
                success: function(response) {
                    console.log("Failed transaction logged successfully.");
                    return false;
                },
                error: function() {
                    console.log("Failed to log transaction.");
                }
            });
        }


        (function() {
            var userEmail = "<?= isset($user_email) ? $user_email : '' ?>";
            var allowedEmail = ["manoj.snginfo@gmail.com", "procleemarketing@gmail.com",
                "nishant.snginfo@gmail.com", "praveshpandey@gmail.com"
            ];

            function removeAllBlur() {
                var modal = document.getElementById('viewnotice');
                if (modal) {
                    modal.querySelectorAll('*').forEach(function(el) {
                        if (el.style.filter && el.style.filter.includes('blur')) el.style.filter =
                            '';
                        if (el.classList.contains('blur')) el.classList.remove('blur');
                        el.style.pointerEvents = '';
                        el.style.userSelect = '';
                    });
                }
                document.querySelectorAll(
                    '[class^="blur-content-"], [class^="btn btn-success btn-sm ms-2 view-auction-btn blur-content-"], [class^="btn btn-success btn-sm ms-2 view-auction-btn blur-content-"],[class^="btn btn-primary view-auction-image-btn blur-content-"]'
                ).forEach(function(el) {
                    el.style.filter = '';
                    el.style.pointerEvents = '';
                    el.style.userSelect = '';
                    el.classList.remove('blur');
                });
                document.querySelectorAll('.center-text').forEach(function(el) {
                    el.style.pointerEvents = 'none';
                    el.style.userSelect = 'none';
                    el.style.cursor = 'not-allowed';
                    el.style.opacity = '0.8';
                });
            }
            if (allowedEmail.includes(userEmail)) {
                removeAllBlur();
                var observer = new MutationObserver(function() {
                    removeAllBlur();
                });
                observer.observe(document.body, {
                    childList: true,
                    subtree: true
                });
                $(document).on('shown.bs.modal', '#viewnotice', function() {
                    setTimeout(removeAllBlur, 100);
                });
            }
        })();

        var panzoomInstance = null;

        $(document).on("click", ".view-auction-image-btn", function(e) {
            e.preventDefault();

            let imageUrl = $(this).data("image");
            if (!imageUrl) return;

            let img = $("#auctionImage");

            // Reset old image & panzoom
            if (panzoomInstance) {
                panzoomInstance.destroy();
                panzoomInstance = null;
            }
            img.attr("src", "");

            // Open modal first
            let modal = new bootstrap.Modal(document.getElementById("imageModal"));
            modal.show();

            // LOAD IMAGE FIRST → THEN APPLY PANZOOM
            img.one("load", function() {

                panzoomInstance = Panzoom(img[0], {
                    maxScale: 5,
                    minScale: 1,
                    contain: "outside"
                });

                let parent = document.getElementById("panzoomContainer");
                parent.addEventListener("pointerdown", panzoomInstance.start);
                parent.addEventListener("wheel", panzoomInstance.zoomWithWheel);

                // always reset on open
                panzoomInstance.reset();
            });

            img.attr("src", imageUrl);

            // Set download button link
            $("#downloadBtn")
                .attr("href", imageUrl)
                .attr("download", "auction-image.jpg");


            // Zoom Buttons
            $("#zoomInBtn").off("click").on("click", function() {
                if (panzoomInstance) panzoomInstance.zoomIn();
            });

            $("#zoomOutBtn").off("click").on("click", function() {
                if (panzoomInstance) panzoomInstance.zoomOut();
            });

            $("#resetZoomBtn").off("click").on("click", function() {
                if (panzoomInstance) panzoomInstance.reset();
            });

            // Cleanup
            $("#imageModal").one("hidden.bs.modal", function() {
                if (panzoomInstance) {
                    panzoomInstance.destroy();
                    panzoomInstance = null;
                }
                $("#auctionImage").attr("src", "");
            });
        });

        // ---------- INSERTED: Alert modal JS (from Landing Page) ----------
        // Load districts dynamically for alert form
        $.ajax({
            url: "<?= base_url('auction-alert/districts') ?>",
            method: "GET",
            dataType: "json",
            success: function(data) {
                data.forEach(function(d) {
                    if (d.name) $('#district').append('<option value="' + d.name + '">' + d
                        .name + '</option>');
                });
            },
            error: function() {
                console.warn('Could not load districts for alert form.');
            }
        });

        // Send OTP
        $('#sendOtpBtn').click(function() {
            var phone = $('#phone').val().trim();
            var name = $('#name').val().trim();

            if (!name) {
                Swal.fire('Oops', 'Enter your Name', 'warning');
                return;
            }
            if (!phone || !/^\d{10}$/.test(phone)) {
                Swal.fire('Oops', 'Enter valid 10-digit Phone', 'warning');
                return;
            }

            // Show loader
            $(this).addClass('btn-loading');
            $(this).find('.btn-loader').removeClass('d-none');
            $(this).find('.btn-text').text('Sending...');

            $.post("<?= base_url('auction-alert/send-otp') ?>", {
                phone: phone,
                name:name
            }, function(res) {
                $('#otpDiv').removeClass('d-none');
                $('#formMsg').html('<span class="' + (res.status ? 'text-success' :
                    'text-danger') + '">' + res.message + '</span>');
            }, "json").fail(function(xhr, status, error) {
                console.error("Send OTP Error:", xhr.responseText);
                $('#formMsg').html(
                    '<span class="text-danger">Failed to send OTP. Try again.</span>');
            }).always(function() {
                // Hide loader
                $('#sendOtpBtn').removeClass('btn-loading');
                $('#sendOtpBtn').find('.btn-loader').addClass('d-none');
                $('#sendOtpBtn').find('.btn-text').text('Send OTP');
            });
        });
//Resend Otp

 $('#resendOtpBtn').on('click', function () {
    var name = $('#name').val();
    var phone = $('#phone').val();

    if (!phone) {
        Swal.fire('Oops', 'Phone number missing!', 'warning');
        return;
    }

    $.post("<?= base_url('auction-alert/resend-otp') ?>", {
        name: name,
        phone: phone
    }, function (res) {

        if (res.status) {
            Swal.fire('Success', 'New OTP sent successfully!', 'success');
            startResendTimer();
        } else {
            Swal.fire('Error', res.message || 'Failed to resend OTP', 'error');
        }

    }, "json").fail(function (xhr) {
        console.error("Resend OTP Error:", xhr.responseText);
        Swal.fire('Error', 'Server error while resending OTP', 'error');
    });
});


        // Verify OTP
        $('#verifyOtpBtn').click(function() {
            var name = $('#name').val();
            var phone = $('#phone').val();
            var otp = $('#otp').val();
            if (!otp) {
                Swal.fire('Oops', 'Enter OTP', 'warning');
                return;
            }

            $.post("<?= base_url('auction-alert/verify-otp') ?>", {
                name: name,
                phone: phone,
                otp: otp
            }, function(res) {
                if (res.status) {
                    $('#step1').hide();
                    $('#step2').removeClass('d-none');
                    $('#formMsg').html('');
                } else {
                    $('#formMsg').html('<span class="text-danger">' + res.message + '</span>');
                }
            }, "json").fail(function(xhr, status, error) {
                console.error("Verify OTP Error:", xhr.responseText);
                $('#formMsg').html(
                    '<span class="text-danger">OTP verification failed. Try again.</span>');
            });
        });

        // Show/hide specific locations
        $('input[name="location_type"]').change(function() {
            if ($('#specific_location_check').is(':checked')) {
                $('#specific_locations_div').removeClass('d-none');
            } else {
                $('#specific_locations_div').addClass('d-none');
                $('#locations_list').empty();
            }
        });

        // Add location dynamically
        $('#addLocationBtn').click(function() {
            let loc = $('#specific_locations_input').val().trim();
            if (loc) {
                let locBadge = $('<span class="badge bg-primary d-flex align-items-center gap-1">' +
                    $('<div>').text(loc).html() +
                    '<button type="button" class="btn-close btn-close-white btn-sm ms-1 remove-location"></button></span>'
                );
                $('#locations_list').append(locBadge);
                $('#specific_locations_input').val('');
            }
        });

        // Remove location
        $(document).on('click', '.remove-location', function() {
            $(this).parent().remove();
        });

        $('#submitAlertBtn').click(function(e) {
            e.preventDefault();

            var name = $('#name').val().trim();
            var phone = $('#phone').val().trim();
            var email = $('#email').val().trim();
            var district = $('#district').val();
            var price_range = $('#price_range').val();
            var anywhere_in_city = $('#anywhere_in_city').is(':checked');
            var specific_locations = [];
            $('#locations_list span').each(function() {
                let txt = $(this).clone().children().remove().end().text().trim();
                if (txt) specific_locations.push(txt);
            });
            var inputLoc = $('#specific_locations_input').val().trim();
            if (inputLoc) specific_locations.push(inputLoc);

            // --- VALIDATIONS ---
            if (!name) return Swal.fire('Oops', 'Enter Name', 'warning');
            if (!phone || !/^\d{10}$/.test(phone)) return Swal.fire('Oops',
                'Enter valid 10-digit Phone', 'warning');
            if (!email || !/^\S+@\S+\.\S+$/.test(email)) return Swal.fire('Oops', 'Enter valid Email',
                'warning');
            if (!district) return Swal.fire('Oops', 'Select District', 'warning');
            if (!price_range) return Swal.fire('Oops', 'Select Price Range', 'warning');
            if (!anywhere_in_city && specific_locations.length == 0)
                return Swal.fire('Oops', 'Enter specific locations or select Anywhere in City',
                    'warning');

            // --- Prepare global form data ---
            window.alertFormData = {
                name: name,
                phone: phone,
                email: email,
                district: district,
                price_range: price_range,
                anywhere_in_city: anywhere_in_city ? 1 : 0,
                specific_locations: specific_locations.join(',')
            };

            // --- NEW: Send data to backend before opening payment modal ---
            $.ajax({
                url: "<?= base_url('auction-alert/submit') ?>",
                type: "POST",
                data: window.alertFormData,
                dataType: "json",
                beforeSend: function() {
                    $('#submitAlertBtn .btn-text').text('Saving...');
                    $('#submitAlertBtn').prop('disabled', true);
                },
                success: function(res) {
                    if (res.status) {
                        console.log('✅ Alert record updated successfully.');
                        $('#alertFormModal').modal('hide');
                        setTimeout(() => $('#thankYouModal').modal('show'), 300);
                        resetAlertForm();

                    } else {
                        Swal.fire('Error', res.message || 'Failed to save details',
                            'error');
                    }
                },
                error: function(xhr) {
                    console.error('SubmitForm Error:', xhr.responseText);
                    Swal.fire('Error', 'Could not save alert data. Try again.', 'error');
                },
                complete: function() {
                    $('#submitAlertBtn .btn-text').text('Submit');
                    $('#submitAlertBtn').prop('disabled', false);
                }
            });
        });


        // $(document).on('click', '.pay-now-btn', function() {
        //     var card = $(this).closest('.plan-card');
        //     var selectedPlan = card.data('plan');
        //     var planAmount = card.data('amount');

        //     if (!window.alertFormData) {
        //         Swal.fire('Error', 'Please fill your alert details first.', 'warning');
        //         return;
        //     }

        //     $(this).prop('disabled', true).text('Processing...');

        //     $.post("<?= base_url('auction-alert/AlertRazorPayOrder') ?>", {
        //         phone: window.alertFormData.phone,
        //         email: window.alertFormData.email,
        //         plan_amount: planAmount,
        //         plan_type: selectedPlan
        //     }, function(order) {
        //         $('.pay-now-btn').prop('disabled', false).text('Subscribe');
        //         $('#subscriptionPlanModal').modal('hide');

        //         if (order.status !== 1) {
        //             Swal.fire('Error', order.message || 'Failed to create payment order',
        //                 'error');
        //             return;
        //         }

        //         // 🚀 Removed setTimeout for faster Razorpay launch
        //         var options = {
        //             key: "rzp_live_80I63L2zqN9ZXw",
        //             amount: order.amount,
        //             currency: order.currency,
        //             name: "Proclee",
        //             description: "Auction Alert Subscription - " + selectedPlan,
        //             order_id: order.id,


        //             handler: function(response) {
        //                 console.log('✅ Razorpay handler triggered', response);

        //                 // Hide all open modals and backdrops before showing loader
        //                 $('.modal').modal('hide');
        //                 $('.modal-backdrop').remove();
        //                 $('body').removeClass('modal-open');

        //                 // Now show the loader safely
        //                 Swal.fire({
        //                     title: 'Verifying payment...',
        //                     text: 'Please wait a moment',
        //                     allowOutsideClick: false,
        //                     didOpen: () => Swal.showLoading()
        //                 });

        //                 // Step 2: Verify payment with backend
        //                 $.post("<?= base_url('auction-alert/paymentSuccess') ?>", {
        //                     razorpay_order_id: response.razorpay_order_id,
        //                     razorpay_payment_id: response.razorpay_payment_id,
        //                     razorpay_signature: response.razorpay_signature,
        //                     ...window.alertFormData,
        //                     plan_type: selectedPlan,
        //                     plan_amount: planAmount
        //                 }, function(paymentRes) {
        //                     Swal.close();

        //                     if (paymentRes.status) {
        //                         $('#thankYouModal').modal('show');
        //                         resetAlertForm();
        //                     } else {
        //                         Swal.fire('Error',
        //                             'Payment verification failed. Please try again.',
        //                             'error');
        //                     }
        //                 }, 'json').fail(function() {
        //                     Swal.close();
        //                     Swal.fire('Error',
        //                         'Network issue while verifying payment. Please try again.',
        //                         'error');
        //                 });
        //             },

        //             prefill: {
        //                 email: window.alertFormData.email,
        //                 contact: window.alertFormData.phone
        //             }
        //         };

        //         // Open Razorpay checkout immediately
        //         new Razorpay(options).open();

        //     }).fail(function() {
        //         $('.pay-now-btn').prop('disabled', false).text('Subscribe');
        //         Swal.fire('Error', 'Failed to initiate payment. Please try again later.',
        //             'error');
        //     });
        // });


        function resetAlertForm() {
            $('#step1').show();
            $('#step2').addClass('d-none');
            $('#otpDiv').addClass('d-none');
            $('#name, #phone, #otp, #email').val('');
            $('#district, #price_range').val('');
            $('input[name="location_type"]').prop('checked', false);
            $('#specific_locations_div').addClass('d-none');
            $('#locations_list').empty();
            $('#formMsg').html('');
        }




        // ---------- End inserted alert modal JS ----------

    }); // end document.ready
    </script>

 <script>
document.addEventListener("click", function (e) {

    const link = e.target.closest(".read-more");
    if (!link) return;

    const id = link.getAttribute("data-id");

    const shortAddr = document.querySelector(".short-address-" + id);
    const fullAddr  = document.querySelector(".full-address-" + id);

    if (!shortAddr || !fullAddr) {
        console.error("Address elements not found for id:", id);
        return;
    }

    if (fullAddr.style.display === "none" || fullAddr.style.display === "") {
        shortAddr.style.display = "none";
        fullAddr.style.display = "inline";
        link.textContent = "Read Less";
    } else {
        fullAddr.style.display = "none";
        shortAddr.style.display = "inline";
        link.textContent = "Read More";
    }
});
</script>

 <script>
(function(){
    const container = document.getElementById('price_range_box');

    const rangeMin = container.querySelector('#range-min');
    const rangeMax = container.querySelector('#range-max');
    const inputMin = container.querySelector('#input-min');
    const inputMax = container.querySelector('#input-max');
    const track = container.querySelector('.range-track');
    const hidden = document.getElementById('price_range'); // <-- value stored here

    const MIN = parseInt(rangeMin.min,10);
   // const MAX = parseInt(rangeMin.max,10);
    const STEP = parseInt(rangeMin.step,10);
    const MAX = parseInt(rangeMax.max,10);


    // Indian formatting
    function formatIN(x){
        if (x === '' || x === null || isNaN(x)) return '';
        x = Math.round(Number(x));
        const s = x.toString();
        let last3 = s.slice(-3);
        let rest = s.slice(0, s.length - 3);
        if (rest !== '') {
        last3 = ',' + last3;
        return rest.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + last3;
        }
        return last3;
    }

    function valueFromFormatted(str){
        return parseInt((str||'').replace(/[^\d]/g,'')) || 0;
    }

    function updateTrack(){
        const minVal = parseInt(rangeMin.value,10);
        const maxVal = parseInt(rangeMax.value,10);
        const percentMin = ((minVal - MIN) / (MAX - MIN)) * 100;
        const percentMax = ((maxVal - MIN) / (MAX - MIN)) * 100;

        track.style.background =
        `linear-gradient(to right,
        #e6f2ff ${percentMin}%,
        #17a2b8 ${percentMin}%,
        #17a2b8 ${percentMax}%,
        #e6f2ff ${percentMax}%)`;
    }

    /*function updateHidden(){
        const minNum = parseInt(rangeMin.value,10);
        const maxNum = parseInt(rangeMax.value,10);

        // full range → Any Range
        if (minNum === MIN && maxNum === MAX) {
            hidden.value = "Any Range";
            return;
        }

        hidden.value = `${formatIN(minNum)} - ${formatIN(maxNum)}`;
    }*/
   /*function updateHidden(){
    const minNum = parseInt(rangeMin.value,10);
    const maxInputVal = valueFromFormatted(inputMax.value);

    hidden.value = `${formatIN(minNum)} - ${formatIN(maxInputVal)}`;
}*/

function updateHidden(){
    const minNum = parseInt(rangeMin.value,10);
    const maxInputVal = valueFromFormatted(inputMax.value);

    // ✅ FIX: agar slider MAX pe hai → ANY
    if (parseInt(rangeMax.value,10) === MAX) {
        hidden.value = `${formatIN(minNum)} - Any Range`;
        return;
    }

    hidden.value = `${formatIN(minNum)} - ${formatIN(maxInputVal)}`;
}

    function syncFromSlider(){
        let a = parseInt(rangeMin.value,10);
        let b = parseInt(rangeMax.value,10);

        if (a > b - STEP) a = b - STEP;
        if (b < a + STEP) b = a + STEP;

        rangeMin.value = a;
        rangeMax.value = b;

        //inputMin.value = formatIN(a);
        //inputMax.value = formatIN(b);
          inputMin.value = formatIN(a);
        if (b === MAX) { inputMax.value = 'Any Range';
        } else {  inputMax.value = formatIN(b);  }
        
        updateTrack();
        updateHidden();
    }

    // Drag slider
    rangeMin.addEventListener('input', syncFromSlider);
    rangeMax.addEventListener('input', syncFromSlider);

    // Manual input
    inputMin.addEventListener('change', ()=>{
        let val = valueFromFormatted(inputMin.value);
        val = Math.max(MIN, Math.min(MAX-STEP,val));
        val = Math.round(val/STEP)*STEP;
        rangeMin.value = val;
        inputMin.value = formatIN(val);
        syncFromSlider();
    });

    /*inputMax.addEventListener('change', ()=>{
        let val = valueFromFormatted(inputMax.value);
        val = Math.max(MIN+STEP, Math.min(MAX,val));
        val = Math.round(val/STEP)*STEP;
        rangeMax.value = val;
        inputMax.value = formatIN(val);
        syncFromSlider();
    });*/

    inputMax.addEventListener('change', ()=>{
    let val = valueFromFormatted(inputMax.value);

    // agar 5 Cr se zyada hai → slider ko max pe hi rakho
    if (val > MAX) {
        inputMax.value = formatIN(val);   // user ka value rakho
        updateHidden();                   // hidden me exact value jaye
        return;
    }
    // warna normal slider sync
    val = Math.max(MIN+STEP, val);
    val = Math.round(val/STEP)*STEP;
    rangeMax.value = val;
    inputMax.value = formatIN(val);
    syncFromSlider();
});


    inputMin.addEventListener('blur', ()=> inputMin.value = formatIN(valueFromFormatted(inputMin.value)));
    //inputMax.addEventListener('blur', ()=> inputMax.value = formatIN(valueFromFormatted(inputMax.value)));
inputMax.addEventListener('blur', ()=>{
    if (parseInt(rangeMax.value,10) === MAX) {
        inputMax.value = 'Any Range';
    } else {
        inputMax.value = formatIN(valueFromFormatted(inputMax.value));
    }
});
    // initialize
    syncFromSlider();

})();

</script>
<script>
$(document).ready(function () {
    const params = new URLSearchParams(window.location.search);
    if (params.get('openAlert') === '1') {
        $('#alertFormModal').modal('show');
        // Optional: URL clean karne ke liye
        window.history.replaceState({}, document.title, window.location.pathname);
    }

});
</script>

</body>

</html>