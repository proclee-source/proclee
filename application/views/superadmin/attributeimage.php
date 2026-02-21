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
                            <h4 class="mb-0">Add Attributes</h4>
                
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
								if(form_error('attribute_value_idd')){
								?>
                                <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                                	<i class="uil uil-exclamation-octagon me-2"></i>
                                    <?= strip_tags(form_error('attribute_value_idd')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php
								}
								if(form_error('attribute_value_idd')){
								?>
                                <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                                	<i class="uil uil-exclamation-octagon me-2"></i>
                                    <?= strip_tags(form_error('attribute_value_idd')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php
								}
								if(form_error('file')){
								?>
                                <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                                	<i class="uil uil-exclamation-octagon me-2"></i>
                                    <?= strip_tags(form_error('file')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php
								}
								?>
                                
                            	<ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link <?= empty(form_error('attribute_value_idd')) && empty(form_error('attribute_value_idd')) && empty(form_error('file'))?'active':'' ?>" data-bs-toggle="tab" href="#attribute_list" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Attribute List</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link <?= !empty(form_error('attribute_value_idd')) || !empty(form_error('attribute_value_idd')) || !empty(form_error('file'))?'active':'' ?>" data-bs-toggle="tab" href="#add_attribute" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-plus"></i> Edit / Upload Attribute Image</span>
                                        </a>
                                    </li>
                                    </ul>
                            	<div class="tab-content p-3 text-muted">
                                    <div class="tab-pane <?= empty(form_error('attribute_value_idd')) && empty(form_error('attribute_value_idd')) && empty(form_error('file'))?'active':'' ?>" id="attribute_list" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Attribute Name</label>
                                                <select class="form-control" onChange="attribute_list(this.value)">
                                                	<option value="" hidden>Select</option>
													<?php foreach ($all_attributes as $value): ?>
                                                        <option value="<?= $value->id; ?>"><?=  $value->name; ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                             </div>
                                         </div>
                                        <div class="col-md-12">
                                            <div class="mb-3" id="all_values_table">
                                            
                                            </div>
                                        </div>
                                    	</div>
                                    </div>
                                    <div class="tab-pane <?= !empty(form_error('attribute_value_idd')) || !empty(form_error('attribute_value_idd')) || !empty(form_error('file'))?'active':'' ?>" id="add_attribute" role="tabpanel">
                                  <?php echo form_open(base_url().'superadmin/add_attribute_image', 'method="post" enctype="multipart/form-data" ' );?>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Attribute Name</label>
                                                <select class="form-control" onChange="attribute_value_list(this.value)" name="main_attribute_idd">
                                                	<option value="" hidden>Select</option>
													<?php foreach ($all_attributes as $value): ?>
                                                        <option value="<?= $value->id; ?>"><?=  $value->name; ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                             </div>
                                         </div>
                                         
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Attribute Name</label>
                                                <select class="form-control" name="attribute_value_idd" id="attribute_value">
                                                	<option value="" hidden>Select</option>
                                                </select>
                                             </div>
                                         </div>
                                         <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Attribute Name</label>
                                                <div class="drop-zone">
                                                <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here</span>
                                                <input type="file" name="file" class="drop-zone__input" required>
                                              </div>
                                             </div>
                                         </div>
                                         <div class="row mt-2">
                                                <div class="col text-end">
                                                    <a href="<?= current_url() ?>" class="btn btn-danger"> <i class="uil uil-times me-1"></i> Cancel </a>
                                                    <button type="submit" class="btn btn-success"> <i class="uil uil-file-alt me-1"></i> Save </button>
                                                </div> <!-- end col -->
                                            </div>
                                    </div>
                                	<?= form_close() ?>
                                    </div>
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
					window.location="<?= base_url() ?>superadmin/attribute_delete/"+dataid;
                    
                  } else if (
                    // Read more about handling dismissals
                    result.dismiss === Swal.DismissReason.cancel
                  ) {
                    Swal.fire({
                      title: 'Cancelled',
                      text: 'Your attributes is safe :)',
                      icon: 'error'
                    })
                  }
            });
	});
	$('.custom-validation').parsley();
	
} );
function attribute_list(main_attribute_id){
	$.ajax({
          type: "POST",
          url: "<?= current_url() ?>",
		  data:{main_attribute_id:main_attribute_id},
          success: function(datas){
			  $('#all_values_table').html(datas);
			  var table = $('#datatable-buttons').DataTable({
					lengthChange: false,
					buttons: ['copy', 'excel', 'pdf', 'colvis']
				});
				table.buttons().container()
					.appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
				$(".dataTables_length select").addClass('form-select form-select-sm');
          }
        });
}
function attribute_value_list(attribute_value){
	$.ajax({
		type: "GET",
		url: "<?= base_url('superadmin/attribute_value_option/') ?>"+attribute_value,
		success: function(datas){
			$('#attribute_value').html(datas);
		}
	});
}
</script>

