<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Auction Notice Verification Certificate</title>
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
            background-color: #FFA62F;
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
            background-color: #FFA62F;
            color: black;
            padding: 20px;
        }
        .header h1 { 
            font-size: 24px; 
            margin-bottom: 10px; 
            text-transform: uppercase; 
            color: black;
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
            background-color: #FFA62F;
            color: black;
            font-weight: bold;
            text-align: left;
        }
        td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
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
                AUCTION NOTICE<br>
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
            <h1>Proclee.com – Auction Notice Verification Report</h1>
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

            <p style="margin-bottom: 16px;"><strong>Customer Property Provided Input:</strong>
                <?php
                    $input_line = [];
                    if (!empty($customer_input['borrower_name'])) $input_line[] = htmlspecialchars($customer_input['borrower_name']);
                    if (!empty($customer_input['plot_no'])) $input_line[] = htmlspecialchars($customer_input['plot_no']);
                    if (!empty($customer_input['khasra_no'])) $input_line[] = htmlspecialchars($customer_input['khasra_no']);
                    if (!empty($customer_input['colony_name'])) $input_line[] = htmlspecialchars($customer_input['colony_name']);
                    if (!empty($customer_input['tehsil'])) $input_line[] = htmlspecialchars($customer_input['tehsil']);
                    if (!empty($customer_input['town'])) $input_line[] = htmlspecialchars($customer_input['town']);
                    if (!empty($customer_input['address'])) $input_line[] = htmlspecialchars($customer_input['address']);
                    $input_line[] = htmlspecialchars($city_name);
                    $input_line[] = htmlspecialchars($state_name);
                    echo implode(' , ', $input_line);
                ?>
            </p>

            <p class="section-title">Auction Notice Details</p>
            <?php $has_full_img = !empty($auction['full_img']); ?>

            <table>
                <tbody>
                    <tr>
                        <th>Auction Date</th>
                        <td><?= htmlspecialchars($auction['date_of_notice']) ?></td>
                    </tr>
                    <tr>
                        <th>Property Address</th>
                        <td><?= htmlspecialchars($auction['address']) ?></td>
                    </tr>
                    <tr>
                        <th>Bank/FI Name</th>
                        <td><?= htmlspecialchars($auction['bank_name']) ?></td>
                    </tr>
                    <tr>
                        <th>Reserved Price</th>
                        <td><?= htmlspecialchars($auction['reserved_auction_amt']) ?></td>
                    </tr>
                    <tr>
                        <th>Type of Possession</th>
                        <td><?= htmlspecialchars($auction['bank_possession']) ?></td>
                    </tr>
                    <tr>
                        <th>Auction Notice</th>
                        <td>
                            <?php if (!empty($auction['pn_img'])): ?>
                                <a href="https://www.proclee.com/allimgs/legalServices/auctionNotice/<?= htmlspecialchars($auction['pn_img']) ?>" target="_blank">View File</a>
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php if ($has_full_img): ?>
                        <tr>
                            <th>View Full Image</th>
                            <td>
                                <a href="https://www.proclee.com/allimgs/legalServices/auctionNotice/fullimg_auction/<?= htmlspecialchars($auction['full_img']) ?>" target="_blank">View Full Image</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <p class="section-title">Authenticity of Data</p>
            <p>Proclee.com gathers data strictly from authentic public sources, such as financial institutions' official websites, national newspapers, auction publications, and courts. The information is manually curated, time-stamped, and cross-referenced to ensure high accuracy. However, we do not edit or alter the original published content and are not responsible for typographical or institutional errors in source documents.</p>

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
            <p>This is not a sale deed, nor does it certify title ownership. It only verifies the auction status of the property. For transactions, legal vetting is recommended. This report is valid as of the generation date only.</p>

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