<?php
include('include/header.php');
?>

<title>Agents</title>

<style>

/* #agent_section .main-content{
    display: flex;
    justify-content: start;
    align-items: center;
} */

    #agent_section .top-heading{
        font-size: 20px;
        margin: 30px 0;
        text-decoration: underline;
    }
    .light-border{
        border: 1px solid #0000000d;
    }

    .shadow{
    box-shadow: 0px 2px 5px 0px rgb(231 231 231);
    /* margin-bottom: 24px; */
    margin-top: 10px;
    }


/* top */
    #agent_section .top-content{
        display: flex;
        align-items: center;
    }
    #agent_section .img-box{
    margin: 0;
    height: 75px;
    border-radius: 0%;
    }
    .img-box img {
        height: 65px;
        width: 65px;
        position: absolute;
        top: -27px;
        border-radius: 0%;
        transform: translate(0px, 32px);
    }

    #agent_section .company-info .title{
    font-size: 24px;
    }
    #agent_section .company-info .person{
    font-size: 15px;
    opacity: 0.7;
    }
    #agent_section .company-info .icon{
    padding-left: 32px;
    }


/* middle */
    #agent_section .middle-content{
    display: flex;
    align-items: center;
    padding-left: 0;
    }
    .middle-content img{
        width: 45px;
    }

    .middle-content .keys {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        margin-left: 16px;
        background: #63c30d1a;
        padding: 4px 12px;
    }
    .middle-content .keys img{
        width: 18px;
        align-items: center;
    }
    .middle-content .agent-type{
        font-size: 12px;
        font-weight: 600;
        opacity: 0.6;
    }
    .middle-content .keys .certified-agent{
        font-size: 13px;
        padding: 0 10px;
        font-weight: 600;
    }

    .middle-content .keys .list-items{
        display: flex;
        list-style: none;
        margin: 0;
    }
    ul.list-items li + li{
        /* padding-left: 16px; */
        font-size: 12px;
    }
    ul.list-items li{
        font-size: 12px;
    }


    .keys .list-items .fa-solid.fa-check{
        font-size: 16px;
        padding: 0 8px;
        color: lightgreen;
    }


/* bottom */
    .bottom-content{
        margin-top: 24px;
    }
    .bottom-content .common-content{
    display: flex;
    padding: 4px 0;
    }
    .bottom-content .common-title{
    font-size: 14px;
    opacity: 0.6;
    padding-left: 5px ;
    }
    .bottom-content .common-desc {
    font-size: 14px;
    opacity: 0.8;
    }



/* Buttons css */
    .buttons{
        padding: 30px 0px;
        position: relative;
        left: -10px;
    }
    .buttons .contact{
        background-color: #c0392b;
        outline: 1px solid #c0392b;
        color: white;
        font-size: 17px;
        font-weight: 700;
        padding: 7px 16px;
    }
    .buttons .phone{
        background-color: transparent;
        outline: 1px solid #c0392b;
        color: #c0392b;
        font-size: 17px;
        font-weight: 700;
        padding: 7px 16px;
        margin-left: 11px;
    }

    .buttons .contact:hover{
        background-color: #9d1c0f;
        /* opacity: 0.95; */
        color: #fff;
        text-decoration: none;
    }
    .buttons .phone:hover{
        background-color: #c0392b;
        color: #fff;
        text-decoration: none;
    }

</style>
<body>
  
<section id="agent_section">
<div class="container">
    <h2 class="top-heading">Top Agents dealing in flats in New Delhi</h2>
    <div class="row light-border">
        <div class="col-lg-12">
            <div class="row">
                <div class="col-10 shadow">
                    <!-- top -->
                    <div class="top-content">
                        <div class="img-box">
                            <img src="../proclee/assets/images/agent2.jpg" alt="">
                        </div>
                        <div class="company-info">
                            <h3 class="title">Sahyog Properties</h3>
                            <span class="person">Contact Person: Anil Marwaha Ji</span>
                            <span class="icon"><a href="#"><span><i class="fa-solid fa-location-dot"></i></span> see on map</a></span>
                        </div>
                    </div>
                    <!-- top -->

                    <!-- middle-->
                    <div class="middle-content">
                        <img src="../proclee/assets/images/agentseal.jpg" alt="">
                        <span class="agent-type">Crisil Certified<br>Gold Agent </span>
                        <div class="keys">
                            <img src="../proclee/assets/images/seal2.png" alt="">
                            <span class="certified-agent">CERTIFIED AGENTS</span>
                            <ul class="list-items">
                                <li><i class="fa-solid fa-check"></i>Trusted by Users</li>
                                <li><i class="fa-solid fa-check"></i>Genuine Listings</li>
                                <li><i class="fa-solid fa-check"></i>Market Expert</li>
                            </ul>
                        </div>
                    </div>
                    <!-- middle-->

                    <!-- bottom -->
                    <div class="bottom-content">
                        <!-- <ul class="d-flex"> -->
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Dealing In</div>
                                <div class="col-9 common-desc">TDI City Kundli, The New Town Kundli, TDI City Kundli, Tronica City, Pitampura, Sector-8</div>
                            </div>
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Properties For Sale</div>
                                <div class="col-9 common-desc">41 Flats | 3 Builder Floors | 27 Plots | 13 Industrial Buildings</div>
                            </div>
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Address</div>
                                <div class="col-9 common-desc">KD-301, Pitampura Near Kohat Enclave Metro Station, New Delhi, Delhi NCR</div>
                            </div>
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Sale Price Range</div>
                                <div class="col-9 common-desc">₹ 13.2 Lac to 5.25 Cr</div>
                            </div>
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Opearting Since</div>
                                <div class="col-9 common-desc">1992</div>
                            </div>
                    </div>
                    <!-- bottom -->

                    <!-- buttons -->
                    <div class="col-12">
                        <div class="buttons">
                            <a class="contact" href="#">Contact Now</a>
                            <a class="phone" href="#">View Phone No.</a>
                        </div>
                    </div>
                    <!-- buttons -->

                </div> <!-- wrapper column end -->
                <div class="col-10 shadow">
                    <!-- top -->
                    <div class="top-content">
                        <div class="img-box">
                            <img src="../proclee/assets/images/agent1.jpg" alt="">
                        </div>
                        <div class="company-info">
                            <h3 class="title">Partap Builders</h3>
                            <span class="person">Contact Person: Narayan Singh</span>
                            <span class="icon"><a href="#"><span><i class="fa-solid fa-location-dot"></i></span> see on map</a></span>
                        </div>
                    </div>
                    <!-- top -->

                    <!-- middle-->
                    <div class="middle-content">
                        <img src="../proclee/assets/images/agentseal.jpg" alt="">
                        <span class="agent-type">Crisil Certified<br>Gold Agent </span>
                        <div class="keys">
                            <img src="../proclee/assets/images/seal2.png" alt="">
                            <span class="certified-agent">CERTIFIED AGENTS</span>
                            <ul class="list-items">
                                <li><i class="fa-solid fa-check"></i>Trusted by Users</li>
                                <li><i class="fa-solid fa-check"></i>Genuine Listings</li>
                                <li><i class="fa-solid fa-check"></i>Market Expert</li>
                            </ul>
                        </div>
                    </div>
                    <!-- middle-->

                    <!-- bottom -->
                    <div class="bottom-content">
                        <!-- <ul class="d-flex"> -->
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Dealing In</div>
                                <div class="col-9 common-desc">TDI City Kundli, The New Town Kundli, TDI City Kundli, Tronica City, Pitampura, Sector-8</div>
                            </div>
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Properties For Sale</div>
                                <div class="col-9 common-desc">41 Flats | 3 Builder Floors | 27 Plots | 13 Industrial Buildings</div>
                            </div>
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Address</div>
                                <div class="col-9 common-desc">KD-301, Pitampura Near Kohat Enclave Metro Station, New Delhi, Delhi NCR</div>
                            </div>
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Sale Price Range</div>
                                <div class="col-9 common-desc">₹ 13.2 Lac to 5.25 Cr</div>
                            </div>
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Opearting Since</div>
                                <div class="col-9 common-desc">1992</div>
                            </div>
                    </div>
                    <!-- bottom -->

                    <!-- buttons -->
                    <div class="col-12">
                        <div class="buttons">
                            <a class="contact" href="#">Contact Now</a>
                            <a class="phone" href="#">View Phone No.</a>
                        </div>
                    </div>
                    <!-- buttons -->


                </div> <!-- wrapper column end -->
                <div class="col-10 shadow">
                    <!-- top -->
                    <div class="top-content">
                        <div class="img-box">
                            <img src="../proclee/assets/images/agent3.jpg" alt="">
                        </div>
                        <div class="company-info">
                            <h3 class="title">Shri Sidhdata Properties</h3>
                            <span class="person">Pranjal Singh</span>
                            <span class="icon"><a href="#"><span><i class="fa-solid fa-location-dot"></i></span> see on map</a></span>
                        </div>
                    </div>
                    <!-- top -->

                    <!-- middle-->
                    <div class="middle-content">
                        <img src="../proclee/assets/images/agentseal.jpg" alt="">
                        <span class="agent-type">Crisil Certified<br>Gold Agent </span>
                        <div class="keys">
                            <img src="../proclee/assets/images/seal2.png" alt="">
                            <span class="certified-agent">CERTIFIED AGENTS</span>
                            <ul class="list-items">
                                <li><i class="fa-solid fa-check"></i>Trusted by Users</li>
                                <li><i class="fa-solid fa-check"></i>Genuine Listings</li>
                                <li><i class="fa-solid fa-check"></i>Market Expert</li>
                            </ul>
                            <div class="call">
                                <img src="..proclee/assets/images/" alt="">
                            </div>
                        </div>
                    </div>
                    <!-- middle-->

                    <!-- bottom -->
                    <div class="bottom-content">
                        <!-- <ul class="d-flex"> -->
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Dealing In</div>
                                <div class="col-9 common-desc">TDI City Kundli, The New Town Kundli, TDI City Kundli, Tronica City, Pitampura, Sector-8</div>
                            </div>
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Properties For Sale</div>
                                <div class="col-9 common-desc">41 Flats | 3 Builder Floors | 27 Plots | 13 Industrial Buildings</div>
                            </div>
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Address</div>
                                <div class="col-9 common-desc">KD-301, Pitampura Near Kohat Enclave Metro Station, New Delhi, Delhi NCR</div>
                            </div>
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Sale Price Range</div>
                                <div class="col-9 common-desc">₹ 13.2 Lac to 5.25 Cr</div>
                            </div>
                            <div class="common-content">
                                <div class="col col-lg-2 common-title">Opearting Since</div>
                                <div class="col-9 common-desc">1992</div>
                            </div>
                    </div>
                    <!-- bottom -->

                    <!-- buttons -->
                    <div class="col-12">
                        <div class="buttons">
                            <a class="contact" href="#">Contact Now</a>
                            <a class="phone" href="#">View Phone No.</a>
                        </div>
                    </div>
                    <!-- buttons -->


                </div> <!-- wrapper column end -->
            </div><!-- wrapper row end -->
        </div>
    </div>
</div>
</section>

</body>
<?php
include('include/footer.php');
?>