<?php
$display_form="";
if($this->session->flashdata('response') && $this->session->flashdata('response')['code']=="error_msg")
{
	$display_form="";
	$display_tbl='style="display:none"';
}
else if(!empty($res))
{
	$display_form='style="display:none"';
}

$folder="bio/";
if(!empty($res))
{
	
?>
<table id="dataTable" class="table  dt-responsive nowrap " <?php echo @$display_tbl?>> 
	<tr>
		<th>Title</th>
		<th><span  id="m_title"><?= $res->title ?> </span>
		<?php
		
		if(!empty($res->img))
		{
			$img=base_url()."allimgs/legalServices/publicNotice/".$res->img; 
			$img_file_tag="<img src=".base_url()."allimgs/legalServices/publicNotice/".$res->img." style='width:50px;height:50px'>";
			echo '<a target="_blank" href="'.$img.'">'.$img_file_tag.'</a>';
			
// 			$img=cloudinary_url($res->img); 
// 			echo '<a target="_blank" href="'.$img.'">'.cl_image_tag($res->img, array("height" => 50, "width" => 50, "crop" => "scale")).'</a>';
			
		}
		?>
		<a  href="#" onclick="editData()" class="px-3 text-primary">
			<i class="uil uil-pen font-size-18"></i>
		</a>
		</th>
	</tr>	
	<tr>
	<th>Caption</th>
	<td id=""><?php if(!empty($res->caption)){ echo '<span id="m_caption">'.$res->caption.'</span>';} else {echo "-";} ?></td></tr>
	<tr>
	<th>Description</th>
	<td><?php if(!empty($res->description)){ echo '<span id="m_desc">'.$res->description.'</span>';} else { echo "-";} ?></td></tr>
</table>
 <?php

}

 ?>
<form id="editForm" action="<?= admin_url().'notice/saveBioPublicNotice' ?>" method="post" enctype="multipart/form-data" class="custom-validation " <?php echo $display_form?>>
 <?= csrftoken() ?>
	<div class="row">
		<div class="col-md-12">
			<div class="mb-3">
				<label class="form-label" for="validationCustom01">Title</label>
				<input name="title" type="text" class="form-control" id="title" placeholder="Title" value="<?php echo @$res->title?>" required>
			</div>
		</div>
		<div class="col-md-12">
			<div class="mb-3">
				<label class="form-label" for="validationCustom02">Caption</label>
			   <textarea name="caption" id="caption" class="form-control" placeholder="Caption" rows="5"><?php echo @$res->caption?></textarea>			   
			</div>
		</div>
		<div class="col-md-12">
			<div class="form-group">
				<label class="form-label" for="validationCustom04">Upload Image<span class="text-danger">* (allowed only jpg|jpeg|png)</span></label>
				<div class="drop-zone">
					<?php
					$required="required";
					if(isset($res->img) && (!empty($res->img)))
					{
				// 		$img=$res->img;
				// 		$img_path=cloudinary_url($res->img); 
				// 		$required="";	
						
						$img=$res->img;
						$img_path=base_url()."allimgs/legalServices/publicNotice/".$res->img; 
						$required="";
					?>
				
						<div class="drop-zone__thumb" data-label="<?= $img_path ?>" style="background-image:url('<?= $img_path ?>');background-size: contain;background-repeat: no-repeat;background-position: center;background-color: transparent;"></div>
					 <input type="hidden" name="old_img" id="old_img" value="<?php echo $img?>">
					<?php } else
					{?>
					<span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php }?>
					<input type="file" name="files" id="files" class="drop-zone__input <?php echo $required?>" <?php echo $required?>   accept="image/*">			
				</div>			
			</div>
		</div>
		<div class="col-md-12">
			<div class="mb-3">
				<label class="form-label" for="validationCustom02">Description</label>
			   <textarea name="desc" id="desc" class="form-control" placeholder="Description" rows="5"><?php echo @$res->description?></textarea>			   
			</div>
		</div>
	</div>
	
	<div class="col-lg-4 align-items-center  d-flex">		
		<button type="submit" class="btn btn-info ms-1"> <i class="uil uil-file-alt me-1"></i> Save </button>
		<?php
	if(!empty($res))
	{
	?>
		<input type="hidden" name="edit_id" id="edit_id" value="<?php echo base64_encode($res->cat_id) ?>">

		<a href="<?= admin_url().'notice/index/' ?>" class="btn btn-warning ms-1"> <i class="uil uil-times me-1"></i> Cancel </a>
	<?php
	}
	
	?>
	</div>  
</form>






