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
                        <h4 class="mb-0">City Edit</h4>
                        
                        <div class="page-title-right">
                            
                        </div>
            
                    </div>
                </div>
            </div>
            <div class="row">
            	<div class="col-12">
                	<div class="card">
                    	<div class="card-body">
                    	    
                    	        <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#category_detail" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> City Detail</span>
                                        </a>
                                    </li>
                                </ul>
                        <div class="tab-content p-3 text-muted">
                            <div class="tab-pane active" id="category_detail" role="tabpanel">
                                <form action="<?= current_url() ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="validationCustom01">City Name</label>
                                                        <input name="name" type="text" class="form-control" id="validationCustom01" placeholder="City name" value="<?= $gettestrow->name; ?>" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="validationCustom04">Image (Size : 350 X 350)</label>
                                                        <div class="drop-zone">
                                                        <input type="file" name="fileimagee" class="drop-zone__input">
                                                        <span class="drop-zone__prompt d-grid">
                                                        <?php
        												if($gettestrow->image!=""){
        													
        													echo cl_image_tag($gettestrow->image, array("height"=>180, "width"=>360, "crop"=>"scale"));
        												?>
                                                        <input type="hidden" name="oldimgmain" value="<?php echo $gettestrow->image;?>">
                                                        <?php  }else{ ?>
                                                        
                                                        <i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here
                                                        <?php } ?>
                                                        </span>
                                                      </div>
                                                    </div>
                                                </div>
                                                
                                            </div>
                                            <button class="btn btn-primary" type="submit">Submit form</button>
                                        </form>
                            </div>
                            
                        </div>
                        </div>
                    </div>
                </div>
             </div>
        </div> <!-- container-fluid -->
 </div>
                <!-- End Page-content -->
</div>                


<?php require_once('footer.php'); ?>
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>
