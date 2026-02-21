<fieldset><legend><span id="action_haedaing"><?php echo $action_heading?></span> City</legend>
<?php echo form_open(admin_url().'location/saveCity', 'method="post" enctype="multipart/form-data" id="contest" class="custom-validation"' );?>
	
	<div class="row">
		<div class="col-lg-3">
			<div class="mb-4">
				<label class="form-label" for="">City Name <span class="text-danger">*</span></label>
				<input id="name"  name="name" value="<?php echo @$row->name?>" required type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-3">
			<div class="mb-4">
				<label class="form-label" for="">State<span class="text-danger">*</span></label>
				 <select class="form-control required" required id="st_id" name="st_id">
					<option value="">Select</option>
					<?php 
					if(!empty($states))
					{
					foreach ($states as $state)
					{
						$sel="";
						if(isset($row) && ($row->st_id== $state->st_id))
						{
							$sel="selected";
						}
					?>
						<option <?php echo $sel?> value="<?= $state->st_id; ?>"><?=  ucfirst($state->st_name); ?></option>
					<?php }}?>
					
				</select>
			</div>
		</div>
	
		<div class="col-lg-4 align-items-center  d-flex">
		<?php
		if(isset($row))
		{
		?>
			<input type="hidden" name="cid" id="cid" value="<?php echo base64_encode($row->cid) ?>">
		<?php
		}
		?>
		
			<button type="submit" class="btn btn-success"> <i class="uil uil-file-alt me-1"></i> Save </button>
		
	</div>                                            
<?php echo form_close();?>
</fieldset>