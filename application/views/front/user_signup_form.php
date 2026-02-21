<?php $this->load->view('front/header'); ?>
<!-- Bootstrap CSS CDN (added in case not already included in header) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">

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
        height: 45px !important;
        padding-top: 5px;
    }
    .fa-info-circle {
        color: #00597b;
    }
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    input[type=number] {
        -moz-appearance: textfield;
    }
    .google-btn {
        display: inline-flex;
        align-items: center;
        background: #fff;
        border-radius: 54px;
        padding: 8px 16px;
        text-decoration: none;
        border: 1px solid #dadce0;
        font-family: Roboto, sans-serif;
        font-size: 25px;
        color: #3c4043;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        transition: box-shadow 0.2s ease;
    }
    .google-btn:hover {
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    .google-btn img {
        width: 40px;
        height: 40px;
        margin-right: 8px;
    }
    /* Ensure modal is centered and sized appropriately */
    .modal-content {
        border-radius: 10px;
    }
    /* Fix Select2 dropdown z-index issue inside modal */
    .select2-container--open .select2-dropdown {
        z-index: 2050; /* Higher than Bootstrap modal's z-index (1040) */
    }
    .select2-container {
        width: 100% !important;
    }
</style>

<section class="banner_section">
    <div class="container">
        <h2>User Signup</h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= current_url() ?>">User Signup</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Modal for signup form -->
<div class="modal fade" id="signupModal" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
  <h5 class="modal-title" id="loginModalLabel">User Signup</h5>
  <button type="button" class="btn-close" onclick="window.location.href='<?= base_url(); ?>'" aria-label="Close"></button>
</div>
            <div class="modal-body">
                <section class="contact py-3">
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-12">
                                <div class="text-center mb-4">
                                    <a href="<?= base_url('login/google_login') ?>" class="google-btn">
                                        <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google logo">
                                        <span>Sign up with Google</span>
                                    </a>
                                </div>

                                <div class="text-center mb-3">
                                    <hr class="mb-2">
                                    <span style="position: relative; top: -22px; background: #fff; padding: 0 15px;">or</span>
                                </div>

                                <?php if ($this->session->flashdata('msg') != "") { ?>
                                    <div class="alert alert-info"><?= $this->session->flashdata('msg'); ?></div>
                                <?php } ?>

                                <form action="<?= current_url(); ?>" method="post">
                                    <?= csrftoken() ?>

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group mb-2">
                                                <input class="form-control" type="text" name="name" placeholder="Name*" required value="<?= isset($success_message) ? '' : set_value('name') ?>">
                                                <?= form_error('name') ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group mb-2">
                                                <input class="form-control" type="email" name="email" id="email" placeholder="Email*" required value="<?= isset($success_message) ? '' : set_value('email') ?>">
                                                <?= form_error('email') ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group mb-2">
                                                <input class="form-control" type="number" name="phone" id="phone" placeholder="Phone*" required value="<?= isset($success_message) ? '' : set_value('phone') ?>">
                                                <?= form_error('phone') ?>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group mb-2">
                                                <select class="form-control" name="state_id" id="state_id" onfocus="selectcity(this.value)" style="line-height: 1.9;">
                                                    <option value="">Select State</option>
                                                    <?php if (!empty($statedata)) {
                                                        foreach ($statedata as $value) { ?>
                                                            <option value="<?= $value->st_id ?>"><?= $value->st_name ?></option>
                                                    <?php } } ?>
                                                </select>
                                                <?= form_error('state_id') ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group mb-2">
                                                <select class="form-select" name="city_id" id="city_id" required style="line-height: 1.9;">
                                                    <option value="">Select City</option>
                                                </select>
                                                <?= form_error('city_id') ?>
                                            </div>
                                        </div>

                                        <div class="col-lg-6">
                                            <div class="form-group mb-2">
                                                <input class="form-control" type="password" name="password" id="password" placeholder="Password*" required value="<?= isset($success_message) ? '' : set_value('password') ?>">
                                                <?= form_error('password') ?>
                                                <div id="message1" class="text-danger"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group mb-2">
                                                <input class="form-control" type="password" name="cpassword" id="cpassword" placeholder="Confirm Password*" required value="<?= isset($success_message) ? '' : set_value('cpassword') ?>">
                                                <?= form_error('cpassword') ?>
                                                <div id="message2" class="text-danger"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12">
                                            <p style="font-size: 13px;">
                                                Already have an account? <a href="<?= base_url('user-login') ?>">Log In</a>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-lg-12 text-center">
                                            <button class="btn btn-primary px-4" type="submit">Signup</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('front/footer'); ?>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.14.1/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // Initialize Select2 after modal is shown
    document.addEventListener('DOMContentLoaded', function () {
        var signupModal = new bootstrap.Modal(document.getElementById('signupModal'), {
            backdrop: 'static', // Prevents closing by clicking outside
            keyboard: false // Prevents closing with ESC key
        });

        // Show modal and initialize Select2
        signupModal.show();
        $('#signupModal').on('shown.bs.modal', function () {
            $('#city_id').select2({
                dropdownParent: $('#signupModal'), // Attach dropdown to modal to fix z-index
                width: '100%'
            });
            // Reinitialize city dropdown with current state value
            selectcity($('#state_id').val());
        });

        // Reinitialize Select2 on state change to ensure dropdown works
        $('#state_id').on('change', function () {
            selectcity(this.value);
        });
    });

    function selectcity(id) {
        $.ajax({
            url: "<?= base_url('welcome/city') ?>",
            type: "get",
            data: { state_id: id },
            success: function (data) {
                $('#city_id').html(data);
                // Trigger Select2 update after AJAX
                $('#city_id').select2({
                    dropdownParent: $('#signupModal'),
                    width: '100%'
                });
            }
        });
    }
</script>