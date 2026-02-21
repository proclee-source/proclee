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

                <?php if($this->session->flashdata('msg')!="") { ?>  
                <?php echo $this->session->flashdata('msg');?>
                <?php } ?>

                <form onsubmit=" return checkUpdateSubmit()" action="<?php current_url() ?>" method="post" enctype="multipart/form-data">
                <?= csrftoken() ?>

                <div class="formsection m-auto">
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for=""> Name</label>
                                <input type="text" name="name" id="name"
                                    placeholder="Name of reporter /Bank /Financial Institution" required
                                    class="form-control">
                                    <span class="text-danger invalid_name"></span>
                            </div>
                        </div>


                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for=""> Email</label>
                                <input type="email" name="email" id="email" placeholder="Email " class="form-control">
                                <span class="text-danger invalid_email"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="">Mobile No</label>
                                <input type="tel" name="phone" id="phone" placeholder="Phone " class="form-control">
                                <span class="text-danger invalid_phone"></span>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group">
                                <label for="newspaper">Select Newspaper</label>
                                <select class="form-control" name="nt_id" id="nt_id" required>
                                <?php if (!empty($newsdata)) {
                                    foreach ($newsdata as $value) { ?>
                                    <option value="<?= $value->news_id ?>">
                                        <?= $value->name ?>
                                    </option>
                                    <?php }
                                } ?>
                                </select>
                                <span class="text-danger invalid_nt_id"></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6 mt-3">
                            <div class="form-group mb-3 mt-4">
                               <label for="plot_no"  style="padding:6px 6px; width:420px;"class="pb-2 bg-white ">Newspaper Type</label><br>
                                <input type="radio" checked name="notice_paper_type" id="notice_paper_type1" value="Hindi"> 
                                <label for="notice_paper_type1" class="pt-2 px-1">Hindi</label>
                                <input type="radio" name="notice_paper_type" id="notice_paper_type2" value="English"> 
                                <label for="notice_paper_type2" class="pt-2 px-1">English</label>
                                
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3 mt-3">
                                <label for="">Auction Notice publication date</label>
                                <input type="date" name="auction_publication_date" id="auction_publication_date" placeholder=" "
                                    class="form-control" required>
                                    <span class="text-danger invalid_auction_publication_date"></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <textarea class="form-control" placeholder="Address" id="address"
                                    name="address"></textarea>
                                    <span class="text-danger invalid_address"></span>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex ">
                        <div class="mb-2">
                            <input class="" type="checkbox" id="auction_notice_ch" >
                            <label for="">Upload Auction Notice</label>
                        </div>

                    </div>

                    <div class="row " id="auction_notice_show" style="display:none">
                        <div class="my-1 w-10 col-md-12 col-lg-12   border border-primary  " >
                            <label class="form-label" for="validationCustom04">Auction Notice<span
                                    class="text-danger">*</span></label>
                            <div class="drop-zone">
                                <input type="file" name="file_auction_notice" accept=".jpg, .jpeg, .png, .pdf" id="file_auction_notice" class="drop-zone__input pb-2">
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
                    <div class="row">
                        <div class="col-lg-6">
                            <button onclick="checkUpdateSubmit()" type="submit" class="btn" id="submit_btn" onclick="">Update</button>
                            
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

    function checkUpdateSubmit() {
        if($('#name').val()==''){
        $('.invalid_name').html('Name field is required.');
        return false;
        }else{
            $('.invalid_name').html('');
        }
        if($('#email').val()==''){
        $('.invalid_email').html('Email field is required.');
        return false;
        }else{
            $('.invalid_email').html('');
        }
        if($('#phone').val()==''){
        $('.invalid_phone').html('Phone field is required.');
        return false;
        }else{
            $('.invalid_phone').html('');
        }
        if($('#nt_id').val()==''){
        $('.invalid_nt_id').html('Select Newspaper field is required.');
        return false;
        }else{
            $('.invalid_nt_id').html('');
        }
        if($('#auction_publication_date').val()==''){
        $('.invalid_auction_publication_date').html('Auction Notice publication date field is required.');
        return false;
        }else{
            $('.invalid_auction_publication_date').html('');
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

    $('#auction_notice_ch').click(function () {
        if ($("#auction_notice_ch").is(':checked')) {
            $('#auction_notice').attr('required', true);
            $("#auction_notice_show").show();

        }
        else {
            $("#auction_notice").removeAttr('required', true);
            $("#auction_notice_show").hide();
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