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
                        <h4 class="mb-0">Edit Product</h4>
                        
                        <div class="page-title-right">
                            
                        </div>
            
                    </div>
                </div>
            </div>
            <div class="row">
            	<div class="col-12">
                
                	<div id="addproduct-accordion" class="custom-accordion">
                            <div class="card">
                                <a href="#addproduct-billinginfo-collapse" class="text-dark" data-bs-toggle="collapse" aria-expanded="true" aria-controls="addproduct-billinginfo-collapse">
                                    <div class="p-4">

                                        <div class="d-flex align-items-center">
                                            <div class="me-3">
                                                <div class="avatar-xs">
                                                    <div class="avatar-title rounded-circle bg-soft-primary text-primary">
                                                        01
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex-1 overflow-hidden">
                                                <h5 class="font-size-16 mb-1">Product Info</h5>
                                                <p class="text-muted text-truncate mb-0">Fill all information below</p>
                                            </div>
                                            <i class="mdi mdi-chevron-up accor-down-icon font-size-24"></i>
                                        </div>

                                    </div>
                                </a>

                                <div id="addproduct-billinginfo-collapse" class="collapse show" data-bs-parent="#addproduct-accordion">
                                    <div class="p-4 border-top">
                                        <?php echo form_open(base_url().'superadmin/productedit/'.base64_encode($gettestrow->id), 'method="post" enctype="multipart/form-data" ' );?>
                                        	<div class="row">
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label control-label" for="catid">Select Category <span class="text-danger">*</span></label>
                                                        <select class="form-control select2"  name="catid" id="catid" onchange="getallsub()" required>
                                                            <option>Select</option>
                                                            <?php 
															if(!empty($getcategory)){
																foreach($getcategory as $row){
															?> 
                                                            <option value="<?php echo $row->id; ?>" <?php if($row->id == $gettestrow->catid){ echo "selected";} ?>><?php echo $row->name;?></option> 
                                                            <?php } }?>   
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label control-label" for="subcatid">Select Sub Category</label>

                                                        <select class="form-control select2" name="subcatid" id="subcatid" onchange="getallsub_sub()">
                                                            <option>Select</option>
                                                            <?php 
															if(!empty($getcategory_sub)){
																foreach($getcategory_sub as $row){
															?>    
															<option value="<?php echo $row->id; ?>" <?php if($row->id == $gettestrow->subcatid){ echo "selected";} ?>><?php echo $row->name;?></option> 
															<?php } }?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="mb-3">
                                                        <label class="form-label control-label" for="subsubcatid">Select Sub Sub Category</label>

                                                        <select class="form-control select2"  name="sub_subcatid" id="subsubcatid">
                                                            <option>Select</option>
                                                            <?php 
															if(!empty($getcategory_sub_sub)){
																foreach($getcategory_sub_sub as $row){
															?>    
															<option value="<?php echo $row->id; ?>" <?php if($row->id == $gettestrow->sub_subcatid){ echo "selected";} ?>><?php echo $row->name;?></option> 
															<?php } }?> 
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-8">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="productname">Product Name <span class="text-danger">*</span></label>
                                                        <input id="productname"  name="name"  value="<?= $gettestrow->name ?>" required type="text" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="weight">Product Weight (g) <span class="text-danger">*</span></label>
                                                        <input id="weight" value="<?= $gettestrow->weight ?>" name="weight" type="text" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="desc">Product Description</label>
                                                <textarea class="form-control" name="desp" id="desc" rows="4" style="height:400px;"><?= $gettestrow->desp; ?></textarea>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-3">

                                                    <div class="mb-3">
                                                        <label class="form-label" for="regularprice">Regular Price (Rs.) <span class="text-danger">*</span></label>
                                                        <input id="regularprice" name="regularprice" value="<?= $gettestrow->regularprice ?>" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" required type="number" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-lg-3">

                                                    <div class="mb-3">
                                                        <label class="form-label" for="saleprice">Sale Price (Rs.) <span class="text-danger">*</span></label>
                                                        <input  id="saleprice" name="saleprice" value="<?= $gettestrow->saleprice ?>" onkeypress="return event.charCode >= 48 &amp;&amp; event.charCode <= 57" required type="number" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="statuss">Status</label>
                                                        <select class="form-control" name="status" id="statuss">
                                                            <option value="1" <?php if($gettestrow->status=="1"){ echo 'selected="selected"'; } ?>>Active</option>
                                                            <option value="0" <?php if($gettestrow->status=="0"){ echo 'selected="selected"'; } ?>>Deactive</option>
                                                            </select>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="stock_unlimited">Stock Unlimited</label>
                                                        <input   value="1" name="stock_unlimited" id="stock_unlimited" <?php if($gettestrow->stock_unlimited) { echo "checked"; }?> onclick="stockCheck()" type="checkbox">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="stock_qty">Stock Quntity <span class="text-danger">*</span></label>
                                                        <input  name="stock_qty" id="stock_qty" value="<?php echo $gettestrow->stock_qty; ?>" min="0" <?php if($gettestrow->stock_unlimited) { echo "disabled"; }?> required type="number" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom04">Upload Product Image (1000 X 1000) <span class="text-danger">*</span></label>
                                                <div class="drop-zone">
                                                
                                                <span class="drop-zone__prompt d-grid">
                                                    <?php echo cl_image_tag($gettestrow->main_image, array("height"=>100, "width"=>100, "crop"=>"scale")); ?>
                                                </span>
                                                <input type="file" name="file" class="drop-zone__input" >
                                              </div>
                                              <input type="hidden" name="old-img" value="<?= $gettestrow->main_image; ?>">
                                            <br>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom04">Upload Hover Product Image (1000 X 1000) <span class="text-danger">*</span></label>
                                                <div class="drop-zone">
                                                
                                                <span class="drop-zone__prompt d-grid">
                                                    <?php echo cl_image_tag($gettestrow->hover_image, array("height"=>100, "width"=>100, "crop"=>"scale")); ?>
                                                </span>
                                                <input type="file" name="hoverfile" class="drop-zone__input" >
                                              </div>
                                              <input type="hidden" name="old-hover-img" value="<?= $gettestrow->hover_image; ?>">
                                            <br>
                                            </div>
                                            
                                            <div class="row mt-2">
                                                <div class="col text-end">
                                                    <a href="<?= base_url('superadmin/product') ?>" class="btn btn-danger"> <i class="uil uil-times me-1"></i> Cancel </a>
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
            
       </div> <!-- container-fluid -->
 </div>
                <!-- End Page-content -->
</div>                


<?php require_once('footer.php'); ?>
<!-- init js -->
<script src="assets/js/pages/ecommerce-add-product.init.js"></script>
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
function getallsub()
    {   
    var countries = [];
    $.each($("#catid option:selected"), function(){            
    countries.push($(this).val());
    });
    var catid=countries.join(",");
    var data1='catid='+catid; 
    jQuery.ajax({
    'url': "<?php echo base_url();?>superadmin/getallsub",
    'type' : 'GET',
    'data' : data1,
    'success' : function(data){  

    

    document.getElementById('subcatid').innerHTML=data;

    document.getElementById('subsubcatid').innerHTML="";

    } 
    }); 
    }

    function getallsub_sub()
    {   
    var countries = [];
    $.each($("#subcatid option:selected"), function(){            
    countries.push($(this).val());
    });
    var subcatid=countries.join(",");
   
    var data1='subcatid='+subcatid; 
    jQuery.ajax({
    'url': "<?php echo base_url();?>superadmin/getallsub_sub",
    'type' : 'GET',
    'data' : data1,
    'success' : function(data){  
    document.getElementById('subsubcatid').innerHTML=data;
} 
    }); 
    }

   
    function stockCheck()
    {
     if(document.getElementById("stock_unlimited").checked == true)
      {
      document.getElementById("stock_qty").disabled=true;    
      document.getElementById("stock_qty").value=0;
      }
      else
      {
      document.getElementById("stock_qty").disabled=false;    
      }
    }
	
</script>
<style>
    .mceStatusbar { display:none !important;}
    table.mceLayout, textarea.tinyMCE { width: 100% !important;}

    @media (max-width: 786px) {
    .mceToolbar td {display:table-row;float: left;}
    .mceToolbar td:nth-of-type(11){clear: left;}
    }
    </style>


    <script type="text/javascript" src="<?php echo base_url()?>assets/admins/jscripts/tiny_mce/tiny_mce.js"></script>
    <script type="text/javascript">
    tinyMCE.init({
    mode : "exact",
    elements : "desc,desp_hindi",
    theme : "advanced",
    language : "en",
    // Theme options
    theme_advanced_buttons1 : "bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,formatselect,fontselect,fontsizeselect,link,unlink,anchor,image,jbimages,code,|,forecolor,backcolor"
    });
	
    </script>