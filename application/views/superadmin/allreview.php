<?php require_once("header.php");?>
<style>
table input[switch]+label{
	width: 77px;
}
table input[switch]:checked+label:after{
	left: 54px;
}
.top-header-order .card.active{
	background-color:#5b73e8;
}
.top-header-order .card.active .card-title{
	color:#FFFFFF;
}
.top-header-order .card-title{
	color:#495057;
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
                            <h4 class="mb-0">Review</h4>
                
                            <div class="page-title-right">
                                <!--<ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Utility</a></li>
                                    <li class="breadcrumb-item active">Starter Page</li>
                                </ol>-->
                            </div>
                
                        </div>
                    </div>
                </div>
                <?php
				require('allreview-top-tab.php');
				?>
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
                                        <a class="nav-link active" data-bs-toggle="tab" href="#review_list" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Review List</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#add_review" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-plus"></i>Add Review</span>
                                        </a>
                                    </li>
                                </ul>
                            	<div class="tab-content p-3 text-muted">
                                    <div class="tab-pane active" id="review_list" role="tabpanel">
                                    	<div class="table-responsive p-3">
                                            <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th>S. no.</th>
                                                        <th>Product</th>
                                                        <th>Customer</th>
                                                        <th>Rating</th>
                                                        <th>Review</th>
                                                        <th>Review Date Time</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                
                                                <tbody>
                                                <?php 
                                                $count=1;
                                                if(!empty($getallreview)){
                                                    foreach($getallreview as $row){
                                                ?> 
                                                    <tr>
                                                        <td><?= $count ?></td>
                                                        <td>
        												<?php $rw=getablerow("tbl_product","id",$row->product_id); ?>      
            <a href="<?php echo base_url().'product/'.$rw->slug;?>" target="_blank"> <?php echo $rw->name;?> </a>
                                                        </td>
                                                        <td>
        													<?php $rw11=getablerow("tbl_customer","id",$row->custid); echo $rw11->name." (".$rw11->mobile.")"; ?>
                                                        </td>
                                                        <td>
                                                        <?php 
        												$rate=$row->rating;
        													for($i=1;$i<=$rate;$i++){
        														echo '<i class="fa fa-star" aria-hidden="true"></i>'; 
        													}
        												?>
        												</td>
                                                        <td>
                                                        <?php echo $row->reviews;?>
                                                        </td>
                                                        <td>
                                                        <?php echo date("d M Y h:i A",strtotime($row->reviewdate));?>
                                                        </td>
                                                        <td>
                                                        	<?php
        													if($row->review_status=="0"){
        													?>	
                                                            <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Pending</button>
                                                            <?php
        													}else if($row->review_status=="1"){
        													?>
                                                            <button type="button" class="btn btn-success btn-sm waves-effect waves-light">Accepted</button>
                                                            <?php
        													}elseif($row->review_status=="2"){
        													?>
                                                            <button type="button" class="btn btn-danger btn-sm waves-effect waves-light">Declined</button>
                                                            <?php	
        													}
        													?>
                                                        </td>
                                                        <td>
                                                        	<div class="btn-group mt-2" role="group" aria-label="Basic example">
                                                            <?php
        													if($row->review_status=="0"){
        													?>	
                                                            <button type="button" class="btn btn-success" onClick="$('#reviewid').val('<?= $row->id ?>');$('#review_status').val('1');$('#reviewUpdate').submit();"><i class="uil uil-check"></i> Accepted</button>
                                                            <button type="button" class="btn btn-danger" onClick="$('#reviewid').val('<?= $row->id ?>');$('#review_status').val('2');$('#reviewUpdate').submit();"><i class="uil uil-exclamation-octagon"></i> Declined</button>
                                                            <?php
        													}else if($row->review_status=="1"){
        													?>
                                                            <button type="button" class="btn btn-primary" onClick="$('#reviewid').val('<?= $row->id ?>');$('#review_status').val('0');$('#reviewUpdate').submit();"><i class="uil uil-exclamation-triangle"></i> Pending</button>
                                                            <button type="button" class="btn btn-danger" onClick="$('#reviewid').val('<?= $row->id ?>');$('#review_status').val('2');$('#reviewUpdate').submit();"><i class="uil uil-exclamation-octagon"></i> Declined</button>
                                                            <?php
        													}elseif($row->review_status=="2"){
        													?>
                                                            <button type="button" class="btn btn-primary" onClick="$('#reviewid').val('<?= $row->id ?>');$('#review_status').val('0');$('#reviewUpdate').submit();"><i class="uil uil-exclamation-triangle"></i> Pending</button>
                                                            <button type="button" class="btn btn-success" onClick="$('#reviewid').val('<?= $row->id ?>');$('#review_status').val('1');$('#reviewUpdate').submit();"><i class="uil uil-check"></i> Accepted</button>
                                                            <?php	
        													}
        													?>
                                                        </div>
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
                                    <div class="tab-pane" id="add_review" role="tabpanel">
                                        <form action="<?= current_url() ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="validationCustom01">Select Product</label>
                                                        <select name="product" class="form-control" required>
                                                            <option>Select Product</option>
                                                            <?php
                                                            if(isset($all_product) && !empty($all_product)){
                                                                foreach($all_product as $val){
                                                                    ?>
                                                                    <option value="<?= $val->id ?>"><?= $val->name ?></option>
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="validationCustom02">Select user</label>
                                                       <select name="custid" class="form-control" required>
                                                            <?php
                                                            if(isset($all_customer) && !empty($all_customer)){
                                                                foreach($all_customer as $val){
                                                                    ?>
                                                                    <option value="<?= $val->id ?>"><?= $val->name ?></option>
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                        </select>
                                                       
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom02">Rating</label>
                                                <div class="form-group">
                                                    <div id="rating_div">
                                                        <div class="star-rating">
                                                            <span class="fa divya fa-star" data-rating="1" style="font-size:20px;"></span>
                                                            <span class="far fa-star" data-rating="2" style="font-size:20px;"></span>
                                                            <span class="far fa-star" data-rating="3" style="font-size:20px;"></span>
                                                            <span class="far fa-star" data-rating="4" style="font-size:20px;"></span>
                                                            <span class="far fa-star" data-rating="5" style="font-size:20px;"></span>
                                                            <input type="hidden" name="rating" class="rating-value" value="1">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom02">Review</label>
                                                <textarea name="review"  class="form-control" required></textarea>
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
<script src="<?= base_url() ?>new_assets/libs/parsleyjs/parsley.min.js"></script>
<script>
$(document).ready(function() {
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


var $star_rating = $('.star-rating .fa-star');

var SetRatingStar = function() {

  return $star_rating.each(function() {

    if (parseInt($star_rating.siblings('input.rating-value').val()) >= parseInt($(this).data('rating'))) {

     return $(this).removeClass('far').addClass('fa');

    } else {

     	return $(this).removeClass('fa').addClass('far');

    }

  });

};



$star_rating.on('click', function() {

  $star_rating.siblings('input.rating-value').val($(this).data('rating'));

  return SetRatingStar();

  alert('hello');

});





$(document).ready(function() {

	SetRatingStar();

});



</script>

