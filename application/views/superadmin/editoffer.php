<?php require_once("header.php");?>
<link href="<?=base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />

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
                            <h4 class="mb-0">Offer</h4>
                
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
								if($this->session->has_userdata('msg')){
								?>
                            	<div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert">
                                	<i class="uil uil-check me-2"></i>
                                    <?= strip_tags($this->session->flashdata('msg')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php
								}
								if($this->session->has_userdata('err')){
								?>
                                <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                                	<i class="uil uil-exclamation-octagon me-2"></i>
                                    <?= strip_tags($this->session->flashdata('err')) ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <?php
								}
								?>
                                    	<form action="<?= current_url() ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                        <div class="mb-3">
                                                <label class="form-label" for="validationCustom01">Title <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="name" value="<?= $getrow->title ?>" required>
                                        </div>
                                        <div class="mb-3">
                                        	<label class="form-label" for="validationCustom01">Description</label>
                                        	<textarea name="desp" id="desc" class="form-control" style="height:400px;"><?= $getrow->desp ?></textarea>
                                        </div>
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom04">Image (Size : 911 X 350) <span class="text-danger">*</span></label>
                                                <input type="hidden" name="old-file" value="<?= $getrow->image; ?>">
                                                <div class="drop-zone">
                                                
                                                <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here</span>
                                                <input type="file" name="fileicon" accept="image/*" required class="drop-zone__input">
                                              </div>
                                            </div>
                                    <button class="btn btn-primary" type="submit">Submit form</button>
                                </form>
                                 </div>
                            </div>
                         </div>
                      </div>
                </div>
            </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

<?php require_once('footer.php'); ?>
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>

 <style>
.mceStatusbar { display:none !important;}
table.mceLayout, textarea.tinyMCE { width: 100% !important;}
@media (max-width: 786px) {
.mceToolbar td {display:table-row;float: left;}
.mceToolbar td:nth-of-type(11){clear: left;}
}
</style>

<script type="text/javascript" src="<?php echo base_url()?>assets/admins/jscripts/tiny_mce/tiny_mce.js"></script>
<script type="text/javascript">
tinyMCE.init({
mode : "exact",
elements : "desc",
theme : "advanced",
plugins : "jbimages,autolink,lists,pagebreak,style,layer,table,preview,media,contextmenu,paste,directionality,fullscreen,noneditable",
language : "en",
// Theme options
theme_advanced_buttons1 : "bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,formatselect,fontsizeselect,link,unlink,anchor,jbimages,code,|preview,|,forecolor,backcolor,table,bullist,numlist"
});
</script>
