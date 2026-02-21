<?php require_once("header.php"); ?>

<link href = "https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel = "stylesheet">
<script src = "https://code.jquery.com/jquery-1.10.2.js"></script>
<script src = "https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>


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
	
    <div class="col-md-12"><a href="JavaScript:Void(0);" class="btn btn-primary addbtn"><i class="fa fa-plus" aria-hidden="true"></i> City</a></div>
	 
	<div class="x_content">
    <div class="col-md-12 addrw"> 
    <div class="x_title">
    <h2>Add City</h2>
    <div class="clearfix"></div>
    </div>

    <?php echo form_open(base_url().'superadmin/managecity', 'method="post" enctype="multipart/form-data" ' );?>

    
    <div class="col-md-12 form-group">
    <label for="exampleInputEmail1">Select State  <span class="error">*</span></label>

    <select class="form-control" name="stateid" required>
        <?php foreach ($allstate as $state) { ?>
        <option value="<?= $state->id ?>"><?= $state->name; ?></option>
        <?php } ?>
    </select>
    </div>

    <div class="col-md-12 form-group">
    <label for="exampleInputEmail1">City Name  <span class="error">*</span></label>
    <input type="text" class="form-control" name="name" value="" required>
    </div>

    <div class="col-md-12 form-group">
    <button type="submit" name="submit" class="btn btn-success" style="margin: 20px 0;">Submit</button>
    </div>
    <?php echo form_close();?>
    </div>


    <div class="col-md-12 addrw22"> 
    <div class="x_title">
    <h2>Manage City</h2>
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
    <th class="sorting_asc">City Name</th>
    <th class="sorting_asc">State Name</th>

    
    <th class="sorting_asc">Action</th>
    </tr>
    </thead>
    <tbody > 
    <?php 
    $count=1; 
    if(!empty($getall))
    {
    foreach($getall as $row){
    ?>              
    <tr role="row" class="odd" >
    <td class="sorting_1"> <?php echo $count;?></td>
    <td class="sorting_1"><?php echo $row->name;?></td>
  
    <td class="sorting_1"><?php echo getablerow('tbl_state','id',$row->state_id)->name; ?></td>
    
    <td class="sorting_1">
    <!-- <a href="<?php echo base_url();?>superadmin/categoryedit/<?php echo base64_encode($row->id);?>" class="btn btn-info"><i class="fa fa-edit" aria-hidden="true"></i></a> -->
    <a href="<?php echo base_url();?>superadmin/deletestatecity/<?php echo $row->id;?>/tbl_city" onClick="return confirm('Are you sure want to Delete this record ?');" class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i></a></td>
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
    <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>

    <!-- Datatables -->
    <script>
    $(document).ready(function() {
    $('#datatable').dataTable({
        paging: false,
    });
    });

    
    </script>
    <!-- /Datatables -->      