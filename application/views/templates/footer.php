  <!--  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" defer></script>
    <script src="https://code.jquery.com/jquery-3.6.0.js"
            integrity="sha256-H+K7U5CnXl1h5ywQfKtSj8PCmoN9aaq30gDh27Xc0jk=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
     </script>
    <script src="<?= base_url() ?>assets/js/lightslider.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->

    <!-- jQuery (ONLY ONCE) -->
<!-- Bootstrap (ONLY ONE VERSION) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- LightSlider (jQuery ke baad) -->
<script src="<?= base_url() ?>assets/js/lightslider.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-migrate/3.3.0/jquery-migrate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.14.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


 <meta name="description"  content="Discover and book professional services easily with [Your App Name]. Explore our wide range of services designed to make your life simpler and better. Get started today!">

        <footer class="footer_sec">
            <div id="footer">
                <div class="container">
                    <div class="footer-about">
                        <div class="logo image-footer">
                            <a href="<?= base_url() ?>">
                                <img class="img-fluid" width="130px"
                                    src="<?= base_url('allimgs/home_images/banner/proclee_trademark_logo_(1).webp') ?>"
                                    alt="img">
                            </a>
                        </div>
                        <?php $footer_info = getable('footer_info');
        // print_r($footer_info);
        echo $footer_info->footer_desc;?>
                    </div>


                    <div class="footer-3-points d-none d-lg-block">
                        <div class="row">
                            <div class="col-lg-4 d-flex mb-sm-0 mb-3">
                                <div class="leftimage me-3">
                                    <img src="<?=base_url().'allimgs/'.$footer_info->contact_desc1_img?>"
                                        class="img-responsive " alt="img">
                                </div>
                                <div class="right-title-des">
                                    <h4>PEACE OF MIND</h4>
                                    <p><?=$footer_info->contact_desc1; ?> </p>
                                </div>
                            </div>
                            <div class="col-lg-4 d-flex mb-sm-0 mb-3">
                                <div class="leftimage me-3">
                                    <img src="<?=base_url().'allimgs/'.$footer_info->contact_desc2_img;?>"
                                        class="img-responsive " alt="img">
                                </div>
                                <div class="right-title-des">
                                    <h4>ONE CLICK VERIFICATION</h4>
                                    <p><?=$footer_info->contact_desc2; ?> </p>
                                </div>
                            </div>
                            <div class="col-lg-4 d-flex mb-sm-0 mb-3">
                                <div class="leftimage me-3">
                                    <img src="<?=base_url().'allimgs/'.$footer_info->contact_desc3_img;?>"
                                        class="img-responsive " alt="img">
                                </div>
                                <div class="right-title-des">
                                    <h4>LEGAL CLARITY, PROPERTY SECURITY</h4>
                                    <p><?=$footer_info->contact_desc3; ?> </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="usefullinks">
                        <?php $webconfig = getable('tbl_webconfig'); ?>
                        <div class="row">
                            <div class="col-md-5 col-12">
                                <div class="three-col">
                                    <h4>Quick Links</h4>
                                    <ul class="multi-column-list">
                                        <li><a href="<?= base_url('about-us') ?>">About Us</a></li>
                                        <li><a href="<?= base_url('blog') ?>">News & Insight</a></li>
                                        <li><a href="<?= base_url('career') ?>">Career</a></li>
                                        <li><a href="<?= base_url('faq') ?>">FAQ's</a></li>
                                        <li><a href="<?= base_url('terms-and-conditions') ?>">Terms & condition</a></li>
                                        <li><a href="<?= base_url('privacy-policy') ?>">Privacy Policy</a></li>
                                        <li><a href="<?= base_url('refund-policy') ?>">Refund Policy</a></li>
                                        <li><a href="<?= base_url('disclaimer') ?>">Disclaimer</a></li>
                                        <li><a href="<?= base_url('contact-us') ?>">Contact Us</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4 col-12 footer_contact my-md-0 my-4">
                                <div class="two-col text-center">
                                    <h4>Contact Details</h4>

                                    <ul class="contact-infooo">
                                        <li>
                                            <p><a href="tel:<?=$webconfig->contact; ?>" style="font-size:16px;"><i
                                                        class="fa fa-phone"
                                                        style="font-size:16px; padding-right: 4px;"></i>
                                                    <?=$webconfig->contact; ?> </a></p>
                                        </li>

                                        <li>
                                            <p><a href="mailto:<?=$webconfig->email; ?>" style="font-size:16px;"><i
                                                        class="fa fa-envelope"
                                                        style="font-size:16px; padding-right: 4px;"></i>
                                                    <?=$webconfig->email; ?></a></p>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-3 col-12 d-flex justify-content-center text-center">
                                <div class="social-and-app">
                                    <h4>Social Media</h4>
                                    <!--<ul class="social-icon">-->
                                    <!--  <li><a target="_blank" href="<?=$webconfig->facebook; ?>"><i class="fa-brands fa-facebook-f"></i></a></li>-->
                                    <!--  <li><a target="_blank" href="<?=$webconfig->twitter; ?>"><i class="fa-brands fa-twitter"></i></a></li>-->
                                    <!--  <li><a target="_blank" href="<?=$webconfig->instagram; ?>"><i class="fa-brands fa-instagram"></i></a></li>-->
                                    <!--  <li><a target="_blank" href="<?=$webconfig->linkedin; ?>"><i class="fa-brands fa-linkedin-in"></i></a></li>-->
                                    <!--</ul>-->
                                    <div class="card">
                                        <a target="_blank" href="<?=$webconfig->facebook; ?>"
                                            class="socialContainer containerFour">
                                            <svg class="socialSvg facebookSvg" viewBox="0 0 24 24">
                                                <path
                                                    d="M14,6h3a1,1,0,0,0,1-1V3a1,1,0,0,0-1-1H14A5,5,0,0,0,9,7v3H7a1,1,0,0,0-1,1v2a1,1,0,0,0,1,1H9v7a1,1,0,0,0,1,1h2a1,1,0,0,0,1-1V14h2.22a1,1,0,0,0,1-.76l.5-2a1,1,0,0,0-1-1.24H13V7A1,1,0,0,1,14,6Z" />
                                            </svg>
                                        </a>
                                        <a target="_blank" href="<?=$webconfig->twitter; ?>"
                                            class="socialContainer containerTwo">
                                            <svg class="socialSvg twitterSvg" viewBox="0 0 16 16">
                                                <path
                                                    d="M5.026 15c6.038 0 9.341-5.003 9.341-9.334 0-.14 0-.282-.006-.422A6.685 6.685 0 0 0 16 3.542a6.658 6.658 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.533 6.533 0 0 1-2.087.793A3.286 3.286 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.767-3.429 3.289 3.289 0 0 0 1.018 4.382A3.323 3.323 0 0 1 .64 6.575v.045a3.288 3.288 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.614-.057 3.283 3.283 0 0 0 3.067 2.277A6.588 6.588 0 0 1 .78 13.58a6.32 6.32 0 0 1-.78-.045A9.344 9.344 0 0 0 5.026 15z">
                                                </path>
                                            </svg></a>
                                        <a target="_blank" href="<?=$webconfig->instagram; ?>"
                                            class="socialContainer containerOne">
                                            <svg class="socialSvg instagramSvg" viewBox="0 0 16 16">
                                                <path
                                                    d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z">
                                                </path>
                                            </svg>
                                        </a>



                                        <a target="_blank" href="https://www.linkedin.com/company/proclee1-com/?viewAsMember=true>"
                                            class="socialContainer containerThree">
                                            <svg class="socialSvg linkdinSvg" viewBox="0 0 448 512">
                                                <path
                                                    d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z">
                                                </path>
                                            </svg>
                                        </a>



                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>

        <section class="bottom_footer">
            <div class="container">
                <div class="row">
                    <div class=" col-lg-12 ">
                        <div class="description">
                            <p><span style="float: left;">© 2022 - <?php echo date("Y"); ?> <a
                                        href="https://www.proclee.com/" target="_blank" rel="noopener"
                                        style="color: #ff9800 !important;">Proclee®</a>. All rights reserved.<a
                                        href="https://www.proclee.com/" target="_blank" rel="noopener"
                                        style="color: #ff9800 !important;">Proclee®</a> is a registered trademark.</span>
                                <span style="float: right;"></span></p>
                                <!-- <p><span style="float: left;">© 2022 - 2025 Proclee®. All rights reserved.Proclee® is a registered trademark.</span>
                                <span style="float: right;"></span></p>-->
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <button class="backbutton" id="scrollToTopBtn" onclick="scrollToTop()">
            <svg class="svgIcon" viewBox="0 0 384 512">
                <path
                    d="M214.6 41.4c-12.5-12.5-32.8-12.5-45.3 0l-160 160c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L160 141.2V448c0 17.7 14.3 32 32 32s32-14.3 32-32V141.2L329.4 246.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3l-160-160z">
                </path>
            </svg>
        </button>
 
      

<script type="text/javascript">
$(document).ready(function() {
    $("#lightSlider").lightSlider({
        item: 1,
        autoWidth: false,
        slideMove: 1, // slidemove will be 1 if loop is true
        slideMargin: 10,
        auto: false,
        speed: 1000,
        loop: true,
        responsive: [],
    });

    $("#lightSlider1").lightSlider({
        gallery: true,
        item: 1,
        autoWidth: false,
        slideMove: 1, // slidemove will be 1 if loop is true
        slideMargin: 10,
        auto: true,
        speed: 400,
        responsive: [],
    });
});
        </script>

        <!--Start of Tawk.to Script-->
        <script type="text/javascript">
var Tawk_API = Tawk_API || {},
    Tawk_LoadStart = new Date();
(function() {
    var s1 = document.createElement("script"),
        s0 = document.getElementsByTagName("script")[0];
    s1.async = true;
    s1.src = 'https://embed.tawk.to/67e68449c4a68a1903ad2f7e/1ine79gof';
    s1.charset = 'UTF-8';
    s1.setAttribute('crossorigin', '*');
    s0.parentNode.insertBefore(s1, s0);
})();
        </script>
        <script>
let scrollTimeout;
const btn = document.getElementById("scrollToTopBtn");

// Track if hovering over button
let isHovering = false;

btn.addEventListener('mouseenter', () => {
    isHovering = true;
    // Keep visible on hover
    btn.classList.add('show');
    clearTimeout(scrollTimeout);
});

btn.addEventListener('mouseleave', () => {
    isHovering = false;
    // Start timeout again to hide after 1 second if no scroll
    scrollTimeout = setTimeout(() => {
        btn.classList.remove('show');
    }, 1000);
});

window.addEventListener('scroll', () => {
    if (document.documentElement.scrollTop > 200 || document.body.scrollTop > 200) {
        btn.classList.add('show');

        // Reset the timeout to hide button after 1 second of no scroll & no hover
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            if (!isHovering) {
                btn.classList.remove('show');
            }
        }, 2000);
    } else {
        btn.classList.remove('show');
    }
});

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}
function scrollToSearchBox(){
  const el = document.querySelector('.search-box');
  if(el){
    el.scrollIntoView({behavior:'smooth', block:'start'});
  }
}
        </script>
        
        <!--End of Tawk.to Script-->
        <script>
//   // Disable right-click
//   document.addEventListener('contextmenu', function (e) {
//     e.preventDefault();
//   }, false);

//   // Optional: Disable text selection
//   document.addEventListener('selectstart', function (e) {
//     e.preventDefault();
//   }, false);
// 
        </script>
        <?php
include(APPPATH . 'config/custom_config.php');
if (!empty($config['disable_right_click'])):
?>
        <script>
// Disable Right Click
document.addEventListener("contextmenu", function(e) {
    e.preventDefault();
});

// Disable F12, Ctrl+Shift+I, Ctrl+Shift+C, Ctrl+U
document.addEventListener("keydown", function(e) {
    if (
        e.key === "F12" ||
        (e.ctrlKey && e.shiftKey && (e.key === "I" || e.key === "C" || e.key === "J")) ||
        (e.ctrlKey && e.key === "U")
    ) {
        e.preventDefault();
        return false;
    }
});

// Prevent right-click menu with mouse right-click
window.oncontextmenu = function() {
    return false;
};
        </script>
        <?php endif;?>

        

    <!-- Modal HTML -->
   <!-- <div id="liveAuctionModal" class="modal">
        <div class="modal-content">
            <span class="close-btn">&times;</span>-->

            <!-- Modal Heading -->
           <!-- <h2>🔥 Get Free Live Property Auction Alerts!</h2>-->

            <!-- Modal Description with line breaks -->
            <!--<p>
                Get direct access to live auctions with simple email alerts.<br><br>
                See 40–50% below-market opportunities in your chosen area and budget.
            </p>

            <a href="https://www.proclee.com/LiveAuctionSubscriptionController" class="join-btn">
                <span class="shimmer-text">Subscribe Now</span>
            </a>
        </div>
    </div>-->


    <!-- CSS -->
    <!--<style>
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.7);
    }

    /* Slide-in + Glow effect for modal */
    .modal-content {
        background-color: #fff;
        margin: 8% auto;
        padding: 50px 35px;
        border-radius: 18px;
        width: 90%;
        max-width: 550px;
        min-height: 320px;
        text-align: center;
        position: relative;
        box-shadow: 0 0 15px rgba(255, 106, 0, 0.4), 0 0 30px rgba(238, 9, 121, 0.4);
        transform: translateY(-50px);
        opacity: 0;
        animation: slideInGlow 0.6s forwards;
    }

    /* Slide-in + glow animation */
    @keyframes slideInGlow {
        0% {
            transform: translateY(-50px);
            opacity: 0;
            box-shadow: 0 0 10px rgba(255, 106, 0, 0.3), 0 0 20px rgba(238, 9, 121, 0.3);
        }

        100% {
            transform: translateY(0);
            opacity: 1;
            box-shadow: 0 0 18px rgba(255, 106, 0, 0.5), 0 0 35px rgba(238, 9, 121, 0.5);
        }
    }

    /* Close button top-right corner */
    .close-btn {
        color: #aaa;
        font-size: 32px;
        font-weight: bold;
        position: absolute;
        top: 10px;
        right: 15px;
        cursor: pointer;
    }

    .close-btn:hover {
        color: #000;
    }

    /* Join button with shimmer */
    .join-btn {
        display: inline-block;
        margin-top: 25px;
        padding: 16px 35px;
        background: linear-gradient(45deg, #ff6a00, #ee0979);
        color: #fff;
        font-weight: bold;
        text-decoration: none;
        border-radius: 50px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 0 18px #ff6a00;
    }

    .shimmer-text {
        position: relative;
        display: inline-block;
        background: linear-gradient(90deg, #fff 0%, #ffd9b3 40%, #fff 60%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-size: 200% auto;
        animation: shimmerMove 2s linear infinite alternate;
    }

    @keyframes shimmerMove {
        0% {
            background-position: -100% 0;
        }

        100% {
            background-position: 200% 0;
        }
    }
    </style>-->
    <script>
    /*  const modal = document.getElementById("liveAuctionModal");
    const closeBtn = document.querySelector(".close-btn");

    // Get stored timestamp
    const lastShown = localStorage.getItem("liveAuctionLastShown");
    const now = new Date().getTime();

    // Check if modal was shown today (24 hours)
    if (!lastShown || now - lastShown > 24 * 60 * 60 * 1000) {

        // Show modal on page load
        window.onload = function() {
            modal.style.display = "block";
        }

        // Function to close modal and store timestamp
        function closeModal() {
            modal.style.display = "none";
            localStorage.setItem("liveAuctionLastShown", now);
        }

        // Close modal on clicking "×"
        closeBtn.onclick = closeModal;

        // Close modal if clicking outside
        window.onclick = function(event) {
            if (event.target === modal) {
                closeModal();
            }
        }

    } else {
        // Modal already shown today, do nothing
        modal.style.display = "none";
    }*/
   </script>