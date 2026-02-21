<?php 
$this->load->view('superadmin/header');
$this->load->view('superadmin/notice/notice_css');
?>

<?php 
if($this->session->userdata('search_name')!=''){ 
    $search_name=$this->session->userdata('search_name');  
 }else{$search_name='';}
 
 if($this->session->userdata('search_mobile')!=''){ 
    $search_mobile=$this->session->userdata('search_mobile');  
 }else{$search_mobile='';}
 if($this->session->userdata('search_verify_status')!=''){ 
    $search_verify_status=$this->session->userdata('search_verify_status');  
 }else{$search_verify_status='';}
 if($this->session->userdata('search_state_id')!=''){ 
    $search_state_id=$this->session->userdata('search_state_id');  
 }else{$search_state_id='';}
 if($this->session->userdata('search_city_id')!=''){ 
    $search_city_id=$this->session->userdata('search_city_id');  
 }else{$search_city_id='';}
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
						<h4 class="mb-0">Manage Verified Advocates</h4>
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
								if($this->session->flashdata('response')['code']=="error_msg")
								{
									$error=true;
								}
							?>
								<div class="alert alert-<?=$this->session->flashdata('response')['code']?> alert-dismissible fade show mt-2 mb-2" role="alert">
									<?= strip_tags($this->session->flashdata('response')['respdata']) ?>
									<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
								</div>
							<?php
								
							}
							?>
							<ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
								<?php
								$active_tab_cls="";
								$heading="Add New";
								if(!isset($row) && $error==false)
								{
								?>
								<li class="nav-item">
									<a class="nav-link active" data-bs-toggle="tab" href="#listData" role="tab">
										<span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
										<span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> List</span>
									</a>
								</li>
								<?php
								}
								else
								{
									$active_tab_cls="active";
									if(isset($row))
									{
										$heading="Edit";
									}
								}
								?>
								<li class="nav-item">
									<a class="nav-link <?php echo $active_tab_cls ?>" data-bs-toggle="tab" href="#addData" role="tab">
										<span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
										<span class="d-none d-sm-block"><i class="uil uil-plus"></i><?= $heading ?></span>
									</a>
								</li>
							</ul>
							<div class="tab-content p-3 text-muted">
								<?php
									if(!isset($row) && $error==false)
									{
								?>
								
									<div class="tab-pane active" id="listData" role="tabpanel">
									<form action="<?php echo admin_url().'advocates/members' ?>" method="post" enctype="multipart/form-data">
									<?= csrftoken() ?>
										<div class="row">
											<div class="col-lg-3">
												<div class="mb-3">
													<label class="form-label" for="">Advocate Name</label>
													<input id="search_name"  name="search_name" value="<?php echo @$search_name ?>" type="text" class="form-control">
												</div>
											</div>
											
											<div class="col-lg-3">
												<div class="mb-3">
													<label class="form-label" for="">Mobile No.</label>
													<input id="search_mobile"  name="search_mobile" value="<?php echo @$search_mobile ?>" type="text" class="form-control">
												</div>
											</div>

											<div class="col-lg-3">
												<div class="mb-3">
													<label class="form-label" for="">City</label>
													<select class="form-control" id="search_city_id" name="search_city_id">
														<option value="">Select</option>	
														<?php 
														if(isset($cites))
														{
														foreach ($cites as $city)
														{
															$sel="";
															if($search_city_id== $city->cid)
															{
																$sel="selected";
															}
														?>
															<option <?php echo $sel?> value="<?= $city->cid; ?>"><?=  ucfirst($city->name); ?></option>
														<?php }}?>
													</select>
												</div>
											</div>

											<div class="col-lg-3">
												<div class="mb-3">
													<label class="form-label" for=""> Status</label>
													<select class="form-control" id="search_verify_status" name="search_verify_status">
														<option value="">Select</option>
														<option value="1" <?php if (@$search_verify_status=='1') {
														echo 'selected';
														} ?>>Verified</option>
														<option value="2" <?php if (@$search_verify_status=='2') {
														echo 'selected';
														} ?>>Not-Verified</option>
													</select>
												</div>
											</div>
												

											
											

											<div class="col-lg-3">
												<div class="mt-0 mb-2 text-left">
													
													<button title="Search" type="submit" class="btn btn-success"> <i class="uil uil-search-alt me-1"></i> Search </button>

													<a style="margin-left: 10px;" title="Reset" class="btn btn-warning rounded-btn" href="<?php echo admin_url().'advocates/resetAdvocate/1' ?>" ><i class="fas fa-history"></i> Reset</a>
												</div>
											</div>

										</div>
									</form>
									<?php $this->load->view('superadmin/advocates/list_member'); ?>								
									</div>
									<?php
									}
									?>
								<div class="tab-pane <?php echo $active_tab_cls ?>" id="addData" role="tabpanel">
									<?php $this->load->view('superadmin/advocates/add_member'); ?>								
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
$this->load->view('superadmin/advocates/members_js.php'); 
$this->session->unset_userdata('response');
?>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.js"></script>
<script type="text/javascript">
	$(document).ready(function() {
         $('#city').select2();
    });


	

	
</script>

