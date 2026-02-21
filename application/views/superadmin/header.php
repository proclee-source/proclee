<!doctype html>
<html lang="en">
<?php
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");
?>
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>

    <meta charset="utf-8" />
    <title>Dashboard | Proclee - Admin & Dashboard </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Themesbrand" name="author" />

    <!-- App favicon -->
    <!--<link rel="shortcut icon" type="image/x-icon" href="/assets/images/favicon.ico">-->

    <link rel="icon" type="image/x-icon" href="<?= base_url() ?>/assets/images/favicon.ico">
    <!-- Bootstrap Css -->
    <link href="<?= base_url() ?>new_assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet"
        type="text/css" />
    <!-- Icons Css -->
    <link href="<?= base_url() ?>new_assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?= base_url() ?>new_assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />

</head>

<body>
    <!-- Begin page -->
    <div id="layout-wrapper">

        <header id="page-topbar">
            <div class="navbar-header">
                <div class="d-flex">
                    <!-- LOGO -->
                    <div class="navbar-brand-box">
                        <?php
					$rw=getablerow("tbl_webconfig",array("id"=>1));
					$logo=base_url()."allimgs/home_images/banner/".$rw->logo ;
					//cloudinary_url($rw->logo);
					?>
                        <a href="<?= admin_url() ?>" class="logo logo-dark">

                            <span class="logo-sm">
                                <img src="<?= $logo ?>" alt="" height="22">
                            </span>
                            <span class="logo-lg">
                                <img src="<?= $logo ?>" alt="" height="20">
                            </span>
                        </a>

                        <a href="<?= admin_url() ?>" class="logo logo-light">
                            <span class="logo-sm">
                                <!--<img src="<?= $logo ?>" alt="" height="22">-->
                            </span>
                            <span class="logo-lg">
                                <!--<img src="<?= $logo ?>" alt="" height="20">-->
                            </span>
                        </a>
                    </div>

                    <button type="button"
                        class="btn btn-sm px-3 font-size-16 header-item waves-effect vertical-menu-btn">
                        <i class="fa fa-fw fa-bars"></i>
                    </button>
                </div>

                <div class="d-flex">

                    <div class="dropdown d-inline-block d-lg-none ms-2">
                        <button type="button" class="btn header-item noti-icon waves-effect"
                            id="page-header-search-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                            <i class="uil-search"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                            aria-labelledby="page-header-search-dropdown">

                            <form class="p-3">
                                <div class="form-group m-0">
                                    <div class="input-group">
                                        <input type="text" class="form-control" placeholder="Search..."
                                            aria-label="Recipient's username">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="submit"><i
                                                    class="mdi mdi-magnify"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="dropdown d-none d-lg-inline-block ms-1">
                        <a href="<?= base_url() ?>" target="_blank"
                            class="btn header-item noti-icon waves-effect d-flex">
                            <i class="uil-globe d-flex align-items-center"></i>
                        </a>
                    </div>

                    <div class="dropdown d-none d-lg-inline-block ms-1">
                        <button type="button" class="btn header-item noti-icon waves-effect"
                            data-bs-toggle="fullscreen">
                            <i class="uil-minus-path"></i>
                        </button>
                    </div>
                    <?php
    $total_review_count = 0; 
    
    $stock_count = 0;
    $review_count = 0;
    $new_customer_count = 0;

    if  ($stock_count > 0){
        $total_review_count += 1;
    }
    if ($review_count > 0) {
        $total_review_count += 1;
    }
    if ($new_customer_count > 0) {
        $total_review_count += 1;
    }

    ?>
                    <div class="dropdown d-inline-block">
                        <button type="button" class="btn header-item noti-icon waves-effect"
                            id="page-header-notifications-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                            <i class="uil-bell"></i>
                            <span class="badge bg-danger rounded-pill"><?= $total_review_count; ?></span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                            aria-labelledby="page-header-notifications-dropdown">
                            <div class="p-3">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h5 class="m-0 font-size-16"> Notifications </h5>
                                    </div>
                                    <!--<div class="col-auto">
                                <a href="#!" class="small"> Mark all as read</a>
                            </div>-->
                                </div>
                            </div>
                            <div data-simplebar style="max-height: 230px;">
                                <a href="<?php echo base_url();?>superadmin/inventory"
                                    class="text-reset notification-item">
                                    <div class="d-flex align-items-start">
                                        <div class="avatar-xs me-3">
                                            <span class="avatar-title bg-primary rounded-circle font-size-16">
                                                <i class="uil-shopping-basket"></i>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <h6 class="mt-0 mb-1">Low Stock <span
                                                    class="badge bg-danger rounded-pill"><?php echo $stock_count;  ?></span>
                                            </h6>
                                            <div class="font-size-12 text-muted">
                                                <!--<p class="mb-1">If several languages coalesce the grammar</p>
                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 3 min ago</p>-->
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                <a href="<?php echo base_url();?>superadmin/allreview/0"
                                    class="text-reset notification-item">
                                    <div class="d-flex align-items-start">
                                        <div class="avatar-xs me-3">
                                            <span class="avatar-title bg-primary rounded-circle font-size-16">
                                                <i class="uil-comment-dots"></i>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <h6 class="mt-0 mb-1">Pending Reviews <span
                                                    class="badge bg-danger rounded-pill"><?php echo $review_count; ?></span>
                                            </h6>
                                            <div class="font-size-12 text-muted">
                                                <!--<p class="mb-1">It will seem like simplified English.</p>
                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 1 hours ago</p>-->
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                <a href="<?php echo base_url();?>superadmin/customer"
                                    class="text-reset notification-item">
                                    <div class="d-flex align-items-start">
                                        <div class="avatar-xs me-3">
                                            <span class="avatar-title bg-success rounded-circle font-size-16">
                                                <i class="uil-user"></i>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <h6 class="mt-0 mb-1">New Customers <span
                                                    class="badge bg-danger rounded-pill"><?php echo $new_customer_count; ?></span>
                                            </h6>
                                            <div class="font-size-12 text-muted">
                                                <!--<p class="mb-1">If several languages coalesce the grammar</p>
                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 3 min ago</p>-->
                                            </div>
                                        </div>
                                    </div>
                                </a>


                            </div>
                            <!--<div class="p-2 border-top d-grid">
                        <a class="btn btn-sm btn-link font-size-14 text-center" href="javascript:void(0)">
                            <i class="uil-arrow-circle-right me-1"></i> View More..                        </a>
                    </div>-->
                        </div>
                    </div>

                    <div class="dropdown d-inline-block">
                        <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <?php
					$cus_details=getallcondition('tbl_superadmin',array("id"=>$this->session->userdata('superid')));
					?>
                            <?= cl_image_tag($cus_details[0]->profilepic, array("class"=>'rounded-circle header-profile-user')); ?>
                            <!--<img class="rounded-circle header-profile-user" src="<?= base_url() ?>new_assets/images/users/avatar-4.jpg"
                        alt="Header Avatar">-->
                            <span
                                class="d-none d-xl-inline-block ms-1 fw-medium font-size-15"><?php echo $cus_details[0]->name;?></span>
                            <i class="uil-angle-down d-none d-xl-inline-block font-size-15"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <!-- item-->
                            <a class="dropdown-item" href="<?= admin_url('/profile') ?>"><i
                                    class="uil uil-user-circle font-size-18 align-middle text-muted me-1"></i> <span
                                    class="align-middle">View Profile</span></a>
                            <!--<a class="dropdown-item" href="#"><i class="uil uil-wallet font-size-18 align-middle me-1 text-muted"></i> <span class="align-middle">My Wallet</span></a>-->
                            <a class="dropdown-item" href="<?= admin_url('/changepasswordd') ?>"><i
                                    class="uil uil-lock-open-alt font-size-18 align-middle me-1 text-muted"></i> <span
                                    class="align-middle">Change Password</span></a>
                            <!--<a class="dropdown-item" href="#"><i class="uil uil-lock-alt font-size-18 align-middle me-1 text-muted"></i> <span class="align-middle">Lock screen</span></a>-->
                            <a class="dropdown-item" href="<?= admin_url('logout') ?>"><i
                                    class="uil uil-sign-out-alt font-size-18 align-middle me-1 text-muted"></i> <span
                                    class="align-middle">Sign out</span></a>
                        </div>
                    </div>

                    <!--<div class="dropdown d-inline-block">-->
                    <!--    <button type="button" class="btn header-item noti-icon right-bar-toggle waves-effect">-->
                    <!--        <i class="uil-cog"></i>-->
                    <!--    </button>-->
                    <!--</div>-->

                </div>
            </div>
        </header>
        <!-- ========== Left Sidebar Start ========== -->
        <div class="vertical-menu">

            <!-- LOGO -->
            <div class="navbar-brand-box text-center">
                <?php
					$rw=getablerow("tbl_webconfig",array("id"=>1));
					$logo2=base_url()."allimgs/home_images/banner/".$rw->logo ;
				// 	cloudinary_url($rw->logo);
					?>
                <a href="<?= admin_url() ?>" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="<?=$logo2; ?>" class="img-fluid" title="Proclee Logo" height="30">


                    </span>
                    <span class="logo-lg">
                        <img src="<?=$logo2; ?>" class="img-fluid" title="Proclee Logo" height="60" width="60">


                    </span>
                </a>

                <a href="<?= admin_url() ?>" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="<?= $logo ?>" alt="" height="22">
                    </span>
                    <span class="logo-lg">
                        <img src="<?= $logo ?>" alt="" height="20">
                    </span>
                </a>
            </div>

            <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect vertical-menu-btn">
                <i class="fa fa-fw fa-bars"></i>
            </button>

            <div data-simplebar class="sidebar-menu-scroll">

                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <!-- Left Menu Start -->
                    <ul class="metismenu list-unstyled" id="side-menu">
                        <li class="menu-title">Menu</li>

                        <li>
                            <a href="<?= admin_url() ?>">
                                <i class="uil-home-alt"></i>
                                <!--<span class="badge rounded-pill bg-primary float-end">01</span>-->
                                <span>Dashboard</span>
                            </a>
                        </li>

                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="uil-window-section"></i>
                                <span> User Record</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">

                                <li>
                                    <a href="<?= admin_url('user/profile/') ?>"><i class="fa fa-users"></i> User
                                        Profile</a>
                                </li>
                                <li>
                                    <a href="<?= admin_url('user_logs') ?>"><i class="uil-store"></i> User Logs </a>
                                </li>
                                <li>
                                    <a href="<?= admin_url('search_logs') ?>"><i class="uil-store"></i> User Search Logs
                                    </a>
                                </li>
                                <li>
                                    <a href="<?= admin_url('certificate_logs') ?>"><i class="uil-store"></i> User
                                        Certificate Logs </a>
                                </li>
                            </ul>
                        </li>



                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="uil-window-section"></i>
                                <span> Legal Service</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="fas fa-hand-point-right"></i>
                                        <span>Property Acts and Bylaws</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="true">
                                        <li>
                                            <a href="<?= admin_url('propertyact/index/') ?>"> Basic Details</a>
                                        </li>
                                        <li>
                                            <a href="<?= admin_url('propertyact/categorybio/') ?>"> Legal Service
                                                Sidebar</a>
                                        </li>
                                        <li>
                                            <a href="<?= admin_url('propertyact/services/') ?>">Manage USP</a>
                                        </li>
                                        <li>
                                            <a href="<?= admin_url('propertyact/category/') ?>">Acts & Bylaws</a>
                                        </li>
                                        <li>
                                            <a href="<?= admin_url('propertyact/testimonial/') ?>">Manage
                                                Testimonial</a>
                                        </li>

                                    </ul>
                                </li>

                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="fas fa-hand-point-right"></i>
                                        <span>Advocates</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="true">
                                        <li>
                                            <a href="<?= admin_url('advocates/index/') ?>"> Basic Details</a>
                                        </li>
                                        <li>
                                            <a href="<?= admin_url('advocates/services/') ?>">Manage USP</a>
                                        </li>
                                        <li>
                                            <a href="<?= admin_url('advocates/testimonial/') ?>">Manage Testimonial</a>
                                        </li>
                                        <li>
                                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                                <i class="uil-store"></i>
                                                <span>Manage Advocates</span>
                                            </a>
                                            <ul class="sub-menu" aria-expanded="true">
                                                <li><a href="<?= admin_url('advocates/members/') ?>">All Advocates</a>
                                                </li>
                                                <li><a href="<?= admin_url('advocates/members/1') ?>">Verified
                                                        Advocates</a></li>
                                                <li><a href="<?= admin_url('advocates/members/2') ?>">Not-Verified
                                                        Advocates</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>

                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="fas fa-hand-point-right"></i>
                                        <span>Public Notice of Properties</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="true">
                                        <li>
                                            <a href="<?= admin_url('notice/index/') ?>"> Basic Details</a>
                                        </li>
                                        <li>
                                            <a href="<?= admin_url('notice/services/') ?>">Manage USP</a>
                                        </li>
                                        <li>
                                            <a href="<?= admin_url('notice/noticeType/') ?>"> Manage Notice Type </a>
                                        </li>

                                        <li>
                                            <a href="<?= admin_url('notice/notice/') ?>">Manage Notice</a>
                                        </li>

                                        <li>
                                            <a href="<?= admin_url('notice/testimonial/') ?>">Manage Testimonial</a>
                                        </li>
                                    </ul>
                                </li>
                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="fas fa-hand-point-right"></i>
                                        <span>Legal Formats</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="true">
                                        <li>
                                            <a href="<?= admin_url('legalformat/index/') ?>"> Basic Details</a>
                                        </li>
                                        <li>
                                            <a href="<?= admin_url('legalformat/services/') ?>">Manage USP</a>
                                        </li>
                                        <li>
                                            <a href="<?= admin_url('legalformat/category/') ?>">Category</a>
                                        </li>
                                        <li>
                                            <a href="<?= admin_url('legalformat/manage_category/') ?>">Manage
                                                Category</a>
                                        </li>
                                        <li>
                                            <a href="<?= admin_url('legalformat/testimonial/') ?>">Manage
                                                Testimonial</a>
                                        </li>
                                    </ul>
                                </li>

                                <li>
                                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                                        <i class="fas fa-hand-point-right"></i>
                                        <span>Ed List</span>
                                    </a>
                                    <ul class="sub-menu" aria-expanded="true">
                                        <li>
                                            <a href="<?= admin_url('/ed-list') ?>">Ed List</a>
                                        </li>
                                    </ul>
                                </li>

<li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="fas fa-hand-point-right"></i>
                                    <span>RERA Approved projects</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="true">
                                    <li>
                                        <a href="<?= admin_url('rera/index/') ?>"> Basic Details</a>
                                    </li>
                                    <li>
                                        <a href="<?= admin_url('rera/services/') ?>">Manage USP</a>
                                    </li>
                                    <!-- <li>
                                        <a href="<?php //admin_url('rera/reraType/') ?>"> Manage Rera Type </a>
                                    </li> -->
                                    <li>
                                        <a href="<?= admin_url('rera/rera/') ?>">Manage Rera Notice</a>
                                    </li>
                                    <li>
                                        <a href="<?= admin_url('rera/testimonial/') ?>">Manage Testimonial</a>
                                    </li>
                                </ul>
                        </li>
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="fas fa-hand-point-right"></i>
                                <span> T&CP Approved <br> projects</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li>
                                    <a href="<?= admin_url('tcp/index/') ?>"> Basic Details</a>
                                </li>
                                <li>
                                    <a href="<?= admin_url('tcp/services/') ?>">Manage USP</a>
                                </li>
                                <!--  <li>
                                        <a href="<?php // admin_url('tcp/tcpType/') ?>"> Manage T&CP Type </a>
                                    </li> -->
                                <li>
                                    <a href="<?= admin_url('tcp/tcp/') ?>">Manage T&CP</a>
                                </li>
                                <li>
                                    <a href="<?= admin_url('tcp/testimonial/') ?>">Manage Testimonial</a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="fas fa-hand-point-right"></i>
                                <span>Auction Notices</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li>
                                    <a href="<?= admin_url('auction/index/') ?>"> Basic Details</a>
                                </li>
                                <li>
                                    <a href="<?= admin_url('auction/services/') ?>">Manage USP</a>
                                </li>
                                <!--  <li>
                                        <a href="<?php // admin_url('auction/auctionType/') ?>"> Manage Auction Notices Type </a>
                                    </li> -->
                                <li>
                                    <a href="<?= admin_url('auction/auction/') ?>">Manage Auction Notices</a>
                                </li>
                                <li>
                                    <a href="<?= admin_url('auction/testimonial/') ?>">Manage Testimonial</a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="fas fa-hand-point-right"></i>
                                <span>Property Court <br>Notices</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">
                                <li>
                                    <a href="<?= admin_url('propertycourt/index/') ?>"> Basic Details</a>
                                </li>
                                <li>
                                    <a href="<?= admin_url('propertycourt/services/') ?>">Manage USP</a>
                                </li>
                                <!-- <li>
                                        <a href="<?php // admin_url('propertycourt/propertycourtType/') ?>"> Manage Property court Notices Type </a>
                                    </li> -->
                                <li>
                                    <a href="<?= admin_url('propertycourt/propertycourt/') ?>">Manage Property court
                                        Notices</a>
                                </li>
                                <li>
                                    <a href="<?= admin_url('propertycourt/testimonial/') ?>">Manage Testimonial</a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="javascript: void(0);" class="has-arrow waves-effect">
                                <i class="fas fa-hand-point-right"></i>
                                <span>Legal Masters</span>
                            </a>
                            <ul class="sub-menu" aria-expanded="true">

                                <li>
                                    <a href="<?= admin_url('notice/newspaper/') ?>">Manage News Paper</a>
                                </li>
                                <!-- <li>
                                        <a href="<?php // admin_url('location/index/') ?>">Manage State</a>
                                    </li> -->
                                <li>
                                    <a href="<?= admin_url('location/city/') ?>">Manage City</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                    </li>

                    <li>
                        <a href="javascript: void(0);" class="has-arrow waves-effect">
                            <i class="uil-window-section"></i>
                            <span>Legal Service Update Form</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="true">
                            <li>
                                <a href="<?= admin_url('tncp_update_record') ?>"><i class="fas fa-hand-point-right"></i>
                                    T&CP Update Record </a>
                            </li>
                            <li>
                                <a href="<?= admin_url('rera_approved_update_record') ?>"><i
                                        class="fas fa-hand-point-right"></i> Rera Approved Update Record </a>
                            </li>
                            <li>
                                <a href="<?= admin_url('rera_litigation_update_record') ?>"><i
                                        class="fas fa-hand-point-right"></i> RERA Litigation Update Record </a>
                            </li>
                            <li>
                                <a href="<?= admin_url('auction_notice_update_record') ?>"><i
                                        class="fas fa-hand-point-right"></i>Auction Notice </a>
                            </li>
                            <li>
                                <a href="<?= admin_url('loan_consultant_update_record') ?>"><i
                                        class="fas fa-hand-point-right"></i>Loan Consultant </a>
                            </li>
                            <li>
                                <a href="<?= admin_url('realestate_consultant_update_record') ?>"><i
                                        class="fas fa-hand-point-right"></i>Real Estate Cunsultant </a>
                            </li>
                            <li>
                                <a href="<?= admin_url('public_notice_update_record') ?>"><i
                                        class="fas fa-hand-point-right"></i>Public Notice In Newspaper </a>
                            </li>


                            <li>
                                <a href="<?= admin_url('property_court_cases_update_record') ?>"><i
                                        class="fas fa-hand-point-right"></i>Property Court Cases </a>
                            </li>

                            <li>
                                <a href="<?= admin_url('property_verification_update_record') ?>"><i
                                        class="fas fa-hand-point-right"></i>Property Verification Report</a>
                            </li>
                        </ul>
                    </li>

                    <li>
                        <a href="javascript: void(0);" class="has-arrow waves-effect">
                            <i class="uil-window-section"></i>
                            <span> Property Service</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="true">
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="fas fa-hand-point-right"></i><span>Portfolio Management</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="true">
                                    <li>
                                        <a href="<?= admin_url('propertyportfolio') ?>">Basic Details</a>
                                    </li>
                                    <li>
                                        <a href="<?= admin_url('propertyportfolio/services') ?>">Services</a>
                                    </li>
                                    <li>
                                        <a href="<?= admin_url('propertyportfolio/property_usp') ?>">Manage USP</a>
                                    </li>
                                    <li>
                                        <a href="<?= admin_url('propertyportfolio/property_process') ?>">Our Process</a>
                                    </li>
                                    <li>
                                        <a href="<?= admin_url('propertyportfolio/testimonial') ?>">Manage
                                            Testimonial</a>
                                    </li>

                                </ul>
                            </li>
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="fas fa-hand-point-right"></i><span>Property Management</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="true">
                                    <li>
                                        <a href="<?= admin_url('propertymanagement') ?>">Basic Details</a>
                                    </li>
                                    <li>
                                        <a href="<?= admin_url('propertymanagement/services') ?>">Services</a>
                                    </li>
                                    <li>
                                        <a href="<?= admin_url('propertymanagement/property_usp') ?>">Manage USP</a>
                                    </li>
                                    <li>
                                        <a href="<?= admin_url('propertymanagement/property_process') ?>">Our
                                            Process</a>
                                    </li>
                                    <li>
                                        <a href="<?= admin_url('propertymanagement/testimonial') ?>">Manage
                                            Testimonial</a>
                                    </li>

                                </ul>
                            </li>
                            <li>
                                <a href="javascript: void(0);" class="has-arrow waves-effect">
                                    <i class="fas fa-hand-point-right"></i><span>Real Estate Investment Group</span>
                                </a>
                                <ul class="sub-menu" aria-expanded="true">
                                    <li>
                                        <a href="<?= admin_url('propertyportfolio/propertyinvestment') ?>">Basic
                                            Details</a>
                                    </li>
                                    <li>
                                        <a href="<?= admin_url('propertyportfolio/invest_in') ?>">We Invest In</a>
                                    </li>
                                    <li>
                                        <a href="<?= admin_url('propertyportfolio/how_to_invest') ?>">How To Invest</a>
                                    </li>
                                    <li>
                                        <a href="<?= admin_url('propertyportfolio/why_invest') ?>">Why Invest</a>
                                    </li>
                                    <li>
                                        <a href="<?= admin_url('propertyportfolio/invest_testimonial') ?>">Manage
                                            Testimonial</a>
                                    </li>

                                </ul>
                            </li>
                        </ul>
                    </li>

                    <li>
                        <a href="<?= admin_url('blog') ?>" class="waves-effect">
                            <i class="uil-store"></i>
                            <span> Blog</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= base_url('admin/certificates') ?>" class="waves-effect">
                            <i class="uil-store"></i>
                            <span> Certificates Requests</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?= admin_url('auction_list') ?>" class="waves-effect">
                            <i class="uil-file-plus-alt"></i>
                            <span> Bank Auctions</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= admin_url('auction_alert_list') ?>" class="waves-effect">
                            <i class="uil-bell"></i>
                            <span> Auction Alerts</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?= base_url('superadmin/live_auction_subscription') ?>" class="waves-effect">
                            <i class="uil-file-check-alt"></i>
                            <span>Live Auction Subscription</span>
                        </a>

                    </li>



                    <li>
                        <a href="<?= admin_url('litigation_list') ?>" class="waves-effect">
                            <i class="uil-store"></i>
                            <span> Rera Litigation</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= admin_url('registration_list') ?>" class="waves-effect">
                            <i class="uil-store"></i>
                            <span> Title check</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= admin_url('loan_consultant') ?>" class="waves-effect">
                            <i class="uil-store"></i>
                            <span> Loan Consultant</span>
                        </a>
                    </li>


                    <li>
                        <a href="<?= admin_url('real_estate_consultant') ?>" class="waves-effect">
                            <i class="uil-store"></i>
                            <span> Real Estate Consultant</span>
                        </a>
                    </li>



                    <li>
                        <a href="<?= admin_url('advocate_legal_advisor') ?>" class="waves-effect">
                            <i class="uil-store"></i>
                            <span> Advocate Legal Consultant / Advisor </span>
                        </a>
                    </li>



                    <li>
                        <a href="javascript: void(0);" class="has-arrow waves-effect">
                            <i class="uil-window-section"></i>
                            <span> Enquiry</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="true">
                            <li>
                                <a href="<?= admin_url('act_laws_enquiry') ?>"><i class="uil-store"></i> Propert Act &
                                    Laws Enquiry</a>
                            </li>
                            <li>
                                <a href="<?= admin_url('advocate_enquiry') ?>"><i class="uil-store"></i> Advocate
                                    Enquiry</a>
                            </li>
                            <li>
                                <a href="<?= admin_url('proclee_enquiry') ?>"><i class="uil-store"></i> Contact Proclee
                                    For Advocate </a>
                            </li>
                            <li>
                                <a href="<?= admin_url('propertyportfolio/enquiry') ?>"><i class="uil-store"></i>
                                    Property Portfolio Management</a>
                            </li>
                            <li>
                                <a href="<?= admin_url('propertyportfolio/enquiry_management') ?>"><i
                                        class="uil-store"></i> Property Management</a>
                            </li>
                            <li>
                                <a href="<?= admin_url('legal_enquiry') ?>"><i class="uil-store"></i> Legal Format
                                    Enquiry</a>
                            </li>
                            <li>
                                <a href="<?= admin_url('propertyportfolio/invest_enquiry') ?>"><i class="uil-store"></i>
                                    REIG Enquiry</a>
                            </li>
                            <li>
                                <a href="<?= admin_url('career_customer') ?>"><i class="uil-store"></i> Career</a>
                            </li>
                            <li>
                                <a href="<?= admin_url('contact_us_detail') ?>"> <i class="uil-store"></i>Contact Us</a>
                            </li>
                            <li>
                                <a href="<?= admin_url('feedback_detail') ?>"> <i class="uil-store"></i>Feedback
                                    Details</a>
                            </li>
                        </ul>
                    </li>

                    <li>
                        <a href="javascript: void(0);" class="has-arrow waves-effect">
                            <i class="uil-window-section"></i>
                            <span> Setting</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="true">
                            <li>
                                <a href="<?= admin_url('webinfo') ?>"><i class="uil-store"></i> Website Information</a>
                            </li>
                            <li>
                                <a href="<?=  admin_url('bank') ?>"><i class="uil-store"></i> Add Bank</a>
                            </li>

                        </ul>
                    </li>
                    <li>
                        <a href="javascript: void(0);" class="has-arrow waves-effect">
                            <i class="uil-window-section"></i>
                            <span>Information Pages </span>
                        </a>
                        <ul class="sub-menu" aria-expanded="true">
                            <li>
                                <a href="<?= admin_url('securityinfo') ?>"> <i class="uil-store"></i> Security Info
                                    (Home)</a>
                            </li>
                            <li>
                                <a href="<?= admin_url('aboutus') ?>"> <i class="uil-store"></i> About Us</a>
                            </li>

                            <li>
                                <a href="<?= admin_url('terms') ?>"> <i class="uil-store"></i> Terms & Condition</a>
                            </li>
                            <li>
                                <a href="<?= admin_url('privacy') ?>"> <i class="uil-store"></i> Privacy Policy</a>
                            </li>
                            <!--<li>-->
                            <!--    <a href="<?//= admin_url('shiping_policy') ?>"> <i class="uil-store"></i> Shiping Policy</a>-->
                            <!--</li>-->
                            <li>
                                <a href="<?= admin_url('disclaimer') ?>"> <i class="uil-store"></i> Disclaimer</a>
                            </li>
                            <li>
                                <a href="<?= admin_url('refund_policy') ?>"> <i class="uil-store"></i> Returns and
                                    Exchanges</a>
                            </li>
                            <li>
                                <a href="<?= admin_url('footer_info') ?>"> <i class="uil-store"></i> Footer</a>
                            </li>
                            <li>
                                <a href="<?= admin_url('career') ?>"> <i class="uil-store"></i> Career</a>
                            </li>
                            <!-- <li>
                            <a href="<?= admin_url('testimonial') ?>"> <i class="uil-store"></i> Manage Testimonial</a>
                        </li> -->
                            <li>
                                <a href="<?= admin_url('webfaq') ?>"> <i class="uil-store"></i> Manage FAQ</a>
                            </li>
                            <!--  <li>
                            <a href="<?= base_url('hpvideo') ?>"> Home Page Video</a>
                        </li> -->
                            <!-- <li>
                            <a href="<?= base_url('t_box') ?>"> Home Page t_box</a>
                        </li> -->
                            <!--  <li>
                            <a href="<?= base_url('superadmin/hpnoti') ?>"> Home Page notification</a>
                        </li> -->
                            <!-- <li>
                            <a href="<?= base_url('superadmin/footer_3_block') ?>"> USB Block</a>
                        </li> -->
                            <!-- <li>
                            <a href="<?= base_url('superadmin/homeitem') ?>">Home Item Features</a>
                        </li> -->
                            <!-- <li>
                            <a href="<?= base_url('superadmin/homepromote') ?>">Home Promote</a>
                        </li> -->
                        </ul>
                    </li>
                    <li>
                        <a href="javascript: void(0);" class="has-arrow waves-effect">
                            <i class="uil-window-section"></i>
                            <span>Home Setting</span>
                        </a>
                        <ul class="sub-menu" aria-expanded="true">
                            <li>
                                <a href="<?= admin_url('homebanner') ?>"><i class="uil-store"></i><span> Home Banner
                                    </span></a>
                            </li>
                            <li>
                                <a href="<?= admin_url('homeservice') ?>">
                                    <i class="uil-store"></i><span>Home Services</span></a>
                            </li>
                            <li>
                                <a href="<?= admin_url('homeusb') ?>">
                                    <i class="uil-store"></i><span>Home Usb</span></a>
                            </li>
                            <li>
                                <a href="<?= admin_url('homeht_service') ?>">
                                    <i class="uil-store"></i><span>Home Highlight Service</span></a>
                            </li>
                            <li>
                                <a href="<?= admin_url('property_leatest_news') ?>">
                                    <i class="uil-store"></i><span> Property News</span>
                                </a>
                            </li>
                            <li>
                                <a href="<?= admin_url('home_testimonial') ?>">
                                    <i class="uil-store"></i><span>Home Testimonial</span>
                                </a>
                            </li>

                            <!-- <li>
                            <a href="<?= admin_url('homeoffer') ?>"> 
                                <i class="uil-store"></i><span> Home Offer </span></a>
                        </li> -->
                        </ul>
                    </li>
                    <li>
                        <a href="<?= base_url('admin/certificate_working') ?>" class="waves-effect">
                            <i class="uil-store"></i>
                            <span>Certificate Working</span>
                        </a>
                    </li>
                    <li>

                        <a href="<?= base_url('admin/certificate_contact_list') ?>" class="waves-effect">
                            <i class="uil-store"></i>
                            <span>Certificate Contact List</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?= admin_url('amountmaster') ?>" class="waves-effect">
                            <i class="uil-store"></i>
                            <span>Certificate Amount</span>
                        </a>
                    </li>
<!---new code--->
               <li>
                    <a href="<?= admin_url('cornData') ?>" class="waves-effect">
                        <i class="uil-window-section"></i>
                        <span>Corn Details</span>
                    </a>
                </li>


                    <!--
               
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="uil-window-section"></i>
                        <span>Forms</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li>
                            <a href="<?= base_url('superadmin/become_a_seller') ?>" class="waves-effect">
                                <i class="uil-store"></i>
                                <span>Become A Seller</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/consultdetails') ?>" class="waves-effect">
                                <i class="uil-store"></i>
                                <span>Consult Details</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/askquestion') ?>" class="waves-effect">
                                <i class="uil-store"></i>
                                <span>Ask Question</span>
                            </a>
                        </li>
                    </ul>
                    
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="uil-window-section"></i>
                        <span>Information Pages </span>
                    </a>
                    <ul class="sub-menu" aria-expanded="true">
                        <li>
                            <a href="<?= base_url('superadmin/brandStory') ?>"> About Us</a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/terms') ?>"> Terms & Condition</a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/privacy') ?>"> Privacy Policy</a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/disclaimer') ?>"> Disclaimer</a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/cancellation') ?>"> Returns and Exchanges</a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/career') ?>"> Career</a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/testimonial') ?>"> Manage Testimonial</a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/webfaq') ?>"> Manage FAQ</a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/hpvideo') ?>"> Home Page Video</a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/t_box') ?>"> Home Page t_box</a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/hpnoti') ?>"> Home Page notification</a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/footer_3_block') ?>"> USB Block</a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/homeitem') ?>">Home Item Features</a>
                        </li>
                        <li>
                            <a href="<?= base_url('superadmin/homepromote') ?>">Home Promote</a>
                        </li>
                    </ul>
                </li>

                <li>
                    <a href="<?= base_url('superadmin/customer') ?>" class="waves-effect">
                        <i class="uil-store"></i>
                        <span>Manage Customer</span>
                    </a>
                </li>
             
                
                <li>
                    <a href="<?= base_url('superadmin/saleReport/lastseven') ?>" class="waves-effect">
                        <i class="uil-store"></i>
                        <span> Sales  Report</span>
                    </a>
                </li>
                
                
                <li>
                    <a href="<?= base_url('superadmin/page_meta') ?>" class="waves-effect">
                        <i class="uil-store"></i>
                        <span> Page Meta</span>
                    </a>
                </li>
                -->

                    </ul>
                </div>
                <!-- Sidebar -->
            </div>
        </div>
        <!-- Left Sidebar End -->