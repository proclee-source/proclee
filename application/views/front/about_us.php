
<?php $this->load->view('templates/header'); ?>


<link rel="stylesheet" href="<?= base_url() ?>assets/css/my.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.6/assets/owl.carousel.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.1.6/assets/owl.theme.default.min.css" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-migrate/3.3.0/jquery-migrate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>


<section class="banner_section">
    <div class="container">
        <h2>About Us</h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                  <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                  <li><a href="<?= current_url() ?>">About Us</a></li>
               </ul>
            </div>
        </div>
    </div>
</section>


<section class="about_us pt-5">
	<div class="container">
		<div class="row">
		    <div class="colum1 col-lg-12 d-flex flex-column justify-content-center">
				<p><?=$about->aboutdetail?> </p>
			</div>
		</div>		
	</div>
</section>

<section class="our_mission_our_vission">
    <div class="container">
        <div class="row firstrow">
            <div class="col-lg-6 order-lg-0 order-1 d-flex flex-column justify-content-center pt-lg-0 pt-4">
                <h4 class="mb-0 pb-0">Our Vision</h4>
                <p><?=$vi_mi->vission_des?> </p>
            </div>
            <div class="col-lg-6 d-flex">
            <?php
                if(isset($vi_mi->vission_img) && !empty($vi_mi->vission_img))
                {
                    
                    echo cl_image_tag($vi_mi->vission_img, array("crop" => "scale","class" => "img-fluid w-100"));
                }
            ?>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 d-flex">
            <?php
                if(isset($vi_mi->mission_img) && !empty($vi_mi->mission_img))
                {
                    
                    echo cl_image_tag($vi_mi->mission_img, array("crop" => "scale","class" => "img-fluid w-100"));
                }
            ?>
            </div>
            <div class="col-lg-6 d-flex flex-column justify-content-center pt-lg-0 pt-4">
                <h4 class="mb-0 pb-0">Our Mission</h4>
                <p><?=$vi_mi->mission_des?> </p>
            </div>
        </div>
    </div>
</section>

<!-- <section class="our_mission_our_vission">
     <div class="container">
       <h4 style="text-align:center;">Our Team</h4>
       <img src="<?=base_url()?>/assets/images/proclee-team.jfif" class="img-fluid w-100">
    </div>
</section> -->


<section class="mt-4 mb-5">
    <div class="container-fluid">
        <h4 class="our_mission_our_vission text-center">Meet With Our Team</h4>

       
        <div id="owl-demo-2" class="owl-carousel owl-theme">
            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/1.jpg" class="img-responsive" style="height:210px; width:310px;" />
                </a>
                <div class="caption">
                    <h4>Company CEO (Mrs. Krati Gupta)</h4>
                    <p class="flex-text"> Hosting the Launching Ceremony.</p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/2.jpg" class="img-responsive" style="height:210px; width:310px;" />
                </a>
                <div class="caption">
                    <h4>Director (Mr. Manoj Gupta)</h4>
                    <p class="flex-text">Addressing at launching Ceremony of <a href="https://www.proclee.com/">Proclee.com</a></p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/3.jpg" class="img-responsive" style="height:210px; width:310px;"/>
                </a>
                <div class="caption">
                    <h4>Our Team at Proclee.com during launching Ceremony</h4>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/4.jpg" class="img-responsive" style="height:210px; width:310px;"/>
                </a>
                <div class="caption">
                    <h4>Honrable Justice Mr. Abhay Gohil </h4>
                    <p class="flex-text">Presentation of Momento to Honrable Justice Mr. Abhay Gohil by Director (SNG Infotech Pvt. Ltd.) Mr. Manoj Gupta</p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/5.jpg" class="img-responsive" style="height:210px; width:310px;" />
                </a>
                <div class="caption">
                    <h4>Project Launching</h4>
                    <p class="flex-text">Project Launching Photograph with Hon Justice Mr. Abhay Gohil, Mr. PC Kothari (Bar Council President, Bhopal) along with Company Directors</p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/6.jpg" class="img-responsive" style="height:210px; width:310px;" />
                </a>
                <div class="caption">
                    <h4>Launching Photograph</h4>
                    <p class="flex-text">Launching Photograph with Hon Justice Mr. Abhay Gohil and Director Nishant Gupta & Manoj Gupta</p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/launch2180.jpg" class="img-responsive" style="height:210px; width:310px;" />
                </a>
                <div class="caption">
                    <h4>Proclee Launching</h4>
                    <p class="flex-text">All guests from Left Mr. PC Kothari (President Bar Council), Hon. Justic Abhay Kumar Gohil , Mr. N.K. Singhal Ji (BOB GM retired), Mr. Solanki, GM retired, (Bank of Baroda)</p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

             <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/7.jpg" class="img-responsive" style="height:210px; width:310px;" />
                </a>
                <div class="caption">
                    <h4>Project Launching</h4>
                    <p class="flex-text">Launching Photograph of eminent Advocates of Bhopal</p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>
            <!-- new added launching images 21.04.2025 -->

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/launch2293.jpg" class="img-responsive" style="height:210px; width:310px;"/>
                </a>
                <div class="caption">
                    <h4>Mr. N.K. Singhal Ji (Ex GM Bank of Baroda)</h4>
                    <p class="flex-text">Speech by Mr. N.K. Singhal (Ex-GM Bank of Baroda)</p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/launch2291.jpg" class="img-responsive" style="height:210px; width:310px;" />
                </a>
                <div class="caption">
                    <h4>Dr. P.C. Kothari Ji (President Bar Council of Bhopal)</h4>
                    <p class="flex-text">Speech by President Bar Council, Bhopal by Mr. P.C. Kothari. </p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/launch2288.jpg" class="img-responsive" style="height:210px; width:310px;"/>
                </a>
                <div class="caption">
                    <h4>Profile of Hon. Justice Mr. Abhay Kumar Gohil Ji</h4>
                    <p class="flex-text">Profile of our Chief Guest Hon. Justice Mr. Abhay Kumar Gohil Ji (Ex Justice of High Court, MP) </p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/launch2284.jpg" class="img-responsive" style="height:210px; width:310px;" />
                </a>
                <div class="caption">
                    <h4>Hon. Justice Mr. Abhay Kumar Gohil Ji (Ex Justice of High Court, MP)</h4>
                    <p class="flex-text">Speech by our Chief Guest Hon. Justice Mr. Abhay Kumar Gohil Ji (Ex Justice of High Court, MP) </p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/launch2276.jpg" class="img-responsive" style="height:210px; width:310px;" />
                </a>
                <div class="caption">
                    <h4>Hon. Justice Mr. Abhay Kumar Gohil Ji (Ex Justice of High Court, MP)</h4>
                    <p class="flex-text">Presentation of Proclee mementos to Hon. Justice Abhay Kumar Gohil Ji by Director Mr. Manoj Gupta </p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/launch2271.jpg" class="img-responsive" style="height:210px; width:310px;" />
                </a>
                <div class="caption">
                    <h4>President of Realtor Group</h4>
                    <p class="flex-text">Presentation of Proclee mementos to President of Realtor Group by Mr. Sanjay Gupta</p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/launch2265.jpg" class="img-responsive" style="height:210px; width:310px;" />
                </a>
                <div class="caption">
                    <h4>Mr. N.K. Singhal Ji GM Bank of Baroda (Retired)</h4>
                    <p class="flex-text">Presentation of Proclee mementos to N.K. Singhal ji by Advocate Mr. Dilip Gupta Ji</p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/launch2256.jpg" class="img-responsive" style="height:210px; width:310px;" />
                </a>
                <div class="caption">
                    <h4>Mr. S.R. Solanki Ji (Ex GM Bank of Baroda)</h4>
                    <p class="flex-text">Presentation of Proclee mementos to S.R. Solanki Ji by Advocate Mr. Dilip Gupta Ji</p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/launch2210.jpg" class="img-responsive" style="height:210px; width:310px;" />
                </a>
                <div class="caption">
                    <h4>President of Realtor Group</h4>
                    <p class="flex-text">Welcome to President of Realtor Group by Mr. Sanjay Gupta</p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            <article class="thumbnail item">
                <a href="#!">
                    <img src="<?=base_url()?>/assets/images/launch2315.jpg" class="img-responsive" style="height:210px; width:310px;" />
                </a>
                <div class="caption">
                    <h4>Our Team</h4>
                    <p class="flex-text">Our Team at Proclee.com Launching</p>
                    <!-- <a class="btn btn-primary btn-block">Button Text</a> -->
                </div>
            </article>

            

        </div><!-- #owl-demo-2 -->
    </div><!-- .container -->
</section>


<script>

jQuery(document).ready(function ($) {
    var owl = $("#owl-demo-2");
    owl.owlCarousel({
        autoplay: true,
        autoplayTimeout: 2000,
        autoplayHoverPause: true,
        items: 3,
        loop: true,
        center: false,
        rewind: true,
        mouseDrag: true,
        touchDrag: true,
        pullDrag: true,
        freeDrag: false,
        margin: 0,
        stagePadding: 0,
        merge: false,
        mergeFit: true,
        autoWidth: false,
        startPosition: 0,
        rtl: false,
        smartSpeed: 250,
        fluidSpeed: false,
        dragEndSpeed: false,
        responsive: {
            0: {
                items: 1
                // nav: true
            },
            480: {
                items: 2,
                nav: false
            },
            768: {
                items: 3,
                // nav: true,
                loop: false
            },
            992: {
                items: 4,
                // nav: true,
                loop: false
            }
        },
        responsiveRefreshRate: 200,
        responsiveBaseElement: window,
        fallbackEasing: "swing",
        info: false,
        nestedItemSelector: false,
        itemElement: "div",
        stageElement: "div",
        refreshClass: "owl-refresh",
        loadedClass: "owl-loaded",
        loadingClass: "owl-loading",
        rtlClass: "owl-rtl",
        responsiveClass: "owl-responsive",
        dragClass: "owl-drag",
        itemClass: "owl-item",
        stageClass: "owl-stage",
        stageOuterClass: "owl-stage-outer",
        grabClass: "owl-grab",
        autoHeight: false,
        lazyLoad: false
    });

    $(".next").click(function () {
        owl.trigger("owl.next");
    });
    $(".prev").click(function () {
        owl.trigger("owl.prev");
    });
});

</script>


<?php $this->load->view('templates/footer'); ?>

