<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
	<thead>
		<tr>
			<th colspan="4">City List</th>
		</tr>
		<tr>
			<th>S. no.</th>
			<th>City</th>
			<th>State</th>
			<th>Action</th>
		</tr>
	</thead>
	
	<tbody>
	<?php 
		$count=1;
		if(!empty($results)){
		foreach($results as $row){
	?> 
		<tr>
			<td><?= $count ?></td>
			<td><?= ucfirst($row->city_name) ?></td>
			<td><?= ucfirst($row->st_name)?></td>
			<td>
				<a  href="<?php echo admin_url("location/EditCity?edit_id=".base64_encode($row->cid))?>" class="px-3 text-primary"><i class="uil uil-pen font-size-18"></i></a>
				<a href="javascript:void(0)" data-id="<?= base64_encode($row->cid) ?>" data-html="Are you sure want to Delete this record ?" class="px-3 text-danger data-delete"><i class="uil uil-trash-alt font-size-18"></i></a>
				
			 </td>
		</tr>
	 <?php
	 $count++;
		}
	}
	 ?>
	 </tbody>
</table>