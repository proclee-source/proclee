<?= form_open(admin_url().'propertycourt/savePublicpropertycourt', 'method="post" enctype="multipart/form-data" id="public_propertycourt" class="custom-validation"' );?>
	<div class="row">
		<div class="col-lg-6">
			<div class="mb-3">
				<label class="form-label" for="">Petitioner<span class="text-danger">*</span></label>
				<input id="name"  name="name" value="<?php echo @$row->name?>" required type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-6">
			<div class="mb-3">
				<label class="form-label" for="">Respondant<span class="text-danger">*</span></label>
				<input id="respondant"  name="respondant" value="<?php echo @$row->respondant?>" required type="text" class="form-control required">
			</div>
		</div>
	</div>
	<div class="row">
		 <div class="col-md-4">
			<div class="mb-3">
				<label class="form-label" for="validationCustom02">Property address <span class="text-danger">*</span></label>
			   <textarea name="property_address" id="property_address" required class="form-control required" placeholder="Description" rows="5"><?php echo @$row->property_address?></textarea>
			</div>
		</div>
		<div class="col-lg-4">	
			<div class="mb-3">
				<label class="form-label" for="validationCustom04">Upload File<span class="text-danger">*(allowed only jpg|png|PDF|pdf)</span></label>
				<div class="drop-zone">
				<?php
				$required="required";
				if(isset($row->pn_img) && (!empty($row->pn_img)))
				{
					$pn_img=$row->pn_img;
					$required="";
					$img_path=base_url()."allimgs/legalServices/courtNotice/".$row->pn_img; 
					
					
				?>
			
				 	<div class="drop-zone__thumb" data-label="<?php echo $img_path?>" style="background-image:url('<?= $img_path ?>')"></div>
				 <input type="hidden" name="old_img" id="old_img" value="<?php echo $pn_img?>">
				<?php } else
				{?>
				<span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php }?>
				<input type="file" name="files" id="file" class="drop-zone__input <?php echo $required?>" <?php echo $required?>   accept="image/*">
			
			  </div>
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Court Name<span class="text-danger">*</span></label>
				<input id="court_name"  name="court_name" value="<?php echo @$row->court_name?>" required type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">CRN Number<span class="text-danger">*</span></label>
				<input id="crn_no"  name="crn_no" value="<?php echo @$row->crn_no?>" required type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Case Number<span class="text-danger">*</span></label>
				<input id="case_no"  name="case_no" value="<?php echo @$row->case_no?>" required type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Plot Number<span class="text-danger">*</span></label>
				<input id="plot_no"  name="plot_no" value="<?php echo @$row->plot_no?>" required type="text" class="form-control required">
			</div>
		</div>	
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Khasra Number<span class="text-danger">*</span></label>
				<input id="khasra_no"  name="khasra_no" value="<?php echo @$row->khasra_no?>" required type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Colony Name<span class="text-danger">*</span></label>
				<input id="colony_name"  name="colony_name" value="<?php echo @$row->colony_name?>" required type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Tehsil<span class="text-danger">*</span></label>
				<input id="tehsil"  name="tehsil" value="<?php echo @$row->tehsil?>" required type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">District<span class="text-danger">*</span></label>
				<input id="district"  name="district" value="<?php echo @$row->district?>" required type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Town<span class="text-danger">*</span></label>
				<input id="town"  name="town" value="<?php echo @$row->town?>" required type="text" class="form-control required">
			</div>
		</div>
	
		
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Status<span class="text-danger">*</span></label>
				 <select class="form-control required" required id="pn_status" name="pn_status">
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
			<a href="<?= admin_url('propertycourt/propertycourt') ?>" class="btn btn-danger"> <i class="uil uil-times me-1"></i> Cancel </a>
			<button type="submit" class="btn btn-success"> <i class="uil uil-file-alt me-1"></i> Save </button>
		</div> <!-- end col -->
	</div>                                            
<?php echo form_close();?>