<?php require_once("header.php");?>
<link href="<?=base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />
<style>
table input[switch]+label{
	width: 54px;
}
table input[switch]:checked+label:after{
	left: 32px;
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
                            <h4 class="mb-0">Home Banner Edit</h4>
                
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
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Desktop / Mobile<span class="text-danger">*</span></label>

                                                <select class="form-control" name="app_slider" required>
                                                	<option value="" hidden>Select</option>
                                                    <option value="0" <?php if($presliderinfo->app_slider == 0){ echo "selected"; } ?> >Desktop Slider</option>
                                                    <option value="1" <?php if($presliderinfo->app_slider == 1){ echo "selected"; } ?> >App Slider</option>
                                                    <option value="2"<?php if($presliderinfo->app_slider == 2){ echo "selected"; } ?> >Home Page Bottom</option>
                                              </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                        	<div class="mb-3">
                                                <label class="form-label">Banner Title</label>
                                                <input type="text" name="banner_title" value="<?= $presliderinfo->title ?>" class="form-control" placeholder="Banner Title" autocomplete="off"> 
                                        	</div>
                                        </div>
                                        <div class="col-md-6">
                                        	<div class="mb-3">
                                                <label class="form-label">Button Text</label>
                                                <input type="text" name="buttontext" value="<?= $presliderinfo->button_text ?>" class="form-control" placeholder="Button Text" autocomplete="off"> 
                                        	</div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom02">Link</label>
                                               <input type="text" name="banner_link" class="form-control" placeholder="Link" value="<?= $presliderinfo->link; ?>" autocomplete="off"> 
                                               
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                        	<label class="form-label">Description</label>
                                            <textarea name="description" class="form-control" placeholder="Banner Description" autocomplete="off"><?= $presliderinfo->description ?></textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom04">Image (Size : <span id="size-width"></span> X <span id="size-height"></span>) <span class="text-danger">*</span></label>
                                                <div class="drop-zone">
                                                
                                                <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here</span>
                                                <input type="file" name="file" accept="image/*" required class="drop-zone__input">
                                              </div>
                                            </div>
                                            <div class="mb-3">
                                            	<?= cl_image_tag($presliderinfo->slidepic, array("height"=>60, "width"=>191, "crop"=>"scale", "id" => "blah")); ?>

    <input type="hidden" name="old-slide" value="<?= $presliderinfo->slidepic; ?>">
                                            </div>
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
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>


