<?php 
$this->load->view('superadmin/header');
$this->load->view('superadmin/auction/auction_css');
?>


<?php 
if($this->session->userdata('search_name')!=''){ 
    $search_name=$this->session->userdata('search_name');  
 }else{$search_name='';}

  if($this->session->userdata('search_colony_name')!=''){ 
    $search_colony_name=$this->session->userdata('search_colony_name');  
 }else{$search_colony_name='';}

  if($this->session->userdata('search_town')!=''){ 
    $search_town=$this->session->userdata('search_town');  
 }else{$search_town='';}
 
 if($this->session->userdata('search_pn_status')!=''){ 
    $search_pn_status=$this->session->userdata('search_pn_status');  
 }else{$search_pn_status='';}
 if($this->session->userdata('search_plot')!=''){ 
    $search_plot=$this->session->userdata('search_plot');  
 }else{$search_plot='';}
 if($this->session->userdata('search_khasra')!=''){ 
    $search_khasra=$this->session->userdata('search_khasra');  
 }else{$search_khasra='';}
 if($this->session->userdata('search_state_id')!=''){ 
    $search_state_id=$this->session->userdata('search_state_id');  
 }else{$search_state_id='';}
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
						<h4 class="mb-0">Manage Public Auction</h4>
					</div>

					<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
        <?php echo $this->session->flashdata('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
        <?php echo $this->session->flashdata('error'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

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

<form method="post" id="import_csv" enctype="multipart/form-data">
<?= csrftoken() ?>

<div class="row g-2 align-items-end">
    <!-- File input -->
    <div class="col-md-4">
        <label class="form-label">Upload Auction Notice CSV:</label>
        <input type="file" name="csv_file" accept=".csv" class="form-control" required>
    </div>

    <!-- Import Button -->
    <div class="col-md-auto">
        <label class="form-label d-block invisible">.</label>
        <button type="submit" id="import_csv_btn" class="btn btn-success shadow-sm">
            <i class="uil uil-upload me-1"></i> Import CSV
        </button>
    </div>

    <!-- Download Button -->
    <div class="col-md-auto">
        <label class="form-label d-block invisible">.</label>
        <a href="<?= base_url();?>csv_import/download_auction_notice_empty_record/1"
           onclick="return confirm('Are you sure to want to download auction notice CSV data?');"
           class="btn btn-outline-info shadow-sm">
            <i class="uil uil-download-alt me-1"></i> Download
        </a>
    </div>
<div class="col-md-auto">
        <label class="form-label d-block invisible">.</label>
        <a href="<?= base_url();?>assets/sample_csv/auction_upload_Formate1.csv"
           class="btn btn-outline-primary shadow-sm">
            <i class="uil uil-file-alt me-1"></i> Sample CSV
        </a>
    </div>
    <!-- Empty Button -->
    <div class="col-md-auto">
        <label class="form-label d-block invisible">.</label>
        <a href="<?= base_url();?>csv_import/download_auction_notice_empty_record/2"
           onclick="return confirm('Are you sure to want to empty auction notice table data from server?');"
           class="btn btn-outline-danger shadow-sm">
            <i class="uil uil-trash-alt me-1"></i> Empty
        </a>
    </div>
</div>

</form>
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
									<form action="<?php echo admin_url().'auction/auction' ?>" method="post" enctype="multipart/form-data">
									<?= csrftoken() ?>
										<div class="row">
											<div class="col-lg-3">
												<div class="mb-3">
													<label class="form-label" for="">Borrower Name</label>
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
															<!--<option <?php //echo $sel?>  value="<?//= $s_key; ?>"><?//=  $s_vale; ?></option>-->
														<?php //endforeach; ?>
													<!--</select>
												</div>
											</div>-->
											
                                           <div class="col-lg-3">
												<div class="mb-3">
													<label class="form-label" for="">Colony Name</label>
													<input id="search_colony_name"  name="search_colony_name" value="<?php echo @$search_colony_name?>" type="text" class="form-control">
												</div>
											</div>

											<div class="col-lg-3">
												<div class="mb-3">
													<label class="form-label" for="">Town</label>
													<input id="search_town"  name="search_town" value="<?php echo @$search_town?>" type="text" class="form-control">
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

													<a style="margin-left: 10px;" title="Reset" class="btn btn-warning rounded-btn" href="<?php echo admin_url().'auction/resetFilterPublicAuction/1' ?>" ><i class="fas fa-history"></i> Reset</a>
												</div>
											</div>

										</div>
									</form>
									<?php $this->load->view('superadmin/auction/public_list'); ?>								
									</div>
									<?php
									}
									?>
								<div class="tab-pane <?php echo $active_tab_cls ?>" id="addData" role="tabpanel">
									<?php $this->load->view('superadmin/auction/public_add'); ?>								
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
$this->load->view('superadmin/auction/auction_js'); 
?>

<script>
$(document).ready(function(){


 $('#import_csv').on('submit', function(event){
  event.preventDefault();
  
  $.ajax({
  url:"<?php echo base_url() ?>Admin_logins/import_csv",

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
</script>