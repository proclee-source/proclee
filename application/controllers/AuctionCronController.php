<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AuctionCronController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Mainmodel');
        $this->load->library('PHPMailer_Lib');
        $this->load->helper('main_helper');
    }

    /**
     * Cron job: Send auction alerts to all active subscribed users
     */
    
    public function send_alerts()
{
    $batchSize = 20;
    $today = date('Y-m-d');
    $offset = 0;

    do {
        // ✅ Paid users whose subscription is active & valid//                p.areas_json,
        $paid_subscriptions = $this->db->select('
                s.id as subscription_id,
                s.user_phone,
                s.user_email,
                s.district,
                s.valid_until,
                s.plan_type,
                s.status,
                s.areas_json,
                s.anywhere_in_city,
                a.name as user_name
            ')
            ->from('tbl_auction_alert_subscriptions s')
            ->join('tbl_auction_alert_user_prefs p', 'p.district = s.district AND p.user_phone = s.user_phone', 'left')
            ->join('tbl_auction_alerts a', 'a.phone = s.user_phone', 'left')
            ->where('s.status', 'active')
            ->where('s.valid_until >=', $today)
            ->limit($batchSize, $offset)
            ->get()
            ->result_array();


 //echo "<pre>";
//print_r($paid_subscriptions);

        if (empty($paid_subscriptions)) break;

        foreach ($paid_subscriptions as $sub) {

            // ✅ Step 2: Build user preference data
            $user = [
                'id' => $sub['subscription_id'],
                'district' => $sub['district'],
                'specific_locations' => $sub['areas_json'],
                //'anywhere_in_city' => false,
                'anywhere_in_city' => (int)($sub['anywhere_in_city'] ?? 0),
                'price_range' => '',
                'name' => !empty($sub['user_name']) ? $sub['user_name'] : 'User',
                'phone' => $sub['user_phone'],
                'email' => $sub['user_email'],
            ];

            if (!empty($sub['areas_json'])) {
                $areas = json_decode($sub['areas_json'], true);
                if (!empty($areas) && is_array($areas)) {
                    $user['specific_locations'] = implode(',', $areas);
                }
            }

            if ($user['anywhere_in_city'] === 1) {
              $display_location = "Anywhere in city";
           } else {
               $display_location = $user['specific_locations'];
            }
           //echo "<pre>";
//print_r( $display_location );
            // ✅ Step 3: Get auctions for user
            $all_auctions = $this->Mainmodel->get_live_auctions_for_user($user);
            $new_auctions = $this->Mainmodel->get_new_live_auctions_for_user($user);

            // ✅ Step 4: Identify previously alerted auctions
            $prev_auctions = [];
            if (!empty($all_auctions) && !empty($new_auctions)) {
                $new_ids = array_column($new_auctions, 'id');
                foreach ($all_auctions as $auction) {
                    if (!in_array($auction['id'], $new_ids)) {
                        $prev_auctions[] = $auction;
                    }
                }
            } else {
                $prev_auctions = $all_auctions;
            }

            // ✅ Step 5: Build email message
            $message_user = '<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; font-size:12px; color:#333; margin:0; padding:0;">
<div style="width:100%; max-width:650px; margin:10px auto; padding:10px;">

<p style="font-size:13px; margin:0 0 8px 0;">Hello ' . htmlspecialchars($user['name']) . ',</p>
<p style="font-size:12px; margin:0 0 12px 0;">These auctions are based on the area (' . htmlspecialchars($display_location) . ') and district (' . htmlspecialchars($user['district']) . ') you selected.</p>
<p style="font-size:12px; margin:0 0 12px 0;">Here’s your latest update on property auctions matching your saved preferences.</p>';

            // ✅ Newly Added Live Auctions Section
            $message_user .= '
<h3 style="margin:16px 0 8px 0; color:#007700;">🟢 Newly Added Live Auctions</h3>
<table style="width:100%; border-collapse:collapse; font-size:12px; border:1px solid #ddd;" cellpadding="6" cellspacing="0">
  <thead>
    <tr style="background:#004080; color:#ffffff;">
      <th style="text-align:center; width:6%; padding:6px;">S.No</th>
      <th style="text-align:left; width:50%; padding:6px;">Address</th>
      <th style="text-align:right; width:14%; padding:6px;">Reserve Amount</th>
      <th style="text-align:center; width:15%; padding:6px;">Auction Date</th>
      <th style="text-align:center; width:15%; padding:6px;">Action</th>
    </tr>
  </thead>
  <tbody>';

            if (!empty($new_auctions)) {
                $i = 1;
                foreach ($new_auctions as $auction) {
                    $formatted_amt = formatIndianNumber($auction['reserved_auction_amt']);
                    $row_bg = ($i % 2 == 0) ? '#ffffff' : '#f9f9f9';

                    $message_user .= '
    <tr style="background:' . $row_bg . '; vertical-align:middle;">
      <td style="text-align:center; padding:6px;">' . $i . '</td>
      <td style="padding:6px; line-height:1.4;">' . htmlspecialchars($auction['address']) . '</td>
      <td style="text-align:right; padding:6px; white-space:nowrap;"><b>₹ ' . $formatted_amt . '</b></td>
      <td style="text-align:center; padding:6px; white-space:nowrap;">' . date("d M Y", strtotime($auction['finaldate_auction'])) . '</td>
      <td style="text-align:center; padding:6px;">
        <a href="https://www.proclee.com/welcome/live_auctions" target="_blank" style="color:#004080; text-decoration:none; font-weight:600;">View Auction</a>
      </td>
    </tr>';
                    $i++;

                    // ✅ Store alert record for this auction
                    $this->Mainmodel->store_user_auction_alert($user['id'], $auction['id']);
                }
            } else {
                $message_user .= '<tr><td colspan="5" style="text-align:center; padding:8px;">No new auctions were added since your last update.<br>
We’re continuously monitoring new listings and will notify you as soon as something matches</td></tr>';
            }

            $message_user .= '</tbody></table>';
if (!empty($prev_auctions)) {
            // ✅ Previously Alerted (Still Live)
            $message_user .= '
<h3 style="margin:20px 0 8px 0; color:#555;">🔵 Previously Alerted Auctions (Still Available)</h3>
<table style="width:100%; border-collapse:collapse; font-size:12px; border:1px solid #ddd;" cellpadding="6" cellspacing="0">
  <thead>
    <tr style="background:#808080; color:#ffffff;">
      <th style="text-align:center; width:6%; padding:6px;">S.No</th>
      <th style="text-align:left; width:50%; padding:6px;">Address</th>
      <th style="text-align:right; width:14%; padding:6px;">Reserve Amount</th>
      <th style="text-align:center; width:15%; padding:6px;">Auction Date</th>
      <th style="text-align:center; width:15%; padding:6px;">Action</th>
    </tr>
  </thead>
  <tbody>';

            if (!empty($prev_auctions)) {
                $i = 1;
                foreach ($prev_auctions as $auction) {
                    $formatted_amt = formatIndianNumber($auction['reserved_auction_amt']);
                    $row_bg = ($i % 2 == 0) ? '#ffffff' : '#f9f9f9';

                    $message_user .= '
    <tr style="background:' . $row_bg . '; vertical-align:middle;">
      <td style="text-align:center; padding:6px;">' . $i . '</td>
      <td style="padding:6px; line-height:1.4;">' . htmlspecialchars($auction['address']) . '</td>
      <td style="text-align:right; padding:6px; white-space:nowrap;"><b>₹ ' . $formatted_amt . '</b></td>
      <td style="text-align:center; padding:6px; white-space:nowrap;">' . date("d M Y", strtotime($auction['finaldate_auction'])) . '</td>
      <td style="text-align:center; padding:6px;">
        <a href="https://www.proclee.com/welcome/live_auctions" target="_blank" style="color:#004080; text-decoration:none; font-weight:600;">View Auction</a>
      </td>
    </tr>';
                    $i++;
                }
            } else {
                $message_user .= '<tr><td colspan="5" style="text-align:center; padding:8px;">No past auction alerts.</td></tr>';
            }

            $message_user .= '</tbody></table>';
}

        $unsubscribe_url = base_url("auction-alert/unsubscribe_auction_alert_s?phone=" . urlencode($user['phone']) . "&email=" . urlencode($user['email']));

        $message_user .= '<div style="text-align:center; margin-top:10px;"><a href="https://www.proclee.com/welcome/live_auctions" style="display:inline-block; padding:10px 16px; background:#0A475F; color:#fff; text-decoration:none; border-radius:5px; font-size:12px;">View All Live Auctions</a></div>
        <p>You’re receiving this email because you subscribed to Proclee Auction Alerts.</p>';
       $message_user .= ' <p> If you no longer wish to receive these emails, unsubscribe here.</p>
        <div style="text-align:center; margin-top:10px;"><a href="'.$unsubscribe_url.'" target="_blank"
     style="display:inline-block; padding:10px 16px; background:#dc3545; color:#fff; text-decoration:none; border-radius:5px; font-size:12px;">Unsubscribe</a></div>';

            // ✅ Footer
            $message_user .= '
<p style="margin:14px 0 0 0; font-size:12px;">Thank you for subscribing to our auction alerts.</p>
<p style="margin:10px 0 0 0; font-size:11px; color:#777; text-align:center;">
This is an automated message from <strong>Proclee Auctions</strong>. Please do not reply.
</p>
</div></body></html>';

 /*echo "<pre>";
print_r($message_user);
exit;*/
            // ✅ Send email (Paid users always send)
            $email_data = [
                'toid' => $user['email'],
                'name' => $user['name'],
                'subject' => 'New Property Auctions You May Be Interested In',
                'message' => $message_user,
                'attachment' => []
            ];

        // $this->phpmailer_lib->sendmailfun($email_data);
         $mail_status = ($this->phpmailer_lib->sendmailfun($email_data) === true);

            usleep(50000);


$this->db->insert('tbl_auction_cron_logs', [
    'name'      => $user['name'] ?? '',
    'mobile'    => $user['phone'] ?? '',
    'email'     => $user['email'] ?? '',
    'district'  => $user['district'] ?? '',
    'status'    => $mail_status ? 'Mail Sent' : 'Mail Failed',
    'user_type' => 'Paid',
    'run_date'  => date('Y-m-d H:i:s')
]);

          
        }

        $offset += $batchSize;

    } while (!empty($paid_subscriptions));

    $offset = 0;

    do {

        $subscriptions = $this->db->select('
                a.id as subscription_id,
                a.phone as user_phone,
                a.email as user_email,
                a.district,
                a.specific_locations as areas_json,
                a.name as user_name,
                a.anywhere_in_city, 
                a.status,
                a.created_at
            ')
            ->from('tbl_auction_alerts a')
            ->where('a.status', 'active')
            ->limit($batchSize, $offset)
            ->get()
            ->result_array();


        if (empty($subscriptions)) break;

        foreach ($subscriptions as $sub) {

            // ✅ Step 2: Build user preference data
            $user = [
                'id' => $sub['subscription_id'],
                'district' => $sub['district'],
                'specific_locations' => $sub['areas_json'],
                //'anywhere_in_city' => false,
                'anywhere_in_city' => (int)($sub['anywhere_in_city'] ?? 0),
                'price_range' => '',
                'name' => !empty($sub['user_name']) ? $sub['user_name'] : 'User',
                'phone' => $sub['user_phone'],
                'email' => $sub['user_email'],
            ];
 //echo "<pre>";
//print_r($user);
            if (!empty($sub['areas_json'])) {
                $areas = json_decode($sub['areas_json'], true);
                if (!empty($areas) && is_array($areas)) {
                    $user['specific_locations'] = implode(',', $areas);
                }
            }

           if ($user['anywhere_in_city'] === 1) {
              $display_location = "Anywhere in city";
           } else {
               $display_location = $user['specific_locations'];
            }

            // ✅ 10 days condition (same as your code)
            $send_email = true;

            if (!empty($sub['created_at'])) {
                $start_date = strtotime(date('Y-m-d', strtotime($sub['created_at'])));
                $today_date = strtotime(date('Y-m-d'));

                $days_diff = ($today_date - $start_date) / (60 * 60 * 24);

                if ($days_diff > 9) {
                    $send_email = false;
                }
                //ID 1 se 48 ko lifetime allow (10 days rule skip)
                if ($sub['subscription_id'] >= 1 && $sub['subscription_id'] <= 48) {
                      $send_email = true;
                }
            }

            if (!$send_email) {
                continue;
            }

            // ✅ Step 3: Get auctions for user
            $all_auctions = $this->Mainmodel->get_live_auctions_for_user($user);
            $new_auctions = $this->Mainmodel->get_new_live_auctions_for_user($user);

            // ✅ Step 4: Identify previously alerted auctions
            $prev_auctions = [];
            if (!empty($all_auctions) && !empty($new_auctions)) {
                $new_ids = array_column($new_auctions, 'id');
                foreach ($all_auctions as $auction) {
                    if (!in_array($auction['id'], $new_ids)) {
                        $prev_auctions[] = $auction;
                    }
                }
            } else {
                $prev_auctions = $all_auctions;
            }

            // ✅ Step 5: Build email message (same template)
            $message_user = '<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; font-size:12px; color:#333; margin:0; padding:0;">
<div style="width:100%; max-width:650px; margin:10px auto; padding:10px;">

<p style="font-size:13px; margin:0 0 8px 0;">Hello ' . htmlspecialchars($user['name']) . ',</p>
<p style="font-size:12px; margin:0 0 12px 0;">These auctions are based on the area (' . htmlspecialchars($display_location) . ') and district (' . htmlspecialchars($user['district']) . ') you selected.</p>
<p style="font-size:12px; margin:0 0 12px 0;">Here’s your latest update on property auctions matching your saved preferences.</p>';

            // ✅ Newly Added Live Auctions Section
            $message_user .= '
<h3 style="margin:16px 0 8px 0; color:#007700;">🟢 Newly Added Live Auctions</h3>
<table style="width:100%; border-collapse:collapse; font-size:12px; border:1px solid #ddd;" cellpadding="6" cellspacing="0">
  <thead>
    <tr style="background:#004080; color:#ffffff;">
      <th style="text-align:center; width:6%; padding:6px;">S.No</th>
      <th style="text-align:left; width:50%; padding:6px;">Address</th>
      <th style="text-align:right; width:14%; padding:6px;">Reserve Amount</th>
      <th style="text-align:center; width:15%; padding:6px;">Auction Date</th>
      <th style="text-align:center; width:15%; padding:6px;">Action</th>
    </tr>
  </thead>
  <tbody>';

            if (!empty($new_auctions)) {
                $i = 1;
                foreach ($new_auctions as $auction) {
                    $formatted_amt = formatIndianNumber($auction['reserved_auction_amt']);
                    $row_bg = ($i % 2 == 0) ? '#ffffff' : '#f9f9f9';

                    $message_user .= '
    <tr style="background:' . $row_bg . '; vertical-align:middle;">
      <td style="text-align:center; padding:6px;">' . $i . '</td>
      <td style="padding:6px; line-height:1.4;">' . htmlspecialchars($auction['address']) . '</td>
      <td style="text-align:right; padding:6px; white-space:nowrap;"><b>₹ ' . $formatted_amt . '</b></td>
      <td style="text-align:center; padding:6px; white-space:nowrap;">' . date("d M Y", strtotime($auction['finaldate_auction'])) . '</td>
      <td style="text-align:center; padding:6px;">
        <a href="https://www.proclee.com/welcome/live_auctions" target="_blank" style="color:#004080; text-decoration:none; font-weight:600;">View Auction</a>
      </td>
    </tr>';
                    $i++;

                    // ✅ Store alert record for this auction
                    $this->Mainmodel->store_user_auction_alert($user['id'], $auction['id']);
                }
            } else {
                $message_user .= '<tr><td colspan="5" style="text-align:center; padding:8px;">No new auctions were added since your last update.<br>
We’re continuously monitoring new listings and will notify you as soon as something matches</td></tr>';
            }

            $message_user .= '</tbody></table>';
if (!empty($prev_auctions)) {
            // ✅ Previously Alerted (Still Live)
            $message_user .= '
<h3 style="margin:20px 0 8px 0; color:#555;">🔵 Previously Alerted Auctions (Still Available)</h3>
<table style="width:100%; border-collapse:collapse; font-size:12px; border:1px solid #ddd;" cellpadding="6" cellspacing="0">
  <thead>
    <tr style="background:#808080; color:#ffffff;">
      <th style="text-align:center; width:6%; padding:6px;">S.No</th>
      <th style="text-align:left; width:50%; padding:6px;">Address</th>
      <th style="text-align:right; width:14%; padding:6px;">Reserve Amount</th>
      <th style="text-align:center; width:15%; padding:6px;">Auction Date</th>
      <th style="text-align:center; width:15%; padding:6px;">Action</th>
    </tr>
  </thead>
  <tbody>';

            if (!empty($prev_auctions)) {
                $i = 1;
                foreach ($prev_auctions as $auction) {
                    $formatted_amt = formatIndianNumber($auction['reserved_auction_amt']);
                    $row_bg = ($i % 2 == 0) ? '#ffffff' : '#f9f9f9';

                    $message_user .= '
    <tr style="background:' . $row_bg . '; vertical-align:middle;">
      <td style="text-align:center; padding:6px;">' . $i . '</td>
      <td style="padding:6px; line-height:1.4;">' . htmlspecialchars($auction['address']) . '</td>
      <td style="text-align:right; padding:6px; white-space:nowrap;"><b>₹ ' . $formatted_amt . '</b></td>
      <td style="text-align:center; padding:6px; white-space:nowrap;">' . date("d M Y", strtotime($auction['finaldate_auction'])) . '</td>
      <td style="text-align:center; padding:6px;">
        <a href="https://www.proclee.com/welcome/live_auctions" target="_blank" style="color:#004080; text-decoration:none; font-weight:600;">View Auction</a>
      </td>
    </tr>';
                    $i++;
                }
            } else {
                $message_user .= '<tr><td colspan="5" style="text-align:center; padding:8px;">No past auction alerts.</td></tr>';
            }

            $message_user .= '</tbody></table>';
}
       $unsubscribe_url = base_url("auction-alert/unsubscribe_auction_alert?email=" . urlencode($user['email']));
       
        $message_user .= '<div style="text-align:center; margin-top:10px;"><a href="https://www.proclee.com/welcome/live_auctions" style="display:inline-block; padding:10px 16px; background:#0A475F; color:#fff; text-decoration:none; border-radius:5px; font-size:12px;">View All Live Auctions</a></div>
        <p>You’re receiving this email because you subscribed to Proclee Auction Alerts.</p>';
       $message_user .= ' <p> If you no longer wish to receive these emails, unsubscribe here.</p>
        <div style="text-align:center; margin-top:10px;"><a href="'.$unsubscribe_url.'" target="_blank"
     style="display:inline-block; padding:10px 16px; background:#dc3545; color:#fff; text-decoration:none; border-radius:5px; font-size:12px;">Unsubscribe</a></div>';

            // ✅ Footer
            $message_user .= '
<p style="margin:14px 0 0 0; font-size:12px;">Thank you for subscribing to our auction alerts.</p>
<p style="margin:10px 0 0 0; font-size:11px; color:#777; text-align:center;">
This is an automated message from <strong>Proclee Auctions</strong>. Please do not reply.
</p>
</div></body></html>';

 echo "<pre>";
print_r($message_user);
exit;


            // ✅ Send email (Free users only if <=10 days)
            $email_data = [
                'toid' => $user['email'],
                'name' => $user['name'],
                'subject' => 'New Property Auctions You May Be Interested In',
                'message' => $message_user,
                'attachment' => []
            ];

           //$this->phpmailer_lib->sendmailfun($email_data);
           $mail_status = ($this->phpmailer_lib->sendmailfun($email_data) === true);

            usleep(50000);


$this->db->insert('tbl_auction_cron_logs', [
    'name'      => $user['name'] ?? '',
    'mobile'    => $user['phone'] ?? '',
    'email'     => $user['email'] ?? '',
    'district'  => $user['district'] ?? '',
    'status'    => $mail_status ? 'Mail Sent' : 'Mail Failed',
    'user_type' => 'Free',
    'run_date'  => date('Y-m-d H:i:s')
]);



        }

        $offset += $batchSize;

    } while (!empty($subscriptions));

    echo "Auction alerts sent successfully.\n";
}


    /**
     * Cron job: Deactivate expired subscriptions automatically
     */
    // public function deactivate_expired_subscriptions() {
    //     $today = date('Y-m-d');

    //     $this->db->where('valid_until <', $today)
    //              ->where('status', 'active')
    //              ->update('tbl_auction_alert_subscriptions', ['status' => 'expired']);

    //     echo json_encode(['status' => true, 'message' => 'Expired subscriptions marked as expired.']);
    // }
}


