<?php require_once("header.php");?>
<link href="<?=base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />
<style>
img.oggimggg {
    width: 120px;
    margin-top: 8px;
    /* height: 70px; */
    border: 1px solid #ccc;
    padding: 2px;
    border-radius: 5px;
    margin-bottom: 20px;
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
                            <h4 class="mb-0">Home Offer</h4>
                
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
                                	<div class="col-md-4">
                                    	<div class="mb-3">
                                        	<label class="form-label"><i class="fas fa-image"></i> Image (Size : 600 X 409)</label>
                                            <div class="drop-zone">
                                                <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here</span>
                                                <input type="file" name="img_11" accept="image/*" class="drop-zone__input" >
                                              </div>
                                        </div>
                                        <div class="mb-3">
                                        	<input type="text" name="offer_link_1" value="<?= !empty($gethomeoffer)?$gethomeoffer->link_1:'' ?>" class="form-control" placeholder="Offer Link">
                                        </div>
                                        <div class="mb-3">
                                        <?php
										if(!empty($gethomeoffer) && $gethomeoffer->img_11!=""){
											$pimage=base_url()."uploads/Jamna/".$gethomeoffer->img_11;
											?>
                                              
										<input type="hidden" name="img_22_old"  value="<?php echo $gethomeoffer->img_11;?>">
                                            <?php
										}else{
											$pimage=base_url()."assets/admins/img/user.png";
										}
										?>
										<img  src="<?php echo $pimage; ?>" id="img_11_old" class="oggimggg">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                    	<div class="mb-3">
                                        	<label class="form-label"><i class="fas fa-image"></i> Image (Size : 300 X 421)</label>
                                            <div class="drop-zone">
                                                <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here</span>
                                                <input type="file" name="img_22" accept="image/*" class="drop-zone__input">
                                              </div>
                                        </div>
                                        <div class="mb-3">
                                        	<input type="text" name="offer_link_2" value="<?= !empty($gethomeoffer)?$gethomeoffer->link_2:'' ?>" class="form-control" placeholder="Offer Link">
                                        </div>
                                        <div class="mb-3">
                                        <?php
										if(!empty($gethomeoffer) && $gethomeoffer->img_22!=""){
											$pimage=base_url()."uploads/Jamna/".$gethomeoffer->img_22;
											?>
                                              
										<input type="hidden" name="img_22_old"  value="<?php echo $gethomeoffer->img_22;?>">
                                            <?php
										}else{
											$pimage=base_url()."assets/admins/img/user.png";
										}
										?>
										<img  src="<?php echo $pimage; ?>" id="img_22_old" class="oggimggg">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                    	<div class="mb-3">
                                        	<label class="form-label"><i class="fas fa-image"></i> Image (Size : 300 X 421)</label>
                                            <div class="drop-zone">
                                                <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here</span>
                                                <input type="file" name="img_33" accept="image/*" class="drop-zone__input">
                                              </div>
                                        </div>
                                        <div class="mb-3">
                                        	<input type="text" name="offer_link_3" value="<?= !empty($gethomeoffer->link_3)?$gethomeoffer->link_3:'' ?>" class="form-control" placeholder="Offer Link">
                                        </div>
                                        <div class="mb-3">
                                        <?php
										if(!empty($gethomeoffer) && $gethomeoffer->img_33!=""){
											$pimage=base_url()."uploads/Jamna/".$gethomeoffer->img_33;
											?>
                                              
										<input type="hidden" name="img_33_old"  value="<?php echo $gethomeoffer->img_33;?>">
                                            <?php
										}else{
											$pimage=base_url()."assets/admins/img/user.png";
										}
										?>
										<img  src="<?php echo $pimage; ?>" id="img_33_old" class="oggimggg">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                    	<button class="btn btn-primary" type="submit">Submit form</button>
                                    </div>
                                </div>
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
<script src="<?= base_url() ?>new_assets/libs/parsleyjs/parsley.min.js"></script>
<script>
$(document).ready(function() {
	$('.custom-validation').parsley();
});
</script>

