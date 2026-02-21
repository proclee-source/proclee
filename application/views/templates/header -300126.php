<?php
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");

// Load SEO config file
$seo = include(APPPATH . 'config/seo.php');

// Normalize current URL without parameters
$currentPath = strtok(str_replace(base_url(), '/', current_url()), '?');
$currentPath = rtrim($currentPath, '/');

// Home route handling
if ($currentPath === '' || $currentPath === '/') {
    $currentPath = '/';
}

// Assign SEO values (fallback safe)
$metaTitle = $seo[$currentPath]['title'] ?? "Proclee";
$metaDesc  = $seo[$currentPath]['description'] ?? "Proclee – property verification and legal checks in India.";

// Generate clean canonical URL
$canonical = base_url(ltrim($currentPath, '/'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?= $metaDesc ?>">
  <link rel="canonical" href="<?= $canonical ?>">
  <title><?= $metaTitle ?></title>
  <link rel="stylesheet" href="<?php echo base_url('assets-new/css/style.css'); ?>">

    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7138360512588998"
        crossorigin="anonymous"></script>
    <!-- CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url() ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/css/lightslider.css">
    <link rel="icon" href="<?= base_url() ?>/assets/images/favicon.ico" type="image/x-icon">
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-SH901GR4VN"></script>
    <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-SH901GR4VN');
    </script>
</head>
<body>
<!---menu--->

  <section class="top_header">
        <div class="container" style="max-width: 1450px;">
            <div class="row">
                <div class="align-items-center col-lg-2 col-4 d-flex">
                    <div class="logo">
                        <?php $rw = getablerow("tbl_webconfig", array("id" => 1));
                    $logo2 = base_url() . "allimgs/home_images/banner/" . $rw->logo; ?>
                        <a href="<?= base_url() ?>">
                            <img src="<?= $logo2; ?>" class="img-fluid" title="Proclee Logo" width="145px">
                        </a>
                    </div>
                </div>


                <div class="align-items-center col-8 d-lg-none d-flex justify-content-end">
                    <button class="navbar-toggler" type="button" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
                <div class="align-items-center col-lg-10 col-12 d-flex">
                    <nav class="navbar navbar-expand-lg w-100 d-lg-block">
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav">
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" id="navbarDropdown" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa-brands fa-servicestack me-2"></i> Services
                                    </a>
                                    <ul class="dropdown-menu" id="mega_menu" aria-labelledby="navbarDropdown">

                                        <div class="row">
                                            <div class="col-lg-3 border-end" style="width: 40%;">
                                                <h4 class="mb-4">
                                                    <a class="header_heading" href="<?= base_url('legal') ?>">Property
                                                        Verification Services</a>
                                                </h4>
                                                <ul class="forboder">
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="<?= base_url('verify-public-notices-in-newspapers') ?>">
                                                            <i class="fa-solid fa-newspaper me-2"></i>Public
                                                            Notices in Newspapers
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="<?= base_url('legal/auction-notices') ?>">
                                                            <i class="fa-solid fa-hammer me-2"></i>Archived Property Auction Notices
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="<?= base_url('legal/property-court-cases') ?>">
                                                            <i class="fa-solid fa-balance-scale me-2"></i> Property
                                                            Court Cases
                                                        </a>

                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="<?= base_url('legal/rera-approved-projects') ?>">
                                                            <i class="fa-solid fa-check-circle me-2"></i>RERA
                                                            Property-wise Verification
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="<?= base_url('legal/rera-litigation') ?>">
                                                            <i class="fa-solid fa-gavel me-2"></i> RERA
                                                            Litigation Projects Details
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="<?= base_url('legal/tncp-approved-projects') ?>">
                                                            <i class="fa-solid fa-stamp me-2"></i> T&CP Property-wise
                                                            Verification

                                                        </a>
                                                    </li>


                                                    <li>
                                                        <a class="dropdown-item"
                                                            href="<?= base_url('welcome/property-attached-by-govt') ?>">
                                                            <i class="fa-solid fa-building me-2"></i> Property Attached
                                                            by Govt
                                                        </a>
                                                    </li>

                                                    <!-- <li>-->
                                                    <!--    <a class="dropdown-item"-->
                                                    <!--        href="<?= base_url('property-registration-verification') ?>">-->
                                                    <!--        <i class="fa-solid fa-building me-2"></i>Property Title Check-->
                                                    <!--    </a>-->
                                                    <!--</li>-->
                                                </ul>
                                            </div>

                                            <div class="col-lg-3 border-end" style="width: 33.3%;">
                                                <div class="forboder">
                                                    <h4 class="mb-2" style="margin-bottom: 1.5rem !important;">
                                                        <span style="pointer-events: none; cursor: default;"
                                                            class="header_heading">
                                                            Property Consultants & Advisor
                                                        </span>
                                                    </h4>
                                                    <ul>
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="<?= base_url('legal/loan-consultant') ?>">
                                                                <i class="fa-solid fa-money-check-alt me-2"></i> List Of
                                                                Loan Consultants

                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="<?= base_url('legal/advocate') ?>">
                                                                <i class="fa-solid fa-user-tie me-2"></i> List Of
                                                                Advocates
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="<?= base_url('legal/real-estate') ?>"
                                                                style="display:flex; align-items:center; white-space:nowrap;">
                                                                <i class="fa-solid fa-home me-2"></i> List Of Real
                                                                Estate Realtors/Brokers
                                                            </a>

                                                        </li>
                                                    </ul>

                                                    <h4 class="mt-2 mb-2">
                                                        <span style="pointer-events: none; cursor: default;"
                                                            class="header_heading">
                                                            Property Acts, Rules and Ready Templates
                                                        </span>
                                                    </h4>
                                                    <ul>
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="<?= base_url('legal/act-laws') ?>">
                                                                <i class="fa-solid fa-file-contract me-2"></i> Property
                                                                Acts & By-Laws Library

                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="<?= base_url('legal/legalformat') ?>">
                                                                <i class="fa-solid fa-file-alt me-2"></i> Ready-to-Use
                                                                Legal Formats
                                                            </a>
                                                        </li>
                                                        <!-- <li>
                                                          <a class="dropdown-item" href="<?= base_url('project-master-files') ?>">

                                                                <i class="fa-solid fa-folder-open me-2"></i> Project
                                                                Master Files
                                                            </a>
                                                        </li> -->
                                                    </ul>
                                                </div>
                                            </div>

                                            <div class="col-lg-3 " style="width: 26%;">
                                                <div class="forboder">

                                                    <h4 class="mb-2" style="margin-bottom: 1.5rem !important;">
                                                        <span
                                                            style="pointer-events: none; cursor: default; white-space: nowrap; margin-right: 10px;"
                                                            class="header_heading">
                                                            Direct Panel For Bank/NBFC
                                                        </span>
                                                    </h4>
                                                    <ul>
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="<?= base_url('BankAuctionController/index') ?>">
                                                                <i class="fa-solid fa-upload me-2"></i> Upload Live
                                                                Auction
                                                            </a>
                                                        </li>
                                                        <li class="live-auction-gap" style="margin-top: 50px;">
                                                            <a class="dropdown-item live-auction-link"
                                                                href="<?= base_url('welcome/live_auctions') ?>"
                                                                style="padding: 13px 0px; border-bottom: 1px solid #9e9e9e2b;">
                                                                <button class="button button-item"
                                                                    style="width: 70%; height: 2rem; font-size: 0.9rem; padding: 0; margin: 0 auto; display: block;">
                                                                    <span class="button-bg">
                                                                        <span class="button-bg-layers">
                                                                            <span
                                                                                class="button-bg-layer button-bg-layer-1 -purple"></span>
                                                                            <span
                                                                                class="button-bg-layer button-bg-layer-2 -turquoise"></span>
                                                                            <span
                                                                                class="button-bg-layer button-bg-layer-3 -yellow"></span>
                                                                        </span>
                                                                    </span>
                                                                    <span class="button-inner">
                                                                        <span class="button-inner-static">Live Property
                                                                            Auctions</span>
                                                                        <span class="button-inner-hover">Live Property
                                                                            Auctions</span>
                                                                    </span>
                                                                </button>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>

                                            </div>
                                        </div>
                                    </ul>

                                </li>
                            </ul>
                            <ul class="navbar-nav info-pages">
                                <li class="nav-item dropdown">
                                    <!--<a class="nav-link dropdown-toggle" href="<?= base_url('title-check') ?>">-->
                                    <!--    Title Verify-->
                                    <!--</a>-->
                                    <ul class="dropdown-menu" id="about_menu" aria-labelledby="navbarDropdown"
                                        style="min-width: 300px;">
                                        <li>
                                            <a class="dropdown-item" href="javascript:void(0)"
                                                onclick="selectDeedType('Conveyance')">
                                                <i class="fa-solid fa-info-circle me-2"></i> Sale Deed (Conveyance)
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="javascript:void(0)"
                                                onclick="selectDeedType('Lease Deed')">
                                                <i class="fa-solid fa-gavel me-2"></i>Regt. Lease Deed
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="javascript:void(0)"
                                                onclick="selectDeedType('Mortgage')">
                                                <i class="fa-solid fa-briefcase me-2"></i>Regt. Mortgage Deed
                                            </a>
                                        </li>
                                    </ul>
                                </li>

                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa-solid fa-bars me-2"></i> Menu
                                    </a>
                                    <ul class="dropdown-menu" id="about_menu" aria-labelledby="navbarDropdown"
                                        style="min-width: 300px;">

                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('about-us') ?>">
                                                <i class="fa-solid fa-info-circle me-2"></i> About Us
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('legal') ?>">
                                                <i class="fa-solid fa-gavel me-2"></i> Legal Services
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('career') ?>">
                                                <i class="fa-solid fa-briefcase me-2"></i> Career
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('blog') ?>">
                                                <i class="fa-solid fa-blog me-2"></i> Blogs
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('faq') ?>">
                                                <i class="fa-solid fa-question-circle me-2"></i> FAQ's
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('feedback-form') ?>">
                                                <i class="fa-solid fa-comment-dots me-2"></i> Feedback
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('contact-us') ?>">
                                                <i class="fa-solid fa-address-book me-2"></i> Contact Us
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('all-property-news') ?>">
                                                <i class="fa-solid fa-newspaper me-2"></i> Property News
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="<?= base_url('subscription') ?>">
                                        <i class="fa-solid fa-star me-2"></i> Subscriptions
                                    </a>
                                    <ul class="dropdown-menu" id="subscription_menu" aria-labelledby="navbarDropdown"
                                        style="min-width: 220px;">
                                        <li><a class="dropdown-item" href="<?= base_url('subscription') ?>"><i
                                                    class="fa-solid fa-tags me-2"></i> Property Verification Plans</a>
                                        </li>
                                        <li><a class="dropdown-item"
                                                href="<?= base_url('LiveAuctionSubscriptionController') ?>"><i
                                                    class="fa-solid fa-gavel me-2"></i> Live Auction Plans</a></li>
                                    </ul>
                                </li>

                                <li class="nav-item">
                                    <?php if ($this->session->userdata('userLoginID')) { ?>
                                    <!-- Show active link if logged in -->
                                    <a class="nav-link" href="<?= base_url('instant-property-check') ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                            viewBox="0 0 24 24" class="me-2">
                                            <!-- House -->
                                            <path d="M3 11 L12 2 L21 11 V21 H14 V15 H10 V21 H3 V11 Z" fill="#0A475F" />
                                            <!-- Lightning Bolt -->
                                            <path d="M13 10 L10 16 H14 L11 21" stroke="#FFD700" stroke-width="2"
                                                fill="none" />
                                        </svg>
                                        Instant Property Check
                                    </a>
                                    <?php } else { ?>
                                    <!-- Redirect to login page if not logged in -->
                                    <a class="nav-link" href="<?= base_url('user-login') ?>">

                                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                            viewBox="0 0 24 24" class="me-2">
                                            <path d="M3 11 L12 2 L21 11 V21 H14 V15 H10 V21 H3 V11 Z" fill="#0A475F" />
                                            <path d="M13 10 L10 16 H14 L11 21" stroke="#FFD700" stroke-width="2"
                                                fill="none" />
                                        </svg>
                                        Instant Property Check
                                    </a>
                                    <?php } ?>
                                </li>




                                <?php if ($this->session->userdata('userLoginID')) { ?>
                                <a href="<?= base_url('certificates') ?>" class="btn join" style="
    width: 270px;
">
                                    <i class="fa-solid fa-scroll"></i> Complete Verification Report
                                </a>
                                <?php 
                $full_name = $this->session->userdata('userLoginName');
                $name_parts = explode(" ", $full_name);
                $first_name = count($name_parts) > 0 ? $name_parts[0] : 'Admin';
                ?>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#!" id="navbarDropdown" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fa-solid fa-user me-2"></i> <?php echo $first_name ?>
                                    </a>
                                    <ul class="dropdown-menu" id="user_menu" aria-labelledby="navbarDropdown"
                                        style="min-width: 300px;">

                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('subscription/profile') ?>">
                                                <i class="fa-solid fa-user-circle me-2"></i> <?php echo $first_name ?>'s
                                                Profile
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?= base_url('welcome/userlogout') ?>">
                                                <i class="fa-solid fa-sign-out-alt me-2"></i> Logout
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <?php } else { ?>
                                <a href="<?= base_url('certificates') ?>" class="btn join">
                                    <i class="fa-solid fa-file-certificate me-2"></i> Comprehensive Verification
                                </a>
                                <li class="nav-item dropdown">
                                    <a class="nav-link" id="login" href="<?= base_url('user-login') ?>">
                                        <i class="fa-solid fa-user me-2"></i> Login/Signup
                                    </a>
                                </li>
                                <?php } ?>
                            </ul>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </section>

 <script>
    function selectDeedType(deedType) {
        // Store the selected deed_type in sessionStorage
        sessionStorage.setItem('selectedDeedType', deedType);
        // Navigate to the property-registration-verification page
        window.location.href = '<?= base_url('property-registration-verification') ?>';
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Get the stored deed_type from sessionStorage
        const deedType = sessionStorage.getItem('selectedDeedType');

        // If deed_type is present, set the select element's value
        if (deedType) {
            const deedTypeSelect = document.getElementById('deed_type');
            if (deedTypeSelect) {
                deedTypeSelect.value = deedType;
            }
            // Optional: Clear sessionStorage to prevent persistence on manual navigation
            sessionStorage.removeItem('selectedDeedType');
        }
    });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const navbarCollapse = document.getElementById('navbarSupportedContent');
        const toggler = document.querySelector('.navbar-toggler');

        // Manual toggle for the button
        toggler.addEventListener('click', function() {
            const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
            if (bsCollapse) {
                bsCollapse.toggle();
            } else {
                new bootstrap.Collapse(navbarCollapse, {
                    toggle: true
                });
            }
        });

        // Close on outside click
        document.addEventListener('click', function(event) {
            if (!navbarCollapse.contains(event.target) && !toggler.contains(event.target)) {
                const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                if (bsCollapse && navbarCollapse.classList.contains('show')) {
                    bsCollapse.hide();
                }
            }
        });

        // Prevent navigation on dropdown toggle clicks in mobile view
        const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(event) {
                if (window.innerWidth <= 767) {
                    event.preventDefault();
                }
            });
        });
    });
    </script>

<?php /*if (current_url() == base_url()) { ?>
<style type="text/css">
section.top_header {
    padding: 10px 0px;
    background: transparent;
    position: absolute;
    left: 0;
    right: 0;
    width: 100%;
    z-index: 1;
}

@media (max-width: 480px) {
    section.top_header {
        position: static !important;
    }
}

p:empty {
    display: none !important;
}
</style>
<?php } else { ?>
<style type="text/css">
section.top_header {
    padding: 10px 0px;
}

section.top_header .container {
    border-bottom: 1px solid #0a475f26;
    padding-bottom: 10px;
}
</style>
<?php }*/ ?>

<?php 
$uri = uri_string();
if ($uri == "index-new" || $uri == "myciapp/index-new") { 
?>
<style>
/* ✅ ONLY index-new */
section.top_header{
    position:absolute !important;
    top:0;
    left:0;
    width:100%;
    z-index:99999;
    background: transparent !important;
}
/* ✅ banner height fix */
header.hero{
    height: 100vh !important;         /* ✅ full screen only */
    min-height: 520px;               /* ✅ small screen safe */
    margin: 0 !important;
    padding: 0 !important;
}
/* ✅ overlay top space for header */
.hero-overlay{
    padding-top: 110px !important;   /* desktop header height */
    display:flex;
    justify-content:center;
    align-items:flex-start;          /* ✅ buttons upar hi rahe */
    text-align:center;
}
/* ✅ buttons alignment fix */
.hero-content{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:15px;
    flex-wrap:wrap;
    position: relative;  /* ✅ add here */
    top: -72px;          /* ✅ add here */
}

/* ✅ buttons fixed size */
.hero-content .btn.primary1{
    min-width: 240px;
    padding: 14px 32px;
    border-radius: 35px;
}
/* ✅ Tablet */
@media(max-width:992px){
    header.hero{
        min-height: 480px;
        background-position: center;
    }
    .hero-overlay{
        padding-top: 95px !important;
    }
    .hero-content .btn.primary1{
        min-width: 200px;
        font-size: 15px;
        padding: 0px 10px;
    }
}
/* ✅ Mobile */
@media(max-width:576px){

    section.top_header{
        position: static !important;
        background: #fff !important;
    }

    header.hero{
        height: auto !important;
        min-height: 420px;
    }

    .hero-overlay{
        padding-top: 40px !important;
        align-items: flex-start !important;
        position: relative !important; /* ✅ add */
    }

    .hero-content{
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        align-items: center !important;
        gap: 3px !important;
        position: absolute !important;  /* ✅ important */
        top: 20px !important;           /* ✅ top position */
        left: 0 !important;
        right: 0 !important;
        margin-bottom: 20px !important; 
        padding: 0 10px !important;
        width: 100% !important;
        z-index: 999 !important;
    }

}

</style>
<?php } ?>



