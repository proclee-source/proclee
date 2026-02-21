<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<table  id="datatable-buttons" class="table table-striped table-bordered dt-responsive ">
	<thead>
		
		<tr>
			<th>SNo.</th>
			<th>Name Of Project</th>
			<th>Khasra No.</th>
			<th>RERA Reg. No.</th>
			<!--<th>State</th>-->
			<th>City</th>
			<!--<th>Status</th>-->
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
				
					$img_path=base_url()."allimgs/legalServices/reraNotice/".$row->pn_img; 
					$img='<a title="View File" target="_blank" href="'.$img_path.'"><i class="uil uil-eye"></i></a>';
				
			}
	?> 
		<tr>
			<td><?= $count ?></td>
			<td><?= ucfirst($row->name) ?></td>
			<td><?= $khasra_no ?></td>
			<td><?= ucfirst($row->rera_regno) ?></td>
			<!--<td><?//= ucfirst($row->st_name) ?></td>-->
			<td><?= ucfirst($row->city_name)  ?></td>			
			<!--<td><?//= $pn_status ?></td>-->
			<td><?= ucfirst($row->town) ?></td>
			<td>
				
				<a  href="<?php echo admin_url("rera/details/".base64_encode($row->id))?>" class="px-3 text-primary"><i class="uil uil-search font-size-18"></i></a>
				<a  href="<?php echo admin_url("rera/rera?edit_id=".base64_encode($row->id))?>" class="px-3 text-primary"><i class="uil uil-pen font-size-18"></i></a>
				<a href="javascript:void(0)" data-id="<?= base64_encode($row->id) ?>" data-html="Are you sure want to Delete this record ?" class="px-3 text-danger data-delete"><i class="uil uil-trash-alt font-size-18"></i></a>
				
			 </td>
		</tr>
		<?php $count++; } } else{ echo '<tr><td colspan="20" style="text-align: left;"> Data Not Found </td><tr>'; } ?>
        <tr>
    <td colspan="20">
        <div class="d-flex justify-content-between align-items-center my-2">
            <!-- Left side: record count -->
            <div>
                <strong><?php echo $result_count; ?></strong>
            </div>

            <!-- Right side: pagination -->
            <div>
                <?php echo $this->pagination->create_links(); ?>
            </div>
        </div>
    </td>
</tr>

	 </tbody>
</table>
<script>
$(document).on('click', '.data-delete', function () {
    var btn = $(this);
    var id = btn.data('id');
    var confirmMsg = btn.data('html') || "Are you sure you want to delete this record?";

    if (confirm(confirmMsg)) {
        $.ajax({
            type: "POST",
            url: "<?php echo admin_url('rera/delete_notice'); ?>", // Adjust to your controller/function
            data: { id: id },
            dataType: "json",
            success: function (response) {
                if (response.status === 'success') {
                    alert("Record deleted successfully.");
                    location.reload();
                } else {
                    alert("Delete failed. Try again.");
                }
            },
            error: function () {
                alert("Server error. Try again later.");
            }
        });
    }
});
</script>
