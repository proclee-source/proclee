<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
	<thead>
		
		<tr>
			<th>S.No.</th>
			<th>User_Name</th>
			<th>Email_ID/ UserName</th>
			<th>Phone_No</th>
			<!--<th>Password</th>-->
			<th>State</th>
			<th>City</th>
			<th>Status</th>
			<th>Action</th>
			
		</tr>
	</thead>
	
	<tbody  id="sortable">
	<?php 
		$count=1;
		
	
		if(!empty($user_list)){
		
		foreach($user_list as $res){
			
			$status=$res->status;
			if($status==1)
			{
				$status_cls="btn-success";
				$up_st=$status_array[2];
				$up_val=2;
			}
			else
			{
				$status_cls="btn-danger";
				$up_st=$status_array[1];
				$up_val=1;
			}
			$status='<a rel="'.$up_val.'" href="javascript:void(0)" ><span class="btn btn-sm '.$status_cls.'">'.$status_array[$status].'</span></a>';
			
			
	?> 
		<tr id="<?= base64_encode($res->id) ?>">
			<td style="cursor:move"><i class="fa fa-bars" style="color: #ddd"></i> <?= $count ?></td>
			<td><?= ucfirst($res->name) ?></td>
			<td><?= $res->email; ?></td>
			<td><?= $res->phone ?></td>
			<!--<td><?= $res->password ?></td>-->
			<td><?= state_name($res->state_id)->st_name ?></td>
			<td><?= city_name($res->city_id)->name ?></td>
			<td><?= $status ?></td>
			<td>
				<a  href="<?php echo admin_url("user/".$this->uri->segment(3)."/".base64_encode($res->id))?>" class="px-2 text-primary"><i class="uil uil-pen font-size-18"></i></a>

				<!-- <a href="javascript:void(0)" data-id="<?= base64_encode($res->id) ?>" data-html="Are you sure want to Delete this record ?" class="text-danger data-delete"><i class="uil uil-trash-alt font-size-18"></i></a> -->
				
			 </td>
		</tr>
	 <?php
	 $count++;
		}
	}
	 ?>
	 </tbody>
</table>