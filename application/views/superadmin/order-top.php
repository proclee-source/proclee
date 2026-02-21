<div class="row top-header-order">
                    <div class="col-lg col-6 col-sm-4 col-md-3">
                    	<div class="card <?php if (strpos($_SERVER['REQUEST_URI'],"allorders/all") !== false) { echo 'active';}?>">
                        	<div class="card-body  text-center">
                            	<a href="<?php echo base_url();?>superadmin/allorders/all" class="">
                                    <h5 class="card-title m-0">All Orders</h5>
                                    <h6 class="card-title m-0"><?php $ct11=getallrow("tbl_order"); echo "(".count($ct11).")";?></h6>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg col-6 col-sm-4 col-md-3">
                    	<div class="card <?php if (strpos($_SERVER['REQUEST_URI'],"allorders/1") !== false) { echo 'active';}?>">
                        	<div class="card-body  text-center">
                            	<a href="<?= base_url() ?>superadmin/allorders/1" class="">
                                    <h5 class="card-title m-0">Pending Confirmation</h5>
                                    <h6 class="card-title m-0"><?php $ct11=getallcondition("tbl_order","status","1"); echo "(".count($ct11).")";?></h6>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg col-6 col-sm-4 col-md-3">
                    	<div class="card <?php if (strpos($_SERVER['REQUEST_URI'],"allorders/2") !== false) { echo 'active';}?>">
                        	<div class="card-body  text-center">
                            	<a href="<?= base_url() ?>superadmin/allorders/2" class="">
                                    <h5 class="card-title m-0">Processing</h5>
                                    <h6 class="card-title m-0"><?php $ct11=getallcondition("tbl_order","status","2"); echo "(".count($ct11).")";?></h6>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg col-6 col-sm-4 col-md-3">
                    	<div class="card <?php if (strpos($_SERVER['REQUEST_URI'],"allorders/3") !== false) { echo 'active';}?>">
                        	<div class="card-body  text-center">
                            	<a href="<?= base_url() ?>superadmin/allorders/3" class="">
                                    <h5 class="card-title m-0">Shipped</h5>
                                    <h6 class="card-title m-0"><?php $ct11=getallcondition("tbl_order","status","3"); echo "(".count($ct11).")";?></h6>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg col-6 col-sm-4 col-md-3">
                    	<div class="card <?php if (strpos($_SERVER['REQUEST_URI'],"allorders/4") !== false) { echo 'active';}?>">
                        	<div class="card-body  text-center">
                            	<a href="<?= base_url() ?>superadmin/allorders/4" class="">
                                    <h5 class="card-title m-0">Delivered</h5>
                                    <h6 class="card-title m-0"><?php $ct11=getallcondition("tbl_order","status","4"); echo "(".count($ct11).")";?></h6>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg col-6 col-sm-4 col-md-3">
                    	<div class="card <?php if (strpos($_SERVER['REQUEST_URI'],"allorders/5") !== false) { echo 'active';}?>">
                        	<div class="card-body  text-center">
                            	<a href="<?= base_url() ?>superadmin/allorders/5" class="">
                                    <h5 class="card-title m-0">Refunded</h5>
                                    <h6 class="card-title m-0"><?php $ct11=getallcondition("tbl_order","status","5"); echo "(".count($ct11).")";?></h6>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg col-6 col-sm-4 col-md-3">
                    	<div class="card <?php if (strpos($_SERVER['REQUEST_URI'],"allorders/6") !== false) { echo 'active';}?>">
                        	<div class="card-body  text-center">
                            	<a href="<?= base_url() ?>superadmin/allorders/6" class="">
                                    <h5 class="card-title m-0">Failed</h5>
                                    <h6 class="card-title m-0"><?php $ct11=getallcondition("tbl_order","status","6"); echo "(".count($ct11).")";?></h6>
                                </a>
                            </div>
                        </div>
                    </div>
                 </div>