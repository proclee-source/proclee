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
	<div class="x_content">
    <div class="col-md-12"> 
    <div class="x_title">
    <h2 style="font-size: 20px;"><?php echo $gettestrow->name; ?> - Product</h2>
    <div class="clearfix"></div>
    </div>   
    </div>
	<?php require("producttop.php");?>

	<div class="col-md-12"> 
	<div class="x_title">
	<h2>Edit Specification</h2>
	<div class="clearfix"></div>
	</div>

	<?php echo form_open(base_url().'superadmin/productSpectedit/'.base64_encode($gettestrow->id).'/'.$getrwp->id, 'method="post" enctype="multipart/form-data" ' );?>

	<div class="col-md-12">
	<div class="form-group">    
	<label for="exampleInputEmail1">Title  <span class="error">*</span></label>
	<input type="text" class="form-control" name="en_title" value="<?php echo $getrwp->en_title;?>" required>
	</div>
	</div>

	<div class="col-md-12">
	<div class="form-group">    
	<label for="exampleInputEmail1">Description  <span class="error">*</span></label>
	<input type="text" class="form-control" name="en_desp" value="<?php echo $getrwp->en_desp;?>" required>
	</div>
	</div>

	

	<div class="col-md-12">
	<div class="form-group">
	<button type="submit" name="submit" class="btn btn-success" style="margin: 20px 0;">Update</button>

	</div></div>
	<?php echo form_close();?>
	</div>

	</div>

	</div>
	</div> 
		
	</div>
	</div>
	<!-- /page content -->
	<?php require_once("footer.php");?>