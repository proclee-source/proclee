<?php $this->load->view('superadmin/header'); ?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid mt-3">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold text-primary mb-0">Live Auction Subscriptions</h3>
    </div>

    <!-- Search & Filters -->
    <div class="card p-3 shadow-sm mb-3">
        <form method="get" class="row g-2 align-items-end">

            <div class="col-md-3">
                <label class="form-label fw-bold small">User Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($filters['name'] ?? '') ?>" class="form-control"
                       placeholder="Search User Name">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold small">Email</label>
                <input type="text" name="email" value="<?= htmlspecialchars($filters['email'] ?? '') ?>" class="form-control"
                       placeholder="Search Email">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold small">Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($filters['phone'] ?? '') ?>" class="form-control"
                       placeholder="Search Phone">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold small">Plan</label>
                <select name="plan_name" class="form-control">
                    <?php foreach ($plan_options as $key => $label): ?>
                        <option value="<?= htmlspecialchars($key) ?>"
                            <?= (isset($filters['plan_name']) && $filters['plan_name'] === $key) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 mt-2">
                <label class="form-label fw-bold small">Status</label>
                <select name="status" class="form-control">
                    <?php foreach ($status_options as $key => $label): ?>
                        <option value="<?= htmlspecialchars($key) ?>"
                            <?= (isset($filters['status']) && $filters['status'] === $key) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 mt-2">
                <label class="form-label fw-bold small">From</label>
                <input type="date" name="date_from" value="<?= htmlspecialchars($filters['date_from'] ?? '') ?>" class="form-control">
            </div>

            <div class="col-md-2 mt-2">
                <label class="form-label fw-bold small">To</label>
                <input type="date" name="date_to" value="<?= htmlspecialchars($filters['date_to'] ?? '') ?>" class="form-control">
            </div>

            <div class="col-md-2 mt-2 d-flex">
                <button type="submit" class="btn btn-primary w-100">Search</button>
            </div>

            <div class="col-md-2 mt-2 d-flex">
                <a href="<?= site_url('superadmin/live_auction_subscription'); ?>" class="btn btn-secondary w-100">Reset</a>
            </div>
        </form>
    </div>

    <!-- Subscription List Table -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>#</th>
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Plan</th>
                            <th>Unlocks</th>
                            <th>Amount (₹)</th>
                            <th>Validity</th>
                            <th>Status</th>
                            <th>Created At</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($subscriptions)) { $counter = $counting; ?>
                            <?php foreach ($subscriptions as $sub): ?>

                                <?php
                                $unlockLabel = ($sub->is_unlimited == 1) ? "Unlimited" :
                                    $sub->used_unlocks . " / " . ($sub->total_unlocks ?? '-');

                                $validFrom = $sub->valid_from ? date('d M Y, h:i A', strtotime($sub->valid_from)) : '-';
                                $validUntil = $sub->valid_until ? date('d M Y, h:i A', strtotime($sub->valid_until)) : '-';

                                $badgeClass = ($sub->status === 'active') ? 'success'
                                            : (($sub->status === 'expired') ? 'danger' : 'warning');
                                ?>

                                <tr>
                                    <td class="text-center"><?= $counter++; ?></td>
                                    <td><?= htmlspecialchars($sub->user_name ?? 'N/A'); ?></td>
                                    <td><?= htmlspecialchars($sub->user_email ?? 'N/A'); ?></td>
                                    <td><?= htmlspecialchars($sub->user_phone ?? 'N/A'); ?></td>
                                    <td><?= htmlspecialchars($sub->plan_name); ?></td>
                                    <td><?= htmlspecialchars($unlockLabel); ?></td>
                                    <td><?= $sub->amount !== null ? number_format($sub->amount, 2) : '0.00'; ?></td>
                                    <td class="validity-box">
                                        <div><strong>From:</strong> <?= $validFrom; ?></div>
                                        <div><strong>To:</strong> <?= $validUntil; ?></div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-<?= $badgeClass; ?>">
                                            <?= strtoupper($sub->status); ?>
                                        </span>
                                    </td>
                                    <td><?= date('d M Y, h:i A', strtotime($sub->created_at)); ?></td>
                                </tr>

                            <?php endforeach; ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted p-3">No Subscription Records Found</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-3">
        <?= $pagination_links; ?>
    </div>
</div></div></div>

<style>
.table thead th {
    background-color: #E8ECFF !important; 
    color: #000 !important;
    font-weight: 600;
    font-size: 14px;
    text-transform: none;
}
.table td, .table th {
    padding: 10px 12px !important;
}
.table tbody tr:hover {
    background-color: #f5faff !important;
}
.form-control, .btn {
    height: 44px;
}
.card {
    border-radius: 10px;
}
.validity-box div {
    font-size: 13px;
    line-height: 18px;
}
.badge {
    padding: 6px 10px;
    font-size: 12px;
}
</style>

<?php $this->load->view('superadmin/footer'); ?>
