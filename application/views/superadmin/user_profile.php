<?php
$this->load->view('superadmin/header');
$this->load->view('superadmin/notice/notice_css');
?>
<!-- Sweet Alert-->
<link href="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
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
<style>
    table input[switch]+label {
        width: 77px;
    }

    table input[switch]:checked+label:after {
        left: 54px;
    }
</style>
 <style>
        .pagination {
            float: right;
        }
    </style>
    <script>
$(document).ready(function () {

    $('.custom-validation').parsley();

    var table = $('#datatable-buttons').DataTable({
        lengthChange: false,
        responsive: true,   // ✅ IMPORTANT
        buttons: ['copy', 'excel', 'pdf', 'colvis']
    });

    table.buttons().container()
        .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');

    $(".dataTables_length select").addClass('form-select form-select-sm');
});
    </script>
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
                        <h4 class="mb-0">User Profile List</h4>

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
                            if ($this->session->flashdata('msg')) {
                                ?>
                                <div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert">
                                    <i class="uil uil-check me-2"></i>
                                    <?= strip_tags($this->session->flashdata('msg')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                                <?php
                            }
                            if ($this->session->flashdata('err')) {
                                ?>
                                <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                                    <i class="uil uil-exclamation-octagon me-2"></i>
                                    <?= strip_tags($this->session->flashdata('err')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                                <?php
                            }
                            ?>



                          <!--  <div class="tab-content p-3 text-muted">
                                <table id="datatable-buttons"
                                    class="table table-striped table-bordered dt-responsive nowrap"
                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;">-->
                                    <div class="table-responsive">
    <table id="datatable-buttons" class="table table-striped table-bordered nowrap">

                                    <thead>
                                        <tr>
                                            <th>S.No.</th>
                                            <th>User_Name</th>
                                            <th>Email_ID/ UserName</th>
                                            <th>Phone_No</th>
                                            <th>Password</th>
                                            <th>State</th>
                                            <th>City</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        $count = 1;
                                        if (!empty($user_profile)) {
                                            foreach ($user_profile as $row) {
                                                ?>
                                                <tr>
                                                    <td>
                                                        <?= $count ?>
                                                    </td>
                                                    <td>
                                                        <?= $row->name ?>
                                                    </td>
                                                    <td>
                                                        <?= $row->email ?>
                                                    </td>
                                                    <td>
                                                        <?= $row->phone ?>
                                                    </td>
                                                    <td>
                                                        <?= $row->password ?>
                                                    </td>
                                                    <td>
                                                        <?php echo state_name($row->state_id)->st_name  ?>
                                                    </td>
                                                    <td>
                                                        <?php echo city_name($row->city_id)->name  ?>
                                                    </td>
                                                    <td>
                                                        <?php 
                                                        if ($row->status==1) {
                                                          $aa = 'Active';
                                                          $bb= 'success';
                                                        } else {
                                                            $aa = 'Inactive';
                                                            $bb= 'danger';
                                                        }
                                                        
                                                        ?>
                                                        <a href="#!" class="btn btn-<?php echo $bb ?>"><?php echo $aa ?></a>
                                                        <?php
                                                       
                                                        
                                                        ?>
                                                    </td>
                                                
                                                    <td>
                                                        <a href="#!" class="px-3 text-primary"><i class="uil uil-pen font-size-18"></i></a><br>
                                                        <a href="#!" class="px-3 text-danger"><i class="uil uil-trash-alt font-size-18"></i></a>
                                                        
                                                    </td>
                                                </tr>
                                                <?php
                                                $count++;
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    <?php $this->load->view('superadmin/footer'); ?>
   