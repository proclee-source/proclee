	<form action="<?= admin_url().'user/saveUser' ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
 <?= csrftoken() ?>
	<div class="row">
		<div id="mainbar" class="">
			<div class="col-md-12 mt-3 mb-3" id="conbar">
				<div class="row">
					<div class="col-md-6 mb-3">
						<div class="form-group">
							<label>Name</label>
							<input type="text" name="name" id="" value="<?php echo @$row->name?>" required class="form-control required">
						</div>
					</div>

					<div class="col-md-6 mb-3">
						<div class="form-group">
							<label>Email/ Login ID</label>
							<input type="email" name="email" id="" value="<?php echo @$row->email?>" required class="form-control required">
						</div>
					</div>

					<div class="col-md-6 mb-3">
						<div class="form-group">
							<label>Password</label>
							<input type="number" name="password" id="" value="<?php echo @$row->password?>" required class="form-control required">
						</div>
					</div>

					<div class="col-lg-6">
						<div class="mb-3">
							<label class="form-label" for="">State<span class="text-danger">*</span></label>
							<select class="form-control required" required id="state_id" name="state_id" onchange="getvalueattribute(this.value)">
								<option value="">Select</option>
								<?php 
								if(!empty($states))
								{
								foreach ($states as $state)
								{
									$sel="";
									if($row->state_id== $state->st_id)
									{
										$sel="selected";
									}
								?>
									<option <?php echo $sel?> value="<?= $state->st_id; ?>"><?=  ucfirst($state->st_name); ?></option>
								<?php }}?>
								
							</select>
						</div>
					</div>
					<div class="col-lg-6">
						<div class="mb-3">
							<label class="form-label" for="">City<span class="text-danger">*</span></label>
							<select class="form-control required" required id="city" name="city_id">
								<option value="">Select</option>	
								<?php 
								if(isset($cites))
								{
								foreach ($cites as $city)
								{
									$sel="";
									if(isset($row) && ($row->city_id== $city->cid))
									{
										$sel="selected";
									}
								?>
									<option <?php echo $sel?> value="<?= $city->cid; ?>"><?=  ucfirst($city->name); ?></option>
								<?php }}?>
							</select>
						</div>
					</div>

					<div class="col-md-6">
						<div class="mb-3">
						<div class="form-group">
							<label class="form-label" for="status">Status<span class="text-danger">*</span></label>
							<select class="form-control " name="status">
								<option value="">Select</option>
								<option value="1" <?php if ($row->status=='1') {
								echo 'selected';
								} ?>>Active</option>	
								<option value="2" <?php if ($row->status=='2') {
								echo 'selected';
								} ?>>Inactive</option>		
								
							</select>
						</div>
						</div>
					</div>
					
				
			
					
					
				</div>
			</div>
		</div>
	</div>
	<div class="col-lg-4 align-items-center  d-flex">		
		<?php
		if(isset($row))
		{
		?>
		<input type="hidden" name="id" id="id" value="<?php echo $row->id ?>">
		
		<?php
		}
		?>
		<input type="hidden" name="type" id="type" value="<?php echo $type ?>">
		<button type="submit" class="btn btn-info ms-1"><i class="uil uil-file-alt me-1"></i> Save </button>
		<a href="<?= admin_url('user/'.$this->uri->segment(3).'/') ?>" class="btn btn-warning ms-1"> <i class="uil uil-times me-1"></i> Cancel </a>
	</div>  
</form>

