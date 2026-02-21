<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

<style>
    .select2-container--default .select2-selection--single {
        border: 1px solid #ced4da !important;
        border-radius: 0.25rem !important;
    }
    @media (min-width: 992px) {
        .modal-lg, .modal-xl {
            max-width: 75% !important;
        }
    }
    .select2-container .select2-selection--single {
        height: 36px !important;
        padding-top: 3px;
    }
    .fa-info-circle {
        color: #00597b;
    }
    .modal-content {
        padding: 20px;
        animation: fadeIn 0.5s ease;
    }
    .close-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 24px;
        color: red;
        cursor: pointer;
        transition: color 0.3s ease;
    }
    .close-btn:hover {
        color: #b30000;
    }
    @keyframes fadeIn {
        0% { opacity: 0; transform: scale(0.9); }
        100% { opacity: 1; transform: scale(1); }
    }
    .modal {
        display: none;
        opacity: 0;
        position: fixed;
        z-index: 1050;
        left: 0;
        top: 0;
        width: 100vw;
        height: 100vh;
        overflow: auto;
        background: rgba(0,0,0,0.4);
        transition: opacity 0.3s ease;
    }
    .modal.show {
        display: block;
        opacity: 1;
    }
    .modal-dialog {
        position: relative;
        margin: 2rem auto;
        pointer-events: auto;
        max-width: 700px;
    }
    .modal-content {
        background: #fff;
        border-radius: 8px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        padding: 20px;
        position: relative;
        animation: fadeIn 0.5s ease;
    }
    @media (min-width: 768px) {
        .card {
            max-width: 735px;
        }
    }
    .result-search-container {
        position: sticky;
        top: 100px;
        z-index: 1000;
        background-color: #0A475F;
        padding: 20px;
        border-radius: 20px;
        box-shadow: 2px 0 8px rgba(0, 0, 0, 0.1);
        width: 250px;
        margin-left: 15px;
        margin-bottom: 20px;
        display: none; /* Hidden by default */
    }
    .result-search-container h4 {
        font-size: 1.2rem;
        margin-bottom: 15px;
        color: #fff;
        font-weight: 600;
        text-align: left;
    }
    #edResultSearch {
        width: 100%;
        padding: 10px 40px 10px 15px;
        border: 1px solid #ced4da;
        border-radius: 6px;
        font-size: 16px;
        height: 60px;
        resize: none;
    }
    #edResultSearch:focus {
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.2);
        border-color: #28a745;
        outline: none;
    }
    .result-search-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
    }
    #resultCount {
        font-size: 0.9rem;
        color: #007bff;
        margin-top: 10px;
        text-align: left;
    }
    @media (max-width: 991px) {
        .result-search-container {
            position: static;
            width: 100%;
            margin-left: 0;
            margin-right: 0;
            border-radius: 0;
            box-shadow: none;
            border-bottom: 1px solid #ddd;
        }
    }
    .results-section {
        padding: 0 15px;
        margin-top: -14rem;
        margin-left: 50px;
    }
    @media (max-width: 991px) {
        .results-section {
            margin-left: 0;
            padding: 0;
        }
    }

.blur-field {
    filter: blur(4px);
    pointer-events: none;
    user-select: none;
    opacity: 0.6;
}

</style>

<?php if (!empty($results)): ?>
    <div class="result-search-container" id="resultSearchBar" style="margin-top: 4rem !important; width: 300px; margin-left: -17rem;">
        <div class="search-bar">
            <h4>Search your property from below results</h4>
            <textarea id="edResultSearch" class="result-search-input" placeholder="Enter address/khasra no/plot no..."></textarea>
            <div id="resultCount"></div>
        </div>
    </div>

    <section class="results-section" style="max-width: 615px;">
        <?php foreach ($results as $row): ?>
        <div class="card" style="border: 1px solid #ccc; border-radius: 8px; padding: 20px; margin-bottom: 16px; background-color: #f9f9f9; text-align: left; display: flex; flex-direction: column; gap: 12px; align-items: flex-start; width: 140%; box-sizing: border-box;">

            <div >
                <span style="font-family: 'Gilroy'; font-size: 16px; font-weight: 600; color: #0a475f;"><strong>Address:-</strong></span>
                 <span style="font-family: 'Gilroy'; font-size: 16px;  color: #0a475f;"><?= $row->address ?></span>
            </div>
    
<div class="paid-content blur-field" id="blur-content-<?= $row->id ?>"> 

            <!--<div><strong>Khasra No:</strong> <?//= $row->khasra_no ?></div>
            <div><strong>Plot No:</strong> <?//= $row->plot_no ?></div>
            <div><strong>Last Updated Date:</strong> <?//= $row->add_date ?></div>-->

<?php if (!empty($row->khasra_no) && strtolower(trim($row->khasra_no)) !== 'not mentioned') : ?>
    <div><span style="font-family: 'Gilroy'; font-size: 16px; font-weight: 600; color: #0a475f;"><strong>Khasra No:</strong></span> <?= htmlspecialchars($row->khasra_no) ?></div>
<?php endif; ?>

<?php if (!empty($row->plot_no) && strtolower(trim($row->plot_no)) !== 'not mentioned') : ?>
    <div><span style="font-family: 'Gilroy'; font-size: 16px; font-weight: 600; color: #0a475f;"><strong>Plot No:</strong></span> <?= htmlspecialchars($row->plot_no) ?></div>
<?php endif; ?>

<?php if (!empty($row->add_date) && strtolower(trim($row->add_date)) !== 'not mentioned') : ?>
    <div><span style="font-family: 'Gilroy'; font-size: 16px; font-weight: 600; color: #0a475f;"><strong>Last Updated Date:</strong></span> <?= htmlspecialchars($row->add_date) ?></div>
<?php endif; ?>

<?php if (!empty($row->pao_no) && strtolower(trim($row->pao_no)) !== 'not mentioned') : ?>
    <div><span style="font-family: 'Gilroy'; font-size: 16px; font-weight: 600; color: #0a475f;"><strong>Pao No.:</strong> </span>
    <span style="font-family: 'Gilroy'; font-size: 16px; color: #0a475f;"><?= htmlspecialchars($row->pao_no) ?></span></div>
<?php endif; ?>

<?php 
$date = trim($row->date ?? '');

if (!empty($date) && strtolower($date) !== 'not mentioned' && $date !== '0000-00-00' && $date !== '0000') : ?>
    
<div>
<span style="font-family: 'Gilroy'; font-size: 16px; color: #0a475f;"><strong>Pao Date:</strong></span>
<span style="font-family: 'Gilroy'; font-size: 16px; color: #0a475f;">  <?= htmlspecialchars($date) ?></span>
</div>

<?php endif; ?>


<?php if (!empty($row->zone) && strtolower(trim($row->zone)) !== 'not mentioned') : ?>
    <div><span style="font-family: 'Gilroy'; font-size: 16px; font-weight: 600; color: #0a475f;"><strong>Zone:</strong></span>
    <span style="font-family: 'Gilroy'; font-size: 16px; color: #0a475f;"> <?= htmlspecialchars($row->zone) ?></span></div>
<?php endif; ?>

<div>
<span style="font-family: 'Gilroy'; font-size: 16px; color: #0a475f;"><strong>Department:</strong></span>
<span style="font-family: 'Gilroy'; font-size: 16px; color: #0a475f;">Enforcement Directorate (ED) </span>
</div>

</div>
            <button style="margin-top: 12px; align-self: flex-start; background-color: #0a475f; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;" class="generate-ed-certificate-btn" data-id="<?= $row->id ?>" data-address="<?= htmlspecialchars($row->address) ?>" data-colony="<?= htmlspecialchars($row->colony_name) ?>" data-plot="<?= htmlspecialchars($row->plot_no) ?>" data-khasra="<?= htmlspecialchars($row->khasra_no) ?>" data-town="<?= htmlspecialchars($row->town) ?>" data-tehsil="<?= htmlspecialchars($row->tehsil) ?>" data-city="<?= $row->city_id ?>" data-state="<?= $row->state_id ?>" data-pao_no="<?= htmlspecialchars($row->pao_no) ?>" data-date="<?= htmlspecialchars($row->date) ?>"
data-zone="<?= htmlspecialchars($row->zone) ?>">
                <i class="fas fa-file-pdf"></i> Generate Report
            </button>
        </div>
        <?php endforeach; ?>
    </section>
<?php else: ?>
    <section class="results-section" style="max-width: 615px; margin-top: 1rem;">
        <!--<div class="card" style="border-radius: 8px; padding: 20px; margin-bottom: 16px; text-align: center; width: 140%; box-sizing: border-box;">
            <div class="no-result-message" style=" padding: 40px 20px; border-radius: 8px; text-align: center; font-family: 'Arial', sans-serif;">
    <h2 style="color: #960018; margin-bottom: 10px;">We couldn’t find a match in our databank.</h2>
    <p style="font-weight: bold; color: #222; margin-bottom: 8px;">There might be a small typo or spelling error — please check and try again.</p>
</div>
        </div>-->
<div class="col-lg-10 m-auto">
<div class="noticeafterss text-center p-4 bg-white shadow rounded">
<h2 class="text-danger fw-bold">No Matching Records Found</h2>
<p class="mb-3" style="font-size:13px;">This may be due to a spelling difference or record variation.<br>
<b>Try this:</b><br>
Use partial Plot or Khasra numbers<br>
Check spelling and remove extra spaces
</p>
<div class="d-flex justify-content-center gap-4 mt-3">
<span>🔄 Modify Search</span>
<span>📤 Submit Missing Details</span>
</div>
</div>
</div>

    </section>
<?php endif; ?>


<script>
(function() {
    var userEmail = "<?= isset($user_email) ? $user_email : '' ?>";
    var allowedEmail = [
        "manoj.snginfo@gmail.com",
        "amanrajput79644@gmail.com",
        "procleemarketing@gmail.com",
        "nishant.snginfo@gmail.com",
        "praveshpandey@proclee.com"
    ];
    function removeBlur() {
        document.querySelectorAll('[id^="blur-content-"], [id^="blurred-"], [id^="blurred-content-"]').forEach(function(el) {
            el.style.filter = '';
            el.style.pointerEvents = '';
            el.style.userSelect = '';
        });
    }
    if (allowedEmail.includes(userEmail)) {
        removeBlur();
        var observer = new MutationObserver(function(mutations) {
            removeBlur();
        });
        observer.observe(document.body, { childList: true, subtree: true });
        window.isAllowedEmail = true;
    } else {
        window.isAllowedEmail = false;
    }
})();
</script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.14.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script type="text/javascript">
$(document).ready(function () {
    $('#city_id').select2();

    // Toggle search bar visibility based on results
    if ($('.results-section .card').length > 0) {
        $('#resultSearchBar').css('display', 'block');
        filterEDResultCards(); // Initialize result count
        console.log('Search bar displayed: ' + $('.results-section .card').length + ' cards found');
    } else {
        $('#resultSearchBar').css('display', 'none');
        console.log('Search bar hidden: No cards found');
    }

    // Result search functionality
    $('#edResultSearch').on('input', function () {
        filterEDResultCards();
    });
});

function showAlert(title, message, type) {
    Swal.fire({
        icon: type,
        title: title,
        text: message,
        confirmButtonText: 'OK'
    });
}

function filterEDResultCards() {
    var searchTerm = $('#edResultSearch').val().toLowerCase();
    var $cards = $('.results-section .card');
    var visibleCount = 0;

    $cards.each(function () {
        var $card = $(this);
        var cardText = $card.text().toLowerCase();
        if (searchTerm === '' || cardText.includes(searchTerm)) {
            $card.show();
            visibleCount++;
        } else {
            $card.hide();
        }
    });

    var totalResults = $cards.length;
    var countText = `Showing ${visibleCount} of ${totalResults} results`;
    $('#resultCount').html(`<small class="text-info">${countText}</small>`);
    console.log(`Filtered results: ${visibleCount}/${totalResults}`);
}

$(document).on('click', '.generate-ed-certificate-btn', function() {
    var btn = $(this);
    var edId = btn.data('id');
    var customerInput = {
        address: btn.data('address'),
        colony_name: btn.data('colony'),
        plot_no: btn.data('plot'),
        khasra_no: btn.data('khasra'),
        town: btn.data('town'),
        tehsil: btn.data('tehsil'),
        city_id: btn.data('city'),
        pao_no: btn.data('pao_no'),
        date: btn.data('date'),
        zone: btn.data('zone'),
        state_id: btn.data('state')
    };
    btn.prop('disabled', true).text('Processing...');
    
    if (window.isAllowedEmail) {
        $.ajax({
            url: "<?= base_url('welcome/generate_ed_certificate') ?>",
            type: "POST",
            data: {
                ed_id: edId,
                customer_input: customerInput,
                '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
            },
            dataType: "json",
            success: function(response) {
                btn.prop('disabled', false).text('Generate Certificate');
                if (response.status === 'success') {
                    // var newTab = window.open('', '_blank');
                // newTab.location = response.download_url;
       // window.location.href = response.download_url;

Swal.fire({
    icon: 'success',
    title: 'Report Ready!',
    text: 'Click OK to view your report.',
    confirmButtonText: 'OK'
}).then((result) => {
    if(result.isConfirmed){
       // $('#blur-content-' + edId).removeClass('blur-field');
        window.location.href = response.download_url;
    }
});



                } else {
                    showAlert('Error', response.message || 'Could not generate certificate.', 'error');
                }
            },
            error: function() {
                btn.prop('disabled', false).text('Generate Certificate');
                showAlert('Error', 'Error generating certificate.', 'error');
            }
        });
        return;
    }

    $.ajax({
        url: '<?= base_url('subscription/check_free_payment_limit'); ?>',
        type: 'POST',
        dataType: 'json',
        data: {
            '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
        },
        success: function(response) {
            if (response.status === 'success') {
                Swal.fire('Unlocked!', 'You have used ' + response.used + ' out of ' + response.limit + ' free unlocks.', 'success');
                $.ajax({
                    url: "<?= base_url('welcome/generate_ed_certificate') ?>",
                    type: "POST",
                    data: {
                        ed_id: edId,
                        customer_input: customerInput,
                        '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
                    },
                    dataType: "json",
                    success: function(response) {
                        btn.prop('disabled', false).text('Generate Certificate');
                        if (response.status === 'success') {
                           // window.location.href = response.download_url;
              Swal.fire({
    icon: 'success',
    title: 'Report Ready!',
    text: 'Click OK to view your report.',
    confirmButtonText: 'OK'
}).then((result) => {
    if(result.isConfirmed){
        //$('#blur-content-' + edId).removeClass('blur-field');
        window.location.href = response.download_url;
    }
});

                        } else {
                            showAlert('Error', response.message || 'Could not generate certificate.', 'error');
                        }
                    },
                    error: function() {
                        btn.prop('disabled', false).text('Generate Certificate');
                        showAlert('Error', 'Error generating certificate.', 'error');
                    }
                });
            } else if (
                response.status === 'error' &&
                (
                    (response.message && response.message.indexOf('free unlock limit') !== -1)
                    || (response.message && response.message.indexOf('No active subscription found') !== -1)
                )
            ) {
                var amount = <?= isset($document_amount) && $document_amount ? $document_amount : 200 ?>;
                var options = {
                    "key": "<?= RAZOR_PAY_KEY_ID ?>",
                    "amount": amount * 100,
                    "currency": "INR",
                    "name": "ED Certificate Payment",
                    "image": "https://res.cloudinary.com/proclee-insignia/image/upload/c_scale,h_80/v1/proclee/309604173",
                    "description": "Pay to generate certificate",
                    "handler": function (response){

                     $('#blur-content-' + edId).removeClass('blur-field');

                        $.ajax({
                            url: "<?= base_url('welcome/generate_ed_certificate') ?>",
                            type: "POST",
                            data: {
                                ed_id: edId,
                                customer_input: customerInput,
                                '<?= $this->security->get_csrf_token_name(); ?>': '<?= $this->security->get_csrf_hash(); ?>'
                            },
                            dataType: "json",
                            success: function(response) {
                                btn.prop('disabled', false).text('Generate Certificate');
                                if (response.status === 'success') {
                                    // var newTab = window.open('', '_blank');
                                   // newTab.location = response.download_url;
                                 //showAlert('Success', 'Thank you for choosing Proclee.com! Your Property Attached by Govt. data is now unlocked. For quick help, reach us anytime at info@proclee.com', 'success');
        Swal.fire({
    icon: 'success',
    title: 'Report Ready!',
    text: 'Click OK to view your report.',
    confirmButtonText: 'OK'
}).then((result) => {
    if(result.isConfirmed){
    //$('#blur-content-' + edId).removeClass('blur-field');
       var newTab = window.open('', '_blank');
        newTab.location = response.download_url;
    }
});


                                } else {
                                    showAlert('Error', response.message || 'Could not generate certificate.', 'error');
                                }
                            },
                            error: function() {
                                btn.prop('disabled', false).text('Generate Certificate');
                                showAlert('Error', 'Error generating certificate.', 'error');
                            }
                        });
                    },
                    "modal": {
                       "ondismiss": function () {
                        btn.prop('disabled', false).text('Generate Certificate');
                        }
                    },
                    "prefill": {
                        "name": "",
                        "email": "",
                        "contact": ""
                    },
                    "theme": {
                        "color": "#004085"
                    }
                };
                var rzp1 = new Razorpay(options);
                rzp1.open();
            } else {
                btn.prop('disabled', false).text('Generate Certificate');
                showAlert('Error', response.message || 'Error processing your request.', 'error');
            }
        },
        error: function() {
            btn.prop('disabled', false).text('Generate Certificate');
            showAlert('Error', 'Error checking payment status.', 'error');
        }
    });
});
</script>