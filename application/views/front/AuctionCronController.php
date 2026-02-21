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
    public function send_alerts() {
        $batchSize = 20;
        $offset = 0;
        $today = date('Y-m-d');

      do {
        // ✅ Step 1: Get all active paid users whose subscription is valid
        // $subscriptions = $this->db->select('
        //         s.id as subscription_id,
        //         s.user_phone,
        //         s.user_email,
        //         s.district,
        //         s.valid_until,
        //         s.plan_type,
        //         s.status,
        //         p.areas_json,
        //         a.name as user_name
        //     ')
        //     ->from('tbl_auction_alert_subscriptions s')
        //     ->join('tbl_auction_alert_user_prefs p', 'p.district = s.district AND p.user_phone = s.user_phone', 'left')
        //     ->join('tbl_auction_alerts a', 'a.phone = s.user_phone', 'left') // ✅ Join for user name
        //     ->where('s.status', 'active')
        //     ->where('s.valid_until >=', $today)
        //     ->limit($batchSize, $offset)
        //     ->get()
        //     ->result_array();

$subscriptions = $this->db->select('
        a.id as subscription_id,
        a.phone as user_phone,
        a.email as user_email,
        a.district,
        a.specific_locations as areas_json,
        a.name as user_name
    ')
    ->from('tbl_auction_alerts a')
    ->limit($batchSize, $offset)
    ->get()
    ->result_array();



            if (empty($subscriptions)) break;

            foreach ($subscriptions as $sub) {

                // ✅ Step 2: Build user preference data
                $user = [
                    'id' => $sub['subscription_id'],
                    'district' => $sub['district'],
                    'specific_locations' => '',
                    'anywhere_in_city' => false,
                    'price_range' => '',
                     'name' => !empty($sub['user_name']) ? $sub['user_name'] : 'User', 
                    'email' => $sub['user_email'],
                ];

                if (!empty($sub['areas_json'])) {
                    $areas = json_decode($sub['areas_json'], true);
                    if (!empty($areas) && is_array($areas)) {
                        $user['specific_locations'] = implode(',', $areas);
                    }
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

                // ✅ Step 5: Build email message
                $message_user = '<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; font-size:12px; color:#333; margin:0; padding:0;">
<div style="width:100%; max-width:650px; margin:10px auto; padding:10px;">

<p style="font-size:13px; margin:0 0 8px 0;">Hello '.htmlspecialchars($user['name']).',</p>
<p style="font-size:12px; margin:0 0 12px 0;">Here are your latest auction updates:</p>';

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
    <tr style="background:'.$row_bg.'; vertical-align:middle;">
      <td style="text-align:center; padding:6px;">'.$i.'</td>
      <td style="padding:6px; line-height:1.4;">'.htmlspecialchars($auction['address']).'</td>
      <td style="text-align:right; padding:6px; white-space:nowrap;">₹ '.$formatted_amt.'</td>
      <td style="text-align:center; padding:6px; white-space:nowrap;">'.date("d M Y", strtotime($auction['finaldate_auction'])).'</td>
      <td style="text-align:center; padding:6px;">
        <a href="https://www.proclee.com/welcome/live_auctions" target="_blank" style="color:#004080; text-decoration:none; font-weight:600;">Visit</a>
      </td>
    </tr>';
                        $i++;

                        // ✅ Store alert record for this auction
                        $this->Mainmodel->store_user_auction_alert($user['id'], $auction['id']);
                      

                    }
                } else {
                    $message_user .= '<tr><td colspan="5" style="text-align:center; padding:8px;">No new auctions since your last update.</td></tr>';
                }

                $message_user .= '</tbody></table>';

                // ✅ Previously Alerted (Still Live)
                $message_user .= '
<h3 style="margin:20px 0 8px 0; color:#555;">🔵 Previously Alerted (Still Live)</h3>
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
    <tr style="background:'.$row_bg.'; vertical-align:middle;">
      <td style="text-align:center; padding:6px;">'.$i.'</td>
      <td style="padding:6px; line-height:1.4;">'.htmlspecialchars($auction['address']).'</td>
      <td style="text-align:right; padding:6px; white-space:nowrap;">₹ '.$formatted_amt.'</td>
      <td style="text-align:center; padding:6px; white-space:nowrap;">'.date("d M Y", strtotime($auction['finaldate_auction'])).'</td>
      <td style="text-align:center; padding:6px;">
        <a href="https://www.proclee.com/welcome/live_auctions" target="_blank" style="color:#004080; text-decoration:none; font-weight:600;">Visit</a>
      </td>
    </tr>';
                        $i++;
                    }
                } else {
                    $message_user .= '<tr><td colspan="5" style="text-align:center; padding:8px;">No past auction alerts.</td></tr>';
                }

                $message_user .= '</tbody></table>';

                // ✅ Footer
                $message_user .= '
<p style="margin:14px 0 0 0; font-size:12px;">Thank you for subscribing to our auction alerts.</p>
<p style="margin:10px 0 0 0; font-size:11px; color:#777; text-align:center;">
This is an automated message from <strong>Proclee Auctions</strong>. Please do not reply.
</p>
</div></body></html>';

                // ✅ Send email
                $email_data = [
                    'toid' => $user['email'],
                    'name' => $user['name'],
                    'subject' => 'New Auctions Matching Your Preferences',
                    'message' => $message_user,
                    'attachment' => []
                ];
                  $send_email = true;

$row = $this->db
    ->select('created_at')
    ->from('tbl_auction_alerts')
    ->where('id', $user['id'])
    ->get()
    ->row();

if ($row && !empty($row->created_at)) {
    $start_date = strtotime(date('Y-m-d', strtotime($row->created_at)));
    $today_date = strtotime(date('Y-m-d'));
    $days_diff = ($today_date - $start_date) / (60 * 60 * 24);

    // ❌ 10 din ke baad mail completely band
    if ($days_diff > 9) { $send_email = false; }
  }

if ($send_email) {
    $this->phpmailer_lib->sendmailfun($email_data);
}

               // $this->phpmailer_lib->sendmailfun($email_data);

                // Small delay between emails to prevent server overload
                usleep(50000);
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


