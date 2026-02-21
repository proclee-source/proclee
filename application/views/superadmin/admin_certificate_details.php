<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Request Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Existing styles remain unchanged */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .page-wrapper {
            margin-left: 260px;
            padding: 30px;
            margin-top: 50px;
            box-sizing: border-box;
            min-height: 100vh;
        }

        .card {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .card-header {
            background-color: #eef2f5;
            padding: 20px 30px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-title {
            margin: 0;
            font-size: 1.6rem;
            color: #2c3e50;
            font-weight: 600;
        }

        .card-body {
            padding: 30px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th,
        .table td {
            padding: 15px 20px;
            border: 1px solid #ebebeb;
            text-align: left;
            vertical-align: top;
            font-size: 0.95rem;
        }

        .table th {
            background-color: #f7f9fa;
            font-weight: 600;
            color: #555;
            width: 30%;
            white-space: nowrap;
        }

        .table td {
            color: #444;
        }

        .table tr:nth-child(even) {
            background-color: #fcfcfc;
        }

        .table tr:hover {
            background-color: #f0f0f0;
        }

        .btn {
            display: inline-block;
            font-weight: 500;
            line-height: 1.5;
            color: #fff;
            text-align: center;
            vertical-align: middle;
            user-select: none;
            border: 1px solid transparent;
            padding: 10px 20px;
            font-size: 0.9rem;
            border-radius: 7px;
            transition: all 0.2s ease-in-out;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
            border-color: #545b62;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-info {
            background-color: #17a2b8;
            border-color: #17a2b8;
        }

        .btn-info:hover {
            background-color: #138496;
            border-color: #117a8b;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-sm {
            padding: 7px 14px;
            font-size: 0.85rem;
            border-radius: 5px;
        }

        .float-end {
            float: right;
        }

        .modal-content {
            border-radius: 22px;
            padding: 10px;
        }

        .modal-body .form-group {
            margin-bottom: 15px;
        }

        .modal-body label {
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 5px;
            display: block;
        }

        .modal-body .form-control {
            font-size: 14px;
            padding: 8px;
            border-radius: 5px;
        }

        .modal-body .text-info {
            font-size: 14px;
            color: #17a2b8;
        }

        .modal-footer {
            border-top: none;
            justify-content: center;
        }

        .text-danger {
            font-size: 0.875rem;
            margin-top: 5px;
            display: block;
        }

        @media (max-width: 992px) {
            .page-wrapper {
                margin-left: 0;
                padding: 20px;
            }
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .card-title {
                margin-bottom: 10px;
            }
            .btn.float-end {
                float: none;
                width: auto;
                margin-bottom: 10px;
            }
            .table th,
            .table td {
                display: block;
                width: 100% !important;
                box-sizing: border-box;
            }
            .table th {
                background-color: #eef2f5;
                padding-bottom: 5px;
                border-bottom: none;
            }
            .table td {
                padding-top: 5px;
                padding-bottom: 15px;
            }
            .table tr {
                margin-bottom: 15px;
                display: block;
                border: 1px solid #ebebeb;
                border-radius: 8px;
                overflow: hidden;
            }
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Certificate Request Details</h3>
                <div>
                    <a href="<?= base_url('admin/certificates') ?>" class="btn btn-secondary btn-sm float-end">Back to List</a>
                    <button type="button" class="btn btn-success btn-sm float-end me-2" data-bs-toggle="modal" data-bs-target="#generateCertificateModal">
                        Generate Certificate
                    </button>
                </div>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr><th>Plot No.</th><td><?= $request->plot_no ?: 'N/A' ?></td></tr>
                    <tr><th>Khasra No.</th><td><?= $request->khasra_no ?: 'N/A' ?></td></tr>
                    <tr><th>Colony Name</th><td><?= $request->colony_name ?: 'N/A' ?></td></tr>
                    <tr><th>Village</th><td><?= $request->village ?: 'N/A' ?></td></tr>
                    <tr><th>Tehsil</th><td><?= $request->tehsil ?: 'N/A' ?></td></tr>
                    <tr><th>State</th><td><?= $request->state_name ?: 'N/A' ?></td></tr>
                    <tr><th>City</th><td><?= $request->city_name ?: 'N/A' ?></td></tr>
                    <tr><th>Purpose</th><td><?= $request->purpose ?: 'N/A' ?></td></tr>
                    <tr><th>Plot Area (sq. ft.)</th><td><?= $request->plot_area ?: 'N/A' ?></td></tr>
                    <tr><th>Name</th><td><?= $request->name ?: 'N/A' ?></td></tr>
                    <tr><th>Email</th><td><?= $request->email ?: 'N/A' ?></td></tr>
                    <tr><th>Phone</th><td><?= $request->phone ?: 'N/A' ?></td></tr>
                    <tr><th>Address</th><td><?= $request->address ?: 'N/A' ?></td></tr>
                    <tr>
                        <th>Document</th>
                        <td>
                            <?php if ($request->file_path && file_exists(FCPATH . $request->file_path)): ?>
                                <a href="<?= base_url($request->file_path) ?>" target="_blank" class="btn btn-info btn-sm">View Document</a>
                            <?php else: ?>
                                No document uploaded
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr><th>Submitted At</th><td><?= date('d-m-Y H:i:s', strtotime($request->created_at)) ?></td></tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Generate Certificate Modal -->
    <div class="modal fade" id="generateCertificateModal" tabindex="-1" aria-labelledby="generateCertificateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="generateCertificateModalLabel">Generate Certificate</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" id="generateCertificateForm" action="<?= base_url('welcome/certificate_process') ?>">
                    <input type="hidden" name="is_no_data" value="1" />
                    <div class="modal-body">
                        <input type="hidden" value <?= $request->id ?>" name="property_id" />
                        <input type="hidden" value="<?= $request->plot_no ?>" name="sel_plot_no" />
                        <input type="hidden" value="<?= $request->khasra_no ?>" name="sel_khasra_no" />
                        <input type="hidden" value="<?= $request->colony_name ?>" name="sel_colony_name" />
                        <input type="hidden" value="<?= $request->village ?>" name="sel_town" />
                        <input type="hidden" value="<?= $request->address ?>" name="sel_address" />
                        <input type="hidden" value="<?= $request->tehsil ?>" name="sel_tehsil" />
                        <input type="hidden" value="<?= $request->city_id ?>" name="sel_city_id" />

                        <div class="form-group">
                            <label for="uname">Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter name" name="uname" id="uname" required />
                        </div>
                        <div class="form-group">
                            <label for="email">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" placeholder="Enter email" name="email" id="email" required />
                        </div>
                        <div class="form-group">
                            <label for="mobile">Mobile <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter mobile" name="mobile" id="mobile" pattern="[1-9]{1}[0-9]{9}" required />
                        </div>
                        <div class="form-group">
                            <label for="city">City <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Enter city" name="city" id="city" required />
                        </div>
                        <div class="form-group">
                            <label for="addressn">Address</label>
                            <textarea name="addressn" class="form-control" rows="3" cols="20" placeholder="Enter address" id="addressn"></textarea>
                        </div>
                        <div class="form-group">
                            <label for="purpose">Purpose of Verification <span class="text-danger">*</span></label>
                            <select class="form-control" name="purpose" id="purpose" required>
                                <option value="" disabled>Select Purpose</option>
                                <option value="Loan purpose">Loan purpose</option>
                                <option value="Buyer enquiry">Buyer enquiry</option>
                                <option value="Seller enquiry">Seller enquiry</option>
                                <option value="Legal verification">Legal verification</option>
                                <option value="Others">Others</option>
                            </select>
                        </div>
                        <span class="text-info">Note: The verification report will be sent to the email and mobile number entered!</span>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#generateCertificateModal').on('show.bs.modal', function () {
                $('#uname').val("<?= addslashes($request->name ?: '') ?>");
                $('#email').val("<?= addslashes($request->email ?: '') ?>");
                $('#mobile').val("<?= addslashes($request->phone ?: '') ?>");
                $('#city').val("<?= addslashes($request->city_name ?: '') ?>");
                $('#addressn').val("<?= addslashes($request->address ?: '') ?>");
                var purpose = "<?= addslashes($request->purpose ?: '') ?>";
                $('#purpose').val(purpose || '');
            });

            $('#generateCertificateForm').on('submit', function (e) {
                e.preventDefault();
                var form = $(this);
                var submitBtn = form.find('button[type="submit"]');
                submitBtn.prop('disabled', true).text('Submitting...');

                form.find('.alert').remove();

                $.ajax({
                    type: 'POST',
                    url: form.attr('action'),
                    data: form.serialize(),
                    success: function (response) {
                        submitBtn.prop('disabled', false).text('Submit');
                        try {
                            var res = JSON.parse(response);
                            if (res.status === '1') {
                                $('#generateCertificateModal').modal('hide');
                                alert('Certificate request submitted successfully! You will receive the report via email and mobile.');
                                if (res.redirect_url) {
                                    window.open(res.redirect_url, '_blank');
                                }
                            } else {
                                form.find('.modal-body').prepend('<div class="alert alert-danger">Error: ' + res.message + '</div>');
                            }
                        } catch (e) {
                            form.find('.modal-body').prepend('<div class="alert alert-danger">Unexpected server response.</div>');
                        }
                    },
                    error: function () {
                        submitBtn.prop('disabled', false).text('Submit');
                        form.find('.modal-body').prepend('<div class="alert alert-danger">Failed to submit request. Please try again.</div>');
                    }
                });
            });
        });
    </script>
</body>
</html>