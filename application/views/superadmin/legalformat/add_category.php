	<form action="<?= admin_url().'legalformat/saveDocument' ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
 <?= csrftoken() ?>
	<div class="row">
		<div id="mainbar" class="">
			<div class="col-md-12 mt-3" id="conbar">
				<div class="row">
				    <div class="col-md-4">
						<div class="form-group">
							<label>Select Category</label>
							<select class="form-control required" required id="ct_id" name="ct_id">
					<option value="" >Select</option>
					<?php 
					if(!empty($legal_service_list))
					{ echo $legal_service_list;
						foreach ($legal_service_list as $noticeType){ 
						$sel="";
						if(isset($row) && ($row->ct_id== $noticeType->d_id))
						{
							$sel="selected";
						}
					?>
						<option <?php echo $sel?> value="<?= $noticeType->d_id; ?>"><?=  ucfirst($noticeType->title); ?></option>
					<?php }} ?>
				</select>
							
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label>Title</label>
							<input type="text" name="title[]" id="" value="<?php echo @$row->title?>" required class="form-control required">
						</div>
					</div>
					
					<div class="col-md-3">
						
					<div class="form-group">
					<label class="form-label" for="validationCustom04">Upload <?php echo $file_type?><span class="text-danger">*</span></label>
			
						
							<?php
							$required="required";
							if(isset($row->img) && (!empty($row->img)))
							{
								
								$img=base_url()."allimgs/legalServices/manage_category/".$row->img;
								$required="";
							?>
							
					<div class="drop-zone"><div class="drop-zone__thumb" data-label="<?php echo $img?>" style="background-image:url('<?= $img ?>')"></div></div>
					 <input type="hidden" name="old_img" id="old_img" value="<?php echo $row->img?>">
					<?php } ?>
							
						<input type="file" name="files[]" <?php echo $required?> class="form-control <?php echo $required?>" <?php echo $img_type?> >
							
					</div>
				</div>
			
					
					<?php
					if(!isset($row))
					{
					?>
					<div class="col-md-1 d-flex align-items-end justify-content-end">
						<button type="button" onclick="addbar()" class="btn btn-info ms-1 addbtn">+</button>
					</div>
					<?php
					}
					?>
				</div>
			</div>
		
		</div>
	</div><br>
	<div class="col-lg-4 align-items-center  d-flex">		
		<?php
		if(isset($row))
		{
		?>
		<input type="hidden" name="d_id" id="d_id" value="<?php echo base64_encode($row->d_id) ?>">
		
		<?php
		}
		?>
		<input type="hidden" name="type" id="type" value="<?php echo $type ?>">
		<button type="submit" class="btn btn-info ms-1"><i class="uil uil-file-alt me-1"></i> Save </button>
		<a href="<?= admin_url('legalformat/'.$this->uri->segment(3).'/') ?>" class="btn btn-warning ms-1"> <i class="uil uil-times me-1"></i> Cancel </a>
	</div>  
</form>