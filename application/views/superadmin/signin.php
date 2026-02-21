<!doctype html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
	<meta charset="utf-8" />
    <title>Login</title>
    <link rel="icon" type="image/x-icon" href="<?= base_url() ?>/assets/images/favicon.ico">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap Css -->
    <link href="<?= base_url() ?>new_assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="<?= base_url() ?>new_assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="<?= base_url() ?>new_assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />

</head>
<?php
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");
?>
<body class="authentication-bg">

    <div class="home-btn d-none d-sm-block">
        <a href="<?= base_url() ?>" class="text-dark"><i class="mdi mdi-home-variant h2"></i></a>
    </div>
    <div class="account-pages my-5 pt-sm-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center">
                        <a href="index.html" class="mb-5 d-block auth-logo">
                        <?php
						$rw=getablerow("tbl_webconfig",array("id"=>1));
						$logo=base_url()."uploads/Jamna/".$rw->logo;
						?>
						<?php //echo cl_image_tag($rw->logo, array("height"=>75,"crop" => "scale","class" => "logo logo-dark", "title" => "jamnapharmaceuticals logo")); ?>
						<?php //echo cl_image_tag($rw->logo, array("height"=>75,"crop" => "scale","class" => "logo logo-light", "title" => "jamnapharmaceuticals logo")); ?>
						<!--<img src="<?php echo $logo;?>"  class="logo logo-dark"> -->
						<!--<img src="<?php echo $logo;?>" class="logo logo-light"> -->
                            <!--<img src="assets/images/logo-dark.png" alt="" height="22" class="logo logo-dark">
                            <img src="assets/images/logo-light.png" alt="" height="22" class="logo logo-light">-->
                        </a>
                    </div>
                </div>
            </div>
            <div class="row align-items-center justify-content-center">
                <div class="col-md-8 col-lg-6 col-xl-5">
                    <div class="card">

                        <div class="card-body p-4">
                            <div class="text-center mt-2">
                                <h5 class="text-primary">Welcome Back !</h5>
                                <p class="text-muted">Sign in to continue to <?= $rw->web_title ?>.</p>
                            </div>
                            <?php
                                if($this->session->flashdata('form_err')){
                                    $form_err=$this->session->flashdata('form_err');
                                    if(!empty($form_err)){
                                        foreach($form_err as $key=>$val){
                                            ?>
                                            <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                                                <i class="uil uil-exclamation-octagon me-2"></i>
                                                <?= $val ?>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                            <?php
                                        }
                                    }
                                }
								if($this->session->has_userdata('msg')){
								?>
                            	<div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert">
                                	<i class="uil uil-check me-2"></i>
                                    <?= strip_tags($this->session->flashdata('msg')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php
								}
								if($this->session->has_userdata('err')){
								?>
                                <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                                	<i class="uil uil-exclamation-octagon me-2"></i>
                                    <?= strip_tags($this->session->flashdata('err')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php
								}
								?>
                            <div class="p-2 mt-4">
                                <form action="<?= current_url() ?>" method="post" enctype="multipart/form-data"  class="custom-validation" novalidate>
                                    <?= csrftoken(); ?>

                                    <div class="mb-3">
                                        <label class="form-label" for="username">Username</label>
                                        <input type="email" id="username" name="email" required placeholder="Email" class="form-control input-lg" value="<?php echo $this->input->post('email'); ?>" />
                                    </div>

                                    <div class="mb-3">
                                        <div class="float-end">
                                            <a href="javascript:void(0)" class="text-muted" data-bs-toggle="modal" data-bs-target=".bs-example-modal-sm">Forgot password?</a>
                                        </div>
                                        <label class="form-label" for="password">Password</label>
                                        <input type="password" required class="form-control input-lg" id="password" name="password" value="<?php echo $this->input->post('password'); ?>" placeholder="Password"  />
                                    </div>

                                    

                                    <div class="mt-3 text-end">
                                        <button class="btn btn-primary w-sm waves-effect waves-light" type="submit">Log In</button>
                                    </div>



                                    

                                </form>
                            </div>

                        </div>
                    </div>

                    

                </div>
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
<!-----forget password model--->
<div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-sm">
    	<div class="modal-content">
        	<div class="modal-header">
            	<h5 class="modal-title mt-0">Forget Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            	<form action="<?= base_url('signin/forgetpwd') ?>" method="post">
                	<div class="mb-3">
                    	<label class="label-form">Email</label>
                        <input type="email" name="email" required placeholder="Email" class="form-control input-lg" value="" />
                    </div>
                    <div class="text-center">
                    <button type="submit" name="go" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
   </div>
</div>
<!-----forget password model--->
<!-- JAVASCRIPT -->
<script src="<?= base_url() ?>new_assets/libs/jquery/jquery.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/metismenu/metisMenu.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/simplebar/simplebar.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/node-waves/waves.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/waypoints/lib/jquery.waypoints.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/jquery.counterup/jquery.counterup.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/parsleyjs/parsley.min.js"></script>
<script src="<?= base_url() ?>new_assets/js/app.js"></script>
<script>
$(document).ready(function() {
	$('.custom-validation').parsley();
});
</script>
</body>
</html>