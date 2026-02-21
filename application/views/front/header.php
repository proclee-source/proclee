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

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Dynamic Title + Description -->
    <title><?= $metaTitle ?></title>
    <meta name="description" content="<?= $metaDesc ?>">

    <!-- Canonical URL -->
    <link rel="canonical" href="<?= $canonical ?>">

    <!-- Robots -->
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">

    <!-- Ads -->
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7138360512588998"
        crossorigin="anonymous"></script>

    <!-- CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url() ?>assets/css/style.css">
    <link rel="stylesheet" href="<?= base_url() ?>assets/css/lightslider.css">

    <link rel="icon" href="<?= base_url() ?>/assets/images/favicon.ico" type="image/x-icon">

    <style>
    #login:hover {
        color: white;
        border-radius: 10px;
        margin-left: 10px;
        background-color: #0a475f;
    }

    #login {
        margin-left: 10px;
        border-radius: 10px;
    }
    </style>

</head>

<?php if (current_url() == base_url()) { ?>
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
<?php } ?>
<style>
.header_heading {
    color: #f99501 !important;
    text-decoration: underline !important;
}

button {
    all: unset;
}

section.top_header a.dropdown-item {
    font-size: 14px;
    color: #0a475f;
    font-family: inherit;
    font-weight: 600;
    letter-spacing: 0.3px;
    padding: 13px 0px;
    border-bottom: 1px solid #9e9e9e2b;
    box-sizing: border-box;
    white-space: normal;
}

.button {
    position: relative;
    display: inline-flex;
    height: 2.5rem;
    align-items: center;
    border-radius: 9999px;
    padding-left: 2rem;
    padding-right: 2rem;
    font-family: Segoe UI;
    font-size: 0.9rem;
    font-weight: 640;
    color: #fafaf6;
    letter-spacing: -0.06em;
}

.button-item {
    background-color: transparent;
    color: #1d1d1f;
}

.button-item .button-bg {
    border-color: rgba(255, 208, 116);
    background-color: rgba(255, 208, 116);
}

.button-inner,
.button-inner-hover,
.button-inner-static {
    pointer-events: none;
    display: block;
}

.button-inner {
    position: relative;
}

.button-inner-hover {
    position: absolute;
    top: 0;
    left: 0;
    opacity: 0;
    transform: translateY(70%);
}

.button-inner-static,
.button-inner-hover {
    text-align: center;
    line-height: 2rem;
}

.button-bg {
    overflow: hidden;
    border-radius: 2rem;
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    transform: scale(1);
    transition: transform 1.8s cubic-bezier(0.19, 1, 0.22, 1);
}

.button-bg,
.button-bg-layer,
.button-bg-layers {
    display: block;
}

.button-bg-layers {
    position: absolute;
    left: 50%;
    transform: translate(-50%);
    top: -60%;
    aspect-ratio: 1 / 1;
    width: max(200%, 10rem);
}

.button-bg-layer {
    border-radius: 9999px;
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    transform: scale(0);
}

.button-bg-layer.-purple {
    background-color: rgba(163, 116, 255);
}

.button-bg-layer.-turquoise {
    background-color: rgba(23, 241, 209);
}

.button-bg-layer.-yellow {
    --tw-bg-opacity: 1;
    background-color: rgba(255, 208, 116, var(--tw-bg-opacity));
}

.button:hover .button-inner-static {
    opacity: 0;
    transform: translateY(-70%);
    transition:
        transform 1.4s cubic-bezier(0.19, 1, 0.22, 1),
        opacity 0.3s linear;
}

.button:hover .button-inner-hover {
    opacity: 1;
    transform: translateY(0);
    transition:
        transform 1.4s cubic-bezier(0.19, 1, 0.22, 1),
        opacity 1.4s cubic-bezier(0.19, 1, 0.22, 1);
}

.button:hover .button-bg-layer {
    transition:
        transform 1.3s cubic-bezier(0.19, 1, 0.22, 1),
        opacity 0.3s linear;
}

.button:hover .button-bg-layer-1 {
    transform: scale(1);
}

.button:hover .button-bg-layer-2 {
    transition-delay: 0.1s;
    transform: scale(1);
}

.button:hover .button-bg-layer-3 {
    transition-delay: 0.2s;
    transform: scale(1);
}

@keyframes button-layer-pulse {

    0%,
    100% {
        transform: scale(0);
        opacity: 1;
    }

    50% {
        transform: scale(1);
        opacity: 0.6;
    }
}

.button .button-bg-layer {
    animation: button-layer-pulse 3s infinite ease-in-out;
}

/* Optionally stagger layers for nicer effect */
.button .button-bg-layer-2 {
    animation-delay: 0.3s;
}

.button .button-bg-layer-3 {
    animation-delay: 0.6s;
}

/* Change colors of layers to red variants */
.button-bg-layer.-purple {
    background-color: rgba(255, 100, 100);
    /* light red */
}

.button-bg-layer.-turquoise {
    background-color: rgba(200, 50, 50);
    /* medium red */
}

.button-bg-layer.-yellow {
    background-color: rgba(150, 0, 0);
    /* dark red */
}

/* On hover, text becomes black */
.button:hover {
    color: black;
}

.live-auction-link::after {
    display: none !important;
}

.button.button-item:hover .button-inner-static {
    opacity: 1;
    transform: none;
}

.button.button-item:hover .button-inner-hover {
    opacity: 0;
}

/* NEW NAV BAR CSS BG IMAGE ETC. */
#user_menu::before {
    content: '';
    position: absolute;
    z-index: -1;
    width: 100%;
    height: 100%;
    background-image: url('<?= base_url('Uploads/nav.jpg') ?>');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0.09;
}

#user_menu li a.dropdown-item {
    position: relative;
    transition: background-color 0.3s ease, color 0.3s ease;
    color: #333;
    padding: 8px 12px;
    border-radius: 4px;
}

#user_menu li a.dropdown-item:hover {
    background-color: #d6d6d6ff;
    color: #1a3e8c;
    margin-left: 0px;
}

/* Optional: gentle underline animation */
#user_menu li a.dropdown-item::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    margin-left: 0px;
    height: 2px;
    width: 0%;
    background-color: #373490ff;
    transition: width 0.3s ease;
}

#user_menu li a.dropdown-item:hover::after {
    width: 100%;
}

#user_menu li a.dropdown-item {
    font-size: 17px;
}

#user_menu li a.dropdown-item i {
    color: #0a475f;
    font-size: 20px;
    margin-right: 8px;
}

#mega_menu::before {
    content: '';
    position: absolute;
    z-index: -1;
    width: 100%;
    height: 100%;
    background-image: url('<?= base_url('uploads/nav.jpg') ?>');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0.09;
}

#mega_menu li a.dropdown-item {
    position: relative;
    transition: background-color 0.3s ease, color 0.3s ease;
    color: #333;
    padding: 8px 12px;
    border-radius: 4px;
    
}

#mega_menu li a.dropdown-item:hover {
    background-color: #d6d6d6ff;
    color: #1a3e8c;
    margin-left: 0px;
}

/* Optional: gentle underline animation */
#mega_menu li a.dropdown-item::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    margin-left: 0px;
    height: 2px;
    width: 0%;
    background-color: #373490ff;

    transition: width 0.3s ease;
}

#mega_menu li a.dropdown-item:hover::after {
    width: 100%;
}

#mega_menu li a.dropdown-item {
    font-size: 17px;
}

#mega_menu li a.dropdown-item i {
    color: #0a475f;
    font-size: 20px;
    margin-right: 8px;
}

#simple_menu::before {
    content: '';
    position: absolute;
    z-index: -1;
    width: 100%;
    height: 100%;
    background-image: url('<?= base_url('Uploads/nav.jpg') ?>');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0.09;
}

#simple_menu li a.dropdown-item {
    position: relative;
    transition: background-color 0.3s ease, color 0.3s ease;
    color: #333;
    padding: 8px 12px;
    border-radius: 4px;
}

#simple_menu li a.dropdown-item:hover {
    background-color: #d6d6d6ff;
    color: #1a3e8c;
    margin-left: 0px;
}

/* Optional: gentle underline animation */
#simple_menu li a.dropdown-item::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    margin-left: 0px;
    height: 2px;
    width: 0%;
    background-color: #373490ff;
    transition: width 0.3s ease;
}

#simple_menu li a.dropdown-item:hover::after {
    width: 100%;
}

#simple_menu li a.dropdown-item {
    font-size: 17px;
}

#simple_menu li a.dropdown-item i {
    color: #0a475f;
    font-size: 20px;
    margin-right: 8px;
}

#about_menu::before {
    content: '';
    position: absolute;
    z-index: -1;
    width: 100%;
    height: 100%;
    background-image: url('<?= base_url('Uploads/nav.jpg') ?>');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0.09;
}

#about_menu li a.dropdown-item {
    position: relative;
    transition: background-color 0.3s ease, color 0.3s ease;
    color: #333;
    padding: 8px 12px;
    border-radius: 4px;
}

#about_menu li a.dropdown-item:hover {
    background-color: #d6d6d6ff;
    color: #1a3e8c;
    margin-left: 0px;
}

/* Optional: gentle underline animation */
#about_menu li a.dropdown-item::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    margin-left: 0px;
    height: 2px;
    width: 0%;
    background-color: #373490ff;
    transition: width 0.3s ease;
}

#about_menu li a.dropdown-item:hover::after {
    width: 100%;
}

#about_menu li a.dropdown-item {
    font-size: 17px;
}

#about_menu li a.dropdown-item i {
    color: #0a475f;
    font-size: 20px;
    margin-right: 8px;
}

#cities_menu::before {
    content: '';
    position: absolute;
    z-index: -1;
    width: 100%;
    height: 100%;
    background-image: url('<?= base_url('Uploads/nav.jpg') ?>');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0.09;
}

#cities_menu li a.dropdown-item {
    position: relative;
    transition: background-color 0.3s ease, color 0.3s ease;
    color: #333;
    padding: 8px 12px;
    border-radius: 4px;
}

#cities_menu li a.dropdown-item:hover {
    background-color: #d6d6d6ff;
    color: #1a3e8c;
    margin-left: 0px;
}

/* Optional: gentle underline animation */
#cities_menu li a.dropdown-item::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    margin-left: 0px;
    height: 2px;
    width: 0%;
    background-color: #373490ff;
    transition: width 0.3s ease;
}

#cities_menu li a.dropdown-item:hover::after {
    width: 100%;
}

#cities_menu li a.dropdown-item {
    font-size: 17px;
}

#subscription_menu::before {
    content: '';
    position: absolute;
    z-index: -1;
    width: 100%;
    height: 100%;
    background-image: url('<?= base_url('Uploads/nav.jpg') ?>');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0.09;
}

#subscription_menu li a.dropdown-item {
    position: relative;
    transition: background-color 0.3s ease, color 0.3s ease;
    color: #333;
    padding: 8px 12px;
    border-radius: 4px;
}

#subscription_menu li a.dropdown-item:hover {
    background-color: #d6d6d6ff;
    color: #1a3e8c;
    margin-left: -33px;
}

/* Optional: gentle underline animation */
#subscription_menu li a.dropdown-item::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: -33px;
    margin-left: 0px;
    height: 2px;
    width: 0%;
    background-color: #373490ff;
    transition: width 0.3s ease;
}

#subscription_menu li a.dropdown-item:hover::after {
    width: 100%;
}

#subscription_menu li a.dropdown-item {
    font-size: 17px;
}

#subscription_menu li a.dropdown-item i {
    color: #0a475f;
    font-size: 17px;
    margin-right: 8px;
}

/* Global overflow prevention */
html,
body {
    overflow-x: hidden;
    box-sizing: border-box;
}

*,
*::before,
*::after {
    box-sizing: inherit;
}

/* Tablet responsiveness for screens 768px to 1024px (iPads, Surface Duo unfolded, Next Hubs) */
@media (min-width: 768px) and (max-width: 1024px) {

    /* Adjust logo size for tablets */
    .logo img {
        width: 120px !important;
    }

    /* Adjust top header padding */
    section.top_header {
        padding: 8px 0px;
    }

    /* Adjust container max-width for tablets */
    section.top_header .container {
        max-width: 100% !important;
        padding-left: 20px;
        padding-right: 20px;
    }

    /* Navbar nav items font size */
    .navbar-nav .nav-link {
        font-size: 15px;
        padding: 10px 15px;
    }

    /* Dropdown menus responsive width on tablets */
    .dropdown-menu {
        min-width: 250px !important;
        width: auto !important;
        max-width: 90vw !important;
        position: absolute !important;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
        border: 1px solid rgba(0, 0, 0, 0.15) !important;
    }

    /* Mega menu adjustments for tablets */
    #mega_menu {
        width: 95% !important;
        margin: 0 auto !important;
        max-width: 90vw !important;
    }

    #mega_menu .row {
        flex-direction: row;
    }

    #mega_menu .col-lg-3 {
        width: 25% !important;
        border-end: 1px solid #ddd !important;
        border-bottom: none !important;
        padding-bottom: 0;
        margin-bottom: 0;
    }

    #mega_menu .col-lg-3:last-child {
        border-end: none !important;
    }

    /* Adjust mega menu headings */
    #mega_menu h4 {
        font-size: 18px;
        margin-bottom: 15px;
    }

    /* Dropdown items font size */
    .dropdown-item {
        font-size: 15px !important;
        padding: 12px 18px !important;
    }

    .dropdown-item i {
        font-size: 18px !important;
    }

    /* Button in mega menu */
    .button {
        width: 80% !important;
        height: 2.2rem !important;
        font-size: 0.9rem !important;
        padding-left: 1.5rem !important;
        padding-right: 1.5rem !important;
        margin: 0 auto !important;
        display: block !important;
    }

    /* User menu and other dropdowns */
    #user_menu,
    #about_menu,
    #simple_menu,
    #cities_menu {
        min-width: 250px !important;
        max-width: 90vw !important;
    }

    /* Join button adjustments */
    .btn.join {
        width: auto !important;
        margin-bottom: 0;
        font-size: 15px;
        padding: 8px 16px;
    }

    /* Prevent horizontal scroll in header */
    section.top_header {
        overflow-x: hidden;
    }

    .navbar {
        overflow-x: hidden;
    }

    .dropdown-menu {
        overflow-x: hidden;
        left: auto !important;
        right: 0 !important;
    }
}

/* Large tablet responsiveness for screens 1024px to 1200px (Surface Duo unfolded, large tablets) */
@media (min-width: 1024px) and (max-width: 1200px) {

    /* Adjust logo size for large tablets */
    .logo img {
        width: 130px !important;
    }

    /* Adjust top header padding */
    section.top_header {
        padding: 10px 0px;
    }

    /* Adjust container max-width for large tablets */
    section.top_header .container {
        max-width: 1400px !important;
        padding-left: 25px;
        padding-right: 25px;
    }

    /* Navbar nav items font size */
    .navbar-nav .nav-link {
        font-size: 16px;
        padding: 12px 18px;
    }

    /* Dropdown menus responsive width on large tablets */
    .dropdown-menu {
        min-width: 280px !important;
        width: auto !important;
        max-width: 95vw !important;
    }

    /* Mega menu adjustments for large tablets */
    #mega_menu {
        width: 100% !important;
        margin: 0 !important;
        max-width: 95vw !important;
    }

    #mega_menu .col-lg-3 {
        width: 25% !important;
    }

    /* Adjust mega menu headings */
    #mega_menu h4 {
        font-size: 20px;
        margin-bottom: 20px;
    }

    /* Dropdown items font size */
    .dropdown-item {
        font-size: 16px !important;
        padding: 14px 20px !important;
    }

    .dropdown-item i {
        font-size: 20px !important;
    }

    /* Button in mega menu */
    .button {
        width: 85% !important;
        height: 2.5rem !important;
        font-size: 1rem !important;
        padding-left: 2rem !important;
        padding-right: 2rem !important;
    }

    /* User menu and other dropdowns */
    #user_menu,
    #about_menu,
    #simple_menu,
    #cities_menu {
        min-width: 280px !important;
        max-width: 95vw !important;
    }

    /* Join button adjustments */
    .btn.join {
        width: auto !important;
        font-size: 16px;
        padding: 10px 20px;
    }

    /* Prevent horizontal scroll in header */
    section.top_header {
        overflow-x: hidden;
    }

    .navbar {
        overflow-x: hidden;
    }

    .dropdown-menu {
        overflow-x: hidden;
    }
}

/* Mobile responsiveness for screens below 768px */
@media (max-width: 767px) {

    /* Prevent layout shift from scrollbar */
    html {
        overflow-y: scroll;
    }

    /* Adjust logo size */
    .logo img {
        width: 100px !important;
    }

    /* Adjust top header padding */
    section.top_header {
        padding: 5px 0px;
    }

    /* Adjust container max-width for mobile */
    section.top_header .container {
        max-width: 100% !important;
        padding-left: 15px;
        padding-right: 15px;
    }

    /* Navbar nav items font size */
    .navbar-nav .nav-link {
        font-size: 14px;
        padding: 8px 12px;
    }

    /* Smooth transition for navbar collapse to prevent fluctuation */
    .navbar-collapse {
        transition: all 0.3s ease-in-out;
    }

    /* Dropdown menus full width on mobile */
    .dropdown-menu {
        min-width: 100% !important;
        width: 100% !important;
        position: static !important;
        float: none !important;
        box-shadow: none !important;
        border: 1px solid #ddd !important;
        margin-top: 0 !important;
        background-color: #fff !important;
        z-index: 1050;
    }

    /* Mega menu adjustments */
    #mega_menu {
        width: 90% !important;
        margin: 0 auto !important;
    }

    #mega_menu .row {
        flex-direction: column;
    }

    #mega_menu .col-lg-3 {
        width: 100% !important;
        border-end: none !important;
        border-bottom: 1px solid #ddd;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }

    #mega_menu .col-lg-3:last-child {
        border-bottom: none;
    }

    /* Adjust mega menu headings */
    #mega_menu h4 {
        font-size: 16px;
        margin-bottom: 10px;
    }

    /* Dropdown items font size */
    .dropdown-item {
        font-size: 14px !important;
        padding: 10px 15px !important;
    }

    .dropdown-item i {
        font-size: 16px !important;
    }

    /* Button in mega menu */
    .button {
        width: 70% !important;
        height: 2rem !important;
        font-size: 0.8rem !important;
        padding-left: 1rem !important;
        padding-right: 1rem !important;
        margin: 0 auto !important;
        display: block !important;
    }

    /* User menu and other dropdowns */
    #user_menu,
    #about_menu,
    #simple_menu,
    #cities_menu {
        min-width: 100% !important;
    }

    /* Join button adjustments */
    .btn.join {
        width: 100% !important;
        margin-bottom: 10px;
        font-size: 14px;
    }

    /* Nav alignment */
    .navbar-nav {
        flex-direction: column;
        align-items: stretch;
    }

    .navbar-nav .nav-item {
        width: 100%;
    }

    /* Ensure no horizontal scroll */
    body {
        overflow-x: hidden;
    }

    /* Prevent horizontal scroll in header */
    section.top_header {
        overflow-x: hidden;
    }

    .navbar {
        overflow-x: hidden;
    }

    .dropdown-menu {
        overflow-x: hidden;
        max-width: 100vw;
        left: 0;
        right: 0;
    }

    /* Adjust toggle button */
    .navbar-toggler {
        border: none;
        padding: 5px;
        position: fixed;
        top: 10px;
        right: 10px;
        z-index: 1052;
        /* Ensure visible over collapse */
    }

    .navbar-toggler i {
        font-size: 20px;
        transition: all 0.3s ease;
    }
}

/* Desktop view adjustments for live auction button */
@media (min-width: 768px) {
    .live-auction-gap {
        margin-top: 180px !important;
    }

    .button.button-item {
        width: 85% !important;
    }
}

/* Consistent alignment for dropdown items and nav links */
.dropdown-item,
.nav-link {
    display: flex !important;
    align-items: center !important;
}

.dropdown-item i,
.nav-link i {
    width: 24px !important;
    text-align: center !important;
    margin-right: 8px !important;
}


.header_heading {
    color: #0a475f !important;
    /* Dark teal text */
    font-weight: 800 !important;
    /* Extra bold for strong visibility */
    background: #cef3ffff !important;
    /* Soft light teal background */
    padding: 6px 10px !important;
    /* Clean spacing */
    border-radius: 6px !important;
    /* Smooth rounded edges */
    text-decoration: none !important;
    /* Remove underline */
    display: inline-block;
    /* Keeps background tidy */
}

/* Reduce padding inside mega menu */
#mega_menu {
    padding: 15px 20px !important;
}

/* Reduce spacing between headings and items */
#mega_menu h4 {
    margin-bottom: 10px !important;
    margin-top: 5px !important;
}

/* Make list items tighter */
#mega_menu .dropdown-item {
    padding: 8px 12px !important;
    font-size: 15px !important;
}

/* Reduce vertical spacing inside columns */
#mega_menu .col-lg-3 {
    padding: 10px 15px !important;
}

/* Hidden by default */
#mega_menu {
    opacity: 0;
    transform: translateY(10px);
    transition:
        opacity 0.25s ease-out,
        transform 0.25s ease-out;
}

/* Animation on open */
.nav-item.dropdown:hover #mega_menu,
.nav-item.dropdown.show #mega_menu {
    opacity: 1;
    transform: translateY(0px);
}



/* #mega_menu h4 {
    margin-bottom: 12px !important;
    margin-top: 8px !important;
    border-bottom: 2px solid #e6e6e6;
    padding-bottom: 4px;
} */
</style>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-SH901GR4VN"></script>
<script>
window.dataLayer = window.dataLayer || [];

function gtag() {
    dataLayer.push(arguments);
}
gtag('js', new Date());

gtag('config', 'G-SH901GR4VN');
</script>

<body>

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
</body>

</html>