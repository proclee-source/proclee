<?php require_once("header.php");?>
<link href="<?=base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />
<style>
table input[switch]+label{
	width: 77px;
}
table input[switch]:checked+label:after{
	left: 54px;
}
</style>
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
                            <h4 class="mb-0">Testimonial</h4>
                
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
                                                                           <div class="mb-3">
                                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="title" value="<?= $gettestrow->title ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Author Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="auth_name" value="<?= $gettestrow->auth_name ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Designation <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="designation" value="<?= $gettestrow->designation ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Designation <span class="text-danger">*</span></label>
                                                <textarea name="content" id="desc" style="min-height:50px; width: 100%"><?= $gettestrow->content ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom03">Image (Size : 80 X 80) </label>
                                                <input type="hidden" name="oldimg" value="<?= $gettestrow->testpic ?>">
                                                <div class="drop-zone">
                                                <span class="drop-zone__prompt d-grid">
                                                    <i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here</span>
                                                <input type="file" name="testpic" accept="image/*" class="drop-zone__input" >
                                                <span>
                                                <?= cl_image_tag($gettestrow->testpic, array("class" => "img-fluid", "height"=>70,"width"=>70, "title" => "")); ?>
                                                </span>
                                              </div>
                                              
                                            </div>
                                    <button class="btn btn-primary" type="submit">Submit form</button>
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
<!-- Plugins js -->
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>
<script>
$(document).ready(function() {
	$('.custom-validation').parsley();
});
</script>

