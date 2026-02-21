<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subscription_model extends CI_Model {
    protected $table = 'subscriptions';

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Check if user has an active subscription by email
    public function has_active_subscription($user_id) {
        if (!$user_id || !is_numeric($user_id)) {
            log_message('error', 'Invalid user_id provided: ' . var_export($user_id, true));
            return false;
        }

        log_message('debug', 'Checking active subscription for user_id: ' . $user_id);
        $this->db->select('id, status, current_end');
        $this->db->from('subscriptions');
        $this->db->where('user_id', $user_id);
        $this->db->where_in('status', ['free', 'paid', 'trial']);
        $this->db->where('current_end >', date('Y-m-d H:i:s'));
        $query = $this->db->get();

        log_message('debug', 'SQL: ' . $this->db->last_query());
        log_message('debug', 'Current Time: ' . date('Y-m-d H:i:s'));

        if ($query->num_rows() > 0) {
            $row = $query->row();
            log_message('debug', 'Found active subscription: id=' . $row->id . ', status=' . $row->status . ', current_end=' . $row->current_end);
            return true;
        } else {
            log_message('debug', 'No active subscription found for user_id: ' . $user_id);
            return false;
        }
    }

    // Get the active subscription for a user (returns row or null)
   public function get_active_subscription($user_id)
{
    $now = date('Y-m-d H:i:s');
    $this->db->where('user_id', $user_id);
    $this->db->where('current_start <=', $now);
    $this->db->where('current_end >=', $now);
    $this->db->where_in('status', ['free', 'active']); // support both

    $query = $this->db->get($this->table);

    log_message('debug', 'get_active_subscription SQL: ' . $this->db->last_query());

    $result = $query->row();

    if (!$result) {
        log_message('error', "No active subscription for user_id {$user_id} at {$now}");
    } else {
        log_message('debug', 'Active subscription record: ' . json_encode($result));
    }

    return $result;
}


    public function increment_payment_used($subscription_id, $count = 1) {
        $this->db->set('free_payment_used', 'free_payment_used + ' . (int)$count, FALSE);
        $this->db->where('id', $subscription_id);
        $this->db->update($this->table);
    }

    public function increment_certificate_used($subscription_id, $count = 1) {
        $this->db->set('free_certificate_used', 'free_certificate_used + ' . (int)$count, FALSE);
        $this->db->where('id', $subscription_id);
        $this->db->update($this->table);
    }

    // Existing methods (unchanged)
    public function get_all_plans() {
        $query = $this->db->get('plans');
        $plans = [];
        foreach ($query->result() as $row) {
            $plans[$row->id] = [
                'name' => $row->name,
                'price' => $row->price,
                'currency' => $row->currency,
                'interval' => $row->interval,
                'razorpay_plan_id' => $row->razorpay_plan_id
            ];
        }
        return $plans;
    }

    public function get_plan($plan_id) {
        $this->db->where('id', $plan_id);
        $query = $this->db->get('plans');
        if ($query->num_rows() > 0) {
            $row = $query->row();
            return [
                'name' => $row->name,
                'price' => $row->price,
                'currency' => $row->currency,
                'interval' => $row->interval,
                'razorpay_plan_id' => $row->razorpay_plan_id
            ];
        }
        return null;
    }

    public function save_free_subscription($data) {
        return $this->db->insert('subscriptions', $data);
    }

    public function get_user_by_email($email) {
        log_message('debug', 'Fetching user by email: ' . $email);
        $this->db->where('email', $email);
        $query = $this->db->get('tbl_user');
        return $query->row();
    }

    public function get_subscribed_emails() {
        $this->db->select('u.email');
        $this->db->from('subscriptions s');
        $this->db->join('tbl_user u', 's.user_id = u.id');
        $this->db->where('s.status', 'free');
        $this->db->where('s.current_end >', date('Y-m-d H:i:s'));
        $query = $this->db->get();
        return $query->result_array();
    }
    public function delete_subscription($subscription_id) {
    $this->db->where('id', $subscription_id);
    $this->db->delete($this->table);
}
public function get_subscription_by_id($id) {
    $this->db->where('id', $id);
    $query = $this->db->get($this->table);
    return $query->row();
}
 public function get_user_profile($user_id) {
        $this->db->select('u.id, u.name, u.email, u.phone, u.city_id, u.state_id, c.name as city_name, s.st_name as state_name');
        $this->db->from('tbl_user u');
        $this->db->join('tbl_city c', 'u.city_id = c.cid', 'left');
        $this->db->join('tbl_state s', 'u.state_id = s.st_id', 'left');
        $this->db->where('u.id', $user_id);
        $this->db->where('u.status', '1'); // Only active users
        $query = $this->db->get();
        
        return $query->row_array(); // Return single row as array
    }

    // Fetch subscription data by user_id
    public function get_user_subscription($user_id) {
        $this->db->select('s.id, s.plan_id, s.razorpay_subscription_id, s.status, s.current_start, s.current_end, s.free_payment_limit, s.free_payment_used, s.free_certificate_limit, s.free_certificate_used, p.name as plan_name');
        $this->db->from('subscriptions s');
        $this->db->join('plans p', 's.plan_id = p.id', 'left');
        $this->db->where('s.user_id', $user_id);
        $this->db->where_in('s.status', ['active', 'free']); // Include both 'active' and 'free' statuses
        $this->db->where('s.current_end >=', date('Y-m-d H:i:s')); // Ensure subscription is not expired
        $query = $this->db->get();
        
        $result = $query->row_array();
        log_message('debug', 'Subscription query result for user_id=' . $user_id . ': ' . print_r($result, true));
        return $result;
    }

   


}