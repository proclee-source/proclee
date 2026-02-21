<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
	<thead>
		
		<tr>
			<th>S. no.</th>
			<th>Name</th>
			<th>Notice Type</th>
			<th>News Paper</th>
			<th>Publish Date</th>
			<th>State</th>
			<th>City</th>
			<th>Status</th>
			<th>Action</th>
			
		</tr>
	</thead>
	
	<tbody>
	<?php 
		$count=1;
		if(!empty($results)){
		
		foreach($results as $row){
			
			$publish_date=date("d-M-Y", strtotime($row->publish_date));
			$pn_status=$row->pn_status;
			if($pn_status==1)
			{
				$pn_status_cls="btn-success";
				$up_st=$status_array[2];
				$up_val=2;
			}
			else
			{
				$pn_status_cls="btn-danger";
				$up_st=$status_array[1];
				$up_val=1;
			}
			$pn_status='<span class="btn btn-sm '.$pn_status_cls.'">'.$status_array[$pn_status].'</span>';
			
			
			$pn_status='<a rel="'.$up_val.'" href="javascript:void(0)" data-id="'. base64_encode($row->pn_id).'"  data-html="Are you sure want to '.$up_st.' this record ?" class="data-status">'.$pn_status.'</a>';
			if(!empty($row->pn_img))
			{
				if(file_exists('publicNotice/'.$row->pn_img))
				{
					$img='<a title="View File" target="_blank" href="'.base_url().'/publicNotice/'.$row->pn_img.'"><i class="uil uil-eye"></i></a>';
				}
			}
	?> 
		<tr>
			<td><?= $count ?></td>
			<td><?= ucfirst($row->name) ?></td>
			<td><?= ucfirst($row->notice_name) ?></td>
			<td><?= ucfirst($row->newspaper) ?></td>
			<td><?= $publish_date ?></td>
			<td><?= ucfirst($row->st_name) ?></td>
			<td><?= ucfirst($row->city_name)  ?></td>			
			<td><?= $pn_status ?></td>
			<td>
				<?= $img ?>
				<a  href="<?php echo admin_url("notice/details/".base64_encode($row->pn_id))?>" class="px-3 text-primary"><i class="uil uil-search font-size-18"></i></a>
				<a  href="<?php echo admin_url("notice/notice?edit_id=".base64_encode($row->pn_id))?>" class="px-3 text-primary"><i class="uil uil-pen font-size-18"></i></a>
				<a href="javascript:void(0)" data-id="<?= base64_encode($row->pn_id) ?>" data-html="Are you sure want to Delete this record ?" class="px-3 text-danger data-delete"><i class="uil uil-trash-alt font-size-18"></i></a>
				
			 </td>
		</tr>
	 <?php
	 $count++;
		}
	}
	 ?>
	 </tbody>
</table>