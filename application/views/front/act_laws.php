<?php $this->load->view('front/header'); ?>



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
<section class="legal_section paddingtop-0" id="singleservice">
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
                </div>
            </div>

            </div> 
            <!-- </div> -->

    </div>
</section>

<section class="services_section">
    <div class="container">
            <div class="row mt-lg-3 mt-0">
                <div class="col-12 ">
                    <!-- <h3 id="service">SERVICES</h3> -->
                </div>
                <div class="col-lg-8 col-12 order-lg-0 order-1 mt-lg-0 mt-5">
                    <div class="bar" id="barid">
                        <?php $i=0; if (!empty($service_data)) {
                            foreach($service_data as $value){ ?>
                            <div class="<?php if($i%2==0){echo "odd"; }else { echo "even"; } ?> d-flex">
    <p><i class="fas fa-hand-point-right"></i>
        <a href="<?= base_url('property/').base64_encode($value->d_id) ?>" 
           onclick="logActLawClick(<?= $value->d_id ?>, '<?= addslashes($value->title) ?>')"><?= $value->title ?></a></p>
</div>
                        <?php $i++; } } ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="right-side">
                        <h2 class="title"><?= $catbio->title ?></h2>
                        <p class="description"><?= $catbio->caption ?></p>
                        <input class="form-control"  onkeyup="selectcategary(this.value)" type="text" name="" id="" placeholder="Search here..">
                        <div class="absolute"><i class="fa-solid fa-magnifying-glass"></i></div>
                    </div>
                </div>
            </div>
    </div>
</section>
<?php $this->load->view('front/footer'); ?>
<script type="text/javascript">
    function selectcategary(value){
        $.ajax({
            url:"<?= base_url('Welcome/searchcategory') ?>",
            type:"get",
            data:{value:value ,sid:1},
            success: function(data){
             $('#barid').html(data);
            }
        });
    }
    function logActLawClick(d_id, title) {
    $.ajax({
        url: "<?= base_url('Welcome/log_act_law_click') ?>",
        type: "POST",
        data: {
            d_id: d_id,
            title: title
        },
        success: function(response) {
            console.log("Act/Law click logged successfully");
        },
        error: function(xhr, status, error) {
            console.error("Error logging Act/Law click: " + error);
        }
    });
}
</script>
