<?php 
$this->load->view('superadmin/header');
$this->load->view('superadmin/notice/notice_css');
$publish_date=date("d-m-Y", strtotime($row->publish_date));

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
?>
<style>
.highlight-error {
  border-color: red;
}

.uppercase
{
	text-transform: uppercase;
}
td {
    word-break: break-all;
}
</style>

<div class="main-content">
	<div class="page-content">
		<div class="container-fluid">
			<!-- start page title -->
			<div class="row">
				<div class="col-12">
					<div class="page-title-box d-flex align-items-center justify-content-between">
						<h4 class="mb-0">Notice Details</h4>
						<a href="javascript: void(0);" onclick="history.back()" class="btn btn-warning ms-1 pull-right"> <i class="uil uil-arrow-left"></i> Back </a>
					</div>
				</div>
			</div>
			<!-- end page title -->
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-body">
							
							<div class="tab-content p-3 text-muted">
									<div class="tab-pane active" id="addData" role="tabpanel">
										<div class="row">
											<div class="col-lg-12">
												<table  class="table  table-bordered dt-responsive nowrap">
													
													<tr>
														<th>Name</th>
														<td><?php echo $row->name?></td>
														<th>Notice Type </th>
														<td><?php echo $row->notice_name?></td>
														<th>News Paper</th>
														<td><?php echo $row->newspaper?></td>
														<th>Publish Date</th>
														<td><?php echo $publish_date?></td>
													</tr>
													<tr>
														<th>State</th>
														<td><?=  ucfirst($row->st_name); ?></td>
														<th>City</th>
														<td><?php echo $row->city_name?></td>
														<th>Address</th>
														<td colspan="3"><?php echo $row->address?></td>
													</tr>
													<tr>
														<th>Type of Land</th>
														<td><?=  ucfirst($row->land_type); ?></td>
														<th>Advocate Name</th>
														<td><?php echo ucfirst($row->advo_name)?></td>
														<th>Advocate Cotact Number</th>
														<td><?php echo $row->advo_cno?></td>
														<th>Colony Name</th>
														<td><?=  ucfirst($row->colony_name); ?></td>
														
													</tr>

													<tr>
														<th>Town</th>
														<td><?=  ucfirst($row->town); ?></td>
														<th>Status</th>
														<td><?php echo $pn_status?></td>
														
													</tr>

												</table>
											</div>										
										</div>		
									</div>
								</div>
								
						</div>							
					</div>
				 </div>
			</div>
		</div>
	</div> <!-- container-fluid -->
</div>
        <!-- End Page-content -->
<?php 
$this->load->view('superadmin/footer'); 
$this->load->view('superadmin/notice/notice_js'); 
?>

