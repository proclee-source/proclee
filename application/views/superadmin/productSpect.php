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

	<div class="col-md-12"><a href="JavaScript:Void(0);" class="btn btn-primary pull-left addbtn"><i class="fa fa-plus-circle" aria-hidden="true"></i> Specification</a></div>

	<div class="col-md-12 addrw"> 
	<div class="x_title">
	<h2>Add Specification</h2>
	<div class="clearfix"></div>
	</div>

    <?php echo form_open(base_url().'superadmin/productSpect/'.base64_encode($gettestrow->id), 'method="post" enctype="multipart/form-data" ');?>

	<div class="col-md-12">
    <div class="form-group">    
    <label for="exampleInputEmail1">Title  <span class="error">*</span></label>
    <input type="text" class="form-control" name="en_title" value="" required>
    </div>
    </div>

    <div class="col-md-12">
    <div class="form-group">    
    <label for="exampleInputEmail1">Description  <span class="error">*</span></label>
    <input type="text" class="form-control" name="en_desp" value="" required>
    </div>
    </div>

  
	

	<div class="col-md-12">
	<div class="form-group">
	<button type="submit" name="submit" class="btn btn-success" style="margin: 20px 0;">Submit</button>
	</div></div>
	<?php echo form_close();?>
	</div>


	<div class="col-md-12 addrw22" style="margin-top:35px;"> 
    <div class="x_title">
    <h2>Manage Specification</h2>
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
    <th class="sorting_asc"> Title</th>
    <th class="sorting_asc"> Description</th>
    <th class="sorting_asc">Action</th>
    </tr>
    </thead>
    <tbody>
    <?php 
    $count=1; 
    if(!empty($getallhowitworks))
    {
    foreach($getallhowitworks as $row){
    ?>              
    <tr role="row" class="odd">
    <td class="sorting_1"><?php echo $count;?></td>
    <td class="sorting_1"><?php echo $row->en_title;?></td>
    <td class="sorting_1"><?php echo $row->en_desp;?></td>
    <td class="sorting_1">
    <a href="<?php echo base_url();?>superadmin/productSpectedit/<?php echo base64_encode($gettestrow->id);?>/<?php echo $row->id;?>" class="btn btn-info"><i class="fa fa-edit" aria-hidden="true"></i></a>

    <a href="<?php echo base_url();?>superadmin/deleteproductSpect/<?php echo base64_encode($gettestrow->id);?>/<?php echo $row->id;?>" onClick="return confirm('Are you sure want to Delete this record ?');" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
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
	</div>
	<!-- /page content -->
	<?php require_once("footer.php");?>