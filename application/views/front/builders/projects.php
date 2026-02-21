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

/* Card Styles */
.card {
    border: none;
    border-radius: 12px;
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    background: #fff;
    height: 100%;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
}
.card-body {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 1.5rem;
    text-align: center;
}
.card-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #0A475F;
    margin-bottom: 0.75rem;
}
.btn-outline-success {
    border-radius: 50px;
    padding: 0.4rem 1rem;
    color: #0A475F;
    border: 2px solid #0A475F;
    transition: all 0.3s ease;
}
.btn-outline-success:hover {
    color: #fff;
    background: #0A475F;
    border-color: #0A475F;
}
.no-projects {
    color: #6c757d;
    font-size: 1rem;
    margin-top: 2rem;
}
.project-logo {
    margin: 10px 0;
}
.project-logo img {
    max-height: 60px;
}
</style>

<section class="banner_section">
    <div class="container">
        <h2><?= isset($builder->name) ? htmlspecialchars($builder->name) : 'Builder Projects' ?></h2>

        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= current_url() ?>">Builder Projects > <?= isset($builder->name) ? htmlspecialchars($builder->name) : 'Builder Projects' ?></a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<div class="container py-5">
<?php if (!empty($projects)) : ?>
    <div class="row">
        <?php foreach($projects as $project): ?>
        <div class="col-md-6 col-lg-4 mb-4 d-flex">
            <div class="card flex-fill position-relative">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-building"></i> <?= htmlspecialchars($project->name) ?>
                    </h5>

                    <?php if (!empty($builder->logo)): ?>
                        <div class="project-logo mb-2">
                            <img src="<?= base_url('uploads/builders/' . $builder->logo) ?>" alt="Logo" style="max-width:80px; max-height:80px; object-fit:contain;">
                        </div>
                    <?php endif; ?>

                    <a href="<?= base_url('builders/project_documents/'.$project->id) ?>" class="btn btn-outline-success mt-auto">
                        <i class="fas fa-file-alt"></i> View Documents
                    </a>
                    <a href="<?= base_url('builders/project_documents/'.$project->id) ?>" class="stretched-link"></a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="text-center">
        <p class="no-projects">No projects found for this builder.</p>
    </div>
<?php endif; ?>
</div>

<?php $this->load->view('front/footer'); ?>