<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>User Profile - Proclee</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f7f9fc;
      color: #222;
    }

    .ccontainer {
      max-width: 1120px;
      margin: 60px auto;
      padding: 40px;
      background-color: #fff;
      border-radius: 14px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .header {
      text-align: center;
      margin-bottom: 40px;
    }

    .header h1 {
      font-size: 32px;
      color: #1e293b;
      text-transform: uppercase;
      font-weight: 700;
    }

    h2 {
      font-size: 20px;
      margin-bottom: 18px;
      border-left: 4px solid #3b82f6;
      border-right: 4px solid #3b82f6;
      padding-left: 12px;
      color: #1f2937;
    }

    .section {
      margin-bottom: 40px;
    }

    .label1 {
      display: inline-block;
      font-weight: 600;
      color: #475569;
      margin-right: 5px;
    }

    .value {
      color: #111827;
    }

    .badge {
      background-color: #22c55e;
      color: white;
      padding: 4px 10px;
      font-size: 13px;
      border-radius: 6px;
      margin-left: 10px;
    }

    .divider {
      height: 1px;
      background-color: #e5e7eb;
      margin: 40px 0;
    }

    .no-subscription {
      color: #ef4444;
      font-style: italic;
      font-weight: 500;
    }

    .grid-3x3 {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }

    .grid-item {
      background-color: #f9fafb;
      padding: 12px 4px;
      border-radius: 8px;
      border: 1px solid #e5e7eb;
    }

    @media (max-width: 600px) {
      .grid-3x3 {
        grid-template-columns: 1fr;
      }
      .ccontainer {
        padding: 20px;
      }
    }

    /* Tab Styles */
    .tab-container {
      margin-bottom: 40px;
    }

    .tab-nav {
      display: flex;
      border-bottom: 2px solid #e5e7eb;
      margin-bottom: 20px;
    }

    .tab-nav button {
      background: none;
      border: none;
      padding: 10px 20px;
      font-size: 16px;
      font-weight: 600;
      color: #475569;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .tab-nav button.active {
      color: #3b82f6;
      border-bottom: 2px solid #3b82f6;
    }

    .tab-nav button:hover {
      color: #3b82f6;
    }

    .tab-content {
      display: none;
    }

    .tab-content.active {
      display: block;
    }

    .user-certificates table, .property-certificates table {
      width: 100%;
      border-collapse: collapse;
      overflow-x: auto;
      table-layout: fixed;
    }

    .user-certificates thead, .property-certificates thead {
      background-color: #34495e;
      color: #fff;
    }

    .user-certificates th, .user-certificates td, .property-certificates th, .property-certificates td {
      padding: 12px 16px;
      border-bottom: 1px solid #e0e0e0;
      text-align: left;
    }

    /* Column Widths */
    .user-certificates th:nth-child(1), .user-certificates td:nth-child(1),
    .property-certificates th:nth-child(1), .property-certificates td:nth-child(1) {
      width: 60px; /* Serial No. */
    }

    .user-certificates th:nth-child(2), .user-certificates td:nth-child(2),
    .property-certificates th:nth-child(2), .property-certificates td:nth-child(2) {
      width: 150px; /* Name */
    }

    .user-certificates th:nth-child(3), .user-certificates td:nth-child(3),
    .property-certificates th:nth-child(3), .property-certificates td:nth-child(3) {
      width: 120px; /* Certificate Report ID */
    }

    .user-certificates th:nth-child(4), .user-certificates td:nth-child(4),
    .property-certificates th:nth-child(4), .property-certificates td:nth-child(4) {
      width: 100px; /* Plot No. */
    }

    .user-certificates th:nth-child(5), .user-certificates td:nth-child(5),
    .property-certificates th:nth-child(5), .property-certificates td:nth-child(5) {
      max-width: 400px; /* Address */
      width: auto; /* Use remaining space */
      overflow-wrap: break-word;
      white-space: normal;
    }

    .user-certificates th:nth-child(6), .user-certificates td:nth-child(6),
    .property-certificates th:nth-child(6), .property-certificates td:nth-child(6) {
      width: 100px; /* Date */
    }

    .user-certificates th:nth-child(7), .user-certificates td:nth-child(7),
    .property-certificates th:nth-child(7), .property-certificates td:nth-child(7) {
      width: 100px; /* Action or Certificate Download */
    }

    .user-certificates tbody tr:nth-child(even), .property-certificates tbody tr:nth-child(even) {
      background-color: #f4f6f8;
    }

    .user-certificates a, .property-certificates a {
      color: #2980b9;
      text-decoration: none;
      font-weight: 500;
    }

    .user-certificates a:hover, .property-certificates a:hover {
      text-decoration: underline;
    }

    .user-certificates p, .property-certificates p {
      text-align: center;
      color: #888;
      font-size: 16px;
    }

    /* Pagination Styles */
    .pagination {
      margin-top: 20px;
      text-align: center;
    }

    .pagination a {
      display: inline-block;
      padding: 8px 12px;
      margin: 0 4px;
      background-color: #f9fafb;
      color: #2980b9;
      text-decoration: none;
      border: 1px solid #e5e7eb;
      border-radius: 4px;
      font-size: 14px;
    }

    .pagination a:hover {
      background-color: #e5e7eb;
    }

    .pagination a.active {
      background-color: #3b82f6;
      color: #fff;
      border-color: #3b82f6;
    }

    .pagination a.disabled {
      color: #ccc;
      pointer-events: none;
      border-color: #e5e7eb;
    }

    /* Search Styles */
    .search-container {
      margin-bottom: 20px;
    }

    .search-container input {
      width: 100%;
      padding: 10px;
      font-size: 16px;
      border: 1px solid #e5e7eb;
      border-radius: 4px;
      outline: none;
    }

    .search-container input:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 5px rgba(59, 130, 246, 0.3);
    }
  </style>
</head>
<body>

<?php $this->load->view('front/header'); ?>

<div class="ccontainer">
  <div class="header">
    <h1>HELLO, <?php echo isset($user['name']) ? strtoupper(htmlspecialchars($user['name'])) : 'N/A'; ?></h1>
  </div>

  <div class="divider"></div>

  <div class="section">
    <h2 style="max-width: 332px;">Personal Information</h2>
    <div class="grid-3x3">
      <div class="grid-item"><span class="label1">Name:</span> <span class="value"><?php echo isset($user['name']) ? htmlspecialchars($user['name']) : 'N/A'; ?></span></div>
      <div class="grid-item"><span class="label1">Email:</span> <span class="value"><?php echo isset($user['email']) ? htmlspecialchars($user['email']) : 'N/A'; ?></span></div>
      <div class="grid-item"><span class="label1">Phone:</span> <span class="value"><?php echo isset($user['phone']) ? htmlspecialchars($user['phone']) : 'N/A'; ?></span></div>
      <div class="grid-item"><span class="label1">City:</span> <span class="value"><?php echo isset($user['city_name']) ? htmlspecialchars($user['city_name']) : 'N/A'; ?></span></div>
      <div class="grid-item"><span class="label1">State:</span> <span class="value"><?php echo isset($user['state_name']) ? htmlspecialchars($user['state_name']) : 'N/A'; ?></span></div>
    </div>
  </div>

  <div class="section">
    <h2 style="max-width: 332px;">Subscription Details</h2>
    <?php if (!empty($subscription)): ?>
      <div class="grid-3x3">
        <div class="grid-item"><span class="label1">Plan Name:</span> <span class="value"><?php echo htmlspecialchars($subscription['plan_name'] ?? 'N/A'); ?></span></div>
        <div class="grid-item"><span class="label1">Status:</span> <span class="value">Active</span></div>
        <div class="grid-item"><span class="label1">End Date:</span> <span class="value"><?php echo isset($subscription['current_end']) ? date('d-M-Y', strtotime($subscription['current_end'])) : 'N/A'; ?></span></div>
        <div class="grid-item">
          <span class="label1">Individual Report:</span>
          <span class="value">
            <?php
              $used = (int)($subscription['free_payment_used'] ?? 0);
              $limit = (int)($subscription['free_payment_limit'] ?? 0);
              $remain = max(0, $limit - $used);
              echo "$used / $limit";
            ?>
            <span class="badge"><?php echo $remain; ?> remaining</span>
          </span>
        </div>
        <div class="grid-item">
          <span class="label1">Property Verification Report:</span>
          <span class="value">
            <?php
              $usedC = (int)($subscription['free_certificate_used'] ?? 0);
              $limitC = (int)($subscription['free_certificate_limit'] ?? 0);
              $remainC = max(0, $limitC - $usedC);
              echo "$usedC / $limitC";
            ?>
            <span class="badge"><?php echo $remainC; ?> remaining</span>
          </span>
        </div>
      </div>
    <?php else: ?>
      <p class="no-subscription">No active active subscription found.</p>
    <?php endif; ?>
  </div>

  <div class="divider"></div>

  <div class="section">
<h2>Live Auction Subscription</h2>

    <?php if (!empty($live_subscription)) : ?>
      <div class="grid-3x3">
        <div class="grid-item">
          <span class="label1">Plan:</span>
          <span class="value"><?= htmlspecialchars($live_subscription['plan_name']); ?></span>
        </div>

        <div class="grid-item">
          <span class="label1">Status:</span>
          <span class="badge" style="background:#22c55e;"><?= strtoupper($live_subscription['status']); ?></span>
        </div>

        <div class="grid-item">
          <span class="label1">Validity:</span>
          <span class="value">
            <?= date("d M Y, h:i A", strtotime($live_subscription['valid_from'])); ?> -
            <?= date("d M Y, h:i A", strtotime($live_subscription['valid_until'])); ?>
          </span>
        </div>

        <div class="grid-item">
          <?php if ($live_subscription['is_unlimited'] == 1) : ?>
            <span class="label1">Unlocks:</span> <span class="value">Unlimited</span>
          <?php else: ?>
            <?php $left = ($live_subscription['total_unlocks'] - $live_subscription['used_unlocks']); ?>
            <span class="label1">Unlocks:</span>
            <span class="value"><?= $live_subscription['used_unlocks'] ?> / <?= $live_subscription['total_unlocks']; ?></span>
            <span class="badge"><?= $left ?> left</span>
          <?php endif; ?>
        </div>
      </div>

      <!-- History Table -->
      <h3 style="margin-top:30px;">Live Auction Subscription History</h3>
      <div class="table-responsive">
        <table class="table table-bordered table-striped text-center">
          <thead style="background:#E8ECFF;">
            <tr>
              <th>#</th>
              <th>Plan</th>
              <th>Unlocks</th>
              <th>Amount (₹)</th>
              <th>Validity</th>
              <th>Status</th>
              <th>Purchased</th>
            </tr>
          </thead>
          <tbody>
            <?php $i=1; foreach ($live_history as $h): ?>
              <tr>
                <td><?= $i++; ?></td>
                <td><?= $h['plan_name']; ?></td>
                <td>
                  <?= $h['is_unlimited'] ? "Unlimited" : $h['used_unlocks'] ." / ". $h['total_unlocks']; ?>
                </td>
                <td><?= number_format($h['amount'],2); ?></td>
                <td><?= date("d M Y", strtotime($h['valid_from'])); ?> - <?= date("d M Y", strtotime($h['valid_until'])); ?></td>
                <td><span class="badge" style="background:#3b82f6;"><?= strtoupper($h['status']); ?></span></td>
                <td><?= date("d M Y", strtotime($h['created_at'])); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    <?php else: ?>
      <p class="no-subscription">No active live auction subscription found.</p>
     <a href="https://www.proclee.com/LiveAuctionSubscriptionController" 
   class="btn btn-primary" 
   style="padding:8px 16px; background:#3b82f6; color:#fff; border-radius:6px; display:inline-block; margin-top:10px;">
    Buy Subscription
</a>

    <?php endif; ?>
  </div>


  <div class="divider"></div>

  <div class="tab-container">
    <h2 style="max-width: 532px;">Your Property Report Search Data</h2>
    <div class="search-container">
      <input type="text" id="searchInput" placeholder="Search reports by type, ID, plot no., or address...">
    </div>
    <div class="tab-nav">
      <button class="tab-button active" data-tab="user-certificates">Individual Service Verification Report</button>
      <button class="tab-button" data-tab="property-certificates">Comprehensive Proclee Property Verification Report</button>
    </div>

    <div id="user-certificates" class="tab-content user-certificates active">
      <?php
        $records_per_page = 5;
        $current_page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
        $current_page = max(1, $current_page);
        $offset = ($current_page - 1) * $records_per_page;

        $total_records = count($certificates);
        $total_pages = ceil($total_records / $records_per_page);

        $paged_certificates = array_slice($certificates, $offset, $records_per_page);

        if (!empty($paged_certificates)):
      ?>
        <table>
          <thead>
            <tr>
              <th>Serial No.</th>
              <th>Report Type</th>
              <th>Report ID</th>
              <th>Plot No.</th>
              <th>Database Address</th>
              <th style="width:130px;">Date</th>
              <th>Report Download</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $serial_no = $offset + 1;
              foreach ($paged_certificates as $cert):
            ?>
              <tr>
                <td><?php echo $serial_no++; ?></td>
                <td><?php echo htmlspecialchars($cert->certificate_type); ?></td>
                <td><?php echo htmlspecialchars($cert->certificate_name); ?></td>
                <td><?php echo htmlspecialchars($cert->plot_no !== '' ? $cert->plot_no : '-'); ?></td>
                <td><?php echo htmlspecialchars($cert->property_address ?? 'N/A'); ?></td>
                <td><?php echo date('d-m-Y H:i', strtotime($cert->created_at)); ?></td>
                <td>
                  <?php if (!empty($cert->file_path)): ?>
                    <a href="<?php echo base_url($cert->file_path); ?>" target="_blank">Download</a>
                  <?php else: ?>
                    N/A
                  <?php endif ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <!-- Pagination Controls for Certificates -->
        <?php if ($total_pages > 1): ?>
          <div class="pagination">
            <?php if ($current_page > 1): ?>
              <a href="?page=<?php echo $current_page - 1; ?>">Previous</a>
            <?php else: ?>
              <a href="#" class="disabled">Previous</a>
            <?php endif; ?>

            <?php
              $range = 2;
              $start = max(1, $current_page - $range);
              $end = min($total_pages, $current_page + $range);

              if ($start > 1): ?>
                <a href="?page=1">1</a>
                <?php if ($start > 2): ?>
                  <span>...</span>
                <?php endif; ?>
              <?php endif;

              for ($i = $start; $i <= $end; $i++): ?>
                <a href="?page=<?php echo $i; ?>" <?php echo $i == $current_page ? 'class="active"' : ''; ?>><?php echo $i; ?></a>
              <?php endfor;

              if ($end < $total_pages): ?>
                <?php if ($end < $total_pages - 1): ?>
                  <span>...</span>
                <?php endif; ?>
                <a href="?page=<?php echo $total_pages; ?>"><?php echo $total_pages; ?></a>
              <?php endif; ?>

            <?php if ($current_page < $total_pages): ?>
              <a href="?page=<?php echo $current_page + 1; ?>">Next</a>
            <?php else: ?>
              <a href="#" class="disabled">Next</a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <p>No Individual Service Verification Report found.</p>
      <?php endif; ?>
    </div>

    <div id="property-certificates" class="tab-content property-certificates">
      <?php
        $property_records_per_page = 5;
        $property_page = isset($_GET['property_page']) && is_numeric($_GET['property_page']) ? (int)$_GET['property_page'] : 1;
        $property_page = max(1, $property_page);
        $property_offset = ($property_page - 1) * $property_records_per_page;

        $property_total_records = $property_total_records;
        $property_total_pages = ceil($property_total_records / $property_records_per_page);

        $paged_property_certificates = $paged_property_certificates;

        if (!empty($paged_property_certificates)):
      ?>
        <table>
          <thead>
            <tr>
              <th>Serial No.</th>
              <th>Report No.</th>
              <th>Plot No.</th>
              <th style="width:500px;">Database Address</th>
              <th style="width:130px;">Date</th>
              <th>Report Download</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $property_serial_no = $property_offset + 1;
              foreach ($paged_property_certificates as $cert):
            ?>
              <tr  style="word-wrap: break-word;">
                <td><?php echo $property_serial_no++; ?></td>
                <td><?php echo htmlspecialchars($cert->certificate_no ?? 'N/A'); ?></td>
                <td><?php echo htmlspecialchars($cert->plot_no !== '' ? $cert->plot_no : '-'); ?></td>
                <td><?php echo htmlspecialchars($cert->sel_address ?? 'N/A'); ?></td>
                <td><?php echo date('d-m-Y H:i', strtotime($cert->created_at)); ?></td>
                <td>
                  <?php if (!empty($cert->certificate_last_chars)): ?>
                    <a href="<?php echo base_url('certificate/?' . htmlspecialchars($cert->certificate_last_chars)); ?>" target="_blank">Download</a>
                  <?php else: ?>
                    N/A
                  <?php endif ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <!-- Pagination Controls for Property Certificates -->
        <?php if ($property_total_pages > 1): ?>
          <div class="pagination">
            <?php if ($property_page > 1): ?>
              <a href="?property_page=<?php echo $property_page - 1; ?>">Previous</a>
            <?php else: ?>
              <a href="#" class="disabled">Previous</a>
            <?php endif; ?>

            <?php
              $property_range = 2;
              $property_start = max(1, $property_page - $property_range);
              $property_end = min($property_total_pages, $property_page + $property_range);

              if ($property_start > 1): ?>
                <a href="?property_page=1">1</a>
                <?php if ($property_start > 2): ?>
                  <span>...</span>
                <?php endif; ?>
              <?php endif;

              for ($i = $property_start; $i <= $property_end; $i++): ?>
                <a href="?property_page=<?php echo $i; ?>" <?php echo $i == $property_page ? 'class="active"' : ''; ?>><?php echo $i; ?></a>
              <?php endfor;

              if ($property_end < $property_total_pages): ?>
                <?php if ($property_end < $property_total_pages - 1): ?>
                  <span>...</span>
                <?php endif; ?>
                <a href="?property_page=<?php echo $property_total_pages; ?>"><?php echo $property_total_pages; ?></a>
              <?php endif; ?>

            <?php if ($property_page < $property_total_pages): ?>
              <a href="?property_page=<?php echo $property_page + 1; ?>">Next</a>
            <?php else: ?>
              <a href="#" class="disabled">Next</a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      <?php else: ?>
        <p>No Comprehensive Proclee Property Verification Report found.</p>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php $this->load->view('front/footer'); ?>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.tab-button');
    const contents = document.querySelectorAll('.tab-content');
    const searchInput = document.getElementById('searchInput');

    // Function to switch tabs programmatically
    function switchTab(tabId) {
      tabs.forEach(t => t.classList.remove('active'));
      contents.forEach(c => c.classList.remove('active'));

      const targetTab = document.querySelector(`.tab-button[data-tab="${tabId}"]`);
      const targetContent = document.getElementById(tabId);

      targetTab.classList.add('active');
      targetContent.classList.add('active');
    }

    // Tab switching functionality
    tabs.forEach(tab => {
      tab.addEventListener('click', function () {
        switchTab(tab.getAttribute('data-tab'));
        filterTables();
      });
    });

    // Search functionality across both tabs with auto-tab switching
    function filterTables() {
      const filter = searchInput.value.toLowerCase();
      let userCertVisibleCount = 0;
      let propCertVisibleCount = 0;

      // Filter user-certificates table
      const userCertRows = document.querySelectorAll('#user-certificates tbody tr');
      userCertRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        let match = false;

        // Search in Report Type (1), Report ID (2), Plot No. (3), Address (4)
        const searchableColumns = [1, 2, 3, 4];
        searchableColumns.forEach(index => {
          const cellText = cells[index].textContent.toLowerCase();
          if (cellText.includes(filter)) {
            match = true;
          }
        });

        row.style.display = match || filter === '' ? '' : 'none';
        if (match || filter === '') userCertVisibleCount++;
      });

      // Filter property-certificates table
      const propCertRows = document.querySelectorAll('#property-certificates tbody tr');
      propCertRows.forEach(row => {
        const cells = row.querySelectorAll('td');
        let match = false;

        // Search in Report No. (1), Plot No. (2), Address (3)
        const searchableColumns = [1, 2, 3];
        searchableColumns.forEach(index => {
          const cellText = cells[index].textContent.toLowerCase();
          if (cellText.includes(filter)) {
            match = true;
          }
        });

        row.style.display = match || filter === '' ? '' : 'none';
        if (match || filter === '') propCertVisibleCount++;
      });

      // Auto-switch tab logic
      const activeTab = document.querySelector('.tab-content.active').id;
      if (filter !== '') {
        if (activeTab === 'user-certificates' && userCertVisibleCount === 0 && propCertVisibleCount > 0) {
          switchTab('property-certificates');
        } else if (activeTab === 'property-certificates' && propCertVisibleCount === 0 && userCertVisibleCount > 0) {
          switchTab('user-certificates');
        }
      }

      // Update visibility of "No results" messages
      const userCertMessage = document.querySelector('#user-certificates p');
      if (userCertMessage && userCertRows.length > 0) {
        userCertMessage.style.display = userCertVisibleCount === 0 && filter !== '' ? 'block' : 'none';
      }

      const propCertMessage = document.querySelector('#property-certificates p');
      if (propCertMessage && propCertRows.length > 0) {
        propCertMessage.style.display = propCertVisibleCount === 0 && filter !== '' ? 'block' : 'none';
      }
    }

    searchInput.addEventListener('input', filterTables);
  });
</script>

</body>
</html>