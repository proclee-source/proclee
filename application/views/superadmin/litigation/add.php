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
      <h4 class="mb-0">Add Litigation</h4>
    </div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data" class="row g-3">

        <div class="col-md-6">
          <label class="form-label">Project Name</label>
          <input type="text" name="project_name" class="form-control" placeholder="Project Name" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Address</label>
          <input type="text" name="address" class="form-control" placeholder="Address" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Colony Name</label>
          <input type="text" name="colony_name" class="form-control" placeholder="Colony Name">
        </div>

        <div class="col-md-6">
          <label class="form-label">Khasra No</label>
          <input type="text" name="khasra_no" class="form-control" placeholder="Khasra No">
        </div>

        <div class="col-md-4">
          <label class="form-label">Town</label>
          <input type="text" name="town" class="form-control" placeholder="Town">
        </div>

        <div class="col-md-4">
          <label class="form-label">Tehsil</label>
          <input type="text" name="tehsil" class="form-control" placeholder="Tehsil">
        </div>

        <div class="col-md-4">
          <label class="form-label">District</label>
          <input type="text" name="district" class="form-control" placeholder="District" required>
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
              <option value="<?= $ct->cid ?>"><?= htmlspecialchars($ct->city_name) ?></option>
            <?php } ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Last Update Date</label>
          <input type="date" name="last_update_date" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">RERA Ref No</label>
          <input type="text" name="rera_ref_no" class="form-control" placeholder="RERA Ref No" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">RERA ID</label>
          <input type="text" name="rera_id" class="form-control" placeholder="RERA ID" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Promoter Name</label>
          <input type="text" name="promoter_name" class="form-control" placeholder="Promoter Name">
        </div>

        <div class="col-md-6">
          <label class="form-label">Upload File</label>
          <input type="file" name="pn_img" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">Status</label>
          <select name="pn_status" class="form-select">
            <option value="1">Active</option>
            <option value="2">Inactive</option>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Add Date</label>
          <input type="text" name="add_date" class="form-control" placeholder="Add Date">
        </div>

        <div class="col-md-6">
          <label class="form-label">Delete Status</label>
          <select name="delete_status" class="form-select">
            <option value="1">Active</option>
            <option value="2">Deleted</option>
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