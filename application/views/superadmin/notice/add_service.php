<form action="<?= admin_url().'notice/saveServices' ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
 <?= csrftoken() ?>
	<div class="row">
		<div id="mainbar" class="">
			<div class="col-md-12 mt-3" id="conbar">
				<div class="row">
					<!-- <div class="col-md-4">
						<div class="form-group">
							<label>Priority</label>
							<input type="text" name="priority[]" id="" value="<?php echo @$row->priority?>" required class="form-control required">
						</div>
					</div> -->
					<div class="col-md-4">
						<div class="form-group">
							<label>Title</label>
							<input type="text" name="title[]" id="" value="<?php echo @$row->title?>" required class="form-control required">
						</div>
					</div>
					<div class="col-md-3">
						
					<div class="form-group">
					<label class="form-label" for="validationCustom04">Upload Image<span class="text-danger">*</span></label>
						<?php
						$required="required";
						if(isset($row->img) && (!empty($row->img)))
						{
							$img=base_url()."allimgs/legalServices/services/".$row->img;
													
							$required="";
						?>
							
					<div class="drop-zone"><div class="drop-zone__thumb" data-label="<?php echo $img?>" style="background-image:url('<?= $img ?>')"></div></div>
					 <input type="hidden" name="old_img" id="old_img" value="<?php echo $row->img?>">
					<?php } ?>
						<input type="file" name="files[]" <?php echo $required?> class="form-control <?php echo $required?>" <?php echo $img_type?> >
					</div>
				</div>
			
					<div class="col-md-4">
						<div class="form-group">
							<label>Description</label>
							<textarea type="text" name="desc[]"  required  class="form-control required"><?php echo @$row->description?></textarea>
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
	</div>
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
		<a href="<?= admin_url('notice/'.$this->uri->segment(3).'/') ?>" class="btn btn-warning ms-1"> <i class="uil uil-times me-1"></i> Cancel </a>
	</div>  
</form>