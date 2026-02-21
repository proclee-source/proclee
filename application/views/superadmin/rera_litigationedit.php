<?php require_once("header.php"); ?>
<!-- Sweet Alert-->
<link href="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
<link href="<?= base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />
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
                        <h4 class="mb-0">Rera Litigation</h4>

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
                            if ($this->session->has_userdata('msg')) {
                                ?>
                                <div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert">
                                    <i class="uil uil-check me-2"></i>
                                    <?= strip_tags($this->session->flashdata('msg')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                                <?php
                            }
                            if ($this->session->has_userdata('err')) {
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


                            <div class=" p-3 text-muted">
                              
                                <div class="tab-pane" id="add_category" role="tabpanel">
                                    <form action="<?= admin_url('rera_litigationedit/?id=' . $_GET['id']) ?>" method="post"
                                        enctype="multipart/form-data" class="custom-validation" novalidate>
                                        <?= csrftoken() ?>
                                    <div class="row">


                                        <div class="mb-3 col-lg-6 ">
                                            <label class="form-label">Name of Project <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="project_name" value="<?= $gettestrow->project_name ?>"
                                                required>
                                        </div>


                                        <div class="mb-3 col-lg-6">
                                            <label class="form-label">Khasra No. <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="khasra_no" value="<?= $gettestrow->khasra_no ?>" required>
                                        </div>



                                        <div class="mb-3 col-lg-6">
                                            <label class="form-label"> Patwari Halka No.. <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="patwari_halka_no" value="<?= $gettestrow->patwari_halka_no ?>"
                                                required>
                                        </div>


                                        <div class="mb-3 col-lg-6">
                                            <label class="form-label">Colony Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="project_colony" value="<?= $gettestrow->colony_name ?>"
                                                required>
                                        </div>


                                        <div class="mb-3 col-lg-6">
                                            <label class="form-label">State <span class="text-danger">*</span></label>
                                            <select class="form-control required" required id="state_id"
                                                name="project_state_id" onchange="getvalueattribute(this.value)">

                                                <?php
                                                if (!empty($states)) {
                                                    foreach ($states as $state) {
                                                        $sel = "";
                                                        if ($state_id == 1) {
                                                            $sel = "selected";
                                                        }
                                                        ?>
                                                        <option <?php echo $sel ?> value="<?= $state->st_id; ?>">
                                                            <?= ucfirst($state->st_name); ?>
                                                        </option>
                                                    <?php }
                                                } ?>

                                            </select>
                                        </div>



                                        <div class="mb-3 col-lg-6">
                                            <label class="form-label">District<span class="text-danger">*</span></label>
                                            <div class="form-group">
                                                <select type="text" class="select form-control" name="project_city_id"
                                                    id="city_id" onchange="selectcategary(this.value)">
                                                   
                                                <?php
                                                if (!empty($city)) {
                                                    foreach ($city as $ct) {
                                                        $sel = "";
                                                        if ($ct == $gettestrow->project_city_id) {
                                                            $sel = "selected";
                                                        }
                                                        ?>
                                                        <option <?php echo $sel ?> value="<?= $ct->cid; ?>">
                                                            <?= ucfirst($ct->name); ?>
                                                        </option>
                                                    <?php }
                                                } ?>
                                                </select>
                                                <div class="absolute"><i class="fa-solid fa-magnifying-glass"></i></div>
                                            </div>
                                        </div>



                                        <div class="mb-3 col-lg-6">
                                            <label class="form-label">Tehsil<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="project_tehsil" value="<?= $gettestrow->project_tehsil ?>"
                                                required>
                                        </div>


                                        <div class="mb-3 col-lg-6">
                                            <label class="form-label">Project Address<span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="project_address" value="<?= $gettestrow->project_address ?>"
                                                required>
                                        </div>

                                     </div>
                                        <!-- <div class="mb-3">
                                            <label class="form-label">Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="name" value="<?= $gettestrow->name_of_searcher ?>" required>
                                        </div>



                                        <div class="mb-3">
                                            <label class="form-label">Mobile Number <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" value="<?= $gettestrow->mobile_no_searcher ?>"  name="mobile" value="" required>
                                        </div> -->
                                        <!-- 
                                        <div class="mb-3">
                                            <label class="form-label">Email Id <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="email"
                                                value="" required>
                                        </div> -->

<!-- 

                                        <div class="mb-3">
                                            <label class="form-label">plot No. <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="plot_no" value="<?= $gettestrow->plot_no ?>" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Colony Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="colony" value="<?= $gettestrow->user_colony ?>" required>
                                        </div>


                                        <div class="mb-3">
                                            <label class="form-label">State <span class="text-danger">*</span></label>
                                            <select class="form-control required" required id="user_state_id"
                                                name="state_id" onchange="getvalueattribute(this.value)">

                                                <?php
                                                if (!empty($states)) {
                                                    foreach ($states as $state) {
                                                        $sel = "";
                                                        if ($state_id == 1) {
                                                            $sel = "selected";
                                                        }
                                                        ?>
                                                        <option <?php echo $sel ?> value="<?= $state->st_id; ?>">
                                                            <?= ucfirst($state->st_name); ?>
                                                        </option>
                                                    <?php }
                                                } ?>

                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">District<span class="text-danger">*</span></label>
                                            <div class="form-group">
                                                <select type="text" class="select form-control" name="user_city_id"
                                                    id="city_id" onchange="selectcategary(this.value)">
                                                    <option value="">Select City</option>
                                                    <?php $allcity = getallcondition('tbl_city', array('st_id' => 1, 'delete_status' => 2)); ?>
                                                    <?php foreach ($allcity as $value) { ?>
                                                        <option value="<?= $value->cid ?>">
                                                            <?= $value->name ?>
                                                        </option>
                                                    <?php } ?>
                                                </select>
                                                <div class="absolute"><i class="fa-solid fa-magnifying-glass"></i></div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Tehsil<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="tehsil" value="<?= $gettestrow->user_tehsil ?>" required>
                                        </div>


                                        <div class="mb-3">
                                            <label class="form-label"> Address<span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="address" value="<?= $gettestrow->user_address ?>" required>
                                        </div> -->




                                        <button class="btn btn-primary" type="submit">Submit form</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    <?php require_once('footer.php'); ?>
    <style>
        .pagination {
            float: right;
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
        $(document).ready(function () {
            $('.cat-delete').click(function () {
                var dataid = $(this).data('id');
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
                            showConfirmButton: false
                        })
                        $.ajax({
                            url: "<?= base_url() ?>superadmin/deletecategory/" + dataid,
                            type: 'post',
                            data: {},
                            success: function (data) {
                                if (data != '') {
                                    data = jQuery.parseJSON(data);
                                    if (data.status == 200) {
                                        Swal.fire({
                                            title: 'Deleted!',
                                            text: data.msg,
                                            icon: 'success'
                                        }).then(function (result) {
                                            window.location.reload();
                                        });
                                    } else if (data.status == 400) {
                                        Swal.fire({
                                            title: 'Something Went Wrong',
                                            text: data.msg,
                                            icon: 'error'
                                        })
                                    }
                                } else {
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
            $('.status').on('change', function (e) {
                var checkbox = this;
                if (checkbox.checked) {
                    $(this).val('1');
                } else {
                    $(this).val('2');
                }
                Swal.fire({
                    title: 'Please Wait...',
                    icon: 'warning',
                    showConfirmButton: false
                });
                $.ajax({
                    url: "<?= base_url() ?>superadmin/updatecategorystatus/",
                    type: 'post',
                    data: { id: $(this).data('id'), status: $(this).val() },
                    success: function (data) {
                        if (data != '') {
                            data = jQuery.parseJSON(data);
                            if (data.status == 200) {
                                Swal.fire({
                                    title: 'Success',
                                    text: data.msg,
                                    icon: 'success'
                                })
                            } else if (data.status == 400) {
                                checkbox.checked = !checkbox.checked;
                                Swal.fire({
                                    title: 'Something Went Wrong',
                                    text: data.msg,
                                    icon: 'error'
                                })
                            }
                        } else {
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
        });


    </script>
    <style>
        .mceStatusbar {
            display: none !important;
        }

        table.mceLayout,
        textarea.tinyMCE {
            width: 100% !important;
        }

        @media (max-width: 786px) {
            .mceToolbar td {
                display: table-row;
                float: left;
            }

            .mceToolbar td:nth-of-type(11) {
                clear: left;
            }
        }
    </style>
    <script type="text/javascript" src="<?php echo base_url() ?>assets/admins/jscripts/tiny_mce/tiny_mce.js"></script>
    <script type="text/javascript">
        tinyMCE.init({
            mode: "exact",
            elements: "desc",
            theme: "advanced",
            plugins: " jbimages,autolink,lists,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template,wordcount,advlist,autosave,pramukhime",
            language: "en",
            // Theme options
            theme_advanced_buttons1: "save,newdocument,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,formatselect,fontselect,fontsizeselect,link,unlink,anchor,image,jbimages,code,|,insertdate,inserttime,preview,|,forecolor,backcolor"
        });
    </script>