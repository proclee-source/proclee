<?php $this->load->view('front/header'); ?>
<style>
/* Existing styles */
.form-label-required {
    font-weight: 500;
}
.required-asterisk {
    color: #dc3545;
    font-weight: bold;
}
.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}
.card {
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 20px;
    box-shadow:0px 0px 20px rgba(0, 0, 0, 0.055);
}
h4 {
    color: #333;
    font-weight: 500;
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 10px;
}
.form-group label {
    margin-bottom: 5px;
    font-size: 1rem;
}
.alert {
    margin-bottom: 20px;
}
.popup {
    display: none;
    position: fixed;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background-color: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    z-index: 1000;
}
.popup-content {
    text-align: center;
}
.popup-buttons {
    margin-top: 20px;
}
.popup-buttons button {
    margin: 0 10px;
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}
.yes-btn {
    background-color: #28a745;
    color: white;
}
.no-btn {
    background-color: #dc3545;
    color: white;
}
.overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 999;
}
.verification-intro {
    background-color: #e9f7ef;
    border-left: 4px solid #28a745;
    padding: 20px 30px;
    margin: 20px 0 30px;
    border-radius: 6px;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
}

.verification-intro p {
    margin: 0;
    font-size: 20px;
    color: #155724;
    line-height: 1.5;
    font-weight: 600;
}


</style>

<section class="banner_section">
    <div class="container">
        <h2>Generate Complete Verification Report</h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="#!">Generate Complete Verification Report</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>
<div class="verification-intro text-center">
    <p>Additional details are required to complete your property verification.
Please provide the information below so we can generate a comprehensive verification report for your property.
    </p>
</div>



<section class="search_notice notice-pad bg-light" style="padding: 20px 0;">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 mx-auto">
                <div class="heading">
                    <h2>Property Details for Verification</h2>
                </div>
                <div id="message-container"></div>
                <form id="certificateForm" method="post" enctype="multipart/form-data">
                    <?= csrftoken() ?>
                    <div class="row">
                        <!-- Property Details Section -->
                        <div class="col-lg-12">
                            <h4 class="mb-3">Property Information</h4>
                        </div>

   <!-- <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_no" class="form-label-required">Plot/Flat/Shop/Office No. <span class="required-asterisk">*</span> (or Khasra No.)</label>
                                <input type="text" class="form-control" name="plot_no" id="plot_no" placeholder="Eg. Plot-1">
                            </div>
                        </div>
                        <div class="col-lg-6" style="width:30px;    font-weight: 900;
    margin: 0 20px;">OR</div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="khasra_no" class="form-label-required">Khasra No. <span class="required-asterisk">*</span> (or Plot No.)</label>
                                <input type="text" class="form-control" name="khasra_no" id="khasra_no" placeholder="Eg. 100/1">
                            </div>
                        </div>
                        </div>
                        <div class="l" style="display:flex; justify-content: center; align-items: center; margin-bottom: 20px;">

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="colony_name" class="form-label-required">Colony Name <span class="required-asterisk">*</span> (or Village)</label>
                                <input type="text" class="form-control" name="colony_name" id="colony_name" placeholder="Eg. Arera Colony">
                            </div>
                        </div>
                        <div class="col-lg-6" style="width:30px;    font-weight: 900;
    margin: 0 20px;">OR</div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="village" class="form-label-required">Village <span class="required-asterisk">*</span> (or Colony Name)</label>
                                <input type="text" class="form-control" name="village" id="village" placeholder="Village">
                            </div>
                        </div>
                        </div>

                     <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="tehsil">Tehsil</label>
                                <input type="text" class="form-control" name="tehsil" id="tehsil" placeholder="Tehsil">
                            </div>
                        </div>
                             <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="purpose">Purpose of Verification</label>
                                <select class="form-control" name="purpose" id="purpose">
                                    <option value="" disabled selected>Select Purpose</option>
                                    <option value="Loan purpose">Loan purpose</option>
                                    <option value="Buyer enquiry">Buyer enquiry</option>
                                    <option value="Seller enquiry">Seller enquiry</option>
                                    <option value="Legal verification">Legal verification</option>
                                    <option value="Others">Others</option>
                                </select>
                            </div>
                        </div>-->
                        
                      
<div class="l" style="display:flex; justify-content: center; align-items: center;">                     
<div class="col-lg-12"><div class="form-group mb-3">
<label for="plot_khasra_no" class="form-label-required">Plot or Kharsa No. <span class="required-asterisk">*</span></label>
<input type="text" class="form-control" name="plot_khasra_no" id="plot_khasra_no" placeholder="Eg. Plot-1">
</div></div>
</div>

<div class="l" style="display:flex; justify-content: center; align-items: center;">                     
<div class="col-lg-12"><div class="form-group mb-3">
<label for="colony_name_village" class="form-label-required">Colony Name or Village <span class="required-asterisk">*</span></label>
<input type="text" class="form-control" name="colony_name_village" id="colony_name_village" placeholder="Eg. Arera Colony">
</div></div>
</div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="state_id" class="form-label-required">State <span class="required-asterisk">*</span></label>
                                <select class="form-control" name="state_id" id="state_id" onchange="selectcity(this.value)" required>
                                    <option value="">Select State</option>
                                    <?php if (!empty($statedata)) {
                                        foreach ($statedata as $value) { ?>
                                    <option value="<?= $value->st_id ?>"><?= $value->st_name ?></option>
                                    <?php }
                                    } else { ?>
                                    <option value="">No states available</option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="city_id" class="form-label-required">City <span class="required-asterisk">*</span></label>
                                <select class="form-control" name="city_id" id="city_id" required>
                                    <option value="">Select City</option>
                                </select>
                            </div>
                        </div>
                   
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="plot_area">Plot Area (in sq. ft.)(optional)</label>
                                <input type="number" class="form-control" name="plot_area" id="plot_area" placeholder="Enter plot area">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="document" class="form-label">Upload Property Document</label>
                                <input type="file" class="form-control" name="document" id="document" accept="image/*,.pdf" required>
                            </div>
                        </div>

                        <!-- Personal Details Section -->
                        <div class="col-lg-12 mt-4">
                            <h4 class="mb-3">Personal Information</h4>
                            <div class="card p-4">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="form-group mb-3">
                                            <label for="name" class="form-label-required">Name <span class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" name="name" id="name" placeholder="Enter your name" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group mb-3">
                                            <label for="email" class="form-label-required">Email <span class="required-asterisk">*</span></label>
                                            <input type="email" class="form-control" name="email" id="email" placeholder="Enter your email" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group mb-3">
                                            <label for="phone" class="form-label-required">Phone <span class="required-asterisk">*</span></label>
                                            <input type="text" class="form-control" name="phone" id="phone" placeholder="Enter your phone number" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group mb-3">
                                            <label for="address">Address(optional)</label>
                                            <textarea name="address" id="address" class="form-control" rows="1" placeholder="Enter your address"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 text-center mt-3 mb-4">
                            <button type="button" class="btn btn-success" id="submitBtn"> Generate report</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Popup HTML -->
<div class="overlay" id="overlay"></div>
<div class="popup" id="popup">
    <div class="popup-content">
        <p>Are you sure you want to submit the form?</p>
        <div class="popup-buttons">
            <button class="yes-btn" onclick="openRazorpay()">Yes</button>
            <button class="no-btn" onclick="closePopup()">No</button>
        </div>
    </div>
</div>
<?php
$amount = $this->Mainmodel->gettablerow("tbl_amount", array('id' => 1));
$final_data['amount'] = $amount->amount;
?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
var csrfTokenName = '<?= $this->security->get_csrf_token_name(); ?>';
var csrfHash = '<?= $this->security->get_csrf_hash(); ?>';

$(document).ready(function () {
    $('#submitBtn').on('click', function (e) {
        e.preventDefault();

        // Get form field values
        //var plot_no = $('#plot_no').val().trim();
       // var khasra_no = $('#khasra_no').val().trim();
       //var colony_name = $('#colony_name').val().trim();
        //var village = $('#village').val().trim();
        var state_id = $('#state_id').val();
        var plot_khasra_no = $('#plot_khasra_no').val().trim();
        var colony_name_village = $('#colony_name_village').val().trim();
        var city_id = $('#city_id').val();
        var name = $('#name').val().trim();
        var email = $('#email').val().trim();
        var phone = $('#phone').val().trim();
        var document = $('#document').val();

        // Validate required fields
        if (!plot_khasra_no ) {
            showMessage('error', 'Please provide either Plot No. or Khasra No.');
            return;
        }
        if (!colony_name_village) {
            showMessage('error', 'Please provide either Colony Name or Village.');
            return;
        }
        if (!state_id) {
            showMessage('error', 'Please select a State.');
            return;
        }
        if (!city_id) {
            showMessage('error', 'Please select a City.');
            return;
        }
        if (!name) {
            showMessage('error', 'Please enter your Name.');
            return;
        }
        if (!email) {
            showMessage('error', 'Please enter your Email.');
            return;
        }
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showMessage('error', 'Please enter a valid Email address.');
            return;
        }
        if (!phone) {
            showMessage('error', 'Please enter your Phone number.');
            return;
        }

        if (!/^[6-9]\d{9}$/.test(phone)) {
            showMessage('error', 'Please enter a valid 10-digit mobile number.');
            return;
        }

        // If all validations pass, show the popup
        $('#overlay').show();
        $('#popup').show();
    });
    // Load cities on page load
    selectcity($('#state_id').val());
});

// Load cities based on state
function selectcity(id) {
    $.ajax({
        url: "<?= base_url('welcome/city') ?>",
        type: "get",
        data: { state_id: id },
        success: function (data) {
            $('#city_id').html(data);
        },
        error: function (xhr, status, error) {
            showMessage('error', 'Error loading cities: ' + error);
        }
    });
}

// Global CSRF injection for all POST requests
$(document).ajaxSend(function (e, xhr, options) {
    if (options.type === 'POST') {
        if (options.data instanceof FormData) {
            options.data.append(csrfTokenName, csrfHash);
        } else if (typeof options.data === 'string') {
            options.data += '&' + encodeURIComponent(csrfTokenName) + '=' + encodeURIComponent(csrfHash);
        } else if (typeof options.data === 'object') {
            options.data[csrfTokenName] = csrfHash;
        }
    }
});

// Auto-update CSRF after every AJAX call
$(document).ajaxComplete(function (e, xhr) {
    try {
        let res = JSON.parse(xhr.responseText);
        if (res.csrfTokenName && res.csrfHash) {
            csrfTokenName = res.csrfTokenName;
            csrfHash = res.csrfHash;
        }
    } catch (err) {
        // Ignore JSON parse errors
    }
});

// Razorpay order & payment flow
// Remove manual CSRF appending in these functions:
var razorpayAmount = <?= json_encode($final_data['amount']) ?>;
// Define emails that bypass payment
const bypassEmails = ['nishant.snginfo@gmail.com'];

function openRazorpay() {
     closePopup();
    var userEmail = $('#email').val().trim().toLowerCase();

  if (bypassEmails.map(e => e.trim().toLowerCase()).includes(userEmail)) {
        submitForm('BYPASS', 'BYPASS');
        return;
    }

    var formData = new FormData($('#certificateForm')[0]);
    formData.append('amount', razorpayAmount); // Use the dynamic amount from PHP

    $.ajax({
        url: "<?= base_url('welcome/RazorPayOrdernew') ?>",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function (order) {
            if (order.status === '1') {
                var options = {
                    "key": "<?= RAZOR_PAY_KEY_ID ?>",
                    "amount": order.amount, // This will come from the backend response
                    "currency": order.currency,
                    "name": "Proclee",
                    "description": "Certificate Request",
                    "order_id": order.id,
                    "handler": function (response) {
                        submitForm(response.razorpay_payment_id, response.razorpay_order_id);
                    },
                    "prefill": {
                        "name": $('#name').val(),
                        "email": $('#email').val(),
                        "contact": $('#phone').val()
                    },
                    "theme": {
                        "color": "#28a745"
                    }
                };
                var rzp = new Razorpay(options);
                rzp.open();
            } else {
                showMessage('error', order.error || order.message || 'Order creation failed.');
            }
        },
        error: function (xhr, status, error) {
            console.error('Order creation failed:', xhr.responseText);
            showMessage('error', 'Order creation failed: ' + error);
        }
    });
}


function submitForm(paymentId, orderId) {
    var formData = new FormData($('#certificateForm')[0]);
    formData.append('razorpay_payment_id', paymentId);
    formData.append('service_order_id', orderId);

    $.ajax({
        url: "<?= base_url('welcome/submit_certificate_form') ?>",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        dataType: 'json',
        success: function (response) {
            if (response.status === '1') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message || 'Form submitted successfully!',
                });
                $('#certificateForm')[0].reset();
                $('#city_id').html('<option value="">Select City</option>');
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Failed',
                    text: response.message || 'Failed to submit form.',
                });
            }
        },
        error: function (xhr, status, error) {
            console.error('Form submission failed:', xhr.responseText);
            Swal.fire({
                icon: 'error',
                title: 'Submission Failed',
                text: 'Submission failed: ' + error,
            });
        }
    });
}


// Show alert messages
function showMessage(type, text) {
    var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    var alertHtml = '<div class="alert ' + alertClass + '">' + text + '</div>';
    $('#message-container').html(alertHtml);
    setTimeout(function () {
        $('#message-container').empty();
    }, 5000);
}

// Close popup
function closePopup() {
    $('#overlay').hide();
    $('#popup').hide();
}
</script>

<?php $this->load->view('front/footer'); ?>