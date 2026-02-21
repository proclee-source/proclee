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
								if(form_error('name')){
								?>
                                <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                                	<i class="uil uil-exclamation-octagon me-2"></i>
                                    <?= strip_tags(form_error('name')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php
								}
								?>
                                
                            	<ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link <?= empty(form_error('name'))?'active':'' ?>" data-bs-toggle="tab" href="#attribute_list" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Attribute List</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link <?= !empty(form_error('name'))?'active':'' ?>" data-bs-toggle="tab" href="#add_attribute" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-plus"></i>Add Attribute</span>
                                        </a>
                                    </li>
                                    </ul>
                            	<div class="tab-content p-3 text-muted">
                                    <div class="tab-pane <?= empty(form_error('name'))?'active':'' ?>" id="attribute_list" role="tabpanel">
                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>S. no.</th>
                                                <th>Attribute Name</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
                                        <?php 
                                        $count=1;
                                        if(!empty($all_attribute)){
                                            foreach($all_attribute as $row){
                                        ?> 
                                            <tr>
                                                <td><?= $count ?></td>
                                                <td><?= $row->name ?></td>
                                                <td>
                                                <?php $main_count = get_main_count($row->id); ?>
                                                <?php if($main_count <= 0): ?>
                                                    <a href="javascript:void(0)" data-id="<?= $row->id ?>" data-html="Are you sure want to Delete this record ?" class="px-3 text-danger cat-delete"><i class="uil uil-trash-alt font-size-18"></i></a>
                                                    <?php else: ?>
                                                    <a href="javascript:void(0)" data-id="<?= $row->id ?>" data-html="Are you sure want to Delete this record ?" class="px-3 text-danger" disabled><i class="uil uil-trash-alt font-size-18"></i></a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                         <?php
                                         $count++;
                                            }
                                        }
                                         ?>
                                         </tbody>
                                    </table>
                                    
                                    </div>
                                    <div class="tab-pane <?= !empty(form_error('name'))?'active':'' ?>" id="add_attribute" role="tabpanel">
                                    	<form action="<?= base_url().'superadmin/add_attribute' ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Attribute Name</label>
                                                <input name="name" type="text" class="form-control" id="validationCustom01" placeholder="Attribute name" required>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    
                                    <button class="btn btn-primary" type="submit">Submit form</button>
                                </form>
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
	var table = $('#datatable-buttons').DataTable({
        lengthChange: false,
        buttons: ['copy', 'excel', 'pdf', 'colvis']
    });
    table.buttons().container()
        .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
    $(".dataTables_length select").addClass('form-select form-select-sm');
} );


</script>

