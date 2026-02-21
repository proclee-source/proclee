<div class="row">
            	<div class="col-lg col-12">
                	<div class="card text-center <?php if (strpos($_SERVER['REQUEST_URI'],"productview") !== false || strpos($_SERVER['REQUEST_URI'],"serviceedit") !== false) { echo 'bg-primary'; }?>">
                    	<div class="card-body">
                        	<h5 class="card-title m-0"><a href="<?php echo base_url();?>superadmin/productview/<?php echo base64_encode($gettestrow->id);?>" class="<?php if (strpos($_SERVER['REQUEST_URI'],"productview") !== false || strpos($_SERVER['REQUEST_URI'],"serviceedit") !== false) { echo 'text-white';}else{ echo 'text-dark'; }?>">Product Detail</a></h5>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg col-12">
                	<div class="card text-center <?php if (strpos($_SERVER['REQUEST_URI'],"productmeta") !== false || strpos($_SERVER['REQUEST_URI'],"serviceedit") !== false) { echo 'bg-primary';} ?>">
                    	<div class="card-body">
                        	<h5 class="card-title m-0"><a href="<?php echo base_url();?>superadmin/productmeta/<?php echo base64_encode($gettestrow->id);?>" class="<?php if (strpos($_SERVER['REQUEST_URI'],"productmeta") !== false || strpos($_SERVER['REQUEST_URI'],"serviceedit") !== false) { echo 'text-white';}else{ echo 'text-dark'; }?>">Product Meta</a></h5>
                        </div>
                    </div>
                </div>
                
            	<div class="col-lg col-12">
                	<div class="card text-center <?php if (strpos($_SERVER['REQUEST_URI'],"productvariation") !== false || strpos($_SERVER['REQUEST_URI'],"serviceedit") !== false) { echo 'bg-primary';} ?>">
                    	<div class="card-body">
                        	<h5 class="card-title m-0"><a href="<?php echo base_url();?>superadmin/productvariation/<?php echo base64_encode($gettestrow->id);?>" class="<?php if (strpos($_SERVER['REQUEST_URI'],"productvariation") !== false || strpos($_SERVER['REQUEST_URI'],"serviceedit") !== false) { echo 'text-white';}else{ echo 'text-dark'; }?>">Product Variation</a></h5>
                        </div>
                    </div>
                </div>
                
                
                
            	<div class="col-lg col-12">
                	<div class="card text-center <?php if (strpos($_SERVER['REQUEST_URI'],"productGallery") !== false) { echo 'bg-primary';}?>">
                    	<div class="card-body">
                        	<h5 class="card-title m-0"><a href="<?php echo base_url();?>superadmin/productGallery/<?php echo base64_encode($gettestrow->id);?>" class="<?php if (strpos($_SERVER['REQUEST_URI'],"productGallery") !== false) { echo 'text-white';}else{ echo 'text-dark'; } ?>">Product Gallery</a></h5>
                        </div>
                    </div>
                </div>
                
            	<div class="col-lg col-12">
                	<div class="card text-center <?php if (strpos($_SERVER['REQUEST_URI'],"productattributes") !== false) { echo 'bg-primary';}?>">
                    	<div class="card-body">
                        	<h5 class="card-title m-0"><a href="<?php echo base_url();?>superadmin/productattributes/<?php echo base64_encode($gettestrow->id);?>" class="<?php if (strpos($_SERVER['REQUEST_URI'],"productattributes") !== false) { echo 'text-white';}else{ echo 'text-dark'; }?>">Product Attributes</a></h5>
                        </div>
                    </div>
                </div>
                
            	<div class="col-lg col-12">
                	<div class="card text-center <?php if (strpos($_SERVER['REQUEST_URI'],"productRelated") !== false) { echo 'bg-primary';} ?>">
                    	<div class="card-body">
                        	<h5 class="card-title m-0"><a href="<?php echo base_url();?>superadmin/productRelated/<?php echo base64_encode($gettestrow->id); ?>" class="<?php if (strpos($_SERVER['REQUEST_URI'],"productRelated") !== false) { echo 'text-white'; }else{ echo 'text-dark'; } ?>">Related Product</a></h5>
                        </div>
                    </div>
                </div>
            
            </div>