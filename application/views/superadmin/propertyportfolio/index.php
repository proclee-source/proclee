<?php
$this->load->view('superadmin/header');
$this->load->view('superadmin/notice/notice_css');
?>
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">
	<div class="page-content">
    	<div class="container-fluid">
        	<!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">Property Portfolio Managemnet</h4>
					 </div>
                </div>
            </div>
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
								}
								
								?>
							<ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
								<?php
								
								$heading='';
								//$heading='<i class="uil uil-plus"></i> Edit Basic Details';
								
								?>
								<li class="nav-item">
									<a class="nav-link active" style="float:left" data-bs-toggle="tab" href="#listData" role="tab">
										<span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
										<span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Basic Details </span>
									</a>
									<button style="float:right" onclick="redirect('<?php echo admin_url('propertyportfolio/services/')?>')" class=" btn btn-info ms-1"> <i class="uil uil-list-ul me-1"></i> Services </button>
								</li>
							</ul>
								<div class="tab-content p-3 text-muted">
										<div class="tab-pane active" id="listData" role="tabpanel">
										<?php 
										
											$this->load->view('superadmin/propertyportfolio/intro');
										?>											
										</div>
										
									
																	
									
									
								</div>
                        </div>
                    </div>
                </div>
             </div>
        </div> <!-- container-fluid -->
 </div>
                <!-- End Page-content -->
</div>        
<?php 
$this->load->view('superadmin/footer');
$this->load->view('superadmin/propertyportfolio/index_js.php');  
$this->session->unset_userdata('response');
?>
