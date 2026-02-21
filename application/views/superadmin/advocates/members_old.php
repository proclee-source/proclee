<?php
$this->load->view('superadmin/header');
$states=array("Site Visit","Home Loan","Immediate Purchase")
?>
<link href="<?=base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />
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
                        <h4 class="mb-0">Verified Advocates</h4>
                        
                        <div class="page-title-right">
                            
                        </div>
            
                    </div>
                </div>
            </div>
            <div class="row">
            	<div class="col-12">
                	<div class="card">
                    	<div class="card-body">
                    	    <?php
                                if($this->session->has_userdata('msg')){
                                ?>
                                <div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert">
                                    <i class="uil uil-check me-2"></i>
                                    <?= strip_tags($this->session->flashdata('msg')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php
                                }
                                if($this->session->has_userdata('err')){
                                ?>
                                <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                                    <i class="uil uil-exclamation-octagon me-2"></i>
                                    <?= strip_tags($this->session->flashdata('err')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php
                                }
                                ?>
                    	        <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#category_detail" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Verified Advocates List</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#meta_detail" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-plus"></i>Add Advocates</span>
                                        </a>
                                    </li>
                                </ul>
                        <div class="tab-content p-3 text-muted">
						<div class="tab-pane active" id="category_detail" role="tabpanel">
							<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
							<thead>
								<tr>
									<th>S. no.</th>
									<th>Name</th>
									<th>Mobile No</th>
									<th>Email</th>
									<th>Intrested-in</th>
									<th>Action</th>
								</tr>
							</thead>
							
							<tbody>
							
								<tr>
									<td>1</td>
									<td>Rs Tiwari</td>
									<td>9993624581</td>
									<td>rstiwari@gmail.com</td>
									<td>Immediate Purchase</td>
									<td>
										<a  href="#" class="px-3 text-primary"><i class="uil uil-pen font-size-18"></i></a>
										<a href="javascript:void(0)" data-id="5" data-html="Are you sure want to Delete this record ?" class="px-3 text-danger data-delete"><i class="uil uil-trash-alt font-size-18"></i></a>
										
									 </td>
								</tr>
								<tr>
									<td>2</td>
									<td>N K Sharma</td>
									<td>8085449322</td>
									<td>nktiwari@gmail.com</td>
									<td>Home Loan</td>
									<td>
										<a  href="#" class="px-3 text-primary"><i class="uil uil-pen font-size-18"></i></a>
										<a href="javascript:void(0)" data-id="5" data-html="Are you sure want to Delete this record ?" class="px-3 text-danger data-delete"><i class="uil uil-trash-alt font-size-18"></i></a>
										
									 </td>
								</tr>
							
							 </tbody>
						</table>add_member.php
						</div>
                            <div class="tab-pane " id="meta_detail" role="tabpanel">
								<fieldset><legend><span id="action_haedaing"></legend>
									<?php echo form_open(admin_url().'location/saveCity', 'method="post" enctype="multipart/form-data" id="contest" class="custom-validation"' );?>
										
										
                            
							</div>
                        </div>
                    </div>
                </div>
             </div>
        </div> <!-- container-fluid -->
 </div>
            

<?php $this->load->view('superadmin/footer');  ?>

