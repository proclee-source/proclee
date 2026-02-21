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
                        <h4 class="mb-0">Product Detail</h4>
                        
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
                                <div class="row">
                                    <div class="col-xl-5">
                                        <div class="product-detail">
                                            <div class="row">
                                                <div class="col-3">
                                                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                                        <a class="nav-link active" id="product-1-tab" data-bs-toggle="pill" href="#product-1" role="tab">
                                                            <?= cl_image_tag($gettestrow->main_image, array("height"=>56, "width"=>56, "crop"=>"scale", 'class'=>'img-fluid mx-auto d-block tab-img rounded')) ?>
                                                            
                                                        </a>
                                                        <?php
														$i=2;
														if(!empty($getallimgss)){
															foreach($getallimgss as $val){
														?>
                                                        <a class="nav-link" id="product-<?= $i ?>-tab" data-bs-toggle="pill" href="#product-<?= $i ?>" role="tab">
                                                            <?= cl_image_tag($val->image, array("height"=>56, "width"=>56, "crop"=>"scale", 'class'=>'img-fluid mx-auto d-block tab-img rounded')) ?>
                                                        </a>
                                                        <?php $i++;
															}
														}
														?>
                                                    </div>
                                                </div>

                                                <div class="col-9">
                                                    <div class="tab-content position-relative" id="v-pills-tabContent">

                                                        <div class="product-wishlist">
                                                            <a href="#">
                                                                <i class="mdi mdi-heart-outline"></i>
                                                            </a>
                                                        </div>
                                                        <div class="tab-pane fade show active" id="product-1" role="tabpanel">
                                                            <div class="product-img">
                                                            	<?= cl_image_tag($gettestrow->main_image, array("height"=>257, "width"=>257, "crop"=>"scale", 'class'=>'img-fluid mx-auto d-block')) ?>
                                                            </div>
                                                        </div>
                                                        <?php
														$i=2;
														if(!empty($getallimgss)){
															foreach($getallimgss as $val){
														?>
                                                        <div class="tab-pane fade" id="product-<?= $i ?>" role="tabpanel">
                                                            <div class="product-img">
                                                                <?= cl_image_tag($val->image, array("height"=>257, "width"=>257, "crop"=>"scale", 'class'=>'img-fluid mx-auto d-block')) ?>
                                                            </div>
                                                        </div>
                                                        <?php $i++;
															}
														}
														?>
                                                        
                                                    </div>
                                                    <div class="row text-center mt-2">
                                                        <div class="col-sm-12 d-grid">
                                                            <a href="<?= base_url() ?>superadmin/productedit/<?= base64_encode($gettestrow->id) ?>" class="btn btn-primary btn-block waves-effect waves-light mt-2 me-1">
                                                                <i class="uil uil-edit me-2"></i> Edit Product
                                                            </a>
                                                        </div>
                                                        <!--<div class="col-sm-6 d-grid">
                                                            <button type="button" class="btn btn-light btn-block waves-effect  mt-2 waves-light">
                                                                <i class="uil uil-shopping-basket me-2"></i>Buy now
                                                            </button>
                                                        </div>-->
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-7">
                                        <div class="mt-4 mt-xl-3 ps-xl-4">
                                            <h5 class="font-size-14">
                                            <?php
											if(!empty($gettestrow->catid)){
												echo getablerow("tbl_category","id",$gettestrow->catid)->name;
											}
											if(!empty($gettestrow->subcatid)){
												echo ' / '.getablerow("tbl_category_sub","id",$gettestrow->subcatid)->name;
											}
											if(!empty($gettestrow->sub_subcatid)){
												echo ' / '.getablerow("tbl_category_sub_sub","id",$gettestrow->sub_subcatid)->name;
											}
											?>
                                            </h5>
                                            <h4 class="font-size-20 mb-3"><?= $gettestrow->name ?></h4>

                                            <div class="text-muted">
                                                <span class="badge bg-success font-size-14 me-1"><i class="mdi mdi-star"></i> <?= !empty($review)? $review[0]->ratings:0 ?></span> <?= !empty($review)? $review[0]->total_review:0 ?> Reviews
                                            </div>

                                            <h5 class="mt-4 pt-2"><del class="text-muted me-2">₹ <?= $gettestrow->regularprice ?></del>₹ <?= $gettestrow->saleprice ?> <?php if ($gettestrow->saleprice < $gettestrow->regularprice) { ?>
                              <?php $discountvalue = round(($gettestrow->regularprice - $gettestrow->saleprice) / $gettestrow->regularprice * 100); ?>
                              <span class="text-danger font-size-14 ms-2">
                                <?php if ($discountvalue < 1) {
                                  echo "-1";
                                } else {
                                  echo "-" . $discountvalue;
                                }  ?>%
                              Off</span>
                            <?php } ?> </h5>

                                            
                                        </div>
                                    </div>
                                </div>
                                <!-- end row -->

                                <div class="mt-4">
                                    <h5 class="font-size-14 mb-3">Product description: </h5>
                                    <div class="product-desc">
                                        <ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="desc-tab" data-bs-toggle="tab" href="#desc" role="tab">Description</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link " id="specifi-tab" data-bs-toggle="tab" href="#specifi" role="tab">Specifications</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content border border-top-0 p-4">
                                            <div class="tab-pane fade show active" id="desc" role="tabpanel">
                                                <div class="row">
                                                    <div class="col-sm-3 col-md-2">
                                                        <div>
                                                            <?= cl_image_tag($gettestrow->main_image, array("height"=>257, "width"=>257, "crop"=>"scale", 'class'=>'img-fluid mx-auto d-block')) ?>
                                                            
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-9 col-md-10">
                                                        <div class="text-muted p-2">
                                                            <?= $gettestrow->desp ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="specifi" role="tabpanel">
                                                <div class="table-responsive">
                                                    <table class="table table-nowrap mb-0">
                                                        <tbody>
                                                            <tr>
                                                                <th scope="row" style="width: 20%;">Category</th>
                                                                <td>
																<?php
                                                                if(!empty($gettestrow->catid)){
																	echo getablerow("tbl_category","id",$gettestrow->catid)->name; 
																}
																?>
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Sub Category</th>
                                                                <td>
                                                                <?php
                                                                if(!empty($gettestrow->subcatid)){
																	echo getablerow("tbl_category_sub","id",$gettestrow->subcatid)->name;
																}
																?>
                                                                </td>
                                                            </tr>
                                                            <?php 
																if(!empty($gettestrow->sub_subcatid)){
															?>
                                                            <tr>
                                                                <th scope="row">Sub Sub Category</th>
                                                                <td>
																<?= getablerow("tbl_category_sub_sub","id",$gettestrow->sub_subcatid)->name ?>
                                                                </td>
                                                            </tr>
                                                            <?php
															}
															?>
                                                            <tr>
                                                                <th scope="row">Weight</th>
                                                                <td><?= $gettestrow->weight ?></td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Status</th>
                                                                <td><?php if($gettestrow->status){ echo "Active";}else{ echo "Deactive";}?></td>
                                                            </tr>
                                                            <tr>
                                                                <th scope="row">Stock Quantity</th>
                                                                <td><?php if($gettestrow->stock_unlimited){ echo "Unlimited";}else{ echo $gettestrow->stock_qty; }?></td>
                                                            </tr>

                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4">
                                	<ul class="nav nav-tabs nav-tabs-custom" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="review-tab" data-bs-toggle="tab" href="#review" role="tab">Reviews</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link " id="order-detail-tab" data-bs-toggle="tab" href="#order-detail" role="tab">Order</a>
                                            </li>
                                        </ul>
                                     <div class="tab-content border border-top-0 p-4">
                                            <div class="tab-pane fade show active" id="review" role="tabpanel">
                                    <div class="text-muted mb-3">
                                        <span class="badge bg-success font-size-14 me-1"><i class="mdi mdi-star"></i> <?= !empty($review)? $review[0]->ratings:0 ?></span> <?= !empty($review)? $review[0]->total_review:0 ?> Reviews
                                    </div>
                                    <div class="border p-4 rounded" id="review_section">
                                        
                                    </div>
                                    
                                    </div>
                                        <div class="tab-pane fade" id="order-detail" role="tabpanel">
                                        	<div class="border p-4 rounded" id="order_section">
                                            
                                            </div>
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
<script>
$(document).ready(function(e) {
    jQuery.ajax({
		'url': "<?php echo base_url();?>superadmin/product_review/<?= $gettestrow->id ?>",
		'type' : 'GET',
		'data' : '',
		'success' : function(data){
			$('#review_section').html(data);
		}
	});
	jQuery.ajax({
		'url': "<?php echo base_url();?>superadmin/product_order_list/<?= $gettestrow->id ?>",
		'type' : 'GET',
		'data' : '',
		'success' : function(data){
			$('#order_section').html(data);
		}
	});
});
</script>