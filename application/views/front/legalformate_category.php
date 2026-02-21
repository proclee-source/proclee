<?php $this->load->view('front/header'); ?>
<section class="banner_section">
    <div class="container">
     <h2><?= $aboutdetail->title ?></h2>
     <div id="main">
      <div class="content">
        <ul class="breadcrumb comman">
          <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
          <li><a href="<?= base_url('legal') ?>">Legal</a></li>
          <li><a href="<?= base_url('legal/legalformat') ?>">Legal Formats</a></li>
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
                          foreach($usp_data as $value){ ?>
                            <div class="col-12">
                                    <div class="icon-text">
                                        <div class="icon-box">
                                        <img src=<?=base_url()."allimgs/legalServices/services/".$value->img ?> class="img-fluid" alt="<?=$value->title?>" height="40" width="40">
                                        </div> 
                                        <div class="text">
                                            <h4><?= $value->title ?></h4>
                                            <p><?= $value->description ?></p>
                                        </div>
                                    </div>
                            </div>  
                        <?php } } ?> 
                </div>
                </div>
                
                <div class="col-lg-5">
                    <div class="innerslide">
                     <ul id="lightSlider">
                        <?php  if (!empty($testimonial)) { 
                            foreach($testimonial as $testi){ ?>
                         <li>
                            <div class="wrapper">
                                <div class="img-box">
                                <img src=<?=base_url()."allimgs/legalServices/testimonial/".$testi->img ?> class="img-fluid" alt="<?=$testi->title?>" height="80" width="80">
                                </div>
                                <h5><?= $testi->title ?></h5>
                                <div class="content">
                                    <p><?= $testi->description ?></p>
                                </div>
                            </div>
                        </li>
                        <?php } } ?>
                    </ul>
                <div>
            </div>

            </div> 
            <!-- </div> -->

    </div>
</section>
<section class="services" style="padding-top:60px">
    <div class="container">
    <div class="row">
        
        <div class="col-lg-7 col-12 order-lg-0 order-1">
    <div class="bar" id="barid">
        <?php $i=0; if (!empty($service_data)) {
            foreach($service_data as $value){ ?>
            <div class="<?php if($i%2==0){echo "odd"; }else { echo "even"; } ?> d-flex">
                <p><i class="fas fa-hand-point-right"></i>
                    <a href="javascript:void(0)" class="button" data-bs-toggle="modal" data-bs-target="#mymodal<?= $value->d_id ?>" 
                       onclick="logActLawClick(<?= $value->d_id ?>, '<?= addslashes($value->title) ?>')"><?= $value->title ?></a>
                </p>
            </div>
            <!-- Modal code remains unchanged -->
            <div class="propertymodel modal fade text-center" id="mymodal<?= $value->d_id ?>">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-body py-4">
                            <div class="">
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                <form action="<?= base_url('download_cat') ?>" method="post">
                                    <?= csrftoken() ?>
                                    <div class="row">
                                        <div class="col-lg-4 d-flex flex-column justify-content-center border-end">
                                            <a href="<?= base_url() ?>">
                                                <img class="img-fluid" src="<?= base_url('assets/images/logo-proclee.png') ?>" style="width: 120px;" >
                                            </a>
                                            <p class="mb-0">Kindly fill up basic enquiry detail to download the file.</p>
                                        </div>
                                        <div class="col-lg-8">
                                            <div class="form">
                                                <h3>Contact Form</h3>
                                                <?php if ($this->session->flashdata('error')){ ?>
                                                <div class="text-danger">
                                                    <?= $this->session->flashdata('error'); ?>
                                                </div>
                                                <?php } ?>
                                                <?php if ($this->session->flashdata('success')){ ?>
                                                <div class="text-primary">
                                                    <?= $this->session->flashdata('success'); ?>
                                                </div>
                                                <?php } ?>
                                                <input type="hidden" name="downloadno" value="">
                                                <input type="hidden" name="ct_id" value="<?= $value->ct_id ?>">
                                                <input type="hidden" name="cat_id" value="<?= $value->d_id ?>">
                                                <input type="hidden" name="folder" value="manage_category">
                                                <input type="hidden" id="enquiry_for" name="enquiry_for" value="legal_formate">
                                                <input type="hidden" name="categoryname" id="cat<?= $value->d_id ?>" required value="<?= $value->title ?>">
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
                                            <button type="submit" class="btn">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php $i++; } } ?>
    </div>
</div>        
                <div class="col-lg-5 mb-lg-0 mb-4">
                    <div class="right-side">
                        <h2 class="title">Search Legal Formats Here</h2>
                        <p class="description"></p>
                        <input class="form-control"  onkeyup="selectcategary(this.value)" type="text" name="" id="" placeholder="Search here..">
                        <div class="absolute"><i class="fa-solid fa-magnifying-glass"></i></div>
                    </div>
                </div>
        
               
        
        <!-- form section -->
        
    </div>
    </div>
</section>
<?php $this->load->view('front/footer'); ?>
<script type="text/javascript">
    <?php if($this->session->flashdata('error') || $this->session->flashdata('success')){ ?>
        var myModal = new bootstrap.Modal(document.getElementById('mymodal<?= $value->d_id ?>'), {
        keyboard: false
        });
        myModal.show()
    <?php } ?>

 $('.propertymodel').on('shown.bs.modal', function () {
      $(".modal-backdrop").hide();
   });
   
    function selectcategary(value){
        $.ajax({
            url:"<?= base_url('Welcome/searchlegalformatcat') ?>",
            type:"get",
            data:{value:value},
            success: function(data){
             $('#barid').html(data);
            }
        });
    }
</script>

<script type="text/javascript">
    <?php if($this->session->flashdata('error') || $this->session->flashdata('success')){ ?>
        var myModal = new bootstrap.Modal(document.getElementById('mymodal<?= $value->d_id ?>'), {
            keyboard: false
        });
        myModal.show();
    <?php } ?>

    $('.propertymodel').on('shown.bs.modal', function () {
        $(".modal-backdrop").hide();
    });

    function logActLawClick(d_id, title) {
        $.ajax({
            url: "<?= base_url('Welcome/log_act_law_click') ?>",
            type: "POST",
            data: {
                d_id: d_id,
                title: title,
                <?= $this->security->get_csrf_token_name() ?>: '<?= $this->security->get_csrf_hash() ?>'
            },
            success: function(response) {
                console.log("Act/Law click logged successfully");
            },
            error: function(xhr, status, error) {
                console.error("Error logging Act/Law click: " + error);
            }
        });
    }

    function selectcategary(value) {
        $.ajax({
            url: "<?= base_url('Welcome/searchlegalformatcat') ?>",
            type: "get",
            data: {value: value},
            success: function(data) {
                $('#barid').html(data);
            }
        });
    }
</script>