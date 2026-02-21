<?php require_once("header.php");?>
<link href="<?=base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
<link href="<?=base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />
<link href="<?=base_url() ?>new_assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<style>
.select2-search__field{
    width:100% !important;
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
                        <h4 class="mb-0">Product Related</h4>
                        
                        <div class="page-title-right">
                            
                        </div>
            
                    </div>
                </div>
            </div>
            <?php require("producttop.php");?>
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="card-title"><?php echo $gettestrow->name; ?> - Product</h2>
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
                                        <a class="nav-link active" data-bs-toggle="tab" href="#productlist" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Related Product List</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#addrelatedproduct" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-plus"></i>Add Related Product</span>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content p-3 text-muted">
                                    <div class="tab-pane active" id="productlist" role="tabpanel">
                                        <div class="table-responsive">
                                            <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                                <thead>
                                                    <tr>
                                                        <th>S. no.</th>
                                                        <th>Image</th>
                                                        <th>Title</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                     <?php 
                                                     $count=1;
                                                     if(!empty($reslated_product_final)){
                                                         foreach($reslated_product_final as $row){
                                                    ?> 
                                                        <tr>
                                                            <td><?= $count ?></td>
                                                            <td><?= cl_image_tag($row->main_image, array("height"=>100, "width"=>70, "crop"=>"scale")) ?></td>
                                                            <td><?= $row->name ?></td>
                                                            <td>
                                                                <a href="javascript:void(0)" class="delete-related"  data-id="<?= base64_encode($gettestrow->id).'/'.base64_encode($row->id) ?>" data-html="Are you sure want to remove this image ?">
                                                                <i class="mdi mdi-trash-can-outline text-danger mdi-24px"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php
                                                        $count++;
                                                         }
                                                     }
                                                     ?>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="tab-pane" id="addrelatedproduct" role="tabpanel">
                                            <?= form_open(base_url().'superadmin/productRelated/'.base64_encode($gettestrow->id), 'method="post" enctype="multipart/form-data" ') ?>
                                            <div class="mb-3">
                                                <label class="form-label">ADD RELATED PRODUCT</label>
                                                <div>
                                                <select name="product_id[]" class="select2 form-control select2-multiple" multiple="multiple" >
                                          <?php  
                                          $in_arrayy=[];
                                          if(isset($related_all_cat_product) && !empty($related_all_cat_product)) {
                                            foreach ($related_all_cat_product as $single_related){ ?>

                                            <?php if($single_related->id!=$gettestrow->id){ ?>
                                            <?php if(!in_array($single_related->id, $in_arrayy)){ ?>
                                                        <option value="<?= $single_related->id; ?>"><?= $single_related->name; ?></option>
                                                    <?php } } ?>
                                            <?php } }?>
                                                </select>
                                                </div>
                                            </div>
                                            <div class="row mt-2">
                                                    <div class="col text-end">
                                                        <a href="<?= current_url() ?>" class="btn btn-danger"> <i class="uil uil-times me-1"></i> Cancel </a>
                                                        <button type="submit" class="btn btn-success"> <i class="uil uil-file-alt me-1"></i> Save </button>
                                                    </div> <!-- end col -->
                                                </div>
                                            <?= form_close() ?>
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
czxczx              


<?php require_once('footer.php'); ?>
<!-- Plugins js -->
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>
<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/select2/js/select2.min.js"></script>
<script>
$(document).ready(function(e) {
    $(".select2").select2();
    $('.delete-related').click(function () {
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
                    window.location='<?= base_url();?>superadmin/deleteproducrelated/'+dataid;
                    
                  } else if (
                    // Read more about handling dismissals
                    result.dismiss === Swal.DismissReason.cancel
                  ) {
                    Swal.fire({
                      title: 'Cancelled',
                      text: 'Your image is safe :)',
                      icon: 'error'
                    })
                  }
            });
    });
});
</script>