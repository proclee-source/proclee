<?php $this->load->view('superadmin/header'); ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
    *{
        /*overflow:hidden;*/
    }
</style>
<div class="container-fluid mt-3" style="width: 83%; margin-left: 250px; margin-top: 5rem !important;">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-primary mb-0">Litigation List</h3>
        <div>
            <a href="<?= admin_url('litigation_add'); ?>" class="btn btn-success"><i class="uil uil-plus"></i> Add New</a>
            <a href="<?= admin_url('litigation_import'); ?>" class="btn btn-info"><i class="uil uil-import"></i> Import CSV</a>
        </div>
    </div>

    <!-- 🔷 Search Form -->
    <form method="get" class="mb-3">
        <div class="row g-2">
            <div class="col">
                <input type="text" name="project" value="<?= htmlspecialchars($this->input->get('project') ?? '') ?>" class="form-control" placeholder="Search Project">
            </div>
            <div class="col">
                <input type="text" name="khasra" value="<?= htmlspecialchars($this->input->get('khasra') ?? '') ?>" class="form-control" placeholder="Search Khasra">
            </div>
            <div class="col">
                <input type="text" name="address" value="<?= htmlspecialchars($this->input->get('address') ?? '') ?>" class="form-control" placeholder="Search Address">
            </div>
           
            <div class="col">
                <input type="text" name="colony" value="<?= htmlspecialchars($this->input->get('colony') ?? '') ?>" class="form-control" placeholder="Search Colony">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover align-middle mb-0">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>SNo.</th>
                            <th>Project Name</th>
                            <th>Khasra No.</th>
                            <th>State</th>
                            <th>City</th>
                            <th>Status</th>
                            <th>File</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
<?php 
$count = $counting;
if (!empty($results)) {
foreach ($results as $row) {
    $khasra_no = strlen($row->khasra_no) > 20
        ? substr($row->khasra_no, 0, 20) . '.. <a href="javascript:void(0)" data-bs-toggle="tooltip" title="' . htmlspecialchars($row->khasra_no) . '">Read More</a>'
        : htmlspecialchars($row->khasra_no);

    $pn_status = $row->pn_status == 1
        ? '<span class="badge bg-success">Active</span>'
        : '<span class="badge bg-danger">Inactive</span>';

    $toggle_status = $row->pn_status == 1 ? 2 : 1;
    $status_text = $row->pn_status == 1 ? 'Deactivate' : 'Activate';
    $pn_status = '<a href="javascript:void(0)" data-id="' . base64_encode($row->id) . '" rel="'.$toggle_status.'" data-html="Are you sure you want to '.$status_text.' this record?" class="data-status text-decoration-none">'.$pn_status.'</a>';

    $img = !empty($row->pn_img)
        ? '<a target="_blank" href="https://proclee.com/allimgs/legalServices/rera_litigation/'.$row->pn_img.'" class="btn btn-sm btn-outline-info"><i class="uil uil-eye"></i></a>'
        : '-';
?>
<tr>
    <td class="text-center"><?= $count ?></td>
    <td><?= htmlspecialchars($row->project_name) ?></td>
    <td><?= $khasra_no ?></td>
    <td><?= htmlspecialchars($row->state_name) ?></td>
<td><?= htmlspecialchars($row->city_name) ?></td>

    <td class="text-center"><?= $pn_status ?></td>
    <td class="text-center"><?= $img ?></td>
    <td class="text-center">
        <a href="<?= admin_url('litigation_edit?id='.base64_encode($row->id)) ?>" class="btn btn-sm btn-outline-primary me-1"><i class="uil uil-pen"></i></a>
        <a href="<?= admin_url('litigation_delete?id='.base64_encode($row->id)) ?>"
   data-id="<?= base64_encode($row->id) ?>"
   data-html="Are you sure you want to delete this record?"
   class="btn btn-sm btn-outline-danger data-delete">
   <i class="uil uil-trash-alt"></i>
</a>
    </td>
</tr>
<?php $count++; } 
} else {
    echo '<tr><td colspan="8" class="text-center text-muted">No Data Found</td></tr>';
} ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <ul class="pagination" style="justify-content:center;">
    <div class="d-flex justify-content-center mt-3">
        <?= $this->pagination->create_links(); ?>
    </div>
</ul>

</div>

<script>
$(function () {
    $('[data-bs-toggle="tooltip"]').tooltip();
});
</script>
<script>
$(document).on('click', '.data-delete', function (e) {
    e.preventDefault();

    const btn = $(this);
    const href = btn.attr('href');
    const msg = btn.data('html') || "Are you sure you want to delete this record?";

    if (confirm(msg)) {
        window.location.href = href;
    }
});
</script>
<?php $this->load->view('superadmin/footer'); ?>