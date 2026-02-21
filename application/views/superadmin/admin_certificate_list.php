<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <h4 class="mb-0">Certificate Requests</h4>
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="row">
                <div class="col-12">
                    <div class="card">

                        <div class="card-body">

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Plot No.</th>
                                            <th>City</th>
                                            <th>Submitted At</th>
                                            <th>Payment Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                    <?php if (!empty($requests)): ?>
                                        <?php $counter = 1; ?>
                                        <?php foreach ($requests as $request): ?>

                                            <?php
                                                $ci =& get_instance();
                                                $ci->load->model('Mainmodel');
                                                $cert_req = $ci->Mainmodel->get_single_row(
                                                    'certificate_requests',
                                                    ['id' => $request->id]
                                                );
                                            ?>

                                            <tr>
                                                <td><?= $counter++ ?></td>

                                                <td><?= htmlspecialchars($request->plot_no ?: 'N/A') ?></td>

                                                <td><?= htmlspecialchars($request->city_name ?: 'N/A') ?></td>

                                                <td>
                                                    <?= date('d-m-Y H:i:s',
                                                        strtotime($request->submitted_at ?? 'now')
                                                    ) ?>
                                                </td>

                                                <td>
                                                    <?php if (!empty($cert_req) && !empty($cert_req->refund_id)): ?>
                                                        <span class="badge bg-primary">Refunded</span>

                                                    <?php elseif (empty($cert_req) || empty($cert_req->razorpay_payment_id)): ?>
                                                        <span class="badge bg-warning text-dark">Pending</span>

                                                    <?php else: ?>
                                                        <span class="badge bg-success">Paid</span>
                                                    <?php endif; ?>
                                                </td>

                                                <td>
                                                    <a href="<?= base_url('index.php/admin_logins/certificate_details/' . $request->id) ?>"
                                                       class="btn btn-sm btn-primary">
                                                        View More
                                                    </a>

                                                    <?php if (!empty($cert_req)
                                                        && !empty($cert_req->razorpay_payment_id)
                                                        && empty($cert_req->refund_id)): ?>

                                                        <button class="btn btn-sm btn-warning refund-btn"
                                                            data-payment-id="<?= htmlspecialchars($cert_req->razorpay_payment_id) ?>"
                                                            data-request-id="<?= intval($cert_req->id) ?>">
                                                            Refund
                                                        </button>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>

                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                No records found.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                    </tbody>

                                </table>
                            </div>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>


<!-- Refund Script -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.refund-btn').forEach(button => {

        button.addEventListener('click', function () {

            if (!confirm('Are you sure you want to refund this payment?')) {
                return;
            }

            const paymentId = this.dataset.paymentId;
            const requestId = this.dataset.requestId;

            fetch("<?= base_url('index.php/admin_logins/refund_payment') ?>", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: JSON.stringify({
                    payment_id: paymentId,
                    request_id: requestId
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Refund successful!');
                    location.reload();
                } else {
                    alert('Refund failed: ' + data.message);
                }
            })
            .catch(err => {
                alert('Error: ' + err.message);
            });

        });

    });

});
</script>
