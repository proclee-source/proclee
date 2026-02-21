<!DOCTYPE html>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Basketable - Reset Password</title>
<link href="<?php echo base_url();?>assets/admins/vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?php echo base_url();?>assets/admins/vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">

<script src="<?php echo base_url();?>assets/admins/vendors/jquery/dist/jquery.min.js"></script>
<script src="<?php echo base_url();?>assets/admins/vendors/bootstrap/dist/js/bootstrap.min.js"></script>

<link rel="icon" href="<?php echo base_url();?>assets/front/img/fav.png" type="image/x-icon">

		<style type="text/css">@CHARSET "UTF-8";
		.form-control {
		position: relative;
		font-size: 16px;
		height: auto;
		padding: 10px;
		@include box-sizing(border-box);
		&:focus {
		z-index: 2;
		}
		}

		body {
		background: url(<?php echo base_url(); ?>assets/admins/img/back.jpg) no-repeat center center fixed;
		-webkit-background-size: cover;
		-moz-background-size: cover;
		-o-background-size: cover;
		background-size: cover;
		}

		.login-form {
		margin-top: 120px;
		}

		form  {
		color: #5d5d5d;
		background: #f2f2f2;
		padding: 26px;
		border-radius: 10px;
		-moz-border-radius: 10px;
		-webkit-border-radius: 10px;
		}
		form  img {
		display: block;
		margin: 0 auto;
		margin-bottom: 22px;
		}
		form  input,
		form button {
		font-size: 18px;
		margin: 16px 0 0;
		}		

		.form-links {
		text-align: center;
		margin-top: 1em;
		margin-bottom: 50px;
		}
		.form-links a {
		color: #fff;
		}
		.error{ color: red; text-align: left; }
		.ccc{text-align: center; margin-top: 12px;}
		h2{    text-align: center;
		font-size: 20px;
		margin: 0;
		color: #000;
		font-weight: 600;}
		</style>
		</head>
<body>    
<div class="container">
<div class="row">
   
		<div class="col-md-4 col-sm-offset-4">
		<section class="login-form">



		

		<?php echo form_open('','method="post" onSubmit="return demo()"');?>

		<?php
		$rw=getablerow("tbl_webconfig","id",1);
		$logo=base_url()."uploads/Jamna/".$rw->logo;
		?>
		<img src="<?php echo $logo;?>"> 
		
		<p class="text-center" style="text-align: center;margin: 8px;font-size: 12px;"><?php if($this->session->has_userdata('msg')!="") {?>	
		<strong><?php echo $this->session->flashdata('msg');?></strong>
		<?php }?>
		</p>

		<input type="password" name="newpass" id="newpass" placeholder="New Password"  minlength="5" value="" required class="form-control input-lg">
		<?php echo form_error('newpass'); ?>
		<input type="password" name="confirmpass" id="confirmpass" placeholder="Confirm Password" minlength="5" value="" required class="form-control input-lg"><?php echo form_error('confirmpass'); ?>
		<div class="pwstrength_viewport_progress"></div>


		<div class="text-center">
		<button type="submit" name="go" class="btn btn-primary btn-block" style="display: initial;width: 100px;">Submit</button>
		</div>	


		<?php echo form_close();?>
		</section>  
		</div>   
   
		
		</div>
		</div>	

</body>
</html>