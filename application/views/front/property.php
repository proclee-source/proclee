<?php $this->load->view('front/header'); ?>
<style type="text/css">
/*    section.property {*/
/*    padding-top: 60px;*/
/*}*/
.download_btn{
    color: #fff;
    background: #0a475f;
    box-shadow: 0 0px 13px rgb(70 74 85 / 8%);
    position: relative;
    border-radius: 10px;
    padding: 11px 20px;
    font-family: 'Poppins';
    width: 140px;
    margin: auto;
    margin-left: 0px;
    border-color:#0a475f;
}
.download_btn:hover{
    color:#fff!important;
}
.modal .show{
    opacity:0;
}
</style>

 <section class="banner_section">
    <div class="container">
         <h2><?= $singledata->title ?></h2>
     <div id="main">
      <div class="content">
        <ul class="breadcrumb comman">
          <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
          <li><a href="<?= base_url('legal') ?>">Legal</a></li>
          <li><a href="<?= base_url('legal/act-laws') ?>">Property Act and Bylaws</a></li>
             <li><a href="<?= base_url('property/' . url_title($singledata->title, '-', true)) ?>"><?= $singledata->title ?></a></li>
        </ul>
      </div>
      <div class="ml-auto mt-3" style="text-align:center;">
          <button onclick="$('.prop_form')[0].reset()" class="btn download_btn" data-bs-toggle="modal" data-bs-target="#mymodal<?= $singledata->d_id ?>">Download</button></div>
     </div>
    </div>
</section>
 <section class="property">
    <div class="container">
        <div class="row ">
            <div class="col-12 d-flex justify-content-between">
                
                <!-- <a href="<?php // cloudinary_url($singledata->img) ?>" download>fgf</a> -->

            </div>
            <div class="dis col-12">
                <p><?= $singledata->description ?></p>
            </div>
        </div>
    </div>
 </section>
 <section class="flipbook">
    <div class="container">
        <div class="sample-container flip-book-container" src="<?= base_url("uploads/$singledata->img") ?>">
        </div>
    </div>
 </section>





<!-- form section -->
<div class="propertymodel modal fade text-center" id="mymodal<?= $singledata->d_id ?>">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body py-4">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                <div class="container">
                    <form action="<?= base_url('download_form') ?>" method="post" class="prop_form">
                        <?= csrftoken() ?>
                         <div class="row">
                            <div class="col-lg-4 d-flex flex-column justify-content-center border-end">
                                <a href="<?= base_url() ?>">
                                    <img class="img-fluid" src="<?= base_url('assets/images/logo-proclee.png') ?>" style="width: 120px;"  >
                                </a>
                                <p class="mb-0">Kindly fill up basic enquiry detail to download the file.</p>
                            </div>
                            <div class="col-lg-8">
                                <div class="form">
                                    <h3>Contact Form</h3>
                                    <?php if ($this->session->flashdata('error')!=''){ ?>
                                        <div class="alert alert-danger">
                                             <?= $this->session->flashdata('error'); ?>
                                          </div>
                                    <?php  $this->session->unset_userdata('error'); } ?>

                                    <?php if ($this->session->flashdata('success')!=''){ ?>
                                          <div class="alert alert-success">
                                             <?= $this->session->flashdata('success'); ?>
                                         </div>
                                     <?php  $this->session->unset_userdata('success'); } ?>
                                    <input type="hidden" name="downloadno" value="">
                                     <input type="hidden" name="sid" value="<?= $singledata->sid ?>">
                                     <input type="hidden" name="cat_id" value="<?= $singledata->d_id ?>">
                                     <input type="hidden" name="categoryname" id="cat<?= $singledata->d_id ?>"  value="<?= $singledata->title ?>">
                                     <input type="hidden" id="enquiry_for" name="enquiry_for" value="acts_n_laws">
                                      
                                    <div class="form-group mb-3">
                                       <label for="name"><i class="fas fa-user"></i></label>
                                       <input type="text" name="name" id="name" class="form-control" placeholder="Name*" required >
                                    </div>
                                    <div class="form-group mb-3">
                                         <label for="mobile"><i class="fas fa-phone"></i></label>
                                         <input type="text" name="mobile" id="mobile" class="form-control" placeholder="Mobile*" required>
                                    </div>
                                    <div class="form-group mb-3">
                                         <label for="email"><i class="fas fa-envelope"></i></label>     
                                         <input type="email" name="email" id="email" class="form-control" placeholder="Email">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="location"><i class="fa-map-marker-alt fas"></i></label>
                                        <input type="text" name="location" id="location" class="form-control" placeholder="City*" required>
                                    </div>
                                </div>
                                <button type="submit" onclick="CloseModal('mymodal<?= $singledata->d_id ?>')" class="btn">Submit</button>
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
<!-- <script src="http://localhost/filpbook/jquery.min.js"></script> -->
<script src="<?= base_url('assets/js/three.min.js') ?>"></script>
<script src="<?= base_url('assets/js/pdf.min.js') ?>"></script>
<script src="<?= base_url('assets/js/3dflipbook.min.js') ?>"></script>
<script type="text/javascript">
    <?php if($this->session->flashdata('error') || $this->session->flashdata('success')){ ?>
        var myModal = new bootstrap.Modal(document.getElementById('mymodal<?= $singledata->d_id ?>'), {
        keyboard: false
        });
        myModal.show()
    <?php } ?>

 $('.propertymodel').on('shown.bs.modal', function () {
      $(".modal-backdrop").hide();
   });
   function CloseModal(id){
       $("#"+id).modal('toggle');
        redirect(current_url());
    //   $(".prop_form")[0].reset();
      
   }
</script>