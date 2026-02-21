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
                            <h4 class="mb-0"><?= $ordertitle ?> Order</h4>
                
                            <div class="page-title-right">
                                <!--<ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Utility</a></li>
                                    <li class="breadcrumb-item active">Starter Page</li>
                                </ol>-->
                            </div>
                
                        </div>
                    </div>
                </div>
                
                <!---order page title----->
                <?php require("order-top.php");?> 
                <!---order page title----->
                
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
                                        <a class="nav-link active" data-bs-toggle="tab" href="#order_list" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Order List</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#add_order" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-plus"></i>Add Order</span>
                                        </a>
                                    </li>
                                    </ul>
                                <div class="tab-content p-3 text-muted">
                                    <div class="tab-pane active" id="order_list" role="tabpanel">
                                        <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                	<thead>
                                        <tr>
                                            <th>S. no.</th>
                                            <th>Order ID</th>
                                            <th>Billing Name</th>
                                            <th>Date</th>
                                            <th>Total</th>
                                            <th>Order Status</th>
                                            <th>Payment Method</th>
                                            <th>View Details</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    	<?php
                                        $count=1;
										if(!empty($getallorder)){
											foreach($getallorder as $row){
										?>
                                        <tr>
                                        	<td><?= $count;?></td>
                                        	<td><a href="javascript: void(0);" onclick="viewoddetails('<?php echo $row->id;?>')" class="text-body fw-bold">#<?=$row->orderid ?></a> </td>
                                                        <td><?= $row->bill_fname.' '.$row->bill_lname ?></td>
                                                        <td>
                                                            <?= date('d M, Y',strtotime($row->orderdate)) ?>
                                                        </td>
                                                        <td>
                                                            ₹<?= $row->totalpaid ?>
                                                        </td>
                                                        <td>
                                                            <?php
						                                if(!empty($row->shipment_order_id)){
						                                    echo "<span class='badge rounded-pill font-size-12 bg-soft-info '>".$row->shipment_status."</span>";
						                                ?>
    						                                <!--<span class="orderStatus shipData<?= $row->shipment_order_id ?>">Loading...</span>
    						                                <button class="shiped shipedBtn<?= $row->shipment_order_id ?>" onclick="getOrderStatus(<?= $row->shipment_order_id ?>)">Show</button>-->
    						                          
    						                          <?php
						                                }else if(empty($row->txnid) && $row->payment_type!='cod'){
						                              ?>
						                              <span class='badge rounded-pill font-size-12 bg-soft-danger'>Payment Failed</span>
						                              <?php
						                                }else if($row->payment_type=='cod'){
						                                ?>
						                                <span class='badge rounded-pill font-size-12 bg-soft-success'>Order Place</span>
						                                <?php
						                                }else if(empty($row->shipment_order_id)){
						                                ?>
						                                <span class='badge rounded-pill font-size-12 bg-soft-success'>Payment Success</span>
                                                            <!--<span class="orderStatus shipData<?= $row->shipment_order_id ?>">Loading...</span>-->
                                                            <!--<button class="shiped shipedBtn<?= $row->shipment_order_id ?>" onclick="getOrderStatus(<?= $row->shipment_order_id ?>)">Show</button>-->
                                                        <?php
						                                }
						                                ?>
                                                        <?php 
						    /*if($row->status==1) { echo "<span class='badge rounded-pill font-size-12 bg-soft-info '>Pending Confirmation</span>"; }
						    if($row->status==2) { echo "<span class='badge rounded-pill font-size-12 bg-soft-info'>Processing</span>"; }
						    if($row->status==3) { echo "<span class='badge rounded-pill font-size-12 bg-soft-info '>Shipped</span>"; }
						    if($row->status==4) { echo "<span class='badge rounded-pill font-size-12 bg-soft-success'>Delivered</span>"; }
						    if($row->status==5) { echo "<span class='badge rounded-pill font-size-12 bg-soft-warning'>Refunded</span>"; }
						    if($row->status==6) { echo "<span class='badge rounded-pill font-size-12 bg-soft-danger'>Failed</span>"; }
						    if($row->status==7) { echo "<span class='badge rounded-pill font-size-12 bg-soft-danger'>Cancelled</span>"; }*/
						    ?>
                                                           
                                                        </td>
                                                        <td>
                                                           <?php 
													if($row->payment_type=='cod'){
														echo '<i class="fa fa-rupee-sign fab me-1"></i> COD';
													}else{
														echo '<i class="fab fa-cc-mastercard me-1"></i> PrePaid';
													}
													?>
                                                        </td>
                                                        <td>
                                                            <!-- Button trigger modal -->
                                                            <a href="<?php echo base_url();?>superadmin/orderedit/<?php echo base64_encode($row->id);?>" type="button" class="btn btn-primary btn-sm btn-rounded waves-effect waves-light">
                                                                View Details
                                                            </a>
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
                                    <div class="tab-pane" id="add_order" role="tabpanel">
                                        <form action="<?= base_url('superadmin/add_order') ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label">Select customer <span class="text-danger">*</span></label>
                                                    <select class="form-control" name="custid" required >
                                                        <option value="">Select customer </option>
                                                        <?php
                                                        if(isset($all_customer) && !empty($all_customer)){
                                                            foreach($all_customer as $val){
                                                                ?>
                                                                <option value="<?= $val->id ?>"><?= $val->name ?>( <?= $val->mobile ?> )</option>
                                                                <?php
                                                            }
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label">Select Product <span class="text-danger">*</span></label>
                                                    <select class="form-control" name="product_name" required onchange="product_prices(this.value)">
                                                        <option value="">Select Product</option>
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
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">QTY<span class="text-danger">*</span></label>
                                                            <select class="form-control" name="qty" id="produccqty" required onchange="qtychange(this.value)">
                                                                <?php
                                                                for($i=1;$i<10;$i++){
                                                                ?>
                                                                <option value="<?= $i ?>"><?= $i ?></option>
                                                                <?php
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Product Price<span class="text-danger">*</span></label>
                                                            <input class="form-control" type="text" name="product_price" id="product_price" value="0" placeholder="0" readonly required="">
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Payment Option<span class="text-danger">*</span></label>
                                                            <select class="form-control" name="order_type" required>
                                                                <option value="COD">COD</option>
                                                                <option value="razorpay">PREPAID</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-12" >
                                                            <label class="form-label">Bill Detail</label>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                                                            <input class="form-control" type="text" name="fname" placeholder="First Name*" required="">
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Last Name<span class="text-danger">*</span></label>
                                                            <input class="form-control" type="text" name="lname" placeholder="Last Name*" required="">
                                                            </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Phone<span class="text-danger">*</span></label>
                                                            <input class="form-control" type="tel" name="bill_mobile" placeholder="Phone*" required="">
                                                            </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Email<span class="text-danger">*</span></label>
                                                            <input class="form-control" type="email" name="bill_email" placeholder="Email*" required="">
                                                            </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Select State<span class="text-danger">*</span></label>
                                                            <select class="form-control" name="bill_state" onchange="get_city(this.value)" required="">
                                                            <option value="">Select State*</option>
                                                            <?php foreach ($all_state as $state) { ?>
                                                            <option value="<?= $state->name; ?>"><?= $state->name; ?></option>
                                                            <?php } ?>
                                                            </select>
                                                            </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Select city<span class="text-danger">*</span></label>
                                                            <select class="form-control" name="bill_city" id="bill_city" required="">
                                                            <option>Select city*</option>
                                                            </select>
                                                            </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Street address<span class="text-danger">*</span></label>
                                                            <input class="form-control" type="text" name="bill_address" placeholder="Street address*" required="">
                                                            </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label">Pincode<span class="text-danger">*</span></label>
                                                            <input class="form-control" type="text" name="bill_pincode" placeholder="Pincode*" required="">
                                                            </div>
                                                        <h6 class="carthead">
                                                        <input class="ml-2" type="checkbox" name="shipdifffer" id="shipdifffer" value="1" onclick="shipcheckaddr()">
                                                        <label for="shipdifffer">Ship to a different address?</label>
                                                        </h6>
                                                        <div class="col-md-12" id="ship_details" style="display: none;">
                                                            <label class="form-label">Ship Detail</label>
                                                        <div class="row">
                                                         <div class="col-md-6 mb-3">
                                                            <label class="form-label">First Name<span class="text-danger">*</span></label>
                                                            <input type="text" class="form-control" name="shipp_fname" id="shipp_fname" placeholder="First Name *">
                                                            </div>
                                
                                                        <div class="col-md-6 mb-3">
                                                        <label class="form-label">Last Name<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="shipp_lname" id="shipp_lname" placeholder="Last Name *">
                                                        </div>
                                
                                                        <div class="col-md-6 mb-3">
                                                        <label class="form-label">Phone<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="shipp_mobile" id="shipp_mobile" placeholder="Phone *">
                                                        </div>
                                                        
                                                        <div class="col-md-6 mb-3">
                                                        <label class="form-label">Email<span class="text-danger">*</span></label>
                                                        <input type="email" class="form-control" name="shipp_email" id="shipp_email" placeholder="Email *">
                                                        </div>
                                
                                                        <div class="col-md-6 mb-3">
                                                        <label class="form-label">Select State<span class="text-danger">*</span></label>
                                
                                                        <select class="form-control" name="shipp_state" id="shipp_state" onchange="get_city_ship(this.value)">
                                                            <option value="">Select State *</option>
                                                            <?php foreach ($all_state as $state) { ?>
                                                            <option value="<?= $state->name; ?>"><?= $state->name; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                        <label class="form-label">Select City<span class="text-danger">*</span></label>
                                                        <select class="form-control" name="shipp_city" id="shipp_citynew" placeholder="City *">
                                                            <option hidden="" value="">Select City *</option>
                                                        </select>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                        <label class="form-label">Street address<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="shipp_address" id="shipp_address" placeholder="Street address *">
                                                        </div>
                                
                                                        <div class="col-md-6 mb-3">
                                                        <label class="form-label">Pincode<span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="shipp_pincode" id="shipp_pincode" placeholder="Pincode *">
                                                        </div>
                                                    </div>
                                                    </div>
                                            </div>
                                            <button class="btn btn-primary" type="submit">Submit</button>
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
var product_price=0;
function product_prices(id){
	$.ajax({
		type:'POST',
		url:"<?= base_url('superadmin/product_detail') ?>",
		data:{product_id:id},
		success: function(data){
		    data=jQuery.parseJSON(data);
			$('#product_price').val(data.price*$('#produccqty').val());
			product_price=data.price;
		}
	});
}
function qtychange(qty){
    $('#product_price').val(product_price*qty);
}
function get_city(statename) {
	$.ajax({
        url: "<?php echo base_url() ?>website/get_city",
        type: "post",
        data: {statename : statename},
        success: function(data) {
            $('#bill_city').html(data);
        }
    });
}
function get_city_ship(statename) {
	$.ajax({
        url: "<?php echo base_url() ?>website/get_city",
        type: "post",
        data: {statename : statename},
        success: function(data) {
            $('#shipp_citynew').html(data);
        }
    });
}	
function shipcheckaddr(){
    $("#ship_details").toggle()
}
</script>

