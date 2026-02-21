<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<table style="overflow-x: auto; display: block;" id="datatable-buttons"
    class="table table-striped table-bordered dt-responsive ">
    <thead>

        <tr>
            <th>SNo.</th>
            <th>Borrower Name</th>
            <th>Plot No.</th>
            <th>Khasra No.</th>
            <th>Date Of Notice</th>
            <th>Bank Name</th>
            <th>Colony Name</th>
            <th>Town</th>
           <!-- <th>Date of Inspection</th>
            <th>Last Date of Bid</th>
            <th>Type of Property</th>-->
            <th>State</th>
            <th>City</th>
           <!-- <th>Status</th>-->
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php 
		$count=$counting;
		if(!empty($results)){
		
		foreach($results as $row){
			$plot_no = $row->plot_no;
			if (strlen($plot_no) > 20) {
				$plot_no = substr($plot_no, 0, 20) . '..<a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="' . $row->plot_no . '">Read More</a>';
			}

			$khasra_no = $row->khasra_no;
			if (strlen($khasra_no) > 20) {
				$khasra_no = substr($khasra_no, 0, 20) . '..<a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="' . $row->khasra_no . '">Read More</a>';
			}

			$date_of_notice=date("d-M-Y", strtotime($row->date_of_notice));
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
				
					$img_path=base_url()."allimgs/legalServices/auctionNotice/".$row->pn_img;  
					$img='<a title="View File" target="_blank" href="'.$img_path.'"><i class="uil uil-eye"></i></a>';
				
			}
	?>
        <tr>
            <td><?= $count ?></td>
            <td><?= ucfirst($row->name) ?></td>
            <td><?= ucfirst($plot_no) ?></td>
            <td><?= ucfirst($khasra_no) ?></td>
            <td><?= $date_of_notice ?></td>
            <td><?= ucfirst($row->bank_name) ?></td>
            <!--<td><?//= !empty($row->date_of_inspection) ? date("d-M-Y", strtotime($row->date_of_inspection)) : '' ?></td>
            <td><?//= !empty($row->date_of_bid) ? date("d-M-Y", strtotime($row->date_of_bid)) : '' ?></td>
            <td><?//= !empty($row->type_of_property) ? ucfirst($row->type_of_property) : '' ?></td>-->
            <td><?= ucfirst($row->colony_name) ?></td>
            <td><?= ucfirst($row->town) ?></td>
            <td><?= ucfirst($row->st_name) ?></td>
            <td><?= ucfirst($row->city_name)  ?></td>
           <!-- <td><?//= $pn_status ?></td>-->
            <td>

                <a href="<?php echo admin_url("auction/details/".base64_encode($row->id))?>"
                    class="px-3 text-primary"><i class="uil uil-search font-size-18"></i></a>
                <a href="<?php echo admin_url("auction/auction?edit_id=".base64_encode($row->id))?>"
                    class="px-3 text-primary"><i class="uil uil-pen font-size-18"></i></a>
                <a href="javascript:void(0)" data-id="<?= base64_encode($row->id) ?>"
                    data-html="Are you sure want to Delete this record ?" class="px-3 text-danger data-delete"><i
                        class="uil uil-trash-alt font-size-18"></i></a>

            </td>
        </tr>
        <?php $count++; } } else{ echo '<tr><td colspan="20" style="text-align: left;"> Data Not Found </td><tr>'; } ?>
        <tr>
            <td colspan="20" style="text-align: left;">
                <span style="display: inline-flex;"> <span
                        style="margin-right: 10px;margin-top: 15px;"><?php echo $result_count;?></span>
                    <?php echo '<ul class="pagination" style="margin: 0px 0; white-space: nowrap; justify-content: flex-end; margin:10px 0px 10px 0; ">'. $this->pagination->create_links().'</ul>';?>
                </span>
            </td>
        </tr>
    </tbody>
</table>
<script>
$(document).on('click', '.data-delete', function() {
    var id = $(this).data('id');
    var confirmMessage = $(this).data('html');

    if (confirm(confirmMessage)) {
        $.ajax({
            url: '<?= admin_url("Auction/delete") ?>',
            type: 'POST',
            data: {
                id: id,
                '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
            },
            success: function(response) {
                // Reload the page after successful deletion
                location.reload();
            },
            error: function() {
                alert('Something went wrong.');
            }
        });
    }
});
</script>