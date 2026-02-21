<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class LiveAuctionSubscriptionController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Load essentials
        $this->load->database();
        $this->load->library('pagination');
        $this->load->helper(['url', 'form']);

        // 🔒 Optional: add admin auth check here
        // if (!$this->session->userdata('is_superadmin')) { redirect('superadmin/login'); }
    }

    public function index()
    {
        // ---------- 1) READ FILTERS ----------
        $name       = trim($this->input->get('name', TRUE));
        $email      = trim($this->input->get('email', TRUE));
        $phone      = trim($this->input->get('phone', TRUE));
        $plan_name  = trim($this->input->get('plan_name', TRUE));
        $status     = trim($this->input->get('status', TRUE));
        $date_from  = trim($this->input->get('date_from', TRUE));
        $date_to    = trim($this->input->get('date_to', TRUE));

        if ($this->input->get('status', TRUE) === null) {$status = 'active';}

        // ---------- 2) BASE QUERY FOR COUNT ----------
        $this->db->from('tbl_live_auction_subscriptions s');
        $this->db->join('tbl_user u', 'u.id = s.user_id', 'left');

        // Apply filters (for count)
        $this->_apply_filters($name, $email, $phone, $plan_name, $status, $date_from, $date_to);

        $total_rows = $this->db->count_all_results();

        // ---------- 3) PAGINATION CONFIG ----------
        $per_page = 20;
        $page = (int) $this->input->get('page');
        if ($page < 1) { $page = 1; }
        $offset = ($page - 1) * $per_page;

        $config['base_url'] = site_url('superadmin/live_auction_subscription/index');
        $config['total_rows'] = $total_rows;
        $config['per_page'] = $per_page;

        // Use query string ?page=2&name=...
        $config['page_query_string'] = TRUE;
        $config['query_string_segment'] = 'page';

        // Bootstrap pagination styling
        $config['full_tag_open']   = '<ul class="pagination justify-content-center mt-3">';
        $config['full_tag_close']  = '</ul>';
        $config['first_link']      = 'First';
        $config['first_tag_open']  = '<li class="page-item"><span class="page-link">';
        $config['first_tag_close'] = '</span></li>';
        $config['last_link']       = 'Last';
        $config['last_tag_open']   = '<li class="page-item"><span class="page-link">';
        $config['last_tag_close']  = '</span></li>';
        $config['next_link']       = '&raquo;';
        $config['next_tag_open']   = '<li class="page-item"><span class="page-link">';
        $config['next_tag_close']  = '</span></li>';
        $config['prev_link']       = '&laquo;';
        $config['prev_tag_open']   = '<li class="page-item"><span class="page-link">';
        $config['prev_tag_close']  = '</span></li>';
        $config['cur_tag_open']    = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close']   = '</span></li>';
        $config['num_tag_open']    = '<li class="page-item"><span class="page-link">';
        $config['num_tag_close']   = '</span></li>';

        $this->pagination->initialize($config);

        // ---------- 4) ACTUAL DATA QUERY ----------
        $this->db->select('
            s.*,
            u.name   AS user_name,
            u.email  AS user_email,
            u.phone  AS user_phone
        ');
        $this->db->from('tbl_live_auction_subscriptions s');
        $this->db->join('tbl_user u', 'u.id = s.user_id', 'left');

          $this->db->join('
    (SELECT MAX(id) AS max_id 
     FROM tbl_live_auction_subscriptions 
     GROUP BY user_id, plan_name
    ) latest',
    'latest.max_id = s.id',
    'inner'
);

        $this->_apply_filters($name, $email, $phone, $plan_name, $status, $date_from, $date_to);
        $this->db->order_by('s.id', 'DESC');
        $this->db->limit($per_page, $offset);

        $query = $this->db->get();
        $subscriptions = $query->result();


        // ---------- 5) PREPARE DATA FOR VIEW ----------
        $data = [];
        $data['subscriptions'] = $subscriptions;
        $data['pagination_links'] = $this->pagination->create_links();
        $data['counting'] = $offset + 1;

        // Preserve filters in view
        $data['filters'] = [
            'name'      => $name,
            'email'     => $email,
            'phone'     => $phone,
            'plan_name' => $plan_name,
            'status'    => $status,
            'date_from' => $date_from,
            'date_to'   => $date_to,
        ];

        // Optional: static list of plans for dropdown
        $data['plan_options'] = [
            ''         => 'All Plans',
            'FREE'     => 'FREE',
            '3-Month'  => '3-Month',
            '6-Month'  => '6-Month',
            'Annual'   => 'Annual',
        ];

        $data['status_options'] = [
            ''         => 'All Status',
            'active'   => 'Active',
            'expired'  => 'Expired',
            'pending'  => 'Pending',
        ];

        // ---------- 6) LOAD VIEW ----------
        $this->load->view('superadmin/live-auction-subscription/index', $data);
    }

    /**
     * Reusable filter method for both count + data queries.
     */
    private function _apply_filters($name, $email, $phone, $plan_name, $status, $date_from, $date_to)
    {
        if ($name !== '') {
            $this->db->like('u.name', $name);
        }

        if ($email !== '') {
            $this->db->like('u.email', $email);
        }

        if ($phone !== '') {
            $this->db->like('u.phone', $phone);
        }

        if ($plan_name !== '') {
            $this->db->where('s.plan_name', $plan_name);
        }

        if ($status !== '') {
            $this->db->where('s.status', $status);
        }

        if ($date_from !== '') {
            $this->db->where('DATE(s.created_at) >=', $date_from);
        }

        if ($date_to !== '') {
            $this->db->where('DATE(s.created_at) <=', $date_to);
        }
    }
}
