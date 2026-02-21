<?php
$this->load->view('superadmin/header');
$this->load->view('superadmin/notice/notice_css');
?>
<!-- Sweet Alert-->
<link href="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
<style>
    table input[switch]+label {
        width: 77px;
    }

    table input[switch]:checked+label:after {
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
                        <h4 class="mb-0">RERA Approved Update Record List</h4>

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
                           
                            ?>



                            <div class="tab-content p-3 text-muted">
                                <table style="overflow-x: auto; display: block;" id="datatable-buttons"
                                    class="table table-striped table-bordered dt-responsive "
                                    style="border-collapse: collapse; border-spacing: 0; width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>SNo</th>
                                            <th>Name</th>
                                            <th>State</th>
                                            <th>City</th>
                                            <th>Tehsil</th>
                                            <th>Address</th>
                                            <th>T&CP_lay_out</th>
                                            <th>RERA_Approval</th>
                                            <th>Builder Project_Brochure</th>
                                            <th>Submitted By</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        $count = 1;
                                        if (!empty($fetch)) {
                                            foreach ($fetch as $row) {
                                                ?>
                                                <tr>
                                                    <td>
                                                        <?= $count ?>
                                                    </td>
                                                    <td>
                                                        <?= $row->name ?><br>
                                                        <?php
                                                        $table= 'tbl_legal_service_updation';
                                                        $url = 'rera_approved_update_record';
                                                        ?>
                                                        <a href="<?= admin_url('table_delete_record/?id=').base64_encode($row->id).'&table='.urlencode($table).'&url='.urlencode($url) ?>" onClick="return confirm('Are you sure want to delete this record?');" class=""><i class="text-danger fa fa-trash" aria-hidden="true"></i></a>
                                                    </td>
                                                    <td>
                                                        <?php echo state_name($row->state_id)->st_name  ?>
                                                    </td>
                                                    <td>
                                                        <?php echo city_name($row->city_id)->name  ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $row->tehsil ?>
                                                    </td>
                                                    <td>
                                                        <?php echo $row->address ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if (!empty($row->tncp_lay_out)) { ?>
                                                            <a href="<?=base_url()."allimgs/legalUpdateServices/".$row->tncp_lay_out ?>" target="_blank">View File</a>
                                                        <?php } else {
                                                           echo 'No File';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if (!empty($row->rera_approval)) { ?>
                                                            <a href="<?=base_url()."allimgs/legalUpdateServices/".$row->rera_approval ?>" target="_blank">View File</a>
                                                        <?php } else {
                                                           echo 'No File';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        if (!empty($row->builder_project)) { ?>
                                                            <a href="<?=base_url()."allimgs/legalUpdateServices/".$row->builder_project ?>" target="_blank">View File</a>
                                                        <?php } else {
                                                           echo 'No File';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php echo getablerow('tbl_user', array('id'=>$row->user_id))->name.'<br>'.getablerow('tbl_user', array('id'=>$row->user_id))->email.'<br>'. date('d-m-Y H:i:s', strtotime($row->posted_date))  ?>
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
    <style>
        .pagination {
            float: right;
        }
    </style>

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
        $(document).ready(function () {

             $('.custom-validation').parsley();

            var table = $('#datatable-buttons').DataTable({
                lengthChange: false,
                buttons: ['copy', 'excel', 'pdf', 'colvis']
            });
            table.buttons().container()
                .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
            $(".dataTables_length select").addClass('form-select form-select-sm');
        });


    </script>