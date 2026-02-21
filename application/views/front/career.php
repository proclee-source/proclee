<?php $this->load->view('templates/header'); ?>

<section class="banner_section">
        <div class="container">
            <h2>Career</h2>
            <div id="main">
              <div class="content">
                <ul class="breadcrumb comman">
                  <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                  <li><a href="<?= current_url() ?>">Career</a></li>
              </ul>
          </div>
      </div>
  </div>
</section>

<section class="career">
	<div class="container">
		<div class="row">
			<div class="col-lg-6">
				<div class="content_box">
					<h2>Career</h2>
					<p><?= $career_data[0]->career ?></p>
				</div>
			</div>
			<div class="col-lg-6">
				<div class="distributor-form">
				<h2>Please Fill The form</h2>
			    <?php if (isset($success_message) && !empty($success_message)) { ?>
				<div class="success">
					 <h3><?= $success_message; ?> <i class="fa fa-smile"></i></h3>
				</div>
				<?php } ?>
				<?php if (isset($error_message) && !empty($error_message)) { ?>
				<div class="error">
					 <h3><?= $error_message; ?> <i class="fa fa-frown"></i></h3>
				</div>
				<?php } ?>
				<form action="<?= current_url() ?>" method="post">
					 <?= csrftoken() ?>
					<div class="row"> 
						<div class="col-md-6">
							<div class="form-group mb-3">
								<input type="text" class="form-control" placeholder="First Name*" name="fname" value="<?= isset($success_message)?'':set_value('fname') ?>" required="">
								<?= form_error('fname') ?>
							</div>
						</div>	
						<div class="col-md-6">
							<div class="form-group mb-3">
								<input type="text" class="form-control" placeholder="Last Name*" name="lname" value="<?= isset($success_message)?'':set_value('lname') ?>" required="">
								<?= form_error('lname') ?>
							</div>
						</div>	
						<div class="col-md-6">
							<div class="form-group mb-3">
								<input type="tel" maxlength="10" class="form-control" placeholder="Mobile No*" name="phone" value="<?= isset($success_message)?'':set_value('phone') ?>" required="" pattern="[6789][0-9]{9}">
								<?= form_error('phone') ?>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group mb-3">
								<input type="email" class="form-control" placeholder="Email" name="email" value="<?= isset($success_message)?'':set_value('email') ?>">
								<?= form_error('email') ?>
							</div>
						</div>
				        <div class="col-md-4">
							<div class="form-group mb-3">
								<input type="text" class="form-control" placeholder="City*" name="city" value="<?= isset($success_message)?'':set_value('city') ?>" required="">
								<?= form_error('city') ?>
							</div>
						</div>
				        <div class="col-md-4">								
							<div class="form-group mb-3">
								<input type="text" class="form-control" placeholder="State*" name="state" value="<?= isset($success_message)?'':set_value('state') ?>" required="">
								<?= form_error('state') ?>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group mb-3">
								<input type="text" class="form-control" placeholder="Pincode*" name="pincode" value="<?= isset($success_message)?'':set_value('pincode') ?>" required="">
								<?= form_error('pincode') ?>
							</div>
						</div>
						 <div class="col-md-12">
							<div class="form-group mb-3">
								<textarea required="" name="message" class="form-control" placeholder=" Message*" rows="3"><?= isset($success_message)?'':set_value('message') ?></textarea>
								<?= form_error('message') ?>
							</div>
						</div>
					  </div>
					<button type="submit" class="form-control btn  btn-custom-pink">Submit</button>
				</form>
				</div>
			</div>
		</div>
		<!--<div class="row mt-3">
            <embed src="<?= base_url('assets/images/Vendor%20Presentation_Oct21.pdf#zoom=80') ?>#toolbar=0&navpanes=0&scrollbar=0"
            width="100%" height="600" frameborder="0" />
             
		</div>-->
		<?php

if(!empty($banner)){
?>
<section class="dynamic_banner mt-4">
    <div class=" px-md-0">
        <?php
        if(count($banner)>1){
        ?>
        <div id="dynamic_banner" class="carousel slide" data-ride="carousel">
                <ol class="carousel-indicators">
                    <?php
                $i=0;
                foreach($banner as $val){
                ?>
                <li data-target="#dynamic_banner" data-slide-to="<?= $i ?>" class="<?php if($i==0){ echo 'active'; } ?>"></li>
                <?php
                $i++;
                    
                }
                ?>
                </ol>
            <div class="carousel-inner">
                <?php
                $i=0;
                foreach($banner as $val){
                ?>
                <div class="carousel-item <?php if($i==0){ echo 'active'; } ?>">
                    <?php
                    if(!empty($val->link)){
                        ?>
                        <a href="<?= $val->link ?>">
                        <?php
                    }
                    ?>
                    <?= cl_image_tag($val->slidepic, array("width"=>1440,"height"=>675,"crop" => "scale","class" => "img-fluid")) ?>
                    <!--<img src="<?= base_url('assets/images/').$val->slidepic?>" class="img-fluid">-->
                    <?php
                    if(!empty($val->link)){
                        ?>
                        </a>
                        <?php
                    }
                    ?>
                </div>
                <?php
                $i++;
                }
                ?>
            </div>
            <a class="carousel-control-prev" href="#dynamic_banner" role="button" data-slide="prev">
            <i class="fa fa-chevron-left"></i>
            <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#dynamic_banner" role="button" data-slide="next">
            <i class="fa fa-chevron-right"></i>
            <span class="sr-only">Next</span>
            </a>
        </div>
        <?php
        }else{
            foreach($banner as $val){
                ?>
                <?php
                    if(!empty($val->link)){
                        ?>
                        <a href="<?= $val->link ?>">
                        <?php
                    }
                    ?>
            <?php /*<?= //cl_image_tag($val->slidepic, array("class" => "img-fluid"))*/ ?>
            <img src="<?= base_url('assets/images/').$val->slidepic?>" class="img-fluid">
            <?php
                    if(!empty($val->link)){
                        ?>
                        </a>
                        <?php
                    }
                    ?>
            <?php
            }
        }
        ?>
    </div>
</section>
<?php
}
?>
	</div>
</section>


<?php $this->load->view('templates/footer'); ?>