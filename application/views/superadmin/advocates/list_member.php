<table style="overflow-x: auto; display: block;" id="datatable-buttons" class="table table-striped table-bordered dt-responsive ">
	<thead>
		<tr>
			<th>SNo.</th>
			<th>Advocate Name</th>
			<th>Mobile No</th>
			<th>State</th>
			<th>City</th>
			<th>Status</th>		
			<th>Action</th>
		</tr>
	</thead>	
	<tbody>
	
	<?php 
		$count=$counting;
		//var_dump($results);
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
				
				// 	$upload_file=$row->upload_file;
				// 	$upload_file=cloudinary_url($row->upload_file); 
				// 	$upload_file_tag=cl_image_tag($row->upload_file, array("height" => 50, "width" => 50, "crop" => "scale"));
				
				$upload_file=base_url()."allimgs/legalServices/members/".$row->upload_file;
				// cloudinary_url($res->img); 
				$upload_file_tag="<img src=".base_url()."allimgs/legalServices/members/".$row->upload_file." style='width:50px;height:50px'>";
				// cl_image_tag($res->img, array("height" => 50, "width" => 50, "crop" => "scale"));
				
				
					$upload_file='<a target="_blank" href="'.$upload_file.'">'.$upload_file_tag.'</a>';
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
			<td><?= $row->mobile ?></td>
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
		<?php $count++; } } else{ echo '<tr><td colspan="20" style="text-align: left;"> Data Not Found </td><tr>'; } ?>
        <tr>
            <td colspan="20" style="text-align: left;">
            <span style="display: inline-flex;"> <span style="margin-right: 10px;margin-top: 15px;"><?php echo $result_count;?></span>
            <?php echo '<ul class="pagination" style="margin: 0px 0; white-space: nowrap; justify-content: flex-end; margin:10px 0px 10px 0; ">'. $this->pagination->create_links().'</ul>';?> </span>
            </td>
        </tr>
	
	 </tbody>
</table>