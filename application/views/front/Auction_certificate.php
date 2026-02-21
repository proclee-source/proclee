<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Auction Notice Verification Report</title>
    <style>
    /* Reset margins for full-page PDF */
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
    }

    h1,
    h2 {
        color: #0A475F;
        margin-top: 0;
    }
   
    .summary-table td:nth-child(1), .summary-table th:nth-child(1) {
    padding-right: 60px; /* Adjust as needed */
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
        font-size: 12px;
        line-height: 1.4;
    }

    /* Extra Sections */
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
    <h1 style="text-align:center; margin:6px 0; color:#0A475F;">Instant Auction Verification Report</h1>

    <!-- Report Summary Section -->
    <div class="report-summary">
        <h2>1. Customer Input Details</h2>
       <table class="summary-table"  cellpadding="0" cellspacing="0">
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
                <td> <strong><?= !empty($property_address) ? htmlspecialchars($property_address) : 'N/A'; ?></strong></td>
            </tr>
        </table>
        <div class="disclaimer-block">
            <h2>2. Greeting & Introduction</h2>
            <p>
    Thank you for trusting <strong>Proclee.com</strong> for your <strong>property verification needs</strong>.  
    Your decision to verify through us reflects your commitment to <strong>safe and informed property transactions</strong>.  
    This <strong>Auction Verification Report</strong> instantly compiles auction-related data to help you evaluate <strong>risks and opportunities</strong> before making decisions.
</p>

        </div>
    </div>

    <!-- Verification Results -->
    <h2>3. Verification Results</h2>
    <table>
        <thead>
            <tr>
                <th>Borrower Name</th>
                <th>Bank / NBFC Name</th>
                <th>Date of Auction Notice</th>
                <th>Newspaper Name</th>
                <th>Reserve Price</th>
                <th>Auction Notice (PDF)</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($verification_results)): ?>
            <?php foreach ($verification_results as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['party_name']); ?></td>
                <td><?= htmlspecialchars($row['bank_name']); ?></td>
                <td><?= !empty($row['publish_date']) ? date('d-M-Y', strtotime($row['publish_date'])) : '-'; ?></td>
                <td><?= htmlspecialchars($row['newspaper']); ?></td>
              <td><?= $row['auction_value']; ?></td>
                <td>
                    <?php
                            $base_notice_url  = 'https://www.proclee.com/allimgs/legalServices/auctionNotice/';
                            $base_fullimg_url = 'https://www.proclee.com/allimgs/legalServices/auctionNotice/fullimg_auction/';

                            $links = [];
                            if (!empty($row['pn_img'])) {
                                $notice_url = $base_notice_url . htmlspecialchars($row['pn_img']);
                                $links[] = '<a href="' . $notice_url . '" target="_blank" class="btn-link">View Notice</a>';
                            }
                            if (!empty($row['full_img'])) {
                                $fullimg_url = $base_fullimg_url . htmlspecialchars($row['full_img']);
                                $links[] = '<a href="' . $fullimg_url . '" target="_blank" class="btn-link">View Full Image</a>';
                            }
                            echo !empty($links) ? implode(' | ', $links) : '<span style="color:gray;">-</span>';
                        ?>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php else: ?>
            <tr>
                <td colspan="7" style="text-align:center; color:gray;">No Data Available</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>


    <!-- Disclaimer & Credentials -->
    <div class="report-extra">
        <h2>4. Disclaimer</h2>
        <p>
            This report is prepared from <strong>publicly available auction notices
            </strong> collected from leading national and regional newspapers, verified through the <strong>Proclee
                databank</strong>
            . While care is taken to ensure accuracy, <strong>Proclee.com</strong> does <strong>not guarantee the legal
                validity or enforceability</strong> of the auction information.
            Customers are advised to conduct <strong>independent legal due diligence</strong>.
        </p>


        <h2>5. Credentials & Approvals</h2>
       <ul>
    <li><strong>Data Sources:</strong> Public auction notices from newspapers & official disclosures</li>
    <li><strong>Database:</strong> Verified and indexed in <strong>Proclee proprietary databank</strong></li>
    <li><strong>Technology:</strong> AI-powered secure platform by <strong>SNG Infotech Pvt. Ltd.</strong></li>
    <li><strong>Compliance:</strong> Derived from lawful and public domain sources under IT regulations</li>
</ul>


        <div class="disclaimer-block">
            <p><strong>Terms & Conditions</strong></p>
            <p>
                This report is subject to the Terms & Conditions of Proclee.com. It is intended as an instant
                verification tool only
                and should not substitute a full independent legal due diligence.
            </p>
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