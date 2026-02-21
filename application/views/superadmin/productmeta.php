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
                        <h4 class="mb-0">Product Attributes</h4>
                        
                        <div class="page-title-right">
                            
                        </div>
            
                    </div>
                </div>
            </div>
            <?php require("producttop.php");?>
            <div class="row">
            	<div class="col-12">
                	<div class="card">
                    	<div class="card-body">
                        	<h2 class="card-title"><?php echo $gettestrow->name; ?> - Product</h2>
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
                                
                                
                                <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#product_attributes" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Meta Detail</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#add_product_attributes" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-plus"></i>Edit Meta</span>
                                        </a>
                                    </li>
                                    </ul>
                            	<div class="tab-content p-3 text-muted">
                                    <div class="tab-pane active" id="product_attributes" role="tabpanel">
                                        <div>
                                            <strong>Meta Title: </strong> <?= !empty($gettestrow->meta_title)?$gettestrow->meta_title:'empty' ?>
                                        </div>
                                        <div>
                                            <strong>Meta Description: </strong> <?= !empty($gettestrow->meta_desp)?$gettestrow->meta_desp:'empty' ?>
                                        </div>
                                        <div>
                                            <strong>Meta Keyword: </strong> <?= !empty($gettestrow->meta_keywords)?$gettestrow->meta_title:'empty' ?>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="add_product_attributes" role="tabpanel">
                                        <form action="<?= current_url() ?>" method="post">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Meta Title</label>
                                                <input name="meta_title" type="text" class="form-control" id="validationCustom01" placeholder="Meta Title" value="<?= $gettestrow->meta_title ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Meta Description </label>
                                                <input name="meta_desp" type="text" class="form-control" id="validationCustom01" placeholder="Meta Description " value="<?= $gettestrow->meta_desp ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Meta Title</label>
                                                <input name="meta_keywords" type="text" class="form-control" id="validationCustom01" placeholder="Meta Keywords" value="<?= $gettestrow->meta_keywords ?>" required>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <button class="btn btn-primary" type="submit">Submit Data</button>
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