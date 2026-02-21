<?php require_once("header.php");?>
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
            <h4 class="mb-0">Customer Profile</h4>

            <!--<div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Contacts</a></li>
                    <li class="breadcrumb-item active">Profile</li>
                </ol>
            </div>-->

        </div>
    </div>
</div>
<!-- end page title -->
                <div class="row mb-4">
                    <div class="col-xl-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <div class="text-center">
                                    <!--<div class="dropdown float-end">
                                        <a class="text-body dropdown-toggle font-size-18" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                            <i class="uil uil-ellipsis-v"></i>
                                        </a>

                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a class="dropdown-item" href="#">Edit</a>
                                            <a class="dropdown-item" href="#">Action</a>
                                            <a class="dropdown-item" href="#">Remove</a>
                                        </div>
                                    </div>-->
                                    <div class="clearfix"></div>
                                    <div>
                                    <?= cl_image_tag($cus_detail->profilepic, array("class"=>'avatar-lg rounded-circle img-thumbnail')); ?>
                                    </div>
                                    <h5 class="mt-3 mb-1"><?= $cus_detail->name ?></h5>

                                    <div class="mt-4">
                                        <button type="button" class="btn btn-light btn-sm"><i class="uil uil-envelope-alt me-2"></i> Message</button>
                                    </div>
                                </div>

                                <hr class="my-4">

                                <div class="text-muted">
                                    <!--<h5 class="font-size-16">About</h5>
                                    <p>Hi I'm Marcus,has been the industry's standard dummy text To an English person, it will seem like simplified English, as a skeptical Cambridge.</p>-->
                                    <div class="table-responsive mt-4">
                                        <div>
                                            <p class="mb-1">Name :</p>
                                            <h5 class="font-size-16"><?= $cus_detail->name ?></h5>
                                        </div>
                                        <div class="mt-4">
                                            <p class="mb-1">Mobile :</p>
                                            <h5 class="font-size-16"><?= $cus_detail->mobile ?></h5>
                                        </div>
                                        <?php
										if(!empty($cus_detail->bill_email)){
										?>
                                        <div class="mt-4">
                                            <p class="mb-1">E-mail :</p>
                                            <h5 class="font-size-16"><?= $cus_detail->bill_email ?></h5>
                                        </div>
                                        <?php
										}
										?>
                                        <div class="mt-4">
                                            <p class="mb-1">Location :</p>
                                            <h5 class="font-size-16"><?= $cus_detail->bill_address.', '.$cus_detail->bill_city.', '.$cus_detail->bill_state.' ( '.$cus_detail->bill_pincode.' )' ?></h5>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-8">
                        <div class="card mb-0">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#about" role="tab">
                                        <i class="uil uil-user-circle font-size-20"></i>
                                        <span class="d-none d-sm-block">About</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#order" role="tab">
                                        <i class="uil uil-clipboard-notes font-size-20"></i>
                                        <span class="d-none d-sm-block">Order</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#review" role="tab">
                                        <i class="uil uil-envelope-alt font-size-20"></i>
                                        <span class="d-none d-sm-block">Review</span>
                                    </a>
                                </li>
                            </ul>
                            <!-- Tab content -->
                            <div class="tab-content p-4">
                                <div class="tab-pane active" id="about" role="tabpanel">
                                	<div class="row">
                                    	<div class="col-12">
                                        	<h5 class="font-size-16 mb-3">Order</h5>
                                        </div>
                                    	<div class="col-md-6 col-xl-3">
                                        	<div class="card">
                                            	<div class="card-body">
                                                	<h5 class="font-size-16 mb-3 text-center">Total Order</h5>
                                                    <h6 class="text-center">
													<?php
													$allorder=getallcondition('tbl_order','custid',$cus_detail->id);
													echo count($allorder);
													?>
													</h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                        	<div class="card">
                                            	<div class="card-body">
                                                	<h5 class="font-size-16 mb-3 text-center">Order Pending Confirmation</h5>
                                                    <h6 class="text-center">
													<?php
													$allorder=getallconditiondata('tbl_order',array('custid'=>$cus_detail->id,'status'=>1));
													echo count($allorder);
													?>
													</h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                        	<div class="card">
                                            	<div class="card-body">
                                                	<h5 class="font-size-16 mb-3 text-center">Order Processing</h5>
                                                    <h6 class="text-center">
													<?php
													$allorder=getallconditiondata('tbl_order',array('custid'=>$cus_detail->id,'status'=>2));
													echo count($allorder);
													?>
													</h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                        	<div class="card">
                                            	<div class="card-body">
                                                	<h5 class="font-size-16 mb-3 text-center">Order Shipped</h5>
                                                    <h6 class="text-center">
													<?php
													$allorder=getallconditiondata('tbl_order',array('custid'=>$cus_detail->id,'status'=>3));
													echo count($allorder);
													?>
													</h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                        	<div class="card">
                                            	<div class="card-body">
                                                	<h5 class="font-size-16 mb-3 text-center">Order Delivered</h5>
                                                    <h6 class="text-center">
													<?php
													$allorder=getallconditiondata('tbl_order',array('custid'=>$cus_detail->id,'status'=>4));
													echo count($allorder);
													?>
													</h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                        	<div class="card">
                                            	<div class="card-body">
                                                	<h5 class="font-size-16 mb-3 text-center">Order Failed</h5>
                                                    <h6 class="text-center">
													<?php
													$allorder=getallconditiondata('tbl_order',array('custid'=>$cus_detail->id,'status'=>6));
													echo count($allorder);
													?>
													</h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                    	<div class="col-12">
                                        	<h5 class="font-size-16 mb-3">Review</h5>
                                        </div>
                                    	<div class="col-md-6 col-xl-3">
                                        	<div class="card">
                                            	<div class="card-body">
                                                	<h5 class="font-size-16 mb-3 text-center">Total Review</h5>
                                                    <h6 class="text-center">
													<?php
													$allorder=getallconditiondata('tbl_order_details',array('custid'=>$cus_detail->id,'reviews!='=>''));
													echo count($allorder);
													?>
													</h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                        	<div class="card">
                                            	<div class="card-body">
                                                	<h5 class="font-size-16 mb-3 text-center">Pending Review</h5>
                                                    <h6 class="text-center">
													<?php
													$allorder=getallconditiondata('tbl_order_details',array('custid'=>$cus_detail->id,'reviews!='=>'','review_status'=>0));
													echo count($allorder);
													?>
													</h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                        	<div class="card">
                                            	<div class="card-body">
                                                	<h5 class="font-size-16 mb-3 text-center">Accpeted Review</h5>
                                                    <h6 class="text-center">
													<?php
													$allorder=getallconditiondata('tbl_order_details',array('custid'=>$cus_detail->id,'reviews!='=>'','review_status'=>1));
													echo count($allorder);
													?>
													</h6>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 col-xl-3">
                                        	<div class="card">
                                            	<div class="card-body">
                                                	<h5 class="font-size-16 mb-3 text-center">Declined Review</h5>
                                                    <h6 class="text-center">
													<?php
													$allorder=getallconditiondata('tbl_order_details',array('custid'=>$cus_detail->id,'reviews!='=>'','review_status'=>2));
													echo count($allorder);
													?>
													</h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="order" role="tabpanel">
                                    <div>
                                    	<h5 class="font-size-16 mb-3 text-center">Please Wait</h5>
                                    </div>
                                </div>
                                <div class="tab-pane" id="review" role="tabpanel">
                                    <div>
                                    	<h5 class="font-size-16 mb-3 text-center">Please Wait</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end row -->

            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->
<?php require_once('footer.php'); ?>
<script>
$(document).ready(function(e) {
    jQuery.ajax({
		'url': "<?php echo base_url();?>superadmin/customer_review/<?= $cus_detail->id ?>",
		'type' : 'GET',
		'data' : '',
		'success' : function(data){
			$('#review').html(data);
		}
	});
	jQuery.ajax({
		'url': "<?php echo base_url();?>superadmin/customer_order_list/<?= $cus_detail->id ?>",
		'type' : 'GET',
		'data' : '',
		'success' : function(data){
			$('#order').html(data);
		}
	});
});
</script>