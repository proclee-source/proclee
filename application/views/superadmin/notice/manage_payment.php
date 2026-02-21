<?php 
$this->load->view('superadmin/header');
$this->load->view('superadmin/notice/notice_css');
?>


<div class="main-content">
	<div class="page-content">
		<div class="container-fluid">
			<!-- start page title -->
			<div class="row">
				<div class="col-12">
					<div class="page-title-box d-flex align-items-center justify-content-between">
						<h4 class="mb-0">Manage Payment</h4>
					</div>
				</div>
			</div>
			<!-- end page title -->
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-body">
							<table style="overflow-x: auto; display: block;" id="datatable-buttons" class="table table-striped table-bordered dt-responsive ">
								<thead>
									
									<tr>
										<th>SNo.</th>
										<th>Service</th>
							            <th>Sub Category</th>
							            <th>Notice</th>
							            <th>User Name</th>
										<th>Mobile</th>
										<th>Payment ID</th>
										<th>Amount</th>
										<th>Status</th>
										<!-- <th>Action</th> -->
										
									</tr>
								</thead>
								
							<tbody>
							    <?php 
							    if (!empty($results)) {
							        foreach ($results as $key => $row) {
							            /******** get category ***************/
							            $cat_con = ['cat_id' => $row->category_id];
							            $get_category = getablerow('tbl_legal_service', $cat_con);

							            /********** get sub category ***********/
							            $sub_cat_con = ['d_id' => $row->sub_category_id];
							            $get_sub_category = getablerow('tbl_legal_service_cat', $sub_cat_con);

							            /********** get notice ***********/
							            $s_id_con = ['pn_id' => $row->s_id];
							            $get_notice = getablerow('tbl_public_notice', $s_id_con);
							    ?> 
							    <tr>
							        <td><?= $key + 1 ?></td>
							        <td><?= $get_category->title; ?></td>
							        <td><?= $get_sub_category->title; ?></td>
							        <td>
							            <!-- Eye button to trigger modal -->
										<button data-id="<?= $row->pn_id ?>" class="btn" id="view-details" onclick="viewDetail('<?= $row->s_id ?>')"><i class="fa fa-eye" aria-hidden="true"></i></button>
							        </td>
							        <td><?= $row->name; ?></td>
							        <td><?= $row->mobile; ?></td>
							        <td><?= $row->payment_id; ?></td>
							        <td><?= $row->amount; ?></td>
							        <td>
							            <?php if ($row->payment_status == 1) {
							                echo "<badge class='btn btn-success'>Paid</badge>";
							            } else {
							                echo "<badge class='btn btn-danger'>Unpaid</badge>";
							            } ?>
							        </td>
							    </tr>

							    <!-- Modal for each row -->

							    <?php 
							        }
							    } else {
							        echo '<tr><td colspan="20" style="text-align: left;"> Data Not Found </td><tr>';
							    }
							    ?>
							    <tr>
							        <td colspan="20" style="text-align: left;">
							            <span style="display: inline-flex;"> <span style="margin-right: 10px;margin-top: 15px;"><?php echo $result_count;?></span>
							            <?php echo '<ul class="pagination" style="margin: 0px 0; white-space: nowrap; justify-content: flex-end; margin:10px 0px 10px 0; ">'. $this->pagination->create_links().'</ul>';?> </span>
							        </td>
							    </tr>
							</tbody>

							</table>
						</div>
					 </div>
				</div>
			</div>
		</div> <!-- container-fluid -->
	</div>
        <!-- End Page-content -->
<!-- Modal -->

<!-- Modal structure (placed once outside table) -->
<div class="modal fade" id="detailsModal" tabindex="-1" role="dialog" aria-labelledby="detailsModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailsModalLabel">Notice Details</h5>
                <button type="button" class="close custom-close-btn" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive">
                    <!-- Dynamic content will be inserted here -->
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?php 
$this->load->view('superadmin/footer'); 
$this->load->view('superadmin/notice/notice_js'); 

?>
<script>
   function viewDetail(pn_id){
   
      $.ajax({
          url: "<?= admin_url('notice/service_detail') ?>", 
          method: "GET",
          data: {pn_id: pn_id},
          success: function(response) {

              $("#detailsModal .modal-body table").html(response);
              // Show the modal
              $("#detailsModal").modal("show");
          },
          error: function(){
              alert("Error fetching notice details.");
          }
      });
   }
</script>

<script>
$(document).ready(function() {
    
    $(".close-modal-btn").on("click", function() {
        $("#detailsModal").modal("hide"); 
    });

    $(".custom-close-btn").on("click", function() {
        $("#detailsModal").modal("hide"); 
    });
});

</script>
