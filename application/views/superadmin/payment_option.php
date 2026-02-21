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
                                        <h4 class="card-title mb-4">Payment Option</h4>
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
                                                        <th>Product Name</th>
                                                        <th>Add Date</th>
                                                        <th>Last Update</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                	<?php
													$count=1;
													if(!empty($payment_option)){
														foreach($payment_option as $row){
													?> 
                                                    <tr>
                                                        <td>
                                                            <div class="form-check font-size-16">
                                                                <input type="checkbox" value="<?= $row->id ?>" class="form-check-input" id="customCheck2" name="fproduct[]" <?php if($row->status){ echo 'checked'; } ?>>
                                                                <label class="form-check-label" for="customCheck2">&nbsp;</label>
                                                            </div>
                                                        </td>
                                                        <td><?= $row->payment_name ?></td>
                                                        <td><?= date('d-m-Y h:i A',strtotime($row->insert_datetime)) ?></td>
                                                        <td><?= date('d-m-Y h:i A',strtotime($row->lastupdate_datetime)) ?></td>
                                                        <td>
                                                            <?php
                                                            if($row->status){
                                                            ?>
                                                            <span class='badge rounded-pill font-size-12 bg-soft-success'>Activate</span>
                                                            <?php
                                                            }else{
                                                            ?>
                                                            <span class='badge rounded-pill font-size-12 bg-soft-danger'>Deactivate</span>
                                                            <?php
                                                            }
                                                            ?>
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