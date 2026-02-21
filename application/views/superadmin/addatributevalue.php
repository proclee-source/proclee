<?php require_once("header.php");?>
<style>
table input[switch]+label{
	width: 77px;
}
table input[switch]:checked+label:after{
	left: 54px;
}
</style>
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
                            <h4 class="mb-0">Add Attributes</h4>
                
                            <div class="page-title-right">
                                <!--<ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Utility</a></li>
                                    <li class="breadcrumb-item active">Starter Page</li>
                                </ol>-->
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
								if(form_error('main_attribute_id')){
								?>
                                <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                                	<i class="uil uil-exclamation-octagon me-2"></i>
                                    <?= strip_tags(form_error('main_attribute_id')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php
								}
								if(form_error('attribute_value')){
								?>
                                <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                                	<i class="uil uil-exclamation-octagon me-2"></i>
                                    <?= strip_tags(form_error('attribute_value')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php
								}
								?>
                            	
                                    	<form action="<?= base_url().'superadmin/add_attribute_value' ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="main_attribute_id">Select Attribute</label>
                                                <select class="form-control" id="main_attribute_id" name="main_attribute_id" onchange="getvalueattribute(this.value)">
                                                    <option value="" hidden>Select</option>
                                                    <?php foreach ($all_attributes as $value): ?>
                                                        <option value="<?= $value->id; ?>"><?=  $value->name; ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div id="all_values">
                                                
                                            </div>
                                        </div>	
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Add Value</label>
                                                <input name="attribute_value" type="text" class="form-control" id="validationCustom01" placeholder="Attribute name" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <button class="btn btn-primary" type="submit">Submit form</button>
                                </form>
                            </div>
                         </div>
                      </div>
                </div>
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

<?php require_once('footer.php'); ?>
<style>
.pagination{
	float:right;
}
</style>
<!-- Sweet alert init js-->
<script src="<?= base_url() ?>new_assets/libs/parsleyjs/parsley.min.js"></script>
<script>
$(document).ready(function() {
    $('.cat-delete').click(function () {
			var dataid=$(this).data('id');
			Swal.fire({
                title: 'Are you sure?',
                text: $(this).data('html'),
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel!',
                confirmButtonClass: 'btn btn-success mt-2',
                cancelButtonClass: 'btn btn-danger ms-2 mt-2',
                buttonsStyling: false
            }).then(function (result) {
                if (result.value) {
					Swal.fire({
						title: 'Please Wait...',
						icon: 'warning',
						showConfirmButton:false
					})
					window.location="<?= base_url() ?>superadmin/attribute_delete/"+dataid;
                    
                  } else if (
                    // Read more about handling dismissals
                    result.dismiss === Swal.DismissReason.cancel
                  ) {
                    Swal.fire({
                      title: 'Cancelled',
                      text: 'Your attributes is safe :)',
                      icon: 'error'
                    })
                  }
            });
	});
	$('.custom-validation').parsley();
	
} );
function getvalueattribute(value) {
   		
    	$.ajax({
          type: "GET",
          url: "<?php echo base_url() ?>superadmin/getvalueattribute/"+value,
          success: function(data){
           	
           	$('#all_values').html(data);

          }
        });

    }

</script>

