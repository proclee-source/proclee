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
                        <h4 class="mb-0">Legal Formats</h4>
                        
                        <div class="page-title-right">
                            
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
                    	        <ul class="nav nav-tabs nav-tabs-custom nav-justified d-none" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#category_detail" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-list-ul"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Detail</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" href="#meta_detail" role="tab">
                                            <span class="d-block d-sm-none"><i class="uil uil-plus"></i></span>
                                            <span class="d-none d-sm-block"><i class="uil uil-plus"></i>Meta Detail</span>
                                        </a>
                                    </li>
                                </ul>
                        <div class="tab-content p-3 text-muted">
                            <div class="tab-pane active" id="category_detail" role="tabpanel">
                                <form action="<?= current_url() ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                                    <?= csrftoken() ?>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="validationCustom01">Title</label>
                                                        <input name="title" type="text" class="form-control" id="validationCustom01" placeholder="Title" value="" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label class="form-label" for="validationCustom02">Description</label>
                                                       <textarea name="desp" id="desp1" required class="form-control" placeholder="Description" rows="5"></textarea>
                                                       
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" id="mainusbbar">
                                                <div class="col-12">
                                                    <div class="row">
                                                        <div class="col-md-5">
                                                            <div class="form-group">
                                                                <label>Image</label>
                                                                <input type="file" name="usbimg[]" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-5">
                                                            <div class="form-group">
                                                                <label>Title</label>
                                                                <input type="text" name="usbtitle[]" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-2 d-flex align-items-end justify-content-end">
                                                            <button type="button" onclick="usbbar()" class="btn btn-info">+</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row mb-3" id="mainbar">
                                                <div class="col-12">
                                                    <div class="row">
                                                        <div class="col-md-11">
                                                            <div class="form-group">
                                                                <label>Title</label>
                                                                <input type="text" name="bar[]" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-1 d-flex align-items-end justify-content-end">
                                                            <button type="button" onclick="addbar()" class="btn btn-info">+</button>
                                                        </div>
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
</div>                

<div id="usbbar" class="d-none">
    <div class="col-12 mt-3 mainusb" id="usb">
        <div class="row">
            <div class="col-md-5">
                <div class="form-group">
                    <label>Image</label>
                    <input type="file" name="usbimg[]" class="form-control">
                </div>
            </div>
            <div class="col-md-5">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="usbtitle[]" class="form-control">
                </div>
            </div>
            <div class="col-md-2 d-flex align-items-end justify-content-end">
                <button type="button" class="btn btn-danger renoveusb"  onclick="removeusbbar(this)" data-id="1" class="btn btn-info">-</button>
                <button type="button" onclick="usbbar()" class="btn btn-info ms-1">+</button>
            </div>
        </div>
    </div>
</div>
<div id="conbar" class="d-none">
    <div class="col-md-12 mt-3 mainbar" id="bar">
        <div class="row">
            <div class="col-md-11">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="bar[]" class="form-control">
                </div>
            </div>
            <div class="col-md-1 d-flex align-items-end justify-content-end">
                <button type="button" class="btn btn-danger renoveusb"  onclick="removebar(this)" data-id="1" class="btn btn-info">-</button>
                <button type="button" onclick="addbar()" class="btn btn-info ms-1">+</button>
            </div>
        </div>
    </div>
</div>
<?php require_once('footer.php'); ?>
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>
<style>
.mceStatusbar{
    display:none !important;
}
table.mceLayout, textarea.tinyMCE {
    width: 100% !important;
}
@media (max-width: 786px) {
    .mceToolbar td {
        display:table-row;
        float: left;
    }
    .mceToolbar td:nth-of-type(11){
        clear: left;
    }
}
</style>
<script type="text/javascript" src="<?php echo base_url()?>assets/admins/jscripts/tiny_mce/tiny_mce.js"></script>
<script type="text/javascript">
    tinyMCE.init({
        mode : "exact",
        elements : "desp1",
        theme : "advanced",
        plugins : " jbimages,autolink,lists,pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template,wordcount,advlist,autosave,pramukhime",
        language : "en",
        // Theme options
        theme_advanced_buttons1 : "save,newdocument,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,formatselect,fontselect,fontsizeselect,link,unlink,anchor,image,jbimages,code,|,insertdate,inserttime,preview,|,forecolor,backcolor"
    });

    var count=1;

    function usbbar(){
        $('#usbbar .mainusb').attr('id','usb'+count);
        $('#usbbar .renoveusb').attr('data-id',count);
        count++;
        var htmltext=$('#usbbar').html();
        $('#mainusbbar').append(htmltext);
    }

    function removeusbbar(re){
        var id=$(re).attr('data-id');
        $('#usb'+id).remove();
    }

    function addbar(){
        $('#conbar .mainbar').attr('id','bar'+count);
        $('#conbar .renoveusb').attr('data-id',count);
        count++;
        var htmltext=$('#conbar').html();
        $('#mainbar').append(htmltext);
    }

    function removebar(re){
        var id=$(re).attr('data-id');
        $('#bar'+id).remove();
    }
</script>
