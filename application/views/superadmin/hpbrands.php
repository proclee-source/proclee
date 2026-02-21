<?php require_once("header.php");?>
<link href="<?=base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
<style>
table input[switch]+label{
	width: 54px;
}
table input[switch]:checked+label:after{
	left: 32px;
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
                            <h4 class="mb-0">Home Page Brand</h4>
                
                            <div class="page-title-right">
                                <!--<ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Utility</a></li>
                                    <li class="breadcrumb-item active">Starter Page</li>
                                </ol>-->
                            </div>
                
                        </div>
                    </div>
                </div>
                <!-- end page title -->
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
                                
                            	
                            	<div class="table-responsive p-3">
                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>S. no.</th>
                                                <th>Name</th>
                                                <th>Image</th>
                                                <th>Display on Home Page</th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
                                        <?php 
                                        $count=1;
                                        if(!empty($getall)){
                                            foreach($getall as $row){
                                        ?> 
                                            <tr>
                                                <td><?= $count ?></td>
                                                <td><?= $row->attribute_values ?></td>
                                                <td><?= cl_image_tag($row->image, array("height"=>100, "width"=>100, "crop"=>"scale")) ?></td>
                                                <td>
                                                <?php
                                                if($row->homepage){
												?>	
												<input value="1" data-id="<?= $row->id ?>" class="status" type="checkbox" id="status<?= $count ?>" switch="success" checked />
                                            	<label for="status<?= $count ?>" data-id="0" data-on-label="Yes" data-off-label="No"></label>
                                            	<?php
												}else{
												?>
                                                <input value="1" data-id="<?= $row->id ?>" class="status" type="checkbox" id="status<?= $count ?>" switch="success" />
                                            	<label for="status<?= $count ?>" data-on-label="Yes" data-off-label="No"></label>
                                                <?php
												}
												?>
                                                </td>
                                            </tr>
                                         <?php
                                         $count++;
                                            }
                                        }
                                         ?>
                                         </tbody>
                                    </table>
                                    <?php echo form_open(base_url().'superadmin/reviewUpdate', 'method="post" enctype="multipart/form-data" id="reviewUpdate"');?>
                                    <input type="hidden" name="reviewid" id="reviewid">
                                    <input type="hidden" name="review_status" id="review_status">
                                   <?= form_close() ?>
                                    
                                    </div>
                            </div>
                         </div>
                      </div>
                </div>
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

<?php require_once('footer.php'); ?>
<style>
.pagination{
	float:right;
}
</style>
<!-- Required datatable js -->
<script src="<?= base_url() ?>new_assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<!-- Buttons examples -->
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/jszip/jszip.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/pdfmake/build/pdfmake.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/pdfmake/build/vfs_fonts.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script>

$(document).ready(function() {
	$('.status').on('change',function(e){
		var checkbox=this;
		if(checkbox.checked){
			$(this).val('1');
		}else{
			$(this).val('0');
		}
		Swal.fire({
			title: 'Please Wait...',
			icon: 'warning',
			showConfirmButton:false
		});
		$.ajax({
			url: "<?= base_url() ?>superadmin/homepageshow",
			type:'post',
			data:{id:$(this).data('id'),value:$(this).val()},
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
	var table = $('#datatable-buttons').DataTable({
        lengthChange: false,
        buttons: ['copy', 'excel', 'pdf', 'colvis']
    });
    table.buttons().container()
        .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
    $(".dataTables_length select").addClass('form-select form-select-sm');
} );


</script>

