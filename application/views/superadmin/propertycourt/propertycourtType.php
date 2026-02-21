<?php 
$this->load->view('superadmin/header');
$this->load->view('superadmin/propertycourt/propertycourt_css');

?>

<div class="main-content">
	<div class="page-content">
		<div class="container-fluid">
			<!-- start page title -->
			<div class="row">
				<div class="col-12">
					<div class="page-title-box d-flex align-items-center justify-content-between">
						<h4 class="mb-0">Manage propertycourt Type</h4>
					</div>
				</div>
			</div>
			<!-- end page title -->
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-body">
							<?php
							$cls="";
							if($this->session->flashdata('response')){							
								$msg_code=$this->session->flashdata('response')['code'];
								$msg=strip_tags($this->session->flashdata('response')['respdata']);
								
								$this->session->unset_userdata('response');
							}
							if($this->session->flashdata('response_file')){	
								
								$msgs=$this->session->flashdata('response_file')['respdata'];
								print_r($msgs);
							}
							}
							?>
								<div class="alert alert-<?= $msg_code?> alert-dismissible fade show mt-2 mb-2" role="alert">
									<?= $msg?>bnm,./
									<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
								</div>
							
							<div class="tab-content p-3 text-muted">
								<div class="tab-pane active" id="Contest_list" role="tabpanel">
									<?php $this->load->view('superadmin/propertycourt/add'); ?>
									<?php $this->load->view('superadmin/propertycourt/list'); ?>								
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

