<?php require_once("header.php");?>
<link rel="stylesheet" href="<?= base_url() ?>new_assets/libs/@chenfengyuan/datepicker/datepicker.min.css">
<link href="<?= base_url() ?>new_assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css">
<style>
.sale-report .card.active{
	background-color:#5b73e8;
}
.sale-report .card.active h5{
	color:#FFFFFF;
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
                            <h4 class="mb-0">Sale Report</h4>
                
                            <div class="page-title-right">
                                <!--<ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Utility</a></li>
                                    <li class="breadcrumb-item active">Starter Page</li>
                                </ol>-->
                            </div>
                
                        </div>
                    </div>
                </div>
                
                <div class="row sale-report">
                	<div class="col-md-8">
                    	<div class="row">
                        	<div class="col-6 col-sm-4 col-lg-3">
                            	<div class="card <?php if (strpos($_SERVER['REQUEST_URI'],"saleReport/year") !== false) { echo 'active';}?>">
                                	<div class="card-body">
                                    	<a href="<?= base_url() ?>superadmin/saleReport/year">
                                        	<h5 class="card-title m-0 text-center">This Year</h5>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        	<div class="col-6 col-sm-4 col-lg-3">
                            	<div class="card <?php if (strpos($_SERVER['REQUEST_URI'],"saleReport/last_month") !== false) { echo 'active';}?>">
                                	<div class="card-body">
                                    	<a href="<?= base_url() ?>superadmin/saleReport/last_month">
                                        	<h5 class="card-title m-0 text-center">Last Month</h5>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-4 col-lg-3">
                            	<div class="card <?php if (strpos($_SERVER['REQUEST_URI'],"saleReport/month") !== false) { echo 'active';}?>">
                                	<div class="card-body">
                                    	<a href="<?= base_url() ?>superadmin/saleReport/month">
                                        	<h5 class="card-title m-0 text-center">This Month</h5>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-sm-4 col-lg-3">
                            	<div class="card <?php if (strpos($_SERVER['REQUEST_URI'],"saleReport/lastseven") !== false) { echo 'active';}?>">
                                	<div class="card-body">
                                    	<a href="<?= base_url() ?>superadmin/saleReport/lastseven">
                                        	<h5 class="card-title m-0 text-center">Last 7 Days</h5>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                    	<?php echo form_open(base_url().'superadmin/saleReport/CustomDate', 'method="get" enctype="multipart/form-data" onSubmit="return demo()" ');?>
                    	<div class="row">
                        	<div class="col-lg-8">
                            	<div class="input-daterange input-group" id="datepicker6" data-date-format="dd M, yyyy" data-date-autoclose="true" data-provide="datepicker" data-date-container='#datepicker6'>
                                <input type="text" class="form-control" name="startdate" placeholder="Start Date" style="padding: 18px 8px;" />
                                <input type="text" class="form-control" name="enddate" placeholder="End Date" style="padding: 18px 8px;" />
                                </div>
                            </div>
                            <div class="col-lg-4">
                            	<button type="submit" class="btn btn-success">Custom Date</button>
                            </div>
                        </div>
                        </form>
                    </div>
                </div>
                <!-- end page title -->
                <div class="row">
                	<div class="col-md-4">
                    	<div class="card">
                        	<div class="card-body">
                            	<h3 class="card-title">
                                	<?= $reporTitle ?> Report
                                </h3>
                                <ul class="list-group font-size-17">
                                	<li class="list-group-item">Total Sale <span class="float-end fw-bold">Rs. <?= ($gettotalOrder) ?></span></li>
                                    <li class="list-group-item">Total Product Sale <span class="float-end fw-bold">Rs. <?= $gettotalOrder ?></span></li>
                                    <li class="list-group-item">Total Order <span class="float-end fw-bold"><?= count($gettotalOrderCount) ?></span></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                	<div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                            	<h3 class="card-title">
                                	Order Details
                                <span class="float-end"><a href="<?php echo base_url();?>superadmin/saleReportDownload/<?php echo $saleReportDownloadURL; ?>" target="_blank" class="btndown22"><i class="fa fa-download" aria-hidden="true"></i></a></span>
                                </h3>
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
                                <div class="table-responsive">
                                	<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    	<thead>
                                            <tr>
                                                <th>S. no.</th>
                                                <th>Order</th>
                                                <th>Customer</th>
                                                <th>Date</th>
                                                <th>Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        
                                        <tbody>
                                        <?php 
										$count=1; 
										if(!empty($store_data)){
											foreach($store_data as $row){
										?>
                                        	<tr>
                                            	<td><?= $count ?></td>
                                            	<td><?= $row['orderid'] ?></td>
                                            	<td>
                                                <?php $rw=getablerow("tbl_customer","id",$row['custid']); echo $rw->name." (".$rw->mobile.")"; ?>
                                                </td>
                                            	<td><?= date("d M Y h:i A",strtotime($row['orderdate'])) ?></td>
                                            	<td><?= $row['txnamount'] ?></td>
                                            	<td>
                                                <?php
												if($row['typee']=="Order"){
												?>
                                                <a href="<?php echo base_url();?>superadmin/orderedit/<?php echo base64_encode($row['id']);?>" class="btn btn-danger">
                                                View Details
                                                </a>
                                                <?php } else {?>
                                                <a href="<?php echo base_url();?>superadmin/custSubcribeDetails/<?php echo base64_encode($row['id']);?>" class="btn btn-danger">
                                                View Details
                                                </a>
                                                <?php } ?>
                                                </td>
                                            </tr>
                                        <?php
											}
										}
										?>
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
<script src="<?= base_url() ?>new_assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/%40chenfengyuan/datepicker/datepicker.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/parsleyjs/parsley.min.js"></script>
<script>
$(document).ready(function() {
	$('.custom-validation').parsley();
});
</script>

