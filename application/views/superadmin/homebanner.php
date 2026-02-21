<?php require_once("header.php");?>
<link href="<?=base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
<link href="<?=base_url() ?>new_assets/libs/dropzone/dropzone.css" rel="stylesheet" type="text/css" />
<style>
table input[switch]+label{
	width: 54px;
}
table input[switch]:checked+label:after{
	left: 32px;
}
.drop-zone {
    max-width: 100%;
    padding: 25px;
    border: 2px dashed #ccc;
    border-radius: 6px;
    text-align: center;
    cursor: pointer;
}
.drop-zone__prompt {
    font-size: 16px;
}
.drop-zone__preview img,
.drop-zone__preview video {
    display: block;
    margin-top: 10px;
    max-width: 100%;
    max-height: 180px;
}
</style>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">Home Banner</h4>
                        <div class="page-title-right"></div>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
            <?php if($this->session->has_userdata('msg')){ ?>
            <div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert">
                <i class="uil uil-check me-2"></i>
                <?= strip_tags($this->session->flashdata('msg')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php } ?>
            <?php if($this->session->has_userdata('err')){ ?>
            <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
                <i class="uil uil-exclamation-octagon me-2"></i>
                <?= strip_tags($this->session->flashdata('err')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php } ?>

            <!-- Tabs -->
            <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#category_list" role="tab">
                        <span class="d-none d-sm-block"><i class="uil uil-list-ul"></i> Banner List</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#add_category" role="tab">
                        <span class="d-none d-sm-block"><i class="uil uil-plus"></i> Add Banner</span>
                    </a>
                </li>
            </ul>

            <div class="tab-content p-3 text-muted">
                <!-- Banner List Tab -->
                <div class="tab-pane active" id="category_list" role="tabpanel">
                    <div class="table-responsive p-3">
                        <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap">
                            <thead>
                                <tr>
                                    <th>S. no.</th>
                                    <th>Image/Video</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="sortable-1">
                                <?php 
                                $count=1;
                                if(!empty($getslider)){
                                    foreach($getslider as $row){
                                ?>
                                <tr id="<?= $row->id ?>">
                                    <td><?= $count ?></td>
                                  <td>
    <?php 
    $ext = strtolower(pathinfo($row->slidepic, PATHINFO_EXTENSION));
    if($ext == 'webm' || $ext == 'mp4'){ ?>
        <video width="50" height="50" controls>
            <source src="<?= base_url()."allimgs/home_images/banner/".$row->slidepic ?>" type="video/<?= $ext ?>">
        </video>
    <?php } else { ?>
        <img src="<?= base_url()."allimgs/home_images/banner/".$row->slidepic ?>" height="50" width="50">
    <?php } ?>
</td>

                                    <td>
                                        <a href="<?= admin_url('editbanner/?id=').base64_encode($row->id) ?>" class="btn btn-info"><i class="fa fa-edit"></i></a>
                                        <a href="<?= admin_url('deletebannerpic/?id=').base64_encode($row->id) ?>" onClick="return confirm('Are you sure want to Delete this record ?');" class="btn btn-danger"><i class="fa fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php $count++; } } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Add Banner Tab -->
                <div class="tab-pane" id="add_category" role="tabpanel">
                    <form action="<?= current_url() ?>" method="post" enctype="multipart/form-data" class="custom-validation" novalidate>
                        <?= csrftoken() ?>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label" for="validationCustom04">Image/Video (Size : <span id="size-width"></span> X <span id="size-height"></span>) <span class="text-danger">*</span></label>
                                    <div class="drop-zone">
                                        <span class="drop-zone__prompt d-grid"><i class="display-4 text-muted uil uil-cloud-upload"></i>Choose a file or Drop file here</span>
                                        <input type="file" name="file" accept="image/*,video/webm,video/mp4" required class="drop-zone__input">
                                        <div class="drop-zone__preview"></div>
                                    </div>
                                </div>
                                <input type="hidden" name="test" value="1">
                            </div>
                        </div>
                        <button class="btn btn-primary" type="submit">Submit</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once('footer.php'); ?>

<style>
.pagination{
	float:right;
}
</style>

<script src="<?= base_url() ?>new_assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/jszip/jszip.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/pdfmake/build/pdfmake.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/pdfmake/build/vfs_fonts.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>

<script>
$(document).ready(function() {
    var table = $('#datatable-buttons').DataTable({
        lengthChange: false,
        buttons: ['copy', 'excel', 'pdf', 'colvis']
    });
    table.buttons().container().appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');
    $(".dataTables_length select").addClass('form-select form-select-sm');

    // Dropzone preview for Add Banner tab
  // Dropzone preview for Add Banner tab
$('.drop-zone__input').on('change', function(e){
    const previewContainer = $(this).siblings('.drop-zone__preview');
    previewContainer.html(''); // Clear preview
    const file = this.files[0];
    if(!file) return;
    const ext = file.name.split('.').pop().toLowerCase();

    if(ext === 'webm' || ext === 'mp4'){  // <-- handle both video types
        const video = $('<video>', {width:320, height:180, controls:true});
        video.append($('<source>', {src: URL.createObjectURL(file), type:'video/' + ext}));
        previewContainer.append(video);
    } else { // images
        const img = $('<img>', {width:191, height:60, src: URL.createObjectURL(file)});
        previewContainer.append(img);
    }
});

});
</script>
