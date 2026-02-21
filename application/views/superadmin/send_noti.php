<?php require_once("header.php"); ?>
<body class="nav-md">
<div class="container body">
<div class="main_container">

<!-- left navigation -->
<?php require_once("leftbar.php");?>
<!-- left navigation -->

<!-- top navigation -->
<?php require_once("topbar.php");?>
<!-- /top navigation -->

	<!-- page content -->
	<div class="right_col" role="main">
	<div class="row">
	
	<div class="x_panel" id="dp" >
	<?php
	if($this->session->has_userdata('msg'))
	{ 
	echo $this->session->flashdata('msg');
	}
	?> 
	
	<div class="x_title">
	<h2>Notification</h2>
	<div class="clearfix"></div>
	</div>
	<div class="x_content">

	<?php echo form_open(base_url().'superadmin/send_noti', 'method="post" enctype="multipart/form-data"');?>
	
	<div class="col-md-12" >
	<label for="exampleInputEmail1">Title <span class="error">*</span></label>
	<input type="text" name="title" class="form-control">
	</div>

	<div class="col-md-12" >
	<label for="exampleInputEmail1">Description <span class="error">*</span></label>
	<textarea name="message" id="desc" style="min-height:100px;" class="form-control"></textarea>
	</div>

	<div class="col-md-12" >
	<label for="exampleInputEmail1">Image <span class="error">*</span></label>
	<input type="file" name="image_noti" class="form-control">
	</div>
	
	<div class="col-md-12 text-center">
	<button type="submit" class="btn btn-success" style="margin: 20px 0;">Send</button>
	</div>
	<?php echo form_close();?>

	</div>
	</div>
		
	</div>
	</div>
	<!-- /page content -->
	<?php require_once("footer.php");?>
	


	