<?php $this->load->view('front/header'); ?>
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
            <h2>Verify OTP </h2>
            <div id="main">
              <div class="content">
                <ul class="breadcrumb comman">
                  <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                  <li><a href="<?= current_url() ?>">Verify OTP</a></li>
              </ul>
          </div>
      </div>
  </div>
</section>
<section class="contact">
	<div class="container">
		<div class="row">
			<div class="col-lg-4 offset-md-4">
				<!-- <div class="heading">
					<h2>Let's Find To Contact Us</h2>
				</div> -->
				
				<?php if($this->session->flashdata('msg')!="") { ?>  
					<?php echo $this->session->flashdata('msg');?>
				<?php } ?>
				<form action="<?php current_url();?>" method="post">
				    <?= csrftoken() ?>
					<div class="row">

					<div class="col-lg-12">
							<div class="form-group mb-2">
							  <input class="form-control" type="text" name="email_code_verify" required="" value="<?php echo $this->session->userdata('email_code_f') ?>" readonly>
							
							</div>
						</div>

						<div class="col-lg-12">
							<div class="form-group mb-2">
							  <input class="form-control" type="text" name="phone_code_verify" required="" value="<?php echo $this->session->userdata('phone_code_f') ?>" readonly>
							
							</div>
						</div>
					</div>
                    <div class="row">
						<div class="col-lg-12">
							<div class="form-group mb-2">
							  <input class="form-control" type="number" name="otp_code_verify" placeholder="Enter 4 digit OTP received in mobile" required="" value="">
							  
							</div>
						</div>
					</div>
					
					<div class="row">
						<div class="col-lg-12">
							<div class="form-group mb-2 text-center">
							  <button class="btn" type="submit">Submit OTP</button>
							</div>
						</div>
					</div>
				</form>
			</div>
			
		</div>
	</div>
</section>
<!--<section>-->
<!--	<div class="container">-->
<!--		<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d234700.85820748063!2d77.26580556290222!3d23.19934769320925!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x397c428f8fd68fbd%3A0x2155716d572d4f8!2sBhopal%2C%20Madhya%20Pradesh!5e0!3m2!1sen!2sin!4v1651229543382!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>-->
<!--	</div>-->
<!--</section>-->
<?php $this->load->view('front/footer'); ?>