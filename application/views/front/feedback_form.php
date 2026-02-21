<?php $this->load->view('templates/header'); ?>

<section class="banner_section">
    <div class="container">
        <h2>Feedback Form</h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= current_url() ?>">Feedback Form</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>
<section class="contact">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="heading text-center">
                    <h2>Share your experience with us</h2>
                </div>
                <?php if ($this->session->userdata('success_message')) { ?>
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                        Swal.fire({
                            title: 'Thank you!',
                            text: 'We appreciate your feedback.',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then(function() {
                            <?php $this->session->unset_userdata('success_message'); ?>
                        });
                    </script>
                <?php } ?>
                <?php if ($this->session->userdata('error_message')) { ?>
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                        Swal.fire({
                            title: 'Error!',
                            text: '<?= $this->session->userdata('error_message'); ?>',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        }).then(function() {
                            <?php $this->session->unset_userdata('error_message'); ?>
                        });
                    </script>
                <?php } ?>
                <form action="<?= current_url(); ?>" method="post" enctype="multipart/form-data">
                    <?= csrftoken() ?>
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="form-group mb-2">
                                <input class="form-control" type="text" name="name" placeholder="Name*" required="" value="<?= isset($success_message) ? '' : set_value('name') ?>">
                                <?= form_error('name') ?>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <div class="form-group mb-2">
                                <input class="form-control" type="tel" name="phone" placeholder="Phone*" required="" maxlength="10" pattern="\d*" 
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '')" value="<?= isset($success_message) ? '' : set_value('phone') ?>">
                                <?= form_error('phone') ?>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-2">
                                <input class="form-control" type="email" name="email" required="" placeholder="Email" value="<?= isset($success_message) ? '' : set_value('email') ?>">
                                <?= form_error('email') ?>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="form-group mb-3">
                                <label class="d-block mb-2">
                                    <p style="font-size:17px;"><strong>Your opinion matters! How do you feel about Proclee?</strong></p>
                                </label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input radio-size" type="radio" name="experience" id="excellent" value="Excellent" required checked>
                                    <label class="form-check-label radio-label" for="excellent">🌟 Excellent - Saved me from a risky</label>
                                </div><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input radio-size" type="radio" name="experience" id="good" value="Good">
                                    <label class="form-check-label radio-label" for="good">👍 Good - Useful, but could be even better</label>
                                </div><br>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input radio-size" type="radio" name="experience" id="okay" value="Okay">
                                    <label class="form-check-label radio-label" for="okay">😐 Okay - I expected more details</label>
                                </div>
                                <label class="d-block mb-2">
                                    <p style="font-size:17px; margin-top:10px;"><strong>Got a story to share? Drop it here.</strong></p>
                                </label>
                                <?= form_error('experience') ?>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="form-group mb-2">
                                <textarea class="form-control" name="message" required="" placeholder="Feedback Message" rows="6"><?= isset($success_message) ? '' : set_value('message') ?></textarea>
                                <?= form_error('message') ?>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="form-group mb-2">
                                <label class="d-block mb-2">
                                    <p style="font-size:17px;"><strong>Upload your Photo (optional)</strong></p>
                                </label>
                                <input type="file" class="form-control" name="image" accept="image/*">
                                <div id="camera-section">
                                    <button type="button" class="btn btn-secondary mt-2" id="start-camera">Capture from Camera</button>
                                    <video id="video" autoplay></video>
                                    <canvas id="canvas"></canvas>
                                    <button type="button" class="btn btn-primary mt-2" id="capture" style="display:none;">Capture</button>
                                    <input type="hidden" name="captured_image" id="captured_image">
                                </div>
                                <?= form_error('image') ?>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-12">
                            <div class="form-group mb-2 text-center">
                                <button class="btn" type="submit">Submit</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const captureButton = document.getElementById('capture');
    const startCameraButton = document.getElementById('start-camera');
    const capturedImageInput = document.getElementById('captured_image');

    startCameraButton.addEventListener('click', async () => {
        try {
            const stream = await navigator.mediaDevices.getUserMedia({ video: true });
            video.srcObject = stream;
            video.style.display = 'block';
            canvas.style.display = 'none';
            captureButton.style.display = 'block';
        } catch (err) {
            Swal.fire({
                title: 'Error!',
                text: 'Unable to access camera. Please ensure camera permissions are granted.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });

    captureButton.addEventListener('click', () => {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        video.style.display = 'none';
        canvas.style.display = 'block';
        captureButton.style.display = 'none';
        capturedImageInput.value = canvas.toDataURL('image/jpeg');
        video.srcObject.getTracks().forEach(track => track.stop());
    });
</script>

<?php $this->load->view('templates/footer'); ?>