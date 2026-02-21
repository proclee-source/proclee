 <?php $this->load->view('front/header'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
   .forgetdetail{
   position: relative;
   width: 70px;
   height: 70px;
   margin-left: 20px;
   /*    z-index: 1;
   */    cursor: pointer;
   }
   .forgetdetail::after {
   /*content: "Get Detail";*/
   /*font-size: 14px;*/
   /*opacity: 0;*/
   /*color: #fab550 !important;*/
   /*position: absolute;*/
   /*transform: translateY(0);*/
   /*overflow: hidden;*/
   /*font-family: 'Raleway';*/
   /*z-index: 999;*/
   /*background-position: center;*/
   /*bottom: 9px;*/
   /*width: 70px;*/
   /*left: 5px;*/
   content: "Get Detail";
   font-size: 14px;
   opacity: 0;
   color: #fab550 !important;
   position: absolute;
   transform: translateY(0);
   overflow: hidden;
   font-family: 'Raleway';
   z-index: 999;
   background-position: center;
   bottom: 0;
   width: 70px;
   left: 5px;
   }
   .forgetdetail::before {
   /* content: "(MP)";*/
   /*background-image: url(<?= base_url('assets/images/phoneicon.png') ?>);*/
   /*font-size: 20px;*/
   /*width: 70px;*/
   /*height: 70px;*/
   /*background-repeat: no-repeat;*/
   /*color: #f44336;*/
   /*position: absolute;*/
   /*font-family: 'FontAwesome';*/
   /*top: 34px;*/
   /*transition: all 0.5s;*/
   /*overflow: hidden;background-position: center;z-index: -1;*/
   content: "";
   background-image: url(<?= base_url('assets/images/phoneicon.png') ?>);
   font-size: 40px;
   width: 70px;
   height: 70px;
   background-repeat: no-repeat;
   color: #f44336;
   position: absolute;
   font-family: 'FontAwesome';
   top: 0;
   transition: all 0.5s;
   overflow: hidden;background-position: center;z-index: -1;
   }
   .forgetdetail:hover.forgetdetail::after{
   opacity: 1;
   transition: all 0.5s;
   transform: translateY(5px);
   overflow: hidden;
   }
   .forgetdetail:hover.forgetdetail::before{
   transform: translateY(-20px);
   }
</style>
<body>
   <section class="banner_section">
      <div class="container">
         <h2><?= $aboutdetail->title ?></h2>
         <div id="main">
            <div class="content">
               <ul class="breadcrumb comman">
                  <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                  <li><a href="<?= base_url('legal') ?>">Legal</a></li>
                  <li><a href="<?= current_url() ?>"><?= $aboutdetail->title ?></a></li>
               </ul>
            </div>
         </div>
      </div>
   </section>
   <section class="legal_section" id="singleservice">
      <div class="container">
         <div class="row mb-lg-5 mb-2">
            <div class="col m-auto">
               <p class="desc"><?= $aboutdetail->description ?></p>
            </div>
         </div>
         <div class="row ">
            <div class="col-lg-7">
               <div class="row">
                  <?php if (!empty($usp_data)) {
                     foreach ($usp_data as $value) { ?>
                  <div class="col-12">
                     <div class="icon-text">
                        <div class="icon-box">
                           <img src=<?= base_url() . "allimgs/legalServices/services/" . $value->img ?> class="img-fluid" alt="<?= $value->title ?>" height="40" width="40">
                        </div>
                        <div class="text">
                           <h4><?= $value->title ?></h4>
                           <p><?= $value->description ?></p>
                        </div>
                     </div>
                  </div>
                  <?php }
                     } ?> 
               </div>
            </div>
            <div class="col-lg-5">
               <div class="innerslide">
                  <ul id="lightSlider">
                     <?php if (!empty($testimonial)) {
                        foreach ($testimonial as $testi) { ?>
                     <li>
                        <div class="wrapper">
                           <div class="img-box">
                              <img src=<?= base_url() . "allimgs/legalServices/testimonial/" . $testi->img ?> class="img-fluid" alt="<?= $testi->title ?>" height="80" width="80">
                           </div>
                           <h5><?= $testi->title ?></h5>
                           <div class="content">
                              <p><?= $testi->description ?></p>
                           </div>
                        </div>
                     </li>
                     <?php }
                        } ?>
                  </ul>
               </div>
            </div>
         </div>
      </div>
   </section>

   <section id="agent_section" class="bg-light justify-content-center">
      <div class="container">
         <div class="row">
             <div class="col-lg-8 col-md-8 offset-2 col-12">
                  <div class="right-side">
                     <h2 class="title px-3">Proclee Verified Advocate</h2>
                     <p class="description">To get efficient & effective property legal solutions from experienced, creative and result oriented legal consultants, <strong> Search Here</strong></p>
                     <div class="form-group">
                        <div class="row">
                           <div class="col-md-6">
                              <select type= "text" class="select form-control" name="city" id="city_id" onchange="selectcategary(this.value, $('#advocate_name').val())">
                                 <option value="">Select City</option>
                                 <?php $allcity = getallcondition('tbl_city', array('st_id' => 1, 'delete_status' => 2)); ?>
                                 <?php foreach ($allcity as $value) { ?>
                                 <option value="<?= $value->cid ?>"><?= $value->name ?></option>
                                 <?php } ?>
                              </select>
                           </div>
                           <div class="col-md-6">
                              <input id="advocate_name" name="advocate_name" type="text" placeholder="Enter Advocate Name"   onkeyup="selectcategary($('#city_id').val(),this.value)" class="form-control" >
                              <!-- <div class="absolute"><i class="fa-solid fa-magnifying-glass"></i></div> -->
                           </div>
                           <!-- <div class="absolute"><i class="fa-solid fa-magnifying-glass"></i></div> -->
                        </div>
                     </div>
                     <!--   <div class="form-group mt-2">
                        </div> -->
                     <div class="add_advocate mt-4 text-center justify-content-center">
                        <a class="btn advocate" href="#" data-bs-toggle="modal" data-bs-target="#add_advocateid">Become A Proclee Verified Advocate</a>
                     </div>
                     <div class="propertymodel modal fade" id="add_advocateid">
                        <div class="modal-dialog modal-dialog-centered modal-xl">
                           <div class="modal-content">
                              <div class="modal-body">
                                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                 <form action="<?= current_url() ?>" method="post" enctype="multipart/form-data" >
                                    <?= csrftoken() ?>
                                    <div class="text-center">
                                       <a href="<?= base_url() ?>">
                                       <img src="<?= base_url('assets/images/logo-proclee.png') ?>" class="img-fluid" width="120px">
                                       </a>
                                    </div>
                                    <h3 class="modaltitle my-3">Become A Verified Advocate</h3>
                                    <div class="form">
                                       <?php if ($this->session->flashdata('errormsg')) { ?>
                                       <div class="text-danger">
                                          <?= $this->session->flashdata('errormsg'); ?>
                                       </div>
                                       <?php } ?>
                                       <?php if ($this->session->flashdata('successmsg')) { ?>
                                       <div class="text-primary">
                                          <?= $this->session->flashdata('successmsg'); ?>
                                       </div>
                                       <?php } ?>
                                       <div class="row">
                                          <div class="col-lg-5 border-end mb-2">
                                             <h4 class="my-3">Perosnal Details</h4>
                                             <div class="row">
                                                <div class="col-lg-6">
                                                   <div class="mb-4">
                                                      <input id="name"  placeholder="Advocate Name *" name="name" value="<?= set_value('name') ?>" required type="text" class="form-control required">
                                                   </div>
                                                </div>
                                                <div class="col-lg-6">
                                                   <div class="mb-4">
                                                      <input id="cno" placeholder="Mobile Number *" onkeypress="return isNumber(event)" name="cno" value="<?= set_value('cno') ?>" required type="text" class="form-control required">
                                                   </div>
                                                </div>
                                                <div class="col-lg-12">
                                                   <div class="mb-4">
                                                      <input id="email_id" placeholder="Email" name="email_id" value="<?= set_value('email_id') ?>" type="email" class="form-control">
                                                   </div>
                                                </div>
                                                <div class="col-lg-6">
                                                   <div class="form-group mb-3">
                                                      <select class="form-control" name="state_id" id="state_id" onfocus="selectcity(this.value)">
                                                         <?php if (!empty($statedata)) {
                                                            foreach ($statedata as $value) { ?>
                                                         <option  value="<?= $value->st_id ?>"><?= $value->st_name ?></option>
                                                         <?php }
                                                            } ?>
                                                      </select>
                                                   </div>
                                                </div>
                                                <div class="col-lg-6">
                                                   <div class="form-group mb-3">
                                                      <select required class="form-control required" onclick="selectcity($('#state_id').val())" name="city" id="city">
                                                         <option value="">Select City</option>
                                                      </select>
                                                   </div>
                                                </div>
                                                <div class="col-lg-12">
                                                   <div class="form-group mb-4">
                                                      <textarea id="address" name="address"   class="form-control" rows="2" Placeholder="Address" style="overflow:hidden"><?= set_value('address') ?></textarea>
                                                   </div>
                                                </div>
                                                <div class="col-md-12">
                                                   <div class="form-group">
                                                      <span class="top">Upload Photo</span>
                                                      <div class="drop-zone mt-2">
                                                         <?php
                                                            $required = "required";
                                                            if (isset($row->upload_file) && (!empty($row->upload_file))) {
                                                                //$upload_file=$row->upload_file;
                                                                $upload_file = cloudinary_url($row->upload_file);
                                                                $required = "";
                                                                ?>
                                                         <div class="drop-zone__thumb" data-label="<?php echo $upload_file ?>" style="background-image:url('<?= $upload_file ?>')"></div>
                                                         <input type="hidden" name="old_img" id="old_img" value="<?php echo $row->upload_file ?>">
                                                         <?php } else { ?>
                                                         <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php } ?>
                                                         <input type="file" name="file" id="file_adhar" class="drop-zone__input <?php echo $required ?>" <?php echo $required ?> accept="image/*">
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                          <div class="col-lg-7 mb-2">
                                             <h4 class="my-3">Document Details/Verfication</h4>
                                             <div class="row mb-2">
                                                <div class="col-lg-4">
                                                   <div class="mb-4">
                                                      <input type="text" name="adhar_no" id="adhar_no" data-type="adhaar-number" placeholder="Aadhar * Number" maxLength="14" required class="form-control required" value="<?= set_value('adhar_no') ?>">
                                                   </div>
                                                </div>
                                                <div class="col-lg-4">
                                                   <div class="mb-4">
                                                      <input type="text" name="pan" id="pan" data-type="PAN-CARD" placeholder="PAN *" maxLength="10" required class="form-control required uppercase"value="<?= set_value('pan') ?>">
                                                   </div>
                                                </div>
                                                <div class="col-lg-4">
                                                   <div class="mb-4">
                                                      <input type="text" name="ssn" id="ssn" data-type="SSN" placeholder="Saviour Number *"  maxLength="20"  class="form-control required" required value="<?= set_value('ssn') ?>">
                                                   </div>
                                                </div>
                                                <div class="col-lg-4">
                                                   <div class="mt-2">
                                                      <span class="top">Upload Aadhar Card <b class="text-danger">*</b></span>
                                                      <div class="drop-zone  mt-2">
                                                         <?php
                                                            $required = "required";
                                                            if (isset($row->adhar_file) && (!empty($row->adhar_file))) {
                                                                $required = "";
                                                                $adhar_file = cloudinary_url($row->adhar_file);
                                                                ?>
                                                         <div class="drop-zone__thumb" data-label="<?php echo $adhar_file ?>" style="background-image:url('<?= $adhar_file ?>')"></div>
                                                         <input type="hidden" name="old_img_adhar" id="old_img_adhar" value="<?= set_value('old_img_adhar') ?>">
                                                         <?php } else { ?>
                                                         <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php } ?>
                                                         <input type="file" name="file_adhar" id="file_adhar" class="drop-zone__input <?php echo $required ?>" <?php echo $required ?> accept="image/*">
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="col-lg-4">
                                                   <div class="mt-2">
                                                      <span class="top">Upload Pan Card <b class="text-danger">*</b></span>
                                                      <div class="drop-zone mt-2">
                                                         <?php
                                                            $required = "required";
                                                            if (isset($row->pan_file) && (!empty($row->pan_file))) {
                                                                $pan_file = cloudinary_url($row->pan_file);
                                                                $required = "";
                                                                ?>
                                                         <div class="drop-zone__thumb" data-label="<?php echo $pan_file ?>" style="background-image:url('<?= $pan_file ?>')"></div>
                                                         <input type="hidden" name="old_img_pan" id="old_img_pan" value="<?= set_value('old_img_pan') ?>">
                                                         <?php } else { ?>
                                                         <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php } ?>
                                                         <input type="file" name="file_pan" id="file_pan" class="drop-zone__input <?php echo $required ?>" <?php echo $required ?> accept="image/*">
                                                      </div>
                                                   </div>
                                                </div>
                                                <div class="col-lg-4">
                                                   <div class="mt-2">
                                                      <span class="top">Upload Saviour Card <b class="text-danger">*</b></span>
                                                      <div class="drop-zone  mt-2">
                                                         <?php
                                                            $required = "required";
                                                            if (isset($row->ssn_file) && (!empty($row->ssn_file))) {
                                                                $ssn_file = cloudinary_url($row->ssn_file);
                                                                $required = "";
                                                                ?>
                                                         <div class="drop-zone__thumb" data-label="<?php echo $ssn_file ?>" style="background-image:url('<?= $ssn_file ?>')"></div>
                                                         <input type="hidden" name="old_img_ssn" id="old_img_ssn" value="<?= set_value('old_img_ssn') ?>">
                                                         <?php } else { ?>
                                                         <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php } ?>
                                                         <input type="file" name="file_ssn" id="file_ssn" class="drop-zone__input <?php echo $required ?>" <?php echo $required ?>   accept="image/*">
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <h4 class="my-3">Company Details</h4>
                                             <div class="row">
                                                <div class="col-lg-4">
                                                   <div class="mb-4">
                                                      <input id="company"  name="company" value="<?= set_value('company') ?>" placeholder="Company Name"  type="text" class="form-control ">
                                                   </div>
                                                </div>
                                                <div class="col-lg-4">
                                                   <div class="mb-4">
                                                      <input id="operating_from" placeholder="Operation From"  name="operating_from" value="<?= set_value('operating_from') ?>"  type="text" class="form-control date ">
                                                   </div>
                                                </div>
                                                <div class="col-lg-4">
                                                   <div class="form-group">
                                                      <div class="drop-zone  mt-2">
                                                         <?php
                                                            if (isset($row->logo_file) && (!empty($row->logo_file))) {
                                                                $logo_file = cloudinary_url($row->logo_file);
                                                            
                                                                ?>
                                                         <div class="drop-zone__thumb" data-label="<?php echo $logo_file ?>" style="background-image:url('<?= $logo_file ?>')"></div>
                                                         <input type="hidden" name="old_img_logo" id="old_img_logo"value="<?= set_value('old_img_logo') ?>">
                                                         <?php } else { ?>
                                                         <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php } ?>
                                                         <input type="file" name="company_logo" id="company_logo" class="drop-zone__input "  accept="image/*">                   
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="text-center">
                                          <button type="submit" class="btn">Submit</button>
                                       </div>
                                 </form>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- right side content -->
               </div>
         </div>
      </div>
   </section>
   <section id="agent_section">
      <div class="container">
      <h2 class="top-heading text-center">Verified Advocates in Madhya Pradesh (MP)</h2>
      <div class="row light-border">
         <div class="col-lg-12">
            <div class="row">
                <?php if (!empty($advocate_data)) {
                  $rowperpage = 3;
                  $i = 0;
                  foreach ($advocate_data as $value) {
                        if ($i == 3) {
                           break;
                        }
                        $i++;
                        $allcount = COUNT($advocate_data);
                        $city = 'all'; ?>
               <div class="col-lg-6 col-12 order-lg-0 order-1 post" >
                  <div id="changecode">
                     <div class="shadow" id="post_<?= $i ?>">
                        <div class="top-content">
                           <div class="img-box">
                              <img src=<?= base_url() . "allimgs/legalServices/members/" . $value->logo_file ?> class="img-fluid" alt="" height="80" width="80">
                           </div>
                           <div class="ms-3 company-info">
                              <h3 class="title"><?php if (!empty($value->company)) {
                                 echo $value->company;
                                 } else {
                                 echo $value->name;
                                 } ?></h3>
                           </div>
                        </div>
                        <div class="middle-content">
                           <img src="<?= base_url('assets/images/seal2.png') ?>">
                           <span class="agent-type
                              ">PROCLEE<br>VERIFIED</span>
                           <div class="keys">
                              <ul class="list-items">
                                 <?php //if(!empty($value->adhar_no)){ ?>
                                 <!--<li><i class="fa-solid fa-check"></i>Adhar Verified</li>-->
                                 <?php //}else{ ?>
                                 <!--<li><i class="fa-solid fa-xmark"></i>Adhar Verified</li>-->
                                 <?php //}?>
                                 <?php //if(!empty($value->pan)){ ?>
                                 <!--<li><i class="fa-solid fa-check"></i>Pan Verified</li>-->
                                 <?php //}else{ ?>
                                 <!--<li><i class="fa-solid fa-xmark"></i>Pan Verified</li>-->
                                 <?php //}?>
                                 <?php if (!empty($value->ssn)) { ?>
                                 <li><i class="fa-solid fa-check"></i>Sanad Verified</li>
                                 <?php } else { ?>
                                 <li><i class="fa-solid fa-xmark"></i>Sanad Verified</li>
                                 <?php } ?>
                                 <?php if (!empty($value->govt_approved)) { ?>
                                 <li><i class="fa-solid fa-check"></i>Bar Council Of Madhya Pradesh</li>
                                 <?php } else { ?>
                                 <li><i class="fa-solid fa-xmark"></i>Bar Council Of Madhya Pradesh</li>
                                 <?php } ?>
                              </ul>
                           </div>
                           <div class="forgetdetail">
                              <a href="#" data-bs-toggle="modal" data-bs-target="#mymodal_advocate" onclick="$('#categoryid').val('<?= $value->m_id ?>'),$('#advocatecity').val('<?= $value->city ?>'),$('#advocatecomanyname').val('<?= $value->company ?>'),$('#categoryname').val('<?= $value->name ?>'),$('#enquiry_for').val('advocate')" class="btn h-100 w-100"></a>
                           </div>
                        </div>
                        <div class="bottom-content">
                           <div class="common-content">
                              <div class="col col-lg-3 common-title">Advocate Name :</div>
                              <div class="col-8 common-desc"><?= $value->name ?></div>
                           </div>
                           <div class="common-content">
                              <div class="col col-lg-3 common-title">Advocate Mob :</div>
                              <?php
                                 $number = $value->cno;
                                 $num = str_pad(substr($number, -4), strlen($number), '*', STR_PAD_LEFT);
                                 $email = $value->email_id;
                                 $email = str_pad(substr($email, -10), strlen($email), '*', STR_PAD_LEFT); ?>
                              <?php if ($this->session->userdata('catid') == $value->m_id) { ?>
                              <div class="col-8 common-desc"><?= $value->cno ?></div>
                              <?php } else { ?>
                              <div class="col-8 common-desc"><?= $num ?></div>
                              <?php } ?>
                           </div>
                           <div class="common-content">
                              <div class="col col-lg-3 common-title">Email :</div>
                              <?php if ($this->session->userdata('catid') == $value->m_id) { ?>
                              <div class="col-9 common-desc"><?= $value->email_id ?></div>
                              <?php } else { ?>
                              <div class="col-9 common-desc"><?= $email ?></div>
                              <?php } ?>
                           </div>
                           <div class="common-content">
                              <div class="col col-lg-3 common-title">Advocate Company :</div>
                              <div class="col-8 common-desc"><?= $value->company ?></div>
                           </div>
                           <div class="common-content">
                              <div class="col col-lg-3 common-title">Address :</div>
                              <div class="col-8 common-desc"><?= $value->address ?></div>
                           </div>
                           <div class="common-content">
                              <div class="col col-lg-3 common-title">City :</div>
                              <?php if (!empty($value->city) && !empty($value->state_id)) {
                                 $cityname = getablerow('tbl_city', array('st_id' => $value->state_id, 'cid' => $value->city, 'delete_status' => 2)); ?>
                              <div class="col-8 common-desc"><?= $cityname->name ?></div>
                              <?php } ?>
                           </div>
                           <div class="common-content">
                              <div class="col col-lg-3 common-title">State :</div>
                              <?php if (!empty($value->state_id)) {
                                 $statename = getablerow('tbl_state', array('st_id' => $value->state_id, 'delete_status' => 2)); ?>
                              <div class="col-8 common-desc"><?= $statename->st_name ?></div>
                              <?php } ?>
                           </div>
                           <div class="common-content">
                              <div class="col col-lg-3 common-title">Operating Since :</div>
                              <div class="col-8 common-desc"><?= $value->operating_from ?></div>
                           </div>
                        </div>
                        <div class="col-12">
                           <div class="buttons">

                           <?php 
                              if($this->session->userdata('userLoginID'))  {      
                              ?>
  
                              <a class="contact" href="#" data-bs-toggle="modal" data-bs-target="#mymodal_advocate" onclick="$('#categoryid').val('<?= $value->m_id ?>'),$('#advocatecity').val('<?= $value->city ?>'),$('#advocatecomanyname').val('<?= $value->company ?>'),$('#categoryname').val('<?= $value->name ?>'),$('#enquiry_for').val('contact_proclee_from_legal_advocat')">Contact Proclee</a>

                              <a class="phone" href="#" data-bs-toggle="modal" data-bs-target="#mymodal_advocate" onclick="$('#categoryid').val('<?= $value->m_id ?>'),$('#advocatecity').val('<?= $value->city ?>'),$('#advocatecomanyname').val('<?= $value->company ?>'),$('#categoryname').val('<?= $value->name ?>'),$('#enquiry_for').val('advocate')">Contact Advocate</a>
  
                              <?php }      
                                      
                              else { ?>
                                 <a class="contact" href="<?= base_url('user-login') ?>" >Contact Proclee</a>

                                 <a class="contact" href="<?= base_url('user-login') ?>" >Contact Advocate</a>
                              <?php }
                              ?>

                              

                           </div>
                        </div>
                     </div>
                  </div>

                
               </div>

            <?php }
            ?>

              <br>
                  <div class="col-12 pt-3" style="text-align:center">
                     <h3 class="load-more btn" style="background: #0a475f;color: #eef2f4;text-align: center;border-radius: 10px;">Load More</h3>
                     <input type="hidden" id="row" value="0">
                     <input type="hidden" id="all" value="<?php echo $allcount; ?>">
                     <input type="hidden" id="city_id" value="<?php echo $city; ?>">
                  </div>
               <?php
             }?>
            </div>
         </div>
      </div>
   </section>
   <div class="propertymodel modal fade text-center" id="mymodal_advocate">
      <div class="modal-dialog modal-dialog-centered modal-lg">
         <div class="modal-content">
            <div class="modal-body p-0 py-4">
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               <div class="container">
                  <form id="my_advocate" method="post">
                     <?= csrftoken() ?>
                     <div class="row">
                        <div class="col-lg-4 d-flex flex-column justify-content-center border-end">
                           <a href="<?= base_url() ?>">
                           <img class="img-fluid" src="<?= base_url('assets/images/logo-proclee.png') ?>" style="width: 120px;"  >
                           </a>
                           <p class="mb-0">Kindly check basic enquiry detail to Contact Advocate .</p>
                        </div>
                        <div class="col-lg-8">
                           <div class="form">
                              <h3>Confirmation Form</h3>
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

                              
                              <input type="hidden" name="downloadno" value="downloadno">
                              <input type="hidden" id="enquiry_for" name="enquiry_for" value="">
                              <input type="hidden" name="categoryname" id="categoryname" value="">
                              <input type="hidden" name="advocatecomanyname" id="advocatecomanyname" value="">
                              <input type="hidden" name="advocatecity" id="advocatecity" value="">
                              <input type="hidden" name="categoryid" id="categoryid" value="">
                              <div class="form-group mb-3">
                                 <label for="name"><i class="fas fa-user"></i></label>
                                 <input readonly type="text" name="name" id="name" class="form-control" placeholder="Name*" value="<?php echo $this->session->userdata('userLoginName') ?>" required >
                              </div>
                              <div class="form-group mb-3">
                                 <label for="mobile"><i class="fas fa-phone"></i></label>
                                 <input readonly type="text" name="mobile" id="mobile" class="form-control" placeholder="Mobile*" value="<?php echo $this->session->userdata('userLoginPhone') ?>" required>
                              </div>
                              <div class="form-group mb-3">
                                 <label for="email"><i class="fas fa-envelope"></i></label>     
                                 <input readonly type="email" value="<?php echo $this->session->userdata('userLoginEmail') ?>" name="email" id="email" class="form-control" placeholder="Email">
                              </div>
                              <div class="form-group mb-3">
                                 <label for="location"><i class="fa-map-marker-alt fas"></i></label>
                                 <input readonly type="text" name="location" id="location" class="form-control" placeholder="City*" value="<?php echo $this->session->userdata('userLoginCity') ?>" required>
                              </div>
                              <button type="submit" class="btn btn-waiting">Confirm</button> 
                           </div>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- form section -->
   <?php $this->load->view('front/footer'); ?>
   <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
   <script type="text/javascript">
      $(document).ready(function() {
          $('.select').select2();
           $('#city').select2();
           
      $('#my_advocate').on('submit', function (e) {
         e.preventDefault();
         $.ajax({
               url:'<?= base_url('advocate_form') ?>',
               type:'get',
               data: $('#my_advocate').serialize(),
               processData: false,
               contentType: false,
               beforeSend:function(){  
                     $('.btn-waiting').attr('disabled', true);
                     $('.btn-waiting').html('<i class="fa fa-spinner fa-spin"></i> Please wait...');
                  },
               success: function(response) {
                     var rep = JSON.parse(response);
                     if(rep.status=='success'){
                        $('.btn-close').click();
                        $(".shadow").load(window.location.href + " .shadow" );
                        $("#my_advocate").load(window.location.href + " #my_advocate" );
         
                     }
               },
            });
         });
      });
      
      
       function selectcity(id){
                $.ajax({
                  url: "<?= base_url('welcome/city') ?>",
                  type: "get",
                  data: {state_id:id},
                  success: function(data){
                     
                    $('#city').html(data);
                  }
            });
        }
      
      function selectcategary(value, name){
      
          $.ajax({
              url:"<?= base_url('Welcome/searchadvocate') ?>",
              type:"get",
              data:{
                  value:value,
                  name:name
              },
              success: function(data){
              
                 //$('#changecode').html(data);
             }
         });
      }
      
      
      function advocate(value){
          $.ajax({
              url:"<?= base_url('Welcome/searchadvocatename') ?>",
              type:"get",
              data:{ value:value},
              success: function(data){
                 $('#changecode').html(data);
             }
         });
      }
      
      $(document).ready(function(){
      $("#advocate_name").keypress(function(e) {
      if(e.which == 13) {
          var name= $("#advocate_name").val();
          advocate(name);
      }
      })
      
      });
      
      $('.propertymodel').on('shown.bs.modal', function () {
        $(".modal-backdrop").hide();
      });
      
      
      selectcity($('#state_id').val());
      
      $(document).ready(function(){
      
      // Load more data
      $('.load-more').click(function(){
      var row = Number($('#row').val());
      var allcount = Number($('#all').val());
      //alert(allcount);
      var rowperpage = 3;
      row = row + rowperpage;
      
      if(row <= allcount){
          $("#row").val(row);
      
          $.ajax({
              url: '<?= base_url('get_more') ?>',
              type: 'GET',
              data: {row:row},
              beforeSend:function(){
                  $(".load-more").text("Loading...");
              },
              success: function(response){
      
                  // Setting little delay while displaying new content
                  setTimeout(function() {
                      // appending posts after last post with class="post"
                      $(".post:last").after(response).show().fadeIn("slow");
      
                      var rowno = row + rowperpage;
      
                      // checking row value is greater than allcount or not
                      if(rowno > allcount){
      
                          // Change the text and background
                           $('.load-more').text("Hide");
                          // $('.load-more').css("background","darkorchid");
                          // $('.load-more').css("text-align","center");
                          // $('.load-more').css("color","white");
                      }else{
                          $(".load-more").text("Load more");
                      }
                  }, 2000);
      
              }
          });
      }else{
          $('.load-more').text("Loading...");
      
          // Setting little delay while removing contents
          setTimeout(function() {
      
              // When row is greater than allcount then remove all class='post' element after 3 element
              $('.post:nth-child(3)').nextAll('.post').remove();
      
              // Reset the value of row
              $("#row").val(0);
      
              // Change the text and background
              $('.load-more').text("Load more");
              // $('.load-more').css("background","#15a9ce");
              
          }, 2000);
      
      
      }
      
      });
      
      });
      function isNumber(evt) {
      evt = (evt) ? evt : window.event;
      var charCode = (evt.which) ? evt.which : evt.keyCode;
      if (charCode > 31 && (charCode < 48 || charCode > 57)) {
          return false;
      }
      return true;
      }
   </script>