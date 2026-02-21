<?php require_once("header.php"); ?>
<link href="<?= base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />
<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">Peroperty News</h4>

                        <div class="page-title-right">
                            <!--<ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Utility</a></li>
                                    <li class="breadcrumb-item active">Starter Page</li>
                                </ol>-->
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <?php
                            if ($this->session->has_userdata('msg')) {
                                ?>
                                <div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert">
                                    <i class="uil uil-check me-2"></i>
                                    <?= strip_tags($this->session->flashdata('msg')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                                <?php
                            }
                            if ($this->session->has_userdata('err')) {
                                ?>
                                <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                                    <i class="uil uil-exclamation-octagon me-2"></i>
                                    <?= strip_tags($this->session->flashdata('err')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                                <?php
                            }
                            ?>
                            <form action="<?= admin_url('property_latest_news_edit/?id=' . $_GET['id']) ?>" method="post"
                                enctype="multipart/form-data" class="custom-validation" novalidate>
                                <?= csrftoken() ?>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">City <span class="text-danger">*</span></label>
                                        <select class="form-control" name="city_id" required>
                                            <option value="">Select City</option>
                                            <?php foreach ($cities as $city): ?>
                                                <option value="<?= $city->cid ?>" <?= ($city->cid == $gettestrow->city_id) ? 'selected' : '' ?>>
                                                    <?= $city->name ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Publish Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="date" value="<?= $gettestrow->date ?>" required>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="title"
                                        value="<?= $gettestrow->title ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">News Paper<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="news_paper"
                                        value="<?= $gettestrow->news_paper ?>" required>
                                </div>
                                
                                <div class="mb-3">
    <label class="form-label" for="validationCustom04">Image<span class="text-danger">*</span></label>
    <input type="hidden" name="oldimg" value="<?= $gettestrow->pn_img; ?>">

    <?php
    // Determine image URL
    $local_path = FCPATH."allimgs/home_images/propertynews/".$gettestrow->pn_img;
    $img_url = (file_exists($local_path) && !empty($gettestrow->pn_img))
        ? base_url('allimgs/home_images/propertynews/'.$gettestrow->pn_img)
        : (filter_var($gettestrow->pn_img, FILTER_VALIDATE_URL) ? $gettestrow->pn_img : '');
    ?>

    <?php if($img_url != ''): ?>
        <div class="mb-2">
            <img src="<?= $img_url ?>" width="150" class="img-thumbnail">
        </div>
    <?php endif; ?>

    <div class="drop-zone">
        <span class="drop-zone__prompt d-grid">
            <i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here
        </span>
        <input type="file" name="blogpic" accept="image/*" class="drop-zone__input">
    </div>
</div>

                                <!-- <div class="mb-3">
                                    <label class="form-label">Description <span class="text-danger">*</span></label>
                                    <textarea name="content" id="desc"
                                        style="height:400px; width: 100%"><?= $gettestrow->content ?></textarea>
                                </div> -->
                                <button class="btn btn-primary" type="submit">Submit form</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

    <?php require_once('footer.php'); ?>
    <script src="<?= base_url() ?>new_assets/libs/parsleyjs/parsley.min.js"></script>
    <script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>
    <script>
        $(document).ready(function () {
            $('.custom-validation').parsley();
        });
    </script>
    <style>
        .mceStatusbar {
            display: none !important;
        }

        table.mceLayout,
        textarea.tinyMCE {
            width: 100% !important;
        }

        @media (max-width: 786px) {
            .mceToolbar td {
                display: table-row;
                float: left;
            }

            .mceToolbar td:nth-of-type(11) {
                clear: left;
            }
        }
    </style>
    <script type="text/javascript" src="<?php echo base_url() ?>assets/admins/jscripts/tiny_mce/tiny_mce.js"></script>
    <script type="text/javascript">
        tinyMCE.init({
            mode: "exact",
            elements: "desc",
            theme: "advanced",
            plugins: " jbimages,autolink,lists,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template,wordcount,advlist,autosave,pramukhime",
            language: "en",
            // Theme options
            theme_advanced_buttons1: "save,newdocument,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,formatselect,fontselect,fontsizeselect,link,unlink,anchor,image,jbimages,code,|,insertdate,inserttime,preview,|,forecolor,backcolor"
        });
    </script>