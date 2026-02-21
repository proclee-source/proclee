<?php $this->load->view('front/header'); ?>
<section class="banner_section">
        <div class="container">
            <h2>Terms & Condition</h2>
            <div id="main">
              <div class="content">
                <ul class="breadcrumb comman">
                  <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                  <li><a href="<?= current_url() ?>">Terms & Condition</a></li>
              </ul>
          </div>
      </div>
  </div>
</section>
<section class="informativ">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
              <?= $term_data[0]->termscondition ?>
			</div>
		</div>
	</div>
</section>
<?php $this->load->view('front/footer'); ?>