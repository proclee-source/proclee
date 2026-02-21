<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Primary Meta Tags -->
    <title>List of Verified Advocates in Madhya Pradesh – Proclee.com</title>
    <meta name="title" content="Verified Advocates in Madhya Pradesh – Proclee.com">
    <meta name="description" content="Explore the verified list of trusted Advocates across Madhya Pradesh—only on Proclee.com. Get legal clarity and connect with genuine experts for safe property decisions.">
    <meta name="keywords" content="Verified Advocates Madhya Pradesh, Property Legal Help, Trusted Lawyers MP, Real Estate Legal Advice, Proclee Legal Experts, Courtroom Confidence, Property Advocates MP">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8">


    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.proclee.com/advocates">
    <meta property="og:title" content="Verified Advocates in Madhya Pradesh – Proclee.com">
    <meta property="og:description" content="Connect with trusted and verified property advocates in Madhya Pradesh. Legal clarity, courtroom confidence—powered by Proclee.com.">
    <meta property="og:image" content="https://www.proclee.com/assets/images/advocate-banner.jpg">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="https://www.proclee.com/advocates">
    <meta name="twitter:title" content="Verified Advocates in Madhya Pradesh – Proclee.com">
    <meta name="twitter:description" content="Find trusted property advocates in MP with Proclee.com. Your legal partner for safe and confident property decisions.">
    <meta name="twitter:image" content="https://www.proclee.com/assets/images/advocate-banner.jpg">
    <meta name="twitter:site" content="@proclee">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    
</head>
<body>
    <?php $this->load->view('front/header'); ?>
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
                </div>
            </div>
        </div>
    </section>
    <section class="page-functionality" style="background-color: #f8f9fa; padding: 20px 0; text-align: center;">
        <div class="container" style="max-width: 900px;">
            <p style="font-weight: 500; font-size: 18px; color: #333; font-family: 'Roboto', sans-serif;">
                Explore the verified list of trusted <strong>Advocates</strong> across Madhya Pradesh—only on <strong>Proclee.com</strong>, your partner in safe property decisions.
                From legal clarity to courtroom confidence, connect with genuine experts who protect your property dreams.
            </p>
        </div>
    </section>
    <section class="legal_section" id="singleservice">
        <div class="container">
            <div class="row mb-lg-5 mb-2">
                <div class="col m-auto">
                    <p class="desc"><?= $aboutdetail->description ?></p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-7">
                    <div class="row">
                        <?php if (!empty($usp_data)) {
                            foreach ($usp_data as $value) { ?>
                                <div class="col-12">
                                    <div class="icon-text">
                                        <div class="icon-box">
                                            <img src="<?= base_url() . "allimgs/legalServices/services/" . $value->img ?>" class="img-fluid" alt="<?= $value->title ?>" height="40" width="40">
                                        </div>
                                        <div class="text">
                                            <h4><?= $value->title ?></h4>
                                            <p><?= $value->description ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php }
                        } ?>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="innerslide">
                        <ul id="lightSlider">
                            <?php if (!empty($testimonial)) {
                                foreach ($testimonial as $testi) { ?>
                                    <li>
                                        <div class="wrapper">
                                            <div class="img-box">
                                                <img src="<?= base_url() . "allimgs/legalServices/testimonial/" . $testi->img ?>" class="img-fluid" alt="<?= $testi->title ?>" height="80" width="80">
                                            </div>
                                            <h5><?= $testi->title ?></h5>
                                            <div class="content">
                                                <p><?= $testi->description ?></p>
                                            </div>
                                        </div>
                                    </li>
                                <?php }
                            } ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="agent_section" class="bg-light justify-content-center">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-8 offset-2 col-12">
                    <div class="right-side">
                        <h2 class="title px-3" style="margin-left: 120px;">Proclee Verified Advocate</h2>
                        <p class="description">To get efficient & effective property legal solutions from experienced, creative and result-oriented legal consultants, <strong>Search Here</strong></p>
                      <div class="form-group">
    <div class="row">
        <div class="col-md-6">
            <select type="text" class="select form-control" name="city_id" id="city">
                <option value="">Select City</option>
                <?php $allcity = getallcondition('tbl_city', array('st_id' => 1, 'delete_status' => 2)); ?>
                <?php foreach ($allcity as $value) { ?>
                    <option value="<?= $value->cid ?>"><?= $value->name ?></option>
                <?php } ?>
            </select>
            <span class="text-danger invalid"></span>
        </div>
        <div class="col-md-6">
            <input id="advocate_name" name="advocate_name" type="text" placeholder="Enter Advocate Name" class="form-control">
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-6">
            <input id="address" name="address" type="text" placeholder="Enter Address" class="form-control">
        </div>
        <div class="col-md-6">
            <select id="experience" name="experience" class="form-control">
                <option value="">Select Experience</option>
                <option value="0-5">0-5 Years</option>
                <option value="5-10">5-10 Years</option>
                <option value="10-20">10-20 Years</option>
                <option value="20+">20+ Years</option>
            </select>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-12 text-center">
            <a class="btn advsearch" href="javascript:void(0)" onclick="advocateSearch($('#city').val(), $('#advocate_name').val(), $('#address').val(), $('#experience').val())">Search</a>
            <span id="loadingGif" style="display:none;"><img src="<?= base_url() ?>assets/images/85891-search.gif" style="width: 96px; height: 90px; padding: 5px 0px 0px 0px;"></span>
        </div>
    </div>
</div>
                        <div class="add_advocate mt-4 text-center justify-content-center">
                            <a class="btn advocate" href="#" data-bs-toggle="modal" data-bs-target="#add_advocateid">Become A Proclee Verified Advocate</a>
                        </div>
                        <div class="propertymodel modal fade" id="add_advocateid">
                            <div class="modal-dialog modal-dialog-centered modal-xl">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        <form action="<?= current_url() ?>" method="post" enctype="multipart/form-data">
                                            <?= csrftoken() ?>
                                            <div class="text-center">
                                                <a href="<?= base_url() ?>">
                                                    <img src="<?= base_url('assets/images/logo-proclee.png') ?>" class="img-fluid" width="120px">
                                                </a>
                                            </div>
                                            <h3 class="modaltitle my-3">Become A Verified Advocate</h3>
                                            <div class="form">
                                                <?php if ($this->session->flashdata('errormsg')) { ?>
                                                    <div class="text-danger">
                                                        <?= $this->session->flashdata('errormsg'); ?>
                                                    </div>
                                                <?php } ?>
                                                <?php if ($this->session->flashdata('successmsg')) { ?>
                                                    <div class="text-primary">
                                                        <?= $this->session->flashdata('successmsg'); ?>
                                                    </div>
                                                <?php } ?>
                                                <div class="row">
                                                    <div class="col-lg-5 border-end mb-2">
                                                        <h4 class="my-3">Personal Details</h4>
                                                        <div class="row">
                                                            <div class="col-lg-6">
                                                                <div class="mb-4">
                                                                    <input id="name" placeholder="Advocate Name *" name="name" value="<?= set_value('name') ?>" required type="text" class="form-control required">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <div class="mb-4">
                                                                    <input id="cno" placeholder="Mobile Number *" onkeypress="return isNumber(event)" name="cno" value="<?= set_value('cno') ?>" required type="text" class="form-control required">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-12">
                                                                <div class="mb-4">
                                                                    <input id="email_id" placeholder="Email" name="email_id" value="<?= set_value('email_id') ?>" type="email" class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <div class="form-group mb-3">
                                                                    <select class="form-control" name="state_id" id="state_id" onfocus="selectcity(this.value)">
                                                                        <?php if (!empty($statedata)) {
                                                                            foreach ($statedata as $value) { ?>
                                                                                <option value="<?= $value->st_id ?>"><?= $value->st_name ?></option>
                                                                            <?php }
                                                                        } ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-6">
                                                                <div class="form-group mb-3">
                                                                    <select required class="form-control required" onclick="selectcity($('#state_id').val())" name="city" id="city">
                                                                        <option value="">Select City</option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-12">
                                                                <div class="form-group mb-4">
                                                                    <textarea id="address" name="address" class="form-control" rows="2" Placeholder="Address" style="overflow:hidden"><?= set_value('address') ?></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-12">
                                                                <div class="form-group">
                                                                    <span class="top">Upload Photo</span>
                                                                    <div class="drop-zone mt-2">
                                                                        <?php
                                                                        $required = "required";
                                                                        if (isset($row->upload_file) && (!empty($row->upload_file))) {
                                                                            $upload_file = cloudinary_url($row->upload_file);
                                                                            $required = "";
                                                                            ?>
                                                                            <div class="drop-zone__thumb" data-label="<?php echo $upload_file ?>" style="background-image:url('<?= $upload_file ?>')"></div>
                                                                            <input type="hidden" name="old_img" id="old_img" value="<?php echo $row->upload_file ?>">
                                                                        <?php } else { ?>
                                                                            <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span>
                                                                        <?php } ?>
                                                                        <input type="file" name="file" id="file_adhar" class="drop-zone__input <?php echo $required ?>" <?php echo $required ?> accept="image/*">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-7 mb-2">
                                                        <h4 class="my-3">Document Details/Verification</h4>
                                                        <div class="row mb-2">
                                                            <div class="col-lg-4">
                                                                <div class="mb-4">
                                                                    <input type="text" name="adhar_no" id="adhar_no" data-type="adhaar-number" placeholder="Aadhar * Number" maxLength="14" required class="form-control required" value="<?= set_value('adhar_no') ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <div class="mb-4">
                                                                    <input type="text" name="pan" id="pan" data-type="PAN-CARD" placeholder="PAN *" maxLength="10" required class="form-control required uppercase" value="<?= set_value('pan') ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <div class="mb-4">
                                                                    <input type="text" name="ssn" id="ssn" data-type="SSN" placeholder="Sanad Number *" maxLength="20" class="form-control required" required value="<?= set_value('ssn') ?>">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <div class="mt-2">
                                                                    <span class="top">Upload Aadhar Card <b class="text-danger">*</b></span>
                                                                    <div class="drop-zone mt-2">
                                                                        <?php
                                                                        $required = "required";
                                                                        if (isset($row->adhar_file) && (!empty($row->adhar_file))) {
                                                                            $required = "";
                                                                            $adhar_file = cloudinary_url($row->adhar_file);
                                                                            ?>
                                                                            <div class="drop-zone__thumb" data-label="<?php echo $adhar_file ?>" style="background-image:url('<?= $adhar_file ?>')"></div>
                                                                            <input type="hidden" name="old_img_adhar" id="old_img_adhar" value="<?= set_value('old_img_adhar') ?>">
                                                                        <?php } else { ?>
                                                                            <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span>
                                                                        <?php } ?>
                                                                        <input type="file" name="file_adhar" id="file_adhar" class="drop-zone__input <?php echo $required ?>" <?php echo $required ?> accept="image/*">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <div class="mt-2">
                                                                    <span class="top">Upload Pan Card <b class="text-danger">*</b></span>
                                                                    <div class="drop-zone mt-2">
                                                                        <?php
                                                                        $required = "required";
                                                                        if (isset($row->pan_file) && (!empty($row->pan_file))) {
                                                                            $pan_file = cloudinary_url($row->pan_file);
                                                                            $required = "";
                                                                            ?>
                                                                            <div class="drop-zone__thumb" data-label="<?php echo $pan_file ?>" style="background-image:url('<?= $pan_file ?>')"></div>
                                                                            <input type="hidden" name="old_img_pan" id="old_img_pan" value="<?= set_value('old_img_pan') ?>">
                                                                        <?php } else { ?>
                                                                            <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span>
                                                                        <?php } ?>
                                                                        <input type="file" name="file_pan" id="file_pan" class="drop-zone__input <?php echo $required ?>" <?php echo $required ?> accept="image/*">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <div class="mt-2">
                                                                    <span class="top">Upload Sanad Certificate <b class="text-danger">*</b></span>
                                                                    <div class="drop-zone mt-2">
                                                                        <?php
                                                                        $required = "required";
                                                                        if (isset($row->ssn_file) && (!empty($row->ssn_file))) {
                                                                            $ssn_file = cloudinary_url($row->ssn_file);
                                                                            $required = "";
                                                                            ?>
                                                                            <div class="drop-zone__thumb" data-label="<?php echo $ssn_file ?>" style="background-image:url('<?= $ssn_file ?>')"></div>
                                                                            <input type="hidden" name="old_img_ssn" id="old_img_ssn" value="<?= set_value('old_img_ssn') ?>">
                                                                        <?php } else { ?>
                                                                            <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span>
                                                                        <?php } ?>
                                                                        <input type="file" name="file_ssn" id="file_ssn" class="drop-zone__input <?php echo $required ?>" <?php echo $required ?> accept="image/*">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <h4 class="my-3">Company Details</h4>
                                                        <div class="row">
                                                            <div class="col-lg-4">
                                                                <div class="mb-4">
                                                                    <input id="company" name="company" value="<?= set_value('company') ?>" placeholder="Company Name" type="text" class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <div class="mb-4">
                                                                    <input id="operating_from" placeholder="Operation From" name="operating_from" value="<?= set_value('operating_from') ?>" type="text" class="form-control date">
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-4">
                                                                <div class="form-group">
                                                                    <div class="drop-zone mt-2">
                                                                        <?php
                                                                        if (isset($row->logo_file) && (!empty($row->logo_file))) {
                                                                            $logo_file = cloudinary_url($row->logo_file);
                                                                            ?>
                                                                            <div class="drop-zone__thumb" data-label="<?php echo $logo_file ?>" style="background-image:url('<?= $logo_file ?>')"></div>
                                                                            <input type="hidden" name="old_img_logo" id="old_img_logo" value="<?= set_value('old_img_logo') ?>">
                                                                        <?php } else { ?>
                                                                            <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span>
                                                                        <?php } ?>
                                                                        <input type="file" name="company_logo" id="company_logo" class="drop-zone__input" accept="image/*">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="text-center">
                                                    <button type="submit" class="btn">Submit</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="agent_section">
        <div class="container">
            <h2 class="top-heading text-center">Verified Advocates in Madhya Pradesh (MP)</h2>
            <div class="row light-border">
                <div class="col-lg-12">
                    <div class="row" id="changecode">
                        <?php if (!empty($advocate_data)) {
                            $rowperpage = 3; // Changed to 3 cards per row
                            $i = 0;
                            foreach ($advocate_data as $value) {
                                if ($i == 3) {
                                    break;
                                }
                                $i++;
                                $allcount = COUNT($advocate_data);
                                $city = 'all';
                                ?>
                                <div class="col-lg-4 col-12 order-lg-0 order-1 post" id="post_<?= $i ?>">
                                    <div>
                                        <div class="shadow">
                                            <div class="top-content">
                                                <div class="img-box">
                                                    <img src="<?= base_url() . "allimgs/legalServices/members/" . $value->logo_file ?>" class="img-fluid" alt="" height="80" width="80">
                                                </div>
                                                <div class="ms-3 company-info">
                                                    <h3 class="title"><?php echo !empty($value->company) ? $value->company : $value->name; ?></h3>
                                                </div>
                                            </div>
                                            <div class="middle-content">
                                               
                                                <div class="keys">
                                                    <ul class="list-items">
                                                        <?php if (!empty($value->ssn)) { ?>
                                                            <li><i class="fa-solid fa-check"></i>Sanad Verified</li>
                                                        <?php } else { ?>
                                                            <li><i class="fa-solid fa-xmark"></i>Sanad Verified</li>
                                                        <?php } ?>
                                                        <?php if (!empty($value->govt_approved)) { ?>
                                                            <li><i class="fa-solid fa-check"></i>Bar Council Of Madhya Pradesh</li>
                                                        <?php } else { ?>
                                                            <li><i class="fa-solid fa-xmark"></i>Bar Council Of Madhya Pradesh</li>
                                                        <?php } ?>
                                                    </ul>
                                                </div>
                                                <!-- <div class="forgetdetail">
                                                    <a href="#" data-bs-toggle="modal" data-bs-target="#mymodal_advocate" onclick="$('#categoryid').val('<?= $value->m_id ?>'),$('#advocatecity').val('<?= $value->city ?>'),$('#advocatecomanyname').val('<?= $value->company ?>'),$('#categoryname').val('<?= $value->name ?>'),$('#enquiry_for').val('advocate')" class="btn h-100 w-100"></a>
                                                </div> -->
                                            </div>
                                            <div class="bottom-content">
                                                <div class="common-content">
                                                    <div class="col col-lg-3 common-title">Advocate Name :</div>
                                                    <div class="col-8 common-desc"><?= $value->name ?></div>
                                                </div>
                                                <div class="common-content">
                                                    <div class="col col-lg-3 common-title">Advocate Mob :</div>
                                                    <?php
                                                    $number = $value->cno;
                                                    $num = str_pad(substr($number, -4), strlen($number), '*', STR_PAD_LEFT);
                                                    ?>
                                                    <div class="col-8 common-desc"><?= $num ?></div>
                                                </div>
                                                <?php if (!empty($value->email_id)) { ?>
                                                    <div class="common-content">
                                                        <div class="col col-lg-3 common-title">Email :</div>
                                                        <?php
                                                        $email = $value->email_id;
                                                        $masked_email = str_pad(substr($email, -10), strlen($email), '*', STR_PAD_LEFT);
                                                        ?>
                                                        <?php if ($this->session->userdata('catid') == $value->m_id) { ?>
                                                            <div class="col-8 common-desc"><?= $value->email_id ?></div>
                                                        <?php } else { ?>
                                                            <div class="col-8 common-desc"><?= $masked_email ?></div>
                                                        <?php } ?>
                                                    </div>
                                                <?php } ?>
                                                <div class="common-content">
                                                    <div class="col col-lg-3 common-title">Address :</div>
                                                    <div class="col-8 common-desc"><?= $value->address ?></div>
                                                </div>
                                                <div class="common-content">
                                                    <div class="col col-lg-3 common-title">City :</div>
                                                    <?php if (!empty($value->city) && !empty($value->state_id)) {
                                                        $cityname = getablerow('tbl_city', array('st_id' => $value->state_id, 'cid' => $value->city, 'delete_status' => 2)); ?>
                                                        <div class="col-8 common-desc"><?= $cityname->name ?></div>
                                                    <?php } ?>
                                                </div>
                                                <div class="common-content">
                                                    <div class="col col-lg-3 common-title">State :</div>
                                                    <?php if (!empty($value->state_id)) {
                                                        $statename = getablerow('tbl_state', array('st_id' => $value->state_id, 'delete_status' => 2)); ?>
                                                        <div class="col-8 common-desc"><?= $statename->st_name ?></div>
                                                    <?php } ?>
                                                </div>
                                                <div class="common-content">
                                                    <div class="col col-lg-3 common-title">Operating Since :</div>
                                                    <div class="col-8 common-desc"><?= $value->operating_from ?></div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="buttons">
                                                    <?php if ($this->session->userdata('userLoginID')) { ?>
                                                        <a class="contact" href="#" data-bs-toggle="modal" data-bs-target="#mymodal_advocate" onclick="$('#categoryid').val('<?= $value->m_id ?>'),$('#advocatecity').val('<?= $value->city ?>'),$('#advocatecomanyname').val('<?= $value->company ?>'),$('#categoryname').val('<?= $value->name ?>'),$('#enquiry_for').val('contact_proclee_from_legal_advocat')">Contact Advocate</a>
                                                        <!-- <a class="phone" href="#" data-bs-toggle="modal" data-bs-target="#mymodal_advocate" onclick="$('#categoryid').val('<?= $value->m_id ?>'),$('#advocatecity').val('<?= $value->city ?>'),$('#advocatecomanyname').val('<?= $value->company ?>'),$('#categoryname').val('<?= $value->name ?>'),$('#enquiry_for').val('advocate')">Contact Advocate</a> -->
                                                    <?php } else { ?>
                                                        <a class="contact" href="<?= base_url('user-login') ?>">Contact Advocate</a>
                                                        <!-- <a class="contact" href="<?= base_url('user-login') ?>">Contact Advocate</a> -->
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php }
                            ?>
                            <div class="col-12 pt-3" style="text-align:center">
                                <h3 class="load-more btn" style="background: #0a475f;color: #eef2f4;text-align: center;border-radius: 10px;">Load More</h3>
                                <input type="hidden" id="row" value="0">
                                <input type="hidden" id="all" value="<?php echo $allcount; ?>">
                                <input type="hidden" id="city" value="<?php echo $city; ?>">
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="propertymodel modal fade text-center" id="mymodal_advocate">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-body p-0 py-4">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="container">
                        <form id="my_advocate" method="post">
                            <?= csrftoken() ?>
                            <div class="row">
                                <div class="col-lg-4 d-flex flex-column justify-content-center border-end">
                                    <a href="<?= base_url() ?>">
                                        <img class="img-fluid" src="<?= base_url('assets/images/logo-proclee.png') ?>" style="width: 120px;">
                                    </a>
                                    <p class="mb-0">Kindly check basic enquiry detail to Contact Advocate.</p>
                                </div>
                                <div class="col-lg-8">
                                    <div class="form">
                                        <h3>Confirmation Form</h3>
                                        <?php if ($this->session->flashdata('error')) { ?>
                                            <div class="text-danger">
                                                <?= $this->session->flashdata('error'); ?>
                                            </div>
                                        <?php } ?>
                                        <?php if ($this->session->flashdata('success')) { ?>
                                            <div class="text-primary">
                                                <?= $this->session->flashdata('success'); ?>
                                            </div>
                                        <?php } ?>
                                        <input type="hidden" name="downloadno" value="downloadno">
                                        <input type="hidden" id="enquiry_for" name="enquiry_for" value="">
                                        <input type="hidden" name="categoryname" id="categoryname" value="">
                                        <input type="hidden" name="advocatecomanyname" id="advocatecomanyname" value="">
                                        <input type="hidden" name="advocatecity" id="advocatecity" value="">
                                        <input type="hidden" name="categoryid" id="categoryid" value="">
                                        <div class="form-group mb-3">
                                            <label for="name"><i class="fas fa-user"></i></label>
                                            <input readonly type="text" name="name" id="name" class="form-control" placeholder="Name*" value="<?php echo $this->session->userdata('userLoginName') ?>" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="mobile"><i class="fas fa-phone"></i></label>
                                            <input readonly type="text" name="mobile" id="mobile" class="form-control" placeholder="Mobile*" value="<?php echo $this->session->userdata('userLoginPhone') ?>" required>
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="email"><i class="fas fa-envelope"></i></label>
                                            <input readonly type="email" value="<?php echo $this->session->userdata('userLoginEmail') ?>" name="email" id="email" class="form-control" placeholder="Email">
                                        </div>
                                        <div class="form-group mb-3">
                                            <label for="location"><i class="fa-map-marker-alt fas"></i></label>
                                            <input readonly type="text" name="location" id="location" class="form-control" placeholder="City*" value="<?php echo $this->session->userdata('userLoginCity') ?>" required>
                                        </div>
                                        <button type="submit" class="btn btn-waiting">Confirm</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php $this->load->view('front/footer'); ?>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.select').select2();
            $('#city').select2();

            $('#my_advocate').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    url: '<?= base_url('Welcome/advocate_form') ?>',
                    type: 'get',
                    data: $(this).serialize(),
                    beforeSend: function() {
                        console.log("Request sent. Disabling the button...");
                        $('.btn-waiting').attr('disabled', true);
                        $('.btn-waiting').html('<i class="fa fa-spinner fa-spin"></i> Please wait...');
                    },
                    success: function(response) {
                        console.log("AJAX Success! Response:", response);
                        try {
                            var rep = JSON.parse(response);
                            console.log("Parsed Response:", rep);
                            if (rep.status === 'success') {
                                var advocateId = rep.advocate_id;
                                var updatedCardHtml = rep.data;
                                console.log("Updated Card HTML:", updatedCardHtml);
                                var $card = $('.post[id="post_' + advocateId + '"]');
                                console.log("Card found:", $card);
                                if ($card.length) {
                                    console.log("Card found. Replacing the content...");
                                    $card.replaceWith(updatedCardHtml);
                                } else {
                                    console.log("Card not found, appending instead...");
                                    if ($('#changecode .post[id="post_' + advocateId + '"]').length === 0) {
                                        $('#changecode').prepend(updatedCardHtml);
                                    }
                                }
                                $('#my_advocate')[0].reset();
                                $('.btn-close').click();
                            } else {
                                console.warn("Error in response:", rep.message);
                                alert(rep.message || 'An error occurred while processing your request.');
                            }
                        } catch (e) {
                            console.error('Response parsing error:', e);
                            console.log('Raw response:', response);
                            alert('An unexpected error occurred. Please try again.');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', {
                            status: status,
                            error: error,
                            response: xhr.responseText
                        });
                        alert('An error occurred while processing your request. Please try again.');
                    },
                    complete: function() {
                        console.log("AJAX request complete. Re-enabling button.");
                        $('.btn-waiting').attr('disabled', false);
                        $('.btn-waiting').html('Confirm');
                    }
                });
            });
        });

        function advocateSearch(city, adv_name, address, experience ,page=1) {
    if (city == '') {
        $('#city').siblings('.invalid').html('City field is required.');
        return false;
    }
    $('#city').siblings('.invalid').html('');
    $("#loadingGif").show();
    $.ajax({
        url: "<?= base_url('Welcome/searchadvocate') ?>",
        type: 'GET',
        data: { city: city, adv_name: adv_name, address: address, experience: experience, page :page },
        success: function(data) {
            $("#loadingGif").hide();
            $('#changecode').html(data);
        },
        error: function(xhr, status, error) {
            $("#loadingGif").hide();
            console.error('Search Error:', { status: status, error: error });
            $('#changecode').html('<span class="text-center text-danger">An error occurred while searching. Please try again.</span>');
        }
    });
    console.log("Cards in container after search:", $('#changecode').html());
}

        function selectcity(id) {
            $.ajax({
                url: "<?= base_url('welcome/city') ?>",
                type: "get",
                data: { state_id: id },
                success: function(data) {
                    $('#city').html(data);
                }
            });
        }

        $('.propertymodel').on('shown.bs.modal', function() {
            $(".modal-backdrop").hide();
        });

        selectcity($('#state_id').val());

        $(document).ready(function() {
            $('.load-more').click(function() {
                var row = Number($('#row').val());
                var allcount = Number($('#all').val());
                var rowperpage = 3; // Changed to 3
                row = row + rowperpage;
                if (row <= allcount) {
                    $("#row").val(row);
                    $.ajax({
                        url: '<?= base_url('get_more') ?>',
                        type: 'GET',
                        data: { row: row },
                        beforeSend: function() {
                            $(".load-more").text("Loading...");
                        },
                        success: function(response) {
                            setTimeout(function() {
                                $(".post:last").after(response).show().fadeIn("slow");
                                var rowno = row + rowperpage;
                                if (rowno > allcount) {
                                    $('.load-more').text("Hide");
                                } else {
                                    $(".load-more").text("Load more");
                                }
                            }, 2000);
                        }
                    });
                } else {
                    $('.load-more').text("Loading...");
                    setTimeout(function() {
                        $('.post:nth-child(4)').nextAll('.post').remove(); // Adjusted for 3 cards
                        $("#row").val(0);
                        $('.load-more').text("Load more");
                    }, 2000);
                }
            });
        });

        function isNumber(evt) {
            evt = (evt) ? evt : window.event;
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                return false;
            }
            return true;
        }
    </script>
</body>
</html>