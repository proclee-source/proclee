<?php $this->load->view('superadmin/header'); ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<style>
.container-form {
    width: 83%;
    margin-left: 250px;
    margin-top: 5rem !important;
}
</style>

<div class="container-form">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Edit Registration</h4>
        </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Registration No</label>
                    <input type="text" name="Registration_No" value="<?= htmlspecialchars($row->Registration_No) ?>" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Registration Date</label>
                    <input type="date" name="Registration_Date" value="<?= htmlspecialchars($row->Registration_Date) ?>" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Deed Type</label>
                    <input type="text" name="Deed_Type" value="<?= htmlspecialchars($row->Deed_Type) ?>" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Party From</label>
                    <input type="text" name="Party_From" value="<?= htmlspecialchars($row->Party_From) ?>" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Party To</label>
                    <input type="text" name="Party_To" value="<?= htmlspecialchars($row->Party_To) ?>" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Address</label>
                    <input type="text" name="Address" value="<?= htmlspecialchars($row->Address) ?>" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">State</label>
                    <select name="state_id" class="form-select" required>
                        <option value="">Select State</option>
                        <?php foreach ($states as $st) { ?>
                            <option value="<?= $st->st_id ?>" <?= ($row->state_id == $st->st_id) ? 'selected' : '' ?>><?= htmlspecialchars($st->st_name) ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-6">
    <label class="form-label">City</label>
    <select name="city_id" class="form-select" required>
        <option value="">Select City</option>
        <?php foreach ($cities as $ct) { ?>
            <option value="<?= $ct->cid ?>"><?= htmlspecialchars($ct->name) ?></option>
        <?php } ?>
    </select>
</div>
                <div class="col-md-6">
                    <label class="form-label">Upload File</label>
                    <input type="file" name="pdf_file" class="form-control">
                    <?php if (!empty($row->pdf_file)) { ?>
                        <small class="d-block mt-1">
                            <a href="<?= base_url('allimgs/registration_details/'.$row->pdf_file) ?>" target="_blank">View Current File</a>
                        </small>
                    <?php } ?>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="pn_status" class="form-select">
                        <option value="1" <?= ($row->pn_status == '1') ? 'selected' : '' ?>>Active</option>
                        <option value="2" <?= ($row->pn_status == '2') ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Path</label>
                    <textarea name="path" class="form-control" rows="2"><?= htmlspecialchars($row->path) ?></textarea>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary px-4">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $this->load->view('superadmin/footer'); ?>