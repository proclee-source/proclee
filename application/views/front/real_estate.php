<!DOCTYPE html>
<html lang="en">
<head>
    <title>Proclee.com - Verified Real Estate Consultants & Trusted Property Brokers in Madhya Pradesh</title>
    <meta name="description" content="Discover verified Real Estate Consultants and trusted Property brokers across Madhya Pradesh—exclusively on Proclee.com, where transparency meets trust. Buy or sell with confidence.">
    <meta name="keywords" content="Real Estate Consultants, Property brokers, Madhya Pradesh, Proclee, real estate, buy property, sell property, trusted professionals">
    <meta name="robots" content="index, follow">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Proclee.com">
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Proclee.com - Verified Real Estate Consultants & Trusted Property Brokers in Madhya Pradesh">
    <meta property="og:description" content="Discover verified Real Estate Consultants and trusted Property brokers across Madhya Pradesh—exclusively on Proclee.com. Buy or sell with confidence.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.proclee.com">
    <meta property="og:site_name" content="Proclee.com">
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Proclee.com - Verified Real Estate Consultants & Trusted Property Brokers in Madhya Pradesh">
    <meta name="twitter:description" content="Discover verified Real Estate Consultants and trusted Property brokers across Madhya Pradesh—exclusively on Proclee.com. Buy or sell with confidence.">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <style>
        .select2-container--default .select2-selection--single {
            border: 1px solid #ced4da !important;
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
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        }
        .card-title {
            font-size: 1.25rem;
            color: #00597b;
            font-weight: 600;
        }
        .card-text {
            font-size: 0.95rem;
            color: #333;
        }
        .btn-primary {
            background-color: #00597b;
            border-color: #00597b;
            border-radius: 5px;
            padding: 8px 16px;
        }
        .btn-primary:hover {
            background-color: #004a62;
            border-color: #004a62;
        }
        .pagination .page-link {
            color: #00597b;
            border-radius: 5px;
            margin: 0 3px;
        }
        .pagination .page-item.active .page-link {
            background-color: #00597b;
            border-color: #00597b;
        }
        .pagination .page-item.disabled .page-link {
            color: #6c757d;
        }
    </style>
</head>
<body>
<?php $this->load->view('front/header'); ?>
<section class="banner_section">
    <div class="container">
        <h2>Real Estate Consultant/Realtor</h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= base_url('legal') ?>">Legal</a></li>
                    <li><a href="<?= current_url() ?>">Real Estate Consultant/Realtor</a></li>
                </ul>
                <?php if ($this->session->flashdata('msg') != "") { ?>
                    <?php echo $this->session->flashdata('msg'); ?>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
<section class="page-functionality" style="background-color: #f8f9fa; padding: 20px 0; text-align: center;">
    <div class="container" style="max-width: 900px;">
        <p style="font-weight: 500; font-size: 18px; color: #333; font-family: 'Roboto', sans-serif;">
            Discover verified <strong>Realtors</strong> and trusted <strong>Property brokers</strong> across Madhya Pradesh—exclusively on <strong>Proclee.com</strong>, where transparency meets trust.
            Buy or sell with confidence, guided by professionals committed to your property journey’s safety and success.
        </p>
    </div>
</section>
<section class="search_notice bg-blue pt-4" id="">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="heading text-center">
                    <h2>Search Real Estate Consultant/Realtor</h2>
                    <p>Fill up the details to find real estate consultants</p>
                </div>
            </div>
            <div class="col-lg-8 offset-lg-2 col-md-10 offset-md-1 col-12">
                <div class="formsection m-auto">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="name"><b>Name of Realtor/Consultant</b></label>
                                <input type="text" name="name" id="name" placeholder="Name" class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="state_id"><b>State</b></label>
                                <select class="form-control" name="state_id" id="state_id" onchange="selectcity(this.value)">
                                    <option value="">Select State</option>
                                    <?php if (!empty($statedata)) {
                                        foreach ($statedata as $value) { ?>
                                            <option value="<?= $value->st_id ?>"><?= htmlspecialchars($value->st_name) ?></option>
                                        <?php }
                                    } ?>
                                </select>
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="city_id"><b>City</b></label>
                                <select class="form-select" name="city_id" id="city_id">
                                    <option value="">Select City</option>
                                </select>
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="address"><b>Address</b></label>
                                <input type="text" name="address" id="address" placeholder="Address" class="form-control">
                                <span class="text-danger invalid"></span>
                            </div>
                        </div>
                        <div class="col-12 d-flex flex-wrap align-items-center mb-3">
                            <p class="mb-2 mb-sm-0"><strong>Search By:</strong></p>
                            <div class="ms-sm-3 form-group mb-0">
                                <span>
                                    <input type="radio" checked name="word" id="match_word_any1" value="anyword">
                                    <label for="match_word_any1">Matches on any word</label>
                                </span>
                            </div>
                            <div class="ms-sm-3 form-group mb-0">
                                <span>
                                    <input type="radio" name="word" id="match_word_any2" value="exactword">
                                    <label for="match_word_any2">An exact phrase match</label>
                                </span>
                            </div>
                        </div>
                        <div class="col-12 text-center">
                            <button class="btn btn-primary" id="submit_btn" onclick="searchRealEstate(1)">Search</button>
                            <span id="loadingGif" style="display:none;">
                                <img src="<?= base_url() ?>assets/images/85891-search.gif" style="width: 96px; height: 90px; padding: 5px 0 0 0;" alt="Loading search results">
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-4" id="consultant-results">
            <!-- Results will be populated here -->
        </div>
        <div class="row mt-4">
            <div class="col-12 text-center">
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center" id="pagination"></ul>
                </nav>
            </div>
        </div>
    </div>
</section>
<div class="modal fade" id="viewnotice" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <button class="btn btn-secondary text-danger btn-sm" onclick="closeModal()" style="max-width:35px;font-weight:bold" title="Close"> X </button>
            <div class="modal-body"></div>
        </div>
    </div>
</div>
<?php $this->load->view('front/footer'); ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('#state_id').select2({
            placeholder: "Select State",
            allowClear: true
        });
        $('#city_id').select2({
            placeholder: "Select City",
            allowClear: true
        });
        selectcity(''); // Load all cities initially
        searchRealEstate(1); // Load all data on page load
    });

    function selectcity(id) {
        $.ajax({
            url: "<?= base_url('welcome/city') ?>",
            type: "get",
            data: { state_id: id },
            success: function (data) {
                $('#city_id').html('<option value="">Select City</option>' + data);
                $('#city_id').trigger('change'); // Update Select2
            },
            error: function (xhr, status, error) {
                console.error('Error loading cities:', error);
                $('#city_id').siblings('.invalid').html('Failed to load cities. Please try again.');
            }
        });
    }

    function searchRealEstate(page) {
        $('.invalid').html('');
        var name = $('#name').val();
        var state_id = $('#state_id').val();
        var city_id = $('#city_id').val();
        var address = $('#address').val();
        var word = $('input[name="word"]:checked').val();

        $("#submit_btn").prop("disabled", true);
        $("#loadingGif").show();
        $.ajax({
            url: '<?= base_url('welcome/search_real_estate_consultant') ?>',
            type: 'GET',
            data: {
                name: name,
                state_id: state_id,
                city_id: city_id,
                address: address,
                word_type: word,
                page: page,
                per_page: 6 // 2 rows * 3 cards
            },
            dataType: 'json',
            success: function (response) {
                $("#submit_btn").prop("disabled", false);
                $("#loadingGif").hide();
                if (response.success && response.html && response.pagination) {
                    $('#consultant-results').html(response.html);
                    $('#pagination').html(response.pagination);
                    $('[data-bs-toggle="tooltip"]').tooltip();
                } else {
                    $('#consultant-results').html('<div class="alert alert-warning">No results found.</div>');
                    $('#pagination').html('');
                }
            },
            error: function (xhr, status, error) {
                $("#submit_btn").prop("disabled", false);
                $("#loadingGif").hide();
                $('#consultant-results').html('<div class="alert alert-danger">An error occurred. Please try again.</div>');
                $('#pagination').html('');
                console.error('Search error:', error);
            }
        });
    }

    function viewnotice(id, detailtype) {
        $.ajax({
            url: '<?= base_url('welcome/viewrealestateconsultant') ?>',
            type: 'GET',
            data: { id: id, detailtype: detailtype },
            success: function (data) {
                $('#viewnotice .modal-body').html(data);
                var myModal = new bootstrap.Modal(document.getElementById('viewnotice'), {
                    keyboard: false
                });
                myModal.show();
            },
            error: function () {
                alert('Failed to load details. Please try again.');
            }
        });
    }

    function closeModal() {
        $('#viewnotice').modal('hide');
    }

    $(function () {
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
</script>
</body>
</html>