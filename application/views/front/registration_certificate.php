<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari&display=swap" rel="stylesheet">
    <title>Property Registration Verification Certificate</title>
    <style>
         * {
            box-sizing: border-box;
            margin: 0;
            padding: 0px;
        }

        body {
            /*font-family: 'Inter', sans-serif;*/
             font-family: "Noto Sans Devanagari", sans-serif;
            color: #333;
        }
        .container-cover {
            background-color: #fdfdfd;
            page-break-after: always;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .header-cover {
            text-align: left;
            display: flex;
            z-index: 1;
        }
        .header-cover img {
            position: relative;
            height: 130px;
            top: 30px;
            left: 30px;
            margin: 0 auto 10px;
        }
        .header-cover p {
            font-size: 24px;
            color: black;
            font-weight: 900;
            left: 100px;
            position: relative;
            bottom: 100px;
            text-align: center;
            font-family: 'Playfair Display', serif;
            letter-spacing: 1px;
            width: 100%;
        }
        .header-cover .subtitle {
            font-size: 15px;
            margin-top: 10px;
        }
        .contact-info {
            display: flex;
            justify-content: space-between;
            width: 100%;
            max-width: 900px;
            font-size: 14px;
            font-weight: 600;
            padding: 0 30px;
        }
        .main {
            background-color: #1B3C53;
            color: white;
            height: 480px;
            margin-top: 20px;
            padding: 140px 20px;
            text-align: center;
            font-family: 'Playfair Display', serif;
        }
        .main h2 {
            font-size: 50px;
            font-weight: 500;
            position: relative;
            top: 150px;
            color: white;
        }
        .main h2 span {
            display: block;
            text-decoration: underline;
        }
        footer {
            text-align: center;
            padding: 20px;
            background: rgb(255, 255, 255);
        }
        footer img {
            width: 100px;
            filter: grayscale(20%);
            transition: filter 0.3s ease;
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
        .header { 
            text-align: center; 
            background-color: #1B3C53;
            color: white;
            padding: 20px;
        }
        .header h1 { 
            font-size: 24px; 
            margin-bottom: 10px; 
            text-transform: uppercase; 
            color: white;
        }
        .section-title { font-weight: bold; font-size: 18px; margin-top: 30px; }
        .content p { margin: 10px 0; font-size: 16px; }
        .footer { font-size: 14px; margin-top: 40px; padding-top: 20px; border-top: 1px dashed #aaa; text-align: center; }
        a { color: #0645AD; text-decoration: none; }
        .hr {
            height: 2px;
            background-color: rgb(190, 190, 190);
            margin-top: 15px;
            margin-bottom: 15px;
            width: 90%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            border: 1px solid #000;
            padding: 10px;
            width:30%;
            background-color: #1B3C53;
            color: white;
            font-size: 16px;
            font-weight: bold;
            text-align: left;
        }
        td {
            border: 1px solid #000;
            padding: 10px;
            width:70%;
            text-align: left;
        }
        .watermark-text {
    position: fixed;
    top: 50%;
    left: 50%;
    font-size: 100px;
    font-weight: bold;
    color: #000;
    opacity: 0.08;
    transform: translate(-50%, -50%) rotate(-30deg);
    z-index: -1;
    pointer-events: none;
    user-select: none;
    white-space: nowrap;
}

    </style>
</head>
<body>
    <!-- Watermark Element -->
     <div class="watermark-image">
        <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>" alt="Proclee Watermark" style="width: 100%;">
    </div>
    <!-- Text Watermark Element -->
<!--<div class="watermark-text">SAMPLE</div>-->


    <div class="container-cover">
        <div class="header-cover" style="display: flex; flex-direction: column;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>" alt="Proclee Logo">
                <p>India’s First-of-Its-Kind Property <br> Verification Portal</p>
                <p style="font-size:15px;">Revolutionizing property due diligence</p>
            </div>
            <div style="display: flex; justify-content: space-between; width: 100%; max-width: 900px; margin-top: -40px; margin-bottom: 0px; font-size: 14px; color: black; font-weight: 600;">
                <span style="margin-left: 60px;">Email: info@proclee.com</span>
                <span style="margin-left: 60px;">Website: www.proclee.com</span>
                <span style="margin-left: 60px;">Helpline: +91 788 012 7123</span>
            </div>
        </div>
        <div class="main">
            <h2>
               PROPERTY TITLE <br>
                <span>CHECK REPORT</span>
            </h2>   
        </div>
        <footer>
            <div class="inline-block" style="text-align:center;">
                <img src="<?= base_url('allimgs/sngg.png'); ?>" style="margin:0 8px;">   
                <img src="<?= base_url('allimgs/ISOo.png'); ?>" style="margin:0px 8px; position: relative; top: 8px;">
                <img src="<?= base_url('allimgs/strt.png'); ?>" style="margin:0 8px;">
                <img src="<?= base_url('allimgs/MCAA.png'); ?>" style="margin:0 8px;">
                <img src="<?= base_url('allimgs/msmee.png'); ?>" style="margin:0 8px;">   
                <img src="<?= base_url('allimgs/mii.png'); ?>" style="margin:0 8px; position: relative; top: 8px;">
            </div>
        </footer>
    </div>
    <div class="certificate">
        <div class="header">
            <h1>Proclee.com – Property title check Report</h1>
            <p><strong>Proclee.com</strong><br>India’s First & Only Complete Property Verification Portal</p>
        </div>
        <div class="hr"></div>
        <div style="padding:30px;">
            <h2>Report Information</h2>
            <div style="text-align: left; margin-top: 20px;">
                <p style="margin-bottom: 16px;"><strong>Report Date:</strong> <?= htmlspecialchars($generation_date) ?></p>
                <p style="margin-bottom: 16px;"><strong>Report ID:</strong> <?= htmlspecialchars($report_id) ?></p>
                <p style="margin-bottom: 16px;"><strong>Requested By:</strong> <?= htmlspecialchars($user_name) ?></p>
                <p style="margin-bottom: 16px;"><strong>Report Prepared By:</strong> Proclee.com Verification Desk</p>
            </div>

            <p style="margin-bottom: 16px;"><strong>Customer Provided Input:</strong>
    <?php
        $input_line = [];
        if (!empty($customer_input['property_address'])) {
            $input_line[] = '<span class="label"></span> ' . htmlspecialchars($customer_input['property_address']);
        }
         if (!empty($customer_input['reg_no'])) {
            $input_line[] = '<span class="label"></span> ' . htmlspecialchars($customer_input['reg_no']);
        }
         if (!empty($customer_input['seller_name'])) {
            $input_line[] = '<span class="label"></span> ' . htmlspecialchars($customer_input['seller_name']);
        }
        if (!empty($customer_input['purchaser_name'])) {
            $input_line[] = '<span class="label"></span> ' . htmlspecialchars($customer_input['purchaser_name']);
        }
        if (!empty($customer_input['reg_date'])) {
            $input_line[] = '<span class="label"></span> ' . htmlspecialchars($customer_input['reg_date']);
        }
        if (!empty($customer_input['city_id']) && !empty($city_name)) {
            $input_line[] = '<span class="label"></span> ' . htmlspecialchars($city_name);
        }
        if (!empty($customer_input['state_id']) && !empty($state_name)) {
            $input_line[] = '<span class="label"></span></span> ' . htmlspecialchars($state_name);
        }
        echo !empty($input_line) ? implode(' , ', $input_line) : 'No customer input provided.';
    ?>
</p>

            <p class="section-title">Property Registration Details</p>
            <table>
                <tbody>
                    <tr>
                        <th>Registration Number</th>
                        <td><?= htmlspecialchars($registration['Registration_No']) ?></td>
                    </tr>
                    <tr>
                        <th>Registration Date</th>
                        <td><?= htmlspecialchars($registration['Registration_Date'] ? date('d-m-Y', strtotime($registration['Registration_Date'])) : 'N/A') ?></td>
                    </tr>
                    <tr>
                        <th>Seller</th>
                        <td><?= htmlspecialchars($registration['Party_From']) ?></td>
                    </tr>
                    <tr>
                        <th>Buyer</th>
                        <td><?= htmlspecialchars($registration['Party_To']) ?></td>
                    </tr>
                    <tr>
                        <th>Property Address</th>
                        <td><?= htmlspecialchars($registration['Address']) ?></td>
                    </tr>
                    <tr>
                        <th>Deed Type</th>
                        <td><?= htmlspecialchars($registration['Deed_Type']) ?></td>
                    </tr>
                    <tr>
                        <th>Document</th>
                        <td>
                            <?php if (!empty($registration['pdf_file'])): ?>
                                <a href="https://proclee.com/allimgs/legalServices/title_check/<?= htmlspecialchars($registration['pdf_file']) ?>" target="_blank">View File</a>
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </td>
                    </tr>
                </tbody>
            </table>

            <p class="section-title">Authenticity of Data</p>
            <p>Proclee.com gathers data strictly from authentic public sources, such as property registration offices, government records, and official publications. The information is manually curated, time-stamped, and cross-referenced to ensure high accuracy. However, we do not edit or alter the original published content and are not responsible for typographical or institutional errors in source documents.</p>

            <p class="section-title">Authorisation</p>
            <p>This document is system-generated by Proclee.com and does not require a manual signature. It is valid for legal, corroboration, or internal use as a reference tool. For concerns, verification, or additional support, kindly write to <a href="mailto:info@proclee.com">info@proclee.com</a>.</p>

            <p class="section-title">Terms and Conditions</p>
            <p>This report is solely for informational purposes for individual use.<br>
               It does not replace a legal title report or NOC from authorities.<br>
               No part of this report shall be used for litigation without independent verification.<br>
               All users are encouraged to consult legal/property experts for final transaction decisions.</p>

            <p class="section-title">Privacy & Data Policy</p>
            <p>Proclee.com is committed to protecting your privacy. Your shared data is stored encrypted and not sold or disclosed to third parties. We comply with Indian IT Act, RTI guidelines, and global GDPR norms. You alone can access your reports through secure login.</p>

            <p class="section-title">Additional Notes</p>
            <p>This is not a sale deed, nor does it certify title ownership. It only verifies the registration details of the property. For transactions, legal vetting is recommended. This report is valid as of the generation date only.</p>

            <p class="section-title">Other Recommendations</p>
            <ul>
                <li>RERA Property-wise Verification</li>
                <li>Public Notices: Mortgage, Possession, POA, Disputes</li>
                <li>Civil Court Case Checks</li>
                <li>TNCP and Government Attachment Verification</li>
                <li>For complete Property Verification: <a href="https://www.proclee.com/certificates" target="_blank">https://www.proclee.com/certificates</a></li>
            </ul>

            <p class="section-title">Disclaimer</p>
            <p>The report has been created based on the details submitted by the user and data available in the Proclee.com database as of the report generation date. This report does not serve as conclusive evidence of title or clearance of property. Users must undertake independent legal due diligence before making property decisions. Proclee.com shall not be held liable for any errors, omissions, or loss incurred.</p>

            <div class="footer">
                <p><strong>Contact Us</strong></p>
                <p>Website: <a href="https://www.proclee.com" target="_blank">www.proclee.com</a></p>
                <p>Email: info@proclee.com | Helpline: +91-7880127123</p>
                <p>For feedback/query on this report: Mention Report ID and contact our support team.</p>
                <p><strong>Proclee.com – India’s Trusted Property Verification Platform</strong></p>
            </div>
        </div>
    </div>
</body>
</html>