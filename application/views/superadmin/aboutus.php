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
                            <h4 class="mb-0">About Us</h4>
                
                            <div class="page-title-right">
                                <!--<ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Utility</a></li>
                                    <li class="breadcrumb-item active">Starter Page</li>
                                </ol>-->
                            </div>
                
                        </div>
                    </div>
                </div>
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
                                 
                                <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#category_list" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i>About</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#add_category" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-plus"></i>Our Vission /Our Mission </span>
                                        </a>
                                    </li>
                                    </ul>


                                <div class="tab-content p-3 text-muted">
                                    <div class="tab-pane active" id="category_list" role="tabpanel">
                                         <form action="<?= current_url() ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                             <?= csrftoken() ?> 
                                              <div class="mb-3">
                                                      <label class="form-label">Title <span class="text-danger">*</span></label>
                                                      <input type="text" class="form-control" name="title" value="<?php echo $getrowabout->title;?>" autocomplete="off" required>
                                              </div>
                                              
                                             <div class="mb-3">
                                                    <label class="form-label">About Description <span class="text-danger">*</span></label>
                                                  <textarea name="aboutdetail" id="desc" style="min-height:300px; width:100%"><?php echo $getrowabout->aboutdetail; ?></textarea>
                                             </div>
                                          <button class="btn btn-primary" type="submit">Submit form</button>
                                       </form>
                                    </div>
                                    <div class="tab-pane" id="add_category" role="tabpanel">
                                       
                                <form action="<?= current_url() ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                                <?= csrftoken() ?> 
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom04">Our Vission Image<span class="text-danger">*</span></label>
                                                <div class="drop-zone">
                                                    <?php
                                                    $required="required";
                                                    if(isset($getrow->vission_img) && (!empty($getrow->vission_img)))
                                                    {
                                                        $img=$getrow->vission_img;
                                                        $img_path=cloudinary_url($getrow->vission_img); 
                                                        $required="";                   
                                                    ?>
                                                
                                                        <div class="drop-zone__thumb" data-label="<?= $img_path ?>" style="background-image:url('<?= $img_path ?>');background-size: contain;background-repeat: no-repeat;background-position: center;background-color: transparent;"></div>
                                                     <input type="hidden" name="oldimg" id="old_img" value="<?php echo $img?>">
                                                    <?php } else
                                                    {?>
                                                    <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php }?>
                                                    <input type="file" name="vission_img" id="files" class="drop-zone__input <?php echo $required?>" <?php echo $required?>   accept="image/*">           
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Our Vission Description <span class="text-danger">*</span></label>
                                                <textarea name="vission_des"  id="desc" style="height:200px; width: 100%"><?php echo $getrow->vission_des; ?></textarea>
                                            </div>
                                        </div>
                                         <div class="col-lg-6">
                                            <div class="mb-3">
                                                <label class="form-label" for="validationCustom04">Our Mission  Image<span class="text-danger">*</span></label>
                                                 <div class="drop-zone">
                                                    <?php
                                                    $required="required";
                                                    if(isset($getrow->mission_img) && (!empty($getrow->mission_img)))
                                                    {
                                                        $img=$getrow->mission_img;
                                                        $img_path=cloudinary_url($getrow->mission_img); 
                                                        $required="";                   
                                                    ?>
                                                
                                                        <div class="drop-zone__thumb" data-label="<?= $img_path ?>" style="background-image:url('<?= $img_path ?>');background-size: contain;background-repeat: no-repeat;background-position: center;background-color: transparent;"></div>
                                                     <input type="hidden" name="oldimg" id="old_img" value="<?php echo $img?>">
                                                    <?php } else
                                                    {?>
                                                    <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i></span><?php }?>
                                                    <input type="file" name="mission_img" id="files" class="drop-zone__input <?php echo $required?>" <?php echo $required?>   accept="image/*">
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Our Mission Description <span class="text-danger">*</span></label>
                                                <textarea name="mission_des" id="desc" style="height:200px; width: 100%"><?php echo $getrow->mission_des; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                        <button class="btn btn-primary" type="submit">Submit form</button>
                                        </form>
                                    </div>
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
        elements : "desc,mission_des,vission_des",
     
        theme : "advanced",
        plugins : " jbimages,autolink,lists,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template,wordcount,advlist,autosave,pramukhime",
        language : "en",
        // Theme options
        theme_advanced_buttons1 : "save,newdocument,|,bold,italic|,justifyleft,justifycenter,justifyright,justifyfull,formatselect,fontselect,fontsizeselect,code|,forecolor,backcolor"
    });
var box=1,count=1;
function addmore(but){
	box++;
	console.log(box);
	var txt='<div class="col-md-12" ><label for="exampleInputEmail1">1/3 BOX <span class="error">*</span></label><i class="fa fa-minus-circle fa-pull-right text-danger" onclick="removemore(this)"></i><textarea name="box[]" id="box'+box+'" style="min-height:350px;"></textarea></div>';
	$(but).parent('div').before(txt);
	tinyMCE.init({
mode : "exact",
elements : "box"+box,
theme : "advanced",
plugins : "jbimages,autolink,lists,pagebreak,style,layer,table,preview,media,contextmenu,paste,directionality,fullscreen,noneditable",
language : "en",
// Theme options
theme_advanced_buttons1 : "bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,formatselect,fontsizeselect,link,unlink,anchor,jbimages,code,|preview,|,forecolor,backcolor,table,bullist,numlist"
});
}
function removemore(but){
	$(but).parent('div').remove();	
}
</script>
