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
           Updation Form For RERA Litigation
        </h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= base_url('legal') ?>">Legal</a></li>
                    <li><a href="<?= current_url() ?>">Updation Form For RERA Litigation
                        </a></li>
                </ul>
            </div>
        </div>
    </div>
</section>



<section class="search_notice bg-blue pt-3" id="">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-2">
                <div class="heading">
                    <h2>Updation Form For RERA Litigation</h2>
                    <p>Fill up the basic property details as mentioned below</p>
                </div>

                <?php 
				if($this->session->has_userdata('error')){
					?>
					<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
						<i class="uil uil-exclamation-octagon me-2"></i>
						<?= strip_tags($this->session->flashdata('error')) ?>
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					</div>
					<?php
					}
				?>
				<?php 
				if($this->session->has_userdata('success')){
					?>
					<div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert">
						<i class="uil uil-exclamation-octagon me-2"></i>
						<?= strip_tags($this->session->flashdata('success')) ?>
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
					</div>
					<?php
					}
				?>

                <form onsubmit=" return checkUpdateSubmit()" action="<?php current_url() ?>" method="post" enctype="multipart/form-data">
                <?= csrftoken() ?>

                <div class="formsection m-auto">

                    <div class="row">
                        <div class="col-lg-6 col-md-6">

                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Name</b> </label>
                                <input type="text" required name="name" id="name" placeholder=" Name"
                                    class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> State</b> </label>
                                <select class="form-control" required name="state_id" id="state_id"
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
                        <div class="col-lg-6  col-md-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> City</b> </label>
                                <select class="form-select" required onclick="selectcity($('#state_id').val())" name="city_id"
                                    id="city_id">
                                    <option value="">Select City</option>
                                </select>
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>


                        <div class="col-lg-6 col-md-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Tehsil</b> </label>
                                <input class="form-control" required id="tehsil" placeholder="Tehsil" name="tehsil">
                            </div>
                        </div>


                        <div class="col-lg-12  col-md-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Address</b> </label>
                                <textarea class="form-control" required placeholder="Address" id="address"
                                    name="address"></textarea>
                            </div>
                        </div>

                        <div class="d-flex ">
                            <div class="mb-2">
                                <input class="" type="checkbox" id="rera_litigation" name="rera_litigation" class="">
                                <label for="">RERA Litigation</label>
                            </div>

                        </div>

                        <div class="row " id="rera_litigation_show" style="display:none">
                            <div class="my-1 w-10 col-md-12 col-lg-12   border border-primary  " >
                                <label class="form-label" for="validationCustom04">RERA Litigation<span
                                        class="text-danger">*</span></label>
                                <div class="drop-zone">
                                    <input type="file" name="file_rera_litigation" accept=".jpg, .jpeg, .png, .pdf" id="file_rera_litigation" >
                                </div>
                            </div>
                        </div>
                       
                        <div class="row">
                            <div class="col-2" style="width: 2.666667%; ">
                                <input type="checkbox" id="iaccept" required='required' >
                                <span class="text-danger text-center invalid_accept"></span>
                            </div>
                            <div class="col-10">
                                <p style="font-size: 14px; text-align: left">
                                The above attached documents are correct and authenticated as per best of my knowledge. 
                                </p>
                            </div>
                        </div>


                        <div class="col-lg-6">
                            <button onclick="checkUpdateSubmit()" type="submit" class="btn" id="submit_btn" onclick="">Update</button>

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

    function checkUpdateSubmit() {
        if($("#iaccept").prop('checked') == false){
         $('.invalid_accept').html('Accept');
         return false;
        } 
    }

    function selectcity(id) {
        $.ajax({
            url: "<?= base_url('welcome/city') ?>",
            type: "get",
            data: { state_id: id },
            success: function (data) {
               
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

        $('#rera_litigation').click(function () {
        if ($("#rera_litigation").is(':checked')) {
            $('#file_rera_litigation').attr('required', 'required');
            $("#rera_litigation_show").show();

        }
        else {
            $("#file_rera_litigation").removeAttr('required');
            $("#rera_litigation_show").hide();
        }
    })




</script>