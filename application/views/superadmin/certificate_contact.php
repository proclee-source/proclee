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

tbody a {
    color: #50a5f1;
    text-decoration: underline;
    border-bottom: 1px solid;
}

.tooltip {
  position: relative;
  display: inline-block;
  border-bottom: 1px dotted black;
  opacity:1!important;
}

.tooltip .tooltiptext {
  visibility: hidden;
  width: 120px;
  background-color: black;
  color: #fff;
  text-align: center;
  border-radius: 6px;
  padding: 7px;
  position: absolute;
  z-index: 1;
  top: 150%;
  left: 50%;
  margin-left: -60px;
}

.tooltip .tooltiptext::after {
  content: "";
  position: absolute;
  bottom: 100%;
  left: 50%;
  margin-left: -5px;
  border-width: 5px;
  border-style: solid;
  border-color: transparent transparent black transparent;
}

.tooltip:hover .tooltiptext {
  visibility: visible;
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
                            <h4 class="mb-0">Certificate Contact List</h4>
                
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
								if($this->session->has_userdata('propertyvrsentmsg')){
								?>
                            	<div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert">
                                	<i class="uil uil-check me-2"></i>
                                    <?= strip_tags($this->session->flashdata('propertyvrsentmsg')) ?>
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
                                <?php } ?>
                            	<div class="tab-content p-3 text-muted">
                                    <div class="tab-pane table-responsive active" id="category_list" role="tabpanel">
                                    <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                        <thead>
                                            <tr>
                                                <th>SNo.</th>
                                                <th>Order ID</th>
                                                <th>User Detail</th>
                                                <th>City</th>
                                                <th>Address</th>
                                                <th>Created_at</th>
                                                <th>Amount</th>
                                                <th>Payment Status</th>
                                                <th>Certificate Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                         <tbody>
                                            <?php $count=$counting;
                                            if(!empty($results)){
                                                foreach($results as $row){
                                            ?> 
                                            <tr>
                                                <td><?= $count ?></td>
                                                <td><?= $row->order_id ?></td>
                                                <td>
                                                    <?= $row->uname ?><br>
                                                    <?= $row->email ?><br>
                                                    <?= $row->mobile ?>
                                                </td>
                                                <td><?= $row->city ?></td>
                                                <?php if($row->addressn!=''){
                                                $add = $row->addressn; }
                                                else{
                                                $add = 'NA';}?>
                                                <td><div class="tooltip">View
                                                  <span class="tooltiptext"><?= $add ?></span>
                                                </div>
                                                </td>
                                                <td><?= $row->created_at ?></td>
                                                <td><?= $row->amount ?></td>
                                                <td><?= $row->payment_status==1?'Success':'Failed' ?></td>
                                                <td><?= $row->certificate_status==0?"<a target='_blank' href=".base_url("certificate/?".base64_encode($row->id)).">Not Generated</a>":"<a target='_blank' href=".base_url("certificate/?".base64_encode($row->id)).">Generated</a>" ?></td>
                                                <td>

                                                <a href="<?= admin_url('certificate_contact_listview').'?id='.$row->id ?>" class="btn btn-info mb-1"><i class="fa fa-eye"></i></a>

                                                <a href="<?= admin_url('formatlayoput').'?id='.$row->id ?>" class="btn btn-info"><i class="fa fa-certificate"></i></a>

                                                <!--<a href="<?= admin_url('sendsms').'?name='.$row->name.'&mobile='.$row->mobile ?>" class="btn btn-info"><i class="fa fa-sms"></i></a>-->
                                                <!--<a href="<?= admin_url('send_mail').'?name='.$row->name.'&email='.$row->email ?>" class="btn btn-info"><i class="fa fa-envelope-open-text"></i></a>-->
                                                </td>
                                            </tr>
                                            <?php $count++; } } else{ echo '<tr><td colspan="20" style="text-align: left;"> Data Not Found </td><tr>'; } ?>
                                            <tr>
                                                <td colspan="20" style="text-align: left;">
                                                <span style="display: inline-flex;"> <span style="margin-right: 10px;margin-top: 15px;"><?php echo $result_count;?></span>
                                                <?php echo '<ul class="pagination" style="margin: 0px 0; white-space: nowrap; justify-content: flex-end; margin:10px 0px 10px 0; ">'. $this->pagination->create_links().'</ul>';?> </span>
                                                </td>
                                            </tr>
                                         </tbody>
                                    </table>
                                    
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
    
    
    
    $(function () {
  $('[data-bs-toggle="tooltip"]').tooltip()
})
    </script>

