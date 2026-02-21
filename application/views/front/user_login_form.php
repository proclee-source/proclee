<?php $this->load->view('front/header'); ?>

<!-- Include Bootstrap JS if not already included -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
  .google-btn {
    display: inline-flex;
    align-items: center;
    background: #fff;
    border-radius: 54px;
    padding: 8px 16px;
    text-decoration: none;
    border: 1px solid #dadce0;
    font-family: Roboto, sans-serif;
    font-size: 20px;
    color: #3c4043;
    box-shadow: 0 1px 2px rgba(0,0,0,0.1);
    transition: box-shadow 0.2s ease;
  }

  .google-btn:hover {
    box-shadow: 0 2px 4px rgba(0,0,0,0.2);
  }

  .google-btn img {
    width: 30px;
    height: 30px;
    margin-right: 8px;
  }

  .modal-body .form-control {
    font-size: 15px;
  }

  .modal-header {
    border-bottom: none;
  }

  .modal-footer {
    border-top: none;
  }
</style>

<!-- Bootstrap Modal -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
     <div class="modal-header">
  <h5 class="modal-title" id="loginModalLabel">User Login</h5>
  <button type="button" class="btn-close" onclick="window.location.href='<?= base_url(); ?>'" aria-label="Close"></button>
</div>

      <div class="modal-body">

        <div class="text-center mb-3">
          <a href="<?= base_url('login/google_login') ?>" class="google-btn">
            <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google logo">
            <span>Continue with Google</span>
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
          <div class="form-group mb-3">
            <input class="form-control" type="email" name="email" placeholder="Login Email" required>
          </div>

          <div class="form-group mb-3">
            <input class="form-control" type="password" name="password" placeholder="Login Password" required>
          </div>

          <div class="d-flex justify-content-between mb-3">
            <p class="mb-0" style="font-size: 14px;">
              Don’t have an account?
              <a href="<?= base_url('user-signup') ?>">Create an Account</a>
            </p>
            <a href="<?= base_url('forgot-password') ?>" class="text-muted" style="font-size: 14px;">Forgot password?</a>
          </div>

          <div class="form-group text-center">
            <button class="btn btn-primary px-4" type="submit">Login</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript to auto-open modal on page load -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var loginModal = new bootstrap.Modal(document.getElementById('loginModal'), {
      keyboard: false,
      backdrop: 'static'
    });
    loginModal.show();
  });
</script>

<?php $this->load->view('front/footer'); ?>
