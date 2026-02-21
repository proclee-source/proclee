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
.contact_desc1{
    width:10%!important;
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
                            <h4 class="mb-0">Footer</h4>
                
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
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Footer Info  List</span>
                                        </a>
                                    </li>
                                    </ul>


                            	<div class="tab-content p-3 text-muted">
                                    <div class="tab-pane active" id="category_list" role="tabpanel">
                                        <form action="<?= current_url() ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                        <?= csrftoken() ?> 
                                            <div class="mb-3">
                                                    <label class="form-label">Footer Description <span class="text-danger">*</span></label>
                                                <textarea name="footer_desc" id="desc" style="min-height:300px; width:100%"><?php echo $getrowabout->footer_desc; ?></textarea>
                                            </div>
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="mb-3">
                                                    <label class="form-label" for="validationCustom04">Footer Info 1 Image<span class="text-danger">*</span></label>
                                                    <div class="drop-zone">
                                                        <?php
                                                        $required="required";
                                                        if(isset($getrowabout->contact_desc1_img) && (!empty($getrowabout->contact_desc1_img)))
                                                        {
                                                            $img=$getrowabout->contact_desc1_img;
                                                            $img_path=base_url()."allimgs/".$getrowabout->contact_desc1_img;
                                                            // cloudinary_url($getrowabout->contact_desc1_img); 
                                                            $required="";                   
                                                        ?>
                                                    
                                                            <div class="drop-zone__thumb" data-label="<?= $img_path ?>" style="background-image:url('<?= $img_path ?>');background-size: contain;background-repeat: no-repeat;background-position: center;background-color: transparent;"></div>
                                                        <input type="hidden" name="oldimg" id="old_img" value="<?php echo $img?>">
                                                        <?php } else
                                                        {?>
                                                        <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php }?>
                                                        <input type="file" name="contact_desc1_img" id="files" class="drop-zone__input "    accept="image/*">           
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Footer Info 1 Description <span class="text-danger">*</span></label>
                                                    <textarea name="contact_desc1"  id="contact_desc1" style="height:200px;width:100%"><?php echo $getrowabout->contact_desc1; ?></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="mb-3">
                                                    <label class="form-label" for="validationCustom04">Footer Info 2 Image<span class="text-danger">*</span></label>
                                                    <div class="drop-zone">
                                                        <?php
                                                        $required="required";
                                                        if(isset($getrowabout->contact_desc2_img) && (!empty($getrowabout->contact_desc2_img)))
                                                        {
                                                            $img=$getrowabout->contact_desc2_img;
                                                            $img_path=base_url()."allimgs/".$getrowabout->contact_desc2_img;
                                                            //cloudinary_url($getrowabout->contact_desc2_img); 
                                                            $required="";                   
                                                        ?>
                                                    
                                                            <div class="drop-zone__thumb" data-label="<?= $img_path ?>" style="background-image:url('<?= $img_path ?>');background-size: contain;background-repeat: no-repeat;background-position: center;background-color: transparent;"></div>
                                                        <input type="hidden" name="oldimg" id="old_img" value="<?php echo $img?>">
                                                        <?php } else
                                                        {?>
                                                        <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php }?>
                                                        <input type="file" name="contact_desc2_img" id="files" class="drop-zone__input "    accept="image/*">
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Footer Info 2 Description <span class="text-danger">*</span></label>
                                                    <textarea name="contact_desc2" id="contact_desc2" style="height:200px;width:100% "><?php echo $getrowabout->contact_desc2; ?></textarea>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="mb-3">
                                                    <label class="form-label" for="validationCustom04">Footer Info 3 Image<span class="text-danger">*</span></label>
                                                    <div class="drop-zone">
                                                        <?php
                                                        $required="required";
                                                        if(isset($getrowabout->contact_desc3_img) && (!empty($getrowabout->contact_desc3_img)))
                                                        {
                                                            $img=$getrowabout->contact_desc3_img;
                                                            $img_path=base_url()."allimgs/".$getrowabout->contact_desc3_img;
                                                            //cloudinary_url($getrowabout->contact_desc3_img); 
                                                            $required="";                   
                                                        ?>
                                                    
                                                            <div class="drop-zone__thumb" data-label="<?= $img_path ?>" style="background-image:url('<?= $img_path ?>');background-size: contain;background-repeat: no-repeat;background-position: center;background-color: transparent;"></div>
                                                        <input type="hidden" name="oldimg" id="old_img" value="<?php echo $img?>">
                                                        <?php } else
                                                        {?>
                                                        <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php }?>
                                                        <input type="file" name="contact_desc3_img" id="files" class="drop-zone__input "    accept="image/*">
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Footer Info 3 Description <span class="text-danger">*</span></label>
                                                    <textarea name="contact_desc3" id="contact_desc3" style="height:200px;width:100% "><?php echo $getrowabout->contact_desc3; ?></textarea>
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
<style>
.mceStatusbar{
	display:none !important;
}
table.mceLayout, textarea.tinyMCE {
	width: 100% !important;
}
@media (max-width: 786px) {
	.mceToolbar td {
		display:table-row;
		float: left;
	}
	.mceToolbar td:nth-of-type(11){
		clear: left;
	}
}
</style>
<script type="text/javascript" src="<?php echo base_url()?>assets/admins/jscripts/tiny_mce/tiny_mce.js"></script>
 <script type="text/javascript">
    tinyMCE.init({
    mode : "exact",
    elements : "desc",
    theme : "advanced",
    plugins : " jbimages,autolink,lists,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template,wordcount,advlist,autosave,pramukhime",
    language : "en",
    // Theme options
    theme_advanced_buttons1 : "save,newdocument,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,formatselect,fontselect,fontsizeselect,link,unlink,anchor,image,jbimages,code,|,insertdate,inserttime,preview,|,forecolor,backcolor"
    });
    
    </script>

