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
                            <h4 class="mb-0">Shipping Detail</h4>
                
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
                                <?php echo form_open(current_url(), 'method="post" enctype="multipart/form-data"');?>
                                <div class="row">
                                	<div class="col-md-6">
                                    	<div class="mb-3">
                                        	<label class="form-label">Minimum Amount <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="minimum_amt" value="<?php echo $getrow->minimum_amt;?>" autocomplete="off" required>
                                        </div>
                                    </div>
                                	<div class="col-md-6">
                                    	<div class="mb-3">
                                        	<label class="form-label">Fine <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="fine_amt" value="<?php echo $getrow->fine_amt;?>" autocomplete="off" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12 my-3 text-center">
                                    	<button type="submit" class="btn btn-success">UPDATE</button>
                                    </div>
                                </div>
                                <?php echo form_close();?>
                            </div>
                         </div>
                      </div>
                </div>
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

<?php require_once('footer.php'); ?>
