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
      <h4 class="mb-0">Edit Litigation</h4>
    </div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data" class="row g-3">

        <div class="col-md-6">
          <label class="form-label">Project Name</label>
          <input type="text" name="project_name" value="<?= htmlspecialchars($row->project_name) ?>" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Address</label>
          <input type="text" name="address" value="<?= htmlspecialchars($row->address) ?>" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Colony Name</label>
          <input type="text" name="colony_name" value="<?= htmlspecialchars($row->colony_name) ?>" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">Khasra No</label>
          <input type="text" name="khasra_no" value="<?= htmlspecialchars($row->khasra_no) ?>" class="form-control">
        </div>

        <div class="col-md-4">
          <label class="form-label">Town</label>
          <input type="text" name="town" value="<?= htmlspecialchars($row->town) ?>" class="form-control">
        </div>

        <div class="col-md-4">
          <label class="form-label">Tehsil</label>
          <input type="text" name="tehsil" value="<?= htmlspecialchars($row->tehsil) ?>" class="form-control">
        </div>

        <div class="col-md-4">
          <label class="form-label">District</label>
          <input type="text" name="district" value="<?= htmlspecialchars($row->district) ?>" class="form-control" required>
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
              <option value="<?= $ct->cid ?>" <?= ($row->city_id == $ct->cid) ? 'selected' : '' ?>><?= htmlspecialchars($ct->city_name) ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Last Update Date</label>
          <input type="date" name="last_update_date" value="<?= htmlspecialchars($row->last_update_date) ?>" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">RERA Ref No</label>
          <input type="text" name="rera_ref_no" value="<?= htmlspecialchars($row->rera_ref_no) ?>" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">RERA ID</label>
          <input type="text" name="rera_id" value="<?= htmlspecialchars($row->rera_id) ?>" class="form-control" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Promoter Name</label>
          <input type="text" name="promoter_name" value="<?= htmlspecialchars($row->promoter_name) ?>" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">Upload File</label>
          <input type="file" name="pn_img" class="form-control">
          <?php if (!empty($row->pn_img)) { ?>
            <small class="d-block mt-1">
              <a href="<?= base_url("allimgs/legalServices/reraNotice/".$row->pn_img) ?>" target="_blank">View Current File</a>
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

        <div class="col-md-6">
          <label class="form-label">Add Date</label>
          <input type="text" name="add_date" value="<?= htmlspecialchars($row->add_date) ?>" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">Delete Status</label>
          <select name="delete_status" class="form-select">
            <option value="1" <?= ($row->delete_status == '1') ? 'selected' : '' ?>>Active</option>
            <option value="2" <?= ($row->delete_status == '2') ? 'selected' : '' ?>>Deleted</option>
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