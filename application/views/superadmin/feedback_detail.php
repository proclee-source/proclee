<?php require_once("header.php");?>
<!-- Sweet Alert-->
<link href="<?=base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
<style>
table input[switch]+label{
	width: 77px;
}
table input[switch]:checked+label:after{
	left: 54px;
}
</style>
<div class="main-content">
<div class="page-content">
<div class="container-fluid">

<!-- start page title -->
<div class="row">
<div class="col-12">
<div class="page-title-box d-flex align-items-center justify-content-between">
<h4 class="mb-0">Contact Us Detail</h4>
<div class="page-title-right">
</div>
</div>
</div>
</div>
<!-- end page title -->

<div class="row">
<div class="col-12">
<div class="card">
<div class="card-body">

<?php if($this->session->flashdata('msg')){ ?>
<div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert">
<i class="uil uil-check me-2"></i>
<?= strip_tags($this->session->flashdata('msg')) ?>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php } ?>

<?php if($this->session->flashdata('err')){ ?>
<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
<i class="uil uil-exclamation-octagon me-2"></i>
<?= strip_tags($this->session->flashdata('err')) ?>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php } ?>


<div class="tab-content p-3 text-muted">
<table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">
<thead>
<tr>
<th>S. no.</th>
<th>Name</th>
<th>Mobile No.</th>
<th>Email</th>
<th>Subject</th>
<th>Message</th>
<th>Image</th>
<th>Feedback Date</th>
</tr>
</thead>
<tbody>
<?php 
$count=1;
if(!empty($getfeedback)){
foreach($getfeedback as $row){
?> 
<tr>
<td><?= $count; ?></td>
<td><?= $row->name; ?></td>
<td><?= $row->phone; ?></td>
<td><?= $row->email; ?></td>
<td>
<?php
if ($row->experience == "Excellent") {
echo "🌟 Excellent - Saved me from a risky";
} elseif ($row->experience == "Good") {
echo "👍 Good - Useful, but could be even better";
} else {
echo "😐 Okay - I expected more details";
}
?>
</td>
<td><?= $row->message ?></td>
<td>
<?php if (!empty($row->image)) { ?>
<a href="<?= base_url($row->image) ?>" target="_blank">
<img src="<?= base_url($row->image) ?>" style="width:60px;height:60px;object-fit:cover;border-radius:4px;" alt="Feedback Image">
</a>
<?php } else { ?>
N/A
<?php } ?>
</td>
<td><?= $row->created_at ?></td>
</tr>
<?php
$count++;
}
}
?>
</tbody>
</table>
</div>

</div>
</div>
</div>
</div>

</div> <!-- container-fluid -->
</div>
<!-- End Page-content -->

<?php require_once('footer.php'); ?>

<style>
.pagination{
	float:right;
}
</style>

<!-- Required datatable js -->
<script src="<?= base_url() ?>new_assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<!-- Buttons examples -->
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/jszip/jszip.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/pdfmake/build/pdfmake.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/pdfmake/build/vfs_fonts.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
<!-- Sweet alert init js-->
<script src="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/parsleyjs/parsley.min.js"></script>
<!-- Plugins js -->
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>

<script>
$(document).ready(function() {
$('.cat-delete').click(function () {
var dataid=$(this).data('id');
Swal.fire({
title: 'Are you sure?',
text: $(this).data('html'),
icon: 'warning',
showCancelButton: true,
confirmButtonText: 'Yes, delete it!',
cancelButtonText: 'No, cancel!',
confirmButtonClass: 'btn btn-success mt-2',
cancelButtonClass: 'btn btn-danger ms-2 mt-2',
buttonsStyling: false
}).then(function (result) {
if (result.value) {
Swal.fire({
title: 'Please Wait...',
icon: 'warning',
showConfirmButton:false
})
$.ajax({
url: "<?= base_url() ?>superadmin/deletecategory/"+dataid,
type:'post',
data:{},
success:function(data){
if(data!=''){
data=jQuery.parseJSON(data);
if(data.status==200){
Swal.fire({
title: 'Deleted!',
text: data.msg,
icon: 'success'
}).then(function (result) {
window.location.reload();
});
}else if(data.status==400){
Swal.fire({
title: 'Something Went Wrong',
text: data.msg,
icon: 'error'
})
}
}else{
Swal.fire({
title: 'Something Went Wrong',
icon: 'error'
})
}
}
});
} else if (result.dismiss === Swal.DismissReason.cancel) {
Swal.fire({
title: 'Cancelled',
text: 'Your category is safe :)',
icon: 'error'
})
}
});
});

$('.custom-validation').parsley();

$('.status').on('change',function(e){
var checkbox=this;
if(checkbox.checked){
$(this).val('1');
}else{
$(this).val('2');
}
Swal.fire({
title: 'Please Wait...',
icon: 'warning',
showConfirmButton:false
});
$.ajax({
url: "<?= base_url() ?>superadmin/updatecategorystatus/",
type:'post',
data:{id:$(this).data('id'),status:$(this).val()},
success:function(data){
if(data!=''){
data=jQuery.parseJSON(data);
if(data.status==200){
Swal.fire({
title: 'Success',
text: data.msg,
icon: 'success'
})
}else if(data.status==400){
checkbox.checked = !checkbox.checked;
Swal.fire({
title: 'Something Went Wrong',
text: data.msg,
icon: 'error'
})
}
}else{
Swal.fire({
title: 'Something Went Wrong',
icon: 'error'
})
}
}
});
});

var table = $('#datatable-buttons').DataTable({
lengthChange: false,
buttons: ['copy', 'excel', 'pdf', 'colvis']
});
table.buttons().container()
.appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');

$(".dataTables_length select").addClass('form-select form-select-sm');

});
</script>