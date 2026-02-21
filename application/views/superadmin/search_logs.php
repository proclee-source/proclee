<?php
$this->load->view('superadmin/header');
$this->load->view('superadmin/notice/notice_css');
?>
<link href="<?= base_url() ?>new_assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />

<style>
table th, table td {
    word-break: break-word;
    white-space: normal;
    vertical-align: top;
}

.table td, .table th {
    max-width: 300px;
}

th {
    width: auto;
}

.pagination {
    float: right;
}
</style>

<div class="main-content">
<div class="page-content">
<div class="container-fluid">

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-flex align-items-center justify-content-between">
            <h4 class="mb-0">Search Log List</h4>
        </div>
    </div>
</div>

<div class="row">
<div class="col-12">
<div class="card">
<div class="card-body">

<?php if ($this->session->flashdata('msg')) { ?>
    <div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert">
        <i class="uil uil-check me-2"></i>
        <?= strip_tags($this->session->flashdata('msg')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php } ?>

<?php if ($this->session->flashdata('err')) { ?>
    <div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
        <i class="uil uil-exclamation-octagon me-2"></i>
        <?= strip_tags($this->session->flashdata('err')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php } ?>

<div class="tab-content p-3 text-muted">
<table id="datatable-buttons"
    class="table table-striped table-bordered dt-responsive nowrap"
    style="border-collapse: collapse; border-spacing: 0; width: 100%;">
<thead>
<tr>
    <th>S.No.</th>
    <th>User Name</th>
    <th>Message</th>
    <th>Searched Parameters</th>
    <th>Result</th>
    <th>Date & Time</th>
</tr>
</thead>
<tbody>
<?php
$count = 1;
if (!empty($search_logs)) {
    foreach ($search_logs as $row) {
        $db_time = isset($row->time) ? $row->time : '';
        $display_time = $db_time ? date('d-m-Y h:i A', strtotime($db_time)) : '';
        $user = getablerow('tbl_user', ['id' => $row->user_id]);
        $user_name = $user ? $user->name : 'Guest / Deleted User';
        ?>
        <tr>
            <td><?= $count ?></td>
            <td><?= $user_name ?></td>
            <td><?= $row->message ?></td>
            <td><?= $row->searched_parameters ?></td>
            <td><?= $row->result_get ?></td>
            <td data-order="<?= $db_time ?>"><?= $display_time ?></td>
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
</div> <!-- End Page-content -->

<?php $this->load->view('superadmin/footer'); ?>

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
<script src="<?= base_url() ?>new_assets/libs/parsleyjs/parsley.min.js"></script>
<script src="<?= base_url() ?>new_assets/libs/dropzone/dropzone.js"></script>

<script>
$(document).ready(function () {
    $('.custom-validation').parsley();

    var table = $('#datatable-buttons').DataTable({
        order: [[5, 'desc']], // Sort by the Date & Time column
        lengthChange: false,
        buttons: ['copy', 'excel', 'pdf', 'colvis']
    });

    table.buttons().container()
        .appendTo('#datatable-buttons_wrapper .col-md-6:eq(0)');

    $(".dataTables_length select").addClass('form-select form-select-sm');
});
</script>
</div>
