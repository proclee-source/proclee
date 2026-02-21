<?php require_once("header.php");?>
<link href="<?=base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
<style>
.product-box{
	background-color:#FFFFFF;
}
.d-one-line{
	display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.stock {
    position: absolute;
    top: 0;
    left: 0;
	z-index:1;
	padding: 5px;
    color: #fff;
}

.product-box {
    position: relative;
}
.product-box input[switch]+label{
	width: 77px;
}
.product-box input[switch]:checked+label:after{
	left: 54px;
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
                        <h4 class="mb-0">Product List</h4>
                        
                        <div class="page-title-right">
                            
                        </div>
            
                    </div>
                </div>
            </div>
            <div class="row">
            	<div class="col-12">
                	<div class="">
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
                        	<div class="row">
								<?php 
                                $count=1; 
								//var_dump($getallproduct);
                                if(!empty($getallproduct)){
                                    foreach($getallproduct as $row){
										
                                ?>
                            	<div class="col-xl-4 col-sm-6">
                                            <div class="product-box">
                                            	
                                                	<?php 
													if($row->stock_unlimited){
														?>
                                                        <div class="stock bg-success"><strong>Stock :</strong><br>Unlimited</div>
                                                        <?php
													}else{
														if($row->stock_qty < 1){
															echo '<div class="stock bg-danger"><strong>Stock :</strong><br>Out Of Stock</div>';
														}elseif($row->stock_qty < 6){
															echo '<div class="stock bg-danger"><strong>Stock :</strong><br>'.$row->stock_qty."</div>";
														}else{
															echo '<div class="stock bg-success"><strong>Stock :</strong><br>'.$row->stock_qty.'</div>';
														}
													}?>
                                                <a href="<?= base_url() ?>superadmin/productview/<?= base64_encode($row->id) ?>">
                                                <div class="product-img pt-4 px-4 pb-2">
                                                    <?= cl_image_tag($row->main_image, array("height"=>186, "width"=>186, "crop"=>"scale","class"=>'img-fluid mx-auto d-block')); ?>
                                                    <!--<img src="<?= base_url() ?>new_assets/images/product/img-1.png" alt="" class="img-fluid mx-auto d-block">-->
                                                </div>
                                                </a>

                                                <div class="text-center product-content p-4">

                                                    <h5 class="mb-1"><a href="#" class="text-dark d-one-line"><?= $row->name ?></a></h5>
                                                    <!--<p class="text-muted font-size-13">Gray, Shoes</p>-->
                                                    <div>
                                                    	<?php
														if($row->status){
														?>	
														<input value="1" data-id="<?= $row->id ?>" class="status" type="checkbox" id="status<?= $count ?>" switch="success" checked />
														<label for="status<?= $count ?>" data-id="0" data-on-label="Active" data-off-label="Deactive"></label>
														<?php
														}else{
														?>
														<input value="1" data-id="<?= $row->id ?>" class="status" type="checkbox" id="status<?= $count ?>" switch="success" />
														<label for="status<?= $count ?>" data-on-label="Active" data-off-label="Deactive"></label>
														<?php
														}
														?>
                                                    </div>

                                                    <h5 class="mt-3 mb-0"><span class="text-muted me-2"><del>₹ <?= $row->regularprice ?></del></span> ₹ <?= $row->saleprice ?></h5>
                                                    

                                                    <ul class="list-inline mb-0 text-muted product-color">
                                                        <li class="list-inline-item">
                                                            <a href="<?= base_url() ?>superadmin/productedit/<?= base64_encode($row->id) ?>"><i class="mdi mdi-24px mdi-pencil-outline text-primary"></i></a>
                                                        </li>
                                                        <li class="list-inline-item">
                                                            <a class="delete-product" href="javascript:void(0)" data-id="<?= $row->id ?>"  data-html="Are you sure want to Delete this Product ?"><i class="mdi mdi-24px mdi-trash-can-outline text-danger"></i></a>
                                                        </li>
                                                        <li class="list-inline-item">
                                                            <a href="<?= base_url() ?>superadmin/productview/<?= base64_encode($row->id) ?>"><i class="mdi mdi-24px mdi-eye text-success"></i></a>
                                                        </li>
                                                    </ul>

                                                </div>
                                            </div>
                                        </div>
                                        <?php
									$count++;
									}
								}
								?>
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