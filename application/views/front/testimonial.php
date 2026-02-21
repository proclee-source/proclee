<style>

#testimonial {
    background-color: #c0dfe8;
    padding-top: 60px;
}
#testimonial .content_box {
    background-color: #fff;
    border-radius: 10px 10px 10px 0;
    position: relative;
}

#testimonial .testquote i {
    font-size: 60px;
    color: #c0dfe8;
}
#testimonial p.content {
    padding: 25px;
    position: relative;
    z-index: 9;
}
#testimonial .testquote {
  position: absolute;
    z-index: 0;
    left: 8px;
}
#testimonial .carousel-inner {
    margin-bottom: 30px;
}
.contentproup {
    background: white;
}

.profile-img {
    background: #c0dfe8;
    border-top-left-radius: 45px;
    padding: 15px 0px;
    display: flex;
    align-items: flex-end;
}
#testimonial .main_heading h2 {
    font-size: 30px;
    font-weight: 700;
    line-height: 50px;
    text-transform: uppercase;
    margin-bottom: 20px;
}
#testimonial h4.title {
    font-size: 18px;
}
/* show 3 items */
    /*@media(max-width:767px){
        .top_Selling .carousel-inner .active{
            padding-right:7.5px !important;
        }
        .top_Selling .carousel-inner .active.carousel-item + .carousel-item {
            padding-left: 7.5px !important;
        }
    
    .top_Selling .carousel-inner .active,
    .top_Selling .carousel-inner .active + .carousel-item{
        display: block;
    }
    
    .top_Selling .carousel-inner .carousel-item.active:not(.carousel-item-right):not(.carousel-item-left),
    .top_Selling .carousel-inner .carousel-item.active:not(.carousel-item-right):not(.carousel-item-left) + .carousel-item{
        transition: none;
    }
    
    .top_Selling .carousel-inner .carousel-item-next,
    .top_Selling .carousel-inner .carousel-item-prev {
      position: relative;
      transform: translate3d(0, 0, 0);
    }
    
    .top_Selling .carousel-inner .active.carousel-item + .carousel-item {
        top: 0;
        right: 0%;
        z-index: 1;
        visibility: visible;
    }
    
    .top_Selling .active.carousel-item-left + .carousel-item-next.carousel-item-left,
    .top_Selling .carousel-item-next.carousel-item-left + .carousel-item,
    .top_Selling .carousel-item-next.carousel-item-left + .carousel-item + .carousel-item{
        position: relative;
        transform: translate3d(-100%, 0, 0);
        visibility: visible;
    }
    
    .top_Selling .carousel-inner .carousel-item-prev.carousel-item-right {
        position: absolute;
        top: 0;
        left: 0;
        z-index: -1;
        display: block;
        visibility: visible;
    }
    
    .top_Selling .active.carousel-item-right + .carousel-item-prev.carousel-item-right,
    .top_Selling .carousel-item-prev.carousel-item-right + .carousel-item,
    .top_Selling .carousel-item-prev.carousel-item-right + .carousel-item + .carousel-item{
        position: relative;
        transform: translate3d(100%, 0, 0);
        visibility: visible;
        display: block;
        visibility: visible;
    }
    }*/
    @media (min-width: 768px) {

    /* show 3 items */
    .top_Selling .carousel-inner .active,
    .top_Selling .carousel-inner .active + .carousel-item,
    .top_Selling .carousel-inner .active + .carousel-item + .carousel-item{
        display: block;
    }
    
    .top_Selling .carousel-inner .carousel-item.active:not(.carousel-item-right):not(.carousel-item-left),
    .top_Selling .carousel-inner .carousel-item.active:not(.carousel-item-right):not(.carousel-item-left) + .carousel-item,
    .top_Selling .carousel-inner .carousel-item.active:not(.carousel-item-right):not(.carousel-item-left) + .carousel-item + .carousel-item{
        transition: none;
    }
    
    .top_Selling .carousel-inner .carousel-item-next,
    .top_Selling .carousel-inner .carousel-item-prev {
      position: relative;
      transform: translate3d(0, 0, 0);
    }
    
    .top_Selling .carousel-inner .active.carousel-item + .carousel-item + .carousel-item + .carousel-item {
        position: absolute;
        top: 0;
        right: -25%;
        z-index: -1;
        display: block;
        visibility: visible;
    }
    
    /* left or forward direction */
    .top_Selling .active.carousel-item-left + .carousel-item-next.carousel-item-left,
    .top_Selling .carousel-item-next.carousel-item-left + .carousel-item,
    .top_Selling .carousel-item-next.carousel-item-left + .carousel-item + .carousel-item,
    .top_Selling .carousel-item-next.carousel-item-left + .carousel-item + .carousel-item + .carousel-item{
        position: relative;
        transform: translate3d(-100%, 0, 0);
        visibility: visible;
    }
    
    /* farthest right hidden item must be abso position for animations */
    .top_Selling .carousel-inner .carousel-item-prev.carousel-item-right {
        position: absolute;
        top: 0;
        left: 0;
        z-index: 1;
        visibility: visible;
    }
    
    /* right or prev direction */
    .top_Selling .active.carousel-item-right + .carousel-item-prev.carousel-item-right,
    .top_Selling .carousel-item-prev.carousel-item-right + .carousel-item,
    .top_Selling .carousel-item-prev.carousel-item-right + .carousel-item + .carousel-item,
    .top_Selling .carousel-item-prev.carousel-item-right + .carousel-item + .carousel-item + .carousel-item{
        position: relative;
        transform: translate3d(100%, 0, 0);
        visibility: visible;
        display: block;
        visibility: visible;
    }

}


  </style>

  <section class="top_Selling" id="testimonial">
    <div class="main_heading text-center">
        <div class="text">
            <div class="box_Divider">
                <img src="assets/images/title-bg.png">
            </div>
            <h2>Testimonials</h2>
        </div>
    </div>
    <div class="container px-0">
        <div id="carouselExamplefd" class="carousel slide" data-ride="carousel" >
            <!--<ol class="carousel-indicators">-->
            <!--    <li data-target="#carouselExamplefd" data-slide-to="0" class="active"></li>-->
            <!--    <li data-target="#carouselExamplefd" data-slide-to="1"></li>-->
            <!--    <li data-target="#carouselExamplefd" data-slide-to="2"></li>-->
            <!--</ol>-->
            <div class="carousel-inner row">
                
                <!-- =================================================== -->
                  <?php  $i=1; foreach($testimonials as  $value) { ?>
                    <div class="col-md-4 carousel-item <?php if($i==1){ echo "active"; } ?>"  id="newwwwchange0">
                        <div class="content_box">
                           <div class="testquote">
                               <i class="fa fa-quote-left"></i>
                               </div>
                           <p class="content mb-0"><?=  $value->content ?>
                         </p>
                      </div>
                      <div class="contentproup">
                        <div class="profile-img">
                            <!--<img src="<?= base_url('assets/images/').$value->testpic?>">-->
                            <?php echo cl_image_tag($value->testpic, array("width"=>100,"height"=>100,"crop" => "scale","class" => "img-fluid", "alt" => $value->title)); ?>
                            <div class="desc ml-3">
                            <h4 class="title"><?=  $value->title ?></h4>
                            <p><?=  $value->designation ?></p>
                            </div>
                        </div>
                    </div>
                    </div>
                  <?php $i++; } ?>  
            </div>
    
              <a class="carousel-control-prev d-none" href="#carouselExamplefd" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
              </a>
              <a class="carousel-control-next  d-none" href="#carouselExamplefd" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
      </div>
    </div>
    <div class="testishap">
        <img class="img-fluid" src="<?= base_url('assets/images/shapetesti.png') ?>">
    </div>
</section>

<script>
$(document).ready(function(e) {
    if($(window).width()>767){
    $('#carouselExamplefd').on('slide.bs.carousel', function (e) {
        var $e = $(e.relatedTarget);
        var idx = $e.index();
        var itemsPerSlide = 3;
        var totalItems = $('#carouselExamplefd .carousel-item').length;
        if (idx >= totalItems-(itemsPerSlide-1)) {
            var it = itemsPerSlide - (totalItems - idx);
            for (var i=0; i<it; i++) {
        
                // append slides to end
                if (e.direction=="left") {
                    $('#carouselExamplefd .carousel-item').eq(i).appendTo('#carouselExamplefd .carousel-inner');
                    console.log($('#carouselExamplefd .carousel-item').eq(i));
                }
                else {
                    $('#carouselExamplefd .carousel-item').eq(0).appendTo('#carouselExamplefd .carousel-inner');
                }
            }
        }
    });
    }
    
});

</script>