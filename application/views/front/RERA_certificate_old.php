<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rera Approved Verification Certificate</title>
    <style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Inter', sans-serif;
        color: #333;
        position: relative;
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

    .container-cover {
        background-color: #fdfdfd;
        page-break-after: always;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        z-index: 1;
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
        background-color: #D9ABAB;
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

    .certificate {
        position: relative;
        z-index: 1;
    }

    .header {
        text-align: center;
        margin-bottom: 30px;
        background-color: #D9ABAB;
        color: black;
    }

    .header h1 {
        font-size: 24px;
        margin-bottom: 10px;
        text-transform: uppercase;
    }

    .section-title {
        font-weight: bold;
        font-size: 18px;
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
        background-color: #D9ABAB;
        color: black;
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

    .project-address {
        max-width: 200px;
        word-wrap: break-word;
        white-space: normal;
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
                RERA Approved<br>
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
            <h1>RERA Property-Wise Verification Report</h1>
            <p><strong>Proclee.com</strong><br>India’s First & Only Complete Property Verification Portal</p>
        </div>
        <div class="hr"></div>
        <div style="padding:20px;">
            <h2>Report Information</h2>
            <div style="text-align: left; margin-top: 20px;">
                <p style="margin-bottom: 16px;"><strong>Report ID:</strong> <?= htmlspecialchars($report_id) ?></p>
                <p style="margin-bottom: 16px;"><strong>Date of Generation:</strong> <?= htmlspecialchars($generation_date) ?></p>
                <p style="margin-bottom: 16px;"><strong>Verification Type:</strong> RERA Project & Unit Matching Report</p>
            </div>

            <p style="margin-bottom: 16px;"><strong>Customer Input Data:</strong>
                <?php
                $input_line = [];
                if (!empty($customer_input['name'])) $input_line[] = htmlspecialchars($customer_input['name']);
                if (!empty($customer_input['plot_no'])) $input_line[] = htmlspecialchars($customer_input['plot_no']);
                if (!empty($customer_input['colony_name'])) $input_line[] = htmlspecialchars($customer_input['colony_name']);
                if (!empty($customer_input['city_name'])) $input_line[] = htmlspecialchars($customer_input['city_name']);
                echo !empty($input_line) ? implode(', ', $input_line) : '-';
                ?>
            </p>

            <!-- <p style="margin-bottom: 16px;"><strong>Address as per Proclee Database:</strong> <?= htmlspecialchars($project['address']) ?></p> -->

            <div class="section-title">RERA Approved Project Details</div>
            <table>
                <tbody>
                    <tr>
                        <th>Project Name</th>
                        <td><?= htmlspecialchars($project['name']) ?></td>
                    </tr>
                    <tr>
                        <th>Project Address</th>
                        <td class="project-address"><?= htmlspecialchars($project['address']) ?></td>
                    </tr>
                    <tr>
                        <th>RERA Registration No.</th>
                        <td><?= htmlspecialchars($project['rera_regno']) ?></td>
                    </tr>
                    <?php if (!empty($customer_input['plot_no'])): ?>
                    <tr>
                        <th>Unit Matched/Approved</th>
                        <td><?= htmlspecialchars($customer_input['plot_no']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <th>RERA Certificate (PDF)</th>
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

            <div class="section-title">Property Unit Match Confirmation</div>
            <p>Your property (<?= htmlspecialchars($customer_input['plot_no'] ?? 'Unit') ?>) is listed under the approved layout plan...</p>

            <div class="section-title">Authenticity of Data</div>
            <p>All details in this report have been extracted from official RERA records...</p>

            <div class="section-title">Authorisation</div>
            <p>This report is auto-generated by Proclee.com...</p>

            <div class="section-title">Terms & Conditions</div>
            <ul>
                <li style="margin-left:20px;">This report only verifies the RERA registration and unit mapping.</li>
                <li style="margin-left:20px;">It does not confirm ownership or encumbrance status.</li>
                <li style="margin-left:20px;">Proclee.com is not liable for decisions made solely on this report.</li>
                <li style="margin-left:20px;">Seek legal advice for complete due diligence.</li>
            </ul>

            <div class="section-title">Our Policy</div>
            <p>Proclee.com brings clarity and trust to property transactions...</p>

            <div class="section-title">Disclaimer</div>
            <p>Based on the user's input and available data as of the generation date...</p>

            <div class="section-title">Advisory to Users</div>
            <p>If you still have doubts, request a Comprehensive Verification Report covering:</p>
            <ul>
                <li style="margin-left:20px;">Court Cases</li>
                <li style="margin-left:20px;">Bank Auctions</li>
                <li style="margin-left:20px;">POA Misuse Notices</li>
                <li style="margin-left:20px;">Mortgage Notices</li>
                <li style="margin-left:20px;">Possession Notices</li>
                <li style="margin-left:20px;">Govt Attachments</li>
            </ul>

            <p>Visit <a href="https://www.proclee.com" target="_blank">www.proclee.com</a> for details.</p>

            <div class="footer">
                <p><strong>Contact Us</strong></p>
                <p>Website: <a href="https://www.proclee.com" target="_blank">www.proclee.com</a></p>
                <p>Email: info@proclee.com | Helpline: +91-7880127123</p>
                <p><strong>Proclee.com – India’s Trusted Property Verification Platform</strong></p>
            </div>
        </div>
    </div>
</body>
</html>