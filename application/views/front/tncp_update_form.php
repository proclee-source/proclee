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
           Updation Form For T&CP Project 
        </h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= base_url('legal') ?>">Legal</a></li>
                    <li><a href="<?= current_url() ?>">Updation Form For T & CP Project 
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
                    <h2>Updation Form For T&CP Project </h2>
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
                                    <label for="name"><b class="">Project Name</b> </label>
                                    <input type="text" required="" name="name" id="name" placeholder="Project Name"
                                        class="form-control">
                                        <span class="text-danger invalid_name"></span>
                                        
                                </div>
                            </div>

                            <div class="col-lg-6 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="tehsil"><b class=""> Tehsil</b> </label>
                                    <input class="form-control" required="" id="tehsil" placeholder="Tehsil" name="tehsil">
                                    <span class="text-danger invalid_tehsil"></span>
                                </div>
                            </div>
    
                            <div class="col-lg-6 col-md-6">
                                <div class="form-group mb-3">
                                    <label for="state_id"><b class=""> State</b> </label>
                                    <select class="form-control" required="" name="state_id" id="state_id"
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
                                    <label for="city_id"><b class=""> City</b> </label>
                                    <select class="form-select" required="" onclick="selectcity($('#state_id').val())" name="city_id" id="city_id">
                                        <option value="">Select City</option>
                                    </select>
                                    <span class="text-danger invalid_city"></span>
                                </div>
                            </div>


                            


                            <div class="col-lg-12  col-md-6">
                                <div class="form-group mb-3">
                                    <label for="address"><b class=""> Address</b> </label>
                                    <textarea class="form-control" required="" placeholder="Address" id="address"
                                        name="address"></textarea>
                                        <span class="text-danger invalid_address"></span>
                                </div>
                            </div>

                            <div class="d-flex ">
                                <div class="mb-2">
                                    <input class="" type="checkbox" id="tncp_lay_out" name="tncp_lay_out" class="">
                                    <label for="tncp_lay_out">T&CP lay-out</label>
                                </div>

                            </div>

                            <div class="row " id="tncpshow" style="display:none">
                                <div class="my-1 w-10 col-md-12 col-lg-12   border border-primary  " >
                                    <label class="form-label" for="validationCustom04">T&CP lay-out<span
                                            class="text-danger">*</span></label>
                                    <div class="drop-zone">
                                        <input type="file" name="file_tncp" accept=".jpg, .jpeg, .png, .pdf" id="file_tncp" class="drop-zone__input pb-2">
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
        $('#city_id').select2();
    });

    function checkUpdateSubmit() {

    if($('#name').val()==''){
    $('.invalid_name').html('Name field is required.');
    return false;
    }else{
        $('.invalid_name').html('');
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

    $('#tncp_lay_out').click(function () {
        if ($("#tncp_lay_out").is(':checked')) {
            $('#file_tncp').attr('required', true);
            $("#tncpshow").show();

        }
        else {
            $("#file_tncp").removeAttr('required', true);
            $("#tncpshow").hide();
        }
    })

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

    

    selectcity($('#state_id').val());

    


    



</script>