<?php $this->load->view('templates/header'); ?>
<section class="banner_section">
        <div class="container">
            <h2>FAQ's</h2>
            <div id="main">
              <div class="content">
                <ul class="breadcrumb comman">
                  <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                  <li><a href="<?= current_url() ?>">Faq's</a></li>
              </ul>
          </div>
      </div>
  </div>
</section>
<section id="singlefaq_Section">
  <div class="container">
      <div class="row">
            <div class="col-lg-10 col-md-12 d-flex flex-column justify-content-center contextfaq"  id="accordion">
            	<?php $i=1; foreach ($faq as  $value) { ?>
            		 <div class="cardtt">
            		  <div class="card-headerpp" id="faqcard">
            		    <h5 class="mb-0">
            		      <button class="btn btn-link collapsed text-left w-100" data-bs-toggle="collapse" data-bs-target="#first<?= $i; ?>" aria-expanded="false" aria-controls="first<?= $i; ?>">
            		      <?= $value->name ?>
            		      <i class="fa fa-chevron-down fa-pull-right"></i>
            		      </button>
            		    </h5>
            		  </div>
            		  <div id="first<?= $i; ?>" class="collapse" aria-labelledby="faqcard">
            		      <div class="card-body">
            		      	<?= $value->short_desp ?>
            		      </div>
            		  </div>
            		</div>
            	<?php $i++; }  ?>
            </div>
        </div>          
    </div>
</section>
<script>
    $(document).ready(function(){
        $(".collapse.show").each(function(){
            $(this).prev(".card-headerpp").parent(".cardtt").addClass("intro");
            $(this).prev(".card-headerpp").find(".fa").addClass("fa-chevron-up").removeClass("fa-chevron-down");
        });
        $(".collapse").on('show.bs.collapse', function(){
            $(this).prev(".card-headerpp").parent(".cardtt").addClass("intro");
            $(this).prev(".card-headerpp").find(".fa").removeClass("fa-chevron-down").addClass("fa-chevron-up");
        }).on('hide.bs.collapse', function(){
            $(this).prev(".card-headerpp").parent(".cardtt").removeClass("intro");
            $(this).prev(".card-headerpp").find(".fa").removeClass("fa-chevron-up").addClass("fa-chevron-down");
        });
    });

</script>
<?php $this->load->view('templates/footer'); ?>