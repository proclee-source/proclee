<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Public Notice Verification Report</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0px;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #333;
        }
        h2, h3 {
            color: #2c3e50;
            text-align: left;
        }
        h1 {
            color: #fff;
            text-align: center;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            background-color: #0A475F;
            color: white;
            padding: 20px;
        }
        .section {
            padding: 20px;
        }
        .label {
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th {
            border: 1px solid #000;
            padding: 10px;
            background-color: #0A475F;
            color: white;
            font-weight: bold;
            text-align: left;
        }
        td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }
        .note {
            font-style: italic;
            margin-top: 10px;
        }
        .advisory {
            font-weight: bold;
            padding: 20px;
            color: rgb(7, 96, 131);
        }
        .terms-list {
            list-style-type: decimal;
            margin: 10px 0;
            padding-left: 20px;
        }
        .heading {
            text-align: center;
        }
        a.view-file {
            color: rgb(7, 96, 131);
            text-decoration: none;
            margin-right: 10px;
        }
        a.view-file:hover {
            text-decoration: underline;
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
            color: rgb(7, 96, 131);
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
            background-color: #0A475F;
            color: white;
            height: 480px;
            margin-top: 20px;
            z-index: 1000;
            padding: 140px 20px;
            text-align: center;
            font-family: 'Playfair Display', serif;
        }
        .main h2 {
            font-size: 50px;
            font-weight: 500;
            text-align: center;
            position: relative;
            top: 150px;
            color: #fff;
        }
        .main h2 span {
            display: block;
            text-decoration: underline;
        }
        .footer {
            font-size: 14px;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px dashed #aaa;
            text-align: center;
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
        .advisory-section {
            position: relative;
            bottom: 25px;
        }
        .hr {
            height: 2px;
            background-color: rgb(190, 190, 190);
            margin: 0 auto;
            width: 90%;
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
    </style>
</head>
<body>
    <!-- Watermark Element -->
    <div class="watermark-image">
        <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>" alt="Proclee Watermark" style="width: 100%;">
    </div>
    <!-- Page 1: Cover Page -->
    <div class="container-cover">
        <div class="header-cover" style="display: flex; flex-direction: column;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>" alt="Proclee Logo">
                <p>India’s First-of-Its-Kind Property <br> Verification Portal</p>
                <p style="font-size:15px;">Revolutionaized property due diligence</p>
            </div>
            <div style="display: flex; justify-content: space-between; width: 100%; max-width: 900px; margin-top: -40px; margin-bottom: 0px; font-size: 14px; color: rgb(7, 96, 131); font-weight: 600;">
                <span style="margin-left: 60px;">Email: info@proclee.com</span>
                <span style="margin-left: 60px;">Website: www.proclee.com</span>
                <span style="margin-left: 60px;">Helpline: +91 788 012 7123</span>
            </div>
        </div>
        <div class="main">
            <h2 class="heading">
                Public Notice<br>
                <span>Verification Report</span>
            </h2>
        </div>
        <footer>
            <div class="inline-block" style="text-align:center;">
                <img src="<?= base_url('allimgs/sngg.png'); ?>" style="margin:0 8px;">   
                <img src="<?= base_url('allimgs/ISOo.png'); ?>" style="margin:0px 8px; position: relative; top: 8px;">
                <img src="<?= base_url('allimgs/strt.png'); ?>" style="margin:0 8px;">
                <img src="<?= base_url('allimgs/MCAA.png'); ?>" style="margin:0 8px;">
                <img src="<?= base_url('allimgs/msmee.png'); ?>" style="margin:0 8px;">   
                <img src="<?= base_url('allimgs/mii.png'); ?>" style="margin:0 8px;position: relative; top: 8px;">
            </div>
        </footer>
    </div>
    <div class="header">
        <h1>Property Public Notice Verification Report</h1>
        <p><strong>Proclee.com</strong><br>
        India’s First & Only Comprehensive Property Public Notice Verification Portal</p>
    </div>
    <div class="hr"></div>

    <div class="section">
        <h2>Report Information</h2>
        <p style="margin-bottom: 16px;"><span class="label">Report ID:</span> <?php echo isset($report_id) ? htmlspecialchars($report_id) : 'PNVR-2025-UNKNOWN'; ?></p>
        <p style="margin-bottom: 16px;"><span class="label">Date of Report Generation:</span> <?php echo isset($generation_date) ? htmlspecialchars($generation_date) : date('d F Y'); ?></p>
        <p style="margin-bottom: 16px;"><span class="label">Requested By:</span> <?php echo isset($user_name) ? htmlspecialchars($user_name) : 'Customer Name'; ?></p>
        <p style="margin-bottom: 16px;"><span class="label">Verification Type:</span> Public Notice Verification Only</p>
       <p style="margin-bottom: 16px;"><span class="label">Subject Property Input:</span> <?php 
    $property_input = [];
    if (!empty($form_data['name'])) $property_input[] = 'Name: ' . htmlspecialchars($form_data['name']);
    if (!empty($form_data['plot_no'])) $property_input[] = htmlspecialchars($form_data['plot_no']);
    if (!empty($form_data['khasra_no'])) $property_input[] = htmlspecialchars($form_data['khasra_no']);
    if (!empty($form_data['colony_name'])) $property_input[] = 'Colony: ' . htmlspecialchars($form_data['colony_name']);
    if (!empty($form_data['area'])) $property_input[] = htmlspecialchars($form_data['area']);
    if (!empty($form_data['tehsil'])) $property_input[] = 'Tehsil: ' . htmlspecialchars($form_data['tehsil']);
    if (!empty($form_data['address'])) $property_input[] = htmlspecialchars($form_data['address']);
    if (!empty($city_name) && $city_name !== 'Not specified') $property_input[] = htmlspecialchars($city_name);
    if (!empty($state_name) && $state_name !== 'Not specified') $property_input[] = htmlspecialchars($state_name);
    echo !empty($property_input) ? implode(', ', $property_input) : 'N/A';
?></p>
        <p style="margin-bottom: 16px;"><span class="label">Database Address:</span> <?php 
            echo isset($notice['address']) && !empty($notice['address']) ? htmlspecialchars($notice['address']) : 'N/A'; 
        ?></p>
    </div>
    <div class="hr"></div>

    <div class="section">
        <h2>Public Notice(s) Matched in Proclee Database</h2>
        <p>Based on your input, we found a public notice related to the above-mentioned property. Below is a summary:</p>
        <table>
            <tbody>
                <tr>
                    <th>Date Published</th>
                    <td><?php echo isset($notice['publish_date']) ? date('d-M-Y', strtotime($notice['publish_date'])) : 'N/A'; ?></td>
                </tr>
                <tr>
                    <th>Newspaper</th>
                    <td><?php echo isset($notice['news_name']) ? htmlspecialchars($notice['news_name']) : 'N/A'; ?></td>
                </tr>
                <tr>
                    <th>Notice Type</th>
                    <td><?php echo isset($notice['purpose']) ? htmlspecialchars($notice['purpose']) : 'N/A'; ?></td>
                </tr>
                <?php if (!isset($notice['purpose']) || strtolower(trim($notice['purpose'])) !== 'possession notice') : ?>
                    <tr>
                        <th>Advocate Name</th>
                        <td><?php echo isset($notice['advo_name']) ? htmlspecialchars($notice['advo_name']) : 'N/A'; ?></td>
                    </tr>
                    <tr>
                        <th>Advocate Contact</th>
                        <td><?php 
                            if (isset($notice['advo_cno']) && !empty($notice['advo_cno'])) {
                                $contacts = explode(',', $notice['advo_cno']);
                                $contacts = array_map('trim', $contacts);
                                echo htmlspecialchars(implode(', ', $contacts));
                            } else {
                                echo 'N/A';
                            }
                        ?></td>
                    </tr>
                <?php endif; ?>
                <tr>
                    <th>View Public Notice</th>
                    <td><?php 
                        $has_files = false;
                        $base_notice_url = 'https://www.proclee.com/allimgs/legalServices/publicNotice/notice/';
                        if (isset($notice['pn_img']) && !empty($notice['pn_img'])) {
                            $file_url = $base_notice_url . htmlspecialchars($notice['pn_img']);
                            echo '<a href="' . $file_url . '" class="view-file" target="_blank">View File</a>';
                            $has_files = true;
                        }
                        if (!$has_files) {
                            echo 'N/A';
                        }
                    ?></td>
                </tr>
                <?php if (isset($notice['full_img']) && !empty($notice['full_img'])) : ?>
                    <tr>
                        <th>View Full Image</th>
                        <td><?php 
                            $base_fullimg_url = 'https://www.proclee.com/allimgs/legalServices/publicNotice/fullimg/';
                            $fullimg_url = $base_fullimg_url . htmlspecialchars($notice['full_img']);
                            echo '<a href="' . $fullimg_url . '" class="view-file" target="_blank">View Full Image</a>';
                        ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Authenticity of Data</h2>
        <p>All data presented in this report is sourced from official public domain notices published in national and regional newspapers. Our system uses AI-powered scanning and human verification to ensure that you receive accurate, up-to-date, and reliable insights. This report reflects the status as per available publications up to the date of generation.</p>
    </div>

    <div class="section">
        <h2>Authorisation</h2>
        <p>This report is generated and digitally authenticated by Proclee.com and is meant solely for the user who requested it. Proclee does not alter or interpret notice content but provides verified aggregation from publicly available sources. The Advocate names and contacts are extracted as published in the respective public notices.</p>
    </div>

    <div class="section">
        <h2>Terms and Conditions</h2>
        <ol class="terms-list">
            <li>This report reflects only the data found in published public notices and does not represent ownership status or title clarity.</li>
            <li>Users are advised to treat this as an informational support tool, not a legal report/certificate.</li>
            <li>Proclee.com assumes no liability for any financial or legal decisions taken solely based on this report.</li>
            <li>Notices are listed as-is and may refer to ongoing or resolved disputes; legal verification is always recommended.</li>
        </ol>
    </div>

    <div class="section">
        <h2>Our Policy</h2>
        <p>At Proclee.com, we believe that every homebuyer, investor, and financer has the right to transparency. Most people miss critical property alerts because they’re buried in fine print in newspapers. Our mission is to bridge this gap by offering real-time, accessible, and searchable verification tools, enabling India to make safe and informed property decisions. We continue to expand our database and partnerships to ensure that your peace of mind is always just one search away.</p>
    </div>
    <div class="section">
        <h2>Advisory</h2>
        <p>Proclee strongly advises not to proceed with any transaction involving this property without further legal due diligence.</p>
    </div>
    <div class="footer">
        <p><strong>Contact Us</strong></p>
        <p>Website: <a href="https://www.proclee.com" target="_blank">www.proclee.com</a></p>
        <p>Email: info@proclee.com | Helpline: +91-7880127123</p>
        <p>For feedback/query on this report: Mention Report ID and contact our support team.</p>
        <p><strong>Proclee.com – India’s Trusted Property Verification Platform</strong></p>
    </div>
</body>
</html>