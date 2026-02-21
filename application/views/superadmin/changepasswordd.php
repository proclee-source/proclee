<?php require_once("header.php");?>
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
                            <h4 class="mb-0">Change Password</h4>
                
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
                                    	<form action="<?= base_url('admin_logins/update_password') ?>" method="post" class="custom-validation" onSubmit="return demo()" >
                                        	<div class="row">
                                            <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Current Password <span class="text-danger">*</span></label>
                                                <input type="password" name="oldpass" value="" required class="form-control">
                                            </div>
                                            </div>
                                            <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">New Password <span class="text-danger">*</span></label>
                                                <input type="password" name="newpass"  id="newpass" maxlength="15" minlength="5" value="" required class="form-control">
                                            </div>
                                            </div>
                                            <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                                <input type="password" name="confirmpass"  id="confirmpass" maxlength="15" minlength="5" value="" required class="form-control">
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
<script>
$(document).ready(function() {
	$('.custom-validation').parsley();
});
function demo(){
	var x=document.getElementById("newpass").value;
	var y=document.getElementById("confirmpass").value;
	if(x!=y){
		alert("New Password and Confirm Password must be same.");
		return false;
	}
}
</script>


