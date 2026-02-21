<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Verification Certificate - Proclee.com</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Playfair+Display:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        @media print {
            body::before {
                content: "Proclee.com";
                position: fixed;
                top: 35%;
                left: 0;
                width: 100%;
                text-align: center;
                font-size: 70px;
                color: rgba(0, 0, 0, 0.1);
                transform: rotate(-30deg);
                z-index: -1;
                white-space: nowrap;
            }
            @page {
                size: A4;
                margin: 0;
            }
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #333;
            /* background: rgb(255, 255, 255); */
        }

        /* Cover Page Styles */
        .container-cover {
            /* height: 1123px; A4 height at 96dpi */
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
            color: #1F7D53;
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
            color: #1F7D53;
            font-weight: 600;
            padding: 0 30px;
        }

        .main {
            background-color: #095b3e;
            color: white;
            height: 500px;
            padding: 100px 20px;
            text-align: center;
            font-family: 'Playfair Display', serif;
        }

        .main h2 {
            font-size: 50px;
            font-weight: 500;
            position: relative;
            top: 150px;
            color: #fff;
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

        /* Second Page Styles */
        .containerpo {
            /* height: 1123px; */
            max-width: 100%;
            padding: 0 30px;
            page-break-after: always;
        }

        .center {
            position: relative;
            top:150px;
        }

        .header {
            padding: 20px 0;
            text-align: left;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, rgba(95, 138, 78, 0.1), rgba(255, 255, 255, 0.9));
        }

        .header img {
            height: 100px;
            vertical-align: middle;
            margin-right: 20px;
        }

        .report-title {
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            color: #5F8A4E;
            margin: 10px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        table {
            width: 90%;
            margin: 0 auto 10px;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            border: 1px solid #ced4da;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #5F8A4E;
            color: #fff;
            font-weight: 600;
        }

        .section-title {
            font-weight: 700;
            text-align: center;
            background: #fff;
            border-top: 3px solid #5F8A4E;
            border-bottom: 3px solid #5F8A4E;
            padding: 10px;
            margin: 10px auto;
            width: 90%;
            color: #2c3e50;
            text-transform: uppercase;
            font-size: 18px;
        }

        .highlight-box {
            background: linear-gradient(90deg, #5F8A4E, #6a994e);
            color: white;
            text-align: center;
            font-weight: 700;
            padding: 12px;
            width: 90%;
            margin: 10px auto;
            border-radius: 8px;
            font-size: 16px;
            text-transform: uppercase;
        }

        .summary {
            background: #3E7B27;
            color: white;
            padding: 20px;
            font-size: 16px;
            line-height: 1.6;
            margin: 0 auto 10px;
            width: 80%;
            border-radius: 4px;
        }

        /* Main Content Styles */
        .container-content {
            max-width: 100%;
            padding: 0 30px;
            /* page-break-after: always; */
        }

        header, footer {
            text-align: center;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            color: #095b3e;
            margin: 10px 0;
        }

        h2 {
            font-family: 'Inter', sans-serif;
            font-size: 22px;
            color: #095b3e;
            margin: 10px 0;
            padding-bottom: 5px;
        }

        h3 {
            font-size: 18px;
            color: #2c3e50;
            margin: 10px 0;
        }

        section {
            margin: 0;
        }

        p {
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 5px;
        }

        ul {
            list-style-type: disc;
            margin-left: 20px;
            font-size: 14px;
            line-height: 1.6;
            margin-top: 5px;
            margin-bottom: 5px;
        }

        ul li {
            margin-bottom: 5px;
        }

        .tick {
            color: #28a745;
            font-weight: bold;
            font-size: 16px;
        }

        .contact {
            background-color: #f1f8e9;
            padding: 10px;
            border: 1px solid #c5e1a5;
            border-radius: 8px;
            margin: 0;
        }

        .contact p {
            margin-bottom: 5px;
        }

        .important {
            color: #d32f2f;
            font-weight: bold;
            font-size: 15px;
        }

        .contact-info a {
            color: #5F8A4E;
            text-decoration: none;
            font-weight: 600;
        }

        .contact-info a:hover {
            text-decoration: underline;
        }

        /* Page 4 and 5 Styles */
        .page-4, .page-5 {
            /* height: 1123px; */
            page-break-after: always;
        }

        .page-5 {
            page-break-after: avoid;
        }
    </style>
</head>
<body>
    <!-- Page 1: Cover Page -->
    <div class="container-cover">
        <div class="header-cover" style="display: flex; flex-direction: column;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>" alt="Proclee Logo">
                <p>India’s First-of-Its-Kind Property <br> Verification Portal</p>
                <p style="font-size:15px;position:absolute;bottom:950px;">Revolutionaized property due diligence</p>
            </div>
            <div style="display: flex; justify-content: space-between; width: 100%; max-width: 900px; margin-top: -80px; margin-bottom: 20px; font-size: 14px; color: #1F7D53; font-weight: 600;">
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
            <div class="inline-block">
                <img src="<?= base_url('allimgs/SNG.png'); ?>">   
                <img src="<?= base_url('allimgs/iso.png'); ?>">
                <img src="<?= base_url('allimgs/SI.png'); ?>">
                <img src="<?= base_url('allimgs/ROC.png'); ?>">
                <img src="<?= base_url('allimgs/msme.png'); ?>">   
                <img src="<?= base_url('allimgs/MI.png'); ?>">
            </div>
        </footer>
    </div>

    <!-- Page 2: Property Details and Summary -->
    <div class="containerpo">
        <div class="center">
            <div class="header">
                <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>" alt="Proclee Logo">
            </div>
            <div class="report-title">PROPERTY COURT CASE VERIFICATION REPORT</div>
            <table>
                <tr>
                    <th>Report Id</th>
                    <td><?= $certidetail->certificate_no ?></td>
                </tr>
                <tr>
                    <th>Verification Date</th>
                    <td><?= date('d-m-Y', strtotime($certidetail->created_at)) ?></td>
                </tr>
                 <tr>
                    <th>Purpose of Verification</th>
                    <td><?= htmlspecialchars($certidetail->purpose) ?: 'N/A' ?></td>
                </tr>
            </table>
            <div class="section-title">Property Details Provided by Customer</div>
            <table>
                <tr>
                    <th>Property Address</th>
                    <td>
                        <?php 
                        $plot_no = !empty($certidetail->sel_plot_no) ? $certidetail->sel_plot_no : '';
                        $khasra_no = !empty($certidetail->sel_khasra_no) ? $certidetail->sel_khasra_no : '';
                        $colony_name = !empty($certidetail->sel_colony_name) ? $certidetail->sel_colony_name : '';
                        $town = !empty($certidetail->sel_town) ? $certidetail->sel_town : '';
                        $tehsil = !empty($certidetail->sel_tehsil) ? $certidetail->sel_tehsil : '';
                        $city = !empty($certidetail->city) ? $certidetail->city : '';
                        $state_id = !empty($certidetail->state_id) ? $certidetail->state_id : '';
                        $district = !empty($certidetail->sel_district) ? $certidetail->sel_district : 'N/A';

                        $city = $city;
                        $state = $state_id;

                        $address_parts = [];
                        if (!empty($plot_no) && !empty($khasra_no)) {
                            $address_parts[] = "$plot_no, $khasra_no";
                        } elseif (!empty($plot_no)) {
                            $address_parts[] = $plot_no;
                        } elseif (!empty($khasra_no)) {
                            $address_parts[] = $khasra_no;
                        } else {
                            $address_parts[] = 'N/A';
                        }

                        if (!empty($colony_name) && !empty($town)) {
                            $address_parts[] = "$colony_name, $town";
                        } elseif (!empty($colony_name)) {
                            $address_parts[] = $colony_name;
                        } elseif (!empty($town)) {
                            $address_parts[] = $town;
                        } else {
                            $address_parts[] = 'N/A';
                        }

                        $address_parts[] = $tehsil;
                        $address_parts[] = $district;

                        if (!empty($city)) {
                            $address_parts[] = $city;
                        }
                        if (!empty($state)) {
                            $address_parts[] = $state;
                        }

                        $full_address = implode(', ', $address_parts);
                        $address_length = strlen($full_address);
                        $address_part5 = '';
                        if ($address_length > 80) {
                            $address_part1 = substr($full_address, 0, 80);
                            $address_part2 = substr($full_address, 80, 80);
                            $address_part3 = substr($full_address, 160, 80);
                            $address_part4 = substr($full_address, 240, 80);
                            if ($address_length > 320) {
                                $address_part5 = substr($full_address, 320, 80) . '...';
                            }
                            echo $address_part1 . '<br>' . $address_part2 . '<br>' . $address_part3 . '<br>' . $address_part4 . '<br>' . $address_part5;
                        } else {
                            echo $full_address;
                        }
                        ?>
                    </td>
                </tr>
                <tr>
                    <th>Verification Conducted</th>
                    <td>By Proclee Data Intelligence Engine</td>
                </tr>
            </table>
            <div class="highlight-box">Property Risk Verification Summary</div>
            <h2 style="margin-left: 60px;">Property Risk Summary</h2>
            <div class="summary">
                As part of Proclee.com’s comprehensive property risk analysis, we have reviewed official public records, legal newspapers, and archived across. Based on this search, here is a category-wise update:
            </div>
        </div>
    </div>

    <!-- Page 3: Risk Analysis -->
    <div class="container-content page-4">
        <header>
            <h1>Property Verification Report</h1>
            <h3>Proclee.com – Smart Public Notice & Legal Risk Checker</h3>
        </header>
        <section>
            <h3>1. Public Notices (Published in Newspapers & Legal Columns)</h3>
            <p>We found no notices under the following categories related to the subject property:</p>
            <ul>
                <li>A. Public Dispute Notices</li>
                <li>B. Mortgage or Loan Security Notices</li>
                <li>C. Possession or Eviction Notices</li>
                <li>D. Court or Legal Stay Notices</li>
                <li>E. Sale/Purchase or Transfer Declaration</li>
                <li>F. Lost/Found Document Announcements</li>
            </ul>
            <p>As per our data bank, no such public notices were found. This indicates that the property has not been involved in any disputed or reported transaction through public declarations.</p>

            <h3>2. Auction Notices</h3>
            <p>No auction notices were published by banks, NBFCs, or government bodies regarding this property.</p>
            <p>This implies no repossession action or loan recovery is currently pending on the property.</p>

            <h3>3. Property-Related Court Cases</h3>
            <p>Our search in public legal databases and court listings revealed no civil litigation pending for the subject property.</p>
            <p>This reduces the legal risk associated with ownership or possession disputes.</p>

            <h3>4. Government Attachments (ED, IT & GST)</h3>
            <p>There is no record of the property being attached or seized by any government department under PMLA, SARFAESI, and GST Act./Rule.</p>
            <p>This indicates that the property is not under investigation or regulatory hold.</p>

            <h3>5. RERA Compliance Status</h3>
            <p>The property was developed and under use before the RERA Act, 2016, and hence may not be registered on the RERA portal.</p>
            <p>Older properties (pre-RERA) are exempted but should be verified structurally and contractually. No violation detected in this case.</p>
        </section>
    </div>

    <!-- Page 4: Summary and Authenticity -->
    <div class="container-content page-4" style="position: relative;top:50px;">
        <section>
            <h2>Summary Conclusion</h2>
            <p class="tick">✅ As per our 6+ year data archive and verification process, none of the above risk parameters have been flagged for this property.</p>
            <p>This suggests that the property appears legally safer for purchase or investment based on publicly available data sources as of the verification date.</p>
        </section>
        <section>
            <h2>Authenticity of Data</h2>
            <ul>
                <li>Almost all newspapers across Madhya Pradesh</li>
                <li>Court portals, public auctions, and financial seizure records</li>
                <li>Verified public databases, and gazette notifications</li>
            </ul>
            <p>Our system scans and indexes millions of notices and formats, using advanced filters and AI-powered recognition.</p>
        </section>
        <section>
            <h2>Authorisation</h2>
            <p>This report is generated by Proclee.com, an independent property risk intelligence platform.</p>
            <p>While not a government certificate, it provides a high-reliability third-party verification using real-time public records and historical archives.</p>
            <p><strong class="important">For legal decisions, a registered legal advisor should be consulted.</strong></p>
        </section>
        <section>
            <h2>Terms & Conditions</h2>
            <ul>
                <li>Verification is based only on public domain records and does not include private transactions or hidden encumbrances.</li>
                <li>The absence of data does not equate to title clearance; it indicates no publicly known risk at the time of search.</li>
                <li>Proclee.com does not assume responsibility for the completeness of unpublished data or legal outcomes post-purchase.</li>
            </ul>
        </section>
    </div>

    <!-- Page 5: Policy and Contact -->
    <div class="container-content page-5" style="position: relative;top:50px;">
        <section>
            <h2>Proclee.com Policy</h2>
            <p>At Proclee.com, we are committed to property transparency, fraud prevention, and buyer safety.</p>
            <p>We scan hard-to-read small print notices and public litigation records to uncover hidden risks missed in normal title searches.</p>
            <p>We do not manipulate or alter data; all attached documents are shared as originally published with timestamps and source metadata.</p>
        </section>
        <footer class="contact">
            <h2>Support – Need Help? We’re Just a Call Away.</h2>
            <p>At Proclee.com, we understand that buying a property is not just a transaction — it’s a dream, a future, and a lifelong investment.</p>
            <p>That’s why we treat every verification with the care it deserves — just like we would for our own family.</p>
            <p>When you reach out to us, you don’t just get support — you get someone who truly wants to protect your peace of mind.</p>
            <p><strong>Call us. Message us. Trust us.</strong></p>
            <p><strong>Because at Proclee, we’re not just verifying properties — we’re securing dreams.</strong></p>
            <p><strong>Website:</strong> <a href="https://www.proclee.com">www.proclee.com</a></p>
            <p><strong>Email:</strong> <a href="mailto:info@proclee.com">info@proclee.com</a></p>
            <p><strong>Helpline:</strong> +91 788 012 7123</p>
        </footer>
        <footer>
            <div class="inline-block">
                <img src="<?= base_url('allimgs/SNG.png'); ?>">   
                <img src="<?= base_url('allimgs/iso.png'); ?>">
                <img src="<?= base_url('allimgs/SI.png'); ?>">
                <img src="<?= base_url('allimgs/ROC.png'); ?>">
                <img src="<?= base_url('allimgs/msme.png'); ?>">   
                <img src="<?= base_url('allimgs/MI.png'); ?>">
            </div>
        </footer>
    </div>
</body>
</html>