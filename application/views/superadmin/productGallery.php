<?php require_once("header.php");?>

<link href="<?=base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
<link href="<?=base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />
<style>
#product_gallery .card{
	max-height: 154px;
	max-height: 154px;
    overflow: hidden;
    display: flex;
    justify-content: center;
}
#product_gallery .product_gallery-delete a {
    display: inline-block;
    width: 40px;
    height: 40px;
    border: 2px solid #f6f6f6;
    line-height: 38px;
    border-radius: 50%;
    text-align: center;
    color: #adb5bd;
    background-color: red;
}
#product_gallery .product_gallery-delete {
    position: absolute;
    top: 7px;
    right: 7px;
    z-index: 9;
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
                        <h4 class="mb-0">Product Gallery</h4>
                        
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
                                        <a class="nav-link active" data-bs-toggle="tab" href="#product_gallery" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Gallery List</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#add_product_gallery" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-plus"></i>Add Gallery</span>
                                        </a>
                                    </li>
                                    </ul>
                            	<div class="tab-content p-3 text-muted">
                                    <div class="tab-pane active" id="product_gallery" role="tabpanel">
                                    	<div class="row">
                                    	<?php 
										if(!empty($getallimgss)){
											foreach ($getallimgss as $key ) {
										?>
                                        	<div class="col-md-3 col-sm-4 col-6">
                                            	<div class="card">
                                                <div class="product_gallery-delete">
                                                            <a href="javascript:void(0)" data-id="<?= base64_encode($key->id) ?>" data-html="Are you sure want to remove this image ?">
                                                                <i class="mdi mdi-close text-white"></i>
                                                            </a>
                                                        </div>
                                                	<?php echo cl_image_tag($key->image, array( "crop"=>"scale",'class'=>'card-img-top')); ?>
                                                </div>
                                            </div>	
                                        <?php
											}
										}
										?>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="add_product_gallery" role="tabpanel">
                                    	<div class="p-4 border-top">
                                        <?php echo form_open(base_url().'superadmin/productGallery/'.base64_encode($gettestrow->id), 'method="post" enctype="multipart/form-data" class=""');?>
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom04">Upload Product Image (1000 X 1000) <span class="text-danger">*</span></label>
                                                <div class="drop-zone">
                                                
                                                <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here</span>
                                                <input type="file" name="files[]" multiple required class="drop-zone__input">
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
<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script>
$(document).ready(function(e) {
    $('.product_gallery-delete a').click(function () {
			var dataid=$(this).data('id');
			Swal.fire({
                title: 'Are you sure?',
                text: $(this).data('html'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel!',
                confirmButtonClass: 'btn btn-success mt-2',
                cancelButtonClass: 'btn btn-danger ms-2 mt-2',
                buttonsStyling: false
            }).then(function (result) {
                if (result.value) {
					Swal.fire({
						title: 'Please Wait...',
						icon: 'warning',
						showConfirmButton:false
					})
					window.location='<?php echo base_url();?>superadmin/removeimg/'+dataid;
                    
                  } else if (
                    // Read more about handling dismissals
                    result.dismiss === Swal.DismissReason.cancel
                  ) {
                    Swal.fire({
                      title: 'Cancelled',
                      text: 'Your image is safe :)',
                      icon: 'error'
                    })
                  }
            });
	});
});
</script>