<fieldset><legend><span id="action_haedaing"><?php echo $action_heading?></span> State</legend>
<?php echo form_open(admin_url().'location/saveState', 'method="post" enctype="multipart/form-data" id="contest" class="custom-validation"' );?>
	
	<div class="row">
		<div class="col-lg-3">
			<div class="mb-4">
				<label class="form-label" for="">State Name <span class="text-danger">*</span></label>
				<input id="name"  name="name" value="<?php echo @$row->st_name?>" required type="text" class="form-control required">
			</div>
		</div>
	
		<div class="col-lg-4 align-items-center  d-flex">
		<?php
		if(isset($row))
		{
		?>
			<input type="hidden" name="st_id" id="st_id" value="<?php echo base64_encode($row->st_id) ?>">
		<?php
		}
		?>
		
			<button type="submit" class="btn btn-success"> <i class="uil uil-file-alt me-1"></i> Save </button>
		
	</div>                                            
<?php echo form_close();?>
</fieldset>