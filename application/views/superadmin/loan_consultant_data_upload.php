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
                        <h4 class="mb-0">Loan Consultant</h4>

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

                            <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#category_list" role="tab">
                                        <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                        <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Loan Consultant
                                            List</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#add_category" role="tab">
                                        <span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
                                        <span class="d-none d-sm-block"><i class="uil uil-plus"></i>Add Loan Consultant
                                        </span>
                                    </a>
                                </li>
                            </ul>


                            <div class="tab-content p-3 text-muted">
                                <div class="tab-pane active" id="category_list" role="tabpanel">
                                    <!--<table id="datatable-buttons"
                                        class="table table-striped table-bordered dt-responsive nowrap"
                                        style="border-collapse: collapse; border-spacing: 0; width: 100%;">-->
                                         <div class="table-responsive">
            <table id="datatable-buttons"
                class="table table-striped table-bordered nowrap"
                style="width:100%">
                                        <thead>
                                            <tr>
                                                <th width="2%">S. no.</th>
                                                <th width="10%">Name Of Loan consultant </th>
                                                <th>E-mail Id </th>
                                                <th>Mobile Number </th>
                                                <th>House no.</th>
                                                <th>Colony Name </th>
                                                <th>Ward no.</th>
                                                <th>Tehsil</th>
                                                <th>State </th>
                                                <th>City</th>
                                                <th>Correspondance address</th>
                                                <th>Documents</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php
                                            $count = 1;
                                            if (!empty($loan)) {
                                                foreach ($loan as $row) {
                                                    ?>
                                                    <tr>
                                                        <td>
                                                            <?= $count ?>
                                                        </td>
                                                        <td>
                                                            <?= $row->dsa_name ?>
                                                        </td>

                                                        <td>
                                                            <?= $row->email_id ?>
                                                        </td>
                                                        <td>
                                                            <?= $row->contact_no ?>
                                                        </td>
                                                        <td>
                                                            <?= $row->plot_no ?>
                                                        </td>
                                                        <td>
                                                            <?= $row->colony_name ?>
                                                        </td>
                                                        <td>
                                                            <?= $row->ward_no ?>
                                                        </td>
                                                        <td>
                                                            <?= $row->tehsil ?>
                                                        </td>

                                                        <td>
                                                            <?php foreach ($states as $st) {
                                                                if ($st->st_id == $row->state_id) { ?>
                                                                    <?= $st->st_name ?>
                                                                <?php }
                                                            }
                                                            ?>
                                                        </td>
                                                        <td>
                                                            <?php echo city_name($row->city_id)->name ?>
                                                        </td>
                                                        <td>
                                                            <?= $row->address ?>

                                                        </td>

                                                        <td><img src="<?= base_url() . "allimgs/home_images/blog/" . $row->pan ?>"
                                                                width="100" class="img-thumbnail">
                                                        </td>
                                                        <td>
                                                            <a href="<?= admin_url('loan_consultantedit/?id=' . base64_encode($row->id)) ?>"
                                                                class="btn btn-info"><i class="fa fa-edit" aria-hidden="true"></i></a>


                                                            <a href="<?= admin_url('loan_consultantdelete/?id=' . $row->id) ?>"
                                                                onClick="return confirm('Are you sure want to Delete this record ?');"
                                                                class="btn btn-danger"><i class="fa fa-trash" aria-hidden="true"></i></a>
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
                                <div class="tab-pane" id="add_category" role="tabpanel">
                                    <form action="<?php echo base_url('admin_logins/loan_consultant') ?>" method="post"
                                        enctype="multipart/form-data" class="custom-validation" novalidate>
                                        <?= csrftoken() ?>
                                        <div class="row">

                                            <div class="mb-3 col-lg-6">
                                                <label class="form-label">Name Of Loan consultant <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="loan_consultent_name"
                                                    value="" required>
                                            </div>

                                            <div class="mb-3 col-lg-6">
                                                <label class="form-label">Mobile Number <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="loan_consultent_phone"
                                                    value="" required>
                                            </div>

                                            <div class="mb-3 col-lg-6">
                                                <label class="form-label">Email Id <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="loan_consultent_email"
                                                    value="" required>
                                            </div>



                                            <div class="mb-3 col-lg-6">
                                                <label class="form-label">House No. <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="loan_consultent_house"
                                                    value="" required>
                                            </div>




                                            <div class="mb-3 col-lg-6">
                                                <label class="form-label">Colony Name <span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="loan_consultent_colony"
                                                    value="" required>
                                            </div>

                                            <div class="mb-3 col-lg-6">
                                                <label class="form-label">Ward No.<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="loan_consultent_ward"
                                                    value="" required>
                                            </div>


                                            <div class="mb-3 col-lg-6">
                                                <label class="form-label">Tehsil<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="loan_consultent_tehsil"
                                                    value="" required>
                                            </div>




                                            <div class="mb-3 col-lg-6">
                                                <label class="form-label">State <span
                                                        class="text-danger">*</span></label>
                                                <select class="form-control required" required id="state_id"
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

                                            <div class="mb-3 col-lg-6">
                                                <label class="form-label">District<span
                                                        class="text-danger">*</span></label>
                                                <div class="form-group">
                                                    <select type="text" class="select form-control" name="city"
                                                        id="city_id" onchange="selectcategary(this.value)">
                                                        <option value="">Select City</option>
                                                        <?php $allcity = getallcondition('tbl_city', array('st_id' => 1, 'delete_status' => 2)); ?>
                                                        <?php foreach ($allcity as $value) { ?>
                                                            <option value="<?= $value->cid ?>">
                                                                <?= $value->name ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                    <div class="absolute"><i class="fa-solid fa-magnifying-glass"></i>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="mb-3 col-lg-6">
                                                <label class="form-label">Correspondance address<span
                                                        class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="loan_consultent_address"
                                                    value="" required>
                                            </div>



                                            <div class="d-flex ">

                                                <div class="mb-3 p-4">
                                                    <label for=""><b class=""> PAN Card</b> </label>
                                                    <input class="" type="checkbox" id="pancardcheck" name="pancardcheck" class="">
                                                </div>

                                                <div class="mb-3 p-4">
                                                    <label for=""><b class="">Aadhar Card </b> </label>
                                                    <input class="" type="checkbox" id="aadharcheck" name="aadharcheck" class="">
                                                </div>

                                                <div class="mb-3 p-4">
                                                    <label for=""><b class="">Bank Registration </b> </label>
                                                    <input class="" type="checkbox" id="bank_rcheck" name="bank_rcheck" class="">
                                                </div>

                                                <div class="mb-3 p-4">
                                                    <label for=""><b class="">Other Document.</b> </label>
                                                    <input class="" type="checkbox" id="orhercheck" name="orhercheck" class="">
                                                </div>

                                            </div>

                                            <div class="mb-3 col-lg-12  " id="panshow">
                                                <label class="form-label" for="validationCustom04">PAN Card<span
                                                        class="text-danger">*</span></label>
                                                <div class="drop-zone1">

                                                    <span class="drop-zone__prompt d-grid"><i
                                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose
                                                        a file </span>
                                                    <input class="" type="file" id="panpic" name="panpic" accept="image/*" 
                                                        class="d-none">
                                                </div>
                                            </div>

                                            <div class="mb-3 col-lg-12" id="aadharshow">
                                                <label class="form-label" for="validationCustom04">Aadhar Card<span
                                                        class="text-danger">*</span></label>
                                                <div class="drop-zone1">

                                                    <span class="drop-zone__prompt d-grid"><i
                                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose
                                                        a file </span>
                                                    <input class="" type="file" id="aadhar" name="aadhar" accept="image/*" 
                                                        class="d-none">
                                                </div>
                                            </div>


                                            <div class="mb-3 col-lg-12" id="bankshow">
                                                <label class="form-label" for="validationCustom04">Bank
                                                    Registration<span class="text-danger">*</span></label>
                                                <div class="drop-zone1">

                                                    <span class="drop-zone__prompt d-grid"><i
                                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose
                                                        a file </span>
                                                    <input class="" type="file" id="bank" name="bank" accept="image/*" 
                                                        class="d-none">
                                                </div>
                                            </div>


                                            <div class="mb-3 col-lg-12" id="othershow">
                                                <label class="form-label" for="validationCustom04">Any
                                                    Other Card<span class="text-danger">*</span></label>
                                                <div class="drop-zone1">

                                                    <span class="drop-zone__prompt d-grid"><i
                                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose
                                                        a file </span>
                                                    <input class="" type="file" id="other" name="other" accept="image/*" 
                                                        class="d-none">
                                                </div>
                                            </div>


                                        </div>
                                        <!-- <div class="mb-3">
                                            <label class="form-label" for="validationCustom04">Image<span
                                                    class="text-danger">*</span></label>
                                            <div class="drop-zone">

                                                <span class="drop-zone__prompt d-grid"><i
                                                        class="display-4 text-muted uil uil-cloud-upload"></i>Choose a
                                                    file or Drop file here</span>
                                                <input type="file" name="blogpic" accept="image/*" required
                                                    class="drop-zone__input">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Description <span
                                                    class="text-danger">*</span></label>
                                            <textarea name="content" id="desc"
                                                style="height:400px; width: 100%"></textarea>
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
            /*var table = $('#datatable-buttons').DataTable({
                lengthChange: false,
                buttons: ['copy', 'excel', 'pdf', 'colvis']
            });*/
            $(document).ready(function () {
    $('#datatable-buttons').DataTable({
        scrollX: true,
        lengthChange: false,
        dom: 'Bfrtip',
        buttons: ['copy', 'excel', 'pdf', 'colvis']
    });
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

        $(document).ready(function () {
        $("#panshow").hide();
        $("#aadharshow").hide();
        $("#bankshow").hide();
        $("#othershow").hide();
    });

    $('#pancardcheck').click(function () {
        if ($("#pancardcheck").is(':checked')) {
            $('#panpic').attr('required', true);
            $("#panshow").show();

        }
        else {
            $("#panpic").removeAttr('required', true);
            $("#panshow").hide();
        }
    })


    $('#aadharcheck').click(function () {
        if ($("#aadharcheck").is(':checked')) {
            $('#aadhar').attr('required', true);
            $("#aadharshow").show();


        }
        else {
            $("#aadhar").removeAttr('required', true);
            $("#aadharshow").hide();
        }
    })


    $('#bank_rcheck').click(function () {
        if ($("#bank_rcheck").is(':checked')) {
            $("#bank").attr('required', true);
            $("#bankshow").show();

        }
        else {
            $("#bank").removeAttr('required', true);
            $("#bankshow").hide();
        }
    })


    $('#orhercheck').click(function () {
        if ($("#orhercheck").is(':checked')) {
            $("#other").attr('required', true)
            $("#othershow").show();

        }
        else {
            $("#other").removeAttr('required', true);
            $("#othershow").hide();
        }
    })



    </script>