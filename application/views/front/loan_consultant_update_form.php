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
           Updation Form For Loan Consultant
        </h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= base_url('legal') ?>">Legal</a></li>
                    <li><a href="<?= current_url() ?>">Updation Form For Loan Consultant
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
                    <h2>Updation Form For Loan Consultant</h2>
                    <p>Fill up the basic property details as mentioned below</p>
                </div>

                <?php if($this->session->flashdata('msg')!="") { ?>  
                <?php echo $this->session->flashdata('msg');?>
                <?php } ?>

                <form onsubmit=" return checkUpdateSubmit()" action="<?php current_url() ?>" method="post" enctype="multipart/form-data">
                <?= csrftoken() ?>

                <div class="formsection m-auto">

                    <div class="row">
                        <div class="col-lg-6 col-md-6">

                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Name</b> </label>
                                <input type="text" required name="name" id="name" placeholder=" Name"
                                    class="form-control">
                                    <span class="text-danger invalid_name"></span>
                            </div>
                        </div>


                       
                        <div class="col-lg-6 col-md-6">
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
                        <div class="col-lg-6  col-md-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> City</b> </label>
                                <select class="form-select" onclick="selectcity($('#state_id').val())" name="city_id"
                                    id="city_id" required>
                                    <option value="">Select City</option>
                                </select>
                                <span class="text-danger invalid_city"></span>
                            </div>
                        </div>


                        <div class="col-lg-6 col-md-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Tehsil</b> </label>
                                <input class="form-control" id="tehsil" placeholder="Tehsil" name="tehsil" required>
                                <span class="text-danger invalid_tehsil"></span>
                            </div>
                        </div>


                        <div class="col-lg-12  col-md-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Address</b> </label>
                                <textarea class="form-control" placeholder="Address" id="address"
                                    name="address" required></textarea>
                                    <span class="text-danger invalid_address"></span>
                            </div>
                        </div>

                        <div class="d-flex ">
                            <div class="mb-2">
                                <input class="" type="checkbox" id="file_loan_consultantcheck"  class="">
                                <label for="file_loan_consultantcheck">File Upload</label>
                            </div>

                        </div>

                        <div class="row " id="file_loan_consultantshow" style="display:none">
                            <div class="my-1 w-10 col-md-12 col-lg-12   border border-primary  " >
                                <label class="form-label" for="validationCustom04">Select File<span
                                        class="text-danger">*</span></label>
                                <div class="drop-zone">
                                    <input type="file" name="file_loan_consultant" accept=".jpg, .jpeg, .png, .pdf" id="file_loan_consultant" class="drop-zone__input pb-2">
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
                            <button onclick="checkUpdateSubmit()" type="submit" class="btn" id="submit_btn" onclick="">Submit</button>

                        </div>
                    </div>
                </div>

                </form>


            </div>
        </div>

    </div>



</section>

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
        if($('#name').val()==''){
        $('.invalid_name').html('Name field is required.');
        return false;
        }else{
            $('.invalid_name').html('');
        }
        if($('#city_id').val()==''){
            $('#city_id').siblings('.invalid_city').html('City field is required.');
            return false;
        }else {
            $('#city_id').siblings('.invalid_city').html('');
        }
        
        if($('#tehsil').val()==''){
        $('.invalid_tehsil').html('Tehsil field is required.');
        return false;
        }else{
            $('.invalid_tehsil').html('');
        }
        if($('#address').val()==''){
        $('.invalid_address').html('Address field is required.');
        return false;
        }else{
            $('.invalid_address').html('');
        }

        if($("#iaccept").prop('checked') == false){
         $('.invalid_accept').html('Accept');
         return false;
        } 
    }

    $('#file_loan_consultantcheck').click(function () {
        if ($("#file_loan_consultantcheck").is(':checked')) {
            $('#file_loan_consultant').attr('required', true);
            $("#file_loan_consultantshow").show();

        }
        else {
            $("#file_loan_consultant").removeAttr('required', true);
            $("#file_loan_consultantshow").hide();
        }
    })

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


    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });

    selectcity($('#state_id').val());

    


    



</script>