<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Verification Report</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
        }
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
        }
        .container-cover {
            height: 1120px;
            width: 100%;
        }
        .header-cover {
            text-align: left;
            display: flex;
            z-index: 1;
        }
        .header-cover img {
            position: relative;
            height: 130px;
            top: 10px;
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
            letter-spacing: 1px;
            width: 100%;
        }
        .main {
            background-color: #095b3e;
            color: white;
            height: 500px;
            padding: 100px 20px;
            text-align: center;
        }
        .main h2 {
            font-size: 50px;
            font-weight: 500;
            position: relative;
            top: 100px;
            color: #fff;
        }
        .main h2 span {
            display: block;
            text-decoration: underline;
        }
        .containerpo {
            max-width: 1500px;
            border-radius: 12px;
            overflow: visible;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            position: relative;
            padding: 0;
        }
        .shape-top,
        .shape-bottom {
            position: absolute;
            width: 110%;
            height: 120px;
            z-index: 0;
        }
        .shape-top {
            left: 0;
        }
        .shape-bottom {
            bottom: -0px;
            margin-top: 10px;
            height: 200px;
            left: 0;
            transform: rotate(180deg);
        }
        .shape-top img,
        .shape-bottom img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .header {
            padding: 30px 20px 10px;
            text-align: left;
            display: flex;
            align-items: center;
            position: relative;
            z-index: 1;
            background: linear-gradient(135deg, rgba(95, 138, 78, 0.1), rgba(255, 255, 255, 0.9));
        }
        .header img {
            height: 130px;
            vertical-align: middle;
            margin-right: 20px;
        }
        .header div {
            font-weight: 700;
            font-size: 18px;
            color: #1F7D53;
        }
        .report-title {
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            color: #5F8A4E;
            margin: 20px 0;
            position: relative;
            z-index: 1;
            left: 90px;
            bottom: 150px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        table {
            width: 90%;
            margin: 0 auto 20px;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 14px;
            position: relative;
            z-index: 1;
            border: 1px solid #ced4da;
        }
        th, td {
            border: 1px solid #ced4da !important;
            padding: 12px;
            text-align: left;
            box-sizing: border-box;
        }
        td[colspan], th[colspan] {
            border: 1px solid #ced4da !important;
        }
        th {
            background: #5D8736;
            color: #fff;
            font-weight: 600;
        }
        .section-title {
            font-weight: 700;
            text-align: center;
            background: rgb(255, 255, 255);
            border-top: 3px solid #5D8736;
            border-bottom: 3px solid #5D8736;
            padding: 10px;
            margin: 30px auto 20px;
            width: 90%;
            position: relative;
            z-index: 1;
            color: #2c3e50;
            text-transform: uppercase;
            font-size: 18px;
        }
        .summary {
            background: #5D8736;
            color: white;
            padding: 20px;
            font-size: 16px;
            line-height: 1;
            margin: 0 auto 30px;
            width: 85%;
            position: relative;
            z-index: 1;
            border-radius: 4px;
        }
        .centersdasa {
            text-align: center;
        }
        .centersdasa h3 {
            color: #0a475f;
            font-size: 22px;
            text-transform: uppercase;
            font-weight: 700;
            margin: 30px 0 25px;
        }
        p {
            font-size: 13px;
            line-height: 1.5;
            margin: 15px auto;
            width: 90%;
            position: relative;
            z-index: 1;
        }
        footer {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 5px;
            padding-top:15px;
            background: rgb(255, 255, 255);
            border-top: 1px solid rgb(255, 255, 255);
        }
        footer img {
            width: 110px;
            filter: grayscale(20%);
            transition: filter 0.3s ease;
        }
        footer img:hover {
            filter: grayscale(0%);
        }
        .inline-block {
            display: inline-block;
            text-align: center;
            gap: 80px;
        }
        .text-center {
            text-align: center !important;
        }
        h4 {
            text-align: center;
            color: #5D8736;
            font-weight: 600;
            margin: 30px 0 20px;
            text-transform: uppercase;
        }
        .center {
            min-height: 1250px;
            position: relative;
            padding: 0 20px;
            overflow: visible;
        }
        .data {
            position: relative;
            margin: 0px 20px 20px 20px;
            color: #000;
        }
        .data h1, .data h2, .data h3, .data h6 {
            color: #5D8736;
        }
        .data table {
            width: 90%;
            border-collapse: separate;
            border-spacing: 0;
            border: 1px solid #999;
        }
        .data th, .data td {
            border: 1px solid #999 !important;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        .data th {
            background-color: #5D8736;
            color: #fff;
        }
        .data .section-title {
            background-color: #5D8736;
            color: #fff;
            padding: 10px;
            font-size: 1.2em;
        }
        .data .highlight {
            color: red;
            position: relative;
            top: 30px;
            font-weight: bold;
        }
        .data .contact-box {
            border: 1px solid #5D8736;
            padding: 15px;
            margin-top: 20px;
        }
        .data .contact-box h3 {
            margin-top: 0;
            margin-left: 35px;
        }
        .header {
            text-align: center;
            margin-top: 70px;
        }
        .right_side {
            text-align: left;
            line-height: 1;
        }
        .right_side p {
            font-size: 15px;
        }
        .left_side {
            text-align: right;
            margin-top: -550px;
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
        .hr {
            height: 2px;
            background-color: rgb(190, 190, 190);
            margin-top: 15px;
            margin-bottom: 15px;
            width: 90%;
        }
    </style>
</head>
<body>
    <div class="watermark-image">
        <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>" alt="Proclee Watermark" style="width: 100%;">
    </div>
    <div class="container-cover">
        <div class="header-cover" style="display: flex; flex-direction: column;">
            <div style="display: flex; align-items: center; gap: 20px;">
                <img src="<?= base_url('/assets/images/logo-proclee.png'); ?>" alt="Proclee Logo">
                <p>India’s First-of-Its-Kind Property <br> Verification Portal</p>
                <p style="font-size:15px;position:absolute;bottom:950px;">Revolutionized property due diligence</p>
            </div>
            <div style="display: flex; justify-content: space-between; width: 100%; max-width: 900px; margin-top: -80px; margin-bottom: 20px; font-size: 14px; color: #1F7D53; font-weight: 600;">
                <span style="margin-left: 60px;">Email: info@proclee.com</span>
                <span style="margin-left: 60px;">Website: www.proclee.com</span>
                <span style="margin-left: 60px;">Helpline: +91 788 012 7123</span>
            </div>
        </div>
        <div class="main">
            <h2>
                Property
                Verification<br>
                <span>Report</span>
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
    <div class="containerpo">
        <div class="shape-top">
            <img src="data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz4KPHN2ZyB3aWR0aD0iMTAwJSIgaGVpZ2h0PSI4MCIgdmlld0JveD0iMCAwIDUwMCA4MCIgcHJlc2VydmVBc3BlY3RSYXRpbz0ibm9uZSIgeG1lbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KICA8cGF0aCBkPSJNMCwwIEMxNTAsODAgMzUwLDAgNTAwLDgwIEw1MDAsMCBMMCwwIFoiIGZpbGw9IiM1RjhBNEUiPjwvcGF0aD4KPC9zdmc+Cg==" alt="Top Wavy Shape">
        </div>
        <div class="center">
            <div class="header">
                <h2 style="color:#5D8736;">PROPERTY VERIFICATION REPORT</h2>
                <p><strong>Proclee.com</strong><br>India’s First & Only Complete Property Verification Portal</p>
                <div class="hr"></div>
                <h2>Report Information</h2>
                <table style="position: relative; border: 1px solid #ced4da;margin-top:30px;">
                    <tr>
                        <th style="border: 1px solid #ced4da !important; width: 220px;">Report Id</th>
                        <td style="border: 1px solid #ced4da !important;"><?= $certidetail->certificate_no ?></td>
                    </tr>
                    <tr>
                        <th style="border: 1px solid #ced4da !important; width: 220px;">Verification Date</th>
                        <td style="border: 1px solid #ced4da !important;"><?= date('d-m-Y', strtotime($certidetail->created_at)) ?></td>
                    </tr>
                    <tr>
                        <th style="border: 1px solid #ced4da !important; width: 220px;">Purpose of Verification</th>
                        <td style="border: 1px solid #ced4da !important;"><?= htmlspecialchars($certidetail->purpose) ?: 'Not Mentioned' ?></td>
                    </tr>
                </table>
                <table style="position: relative; bottom: 0px; border: 1px solid #ced4da;margin-top:30px;">
                    <tr>
                        <th style="border: 1px solid #ced4da !important; width: 220px;">Property Address By Customer</th>
                        <td style="border: 1px solid #ced4da !important;">
                            <?php 
                            $city_name = '';
                            if (!empty($certidetail->city_id)) {
                                $city = $this->Mainmodel->city($certidetail->city_id);
                                $city_name = !empty($city) ? $city->name : '';
                            }
                            $params = [];
                            if (!empty($certidetail->plot_no)) $params[] = $certidetail->plot_no;
                            if (!empty($certidetail->khasra_no)) $params[] = $certidetail->khasra_no;
                            if (!empty($certidetail->colony_name)) $params[] = $certidetail->colony_name;
                            //if (!empty($certidetail->town)) $params[] = $certidetail->town;
                            if (!empty($city_name)) $params[] = $city_name; 
                            if (!empty($certidetail->sel_district)) $params[] = $certidetail->sel_district;
                            echo implode(', ', $params);
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th style="border: 1px solid #ced4da !important; width: 220px;">Database Address:</th>
                        <td style="border: 1px solid #ced4da !important; text-transform: capitalize; font-size: 14px; word-wrap: break-word; word-break: break-word;">
                            <?= $certidetail->sel_address ?>
                        </td>
                    </tr>
                    <tr>
                        <th style="border: 1px solid #ced4da !important; width: 220px;">Verification Conducted</th>
                        <td style="border: 1px solid #ced4da !important;">By Proclee Data Intelligence Engine</td>
                    </tr>
                </table>
                <h4>PROPERTY VERIFICATION SUMMARY</h4>
                <div class="summary" style="background: #5D8736; color: white; padding: 20px; font-size: 20px; line-height: 1.6; margin: 0 auto 30px; width: 85%; font-weight: 200; position: relative; z-index: 1; border-radius: 4px;">
                    As part of Proclee.com’s comprehensive property risk analysis, we have reviewed official public records, legal newspapers, and archived across. Based on this search, here is a category-wise update:
                </div>
            </div>
        </div>
        <div class="data">
            <?php
            // Helper function to check if a dataset has attachments
            $has_attachments = function($data) {
                if (!empty($data)) {
                    foreach ($data as $value) {
                        if (!empty($value->pn_img)) {
                            return true;
                        }
                    }
                }
                return false;
            };

            // Helper function to normalize particular name for comparison
            $normalize_particular = function($particular) {
                $cleaned = strip_tags($particular);
                $parts = preg_split('/\s*(dated|published)\s*/i', $cleaned, 2);
                return strtolower(trim($parts[0]));
            };

            // Helper function to get name for a row
            $get_name = function($data, $type) {
                return !empty($data->name) ? htmlspecialchars($data->name) : 'N/A';
            };

            // Initialize arrays for table rows
            $rows_with_data = [];
            $rows_without_data = [];
            $names = [];
            $sno = 1;

            // Check if plot_no or khasra_no is empty
            $is_plot_no_or_khasra_empty = empty(trim($certidetail->plot_no)) && empty(trim($certidetail->khasra_no));

            // Handle Public Notice dynamically
            if (!empty($notice_report)) {
                foreach ($notice_report as $index => $notice) {
                    $purpose = trim($notice->purpose ?? 'N/A');
                    $publish_date = !empty($notice->publish_date) ? htmlspecialchars($notice->publish_date) : 'N/A';
                    $news_id = !empty($notice->news_id) ? htmlspecialchars($notice->news_id) : 'N/A';
                    $advo_name = !empty($notice->advo_name) ? htmlspecialchars($notice->advo_name) : 'N/A';
                    $advo_cno = !empty($notice->advo_cno) ? htmlspecialchars($notice->advo_cno) : 'N/A';

                    $news_row = $this->Mainmodel->news($news_id);
                    $news_name = !empty($news_row) ? $news_row->name : '';
                    $formatted_publish_date = !empty($publish_date) ? date('d-m-Y', strtotime($publish_date)) : '';

                    if ($purpose == 'Possession Notice') {
                        $particular = "<b>possession notice</b> dated <span style=\"color:#0000ff\">{$formatted_publish_date}</span> published in <span style=\"color:#0000ff\">{$news_name}</span> Newspaper";
                    } elseif ($purpose === 'Sale/Purchase of property') {
                        $particular = "<b>Sale/Purchase of property</b> dated <span style=\"color:#0000ff\">{$formatted_publish_date}</span> published in <span style=\"color:#0000ff\">{$news_name}</span> Newspaper published by Advocate <span style=\"color:#0000ff\">{$advo_name}</span> Mobile no. <span style=\"color:#0000ff\">{$advo_cno}</span>";
                    } else {
                        $particular = "<b>" . ($purpose !== 'N/A' ? htmlspecialchars($purpose) : 'Public Notice') . "</b>";
                        if ($purpose !== 'N/A') {
                            $particular .= " dated <span style=\"color:#0000ff\">{$formatted_publish_date}</span> published in <span style=\"color:#0000ff\">{$news_name}</span> Newspaper published by <span style=\"color:#0000ff\">{$advo_name}</span> Mobile no. <span style=\"color:#0000ff\">{$advo_cno}</span>";
                        }
                    }

                    $name = $get_name($notice, 'notice');
                    if ($name !== 'N/A') {
                        $names[] = $name;
                    }

                    $row = [
                        'sno' => $sno++,
                        'particular' => $particular,
                        'status' => !empty($notice->pn_img) ? "YES" : "NO",
                        'attachment' => function() use ($notice, $index, $notice_report) {
                            $output = '';
                            if (!empty($notice->pn_img)) {
                                $output .= '<a href="' . $notice->path . $notice->pn_img . '" target="_blank">View File' . ($index + 1) . '</a><br>';
                            } else {
                                $sn = 1;
                                foreach ($notice_report as $value) {
                                    if (!empty($value->pn_img)) {
                                        $output .= '<a href="' . $value->path . $value->pn_img . '" target="_blank">View File' . $sn . '</a><br>';
                                        $sn++;
                                    }
                                }
                            }
                            return $output;
                        },
                        'name' => $name
                    ];
                    (!empty($notice->pn_img) || $notice_display_yesno) ? $rows_with_data[] = $row : $rows_without_data[] = $row;
                }
            } else {
                $row = [
                    'sno' => $sno++,
                    'particular' => '<b>Public Notice</b>',
                    'status' => 'NO',
                    'attachment' => function() { return ''; },
                    'name' => 'N/A'
                ];
                $rows_without_data[] = $row;
            }

            // Handle Civil Court Case
            if (!empty($courtcase)) {
                foreach ($courtcase as $index => $case) {
                    $name_court = $get_name($case, 'court');
                    if ($name_court !== 'N/A') {
                        $names[] = $name_court;
                    }
                    $row_civil = [
                        'sno' => $sno++,
                        'particular' => !empty($case->court_name) && !empty($case->case_no)
                            ? '<b>Court Property Notice</b> <span style="color:#0000ff">' . htmlspecialchars($case->court_name) . '</span> & Case No. <span style="color:#0000ff">' . htmlspecialchars($case->case_no) . '</span>'
                            : '<b>Court Property Notice</b>',
                        'status' => "YES",
                        'attachment' => function() use ($case, $index, $courtcase) {
                            $output = '';
                            if (!empty($case->pn_img)) {
                                $output .= '<a href="' . $case->path . $case->pn_img . '" target="_blank">View File' . ($index + 1) . '</a><br>';
                            } else {
                                $sn = 1;
                                foreach ($courtcase as $value) {
                                    if (!empty($value->pn_img)) {
                                        $output .= '<a href="' . $value->path . $value->pn_img . '" target="_blank">View File' . $sn . '</a><br>';
                                        $sn++;
                                    }
                                }
                            }
                            return $output;
                        },
                        'name' => $name_court
                    ];
                    $rows_with_data[] = $row_civil;
                }
            } else {
                $name_court = 'N/A';
                $row_civil = [
                    'sno' => $sno++,
                    'particular' => '<b>Court Property Notice</b>',
                    'status' => "NO",
                    'attachment' => function() { return ''; },
                    'name' => $name_court
                ];
                $rows_without_data[] = $row_civil;
            }

            // Handle Auction Notice
            if (!empty($auctiondata)) {
                foreach ($auctiondata as $index => $auction) {
                    $formatted_date = !empty($auction->date_of_notice) ? date('d-m-Y', strtotime($auction->date_of_notice)) : '';
                    $news_id = !empty($auction->news_id) ? htmlspecialchars($auction->news_id) : 'N/A';
                    $news_row = $this->Mainmodel->news($news_id);
                    $news_name = !empty($news_row) ? $news_row->name : '';
                    $bank_name = !empty($auction->bank_name) ? htmlspecialchars($auction->bank_name) : '';

                    $name_auction = $get_name($auction, 'auction');
                    if ($name_auction !== 'N/A') {
                        $names[] = $name_auction;
                    }

                    $row_auction = [
                        'sno' => $sno++,
                        'particular' => '<b>Auction Notice</b> dated <span style="color:#0000ff">' . $formatted_date . '</span>, Published in <span style="color:#0000ff">' . htmlspecialchars($news_name) . '</span> Newspaper, Bank/FI name <span style="color:#0000ff">' . $bank_name . '</span>',
                        'status' => "YES",
                        'attachment' => function() use ($auction, $index, $auctiondata) {
                            $output = '';
                            if (!empty($auction->pn_img)) {
                                $output .= '<a href="' . $auction->path . $auction->pn_img . '" target="_blank">View File' . ($index + 1) . '</a><br>';
                            } else {
                                $sn = 1;
                                foreach ($auctiondata as $value) {
                                    if (!empty($value->pn_img)) {
                                        $output .= '<a href="' . $value->path . $value->pn_img . '" target="_blank">View File' . $sn . '</a><br>';
                                        $sn++;
                                    }
                                }
                            }
                            return $output;
                        },
                        'name' => $name_auction
                    ];
                    $rows_with_data[] = $row_auction;
                }
            } else {
                $name_auction = 'N/A';
                $row_auction = [
                    'sno' => $sno++,
                    'particular' => '<b>Auction Notice</b>',
                    'status' => "NO",
                    'attachment' => function() { return ''; },
                    'name' => $name_auction
                ];
                $rows_without_data[] = $row_auction;
            }

            // Handle ED/Income Tax
            if (!empty($eddata)) {
                foreach ($eddata as $index => $ed) {
                    $name_ed = $get_name($ed, 'ed');
                    if ($name_ed !== 'N/A') {
                        $names[] = $name_ed;
                    }
                    $row_ed = [
                        'sno' => $sno++,
                        'particular' => '<b>Government Property Announcements</b>',
                        'status' => "YES",
                        'attachment' => function() use ($ed, $index, $eddata) {
                            $output = '';
                            if (!empty($ed->pn_img)) {
                                $output .= '<a href="' . $ed->path . $ed->pn_img . '" target="_blank">View File' . ($index + 1) . '</a><br>';
                            } else {
                                $sn = 1;
                                foreach ($eddata as $value) {
                                    if (!empty($value->pn_img)) {
                                        $output .= '<a href="' . $value->path . $value->pn_img . '" target="_blank">View File' . $sn . '</a><br>';
                                        $sn++;
                                    }
                                }
                            }
                            return $output;
                        },
                        'name' => $name_ed
                    ];
                    $rows_with_data[] = $row_ed;
                }
            } else {
                $name_ed = 'N/A';
                $row_ed = [
                    'sno' => $sno++,
                    'particular' => '<b>Government Property Announcements</b>',
                    'status' => "NO",
                    'attachment' => function() { return ''; },
                    'name' => $name_ed
                ];
                $rows_without_data[] = $row_ed;
            }

            // Handle TNCP (if plot_no or khasra_no is not empty)
            if (!$is_plot_no_or_khasra_empty) {
                if (!empty($tncpdata)) {
                    foreach ($tncpdata as $index => $tncp) {
                        $name_tncp = $get_name($tncp, 'tncp');
                        if ($name_tncp !== 'N/A') {
                            $names[] = $name_tncp;
                        }
                        $row_tncp = [
                            'sno' => $sno++,
                            'particular' => '<b>Property in TNCP Approved Colony/Society</b>',
                            'status' => "YES",
                            'attachment' => function() use ($tncp, $index, $tncpdata) {
                                $output = '';
                                if (!empty($tncp->pn_img)) {
                                    $output .= '<a href="' . $tncp->path . $tncp->pn_img . '" target="_blank">View File' . ($index + 1) . '</a><br>';
                                } else {
                                    $sn = 1;
                                    foreach ($tncpdata as $value) {
                                        if (!empty($value->pn_img)) {
                                            $output .= '<a href="' . $value->path . $value->pn_img . '" target="_blank">View File' . $sn . '</a><br>';
                                            $sn++;
                                        }
                                    }
                                }
                                return $output;
                            },
                            'name' => $name_tncp
                        ];
                        $rows_with_data[] = $row_tncp;
                    }
                } else {
                    $name_tncp = 'N/A';
                    $row_tncp = [
                        'sno' => $sno++,
                        'particular' => '<b>Property in TNCP Approved Colony/Society</b>',
                        'status' => "NO",
                        'attachment' => function() { return ''; },
                        'name' => $name_tncp
                    ];
                    $rows_without_data[] = $row_tncp;
                }

                // Handle RERA
                if (!empty($reradata)) {
                    foreach ($reradata as $index => $rera) {
                        $name_rera = $get_name($rera, 'rera');
                        if ($name_rera !== 'N/A') {
                            $names[] = $name_rera;
                        }
                        $row_rera = [
                            'sno' => $sno++,
                            'particular' => '<b>Property in RERA Approved Colony/Society</b>',
                            'status' => "YES",
                            'attachment' => function() use ($rera, $index, $reradata) {
                                $output = '';
                                if (!empty($rera->pn_img)) {
                                    $output .= '<a href="' . $rera->path . $rera->pn_img . '" target="_blank">View File' . ($index + 1) . '</a><br>';
                                } else {
                                    $sn = 1;
                                    foreach ($reradata as $value) {
                                        if (!empty($value->pn_img)) {
                                            $output .= '<a href="' . $value->path . $value->pn_img . '" target="_blank">View File' . $sn . '</a><br>';
                                            $sn++;
                                        }
                                    }
                                }
                                return $output;
                            },
                            'name' => $name_rera
                        ];
                        $rows_with_data[] = $row_rera;
                    }
                } else {
                    $name_rera = 'N/A';
                    $row_rera = [
                        'sno' => $sno++,
                        'particular' => '<b>Property in RERA Approved Colony/Society</b>',
                        'status' => "NO",
                        'attachment' => function() { return ''; },
                        'name' => $name_rera
                    ];
                    $rows_without_data[] = $row_rera;
                }
            }

            // Define all possible fields for the lower table
            $all_possible_fields = [
                [
                    'particular' => '<b>Property Dispute Notice</b>',
                    'status' => 'NO',
                    'attachment' => function() { return 'This means the property is not under any known public dispute, thereby reducing the risk of legal complications during or after purchase.'; },
                    'name' => 'N/A'
                ],
                [
                    'particular' => '<b>Possession Notice</b>',
                    'status' => 'NO',
                    'attachment' => function() { return 'This enhances the safety of your investment by minimizing the risk of third-party possession claims.'; },
                    'name' => 'N/A'
                ],
                [
                    'particular' => '<b>Court Property Notice</b>',
                    'status' => 'NO',
                    'attachment' => function() { return 'This enhances the legal credibility of the property and reduces risk of ownership or possession disputes.'; },
                    'name' => 'N/A'
                ],
                [
                    'particular' => '<b>Sale/Purchase of property Notice</b>',
                    'status' => 'NO',
                    'attachment' => function() { return 'This adds to the confidence that the property is not under any known third-party claim in the public domain.'; },
                    'name' => 'N/A'
                ],
                [
                    'particular' => '<b>Document Lost and Found Notice</b>',
                    'status' => 'NO',
                    'attachment' => function() { return 'It supports the authenticity and safety of document-based verification for this property.'; },
                    'name' => 'N/A'
                ],
                [
                    'particular' => '<b>Cancellation of Power of Attorney Notice</b>',
                    'status' => 'NO',
                    'attachment' => function() { return 'Our verification confirms that no public notice related to Power of Attorney Welsh: (PoA)—including its issuance, cancellation, or misuse—has been found for the subject property. This suggests that no PoA involving this property has been publicly declared in a way that might affect ownership rights or raise questions about third-party authority.'; },
                    'name' => 'N/A'
                ],
                [
                    'particular' => '<b>Auction Notices</b>',
                    'status' => 'NO',
                    'attachment' => function() { return 'This means the property is not under any recovery process or financial status that would lead to auction or forced sale, thereby offering greater confidence in its financial and legal standing.'; },
                    'name' => 'N/A'
                ],
                [
                    'particular' => '<b>Government Property Announcements Notice</b>',
                    'status' => 'NO',
                    'attachment' => function() { return 'This indicates the property is not under investigation, seizure, or requisition by any government or regulatory body, offering a higher level of legal and financial security for prospective buyers or lenders.'; },
                    'name' => 'N/A'
                ],
                [
                    'particular' => '<b>Property in RERA Approved Colony/Society Notice</b>',
                    'status' => 'NO',
                    'attachment' => function() { return 'No property-specific record was found in the RERA database for the subject property. This may be due to the fact that the property or its parent project was likely developed before the implementation of the RERA Act in May 2016, when registration under RERA was not mandatory. Absence of RERA data in public sources does not confirm non-compliance—it may reflect the timeline and nature of development.'; },
                    'name' => 'N/A'
                ],
                [
                    'particular' => '<b>Property in TNCP Approved Colony/Society Notice</b>',
                    'status' => 'NO',
                    'attachment' => function() { return 'As per our data archive and public domain sources, no specific property-wise TNCP layout approval or sanction record was found.'; },
                    'name' => 'N/A'
                ]
            ];

            // Filter out fields that are already in rows_with_data
            /*$particulars_with_data = array_map(function($row) use ($normalize_particular) {
                return $normalize_particular($row['particular']);
            }, $rows_with_data);

            $new_rows = [];
            $sno_new = 1;
            foreach ($all_possible_fields as $field) {
                $normalized_field = $normalize_particular($field['particular']);
                if (!in_array($normalized_field, $particulars_with_data)) {
                    $new_rows[] = [
                        'sno' => $sno_new++,
                        'particular' => $field['particular'],
                        'status' => $field['status'],
                        'attachment' => $field['attachment'],
                        'name' => $field['name']
                    ];
                }
            }*/

$new_rows = [];
$sno_new = 1;

foreach ($all_possible_fields as $field) {
    $new_rows[] = [
        'sno' => $sno_new++,
        'particular' => $field['particular'],
        'status' => 'NO',
        'attachment' => $field['attachment'],
        'name' => 'N/A'
    ];
}


            // Determine if Name column should be shown (only if more than one unique name)
            $unique_names = array_unique(array_filter($names, function($name) {
                return $name !== 'N/A';
            }));
            $show_name_column = count($unique_names) > 1;

            // Sort rows by S.NO.
            usort($rows_with_data, function($a, $b) {
                return $a['sno'] - $b['sno'];
            });
            usort($new_rows, function($a, $b) {
                return $a['sno'] - $b['sno'];
            });
            ?>

            <h6 style="color: #5D8736; text-align: center;">The following records have been found in our data bank related to the Property:</h6>
            <!-- Upper Table: Rows with Data -->
            <table role="presentation" border="1" cellpadding="5" cellspacing="0" width="100%">
                <tr style="background-color: #5D8736;">
                    <th class="text-center" style="width: 3%; background-color: #5D8736; color: white;">S.NO.</th>
                    <th class="text-center" style="width: <?php echo $show_name_column ? '41%' : '61%'; ?>; background-color: #5D8736; color: white;">Particular</th>
                    <th class="text-center" style="width: 16%; background-color: #5D8736; color: white;">Status (YES/NO)</th>
                    <?php if ($show_name_column): ?>
                        <th class="text-center" style="width: 20%; background-color: #5D8736; color: white;">Name</th>
                    <?php endif; ?>
                    <th class="text-center" style="width: 20%; background-color: #5D8736; color: white;">Attachment (if Yes) in PDF</th>
                </tr>
                <?php $i = 1; foreach ($rows_with_data as $row): ?>
                <tr>
                    <td class="text-center"><?= $i++; ?></td>
                    <td><?= $row['particular']; ?></td>
                    <td style="text-align: center;"><?= $row['status']; ?></td>
                    <?php if ($show_name_column): ?>
                        <td style="text-align: center;"><?= $row['name']; ?></td>
                    <?php endif; ?>
                    <td style="text-align: justify;"><?= $row['attachment'](); ?></td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($rows_with_data)): ?>
                <tr>
                    <td colspan="<?php echo $show_name_column ? '5' : '4'; ?>" style="color: #5D8736; text-align: center;">*No relevant public domain data was found in the available records as of the verification date.*</td>
                </tr>
                <?php endif; ?>
            </table>

            <!-- Lower Table: Rows without Data -->
            <?php if (!empty($new_rows)): ?>
            <h6 style="color: #5D8736; text-align: center; position: relative;">No Adverse Records Found — The Following Fields Appear Clear as per Verified Data.</h6>
            <table style="position: relative;" role="presentation" border="1" cellpadding="5" cellspacing="0" width="100%">
                <tr style="background-color: #5D8736;">
                    <th class="text-center" style="width: 3%; background-color: #5D8736; color: white;">S.NO.</th>
                    <th class="text-center" style="width: <?php echo $show_name_column ? '20%' : '20%'; ?>; background-color: #5D8736; color: white;">Particular</th>
                    <th class="text-center" style="width: 15%; background-color: #5D8736; color: white;">Status (YES/NO)</th>
                    <?php if ($show_name_column): ?>
                        <th class="text-center" style="width: 20%; background-color: #5D8736; color: white;">Name</th>
                    <?php endif; ?>
                    <th class="text-center" style="width: <?php echo $show_name_column ? '42%' : '62%'; ?>; background-color: #5D8736; color: white;">Description</th>
                </tr>
                <?php foreach ($new_rows as $row): ?>
                <tr>
                    <td class="text-center"><?= $row['sno']; ?></td>
                    <td><?= $row['particular']; ?></td>
                    <td style="text-align: center;"><?= $row['status']; ?></td>
                    <?php if ($show_name_column): ?>
                        <td style="text-align: center;"><?= $row['name']; ?></td>
                    <?php endif; ?>
                    <td style="text-align: justify;"><?= $row['attachment'](); ?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            <?php endif; ?>

            <div class="section-title" style="position: relative; top: 40px;">Data Authenticity</div>
            <p style="position: relative; top: 40px;">All results presented in this report are derived from a structured analysis of public domain records scanned from all e-newspapers published in M.P. legal bulletins, court listings, and official government sources. Proclee’s AI-powered system ensures time-stamped verification of every data point for unmatched accuracy.</p>

            <div class="section-title" style="position: relative; top: 40px;">Authorisation</div>
            <p style="position: relative; top: 40px;">This document is issued by Proclee.com, a digital verification platform specialized in public domain data/notice intelligence. While not a government-issued ownership certificate, it serves as an independent validation tool to reduce legal and financial risks in real estate transactions.</p>

            <div class="section-title" style="position: relative; top: 40px;">Terms & Conditions</div>
            <p style="position: relative; top: 40px;">The contents of this report reflect available public data at the time of search. It does not verify Title, Internal builder records, Private encumbrances, or unofficial agreements. Buyers and institutions should always seek additional legal advice for conclusive title verification.</p>

            <div class="section-title" style="position: relative; top: 40px;">Disclaimer</div>
            <p style="position: relative; top: 40px;">Proclee.com presents this verification report based on data obtained from reliable public domains. The information and PDFs are shared as published, without modification. While we aim for accuracy, we do not guarantee legal validity or take responsibility for third-party data. For legal assurance, users are advised to seek expert legal counsel.</p>

            <div class="section-title" style="position: relative; margin-top: 120px; top:20px;">Our Policy</div>
            <p style="position: relative; top: 40px;">At Proclee.com, we are committed to delivering risk-free verification insights to individuals, legal advisors, financial institutions, and banks. We do not modify public records, and all attached documents are published in original format with metadata proof. Our platform ensures trust, transparency, and faster decision-making for every property deal.</p>

            <div class="section-title" style="position: relative; top: 40px;">Support :: Need Help? We’re Just a Call Away.</div>
            <p style="position: relative; top: 40px;">At Proclee.com, we understand that buying a property is not just a transaction — it’s a dream, a future, and a lifelong investment.</p>
            <p style="position: relative; top: 40px;">That’s why we treat every verification with the care it deserves — just like we would for our own family.</p>
            <p style="position: relative; top: 40px;">When you reach out to us, you don’t just get support — <strong>you get someone who truly wants to protect your peace of mind.</strong></p>
            <p style="position: relative; top: 40px;">Call us. Message us. Trust us.<br>
            Because at Proclee, <strong>we’re not just verifying properties — we’re securing dreams.</strong></p>
            <p style="position: relative; top: 40px; font-size:16px">Email: <a href="mailto:info@proclee.com">info@proclee.com</a><br>
            Helpline: +91 788 012 7123<br>
            Website: <a href="https://www.proclee.com">www.proclee.com</a></p>
        </div>
    </div>
</body>
</html>