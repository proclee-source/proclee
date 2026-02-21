<?php $this->load->view('front/header'); ?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
.banner_section {
    background: linear-gradient(45deg, #0d6efd, #6610f2);
    color: #fff;
    padding: 2rem 0;
    text-align: center;
    border-radius: 0 0 20px 20px;
}
.banner_section h2 {
    margin: 0;
    font-size: 2rem;
    font-weight: 600;
}
ul.breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
    margin-top: 10px;
}
ul.breadcrumb li {
    display: inline;
    font-size: 0.9rem;
    color: #f8f9fa;
}
ul.breadcrumb li+li:before {
    content: " / ";
    color: #dee2e6;
}

/* Table */
.table th, .table td {
    vertical-align: middle !important;
}
.btn-sm {
    border-radius: 50px;
    padding: 0.25rem 0.75rem;
    font-size: 0.85rem;
}
.btn-primary {
    background-color: #0d6efd;
    border: none;
}
.btn-primary:hover {
    background-color: #0b5ed7;
}
.btn-success {
    background-color: #198754;
    border: none;
}
.btn-success:hover {
    background-color: #157347;
}
.download-all {
    font-size: 1rem;
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}
.no-documents {
    color: #6c757d;
    font-size: 1rem;
    margin-top: 2rem;
}
</style>

<section class="banner_section">
    <div class="container">
        <h2><?= isset($builder_project) && $builder_project ? htmlspecialchars($builder_project->project_name) : 'Project Documents' ?></h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= current_url() ?>"><?= isset($builder_project) && $builder_project ? htmlspecialchars($builder_project->project_name) : 'Project Documents' ?></a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
<?php if (!empty($documents)) : ?>
    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th scope="col">S. No.</th>
                    <th scope="col">Document Name</th>
                    <th scope="col" class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $serial = 1; ?>
                <?php foreach($documents as $document): ?>
                <tr>
                    <td><?= $serial++ ?></td>
                    <td><?= htmlspecialchars($document->name) ?></td>
                    <td class="text-center">
                        <a href="<?= base_url('builders/view_document/'.$document->id) ?>" class="btn btn-primary btn-sm" target="_blank">
                            <i class="fas fa-eye"></i> View
                        </a>
                        <a href="<?= base_url('builders/download_document/'.$document->id) ?>" class="btn btn-success btn-sm" target="_blank">
                            <i class="fas fa-download"></i> Download
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="text-center mt-4">
        <a href="<?= base_url('builders/download_all_documents/'.$project_id) ?>" class="btn btn-success download-all" target="_blank">
            <i class="fas fa-file-archive"></i> Download All Documents
        </a>
    </div>

<?php else: ?>
    <div class="text-center">
        <p class="no-documents">No documents found for this project.</p>
    </div>
<?php endif; ?>
</div>

<?php $this->load->view('front/footer'); ?>