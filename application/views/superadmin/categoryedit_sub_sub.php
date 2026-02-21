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
                        <h4 class="mb-0">Category Edit</h4>
                        
                        <div class="page-title-right">
                            
                        </div>
            
                    </div>
                </div>
            </div>
            <div class="row">
            	<div class="col-12">
                	<div class="card">
                    	<div class="card-body">
                        <form action="<?= current_url() ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                    <div class="row">
                                    <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="main_cat">Category Name</label>
                                                
                                                <select name="main_cat" id="main_cat" class="form-control" required>
                                                    <option value="">Select Main Category</option>
                                                    <?php foreach ($main_cat as $subname) { ?>
                                                    <option value="<?= $subname->id ?>" <?php if($subname->id == $gettestrow->main_cat){echo "selected";} ?>><?= $subname->name; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                    <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="main_cat">Category Name</label>
                                                
                                                <select name="sub_cat" id="changesub" class="form-control" required>
                                                    <option value="">Select Sub Category</option>
                                                    <?php foreach ($sub_cat as $subsubname) { ?>
                                                    <option value="<?= $subsubname->id ?>" <?php if($subsubname->id == $gettestrow->sub_cat){echo "selected";} ?>><?= $subsubname->name; ?></option>
                                                    <?php } ?>
                                                 </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Category Name</label>
                                                <input name="name" type="text" class="form-control" id="validationCustom01" placeholder="Category name" value="<?= $gettestrow->name; ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom02">Description</label>
                                               <textarea name="desp" required class="form-control" placeholder="Description" rows="5"><?= $gettestrow->desp ?></textarea>
                                               
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom03">Icon Image (Size : 200 X 200)</label>
                                                
                                                <div class="drop-zone">
                                                <!--<span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here</span>-->
                                                <input type="file" name="fileicon" class="drop-zone__input">
                                                <span class="drop-zone__prompt d-grid">
                                                <?php
												if($gettestrow->image!=""){
													echo cl_image_tag($gettestrow->image, array("height"=>50, "width"=>50, "crop"=>"scale"));
												?>
                                                <input type="hidden" name="oldimg" value="<?php echo $gettestrow->image;?>">
                                                <?php  } else { ?>
											   
												<i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here
											
												<?php } ?>
                                                </span>
                                              </div>
                                              
                                            </div>
                                        </div>
                                        
                                        
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                            <label class="form-label" for="Status">Status</label>
                                            <select class="form-control" name="status" id="Status">
                                                <option value="1" <?php if($gettestrow->status=="1"){ echo 'selected="selected"'; } ?>>Active</option>
                                                <option value="0" <?php if($gettestrow->status=="0"){ echo 'selected="selected"'; } ?>>Deactive</option>
                                                </select>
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
</div>                


<?php require_once('footer.php'); ?>
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>
<script>
function getsubcategory(value) {
	$.ajax({
		url: "<?php echo base_url() ?>superadmin/getsubcategory",
		type: "post",
		data: {catid : value},
		success: function(data) {
			$('#changesub').html(data);
		}
	});
}
</script>
