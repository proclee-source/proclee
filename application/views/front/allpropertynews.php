<?php $this->load->view('templates/header'); ?>

<section class="banner_section">
    <div class="container">
      <h1 style="text-align:center">All Property News</h1>
        <div id="main">
            <div class="content">
                <ul class="breadcrumb comman">
                    <li><a href="<?= base_url() ?>"><i class="fas fa-home"></i></a></li>
                    <li><a href="<?= base_url("all-property-news") ?>">Property News</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- FILTER ROW -->
<div class="container mt-4" >
    <h1 class="text-center mb-3" style="font-weight:400;">
        Search Property News in Madhya Pradesh
    </h1>
<form method="get" action="<?= current_url() ?>" id="searchForm">
    <div class="row g-3 align-items-center">

        <!-- City Dropdown -->
        <div class="col-12 col-md-4">
            <select name="city_id" class="form-control" onchange="document.getElementById('searchForm').submit()">
                <option value="">All Cities</option>
                <?php foreach ($cities as $c) { ?>
                    <option value="<?= $c->cid ?>" <?= ($selected_city == $c->cid) ? 'selected' : '' ?>>
                        <?= $c->name ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <!-- Search Input -->
        <div class="col-12 col-md-8">
            <div class="input-group">
                <input type="text" id="searchInput" name="search" class="form-control"
                       placeholder="Search news by title..." value="<?= htmlspecialchars($search ?? '') ?>">
                <button class="btn btn-primary" type="submit">Search</button>
            </div>
        </div>

    </div>
</form>
</div>
<!-- END FILTER ROW -->

<section class="full_blogs">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="row">

                    <?php 
                    if (!empty($news)) {
                        foreach ($news as $value) {
                            $n = getablerow("tbl_newspaper", array("news_id" => $value->news_id));
                            $city = getablerow("tbl_city", array("cid" => $value->city_id));

                            $title = $value->title;
                            if (!empty($search)) {
                                $title = str_ireplace($search, '<mark>' . $search . '</mark>', $title);
                            }
                    ?>
                    <div class="col-lg-4 mb-2">
                        <div class="blog-2-2-post">
                            <div class="blog-left-image">
                                <a target="_blank" href="<?= base_url("allimgs/home_images/propertynews/".$value->pn_img) ?>">
                                    <img style="width:100%" height="350px"
                                         src="<?= base_url("allimgs/home_images/propertynews/".$value->pn_img) ?>"
                                         class="card-img-top" alt="<?= $value->title ?>">
                                </a>
                            </div>

                            <?php if ($n): ?>
                                <h6 style="margin-top: 10px;">Name of Newspaper: <strong><?= $n->name ?></strong></h6>
                            <?php endif; ?>

                            <?php if ($city): ?>
                                <h6>City: <strong><?= $city->name ?></strong></h6>
                            <?php endif; ?>

                            <h2 style="text-overflow: ellipsis; display: -webkit-box;-webkit-box-orient: vertical;-webkit-line-clamp: 2;overflow: hidden;">
                                <a target="_blank" href="<?= base_url("allimgs/home_images/propertynews/".$value->pn_img) ?>"
                                   data-toggle="tooltip" title="<?= $value->title ?>">
                                    <?= $title ?>
                                </a>
                            </h2>

                            <p class="date-published">
                                Published Date: <strong><?= date('d-m-Y', strtotime($value->date)) ?></strong>
                            </p>
                        </div>
                    </div>
                    <?php 
                        } 
                    } else { 
                    ?>
                    <div class="col-md-12">
                        <div class="alert alert-warning text-center">
                            No news found with that title.
                        </div>
                    </div>
                    <?php } ?>

                </div>
            </div>
        </div>
    </div>
</section>

<?php $this->load->view('templates/footer'); ?>

<script>
(function() {
    const searchInput = document.getElementById('searchInput');
    const searchForm = document.getElementById('searchForm');
    let debounceTimer;

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            searchForm.submit();
        }, 700);
    });
})();
</script>
