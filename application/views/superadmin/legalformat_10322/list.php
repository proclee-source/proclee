<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
	<thead>
		
		<tr>
			<th>S. no.</th>
			<th>Title</th>			
			<th>Description</th>			
			<th><?php echo $file_type?></th>
			<th>Status</th>
			<th>Action</th>
			
		</tr>
	</thead>
	
	<tbody  id="sortable">
	<?php 
		$count=1;
		
	
		if(!empty($legal_service_list)){
		
		foreach($legal_service_list as $res){
			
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
			$status='<a rel="'.$up_val.'" href="javascript:void(0)" data-id="'. base64_encode($res->d_id).'"  data-html="Are you sure want to '.$up_st.' this record ?" class="data-status"><span class="btn btn-sm '.$status_cls.'">'.$status_array[$status].'</span></a>';
			$img="";
			if($type==1)
			{
				$folder="service";
				if(!empty($res->img))
				{
					if(file_exists($folder.'/'.$res->img))
					{
						$img='<a target="_blank" href="'.base_url().$folder.'/'.$res->img.'"><img src="'.base_url().$folder.'/'.$res->img.'" width="50" /></a>';
					}
				}
			}
			else if($type==2)
			{
				$folder="category";
				if(!empty($res->img))
				{
					if(file_exists($folder.'/'.$res->img))
					{
						$img='<a target="_blank" href="'.base_url().$folder.'/'.$res->img.'"><i class="uil uil-file font-size-18"></i></a>';
					}	
				}
			}
			$desc="--";
			if(!empty($res->description))
			{
				$desc=ucfirst($res->description);
			}
	?> 
		<tr id="<?= base64_encode($res->d_id) ?>">
			<td style="cursor:move"><i class="fa fa-bars" style="color: #ddd"></i> <?= $count ?></td>
			<td><?= ucfirst($res->title) ?></td>
			<td><?= $desc; ?></td>
			<td><?= $img ?></td>
			<td><?= $status ?></td>
			<td>
				<a  href="<?php echo admin_url("legalformat/".$this->uri->segment(3)."/".base64_encode($res->d_id))?>" class="px-3 text-primary"><i class="uil uil-pen font-size-18"></i></a>
				<a href="javascript:void(0)" data-id="<?= base64_encode($res->d_id) ?>" data-html="Are you sure want to Delete this record ?" class="px-3 text-danger data-delete"><i class="uil uil-trash-alt font-size-18"></i></a>
				
			 </td>
		</tr>
	 <?php
	 $count++;
		}
	}
	 ?>
	 </tbody>
</table>