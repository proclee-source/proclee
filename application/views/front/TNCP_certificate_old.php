<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TNCP Project Verification Certificate</title>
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
            background-color: #E69DB8;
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
            color: black;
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
            background-color: #E69DB8;
            color: black;
            padding: 20px;
        }

        .header h1 {
            font-size: 24px;
            margin-bottom: 10px;
            text-transform: uppercase;
            color: white;
        }

        .section-title {
            font-weight: bold;
            font-size: 18px;
            margin-top: 30px;
        }

        .content p {
            margin: 10px 0;
            font-size: 16px;
        }

        .footer {
            font-size: 14px;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px dashed #aaa;
            text-align: center;
        }

        a {
            color: #0645AD;
            text-decoration: none;
        }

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

        th, td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #E69DB8;
            color: black;
        }
    </style>
</head>
<body>
    <!-- Watermark Element -->
    <div class="watermark-image">
        <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>" alt="Proclee Watermark" style="width: 100%;">
    </div>

    <div class="container-cover">
        <div class="header-cover" style="display: flex; flex-direction: column;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>" alt="Proclee Logo">
                <p>India’s First-of-Its-Kind Property <br> Verification Portal</p>
                <p style="font-size:15px;">Revolutionaized property due diligence</p>
            </div>
            <div style="display: flex; justify-content: space-between; width: 100%; max-width: 900px; margin-top: -40px; margin-bottom: 0px; font-size: 14px; color: black; font-weight: 600;">
                <span style="margin-left: 60px;">Email: info@proclee.com</span>
                <span style="margin-left: 60px;">Website: www.proclee.com</span>
                <span style="margin-left: 60px;">Helpline: +91 788 012 7123</span>
            </div>
        </div>

        <div class="main">
            <h2>
                TNCP PROPERTY-WISE<br>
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

    <div class="certificate">
        <div class="header">
            <h1>Proclee.com – TNCP Property-Wise Verification Report</h1>
            <p><strong>Proclee.com</strong><br>India’s First & Only Complete Property Verification Portal</p>
        </div>
        <div class="hr"></div>
        <div style="padding:30px">
            <h2>Report Information</h2>
            <div style="text-align: left; margin-top: 20px;">
                <p style="margin-bottom: 16px;"><strong>Report Date:</strong> <?= htmlspecialchars($generation_date) ?></p>
                <p style="margin-bottom: 16px;"><strong>Report ID:</strong> <?= htmlspecialchars($report_id) ?></p>
                <p style="margin-bottom: 16px;"><strong>Requested By:</strong> <?= htmlspecialchars($user_name) ?></p>
                <p style="margin-bottom: 16px;"><strong>Report Prepared By:</strong> Proclee.com Verification Desk</p>
            </div>

            <p style="margin-bottom: 16px;"><strong>Customer Property Provided Input:</strong>
                <?php
                $input_line = [];
                if (!empty($customer_input['name'])) {
                    $input_line[] = htmlspecialchars($customer_input['name']);
                }
                if (!empty($customer_input['p_tittle'])) {
                    $input_line[] = htmlspecialchars($customer_input['p_tittle']);
                }
                if (!empty($customer_input['plot_no'])) {
                    $input_line[] = htmlspecialchars($customer_input['plot_no']);
                }
                if (!empty($customer_input['khasra_no'])) {
                    $input_line[] = htmlspecialchars($customer_input['khasra_no']);
                }
                if (!empty($customer_input['colony_name'])) {
                    $input_line[] = htmlspecialchars($customer_input['colony_name']);
                }
                if (!empty($customer_input['area'])) {
                    $input_line[] = htmlspecialchars($customer_input['area']);
                }
                if (!empty($customer_input['tehsil'])) {
                    $input_line[] = htmlspecialchars($customer_input['tehsil']);
                }
                if (!empty($customer_input['address'])) {
                    $input_line[] = htmlspecialchars($customer_input['address']);
                }
                $city = !empty($customer_input['city_name']) ? $customer_input['city_name'] : ($city_name ?? '');
                $state = !empty($customer_input['state_name']) ? $customer_input['state_name'] : ($state_name ?? '');
                $input_line[] = htmlspecialchars($city);
                $input_line[] = htmlspecialchars($state);
                echo implode(' , ', $input_line);
                ?>
            </p>

            <p style="margin-bottom: 16px;"><strong>Procee database Address:</strong> <?= htmlspecialchars($project['address']) ?></p>

            <div class="section-title">TNCP Approved Project Details</div>
            <table>
                <tbody>
                    <tr>
                        <th>Project Name</th>
                        <td><?= htmlspecialchars($project['p_tittle']) ?></td>
                    </tr>
                    <tr>
                        <th>Approval Authority</th>
                        <td>Town & Country Planning (TNCP)</td>
                    </tr>
                    <?php if (!empty($customer_input['plot_no'])): ?>
                    <tr>
                        <th>Specific Plot Verified</th>
                        <td><?= htmlspecialchars($customer_input['plot_no']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <th>Layout Plan (PDF)</th>
                        <td>
                            <?php if (!empty($project['pn_img'])): ?>
                            <a href="https://www.proclee.com/allimgs/legalServices/tncpNotice/<?= htmlspecialchars($project['pn_img']) ?>" target="_blank">View File</a>
                            <?php else: ?>
                            N/A
                            <?php endif; ?>
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="section-title">Authenticity of Data</div>
            <p>This report is based on data sourced from official TNCP records, state RERA databases, urban development authorities, and verified public notices. While every effort is made to ensure the correctness and relevance of the data, Proclee.com advises users to use this report as a third-party due diligence tool and encourages validation through official government portals in case of legal or high-value transactions.</p>

            <div class="section-title" style="margin-top: 20px;">Authorisation</div>
            <p>This document is system-generated by Proclee.com and does not require a manual signature. It is valid for legal, banking, or internal use as a reference tool. For concerns, verification, or additional support, kindly write to <a href="mailto:info@proclee.com">info@proclee.com</a>.</p>

            <div class="section-title">Terms and Conditions</div>
            <p>This report is solely for informational purposes for individual use.<br>
               It does not replace a legal title report or NOC from development authorities.<br>
               No part of this report shall be used for litigation without independent verification.<br>
               All users are encouraged to consult legal/property experts for final transaction decisions.</p>

            <div class="section-title">Privacy & Data Policy</div>
            <p>Proclee.com is committed to protecting your privacy. Your shared data is stored encrypted and not sold or disclosed to third parties. We comply with Indian IT Act, RTI guidelines, and global GDPR norms. You alone can access your reports through secure login.</p>

            <div class="section-title">Additional Notes</div>
            <p>This is not a sale deed, nor does it certify title ownership. It only verifies the TNCP status of the project and the plot’s inclusion. For transactions, legal vetting is recommended. This report is valid as of the generation date only.</p>

            <div class="section-title">Other Recommendations</div>
            <ul>
                <li style="margin-left: 20px;">RERA Property-wise Verification</li>
                <li style="margin-left: 20px;">Public Notices: Mortgage, Possession, POA, Disputes</li>
                <li style="margin-left: 20px;">Civil Court Case Checks</li>
                <li style="margin-left: 20px;">Auction and Government Attachment Verification</li>
                <li style="margin-left: 20px;">For complete Property Verification: <a href="https://proclee.com" target="_blank">https://proclee.com</a></li>
            </ul>

            <div class="section-title">Disclaimer</div>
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