<!-- approve_builders.php -->
<?php require_once("header.php"); ?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

<div class="container mt-5">
    <h2 class="mb-4 text-center">Pending Builder Approvals</h2>

    <?php if ($this->session->flashdata('success')) : ?>
        <div class="alert alert-success mb-4 text-center"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>Builder Name</th>
                    <th>City</th>
                    <th>Projects</th>
                    <th>Documents</th> <!-- New Documents Column -->
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($builder_data as $builder) : ?>
                    <?php foreach ($builder->projects as $project): ?>
                    <tr>
                        <td><strong><?= $builder->name ?></strong></td>
                        <td><em><?= $builder->cid ?></em></td>
                        <td>
                            <ul class="list-unstyled">
                                <?php foreach ($builder->projects as $project) : ?>
                                    <li>
                                        <strong><?= $project->name ?></strong>
                                    </li>
                <?php endforeach; ?>

                                <?php endforeach; ?>
                            </ul>
                        </td>
                        <td>
                            <ul class="list-unstyled">
                                <?php foreach ($builder->projects as $project) : ?>
                                    <li>
                                        <ul class="list-unstyled ml-4">
                                            <?php foreach ($project->documents as $document) : ?>
                                                <li><a href="<?= base_url($document->file_path) ?>" target="_blank" class="text-primary" style="    text-decoration: none;
    font-weight: bold;"><?= $document->name ?></a></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </td>
                        <td class="text-center">
                            <!-- Approve Button -->
                            <a href="<?= site_url('BuilderController/approveBuilder/' . $builder->id) ?>" class="btn btn-success btn-sm" data-bs-toggle="tooltip" title="Approve Builder">Approve</a>

                            <!-- Reject Button (Uncomment when available) -->
                            <!-- <a href="<?= site_url('admin/rejectBuilder/' . $builder->id) ?>" class="btn btn-danger btn-sm" data-bs-toggle="tooltip" title="Reject Builder">Reject</a> -->
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Internal CSS -->
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f8f9fa;
    }
    .container {
    margin-left: 260px; /* Adjust this based on your sidebar width */
    max-width: calc(100% - 280px); /* Ensure it doesn't overflow on right */
}

    h2 {
        font-size: 2rem;
        color: #343a40;
        text-transform: uppercase;
        font-weight: bold;
    }

    .container {
        background-color: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .alert-success {
        background-color: #28a745;
        color: white;
        padding: 10px;
        border-radius: 5px;
    }

    .table {
        width: 100%;
        margin-top: 20px;
    }

    .thead-dark {
        background-color: #343a40;
        color: white;
    }

    .table th, .table td {
        padding: 15px;
        text-align: left;
    }

    .table-bordered th, .table-bordered td {
        border: 1px solid #dee2e6;
    }

    .table-hover tbody tr:hover {
        background-color: #f1f1f1;
    }

    .btn {
        padding: 8px 15px;
        font-size: 14px;
        border-radius: 5px;
        text-decoration: none;
    }

    .btn-sm {
        font-size: 12px;
    }

    .btn-success {
        background-color: #28a745;
        color: white;
    }

    .btn-success:hover {
        background-color: #218838;
    }

    .text-primary {
        color: #007bff;
    }

    .text-primary:hover {
        color: #0056b3;
        text-decoration: underline;
    }

    .list-unstyled {
        list-style-type: none;
    }

    .ml-4 {
        margin-left: 1.5rem;
    }

    .text-center {
        text-align: center;
    }

    /* Tooltip styles */
    .tooltip-inner {
        background-color: #333;
        color: #fff;
        font-size: 12px;
    }

    .tooltip.bs-tooltip-top .arrow::before {
        border-top-color: #333;
    }
</style>

<!-- Bootstrap JS and Popper.js (for tooltips) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
</script>
<?php require_once('footer.php'); ?>
