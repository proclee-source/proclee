<!DOCTYPE html>
<html lang="en">
<head>
<link href="<?php echo base_url();?>assets/admins/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/admins/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">

<style type="text/css">
	h2.invoiceh2 {
    text-align: center;
    margin: 60px 0 30px;
    font-size: 20px;
    font-weight: 600;
}

ul.reportul {
    list-style: none;
    padding: 0;
    border: 1px solid #ddd;
}

ul.reportul li {
    font-size: 15px;
    background: #eee;
    padding: 18px 6px;
}

ul.reportul li:not(:last-child) {
    border-bottom: 1px solid #fff;
}

ul.reportul li span {
    font-weight: 600;
    font-size: 16px;
}

</style>

</head>
<body>

	<div class="container">
	<div class="row">
	<h2 class="invoiceh2">Report - <?php echo $reporTitle;?></h2>

	<div class="col-md-3"> 
	<ul class="reportul">
	<li>Total Sale <span>Rs. <?php echo ($gettotalOrder); ?></span></li>
	<li>Total Product Sale <span>Rs. <?php echo $gettotalOrder; ?></span></li>
	<li>Total Order <span><?php echo count($gettotalOrderCount);?></span></li>
	</ul> 	
	</div>

	<div class="col-md-9" style="padding-left: 0;"> 
	<div class="table-responsive">
	<table class="table table-striped table-bordered">
	<thead>
	<tr>
	<th style="width: 10px;">S. no.</th>
	<th>Order</th>
	<th>Customer</th>
	<th>Date</th>
	<th>Total</th>
	</tr>
	</thead>
	<tbody>
	<?php 
	$count=1; 
	if(!empty($store_data))
	{
	foreach($store_data as $row){
	?>              
	<tr>
	<td><?php echo $count;?></td>
	<td><?php echo $row['orderid'];?></td>
	<td><?php $rw=getablerow("tbl_customer","id",$row['custid']); echo $rw->name." (".$rw->mobile.")"; ?></td>
	<td><?php echo date("d M Y h:i A",strtotime($row['orderdate']));?></td>
	<td><?php echo $row['txnamount'];?></td>
	</tr>                 
	<?php $count++; } }?>
	</tbody>
	</table> 
	</div>
	</div>


	</div>
	</div>

</body>
</html>