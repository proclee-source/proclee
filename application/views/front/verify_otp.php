<?php $this->load->view('front/header'); ?>

<!-- Bootstrap JS (if not already included) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
  /* Chrome, Safari, Edge, Opera */
  input::-webkit-outer-spin-button,
  input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }

  /* Firefox */
  input[type=number] {
    -moz-appearance: textfield;
  }
</style>

<!-- OTP Modal -->
<div class="modal fade" id="otpModal" tabindex="-1" aria-labelledby="otpModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title" id="otpModalLabel">Verify OTP</h5>
        <button type="button" class="btn-close" onclick="window.location.href='<?= base_url(); ?>'" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?php if($this->session->flashdata('msg')!="") { ?>  
          <?= $this->session->flashdata('msg'); ?>
        <?php } ?>
        <form action="<?= current_url();?>" method="post">
          <?= csrftoken() ?>
          <div class="form-group mb-2">
            <input class="form-control" type="text" name="phone_code_verify" required value="<?= $this->session->userdata('phone_code') ?>" readonly>
          </div>
          <div class="form-group mb-2">
            <input class="form-control" type="number" name="otp_code_verify" placeholder="Enter 4 digit OTP received in mobile" required>
          </div>
        <div class="mb-2">
        <a href="javascript:void(0)" id="resendOtpBtn" style="cursor:pointer;color:#0d6efd;font-weight:600;">Resend OTP</a>
<p id="otpMsg"></p>
        </div>
          <div class="form-group text-center mb-2">
            <button class="btn btn-primary" type="submit">Submit OTP</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- Auto-show Modal -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var otpModal = new bootstrap.Modal(document.getElementById('otpModal'), {
      keyboard: false,
      backdrop: 'static'
    });
    otpModal.show();
  });

</script>
<script>
document.getElementById('resendOtpBtn').addEventListener('click', function () {

    const btn = this;
    const msg = document.getElementById('otpMsg');

    btn.style.pointerEvents = 'none';
    msg.style.color = '#0d6efd';
    msg.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending OTP...';

    fetch("<?= base_url('welcome/resend_otp') ?>", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        }
    })
    .then(res => res.json())
    .then(data => {


        if (data.status === "success") {
            msg.style.color = "green";
            msg.innerText = "OTP sent again. Please check your mobile number.";
        } else {
            msg.style.color = "red";
            msg.innerText = data.message || "Failed to resend OTP.";
        }

        // Enable resend after 30 seconds
        setTimeout(() => {
            btn.style.pointerEvents = 'auto';
        }, 30000);
    })
    .catch(() => {
        msg.style.color = "red";
        msg.innerText = "Server error. Please try again.";
        btn.style.pointerEvents = 'auto';
    });
});
</script>


<?php $this->load->view('front/footer'); ?>
