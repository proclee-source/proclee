<?php $this->load->view('superadmin/header'); ?>
<style>
.custom-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 20px;
    padding: 15px 0;
    flex-wrap: wrap;
}

.pagination-info {
    color: #6c757d;
    font-size: 14px;
}

.pagination-buttons {
    display: flex;
    gap: 5px;
    flex-wrap: wrap;
}

.pagination-btn {
    padding: 8px 12px;
    border: 1px solid #dee2e6;
    background: #fff;
    color: #495057;
    text-decoration: none;
    border-radius: 4px;
    font-size: 14px;
    transition: all 0.2s ease;
    min-width: 40px;
    text-align: center;
}

.pagination-btn:hover {
    background-color: #e9ecef;
    border-color: #adb5bd;
    color: #495057;
    text-decoration: none;
}

.pagination-btn.active {
    background-color: #007bff;
    border-color: #007bff;
    color: #fff;
}

.pagination-btn.disabled {
    background-color: #f8f9fa;
    border-color: #dee2e6;
    color: #6c757d;
    cursor: not-allowed;
    pointer-events: none;
}

.pagination-btn.first-last {
    font-weight: 500;
}
</style>

<?php
// Helper function for pagination URL with search
function page_url($page, $search) {
    return '?page=' . $page . ($search ? '&search=' . urlencode($search) : '');
}

// Handle search input
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
    $search_lower = strtolower($search);
    $edlists = array_filter($edlists, function($ed) use ($search_lower) {
        return strpos(strtolower($ed->pao_no), $search_lower) !== false ||
               strpos(strtolower($ed->plot_no), $search_lower) !== false ||
               strpos(strtolower($ed->address), $search_lower) !== false;
    });
    $edlists = array_values($edlists); // Reindex after filtering
}

// Pagination logic
$limit = 10;
$total_records = count($edlists); 
$total_pages = ceil($total_records / $limit);
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, min($page, $total_pages));
$offset = ($page - 1) * $limit;
$current_page_records = array_slice($edlists, $offset, $limit);
$start_record = $offset + 1;
$end_record = min($offset + $limit, $total_records);
?>

<style>
/* Same styles as before for pagination */
</style>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">ED List</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="<?php echo admin_url(); ?>">Dashboard</a></li>
                                <li class="breadcrumb-item active">ED List</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Table -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-3 flex-wrap">
                                <h4 class="card-title">ED Records</h4>
                                <div class="d-flex gap-2 flex-wrap">
                                    <!-- CSV Operations -->
                                    <a href="<?php echo site_url('admin/ed-list/download-template'); ?>" class="btn btn-info">
                                        <i class="fas fa-file-download"></i> Download Template
                                    </a>
                                    <a href="<?php echo site_url('admin/ed-list/export'); ?>" class="btn btn-success">
                                        <i class="fas fa-download"></i> Export All
                                    </a>
                                    <form action="<?php echo site_url('admin/ed-list/import'); ?>" method="post" enctype="multipart/form-data" class="d-inline-block">
                                        <input type="file" name="csv_file" id="csv_file" class="d-none" accept=".csv" onchange="this.form.submit()">
                                        <button type="button" class="btn btn-warning" onclick="document.getElementById('csv_file').click()">
                                            <i class="fas fa-upload"></i> Import CSV
                                        </button>
                                    </form>
                                    <a href="<?php echo site_url('admin/ed-list/add'); ?>" class="btn btn-primary">
                                        <i class="fas fa-plus"></i> Add New
                                    </a>
                                </div>
                            </div>

                            <!-- Search Form -->
                            <form method="GET" class="mb-3 d-flex gap-2 align-items-center flex-wrap">
                                <input type="text" name="search" class="form-control" placeholder="Search PAO No, Plot No, or Address"
                                       value="<?php echo htmlspecialchars($search); ?>" style="max-width: 300px;">
                                <button type="submit" class="btn btn-secondary">Search</button>
                                <a href="<?php echo site_url('admin/ed-list'); ?>" class="btn btn-light">Reset</a>
                            </form>

                            <!-- Table -->
                            <div class="table-responsive">
                                <table class="table table-centered table-nowrap mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>PAO No</th>
                                            <th>Date</th>
                                            <th style="width:300px;">Address</th>
                                            <th>Plot No</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (count($current_page_records) > 0): ?>
                                            <?php foreach ($current_page_records as $ed): ?>
                                            <tr>
                                                <td><?php echo $ed->id; ?></td>
                                                <td><?php echo $ed->pao_no; ?></td>
                                                <td><?php echo date('d M Y', strtotime($ed->date)); ?></td>
                                                <td><?php echo nl2br(htmlspecialchars($ed->address)); ?></td>
                                                <td><?php echo $ed->plot_no; ?></td>
                                                <td>
                                                    <a href="<?php echo site_url('admin/ed-list/edit/'.$ed->id); ?>" class="btn btn-primary btn-sm">Edit</a>
                                                    <a href="<?php echo site_url('admin/ed-list/delete/'.$ed->id); ?>" onclick="return confirm('Are you sure?')" class="btn btn-danger btn-sm">Delete</a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr><td colspan="6" class="text-center">No records found.</td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <?php if ($total_pages > 1): ?>
                            <div class="custom-pagination mt-3">
                                <div class="pagination-info">
                                    Showing <?php echo $start_record; ?> - <?php echo $end_record; ?> of <?php echo $total_records; ?> Records
                                </div>
                                <div class="pagination-buttons">
                                    <?php
                                    $range = 2;
                                    $start_page = max(1, $page - $range);
                                    $end_page = min($total_pages, $page + $range);

                                    if ($start_page > 1):
                                        echo '<a href="'.page_url(1, $search).'" class="pagination-btn first-last">« First</a>';
                                    endif;

                                    echo '<a href="'.page_url(max(1, $page - 1), $search).'" class="pagination-btn '.($page <= 1 ? 'disabled' : '').'">Previous</a>';

                                    if ($start_page > 1) echo '<span class="pagination-btn disabled">...</span>';

                                    for ($p = $start_page; $p <= $end_page; $p++) {
                                        echo '<a href="'.page_url($p, $search).'" class="pagination-btn '.($p == $page ? 'active' : '').'">'.$p.'</a>';
                                    }

                                    if ($end_page < $total_pages) echo '<span class="pagination-btn disabled">...</span>';

                                    if ($end_page < $total_pages):
                                        echo '<a href="'.page_url($total_pages, $search).'" class="pagination-btn first-last">Last »</a>';
                                    endif;

                                    echo '<a href="'.page_url(min($total_pages, $page + 1), $search).'" class="pagination-btn '.($page >= $total_pages ? 'disabled' : '').'">Next</a>';
                                    ?>
                                </div>
                            </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php $this->load->view('superadmin/footer'); ?>
