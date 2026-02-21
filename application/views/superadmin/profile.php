<?php require_once("header.php");?>
<link href="<?=base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />
    <!-- ============================================================== -->
    <!-- Start right Content here -->
    <!-- ============================================================== -->
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                <!-- start page title -->
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">Profile</h4>
                
                            <div class="page-title-right">
                                <!--<ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Utility</a></li>
                                    <li class="breadcrumb-item active">Starter Page</li>
                                </ol>-->
                            </div>
                
                        </div>
                    </div>
                </div>
                <!-- end page title -->
                <div class="row">
                	<div class="col-12">
                        <div class="card">
                            <div class="card-body">
                            	<?php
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
                                    	<form action="<?= current_url() ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                            <?= csrftoken() ?>
                                        	<div class="row">
                                            <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="name" value="<?php echo $getrow->name;?>" autocomplete="off" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                                <input type="email" class="form-control" name="email" value="<?php echo $getrow->email;?>" autocomplete="off" required >
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Mobile <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="mobile" value="<?php echo $getrow->mobile;?>" autocomplete="off" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom04">Profile Image (Size : 100 X 100)<span class="text-danger">*</span></label>
                                                <input type="hidden" name="oldimg" value="<?= $getrow->profilepic ?>">
                                                <div class="drop-zone">
                                                
                                                <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here</span>
                                                <input type="file" name="file" accept="image/*" class="drop-zone__input">
                                              </div>
                                            </div>
                                            </div>
                                            <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">SMTP Surname <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="surname" value="<?php echo $getrow->surname;?>"  required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">SMTP Server <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="server_smtp" id="server_smtp"  placeholder="smtp.domain.com" value="<?php echo $getrow->server_smtp;?>"  required >
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">SMTP Port <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="server_port"  id="server_port"  placeholder="587" value="<?php echo $getrow->server_port;?>" required >
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">SMTP Email <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="server_username" id="server_username"  value="<?php echo $getrow->server_username;?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">SMTP Password  <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="server_password" id="server_password" value="<?php echo $getrow->server_password;?>" required>
                                            </div>
                                            
                                            </div>
                                            </div>
                                    <button class="btn btn-primary" type="submit">Update</button>
                                </form>
                            </div>
                         </div>
                      </div>
                </div>
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

<?php require_once('footer.php'); ?>
<script src="<?= base_url() ?>new_assets/libs/parsleyjs/parsley.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>
<script>
$(document).ready(function() {
	$('.custom-validation').parsley();
});
</script>


