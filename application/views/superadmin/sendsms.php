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
	<h2>Send SMS</h2>
	<div class="clearfix"></div>
	</div>
	<div class="x_content">

	<?php echo form_open(base_url().'superadmin/sendsms', 'method="post" enctype="multipart/form-data"');?>

	<div class="col-md-12">
	<label for="exampleInputEmail1">Select  <span class="error">*</span></label><br/>
	<input type="radio" name="sendto" value="1" checked onclick="sendtofuntion('1')"> All Customer  <input type="radio" name="sendto" value="0" onclick="sendtofuntion('0')"> Manually<br><br/>
	</div>	


	<div class="col-md-12">
	<label for="exampleInputEmail1">Enter Mobile Numbers  (comma sepreator 8989898989, 7878787878)<span class="error">*</span></label>
	<input type="text"  class="form-control" name="mobiles" id="mobiles"  autocomplete="off" required disabled><br>
	</div>	


	<div class="col-md-12">
	<label for="exampleInputEmail1">Message <span class="error">*</span></label>
	<textarea class="form-control" name="message"  autocomplete="off" rows="5" required></textarea>
	</div>


	<div class="col-md-12">
	<button type="submit" class="btn btn-success" style="margin: 20px 0;">Submit</button>
	</div>
	<?php echo form_close();?>


	</div>
	</div>
		
	</div>
	</div>
	<!-- /page content -->
	<?php require_once("footer.php");?>


<script type="text/javascript">
function sendtofuntion(x)
{
if(x=="1")
{
document.getElementById("mobiles").disabled = true;
}
else
{
document.getElementById("mobiles").disabled = false;
}	
}
</script>