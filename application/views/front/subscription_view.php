    <?php $this->load->view('front/header'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
        <title>Subscription Plans</title>
        <style>
            .header {
                text-align: center;
                padding: 40px; 20px;
            }
            .header h1 {
                font-size: 36px;
                margin: 0;
                color: #fff;
            }
            .header p {
                font-size: 16px;
                color: #bab9b9;
                margin-top:    10px;
            }
            .cards-wrapper {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 25px;
                padding: 20px;
                max-width: 80%;
                margin-left:10%;
            }
            .card-container {
                background-color: #DEF1F4;
                border-radius: 15px;
                overflow: hidden;
                box-shadow: 0 4px 20px rgba(0,0,0,0.1);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                display: flex;
                flex-direction: column;
            }
            .card-container .title-card {
                background: #03343b;
                color: white;
                padding: 15px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-size: 16px;
                font-weight: bold;
            }
            .card-container .title-card p {
                margin: 0;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            .card-container .card-content {
                padding: 20px;
                display: flex;
                flex-direction: column;
                gap: 15px;
                background-color: #DEF1F4;
            }
            .card-container .card-content .title {
                font-size: 24px;
                font-weight: 700;
                color: #03343b;
                margin: 0;
            }
            .card-container .card-content .plain {
                display: flex;
                align-items: baseline;
                gap: 10px;
                margin: 0;
            }
            .card-container .card-content .plain :nth-child(1) {
                font-size: 32px;
                font-weight: 700;
                color: #2980b9;
            }
            .card-container .card-content .plain :nth-child(2) {
                font-size: 18px;
                color: #666;
            }
            .card-container .card-content .description {
                font-size: 16px;
                color: #444;
                margin: 0;
                line-height: 1.5;
            }
            .card-container .card-content .card-btn {
                background: #0a475f;
                color: white;
                padding: 12px;
                border: none;
                border-radius: 8px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: background 0.3s ease, transform 0.2s ease;
            }
            .card-container .card-content .card-btn:hover {
                background: #0a475f;
                transform: translateY(-2px);
            }
            .card-container .card-content .card-btn:active {
                transform: translateY(0);
            }
            .card-container .card-content .card-separate {
                display: flex;
                align-items: center;
                gap: 10px;
                margin: 15px 0;
                color: #999;
                font-size: 14px;
            }
            .card-container .card-content .card-separate .separate {
                flex: 1;
                height: 1px;
                background-color: #ddd;
            }
            .card-container .card-content .card-list-features {
                display: flex;
                flex-direction: column;
                gap: 10px;
                font-size: 14px;
                color: #333;
            }
            .card-container .card-content .card-list-features .option {
                display: flex;
                align-items: center;
                gap: 8px;
            }
            .card-container .card-content .card-list-features .option svg {
                color: #2980b9;
            }
            .bonus-features {
                max-width: 1200px;
                padding: 20px;
                color: #bab9b9;
                text-align: center;
            }
            .bonus-features h2 {
                font-size: 24px;
                color: #fff;
                margin-bottom: 16px;
            }
            .bonus-features ul {
                list-style: none;
                padding: 0;
                display: flex;
                flex-direction: column;
                gap: 12px;
                font-size: 14px;
            }
            .bonus-features ul li {
                display: flex;
                align-items: center;
                gap: 8px;
                justify-content: center;
            }
            .bonus-features ul li svg {
                color: #78aafa;
            }
            @media (max-width: 1100px) {
                .cards-wrapper {
                    grid-template-columns: 1fr;
                }
            }
            p{
                margin: 0;
            }
                     .limited-time {
  display: inline-block;
  background: linear-gradient(45deg, #e74c3c, #ff7675);
  color: #fff;
  font-size: 13px;
  font-weight: bold;
  padding: 8px 16px;
  border-radius: 50px;
  animation: fancyPulse 2s infinite ease-in-out;
  margin-bottom: 12px;
  text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
  box-shadow: 0 4px 10px rgba(231, 76, 60, 0.4);
  letter-spacing: 1px;
  position: relative;
  overflow: hidden;
}

.limited-time::after {
  content: "";
  position: absolute;
  top: 0; left: -75%;
  width: 50%; height: 100%;
  background: rgba(255,255,255,0.2);
  transform: skewX(-25deg);
  animation: shine 3s infinite;
}

@keyframes fancyPulse {
  0%, 100% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.1);
  }
}

@keyframes shine {
  0% {
    left: -75%;
  }
  50% {
    left: 125%;
  }
  100% {
    left: 125%;
  }
}

.auction-box {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        padding: 20px;
        border-radius: 15px;
        font-family: 'Arial', sans-serif;
        max-width: 100%;
        margin: 20px 0;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.15);
        transition: box-shadow 0.3s ease, transform 0.3s ease;
    }

    .auction-box:hover {
        box-shadow: 0 16px 50px rgba(0, 0, 0, 0.2);
    }

    .auction-box h2 {
        color: black;
        font-size: 32px;
        font-weight: bold;
        text-align: center;
        margin-bottom: 40px;
        line-height: 1.3;
    }

        </style>
    </head> 
<body>


<div class="container"><div class="auction-box">
        <h2 >  Why Choose <span style="color:#007bff;">Proclee.com</span>?</h2>

        <div style="padding: 15px 20px; background-color: #ecf0f1; border-radius: 8px; margin-bottom: 25px;">
            <p style="color: #34495e; font-size: 20px; line-height: 1.6; text-align: center; font-weight: 600; margin: 0;">
                <span style="color: #c0392b;">Protect Your Life's Biggest Investment.</span>
            </p>
            <p style="color: #34495e; font-size: 18px; line-height: 1.6; text-align: center; margin: 5px 0 0 0;">
                Proclee.com is India's First & Only Complete Property Verification Portal.
            </p>
        </div>
        <div style="margin-bottom: 25px; text-align: left;">
            <p style="color: #555; font-size: 16px; line-height: 1.7;">
                We provide a comprehensive report that uncovers critical details, ensuring your peace of mind:
            </p>
            <ul style="list-style-type: disc; padding-left: 20px; margin-top: 15px;">
                <li style="color: #333; font-size: 16px; line-height: 1.6; margin-bottom: 10px;">
                    <strong style="color:rgb(0, 0, 0);">Legal Disputes:</strong> Dispute, mortgage, possession, documents lost and found and power of attorney notices
                </li>
                <li style="color: #333; font-size: 16px; line-height: 1.6; margin-bottom: 10px;">
                    <strong style="color:rgb(0, 0, 0);">Auctions/Property-Government Attachments:</strong> Uncover property all auctions and details of properties attached by Government.
                </li>
                <li style="color: #333; font-size: 16px; line-height: 1.6; margin-bottom: 10px;">
                    <strong style="color:rgb(0, 0, 0);">RERA Approvals:</strong> Verify property-wise verification with their registration certificate approvals.
                </li>
                <li style="color: #333; font-size: 16px; line-height: 1.6; margin-bottom: 10px;">
                    <strong style="color:rgb(0, 0, 0);">TNCP Approvals:</strong> TNCP property wise verification with approved layout attachment
                </li>
                <li style="color: #333; font-size: 16px; line-height: 1.6;">
                    <strong style="color:rgb(0, 0, 0);">Civil Court Cases:</strong> Discover any associated civil litigation.
                </li>
            </ul>
        </div>
        <p style="text-align: center; color: #34495e; font-size: 28px; font-weight: 600; margin-top: 30px;">
            Select a Subscription Plan That Matches Your Property Goals
        </p>
    </div>
</div>

   <div class="cards-wrapper">
        <div class="card-container">
            <div class="title-card">
                <p>STARTER</p>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M10.277 16.515c.005-.11.187-.154.24-.058c.254.45.686 1.111 1.177 1.412c.49.3 1.275.386 1.791.408c.11.005.154.186.058.24c-.45.254-1.111.686-1.412 1.176s-.386 1.276-.408 1.792c-.005.11-.187.153-.24.057c-.254-.45-.686-1.11-1.176-1.411s-1.276-.386-1.792-.408c-.11-.005-.153-.187-.057-.24c.45-.254 1.11-.686 1.411-1.177c.301-.49.386-1.276.408-1.791m8.215-1c-.008-.11-.2-.156-.257-.062c-.172.283-.421.623-.697.793s-.693.236-1.023.262c-.11.008-.155.2-.062.257c.283.172.624.42.793.697s.237.693.262 1.023c.009.11.2.155.258.061c.172-.282.42-.623.697-.792s.692-.237 1.022-.262c.11-.009.156-.2.062-.258c-.283-.172-.624-.42-.793-.697s-.236-.692-.262-1.022M14.704 4.002l-.242-.306c-.937-1.183-1.405-1.775-1.95-1.688c-.545.088-.806.796-1.327 2.213l-.134.366c-.149.403-.223.604-.364.752c-.143.148-.336.225-.724.38l-.353.141l-.248.1c-1.2.48-1.804.753-1.881 1.283c-.082.565.49 1.049 1.634 2.016l.296.25c.325.275.488.413.58.6c.094.187.107.403.134.835l.024.393c.093 1.52.14 2.28.634 2.542s1.108-.147 2.336-.966l.318-.212c.35-.233.524-.35.723-.381c.2-.032.402.024.806.136l.368.102c1.422.394 2.133.591 2.52.188c.388-.403.196-1.14-.19-2.613l-.099-.381c-.11-.419-.164-.628-.134-.835s.142-.389.365-.752l.203-.33c.786-1.276 1.179-1.914.924-2.426c-.254-.510-.987-.557-2.454-.648l-.379-.024c-.417-.026-.625-.039-.806-.135c-.18-.096-.314-.264-.58-.6m-5.869 9.324C6.698 14.37 4.919 16.024 4.248 18c-.752-4.707.292-7.747 1.965-9.637c.144.295.332.539.5.73c.35.396.852.82 1.362 1.251l.367.31l.17.145c.005.064.01.14.015.237l.03.485c.04.655.08 1.294.178 1.805"/>
                </svg>
            </div>
            <div class="card-content">
                <p class="title">Basic Plan</p>
                 <p class="plain">
    <span style="text-decoration: line-through; color: #999; font-size: 26px;">Rs.2,995</span>
        <span>/ month</span>

    <div>
        <span style="color: #27ae60; font-weight: bold; font-size: 24px;">Rs.1,165</span>
        <span>/ month</span>
                <div class="limited-time">🎉 Limited Time Discount!</div>

    </div>
</p>
            
                <p class="description">Perfect for first-time buyers and small-scale users</p>
                <button class="card-btn" data-plan-id="1" data-plan-name="Starter" data-amount="1165" data-duration="1">Sign Up with Starter Plan</button>
                <div class="card-separate">
                    <div class="separate"></div>
                    <p style="color:#0a475f">FEATURES</p>
                    <div class="separate"></div>
                </div>
                <div class="card-list-features">
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p><strong>Bonus features</strong></p>
                    </div>
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p>4 individual Reports <strong style="font-size:18px; color:#27ae60; margin-left: 8px;">
    <span style="text-decoration: line-through; color: #e74c3c; font-size:16px;">Rs.499</span>
    <span style="font-weight: bold; font-size:18px;">Rs.199</span> each
  </strong>
</p>
                    </div>
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p>1 Comprehensive  Property Report  <strong style="font-size:18px; color:#27ae60; margin-left: 8px;">
    <span style="text-decoration: line-through; color: #e74c3c; font-size:16px;">Rs.999</span>
    <span style="font-weight: bold; font-size:18px;">Rs.499</span> each
  </strong>
</p>
                    </div>
                    <!-- <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p  style="color: #2980B9;font-size:16px"><strong>Total Value : Rs.1,295</strong></p>
                    </div> -->
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p  style="color: #2980B9;font-size:16px"><strong>You Save : Rs.1830  (39% discount)</strong></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-container">
            <div class="title-card">
                <p>MOST POPULAR</p>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M10.277 16.515c.005-.11.187-.154.24-.058c.254.45.686 1.111 1.177 1.412c.49.3 1.275.386 1.791.408c.11.005.154.186.058.24c-.45.254-1.111.686-1.412 1.176s-.386 1.276-.408 1.792c-.005.11-.187.153-.24.057c-.254-.45-.686-1.11-1.176-1.411s-1.276-.386-1.792-.408c-.11-.005-.153-.187-.057-.24c.45-.254 1.11-.686 1.411-1.177c.301-.49.386-1.276.408-1.791m8.215-1c-.008-.11-.2-.156-.257-.062c-.172.283-.421.623-.697.793s-.693.236-1.023.262c-.11.008-.155.2-.062.257c.283.172.624.42.793.697s.237.693.262 1.023c.009.11.2.155.258.061c.172-.282.42-.623.697-.792s.692-.237 1.022-.262c.11-.009.156-.2.062-.258c-.283-.172-.624-.42-.793-.697s-.236-.692-.262-1.022M14.704 4.002l-.242-.306c-.937-1.183-1.405-1.775-1.95-1.688c-.545.088-.806.796-1.327 2.213l-.134.366c-.149.403-.223.604-.364.752c-.143.148-.336.225-.724.38l-.353.141l-.248.1c-1.2.48-1.804.753-1.881 1.283c-.082.565.49 1.049 1.634 2.016l.296.25c.325.275.488.413.58.6c.094.187.107.403.134.835l.024.393c.093 1.52.14 2.28.634 2.542s1.108-.147 2.336-.966l.318-.212c.35-.233.524-.35.723-.381c.2-.032.402.024.806.136l.368.102c1.422.394 2.133.591 2.52.188c.388-.403.196-1.14-.19-2.613l-.099-.381c-.11-.419-.164-.628-.134-.835s.142-.389.365-.752l.203-.33c.786-1.276 1.179-1.914.924-2.426c-.254-.510-.987-.557-2.454-.648l-.379-.024c-.417-.026-.625-.039-.806-.135c-.18-.096-.314-.264-.58-.6m-5.869 9.324C6.698 14.37 4.919 16.024 4.248 18c-.752-4.707.292-7.747 1.965-9.637c.144.295.332.539.5.73c.35.396.852.82 1.362 1.251l.367.31l.17.145c.005.064.01.14.015.237l.03.485c.04.655.08 1.294.178 1.805"/>
                </svg>
            </div>
            <div class="card-content">
                <p class="title">Silver Plan</p>
              <p class="plain">
    <span style="text-decoration: line-through; color: #999; font-size: 26px;">Rs.7,987</span>
        <span>/3 month</span>

    <div>
        <span style="color: #27ae60; font-weight: bold; font-size: 24px;">Rs.2,962</span>
        <span>/3 month</span>
                <div class="limited-time">🎉 Limited Time Discount!</div>

    </div>
</p>
                <p class="description">Ideal for broker, consultants & mid-level Investors</p>
                <button class="card-btn" data-plan-id="2" data-plan-name="Silver" data-amount="2962" data-duration="3">Sign Up with Silver Plan</button>
                <div class="card-separate">
                    <div class="separate"></div>
                    <p style="color:#0a475f">FEATURES</p>
                    <div class="separate"></div>
                </div>
                <div class="card-list-features">
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p><strong>Bonus features</strong></p>
                    </div>
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p style="font-size:16px; margin: 0;">
  10 individual Reports
  <strong style="font-size:18px; color:#27ae60; margin-left: 8px;">
    <span style="text-decoration: line-through; color: #e74c3c; font-size:16px;">Rs.499</span>
    <span style="font-weight: bold; font-size:18px;">Rs.199</span> each
  </strong>
</p>

                    </div>
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <!-- <p>3 Comprehensive  Property Report  <strong style="font-size:18px; color:#27ae60; margin-left: 8px;">
    <span style="text-decoration: line-through; color: #e74c3c; font-size:16px;">Rs.999</span>
    <span style="font-weight: bold; font-size:18px;">Rs.499</span> each
  </strong>
</p> -->
                          <p style="font-size:16px; margin: 0;">
  3 Comprehensive  Property Report
  <strong style="font-size:18px; color:#27ae60; margin-left: 8px;">
    <span style="text-decoration: line-through; color: #e74c3c; font-size:16px;">Rs.999</span>
    <span style="font-weight: bold; font-size:18px;">Rs.499</span> each
  </strong>
</p>
                    </div>
                    <!-- <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p  style="color: #2980B9;font-size:16px"><strong>Total Value : Rs.3,485</strong></p>
                    </div> -->
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p  style="color: #2980B9;font-size:16px"><strong>You Save :Rs.5025  (63% discount) </strong></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-container">
            <div class="title-card">
                <p>ADVANCED</p>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M10.277 16.515c.005-.11.187-.154.24-.058c.254.45.686 1.111 1.177 1.412c.49.3 1.275.386 1.791.408c.11.005.154.186.058.24c-.45.254-1.111.686-1.412 1.176s-.386 1.276-.408 1.792c-.005.11-.187.153-.24.057c-.254-.45-.686-1.11-1.176-1.411s-1.276-.386-1.792-.408c-.11-.005-.153-.187-.057-.24c.45-.254 1.11-.686 1.411-1.177c.301-.49.386-1.276.408-1.791m8.215-1c-.008-.11-.2-.156-.257-.062c-.172.283-.421.623-.697.793s-.693.236-1.023.262c-.11.008-.155.2-.062.257c.283.172.624.42.793.697s.237.693.262 1.023c.009.11.2.155.258.061c.172-.282.42-.623.697-.792s.692-.237 1.022-.262c.11-.009.156-.2.062-.258c-.283-.172-.624-.42-.793-.697s-.236-.692-.262-1.022M14.704 4.002l-.242-.306c-.937-1.183-1.405-1.775-1.95-1.688c-.545.088-.806.796-1.327 2.213l-.134.366c-.149.403-.223.604-.364.752c-.143.148-.336.225-.724.38l-.353.141l-.248.1c-1.2.48-1.804.753-1.881 1.283c-.082.565.49 1.049 1.634 2.016l.296.25c.325.275.488.413.58.6c.094.187.107.403.134.835l.024.393c.093 1.52.14 2.28.634 2.542s1.108-.147 2.336-.966l.318-.212c.35-.233.524-.35.723-.381c.2-.032.402.024.806.136l.368.102c1.422.394 2.133.591 2.52.188c.388-.403.196-1.14-.19-2.613l-.099-.381c-.11-.419-.164-.628-.134-.835s.142-.389.365-.752l.203-.33c.786-1.276 1.179-1.914.924-2.426c-.254-.510-.987-.557-2.454-.648l-.379-.024c-.417-.026-.625-.039-.806-.135c-.18-.096-.314-.264-.58-.6m-5.869 9.324C6.698 14.37 4.919 16.024 4.248 18c-.752-4.707.292-7.747 1.965-9.637c.144.295.332.539.5.73c.35.396.852.82 1.362 1.251l.367.31l.17.145c.005.064.01.14.015.237l.03.485c.04.655.08 1.294.178 1.805"/>
                </svg>
            </div>
            <div class="card-content">
                <p class="title">Golden Plan</p>
                   <p class="plain">
    <span style="text-decoration: line-through; color: #999; font-size: 26px;">Rs.14,975</span>
        <span>/ 6 month</span>

    <div>
        <span style="color: #27ae60; font-weight: bold; font-size: 24px;">Rs.5,227</span>
        <span>/ 6 month</span>
                <div class="limited-time">🎉 Limited Time Discount!</div>

    </div>
</p>
                <p class="description">For agencies, banks & professionals</p>
                <button class="card-btn" data-plan-id="3" data-plan-name="Golden" data-amount="5227" data-duration="6">Sign Up with Golden Plan</button>
                <div class="card-separate">
                    <div class="separate"></div>
                    <p style="color:#0a475f">FEATURES</p>
                    <div class="separate"></div>
                </div>
                <div class="card-list-features">
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p><strong>Bonus features</strong></p>
                    </div>
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p>20 individual Reports  <strong style="font-size:18px; color:#27ae60; margin-left: 8px;">
    <span style="text-decoration: line-through; color: #e74c3c; font-size:16px;">Rs.499</span>
    <span style="font-weight: bold; font-size:18px;">Rs.199</span> each
  </strong>
</p>
                    </div>
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p>5 Comprehensive  Property Reports  <strong style="font-size:18px; color:#27ae60; margin-left: 8px;">
    <span style="text-decoration: line-through; color: #e74c3c; font-size:16px;">Rs.999</span>
    <span style="font-weight: bold; font-size:18px;">Rs.499</span> each
  </strong>
</p>
                    </div>
                    <!-- <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p  style="color: #2980B9;font-size:16px"><strong>Total Value : Rs.6,970</strong></p>
                    </div> -->
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p  style="color: #2980B9;font-size:16px"><strong>You Save :Rs.9,748  (65% discount)</strong></p>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-container">
            <div class="title-card">
                <p>PREMIUM</p>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M10.277 16.515c.005-.11.187-.154.24-.058c.254.45.686 1.111 1.177 1.412c.49.3 1.275.386 1.791.408c.11.005.154.186.058.24c-.45.254-1.111.686-1.412 1.176s-.386 1.276-.408 1.792c-.005.11-.187.153-.24.057c-.254-.45-.686-1.11-1.176-1.411s-1.276-.386-1.792-.408c-.11-.005-.153-.187-.057-.24c.45-.254 1.11-.686 1.411-1.177c.301-.49.386-1.276.408-1.791m8.215-1c-.008-.11-.2-.156-.257-.062c-.172.283-.421.623-.697.793s-.693.236-1.023.262c-.11.008-.155.2-.062.257c.283.172.624.42.793.697s.237.693.262 1.023c.009.11.2.155.258.061c.172-.282.42-.623.697-.792s.692-.237 1.022-.262c.11-.009.156-.2.062-.258c-.283-.172-.624-.42-.793-.697s-.236-.692-.262-1.022M14.704 4.002l-.242-.306c-.937-1.183-1.405-1.775-1.95-1.688c-.545.088-.806.796-1.327 2.213l-.134.366c-.149.403-.223.604-.364.752c-.143.148-.336.225-.724.38l-.353.141l-.248.1c-1.2.48-1.804.753-1.881 1.283c-.082.565.49 1.049 1.634 2.016l.296.25c.325.275.488.413.58.6c.094.187.107.403.134.835l.024.393c.093 1.52.14 2.28.634 2.542s1.108-.147 2.336-.966l.318-.212c.35-.233.524-.35.723-.381c.2-.032.402.024.806.136l.368.102c1.422.394 2.133.591 2.20 .188c.388-.403.196-1.14-.19-2.613l-.099-.381c-.11-.419-.164-.628-.134-.835s.142-.389.365-.752l.203-.33c.786-1.276 1.179-1.914.924-2.426c-.254-.510-.987-.557-2.454-.648l-.379-.024c-.417-.026-.625-.039-.806-.135c-.18-.096-.314-.264-.58-.6m-5.869 9.324C6.698 14.37 4.919 16.024 4.248 18c-.752-4.707.292-7.747 1.965-9.637c.144.295.332.539.5.73c.35.396.852.82 1.362 1.251l.367.31l.17.145c.005.064.01.14.015.237l.03.485c.04.655.08 1.294.178 1.805"/>
                </svg>
            </div>
            <div class="card-content">
                <p class="title">Platinum Plan</p>
                   <p class="plain">
    <span style="text-decoration: line-through; color: #999; font-size: 26px;">Rs.29,950</span>
        <span>/12 month</span>

    <div>
        <span style="color: #27ae60; font-weight: bold; font-size: 24px;">Rs.9,061</span>
        <span>/ 12 month</span>
                <div class="limited-time">🎉 Limited Time Discount!</div>

    </div>
</p>
                <p class="description">Best for institutions, legal teams & high-volume realtors</p>
                <button class="card-btn" data-plan-id="4" data-plan-name="Platinum" data-amount="9061" data-duration="12">Sign Up with Platinum Plan</button>
                <div class="card-separate">
                    <div class="separate"></div>
                    <p style="color:#0a475f">FEATURES</p>
                    <div class="separate"></div>
                </div>
                <div class="card-list-features">
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p><strong>Bonus features</strong></p>
                    </div>
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p>40 individual Reports  <strong style="font-size:18px; color:#27ae60; margin-left: 8px;">
    <span style="text-decoration: line-through; color: #e74c3c; font-size:16px;">Rs.499</span>
    <span style="font-weight: bold; font-size:18px;">Rs.199</span> each
  </strong>
</p>
                    </div>
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p>10 Comprehensive  Property Reports  <strong style="font-size:18px; color:#27ae60; margin-left: 8px;">
    <span style="text-decoration: line-through; color: #e74c3c; font-size:16px;">Rs.999</span>
    <span style="font-weight: bold; font-size:18px;">Rs.499</span> each
  </strong>
</p>
                    </div>
                    <!-- <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p style="color: #2980B9;font-size:16px"><strong>Total value: Rs.13,940</strong></p>
                    </div> -->
                    <div class="option">
                        <svg viewBox="0 0 24 24" height="14" width="14" xmlns="http://www.w3.org/2000/svg">
                            <g stroke-width="2" stroke-linejoin="round" stroke-linecap="round" stroke="currentColor" fill="none">
                                <rect rx="4" y="3" x="3" height="18" width="18"></rect>
                                <path d="m9 12l2.25 2L15 10"></path>
                            </g>
                        </svg>
                        <p style="color: #2980B9;font-size:16px"><strong>You Save : Rs.20,889  (70% discount)</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div style="font-family: 'Roboto', sans-serif; max-width: 100%; margin: 40px auto; padding: 30px; background-color: #eef4f8; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; color: #1c2a41; margin-bottom: 40px; font-size: 34px; font-weight: 700;">
        <span style="color: #007bff;">Bonus Features</span> Included in All Plans 
        <br><span style="font-size: 26px; color:#fab550; display: block; margin-top: 10px; font-weight: 900;">Absolutely Free</span>
    </h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 10px;">
        
        <!-- Property Laws -->
        <a href="<?= base_url('legal/act-laws') ?>" style="text-decoration: none;">
            <div style="background-color: #fff; padding: 25px; border-radius: 15px;min-height: 265px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center; border-bottom: 4px solid #007bff; transition: transform 0.2s;">
                <span style="font-size: 45px; color: #007bff; display: block; margin-bottom: 15px;">📚</span>
                <h3 style="color: #1c2a41; margin: 0 0 10px 0; font-size: 22px; font-weight: 600;">Property Acts And Bylaws Downloadable</h3>
                <p style="color: rgb(52, 147, 255);margin: 0; font-size: 16px;">(Central & State)</p>
            </div>
        </a>

        <!-- Legal Formats -->
        <a href="<?= base_url('legal/legalformat') ?>" style="text-decoration: none;">
            <div style="background-color: #fff; padding: 25px; border-radius: 15px; min-height: 265px;box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center; border-bottom: 4px solid #e83e8c;">
                <span style="font-size: 45px; color: #e83e8c; display: block; margin-bottom: 15px;">📝</span>
                <h3 style="color: #1c2a41; margin: 0 0 10px 0; font-size: 22px; font-weight: 600;">Ready-Made Legal Formats</h3>
                <p style="color: rgb(52, 147, 255); margin: 0; font-size: 16px;">Affidavits Sale/Lease Deeds, Agreements, Power of Attorney, Legal Notices</p>
            </div>
        </a>

        <!-- Directories -->
       <div style="background-color: #fff; padding: 25px; border-radius: 15px; box-shadow:min-height: 265px; 0 4px 15px rgba(0,0,0,0.08); text-align: center; border-bottom: 4px solid #ffc107;">
    <span style="font-size: 45px; color: #ffc107; display: block; margin-bottom: 15px;">👤</span>
    <h3 style="color: #1c2a41; margin: 0 0 15px 0; font-size: 22px; font-weight: 600;">Directories of:</h3>
    <ul style="list-style: none; padding: 0; margin: 0; text-align: center;">
        <li style="margin-bottom: 8px;">
            <a href="<?= base_url('legal/advocate') ?>" style="color: rgb(52, 147, 255); font-size: 16px; text-decoration: none;">
                Property Advocates
            </a>
        </li>
        <li style="margin-bottom: 8px;">
            <a href="<?= base_url('legal/loan-consultant') ?>" style="color:rgb(52, 147, 255); font-size: 16px; text-decoration: none;">
                Loan Consultants
            </a>
        </li>
        <li>
            <a href="<?= base_url('legal/real-estate') ?>" style="color: rgb(52, 147, 255); font-size: 16px; text-decoration: none;">
                Trusted Property Brokers
            </a>
        </li>
    </ul>
</div>


        <!-- Blogs -->
        <a href="<?= base_url('blog') ?>" style="text-decoration: none;">
            <div style="background-color: #fff; padding: 25px; border-radius: 15px; min-height: 265px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center; border-bottom: 4px solid #6610f2;">
                <span style="font-size: 45px; color: #6610f2; display: block; margin-bottom: 15px;">📰</span>
                <h3 style="color: #1c2a41; margin: 0 0 10px 0; font-size: 22px; font-weight: 600;">Expert Blogs on Real Estate & Vastu.</h3>
                <p style="color: rgb(52, 147, 255); margin: 0; font-size: 16px;">From Property to Positivity</p>
            </div>
        </a>

        <!-- Property News -->
        <a href="<?= base_url('all-property-news') ?>" style="text-decoration: none;">
            <div style="background-color: #fff; padding: 25px; border-radius: 15px;min-height: 265px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center; border-bottom: 4px solid #20c997;">
                <span style="font-size: 45px; color: #20c997; display: block; margin-bottom: 15px;">🏠</span>
                <h3 style="color: #1c2a41; margin: 0 0 10px 0; font-size: 22px; font-weight: 600;">Real estate/property news</h3>
                <p style="color: rgb(52, 147, 255); margin: 0; font-size: 16px;">Stay Updated, Stay Protected</p>
            </div>
        </a>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        // Add this script to your page (e.g., in subscription_view.php or the relevant view)
    $(document).on('click', '.center-text', function() {
        var pn_id = $(this).data('id');
        $.ajax({
            url: '<?php echo base_url('subscription/increment_free_payment_used'); ?>',
            type: 'POST',
            data: {
                pn_id: pn_id,
                '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    // Allow bypass (e.g., unlock the notice)
                    alert('Unlocked! You have used ' + response.used + ' out of ' + response.limit + ' free unlocks.');
                    // You can trigger your unlock logic here
                } else {
                    alert(response.message);
                    // Optionally, disable further clicks or update UI
                }
            },
            error: function() {
                alert('Error processing your request.');
            }
        });
    });

    $(document).ready(function() {
        $('.card-btn').click(function() {
            // Check if user is logged in by verifying session data
        var isLoggedIn = "<?php echo $this->session->userdata('userLoginName') ? 'true' : 'false'; ?>";

        if (isLoggedIn === 'false') {
    Swal.fire({
        icon: 'warning',
        title: 'Login Required',
        text: 'Please log in to proceed with the subscription.',
        confirmButtonText: 'Go to Login',
        confirmButtonColor: '#3085d6'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?php echo base_url('user-login'); ?>';
        }
    });
    return;
}

            var planId = $(this).data('plan-id');
            var planName = $(this).data('plan-name');
            var planAmount = 1165; // Default Rs.1165
            if (planId == 2) planAmount = 2962;
            else if (planId == 3) planAmount = 5227;
            else if (planId == 4) planAmount = 9061;

            // 1. First, create Razorpay order via AJAX
            $.ajax({
                url: '<?php echo base_url('welcome/RazorPayOrder'); ?>',
                type: 'POST',
                data: {
                    amount: planAmount * 100, // in paise
                    plan_id: planId,
                    '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                },
                dataType: 'json',
                success: function(order) {
                    if (order && order.id) {
                        // 2. Open Razorpay modal with order_id
                        var options = {
                            "key": "<?= RAZOR_PAY_KEY_ID ?>", // Replace with your Razorpay Key ID
                            "amount": planAmount * 100,
                            "currency": "INR",
                            "name": "Proclee Subscription",
                            "description": planName + " Plan Subscription",
                            "order_id": order.id, // Razorpay order_id from backend
                            "handler": function (response){
                                // 3. On payment success, call your subscribe API
                                $.ajax({
                                    url: '<?php echo base_url('subscription/subscribe'); ?>',
                                    type: 'POST',
                                    data: {
                                        plan_id: planId,
                                        razorpay_payment_id: response.razorpay_payment_id,
                                        razorpay_order_id: response.razorpay_order_id,
                                        razorpay_signature: response.razorpay_signature,
                                        '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'
                                    },
                                    dataType: 'json',
                                    success: function(res) {
                                    //    console.log(res);
                                        if (res.status === 'success') {
                                            alert('Subscription successful! ' + res.message);
                                            location.reload();
                                        } else {
                                            alert('Subscription failed: ' + res.message);
                                        }
                                    },
                                    error: function() {
                                        alert('Error while subscribing. Please contact support.');
                                    }
                                });
                            },
                            "prefill": {
                                "name": "<?= $this->session->userdata('userLoginName'); ?>",
                                "email": "<?= $this->session->userdata('userLoginEmail'); ?>"
                            },
                            "theme": {
                                "color": "#3399cc"
                            }
                        };
                        var rzp = new Razorpay(options);
                        rzp.open();
                    } else {
                        alert('Could not initiate payment. Please try again.');
                    }
                },
                error: function() {
                    alert('Error creating payment order. Please try again.');
                }
            });
        });
    });
    </script>
    <?php $this->load->view('front/footer'); ?>
</body>
</html>