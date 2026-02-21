<div class="row top-header-order">
                    <div class="col-lg col-6 col-sm-4 col-md-3">
                    	<div class="card <?php if (strpos($_SERVER['REQUEST_URI'],"allreview/0") !== false) { echo 'active';}?>">
                        	<div class="card-body  text-center">
                            	<a href="<?php echo base_url();?>superadmin/allreview/0" class="">
                                    <h5 class="card-title m-0">Pending Review</h5>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg col-6 col-sm-4 col-md-3">
                    	<div class="card <?php if (strpos($_SERVER['REQUEST_URI'],"allreview/1") !== false) { echo 'active';}?>">
                        	<div class="card-body  text-center">
                            	<a href="<?= base_url() ?>superadmin/allreview/1" class="">
                                    <h5 class="card-title m-0">Accpeted Review</h5>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg col-6 col-sm-4 col-md-3">
                    	<div class="card <?php if (strpos($_SERVER['REQUEST_URI'],"allreview/2") !== false) { echo 'active';}?>">
                        	<div class="card-body  text-center">
                            	<a href="<?= base_url() ?>superadmin/allreview/2" class="">
                                    <h5 class="card-title m-0">Declined Review</h5>
                                </a>
                            </div>
                        </div>
                    </div>
                 </div>