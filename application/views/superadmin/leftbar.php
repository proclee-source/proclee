<?php //echo $filename;?>
<div class="col-md-3 left_col">
<div class="left_col scroll-view">
<div class="navbar nav_title" style="border: 0;">
<a href="<?php echo base_url();?>superadmin" class="site_title" style="color: #000 !important;font-weight: 600;
    font-size: 24px;">
<?php
$rw=getablerow("tbl_webconfig","id",1);
$logo=base_url()."uploads/Jamna/".$rw->logo;
?>
<img src="<?php echo $logo;?>" style="width: 155px;">
</a>
</div>
<div class="clearfix"></div>
<!-- sidebar menu -->
<div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
<div class="menu_section">
<ul class="nav side-menu">

	<li><a href="<?php echo base_url();?>superadmin"><i class="fa fa-home"></i> Dashboard</a></li>
	
	<li><a><i class="fa fa-info-circle"></i> Product Catalog <span class="fa fa-chevron-down"></span></a>
	<ul class="nav child_menu">
	<li><a href="<?php echo base_url();?>superadmin/category"> Manage Category</a></li>

	<li><a href="<?php echo base_url();?>superadmin/subcategory"> Manage Sub Category</a></li>

	<li><a href="<?php echo base_url();?>superadmin/sub_subcategory"> Manage Sub Sub Category</a></li>

	<li><a href="<?php echo base_url();?>superadmin/addproduct"> Add Product</a></li>

	<li><a href="<?php echo base_url();?>superadmin/product"> Product List</a></li>
	</ul>
	</li>
 

	<li><a><i class="fa fa-info-circle"></i> Product Attributes <span class="fa fa-chevron-down"></span></a>
	<ul class="nav child_menu">
	<li><a href="<?php echo base_url();?>superadmin/add_attribute"> Add Attribute</a></li>
	<li><a href="<?php echo base_url();?>superadmin/add_attribute_value"> Add Attribute Value</a></li>
	<li><a href="<?php echo base_url();?>superadmin/add_attribute_image"> Add Attribute Image</a></li>

	</ul>
	</li>

	


	<li><a><i class="fa fa-inr"></i> Sales <span class="fa fa-chevron-down"></span></a>
	<ul class="nav child_menu">
	<li><a href="<?php echo base_url();?>superadmin/allorders/all">All Orders</a></li>
	</ul>
	</li>


	<li><a href="<?php echo base_url();?>superadmin/inventory"><i class="fa fa-list"></i> Inventory</a></li>
	

	<li><a><i class="fa fa-line-chart"></i> Marketing <span class="fa fa-chevron-down"></span></a>
	<ul class="nav child_menu">
	<li><a href="<?php echo base_url();?>superadmin/coupon">Manage Coupon</a></li>
	
	</ul>
	</li>



	<li><a><i class="fa fa-comments-o"></i> Product Reviews <span class="fa fa-chevron-down"></span></a>
	<ul class="nav child_menu">
	<li><a href="<?php echo base_url();?>superadmin/allreview/0">Pending Review</a></li>
	<li><a href="<?php echo base_url();?>superadmin/allreview/1">Accpeted Review</a></li>
	<li><a href="<?php echo base_url();?>superadmin/allreview/2">Declined Review</a></li>
	</ul>
	</li>
    
    
    <!-- <li><a href="<?php echo base_url();?>superadmin/blog"><i class="fa fa-comments"></i> Manage Blog</a></li> -->
 
	
	<li><a><i class="fa fa-cog"></i> Setting <span class="fa fa-chevron-down"></span></a>
	<ul class="nav child_menu">
	<li><a href="<?php echo base_url();?>superadmin/webinfo">Website Information</a></li>
	<li><a href="<?php echo base_url();?>superadmin/shippingdt">Shipping Details</a></li>
	<li><a href="<?php echo base_url();?>superadmin/hpbrands">Home Page Brands</a></li>
	</ul>
	</li>


	<li><a><i class="fa fa-picture-o"></i> Banner Setting <span class="fa fa-chevron-down"></span></a>
	<ul class="nav child_menu">
	<li><a href="<?php echo base_url('superadmin/homeslider');?>">Sliders</a></li>
	<li><a href="<?php echo base_url();?>superadmin/homeoffer">Home Offer</a></li>
	<li><a href="<?php echo base_url();?>superadmin/offers">Offer Page</a></li>


	</ul>
	</li>


	<li><a><i class="fa fa-info-circle"></i> Information Pages <span class="fa fa-chevron-down"></span></a>
			<ul class="nav child_menu">
			<li><a href="<?php echo base_url('superadmin/brandStory');?>">About Us</a></li>
			

			
			<li><a href="<?php echo base_url('superadmin/terms');?>">Terms & Condition</a></li>
			<li><a href="<?php echo base_url('superadmin/privacy');?>">Privacy Policy</a></li>
			<li><a href="<?php echo base_url('superadmin/disclaimer');?>">Disclaimer</a></li>
			<li><a href="<?php echo base_url('superadmin/cancellation');?>">Returns and Exchanges</a></li>
			<li><a href="<?php echo base_url('superadmin/career');?>">Career</a></li>

			

			 <li><a href="<?php echo base_url();?>superadmin/testimonial">Manage Testimonial</a></li> 
			 <li><a href="<?php echo base_url();?>superadmin/webfaq">Manage FAQ</a></li> 
			<li><a href="<?= base_url('superadmin/hpvideo') ?>">Home Page Video</a></li>
			<li><a href="<?= base_url('superadmin/t_box') ?>">Homepage Info Box</a></li>
		    <li><a href="<?= base_url('superadmin/hpnoti') ?>">Home Page notification</a></li>
		    

			</ul>
	</li>

	<li><a href="<?php echo base_url();?>superadmin/customer"><i class="fa fa-users"></i> Manage Customer</a></li>
	<li><a href="<?php echo base_url();?>superadmin/courier"><i class="fa fa-inr"></i>  Courier Company</a></li>
	<li><a href="<?php echo base_url();?>superadmin/saleReport/lastseven"><i class="fa fa-flag" aria-hidden="true"></i> Sales  Report</a></li>

	<li><a><i class="fa fa-map-marker"></i> Manage Location <span class="fa fa-chevron-down"></span></a>
	<ul class="nav child_menu">
	<li><a href="<?php echo base_url('superadmin/managestate');?>">Manage State</a></li>
	<li><a href="<?php echo base_url('superadmin/managecity');?>">Manage City</a></li>
	</ul>
	</li>
	<li><a href="<?= base_url('superadmin/blog') ?>"><i class="fa fa-comments-o"></i> Blog</a></li>

	<li><a href="<?php echo base_url();?>superadmin/send_noti"><i class="fa fa-comments-o"></i> Send Notification</a></li>


</ul>
</div>
</div>
<!-- /sidebar menu -->
</div>
</div>