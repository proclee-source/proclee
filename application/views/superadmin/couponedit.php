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
                            <h4 class="mb-0">Coupon Edit</h4>
                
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
                                                <label class="form-label">Coupon Type <span class="text-danger">*</span></label>
                                                <select class="form-control" name="coupontype" required>
                                                    <option value="">Select</option>   
                                                    <option value="Flat" <?php if($gettestrow->coupontype=="Flat"){ echo "selected"; }?>>Flat</option>   
                                                    <option value="Percentage" <?php if($gettestrow->coupontype=="Percentage"){ echo "selected"; }?>>Percentage</option>    
                                                </select>  
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Coupon Code <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="couponcode" value="<?= $gettestrow->couponcode ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Usage Limit (per customer) <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control" name="usagelimit" value="<?= $gettestrow->usagelimit ?>" min="1" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Discount <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control" name="discount" value="<?= $gettestrow->discount ?>" min="1" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Minimum Cart Value <span class="text-danger">*</span></label>
                                                <input type="number" class="form-control" name="minimumcartvalue" value="<?= $gettestrow->minimumcartvalue ?>" min="1" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Max Discount Amt. <small> (Not applicable for Flat)</small></label>
                                                <input type="text" class="form-control" name="maxdiscount" value="<?= $gettestrow->maxdiscount ?>">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-2">
                                                <div class="col text-end">
                                                    <a href="<?= current_url() ?>" class="btn btn-danger"> <i class="uil uil-times me-1"></i> Cancel </a>
                                                    <button type="submit" class="btn btn-success"> <i class="uil uil-file-alt me-1"></i> Save </button>
                                                </div> <!-- end col -->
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
<script src="<?= base_url() ?>new_assets/libs/parsleyjs/parsley.min.js"></script>

