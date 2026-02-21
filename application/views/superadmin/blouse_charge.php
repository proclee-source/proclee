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
	<h2>Fall And Pico Charges</h2>
	<div class="clearfix"></div>
	</div>
	<div class="x_content new">

		<?php echo form_open(base_url().'superadmin/blouse_charge', 'method="post" enctype="multipart/form-data"');?>
		<div class="col-md-4">
			<h3>Fall And Pico Charges</h3>
		</div>

		<div class="col-md-4">
		
		<input type="number" name="price" class="form-control" placeholder="Price" value="<?= $price_blouse->price; ?>">
		
		</div>  

	
		<div class="col-md-4 text-center">
		<button type="submit" class="btn btn-success" style="margin: 20px 0;">Update</button>
		</div>
		<?php echo form_close();?>

	</div>
	</div>
		
	</div>
	</div>
	<!-- /page content -->
	<?php require_once("footer.php");?>
	<script type="text/javascript">
    function readURL(input) {
    if (input.files && input.files[0]) {
    var reader = new FileReader();
    reader.onload = function(e) {
      $('#blah').attr('src', e.target.result);
    }
    reader.readAsDataURL(input.files[0]);
    }
    }
    $("#imgInp").change(function() {
    readURL(this);
    });
    </script>

	
	<style>
	.mceStatusbar { display:none !important;}
	table.mceLayout, textarea.tinyMCE {	width: 100% !important;}

	@media (max-width: 786px) {
	.mceToolbar td {display:table-row;float: left;}
	.mceToolbar td:nth-of-type(11){clear: left;}
	}
	</style>


	<script type="text/javascript" src="<?php echo base_url()?>assets/admins/jscripts/tiny_mce/tiny_mce.js"></script>
	<script type="text/javascript">
	tinyMCE.init({
	mode : "exact",
	elements : "desc,scm,advantage",
	theme : "advanced",
	language : "en",
	// Theme options
	theme_advanced_buttons1 : "bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,formatselect,fontselect,fontsizeselect,link,unlink,anchor,image,jbimages,code,|,forecolor,backcolor"
	});
	</script>