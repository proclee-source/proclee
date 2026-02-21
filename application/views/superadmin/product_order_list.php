<div class="table-responsive">
<table class="table table-centered table-nowrap mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <!--<th style="width: 20px;">
                                                            <div class="form-check font-size-16">
                                                                <input type="checkbox" class="form-check-input" id="customCheck1">
                                                                <label class="form-check-label" for="customCheck1">&nbsp;</label>
                                                            </div>
                                                        </th>-->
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
                                                <?php $count = 1; 
												//var_dump($getallorder);
												if(!empty($orders)){
												foreach ($orders as $row) { ?>
                                                    <tr>
                                                        <!--<td>
                                                            <div class="form-check font-size-16">
                                                                <input type="checkbox" class="form-check-input" id="customCheck2">
                                                                <label class="form-check-label" for="customCheck2">&nbsp;</label>
                                                            </div>
                                                        </td>-->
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