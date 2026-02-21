<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once FCPATH . 'vendor/autoload.php';  // CI3 path to Composer autoload

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
    }

    public function google_login() {
        $client = new Google_Client();
        $client->setClientId(getenv('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(getenv('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri('http://localhost/myciapp/login/google_callback'); // Adjust if needed
        $client->addScope("email");
        $client->addScope("profile");

        $auth_url = $client->createAuthUrl();
        redirect($auth_url);
    }

public function google_pre_signup()
{
    if ($this->input->post()) {
        $phone = $this->input->post('phone');
        $otp = rand(1000, 9999);

        // Save phone + OTP to session
        $this->session->set_userdata('google_pre_phone', $phone);
        $this->session->set_userdata('google_otp', $otp);

        // Send OTP
        $msg = "Hi, $otp is your verification code for Proclee. Thanks";
        $this->main_lib->send_otp($phone, $msg, '1707169771694706145');

        redirect('login/google_verify_otp');
    }

    $this->load->view('front/google_pre_signup');
}


public function google_verify_otp()
{
    if ($this->input->post()) {
        $entered_otp = $this->input->post('otp');

        if ($this->session->userdata('google_otp') == $entered_otp) {
            $this->session->set_userdata('google_otp_verified', true);

            // ✅ Now start Google login
            require_once APPPATH . '../vendor/autoload.php';

            $client = new Google_Client();
            $client->setClientId(getenv('GOOGLE_CLIENT_ID'));
            $client->setClientSecret(getenv('GOOGLE_CLIENT_SECRET'));
            $client->setRedirectUri(base_url('login/google_callback'));
            $client->addScope('email');
            $client->addScope('profile');

            redirect($client->createAuthUrl());
        } else {
            $this->session->set_flashdata('msg', 'Invalid OTP. Please try again.');
            redirect('login/google_verify_otp');
        }
    } else {
        $this->load->view('front/google_verify_otp');
    }
}



public function google_callback()
{
    require_once APPPATH . '../vendor/autoload.php';

    $client = new Google_Client();
    $client->setClientId(getenv('GOOGLE_CLIENT_ID'));
    $client->setClientSecret(getenv('GOOGLE_CLIENT_SECRET'));
    $client->setRedirectUri('http://localhost/myciapp/login/google_callback');
    $client->addScope('email');
    $client->addScope('profile');

    // Check if Google returned a code
    if ($this->input->get('code')) {
        $token = $client->fetchAccessTokenWithAuthCode($this->input->get('code'));

        if (!isset($token['error'])) {
            $client->setAccessToken($token['access_token']);

            // Get user profile
            $google_oauth = new Google_Service_Oauth2($client);
            $google_user = $google_oauth->userinfo->get();

            // Lookup user in your database
            $user = $this->Mainmodel->gettablerow('tbl_user', ['email' => $google_user->email]);

            if ($user) {
                // ✅ Log in existing user
                $this->session->set_userdata('userLoginID', $user->id);
                $this->session->set_userdata('userLoginName', $user->name);
                $this->session->set_userdata('userLoginEmail', $user->email);
                $this->session->set_userdata('userLoginPhone', $user->phone);
                $this->session->set_userdata('userLoginCity', $user->city_id);
            } else {
                // 🆕 Auto-register new user
                $new_user_data = [
                    'name'       => $google_user->name,
                    'email'      => $google_user->email,
                    'phone'      => '', // can collect later
                    'city_id'    => '', // optional or default
                    'status'     => 1,
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $this->db->insert('tbl_user', $new_user_data);
                $inserted_id = $this->db->insert_id();

                // Log in the new user
                $this->session->set_userdata('userLoginID', $inserted_id);
                $this->session->set_userdata('userLoginName', $google_user->name);
                $this->session->set_userdata('userLoginEmail', $google_user->email);
                $this->session->set_userdata('userLoginPhone', '');
                $this->session->set_userdata('userLoginCity', '');
            }

            // Redirect to first referer or home
            if ($this->session->userdata('firstRefererLink')) {
                $link = $this->session->userdata('firstRefererLink');
                $this->session->unset_userdata('firstRefererLink');
                redirect(base_url($link));
            } else {
                redirect(base_url());
            }

        } else {
            // Token fetch failed
            log_message('error', 'Google token error: ' . json_encode($token));
            $this->session->set_flashdata('msg', 'Google login failed. Token error. Please try again.');
            redirect('user-login');
        }

    } else {
        // No code returned
        log_message('error', 'Google callback: Missing auth code');
        $this->session->set_flashdata('msg', 'Google login failed. No code returned from Google.');
        redirect('user-login');
    }
}


    public function logout() {
        $this->session->unset_userdata('user');
        redirect('login');
    }
}
