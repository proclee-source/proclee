<?php $this->load->view('superadmin/header'); ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
.container-form {
    width: 83%;
    margin-left: 250px;
    margin-top: 5rem !important;
    max-width: 600px;
}
</style>

<div class="container-form">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Import Registration CSV</h4>
        </div>
        <div class="card-body">
            <?php if ($this->session->flashdata('msg')): ?>
                <div class="alert alert-info"><?= $this->session->flashdata('msg'); ?></div>
            <?php endif; ?>

            <form method="post" enctype="multipart/form-data" class="row g-3">
                <div class="col-12">
                    <label for="csv_file" class="form-label fw-bold">Select CSV File</label>
                    <input type="file" name="csv_file" id="csv_file" accept=".csv" class="form-control" required>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-info px-4"><i class="uil uil-import"></i> Import CSV</button>
                </div>
            </form>

            <div class="mt-4">
                <small class="text-muted">
                    <b>Note:</b> Your CSV file must include the following columns in this order:<br>
                    <code>Registration_No, Registration_Date, Deed_Type, Party_From, Party_To, Address, state_id, city_id, pdf_file, pn_status, path</code>
                </small>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('superadmin/footer'); ?>