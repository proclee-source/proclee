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
    <h2>Edit Featured Collection</h2>
    <div class="clearfix"></div>
    </div>

    <?php echo form_open(base_url().'superadmin/feturededit/'.base64_encode($edit_product->id), 'method="post" enctype="multipart/form-data" ' );?>

    

    <div class="form-group">
    <label class="control-label"><i class="fa fa-picture-o pro-air" aria-hidden="true"></i> Image (Size : 394 X 504) <span class="error">*</span></label>
    <?php echo cl_image_upload_tag('image_id'); ?>
    <br/>
   

    <?= cl_image_tag($edit_product->img, array("height"=>90, "width"=>70, "crop"=>"scale")); ?>

    
    <input type="hidden" name="oldimg" value="<?php echo $edit_product->img;?>">
    </div>   


    <div class="form-group">
    <label for="exampleInputEmail1">URL <span class="error">*</span></label>
    <input type="text" class="form-control" name="url" value="<?php echo $edit_product->url; ?>" required>
    </div>

    <div class="form-group">
    <button type="submit" name="submit" class="btn btn-success" style="margin: 20px 0;">Update</button>
    </div>
    <?php echo form_close();?>
    </div>
   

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
    table.mceLayout, textarea.tinyMCE { width: 100% !important;}

    @media (max-width: 786px) {
    .mceToolbar td {display:table-row;float: left;}
    .mceToolbar td:nth-of-type(11){clear: left;}
    }
    </style>


    <script type="text/javascript" src="<?php echo base_url()?>assets/admins/jscripts/tiny_mce/tiny_mce.js"></script>
  <script type="text/javascript">
    tinyMCE.init({
    mode : "exact",
    elements : "desc",
    theme : "advanced",
    plugins : " jbimages,autolink,lists,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template,wordcount,advlist,autosave,pramukhime",
    language : "en",
    // Theme options
    theme_advanced_buttons1 : "save,newdocument,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,formatselect,fontselect,fontsizeselect,link,unlink,anchor,image,jbimages,code,|,insertdate,inserttime,preview,|,forecolor,backcolor"
    });
    </script>
