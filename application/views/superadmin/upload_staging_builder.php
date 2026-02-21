<?php $this->load->view('front/header'); ?>

<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" /> -->
<section class="banner_section">
    <div class="container">
        <h2>Upload Builder, Project, and Documents</h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= current_url() ?>">Upload Builder</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>
<div class="container" style="max-width: 800px; margin-top: 80px;">
    <h4 class="mb-4">Upload Builder, Project, and Documents</h4>

    <form action="<?= base_url('BuilderController/uploadPendingBuilder') ?>" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="builder_name" class="form-label">Builder Name</label>
            <input type="text" name="builder_name" id="builder_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="state" class="form-label">State</label>
            <select name="state_id" id="stateDropdown" class="form-select" required>
                <option value="">-- Select State --</option>
                <?php foreach($states as $state): ?>
                    <option value="<?= $state->st_id ?>"><?= $state->st_name ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="city" class="form-label">City</label>
            <select name="city" id="cityDropdown" class="form-select" required>
                <option value="">-- Select City --</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="project_name" class="form-label">Project Name</label>
            <input type="text" name="project_name" id="project_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="documents" class="form-label">Documents</label>
            <input type="file" name="documents[]" id="documents" class="form-control" multiple required>
        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-primary">Upload</button>
        </div>
    </form>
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

<?php $this->load->view('front/footer'); ?>

