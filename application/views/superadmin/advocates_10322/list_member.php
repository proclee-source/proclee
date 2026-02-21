<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap">
	<thead>
		<tr>
			<th>S. no.</th>
			<th>Name</th>
			<th>Mobile No</th>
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
			
			$verify_status=$row->verify_status;
			if($verify_status==1)
			{
				$status_cls="btn-success";
				$up_st="Not-Verify";
				$up_val=2;
				$title="Verified";
				$verify_status='<span class="btn btn-sm '.$status_cls.'">'.$title.'</span>';
				$verify_status='<a rel="'.$up_val.'" href="javascript:void(0)" data-id="'. base64_encode($row->m_id).'"  data-html="Are you sure want to '.$up_st.' this record ?" class="data-status">'.$verify_status.'</a>';
			}
			else
			{
				$status_cls="btn-danger";
				$up_val=1;
				$title="Not-Verified";				
				$verify_status='<span class="btn btn-sm '.$status_cls.'">'.$title.'</span>';
				$verify_status='<a href="'.admin_url("advocates/verification/".base64_encode($row->m_id)).'">'.$verify_status.'</a>';
			}
			
			$upload_file="NA";
			if(!empty($row->upload_file))
			{
				if(file_exists('members/'.$row->upload_file))
				{
					$upload_file='<a target="_blank" href="'.base_url().'/members/'.$row->upload_file.'"><i class="uil uil-file font-size-18"></i></a>';
				}
			}
			$intrests='';
			if(!empty($row->intrest_id))
			{
				$intrest_arry=explode(",",$row->intrest_id);
				if(!empty($intrest_arry))
				{
					foreach ($intrest_arry as $intrest_idl)
					{
						$intrests.=$intrested_member_array[$intrest_idl]."<br>";
					}
				}
			}
			
			
	?> 
		<tr>
			<td><?= $count ?></td>
			<td><?= ucfirst($row->name) ?></td>			
			<td><?= $row->cno ?></td>
			<td><?= ucfirst($row->st_name)  ?></td>
			<td><?= ucfirst($row->city_name)  ?></td>			
			<td><?= $verify_status ?></td>
			
			<td>
				<a  href="<?php echo admin_url("advocates/details/".base64_encode($row->m_id))?>" class="px-3 text-primary"><i class="uil uil-eye font-size-18"></i></a>
				<?php
				if(!isset($verify_status_pg))
				{
				?>
				<a  href="<?php echo admin_url("advocates/members/?edit_id=".base64_encode($row->m_id))?>" class="px-3 text-primary"><i class="uil uil-pen font-size-18"></i></a>
				<a href="javascript:void(0)" data-id="<?= base64_encode($row->m_id) ?>" data-html="Are you sure want to Delete this record ?" class="px-3 text-danger data-delete"><i class="uil uil-trash-alt font-size-18"></i></a>
				<?php }?>
				
			 </td>
		</tr>
	 <?php
	 $count++;
		}
	}
	 ?>
	
	 </tbody>
</table>