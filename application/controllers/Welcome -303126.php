<?php
defined('BASEPATH') or exit('No direct script access allowed');
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");
class Welcome extends CI_Controller
{   
    // public function __construct() {
    //     parent::__construct();
    //     $this->load->library('session');
    // }
    
    /**
    * Index Page for this controller.
    *get_certificate_see_details_ajax
    * Maps to the following URL
    *      http://example.com/index.php/welcomei
    *  - or -
    *      http://example.com/index.php/welcome/index
    *  - or -
    * Since this controller is set as the default controller in
    * config/routes.php, it's displayed at http://example.com/
    *
    * So any other public methods not prefixed with an underscore will
    * map to /index.php/welcome/<method_name>
    * @see https://codeigniter.com/user_guide/general/urls.htmlrazorp
    */
    public function fileuplod($filename,$config){
        // echo $filename;
		// die();
        $CI =& get_instance();
        $CI->load->library('upload', $config);
        if ( ! $CI->upload->do_upload($filename)){
                $error = array('error' => $CI->upload->display_errors());
                $CI->session->set_flashdata('form_err', $error);
                return $error;
        }else{
            $data = $CI->upload->data();
            return $data['file_name'];
        }
    }
  public function index() {        
    $this->Mainmodel->user_logs(
        "User entered the website",  // Message
        "Initial session started",   // Remark
        19 // Log category ID for RERA-related actions
    );

    // 🟢 Check for logged-in user (via Google or any login)
    $data['logged_user'] = $this->session->userdata('user');
    $total_entries = $this->Mainmodel->get_certificate_contact_count();
        $data['total_value_saved'] = floor($total_entries / 2) * 2; // Increment by 2 for every 2 entries
    // Get city ID from URL or set a default value
    $id = $this->uri->segment(3) ?? 1;

    $data['homehilight'] = $this->Mainmodel->getdata('tbl_homeht_service', ['status' => 1]);
    $data['homeusb'] = $this->Mainmodel->getdata('tbl_homeusb', ['status' => 1]);
    $data['homeservice'] = $this->Mainmodel->getdata('tbl_homeservice', ['status' => 1]);
    $data['homebanner'] = $this->Mainmodel->getdata('tbl_banner', ['status' => 1]);
    $data['blogs'] = $this->Mainmodel->getdata('tbl_blog', ['status' => 1]);
    $data['testimonial'] = $this->Mainmodel->getdata('tbl_home_testimonial', ['status' => 1]);
    $data['securityinfo'] = $this->Mainmodel->gettablerow("tbl_about", ['id' => 1]);
    $data['cname'] = $this->Mainmodel->gettablerow("tbl_city", ['cid' => $id]);
    $data['news'] = $this->Mainmodel->getdata('tbl_property_news', ['city_id' => $id, 'pn_status' => 1], 'desc', 'id');
    $data['homeLeatestNewsslide'] = $this->Mainmodel->getdataLimit('tbl_property_news', ['del_status' => 2], 'desc', 'id');
    $data['homeLeatestNews'] = $this->Mainmodel->getdataLimit('tbl_property_news', ['del_status' => 2], 'desc', 'id');
    $data['newsCities'] = get_news_cities();
    $data['cityMap'] = [];

    foreach ($data['newsCities'] as $city) {
        $data['cityMap'][$city->cid] = strtolower(str_replace(' ', '', $city->name));
    }

    // Load the view with session-aware user data
    $this->load->view('front/index', $data);
}

 public function video()
    { 
        //$data['social_icon'] = $this->Mainmodel->getdata('tbl_webconfig', array('id' => '1'));
        $this->load->view('front/video');
    }


public function allpropertynews()
{
    $this->Mainmodel->user_logs(
        "Visited All Property News Page",
        "User accessed the all property news master page",
        6
    );

    $keyword = $this->input->get('search');
    $city_id = $this->input->get('city_id');

    if (!empty($keyword)) {
        $this->db->like('title', $keyword);
    }

    if (!empty($city_id)) {
        $this->db->where('city_id', $city_id);
    }

    $this->db->where('pn_status', 1);
    $this->db->order_by('id', 'DESC');
    $query = $this->db->get('tbl_property_news');

    $data['news'] = $query->result();
    $data['search'] = $keyword;
    $data['selected_city'] = $city_id;

    // Static cities with correct database IDs
    $data['cities'] = [
        (object)['cid' => 1,  'name' => 'Bhopal'],
        (object)['cid' => 3,  'name' => 'Jabalpur'],
        (object)['cid' => 4,  'name' => 'Ashoknagar'],
        (object)['cid' => 7,  'name' => 'Betul'],
        (object)['cid' => 8,  'name' => 'Bhind'],
        (object)['cid' => 11, 'name' => 'Chhatarpur'],
        (object)['cid' => 20, 'name' => 'Gwalior'],
        (object)['cid' => 23, 'name' => 'Indore'],
        (object)['cid' => 44, 'name' => 'Sheopur']
    ];

    $this->load->view('front/allpropertynews', $data);
}    
     public function propertynews($city_url = null)
{
    $this->Mainmodel->user_logs(
        "Visited Property News Page", 
        "User accessed the property news page", 
        6
    );

    if ($city_url) {
        // Convert the URL part back to the city name in DB format
        // Here assuming city names have no spaces or can be matched without spaces
        // So we match by removing spaces and lowering case on DB side as well
        
        $this->db->select('*');
        $this->db->from('tbl_city');
        $this->db->where('LOWER(REPLACE(name, " ", "")) =', strtolower($city_url));
        $city = $this->db->get()->row();

        if (!$city) {
            show_404();
            return;
        }

        $id = $city->cid;
        $data['cname'] = $city;

        $search = $this->input->get('search');
        if (!empty($search)) {
            $this->db->like('title', $search);
        }

        $this->db->where(['city_id' => $id, 'pn_status' => 1]);
        $this->db->order_by('id', 'desc');
        $query = $this->db->get('tbl_property_news');

        $data['news'] = $query->result();
        $data['search'] = $search;

        if (empty($data['news'])) {
            $this->Mainmodel->user_logs("No Property News Found", "No property news found for city ID: " . $id, 6);
        }

        $this->load->view('front/propertynews', $data);
    } else {
        show_404();
    }
}

    
    public function user_signup_form()
    {
        
        //$data = array();
        if ($this->input->post()) {
            $this->load->library('encryption');

            $this->form_validation->set_rules('name', 'Name', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
            $this->form_validation->set_rules('phone', 'Phone', 'required|numeric|max_length[10]|min_length[10]');
            $this->form_validation->set_rules('state_id', 'State Name', 'required');
            $this->form_validation->set_rules('city_id', 'City Name', 'required');
            $this->form_validation->set_rules('password', 'Password', 'required|max_length[15]|min_length[5]');
            $this->form_validation->set_rules('cpassword', 'Confirm password', 'required|max_length[15]|min_length[5]|matches[password]');
            $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
            if ($this->form_validation->run() == true) {
                $name = $this->input->post('name');
                $email = trim($this->input->post('email'));
                $phone = trim($this->input->post('phone'));
                $state_id = $this->input->post('state_id');
                $city_id = $this->input->post('city_id');
                $password = trim($this->input->post('password'));
                $det = $this->Mainmodel->gettablerow('tbl_user', array('phone' => $phone));
               
                if (!empty($det)) {
                    
                    $de_email = trim($det->email);
                    $de_phone = trim($det->phone);
                    
                    //print_r($phone); exit;
                    if ($de_email === $email) {
                        $this->session->set_flashdata('msg','<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Your email id already registered!
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    } 
                    elseif ($de_phone === $phone) {
                        $this->session->set_flashdata('msg','<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i>Your phone already registered!
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    } 
                    else {
                        $this->session->set_flashdata('msg','<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Your email id/ phone already registered!
						<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    }
                   
                    redirect(base_url('user-signup'));
                } else {
                   
                    $otp_code = rand(1000, 9999);
                    //$otp_code = "1234";

                    $this->session->set_userdata('otp_code', $otp_code);
                    $this->session->set_userdata('email_code', $this->input->post('email'));
                    $this->session->set_userdata('phone_code', $this->input->post('phone'));

                    $this->session->set_userdata('name_code', $this->input->post('name'));
                    $this->session->set_userdata('state_id_code', $this->input->post('state_id'));
                    $this->session->set_userdata('city_id_code', $this->input->post('city_id'));
                    $this->session->set_userdata('password_code', $this->input->post('password'));
                   
                    $msg = "Hi," . $this->session->userdata('otp_code') . " is your Mobile Verification Code for Proclee. Thanks";  
                    $send_sms = $this->main_lib->send_otp($this->session->userdata('phone_code'), $msg, '1707169771694706145');
                    
                    redirect(base_url('verify-otp-signup'));
                }
                redirect(base_url('user-signup'));
            }
        }
        $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
        $this->load->view('front/user_signup_form', $data);
    }

    public function resend_otp()
{
    if (!$this->session->userdata('phone_code')) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Session expired. Please signup again.'
        ]);
        return;
    }

    $phone = $this->session->userdata('phone_code');

    // Generate NEW OTP
    $otp = rand(1000, 9999);
    $this->session->set_userdata('otp_code', $otp);

  $msg = "Hi," . $this->session->userdata('otp_code') . " is your Mobile Verification Code for Proclee. Thanks";  
  $send_sms = $this->main_lib->send_otp($this->session->userdata('phone_code'), $msg, '1707169771694706145');

    if ($send_sms) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Unable to send OTP. Try again.'
        ]);
    }
}

    public function verify_otp_signup()
{
    if (!empty($this->session->userdata('otp_code')) && !empty($this->session->userdata('phone_code'))) {
        if ($this->input->post()) {
            $phone_code_verify = $this->input->post('phone_code_verify');
            $otp_code_verify = $this->input->post('otp_code_verify');

            if ($this->session->userdata('otp_code') == $otp_code_verify && $this->session->userdata('phone_code') == $phone_code_verify) {
                $post_data = array(
                    'name' => $this->session->userdata('name_code'),
                    'email' => $this->session->userdata('email_code'),
                    'phone' => $this->session->userdata('phone_code'),
                    'city_id' => $this->session->userdata('city_id_code'),
                    'state_id' => $this->session->userdata('state_id_code'),
                    'password' => password_hash($this->session->userdata('password_code'), PASSWORD_DEFAULT),
                    'status' => '1'
                );

                $data['insert_data'] = $this->Mainmodel->adddata('tbl_user', $post_data);

                if ($data['insert_data']) {
                    // Fetch the newly created user to get the ID
                    $new_user = $this->Mainmodel->gettablerow('tbl_user', array(
                        'email' => $this->session->userdata('email_code'),
                        'phone' => $this->session->userdata('phone_code')
                    ));

                    if (!empty($new_user)) {
                        // Set session data for automatic login
                        $this->session->set_userdata('userLoginID', $new_user->id);
                        $this->session->set_userdata('userLoginName', $new_user->name);
                        $this->session->set_userdata('userLoginEmail', $new_user->email);
                        $this->session->set_userdata('userLoginPhone', $new_user->phone);
                        $this->session->set_userdata('userLoginCity', $new_user->city_id);

                        // Clear OTP-related session data
                        $this->session->unset_userdata('otp_code');
                        $this->session->unset_userdata('email_code');
                        $this->session->unset_userdata('phone_code');
                        $this->session->unset_userdata('name_code');
                        $this->session->unset_userdata('city_id_code');
                        $this->session->unset_userdata('state_id_code');
                        $this->session->unset_userdata('password_code');

                        // Set success message
                        $this->session->set_flashdata('msg', '<div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert"> <i class="uil uil-check-circle me-2"></i> Signup successful! You are now logged in.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');

                        // Redirect to the homepage or a specific page
                        if ($this->session->userdata('firstRefererLink')) {
                            redirect(base_url($this->session->userdata('firstRefererLink')));
                        } else {
                            redirect(base_url());
                        }
                    } else {
                        // Failed to fetch the new user (unlikely but handle it)
                        $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Signup failed! Unable to retrieve user data.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                        redirect(base_url('user-login'));
                    }
                } else {
                    // Database insertion failed
                    $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Oops! Something went wrong. Please try again.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    redirect(base_url('verify-otp-signup'));
                }
            } else {
                // OTP or phone verification failed
                $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Invalid OTP or phone number. Please try again.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                redirect(base_url('verify-otp-signup'));
            }
        } else {
            $this->load->view('front/verify_otp');
        }
    } else {
        redirect(base_url());
    }
}
    
   public function user_login_form()
{
 if ($this->session->userdata('userLoginID')) {
    if ($this->input->get('return')) {
        redirect($this->input->get('return'));
    } elseif ($this->session->userdata('firstRefererLink')) {
        $link = $this->session->userdata('firstRefererLink');
        $this->session->unset_userdata('firstRefererLink');
        redirect($link);
    } else {
        redirect(base_url());
    }
}


    if ($this->input->post()) {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) {
            $err = $this->form_validation->error_array();
            $this->session->set_flashdata('form_err', $err);
            redirect(base_url('user-login'));
        } else {
            $email = $this->input->post('email');
            $pass = $this->input->post('password');

            // Fetch user from db
            $det = $this->Mainmodel->gettablerow('tbl_user', array('email' => $email, 'status' => 1));

            if (!empty($det)) {
                $stored_password = $det->password;

                // Check if password is hashed (using a simple heuristic like length or bcrypt pattern)
                if (password_get_info($stored_password)['algo'] || strlen($stored_password) >= 60) {
                    // Assume hashed password (bcrypt hashes are typically 60 characters)
                    if (password_verify($pass, $stored_password)) {
                        // Login success - set session
                        $this->session->set_userdata('userLoginID', $det->id);
                        $this->session->set_userdata('userLoginName', $det->name);
                        $this->session->set_userdata('userLoginEmail', $det->email);
                        $this->session->set_userdata('userLoginPhone', $det->phone);
                        $this->session->set_userdata('userLoginCity', $det->city_id);

                        /*if ($this->session->userdata('userLoginID')) {
    if ($this->input->get('return')) {
        redirect($this->input->get('return'));
    } elseif ($this->session->userdata('firstRefererLink')) {
        $link = $this->session->userdata('firstRefererLink');
        $this->session->unset_userdata('firstRefererLink');
        redirect($link);
    } else {
        redirect(base_url());
    }
}*/
 $return = $this->input->get('return');
if ($return) {
    redirect($return);
}

if ($this->session->userdata('firstRefererLink')) {
    $url = $this->session->userdata('firstRefererLink');
    $this->session->unset_userdata('firstRefererLink');
    redirect($url);
}

if ($this->session->userdata('pending_search')) {
    redirect('certificates'); // certification/search page
}

redirect(base_url());


                    } else {
                        // Wrong hashed password
                        $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"><i class="uil uil-exclamation-octagon me-2"></i> Incorrect password!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    }
                } else {
                    // Assume plain text password
                    if ($pass === $stored_password) {
                        // Login success - set session
                        $this->session->set_userdata('userLoginID', $det->id);
                        $this->session->set_userdata('userLoginName', $det->name);
                        $this->session->set_userdata('userLoginEmail', $det->email);
                        $this->session->set_userdata('userLoginPhone', $det->phone);
                        $this->session->set_userdata('userLoginCity', $det->city_id);

                        // Optionally: Hash the plain text password and update the database
                        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
                        $this->Mainmodel->updatetable('tbl_user', array('id' => $det->id), array('password' => $hashed_password));

if ($this->session->userdata('pending_search')) {
    redirect('certificates'); // certification/search page
}

                      if ($this->session->userdata('firstRefererLink')) {
    $link = $this->session->userdata('firstRefererLink');
    $this->session->unset_userdata('firstRefererLink');
    redirect(base_url($link));
} else {
    redirect(base_url());
}

                    } else {
                        // Wrong plain text password
                        $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"><i class="uil uil-exclamation-octagon me-2"></i> Incorrect password!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    }
                }
            } else {
                // Email not found
                $this->session->set_flashdata('msg', '<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"><i class="uil uil-exclamation-octagon me-2"></i> Your email ID is not registered!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            }

            redirect(base_url('user-login'));
        }
    } else {
        // Show login form
        $this->load->view('front/user_login_form');
    }
}


    public function forgot_password()
    {
        
        if ($this->input->post()) {
            
           // $phone_no = $this->input->post('phone_no');
           $email = $this->input->post('email');

 /*if (!preg_match('/^[0-9]{10}$/', $phone_no)) {
            $this->session->set_flashdata('msg','<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert">
            <i class="uil uil-exclamation-octagon me-2"></i> Please enter a valid 10-digit mobile number registered with Proclee!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect(base_url('forgot-password'));
            return;
        }*/
            $email_det = $this->Mainmodel->gettablerow('tbl_user', array('email' => $email));
           // $email_det = $this->Mainmodel->gettablerow('tbl_user', array('phone' => $phone_no));

            if (!empty($email_det)) {
                if ($email_det->status==1) {
                    $otp_code = rand(1000, 9999);
                    $this->session->set_userdata('otp_code_f', $otp_code);
                    $this->session->set_userdata('email_code_f', $email_det->email);
                    $this->session->set_userdata('phone_code_f', $email_det->phone);
                    $msg = "Hi," . $this->session->userdata('otp_code_f') . " is your Mobile Verification Code for Proclee. Thanks";  
                    $send_sms = $this->main_lib->send_otp($this->session->userdata('phone_code_f'), $msg, '1707169771694706145');
                   
                    redirect(base_url('verify-otp'));
                } else {
                    $this->session->set_flashdata('msg','<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Your account has deactivated. Please contact with Proclee! <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }  
            }else {
            //  $this->session->set_flashdata('msg','<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> This emial id is not registered with Proclee! <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');

                $this->session->set_flashdata('msg','<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> This email id is not registered with Proclee! <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            }
            
            redirect(base_url('forgot-password'));
            
        }
        else{
            $this->load->view('front/forgot_password');
        }
        
    }


    public function verify_otp()
    {
        
        if (!empty($this->session->userdata('otp_code_f')) && !empty($this->session->userdata('phone_code_f'))) {
            if ($this->input->post()) {
            
                $phone_code_verify = $this->input->post('phone_code_verify');
                $otp_code_verify = $this->input->post('otp_code_verify');
               
                if ($this->session->userdata('otp_code_f')==$otp_code_verify && $this->session->userdata('phone_code_f')==$phone_code_verify) {
                   
                    redirect(base_url('reset-password'));
                }else {
                    $this->session->set_flashdata('msg','<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Oops! Somthing Went Wrong Please Try Again! <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
                redirect(base_url('verify-otp'));
                
            }
            else{
                $this->load->view('front/verify_otp_f');
            }
        } else {
            redirect(base_url());
        }
        
    }

    public function reset_password()
    {
        
        if (!empty($this->session->userdata('otp_code_f')) && !empty($this->session->userdata('phone_code_f'))) {
            if ($this->input->post()) {
                $npassword = $this->input->post('npassword');
                $cnpassword = $this->input->post('cnpassword');
    
                if ($npassword!= $cnpassword) {
                    $this->session->set_flashdata('msg','<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Confirm password is not matched! <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    redirect(base_url('reset-password'));
                }
    
                $det1 = $this->Mainmodel->updatedata('tbl_user', array('phone' => $this->session->userdata('phone_code_f')), array('password' => $npassword));
                if (!empty($det1)) {
                    $this->session->set_flashdata('msg','<div class="alert alert-success alert-dismissible fade show mt-2 mb-2" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Your password reset successfully! <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                    redirect(base_url('user-login'));

                }else {
                    $this->session->set_flashdata('msg','<div class="alert alert-danger alert-dismissible fade show mt-2 mb-2" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Oops! Somthing Went Wrong Please Try Again! <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
                }
                
                redirect(base_url('user-login'));
                
            }
            else {
                $this->load->view('front/reset_password');
            }
        }else {
            redirect(base_url());
        }
        
    }
    
    public function userlogout()
    {
        $this->session->unset_userdata('userLoginID');
        $this->session->unset_userdata('userLoginName');
        $this->session->unset_userdata('userLoginEmail');
        $this->session->unset_userdata('userLoginPhone');
        $this->session->unset_userdata('userLoginCity');
        $this->session->unset_userdata('firstRefererLink');
        
        //redirect($_SERVER['HTTP_REFERER']);
        redirect(base_url());
        
    }
    
    
    public function legal()
    {
          $this->Mainmodel->user_logs(
            "Visited Legal Services Page",
            "User accessed the Legal Services listing.",
            11 // Example category ID for Legal Services page logs
        );
        $data['service_data'] = $this->Mainmodel->getdata('tbl_legal_service', array('status' => 1));
        $this->load->view('front/legal', $data);
    }
    
    
    
    // public function act_laws()
    // {
    //      $this->Mainmodel->user_logs(
    //     "Visited act-laws Page",
    //     "Viewed act-laws", // Additional details if needed
    //     17// Category ID for Advocate
    // );
    //     $data['service_data'] = $this->Mainmodel->getdata('tbl_legal_service_cat', array('sid ' => 1, 'status' => 1, 'd_status!=' => 1), 'desc');
    //     $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 1, 'status' => 1, 'd_status!=' => 1), 'desc');
    //     $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 1));
    //     $data['catbio'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 5));
    //     $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 1, 'd_status!=' => 1, 'status' => 1));
    //     $this->load->view('front/act_laws', $data);
    // }
    public function act_laws() {
    // if (!$this->session->userdata('userLoginID')) {
    //     redirect('user-login'); // Redirect to login page
    // }

    $this->Mainmodel->user_logs(
        "Visited act-laws Page",
        "Viewed act-laws",
        17
    );
    $data['service_data'] = $this->Mainmodel->getdata('tbl_legal_service_cat', array('sid ' => 1, 'status' => 1, 'd_status!=' => 1), 'desc');
    $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 1, 'status' => 1, 'd_status!=' => 1), 'desc');
    $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 1));
    $data['catbio'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 5));
    $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 1, 'd_status!=' => 1, 'status' => 1));
     $this->load->view('front/act_laws', $data);
    // $this->load->view('front/act/Document Page', $data);
}
    public function legalformat()
    {
        //   if ($this->session->userdata('userLoginID')) {
        // }
        $this->Mainmodel->user_logs(
            "Visited Legalformats Page",
            "User visited the Legalformats page.",
            18 // Assign a relevant log category ID for litigation-related actions
        );
        $data['service_data'] = $this->Mainmodel->getdata('tbl_legal_service_cat', array('sid ' => 4, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 4, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 4));
        $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 4, 'd_status!=' => 1, 'status' => 1));
        $this->load->view('front/legalformat', $data);
    }
    
    
    
    public function advocate()
    {
            $this->Mainmodel->user_logs(
            "Visited Advocate Page",
            "Viewed advocate form and listings", // Additional details if needed
            2 // Category ID for Advocate
        );
        if ($this->input->post()) {
            $name = $this->input->post('name');
            $email_id = $this->input->post('email_id');
            $cno = $this->input->post('cno');
            $company = $this->input->post('company');
            $city = $this->input->post('city');
            $state_id = $this->input->post('state_id');
            $address = $this->input->post('address');
            $adhar_no = $this->input->post('adhar_no');
            $pan = $this->input->post('pan');
            $ssn = $this->input->post('ssn');
            $operating_from = $this->input->post('operating_from');
            $this->form_validation->set_rules('name', 'Name', 'required');
            $this->form_validation->set_rules('cno', 'Mobile NO', 'required|numeric|max_length[10]|min_length[10]');
            $this->form_validation->set_rules('city', 'City', 'required');
            $this->form_validation->set_rules('state_id', 'State', 'required');
            $this->form_validation->set_rules('address', 'Address', 'required');
            $this->form_validation->set_rules('adhar_no', 'Adhar Number', 'required|numeric|max_length[12]|min_length[12]');
            $this->form_validation->set_rules('pan', 'PAN', 'required');
            $this->form_validation->set_rules('ssn', 'Saviour Number', 'required|numeric');
            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('errormsg', validation_errors());
            } else {
                $old_img = '';
                $upload_file = "";
                if ($this->input->post('old_img')) {
                    $old_img = $this->input->post('old_img');
                    $upload_file = $old_img;
                }
                $old_img_adhar = '';
                $adhar_file = "";
                if ($this->input->post('old_img_adhar')) {
                    $old_img_adhar = $this->input->post('old_img_adhar');
                    $adhar_file = $old_img_adhar;
                }
                $old_img_pan = '';
                $pan_file = "";
                if ($this->input->post('old_img_pan')) {
                    $old_img_pan = $this->input->post('old_img_pan');
                    $pan_file = $old_img_pan;
                }
                $old_img_ssn = '';
                $ssn_file = "";
                if ($this->input->post('old_img_ssn')) {
                    $old_img_ssn = $this->input->post('old_img_ssn');
                    $ssn_file = $old_img_ssn;
                }
                $old_img_logo = '';
                $logo_file = "";
                if ($this->input->post('old_img_logo')) {
                    $old_img_logo = $this->input->post('old_img_logo');
                    $logo_file = $old_img_logo;
                }
                
                $i = 0;
                if (!empty($_FILES['file']['name'])) {
                    $filnename = $_FILES['file']['tmp_name'];
                    $slug = rand();
                    $resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/members/"));
                    $upload_file = $resss['public_id'];
                    
                }
                if (!empty($_FILES['file_adhar']['name'])) {
                    $filnename = $_FILES['file_adhar']['tmp_name'];
                    $slug = rand();
                    $resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/members/"));
                    $adhar_file = $resss['public_id'];
                }
                
                if (!empty($_FILES['file_pan']['name'])) {
                    $filnename = $_FILES['file_pan']['tmp_name'];
                    $slug = rand();
                    $resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/members/"));
                    $pan_file = $resss['public_id'];
                }
                if (!empty($_FILES['file_ssn']['name'])) {
                    
                    $filnename = $_FILES['file_ssn']['tmp_name'];
                    $slug = rand();
                    $resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/members/"));
                    $ssn_file = $resss['public_id'];
                }
                if (!empty($_FILES['company_logo']['name'])) {
                    
                    $filnename = $_FILES['company_logo']['tmp_name'];
                    $slug = rand();
                    $resss = \Cloudinary\Uploader::upload($filnename, array('public_id' => $slug, "folder" => "proclee/members/"));
                    $logo_file = $resss['public_id'];
                }
                if (!empty($intrest_id)) {
                    if (is_array($intrest_id)) {
                        $intrest_ids = implode(",", $intrest_id);
                    } else {
                        $intrest_ids = $intrest_id;
                    }
                }
                $savedata = array(
                'name' => $name,
                'cno' => $cno,
                'email_id' => $email_id,
                'state_id' => $state_id,
                'city' => $city,
                'address' => $address,
                'upload_file' => $upload_file,
                'adhar_no' => $adhar_no,
                'pan' => $pan,
                'ssn' => $ssn,
                'adhar_file' => $adhar_file,
                'pan_file' => $pan_file,
                'ssn_file' => $ssn_file,
                'logo_file' => $logo_file,
                'company' => $company,
                'operating_from' => $operating_from,
                );
                $insert_id = $this->Mainmodel->adddata("tbl_members", $savedata);
                //var_dump($_FILES); die();
                if ($insert_id) {
                    $this->session->set_flashdata('successmsg', 'Record Added successfully');
                    redirect($_SERVER['HTTP_REFERER']);
                } else {
                    $this->session->set_flashdata('errormsg', 'Record did not add');
                    redirect($_SERVER['HTTP_REFERER']);
                }
            }
        }
        
        $this->session->set_userdata('firstRefererLink', 'legal/advocate');
        
        $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 3, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 3, 'd_status!=' => 1, 'status' => 1));
        $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 3));
        $data['advocate_data'] = $this->Mainmodel->getdata('tbl_members', array('status' => 1, 'delete_status' => 1), 'desc');
        $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
        $this->load->view('front/advocate', $data);
    }

      public function publicnotice()
    {
        /***************21-02-2025*********************/
        // if (!$this->session->userdata('userLoginID')) {
        //     $this->session->set_userdata('firstRefererLink', $this->uri->uri_string());
        //      $this->Mainmodel->user_logs(
        //         "User Not Logged In", 
        //         "User attempted to access the public notice page without being logged in.", 
        //         5 // Category ID for Public Notices
        //     );
        //     redirect(base_url('user-login'));
        // }
        /***************21-02-2025*********************/
    // Logging: User accessed the Public Notice page
        $this->Mainmodel->user_logs(
            "Visited Public Notice Page", 
            "User accessed the public notice page.", 
            5 // Category ID for Public Notices
        );
    
       $data['service_data'] = $this->Mainmodel->getDataByPriority('tbl_legal_service_cat', array('sid' => 2, 'status' => 1, 'd_status!=' => 1), 'asc');
        $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 2, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 2));
        $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 2, 'd_status!=' => 1, 'status' => 1));
        $this->load->view('front/publicnotice', $data);
    }
    
    public function property($segment = null)
{
    if (!$segment) {
        show_404(); // No segment provided
    }

    $singledata = null;

    // -------------------------
    // Check if segment is old base64 ID
    // -------------------------
    $decoded_id = base64_decode($segment, true);
    if ($decoded_id !== false && is_numeric($decoded_id)) {
        // Old base64 URL
        $singledata = $this->Mainmodel->gettablerow('tbl_legal_service_cat', [
            'd_id' => $decoded_id,
            'sid ' => 1,
            'status' => 1,
            'd_status !=' => 1
        ]);

        if ($singledata) {
            // Redirect old base64 URL to slug URL
            $slug = url_title($singledata->title, '-', true);
            redirect(base_url('property/' . $slug), 'location', 301);
            return;
        }
    }

    // -------------------------
    // Check by slug (new URL)
    // -------------------------
    $all_properties = $this->Mainmodel->getdata('tbl_legal_service_cat', [
        'sid' => 1,
        'status' => 1,
        'd_status !=' => 1
    ]);

    foreach ($all_properties as $property) {
        if (url_title($property->title, '-', true) === $segment) {
            $singledata = $property;
            break;
        }
    }

    if (!$singledata) {
        show_404(); // Slug not found
    }

    // -------------------------
    // Logging
    // -------------------------
    $this->Mainmodel->user_logs(
        "Visited Property Page",
        "User accessed the property page with slug: " . $segment,
        6
    );

    $data['singledata'] = $singledata;

    $this->load->view('front/property', $data);
}

    public function noticeform($slug = null)
{
    $id = null;

    if ($slug) {
        // Get all legal service cat entries with sid=2 and active status to match slug
        $all_services = $this->Mainmodel->getdata('tbl_legal_service_cat', [
            'sid' => 2,
            'status' => 1,
            'd_status !=' => 1
        ]);

        // Find matching record by slug generated from title
        foreach ($all_services as $service) {
            if (url_title($service->title, '-', true) === $slug) {
                $id = $service->d_id;
                break;
            }
        }

        if (!$id) {
            show_404(); // slug not found
            return;
        }
    }

    $data['newspapers'] = $this->Mainmodel->getdata('tbl_newspaper', ['nt_status' => 1]);
    $data['singledata'] = $this->Mainmodel->gettablerow('tbl_legal_service_cat', [
        'd_id' => $id,
        'sid' => 2,
        'status' => 1,
        'd_status !=' => 1
    ], 'desc');

    $data['publicnotice'] = $this->Mainmodel->getdata('tbl_public_notice', [
        'pn_status' => 1,
        'delete_status !=' => 1
    ]);

    $data['statedata'] = $this->Mainmodel->getdata('tbl_state', ['delete_status' => 2]);
    $data['noticetype'] = $this->Mainmodel->getdata('tbl_legal_service_cat', [
        'sid' => 2,
        'd_status' => 2,
        'status' => 1
    ]);

    /*************21-02-2025 (Get View document Amount )*****************************/
    $get_document_amount = $this->Mainmodel->gettablerow('tbl_webconfig', ['id' => '1']);
    $data['document_amount'] = $get_document_amount->view_document_amount;
    /********************************************************************************/

    $data['user_email'] = $this->session->userdata('userLoginEmail');

    $this->load->view('front/noticeform', $data);
}
public function searchnoticeform()
{

   /* if (!$this->session->userdata('userLoginID')) {
    $this->session->set_userdata('firstRefererLink', 'legal/publicnotice');
    echo json_encode(['status' => 'login_required']);
    return;
}*/

  /*if (!$this->session->userdata('userLoginID')) {
    $ref = $this->input->server('HTTP_REFERER');
    if ($ref && strpos($ref, base_url()) === 0) {
        $this->session->set_userdata('firstRefererLink', $ref);
    } else {
        $this->session->set_userdata('firstRefererLink', base_url());
    }
    echo json_encode(['status' => 'login_required']);
    return;
   }*/

   if (!$this->session->userdata('userLoginID')) {
        $ref  = $this->input->server('HTTP_REFERER');
        $base = rtrim(base_url(), '/'); // https://www.proclee.com
        // default fallback
        $path = '/';
        // ✅ if referer is from same website
        if (!empty($ref) && strpos($ref, $base) === 0) {
            $path = str_replace($base, '', $ref);
            if ($path == '') $path = '/';
        }
        // ✅ store only relative path (important)
        $this->session->set_userdata('firstRefererLink', $path);
        echo json_encode(['status' => 'login_required']);
        return;
    }
   


    // Define allowed emails
    $allowed_emails = [
        'manoj.snginfo@gmail.com',
        "pulkit.sanghi@gmail.com",
        'nishant.snginfo@gmail.com',
        'praveshpandey@proclee.com'
    ];

    // Get logged-in user's email
    $user_email = $this->session->userdata('userLoginEmail') ?? '';

    // Check if the user's email is in the allowed list
    $is_allowed_email = in_array(strtolower($user_email), array_map('strtolower', $allowed_emails));

    // Add pagination parameters
    $page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
    $per_page = 25; // Records per page
    $offset = ($page - 1) * $per_page;

    if (!empty($_GET)) {

$condition = [];

        $search_value = trim($this->input->get('search_value'));
        $colony_name = trim($this->input->get('colony_name'));
        
        if (!empty($search_value)) {
            $this->db->group_start();
            $this->db->like('pn.plot_no', $search_value);
            $this->db->or_like('pn.khasra_no', $search_value);
            $this->db->group_end();
        }

        
        // Standard conditions
        if (!empty($this->input->get('n_name')) && $this->input->get('n_name') != 'all') {
            $condition['news_id'] = $this->input->get('n_name');
        }
        if (!empty($this->input->get('purpose')) && $this->input->get('purpose') != 'all') {
            $condition['nt_id'] = $this->input->get('purpose');
        }
        if (!empty($this->input->get('state_id'))) {
            $condition['state_id'] = $this->input->get('state_id');
        }
        if (!empty($this->input->get('city_id'))) {
            $condition['city_id'] = $this->input->get('city_id');
        }
        if (!empty($this->input->get('from_date'))) {
            $condition['publish_date>='] = date('Y-m-d', strtotime($this->input->get('from_date')));
        }
        if (!empty($this->input->get('to_date'))) {
            $condition['publish_date<='] = date('Y-m-d', strtotime($this->input->get('to_date')));
        }
        if (!empty($this->input->get('name'))) {
            $this->db->like('LOWER(pn.name)', strtolower($this->input->get('name')));
        }
        if (!empty($this->input->get('tehsil'))) {
            $condition['tehsil'] = $this->input->get('tehsil');
        }
        if (!empty($this->input->get('address'))) {
            $this->db->like('LOWER(pn.address)', strtolower($this->input->get('address')));
        }
        // Fuzzy match for colony_name and town
        $fuzzy_results = [];
        $colony_input = $this->input->get('colony_name');
        $area_input = $this->input->get('area');
        $word_type = $this->input->get('word_type');
        if (!empty($colony_input) || !empty($area_input)) {
            //$all_notices = $this->Mainmodel->getdata('tbl_public_notice');
$this->db->reset_query();
$all_notices = $this->Mainmodel->getdata('tbl_public_notice');

            foreach ($all_notices as $row) {
                $match_count = 0;
                $min_matches = 1;
                if (!empty($colony_input)) {
                    $colony_words = ($word_type == 'anyword') ? preg_split('/\s+/', strtolower(trim($colony_input))) : [strtolower(trim($colony_input))];
                    $min_matches = ($word_type == 'anyword') ? ceil(count($colony_words) * 0.52) : 1;
                    if (!empty($row->colony_name)) {
                        $colony_db = strtolower($row->colony_name);
                        $temp_match_count = 0;
                        foreach ($colony_words as $word) {
                            if ($word_type == 'anyword' && strpos($colony_db, $word) !== false) {
                                $temp_match_count++;
                            } elseif ($word_type == 'exactword' && $colony_db == $word) {
                                $temp_match_count = 1;
                            }
                        }
                        if ($temp_match_count >= $min_matches) {
                            $match_count++;
                        }
                    }
                    if (!empty($row->town)) {
                        $town_db = strtolower($row->town);
                        $temp_match_count = 0;
                        foreach ($colony_words as $word) {
                            if ($word_type == 'anyword' && strpos($town_db, $word) !== false) {
                                $temp_match_count++;
                            } elseif ($word_type == 'exactword' && $town_db == $word) {
                                $temp_match_count = 1;
                            }
                        }
                        if ($temp_match_count >= $min_matches) {
                            $match_count++;
                        }
                    }
                }
                if (!empty($area_input)) {
                    $area_words = ($word_type == 'anyword') ? preg_split('/\s+/', strtolower(trim($area_input))) : [strtolower(trim($area_input))];
                    $min_matches = ($word_type == 'anyword') ? ceil(count($area_words) * 0.52) : 1;
                    if (!empty($row->town)) {
                        $town_db = strtolower($row->town);
                        $temp_match_count = 0;
                        foreach ($area_words as $word) {
                            if ($word_type == 'anyword' && strpos($town_db, $word) !== false) {
                                $temp_match_count++;
                            } elseif ($word_type == 'exactword' && $town_db == $word) {
                                $temp_match_count = 1;
                            }
                        }
                        if ($temp_match_count >= $min_matches) {
                            $match_count++;
                        }
                    }
                    if (!empty($row->colony_name)) {
                        $colony_db = strtolower($row->colony_name);
                        $temp_match_count = 0;
                        foreach ($area_words as $word) {
                            if ($word_type == 'anyword' && strpos($colony_db, $word) !== false) {
                                $temp_match_count++;
                            } elseif ($word_type == 'exactword' && $colony_db == $word) {
                                $temp_match_count = 1;
                            }
                        }
                        if ($temp_match_count >= $min_matches) {
                            $match_count++;
                        }
                    }
                }
                /*if ($match_count > 0) {
                    $fuzzy_results[] = $row->pn_id;
                }*/
                    $search_value = trim($this->input->get('search_value'));

if ($match_count > 0) {
    if (!empty($search_value)) {
        $plot_match   = !empty($row->plot_no) &&
                        stripos($row->plot_no, $search_value) !== false;
        $khasra_match = !empty($row->khasra_no) &&
                        stripos($row->khasra_no, $search_value) !== false;
        if ($plot_match || $khasra_match) {
            $fuzzy_results[] = $row->pn_id;
        }
    } else {
        // Sirf colony/area search
        $fuzzy_results[] = $row->pn_id;
    }
}

            }
            if (!empty($fuzzy_results)) {
                $this->db->where_in('pn_id', $fuzzy_results);
            } else {
                $this->db->where('pn_id', 0);
            }
        }
       /* if (!empty($this->input->get('plot_no'))) {
            $plot_no = $this->input->get('plot_no');
            $this->db->like('plot_no', $plot_no);
        }
        if (!empty($this->input->get('khasra_no'))) {
            $khasra_no = $this->input->get('khasra_no');
            $this->db->like('khasra_no', $khasra_no);
        }*/
            
        // Handle search_query for the search bar
  $search_query = $this->input->get('search_query');

if (!empty($search_query)) {
    $this->db->group_start();
    $this->db->like('pn.name', $search_query);
    $this->db->or_like('pn.colony_name', $search_query);
    $this->db->or_like('pn.town', $search_query);
    $this->db->or_like('pn.address', $search_query);
    $this->db->or_like('pn.purpose', $search_query);
    $this->db->or_like('pn.land_type', $search_query);
    $this->db->group_end();
}

        // Build the query
        $this->db->select('pn.*, s.st_name AS state_name, c.name AS city_name');
        $this->db->from('tbl_public_notice pn');
        $this->db->join('tbl_state s', 'pn.state_id = s.st_id', 'left');
        $this->db->join('tbl_city c', 'pn.city_id = c.cid', 'left');
        $this->db->group_by('pn.pn_id');
        foreach ($condition as $key => $value) {
            if (strpos($key, '>=') !== false || strpos($key, '<=') !== false) {
                $this->db->where($key, $value);
            } else {
                $this->db->where($key, $value);
            }
        }

       // Order by latest notice first (most accurate + stable)
        $this->db->order_by('pn.publish_date', 'DESC');
        $this->db->order_by('pn.pn_id', 'DESC');

        // Get total count for pagination
        $total_records = $this->db->count_all_results('', FALSE);
        // Apply pagination
        $this->db->limit($per_page, $offset);
        $punlicnotice = $this->db->get()->result();
        // Log search parameters (similar to search_auction)
        $user_id = $this->session->userdata('userLoginID') ?: null;
        $log_message = "Searched Public Notices";
        $searched_parameters = "";
        $get_params = $this->input->get();
        if (!empty($get_params) && is_array($get_params)) {
            $searched_parameters .= "Parameters: ";
            $params = [];
            if (!empty($get_params['search_query'])) {
                $params[] = "Search Query: " . $get_params['search_query'];
            }

              if (!empty($get_params['search_value'])) {
                $params[] = "Search Value: " . $get_params['search_value'];
            }

            if (!empty($get_params['n_name'])) {
                $params[] = "Newspaper: " . $get_params['n_name'];
            }
            if (!empty($get_params['purpose'])) {
                $params[] = "Purpose: " . $get_params['purpose'];
            }
            if (!empty($get_params['state_id'])) {
                $state = $this->Mainmodel->gettablerow('tbl_state', array('st_id' => $get_params['state_id']));
                $params[] = "State: " . ($state ? $state->st_name : $get_params['state_id']);
            }
            if (!empty($get_params['city_id'])) {
                $city = $this->Mainmodel->gettablerow('tbl_city', array('cid' => $get_params['city_id']));
                $params[] = "City: " . ($city ? $city->name : $get_params['city_id']);
            }
            if (!empty($get_params['from_date'])) {
                $params[] = "From Date: " . $get_params['from_date'];
            }
            if (!empty($get_params['to_date'])) {
                $params[] = "To Date: " . $get_params['to_date'];
            }
            if (!empty($get_params['name'])) {
                $params[] = "Name: " . $get_params['name'];
            }
            if (!empty($get_params['plot_no'])) {
                $params[] = "Plot No: " . $get_params['plot_no'];
            }
            if (!empty($get_params['khasra_no'])) {
                $params[] = "Khasra No: " . $get_params['khasra_no'];
            }
            if (!empty($get_params['colony_name'])) {
                $params[] = "Colony: " . $get_params['colony_name'];
            }
            if (!empty($get_params['area'])) {
                $params[] = "Area: " . $get_params['area'];
            }
            if (!empty($get_params['address'])) {
                $params[] = "Address: " . $get_params['address'];
            }
            if (!empty($get_params['tehsil'])) {
                $params[] = "Tehsil: " . $get_params['tehsil'];
            }
            $searched_parameters .= implode(", ", $params);
        } else {
            $searched_parameters .= "No search parameters.";
        }
        $result_count = !empty($punlicnotice) ? count($punlicnotice) : 0;
        $result_get = "Search returned " . $result_count . " Public notice(s).";
        $this->db->insert('tbl_search_thing', [
            'user_id' => $user_id,
            'message' => $log_message,
            'searched_parameters' => $searched_parameters,
            'result_get' => $result_get,
            'time' => date('Y-m-d H:i:s')
        ]);
        $html = '';
        $img = "'image'";
        $fullimg = "'fullimage'";
        $details = "'detail'";
        // Add responsive card CSS
       $html .= '<style>
@media (max-width: 600px) {
    .noticeafter {
        max-width: 85vw !important;
        padding: 7px !important;
        border-radius: 6px !important;
        font-size: 13px !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04) !important;
    }
    .noticeafter h4 {
        font-size: 16px !important;
        margin-bottom: 10px !important;
    }
    .noticeafter p {
        font-size: 13px !important;
        margin-bottom: 8px !important;
    }
    .noticeafter .btn {
        padding: 6px 10px !important;
        font-size: 11px !important;
        margin-bottom: 7px !important;
    }
    .center-text {
        font-size: 13px !important;
        padding: 7px !important;
        margin-top: 10px !important;
    }
}
</style>';

        if (isset($punlicnotice) && !empty($punlicnotice)) {
            foreach ($punlicnotice as $value) {
                $news = $this->Mainmodel->gettablerow('tbl_newspaper', array('news_id' => $value->news_id));
                $full_page_show = ($value->full_img) ? '' : 'display:none';
                // $address = substr($value->address, 0, 50);
                // Check if the user has unlocked this public notice (unless email is allowed)
                $is_unlocked = $is_allowed_email;
                $has_generated_report = false;
                if (!$is_allowed_email && $this->session->userdata('userLoginID')) {
                    $service_payment = $this->Mainmodel->gettablerow('tbl_service_payment', [
                        'user_id' => $this->session->userdata('userLoginID'),
                        'category_id' => 9, // Assuming category_id 5 for public notices
                        's_id' => $value->pn_id,
                        'payment_status' => 1,
                        'status' => 1
                    ]);
                    $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_publicnotice', [
    'user_id' => $this->session->userdata('userLoginID'),
    'publicnotice_id' => $value->pn_id, 
    'payment_status' => 1,
    'status' => 1
]);

                    $is_unlocked = ($service_payment || $paid_data);
                    $has_generated_report = !empty($paid_data) && $paid_data->generated_report === 'yes';
                }
                if ($this->session->userdata('userLoginID')) {
                    $view1 = ' onclick="viewnotice(' . $value->pn_id . ',' . $img . ')" href="javascript:void(0)" ';
                    $view2 = ' onclick="viewnotice(' . $value->pn_id . ',' . $fullimg . ')" href="javascript:void(0)" ';
                    $view3 = ' onclick="viewnotice(' . $value->pn_id . ',' . $details . ')" href="javascript:void(0)" ';
                } else {
                    $view1 = ' href="' . base_url('user-login') . '" ';
                    $view2 = ' href="' . base_url('user-login') . '" ';
                    $view3 = ' href="' . base_url('user-login') . '" ';
                    $this->session->set_userdata('firstRefererLink', 'legal/publicnotice');
                }
$html .= '<div class="row mt-4" style="display: flex; justify-content: center;">
    <div class="col-lg-12 m-auto" style="max-width: 800px;">
        <div class="noticeafter" 
            style="backdrop-filter: blur(8px); background: rgba(255, 255, 255, 0.85); border: 1px solid #ddd; padding: 24px; border-radius: 16px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);" 
            id="notice-' . $value->pn_id . '">';

$html .='
<style>table td { padding:10px 8px; vertical-align:top; }
table tr { border-bottom: 1px solid #ddd; }</style>
<table style=" width:100%;font-size:16px;border-collapse:collapse;">
<tr style="border-bottom: 1px solid #ddd;">';
if ($value->name !== '' && strtolower($value->name) !== 'not mentioned'){
$html .='<td style="font-weight:600; width:130px; ">Name:</td>
<td >'. htmlspecialchars($value->name) .'</td>';
}
$html .= '</tr>';

$html .= '<tr style="border-bottom: 1px solid #ddd;"><td style="font-weight:600; width:130px;">Address:</td>
<td><span class="address-preview-' . $value->pn_id . '" 
    style="-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;text-overflow:ellipsis;max-width:100%;
           word-wrap:break-word;overflow-wrap:anywhere;white-space:normal;line-height:22px;">
        ' . htmlspecialchars($value->address) . '</span>
<a href="javascript:void(0)" class="read-more" data-id="' . $value->pn_id . '" style="color:#0984e3;text-decoration:none;margin-left:5px;display:none;">
Read More</a></td></tr>';
$colony = trim((string) $value->colony_name);
if ($colony !== '' && strtolower($colony) !== 'not mentioned'){
$html .= '<tr style="border-bottom: 1px solid #ddd;"><td style="font-weight:600; width:130px;">Colony Name:</td>
<td>'. htmlspecialchars($colony) .'</td>
</tr>';
}
$html .= '<tr style="border-bottom: 1px solid #ddd;"><td style="font-weight:600; width:130px;">Type Of Notice:</td>
<td><span class="blur-content-' . $value->pn_id . '" style="'  . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . '">'
  . htmlspecialchars($value->purpose) . '</span></td>
</tr>';

$html .= '<tr style="border-bottom: 1px solid #ddd;"><td style="font-weight:600; width:130px;">News Paper:</td>
<td><span class="blur-content-' . $value->pn_id . '" style="'  . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . '">'
. ($news ? htmlspecialchars($news->name) : 'N/A') . '</span></td>
</tr>';

$html .= '<tr style="border-bottom: 1px solid #ddd;"><td style="font-weight:600; width:130px;">Type Of Property:</td>
<td><span class="blur-content-' . $value->pn_id . '" style="' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . '">'
. htmlspecialchars($value->land_type) . '</span></td>
</tr>';

$html .= '<tr style="border-bottom: 1px solid #ddd;"><td style="font-weight:600; width:185px;">Notice Published Date:</td>
<td><span class="blur-content-' . $value->pn_id . '" style="' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . '">'
. date('d-m-Y', strtotime($value->publish_date)) . '</span></td>
</tr>';

$html .= '</table>';


/*if ($value->name !== '' && strtolower($value->name) !== 'not mentioned'){

            $html .= '<h4 style="margin-bottom: 25px; font-size: 22px; color:rgb(0, 0, 0);">
                <strong>Name: </strong>' . htmlspecialchars($value->name) . '
            </h4>';
}
          $html .= '<p style="margin-bottom:25px;font-size:16px;color:#000;">
    <strong style="display:inline;">Address: </strong>
 <span class="address-preview-' . $value->pn_id . '" 
    style="-webkit-line-clamp:3;-webkit-box-orient:vertical;
           overflow:hidden;text-overflow:ellipsis;max-width:100%;
           word-wrap:break-word;overflow-wrap:anywhere;white-space:normal;line-height:22px;">

        ' . htmlspecialchars($value->address) . '
    </span>
    <a href="javascript:void(0)" 
       class="read-more" 
       data-id="' . $value->pn_id . '" 
       style="color:#0984e3;text-decoration:none;margin-left:5px;display:none;">
       Read More
    </a>
</p>';

           /* <p style="margin-bottom: 25px; font-size: 16px; color:rgb(0, 0, 0);">
                <strong>Colony Name: </strong>' . htmlspecialchars($value->colony_name) . '
            </p>*/
/*$colony = trim((string) $value->colony_name);
if ($colony !== '' && strtolower($colony) !== 'not mentioned'){

            $html .= ' <p style="margin-bottom: 25px; font-size: 16px; color:rgb(0, 0, 0);">
                <strong>Colony Name: </strong>' . htmlspecialchars($colony) . '
            </p>';
}
            
           $html .= ' <div id="blurred-content-' . $value->pn_id . '" style="transition: filter 0.3s ease;">
                <p style="margin-bottom: 25px; font-size: 16px; color: rgb(0, 0, 0);">
                    <strong>Type Of Notice: </strong>
                    <span class="blur-content-' . $value->pn_id . '" style="' 
                        . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . '">'
                        . htmlspecialchars($value->purpose) . '</span>
                </p>
                <p style="margin-bottom: 25px; font-size: 16px; color: rgb(0, 0, 0);">
                    <strong>News Paper: </strong>
                    <span class="blur-content-' . $value->pn_id . '" style="' 
                        . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . '">'
                        . ($news ? htmlspecialchars($news->name) : 'N/A') . '</span>
                </p>
                <p style="margin-bottom: 25px; font-size: 16px; color: rgb(0, 0, 0);">
                    <strong>Type Of Property: </strong>
                    <span class="blur-content-' . $value->pn_id . '" style="' 
                        . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . '">'
                        . htmlspecialchars($value->land_type) . '</span>
                </p>
                <p style="margin-bottom: 25px; font-size: 16px; color: rgb(0, 0, 0);">
                    <strong>Notice Published Date: </strong>
                    <span class="blur-content-' . $value->pn_id . '" style="' 
                        . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . '">'
                        . date('d-m-Y', strtotime($value->publish_date)) . '</span>
                </p>

                <!-- ✅ Button Section -->*/
              $html .= ' <div class="d-flex" style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px;">';

             // ✅ Generate Report Button
/*if ($is_unlocked && $has_generated_report) {
    $html .= '<span style="font-size: 20px; color: #0A475F; font-weight: bold; padding: 14px 0px;">
                This report already generated. Please Check your Profile
              </span>';
} else {*/
    $html .= '<a class="btn btn-warning generate-report-btn blurred-content-' . $value->pn_id . '" 
                id="generate" 
                data-id="' . $value->pn_id . '" 
                onclick="logNoticeClick(' . $value->pn_id . ',\'generate_report\')" 
                style="filter:none; pointer-events:' . ($is_unlocked ? 'auto' : 'none') . '; user-select:' . ($is_unlocked ? 'auto' : 'none') . '; padding: 8px 14px; font-size: 14px;">
                <i class="fas fa-file-pdf"></i> Generate Report
              </a>';
//}

// ✅ View Details Button
$html .= '<a class="btn btn-success blurred-content-' . $value->pn_id . '" 
            ' . $view3 . ' 
            style="filter:none; pointer-events:' . ($is_unlocked ? 'auto' : 'none') . '; user-select:' . ($is_unlocked ? 'auto' : 'none') . '; padding: 8px 14px; font-size: 14px;">
            View Details
          </a>';

$html .= '</div>';
         // </div>';

            if (!$is_unlocked) {

    $html .= '
    <style>
        .unlock-3d-final {
            transition: all 0.22s ease;
            transform: translateY(0px);
            animation: unlockPulse 2.2s infinite ease-in-out;
            width: 100%;
            max-width: 330px;
            box-sizing: border-box;
        }

        @keyframes unlockPulse {
            0%   { transform: translateY(0px) scale(1); }
            50%  { transform: translateY(0px) scale(1.03); }
            100% { transform: translateY(0px) scale(1); }
        }

        .unlock-3d-final:hover {
            animation: none !important;
            transform: translateY(2px) scale(0.99);
            box-shadow:
                0 3px 6px rgba(0,0,0,0.25),
                inset 0 1px 2px rgba(255,255,255,0.2);
        }

        .unlock-3d-final, .unlock-3d-final * {
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }

        .unlock-container {
            width: 100%;
            display:flex;
            justify-content:center;
            margin-top: 22px;
            padding: 0 10px;
            box-sizing: border-box;
        }

        @media (max-width: 480px) {
            .unlock-3d-final {
                font-size: 13px !important;
                padding: 8px 14px !important;
                white-space: nowrap !important;
                width: fit-content !important;
            }
        }
.unlock-wrapper {
    width: 100%;                 /* 🔥 full card width */
    display: flex;
    flex-direction: column;
    align-items: center;         /* 🔥 center relative to card */
    justify-content: center;
    margin-top: 12px;
}

.unlock-subtext {
    margin-top: 6px;
    font-size: 14px;
    color: black;
    text-align: center;
    width: 100%;                 /* 🔥 force center */
}
    </style>

    <div class="unlock-container">
     <div class="unlock-wrapper" data-id="' . $value->pn_id . '">
        <div class="center-text unlock-3d-final"
            data-id="' . $value->pn_id . '"
            style="
                background: linear-gradient(90deg, #108800ff, #355266ff);
                color:#ffffff;
                font-size:15px;
                font-weight:600;
                padding:10px 20px;
                border-radius:10px;
                text-align:center;
                cursor:pointer;
                box-shadow:
                    0 5px 12px rgba(0,0,0,0.28),
                    0 0 8px rgba(255,140,60,0.25),
                    inset 0 1px 3px rgba(255,255,255,0.15);
                border:1px solid rgba(255,180,120,0.35);
            "
        >🔒 Click here to Unlock Full Details </div>
        <div class="unlock-subtext"> ₹199 • Instant PDF • Email & SMS delivery</div>
    </div></div>';
}
else {
                    $html .= '<div style="margin-top: 16px; margin-bottom: 16px;"></div>';
                }
                $html .= '</div>
                    </div>
                </div>';
            }
            // Add pagination HTML
            $total_pages = ceil($total_records / $per_page);
            if ($total_pages > 1) {
                $html .= '<div class="row mt-4">
                    <div class="col-12 text-center">
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center" data-total-records="' . $total_records . '">';
                // Previous button
                $prev_disabled = ($page <= 1) ? 'disabled' : '';
                $html .= '<li class="page-item ' . $prev_disabled . '">
                            <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . ($page - 1) . ')" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>';
                // Page numbers
                $start_page = max(1, $page - 2);
                $end_page = min($total_pages, $page + 2);
                for ($i = $start_page; $i <= $end_page; $i++) {
                    $active = ($i == $page) ? 'active' : '';
                    $html .= '<li class="page-item ' . $active . '">
                                <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . $i . ')">' . $i . '</a>
                            </li>';
                }
                // Next button
                $next_disabled = ($page >= $total_pages) ? 'disabled' : '';
                $html .= '<li class="page-item ' . $next_disabled . '">
                            <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . ($page + 1) . ')" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>';
                $html .= '</ul>
                        </nav>
                    </div>
                </div>';
            }
        $html .= '
<script>
$(document).ready(function(){

    // Show Read More only when text exceeds 3 lines
    $("[class^=\'address-preview-\']").each(function(){
        if (this.scrollHeight > this.clientHeight) {
            $(this).siblings(".read-more").show();
        }
    });

    // Toggle Expand/Collapse
    $(document).off("click", ".read-more").on("click", ".read-more", function(){
        var id = $(this).data("id");
        var textBlock = $(".address-preview-" + id);

       if (textBlock.css("-webkit-line-clamp") == "3") {
    textBlock.css({"-webkit-line-clamp":"unset","display":"block","line-height":"22px"});
    $(this).text("Read Less");
} else {
    textBlock.css({"-webkit-line-clamp":"3","display":"-webkit-box","line-height":"20px"});
    $(this).text("Read More");
}

    });

});
</script>
';
            echo $html;
        } else {
            if ($this->session->userdata('userLoginID')) {
                $public_link = 'legal/public-notice-update-form';
            } else {
                $public_link = 'user-login';
                $this->session->set_userdata('firstRefererLink', 'legal/public-notice-update-form');
            }
            $html = noResultMessageHtml($public_link);
            echo $html;
        }
    }
}
    
     public function legalformate_category($param = null)
{
//    if (!$this->session->userdata('userLoginID')) {
//                redirect('user-login'); // Redirect to login page
//     }
    if (!$param) {
        show_404();
    }

    // Check if param looks like base64 ID (simple check: is numeric after decoding)
    $decoded_id = base64_decode($param, true);

    if ($decoded_id !== false && is_numeric($decoded_id)) {
        // param is a base64 encoded id
        $id = $decoded_id;
        $category = $this->Mainmodel->gettablerow('tbl_legal_service_cat', array('d_id' => $id, 'status' => 1, 'd_status !=' => 1));
    } else {
        // param is slug - search by slug generated from title
        $slug = strtolower($param);
        $this->db->where('status', 1);
        $this->db->where('d_status !=', 1);
        // match slug with title slug
        $this->db->where("LOWER(REPLACE(title, ' ', '-')) =", $slug);
        $category = $this->db->get('tbl_legal_service_cat')->row();
    }

    if (!$category) {
        show_404();
    }

    $id = $category->d_id;

    $data['service_data'] = $this->Mainmodel->getdata('tbl_category_document', array('ct_id' => $id, 'status' => 2, 'd_status !=' => 1), 'desc');
    $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid' => 4, 'status' => 1, 'd_status !=' => 1), 'desc');
    $data['aboutdetail'] = $category;
    $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid' => 4, 'd_status !=' => 1, 'status' => 1));

    $this->load->view('front/legalformate_category', $data);
}
    
    public function download_form()
    {
        $this->load->helper('download');
        if ($this->input->post()) {
            $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
            $this->form_validation->set_rules('name', 'Name', 'required');
            $this->form_validation->set_rules('mobile', 'Mobile', 'required|numeric|min_length[10]|max_length[10]');
            $this->form_validation->set_rules('location', 'location', 'required');
            if ($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('error', validation_errors());
                redirect($_SERVER['HTTP_REFERER']);
            } else {
                $post = $this->input->post();
                //  print_r($post);
                //  die();
                
                $data = array(
                'name' => $post['name'],
                'mobile' => $post['mobile'],
                'categoryname' => $post['categoryname'],
                'location' => $post['location'],
                'email' => $post['email'],
                'email' => $post['email'],
                'enquiry_for' => $post['enquiry_for'],
                );
                
                //      if(!empty($post['downloadno'])){
                    //      $data['categoryid'] = $post['categoryid'];
                    //      $data['advocatecomanyname'] = $post['advocatecomanyname'];
                    //      $data['advocatecity'] = $post['advocatecity'];
                    //      $data['enquiry_for'] = $post['enquiry_for'];
                    //  }
                    $indata = $this->Mainmodel->adddata('tbl_dwnload_list', $data);
                    if ($indata) {
                        
                        $msg = "Dear " . $post['name'] . ", Thanks for choosing Proclee.com.Stay connected for more Property Acts and By-laws. In case of any queries or feedback, kindly E-mail at feedback@proclee.com.
                        Proclee";
                        
                        //$send_sms = $this->main_lib->send_sms($post['mobile'],$msg,'1707167030595678283');
                        $pdf = $this->Mainmodel->gettablerow('tbl_legal_service_cat', array('d_id' => $post['cat_id'], 'sid ' => $post['sid'], 'status' => 1, 'd_status!=' => 1), 'desc');
                        //  print_r($pdf);
                        
                        $path = base_url() . 'uploads/' . $pdf->img;
                        
                        
                        // Use file_get_contents() function to get the file
                        // from url and use file_put_contents() function to
                        // save the file by using base name
                        
                        
                        //echo  $path;
                        // exit;
                        // Define headers
                        //force_download($path, NULL);
                        $this->download_pdf($path);
                        
                        
                        //$this->dawnload_file($path);
                        
                        //print_r($pdf);
                        //die();
                        
                        
                        /*
                        if($post['downloadno']){
                            
                            $this->session->set_flashdata('success','Record added successfully!!');
                            $formdata = $this->Mainmodel->getablerow('tbl_dwnload_list',array('categoryid'=>$post['categoryid']));
                            $this->session->set_userdata('catid',$formdata->categoryid);
                            redirect($_SERVER['HTTP_REFERER']);
                        }else{
                            
                            $otp = rand_otp();
                            $msg = "Dear ".$post['name'].", Thanks for choosing Proclee.com. In case of any queries or feedback, kindly E-mail at feedback@proclee.com. Proclee";
                            
                            $send_sms = $this->main_lib->send_sms($post['mobile'],$msg,'1707167030601400480');
                            $this->session->set_flashdata('success','Record added successfully!!');
                            $pdf =  $this->Mainmodel->gettablerow('tbl_legal_service_cat',array('d_id'=>$post['cat_id'],'sid '=>$post['sid'],'status'=>1 ,'d_status!='=>1),'desc');
                            
                            //print_r($pdf);
                            //die();
                            $this->dawnload_file('./uploads/'.$pdf->img);
                            
                        }
                        */
                        
                        $this->session->set_flashdata('success', 'File Successfully downloaded!!');
                        redirect($_SERVER['HTTP_REFERER']);
                        
                    } else {
                        
                        $this->session->set_flashdata('error', 'Somthing went wrong!!');
                        redirect($_SERVER['HTTP_REFERER']);
                    }
                }
            }
            
        }
        public function download_pdf($path)
        {
            $urlFile = $path;
            $file_name = basename($urlFile);
            //save the file by using base name
            $fn = file_put_contents($file_name, file_get_contents($urlFile));
            header("Expires: 0");
            header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
            header("Cache-Control: no-store, no-cache, must-revalidate");
            header("Cache-Control: post-check=0, pre-check=0", false);
            header("Pragma: no-cache");
            header("Content-type: application/file");
            header('Content-length: ' . filesize($file_name));
            header('Content-disposition: attachment; filename="' . basename($file_name) . '"');
            readfile($file_name);
            die();
        }

        public function download_cat()
        {
            if ($this->input->post()) {
                $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');
                $this->form_validation->set_rules('name', 'Name', 'required');
                $this->form_validation->set_rules('mobile', 'Mobile', 'required|numeric|min_length[10]|max_length[10]');
                $this->form_validation->set_rules('location', 'location', 'required');
                if ($this->form_validation->run() == FALSE) {
                    $this->session->set_flashdata('error', validation_errors());
                    redirect($_SERVER['HTTP_REFERER']);
                } else {
                    $post = $this->input->post();
                    $folder = $post['folder'];
                    $data = array(
                    'name' => $post['name'],
                    'mobile' => $post['mobile'],
                    'categoryname' => $post['categoryname'],
                    'location' => $post['location'],
                    'email' => $post['email']
                    );
                    $data['enquiry_for'] = $post['enquiry_for'];
                    $indata = $this->Mainmodel->adddata('tbl_dwnload_list', $data);
                    if ($indata) {
                        $otp = rand_otp();
                        $msg = "Dear " . $post['name'] . ", Thanks for choosing Proclee.com. In case of any queries or feedback, kindly E-mail at feedback@proclee.com. Proclee";
                        
                        $send_sms = $this->main_lib->send_sms($post['mobile'], $msg, '1707167030601400480');
                        $this->session->set_flashdata('success', 'Record added successfully!!');
                        $pdf = $this->Mainmodel->gettablerow('tbl_category_document', array('d_id' => $post['cat_id'], 'ct_id ' => $post['ct_id'], 'status' => 2, 'd_status!=' => 1), 'desc');
                        $this->dawnload_file('./allimgs/legalServices/' . $folder . '/' . $pdf->img);
                        
                    } else {
                        $this->session->set_flashdata('error', 'Record Did Not Update Somthing went wrong!!');
                        redirect($_SERVER['HTTP_REFERER']);
                    }
                }
            }
            
        }
  
public function advocate_form() {
    try {
        // Get form data
        $advocate_id = $this->input->get('categoryid');
        $enquiry_for = $this->input->get('enquiry_for');
        $name = $this->input->get('name');
        $mobile = $this->input->get('mobile');
        $email = $this->input->get('email');
        $location = $this->input->get('location');
        $category_name = $this->input->get('categoryname');
        $company_name = $this->input->get('advocatecomanyname');
        $advocate_city = $this->input->get('advocatecity');

        log_message('debug', 'advocate_form called with advocate_id: ' . $advocate_id);

        // Validate required data
        if (!$advocate_id) {
            throw new Exception('Advocate ID is missing.');
        }

        if (!$name || !$mobile || !$location) {
            throw new Exception('Required fields are missing.');
        }

        // Store advocate ID in session to reveal contact details
        $this->session->set_userdata('catid', $advocate_id);

        // Log the enquiry
        $enquiry_data = [
            'name' => $name,
            'mobile' => $mobile,
            'email' => $email,
            'location' => $location,
            'advocate_id' => $advocate_id,
            'advocate_name' => $category_name,
            'advocate_company' => $company_name,
            'advocate_city' => $advocate_city,
            'enquiry_for' => $enquiry_for,
            'date_created' => date('Y-m-d H:i:s')
        ];

        // Insert enquiry into tbl_dwnload_list
        $download_data = [
            'name' => $name,
            'mobile' => $mobile,
            'email' => $email,
            'location' => $location,
            'categoryname' => $category_name,
            'advocatecomanyname' => $company_name,
            'advocatecity' => $advocate_city,
            'enquiry_for' => $enquiry_for,
        ];

        $inserted = $this->Mainmodel->adddata('tbl_dwnload_list', $download_data);

        if (!$inserted) {
            throw new Exception('Failed to save enquiry. Please try again.');
        }

        // Get advocate with updated visibility
        $advocate = $this->Mainmodel->gettablerow('tbl_members', ['m_id' => $advocate_id]);

        if (!$advocate) {
            throw new Exception('Advocate not found for ID: ' . $advocate_id);
        }

        // Get city and state info
        $cityname = getablerow('tbl_city', ['st_id' => $advocate->state_id, 'cid' => $advocate->city, 'delete_status' => 2]);
        $statename = getablerow('tbl_state', ['st_id' => $advocate->state_id, 'delete_status' => 2]);

        // Generate HTML for updated advocate card
        $data = '<div class="col-lg-4 col-12 order-lg-0 order-1 post" id="post_' . htmlspecialchars($advocate->m_id) . '">';
        $data .= '<div>';
        $data .= '<div class="shadow">';
        $data .= '<div class="top-content">';
        $data .= '<div class="img-box">';
        $data .= '<img src="' . base_url() . 'allimgs/legalServices/members/' . htmlspecialchars($advocate->logo_file) . '" class="img-fluid" alt="" height="80" width="80">';
        $data .= '</div>';
        $data .= '<div class="ms-3 company-info">';
        $data .= '<h3 class="title">' . htmlspecialchars(!empty($advocate->company) ? $advocate->company : $advocate->name) . '</h3>';
        $data .= '</div>';
        $data .= '</div>';
        $data .= '<div class="middle-content">';
        $data .= '<div class="keys">';
        $data .= '<ul class="list-items">';
        $data .= (!empty($advocate->ssn) ? '<li><i class="fa-solid fa-check"></i>Sanad Verified</li>' : '<li><i class="fa-solid fa-xmark"></i>Sanad Verified</li>');
        $data .= (!empty($advocate->govt_approved) ? '<li><i class="fa-solid fa-check"></i>Bar Council Of Madhya Pradesh</li>' : '<li><i class="fa-solid fa-xmark"></i>Bar Council Of Madhya Pradesh</li>');
        $data .= '</ul>';
        $data .= '</div>';
        
        $data .= '</div>';
        $data .= '<div class="bottom-content">';
        $data .= '<div class="common-content">';
        $data .= '<div class="col col-lg-3 common-title">Advocate Name :</div>';
        $data .= '<div class="col-8 common-desc">' . htmlspecialchars($advocate->name) . '</div>';
        $data .= '</div>';
        $data .= '<div class="common-content">';
        $data .= '<div class="col col-lg-3 common-title">Advocate Mob :</div>';
        $data .= '<div class="col-8 common-desc">' . htmlspecialchars($advocate->cno) . '</div>';
        $data .= '</div>';
        if (!empty($advocate->email_id)) {
            $data .= '<div class="common-content">';
            $data .= '<div class="col col-lg-3 common-title">Email :</div>';
            $data .= '<div class="col-8 common-desc">' . htmlspecialchars($advocate->email_id) . '</div>';
            $data .= '</div>';
        }
        $data .= '<div class="common-content">';
        $data .= '<div class="col col-lg-3 common-title">Address :</div>';
        $data .= '<div class="col-8 common-desc">' . htmlspecialchars($advocate->address) . '</div>';
        $data .= '</div>';
        $data .= '<div class="common-content">';
        $data .= '<div class="col col-lg-3 common-title">City :</div>';
        $data .= '<div class="col-8 common-desc">' . htmlspecialchars($cityname->name) . '</div>';
        $data .= '</div>';
        $data .= '<div class="common-content">';
        $data .= '<div class="col col-lg-3 common-title">State :</div>';
        $data .= '<div class="col-8 common-desc">' . htmlspecialchars($statename->st_name) . '</div>';
        $data .= '</div>';
        $data .= '<div class="common-content">';
        $data .= '<div class="col col-lg-3 common-title">Operating Since :</div>';
        $data .= '<div class="col-8 common-desc">' . htmlspecialchars($advocate->operating_from) . '</div>';
        $data .= '</div>';
        $data .= '</div>';
        $data .= '<div class="col-12">';
        $data .= '<div class="buttons">';
        $data .= '<a class="contact" href="#" data-bs-toggle="modal" data-bs-target="#mymodal_advocate" onclick="$(\'#categoryid\').val(\'' . htmlspecialchars($advocate->m_id) . '\'),$(\'#advocatecity\').val(\'' . htmlspecialchars($advocate->city) . '\'),$(\'#advocatecomanyname\').val(\'' . htmlspecialchars($advocate->company) . '\'),$(\'#categoryname\').val(\'' . htmlspecialchars($advocate->name) . '\'),$(\'#enquiry_for\').val(\'contact_proclee_from_legal_advocat\')">Contact Advocate</a>';
        // $data .= '<a class="phone" href="#" data-bs-toggle="modal" data-bs-target="#mymodal_advocate" onclick="$(\'#categoryid\').val(\'' . htmlspecialchars($advocate->m_id) . '\'),$(\'#advocatecity\').val(\'' . htmlspecialchars($advocate->city) . '\'),$(\'#advocatecomanyname\').val(\'' . htmlspecialchars($advocate->company) . '\'),$(\'#categoryname\').val(\'' . htmlspecialchars($advocate->name) . '\'),$(\'#enquiry_for\').val(\'advocate\')">Contact Advocate</a>';
        $data .= '</div>';
        $data .= '</div>';
        $data .= '</div>';
        $data .= '</div>';
        $data .= '</div>';

        log_message('debug', 'Advocate card HTML generated for ID: ' . $advocate_id);

        echo json_encode([
            'status' => 'success',
            'message' => 'Details accessed successfully',
            'data' => $data,
            'advocate_id' => $advocate_id
        ]);

    } catch (Exception $e) {
        log_message('error', 'Error in advocate_form: ' . $e->getMessage());
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
}



    public function get_more() {
        $row = $this->input->get('row');
        $rowperpage = 3; // Changed to 3

        $more_advocate = $this->Mainmodel->get_more('tbl_members', array('status' => 1, 'delete_status' => 1), $row, $rowperpage);
        $html = "";
        if (isset($more_advocate) && !empty($more_advocate)) {
            $i = $row;
            foreach ($more_advocate as $value) {
                $i++;
                $html .= '<div class="col-lg-4 col-12 order-lg-0 order-1 post" id="post_' . $value->m_id . '">';
                $html .= '<div class="shadow">';
                $html .= '<div class="top-content">';
                $html .= '<div class="img-box">';
                $html .= '<img src="' . base_url() . 'allimgs/legalServices/members/' . $value->logo_file . '" class="img-fluid" alt="" height="80" width="80">';
                $html .= '</div>';
                $html .= '<div class="ms-3 company-info">';
                $html .= '<h3 class="title">' . (!empty($value->company) ? $value->company : $value->name) . '</h3>';
                $html .= '</div>';
                $html .= '</div>';
                $html .= '<div class="middle-content">';
                $html .= '<div class="keys">';
                $html .= '<ul class="list-items">';
                $html .= (!empty($value->ssn) ? '<li><i class="fa-solid fa-check"></i>Sanad Verified</li>' : '<li><i class="fa-solid fa-xmark"></i>Sanad Verified</li>');
                $html .= (!empty($value->govt_approved) ? '<li><i class="fa-solid fa-check"></i>Bar Council of Madhya Pradesh</li>' : '<li><i class="fa-solid fa-xmark"></i>Bar Council of Madhya Pradesh</li>');
                $html .= '</ul>';
                $html .= '</div>';
               
                $html .= '</div>';
                $html .= '<div class="bottom-content">';
                $html .= '<div class="common-content">';
                $html .= '<div class="col col-lg-3 common-title">Advocate Name :</div>';
                $html .= '<div class="col-8 common-desc">' . $value->name . '</div>';
                $html .= '</div>';
                $html .= '<div class="common-content">';
                $html .= '<div class="col col-lg-3 common-title">Advocate Mob :</div>';
                if ($this->session->userdata('catid') == $value->m_id) {
                    $html .= '<div class="col-8 common-desc">' . $value->cno . '</div>';
                } else {
                    $num = $value->cno;
                    $masked_num = '******' . substr($num, -4);
                    $html .= '<div class="col-8 common-desc">' . $masked_num . '</div>';
                }
                $html .= '</div>';
                if (!empty($value->email_id)) {
                    $html .= '<div class="common-content">';
                    $html .= '<div class="col col-lg-3 common-title">Email :</div>';
                    if ($this->session->userdata('catid') == $value->m_id) {
                        $html .= '<div class="col-8 common-desc">' . $value->email_id . '</div>';
                    } else {
                        $email = $value->email_id;
                        $masked_email = str_pad(substr($email, -10), strlen($email), '*', STR_PAD_LEFT);
                        $html .= '<div class="col-8 common-desc">' . $masked_email . '</div>';
                    }
                    $html .= '</div>';
                }
                $html .= '<div class="common-content">';
                $html .= '<div class="col col-lg-3 common-title">Address :</div>';
                $html .= '<div class="col-8 common-desc">' . $value->address . '</div>';
                $html .= '</div>';
                $html .= '<div class="common-content">';
                $html .= '<div class="col col-lg-3 common-title">City :</div>';
                if (!empty($value->city) && !empty($value->state_id)) {
                    $cityname = getablerow('tbl_city', array('st_id' => $value->state_id, 'cid' => $value->city, 'delete_status' => 2));
                    $html .= '<div class="col-8 common-desc">' . $cityname->name . '</div>';
                }
                $html .= '</div>';
                $html .= '<div class="common-content">';
                $html .= '<div class="col col-lg-3 common-title">State :</div>';
                if (!empty($value->state_id)) {
                    $statename = getablerow('tbl_state', array('st_id' => $value->state_id, 'delete_status' => 2));
                    $html .= '<div class="col-8 common-desc">' . $statename->st_name . '</div>';
                }
                $html .= '</div>';
                $html .= '<div class="common-content">';
                $html .= '<div class="col col-lg-3 common-title">Operating Since :</div>';
                $html .= '<div class="col-8 common-desc">' . $value->operating_from . '</div>';
                $html .= '</div>';
                $html .= '</div>';
                $html .= '<div class="col-12">';
                $html .= '<div class="buttons">';
                if ($this->session->userdata('userLoginID')) {
                    $html .= '<a class="contact" href="#" data-bs-toggle="modal" data-bs-target="#mymodal_advocate" onclick="$(\'#categoryid\').val(\'' . $value->m_id . '\'),$(\'#advocatecity\').val(\'' . $value->city . '\'),$(\'#advocatecomanyname\').val(\'' . $value->company . '\'),$(\'#categoryname\').val(\'' . $value->name . '\'),$(\'#enquiry_for\').val(\'contact_proclee_from_legal_advocat\')">Contact Advocate</a>';
                    // $html .= '<a class="phone" href="#" data-bs-toggle="modal" data-bs-target="#mymodal_advocate" onclick="$(\'#categoryid\').val(\'' . $value->m_id . '\'),$(\'#advocatecity\').val(\'' . $value->city . '\'),$(\'#advocatecomanyname\').val(\'' . $value->company . '\'),$(\'#categoryname\').val(\'' . $value->name . '\'),$(\'#enquiry_for\').val(\'advocate\')">Contact Advocate</a>';
                } else {
                    $this->session->set_userdata('firstRefererLink', 'legal/advocate');
                    $html .= '<a class="contact" href="' . base_url('user-login') . '">Contact Advocate</a>';
                    // $html .= '<a class="contact" href="' . base_url('user-login') . '">Contact Advocate</a>';
                }
                $html .= '</div>';
                $html .= '</div>';
                $html .= '</div>';
                $html .= '</div>';
            }
        }
        echo $html;
    }

   public function searchadvocate() {
    require_once("assets/admins/vendor/autoload.php");
    require_once("assets/admins/config-cloud.php");

    $post = $this->input->get();
    log_message('debug', 'GET parameters in searchadvocate: ' . print_r($post, true));

    $log_message = "Searched Advocates";
    $searched_parameters = "";
    if (!empty($post) && is_array($post)) {
        $searched_parameters .= "Parameters: ";
        $params = [];
        if (!empty($post['city'])) {
            $city = $this->Mainmodel->gettablerow('tbl_city', array('cid' => $post['city'], 'delete_status' => 2));
            $params[] = "City: " . ($city ? $city->name : $post['city']);
        }
        if (!empty($post['adv_name'])) {
            $params[] = "Advocate Name: " . $post['adv_name'];
        }
        if (!empty($post['address'])) {
            $params[] = "Address: " . $post['address'];
        }
        if (!empty($post['experience'])) {
            $params[] = "Experience: " . $post['experience'] . " years";
        }
        $searched_parameters .= !empty($params) ? implode(", ", $params) : "No search parameters.";
    } else {
        $searched_parameters .= "No search parameters.";
    }

    $user_id = $this->session->userdata('userLoginID') ?: null;
    $html = '';
    $result_get = "No search performed.";

    $condition = array('status' => 1, 'delete_status' => 1);

    if (!empty($post['city'])) {
        $condition['city'] = $post['city'];
    }
    if (!empty($post['adv_name'])) {
        $condition['adv_name'] = $post['adv_name'];
    }
    if (!empty($post['address'])) {
        $condition['address'] = $post['address'];
    }
    if (!empty($post['experience'])) {
        $condition['experience'] = $post['experience'];
    }

   /* $row = 0;
    $rowperpage = 3;

    try {
        $search_data = $this->Mainmodel->searchadvocatebtn('tbl_members', $condition);*/

          $row = 0;
    $rowperpage = 3;
$page = (int) $this->input->get('page');
$page = ($page > 0) ? $page : 1;
$per_page = 24;
$offset = ($page - 1) * $per_page;

 try {
/* total count */
$total_rows = $this->Mainmodel->searchadvocateCount('tbl_members', $condition);
/* paginated data */
$search_data = $this->Mainmodel->searchadvocatebtn('tbl_members',$condition,$per_page,$offset);

        $result_count = !empty($search_data) ? count($search_data) : 0;
        $result_get = "Search returned " . $result_count . " advocate(s).";
        $this->db->insert('tbl_search_thing', [
            'user_id' => $user_id,
            'message' => $log_message,
            'searched_parameters' => $searched_parameters,
            'result_get' => $result_get,
            'time' => date('Y-m-d H:i:s')
        ]);

        if ($this->db->affected_rows() > 0) {
            log_message('debug', 'Successfully inserted search log into tbl_search_thing for user_id: ' . ($user_id ?? 'null'));
        } else {
            log_message('error', 'Failed to insert search log into tbl_search_thing: ' . $this->db->last_query());
        }

        if (!empty($search_data)) {
            $i = $row;
            foreach ($search_data as $value) {
                $i++;
                $html .= '<div class="col-lg-4 col-12 order-lg-0 order-1 post" id="post_' . htmlspecialchars($value->m_id ?? '') . '">';
                $html .= '<div class="shadow">';
                $html .= '<div class="top-content">';
                $html .= '<div class="img-box">';
                $html .= '<img src="' . base_url() . 'allimgs/legalServices/members/' . htmlspecialchars($value->logo_file ?? '') . '" class="img-fluid" alt="" height="80" width="80">';
                $html .= '</div>';
                $html .= '<div class="ms-3 company-info">';
                $html .= '<h3 class="title">' . htmlspecialchars(!empty($value->company) ? $value->company : ($value->name ?? 'N/A')) . '</h3>';
                $html .= '</div>';
                $html .= '</div>';
                $html .= '<div class="middle-content">';
                $html .= '<div class="keys"><ul class="list-items">';
                $html .= (!empty($value->ssn)) ? '<li><i class="fa-solid fa-check"></i>Sanad Verified</li>' : '<li><i class="fa-solid fa-xmark"></i>Sanad Verified</li>';
                $html .= (!empty($value->govt_approved)) ? '<li><i class="fa-solid fa-check"></i>Bar Council of Madhya Pradesh</li>' : '<li><i class="fa-solid fa-xmark"></i>Bar Council of Madhya Pradesh</li>';
                $html .= '</ul></div>';
                $html .= '</div>';
                $html .= '<div class="bottom-content">';
                $html .= '<div class="common-content"><div class="col col-lg-3 common-title">Advocate Name :</div><div class="col-8 common-desc">' . htmlspecialchars($value->name ?? 'N/A') . '</div></div>';
                $html .= '<div class="common-content"><div class="col col-lg-3 common-title">Advocate Mob :</div>';
                $number = $value->cno ?? '';
                $num = $number ? str_pad(substr($number, -4), strlen($number), '*', STR_PAD_LEFT) : 'N/A';
                if ($this->session->userdata('catid') == $value->m_id) {
                    $html .= '<div class="col-8 common-desc">' . htmlspecialchars($value->cno ?? 'N/A') . '</div>';
                } else {
                    $html .= '<div class="col-8 common-desc">' . htmlspecialchars($num) . '</div>';
                }
                $html .= '</div>';
                if (!empty($value->email_id)) {
                    $html .= '<div class="common-content"><div class="col col-lg-3 common-title">Email :</div>';
                    if ($this->session->userdata('catid') == $value->m_id) {
                        $html .= '<div class="col-8 common-desc">' . htmlspecialchars($value->email_id ?? 'N/A') . '</div>';
                    } else {
                        $email = $value->email_id;
                        $masked_email = str_pad(substr($email, -10), strlen($email), '*', STR_PAD_LEFT);
                        $html .= '<div class="col-8 common-desc">' . htmlspecialchars($masked_email) . '</div>';
                    }
                    $html .= '</div>';
                }
                $html .= '<div class="common-content"><div class="col col-lg-3 common-title">Address :</div><div class="col-8 common-desc">' . htmlspecialchars($value->address ?? 'N/A') . '</div></div>';
                $html .= '<div class="common-content"><div class="col col-lg-3 common-title">City :</div>';
                if (!empty($value->city) && !empty($value->state_id)) {
                    $cityname = $this->Mainmodel->gettablerow('tbl_city', array('st_id' => $value->state_id, 'cid' => $value->city, 'delete_status' => 2));
                    $html .= '<div class="col-8 common-desc">' . htmlspecialchars($cityname->name ?? 'N/A') . '</div>';
                } else {
                    $html .= '<div class="col-8 common-desc">N/A</div>';
                }
                $html .= '</div>';
                $html .= '<div class="common-content"><div class="col col-lg-3 common-title">State :</div>';
                if (!empty($value->state_id)) {
                    $statename = $this->Mainmodel->gettablerow('tbl_state', array('st_id' => $value->state_id, 'delete_status' => 2));
                    $html .= '<div class="col-8 common-desc">' . htmlspecialchars($statename->st_name ?? 'N/A') . '</div>';
                } else {
                    $html .= '<div class="col-8 common-desc">N/A</div>';
                }
                $html .= '</div>';
                $html .= '<div class="common-content"><div class="col col-lg-3 common-title">Operating Since :</div><div class="col-8 common-desc">' . htmlspecialchars($value->operating_from ?? 'N/A') . '</div></div>';
                $html .= '<div class="common-content"><div class="col col-lg-3 common-title">Experience :</div><div class="col-8 common-desc">' . (is_numeric($value->operating_from) ? (2025 - $value->operating_from) . ' years' : 'N/A') . '</div></div>';
                $html .= '</div>';
                $html .= '<div class="col-12"><div class="buttons">';
                if ($this->session->userdata('userLoginID')) {
                    $html .= '<a class="contact" href="#" data-bs-toggle="modal" data-bs-target="#mymodal_advocate" onclick="$(\'#categoryid\').val(\'' . htmlspecialchars($value->m_id ?? '') . '\'),$(\'#advocatecity\').val(\'' . htmlspecialchars($value->city ?? '') . '\'),$(\'#advocatecomanyname\').val(\'' . htmlspecialchars($value->company ?? '') . '\'),$(\'#categoryname\').val(\'' . htmlspecialchars($value->name ?? '') . '\'),$(\'#enquiry_for\').val(\'contact_proclee_from_legal_advocat\')">Contact Advocate</a>';
                    // $html .= '<a class="phone" href="#" data-bs-toggle="modal" data-bs-target="#mymodal_advocate" onclick="$(\'#categoryid\').val(\'' . htmlspecialchars($value->m_id ?? '') . '\'),$(\'#advocatecity\').val(\'' . htmlspecialchars($value->city ?? '') . '\'),$(\'#advocatecomanyname\').val(\'' . htmlspecialchars($value->company ?? '') . '\'),$(\'#categoryname\').val(\'' . htmlspecialchars($value->name ?? '') . '\'),$(\'#enquiry_for\').val(\'advocate\')">Contact Advocate</a>';
                } else {
                    $this->session->set_userdata('firstRefererLink', 'legal/advocate');
                    $html .= '<a class="contact" href="' . base_url('user-login') . '">Contact Advocate</a>';
                    // $html .= '<a class="contact" href="' . base_url('user-login') . '">Contact Advocate</a>';
                }
                $html .= '</div></div>';
                $html .= '</div>';
                $html .= '</div>';
            }
        } else {
            $html .= '<span class="text-center text-danger">No search result found...</span>';
        }

        $total_pages = ceil($total_rows / $per_page);

$html .= '<div class="col-12 text-center mt-4">';
$html .= '<ul class="pagination-custom">';

/* « PREV */
if ($page > 1) {
    $prev = $page - 1;
    $html .= '<li>
        <a href="javascript:void(0)" onclick="advocateSearch(
            \''.($post['city'] ?? '').'\',
            \''.($post['adv_name'] ?? '').'\',
            \''.($post['address'] ?? '').'\',
            \''.($post['experience'] ?? '').'\',
            '.$prev.'
        )">&laquo;</a>
    </li>';
}

/* FIRST PAGES (1 2 3) */
for ($p = 1; $p <= min(3, $total_pages); $p++) {
    $active = ($p == $page) ? 'active' : '';
    $html .= '<li class="'.$active.'">
        <a href="javascript:void(0)" onclick="advocateSearch(
            \''.($post['city'] ?? '').'\',
            \''.($post['adv_name'] ?? '').'\',
            \''.($post['address'] ?? '').'\',
            \''.($post['experience'] ?? '').'\',
            '.$p.'
        )">'.$p.'</a>
    </li>';
}

/* DOTS */
if ($total_pages > 4) {
    $html .= '<li class="dots">...</li>';
}

/* LAST PAGE */
if ($total_pages > 3) {
    $active = ($page == $total_pages) ? 'active' : '';
    $html .= '<li class="'.$active.'">
        <a href="javascript:void(0)" onclick="advocateSearch(
            \''.($post['city'] ?? '').'\',
            \''.($post['adv_name'] ?? '').'\',
            \''.($post['address'] ?? '').'\',
            \''.($post['experience'] ?? '').'\',
            '.$total_pages.'
        )">'.$total_pages.'</a>
    </li>';
}

/* NEXT » */
if ($page < $total_pages) {
    $next = $page + 1;
    $html .= '<li>
        <a href="javascript:void(0)" onclick="advocateSearch(
            \''.($post['city'] ?? '').'\',
            \''.($post['adv_name'] ?? '').'\',
            \''.($post['address'] ?? '').'\',
            \''.($post['experience'] ?? '').'\',
            '.$next.'
        )">&raquo;</a>
    </li>';
}

$html .= '</ul></div>';


$html .= '
<style>
.pagination-custom {
    list-style: none;
    padding: 8px 12px;
    margin: 0;
    display: inline-flex;
    gap: 6px;
    background: #eaf4f7;
    border-radius: 6px;
}

.pagination-custom li a {
    display: inline-block;
    min-width: 36px;
    height: 36px;
    line-height: 34px;
    text-align: center;
    border: 1px solid #dcdcdc;
    border-radius: 4px;
    color: #0984e3;
    background: #fff;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.2s ease;
}

.pagination-custom li a:hover {
    background: #0984e3;
    color: #fff;
    border-color: #0984e3;
}

.pagination-custom li.active a {
    background: #0984e3;
    color: #fff;
    border-color: #0984e3;
    font-weight: 600;
}

.pagination-custom li.dots {
    padding: 6px 10px;
    color: #555;
}
</style>
';

    } catch (Exception $e) {
        log_message('error', 'Error in searchadvocate: ' . $e->getMessage());
        $html = '<div class="alert alert-danger">An error occurred while processing your search. Please try again later.</div>';
    }

    if (empty($post)) {
        $this->db->insert('tbl_search_thing', [
            'user_id' => $user_id,
            'message' => $log_message,
            'searched_parameters' => $searched_parameters,
            'result_get' => $result_get,
            'time' => date('Y-m-d H:i:s')
        ]);
        log_message('debug', 'Logged empty search in tbl_search_thing for user_id: ' . ($user_id ?? 'null'));
        $html = '<span class="text-center text-danger">No search result found...</span>';
    }

    echo $html;
}

    public function property_consultant_form() {
        $post = $this->input->get();

        if ($post['en_name']) {
            $data = array(
                'name' => $post['en_name'],
                'mobile' => $post['en_mobile'],
                'city' => $post['en_location'],
                'email' => $post['en_email'],
                'section' => $post['section'],
                'subject' => $post['subject'],
            );

            $indata = $this->Mainmodel->adddata("tbl_enquiry_dialog", $data);
            if ($indata) {
                $msg = "Dear " . $post['name'] . ", Thanks for choosing Proclee.com. In case of any queries or feedback, kindly E-mail at feedback@proclee.com. Proclee";
                $send_sms = $this->main_lib->send_sms($post['mobile'], $msg, '1707167030601400480');
                $formdata = $this->Mainmodel->gettablerow('tbl_dwnload_list', array('categoryid' => $post['categoryid']));
                $this->session->set_userdata('catid', $formdata->categoryid);
                echo json_encode(['status' => 'success', 'message' => 'Record Saved Successfully']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Record Did Not Update Something went wrong!!']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Record Did Not Update Something went wrong!!']);
        }
    }

            
    function dawnload_file($path)
    {
        
        if (file_exists($path) && is_file($path)) {
            
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename=' . basename($path));
            header('Content-Transfer-Encoding: binary');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            // header('Content-Length: ' . filesize($path));
            set_time_limit(0);
            @readfile($path); //"@" is an error control operator to suppress errors
            
        } else {
            
            // file doesn't exist
            die('Error: The file ' . basename($path) . ' does not exist!');
        }
        
    }
                
 public function city()
    {
        $state_id = $this->input->get('state_id');
        $get_city = $this->Mainmodel->get_data('tbl_city', array('st_id' => $state_id), 'name', 'ASC');
        echo '<option value="">Select City*</option>';
        foreach ($get_city as $value) {
            echo '<option value="' . $value->cid . '">' . $value->name . '</option>';
        }
    }
                
    function searchcategory()
    {
            $value = $this->input->get('value');
            $sid = $this->input->get('sid');
            $service_data = $this->Mainmodel->search_category('tbl_legal_service_cat', $value, $sid);
            $i = 0;
            if (!empty($service_data)) {
                foreach ($service_data as $value) { ?>
<div class="<?php if ($i % 2 == 0) {
                        echo "odd";
                    } else {
                        echo "even";
                    } ?> d-flex">
    <p><i class="fas fa-hand-point-right"></i>
        <a href="<?= base_url('property/') . base64_encode($value->d_id) ?>"><?= $value->title ?></a>
    </p>
</div>
<?php $i++;
                }
            }
    }
            
public function searchlegalformatcat()
{
    $value = $this->input->get('value', TRUE);
    $service_data = $this->Mainmodel->search_legal_category('tbl_category_document', $value);
    $i = 0;

    if (!empty($service_data)) {
        foreach ($service_data as $value) { 
            ?>
<div class="<?php echo ($i % 2 == 0) ? 'odd' : 'even'; ?> d-flex">
    <p><i class="fas fa-hand-point-right"></i>
        <a href="javascript:void(0)" class="button" data-bs-toggle="modal" data-bs-target="#mymodal<?= $value->d_id ?>"
            onclick="logActLawClick(<?= $value->d_id ?>, '<?= addslashes($value->title) ?>')"><?= $value->title ?></a>
    </p>
</div>

<!-- Modal code remains unchanged -->
<div class="propertymodel modal fade text-center" id="mymodal<?= $value->d_id ?>">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body py-4">
                <div class="">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <form action="<?= base_url('download_cat') ?>" method="post">
                        <?= csrftoken() ?>
                        <div class="row">
                            <div class="col-lg-4 d-flex flex-column justify-content-center border-end">
                                <a href="<?= base_url() ?>">
                                    <img class="img-fluid" src="<?= base_url('assets/images/logo-proclee.png') ?>"
                                        style="width: 120px;">
                                </a>
                                <p class="mb-0">Kindly fill up basic enquiry detail to download the file.</p>
                            </div>
                            <div class="col-lg-8">
                                <div class="form">
                                    <h3>Contact Form</h3>
                                    <?php if ($this->session->flashdata('error')){ ?>
                                    <div class="text-danger">
                                        <?= $this->session->flashdata('error'); ?>
                                    </div>
                                    <?php } ?>
                                    <?php if ($this->session->flashdata('success')){ ?>
                                    <div class="text-primary">
                                        <?= $this->session->flashdata('success'); ?>
                                    </div>
                                    <?php } ?>
                                    <input type="hidden" name="downloadno" value="">
                                    <input type="hidden" name="ct_id" value="<?= $value->ct_id ?>">
                                    <input type="hidden" name="cat_id" value="<?= $value->d_id ?>">
                                    <input type="hidden" name="folder" value="manage_category">
                                    <input type="hidden" id="enquiry_for" name="enquiry_for" value="legal_formate">
                                    <input type="hidden" name="categoryname" id="cat<?= $value->d_id ?>" required
                                        value="<?= $value->title ?>">
                                    <div class="form-group mb-3">
                                        <label for="name"><i class="fas fa-user"></i></label>
                                        <input type="text" name="name" id="name" class="form-control"
                                            placeholder="Name*" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="mobile"><i class="fas fa-phone"></i></label>
                                        <input type="text" name="mobile" id="mobile" class="form-control"
                                            placeholder="Mobile*" required>
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="email"><i class="fas fa-envelope"></i></label>
                                        <input type="email" name="email" id="email" class="form-control"
                                            placeholder="Email">
                                    </div>
                                    <div class="form-group mb-3">
                                        <label for="location"><i class="fa-map-marker-alt fas"></i></label>
                                        <input type="text" name="location" id="location" class="form-control"
                                            placeholder="City*" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn">Submit</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $i++; } 
    } else {
        echo '<p>No results found.</p>';
    }
}

        
                                 
     public function rera_approved_projects()
    {
        /***************23-04-2025*********************/
        // if (!$this->session->userdata('userLoginID')) {
        //     $this->session->set_userdata('firstRefererLink', $this->uri->uri_string());
        //     redirect(base_url('user-login'));
        // }
    
        /************* Log Page Visit *************/
        $this->Mainmodel->user_logs(
            "Visited RERA Approved Projects Page",
            "User visited the RERA Approved Projects page to explore legal services.",
            14 // Assign a relevant log category ID for RERA-related actions
        );
    
        /***************23-04-2025*********************/
        $data['service_data'] = $this->Mainmodel->getdata('tbl_legal_service_cat', array('sid ' => 6, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 6, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 6));
        $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 6, 'd_status!=' => 1, 'status' => 1));
        $data['auction_notice'] = $this->Mainmodel->getdata('tbl_rera', array('pn_status' => 1, 'delete_status' => 2));
        $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
        $get_document_amount = $this->Mainmodel->gettablerow('tbl_webconfig', array('id' => '1'));
    
        $data['document_amount'] = $get_document_amount->view_document_amount;
    $data['user_email'] = $this->session->userdata('userLoginEmail');
    $data['allowed_emails'] = $this->config->item('allowed_emails');
        $this->load->view('front/rera_approved_projects', $data);
        /*************** end **************************/
    }
                                        
    

    public function rera_approved_update_form()
    {
        
        if (!empty($this->session->userdata('userLoginID'))) {
           
            if ($this->input->post()) {
                $tncppic="";
				if (!empty($_FILES['tncppic']['name'])) {
					$filnename = $_FILES['tncppic']['tmp_name'];
					$tncppic  = $this->fileuplod('tncppic',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}

                $rera_approvalpic="";
				if (!empty($_FILES['rera_approvalpic']['name'])) {
					$filnename = $_FILES['rera_approvalpic']['tmp_name'];
					$rera_approvalpic  = $this->fileuplod('rera_approvalpic',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}

                $builder_projectpic="";
				if (!empty($_FILES['builder_projectpic']['name'])) {
					$filnename = $_FILES['builder_projectpic']['tmp_name'];
					$builder_projectpic  = $this->fileuplod('builder_projectpic',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $post_data = array(
                    'name'=>$this->input->post('name'),
                    'type_page'=>2,
                    'user_id'=>$this->session->userdata('userLoginID'),
                    'state_id'=>$this->input->post('state_id'),
                    'city_id'=>$this->input->post('city_id'),
                    'tehsil'=>$this->input->post('tehsil'),
                    'address'=>$this->input->post('address'),
                    'tncp_lay_out'=> $tncppic,
                    'rera_approval'=> $rera_approvalpic,
                    'builder_project'=> $builder_projectpic
                );
                // print_r($post_data); exit;  
                $data1['insert_data'] = $this->Mainmodel->adddata('tbl_legal_service_updation', $post_data);
                if ($data1['insert_data']) {
                    
                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Your data has been submitted successfully!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');
                    redirect(base_url('legal/rera-approved-projects'));
                } else {

                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i>Oops! Somthing Went Wrong Please Try Again!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');

                    redirect(base_url('legal/rera-approved-update-form'));
                }
                
            }
            else {
                $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
                $this->load->view('front/rera_approved_update_form', $data);
            }
            
            
        }
        else {
            redirect(base_url());
        }
    }
                                        
                                        
    public function tncp_update_form()
    {
        
        if (!empty($this->session->userdata('userLoginID'))) {
            

            if ($this->input->post()) {
                $file_tncp="";
				if (!empty($_FILES['file_tncp']['name'])) {
					$filnename = $_FILES['file_tncp']['tmp_name'];
					$file_tncp  = $this->fileuplod('file_tncp',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $post_data = array(
                    'name'=>$this->input->post('name'),
                    'type_page'=>1,
                    'user_id'=>$this->session->userdata('userLoginID'),
                    'state_id'=>$this->input->post('state_id'),
                    'city_id'=>$this->input->post('city_id'),
                    'tehsil'=>$this->input->post('tehsil'),
                    'address'=>$this->input->post('address'),
                    'tncp_lay_out'=> $file_tncp
                );
                // print_r($post_data); exit;  
                $data1['insert_data'] = $this->Mainmodel->adddata('tbl_legal_service_updation', $post_data);
                if ($data1['insert_data']) {
                    
                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Your data has been submitted successfully!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');
                    redirect(base_url('legal/tncp-approved-projects'));
                } else {

                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i>Oops! Somthing Went Wrong Please Try Again!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');

                    redirect(base_url('legal/tncp-update-form'));
                }
                
            }
            else {

                $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
                $this->load->view('front/tncp_update_form', $data);
            }
            
            
        }
        else {
            redirect(base_url());
        }
    }
                                        
                                        
    public function loan_consultant()
    {
          $this->Mainmodel->user_logs(
            "Visited Loan Consultant Page",
            "Viewed page content",
            1 // Use categoryid = 1 for Loan Consultant
        );
        $data['service_data'] = $this->Mainmodel->getdata('tbl_legal_service_cat', array('sid ' => 8, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 8, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 8));
        $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 8, 'd_status!=' => 1, 'status' => 1));
        $data['auction_notice'] = $this->Mainmodel->getdata('tbl_auction_notice', array('pn_status' => 1, 'delete_status' => 1));
        $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
        $data['bank'] = $this->Mainmodel->getdata("tbl_bank", array('del_status' => 2), "ASC", "bank_name");
        
        $this->load->view('front/loan_consultant', $data);
    }

    public function loan_consultant_update_form()
    {
        
        if (!empty($this->session->userdata('userLoginID'))) {
           
            if ($this->input->post()) {
                $file_loan_consultant="";
				if (!empty($_FILES['file_loan_consultant']['name'])) {
					$filnename = $_FILES['file_loan_consultant']['tmp_name'];
					$file_loan_consultant  = $this->fileuplod('file_loan_consultant',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $post_data = array(
                    'name'=>$this->input->post('name'),
                    'type_page'=>5,
                    'user_id'=>$this->session->userdata('userLoginID'),
                    'state_id'=>$this->input->post('state_id'),
                    'city_id'=>$this->input->post('city_id'),
                    'tehsil'=>$this->input->post('tehsil'),
                    'address'=>$this->input->post('address'),
                    'loan_consultant_file'=> $file_loan_consultant
                );
                // print_r($post_data); exit;  
                $data1['insert_data'] = $this->Mainmodel->adddata('tbl_legal_service_updation', $post_data);
                if ($data1['insert_data']) {
                    
                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Your data has been submitted successfully!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');
                    redirect(base_url('legal/loan-consultant'));
                } else {

                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i>Oops! Somthing Went Wrong Please Try Again!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');

                    redirect(base_url('legal/loan-consultant-update-form'));
                }
                
            }
            else {
                $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
                $this->load->view('front/loan_consultant_update_form', $data);
            }
            
            
        }
        else {
            redirect(base_url());
        } 
    }
                                        
             public function ed_list()
    {
         /*************** Log Page Visit *************/
    if ($this->session->userdata('userLoginID')) {
        $this->Mainmodel->user_logs(
            "Visited Enforcement Directorate Attachments Page",
            "User visited the Enforcement Directorate Attachments page .",
            17 // Assign a relevant log category ID for litigation-related actions
        );
    }
        $condition = array('del_status' => 2, 'pn_status' => 1);
    
        if ($this->input->get('pao_no')) {
            $condition['pao_no'] = $this->input->get('pao_no');
        }
        if ($this->input->get('date')) {
            $condition['date'] = $this->input->get('date');
        }
        if ($this->input->get('address')) {
            $condition['address'] = $this->input->get('address');
        }
    
        $data['ed_list'] = $this->Mainmodel->getdata('tbl_ed_list', $condition);
        $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
            $data['user_email'] = $this->session->userdata('userLoginEmail');
        $this->load->view('front/ed_list', $data);
    }     
    public function search_ed_list()
{
    // Retrieve GET parameters
    $post = $this->input->get();

    // Debug: Log GET parameters
    log_message('debug', 'GET parameters in search_ed_list: ' . print_r($post, true));

    // Construct dynamic log message
    $log_message = "Searched ED List";
    $searched_parameters = "";
    $customer_input = []; // Initialize customer_input
    if (!empty($post) && is_array($post)) {
        $searched_parameters .= "Parameters: ";
        $params = [];
        if (!empty($post['pao_no'])) {
            $params[] = "PAO No: " . $post['pao_no'];
            $customer_input['pao_no'] = $post['pao_no'];
        }
        if (!empty($post['date'])) {
            $params[] = "Date: " . $post['date'];
            $customer_input['date'] = $post['date'];
        }
        if (!empty($post['address'])) {
            $params[] = "Address: " . $post['address'];
            $customer_input['address'] = $post['address'];
        }
        if (!empty($post['colony_name'])) {
            $params[] = "Colony: " . $post['colony_name'];
            $customer_input['colony_name'] = $post['colony_name'];
        }
        if (!empty($post['state_id'])) {
            $state = $this->Mainmodel->gettablerow('tbl_state', array('st_id' => $post['state_id']));
            $params[] = "State: " . ($state ? $state->st_name : $post['state_id']);
            $customer_input['state_id'] = $post['state_id'];
            $customer_input['state_name'] = $state ? $state->st_name : $post['state_id'];
        }
        if (!empty($post['city_id'])) {
            $city = $this->Mainmodel->gettablerow('tbl_city', array('cid' => $post['city_id']));
            $params[] = "City: " . ($city ? $city->name : $post['city_id']);
            $customer_input['city_id'] = $post['city_id'];
            $customer_input['city_name'] = $city ? $city->name : $post['city_id'];
        }
        if (!empty($post['tehsil'])) {
            $params[] = "Tehsil: " . $post['tehsil'];
            $customer_input['tehsil'] = $post['tehsil'];
        }
        $searched_parameters .= implode(", ", $params);
    } else {
        $searched_parameters .= "No search parameters.";
    }

    // Debug: Log customer_input
    log_message('debug', 'Customer Input for search_ed_list: ' . print_r($customer_input, true));

    $user_id = $this->session->userdata('userLoginID') ?: null;

    // Build the query based on the search criteria
    $this->db->select('*');
    $this->db->from('tbl_ed_list');
    if (!empty($post['pao_no'])) {
        $this->db->where('pao_no', $post['pao_no']);
    }
    if (!empty($post['date'])) {
        $this->db->where('date', $post['date']);
    }
    if (!empty($post['address'])) {
        $this->db->like('address', $post['address']);
    }
    if (!empty($post['colony_name'])) {
        $this->db->group_start();
        $this->db->like('colony_name', $post['colony_name']);
        $this->db->or_like('address', $post['colony_name']);
        $this->db->group_end();
    }
   /* if (!empty($post['state_id'])) {
        $this->db->where('state_id', $post['state_id']);
    }
    if (!empty($post['city_id'])) {
        $this->db->where('city_id', $post['city_id']);
    }
    if (!empty($post['tehsil'])) {
        $this->db->like('tehsil', $post['tehsil']);
    }*/

    $query = $this->db->get();
    $results = $query->result();

    // Log search to tbl_search_thing
    $result_count = !empty($results) ? count($results) : 0;
    $result_get = "Search returned " . $result_count . " ED List record(s).";
    $this->db->insert('tbl_search_thing', [
        'user_id' => $user_id,
        'message' => $log_message,
        'searched_parameters' => $searched_parameters,
        'result_get' => $result_get,
        'time' => date('Y-m-d H:i:s')
    ]);

    // Prepare data for the view
    $get_document_amount = $this->Mainmodel->gettablerow('tbl_webconfig', array('id' => '1'));
    $data['document_amount'] = $get_document_amount->view_document_amount;
    $data['results'] = $results;
    $data['user_email'] = $this->session->userdata('userLoginEmail');
    $data['customer_input'] = $customer_input; // Pass customer_input to the view

    // Load the view with the results
    $this->load->view('front/ed_list_results', $data);
}                                                     
    public function rera_litigation()
{
    /*************** Log Page Visit *************/
    if ($this->session->userdata('userLoginID')) {
        $this->Mainmodel->user_logs(
            "Visited RERA Litigation Page",
            "User visited the RERA Litigation page to explore legal services.",
            15 // Assign a relevant log category ID for litigation-related actions
        );
    }
     $get_document_amount = $this->Mainmodel->gettablerow('tbl_webconfig', array('id' => '1'));
    $data['document_amount'] = $get_document_amount->view_document_amount;

    $data['service_data'] = $this->Mainmodel->getdata('tbl_legal_service_cat', array('sid ' => 6, 'status' => 1, 'd_status!=' => 1), 'desc');
    $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 6, 'status' => 1, 'd_status!=' => 1), 'desc');
    $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 6));
    $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 6, 'd_status!=' => 1, 'status' => 1));
    $data['auction_notice'] = $this->Mainmodel->getdata('tbl_rera', array('pn_status' => 1, 'delete_status' => 2));
    $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
    $data['user_email'] = $this->session->userdata('userLoginEmail');
    $data['allowed_emails'] = $this->config->item('allowed_emails');


    $this->load->view('front/rera_litigation', $data);
}

     
    public function rera_litigation_update_form()
    {
        
        if (!empty($this->session->userdata('userLoginID'))) {
           
            if ($this->input->post()) {
                $file_rera_litigation="";
				if (!empty($_FILES['file_rera_litigation']['name'])) {
					$filnename = $_FILES['file_rera_litigation']['tmp_name'];
					$file_rera_litigation  = $this->fileuplod('file_rera_litigation',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $post_data = array(
                    'name'=>$this->input->post('name'),
                    'type_page'=>3,
                    'user_id'=>$this->session->userdata('userLoginID'),
                    'state_id'=>$this->input->post('state_id'),
                    'city_id'=>$this->input->post('city_id'),
                    'tehsil'=>$this->input->post('tehsil'),
                    'address'=>$this->input->post('address'),
                    'rera_litigation'=> $file_rera_litigation
                );
                // print_r($post_data); exit;  
                $data1['insert_data'] = $this->Mainmodel->adddata('tbl_legal_service_updation', $post_data);
                if ($data1['insert_data']) {
                    
                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Your data has been submitted successfully!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');
                    redirect(base_url('legal/rera-litigation'));
                } else {

                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i>Oops! Somthing Went Wrong Please Try Again!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');

                    redirect(base_url('legal/rera-litigation-update-form'));
                }
                
            }
            else {
                $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
                $this->load->view('front/rera_litigation_update_form', $data);
            }
            
            
        }
        else {
            redirect(base_url());
        } 
    }


    public function real_estate()
    {
        $data['service_data'] = $this->Mainmodel->getdata('tbl_legal_service_cat', array('sid ' => 8, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 8, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 8));
        $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 8, 'd_status!=' => 1, 'status' => 1));
        $data['auction_notice'] = $this->Mainmodel->getdata('tbl_auction_notice', array('pn_status' => 1, 'delete_status' => 1));
        $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
        $data['bank'] = $this->Mainmodel->getdata("tbl_bank", array('del_status' => 2), "ASC", "bank_name");
        
        $this->load->view('front/real_estate', $data);
    }

    public function real_estate_update_form()
    {
        
        if (!empty($this->session->userdata('userLoginID'))) {
           
            if ($this->input->post()) {
                $file_realestate="";
				if (!empty($_FILES['file_realestate']['name'])) {
					$filnename = $_FILES['file_realestate']['tmp_name'];
					$file_realestate  = $this->fileuplod('file_realestate',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $post_data = array(
                    'name'=>$this->input->post('name'),
                    'type_page'=>6,
                    'user_id'=>$this->session->userdata('userLoginID'),
                    'state_id'=>$this->input->post('state_id'),
                    'city_id'=>$this->input->post('city_id'),
                    'tehsil'=>$this->input->post('tehsil'),
                    'address'=>$this->input->post('address'),
                    'real_estate_file'=> $file_realestate
                );
                // print_r($post_data); exit;  
                $data1['insert_data'] = $this->Mainmodel->adddata('tbl_legal_service_updation', $post_data);
                if ($data1['insert_data']) {
                    
                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Your data has been submitted successfully!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');
                    redirect(base_url('legal/real-estate'));
                } else {

                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i>Oops! Somthing Went Wrong Please Try Again!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');

                    redirect(base_url('legal/real-estate-update-form'));
                }
                
            }
            else {
                $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
                $this->load->view('front/realestate_update_form', $data);
            }
            
            
        }
        else {
            redirect(base_url());
        } 
    }


    public function property_court_update_form()
    {
        
        if (!empty($this->session->userdata('userLoginID'))) {
           
            if ($this->input->post()) {
                $file_propertycourt="";
				if (!empty($_FILES['$file_propertycourt']['name'])) {
					$filnename = $_FILES['$file_propertycourt']['tmp_name'];
					$file_propertycourt  = $this->fileuplod('$file_propertycourt',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $post_data = array(
                    'name'=>$this->input->post('name'),
                    'type_page'=>8,
                    'user_id'=>$this->session->userdata('userLoginID'),
                    'khasra_no'=>$this->input->post('khasra_no'),
                    'town'=>$this->input->post('town'),
                    'tehsil'=>$this->input->post('tehsil'),
                    'state_id'=>$this->input->post('state_id'),
                    'city_id'=>$this->input->post('city_id'),
                    'address'=>$this->input->post('address'),
                    'notice_propertycourt_img'=> $file_propertycourt
                );
                // print_r($post_data); exit;  
                $data1['insert_data'] = $this->Mainmodel->adddata('tbl_legal_service_updation', $post_data);
                if ($data1['insert_data']) {
                    
                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Your data has been submitted successfully!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');
                    redirect(base_url('legal/property-court-cases'));
                } else {

                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i>Oops! Somthing Went Wrong Please Try Again!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');

                    redirect(base_url('legal/property-court-update-form'));
                }
                
                
            }
            else {
                $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
                $this->load->view('front/property_court_update_form', $data);
            }
            
            
        }
        else {
            redirect(base_url());
        }  
    }

                                                                    
    public function  loanconsultant_update()
    {
        $data['service_data'] = $this->Mainmodel->getdata('tbl_legal_service_cat', array('sid ' => 8, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 8, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 8));
        $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 8, 'd_status!=' => 1, 'status' => 1));
        $data['auction_notice'] = $this->Mainmodel->getdata('tbl_auction_notice', array('pn_status' => 1, 'delete_status' => 1));
        $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
        $data['bank'] = $this->Mainmodel->getdata("tbl_bank", array('del_status' => 2), "ASC", "bank_name");
        
        $this->load->view('front/loanconsultant_update', $data);
    }
                                                                         
    public function  propertylegal_update()
    {
        $data['service_data'] = $this->Mainmodel->getdata('tbl_legal_service_cat', array('sid ' => 8, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 8, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 8));
        $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 8, 'd_status!=' => 1, 'status' => 1));
        $data['auction_notice'] = $this->Mainmodel->getdata('tbl_auction_notice', array('pn_status' => 1, 'delete_status' => 1));
        $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
        $data['bank'] = $this->Mainmodel->getdata("tbl_bank", array('del_status' => 2), "ASC", "bank_name");
        
        $this->load->view('front/propertylegal_update', $data);
    }
                                        
                                                                       
    public function advocate_advisor_search()
    {
        $data['service_data'] = $this->Mainmodel->getdata('tbl_legal_service_cat', array('sid ' => 8, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 8, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 8));
        $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 8, 'd_status!=' => 1, 'status' => 1));
        $data['auction_notice'] = $this->Mainmodel->getdata('tbl_auction_notice', array('pn_status' => 1, 'delete_status' => 1));
        $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
        $data['bank'] = $this->Mainmodel->getdata("tbl_bank", array('del_status' => 2), "ASC", "bank_name");
        
        $this->load->view('front/advocate_advisor_search', $data);
    }
                                        
                                    
    public function property_consultant_input_form()
    {
        $data['service_data'] = $this->Mainmodel->getdata('tbl_legal_service_cat', array('sid ' => 8, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 8, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 8));
        $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 8, 'd_status!=' => 1, 'status' => 1));
        $data['auction_notice'] = $this->Mainmodel->getdata('tbl_auction_notice', array('pn_status' => 1, 'delete_status' => 1));
        $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
        $data['bank'] = $this->Mainmodel->getdata("tbl_bank", array('del_status' => 2), "ASC", "bank_name");
        
        $this->load->view('front/property_consultants_realtors', $data);
    }
                                        
    
    public function public_notice_update_form()
    {
        
        if (!empty($this->session->userdata('userLoginID'))) {
           
            if ($this->input->post()) {
                $notice_dispute_img="";
				if (!empty($_FILES['notice_dispute_img']['name'])) {
					$filnename = $_FILES['notice_dispute_img']['tmp_name'];
					$notice_dispute_img  = $this->fileuplod('notice_dispute_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_lostfound_img="";
				if (!empty($_FILES['notice_lostfound_img']['name'])) {
					$filnename = $_FILES['notice_lostfound_img']['tmp_name'];
					$notice_lostfound_img  = $this->fileuplod('notice_lostfound_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_mortgaged_img="";
				if (!empty($_FILES['notice_mortgaged_img']['name'])) {
					$filnename = $_FILES['notice_mortgaged_img']['tmp_name'];
					$notice_mortgaged_img  = $this->fileuplod('notice_mortgaged_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_possession_img="";
				if (!empty($_FILES['notice_possession_img']['name'])) {
					$filnename = $_FILES['notice_possession_img']['tmp_name'];
					$notice_possession_img  = $this->fileuplod('notice_possession_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_forgedfake_img="";
				if (!empty($_FILES['notice_forgedfake_img']['name'])) {
					$filnename = $_FILES['notice_forgedfake_img']['tmp_name'];
					$notice_forgedfake_img  = $this->fileuplod('notice_forgedfake_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_attorny_img="";
				if (!empty($_FILES['notice_attorny_img']['name'])) {
					$filnename = $_FILES['notice_attorny_img']['tmp_name'];
					$notice_attorny_img  = $this->fileuplod('notice_attorny_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_court_img="";
				if (!empty($_FILES['notice_court_img']['name'])) {
					$filnename = $_FILES['notice_court_img']['tmp_name'];
					$notice_court_img  = $this->fileuplod('notice_court_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_purchase_img="";
				if (!empty($_FILES['notice_purchase_img']['name'])) {
					$filnename = $_FILES['notice_purchase_img']['tmp_name'];
					$notice_purchase_img  = $this->fileuplod('notice_purchase_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_nomination_img="";
				if (!empty($_FILES['notice_nomination_img']['name'])) {
					$filnename = $_FILES['notice_nomination_img']['tmp_name'];
					$notice_nomination_img  = $this->fileuplod('notice_nomination_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_other_img="";
				if (!empty($_FILES['notice_other_img']['name'])) {
					$filnename = $_FILES['notice_other_img']['tmp_name'];
					$notice_other_img  = $this->fileuplod('notice_other_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $post_data = array(
                    'name'=>$this->input->post('name'),
                    'email'=>$this->input->post('email'),
                    'phone'=>$this->input->post('phone'),
                    'state_id'=>$this->input->post('state_id'),
                    'city_id'=>$this->input->post('city_id'),
                    'type_page'=>7,
                    'user_id'=>$this->session->userdata('userLoginID'),
                    'news_id'=>$this->input->post('news_id'),
                    'date_ofpublicationnews'=>date('Y-m-d',strtotime($this->input->post('date_ofpublicationnews'))),
                    'plot_no'=>$this->input->post('plot_no'),
                    'colony_name'=>$this->input->post('colony_name'),
                    'tehsil'=>$this->input->post('tehsil'),
                    'address'=>$this->input->post('address'),
                    'notice_dispute_img'=> $notice_dispute_img,
                    'notice_lostfound_img'=> $notice_lostfound_img,
                    'notice_mortgaged_img'=> $notice_mortgaged_img,
                    'notice_possession_img'=> $notice_possession_img,
                    'notice_forgedfake_img'=> $notice_forgedfake_img,
                    'notice_attorny_img'=> $notice_attorny_img,
                    'notice_court_img'=> $notice_court_img,
                    'notice_purchase_img'=> $notice_purchase_img,
                    'notice_nomination_img'=> $notice_nomination_img,
                    'notice_other_img'=> $notice_other_img
                );
                //print_r($post_data); exit;  
                $data1['insert_data'] = $this->Mainmodel->adddata('tbl_legal_service_updation', $post_data);
                if ($data1['insert_data']) {
                    
                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Your data has been submitted successfully!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');
                    redirect(base_url('legal/publicnotice'));
                } else {

                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i>Oops! Somthing Went Wrong Please Try Again!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');

                    redirect(base_url('legal/public-notice-update-form'));
                }
                
            }
            else {
                $data['newspapers'] = $this->Mainmodel->getdata('tbl_newspaper', array('nt_status' => 1));
                $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 2));
                $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
                $this->load->view('front/public_notice_update_form', $data);
            }
            
            
        }
        else {
            redirect(base_url());
        }
    }
                                                                                                        
public function search_rera()
{

   if (!$this->session->userdata('userLoginID')) {
    $this->session->set_userdata('firstRefererLink', 'legal/rera-approved-projects');
    echo json_encode(['status' => 'login_required']);
    return;
}
    // Retrieve GET parameters
    $post = $this->input->get();

     $plot_or_khasra = trim($post['plot_or_khasra'] ?? '');
     $plot = $plot_or_khasra; 
    // Debug: Log GET parameters
    log_message('debug', 'GET parameters in search_rera: ' . print_r($post, true));

    // Construct dynamic log message
    $log_message = "Searched RERA Projects";
    $searched_parameters = "";
    if (!empty($post) && is_array($post)) {
        $searched_parameters .= "Parameters: ";
        $params = [];
        if (!empty($post['p_name'])) {
            $params[] = "Project Name: " . $post['p_name'];
        }
          if (!empty($plot_or_khasra)) {
        $params[] = "Plot/Khasra No: " . $plot_or_khasra;
        }
        /*if (!empty($post['plot_no'])) {
            $params[] = "Plot No: " . $post['plot_no'];
        }
        if (!empty($post['khasra_no'])) {
            $params[] = "Khasra No: " . $post['khasra_no'];
        }*/
        if (!empty($post['colony_name'])) {
            $params[] = "Colony: " . $post['colony_name'];
        }
        if (!empty($post['area'])) {
            $params[] = "Area: " . $post['area'];
        }
        if (!empty($post['tehsil'])) {
            $params[] = "Tehsil: " . $post['tehsil'];
        }
        if (!empty($post['rera_reg_no'])) {
            $params[] = "RERA Registration No: " . $post['rera_reg_no'];
        }
        if (!empty($post['address'])) {
            $params[] = "Address: " . $post['address'];
        }
        if (!empty($post['city_id'])) {
            $city = $this->Mainmodel->gettablerow('tbl_city', array('cid' => $post['city_id']));
            $params[] = "City: " . ($city ? $city->name : $post['city_id']);
        }
        if (!empty($post['state_id'])) {
            $state = $this->Mainmodel->gettablerow('tbl_state', array('st_id' => $post['state_id']));
            $params[] = "State: " . ($state ? $state->st_name : $post['state_id']);
        }
        $searched_parameters .= implode(", ", $params);
    } else {
        $searched_parameters .= "No search parameters.";
    }

    $user_id = $this->session->userdata('userLoginID') ?: null;
    $html = '';
    $result_get = null;

    if (!empty($post)) {
        $condition = array(
            'delete_status' => 2,
        );
        
        if (!empty($post['p_name'])) {
            $condition['name'] = $post['p_name'];
        }
        
        if (!empty($post['state_id'])) {
            $condition['state_id'] = $post['state_id'];
        }
        if (!empty($post['city_id'])) {
            $condition['city_id'] = $post['city_id'];
        }
        /*if (!empty($post['plot_no'])) {
            $condition['plot_no'] = $post['plot_no'];
            $plot = $post['plot_no'];
        } else {
            $plot = '';
        }
        
        if (!empty($post['khasra_no'])) {
            $condition['khasra_no'] = $post['khasra_no'];
        }*/

        /* if (!empty($plot_or_khasra)) {
        $condition[] = "Plot/Khasra No: " . $plot_or_khasra;
        }*/

    if (!empty($plot_or_khasra)) {
    $plot_or_khasra = trim($plot_or_khasra);
    $this->db->group_start();
    // match anywhere: 202, 202/1, P-202, Khasra 202 etc.
    $this->db->like('plot_no', $plot_or_khasra, 'both');
    $this->db->or_like('khasra_no', $plot_or_khasra, 'both');
    $this->db->group_end();
}


       if (!empty($post['colony_name'])) {
    $this->db->group_start();
    $this->db->like('colony_name', $post['colony_name']);
    $this->db->or_like('address', $post['colony_name']);
    $this->db->group_end();
}
       if (!empty($this->input->get('area'))) {
    $this->db->group_start();
    $this->db->like('town', $this->input->get('area'));
    $this->db->or_like('colony_name', $this->input->get('area'));
    $this->db->group_end();
}

        if (!empty($post['tehsil'])) {
            $condition['tehsil'] = $post['tehsil'];
        }
        if (!empty($post['rera_reg_no'])) {
            $condition['rera_regno'] = $post['rera_reg_no'];
        }
        if (!empty($post['address'])) {
            $condition['address'] = $post['address'];
        }
        if (!empty($post['word_type']) && $post['word_type'] == 'anyword') {
            $punlicnotice = $this->Mainmodel->searchadvacerera('tbl_rera', $condition);
        } else {
            $punlicnotice = $this->Mainmodel->getdata('tbl_rera', $condition);
        }

        // Log search to tbl_search_thing
        $result_count = !empty($punlicnotice) ? count($punlicnotice) : 0;
        $result_get = "Search returned " . $result_count . " RERA project(s).";
        $this->db->insert('tbl_search_thing', [
            'user_id' => $user_id,
            'message' => $log_message,
            'searched_parameters' => $searched_parameters,
            'result_get' => $result_get,
            'time' => date('Y-m-d H:i:s')
        ]);

        $html = '';
        $img = "'image'";
        $details = "'detail'";
        $flat = "'$plot'";

        // Preview length for the initial address text
        $ADDRESS_PREVIEW_LEN = 200;

         $html .= '<style>
@media (max-width: 600px) {
    .noticeafter {
        max-width: 78vw !important;
        padding: 7px !important;
        border-radius: 6px !important;
        font-size: 13px !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04) !important;
    }
    .noticeafter h4 {
        font-size: 16px !important;
        margin-bottom: 10px !important;
    }
    .noticeafter p {
        font-size: 13px !important;
        margin-bottom: 8px !important;
    }
    .noticeafter .btn {
        padding: 6px 10px !important;
        font-size: 11px !important;
        margin-bottom: 7px !important;
    }
    .center-text {
        font-size: 13px !important;
        padding: 7px !important;
        margin-top: 10px !important;
    }
}
</style>';


        if (isset($punlicnotice) && !empty($punlicnotice)) {
            foreach ($punlicnotice as $value) {
                if ($plot == '') {
                    $plot_no = substr($value->plot_no, 0, 20) . '....';
                } else {
                    $plot_no = $plot;
                }

                // Address handling: initial preview vs full
                $address_full = (string)$value->address;
                $is_long_address = strlen($address_full) > $ADDRESS_PREVIEW_LEN;
                $address_short = $is_long_address ? substr($address_full, 0, $ADDRESS_PREVIEW_LEN) : $address_full;

                $address = substr($value->address, 0, 50);
                if ($this->session->userdata('userLoginID')) {
                    $view1 = ' onclick="viewnotice(' . $value->id . ',' . $img . ')" href="javascript:void(0)" ';
                    $view2 = ' onclick="viewnotice(' . $value->id . ',' . $details . ',' . $flat . ')" href="javascript:void(0)" ';
                } else {
                    $view1 = ' href="' . base_url('user-login') . '" ';
                    $view2 = ' href="' . base_url('user-login') . '" ';
                    $this->session->set_userdata('firstRefererLink', 'legal/rera-approved-projects');
                }
                
                // Check if the user has unlocked this RERA project and generated the report
                $is_unlocked = false;
                $has_generated_report = false;
                if ($this->session->userdata('userLoginID')) {
                    $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data', [
                        'user_id' => $this->session->userdata('userLoginID'),
                        'rera_id' => $value->id,
                        'payment_status' => 1,
                        'status' => 1
                    ]);
                    
                    $is_unlocked = !empty($paid_data);
                    $has_generated_report = !empty($paid_data) && $paid_data->generated_report === 'yes';
                }
                $html .= '<div class="row mt-4" style="display: flex; justify-content: center;">
                    <div class="col-lg-12 m-auto" style="max-width: 800px;">
                        <div id="notice-' . $value->id . '" class="noticeafter"
                            style="background: #ffffff; border: 1px solid #f0f0f0; padding: 24px; border-radius: 16px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08); cursor: default; margin-bottom: 24px;">';

$html .= '<style>table td { padding:10px 8px; vertical-align:top; }
table tr { border-bottom: 1px solid #ddd; }</style>
<table style=" width:100%;font-size:16px;border-collapse:collapse;">';

$html .= '<tr><td style="font-weight:600; width:130px;">Name :</td><td>'. $value->name .'</td></tr>';

$html .= '<tr><td style="font-weight:600; width:130px;">Address :</td>';
 if ($is_long_address) {
                    // Show short + Read More toggle
$html .= '<td><span class="short-address-' . (int)$value->id . '" style="display:inline;">' . htmlspecialchars($address_short) . '...</span>
         <span class="full-address-' . (int)$value->id . '" style="display:none;">' . htmlspecialchars($address_full) . '</span>
             <a href="javascript:void(0)" class="read-more" data-id="' . (int)$value->id . '" aria-expanded="false"
                                   style="color: #0984e3; text-decoration: none; display:inline; margin-left:5px;">Read More</a></td>';
                } else {
                    // No toggle needed if short
                    $html .= '<td><span class="full-address-' . (int)$value->id . '" style="display:inline;">' . htmlspecialchars($address_full) . '</span></td>';
                }
$html .= '</tr>';

$html .= '<tr><td style="font-weight:600; width:185px;">RERA Registration No. :</td>
<td><span class="blur-content-' . $value->id . '" style="'. ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                'font-size: 16px; color: #555;display: inline-block;">' . $value->rera_regno . '</span></td>
</tr>';

$html .= '</table>';

                        /*    $html .= '<h4 style="font-size: 22px; color: #333; margin-bottom: 16px;">
                                <strong>Project Name: </strong>' . $value->name . '
                            </h4>
                               <p style="
                                margin-bottom: 25px;
                                font-size: 16px;
                                color: rgb(0, 0, 0);
                                overflow-wrap: anywhere;
                                word-break: break-word;
                                white-space: normal;
                                max-height: 180px;          
                                overflow-y: auto;          
                                padding-right: 4px;        
                            "> <strong>Address: </strong>';

                if ($is_long_address) {
                    // Show short + Read More toggle
                    $html .= '
                                <span class="short-address-' . (int)$value->id . '" style="display:inline;">' . htmlspecialchars($address_short) . '...</span>
                                <span class="full-address-' . (int)$value->id . '" style="display:none;">' . htmlspecialchars($address_full) . '</span>
                                <a href="javascript:void(0)" class="read-more" data-id="' . (int)$value->id . '" aria-expanded="false"
                                   style="color: #0984e3; text-decoration: none; display:inline; margin-left:5px;">Read More</a>';
                } else {
                    // No toggle needed if short
                    $html .= '
                                <span class="full-address-' . (int)$value->id . '" style="display:inline;">' . htmlspecialchars($address_full) . '</span>';
                }

                $html .= '
                            </p>
                            <div>';
                          /* $html .= '  <strong>Plot No.: </strong>
                               <p class="blur-content-' . $value->id . '" style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                'font-size: 16px; color: #555; margin-bottom: 36px;display: inline-block;">
                                    ' . $plot_no . '
                                </p> <br>';*/
                             /*  $html .= '
                                 <strong>RERA Registration Number: </strong>
                                <p class="blur-content-' . $value->id . '" style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                'font-size: 16px; color: #555; margin-bottom: 12px;display: inline-block;">
                                   ' . $value->rera_regno . '
                                </p>';*/
                                
                             $html .= '<div style="display: flex; gap: 12px; flex-wrap: wrap;">';
                
                // Conditionally render the Generate Report button or message
              /*  if ($is_unlocked && $has_generated_report) {
                    $html .= '<span style="font-size: 20px; color: #0A475F; font-weight: bold; padding: 14px 0px;">
                                This report already generated. Please Check your Profile
                              </span>';
                } else*/ if ($is_unlocked) {
                    $html .= '<button class="btn btn-primary generate-rera-certificate-btn" 
                                data-id="' . $value->id . '"
                                style="padding: 8px 14px; font-size: 16px; width:200px;">
                                <i class="fas fa-file-pdf"></i> Generate Report
                              </button>';
                } else {
                    $html .= '<button class="btn btn-primary generate-rera-certificate-btn blur-content-' . $value->id . '" 
                                data-id="' . $value->id . '"
                                style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(0px); pointer-events: none; user-select: none;') .
                                'padding: 8px 14px; font-size: 16px; width:200px;">
                                <i class="fas fa-file-pdf"></i> Generate Report
                              </button>';
                }
                
                $html .= '</div>';
                           // </div>';
                
                // Create a placeholder div with the same height as center-text when center-text isn't shown
               if (!$is_unlocked) {

    $html .= '
    <style>
        .unlock-3d-final {
            transition: all 0.22s ease;
            transform: translateY(0px);
            animation: unlockPulse 2.2s infinite ease-in-out;
            width: 100%;
            max-width: 330px;
            box-sizing: border-box;
        }

        @keyframes unlockPulse {
            0%   { transform: translateY(0px) scale(1); }
            50%  { transform: translateY(0px) scale(1.03); }
            100% { transform: translateY(0px) scale(1); }
        }

        .unlock-3d-final:hover {
            animation: none !important;
            transform: translateY(2px) scale(0.99);
            box-shadow:
                0 3px 6px rgba(0,0,0,0.25),
                inset 0 1px 2px rgba(255,255,255,0.2);
        }

        .unlock-3d-final, .unlock-3d-final * {
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }

        .unlock-container {
            width: 100%;
            display:flex;
            justify-content:center;
            margin-top: 22px;
            padding: 0 10px;
            box-sizing: border-box;
        }

        @media (max-width: 480px) {
            .unlock-3d-final {
                font-size: 13px !important;
                padding: 8px 14px !important;
                white-space: nowrap !important;
                width: fit-content !important;
            }
        }

.unlock-wrapper {
    width: 100%;                 /* 🔥 full card width */
    display: flex;
    flex-direction: column;
    align-items: center;         /* 🔥 center relative to card */
    justify-content: center;
    margin-top: 12px;
}

.unlock-subtext {
    margin-top: 6px;
    font-size: 14px;
    color: black;
    text-align: center;
    width: 100%;                 /* 🔥 force center */
}
    </style>

    <div class="unlock-container">
      <div  class="unlock-wrapper" data-id="' . $value->id . '">
        <div class="center-text unlock-3d-final"
            data-id="' . $value->id . '"
            style="
                background: linear-gradient(90deg, #108800ff, #355266ff);
                color:#ffffff;
                font-size:15px;
                font-weight:600;
                padding:10px 20px;
                border-radius:10px;
                text-align:center;
                cursor:pointer;
                box-shadow:
                    0 5px 12px rgba(0,0,0,0.28),
                    0 0 8px rgba(255,140,60,0.25),
                    inset 0 1px 3px rgba(255,255,255,0.15);
                border:1px solid rgba(255,180,120,0.35);
            "
        >
            🔒 Click here to Unlock Full Details
        </div>
      <div class="unlock-subtext"> ₹199 • Instant PDF • Email & SMS delivery</div>
    </div></div>';
} else {
    $html .= '<div style="margin-top: 16px; margin-bottom: 16px;"></div>';
}

                
                $html .= '</div>
                    </div>
                </div>';
            }
           // jQuery for Read More / Read Less toggle (only affects items where link exists)
            $html .= '
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script>
            $(document).ready(function(){
                $(document).off("click", ".read-more").on("click", ".read-more", function() {
                    var id = $(this).data("id");
                    var shortAddress = $(".short-address-" + id);
                    var fullAddress = $(".full-address-" + id);
                    var link = $(this);

                    if (fullAddress.is(":visible")) {
                        fullAddress.hide();
                        shortAddress.show();
                        link.text("Read More");
                        link.attr("aria-expanded", "false");
                    } else {
                        shortAddress.hide();
                        fullAddress.show();
                        link.text("Read Less");
                        link.attr("aria-expanded", "true");
                    }
                });
            });
            </script>';
            echo $html;
        } else {
            if ($this->session->userdata('userLoginID')) {
                $tncp_link = 'legal/rera-approved-update-form';
            } else {
                $tncp_link = 'user-login';
                $this->session->set_userdata('firstRefererLink', 'legal/rera-approved-update-form');
            }
           /*$html  = '<div class="col-lg-9 m-auto">';
$html .= '<div class="noticeafterss mt-2">';
$html .= '<h2 class="text-danger">Your search data is not in our databank</h2>';
$html .= '<p>Kindly upload related data as per updation format, so that others could be benefited.</p>';
$html .= '<a href="' . base_url($tncp_link) . '">';
$html .= '<button type="button" style="margin-left:245px;" class="btn btn-success mb-2 text-center">Click Here</button>';
$html .= '</a>';
$html .= '</div>';
$html .= '</div>';*/
$redirect_link = 'legal/rera-approved-projects#searchdiv';

$html  = '<div class="col-lg-8 m-auto">';
$html .= '<div class="noticeafterss text-center p-4 bg-white shadow rounded">';
$html .= '<h2 class="text-danger fw-bold">No Matching Records Found</h2>';
$html .= '<p class="mb-3" style="white-space: nowrap;">This may be due to a spelling difference or record variation.<br>
<b>Try this:</b></p>';
$html .= '<ul style="display:inline-block;text-align:left;padding-left:20px;list-style-type:disc !important;">
  <li >Use partial Plot or Khasra numbers</li>
  <li >Check spelling and remove extra spaces</li></ul>';
$html .= '<div class="d-flex justify-content-center gap-4 mt-3">';
$html .= '<a class="btn btn-primary" style="padding: 0px 6px;margin-top: -10px;" href="' . base_url($redirect_link) . '">🔄 Modify Search</a>';
$html .= '<a class="btn btn-primary" style="padding: 0px 6px;margin-top: -10px;" href="' . base_url($tncp_link) . '">📤 Submit Missing Details</a>';
$html .= '</div>';
$html .= '<p style="margin-top:4px;">Help us improve our records for future users.</p>';
$html .= '</div>';
$html .= '</div>';


echo $html;

        }
    }
}
   public function T_CP_approved_projects()
{
    /***************21-02-2025*********************/
    // if (!$this->session->userdata('userLoginID')) {
    //     $this->session->set_userdata('firstRefererLink', $this->uri->uri_string());
    //     redirect(base_url('user-login'));
    // }
    /***************21-02-2025*********************/
    /*************21-02-2025 (Get View document Amount )*****************************/
    $get_document_amount = $this->Mainmodel->gettablerow('tbl_webconfig', array('id' => '1'));
    $data['document_amount'] = $get_document_amount->view_document_amount;
    /********************************************************************************/
    $data['service_data'] = $this->Mainmodel->getdata('tbl_legal_service_cat', array('sid ' => 7, 'status' => 1, 'd_status!=' => 1), 'desc');
    $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 7, 'status' => 1, 'd_status!=' => 1), 'desc');
    $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 7));
    $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 7, 'd_status!=' => 1, 'status' => 1));
    $data['auction_notice'] = $this->Mainmodel->getdata('tbl_tncp', array('pn_status' => 1, 'delete_status' => 1));
    $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
    $data['user_email'] = $this->session->userdata('userLoginEmail');
    $this->load->view('front/T_CP_approved_projects', $data);
}

public function search_tncp()
{

     if (!$this->session->userdata('userLoginID')) {
    $this->session->set_userdata('firstRefererLink', 'legal/tncp-approved-projects');
    echo json_encode(['status' => 'login_required']);
    return;
}

   $allowed_emails = [
        'manoj.snginfo@gmail.com',
        "pulkit.sanghi@gmail.com",
        'nishant.snginfo@gmail.com',
        'praveshpandey@proclee.com'
    ];

    $user_email = $this->session->userdata('userLoginEmail') ?? '';
    $is_allowed_email = in_array(strtolower($user_email), array_map('strtolower', $allowed_emails));

    // Retrieve GET parameters
    $post = $this->input->get();

    $plot_or_khasra = !empty($post['plot_or_khasra'])
    ? trim($post['plot_or_khasra'])
    : '';

    // Add pagination parameters
    $page = $this->input->get('page') ? $this->input->get('page') : 1;
    $per_page = 25; // Records per page
    $offset = ($page - 1) * $per_page;

    // Debug: Log GET parameters
    log_message('debug', 'GET parameters in search_tncp: ' . print_r($post, true));

    // Construct dynamic log message
    $log_message = "Searched TNCP Projects";
    $searched_parameters = "";
    if (!empty($post) && is_array($post)) {
        $searched_parameters .= "Parameters: ";
        $params = [];

        if (!empty($post['plot_or_khasra'])) {
        $params[] = "Plot/Khasra: " . $post['plot_or_khasra'];
        }

        if (!empty($post['p_tittle'])) {
            $params[] = "Project Title: " . $post['p_tittle'];
        }
        if (!empty($post['plot_no'])) {
            $params[] = "Plot No: " . $post['plot_no'];
        }
        if (!empty($post['khasra_no'])) {
            $params[] = "Khasra No: " . $post['khasra_no'];
        }
        if (!empty($post['colony_name'])) {
            $params[] = "Colony: " . $post['colony_name'];
        }
        if (!empty($post['area'])) {
            $params[] = "Area: " . $post['area'];
        }
        if (!empty($post['tehsil'])) {
            $params[] = "Tehsil: " . $post['tehsil'];
        }
        if (!empty($post['address'])) {
            $params[] = "Address: " . $post['address'];
        }
        if (!empty($post['city_id'])) {
            $city = $this->Mainmodel->gettablerow('tbl_city', array('cid' => $post['city_id']));
            $params[] = "City: " . ($city ? $city->name : $post['city_id']);
        }
        if (!empty($post['state_id'])) {
            $state = $this->Mainmodel->gettablerow('tbl_state', array('st_id' => $post['state_id']));
            $params[] = "State: " . ($state ? $state->st_name : $post['state_id']);
        }
        if (!empty($post['search_query'])) {
            $params[] = "Search Query: " . $post['search_query'];
        }
        $searched_parameters .= implode(", ", $params);
    } else {
        $searched_parameters .= "No search parameters.";
    }

    $user_id = $this->session->userdata('userLoginID') ?: null;
    $html = '';
    $result_get = null;

    if (!empty($post)) {
        // Build the query
        $this->db->select('t.*, s.st_name AS state_name, c.name AS city_name');
        $this->db->from('tbl_tncp t');
        $this->db->join('tbl_state s', 't.state_id = s.st_id', 'left');
        $this->db->join('tbl_city c', 't.city_id = c.cid', 'left');
        $this->db->where('t.delete_status', 1);

        // Map form fields to database columns
        if (!empty($plot_or_khasra)) {
            $this->db->group_start();
            $this->db->like('t.plot_no', $plot_or_khasra);
            $this->db->or_like('t.khasra_no', $plot_or_khasra);
            $this->db->group_end();
        }

        if (!empty($post['p_tittle'])) {
            $this->db->like('t.name', $post['p_tittle']);
        }
        if (!empty($post['state_id'])) {
            $this->db->where('t.state_id', $post['state_id']);
        }
        if (!empty($post['city_id'])) {
            $this->db->where('t.city_id', $post['city_id']);
        }
        if (!empty($post['plot_no'])) {
            $this->db->like('t.plot_no', $post['plot_no']);
        }
        if (!empty($post['khasra_no'])) {
            $this->db->like('t.khasra_no', $post['khasra_no']);
        }
        if (!empty($post['colony_name'])) {
            $this->db->group_start();
            $this->db->like('t.colony_name', $post['colony_name']);
            $this->db->or_like('t.address', $post['colony_name']);
            $this->db->or_like('t.town', $post['colony_name']);
            $this->db->group_end();
        }
        if (!empty($post['area'])) {
            $this->db->group_start();
            $this->db->like('t.town', $post['area']);
            $this->db->or_like('t.colony_name', $post['area']);
            $this->db->group_end();
        }
        if (!empty($post['tehsil'])) {
            $this->db->like('t.tehsil', $post['tehsil']);
        }
        if (!empty($post['address'])) {
            $this->db->like('t.address', $post['address']);
        }
        // Handle search_query for search bar
        if (!empty($post['search_query'])) {
            $search_query = $post['search_query'];
            $this->db->group_start();
            $this->db->like('t.name', $search_query);
            $this->db->or_like('t.plot_no', $search_query);
            $this->db->or_like('t.khasra_no', $search_query);
            $this->db->or_like('t.colony_name', $search_query);
            $this->db->or_like('t.town', $search_query);
            $this->db->or_like('t.address', $search_query);
            $this->db->or_like('t.tehsil', $search_query);
            $this->db->group_end();
        }

        // Get total count for pagination
        $total_records = $this->db->count_all_results('', FALSE); // FALSE to preserve the query

        // Apply pagination
        $this->db->limit($per_page, $offset);
        $punlicnotice = $this->db->get()->result();

        // Log search to tbl_search_thing
        $result_count = !empty($punlicnotice) ? count($punlicnotice) : 0;
        $result_get = "Search returned " . $result_count . " TNCP project(s).";
        $this->db->insert('tbl_search_thing', [
            'user_id' => $user_id,
            'message' => $log_message,
            'searched_parameters' => $searched_parameters,
            'result_get' => $result_get,
            'time' => date('Y-m-d H:i:s')
        ]);

        

        if (!empty($punlicnotice)) {
            $img = "'image'";
            $details = "'detail'";
            $plot = !empty($post['plot_no']) ? "'" . $post['plot_no'] . "'" : "''";
            // Preview length for the initial address text
        $ADDRESS_PREVIEW_LEN = 200;

         $html .= '<style>
@media (max-width: 600px) {
    .noticeafter {
        max-width: 82vw !important;
        padding: 7px !important;
        border-radius: 6px !important;
        font-size: 13px !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04) !important;
    }
    .noticeafter h4 {
        font-size: 16px !important;
        margin-bottom: 10px !important;
    }
    .noticeafter p {
        font-size: 13px !important;
        margin-bottom: 8px !important;
    }
    .noticeafter .btn {
        padding: 6px 10px !important;
        font-size: 11px !important;
        margin-bottom: 7px !important;
    }
    .center-text {
        font-size: 13px !important;
        padding: 7px !important;
        margin-top: 10px !important;
    }
}
</style>';


            foreach ($punlicnotice as $value) {
                if (empty($post['plot_no'])) {
                    $plot_no = substr($value->plot_no, 0, 70) . '....';
                } else {
                    $plot_no = $post['plot_no'];
                }
                // Address handling: initial preview vs full
                $address_full = (string)$value->address;
                $is_long_address = strlen($address_full) > $ADDRESS_PREVIEW_LEN;
                $address_short = $is_long_address ? substr($address_full, 0, $ADDRESS_PREVIEW_LEN) : $address_full;
                $address = substr($value->address, 0, 50);
              //  if (empty($value->approval_date)) {}
                $approval_date = $value->approval_date;

                if ($this->session->userdata('userLoginID')) {
                    $view1 = ' onclick="viewnotice(' . $value->id . ',' . $img . ')" href="javascript:void(0)" ';
                    $view2 = ' onclick="viewnotice(' . $value->id . ',' . $details . ',' . $plot . ')" href="javascript:void(0)" ';
                } else {
                    $view1 = ' href="' . base_url('user-login') . '" ';
                    $view2 = ' href="' . base_url('user-login') . '" ';
                    $this->session->set_userdata('firstRefererLink', 'legal/tncp-approved-projects');
                }
                
                // Check if the user has unlocked this TNCP project and generated the report
                $is_unlocked = false;
                $has_generated_report = false;
                if ($this->session->userdata('userLoginID')) {
                    $service_payment = $this->Mainmodel->gettablerow('tbl_service_payment', [
                        'user_id' => $this->session->userdata('userLoginID'),
                        'category_id' => 7, // 7 for TNCP
                        's_id' => $value->id,
                        'payment_status' => 1,
                        'status' => 1
                    ]);
                    
                    $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_tncp', [
                        'user_id' => $this->session->userdata('userLoginID'),
                        'tncp_id' => $value->id,
                        'payment_status' => 1,
                        'status' => 1
                    ]);
                    
                    $is_unlocked = ($service_payment || $paid_data);
                    $has_generated_report = !empty($paid_data) && $paid_data->generated_report === 'yes';
                }
                
 $html .= '<div class="row mt-2" style="display: flex; justify-content: center;">
             <div class="col-lg-12 m-auto" style="max-width: 800px;">
                    <div id="notice-' . $value->id . '" class="noticeafter" style="backdrop-filter: blur(8px); background: rgba(255, 255, 255, 0.85); border: 1px solid #ddd; padding: 24px; border-radius: 16px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08); cursor: default;">';
                          
$html .= '<style>table td { padding:10px 8px; vertical-align:top; }
table tr { border-bottom: 1px solid #ddd; }</style>
<table style=" width:100%;font-size:16px;border-collapse:collapse;">';

$html .= '<tr><td style="font-weight:600; width:130px;">Project Name:</td>
<td>' . htmlspecialchars($value->name) . '</td><tr>';

$html .= '<tr><td style="font-weight:600; width:130px;">Address:</td>';
     if ($is_long_address) {
                    // Show short + Read More toggle
                    $html .= '<td> <span class="short-address-' . (int)$value->id . '" style="display:inline;">' . htmlspecialchars($address_short) . '...</span>
                                <span class="full-address-' . (int)$value->id . '" style="display:none;">' . htmlspecialchars($address_full) . '</span>
                                <a href="javascript:void(0)" class="read-more" data-id="' . (int)$value->id . '" aria-expanded="false"
                                   style="color: #0984e3; text-decoration: none; display:inline; margin-left:5px;">Read More</a></td>';
                } else {
                    // No toggle needed if short
                    $html .= '<td><span class="full-address-' . (int)$value->id . '" style="display:inline;">' . htmlspecialchars($address_full) . '</span></td>';
                }
$html .= '</tr>';

if (!is_null($approval_date) && trim($approval_date) !== '' && strtolower(trim($approval_date)) !== 'not mentioned') {

   $html .= '<tr><td style="font-weight:600; width:130px;">Approval Date: </td>
       <td><span class="blur-content-' . $value->id . '" style="'
        . ($is_unlocked
            ? 'filter:none;pointer-events:auto;user-select:auto;'
            : 'filter: blur(5px); pointer-events: none; user-select: none;')
        . 'font-size: 16px; color: rgb(0, 0, 0); display: inline-block;">
            ' . htmlspecialchars($approval_date) . '
        </span></td></tr>';
}

$html .= '<tr><tr><td style="font-weight:600; width:130px;">Plot No:</td>
<td><span class="blur-content-' . $value->id . '" style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                ' font-size: 16px; color: rgb(0, 0, 0);display: inline-block;">
                                    ' . htmlspecialchars($plot_no) . '</span></td>
</tr>';

$html .= '</table>';

                           /* $html .= ' <h4 style="margin-bottom: 0px; font-size: 22px; color:rgb(0, 0, 0);">
                                <strong>Project Name: </strong>' . htmlspecialchars($value->name) . '
                            </h4>
                          <p style="
                                margin-bottom: 25px;
                                font-size: 16px;
                                color: rgb(0, 0, 0);
                                overflow-wrap: anywhere;
                                word-break: break-word;
                                white-space: normal;
                                max-height: 180px;         
                                overflow-y: auto;          
                                padding-right: 4px;        
                            ">
                                <strong>Address: </strong>';

                if ($is_long_address) {
                    // Show short + Read More toggle
                    $html .= '
                                <span class="short-address-' . (int)$value->id . '" style="display:inline;">' . htmlspecialchars($address_short) . '...</span>
                                <span class="full-address-' . (int)$value->id . '" style="display:none;">' . htmlspecialchars($address_full) . '</span>
                                <a href="javascript:void(0)" class="read-more" data-id="' . (int)$value->id . '" aria-expanded="false"
                                   style="color: #0984e3; text-decoration: none; display:inline; margin-left:5px;">Read More</a>';
                } else {
                    // No toggle needed if short
                    $html .= '
                                <span class="full-address-' . (int)$value->id . '" style="display:inline;">' . htmlspecialchars($address_full) . '</span>';
                }

                $html .= '
                            </p>
                            <div>';
                /* $html .='<strong>Approval Date: </strong>
                                <p class="blur-content-' . $value->id . '" style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                'margin-bottom: 30px; font-size: 16px; color: rgb(0, 0, 0);display: inline-block;">
                                    ' . htmlspecialchars($approval_date) . '
                                </p>
                                <br>';*/
/*if (
    !is_null($approval_date) &&
    trim($approval_date) !== '' &&
    strtolower(trim($approval_date)) !== 'not mentioned'
) {

    $html .= '
        <strong>Approval Date: </strong>
        <p class="blur-content-' . $value->id . '" style="'
        . ($is_unlocked
            ? 'filter:none;pointer-events:auto;user-select:auto;'
            : 'filter: blur(5px); pointer-events: none; user-select: none;')
        . 'margin-bottom: 30px; font-size: 16px; color: rgb(0, 0, 0); display: inline-block;">
            ' . htmlspecialchars($approval_date) . '
        </p>
        <br>';
}
                               
                $html .='<strong>Plot No: </strong> <p class="blur-content-' . $value->id . '" style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                'margin-bottom: 24px; font-size: 16px; color: rgb(0, 0, 0);display: inline-block;">
                                    ' . htmlspecialchars($plot_no) . '</p>';*/


                              $html .='  <div class="d-flex" style="display: flex; gap: 10px; flex-wrap: wrap;">';
                
                /*if ($is_unlocked && $has_generated_report) {
                    $html .= '<span style="font-size: 20px; color: #0A475F; font-weight: bold; padding: 14px 0px;">
                                This report already generated. Please Check your Profile
                              </span>';
                } else {*/
                   /* $html .= '<button class="btn btn-primary generate-tncp-certificate-btn blur-content-" 
                                data-id="' . $value->id . '"
                                style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(0px); pointer-events: none; user-select: none;') .
                                'padding: 8px 14px; font-size: 14px; width:180px;">
                                <i class="fas fa-file-pdf"></i> Generate Report
                              </button>';*/
                             /* $html .= '<button class="btn btn-primary generate-tncp-certificate-btn blur-content blur-content-' . $value->id . '" 
    data-id="' . $value->id . '"
    style="'
    . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' 
    : 'filter: blur(2px); pointer-events: none; user-select: none;') .
    'padding: 8px 14px; font-size: 14px; width:180px;">
    <i class="fas fa-file-pdf"></i> Generate Report
</button>';*/
$html .= '<button class="btn btn-primary generate-tncp-certificate-btn blur-content-" 
                                data-id="' . $value->id . '"
                                style="'
. (($is_unlocked || $is_allowed_email)
   ? 'filter:none;pointer-events:auto;user-select:auto;'
   : 'filter: blur(2px); pointer-events: none; user-select: none;').
  'padding: 8px 14px; font-size: 14px; width:180px;">
                                <i class="fas fa-file-pdf"></i> Generate Report
                              </button>';

  /* $html .= '<button class="btn btn-primary generate-tncp-certificate-btn blur-content-" 
                                data-id="' . $value->id . '"
                                style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(0px); pointer-events: none; user-select: none;') .
                                'padding: 8px 14px; font-size: 14px; width:180px;">
                                <i class="fas fa-file-pdf"></i> Generate Report
                              </button>';*/
                              
                //}
                $html .= '</div>';
                         // $html .= '  </div>';
                
              if (!$is_unlocked) {

    $html .= '
    <style>
        .unlock-3d-final {
            transition: all 0.22s ease;
            transform: translateY(0px);
            animation: unlockPulse 2.2s infinite ease-in-out;
            width: 100%;
            max-width: 330px;
            box-sizing: border-box;
        }

        @keyframes unlockPulse {
            0%   { transform: translateY(0px) scale(1); }
            50%  { transform: translateY(0px) scale(1.03); }
            100% { transform: translateY(0px) scale(1); }
        }

        .unlock-3d-final:hover {
            animation: none !important;
            transform: translateY(2px) scale(0.99);
            box-shadow:
                0 3px 6px rgba(0,0,0,0.25),
                inset 0 1px 2px rgba(255,255,255,0.2);
        }

        .unlock-3d-final, .unlock-3d-final * {
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }

        .unlock-container {
            width: 100%;
            display:flex;
            justify-content:center;
            margin-top: 22px;
            padding: 0 10px;
            box-sizing: border-box;
            cursor:pointer;
        }

        @media (max-width: 480px) {
            .unlock-3d-final {
                font-size: 13px !important;
                padding: 8px 14px !important;
                white-space: nowrap !important;
                width: fit-content !important;
            }
        }

         .unlock-wrapper {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    margin-top: 12px;
}

.unlock-subtext {
    margin-top: 6px;
    font-size: 14px;
    color: black;
    text-align: center;
    width: 100%;
}
    </style>

   <div class="unlock-container">
       <div class="unlock-wrapper" data-id="' . $value->id . '">
        <div class="center-text unlock-3d-final"
            data-id="' . $value->id . '"
            style="
                background: linear-gradient(90deg, #108800ff, #355266ff);
                color:#ffffff;
                font-size:15px;
                font-weight:600;
                padding:10px 20px;
                border-radius:10px;
                text-align:center;
                cursor:pointer;
                box-shadow:
                    0 5px 12px rgba(0,0,0,0.28),
                    0 0 8px rgba(255,140,60,0.25),
                    inset 0 1px 3px rgba(255,255,255,0.15);
                border:1px solid rgba(255,180,120,0.35);
            "
        >
           🔒 Click here to Unlock Full Details
       </div>
        <div class="unlock-subtext"> ₹199 • Instant PDF • Email & SMS delivery</div>
    </div></div>';
} else {
    $html .= '<div style="margin-top: 16px; margin-bottom: 16px;"></div>';
}

                
                $html .= '</div>
                    </div>
                </div>';
            }

            // Add pagination HTML
            $total_pages = ceil($total_records / $per_page);
            $html .= '<div class="row mt-4">
                <div class="col-12 text-center">
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center" data-total-records="' . $total_records . '">';
            
            // Previous button
            $prev_disabled = ($page <= 1) ? 'disabled' : '';
            $html .= '<li class="page-item ' . $prev_disabled . '">
                        <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . ($page - 1) . ')" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>';

            // Page numbers
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);
            
            for ($i = $start_page; $i <= $end_page; $i++) {
                $active = ($i == $page) ? 'active' : '';
                $html .= '<li class="page-item ' . $active . '">
                            <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . $i . ')">' . $i . '</a>
                        </li>';
            }

            // Next button
            $next_disabled = ($page >= $total_pages) ? 'disabled' : '';
            $html .= '<li class="page-item ' . $next_disabled . '">
                        <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . ($page + 1) . ')" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>';

            $html .= '</ul>
                    </nav>
                </div>
            </div>';
   // jQuery for Read More / Read Less toggle (only affects items where link exists)
            $html .= '
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

       <script>
$(document).ready(function(){
    // Delegation ensures future elements also work
    $(document).on("click", ".read-more", function() {
        var id = $(this).data("id");
        var shortAddress = $(".short-address-" + id);
        var fullAddress = $(".full-address-" + id);
        var link = $(this);

        if (fullAddress.is(":visible")) {
            fullAddress.hide();
            shortAddress.show();
            link.text("Read More");
            link.attr("aria-expanded", "false");
        } else {
            shortAddress.hide();
            fullAddress.show();
            link.text("Read Less");
            link.attr("aria-expanded", "true");
        }
    });
});
</script>';



            echo $html;
        } else {
            if ($this->session->userdata('userLoginID')) {
                $tncp_link = 'legal/tncp-update-form';
            } else {
                $tncp_link = 'user-login';
                $this->session->set_userdata('firstRefererLink', 'legal/tncp-approved-projects');
            }
            $html = noResultMessageHtml($tncp_link);
            echo $html;
        }
    } else {
        // Load the view with default data if no search parameters are provided
        $data['statedata'] = $this->Mainmodel->get_states();
        $get_document_amount = $this->Mainmodel->gettablerow('tbl_webconfig', array('id' => '1'));
        $data['document_amount'] = $get_document_amount->view_document_amount;
        $data['user_email'] = $this->session->userdata('userLoginEmail');
        $this->load->view('front/tncp_approved_projects', $data);
    }
}
    public function search_property_consultant()
    {
        
        $post = $this->input->get();
        
        if (!empty($_GET)) {
            $condition = array(
            'delete_status' => 1,
            );
            if (!empty($this->input->get('name'))) {
                $condition['name'] = $this->input->get('name');
            }
                        
        if (!empty($post['state'])) {
            $condition['state'] = $this->input->get('state_id');
        }
        if (!empty($post['disttrict'])) {
            $condition['disttrict'] = $this->input->get('city_id');
        }
        if (!empty($this->input->get('ward_no'))) {
            $condition['ward_no'] = $this->input->get('plot_no');
            // $plot = $this->input->get('ward_no');
        }
        if (!empty($this->input->get('email'))) {
            $condition['email'] = $this->input->get('email');
        }
        if (!empty($this->input->get('colony_name'))) {
            $condition['colony_name'] = $this->input->get('colony_name');
        }
        if (!empty($this->input->get('area'))) {
            $condition['town'] = $this->input->get('area');
        }
        if (!empty($this->input->get('tehsil'))) {
            $condition['tehsil'] = $this->input->get('tehsil');
        }
        
        if (!empty($this->input->get('address'))) {
            $condition['address'] = $this->input->get('address');
        }
        
        // search
        if (!empty($this->input->get('word_type')) && $this->input->get('word_type') == 'anyword') {
            
            
            $propertyconsultant = $this->Mainmodel->searchadvacenotice('tbl_real_estate_data', $condition);
            //$punlicnotice =  $this->Mainmodel->searchadvace('tbl_tncp',$condition);
        } else {
            $propertyconsultant = $this->Mainmodel->getdata('tbl_real_estate_data', $condition);
        }
        //   print_r($punlicnotice);
        //   die();
        $html = '';
        $img = "'image'";
        $details = "'detail'";
        if (isset($propertyconsultant) && !empty($propertyconsultant)) {
            foreach ($propertyconsultant as $value) {
                
                $address = substr($value->address, 0, 50);
                $html .= '<div class="row">
                <div class="col-lg-12 m-auto">
                <div class="noticeafter">
                <h4><strong>Project Name: </strong>' . $value->name . '</h4>
                <p><strong>Address: </strong>' . $address . '.....<a href="javascript:void(0)" data-toggle="tooltip" data-placement="top" title="' . $value->address . '">Read More</a></p>
                <p><strong>Project Title: </strong> ' . $value->p_tittle . '</p>
                <p><strong>Plot No: </strong>' . $value->colony_name . '</p>
                
                <div class="d-flex">
                <a class="btn" id="myBtn" onclick="my()"  >View TNCP</a>
                <a class="btn"  onclick="viewnotice(' . $value->id . ',' . $details . ',)" href="javascript:void(0)">View Details</a>
                </div>
                </div>
                </div>
                </div>';
                
                
            }
                echo $html;
            } else {
                /*********** 21-02-2025 *****************/
                $link = 'tncp_approved_add_form';
                $html = noResultMessageHtml($link);
            }
        }
    }
                                                                
    public function search_litigation()
{

     if (!$this->session->userdata('userLoginID')) {
    $this->session->set_userdata('firstRefererLink', 'legal/rera-litigation');
    echo json_encode(['status' => 'login_required']);
    return;
}

    $post = $this->input->get();
    
     // Debug: Log GET parameters
    log_message('debug', 'GET parameters in search_rera: ' . print_r($post, true));

    // Construct dynamic log message
    $log_message = "Searched RERA Litigation Projects";
    $searched_parameters = "";
    if (!empty($post) && is_array($post)) {
        $searched_parameters .= "Parameters: ";
        $params = [];
        if (!empty($post['p_tittle'])) {
            $params[] = "Project Name: " . $post['p_tittle'];
        }
        if (!empty($post['plot_no'])) {
            $params[] = "Plot No: " . $post['plot_no'];
        }
        if (!empty($post['khasra_no'])) {
            $params[] = "Khasra No: " . $post['khasra_no'];
        }
        if (!empty($post['colony_name'])) {
    $this->db->group_start();
    $this->db->like('colony_name', $post['colony_name']);
    $this->db->or_like('address', $post['colony_name']);
    $this->db->group_end();
}
        if (!empty($post['area'])) {
            $params[] = "Area: " . $post['area'];
        }
        if (!empty($post['tehsil'])) {
            $params[] = "Tehsil: " . $post['tehsil'];
        }
        // if (!empty($post['rera_reg_no'])) {
        //     $params[] = "RERA Registration No: " . $post['rera_reg_no'];
        // }
        if (!empty($post['address'])) {
            $params[] = "Address: " . $post['address'];
        }
        if (!empty($post['city_id'])) {
            $city = $this->Mainmodel->gettablerow('tbl_city', array('cid' => $post['city_id']));
            $params[] = "City: " . ($city ? $city->name : $post['city_id']);
        }
        if (!empty($post['state_id'])) {
            $state = $this->Mainmodel->gettablerow('tbl_state', array('st_id' => $post['state_id']));
            $params[] = "State: " . ($state ? $state->st_name : $post['state_id']);
        }
        $searched_parameters .= implode(", ", $params);
    } else {
        $searched_parameters .= "No search parameters.";
    }

    $user_id = $this->session->userdata('userLoginID') ?: null;
    $html = '';
    $result_get = null;


    if (!empty($_GET)) {
        $condition = array(
        'delete_status' => 2,
        );
        if (!empty($this->input->get('p_tittle'))) {
            $condition['project_name'] = $this->input->get('p_tittle');
        }
        
        if (!empty($post['state_id'])) {
            $condition['state_id'] = $this->input->get('state_id');
        }
        if (!empty($post['city_id'])) {
            $condition['city_id'] = $this->input->get('city_id');
        }

        if (!empty($this->input->get('khasra_no'))) {
            $condition['khasra_no'] = $this->input->get('khasra_no');
            $khasra = $this->input->get('khasra_no');
        } else {
            $khasra = '';
        }
        
       
        if (!empty($this->input->get('colony_name'))) {
            $condition['colony_name'] = $this->input->get('colony_name');
        }
       if (!empty($this->input->get('area'))) {
    $this->db->group_start();
    $this->db->like('town', $this->input->get('area'));
    $this->db->or_like('colony_name', $this->input->get('area'));
    $this->db->group_end();
}

        if (!empty($this->input->get('tehsil'))) {
            $condition['tehsil'] = $this->input->get('tehsil');
        }
            
        if (!empty($this->input->get('address'))) {
            $condition['address'] = $this->input->get('address');
        }
        if (!empty($this->input->get('word_type')) && $this->input->get('word_type') == 'anyword') {
            $reralitigation = $this->Mainmodel->searchadvacelitigation('tbl_rera_litigation', $condition);
        } else {
            $reralitigation = $this->Mainmodel->getdata('tbl_rera_litigation', $condition);
        }
        
 // Log search to tbl_search_thing
        $result_count = !empty($reralitigation) ? count($reralitigation) : 0;
        $result_get = "Search returned " . $result_count . " RERA project(s).";
        $this->db->insert('tbl_search_thing', [
            'user_id' => $user_id,
            'message' => $log_message,
            'searched_parameters' => $searched_parameters,
            'result_get' => $result_get,
            'time' => date('Y-m-d H:i:s')
        ]);

        $html = '';
        $img = "'image'";
        $details = "'detail'";
        $flat = "'$khasra'";
        if (isset($reralitigation) && !empty($reralitigation)) {
            
            foreach ($reralitigation as $value) {
                $address = substr($value->address, 0, 200);
                if ($this->session->userdata('userLoginID')) {
                    $view1 = ' onclick="viewnotice(' . $value->id . ',' . $img . ')" href="javascript:void(0)" ';
                    $view2 = ' onclick="viewnotice(' . $value->id . ',' . $details . ',' . $flat . ')" href="javascript:void(0)" ';
                } else {
                    $view1 = ' href=" '.base_url('user-login').' " ';
                    $view2 = ' href=" '.base_url('user-login').' " ';
                    $this->session->set_userdata('firstRefererLink', 'legal/rera-litigation');
                }
                $is_unlocked = false;
                if ($this->session->userdata('userLoginID')) {
                    $is_unlocked = $this->Mainmodel->gettablerow('tbl_service_payment', [
                        'user_id' => $this->session->userdata('userLoginID'),
                        'category_id' => 5, // 5 for litigation
                        's_id' => $value->id,
                        'payment_status' => 1,
                        'status' => 1
                    ]);
                }

$full_address = trim($value->address);
$is_long_address = strlen($full_address) > 200;
$address = substr($full_address, 0, 200);
                
$html .= '<div class="row mt-2" style="display: flex; justify-content: center;">
<div class="col-lg-12 m-auto" style="max-width: 800px;"><div id="notice-' . $value->id . '" class="noticeafter"
style="backdrop-filter: blur(8px); background: rgba(255, 255, 255, 0.85); border: 1px solid #ddd; padding: 24px; border-radius: 5px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08); cursor: default;">';
        
$html .= '<style>table td { padding:10px 8px; vertical-align:top; }
table tr { border-bottom: 1px solid #ddd; }</style>
<table style=" width:100%;font-size:16px;border-collapse:collapse;">';

$html .= '<tr><td style="font-weight:600;width:130px;">Project Name:</td>
<td>' . $value->project_name . '</td></tr>';

$html .= '<tr><td style="font-weight:600;width:130px;vertical-align:top;word-break:break-word;white-space:normal;">
    Address:</td>
<td style="word-break:break-word;white-space:normal;max-width:600px;">';
$html .= '<span class="short-address-' . $value->id . '" style="display:inline;">'. htmlspecialchars($address) .'</span>';
if ($is_long_address) {
    $html .= '<span class="full-address-' . $value->id . '" style="display:none;">' . htmlspecialchars($value->address) . '
    </span><a href="javascript:void(0)" class="read-more" data-id="' . $value->id . '"
       style="color:#0984e3;text-decoration:none;margin-left:5px;">Read More</a>';
}
$html .= '</td></tr>';

$html .= '<tr><td style="font-weight:600;width:130px;">Khasra No:</td>
<td><div class="blur-content-' . $value->id . '" style="'
                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                'transition: filter 0.3s ease;">' . $this->formatTruncatedField($value->khasra_no, 40) . '</div></td></tr>';
   
$html .= '<tr><td style="font-weight:600;width:165px;"> Last Updated Date:</td>
<td><div class="blur-content-' . $value->id . '" style="'
                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                'transition: filter 0.3s ease;">' . date('d-m-Y', strtotime($value->last_update_date)) . '</div></td></tr>';

$html .= '</table>';


    /*   $html .= '<h4 style="margin-bottom: 0px; font-size: 22px; color:rgb(0, 0, 0);">
            <strong>Project Name: </strong>' . $value->project_name . '
        </h4><br>

       <p style="margin-bottom: 25px; font-size: 16px; color:rgb(0, 0, 0);word-wrap: break-word;
    overflow-wrap: anywhere;white-space: normal;">
    <strong>Address: </strong>
    <span class="short-address-' . $value->id . '" style="display:inline;">' . htmlspecialchars($address) . '</span>';
if ($is_long_address) { 
    $html .= '<span class="full-address-' . $value->id . '" style="display:none;">' . htmlspecialchars($value->address) . '</span>
    <a href="javascript:void(0)" class="read-more" data-id="' . $value->id . '" 
       style="color: #0984e3; text-decoration: none; display:inline; margin-left:5px;">Read More</a>
</p>';
}
      $html .= ' <div id="blur-content-' . $value->id . '" style="'
                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                'transition: filter 0.3s ease;">
                
          ' . $this->formatTruncatedField('Khasra No', $value->khasra_no, 50) . '

            <p style="margin-bottom: 24px; font-size: 16px; color: rgb(0, 0, 0);">
                <strong>Last Updated Date: </strong>' . date('d-m-Y', strtotime($value->last_update_date)) . '
            </p>';*/

                $html .= ' <div class="blur-content-' . $value->id . '" style="'
                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                'transition: filter 0.3s ease;"><div class="d-flex" style="display: flex; gap: 10px; flex-wrap: wrap;">
               <a href="javascript:void(0);" class="btn btn-info view-litigation-btn" data-id="' . $value->id . '" 
   data-type="image" style="padding: 8px 14px; font-size: 14px;">View RERA Letter</a>
                <a class="btn btn-success" ' . $view2 . ' style="padding: 8px 14px; font-size: 14px;">View Details</a>
            </div>';
        $html .= '</div>';

                if (!$is_unlocked) {
                   // $html .= '<div class="center-text" data-id="' . $value->id . '" style="background:  #ffeaa7; display: ruby; color: #2d3436; font-size: 16px; font-weight: 500; padding: 12px; border-radius: 10px; text-align: center; margin-top: 16px; cursor: pointer;">
        //🔏 Don’t Buy a Dispute! Check RERA Litigations, Click Here to find out <strong>@</strong>  ₹199/- </div>';
    
      $html .= '<style>
        .unlock-3d-final {
            transition: all 0.22s ease;
            transform: translateY(0px);
            animation: unlockPulse 2.2s infinite ease-in-out;
            width: 100%;
            max-width: 330px;
            box-sizing: border-box;
        }

        @keyframes unlockPulse {
            0%   { transform: translateY(0px) scale(1); }
            50%  { transform: translateY(0px) scale(1.03); }
            100% { transform: translateY(0px) scale(1); }
        }

        .unlock-3d-final:hover {
            animation: none !important;
            transform: translateY(2px) scale(0.99);
            box-shadow:
                0 3px 6px rgba(0,0,0,0.25),
                inset 0 1px 2px rgba(255,255,255,0.2);
        }

        .unlock-3d-final, .unlock-3d-final * {
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }

        .unlock-container {
            width: 100%;
            display:flex;
            justify-content:center;
            margin-top: 22px;
            padding: 0 10px;
            box-sizing: border-box;
        }

        @media (max-width: 480px) {
            .unlock-3d-final {
                font-size: 13px !important;
                padding: 8px 14px !important;
                white-space: nowrap !important;
                width: fit-content !important;
            }
        }

.unlock-wrapper {
    width: 100%;                 /* 🔥 full card width */
    display: flex;
    flex-direction: column;
    align-items: center;         /* 🔥 center relative to card */
    justify-content: center;
    margin-top: 12px;
}

.unlock-subtext {
    margin-top: 6px;
    font-size: 14px;
    color: black;
    text-align: center;
    width: 100%;                 /* 🔥 force center */
}
    </style>

    <div class="unlock-container">
      <div  class="unlock-wrapper" data-id="' . $value->id . '">
        <div class="center-text unlock-3d-final"
            data-id="' . $value->id . '"
            style="
                background: linear-gradient(90deg, #108800ff, #355266ff);
                color:#ffffff;
                font-size:15px;
                font-weight:600;
                padding:10px 20px;
                border-radius:10px;
                text-align:center;
                cursor:pointer;
                box-shadow:
                    0 5px 12px rgba(0,0,0,0.28),
                    0 0 8px rgba(255,140,60,0.25),
                    inset 0 1px 3px rgba(255,255,255,0.15);
                border:1px solid rgba(255,180,120,0.35);
            "
        >🔒 Click here to Unlock Full Details
        </div>
      <div class="unlock-subtext"> ₹199 • Instant PDF • Email & SMS delivery</div>
    </div></div>';
} else {
    $html .= '<div style="margin-top: 16px; margin-bottom: 16px;"></div>';
} 
     $html .= '</div></div></div>';
            }
            $html .= '
<script>
$(document).ready(function(){
    // Event delegation for dynamically loaded read-more links
    $(document).off("click", ".read-more").on("click", ".read-more", function() {
        var id = $(this).data("id");
        var shortAddress = $(".short-address-" + id);
        var fullAddress = $(".full-address-" + id);
        var link = $(this);

        if (fullAddress.is(":visible")) {
            fullAddress.hide();
            shortAddress.show();
            link.text("Read More");
        } else {
            shortAddress.hide();
            fullAddress.show();
            link.text("Read Less");
        }
    });
});
</script>';
            echo $html;
        } else {
            if ($this->session->userdata('userLoginID')) {
                $tncp_link = 'legal/rera-litigation-update-form';
            } else {
                $tncp_link = 'user-login';
                $this->session->set_userdata('firstRefererLink', 'legal/rera-litigation-update-form');
            }
            /*********** 21-02-2025 *****************/
            $html = noResultMessageHtml($tncp_link);
            echo $html;
        }
    }
}

/**
 * Helper function to format truncated fields with Read More link
 * 
 * @param string $label The field label
 * @param string $text The text to be displayed
 * @param int $limit Character limit before truncation
 * @return string Formatted HTML for the field
 */
/*private function formatTruncatedField($label, $text, $limit = 50)
{
    $html = '<p style="margin-bottom: 36px; font-size: 16px; color: #000; max-width: 700px; word-wrap: break-word;">';
    $html .= '<strong>' . $label . ': </strong>';
    
    if (strlen($text) > $limit) {
        // Text exceeds limit, show truncated version
        $html .= substr($text, 0, $limit) . '...';
        // Only show Read More link if there's more text to show
        $html .= ' <a href="javascript:void(0)" data-toggle="tooltip" title="' . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . '" style="color: #0984e3; text-decoration: none;">Read More</a>';
    } else {
        // Text is within limit, no need for Read More
        $html .= $text;
    }
    
    $html .= '</p>';
    
    return $html;
}    */    
    private function formatTruncatedField($text, $limit = 40)
{
    $html = '<p style="font-size: 16px; color: #000; max-width: 700px; word-wrap: break-word;">';
    
    if (strlen($text) > $limit) {
        $html .= substr($text, 0, $limit) . '...';
        $html .= ' <a href="javascript:void(0)" 
                    data-toggle="tooltip" 
                    title="' . htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . '" 
                    style="color: #0984e3; text-decoration: none;">
                    Read More
                  </a>';
    } else {
        $html .= $text;
    }

    $html .= '</p>';
    return $html;
}

    public function advocate_advisor_search_output()
    {
        
        $post = $this->input->get();
        
        if (!empty($_GET)) {
            $condition = array(
            'status' => 0,
            );
            if (!empty($this->input->get('name'))) {
                $condition['name'] = $this->input->get('name');
            }
            
            if (!empty($post['state_id'])) {
                $condition['state'] = $this->input->get('state_id');
            }
            
            if (!empty($post['city_id'])) {
                $condition['disttrict'] = $this->input->get('city_id');
            }
            
            
            if (!empty($this->input->get('house_no'))) {
                $condition['house_no'] = $this->input->get('house_no');
            }
            
            if (!empty($this->input->get('ward_no'))) {
                $condition['ward_no'] = $this->input->get('ward_no');
            }
            
            if (!empty($this->input->get('colony_name'))) {
                $condition['colony_name'] = $this->input->get('colony_name');
            }
            
            if (!empty($this->input->get('tehsil'))) {
                $condition['tehsil'] = $this->input->get('tehsil');
            }
            
            if (!empty($this->input->get('mobile'))) {
                $condition['mobile'] = $this->input->get('mobile');
            }
            
            if (!empty($this->input->get('email'))) {
                $condition['email'] = $this->input->get('email');
            }
            
            if (!empty($this->input->get('address'))) {
                $condition['address '] = $this->input->get('address');
            }
            
            // search
            if (!empty($this->input->get('word_type')) && ($this->input->get('word_type') == 'anyword')) {
                $propertyconsultant = $this->Mainmodel->real_estate_search('tbl_advocate_legal_advisor_data', $condition);
                
            } else {
                $propertyconsultant = $this->Mainmodel->getdata('tbl_advocate_legal_advisor_data', $condition);
            }
            
            $html = '';
            $img = "'image'";
            $project_name = "'detail'";
            if (isset($propertyconsultant) && !empty($propertyconsultant)) {
                $name = "''";
                foreach ($propertyconsultant as $value) {
                    $name = "'.$value->name.'";
                    // $address = substr($value->address, 0, 50);
                    //         $arrayData =[];
                    //         $project_name="";
                    //    $project_name = $value->project_name;
                    // array_push($arrayData, $project_name);
                    $html .= '<div class="container" >
                    <div class="row">
                    <div class="col-lg-12 m-auto">
                    <div class="noticeafter">
                    <h4><strong> Advocate  Name: </strong>' . $value->name . '</h4>
                    <p><strong> Email : </strong> ' . $value->email . '</p>
                    <p><strong> Mobile: </strong> ' . $value->mobile. '</p>
                    
                    <p><strong>State: </strong> ' . state_name($value->state)->st_name . '</p>
                    <p><strong>City: </strong> ' . city_name($value->disttrict)->name . '</p>
                    <p><strong> Tehsil: </strong> ' . $value->tehsil . '</p>
                    
                    
                    <p><strong>Colony Name: </strong>' . $value->colony_name . '</p>
                    
                    <p><strong>Address: </strong>' .$value->address . '</p>
                    <div class="d-flex">
                    <a class="btn" id="myBtn" $("#litigationid").val(' . $value->project_name . ') onclick="my(' . $value->id . ',' . $name . ')"  href="javascript:void(0)">View Details</a>
                    </div>
                    </div>
                    </div>
                    </div>
                    </div>';
                }
                echo $html;
            } else {
          
                /*********** 21-02-2025 *****************/
                $link = 'legal/propertylegal_update';
                $html = noResultMessageHtml($link);
                echo $html;
            }
        }
    }
                                                                
                                                                
   public function search_loanconsultant()
{
    // Retrieve GET parameters
    $post = $this->input->get();
    $page = isset($post['page']) ? max((int)$post['page'], 1) : 1;
    $per_page = isset($post['per_page']) ? max((int)$post['per_page'], 6) : 6; // 2 rows * 4 cards
    $offset = ($page - 1) * $per_page;

    // Debug: Log GET parameters and pagination info
    log_message('debug', 'GET parameters in search_loanconsultant: ' . print_r($post, true));
    log_message('debug', "Pagination: page=$page, per_page=$per_page, offset=$offset");

    // Construct dynamic log message
    $log_message = "Searched Loan Consultants";
    $searched_parameters = "";
    $params = [];
    if (!empty($post['name'])) {
        $params[] = "Name: " . $post['name'];
    }
    if (!empty($post['state_id'])) {
        $state = $this->Mainmodel->gettablerow('tbl_state', array('st_id' => $post['state_id']));
        $params[] = "State: " . ($state ? $state->st_name : $post['state_id']);
    }
    if (!empty($post['city_id'])) {
        $city = $this->Mainmodel->gettablerow('tbl_city', array('cid' => $post['city_id']));
        $params[] = "City: " . ($city ? $city->name : $post['city_id']);
    }
    if (!empty($post['address'])) {
        $params[] = "Address: " . $post['address'];
    }
    $searched_parameters .= !empty($params) ? implode(", ", $params) : "No search parameters.";

    $user_id = $this->session->userdata('userLoginID') ?: null;
    $html = '';
    $pagination = '';
    $result_get = "Displayed all loan consultants.";

    // Build condition array
    $condition = array('delete_status' => 2); // Default condition for active records
    if (!empty($post['name'])) {
        $condition['dsa_name LIKE'] = '%' . $this->db->escape_like_str($post['name']) . '%';
    }
    if (!empty($post['state_id'])) {
        $condition['state_id'] = (int)$post['state_id'];
    }
    if (!empty($post['city_id'])) {
        $condition['city_id'] = (int)$post['city_id'];
    }
    if (!empty($post['address'])) {
        $condition['address LIKE'] = '%' . $this->db->escape_like_str($post['address']) . '%';
    }

    try {
        // Get total count for pagination
        $total_records = $this->Mainmodel->countdata('tbl_dsa_list', $condition);
        $total_pages = ceil($total_records / $per_page);

        // Log pagination details
        log_message('debug', "Total records: $total_records, Total pages: $total_pages");

        // Fetch paginated data
        $propertyconsultant = $this->Mainmodel->ggetdata('tbl_dsa_list', $condition, $per_page, $offset);

        // Log search or default display
        $result_count = !empty($propertyconsultant) ? count($propertyconsultant) : 0;
        $result_get = empty($post['name']) && empty($post['state_id']) && empty($post['city_id']) && empty($post['address']) 
            ? "Displayed $result_count loan consultant(s) on page $page."
            : "Search returned $result_count loan consultant(s) on page $page.";
        $this->db->insert('tbl_search_thing', [
            'user_id' => $user_id,
            'message' => $log_message,
            'searched_parameters' => $searched_parameters,
            'result_get' => $result_get,
            'time' => date('Y-m-d H:i:s')
        ]);

        if ($this->db->affected_rows() > 0) {
            log_message('debug', 'Successfully inserted search log into tbl_search_thing for user_id: ' . $user_id);
        } else {
            log_message('error', 'Failed to insert search log into tbl_search_thing: ' . $this->db->last_query());
        }

        // Generate HTML for results
        if (!empty($propertyconsultant)) {
            $html .= '<div class="row">';
            foreach ($propertyconsultant as $value) {
                $address = substr($value->address ?? '', 0, 5000);
                if ($this->session->userdata('userLoginID')) {
                    $view1 = ' onclick="viewnotice(' . $value->id . ',\'detail\')" href="javascript:void(0)" ';
                } else {
                    $view1 = ' href="' . base_url('user-login') . '" ';
                    $this->session->set_userdata('firstRefererLink', 'legal/loan-consultant');
                }
                $html .= '<div class="col-lg-4 col-md-6 mb-4" >
                    <div class="card h-100" style="background-color: white;FLEX-direction: column;">
                        <div class="card-body">
                            <h5 class="card-title">' . htmlspecialchars($value->dsa_name ?? 'N/A') . '</h5>
                            <p class="card-text"><strong>Mobile:</strong> ' . htmlspecialchars($value->contact_no ?? 'N/A') . '</p>
                            <p class="card-text"><strong>Address:</strong> ' . htmlspecialchars($address) . '</p>
                            <a class="btn btn-primary" ' . $view1 . '>View Details</a>
                        </div>
                    </div>
                </div>';
            }
            $html .= '</div>';
        } else {
            $tncp_link = $this->session->userdata('userLoginID') ? 'legal/loan-consultant-update-form' : 'user-login';
            if (!$this->session->userdata('userLoginID')) {
                $this->session->set_userdata('firstRefererLink', 'legal/loan-consultant-update-form');
            }
            $html = $this->noResultMessageHtml($tncp_link);
        }

        // Generate pagination links with ellipsis
        $pagination = '';
        $num_links_before_after = 2; // Show 2 pages before and after current page
        $range_start = max(1, $page - $num_links_before_after);
        $range_end = min($total_pages, $page + $num_links_before_after);

        // Previous button
        $pagination .= '<li class="page-item ' . ($page <= 1 ? 'disabled' : '') . '"><a class="page-link" href="javascript:void(0)" onclick="searchLoanconsultant(' . ($page - 1) . ')">Previous</a></li>';

        // First page
        if ($total_pages > 0) {
            $pagination .= '<li class="page-item ' . ($page == 1 ? 'active' : '') . '"><a class="page-link" href="javascript:void(0)" onclick="searchLoanconsultant(1)">1</a></li>';
        }

        // Ellipsis before range if needed
        if ($range_start > 2) {
            $pagination .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }

        // Pages in range (excluding first and last)
        for ($i = max(2, $range_start); $i <= min($total_pages - 1, $range_end); $i++) {
            $pagination .= '<li class="page-item ' . ($i == $page ? 'active' : '') . '"><a class="page-link" href="javascript:void(0)" onclick="searchLoanconsultant(' . $i . ')">' . $i . '</a></li>';
        }

        // Ellipsis before last page if needed
        if ($range_end < $total_pages - 1) {
            $pagination .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }

        // Last page
        if ($total_pages > 1) {
            $pagination .= '<li class="page-item ' . ($page == $total_pages ? 'active' : '') . '"><a class="page-link" href="javascript:void(0)" onclick="searchLoanconsultant(' . $total_pages . ')">' . $total_pages . '</a></li>';
        }

        // Next button
        $pagination .= '<li class="page-item ' . ($page >= $total_pages ? 'disabled' : '') . '"><a class="page-link" href="javascript:void(0)" onclick="searchLoanconsultant(' . ($page + 1) . ')">Next</a></li>';

        // Return JSON response
        echo json_encode([
            'success' => true,
            'html' => $html,
            'pagination' => $pagination
        ], JSON_UNESCAPED_SLASHES);
    } catch (Exception $e) {
        log_message('error', 'Error in search_loanconsultant: ' . $e->getMessage());
        echo json_encode([
            'success' => false,
            'html' => '<div class="alert alert-danger">An error occurred while processing your request. Please try again later.</div>',
            'pagination' => ''
        ], JSON_UNESCAPED_SLASHES);
    }
}

    public function search_real_estate_consultant()
    {
        // Retrieve GET parameters
        $post = $this->input->get();
        $page = isset($post['page']) ? max((int)$post['page'], 1) : 1;
        $per_page = isset($post['per_page']) ? max((int)$post['per_page'], 6) : 6; // 2 rows * 3 cards
        $offset = ($page - 1) * $per_page;

        // Debug: Log GET parameters and pagination info
        log_message('debug', 'GET parameters in search_real_estate_consultant: ' . print_r($post, true));
        log_message('debug', "Pagination: page=$page, per_page=$per_page, offset=$offset");

        // Construct dynamic log message
        $log_message = "Searched Real Estate Consultants";
        $searched_parameters = "";
        $params = [];
        if (!empty($post['name'])) {
            $params[] = "Name: " . $post['name'];
        }
        if (!empty($post['state_id'])) {
            $state = $this->Mainmodel->gettablerow('tbl_state', array('st_id' => $post['state_id']));
            $params[] = "State: " . ($state ? $state->st_name : $post['state_id']);
        }
        if (!empty($post['city_id'])) {
            $city = $this->Mainmodel->gettablerow('tbl_city', array('cid' => $post['city_id']));
            $params[] = "City: " . ($city ? $city->name : $post['city_id']);
        }
        if (!empty($post['address'])) {
            $params[] = "Address: " . $post['address'];
        }
        $searched_parameters .= !empty($params) ? implode(", ", $params) : "No search parameters.";

        $user_id = $this->session->userdata('userLoginID') ?: null;
        $html = '';
        $pagination = '';
        $result_get = "Displayed all real estate consultants.";

        // Build condition arrays
        $condition = array('delete_status' => 2); // Default condition for active records
        $like_conditions = [];
        if (!empty($post['name'])) {
            if (!empty($post['word_type']) && $post['word_type'] == 'anyword') {
                $like_conditions['name'] = $this->db->escape_like_str($post['name']);
            } else {
                $condition['name'] = $post['name'];
            }
        }
        if (!empty($post['state_id'])) {
            $condition['state_id'] = (int)$post['state_id'];
        }
        if (!empty($post['city_id'])) {
            $condition['city_id'] = (int)$post['city_id'];
        }
        if (!empty($post['address'])) {
            if (!empty($post['word_type']) && $post['word_type'] == 'anyword') {
                $like_conditions['address'] = $this->db->escape_like_str($post['address']);
            } else {
                $condition['address'] = $post['address'];
            }
        }

        try {
            // Get total count for pagination
            $this->db->where($condition);
            foreach ($like_conditions as $field => $value) {
                $this->db->like($field, $value, 'both', TRUE);
            }
            $total_records = $this->Mainmodel->countdata('tbl_rera_agents', $condition);
            $total_pages = ceil($total_records / $per_page);

            // Log pagination details and conditions
            log_message('debug', "Total records: $total_records, Total pages: $total_pages");
            log_message('debug', 'Search conditions: ' . print_r($condition, true));
            log_message('debug', 'LIKE conditions: ' . print_r($like_conditions, true));

            // Fetch paginated data
            if (!empty($like_conditions)) {
                // Use searchrealestate for LIKE queries (anyword mode)
                $propertyconsultant = $this->Mainmodel->searchrealestate('tbl_rera_agents', array_merge($condition, $like_conditions), $per_page, $offset);
            } else {
                // Use ggetdata for exact matches (exactword or state_id/city_id only)
                $propertyconsultant = $this->Mainmodel->ggetdata('tbl_rera_agents', $condition, $per_page, $offset);
            }

            // Log query and results
            log_message('debug', 'Query executed: ' . $this->db->last_query());
            log_message('debug', 'Records fetched: ' . count($propertyconsultant));

            // Log search or default display
            $result_count = !empty($propertyconsultant) ? count($propertyconsultant) : 0;
            $result_get = empty($post['name']) && empty($post['state_id']) && empty($post['city_id']) && empty($post['address']) 
                ? "Displayed $result_count real estate consultant(s) on page $page."
                : "Search returned $result_count real estate consultant(s) on page $page.";
            $this->db->insert('tbl_search_thing', [
                'user_id' => $user_id,
                'message' => $log_message,
                'searched_parameters' => $searched_parameters,
                'result_get' => $result_get,
                'time' => date('Y-m-d H:i:s')
            ]);

            if ($this->db->affected_rows() > 0) {
                log_message('debug', 'Successfully inserted search log into tbl_search_thing for user_id: ' . $user_id);
            } else {
                log_message('error', 'Failed to insert search log into tbl_search_thing: ' . $this->db->last_query());
            }

            // Generate HTML for results
            if (!empty($propertyconsultant)) {
                $html .= '<div class="row">';
                foreach ($propertyconsultant as $value) {
                    $address = substr($value->address ?? '', 0, 50);
                    if ($this->session->userdata('userLoginID')) {
                        $view1 = ' onclick="viewnotice(' . $value->id . ',\'detail\')" href="javascript:void(0)" ';
                    } else {
                        $view1 = ' href="' . base_url('user-login') . '" ';
                        $this->session->set_userdata('firstRefererLink', 'legal/real-estate');
                    }
                    $html .= '<div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100" style="background-color:white; flex-direction: column;">
                            <div class="card-body">
                                <h5 class="card-title">' . htmlspecialchars($value->name ?? 'N/A') . '</h5>
                                <p class="card-text"><strong>RERA Reg No.:</strong> ' . htmlspecialchars($value->reg_no ?? 'N/A') . '</p>
                                <p class="card-text"><strong>Address:</strong> ' . htmlspecialchars($address) . '...<a href="javascript:void(0)" data-bs-toggle="tooltip" data-bs-placement="top" title="' . htmlspecialchars($value->address ?? 'N/A') . '">Read More</a></p>
                                <a class="btn btn-primary" ' . $view1 . '>View Details</a>
                            </div>
                        </div>
                    </div>';
                }
                $html .= '</div>';
            } else {
                $tncp_link = $this->session->userdata('userLoginID') ? 'legal/real-estate-update-form' : 'user-login';
                if (!$this->session->userdata('userLoginID')) {
                    $this->session->set_userdata('firstRefererLink', 'legal/real-estate-update-form');
                }
                $html = $this->noResultMessageHtml($tncp_link);
            }

            // Generate pagination links (show only 6 pages: first 3, ..., last 3)
            $pagination = '';
            if ($total_pages > 0) {
                $pagination .= '<li class="page-item ' . ($page <= 1 ? 'disabled' : '') . '"><a class="page-link" href="javascript:void(0)" onclick="searchRealEstate(' . ($page - 1) . ')">Previous</a></li>';

                // Show first 3 pages
                for ($i = 1; $i <= min(3, $total_pages); $i++) {
                    $pagination .= '<li class="page-item ' . ($i == $page ? 'active' : '') . '"><a class="page-link" href="javascript:void(0)" onclick="searchRealEstate(' . $i . ')">' . $i . '</a></li>';
                }

                // Show ellipsis if total_pages > 6
                if ($total_pages > 6) {
                    $pagination .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
                }

                // Show last 3 pages
                for ($i = max(4, $total_pages - 2); $i <= $total_pages; $i++) {
                    $pagination .= '<li class="page-item ' . ($i == $page ? 'active' : '') . '"><a class="page-link" href="javascript:void(0)" onclick="searchRealEstate(' . $i . ')">' . $i . '</a></li>';
                }

                $pagination .= '<li class="page-item ' . ($page >= $total_pages ? 'disabled' : '') . '"><a class="page-link" href="javascript:void(0)" onclick="searchRealEstate(' . ($page + 1) . ')">Next</a></li>';
            }

            // Return JSON response
            echo json_encode([
                'success' => true,
                'html' => $html,
                'pagination' => $pagination
            ], JSON_UNESCAPED_SLASHES);
        } catch (Exception $e) {
            log_message('error', 'Error in search_real_estate_consultant: ' . $e->getMessage());
            echo json_encode([
                'success' => false,
                'html' => '<div class="alert alert-danger">An error occurred while processing your request. Please try again later.</div>',
                'pagination' => ''
            ], JSON_UNESCAPED_SLASHES);
        }
    }
                                                                                                                                                                                                         
    public function saveenquiry()
    {
        echo "ok";
        die;
        
        $data = array(
        $name = $this->input->post('name'),
        $mobile = $this->input->post('mobile'),
        $email = $this->input->post('email'),
        $location = $this->input->post('location'),
        $otp = $this->input->post('otp')
        );
        
        $this->load->model('mainmodel');
        
        $res = $this->mainmodel->adddata('tbl_enquiry_dialog', $data);
        
        
        $table = "tbl_enquiry_dialog";
        $insert_id = $this->mainmodel->adddata("tbl_enquiry_dialog", $data);
        
        if ($insert_id) {
            echo 'ok';
            die;
            $response['code'] = 'suc_msg';
            $response['respdata'] = "Record added successfully";
        } else {
            echo 'not';
            die;
            $response['code'] = 'error_msg';
            $response['respdata'] = "Record did not add";
        }
        
        
        redirect(base_url('legal/add_auction_notices'));
    }
                                                                        
                                                                  
    public function auction_notices()
    {

        /***************21-02-2025*********************/
        // if (!$this->session->userdata('userLoginID')) {
        //     $this->session->set_userdata('firstRefererLink', $this->uri->uri_string());
        //     redirect(base_url('user-login'));
        // }
        /***************21-02-2025*********************/
        /*************21-02-2025 (Get View document Amount )*****************************/

        $get_document_amount = $this->Mainmodel->gettablerow('tbl_webconfig', array('id' => '1'));
        $data['document_amount'] = $get_document_amount->view_document_amount;
       
        /********************************************************************************/
        $data['service_data'] = $this->Mainmodel->getdata('tbl_legal_service_cat', array('sid ' => 8, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 8, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 8));
        $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 8, 'd_status!=' => 1, 'status' => 1));
        $data['auction_notice'] = $this->Mainmodel->getdata('tbl_auction_notice', array('pn_status' => 1, 'delete_status' => 1));
        $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
        $data['bank'] = $this->Mainmodel->getdata("tbl_bank", array('del_status' => 2), "ASC", "bank_name");
        
            $data['user_email'] = $this->session->userdata('userLoginEmail');

        $this->load->view('front/auction_notices', $data);
    }
                                                                        
    
    
    public function auction_notice_update_form()
    {
        
        if (!empty($this->session->userdata('userLoginID'))) {
           
            if ($this->input->post()) {
                $file_auction_notice="";
				if (!empty($_FILES['file_auction_notice']['name'])) {
					$filnename = $_FILES['file_auction_notice']['tmp_name'];
					$file_auction_notice  = $this->fileuplod('file_auction_notice',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $post_data = array(
                    'name'=>$this->input->post('name'),
                    'email'=>$this->input->post('email'),
                    'phone'=>$this->input->post('phone'),
                    'type_page'=>4,
                    'user_id'=>$this->session->userdata('userLoginID'),
                    'news_id'=>$this->input->post('nt_id'),
                    'notice_paper_type'=>$this->input->post('notice_paper_type'),
                    'auction_publication_date'=>date('Y-m-d',strtotime($this->input->post('auction_publication_date'))),
                    'address'=>$this->input->post('address'),
                    'auction_notice'=> $file_auction_notice
                );
                //print_r($post_data); exit;  
                $data1['insert_data'] = $this->Mainmodel->adddata('tbl_legal_service_updation', $post_data);
                if ($data1['insert_data']) {
                    
                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Your data has been submitted successfully!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');
                    redirect(base_url('legal/auction-notices'));
                } else {

                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i>Oops! Somthing Went Wrong Please Try Again!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');

                    redirect(base_url('legal/auction-notice-update-form'));
                }
                
            }
            else {
                $data['newsdata'] = $this->Mainmodel->getdata('tbl_newspaper', array('nt_status' => 1));
                $this->load->view('front/auction_notice_update_form', $data);
            }
            
            
        }
        else {
            redirect(base_url());
        }   
    }
                                                                        
                                                                                                                                        
        public function search_auction()
{


    if (!$this->session->userdata('userLoginID')) {
    $this->session->set_userdata('firstRefererLink', 'legal/auction-notices');
    echo json_encode(['status' => 'login_required']);
    return;
}

$allowed_emails = [
    'manoj.snginfo@gmail.com',
    'nishant.snginfo@gmail.com',
    'praveshpandey@proclee.com'
];

$user_email = strtolower(trim($this->session->userdata('userLoginEmail')));
$is_allowed_email = in_array($user_email, $allowed_emails);

    // Retrieve GET parameters
    $post = $this->input->get();

    // Add pagination parameters
    $page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
    $per_page = 25; // Records per page
    $offset = ($page - 1) * $per_page;

    // Debug: Log GET parameters
    log_message('debug', 'GET parameters in search_auction: ' . print_r($post, true));

    // Construct dynamic log message
    $log_message = "Searched Auction Notices";
    $searched_parameters = "";
    $plot_or_khasra = trim($this->input->get('plot_or_khasra'));
    if (!empty($post) && is_array($post)) {
        $searched_parameters .= "Parameters: ";
        $params = [];
        if (!empty($post['search_query'])) {
            $params[] = "Search Query: " . $post['search_query'];
        }
         if (!empty($post['plot_or_khasra'])) {
        $params[] = "Plot/Khasra: " . $post['plot_or_khasra'];
        }
        if (!empty($post['b_name'])) {
            $params[] = "Name: " . $post['b_name'];
        }
        if (!empty($post['bank_name'])) {
            $params[] = "Bank Name: " . $post['bank_name'];
        }
        if (!empty($post['state_id'])) {
            $state = $this->Mainmodel->gettablerow('tbl_state', array('st_id' => $post['state_id']));
            $params[] = "State: " . ($state ? $state->st_name : $post['state_id']);
        }
        if (!empty($post['city_id'])) {
            $city = $this->Mainmodel->gettablerow('tbl_city', array('cid' => $post['city_id']));
            $params[] = "City: " . ($city ? $city->name : $post['city_id']);
        }
        if (!empty($post['from_date'])) {
            $params[] = "From Date: " . $post['from_date'];
        }
        if (!empty($post['to_date'])) {
            $params[] = "To Date: " . $post['to_date'];
        }
        if (!empty($post['plot_no'])) {
            $params[] = "Plot No: " . $post['plot_no'];
        }
        if (!empty($post['khasra_no'])) {
            $params[] = "Khasra No: " . $post['khasra_no'];
        }
        if (!empty($post['colony_name'])) {
            $params[] = "Colony: " . $post['colony_name'];
        }
        if (!empty($post['area'])) {
            $params[] = "Area: " . $post['area'];
        }
        if (!empty($post['address'])) {
            $params[] = "Address: " . $post['address'];
        }
        if (!empty($post['tehsil'])) {
            $params[] = "Tehsil: " . $post['tehsil'];
        }
        $searched_parameters .= implode(", ", $params);
    } else {
        $searched_parameters .= "No search parameters.";
    }

    $user_id = $this->session->userdata('userLoginID') ?: null;
    $html = '';
    $result_get = null;

    if (!empty($post)) {
        // Build the query
        $this->db->select('a.*, s.st_name AS state_name, c.name AS city_name, n.name AS newspaper_name');
        $this->db->from('tbl_auction_notice a');
        $this->db->join('tbl_state s', 'a.state_id = s.st_id', 'left');
        $this->db->join('tbl_city c', 'a.city_id = c.cid', 'left');
        $this->db->join('tbl_newspaper n', 'a.news_id = n.news_id', 'left');
        $this->db->where('a.delete_status', 1);

        // Handle search_query for the search bar
        if (!empty($this->input->get('search_query'))) {
            $search_query = $this->input->get('search_query');
            $this->db->group_start();
            $this->db->like('a.plot_no', $search_query);
            $this->db->or_like('a.khasra_no', $search_query);
            $this->db->or_like('a.name', $search_query);
            $this->db->or_like('a.colony_name', $search_query);
            $this->db->or_like('a.town', $search_query);
            $this->db->or_like('a.address', $search_query);
            $this->db->or_like('a.bank_name', $search_query);
            $this->db->or_like('n.name', $search_query);
            $this->db->group_end();
        }

        // Map other form fields to database columns
        if (!empty($this->input->get('b_name'))) {
            $this->db->like('a.name', $this->input->get('b_name'));
        }
        if (!empty($this->input->get('bank_name'))) {
            $this->db->like('a.bank_name', $this->input->get('bank_name'));
        }
        if (!empty($this->input->get('state_id'))) {
            $this->db->where('a.state_id', $this->input->get('state_id'));
        }
        if (!empty($this->input->get('city_id'))) {
            $this->db->where('a.city_id', $this->input->get('city_id'));
        }
        if (!empty($this->input->get('from_date'))) {
            $this->db->where('a.date_of_notice >=', date('Y-m-d', strtotime($this->input->get('from_date'))));
        }
        if (!empty($this->input->get('to_date'))) {
            $this->db->where('a.date_of_notice <=', date('Y-m-d', strtotime($this->input->get('to_date'))));
        }
       /* if (!empty($this->input->get('plot_no'))) {
            $this->db->like('a.plot_no', $this->input->get('plot_no'));
        }
        if (!empty($this->input->get('khasra_no'))) {
            $this->db->like('a.khasra_no', $this->input->get('khasra_no'));
        }*/
        if (!empty($plot_or_khasra)) {
            $this->db->group_start();
            $this->db->like('a.plot_no', $plot_or_khasra);
            $this->db->or_like('a.khasra_no', $plot_or_khasra);
            $this->db->group_end();
        } else {
            if (!empty($this->input->get('plot_no'))) {
                $this->db->like('a.plot_no', $this->input->get('plot_no'));
            }
            if (!empty($this->input->get('khasra_no'))) {
                $this->db->like('a.khasra_no', $this->input->get('khasra_no'));
            }
        }
        if (!empty($this->input->get('colony_name'))) {
            $this->db->group_start();
            $this->db->like('a.colony_name', $this->input->get('colony_name'));
            $this->db->or_like('a.address', $this->input->get('colony_name'));
            $this->db->group_end();
        }


        if (!empty($this->input->get('area'))) {
            $this->db->group_start();
            $this->db->like('a.town', $this->input->get('area'));
            $this->db->or_like('a.colony_name', $this->input->get('area'));
            $this->db->group_end();
        }
        if (!empty($this->input->get('address'))) {
            $this->db->like('a.address', $this->input->get('address'));
        }
        if (!empty($this->input->get('tehsil'))) {
            $this->db->like('a.tehsil', $this->input->get('tehsil'));
        }

        $this->db->order_by('a.date_of_notice', 'DESC');
        $this->db->order_by('a.id', 'DESC');


        // Get total count for pagination
        $total_records = $this->db->count_all_results('', FALSE); // FALSE to preserve the query

        // Apply pagination
        $this->db->limit($per_page, $offset);
        $punlicnotice = $this->db->get()->result();

        // Log search to tbl_search_thing
        $result_count = !empty($punlicnotice) ? count($punlicnotice) : 0;
        $result_get = "Search returned " . $result_count . " Auction notice(s).";
        $this->db->insert('tbl_search_thing', [
            'user_id' => $user_id,
            'message' => $log_message,
            'searched_parameters' => $searched_parameters,
            'result_get' => $result_get,
            'time' => date('Y-m-d H:i:s')
        ]);
        $html = '';
        $img = "'image'";
        $fullimg = "'fullimage'";
        $details = "'detail'";

         $html .= '<style>
@media (max-width: 600px) {
    .noticeafter {
        max-width: 82vw !important;
        padding: 7px !important;
        border-radius: 6px !important;
        font-size: 13px !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04) !important;
    }
    .noticeafter h4 {
        font-size: 16px !important;
        margin-bottom: 10px !important;
    }
    .noticeafter p {
        font-size: 13px !important;
        margin-bottom: 8px !important;
    }
    .noticeafter .btn {
        padding: 6px 10px !important;
        font-size: 11px !important;
        margin-bottom: 7px !important;
    }
    .center-text {
        font-size: 13px !important;
        padding: 7px !important;
        margin-top: 10px !important;
    }
}
</style>';

        if (!empty($punlicnotice)) {
            foreach ($punlicnotice as $value) {
                // $address = substr($value->address, 0, 50);
                $news = $this->Mainmodel->gettablerow('tbl_newspaper', array('news_id' => $value->news_id));
                $full_page_show = ($value->full_img) ? '' : 'display:none';
                if ($this->session->userdata('userLoginID')) {
                    $view1 = ' onclick="viewnotice(' . $value->id . ',' . $img . ')" href="javascript:void(0)" ';
                    $view2 = ' onclick="viewnotice(' . $value->id . ',' . $fullimg . ')" href="javascript:void(0)" ';
                    $view3 = ' onclick="viewnotice(' . $value->id . ',' . $details . ')" href="javascript:void(0)" ';
                } else {
                    $view1 = ' href="' . base_url('user-login') . '" ';
                    $view2 = ' href="' . base_url('user-login') . '" ';
                    $view3 = ' href="' . base_url('user-login') . '" ';
                    $this->session->set_userdata('firstRefererLink', 'legal/auction-notices');
                }
                
                // Check if the user has unlocked this auction notice

                // --- Auto Archive Unlock Logic ---
$archive_months = 0;
$sub = $this->db->select('*')
    ->from('tbl_live_auction_subscriptions')
    ->where('user_id', $user_id)
    ->where('status', 'active')
    ->where('plan_name !=', 'FREE')
    ->order_by('valid_until', 'DESC')
    ->limit(1)
    ->get()->row();

if ($sub) {
$months = (strtotime($sub->valid_until) - strtotime($sub->valid_from)) / (60*60*24*30);

if ($months <= 3) $archive_months = 6;
elseif ($months <= 6) $archive_months = 12;
elseif ($months <= 12) $archive_months = 24;

}

$archive_limit_date = date('Y-m-d', strtotime("-{$archive_months} months"));
$auction_date = date('Y-m-d', strtotime($value->date_of_notice));

$archive_unlock = ($archive_months > 0 && $auction_date >= $archive_limit_date);

                $is_unlocked = false;
                $has_generated_report = false;
                if ($this->session->userdata('userLoginID')) {
                    $service_payment = $this->Mainmodel->gettablerow('tbl_service_payment', [
                        'user_id' => $this->session->userdata('userLoginID'),
                        'category_id' => 4,
                        's_id' => $value->id,
                        'payment_status' => 1,
                        'status' => 1
                    ]);
                    
                    $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_auction', [
                        'user_id' => $this->session->userdata('userLoginID'),
                        'auction_id' => $value->id,
                        'payment_status' => 1,
                        'status' => 1
                    ]);
                    
                    $is_unlocked = ($service_payment || $paid_data || $archive_unlock);

                    $has_generated_report = !empty($paid_data) && $paid_data->generated_report === 'yes';
                }

                $html .= '<div class="row mt-2" style="display: flex; justify-content: center;">
                    <div class="col-lg-12 m-auto" style="max-width: 800px;">
                        <div id="notice-' . $value->id . '" class="noticeafter"
                            style="backdrop-filter: blur(8px); background: rgba(255, 255, 255, 0.85); border: 1px solid #ddd; padding: 24px; border-radius: 16px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08); cursor: default;">';

$html .= '<style>table td { padding:10px 8px; vertical-align:top; }
table tr { border-bottom: 1px solid #ddd; }</style>
<table style=" width:100%;font-size:16px;border-collapse:collapse;">';  
$name = trim((string) $value->name);
if ($name !== '' && strtolower($name) !== 'not mentioned') {
$html .= '<tr>
<td style="font-weight:600; width:130px;">Name :</td><td>'. htmlspecialchars($name) .'</td>
</tr>'; 
}

$html .= '<tr><td style="font-weight:600; width:130px;">Address:</td>
<td> <span class="address-preview-' . $value->id . '" style="-webkit-line-clamp:3;-webkit-box-orient:vertical;
               overflow:hidden;text-overflow:ellipsis;max-width:100%;
               word-wrap:break-word;overflow-wrap:anywhere;white-space:normal;line-height:22px;">
        ' . htmlspecialchars($value->address) . '</span>
    <a href="javascript:void(0)"  class="read-more"  data-id="' . $value->id . '" 
    style="color:#0984e3;text-decoration:none;margin-left:5px;display:none;"> Read More</a></td></tr>';

$html .= '<tr><td style="font-weight:600; width:130px;">Bank Name:</td>
<td><span class="blur-content-' . $value->id . '" style="' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
'font-size: 16px; color: rgb(0, 0, 0);display: inline-block;">' . htmlspecialchars($value->bank_name) . '</span></td>
</tr>';

$html .= '<tr><td style="font-weight:600; width:152px;">Newspaper Name:</td>
<td><span class="blur-content-' . $value->id . '" style="'. ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
' font-size: 16px; color: rgb(0, 0, 0);display: inline-block;">
' . ($news ? htmlspecialchars($news->name) : 'N/A') . '</span></td>
</tr>';

$html .= '<tr><td style="font-weight:600; width:130px;">Published Date:</td>
<td><span class="blur-content-' . $value->id . '" style="' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
'font-size: 16px; color: rgb(0, 0, 0); display: inline-block;">
' . date('d-m-Y', strtotime($value->date_of_notice)) . '</span></td>
</tr>';

$html .= '</table>'; 
                            
/*$name = trim((string) $value->name);
if ($name !== '' && strtolower($name) !== 'not mentioned') {
    $html .= '<h4 style="margin-bottom: 0px; font-size: 22px; color:rgb(0, 0, 0);">
        <strong>Name: </strong>' . htmlspecialchars($name) . '
    </h4><br>';
}


 $html .= '<p style="margin-bottom:25px;font-size:16px;color:#000;">
    <strong>Address: </strong>
    <span class="address-preview-' . $value->id . '" 
        style="-webkit-line-clamp:3;-webkit-box-orient:vertical;
               overflow:hidden;text-overflow:ellipsis;max-width:100%;
               word-wrap:break-word;overflow-wrap:anywhere;white-space:normal;line-height:22px;">
        ' . htmlspecialchars($value->address) . '
    </span>
    <a href="javascript:void(0)" 
       class="read-more" 
       data-id="' . $value->id . '" 
       style="color:#0984e3;text-decoration:none;margin-left:5px;display:none;">
       Read More
    </a>
</p>


                            <div style="transition: filter 0.3s ease;">
                            <strong>Bank Name: </strong>
                                <p class="blur-content-' . $value->id . '" style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                'margin-bottom: 30px; font-size: 16px; color: rgb(0, 0, 0);display: inline-block;">
                                    ' . htmlspecialchars($value->bank_name) . '
                                </p>
                                <br>
                                <strong>Newspaper Name: </strong>
                                <p class="blur-content-' . $value->id . '" style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                'margin-bottom: 30px; font-size: 16px; color: rgb(0, 0, 0);display: inline-block;">
                                    ' . ($news ? htmlspecialchars($news->name) : 'N/A') . '
                                </p>
                                <br>
                                <strong>Published Date: </strong>
                                <p class="blur-content-' . $value->id . '" style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                'margin-bottom: 20px; font-size: 16px; color: rgb(0, 0, 0); display: inline-block;">
                                    ' . date('d-m-Y', strtotime($value->date_of_notice)) . '
                                </p>';*/


                               $html .= '<div class="d-flex" style="display: flex; gap: 10px; flex-wrap: wrap;">';
                
                /*if ($is_unlocked && $has_generated_report) {
                    $html .= '<span style="font-size: 20px; color: #0A475F; font-weight: bold; padding: 14px 0px;">
                                This report already generated. Please Check your Profile
                              </span>';
                } else {*/
                    $html .= '<button class="btn btn-primary generate-auction-certificate-btn blur-content-' . $value->id . '" 
                                data-id="' . $value->id . '"
                                style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(0px); pointer-events: none; user-select: none;') .
                                'padding: 8px 14px; font-size: 14px; width:180px;">
                                <i class="fas fa-file-pdf"></i> Generate Report
                              </button>';
               // }
                
                // ✅ View Details Button
/*$html .= '<a class="btn btn-success blurred-content-' . $value->id . '" 
            ' . $view3 . ' 
            style="filter:none; pointer-events:' . ($is_unlocked ? 'auto' : 'none') . '; user-select:' . ($is_unlocked ? 'auto' : 'none') . '; padding: 8px 14px; font-size: 14px;">
            View Details
          </a>';*/
          $html .= '<a class="btn btn-success blurred-content-' . $value->id . '" 
    ' . $view3 . ' 
    style="
        filter:none;
        pointer-events:' . (($is_unlocked || $is_allowed_email) ? 'auto' : 'none') . ';
        user-select:' . (($is_unlocked || $is_allowed_email) ? 'auto' : 'none') . ';
        padding: 8px 14px;
        font-size: 14px;
    ">
    View Details
</a>';


                $html .= '</div>';
                           // </div>';
                
               if (!$is_unlocked && !$archive_unlock) {

    $html .= '
    <style>
        .unlock-3d-final {
            transition: all 0.22s ease;
            transform: translateY(0px);
            animation: unlockPulse 2.2s infinite ease-in-out;
            width: 100%;
            max-width: 330px;
            box-sizing: border-box;
        }

        @keyframes unlockPulse {
            0%   { transform: translateY(0px) scale(1); }
            50%  { transform: translateY(0px) scale(1.03); }
            100% { transform: translateY(0px) scale(1); }
        }

        .unlock-3d-final:hover {
            animation: none !important;
            transform: translateY(2px) scale(0.99);
            box-shadow:
                0 3px 6px rgba(0,0,0,0.25),
                inset 0 1px 2px rgba(255,255,255,0.2);
        }

        .unlock-3d-final, .unlock-3d-final * {
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }

        .unlock-container {
            width: 100%;
            display:flex;
            justify-content:center;
            margin-top: 22px;
            padding: 0 10px;
            box-sizing: border-box;
        }

        @media (max-width: 480px) {
            .unlock-3d-final {
                font-size: 13px !important;
                padding: 8px 14px !important;
                white-space: nowrap !important;
                width: fit-content !important;
            }
        }
             .unlock-wrapper {
    width: 100%;                 /* 🔥 full card width */
    display: flex;
    flex-direction: column;
    align-items: center;         /* 🔥 center relative to card */
    justify-content: center;
    margin-top: 12px;
}

.unlock-subtext {
    margin-top: 6px;
    font-size: 14px;
    color: black;
    text-align: center;
    width: 100%;                 /* 🔥 force center */
}

    </style>

    <div class="unlock-container">
      <div class="unlock-wrapper" data-id="' . $value->id . '">
        <div class="center-text unlock-3d-final"
            data-id="' . $value->id . '"
             data-archive="' . ($archive_unlock ? 1 : 0) . '"
            style="
                background: linear-gradient(90deg, #108800ff, #355266ff);
                color:#ffffff;
                font-size:15px;
                font-weight:600;
                padding:10px 20px;
                border-radius:10px;
                text-align:center;
                cursor:pointer;
                box-shadow:
                    0 5px 12px rgba(0,0,0,0.28),
                    0 0 8px rgba(255,140,60,0.25),
                    inset 0 1px 3px rgba(255,255,255,0.15);
                border:1px solid rgba(255,180,120,0.35);
            "
        >
            🔒 Click here to Unlock Full Details
        </div>
      <div class="unlock-subtext"> ₹199 • Instant PDF • Email & SMS delivery</div>
    </div></div>';
} else {
    $html .= '<div style="margin-top: 16px; margin-bottom: 16px;"></div>';
}

                
                $html .= '</div>
                    </div>
                </div>';
            }

            // Add pagination HTML
            $total_pages = ceil($total_records / $per_page);
            if ($total_pages > 1) {
                $html .= '<div class="row mt-4">
                    <div class="col-12 text-center">
                       <div class="pagination" data-total-records="' . $total_records . '"></div>
                        <nav aria-label="Page navigation">
                            <ul class="pagination justify-content-center">';
                
                // Previous button
                $prev_disabled = ($page <= 1) ? 'disabled' : '';
                $html .= '<li class="page-item ' . $prev_disabled . '">
                            <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . ($page - 1) . ')" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                            </a>
                        </li>';

                // Page numbers
                $start_page = max(1, $page - 2);
                $end_page = min($total_pages, $page + 2);
                
                for ($i = $start_page; $i <= $end_page; $i++) {
                    $active = ($i == $page) ? 'active' : '';
                    $html .= '<li class="page-item ' . $active . '">
                                <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . $i . ')">' . $i . '</a>
                            </li>';
                }

                // Next button
                $next_disabled = ($page >= $total_pages) ? 'disabled' : '';
                $html .= '<li class="page-item ' . $next_disabled . '">
                            <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . ($page + 1) . ')" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                            </a>
                        </li>';

                $html .= '</ul>
                        </nav>
                    </div>
                </div>';
            }
             $html .= '
<script>
$(document).ready(function(){
    // Event delegation for dynamically loaded read-more links
    $(document).off("click", ".read-more").on("click", ".read-more", function() {
        var id = $(this).data("id");
        var shortAddress = $(".short-address-" + id);
        var fullAddress = $(".full-address-" + id);
        var link = $(this);

        if (fullAddress.is(":visible")) {
            fullAddress.hide();
            shortAddress.show();
            link.text("Read More");
        } else {
            shortAddress.hide();
            fullAddress.show();
            link.text("Read Less");
        }
    });
});
</script>';

            echo $html;
        } else {
            if ($this->session->userdata('userLoginID')) {
                $tncp_link = 'legal/auction-notice-update-form';
            } else {
                $tncp_link = 'user-login';
                $this->session->set_userdata('firstRefererLink', 'legal/auction-notice-update-form');
            }
            $html = noResultMessageHtml($tncp_link);
            echo $html;
        }
    } else {
        // Handle empty search with city_id filter
        if (!empty($this->input->get('city_id'))) {
            $this->db->select('a.*, s.st_name AS state_name, c.name AS city_name');
            $this->db->from('tbl_auction_notice a');
            $this->db->join('tbl_state s', 'a.state_id = s.st_id', 'left');
            $this->db->join('tbl_city c', 'a.city_id = c.cid', 'left');
            $this->db->where('a.delete_status', 1);
            $this->db->where('a.city_id', $this->input->get('city_id'));

            // Get total count for pagination
            $total_records = $this->db->count_all_results('', FALSE);

            // Apply pagination
            $this->db->limit($per_page, $offset);
            $punlicnotice = $this->db->get()->result();

            // Log search to tbl_search_thing
            $result_count = !empty($punlicnotice) ? count($punlicnotice) : 0;
            $result_get = "Search returned " . $result_count . " Auction notice(s).";
            $this->db->insert('tbl_search_thing', [
                'user_id' => $user_id,
                'message' => $log_message,
                'searched_parameters' => $searched_parameters,
                'result_get' => $result_get,
                'time' => date('Y-m-d H:i:s')
            ]);

            if (!empty($punlicnotice)) {
                foreach ($punlicnotice as $value) {
                    // ... (same HTML generation as above)
                    // Copy the HTML generation code from the main block here
                    // $address = substr($value->address, 0, 50);
                    $news = $this->Mainmodel->gettablerow('tbl_newspaper', array('news_id' => $value->news_id));
                    $full_page_show = ($value->full_img) ? '' : 'display:none';
                    if ($this->session->userdata('userLoginID')) {
                        $view1 = ' onclick="viewnotice(' . $value->id . ',' . $img . ')" href="javascript:void(0)" ';
                        $view2 = ' onclick="viewnotice(' . $value->id . ',' . $fullimg . ')" href="javascript:void(0)" ';
                        $view3 = ' onclick="viewnotice(' . $value->id . ',' . $details . ')" href="javascript:void(0)" ';
                    } else {
                        $view1 = ' href="' . base_url('user-login') . '" ';
                        $view2 = ' href="' . base_url('user-login') . '" ';
                        $view3 = ' href="' . base_url('user-login') . '" ';
                        $this->session->set_userdata('firstRefererLink', 'legal/auction-notices');
                    }
                    
                    $is_unlocked = false;
                    $has_generated_report = false;
                    if ($this->session->userdata('userLoginID')) {
                        $service_payment = $this->Mainmodel->gettablerow('tbl_service_payment', [
                            'user_id' => $this->session->userdata('userLoginID'),
                            'category_id' => 4,
                            's_id' => $value->id,
                            'payment_status' => 1,
                            'status' => 1
                        ]);
                        
                        $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_auction', [
                            'user_id' => $this->session->userdata('userLoginID'),
                            'auction_id' => $value->id,
                            'payment_status' => 1,
                            'status' => 1
                        ]);
                        
                        $is_unlocked = ($service_payment || $paid_data);
                        $has_generated_report = !empty($paid_data) && $paid_data->generated_report === 'yes';
                    }

                    $html .= '<div class="row mt-2" style="display: flex; justify-content: center;">
                        <div class="col-lg-12 m-auto" style="max-width: 800px;">
                            <div id="notice-' . $value->id . '" class="noticeafter"
                                style="backdrop-filter: blur(8px); background: rgba(255, 255, 255, 0.85); border: 1px solid #ddd; padding: 24px; border-radius: 16px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08); cursor: default;">
                                <h4 style="margin-bottom: 0px; font-size: 22px; color:rgb(0, 0, 0);">
                                    <strong>Name: </strong>' . htmlspecialchars($value->name) . '
                                </h4>
<p style="margin-bottom:25px;font-size:16px;color:#000;">
    <strong>Address: </strong>
    <span class="address-preview-' . $value->id . '" 
        style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;
               overflow:hidden;text-overflow:ellipsis;max-width:100%;
               word-wrap:break-word;overflow-wrap:anywhere;white-space:normal;line-height:22px;">
        ' . htmlspecialchars($value->address) . '
    </span>
    <a href="javascript:void(0)" 
       class="read-more" 
       data-id="' . $value->id . '" 
       style="color:#0984e3;text-decoration:none;margin-left:5px;display:none;">
       Read More
    </a>
</p>

                                <div style="transition: filter 0.3s ease;">
                                <strong>Bank Name: </strong>
                                    <p class="blur-content-' . $value->id . '" style="'
                                    . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                    'margin-bottom: 30px; font-size: 16px; color: rgb(0, 0, 0);display: inline-block;">
                                        ' . htmlspecialchars($value->bank_name) . '
                                    </p>
                                    <br>
                                    <strong>Newspaper Name: </strong>
                                    <p class="blur-content-' . $value->id . '" style="'
                                    . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                    'margin-bottom: 30px; font-size: 16px; color: rgb(0, 0, 0);display: inline-block;">
                                        ' . ($news ? htmlspecialchars($news->name) : 'N/A') . '
                                    </p>
                                    <br>
                                    <strong>Published Date: </strong>
                                    <p class="blur-content-' . $value->id . '" style="'
                                    . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                    'margin-bottom: 20px; font-size: 16px; color: rgb(0, 0, 0); display: inline-block;">
                                        ' . date('d-m-Y', strtotime($value->date_of_notice)) . '
                                    </p>
                                    <div class="d-flex" style="display: flex; gap: 10px; flex-wrap: wrap;">';
                    
                    /*if ($is_unlocked && $has_generated_report) {
                        $html .= '<span style="font-size: 20px; color: #0A475F; font-weight: bold; padding: 14px 0px;">
                                    This report already generated. Please Check your Profile
                                  </span>';
                    } else {*/
                        $html .= '<button class="btn btn-primary generate-auction-certificate-btn blur-content-' . $value->id . '" 
                                    data-id="' . $value->id . '"
                                    style="'
                                    . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                    'padding: 8px 14px; font-size: 14px; width:180px;">
                                    <i class="fas fa-file-pdf"></i> Generate Report
                                  </button>';
                  //  }
                    // ✅ View Details Button
$html .= '<a class="btn btn-success blurred-content-' . $value->id . '" 
            ' . $view3 . ' 
            style="filter:none; pointer-events:' . ($is_unlocked ? 'auto' : 'none') . '; user-select:' . ($is_unlocked ? 'auto' : 'none') . '; padding: 8px 14px; font-size: 14px;">
            View Details
          </a>';
                    
                    $html .= '</div>
                                </div>';
                    
                   if (!$is_unlocked && !$archive_unlock) {

    $html .= '
    <style>
        .unlock-3d-final {
            transition: all 0.22s ease;
            transform: translateY(0px);
            animation: unlockPulse 2.2s infinite ease-in-out;
            width: 100%;
            max-width: 330px;
            box-sizing: border-box;
        }

        @keyframes unlockPulse {
            0%   { transform: translateY(0px) scale(1); }
            50%  { transform: translateY(0px) scale(1.03); }
            100% { transform: translateY(0px) scale(1); }
        }

        .unlock-3d-final:hover {
            animation: none !important;
            transform: translateY(2px) scale(0.99);
            box-shadow:
                0 3px 6px rgba(0,0,0,0.25),
                inset 0 1px 2px rgba(255,255,255,0.2);
        }

        .unlock-3d-final, .unlock-3d-final * {
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }

        .unlock-container {
            width: 100%;
            display:flex;
            justify-content:center;
            margin-top: 22px;
            padding: 0 10px;
            box-sizing: border-box;
        }

        @media (max-width: 480px) {
            .unlock-3d-final {
                font-size: 13px !important;
                padding: 8px 14px !important;
                white-space: nowrap !important;
                width: fit-content !important;
            }
        }
    </style>

    <div class="unlock-container">
        <div class="center-text unlock-3d-final"
            data-id="' . $value->id . '"
              data-archive="' . ($archive_unlock ? 1 : 0) . '"
            style="
                background: linear-gradient(90deg, #108800ff, #355266ff);
                color:#ffffff;
                font-size:15px;
                font-weight:600;
                padding:10px 20px;
                border-radius:10px;
                text-align:center;
                cursor:pointer;
                box-shadow:
                    0 5px 12px rgba(0,0,0,0.28),
                    0 0 8px rgba(255,140,60,0.25),
                    inset 0 1px 3px rgba(255,255,255,0.15);
                border:1px solid rgba(255,180,120,0.35);
            "
        >
            🔒 Click here to Unlock Full Details3
        </div>
    </div>';
} else {
    $html .= '<div style="margin-top: 16px; margin-bottom: 16px;"></div>';
}

                    
                    $html .= '</div>
                        </div>
                    </div>';
                }

                // Add pagination HTML
                $total_pages = ceil($total_records / $per_page);
                if ($total_pages > 1) {
                    $html .= '<div class="row mt-4">
                        <div class="col-12 text-center">
                        <div class="pagination" data-total-records="' . $total_records . '"></div>
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center">';
                    
                    // Previous button
                    $prev_disabled = ($page <= 1) ? 'disabled' : '';
                    $html .= '<li class="page-item ' . $prev_disabled . '">
                                <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . ($page - 1) . ')" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>';

                    // Page numbers
                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);
                    
                    for ($i = $start_page; $i <= $end_page; $i++) {
                        $active = ($i == $page) ? 'active' : '';
                        $html .= '<li class="page-item ' . $active . '">
                                    <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . $i . ')">' . $i . '</a>
                                </li>';
                    }

                    // Next button
                    $next_disabled = ($page >= $total_pages) ? 'disabled' : '';
                    $html .= '<li class="page-item ' . $next_disabled . '">
                                <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . ($page + 1) . ')" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>';

                    $html .= '</ul>
                            </nav>
                        </div>
                    </div>';
                }
$html .= '
<script>
$(document).ready(function(){

    $("[class^=\'address-preview-\']").each(function(){
        if (this.scrollHeight > this.clientHeight) {
            $(this).siblings(".read-more").show();
        }
    });

    $(document).off("click", ".read-more").on("click", ".read-more", function(){
        var id = $(this).data("id");
        var textBlock = $(".address-preview-" + id);

        if (textBlock.css("-webkit-line-clamp") === "3") {
            textBlock.css({"-webkit-line-clamp":"unset","display":"block","line-height":"22px"});
            $(this).text("Read Less");
        } else {
            textBlock.css({"-webkit-line-clamp":"3","display":"-webkit-box","line-height":"20px"});
            $(this).text("Read More");
        }
    });

});
</script>';


                echo $html;
            } else {
                if ($this->session->userdata('userLoginID')) {
                    $tncp_link = 'legal/auction-notice-update-form';
                } else {
                    $tncp_link = 'user-login';
                    $this->session->set_userdata('firstRefererLink', 'legal/auction-notice-update-form');
                }
                $html = $this->noResultMessageHtml($tncp_link);
                echo $html;
            }
        } else {
            // No parameters provided, return no results
            if ($this->session->userdata('userLoginID')) {
                $tncp_link = 'legal/auction-notice-update-form';
            } else {
                $tncp_link = 'user-login';
                $this->session->set_userdata('firstRefererLink', 'legal/auction-notice-update-form');
            }
            $html = $this->noResultMessageHtml($tncp_link);
            echo $html;
        }
    }
}
                                                                        
    public function newauctionpage()
    {
        $data['social_icon'] = $this->Mainmodel->getdata('tbl_webconfig', array('id' => '1'));
        $data['blogs'] = $this->Mainmodel->getdata('tbl_blog', array('id!=' => ''), 'desc', 'id');
        $this->load->view('front/blog', $data);
    }
                                                                                                                                          
    public function property_court_notices()
    {
        /***************21-02-2025*********************/
        // if (!$this->session->userdata('userLoginID')) {
        //     $this->session->set_userdata('firstRefererLink', $this->uri->uri_string());
        //     redirect(base_url('user-login'));
        // }
        /***************21-02-2025*********************/
        /*************21-02-2025 (Get View document Amount )*****************************/

        $get_document_amount = $this->Mainmodel->gettablerow('tbl_webconfig', array('id' => '1'));
        $data['document_amount'] = $get_document_amount->view_document_amount;
       
        /********************************************************************************/

        $data['usp_data'] = $this->Mainmodel->getdata('tbl_legal_service_data', array('sid ' => 9, 'status' => 1, 'd_status!=' => 1), 'desc');
        $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 9));
        $data['testimonial'] = $this->Mainmodel->getdata('tbl_legal_testimonial', array('sid ' => 9, 'd_status!=' => 1, 'status' => 1));
        $data['courtcase'] = $this->Mainmodel->getdata('tbl_property_courtcase', array('pn_status' => 1, 'delete_status' => 1));
        $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
            $data['user_email'] = $this->session->userdata('userLoginEmail');
        $this->load->view('front/property_court_notices', $data);
    }
   public function search_property_court_notices()
{

    

  if (!$this->session->userdata('userLoginID')) {
    $this->session->set_userdata('firstRefererLink', 'legal/property-court-cases');
    echo json_encode(['status' => 'login_required']);
    return;
}
    // Retrieve GET parameters
    $post = $this->input->get();

     $ptitnr_respndnt = !empty($post['ptitnr_respndnt'])
    ? trim($post['ptitnr_respndnt'])
    : '';

    // Add pagination parameters
    $page = $this->input->get('page') ? $this->input->get('page') : 1;
    $per_page = 25; // Records per page
    $offset = ($page - 1) * $per_page;

    // Debug: Log GET parameters
    log_message('debug', 'GET parameters in search_property_court_notices: ' . print_r($post, true));

    // Construct dynamic log message
    $log_message = "Searched Property Court Cases";
    $searched_parameters = "";
    if (!empty($post) && is_array($post)) {
        $searched_parameters .= "Parameters: ";
        $params = [];
        /*if (!empty($post['petitioner'])) {
            $params[] = "Petitioner: " . $post['petitioner'];
        }
        if (!empty($post['respondant'])) {
            $params[] = "Respondant: " . $post['respondant'];
        }*/
        if (!empty($post['ptitnr_respndnt'])) {
            $params[] = "ptitnr_respndnt: " . $post['ptitnr_respndnt'];
        }
        if (!empty($post['property_address'])) {
            $params[] = "Property Address: " . $post['property_address'];
        }
        if (!empty($post['case_no'])) {
            $params[] = "Case No: " . $post['case_no'];
        }
        if (!empty($post['crn_no'])) {
            $params[] = "CRN No: " . $post['crn_no'];
        }
        if (!empty($post['court_name'])) {
            $params[] = "Court Name: " . $post['court_name'];
        }
        if (!empty($post['state_id'])) {
            $state = $this->Mainmodel->gettablerow('tbl_state', array('st_id' => $post['state_id']));
            $params[] = "State: " . ($state ? $state->st_name : $post['state_id']);
        }
        if (!empty($post['city_id'])) {
            $city = $this->Mainmodel->gettablerow('tbl_city', array('cid' => $post['city_id']));
            $params[] = "City: " . ($city ? $city->name : $post['city_id']);
        }
        if (!empty($post['khasra_no'])) {
            $params[] = "Khasra No: " . $post['khasra_no'];
        }
        if (!empty($post['area'])) {
            $params[] = "Area: " . $post['area'];
        }
        if (!empty($post['tehsil'])) {
            $params[] = "Tehsil: " . $post['tehsil'];
        }
        if (!empty($post['search_query'])) {
            $params[] = "Search Query: " . $post['search_query'];
        }
        $searched_parameters .= implode(", ", $params);
    } else {
        $searched_parameters .= "No search parameters.";
    }

    $user_id = $this->session->userdata('userLoginID') ?: null;
    $html = '';
    $result_get = null;

    if (!empty($post)) {
        // Build the query
        $this->db->select('a.*, s.st_name AS state_name, c.name AS city_name');
        $this->db->from('tbl_property_courtcase a');
        $this->db->join('tbl_state s', 'a.state_id = s.st_id', 'left');
        $this->db->join('tbl_city c', 'a.city_id = c.cid', 'left');
        $this->db->where('a.delete_status', 1);

        // Map form fields to database columns
       /* if (!empty($this->input->get('petitioner'))) {
            $this->db->like('a.name', $this->input->get('petitioner'));
        }
        if (!empty($this->input->get('respondant'))) {
            $this->db->like('a.respondant', $this->input->get('respondant'));
        }*/
        if (!empty($this->input->get('property_address'))) {
            $this->db->like('a.property_address', $this->input->get('property_address'));
        }
        if (!empty($this->input->get('case_no'))) {
            $this->db->like('a.case_no', $this->input->get('case_no'));
        }
        if (!empty($this->input->get('crn_no'))) {
            $this->db->like('a.crn_no', $this->input->get('crn_no'));
        }
        if (!empty($this->input->get('court_name'))) {
            $this->db->like('a.court_name', $this->input->get('court_name'));
        }
        if (!empty($this->input->get('state_id'))) {
            $this->db->where('a.state_id', $this->input->get('state_id'));
        }
        /*if (!empty($this->input->get('city_id'))) {
            $this->db->where('a.city_id', $this->input->get('city_id'));
        }*/
        if (!empty($this->input->get('city_id'))) {
            $this->db->where('a.city_id', $this->input->get('city_id'));
        }
        // Single input for Petitioner OR Respondant
        if (!empty($this->input->get('ptitnr_respndnt'))) {
            $search = trim($this->input->get('ptitnr_respndnt'));

            if ($search !== '') {
                $this->db->group_start();          // (
                $this->db->like('a.name', $search);
                $this->db->or_like('a.respondant', $search);
                $this->db->group_end();            // )
            }
        }
        if (!empty($this->input->get('khasra_no'))) {
            $this->db->like('a.khasra_no', $this->input->get('khasra_no'));
        }
        if (!empty($this->input->get('area'))) {
            $this->db->group_start();
            $this->db->like('a.town', $this->input->get('area'));
            $this->db->or_like('a.colony_name', $this->input->get('area'));
            $this->db->group_end();
        }
        if (!empty($this->input->get('tehsil'))) {
            $this->db->like('a.tehsil', $this->input->get('tehsil'));
        }
        if (!empty($this->input->get('colony_name'))) {
            $this->db->group_start();
            $this->db->like('a.colony_name', $this->input->get('colony_name'));
            $this->db->or_like('a.property_address', $this->input->get('colony_name'));
            $this->db->group_end();
        }
        // Handle search_query for search bar
        if (!empty($this->input->get('search_query'))) {
            $search_query = $this->input->get('search_query');
            $this->db->group_start();
            $this->db->like('a.name', $search_query);
            $this->db->or_like('a.respondant', $search_query);
            $this->db->or_like('a.property_address', $search_query);
            $this->db->or_like('a.case_no', $search_query);
            $this->db->or_like('a.crn_no', $search_query);
            $this->db->or_like('a.court_name', $search_query);
            $this->db->or_like('a.khasra_no', $search_query);
            $this->db->or_like('a.town', $search_query);
            $this->db->or_like('a.colony_name', $search_query);
            $this->db->group_end();
        }

        // Get total count for pagination
        $total_records = $this->db->count_all_results('', FALSE); // FALSE to preserve the query

        // Apply pagination
        $this->db->limit($per_page, $offset);
        $punlicnotice = $this->db->get()->result();

        // Log search to tbl_search_thing
        $result_count = !empty($punlicnotice) ? count($punlicnotice) : 0;
        $result_get = "Search returned " . $result_count . " Property Court Case(s).";
        $this->db->insert('tbl_search_thing', [
            'user_id' => $user_id,
            'message' => $log_message,
            'searched_parameters' => $searched_parameters,
            'result_get' => $result_get,
            'time' => date('Y-m-d H:i:s')
        ]);

        $img = "'image'";
        $details = "'detail'";

         $html .= '<style>
@media (max-width: 600px) {
    .noticeafter {
        max-width: 82vw !important;
        padding: 7px !important;
        border-radius: 6px !important;
        font-size: 13px !important;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04) !important;
    }
    .noticeafter h4 {
        font-size: 16px !important;
        margin-bottom: 10px !important;
    }
    .noticeafter p {
        font-size: 13px !important;
        margin-bottom: 8px !important;
    }
    .noticeafter .btn {
        padding: 6px 10px !important;
        font-size: 11px !important;
        margin-bottom: 7px !important;
    }
    .center-text {
        font-size: 13px !important;
        padding: 7px !important;
        margin-top: 10px !important;
    }
}
</style>';
        if (!empty($punlicnotice)) {
            foreach ($punlicnotice as $value) {
                $address = substr($value->property_address, 0, 50);
                if ($this->session->userdata('userLoginID')) {
                    $view1 = ' onclick="viewnotice(' . $value->id . ',' . $img . ')" href="javascript:void(0)" ';
                    $view2 = ' onclick="viewnotice(' . $value->id . ',' . $details . ')" href="javascript:void(0)" ';
                } else {
                    $view1 = ' href="' . base_url('user-login') . '" ';
                    $view2 = ' href="' . base_url('user-login') . '" ';
                    $this->session->set_userdata('firstRefererLink', 'legal/property-court-cases');
                }
                
                // Check if the user has unlocked this court case
                $is_unlocked = false;
                $has_generated_report = false;
                if ($this->session->userdata('userLoginID')) {
                    $service_payment = $this->Mainmodel->gettablerow('tbl_service_payment', [
                        'user_id' => $this->session->userdata('userLoginID'),
                        'category_id' => 8, // 8 for court cases
                        's_id' => $value->id,
                        'payment_status' => 1,
                        'status' => 1
                    ]);
                    
                    $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_courtcase', [
                        'user_id' => $this->session->userdata('userLoginID'),
                        'courtcase_id' => $value->id,
                        'payment_status' => 1,
                        'status' => 1
                    ]);
                    
                    $is_unlocked = ($service_payment || $paid_data);
                    $has_generated_report = !empty($paid_data) && $paid_data->generated_report === 'yes';
                }
 $respondant_short = substr($value->respondant, 0, 55);
 /*<tr>
  <td style="font-weight:600;">Respondent</td>
  <td>' . htmlspecialchars($value->respondant) . '</td>
</tr>*/

                $html .= '<div class="row mt-2" style="display: flex; justify-content: center;">
                    <div class="col-lg-12 m-auto" style="max-width: 800px;">
                        <div class="noticeafter" id="notice-' . $value->id . '"
                            style="backdrop-filter: blur(8px); background: rgba(255, 255, 255, 0.85); border: 1px solid #ddd; padding: 24px; border-radius: 16px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);">
                           
<style>table td { padding:10px 8px; vertical-align:top; }
table tr { border-bottom: 1px solid #ddd; }</style>
<table style=" width:100%;font-size:16px;border-collapse:collapse;">
<tr>
  <td style="font-weight:600; width:130px;">Petitioner</td>
  <td>' . htmlspecialchars($value->name) . '</td>
</tr>

<tr>
  <td style="font-weight:600; vertical-align:top;">Respondent</td>
  <td>';
if (strlen($value->respondant) > 55) {
    $html .= '
    <span class="short-address-' . $value->id . '">' . htmlspecialchars($respondant_short) . '...</span>
    <span class="full-address-' . $value->id . '" style="display:none;">' . htmlspecialchars($value->respondant) . '</span>
    <a href="javascript:void(0)" class="read-more" data-id="' . $value->id . '"
       style="color:#0984e3; margin-left:6px;">Read More</a>';
} else {
    $html .= htmlspecialchars($value->respondant);
}
$html .= '</td>
</tr>

<tr>
  <td style="font-weight:600; vertical-align:top;">Address</td>
  <td>';
if (strlen($value->property_address) > 150) {
    $html .= '
    <span class="short-address-' . $value->id . '">' . htmlspecialchars($address) . '...</span>
    <span class="full-address-' . $value->id . '" style="display:none;">' . htmlspecialchars($value->property_address) . '</span>
    <a href="javascript:void(0)" class="read-more" data-id="' . $value->id . '"
       style="color:#0984e3; margin-left:6px;">Read More</a>';
} else {
    $html .= htmlspecialchars($value->property_address);
}
$html .= '</td>
</tr>

<tr>
  <td style="font-weight:600;">Case Number</td>
  <td>
    <span class="blur-content-' . $value->id . '" style="'
    . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;'
    : 'filter:blur(4px);pointer-events:none;user-select:none;') . '">'
    . htmlspecialchars($value->case_no) . '
    </span>
  </td>
</tr>

<tr>
  <td style="font-weight:600;">CRN Number</td>
  <td>
    <span class="blur-content-' . $value->id . '" style="'
    . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;'
    : 'filter:blur(4px);pointer-events:none;user-select:none;') . '">'
    . htmlspecialchars($value->crn_no) . '
    </span>
  </td>
</tr>

<tr>
  <td style="font-weight:600;">Court Name</td>
  <td>
    <span class="blur-content-' . $value->id . '" style="'
    . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;'
    : 'filter:blur(4px);pointer-events:none;user-select:none;') . '">'
    . htmlspecialchars($value->court_name) . '
    </span>
  </td>
</tr>

</table>';
                           
                       /*    $html .='<p style="margin-bottom: 0px; font-size: 16px; color:rgb(0, 0, 0);">
                                <strong>Petitioner: </strong>' . htmlspecialchars($value->name) . '
                            </p>
                            <p style="margin-bottom: 0px; font-size: 16px; color:rgb(0, 0, 0);">
                                <strong>Respondent: </strong>' . htmlspecialchars($value->respondant) . '
                            </p>
                           <p style="margin-bottom: 2px; font-size: 16px; color:rgb(0, 0, 0);">
    <strong>Address: </strong>';
if (strlen($value->property_address) > 150) {

$html .='<span class="short-address-' . $value->id . '" style="display:inline;">' . htmlspecialchars($address) . '...</span>
<span class="full-address-' . $value->id . '" style="display:none;">' . htmlspecialchars($value->property_address) . '</span>

    <a href="javascript:void(0)" class="read-more" data-id="' . $value->id . '" 
       style="color: #0984e3; text-decoration: none; display:inline; margin-left:5px;">Read More</a>';
       } else {
            
$html .='<span style="display:inline;">' .htmlspecialchars($value->property_address).'</span>';

 }
$html .='</p>
                            <div style="transition: filter 0.3s ease;">
                            <strong>Case Number: </strong>
                                <p class="blur-content-' . $value->id . '" style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(4px); pointer-events: none; user-select: none;') .
                                'margin-bottom: 0px; font-size: 16px; color: rgb(0, 0, 0);display:inline-block">
                                     ' . htmlspecialchars($value->case_no) . '
                                </p>
                                <br>
                                <strong>CRN Number: </strong>
                                <p class="blur-content-' . $value->id . '" style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(4px); pointer-events: none; user-select: none;') .
                                'margin-bottom: 0px; font-size: 16px; color: rgb(0, 0, 0);display:inline-block">
                                     ' . htmlspecialchars($value->crn_no) . '
                                </p>
                                <br>
                                <strong>Court Name: </strong>
                                <p class="blur-content-' . $value->id . '" style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(4px); pointer-events: none; user-select: none;') .
                                'margin-bottom: 0px; font-size: 16px; color: rgb(0, 0, 0);display:inline-block">
                                     ' . htmlspecialchars($value->court_name) . '
                                </p>';*/

                               $html .=' <div class="d-flex" style="display: flex; gap: 10px; flex-wrap: wrap;">';
                
                /*if ($is_unlocked && $has_generated_report) {
                    $html .= '<span style="font-size: 20px; color: #0A475F; font-weight: bold; padding: 14px 0px;">
                                This report already generated. Please Check your Profile
                              </span>';
                } else {*/
                    $html .= '<button class="btn btn-primary generate-certificate-btn blur-content-' . $value->id . '" 
                                data-id="' . $value->id . '"
                                style="'
                                . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(0px); pointer-events: none; user-select: none;') .
                                'padding: 8px 14px; font-size: 16px; width:200px;">
                                <i class="fas fa-file-pdf"></i> Generate Report
                              </button>';
                //}
                
                $html .= '</div>';
                           // </div>';
                //Unlock case details - Pay ₹199/- to Avoid Years in Court
                if (!$is_unlocked) {
                  /*  $html .= '<div class="center-text" data-id="' . $value->id . '"
                        style="background: #ffeaa7; display: ruby; color: #2d3436; font-size: 16px; font-weight: 500; padding: 12px; border-radius: 10px; text-align: center; margin-top: 16px; cursor: pointer;">
                        🔏 Click here to unlock full detailsc
                    </div>';*/
                     $html .= '
<style>
        .unlock-3d-final {
            transition: all 0.22s ease;
            transform: translateY(0px);
            animation: unlockPulse 2.2s infinite ease-in-out;
            width: 100%;
            max-width: 330px;
            box-sizing: border-box;
        }

        @keyframes unlockPulse {
            0%   { transform: translateY(0px) scale(1); }
            50%  { transform: translateY(0px) scale(1.03); }
            100% { transform: translateY(0px) scale(1); }
        }

        .unlock-3d-final:hover {
            animation: none !important;
            transform: translateY(2px) scale(0.99);
            box-shadow:
                0 3px 6px rgba(0,0,0,0.25),
                inset 0 1px 2px rgba(255,255,255,0.2);
        }

        .unlock-3d-final, .unlock-3d-final * {
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }

        .unlock-container {
            width: 100%;
            display:flex;
            justify-content:center;
            margin-top: 22px;
            padding: 0 10px;
            box-sizing: border-box;
        }

        @media (max-width: 480px) {
            .unlock-3d-final {
                font-size: 13px !important;
                padding: 8px 14px !important;
                white-space: nowrap !important;
                width: fit-content !important;
            }
        }
             .unlock-wrapper {
    width: 100%;                 /* 🔥 full card width */
    display: flex;
    flex-direction: column;
    align-items: center;         /* 🔥 center relative to card */
    justify-content: center;
    margin-top: 12px;
}

.unlock-subtext {
    margin-top: 6px;
    font-size: 14px;
    color: black;
    text-align: center;
    width: 100%;                 /* 🔥 force center */
}

    </style>
    <div class="unlock-container">
      <div class="unlock-wrapper" data-id="' . $value->id . '">
        <div class="center-text unlock-3d-final"
            data-id="' . $value->id . '"
            style="
                background: linear-gradient(90deg, #108800ff, #355266ff);
                color:#ffffff;
                font-size:15px;
                font-weight:600;
                padding:10px 20px;
                border-radius:10px;
                text-align:center;
                cursor:pointer;
                box-shadow:
                    0 5px 12px rgba(0,0,0,0.28),
                    0 0 8px rgba(255,140,60,0.25),
                    inset 0 1px 3px rgba(255,255,255,0.15);
                border:1px solid rgba(255,180,120,0.35);
            "
        >
            🔒 Click here to Unlock Full Details
        </div>
      <div class="unlock-subtext"> ₹199 • Instant PDF • Email & SMS delivery<br>
      ✔ Verified from official court records &nbsp;&nbsp;✔ No hidden charges
      </div>
    </div></div>';
                } else {
                    $html .= '<div style="margin-top: 16px; margin-bottom: 16px;"></div>';
                }
                
                $html .= '</div>
                    </div>
                </div>';
            }

            // Add pagination HTML
            $total_pages = ceil($total_records / $per_page);
            $html .= '<div class="row mt-4">
                <div class="col-12 text-center">
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center" data-total-records="' . $total_records . '">';
            
            // Previous button
            $prev_disabled = ($page <= 1) ? 'disabled' : '';
            $html .= '<li class="page-item ' . $prev_disabled . '">
                        <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . ($page - 1) . ')" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>';

            // Page numbers
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);
            
            for ($i = $start_page; $i <= $end_page; $i++) {
                $active = ($i == $page) ? 'active' : '';
                $html .= '<li class="page-item ' . $active . '">
                            <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . $i . ')">' . $i . '</a>
                        </li>';
            }

            // Next button
            $next_disabled = ($page >= $total_pages) ? 'disabled' : '';
            $html .= '<li class="page-item ' . $next_disabled . '">
                        <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . ($page + 1) . ')" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>';

            $html .= '</ul>
                    </nav>
                </div>
            </div>';
            $html .= '
<script>
$(document).ready(function(){
    $(document).off("click", ".read-more").on("click", ".read-more", function() {
        var id = $(this).data("id");
        var shortAddress = $(".short-address-" + id);
        var fullAddress = $(".full-address-" + id);
        var link = $(this);

        if (shortAddress.is(":visible")) {
            // Show full address
            shortAddress.css("display", "none");
            fullAddress.css("display", "inline");
            link.text("Read Less");
        } else {
            // Show short address
            fullAddress.css("display", "none");
            shortAddress.css("display", "inline");
            link.text("Read More");
        }
    });
});

</script>';

            echo $html;
        } else {
            if ($this->session->userdata('userLoginID')) {
                $public_link = 'legal/property-court-update-form';
            } else {
                $public_link = 'user-login';
                $this->session->set_userdata('firstRefererLink', 'legal/property-court-update-form');
            }
            $html = noResultMessageHtml($public_link);
            echo $html;
        }
    } else {
        // Load the view with default data if no search parameters are provided
        $data['statedata'] = $this->Mainmodel->get_states();
        $get_document_amount = $this->Mainmodel->gettablerow('tbl_webconfig', array('id' => '1'));
        $data['document_amount'] = $get_document_amount->view_document_amount;
        $data['user_email'] = $this->session->userdata('userLoginEmail');
        $this->load->view('front/property_court_cases', $data);
    }
}
                                                                        
    public function blog()
    { 
        $data['social_icon'] = $this->Mainmodel->getdata('tbl_webconfig', array('id' => '1'));
        $data['blogs'] = $this->Mainmodel->getdata('tbl_blog', array('id!=' => ''), 'desc', 'id');
        $this->load->view('front/blog', $data);
    }
    public function single_blog($slug)
    {
        $data['social_icon'] = $this->Mainmodel->getdata('tbl_webconfig', array('id' => '1'));
        $data['blogs'] = $this->Mainmodel->getdata('tbl_blog', array('id!=' => ''));
        $data['single_blog'] = $this->Mainmodel->getdata('tbl_blog', array('slug' => $slug));
        $this->load->view('front/single_blog', $data);
    }
                                                                        
                                                                        
   public function viewnotice()
{
    require_once("assets/admins/vendor/autoload.php");
    require_once("assets/admins/config-cloud.php");

    // Log user access
    $this->Mainmodel->user_logs(
        "Visited View Notice Page",
        "User accessed the notice view page",
        5 // Category ID for Notices
    );

    $type = $this->input->get('detailtype');
    $id = $this->input->get('id');

    // Fetch public notice data
    $data = $this->Mainmodel->gettablerow('tbl_public_notice', ['pn_id' => $id]);

    if (!$data) {
        echo "No record found.";
        exit;
    }

    // Image paths
    $imageName = $data->pn_img;
    $fullimageName = $data->full_img;
    $imagePath = FCPATH . "allimgs/legalServices/publicNotice/notice/" . $imageName;
    $fullimagePath = FCPATH . "allimgs/legalServices/publicNotice/fullimg/" . $fullimageName;

    // Check image existence if image or fullimage type
    if (($type == 'image' && !file_exists($imagePath)) || ($type == 'fullimage' && !file_exists($fullimagePath))) {
        echo "No record found.";
        exit;
    }

    // No payment check or payment record creation for any type

    // Show images/pdf immediately
    if ($type == 'image' || $type == 'fullimage') {
        $path = ($type == 'image')
            ? base_url() . "allimgs/legalServices/publicNotice/notice/" . $imageName
            : base_url() . "allimgs/legalServices/publicNotice/fullimg/" . $fullimageName;

        $path_info = pathinfo($path);
        if (strtolower($path_info['extension']) == 'pdf') {
            echo "<iframe src='{$path}' width='900' height='500' class='d-flex m-auto'></iframe>";
        } else {
            echo "<img src='{$path}' class='d-flex m-auto img-fluid'>";
        }
        return; // stop further code execution
    }

    // Show details without blur or lock
    $news = $this->Mainmodel->gettablerow('tbl_newspaper', ['news_id' => $data->news_id]);

    ?>
<div class="row">
    <div class="col-lg-12 m-auto">
        <div class="noticeafter mt-0">
            <h4><strong>Name: </strong> <?= $data->name ?></h4>
            <p><strong>Address: </strong> <?= $data->address ?></p>
            <p><strong>Purpose: </strong> <?= $data->purpose ?></p>
            <p><strong>News Paper: </strong> <?= $news->name ?></p>
            <p><strong>Type Of Property: </strong> <?= $data->land_type ?></p>
            <p><strong>Advocate Name: </strong> <?= $data->advo_name ?></p>
            <p><strong>Advocate Number: </strong> <?= $data->advo_cno ?></p>
            <p><strong>Published Date: </strong> <?= date('d-m-Y', strtotime($data->publish_date)) ?></p>
        </div>
    </div>
</div>
<?php
}
                                                                        

    public function getDocumentAmount(){
        $get_document_amount = $this->Mainmodel->gettablerow('tbl_webconfig', array('id' => '1'));
        $document_amount = isset($get_document_amount->view_document_amount) ? $get_document_amount->view_document_amount : 200;
        return $document_amount;
    }                                                                        
    public function viewimg()
    {
        require_once("assets/admins/vendor/autoload.php");
        require_once("assets/admins/config-cloud.php");
        
        $id = $this->input->get('id');
        $data = $this->Mainmodel->gettablerow('tbl_auction_notice', array('id' => $id));
        if (!empty($data)) {
            echo '<a href=' . base_url() . 'allimgs/legalServices/auctionNotice/' . $data->pn_img . ' target="_blank"> <img src=' . base_url() . 'allimgs/legalServices/auctionNotice/' . $data->pn_img . '> </a>';
            
        } else {
            echo "Somthing went wrong.";
        }
    }
                                                                        
  public function viewauction()
{
    require_once("assets/admins/vendor/autoload.php");
    require_once("assets/admins/config-cloud.php");

    $type = $this->input->get('detailtype');
    $id = $this->input->get('id');
    $news_id = $this->input->get('news_id');

    $data = $this->Mainmodel->gettablerow('tbl_auction_notice', ['id' => $id]);

    if (!$data) {
        echo "Something went wrong.";
        exit;
    }

    // File paths
    $imageName = $data->pn_img;
    $imagePath = FCPATH . "allimgs/legalServices/auctionNotice/" . $imageName;
    $fullimageName = $data->full_img;
    $fullimagePath = FCPATH . "allimgs/legalServices/auctionNotice/fullimg_auction/" . $fullimageName;

    // Show image
    if ($type == 'image') {
        $path = base_url() . "allimgs/legalServices/auctionNotice/" . $data->pn_img;
        if ($data->pn_img && !in_array($data->pn_img, ["", "Not Available", "Not mentioned"])) {
            $path_info = pathinfo($path);
            if ($path_info['extension'] == 'pdf') {
                echo "<iframe src='{$path}' width='900' height='500' class='d-flex m-auto'></iframe>";
            } else {
                echo "<img src='{$path}' class='d-flex m-auto img-fluid'>";
            }
        } else {
            echo "<img src='" . base_url() . "allimgs/nodatafound.png' class='d-flex m-auto img-fluid'>";
        }
        exit;
    }

    // Show full image
    if ($type == 'fullimage') {
        $fullimgpath = base_url() . "allimgs/legalServices/auctionNotice/fullimg_auction/" . $data->full_img;
        if ($data->full_img && !in_array($data->full_img, ["", "Not Available", "Not mentioned", "Not Mentioned"])) {
            $path_info = pathinfo($fullimgpath);
            if ($path_info['extension'] == 'pdf') {
                echo "<iframe src='{$fullimgpath}' width='900' height='500' class='d-flex m-auto'></iframe>";
            } else {
                echo "<img src='{$fullimgpath}' class='d-flex m-auto img-fluid'>";
            }
        } else {
            echo "<img src='" . base_url() . "allimgs/nodatafound.png' class='d-flex m-auto img-fluid'>";
        }
        exit;
    }

    // Show details (no payment check for images)
  if ($news_id) {
    $news = $this->Mainmodel->gettablerow('tbl_newspaper', ['news_id' => $news_id]);
} else {
    $news = $this->Mainmodel->gettablerow('tbl_newspaper', ['news_id' => $data->news_id]);
}

    ?>
<div class="row">
    <div class="col-lg-12 m-auto">
        <div class="noticeafter mt-0 p-2" style="font-size: 13px;">
            <!-- Reduced padding -->

            <!-- Property Information -->
            <h4 style="font-size: 14px; color: #007bff; margin-bottom: 5px;">Property Information</h4>
            <p style="margin-bottom: 3px;"><strong>Borrower Name: </strong> <?= $data->name ?></p>
            <p style="margin-bottom: 3px;"><strong>Address: </strong> <?= $data->address ?></p>
            <p style="margin-bottom: 3px;"><strong>Property boundaries: </strong> <?= $data->boundary_of_notice ?></p>
            <p style="margin-bottom: 3px;"><strong>Location Of Property: </strong> <?= $data->location_of_property ?>
            <p style="margin-bottom: 3px;"><strong>Type Of Property: </strong>
                <?= $data->type_of_property ?: 'Not Available' ?></p>

            </p>

            <hr style="margin: 5px 0;">

            <!-- Auction Details -->
            <h4 style="font-size: 14px; color: #007bff; margin-bottom: 5px;">Auction Details</h4>
            <p style="margin-bottom: 3px;"><strong>Reserved Auction Amount: </strong> <?= $data->reserved_auction_amt ?>
            </p>
            <p style="margin-bottom: 3px;"><strong>EMD Amount: </strong> <?= $data->emd_amt ?></p>
            <p style="margin-bottom: 3px;"><strong>Increase Slab: </strong> <?= $data->increase_slab ?></p>
            <?php if (!empty($data->date_of_bid)): ?>
            <p style="margin-bottom: 3px;"><strong>Last Date to Apply: </strong>
                <?= date('d-m-Y', strtotime($data->date_of_bid)) ?></p>
            <?php endif; ?>

            <?php if (!empty($data->date_of_inspection)): ?>
            <p style="margin-bottom: 3px;"><strong>Date of Inspection: </strong>
                <?= date('d-m-Y', strtotime($data->date_of_inspection)) ?></p>
            <?php endif; ?>


            <hr style="margin: 5px 0;">

            <!-- Bank Information -->
            <h4 style="font-size: 14px; color: #007bff; margin-bottom: 5px;">Bank Information</h4>
            <p style="margin-bottom: 3px;"><strong>Bank Name: </strong> <?= $data->bank_name ?></p>
            <p style="margin-bottom: 3px;"><strong>Bank Account Number: </strong> <?= $data->bank_acc ?></p>
            <p style="margin-bottom: 3px;"><strong>Bank Email: </strong> <?= $data->bank_email ?></p>
            <p style="margin-bottom: 3px;"><strong>Bank Possession: </strong> <?= $data->bank_possession ?></p>
            <p style="margin-bottom: 3px;"><strong>Bank Address: </strong> <?= $data->bank_address ?></p>

            <hr style="margin: 5px 0;">

            <!-- Publication Information -->
            <h4 style="font-size: 14px; color: #007bff; margin-bottom: 5px;">Publication Information</h4>
            <p style="margin-bottom: 3px;"><strong>Newspaper Name: </strong> <?= $news->name ?></p>
            <p style="margin-bottom: 3px;"><strong>Published Date: </strong>
                <?= date('d-m-Y', strtotime($data->date_of_notice)) ?></p>

        </div>
    </div>
</div>

<?php
}                                                                       

         public function viewcaurtcase()
{
    require_once("assets/admins/vendor/autoload.php");
    require_once("assets/admins/config-cloud.php");

    $type = $this->input->get('detailtype');
    $id = $this->input->get('id');

    // Fetch court case data
    $data = $this->Mainmodel->gettablerow('tbl_property_courtcase', ['id' => $id]);

    // Check if data exists
    if (!$data) {
        echo "No record found.";
        exit;
    }

    // Image path validation
    $imageName = $data->pn_img;
    $imagePath = FCPATH . "allimgs/legalServices/courtNotice/" . $imageName;
    if ($type == 'image' && (empty($imageName) || !file_exists($imagePath))) {
        echo "No record found.";
        exit;
    }

    // --- Unlock/payment check logic (skip for image) ---
    if ($type !== 'image' && $type !== 'detail') {
        $user_id = $this->session->userdata('userLoginID');
        if (!$user_id) {
            echo "1";
            exit;
        }

        $category_id = 9;  // Category ID for court cases
        $already_unlocked = $this->Mainmodel->gettablerow('tbl_service_payment', [
            'user_id' => $user_id,
            'category_id' => $category_id,
            's_id' => $id,
            'payment_status' => 1,
            'status' => 1
        ]);

        if (!$already_unlocked) {
            $user_name = $this->session->userdata('userLoginName');
            $mobile = $this->session->userdata('userLoginPhone');
            $doc_amount = $this->getDocumentAmount();

            $add_service_payment_data = [
                'category_id' => $category_id,
                's_id' => $id,
                'user_id' => $user_id,
                'name' => $user_name,
                'mobile' => $mobile,
                'amount' => $doc_amount,
                'payment_status' => 0,
                'status' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $insert_service = $this->Mainmodel->adddata('tbl_service_payment', $add_service_payment_data);
            $this->session->set_userdata('service_payment_id', $insert_service);
            echo $insert_service . ",2";
            exit;
        }
    }
    // --- Unlock/payment check logic end ---

    // Image display
    if ($type == 'image') {
        $path = base_url() . "allimgs/legalServices/courtNotice/" . $data->pn_img;
        $path_info = pathinfo($path);
        if ($path_info['extension'] == 'pdf') {
            echo "<iframe src='{$path}' width='900' height='500' class='d-flex m-auto'></iframe>";
        } else {
            echo "<img src='{$path}' class='d-flex m-auto img-fluid'>";
        }
    } else {
        // Locked details display
        ?>
<div class="row">
    <div class="col-lg-12 m-auto">
        <div class="noticeafter mt-0">
            <h4><strong>Petitioner: </strong> <?= $data->name ?></h4>
            <p><strong>Property address: </strong> <?= $data->property_address ?></p>
            <p><strong>Respondent: </strong> <?= $data->respondant ?></p>
            <p><strong>Case number: </strong> <?= $data->case_no ?></p>
            <p><strong>CRN Number: </strong> <?= $data->crn_no ?></p>
            <p><strong>Court Name: </strong> <?= $data->court_name ?></p>
        </div>
    </div>
</div>
<?php
    }
}

                                                                   
                                                                            
  
                                                                                
 public function viewrera()
{
    // Load Composer autoload and cloud config files
    require_once("assets/admins/vendor/autoload.php");
    require_once("assets/admins/config-cloud.php");

    // Get request params
    $type = $this->input->get('detailtype');  // 'image', 'detail', etc.
    $id = $this->input->get('id');
    $plot = $this->input->get('plot');

    // Fetch the RERA record by ID
    $data = $this->Mainmodel->gettablerow('tbl_rera', ['id' => $id]);

    if (!$data) {
        echo "Something went wrong.";
        exit;
    }

    // --------------------------------------------------------
    // Handle 'image' detail type - no payment check needed here
    // --------------------------------------------------------
    if ($type === 'image') {
        $path = base_url() . "allimgs/legalServices/reraNotice/" . $data->pn_img;

        if ($data->pn_img && !in_array(strtolower($data->pn_img), ["", "not available", "not mentioned"])) {
            $path_info = pathinfo($path);
            if (isset($path_info['extension']) && strtolower($path_info['extension']) === 'pdf') {
                echo "<iframe src='{$path}' width='900' height='500' class='d-flex m-auto'></iframe>";
            } else {
                echo "<img src='{$path}' class='d-flex m-auto img-fluid'>";
            }
        } else {
            echo "<img src='" . base_url() . "allimgs/nodatafound.png' class='d-flex m-auto img-fluid'>";
        }
        return;  // Stop further execution for image type
    }

    // --------------------------------------------------------
    // No payment/unlock check for non-image types - open access
    // --------------------------------------------------------

    $plot_no = $plot != "" ? $plot : (strlen($data->plot_no) > 70 ? substr($data->plot_no, 0, 70) . '....' : $data->plot_no);

    echo "<div class='row'>
            <div class='col-lg-12 m-auto'>
                <div class='noticeafter mt-0'>
                    <h4><strong>Project name: </strong> {$data->name}</h4>
                    <p><strong>Project address: </strong> {$data->address}</p>
                    <p><strong>Plot No.: </strong> {$plot_no}</p>
                    <p><strong>District: </strong> {$data->district}</p>
                    <p><strong>RERA registration no.: </strong> {$data->rera_regno}</p>
                </div>
            </div>
          </div>";
}


  public function viewlitigation()
{
    require_once("assets/admins/vendor/autoload.php");
    require_once("assets/admins/config-cloud.php");

    $type = $this->input->get('detailtype');
    $id = $this->input->get('id');
    $khasra = $this->input->get('khasra');

    $data = $this->Mainmodel->gettablerow('tbl_rera_litigation', ['id' => $id]);

    if (!$data) {
        echo "Something went wrong.";
        exit;
    }

    // --- Unlock/payment check logic (skip for image) ---
    // --- Unlock/payment check logic (skip for image) ---
    if ($type !== 'image' && $type !== 'detail') {
        $user_id = $this->session->userdata('userLoginID');
        $category_id = 5;  // Category ID for Litigation documents

        if ($user_id) {
            $already_unlocked = $this->Mainmodel->gettablerow('tbl_service_payment', [
                'user_id' => $user_id,
                'category_id' => $category_id,
                's_id' => $id,
                'payment_status' => 1,
                'status' => 1
            ]);

            if (!$already_unlocked) {
                $user_name = $this->session->userdata('userLoginName');
                $mobile = $this->session->userdata('userLoginPhone');
                $doc_amount = $this->getDocumentAmount();

                $add_service_payment_data = [
                    'category_id' => $category_id,
                    's_id' => $id,
                    'user_id' => $user_id,
                    'name' => $user_name,
                    'mobile' => $mobile,
                    'amount' => $doc_amount,
                    'payment_status' => 0,
                    'status' => 0,
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $insert_service = $this->Mainmodel->adddata('tbl_service_payment', $add_service_payment_data);
                $this->session->set_userdata('service_payment_id', $insert_service);
                echo $insert_service . ",2";
                exit;
            }
        }
    }
    // --- Unlock/payment check logic end ---

    // Image handling
    if ($type == 'image') {
        $path = base_url() . "allimgs/legalServices/rera_litigation/" . $data->pn_img;
        if ($data->pn_img && !in_array(strtolower($data->pn_img), ["", "not available", "not mentioned"])) {
            $path_info = pathinfo($path);
            if ($path_info['extension'] == 'pdf') {
                echo "<iframe src='{$path}' width='900' height='500' class='d-flex m-auto'></iframe>";
            } else {
                echo "<img src='{$path}' class='d-flex m-auto img-fluid'>";
            }
        } else {
            echo "<img src='" . base_url() . "allimgs/nodatafound.png' class='d-flex m-auto img-fluid'>";
        }
    } else {
        // Prepare khasra number display
        $khasra_no = $khasra != "" ? $khasra : (strlen($data->khasra_no) > 70 ? substr($data->khasra_no, 0, 70) . '....' : $data->khasra_no);
        
        echo "<div class='row'>
        <div class='col-lg-12 m-auto'>
            <div class='noticeafter mt-0' data-bs-toggle='modal' data-bs-target='#detailsModal'>
                <h4><strong>Project name: </strong> {$data->project_name}</h4>
                <p><strong>Project address: </strong> {$data->address}</p>
                <p><strong>Khasra No.: </strong> {$khasra_no}</p>
                <p><strong>Last Updated Date: </strong> " . date('d-m-Y', strtotime($data->last_update_date)) . "</p>
                <p><strong>RERA Ref No.: </strong> {$data->rera_ref_no}</p>
                <p><strong>RERA Ref ID: </strong> {$data->rera_id}</p>
            </div>
        </div>
    </div>";
    }
}


    public function viewloanconsultant()
    {
        require_once("assets/admins/vendor/autoload.php");
        require_once("assets/admins/config-cloud.php");
        $type = $this->input->get('detailtype');
        $id = $this->input->get('id');
        $khasra = $this->input->get('khasra');
        $data = $this->Mainmodel->gettablerow('tbl_dsa_list', array('id' => $id));
        if (!empty($data)) {
            $value = $data;
            $state = $this->Mainmodel->gettablerow('tbl_state', array('st_id' => $value->state_id));
            $city = $this->Mainmodel->gettablerow('tbl_city', array('cid' => $value->city_id));
            ?>
<div class="row">
    <div class="col-lg-12 m-auto">
        <div class="noticeafter mt-0">
            <h4><strong>Name Of Loan Consultant: </strong> <?= $value->dsa_name ?></h4>
            <p><strong>Mobile No.: </strong> <?= $value->contact_no ?></p>
            <p><strong>Email: </strong> <?= $value->email_id ?></p>

            <p><strong>Colony Name: </strong> <?= $value->colony_name ?></p>
            <p><strong> Plot No. : </strong> <?= $value->plot_no ?></p>
            <p><strong> State. : </strong> <?= $state->st_name ?></p>
            <p><strong> City. : </strong> <?= $city->name ?></p>
            <p><strong> Tehsil : </strong> <?= $value->tehsil ?></p>
            <p><strong>Address: </strong> <?= $value->address ?></p>

        </div>
    </div>
</div>
<?php
        } else {
            echo "Somthing went wrong.";
        }
    }

    public function viewrealestateconsultant()
    {
        require_once("assets/admins/vendor/autoload.php");
        require_once("assets/admins/config-cloud.php");
        $type = $this->input->get('detailtype');
        $id = $this->input->get('id');
        $khasra = $this->input->get('khasra');
        $data = $this->Mainmodel->gettablerow('tbl_rera_agents', array('id' => $id));
        if (!empty($data)) {
            $value = $data;
            $state = $this->Mainmodel->gettablerow('tbl_state', array('st_id' => $value->state_id));
            $city = $this->Mainmodel->gettablerow('tbl_city', array('cid' => $value->city_id));
            ?>
<div class="row">
    <div class="col-lg-12 m-auto">
        <div class="noticeafter mt-0">
            <h4><strong>Real Estate Consultant Name: </strong> <?= $value->name ?></h4>
            <p><strong>RERA Reg No.: </strong> <?= $value->reg_no ?></p>
            <p><strong>Type: </strong> <?= $value->type ?></p>
            <p><strong>Mobile No.: </strong> <?= $value->contact_no ?></p>
            <p><strong>Email: </strong> <?= $value->email_id ?></p>

            <p><strong>Colony Name: </strong> <?= $value->colony_name ?></p>
            <p><strong> Plot No. : </strong> <?= $value->plot_no ?></p>
            <p><strong> State. : </strong> <?= $state->st_name ?></p>
            <p><strong> City. : </strong> <?= $city->name ?></p>
            <p><strong> Tehsil : </strong> <?= $value->tehsil ?></p>
            <p><strong>Address: </strong> <?= $value->address ?></p>

        </div>
    </div>
</div>
<?php
        } else {
            echo "Somthing went wrong.";
        }
    }
                                                                                
                                                                                
   public function serchcertificate()
{
    // Check if user is logged in email id

    /*if (!$this->session->userdata('userLoginID')) {
        $this->session->set_userdata('firstRefererLink', $this->uri->uri_string());
        redirect(base_url('user-login'));
    }*/

    $data = [];
    $post = $this->input->post();
    $id = null;

    $data['newspapers'] = $this->Mainmodel->getdata('tbl_newspaper', ['nt_status' => 1]);
    $data['singledata'] = $this->Mainmodel->gettablerow('tbl_legal_service_cat', [
        'd_id' => $id,
        'sid' => 2,
        'status' => 1,
        'd_status !=' => 1
    ], 'desc');
    $data['noticetype'] = $this->Mainmodel->getdata('tbl_legal_service_cat', [
        'sid' => 2,
        'd_status' => 2,
        'status' => 1
    ]);

    // Load general process data
    $data['process_data'] = $this->Mainmodel->getdata('certificate_working');

    // If form is submitted
    if ($this->input->post()) {
        $condition = [];

        // Dynamically build the condition array
        if (!empty($post['plot_no'])) {
            $condition['plot_no'] = $post['plot_no'];
        }
        if (!empty($post['khasra_no'])) {
            $condition['khasra_no'] = $post['khasra_no'];
        }
        if (!empty($post['name'])) {
            $condition['name'] = $post['name'];
        }
        if (!empty($post['colony_name'])) {
            $condition['colony_name'] = $post['colony_name'];
        }
        if (!empty($post['address'])) {
            $condition['address'] = $post['address'];
        }

        // You can uncomment this to debug input conditions
        // echo '<pre>'; print_r($condition); exit;

        // Fetch data from various sources using the same condition
        $publicdata = $this->Mainmodel->certificatedatapulic($condition);
        $rera       = $this->Mainmodel->certificatedatarera($condition);
        $courtcase  = $this->Mainmodel->certificatedatacourtcase($condition);
        $tncp       = $this->Mainmodel->certificatedatatncp($condition);
        $auction    = $this->Mainmodel->certificatedataauction($condition);

        // Send data to view
        $data = array_merge($data, [
            'publicdata' => $publicdata,
            'rera'       => $rera,
            'courtcase'  => $courtcase,
            'auction'    => $auction,
            'tncp'       => $tncp,
        ]);
    }

    // Load state data
    $data['statedata'] = $this->Mainmodel->getdata('tbl_state', ['delete_status' => 2]);

    // Load the view with all data
    $this->load->view('front/serchcertificate', $data);
}


    public function property_verification_report_update_form()
    {
        
        if (!empty($this->session->userdata('userLoginID'))) {
           
            if ($this->input->post()) {
                // public notice image start
                $notice_dispute_img="";
				if (!empty($_FILES['notice_dispute_img']['name'])) {
					$filnename = $_FILES['notice_dispute_img']['tmp_name'];
					$notice_dispute_img  = $this->fileuplod('notice_dispute_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_lostfound_img="";
				if (!empty($_FILES['notice_lostfound_img']['name'])) {
					$filnename = $_FILES['notice_lostfound_img']['tmp_name'];
					$notice_lostfound_img  = $this->fileuplod('notice_lostfound_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_mortgaged_img="";
				if (!empty($_FILES['notice_mortgaged_img']['name'])) {
					$filnename = $_FILES['notice_mortgaged_img']['tmp_name'];
					$notice_mortgaged_img  = $this->fileuplod('notice_mortgaged_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_possession_img="";
				if (!empty($_FILES['notice_possession_img']['name'])) {
					$filnename = $_FILES['notice_possession_img']['tmp_name'];
					$notice_possession_img  = $this->fileuplod('notice_possession_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_forgedfake_img="";
				if (!empty($_FILES['notice_forgedfake_img']['name'])) {
					$filnename = $_FILES['notice_forgedfake_img']['tmp_name'];
					$notice_forgedfake_img  = $this->fileuplod('notice_forgedfake_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_attorny_img="";
				if (!empty($_FILES['notice_attorny_img']['name'])) {
					$filnename = $_FILES['notice_attorny_img']['tmp_name'];
					$notice_attorny_img  = $this->fileuplod('notice_attorny_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_court_img="";
				if (!empty($_FILES['notice_court_img']['name'])) {
					$filnename = $_FILES['notice_court_img']['tmp_name'];
					$notice_court_img  = $this->fileuplod('notice_court_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_purchase_img="";
				if (!empty($_FILES['notice_purchase_img']['name'])) {
					$filnename = $_FILES['notice_purchase_img']['tmp_name'];
					$notice_purchase_img  = $this->fileuplod('notice_purchase_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_nomination_img="";
				if (!empty($_FILES['notice_nomination_img']['name'])) {
					$filnename = $_FILES['notice_nomination_img']['tmp_name'];
					$notice_nomination_img  = $this->fileuplod('notice_nomination_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                $notice_other_img="";
				if (!empty($_FILES['notice_other_img']['name'])) {
					$filnename = $_FILES['notice_other_img']['tmp_name'];
					$notice_other_img  = $this->fileuplod('notice_other_img',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                // public notice image end

                //rera_approved image start
                $tncppic="";
				if (!empty($_FILES['tncppic']['name'])) {
					$filnename = $_FILES['tncppic']['tmp_name'];
					$tncppic  = $this->fileuplod('tncppic',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}

                $rera_approvalpic="";
				if (!empty($_FILES['rera_approvalpic']['name'])) {
					$filnename = $_FILES['rera_approvalpic']['tmp_name'];
					$rera_approvalpic  = $this->fileuplod('rera_approvalpic',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}

                $builder_projectpic="";
				if (!empty($_FILES['builder_projectpic']['name'])) {
					$filnename = $_FILES['builder_projectpic']['tmp_name'];
					$builder_projectpic  = $this->fileuplod('builder_projectpic',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                // rera_approved image end

                
                // rera_litigation image start
                $file_rera_litigation="";
                if (!empty($_FILES['file_rera_litigation']['name'])) {
					$filnename = $_FILES['file_rera_litigation']['tmp_name'];
					$file_rera_litigation  = $this->fileuplod('file_rera_litigation',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                // rera_litigation image end
                // property_court image start
                $file_propertycourt="";
                if (!empty($_FILES['file_propertycourt']['name'])) {
					$filnename = $_FILES['file_propertycourt']['tmp_name'];
					$file_propertycourt  = $this->fileuplod('$file_propertycourt',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                // property_court image end
                // auction_notice image start
                $file_auction_notice="";
				if (!empty($_FILES['file_auction_notice']['name'])) {
					$filnename = $_FILES['file_auction_notice']['tmp_name'];
					$file_auction_notice  = $this->fileuplod('file_auction_notice',array('upload_path'=>'./allimgs/legalUpdateServices/','allowed_types'=>'jpg|png|jpeg|pdf','max_size'=>'50000'));
				}
                // auction_notice image end
                $post_data = array(
                    'name'=>$this->input->post('name'),
                    'email'=>$this->input->post('email'),
                    'phone'=>$this->input->post('phone'),
                    'state_id'=>$this->input->post('state_id'),
                    'city_id'=>$this->input->post('city_id'),
                    'type_page'=>9,
                    'user_id'=>$this->session->userdata('userLoginID'),
                    'news_id'=>$this->input->post('news_id'),
                    'date_ofpublicationnews'=>date('Y-m-d',strtotime($this->input->post('date_ofpublicationnews'))),
                    'plot_no'=>$this->input->post('plot_no'),
                    'colony_name'=>$this->input->post('colony_name'),
                    'tehsil'=>$this->input->post('tehsil'),
                    'address'=>$this->input->post('address'),
                    'notice_dispute_img'=> $notice_dispute_img,
                    'notice_lostfound_img'=> $notice_lostfound_img,
                    'notice_mortgaged_img'=> $notice_mortgaged_img,
                    'notice_possession_img'=> $notice_possession_img,
                    'notice_forgedfake_img'=> $notice_forgedfake_img,
                    'notice_attorny_img'=> $notice_attorny_img,
                    'notice_court_img'=> $notice_court_img,
                    'notice_purchase_img'=> $notice_purchase_img,
                    'notice_nomination_img'=> $notice_nomination_img,
                    'notice_other_img'=> $notice_other_img,

                    'tncp_lay_out'=> $tncppic,
                    'rera_approval'=> $rera_approvalpic,
                    'builder_project'=> $builder_projectpic,

                    'rera_litigation'=> $file_rera_litigation,

                    'khasra_no'=>$this->input->post('khasra_no'),
                    'town'=>$this->input->post('town'),
                    'notice_propertycourt_img'=> $file_propertycourt,

                    'notice_paper_type'=>$this->input->post('notice_paper_type'),
                    'auction_publication_date'=>date('Y-m-d',strtotime($this->input->post('auction_publication_date'))),
                    'auction_notice'=> $file_auction_notice,
                );
                //print_r($post_data); exit;

                $data1['insert_data'] = $this->Mainmodel->adddata('tbl_legal_service_updation', $post_data);
                if ($data1['insert_data']) {
                    
                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-success alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i> Your data has been submitted successfully!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');
                    redirect(base_url('legal/property-verification-report-update-form'));
                } else {

                    $this->session->set_flashdata('msg','<div class="row col-md-6 offset-3">
                    <div class="alert alert-danger alert-dismissible fade show" role="alert"> <i class="uil uil-exclamation-octagon me-2"></i>Oops! Somthing Went Wrong Please Try Again!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div></div>');

                    redirect(base_url('legal/property-verification-report-update-form'));
                }
                
            }
            else {
                $data['newspapers'] = $this->Mainmodel->getdata('tbl_newspaper', array('nt_status' => 1));
                $data['aboutdetail'] = $this->Mainmodel->gettablerow('tbl_legal_service', array('cat_id ' => 2));
                $data['statedata'] = $this->Mainmodel->getdata('tbl_state', array('delete_status' => 2));
                $this->load->view('front/property_verification_report_update_form', $data);
            }
            
            
        }
        else {
            // redirect to home
            redirect(base_url());
        }
        
        
    }
                                                                                        
    public function faq()
    {
        $data['faq'] = $this->Mainmodel->getdata('tbl_webfaq', array('status' => 1));
        $this->load->view('front/faq', $data);
    }
                                                                                        
                                                                                        
    public function terms_condition()
    {
        $data['term_data'] = $this->Mainmodel->getdata('tbl_about', array('id' => 1));
        $this->load->view('front/terms_condition', $data);
    }
    public function disclaimer()
    {
        $data['disclaimer'] = $this->Mainmodel->getdata('tbl_about', array('id' => 1));
        $this->load->view('front/disclaimer', $data);
    }
    public function refund_policy()
    {
        $data['refund_policy'] = $this->Mainmodel->getdata('tbl_about', array('id' => 1));
        $this->load->view('front/refund_policy', $data);
    }
    public function privacy_policy()
    {
        $data['privacy_policy'] = $this->Mainmodel->getdata('tbl_about', array('id' => 1));
        $this->load->view('front/privacy_policy', $data);
    }
    public function shipping_policy()
    {
        $data['shiping_policy'] = $this->Mainmodel->getdata('tbl_about', array('id' => 1));
        $this->load->view('front/shipping_policy', $data);
    }
   public function contact()
    {
     if (!empty($this->input->post('spam_key'))) {
    // Bot detected
     show_error('Spam detected', 403);
     return;
     }
        // Load necessary helpers and libraries
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->library('PHPMailer_Lib'); // Note: Case-sensitive, ensure it matches the library file
        $this->load->model('Mainmodel');

        // Check if tbl_info exists
        $table_exists = $this->db->table_exists('tbl_info');
        if ($table_exists) {
            // Fetch contact details from database
            $infodetails = $this->Mainmodel->gettablerow('tbl_info', ['status' => 1]);
        } else {
            $infodetails = null;
        }

        // Fallback data if table doesn't exist or no data found
        if (!$table_exists || !$infodetails) {
            $infodetails = (object) [
                'contact' => '+91-7880127123',
                'whatsapp_number' => '+91-7880127123',
                'email' => 'info@proclee.com',
                'addr' => 'M-183, Gautam Nagar, Bhopal, Madhya Pradesh, India'
            ];
        }
        $data['infodetails'] = [$infodetails];

        // Set form validation rules
        $this->form_validation->set_rules('name', 'Name', 'trim|required|min_length[2]|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('phone', 'Phone', 'trim|required|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('subject', 'Subject', 'trim|required|min_length[3]|max_length[200]');
        $this->form_validation->set_rules('message', 'Message', 'trim|required|min_length[10]|max_length[1000]');

        if ($this->form_validation->run() === FALSE) {
            // Validation failed or initial page load
            if (validation_errors()) {
                $data['error_message'] = 'Please correct the errors in the form.';
            }
            $this->load->view('front/contact', $data);
        } else {
            // Form validation passed, process the form
            $name = $this->input->post('name', TRUE);
            $email = $this->input->post('email', TRUE);
            $phone = $this->input->post('phone', TRUE);
            $subject = $this->input->post('subject', TRUE);
            $message = $this->input->post('message', TRUE);

            // Prepare email content (matching your provided format)
            $email_content = '
<html>
<head>
  <meta charset="UTF-8">
  <title>Contact Form Submission</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333333; line-height: 1.6; padding: 20px;">
  <p>Dear Team Proclee,</p>

  <p>You have received a new contact form submission from <strong>Proclee.com</strong>.</p>

  <p><strong>Name:</strong> ' . htmlspecialchars($name) . '</p>
  <p><strong>Email:</strong> ' . htmlspecialchars($email) . '</p>
  <p><strong>Phone:</strong> ' . htmlspecialchars($phone) . '</p>
  <p><strong>Subject:</strong> ' . htmlspecialchars($subject) . '</p>
  <p><strong>Message:</strong> ' . nl2br(htmlspecialchars($message)) . '</p>

  <p>Please respond to the user at your earliest convenience.</p>

  <p>Warm regards,<br>
  <strong>Proclee.com System</strong><br>
  <em>Building trust, one property at a time.</em></p>

  <p style="font-size: 14px;">For further details, visit: 
    <a href="https://www.proclee.com">https://www.proclee.com</a>
  </p>
</body>
</html>';

            // Prepare mail data for sendmailfun
            $mailData = [
                'toid' => 'info@proclee.com',
                'name' => $name,
                'subject' => 'Contact Form Submission: ' . htmlspecialchars($subject),
                'message' => $email_content
            ];

            // Send email using PHPMailer_Lib's sendmailfun
            try {
                $result = $this->phpmailer_lib->sendmailfun($mailData);
                if ($result === true) {
                    $data['success_message'] = 'Thank you for contacting us! We will get back to you soon.';
                    
                    // Log the contact submission
                    $this->Mainmodel->user_logs(
                        "Contact Form Submission",
                        "User submitted contact form: $subject",
                        9 // Assuming category ID for contact form submissions
                    );
                } else {
                    $data['error_message'] = 'Failed to send your message. Please try again later.';
                    log_message('error', 'Failed to send email: ' . $result);
                }
            } catch (Exception $e) {
                $data['error_message'] = 'Failed to send your message. Please try again later.';
                log_message('error', 'PHPMailer Exception: ' . $e->getMessage());
            }

            $this->load->view('front/contact', $data);
        }
    }
    
    
    public function about_us()
    {
        $data['about'] = $this->Mainmodel->gettablerow("tbl_about", array('id' => 1));
        $data['vi_mi'] = $this->Mainmodel->gettablerow("tbl_about_new", array('id' => 1));
        $this->load->view('front/about_us', $data);
    }
    
    public function sitemap()
    {
        $data['about'] = $this->Mainmodel->gettablerow("tbl_about", array('id' => 1));
        $data['vi_mi'] = $this->Mainmodel->gettablerow("tbl_about_new", array('id' => 1));
        $this->load->view('front/about_us', $data);
    }
                                                                                        
     public function career()
    {

     if (!empty($this->input->post('spam_keyc'))) {
    // Bot detected
     show_error('Spam detected', 403);
     return;
     }

        // Load necessary helpers and libraries
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->library('PHPMailer_Lib');
        $this->load->model('Mainmodel');

        $data = array();
        if ($this->input->post()) {
            // Set form validation rules
            $this->form_validation->set_rules('fname', 'First Name', 'required|trim|min_length[2]|max_length[50]');
            $this->form_validation->set_rules('lname', 'Last Name', 'required|trim|min_length[2]|max_length[50]');
            $this->form_validation->set_rules('message', 'Message', 'required|trim|min_length[10]|max_length[1000]');
            $this->form_validation->set_rules('city', 'City', 'required|trim|min_length[2]|max_length[100]');
            $this->form_validation->set_rules('state', 'State', 'required|trim|min_length[2]|max_length[100]');
            $this->form_validation->set_rules('phone', 'Mobile No', 'required|numeric|exact_length[10]|regex_match[/^[6789][0-9]{9}$/]');
            $this->form_validation->set_rules('pincode', 'Pincode', 'required|numeric|exact_length[6]');
            $this->form_validation->set_rules('email', 'Email', 'valid_email');
            $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');

            if ($this->form_validation->run() == true) {
                // Prepare data for database
                $indata = array(
                    'fname' => $this->input->post('fname', TRUE),
                    'lname' => $this->input->post('lname', TRUE),
                    'message' => $this->input->post('message', TRUE),
                    'city' => $this->input->post('city', TRUE),
                    'state' => $this->input->post('state', TRUE),
                    'phone' => $this->input->post('phone', TRUE),
                    'email' => $this->input->post('email', TRUE),
                    'pincode' => $this->input->post('pincode', TRUE)
                );

                // Insert data into tbl_career
                $data['insertdata'] = $this->Mainmodel->adddata('tbl_career', $indata);

                if ($data['insertdata']) {
                    // Prepare email content
                    $full_name = $indata['fname'] . ' ' . $indata['lname'];
                    $email_content = '
<html>
<head>
  <meta charset="UTF-8">
  <title>Career Form Submission</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333333; line-height: 1.6; padding: 20px;">
  <p>Dear Team Proclee,</p>

  <p>You have received a new career form submission from <strong>Proclee.com</strong>.</p>

  <p><strong>Name:</strong> ' . htmlspecialchars($full_name) . '</p>
  <p><strong>Email:</strong> ' . htmlspecialchars($indata['email'] ?: 'Not provided') . '</p>
  <p><strong>Phone:</strong> ' . htmlspecialchars($indata['phone']) . '</p>
  <p><strong>City:</strong> ' . htmlspecialchars($indata['city']) . '</p>
  <p><strong>State:</strong> ' . htmlspecialchars($indata['state']) . '</p>
  <p><strong>Pincode:</strong> ' . htmlspecialchars($indata['pincode']) . '</p>
  <p><strong>Message:</strong> ' . nl2br(htmlspecialchars($indata['message'])) . '</p>

  <p>Please review the submission and contact the applicant if necessary.</p>

 HOMEPAGE

  <p>Warm regards,<br>
  <strong>Proclee.com System</strong><br>
  <em>Building trust, one property at a time.</em></p>

  <p style="font-size: 14px;">For further details, visit: 
    <a href="https://www.proclee.com">https://www.proclee.com</a>
  </p>
</body>
</html>';

                    // Prepare mail data for sendmailfun
                    $mailData = [
                        'toid' => 'info@proclee.com',
                        'name' => $full_name,
                        'subject' => 'Career Form Submission from ' . htmlspecialchars($full_name),
                        'message' => $email_content
                    ];

                    // Send email using PHPMailer_Lib's sendmailfun
                    try {
                        $result = $this->phpmailer_lib->sendmailfun($mailData);
                        if ($result === true) {
                            $data['success_message'] = 'Your request has been submitted!';
                            // Log the career submission
                            $this->Mainmodel->user_logs(
                                'Career Form Submission',
                                'User submitted career form: ' . $full_name,
                                9 // Assuming category ID for career submissions
                            );
                        } else {
                            $data['error_message'] = 'Request saved, but failed to send email notification.';
                            log_message('error', 'Failed to send email: ' . $result);
                        }
                    } catch (Exception $e) {
                        $data['error_message'] = 'Request saved, but failed to send email notification.';
                        log_message('error', 'PHPMailer Exception: ' . $e->getMessage());
                    }
                } else {
                    $data['error_message'] = 'Something went wrong! Please try again.';
                }
            }
        }

        $data['career_data'] = $this->Mainmodel->getdata('tbl_about', array('id' => 1));
        $this->load->view('front/career', $data);
    }
                                                                                        
public function get_certificate_see_details_ajax()
{
    $post = $_GET;
    $condition = [];

    if (!empty($post['sel_plot_no'])) $condition['plot_no'] = $post['sel_plot_no'];
    if (!empty($post['sel_khasra_no'])) $condition['khasra_no'] = $post['sel_khasra_no'];
    if (!empty($post['sel_colony_name'])) $condition['colony_name'] = $post['sel_colony_name'];
    if (!empty($post['sel_town'])) $condition['town'] = $post['sel_town'];
    if (!empty($post['sel_city_id'])) $condition['city_id'] = $post['sel_city_id'];

    // ---------------------- FETCH ALL DATA ----------------------
    $court   = $this->Mainmodel->certificate_format_data($condition, 'tbl_property_courtcase');
    $eddata  = $this->Mainmodel->certificate_format_data($condition, 'tbl_ed_list');
    $auction = $this->Mainmodel->certificate_format_data($condition, 'tbl_auction_notice');

    // ✅ Only colony_name for RERA and TNCP
    $rera_condition = [];
    $tncp_condition = [];

    if (!empty($post['sel_colony_name'])) {
        $rera_condition['colony_name'] = $post['sel_colony_name'];
        $tncp_condition['colony_name']  = $post['sel_colony_name'];
    }

    $rera = $this->Mainmodel->certificate_format_data($rera_condition, 'tbl_rera');
    $tncp = $this->Mainmodel->certificate_format_data($tncp_condition, 'tbl_tncp');

    // ---------------------- FETCH PUBLIC NOTICE DATA ----------------------
    $notice_types = ['58', '25', '26', '52', '53', '54', '56', '57', '100', '59'];
    $notice_found = false;

    foreach ($notice_types as $type) {
        $notice_data = $this->Mainmodel->certificate_format_notice($condition, 'tbl_public_notice', $type);
        if (!empty($notice_data)) {
            $notice_found = true;
            break;
        }
    }

    // ---------------------- STATUS LOGIC ----------------------
    $notice_status  = $notice_found ? 'Found' : 'Not Found';
    $auction_status = (!empty($auction)) ? 'Found' : 'Not Found';
    $court_status   = (!empty($court)) ? 'Found' : 'Not Found';
    $rera_status    = (!empty($rera)) ? 'Found' : 'Not Found';

    // If property is RERA verified → TNCP auto-found
    if (!empty($rera)) {
        $tncp_status = 'Found';
    } else {
        $tncp_status = (!empty($tncp)) ? 'Found' : 'Not Found';
    }

    // ---------------------- LINKS ----------------------
    $notice_link = ($notice_status === 'Found') ? "<a href='https://www.proclee.com/legal/publicnotice' target='_blank'>See Details</a>" : '';
    $auction_link = ($auction_status === 'Found') ? "<a href='https://www.proclee.com/legal/auction-notices' target='_blank'>See Details</a>" : '';
    $court_link = ($court_status === 'Found') ? "<a href='https://www.proclee.com/legal/property-court-cases' target='_blank'>See Details</a>" : '';
    $rera_link = ($rera_status === 'Found') ? "<a href='https://www.proclee.com/legal/rera-approved-projects' target='_blank'>See Details</a>" : '';

    // RERA found or TNCP found → TNCP link active
    if ($rera_status === 'Found' || $tncp_status === 'Found') {
        $tncp_link = "<a href='https://www.proclee.com/legal/tncp-approved-projects' target='_blank'>See Details</a>";
    } else {
        $tncp_link = '';
    }

    // ---------------------- TABLE DATA ----------------------
    $rows = [
        ['Presence of property public notice in newspaper', $notice_status, $notice_link],
        ['Auction Notice Availability', $auction_status, $auction_link],
        ['Court or Legal Proceedings Found', $court_status, $court_link],
        ['RERA Registration Status', $rera_status, $rera_link],
        ['TNCP Approval Status', $tncp_status, $tncp_link],
    ];

    // ---------------------- HTML OUTPUT ----------------------
    $html = "
    <div style='font-family: Arial, sans-serif; max-width: 700px; margin: 0 auto;'>
        <h2 style='text-align: center; color: #0a475f; margin-bottom: 10px; font-size: 1.5rem;'>Instant Property Verification Summary</h2>
        <p style='text-align: center; font-size: 14px; color: #333; margin-bottom: 20px;'>
            Below is the instant property verification summary generated by Proclee.com based on the details submitted by the customer.
        </p>

        <div class='table-container' style='overflow-x:auto; -webkit-overflow-scrolling: touch;'>
            <table role='presentation' border='1' cellpadding='8' cellspacing='0' style='border-collapse: collapse; width: 100%; min-width: 400px; table-layout: auto;'>
                <thead>
                    <tr style='background-color: #0a475f; color: white; text-align: center;'>
                        <th style='text-align:left; padding-left:10px; min-width: 200px;'>Verification Parameter</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>";

    foreach ($rows as $row) {
        $html .= "
                    <tr>
                        <td style='text-align:left; padding-left:10px; white-space: normal; word-wrap: break-word;'>{$row[0]}</td>
                        <td style='text-align:center'>{$row[1]}</td>
                        <td style='text-align:center'>{$row[2]}</td>
                    </tr>";
    }

    $html .= "
                </tbody>
            </table>
        </div>

        <p style='font-size: 14px; color: #555; line-height: 1.6; font-weight: bold; margin-top: 20px;'>
            Note: This is an instant property check from Proclee.com. For a detailed report with PDF download, visit the Home Page and select individual services.
        </p>
    </div>

    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            min-width: 400px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            font-size: 14px;
        }
        th {
            background-color: #0a475f;
            color: #fff;
        }
        td:first-child {
            white-space: normal;
            word-wrap: break-word;
        }

        @media (max-width: 576px) {
            table {
                min-width: 100%;
                font-size: 11px;
            }
            th, td {
                padding: 4px 3px;
            }
            th:first-child, td:first-child {
                width: 35%;
                white-space: normal;
            }
            td a {
                font-size: 11px;
                word-break: break-word;
            }
        }
    </style>
    ";

    $response = ['htmldata' => $html];
    echo json_encode($response);
}



 public function get_serchcertificate()
{
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
    // Retrieve GET parameters
    $post = $this->input->get();

// Map plot_or_khasra → plot_no OR khasra_no
// plot_or_khasra → plot_no AND khasra_no (NO GUESSING)
/*if (!empty($post['plot_or_khasra']) 
    && empty($post['plot_no']) 
    && empty($post['khasra_no'])
) {
    $value = trim($post['plot_or_khasra']);

    // put same value in both
    $post['plot_no']   = $value;
    $post['khasra_no'] = $value;
}*/


if (!$this->session->userdata('userLoginID')) {
        // save search for later
        $this->session->set_userdata('pending_search', $post);
        echo json_encode([
            'status'   => 'login_required',
            'redirect' => base_url('user-login?return=certificates')
        ]);
        exit; // ✅ VERY IMPORTANT
    }

$search_term = !empty($post['search']) ? strtolower(trim($post['search'])) : '';
    log_message('debug', 'GET parameters in get_serchcertificate: ' . print_r($post, true));

    $log_message = "Searched Property Verification Certificate Data";
    $searched_parameters = "";
    if (!empty($post) && is_array($post)) {
        $searched_parameters .= "Parameters: ";
        $params = [];
        if (!empty($post['p_name'])) {
            $params[] = "Project Name: " . $post['p_name'];
        }
        if (!empty($post['plot_or_khasra'])) {
            $params[] = "Plot No Or Khasra No.: " . $post['plot_or_khasra'];
        }
        if (!empty($post['colony_or_town'])) {
            $params[] = "Colony Or Town: " . $post['colony_or_town'];
        }

        if (!empty($post['news_id'])) {
                $params[] = "Newspaper: " . $post['news_id'];
        }
        if (!empty($post['purpose'])) {
                $params[] = "Purpose: " . $post['purpose'];
        }

        /*if (!empty($post['plot_no'])) {
            $params[] = "Plot No: " . $post['plot_no'];
        }
        if (!empty($post['khasra_no'])) {
            $params[] = "Khasra No: " . $post['khasra_no'];
        }*/
       /* if (!empty($post['colony_name'])) {
            $params[] = "Colony: " . $post['colony_name'];
        }
        if (!empty($post['area'])) {
            $params[] = "Area: " . $post['area'];
        }
        if (!empty($post['tehsil'])) {
            $params[] = "Tehsil: " . $post['tehsil'];
        }*/
        if (!empty($post['rera_reg_no'])) {
            $params[] = "RERA Registration No: " . $post['rera_reg_no'];
        }
        if (!empty($post['address'])) {
            $params[] = "Address: " . $post['address'];
        }
        if (!empty($post['city_id'])) {
            $city = $this->Mainmodel->gettablerow('tbl_city', array('cid' => $post['city_id']));
            $params[] = "City: " . ($city ? $city->name : $post['city_id']);
        }
        if (!empty($post['state_id'])) {
            $state = $this->Mainmodel->gettablerow('tbl_state', array('st_id' => $post['state_id']));
            $params[] = "State: " . ($state ? $state->st_name : $post['state_id']);
        }
        $searched_parameters .= implode(", ", $params);
    } else {
        $searched_parameters .= "No search parameters.";
    }

    $user_id = $this->session->userdata('userLoginID') ?: null;
    $this->session->set_userdata('serchdata', $post);

    $condition = array();

    //$selected_plot = !empty($post['plot_no']) ? trim($post['plot_no']) : "";
    //$selected_khasra = !empty($post['khasra_no']) ? trim($post['khasra_no']) : "";
    //$selected_town = !empty($post['town']) ? trim($post['town']) : "";
    //$selected_town = !empty($post['tehsil']) ? trim($post['tehsil']) : "";

    $selected_khasra = !empty($post['plot_or_khasra']) ? trim($post['plot_or_khasra']) : "";
    $selected_plot = !empty($post['plot_or_khasra']) ? trim($post['plot_or_khasra']) : "";
    $selected_town = !empty($post['colony_or_town']) ? trim($post['colony_or_town']) : "";
    $selected_news = !empty($post['news_id']) ? trim($post['news_id']) : '';
    $selected_nt_id = !empty($post['purpose']) ? trim($post['purpose']) : '';


    /*if (!empty($post['town'])) {
        $condition['town'] = $post['town'];
    }
    if (!empty($post['tehsil'])) {
        $condition['tehsil'] = $post['tehsil'];
    }*/

    if (!empty($post['colony_or_town'])) {
        $condition['colony_or_town'] = $post['colony_or_town'];
    }
    if (!empty($post['plot_or_khasra'])) {
        $condition['plot_or_khasra'] = $post['plot_or_khasra'];
    }
    if (!empty($post['p_name'])) {
        $condition['name'] = $post['p_name'];
    }
    if (!empty($post['news_id'])) {
        $condition['news_id'] = trim($post['news_id']);
    }
    if (!empty($post['purpose']) && $post['purpose'] != 'all') {
        $condition['purpose'] = $post['purpose'];
    }

    /*if (!empty($post['plot_no'])) {
        $condition['plot_no'] = $post['plot_no'];
    }
    if (!empty($post['khasra_no'])) {
        $condition['khasra_no'] = $post['khasra_no'];
    }
    if (!empty($post['colony_name'])) {
        $condition['colony_name'] = $post['colony_name'];
    }
    if (!empty($post['town'])) {
        $condition['town'] = strtolower(trim($post['town']));
    }
    if (!empty($post['tehsil'])) {
        $condition['tehsil'] = strtolower(trim($post['tehsil']));
    }*/
    if (!empty($post['rera_reg_no'])) {
        $condition['rera_regno'] = $post['rera_reg_no'];
    }
    if (!empty($post['address'])) {
        $condition['address'] = $post['address'];
    }
    if (!empty($post['city_id'])) {
        $condition['city_id'] = $post['city_id'];
    }
    if (!empty($post['state_id'])) {
        $condition['state_id'] = $post['state_id'];
    }

    $push_condition = [];
    if (!empty($condition)) {
        $condition['delete_status'] = 2;
        $push_condition[] = $condition;
    }

    $data['filter'] = [];
    $public = [];
    $rera = [];
    $court = [];
    $auction = [];
    $tncp = [];
    $eddata = [];

  /*  $purchase_notice = $this->Mainmodel->certificatedatapulic($push_condition, '58');
    $dispute_notice = $this->Mainmodel->certificatedatapulic($push_condition, '25');
    $document_lost_notice = $this->Mainmodel->certificatedatapulic($push_condition, '26');
    $mortgage_notice = $this->Mainmodel->certificatedatapulic($push_condition, '52');
    $possession_notice = $this->Mainmodel->certificatedatapulic($push_condition, '53');
    $forge_fake_notice = $this->Mainmodel->certificatedatapulic($push_condition, '54');
    $power_attorney_notice = $this->Mainmodel->certificatedatapulic($push_condition, '56');
    $court_notice = $this->Mainmodel->certificatedatapulic($push_condition, '57');
    $nomination_notice = $this->Mainmodel->certificatedatapulic($push_condition, '100');
    $other_notice = $this->Mainmodel->certificatedatapulic($push_condition, '59');*/

    $auction = $this->Mainmodel->certificatedataauction($push_condition);
    $tncp = $this->Mainmodel->certificatedatatncp($push_condition);
    $rera = !empty($post['word_type']) && $post['word_type'] == 'anyword' 
        ? $this->Mainmodel->searchadvacerera('tbl_rera', $condition) 
        : $this->Mainmodel->certificatedatarera($push_condition);
    $court = $this->Mainmodel->certificatedatacourtcase($push_condition);
    $eddata = $this->Mainmodel->certificatedataed($push_condition);

    // merge all arrays
  /*  $arr = array_merge(
        $purchase_notice, $dispute_notice, $document_lost_notice, $mortgage_notice,
        $possession_notice, $forge_fake_notice, $power_attorney_notice, $court_notice,
        $nomination_notice, $other_notice, $rera, $court, $tncp, $auction, $eddata
    );*/

$public = [];

if (!empty($selected_nt_id)) {
    // ✅ user ne specific type select kiya
    $public = $this->Mainmodel->certificatedatapulic([$condition], $selected_nt_id);
} else {
    // ✅ user ne blank rakha → all notice types
    $public = array_merge(
        $this->Mainmodel->certificatedatapulic([$condition], '58'),
        $this->Mainmodel->certificatedatapulic([$condition], '25'),
        $this->Mainmodel->certificatedatapulic([$condition], '26'),
        $this->Mainmodel->certificatedatapulic([$condition], '52'),
        $this->Mainmodel->certificatedatapulic([$condition], '53'),
        $this->Mainmodel->certificatedatapulic([$condition], '54'),
        $this->Mainmodel->certificatedatapulic([$condition], '56'),
        $this->Mainmodel->certificatedatapulic([$condition], '57'),
        $this->Mainmodel->certificatedatapulic([$condition], '100'),
        $this->Mainmodel->certificatedatapulic([$condition], '59')
    );
}


$selected_news  = $this->input->get('news_id');
$selected_nt    = $this->input->get('nt_id');

$isPublicFilter = (!empty($selected_news) || !empty($selected_nt));

if($isPublicFilter){
    $arr = $public;
}else{
    $arr = array_merge($public,$rera,$court,$tncp,$auction,$eddata);
}
//$arr = array_merge($public,$rera,$court,$tncp,$auction,$eddata);



    // deduplicate by specific keys
$unique = [];
$deduped = [];

foreach ($arr as $row) {
    // Create a key for deduplication
    $key = strtolower(
        trim($row->plot_no ?? '') . '|' .
        trim($row->khasra_no ?? '') . '|' .
        // trim($row->tehsil ?? '') . '|' .
        //trim($row->town ?? '') . '|' .
        trim($row->city_id ?? '')
    );

    // Handle colony_name separately for "Not mentioned" case
    $colony_name = trim($row->colony_name ?? '');
    $is_not_mentioned = ($colony_name === 'Not mentioned');

    // Create a secondary key including colony_name for comparison
    $full_key = $key . '|' . $colony_name;

    if (!isset($unique[$key])) {
        // If this is the first occurrence of the key, store it
        $unique[$key] = [
            'not_mentioned' => $is_not_mentioned ? $row : null,
            'specific' => !$is_not_mentioned ? $row : null,
            'full_keys' => [$full_key => true]
        ];
        if (!$is_not_mentioned) {
            $deduped[] = $row; // Prefer the specific colony_name
        } else {
            $deduped[] = $row; // Temporarily add, might be replaced
        }
    } else {
        // If key exists, check for "Not mentioned" vs specific colony_name
        if ($is_not_mentioned && $unique[$key]['specific']) {
            // If we already have a specific colony_name, skip adding "Not mentioned"
            continue;
        } elseif (!$is_not_mentioned && $unique[$key]['not_mentioned'] && !isset($unique[$key]['full_keys'][$full_key])) {
            // If we have a "Not mentioned" record and this is a specific colony_name, replace it
            foreach ($deduped as $index => $existing_row) {
                if (trim($existing_row->colony_name ?? '') === 'Not mentioned' &&
                    trim($existing_row->plot_no ?? '') === trim($row->plot_no ?? '') &&
                    trim($existing_row->khasra_no ?? '') === trim($row->khasra_no ?? '') &&
                    trim($existing_row->tehsil ?? '') === trim($row->tehsil ?? '') &&
                   // trim($existing_row->town ?? '') === trim($row->town ?? '') &&
                    trim($existing_row->city_id ?? '') === trim($row->city_id ?? '')) {
                    $deduped[$index] = $row; // Replace with specific colony_name
                    break;
                }
            }
            $unique[$key]['specific'] = $row;
            $unique[$key]['full_keys'][$full_key] = true;
        } elseif (!isset($unique[$key]['full_keys'][$full_key])) {
            // If no duplicate full_key, add the record
            $deduped[] = $row;
            $unique[$key]['full_keys'][$full_key] = true;
            if (!$is_not_mentioned) {
                $unique[$key]['specific'] = $row;
            } else {
                $unique[$key]['not_mentioned'] = $row;
            }
        }
    }
}

$arr = $deduped;

if ($search_term) {
    $arr = array_filter($arr, function($row) use ($search_term) {
        $fields_to_search = [
            $row->name ?? '',
            $row->plot_no ?? '',
            $row->khasra_no ?? '',
            $row->colony_name ?? '',
            $row->town ?? '',
            $row->tehsil ?? '',
            $row->city_name ?? '',
            $row->address ?? ''
        ];
        foreach ($fields_to_search as $field) {
            if (strpos(strtolower($field), $search_term) !== false) {
                return true;
            }
        }
        return false;
    });
}


   // ---------------- Pagination ----------------
    $page = !empty($post['page']) ? intval($post['page']) : 1;
    $per_page = !empty($post['per_page']) ? intval($post['per_page']) : 12;
    $total_records = count($arr);
    $total_pages = ceil($total_records / $per_page);

    $offset = ($page - 1) * $per_page;
    $paged_data = array_slice($arr, $offset, $per_page);

    // ✅ Resolve user_id from GET parameter or session
$user_id = !empty($post['user_id']) ? (int)$post['user_id'] : ($this->session->userdata('userLoginID') ?: null);

   // ===================== 🔹 Add Flag Logic Here (with debug logs) =====================
if (!empty($user_id) && !empty($paged_data)) {
    $this->db->select('sel_plot_no, sel_khasra_no, sel_colony_name, sel_town, sel_city_id');
    $this->db->from('certificate_contact');
    $this->db->where(['user_id' => $user_id, 'payment_status' => 1, 'certificate_status' => 1]);
    $exists = $this->db->get()->result();

    // Normalizer (same as before)
    $normalize = function($v) {
        $s = strtolower(trim((string)$v));
        $s = preg_replace('/[\x00-\x1F\x7F]/u', '', $s); // remove control chars
        $s = str_replace([' '], ' ', $s); // replace non-breaking spaces
        $s = preg_replace('/\s+/', ' ', $s); // collapse spaces
        if ($s === '' || $s === 'not mentioned' || $s === 'notmentioned') {
            $s = 'not mentioned';
        }
        return $s;
    };
    // Build map of generated certificate keys
    $map = [];
    foreach ($exists as $e) {
        $k = implode('|', [
            $normalize($e->sel_plot_no),
            $normalize($e->sel_khasra_no),
            $normalize($e->sel_colony_name),
            $normalize($e->sel_town),
            (string)$normalize($e->sel_city_id)
        ]);
        $map[$k] = true;
    }
    // Now compare each row from search results
    foreach ($paged_data as &$r) {
        $key = implode('|', [
            $normalize($r->plot_no ?? ''),
            $normalize($r->khasra_no ?? ''),
            $normalize($r->colony_name ?? ''),
            $normalize($r->town ?? ''),
            (string)$normalize($r->city_id ?? '')
        ]);

        $r->has_generated_report = !empty($map[$key]);

    }
    unset($r);
} else {
    foreach ($paged_data as &$r) {
        $r->has_generated_report = false;
    }
    unset($r);
}


    $result_count = $total_records;
    $result_get = "Search returned " . $result_count . " certificate record(s).";

    $this->db->insert('tbl_search_thing', [
        'user_id' => $user_id,
        'message' => $log_message,
        'searched_parameters' => $searched_parameters,
        'result_get' => $result_get,
        'time' => date('Y-m-d H:i:s')
    ]);

    $data['filter'] = [$paged_data];
    $data['selected_plot'] = $selected_plot;
    $data['selected_khasra'] = $selected_khasra;
    $data['selected_town'] = $selected_town;
    $data['selected_news'] = $selected_news;
    $data['selected_nt_id'] = $selected_nt_id;

    $data['pagination'] = [
        'current_page' => $page,
        'per_page' => $per_page,
        'total_pages' => $total_pages,
        'total_records' => $total_records
    ];

    echo json_encode(['status' => 'success', 'data' => $data]);
}


public function get_serchcertificate_instant_property()
{
    // Retrieve GET parameters
    $post = $this->input->get();
    $search_term = !empty($post['search']) ? strtolower(trim($post['search'])) : '';
    log_message('debug', 'GET parameters in get_serchcertificate: ' . print_r($post, true));

    // Match type (anyword = partial, exact = exact match)
    $word_type = !empty($post['word_type']) ? strtolower(trim($post['word_type'])) : 'anyword';
    $isExact = ($word_type === 'exact');

    $log_message = "Searched Property Verification Certificate Data";
    $searched_parameters = "";
    if (!empty($post) && is_array($post)) {
        $searched_parameters .= "Parameters: ";
        $params = [];
        if (!empty($post['p_name'])) $params[] = "Project Name: " . $post['p_name'];
        if (!empty($post['plot_no'])) $params[] = "Plot No: " . $post['plot_no'];
        if (!empty($post['khasra_no'])) $params[] = "Khasra No: " . $post['khasra_no'];
        if (!empty($post['colony_name'])) $params[] = "Colony: " . $post['colony_name'];
        if (!empty($post['area'])) $params[] = "Area: " . $post['area'];
        if (!empty($post['tehsil'])) $params[] = "Tehsil: " . $post['tehsil'];
        if (!empty($post['rera_reg_no'])) $params[] = "RERA Registration No: " . $post['rera_reg_no'];
        if (!empty($post['address'])) $params[] = "Address: " . $post['address'];
        if (!empty($post['city_id'])) {
            $city = $this->Mainmodel->gettablerow('tbl_city', ['cid' => $post['city_id']]);
            $params[] = "City: " . ($city ? $city->name : $post['city_id']);
        }
        if (!empty($post['state_id'])) {
            $state = $this->Mainmodel->gettablerow('tbl_state', ['st_id' => $post['state_id']]);
            $params[] = "State: " . ($state ? $state->st_name : $post['state_id']);
        }
        $searched_parameters .= implode(", ", $params);
    } else {
        $searched_parameters .= "No search parameters.";
    }

    $user_id = $this->session->userdata('userLoginID') ?: null;
    $this->session->set_userdata('serchdata', $post);

    // ---------------- Condition Building ----------------
    $condition = [];
    if (!empty($post['p_name'])) $condition['name'] = $post['p_name'];
    if (!empty($post['plot_no'])) $condition['plot_no'] = $post['plot_no'];
    if (!empty($post['khasra_no'])) $condition['khasra_no'] = $post['khasra_no'];
    if (!empty($post['colony_name'])) $condition['colony_name'] = $post['colony_name'];
    if (!empty($post['town'])) $condition['town'] = strtolower(trim($post['town']));
    if (!empty($post['tehsil'])) $condition['tehsil'] = strtolower(trim($post['tehsil']));
    if (!empty($post['rera_reg_no'])) $condition['rera_regno'] = $post['rera_reg_no'];
    if (!empty($post['address'])) $condition['address'] = $post['address'];
    if (!empty($post['city_id'])) $condition['city_id'] = $post['city_id'];
    if (!empty($post['state_id'])) $condition['state_id'] = $post['state_id'];

    $push_condition = [];
    if (!empty($condition)) {
        $condition['delete_status'] = 2;
        $push_condition[] = $condition;
    }

    // ---------------- Fetch Data Based on Match Type ----------------
    if ($isExact) {
        // Exact Match Methods
        $purchase_notice = $this->Mainmodel->certificatedatapulic_exact($push_condition, '58');
        $dispute_notice = $this->Mainmodel->certificatedatapulic_exact($push_condition, '25');
        $document_lost_notice = $this->Mainmodel->certificatedatapulic_exact($push_condition, '26');
        $mortgage_notice = $this->Mainmodel->certificatedatapulic_exact($push_condition, '52');
        $possession_notice = $this->Mainmodel->certificatedatapulic_exact($push_condition, '53');
        $forge_fake_notice = $this->Mainmodel->certificatedatapulic_exact($push_condition, '54');
        $power_attorney_notice = $this->Mainmodel->certificatedatapulic_exact($push_condition, '56');
        $court_notice = $this->Mainmodel->certificatedatapulic_exact($push_condition, '57');
        $nomination_notice = $this->Mainmodel->certificatedatapulic_exact($push_condition, '100');
        $other_notice = $this->Mainmodel->certificatedatapulic_exact($push_condition, '59');

        $auction = $this->Mainmodel->certificatedataauction_exact($push_condition);
        $tncp = $this->Mainmodel->certificatedatatncp_exact($push_condition);
        $rera = $this->Mainmodel->certificatedatarera_exact($push_condition);
        $court = $this->Mainmodel->certificatedatacourtcase_exact($push_condition);
        $eddata = $this->Mainmodel->certificatedataed_exact($push_condition);
    } else {
        // Any Word (Partial) Match Methods
        $purchase_notice = $this->Mainmodel->certificatedatapulic($push_condition, '58');
        $dispute_notice = $this->Mainmodel->certificatedatapulic($push_condition, '25');
        $document_lost_notice = $this->Mainmodel->certificatedatapulic($push_condition, '26');
        $mortgage_notice = $this->Mainmodel->certificatedatapulic($push_condition, '52');
        $possession_notice = $this->Mainmodel->certificatedatapulic($push_condition, '53');
        $forge_fake_notice = $this->Mainmodel->certificatedatapulic($push_condition, '54');
        $power_attorney_notice = $this->Mainmodel->certificatedatapulic($push_condition, '56');
        $court_notice = $this->Mainmodel->certificatedatapulic($push_condition, '57');
        $nomination_notice = $this->Mainmodel->certificatedatapulic($push_condition, '100');
        $other_notice = $this->Mainmodel->certificatedatapulic($push_condition, '59');

        $auction = $this->Mainmodel->certificatedataauction($push_condition);
        $tncp = $this->Mainmodel->certificatedatatncp($push_condition);
        $rera = !empty($post['word_type']) && $post['word_type'] == 'anyword'
            ? $this->Mainmodel->searchadvacerera('tbl_rera', $condition)
            : $this->Mainmodel->certificatedatarera($push_condition);
        $court = $this->Mainmodel->certificatedatacourtcase($push_condition);
        $eddata = $this->Mainmodel->certificatedataed($push_condition);
    }

    // ---------------- Merge & Deduplicate ----------------
    $arr = array_merge(
        $purchase_notice, $dispute_notice, $document_lost_notice, $mortgage_notice,
        $possession_notice, $forge_fake_notice, $power_attorney_notice, $court_notice,
        $nomination_notice, $other_notice, $rera, $court, $tncp, $auction, $eddata
    );

    $unique = [];
    $deduped = [];

    foreach ($arr as $row) {
        $key = strtolower(
            trim($row->plot_no ?? '') . '|' .
            trim($row->khasra_no ?? '') . '|' .
            trim($row->town ?? '') . '|' .
            trim($row->city_id ?? '')
        );

        $colony_name = trim($row->colony_name ?? '');
        $is_not_mentioned = ($colony_name === 'Not mentioned');
        $full_key = $key . '|' . $colony_name;

        if (!isset($unique[$key])) {
            $unique[$key] = [
                'not_mentioned' => $is_not_mentioned ? $row : null,
                'specific' => !$is_not_mentioned ? $row : null,
                'full_keys' => [$full_key => true]
            ];
            $deduped[] = $row;
        } else {
            if ($is_not_mentioned && $unique[$key]['specific']) continue;
            elseif (!$is_not_mentioned && $unique[$key]['not_mentioned'] && !isset($unique[$key]['full_keys'][$full_key])) {
                foreach ($deduped as $index => $existing_row) {
                    if (trim($existing_row->colony_name ?? '') === 'Not mentioned' &&
                        trim($existing_row->plot_no ?? '') === trim($row->plot_no ?? '') &&
                        trim($existing_row->khasra_no ?? '') === trim($row->khasra_no ?? '') &&
                        trim($existing_row->town ?? '') === trim($row->town ?? '') &&
                        trim($existing_row->city_id ?? '') === trim($row->city_id ?? '')) {
                        $deduped[$index] = $row;
                        break;
                    }
                }
                $unique[$key]['specific'] = $row;
                $unique[$key]['full_keys'][$full_key] = true;
            } elseif (!isset($unique[$key]['full_keys'][$full_key])) {
                $deduped[] = $row;
                $unique[$key]['full_keys'][$full_key] = true;
                if (!$is_not_mentioned) $unique[$key]['specific'] = $row;
                else $unique[$key]['not_mentioned'] = $row;
            }
        }
    }

    $arr = $deduped;

    // ---------------- Optional Local Search Filter ----------------
    if ($search_term) {
        $arr = array_filter($arr, function($row) use ($search_term) {
            $fields_to_search = [
                $row->name ?? '',
                $row->plot_no ?? '',
                $row->khasra_no ?? '',
                $row->colony_name ?? '',
                $row->town ?? '',
                $row->tehsil ?? '',
                $row->city_name ?? '',
                $row->address ?? ''
            ];
            foreach ($fields_to_search as $field) {
                if (strpos(strtolower($field), $search_term) !== false) return true;
            }
            return false;
        });
    }

    // ---------------- Pagination ----------------
    $page = !empty($post['page']) ? intval($post['page']) : 1;
    $per_page = !empty($post['per_page']) ? intval($post['per_page']) : 12;
    $total_records = count($arr);
    $total_pages = ceil($total_records / $per_page);

    $offset = ($page - 1) * $per_page;
    $paged_data = array_slice($arr, $offset, $per_page);

    $result_count = $total_records;
    $result_get = "Search returned " . $result_count . " certificate record(s).";

    // Log user search
    $this->db->insert('tbl_search_thing', [
        'user_id' => $user_id,
        'message' => $log_message,
        'searched_parameters' => $searched_parameters,
        'result_get' => $result_get,
        'time' => date('Y-m-d H:i:s')
    ]);

    // ---------------- Response ----------------
    $data['filter'] = [$paged_data];
    $data['pagination'] = [
        'current_page' => $page,
        'per_page' => $per_page,
        'total_pages' => $total_pages,
        'total_records' => $total_records
    ];

    echo json_encode(['status' => 'success', 'data' => $data]);
}


    
    
public function certificate_contact()
{
    $status = [];
    $final_data = [];
        $allowed_emails = ["manoj.snginfo@gmail.com", "nishant.snginfo@gmail.com","praveshpandey@proclee.com","pulkit.sanghi@gmail.com"];

        if (function_exists('date_default_timezone_set')) {
            date_default_timezone_set("Asia/Kolkata");
        }

        $date = date("Y-m-d H:i:s");
        $created_at = array("created_at" => $date);
        $data = $_POST;

        // Get user_id from session
        $user_id = $this->session->userdata('userLoginID');
        if (!$user_id) {
            log_message('error', 'User ID not found in session');
            redirect(base_url('login'));
        }

        // Add user_id to final_data
        $final_data = array_merge($created_at, $data);
        $final_data['user_id'] = $user_id;

        // Check various tables for status
        $public_purchase = $this->Mainmodel->getstatusrow("tbl_public_notice", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
        $public_dispute = $this->Mainmodel->getstatusrow("tbl_public_notice", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
        $court = $this->Mainmodel->getstatusrow("tbl_property_courtcase", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
        $tncp = $this->Mainmodel->getstatusrow("tbl_tncp", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
        $rera = $this->Mainmodel->getstatusrow("tbl_rera", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
        $auction = $this->Mainmodel->getstatusrow("tbl_auction_notice", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));

        $status['publicnotice'] = (!empty($public_purchase)) ? 1 : 0;
        $status['property_dispute'] = (!empty($public_dispute)) ? 1 : 0;
        $status['rera'] = (!empty($rera)) ? 1 : 0;
        $status['courtcase'] = (!empty($court)) ? 1 : 0;
        $status['tncp'] = (!empty($tncp)) ? 1 : 0;
        $status['auction'] = (!empty($auction)) ? 1 : 0;

        $this->session->set_userdata('statustable', $status);

        $amount = $this->Mainmodel->gettablerow("tbl_amount", array('id' => 1));
        $final_data['amount'] = $amount->amount;

        $status_data = $this->session->userdata('statustable');
        $search_data = $this->session->userdata('serchdata');
        $final_data = array_merge($final_data, $search_data, $status_data);

        $table_columns = $this->db->list_fields('certificate_contact');
        $final_data = array_intersect_key($final_data, array_flip($table_columns));

        // Insert data into certificate_contact table
        $this->db->insert('certificate_contact', $final_data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            $this->session->set_userdata('certi_payid', $insert_id);

            // Generate certificate number and last characters
            $orderid = "Proclee-" . $insert_id;
            $certificate_no = "PROCLEE/" . date('y') . "-" . date('y', strtotime('+1 year')) . "/" . $insert_id;
            $certificate_last_chars = base64_encode($insert_id);

            // Update certificate_contact with order_id, certificate_no, and certificate_last_chars
            $update_data = array(
                'order_id' => $orderid,
                'certificate_no' => $certificate_no,
                'certificate_last_chars' => $certificate_last_chars,
                'user_id' => $user_id // Ensure user_id is updated
            );
            $update_result = $this->Mainmodel->updatedata('certificate_contact', array('id' => $insert_id), $update_data);

            if (!$update_result) {
                log_message('error', 'Failed to update certificate_contact with certificate_last_chars and user_id for ID: ' . $insert_id . '. Query: ' . $this->db->last_query());
            } else {
                log_message('debug', 'Successfully updated certificate_contact with certificate_last_chars and user_id for ID: ' . $insert_id);
            }

            // Verify data in certificate_contact
            $verify_data = $this->Mainmodel->gettablerow('certificate_contact', array('id' => $insert_id));
            log_message('debug', 'Verified certificate_contact data after update: ' . print_r($verify_data, true));

            // Bypass payment if email is in allowed list
            if (in_array($data['email'], $allowed_emails)) {
                redirect(base_url('welcome/paymentvarify?bypass=1'));
            }

            // Check for active subscription and free certificate unlocks
            $this->load->model('Subscription_model');
            $subscription = $this->Subscription_model->get_active_subscription($user_id);

            if ($subscription && $subscription->free_certificate_used < $subscription->free_certificate_limit) {
                // Increment usage
                $this->Subscription_model->increment_certificate_used($subscription->id);

                // Mark as paid (bypass payment)
                $update_data = array(
                    'order_id' => $orderid,
                    'certificate_no' => $certificate_no,
                    'certificate_last_chars' => $certificate_last_chars,
                    'user_id' => $user_id, // Ensure user_id is updated
                    'payment_id' => 'SUBSCRIPTION-' . uniqid(),
                    'payment_status' => 1
                );
                $update_result = $this->Mainmodel->updatedata('certificate_contact', array('id' => $insert_id), $update_data);

                if (!$update_result) {
                    log_message('error', 'Failed to update certificate_contact with subscription data for ID: ' . $insert_id . '. Query: ' . $this->db->last_query());
                }

                redirect(base_url('welcome/paymentvarify?bypass=1'));
            }

            // Proceed to normal payment gateway
            redirect(base_url('welcome/paymetgateway'));
        } else {
            log_message('error', 'Failed to insert into certificate_contact: ' . $this->db->last_query());
        }
    }


     function paymetgateway()
    {
        // Check if 'certi_payid' is set in session
        if (!$this->session->userdata('certi_payid')) {
            // Redirect to base URL if 'certi_payid' is not set
            redirect(base_url());
        }

        // Generate order ID
        $orderid = "Proclee-" . $this->session->userdata('certi_payid');

        // Update 'order_id' in 'certificate_contact' 
        $certificate_no = "PROCLEE/" . date('y') . "-" . date('y', strtotime('+1 year')) . "/" . $this->session->userdata('certi_payid');
        
        $updatedata = $this->Mainmodel->updatedata('certificate_contact', array('id' => $this->session->userdata('certi_payid')), array('order_id' => $orderid, 'certificate_no' => $certificate_no));

        // Get payment data from 'certificate_contact' table
        $data['payment'] = $this->Mainmodel->gettablerow("certificate_contact", array('id' => $this->session->userdata('certi_payid')));

        // Load the payment view with payment data

        /********************20-02-2025*****************************/
        $this->load->view('front/payment', $data); // hide payment page by nishant sir

        
    }


    public function paymentvarify()
{
    // Check if 'certi_payid' is set in session
    if (!$this->session->userdata('certi_payid')) {
        redirect(base_url());
    }

    // If payment was bypassed, simulate payment_id
    if ($this->input->get('bypass') == 1) {
        $_POST['payment_id'] = 'BYPASS-' . uniqid();
    }

    // Get payment data for the given 'certi_payid'
    $get_data = $this->Mainmodel->gettablerow("certificate_contact", array('id' => $this->session->userdata('certi_payid')));

    // Debug to confirm certificate_last_chars
    log_message('debug', 'Certificate Contact Data: ' . print_r($get_data, true));

    // Update 'payment_id' and 'payment_status' in 'certificate_contact' table
    $updatedata = $this->Mainmodel->updatedata('certificate_contact', array('id' => $this->session->userdata('certi_payid')), array('payment_id' => $_POST['payment_id'], 'payment_status' => 1));

    // Save data to property_certificate table
    $property_certificate_id = $this->Mainmodel->save_property_certificate($get_data);
    if ($property_certificate_id === false) {
        log_message('error', 'Failed to save property certificate for certificate_contact ID: ' . $get_data->id);
    }

    // Prepare notification message
    $cert_id = base64_encode($this->session->userdata('certi_payid'));
    $msg = 'Dear ' . $get_data->uname . ', Thanks for choosing Proclee.com. Your Proclee Property Verification Report is ready to download. Kindly Download Report or visit https://www.proclee.com/certificate/?' . $cert_id . ' In case of any queries or feedback, kindly visit https://www.proclee.com/feedback-form';

    // Send SMS notification
    $send_sms = $this->main_lib->send_sms($get_data->mobile, $msg, '1707174607911964917');

    // Email notification
    $url = base_url("certificates/?" . base64_encode($this->session->userdata('certi_payid')));
    $subject = 'Proclee Property Verification Report';
   $message = '
<html>
<head>
  <meta charset="UTF-8">
  <title>Your Property Verification Report</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333333; line-height: 1.6; padding: 20px;">
  <p>Dear ' . htmlspecialchars($get_data->uname) . ',</p>

  <p>Thank you for choosing <strong>Proclee.com</strong> — we value your trust in securing your property decisions.</p>

  <p>We’re pleased to inform you that your <strong>Comprehensive Property Verification Report</strong>, based on the details you submitted, is now ready. We have also successfully received your payment.</p>

  <p>
    <a href="' . base_url("certificate/?" . base64_encode($this->session->userdata('certi_payid'))) . '" 
       style="display: inline-block; padding: 10px 20px; background-color:  #2980B9; color: #ffffff; text-decoration: none; border-radius: 5px;">
      Download Your Report
    </a>
  </p>

  <p>At <strong>Proclee.com</strong>, we believe every property buyer deserves clarity, confidence, and complete transparency. 
  Our platform verifies property notices from public records, courts, banks, and government bodies — so you don’t fall into legal or financial traps unknowingly.</p>

  <p>We’re here to help you make safe, smart, and stress-free property decisions.</p>

  <p>Warm regards,<br>
  <strong>Team Proclee.com</strong><br>
  <em>Building trust, one property at a time.</em></p>

  <p style="font-size: 14px;">For queries or feedback, please visit: 
    <a href="https://www.proclee.com/feedback-form">https://www.proclee.com/feedback-form</a>
  </p>
</body>
</html>';

    $to = $get_data->email;
    $header = "From:proclee@proclee.com \r\n";
    $header .= "MIME-Version: 1.0 \r\n";
    $header .= "Content-type: text/html;charset=UTF-8 \r\n";

    $this->load->library('PHPMailer_Lib');
    $mailData = [
        'toid' => $to,
        'name' => $get_data->uname ?? '',
        'subject' => $subject,
        'message' => $message
    ];
    $result = $this->phpmailer_lib->sendmailfun($mailData);
    if ($result !== true) {
        log_message('error', 'Failed to send email: ' . $result);
    }

    // After successful payment, open certificate PDF
    $pdfurl = base_url("certificate/?" . base64_encode($this->session->userdata('certi_payid')));

    // Unset 'certi_payid' from session
    $this->session->unset_userdata('certi_payid');

    // Redirect to the certificate PDF
    redirect($pdfurl);
}
     public function feedback_form()
    {
        // Load necessary helpers and libraries
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->library('PHPMailer_Lib');
        $this->load->model('Mainmodel');

        if ($this->input->post()) {
            // Set form validation rules
            $this->form_validation->set_rules('name', 'Name', 'required|trim|min_length[2]|max_length[100]');
            $this->form_validation->set_rules('email', 'Email', 'valid_email');
            $this->form_validation->set_rules('phone', 'Phone', 'required|numeric|exact_length[10]');
            $this->form_validation->set_rules('experience', 'Experience', 'required');
            $this->form_validation->set_rules('message', 'Message', 'trim|max_length[1000]');
            $this->form_validation->set_error_delimiters('<div class="text-danger">', '</div>');

            if ($this->form_validation->run() == true) {
                // Prepare data for database
                $post_data = array(
                    'name' => $this->input->post('name', TRUE),
                    'email' => $this->input->post('email', TRUE),
                    'phone' => $this->input->post('phone', TRUE),
                    'experience' => $this->input->post('experience', TRUE),
                    'message' => $this->input->post('message', TRUE),
                );

                // Handle captured image
                $image_path = null;
                if (!empty($_POST['captured_image'])) {
                    $captured_data = $_POST['captured_image'];
                    $captured_data = str_replace('data:image/jpeg;base64,', '', $captured_data);
                    $captured_data = str_replace(' ', '+', $captured_data);
                    $image_data = base64_decode($captured_data);
                    $file_name = 'feedback_' . time() . '.jpg';
                    $file_path = FCPATH . 'Uploads/feedback/' . $file_name;

                    if (!is_dir(FCPATH . 'Uploads/feedback/')) {
                        mkdir(FCPATH . 'Uploads/feedback/', 0777, true);
                    }

                    if (file_put_contents($file_path, $image_data)) {
                        $post_data['image'] = 'Uploads/feedback/' . $file_name;
                        $image_path = base_url('Uploads/feedback/' . $file_name);
                    } else {
                        $this->session->set_flashdata('error_message', 'Failed to save captured image. Please try again.');
                        redirect(base_url('feedback-form'));
                    }
                }
                // Handle file upload
                elseif (!empty($_FILES['image']['name'])) {
                    $config['upload_path'] = './Uploads/feedback/';
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['max_size'] = 2048;
                    $config['encrypt_name'] = TRUE;

                    if (!is_dir($config['upload_path'])) {
                        mkdir($config['upload_path'], 0777, true);
                    }

                    $this->load->library('upload', $config);

                    if ($this->upload->do_upload('image')) {
                        $upload_data = $this->upload->data();
                        $post_data['image'] = 'Uploads/feedback/' . $upload_data['file_name'];
                        $image_path = base_url('Uploads/feedback/' . $upload_data['file_name']);
                    } else {
                        $this->session->set_flashdata('error_message', $this->upload->display_errors());
                        redirect(base_url('feedback-form'));
                    }
                }

                // Insert feedback into database
                $insert = $this->Mainmodel->adddata('tbl_feedback', $post_data);

                if ($insert) {
                    // Prepare email content
                    $email_content = '
<html>
<head>
  <meta charset="UTF-8">
  <title>Feedback Form Submission</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333333; line-height: 1.6; padding: 20px;">
  <p>Dear Team Proclee,</p>

  <p>You have received a new feedback submission from <strong>Proclee.com</strong>.</p>

  <p><strong>Name:</strong> ' . htmlspecialchars($post_data['name']) . '</p>
  <p><strong>Email:</strong> ' . htmlspecialchars($post_data['email'] ?: 'Not provided') . '</p>
  <p><strong>Phone:</strong> ' . htmlspecialchars($post_data['phone']) . '</p>
  <p><strong>Experience:</strong> ' . htmlspecialchars($post_data['experience']) . '</p>
  <p><strong>Message:</strong> ' . nl2br(htmlspecialchars($post_data['message'] ?: 'Not provided')) . '</p>
' . ($image_path ? '<p><strong>Image:</strong> <a href="' . $image_path . '">View Image</a></p>' : '') . '

  <p>Please review the feedback and respond to the user if necessary.</p>

  <p>Warm regards,<br>
  <strong>Proclee.com System</strong><br>
  <em>Building trust, one property at a time.</em></p>

  <p style="font-size: 14px;">For further details, visit: 
    <a href="https://www.proclee.com">https://www.proclee.com</a>
  </p>
</body>
</html>';

                    // Prepare mail data for sendmailfun
                    $mailData = [
                        'toid' => 'info@proclee.com',
                        'name' => $post_data['name'],
                        'subject' => 'Feedback Form Submission: ' . htmlspecialchars($post_data['experience']),
                        'message' => $email_content
                    ];

                    // Send email using PHPMailer_Lib's sendmailfun
                    try {
                        $result = $this->phpmailer_lib->sendmailfun($mailData);
                        if ($result === true) {
                            $this->session->set_flashdata('success_message', 'Thanks for your feedback!');
                            // Log the feedback submission
                            $this->Mainmodel->user_logs(
                                'Feedback Form Submission',
                                'User submitted feedback: ' . $post_data['experience'],
                                9 // Assuming category ID for feedback submissions
                            );
                        } else {
                            $this->session->set_flashdata('error_message', 'Feedback saved, but failed to send email notification.');
                            log_message('error', 'Failed to send email: ' . $result);
                        }
                    } catch (Exception $e) {
                        $this->session->set_flashdata('error_message', 'Feedback saved, but failed to send email notification.');
                        log_message('error', 'PHPMailer Exception: ' . $e->getMessage());
                    }
                } else {
                    $this->session->set_flashdata('error_message', 'Oops! Something went wrong. Please try again.');
                }

                redirect(base_url('feedback-form'));
            }
        }

        $this->load->view('front/feedback_form');
    }



    

    public function paymentService() {
       
        if (!$this->session->userdata('service_payment_id')) {
            echo "0"; // Return failure
            return;
        }

      
        $get_data = $this->Mainmodel->gettablerow("tbl_service_payment", array('id' => $this->session->userdata('service_payment_id')));

       
        $formData = $this->input->post('formData'); 

       
        $payment_id = $formData['payment_id'];  
        $service_order_id = $formData['service_order_id'];  

      
        $updatedata = $this->Mainmodel->updatedata(
            'tbl_service_payment', 
            array('id' => $this->session->userdata('service_payment_id')), 
            array(
                'payment_id' => $payment_id,
                'payment_status' => 1,
                'status' => 1,
                'order_id' => trim($service_order_id)
            )
        );

        
        if ($updatedata) {
          
            $msg = "Dear " . $get_data->name . ", Thanks for choosing Proclee.com. You now have access to view this property. For any queries, please email us at feedback@proclee.com.<br><br>";
         
            $send_sms = $this->main_lib->send_sms($get_data->mobile, $msg, '1707167030605772295');

          
            $this->session->unset_userdata('service_payment_id');

            
            $csrfTokenName = $this->security->get_csrf_token_name();
            $csrfHash = $this->security->get_csrf_hash();

           
            echo json_encode([
                'status' => '1', 
                'csrfTokenName' => $csrfTokenName, 
                'csrfHash' => $csrfHash  
            ]);
        } else {
           
            echo "0"; 
        }

        exit;
    }

public function Noticeviewpayment()
{
    $formData = $this->input->post('formData');

    if (!is_array($formData) || !isset($formData['payment_id'])) {
        log_message('error', 'Invalid formData: ' . print_r($formData, true));
        echo json_encode(['status' => '0', 'message' => 'Invalid form data']);
        return;
    }

    $payment_id = $formData['payment_id'];
    $service_order_id = $formData['service_order_id'] ?? '';
    $category_id = $formData['category_id'] ?? 8;  

    if (strpos($payment_id, 'pay_test_') === 0) {
        echo json_encode([
            'status' => '1',
            'csrfTokenName' => $this->security->get_csrf_token_name(),
            'csrfHash' => $this->security->get_csrf_hash()
        ]);
        return;
    }

    if (!$this->session->userdata('service_payment_id')) {

        if (!empty($service_order_id)) {
            $payment_record = $this->Mainmodel->gettablerow("tbl_service_payment", ['order_id' => $service_order_id]);

            if ($payment_record) {
                $this->session->set_userdata('service_payment_id', $payment_record->id);
            } else {
                $new_payment_data = [
                    'order_id' => $service_order_id,
                    'payment_id' => $payment_id,
                    'payment_status' => 0,
                    'status' => 0,
                    'category_id' => $category_id,
                    'user_id' => $this->session->userdata('userLoginID'),
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $new_payment_id = $this->Mainmodel->insertdata("tbl_service_payment", $new_payment_data);

                if ($new_payment_id) {
                    $this->session->set_userdata('service_payment_id', $new_payment_id);
                } else {
                    echo json_encode(['status' => '0', 'message' => 'Failed to create payment record']);
                    return;
                }
            }
        } else {
            echo json_encode(['status' => '0', 'message' => 'Missing session and order_id']);
            return;
        }
    }

    $get_data = $this->Mainmodel->gettablerow("tbl_service_payment", [
        'id' => $this->session->userdata('service_payment_id')
    ]);

    if (!$get_data) {
        echo json_encode(['status' => '0', 'message' => 'Payment record not found']);
        return;
    }

    $updatedata = $this->Mainmodel->updatedata(
        'tbl_service_payment',
        ['id' => $this->session->userdata('service_payment_id')],
        [
            'payment_id' => $payment_id,
            'payment_status' => 1,
            'status' => 1,
            'order_id' => trim($service_order_id)
        ]
    );

    if ($updatedata) {


        $auction_id = $this->input->post('auction_id') 
                    ?? $this->input->get('auction_id') 
                    ?? null;

        $user_id = $this->session->userdata('userLoginID');

        if ($user_id && $auction_id) {

            // Prevent duplicate unlock
            $exists = $this->Mainmodel->gettablerow('tbl_paid_data_auction', [
                'user_id' => $user_id,
                'auction_id' => $auction_id
            ]);

            if (!$exists) {
                $this->db->insert('tbl_paid_data_auction', [
                    'user_id'        => $user_id,
                    'auction_id'     => $auction_id,
                    'payment_status' => 1,
                    'status'         => 1,
                    'unlock_source'  => 'single_pay99',
                    'subscription_id'=> null,
                    'created_at'     => date('Y-m-d H:i:s'),
                    'updated_at'     => date('Y-m-d H:i:s')
                ]);
            }
        }

    

        $this->session->unset_userdata('service_payment_id');

        echo json_encode([
            'status' => '1',
            'csrfTokenName' => $this->security->get_csrf_token_name(),
            'csrfHash' => $this->security->get_csrf_hash()
        ]);

    } else {
        echo json_encode(['status' => '0', 'message' => 'Failed to update payment record']);
    }

    exit;
}


    public function saveFailedTransaction() {

        $payment_id = $this->input->post('payment_id');
        $service_order_id = $this->input->post('service_order_id');
        $reason = $this->input->post('reason');
        $service_payment_id = $this->session->userdata('service_payment_id'); 
        if ($service_payment_id) {
            $updatedata = $this->Mainmodel->updatedata(
                'tbl_service_payment', 
                array('id' => $service_payment_id), 
                array(
                    'payment_id' => $payment_id,
                    // 'status' => '2',
                    'failure_reason' => $reason,
                    'updated_at' => date('Y-m-d H:i:s') 
                )
            );

            if ($updatedata) {
                echo json_encode(['status' => 'success', 'message' => 'Payment failure reason updated.']);
                return;
            }
        }
    }
   // Welcome.php
public function colony_name_suggestions()
{
    $searchTerm = $this->input->get('query');
    $results = $this->Mainmodel->get_colony_names($searchTerm);
    
    $suggestions = [];
    foreach ($results as $row) {
        $suggestions[] = $row['colony_name'];
    }

    echo json_encode($suggestions);
}
public function subscription_view(){
     
        $this->load->view('front/subscription_view');
}
// public function generate_certificate_pdf()
// {
//     // Load the PDF library
//     $this->load->library('pdf');
    
//     // Load PHPMailer library
//     $this->load->library('PHPMailer_Lib');

//     // Parse JSON input
//     $input = json_decode(file_get_contents('php://input'), true);
//     log_message('debug', 'Raw Input: ' . file_get_contents('php://input'));
//     log_message('debug', 'Parsed Input: ' . print_r($input, true));

//     // Get pn_id from input
//     $pn_id = $input['pn_id'] ?? $this->input->post('pn_id') ?? null;

//     // Validate pn_id
//     if (empty($pn_id)) {
//         log_message('error', 'Invalid notice ID provided');
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Invalid notice ID'
//         ]);
//         return;
//     }

//     // Fetch notice data from the database
//     $notice = $this->Mainmodel->getdata('tbl_public_notice', ['pn_id' => $pn_id, 'delete_status' => 2], true);

//     // Log the notice data for debugging
//     log_message('debug', 'Raw notice data for pn_id=' . $pn_id . ': ' . print_r($notice, true));

//     // Check if notice exists
//     if (empty($notice)) {
//         log_message('error', 'Notice not found for pn_id=' . $pn_id);
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Notice not found'
//         ]);
//         return;
//     }

//     // Handle data format
//     if (is_array($notice)) {
//         if (count($notice) > 1) {
//             log_message('warning', 'Multiple notices found for pn_id=' . $pn_id . ': ' . print_r($notice, true));
//         }
//         $notice = !empty($notice) ? array_shift($notice) : null;
//     }

//     // Convert notice to array if it's an object
//     if (is_object($notice)) {
//         $notice = (array) $notice;
//     }

//     // Validate notice
//     if (!is_array($notice) || !isset($notice['pn_id']) || !isset($notice['news_id'])) {
//         log_message('error', 'Invalid or missing notice data for pn_id=' . $pn_id);
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Invalid or missing notice data'
//         ]);
//         return;
//     }

//     // Log processed notice
//     log_message('debug', 'Processed notice for pn_id=' . $pn_id . ': ' . print_r($notice, true));

//     // Fetch newspaper name (only active newspapers)
//     $news_id = $notice['news_id'];
//     log_message('debug', 'Attempting to fetch newspaper for news_id=' . $news_id);

//     // Query the tbl_newspaper table
//     $news = $this->Mainmodel->getdata('tbl_newspaper', ['news_id' => $news_id, 'nt_status' => 1], true);
//     log_message('debug', 'Newspaper query result for news_id=' . $news_id . ': ' . print_r($news, true));

//     // Assign newspaper name
//     $news_name = 'N/A';
//     if (!empty($news)) {
//         if (is_array($news)) {
//             $news = reset($news);
//             if (is_object($news)) {
//                 $news = (array) $news;
//             }
//             if (isset($news['name'])) {
//                 $news_name = $news['name'];
//             } else {
//                 log_message('error', 'Newspaper name field missing in array data for news_id=' . $news_id . ': ' . print_r($news, true));
//             }
//         } elseif (is_object($news)) {
//             $news = (array) $news;
//             if (isset($news['name'])) {
//                 $news_name = $news['name'];
//             } else {
//                 log_message('error', 'Newspaper name field missing in object data for news_id=' . $news_id . ': ' . print_r($news, true));
//             }
//         } else {
//             log_message('error', 'Unexpected newspaper data format for news_id=' . $news_id . ': ' . print_r($news, true));
//         }
//     } else {
//         log_message('error', 'No active newspaper found for news_id=' . $news_id . ' with nt_status=1');
//     }

//     // Assign newspaper name to notice
//     $notice['news_name'] = $news_name;

//     // Fetch user data using email or user_id from session or input
//     $email = $this->session->userdata('userLoginEmail') ?: $input['email'] ?? null;
//     $user_id = $input['user_id'] ?? $this->session->userdata('userLoginID') ?? null;
//     $user_name = 'Customer Name'; // Default fallback
//     $user_email = null;
//     if (!$user_id && $email) {
//         $user = $this->Mainmodel->getdata('tbl_user', ['email' => $email, 'status' => 1], true);
//         if (is_array($user) && isset($user[0])) {
//             $user = $user[0];
//         }
//         $user_id = $user && isset($user['id']) ? $user['id'] : null;
//     }
//     if ($user_id) {
//         $user = $this->Mainmodel->getdata('tbl_user', ['id' => $user_id, 'status' => 1], true);
//         if (is_array($user) && isset($user[0])) {
//             $user = $user[0];
//         }
//         if ($user) {
//             $user = is_array($user) ? $user : (array)$user;
//             $user_name = $user['name'] ?? 'Customer Name';
//             $user_email = $user['email'] ?? null;
//             log_message('debug', 'User data for user_id=' . $user_id . ': ' . print_r($user, true));
//         } else {
//             log_message('error', 'No active user found for user_id=' . $user_id);
//         }
//     }
//     if (empty($user_email)) {
//         log_message('error', 'No valid user email found for user_id=' . ($user_id ?? 'none'));
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'No valid email address'
//         ]);
//         return;
//     }

//     // Get form data from session
//     $form_data = $this->session->userdata('form_data') ?: [];
//     log_message('debug', 'Form data from session: ' . print_r($form_data, true));

//     // Fetch city and state names
//     $city_name = !empty($form_data['city_name']) ? $form_data['city_name'] : 'Not specified';
//     $state_name = !empty($form_data['state_name']) ? $form_data['state_name'] : 'Not specified';

//     // Fallback to database lookup if city_name or state_name is not in form_data
//     if (empty($form_data['city_name']) && !empty($form_data['city_id'])) {
//         $city = $this->Mainmodel->getdata('tbl_city', ['cid' => $form_data['city_id']], true);
//         log_message('debug', 'City query result for city_id=' . $form_data['city_id'] . ': ' . print_r($city, true));
//         if (!empty($city)) {
//             if (is_array($city) && isset($city[0])) {
//                 $city = (array)$city[0];
//             } elseif (is_object($city)) {
//                 $city = (array)$city;
//             }
//             if (isset($city['name'])) {
//                 $city_name = $city['name'];
//             } else {
//                 log_message('error', 'City name field not found for city_id=' . $form_data['city_id']);
//             }
//         } else {
//             log_message('error', 'No city found for city_id=' . $form_data['city_id']);
//         }
//     }

//     if (empty($form_data['state_name']) && !empty($form_data['state_id'])) {
//         $state = $this->Mainmodel->getdata('tbl_state', ['st_id' => $form_data['state_id']], true);
//         log_message('debug', 'State query result for state_id=' . $form_data['state_id'] . ': ' . print_r($state, true));
//         if (!empty($state)) {
//             if (is_array($state) && isset($state[0])) {
//                 $state = (array)$state[0];
//             } elseif (is_object($state)) {
//                 $state = (array)$state;
//             }
//             if (isset($state['st_name'])) {
//                 $state_name = $state['st_name'];
//             } else {
//                 log_message('error', 'State name field not found for state_id=' . $form_data['state_id']);
//             }
//         } else {
//             log_message('error', 'No state found for state_id=' . $form_data['state_id']);
//         }
//     }

//     // Generate report ID using file-based sequence
//     $current_year = date('Y');
//     $sequence_file = FCPATH . 'application/storage/report_sequence.txt';
//     $sequence_number = 1;

//     // Ensure the storage directory exists
//     $storage_dir = FCPATH . 'application/storage/';
//     if (!is_dir($storage_dir)) {
//         mkdir($storage_dir, 0755, true);
//     }

//     // Read or initialize the sequence file
//     if (file_exists($sequence_file)) {
//         $sequence_data = file_get_contents($sequence_file);
//         $sequence_parts = explode(':', $sequence_data);
//         if (count($sequence_parts) === 2 && $sequence_parts[0] === $current_year) {
//             $sequence_number = (int)$sequence_parts[1] + 1;
//         } else {
//             $sequence_number = 1;
//         }
//     }

//     // Update the sequence file
//     file_put_contents($sequence_file, $current_year . ':' . sprintf('%04d', $sequence_number), LOCK_EX);

//     // Format report ID
//     $report_id = sprintf('PNVR-%s-%04d', $current_year, $sequence_number);

//     // Prepare data for the view
//     $data = [
//         'notice' => $notice,
//         'report_id' => $report_id,
//         'generation_date' => date('d F Y'),
//         'generation_datetime' => date('d-m-Y H:i'),
//         'user_name' => $user_name,
//         'form_data' => $form_data,
//         'city_name' => $city_name,
//         'state_name' => $state_name
//     ];

//     // Log data passed to view
//     log_message('debug', 'Data for view: ' . print_r($data, true));

//     // Get options and enable remote content
//     $options = $this->pdf->option();
//     $options->set('isRemoteEnabled', true);

//     // Load Dompdf instance with options
//     $dompdf = $this->pdf->load($options);

//     // Load the HTML content from the view
//     $html = $this->load->view('front/notice_certificate', $data, true);
//     log_message('debug', 'Generated HTML for PDF: ' . substr($html, 0, 1000));

//     // Load HTML into Dompdf
//     $dompdf->loadHtml($html);
//     $dompdf->setPaper('A4', 'portrait');
//     try {
//         $dompdf->render();
//     } catch (Exception $e) {
//         log_message('error', 'Dompdf rendering failed: ' . $e->getMessage());
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Failed to generate PDF: ' . $e->getMessage()
//         ]);
//         return;
//     }

//     // Save PDF file
//     $output = $dompdf->output();
//     if (empty($output)) {
//         log_message('error', 'Dompdf generated empty PDF output');
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Failed to generate PDF: Empty output'
//         ]);
//         return;
//     }
//     $file_path = 'Uploads/certificates/certificate_' . $pn_id . '_' . time() . '.pdf';
//     if (!file_put_contents($file_path, $output)) {
//         log_message('error', 'Failed to save PDF to ' . $file_path);
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Failed to save PDF'
//         ]);
//         return;
//     }

//     // Save certificate data
//     $property_address = !empty($notice['address']) ? $notice['address'] : 
//                        (!empty($form_data['address']) ? $form_data['address'] : 
//                        (!empty($form_data['city_name']) && !empty($form_data['state_name']) ? $form_data['city_name'] . ', ' . $form_data['state_name'] : ''));
//     $plot_no = !empty($form_data['plot_no']) ? $form_data['plot_no'] : (!empty($notice['plot_no']) ? $notice['plot_no'] : 'N/A');

//     $certificate_data = [
//         'user_id'          => $user_id,
//         'certificate_type' => 'Public Notice Verification',
//         'certificate_name' => $report_id,
//         'file_path'        => $file_path,
//         'created_at'       => date('Y-m-d H:i:s'),
//         'report_id'        => $report_id,
//         'property_address' => $property_address,
//         'plot_no'          => $plot_no
//     ];
//     $this->Mainmodel->save_user_certificate($certificate_data);

//     // Send email using PHPMailer_Lib
//     $email_data = [
//         'toid' => $user_email,
//         'name' => $user_name,
//         'subject' => 'Your Public Notice Verification Report is Ready',
//         'message' => '<p>Dear ' . $user_name . ',</p>
//                   <p>Thank you for choosing Proclee.com – India’s trusted platform for smarter, safer property decisions.</p>
//                   <p>We’re happy to share that your Public Notice Verification Report is ready.</p>
//                   <p>
//                 <a href="' . base_url($file_path) . '" 
//                    style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold;">
//                    📄 Download Public Notice Report (PDF)
//                 </a>
//               </p>
//                   <p><strong>But why stop at just one layer of verification?</strong><br>
//                      Unlock More. Stay Safe. Verify All.</p>
//                   <p>At Proclee.com, we go beyond the surface to protect your property investment from legal risks and hidden claims. With just one click, you can now verify:</p>
//                   <ul>
//                       <li>✅ RERA Project Approvals</li>
//                       <li>✅ Town & Country Planning (TNCP) Records</li>
//                       <li>✅ Court Case Checks (Civil)</li>
//                       <li>✅ Auction / Bank Mortgage Notices</li>
//                       <li>✅ Govt. Property Attachment</li>
//                   </ul>
//                   <p>Or get the Comprehensive Property Verification Report – Everything you need to know, in one professionally prepared file.</p>
//                   <p><em>"A home is forever. So should be your peace of mind."</em></p>
//                   <p>Before you buy, invest, or loan, let Proclee verify what matters most.</p>
//                   <p>Save time. Avoid fraud. Be future-ready.</p>'
//     ];

//     $email_result = $this->phpmailer_lib->sendmailfun($email_data);

//     if ($email_result === true) {
//         log_message('info', 'Certificate email sent successfully to ' . $user_email);

//         // Update tbl_paid_data_publicnotice to set generated_report = 'yes'
//         $update_data = [
//             'generated_report' => 'yes'
//         ];
//         $where = [
//             'user_id' => $user_id,
//             'publicnotice_id' => $pn_id
//         ];
//         $update_result = $this->Mainmodel->update('tbl_paid_data_publicnotice', $update_data, $where);
//         if ($update_result) {
//             log_message('info', 'Successfully updated generated_report to "yes" for user_id=' . $user_id . ' and publicnotice_id=' . $pn_id);
//         } else {
//             log_message('error', 'Failed to update generated_report for user_id=' . $user_id . ' and publicnotice_id=' . $pn_id);
//         }
//     } else {
//         log_message('error', 'Failed to send certificate email to ' . $user_email . ': ' . $email_result);
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Failed to send email: ' . $email_result
//         ]);
//         return;
//     }

//     // Clear session data
//     $this->session->unset_userdata('form_data');

//     // Respond with download URL
//     echo json_encode([
//         'status' => 'success',
//         'download_url' => base_url($file_path),
//         'report_id' => $report_id
//     ]);
// }


public function generate_certificate_pdf()
{
    // Load libraries
    $this->load->library('pdf');
    $this->load->library('PHPMailer_Lib');

    // Get input
    $input = json_decode(file_get_contents('php://input'), true);
    $pn_id = $input['pn_id'] ?? $this->input->post('pn_id') ?? null;

    if (empty($pn_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid notice ID']);
        return;
    }

    // Fetch notice
    $notice_data = $this->Mainmodel->getdata('tbl_public_notice', ['pn_id' => $pn_id, 'delete_status' => 2]);
    if (empty($notice_data)) {
        echo json_encode(['status' => 'error', 'message' => 'Notice not found']);
        return;
    }
    $notice = (array)$notice_data[0];

    // User info
    $email      = $this->session->userdata('userLoginEmail') ?: ($input['email'] ?? null);
    $user_id    = $input['user_id'] ?? $this->session->userdata('userLoginID') ?? null;
    $user_name  = 'Customer';
    $user_email = null;
    $property_address = $notice['address'] ?? '';

    if ($user_id) {
        $user = $this->Mainmodel->getdata('tbl_user', ['id' => $user_id, 'status' => 1]);
        if (!empty($user)) {
            $user = (array)$user[0];
            $user_name  = $user['name'] ?? $user_name;
            $user_email = $user['email'] ?? null;
        }
    }

    if (empty($user_email) && $email) {
        $user = $this->Mainmodel->getdata('tbl_user', ['email' => $email, 'status' => 1]);
        if (!empty($user)) {
            $user = (array)$user[0];
            $user_id    = $user['id'] ?? $user_id;
            $user_name  = $user['name'] ?? $user_name;
            $user_email = $user['email'] ?? null;
        }
    }

    if (empty($user_email)) {
        echo json_encode(['status' => 'error', 'message' => 'No valid user email']);
        return;
    }

    // Form data
    $form_data  = $this->session->userdata('form_data') ?: [];
    $city_name  = $form_data['city_name'] ?? 'Not specified';
    $state_name = $form_data['state_name'] ?? 'Not specified';

    // Generate Report ID
    $current_year    = date('Y');
    $sequence_file   = FCPATH . 'application/storage/report_sequence.txt';
    $sequence_number = 1;

    if (file_exists($sequence_file)) {
        $sequence_data = file_get_contents($sequence_file);
        $parts = explode(':', $sequence_data);
        if (count($parts) == 2 && $parts[0] == $current_year) {
            $sequence_number = (int)$parts[1] + 1;
        }
    }
    file_put_contents($sequence_file, $current_year . ':' . sprintf('%04d', $sequence_number));
    $report_id = sprintf('PNVR-%s-%04d', $current_year, $sequence_number);

    // Category to nt_id mapping
    $category_ntid_map = [
        'Dispute Notice'           => 25,
        'Sale / Purchase Notice'   => 58,
        'Document Lost & Found'    => 26,
        'Mortgage Notice'          => 52,
        'Possession Notice'        => 53,
        'Power of Attorney Notice' => 56,
        'Nomination Notice'        => 100,
        'Other Notice'             => 59
    ];

    // Collect related notices
   $related = $this->Mainmodel->getdata('tbl_public_notice', [
    'plot_no'      => $notice['plot_no'],
    'khasra_no'    => $notice['khasra_no'],
    'colony_name'  => $notice['colony_name'],
    'district'     => $notice['district'],
    'town'         => $notice['town'],        // 🟢 Added this   // 🟢 Optional but helpful
    'delete_status'=> 2
]);


    // Verification results
    $verification_results = [];
    foreach ($category_ntid_map as $cat => $nt_id) {
        $matches = [];
        if (!empty($related)) {
            foreach ($related as $row) {
                $row = (array)$row;
                if (isset($row['nt_id']) && (int)$row['nt_id'] === $nt_id) {
                    $notice_img = !empty($row['pn_img']) ? base_url('allimgs/legalServices/publicNotice/notice/' . $row['pn_img']) : '';
                    $full_img   = !empty($row['full_img']) ? base_url('allimgs/legalServices/publicNotice/fullimg/' . $row['full_img']) : '';

                    $matches[] = [
                        'publish_date' => $row['publish_date'] ?? '',
                        'newspaper'    => $this->get_newspaper_name($row['news_id']),
                        'advocate'     => $row['advo_name'] ?? '',
                        'contact'      => $row['advo_cno'] ?? '',
                        'pn_img'       => $row['pn_img'] ?? '',
                        'full_img'     => $row['full_img'] ?? '',
                        'notice_image' => $notice_img,
                        'full_image'   => $full_img
                    ];
                }
            }
        }

        if (!empty($matches)) {
            $verification_results[] = [
                'category' => $cat,
                'status'   => 'Found',
                'details'  => $matches
            ];
        } else {
            $verification_results[] = [
                'category' => $cat,
                'status'   => 'Not Found',
                'details'  => []
            ];
        }
    }

    usort($verification_results, function($a, $b) {
        if ($a['status'] === $b['status']) return 0;
        return ($a['status'] === 'Found') ? -1 : 1;
    });

    // Prepare data for view
    $data = [
        'verification_results' => $verification_results,
        'report_id'            => $report_id,
        'generation_date'      => date('d F Y'),
        'user_name'            => $user_name,
        'form_data'            => $form_data,
        'city_name'            => $city_name,
        'state_name'           => $state_name,
        'property_address'     => $property_address
    ];

    // Generate PDF
    $options = $this->pdf->option();
    $options->set('isRemoteEnabled', true);
    $dompdf = $this->pdf->load($options);
    $html   = $this->load->view('front/notice_certificate', $data, true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $file_path = 'Uploads/certificates/certificate_' . $pn_id . '_' . time() . '.pdf';
    if (!is_dir('Uploads/certificates')) {
        mkdir('Uploads/certificates', 0777, true);
    }
    file_put_contents($file_path, $dompdf->output());

    // Save certificate in DB
    $property_address = $notice['address'] ?? ($form_data['address'] ?? '');
    $plot_no          = $form_data['plot_no'] ?? ($notice['plot_no'] ?? '');
    $this->Mainmodel->save_user_certificate([
        'user_id'          => $user_id,
        'certificate_type' => 'Public Notice Verification',
        'certificate_name' => $report_id,
        'file_path'        => $file_path,
        'created_at'       => date('Y-m-d H:i:s'),
        'report_id'        => $report_id,
        'property_address' => $property_address,
        'plot_no'          => $plot_no
    ]);

    // Email section
    $email_data = [
        'toid'    => $user_email,
        'name'    => $user_name,
        'subject' => 'Your Public Notice Verification Report is Ready',
        'message' => '<p>Dear ' . $user_name . ',</p>
                      <p>Thank you for choosing Proclee.com – India’s trusted platform for smarter, safer property decisions.</p>
                      <p>We’re happy to share that your Public Notice Verification Report is ready.</p>
                      <p>
                        <a href="' . base_url($file_path) . '" 
                           style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold;">
                           📄 Download Public Notice Report (PDF)
                        </a>
                      </p>
                      <p><strong>But why stop at just one layer of verification?</strong><br>
                         Unlock More. Stay Safe. Verify All.</p>
                      <p>At Proclee.com, we go beyond the surface to protect your property investment from legal risks and hidden claims. With just one click, you can now verify:</p>
                      <ul>
                          <li>✅ RERA Project Approvals</li>
                          <li>✅ Town & Country Planning (TNCP) Records</li>
                          <li>✅ Court Case Checks (Civil)</li>
                          <li>✅ Auction / Bank Mortgage Notices</li>
                          <li>✅ Govt. Property Attachment</li>
                      </ul>
                      <p>Or get the Comprehensive Property Verification Report – Everything you need to know, in one professionally prepared file.</p>
                      <p><em>"A home is forever. So should be your peace of mind."</em></p>
                      <p>Before you buy, invest, or loan, let Proclee verify what matters most.</p>
                      <p>Save time. Avoid fraud. Be future-ready.</p>'
    ];
       $email_result = $this->phpmailer_lib->sendmailfun($email_data);

    if ($email_result === true) {
        log_message('info', 'Certificate email sent successfully to ' . $user_email);

        // Update tbl_paid_data_publicnotice to set generated_report = 'yes'
        $update_data = [
            'generated_report' => 'yes'
        ];
        $where = [
            'user_id' => $user_id,
            'publicnotice_id' => $pn_id
        ];
        $update_result = $this->Mainmodel->update('tbl_paid_data_publicnotice', $update_data, $where);
        if ($update_result) {
            log_message('info', 'Successfully updated generated_report to "yes" for user_id=' . $user_id . ' and publicnotice_id=' . $pn_id);
        } else {
            log_message('error', 'Failed to update generated_report for user_id=' . $user_id . ' and publicnotice_id=' . $pn_id);
        }
    } else {
        log_message('error', 'Failed to send certificate email to ' . $user_email . ': ' . $email_result);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to send email: ' . $email_result
        ]);
        return;
    }


    $this->session->unset_userdata('form_data');

    echo json_encode([
        'status'        => 'success',
        'download_url'  => base_url($file_path),
        'report_id'     => $report_id,
        'images'        => array_reduce($verification_results, function($carry, $item) {
            foreach ($item['details'] as $d) {
                if (!empty($d['notice_image']) || !empty($d['full_image'])) {
                    $carry[] = [
                        'notice_image' => $d['notice_image'],
                        'full_image'   => $d['full_image']
                    ];
                }
            }
            return $carry;
        }, [])
    ]);
}
public function generate_certificate_pdf_api()
{
    // Load libraries
    $this->load->library('pdf');
    $this->load->library('PHPMailer_Lib');

    // Parse JSON input
    $raw_input = file_get_contents('php://input');
    $input = json_decode($raw_input, true);
    log_message('debug', 'Raw Input: ' . $raw_input);
    log_message('debug', 'Parsed Input: ' . print_r($input, true));

    // Get pn_id and user_id
    $pn_id = $input['pn_id'] ?? $this->input->post('pn_id') ?? null;
    $user_id = $input['user_id'] ?? $this->session->userdata('userLoginID') ?? null;
    $input_email = $input['email'] ?? null;

    if (empty($pn_id)) {
        log_message('error', 'Invalid notice ID provided');
        echo json_encode(['status' => 'error', 'message' => 'Invalid notice ID']);
        return;
    }

    // --- PAYMENT HANDLING (Signature verification removed) ---
    $razorpay_payment_id = $input['razorpay_payment_id'] ?? $this->input->post('razorpay_payment_id') ?? null;
    $razorpay_order_id = $input['razorpay_order_id'] ?? $this->input->post('razorpay_order_id') ?? null;
    $amount = $input['amount'] ?? $this->input->post('amount') ?? 0;

    $payment_verified = false;
    $save_payment_row = false;

    // Fetch user details if available
    $user = null;
    if ($user_id) {
        $user = $this->Mainmodel->getdata('tbl_user', ['id' => $user_id], true);
        if (is_array($user) && isset($user[0])) $user = $user[0];
        if ($user && is_object($user)) $user = (array)$user;
    } elseif ($input_email) {
        $found = $this->Mainmodel->getdata('tbl_user', ['email' => $input_email, 'status' => 1], true);
        if (is_array($found) && isset($found[0])) $found = $found[0];
        if ($found) {
            $found = is_object($found) ? (array)$found : $found;
            $user_id = $found['id'] ?? $user_id;
            $user = $found;
        }
    }

    // Check if already paid
    if ($user_id) {
        $existing_paid = $this->Mainmodel->gettablerow('tbl_paid_data_publicnotice', [
            'user_id' => $user_id,
            'publicnotice_id' => $pn_id,
            'status' => 1
        ]);
    } else {
        $existing_paid = false;
    }

    if ($existing_paid) {
        $payment_verified = true;
        log_message('info', 'User already unlocked this public notice: user_id=' . ($user_id ?? 'null') . ' pn_id=' . $pn_id);
    } else {
        // Assume payment valid if IDs exist (signature skipped)
        if (!empty($razorpay_payment_id) && !empty($razorpay_order_id)) {
            $payment_verified = true;
            $save_payment_row = true;
            log_message('info', 'Payment assumed verified (signature skipped) for order_id=' . $razorpay_order_id);
        } else {
            log_message('info', 'Payment required for pn_id=' . $pn_id . ' user_id=' . ($user_id ?? 'none'));
            echo json_encode([
                'status' => 'payment_required',
                'message' => 'Please complete payment before generating this report.'
            ]);
            return;
        }
    }

    // Save payment records if new
    if ($payment_verified && $save_payment_row) {
        if (empty($user) && $user_id) {
            $user = $this->Mainmodel->getdata('tbl_user', ['id' => $user_id], true);
            if (is_array($user) && isset($user[0])) $user = $user[0];
            if ($user && is_object($user)) $user = (array)$user;
        }

        $user_name = isset($user['name']) && !empty($user['name']) ? $user['name'] : 'Customer Name';
        $user_mobile = isset($user['mobile']) ? trim($user['mobile']) : '';

        $service_data = [
            'category_id' => 9,
            'sub_category_id' => null,
            's_id' => $pn_id,
            'order_id' => $razorpay_order_id,
            'payment_id' => $razorpay_payment_id,
            'user_id' => $user_id ?? null,
            'name' => $user_name,
            'mobile' => $user_mobile,
            'amount' => (float)$amount,
            'status' => 1,
            'payment_status' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $this->Mainmodel->insert('tbl_service_payment', $service_data);

        $exists = $this->Mainmodel->gettablerow('tbl_paid_data_publicnotice', [
            'user_id' => $user_id,
            'publicnotice_id' => $pn_id
        ]);

        if (!$exists) {
            $paid_data = [
                'user_id' => $user_id,
                'publicnotice_id' => $pn_id,
                'payment_status' => 1,
                'status' => 1,
                'generated_report' => 'null',
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->Mainmodel->insert('tbl_paid_data_publicnotice', $paid_data);
        }
    }

    // =====================
    // OLD LOGIC STARTS HERE
    // =====================

    // Fetch notice
    $notice_data = $this->Mainmodel->getdata('tbl_public_notice', ['pn_id' => $pn_id, 'delete_status' => 2]);
    if (empty($notice_data)) {
        echo json_encode(['status' => 'error', 'message' => 'Notice not found']);
        return;
    }
    $notice = (array)$notice_data[0];
    $property_address = $notice['address'] ?? '';

    // User email resolution
    $email = $this->session->userdata('userLoginEmail') ?: ($input['email'] ?? null);
    $user_name = $user['name'] ?? 'Customer';
    $user_email = $user['email'] ?? $email;

    if (empty($user_email)) {
        echo json_encode(['status' => 'error', 'message' => 'No valid user email']);
        return;
    }

    // Form data
   $form_data['plot_no']     = $input['plot_no']     ?? ($form_data['plot_no']     ?? '');
$form_data['city_name']   = $input['city_name']   ?? ($form_data['city_name']   ?? 'Not specified');
$form_data['state_name']  = $input['state_name']  ?? ($form_data['state_name']  ?? 'Not specified');

$city_name  = $form_data['city_name'];
$state_name = $form_data['state_name'];

    // Generate Report ID
    $current_year = date('Y');
    $sequence_file = FCPATH . 'application/storage/report_sequence.txt';
    $sequence_number = 1;

    if (!is_dir(FCPATH . 'application/storage/')) {
        mkdir(FCPATH . 'application/storage/', 0755, true);
    }

    if (file_exists($sequence_file)) {
        $sequence_data = file_get_contents($sequence_file);
        $parts = explode(':', $sequence_data);
        if (count($parts) == 2 && $parts[0] == $current_year) {
            $sequence_number = (int)$parts[1] + 1;
        }
    }
    file_put_contents($sequence_file, $current_year . ':' . sprintf('%04d', $sequence_number), LOCK_EX);
    $report_id = sprintf('PNVR-%s-%04d', $current_year, $sequence_number);

    // Category to nt_id mapping
    $category_ntid_map = [
        'Dispute Notice'           => 25,
        'Sale / Purchase Notice'   => 58,
        'Document Lost & Found'    => 26,
        'Mortgage Notice'          => 52,
        'Possession Notice'        => 53,
        'Power of Attorney Notice' => 56,
        'Nomination Notice'        => 100,
        'Other Notice'             => 59
    ];

$related = $this->Mainmodel->getdata('tbl_public_notice', [
    'plot_no'      => $notice['plot_no'],
    'khasra_no'    => $notice['khasra_no'],
    'colony_name'  => $notice['colony_name'],
    'district'     => $notice['district'],
    'town'         => $notice['town'],        // 🟢 Added this   // 🟢 Optional but helpful
    'delete_status'=> 2
]);

    // Verification results
    $verification_results = [];
    foreach ($category_ntid_map as $cat => $nt_id) {
        $matches = [];
        if (!empty($related)) {
            foreach ($related as $row) {
                $row = (array)$row;
                if (isset($row['nt_id']) && (int)$row['nt_id'] === $nt_id) {
                    $notice_img = !empty($row['pn_img']) ? base_url('allimgs/legalServices/publicNotice/notice/' . $row['pn_img']) : '';
                    $full_img   = !empty($row['full_img']) ? base_url('allimgs/legalServices/publicNotice/fullimg/' . $row['full_img']) : '';

                    $matches[] = [
                        'publish_date' => $row['publish_date'] ?? '',
                        'newspaper'    => $this->get_newspaper_name($row['news_id']),
                        'advocate'     => $row['advo_name'] ?? '',
                        'contact'      => $row['advo_cno'] ?? '',
                        'notice_image' => $notice_img,
                        'full_image'   => $full_img
                    ];
                }
            }
        }

        $verification_results[] = [
            'category' => $cat,
            'status'   => empty($matches) ? 'Not Found' : 'Found',
            'details'  => $matches
        ];
    }

    usort($verification_results, function($a, $b) {
        return ($a['status'] === 'Found' && $b['status'] === 'Not Found') ? -1 : 1;
    });

    // Prepare data for PDF
    $data = [
        'verification_results' => $verification_results,
        'report_id'            => $report_id,
        'generation_date'      => date('d F Y'),
        'user_name'            => $user_name,
        'form_data'            => $form_data,
        'city_name'            => $city_name,
        'state_name'           => $state_name,
        'property_address'     => $property_address,
        'plot_no'      => $form_data['plot_no'],
    // 'khasra_no'    => $form_data['khasra_no'],
    // 'colony_name'  => $form_data['colony_name'],

    ];

    // Generate PDF
    $options = $this->pdf->option();
    $options->set('isRemoteEnabled', true);
    $dompdf = $this->pdf->load($options);
    $html   = $this->load->view('front/notice_certificate', $data, true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $file_path = 'Uploads/certificates/certificate_' . $pn_id . '_' . time() . '.pdf';
    if (!is_dir('Uploads/certificates')) {
        mkdir('Uploads/certificates', 0777, true);
    }
    file_put_contents($file_path, $dompdf->output());

    // Save certificate in DB
    $plot_no = $form_data['plot_no'] ?? ($notice['plot_no'] ?? '');
    $this->Mainmodel->save_user_certificate([
        'user_id'          => $user_id,
        'certificate_type' => 'Public Notice Verification',
        'certificate_name' => $report_id,
        'file_path'        => $file_path,
        'created_at'       => date('Y-m-d H:i:s'),
        'report_id'        => $report_id,
        'property_address' => $property_address,
        'plot_no'          => $plot_no
    ]);

    // Email section (restored full version)
    $email_data = [
        'toid'    => $user_email,
        'name'    => $user_name,
        'subject' => 'Your Public Notice Verification Report is Ready',
        'message' => '<p>Dear ' . $user_name . ',</p>
                      <p>Thank you for choosing Proclee.com – India’s trusted platform for smarter, safer property decisions.</p>
                      <p>Your Public Notice Verification Report is ready.</p>
                      <p>
                        <a href="' . base_url($file_path) . '" 
                           style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold;">
                           📄 Download Public Notice Report (PDF)
                        </a>
                      </p>
                      <p><strong>But why stop at just one layer of verification?</strong><br>
                         Unlock More. Stay Safe. Verify All.</p>
                      <p>At Proclee.com, we go beyond the surface to protect your property investment from legal risks and hidden claims. With just one click, you can now verify:</p>
                      <ul>
                          <li>✅ RERA Project Approvals</li>
                          <li>✅ Town & Country Planning (TNCP) Records</li>
                          <li>✅ Court Case Checks (Civil)</li>
                          <li>✅ Auction / Bank Mortgage Notices</li>
                          <li>✅ Govt. Property Attachment</li>
                      </ul>
                      <p><em>"A home is forever. So should be your peace of mind."</em></p>'
    ];

    $email_result = $this->phpmailer_lib->sendmailfun($email_data);

    if ($email_result === true) {
        $this->Mainmodel->update('tbl_paid_data_publicnotice', ['generated_report' => 'yes'], ['user_id' => $user_id, 'publicnotice_id' => $pn_id]);
    }

    $this->session->unset_userdata('form_data');

    echo json_encode([
        'status' => true,
        'download_url' => base_url($file_path),
        'report_id' => $report_id,
        'images' => array_reduce($verification_results, function($carry, $item) {
            foreach ($item['details'] as $d) {
                if (!empty($d['notice_image']) || !empty($d['full_image'])) {
                    $carry[] = [
                        'notice_image' => $d['notice_image'],
                        'full_image'   => $d['full_image']
                    ];
                }
            }
            return $carry;
        }, [])
    ]);
}


private function get_newspaper_name($news_id)
{
    $news = $this->Mainmodel->getdata('tbl_newspaper', ['news_id' => $news_id, 'nt_status' => 1]);
    if (!empty($news)) {
        $news = (array)$news[0];
        return $news['name'] ?? 'N/A';
    }
    return 'N/A';
}

public function generate_courtcase_certificate()
{
    // Parse JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    log_message('debug', 'Raw Input: ' . file_get_contents('php://input'));
    log_message('debug', 'Parsed Input: ' . print_r($input, true));

    // Get case_id, customer_input, and user_id from input or session
    $case_id = $input['case_id'] ?? $this->input->post('case_id') ?? null;
    $customer_input = $input['customer_input'] ?? $this->input->post('customer_input') ?? [];
    $email = $this->session->userdata('userLoginEmail') ?: $input['email'] ?? null;
    $user_id = $input['user_id'] ?? $this->session->userdata('userLoginID') ?? null;

    // Debug: Log session and input values
    log_message('debug', 'Session userLoginEmail: ' . ($this->session->userdata('userLoginEmail') ?? 'not set'));
    log_message('debug', 'Session userLoginID: ' . ($this->session->userdata('userLoginID') ?? 'not set'));
    log_message('debug', 'Input email: ' . ($email ?? 'not set'));
    log_message('debug', 'Input user_id: ' . ($user_id ?? 'not set'));

    // Fetch user_id from email if needed
    $user = null;
    if (!$user_id && $email) {
        $user = $this->Mainmodel->gettablerow('tbl_user', ['email' => $email, 'status' => 1]);
        $user_id = $user && isset($user->id) ? $user->id : null;
        log_message('debug', 'User query result for email=' . ($email ?? 'none') . ': ' . print_r($user, true));
    }

    // Debug: Log customer_input to verify plot_no
    log_message('debug', 'Customer Input: ' . print_r($customer_input, true));

    if (empty($case_id) || empty($user_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid Case ID or User not logged in']);
        return;
    }

    // Fetch the case from the database
    $case = $this->Mainmodel->gettablerow('tbl_property_courtcase', ['id' => $case_id]);
    if (!$case) {
        echo json_encode(['status' => 'error', 'message' => 'Case not found']);
        return;
    }

    $cases = [(array)$case];

    // Fetch city and state names
    $city_name = 'N/A';
    $state_name = 'N/A';
    if (!empty($case->city_id)) {
        $city = $this->Mainmodel->gettablerow('tbl_city', ['cid' => $case->city_id]);
        if ($city && isset($city->name)) $city_name = $city->name;
    }
    if (!empty($case->state_id)) {
        $state = $this->Mainmodel->gettablerow('tbl_state', ['st_id' => $case->state_id]);
        if ($state && isset($state->st_name)) $state_name = $state->st_name;
    }

    // Generate sequential report ID
    $current_year = date('Y');
    $sequence_file = FCPATH . 'application/storage/courtcase_report_sequence.txt';
    $sequence_number = 1;

    // Ensure the storage directory exists
    $storage_dir = FCPATH . 'application/storage/';
    if (!is_dir($storage_dir)) {
        mkdir($storage_dir, 0755, true);
    }

    // Read or initialize the sequence file
    if (file_exists($sequence_file)) {
        $sequence_data = file_get_contents($sequence_file);
        $sequence_parts = explode(':', $sequence_data);
        if (count($sequence_parts) === 2 && $sequence_parts[0] === $current_year) {
            $sequence_number = (int)$sequence_parts[1] + 1;
        }
    }

    // Update the sequence file
    file_put_contents($sequence_file, $current_year . ':' . sprintf('%04d', $sequence_number), LOCK_EX);

    // Format report ID
    $report_id = sprintf('CCVR-%s-%04d', $current_year, $sequence_number);

    // Update or insert into tbl_paid_data_courtcase
    $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_courtcase', [
        'user_id' => $user_id,
        'courtcase_id' => $case_id,
        'payment_status' => 1,
        'status' => 1
    ]);

    if (!$paid_data) {
        // Insert new record with generated_report set to 'yes'
        $this->Mainmodel->insert('tbl_paid_data_courtcase', [
            'user_id' => $user_id,
            'courtcase_id' => $case_id,
            'payment_status' => 1,
            'status' => 1,
            'generated_report' => 'yes'
        ]);
    } else {
        // Update existing record to set generated_report to 'yes'
        $this->Mainmodel->update('tbl_paid_data_courtcase', ['generated_report' => 'yes'], [
            'user_id' => $user_id,
            'courtcase_id' => $case_id
        ]);
    }

    $generation_date = date('d F Y');
    $generation_datetime = date('d-m-Y H:i');
    $user_name = $this->session->userdata('userLoginName') ?? 'Customer';

    // Get user email from session or user object
    $user_email = $this->session->userdata('userLoginEmail') ?: ($user && isset($user->email) ? $user->email : $input['email'] ?? null);
    if (empty($user_email)) {
        echo json_encode(['status' => 'error', 'message' => 'No valid email address']);
        return;
    }

    $data = [
        'cases' => $cases,
        'report_id' => $report_id,
        'generation_date' => $generation_date,
        'generation_datetime' => $generation_datetime,
        'user_name' => $user_name,
        'city_name' => $city_name,
        'state_name' => $state_name,
        'customer_input' => $customer_input
    ];

    // Load PDF library (Dompdf)
    $this->load->library('pdf');
    $options = $this->pdf->option();
    $options->set('isRemoteEnabled', true);
    $dompdf = $this->pdf->load($options);

    // Render HTML from view
    $html = $this->load->view('front/Courtcase_certificate', $data, true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    try {
        $dompdf->render();
    } catch (Exception $e) {
        log_message('error', 'Dompdf rendering failed: ' . $e->getMessage());
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to generate PDF: ' . $e->getMessage()
        ]);
        return;
    }

    // Save PDF
    $output = $dompdf->output();
    if (empty($output)) {
        log_message('error', 'Dompdf generated empty PDF output');
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to generate PDF: Empty output'
        ]);
        return;
    }
    $file_path = 'Uploads/certificates/courtcase_certificate_' . $case_id . '_' . time() . '.pdf';
    if (!is_dir('Uploads/certificates')) {
        mkdir('Uploads/certificates', 0777, true);
    }
    if (!file_put_contents($file_path, $output)) {
        log_message('error', 'Failed to save PDF to ' . $file_path);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to save PDF'
        ]);
        return;
    }

    // Get property address from case or customer input
    $property_address = '';
    if (!empty($case->property_address)) {
        $property_address = $case->property_address;
    } elseif (is_array($customer_input) && !empty($customer_input['address'])) {
        $property_address = $customer_input['address'];
    } elseif (is_array($customer_input) && !empty($customer_input['city_name']) && !empty($customer_input['state_name'])) {
        $property_address = $customer_input['city_name'] . ', ' . $customer_input['state_name'];
    }

    // Get plot number from customer input only
    $plot_no = '';
    if (is_array($customer_input) && !empty($customer_input['plot_no'])) {
        $plot_no = $customer_input['plot_no'];
    } elseif (is_object($customer_input) && !empty($customer_input->plot_no)) {
        $plot_no = $customer_input->plot_no;
    }

    // Debug: Log the plot_no value
    log_message('debug', 'Plot No for certificate: ' . $plot_no);

    $certificate_data = [
        'user_id'          => $user_id,
        'certificate_type' => 'Court Case Verification',
        'certificate_name' => $report_id,
        'file_path'        => $file_path,
        'created_at'       => date('Y-m-d H:i:s'),
        'report_id'        => $report_id,
        'property_address' => $property_address,
        'plot_no'          => $plot_no
    ];
    $this->Mainmodel->save_user_certificate($certificate_data);

    // Send email using PHPMailer_Lib
    $this->load->library('PHPMailer_Lib');
    $email_data = [
        'toid' => $user_email,
        'name' => $user_name,
        'subject' => 'Your Court Case Verification Report is Ready',
        'message' => '<p>Dear ' . $user_name . ',</p>
                  <p>Thank you for choosing Proclee.com – India’s trusted platform for smarter, safer property decisions.</p>
                  <p>We’re happy to share that your Court Case Verification Report is ready.</p>
                  <p>
                <a href="' . base_url($file_path) . '" 
                   style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold;">
                   📄 Download Court Case Report (PDF)
                </a>
              </p>
                  <p><strong>But why stop at just one layer of verification?</strong><br>
                     Unlock More. Stay Safe. Verify All.</p>
                  <p>At Proclee.com, we go beyond the surface to protect your property investment from legal risks and hidden claims. With just one click, you can now verify:</p>
                  <ul>
                      <li>✅ RERA Project Approvals</li>
                      <li>✅ Town & Country Planning (TNCP) Records</li>
                      <li>✅ Public Notice</li>
                      <li>✅ Auction / Bank Mortgage Notices</li>
                      <li>✅ Govt. Valley Attachment</li>
                  </ul>
                  <p>Or get the Comprehensive Property Verification Report – Everything you need to know, in one professionally prepared file.</p>
                  <p><em>"A home is forever. So should be your peace of mind."</em></p>
                  <p>Before you buy, invest, or loan, let Proclee verify what matters most.</p>
                  <p>Save time. Avoid fraud. Be future-ready.</p>'
    ];
    $email_result = $this->phpmailer_lib->sendmailfun($email_data);

    if ($email_result === true) {
        log_message('info', 'Courtcase certificate email sent successfully to ' . $user_email);
    } else {
        log_message('error', 'Failed to send courtcase certificate email to ' . $user_email . ': ' . $email_result);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to send email: ' . $email_result
        ]);
        return;
    }
     $notice_image = !empty($case->pn_img)
    ? base_url('allimgs/legalServices/courtNotice/' . $case->pn_img)
    : '';

    echo json_encode([
        'status' => 'success',
        'download_url' => base_url($file_path),
        'report_id' => $report_id,
        'notice_image' => $notice_image,
    ]);
}

public function generate_courtcase_certificate_api()
{
    // Load libraries
    $this->load->library('pdf');
    $this->load->library('PHPMailer_Lib');

    // Parse JSON input
    $raw_input = file_get_contents('php://input');
    $input = json_decode($raw_input, true);
    log_message('debug', 'Raw Input: ' . $raw_input);
    log_message('debug', 'Parsed Input: ' . print_r($input, true));

    // Get case_id, customer_input, and user_id from input or session
    $case_id = $input['case_id'] ?? $this->input->post('case_id') ?? null;
    $customer_input = $input['customer_input'] ?? $this->input->post('customer_input') ?? [];
    $email = $this->session->userdata('userLoginEmail') ?: $input['email'] ?? null;
    $user_id = $input['user_id'] ?? $this->session->userdata('userLoginID') ?? null;

    // Payment-related input
    $razorpay_payment_id = $input['razorpay_payment_id'] ?? $this->input->post('razorpay_payment_id') ?? null;
    $razorpay_order_id = $input['razorpay_order_id'] ?? $this->input->post('razorpay_order_id') ?? null;
    $amount = $input['amount'] ?? $this->input->post('amount') ?? 0;

    // Payment logic flags
    $payment_verified = false;
    $save_payment_row = false;

    // Fetch user from DB if needed
    $user = null;
    if ($user_id) {
        $user = $this->Mainmodel->getdata('tbl_user', ['id' => $user_id], true);
        if (is_array($user) && isset($user[0])) $user = $user[0];
        if ($user && is_object($user)) $user = (array)$user;
    } elseif ($email) {
        $found = $this->Mainmodel->getdata('tbl_user', ['email' => $email, 'status' => 1], true);
        if (is_array($found) && isset($found[0])) $found = $found[0];
        if ($found) {
            $found = is_object($found) ? (array)$found : $found;
            $user_id = $found['id'] ?? $user_id;
            $user = $found;
        }
    }

    // Validate inputs
    if (empty($case_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid Case ID']);
        return;
    }

    // Check if already paid
    $existing_paid = $user_id ? $this->Mainmodel->gettablerow('tbl_paid_data_courtcase', [
        'user_id' => $user_id,
        'courtcase_id' => $case_id,
        'status' => 1
    ]) : false;

    if ($existing_paid) {
        $payment_verified = true;
        log_message('info', 'User already unlocked this courtcase: user_id=' . $user_id . ' case_id=' . $case_id);
    } else {
        if (!empty($razorpay_payment_id) && !empty($razorpay_order_id)) {
            $payment_verified = true;
            $save_payment_row = true;
            log_message('info', 'Payment assumed verified (signature skipped) for order_id=' . $razorpay_order_id);
        } else {
            echo json_encode(['status' => 'payment_required', 'message' => 'Please complete payment before generating this report.']);
            return;
        }
    }

    // Save payment details if new
    if ($payment_verified && $save_payment_row) {
        if (empty($user) && $user_id) {
            $user = $this->Mainmodel->getdata('tbl_user', ['id' => $user_id], true);
            if (is_array($user) && isset($user[0])) $user = $user[0];
            if ($user && is_object($user)) $user = (array)$user;
        }

        $user_name = $user['name'] ?? 'Customer Name';
        $user_mobile = $user['mobile'] ?? '';

        // Insert into service payment
        $service_data = [
            'category_id' => 8, // (Different from Public Notice)
            'sub_category_id' => null,
            's_id' => $case_id,
            'order_id' => $razorpay_order_id,
            'payment_id' => $razorpay_payment_id,
            'user_id' => $user_id,
            'name' => $user_name,
            'mobile' => $user_mobile,
            'amount' => (float)$amount,
            'status' => 1,
            'payment_status' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $this->Mainmodel->insert('tbl_service_payment', $service_data);

        // Add to tbl_paid_data_courtcase
        $exists = $this->Mainmodel->gettablerow('tbl_paid_data_courtcase', [
            'user_id' => $user_id,
            'courtcase_id' => $case_id
        ]);

        if (!$exists) {
            $paid_data = [
                'user_id' => $user_id,
                'courtcase_id' => $case_id,
                'payment_status' => 1,
                'status' => 1,
                'generated_report' => null,
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->Mainmodel->insert('tbl_paid_data_courtcase', $paid_data);
        }
    }

    // Fetch case
    $case = $this->Mainmodel->gettablerow('tbl_property_courtcase', ['id' => $case_id]);
    if (!$case) {
        echo json_encode(['status' => 'error', 'message' => 'Case not found']);
        return;
    }
    $cases = [(array)$case];

    // City/state name resolution
    $city_name = 'N/A';
    $state_name = 'N/A';
    if (!empty($case->city_id)) {
        $city = $this->Mainmodel->gettablerow('tbl_city', ['cid' => $case->city_id]);
        if ($city && isset($city->name)) $city_name = $city->name;
    }
    if (!empty($case->state_id)) {
        $state = $this->Mainmodel->gettablerow('tbl_state', ['st_id' => $case->state_id]);
        if ($state && isset($state->st_name)) $state_name = $state->st_name;
    }

    // Report ID generation
    $current_year = date('Y');
    $sequence_file = FCPATH . 'application/storage/courtcase_report_sequence.txt';
    $sequence_number = 1;
    if (!is_dir(FCPATH . 'application/storage/')) {
        mkdir(FCPATH . 'application/storage/', 0755, true);
    }
    if (file_exists($sequence_file)) {
        $seq_data = file_get_contents($sequence_file);
        $parts = explode(':', $seq_data);
        if (count($parts) === 2 && $parts[0] === $current_year) {
            $sequence_number = (int)$parts[1] + 1;
        }
    }
    file_put_contents($sequence_file, $current_year . ':' . sprintf('%04d', $sequence_number), LOCK_EX);
    $report_id = sprintf('CCVR-%s-%04d', $current_year, $sequence_number);

    // Generate PDF
    $generation_date = date('d F Y');
    $generation_datetime = date('d-m-Y H:i');
    $user_name = $user['name'] ?? 'Customer';
    $user_email = $user['email'] ?? $email;
    if (empty($user_email)) {
        echo json_encode(['status' => 'error', 'message' => 'No valid email']);
        return;
    }

    $data = [
        'cases' => $cases,
        'report_id' => $report_id,
        'generation_date' => $generation_date,
        'generation_datetime' => $generation_datetime,
        'user_name' => $user_name,
        'city_name' => $city_name,
        'state_name' => $state_name,
        'customer_input' => $customer_input
    ];

    $options = $this->pdf->option();
    $options->set('isRemoteEnabled', true);
    $dompdf = $this->pdf->load($options);
    $html = $this->load->view('front/Courtcase_certificate', $data, true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $file_path = 'Uploads/certificates/courtcase_certificate_' . $case_id . '_' . time() . '.pdf';
    if (!is_dir('Uploads/certificates')) mkdir('Uploads/certificates', 0777, true);
    file_put_contents($file_path, $dompdf->output());

    // Save certificate record
    $property_address = $case->property_address ?? ($customer_input['address'] ?? '');
    $plot_no = $customer_input['plot_no'] ?? '';
    $this->Mainmodel->save_user_certificate([
        'user_id'          => $user_id,
        'certificate_type' => 'Court Case Verification',
        'certificate_name' => $report_id,
        'file_path'        => $file_path,
        'created_at'       => date('Y-m-d H:i:s'),
        'report_id'        => $report_id,
        'property_address' => $property_address,
        'plot_no'          => $plot_no
    ]);

    // =========================
    // EMAIL SECTION (same style)
    // =========================
    $email_data = [
        'toid' => $user_email,
        'name' => $user_name,
        'subject' => 'Your Court Case Verification Report is Ready',
        'message' => '<p>Dear ' . $user_name . ',</p>
            <p>Thank you for choosing Proclee.com – India’s trusted platform for smarter, safer property decisions.</p>
            <p>Your Court Case Verification Report is ready.</p>
            <p>
                <a href="' . base_url($file_path) . '" 
                   style="display:inline-block;padding:10px 20px;background-color:#007bff;color:#fff;text-decoration:none;border-radius:4px;font-weight:bold;">
                   📄 Download Court Case Report (PDF)
                </a>
            </p>
            <p><strong>But why stop at just one layer of verification?</strong><br>
            Unlock More. Stay Safe. Verify All.</p>
            <p>At Proclee.com, we go beyond the surface to protect your property investment from legal risks and hidden claims. With just one click, you can now verify:</p>
            <ul>
                <li>✅ RERA Project Approvals</li>
                <li>✅ Town & Country Planning (TNCP) Records</li>
                <li>✅ Public Notice</li>
                <li>✅ Auction / Bank Mortgage Notices</li>
                <li>✅ Govt. Property Attachment</li>
            </ul>
            <p><em>"A home is forever. So should be your peace of mind."</em></p>'
    ];
    $email_result = $this->phpmailer_lib->sendmailfun($email_data);

    if ($email_result === true) {
        $this->Mainmodel->update('tbl_paid_data_courtcase', ['generated_report' => 'yes'], [
            'user_id' => $user_id,
            'courtcase_id' => $case_id
        ]);
    }

    $notice_image = !empty($case->pn_img)
        ? base_url('allimgs/legalServices/courtNotice/' . $case->pn_img)
        : '';

    echo json_encode([
        'status' => true,
        'download_url' => base_url($file_path),
        'report_id' => $report_id,
        'notice_image' => $notice_image
    ]);
}


public function generate_tncp_certificate()
{
    // Parse JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    log_message('debug', 'Raw Input: ' . file_get_contents('php://input'));
    log_message('debug', 'Parsed Input: ' . print_r($input, true));

    // Get tncp_id, customer_input, and user_id from input or session
    $tncp_id = $input['tncp_id'] ?? $this->input->post('tncp_id') ?? null;
    $customer_input = $input['customer_input'] ?? $this->input->post('customer_input') ?? [];
    $email = $this->session->userdata('userLoginEmail') ?: $input['email'] ?? null;
    $user_id = $input['user_id'] ?? $this->session->userdata('userLoginID') ?? null;

    // Debug: Log session and input values
    log_message('debug', 'Session userLoginEmail: ' . ($this->session->userdata('userLoginEmail') ?? 'not set'));
    log_message('debug', 'Session userLoginID: ' . ($this->session->userdata('userLoginID') ?? 'not set'));
    log_message('debug', 'Input email: ' . ($email ?? 'not set'));
    log_message('debug', 'Input user_id: ' . ($user_id ?? 'not set'));

    // Fetch user_id from email if needed
    $user = null;
    if (!$user_id && $email) {
        $user = $this->Mainmodel->gettablerow('tbl_user', ['email' => $email, 'status' => 1]);
        $user_id = $user && isset($user->id) ? $user->id : null;
        log_message('debug', 'User query result for email=' . ($email ?? 'none') . ': ' . print_r($user, true));
    }

    // Debug: Log customer_input to verify plot_no
    log_message('debug', 'Customer Input: ' . print_r($customer_input, true));

    if (empty($tncp_id) || empty($user_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid TNCP ID or User not logged in']);
        return;
    }

    // Fetch the TNCP project from the database
    $project = $this->Mainmodel->gettablerow('tbl_tncp', ['id' => $tncp_id]);
    if (!$project) {
        echo json_encode(['status' => 'error', 'message' => 'Project not found']);
        return;
    }

    // Fetch city and state names
    $city_name = 'N/A';
    $state_name = 'N/A';
    if (!empty($project->city_id)) {
        $city = $this->Mainmodel->gettablerow('tbl_city', ['cid' => $project->city_id]);
        if ($city && isset($city->name)) $city_name = $city->name;
    }
    if (!empty($project->state_id)) {
        $state = $this->Mainmodel->gettablerow('tbl_state', ['st_id' => $project->state_id]);
        if ($state && isset($state->st_name)) $state_name = $state->st_name;
    }

    // Generate sequential report ID
    $current_year = date('Y');
    $sequence_file = FCPATH . 'application/storage/tncp_report_sequence.txt';
    $sequence_number = 1;
    $storage_dir = FCPATH . 'application/storage/';
    if (!is_dir($storage_dir)) {
        mkdir($storage_dir, 0755, true);
    }
    if (file_exists($sequence_file)) {
        $sequence_data = file_get_contents($sequence_file);
        $sequence_parts = explode(':', $sequence_data);
        if (count($sequence_parts) === 2 && $sequence_parts[0] === $current_year) {
            $sequence_number = (int)$sequence_parts[1] + 1;
        }
    }
    file_put_contents($sequence_file, $current_year . ':' . sprintf('%04d', $sequence_number), LOCK_EX);
    $report_id = sprintf('TNCP-%s-%04d', $current_year, $sequence_number);

    // Update or insert into tbl_paid_data_tncp
    $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_tncp', [
        'user_id' => $user_id,
        'tncp_id' => $tncp_id,
        'payment_status' => 1,
        'status' => 1
    ]);

    if (!$paid_data) {
        // Insert new record with generated_report set to 'yes'
        $this->Mainmodel->insert('tbl_paid_data_tncp', [
            'user_id' => $user_id,
            'tncp_id' => $tncp_id,
            'payment_status' => 1,
            'status' => 1,
            'generated_report' => 'yes'
        ]);
    } else {
        // Update existing record to set generated_report to 'yes'
        $this->Mainmodel->update('tbl_paid_data_tncp', ['generated_report' => 'yes'], [
            'user_id' => $user_id,
            'tncp_id' => $tncp_id
        ]);
    }

    $generation_date = date('d F Y');
    $generation_datetime = date('d-m-Y H:i');
    if (!empty($user_id)) {
    $user = $this->Mainmodel->gettablerow('tbl_user', ['id' => $user_id, 'status' => 1]);
    }
    $user_name = null;

    if (!empty($user) && !empty($user->name)) {
    $user_name = $user->name;
    log_message('debug', 'User name fetched from DB by user_id: ' . $user_name);
    }

    if (empty($user_name)) {
    $user_name = 'Customer'; // final fallback
    log_message('debug', 'Fallback user name applied: Customer');
    }

    // Get user email from session or input
    $user_email = $this->session->userdata('userLoginEmail') ?: ($user && isset($user->email) ? $user->email : $input['email'] ?? null);
    if (empty($user_email)) {
        echo json_encode(['status' => 'error', 'message' => 'No valid email address']);
        return;
    }

    $data = [
        'project' => (array)$project,
        'report_id' => $report_id,
        'generation_date' => $generation_date,
        'generation_datetime' => $generation_datetime,
        'user_name' => $user_name,
        'city_name' => $city_name,
        'state_name' => $state_name,
        'customer_input' => $customer_input
    ];

    // Load PDF library (Dompdf)
    $this->load->library('pdf');
    $options = $this->pdf->option();
    $options->set('isRemoteEnabled', true);
    $dompdf = $this->pdf->load($options);

    // Render HTML from view
    $html = $this->load->view('front/TNCP_certificate', $data, true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    try {
        $dompdf->render();
    } catch (Exception $e) {
        log_message('error', 'Dompdf rendering failed: ' . $e->getMessage());
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to generate PDF: ' . $e->getMessage()
        ]);
        return;
    }

    // Save PDF
    $output = $dompdf->output();
    if (empty($output)) {
        log_message('error', 'Dompdf generated empty PDF output');
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to generate PDF: Empty output'
        ]);
        return;
    }
    $file_path = 'Uploads/certificates/tncp_certificate_' . $tncp_id . '_' . time() . '.pdf';
    if (!is_dir('Uploads/certificates')) {
        mkdir('Uploads/certificates', 0777, true);
    }
    if (!file_put_contents($file_path, $output)) {
        log_message('error', 'Failed to save PDF to ' . $file_path);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to save PDF'
        ]);
        return;
    }

    // Get property address from project or customer input
    $property_address = '';
    if (!empty($project->address)) {
        $property_address = $project->address;
    } elseif (is_array($customer_input) && !empty($customer_input['address'])) {
        $property_address = $customer_input['address'];
    } elseif (is_array($customer_input) && !empty($customer_input['city_name']) && !empty($customer_input['state_name'])) {
        $property_address = $customer_input['city_name'] . ', ' . $customer_input['state_name'];
    }

    // Get plot number from customer input only
    $plot_no = '';
    if (is_array($customer_input) && !empty($customer_input['plot_no'])) {
        $plot_no = $customer_input['plot_no'];
    } elseif (is_object($customer_input) && !empty($customer_input->plot_no)) {
        $plot_no = $customer_input->plot_no;
    }

    // Debug: Log the plot_no value
    log_message('debug', 'Plot No for certificate: ' . $plot_no);

    $certificate_data = [
        'user_id'          => $user_id,
        'certificate_type' => 'TNCP Project Approvals Verification',
        'certificate_name' => $report_id,
        'file_path'        => $file_path,
        'created_at'       => date('Y-m-d H:i:s'),
        'report_id'        => $report_id,
        'property_address' => $property_address,
        'plot_no'          => $plot_no
    ];
    $this->Mainmodel->save_user_certificate($certificate_data);

    // Send email using PHPMailer_Lib
    $this->load->library('PHPMailer_Lib');
    $email_data = [
        'toid' => $user_email,
        'name' => $user_name,
        'subject' => 'Your Town & Country Planning (TNCP) Verification Report is Ready',
        'message' => '<p>Dear ' . $user_name . ',</p>
                  <p>Thank you for choosing Proclee.com – India’s trusted platform for smarter, safer property decisions.</p>
                  <p>We’re happy to share that your Town & Country Planning (TNCP) Verification Report is ready.</p>
                  <p><a href="' . base_url($file_path) . '" style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold;">📄 Download Town & Country Planning (TNCP) Report (PDF)</a></p>
                  <p><strong>But why stop at just one layer of verification?</strong><br>
                     Unlock More. Stay Safe. Verify All.</p>
                  <p>At Proclee.com, we go beyond the surface to protect your property investment from legal risks and hidden claims. With just one click, you can now verify:</p>
                  <ul>
                      <li>✅ RERA Project Approvals</li>
                      <li>✅ Court Case Checks (Civil)</li>
                      <li>✅ Public Notice</li>
                      <li>✅ Auction / Bank Mortgage Notices</li>
                      <li>✅ Govt. Property Attachment</li>
                  </ul>
                  <p>Or get the Comprehensive Property Verification Report – Everything you need to know, in one professionally prepared file.</p>
                  <p><em>"A home is forever. So should be your peace of mind."</em></p>
                  <p>Before you buy, invest, or loan, let Proclee verify what matters most.</p>
                  <p>Save time. Avoid fraud. Be future-ready.</p>'
    ];
    $email_result = $this->phpmailer_lib->sendmailfun($email_data);

    if ($email_result === true) {
        log_message('info', 'TNCP certificate email sent successfully to ' . $user_email);
    } else {
        log_message('error', 'Failed to send TNCP certificate email to ' . $user_email . ': ' . $email_result);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to send email: ' . $email_result
        ]);
        return;
    }

    $notice_image = !empty($project->pn_img)
        ? base_url('allimgs/legalServices/tncpNotice/' . $project->pn_img)
        : '';
    $full_image = !empty($project->full_img)
        ? base_url('allimgs/legalServices/tncpNotice/fullimg/' . $project->full_img)
        : '';


    echo json_encode([
        'status' => 'success',
        'download_url' => base_url($file_path),
        'report_id' => $report_id,
         'notice_image' => $notice_image,
        'full_image' => $full_image
    ]);
}

public function generate_tncp_certificate_api()
{
    // Load libraries
    $this->load->library('pdf');
    $this->load->library('PHPMailer_Lib');

    // Parse JSON input
    $raw_input = file_get_contents('php://input');
    $input = json_decode($raw_input, true);
    log_message('debug', 'Raw Input: ' . $raw_input);
    log_message('debug', 'Parsed Input: ' . print_r($input, true));

    // Get tncp_id, customer_input, and user_id
    $tncp_id = $input['tncp_id'] ?? $this->input->post('tncp_id') ?? null;
    $customer_input = $input['customer_input'] ?? $this->input->post('customer_input') ?? [];
    $email_input = $input['email'] ?? null;
    $user_id = $input['user_id'] ?? $this->session->userdata('userLoginID') ?? null;

    // Payment inputs (signature verification skipped)
    $razorpay_payment_id = $input['razorpay_payment_id'] ?? $this->input->post('razorpay_payment_id') ?? null;
    $razorpay_order_id = $input['razorpay_order_id'] ?? $this->input->post('razorpay_order_id') ?? null;
    $amount = $input['amount'] ?? $this->input->post('amount') ?? 0;

    $payment_verified = false;
    $save_payment_row = false;

    // Debug logging
    log_message('debug', 'Session userLoginEmail: ' . ($this->session->userdata('userLoginEmail') ?? 'not set'));
    log_message('debug', 'Session userLoginID: ' . ($this->session->userdata('userLoginID') ?? 'not set'));
    log_message('debug', 'Input email: ' . ($email_input ?? 'not set'));
    log_message('debug', 'Input user_id: ' . ($user_id ?? 'not set'));
    log_message('debug', 'Customer Input: ' . print_r($customer_input, true));

    // Resolve user from email if user_id missing
    $user = null;
    if ($user_id) {
        $user = $this->Mainmodel->getdata('tbl_user', ['id' => $user_id], true);
        if (is_array($user) && isset($user[0])) $user = $user[0];
        if ($user && is_object($user)) $user = (array)$user;
    } elseif ($email_input) {
        $found = $this->Mainmodel->getdata('tbl_user', ['email' => $email_input, 'status' => 1], true);
        if (is_array($found) && isset($found[0])) $found = $found[0];
        if ($found) {
            $found = is_object($found) ? (array)$found : $found;
            $user_id = $found['id'] ?? $user_id;
            $user = $found;
        }
    }

    if (empty($tncp_id)) {
        log_message('error', 'Invalid TNCP ID provided');
        echo json_encode(['status' => 'error', 'message' => 'Invalid TNCP ID']);
        return;
    }

    // --- Check if already paid ---
    if ($user_id) {
        $existing_paid = $this->Mainmodel->gettablerow('tbl_paid_data_tncp', [
            'user_id' => $user_id,
            'tncp_id' => $tncp_id,
            'status' => 1
        ]);
    } else {
        $existing_paid = false;
    }

    if ($existing_paid) {
        $payment_verified = true;
        log_message('info', 'User already unlocked this TNCP report: user_id=' . ($user_id ?? 'null') . ' tncp_id=' . $tncp_id);
    } else {
        // Require payment ids (signature skipped)
        if (!empty($razorpay_payment_id) && !empty($razorpay_order_id)) {
            $payment_verified = true;
            $save_payment_row = true;
            log_message('info', 'Payment assumed verified (signature skipped) for TNCP order_id=' . $razorpay_order_id);
        } else {
            log_message('info', 'Payment required for tncp_id=' . $tncp_id . ' user_id=' . ($user_id ?? 'none'));
            echo json_encode([
                'status' => 'payment_required',
                'message' => 'Please complete payment before generating this report.'
            ]);
            return;
        }
    }

    // --- Save payment records if new ---
    if ($payment_verified && $save_payment_row) {
        // Ensure $user is populated
        if (empty($user) && $user_id) {
            $user = $this->Mainmodel->getdata('tbl_user', ['id' => $user_id], true);
            if (is_array($user) && isset($user[0])) $user = $user[0];
            if ($user && is_object($user)) $user = (array)$user;
        }

        $user_name = isset($user['name']) && !empty($user['name']) ? $user['name'] : 'Customer Name';
        $user_mobile = isset($user['mobile']) ? trim($user['mobile']) : '';

        // Insert into tbl_service_payment (table schema requires category_id)
        $service_data = [
            'category_id'     => 7,
            'sub_category_id' => null,
            's_id'            => $tncp_id,
            'order_id'        => $razorpay_order_id,
            'payment_id'      => $razorpay_payment_id,
            'user_id'         => $user_id ?? null,
            'name'            => $user_name,
            'mobile'          => $user_mobile,
            'amount'          => (float)$amount,
            'status'          => 1,
            'payment_status'  => 1,
            'created_at'      => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s')
        ];
        $this->Mainmodel->insert('tbl_service_payment', $service_data);

        // Insert into tbl_paid_data_tncp if not exists
        $exists = $this->Mainmodel->gettablerow('tbl_paid_data_tncp', [
            'user_id' => $user_id,
            'tncp_id' => $tncp_id
        ]);

        if (!$exists) {
            $paid_data = [
                'user_id' => $user_id,
                'tncp_id' => $tncp_id,
                'payment_status' => 1,
                'status' => 1,
                'generated_report' => null,
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->Mainmodel->insert('tbl_paid_data_tncp', $paid_data);
        }
    }

    // =====================
    // OLD LOGIC STARTS HERE (PDF generation / saving / email)
    // =====================

    // Fetch TNCP project
    $project = $this->Mainmodel->gettablerow('tbl_tncp', ['id' => $tncp_id]);
    if (!$project) {
        echo json_encode(['status' => 'error', 'message' => 'Project not found']);
        return;
    }

    // Fetch city and state names
    $city_name = 'N/A';
    $state_name = 'N/A';
    if (!empty($project->city_id)) {
        $city = $this->Mainmodel->gettablerow('tbl_city', ['cid' => $project->city_id]);
        if ($city && isset($city->name)) $city_name = $city->name;
    }
    if (!empty($project->state_id)) {
        $state = $this->Mainmodel->gettablerow('tbl_state', ['st_id' => $project->state_id]);
        if ($state && isset($state->st_name)) $state_name = $state->st_name;
    }

    // Generate sequential report ID
    $current_year = date('Y');
    $sequence_file = FCPATH . 'application/storage/tncp_report_sequence.txt';
    $sequence_number = 1;
    $storage_dir = FCPATH . 'application/storage/';
    if (!is_dir($storage_dir)) {
        mkdir($storage_dir, 0755, true);
    }
    if (file_exists($sequence_file)) {
        $sequence_data = file_get_contents($sequence_file);
        $sequence_parts = explode(':', $sequence_data);
        if (count($sequence_parts) === 2 && $sequence_parts[0] === $current_year) {
            $sequence_number = (int)$sequence_parts[1] + 1;
        }
    }
    file_put_contents($sequence_file, $current_year . ':' . sprintf('%04d', $sequence_number), LOCK_EX);
    $report_id = sprintf('TNCP-%s-%04d', $current_year, $sequence_number);

    // Prepare generation meta
    $generation_date = date('d F Y');
    $generation_datetime = date('d-m-Y H:i');

    // Re-fetch user details (to populate name/email)
    if (!empty($user_id)) {
        $user = $this->Mainmodel->gettablerow('tbl_user', ['id' => $user_id, 'status' => 1]);
    }
    $user_name = (!empty($user) && !empty($user->name)) ? $user->name : 'Customer';
    $user_email = $this->session->userdata('userLoginEmail') ?: ($user && isset($user->email) ? $user->email : $email_input);

    if (empty($user_email)) {
        echo json_encode(['status' => 'error', 'message' => 'No valid email address']);
        return;
    }

    $data = [
        'project' => (array)$project,
        'report_id' => $report_id,
        'generation_date' => $generation_date,
        'generation_datetime' => $generation_datetime,
        'user_name' => $user_name,
        'city_name' => $city_name,
        'state_name' => $state_name,
        'customer_input' => $customer_input
    ];

    // Load PDF library (Dompdf)
    $options = $this->pdf->option();
    $options->set('isRemoteEnabled', true);
    $dompdf = $this->pdf->load($options);

    // Render HTML from view
    $html = $this->load->view('front/TNCP_certificate', $data, true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    try {
        $dompdf->render();
    } catch (Exception $e) {
        log_message('error', 'Dompdf rendering failed: ' . $e->getMessage());
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to generate PDF: ' . $e->getMessage()
        ]);
        return;
    }

    // Save PDF
    $output = $dompdf->output();
    if (empty($output)) {
        log_message('error', 'Dompdf generated empty PDF output');
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to generate PDF: Empty output'
        ]);
        return;
    }
    $file_path = 'Uploads/certificates/tncp_certificate_' . $tncp_id . '_' . time() . '.pdf';
    $full_file_path = FCPATH . $file_path;
    if (!is_dir('Uploads/certificates')) {
        mkdir('Uploads/certificates', 0777, true);
    }
    if (!file_put_contents($full_file_path, $output)) {
        log_message('error', 'Failed to save PDF to ' . $full_file_path);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to save PDF'
        ]);
        return;
    }

    // Get property address from project or customer input
    $property_address = '';
    if (!empty($project->address)) {
        $property_address = $project->address;
    } elseif (is_array($customer_input) && !empty($customer_input['address'])) {
        $property_address = $customer_input['address'];
    } elseif (is_array($customer_input) && !empty($customer_input['city_name']) && !empty($customer_input['state_name'])) {
        $property_address = $customer_input['city_name'] . ', ' . $customer_input['state_name'];
    }

    // Get plot number from customer input only
    $plot_no = '';
    if (is_array($customer_input) && !empty($customer_input['plot_no'])) {
        $plot_no = $customer_input['plot_no'];
    } elseif (is_object($customer_input) && !empty($customer_input->plot_no)) {
        $plot_no = $customer_input->plot_no;
    }

    log_message('debug', 'Plot No for certificate: ' . $plot_no);

    $certificate_data = [
        'user_id'          => $user_id,
        'certificate_type' => 'TNCP Project Approvals Verification',
        'certificate_name' => $report_id,
        'file_path'        => $file_path,
        'created_at'       => date('Y-m-d H:i:s'),
        'report_id'        => $report_id,
        'property_address' => $property_address,
        'plot_no'          => $plot_no
    ];
    $this->Mainmodel->save_user_certificate($certificate_data);

    // Send email
    $email_data = [
        'toid' => $user_email,
        'name' => $user_name,
        'subject' => 'Your Town & Country Planning (TNCP) Verification Report is Ready',
        'message' => '<p>Dear ' . $user_name . ',</p>
                  <p>Thank you for choosing Proclee.com – India’s trusted platform for smarter, safer property decisions.</p>
                  <p>We’re happy to share that your Town & Country Planning (TNCP) Verification Report is ready.</p>
                  <p><a href="' . base_url($file_path) . '" style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold;">📄 Download Town & Country Planning (TNCP) Report (PDF)</a></p>
                  <p><strong>But why stop at just one layer of verification?</strong><br>
                     Unlock More. Stay Safe. Verify All.</p>
                  <p>At Proclee.com, we go beyond the surface to protect your property investment from legal risks and hidden claims. With just one click, you can now verify:</p>
                  <ul>
                      <li>✅ RERA Project Approvals</li>
                      <li>✅ Court Case Checks (Civil)</li>
                      <li>✅ Public Notice</li>
                      <li>✅ Auction / Bank Mortgage Notices</li>
                      <li>✅ Govt. Property Attachment</li>
                  </ul>
                  <p>Or get the Comprehensive Property Verification Report – Everything you need to know, in one professionally prepared file.</p>
                  <p><em>"A home is forever. So should be your peace of mind."</em></p>'
    ];
    $email_result = $this->phpmailer_lib->sendmailfun($email_data);

    // If email sent successfully, update tbl_paid_data_tncp generated_report to 'yes'
    if ($email_result === true) {
        $this->Mainmodel->update('tbl_paid_data_tncp', ['generated_report' => 'yes'], ['user_id' => $user_id, 'tncp_id' => $tncp_id]);
        log_message('info', 'TNCP certificate email sent successfully to ' . $user_email);
    } else {
        log_message('error', 'Failed to send TNCP certificate email to ' . $user_email . ': ' . $email_result);
        // Don't fail the whole flow — return error to caller if you prefer
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to send email: ' . $email_result
        ]);
        return;
    }

    $this->session->unset_userdata('form_data');

    $notice_image = !empty($project->pn_img) ? base_url('allimgs/legalServices/tncpNotice/' . $project->pn_img) : '';
    $full_image = !empty($project->full_img) ? base_url('allimgs/legalServices/tncpNotice/fullimg/' . $project->full_img) : '';

    // Final response
    echo json_encode([
        'status' => true,
        'download_url' => base_url($file_path),
        'report_id' => $report_id,
        'notice_image' => $notice_image,
        'full_image' => $full_image
    ]);
}

// public function generate_auction_certificate()
// {
//     // Parse JSON input
//     $input = json_decode(file_get_contents('php://input'), true);
//     log_message('debug', 'Raw Input: ' . file_get_contents('php://input'));
//     log_message('debug', 'Parsed Input: ' . print_r($input, true));

//     // Get auction_id, customer_input, and user_id from input or session
//     $auction_id = $input['auction_id'] ?? $this->input->post('auction_id') ?? null;
//     $customer_input = $input['customer_input'] ?? $this->input->post('customer_input') ?? [];
//     $email = $this->session->userdata('userLoginEmail') ?: $input['email'] ?? null;
//     $user_id = $input['user_id'] ?? $this->session->userdata('userLoginID') ?? null;

//     // Debug: Log session and input values
//     log_message('debug', 'Session userLoginEmail: ' . ($this->session->userdata('userLoginEmail') ?? 'not set'));
//     log_message('debug', 'Session userLoginID: ' . ($this->session->userdata('userLoginID') ?? 'not set'));
//     log_message('debug', 'Input email: ' . ($email ?? 'not set'));
//     log_message('debug', 'Input user_id: ' . ($user_id ?? 'not set'));

//     // Fetch user_id from email if needed
//     $user = null;
//     if (!$user_id && $email) {
//         $user = $this->Mainmodel->gettablerow('tbl_user', ['email' => $email, 'status' => 1]);
//         $user_id = $user && isset($user->id) ? $user->id : null;
//         log_message('debug', 'User query result for email=' . ($email ?? 'none') . ': ' . print_r($user, true));
//     }

//     // Debug: Log customer_input to verify plot_no
//     log_message('debug', 'Customer Input: ' . print_r($customer_input, true));

//     if (empty($auction_id) || empty($user_id)) {
//         echo json_encode(['status' => 'error', 'message' => 'Invalid Auction ID or User not logged in']);
//         return;
//     }

//     // Fetch the auction notice from the database
//     $auction = $this->Mainmodel->gettablerow('tbl_auction_notice', ['id' => $auction_id]);
//     if (!$auction) {
//         echo json_encode(['status' => 'error', 'message' => 'Auction notice not found']);
//         return;
//     }

//     // Fetch city and state names
//     $city_name = 'N/A';
//     $state_name = 'N/A';
//     if (!empty($auction->city_id)) {
//         $city = $this->Mainmodel->gettablerow('tbl_city', ['cid' => $auction->city_id]);
//         if ($city && isset($city->name)) $city_name = $city->name;
//     }
//     if (!empty($auction->state_id)) {
//         $state = $this->Mainmodel->gettablerow('tbl_state', ['st_id' => $auction->state_id]);
//         if ($state && isset($state->st_name)) $state_name = $state->st_name;
//     }

//     // Generate sequential report ID
//     $current_year = date('Y');
//     $sequence_file = FCPATH . 'application/storage/auction_report_sequence.txt';
//     $sequence_number = 1;
//     $storage_dir = FCPATH . 'application/storage/';
//     if (!is_dir($storage_dir)) {
//         mkdir($storage_dir, 0755, true);
//     }
//     if (file_exists($sequence_file)) {
//         $sequence_data = file_get_contents($sequence_file);
//         $sequence_parts = explode(':', $sequence_data);
//         if (count($sequence_parts) === 2 && $sequence_parts[0] === $current_year) {
//             $sequence_number = (int)$sequence_parts[1] + 1;
//         }
//     }
//     file_put_contents($sequence_file, $current_year . ':' . sprintf('%04d', $sequence_number), LOCK_EX);
//     $report_id = sprintf('ANVR-%s-%04d', $current_year, $sequence_number);

//     // Update or insert into tbl_paid_data_auction
//     $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_auction', [
//         'user_id' => $user_id,
//         'auction_id' => $auction_id,
//         'payment_status' => 1,
//         'status' => 1
//     ]);

//     if (!$paid_data) {
//         // Insert new record with generated_report set to 'yes'
//         $this->Mainmodel->insert('tbl_paid_data_auction', [
//             'user_id' => $user_id,
//             'auction_id' => $auction_id,
//             'payment_status' => 1,
//             'status' => 1,
//             'generated_report' => 'yes'
//         ]);
//     } else {
//         // Update existing record to set generated_report to 'yes'
//         $this->Mainmodel->update('tbl_paid_data_auction', ['generated_report' => 'yes'], [
//             'user_id' => $user_id,
//             'auction_id' => $auction_id
//         ]);
//     }

//     $generation_date = date('d F Y');
//     $generation_datetime = date('d-m-Y H:i');
//     $user_name = $this->session->userdata('userLoginName') ?? 'Customer';

//     // Get user email from session or input
//     $user_email = $this->session->userdata('userLoginEmail') ?: ($user && isset($user->email) ? $user->email : $input['email'] ?? null);
//     if (empty($user_email)) {
//         echo json_encode(['status' => 'error', 'message' => 'No valid email address']);
//         return;
//     }

//     $data = [
//         'auction' => (array)$auction,
//         'report_id' => $report_id,
//         'generation_date' => $generation_date,
//         'generation_datetime' => $generation_datetime,
//         'user_name' => $user_name,
//         'city_name' => $city_name,
//         'state_name' => $state_name,
//         'customer_input' => $customer_input
//     ];

//     // Load PDF library (Dompdf)
//     $this->load->library('pdf');
//     $options = $this->pdf->option();
//     $options->set('isRemoteEnabled', true);
//     $dompdf = $this->pdf->load($options);

//     // Render HTML from view
//     $html = $this->load->view('front/Auction_certificate', $data, true);
//     $dompdf->loadHtml($html);
//     $dompdf->setPaper('A4', 'portrait');
//     try {
//         $dompdf->render();
//     } catch (Exception $e) {
//         log_message('error', 'Dompdf rendering failed: ' . $e->getMessage());
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Failed to generate PDF: ' . $e->getMessage()
//         ]);
//         return;
//     }

//     // Save PDF
//     $output = $dompdf->output();
//     if (empty($output)) {
//         log_message('error', 'Dompdf generated empty PDF output');
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Failed to generate PDF: Empty output'
//         ]);
//         return;
//     }
//     $file_path = 'Uploads/certificates/auction_certificate_' . $auction_id . '_' . time() . '.pdf';
//     if (!is_dir('Uploads/certificates')) {
//         mkdir('Uploads/certificates', 0777, true);
//     }
//     if (!file_put_contents($file_path, $output)) {
//         log_message('error', 'Failed to save PDF to ' . $file_path);
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Failed to save PDF'
//         ]);
//         return;
//     }

//     // Remove redundant model load (already loaded in Mainmodel)
//     // $this->load->model('Mainmodel');

//     // Get property address from auction or customer input
//     $property_address = '';
//     if (!empty($auction->address)) {
//         $property_address = $auction->address;
//     } elseif (is_array($customer_input) && !empty($customer_input['address'])) {
//         $property_address = $customer_input['address'];
//     } elseif (is_array($customer_input) && !empty($customer_input['city_name']) && !empty($customer_input['state_name'])) {
//         $property_address = $customer_input['city_name'] . ', ' . $customer_input['state_name'];
//     }

//     // Get plot number from customer input only
//     $plot_no = '';
//     if (is_array($customer_input) && !empty($customer_input['plot_no'])) {
//         $plot_no = $customer_input['plot_no'];
//     } elseif (is_object($customer_input) && !empty($customer_input->plot_no)) {
//         $plot_no = $customer_input->plot_no;
//     }

//     // Debug: Log the plot_no value
//     log_message('debug', 'Plot No for certificate: ' . $plot_no);

//     $certificate_data = [
//         'user_id'          => $user_id,
//         'certificate_type' => 'Auction Notice Verification',
//         'certificate_name' => $report_id,
//         'file_path'        => $file_path,
//         'created_at'       => date('Y-m-d H:i:s'),
//         'report_id'        => $report_id,
//         'property_address' => $property_address,
//         'plot_no'          => $plot_no
//     ];
//     $this->Mainmodel->save_user_certificate($certificate_data);

//     // Send email using PHPMailer_Lib
//     $this->load->library('PHPMailer_Lib');
//     $email_data = [
//         'toid' => $user_email,
//         'name' => $user_name,
//         'subject' => 'Your Auction Verification Report is Ready',
//         'message' => '<p>Dear ' . $user_name . ',</p>
//                   <p>Thank you for choosing Proclee.com – India’s trusted platform for smarter, safer property decisions.</p>
//                   <p>We’re happy to share that your Auction Verification Report is ready.</p>
//                   <p>
//                 <a href="' . base_url($file_path) . '" 
//                    style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold;">
//                    📄 Download Auction Report (PDF)
//                 </a>
//               </p>
//                   <p><strong>But why stop at just one layer of verification?</strong><br>
//                      Unlock More. Stay Safe. Verify All.</p>
//                   <p>At Proclee.com, we go beyond the surface to protect your property investment from legal risks and hidden claims. With just one click, you can now verify:</p>
//                   <ul>
//                       <li>✅ RERA Project Approvals</li>
//                       <li>✅ Court Case Checks (Civil)</li>
//                       <li>✅ Public Notice</li>
//                       <li>✅ Town & Country Planning (TNCP) Records</li>
//                       <li>✅ Govt. Property Attachment</li>
//                   </ul>
//                   <p>Or get the Comprehensive Property Verification Report – Everything you need to know, in one professionally prepared file.</p>
//                   <p><em>"A home is forever. So should be your peace of mind."</em></p>
//                   <p>Before you buy, invest, or loan, let Proclee verify what matters most.</p>
//                   <p>Save time. Avoid fraud. Be future-ready.</p>'
//     ];
//     $email_result = $this->phpmailer_lib->sendmailfun($email_data);

//     if ($email_result === true) {
//         log_message('info', 'Auction certificate email sent successfully to ' . $user_email);
//     } else {
//         log_message('error', 'Failed to send auction certificate email to ' . $user_email . ': ' . $email_result);
//         echo json_encode([
//             'status' => 'error',
//             'message' => 'Failed to send email: ' . $email_result
//         ]);
//         return;
//     }

//     echo json_encode([
//         'status' => 'success',
//         'download_url' => base_url($file_path),
//         'report_id' => $report_id
//     ]);
// }

public function generate_auction_certificate()
{
    // Parse JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    log_message('debug', 'Raw Input: ' . file_get_contents('php://input'));
    log_message('debug', 'Parsed Input: ' . print_r($input, true));

    // Get auction_id, customer_input, and user_id from input or session
    $auction_id = $input['auction_id'] ?? $this->input->post('auction_id') ?? null;
    $customer_input = $input['customer_input'] ?? $this->input->post('customer_input') ?? [];
    $email = $this->session->userdata('userLoginEmail') ?: $input['email'] ?? null;
    $user_id = $input['user_id'] ?? $this->session->userdata('userLoginID') ?? null;

    // Debug: Log session and input values
    log_message('debug', 'Session userLoginEmail: ' . ($this->session->userdata('userLoginEmail') ?? 'not set'));
    log_message('debug', 'Session userLoginID: ' . ($this->session->userdata('userLoginID') ?? 'not set'));
    log_message('debug', 'Input email: ' . ($email ?? 'not set'));
    log_message('debug', 'Input user_id: ' . ($user_id ?? 'not set'));

    // Fetch user_id from email if needed
    $user = null;
    if (!$user_id && $email) {
        $user = $this->Mainmodel->gettablerow('tbl_user', ['email' => $email, 'status' => 1]);
        $user_id = $user && isset($user->id) ? $user->id : null;
        log_message('debug', 'User query result for email=' . ($email ?? 'none') . ': ' . print_r($user, true));
    }

    // Debug: Log customer_input to verify plot_no
    log_message('debug', 'Customer Input: ' . print_r($customer_input, true));

    if (empty($auction_id) || empty($user_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid Auction ID or User not logged in']);
        return;
    }

    // Fetch the auction notice from the database
    $auction = $this->Mainmodel->gettablerow('tbl_auction_notice', ['id' => $auction_id]);
    if (!$auction) {
        echo json_encode(['status' => 'error', 'message' => 'Auction notice not found']);
        return;
    }

    // ⭐ Added: Fetch Newspaper Name
    $newspaper_name = 'N/A';
    if (!empty($auction->news_id)) {
        $news = $this->Mainmodel->gettablerow('tbl_newspaper', ['news_id' => $auction->news_id]);
        if ($news && isset($news->name)) {
            $newspaper_name = $news->name;
        }
    }

    // Fetch city and state names
    $city_name = 'N/A';
    $state_name = 'N/A';
    if (!empty($auction->city_id)) {
        $city = $this->Mainmodel->gettablerow('tbl_city', ['cid' => $auction->city_id]);
        if ($city && isset($city->name)) $city_name = $city->name;
    }
    if (!empty($auction->state_id)) {
        $state = $this->Mainmodel->gettablerow('tbl_state', ['st_id' => $auction->state_id]);
        if ($state && isset($state->st_name)) $state_name = $state->st_name;
    }

    // Generate sequential report ID
    $current_year = date('Y');
    $sequence_file = FCPATH . 'application/storage/auction_report_sequence.txt';
    $sequence_number = 1;
    $storage_dir = FCPATH . 'application/storage/';
    if (!is_dir($storage_dir)) {
        mkdir($storage_dir, 0755, true);
    }
    if (file_exists($sequence_file)) {
        $sequence_data = file_get_contents($sequence_file);
        $sequence_parts = explode(':', $sequence_data);
        if (count($sequence_parts) === 2 && $sequence_parts[0] === $current_year) {
            $sequence_number = (int)$sequence_parts[1] + 1;
        }
    }
    file_put_contents($sequence_file, $current_year . ':' . sprintf('%04d', $sequence_number), LOCK_EX);
    $report_id = sprintf('ANVR-%s-%04d', $current_year, $sequence_number);

    // Update or insert into tbl_paid_data_auction
    $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_auction', [
        'user_id' => $user_id,
        'auction_id' => $auction_id,
        'payment_status' => 1,
        'status' => 1
    ]);

    if (!$paid_data) {
        $this->Mainmodel->insert('tbl_paid_data_auction', [
            'user_id' => $user_id,
            'auction_id' => $auction_id,
            'payment_status' => 1,
            'status' => 1,
            'generated_report' => 'yes'
        ]);
    } else {
        $this->Mainmodel->update('tbl_paid_data_auction', ['generated_report' => 'yes'], [
            'user_id' => $user_id,
            'auction_id' => $auction_id
        ]);
    }

    $generation_date = date('d F Y');
    $generation_datetime = date('d-m-Y H:i');
    $user_name = $this->session->userdata('userLoginName') ?? 'Customer';

    // Get user email from session or input
    $user_email = $this->session->userdata('userLoginEmail') ?: ($user && isset($user->email) ? $user->email : $input['email'] ?? null);
    if (empty($user_email)) {
        echo json_encode(['status' => 'error', 'message' => 'No valid email address']);
        return;
    }

   // Fetch all auctions with same plot_no, khasra_no, colony_name, district
$verification_records = $this->db
    ->where('plot_no', $auction->plot_no)
    ->where('khasra_no', $auction->khasra_no)
    ->where('colony_name', $auction->colony_name)
    ->where('district', $auction->district)
    ->where('delete_status', 1)
    ->where('pn_status', 1)
    ->get('tbl_auction_notice')
    ->result();

$verification_results = [];

if (!empty($verification_records)) {
    foreach ($verification_records as $record) {
        // Fetch related newspaper
        $newspaper_name = 'N/A';
        if (!empty($record->news_id)) {
            $news = $this->Mainmodel->gettablerow('tbl_newspaper', ['news_id' => $record->news_id]);
            if ($news && isset($news->name)) {
                $newspaper_name = $news->name;
            }
        }

        $verification_results[] = [
            'party_name'    => $record->name ?? 'N/A',
            'property'      => $record->address ?? 'N/A',
            'bank_name'     => $record->bank_name ?? 'N/A',
            'publish_date'  => $record->date_of_notice ?? 'N/A',
            'newspaper'     => $newspaper_name,
            'auction_value' => isset($record->reserved_auction_amt) ? formatIndianNumber($record->reserved_auction_amt) . '/-' : 'N/A',
            'pn_img'        => $record->pn_img ?? '',
            'full_img'      => $record->full_img ?? '',
             'notice_image'  => !empty($record->pn_img) ? base_url('allimgs/legalServices/auctionNotice/' . $record->pn_img) : '',
            'full_image'    => !empty($record->full_img) ? base_url('allimgs/legalServices/auctionNotice/fullimg_auction/' . $record->full_img) : '',
        ];
    }
}


    // ⭐ Added: Pass all required auction details
   $data = [
    'auction'             => (array)$auction,
    'report_id'           => $report_id,
    'generation_date'     => $generation_date,
    'generation_datetime' => $generation_datetime,
    'user_name'           => $user_name,
    'city_name'           => $city_name,
    'state_name'          => $state_name,
    'customer_input'      => $customer_input,
    'property_address'    => $auction->address ?? 'N/A',

    // ✅ Pass verification results
    'verification_results'=> $verification_results
];

    // Load PDF library (Dompdf)
    $this->load->library('pdf');
    $options = $this->pdf->option();
    $options->set('isRemoteEnabled', true);
    $dompdf = $this->pdf->load($options);

    // Render HTML from view
    $html = $this->load->view('front/Auction_certificate', $data, true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    try {
        $dompdf->render();
    } catch (Exception $e) {
        log_message('error', 'Dompdf rendering failed: ' . $e->getMessage());
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to generate PDF: ' . $e->getMessage()
        ]);
        return;
    }

    // Save PDF
    $output = $dompdf->output();
    if (empty($output)) {
        log_message('error', 'Dompdf generated empty PDF output');
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to generate PDF: Empty output'
        ]);
        return;
    }
    $file_path = 'Uploads/certificates/auction_certificate_' . $auction_id . '_' . time() . '.pdf';
    if (!is_dir('Uploads/certificates')) {
        mkdir('Uploads/certificates', 0777, true);
    }
    if (!file_put_contents($file_path, $output)) {
        log_message('error', 'Failed to save PDF to ' . $file_path);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to save PDF'
        ]);
        return;
    }

    // Get property address from auction or customer input
    $property_address = '';
    if (!empty($auction->address)) {
        $property_address = $auction->address;
    } elseif (is_array($customer_input) && !empty($customer_input['address'])) {
        $property_address = $customer_input['address'];
    } elseif (is_array($customer_input) && !empty($customer_input['city_name']) && !empty($customer_input['state_name'])) {
        $property_address = $customer_input['city_name'] . ', ' . $customer_input['state_name'];
    }

    // Get plot number from customer input only
    $plot_no = '';
    if (is_array($customer_input) && !empty($customer_input['plot_no'])) {
        $plot_no = $customer_input['plot_no'];
    } elseif (is_object($customer_input) && !empty($customer_input->plot_no)) {
        $plot_no = $customer_input->plot_no;
    }

    log_message('debug', 'Plot No for certificate: ' . $plot_no);

    $certificate_data = [
        'user_id'          => $user_id,
        'certificate_type' => 'Auction Notice Verification',
        'certificate_name' => $report_id,
        'file_path'        => $file_path,
        'created_at'       => date('Y-m-d H:i:s'),
        'report_id'        => $report_id,
        'property_address' => $property_address,
        'plot_no'          => $plot_no
    ];
    $this->Mainmodel->save_user_certificate($certificate_data);

    // Send email using PHPMailer_Lib
    $this->load->library('PHPMailer_Lib');
    $email_data = [
        'toid' => $user_email,
        'name' => $user_name,
        'subject' => 'Your Auction Verification Report is Ready',
        'message' => '<p>Dear ' . $user_name . ',</p>
                  <p>Thank you for choosing Proclee.com – India’s trusted platform for smarter, safer property decisions.</p>
                  <p>We’re happy to share that your Auction Verification Report is ready.</p>
                  <p>
                <a href="' . base_url($file_path) . '" 
                   style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold;">
                   📄 Download Auction Report (PDF)
                </a>
              </p>
                  <p><strong>But why stop at just one layer of verification?</strong><br>
                     Unlock More. Stay Safe. Verify All.</p>
                  <p>At Proclee.com, we go beyond the surface to protect your property investment from legal risks and hidden claims. With just one click, you can now verify:</p>
                  <ul>
                      <li>✅ RERA Project Approvals</li>
                      <li>✅ Court Case Checks (Civil)</li>
                      <li>✅ Public Notice</li>
                      <li>✅ Town & Country Planning (TNCP) Records</li>
                      <li>✅ Govt. Property Attachment</li>
                  </ul>
                  <p>Or get the Comprehensive Property Verification Report – Everything you need to know, in one professionally prepared file.</p>
                  <p><em>"A home is forever. So should be your peace of mind."</em></p>
                  <p>Before you buy, invest, or loan, let Proclee verify what matters most.</p>
                  <p>Save time. Avoid fraud. Be future-ready.</p>'
    ];
    $email_result = $this->phpmailer_lib->sendmailfun($email_data);

    if ($email_result === true) {
        log_message('info', 'Auction certificate email sent successfully to ' . $user_email);
    } else {
        log_message('error', 'Failed to send auction certificate email to ' . $user_email . ': ' . $email_result);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to send email: ' . $email_result
        ]);
        return;
    }
     // ✅ Added only this small part for Android API
$notice_image = !empty($auction->pn_img) ? base_url('allimgs/legalServices/auctionNotice/' . $auction->pn_img) : '';
$full_image   = !empty($auction->full_img) ? base_url('allimgs/legalServices/auctionNotice/fullimg_auction/' . $auction->full_img) : '';
    echo json_encode([
        'status' => 'success',
        'download_url' => base_url($file_path),
        'report_id' => $report_id,
         'notice_image'  => $notice_image,
        'full_image'    => $full_image    
        
    ]);
}
public function generate_auction_certificate_api()
{
    
    $this->load->library('pdf');
    $this->load->library('PHPMailer_Lib');

    
    $raw_input = file_get_contents('php://input');
    $input = json_decode($raw_input, true);
    log_message('debug', 'Raw Input: ' . $raw_input);
    log_message('debug', 'Parsed Input: ' . print_r($input, true));

    
    $auction_id = $input['auction_id'] ?? $this->input->post('auction_id') ?? null;
    $customer_input = $input['customer_input'] ?? $this->input->post('customer_input') ?? [];
    $email = $this->session->userdata('userLoginEmail') ?: ($input['email'] ?? null);
    $user_id = $input['user_id'] ?? $this->session->userdata('userLoginID') ?? null;

    // Payment-related (skipping signature verification)
    $razorpay_payment_id = $input['razorpay_payment_id'] ?? $this->input->post('razorpay_payment_id') ?? null;
    $razorpay_order_id = $input['razorpay_order_id'] ?? $this->input->post('razorpay_order_id') ?? null;
    $amount = $input['amount'] ?? $this->input->post('amount') ?? 0;

    $payment_verified = false;
    $save_payment_row = false;

    if (empty($auction_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid Auction ID']);
        return;
    }

 
    $user = null;
    if ($user_id) {
        $user = $this->Mainmodel->getdata('tbl_user', ['id' => $user_id], true);
        if (is_array($user) && isset($user[0])) $user = $user[0];
        if ($user && is_object($user)) $user = (array)$user;
    } elseif ($email) {
        $found = $this->Mainmodel->getdata('tbl_user', ['email' => $email, 'status' => 1], true);
        if (is_array($found) && isset($found[0])) $found = $found[0];
        if ($found) {
            $found = is_object($found) ? (array)$found : $found;
            $user_id = $found['id'] ?? $user_id;
            $user = $found;
        }
    }

   

    $existing_paid = false;
    if ($user_id) {
        $existing_paid = $this->Mainmodel->gettablerow('tbl_paid_data_auction', [
            'user_id' => $user_id,
            'auction_id' => $auction_id,
            'status' => 1
        ]);
    }

    if ($existing_paid) {
        $payment_verified = true;
        log_message('info', 'User already unlocked this auction notice: user_id=' . $user_id . ' auction_id=' . $auction_id);
    } else {
        // Assume payment valid if IDs exist (skipping Razorpay signature)
        if (!empty($razorpay_payment_id) && !empty($razorpay_order_id)) {
            $payment_verified = true;
            $save_payment_row = true;
            log_message('info', 'Payment assumed verified (signature skipped) for auction_id=' . $auction_id);
        } else {
            echo json_encode(['status' => 'payment_required', 'message' => 'Please complete payment before generating this report.']);
            return;
        }
    }

  
    if ($payment_verified && $save_payment_row) {
        $user_name = $user['name'] ?? 'Customer';
        $user_mobile = $user['mobile'] ?? '';

        $service_data = [
            'category_id' => 4, // Auction category id
            'sub_category_id' => null,
            's_id' => $auction_id,
            'order_id' => $razorpay_order_id,
            'payment_id' => $razorpay_payment_id,
            'user_id' => $user_id,
            'name' => $user_name,
            'mobile' => $user_mobile,
            'amount' => (float)$amount,
            'status' => 1,
            'payment_status' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $this->Mainmodel->insert('tbl_service_payment', $service_data);

        $exists = $this->Mainmodel->gettablerow('tbl_paid_data_auction', [
            'user_id' => $user_id,
            'auction_id' => $auction_id
        ]);

         if (!$exists) {
            // First payment → keep report NULL until generated
            $paid_data = [
                'user_id' => $user_id,
                'auction_id' => $auction_id,
                'payment_status' => 1,
                'status' => 1,
                'generated_report' => null, // ✅ null initially
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->Mainmodel->insert('tbl_paid_data_auction', $paid_data);
        }
    }


    $auction = $this->Mainmodel->gettablerow('tbl_auction_notice', ['id' => $auction_id]);
    if (!$auction) {
        echo json_encode(['status' => 'error', 'message' => 'Auction notice not found']);
        return;
    }

    // Newspaper, City, State
    $newspaper_name = 'N/A';
    if (!empty($auction->news_id)) {
        $news = $this->Mainmodel->gettablerow('tbl_newspaper', ['news_id' => $auction->news_id]);
        if ($news && isset($news->name)) $newspaper_name = $news->name;
    }

    $city_name = 'N/A';
    $state_name = 'N/A';
    if (!empty($auction->city_id)) {
        $city = $this->Mainmodel->gettablerow('tbl_city', ['cid' => $auction->city_id]);
        if ($city && isset($city->name)) $city_name = $city->name;
    }
    if (!empty($auction->state_id)) {
        $state = $this->Mainmodel->gettablerow('tbl_state', ['st_id' => $auction->state_id]);
        if ($state && isset($state->st_name)) $state_name = $state->st_name;
    }

 
    $current_year = date('Y');
    $sequence_file = FCPATH . 'application/storage/auction_report_sequence.txt';
    $sequence_number = 1;
    if (!is_dir(FCPATH . 'application/storage/')) mkdir(FCPATH . 'application/storage/', 0755, true);

    if (file_exists($sequence_file)) {
        $seq_data = file_get_contents($sequence_file);
        $parts = explode(':', $seq_data);
        if (count($parts) == 2 && $parts[0] == $current_year) $sequence_number = (int)$parts[1] + 1;
    }
    file_put_contents($sequence_file, $current_year . ':' . sprintf('%04d', $sequence_number), LOCK_EX);
    $report_id = sprintf('ANVR-%s-%04d', $current_year, $sequence_number);

  
    $related = $this->db
        ->where('plot_no', $auction->plot_no)
        ->where('khasra_no', $auction->khasra_no)
        ->where('colony_name', $auction->colony_name)
        ->where('district', $auction->district)
        ->where('delete_status', 1)
        ->where('pn_status', 1)
        ->get('tbl_auction_notice')
        ->result();

    $verification_results = [];
    foreach ($related as $row) {
        $news_name = 'N/A';
        if (!empty($row->news_id)) {
            $news = $this->Mainmodel->gettablerow('tbl_newspaper', ['news_id' => $row->news_id]);
            if ($news && isset($news->name)) $news_name = $news->name;
        }

        $verification_results[] = [
            'party_name'    => $row->name ?? 'N/A',
            'property'      => $row->address ?? 'N/A',
            'bank_name'     => $row->bank_name ?? 'N/A',
            'publish_date'  => $row->date_of_notice ?? 'N/A',
            'newspaper'     => $news_name,
            'auction_value' => isset($row->reserved_auction_amt) ? formatIndianNumber($row->reserved_auction_amt) . '/-' : 'N/A',
            'pn_img'        => $row->pn_img ?? '',
            'full_img'      => $row->full_img ?? '',
            'notice_image'  => !empty($row->pn_img) ? base_url('allimgs/legalServices/auctionNotice/' . $row->pn_img) : '',
            'full_image'    => !empty($row->full_img) ? base_url('allimgs/legalServices/auctionNotice/fullimg_auction/' . $row->full_img) : ''
        ];
    }

   
    $data = [
        'auction' => (array)$auction,
        'report_id' => $report_id,
        'generation_date' => date('d F Y'),
        'generation_datetime' => date('d-m-Y H:i'),
        'user_name' => $user['name'] ?? 'Customer',
        'city_name' => $city_name,
        'state_name' => $state_name,
        'customer_input' => $customer_input,
        'property_address' => $auction->address ?? 'N/A',
        'verification_results' => $verification_results
    ];

    $options = $this->pdf->option();
    $options->set('isRemoteEnabled', true);
    $dompdf = $this->pdf->load($options);
    $html = $this->load->view('front/Auction_certificate', $data, true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $file_path = 'Uploads/certificates/auction_certificate_' . $auction_id . '_' . time() . '.pdf';
    if (!is_dir('Uploads/certificates')) mkdir('Uploads/certificates', 0777, true);
    file_put_contents($file_path, $dompdf->output());

     $this->Mainmodel->update(
        'tbl_paid_data_auction',
        ['generated_report' => 'yes'],
        ['user_id' => $user_id, 'auction_id' => $auction_id]
    );

    
    $plot_no = $customer_input['plot_no'] ?? '';
    $property_address = $auction->address ?? 'N/A';

    $this->Mainmodel->save_user_certificate([
        'user_id'          => $user_id,
        'certificate_type' => 'Auction Notice Verification',
        'certificate_name' => $report_id,
        'file_path'        => $file_path,
        'created_at'       => date('Y-m-d H:i:s'),
        'report_id'        => $report_id,
        'property_address' => $property_address,
        'plot_no'          => $plot_no
    ]);

    
    $email_data = [
        'toid' => $email,
        'name' => $user['name'] ?? 'Customer',
        'subject' => 'Your Auction Verification Report is Ready',
        'message' => '<p>Dear ' . ($user['name'] ?? 'Customer') . ',</p>
                      <p>Thank you for choosing <strong>Proclee.com</strong> – India’s trusted platform for smarter, safer property decisions.</p>
                      <p>Your Auction Verification Report is ready.</p>
                      <p><a href="' . base_url($file_path) . '" style="display:inline-block;padding:10px 20px;background-color:#007bff;color:#fff;text-decoration:none;border-radius:4px;font-weight:bold;">📄 Download Auction Report (PDF)</a></p>
                      <p><strong>But why stop at just one layer of verification?</strong><br>Unlock More. Stay Safe. Verify All.</p>
                      <ul>
                          <li>✅ RERA Project Approvals</li>
                          <li>✅ Court Case Checks (Civil)</li>
                          <li>✅ Public Notice</li>
                          <li>✅ Town & Country Planning (TNCP) Records</li>
                          <li>✅ Govt. Property Attachment</li>
                      </ul>
                      <p>Or get the <strong>Comprehensive Property Verification Report</strong> – Everything you need to know, in one professionally prepared file.</p>
                      <p><em>"A home is forever. So should be your peace of mind."</em></p>
                      <p>Before you buy, invest, or loan, let Proclee verify what matters most.</p>
                      <p>Save time. Avoid fraud. Be future-ready.</p>'
    ];
    $this->phpmailer_lib->sendmailfun($email_data);

   
    $notice_image = !empty($auction->pn_img) ? base_url('allimgs/legalServices/auctionNotice/' . $auction->pn_img) : '';
    $full_image = !empty($auction->full_img) ? base_url('allimgs/legalServices/auctionNotice/fullimg_auction/' . $auction->full_img) : '';

    echo json_encode([
        'status' => true,
        'download_url' => base_url($file_path),
        'report_id' => $report_id,
        'notice_image' => $notice_image,
        'full_image' => $full_image
    ]);
}

public function generate_rera_certificate()
{
    // Parse JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    log_message('debug', 'Raw Input: ' . file_get_contents('php://input'));
    log_message('debug', 'Parsed Input: ' . print_r($input, true));

    // Get rera_id, customer_input, and user_id from input or session
    $rera_id = $input['rera_id'] ?? $this->input->post('rera_id') ?? null;
    $customer_input = $input['customer_input'] ?? $this->input->post('customer_input') ?? [];
    $email = $this->session->userdata('userLoginEmail') ?: $input['email'] ?? null;
    $user_id = $input['user_id'] ?? $this->session->userdata('userLoginID') ?? null;

    // Debug: Log session and input values
    log_message('debug', 'Session userLoginEmail: ' . ($this->session->userdata('userLoginEmail') ?? 'not set'));
    log_message('debug', 'Session userLoginID: ' . ($this->session->userdata('userLoginID') ?? 'not set'));
    log_message('debug', 'Input email: ' . ($email ?? 'not set'));
    log_message('debug', 'Input user_id: ' . ($user_id ?? 'not set'));

    // Fetch user_id from email if needed
    $user = null;
    if (!$user_id && $email) {
        $user = $this->Mainmodel->gettablerow('tbl_user', ['email' => $email, 'status' => 1]);
        $user_id = $user && isset($user->id) ? $user->id : null;
        log_message('debug', 'User query result for email=' . ($email ?? 'none') . ': ' . print_r($user, true));
    }

    // Debug: Log customer_input to verify plot_no
    log_message('debug', 'Customer Input: ' . print_r($customer_input, true));

    if (empty($rera_id) || empty($user_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid RERA Project ID or User not logged in']);
        return;
    }

    // Fetch the RERA project from the database
    $project = $this->Mainmodel->gettablerow('tbl_rera', ['id' => $rera_id]);
    if (!$project) {
        echo json_encode(['status' => 'error', 'message' => 'Project not found']);
        return;
    }

    // Fetch city and state names
    $city_name = 'N/A';
    $state_name = 'N/A';
    if (!empty($project->city_id)) {
        $city = $this->Mainmodel->gettablerow('tbl_city', ['cid' => $project->city_id]);
        if ($city && isset($city->name)) $city_name = $city->name;
    }
    if (!empty($project->state_id)) {
        $state = $this->Mainmodel->gettablerow('tbl_state', ['st_id' => $project->state_id]);
        if ($state && isset($state->st_name)) $state_name = $state->st_name;
    }

    // Generate sequential report ID
    $current_year = date('Y');
    $sequence_file = FCPATH . 'application/storage/rera_report_sequence.txt';
    $sequence_number = 1;
    $storage_dir = FCPATH . 'application/storage/';
    if (!is_dir($storage_dir)) {
        mkdir($storage_dir, 0755, true);
    }
    if (file_exists($sequence_file)) {
        $sequence_data = file_get_contents($sequence_file);
        $sequence_parts = explode(':', $sequence_data);
        if (count($sequence_parts) === 2 && $sequence_parts[0] === $current_year) {
            $sequence_number = (int)$sequence_parts[1] + 1;
        }
    }
    file_put_contents($sequence_file, $current_year . ':' . sprintf('%04d', $sequence_number), LOCK_EX);
    $report_id = sprintf('RERA-PROP-%s-%04d', $current_year, $sequence_number);

    // Update or insert into tbl_paid_data
    $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data', [
        'user_id' => $user_id,
        'rera_id' => $rera_id,
        'payment_status' => 1,
        'status' => 1
    ]);

    if (!$paid_data) {
        // Insert new record with generated_report set to 'yes'
        $this->Mainmodel->insert('tbl_paid_data', [
            'user_id' => $user_id,
            'rera_id' => $rera_id,
            'payment_status' => 1,
            'status' => 1,
            'generated_report' => 'yes'
        ]);
    } else {
        // Update existing record to set generated_report to 'yes'
        $this->Mainmodel->update('tbl_paid_data', ['generated_report' => 'yes'], [
            'user_id' => $user_id,
            'rera_id' => $rera_id
        ]);
    }

    $generation_date = date('d F Y');
    $generation_datetime = date('d-m-Y H:i');
    if (!empty($user_id)) {
    $user = $this->Mainmodel->gettablerow('tbl_user', ['id' => $user_id, 'status' => 1]);
    }
    $user_name = null;

    if (!empty($user) && !empty($user->name)) {
    $user_name = $user->name;
    log_message('debug', 'User name fetched from DB by user_id: ' . $user_name);
    }

    if (empty($user_name)) {
    $user_name = 'Customer'; // final fallback
    log_message('debug', 'Fallback user name applied: Customer');
    }

    // Get user email from session or input
    $user_email = $this->session->userdata('userLoginEmail') ?: ($user && isset($user->email) ? $user->email : $input['email'] ?? null);
    if (empty($user_email)) {
        echo json_encode(['status' => 'error', 'message' => 'No valid email address']);
        return;
    }

    $data = [
        'project' => (array)$project,
        'report_id' => $report_id,
        'generation_date' => $generation_date,
        'generation_datetime' => $generation_datetime,
        'user_name' => $user_name,
        'city_name' => $city_name,
        'state_name' => $state_name,
        'customer_input' => $customer_input
    ];

    // Load PDF library (Dompdf)
    $this->load->library('pdf');
    $options = $this->pdf->option();
    $options->set('isRemoteEnabled', true);
    $dompdf = $this->pdf->load($options);

    // Render HTML from view
    $html = $this->load->view('front/RERA_certificate', $data, true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    try {
        $dompdf->render();
    } catch (Exception $e) {
        log_message('error', 'Dompdf rendering failed: ' . $e->getMessage());
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to generate PDF: ' . $e->getMessage()
        ]);
        return;
    }

    // Save PDF
    $output = $dompdf->output();
    if (empty($output)) {
        log_message('error', 'Dompdf generated empty PDF output');
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to generate PDF: Empty output'
        ]);
        return;
    }
    $file_path = 'Uploads/certificates/rera_certificate_' . $rera_id . '_' . time() . '.pdf';
    $full_file_path = FCPATH . $file_path;
    if (!is_dir('Uploads/certificates')) {
        mkdir('Uploads/certificates', 0777, true);
    }
    if (!file_put_contents($full_file_path, $output)) {
        log_message('error', 'Failed to save PDF to ' . $full_file_path);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to save PDF'
        ]);
        return;
    }

    // Save certificate info in user_certificates table
    $property_address = !empty($project->address) ? $project->address : 
                       (is_array($customer_input) && !empty($customer_input['address']) ? $customer_input['address'] : 
                       (is_array($customer_input) && !empty($customer_input['city_name']) && !empty($customer_input['state_name']) ? 
                        $customer_input['city_name'] . ', ' . $customer_input['state_name'] : ''));
    $plot_no = is_array($customer_input) && !empty($customer_input['plot_no']) ? $customer_input['plot_no'] : 
               (is_object($customer_input) && !empty($customer_input->plot_no) ? $customer_input->plot_no : '');

    // Debug: Log the plot_no value
    log_message('debug', 'Plot No for certificate: ' . $plot_no);

    $certificate_data = [
        'user_id'          => $user_id,
        'certificate_type' => 'RERA Project Approvals Verification',
        'certificate_name' => $report_id,
        'file_path'        => $file_path,
        'created_at'       => date('Y-m-d H:i:s'),
        'report_id'        => $report_id,
        'property_address' => $property_address,
        'plot_no'          => $plot_no
    ];
    $this->Mainmodel->save_user_certificate($certificate_data);

    // Send email
    $this->load->library('PHPMailer_Lib');
    $email_data = [
        'toid' => $user_email,
        'name' => $user_name,
        'subject' => 'Your RERA Project Approvals Verification Report is Ready',
        'message' => '<p>Dear ' . $user_name . ',</p>
                  <p>Thank you for choosing Proclee.com – India’s trusted platform for smarter, safer property decisions.</p>
                  <p>We’re happy to share that your RERA Project Approvals Verification Report is ready.</p>
                  <p>
                <a href="' . base_url($file_path) . '" 
                   style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold;">
                   📄 Download RERA Project Approvals Report (PDF)
                </a>
              </p>
                  <p><strong>But why stop at just one layer of verification?</strong><br>
                     Unlock More. Stay Safe. Verify All.</p>
                  <p>At Proclee.com, we go beyond the surface to protect your property investment from legal risks and hidden claims. With just one click, you can now verify:</p>
                  <ul>
                      <li>✅ Town & Country Planning (TNCP) Records</li>
                      <li>✅ Court Case Checks (Civil)</li>
                      <li>✅ Public Notice</li>
                      <li>✅ Auction / Bank Mortgage Notices</li>
                      <li>✅ Govt. Property Attachment</li>
                  </ul>
                  <p>Or get the Comprehensive Property Verification Report – Everything you need to know, in one professionally prepared file.</p>
                  <p><em>"A home is forever. So should be your peace of mind."</em></p>
                  <p>Before you buy, invest, or loan, let Proclee verify what matters most.</p>
                  <p>Save time. Avoid fraud. Be future-ready.</p>'
    ];
    $email_result = $this->phpmailer_lib->sendmailfun($email_data);

    if ($email_result !== true) {
        log_message('error', 'Failed to send RERA certificate email to ' . $user_email . ': ' . $email_result);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to send email: ' . $email_result
        ]);
        return;
    }

     $notice_image = !empty($project->pn_img)
    ? base_url('allimgs/legalServices/reraNotice/' . $project->pn_img)
    : '';
$full_image = !empty($project->full_img)
    ? base_url('allimgs/legalServices/reraNotice/fullimg/' . $project->full_img)
    : '';


    log_message('info', 'RERA certificate email sent successfully to ' . $user_email);

    echo json_encode([
        'status' => 'success',
        'download_url' => base_url($file_path),
        'report_id' => $report_id,
         'notice_image' => $notice_image,
    'full_image' => $full_image
    ]);
}


public function generate_rera_certificate_api()
{
    // Load libraries
    $this->load->library('pdf');
    $this->load->library('PHPMailer_Lib');

    // Parse JSON input
    $raw_input = file_get_contents('php://input');
    $input = json_decode($raw_input, true);
    log_message('debug', 'Raw Input: ' . $raw_input);
    log_message('debug', 'Parsed Input: ' . print_r($input, true));

    // --- Basic Inputs ---
    $rera_id = $input['rera_id'] ?? $this->input->post('rera_id') ?? null;
    $customer_input = $input['customer_input'] ?? $this->input->post('customer_input') ?? [];
    $email = $this->session->userdata('userLoginEmail') ?: ($input['email'] ?? null);
    $user_id = $input['user_id'] ?? $this->session->userdata('userLoginID') ?? null;

    // --- Payment Inputs ---
    $razorpay_payment_id = $input['razorpay_payment_id'] ?? $this->input->post('razorpay_payment_id') ?? null;
    $razorpay_order_id = $input['razorpay_order_id'] ?? $this->input->post('razorpay_order_id') ?? null;
    $amount = $input['amount'] ?? $this->input->post('amount') ?? 0;

    $payment_verified = false;
    $save_payment_row = false;

    // Debug user/session info
    log_message('debug', 'Session userLoginEmail: ' . ($this->session->userdata('userLoginEmail') ?? 'not set'));
    log_message('debug', 'Session userLoginID: ' . ($this->session->userdata('userLoginID') ?? 'not set'));
    log_message('debug', 'Input email: ' . ($email ?? 'not set'));
    log_message('debug', 'Input user_id: ' . ($user_id ?? 'not set'));
    log_message('debug', 'Customer Input: ' . print_r($customer_input, true));

    // --- Resolve user from email if user_id missing ---
    $user = null;
    if (!$user_id && $email) {
        $user = $this->Mainmodel->gettablerow('tbl_user', ['email' => $email, 'status' => 1]);
        $user_id = $user && isset($user->id) ? $user->id : null;
    }

    if (empty($rera_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid RERA Project ID']);
        return;
    }

    // --- Payment Verification ---
    if ($user_id) {
        $existing_paid = $this->Mainmodel->gettablerow('tbl_paid_data', [
            'user_id' => $user_id,
            'rera_id' => $rera_id,
            'status' => 1
        ]);
    } else {
        $existing_paid = false;
    }

    if ($existing_paid) {
        $payment_verified = true;
        log_message('info', "User already unlocked this RERA report: user_id=$user_id rera_id=$rera_id");
    } else {
        if (!empty($razorpay_payment_id) && !empty($razorpay_order_id)) {
            $payment_verified = true;
            $save_payment_row = true;
            log_message('info', "Payment assumed verified (signature skipped) for RERA order_id=$razorpay_order_id");
        } else {
            log_message('info', "Payment required for RERA report: user_id=$user_id rera_id=$rera_id");
            echo json_encode([
                'status' => 'payment_required',
                'message' => 'Please complete payment before generating this report.'
            ]);
            return;
        }
    }

    // --- Save Payment if New ---
    if ($payment_verified && $save_payment_row) {

        if (empty($user) && $user_id) {
            $user = $this->Mainmodel->gettablerow('tbl_user', ['id' => $user_id]);
        }

        $user_name = isset($user->name) ? $user->name : 'Customer Name';
        $user_mobile = isset($user->mobile) ? trim($user->mobile) : '';

        $service_data = [
            'category_id' => 10,
            'sub_category_id' => null,
            's_id' => $rera_id,
            'order_id' => $razorpay_order_id,
            'payment_id' => $razorpay_payment_id,
            'user_id' => $user_id ?? null,
            'name' => $user_name,
            'mobile' => $user_mobile,
            'amount' => (float)$amount,
            'status' => 1,
            'payment_status' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        $this->Mainmodel->insert('tbl_service_payment', $service_data);

        $exists = $this->Mainmodel->gettablerow('tbl_paid_data', [
            'user_id' => $user_id,
            'rera_id' => $rera_id
        ]);

        if (!$exists) {
            $paid_data = [
                'user_id' => $user_id,
                'rera_id' => $rera_id,
                'payment_status' => 1,
                'status' => 1,
                'generated_report' => null,
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->Mainmodel->insert('tbl_paid_data', $paid_data);
        }
    }

    // --- Fetch RERA Project ---
    $project = $this->Mainmodel->gettablerow('tbl_rera', ['id' => $rera_id]);
    if (!$project) {
        echo json_encode(['status' => 'error', 'message' => 'Project not found']);
        return;
    }

    // --- Fetch city and state ---
    $city_name = 'N/A';
    $state_name = 'N/A';
    if (!empty($project->city_id)) {
        $city = $this->Mainmodel->gettablerow('tbl_city', ['cid' => $project->city_id]);
        if ($city && isset($city->name)) $city_name = $city->name;
    }
    if (!empty($project->state_id)) {
        $state = $this->Mainmodel->gettablerow('tbl_state', ['st_id' => $project->state_id]);
        if ($state && isset($state->st_name)) $state_name = $state->st_name;
    }

    // --- Generate Sequential Report ID ---
    $current_year = date('Y');
    $sequence_file = FCPATH . 'application/storage/rera_report_sequence.txt';
    $sequence_number = 1;
    $storage_dir = FCPATH . 'application/storage/';
    if (!is_dir($storage_dir)) {
        mkdir($storage_dir, 0755, true);
    }
    if (file_exists($sequence_file)) {
        $sequence_data = file_get_contents($sequence_file);
        $sequence_parts = explode(':', $sequence_data);
        if (count($sequence_parts) === 2 && $sequence_parts[0] === $current_year) {
            $sequence_number = (int)$sequence_parts[1] + 1;
        }
    }
    file_put_contents($sequence_file, $current_year . ':' . sprintf('%04d', $sequence_number), LOCK_EX);
    $report_id = sprintf('RERA-PROP-%s-%04d', $current_year, $sequence_number);

    // --- Prepare PDF Data ---
    $generation_date = date('d F Y');
    $generation_datetime = date('d-m-Y H:i');

    if (!empty($user_id)) {
        $user = $this->Mainmodel->gettablerow('tbl_user', ['id' => $user_id, 'status' => 1]);
    }
    $user_name = (!empty($user) && !empty($user->name)) ? $user->name : 'Customer';
    $user_email = $this->session->userdata('userLoginEmail') ?: ($user->email ?? $email);

    if (empty($user_email)) {
        echo json_encode(['status' => 'error', 'message' => 'No valid email address']);
        return;
    }

    $data = [
        'project' => (array)$project,
        'report_id' => $report_id,
        'generation_date' => $generation_date,
        'generation_datetime' => $generation_datetime,
        'user_name' => $user_name,
        'city_name' => $city_name,
        'state_name' => $state_name,
        'customer_input' => $customer_input
    ];

    // --- Generate PDF ---
    $options = $this->pdf->option();
    $options->set('isRemoteEnabled', true);
    $dompdf = $this->pdf->load($options);
    $html = $this->load->view('front/RERA_certificate', $data, true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');

    try {
        $dompdf->render();
    } catch (Exception $e) {
        log_message('error', 'Dompdf rendering failed: ' . $e->getMessage());
        echo json_encode(['status' => 'error', 'message' => 'Failed to generate PDF: ' . $e->getMessage()]);
        return;
    }

    // --- Save PDF ---
    $file_path = 'Uploads/certificates/rera_certificate_' . $rera_id . '_' . time() . '.pdf';
    $full_file_path = FCPATH . $file_path;
    if (!is_dir('Uploads/certificates')) {
        mkdir('Uploads/certificates', 0777, true);
    }
    file_put_contents($full_file_path, $dompdf->output());

    // --- Save certificate record ---
    $property_address = $project->address ?? ($customer_input['address'] ?? '');
    $plot_no = $customer_input['plot_no'] ?? '';

    $certificate_data = [
        'user_id'          => $user_id,
        'certificate_type' => 'RERA Project Approvals Verification',
        'certificate_name' => $report_id,
        'file_path'        => $file_path,
        'created_at'       => date('Y-m-d H:i:s'),
        'report_id'        => $report_id,
        'property_address' => $property_address,
        'plot_no'          => $plot_no
    ];
    $this->Mainmodel->save_user_certificate($certificate_data);

    // --- Email Notification ---
    $email_data = [
        'toid' => $user_email,
        'name' => $user_name,
        'subject' => 'Your RERA Project Approvals Verification Report is Ready',
        'message' => '<p>Dear ' . $user_name . ',</p>
            <p>Thank you for choosing Proclee.com – India’s trusted platform for smarter, safer property decisions.</p>
            <p>Your RERA Project Approvals Verification Report is ready.</p>
            <p>
                <a href="' . base_url($file_path) . '" 
                   style="display:inline-block;padding:10px 20px;background-color:#007bff;color:#fff;text-decoration:none;border-radius:4px;font-weight:bold;">
                   📄 Download RERA Project Approvals Report (PDF)
                </a>
            </p>
            <p><strong>But why stop at just one layer of verification?</strong><br>
               Unlock More. Stay Safe. Verify All.</p>
            <p>At Proclee.com, we go beyond the surface to protect your property investment from legal risks and hidden claims. With just one click, you can now verify:</p>
            <ul>
                <li>✅ Town & Country Planning (TNCP) Records</li>
                <li>✅ Court Case Checks (Civil)</li>
                <li>✅ Public Notice</li>
                <li>✅ Auction / Bank Mortgage Notices</li>
                <li>✅ Govt. Property Attachment</li>
            </ul>
            <p><em>"A home is forever. So should be your peace of mind."</em></p>'
    ];

    $email_result = $this->phpmailer_lib->sendmailfun($email_data);

    if ($email_result === true) {
        $this->Mainmodel->update('tbl_paid_data', ['generated_report' => 'yes'], ['user_id' => $user_id, 'rera_id' => $rera_id]);
    }

    $notice_image = !empty($project->pn_img)
        ? base_url('allimgs/legalServices/reraNotice/' . $project->pn_img)
        : '';
    $full_image = !empty($project->full_img)
        ? base_url('allimgs/legalServices/reraNotice/fullimg/' . $project->full_img)
        : '';

    echo json_encode([
        'status' => true,
        'download_url' => base_url($file_path),
        'report_id' => $report_id,
        'notice_image' => $notice_image,
        'full_image' => $full_image
    ]);
}

public function generate_ed_certificate()
{
    // Parse JSON input
    $input = json_decode(file_get_contents('php://input'), true);
    log_message('debug', 'Raw Input: ' . file_get_contents('php://input'));
    log_message('debug', 'Parsed Input: ' . print_r($input, true));

    // Get ed_id, customer_input, email, and user_id from input or session
    $ed_id = $input['ed_id'] ?? $this->input->post('ed_id') ?? null;
    $customer_input = $input['customer_input'] ?? $this->input->post('customer_input') ?? [];
    $email = $this->session->userdata('userLoginEmail') ?: $input['email'] ?? null;
    $user_id = $input['user_id'] ?? $this->session->userdata('userLoginID') ?? null;

    // Debug: Log session and input values
    log_message('debug', 'Session userLoginEmail: ' . ($this->session->userdata('userLoginEmail') ?? 'not set'));
    log_message('debug', 'Session userLoginID: ' . ($this->session->userdata('userLoginID') ?? 'not set'));
    log_message('debug', 'Input email: ' . ($email ?? 'not set'));
    log_message('debug', 'Input user_id: ' . ($user_id ?? 'not set'));

    // Fetch user_id from email if needed
    $user = null;
    if (!$user_id && $email) {
        $user = $this->Mainmodel->gettablerow('tbl_user', ['email' => $email, 'status' => 1]);
        $user_id = $user && isset($user->id) ? $user->id : null;
        log_message('debug', 'User query result for email=' . ($email ?? 'none') . ': ' . print_r($user, true));
    }

    if (empty($ed_id) || empty($user_id)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid ED ID or User not logged in']);
        return;
    }

    // Fetch the ED record from the database
    $ed = $this->Mainmodel->gettablerow('tbl_ed_list', ['id' => $ed_id]);
    if (!$ed) {
        echo json_encode(['status' => 'error', 'message' => 'ED record not found']);
        return;
    }

    // Normalize customer_input to ensure it's an array
    $normalized_input = [];
    if (is_string($customer_input)) {
        $decoded_input = json_decode($customer_input, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_input)) {
            $normalized_input = $decoded_input;
        }
    } elseif (is_array($customer_input)) {
        $normalized_input = $customer_input;
    } elseif (is_object($customer_input)) {
        $normalized_input = (array)$customer_input;
    }

    // Only include explicitly provided fields
    $customer_input = [];
    if (isset($normalized_input['plot_no']) && $normalized_input['plot_no'] !== '' && $normalized_input['plot_no'] !== 'Not mentioned') {
        $customer_input['plot_no'] = $normalized_input['plot_no'];
    }
    if (isset($normalized_input['colony_name']) && $normalized_input['colony_name'] !== '' && $normalized_input['colony_name'] !== 'Not mentioned') {
        $customer_input['colony_name'] = $normalized_input['colony_name'];
    }
    if (isset($normalized_input['city_name']) && $normalized_input['city_name'] !== '' && $normalized_input['city_name'] !== 'Not mentioned') {
        $customer_input['city_name'] = $normalized_input['city_name'];
    }
    if (isset($normalized_input['address']) && $normalized_input['address'] !== '' && $normalized_input['address'] !== 'Not mentioned') {
        $customer_input['address'] = $normalized_input['address'];
    }
    if (isset($normalized_input['state_name']) && $normalized_input['state_name'] !== '' && $normalized_input['state_name'] !== 'Not mentioned') {
        $customer_input['state_name'] = $normalized_input['state_name'];
    }

    if (isset($normalized_input['pao_no']) && $normalized_input['pao_no'] !== '' && $normalized_input['pao_no'] !== 'Not mentioned') {
        $customer_input['pao_no'] = $normalized_input['pao_no'];
    }
    if (isset($normalized_input['date']) && $normalized_input['date'] !== '' && $normalized_input['date'] !== 'Not mentioned') {
        $customer_input['date'] = $normalized_input['date'];
    }
    if (isset($normalized_input['zone']) && $normalized_input['zone'] !== '' && $normalized_input['zone'] !== 'Not mentioned') {
        $customer_input['zone'] = $normalized_input['zone'];
    }
    // Debug: Log the customer_input
    log_message('debug', 'Customer Input for generate_ed_certificate: ' . print_r($customer_input, true));

    // Fetch city and state names from database if not provided in customer_input
    $city_name = $customer_input['city_name'] ?? 'N/A';
    $state_name = $customer_input['state_name'] ?? 'N/A';
    if (!empty($ed->city_id) && !isset($customer_input['city_name'])) {
        $city = $this->Mainmodel->gettablerow('tbl_city', ['cid' => $ed->city_id]);
        if ($city && isset($city->name)) $city_name = $city->name;
    }
    if (!empty($ed->state_id) && !isset($customer_input['state_name'])) {
        $state = $this->Mainmodel->gettablerow('tbl_state', ['st_id' => $ed->state_id]);
        if ($state && isset($state->st_name)) $state_name = $state->st_name;
    }

    // Get user email from session or input
    $user_email = $this->session->userdata('userLoginEmail') ?: ($user && isset($user->email) ? $user->email : $input['email'] ?? null);
    if (empty($user_email)) {
        echo json_encode(['status' => 'error', 'message' => 'No valid email address']);
        return;
    }

    // Sequential report ID
    $current_year = date('Y');
    $sequence_file = FCPATH . 'application/storage/ed_report_sequence.txt';
    $sequence_number = 1;
    $storage_dir = FCPATH . 'application/storage/';
    if (!is_dir($storage_dir)) {
        mkdir($storage_dir, 0755, true);
    }
    if (file_exists($sequence_file)) {
        $sequence_data = file_get_contents($sequence_file);
        $sequence_parts = explode(':', $sequence_data);
        if (count($sequence_parts) === 2 && $sequence_parts[0] === $current_year) {
            $sequence_number = (int)$sequence_parts[1] + 1;
        }
    }
    file_put_contents($sequence_file, $current_year . ':' . sprintf('%04d', $sequence_number), LOCK_EX);
    $report_id = sprintf('GAVR-%s-%04d', $current_year, $sequence_number);

    $generation_date = date('d F Y');
    $generation_datetime = date('d-m-Y H:i');
    $user_name = $this->session->userdata('userLoginName') ?? 'Customer';

    $data = [
        'ed' => (array)$ed,
        'report_id' => $report_id,
        'generation_date' => $generation_date,
        'generation_datetime' => $generation_datetime,
        'user_name' => $user_name,
        'city_name' => $city_name,
        'state_name' => $state_name,
        'customer_input' => $customer_input
    ];

    // Load PDF library (Dompdf)
    $this->load->library('pdf');
    $options = $this->pdf->option();
    $options->set('isRemoteEnabled', true);
    $dompdf = $this->pdf->load($options);

    // Render HTML from view
    $html = $this->load->view('front/ED_certificate', $data, true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    try {
        $dompdf->render();
    } catch (Exception $e) {
        log_message('error', 'Dompdf rendering failed: ' . $e->getMessage());
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to generate PDF: ' . $e->getMessage()
        ]);
        return;
    }

    // Save PDF
    $output = $dompdf->output();
    if (empty($output)) {
        log_message('error', 'Dompdf generated empty PDF output');
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to generate PDF: Empty output'
        ]);
        return;
    }
    $file_path = 'Uploads/certificates/ed_certificate_' . $ed_id . '_' . time() . '.pdf';
    $full_file_path = FCPATH . $file_path;
    if (!is_dir('Uploads/certificates')) {
        mkdir('Uploads/certificates', 0777, true);
    }
    if (!file_put_contents($full_file_path, $output)) {
        log_message('error', 'Failed to save PDF to ' . $full_file_path);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to save PDF'
        ]);
        return;
    }

    // Save certificate info in user_certificates table
    $property_address = $customer_input['address'] ?? $ed->property_address ?? '';
    $plot_no = $customer_input['plot_no'] ?? $ed->plot_no ?? 'N/A';

    $certificate_data = [
        'user_id' => $user_id,
        'certificate_type' => 'Govt. Property Attachment Verification',
        'certificate_name' => $report_id,
        'file_path' => $file_path,
        'created_at' => date('Y-m-d H:i:s'),
        'report_id' => $report_id,
        'user_input' => !empty($customer_input) ? json_encode($customer_input) : null,
        'property_address' => $property_address,
        'plot_no' => $plot_no
    ];
    $this->Mainmodel->save_user_certificate($certificate_data);

    // Send Email
    $this->load->library('PHPMailer_Lib');
    $email_data = [
        'toid' => $user_email,
        'name' => $user_name,
        'subject' => 'Your Govt. Property Attachment Verification Report is Ready',
        'message' => '<p>Dear ' . $user_name . ',</p>
                  <p>Thank you for choosing Proclee.com – India’s trusted platform for smarter, safer property decisions.</p>
                  <p>We’re happy to share that your Govt. Property Attachment Verification Report is ready.</p>
                  <p>
                <a href="' . base_url($file_path) . '" 
                   style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold;">
                   📄 Download Govt. Property Attachment Report (PDF)
                </a>
              </p>
                  <p><strong>But why stop at just one layer of verification?</strong><br>
                     Unlock More. Stay Safe. Verify All.</p>
                  <p>At Proclee.com, we go beyond the surface to protect your property investment from legal risks and hidden claims. With just one click, you can now verify:</p>
                  <ul>
                     <li>✅ RERA Project Approvals</li>
                     <li>✅ Town & Country Planning (TNCP) Records</li>
                     <li>✅ Court Case Checks (Civil)</li>
                     <li>✅ Public Notice</li>
                     <li>✅ Auction / Bank Mortgage Notices</li>
                  </ul>
                  <p>Or get the Comprehensive Property Verification Report – Everything you need to know, in one professionally prepared file.</p>
                  <p><em>"A home is forever. So should be your peace of mind."</em></p>
                  <p>Before you buy, invest, or loan, let Proclee verify what matters most.</p>
                  <p>Save time. Avoid fraud. Be future-ready.</p>'
    ];
    $email_result = $this->phpmailer_lib->sendmailfun($email_data);

    if ($email_result !== true) {
        log_message('error', 'Failed to send ED certificate email to ' . $user_email . ': ' . $email_result);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to send email: ' . $email_result
        ]);
        return;
    }

  $notice_image = !empty($case->pn_img)
    ? base_url('allimgs/legalServices/ed_list/' . $case->pn_img)
    : '';
    log_message('info', 'ED certificate email sent successfully to ' . $user_email);

    echo json_encode([
        'status' => 'success',
        'download_url' => base_url($file_path),
        'report_id' => $report_id,
        'notice_image' => $notice_image
    ]);
}
public function certificate_form(){
     if (!$this->session->userdata('userLoginID')) {
         $this->session->set_userdata('firstRefererLink', $this->uri->uri_string());
         redirect(base_url('user-login'));
        }
        $data['statedata'] = $this->Mainmodel->get_states(); // Make sure this returns an array of states
        $this->load->view('front/certificate_form', $data);
}
public function submit_certificate_form()
{
    $this->load->model('Mainmodel');
    $this->load->library('upload');
    $this->load->library('PHPMailer_Lib');

    // Get all POST data as array
    $data = $this->input->post();

    if (!$data) {
        echo json_encode(['status' => '0', 'message' => 'Invalid submission']);
        return;
    }

    // Prepare data to save
    $save_data = [
        'plot_no' => $data['plot_khasra_no'] ?? '',
        'khasra_no' => $data['plot_khasra_no'] ?? '',
        'colony_name' => $data['colony_name_village'] ?? '',
        'village' => $data['colony_name_village'] ?? '',
        //'tehsil' => $data['tehsil'] ?? '',
        'state_id' => $data['state_id'] ?? '',
        'city_id' => $data['city_id'] ?? '',
       // 'purpose' => $data['purpose'] ?? '',
        'plot_area' => $data['plot_area'] ?? '',
        'name' => $data['name'] ?? '',
        'email' => $data['email'] ?? '',
        'phone' => $data['phone'] ?? '',
        'address' => $data['address'] ?? '',
        'razorpay_payment_id' => $data['razorpay_payment_id'] ?? '',
        'order_id' => $data['service_order_id'] ?? '',
        'created_at' => date('Y-m-d H:i:s')
    ];

    // Handle file upload if any
    if (!empty($_FILES['document']['name'])) {
        $config['upload_path'] = './uploads/certificate_files/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|pdf';
        $config['max_size'] = 5120;
        $config['file_name'] = uniqid() . '_' . $_FILES['document']['name'];

        $this->upload->initialize($config);

        if ($this->upload->do_upload('document')) {
            $upload_data = $this->upload->data();
            $save_data['file_path'] = 'uploads/certificate_files/' . $upload_data['file_name'];
        } else {
            echo json_encode([
                'status' => '0',
                'message' => $this->upload->display_errors('', '')
            ]);
            return;
        }
    }

    // Save data using model
    $inserted = $this->Mainmodel->save_certificate_request($save_data);

    if ($inserted) {
        // Send email to user
        $user_email_data = [
    'toid' => $save_data['email'],
    'name' => $save_data['name'],
    'subject' => 'Confirmation: Property Verification Request Received – Proclee.com',
    'message' => '
        <p>Dear ' . $save_data['name'] . ',</p>

        <p>Thank you for choosing <strong>Proclee.com</strong> — we truly value your trust in making informed and secure property decisions.</p>

        <p>We’re happy to confirm that we have successfully received your request for a Property Verification Report. Below are the details submitted by you:</p>

        <ul>
            <li><strong>Plot Khasra Number:</strong> ' . $save_data['plot_no'] . '</li>
            <li><strong>Date & Time of Submission:</strong> ' . $save_data['created_at'] . '</li>
            <li><strong>Payment Status:</strong> Rs. 499 received successfully with thanks</li>
        </ul>

        <p>Our expert team is now carefully reviewing your request. Your detailed Property Verification Report will be shared with you shortly after a thorough check.</p>

        <p>If you have any questions or need assistance, feel free to contact our support team at <a href="mailto:support@proclee.com">support@proclee.com</a> — we’re here to help you every step of the way.</p>

        <p>Warm regards,<br>
        <strong>Team Proclee.com</strong><br>
        Contact: +91 7880 127123<br>
        <em>Your trusted companion in safe and smart property decisions.</em></p>
    '
];

        
        $user_email_result = $this->phpmailer_lib->sendmailfun($user_email_data);

        // Send email to admin
        $admin_email_data = [
            'toid' => 'nishant.snginfo@gmail.com', // Replace with actual admin email
            'name' => 'Admin',
            'subject' => 'New Certificate Request Submitted',
            'message' => '<p>Dear Admin,</p>
                        <p>A new certificate request has been submitted with the following details:</p>
                        <ul>
                            <li>User Name: ' . $save_data['name'] . '</li>
                            <li>User Email: ' . $save_data['email'] . '</li>
                            <li>Order ID: ' . $save_data['order_id'] . '</li>
                            <li>Plot Number: ' . $save_data['plot_no'] . '</li>
                            <li>Submission Date: ' . $save_data['created_at'] . '</li>
                        </ul>
                        <p>Please review the request in the admin panel.</p>
                        <p>Best Regards,<br>Proclee.com System</p>'
        ];
        
        $admin_email_result = $this->phpmailer_lib->sendmailfun($admin_email_data);

        // Check email sending results
        if ($user_email_result !== true || $admin_email_result !== true) {
            log_message('error', 'Failed to send certificate request emails. User email status: ' . $user_email_result . ', Admin email status: ' . $admin_email_result);
        }

        echo json_encode([
            'status' => '1',
            'message' => 'Certificate request submitted successfully.',
            'csrfTokenName' => $this->security->get_csrf_token_name(),
            'csrfHash' => $this->security->get_csrf_hash()
        ]);
    } else {
        echo json_encode([
            'status' => '0',
            'message' => 'Failed to save certificate request.'
        ]);
    }
}


      public function RazorPayOrder()
{
    $key_id = defined('RAZOR_PAY_KEY_ID') ? RAZOR_PAY_KEY_ID : 'rzp_live_80I63L2zqN9ZXw';
    $key_secret = defined('RAZOR_KEY_SECRET') ? RAZOR_KEY_SECRET : 'J1vSZKJ0oc7Vb383Dz953yy6';
    $document_amount = $this->input->post('amount') ?? $this->input->get('amount');
    $category_id = $this->input->post('category_id') ?? 4; // Default to 4 if not provided

    $receipt = uniqid();
    $amount_in_paise = (int) round($document_amount); // Convert to paise

    $fields = [
        "amount" => $amount_in_paise,
        "currency" => 'INR',
        "receipt" => $receipt,
        "partial_payment" => false,
        "first_payment_min_amount" => $amount_in_paise,
        "payment_capture" => 1,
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

    if ($response === false || $http_status != 200) {
        log_message('error', 'Failed to create Razorpay order: HTTP ' . $http_status);
        echo json_encode([
            'status' => 0,
            'message' => 'Failed to create Razorpay order'
        ]);
        return;
    }

    $order = json_decode($response, true);

    // Create or update tbl_service_payment record
    $payment_data = [
        'order_id' => $order['id'],
        'category_id' => $category_id,
        'amount' => $document_amount,
        'payment_status' => 0,
        'status' => 0,
        'user_id' => $this->session->userdata('userLoginID') ?? null,
        'created_at' => date('Y-m-d H:i:s')
    ];

    $service_payment_id = $this->Mainmodel->insertdata("tbl_service_payment", $payment_data);
    if ($service_payment_id) {
        $this->session->set_userdata('service_payment_id', $service_payment_id);
        log_message('debug', 'Created payment record ID: ' . $service_payment_id . ' for order_id: ' . $order['id']);
    } else {
        log_message('error', 'Failed to create payment record for order_id: ' . $order['id']);
        echo json_encode([
            'status' => 0,
            'message' => 'Failed to create payment record'
        ]);
        return;
    }

    // Return order info with CSRF tokens
    echo json_encode([
        'status' => 1,
        'id' => $order['id'], // Changed 'order_id' to 'id' to match JavaScript expectation
        'amount' => $order['amount'],
        'currency' => $order['currency'],
        'csrfTokenName' => $this->security->get_csrf_token_name(),
        'csrfHash' => $this->security->get_csrf_hash()
    ]);
}

public function RazorPayOrdernew()
{
    $key_id = defined('RAZOR_PAY_KEY_ID') ? RAZOR_PAY_KEY_ID : 'rzp_live_80I63L2zqN9ZXw';
    $key_secret = defined('RAZOR_KEY_SECRET') ? RAZOR_KEY_SECRET : 'J1vSZKJ0oc7Vb383Dz953yy6';
    $document_amount = $this->input->post('amount');

    if (!$document_amount || !is_numeric($document_amount)) {
        echo json_encode(['error' => 'Invalid amount']);
        return;
    }

    $receipt = uniqid();
    $amount_in_paise = (int) ($document_amount * 100); // ₹ to paise

    $fields = [
        "amount" => $amount_in_paise,
        "currency" => 'INR',
        "receipt" => $receipt,
        "payment_capture" => 1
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
    $curl_error = curl_error($ch);
    curl_close($ch);

    if ($response === false || $http_status != 200) {
        echo json_encode([
            'error' => $curl_error ?: 'Unable to create Razorpay order',
            'csrfTokenName' => $this->security->get_csrf_token_name(),
            'csrfHash' => $this->security->get_csrf_hash()
        ]);
        return;
    }

    $order = json_decode($response, true);

    echo json_encode([
        'id' => $order['id'],
        'amount' => $order['amount'],
        'currency' => $order['currency'],
        'status' => '1',
        'csrfTokenName' => $this->security->get_csrf_token_name(),
        'csrfHash' => $this->security->get_csrf_hash()
    ]);
}
public function save_certificate($certificate_type, $certificate_name, $file_path, $user_input = null, $property_address = null)
{
    $user_id = $this->session->userdata('userLoginID');
    $this->load->model('Mainmodel');
    $data = [
        'user_id'           => $user_id,
        'certificate_type'  => $certificate_type,
        'certificate_name'  => $certificate_name,
        'file_path'         => $file_path,
        'created_at'        => date('Y-m-d H:i:s'),
        'user_input'        => $user_input ? json_encode($user_input) : null,
        'property_address'  => $property_address
    ];
    $this->Mainmodel->save_user_certificate($data);
}

public function certificate_contact_direct()
{
    $status = [];
    $final_data = [];
    if (function_exists('date_default_timezone_set')) {
        date_default_timezone_set("Asia/Kolkata");
    }

    $date = date("Y-m-d, h:i:sa");
    $created_at = array("created_at" => $date);
    $data = $_POST;

    // Check various tables for status related to the submitted data
    $public_purchase = $this->Mainmodel->getstatusrow("tbl_public_notice", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
    $public_dispute = $this->Mainmodel->getstatusrow("tbl_public_notice", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
    $court = $this->Mainmodel->getstatusrow("tbl_property_courtcase", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
    $tncp = $this->Mainmodel->getstatusrow("tbl_tncp", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
    $rera = $this->Mainmodel->getstatusrow("tbl_rera", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));
    $auction = $this->Mainmodel->getstatusrow("tbl_auction_notice", array('plot_no' => $data['sel_plot_no'], 'khasra_no' => $data['sel_khasra_no'], 'colony_name' => $data['sel_colony_name'], 'town' => $data['sel_town']));

    $status['publicnotice'] = (!empty($public_purchase)) ? 1 : 0;
    $status['property_dispute'] = (!empty($public_dispute)) ? 1 : 0;
    $status['rera'] = (!empty($rera)) ? 1 : 0;
    $status['courtcase'] = (!empty($court)) ? 1 : 0;
    $status['tncp'] = (!empty($tncp)) ? 1 : 0;
    $status['auction'] = (!empty($auction)) ? 1 : 0;

    $this->session->set_userdata('statustable', $status);

    $amount = $this->Mainmodel->gettablerow("tbl_amount", array('id' => 1));
    $final_data = array_merge($created_at, $data);
    $final_data['amount'] = $amount->amount;

    $status_data = $this->session->userdata('statustable');
    $search_data = $this->session->userdata('serchdata');
    $final_data = array_merge($final_data, $search_data, $status_data);

    // Insert data into the 'certificate_contact' table
    $this->db->insert('certificate_contact', $final_data);
    $insert_id = $this->db->insert_id();

    if ($insert_id != '') {
        $this->session->set_userdata('certi_payid', $insert_id);

        // Directly generate certificate (no payment)
        $orderid = "Proclee-" . $insert_id;
        $certificate_no = "PROCLEE/" . date('y') . "-" . date('y', strtotime('+1 year')) . "/" . $insert_id;
        $this->Mainmodel->updatedata('certificate_contact', array('id' => $insert_id), array(
            'order_id' => $orderid,
            'certificate_no' => $certificate_no,
            'payment_id' => 'DIRECT-' . uniqid(),
            'payment_status' => 1
        ));

        
        // Redirect or return JSON as needed
        // For AJAX:
        echo json_encode([
            'status' => 'success',
            'message' => 'Certificate generated successfully.',
            'certificate_id' => $insert_id,
            'certificate_no' => $certificate_no
        ]);
        exit;
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to generate certificate.'
        ]);
        exit;
    }
}
public function save_form_data() {
    $form_data = [
        'plot_no' => $this->input->post('plot_no'),
        'khasra_no' => $this->input->post('khasra_no'),
        'name' => $this->input->post('name'),
        'colony_name' => $this->input->post('colony_name'),
        'area' => $this->input->post('area'),
        'tehsil' => $this->input->post('tehsil'),
        'address' => $this->input->post('address'),
        'city_id' => $this->input->post('city_id'),
        'state_id' => $this->input->post('state_id'),
        'city_name' => $this->input->post('city_name'), // Store city_name
        'state_name' => $this->input->post('state_name') // Store state_name
    ];
    
    // Save to session
    $this->session->set_userdata('form_data', $form_data);
    
    // Return updated CSRF token
    $response = [
        'csrfTokenName' => $this->security->get_csrf_token_name(),
        'csrfHash' => $this->security->get_csrf_hash()
    ];
    echo json_encode($response);
}
  public function certificate_process()
    {
        $this->load->model('Mainmodel');
        $this->load->library('PHPMailer_Lib');

        $allowed_emails = ['admin@proclee.com', 'bypass@domain.com'];

        // Set timezone
        if (function_exists('date_default_timezone_set')) {
            date_default_timezone_set("Asia/Kolkata");
        }

        $date = date("Y-m-d, h:i:sa");
        $created_at = ["created_at" => $date];
        $data = $this->input->post();

        // Validate input
        if (empty($data)) {
            echo json_encode(['status' => '0', 'message' => 'Invalid submission']);
            return;
        }

        // Map form inputs to expected data structure
        $form_data = [
            'sel_plot_no' => $data['sel_plot_no'] ?? '',
            'sel_khasra_no' => $data['sel_khasra_no'] ?? '',
            'sel_colony_name' => $data['sel_colony_name'] ?? '',
            'sel_town' => $data['sel_town'] ?? '',
            'sel_address' => $data['sel_address'] ?? '',
            'sel_tehsil' => $data['sel_tehsil'] ?? '',
            'sel_city_id' => $data['sel_city_id'] ?? '',
            'uname' => $data['uname'] ?? '',
            'email' => $data['email'] ?? '',
            'mobile' => $data['mobile'] ?? '',
            'city' => $data['city'] ?? '',
            'addressn' => $data['addressn'] ?? '',
            'purpose' => $data['purpose'] ?? '',
            'is_no_data' => $data['is_no_data'] ?? '1'
        ];

        // Check various tables for status
        $public_purchase = $this->Mainmodel->getstatusrow("tbl_public_notice", [
            'plot_no' => $form_data['sel_plot_no'],
            'khasra_no' => $form_data['sel_khasra_no'],
            'colony_name' => $form_data['sel_colony_name'],
            'town' => $form_data['sel_town']
        ]);
        $public_dispute = $this->Mainmodel->getstatusrow("tbl_public_notice", [
            'plot_no' => $form_data['sel_plot_no'],
            'khasra_no' => $form_data['sel_khasra_no'],
            'colony_name' => $form_data['sel_colony_name'],
            'town' => $form_data['sel_town']
        ]);
        $court = $this->Mainmodel->getstatusrow("tbl_property_courtcase", [
            'plot_no' => $form_data['sel_plot_no'],
            'khasra_no' => $form_data['sel_khasra_no'],
            'colony_name' => $form_data['sel_colony_name'],
            'town' => $form_data['sel_town']
        ]);
        $tncp = $this->Mainmodel->getstatusrow("tbl_tncp", [
            'plot_no' => $form_data['sel_plot_no'],
            'khasra_no' => $form_data['sel_khasra_no'],
            'colony_name' => $form_data['sel_colony_name'],
            'town' => $form_data['sel_town']
        ]);
        $rera = $this->Mainmodel->getstatusrow("tbl_rera", [
            'plot_no' => $form_data['sel_plot_no'],
            'khasra_no' => $form_data['sel_khasra_no'],
            'colony_name' => $form_data['sel_colony_name'],
            'town' => $form_data['sel_town']
        ]);
        $auction = $this->Mainmodel->getstatusrow("tbl_auction_notice", [
            'plot_no' => $form_data['sel_plot_no'],
            'khasra_no' => $form_data['sel_khasra_no'],
            'colony_name' => $form_data['sel_colony_name'],
            'town' => $form_data['sel_town']
        ]);

        // Set status flags
        $status = [
            'publicnotice' => (!empty($public_purchase)) ? 1 : 0,
            'property_dispute' => (!empty($public_dispute)) ? 1 : 0,
            'rera' => (!empty($rera)) ? 1 : 0,
            'courtcase' => (!empty($court)) ? 1 : 0,
            'tncp' => (!empty($tncp)) ? 1 : 0,
            'auction' => (!empty($auction)) ? 1 : 0
        ];

        $this->session->set_userdata('statustable', $status);

        // Get amount and prepare final data
        $amount = $this->Mainmodel->gettablerow("tbl_amount", ['id' => 1]);
        $final_data = array_merge($created_at, $form_data, [
            'amount' => $amount->amount
        ], $this->session->userdata('serchdata') ?? [], $status);

        // Insert data into certificate_contact table
        $this->db->insert('certificate_contact', $final_data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            $this->session->set_userdata('certi_payid', $insert_id);

            // Generate order ID and certificate number
            $orderid = "Proclee-" . $insert_id;
            $certificate_no = "PROCLEE/" . date('y') . "-" . date('y', strtotime('+1 year')) . "/" . $insert_id;

            // Update certificate_contact with order details
            $this->Mainmodel->updatedata('certificate_contact', ['id' => $insert_id], [
                'order_id' => $orderid,
                'certificate_no' => $certificate_no,
                'payment_id' => 'BYPASS-' . uniqid(),
                'payment_status' => 1
            ]);

            // Get inserted data for notifications
            $get_data = $this->Mainmodel->gettablerow("certificate_contact", ['id' => $insert_id]);

            // Send SMS notification
            $cert_id = base64_encode($insert_id);
            $msg = 'Dear ' . $get_data->uname . ', Thanks for choosing Proclee.com. Your Proclee Property Verification Report is ready to download. Kindly Download Report or visit https://www.proclee.com/certificate/?' . $cert_id . ' In case of any queries or feedback, kindly visit https://www.proclee.com/feedback-form';
            $this->main_lib->send_sms($get_data->mobile, $msg, '1707174607911964917');

            // Prepare certificate PDF path (assuming it's generated and stored on the server)
            $pdf_path = FCPATH . "certificates/" . $certificate_no . ".pdf";

            // Send email to user
            $user_email_data = [
                'toid' => $get_data->email,
                'name' => $get_data->uname ?? 'Sir/Madam',
                'subject' => 'Your Property Verification Report is Ready – Download Now',
                'message' => '<p>Dear ' . $get_data->uname . ',</p>
                            <p>Thank you for choosing Proclee.com — we value your trust in securing your property decisions.</p>
                            <p>We’re pleased to inform you that your Comprehensive Property Verification Report, based on the details you submitted, is now ready.</p>
                            <p>Please <a href="' . base_url("certificate/?" . base64_encode($insert_id)) . '">click here to download the PDF report</a> to view complete details.</p>
                            <p>At Proclee.com, we believe every property buyer deserves clarity, confidence, and complete transparency. Our platform verifies property notices from public records, courts, banks, and government bodies — so you don’t fall into legal or financial traps unknowingly.</p>
                            <p>We’re here to help you make safe, smart, and stress-free property decisions.</p>
                            <p>Warm regards,<br>Team Proclee.com<br>Building trust, one property at a time.</p>'
            ];

            // Add PDF attachment if it exists
            if (file_exists($pdf_path)) {
                $user_email_data['attachment'] = [
                    'path' => $pdf_path,
                    'name' => 'Property_Verification_Report_' . $certificate_no . '.pdf'
                ];
            }

            $user_email_result = $this->phpmailer_lib->sendmailfun($user_email_data);

            // Send email to admin
            $admin_email_data = [
                'toid' => 'admin@proclee.com',
                'name' => 'Admin',
                'subject' => 'New Property Verification Report Request',
                'message' => '<p>Dear Admin,</p>
                            <p>A new property verification report request has been submitted with the following details:</p>
                            <ul>
                                <li>User Name: ' . $get_data->uname . '</li>
                                <li>User Email: ' . $get_data->email . '</li>
                                <li>Order ID: ' . $orderid . '</li>
                                <li>Certificate Number: ' . $certificate_no . '</li>
                                <li>Plot Number: ' . $get_data->sel_plot_no . '</li>
                                <li>Submission Date: ' . $date . '</li>
                            </ul>
                            <p>Please review the request in the admin panel.</p>
                            <p>Best Regards,<br>Proclee.com System</p>'
            ];
            $admin_email_result = $this->phpmailer_lib->sendmailfun($admin_email_data);

            // Log email failures if any
            if ($user_email_result !== true || $admin_email_result !== true) {
                log_message('error', 'Failed to send certificate emails. User email status: ' . $user_email_result . ', Admin email status: ' . $admin_email_result);
            }

            // Prepare response
            $pdfurl = base_url("certificate/?" . base64_encode($insert_id));
            $this->session->unset_userdata('certi_payid');

            echo json_encode([
                'status' => '1',
                'message' => 'Certificate request processed successfully.',
                'certificate_id' => $cert_id,
                'redirect_url' => $pdfurl,
                'csrfTokenName' => $this->security->get_csrf_token_name(),
                'csrfHash' => $this->security->get_csrf_hash()
            ]);
        } else {
            echo json_encode([
                'status' => '0',
                'message' => 'Failed to process certificate request.'
            ]);
        }
    }
    public function save_paid_data() {
    $data = [
        'user_id' => $this->input->post('user_id'),
        'rera_id' => $this->input->post('rera_id'),
        'payment_status' => $this->input->post('payment_status'),
        'status' => $this->input->post('status')
    ];
    $this->Mainmodel->insert('tbl_paid_data', $data);
    echo json_encode(['status' => 'success']);
}
public function save_paid_data_tncp() {
    $data = [
        'user_id' => $this->input->post('user_id'),
        'tncp_id' => $this->input->post('tncp_id'),
        'payment_status' => $this->input->post('payment_status'),
        'status' => $this->input->post('status')
    ];
    $this->Mainmodel->insert('tbl_paid_data_tncp', $data);
    echo json_encode(['status' => 'success']);
}
public function save_paid_data_auction() {
    $data = [
        'user_id'        => $this->input->post('user_id'),
        'auction_id'     => $this->input->post('auction_id'),
        'payment_status' => $this->input->post('payment_status'),
        'status'         => $this->input->post('status'),
        'unlock_source'  => $this->input->post('unlock_source'),  // free or paid
        'subscription_id'=> $this->input->post('subscription_id')
    ];

    $this->Mainmodel->insert('tbl_paid_data_auction', $data);

    echo json_encode(['status' => 'success']);
}
public function save_paid_data_courtcase() {
    $data = [
        'user_id' => $this->input->post('user_id'),
        'courtcase_id' => $this->input->post('courtcase_id'),
        'payment_status' => $this->input->post('payment_status'),
        'status' => $this->input->post('status')
    ];
    $this->Mainmodel->insert('tbl_paid_data_courtcase', $data);
    echo json_encode(['status' => 'success']);
}
public function save_paid_data_publicnotice() {
    $data = [
        'user_id' => $this->input->post('user_id'),
        'publicnotice_id' => $this->input->post('publicnotice_id'),
        'payment_status' => $this->input->post('payment_status'),
        'status' => $this->input->post('status'),
        'generated_report' => 'null'
    ];
    $this->Mainmodel->insert('tbl_paid_data_publicnotice', $data);
    echo json_encode(['status' => 'success']);
}
public function log_notice_click()
{
    if ($this->input->is_ajax_request()) {
        $notice_id = $this->input->post('notice_id');
        $action = $this->input->post('action');
        $user_id = $this->session->userdata('userLoginID') ? $this->session->userdata('userLoginID') : 'Guest';
        
        $log_message = "User clicked on public notice with ID: " . $notice_id . ", Action: " . $action;
        $this->Mainmodel->user_logs(
            "Public Notice Click",
            $log_message,
            5 // Category ID for Public Notices
        );
        
        echo json_encode(['status' => 'success']);
    } else {
        show_404();
    }
}
public function log_act_law_click() {
    // Load the model if not already loaded
    $this->load->model('Mainmodel');

    // Get or generate a unique identifier for anonymous users
    $user_id = $this->session->userdata('userLoginID');
    if (!$user_id) {
        // Check if anonymous ID exists in session
        $anonymous_id = $this->session->userdata('anonymous_id');
        if (!$anonymous_id) {
            // Generate a unique anonymous ID (e.g., random string or timestamp-based)
            $anonymous_id = 'ANON_' . uniqid();
            $this->session->set_userdata('anonymous_id', $anonymous_id);
        }
        $user_id = $anonymous_id; // Use anonymous ID as user_id
    }

    // Get POST data
    $d_id = $this->input->post('d_id');
    $title = $this->input->post('title');

    // Validate input
    if (empty($d_id) || empty($title)) {
        echo json_encode(array('status' => 'error', 'message' => 'Invalid input'));
        return;
    }

    // Prepare data for insertion
    $data = array(
        'user_id' => $user_id,
        'message' => 'Clicked on Act/Law: ' . $title,
        'searched_parameters' => json_encode(array('d_id' => $d_id, 'title' => $title)),
        'result_get' => $title,
        'time' => date('Y-m-d H:i:s')
    );

    // Insert into tbl_search_thing
    $this->Mainmodel->insert_data('tbl_search_thing', $data);

    // Return success response
    echo json_encode(array('status' => 'success'));
}
public function live_auctions()
{
    // if (!$this->session->userdata('userLoginID')) {
    //     $this->session->set_userdata('firstRefererLink', $this->uri->uri_string());
    //     redirect(base_url('user-login'));
    // }
    $today = date('Y-m-d');
    $this->load->model('Mainmodel');
    $this->Mainmodel->user_logs(
        "Visited Live Auctions Page",
        "User accessed the live auctions page",
        8 // Category ID for Auction Notices
    );

    // Define allowed emails
    $allowed_emails = ['allowed2@example.com'];

    // Initialize pagination
    $this->load->library('pagination');
    $config['base_url'] = base_url('welcome/live_auctions');
    $config['per_page'] = 4;
    $config['uri_segment'] = 3;
    $config['use_page_numbers'] = TRUE;

     $state = $this->input->get('state', TRUE);
    $city = $this->input->get('city', TRUE);
    $search = $this->input->get('search', TRUE);
    
     $min = $this->input->get('reserved_amount_min', TRUE);
    $max = $this->input->get('reserved_amount_max', TRUE);

    // Clean numeric extraction from reserved amount
    $field = "CAST(REPLACE(reserved_auction_amt, ',', '') AS UNSIGNED)";

    // Query to fetch live auctions with grouping (without limit for counting valid rows)
  $this->db->select("
    MIN(id) AS id,
    MIN(name) AS name,
    MIN(address) AS address,
    MIN(type_of_property) AS type_of_property,
    MIN(news_id) AS news_id,
    MIN(reserved_auction_amt) AS reserved_auction_amt,
    MAX(date_of_bid) AS date_of_bid,
    MIN(location_of_property) AS location_of_property,
    MIN(bank_name) AS bank_name,
    MIN(pn_img) AS pn_img,
    MIN(full_img) AS full_img,
    MIN(finaldate_auction) AS finaldate_auction,
    MIN(date_of_notice) AS date_of_notice,
    MIN(link) AS link
");

    $this->db->where('delete_status', 1);
    $this->db->where('pn_status', 1);
    $this->db->where('finaldate_auction >=', $today);
    if ($state && $state !== 'all') {
    $this->db->where('state_id', (int)$state);
}

if ($city && $city !== 'all') {
    $this->db->where('city_id', (int)$city);
}
   if ($min !== '' && $min !== null) $this->db->where("$field >=", (int)$min);
    if ($max !== '' && $max !== null) $this->db->where("$field <=", (int)$max);

    if ($search) {
        $this->db->group_start();
        $this->db->like('name', $search);
        $this->db->or_like('address', $search);
        $this->db->or_like('bank_name', $search);
        $this->db->or_like('location_of_property', $search);
        $this->db->or_like('reserved_auction_amt', $search);
        $this->db->group_end();
    }
    $this->db->group_by(['plot_no', 'khasra_no', 'city_id', 'colony_name', 'town']);
  $this->db->order_by('date_of_notice', 'ASC');


    $all_auctions_query = $this->db->get('tbl_auction_notice');

    if ($all_auctions_query === FALSE) {
        log_message('error', 'Database query failed in live_auctions: ' . $this->db->last_query());
        show_error('Database query failed. Please try again.', 500);
    }
    $all_auctions = $all_auctions_query->result();

    // Filter auctions with valid date format
    $valid_auctions = array_filter($all_auctions, function ($auction) {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $auction->finaldate_auction);
    });
    $config['total_rows'] = count($valid_auctions);

    // Reinitialize pagination with correct total_rows
    $config['full_tag_open'] = '<ul class="pagination justify-content-center mt-4">';
    $config['full_tag_close'] = '</ul>';
    $config['first_link'] = 'First';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['last_link'] = 'Last';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['next_link'] = '»';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['prev_link'] = '«';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['attributes'] = ['class' => 'page-link'];
    $config['cur_page'] = ($this->uri->segment(3)) ? (int)$this->uri->segment(3) : 1;
    $this->pagination->initialize($config);

    $page = ($this->uri->segment(3)) ? (int)$this->uri->segment(3) : 1;
$page = max(1, $page); // <-- FIX: prevent page=0
$offset = ($page - 1) * $config['per_page'];


    // Fetch paginated data
  $this->db->select("
    MIN(id) AS id,
    MIN(name) AS name,
    MIN(address) AS address,
    MIN(type_of_property) AS type_of_property,
    MIN(news_id) AS news_id,
    MIN(reserved_auction_amt) AS reserved_auction_amt,
    MAX(date_of_bid) AS date_of_bid,
    MIN(location_of_property) AS location_of_property,
    MIN(bank_name) AS bank_name,
    MIN(pn_img) AS pn_img,
    MIN(full_img) AS full_img,
    MIN(finaldate_auction) AS finaldate_auction,
    MIN(date_of_notice) AS date_of_notice,
    MIN(link) AS link
");

    $this->db->where('delete_status', 1);
    $this->db->where('pn_status', 1);
    $this->db->where('finaldate_auction >=', $today);
    if ($state && $state !== 'all') {
    $this->db->where('state_id', (int)$state);
}

if ($city && $city !== 'all') {
    $this->db->where('city_id', (int)$city);
}


   if ($min !== '' && $min !== null) $this->db->where("$field >=", (int)$min);
    if ($max !== '' && $max !== null) $this->db->where("$field <=", (int)$max);

    if ($search) {
        $this->db->group_start();
        $this->db->like('name', $search);
        $this->db->or_like('address', $search);
        $this->db->or_like('bank_name', $search);
        $this->db->or_like('location_of_property', $search);
        $this->db->or_like('reserved_auction_amt', $search);
        $this->db->group_end();
    }
    $this->db->group_by(['plot_no', 'khasra_no', 'city_id', 'colony_name', 'town']);
    $this->db->order_by('date_of_notice', 'ASC');
    $this->db->limit($config['per_page'], $offset);
    $query = $this->db->get('tbl_auction_notice');

    if ($query === FALSE) {
        log_message('error', 'Database query failed in live_auctions: ' . $this->db->last_query());
        show_error('Database query failed. Please try again.', 500);
    }
    $live_auctions = $query->result();

   $states = $this->db->order_by('st_name', 'ASC')->get('tbl_state')->result();

   $cities = [];
    if ($state && $state !== 'all') {
        $this->db->select('cid, name');
        $this->db->where('st_id', $state);
        $this->db->order_by('name', 'ASC');
        $cities = $this->db->get('tbl_city')->result();
    } else {
    $this->db->select('tbl_city.cid, tbl_city.name');
    $this->db->from('tbl_city');
    $this->db->join('tbl_auction_notice', 'tbl_auction_notice.city_id = tbl_city.cid', 'inner');
    $this->db->where('tbl_auction_notice.delete_status', 1);
    $this->db->where('tbl_auction_notice.pn_status', 1);
    $this->db->where('tbl_auction_notice.finaldate_auction >=', $today);
    $this->db->group_by('tbl_city.cid'); // unique cities
    $this->db->order_by('tbl_city.name', 'ASC');
    $cities = $this->db->get()->result();
    }

    // Initialize HTML output for cards
$html = '<div style="text-align:center; margin:20px 0;">
    <span style="
        display:inline-block;
        padding:8px 18px;
        background:#0A475F;
        color:#fff;
        font-size:15px;
        font-weight:600;
        border-radius:25px;
        box-shadow:0 4px 10px rgba(0,0,0,0.15);
    ">
Showing ' . $config['total_rows'] . ' Live Auctions
    </span>
</div>';

    $html .= '<div class="auction-grid">';

    $user_id = $this->session->userdata('userLoginID') ?: null;
    $user_email = $this->session->userdata('userLoginEmail') ?: '';
    $document_amount = $this->getDocumentAmount() ?: 200;

    if (!empty($live_auctions)) {
        foreach ($live_auctions as $value) {
            // Validate finaldate_auction format (YYYY-MM-DD)
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value->finaldate_auction)) {
                continue;
            }

            $address = substr($value->address, 0, 50);
            $is_unlocked = false;

            if ($user_id) {
                $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_auction', [
                    'user_id' => $user_id,
                    'auction_id' => $value->id,
                    'payment_status' => 1,
                    'status' => 1
                ]);
                $is_unlocked = !empty($paid_data) || in_array($user_email, $allowed_emails);
            } else {
                $is_unlocked = in_array($user_email, $allowed_emails);
            }

            $news = isset($value->news_id)
                ? $this->Mainmodel->gettablerow('tbl_newspaper', ['news_id' => $value->news_id])
                : false;

            $pn_image_url = isset($value->pn_img) && $value->pn_img ? 'https://www.proclee.com/allimgs/legalServices/auctionNotice/' . $value->pn_img : '';
            $full_image_url = isset($value->full_img) && $value->full_img ? 'https://www.proclee.com/allimgs/legalServices/auctionNotice/fullimg_auction/' . $value->full_img : '';



            $html .= '<div class="auction-card">
                    <div id="notice-' . $value->id . '" class="noticeafter">
                        <h4 style="margin-bottom: 0px; font-size: 18px; color: rgb(0,0,0);">
                            <strong>Name: </strong>' . htmlspecialchars($value->name) . '
                        </h4>';

$cleanAddress = strip_tags($value->address);
$cleanAddress = preg_replace('/\s+/', ' ', $cleanAddress);

// Add space after commas and slashes so browser can wrap correctly
$cleanAddress = str_replace([",", "/"], [", ", "/ "], $cleanAddress);

// Display formatted version
$displayAddress = $cleanAddress;

$showReadMore = strlen($cleanAddress) > 120;
// Adjust limit if needed

$html .= '
<div style="margin-bottom:15px; font-size:16px; color:#000;">
    <strong>Address:</strong>

<span class="address-text clamp" id="addr-' . $value->id . '" style="
        display: -webkit-box !important;
        -webkit-box-orient: vertical !important;
        overflow: hidden !important;
        white-space: normal !important;
        text-overflow: ellipsis;
        word-break: break-all !important;
        font-size:16px;
        color:#000;
">' . htmlspecialchars($displayAddress) . '</span>';

    
if ($showReadMore) {
    $html .= '
    <a href="javascript:void(0)" class="read-more"
       data-target="addr-' . $value->id . '"
       style="color:#007bff; font-size:14px; font-weight:600; margin-top:4px; display:inline-block;">
       Read More
    </a>';
}

$html .= '</div>';

if (!empty($value->reserved_auction_amt) && $value->reserved_auction_amt > 0) {
    $html .= '
    <p style="margin-bottom:15px; font-size:16px; color:#000;">
        <strong>Reserved Amount:</strong> ₹' . htmlspecialchars($value->reserved_auction_amt) . '
    </p>';
}

/*$html .= '
<p style="margin-bottom:15px; font-size:16px; color:#000;">
    <strong>Reserved Amount:</strong> ₹' . htmlspecialchars($value->reserved_auction_amt) . '
</p>
';*/

if (!empty($value->date_of_bid)) {
    $html .= '
<p style="margin-bottom:15px; font-size:16px; color:#000;">
    <strong>Last Date to Apply:</strong> ' . date("d-m-Y", strtotime($value->date_of_bid)) . '
</p>
';
}



            $html .= '
                        <div style="transition: filter 0.3s ease;">
                            <strong>Bank Name: </strong>
                            <p class="blur-content-' . $value->id . '" style="margin-bottom: 15px; font-size: 14px; color: rgb(0,0,0);' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . 'display:inline-block">
                                ' . htmlspecialchars($value->bank_name) . '
                            </p>
                            <br>
                            <strong>Location Of Property: </strong>
                            <p class="blur-content-' . $value->id . '" style="margin-bottom: 15px; font-size: 14px; color: rgb(0,0,0);' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . 'display:inline-block">
                                ' . htmlspecialchars($value->location_of_property) . '
                            </p>
                            <br>
                            <strong>Final Auction Date: </strong>
                            <p class="blur-content-' . $value->id . '" style="margin-bottom: 15px; font-size: 14px; color: rgb(0,0,0);' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . 'display:inline-block">
                                ' . htmlspecialchars(date('d-m-Y', strtotime($value->finaldate_auction))) . '
                            </p>
                            <br>
                            <strong>Newspaper Name: </strong>
                            <p class="blur-content-' . $value->id . '" style="margin-bottom: 15px; font-size: 14px; color: rgb(0,0,0);' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . 'display:inline-block">
                                ' . ($news ? htmlspecialchars($news->name) : 'N/A') . '
                            </p>
                            <br>
                            <strong>Published Date: </strong>
                            <p class="blur-content-' . $value->id . '" style="margin-bottom: 10px; font-size: 14px; color: rgb(0,0,0);' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . 'display:inline-block">
                                ' . date('d-m-Y', strtotime($value->date_of_notice)) . '
                            </p>
                            <br>';

          // Only display link if it is not null or empty
if (!empty($value->link)) {
    // Split the links by comma
    $links = explode(',', $value->link);

    // Handle the first link inline after "Link:"
    $first = trim(array_shift($links));
    if (!preg_match('/^https?:\/\//', $first)) {
        $first = 'http://' . $first;
    }

    $html .= '<p class="blur-content-' . $value->id . '" style="margin-bottom:5px; font-size:14px; color:#000;'
           . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' 
                          : 'filter: blur(5px); pointer-events: none; user-select: none;') 
           . ' display:block;">';
    $html .= '<strong>Link: </strong><a href="' . htmlspecialchars($first) . '" target="_blank" style="color: blue; text-decoration: underline;">'
           . htmlspecialchars($first) . '</a>';
    $html .= '</p>';

    // Handle remaining links, one per line
    foreach ($links as $link) {
        $trimmed = trim($link);
        if (!preg_match('/^https?:\/\//', $trimmed)) {
            $trimmed = 'http://' . $trimmed;
        }

        $html .= '<p class="blur-content-' . $value->id . '" style="margin:5px 0; font-size:14px; color:#000;'
               . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' 
                              : 'filter: blur(5px); pointer-events: none; user-select: none;') 
               . ' display:block;">';
        $html .= '<a href="' . htmlspecialchars($trimmed) . '" target="_blank" style="color: blue; text-decoration: underline;">'
               . htmlspecialchars($trimmed) . '</a>';
        $html .= '</p>';
    }
}



            $html .= '
                            <div class="d-flex" style="display: flex; gap: 8px; flex-wrap: wrap;">
                                <button class="btn btn-primary view-auction-image-btn blur-content-' . $value->id . '" 
                                    data-id="' . $value->id . '" 
                                    data-image="' . $pn_image_url . '"
                                    style="' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . 'padding: 6px 10px; font-size: 12px; width: 140px; background-color: #0A475F; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
                                    <i class="fas fa-image"></i> View Auction Notice
                                </button>
                        <a href="' . base_url('welcome/viewauction?id=' . $value->id . '&detailtype=detail&news_id=' . $value->news_id) . '"
   class="btn btn-success btn-sm ms-2 view-auction-btn blur-content-' . $value->id . '" 
   data-id="' . $value->id . '" 
   data-type="detail"
   data-newsid="' . $value->news_id . '" 
                                    style="' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . 'padding: 6px 10px; font-size: 12px; background-color: #0A475F; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
                                    View Details
                                </a>
                            </div>
                        </div>';

                      if (!$is_unlocked) {

$html .= '
<style>
    /* Fix click issues + mobile responsiveness */
    .unlock-3d-final {
        transition: all 0.22s ease;
        transform: translateY(0px);
        animation: unlockPulse 2.2s infinite ease-in-out;
        width: 100%;
        max-width: 330px;      /* Ensures good width on mobile */
        box-sizing: border-box;
    }

    @keyframes unlockPulse {
        0%   { transform: translateY(0px) scale(1); }
        50%  { transform: translateY(0px) scale(1.03); }
        100% { transform: translateY(0px) scale(1); }
    }

    .unlock-3d-final:hover {
        animation: none !important;
        transform: translateY(2px) scale(0.99);
        box-shadow:
            0 3px 6px rgba(0,0,0,0.25),
            inset 0 1px 2px rgba(255,255,255,0.2);
    }

    /* Make touch actions smooth on Mobile */
    .unlock-3d-final, .unlock-3d-final * {
        touch-action: manipulation;
        -webkit-tap-highlight-color: transparent;
    }

    /* Center container always responsive */
    .unlock-container {
        width: 100%;
        display:flex;
        justify-content:center;
        margin-top: 22px;
        padding: 0 10px;
        box-sizing: border-box;
    }

        @media (max-width: 480px) {
    .unlock-3d-final {
        font-size: 13px !important;
        padding: 8px 14px !important;
        white-space: nowrap !important;
        width: fit-content !important;
    }
</style>

<div class="unlock-container">
    <div class="center-text unlock-3d-final"
        data-id="' . $value->id . '"
        style="
              background: linear-gradient(90deg, #108800ff, #355266ff);
            color:#ffffff;
            font-size:15px;
            font-weight:600;
            padding:10px 20px;
            border-radius:10px;
            text-align:center;
            cursor:pointer;
            box-shadow:
                0 5px 12px rgba(0,0,0,0.28),
                0 0 8px rgba(255,140,60,0.25),
                inset 0 1px 3px rgba(255,255,255,0.15);
            border:1px solid rgba(255,180,120,0.35);
        "
    >
        🔒 Click here to Unlock Full Details
    </div>
</div>';
}
 else {
                $html .= '
                        <div style="margin-top: 10px; margin-bottom: 10px;"></div>';
            }

            $html .= '
                    </div>
                </div>';
        }
    } else {
        $tncp_link = $user_id ? 'legal/auction-notice-update-form' : 'user-login';
        if (!$user_id) {
            $this->session->set_userdata('firstRefererLink', 'legal/auction-notice-update-form');
        }
        $html .= '
        <div class="alert alert-info text-center">
            No live auctions available. 
            <a href="' . base_url($tncp_link) . '">Click here to request an auction notice update.</a>
        </div>';
    }

   $html .= '</div>';
$html .= $this->pagination->create_links();
$html .= '
<style>
.address-text.clamp {
    -webkit-line-clamp: 3;
}

.address-text.expanded {
    -webkit-line-clamp: unset;
}
    .address-text {
    line-height: 1.4em;
}
</style>';


    $data['auction_cards'] = $html;
    $data['document_amount'] = $document_amount;
    $data['states'] = $states;
    $data['cities'] = $cities;
    $data['selected_state'] = $state ?: 'all';
    $data['selected_city'] = $city ?: 'all';
    $data['search_query'] = $search ?: '';
    $data['reserved_amount_min'] = $min;
    $data['reserved_amount_max'] = $max;
    $data['user_email'] = $this->session->userdata('userLoginEmail') ?: '';
    $this->load->view('front/live_auctions', $data);
}
public function filter_auctions()
{
    $today = date('Y-m-d');
    $state = $this->input->post('state', TRUE);
    $city = $this->input->post('city', TRUE);
    $search = $this->input->post('search', TRUE);
    $type = $this->input->post('type', TRUE);
    $min = $this->input->post('reserved_amount_min', TRUE);
    $max = $this->input->post('reserved_amount_max', TRUE);
    $page = $this->input->post('page', TRUE) ? (int)$this->input->post('page') : 1;
    $page = max(1, $page);  // FIX HERE
    $per_page = 4;


    // Define allowed emails
    $allowed_emails = ['allowed2@example.com'];

      $field = "CAST(REPLACE(reserved_auction_amt, ',', '') AS UNSIGNED)";
    // Query to fetch all auctions for counting valid rows
  $this->db->select("
    MIN(id) AS id,
    MIN(name) AS name,
    MIN(address) AS address,
    MIN(type_of_property) AS type_of_property,
    MIN(news_id) AS news_id,
    MIN(reserved_auction_amt) AS reserved_auction_amt,
    MAX(date_of_bid) AS date_of_bid,
    MIN(location_of_property) AS location_of_property,
    MIN(bank_name) AS bank_name,
    MIN(pn_img) AS pn_img,
    MIN(full_img) AS full_img,
    MIN(finaldate_auction) AS finaldate_auction,
    MIN(date_of_notice) AS date_of_notice,
    MIN(link) AS link
");

    $this->db->where('delete_status', 1);
    $this->db->where('pn_status', 1);
    $this->db->where('finaldate_auction >=', $today);

 if ($state && $state !== 'all') {
        $this->db->where('state_id', $state);
    }
    if ($city && $city !== 'all') {
       $this->db->where('city_id', $city);
    }
if ($type && $type !== 'all') {
    $this->db->where('type_of_property', $type);
}

    if ($min !== '' && $min !== null) $this->db->where("$field >=", (int)$min);
    if ($max !== '' && $max !== null) $this->db->where("$field <=", (int)$max);

    // Apply search filter
    if ($search) {
        $this->db->group_start();
        $this->db->like('name', $search);
        $this->db->or_like('address', $search);
        $this->db->or_like('bank_name', $search);
        $this->db->or_like('location_of_property', $search);
        $this->db->or_like('reserved_auction_amt', $search);
        $this->db->group_end();
    }

    $this->db->group_by(['plot_no', 'khasra_no', 'city_id', 'colony_name', 'town']);
   $this->db->order_by('date_of_notice', 'ASC');
    $all_auctions_query = $this->db->get('tbl_auction_notice');

    if ($all_auctions_query === FALSE) {
        log_message('error', 'Database query failed in filter_auctions: ' . $this->db->last_query());
        echo json_encode([
            'error' => 'Database query failed. Please try again.',
            'csrfTokenName' => $this->security->get_csrf_token_name(),
            'csrfHash' => $this->security->get_csrf_hash()
        ]);
        exit;
    }
    $all_auctions = $all_auctions_query->result();

    // Filter auctions with valid date format
    $valid_auctions = array_filter($all_auctions, function ($auction) {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $auction->finaldate_auction);
    });
    $total_rows = count($valid_auctions);

    // Initialize pagination for AJAX response
    $this->load->library('pagination');
    $config['base_url'] = base_url('welcome/live_auctions');
    $config['per_page'] = $per_page;
    $config['total_rows'] = $total_rows;
    $config['uri_segment'] = 3;
    $config['use_page_numbers'] = TRUE;
    $config['full_tag_open'] = '<ul class="pagination justify-content-center mt-4">';
    $config['full_tag_close'] = '</ul>';
    $config['first_link'] = 'First';
    $config['first_tag_open'] = '<li class="page-item">';
    $config['first_tag_close'] = '</li>';
    $config['last_link'] = 'Last';
    $config['last_tag_open'] = '<li class="page-item">';
    $config['last_tag_close'] = '</li>';
    $config['next_link'] = '»';
    $config['next_tag_open'] = '<li class="page-item">';
    $config['next_tag_close'] = '</li>';
    $config['prev_link'] = '«';
    $config['prev_tag_open'] = '<li class="page-item">';
    $config['prev_tag_close'] = '</li>';
    $config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
    $config['cur_tag_close'] = '</a></li>';
    $config['num_tag_open'] = '<li class="page-item">';
    $config['num_tag_close'] = '</li>';
    $config['attributes'] = ['class' => 'page-link'];
    $config['cur_page'] = $page ? $page : 1;
    $this->pagination->initialize($config);

    $offset = ($page ? ($page - 1) * $per_page : 0);

    // Fetch paginated data
  $this->db->select("
    MIN(id) AS id,
    MIN(name) AS name,
    MIN(address) AS address,
    MIN(type_of_property) AS type_of_property,
    MIN(news_id) AS news_id,
    MIN(reserved_auction_amt) AS reserved_auction_amt,
    MAX(date_of_bid) AS date_of_bid,
    MIN(location_of_property) AS location_of_property,
    MIN(bank_name) AS bank_name,
    MIN(pn_img) AS pn_img,
    MIN(full_img) AS full_img,
    MIN(finaldate_auction) AS finaldate_auction,
    MIN(date_of_notice) AS date_of_notice,
    MIN(link) AS link
");

    $this->db->where('delete_status', 1);
    $this->db->where('pn_status', 1);
    $this->db->where('finaldate_auction >=', $today);

    if ($state && $state !== 'all') {
        $this->db->where('state_id', $state);
    }
    if ($city && $city !== 'all') {
      $this->db->where('city_id', $city);
    }

    if ($type && $type !== 'all') {
    $this->db->where('type_of_property', $type);
}

   if ($min !== '' && $min !== null) $this->db->where("$field >=", (int)$min);
    if ($max !== '' && $max !== null) $this->db->where("$field <=", (int)$max);

    // Apply search filter
    if ($search) {
        $this->db->group_start();
        $this->db->like('name', $search);
        $this->db->or_like('address', $search);
        $this->db->or_like('bank_name', $search);
        $this->db->or_like('location_of_property', $search);
        $this->db->or_like('reserved_auction_amt', $search);
        $this->db->group_end();
    }

    $this->db->group_by(['plot_no', 'khasra_no', 'city_id', 'colony_name', 'town']);
   $this->db->order_by('date_of_notice', 'ASC');
    $this->db->limit($per_page, $offset);
    $query = $this->db->get('tbl_auction_notice');

    if ($query === FALSE) {
        log_message('error', 'Database query failed in filter_auctions: ' . $this->db->last_query());
        echo json_encode([
            'error' => 'Database query failed. Please try again.',
            'csrfTokenName' => $this->security->get_csrf_token_name(),
            'csrfHash' => $this->security->get_csrf_hash()
        ]);
        exit;
    }

    $live_auctions = $query->result();

    // Generate HTML for cards
$html = '<div style="text-align:center; margin:20px 0;">
    <span style="
        display:inline-block;
        padding:8px 18px;
        background:#0A475F;
        color:#fff;
        font-size:15px;
        font-weight:600;
        border-radius:25px;
        box-shadow:0 4px 10px rgba(0,0,0,0.15);
    ">
Showing ' . $config['total_rows'] . ' Live Auctions
    </span>
</div>';

    $html .= '<div class="auction-grid">';
    $user_id = $this->session->userdata('userLoginID') ?: null;
    $user_email = $this->session->userdata('userLoginEmail') ?: '';
    $document_amount = $this->getDocumentAmount() ?: 200;

    if (!empty($live_auctions)) {
        foreach ($live_auctions as $value) {
            // Validate finaldate_auction format (YYYY-MM-DD)
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value->finaldate_auction)) {
                continue;
            }

            $address = substr($value->address, 0, 50);
            $is_unlocked = false;

            if ($user_id) {
                $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_auction', [
                    'user_id' => $user_id,
                    'auction_id' => $value->id,
                    'payment_status' => 1,
                    'status' => 1
                ]);
                $is_unlocked = !empty($paid_data) || in_array($user_email, $allowed_emails);
            } else {
                $is_unlocked = in_array($user_email, $allowed_emails);
            }

            $news = isset($value->news_id)
                ? $this->Mainmodel->gettablerow('tbl_newspaper', ['news_id' => $value->news_id])
                : false;

            $pn_image_url = isset($value->pn_img) && $value->pn_img ? 'https://www.proclee.com/allimgs/legalServices/auctionNotice/' . $value->pn_img : '';
            $full_image_url = isset($value->full_img) && $value->full_img ? 'https://www.proclee.com/allimgs/legalServices/auctionNotice/fullimg_auction/' . $value->full_img : '';

            $html .= '
                <div class="auction-card">
                    <div id="notice-' . $value->id . '" class="noticeafter">
                        <h4 style="margin-bottom: 0px; font-size: 18px; color: rgb(0,0,0);">
                            <strong>Name: </strong>' . htmlspecialchars($value->name) . '
                        </h4>';

$cleanAddress = strip_tags($value->address);
$cleanAddress = preg_replace('/\s+/', ' ', $cleanAddress);

// Add space after commas and slashes so browser can wrap correctly
$cleanAddress = str_replace([",", "/"], [", ", "/ "], $cleanAddress);

// Display formatted version
$displayAddress = $cleanAddress;

$showReadMore = strlen($cleanAddress) > 120;
 // Adjust limit if needed

$html .= '
<div style="margin-bottom:15px; font-size:16px; color:#000;">
    <strong>Address:</strong>

<span class="address-text clamp" id="addr-' . $value->id . '" style="
        display: -webkit-box !important;
        -webkit-box-orient: vertical !important;
        overflow: hidden !important;
        white-space: normal !important;
        text-overflow: ellipsis;
        word-break: break-all !important;
        font-size:16px;
        color:#000;
">' . htmlspecialchars($displayAddress) . '</span>';
    
if ($showReadMore) {
    $html .= '
    <a href="javascript:void(0)" class="read-more"
       data-target="addr-' . $value->id . '"
       style="color:#007bff; font-size:14px; font-weight:600; margin-top:4px; display:inline-block;">
       Read More
    </a>';
}

$html .= '</div>';




if (!empty($value->type_of_property)) {
    $html .= '
<p style="margin-bottom:15px; font-size:16px; color:#000;">
    <strong>Property Type:</strong> ' . htmlspecialchars($value->type_of_property) . '
</p>
';
}

if (!empty($value->reserved_auction_amt) && $value->reserved_auction_amt > 0) {
    $html .= '
    <p style="margin-bottom:15px; font-size:16px; color:#000;">
        <strong>Reserved Amount:</strong> ₹' . htmlspecialchars($value->reserved_auction_amt) . '
    </p>';
}

/*$html .= '
<p style="margin-bottom:15px; font-size:16px; color:#000;">
    <strong>Reserved Amount.:</strong> ₹' . htmlspecialchars($value->reserved_auction_amt) . '
</p>
';*/

if (!empty($value->date_of_bid)) {
    $html .= '
<p style="margin-bottom:15px; font-size:16px; color:#000;">
    <strong>Last Date to Apply:</strong> ' . date("d-m-Y", strtotime($value->date_of_bid)) . '
</p>
';
}

     $html .= '
                        <div style="transition: filter 0.3s ease;">
                            <strong>Bank Name: </strong>
                            <p class="blur-content-' . $value->id . '" style="margin-bottom: 15px; font-size: 14px; color: rgb(0,0,0);' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . 'display:inline-block">
                                ' . htmlspecialchars($value->bank_name) . '
                            </p>
                            <br>
                            <strong>Location Of Property: </strong>
                            <p class="blur-content-' . $value->id . '" style="margin-bottom: 15px; font-size: 14px; color: rgb(0,0,0);' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . 'display:inline-block">
                                ' . htmlspecialchars($value->location_of_property) . '
                            </p>
                            <br>
                            <strong>Final Auction Date: </strong>
                            <p class="blur-content-' . $value->id . '" style="margin-bottom: 15px; font-size: 14px; color: rgb(0,0,0);' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . 'display:inline-block">
                                ' . htmlspecialchars(date('d-m-Y', strtotime($value->finaldate_auction))) . '
                            </p>
                            <br>
                            <strong>Newspaper Name: </strong>
                            <p class="blur-content-' . $value->id . '" style="margin-bottom: 15px; font-size: 14px; color: rgb(0,0,0);' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . 'display:inline-block">
                                ' . ($news ? htmlspecialchars($news->name) : 'N/A') . '
                            </p>
                            <br>
                            <strong>Published Date: </strong>
                            <p class="blur-content-' . $value->id . '" style="margin-bottom: 10px; font-size: 14px; color: rgb(0,0,0);' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . 'display:inline-block">
                                ' . date('d-m-Y', strtotime($value->date_of_notice)) . '
                            </p>
                            <br>';

          /*if (!empty($value->link)) {
    $html .= '<p class="blur-content-' . $value->id . '" style="margin-bottom: 15px !important; font-size: 14px; color: rgb(0,0,0);'
           . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;')
           . '">';

    // Split links by comma
    $links = explode(',', $value->link);

    // Start with "Link:" and first link on the same line
    $first = true;
    foreach ($links as $link) {
        $link = trim($link);
        if (!preg_match('/^https?:\/\//', $link)) {
            $link = 'http://' . $link;
        }

        if ($first) {
            $html .= '<strong>Link.:</strong> <a href="' . htmlspecialchars($link) . '" target="_blank" style="color: blue; text-decoration: underline; margin-right: 10px;">' 
                  . htmlspecialchars($link) . '</a>';
            $first = false;
        } else {
            $html .= '<br><span style="margin-left: 33px; margin-bottom: 50px;"><a href="' . htmlspecialchars($link) . '" target="_blank" style="color: blue; text-decoration: underline; margin-right: 10px;">' 
                  . htmlspecialchars($link) . '</a></span>';
        }
    }

    $html .= '</p>';
}*/

$linkRaw = trim($value->link);

if (
    !empty($linkRaw) &&
    !in_array(strtolower($linkRaw), ['not mentioned', 'n/a', 'na', 'null', '-'])
) {
    $html .= '<p class="blur-content-' . $value->id . '" style="margin-bottom: 15px !important; font-size: 14px; color: rgb(0,0,0);'
           . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;')
           . '">';

    $links = explode(',', $linkRaw);

    $first = true;
    foreach ($links as $link) {
        $link = trim($link);

        // 🔒 Skip invalid entries inside list
        if (
            empty($link) ||
            in_array(strtolower($link), ['not mentioned', 'n/a', 'na', 'null', '-'])
        ) {
            continue;
        }

        if (!preg_match('/^https?:\/\//', $link)) {
            $link = 'http://' . $link;
        }

        if ($first) {
            $html .= '<strong>Link:</strong> <a href="' . htmlspecialchars($link) . '" target="_blank" style="color: blue; text-decoration: underline; margin-right: 10px;">'
                  . htmlspecialchars($link) . '</a>';
            $first = false;
        } else {
            $html .= '<br><span style="margin-left: 33px;"><a href="' . htmlspecialchars($link) . '" target="_blank" style="color: blue; text-decoration: underline; margin-right: 10px;">'
                  . htmlspecialchars($link) . '</a></span>';
        }
    }

    $html .= '</p>';
}



            $html .= '
                            <div class="d-flex" style="display: flex; gap: 8px; flex-wrap: wrap;">
                                <button class="btn btn-primary view-auction-image-btn blur-content-' . $value->id . '" 
                                    data-id="' . $value->id . '" 
                                    data-image="' . $pn_image_url . '"
                                    style="' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . 'padding: 6px 10px; font-size: 12px; width: 140px; background-color: #0A475F; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
                                    <i class="fas fa-image"></i> View Auction Notice
                                </button>
                                <a href="' . base_url('welcome/viewauction?id=' . $value->id . '&detailtype=detail&news_id=' . $value->news_id) . '"
  class="btn btn-success btn-sm ms-2 view-auction-btn blur-content-' . $value->id . '" 
  data-id="' . $value->id . '" 
  data-type="detail"
  data-newsid="' . $value->news_id . '"
                                    style="' . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') . 'padding: 6px 10px; font-size: 12px; background-color: #0A475F; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
                                    View Details
                                </a>
                            </div>
                        </div>';

                      if (!$is_unlocked) {

    $html .= '
        <style>
            .unlock-3d-final {
                transition: all 0.22s ease;
                transform: translateY(0px);
                animation: unlockPulse 2.2s infinite ease-in-out;
            }

            /* Soft Pulse Animation */
            @keyframes unlockPulse {
                0%   { transform: translateY(0px) scale(1); }
                50%  { transform: translateY(0px) scale(1.03); }
                100% { transform: translateY(0px) scale(1); }
            }

            /* Hover: press-down effect overrides pulse scale */
            .unlock-3d-final:hover {
                animation: none !important;
                transform: translateY(2px) scale(0.99);
                box-shadow:
                    0 3px 6px rgba(0,0,0,0.25),
                    inset 0 1px 2px rgba(255,255,255,0.2);
            }
                    @media (max-width: 480px) {
    .unlock-3d-final {
        font-size: 13px !important;
        padding: 8px 14px !important;
        white-space: nowrap !important;
        width: fit-content !important;
    }
}

        </style>

        <div style="display:flex; justify-content:center; width:100%; margin-top:22px;">
            <div class="center-text unlock-3d-final" data-id="' . $value->id . '"
                style="
                     background: linear-gradient(90deg, #108800ff, #355266ff);
                    color:#ffffff;
                    font-size:15px;
                    font-weight:600;
                    padding:9px 20px;
                    border-radius:10px;
                    text-align:center;
                    cursor:pointer;
                    display:inline-block;
                    box-shadow:
                        0 5px 12px rgba(0,0,0,0.28),
                        0 0 8px rgba(255,140,60,0.25),
                        inset 0 1px 3px rgba(255,255,255,0.15);
                    border:1px solid rgba(255,180,120,0.35);
                "
            >
                🔒 Click here to Unlock Full Details
            </div>
        </div>';
} else {
                $html .= '
                        <div style="margin-top: 10px; margin-bottom: 10px;"></div>';
            }

            $html .= '
                    </div>
                </div>';
        }
    } else {
        $html .= '
        <div class="alert alert-info text-center">
            No live auctions available.
        </div>';
    }

$html .= '</div>';
$html .= $this->pagination->create_links();

$html .= '
<style>
.address-text.clamp {
    -webkit-line-clamp: 2;
}

.address-text.expanded {
    -webkit-line-clamp: unset;
}
    .address-text {
    line-height: 1.4em;
}

</style>';

    echo json_encode([
        'html' => $html,
        'csrfTokenName' => $this->security->get_csrf_token_name(),
        'csrfHash' => $this->security->get_csrf_hash()
    ]);
    exit;
}



public function get_cities_by_state()
{
    $state_id = $this->input->post('state_id', TRUE);

    log_message('debug', 'State ID received: ' . print_r($state_id, true)); 

    if ($state_id === 'all') {
        $cities = $this->db->select('cid, name')
                           ->where('delete_status', 2)
                           ->order_by('name', 'ASC')
                           ->get('tbl_city')
                           ->result();
    } else {
        $cities = $this->db->select('cid, name')
                           ->where('st_id', $state_id)
                           ->where('delete_status', 2)
                           ->order_by('name', 'ASC')
                           ->get('tbl_city')
                           ->result();
    }

    echo json_encode([
        'cities'        => $cities,
        'csrfTokenName' => $this->security->get_csrf_token_name(),
        'csrfHash'      => $this->security->get_csrf_hash()
    ]);
}



public function get_colony_suggestions() {
    $term = $this->input->get('term');
    $plot_no = $this->input->get('plot_no');
    $term = trim($term);
    $plot_no = trim($plot_no);

    // Log inputs for debugging
    log_message('debug', 'Colony suggestion term: ' . $term . ', Plot No: ' . ($plot_no ?: 'empty'));

    if (empty($term)) {
        log_message('debug', 'No search term provided');
        echo json_encode([]);
        return;
    }

    // Query distinct colony_name values
    $this->db->distinct();
    $this->db->select('colony_name');
    $this->db->from('tbl_auction_notice');
    $this->db->where('delete_status', 1);
    $this->db->where('pn_status', '1');
    $this->db->where('colony_name IS NOT NULL');
    if (!empty($plot_no)) {
        $this->db->where('plot_no IS NOT NULL');
        $this->db->like('plot_no', $plot_no, 'both');
    }
    $this->db->like('colony_name', $term, 'both');
    $query = $this->db->get();

    // Log query for debugging
    log_message('debug', 'Colony query: ' . $this->db->last_query());

    $results = $query->result_array();
    $suggestions = [];

    foreach ($results as $row) {
        $colony = $row['colony_name'];
        similar_text(strtolower($term), strtolower($colony), $percent);
        if ($percent >= 0) {
            $suggestions[] = $colony;
        }
    }

    // Log results for debugging
    log_message('debug', 'Colony suggestions: ' . print_r($suggestions, true));

    // Sort by similarity
    usort($suggestions, function($a, $b) use ($term) {
        similar_text(strtolower($term), strtolower($a), $percentA);
        similar_text(strtolower($term), strtolower($b), $percentB);
        return $percentB <=> $percentA;
    });

    // Limit to 5 suggestions
    $suggestions = array_slice($suggestions, 0, 5);
    echo json_encode($suggestions);
}
public function generate_certificate() {
        // Handle GET request for testing
        if ($this->input->method() === 'get') {
            // Default data for testing
            $data = [
                'sel_plot_no' => 'TEST-123',
                'sel_khasra_no' => 'TEST-456',
                'sel_colony_name' => 'Test Colony',
                //'sel_town' => 'Test Town',
                'sel_city_id' => 'TEST-789',
                'email' => 'test@example.com',
                'uname' => 'Test User',
                'mobile' => '1234567890'
            ];
        } else {
            // Handle POST request
            $data = json_decode($this->input->raw_input_stream, true);

            // Validate required fields// 'sel_town', 
            $required_fields = ['sel_plot_no', 'sel_khasra_no', 'sel_colony_name','email', 'uname', 'mobile'];
            foreach ($required_fields as $field) {
                if (empty($data[$field])) {
                    $this->output->set_status_header(400)->set_content_type('application/json')
                        ->set_output(json_encode(['status' => 'error', 'message' => "Missing required field: $field"]));
                    return;
                }
            }
        }

        // Prepare data
        $date = date("Y-m-d H:i:s");
        $final_data = array_merge(['created_at' => $date], $data);

        // Check property status
        $status = [];
        $tables = [
            'publicnotice' => ['tbl_public_notice', 'certificate_format_data'],
            'property_dispute' => ['tbl_public_notice', 'certificate_format_data'],
            'courtcase' => ['tbl_property_courtcase', 'certificate_format_data'],
            'tncp' => ['tbl_tncp', 'certificate_format_data_tncp'],
            'rera' => ['tbl_rera', 'certificate_format_data_rera'],
            'auction' => ['tbl_auction_notice', 'certificate_format_data']
        ];

        $condition = [
            'plot_no' => $data['sel_plot_no'],
            'khasra_no' => $data['sel_khasra_no'],
            'colony_name' => $data['sel_colony_name']
            //'town' => $data['sel_town']
        ];
        $merge_condition = $condition;
        if (!empty($data['sel_city_id'])) {
            $condition['city_id'] = $merge_condition['city_id'] = $data['sel_city_id'];
        }

        foreach ($tables as $key => $table_info) {
            $method = $table_info[1];
            $status[$key] = !empty($this->Mainmodel->$method($condition, $table_info[0])) ? 1 : 0;
        }

        // Get amount (for reference, not used for payment)
        $amount = $this->Mainmodel->gettablerow("tbl_amount", ['id' => 1]);
        $final_data['amount'] = $amount->amount;

        // Merge status and serialize serchdata to JSON
        // $final_data = array_merge($final_data, $status, ['serchdata' => json_encode($data)]);

        // Insert into certificate_contact
        $this->db->insert('certificate_contact', $final_data);
        $insert_id = $this->db->insert_id();

        if (!$insert_id) {
            log_message('error', 'Failed to insert into certificate_contact: ' . $this->db->last_query());
            $this->output->set_status_header(500)->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Database error: Failed to create certificate']));
            return;
        }

        // Generate certificate identifiers
        $orderid = "Proclee-" . $insert_id;
        $certificate_no = "PROCLEE/" . date('y') . "-" . date('y', strtotime('+1 year')) . "/" . $insert_id;
        $certificate_last_chars = base64_encode($insert_id);

        // Update certificate_contact
        $update_data = [
            'order_id' => $orderid,
            'certificate_no' => $certificate_no,
            'certificate_last_chars' => $certificate_last_chars,
            'payment_id' => 'FREE-' . uniqid(), // Mark as free
            'payment_status' => 1 // Assume paid for free certificate
        ];
        $update_result = $this->Mainmodel->updatedata('certificate_contact', ['id' => $insert_id], $update_data);

        if (!$update_result) {
            log_message('error', 'Failed to update certificate_contact: ' . $this->db->last_query());
        }

        // Fetch certificate details for PDF generation
        $certidetail = $this->Mainmodel->gettablerow('certificate_contact', ['id' => $insert_id]);
        if (empty($certidetail)) {
            $this->output->set_status_header(500)->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Certificate not found']));
            return;
        }

        $is_no_data = !empty($certidetail->is_no_data) && $certidetail->is_no_data == 1;
        $certificate_data = ['certidetail' => $certidetail, 'selected_plot' => trim($certidetail->sel_plot_no) ?: ''];

        if (!$is_no_data) {
            // Merge data with colony condition
            $merge_data_with_colony = function($table_name, $method_name = 'certificate_format_data') use ($condition, $merge_condition, $certidetail) {
                $primary_data = $this->Mainmodel->$method_name($condition, $table_name) ?? [];
                if ($certidetail->sel_colony_name && trim($certidetail->sel_colony_name) !== 'Not mentioned') {
                    $merge_condition_with_colony = $merge_condition;
                    $merge_condition_with_colony['colony_name'] = 'Not mentioned';
                    $merge_data = $this->Mainmodel->$method_name($merge_condition_with_colony, $table_name) ?? [];
                    return array_merge($primary_data, $merge_data);
                }
                return $primary_data;
            };

            $merge_notice_with_colony = function($table_name, $notice_type) use ($condition, $merge_condition, $certidetail) {
                $primary_data = $this->Mainmodel->certificate_format_notice($condition, $table_name, $notice_type) ?? [];
                if ($certidetail->sel_colony_name && trim($certidetail->sel_colony_name) !== 'Not mentioned') {
                    $merge_condition_with_colony = $merge_condition;
                    $merge_condition_with_colony['colony_name'] = 'Not mentioned';
                    $merge_data = $this->Mainmodel->certificate_format_notice($merge_condition_with_colony, $table_name, $notice_type) ?? [];
                    return array_merge($primary_data, $merge_data);
                }
                return $primary_data;
            };

            // Fetch data
            $certificate_data['courtcase'] = $merge_data_with_colony('tbl_property_courtcase', 'certificate_format_data');
            $certificate_data['eddata'] = $merge_data_with_colony('tbl_ed_list', 'certificate_format_data');
            $certificate_data['tncpdata'] = $merge_data_with_colony('tbl_tncp', 'certificate_format_data_tncp');
            $certificate_data['reradata'] = $merge_data_with_colony('tbl_rera', 'certificate_format_data_rera');
            $certificate_data['auctiondata'] = $merge_data_with_colony('tbl_auction_notice', 'certificate_format_data');

            // Fetch notices
            $notice_types = [
                'purchase_notice' => '58',
                'dispute_notice' => '25',
                'mortgage_notice' => '52',
                'possession_notice' => '53',
                'document_lost_notice' => '26',
                'forge_fake_notice' => '54',
                'power_attorney_notice' => '56',
                'court_notice' => '57',
                'nomination_notice' => '100',
                'other_notice' => '59'
            ];

            foreach ($notice_types as $key => $type) {
                $certificate_data[$key] = $merge_notice_with_colony('tbl_public_notice', $type);
            }

            // Build notice display
            $notice_display = '';
            foreach ($notice_types as $key => $type) {
                if (!empty($certificate_data[$key])) {
                    $notice_display .= str_replace('_notice', '', $key) . ', ';
                }
            }
            $certificate_data['notice_display'] = !empty($notice_display) ? rtrim($notice_display, ', ') : '';
            $certificate_data['notice_report'] = array_merge(
                ...array_map(fn($key) => $certificate_data[$key] ?? [], array_keys($notice_types))
            );
            $certificate_data['notice_display_yesno'] = !empty($certificate_data['notice_report']) ? 1 : 0;
        }

        // Save to property_certificategenerate_certificate
        $property_certificate_id = $this->Mainmodel->save_property_certificate($certidetail);
        if ($property_certificate_id === false) {
            log_message('error', 'Failed to save property certificate for ID: ' . $insert_id);
        }

        // Send SMS notification
        $cert_id = base64_encode($insert_id);
        $certificate_url = base_url("certificate/?$cert_id");
        $msg = "Dear {$certidetail->uname}, Thanks for choosing Proclee.com. Your Proclee Property Verification Report is ready to download. Kindly Download Report or visit $certificate_url In case of any queries or feedback, kindly visit https://www.proclee.com/feedback-form";
        $send_sms = $this->main_lib->send_sms($certidetail->mobile, $msg, '1707174607911964917');

        // Generate PDF
        $info_web = $this->Mainmodel->gettablerow('tbl_webconfig', ['id' => '1']);
        $logo = base_url() . "allimgs/home_images/banner/" . $info_web->logo;
        // $options = $this->pdf->option();
        // $options->set('isRemoteEnabled', true);
        // $dompdf = $this->pdf->load($options);

        // Render certificate HTML
        // $view = $is_no_data ? 'superadmin/clear_formate' : 'superadmin/formate';
        // $html = $this->load->view($view, $certificate_data, true);
        // $dompdf->load_html($html);
        // $dompdf->setPaper('A4', 'portrait');
        // $dompdf->render();

        // Add watermark
        // $canvas = $dompdf->getCanvas();
        // $fontMetrics = $this->pdf->font_amt($canvas, $options);
        // $w = $canvas->get_width();
        // $h = $canvas->get_height();
        // $imgWidth = 300;
        // $imgHeight = 300;
        // $x = (($w - $imgWidth) / 2);
        // $y = (($h - $imgHeight) / 2);
        // $canvas->set_opacity(0.1);
        // $canvas->image($logo, $x, $y, $imgWidth, $imgHeight);

        // Save PDF to temporary file
        // $pdf_output = $dompdf->output();
        // $pdf_path = FCPATH . "Uploads/certificates/$certificate_no.pdf";
        // file_put_contents($pdf_path, $pdf_output);

        // Return response
        $this->output->set_status_header(200)->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => 'success',
                'message' => 'Certificate generated successfully',
                'certificate_id' => $insert_id,
                'order_id' => $orderid,
                'certificate_no' => $certificate_no,
                'certificate_url' => base_url("Uploads/certificates/$certificate_no.pdf"),
                'status_table' => $status,
                'certificate_data' => $certificate_data
            ]));
    }
    public function property_registration_verification()
    {
        if (!$this->session->userdata('userLoginID')) {
        $this->session->set_userdata('firstRefererLink', $this->uri->uri_string());
        redirect(base_url('user-login'));
    }
        // Retrieve GET parameters
        $post = $this->input->get();

        // Add pagination parameters
        $page = $this->input->get('page') ? $this->input->get('page') : 1;
        $per_page = 25; // Records per page
        $offset = ($page - 1) * $per_page;
        $search_query = $this->input->get('search_query') ? trim($this->input->get('search_query')) : ''; // New search query parameter

        // Debug: Log GET parameters
        log_message('debug', 'GET parameters in property_registration_verification: ' . print_r($post, true));

        // Construct dynamic log message
        $log_message = "Searched Property Registration Details";
        $searched_parameters = "";
        if (!empty($post) && is_array($post)) {
            $searched_parameters .= "Parameters: ";
            $params = [];
            if (!empty($post['reg_no'])) {
                $params[] = "Registration Number: " . $post['reg_no'];
            }
            if (!empty($post['reg_date_from'])) {
                $params[] = "From Date: " . $post['reg_date_from'];
            }
            if (!empty($post['reg_date_to'])) {
                $params[] = "To Date: " . $post['reg_date_to'];
            }
            if (!empty($post['deed_type'])) {
                $params[] = "Deed Type: " . $post['deed_type'];
            }
            if (!empty($post['seller_name'])) {
                $params[] = "Seller: " . $post['seller_name'];
            }
            if (!empty($post['purchaser_name'])) {
                $params[] = "Buyer: " . $post['purchaser_name'];
            }
            if (!empty($post['property_address'])) {
                $params[] = "Address: " . $post['property_address'];
            }
            if (!empty($post['state_id'])) {
                $state = $this->Mainmodel->gettablerow('tbl_state', ['st_id' => $post['state_id']]);
                $params[] = "State: " . ($state ? $state->st_name : $post['state_id']);
            }
            if (!empty($post['city_id'])) {
                $city = $this->Mainmodel->gettablerow('tbl_city', ['cid' => $post['city_id']]);
                $params[] = "City: " . ($city ? $city->name : $post['city_id']);
            }
            if (!empty($search_query)) {
                $params[] = "Search Query: " . $search_query;
            }
            $searched_parameters .= implode(", ", $params);
        } else {
            $searched_parameters .= "No search parameters.";
        }

        $user_id = $this->session->userdata('userLoginID') ?: null;
        $html = '';
        $result_get = null;

        if (!empty($post)) {
            // Validate required fields
            $errors = [];

            // Check required fields
            $required_fields = ['city_id'];
            foreach ($required_fields as $field) {
                if (empty($post[$field])) {
                    $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
                }
            }

            // Validate date fields
            if (!empty($post['reg_date_from'])) {
                $from_date = DateTime::createFromFormat('m/d/Y', $post['reg_date_from']);
                if ($from_date === false || $from_date->format('m/d/Y') !== $post['reg_date_from']) {
                    $errors[] = 'Invalid From Date format. Use MM/DD/YYYY.';
                }
            }
            if (!empty($post['reg_date_to'])) {
                $to_date = DateTime::createFromFormat('m/d/Y', $post['reg_date_to']);
                if ($to_date === false || $to_date->format('m/d/Y') !== $post['reg_date_to']) {
                    $errors[] = 'Invalid To Date format. Use MM/DD/YYYY.';
                }
            }
            if (!empty($post['reg_date_from']) && !empty($post['reg_date_to']) && $from_date && $to_date) {
                if ($from_date > $to_date) {
                    $errors[] = 'To Date must be after From Date.';
                }
            }

            if (!empty($errors)) {
                $html = '<div class="alert alert-danger">' . implode('<br>', $errors) . '</div>';
                echo $html;
                return;
            }

            // Build the query
            $this->db->select('r.*, s.st_name AS state_name, c.name AS city_name');
            $this->db->from('registration_details r');
            $this->db->join('tbl_state s', 'r.state_id = s.st_id', 'left');
            $this->db->join('tbl_city c', 'r.city_id = c.cid', 'left');
            $this->db->where('r.pn_status', 1); // Only active records

            // Map form fields to database columns
            if (!empty($this->input->get('reg_no'))) {
                $this->db->like('r.Registration_No', $this->input->get('reg_no'));
            }
            if (!empty($this->input->get('reg_date_from')) && $from_date) {
                $this->db->where('r.Registration_Date >=', $from_date->format('Y-m-d'));
            }
            if (!empty($this->input->get('reg_date_to')) && $to_date) {
                $this->db->where('r.Registration_Date <=', $to_date->format('Y-m-d'));
            }
            if (!empty($this->input->get('deed_type'))) {
                $this->db->like('r.Deed_Type', $this->input->get('deed_type'));
            }
            if (!empty($this->input->get('seller_name'))) {
                $this->db->like('r.Party_From', $this->input->get('seller_name'));
            }
            if (!empty($this->input->get('purchaser_name'))) {
                $this->db->like('r.Party_To', $this->input->get('purchaser_name'));
            }
            if (!empty($this->input->get('property_address'))) {
                $this->db->like('r.Address', $this->input->get('property_address'));
            }
            if (!empty($this->input->get('state_id'))) {
                $this->db->where('r.state_id', $this->input->get('state_id'));
            }
            if (!empty($this->input->get('city_id'))) {
                $this->db->where('r.city_id', $this->input->get('city_id'));
            }

            // Add search query filtering across multiple fields
            if (!empty($search_query)) {
                $this->db->group_start();
                $this->db->like('r.Registration_No', $search_query);
                $this->db->or_like('r.Party_From', $search_query);
                $this->db->or_like('r.Party_To', $search_query);
                $this->db->or_like('r.Address', $search_query);
                $this->db->group_end();
            }

            // Get total count for pagination
            $total_records = $this->db->count_all_results('', FALSE); // FALSE to preserve the query

            // Apply pagination
            $this->db->limit($per_page, $offset);
            $registration_details = $this->db->get()->result();

            // Log search to tbl_search_thing
            $result_count = !empty($registration_details) ? count($registration_details) : 0;
            $result_get = "Search returned " . $result_count . " Registration record(s).";
            $this->db->insert('tbl_search_thing', [
                'user_id' => $user_id,
                'message' => $log_message,
                'searched_parameters' => $searched_parameters,
                'result_get' => $result_get,
                'time' => date('Y-m-d H:i:s')
            ]);

            $pdf = "'pdf'";
            $details = "'detail'";
            if (!empty($registration_details)) {
                foreach ($registration_details as $value) {
                    $address = substr($value->Address, 0, 50);
                    if ($this->session->userdata('userLoginID')) {
                        $view1 = ' onclick="viewregistration(' . $value->id . ',' . $pdf . ')" href="javascript:void(0)" ';
                        $view2 = ' onclick="viewregistration(' . $value->id . ',' . $details . ')" href="javascript:void(0)" ';
                    } else {
                        $view1 = ' href="' . base_url('user-login') . '" ';
                        $view2 = ' href="' . base_url('user-login') . '" ';
                        $this->session->set_userdata('firstRefererLink', 'legal/property-registration-verification');
                    }

                    // Check if the user has unlocked this registration record
                    $is_unlocked = false;
                    $has_generated_report = false;
                    if ($this->session->userdata('userLoginID')) {
                        $service_payment = $this->Mainmodel->gettablerow('tbl_service_payment', [
                            'user_id' => $this->session->userdata('userLoginID'),
                            'category_id' => 5,
                            's_id' => $value->id,
                            'payment_status' => 1,
                            'status' => 1
                        ]);

                        $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_registration', [
                            'user_id' => $this->session->userdata('userLoginID'),
                            'registration_id' => $value->id,
                            'payment_status' => 1,
                            'status' => 1
                        ]);

                        $is_unlocked = ($service_payment || $paid_data);
                        $has_generated_report = !empty($paid_data) && $paid_data->generated_report === 'yes';
                    }

                    $html .= '<div class="row mt-2" style="display: flex; justify-content: center;">
                        <div class="col-lg-12 m-auto" style="max-width: 800px;">
                            <div id="registration-' . $value->id . '" class="registrationafter"
                                style="backdrop-filter: blur(8px); background: rgba(255, 255, 255, 0.85); border: 1px solid #ddd; padding: 24px; border-radius: 16px; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08); cursor: default;">
                                <h4 style="margin-bottom: 20px; font-size: 18px; color:rgb(0, 0, 0);word-wrap: break-word; white-space: normal;">
                                    <strong>Address: </strong>' . htmlspecialchars($value->Address) . '
                                </h4>
                                <div style="transition: filter 0.3s ease;">
                                <strong>Registration No.: </strong>
                                    <p class="blur-content-' . $value->id . '" style="'
                                    . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                    'margin-bottom: 30px; font-size: 16px; color: rgb(0, 0, 0);display: inline-block;">
                                        ' . htmlspecialchars($value->Registration_No) . '
                                    </p>
                                    <br>
                                    <strong>Deed Type: </strong>
                                    <p class="blur-content-' . $value->id . '" style="'
                                    . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                    'margin-bottom: 30px; font-size: 16px; color: rgb(0, 0, 0);display: inline-block;">
                                        ' . htmlspecialchars($value->Deed_Type) . '
                                    </p>
                                    <br>
                                    <strong>Seller: </strong>
                                    <p class="blur-content-' . $value->id . '" style="'
                                    . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                    'margin-bottom: 30px; font-size: 16px; color: rgb(0, 0, 0);display: inline-block;">
                                        ' . htmlspecialchars($value->Party_From) . '
                                    </p>
                                    <br>
                                    <strong>Buyer: </strong>
                                    <p class="blur-content-' . $value->id . '" style="'
                                    . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                    'margin-bottom: 30px; font-size: 16px; color: rgb(0, 0, 0);display: inline-block;">
                                        ' . htmlspecialchars($value->Party_To) . '
                                    </p>
                                    <br>
                                    <strong>Registration Date: </strong>
                                    <p class="blur-content-' . $value->id . '" style="'
                                    . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                    'margin-bottom: 20px; font-size: 16px; color: rgb(0, 0, 0); display: inline-block;">
                                        ' . ($value->Registration_Date ? date('d-m-Y', strtotime($value->Registration_Date)) : 'N/A') . '
                                    </p>

                                    <div class="d-flex" style="display: flex; gap: 10px; flex-wrap: wrap;">';
                    /*if ($is_unlocked && $has_generated_report) {
                        $html .= '<span style="font-size: 20px; color: #0A475F; font-weight: bold; padding: 14px 0px;">
                                    This report already generated. Please Check your Profile
                                  </span>';
                    } else {*/
                        $html .= '<button class="btn btn-primary generate-certificate-btn blur-content-' . $value->id . '" 
                                    data-id="' . $value->id . '"
                                    style="'
                                    . ($is_unlocked ? 'filter:none;pointer-events:auto;user-select:auto;' : 'filter: blur(5px); pointer-events: none; user-select: none;') .
                                    'padding: 8px 14px; font-size: 14px; width:180px;margin-bottom: 25px;">
                                    <i class="fas fa-file-pdf"></i> Generate Report
                                  </button>';
                   // }

                    $html .= '</div>
                                </div>';

                    if (!$is_unlocked) {
                        $html .= '<div class="center-text" data-id="' . $value->id . '"
                            style="background: #ffeaa7; display: ruby; color: #2d3436; font-size: 16px; font-weight: 500; padding: 12px; border-radius: 10px; text-align: center; margin-top: 16px; cursor: pointer;">
                            🔏Click Here to Verify Property Title Details <strong>@</strong> ₹199
                        </div>';
                    } else {
                        $html .= '<div style="margin-top: 16px; margin-bottom: 16px;"></div>';
                    }

                    $html .= '</div>
                        </div>
                    </div>';
                }

                // Add pagination HTML
                $total_pages = ceil($total_records / $per_page);
                if ($total_pages > 1) {
                    $html .= '<div class="row mt-4">
                        <div class="col-12 text-center">
                            <nav aria-label="Page navigation">
                                <ul class="pagination justify-content-center">';
                    
                    // Previous button
                    $prev_disabled = ($page <= 1) ? 'disabled' : '';
                    $html .= '<li class="page-item ' . $prev_disabled . '">
                                <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . ($page - 1) . ')" aria-label="Previous">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>';

                    // Page numbers
                    $start_page = max(1, $page - 2);
                    $end_page = min($total_pages, $page + 2);
                    
                    for ($i = $start_page; $i <= $end_page; $i++) {
                        $active = ($i == $page) ? 'active' : '';
                        $html .= '<li class="page-item ' . $active . '">
                                    <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . $i . ')">' . $i . '</a>
                                </li>';
                    }

                    // Next button
                    $next_disabled = ($page >= $total_pages) ? 'disabled' : '';
                    $html .= '<li class="page-item ' . $next_disabled . '">
                                <a class="page-link" href="javascript:void(0)" onclick="loadPage(' . ($page + 1) . ')" aria-label="Next">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>';

                    $html .= '</ul>
                            </nav>
                        </div>
                    </div>';
                }

                echo $html;
            } else {
                if ($this->session->userdata('userLoginID')) {
                    $tncp_link = 'legal/property-registration-verification-form';
                } else {
                    $tncp_link = 'user-login';
                    $this->session->set_userdata('firstRefererLink', 'legal/property-registration-verification-form');
                }
                $html = noResultMessageHtml($tncp_link);
                echo $html;
            }
        } else {
            // Load the view with default data if no search parameters are provided
            $data['statedata'] = $this->Mainmodel->get_states();
            $get_document_amount = $this->Mainmodel->gettablerow('tbl_webconfig', array('id' => '1'));
            $data['document_amount'] = $get_document_amount->view_document_amount;
            $data['user_email'] = $this->session->userdata('userLoginEmail');
            $this->load->view('front/property_registration_verification', $data);
        }
    }
public function get_address_suggestions()
{
    $query = $this->input->get('term'); // jQuery UI autocomplete sends 'term'

    $this->db->select('Address, 
                       ANY_VALUE(city_id) as city_id, 
                       ANY_VALUE(state_id) as state_id');
    $this->db->from('registration_details');
    $this->db->like('Address', $query);
    $this->db->group_by('Address');
    $this->db->limit(10);

    $db_query = $this->db->get();

    // ✅ Handle query failure gracefully
    if (!$db_query) {
        log_message('error', 'Address suggestion query failed: ' . $this->db->last_query());
        echo json_encode([]);
        return;
    }

    $results = $db_query->result();
    $suggestions = [];

    foreach ($results as $row) {
        $suggestions[] = [
            'label' => $row->Address, // Displayed in autocomplete
            'value' => $row->Address, // Value inserted into input
            'city_id' => $row->city_id,
            'state_id' => $row->state_id
        ];
    }

    echo json_encode($suggestions);
}

public function title_check_view(){
     
        $this->load->view('front/title_check');
}
public function save_paid_data_registration() {
        // Check if the request is POST
        if ($this->input->method() === 'post') {
            // Verify user is logged in
            if (!$this->session->userdata('userLoginID')) {
                $response = array(
                    'status' => 'error',
                    'message' => 'User not logged in. Please log in to proceed.'
                );
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
                return;
            }

            // Retrieve POST data
            $user_id = $this->session->userdata('userLoginID');
            $registration_id = $this->input->post('registration_id', TRUE);
            $payment_status = $this->input->post('payment_status', TRUE) ?: 0; // Default to 0 as per table schema
            $generated_report = $this->input->post('generated_report', TRUE) ?: 'null'; // Default to 'null' as per table schema

            // Validate required fields
            if (empty($registration_id)) {
                $response = array(
                    'status' => 'error',
                    'message' => 'Registration ID is required.'
                );
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
                return;
            }

            // Check if the registration record exists
            $registration = $this->Mainmodel->gettablerow('registration_details', array('id' => $registration_id, 'pn_status' => 1));
            if (!$registration) {
                $response = array(
                    'status' => 'error',
                    'message' => 'Invalid or inactive registration record.'
                );
                $this->output
                    ->set_content_type('application/json')
                    ->set_output(json_encode($response));
                return;
            }

            // Prepare data for insertion
            $data = array(
                'user_id' => $user_id,
                'registration_id' => $registration_id,
                'payment_status' => $payment_status,
                'generated_report' => $generated_report,
                'status' => 1, // Default to 1 as per table schema
                'created_at' => date('Y-m-d H:i:s'), // Current timestamp
                'updated_at' => date('Y-m-d H:i:s') // Current timestamp
            );

            // Insert into tbl_paid_data_registration
            $this->db->insert('tbl_paid_data_registration', $data);

            if ($this->db->affected_rows() > 0) {
                $response = array(
                    'status' => 'success',
                    'message' => 'Payment data saved successfully.'
                );
            } else {
                $response = array(
                    'status' => 'error',
                    'message' => 'Failed to save payment data.'
                );
            }

            // Return JSON response
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($response));
        } else {
            // Handle non-POST requests
            $response = array(
                'status' => 'error',
                'message' => 'Invalid request method. Please use POST.'
            );
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode($response));
        }
    }
     public function generate_registration_certificate()
{
    // Load necessary libraries and models
    $this->load->model('Mainmodel');
    $this->load->library('pdf'); // Dompdf library

    // Get POST data
    $registration_id = $this->input->post('registration_id', TRUE);
    $user_id = $this->session->userdata('userLoginID');
    $customer_input = [
        'reg_no' => $this->input->post('reg_no', TRUE),
        'reg_date' => $this->input->post('reg_date', TRUE),
        'deed_type' => $this->input->post('deed_type', TRUE),
        'seller_name' => $this->input->post('seller_name', TRUE),
        'purchaser_name' => $this->input->post('purchaser_name', TRUE),
        'property_address' => $this->input->post('property_address', TRUE),
        'state_id' => $this->input->post('state_id', TRUE),
        'city_id' => $this->input->post('city_id', TRUE),
    ];

    // Debug: Log customer_input
    log_message('debug', 'Customer Input: ' . print_r($customer_input, true));

    // Validate inputs
    if (empty($registration_id) || empty($user_id)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid Registration ID or User not logged in',
            'csrfTokenName' => $this->security->get_csrf_token_name(),
            'csrfHash' => $this->security->get_csrf_hash()
        ]);
        return;
    }

    // Validate date format (if provided)
    if (!empty($customer_input['reg_date']) && !preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $customer_input['reg_date'])) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid date format. Use DD/MM/YYYY.',
            'csrfTokenName' => $this->security->get_csrf_token_name(),
            'csrfHash' => $this->security->get_csrf_hash()
        ]);
        return;
    }

    // Fetch the registration record from the database
    $this->db->select('r.*, s.st_name AS state_name, c.name AS city_name');
    $this->db->from('registration_details r');
    $this->db->join('tbl_state s', 'r.state_id = s.st_id', 'left');
    $this->db->join('tbl_city c', 'r.city_id = c.cid', 'left');
    $this->db->where('r.id', $registration_id);
    $this->db->where('r.pn_status', 1);
    $registration = $this->db->get()->row();

    if (!$registration) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Registration record not found or inactive',
            'csrfTokenName' => $this->security->get_csrf_token_name(),
            'csrfHash' => $this->security->get_csrf_hash()
        ]);
        return;
    }

    // Get city and state names
    $city_name = $registration->city_name ?: 'N/A';
    $state_name = $registration->state_name ?: 'N/A';

    // Generate sequential report ID (start from 0001)
    $current_year = date('Y');
    $sequence_file = FCPATH . 'application/storage/registration_report_sequence.txt';
    $sequence_number = 1;
    $storage_dir = FCPATH . 'application/storage/';
    if (!is_dir($storage_dir)) {
        mkdir($storage_dir, 0755, true);
    }
    if (file_exists($sequence_file)) {
        $sequence_data = file_get_contents($sequence_file);
        $sequence_parts = explode(':', $sequence_data);
        if (count($sequence_parts) === 2 && $sequence_parts[0] === $current_year) {
            $sequence_number = (int)$sequence_parts[1] + 1;
        }
    }
    file_put_contents($sequence_file, $current_year . ':' . sprintf('%04d', $sequence_number), LOCK_EX);
    $report_id = sprintf('REG-%s-%04d', $current_year, $sequence_number);

    // Update or insert into tbl_paid_data_registration
    $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_registration', [
        'user_id' => $user_id,
        'registration_id' => $registration_id,
        'payment_status' => 1,
        'status' => 1
    ]);

    if (!$paid_data) {
        $this->Mainmodel->insert('tbl_paid_data_registration', [
            'user_id' => $user_id,
            'registration_id' => $registration_id,
            'payment_status' => 1,
            'status' => 1,
            'generated_report' => 'yes',
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    } else {
        $this->Mainmodel->update('tbl_paid_data_registration', [
            'generated_report' => 'yes',
            'updated_at' => date('Y-m-d H:i:s')
        ], [
            'user_id' => $user_id,
            'registration_id' => $registration_id
        ]);
    }

    // Prepare data for the view
    $generation_date = date('d F Y');
    $generation_datetime = date('d-m-Y H:i');
    $user_name = $this->session->userdata('userLoginName') ?? 'Customer';
    $data = [
        'registration' => (array)$registration,
        'report_id' => $report_id,
        'generation_date' => $generation_date,
        'generation_datetime' => $generation_datetime,
        'user_name' => $user_name,
        'city_name' => $city_name,
        'state_name' => $state_name,
        'customer_input' => $customer_input
    ];

    // Load Dompdf
    $options = $this->pdf->option();
    $options->set('isRemoteEnabled', true);
    $dompdf = $this->pdf->load($options);

    // Render HTML from view
    $html = $this->load->view('front/registration_certificate', $data, true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Save PDF
    $file_path = 'Uploads/certificates/registration_certificate_' . $registration_id . '_' . time() . '.pdf';
    if (!is_dir(FCPATH . 'Uploads/certificates')) {
        mkdir(FCPATH . 'Uploads/certificates', 0777, true);
    }
    file_put_contents(FCPATH . $file_path, $dompdf->output());

    // Get property address for certificate logging
    $property_address = $registration->Address ?: ($customer_input['property_address'] ?: ($city_name . ', ' . $state_name));

    // Log certificate data
    $certificate_data = [
        'user_id'          => $user_id,
        'certificate_type' => 'Property Registration Verification',
        'certificate_name' => $report_id,
        'file_path'        => $file_path,
        'created_at'       => date('Y-m-d H:i:s'),
        'report_id'        => $report_id,
        'property_address' => $property_address
    ];
    $this->Mainmodel->save_user_certificate($certificate_data);

    // Send email
    $user_email = $this->session->userdata('userLoginEmail');
    if (empty($user_email)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'No valid email address',
            'csrfTokenName' => $this->security->get_csrf_token_name(),
            'csrfHash' => $this->security->get_csrf_hash()
        ]);
        return;
    }

    $this->load->library('PHPMailer_Lib');
    $email_data = [
        'toid' => $user_email,
        'name' => $user_name,
        'subject' => 'Your Property Title Check Report is Ready',
        'message' => '<p>Dear ' . $user_name . ',</p>
                  <p>Thank you for choosing Proclee.com – India’s trusted platform for smarter, safer property decisions.</p>
                  <p>We’re happy to share that your Property Title Check Report is ready.</p>
                  <p><a href="' . base_url($file_path) . '" style="display: inline-block; padding: 10px 20px; background-color: #007bff; color: #fff; text-decoration: none; border-radius: 4px; font-weight: bold;">📄 Download Property Title Check Report (PDF)</a></p>
                  <p><strong>But why stop at just one layer of verification?</strong><br>
                     Unlock More. Stay Safe. Verify All.</p>
                  <p>At Proclee.com, we go beyond the surface to protect your property investment from legal risks and hidden claims. With just one click, you can now verify:</p>
                  <ul>
                      <li>✅ RERA Project Approvals</li>
                      <li>✅ Court Case Checks (Civil)</li>
                      <li>✅ Public Notice</li>
                      <li>✅ Auction / Bank Mortgage Notices</li>
                      <li>✅ Govt. Property Attachment</li>
                  </ul>
                  <p>Or get the Comprehensive Property Verification Report – Everything you need to know, in one professionally prepared file.</p>
                  <p><em>"A home is forever. So should be your peace of mind."</em></p>
                  <p>Before you buy, invest, or loan, let Proclee verify what matters most.</p>
                  <p>Save time. Avoid fraud. Be future-ready.</p>'
    ];
    $email_result = $this->phpmailer_lib->sendmailfun($email_data);

    if ($email_result !== true) {
        log_message('error', 'Failed to send registration certificate email to ' . $user_email . ': ' . $email_result);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to send email: ' . $email_result,
            'csrfTokenName' => $this->security->get_csrf_token_name(),
            'csrfHash' => $this->security->get_csrf_hash()
        ]);
        return;
    }

    log_message('info', 'Registration certificate email sent successfully to ' . $user_email);

    echo json_encode([
        'status' => 'success',
        'download_url' => base_url($file_path),
        'report_id' => $report_id,
        'csrfTokenName' => $this->security->get_csrf_token_name(),
        'csrfHash' => $this->security->get_csrf_hash()
    ]);
}

 public  function instant_property_check(){
        // Load state data
    $data['statedata'] = $this->Mainmodel->getdata('tbl_state', ['delete_status' => 2]);

    // Load the view with all data
    $this->load->view('front/instant_property_check', $data);
 }

 public function blog_contact($id)
{
    $this->load->helper(['form']);
    $this->load->library(['form_validation', 'PHPMailer_Lib']);
    $this->load->model('Mainmodel');

    // Get blog details
    $data['single_blog'] = $this->Mainmodel->get_blog_by_id($id);

    // Get info details (like your contact numbers)
    $data['infodetails'] = $this->Mainmodel->gettablerow('tbl_info', ['status' => 1]);

    // Check if form submitted
    if ($this->input->post()) {
        $this->form_validation->set_rules('name', 'Name', 'trim|required|min_length[2]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
        $this->form_validation->set_rules('phone', 'Phone', 'trim|required|regex_match[/^[0-9]{10}$/]');
        $this->form_validation->set_rules('subject', 'Subject', 'trim|required|min_length[3]');
        $this->form_validation->set_rules('message', 'Message', 'trim|required|min_length[10]');

        if ($this->form_validation->run()) {
            $name    = $this->input->post('name', TRUE);
            $email   = $this->input->post('email', TRUE);
            $phone   = $this->input->post('phone', TRUE);
            $subject = $this->input->post('subject', TRUE);
            $message = $this->input->post('message', TRUE);

            // Send email (reuse your PHPMailer logic)
            $mailData = [
                'toid' => 'info@proclee.com',
                'name' => $name,
                'subject' => 'Contact Form Submission: ' . htmlspecialchars($subject),
                'message' => $message
            ];

            $result = $this->phpmailer_lib->sendmailfun($mailData);

            if ($result === true) {
                $data['success_message'] = 'Thank you for contacting us! We will get back to you soon.';
            } else {
                $data['error_message'] = 'Failed to send your message. Please try again.';
            }
        } else {
            $data['error_message'] = 'Please correct the errors in the form.';
        }
    }

    $this->load->view('front/single_blog', $data);
}

public function certifiate_cancel()
{
    $this->session->set_flashdata('error', 'Payment Cancelled!');
    redirect('certificates'); // redirect wherever needed
}


 public function get_city_name()
{
    $city_id  = $this->input->get('city_id');
    $state_id = $this->input->get('state_id');

    if ($city_id) {
        $city = $this->Mainmodel->get_row('tbl_city', ['cid' => $city_id]);

        if ($city) {
            echo json_encode([
                'status'    => 'success',
                'city_name' => $city->name
            ]);
        } else {
            echo json_encode(['status' => 'error']);
        }
        return;
    }
    $get_city = $this->Mainmodel->get_data( 'tbl_city', ['st_id' => $state_id],'name','ASC' );

    echo '<option value="">Select City*</option>';
    foreach ($get_city as $value) {
        echo '<option value="' . $value->cid . '">' . $value->name . '</option>';
    }
}


public function sampleReportClick()
{
    $user_id = $this->session->userdata('userLoginID')
        ? $this->session->userdata('userLoginID')
        : 'Guest';

    $data = json_decode(file_get_contents("php://input"), true);
    $report_type = $data['report_type'] ?? 'UNKNOWN';
    $log_message = "User ({$user_id}) clicked on sample report: {$report_type}";

    // Save log
    $this->Mainmodel->user_logs(
        "Sample Report Click",
        $log_message,
        7 // Category ID
    );

    echo json_encode(['status' => 'success']);
}

public function sampleReportClick_a()
{
    $user_id = $this->session->userdata('userLoginID')
        ? $this->session->userdata('userLoginID')
        : 'Guest';

    $data = json_decode(file_get_contents("php://input"), true);
    $report_type = $data['report_type'] ?? 'UNKNOWN';
    $log_message = "User ({$user_id}) clicked on sample report: {$report_type}";

    // Save log
    $this->Mainmodel->user_logs(
        "Sample Auction Report Click",
        $log_message,
        8 // Category ID
    );

    echo json_encode(['status' => 'success']);
}

public function sampleReportClick_pc()
{
    $user_id = $this->session->userdata('userLoginID')
        ? $this->session->userdata('userLoginID')
        : 'Guest';

    $data = json_decode(file_get_contents("php://input"), true);
    $report_type = $data['report_type'] ?? 'UNKNOWN';
    $log_message = "User ({$user_id}) clicked on sample report: {$report_type}";

    // Save log
    $this->Mainmodel->user_logs(
        "Sample Proclee Comprehensive Report Click",
        $log_message,
        20 // Category ID
    );

    echo json_encode(['status' => 'success']);
}

public function sampleReportClick_n()
{
    $user_id = $this->session->userdata('userLoginID')
        ? $this->session->userdata('userLoginID')
        : 'Guest';

    $data = json_decode(file_get_contents("php://input"), true);
    $report_type = $data['report_type'] ?? 'UNKNOWN';
    $log_message = "User ({$user_id}) clicked on sample report: {$report_type}";

    // Save log
    $this->Mainmodel->user_logs(
        "Sample Public Notice Report Click",
        $log_message,
        5 // Category ID
    );

    echo json_encode(['status' => 'success']);
}


public function sampleReportClick_rera()
{
    $user_id = $this->session->userdata('userLoginID')
        ? $this->session->userdata('userLoginID')
        : 'Guest';

    $data = json_decode(file_get_contents("php://input"), true);
    $report_type = $data['report_type'] ?? 'UNKNOWN';
    $log_message = "User ({$user_id}) clicked on sample report: {$report_type}";

    // Save log
    $this->Mainmodel->user_logs(
        "Sample Rera Approved Report Click",
        $log_message,
        14 // Category ID
    );

    echo json_encode(['status' => 'success']);
}


public function sampleReportClick_court()
{
    $user_id = $this->session->userdata('userLoginID')
        ? $this->session->userdata('userLoginID')
        : 'Guest';

    $data = json_decode(file_get_contents("php://input"), true);
    $report_type = $data['report_type'] ?? 'UNKNOWN';
    $log_message = "User ({$user_id}) clicked on sample report: {$report_type}";

    // Save log
    $this->Mainmodel->user_logs(
        "Sample Property Court Report Click",
        $log_message,
        21 // Category ID
    );

    echo json_encode(['status' => 'success']);
}

public function searchProjectName()
{
    $data = json_decode(file_get_contents("php://input"), true);
    $keyword = trim($data['keyword'] ?? '');

    if (strlen($keyword) < 2) {
        echo json_encode([]);
        return;
    }

    $result = $this->Mainmodel->getProjectNameSuggestions($keyword);
    echo json_encode($result);
}

public function searchProjectName_r()
{
    $data = json_decode(file_get_contents("php://input"), true);
    $keyword = trim($data['keyword'] ?? '');

    if (strlen($keyword) < 2) {
        echo json_encode([]);
        return;
    }

    $result = $this->Mainmodel->getProjectNameSuggestions_r($keyword);
    echo json_encode($result);
}

public function searchProjectName_rera_litigation()
{
    $data = json_decode(file_get_contents("php://input"), true);
    $keyword = trim($data['keyword'] ?? '');

    if (strlen($keyword) < 2) {
        echo json_encode([]);
        return;
    }

    $result = $this->Mainmodel->getProjectNameSuggestions_rl($keyword);
    echo json_encode($result);
}

public function searchVillage()
{
    $data = json_decode(file_get_contents("php://input"), true);
    $keyword = $data['keyword'] ?? '';

    $result = $this->Mainmodel->getVillagetNameSuggestions($keyword);

    echo json_encode($result);
    exit;
}

public function searchaddress_ed_list()
{
    header('Content-Type: application/json');  // ✅ add this

    $data = json_decode(file_get_contents("php://input"), true);
    $keyword = trim($data['keyword'] ?? '');

    if (strlen($keyword) < 4) {
        echo json_encode([]);
        return;
    }

    $result = $this->Mainmodel->getaddressSuggestions($keyword);
    echo json_encode($result);
}

////////////////new index
public function index_new($page = 'index-new')
{
    // check view exists
    if (!file_exists(APPPATH . 'views/front/' . $page . '.php')) {
        show_404();
    }
    $data['title'] = ucfirst(str_replace('-', ' ', $page));

    $data['logged_user'] = $this->session->userdata('user');
    $total_entries = $this->Mainmodel->get_certificate_contact_count();
    $data['total_value_saved'] = floor($total_entries / 2) * 2; // Increment by 2 for every 2 entries
    // Get city ID from URL or set a default value
    $id = $this->uri->segment(3) ?? 1;
    $data['testimonial'] = $this->Mainmodel->getdata('tbl_home_testimonial', ['status' => 1]);

    $this->load->view('templates/header', $data);
    $this->load->view('front/' . $page, $data);
    $this->load->view('templates/footer', $data);
}

////new 28/01/2026
public function is_api_request()
{
    // Postman / AJAX / Mobile
    if (
        (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) ||
        (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) ||
        (!empty($_SERVER['HTTP_X_REQUESTED_WITH'])) // ajax
    ) {
        return true;
    }
    return false;
}
 public function get_serchcertificate_old()
{
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$post = $this->input->get();

if (!$this->session->userdata('userLoginID')) {
        // save search for later
        $this->session->set_userdata('pending_search', $post);
        echo json_encode([
            'status'   => 'login_required',
            'redirect' => base_url('user-login?return=certificates')
        ]);
        exit; // ✅ VERY IMPORTANT
    }


$search_term = !empty($post['search']) ? strtolower(trim($post['search'])) : '';
    log_message('debug', 'GET parameters in get_serchcertificate: ' . print_r($post, true));

    $log_message = "Searched Property Verification Certificate Data";
    $searched_parameters = "";
    if (!empty($post) && is_array($post)) {
        $searched_parameters .= "Parameters: ";
        $params = [];
        if (!empty($post['p_name'])) {
            $params[] = "Project Name: " . $post['p_name'];
        }
        if (!empty($post['plot_or_khasra'])) {
            $params[] = "Plot No Or Khasra No.: " . $post['plot_or_khasra'];
        }
        if (!empty($post['colony_or_town'])) {
            $params[] = "Colony Or Town: " . $post['colony_or_town'];
        }
        if (!empty($post['address'])) {
            $params[] = "Address: " . $post['address'];
        }
        if (!empty($post['city_id'])) {
            $city = $this->Mainmodel->gettablerow('tbl_city', array('cid' => $post['city_id']));
            $params[] = "City: " . ($city ? $city->name : $post['city_id']);
        }
        if (!empty($post['state_id'])) {
            $state = $this->Mainmodel->gettablerow('tbl_state', array('st_id' => $post['state_id']));
            $params[] = "State: " . ($state ? $state->st_name : $post['state_id']);
        }
        $searched_parameters .= implode(", ", $params);
    } else {
        $searched_parameters .= "No search parameters.";
    }

    $user_id = $this->session->userdata('userLoginID') ?: null;
    $this->session->set_userdata('serchdata', $post);

    $condition = array();

    //$selected_plot = !empty($post['plot_no']) ? trim($post['plot_no']) : "";
   // $selected_khasra = !empty($post['khasra_no']) ? trim($post['khasra_no']) : "";
   // $selected_town = !empty($post['town']) ? trim($post['town']) : "";
   // $selected_town = !empty($post['tehsil']) ? trim($post['tehsil']) : "";

    $selected_khasra = !empty($post['plot_or_khasra']) ? trim($post['plot_or_khasra']) : "";
    $selected_plot = !empty($post['plot_or_khasra']) ? trim($post['plot_or_khasra']) : "";
    $selected_town = !empty($post['colony_or_town']) ? trim($post['colony_or_town']) : "";


    if (!empty($post['colony_or_town'])) {
        $condition['colony_or_town'] = $post['colony_or_town'];
    }
    if (!empty($post['plot_or_khasra'])) {
        $condition['plot_or_khasra'] = $post['plot_or_khasra'];
    }
    if (!empty($post['p_name'])) {
        $condition['name'] = $post['p_name'];
    }
    if (!empty($post['rera_reg_no'])) {
        $condition['rera_regno'] = $post['rera_reg_no'];
    }
    if (!empty($post['address'])) {
        $condition['address'] = $post['address'];
    }
    if (!empty($post['city_id'])) {
        $condition['city_id'] = $post['city_id'];
    }
    if (!empty($post['state_id'])) {
        $condition['state_id'] = $post['state_id'];
    }

    $push_condition = [];
    if (!empty($condition)) {
        $condition['delete_status'] = 2;
        $push_condition[] = $condition;
    }

    $data['filter'] = [];
    $public = [];
    $rera = [];
    $court = [];
    $auction = [];
    $tncp = [];
    $eddata = [];

    $purchase_notice = $this->Mainmodel->certificatedatapulic($push_condition, '58');
    $dispute_notice = $this->Mainmodel->certificatedatapulic($push_condition, '25');
    $document_lost_notice = $this->Mainmodel->certificatedatapulic($push_condition, '26');
    $mortgage_notice = $this->Mainmodel->certificatedatapulic($push_condition, '52');
    $possession_notice = $this->Mainmodel->certificatedatapulic($push_condition, '53');
    $forge_fake_notice = $this->Mainmodel->certificatedatapulic($push_condition, '54');
    $power_attorney_notice = $this->Mainmodel->certificatedatapulic($push_condition, '56');
    $court_notice = $this->Mainmodel->certificatedatapulic($push_condition, '57');
    $nomination_notice = $this->Mainmodel->certificatedatapulic($push_condition, '100');
    $other_notice = $this->Mainmodel->certificatedatapulic($push_condition, '59');

    $auction = $this->Mainmodel->certificatedataauction($push_condition);
    $tncp = $this->Mainmodel->certificatedatatncp($push_condition);
    $rera = !empty($post['word_type']) && $post['word_type'] == 'anyword' 
        ? $this->Mainmodel->searchadvacerera('tbl_rera', $condition) 
        : $this->Mainmodel->certificatedatarera($push_condition);
    $court = $this->Mainmodel->certificatedatacourtcase($push_condition);
    $eddata = $this->Mainmodel->certificatedataed($push_condition);

    // merge all arrays
    $arr = array_merge(
        $purchase_notice, $dispute_notice, $document_lost_notice, $mortgage_notice,
        $possession_notice, $forge_fake_notice, $power_attorney_notice, $court_notice,
        $nomination_notice, $other_notice, $rera, $court, $tncp, $auction, $eddata
    );

    // deduplicate by specific keys
$unique = [];
$deduped = [];

foreach ($arr as $row) {
    // Create a key for deduplication
    $key = strtolower(
        trim($row->plot_no ?? '') . '|' .
        trim($row->khasra_no ?? '') . '|' .
        // trim($row->tehsil ?? '') . '|' .
        //trim($row->town ?? '') . '|' .
        trim($row->city_id ?? '')
    );

    // Handle colony_name separately for "Not mentioned" case
    $colony_name = trim($row->colony_name ?? '');
    $is_not_mentioned = ($colony_name === 'Not mentioned');

    // Create a secondary key including colony_name for comparison
    $full_key = $key . '|' . $colony_name;

    if (!isset($unique[$key])) {
        // If this is the first occurrence of the key, store it
        $unique[$key] = [
            'not_mentioned' => $is_not_mentioned ? $row : null,
            'specific' => !$is_not_mentioned ? $row : null,
            'full_keys' => [$full_key => true]
        ];
        if (!$is_not_mentioned) {
            $deduped[] = $row; // Prefer the specific colony_name
        } else {
            $deduped[] = $row; // Temporarily add, might be replaced
        }
    } else {
        // If key exists, check for "Not mentioned" vs specific colony_name
        if ($is_not_mentioned && $unique[$key]['specific']) {
            // If we already have a specific colony_name, skip adding "Not mentioned"
            continue;
        } elseif (!$is_not_mentioned && $unique[$key]['not_mentioned'] && !isset($unique[$key]['full_keys'][$full_key])) {
            // If we have a "Not mentioned" record and this is a specific colony_name, replace it
            foreach ($deduped as $index => $existing_row) {
                if (trim($existing_row->colony_name ?? '') === 'Not mentioned' &&
                    trim($existing_row->plot_no ?? '') === trim($row->plot_no ?? '') &&
                    trim($existing_row->khasra_no ?? '') === trim($row->khasra_no ?? '') &&
                    trim($existing_row->tehsil ?? '') === trim($row->tehsil ?? '') &&
                   // trim($existing_row->town ?? '') === trim($row->town ?? '') &&
                    trim($existing_row->city_id ?? '') === trim($row->city_id ?? '')) {
                    $deduped[$index] = $row; // Replace with specific colony_name
                    break;
                }
            }
            $unique[$key]['specific'] = $row;
            $unique[$key]['full_keys'][$full_key] = true;
        } elseif (!isset($unique[$key]['full_keys'][$full_key])) {
            // If no duplicate full_key, add the record
            $deduped[] = $row;
            $unique[$key]['full_keys'][$full_key] = true;
            if (!$is_not_mentioned) {
                $unique[$key]['specific'] = $row;
            } else {
                $unique[$key]['not_mentioned'] = $row;
            }
        }
    }
}

$arr = $deduped;

if ($search_term) {
    $arr = array_filter($arr, function($row) use ($search_term) {
        $fields_to_search = [
            $row->name ?? '',
            $row->plot_no ?? '',
            $row->khasra_no ?? '',
            $row->colony_name ?? '',
            $row->town ?? '',
            $row->tehsil ?? '',
            $row->city_name ?? '',
            $row->address ?? ''
        ];
        foreach ($fields_to_search as $field) {
            if (strpos(strtolower($field), $search_term) !== false) {
                return true;
            }
        }
        return false;
    });
}


   // ---------------- Pagination ----------------
    $page = !empty($post['page']) ? intval($post['page']) : 1;
    $per_page = !empty($post['per_page']) ? intval($post['per_page']) : 12;
    $total_records = count($arr);
    $total_pages = ceil($total_records / $per_page);

    $offset = ($page - 1) * $per_page;
    $paged_data = array_slice($arr, $offset, $per_page);

    // ✅ Resolve user_id from GET parameter or session
$user_id = !empty($post['user_id']) ? (int)$post['user_id'] : ($this->session->userdata('userLoginID') ?: null);

   // ===================== 🔹 Add Flag Logic Here (with debug logs) =====================
if (!empty($user_id) && !empty($paged_data)) {
    $this->db->select('sel_plot_no, sel_khasra_no, sel_colony_name, sel_town, sel_city_id');
    $this->db->from('certificate_contact');
    $this->db->where(['user_id' => $user_id, 'payment_status' => 1, 'certificate_status' => 1]);
    $exists = $this->db->get()->result();

    // Normalizer (same as before)
    $normalize = function($v) {
        $s = strtolower(trim((string)$v));
        $s = preg_replace('/[\x00-\x1F\x7F]/u', '', $s); // remove control chars
        $s = str_replace([' '], ' ', $s); // replace non-breaking spaces
        $s = preg_replace('/\s+/', ' ', $s); // collapse spaces
        if ($s === '' || $s === 'not mentioned' || $s === 'notmentioned') {
            $s = 'not mentioned';
        }
        return $s;
    };
    // Build map of generated certificate keys
    $map = [];
    foreach ($exists as $e) {
        $k = implode('|', [
            $normalize($e->sel_plot_no),
            $normalize($e->sel_khasra_no),
            $normalize($e->sel_colony_name),
            $normalize($e->sel_town),
            (string)$normalize($e->sel_city_id)
        ]);
        $map[$k] = true;
    }
    // Now compare each row from search results
    foreach ($paged_data as &$r) {
        $key = implode('|', [
            $normalize($r->plot_no ?? ''),
            $normalize($r->khasra_no ?? ''),
            $normalize($r->colony_name ?? ''),
            $normalize($r->town ?? ''),
            (string)$normalize($r->city_id ?? '')
        ]);

        $r->has_generated_report = !empty($map[$key]);

    }
    unset($r);
} else {
    foreach ($paged_data as &$r) {
        $r->has_generated_report = false;
    }
    unset($r);
}


    $result_count = $total_records;
    $result_get = "Search returned " . $result_count . " certificate record(s).";

    $this->db->insert('tbl_search_thing', [
        'user_id' => $user_id,
        'message' => $log_message,
        'searched_parameters' => $searched_parameters,
        'result_get' => $result_get,
        'time' => date('Y-m-d H:i:s')
    ]);

    $data['filter'] = [$paged_data];
    $data['selected_plot'] = $selected_plot;
    $data['selected_khasra'] = $selected_khasra;
    $data['selected_town'] = $selected_town;

    $data['pagination'] = [
        'current_page' => $page,
        'per_page' => $per_page,
        'total_pages' => $total_pages,
        'total_records' => $total_records
    ];

    echo json_encode(['status' => 'success', 'data' => $data]);
}



}