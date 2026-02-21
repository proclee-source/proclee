<?php require_once("header.php");?>
<link href="<?=base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
<link href="<?=base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />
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
                            <h4 class="mb-0">Slider</h4>
                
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
                                <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#category_list" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Slider List</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#add_category" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-plus"></i>Add Slider</span>
                                        </a>
                                    </li>
                                    </ul>
                            	<div class="tab-content p-3 text-muted">
                                    <div class="tab-pane active" id="category_list" role="tabpanel">
                            	<div class="table-responsive p-3">
                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>S. no.</th>
                                                <th>Image</th>
                                                <th>Location</th>
                                                <th>Link</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody id="sortable-1">
                                        <?php 
                                        $count=1;
                                        if(!empty($getslider)){
                                            foreach($getslider as $row){
                                        ?> 
                                            <tr id="<?= $row->id ?>">
                                                <td><?= $count ?></td>
                                                <td><?= cl_image_tag($row->slidepic, array("height"=>60, "width"=>191, "crop"=>"scale")) ?></td>
                                                <td>
													<?php 
													if($row->app_slider == 0){ 
														echo "Desktop"; 
													}elseif($row->app_slider == 1){ 
														echo "App"; 
													}elseif($row->app_slider == 2){ 
														echo "Home Bottom Slider"; 
													} ?>
                                                </td>
                                                <td>
                                                <?php if($row->link){ ?>
                                                    <a href="<?= $row->link; ?>"><?= $row->link; ?></a>
                                                <?php } ?>
                                                </td>
                                                <td>
                                                	<a href="<?= base_url() ?>superadmin/editslider/<?= $row->id ?>" class="btn btn-info"><i class="fa fa-edit" aria-hidden="true"></i></a>

        											<a href="<?= base_url() ?>superadmin/deleteslidepic/<?= $row->id ?>" onClick="return confirm('Are you sure want to Delete this record ?');" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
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
                                    </div>
                                    <div class="tab-pane" id="add_category" role="tabpanel">
                                    	<form action="<?= current_url() ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Desktop / Mobile<span class="text-danger">*</span></label>

                                                <select class="form-control" name="app_slider" onchange="sizeshow(this.value)" required>
                                                	<option value="" hidden>Select</option>
                                                    <option value="0">Desktop Slider</option>
                                                    <option value="1">App Slider</option>
                                                    <option value="2">Home Page Bottom</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                        	<div class="mb-3">
                                                <label class="form-label">Banner Title</label>
                                                <input type="text" name="banner_title" class="form-control" placeholder="Banner Title" autocomplete="off"> 
                                        	</div>
                                        </div>
                                        <div class="col-md-6">
                                        	<div class="mb-3">
                                                <label class="form-label">Button Text</label>
                                                <input type="text" name="buttontext" class="form-control" placeholder="Button Text" autocomplete="off"> 
                                        	</div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom02">Button Link</label>
                                               <input type="text" name="banner_link" class="form-control" placeholder="Link" autocomplete="off" > 
                                               
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                        	<label class="form-label">Description</label>
                                            <textarea name="description" class="form-control" placeholder="Banner Description" autocomplete="off"> </textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom04">Image (Size : <span id="size-width"></span> X <span id="size-height"></span>) <span class="text-danger">*</span></label>
                                                <div class="drop-zone">
                                                
                                                <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here</span>
                                                <input type="file" name="file" accept="image/*" required class="drop-zone__input">
                                              </div>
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
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>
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
    <!-- Datatables -->
    <script>

    function sizeshow(id) {
        
        if(id == 0){
            
            $('#size-width').html('1600');
            $('#size-height').html('500');
            $('[name ="banner_link"]').prop('disabled',false);
            $('[name ="file"]').prop('disabled',false);


        }else if(id == 1){
            
            $('#size-width').html('500');
            $('#size-height').html('161');
            $('[name ="banner_link"]').prop('disabled',false);
            $('[name ="file"]').prop('disabled',false);


        }else if(id == 2){
            
            $('#size-width').html('1154');
            $('#size-height').html('361');
            $('[name ="banner_link"]').prop('disabled',false);
            $('[name ="file"]').prop('disabled',false);


        }

    }


    


    </script>
    <!-- /Datatables -->  

