<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subscription extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Subscription_model');
        $this->load->library('session');
        if (!$this->session->userdata('userLoginEmail')) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Please log in to subscribe']));
            return;
        }
    }

    public function subscribe() {
        // Debug: Log POST data
        log_message('debug', 'POST Data: ' . print_r($this->input->post(), true));
        $input = json_decode(file_get_contents('php://input'), true);

        // Get email from session
        // $email = $this->session->userdata('userLoginEmail') ?: 'amanrajput79654@gmail.com';
        $email = $this->session->userdata('userLoginEmail') ?: $input['email'] ?? null;

        if (!$email) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'User not logged in or email not found in session']));
            return;
        }

        // Get user_id from tbl_user based on email
        $user = $this->Subscription_model->get_user_by_email($email);
        if (!$user) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'User not found']));
            return;
        }

        // Get plan_id from POST
       $plan_id = $input['plan_id'] ?? null;
    if (!$plan_id) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Plan ID is required']));
        return;
    }

        // Verify plan exists
        $plan = $this->Subscription_model->get_plan($plan_id);
        if (!$plan) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Invalid plan selected']));
            return;
        }

        // Check if user already has an active subscription
        $this->db->where('user_id', $user->id);
        $this->db->where('status', 'free');
        $this->db->where('current_end >', date('Y-m-d H:i:s'));
        $query = $this->db->get('subscriptions');
        if ($query->num_rows() > 0) {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'You already have an active subscription']));
            return;
        }

        $certificate_limits = [
    1 => 1,   // Starter
    2 => 3,   // Silver
    3 => 5,   // Golden
    4 => 10   // Platinum
];
$free_certificate_limit = isset($certificate_limits[$plan_id]) ? $certificate_limits[$plan_id] : 0;

$data = [
    // ...existing fields...
    'free_certificate_limit' => $free_certificate_limit,
    'free_certificate_used' => 0
];
        // Prepare subscription data
        $plan_limits = [
            1 => 4,   // Starter
            2 => 10,  // Silver
            3 => 20,  // Golden
            4 => 40   // Platinum
        ];
        $free_payment_limit = isset($plan_limits[$plan_id]) ? $plan_limits[$plan_id] : 0;
$current_start = date('Y-m-d H:i:s');

// Calculate current_end based on plan
$months = 1; // default for Starter
if ($plan_id == 2) $months = 3;
elseif ($plan_id == 3) $months = 6;
elseif ($plan_id == 4) $months = 12;
$razorpay_payment_id = $this->input->post('razorpay_payment_id'); 
$current_end = date('Y-m-d H:i:s', strtotime("+$months months"));


        $data = [
    'user_id' => $user->id,
    'plan_id' => $plan_id,
    'razorpay_subscription_id' => $razorpay_payment_id ? $razorpay_payment_id : '', // Save payment id
    'status' => 'free',
    'current_start' => $current_start,
    'current_end' => $current_end,
    'created_at' => date('Y-m-d H:i:s'),
    'updated_at' => date('Y-m-d H:i:s'),
    'free_payment_limit' => $free_payment_limit,
    'free_payment_used' => 0,
    'free_certificate_limit' => $free_certificate_limit,
    'free_certificate_used' => 0
];

        $result = $this->Subscription_model->save_free_subscription($data);

        if ($result) {
            // Save free payment limit in session for this user
            $this->session->set_userdata('free_payment_limit', $free_payment_limit);
            $this->session->set_userdata('free_payment_used', 0);
            // Log email for tracking
            log_message('debug', 'Free subscription created for email: ' . $email . ', Plan: ' . $plan['name']);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'success', 'message' => 'Subscribed to ' . $plan['name'] . ' successfully']));
        } else {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Could not save subscription']));
        }
    }

    // New method to get subscribed email IDs
    public function get_subscribed_emails() {
        $emails = $this->Subscription_model->get_subscribed_emails();
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'success', 'emails' => $emails]));
    }
 public function increment_free_payment_used()
{
    $this->load->model('Subscription_model');

    // Parse JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    log_message('debug', 'Raw Input: ' . file_get_contents('php://input'));
    log_message('debug', 'Parsed Input: ' . print_r($input, true));

    // Get email or user_id from session or input
    $email = $this->session->userdata('userLoginEmail') ?: $input['email'] ?? null;
    $user_id = $input['user_id'] ?? null; // Use user_id if provided
    if (!$user_id && $email) {
        $user = $this->Subscription_model->get_user_by_email($email);
        $user_id = $user ? $user->id : null;
    }
    if (!$user_id) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Please log in or provide a valid user ID']));
        return;
    }

    // Get active subscription
    $subscription = $this->Subscription_model->get_active_subscription($user_id);
    if (!$subscription) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'No active subscription found']));
        return;
    }

    // Check limit
    if ($subscription->free_payment_used >= $subscription->free_payment_limit) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'You have reached your free unlock limit. Please upgrade your plan.']));
        return;
    }

    // Increment
    $this->Subscription_model->increment_payment_used($subscription->id);

    // Fetch updated subscription
    $updated = $this->Subscription_model->get_subscription_by_id($subscription->id);

    // Check if both limits are reached
    if (
        $updated->free_payment_used >= $updated->free_payment_limit &&
        $updated->free_certificate_used >= $updated->free_certificate_limit
    ) {
        $this->Subscription_model->delete_subscription($updated->id);
    }

    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'status' => 'success',
            'used' => $updated->free_payment_used,
            'limit' => $updated->free_payment_limit
        ]));
}
// ...existing code...

public function increment_free_certificate_used()
{
    $this->load->model('Subscription_model');

    // Parse JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    log_message('debug', 'Raw Input: ' . file_get_contents('php://input'));
    log_message('debug', 'Parsed Input: ' . print_r($input, true));

    // Get user_id from session or input
    $email = $this->session->userdata('userLoginEmail') ?: $input['email'] ?? null;
    $user_id = $input['user_id'] ?? null; // Direct user_id from JSON
    if (!$user_id && $email) {
        $user = $this->Subscription_model->get_user_by_email($email);
        $user_id = $user ? $user->id : null;
    }
    if (!$user_id) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Please log in or provide a valid user ID']));
        return;
    }

    // Get active subscription
    $subscription = $this->Subscription_model->get_active_subscription($user_id);
    if (!$subscription) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'No active subscription found']));
        return;
    }

    // Check certificate limit
    if ($subscription->free_certificate_used >= $subscription->free_certificate_limit) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'You have reached your free certificate unlock limit. Please upgrade your plan.']));
        return;
    }

    // Increment
    $this->Subscription_model->increment_certificate_used($subscription->id);

    // Fetch updated subscription directly from DB (not from cache)
    $updated = $this->Subscription_model->get_subscription_by_id($subscription->id);

    // Check if both limits are reached
    if (
        $updated->free_payment_used >= $updated->free_payment_limit &&
        $updated->free_certificate_used >= $updated->free_certificate_limit
    ) {
        $this->Subscription_model->delete_subscription($updated->id);
    }

    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'status' => 'success',
            'used' => $updated->free_certificate_used,
            'limit' => $updated->free_certificate_limit
        ]));
}
public function check_free_certificate_limit()
{
    $this->load->model('Subscription_model');

    // Parse JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    log_message('debug', 'Raw Input: ' . file_get_contents('php://input'));
    log_message('debug', 'Parsed Input: ' . print_r($input, true));

    // Get user_id from session or input
    $email = $this->session->userdata('userLoginEmail') ?: $input['email'] ?? null;
    $user_id = $input['user_id'] ?? null; // Direct user_id from JSON
    if (!$user_id && $email) {
        $user = $this->Subscription_model->get_user_by_email($email);
        $user_id = $user ? $user->id : null;
    }
    if (!$user_id) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'Please log in or provide a valid user ID']));
        return;
    }

    // Get active subscription
    $subscription = $this->Subscription_model->get_active_subscription($user_id);
    if (!$subscription) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'No active subscription found']));
        return;
    }

    // Check certificate limit
    if ($subscription->free_certificate_used >= $subscription->free_certificate_limit) {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => 'error', 'message' => 'You have reached your free certificate unlock limit. Please upgrade your plan.']));
        return;
    }

    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode([
            'status' => 'success',
            'used' => $subscription->free_certificate_used,
            'limit' => $subscription->free_certificate_limit
        ]));
}

    public function index()
    {
        // Assume userLoginID is set in session
        $user_id = $this->session->userdata('userLoginID');
        if (!$user_id) {
            redirect('user-login');
        }

        $subscription = $this->Subscription_model->get_active_by_user($user_id);

        $data['subscription'] = $subscription;
        $this->load->view('front/subscription_view', $data);
    }
       public function profile() {
        $user_id = $this->session->userdata('userLoginID');

        // Fetch user profile data
        $data['user'] = $this->Subscription_model->get_user_profile($user_id);

        // Fetch subscription data
        $data['subscription'] = $this->Subscription_model->get_user_subscription($user_id);


   $data['live_subscription'] = $this->db
    ->where("user_id", $user_id)
    ->where("status", "active")
    ->where("valid_from <=", date("Y-m-d H:i:s"))
    ->where("valid_until >=", date("Y-m-d H:i:s"))
    ->order_by("valid_until", "ASC")   // earliest ending active plan
    ->limit(1)
    ->get("tbl_live_auction_subscriptions")
    ->row_array();



    // Get ALL subscription history
    $data['live_history'] = $this->db
        ->order_by("id", "DESC")
        ->get_where("tbl_live_auction_subscriptions", [
            "user_id" => $user_id,
        ])->result_array();

        // Fetch certificates data (existing)
        $data['certificates'] = $this->Mainmodel->get_certificates_by_user($user_id);





        // Fetch contact certificates with pagination
        $records_per_page = 5;
        $contact_page = $this->input->get('contact_page') ? $this->input->get('contact_page') : 1;
        $contact_page = max(1, (int)$contact_page);
        $contact_offset = ($contact_page - 1) * $records_per_page;

        $data['contact_certificates'] = $this->Mainmodel->get_contact_certificates_by_user($user_id, $records_per_page, $contact_offset);
        $data['contact_total_records'] = $this->Mainmodel->get_contact_certificates_count($user_id);
        $data['contact_total_pages'] = ceil($data['contact_total_records'] / $records_per_page);
        $data['contact_page'] = $contact_page;
        $data['contact_offset'] = $contact_offset;
        $data['records_per_page'] = $records_per_page;




        // Fetch property certificates with pagination
        $property_records_per_page = 5;
        $property_page = $this->input->get('property_page') ? $this->input->get('property_page') : 1;
        $property_page = max(1, (int)$property_page);
        $property_offset = ($property_page - 1) * $property_records_per_page;

        $data['paged_property_certificates'] = $this->Mainmodel->get_property_certificates_by_user($user_id, $property_records_per_page, $property_offset);
        $data['property_total_records'] = $this->Mainmodel->get_property_certificates_count($user_id);
        $data['property_total_pages'] = ceil($data['property_total_records'] / $property_records_per_page);
        $data['property_page'] = $property_page;
        $data['property_offset'] = $property_offset;
        $data['property_records_per_page'] = $property_records_per_page;

        // Log data for debugging
        log_message('debug', 'User Profile Data: ' . print_r($data['user'], true));
        log_message('debug', 'Subscription Data: ' . print_r($data['subscription'], true));
        log_message('debug', 'Certificates Data: ' . print_r($data['certificates'], true));
        log_message('debug', 'Contact Certificates Data: ' . print_r($data['contact_certificates'], true));
        log_message('debug', 'Property Certificates Data: ' . print_r($data['paged_property_certificates'], true));

        // Load the profile view
        $this->load->view('front/profile', $data);
    }
    
public function check_free_payment_limit()
{
    $this->load->model('Subscription_model');

    // Parse JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    log_message('debug', 'Raw Input: ' . file_get_contents('php://input'));
    log_message('debug', 'Parsed Input: ' . print_r($input, true));

    // Get user_id from session or input
    $email = $this->session->userdata('userLoginEmail') ?: $input['email'] ?? null;
    $user_id = $input['user_id'] ?? null; // Direct user_id from JSON
    if (!$user_id && $email) {
        $user = $this->Subscription_model->get_user_by_email($email);
        $user_id = $user ? $user->id : null;
    }
    if (!$user_id) {
        $response = [
            'status' => 'error',
            'message' => 'Please log in or provide a valid user ID'
        ];
        log_message('error', json_encode($response));
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
        return;
    }

    log_message('debug', "check_free_payment_limit: user_id = {$user_id}");

    // Get active subscription
    $subscription = $this->Subscription_model->get_active_subscription($user_id);
    if (!$subscription) {
        $response = [
            'status' => 'error',
            'message' => 'No active subscription found'
        ];
        log_message('error', json_encode($response));
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
        return;
    }

    log_message('debug', 'Active Subscription Found: ' . json_encode($subscription));

    // Check payment limit
    if ($subscription->free_payment_used >= $subscription->free_payment_limit) {
        $response = [
            'status' => 'error',
            'message' => 'You have reached your free unlock limit. Please upgrade your plan.'
        ];
        log_message('error', json_encode($response));
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
        return;
    }

    // Increment free_payment_used
    $this->Subscription_model->increment_payment_used($subscription->id);

    // Fetch updated subscription directly from DB
    $updated = $this->Subscription_model->get_subscription_by_id($subscription->id);

    log_message('debug', 'Updated Subscription After Increment: ' . json_encode($updated));

    // Check if both limits are reached
    if (
        $updated->free_payment_used >= $updated->free_payment_limit &&
        $updated->free_certificate_used >= $updated->free_certificate_limit
    ) {
        log_message('debug', "Both limits reached, deleting subscription id {$updated->id}");
        $this->Subscription_model->delete_subscription($updated->id);
    }

    $response = [
        'status' => 'success',
        'used' => $updated->free_payment_used,
        'limit' => $updated->free_payment_limit
    ];
    log_message('debug', json_encode($response));

    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($response));
}

}