<head>
    <meta name="facebook-domain-verification" content="tpgguxitjwf8c1nwhetsisu3pvh4j3" />
    <meta name="description" content="Verify property ownership online with quick legal checks, document review, and risk assessment. Proclee helps you confirm ownership details before you buy now.">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
  
:root{
  --primary:#0F3D4C;
  --secondary:#5F7380;
  --light:#EEF2F4;
  --dark:#1E2A32;
  --accent:#F2A11F;
}

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:'Poppins',sans-serif;
}

body{
  background:#fff;
  color:#333;
}

/* HERO */
/*.section1{
 /* background:#0B2D3A;*/
 /*color:#0B2D3A;
  padding:80px 60px;
}*/
.section1{
  position: relative;
  color:#0B2D3A;
  padding:228px 60px 80px;

  background:
    linear-gradient(
      rgba(237, 237, 237, 0.15),
      rgba(216, 216, 216, 0.15)
    ),
    url('/myciapp/assets/images/bgnew.jpg');

  background-repeat: no-repeat;
  background-size: cover;
  background-position: right center; /* 👈 KEY FIX */
}

@media (max-width: 768px){
  .section1{
    background-position: center;
    padding:120px 24px 60px;
  }
}


.section1::before{
  content:"";
  position:absolute;
  inset:0;
  background: radial-gradient(
    circle at left,
    rgba(15,61,76,0.08),
    transparent 60%
  );
  z-index:1;
}
.section1-box{
  position: relative;
  z-index: 2;
}

.section1-box{
  max-width:1200px;
  margin:auto;
  display:flex;
  gap:40px;
}

.section1-text{
  width:60%;
}

.section1-text h1{
  font-size:36px;
  font-weight:600;
  margin-bottom:15px;
}

.section1-text p{
  font-size:15px;
  opacity:.9;
  margin-bottom:25px;
}

.section1-buttons a{
  display:inline-block;
  margin-right:15px;
  padding:12px 20px;
  border-radius:6px;
  font-size:14px;
  text-decoration:none;
}


.btn-dark{
  background:#F7941D;
  color:#fff;
}


.btn-light{
  background:#0B2D3A;
  color:#fff;
}

.section1-report{
  width:40%;
  text-align:right;
}

.section1-report img{
  max-width:300px;
   background:#fff;
  border-radius:6px;
}

/* SECTION TITLE */
.section2{
  background:#5F6F73;
  padding:30px 60px;
}


.section2 h2{
  text-align:center;
  font-size:26px;
  margin-bottom:10px;
  color:#fff;
}

.section2 p.subtitle{
  text-align:center;
  font-size:14px;
  color:#fff;
  margin-bottom:50px;
}
/*section load*/
/* SECTION TITLE */
.section-loan{
background: #F1F5FE;
padding:30px 60px;
}


.section-loan h2{
  text-align:center;
  font-size:26px;
  margin-bottom:10px;
  color:var(--dark);
}

.section-loan p.subtitle{
  text-align:center;
  font-size:14px;
  color:var(--dark);
  margin-bottom:50px;
}

/* PROCESS FLOW */
.flow{
  display:grid;
  grid-template-columns:repeat(5,1fr);
  gap:40px;
  max-width:1200px;
  margin:auto;
}

.flow-box{
  background:#fff;
  padding:25px;
  border-radius:10px;
  text-align:center;
}

.flow-box h4{
  font-size:14px;
  margin-top:10px;
  color:var(--primary);
}
.flow-icon{
  font-size:28px;
  color:#F7941D;
  margin-bottom:10px;
}


/* Proclee logo + text wrapper */
.proclee-icon{
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  background: #ffc993;
  padding: 4px 20px;
  border-radius: 15px;
}

/* Proclee text */
.proclee-text{
  font-size: 15px;
  font-weight: 600;
  color: #0B2D3A;
}

/* Logo size */
.proclee-icon img{
  width: 26px;
  height: auto;
}

/* Flow box positioning */
.flow-box{
  background:#fff;
  padding:25px;
  border-radius:10px;
  text-align:center;
  position:relative; /* IMPORTANT for arrow */
}

/* Arrow animation */
@keyframes arrowMove {
  0% {
    transform: translateY(-50%) translateX(0);
    opacity: 0.6;
  }
  50% {
    transform: translateY(-50%) translateX(6px);
    opacity: 1;
  }
  100% {
    transform: translateY(-50%) translateX(0);
    opacity: 0.6;
  }
}

/* Apply animation */
.flow-box::after{
  content: "➜";
  position:absolute;
  right:-35px;
  top:50%;
  transform:translateY(-50%);
  font-size:30px;
  color:#0B2D3A;
  opacity:0.9;
  animation: arrowMove 2s ease-in-out infinite;
}

@media(max-width:768px){
  .flow-box::after{
    animation: none;
  }
}


/* Last box ke baad arrow nahi */
.flow-box:last-child::after{
  display:none;
}

@media(max-width:900px){
  .flow{
    grid-template-columns:1fr;
  }

  .flow-box::after{
    display:none;
  }
}


/* RISK GRID */
.risk-grid{
  display:grid;
  grid-template-columns:repeat(6,1fr);
  gap:24px;
  max-width:1200px;
  margin:auto;
}

.risk-box{
  background:#f8fbff;
  padding:25px;
  border-radius:10px;
  position: relative;
  text-align:center;
}

/*.risk-icon{
  font-size:28px;
  color:#F7941D;
  margin-bottom:10px;
}*/

.icon-wrap {
  width: 90px;              /* container size */
  height: 90px;
  margin: 0 auto 16px;      /* center + spacing */
  display: flex;
  align-items: center;
  justify-content: center;
}

.icon-wrap img {
  width: 100px;              /* icon size (increase if needed) */
  height: 100px;
  object-fit: contain;
  display: block;
}

.institution-wrap {
  width: 220px;
  height: 170px;
  padding: 0px;              /* 🔥 gap create */
  box-sizing: border-box;
  margin: 0 auto 10px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.institution-wrap img {
  width: 100%;
  height: 100%;
  object-fit: contain;
}


/* Arrow after each box */
.risk-box::after{
  content: "➜";
  position: absolute;
  right: -25px;              /* box se thoda door */
  top: 50%;
  transform: translateY(-50%);
  font-size: 26px;
  color: #F7941D;
  opacity: 0.9;
}

/* Last box ke baad arrow hide */
.risk-box:last-child::after{
  display: none;
}


.risk-box h4{
  font-size:13px;
  margin-top:10px;
  color:var(--primary);
}

@media(max-width:992px){
  .section1-box{flex-direction:column;}
  .section1-text,.section1-report{width:100%; text-align:center;}
  .flow{grid-template-columns:1fr;}
  .risk-grid{grid-template-columns:1fr;}
}
/* PRE-SANCTION DELIVER SECTION */
.deliver-section{
  background:url("../images/city-bg-2.jpg") center/cover no-repeat;
  position:relative;
  margin-top:60px;
}

.deliver-overlay{
  /*background:url("../allimgs/pattern-9.png");*/
  background:#F1F5F6;
  padding:70px 60px;
}

.deliver-wrap{
  max-width:1200px;
  margin:auto;
  display:flex;
  gap:50px;
  color:#fff;
}

.deliver-left{
  width:55%;
}

.deliver-left h2{
  font-size:26px;
  margin-bottom:20px;
}

.deliver-left ul{
  list-style:none;
}

.deliver-left li{
  margin-bottom:12px;
  padding-left:25px;
  position:relative;
  font-size:14px;
}

.deliver-left li::before{
  content:"✔";
  position:absolute;
  left:0;
  color:#f4a100;
}
.deliver-left h2,
.deliver-left li,
.deliver-right h3,
.deliver-right p{
  color:#111; /* soft black, pure black nahi */
}
/* RIGHT CARD */
.deliver-right{
  width:45%;
  background:#fff;
  color:#333;
  padding:35px;
  border-radius:10px;
}

.deliver-right h3{
  color:#0b4f6c;
  margin-bottom:15px;
}

.deliver-right p{
  font-size:14px;
  margin-bottom:20px;
}

.btn-download{
  display:inline-block;
  background:#0b4f6c;
  color:#fff;
  padding:12px 20px;
  border-radius:6px;
  text-decoration:none;
  font-size:14px;
}

/* INSTITUTION SECTION */
.institution-section{
  padding:30px 60px;
  background:#eef5fa;
  text-align:center;
}

.institution-section h2{
  font-size:26px;
  margin-bottom:40px;
}

.institution-grid{
  max-width:1100px;
  margin:auto;
  display:grid;
  grid-template-columns:repeat(4,1fr);
  gap:25px;
}

.institution-box{
  background:#fff;
  padding:12px 20px;
  border-radius:10px;
}

.institution-box h4{
  color:#0b4f6c;
  margin-bottom:10px;
  font-size:15px;
}

.institution-box p{
  font-size:13px;
  color:#555;
}

.institution-note{
  margin-top:40px;
  font-size:13px;
  color:#666;
}

/* RESPONSIVE */
@media(max-width:992px){
  .deliver-wrap{
    flex-direction:column;
  }
  .deliver-left,.deliver-right{
    width:100%;
  }
  .institution-grid{
    grid-template-columns:1fr;
  }
}

.btn-dark:hover,
.btn-download:hover{
  background:#0B2D3A;
}

.btn-light:hover,
.btn-download:hover{
  background:#F7941D;
  color:#fff;
}

/*animationn first section*/
.section1-title {
  perspective: 700px;
}

.section1-title span {
  opacity: 0;
  display: inline-block;
  margin-right: 12px;              /* 👈 word gap */
  transform-origin: bottom;
  transform: translateY(30px) rotateX(90deg);
  animation: waveIn 0.7s cubic-bezier(.2,.8,.2,1) forwards;
}

@keyframes waveIn {
  to {
    opacity: 1;
    transform: translateY(0) rotateX(0);
  }
}



/*animationn second section*/
.flow-box{
  opacity:0;
  transform:translateY(25px);
  animation: boxFadeUp .6s ease forwards;
}

@keyframes boxFadeUp{
  to{
    opacity:1;
    transform:translateY(0);
  }
}
/*animationn third section*/
.section2 h2{
  animation: floatText 4s ease-in-out infinite;
}

@keyframes floatText{
  0%{ transform: translateY(0); }
  50%{ transform: translateY(-8px); }
  100%{ transform: translateY(0); }
}
 /* ===============================
   TESTIMONIALS SECTION
================================ */

.testimonials_blog {
    padding: 30px 0 30px;
    background: #5F6F73;
}

/* Heading */
.testimonials_blog .headings h2 {
    color: #ffffff;
    font-weight: 600;
    margin-bottom: 20px;
}

/* Card */
.testimonials_blog .card {
    border-radius: 12px;
    padding: 20px !important;
    border: none;
}

/* Remove unwanted flex from bootstrap overrides */
.testimonials_blog .card.text-center,
.testimonials_blog .card.d-flex {
    text-align: left;
    display: block;
}

/* Row alignment */
.testimonials_blog .row {
    margin: 0;
}

/* LEFT SIDE */
.testimonials_blog .top_head {
    margin-bottom: 10px;
    text-align: center;
}

.testimonial-img {
    width: 142px;
    height: 142px;
    border-radius: 50%;
    object-fit: cover;
    display: block;
    margin: 0 auto;
}

/* Left image + quote alignment */
.left-wrap {
    display: flex;
    align-items: flex-start;   /* icon thoda upar rahe */
    justify-content: center;
    gap: 12px;
}

/* Quote icon */
.quote-icon {
    color: #f6c27a; ;
    flex-shrink: 0;
}


/* Name */
.testimonials_blog .card-title {
    font-size: 17px;
    margin: 6px 0 2px;
    font-weight: 600;
}

/* Designation */
.testimonials_blog .meta {
    margin-bottom: 0;
}

.testimonials_blog .post-date {
    font-size: 14px;
    color: #777;
}

/* RIGHT SIDE TEXT */
.testimonial-text {
    font-size: 18px;
    line-height: 1.6;
    margin: 0;
    padding: 0 0px;
    color: #333;
}

/* Carousel controls */
.carousel-control-prev-icon,
.carousel-control-next-icon {
    filter: invert(1);
}

/* Animation (optional) */
@keyframes fadeSlideUp {
    from {
        opacity: 0;
        transform: translateY(15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-ticker {
    animation: fadeSlideUp 0.5s ease-in-out;
}

/* ===============================
   MOBILE RESPONSIVE
================================ */

@media (max-width: 991px) {
    .testimonial-text {
        padding: 0;
        margin-top: 12px;
        text-align: center;
    }

    .testimonials_blog .card {
        padding: 16px !important;
    }
}
/* ===== Carousel Buttons Visibility Fix ===== */
.testimonials_blog .carousel-control-prev,
.testimonials_blog .carousel-control-next {
    width: 50px;
    height: 50px;
    background: rgba(0, 0, 0, 0.25);
    border-radius: 50%;
    top: 50%;
    transform: translateY(-50%);
    opacity: 1;
}

/* Position buttons closer to card */
.testimonials_blog .carousel-control-prev {
    left: -25px;
}

.testimonials_blog .carousel-control-next {
    right: -25px;
}

/* Icon size & color */
.testimonials_blog .carousel-control-prev-icon,
.testimonials_blog .carousel-control-next-icon {
    width: 20px;
    height: 20px;
    filter: invert(1);
}

/* Hover effect */
.testimonials_blog .carousel-control-prev:hover,
.testimonials_blog .carousel-control-next:hover {
    background: rgba(0, 0, 0, 0.45);
}

.flow-box:nth-child(2){
  border:2px solid #F7941D;
  transform:scale(1.05);
  box-shadow:0 14px 35px rgba(247,148,29,.25);
}

.flow-box,
.risk-box{
  transition:.35s ease;
}

.flow-box:hover,
.risk-box:hover{
  transform:translateY(-6px);
  box-shadow:0 14px 30px rgba(0,0,0,.08);
}

.risk-box:hover h4{
  color:#F7941D;
}



  </style>
  </head>
<body>

<section class="section1">
  <div class="section1-box">
    <div class="section1-text">
<h1 class="section1-title">Pre-Sanction Property Risk Identification Framework</h1>
      <p>
        Structured, source-traceable property verification to support safer
        lending and legal decisions.
      </p>
      <p>
        An independent risk layer used before loan sanction, auction participation,
        or legal opinion.
      </p>

      <div class="section1-buttons">
        <a href="#" class="btn-dark">Request Institutional Demo</a>
        <a href="#" class="btn-light">Download Sample Pre-Sanction Report</a>
      </div>
    </div>

    <!--<div class="section1-report">
      <img src="<?= base_url('assets-new\img\index-img.png') ?>" alt="Sample Report">
    </div>-->
  </div>
</section>

<!-- LOAN PROCESS -->
<section class="section-loan">
  <h2>Where Proclee Fits in the Loan Process</h2>
  <p class="subtitle">
    Independent verification layer between legal and technical checks
  </p>

  <div class="flow">
    <div class="flow-box">
     <div class="flow-icon">
    <i class="fa fa-file-text-o"></i>
  </div>  
    <h4>Loan Application</h4></div>
    
   <div class="flow-box">
  <div class="flow-icon proclee-icon">
    <img src="<?= base_url('allimgs/home_images/banner/proclee_trademark_logo_(1)1.webp') ?>"
         alt="Proclee" loading="lazy">
    <span class="proclee-text">Proclee</span>
  </div>
  <h4>Pre-Sanction Risk Layer</h4>
</div>


    <div class="flow-box">
     <div class="flow-icon">
    <i class="fa fa-file-text-o"></i>
  </div>    
    <h4>Legal Check</h4></div>
    <div class="flow-box">
     <div class="flow-icon">
    <i class="fa fa-file-text-o"></i>
  </div>    
    <h4>Technical Check</h4></div>
    <div class="flow-box">
     <div class="flow-icon">
    <i class="fa fa-file-text-o"></i>
  </div>    
    <h4>Sanction Decision</h4></div>
  </div>
</section>

<!-- RISK CATEGORIES -->
<section class="section2" >
  <h2>Risk Categories Covered in the Framework</h2>
  <p class="subtitle">
    Risks identified through multi-source verification
  </p>

  <div class="risk-grid">

    <div class="risk-box">
    <div class="icon-wrap">
    <img src="<?= base_url('assets-new\img\service-1.webp') ?>" alt="Proclee" loading="lazy">
    </div>   
    <h4>Check Public Notice</h4></div>

    <div class="risk-box">
    <div class="icon-wrap">
    <img src="<?= base_url('assets-new\img\service-2.webp') ?>" alt="Proclee" loading="lazy">
    </div>     
    <h4>Auction History</h4></div>

    <div class="risk-box">
    <div class="icon-wrap">
    <img src="<?= base_url('assets-new\img\service-3.webp') ?>" alt="Proclee" loading="lazy">   
    </div>
    <h4>Court Case Litigation</h4></div>

    <div class="risk-box">
    <div class="icon-wrap">
    <img src="<?= base_url('assets-new\img\service-4.webp') ?>" alt="Proclee" loading="lazy">
    </div>    
     <h4>Regulatory Auctority Approva</h4></div>
    

    <div class="risk-box">
    <div class="icon-wrap">
    <img src="<?= base_url('assets-new\img\service-5.webp') ?>" alt="Proclee" loading="lazy">
    </div> 
    <h4>TNCP Approval</h4></div>
    

    <div class="risk-box">
    <div class="icon-wrap">
    <img src="<?= base_url('assets-new\img\service-6.webp') ?>" alt="Proclee" loading="lazy">
    </div> 
    <h4>Government Attachment Check</h4></div>
</div>
  
</section>

<!----Report Delivers ---->
<section >
  <div class="deliver-overlay">
    <div class="deliver-wrap">

      <div class="deliver-left">
        <h2>What the Pre-Sanction Report Delivers</h2>
        <ul>
          <li>Structured reports ready for audit and credit files</li>
          <li>Risk classification: Low / Medium / High</li>
          <li>Source-traceable findings with assumption disclosure</li>
          <li>Clear remarks suitable for legal and credit committees</li>
          <li>Independent framework trusted by banks & NBFCs</li>
        </ul>
      </div>

      <div class="deliver-right">
        <h3>Pre-Sanction Property Risk Report</h3>
        <p>
          Designed for loan files and legal opinions.
          <br>Audited structure • Reviewed by professionals
          <br>Defensible in internal and external audits
        </p>

        <a href="#" class="btn-download">Download Sample Risk Report</a>
      </div>

    </div>
  </div>
</section>

<!---- Download section--->

<section class="download-section">
  <div class="content-box">

    <div class="left-content">
      <h2>Download the Proclee app now!</h2>
      <p><strong>Experience Seamless Online Property Verification and Live Property Auction with the Proclee App.</strong></p>

      <div class="stores">
        <a href="https://play.google.com/store/apps/details?id=com.ginfosoft.procleeandroid" target="_blank">
          <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play">
        </a>
      </div>
    </div>

    <div class="phone-half">
      <div class="scan-text">Scan the QR code to download the Proclee app</div>
      <img src="<?= base_url('assets/images/proclee_qr.png') ?>" alt="QR Code">
    </div>

  </div>
</section>

<!-- INSTITUTIONAL USE -->
<section class="institution-section">
  <h2>Designed for Institutional Use</h2>

  <div class="institution-grid">
    <div class="institution-box">
      <div class="institution-wrap">
    <img src="<?= base_url('assets-new\img\bank-auction.png') ?>" alt="Proclee" loading="lazy">
    </div> 
      <h4>Banks & NBFCs</h4>
      <p>Pre-sanction risk management</p>
    </div>

    <div class="institution-box">
      <div class="institution-wrap">
    <img src="<?= base_url('assets-new\img\bank-auction.png') ?>" alt="Proclee" loading="lazy">
    </div> 
      <h4>Credit & Risk Teams</h4>
      <p>Risk verification and credit assessment</p>
    </div>

    <div class="institution-box">
      <div class="institution-wrap">
    <img src="<?= base_url('assets-new\img\bank-auction.png') ?>" alt="Proclee" loading="lazy">
    </div> 
      <h4>Panel Advocates & Law Firms</h4>
      <p>Pre-auction and legal due diligence</p>
    </div>

    <div class="institution-box">
      <div class="institution-wrap">
    <img src="<?= base_url('assets-new\img\bank-auction.png') ?>" alt="Proclee" loading="lazy">
    </div> 
      <h4>Auction Participants & Consultants</h4>
      <p>Pre-bid property risk assessment</p>
    </div>
  </div>

  <p class="institution-note">
    Used during lending, auction participation and advisory decisions.
  </p>
</section>

<!--Our Testimonials--->
 <section class="testimonials_blog">
        <div class="container">
            <div class="headings text-center mb-4"><h2 >Our Testimonials</h2></div>

            <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php
                        if (!empty($testimonial)) {
                          $chunks = array_chunk($testimonial, 1);
                          foreach ($chunks as $index => $chunk) {
                        ?>
                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                        <div class="row justify-content-center">
                            <?php foreach ($chunk as $test) { ?>
                               
                              <div class="col-lg-12 mb-3">
                                  <div class="card border-1 p-4">
                                      <div class="row align-items-center">
                                    <!-- <i class="fa fa-quote-left quote-icon"></i>-->

                                          <!-- LEFT SIDE -->
                                <div class="col-lg-4">
                                  <div class="left-wrap">
                                      <div class="top_head">
                                          <img src="<?= base_url('allimgs/home_images/home_testimonial/' . $test->blogpic) ?>"
                                              alt="<?= htmlspecialchars($test->title); ?>"
                                              class="testimonial-img">
                                      </div>
                                  </div>

                                  <h5 class="card-title mb-1 text-center">
                                      <?= htmlspecialchars($test->title); ?>
                                  </h5>

                                  <div class="meta text-center">
                                      <span class="post-date">
                                          <?= htmlspecialchars($test->designation); ?>
                                      </span>
                                  </div>
                              </div>

                                <!-- RIGHT SIDE -->
                                <div class="col-lg-8">
                                    <p class="testimonial-text mb-0">
                                        <?= strip_tags($test->content); ?>
                                    </p>
                                </div>

                            </div>
                        </div>
                    </div>

                              </div>
                         </div>
           <?php }  } } ?>
       </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel"
                    data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel"
                    data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
    </section>

<script>
document.addEventListener("DOMContentLoaded", () => {
  const title = document.querySelector(".section1-title");
  const text = title.innerText;
  const words = text.split(" ");

  function animateWords() {
    title.innerHTML = "";

    words.forEach((word, i) => {
      const span = document.createElement("span");
      span.textContent = word;
      span.style.animationDelay = `${i * 0.2}s`;
      title.appendChild(span);
    });
  }

  animateWords();

  const totalTime = words.length * 200 + 1800;

  setInterval(animateWords, totalTime);
});




document.addEventListener("DOMContentLoaded", () => {
  const boxes = document.querySelectorAll(".flow-box");

  boxes.forEach((box, index) => {
    box.style.animationDelay = `${index * 0.4}s`;
  });
});



</script>
