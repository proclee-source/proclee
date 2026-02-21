<?php $this->load->view('front/header'); ?>
<section class="banner_section">
        <div class="container">
            <h2>Privacy Policy</h2>
            <div id="main">
              <div class="content">
                <ul class="breadcrumb comman">
                  <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                  <li><a href="<?= current_url() ?>">Privacy Policy</a></li>
              </ul>
          </div>
      </div>
  </div>
</section>
<section class="informativ">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
              <?= $privacy_policy[0]->privacy_policy ?>
			</div>
		</div>
	</div>
</section>
<?php $this->load->view('front/footer'); ?>