<?php $this->load->view('front/header'); ?>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
/* Banner */
.banner_section {
    background: linear-gradient(45deg, #007bff, #6610f2);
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
    margin-bottom: 1rem;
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

/* Search Section */
.search-section {
    background: #f8f9fc;
    border-radius: 12px;
    padding: 2rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
}
.input-group-custom {
    display: flex;
    width: 100%;
    border-radius: 50px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.input-group-custom input.form-control {
    border: none;
    border-radius: 0;
    padding-left: 2.5rem;
}
.input-group-custom button {
    border: none;
    background: linear-gradient(45deg, #0d6efd, #6610f2);
    color: #fff;
    font-weight: 600;
    padding: 0 1rem;
    white-space: nowrap;
}
.input-group-custom button:hover {
    opacity: 0.9;
}
.search-input-wrapper {
    position: relative;
    width: 60%;
}
.icon-left {
    position: absolute;
    left: 20px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    z-index: 2;
}
.select-wrapper {
    position: relative;
}
.select-wrapper .form-select {
    border-radius: 50px;
    padding-left: 2rem;
    box-shadow: none;
    border: 1px solid #ddd;
}
.select-wrapper i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 1rem;
}

/* List Styles */
.builder-list {
    list-style: none;
    padding: 0;
    margin: 0;
}
.builder-list li {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    margin-bottom: 15px;
    padding: 15px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}
.builder-logo {
    width: 60px;
    height: 60px;
    overflow: hidden;
    border-radius: 6px;
    text-align: center;
    font-size: 2rem;
    line-height: 60px;
    background: #f8f9fa;
}
.builder-logo img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}
.builder-info {
    flex: 1;
}
.builder-info h5 {
    margin: 0;
    font-size: 1.2rem;
    color: #007bff;
}
.builder-info p {
    margin: 0;
    color: #555;
    font-size: 0.95rem;
}
.btn-gradient {
    background: linear-gradient(45deg, #0d6efd, #6610f2);
    color: #fff;
    font-weight: 600;
    padding: 10px 20px;
    border-radius: 50px;
    border: none;
    text-decoration: none;
    display: inline-block;
    transition: 0.3s ease;
}
.btn-gradient:hover {
    opacity: 0.9;
    color: #fff;
}
</style>

<section class="banner_section">
    <div class="container">
        <h2>Builder Master Files</h2>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= current_url() ?>">Builder Master Files</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<div class="container py-4">
<div class="search-section">
    <div class="text-end my-3" style="text-align: center !important;">
    <a href="<?= base_url('BuilderController/uploadStagingBuilder') ?>" class="btn btn-gradient">
        <i class="fas fa-upload"></i> Upload Builder Master Files
    </a>
</div>
<form method="GET" action="<?= base_url('builders/search_builders') ?>" id="searchForm">
<div class="row justify-content-center mb-3">
    <div class="col-md-8 search-input-wrapper">
        <i class="fas fa-search icon-left"></i>
        <div class="input-group-custom">
            <input type="text" name="keyword" class="form-control" placeholder="Search builder by name..." 
            value="<?= isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : '' ?>">
            <button type="submit"><i class="fas fa-search"></i> Search</button>
        </div>
    </div>
</div>

<div class="row justify-content-center g-3">
    <div class="col-md-4 select-wrapper">
        <i class="fas fa-map-marker-alt"></i>
        <select name="state_id" id="stateDropdown" class="form-select" required>
            <option value="">Select State</option>
            <?php foreach($states as $state): ?>
            <option value="<?= $state->st_id ?>" <?= isset($_GET['state_id']) && $_GET['state_id'] == $state->st_id ? 'selected' : '' ?>>
                <?= $state->st_name ?>
            </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-4 select-wrapper">
        <i class="fas fa-city"></i>
        <select name="city_id" id="cityDropdown" class="form-select" required>
            <option value="">Select City</option>
            <?php if (!empty($cities)) : ?>
            <?php foreach($cities as $city): ?>
            <option value="<?= $city->cid ?>" <?= isset($_GET['city_id']) && $_GET['city_id'] == $city->cid ? 'selected' : '' ?>>
                <?= $city->name ?>
            </option>
            <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </div>
</div>
</form>
</div>
</div>

<?php if (!empty($builders)) : ?>
<ul class="builder-list container py-4" style="
    justify-self: center;    width: 700px;
">
<?php 
$icons = ['🏗️', '🏢', '🌆','🏡'];
$i = 0;
?>
<?php foreach ($builders as $builder): ?>
<li>
    <div class="builder-logo">
        <?php if (!empty($builder->logo)): ?>
            <img src="<?= base_url('uploads/builders/'.$builder->logo) ?>" alt="<?= htmlspecialchars($builder->name) ?>">
        <?php else: ?>
            <?= $icons[$i % 4] ?>
        <?php endif; ?>
    </div>
    <div class="builder-info">
        <h5>
            <a href="<?= base_url('builders/builder_projects/'.$builder->id) ?>">
                <?= htmlspecialchars($builder->name) ?>
            </a>
        </h5>
        <p>
            Projects: <?= $builder->project_count ?? 0 ?> |
            City: <?= htmlspecialchars($builder->city_name ?? '-') ?>
        </p>
    </div>
</li>
<?php $i++; ?>
<?php endforeach; ?>
</ul>
<?php elseif (isset($builders)) : ?>
<div class="text-center">
    <p>No builders found for this city.</p>
</div>
<?php endif; ?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    $('#stateDropdown').change(function() {
        var state_id = $(this).val();
        $('#cityDropdown').html('<option value="">Loading...</option>');

        $.ajax({
            url: '<?= base_url('builders/get_cities') ?>',
            method: 'GET',
            data: { state_id: state_id },
            success: function(response) {
                var data = JSON.parse(response);
                var options = '<option value="">Select City</option>';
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

    $('#cityDropdown').change(function() {
        var city_id = $(this).val();
        if (city_id) {
            $('#searchForm').submit();
        }
    });
});
</script>

<?php $this->load->view('front/footer'); ?>