<?php 
echo form_open(admin_url().'rera/savePublicrera', 'method="post" enctype="multipart/form-data" id="public_notice" class="custom-validation"' );?>

	<div class="row">
		<div class="col-lg-6">
			<div class="mb-3"><!----<span class="text-danger">*</span> if mandatory required  ---->
				<label class="form-label" for="">Project Name</label>
				<input id="name"  name="name" value="<?php echo @$row->name?>"  type="text" class="form-control required">
			</div>
		</div> 
		
		<div class="col-lg-3">
			<div class="mb-3">
				<label class="form-label" for="">State</label>
				 <select class="form-control required"  id="state_id" name="state_id" onchange="getvalueattribute(this.value)">
					<option value="">Select</option>
					<?php 
					if(!empty($states))
					{
					foreach ($states as $state)
					{
						$sel="";
						if($state_id== $state->st_id)
						{
							$sel="selected";
						}
					?>
						<option <?php echo $sel?> value="<?= $state->st_id; ?>"><?=  ucfirst($state->st_name); ?></option>
					<?php }}?>
					
				</select>
			</div>
		</div>
		<div class="col-lg-3">
			<div class="mb-3">
				<label class="form-label" for="">City</label>
				 <select class="form-control required"  id="city_id" name="city_id">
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
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Plot Number </label>
				<input id="plot_no"  name="plot_no" value="<?php echo @$row->plot_no?>"   type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Khasra Number </label>
				<input id="khasra_no"  name="khasra_no" value="<?php echo @$row->khasra_no?>"   type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Colony Name </label>
				<input id="colony_name"  name="colony_name" value="<?php echo @$row->colony_name?>"   type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Arera Town Locality </label>
				<input id="town"  name="town" value="<?php echo @$row->town?>"   type="text" class="form-control required">
			</div>
		</div>
		
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Tehsil</label>
				<input id="tehsil"  name="tehsil" value="<?php echo @$row->tehsil?>"   type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">District</label>
				<input id="district"  name="district" value="<?php echo @$row->district?>"   type="text" class="form-control required">
			</div>
		</div>
		
		<div class="col-lg-6">
			<div class="mb-3">
				<label class="form-label" for="">Total</label>
				<input id="total"  name="total" value="<?php echo @$row->total?>"   type="text" class="form-control">
			</div>
		</div>
		
		<div class="col-lg-6">
			<div class="mb-3">
				<label class="form-label" for="">Type Of Project</label>
				<input id="type_of_project"  name="type_of_project" value="<?php echo @$row->type_of_project?>"   type="text" class="form-control required">
			</div>
		</div>
	</div>
	<div class="row">
		 <div class="col-md-4">
			<div class="mb-3">
				<label class="form-label" for="validationCustom02">Project Address </label>
			   <textarea name="address" id="address"  class="form-control required" placeholder="Description" rows="5"><?php echo @$row->address?></textarea>
			</div>
		</div>
		<div class="col-lg-6">	
			<div class="mb-3">
				<label class="form-label" for="validationCustom04">Upload File<span class="text-danger">*(allowed only jpg|png|PDF|pdf)</span></label>
				<div class="drop-zone">
				<?php
				$required="required";
				if(isset($row->pn_img) && (!empty($row->pn_img)))
				{
					$pn_img=$row->pn_img;
					//$required="";
					$img_path=base_url()."allimgs/legalServices/reraNotice/".$row->pn_img;
					//cloudinary_url($pn_img); 
					
					
				?>
			
				 	<div class="drop-zone__thumb" data-label="<?php echo $img_path?>" style="background-image:url('<?= $img_path ?>')"></div>
				 <input type="hidden" name="old_img" id="old_img" value="<?php echo $pn_img?>">
				<?php } else
				{?>
				<span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php }?>
				<input type="file" name="files" id="file" class="drop-zone__input" <?php //echo $required?> <?php //echo $required?>   accept="image/*">
			
			  </div>
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">RERA registration no.</label>
				<input id="rera_regno"  name="rera_regno" value="<?php echo @$row->rera_regno?>"  type="text" class="form-control required">
			</div>
		</div>
		
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Status</label>
				 <select class="form-control required"  id="pn_status" name="pn_status">
					<option value="">Select</option>
					<?php foreach ($status_array as $s_key=>$s_vale): 
						$sel="";
						if(isset($row) && ($row->pn_status== $s_key))
						{
							$sel="selected";
						}
					?>
						<option <?php echo $sel?>  value="<?= $s_key; ?>"><?=  $s_vale; ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>
																
	</div>
	<div class="row mt-2">
		<div class="col text-end">
		<?php
		if(isset($row))
		{
		?>
			<input type="hidden" name="edit_id" id="edit_id" value="<?php echo base64_encode($row->id) ?>">
		<?php
		}
		?>
			<a href="<?= admin_url('rera/rera') ?>" class="btn btn-danger"> <i class="uil uil-times me-1"></i> Cancel </a>
			<button type="submit" class="btn btn-success"> <i class="uil uil-file-alt me-1"></i> Save </button>
		</div> <!-- end col -->
	</div>                                            
<?php echo form_close();?>