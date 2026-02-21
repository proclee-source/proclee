<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Court Notice Verification Report</title>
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
         .header {
            text-align: center;
            margin-bottom: 30px;
            background-color: #7ED4AD;
            color: black;
            padding: 20px;
        }
        .header-cover {
            text-align: center;
            display: flex;
            z-index: 1;
        }
        .header-cover img {
            position: relative;
            height: 130px;
            top: 30px;
            /* left: 130px; */
            right:250px;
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
            background-color:#7ED4AD;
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
        
        .hr {
            height: 2px;
            background-color: rgb(190, 190, 190);
            margin: 0 auto;
            width: 90%;
        }
        th{
            background-color: #7ED4AD;
            color: black;
        }
        /* .container { padding: 30px; } */
        h1, h2 { text-align: center; margin-bottom: 10px; }
        .section-title { font-weight: bold; margin-top: 30px; font-size: 18px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        /* .footer { margin-top: 40px; font-size: 14px; } */
        .footer { font-size: 14px; margin-top: 40px; padding-top: 20px; border-top: 1px dashed #aaa; text-align: center; }

        .highlight { font-weight: bold; color: #d00; }
        .center { text-align: center; }
        .small { font-size: 12px; color: #555; }
    </style>
</head>
<body>
    <!-- Page 1: Cover Page -->
    <div class="container-cover">
        <div class="header-cover" style="display: flex; flex-direction: column;">
            <div style="display: flex; align-items: left; gap: 20px;">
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
                Property Court Case<br>
                <span>Verification Report</span>
            </h2>
        </div>
       <footer>
            <div class="inline-block" style="text-align:center;">
                <img src="<?= base_url('allimgs/SNG.png'); ?>" style="margin:0 8px;">   
                <img src="<?= base_url('allimgs/iso.png'); ?>" style="margin:0 8px;">
                <img src="<?= base_url('allimgs/SI.png'); ?>" style="margin:0 8px;">
                <img src="<?= base_url('allimgs/ROC.png'); ?>" style="margin:0 8px;">
                <img src="<?= base_url('allimgs/msme.png'); ?>" style="margin:0 8px;">   
                <img src="<?= base_url('allimgs/MI.png'); ?>" style="margin:0 8px;">
            </div>
        </footer>
    </div>
   <div class="container">
        <div class="header">
            <h1>Government Attached Property Verification Report</h1>
            <p><strong>Proclee.com</strong><br>India’s First & Only Complete Property Verification Portal</p>
        </div>
        <div class="hr"></div>
        <div style="padding:20px;">

        <p style="margin-bottom: 16px;"><strong>Date of Report:</strong> <?= htmlspecialchars($generation_date) ?></p>
        <p style="margin-bottom: 16px;"><strong>Report Reference ID:</strong> <?= htmlspecialchars($report_id) ?></p>

        <p style="margin-bottom: 16px;"><strong>Input Provided by Customer :- </strong>
<?php
// Prepare a single line for khasra_no, city_name, state_name
$input_line = [];
if (!empty($customer_input['khasra_no'])) {
    $input_line[] = htmlspecialchars($customer_input['khasra_no']);
}
if (!empty($city_name)) {
    $input_line[] = htmlspecialchars($city_name);
}
if (!empty($state_name)) {
    $input_line[] = htmlspecialchars($state_name);
}
echo !empty($input_line) ? implode(' , ', $input_line) : '-';
?>
</p>


        <div class="section-title">Verified Court Case Details Found in Proclee Database</div>
        <p>(Based on Khasra/Village/City Match)</p>

       <?php
$show_file_column = false;
if (!empty($cases)) {
    foreach ($cases as $case) {
        if (!empty($case['pn_img'])) {
            $show_file_column = true;
            break;
        }
    }
}


   // Define table headers as variables
            $header_case_no = "Case Number / Year";
            $header_court_name = "Court Name";
            $header_petitioner = "Petitioner";
            $header_respondent = "Respondant"; // Keeping original spelling
            $header_property_address = "Property Address";
            $header_case_type = "Case Type";
            // $header_current_status = "Current Status";
            $header_last_updated = "Last Updated";
            $header_file_attached = "File attached";
            ?>

            <?php if (!empty($cases)): ?>
                <?php foreach ($cases as $index => $case): ?>
                    <table>
                        <tbody>
                            <tr>
                                <th><?= htmlspecialchars($header_case_no) ?></th>
                                <td><?= htmlspecialchars($case['case_no']) ?></td>
                            </tr>
                            <tr>
                                <th><?= htmlspecialchars($header_court_name) ?></th>
                                <td><?= htmlspecialchars($case['court_name']) ?></td>
                            </tr>
                            <tr>
                                <th><?= htmlspecialchars($header_petitioner) ?></th>
                                <td><?= htmlspecialchars($case['name']) ?></td>
                            </tr>
                            <tr>
                                <th><?= htmlspecialchars($header_respondent) ?></th>
                                <td><?= htmlspecialchars($case['respondant']) ?></td>
                            </tr>
                             <tr>
                                <th><?= htmlspecialchars($header_property_address) ?></th>
                                <td><?= htmlspecialchars($case['property_address']) ?></td>
                            </tr>
                            <tr>
                                <th><?= htmlspecialchars($header_case_type) ?></th>
                                <td><?= htmlspecialchars($case['case_type'] ?? 'Civil Dispute') ?></td>
                            </tr>
                            <!-- <tr>
                                <th><?= htmlspecialchars($header_current_status) ?></th>
                                <td><?= htmlspecialchars($case['pn_status'] == '2' ? 'Pending Hearing' : 'Active') ?></td>
                            </tr> -->
                            <tr>
                                <th><?= htmlspecialchars($header_last_updated) ?></th>
                                <td><?= htmlspecialchars(!empty($case['updatedattime']) ? $case['updatedattime'] : $case['insertdatetime']) ?></td>
                            </tr>
                            <?php if ($show_file_column): ?>
                                <tr>
                                    <th><?= htmlspecialchars($header_file_attached) ?></th>
                                    <td>
                                        <?php if (!empty($case['pn_img'])): ?>
                                            <a href="https://www.proclee.com/allimgs/legalServices/courtNotice/<?= htmlspecialchars($case['pn_img']) ?>" target="_blank">View file</a>
                                        <?php else: ?>
                                            N/A
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="center">No case records found.</p>
            <?php endif; ?>

        <div class="section-title">Report Summary</div>
        <p>Your submitted property detail matches with Civil Court Case(s) currently under litigation in respective district or high courts. It is strongly advised not to proceed with any transaction involving this property without taking full legal opinion.</p>

        <div class="section-title">Authenticity of Data</div>
        <p>All data in this report has been sourced from publicly accessible judicial databases, district court portals, high court case tracking systems, and related platforms. Proclee.com ensures that all data is retrieved from reliable and official sources, with utmost care in matching property identifiers (Khasra, Village, City).</p>

        <div class="section-title">Authorisation</div>
        <p >This report is system-generated upon customer request and is intended only for informational and indicative purposes. It is not a substitute for a certified legal opinion, and no official legal liability is undertaken by Proclee.com or its partners.</p>

        <div class="section-title">Terms and Conditions</div>
        <p>By accessing or using this report, you agree to the terms of use of Proclee.com. This includes acknowledgement that all information is subject to updates and changes by respective courts, and the portal holds no liability in case of time lag in updates or incorrect submission of property details by the user.</p>

        <div class="section-title">Proclee.com Policy</div>
        <p>Proclee.com is a neutral, AI-assisted data aggregation platform designed to bring property risk transparency for Indian consumers. We do not interfere in any legal process nor offer legal representation. Our objective is to empower buyers and sellers with verified public domain insights.</p>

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