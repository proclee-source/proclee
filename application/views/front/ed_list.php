<!DOCTYPE html>
<html lang="en">

<head>
    <title>Govt Attached Property Documents | Official Property Records – Proclee</title>
    <meta name="description"
        content="Access verified government-attached documents including land registry, approval letters, and public attachments.">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="Official Property Documents – Government Attached Files">
    <meta property="og:description"
        content="Explore important documents tied to properties, including official notices, approvals, and attachments.">
    <meta property="og:url" content="https://proclee.com/government-documents">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Official Property Records – Govt Document Access">
    <meta name="twitter:description"
        content="Access and verify important government-attached documents before investing in property.">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <style>
    .select2-container--default .select2-selection--single {
        border: 1px solid #ced4da !important;
    }

    @media (min-width: 992px) {

        .modal-lg,
        .modal-xl {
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

    .banner-container {
        width: 100%;
        overflow: hidden;
        background-color: #f5f5f5;
        margin-bottom: 30px;
    }

    .banner-img {
        width: 100%;
        height: 540px;
        /* compressed height */
        object-fit: fill;
        /* crop image to fill area */
        display: block;
    }

    @media only screen and (max-width: 767px) {
        .banner-img {
            height: 200px;
            /* reduced height for mobile view */
        }
    }
    </style>
    <style>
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
        /* transform: translateY(-5px); */
    }

    .auction-box h2 {
        color: #2c5282;
        font-size: 28px;
        font-weight: bold;
        text-align: center;
        margin-bottom: 40px;
        line-height: 1.3;
    }

    .auction-features {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 30px;
    }

    .auction-feature {
        background: rgba(255, 255, 255, 0.95);
        padding: 18px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        border-left: 4px solid #2c5282;
        transition: box-shadow 0.3s ease, transform 0.3s ease;
    }

    .auction-feature:hover {
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        transform: translateY(-4px);
    }

    .auction-feature h4 {
        color: #2c5282;
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 15px;
        line-height: 1.4;
    }

    .auction-feature p {
        color: #4a5568;
        font-size: 14px;
        line-height: 1.6;
        margin: 0;
    }

    @media (max-width: 768px) {
        .auction-box {
            padding: 25px;
            margin: 10px;
        }

        .auction-box h2 {
            font-size: 24px;
        }

        .auction-features {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .auction-feature {
            padding: 20px;
        }
    }

    /* Animated red asterisk for required fields */
    .required-asterisk {
        color: #ff0000;
        font-size: 1.2rem;
        margin-left: 4px;
        display: inline-block;
        animation: zoomInOut 1.5s ease-in-out infinite;
    }

    @keyframes zoomInOut {

        0%,
        100% {
            transform: scale(1);
        }

        50% {
            transform: scale(1.3);
        }
    }

    
#addressSuggestion{
  position: absolute;
  top: 100%;
  left: 0;
  width: 100%;
  z-index: 9999;

  max-height: 250px;
  overflow-y: auto;

  background: #fff;
  border: 1px solid #dcdcdc;
  border-radius: 6px;
  box-shadow: 0 6px 12px rgba(0,0,0,0.12);

  display: none;
}

/* items look */
#addressSuggestion .list-group-item{
  padding: 10px 14px;
  font-size: 14px;
  cursor: pointer;
  border: none;
  border-bottom: 1px solid #eee;
}

#addressSuggestion .list-group-item:hover{
  background: #f5f5f5;
}
    </style>
</head>
<?php $this->load->view('front/header'); ?>

<section class="banner_section">
    <div class="container">
        <h2>Property Attached by Govt.</h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= base_url('legal') ?>">Legal</a></li>
                    <li><a href="<?= current_url() ?>">Property Attached by Govt.</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>
<div class="container">
    <div class="auction-box">
        <h2>Government-Attached Property Check – How You Benefit with Proclee.com</h2>
        <div class="auction-features">
            <div class="auction-feature">
                <h4>1. Verify if the Property is Attached by Government Authorities</h4>
                <p>Proclee.com scans enforcement notices from authorities like ED, Income Tax, GST to check if the
                    property has been sealed, frozen, or attached due to legal actions. Avoid buying properties involved
                    in serious criminal or financial proceedings.</p>
            </div>
            <div class="auction-feature">
                <h4>2. Get Access to Scanned Seizure & Attachment Notices</h4>
                <p>Get access to the actual scanned copy of public notices linked to the property — including bank
                    auctions, legal disputes, will objections, and more.</p>
                <p>Real documents. No assumptions. Total clarity.</p>
            </div>
            <div class="auction-feature">
                <h4>3. Prevent Invalid Transactions & Legal Evictions</h4>
                <p>Purchasing a government-attached property can lead to complete loss of ownership, eviction, or
                    non-registration of the sale. Proclee.com protects you from stepping into such high-risk deals.</p>
                <p>Buy only what's legally clear.</p>
            </div>
        </div>
    </div>
</div>
<!-- 
<div style="text-align: center; margin: 0 0 20px 0;">
  <a href="<?= base_url('certificates') ?>" class="btn btn-success" style="padding: 10px 20px; font-size: 16px; border-radius: 6px; text-decoration: none; display: inline-block;">
    <i class="fas fa-file-alt"></i> Get full insights and legal verification – click here to get your Property Verification Report.
  </a>
</div> -->
<section class="search_notice bg-blue pt-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="heading text-center">
                    <p style="font-size: 18px; font-weight: 500; ">
                        Now Stay Safe from Hidden Government Attachments!
                    </p>
                    <p>
                        Proclee.com empowers you to uncover the truth behind any property—even those under government
                        attachment by departments like ED, Income Tax, GST, and SEBI. Don’t let hidden legal actions
                        derail your property decisions. With just one click, get instant access to critical information
                        that could save you from years of complications. Whether you're a buyer, banker, or
                        investor—Proclee makes invisible risks visible, so you can move forward with confidence.
                    </p>
                    <h2>Search Property Attached by Govt.</h2>
                    <p>Fill up the basic property details as mentioned below</p>
                </div>
            </div>

            <div class="col-12 col-md-10 col-lg-8">
                <div class="formsection m-auto">
                    <div class="row row-cols-1 row-cols-md-2 g-3">
                        <div class="col-12">
                            <div class="form-group mb-3 position-relative">
                                <label for="address"><b>Property Address</b></label>
                                <input type="text" name="address" id="address" placeholder="Address"
                                    class="form-control">
                                <span class="text-danger invalid"></span>
                                <div id="addressSuggestion" class="list-group"></div>
                            </div>
                        </div>
                        <!--<div class="col">
                            <div class="form-group mb-3">
                                <label for="tehsil"><b>Tehsil</b></label>
                                <input class="form-control" id="tehsil" placeholder="Tehsil" name="tehsil">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="state_id"><b>Select State</b><span
                                        class="required-asterisk">*</span></label>
                                <select class="form-control" name="state_id" id="state_id">
                                    <?php /*if (!empty($statedata)) {
        foreach ($statedata as $value) { ?>
                                    <option value="<?= $value->st_id ?>"><?= $value->st_name ?></option>
                                    <?php } }*/ ?>
                                </select>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="city_id"><b>Select City</b><span class="required-asterisk">*</span></label>
                                <select class="form-select" name="city_id" id="city_id">
                                    <option value="">Select City</option>
                                </select>
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>-->


                        <div class="col-lg-12 d-sm-flex">
                            <p>
                                👉 Click here to download sample
                                <a href="<?= base_url('/assets/sample_reports/ed_Sample_certificate.pdf') ?>"
                                    target="_blank" title="Download Sample Property Verification Report">
                                    <!-- <i class="fas fa-download"></i> -->
                                    Property Attached by Govt. verification report
                                </a>
                            </p>
                            <p class="mb-sm-2 mb-0" style="display:none;"><strong>Search By:</strong></p>
                            <div class="ms-sm-3 form-group mb-0">
                                <span style="display:none;">
                                    <input type="radio" checked name="word" id="match_word_any1" value="anyword"
                                        style="display:none;">
                                    <label for="match_word_any1" style="display:none;">Matches on any word</label>
                                </span>
                            </div>
                            <div class="ms-sm-3 form-group mb-1" style="display:none;">
                                <span>
                                    <input style="display:none;" type="radio" name="word" id="match_word_any2"
                                        value="exactword">
                                    <label style="display:none;" for="match_word_any2">An exact phrase match</label>
                                </span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex justify-content-center">
                                <button type="submit" class="btn" id="submit_btn"
                                    onclick="searchEDList()">Search</button>
                                <span id="loadingGif" style="display:none; margin-left: 10px;">
                                    <img src="<?= base_url() ?>assets/images/85891-search.gif"
                                        style="width: 96px; height: 90px; padding: 5px 0px 0px 0px;">
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-3 t_cp_response"></div>
            </div>
        </div>
    </div>
</section>

<!-- view notice modal -->
<div class="modal fade" id="viewnotice" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <button class="btn btn-default text-danger btn-sm" onclick="closeModal()"
                style="max-width:35px;font-weight:bold" title="Close"> X </button>
            <div class="modal-body"></div>
        </div>
    </div>
</div>
<?php $this->load->view('front/footer'); ?>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.14.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize Select2
    $('#city_id').select2({
        placeholder: "Select City",
        allowClear: true,
        width: '100%'
    });

    // Load cities on page load
    selectcity($('#state_id').val());

      // Load cities whenever state changes
  $('#state_id').on('change', function () {
    selectcity($(this).val());
  });

    // Listen when Select2 opens
    $('#city_id').on('select2:open', function() {
        setTimeout(function() {
            const searchField = $('.select2-search__field');

            // On input/typing
            searchField.off('input').on('input', function() {
                setTimeout(function() {
                    const $visible = $('.select2-results__option').not(
                        '.select2-results__message');

                    // If only one result exists and it matches the input
                    if ($visible.length === 1) {
                        const visibleText = $visible.text().trim()
                            .toLowerCase();
                        const userInput = searchField.val().trim()
                            .toLowerCase();

                        if (visibleText.startsWith(userInput)) {
                            // Auto-select after slight delay to allow render
                            $visible.trigger('mouseup');

                            // Close dropdown and focus next field
                            $('#city_id').select2('close');
                            $('#tehsil').focus();
                        }
                    }
                }, 200); // Wait a bit for dropdown filtering to update
            });
        }, 100); // Wait for dropdown to fully render
    });
});

$('#address').on('input keyup change', function () {
    if ($(this).val().trim() !== '') {
        $('.invalid').html('');   // ✅ remove error
    }
});


// Function to load cities based on selected state
 function selectcity(stateId) {
  if (!stateId) return;
  $.ajax({
    url: "<?= base_url('welcome/city') ?>",
    type: "GET",
    data: { state_id: stateId },
    success: function (data) {
      $('#city_id').html(data);
      $('#city_id').select2({
        placeholder: "Select City",
        allowClear: true,
        width: '100%'
      });

      // Auto-select if only 1 city available
      if ($('#city_id option').length === 2) { // 1 default + 1 city
        $('#city_id').val($('#city_id option:last').val()).trigger('change');
      }
    },
    error: function () {
      console.log("Failed to load cities.");
    }
  });
}

function searchEDList() {
    $('.invalid').html('');

    /*if ($('#city_id').val() === '') {
        $('#city_id').siblings('.invalid').html('City field is required.');
        return false;
    }*/

        if ($('#address').val().trim() === '') {
            $('.invalid').html('Address field is required.');
            return false;
        }


    var pao_no = $('#pao_no').val();
    var date = $('#date').val();
    var address = $('#address').val();
    var colony_name = $('#colony_name').val();
    var state = $('#state_id').val();
    var city = $('#city_id').val();
    var tehsil = $('#tehsil').val();
    var district = $('#district').val();
    var zone = $('#zone').val();
    var town = $('#town').val();

    $("#submit_btn").prop("disabled", true);
    $("#loadingGif").show();

    $.ajax({
        url: '<?= base_url('welcome/search_ed_list') ?>',
        type: 'GET',
        data: {
            pao_no: pao_no,
            date: date,
            address: address,
            colony_name: colony_name,
            state_id: state,
            city_id: city,
            tehsil: tehsil,
            district: district,
            zone: zone,
            town: town
        },
        success: function(data) {
            $("#submit_btn").prop("disabled", false);
            $("#loadingGif").hide();

            if ($.trim(data) === '') {
                $('.t_cp_response').html(`
            <div class="alert alert-warning text-center" role="alert">
                ❌ No matching records found. Please verify the property details and try again.
            </div>
        `);
            } else {
                $('.t_cp_response').html(data);
                $('[data-toggle="tooltip"]').tooltip();
            }
        }

    });
}


function viewnotice(id, detailtype, khasra = "") {
    $.ajax({
        url: '<?= base_url('welcome/view_ed_notice') ?>',
        type: 'GET',
        data: {
            id: id,
            detailtype: detailtype,
            khasra: khasra
        },
        success: function(data) {
            $('#viewnotice .modal-body').html(data);
            var myModal = new bootstrap.Modal(document.getElementById('viewnotice'), {
                keyboard: false
            });
            myModal.show();
        }
    });
}

function closeModal() {
    $('#viewnotice').modal('hide');
}
</script>

<script>
const input = document.getElementById('address');
const box   = document.getElementById('addressSuggestion');
const err   = document.getElementById('addressError'); // optional

document.addEventListener('click', function (e) {
    if (!input || !box) return;
    if (!input.contains(e.target) && !box.contains(e.target)) {
        box.style.display = 'none';
    }
});

if (input) {
    input.addEventListener('keyup', function () {

        // ✅ Don't break on space
        let keyword = this.value.replace(/\s+/g, ' ');

        // ✅ minimum 4 chars
        if (keyword.length > 0 && keyword.length < 4) {
            if(err) err.innerHTML = "Minimum 4 characters required";
            box.innerHTML = '';
            box.style.display = 'none';
            return;
        } else {
            if(err) err.innerHTML = "";
        }

        if (keyword.length === 0) {
            box.innerHTML = '';
            box.style.display = 'none';
            return;
        }

        fetch("<?= base_url('welcome/searchaddress_ed_list') ?>", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ keyword: keyword })
        })
        .then(res => res.json())
        .then(data => {
            box.innerHTML = '';

            if (!data || data.length === 0) {
                box.style.display = 'none';
                return;
            }

            data.forEach(item => {
                let a = document.createElement('a');
                a.className = 'list-group-item list-group-item-action';
                a.href = "javascript:void(0)";
                a.innerHTML = `<strong>${item.address}</strong>`;

                a.onclick = function (e) {
                    e.stopPropagation();
                    input.value = item.address;
                    box.style.display = 'none';
                };

                box.appendChild(a);
            });

            box.style.display = 'block';
        })
        .catch(errr => {
            console.log("Fetch Error:", errr);
            box.style.display = 'none';
        });
    });
}
</script>