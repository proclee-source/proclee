<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Public Notice Verification Report</title>
    <style>
    @page {
        margin: 20px;
    }

    body {
        font-family: 'Inter', sans-serif;
        color: #333;
        font-size: 12px;
        margin: 0;
        padding: 0;
        line-height: 1.5;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    h1,
    h2 {
        color: #0A475F;
        margin-top: 0;
    }

    .summary-table td:nth-child(1),
    .summary-table th:nth-child(1) {
        padding-right: 60px;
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
        vertical-align: top;
    }

    th {
        background: #0A475F;
        color: #fff;
    }

    .container-cover img {
        height: 55px;
    }

    .report-summary {
        margin: 15px 0;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
    }

    .disclaimer-block {
        border: 1px solid #ccc;
        background: #f9f9f9;
        padding: 10px;
        margin: 10px 0;
        font-size: 12px;
        line-height: 1.4;
    }

    .report-extra {
        margin: 20px 0;
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 12px;
        line-height: 1.6;
    }

    .report-extra h2 {
        color: #0A475F;
        margin-bottom: 6px;
    }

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
        transform: translate(-50%, -50%);
        z-index: -1;
    }

    /* Flex container for content and footer */
    .content-wrapper {
        flex: 1;
    }

    footer {
        width: 100%;
        text-align: center;
        font-size: 13px;
        line-height: 1.4;
        color: #444;
        margin-top: 20px;
    }

    footer .logos {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-wrap: wrap;
        margin-top: 10px;
    }

    footer .logos img {
        height: 60px;
        margin: 5px 10px;
    }

    /* Prevent overflow for long Database Address text */
.summary-table td:nth-child(2) {
    max-width: 400px; /* adjust width as per design */
    word-wrap: break-word;
    word-break: break-word;
    white-space: normal;
}

    </style>
</head>

<body>

    <div class="watermark-image">
        <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>" alt="Proclee Watermark" style="width:100%;">
    </div>

    <div class="content-wrapper">
        <!-- Header -->
        <div class="container-cover"
            style="text-align:center; margin-bottom:8px; padding-bottom:0; border-bottom:none;">
            <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>"
                style="height:65px; display:block; margin:0 auto 4px auto;">
            <div class="header-center" style="margin-top:2px;">
                <div class="title" style="font-size:15px; font-weight:bold;">India’s First-of-Its-Kind Property
                    Verification Portal</div>
                <div class="subtitle" style="font-size:12px; color:#666; margin-top:2px; font-weight:bold;">Property Due
                    diligence made Simple</div>
            </div>
        </div>
        <hr style="border:1px solid #0A475F; margin:8px 0;">
        <h1 style="text-align:center; margin:6px 0; color:#0A475F;">Instant Public Notice Verification (IPNV)</h1>

        <!-- Report Summary -->
        <div class="report-summary">
            <h2>1. Customer Input Details</h2>
            <table class="summary-table">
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
                    $input = [];
                    if (!empty($form_data['plot_no'])) $input[] = "Plot No: " . $form_data['plot_no'];
                    if (!empty($form_data['khasra_no'])) $input[] = "Khasra No: " . $form_data['khasra_no'];
                    if (!empty($form_data['colony_name'])) $input[] = "Colony: " . $form_data['colony_name'];
                    if (!empty($city_name)) $input[] = $city_name;
                    if (!empty($state_name)) $input[] = $state_name;
                    echo !empty($input) ? implode(', ', $input) : 'N/A';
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
                    <td><strong><?= !empty($property_address) ? htmlspecialchars($property_address) : 'N/A'; ?></strong>
                    </td>
                </tr>
            </table>
            <div class="disclaimer-block">
                <p><strong>Dear Customer,</strong></p>
                <p>Thank you for trusting <strong>Proclee.com</strong> for your property verification. We understand
                    that a property is not just land or a building – it carries your savings, emotions, and future
                    security.</p>
                <p>We are delighted to present the results of your <strong>Instant Public Notice Verification</strong>
                    below.</p>
            </div>
        </div>

        <!-- Verification Results -->
        <h2>2. Verification Results</h2>
        <table>
            <thead>
                <tr>
                    <th>Type of Notice</th>
                    <th>Status</th>
                    <th>Details of Public notice</th>
                    <th>Remarks / Linked Documents</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($verification_results as $res): ?>
                <?php if ($res['status'] === 'Found' && !empty($res['details'])): ?>
                <?php foreach ($res['details'] as $detail): ?>
                <tr style="page-break-inside: avoid;">
                    <td><?= $res['category']; ?></td>
                    <td><?= $res['status']; ?></td>
                    <td style="padding-right:10px;">
                        <strong>Published Date:</strong>
                        <?= !empty($detail['publish_date']) ? date('d-M-Y', strtotime($detail['publish_date'])) : '-'; ?><br>
                        <strong>Newspaper:</strong> <?= htmlspecialchars($detail['newspaper'] ?? '-'); ?><br>
                        <strong>Advocate Name:</strong> <?= htmlspecialchars($detail['advocate'] ?? '-'); ?><br>
                        <strong>Advocate Contact:</strong> <?= htmlspecialchars($detail['contact'] ?? '-'); ?>
                    </td>
                    <td>
                        <?php 
        $links = [];

        if (!empty($detail['notice_image'])) {
        
            $links[] = '<a href="'.htmlspecialchars($detail['notice_image']).'" target="_blank" class="btn-link">View Notice</a>';
        } elseif (!empty($detail['pn_img'])) {
          
            $links[] = '<a href="https://www.proclee.com/allimgs/legalServices/publicNotice/notice/'.htmlspecialchars($detail['pn_img']).'" target="_blank" class="btn-link">View Notice</a>';
        } else {
            $links[] = '<span style="color:gray;">-</span>';
        }


        if (!empty($detail['full_image'])) {
          
            $links[] = '<a href="'.htmlspecialchars($detail['full_image']).'" target="_blank" class="btn-link">View Full Image</a>';
        } elseif (!empty($detail['full_img'])) {
      
            $links[] = '<a href="https://www.proclee.com/allimgs/legalServices/publicNotice/fullimg/'.htmlspecialchars($detail['full_img']).'" target="_blank" class="btn-link">View Full Image</a>';
        } else {
            $links[] = '<span style="color:gray;">-</span>';
        }
        echo implode(' | ', $links);
    ?>
                    </td>

                </tr>
                <?php endforeach; ?>
                <?php else: ?>
                <tr style="page-break-inside: avoid;">
                    <td><?= $res['category']; ?></td>
                    <td><?= $res['status']; ?></td>
                    <td>-</td>
                    <td>-</td>
                </tr>
                <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Disclaimer & Credentials -->
        <div class="report-extra">
            <h2>3. Disclaimer</h2>
            <p>This report is generated instantly based on data collected from newspapers & public sources.
                <strong>Proclee.com</strong> ensures best efforts for accuracy but customers are advised to conduct
                independent due diligence before making commitments.</p>
            <h2>4. Credentials & Approvals</h2>
            <ul>
                <li>All data is sourced from the public domain including newspapers. The notice image file is attached
                    herewith for authenticity.</li>
                <li>Platform developed by <strong>SNG Infotech Pvt. Ltd.</strong>, ensuring secure and scalable
                    infrastructure.</li>
                <li>With AI-based matching, <strong>Proclee.com</strong> delivers dependable verification to support
                    informed property decisions.</li>
            </ul>
        </div>
    </div>

    <div style="margin-top:auto; text-align:center; font-size:13px; line-height:1.4; color:#444;">
        <!-- Contact Info -->
        <p><strong>Contact Us</strong></p>
        <p>Email: info@proclee.com | Helpline: +91-7880127123</p>
        <p>For feedback/query on this report: Mention Reference ID and contact our support team.</p>
        <p><strong>Proclee.com – India’s Trusted Property Verification Platform</strong></p>

        <!-- Logos -->
        <div style="display:flex; justify-content:center; align-items:center; flex-wrap:wrap; margin-top:10px;">
            <img src="<?= base_url('allimgs/sngg.png'); ?>" style="height:60px; margin:5px 10px;">
            <img src="<?= base_url('allimgs/ISOo.png'); ?>" style="height:60px; margin:5px 10px;">
            <img src="<?= base_url('allimgs/strt.png'); ?>" style="height:60px; margin:5px 10px;">
            <img src="<?= base_url('allimgs/MCAA.png'); ?>" style="height:60px; margin:5px 10px;">
            <img src="<?= base_url('allimgs/msmee.png'); ?>" style="height:60px; margin:5px 10px;">
            <img src="<?= base_url('allimgs/mii.png'); ?>" style="height:60px; margin:5px 10px;">
        </div>
    </div>




</body>

</html>