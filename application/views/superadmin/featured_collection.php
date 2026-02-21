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



    <div class="col-md-12 addrw22"> 
    <div class="x_title">
    <h2>Manage Shop by Collection</h2>
    <div class="clearfix"></div>
    </div>
    <div class="table-responsive">
    <div class="x_panel">
    <div class="x_content">
    <div id="datatable_wrapper" class="dataTables_wrapper form-inline dt-bootstrap no-footer"><div class="row"><div class="col-sm-12">
    <table id="datatable" class="table table-striped table-bordered dataTable no-footer" role="grid" aria-describedby="datatable_info">
    <thead>
    <tr role="row">
    <th class="sorting_asc" style="width: 10px;">S. no.</th>
      <th class="sorting_asc">Image</th>
    <th class="sorting_asc">URL</th>
    <th class="sorting_asc">Action</th>

    </tr>
    </thead>
    <tbody>
    <?php 
    $count=1; 
    if(!empty($featured_collection))
    {
    foreach($featured_collection as $row){
    ?>              
    <tr role="row" class="odd">
    <td class="sorting_1"><?php echo $count;?></td>
    
    <td class="sorting_1">
    	<?= cl_image_tag($row->img, array("height"=>90, "width"=>70, "crop"=>"scale")); ?>
    </td>

    <td class="sorting_1"><?php echo $row->url;?></td>

    <td class="sorting_1">
    <a href="<?php echo base_url();?>superadmin/feturededit/<?php echo base64_encode($row->id);?>" class="btn btn-info"><i class="fa fa-edit" aria-hidden="true"></i></a>


  	</td>
     </tr>                 
    <?php $count++; } }?>
    </tbody>
    </table>
    </div></div></div>
      
    </div>
    </div>  
    </div>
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


   <link href="<?php echo base_url();?>assets/admins/vendors/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet">
      
    <script src="<?php echo base_url();?>assets/admins/vendors/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url();?>assets/admins/vendors/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    
    <!-- Datatables -->
    <script>
    $(document).ready(function() {
    $('#datatable').dataTable();
    });
    </script>
    <!-- /Datatables -->      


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
