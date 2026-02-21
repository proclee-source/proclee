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
						<h4 class="mb-0">Manage Public Notice</h4>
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
									<?php $this->load->view('superadmin/notice/public_list'); ?>								
									</div>
									<?php
									}
									?>
								<div class="tab-pane <?php echo $active_tab_cls ?>" id="addData" role="tabpanel">
									<?php $this->load->view('superadmin/notice/public_add'); ?>								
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

