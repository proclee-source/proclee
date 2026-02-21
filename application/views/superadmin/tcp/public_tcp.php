<?php 
$this->load->view('superadmin/header');
$this->load->view('superadmin/tcp/tcp_css');
?>
<?php 
if($this->session->userdata('search_name')!=''){ 
    $search_name=$this->session->userdata('search_name');  
 }else{$search_name='';}

 if($this->session->userdata('search_proprietor_name')!=''){ 
    $search_proprietor_name=$this->session->userdata('search_proprietor_name');  
 }else{$search_proprietor_name='';}
 
 if($this->session->userdata('search_pn_status')!=''){ 
    $search_pn_status=$this->session->userdata('search_pn_status');  
 }else{$search_pn_status='';}
 if($this->session->userdata('search_plot')!=''){ 
    $search_plot=$this->session->userdata('search_plot');  
 }else{$search_plot='';}
 if($this->session->userdata('search_khasra')!=''){ 
    $search_khasra=$this->session->userdata('search_khasra');  
 }else{$search_khasra='';}
 
 if($this->session->userdata('search_town')!=''){ 
    $search_town=$this->session->userdata('search_town');  
 }else{$search_town='';}

 if($this->session->userdata('search_city_id')!=''){ 
    $search_city_id=$this->session->userdata('search_city_id');  
 }else{$search_city_id='';}
?>

<div class="main-content">
	<div class="page-content">
		<div class="container-fluid">
			<!-- start page title -->
			<div class="row">
				<div class="col-12">
					<div class="page-title-box d-flex align-items-center justify-content-between">
						<h4 class="mb-0">Manage Public TCP</h4>
					</div>
				</div>
			</div>
			<!--csv data -->
			<div class="row">
				<div class="col-lg-12">
					<div class="card">
						<div class="card-body">
						<span id="timefadeout">
							<?php if($this->session->flashdata('msg')!="") { ?>  
								<?php echo $this->session->flashdata('msg');?>
							<?php } ?>	
						</span>	
						<p class="csv_importing"> </p>
							
							<form class="" method="post" id="import_csv" enctype="multipart/form-data">
								<?= csrftoken() ?>
								<div class="row">
									<div class=" col-lg-2">
										<h6 class="mt-2">[CSV Template <a download="" class="text-info"  href="<?php echo base_url()."uploads/tbl_tncp_sample_template.csv"; ?>"> <i title="CSV Template Download" class="fas fa-cloud-download-alt"></i> </a>]
										</h6>
									</div>

									<div class="col-lg-5">
										<label for="csv_file" class="file-upload btn btn-outline-info btn-block rounded-pill shadow"><i class="far fa-file-excel mr-2"></i> Select CSV File ...<input  type="file" name="csv_file" id="csv_file" required accept=".csv">
										</label>

									
									</div>

									<div class="col-lg-3">

										<button  title="Import CSV" type="submit" name="import_csv" class="btn btn-outline-success shadow" id="import_csv_btn"><i class="fas fa-cloud-upload-alt"></i> Import CSV</button>

									</div>

									<div class=" col-lg-1">
										<button title="Download" class="btn btn-outline-info shadow"><a onclick="return confirm('Are you sure to want to download tncp csv data?');" href="<?php echo base_url();?>csv_import/download_tncp_empty_record/1">Download</a></button>

									</div>

									<div class=" col-lg-1">
										<button title="Empty" class="btn btn-outline-danger shadow"><a onclick="return confirm('Are you sure to want to empty tncp table data from server?');" href="<?php echo base_url();?>csv_import/download_tncp_empty_record/2">Empty</a></button>

									</div>

								</div>

							</form>						
						</div>
					 </div>
				</div>
			</div>
			<!-- end page title -->
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-body">
							<?php
							$cls="display-none";
							$file_msg="";
							$error=false;
							if($this->session->flashdata('response')){							
								$msg_code=$this->session->flashdata('response')['code'];
								$msg=$this->session->flashdata('response')['respdata'];
								if($this->session->flashdata('response')['code']=="error_msg")
								{
									$error=true;
								}
								$this->session->unset_userdata('response');
								$cls="";
							}
							if($this->session->flashdata('response_file')){	
								
								$msgs=$this->session->flashdata('response_file')['respdata'];
								$i=0;
								foreach($msgs as $msgf)
								{
									$msg_code=$this->session->flashdata('response_file')['code'][$i];
									$file_msg.=$msgf."<br>";
									$i++;
								}
								if(!empty($msg))
								{
									$msg=$msg."<br>".$file_msg;
								}
								else
								{
									$msg=$file_msg;
								}
								$this->session->unset_userdata('response_file');
							}
							
							
							?>
							<div class="alert alert-<?= @$msg_code?> alert-dismissible fade show mt-2 mb-2 <?=$cls?>" role="alert">
								<?= @$msg?>
								<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
							</div>
							<ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
								<?php
								$active_tab_cls="";
								$heading="Add New";
								if(!isset($row))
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
									$heading="Edit";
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
									if(!isset($row))
									{
								?>
									<div class="tab-pane active" id="listData" role="tabpanel">
									<form action="<?php echo admin_url().'tcp/tcp' ?>" method="post" enctype="multipart/form-data">
										<?= csrftoken() ?>
										<div class="row">
											<div class="col-lg-3">
												<div class="mb-3">
													<label class="form-label" for="">Project name</label>
													<input id="search_name"  name="search_name" value="<?php echo @$search_name ?>" type="text" class="form-control">
												</div>
											</div>	
											
												
											
											<div class="col-lg-3">
												<div class="mb-3">
													<label class="form-label" for="">Plot No.</label>
													<input id="search_plot"  name="search_plot" value="<?php echo @$search_plot?>" type="text" class="form-control">
												</div>
											</div>
											<div class="col-lg-3">
												<div class="mb-3">
													<label class="form-label" for="">Khasra No.</label>
													<input id="search_khasra"  name="search_khasra" value="<?php echo @$search_khasra?>" type="text" class="form-control">
												</div>
											</div>

											<!--<div class="col-lg-3">
												<div class="mb-3">
													<label class="form-label" for="">Status</label>
													<select class="form-control" id="search_pn_status" name="search_pn_status">
														<option value="">Select</option>-->
														<?php /*foreach ($status_array as $s_key=>$s_vale): 
															$sel="";
															if($search_pn_status== $s_key)
															{
																$sel="selected";
															}*/
														?>
															<!--<option <?php//echo $sel?>  value="<?//= $s_key; ?>"><?//=  $s_vale; ?></option>-->
														<?php// endforeach; ?>
													<!--</select>
												</div>
											</div>-->
											
											<!--<div class="col-lg-3">
												<div class="mb-3">
													<label class="form-label" for="">Proprietor Name</label>
													<input id="search_proprietor_name"  name="search_proprietor_name" value="<?php// echo @$search_proprietor_name ?>" type="text" class="form-control">
												</div>
											</div>	
											

												<div class="col-lg-3">
													<div class="mb-3">
														<label class="form-label" for="">State</label>
														<select class="form-control required" required id="state_id" name="state_id" onchange="getvalueattribute(this.value)">
											<option value="">Select</option>-->
											<?php 
											/*if(!empty($states))
											{
												foreach ($states as $state)
												{
													//$sel = "";
													$sel = (
                (!empty($state_id) && $state_id == $state->st_id) ||
                (empty($state_id) && strtolower($state->st_name) == 'madhya pradesh')
            ) ? 'selected' : '';
													if($state_id == $state->st_id)
													{
														$sel = "selected";
													}*/
											?>
												<!--<option <?php //echo $sel?> value="<?//= $state->st_id; ?>"><?//= ucfirst($state->st_name); ?></option>-->
											<?php// }}?>
										<!--</select>
													</div>
												</div>-->

										<div class="col-lg-3">
											<div class="mb-3">
													<label class="form-label" for="">Town</label>
													<input id="search_town"  name="search_town" value="<?php echo @$search_town ?>" type="text" class="form-control">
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
												<div class="mt-4 text-center">
													
													<button title="Search" type="submit" class="btn btn-success"> <i class="uil uil-search-alt me-1"></i> Search </button>

													<a style="margin-left: 10px;" title="Reset" class="btn btn-warning rounded-btn" href="<?php echo admin_url().'tcp/resetFilterTcp/1' ?>" ><i class="fas fa-history"></i> Reset</a>
												</div>
											</div>

										</div>
									</form>	
									<?php $this->load->view('superadmin/tcp/public_list'); ?>								
									</div>
									<?php
									}
									?>
								<div class="tab-pane <?php echo $active_tab_cls ?>" id="addData" role="tabpanel">
									<?php $this->load->view('superadmin/tcp/public_add'); ?>								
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
$this->load->view('superadmin/tcp/tcp_js'); 
?>


<script>
$(document).ready(function(){


 $('#import_csv').on('submit', function(event){
  event.preventDefault();
  
  $.ajax({
   url:"<?php echo base_url() ?>csv_import/import_csv_tncp",
   method:"POST",
   data:new FormData(this),
   contentType:false,
   cache:false,
   processData:false,
   beforeSend:function(){
    $('#import_csv_btn').attr('disabled', true);
    $('#import_csv_btn').html('Wait CSV Importing...');
    $('.csv_importing').css('color','blue').html('Please wait while csv file is importing...');
   },
   success:function(data)
   {  
    //console.log(data);
    $('#import_csv')[0].reset();
    $('#import_csv_btn').attr('disabled', false);
    $('#import_csv_btn').html('Import Done');
    window.location.reload();
   }
  })
 });
 
});

function getvalueattribute(stateId) {
    // Clear city dropdown and show loading
    const cityDropdown = document.getElementById('search_city_id');
    cityDropdown.innerHTML = '<option value="">Loading...</option>';

    if (!stateId) {
        cityDropdown.innerHTML = '<option value="">Select</option>';
        return;
    }

    // Make AJAX request to fetch cities
    $.ajax({
        url: "<?php echo admin_url('tcp/getCites/'); ?>" + stateId, // Append stateId to URL
        type: "GET", // Use GET since getCites expects a URL parameter
        dataType: "json",
        success: function(response) {
            let options = '<option value="">Select</option>';
            if (response.status === 'success' && response.data.length > 0) {
                response.data.forEach(function(city) {
                    let selected = "<?php echo isset($row) ? $row->city_id : ''; ?>" == city.cid ? 'selected' : '';
                    options += `<option value="${city.cid}" ${selected}>${city.name}</option>`;
                });
            } else {
                options = '<option value="">No cities found</option>';
            }
            cityDropdown.innerHTML = options;
        },
        error: function(xhr, status, error) {
            console.error('AJAX Error:', error, xhr.responseText);
            cityDropdown.innerHTML = '<option value="">Error loading cities</option>';
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    var stateId = document.getElementById('state_id').value;
    if (stateId) {
        getvalueattribute(stateId);
    }
});


</script>