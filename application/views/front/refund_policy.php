<?php $this->load->view('front/header'); ?>
<style>
section.informativ p {
    margin-bottom: 0px;
}
@media(max-width:992px){
    section.informativ {
    padding: 30px 0px;
}

}
</style>
<section class="banner_section">
        <div class="container">
            <h2>Refund Policy</h2>
            <div id="main">
              <div class="content">
                <ul class="breadcrumb comman">
                  <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                  <li><a href="<?= current_url() ?>">Refund Policy</a></li>
              </ul>
          </div>
      </div>
  </div>
</section>
<section class="informativ">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
               <?= $refund_policy[0]->refund_policy ?>
			</div>
		</div>
	</div>
</section>
<?php $this->load->view('front/footer'); ?>