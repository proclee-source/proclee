<?php require_once("header.php");?>
<link href="<?=base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />
<style>
table input[switch]+label{
	width: 54px;
}
table input[switch]:checked+label:after{
	left: 32px;
}
/* Drop-zone preview styling */
.drop-zone__preview {
    margin-top: 10px;
    max-width: 320px;
}
</style>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">Home Banner Edit</h4>
                        <div class="page-title-right"></div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <?php if($this->session->has_userdata('msg')): ?>
                            <div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert">
                                <i class="uil uil-check me-2"></i>
                                <?= strip_tags($this->session->flashdata('msg')) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <?php endif; ?>

                            <?php if($this->session->has_userdata('err')): ?>
                            <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                                <i class="uil uil-exclamation-octagon me-2"></i>
                                <?= strip_tags($this->session->flashdata('err')) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <?php endif; ?>

                            <form action="<?= admin_url('editbanner/?id='.$_GET['id']) ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                <?= csrftoken() ?> 

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label" for="validationCustom04">
                                                Image/Video (Size : <span id="size-width"></span> X <span id="size-height"></span>) 
                                                <span class="text-danger">*</span>
                                            </label>
                                            <div class="drop-zone">
                                                <span class="drop-zone__prompt d-grid">
                                                    <i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here
                                                </span>
                                                <input type="file" name="file" accept="image/*,video/webm,video/mp4" required class="drop-zone__input">
                                            </div>
                                        </div>

                                        <?php
                                        $file_path = base_url() . "allimgs/home_images/banner/" . $presliderinfo->slidepic;
                                        $file_ext = pathinfo($presliderinfo->slidepic, PATHINFO_EXTENSION);
                                        ?>
                                        <div class="mb-3 drop-zone__preview">
                                            <?php if(in_array(strtolower($file_ext), ['webm'])): ?>
                                                <video width="320" height="180" controls id="blah">
                                                    <source src="<?= $file_path ?>" type="video/webm">
                                                    Your browser does not support the video tag.
                                                </video>
                                            <?php else: ?>
                                                <img src="<?= $file_path ?>" width="191" height="60" id="blah">
                                            <?php endif; ?>
                                            <input type="hidden" name="old-slide" value="<?= $presliderinfo->slidepic; ?>">
                                        </div>
                                    </div>
                                </div>

                                <button class="btn btn-primary" type="submit">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
</div>

<?php require_once('footer.php'); ?>
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>
<script>
// Optional: Preview new file immediately when selected
document.querySelector('.drop-zone__input').addEventListener('change', function(e) {
    const previewContainer = document.querySelector('.drop-zone__preview');
    previewContainer.innerHTML = ''; // Clear old preview
    const file = e.target.files[0];
    if(!file) return;

    const ext = file.name.split('.').pop().toLowerCase();

    if(ext === 'webm') {
        const video = document.createElement('video');
        video.width = 320;
        video.height = 180;
        video.controls = true;
        video.src = URL.createObjectURL(file);
        previewContainer.appendChild(video);
    } else {
        const img = document.createElement('img');
        img.width = 191;
        img.height = 60;
        img.src = URL.createObjectURL(file);
        previewContainer.appendChild(img);
    }
});
</script>
