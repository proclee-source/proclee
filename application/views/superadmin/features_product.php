<?php require_once("header.php");?>
<link href="<?=base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />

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
                        <!--<h4 class="mb-0">Product List</h4>-->
                        
                        <div class="page-title-right">
                            
                        </div>
            
                    </div>
                </div>
            </div>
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
                                        <h4 class="card-title mb-4">Product List</h4>
                                        <form action="<?= current_url() ?>" method="post">
                                        <div class="table-responsive">
                                            <table class="table table-centered table-nowrap mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width: 20px;">
                                                            <div class="form-check font-size-16">
                                                                <input type="checkbox" class="form-check-input d-none" id="customCheck1">
                                                                <label class="form-check-label" for="customCheck1">&nbsp;</label>
                                                            </div>
                                                        </th>
                                                        <th>Product Image</th>
                                                        <th>Product Name</th>
                                                        <th>Category</th>
                                                        <th>Sub Category</th>
                                                        <th>Sub Sub Category</th>
                                                        <th>MRP</th>
                                                        <th>Sale Price</th>
                                                        <th>Stock Quantity</th>
                                                        <th>Status</th>
                                                        <th>View Details</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                	<?php
													$count=1;
													if(!empty($getallproduct)){
														foreach($getallproduct as $row){
													?> 
                                                    <tr>
                                                        <td>
                                                            <div class="form-check font-size-16">
                                                                <input type="checkbox" value="<?= $row->id ?>" class="form-check-input" id="customCheck2" name="fproduct[]" <?php if($row->features_product){ echo 'checked'; } ?>>
                                                                <label class="form-check-label" for="customCheck2">&nbsp;</label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                        <?= cl_image_tag($row->main_image, array("height"=>50, "width"=>50, "crop"=>"scale")); ?>
                                                        </td>
                                                        <td><?= $row->name ?></td>
                                                        <td>
                                                            <?php 
															if(!empty($row->catid)){
																$ct=explode(",",$row->catid);
																$catname=array();
																foreach ($ct as $k11) {
																	$rw=getablerow("tbl_category","id",$k11);
																	$catname[]=$rw->name;
																}
																echo implode(", ",$catname);
															}
															?>
                                                        </td>
                                                        <td>
                                                            <?php
															if(!empty($row->subcatid)){
																$ct=explode(",",$row->subcatid);
																$catname=array();
																foreach ($ct as $k11){
																	$rw=getablerow("tbl_category_sub","id",$k11);
																	$catname[]=$rw->name;
																}
																echo implode(", ",$catname);
															}
															?>
                                                        </td>
                                                        <td>
                                                        	<?php 
															if(!empty($row->sub_subcatid)){
																$ct=explode(",",$row->sub_subcatid);
																$catname=array();
																foreach ($ct as $k11) {
																	$rw=getablerow("tbl_category_sub_sub","id",$k11);
																	$catname[]=$rw->name;
																}
																echo implode(", ",$catname);
															}
															?>
                                                            
                                                        </td>
                                                        <td>
                                                            <?= $row->regularprice ?>
                                                        </td>
                                                        <td>
                                                        	<?= $row->saleprice ?>
                                                        </td>
                                                        <td>
                                                        	<?php if($row->stock_unlimited){ echo "Unlimited";}else{ echo $row->stock_qty; }?>
                                                        </td>
                                                        <td>
                                                        	<?php
															if($row->status){
															?>
															<span class="badge rounded-pill bg-soft-success font-size-12">Active</span>
                                                            <?php
                                                            }else{
															?> 
                                                            <span class="badge rounded-pill bg-soft-danger font-size-12">Deactive</span>
                                                            <?php
                                                            }
															?>
                                                        </td>
                                                        <td>
                                                            <!-- Button trigger modal -->
                                                            <a href="<?= base_url() ?>superadmin/productview/<?= base64_encode($row->id) ?>" class="btn btn-primary btn-sm btn-rounded waves-effect waves-light">
                                                                View Details
                                                            </a>
                                                        </td>
                                                    </tr>
                                                    <?php
														}
													}
													?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- end table-responsive -->
                                        <div class="row text-center my-3">
                                        	<button type="submit" class="btn btn-success btn-sm btn-rounded waves-effect waves-light">UPDATE</button>
                                        </div>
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
<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script>
$(document).ready(function(e) {
    $('.delete-product').click(function () {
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
					window.location='<?= base_url() ?>superadmin/deleteproduct/'+dataid;
                    
                  } else if (
                    // Read more about handling dismissals
                    result.dismiss === Swal.DismissReason.cancel
                  ) {
                    Swal.fire({
                      title: 'Cancelled',
                      text: 'Your Product is safe :)',
                      icon: 'error'
                    })
                  }
            });
	});
	$('.status').on('change',function(e){
		var checkbox=this;
		if(checkbox.checked){
			$(this).val('1');
		}else{
			$(this).val('2');
		}
		Swal.fire({
			title: 'Please Wait...',
			icon: 'warning',
			showConfirmButton:false
		});
		$.ajax({
			url: "<?= base_url() ?>superadmin/updateproductstatus/",
			type:'post',
			data:{id:$(this).data('id'),status:$(this).val()},
			success:function(data){
				if(data!=''){
					data=jQuery.parseJSON(data);
					if(data.status==200){
						Swal.fire({
							title: 'Success',
							text: data.msg,
							icon: 'success'
						})
					}else if(data.status==400){
						checkbox.checked = !checkbox.checked;
						Swal.fire({
							title: 'Something Went Wrong',
							text: data.msg,
							icon: 'error'
						})
					}
				}else{
					Swal.fire({
						title: 'Something Went Wrong',
						icon: 'error'
					})
				}
			}
		});
	});
});
</script>