<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");

class BankAuctionController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Mainmodel');
        $this->load->library(['form_validation', 'session']);
        $this->load->library('main_lib');
       
        //  $this->load->library('phpmailer_lib'); 
    }

    // Main page
    public function index() {
        $this->load->view('front/bank_auction_form');
    }




    public function send_otp() {
    if ($this->input->post()) {
        $mobile = $this->input->post('mobile_no');
        $name = $this->input->post('authorized_person_name');

        // Validate mobile number
        if(!preg_match('/^[0-9]{10}$/', $mobile)){
            echo json_encode(['status' => false, 'message' => 'Enter a valid 10-digit mobile number.']);
            return;
        }

        // Generate a random 6-digit OTP
      $otp_code = rand(1000, 9999);


        // Store OTP and user info in session
        $this->session->set_userdata([
            'otp_code' => $otp_code,
            'mobile_no_code' => $mobile,
            'authorized_person_name_code' => $name,
            'otp_time' => time() // optional: for expiry check
        ]);

        // Prepare the message
        $msg = "Hi, $otp_code is your Mobile Verification Code for Proclee. Thanks";

        // Send OTP using main_lib
        $send_sms = $this->main_lib->send_otp($mobile, $msg, '1707169771694706145');

        if($send_sms){
            echo json_encode(['status' => true, 'message' => 'OTP sent to your mobile number.']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to send OTP. Please try again.']);
        }
    }
}
    // AJAX: Verify OTP
    public function verify_otp() {
        if ($this->input->post()) {
            $otp_input = $this->input->post('otp_verify');
            $mobile_input = $this->input->post('mobile_verify');

            if ($otp_input == $this->session->userdata('otp_code')) {
                $this->session->set_userdata('otp_verified', true);
                $this->session->unset_userdata('otp_code');
                echo json_encode(['status' => true, 'message' => 'OTP verified. You can post auction now.']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Invalid OTP!']);
            }
        }
    }
public function submit_auction() {
    if ($this->input->post()) {

        // Check OTP verification
        if(!$this->session->userdata('otp_verified')){
            echo json_encode(['status'=>false, 'message'=>'OTP not verified!']);
            return;
        }

        $this->load->library('Whatsapp_lib');
        $this->load->library('PHPMailer_Lib'); 

        // Get session data
        $authorized_person_name = $this->session->userdata('authorized_person_name_code');
        $mobile_no = $this->session->userdata('mobile_no_code');

        // Format mobile number
        $mobile_no = preg_replace('/\D/', '', $mobile_no);
        if(strlen($mobile_no) == 10){
            $mobile_no = '91'.$mobile_no;
        }

        // Get form input
        $bank_name = $this->input->post('bank_name');
        $email = $this->input->post('email');

        // Upload path
        $upload_path = './allimgs/bankAuctionNotices/';
        if(!is_dir($upload_path)) { mkdir($upload_path, 0777, true); }

        $auction_files = [];
        if(!empty($_FILES['auction_files']['name'][0])){
            $countfiles = count($_FILES['auction_files']['name']);
            for($i=0; $i<$countfiles; $i++){
                $_FILES['file']['name']     = $_FILES['auction_files']['name'][$i];
                $_FILES['file']['type']     = $_FILES['auction_files']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['auction_files']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['auction_files']['error'][$i];
                $_FILES['file']['size']     = $_FILES['auction_files']['size'][$i];

                $config['upload_path']   = $upload_path;
                $config['allowed_types'] = '*';
                $config['max_size']      = 50000;

                $this->load->library('upload', $config);

                if($this->upload->do_upload('file')){
                    $data = $this->upload->data();
                    $auction_files[] = $data['file_name'];
                }
            }
        }

        // Insert into DB
        $data = [
            'authorized_person_name' => $authorized_person_name,
            'mobile_no'              => $mobile_no,
            'bank_name'              => $bank_name,
            'email'                  => $email,
            'auction_files'          => !empty($auction_files) ? json_encode($auction_files) : NULL,
            'created_at'             => date('Y-m-d H:i:s')
        ];

        $insert = $this->Mainmodel->adddata('tbl_bank_auction', $data);

        if($insert){
            // Send Admin email
            $admin_email = "info@proclee.com";
            $message = '
                <div>
                    <p>Dear Admin,</p>
                    <p>A new <strong>Bank Auction Notice</strong> has been submitted on Proclee.com.</p>
                    <ul>
                        <li>Authorized Person: '.htmlspecialchars($authorized_person_name).'</li>
                        <li>Bank Name: '.htmlspecialchars($bank_name).'</li>
                        <li>Email: '.htmlspecialchars($email).'</li>
                        <li>Mobile No: '.htmlspecialchars($mobile_no).'</li>
                    </ul>
                    <p><a href="'.base_url("admin/bank-auctions").'">Review Auction Notices</a></p>
                    <p>Best regards,<br>Proclee System</p>
                </div>
            ';

            $email_data = [
                'toid'        => $admin_email,
                'name'        => 'Admin',
                'subject'     => 'New Bank Auction Notice Submitted',
                'message'     => $message,
                'attachments' => []
            ];

            if(!empty($auction_files)){
                foreach($auction_files as $file){
                    $email_data['attachments'][] = $upload_path.$file;
                }
            }

            $this->phpmailer_lib->sendmailfun($email_data);

            // Send WhatsApp template message
            $template_payload = [
                "name" => "hello_world",
                "language" => ["code" => "en_US"]
            ];

            $this->whatsapp_lib->send_message($mobile_no, $template_payload, 'template');

            // Clear session
            $this->session->unset_userdata(['authorized_person_name_code','mobile_no_code','otp_verified']);

            echo json_encode(['status'=>true, 'message'=>'Your Auction Notice has been successfully posted.']);
        } else {
            echo json_encode(['status'=>false, 'message'=>'Something went wrong. Try again.']);
        }
    }
}


}