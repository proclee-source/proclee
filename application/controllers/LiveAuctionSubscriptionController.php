<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LiveAuctionSubscriptionController extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Mainmodel'); // your model
        $this->load->library('session');
        $this->load->helper(['url','security']);
        $this->load->database();
    }

    /**
     * Ensure the FREE subscription row exists for a user.
     */
    private function ensure_free_subscription_exists($user_id) {
        if (!$user_id) return null;
        $row = $this->db->where(['user_id' => $user_id, 'plan_name' => 'FREE'])->get('tbl_live_auction_subscriptions')->row();
        if ($row) return $row;
        $data = [
            'user_id' => $user_id,
            'plan_name' => 'FREE',
            'total_unlocks' => 5,
            'is_unlimited' => 0,
            'used_unlocks' => 0,
            'valid_from' => date('Y-m-d H:i:s'),
            'valid_until' => date('Y-m-d H:i:s', strtotime('+10 years')),
            'status' => 'active',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        $this->db->insert('tbl_live_auction_subscriptions', $data);
        return $this->db->where('id', $this->db->insert_id())->get('tbl_live_auction_subscriptions')->row();
    }

    /**
     * Subscription listing UI - shows Live Auction plans
     */
    public function index() {
        // simple view - you can style as you like; view will use Razorpay flow.
        $this->load->view('front/live-auction-subscription');
    }

    /**
     * Called from frontend after Razorpay payment success to create subscription record.
     * Expects POST: plan_name, total_unlocks, amount, order_id, payment_id, duration_months
     */
    public function subscribe() {
    $this->security->xss_clean($_POST);

    $user_id = $this->session->userdata('userLoginID');
    $plan_name = $this->input->post('plan_name', TRUE);
    $total_unlocks_raw = $this->input->post('total_unlocks', TRUE);
    $is_unlimited = (int)$this->input->post('is_unlimited', TRUE);

    // Correct unlimited conversion
    $total_unlocks = $is_unlimited ? NULL : (int)$total_unlocks_raw;

    $amount = (float)$this->input->post('amount', TRUE);
    $order_id = $this->input->post('order_id', TRUE);
    $payment_id = $this->input->post('payment_id', TRUE);
    $duration = (int)$this->input->post('duration_months', TRUE);

   if (!$user_id || !$plan_name || !$order_id || !$payment_id) {
            echo json_encode(['status' => 'error', 'message' => 'Missing parameters']);
            return;
        }

      // Get latest active non-FREE subscription
$prev = $this->db->query("
    SELECT * FROM tbl_live_auction_subscriptions
    WHERE user_id = ? AND plan_name != 'FREE' AND status = 'active'
    ORDER BY valid_until DESC LIMIT 1
", [$user_id])->row();

// Set base validity dates
$valid_from  = date('Y-m-d H:i:s');
$valid_until = date('Y-m-d H:i:s', strtotime("+{$duration} months"));

// If previous subscription exists, extend validity
if ($prev) {
    $base_date = strtotime($prev->valid_until) > time()
        ? $prev->valid_until  // extend from old expiry
        : $valid_from;        // extend from today if already past

    $valid_until = date('Y-m-d H:i:s', strtotime("+{$duration} months", strtotime($base_date)));

    // Mark previous subscription as expired
    $this->db->where('id', $prev->id)->update('tbl_live_auction_subscriptions', ['status' => 'expired']);
}

// NOW CREATE DATA ARRAY AFTER VALIDITY IS FINALIZED
$data = [
    'user_id' => $user_id,
    'plan_name' => $plan_name,
    'total_unlocks' => $total_unlocks,
    'is_unlimited' => $is_unlimited,
    'used_unlocks' => 0,
    'valid_from' => $valid_from,
    'valid_until' => $valid_until, // final correct time now
    'order_id' => $order_id,
    'payment_id' => $payment_id,
    'amount' => $amount,
    'status' => 'active',
    'created_at' => date('Y-m-d H:i:s'),
    'updated_at' => date('Y-m-d H:i:s'),
];


        $insert_id = $this->Mainmodel->insertdata('tbl_live_auction_subscriptions', $data);

if ($insert_id) {
    echo json_encode([
        'status' => 'success',
        'subscription_id' => $insert_id,
        'plan_name' => $plan_name,
        'valid_from' => date('d M Y', strtotime($valid_from)),
        'valid_until' => date('d M Y', strtotime($valid_until))
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'DB error']);
}
    }

    /**
     * AJAX endpoint to consume an unlock for an auction.
     * POST: auction_id
     * Responses:
     *  - success + method_used ('free' or 'subscription')
     *  - error with method_seud = 'pay99' (means user must pay ₹99 or buy subscription)
     */
public function use_unlock() {
    $user_id = $this->session->userdata('userLoginID');
    $auction_id = (int)$this->input->post('auction_id', TRUE);

if (!$user_id) {
    // store current full URL so login redirects back correctly
    $this->session->set_userdata('firstRefererLink', $_SERVER['HTTP_REFERER']);
    echo json_encode(['status' => 'login_required', 'message' => 'Please login']);
    return;
}

    if (!$auction_id) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid auction id']);
        return;
    }

    // Ensure free subscription exists
    $this->ensure_free_subscription_exists($user_id);

    // START TRANSACTION
    $this->db->trans_begin();

    // LOCK and check duplicate
    $sqlCheck = "SELECT * FROM tbl_paid_data_auction 
                 WHERE user_id = ? AND auction_id = ? 
                 LIMIT 1 FOR UPDATE";

    $existing = $this->db->query($sqlCheck, [$user_id, $auction_id])->row();

    if ($existing) {
        $this->db->trans_commit();
        echo json_encode([
            'status' => 'success',
            'method_used' => 'already_unlocked'
        ]);
        return;
    }

        $now = date('Y-m-d H:i:s');

        // 1) Try FREE
    $sql = "SELECT * FROM tbl_live_auction_subscriptions
        WHERE user_id = ? AND plan_name = 'FREE' AND status = 'active'
        AND (valid_from IS NULL OR valid_from <= ?)
        AND (valid_until IS NULL OR valid_until >= ?)
        LIMIT 1 FOR UPDATE";

        $q = $this->db->query($sql, [$user_id, $now, $now]);
        $free = $q->row();

    if ($free && ($free->is_unlimited || (int)$free->used_unlocks < (int)$free->total_unlocks)) {
            $this->db->set('used_unlocks', 'used_unlocks + 1', FALSE);
            $this->db->where('id', $free->id);
            $this->db->update('tbl_live_auction_subscriptions');

            // insert record into tbl_paid_data_auction so your existing renderer sees it as unlocked
            $this->db->insert('tbl_paid_data_auction', [
                'user_id' => $user_id,
                'auction_id' => $auction_id,
                'payment_status' => 1,
                'status' => 1,
                'unlock_source' => 'free',
                'subscription_id' => $free->id,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                echo json_encode(['status' => 'error', 'message' => 'DB error']);
                return;
            }
            $this->db->trans_commit();
            echo json_encode(['status' => 'success', 'method_used' => 'free', 'subscription_id' => $free->id]);
            return;
        }

        // 2) Try paid subscriptions (non-FREE), ordered by nearest expiry
        $sql2 = "SELECT * FROM tbl_live_auction_subscriptions
                 WHERE user_id = ? AND status = 'active' AND plan_name != 'FREE'
                 AND (valid_from IS NULL OR valid_from <= ?) AND (valid_until IS NULL OR valid_until >= ?)
                 ORDER BY valid_until ASC
                 FOR UPDATE";
        $q2 = $this->db->query($sql2, [$user_id, $now, $now]);
        $subs = $q2->result();

        foreach ($subs as $s) {
            if ($s->is_unlimited || (int)$s->used_unlocks < (int)$s->total_unlocks) {

                $this->db->set('used_unlocks', 'used_unlocks + 1', FALSE);
                $this->db->where('id', $s->id);
                $this->db->update('tbl_live_auction_subscriptions');

                $this->db->insert('tbl_paid_data_auction', [
                    'user_id' => $user_id,
                    'auction_id' => $auction_id,
                    'payment_status' => 1,
                    'status' => 1,
                    'unlock_source' => 'subscription',
                    'subscription_id' => $s->id,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

                if ($this->db->trans_status() === FALSE) {
                    $this->db->trans_rollback();
                    echo json_encode(['status' => 'error', 'message' => 'DB error']);
                    return;
                }
                $this->db->trans_commit();
                echo json_encode(['status' => 'success', 'method_used' => 'subscription', 'subscription_id' => $s->id]);
                return;
            }
        }

        // 3) No unlock available -> instruct front-end to show pay99 or subscription purchase
        $this->db->trans_complete();
        echo json_encode(['status' => 'error', 'method_used' => 'pay99', 'message' => 'No free/subscription unlocks left. Pay ₹99 for this auction or buy a subscription.']);
    }

public function check_plan_status() {
    // Check login
    $user_id = $this->session->userdata('userLoginID');
    //print_r($user_id);
    
    if (!$user_id) {
        echo json_encode(["active" => false]);
        return;
    }
    $plan_name = $this->input->post('plan_name');
    // Load model
    $this->load->model('Mainmodel');
    // Call model function
    $isActive = $this->Mainmodel->isPlanActive($user_id, $plan_name);

    echo json_encode(["active" => $isActive]);
}



}