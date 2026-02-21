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
	<?php if($this->session->has_userdata('msg')!="") {?>	
	<?php echo $this->session->flashdata('msg');?>
	<?php }?> 
	
	<div class="x_title">
	<h2>Home Page Category Section</h2>
	<div class="clearfix"></div> 
	</div>
	<div class="x_content">
	

		<?php echo form_open(base_url().'superadmin/homecatimage', 'method="post" enctype="multipart/form-data"');?>
	
		<div class="row" style="margin-bottom: 30px;"> 
		<div class="col-md-4 form-group">
		<label class="control-label"><i class="fa fa-picture-o pro-air" aria-hidden="true"></i> Image (Size: 272 x 380)</label><br/>
		<input type="file" name="img1"  id="img_11" accept="image/*"> 
		<br>
		<input type="text" name="title1" value="<?= $gethomeoffer->title1; ?>" class="form-control" placeholder="Title">
		<br>
		<input type="text" name="desc1" value="<?= $gethomeoffer->desc1; ?>" class="form-control" placeholder="Description">
		
		<br>
		<input type="text" name="link1" value="<?= $gethomeoffer->link1; ?>" class="form-control" placeholder="Link">
		<br>

		<?php
		if($gethomeoffer->img1!=""){
		echo cl_image_tag($gethomeoffer->img1, array("height"=>139, "width"=>100, "crop"=>"scale"));
		}
		else
		{
		$pimage=base_url()."assets/admins/img/user.png";
		echo '<img  src="<?php echo $pimage; ?>" id="img_33_old" class="oggimggg">';
		}     
		?>
		
		
		</div>  


		<div class="col-md-4 form-group">
		<label class="control-label"><i class="fa fa-picture-o pro-air" aria-hidden="true"></i> Image (Size: 272 x 380)</label><br/>
		<input type="file" name="img2"  id="img_22" accept="image/*"> 

		<br>
		<input type="text" name="title2" value="<?= $gethomeoffer->title2; ?>" class="form-control" placeholder="Title">
		<br>
		<input type="text" name="desc2" value="<?= $gethomeoffer->desc2; ?>" class="form-control" placeholder="Description">
		
		<br>
		<input type="text" name="link2" value="<?= $gethomeoffer->link2; ?>" class="form-control" placeholder="Link">
		<br>

		<?php
		if($gethomeoffer->img2!=""){
		echo cl_image_tag($gethomeoffer->img2, array("height"=>139, "width"=>100, "crop"=>"scale"));
		}
		else
		{
		$pimage=base_url()."assets/admins/img/user.png";
		echo '<img  src="<?php echo $pimage; ?>" id="img_33_old" class="oggimggg">';
		}     
		?>
		
		
		</div> 


		<div class="col-md-4 form-group">
		<label class="control-label"><i class="fa fa-picture-o pro-air" aria-hidden="true"></i> Image (Size: 540 x 770)</label><br/>
		<input type="file" name="img3"  id="img_33" accept="image/*"> 
		
		
		<br>
		<input type="text" name="link3" value="<?= $gethomeoffer->link3; ?>" class="form-control" placeholder="Link">
		<br>
		<?php
		if($gethomeoffer->img3!=""){
		echo cl_image_tag($gethomeoffer->img3, array("height"=>142, "width"=>100, "crop"=>"scale"));
		}
		else
		{
		$pimage=base_url()."assets/admins/img/user.png";
		echo '<img  src="<?php echo $pimage; ?>" id="img_33_old" class="oggimggg">';
		}     
		?>
		  
		
		</div> 



</div>



		<div class="form-group">
		<button type="submit" class="btn btn-success">Update</button>
		</div>
		<?php echo form_close();?>

	</div>
	</div>
		
	</div>
	</div>
	<!-- /page content -->
	<?php require_once("footer.php");?>
	<script type="text/javascript">
    function readURL(input,y) {
    if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
    document.getElementById(y).src = e.target.result;
    }
    reader.readAsDataURL(input.files[0]);
    }
    }

	$("#img_11").change(function() {
	readURL(this,"img_11_old");
	});


	$("#img_22").change(function() {
	readURL(this,"img_22_old");
	});


	$("#img_33").change(function() {
	readURL(this,"img_33_old");
	});


	$("#img_44").change(function() {
	readURL(this,"img_44_old");
	});

	$("#img_55").change(function() {
	readURL(this,"img_55_old");
	});

	$("#img_66").change(function() {
	readURL(this,"img_66_old");
	});

	$("#img_77").change(function() {
	readURL(this,"img_77_old");
	});
    </script>