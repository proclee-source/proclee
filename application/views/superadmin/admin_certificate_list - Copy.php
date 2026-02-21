<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Certificate Requests List</title>
    <!-- Add your CSS file or styles -->
    <style>
        /* Basic layout styles */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .container {
            display: flex;
        }

        /* Sidenav styles (adjust width and other properties as needed) */
        .sidenav {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            position: fixed;
            height: 100vh;
            top: 0;
            left: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        /* Main content styles */
        .page-wrapper {
            margin-left: 120px; /* Match sidenav width */
            padding: 20px;
            width: calc(100% - 250px); /* Adjust width to account for sidenav */
            box-sizing: border-box;
        }

        .card {
            margin-top: 50px;
            width:75em;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            padding: 15px;
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        .card-title {
            margin: 0;
            font-size: 1.5rem;
        }

        .card-body {
            padding: 15px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th, .table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }

        .btn {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
        }

        .btn-warning {
            background-color: #ffc107;
            color: black;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .sidenav {
                width: 200px;
            }
            .page-wrapper {
                margin-left: 200px;
                width: calc(100% - 200px);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Example Sidenav (replace with your actual sidenav) -->
        <div class="sidenav">
            <h2>Sidenav</h2>
            <ul>
                <li><a href="#" style="color: white;">Dashboard</a></li>
                <li><a href="#" style="color: white;">Requests</a></li>
                <li><a href="#" style="color: white;">Settings</a></li>
            </ul>
        </div>

        <!-- Your existing content -->
        <div class="page-wrapper">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Certificate Requests</h3>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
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
                                    <tr>
                                        <td data-label="#"><?= $counter++ ?></td>
                                        <td data-label="Plot No."><?= htmlspecialchars($request->plot_no ?: 'N/A') ?></td>
                                        <td data-label="City"><?= htmlspecialchars($request->city_name ?: 'N/A') ?></td>
                                        <td data-label="Submitted At"><?= date('d-m-Y H:i:s', strtotime($request->submitted_at ?? 'now')) ?></td>
                                        <td data-label="Payment Status">
                                            <?php
                                                $ci =& get_instance();
                                                $ci->load->model('Mainmodel');
                                                $cert_req = $ci->Mainmodel->get_single_row('certificate_requests', ['id' => $request->id]);
                                            ?>
                                            <?php if (!empty($cert_req) && !empty($cert_req->refund_id)): ?>
                                                <span style="color: #007bff; font-weight: 600;">Refunded</span>
                                            <?php elseif (empty($cert_req) || empty($cert_req->razorpay_payment_id)): ?>
                                                <span style="color: orange; font-weight: 600;">Pending</span>
                                            <?php else: ?>
                                                <span style="color: green; font-weight: 600;">Paid</span>
                                            <?php endif; ?>
                                        </td>
                                        <td data-label="Action">
                                            <a href="<?= base_url('index.php/admin_logins/certificate_details/' . $request->id) ?>"
                                                class="btn btn-primary btn-sm">View More</a>
                                            <?php
                                                $ci =& get_instance();
                                                $ci->load->model('Mainmodel');
                                                $cert_req = $ci->Mainmodel->get_single_row('certificate_requests', ['id' => $request->id]);
                                            ?>
                                            <?php if (!empty($cert_req) && !empty($cert_req->razorpay_payment_id) && empty($cert_req->refund_id)): ?>
                                                <button class="btn btn-sm btn-warning refund-btn"
                                                    data-payment-id="<?= htmlspecialchars($cert_req->razorpay_payment_id) ?>"
                                                    data-request-id="<?= intval($cert_req->id) ?>">
                                                    Refund
                                                </button>
                                            <?php elseif (!empty($cert_req) && !empty($cert_req->refund_id)): ?>
                                                <span style="color: green; font-weight: 600;">Refunded</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">No records found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const buttons = document.querySelectorAll('.refund-btn');
            buttons.forEach(button => {
                button.addEventListener('click', function () {
                    if (!confirm('Are you sure you want to refund this payment?')) {
                        return;
                    }

                    const paymentId = this.getAttribute('data-payment-id');
                    const requestId = this.getAttribute('data-request-id');

                    fetch('<?= base_url('index.php/admin_logins/refund_payment') ?>', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ payment_id: paymentId, request_id: requestId })
                    })
                    .then(response => response.json())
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
</body>
</html>