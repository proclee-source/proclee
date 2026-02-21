<?php $this->load->view('superadmin/header'); ?>

<div class="container-fluid mt-3" style="width: 83%; margin-left: 250px; margin-top: 5rem !important;">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-primary mb-0">Bank Auction Notices</h3>
    </div>

    <!-- 🔷 Search Form -->
    <form method="get" class="mb-3 d-flex gap-2">
        <input type="text" name="bank_name" value="<?= htmlspecialchars($this->input->get('bank_name') ?? '') ?>" class="form-control" placeholder="Search Bank Name">
        <input type="text" name="authorized_person" value="<?= htmlspecialchars($this->input->get('authorized_person') ?? '') ?>" class="form-control" placeholder="Search Authorized Person">
        <input type="hidden" name="offset" value="0"> <!-- reset offset -->
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-bordered table-hover align-middle mb-0" style="table-layout: fixed; word-wrap: break-word;">
                    <thead class="table-primary text-center">
                        <tr>
                            <th style="width:5%;">#</th>
                            <th style="width:15%;">Authorized Person</th>
                            <th style="width:15%;">Bank Name</th>
                            <th style="width:20%;">Email</th>
                            <th style="width:10%;">Mobile No</th>
                            <th style="width:15%;">Created At</th>
                            <th style="width:20%;">Files</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($auctions)) { $counter = $counting; foreach($auctions as $auction) { ?>
                        <tr>
                            <td class="text-center"><?= $counter++ ?></td>
                            <td><?= htmlspecialchars($auction->authorized_person_name) ?></td>
                            <td><?= htmlspecialchars($auction->bank_name) ?></td>
                            <td><?= htmlspecialchars($auction->email) ?></td>
                            <td><?= htmlspecialchars($auction->mobile_no) ?></td>
                            <td><?= date('d M Y, h:i A', strtotime($auction->created_at)) ?></td>
                            <td>
                                <?php 
                                if(!empty($auction->auction_files)) {
                                    $files = json_decode($auction->auction_files, true);
                                    foreach($files as $file) {
                                        $file_url = base_url('allimgs/bankAuctionNotices/'.$file);
                                        // View button opens file in browser
                                        echo '<a href="'.$file_url.'" target="_blank" class="btn btn-sm btn-primary me-1 mb-1">View</a>';
                                        // Download button forces download
                                        echo '<a href="'.$file_url.'" download class="btn btn-sm btn-success mb-1">Download</a><br>';
                                    }
                                } else {
                                    echo 'No Files';
                                }
                                ?>
                            </td>
                        </tr>
                        <?php } } else { ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">No Auction Notices Found</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 🔷 Pagination Links -->
    <div class="d-flex justify-content-center mt-3">
        <?= $this->pagination->create_links(); ?>
    </div>

</div>

<!-- 🔷 Optional CSS to handle long content in table cells -->
<style>
    td a {
        display: inline-block;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* ensure pagination links are clickable above other elements */
    .pagination {
        position: relative;
        z-index: 1;
    }
</style>

<?php $this->load->view('superadmin/footer'); ?>
