
<?php $this->load->view('front/header'); ?>


<style>
   @keyframes fadeIn {
      from {top: 20%; opacity: 0;}
      to {top: 100; opacity: 1;}
      
    }

    @-webkit-keyframes fadeIn {
      from {top: 20%; opacity: 0;}
      to {top: 100; opacity: 1;}
      
    }

    .wrapper {
      position: absolute;
      left: 50%;
      top: 50%;
      transform: translate(-50%, -50%);
      -webkit-transform: translate(-50%, -50%);
      animation: fadeIn 1000ms ease;
      -webkit-animation: fadeIn 1000ms ease;
      
    }
    .dot {
      color: #4FEBFE;
    }

    .icons {
      text-align: center;
      
    }

    .icons i {
      color: #00091B;
      background: #fff;
      height: 15px;
      width: 15px;
      padding: 13px;
      margin: 0 10px;
      border-radius: 50px;
      border: 2px solid #fff;
      transition: all 200ms ease;
      text-decoration: none;
      position: relative;
    }

    .icons i:hover, .icons i:active {
      color: #fff;
      background: none;
      cursor: pointer !important;
      transform: scale(1.2);
      -webkit-transform: scale(1.2);
      text-decoration: none;
      
    }
</style>

<style>
    .shadowfilter {
        -webkit-filter: drop-shadow(1px 0px 0px rgba(255,200,3,0.80));
        -webkit-transition: all 0.5s linear;
        -o-transition: all 0.5s linear;
        transition: all 0.5s linear;
        animation: pulse 3s linear infinite;
    
    }.shadowfilter:hover {
        -webkit-filter: drop-shadow(1px 0px 0px rgba(0, 0, 0, 0.80));
    }
    @-webkit-keyframes "pulse" {
        0% {
            -webkit-transform: scale(1.1);
            transform: scale(1.1);
        }
        50% {
           -webkit-transform: scale(0.1);
           transform: scale(0.1);
        }
        100% {
            -webkit-transform: scale(1);
           transform: scale(1);
        }
    }

    /* Blink text btn */
    .blinkf{
        -webkit-animation:colorchange 1s infinite ease-in-out;
    }
    @-webkit-keyframes colorchange {
      0% { color:  #7c5011; }
      20% { color: #0A475F; }
      40% { color: #7c5011; }
      60% { color: #0A475F; }
      80% { color: #7c5011; }
      100% { color: #0A475F; }
    }
</style>
<!-- <section class="banner_section">
    <div class="container">
        <h2>Coming Soon</h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                  <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                  <li><a href="<?= current_url() ?>">Coming Soon</a></li>
               </ul>
            </div>
        </div>
    </div>
</section>
 -->


<section class="about_us" style="padding: 150px 0px;">
	<div class="container">
		<div class="row">
		    <div class="colum1 col-lg-12 d-flex flex-column justify-content-center text-center">
				<h1 class="blinkf" style="color: #0A475F; font-size: 50px; font-weight: 600;">COMING SOON <span class="dot">.</span></h1>
                <p style="color: #111; font-size: 20px; font-weight: 400;">We are currently working on it. Stay Tuned!</p>
			</div>
		</div>		
	</div>
</section>




<?php $this->load->view('front/footer'); ?>

