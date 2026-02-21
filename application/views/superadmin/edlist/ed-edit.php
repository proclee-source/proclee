<?php $this->load->view('superadmin/header'); ?>

<!-- ============================================================== -->
<!-- Start right Content here -->
<!-- ============================================================== -->
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">Edit ED Record</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?php echo admin_url(); ?>">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="<?php echo site_url('admin/ed-list'); ?>">ED
                                        List</a></li>
                                <li class="breadcrumb-item active">Edit Record</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <?php if(validation_errors()): ?>
                            <div class="alert alert-danger">
                                <?php echo validation_errors(); ?>
                            </div>
                            <?php endif; ?>

                            <form method="post" action="<?php echo site_url('admin/ed-list/edit_post/'.$ed->id); ?>"
                                class="custom-validation">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">PAO No</label>
                                            <input type="text" name="pao_no" class="form-control"
                                                value="<?php echo set_value('pao_no', $ed->pao_no); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Date</label>
                                            <input type="date" name="date" class="form-control"
                                                value="<?php echo set_value('date', $ed->date); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label">Address</label>
                                            <textarea name="address" class="form-control"
                                                rows="3"><?php echo set_value('address', $ed->address); ?></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Colony Name</label>
                                            <input type="text" name="colony_name" class="form-control"
                                                value="<?php echo set_value('colony_name', $ed->colony_name); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Plot No</label>
                                            <input type="text" name="plot_no" class="form-control"
                                                value="<?php echo set_value('plot_no', $ed->plot_no); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Khasra No</label>
                                            <input type="text" name="khasra_no" class="form-control"
                                                value="<?php echo set_value('khasra_no', $ed->khasra_no); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Town</label>
                                            <input type="text" name="town" class="form-control"
                                                value="<?php echo set_value('town', $ed->town); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Tehsil</label>
                                            <input type="text" name="tehsil" class="form-control"
                                                value="<?php echo set_value('tehsil', $ed->tehsil); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">State</label>
                                            <select name="state_id" class="form-control" required>
                                                <option value="">Select State</option>
                                                <?php foreach($states as $state): ?>
                                                <option value="<?php echo $state->st_id; ?>"
                                                    <?php echo ($ed->state_id == $state->st_id) ? 'selected' : ''; ?>>
                                                    <?php echo $state->st_name; ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">City</label>
                                            <select name="city_id" class="form-control" required>
                                                <option value="">Select City</option>
                                                <?php foreach($cities as $city): ?>
                                                <option value="<?php echo $city->cid; ?>"
                                                    <?php echo ($ed->city_id == $city->cid) ? 'selected' : ''; ?>>
                                                    <?php echo $city->city_name; ?> (<?php echo $city->st_name; ?>)
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Zone</label>
                                            <input type="text" name="zone" class="form-control"
                                                value="<?php echo set_value('zone', $ed->zone); ?>">
                                        </div>
                                    </div>

                                </div>

                                <div class="d-flex flex-wrap gap-2">
                                    <button type="submit"
                                        class="btn btn-primary waves-effect waves-light">Update</button>
                                    <a href="<?php echo site_url('admin/ed-list'); ?>"
                                        class="btn btn-secondary waves-effect waves-light">Cancel</a>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
            <!-- end row -->

        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->

</div>
<!-- end main content-->

<?php $this->load->view('superadmin/footer'); ?>
<!-- // Add this script at the bottom of both add and edit views -->
<script>
$(document).ready(function() {
    $('select[name="state_id"]').on('change', function() {
        var stateId = $(this).val();
        var citySelect = $('select[name="city_id"]');

        // Clear and disable city dropdown
        citySelect.empty().append('<option value="">Select City</option>').prop('disabled', true);

        if (stateId) {
            // Filter cities based on selected state
            <?php foreach($cities as $city): ?>
            if (<?php echo $city->st_id; ?> == stateId) {
                citySelect.append($('<option>', {
                    value: <?php echo $city->cid; ?>,
                    text: '<?php echo $city->city_name; ?>'
                }));
            }
            <?php endforeach; ?>

            citySelect.prop('disabled', false);
        }
    });
});
</script>