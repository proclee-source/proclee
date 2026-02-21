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
           Updation Form For Property Court Cases
        </h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= base_url('legal') ?>">Legal</a></li>
                    <li><a href="<?= current_url() ?>">Updation Form For Property Court Cases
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
                    <h2>Updation Form For Property Court Cases</h2>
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
                                <label for="plot_no"><b class=""> Khasra No.</b> </label>
                                <input type="text" required name="khasra_no" id="khasra_no" placeholder="Khasra No."
                                    class="form-control">
                                <span class="text-danger invalid_khasra_no"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Village / Area</b> </label>
                                <input class="form-control" id="town" placeholder="Village / Area" name="town">
                                <span class="text-danger invalid_town"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Tehsil</b> </label>
                                <input class="form-control" id="tehsil" placeholder="Tehsil" name="tehsil">
                                <span class="text-danger invalid_tehsil"></span>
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
                                    id="city_id">
                                    <option value="">Select City</option>
                                </select>
                                <span class="text-danger invalid_city"></span>
                            </div>
                        </div>


                        


                        <div class="col-lg-12  col-md-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Address</b> </label>
                                <textarea class="form-control" placeholder="Address" id="address"
                                    name="address"></textarea>
                                    <span class="text-danger invalid_address"></span>
                            </div>
                        </div>

                        <div class="d-flex ">
                            <div class="mb-4">
                                 <input class="" type="checkbox" id="tcpcheck" name="tncp_lay_out" class="">
                                <label for="tcpcheck">Property Court</label>
                            </div>
                        </div>


                        <div class="row d-flex">
                            <div class="my-1 w-10 col-md-12 col-lg-12   border border-primary  " id="tncpshow">
                                <label class="form-label" for="validationCustom04">Upload Property Court File<span
                                        class="text-danger">*</span></label>
                                <div class="drop-zone">

                                    <span class="drop-zone__prompt d-grid"><i
                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                    <input type="file" name="file_propertycourt" accept="image/*" id="tncppic"
                                        class="drop-zone__input pb-2">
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

                </form>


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
                
                $('#city_id').html(data);
            }
        });
    }

    function checkUpdateSubmit() {

        if($('#name').val()==''){
        $('.invalid_name').html('Name field is required.');
        return false;
        }else{
            $('.invalid_name').html('');
        }

        if($('#khasra_no').val()==''){
        $('.invalid_khasra_no').html('Khasra No. field is required.');
        return false;
        }else{
            $('.invalid_khasra_no').html('');
        }
        if($('#town').val()==''){
        $('.invalid_town').html('Village / Area field is required.');
        return false;
        }else{
            $('.invalid_town').html('');
        }
        if($('#tehsil').val()==''){
        $('.invalid_tehsil').html('Tehsil field is required.');
        return false;
        }else{
            $('.invalid_tehsil').html('');
        }
        
        
        if($('#city_id').val()==''){
            $('#city_id').siblings('.invalid_city').html('City field is required.');
            return false;
        }else {
            $('#city_id').siblings('.invalid_city').html('');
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

    $(document).ready(function () {
        $("#tncpshow").hide();
        $("#bpbshow").hide();
        $("#reraapprovalshow").hide();
        $("#building_permission").hide();
    });

    $('#tcpcheck').click(function () {
        if ($("#tcpcheck").is(':checked')) {
            $('#tncppic').attr('required', true);
            $("#tncpshow").show();

        }
        else {
            $("#tncppic").removeAttr('required', true);
            $("#tncpshow").hide();
        }
    })


    $('#reraapprovalcheck').click(function () {
        if ($("#reraapprovalcheck").is(':checked')) {
            $('#rera_approval').attr('required', true);
            $("#reraapprovalshow").show();


        }
        else {
            $("#rera_approval").removeAttr('required', true);
            $("#reraapprovalshow").hide();
        }
    })


    $('#bpbcheck').click(function () {
        if ($("#bpbcheck").is(':checked')) {
            $("#bpbi").attr('required', true);
            $("#bpbshow").show();

        }
        else {
            $("#bpbi").removeAttr('required', true);
            $("#bpbshow").hide();
        }
    })


    $('#buidingpercheck').click(function () {
        if ($("#buidingpercheck").is(':checked')) {
            $("#buiding_per").attr('required', true)
            $("#building_permission").show();

        }
        else {
            $("#buiding_per").removeAttr('required', true);
            $("#building_permission").hide();
        }
    })




</script>