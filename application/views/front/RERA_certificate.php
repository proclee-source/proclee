<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>RERA Notice Verification Report</title>
    <style>
    /* Reset margins for full-page PDF */
    @page {
        margin: 20px;
    }

    body {
        font-family: 'Inter', sans-serif;
        color: #333;
        font-size: 13px;
        margin: 0;
        padding: 0;
        line-height: 1.5;
    }

    h1,
    h2 {
        color: #0A475F;
        margin-top: 0;
    }

    .summary-table td:nth-child(1),
    .summary-table th:nth-child(1) {
        padding-right: 60px;
        /* Adjust as needed */
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin: 8px 0;
    }

    th,
    td {
        border: 1px solid #ccc;
        padding: 5px 6px;
        text-align: left;
        font-size: inherit;
    }

    th {
        background: #0A475F;
        color: #fff;
    }

    /* Header Cover */
    .container-cover {
        margin-bottom: 15px;
        border-bottom: 2px solid #0A475F;
        padding-bottom: 8px;
    }

    .header-center {
        text-align: center;
    }

    .header-center .title {
        font-size: 15px;
        font-weight: bold;
    }

    .header-center .subtitle {
        font-size: 12px;
        color: #666;
        font-weight: bold;
    }

    /* Report Summary */
    .report-summary {
        margin: 15px 0;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
    }

    /* Disclaimer-like blocks */
    .disclaimer-block {
        border: 1px solid #ccc;
        background: #f9f9f9;
        padding: 10px;
        margin: 12px 0;
        font-size: 13px;
        line-height: 1.4;
    }

    /* Extra Sections */
    .report-extra {
        margin: 20px 0;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 13px;
        line-height: 1.6;
    }

    .report-extra h2 {
        color: #0A475F;
        margin-bottom: 6px;
    }

    /* Buttons for document links */
    .btn-link {
        color: #0A475F;
        text-decoration: none;
        font-weight: 500;
    }

    .btn-link:hover {
        text-decoration: underline;
    }

    .watermark-image {
        position: fixed;
        top: 50%;
        left: 50%;
        width: 450px;
        opacity: 0.08;
        transform: translate(-50%, -50%) rotate(0deg);
        z-index: -1;
        pointer-events: none;
        user-select: none;
    }

    /* Fix overflow in long text cells like Database Address */
.summary-table td:nth-child(2),
table td {
    max-width: 400px;       /* adjust as needed */
    word-wrap: break-word;
    word-break: break-word;
    white-space: normal;
}

    </style>
</head>

<body>

    <!-- Watermark Element -->
    <div class="watermark-image">
        <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>" alt="Proclee Watermark" style="width: 100%;">
    </div>

    <!-- Header Cover -->
    <div class="container-cover" style="text-align:center; margin-bottom:8px; padding-bottom:0; border-bottom:none;">
        <!-- Logo -->
        <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>" alt="Proclee Logo"
            style="height: 65px; display:block; margin: 0 auto 4px auto;">

        <!-- Title & Subtitle -->
        <div class="header-center" style="margin-top:2px;">
            <div class="title">India’s First-of-Its-Kind Property Verification Portal</div>
            <div class="subtitle">Property Due diligence made Simple</div>
        </div>
    </div>

    <!-- Horizontal Line -->
    <hr style="border: 1px solid #0A475F; margin: 8px 0;">

    <!-- New Section After Header -->
    <h1 style="text-align:center; margin:6px 0; color:#0A475F;">Instant RERA Verification Report</h1>

    <!-- Report Summary Section -->
    <div class="report-summary">
        <h2>1. Customer Input Details</h2>
        <table class="summary-table" cellpadding="0" cellspacing="0">
            <tr>
                <th>Field</th>
                <th>Information Provided</th>
            </tr>
            <tr>
                <td>Customer Name</td>
                <td><?= htmlspecialchars($user_name); ?></td>
            </tr>
            <tr>
                <td>Property Address as entered</td>
                <td>
                    <?php
$input_arr = [];
if (!empty($customer_input['plot_no'])) $input_arr[] = "Plot No: " . $customer_input['plot_no'];
if (!empty($customer_input['khasra_no'])) $input_arr[] = "Khasra No: " . $customer_input['khasra_no'];
if (!empty($customer_input['colony_name'])) $input_arr[] = "Colony: " . $customer_input['colony_name'];
if (!empty($city_name)) $input_arr[] = $city_name;
if (!empty($state_name)) $input_arr[] = $state_name;
echo !empty($input_arr) ? implode(', ', $input_arr) : 'N/A';
?>

                </td>
            </tr>
            <tr>
                <td>Date of Request</td>
                <td><?= $generation_date; ?></td>
            </tr>
            <tr>
                <td>Reference ID</td>
                <td><?= $report_id; ?></td>
            </tr>
            <tr>
                <td>Database Address</td>
                <td> <strong><?= !empty($project['address']) ? htmlspecialchars($project['address']) : 'N/A'; ?></strong>
                </td>
            </tr>
        </table>
        <div class="disclaimer-block">
            <p><strong>Dear Customer,</strong></p>
            <p>
                Thank you for choosing Proclee.com for your property verification. A home or property is more than
                just land or walls—it holds trust, value, and emotions. Our goal is to provide instant, reliable, and
                transparent verification so you can make decisions with confidence.
            </p>
        </div>
    </div>

    <!-- Verification Results -->
    <h2>3. Verification Results</h2>
    <table>
        <thead>
            <tr>
                <th>Project Name</th>
                <th>Project Address</th>
                 <th>RERA Registration No.</th>
                <th>RERA Certificate (PDF)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= htmlspecialchars($project['name'] ?? '-'); ?></td>
                <td><?= htmlspecialchars($project['address'] ?? '-'); ?></td>
                <td><?= htmlspecialchars($project['rera_regno'] ?? '-'); ?></td>
                 <td>
                            <?php if (!empty($project['pn_img'])): ?>
                            <a href="https://www.proclee.com/allimgs/legalServices/reraNotice/<?= htmlspecialchars($project['pn_img']) ?>" target="_blank">View Certificate</a>
                            <?php else: ?>
                            N/A
                            <?php endif; ?>
                        </td>
            </tr>
        </tbody>
    </table>

    <!-- Disclaimer & Credentials -->
    <div class="report-extra">
        <h2>4. Disclaimer</h2>
        <p>
            This report is generated from the Proclee.com databank using publicly available RERA information. It is
            an instant verification tool only. Users should carry out independent due diligence before making
            financial or contractual commitments.
        </p>


        <h2>5. Credentials & Approvals</h2>
        <ul>
            <li><strong>Data Sources:</strong> RERA portals and verified public records</li>
            <li><strong>Database:</strong> Indexed and mapped in Proclee.com proprietary databank</li>
            <li><strong>Technology:</strong> Secure platform powered by SNG Infotech Pvt. Ltd., Bhopal</li>
            <li><strong>Compliance:</strong> Information compiled from lawful and authorized sources
            </li>
        </ul>


        <div class="disclaimer-block">
            <p><strong>Terms & Conditions</strong></p>
            <p>
                This report is subject to the Terms & Conditions of Proclee.com. Proclee.com is not liable for any
                decision made solely on the basis of this report.
        </div>
    </div>

    <!-- Logos Footer at Bottom of PDF -->
    <footer style="position: fixed; bottom: 0; width: 100%; text-align: center; padding: 12px 0; background: #fff;">
        <div class="footer"
            style="padding:8px 12px; text-align:center; font-size:13px; line-height:1.3; color:#444; margin-bottom:50px;">
            <p style="margin:2px 0;"><strong>Contact Us</strong></p>
            <p style="margin:2px 0;">Email: info@proclee.com | Helpline: +91-7880127123</p>
            <p style="margin:2px 0;">For feedback/query on this report: Mention Reference ID and contact our support
                team.</p>
            <p style="margin:2px 0;"><strong>Proclee.com – India’s Trusted Property Verification Platform</strong></p>
        </div>
        <div style="display: flex; justify-content: center; align-items: center; width: 100%;">
            <img src="<?= base_url('allimgs/sngg.png'); ?>" style="height: 60px; margin: 0 10px;">
            <img src="<?= base_url('allimgs/ISOo.png'); ?>" style="height: 60px; margin: 0 10px;">
            <img src="<?= base_url('allimgs/strt.png'); ?>" style="height: 60px; margin: 0 10px;">
            <img src="<?= base_url('allimgs/MCAA.png'); ?>" style="height: 60px; margin: 0 10px;">
            <img src="<?= base_url('allimgs/msmee.png'); ?>" style="height: 60px; margin: 0 10px;">
            <img src="<?= base_url('allimgs/mii.png'); ?>" style="height: 60px; margin: 0 10px;">
        </div>
    </footer>

</body>

</html>