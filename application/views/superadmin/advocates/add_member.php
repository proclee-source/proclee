<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style type="text/css">
	span#select2-city-container {
		border: none !important;
		line-height: 20px;
	}

span.select2-selection.select2-selection--single {display: block;
    width: 100% !important;
    padding: 0.47rem 0.75rem;
    font-size: .9rem;
    font-weight: 400;
    line-height: 1.5;
    color: #495057;
    background-color: #fff;
    background-clip: padding-box;
    border: 1px solid #ced4da;height: 40px !important;}

span.select2-selection__arrow {
	display: none;
}
span.select2.select2-container.select2-container--default {
    width: 100% !important;
}
</style>
<form action="<?= admin_url().'advocates/saveMembers' ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
 <?= csrftoken() ?>
	 
		<fieldset>
			<legend>Perosnal Details</legend>
			<div class="row">
				<div class="col-lg-6">
					<div class="mb-4">
						<label class="form-label" for="">Advocate Name <span class="text-danger">*</span></label>
						<input id="name"  name="name" value="<?php echo @$row->name?>" required type="text" class="form-control required">
					</div>
				</div>
				<div class="col-lg-3">
					<div class="mb-4">
						<label class="form-label" for="">Mobile Number <span class="text-danger">*</span></label>
						<input id="cno"  name="cno" value="<?php echo @$row->cno?>" required type="text" class="form-control required">
					</div>
				</div>
				<div class="col-lg-3">
					<div class="mb-4">
						<label class="form-label" for="">Email<span class="text-danger"></span></label>
						<input id="email_id"  name="email_id" value="<?php echo @$row->email_id?>"  type="email" class="form-control">
					</div>
				</div>
				<div class="col-lg-3">
					<div class="mb-4">
						<label class="form-label" for="">State<span class="text-danger">*</span></label>
						 <select class="form-control required" required id="state_id" name="state_id" onchange="getvalueattribute(this.value)">
							<option value="">Select City</option>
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
					<div class="form-group mb-4">
						<label class="form-label" for="">City<span class="text-danger">*</span></label>
						<select class="select form-control required" required id="city" name="city" >
						<option value="">Select</option>
						<?php 
						if(isset($cites))
						{
							foreach ($cites as $city)
							{
								$sel="";
								if(isset($row) && ($row->city==$city->cid))
								{
									$sel="selected";
								}
							?>
								<option <?php echo $sel?> value="<?= $city->cid; ?>"><?=  ucfirst($city->name); ?></option>
							<?php 
							}
						}
						?>

						</select>
						
					</div>
				</div>
				<div class="col-lg-3">
					<div class="mb-4">
						<label class="form-label" for="">Address<span class="text-danger">*</span></label>
						<textarea id="address"  name="address" required  class="form-control required"><?= @$row->address?></textarea>
					</div>
				</div>				
				<div class="col-md-3">						
					<div class="form-group">
						<label class="form-label" for="validationCustom04">Upload Photo</label>
						<div class="drop-zone">
						<?php
						$required="required";
						if(isset($row->upload_file) && (!empty($row->upload_file)))
						{
							//$upload_file=$row->upload_file;
							$upload_file=base_url()."allimgs/legalServices/members/".$row->upload_file;
							//$upload_file=cloudinary_url($row->upload_file); 
							$required="";
						?>
					
						<div class="drop-zone__thumb" data-label="<?php echo $upload_file?>" style="background-image:url('<?= $upload_file ?>')"></div>
						 <input type="hidden" name="old_img" id="old_img" value="<?php echo $row->upload_file?>">
						<?php } else
						{?>
						<span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php }?>
						<input type="file" name="file" id="file_adhar" class="drop-zone__input <?php echo $required?>" <?php echo $required?> accept="image/*">
					
					  </div>							
					</div>
				</div>
			</div>
		</fieldset>
		<fieldset>
			<legend>Document Details/Verfication</legend>
			<div class="row">
				<div class="col-lg-3">
					<div class="mb-4">
						<label class="form-label" for="">Aadhar Number<span class="text-danger">*</span></label>
						<input type="text" name="adhar_no" id="adhar_no" data-type="adhaar-number" placeholder="Aadhar Number" maxLength="14" required class="form-control required" value="<?php echo @$row->adhar_no?>">
					</div>
				</div>	
				<div class="col-lg-3">
					<div class="mb-4">
						<label class="form-label" for="">PAN<span class="text-danger">*</span></label>
						<input type="text" name="pan" id="pan" data-type="PAN-CARD" placeholder="PAN" maxLength="10" required class="form-control required uppercase" value="<?php echo @$row->pan?>">
					</div>
				</div>
				<div class="col-lg-3">
					<div class="mb-4">
						<label class="form-label" for="">Saviour Number<span class="text-danger">*</span></label>
						<input type="text" name="ssn" id="ssn" data-type="SSN" placeholder="Saviour Number"  maxLength="20"  class="form-control required" required value="<?php echo @$row->ssn?>">
					</div>
				</div>
			</div>
			<div class="row">				
				<div class="col-lg-3">	
					<div class="mb-4">
						<label class="form-label" for="validationCustom04">Upload Aadhar<span class="text-danger">*</span></label>
						<div class="drop-zone">
						<?php
						$required="required";
						if(isset($row->adhar_file) && (!empty($row->adhar_file)))
						{
							$required="";
							$adhar_file=base_url()."allimgs/legalServices/members/".$row->adhar_file;
							//$adhar_file=cloudinary_url($row->adhar_file); 
						?>
					
						<div class="drop-zone__thumb" data-label="<?php echo $adhar_file?>" style="background-image:url('<?= $adhar_file ?>')"></div>
						 <input type="hidden" name="old_img_adhar" id="old_img_adhar" value="<?php echo $row->adhar_file?>">
						<?php } else
						{?>
						<span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php }?>
						<input type="file" name="file_adhar" id="file_adhar" class="drop-zone__input <?php echo $required?>" <?php echo $required?> accept="image/*">
					
					  </div>
					</div>
				</div>
				<div class="col-lg-3">	
					<div class="mb-4">
						<label class="form-label" for="validationCustom04">Upload PAN<span class="text-danger">*</span></label>
						<div class="drop-zone">
						<?php
						$required="required";
						if(isset($row->pan_file) && (!empty($row->pan_file)))
						{
						    $pan_file=base_url()."allimgs/legalServices/members/".$row->pan_file;
							//$pan_file=cloudinary_url($row->pan_file); 
							$required="";
						?>
					
						<div class="drop-zone__thumb" data-label="<?php echo $pan_file?>" style="background-image:url('<?= $pan_file ?>')"></div>
						 <input type="hidden" name="old_img_pan" id="old_img_pan" value="<?php echo $row->pan_file?>">
						<?php } else
						{?>
						<span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php }?>
						<input type="file" name="file_pan" id="file_pan" class="drop-zone__input <?php echo $required?>" <?php echo $required?> accept="image/*">
					
					  </div>
					</div>
				</div>
				<div class="col-lg-3">	
					<div class="mb-4">
						<label class="form-label" for="validationCustom04">Upload Saviour<span class="text-danger">*</span></label>
						<div class="drop-zone">
						<?php
						$required="required";
						if(isset($row->ssn_file) && (!empty($row->ssn_file)))
						{
						  $ssn_file=base_url()."allimgs/legalServices/members/".$row->ssn_file;
							//$ssn_file=cloudinary_url($row->ssn_file); 
							$required="";
						?>
					
						<div class="drop-zone__thumb" data-label="<?php echo $ssn_file?>" style="background-image:url('<?= $ssn_file ?>')"></div>
						 <input type="hidden" name="old_img_ssn" id="old_img_ssn" value="<?php echo $row->ssn_file;?>">
						<?php } else
						{?>
						<span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php }?>
						<input type="file" name="file_ssn" id="file_ssn" class="drop-zone__input <?php echo $required?>" <?php echo $required?>   accept="image/*">
					
					  </div>
					</div>
				</div>
			</div>				
		</fieldset>
		<fieldset>
		<legend>Company Details</legend>
			<div class="row">
				<div class="col-lg-4">
					<div class="mb-4">
						<label class="form-label" for="">Company Name</label>
						<input id="company"  name="company" value="<?php echo @$row->company?>"  type="text" class="form-control ">
					</div>
				</div>
				<div class="col-lg-4">
					<div class="mb-4">
						<label class="form-label" for="">Operation From</label>
						<input id="operating_from"  name="operating_from" value="<?php echo @$row->operating_from?>"  type="text" class="form-control date ">
					</div>
				</div>
				<div class="col-md-3">						
					<div class="form-group">
						<label class="form-label" for="validationCustom04">Company Logo</label>
						<div class="drop-zone">
						<?php
						$required="";
						if(isset($row->logo_file) && (!empty($row->logo_file)))
						{
						    $logo_file=base_url()."allimgs/legalServices/members/".$row->logo_file;
							//$logo_file=cloudinary_url($row->logo_file); 
							$required="";
						?>
					
						<div class="drop-zone__thumb" data-label="<?php echo $logo_file?>" style="background-image:url('<?=$logo_file ?>')"></div>
						 <input type="hidden" name="old_img_logo" id="old_img_logo" value="<?php echo $row->logo_file?>">
						<?php } else
						{?>
						<span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php }?>
						<input type="file" name="company_logo" id="company_logo" class="drop-zone__input <?php echo $required?>" <?php echo $required?> accept="image/*">					
					  </div>							
					</div>
				</div>
			</div>
		</fieldset>
		<div class="col-lg-3">
			<div class="mb-4">
				<label class="form-label" for="">Intrested in<span class="text-danger">*</span></label>
				<select class="form-control required select" required id="intrest_id" name="intrest_id[]" multiple  data-mdb-filter="true" >
				<?php 
				$intrest_arry=array();
				if(isset($row) && (!empty($row->intrest_id)))
				{
					$intrest_arry=explode(",",$row->intrest_id);
				}
				if(!empty($intrested_member_array))
				{
					foreach ($intrested_member_array as $key=>$val)
					{
						$sel="";
						if(!empty($intrest_arry) && (in_array($key,$intrest_arry)))
						{
							$sel="selected";
						}
					?>
					<option <?php echo $sel?> value="<?= $key; ?>"><?=  ucfirst($val); ?></option>
					<?php 
					}
				}
				?>
				</select>
			</div>
		</div>
		
		<div class="col-lg-3">
			<div class="mb-4">
				<label class="form-label checkbox" for="">Verify</label>
				<?php 
				$chk="";				
				if(isset($row) && ($row->verify_status==1))
				{
					$chk="checked";
				}
				?>
				<input type="checkbox" <?php echo $chk?> name="verify_status" id="verify_status" class="checkbox ">
			</div>
		</div>
		
		<div class="col-lg-4 align-items-center  d-flex">		
			<?php
			if(isset($row))
			{
			?>
			<input type="hidden" name="m_id" id="m_id" value="<?php echo base64_encode($row->m_id) ?>">
			
			<?php
			}
			?>
		
			<button type="submit" class="btn btn-info ms-1"><i class="uil uil-file-alt me-1"></i> Save </button>
			<a href="<?= admin_url('advocates/members/') ?>" class="btn btn-warning ms-1"> <i class="uil uil-times me-1"></i> Cancel </a>
		</div> 
	</div>
</form>
