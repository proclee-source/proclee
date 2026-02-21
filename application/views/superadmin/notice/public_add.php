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
<?php 
if(isset($row))
{
$publish_date=date("d-m-Y", strtotime($row->publish_date));
}
echo form_open(admin_url().'notice/savePublicNotice', 'method="post" enctype="multipart/form-data" id="public_notice" class="custom-validation"' );?>
	<div class="row">
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Name</label>
				<input id="name"  name="name" value="<?php echo @$row->name?>"  type="text" class="form-control required">
			</div>
		</div>	
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Notice Type</label>
				 <select class="form-control required"  id="nt_id" name="nt_id">
					<option value="" >Select</option>
					<?php 
					if(!empty($noticeTypes))
					{
						foreach ($noticeTypes as $noticeType){ 
						$sel="";
						if(isset($row) && ($row->nt_id== $noticeType->d_id))
						{
							$sel="selected";
						}
					?>
						<option <?php echo $sel?> value="<?= $noticeType->d_id; ?>"><?=  ucfirst($noticeType->title); ?></option>
					<?php }} ?>
				</select>
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">News Paper</label>
				 <select class="form-control required"  id="news_id" name="news_id">
					<option value="">Select</option>
					<?php 
					if(!empty($newspapers))
					{
					foreach ($newspapers as $newspaper)
					{
						$sel="";
						if(isset($row) && ($row->news_id== $newspaper->news_id))
						{
							$sel="selected";
						}
					?>
						<option <?php echo $sel?> value="<?= $newspaper->news_id; ?>"><?=  ucfirst($newspaper->name); ?></option>
					<?php }}?>
				</select>
			</div>
		</div>		
	</div>
	<div class="row">
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Publish Date </label>
				<input id="publish_date"  name="publish_date" value="<?php echo @$publish_date?>" readonly="readonly" required type="text" class="form-control date required">
			</div>
		</div>
		<div class="col-lg-4">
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
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">City</label>
				 <select class="form-control required"  id="cid" name="cid">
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
		
		<div class="col-lg-12">
			<div class="mb-3">
				<label class="form-label" for="">Purpose</label>
				<input id="purpose"  name="purpose" value="<?php echo @$row->purpose?>"  type="text" class="form-control required">
			</div>
		</div>

	</div>
	<div class="row">
		 <div class="col-md-4">
			<div class="mb-3">
				<label class="form-label" for="validationCustom02">Address </label>
			   <textarea name="address" id="address"  class="form-control required" placeholder="Description" rows="5"><?php echo @$row->address?></textarea>
			</div>
		</div>
		<div class="col-lg-4">	
			<div class="mb-3">
				<label class="form-label" for="validationCustom04">Upload File (allowed only jpg|png|PDF|pdf)</label>
				<div class="drop-zone">
				<?php
				//$required="required";
				if(isset($row->pn_img) && (!empty($row->pn_img)))
				{
				    
				  $img_file_tag="<img src=".base_url()."allimgs/legalServices/publicNotice/notice".$row->pn_img." style='width:50px;height:50px'>";
				
					$pn_img=$row->pn_img;
					//$required="";
					$img_path= base_url()."allimgs/legalServices/publicNotice/notice/".$row->pn_img;
					//$img_path=cloudinary_url($pn_img); 
					
					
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
				<label class="form-label" for="">Type of Land</label>
				 <select class="form-control required"  id="land_type" name="land_type">
				 	<option value="">Select</option>
					<option value="Agriculture Land" <?php if(isset($row) && ($row->land_type=='Agriculture Land')){echo "selected";} ?>>Agriculture Land </option>
				 	<option value="Land" <?php if(isset($row) && ($row->land_type=='Land')){echo "selected";} ?>>Land</option>
					<option value="Plot" <?php if(isset($row) && ($row->land_type=='Plot')){echo "selected";} ?>>Plot</option>
					<option value="Residential Building" <?php if(isset($row) && ($row->land_type=='Residential Building')){echo "selected";} ?>>Residential Building</option>
					<option value="Residential Plot" <?php if(isset($row) && ($row->land_type=='Residential Plot')){echo "selected";} ?> >Residential Plot</option>
					<option value="Residential Land"<?php if(isset($row) && ($row->land_type=='Residential Land')){echo "selected";} ?>>Residential Land</option>
					<option value="Commercial Building" <?php if(isset($row) && ($row->land_type=='Commercial Building')){echo "selected";} ?>>Commercial Building</option>
					<option value="Commercial Plot" <?php if(isset($row) && ($row->land_type=='Commercial Plot')){echo "selected";} ?>>Commercial Plot</option>
					<option value="Commercial Shop" <?php if(isset($row) && ($row->land_type=='Commercial Shop')){echo "selected";} ?>>Commercial Shop</option>
					<option value="Shop" <?php if(isset($row) && ($row->land_type=='Shop')){echo "selected";} ?>>Shop</option>
				 </select>
				<!-- <input id="land_type"  name="land_type" value="<?php //echo @$row->land_type?>" required type="text" class="form-control required"> -->
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Advocate Name</label>
				<input id="advo_name"  name="advo_name" value="<?php echo @$row->advo_name?>"  type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Advocate Contact Number</label>
				<textarea id="advo_cno" name="advo_cno"  class="form-control required" placeholder="<?php echo @$row->advo_cno ?>"><?php echo @$row->advo_cno ?></textarea>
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
		<?php if(isset($row)){ ?>
			<input type="hidden" name="edit_id" id="edit_id" value="<?php echo base64_encode($row->pn_id) ?>">
	<?php if (!empty($row->pn_img)) { ?>
            <a href="<?= $img_path ?>"  download class="btn btn-primary"><i class="uil uil-download-alt me-1"></i> Download file </a>
            <?php }  }?>
			<a href="<?= admin_url('notice/notice') ?>" class="btn btn-danger"> <i class="uil uil-times me-1"></i> Cancel </a>
			<button type="submit" class="btn btn-success"> <i class="uil uil-file-alt me-1"></i> Save </button>
		</div> <!-- end col -->
	</div>                                            
<?php echo form_close();?>
