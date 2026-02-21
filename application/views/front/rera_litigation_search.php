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
<style>
    /* The Modal (background) */
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 1;
        /* Sit on top */
        padding-top: 100px;
        /* Location of the box */
        left: 0;
        top: 0;
        width: 100%;
        /* Full width */
        height: 100%;
        /* Full height */
        overflow: auto;
        /* Enable scroll if needed */
        background-color: rgb(0, 0, 0);
        /* Fallback color */
        background-color: rgba(0, 0, 0, 0.4);
        /* Black w/ opacity */
    }

    /* Modal Content */
    .modal-content {
        background-color: #fefefe;
        margin: auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
    }

    /* The Close Button */
    .close {
        color: #aaaaaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }

    .close:hover,
    .close:focus {
        color: #000;
        text-decoration: none;
        cursor: pointer;
    }
</style>

<section class="banner_section">
    <div class="container">
        <h2>
            Search RERA Litigation Projects
        </h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= base_url('legal') ?>">Legal</a></li>
                    <li><a href="<?= current_url() ?>">
                            Search RERA Litigation Projects
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>



<section class="search_notice bg-blue pt-4" id="">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="heading">
                    <h2>Search RERA Litigation Projects </h2>
                    <p>Fill up the basic property details as mentioned below</p>
                </div>
            </div>
            <div class="col-lg-8 offset-2">
                <div class="formsection m-auto">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Name of project  </b>
                                </label>
                                <input type="text" name="name" required id="name" placeholder=" Name" class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class="">Khasra No </b> </label>
                                <input type="text" name="khasra_no" id="khasra_no" placeholder=" khasra No"
                                    class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Area / Town / Locality</b> </label>
                                <input type="text" name="ph_no" id="ph_no" placeholder="Area / Town / Locality "
                                    class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div> 


                        <!-- <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Patwari halka No </b> </label>
                                <input type="text" name="ph_no" id="ph_no" placeholder="patwari halka No "
                                    class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div> -->


                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Colony Name </b> </label>
                                <input type="text" name="colony_name" id="colony_name" placeholder=" Colony Name"
                                    class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> State</b> </label>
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
                        <div class="col-lg-4">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> City</b> </label>
                                <select class="form-select" onclick="selectcity($('#state_id').val())" name="city_id"
                                    id="city_id">
                                    <option value="">Select City</option>
                                </select>
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>


                        <div class="col-lg-4">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Tehsil</b> </label>
                                <input class="form-control" id="tehsil" placeholder="Tehsil" name="tehsil">
                            </div>
                        </div>


                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Project Address</b> </label>
                                <textarea class="form-control" placeholder="Project Address" id="address"
                                    name="address"></textarea>
                            </div>
                        </div>

                        <div class="col-lg-12 d-sm-flex">
                        <p class="mb-sm-2 mb-0"><strong>Search By:</strong></p>
                            <div class="ms-sm-3 form-group mb-0">
                                <span class="">
                                <input type="radio" checked name="word" id="match_word_any1" value="anyword"> 
                                <label for="match_word_any1">Matches on any word</label></span> 
                            </div>
                            <div class="ms-sm-3 form-group mb-1">
                            
                                <span class="">
                                <input type="radio" name="word" id="match_word_any2" value="exactword"> 
                                <label for="match_word_any2">An exact phrase match</label>
                                </span> 
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <button type="submit" class="btn" id="submit_btn"
                                onclick="Searchconsultant()">Search

                            </button>

                        </div>
                    </div>
                </div>
            </div>
            <div class="t_cp_response"></div>
        </div>
    </div>
</section>



<div id="myModal" class="modal">

    <!-- Modal content -->
    <div class="modal-content">
        <button type="button" id="closebtn" onclick="closebox()" class="btn-close" data-bs-dismiss="modal"
            aria-label="Close"></button>
        <div class="container">
            <form id="my_property" method="post">
                <?= csrftoken() ?>
                <div class="row">
                    <div class="col-lg-4 d-flex flex-column justify-content-center border-end">
                        <a href="<?= base_url() ?>">
                            <img class="img-fluid" src="<?= base_url('assets/images/logo-proclee.png') ?>"
                                style="width: 120px;">
                        </a>
                        <p class="mb-0">Kindly fill up basic enquiry detail to Contact Advocate .</p>
                    </div>
                    <div class="col-lg-8">
                        <div class="form">
                            <h3>Contact Form</h3>
                            <?php if ($this->session->flashdata('error')) { ?>
                                <div class="text-danger">
                                    <?= $this->session->flashdata('error'); ?>
                                </div>
                            <?php } ?>

                            <?php if ($this->session->flashdata('success')) { ?>
                                <div class="text-primary">
                                    <?= $this->session->flashdata('success'); ?>
                                </div>
                            <?php } ?>
                            <!-- <input type="hidden" name="downloadno" value="downloadno">
                            <input type="hidden" id="enquiry_for" name="enquiry_for" value="">
                            <input type="hidden" name="categoryname" id="categoryname" value="">
                            <input type="hidden" name="advocatecomanyname" id="advocatecomanyname" value="">
                            <input type="hidden" name="advocatecity" id="advocatecity" value=""> -->
                            <input type="hidden" name="litigationid" id="litigationid" >
                            <input type="hidden" name="section" id="section" value="rera litigation" >
                            <div class="form-group mb-3">
                                <label for="name"><i class="fas fa-user"></i></label>
                                <input type="text" name="en_name" id="en_name" class="form-control" placeholder="Name*"
                                    value="<?= set_value('name') ?>" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="mobile"><i class="fas fa-phone"></i></label>
                                <input type="text" name="en_mobile" id="en_mobile" class="form-control"
                                    placeholder="Mobile*" value="<?= set_value('mobile') ?>" required>
                            </div>
                            <div class="form-group mb-3">
                                <label for="email"><i class="fas fa-envelope"></i></label>
                                <input type="email" value="<?= set_value('email') ?>" name="en_email" id="en_email"
                                    class="form-control" placeholder="Email">
                            </div>
                            <div class="form-group mb-3">
                                <label for="location"><i class="fa-map-marker-alt fas"></i></label>
                                <input type="text" name="en_location" id="en_location" class="form-control"
                                    placeholder="City*" value="<?= set_value('location') ?>" required>
                            </div>
                            <button type="submit" class="btn btn-primary ">Submit</button>

                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
<!-- view notice -->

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






    function Searchconsultant() {
        $('.invalid').html('');
        if ($('#name').val() == '') {
            $('#name').siblings('.invalid').html('Project name field is required.');
            return false;
        }
 
        if ($('#city_id').val() == '') {
            $('#city_id').siblings('.invalid').html('City field is required.');
            return false;
        }
       
        // var owner_name = $('#owner_name').val();
        var name = $('#name').val();
        var ph_no = $('#ph_no').val();
        var state = $('#state_id').val();
        var city = $('#city_id').val();
        var khasra_no = $('#khasra_no').val();
        var email = $('#email').val();
        var colony_name = $('#colony_name').val();
        var tehsil = $('#tehsil').val();
        var address = $('#address').val();
        var word = $('input[name="word"]:checked').val();


        $("#submit_btn").prop("disabled", true);
        $("#loadingGif").show();
        $.ajax({
            url: '<?= base_url('welcome/rera_litigation_search_output') ?>',
            type: 'GET',
            data: {
                // owner_name:owner_name,
                name: name,
                path_no: ph_no,
                state_id: state,
                city_id: city,
                khasra_no: khasra_no,
                colony_name: colony_name,
                tehsil: tehsil,
                address: address,
                word: word,
            },
            success: function (data) {
                $("#submit_btn").prop("disabled", false);
                $("#loadingGif").hide();
                $('.t_cp_response').html(data);

                $('[data-toggle="tooltip"]').tooltip();

            }
        });
    }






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




    $(document).ready(function () {
        $('.select').select2();
        $('#city').select2();

        $('#my_property').on('submit', function (e) {

            e.preventDefault();
            $.ajax({
                url: '<?= base_url('property_consultant_form') ?>',
                type: 'get',
                data: $('#my_property').serialize(),
                processData: false,
                contentType: false,
                success: function (response) {
                    var rep = JSON.parse(response);
                    if (rep.status == 'success') {
                        $('.modal').hide();
                        $(".shadow").load(window.location.href + " .shadow");
                        $("#my_property").load(window.location.href + " #my_property");

                    }
                },
            });
        });
    });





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
            url: '<?= base_url('welcome/view_property_consultant') ?>',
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


    function closeModal() {
        $('#viewnotice').modal('show');
        //myModal.hide();
    }

    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });

    selectcity($('#state_id').val());


    function closebox() {
        $('.modal').hide();
    }

    function my(id,name) {
      var name = name.substring(1, name.length-1);
        $('#litigationid').val(name);
        $(".modal").show();
    }


</script>

