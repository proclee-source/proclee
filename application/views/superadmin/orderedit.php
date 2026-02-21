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
                            <h4 class="mb-0">Order Detail</h4>
                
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
								<div class="row">
                                	<h4 class="card-title">Order - <b> <?php echo $getorder->orderid;?></b></h4>
                                    <?php if($getorder->status!="6"){ ?>
                                    <div class="newclstxnid">Payment via&nbsp;<b> <?= $getorder->payment_type; ?> 
                                    
                                    <?php if($getorder->txnid){ ?>
                                    	<?= $getorder->txnid; ?>
                                    <?php }else if($getorder->payment_type=='cod'){ ?>
                                    </b>
                                    <?php }else{ ?>
                                    (	<p class="input-trxid" style="display: none;">
                                            <input type="input" placeholder="transaction id" id="transactionidd">
                                            <button class="btn btn-info" onclick="updatetransactionajax(<?= $getorder->id ?>)">Update</button>
                                      </p>
                                      <a href='JavaScript:Void(0)' onclick="updatetransaction(<?= $getorder->id ?>)" id="updatenewnow">Update Transaction Id</a>
                                 
                                 )</b>&nbsp;Paid on <b><?php echo date("d M Y h:i A",strtotime($getorder->orderdate));?> </b>
                                 <?php } ?>
                           </div>
                           <p><a href="<?php echo base_url()."uploads/invoice/".$getorder->orderid.".pdf"?>" target="_blank" download>Download Invoice</a></p>
                           <?php }?>
                                </div>
                             </div>
                          </div>
                       </div>
                       <div class="col-8">
                       		<?= form_open(base_url().'superadmin/orderedit/'.base64_encode($getorder->id), 'method="post" enctype="multipart/form-data" ' ) ?>
                       		<div class="card">
                            	<div class="card-body">
                                	<div class="row">
                                    	<div class="col-md-4">
                                        	<h5 class="card-title" style="border-bottom:2px solid #34c38f;">Order Status</h5>
                                            <div class="mb-3">
                                            <label>
									<?php
						                                if(!empty($getorder->shipment_order_id)){
						                                    echo "<span class='badge rounded-pill font-size-12 bg-soft-info '>".$getorder->shipment_status."</span>";
						                                ?>
    						                                <!--<span class="orderStatus shipData<?= $getorder->shipment_order_id ?>">Loading...</span>
    						                                <button class="shiped shipedBtn<?= $getorder->shipment_order_id ?>" onclick="getOrderStatus(<?= $getorder->shipment_order_id ?>)">Show</button>-->
    						                          
    						                          <?php
						                                }else if(empty($getorder->txnid) && $getorder->payment_type!='cod'){
						                              ?>
						                              <span class='badge rounded-pill font-size-12 bg-soft-danger'>Payment Failed</span>
						                              <?php
						                                }else if($getorder->payment_type=='cod'){
						                                ?>
						                                <span class='badge rounded-pill font-size-12 bg-soft-success'>Order Place</span>
						                                <?php
						                                }else if(empty($getorder->shipment_order_id)){
						                                ?>
						                                <span class='badge rounded-pill font-size-12 bg-soft-success'>Payment Success</span>
                                                            <!--<span class="orderStatus shipData<?= $getorder->shipment_order_id ?>">Loading...</span>-->
                                                            <!--<button class="shiped shipedBtn<?= $getorder->shipment_order_id ?>" onclick="getOrderStatus(<?= $getorder->shipment_order_id ?>)">Show</button>-->
                                                        <?php
						                                }
						                                ?>
									</label>
                                            <?php /*<select class="form-control" name="status">
	<option value="1" <?php if($getorder->status==1) { echo "selected"; }?>>Pending Confirmation</option>	
	<option value="2" <?php if($getorder->status==2) { echo "selected"; }?>>Processing</option>	
	<option value="3" <?php if($getorder->status==3) { echo "selected"; }?>>Shipped</option>	
	<option value="4" <?php if($getorder->status==4) { echo "selected"; }?>>Delivered</option>	
	<option value="5" <?php if($getorder->status==5) { echo "selected"; }?>>Refunded</option>	
	<option value="6" <?php if($getorder->status==6) { echo "selected"; }?>>Failed</option>	
	<option value="7" <?php if($getorder->status==7) { echo "selected"; }?>>Cancelled</option>		
	</select>*/ ?>
    										</div>
                                            <div class="mb-3">
                                            	<h5 class="carrd-title">Customer</h2>
                                                <?php $rw=getablerow("tbl_customer","id",$getorder->custid); echo $rw->name." (<a href='tel:".$rw->mobile."'  class='text-reset'>".$rw->mobile."</a>)"; ?>
                                            </div>
    
    									
                                        </div>
                                        <div class="col-md-4">
                                        	<h5 class="card-title" style="border-bottom:2px solid #34c38f;">Billing Address</h5>
                                            <?php echo $getorder->bill_fname." ".$getorder->bill_lname;?><br/>
											<?php echo $getorder->bill_address;?><br/>
                                            <?php echo $getorder->bill_state.", ".$getorder->bill_city.", ".$getorder->bill_pincode;?><br/>
                                            <b><a href="mailto:<?= $getorder->bill_email ?>" class="text-reset">Email: </b><?= $getorder->bill_email ?></a><br/>
                                            <b><a href="tel:<?= $getorder->bill_phone ?>" class="text-reset">Phone: </b><?= $getorder->bill_phone ?></a><br/>
                                        </div>
                                        <div class="col-md-4">
                                        	<h5 class="card-title" style="border-bottom:2px solid #34c38f;">Shipping Address</h5>
                                            <?php echo $getorder->ship_fname." ".$getorder->ship_lname;?><br/>
											<?php echo $getorder->ship_address;?><br/>
                                            <?php echo $getorder->ship_state.", ".$getorder->ship_city.", ".$getorder->ship_pincode;?><br/>
                                            <b><a href="mailto:<?= $getorder->ship_email ?>" class="text-reset">Email: </b><?= $getorder->ship_email ?><br/>
                                            <b><a href="tel:<?= $getorder->ship_phone ?>" class="text-reset">Phone: </b><?= $getorder->ship_phone ?></a><br/>
                                        </div>
                                    </div>
                                    <div class="row">
                                    	<div class="table-responsive mt-5">
                                        <table class="table table-striped table-bordered">
                                        	<thead>
                                            	<tr>
                                                	<th>S.no.</th>
                                                    <th>Product </th>
                                                    <th>Qty</th>
                                                    <th>Amount</th>
                                                    <th>Total</th>
                                                </tr>
                                           </thead>
                                           <tbody>
                                           <?php
										   $count=1; 
										   if(!empty($getallproductorder)){
											   foreach($getallproductorder as $row){
										  ?>
                                          <tr>
                                          		<td><?php echo $count;?></td>
                                                <td>
													<?php $rw=getablerow("tbl_product","id",$row->product); ?>
                                                    <a href="<?php echo base_url().'product/'.$rw->slug;?>" target="_blank"> <?php echo $rw->name;?> </a>
                                                    <?php if($row->blouse_charge): ?>
                                                    <p>Add Fall And Pico <small>(Per qty. Charge - Rs.<?= $row->blouse_charge; ?>/-)</small></p>
                                                    <?php endif; ?>
                                              </td>
                                              <td><?php echo $row->quantity;?></td>
                                              <td>
                                                  Rs. <?php echo $row->amount;?>
                                                  <?php if($row->blouse_charge): ?>
                                                  <p>( Rs.<?= ($row->blouse_charge * $row->quantity) ; ?> )</p>
                                                  <?php endif; ?>
                                              </td>
                                              <td>
												  <?php if($row->blouse_charge): ?>
                                                  Rs. <?php echo ($row->quantity*$row->amount) + ($row->blouse_charge * $row->quantity); ?>
                                                  <?php else: ?>
                                                  Rs. <?php echo ($row->quantity*$row->amount); ?>
                                                  <?php endif; ?>
                                              </td>
                                          </tr> 
                                      <?php $count++; } }?>
                                      <tr>
                                      		<td colspan="4" style="text-align: right;">Shipping Price</td>
                                            <td>Rs. <?php echo $getorder->shipping_price;?></td>
                                      </tr> 
                                      <?php if(!empty($getorder->couponcode)) {?>
                                      <tr>
                                      		<td colspan="4" style="text-align: right;">Coupon : <?php echo $getorder->couponcode;?> </td>
                                            <td><?php echo $getorder->coupon_discount;?></td>
                                       </tr>
                                  <?php }?>
                                  <tr>
                                        <td colspan="4" style="text-align: right;">Total Paid</td>
                                        <td>Rs. <?php echo $getorder->totalpaid;?></td>
									</tr> 
                               </tbody>
                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                            	<div class="card-body">
                                	<div class="row">
                                    	<div class="col-md-6">
                                        	<div class="mb-3">
                                            	<label class="form-label">Courier Company</label>
                                            	<select class="form-control" name="courier">
                                                	<option value="">Select</option>
                                                    <?php 
													$count=1; 
													if(!empty($getallcourier)){
														foreach($getallcourier as $row){
													?> 
                                                    <option value="<?php echo $row->id;?>" <?php if($row->id==$getorder->courier) { echo "selected"; }?>><?php echo $row->title;?></option>
                                                    <?php }  }?>
                                               </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                        	<div class="mb-3">
                                            	<label class="form-label">Tracking No.</label>
                                                <input type="text" name="tracking" class="form-control" value="<?php echo $getorder->tracking; ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                        	<button class="btn btn-primary" type="submit">Update</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?= form_close() ?>
                       </div>
                       <div class="col-4">
                       		<div class="card">
                            	<div class="card-body">
                                	<h5 class="card-title" style="border-bottom:2px solid #34c38f;">Add Note</h5>
                                    <?= form_open(base_url().'superadmin/addnotes/'.base64_encode($getorder->id), 'method="post" enctype="multipart/form-data" ' ) ?>
                                    <div class="col-12">
                                    	<div class="mb-3">
                                    		<textarea class="form-control" name="notes" required></textarea>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                    	<div class="mb-3 text-right">
                                        	<button class="btn btn-primary" type="submit">Submit</button>
                                        </div>
                                    </div>
                                    <?= form_close();?>
                                    <div class="mb-3">
                                    	<h5 class="card-title" style="border-bottom:2px solid #34c38f;">Note</h5>
                                    </div>
                                    <?php 
									if(!empty($getallnotes)){
										foreach($getallnotes as $row){
									?> 
                                    <div>
                                    	<?= $row->notes ?>
                                        <p ><?= date("d M Y",strtotime($row->date1)) ?></p>
                                    </div>
                                    <?php
										}
									}
									?>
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
<!-- Sweet alert init js-->
<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/parsleyjs/parsley.min.js"></script>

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


</script>

