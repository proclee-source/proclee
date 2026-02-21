<?php require_once("header.php");?>
<!-- Sweet Alert-->
<link href="<?=base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
<link href="<?=base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />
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
                            <h4 class="mb-0">Edit Home Item</h4>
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
                                ?>
                               <form action="<?= current_url() ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                            
                                        <div class="mb-3">
                                            <label class="form-label"><i class="fas fa-image"></i> Image (Size : 600 X 409)</label>
                                            <div class="drop-zone">
                                                <span class="drop-zone__prompt d-grid">
                                                   <?= cl_image_tag($geitem->item_image, array("height"=>70, "width"=>70, "class" => "img-thumbnail", "title" => "")); ?> 
                                                </span>
                                                <input type="file" name="item_image" accept="image/*" class="drop-zone__input" >
                                              </div>
                                        </div>
                                        <div class="mb-3">
                                            <input type="text" name="title" value="<?= !empty($geitem->title)?$geitem->title:'' ?>" class="form-control" placeholder="Title ">
                                        </div>
                                        <div class="mb-3">
                                            <input type="text" name="link" value="<?= !empty($geitem->link)?$geitem->link:'' ?>" class="form-control" placeholder="Link">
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
<!-- Required datatable js -->
<script src="<?= base_url() ?>new_assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<!-- Buttons examples -->
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/jszip/jszip.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/pdfmake/build/pdfmake.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/pdfmake/build/vfs_fonts.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
<!-- Sweet alert init js-->
<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/parsleyjs/parsley.min.js"></script>
<!-- Plugins js -->
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>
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
                    $.ajax({
                        url: "<?= base_url() ?>superadmin/deletecategory/"+dataid,
                        type:'post',
                        data:{},
                        success:function(data){
                            if(data!=''){
                                data=jQuery.parseJSON(data);
                                if(data.status==200){
                                    Swal.fire({
                                      title: 'Deleted!',
                                      text: data.msg,
                                      icon: 'success'
                                    }).then(function (result) {
                                        window.location.reload();
                                    });
                                }else if(data.status==400){
                                    Swal.fire({
                                      title: 'Something Went Wrong',
                                      text: data.msg,
                                      icon: 'error'
                                    })
                                }
                            }else{
                                Swal.fire({
                                      title: 'Something Went Wrong',
                                      icon: 'error'
                                })
                            }
                        }
                    });
                    
                  } else if (
                    // Read more about handling dismissals
                    result.dismiss === Swal.DismissReason.cancel
                  ) {
                    Swal.fire({
                      title: 'Cancelled',
                      text: 'Your category is safe :)',
                      icon: 'error'
                    })
                  }
            });
    });
    $('.custom-validation').parsley();
    $('.status').on('change',function(e){
        var checkbox=this;
        if(checkbox.checked){
            $(this).val('1');
        }else{
            $(this).val('2');
        }
        Swal.fire({
            title: 'Please Wait...',
            icon: 'warning',
            showConfirmButton:false
        });
        $.ajax({
            url: "<?= base_url() ?>superadmin/updatecategorystatus/",
            type:'post',
            data:{id:$(this).data('id'),status:$(this).val()},
            success:function(data){
                if(data!=''){
                    data=jQuery.parseJSON(data);
                    if(data.status==200){
                        Swal.fire({
                            title: 'Success',
                            text: data.msg,
                            icon: 'success'
                        })
                    }else if(data.status==400){
                        checkbox.checked = !checkbox.checked;
                        Swal.fire({
                            title: 'Something Went Wrong',
                            text: data.msg,
                            icon: 'error'
                        })
                    }
                }else{
                    Swal.fire({
                        title: 'Something Went Wrong',
                        icon: 'error'
                    })
                }
            }
        });
    });
    var table = $('#datatable-buttons').DataTable({
        lengthChange: false,
        buttons: ['copy', 'excel', 'pdf', 'colvis']
    });
    table.buttons().container()
        .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
    $(".dataTables_length select").addClass('form-select form-select-sm');
} );


</script>

