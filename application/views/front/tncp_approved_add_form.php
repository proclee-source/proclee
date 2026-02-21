<?php $this->load->view('front/header'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css"
    href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
<style>
    .select2-container--default .select2-selection--single {

        border: 1px solid #ced4da !important;

    }

    .select2-container .select2-selection--single {

        height: 36px !important;
        padding-top: 3px;
    }

    .fa-info-circle {
        color: #00597b;
    }


    #mymodal_auction {
        opacity: 1;
    }
</style>
<section class="banner_section">
    <div class="container">
        <h2>
            <?= $aboutdetail->title ?>
        </h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= base_url('legal') ?>">Legal</a></li>
                    <li><a href="<?= current_url() ?>">
                            <?= $aboutdetail->title ?>
                        </a></li>
                </ul>
            </div>
        </div>
    </div>
</section>



<section class="search_notice" id="">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="heading">
                    <h2>Update Rera Project </h2>
                    <p>Fill up the basic property details as mentioned below</p>
                </div>

                <?php echo form_open(admin_url() . 'auction/savererarojectupdate', 'method="post" enctype="multipart/form-data" id="public_notice" class="custom-validation"'); ?>

                <div class="formsection m-auto">

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class="text-primary"> Name</b> </label>
                                <input type="text" name="name" id="name" placeholder=" Name" class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>


                        <div class="col-lg-6">
                            <div class="form-group ">
                      
                                <input type="hidden" name="ptype" id="ptype" value="1"  class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class="text-primary"> State</b> </label>
                                <select class="form-control" name="state_id" id="state_id"
                                    onfocus="selectcity(this.value)">
                                    <?php if (!empty($statedata)) {
                                        foreach ($statedata as $value) { ?>
                                            <option value="<?= $value->st_id ?>">
                                                <?= $value->st_name ?>
                                            </option>
                                        <?php }
                                    } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class="text-primary"> City</b> </label>
                                <select class="form-select" onclick="selectcity($('#state_id').val())" name="city_id"
                                    id="city_id">
                                    <option value="">Select City</option>
                                </select>
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>


                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class="text-primary"> Tehsil</b> </label>
                                <input class="form-control" id="tehsil" placeholder="Tehsil" name="tehsil">
                            </div>
                        </div>


                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class="text-primary"> Address</b> </label>
                                <textarea class="form-control" placeholder="Address" id="address"
                                    name="address"></textarea>
                            </div>
                        </div>

                        <div class="d-flex ">

                            <div class="mb-3 p-4">
                                <label for="plot_no"><b class="text-primary"> T&CP lay-out</b> </label>
                                <input class="" type="checkbox" value="1" name="tncp_lay_out" class="">
                            </div>

                            <div class="mb-3 p-4">
                                <label for="plot_no"><b class="text-primary">RERA approval</b> </label>
                                <input class="" type="checkbox" value="1" name="rera_approval" class="">
                            </div>

                            <div class="mb-3 p-4">
                                <label for="plot_no"><b class="text-primary">Builder project brochure</b> </label>
                                <input class="" type="checkbox" value="1" name="builder_project_brochure" class="">
                            </div>

                            <div class="mb-3 p-4">
                                <label for="plot_no"><b class="text-primary">RERA approval</b> </label>
                                <input class="" type="checkbox" name="rera_approval" value="1" class="">
                            </div>

                        </div>


                        <div class="row">
                            <div class="mb-3 col_md-3 border border-primary">
                                <label class="form-label" for="validationCustom04">T&CP lay-out<span
                                        class="text-danger">*</span></label>
                                <div class="drop-zone">

                                    <span class="drop-zone__prompt d-grid"><i
                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop
                                        file
                                        here</span>
                                    <input type="file" name="tncppic" accept="image/*" 
                                        class="drop-zone__input">
                                </div>
                            </div>


                            <div class="mb-3 col_md-3 border border-primary">
                                <label class="form-label" for="validationCustom04">RERA approval<span
                                        class="text-danger">*</span></label>
                                <div class="drop-zone">

                                    <span class="drop-zone__prompt d-grid"><i
                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop
                                        file
                                        here</span>
                                    <input type="file" name="rera_approvalpic" accept="image/*" 
                                        class="drop-zone__input">
                                </div>
                            </div>


                            <div class="mb-3 col_md-3  border border-primary">
                                <label class="form-label" for="validationCustom04">Builder project brochure<span
                                        class="text-danger">*</span></label>
                                <div class="">

                                    <span class="drop-zone__prompt d-grid"><i
                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop
                                        file
                                        here</span>
                                    <input type="file" name="builder_projectpic" accept="image/*" 
                                        class="drop-zone__input">
                                </div>
                            </div>


                            <div class="mb-3 col_md-3  border border-primary">
                                <label class="form-label" for="validationCustom04">Building permission<span
                                        class="text-danger">*</span></label>
                                <div class="">

                                    <span class="drop-zone__prompt d-grid"><i
                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop
                                        file
                                        here</span>
                                    <input type="file" name="building_permissionpic" accept="image/*" 
                                        class="drop-zone__input">
                                </div>
                            </div>

                        </div>



                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class="text-primary">Declaration</b> </label>
                                <textarea class="form-control" placeholder="Declaration" id="declaration"
                                    name="declaration"></textarea>
                            </div>
                        </div>


                        <div class="col-lg-6">
                            <button type="submit" class="btn" id="submit_btn" onclick="">Update</button>

                        </div>
                    </div>
                </div>

                <?php echo form_close(); ?>


            </div>
        </div>

    </div>



</section>
<!-- view notice -->
<div class="modal fade" id="viewnotice" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <button class="btn btn-defaut text-danger btn-sm" onclick='closeModal()'
                style="max-width:35px;font-weight:bold" title="Close"> X </button>
            <div class="modal-body">

            </div>
        </div>
    </div>
</div>
<!-- view notice -->
<?php $this->load->view('front/footer'); ?>
<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.14.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script type="text/javascript">
    $(document).ready(function () {
        //$('#name').select2();
        $('#bank_name').select2();
        $('#city_id').select2();
    });

    function selectcity(id) {
        $.ajax({
            url: "<?= base_url('welcome/city') ?>",
            type: "get",
            data: { state_id: id },
            success: function (data) {
                console.log(data);
                $('#city_id').html(data);
            }
        });
    }

    $(function () {
        $('#from_date').datepicker();
        $('#to_date').datepicker();
        $('#from_date').datepicker().on("changeDate", function () {
            var startDate = $('#from_date').datepicker('getDate');
            var oneDayFromStartDate = moment(startDate).add(1, 'days').toDate();
            $('#to_date').datepicker('setStartDate', oneDayFromStartDate);
            $('#to_date').datepicker('setDate', oneDayFromStartDate);
        });

        $('#to_date').datepicker().on("show", function () {
            var startDate = $('#from_date').datepicker('getDate');
            $('.day.disabled').filter(function (index) {
                return $(this).text() === moment(startDate).format('D');
            }).addClass('active');
        });
    });
    function viewnotice(id, detailtype) {
        $.ajax({
            url: '<?= base_url('welcome/viewauction') ?>',
            type: 'GET',
            data: { id: id, detailtype: detailtype },
            success: function (data) {
                $('#viewnotice .modal-body').html(data);
                var myModal = new bootstrap.Modal(document.getElementById('viewnotice'), {
                    keyboard: false
                })
                myModal.show();

            }
        })
    }


    function showform() {
        $('#mymodal_advocate').click(function () {
            alert("hiii");

        })

    }


    function closeModal() {
        $('#viewnotice').modal('hide');
        //myModal.hide();
    }

    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });

    selectcity($('#state_id').val());



</script>