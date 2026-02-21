<?php $this->load->view('superadmin/header'); ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<style>
/* Ensure no horizontal scroll */
body {
  overflow-x: hidden;
  margin: 0;
  padding: 0;
}

/* Main content layout */
.content-wrapper {
  padding: 2rem 1rem 1rem 1rem;          /* top, right, bottom, left */
  margin-left: 250px;                   /* offset for left sidebar */
  padding-top: 80px;                    /* offset for fixed header (adjust if needed) */
  max-width: calc(100% - 250px);        /* ensure no overflow */
  box-sizing: border-box;
  overflow-x: hidden;
}

/* Ensure table stays responsive */
.table-responsive {
  overflow-x: auto;
}

.table {
  width: 100%;
  table-layout: auto;
}
</style>


<div class="container-fluid content-wrapper">



    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-primary mb-0">Registration List</h3>
        <div>
            <a href="<?= admin_url('registration_add'); ?>" class="btn btn-success"><i class="uil uil-plus"></i> Add New</a>
            <a href="<?= admin_url('registration_import'); ?>" class="btn btn-info"><i class="uil uil-import"></i> Import CSV</a>
            <a href="<?= base_url();?>assets/sample_csv/title_check_formate.csv"
           class="btn btn-outline-primary shadow-sm">
            <i class="uil uil-file-alt me-1"></i> Sample CSV
        </a>
              <a href="<?= admin_url('registration_download_csv') ?>" class="btn btn-warning"><i class="uil uil-download-alt"></i> Download CSV</a>
              <a href="<?= admin_url('registration_delete_all') ?>" 
   class="btn btn-danger" 
   onclick="return confirm('Are you sure you want to delete all registration records? This action cannot be undone.');">
    <i class="uil uil-trash-alt"></i> Delete All Data
</a>
        </div>
    </div>

    <!-- Search Form -->
<form method="get" class="mb-3" action="<?= admin_url('registration_list') ?>">
    <div class="row g-2">
        <div class="col">
            <input type="text" name="registration_no" value="<?= htmlspecialchars($this->input->get('registration_no') ?? '') ?>" class="form-control" placeholder="Search Registration No">
        </div>
        <div class="col">
            <input type="text" name="deed_type" value="<?= htmlspecialchars($this->input->get('deed_type') ?? '') ?>" class="form-control" placeholder="Search Deed Type">
        </div>
        <div class="col">
            <input type="text" name="party_from" value="<?= htmlspecialchars($this->input->get('party_from') ?? '') ?>" class="form-control" placeholder="Search Party From">
        </div>
        <div class="col">
            <input type="text" name="party_to" value="<?= htmlspecialchars($this->input->get('party_to') ?? '') ?>" class="form-control" placeholder="Search Party To">
        </div>
        <div class="col">
            <input type="text" name="address" value="<?= htmlspecialchars($this->input->get('address') ?? '') ?>" class="form-control" placeholder="Search Address">
        </div>
        <div class="col-auto d-flex gap-2">
            <button type="submit" class="btn btn-primary">Search</button>
            <a href="<?= admin_url('registration_list') ?>" class="btn btn-secondary">Reset</a>
        </div>
    </div>
</form>


   <div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive" style="overflow-x: auto;">
            <table class="table table-striped table-bordered table-hover align-middle mb-0" style="min-width: 1000px;">
                <thead class="table-primary text-center">
                    <tr>
                        <th style="white-space: nowrap;">SNo.</th>
                        <th style="white-space: nowrap;">Registration No</th>
                        <th style="white-space: nowrap;">Deed Type</th>
                        <th style="white-space: nowrap;">Party From</th>
                        <th style="white-space: nowrap;">Party To</th>
                        <th style="white-space: nowrap;">City</th>
                        <th>Address</th>
                        <th style="white-space: nowrap;">Registration Date</th>
                        <th style="white-space: nowrap;">File</th>
                        <th style="white-space: nowrap;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $count = $counting;
                    if (!empty($results)) {
                        foreach ($results as $row) {
                            $registration_no = strlen($row->Registration_No) > 50
                                ? substr($row->Registration_No, 0, 50) . '.. <a href="javascript:void(0)" data-bs-toggle="tooltip" title="' . htmlspecialchars($row->Registration_No) . '">Read More</a>'
                                : htmlspecialchars($row->Registration_No);

                            $img = !empty($row->pdf_file)
                                ? '<a target="_blank" href="' . base_url('allimgs/legalServices/title_check/'.$row->pdf_file) . '" class="btn btn-sm btn-outline-info"><i class="uil uil-eye"></i></a>'
                                : '-';
                    ?>
                    <tr>
                        <td class="text-center"><?= $count ?></td>
                        <td><?= $registration_no ?></td>
                        <td><?= htmlspecialchars($row->Deed_Type) ?></td>
                        <td><?= htmlspecialchars($row->Party_From) ?></td>
                        <td><?= htmlspecialchars($row->Party_To) ?></td>
                        <td><?= htmlspecialchars($row->city_name) ?></td>
                        <td style="max-width: 200px; word-wrap: break-word; white-space: normal;"><?= htmlspecialchars($row->Address ?? '') ?></td>
                        <td><?= !empty($row->Registration_Date) ? date('d-m-Y', strtotime($row->Registration_Date)) : '' ?></td>
                        <td class="text-center"><?= $img ?></td>
                        <td class="text-center">
                            <a href="<?= admin_url('registration_edit?id='.base64_encode($row->id)) ?>" class="btn btn-sm btn-outline-primary me-1"><i class="uil uil-pen"></i></a>
                            <a href="<?= admin_url('registration_delete?id='.base64_encode($row->id)) ?>"
                               data-id="<?= base64_encode($row->id) ?>"
                               data-html="Are you sure you want to delete this record?"
                               class="btn btn-sm btn-outline-danger data-delete">
                               <i class="uil uil-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php $count++; } 
                    } else {
                        echo '<tr><td colspan="10" class="text-center text-muted">No Data Found</td></tr>';
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

    <ul class="pagination" style="justify-content: center;">
        <div class="d-flex justify-content-center mt-3">
            <?= $this->pagination->create_links(); ?>
        </div>
    </ul>
</div>

<script>
$(function () {
    $('[data-bs-toggle="tooltip"]').tooltip();
});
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

<!-- <?php $this->load->view('superadmin/footer'); ?> -->
