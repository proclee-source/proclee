<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once FCPATH . 'vendor/autoload.php';

class GoogleAuth extends CI_Controller {


    
    const GOOGLE_REDIRECT_URI  = 'https://www.proclee.com/google_callback';

    public function __construct() {
        parent::__construct();
     
        $this->load->library('session');
        $this->load->helper(['url', 'security']);
        $this->load->model('Mainmodel');
        $this->load->library('form_validation');
       
        $this->load->library('main_lib');
    }


    public function google_login() {
        $client = new Google_Client();
        $client->setClientId(getenv('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(getenv('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(self::GOOGLE_REDIRECT_URI);
        $client->addScope("email");
        $client->addScope("profile");

        $auth_url = $client->createAuthUrl();
        redirect($auth_url);
    }


    public function google_callback() {
        require_once APPPATH . '../vendor/autoload.php';

        $client = new Google_Client();
        $client->setClientId(getenv('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(getenv('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(self::GOOGLE_REDIRECT_URI);
        $client->addScope('email');
        $client->addScope('profile');

        $code = $this->input->get('code', true);
        if (!$code) {
            log_message('error', 'Google callback: Missing auth code');
            $this->session->set_flashdata('msg', 'Google login failed. No code returned from Google.');
            redirect('user-login');
            return;
        }

        try {
            $token = $client->fetchAccessTokenWithAuthCode($code);

            if (isset($token['error'])) {
                log_message('error', 'Google token error: ' . json_encode($token));
                $this->session->set_flashdata('msg', 'Google login failed. Token error. Please try again.');
                redirect('user-login');
                return;
            }

            // set access token and call userinfo
            $client->setAccessToken($token['access_token']);
            $google_oauth = new Google_Service_Oauth2($client);
            $google_user = $google_oauth->userinfo->get();

            // safe extraction
          $name = $google_user->name ?? $google_user->givenName ?? explode('@', $email)[0];
$email = $google_user->email;
            if (!$email) {
                log_message('error', 'Google callback: userinfo did not return email. Payload: ' . json_encode($google_user));
                $this->session->set_flashdata('msg', 'Google login failed. Email not provided by Google.');
                redirect('user-login');
                return;
            }

            // Lookup user in DB
            $user = $this->Mainmodel->gettablerow('tbl_user', ['email' => $email]);

            if ($user) {
                // Log in existing user: create session (same keys as your site uses)
                $this->session->set_userdata('userLoginID', $user->id);
                $this->session->set_userdata('userLoginName', $user->name);
                $this->session->set_userdata('userLoginEmail', $user->email);
                $this->session->set_userdata('userLoginPhone', $user->phone ?? '');
                $this->session->set_userdata('userLoginCity', $user->city_id ?? '');
            } else {
                // Insert new user and login
                $new_user_data = [
                    'name'       => $name,
                    'email'      => $email,
                    'phone'      => '',
                    'city_id'    => '',
                    'status'     => 1,
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $this->db->insert('tbl_user', $new_user_data);
                $inserted_id = $this->db->insert_id();

                $this->session->set_userdata('userLoginID', $inserted_id);
                $this->session->set_userdata('userLoginName', $name);
                $this->session->set_userdata('userLoginEmail', $email);
                $this->session->set_userdata('userLoginPhone', '');
                $this->session->set_userdata('userLoginCity', '');
            }

            // redirect to referer or homepage
            if ($this->session->userdata('firstRefererLink')) {
                $link = $this->session->userdata('firstRefererLink');
                $this->session->unset_userdata('firstRefererLink');
                redirect(base_url($link));
            } else {
                redirect(base_url());
            }

        } catch (Exception $e) {
            log_message('error', 'Google callback exception: ' . $e->getMessage());
            $this->session->set_flashdata('msg', 'Google login failed. Please try again.');
            redirect('user-login');
        }
    }
public function user_login_register_get()
{
    // 1️⃣ Read inputs from GET parameters
    $name  = trim($this->input->get('name'));
    $email = trim($this->input->get('email'));
    $phone = trim($this->input->get('phone')) ?? '';

    // 2️⃣ Validate required fields
    if (!$name || !$email) {
        return $this->_api_response([
            'status' => false,
            'message' => 'Name and email are required',
        ], 400);
    }

    // 3️⃣ Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return $this->_api_response([
            'status' => false,
            'message' => 'Invalid email format',
        ], 400);
    }

    // 4️⃣ Check if email already exists
    $user = $this->Mainmodel->gettablerow('tbl_user', ['email' => $email]);

    if (!$user) {
        // 5️⃣ Register new user
        $new_user_data = [
            'name'       => $name,
            'email'      => $email,
            'phone'      => $phone,
            'city_id'    => 0,
            'state_id'   => 0,
            'password'   => ' ',
            'status'     => 1,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('tbl_user', $new_user_data);
        $user_id = $this->db->insert_id();

        $message = 'User registered and logged in successfully';
    } else {
        // 6️⃣ Existing user
        $user_id = $user->id;

        // Optionally update name/phone if empty
        if (empty($user->name) && $name) {
            $this->db->update('tbl_user', ['name' => $name], ['id' => $user_id]);
        }
        if (empty($user->phone) && $phone) {
            $this->db->update('tbl_user', ['phone' => $phone], ['id' => $user_id]);
        }

        $message = 'Login successful';
    }

    // 7️⃣ Set session
    $this->session->set_userdata([
        'userLoginID'    => $user_id,
        'userLoginName'  => $name,
        'userLoginEmail' => $email,
        'userLoginPhone' => $phone,
        'userLoginCity'  => 0,
        'userLoginState' => 0
    ]);

    // 8️⃣ Return JSON response
    return $this->_api_response([
        'status'  => true,
        'message' => $message,
        'data'    => [
            'id'         => $user_id,
            'name'       => $name,
            'email'      => $email,
            'phone'      => $phone,
            'session_id' => session_id()
        ]
    ], 200);
}



    public function google_verify_otp_post() {
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        $entered_otp = isset($data['otp']) ? trim((string)$data['otp']) : null;
        if (!$entered_otp) {
            return $this->_api_response(['status' => false, 'message' => 'OTP is required'], 400);
        }

        $session_otp = $this->session->userdata('google_otp');
        $otp_time = $this->session->userdata('google_otp_time');

        // optional expiration (e.g., 10 minutes)
        if ($otp_time && (time() - (int)$otp_time) > 600) {
            return $this->_api_response(['status' => false, 'message' => 'OTP expired'], 400);
        }

        if ($session_otp && $entered_otp == (string)$session_otp) {
            $this->session->set_userdata('google_otp_verified', true);
            return $this->_api_response(['status' => true, 'message' => 'OTP verified successfully'], 200);
        } else {
            return $this->_api_response(['status' => false, 'message' => 'Invalid OTP'], 400);
        }
    }

    public function logout_get() {
        $this->session->sess_destroy();
        return $this->_api_response(['status' => true, 'message' => 'Logged out successfully'], 200);
    }


    private function _payload_get_name(array $payload) {
    // 1. Use full name if available
    if (!empty($payload['name'])) {
        return $payload['name'];
    }

    // 2. Combine first name + last name if available
    $nameParts = [];
    if (!empty($payload['given_name'])) $nameParts[] = $payload['given_name'];
    if (!empty($payload['family_name'])) $nameParts[] = $payload['family_name'];
    if (!empty($nameParts)) {
        return implode(' ', $nameParts);
    }

    // 3. Fallback to email username
    if (!empty($payload['email'])) {
        return explode('@', $payload['email'])[0];
    }

    // 4. Last fallback
    return 'User';
}

    // standardized JSON response
    private function _api_response($data, $status_code = 200) {
        $this->output
            ->set_content_type('application/json')
            ->set_status_header($status_code)
            ->set_output(json_encode($data))
            ->_display();
        exit;
    }
}
