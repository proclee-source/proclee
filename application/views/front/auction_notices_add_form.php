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
            Auction Notice
        </h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= base_url('legal') ?>">Legal</a></li>
                    <li><a href="<?= current_url() ?>">
                            Auction Notice
                        </a></li>
                </ul>
            </div>
        </div>
    </div>
</section>



<section class="search_notice bg-blue pt-4" id="">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 offset-2">
                <div class="heading">
                    <h2>Updation Form For Auction Notice</h2>
                    <p>Fill up the basic property details as mentioned below</p>
                </div>

                <?php echo form_open(admin_url() . 'auction/savePublicauctiondata', 'method="post" enctype="multipart/form-data" id="public_notice" class="custom-validation"'); ?>

                <div class="formsection m-auto">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for=""> Name</label>
                                <input type="text" name="name" id="name"
                                    placeholder="Name of reporter /Bank /Financial Institution" required
                                    class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>


                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for=""> Email</label>
                                <input type="email" name="email" id="email" placeholder="Email " class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="">Mobile No</label>
                                <input type="tel" name="phone" id="phone" placeholder="Phone " class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="newspaper">Select Newspaper</label>
                                 <select class="form-select" name="news_id" id="newspaper" required>
                                     <option value="">All Newspaper *</option>
                               </select>
                               <span class="text-danger invalid"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 mt-3">
                            <div class="form-group mb-3 mt-4">
                               <label for="plot_no"  style="padding:6px 6px; width:420px;"class="pb-2 bg-white ">News paper Type</label><br>
                               <input type="radio" name="language" value="Hindi"> 
                                <label for="hindi" class="pt-2 px-1">Hindi</label>
                                <input type="radio" name="language" value="English"> 
                                <label for="english" class="pt-2 px-1">English</label>
                                <!-- <label for="plot_no" class="pb-2">News paper Type</label><br> -->
                                <!-- <input type="radio" name="language" value="0"> Hindi -->
                                
                                  <span class="text-danger invalid"></span>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3 mt-3">
                                <label for="">Auction Notice publication date</label>
                                <input type="date" name="auction_date" id="auction" placeholder=" "
                                    class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <textarea class="form-control" placeholder="Address" id="address"
                                    name="address"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="d-flex">
                            <div class="mb-3">
                                <input class="" type="checkbox" id="tcpcheck" name="tncp_lay_out" class="">
                                <label for="">Auction Notice</label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="mb-3 col_md-3 border border-primary  " id="tncpshow">
                            <label class="form-label" for="validationCustom04">Auction Notice<span
                                    class="text-danger">*</span></label>
                            <div class="drop-zone">

                                <span class="drop-zone__prompt d-grid"><i
                                        class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                <input type="file" name="tncppic" accept="image/*" id="tncppic"
                                    class="drop-zone__input pb-2">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                            <div class="mb-3">
                                <input class="" type="checkbox" id="documents" name="documents">
                                <label for="documents">  The above attached documents are correct and authenticated as per best of my knowledge.</label>
                            </div>
                        </div>

                    <div class="row">
                        <div class="col-lg-6">
                            <button type="submit" class="btn" id="submit_btn" onclick="">Update</button>
                            <!-- <span id="loadingGif" style="display:none;"><img
                                    src="<?= base_url() ?>assets/images/85891-search.gif"
                                    style=" width: 96px; height: 90px; padding: 5px 0px 0px 0px;"></span> -->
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


    $(document).ready(function () {
        $("#tncpshow").hide();
        $("#bpbshow").hide();
        $("#reraapprovalshow").hide();
        $("#building_permission").hide();
    });

        $('#tcpcheck').click(function () {
            if ($("#tcpcheck").is(':checked')) {
                $('#tncppic').attr('required',true);
                $("#tncpshow").show();

            }
            else {
                $("#tncppic").removeAttr('required',true);
                $("#tncpshow").hide();
            }
        })


        $('#reraapprovalcheck').click(function () {
            if ($("#reraapprovalcheck").is(':checked')) {
                $('#rera_approval').attr('required',true);
                $("#reraapprovalshow").show();


            }
            else {
                $("#rera_approval").removeAttr('required',true);
                $("#reraapprovalshow").hide();
            }
        })


        $('#bpbcheck').click(function () {
            if ($("#bpbcheck").is(':checked')) {
                $("#bpbi").attr('required',true);
                $("#bpbshow").show();

            }
            else {
                $("#bpbi").removeAttr('required',true);
                $("#bpbshow").hide();
            }
        })


        $('#buidingpercheck').click(function () {
            if ($("#buidingpercheck").is(':checked')) {
                $("#buiding_per").attr('required',true)
                $("#building_permission").show();

            }
            else {
                $("#buiding_per").removeAttr('required',true);
                $("#building_permission").hide();
            }
        })




</script>