<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Goverment Attached Verification Certificate</title>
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
            background-color: #FFE5CA;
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
        .header {
            text-align: center;
            margin-bottom: 30px;
            background-color: #FFE5CA;
            color: black;
            padding: 20px;
        }
        .header h1 {
            font-size: 24px;
            margin-bottom: 10px;
            text-transform: uppercase;
            color: black;
        }
        .section-title {
            font-weight: bold;
            font-size: 18px;
            margin-top: 30px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            text-align: center;
            margin-bottom: 110px;
        }
        th {
            border: 1px solid #000;
            padding: 10px;
            background-color: #FFE5CA;
            color: black;
            font-weight: bold;
        }
        td {
            border: 1px solid #000;
            padding: 10px;
        }
        .footer {
            font-size: 14px;
            margin-top: 80px;
            padding-top: 20px;
            border-top: 1px dashed #aaa;
            text-align: center;
        }
        ul {
            margin-top: 10px;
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

    <div class="container-cover">
        <div class="header-cover" style="display: flex; flex-direction: column;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>" alt="Proclee Logo">
                <p>India�s First-of-Its-Kind Property <br> Verification Portal</p>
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
                Government Attached Property<br>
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
            <h1>Government Attached Property Verification Report</h1>
            <p><strong>Proclee.com</strong><br>India�s First & Only Complete Property Verification Portal</p>
        </div>
        <div class="hr"></div>
        <div style="padding:20px;">
            <h2>Report Information</h2>
            <div style="text-align: left; margin-top: 20px;">
                <p style="margin-bottom: 16px;"><strong>Report ID:</strong> <?= htmlspecialchars($report_id) ?></p>
                <p style="margin-bottom: 16px;"><strong>Report Date:</strong> <?= htmlspecialchars($generation_date) ?></p>
            </div>

            <p style="margin-bottom: 16px;"><strong>Property Input Provided by Customer:</strong> <?php
                $input_line = [];
                if (!empty($customer_input['plot_no'])) $input_line[] = htmlspecialchars($customer_input['plot_no']);
                if (!empty($customer_input['colony_name'])) $input_line[] = htmlspecialchars($customer_input['colony_name']);
                if (!empty($customer_input['city_name'])) $input_line[] = htmlspecialchars($customer_input['city_name']);
                echo !empty($input_line) ? implode(', ', $input_line) : '-';
            ?></p>
            <p style="margin-bottom: 16px;"><strong>Property Address as per Our Data Bank:</strong> <?= htmlspecialchars($ed['address']) ?></p>

            <p class="section-title">Government Attached Property Record</p>
            <p>The following entries are based on published records by Central and State Government agencies (such as Income Tax, GST, Benami Prohibition, ED, CBI, etc.). These are compiled from gazette notifications, legal notices, enforcement reports, and newspaper publications.</p>

            <table>
                <thead>
                    <tr>
                        <th>Attachment Order Date</th>
                        <th>Department / Authority</th>
                        <th>Order No.</th>
                        <th>Current Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= htmlspecialchars($ed['date']) ?></td>
                        <td><?= htmlspecialchars($ed['department'] ?? 'Enforcement Directorate (ED)') ?></td>
                        <td><?= !empty($ed['pao_no']) ?  htmlspecialchars($ed['pao_no']) : 'N/A' ?></td>
                <td><?= ($ed['pn_status'] == '2') ? 'Inactive' : 'Active' ?></td>
                    </tr>
                </tbody>
            </table>

            <p class="section-title">Data Authenticity Statement</p>
            <p>This report is generated from publicly available sources and cross-referenced with official publications including government websites, gazettes, and judicial records. Proclee.com follows stringent data collation procedures to ensure the accuracy, timeliness, and legitimacy of attached property information. However, users are strongly advised to corroborate with the concerned department before entering into any transaction.</p>

            <p class="section-title">Authorisation Statement</p>
            <p>The data provided here is based on user-supplied inputs and public sources. Proclee.com acts as an independent aggregator and information provider, and this report does not serve as a government certification or legal clearance. The customer acknowledges that Proclee.com is not an investigating or adjudicating body, and all conclusions must be verified by the concerned authority or legal counsel.</p>

            <p class="section-title">Terms and Conditions</p>
            <ul>
                <li>This report is generated solely for informational and due diligence purposes.</li>
                <li>Proclee.com does not hold any liability for updates, legal judgments, or changes made post-report generation.</li>
                <li>This document cannot be used as a substitute for a certified title clearance report or court order.</li>
                <li>Usage of this report signifies agreement to Proclee�s digital content and privacy policy.</li>
            </ul>

            <p class="section-title">Our Policy</p>
            <p>Proclee.com exists to empower property buyers, sellers, bankers, and legal professionals by delivering risk-free decision support using data published in the public domain. Our mission is to bridge the gap between transparency and access to critical real estate information. We do not buy, sell, or represent any real estate transaction.</p>

            <p class="section-title">Disclaimer</p>
            <p>The report has been created based on the details submitted by the user and data available in the Proclee.com database as of the report generation date. This report does not serve as conclusive evidence of title or clearance of property. Users must undertake independent legal due diligence before making property decisions. Proclee.com shall not be held liable for any errors, omissions, or loss incurred.</p>

            <div class="footer">
                <p><strong>Contact Us</strong></p>
                <p>Website: <a href="https://www.proclee.com" target="_blank">www.proclee.com</a></p>
                <p>Email: info@proclee.com | Helpline: +91-7880127123</p>
                <p>For feedback/query on this report: Mention Report ID and contact our support team.</p>
                <p><strong>Proclee.com � India�s Trusted Property Verification Platform</strong></p>
            </div>
        </div>
    </div>
</body>
</html>