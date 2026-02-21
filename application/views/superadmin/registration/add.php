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
            <h4 class="mb-0">Add Registration</h4>
        </div>
        <div class="card-body">
            <form method="post" enctype="multipart/form-data" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Registration No</label>
                    <input type="text" name="Registration_No" class="form-control" placeholder="Registration No" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Registration Date</label>
                    <input type="date" name="Registration_Date" class="form-control">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Deed Type</label>
                    <input type="text" name="Deed_Type" class="form-control" placeholder="Deed Type" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Party From</label>
                    <input type="text" name="Party_From" class="form-control" placeholder="Party From" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Party To</label>
                    <input type="text" name="Party_To" class="form-control" placeholder="Party To" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Address</label>
                    <input type="text" name="Address" class="form-control" placeholder="Address" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">State</label>
                    <select name="state_id" class="form-select" required>
                        <option value="">Select State</option>
                        <?php foreach ($states as $st) { ?>
                            <option value="<?= $st->st_id ?>"><?= htmlspecialchars($st->st_name) ?></option>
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
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="pn_status" class="form-select">
                        <option value="1">Active</option>
                        <option value="2">Inactive</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Path</label>
                    <textarea name="path" class="form-control" rows="2" placeholder="Path"></textarea>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-success px-4">Add</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $this->load->view('superadmin/footer'); ?>