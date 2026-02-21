<?php require_once("header.php");?>
<!-- Sweet Alert-->
<link href="<?=base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
<link href="<?=base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />
<style>
table input[switch]+label{
	width: 77px;
}
table input[switch]:checked+label:after{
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
                            <h4 class="mb-0">Certificate Contact List View</h4>
                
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
                	<div class="col-6">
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
                                 <h4 class="text-center">Searched Details</h4>
                                 
                            	<div class="tab-content p-3 text-muted">
                                    <table class="col-md-6 table table-striped" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        
                                        <?php   if(!empty($results)){; ?> 
                                           <tbody>
                                               <tr class="d-flex flex-column">
                                                <td><strong>Plot. no.: </strong><?= $results->plot_no?$results->plot_no:'NA' ?></td>
                                                <td><strong>Khasra No: </strong><?= $results->khasra_no?$results->khasra_no:'NA' ?></td>
                                                <td><strong>Name: </strong><?= $results->name?$results->name:'NA' ?></td>
                                                <td><strong>Colony Name: </strong><?= $results->colony_name?$results->colony_name:'NA' ?></td>
                                                
                                                <td><strong>Area / Locality / Town: </strong><?= $results->town?$results->town:'NA' ?></td>
                                                <td><strong>Tehsil: </strong><?= $results->tehsil?$results->tehsil:'NA'?></td>
                                                <td><strong>Address: </strong><?= $results->address?$results->address:'NA'?></td>
                                                <td><strong>District: </strong><?= $results->district?$results->district:'NA' ?></td>
                                                </tr>
                                             </tbody>
                                            <?php }?>
                                        
                                    </table>
                                    
                                 </div>
                            </div>
                         </div>
                      </div>
                      <div class="col-6">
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
                                 <h4 class="text-center">Selected Details</h4>
                                 
                            	<div class="tab-content p-3 text-muted">
                                    <table class="col-md-6 table table-striped" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        
                                        <?php  if(!empty($results)){; ?> 
                                           <tbody>
                                               <tr class="d-flex flex-column">
                                                <td><strong>Plot. no.: </strong><?= isset($results->sel_plot_no)?$results->sel_plot_no:'NA' ?></td>
                                                <td><strong>Khasra No: </strong><?= isset($results->sel_khasra_no)?$results->sel_khasra_no:'NA' ?></td>
                                                <td><strong>Name: </strong><?=isset( $results->sel_name)?$results->sel_name:'NA' ?></td>
                                                <td><strong>Colony Name: </strong><?= isset($results->sel_colony_name)?$results->sel_colony_name:'NA' ?></td>
                                                <td><strong>Area / Locality / Town: </strong><?= isset($results->sel_town)?$results->sel_town:'NA' ?></td>
                                                <td><strong>Tehsil: </strong><?= $results->sel_tehsil?$results->sel_tehsil:'NA'?></td>
                                                <td><strong>Address: </strong><?= isset($results->sel_address)?$results->sel_address:'NA'?></td>
                                                <td><strong>District: </strong><?= $results->sel_district?$results->sel_district:'NA' ?></td>
                                                </tr>
                                             </tbody>
                                            <?php }?>
                                        
                                    </table>
                                    
                                 </div>
                            </div>
                         </div>
                      </div>
                </div>
                 <div class="row">
                	<div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="text-center">Certificate Details</h4>
                              	 <div class="tab-content p-3 text-muted">
                                    <table class="table table-striped" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>Public Purchase/Sale Notice</th>
                                                <th>Public Dispute Notice</th>
                                                <th>RERA Approved Projects</th>
                                                <th>Property Court Notices</th>
                                                <th>T&CP</th>
                                                <th>Action Notices</th>
                                                <th>Edit</th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
                                            <form action="<?= admin_url('statusedit') ?>" method="post">
                                                <input type="hidden" name="useid" value="<?= $results->id ?>" >
                                                <input type="hidden" name="backurl" value="<?= current_url().'?id='.$results->id ?>" >
                                            <tr>
                                                <td>
                                                    <select class="form-control" name="publicnotice">
                                                        <option value="1" <?= $results->publicnotice==1?"selected":"" ?> >Listed</option>
                                                        <option value="0" <?= $results->publicnotice==0?"selected":"" ?> >Not Listed</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control" name="publicnotice_dispute">
                                                        <option value="1" <?= $results->property_dispute==1?"selected":"" ?> >Listed</option>
                                                        <option value="0" <?= $results->property_dispute==0?"selected":"" ?> >Not Listed</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control" name="rera">
                                                        <option value="1" <?= $results->rera==1?"selected":"" ?> >Listed</option>
                                                        <option value="0" <?= $results->rera==0?"selected":"" ?> >Not Listed</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control" name="courtcase">
                                                        <option value="1" <?= $results->courtcase==1?"selected":"" ?> >Listed</option>
                                                        <option value="0" <?= $results->courtcase==0?"selected":"" ?> >Not Listed</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control" name="tncp">
                                                        <option value="1" <?= $results->tncp==1?"selected":"" ?> >Listed</option>
                                                        <option value="0" <?= $results->tncp==0?"selected":"" ?> >Not Listed</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control" name="auction">
                                                        <option value="1" <?= $results->auction==1?"selected":"" ?> >Listed</option>
                                                        <option value="0" <?= $results->auction==0?"selected":"" ?> >Not Listed</option>
                                                    </select>
                                                </td>
                                                <td><button class="btn btn-success" type="submit">Edit</button></td>
                                            </tr>
                                            </form>
                                         </tbody>
                                    </table>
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
<!-- Sweet alert init js-->
<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/parsleyjs/parsley.min.js"></script>
<!-- Plugins js -->
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>
<script>
$(document).ready(function() {
    $('.cat-delete').click(function () {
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
					$.ajax({
						url: "<?= base_url() ?>superadmin/deletecategory/"+dataid,
						type:'post',
						data:{},
						success:function(data){
							if(data!=''){
								data=jQuery.parseJSON(data);
								if(data.status==200){
									Swal.fire({
									  title: 'Deleted!',
									  text: data.msg,
									  icon: 'success'
									}).then(function (result) {
										window.location.reload();
									});
								}else if(data.status==400){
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
                    
                  } else if (
                    // Read more about handling dismissals
                    result.dismiss === Swal.DismissReason.cancel
                  ) {
                    Swal.fire({
                      title: 'Cancelled',
                      text: 'Your category is safe :)',
                      icon: 'error'
                    })
                  }
            });
	});
	$('.custom-validation').parsley();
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
			url: "<?= base_url() ?>superadmin/updatecategorystatus/",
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
	var table = $('#datatable-buttons').DataTable({
        lengthChange: false,
        buttons: ['copy', 'excel', 'pdf', 'colvis']
    });
    table.buttons().container()
        .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
    $(".dataTables_length select").addClass('form-select form-select-sm');
} );


</script>