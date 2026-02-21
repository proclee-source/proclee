<?php 
if(isset($row))
{
$publish_date=date("d-m-Y", strtotime($row->publish_date));
}
echo form_open(admin_url().'notice/savePublicNotice', 'method="post" enctype="multipart/form-data" id="public_notice" class="custom-validation"' );?>
	<div class="row">
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Name<span class="text-danger">*</span></label>
				<input id="name"  name="name" value="<?php echo @$row->name?>" required type="text" class="form-control required">
			</div>
		</div>	
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Notice Type<span class="text-danger">*</span></label>
				 <select class="form-control required" required id="nt_id" name="nt_id">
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
				<label class="form-label" for="">News Paper<span class="text-danger">*</span></label>
				 <select class="form-control required" required id="news_id" name="news_id">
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
				<label class="form-label" for="">Publish Date <span class="text-danger">*</span></label>
				<input id="publish_date"  name="publish_date" value="<?php echo @$publish_date?>" readonly="readonly" required type="text" class="form-control date required">
			</div>
		</div>
		<div class="col-lg-4">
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
				<label class="form-label" for="">City<span class="text-danger">*</span></label>
				 <select class="form-control required" required id="cid" name="cid">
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
	</div>
	<div class="row">
		 <div class="col-md-4">
			<div class="mb-3">
				<label class="form-label" for="validationCustom02">Address <span class="text-danger">*</span></label>
			   <textarea name="address" id="address" required class="form-control required" placeholder="Description" rows="5"><?php echo @$row->address?></textarea>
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
					
				?>
			
				 	<div class="drop-zone__thumb" data-label="<?php echo $pn_img?>" style="background-image:url('<?= base_url()."/publicNotice/".$pn_img ?>')"></div>
				 <input type="hidden" name="old_img" id="old_img" value="<?php echo $pn_img?>">
				<?php } else
				{?>
				<span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php }?>
				<input type="file" name="file" id="file" class="drop-zone__input <?php echo $required?>" <?php echo $required?>   accept="image/*">
			
			  </div>
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Type of Land<span class="text-danger">*</span></label>
				<input id="land_type"  name="land_type" value="<?php echo @$row->land_type?>" required type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Advocate Name<span class="text-danger">*</span></label>
				<input id="advo_name"  name="advo_name" value="<?php echo @$row->advo_name?>" required type="text" class="form-control required">
			</div>
		</div>
		<div class="col-lg-4">
			<div class="mb-3">
				<label class="form-label" for="">Advocate Contact Number<span class="text-danger">*</span></label>
				<input id="advo_cno"  name="advo_cno" value="<?php echo @$row->advo_cno?>" required type="text" class="form-control required">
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
			<input type="hidden" name="edit_id" id="edit_id" value="<?php echo base64_encode($row->pn_id) ?>">
		<?php
		}
		?>
			<a href="<?= admin_url('notice/notice') ?>" class="btn btn-danger"> <i class="uil uil-times me-1"></i> Cancel </a>
			<button type="submit" class="btn btn-success"> <i class="uil uil-file-alt me-1"></i> Save </button>
		</div> <!-- end col -->
	</div>                                            
<?php echo form_close();?>