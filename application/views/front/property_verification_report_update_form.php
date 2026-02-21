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

	/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance: textfield;
}

</style>
<section class="banner_section">
    <div class="container">
        <h2>Proclee Property Verification Report</h2>
     <div id="main">
      <div class="content">
        <ul class="breadcrumb comman">
          <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
          <li><a href="#!">Proclee Property Verification Report</a></li>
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
                    <h2>Updation Form For Property Verification Report</h2>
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
                                <label for="plot_no"><b class=""> Name <span class="text-danger">*</span></b> </label>
                                <input type="text" required name="name" id="name" placeholder=" Name"
                                    class="form-control">
                                    <span class="text-danger invalid_name"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">

                            <div class="form-group mb-3">
                                <label for="email"><b class=""> Email <span class="text-danger">*</span></b> </label>
                                <input type="email"  name="email" id="email" placeholder="Email"
                                    class="form-control">
                                    <span class="text-danger invalid_email"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">

                            <div class="form-group mb-3">
                                <label for="phone"><b class=""> Mobile No. <span class="text-danger">*</span></b> </label>
                                <input onkeyup="validatePhoneNumber(this)" type="number" required name="phone" id="phone" placeholder="Mobile No."
                                    class="form-control">
                                    <span class="text-danger invalid_phone"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">

                            <div class="form-group mb-3">
                                <label for="plot_no"><b class=""> Plot No. <span class="text-danger">*</span></b> </label>
                                <input type="text" required name="plot_no" id="plot_no" placeholder="Plot No."
                                    class="form-control">
                                    <span class="text-danger invalid_plot_no"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">

                            <div class="form-group mb-3">
                                <label for="khasra_no"><b class=""> Khasra No.</b> </label>
                                <input type="text"  name="khasra_no" id="khasra_no" placeholder="Khasra No."
                                    class="form-control">
                                    <span class="text-danger invalid_khasra_no"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">

                            <div class="form-group mb-3">
                                <label for="town"><b class=""> Town</b> </label>
                                <input type="text"  name="town" id="town" placeholder="Town"
                                    class="form-control">
                                    <span class="text-danger invalid_town"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">

                            <div class="form-group mb-3">
                                <label for="colony_name"><b class=""> Colony Name</b> </label>
                                <input type="text"  name="colony_name" id="colony_name" placeholder="Colony Name"
                                    class="form-control">
                                    <span class="text-danger invalid_colony_name"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">

                            <div class="form-group mb-3">
                                <label for="tehsil"><b class=""> Tehsil</b> </label>
                                <input type="text"  name="tehsil" id="tehsil" placeholder="Tehsil"
                                    class="form-control">
                                    <span class="text-danger invalid_tehsil"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">

                            <div class="form-group mb-3">
                                <label for="news_id"><b class=""> Name of News Paper</b> </label>
                                <select class="form-select" name="news_id" id="news_id">
                                     <option value="">Select</option>
                                     <?php if (!empty($newspapers)) {
                                      foreach($newspapers as $value) { ?>
                                        <option value="<?= $value->news_id ?>"><?= $value->name ?></option>
                                      <?php } }?>
                               </select>
                               <span class="text-danger invalid_news_id"></span>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-3 ">
                            <div class="form-group mb-3 mt-4">
                               <label for="plot_no"  style="padding:6px 6px; width:420px;"class="pb-2 bg-white ">Newspaper Type</label><br>
                                
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-3 ">
                            <div class="form-group mb-3 mt-4">
                               
                                <input type="radio" name="notice_paper_type" id="notice_paper_type1" value="Hindi"> 
                                <label for="notice_paper_type1" class="pt-2 px-1">Hindi</label>
                                <input type="radio" name="notice_paper_type" id="notice_paper_type2" value="English"> 
                                <label for="notice_paper_type2" class="pt-2 px-1">English</label>
                                
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for=""><b class="">Auction Notice publication date</b></label>
                                <input type="date" name="auction_publication_date" id="auction_publication_date" placeholder=" "
                                    class="form-control" >
                                    <span class="text-danger invalid_auction_publication_date"></span>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6">

                            <div class="form-group mb-3">
                                <label for="date_ofpublicationnews"><b class=""> Date of Publication of Notice in News paper</b> </label>
                                <input type="date"  name="date_ofpublicationnews" id="date_ofpublicationnews" placeholder="Tehsil"
                                    class="form-control">
                                    <span class="text-danger invalid_date_ofpublicationnews"></span>
                            </div>
                        </div>


                       
                        <div class="col-lg-6 col-md-6">
                            <div class="form-group mb-3">
                                <label for="state_id"><b class=""> State <span class="text-danger">*</span></b> </label>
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
                                <label for="plot_no"><b class=""> City <span class="text-danger">*</span></b> </label>
                                <select class="form-select" onclick="selectcity($('#state_id').val())" name="city_id"
                                    id="city_id" required>
                                    <option value="">Select City</option>
                                </select>
                                <span class="text-danger invalid_city"></span>
                            </div>
                        </div>


                        


                        <div class="col-lg-12  col-md-6">
                            <div class="form-group mb-3">
                                <label for="address"><b class=""> Address of Property <span class="text-danger">*</span></b> </label>
                                <textarea class="form-control" placeholder="Address of Property under notice reported" id="address"
                                    name="address" required></textarea>
                                    <span class="text-danger invalid_address"></span>
                            </div>
                        </div>

                        <div class="row">
                            <div class="d-flex ">
                                <div class="mb-3">
                                    <input class="" type="checkbox" id="tcpcheck" name="tncp_lay_out" class="">
                                    <label for="tcpcheck"><b class=""> T&CP lay-out</b> </label>
                                </div>

                                <div class="mb-3 px-3">
                                    <input class="" type="checkbox" id="reraapprovalcheck" name="rera_approval" class="">
                                    <label for="reraapprovalcheck"><b class="">RERA approval</b> </label>
                                    
                                </div>

                                <div class="mb-3 px-3">
                                    <input class="" type="checkbox" id="bpbcheck" name="builder_project_brochure" class="">
                                    <label for="bpbcheck"><b class="">Builder project brochure</b> </label>
                                
                                </div>

                                <div class="mb-2 px-3">
                                    <input class="" type="checkbox" id="rera_litigation" name="rera_litigation" class="">
                                    <label for="rera_litigation"><b class="">RERA Litigation</b></label>
                                </div>

                            </div>
                        </div>

                        <div class="row">
                            <div class="d-flex ">

                                <div class="mb-2 ">
                                    <input class="" type="checkbox" id="property_court_check" name="property_court" class="">
                                    <label for="property_court_check"><b class="">Property Court</b></label>
                                </div>

                                <div class="mb-2 px-3">
                                    <input class="" type="checkbox" id="auction_notice_ch" >
                                    <label for="auction_notice_ch"><b class=""> Auction Notice</b></label>
                                </div>

                            </div>
                        </div>

                        <div class="row">
                            <div class="my-1 w-10  col-md-12 col-lg-12  border border-primary mx-1" id="tncpshow">
                                <label class="form-label" for="validationCustom04">Upload T&CP lay-out<span
                                        class="text-danger">*</span></label>
                                <div class="drop-zone">

                                    <span class="drop-zone__prompt d-grid"><i
                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                    <input type="file" name="tncppic" accept=".jpg, .jpeg, .png, .pdf" id="tncppic"
                                        class="drop-zone__input pb-2 pt-2">
                                </div>
                            </div>


                            <div class="my-1 w-10  col-md-12 col-lg-12  border border-primary mx-1" id="reraapprovalshow">
                                <label class="form-label" for="validationCustom04">Upload RERA approval<span
                                        class="text-danger">*</span></label>
                                <div class="drop-zone">

                                    <span class="drop-zone__prompt d-grid"><i
                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop
                                        file
                                        here</span>
                                    <input type="file" name="rera_approvalpic" accept=".jpg, .jpeg, .png, .pdf" id="rera_approvalpic"
                                        class="drop-zone__input">
                                </div>
                            </div>


                            <div class="my-1 w-10 col-lg-12 col-md-12 border border-primary mx-1" id="bpbshow">
                                <label class="form-label" for="validationCustom04">Upload Builder project brochure<span
                                        class="text-danger">*</span></label>
                                <div class="">

                                    <span class="drop-zone__prompt d-grid "><i
                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop
                                        file
                                        here</span>
                                    <input type="file" name="builder_projectpic" accept=".jpg, .jpeg, .png, .pdf" id="bpbi"
                                        class="drop-zone__input">
                                </div>
                            </div>

                            <div class="my-1 w-10 col-lg-12 col-md-12 border border-primary mx-1" id="rera_litigation_show">
                                <label class="form-label" for="validationCustom04">Upload RERA Litigation<span
                                        class="text-danger">*</span></label>
                                <div class="">

                                    <span class="drop-zone__prompt d-grid "><i
                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop
                                        file
                                        here</span>
                                    <input type="file" name="file_rera_litigation" accept=".jpg, .jpeg, .png, .pdf" id="file_rera_litigation"
                                        class="drop-zone__input">
                                </div>
                            </div>

                            <div class="my-1 w-10 col-md-12 col-lg-12   border border-primary  " id="property_court_show">
                                <label class="form-label" for="validationCustom04">Upload Property Court File<span class="text-danger">*</span></label>
                                <div class="drop-zone">

                                    <span class="drop-zone__prompt d-grid"><i
                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                    <input type="file" name="file_propertycourt" accept="image/*" id="file_propertycourt"
                                        class="drop-zone__input pb-2">
                                </div>
                            </div>

                            <div class="my-1 w-10 col-md-12 col-lg-12   border border-primary  " id="auction_notice_show">
                                <label class="form-label" for="validationCustom04">Upload Auction Notice File<span class="text-danger">*</span></label>
                                <div class="drop-zone">

                                    <span class="drop-zone__prompt d-grid"><i
                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                    <input type="file" name="file_auction_notice" accept="image/*" id="file_auction_notice"
                                        class="drop-zone__input pb-2">
                                </div>
                            </div>

                            

                            

                        </div>

                       

                        <div class="col-lg-12  col-md-12">
                            <table class="table table-striped table-responsive">
                                <thead>
                                    <th width="5%" class="text-center">SNo.</th>
                                    <th width="15%" class="text-center">Check Box</th>
                                    <th width="30%">Type of Notice</th>
                                    <th width="50%" class="text-center">Upload Image</th>
                                </thead>
                                <tbody>

                                    <tr>
                                        <td class="text-center">01</td>
                                        <td class="text-center"> <input type="checkbox" id="checkbox1" onchange="toggleFileInput(1,'notice_dispute_img')"></td>
                                        <td >Property Dispute </td>
                                        <td >
                                            <div class="mb-3 col_md-3 border border-primary">
                                                <div class="drop-zone">
                                                    <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file
                                                        here</span>
                                                        <input type="file" name="notice_dispute_img" id="notice_dispute_img" accept=".jpg, .jpeg, .pdf"
                                                         class="drop-zone__input pb-2 px-2" disabled>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-center">02</td>
                                        <td class="text-center"> <input type="checkbox" id="checkbox2" onchange="toggleFileInput(2,'notice_lostfound_img')"></td>
                                        <td >Document Lost & Found </td>
                                        <td >
                                            <div class="mb-3 col_md-3 border border-primary">
                                                <div class="drop-zone">
                                                    <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i
                                                            class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                    <input type="file" name="notice_lostfound_img" id="notice_lostfound_img" accept=".jpg, .jpeg, .pdf"
                                                        class="drop-zone__input pb-2 px-2" disabled>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-center">03</td>
                                        <td class="text-center"> <input type="checkbox" id="checkbox3" onchange="toggleFileInput(3,'notice_mortgaged_img')"></td>
                                        <td >Property Mortgaged Notice </td>
                                        <td >
                                            <div class="mb-3 col_md-3 border border-primary">
                                                <div class="drop-zone">
                                                    <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                    <input type="file" name="notice_mortgaged_img" id="notice_mortgaged_img" accept=".jpg, .jpeg, .pdf"
                                                        class="drop-zone__input pb-2 px-2" disabled>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-center">04</td>
                                        <td class="text-center"> <input type="checkbox" id="checkbox4" onchange="toggleFileInput(4,'notice_possession_img')"></td>
                                        <td >Property Possession Notice </td>
                                        <td >
                                            <div class="mb-3 col_md-3 border border-primary">
                                                <div class="drop-zone">
                                                    <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                    <input type="file" name="notice_possession_img" id="notice_possession_img" accept=".jpg, .jpeg, .pdf"
                                                        class="drop-zone__input pb-2 px-2" disabled>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-center">05</td>
                                        <td class="text-center"> <input type="checkbox" id="checkbox5" onchange="toggleFileInput(5,'notice_forgedfake_img')"></td>
                                        <td >Forged & Fake documents Notice </td>
                                        <td >
                                            <div class="mb-3 col_md-3 border border-primary">
                                                <div class="drop-zone">
                                                    <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                    <input type="file" name="notice_forgedfake_img" id="notice_forgedfake_img" accept=".jpg, .jpeg, .pdf"
                                                        class="drop-zone__input pb-2 px-2" disabled>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-center">06</td>
                                        <td class="text-center"> <input type="checkbox" id="checkbox6" onchange="toggleFileInput(6,'notice_attorny_img')"></td>
                                        <td >Power of Attorney Notice </td>
                                        <td >
                                            <div class="mb-3 col_md-3 border border-primary">
                                                <div class="drop-zone">
                                                    <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                    <input type="file" name="notice_attorny_img"  id="notice_attorny_img" accept=".jpg, .jpeg, .pdf"
                                                        class="drop-zone__input pb-2 px-2" disabled>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-center">07</td>
                                        <td class="text-center"> <input type="checkbox" id="checkbox7" onchange="toggleFileInput(7,'notice_court_img')"></td>
                                        <td >Court Notice</td>
                                        <td >
                                            <div class="mb-3 col_md-3 border border-primary">
                                                <div class="drop-zone">
                                                    <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                    <input type="file" name="notice_court_img" id="notice_court_img" accept=".jpg, .jpeg, .pdf"
                                                        class="drop-zone__input pb-2 px-2" disabled>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-center" >08</td>
                                        <td class="text-center"> <input type="checkbox" id="checkbox8" onchange="toggleFileInput(8,'notice_purchase_img')"></td>
                                        <td >Property Purchase notice </td>
                                        <td >
                                            <div class="mb-3 col_md-3 border border-primary">
                                                <div class="drop-zone">
                                                    <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                    <input type="file" name="notice_purchase_img" id="notice_purchase_img" accept=".jpg, .jpeg, .pdf"
                                                        class="drop-zone__input pb-2 px-2" disabled>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>


                                    <tr>
                                        <td class="text-center">09</td>
                                        <td class="text-center"> <input type="checkbox" id="checkbox9" onchange="toggleFileInput(9,'notice_nomination_img')"></td>
                                        <td >Nomination Notice </td>
                                        <td >
                                            <div class="mb-3 col_md-3 border border-primary">
                                                <div class="drop-zone">
                                                    <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                    <input type="file" name="notice_nomination_img"  id="notice_nomination_img" accept=".jpg, .jpeg, .pdf"
                                                        class="drop-zone__input pb-2 px-2" disabled>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td class="text-center">10</td>
                                        <td class="text-center"> <input type="checkbox" id="checkbox10" onchange="toggleFileInput(10,'notice_other_img')"></td>
                                        <td > Other Notice </td>
                                        <td >
                                            <div class="mb-3 col_md-3 border border-primary">
                                                <div class="drop-zone">
                                                    <span class="drop-zone__prompt d-grid mt-2 mb-2 px-2"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose file or Drop file here</span>
                                                    <input type="file" name="notice_other_img"  id="notice_other_img" accept=".jpg, .jpeg, .pdf"
                                                        class="drop-zone__input pb-2 px-2" disabled>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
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

    function toggleFileInput(chid, inputId) {
        var checkbox = document.getElementById("checkbox" + chid); // Change the checkbox ID accordingly
        var fileInput = document.getElementById(inputId);

        if (checkbox.checked) {
            fileInput.disabled = false;
            fileInput.required = true; // Make the file input required
        } else {
            fileInput.disabled = true;
            fileInput.value = ''; // Clear the value of the file input
            fileInput.required = false; // Remove the required attribute
        }
    }

    function validatePhoneNumber(input) {
        // Remove non-numeric characters
        var phoneNumber = input.value.replace(/\D/g, '');

        // Apply your specific phone number format validation
        // For example, here we're checking if the phone number has 10 digits
        if (/^\d{10}$/.test(phoneNumber)) {
            // Valid phone number
            input.style.border = "1px solid #ccc"; // Optional: Reset border color
        } else {
            // Invalid phone number
            input.style.border = "1px solid red"; // Optional: Set border color to indicate an error
        }
    }


    $(document).ready(function () {
        //$('#name').select2();
        $('#bank_name').select2();
        $('#city_id').select2();

        $("#tncpshow").hide();
        $("#bpbshow").hide();
        $("#reraapprovalshow").hide();
        $("#building_permission").hide();

        $("#rera_litigation_show").hide();
        $("#property_court_show").hide();
        $("#auction_notice_show").hide();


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
            $('#rera_approvalpic').attr('required',true);
            $("#reraapprovalshow").show();


        }
        else {
            $("#rera_approvalpic").removeAttr('required',true);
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

    $('#property_court_check').click(function () {
        if ($("#property_court_check").is(':checked')) {
            $('#property_court_pic').attr('required',true);
            $("#property_court_show").show();

        }
        else {
            $("#property_court_pic").removeAttr('required',true);
            $("#property_court_show").hide();
        }
    })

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
    $('.invalid_phone').html('Mobile No. field is required.');
    return false;
    }else{
        $('.invalid_phone').html('');
    }
    if($('#plot_no').val()==''){
    $('.invalid_plot_no').html('Plot No. field is required.');
    return false;
    }else{
        $('.invalid_plot_no').html('');
    }

    if($('#colony_name').val()==''){
    $('.invalid_colony_name').html('Colony Name field is required.');
    return false;
    }else{
        $('.invalid_colony_name').html('');
    }
    if($('#tehsil').val()==''){
    $('.invalid_tehsil').html('Tehsil field is required.');
    return false;
    }else{
        $('.invalid_tehsil').html('');
    }
    // if($('#news_id').val()==''){
    // $('.invalid_news_id').html('Name of News Paper field is required.');
    // return false;
    // }else{
    //     $('.invalid_news_id').html('');
    // }
    // if($('#date_ofpublicationnews').val()==''){
    // $('.invalid_date_ofpublicationnews').html('Date of Publication of Notice in News paper field is required.');
    // return false;
    // }else{
    //     $('.invalid_date_ofpublicationnews').html('');
    // }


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
    



    selectcity($('#state_id').val());



</script>