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
                    <h2>Updation Form For Public Notice</h2>
                    <p>Fill up the basic property details as mentioned below</p>
                </div>

                <?php echo form_open(admin_url() . 'auction/save_public_news_updatedata_form', 'method="post" enctype="multipart/form-data" id="public_notice" class="custom-validation"'); ?>

                <div class="formsection m-auto">

                    <div class="row">
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Name</b> </label>
                                <input type="text" name="name" id="name" placeholder=" Name" class="form-control" required >
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Email</b> </label>
                                <input type="email" name="email" id="email" placeholder=" Email" required  class="form-control">
                                <span class="text-danger invalid"></span>    
                            </div>
                        </div>


                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Mobile No.</b> </label>
                                <input type="tel" name="phone" id="phone" placeholder=" Phone"  class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>


                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Plot no.</b> </label>
                                <input type="text" name="plot_no" id="plot_no" placeholder=" Plot No"
                                required   class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Name of News Paper </b> </label>
                                <input type="text" name="news_paper_name" id="news_paper_name"
                                required  placeholder="  Name of News Paper" class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>




                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Colony Name.</b> </label>
                                <input type="text" name="coloy_name" id="coloy_name" placeholder=" Colony Name"
                                    class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>




                        <!-- <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class="text-primary"> City</b> </label>
                                <select class="form-select" onclick="selectcity($('#state_id').val())" name="city_id"
                                    id="city_id">
                                    <option value="">Select City</option>
                                </select>
                                <span class="text-danger invalid"></span>
                            </div>
                        </div> -->


                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Tehsil</b> </label>
                                <input type="text" class="form-control" id="tehsil" placeholder="Tehsil" name="tehsil">
                            </div>
                        </div>


                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Date of Publication of Notice in News paper</b> </label>
                                <input type="date" class="form-control" id="news_publication_date"
                                    placeholder="Date of Publication of Notice in News paper"
                                    required  name="news_publication_date">
                            </div>
                        </div>



                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Address of Property under notice reported
                                    </b> </label>
                                <textarea class="form-control" placeholder="Address of Property under notice reported "
                                required    id="proparty_address" name="proparty_address"></textarea>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Address</b> </label>
                                <textarea class="form-control" placeholder="Address" id="address"
                                    name="address"></textarea>
                            </div>
                        </div>

                        <!-- <div class="d-flex ">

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
                                <input class="" type="checkbox" value="" name="rera_approval" class="">
                            </div>

                        </div> -->



                        <table class="table table-striped table-responsive">
                            <thead>
                                <th width="5%">SNO</th>
                                <th width="10%" class="text-center">Check Box</th>
                                <th width="20%">Type of Notice</th>
                                <th width="65%" class="text-center">Upload Image</th>
                            </thead>
                            <tbody>

                                <tr>
                                    <td >01</td>
                                    <td > <input type="checkbox" name="disputecheck"
                                            value="1"></td>
                                    <td >Property Dispute </td>
                                    <td >
                                        <div class="mb-3 col_md-3 border border-primary">
                                            <div class="drop-zone">
                                                <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i
                                                        class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file
                                                    here</span>
                                                <input type="file" name="dispute_photo" accept="image/*"
                                                    class="drop-zone__input pb-2 px-2 pb-2 px-2pb-2 px-2">
                                            </div>
                                        </div>
                                    </td>
                                </tr>


                                <tr>
                                    <td >02</td>
                                    <td > <input type="checkbox" name="doc_loss_check"
                                            value="1"></td>
                                    <td >Document Lost & Found </td>
                                    <td >
                                        <div class="mb-3 col_md-3 border border-primary">
                                           
                                            <div class="drop-zone">

                                                <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i
                                                        class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                <input type="file" name="doc_loss_photo" accept="image/*"
                                                    class="drop-zone__input pb-2 px-2">
                                            </div>
                                        </div>
                                    </td>
                                </tr>


                                <tr>
                                    <td >03</td>
                                    <td > <input type="checkbox" name="proparty_mortgaged_notice_check"
                                            value="1"></td>
                                    <td >Property Mortgaged Notice </td>
                                    <td >
                                        <div class="mb-3 col_md-3 border border-primary">

                                            <div class="drop-zone">

                                                <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i
                                                        class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                <input type="file" name="proparty_mortgaged_notice_photo" accept="image/*"
                                                    class="drop-zone__input pb-2 px-2">
                                            </div>
                                        </div>
                                    </td>
                                </tr>


                                <tr>
                                    <td >04</td>
                                    <td > <input type="checkbox" name="proparty_possion_notice_check"
                                            value="1"></td>
                                    <td >Property Possession Notice </td>
                                    <td >
                                        <div class="mb-3 col_md-3 border border-primary">

                                            <div class="drop-zone">

                                                <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i
                                                        class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                <input type="file" name="proparty_possion_notice_photo" accept="image/*"
                                                    class="drop-zone__input pb-2 px-2">
                                            </div>
                                        </div>
                                    </td>
                                </tr>


                                <tr>
                                    <td >05</td>
                                    <td > <input type="checkbox" name="forget_and_fake_doc_check"
                                            value="1"></td>
                                    <td >Forged & Fake documents Notice </td>
                                    <td >
                                        <div class="mb-3 col_md-3 border border-primary">

                                            <div class="drop-zone">

                                                <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i
                                                        class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                <input type="file" name="forget_and_fake_doc_photo" accept="image/*"
                                                    class="drop-zone__input pb-2 px-2">
                                            </div>
                                        </div>
                                    </td>
                                </tr>


                                <tr>
                                    <td >06</td>
                                    <td > <input type="checkbox" name="power_of_attorny_notice_check"
                                            value="1"></td>
                                    <td >Power of Attorney Notice </td>
                                    <td >
                                        <div class="mb-3 col_md-3 border border-primary">

                                            <div class="drop-zone">

                                                <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i
                                                        class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                <input type="file" name="power_of_attorny_notice_photo" accept="image/*"
                                                    class="drop-zone__input pb-2 px-2">
                                            </div>
                                        </div>
                                    </td>
                                </tr>


                                <tr>
                                    <td >07</td>
                                    <td > <input type="checkbox" name="court_notice_check"
                                            value="1"></td>
                                    <td >Court Notice</td>
                                    <td >
                                        <div class="mb-3 col_md-3 border border-primary">
                                      
                                            <div class="drop-zone">

                                                <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i
                                                        class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                <input type="file" name="court_notice_photo" accept="image/*"
                                                    class="drop-zone__input pb-2 px-2">
                                            </div>
                                        </div>
                                    </td>
                                </tr>


                                <tr>
                                    <td >08</td>
                                    <td > <input type="checkbox" name="property_purchase_notice_check"
                                            value="1"></td>
                                    <td >Property Purchase notice </td>
                                    <td >
                                        <div class="mb-3 col_md-3 border border-primary">

                                            <div class="drop-zone">

                                                <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i
                                                        class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                <input type="file" name="proparty_purchase_photo" accept="image/*"
                                                    class="drop-zone__input pb-2 px-2">
                                            </div>
                                        </div>
                                    </td>
                                </tr>


                                <tr>
                                    <td >09</td>
                                    <td > <input type="checkbox" name="nomination_check"
                                            value="1"></td>
                                    <td >Nomination Notice </td>
                                    <td >
                                        <div class="mb-3 col_md-3 border border-primary">

                                            <div class="drop-zone">

                                                <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i
                                                        class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                <input type="file" name="nomination_photo" accept="image/*"
                                                    class="drop-zone__input pb-2 px-2">
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <td >10</td>
                                    <td > <input type="checkbox" name="other_check"
                                            value="1"></td>
                                    <td > Other Notice </td>
                                    <td >
                                        <div class="mb-3 col_md-3 border border-primary">

                                            <div class="drop-zone">

                                                <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i
                                                        class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                <input type="file" name="other_photo" accept="image/*"
                                                    class="drop-zone__input pb-2 px-2">
                                            </div>
                                        </div>
                                    </td>
                                </tr>

                            </tbody>
                        </table>

                        <div class="row">
                            <div class="mb-3">
                                <input class="mx-1" type="checkbox" id="documents" name="documents">
                                <label for="documents">  The above attached documents are correct and authenticated as per best of my knowledge.</label>
                            </div>
                        </div>


                       <!--  <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label for="plot_no"><b class="text-primary">Declaration</b> </label>
                                <textarea class="form-control" placeholder="Declaration" id="declaration"
                                    name="declaration"></textarea>
                            </div>
                        </div> -->


                        <div class="col-lg-6">
                            <button type="submit" class="btn" id="submit_btn" onclick="">Submit</button>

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

$(":checkbox").on("change", function() {
  var chx = $(this).is(':checked');
  $(this).closest('tr').find('input:file').prop("disabled", chx);
});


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




    selectcity($('#state_id').val());



</script>