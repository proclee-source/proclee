<fieldset><legend><span id="action_haedaing"><?php echo $action_heading?></span> Property court Type</legend>
<?php echo form_open(admin_url().'propertycourt/saveNewsPaper', 'method="post" enctype="multipart/form-data" id="contest" class="custom-validation"' );?>
	
	<div class="row">
		<div class="col-lg-5">
			<div class="mb-4">
				<label class="form-label" for="">Name <span class="text-danger">*</span></label>
				<input id="name"  name="name" value="<?php echo @$row->name?>" required type="text" class="form-control required">
			</div>
		</div>
	
		<div class="col-lg-4 align-items-center  d-flex">
		<?php
		if(isset($row))
		{
		?>
			<input type="hidden" name="news_id" id="news_id" value="<?php echo base64_encode($row->news_id) ?>">
		<?php
		}
		?>
		
			<button type="submit" class="btn btn-success"> <i class="uil uil-file-alt me-1"></i> Save </button>
		
	</div>                                            
<?php echo form_close();?>
</fieldset>