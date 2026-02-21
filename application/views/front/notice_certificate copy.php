<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notice Certificate</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            color: #333;
        }
        .certificate-container {
            border: 2px solid #0984e3;
            padding: 20px;
            border-radius: 10px;
            max-width: 700px;
            margin: 0 auto;
            background-color: #f9f9f9;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #0984e3;
            font-size: 24px;
            margin: 0;
        }
        .content p {
            font-size: 16px;
            margin: 10px 0;
        }
        .content strong {
            color: #2d3436;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="header">
            <h1>Public Notice Certificate</h1>
        </div>
        <div class="content">
            <p><strong>Notice ID:</strong> <?php echo isset($notice['pn_id']) ? $notice['pn_id'] : 'N/A'; ?></p>
            <p><strong>Name:</strong> <?php echo isset($notice['name']) ? $notice['name'] : 'N/A'; ?></p>
            <p><strong>Address:</strong> <?php echo isset($notice['address']) ? $notice['address'] : 'N/A'; ?></p>
            <p><strong>Colony Name:</strong> <?php echo isset($notice['colony_name']) ? $notice['colony_name'] : 'N/A'; ?></p>
            <p><strong>Town:</strong> <?php echo isset($notice['town']) ? $notice['town'] : 'N/A'; ?></p>
            <p><strong>Plot Number:</strong> <?php echo isset($notice['plot_no']) ? $notice['plot_no'] : 'N/A'; ?></p>
            <p><strong>Khasra Number:</strong> <?php echo isset($notice['khasra_no']) ? $notice['khasra_no'] : 'N/A'; ?></p>
            <p><strong>Tehsil:</strong> <?php echo isset($notice['tehsil']) ? $notice['tehsil'] : 'N/A'; ?></p>
            <p><strong>District:</strong> <?php echo isset($notice['district']) ? $notice['district'] : 'N/A'; ?></p>
            <p><strong>Purpose:</strong> <?php echo isset($notice['purpose']) ? $notice['purpose'] : 'N/A'; ?></p>
            <p><strong>Newspaper:</strong> <?php echo isset($notice['news_name']) ? $notice['news_name'] : 'N/A'; ?></p>
            <p><strong>Land Type:</strong> <?php echo isset($notice['land_type']) ? $notice['land_type'] : 'N/A'; ?></p>
            <p><strong>Publish Date:</strong> <?php echo isset($notice['publish_date']) ? date('d-m-Y', strtotime($notice['publish_date'])) : 'N/A'; ?></p>
            <p><strong>Advocate Name:</strong> <?php echo isset($notice['advo_name']) ? $notice['advo_name'] : 'N/A'; ?></p>
            <p><strong>Advocate Contact:</strong> <?php echo isset($notice['advo_cno']) ? $notice['advo_cno'] : 'N/A'; ?></p>
        </div>
        <div class="footer">
            <p>Generated on <?php echo date('d-m-Y'); ?> | Powered by Your Platform Name</p>
        </div>
    </div>
</body>
</html>