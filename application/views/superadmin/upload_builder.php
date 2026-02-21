<?php require_once("header.php"); ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
    .container-right {
  max-width: 1100px;
  margin-top: 80px;
  margin-left: auto;  /* Push container to right */
  margin-right: 0;    /* Align to right edge */
}

</style>
<div class="container container-right">
    <h2 class="mb-4">Builders, Projects & Document Count</h2>
    <div class="text-end mb-3">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">➕ Add</button>
    </div>
    <table class="table table-bordered">
    <thead>
        <tr>
            <th>S.NO</th> <!-- Serial No. Column -->
            <th>Builder Name</th>
            <th>City</th>
            <th>Project Name</th>
            <th>Number of Documents</th>
            <th style="width: 170px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php $serial = 1; ?>
        <?php foreach ($builder_data as $builder): ?>
            <?php $project_count = count($builder->projects); ?>
            <?php foreach ($builder->projects as $index => $project): ?>
                <tr>
                    <?php if ($index === 0): ?>
                        <td rowspan="<?= $project_count ?>"><?= $serial++ ?></td>
                        <td rowspan="<?= $project_count ?>"><?= $builder->builder_name ?></td>
                        <td rowspan="<?= $project_count ?>"><?= $builder->city_name ?></td>
                    <?php endif; ?>
                    <td><?= $project->name ?></td>
                    <td><?= count($project->documents) ?></td>
                    <td>
                        <a href="<?= base_url('admin/builders/edit/' . $project->id) ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                        <a href="<?= base_url('admin/builders/delete/' . $project->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this project and its documents?');">🗑 Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </tbody>
</table>

</div>

<!-- Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form action="<?= base_url(ADMIN_URL.'uploadBuilder') ?>" method="post" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Upload Builder, Project, and Documents</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label>Choose Existing Builder</label>
                <select name="existing_builder_id" class="form-select">
                    <option value="">-- Select Builder (Optional) --</option>
                    <?php foreach ($existing_builders as $builder): ?>
                        <option value="<?= $builder->id ?>"><?= $builder->name ?></option>
                    <?php endforeach; ?>
                </select>
                <small class="text-muted">Or enter a new builder name below</small>
            </div>
            <div class="mb-3">
                <label>New Builder Name</label>
                <input type="text" name="builder_name" class="form-control">
            </div>
            <div class="mb-3">
                <label>State</label>
                <select name="state_id" id="stateDropdown" class="form-select" required>
                    <option value="">-- Select State --</option>
                    <?php foreach($states as $state): ?>
                        <option value="<?= $state->st_id ?>"><?= $state->st_name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>City</label>
                <select name="city" id="cityDropdown" class="form-select" required>
                    <option value="">-- Select City --</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Project Name</label>
                <input type="text" name="project_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Documents</label>
                <input type="file" name="documents[]" class="form-control" multiple required>
            </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Upload</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('#stateDropdown').on('change', function() {
        var state_id = $(this).val();
        $('#cityDropdown').html('<option value="">Loading...</option>');
        $.ajax({
            url: '<?= base_url('builders/get_cities') ?>',
            method: 'GET',
            data: { state_id: state_id },
            success: function(response) {
                var data = JSON.parse(response);
                var options = '<option value="">-- Select City --</option>';
                if (data.status === 'success') {
                    $.each(data.cities, function(index, city) {
                        options += '<option value="' + city.cid + '">' + city.name + '</option>';
                    });
                } else {
                    options += '<option value="">No cities found</option>';
                }
                $('#cityDropdown').html(options);
            }
        });
    });
</script>

<?php require_once('footer.php'); ?>
