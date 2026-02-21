<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Proclee - Bank Auction Posting</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root {
    --primary-color: #6366f1; /* Indigo 500 */
    --primary-dark: #3b82f6; /* Sky 500 */
    --accent-color: #93c5fd; /* Light Sky */
    --text-dark: #000000ff;
    --text-light: #4b4b4bff;
    --border-color: #e0e7ff;
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
    --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
}

/* Global Styles */
* { box-sizing: border-box; }
body {
    background: linear-gradient(135deg, #f0f4ff 0%, #e0f2fe 100%);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 0; padding: 0; color: var(--text-dark);
}

/* Header Section */
.header-section {
    background: linear-gradient(135deg, #afb0c5ff 0%, #272525ff 50%, #8ca2bbff 100%);
    color: white;
    padding: 80px 20px 120px 20px;
    text-align: center;
}
.header-section h1, .header-section h2 { font-size: clamp(32px, 5vw, 38px); font-weight: 700; margin-bottom: 20px; line-height:1.2; }
.header-section p { font-size: clamp(16px, 3vw, 18px); opacity: 0.95; max-width: 800px; margin:0 auto; font-weight: 300; }

/* Cards Section */
.cards-container { margin-top: 20px; padding: 0 15px 30px 15px; }
.cards-heading-section { padding: 20px 15px; text-align: center; }
.cards-heading { font-size: clamp(28px, 4vw, 36px); font-weight:700; margin-bottom: 10px; color: var(--text-dark); }
.cards-subheading { font-size: clamp(14px,2.5vw,16px); color: var(--text-light); max-width:700px; margin:0 auto; line-height:1.6; }

.big-card { background:white; padding:30px 25px; border-radius:20px; box-shadow: var(--shadow-xl); border:1px solid var(--border-color); margin-bottom:20px; }
.card-row { display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:20px; margin-bottom:20px; }

.small-card { background: white; border:2px solid var(--border-color); padding:25px 20px; border-radius:16px; text-align:center; transition: all 0.3s; }
.small-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-lg); border-color: var(--primary-color); }
.small-card .card-icon { font-size:2.2rem; margin-bottom:12px; }
.small-card .card-title { font-weight:700; font-size:18px; margin-bottom:10px; color:var(--text-dark); }
.small-card .card-text { font-size:14px; color:var(--text-light); line-height:1.5; }

.extra-card {  background: linear-gradient(135deg, #7f7ffaff 0%, #747272ff 50%, #78b7ffff 100%);, var(--accent-color) 100%); color:white; padding:25px 20px; border-radius:16px; box-shadow: var(--shadow-lg); text-align:center; margin-top:15px; }
.extra-card h5 { font-weight:700; font-size:18px; margin-bottom:12px; }
.extra-card p { font-size:14px; line-height:1.5; }

/* Auction Form */
.auction-form { background:white; padding:40px 30px; border-radius:16px; box-shadow:var(--shadow-xl); margin:20px auto 50px auto; max-width:600px; border:1px solid var(--border-color); }
.auction-form h4 { text-align:center; margin-bottom:30px; color:var(--text-dark); font-weight:700; font-size:24px; }
.form-label { font-weight:600; color:var(--text-dark); margin-bottom:6px; font-size:14px; text-transform:uppercase; letter-spacing:0.5px; }
.form-control { border:2px solid var(--border-color); border-radius:12px; padding:10px 15px; font-size:16px; transition: all 0.3s; background:#fafbfc; width:100%; box-sizing:border-box; }
.form-control:focus { border-color:var(--primary-color); box-shadow:0 0 0 3px rgba(99,102,241,0.2); background:white; }

/* Buttons same width as input */
.btn-gradient { 
   background: linear-gradient(135deg, #afb0c5ff 0%, #272525ff 50%, #8ca2bbff 100%);
    border:none; color:white;
       color: #fff !important;   /* ✅ Force white text */
    padding:10px 15px;
    border-radius:12px; font-weight:700; font-size:16px;
    width:100%; box-sizing:border-box;
    position: relative;
    transition: all 0.3s ease;
   
}
.btn-gradient:hover { transform:translateY(-2px); background:linear-gradient(135deg, var(--primary-dark) 0%, #4338ca 100%); }

/* Added loading spinner styles */
.btn-gradient.loading {
    pointer-events: none;
    opacity: 0.8;
}

.btn-gradient .spinner {
    display: none;
    width: 16px;
    height: 16px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-top: 2px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
    margin-right: 8px;
}

.btn-gradient.loading .spinner {
    display: inline-block;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.auction-form button { width:100%; box-sizing:border-box; }

#otp-msg, #auction-msg { font-weight:600; text-align:center; margin-bottom:15px; padding:10px; border-radius:8px; font-size:14px; }
.text-success { background:#dcfce7; color:#166534; border:1px solid #bbf7d0; }
.text-danger { background:#fef2f2; color:#dc2626; border:1px solid #fecaca; }

.footer { background:#111827; color:#f1f5f9; padding:30px 20px; text-align:center; font-size:14px; }

.mobile-view { display: none; }
.desktop-view { display: block; }

.unique-list {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
    list-style-type: disc;
    margin: 10px 0;
    padding-left: 20px;
    text-align: left;
}

/* File Input Row */
.file-input-row .file-input { flex: 1; border: 2px solid var(--border-color); border-radius: 12px; padding: 8px 12px; background: #fafbfc; font-size: 15px; }
.file-input-row .add-file-btn, .file-input-row .remove-file-btn { width: 32px; height: 32px; padding: 0; border-radius: 50%; font-weight: bold; line-height: 1; text-align: center; }
.file-input-row .add-file-btn { background: #198754; color: #fff; border: none; }
.file-input-row .remove-file-btn { background: #dc3545; color: #fff; border: none; }


/* Modal Backdrop */
.modal-backdrop.show {
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(5px);
}

/* Modal Dialog */
#successModal .modal-dialog {
    max-width: 600px; /* Increased width for web view */
    margin: 2rem auto;
}

/* Modal Content */
#successModal .modal-content {
    border: none;
    border-radius: 20px;
    background: #ffffff;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    overflow: hidden;
    transform: scale(0.8) translateY(-30px);
    opacity: 0;
    transition: all 0.4s ease-out;
}

#successModal.show .modal-content {
    transform: scale(1) translateY(0);
    opacity: 1;
}

/* Modal Header */
#successModal .modal-header {
    background: #e0f7fa; /* Light aqua background */
    border: none;
    padding: 2.5rem 2rem 1.5rem 2rem;
    text-align: center;
    position: relative;
}

/* Close Button */
#successModal .modal-header .btn-close {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(0, 0, 0, 0.1); /* Darker background for visibility on light header */
    border-radius: 50%;
    width: 35px;
    height: 35px;
    opacity: 1;
    font-size: 12px;
    transition: all 0.3s ease;
}

#successModal .modal-header .btn-close:hover {
    background: rgba(0, 0, 0, 0.2);
    transform: scale(1.1);
}

#successModal .modal-header .btn-close::before {
    content: "×";
    color: #333333; /* Dark color for visibility */
    font-size: 20px;
    font-weight: bold;
    line-height: 1;
}

/* Success Icon */
.success-icon {
    width: 90px;
    height: 90px;
    background: rgba(34, 197, 94, 0.15); /* Green tint to match new header */
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 1.5rem auto;
    position: relative;
    animation: bounceIn 0.8s ease-out;
}

.success-icon::before {
    content: '';
    position: absolute;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: rgba(34, 197, 94, 0.1);
    animation: pulse 2s infinite;
}

/* Checkmark using CSS */
.checkmark {
    width: 45px;
    height: 45px;
    position: relative;
    z-index: 1;
}

.checkmark::before {
    content: '';
    position: absolute;
    width: 20px;
    height: 10px;
    border: 4px solid #22c55e; /* Green checkmark for better contrast */
    border-top: none;
    border-right: none;
    transform: rotate(-45deg);
    left: 50%;
    top: 50%;
    margin-left: -10px;
    margin-top: -8px;
    animation: checkmarkDraw 0.6s ease-in-out 0.3s both;
}

/* Modal Title */
#successModal .modal-title {
    color: #1a202c; /* Dark text color for light header */
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0;
    text-align: center; /* Ensure title stays centered */
    width: 100%;
}

/* Modal Body */
#successModal .modal-body {
    padding: 2rem;
    text-align: center;
    background: #ffffff;
}

#successModal .modal-body p {
    font-size: 1.1rem;
    line-height: 1.7;
    color: #374151;
    margin: 0;
    font-weight: 400;
}

#successModal .modal-body a {
    color: #22c55e;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

#successModal .modal-body a:hover {
    color: #16a34a;
    text-decoration: underline;
}

/* Modal Footer */
#successModal .modal-footer {
    background: #f9fafb;
    border: none;
    padding: 1.5rem 2rem;
    justify-content: center;
}

#successModal .modal-footer .btn {
    background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
    border: none;
    color: white;
    padding: 12px 30px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    min-width: 120px;
}

#successModal .modal-footer .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(99, 102, 241, 0.4);
    background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
}

/* Animations */
@keyframes bounceIn {
    0% {
        transform: scale(0.3);
        opacity: 0;
    }
    50% {
        transform: scale(1.05);
    }
    70% {
        transform: scale(0.9);
    }
    100% {
        transform: scale(1);
        opacity: 1;
    }
}

@keyframes pulse {
    0% {
        transform: scale(1);
        opacity: 0.8;
    }
    50% {
        transform: scale(1.1);
        opacity: 0.4;
    }
    100% {
        transform: scale(1);
        opacity: 0.8;
    }
}

@keyframes checkmarkDraw {
    0% {
        width: 0;
        height: 0;
        opacity: 0;
    }
    50% {
        width: 20px;
        height: 0;
        opacity: 1;
    }
    100% {
        width: 20px;
        height: 10px;
        opacity: 1;
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .mobile-view { display: block; }
    .desktop-view { display: none; }
    
    /* Modal Responsive */
    #successModal .modal-dialog {
        max-width: 90%;
        margin: 1rem auto;
    }
    
    #successModal .modal-header {
        padding: 2rem 1.5rem 1rem 1.5rem;
    }
    
    .success-icon {
        width: 70px;
        height: 70px;
    }
    
    .checkmark {
        width: 35px;
        height: 35px;
    }
    
    .checkmark::before {
        width: 16px;
        height: 8px;
        border-width: 3px;
        margin-left: -8px;
        margin-top: -6px;
    }
    
    #successModal .modal-title {
        font-size: 1.5rem;
    }
    
    #successModal .modal-body {
        padding: 1.5rem;
    }
    
    #successModal .modal-body p {
        font-size: 1rem;
    }
    
    #successModal .modal-footer {
        padding: 1rem 1.5rem;
    }
    
    #successModal .modal-footer .btn {
        padding: 10px 25px;
        font-size: 0.9rem;
    }
}

/* Extra small devices */
@media (max-width:480px){
    .small-card { padding:12px; }
    .small-card .card-icon { font-size:1.5rem; }
    .small-card .card-title { font-size:14px; }
    .small-card .card-text { font-size:12px; }
    .extra-card { padding:15px; }
    .auction-form { padding:25px 15px; }
    .auction-form h4 { font-size:18px; }
    
    /* Extra small modal adjustments */
    #successModal .modal-dialog {
        max-width: 95%;
        margin: 0.5rem auto;
    }
    
    .success-icon {
        width: 60px;
        height: 60px;
        margin-bottom: 1rem;
    }
    
    .checkmark {
        width: 30px;
        height: 30px;
    }
    
    .checkmark::before {
        width: 14px;
        height: 7px;
        border-width: 2.5px;
        margin-left: -7px;
        margin-top: -5px;
    }
    
    #successModal .modal-title {
        font-size: 1.3rem;
    }
    
    #successModal .modal-body p {
        font-size: 0.9rem;
    }
    
    #successModal .modal-header .btn-close {
        width: 30px;
        height: 30px;
        top: 12px;
        right: 12px;
    }
    
    #successModal .modal-header .btn-close::before {
        font-size: 18px;
    }
}
</style>
</head>
<body>
<?php $this->load->view('front/header'); ?>

<!-- Header -->
<div class="header-section">
    <h2>Proclee.com – Direct Auction Posting for Banks & Financial Institutions</h2>
    <p>Post your Auction Notices absolutely FREE, at one click. Faster, simpler, and more effective for lenders.</p>
</div>

<!-- Cards Section -->
<div class="container cards-container">
    <div class="cards-heading-section">
        <div class="cards-heading">Why Choose Proclee.com for Auction Postings?</div>
        <div class="cards-subheading">Discover the advantages that make Proclee.com the preferred choice for banks and financial institutions</div>
    </div>
    <div class="big-card">
        <div class="card-row">
            <div class="small-card"><div class="card-icon">🎁</div><div class="card-title">Free & Instant Posting</div><div class="card-text">Banks can upload auction notices directly in one click.</div></div>
            <div class="small-card"><div class="card-icon">📱</div><div class="card-title">Area-Wise Mobile Alerts</div><div class="card-text">Verified customers receive instant alerts based on location.</div></div>
            <div class="small-card"><div class="card-icon">📈</div><div class="card-title">Higher Visibility</div><div class="card-text">Connect auctions directly with potential buyers.</div></div>
            <div class="small-card"><div class="card-icon">🚀</div><div class="card-title">Simplified Experience</div><div class="card-text">Post auctions quickly and customers can filter properties.</div></div>
            <div class="small-card"><div class="card-icon">🛡️</div><div class="card-title">Trusted & Transparent</div><div class="card-text">Verified alerts ensure transparency and trust for buyers.</div></div>
        </div>
        
        <!-- Mobile View -->
        <div class="extra-card mobile-view">
            <h5 style="color:#000000ff; margin-bottom:15px;">
                What Makes Proclee.com Unique?
            </h5>
            <p>
                Free auction posting, tailored alerts, district-wise filtering, and user-friendly platform for both institutions and buyers.
            </p>
        </div>

        <!-- Desktop/Web View -->
        <div class="extra-card desktop-view" style="text-align:center;">
            <h3 style="color:#000000ff; margin-bottom:15px;">
                What Makes Proclee.com Unique?
            </h3>
            <ul class="unique-list">
                <li>Free auction posting</li>
                <li>Tailored alerts</li>
                <li>District-wise filtering</li>
                <li>User-friendly platform for both institutions and buyers</li>
            </ul>
        </div>
    </div>
</div>

<!-- Auction Form -->
<div class="container">
    <div class="auction-form">
        <h4>Bank & Financial Institution – Auction Posting</h4>
        <div id="otp-section">
            <div id="otp-msg"></div>
            <form id="send-otp-form">
                <div class="mb-3"><label class="form-label">Authorized Person Name</label><input type="text" name="authorized_person_name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Mobile No</label><input type="text" name="mobile_no" class="form-control" maxlength="10" required pattern="\d{10}" title="Enter valid 10-digit mobile number"></div>
                <!-- Added spinner element to Send OTP button -->
                <button type="submit" class="btn btn-gradient">
                    <span class="spinner"></span>
                    <span class="button-text">Send OTP</span>
                </button>
            </form>
            <form id="verify-otp-form" style="display:none;" class="mt-3">
                <div class="mb-3"><label class="form-label">Enter OTP</label><input type="text" name="otp_verify" class="form-control" required></div>
                <!-- Added spinner element to Verify OTP button -->
                <button type="submit" class="btn btn-gradient">
                    <span class="spinner"></span>
                    <span class="button-text">Verify OTP</span>
                </button>
            </form>
        </div>

        <div id="auction-form-section" style="display:none;" class="mt-3">
            <form id="auction-form" enctype="multipart/form-data">
                <div class="mb-3"><label class="form-label">Bank / NBFC Name</label><input type="text" name="bank_name" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>

                <!-- Dynamic File Inputs -->
                <div id="file-inputs-container">
                    <div class="mb-3 file-input-row d-flex align-items-center gap-2">
                        <input type="file" name="auction_files[]" class="form-control file-input" required>
                        <button type="button" class="btn btn-sm add-file-btn" title="Add another file">+</button>
                    </div>
                </div>

                <!-- Added spinner element to Submit button -->
                <button type="submit" class="btn btn-gradient mt-2">
                    <span class="spinner"></span>
                    <span class="button-text">Submit</span>
                </button>
            </form>
        </div>

        <div id="auction-msg" class="mt-3"></div>
    </div>
</div>

<!-- Footer -->
<?php $this->load->view('front/footer'); ?>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg">

      <!-- Close button only (aligned right, no header spacing) -->
      <div class="d-flex justify-content-end p-2">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

<!-- Body -->
<div class="modal-body text-center pt-0">

  <!-- ✅ Checkmark + Heading Together -->
  <div class="d-flex align-items-center justify-content-center mb-3">
    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="#28a745" viewBox="0 0 16 16" class="me-2">
      <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zM6.97 
      11.03a.75.75 0 0 0 1.07 0l3.992-3.992a.75.75 
      0 1 0-1.06-1.06L7.5 9.439 5.53 
      7.47a.75.75 0 0 0-1.06 1.06l2.5 2.5z"/>
    </svg>
    <h5 class="fw-bold mb-0">Thank you For Choosing Proclee.com</h5>
  </div>

  <p class="mt-2">
    Your auction notice has been submitted successfully. Interested buyers are instantly notified via 
    <strong>Email</strong> and <strong>WhatsApp</strong>, based on their preferred area and purchase price range.
    <br><br>
    For detailed auction insights and comprehensive property verification <br> visit 👉 
    <a href="https://www.proclee.com/" target="_blank">Proclee.com</a>.
  </p>
</div>

<!-- Footer -->
<div class="modal-footer border-0 py-2">
  <button type="button" class="btn btn-success btn-sm px-3" data-bs-dismiss="modal">
    Close
  </button>
</div>


    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function(){
    function showButtonLoading(button, loadingText) {
        button.addClass('loading');
        button.find('.button-text').text(loadingText);
        button.prop('disabled', true);
    }
    
    function hideButtonLoading(button, originalText) {
        button.removeClass('loading');
        button.find('.button-text').text(originalText);
        button.prop('disabled', false);
    }

    // Send OTP
    $('#send-otp-form').submit(function(e){
        e.preventDefault();
        var $button = $(this).find('button[type="submit"]');
        var originalText = $button.find('.button-text').text();
        
        showButtonLoading($button, 'Sending...');
        
        $.post('<?php echo site_url("BankAuctionController/send_otp"); ?>', $(this).serialize(), function(res){
            res = JSON.parse(res);
            if(res.status){
                $('#otp-msg').html(res.message).removeClass('text-danger').addClass('text-success');
                $('#send-otp-form').hide(); $('#verify-otp-form').show();
            }
        }).fail(function() {
            $('#otp-msg').html('Error sending OTP. Please try again.').removeClass('text-success').addClass('text-danger');
        }).always(function() {
            hideButtonLoading($button, originalText);
        });
    });

    // Verify OTP
    $('#verify-otp-form').submit(function(e){
        e.preventDefault();
        var $button = $(this).find('button[type="submit"]');
        var originalText = $button.find('.button-text').text();
        
        showButtonLoading($button, 'Verifying...');
        
        let otp = $('input[name="otp_verify"]').val();
        $.post('<?php echo site_url("BankAuctionController/verify_otp"); ?>', {otp_verify:otp}, function(res){
            res = JSON.parse(res);
            if(res.status){
                $('#otp-msg').html(res.message).removeClass('text-danger').addClass('text-success');
                $('#verify-otp-form').hide();
                $('#auction-form-section').show();
            } else {
                $('#otp-msg').html(res.message).removeClass('text-success').addClass('text-danger');
            }
        }).fail(function() {
            $('#otp-msg').html('Error verifying OTP. Please try again.').removeClass('text-success').addClass('text-danger');
        }).always(function() {
            hideButtonLoading($button, originalText);
        });
    });

    // Add more file inputs dynamically
    $(document).on('click', '.add-file-btn', function(){
        var newInput = `
            <div class="mb-3 file-input-row d-flex align-items-center gap-2">
                <input type="file" name="auction_files[]" class="form-control file-input" required>
                <button type="button" class="btn btn-sm add-file-btn" title="Add another file">+</button>
                <button type="button" class="btn btn-sm remove-file-btn" title="Remove file">×</button>
            </div>`;
        $('#file-inputs-container').append(newInput);
        $('#file-inputs-container .file-input-row .add-file-btn').not(':last').hide();
    });

    // Remove file input
    $(document).on('click', '.remove-file-btn', function(){
        $(this).closest('.file-input-row').remove();
        $('#file-inputs-container .file-input-row:last .add-file-btn').show();
    });

    // Ensure at least one file is required
    $('#auction-form').on('submit', function(e){
        let hasFile = false;
        $('input[type="file"]').each(function(){
            if ($(this).val()) {
                hasFile = true;
                return false; // break loop
            }
        });
        if(!hasFile){
            e.preventDefault();
            $('#auction-msg').html("Please upload at least one file.")
                .removeClass('text-success')
                .addClass('text-danger');
            return false;
        }
    });

    // Submit auction form
    $('#auction-form').submit(function(e){
        e.preventDefault();
        var $button = $(this).find('button[type="submit"]');
        var originalText = $button.find('.button-text').text();
        
        showButtonLoading($button, 'Submitting...');
        
        var formData = new FormData(this);
        $.ajax({
            url: '<?php echo site_url("BankAuctionController/submit_auction"); ?>',
            type: 'POST',
            data: formData,
            contentType:false,
            processData:false,
            success: function(res){
                res = JSON.parse(res);
                $('#auction-msg').html(res.message)
                    .removeClass('text-success text-danger')
                    .addClass(res.status ? 'text-success' : 'text-danger');

                if(res.status){
                    $('#auction-form')[0].reset();
                    $('#auction-form-section').hide();
                    $('#send-otp-form').show();
                    $('#file-inputs-container').html(`
                        <div class="mb-3 file-input-row d-flex align-items-center gap-2">
                            <input type="file" name="auction_files[]" class="form-control file-input" required>
                            <button type="button" class="btn btn-sm add-file-btn" title="Add another file">+</button>
                        </div>
                    `);

                    // Show success modal
                    var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                    successModal.show();
                }
            },
            error: function(){
                $('#auction-msg').html("Something went wrong. Please try again.")
                    .removeClass('text-success')
                    .addClass('text-danger');
            },
            complete: function() {
                hideButtonLoading($button, originalText);
            }
        });
    });
});
</script>
</body>
</html>
