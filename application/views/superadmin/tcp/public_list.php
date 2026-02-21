<table style="overflow-x: auto; display: block;" id="datatable-buttons" class="table table-striped table-bordered dt-responsive ">
	<thead>
		
		<tr>
			<th>SNo.</th>
			<th>Project Name</th>
			<th>Khasra No.</th>
			<th>Developer Name</th>
			<th>Approval Date</th>
			<th>Project Title</th>
			<!--<th>Proprietor Name</th>
			<th>Status</th>-->
			<th>Town</th>
			<th>Action</th>
			
		</tr>
	</thead>
	
	<tbody>
	<?php 
		$count=$counting;
		if(!empty($results)){
		
		foreach($results as $row){
			$khasra_no = $row->khasra_no;
			if (strlen($khasra_no) > 20) {
				$khasra_no = substr($khasra_no, 0, 20) . '..<a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="' . $row->khasra_no . '">Read More</a>';
			}

			$approval_date=date("d-M-Y", strtotime($row->approval_date));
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
			
			
			$pn_status='<a rel="'.$up_val.'" href="javascript:void(0)" data-id="'. base64_encode($row->id).'"  data-html="Are you sure want to '.$up_st.' this record ?" class="data-status">'.$pn_status.'</a>';
			if(!empty($row->pn_img))
			{
				
					$img_path=base_url()."allimgs/legalServices/tncpNotice/".$row->pn_img; 
					$img='<a title="View File" target="_blank" href="'.$img_path.'"><i class="uil uil-eye"></i></a>';
				
			}
	?> 
		<tr>
			<td><?= $count ?></td>
			<td><?= ucfirst($row->name) ?></td>
			<td><?= $khasra_no ?></td>
			<td><?= ucfirst($row->dev_name) ?></td>
			<td><?= !empty($approval_date) ? $approval_date : '' ?></td>
			<td><?= ucfirst($row->p_tittle) ?></td>
			<!--<td><?//= ucfirst($row->proprietor_name) ?></td>
			<td><?//= $pn_status ?></td>-->
			<td><?= ucfirst($row->town) ?></td>
			<td>
				
				<a  href="<?php echo admin_url("tcp/details/".base64_encode($row->id))?>" class="px-3 text-primary"><i class="uil uil-search font-size-18"></i></a>
				<a  href="<?php echo admin_url("tcp/tcp?edit_id=".base64_encode($row->id))?>" class="px-3 text-primary"><i class="uil uil-pen font-size-18"></i></a>
				<!-- <a href="javascript:void(0)" data-id="<?= base64_encode($row->id) ?>" data-html="Are you sure you want to delete this record?" class="px-3 text-danger data-delete"> <i class="uil uil-trash-alt font-size-18"></i></a> -->
				<a href="<?= admin_url('tcp/deleteRecord/' . base64_encode($row->id) . '/tbl_tncp') ?>" onclick="return confirm('Are you sure you want to delete this record?')" class="px-3 text-danger">
					<i class="uil uil-trash-alt font-size-18"></i>
				</a>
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


<script>
  $(document).on('click', '.data-delete', function(e) {
    e.preventDefault();

    let encodedId = $(this).data('id');
    let table = $(this).data('table');
    let confirmMsg = $(this).data('html');

    if (confirm(confirmMsg)) {
      $.ajax({
        url: "<?= admin_url('tcp/deleteRecord') ?>", // this will resolve to /admin/tcp/deleteRecord
        type: "POST",
        data: {
          id: encodedId,
          table: table
        },
        dataType: "json",
        success: function(response) {
          alert(response.respdata);
          if (response.status === 200) {
            location.reload();
          }
        },
        error: function() {
          alert("Delete failed. Please try again.");
        }
      });
    }
  });
</script>
