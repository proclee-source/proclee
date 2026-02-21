<?php 
$this->load->view('superadmin/header');
$this->load->view('superadmin/propertycourt/propertycourt_css');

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
						<h4 class="mb-0">Property court Details</h4>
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
														<th>Petitioner</th>
														<td><?php echo $row->name?></td>
														<th>Respondant</th>
														<td><?php echo $row->respondant?></td>
														<th>Property Address</th>
														<td><?php echo $row->property_address?></td>														
													</tr>
													<tr>
														<th>Court Name </th>
														<td><?php echo $row->court_name?></td>
														<th>Case Number</th>
														<td><?php echo $row->case_no?></td>
														<th>Crn Number</th>
														<td><?php echo $row->crn_no?></td>
													</tr>
													<tr>
														<th>Town</th>
														<td><?php echo $row->town?></td>
														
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
$this->load->view('superadmin/propertycourt/propertycourt_js'); 
?>

