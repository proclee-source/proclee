<?php $this->load->view('front/header'); ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php
$site_key ="6Le42F0sAAAAAGFdsVBxTBnMe8gXk7lGP4svaMq9";
$secret_key="6Le42F0sAAAAAAxmdD471J32xngQhICK0yQ-yVm8";
?>
<section class="banner_section">
        <div class="container">
            <h2>Contact Us</h2>
            <div id="main">
              <div class="content">
                <ul class="breadcrumb comman">
                  <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                  <li><a href="<?= current_url() ?>">Contact Us</a></li>
              </ul>
          </div>
      </div>
  </div>
</section>
<section class="contact">
	<div class="container">
		<div class="row">
			<div class="col-lg-8">
				<div class="heading">
					<h2>Let's Find To Contact Us</h2>
				</div>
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
				<form action="<?php current_url();?>" method="post">
				    <?= csrftoken() ?>
					<div class="row">
						<div class="col-lg-6">
							<div class="form-group mb-2">
								<input type="hidden" name="spam_key" value="" >
							  <input class="form-control" type="text" name="name" placeholder="Name*" required="" value="<?= isset($success_message)?'':set_value('name') ?>">
							  <?= form_error('name') ?>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="form-group mb-2">
							  <input class="form-control" type="email" name="email" placeholder="Email*" required="" value="<?= isset($success_message)?'':set_value('email') ?>">
							  <?= form_error('email') ?>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-6">
							<div class="form-group mb-2">
							  <input class="form-control" type="tel" name="phone" placeholder="Phone*" required="" value="<?= isset($success_message)?'':set_value('phone') ?>">
							  <?= form_error('phone') ?>
							</div>
						</div>
					
						<div class="col-lg-6">
							<div class="form-group mb-2">
							  <input class="form-control" type="text" name="subject" placeholder="Subject*" required="" value="<?= isset($success_message)?'':set_value('subject') ?>">
							  <?= form_error('subject') ?>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-lg-12">
							<div class="form-group mb-2">
							  <textarea class="form-control" type="text" name="message" placeholder="Message*" rows="6" required=""><?= isset($success_message)?'':set_value('message') ?></textarea>
							  <?= form_error('message') ?>
							</div>
						</div>
					</div>

					<!---google recaptcha---->
                    <div class="row">
						<div class="col-lg-12">
							<div class="form-group mb-2">
							   <div class="g-recaptcha" data-sitekey="<?= $site_key ?>" data-callback="recaptchaVerified"
     data-expired-callback="recaptchaExpired"></div>
							   <div id="recaptchaError" style="color:red; margin-top:8px; display:none;">
                                Please verify that you are not a robot.</div>
							</div>
						</div>
					</div>
				<!--  -->
					<div class="row">
						<div class="col-lg-12">
							<div class="form-group mb-2">
							  <button class="btn" type="submit">Submit</button>
							</div>
						</div>
					</div>
				</form>
			</div>
			<div class="col-lg-4 colum2">
				<div class="detail_blog">
				<div class="iconbox">
					<img style="height: 40px;  width: 40px;" src="<?= base_url('assets/images/call-small.png') ?>">
			    </div>
				<div  class="content ml-2">
				<h4>Call Us</h4>
					<p><a href="tel:<?= $infodetails[0]->contact ?>"><?= $infodetails[0]->contact ?></a></p>
				</div>
				</div>

				<div class="detail_blog">
				<div class="iconbox">
				    <img style="height: 40px;  width: 40px;" src="<?= base_url('assets/images/whatsapp-small.png') ?>"></div>
				<div class="content ml-2">
				    <h4> WhatsApp Us</h4>
				    <p><a href="https://api.whatsapp.com/send?phone=<?= $infodetails[0]->whatsapp_number ?>"><?= $infodetails[0]->whatsapp_number ?></a></p>
				</div>
				</div>

				<div class="detail_blog">
    				<div class="iconbox">
    				    <img style="height: 40px;  width: 40px;" src="<?= base_url('assets/images/email-small.png') ?>">
    				</div>
    				<div  class="content ml-2">
    				    <h4>Email Us</h4>
    				    <p><a href="mailto:<?= $infodetails[0]->email ?>"><?= $infodetails[0]->email ?></a></p>
    				</div>
				</div>
				
				<div class="detail_blog">
    				<div class="iconbox">
    				    <img style="height: 62px;  margin-left: 9px;" src="<?= base_url('assets/images/address.png') ?>"></div>
    				<div class="content ml-2">
    				    <h4 style="margin-left: 9px;">Address</h4>
    				    <p style="margin-left: 9px;"><a href="javascript:void(0)"><?= $infodetails[0]->addr ?></a></p>
    				</div>
				</div>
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
<script>
document.querySelector('form').addEventListener('submit', function (e) {
    var response = grecaptcha.getResponse();
    var errorDiv = document.getElementById('recaptchaError');

    if (response.length === 0) {
        e.preventDefault();
        errorDiv.style.display = 'block';
    }
});


function recaptchaVerified() {
    var errorDiv = document.getElementById('recaptchaError');
    if (errorDiv) {
        errorDiv.style.display = 'none';
    }
}

function recaptchaExpired() {
    var errorDiv = document.getElementById('recaptchaError');
    if (errorDiv) {
        errorDiv.style.display = 'block';
    }
}
</script>
