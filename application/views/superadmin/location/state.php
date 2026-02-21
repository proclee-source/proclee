<?php 
$this->load->view('superadmin/header');
$this->load->view('superadmin/location/location_css.php');

?>

<div class="main-content">
	<div class="page-content">
		<div class="container-fluid">
			<!-- start page title -->
			<div class="row">
				<div class="col-12">
					<div class="page-title-box d-flex align-items-center justify-content-between">
						<h4 class="mb-0">Manage State</h4>
					</div>
				</div>
			</div>
			<!-- end page title -->
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-body">
							<?php
							
							if($this->session->flashdata('response')){
								
							?>
								<div class="alert alert-<?=$this->session->flashdata('response')['code']?> alert-dismissible fade show mt-2 mb-2" role="alert">
									<?= strip_tags($this->session->flashdata('response')['respdata']) ?>
									<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
								</div>
							<?php
								$this->session->unset_userdata('response');
							}
							?>
							<div class="tab-content p-3 text-muted">
								<div class="tab-pane active" id="Contest_list" role="tabpanel">
									<?php $this->load->view('superadmin/location/add_state'); ?>
									<?php $this->load->view('superadmin/location/list_state'); ?>								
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
$this->load->view('superadmin/location/location_js'); 

?>

