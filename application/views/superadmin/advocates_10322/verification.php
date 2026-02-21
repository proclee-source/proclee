<?php 
$this->load->view('superadmin/header');
$this->load->view('superadmin/notice/notice_css');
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
						<h4 class="mb-0">Verification Process</h4>
						<a href="javascript: void(0);" onclick="history.back()" class="btn btn-warning ms-1 pull-right"> <i class="uil uil-arrow-left"></i> Back </a>
					</div>
				</div>
			</div>
			<!-- end page title -->
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-body">
							<?php
							$error=false;
							if($this->session->flashdata('response')){
								
							?>
								<div class="alert alert-<?=$this->session->flashdata('response')['code']?> alert-dismissible fade show mt-2 mb-2" role="alert">
									<?= strip_tags($this->session->flashdata('response')['respdata']) ?>
									<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
								</div>
							<?php
								
							}
							$doc_verify_arr=array();
							if(!empty($row))
							{
								$doc_verify=$row->doc_verify;
								$doc_verify_arr=explode("_",$doc_verify);
								$adhar_chk="";	
								$adhar_verify="<span class='text-danger'> <i class='uil uil-times'></i> Not-Verified</span>";
								if($doc_verify_arr[0]==1)
								{
									$adhar_chk="checked";
									$adhar_verify="<span class='text-success'><i class='uil uil-check'></i> Verified</span>";
								}
								
								$pan_chk="";	
								$pan_verify="<span class='text-danger'> <i class='uil uil-times'></i> Not-Verified</span>";
								if($doc_verify_arr[1]==1)
								{
									$pan_chk="checked";
									$pan_verify="<span class='text-success'><i class='uil uil-check'></i> Verified</span>";
								}
							
								$ssn_chk="";	
								$ssn_verify="<span class='text-danger'> <i class='uil uil-times'></i> Not-Verified</span>";
								if($doc_verify_arr[2]==1)
								{
									$ssn_chk="checked";
									$ssn_verify="<span class='text-success'><i class='uil uil-check'></i> Verified</span>";
								}
													
							}
							?>
							<form action="<?= admin_url().'advocates/verificationProcess' ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
								<?= csrftoken() ?>
								<div class="tab-content p-3 text-muted">
									<div class="tab-pane active" id="addData" role="tabpanel">
										<div class="row">
											<div class="col-lg-6">
												<table  class="table  table-bordered dt-responsive nowrap">
													<tr>
														<th colspan="2">Perosnal Details</th>
													</tr>
													<?php																
													if(isset($row->upload_file) && (!empty($row->upload_file)))
													{
														$upload_file=$row->upload_file;
														if(file_exists("members/".$upload_file))
														{
													?>
													<tr>
														<td colspan="2">
															<img src="<?= base_url()."/members/".$upload_file ?>" width="200"/>
														</td>
													</tr>
													<?php 
														}
													}
													?>
													<tr>
														<th>Name</th>
														<td><?php echo @$row->name?></td>
													</tr>
													<tr>
														<th>Mobile Number </th>
														<td><?php echo @$row->cno?></td>
													</tr>
													<tr>
														<th>Email</th>
														<td><?php echo @$row->email_id?></td>
													</tr>
													<tr>
														<th>Address</th>
														<td><?php echo @$row->address?></td>
													</tr>
													<tr>
														<th>Location</th>
														<td><?php echo @$row->city_name?> <?=  ucfirst($row->st_name); ?></td>
													</tr>
												</table>
											</div>
											<div class="col-lg-6">
												<table  class="table  table-bordered dt-responsive nowrap">
													<tr>
														<th colspan="2">Company Details</th>
													</tr>
													<?php																
													if(isset($row->logo_file) && (!empty($row->logo_file)))
													{
														$logo_file=$row->logo_file;
														if(file_exists("members/".$logo_file))
														{
													?>
													<tr>
														<td colspan="2">
															<img src="<?= base_url()."/members/".$logo_file ?>" width="200"/>
														</td>
													</tr>
													<?php 
														}
													}
													?>
													<tr>
														<th>Company Name</th>
														<td><?php echo @$row->company?></td>
													</tr>
													<tr>
														<th>Operation From </th>
														<td><?php echo @$row->operating_from?></td>
													</tr>
												</table>
												<table  class="table  table-bordered dt-responsive nowrap">
													<tr>
														<th colspan="2">Intrested in</th>
													</tr>
													<tr>
														<td colspan="2"><?php 
														$intrest_arry=array();
														$intrset="";
														if(isset($row) && (!empty($row->intrest_id)))
														{
															$intrest_arry=explode(",",$row->intrest_id);
														}
														if(!empty($intrested_member_array))
														{
															foreach ($intrested_member_array as $key=>$val)
															{
																if(!empty($intrest_arry) && (in_array($key,$intrest_arry)))
																{
																	$intrset=$intrset.ucfirst($val).",";
																}
															}
														}
														if(!empty($intrset))
														{
															echo rtrim($intrset,",");
														}
														?></td>
													</tr>
													<tr>
														<th colspan="2">Status</th>
													</tr>
													<tr>
														<td colspan="2">
														<?php 
														$chk="";	
														$verify="<span class='text-danger'> <i class='uil uil-times'></i> Not-Verified</span>";
														if(isset($row) && ($row->verify_status==1))
														{
															$chk="checked";
															$verify="<span class='text-success'><i class='uil uil-check'></i> Verified</span>";
														}
														echo $verify;
														?> <input type="checkbox" <?php echo $chk?> name="verify_status" id="verify_status" class="checkbox ">
														
														
														</td>
													</tr>
												</table>
											</div>
											<div class="col-lg-12">
												<table  class="table  table-bordered dt-responsive nowrap">
													<tr>
														<th colspan="3">Document Details/Verfication</th>
													</tr>
													
													<tr>
														<th rowspan="2">Adhar No </th>
														<td>
														<?php																
															if(isset($row->adhar_file) && (!empty($row->adhar_file)))
															{
																$adhar_file=$row->adhar_file;
																if(file_exists("members/".$adhar_file))
																{
															?>
														
															<img src="<?= base_url()."/members/".$adhar_file ?>" width="200"/>	
															<?php 
																}
																else
																{
																?>
																<span class=" text-danger">Not found!</span>
																<?php
																}
															} 
															else
															{?>
															<span class="text-danger">Not found!</span>
														<?php }?>
														</td>
														<td rowspan="2">
														
														<input type="checkbox" <?php echo @$adhar_chk?> name="verify_adhar" id="verify_adhar" class="checkbox ">
														<?php echo @$adhar_verify?>
														</td>
													</tr>
													<tr>
														<td><?php echo @$row->adhar_no?></td>
													</tr>
													<tr>
														<th rowspan="2">PAN</th>
														<td><?php																
															if(isset($row->pan_file) && (!empty($row->pan_file)))
															{
																$pan_file=$row->pan_file;
																if(file_exists("members/".$pan_file))
																{
															?>
														
															<img src="<?= base_url()."/members/".$pan_file ?>" width="200"/>	
															<?php 
																}
																else
																{
																?>
																<span class=" text-danger">Not found!</span>
																<?php
																}
															} 
															else
															{?>
															<span class="text-danger">Not found!</span>
														<?php }?>
														</td>
														<td  rowspan="2"><input type="checkbox" <?php echo @$pan_chk?> name="verify_pan" id="verify_pan" class="checkbox ">
														<?php echo @$pan_verify?>
														</td>
													</tr>
													<tr>
														<td><?php echo @$row->pan?></td>
													</tr>
													<tr>
														<th rowspan="2">Saviour Number</th>
														<td>
														<?php 
															if(isset($row->ssn_file) && (!empty($row->ssn_file)))
															{
																$ssn_file=$row->ssn_file;
																if(file_exists("members/".$ssn_file))
																{
															?>
														
															<img src="<?= base_url()."/members/".$ssn_file ?>" width="200"/>	
															<?php 
																}
																else
																{
																?>
																<span class=" text-danger">Not found!</span>
																<?php
																}
															} 
															else
															{?>
															<span class="text-danger">Not found!</span>
														<?php }?>
													</td>
														
														
														<td rowspan="2"><input type="checkbox" <?php echo $ssn_chk?> name="verify_ssn" id="verify_ssn" class="checkbox ">
														<?php echo $ssn_verify?></td>
													</tr>
													<tr>
														<td><?php echo @$row->ssn?></td>
													</tr>
												</table>
											</div>
										</div>				
										<div class="col-lg-4 align-items-center  d-flex">		
											<?php
											if(isset($row))
											{
											?>
											<input type="hidden" name="m_id" id="m_id" value="<?php echo base64_encode($row->m_id) ?>"><?php
											}
											?>
										
											<button type="submit" class="btn btn-info ms-1"><i class="uil uil-file-alt me-1"></i> Save </button>
											<a href="javascript: void(0);" onclick="history.back()" class="btn btn-warning ms-1"> <i class="uil uil-times me-1"></i> Cancel </a>
										</div> 
									</div>
								</div>
							</form>	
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
$this->load->view('superadmin/advocates/members_js.php'); 
$this->session->unset_userdata('response');
?>

