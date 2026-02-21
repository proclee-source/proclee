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
                        <h4 class="mb-0">Product Variation</h4>
                        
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
                                        <a class="nav-link active" data-bs-toggle="tab" href="#product_variation" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Variation List</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#add_product_variation" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-plus"></i>Add Variation</span>
                                        </a>
                                    </li>
                                    </ul>
                            	<div class="tab-content p-3 text-muted">
                                    <div class="tab-pane active" id="product_variation" role="tabpanel">
                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>S. no.</th>
                                                <th>Name</th>
                                                <th>Sale Price</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
                                        <?php 
										$count=1;
										if(!empty($gettestallvariation)){
											foreach($gettestallvariation as $row){
										?>
                                        <tr>
                                        <td><?= $count ?></td>
                                        <td><?= $row->name ?></td>
                                        <td><?= $row->saleprice ?></td>
                                        <td>
                                        	<a href="<?php echo base_url();?>superadmin/productview/<?php echo base64_encode($row->id);?>" ><i class="uil uil-pen font-size-18"></i></a>
                                        </td>
                                        </tr>
                                        <?php $count++; } }?>
                                        </tbody>
                                  </table>
                               </div>
                               <div class="tab-pane" id="add_product_variation" role="tabpanel">
                               		<div class="p-4 border-top">
                                        <?php echo form_open(base_url().'superadmin/productvariation/'.base64_encode($gettestrow->id), 'method="post" enctype="multipart/form-data" ');?>
                                        	
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="productname">Product Name <span class="text-danger">*</span></label>
                                                        <input id="productname"  name="name" value="" required type="text" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="weight">Product Weight (g) <span class="text-danger">*</span></label>
                                                        <input type="text" id="weight" name="weight" type="number" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-lg-3">

                                                    <div class="mb-3">
                                                        <label class="form-label" for="regularprice">Regular Price (Rs.) <span class="text-danger">*</span></label>
                                                        <input id="regularprice" name="regularprice" value="" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" required type="number" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">

                                                    <div class="mb-3">
                                                        <label class="form-label" for="saleprice">Sale Price (Rs.) <span class="text-danger">*</span></label>
                                                        <input  id="saleprice" name="saleprice" value="" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" required type="number" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="stock_unlimited">Stock Unlimited</label>
                                                        <input   value="1" name="stock_unlimited" id="stock_unlimited" checked onclick="stockCheck()" type="checkbox">
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="stock_qty">Stock Quntity <span class="text-danger">*</span></label>
                                                        <input  name="stock_qty" id="stock_qty" value="0" min="0" disabled required type="number" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom04">Upload Product Image (1000 X 1000) <span class="text-danger">*</span></label>
                                                <div class="drop-zone">
                                                
                                                <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here</span>
                                                <input type="file" name="file" required class="drop-zone__input">
                                              </div>
                                            </div>
                                            <div class="row mt-2">
                                                <div class="col text-end">
                                                    <a href="<?= current_url() ?>" class="btn btn-danger"> <i class="uil uil-times me-1"></i> Cancel </a>
                                                    <button type="submit" class="btn btn-success"> <i class="uil uil-file-alt me-1"></i> Save </button>
                                                </div> <!-- end col -->
                                            </div>

                                            
                                        <?php echo form_close();?>
                                    </div>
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
<!-- Plugins js -->
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>
<script>
$(document).ready(function(){
	$("form").submit(function(){
		if(parseInt($('#regularprice').val()) < parseInt($('#saleprice').val())){
			alert('Regular Price Should be greater than or equalto Sale Price!');
			return false;
		}else{
			return true;
		}
	});
});
</script>