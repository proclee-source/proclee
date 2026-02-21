<?php
$display_form="";
if($this->session->flashdata('response') && $this->session->flashdata('response')['code']=="intro_error_msg")
{
	$display_form="";
	$display_tbl='style="display:none"';
}
else if(!empty($serveice_intro))
{
	$display_form='style="display:none"';
}

if(!empty($serveice_intro))
{
	
?>
<table id="dataTable" class="table  dt-responsive nowrap " <?php echo @$display_tbl?>> 
	<tr>
		<th>Title</th>
		<td><span  id="m_title"><?= $serveice_intro->title ?> </span>
		<a  href="#" onclick="editData()" class="px-3 text-primary">
			<i class="uil uil-pen font-size-18"></i>
		</a>
		</td>
	</tr>	
	<tr>
	<th>Caption</th>
	<td id=""><?php if(!empty($serveice_intro->caption)){ echo '<span id="m_caption">'.$serveice_intro->caption.'</span>';} else {echo "-";} ?></td></tr>
</table>
 <?php

}

 ?>
<form id="editForm" action="<?= admin_url().'propertyact/categorybio' ?>" method="post" enctype="multipart/form-data" class="custom-validation " <?php echo $display_form?>>
 <?= csrftoken() ?>
	<div class="row">
		<div class="col-md-12">
			<div class="mb-3">
				<label class="form-label" for="validationCustom01">Title</label>
				<input name="title" type="text" class="form-control" id="title" placeholder="Title" value="<?php echo @$serveice_intro->title?>" required>
			</div>
		</div>
		<div class="col-md-12">
			<div class="mb-3">
				<label class="form-label" for="validationCustom02">Caption</label>
			   <textarea name="caption" id="caption" class="form-control" placeholder="Caption" rows="5"><?php echo @$serveice_intro->caption?></textarea>			   
			</div>
		</div>		
	</div>
	
	<div class="col-lg-4 align-items-center  d-flex">		
		<button type="submit" class="btn btn-info ms-1"> <i class="uil uil-file-alt me-1"></i> Save </button>
		<?php
	if(!empty($serveice_intro))
	{
	?>
		<input type="hidden" name="edit_id" id="edit_id" value="<?php echo base64_encode($serveice_intro->cat_id) ?>">

		<a href="<?= admin_url().'propertyact/categorybio/' ?>" class="btn btn-warning ms-1"> <i class="uil uil-times me-1"></i> Cancel </a>
	<?php
	}
	
	?>
	</div>  
</form>

