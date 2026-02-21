<?php $this->load->view('front/header'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
<section class="search_notice" id="">
  <div class="container">
       <div class="row">
            <div class="col-lg-12">
              <div class="heading">
                  <h2>Search Certificate</h2>
                </div>
              <form class="formsection m-auto" action="<?= current_url() ?>" method="post">
                <?= csrftoken() ?>
                   <div class="row">
                      <div class="col-lg-6">
                          <div class="form-group mb-3">
                               <input type="text" class="form-control" name="plot_no" id="plot_no" placeholder="Plot no.">
                          </div>
                      </div>
                       <div class="col-lg-6">
                          <div class="form-group mb-3">
                            <input type="text" class="form-control" name="khasra_no" id="khasra_no" placeholder="Khasra no.">
                          </div>
                      </div>
                      <div class="col-lg-6">
                          <div class="form-group mb-3">
                            <input  type="text" class="form-control" name="name" id="name" placeholder="name">
                          </div>
                      </div>
                     
                      <div class="col-lg-6">
                          <div class="form-group mb-3">
                               <input type="text" class="form-control" placeholder="Colony Name" name="colony_name"> 
                          </div>
                      </div>
                      <div class="col-lg-6">
                          <div class="form-group mb-3">
                               <input type="text" class="form-control" placeholder="Address" name="address"> 
                          </div>
                      </div>
                      <div class="col-lg-6">
                          <div class="form-group mb-3">
                               <input type="text" class="form-control" placeholder="Tehsil" name="tehsil"> 
                          </div>
                      </div>
                      <div class="col-lg-12">
                          <div class="form-group mb-3">
                               <input type="text" class="form-control" placeholder="District" name="district"> 
                          </div>
                      </div>
                      <div class="col-lg-12 d-flex">
                        <p><strong>Search By:</strong></p>
                          <div class="ms-3 form-group mb-3">
                            <span class="">
                              <input type="radio" name="word" checked id="match_word_any" value="anyword"> Matches on any word</span> 
                          </div>
                          <!-- <div class="ms-3 form-group mb-3">
                            <span class="">
                              <input type="radio"  name="word" id="match_word_any" value="exactword"> An exact phrase match</span> 
                          </div> -->
                      </div>
                      <div class="col-lg-12">
                        <button type="submit" class="btn">Search</button>
                      </div>
                  </div>
              </form>
              <?php 
              if(isset($selected_plot) && $selected_plot!=''){
                $seleted_plot=$selected_plot;
              }else{
                $seleted_plot="";
              }
              ?>
              <?php if(isset($publicdata) || isset($rera) || isset($courtcase)){ ?>
                 <div class="row">
                         <div class="col-lg-12 d-flex">
                           <div class="noticeafter">
                                 <p><strong>Public Notice:</strong>
                                 <span><?php if(isset($publicdata) && !empty($publicdata)){ echo "yes"; }else{ echo "No"; } ?></span></p>
                                 <p><strong>Rera:</strong>
                                 <span><?php if(isset($rera) && !empty($rera)){ echo "yes"; }else{ echo "No"; } ?></span></p>
                                 <p><strong>Property Court:</strong>
                                 <span><?php if(isset($courtcase) && !empty($courtcase)){ echo "yes"; }else{ echo "No"; } ?></span></p>
                          </div>
                   </div>
                   </div>
               <?php } if(isset($publicdata) && !empty($publicdata)){ 
              foreach($publicdata as $value){ ?>
                   <div class="row">
                         <div class="col-lg-12 m-auto">
                           <div class="noticeafter">
                            <h4>Certificate</h4>
                            <?php 
                            if($seleted_plot!=''){
                              $seleted_plot=$seleted_plot;
                            }else{
                              $seleted_plot=$value->plot_no;
                            }
                            ?>
                                <p><strong>Plot No:</strong> <?= $seleted_plot ?><p>
                                <p><strong>Khasra No:</strong> <?= $value->khasra_no ?> </p>
                                <p><strong>Project: </strong><?= $value->name ?> </p>
                                <p><strong>Colony Name:</strong> <?= $value->colony_name ?>  </p>
                                <p><strong>Tehsil: </strong><?= $value->tehsil ?>  </p>
                                <p><strong>District:  </strong><?= $value->district ?> </p>
                          </div>
                   </div>
                   </div>
              <?php } } ?>
              <?php  if(isset($rera) && !empty($rera)){ 
              foreach($rera as $value){ ?>
                   <div class="row">
                         <div class="col-lg-12 m-auto">
                           <div class="noticeafter">
                                <p><strong>Plot No:</strong> <?= $value->plot_no ?><p>
                                <p><strong>Khasra No:</strong> <?= $value->khasra_no ?> </p>
                                <p><strong>Project: </strong><?= $value->name ?> </p>
                                <p><strong>Colony Name:</strong> <?= $value->colony_name ?>  </p>
                                <p><strong>Tehsil: </strong><?= $value->tehsil ?>  </p>
                                <p><strong>District:  </strong><?= $value->district ?> </p>
                          </div>
                   </div>
                   </div>
              <?php } } ?>
              <?php  if(isset($courtcase) && !empty($courtcase)){ 
              foreach($courtcase as $value){ ?>
                   <div class="row">
                         <div class="col-lg-12 m-auto">
                           <div class="noticeafter">
                                <p><strong>Plot No:</strong> <?= $value->plot_no ?><p>
                                <p><strong>Khasra No:</strong> <?= $value->khasra_no ?> </p>
                                <p><strong>Project: </strong><?= $value->name ?> </p>
                                <p><strong>Colony Name:</strong> <?= $value->colony_name ?>  </p>
                                <p><strong>Tehsil: </strong><?= $value->tehsil ?>  </p>
                                <p><strong>District:  </strong><?= $value->district ?> </p>
                          </div>
                   </div>
                   </div>
              <?php } } ?>
            </div>
      </div>
 </div>
</section>
<?php $this->load->view('front/footer'); ?>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.14.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script type="text/javascript">
  // $(document).ready(function() {
  //       $('#name').select2();
  // });
</script>