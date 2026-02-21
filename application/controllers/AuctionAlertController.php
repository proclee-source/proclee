<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AuctionAlertController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Mainmodel');
        $this->load->library(['main_lib', 'form_validation', 'session', 'PHPMailer_Lib']);
        $this->load->helper(['main_helper', 'security']);
        $this->output->set_content_type('application/json');
    }

    /** Step 1: Send OTP (random + simple rate-limit) */
    public function sendOtp() {
        if (!$this->input->post()) {
            echo json_encode(['status' => false, 'message' => 'Invalid request']);
            return;
        }

        $name   = $this->input->post('name', true);
        $mobile = $this->input->post('phone', true);

        if (!$name) {
          $name = $this->session->userdata('otp_name'); // ✅ fallback
          }
        if (!preg_match('/^[0-9]{10}$/', $mobile)) {
            echo json_encode(['status' => false, 'message' => 'Enter a valid 10-digit mobile number.']);
            return;
        }

        // Simple rate-limit: allow once per 60 seconds per session
        $last = $this->session->userdata('otp_time');
        if ($last && (time() - $last) < 60) {
            echo json_encode(['status' => false, 'message' => 'Please wait before requesting another OTP.']);
            return;
        }

        $otp_code = 1;
        $this->session->set_userdata([
            'otp_code' => $otp_code,
            'otp_phone' => $mobile,
            'otp_name' => $name,
            'otp_time' => time()
        ]);

        $msg = "Hi, $otp_code is your verification code for Proclee. Thank you.";
        $send_sms = $this->main_lib->send_otp($mobile, $msg, '1707169771694706145');

        echo json_encode([
            'status' => (bool)$send_sms,
            'message' => $send_sms ? 'OTP sent successfully.' : 'Failed to send OTP. Try again.'
        ]);
    }
///////////////////resend otp

 public function resendOtp(){

    if (!$this->input->post()) {
            echo json_encode(['status' => false, 'message' => 'Invalid request']);
            return;
        }

    $name   = $this->input->post('name', true);
    $mobile = $this->input->post('phone', true);

    // ✅ Validate mobile number
    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        echo json_encode([
            'status'  => false,
            'message' => 'Enter a valid 10-digit mobile number.'
        ]);
        return;
    }

    // ✅ Rate limit: 1 request per 30 seconds
    $last = $this->session->userdata('otp_time');
    if ($last && (time() - $last) < 30) {
        echo json_encode([
            'status'  => false,
            'message' => 'Please wait 60 seconds before resending OTP.'
        ]);
        return;
    }

    // ✅ Generate NEW OTP (random 4 digit)
    $otp_code = rand(1000, 9999);

    // ✅ Store in session
    $this->session->set_userdata([
        'otp_code'  => $otp_code,
        'otp_phone' => $mobile,
        'otp_name'  => $name,
        'otp_time'  => time()
    ]);

        $msg = "Hi, $otp_code is your verification code for Proclee. Thank you.";
        $send_sms = $this->main_lib->send_otp($mobile, $msg, '1707169771694706145');

 echo json_encode([
            'status' => (bool)$send_sms,
            'message' => $send_sms ? 'OTP sent successfully.' : 'Failed to send OTP. Try again.'
        ]);

}

    /** Step 2: Verify OTP and create/update base user record */
    public function verifyOtp() {
        if (!$this->input->post()) {
            echo json_encode(['status' => false, 'message' => 'Invalid request']);
            return;
        }

        $otp_input = $this->input->post('otp', true);
        $mobile    = $this->input->post('phone', true);
        $name      = $this->input->post('name', true);

        // Basic validation
        if (empty($otp_input) || empty($mobile)) {
            echo json_encode(['status' => false, 'message' => 'Missing parameters.']);
            return;
        }

        if ($otp_input != $this->session->userdata('otp_code') || $mobile != $this->session->userdata('otp_phone')) {
            echo json_encode(['status' => false, 'message' => 'Invalid OTP']);
            return;
        }

        $this->session->set_userdata('otp_verified', true);

        // Insert or update base user record
        $exists = $this->Mainmodel->getdata('tbl_auction_alerts', ['phone' => $mobile]);
        $now = date('Y-m-d H:i:s');

        if (!$exists) {
            $insert_data = [
                'name' => $name,
                'phone' => $mobile,
                'is_phone_verified' => 1,
                'created_at' => $now,
                'updated_at' => $now
            ];
            $id = $this->Mainmodel->adddata('tbl_auction_alerts', $insert_data);
            $this->session->set_userdata('alert_record_id', $id);
        } else {
            $this->Mainmodel->updatedata('tbl_auction_alerts', ['phone' => $mobile], [
                'name' => $name,
                'is_phone_verified' => 1,
                'updated_at' => $now
            ]);
            $this->session->set_userdata('alert_record_id', $exists[0]->id);
        }

        // Clear OTP from session after successful verify
        $this->session->unset_userdata(['otp_code', 'otp_time', 'otp_phone', 'otp_name']);

        echo json_encode(['status' => true, 'message' => 'OTP verified successfully']);
    }

    /** Fetch Districts */
    public function getDistricts() {
        try {
            $districts = $this->Mainmodel->getdata('tbl_city', ['delete_status' => 2, 'st_id' => 1], 'ASC', 'name');
            echo json_encode($districts);
        } catch (Exception $e) {
            echo json_encode(['status' => false, 'message' => 'Failed to fetch districts']);
        }
    }

    /** Handle Alert Form Submission */
  public function submitForm() {
    log_message('debug', 'Session alert_record_id: ' . $this->session->userdata('alert_record_id'));
    log_message('debug', 'POST data: ' . json_encode($this->input->post()));

    if (!$this->session->userdata('otp_verified')) {
        echo json_encode(['status' => false, 'message' => 'OTP not verified']);
        return;
    }

    $this->form_validation->set_rules('name', 'Name', 'trim|required');
    $this->form_validation->set_rules('phone', 'Phone', 'trim|required|numeric|exact_length[10]');
    $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
    $this->form_validation->set_rules('district', 'District', 'trim|required');
    $this->form_validation->set_rules('price_range', 'Price Range', 'trim|required');

    if ($this->form_validation->run() == FALSE) {
        echo json_encode(['status' => false, 'message' => strip_tags(validation_errors())]);
        return;
    }

    $anywhere_in_city   = $this->input->post('anywhere_in_city') ? 1 : 0;
    $specific_locations = $this->security->xss_clean($this->input->post('specific_locations', true));

    $data = [
        'name'               => $this->input->post('name', true),
        'phone'              => $this->input->post('phone', true),
        'email'              => $this->input->post('email', true),
        'district'           => $this->input->post('district', true),
        'price_range'        => $this->input->post('price_range', true),
        'anywhere_in_city'   => $anywhere_in_city,
        'specific_locations' => $anywhere_in_city ? '' : $specific_locations,
        'updated_at'         => date('Y-m-d H:i:s')
    ];

    $record_id = $this->session->userdata('alert_record_id');
    if (!$record_id) {
        $existing = $this->Mainmodel->getdata('tbl_auction_alerts', ['phone' => $data['phone']]);
        if (!empty($existing)) $record_id = $existing[0]->id;
    }

    if ($record_id) {
        $this->Mainmodel->updatedata('tbl_auction_alerts', ['id' => $record_id], $data);
    } else {
        $record_id = $this->Mainmodel->adddata('tbl_auction_alerts', $data);
    }

    $this->session->set_userdata('alert_record_id', $record_id);

    // ✅ Save current live auctions in tbl_user_send_alerts for first-time or new preferences
    $live_auctions = $this->Mainmodel->get_live_auctions_for_user([
        'district' => $data['district'],
        'price_range' => $data['price_range'],
        'specific_locations' => $data['specific_locations'],
        'anywhere_in_city' => $data['anywhere_in_city']
    ]);

    if (!empty($live_auctions)) {
        foreach ($live_auctions as $auction) {
            // Check if already exists for this user
            $exists = $this->Mainmodel->getdata('tbl_user_auction_alerts', [
                'user_id' => $record_id,
                'auction_id' => $auction['id']
            ]);
            if (empty($exists)) {
                $this->Mainmodel->adddata('tbl_user_auction_alerts', [
                    'user_id'    => $record_id,
                    'auction_id' => $auction['id'],
                    'sent_at'    => date('Y-m-d H:i:s')
                ]);
            }
        }
    }

    $this->sendUserAlertEmail($data['phone'], $data['email']);

   echo json_encode([
    'status' => true,
    'message' => 'Subscription completed successfully'
]);

}


    /** Create Razorpay Order (keeps as-is but uses config if defined) */
    public function AlertRazorPayOrder() {
        $key_id = defined('RAZOR_PAY_KEY_ID') ? RAZOR_PAY_KEY_ID : 'rzp_live_80I63L2zqN9ZXw';
        $key_secret = defined('RAZOR_KEY_SECRET') ? RAZOR_KEY_SECRET : 'J1vSZKJ0oc7Vb383Dz953yy6';

        $amount  = $this->input->post('plan_amount', true);
        $phone   = $this->input->post('phone', true);
        $email   = $this->input->post('email', true);
        $plan    = $this->input->post('plan_type', true);
        $receipt = uniqid('auction_alerts_');

        $fields = [
            "amount" => (float)$amount * 100,
            "currency" => "INR",
            "receipt" => $receipt,
            "payment_capture" => 1,
            "notes" => ["phone" => $phone, "email" => $email, "plan" => $plan]
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.razorpay.com/v1/orders');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERPWD, $key_id . ':' . $key_secret);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

        $response = curl_exec($ch);
        $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($response === false || $http_status < 200 || $http_status >= 300) {
            echo json_encode(['status' => 0, 'message' => 'Failed to create Razorpay order']);
            return;
        }

        $order = json_decode($response, true);
        echo json_encode(['status' => 1, 'id' => $order['id'], 'amount' => $order['amount'], 'currency' => $order['currency']]);
    }

    /**
     * Payment Success - subscription logic
     * - Accepts phone/email from frontend as phone/email OR user_phone/user_email (fallback)
     * - Normalizes areas to array + JSON
     * - Proper plan duration mapping
     * - Extends active subscription or creates new when expired / not found
     * - Wraps DB writes in transaction
     * - Optional Razorpay signature verification
     */
    public function paymentSuccess() {
        // read params (support both naming variants)
        $orderId     = $this->input->post('razorpay_order_id', true);
        $paymentId   = $this->input->post('razorpay_payment_id', true);
        $signature   = $this->input->post('razorpay_signature', true); // optional
        $phone       = $this->input->post('phone', true) ?: $this->input->post('user_phone', true);
        $email       = $this->input->post('email', true) ?: $this->input->post('user_email', true);
        $district    = $this->input->post('district', true);
        $areas_input = $this->input->post('areas', true) ?: $this->input->post('specific_locations', true);
        $plan_type   = $this->input->post('plan_type', true);
        $plan_amount = $this->input->post('plan_amount', true);

        if (empty($orderId) || empty($paymentId) || empty($phone) || empty($district) || empty($plan_type)) {
            echo json_encode(['status' => false, 'message' => 'Missing required parameters.']);
            return;
        }

        // Optional: verify Razorpay signature if provided and secret available
        if (!empty($signature)) {
            $key_secret = defined('RAZOR_KEY_SECRET') ? RAZOR_KEY_SECRET : null;
            if ($key_secret) {
                $payload = $orderId . '|' . $paymentId;
                $expected = hash_hmac('sha256', $payload, $key_secret);
                if (!hash_equals($expected, $signature)) {
                    echo json_encode(['status' => false, 'message' => 'Invalid payment signature.']);
                    return;
                }
            }
        }

        // Normalize areas to array
        $areas_arr = [];
        if (is_array($areas_input)) {
            $areas_arr = array_values($areas_input);
        } elseif (is_string($areas_input) && trim($areas_input) !== '') {
            $areas_arr = array_values(array_filter(array_map('trim', explode(',', $areas_input))));
        }
        $areas_json = json_encode($areas_arr);

        // Plan duration mapping (in months)
        $months_map = [
            'monthly' => 1,
            'quarterly' => 3,
            'halfyearly' => 6,
            'yearly' => 12
        ];

        $unlock_map = [
    'monthly' => 3,
    'quarterly' => 7,
    'halfyearly' => 10,
    'yearly' => 25
];

$free_unlocks_for_plan = isset($unlock_map[$plan_type]) ? $unlock_map[$plan_type] : 0;

        $months = isset($months_map[$plan_type]) ? $months_map[$plan_type] : 1;

        $now = date('Y-m-d H:i:s');

        // Start DB transaction
        $this->db->trans_begin();

        // Find existing active subscription for user + district
        $existing = $this->db->from('tbl_auction_alert_subscriptions')
            ->where([
                'user_phone' => $phone,
                'user_email' => $email,
                'district'   => $district,
                'status'     => 'active'
            ])->limit(1)->get()->row_array();

        if ($existing) {
            // Determine if still valid
            $existing_valid_until_ts = strtotime($existing['valid_until']);
            $now_ts = time();

            if ($existing_valid_until_ts > $now_ts) {
                // Active -> extend from existing.valid_until
                $new_valid_until = date('Y-m-d H:i:s', strtotime($existing['valid_until'] . " +$months months"));

                $this->Mainmodel->updatedata('tbl_auction_alert_subscriptions', ['id' => $existing['id']], [
                    'areas_json'          => $areas_json,
                    'valid_until'         => $new_valid_until,
                    'razorpay_order_id'   => $orderId,
                    'razorpay_payment_id' => $paymentId,
                    'plan_type'           => $plan_type,
                    'plan_amount'         => $plan_amount,
                    'updated_at'          => $now
                ]);

        if ($free_unlocks_for_plan > 0) {
        $this->db->set('free_unlocks', 'free_unlocks + '.$free_unlocks_for_plan, FALSE);
        $this->db->where('id', $existing['id']);
        $this->db->update('tbl_auction_alert_subscriptions');
        }
                $result_valid_until = $new_valid_until;
            } else {
                // Expired -> create a new record (fresh validity)
                $valid_from  = $now;
                $valid_until = date('Y-m-d H:i:s', strtotime("+$months months"));

                $this->Mainmodel->adddata('tbl_auction_alert_subscriptions', [
                    'user_phone'          => $phone,
                    'user_email'          => $email,
                    'district'            => $district,
                    'areas_json'          => $areas_json,
                    'valid_from'          => $valid_from,
                    'valid_until'         => $valid_until,
                    'razorpay_order_id'   => $orderId,
                    'razorpay_payment_id' => $paymentId,
                    'plan_type'           => $plan_type,
                    'plan_amount'         => $plan_amount,
                    'status'              => 'active',
                    'created_at'          => $now,
                    'updated_at'          => $now,
                    'free_unlocks'        => $free_unlocks_for_plan,
                    'used_free_unlocks'   => 0,
                ]);
                $result_valid_until = $valid_until;
            }
        } else {
            // No existing active subscription -> create new
            $valid_from  = $now;
            $valid_until = date('Y-m-d H:i:s', strtotime("+$months months"));

            $this->Mainmodel->adddata('tbl_auction_alert_subscriptions', [
                'user_phone'          => $phone,
                'user_email'          => $email,
                'district'            => $district,
                'areas_json'          => $areas_json,
                'valid_from'          => $valid_from,
                'valid_until'         => $valid_until,
                'razorpay_order_id'   => $orderId,
                'razorpay_payment_id' => $paymentId,
                'plan_type'           => $plan_type,
                'plan_amount'         => $plan_amount,
                'status'              => 'active',
                'created_at'          => $now,
                'updated_at'          => $now,
                'free_unlocks'        => $free_unlocks_for_plan,  
                'used_free_unlocks'   => 0   
            ]);
            $result_valid_until = $valid_until;
        }

        // Update or insert user prefs
        $pref = $this->db->from('tbl_auction_alert_user_prefs')
            ->where([
                'user_phone' => $phone,
                'user_email' => $email,
                'district'   => $district
            ])->limit(1)->get()->row_array();

        if ($pref) {
            $this->Mainmodel->updatedata('tbl_auction_alert_user_prefs', ['id' => $pref['id']], [
                'areas_json' => $areas_json,
                'updated_at' => $now
            ]);
        } else {
            $this->Mainmodel->adddata('tbl_auction_alert_user_prefs', [
                'user_phone' => $phone,
                'user_email' => $email,
                'district'   => $district,
                'areas_json' => $areas_json,
                'created_at' => $now,
                'updated_at' => $now
            ]);
        }

        // Commit or rollback
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo json_encode(['status' => false, 'message' => 'Database error while processing subscription.']);
            return;
        } else {
            $this->db->trans_commit();
        }
    
// Send confirmation email AND sync session identity
if ($this->isSubscriptionActive($phone, $email, $district)) {

    // 🔥 IMPORTANT: Sync login session with subscription email & phone
    $this->session->set_userdata('userLoginEmail', $email);
    $this->session->set_userdata('mobile', $phone);

    $this->sendUserAlertEmail($phone, $email);
}


        echo json_encode([
            'status' => true,
            'message' => 'Subscription processed successfully',
            'district' => $district,
            'areas' => $areas_arr,
            'valid_until' => $result_valid_until
        ]);
    }

    /** Helper: Check if user has valid subscription (optionally by district) */
    private function isSubscriptionActive($phone, $email, $district = null) {
        $now = date('Y-m-d H:i:s');
        $this->db->from('tbl_auction_alert_subscriptions')
            ->where([
                'user_phone' => $phone,
                'user_email' => $email,
                'status'     => 'active'
            ])
            ->where('valid_until >', $now);
        if ($district) $this->db->where('district', $district);
        return $this->db->limit(1)->get()->num_rows() > 0;
    }

    /** Send user notification email (unchanged layout) */
    private function sendUserAlertEmail($phone, $email) {
        $this->load->library('PHPMailer_Lib');
        $this->load->helper('main_helper');

        // Fetch user details
        $user = $this->Mainmodel->fetchRow('tbl_auction_alerts', [
            'phone' => $phone,
            'email' => $email
        ]);

        if (!$user) return;

        // Fetch live auctions for the user (your model method)
        $live_auctions = $this->Mainmodel->get_live_auctions_for_user($user);

        // Build email HTML (kept same as you provided)
        $message_user = '<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; font-size:12px; color:#333; margin:0; padding:0;">
  <div style="width:100%; max-width:650px; margin:10px auto; padding:10px;">
    <p style="margin:0 0 8px 0; font-size:13px;">Hello '.htmlspecialchars($user['name']).',</p>
    <p style="margin:0 0 10px 0; font-size:12px;">Here are the live auctions matching your preferences:</p>

    <table style="width:100%; border-collapse:collapse; font-size:12px; border:1px solid #ddd;" cellpadding="6" cellspacing="0">
      <thead>
        <tr style="background:#004080; color:#ffffff;">
          <th style="text-align:center; width:6%; padding:6px; font-weight:600;">S.No</th>
          <th style="text-align:left; width:50%; padding:6px; font-weight:600;">Address</th>
          <th style="text-align:right; width:14%; padding:6px; font-weight:600;">Reserve Amount</th>
          <th style="text-align:center; width:15%; padding:6px; font-weight:600;">Auction Date</th>
          <th style="text-align:center; width:15%; padding:6px; font-weight:600;">Action</th>
        </tr>
      </thead>
      <tbody>';

        if (!empty($live_auctions)) {
            $i = 1;
            foreach ($live_auctions as $auction) {
                $row_bg = ($i % 2 == 0) ? '#ffffff' : '#f9f9f9';
                $formatted_amt = formatIndianNumber($auction['reserved_auction_amt']);
                $message_user .= '<tr style="background:'.$row_bg.'; vertical-align:middle;">
                    <td style="text-align:center; padding:6px;">'.$i.'</td>
                    <td style="padding:6px; word-wrap:break-word; max-width:300px;">'.htmlspecialchars($auction['address']).'</td>
                    <td style="text-align:right; padding:6px; white-space:nowrap;">₹ '.$formatted_amt.'</td>
                    <td style="text-align:center; padding:6px; white-space:nowrap;">'.date("d M Y", strtotime($auction['finaldate_auction'])).'</td>
                    <td style="text-align:center; padding:6px;">
                      <a href="https://www.proclee.com/welcome/live_auctions" target="_blank" style="color:#004080; text-decoration:none; font-weight:600;">
                        Visit
                      </a>
                    </td>
                </tr>';
                $i++;
            }
        } else {
            $message_user .= '<tr>
                <td colspan="5" style="padding:8px; text-align:center;">No live auctions currently match your preferences.</td>
            </tr>';
        }

        $message_user .= '</tbody>
    </table>';

     $unsubscribe_url = base_url("AuctionAlertController/unsubscribe_auction_alert?phone=".urlencode($user['phone'])."&email=".urlencode($user['email']));
        $message_user .= '<div style="text-align:center; margin-top:10px;"><a href="https://www.proclee.com/welcome/live_auctions" style="display:inline-block; padding:10px 16px; background:#0A475F; color:#fff; text-decoration:none; border-radius:5px; font-size:12px;">View All Live Auctions</a></div>
         <p>You’re receiving this email because you subscribed to Proclee Auction Alerts.</p>';

       $message_user .= ' <p> If you no longer wish to receive these emails, unsubscribe here.</p>
        <div style="text-align:center; margin-top:10px;"><a href="'.$unsubscribe_url.'" target="_blank"
     style="display:inline-block; padding:10px 16px; background:#dc3545; color:#fff; text-decoration:none; border-radius:5px; font-size:12px;">Unsubscribe</a></div>';

    $message_user .= ' <p style="margin:10px 0 0 0; font-size:12px;">Thank you for subscribing to our auction alerts.</p>
    <p style="margin:8px 0 0 0; font-size:11px; color:#777; text-align:center;">
      This is an automated message from <strong>Proclee Auctions</strong>. Please do not reply.
    </p>
  </div>
</body>
</html>';

        // Send to user
        $email_data_user = [
            "toid"       => $user['email'],
            "name"       => $user['name'],
            "subject"    => "Live Auctions Matching Your Preferences",
            "message"    => $message_user,
            "attachment" => []
        ];
        $this->phpmailer_lib->sendmailfun($email_data_user);

        // Send to admin
        //$admin_email = "info@proclee.com";
        $admin_email = "urvashirathoure2000@gmail.com";
        $message_admin = '<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; font-size:12px; color:#333; margin:0; padding:0;">
  <div style="width:100%; max-width:650px; margin:10px auto; padding:10px;">
    <h3 style="margin-bottom:8px;">New Auction Alert Activity</h3>
    <p><b>User Details:</b></p>
    <p>
      Name: '.htmlspecialchars($user['name']).'<br>
      Phone: '.htmlspecialchars($user['phone']).'<br>
      Email: '.htmlspecialchars($user['email']).'<br>
      District: '.htmlspecialchars($user['district']).'<br>
      Price Range: '.htmlspecialchars($user['price_range']).'<br>
      Specific Locations: '.htmlspecialchars($user['specific_locations']).'
    </p>

    <p style="margin:10px 0; font-weight:600;">Live Auctions Sent:</p>
    '.$message_user.'
  </div>
</body>
</html>';

        $email_data_admin = [
            "toid"       => $admin_email,
            "name"       => "Admin",
            "subject"    => "User Auction Alert Notification",
            "message"    => $message_admin,
            "attachment" => []
        ];
        $this->phpmailer_lib->sendmailfun($email_data_admin);
    }



        public function check_free_auction_payment_limit()
    {
        $user_id    = $this->session->userdata('userLoginID');
        $user_email = $this->session->userdata('userLoginEmail');
        $user_phone = $this->session->userdata('mobile');

        if (!$user_id) {
            echo json_encode(['status' => 'error', 'message' => 'Please login first']);
            return;
        }

        $now = date('Y-m-d H:i:s');

        // Begin transaction
        $this->db->trans_begin();

        // Get active subscription for user
        $sql = "SELECT * FROM tbl_auction_alert_subscriptions
                WHERE user_email = ?
                AND status = 'active'
                AND valid_from <= ?
                AND valid_until >= ?
                ORDER BY id DESC
                LIMIT 1
                FOR UPDATE";

        $query = $this->db->query($sql, [$user_email, $now, $now]);
        $sub = $query->row();

        if (!$sub) {
            $this->db->trans_complete();
            echo json_encode(['status' => 'error', 'message' => 'No active subscription']);
            return;
        }

        $free = (int)$sub->free_unlocks;
        $used = (int)$sub->used_free_unlocks;

        if ($used >= $free) {
            $this->db->trans_complete();
            echo json_encode(['status' => 'error', 'message' => 'free unlock limit reached']);
            return;
        }

        // increase used count
        $this->db->set('used_free_unlocks', 'used_free_unlocks + 1', FALSE);
        $this->db->where('id', $sub->id);
        $this->db->update('tbl_auction_alert_subscriptions');

        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            echo json_encode(['status' => 'error', 'message' => 'DB error']);
            return;
        }

        $this->db->trans_commit();

        echo json_encode([
            'status' => 'success',
            'used' => $used + 1,
            'limit' => $free,
            'subscription_id' => $sub->id
        ]);
    }

/////////////////aftrer subscription form
public function submitFormSubcription()
{
    log_message('debug', 'POST data: ' . json_encode($this->input->post()));

    if (!$this->session->userdata('otp_verified')) {
        echo json_encode(['status' => false, 'message' => 'OTP not verified']);
        return;
    }

    // ✅ Validation
    $this->form_validation->set_rules('name', 'Name', 'trim|required');
    $this->form_validation->set_rules('phone', 'Phone', 'trim|required|numeric|exact_length[10]');
    $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
    $this->form_validation->set_rules('district', 'District', 'trim|required');
    $this->form_validation->set_rules('price_range', 'Price Range', 'trim|required');

    // ✅ REQUIRED (because payment already done)
    $this->form_validation->set_rules('plan_type', 'Plan Type', 'trim|required');
    $this->form_validation->set_rules('plan_amount', 'Plan Amount', 'trim|required');
    $this->form_validation->set_rules('valid_from', 'Valid From', 'trim|required');
    $this->form_validation->set_rules('valid_until', 'Valid Until', 'trim|required');

    if ($this->form_validation->run() == FALSE) {
        echo json_encode(['status' => false, 'message' => strip_tags(validation_errors())]);
        return;
    }

    $now = date('Y-m-d H:i:s');

    // ✅ Inputs
    $name = $this->input->post('name', true);
    $phone = $this->input->post('phone', true);
    $email = $this->input->post('email', true);
    $district = $this->input->post('district', true);
    $price_range = $this->input->post('price_range', true);

    $anywhere_in_city = $this->input->post('anywhere_in_city') ? 1 : 0;
    $specific_locations = $this->security->xss_clean($this->input->post('specific_locations', true));

    $orderId = $this->input->post('razorpay_order_id', true);
    $paymentId = $this->input->post('razorpay_payment_id', true);
    $plan_type = $this->input->post('plan_type', true);
    $plan_amount = $this->input->post('plan_amount', true);

    $valid_from = $this->input->post('valid_from', true);
    $valid_until = $this->input->post('valid_until', true);

    // ✅ Areas JSON
    $areas_arr = [];
    if ($anywhere_in_city == 1) {
        $areas_arr = [];
    } else {
        if (!empty($specific_locations)) {
            $areas_arr = array_values(array_filter(array_map('trim', explode(',', $specific_locations))));
        }
    }
    $areas_json = json_encode($areas_arr);

    // ✅ Data save
    $data = [
        'user_name' => $name,
        'user_phone' => $phone,
        'user_email' => $email,
        'district' => $district,
        'price_range' => $price_range,
        'areas_json' => $areas_json,
        'valid_from' => $valid_from,
        'valid_until' => $valid_until,
        'razorpay_order_id' => $orderId,
        'razorpay_payment_id' => $paymentId,
        'plan_type' => $plan_type,
        'plan_amount' => $plan_amount,
        'status' => 'active',
        'anywhere_in_city' => $anywhere_in_city,
        //'used_free_unlocks' => 0,
        'updated_at' => $now
    ];

    // ✅ Update / insert subscription
    $existing = $this->db->from('tbl_auction_alert_subscriptions')
        ->where(['user_phone' => $phone, 'district' => $district])
        ->limit(1)->get()->row_array();

    if ($existing) {
        $this->Mainmodel->updatedata('tbl_auction_alert_subscriptions', ['id' => $existing['id']], $data);
    } else {
        $data['created_at'] = $now;
        $this->Mainmodel->adddata('tbl_auction_alert_subscriptions', $data);
    }





    // ✅ Send mail immediately (first mail after form submit)
    $this->sendUserAlertEmail_s($phone, $email);

    echo json_encode([
        'status' => true,
        'message' => 'Subscription preferences saved successfully'
    ]);
}

  private function sendUserAlertEmail_s($phone, $email) {
        $this->load->library('PHPMailer_Lib');
        $this->load->helper('main_helper');

        // Fetch user details
        $user = $this->Mainmodel->fetchRow('tbl_auction_alert_subscriptions', [
            'user_phone' => $phone,
            'user_email' => $email
        ]);

        if (!$user) return;

        // Fetch live auctions for the user (your model method)
        $live_auctions = $this->Mainmodel->get_live_auctions_for_user($user);

        // Build email HTML (kept same as you provided)
        $message_user = '<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; font-size:12px; color:#333; margin:0; padding:0;">
  <div style="width:100%; max-width:650px; margin:10px auto; padding:10px;">
    <p style="margin:0 0 8px 0; font-size:13px;">Hello '.htmlspecialchars($user['user_name']).',</p>
    <p style="margin:0 0 10px 0; font-size:12px;">Here’s your latest update on property auctions matching your saved preferences.</p>

    <table style="width:100%; border-collapse:collapse; font-size:12px; border:1px solid #ddd;" cellpadding="6" cellspacing="0">
      <thead>
        <tr style="background:#004080; color:#ffffff;">
          <th style="text-align:center; width:6%; padding:6px; font-weight:600;">S.No</th>
          <th style="text-align:left; width:50%; padding:6px; font-weight:600;">Address</th>
          <th style="text-align:right; width:14%; padding:6px; font-weight:600;">Reserve Amount</th>
          <th style="text-align:center; width:15%; padding:6px; font-weight:600;">Auction Date</th>
          <th style="text-align:center; width:15%; padding:6px; font-weight:600;">Action</th>
        </tr>
      </thead>
      <tbody>';

        if (!empty($live_auctions)) {
            $i = 1;
            foreach ($live_auctions as $auction) {
                $row_bg = ($i % 2 == 0) ? '#ffffff' : '#f9f9f9';
                $formatted_amt = formatIndianNumber($auction['reserved_auction_amt']);
                $message_user .= '<tr style="background:'.$row_bg.'; vertical-align:middle;">
                    <td style="text-align:center; padding:6px;">'.$i.'</td>
                    <td style="padding:6px; word-wrap:break-word; max-width:300px;">'.htmlspecialchars($auction['address']).'</td>
                    <td style="text-align:right; padding:6px; white-space:nowrap;"><b>₹ '.$formatted_amt.'</b></td>
                    <td style="text-align:center; padding:6px; white-space:nowrap;">'.date("d M Y", strtotime($auction['finaldate_auction'])).'</td>
                    <td style="text-align:center; padding:6px;">
                      <a href="https://www.proclee.com/welcome/live_auctions" target="_blank" style="color:#004080; text-decoration:none; font-weight:600;">
                        Visit
                      </a>
                    </td>
                </tr>';
                $i++;
            }
        } else {
            $message_user .= '<tr>
                <td colspan="5" style="padding:8px; text-align:center;">No new auctions were added since your last update.<br>
We’re continuously monitoring new listings and will notify you as soon as something matches</td>
            </tr>';
        }

        $message_user .= '</tbody>
    </table>';

    $unsubscribe_url = base_url("AuctionAlertController/unsubscribe_auction_alert?phone=".urlencode($user['user_phone'])."&email=".urlencode($user['user_email']));
        $message_user .= '<div style="text-align:center; margin-top:10px;"><a href="https://www.proclee.com/welcome/live_auctions" style="display:inline-block; padding:10px 16px; background:#0A475F; color:#fff; text-decoration:none; border-radius:5px; font-size:12px;">View All Live Auctions</a></div>
        <p>You’re receiving this email because you subscribed to Proclee Auction Alerts.</p>';
       $message_user .= ' <p> If you no longer wish to receive these emails, unsubscribe here.</p>
        <div style="text-align:center; margin-top:10px;"><a href="'.$unsubscribe_url.'" target="_blank"
     style="display:inline-block; padding:10px 16px; background:#dc3545; color:#fff; text-decoration:none; border-radius:5px; font-size:12px;">Unsubscribe</a></div>';

   $message_user .= '<p style="margin:10px 0 0 0; font-size:12px;">Thank you for subscribing to our auction alerts.</p>
    <p style="margin:8px 0 0 0; font-size:11px; color:#777; text-align:center;">
      This is an automated message from <strong>Proclee Auctions</strong>. Please do not reply.
    </p>
  </div>
</body>
</html>';

        // Send to user
        $email_data_user = [
            "toid"       => $user['user_email'],
            "name"       => $user['user_name'],
            "subject"    => "Live Auctions Matching Your Preferences",
            "message"    => $message_user,
            "attachment" => []
        ];
        $this->phpmailer_lib->sendmailfun($email_data_user);

        // Send to admin
        $admin_email = "info@proclee.com";
        $message_admin = '<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; font-size:12px; color:#333; margin:0; padding:0;">
  <div style="width:100%; max-width:650px; margin:10px auto; padding:10px;">
    <h3 style="margin-bottom:8px;">New Auction Alert Activity</h3>
    <p><b>User Details:</b></p>
    <p>
      Name: '.htmlspecialchars($user['user_name']).'<br>
      Phone: '.htmlspecialchars($user['user_phone']).'<br>
      Email: '.htmlspecialchars($user['user_email']).'<br>
      District: '.htmlspecialchars($user['district']).'<br>
      Price Range: '.htmlspecialchars($user['price_range']).'<br>
      Specific Locations: '.htmlspecialchars($user['areas_json']).'
    </p>

    <p style="margin:10px 0; font-weight:600;">Live Auctions Sent:</p>
    '.$message_user.'
  </div>
</body>
</html>';

        $email_data_admin = [
            "toid"       => $admin_email,
            "name"       => "Admin",
            "subject"    => "User Auction Alert Notification",
            "message"    => $message_admin,
            "attachment" => []
        ];
        $this->phpmailer_lib->sendmailfun($email_data_admin);
    }

public function unsubscribe_auction_alert()
{
    $phone = $this->input->get('phone', true);
    $email = $this->input->get('email', true);

    if (empty($phone) || empty($email)) {
        echo "<script>
                alert('Invalid request.');
                window.location.href='".base_url()."';
              </script>";
        exit;
    }

    // ✅ Update only ACTIVE records
    $this->db->where('phone', $phone);
    $this->db->where('email', $email);
    $this->db->where('status', 'active');
    $this->db->update('tbl_auction_alerts', [
        'status' => 'cancelled',
        'updated_at' => date('Y-m-d H:i:s')
    ]);

    // ✅ Check updated rows
    if ($this->db->affected_rows() > 0) {
        echo "<script>
                alert('You are inactive now! Unsubscribed successfully.');
                window.location.href='".base_url()."';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Already unsubscribed or record not found.');
                window.location.href='".base_url()."';
              </script>";
        exit;
    }
}

/////////////////24/01/26
public function submitFormlandingpage() {
    log_message('debug', 'POST data: ' . json_encode($this->input->post()));


    $this->form_validation->set_rules('name', 'Name', 'trim|required');
    $this->form_validation->set_rules('phone', 'Phone', 'trim|required|numeric|exact_length[10]');
    $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
    $this->form_validation->set_rules('district', 'District', 'trim|required');

    if ($this->form_validation->run() == FALSE) {
        echo json_encode(['status' => false, 'message' => strip_tags(validation_errors())]);
        return;
    }

    $data = [
        'name'               => $this->input->post('name', true),
        'phone'              => $this->input->post('phone', true),
        'email'              => $this->input->post('email', true),
        'district'           => $this->input->post('district', true),
        'price_range'        => $this->input->post('price_range', true),
        'updated_at'         => date('Y-m-d H:i:s')
    ];

      /*  $record_id = null;

        $existing = $this->Mainmodel->getdata('tbl_auction_alerts', ['phone' => $data['phone']]);
        if (!empty($existing)){$record_id = $existing[0]->id;}
    
   if ($record_id) {
        $this->Mainmodel->updatedata('tbl_auction_alerts', ['id' => $record_id], $data);
    } else {
        $data['created_at'] = date('Y-m-d H:i:s');
        $record_id = $this->Mainmodel->adddata('tbl_auction_alerts', $data);
    }*/

    $record_id = $this->Mainmodel->adddata('tbl_auction_alerts', $data);

    // ✅ Save current live auctions in tbl_user_send_alerts for first-time or new preferences
    $live_auctions = $this->Mainmodel->get_live_auctions_for_user([
        'district' => $data['district'],
    ]);

    if (!empty($live_auctions)) {
        foreach ($live_auctions as $auction) {
            // Check if already exists for this user
            $exists = $this->Mainmodel->getdata('tbl_user_auction_alerts', [
                'user_id' => $record_id,
                'auction_id' => $auction['id']
            ]);
            if (empty($exists)) {
                $this->Mainmodel->adddata('tbl_user_auction_alerts', [
                    'user_id'    => $record_id,
                    'auction_id' => $auction['id'],
                    'sent_at'    => date('Y-m-d H:i:s')
                ]);
            }
        }
    }

    $this->sendUserAlertEmail($data['phone'], $data['email']);

   echo json_encode([
    'status' => true,
    'message' => 'Subscription completed successfully'
]);

}



}