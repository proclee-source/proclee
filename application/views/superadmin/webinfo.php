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
                            <h4 class="mb-0">Website Setting</h4>
                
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
                                        	<label class="form-label">Email <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="email" value="<?php echo $getrow->email;?>" autocomplete="off" required>
                                        </div>
                                        <div class="mb-3">
                                        	<label class="form-label">Contact number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="contact" value="<?php echo $getrow->contact;?>" autocomplete="off" required >
                                        </div>
                                        <div class="mb-3">
                                        	<label class="form-label">Whatsapp number <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="whatsapp_number" value="<?php echo $getrow->whatsapp_number;?>" autocomplete="off" required >
                                        </div>
                                        <div class="mb-3">
                                        	<label class="form-label">Address <span class="text-danger">*</span></label>
                                            <textarea class="form-control" name="addr" autocomplete="off" rows="3" required><?php echo $getrow->addr;?></textarea>
                                        </div>
                                        
                                        <div class="mb-3">
                                        	<label class="form-label">Website Logo (Size : 270 X 64) </label>
                                            <div class="drop-zone">
                                                
                                                <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here</span>
                                                <input type="file" name="logo" accept="image/*" class="drop-zone__input">
                                              </div>
                                        </div>
                                        <div class="mb-3">
											<?php
                                            if($getrow->logo!=""){ ?>
                                                <img src="<?=base_url()."allimgs/home_images/banner/".$getrow->logo ?>" class="img-fluid" alt="Proclee Logo">
                                                
                                           <?php }else{
                                                $pimage=base_url()."assets/admins/img/user.png";
                                            }     
                                            ?>
                                            <!--<img  src="<?php echo $pimage; ?>" id="blah" class="img-thumbnail">  -->
                                            <input type="hidden" name="oldimg" value="<?php echo $getrow->logo;?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                    	<div class="mb-3">
                                        	<label class="form-label">Facebook</label>
                                            <input type="text" class="form-control" name="facebook" value="<?php echo $getrow->facebook;?>" autocomplete="off">
                                        </div>
                                    	<div class="mb-3">
                                        	<label class="form-label">Linkedin</label>
                                            <input type="text" class="form-control" name="linkedin" value="<?php echo $getrow->linkedin;?>" autocomplete="off">
                                        </div>
                                    	<div class="mb-3">
                                        	<label class="form-label">Twitter</label>
                                            <input type="text" class="form-control" name="twitter" value="<?php echo $getrow->twitter;?>" autocomplete="off">
                                        </div>
                                    	<div class="mb-3">
                                        	<label class="form-label">Instagram </label>
                                            <input type="text" class="form-control" name="instagram" value="<?php echo $getrow->instagram;?>" autocomplete="off">
                                        </div>
                                    	<div class="mb-3">
                                        	<label class="form-label">Youtube Channel</label>
                                            <input type="text" class="form-control" name="youtube" value="<?php echo $getrow->youtube;?>" autocomplete="off">
                                        </div>
                                    	<div class="mb-3">
                                        	<label class="form-label">Pinterest</label>
                                            <input type="text" class="form-control" name="pinterest" value="<?php echo $getrow->pinterest;?>" autocomplete="off">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">View Document Fees</label>
                                            <input type="text" class="form-control" name="view_document_amount" value="<?php echo $getrow->view_document_amount;?>" autocomplete="off">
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
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>
