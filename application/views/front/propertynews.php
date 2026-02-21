<?php $this->load->view('front/header'); ?>

<section class="banner_section">
        <div class="container">
            <h2>Property News</h2>
            <div id="main">
              <div class="content">
                <ul class="breadcrumb comman">
                  <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                  <li><a href="<?= base_url("all-property-news") ?>">Property News</a></li>
				  <li><a href="<?= current_url() ?>"><?= $cname->name ?></a></li>
              </ul>
          </div>
      </div>
  </div>
</section>
<section class="full_blogs">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div class="row">
					<?php $i=1; 
					$news = array_reverse($news);
					foreach ($news as  $value) { 
					 ?>
					<div class="col-lg-4 mb-2">
						<div class="blog-2-2-post">
							<div class="blog-left-image">
							<a target="_blank" href="<?=base_url()."allimgs/home_images/propertynews/".$value->pn_img ?>">
									<img style="width:100%" height='500' src="<?=base_url()."allimgs/home_images/propertynews/".$value->pn_img ?>" class="card-img-top" alt="<?=$value->title?>">
								</a>
							</div>
							<?php  $n = getablerow("tbl_newspaper", array("news_id" => $value->news_id)); ?>

							<h6 class="" style="margin-top: 10px;">Name of Newspaper: <strong><?php echo $n->name ?></strong></h6>
							
							<h2 style="text-overflow: ellipsis; display: -webkit-box;-webkit-box-orient: vertical;-webkit-line-clamp: 2;overflow: hidden;"><a target="_blank" href="<?=base_url()."allimgs/home_images/propertynews/".$value->pn_img ?>" data-toggle="tooltip" data-placement="top" title="<?= $value->title ?>"><?= $value->title ?></a></h2>
							<p class="date-published">Published Date: <strong><?= date('d-m-Y',strtotime($value->date)) ?></strong></p>
							
						</div>
					</div>
					<?php $i++;} ?>
					</div>
				</div>
				
			</div>
		</div>
</section>
<?php $this->load->view('front/footer'); ?>