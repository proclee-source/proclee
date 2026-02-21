<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/REST_Controller.php';

class Authentication extends REST_Controller {
    public function __construct() { 
        parent::__construct();
        $this->load->model('user');
        $this->load->library('form_validation');
        $this->load->library('encryption');
        $this->load->library('PHPMailer_Lib');
        $this->load->library('main_lib'); // For OTP
         $this->load->library('session');
        $this->load->library('pdf');
         $this->load->helper(['main_helper', 'security']);
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        if ($this->input->method() === 'options') {
            $this->response([], REST_Controller::HTTP_OK);
        }
        
    }
	
	
	public function advocate_by_city_get($city=0)
     {
        $adv = $this->user->get_advocate_by_city($this->input->get('city'));
        if(!empty($adv)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($adv, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

     }
	
	

    public function Certificate_contactFrm_POST()
    {
        
        $name = $this->post('name');
        $city = $this->post('city');
        $email = $this->post('email');
        $mobile = $this->post('mobile');
        $address = $this->post('address');
        

        if(!empty($name) && !empty($email) && !empty($mobile) && !empty($city) && !empty($address))
        {


                 $userData = array(
                    'uname' => $name,
                    'city' => $city,
                    'email' => $email,
                    'mobile' => $mobile,
                    'address'=>$address           
                );

                 //print_r($userData);die();
                $insert = $this->user->certificate_Enquiry($userData);
                
                // Check if the user data is inserted
                if($insert){
                    // Set the response and exit
                    $this->response([
                        'status' => TRUE,
                        'message' => 'The user has been added successfully.',
                        'data' => $insert
                    ], REST_Controller::HTTP_OK);
                }else{
                    // Set the response and exit
                    $this->response("Some problems occurred, please try again.", REST_Controller::HTTP_BAD_REQUEST);
                }
            
        }else{
            // Set the response and exit
            $this->response("Provide Complete Details.", REST_Controller::HTTP_BAD_REQUEST);
        }

    }   
    public function Doc_cat_list_get($ct_id=0)
     {
        $cat_doc = $this->user->get_doc_category($this->input->get('ct_id'));
        if(!empty($cat_doc)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($cat_doc, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

     } 
    
    public function SaveEnquiry_POST()
    {
        
        $m_id = $this->post('m_id');
        $adv_name = $this->post('adv_name');
        $adv_city = $this->post('adv_city');
        $enquiry_for= $this->post('enquiry_for');
        $name = $this->post('name');
        $location = $this->post('location');
        $email = $this->post('email');
        $mobile = $this->post('mobile');
        

        if(!empty($name) && !empty($location) && !empty($email) && !empty($mobile) && !empty($m_id) && !empty($adv_name) && !empty($adv_city) && !empty($enquiry_for))
        {


                 $userData = array(
                    'name' => $name,
                    'location' => $location,
                    'email' => $email,
                    'mobile' => $mobile,
                    'categoryname'=>$adv_name,
                    'categoryid'=>$m_id,
                    'advocatecity'=>$adv_city,
                    'enquiry_for'=>$enquiry_for           
                );

                 //print_r($userData);die();
                $insert = $this->user->insert_Enquiry($userData);
                
                // Check if the user data is inserted
                if($insert){
                    // Set the response and exit
                    $this->response([
                        'status' => TRUE,
                        'message' => 'The user has been added successfully.',
                        'data' => $insert
                    ], REST_Controller::HTTP_OK);
                }else{
                    // Set the response and exit
                    $this->response("Some problems occurred, please try again.", REST_Controller::HTTP_BAD_REQUEST);
                }
            
        }else{
            // Set the response and exit
            $this->response("Provide Complete Details.", REST_Controller::HTTP_BAD_REQUEST);
        }

    }   

public function save_common_enquiry_post()
  {      
        $categoryname = $this->post('categoryname');
        $name = $this->post('name');
        $location = $this->post('location');
        $email = $this->post('email');
        $mobile = $this->post('mobile');
        

        if(!empty($name) && !empty($location) && !empty($email) && !empty($mobile) && !empty($categoryname))
        {


                 $userData = array(
                    'name' => $name,
                    'location' => $location,
                    'email' => $email,
                    'mobile' => $mobile,
                    'categoryname'=>$categoryname          
                );

                 //print_r($userData);die();
                $insert = $this->user->save_laws_enquiry($userData);
                
                // Check if the user data is inserted
                if($insert){
                    // Set the response and exit
                    $this->response([
                        'status' => TRUE,
                        'message' => 'The user has been added successfully.',
                        'data' => $insert
                    ], REST_Controller::HTTP_OK);
                }else{
                    // Set the response and exit
                    $this->response("Some problems occurred, please try again.", REST_Controller::HTTP_BAD_REQUEST);
                }
            
        }else{
            // Set the response and exit
            $this->response("Provide Complete Details.", REST_Controller::HTTP_BAD_REQUEST);
        }

    }   


    
    
public function searchcertificate_get($plot_no='',$khasra_no='',$name='',$colony_name='',$address='',$district=''){
       
       //echo $this->get('plot_no');
       //exit;
        $data = [];
        $post = $this->input->post();
         $push_condition=[];
        //$data['process_data'] =  $this->user->getdata('certificate_working');
        
           // $condition = array(
           //      'delete_status'=>1,
           // );
            $plot_no= $this->get('plot_no');
            $khasra_no=$this->get('khasra_no');
            $name=$this->get('name'); 
            $colony_name=$this->get('colony_name');    
            $address=$this->get('address');
            $district=$this->get('district');
         if(!empty($plot_no) || !empty($khasra_no) || !empty($name) || !empty($colony_name) || !empty($address) || !empty($district))
         {
            

           $condition = array(
            'plot_no' => $plot_no,
            'khasra_no' => $khasra_no,
            'name' => $name,
            'colony_name' =>$colony_name,
            'address' => $address,
            'district' => $district,
            );

           
            array_push($push_condition, $condition);
            $publicdata =  $this->user->certificatedatapulic($push_condition);
            $rera =  $this->user->certificatedatarera($push_condition);
            $courtcase =  $this->user->certificatedatacourtcase($push_condition);
            $tncp =  $this->user->certificatedatatncp($push_condition);
            $auction =  $this->user->certificatedataauction($push_condition);
         
           // if(!empty($post['word']) && $post['word'] == 'anyword'){
            //   $publicdata =  $this->Mainmodel->certificatedatapulic($condition);
            //   $rera =  $this->Mainmodel->certificatedatarera($condition);
            //   $courtcase =  $this->Mainmodel->certificatedatacourtcase($condition);
            //   $tncp =  $this->Mainmodel->certificatedatatncp($condition);
            //   $auction =  $this->Mainmodel->certificatedataauction($condition);
           // }else{
           //   $publicdata =  $this->Mainmodel->getdata('tbl_pnotice',$condition);
           //   $rera =  $this->Mainmodel->getdata('tbl_reranotice',$condition);
           //   $courtcase =  $this->Mainmodel->getdata('tbl_court',$condition);
           // }
           
           $total_count =
    count($publicdata) +
    count($rera) +
    count($courtcase) +
    count($auction) +
    count($tncp);
           
           $data =  array(
                'total_records' => $total_count,
                'publicdata'=>$publicdata,
                'rera'=>$rera,
                'courtcase'=>$courtcase,
                'auction'=>$auction,
                'tncp'=>$tncp,
                //'selected_plot'=>$selected_plot,
                //'selected_khasra'=>$selected_khasra
          );

         if(!empty($data))
         {
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($data, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

       
    
      
    }
    else{
            // Set the response and exit
            $this->response("Please Provide Details.", REST_Controller::HTTP_BAD_REQUEST);
        }
}
  
  
  
public function search_auction_notice_get($plot_no='',$khasraNo='',$wordtype='',$tehsil='',$town='', $name='',$state='',$city='',$bank_name='',$from_date='',$to_date='',$address='',$colony_name='')
     {
       
        $wordtype=$this->get('wordtype');
        $plot_no=$this->get('plot_no'); 
        $khasraNo=$this->get('khasraNo'); 
        $tehsil=$this->get('tehsil');
        $town=$this->get('town');
        $name=$this->get('name');
        $address=$this->get('address');
        $state=$this->get('state');
        $city=$this->get('city');
        $bank_name=$this->get('bank_name');
        $colony_name=$this->get('colony_name'); 
        $from_date=$this->get('from_date');
        $to_date=$this->get('to_date');
 
        
      if($wordtype=='anyword')
      { 
        

       if(!empty($plot_no) || !empty($khasraNo) || !empty($colony_name) || !empty($tehsil) || !empty($town) || !empty($bank_name) || !empty($name) || !empty($state) || !empty($city) || !empty($from_date) || !empty($to_date) || !empty($address))
       {
        $rera_notice = $this->user->get_auction_notice($plot_no,$khasraNo,$colony_name,$tehsil,$town,$name,$bank_name,$state,$city,$from_date,$to_date,$address);
        //$users = $this->user->getRows($con);                  
        if(!empty($rera_notice)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($rera_notice, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
   }

else{
            // Set the response and exit
            $this->response("Provide Provide Details.", REST_Controller::HTTP_BAD_REQUEST);
        }

     }
      
      if($wordtype=='exact')
      { 

       if(!empty($plot_no) || !empty($khasraNo) || !empty($colony_name) || !empty($tehsil) || !empty($town) || !empty($bank_name) || !empty($name) || !empty($state) || !empty($city) || !empty($from_date) || !empty($to_date) || !empty($address))
       {
        $rera_notice = $this->user->get_exact_auction_notice($plot_no,$khasraNo,$colony_name,$tehsil,$town,$name,$bank_name,$state,$city,$from_date,$to_date,$address);
        //$users = $this->user->getRows($con);                  
        if(!empty($rera_notice)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($rera_notice, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
}

else{
            // Set the response and exit
            $this->response("Provide Provide Details.", REST_Controller::HTTP_BAD_REQUEST);
        }

     } 


     } 


public function login_post() {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    log_message('debug', 'Login input: ' . print_r($data, true));

    $email = isset($data['email']) ? $data['email'] : null;
    $password = isset($data['password']) ? $data['password'] : null;
    log_message('debug', "Email: $email, Password: $password");

    $this->form_validation->set_data($data);
    $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
    $this->form_validation->set_rules('password', 'Password', 'required');

    if ($this->form_validation->run() === FALSE) {
        log_message('debug', 'Validation errors: ' . print_r($this->form_validation->error_array(), true));
        $this->response([
            'status' => FALSE,
            'error' => $this->form_validation->error_array()
        ], REST_Controller::HTTP_BAD_REQUEST);
        return;
    }

    $user = $this->user->getRows([
        'returnType' => 'single',
        'conditions' => [
            'email' => $email,
            'status' => 1
        ]
    ]);

    log_message('debug', 'User data: ' . print_r($user, true));

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $this->response([
                'status' => TRUE,
                'message' => 'User login successful.',
                'data' => [
                    'id' => $user['id'],
                    'name' => isset($user['name']) ? $user['name'] : null, // Use name instead of first_name and last_name
                    'email' => $user['email'],
                    'phone' => isset($user['phone']) ? $user['phone'] : null
                ]
            ], REST_Controller::HTTP_OK);
        } else {
            log_message('debug', 'Password verification failed');
            $this->response("Wrong email or password.", REST_Controller::HTTP_BAD_REQUEST);
        }
    } else {
        log_message('debug', 'User not found or inactive');
        $this->response("Wrong email or password.", REST_Controller::HTTP_BAD_REQUEST);
    }
}
    
    public function search_court_notice_get($respondant='',$khasraNo='',$wordtype='',$case_no='',$crn_no='',$court_name='',$colony_name='',$tehsil='',$town='',$petitioner='',$state='',$city='')
     {
       
        $respondant=$this->get('respondant');
        $khasraNo=$this->get('khasraNo');
        $wordtype=$this->get('wordtype');
        $case_no=$this->get('case_no');
        $crn_no=$this->get('crn_no');
        $court_name=$this->get('court_name');
        $colony_name=$this->get('colony_name');
        $tehsil=$this->get('tehsil');
        $town=$this->get('town');
        $petitioner=$this->get('petitioner');
        $state=$this->get('state');
        $city=$this->get('city');
 
        
      if($wordtype=='anyword')
      { 

       if(!empty($respondant) || !empty($khasraNo) || !empty($case_no) || !empty($crn_no) ||  !empty($colony_name) || !empty($tehsil) || !empty($town) || !empty($petitioner) || !empty($state) || !empty($city) || !empty($court_name))
       {
        $rera_notice = $this->user->get_court_notice($respondant,$khasraNo,$case_no,$crn_no,$court_name,$colony_name,$tehsil,$town,$petitioner,$state,$city);
        //$users = $this->user->getRows($con);                  
        if(!empty($rera_notice)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($rera_notice, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
   }

else{
            // Set the response and exit
            $this->response("Provide Provide Details.", REST_Controller::HTTP_BAD_REQUEST);
        }

     }
      
      if($wordtype=='exact')
      { 

       if(!empty($respondant) || !empty($khasraNo) || !empty($case_no) || !empty($crn_no) ||  !empty($colony_name) || !empty($tehsil) || !empty($town) || !empty($petitioner) || !empty($state) || !empty($city) || !empty($court_name))
       {
        $rera_notice = $this->user->get_exact_court_notice($respondant,$khasraNo,$case_no,$crn_no,$court_name,$colony_name,$tehsil,$town,$petitioner,$state,$city);
        //$users = $this->user->getRows($con);                  
        if(!empty($rera_notice)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($rera_notice, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
}

else{
            // Set the response and exit
            $this->response("Provide Provide Details.", REST_Controller::HTTP_BAD_REQUEST);
        }

     } 


     } 
    
    public function search_tncp_notice_get($plot_no='',$khasraNo='',$wordtype='',$colony_name='',$tehsil='',$town='', $project_name='',$state='',$city='',$project_address='')
     {
       
        $plot_no=$this->get('plot_no');
        $khasraNo=$this->get('khasraNo');
        $wordtype=$this->get('wordtype');
        $colony_name=$this->get('colony_name');
        $tehsil=$this->get('tehsil');
        $town=$this->get('town');
        $project_name=$this->get('project_name');
		$state=$this->get('state');
		$city=$this->get('city');
		$project_address=$this->get('project_address');

        
      if($wordtype=='anyword')
      { 
         

       if(!empty($plot_no) || !empty($khasraNo) || !empty($colony_name) || !empty($tehsil) || !empty($town) || !empty($project_name)|| !empty($state) || !empty($city) || !empty($project_address))
       {
        $tncp_notice = $this->user->get_tncp_notice($plot_no,$khasraNo,$colony_name,$tehsil,$town, $project_name,$state,$city,$project_address);
        //$users = $this->user->getRows($con);                  
        if(!empty($tncp_notice)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($tncp_notice, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
   }

else{
            // Set the response and exit
            $this->response("Provide Provide Details.", REST_Controller::HTTP_BAD_REQUEST);
        }

     }
      
      if($wordtype=='exact')
      { 

       if(!empty($plot_no) || !empty($khasraNo) || !empty($colony_name) || !empty($tehsil) || !empty($town) || !empty($project_name)|| !empty($state) || !empty($city) || !empty($project_address))
       {
        $tncp_notice = $this->user->get_exact_tncp_notice($plot_no,$khasraNo,$colony_name,$tehsil,$town,$project_name,$state,$city,$project_address);
        //$users = $this->user->getRows($con);                  
        if(!empty($tncp_notice)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($tncp_notice, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
}

else{
            // Set the response and exit
            $this->response("Provide Provide Details.", REST_Controller::HTTP_BAD_REQUEST);
        }

     } 


     } 


public function registration_post()
{
    // Get post data
    $name = strip_tags($this->post('name'));
    $email = strip_tags($this->post('email'));
    $password = $this->post('password');
    $phone = strip_tags($this->post('phone'));
    $city_id = strip_tags($this->post('city_id'));
    $state_id = strip_tags($this->post('state_id'));

    // Validate input
    if (empty($name) || empty($email) || empty($password) || empty($phone) || empty($city_id) || empty($state_id)) {
        $response = [
            'status' => false,
            'message' => 'Provide complete user info to add.',
            'data' => null
        ];
        return $this->response($response, REST_Controller::HTTP_OK);
    }

    // Check if email already exists
    $emailCon['returnType'] = 'count';
    $emailCon['conditions'] = ['email' => $email];
    $emailCount = $this->user->getRows($emailCon);

    // Check if phone already exists
    $phoneCon['returnType'] = 'count';
    $phoneCon['conditions'] = ['phone' => $phone];
    $phoneCount = $this->user->getRows($phoneCon);

    if ($emailCount > 0) {
        $response = [
            'status' => false,
            'message' => 'The given email already exists.',
            'data' => null
        ];
        return $this->response($response, REST_Controller::HTTP_OK);
    }

    if ($phoneCount > 0) {
        $response = [
            'status' => false,
            'message' => 'The given phone number already exists.',
            'data' => null
        ];
        return $this->response($response, REST_Controller::HTTP_OK);
    }

    // Prepare user data
    $userData = [
        'name'       => $name,
        'email'      => $email,
        'password'   => password_hash($password, PASSWORD_DEFAULT),
        'phone'      => $phone,
        'city_id'    => $city_id,
        'state_id'   => $state_id,
        'created_at' => date("Y-m-d H:i:s")
    ];

    // Insert into database
    $insert = $this->user->insert($userData);

    if ($insert) {
        $response = [
            'status' => true,
            'message' => 'The user has been added successfully.',
            'data' => [
                'user_id'  => $insert,
                'name'     => $name,
                'email'    => $email,
                'phone'    => $phone,
                'city_id'  => $city_id,
                'state_id' => $state_id
            ]
        ];
    } else {
        $response = [
            'status' => false,
            'message' => 'Some problems occurred, please try again.',
            'data' => null
        ];
    }

    return $this->response($response, REST_Controller::HTTP_OK);
}


    public function Save_ContactUs_post()
    {
        $name = strip_tags($this->post('name'));
        $location = strip_tags($this->post('location'));
        $email = strip_tags($this->post('email'));
        $phone = strip_tags($this->post('phone'));
        $subject = strip_tags($this->post('subject'));
        $message = strip_tags($this->post('message'));

        if(!empty($name) && !empty($location) && !empty($email) && !empty($phone) && !empty($subject) && !empty($message))
        {


                 $userData = array(
                    'name' => $name,
                    'location' => $location,
                    'email' => $email,
                    'phone' => $phone,
                    'subject'=>$subject,
                    'message'=>$message
                );
                $insert = $this->user->insert_ContactUs($userData);
                
                // Check if the user data is inserted
                if($insert){
                    // Set the response and exit
                    $this->response([
                        'status' => TRUE,
                        'message' => 'The user has been added successfully.',
                        'data' => $insert
                    ], REST_Controller::HTTP_OK);
                }else{
                    // Set the response and exit
                    $this->response("Some problems occurred, please try again.", REST_Controller::HTTP_BAD_REQUEST);
                }
            
        }else{
            // Set the response and exit
            $this->response("Provide Complete Details.", REST_Controller::HTTP_BAD_REQUEST);
        }

    }
    
    public function user_get($id = 0) {
        // Returns all the users data if the id not specified,
        // Otherwise, a single user will be returned.
        $con = $id?array('id' => $id):'';
        $user = $this->user->getRows($con);
        
        // Check if the user data exists
        if(!empty($user)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($user, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No user was found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
    }
    
     public function Enquiry_get()
     {
        $list = $this->user->get_enquiry();
        if(!empty($list)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($list, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No user was found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

     }
   
   public function State_list_get()
{
    $list = $this->user->get_state_list();
    if (!empty($list)) {
        // OK (200) response with status true
        $this->response([
            'status' => TRUE,
            'data' => $list
        ], REST_Controller::HTTP_OK);
    } else {
        // NOT_FOUND (404) response
        $this->response([
            'status' => FALSE,
            'message' => 'No Record found.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }
}

public function City_list_get($sid = 0)
{
    $city_list = $this->user->get_city_list($this->input->get('sid'));
    if (!empty($city_list)) {
        // OK (200) response with status true
        $this->response([
            'status' => TRUE,
            'data' => $city_list
        ], REST_Controller::HTTP_OK);
    } else {
        // NOT_FOUND (404) response
        $this->response([
            'status' => FALSE,
            'message' => 'No Record found.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }
}


    public function news_paper_list_get()
{
    $news_id   = $this->get('news_id');
    $name      = $this->get('name');
    $nt_status = $this->get('nt_status');
    $wordtype  = $this->get('wordtype');

    // Validate wordtype
    if ($wordtype !== 'anyword' && $wordtype !== 'exact') {
        $wordtype = 'exact'; // Default to exact
    }

    // If no params are passed, fetch all
    if (empty($news_id) && empty($name) && empty($nt_status)) {
        $news_paper = $this->user->get_news_paper(null, null, null, $wordtype);
    } else {
        $news_paper = $this->user->get_news_paper($news_id, $name, $nt_status, $wordtype);
    }

    if (!empty($news_paper)) {
        $this->response($news_paper, REST_Controller::HTTP_OK);
    } else {
        $this->response([
            'status'  => FALSE,
            'message' => 'No Record found.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }
}


public function public_notice_list_get()
{
    log_message('debug', '📥 public_notice_list_get called with params: ' . print_r($this->get(), true));

    // Optional user_id (may not be provided)
    $user_id = $this->get('user_id', TRUE);

    // Search parameters
    $plot_no      = $this->get('plot_no', TRUE);
    $khasra_no    = $this->get('khasra_no', TRUE);
    $colony_name  = $this->get('colony_name', TRUE);
    $tehsil       = $this->get('tehsil', TRUE);
    $town         = $this->get('town', TRUE);
    $wordtype     = $this->get('wordtype', TRUE);
    $state_id     = $this->get('state_id', TRUE);
    $city_id      = $this->get('city_id', TRUE);
    $news_id      = $this->get('news_id', TRUE);
    $nt_id        = $this->get('nt_id', TRUE);
    $address      = $this->get('address', TRUE);
    $name         = $this->get('name', TRUE);
    $from_date    = $this->get('from_date', TRUE);
    $to_date      = $this->get('to_date', TRUE);
    $purpose      = $this->get('purpose', TRUE);
    $page         = $this->get('page', TRUE) ? (int)$this->get('page', TRUE) : 1;
    $per_page     = $this->get('per_page', TRUE) ? (int)$this->get('per_page', TRUE) : 5;
    $search_tag  = $this->get('search_tag', TRUE);

    // Helper for consistent error output
    $send_error = function($message, $status_code = 400) {
        $this->output
            ->set_content_type('application/json')
            ->set_status_header($status_code)
            ->set_output(json_encode(['status' => FALSE, 'message' => $message]))
            ->_display();
        exit;
    };

    // Validate params
    if ($page < 1) $send_error('Invalid page number.');
    if ($per_page < 1) $send_error('Invalid per_page value.');
    if (empty($wordtype)) $wordtype = 'anyword';
    if (!in_array($wordtype, ['anyword', 'exact'])) $send_error('Invalid wordtype parameter.');

    $search_params = array_filter([
        'plot_no' => $plot_no,
        'khasra_no' => $khasra_no,
        'news_id' => $news_id,
        'colony_name' => $colony_name,
        'tehsil' => $tehsil,
        'town' => $town,
        'state_id' => $state_id,
        'city_id' => $city_id,
        'nt_id' => $nt_id,
        'address' => $address,
        'name' => $name,
        'from_date' => $from_date,
        'to_date' => $to_date,
        'purpose' => $purpose
    ]);

    if (empty($search_params)) $send_error('Provide at least one parameter to search.');

    try {
        $offset = ($page - 1) * $per_page;

        // 🔍 Fetch notices based on wordtype
        $result = ($wordtype === 'anyword')
            ? $this->user->get_public_notice(
                $plot_no, $khasra_no, $news_id, $colony_name, $tehsil, $town,
                $state_id, $city_id, $nt_id, $address, $name, $from_date, $to_date,
                $purpose, $per_page, $offset, $search_tag
              )
            : $this->user->get_exact_public_notice(
                $plot_no, $khasra_no, $news_id, $colony_name, $tehsil, $town,
                $state_id, $city_id, $nt_id, $address, $name, $from_date, $to_date,
                $purpose, $per_page, $offset,$search_tag
              );

        $public_notice  = $result['data'];
        $total_records  = $result['total'];

        log_message('debug', '✅ Fetched ' . count($public_notice) . ' public notices for wordtype: ' . $wordtype);

        // --- 🔒 Lock/Unlock and Report Generation Status ---
        foreach ($public_notice as &$notice) {
            $notice['is_unlocked'] = false;
            $notice['has_generated_report'] = false;
           

            // Only run checks if user_id is provided
            if (!empty($user_id)) {
                // Check payment (unlock)
                $payment = $this->Mainmodel->gettablerow('tbl_service_payment', [
                    'user_id' => $user_id,
                    'category_id' => 9,
                    's_id' => $notice['pn_id'],
                    'payment_status' => 1,
                    'status' => 1
                ]);

                // Check if report was generated
                $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_publicnotice', [
                    'user_id' => $user_id,
                    'publicnotice_id' => $notice['pn_id'],
                    'payment_status' => 1,
                    'status' => 1
                ]);

                if ($payment || $paid_data) {
                    $notice['is_unlocked'] = true;
                    $notice['has_generated_report'] = (!empty($paid_data) && $paid_data->generated_report === 'yes');
                }
            }
        }

        // Pagination
        $total_pages = ceil($total_records / $per_page);

        // ✅ Send Response
        $this->output
            ->set_content_type('application/json')
            ->set_status_header(200)
            ->set_output(json_encode([
                'status' => TRUE,
                'data' => $public_notice,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $total_pages,
                    'total_records' => $total_records,
                    'per_page' => $per_page
                ]
            ]));

    } catch (Exception $e) {
        log_message('error', '❌ Error in public_notice_list_get: ' . $e->getMessage());
        $send_error('Internal server error.', 500);
    }
}



     public function public_notice_list1_get($plot_no='',$khasraNo='',$wordtype='',$news_id='',$colony_name='',$tehsil='',$town='',$state='',$city='',$nt_id='',$address='',$name='')
     {
       $condition=[];

       $conditions=array(
        $plot_no=base64_encode($this->get('plot_no')),
        $khasraNo=base64_encode($this->get('khasraNo')),
        $colony_name=base64_encode($this->get('colony_name')),
        $tehsil=base64_encode($this->get('tehsil')),
        $town=base64_encode($this->get('town')),
        $wordtype=$this->get('wordtype'),
        $state=$this->get('state'),
        $city=$this->get('city'),
        $news_id=$this->get('news_id'),
        $nt_id=$this->get('nt_id'),
        $address=base64_encode($this->get('address')),
        $name=base64_encode($this->get('name')),
        );

        array_push($condition,$conditions);
      if($wordtype=='anyword')
      { 
        

       if(!empty($condition))
       {

        $public_notice = $this->user->get_public_notice($condition);
        
        //$users = $this->user->getRows($con);                  
        if(!empty($public_notice)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($public_notice, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
}

else{
            // Set the response and exit
            $this->response("Provide complete user info to add.", REST_Controller::HTTP_BAD_REQUEST);
        }

     }
      
      if($wordtype=='exact')
      { 


       if(!empty($plot_no) || !empty($khasraNo) || !empty($news_id) || !empty($colony_name) || !empty($tehsil) || !empty($town) || !empty($state) || !empty($city) || !empty($nt_id) || !empty($address) || !empty($name ))
       {
        $public_notice = $this->user->get_exact_public_notice($plot_no,$khasraNo,$news_id,$colony_name,$tehsil,$town,$state,$city,$nt_id,$address,$name);
        //$users = $this->user->getRows($con);                  
        if(!empty($public_notice)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($public_notice, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
}

else{
            // Set the response and exit
            $this->response("Provide complete user info to add.", REST_Controller::HTTP_BAD_REQUEST);
        }

     } 



     } 


     public function search_rera_notice_get($plot_no='',$khasraNo='',$wordtype='',$rera_regno='',$colony_name='',$tehsil='',$town='',$project_name='',$state='',$city='',$address='')
     {
       
        $plot_no=$this->get('plot_no');
        $khasraNo=$this->get('khasraNo');
        $wordtype=$this->get('wordtype');
        $rera_regno=$this->get('rera_regno');
        $colony_name=$this->get('colony_name');
        $tehsil=$this->get('tehsil');
        $town=$this->get('town');
        $project_name=$this->get('project_name');
		$state=$this->get('state');
        $city=$this->get('city');
		$address=$this->get('address');
		

        
      if($wordtype=='anyword')
      { 

       if(!empty($plot_no) || !empty($khasraNo) || !empty($rera_regno) || !empty($colony_name) || !empty($tehsil) || !empty($town) || !empty($project_name) || !empty($state) || !empty($city) || !empty($address))
       {
          
        $rera_notice = $this->user->get_rera_notice($plot_no,$khasraNo,$rera_regno,$colony_name,$tehsil,$town,$project_name,$state,$city,$address);
        
        //print_r($rera_notice);
        //die();
        //$users = $this->user->getRows($con);                  
        if(!empty($rera_notice)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($rera_notice, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
   }

    else{
            // Set the response and exit
            $this->response("Provide Provide Details.", REST_Controller::HTTP_BAD_REQUEST);
        }

     }
      
      if($wordtype=='exact')
      { 

       if(!empty($plot_no) || !empty($khasraNo) || !empty($rera_regno) || !empty($colony_name) || !empty($tehsil) || !empty($town) || !empty($project_name) || !empty($state) || !empty($city) || !empty($address))
       {
    $rera_notice = $this->user->get_exact_rera_notice($plot_no,$khasraNo,$rera_regno,$colony_name,$tehsil,$town,$project_name,$state,$city,$address);
        //$users = $this->user->getRows($con);                  
        if(!empty($rera_notice)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($rera_notice, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }
}

else{
            // Set the response and exit
            $this->response("Provide Provide Details.", REST_Controller::HTTP_BAD_REQUEST);
        }

     } 


     } 


     public function legal_services_get()
     {
        $legal_services = $this->user->get_legal_services();
        if(!empty($legal_services)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($legal_services, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

     }
     
     public function advocate_list_get()
     { 
        $advocate = $this->user->get_advocate();
        if(!empty($advocate)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($advocate, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

     }
 
     public function legal_services_cat_get($sid='')
     {  
       
        $legal_services_cat = $this->user->get_legal_services_cat($this->input->get('sid'));
        
        if(!empty($legal_services_cat)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($legal_services_cat, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record Found',
            ], REST_Controller::HTTP_NOT_FOUND);
        }

     } 

     public function public_tncp_list_get()
     {
        $tncp_notice = $this->user->get_tncp_notices();
        if(!empty($tncp_notice)){
            // Set the response and exit
            //OK (200) being the HTTP response code
            $this->response($tncp_notice, REST_Controller::HTTP_OK);
        }else{
            // Set the response and exit
            //NOT_FOUND (404) being the HTTP response code
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

     }  

     

    public function user_put() {
        $id = $this->put('id');
        
        // Get the post data
        $first_name = strip_tags($this->put('first_name'));
        $last_name = strip_tags($this->put('last_name'));
        $email = strip_tags($this->put('email'));
        $password = $this->put('password');
        $phone = strip_tags($this->put('phone'));
        
        // Validate the post data
        if(!empty($id) && (!empty($first_name) || !empty($last_name) || !empty($email) || !empty($password) || !empty($phone))){
            // Update user's account data
            $userData = array();
            if(!empty($first_name)){
                $userData['first_name'] = $first_name;
            }
            if(!empty($last_name)){
                $userData['last_name'] = $last_name;
            }
            if(!empty($email)){
                $userData['email'] = $email;
            }
            if(!empty($password)){
                $userData['password'] = md5($password);
            }
            if(!empty($phone)){
                $userData['phone'] = $phone;
            }
            $update = $this->user->update($userData, $id);
            
            // Check if the user data is updated
            if($update){
                // Set the response and exit
                $this->response([
                    'status' => TRUE,
                    'message' => 'The user info has been updated successfully.'
                ], REST_Controller::HTTP_OK);
            }else{
                // Set the response and exit
                $this->response("Some problems occurred, please try again.", REST_Controller::HTTP_BAD_REQUEST);
            }
        }else{
            // Set the response and exit
            $this->response("Provide at least one user info to update.", REST_Controller::HTTP_BAD_REQUEST);
        }
    }

    public function property_news_list_get($title='',$news_id='',$city='',$wordtype='')
    {
        $title = $this->get('title');
        $news_id = $this->get('news_id');
        $city = $this->get('city');
        $wordtype = $this->get('wordtype');

        if ($wordtype == 'anyword') {
            if (!empty($title) || !empty($news_id) || !empty($city)) {
                $property_news = $this->user->get_property_news($title, $news_id, $city);
                if (!empty($property_news)) {
                    $this->response($property_news, REST_Controller::HTTP_OK);
                } else {
                    $this->response([
                        'status' => FALSE,
                        'message' => 'No Record found.'
                    ], REST_Controller::HTTP_NOT_FOUND);
                }
            } else {
                $this->response("Provide at least one parameter to search.", REST_Controller::HTTP_BAD_REQUEST);
            }
        }

        if ($wordtype == 'exact') {
            if (!empty($title) || !empty($news_id) || !empty($city)) {
                $property_news = $this->user->get_exact_property_news($title, $news_id, $city);
                if (!empty($property_news)) {
                    $this->response($property_news, REST_Controller::HTTP_OK);
                } else {
                    $this->response([
                        'status' => FALSE,
                        'message' => 'No Record found.'
                    ], REST_Controller::HTTP_NOT_FOUND);
                }
            } else {
                $this->response("Provide at least one parameter to search.", REST_Controller::HTTP_BAD_REQUEST);
            }
        }

        // If wordtype is invalid or missing
        $this->response([
            'status' => FALSE,
            'message' => 'Invalid or missing wordtype parameter.'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }
 public function legal_service_cat_list_get($sid='',$title='',$wordtype='')
    {
        $sid = $this->get('sid');
        $title = $this->get('title');
        $wordtype = $this->get('wordtype');

        if ($wordtype == 'anyword') {
            if (!empty($sid) || !empty($title)) {
                $legal_service_cats = $this->user->get_legal_service_cat($sid, $title);
                if (!empty($legal_service_cats)) {
                    $this->response($legal_service_cats, REST_Controller::HTTP_OK);
                } else {
                    $this->response([
                        'status' => FALSE,
                        'message' => 'No Record found.'
                    ], REST_Controller::HTTP_NOT_FOUND);
                }
            } else {
                $this->response("Provide at least one parameter to search.", REST_Controller::HTTP_BAD_REQUEST);
            }
        }

        if ($wordtype == 'exact') {
            if (!empty($sid) || !empty($title)) {
                $legal_service_cats = $this->user->get_exact_legal_service_cat($sid, $title);
                if (!empty($legal_service_cats)) {
                    $this->response($legal_service_cats, REST_Controller::HTTP_OK);
                } else {
                    $this->response([
                        'status' => FALSE,
                        'message' => 'No Record found.'
                    ], REST_Controller::HTTP_NOT_FOUND);
                }
            } else {
                $this->response("Provide at least one parameter to search.", REST_Controller::HTTP_BAD_REQUEST);
            }
        }

        // If wordtype is invalid or missing
        $this->response([
            'status' => FALSE,
            'message' => 'Invalid or missing wordtype parameter.'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }

//***************************** */ USERS PROFILE DATA ************************************

    public function user_list_get($city_id='', $name='', $email='', $wordtype='', $id='', $status='')
{
    // Get parameters from query string
    $city_id = $this->get('city_id') ?? $city_id;
    $name = $this->get('name') ?? $name;
    $email = $this->get('email') ?? $email;
    $wordtype = $this->get('wordtype') ?? $wordtype;
    $id = $this->get('id') ?? $id;
    $status = $this->get('status') ?? $status;

    // Log parameters for debugging
    log_message('debug', 'User List Parameters: city_id=' . ($city_id ?? 'not set') . 
                ', name=' . ($name ?? 'not set') . 
                ', email=' . ($email ?? 'not set') . 
                ', wordtype=' . ($wordtype ?? 'not set') . 
                ', id=' . ($id ?? 'not set') . 
                ', status=' . ($status ?? 'not set'));

    if ($wordtype == 'anyword') {
        if (!empty($id) || !empty($city_id) || !empty($name) || !empty($email) || !empty($status)) {
            $users = $this->user->get_user($city_id, $name, $email, $id, $status);
            if (!empty($users)) {
                $this->response([
                    'status' => TRUE,
                    // 'message' => 'No Record found.',
                    'data' => $users
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => FALSE,
                    'message' => 'No Record found.'
                ], REST_Controller::HTTP_NOT_FOUND);
            }
        } else {
            $this->response([
                'status' => FALSE,
                'message' => 'Provide at least one parameter to search.'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }

    if ($wordtype == 'exact') {
        if (!empty($city_id) || !empty($name) || !empty($email) || !empty($status)) {
            $users = $this->user->get_exact_user($city_id, $name, $email, $status);
            if (!empty($users)) {
                $this->response($users, REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => FALSE,
                    'message' => 'No Record found.'
                ], REST_Controller::HTTP_NOT_FOUND);
            }
        } else {
            $this->response([
                'status' => FALSE,
                'message' => 'Provide at least one parameter to search.'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }

    // If wordtype is invalid or missing
    $this->response([
        'status' => FALSE,
        'message' => 'Invalid or missing wordtype parameter.'
    ], REST_Controller::HTTP_BAD_REQUEST);
}

//***************************** */ SUBSCRIPTION DATA ************************************

 public function subscription_list_get($user_id = '', $plan_id = '', $status = '', $wordtype = '')
{
    $user_id = $this->get('user_id');
    $plan_id = $this->get('plan_id');
    $status = $this->get('status');
    $wordtype = $this->get('wordtype');

    if ($wordtype == 'anyword') {
        if (!empty($user_id) || !empty($plan_id) || !empty($status)) {
            $subscriptions = $this->user->get_subscription($user_id, $plan_id, $status);
            if (!empty($subscriptions)) {
                $this->response([
                    'status' => TRUE,
                    'data' => $subscriptions
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => FALSE,
                    'message' => 'No Record found.'
                ], REST_Controller::HTTP_NOT_FOUND);
            }
        } else {
            $this->response([
                'status' => FALSE,
                'message' => 'Provide at least one parameter to search.'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }

    if ($wordtype == 'exact') {
        if (!empty($user_id) || !empty($plan_id) || !empty($status)) {
            $subscriptions = $this->user->get_exact_subscription($user_id, $plan_id, $status);
            if (!empty($subscriptions)) {
                $this->response([
                    'status' => TRUE,
                    'data' => $subscriptions
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => FALSE,
                    'message' => 'No Record found.'
                ], REST_Controller::HTTP_NOT_FOUND);
            }
        } else {
            $this->response([
                'status' => FALSE,
                'message' => 'Provide at least one parameter to search.'
            ], REST_Controller::HTTP_BAD_REQUEST);
        }
    }

    // If wordtype is invalid or missing
    $this->response([
        'status' => FALSE,
        'message' => 'Invalid or missing wordtype parameter.'
    ], REST_Controller::HTTP_BAD_REQUEST);
}


//***************************** */ PROPERTY CERTIFICATE DATA ************************************


public function certificate_list_get($user_id='',$certificate_no='',$wordtype='')
    {


        $user_id = $this->get('user_id');
        $certificate_no = $this->get('certificate_no');
        // $certificate_status = $this->get('certificate_status');
        $wordtype = $this->get('wordtype');

        log_message('debug', 'Certificate List Params: user_id=' . $user_id . ', certificate_no=' . $certificate_no . ', wordtype=' . $wordtype . ', certificate_status=' . $certificate_status);


        if ($wordtype == 'anyword') {
            if (!empty($user_id) || !empty($certificate_no) || !empty($certificate_status)) {
                $certificates = $this->user->get_certificate($user_id, $certificate_no);
                if (!empty($certificates)) {
                    $this->response(
                        [
                        'status' => TRUE,
                        // 'message' => 'No Record found.'
                        'data' => $certificates
                    ], REST_Controller::HTTP_OK);
                } else {
                    $this->response([
                        'status' => FALSE,
                        'message' => 'No Record found.'
                    ], REST_Controller::HTTP_NOT_FOUND);
                }
            } else {
                $this->response("Provide at least one parameter to search.", REST_Controller::HTTP_BAD_REQUEST);
            }
        }

        if ($wordtype == 'exact') {
            if (!empty($user_id) || !empty($certificate_no) || !empty($certificate_status)) {
                $certificates = $this->user->get_exact_certificate($user_id, $certificate_no);
                if (!empty($certificates)) {
                    $this->response($certificates, REST_Controller::HTTP_OK);
                } else {
                    $this->response([
                        'status' => FALSE,
                        'message' => 'No Record found.'
                    ], REST_Controller::HTTP_NOT_FOUND);
                }
            } else {
                $this->response("Provide at least one parameter to search.", REST_Controller::HTTP_BAD_REQUEST);
            }
        }

        // If wordtype is invalid or missing
        $this->response([
            'status' => FALSE,
            'message' => 'Invalid or missing wordtype parameter.'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }
//***************************** */ INDIVIDUAL CERTIFICATE DATA ************************************

     public function user_certificate_list_get($user_id='',$certificate_type='',$certificate_name='',$wordtype='')
    {
        $user_id = $this->get('user_id');
        $certificate_type = $this->get('certificate_type');
        $certificate_name = $this->get('certificate_name');
        $wordtype = $this->get('wordtype');

        if ($wordtype == 'anyword') {
            if (!empty($user_id) || !empty($certificate_type) || !empty($certificate_name)) {
                $certificates = $this->user->get_user_certificate($user_id, $certificate_type, $certificate_name);
                if (!empty($certificates)) {
                    $this->response([
                        'status' => TRUE,
                        // 'message' => 'No Record found.',
                        'data' => $certificates
                    ], REST_Controller::HTTP_OK);
                } else {
                    $this->response([
                        'status' => FALSE,
                        'message' => 'No Record found.'
                    ], REST_Controller::HTTP_NOT_FOUND);
                }
            } else {
                $this->response("Provide at least one parameter to search.", REST_Controller::HTTP_BAD_REQUEST);
            }
        }

        if ($wordtype == 'exact') {
            if (!empty($user_id) || !empty($certificate_type) || !empty($certificate_name)) {
                $certificates = $this->user->get_exact_user_certificate($user_id, $certificate_type, $certificate_name);
                if (!empty($certificates)) {
                    $this->response($certificates, REST_Controller::HTTP_OK);
                } else {
                    $this->response([
                        'status' => FALSE,
                        'message' => 'No Record found.'
                    ], REST_Controller::HTTP_NOT_FOUND);
                }
            } else {
                $this->response("Provide at least one parameter to search.", REST_Controller::HTTP_BAD_REQUEST);
            }
        }

        // If wordtype is invalid or missing
        $this->response([
            'status' => FALSE,
            'message' => 'Invalid or missing wordtype parameter.'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }

public function rera_list_get() {
    log_message('debug', 'rera_list_get called with params: ' . print_r($this->get(), true));

    // Get parameters
    $user_id   = $this->get('user_id', TRUE);
    $name      = $this->get('name', TRUE);
    $plot_no   = $this->get('plot_no', TRUE);
    $khasra_no = $this->get('khasra_no', TRUE);
    $colony_name = $this->get('colony_name', TRUE);
    $town      = $this->get('town', TRUE);
    $tehsil    = $this->get('tehsil', TRUE);
    $rera_regno = $this->get('rera_regno', TRUE);
    $state_id  = $this->get('state_id', TRUE);
    $city_id   = $this->get('city_id', TRUE);
    $address   = $this->get('address', TRUE);
    $wordtype  = $this->get('wordtype', TRUE);
    $search_tag  = $this->get('search_tag', TRUE);
    $page      = $this->get('page', TRUE) ? (int)$this->get('page', TRUE) : 1;
    $per_page  = $this->get('per_page', TRUE) ? (int)$this->get('per_page', TRUE) : 10;

    // Validation
    if ($page < 1) {
        return $this->response([
            'status' => FALSE,
            'message' => 'Invalid page number. Page must be 1 or greater.'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }

    if ($per_page < 1) {
        return $this->response([
            'status' => FALSE,
            'message' => 'Invalid per_page value. It must be 1 or greater.'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }

    if (empty($wordtype)) $wordtype = 'anyword';
    if (!in_array($wordtype, ['anyword', 'exact'])) {
        return $this->response([
            'status' => FALSE,
            'message' => 'Invalid wordtype parameter. Use "anyword" or "exact".'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }

    $search_params = array_filter([
        'name' => $name,
        'plot_no' => $plot_no,
        'khasra_no' => $khasra_no,
        'colony_name' => $colony_name,
        'town' => $town,
        'tehsil' => $tehsil,
        'rera_regno' => $rera_regno,
        'state_id' => $state_id,
        'city_id' => $city_id,
        'address' => $address,
        'search_tag'  => $search_tag  
    ]);

    if (empty($search_params)) {
        return $this->response([
            'status' => FALSE,
            'message' => 'Provide at least one parameter to search.'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }

    try {
        $offset = ($page - 1) * $per_page;

        // Fetch RERA records
        $result = ($wordtype === 'anyword')
            ? $this->user->get_rera($name, $plot_no, $khasra_no, $colony_name, $town, $tehsil,
                $rera_regno, $state_id, $city_id, $address, $per_page, $offset, $search_tag  )
            : $this->user->get_exact_rera($name, $plot_no, $khasra_no, $colony_name, $town, $tehsil,
                $rera_regno, $state_id, $city_id, $address, $per_page, $offset, $search_tag  );

        $projects = $result['data'] ?? [];
        $total_records = $result['total'] ?? 0;

        if (!empty($projects)) {

            foreach ($projects as &$project) {
                // Format plot_no for better readability
                $plots_array = explode(',', $project['plot_no']);
                $lines = [];
                $plotsPerLine = 10;
                $maxLines = 3;

                for ($i = 0; $i < $maxLines; $i++) {
                    $start = $i * $plotsPerLine;
                    if (isset($plots_array[$start])) {
                        $line = array_slice($plots_array, $start, $plotsPerLine);
                        $lines[] = implode(',', $line);
                    }
                }

                if (count($plots_array) > $plotsPerLine * $maxLines) {
                    $lines[$maxLines - 1] .= '...';
                }
                $project['plot_no_short'] = implode("\n", $lines);

                // 🔒 Default Lock/Report Values
                $project['is_unlocked'] = false;
                $project['has_generated_report'] = false;

                // ✅ Check unlock/report if user_id provided
                if (!empty($user_id)) {
                    $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data', [
                        'user_id' => $user_id,
                        'rera_id' => $project['id'],
                        'payment_status' => 1,
                        'status' => 1
                    ]);

                    if (!empty($paid_data)) {
                        $project['is_unlocked'] = true;
                        $project['has_generated_report'] = ($paid_data->generated_report === 'yes');
                    }
                }
            }

            $total_pages = ceil($total_records / $per_page);

            // ✅ Final API response
            return $this->response([
                'status' => TRUE,
                'data' => $projects,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $total_pages,
                    'total_records' => $total_records,
                    'per_page' => $per_page
                ]
            ], REST_Controller::HTTP_OK);

        } else {
            return $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

    } catch (Exception $e) {
        log_message('error', 'Error in rera_list_get: ' . $e->getMessage());
        return $this->response([
            'status' => FALSE,
            'message' => 'Internal server error.'
        ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
    }
}



    
public function courtcase_list_get()
{
    log_message('debug', 'courtcase_list_get called with params: ' . print_r($this->get(), true));

    // Get parameters
    $user_id = $this->get('user_id', TRUE); // ✅ optional user_id for app
    $khasra_no = $this->get('khasra_no', TRUE);
    $petitioner = $this->get('petitioner', TRUE);
    $respondant = $this->get('respondant', TRUE);
    $property_address = $this->get('property_address', TRUE);
    $case_no = $this->get('case_no', TRUE);
    $crn_no = $this->get('crn_no', TRUE);
    $court_name = $this->get('court_name', TRUE);
    $town = $this->get('town', TRUE);
    $tehsil = $this->get('tehsil', TRUE);
    $state_id = $this->get('state_id', TRUE);
    $city_id = $this->get('city_id', TRUE);
    $wordtype = $this->get('wordtype', TRUE);
    $page = $this->get('page', TRUE) ? (int)$this->get('page', TRUE) : 1;
    $per_page = $this->get('per_page', TRUE) ? (int)$this->get('per_page', TRUE) : 5;
    $search_tag = $this->get('search_tag', TRUE); 

    // Validation
    if ($page < 1) {
        return $this->response(['status' => FALSE, 'message' => 'Invalid page number.'], REST_Controller::HTTP_BAD_REQUEST);
    }
    if ($per_page < 1) {
        return $this->response(['status' => FALSE, 'message' => 'Invalid per_page value.'], REST_Controller::HTTP_BAD_REQUEST);
    }

    if (empty($wordtype)) $wordtype = 'anyword';
    if (!in_array($wordtype, ['anyword', 'exact'])) {
        return $this->response(['status' => FALSE, 'message' => 'Invalid wordtype parameter. Use "anyword" or "exact".'], REST_Controller::HTTP_BAD_REQUEST);
    }

    // Require at least one parameter
    $search_params = array_filter([
        'khasra_no' => $khasra_no,
        'petitioner' => $petitioner,
        'respondant' => $respondant,
        'property_address' => $property_address,
        'case_no' => $case_no,
        'crn_no' => $crn_no,
        'court_name' => $court_name,
        'town' => $town,
        'tehsil' => $tehsil,
        'state_id' => $state_id,
        'city_id' => $city_id
    ]);
    if (empty($search_params)) {
        return $this->response(['status' => FALSE, 'message' => 'Provide at least one parameter to search.'], REST_Controller::HTTP_BAD_REQUEST);
    }

    try {
        $offset = ($page - 1) * $per_page;

        // Fetch records
        if ($wordtype === 'anyword') {
            $result = $this->user->get_courtcase(
                $khasra_no, $petitioner, $respondant, $property_address,
                $case_no, $crn_no, $court_name, $town, $tehsil,
                $state_id, $city_id, $per_page, $offset, $search_tag
            );
        } else {
            $result = $this->user->get_exact_courtcase(
                $khasra_no, $petitioner, $respondant, $property_address,
                $case_no, $crn_no, $court_name, $town, $tehsil,
                $state_id, $city_id, $per_page, $offset, $search_tag
            );
        }

        $court_cases = $result['data'] ?? [];
        $total_records = $result['total'] ?? 0;

        if (!empty($court_cases)) {
            // ✅ Add unlock + generated report info
            foreach ($court_cases as &$case) {
                $case['is_unlocked'] = false;
                $case['has_generated_report'] = false;

                // Get user_id from API param or session (for web fallback)
                $uid = !empty($user_id) ? $user_id : $this->session->userdata('userLoginID');

                if (!empty($uid)) {
                    // Check if paid in tbl_service_payment (category_id = 8 for Court Cases)
                    $service_payment = $this->Mainmodel->gettablerow('tbl_service_payment', [
                        'user_id' => $uid,
                        'category_id' => 8, // 8 = Court Case
                        's_id' => $case['id'],
                        'payment_status' => 1,
                        'status' => 1
                    ]);

                    // Check tbl_paid_data_courtcase
                    $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_courtcase', [
                        'user_id' => $uid,
                        'courtcase_id' => $case['id'],
                        'payment_status' => 1,
                        'status' => 1
                    ]);

                    // Unlock logic
                    if (!empty($service_payment) || !empty($paid_data)) {
                        $case['is_unlocked'] = true;
                    }

                    // Generated report check
                    if (!empty($paid_data) && $paid_data->generated_report === 'yes') {
                        $case['has_generated_report'] = true;
                    }
                }
            }

            // Pagination
            $total_pages = ceil($total_records / $per_page);
            return $this->response([
                'status' => TRUE,
                'data' => $court_cases,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $total_pages,
                    'total_records' => $total_records,
                    'per_page' => $per_page
                ]
            ], REST_Controller::HTTP_OK);
        } else {
            return $this->response(['status' => FALSE, 'message' => 'No Record found.'], REST_Controller::HTTP_NOT_FOUND);
        }
    } catch (Exception $e) {
        log_message('error', 'Error in courtcase_list_get: ' . $e->getMessage());
        return $this->response(['status' => FALSE, 'message' => 'Internal server error.'], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
    }
}


public function auction_notice_list_get() {
    log_message('debug', 'auction_notice_list_get called with params: ' . print_r($this->get(), true));

    // Get query parameters
    $user_id = $this->get('user_id', TRUE); // ✅ new param (for unlock logic)
    $plot_no = $this->get('plot_no', TRUE);
    $khasra_no = $this->get('khasra_no', TRUE);
    $name = $this->get('name', TRUE);
    $bank_name = $this->get('bank_name', TRUE);
    $date_of_notice_from = $this->get('date_of_notice_from', TRUE);
    $date_of_notice_to = $this->get('date_of_notice_to', TRUE);
    $colony_name = $this->get('colony_name', TRUE);
    $town = $this->get('town', TRUE);
    $tehsil = $this->get('tehsil', TRUE);
    $state_id = $this->get('state_id', TRUE);
    $city_id = $this->get('city_id', TRUE);
    $address = $this->get('address', TRUE);
    $wordtype = $this->get('wordtype', TRUE);
    $page = $this->get('page', TRUE) ? (int)$this->get('page', TRUE) : 1;
    $per_page = $this->get('per_page', TRUE) ? (int)$this->get('per_page', TRUE) : 5;
    $search_tag = $this->get('search_tag',TRUE);


    // Validate params
    if ($page < 1) {
        $this->response([
            'status' => FALSE,
            'message' => 'Invalid page number. Page must be 1 or greater.'
        ], REST_Controller::HTTP_BAD_REQUEST);
        return;
    }

    if ($per_page < 1) {
        $this->response([
            'status' => FALSE,
            'message' => 'Invalid per_page value. It must be 1 or greater.'
        ], REST_Controller::HTTP_BAD_REQUEST);
        return;
    }

    if (empty($wordtype)) {
        $wordtype = 'anyword';
    }

    if (!in_array($wordtype, ['anyword', 'exact'])) {
        $this->response([
            'status' => FALSE,
            'message' => 'Invalid wordtype parameter. Use "anyword" or "exact".'
        ], REST_Controller::HTTP_BAD_REQUEST);
        return;
    }

    $search_params = array_filter([
        'plot_no' => $plot_no,
        'khasra_no' => $khasra_no,
        'name' => $name,
        'bank_name' => $bank_name,
        'date_of_notice_from' => $date_of_notice_from,
        'date_of_notice_to' => $date_of_notice_to,
        'colony_name' => $colony_name,
        'town' => $town,
        'tehsil' => $tehsil,
        'state_id' => $state_id,
        'city_id' => $city_id,
        'address' => $address
    ]);

    if (empty($search_params)) {
        $this->response([
            'status' => FALSE,
            'message' => 'Provide at least one parameter to search.'
        ], REST_Controller::HTTP_BAD_REQUEST);
        return;
    }

    try {
        $offset = ($page - 1) * $per_page;

        // Fetch auction notices
        if ($wordtype === 'anyword') {
            $result = $this->user->get_auction_notice(
                $plot_no, $khasra_no, $name, $bank_name, $date_of_notice_from,
                $date_of_notice_to, $colony_name, $town, $tehsil, $state_id,
                $city_id, $address, $per_page, $offset,$search_tag
            );
        } else {
            $result = $this->user->get_exact_auction_notice(
                $plot_no, $khasra_no, $name, $bank_name, $date_of_notice_from,
                $date_of_notice_to, $colony_name, $town, $tehsil, $state_id,
                $city_id, $address, $per_page, $offset,$search_tag
            );
        }

        $notices = $result['data'];
        $total_records = $result['total'];

        // --- 🔒 Add Unlock + Generated Report Status ---
        foreach ($notices as &$notice) {
            $notice['is_unlocked'] = false;
            $notice['has_generated_report'] = false;

            if (!empty($user_id)) {
                // Check if auction is unlocked (payment done)
                $payment = $this->Mainmodel->gettablerow('tbl_service_payment', [
                    'user_id' => $user_id,
                    'category_id' => 4, // ⚠️ Adjust category_id for Auction Notices
                    's_id' => $notice['id'], // auction_id is assumed column
                    'payment_status' => 1,
                    'status' => 1
                ]);

                // Check if report generated
                $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_auction', [
                    'user_id' => $user_id,
                    'auction_id' => $notice['id'],
                    'payment_status' => 1,
                    'status' => 1
                ]);

                if ($payment || $paid_data) {
                    $notice['is_unlocked'] = true;
                    $notice['has_generated_report'] = (!empty($paid_data) && $paid_data->generated_report === 'yes');
                }
            }
        }

        if (!empty($notices)) {
            $total_pages = ceil($total_records / $per_page);
            $this->response([
                'status' => TRUE,
                'data' => $notices,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $total_pages,
                    'total_records' => $total_records,
                    'per_page' => $per_page
                ]
            ], REST_Controller::HTTP_OK);
        } else {
            $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

    } catch (Exception $e) {
        log_message('error', 'Error in auction_notice_list_get: ' . $e->getMessage());
        $this->response([
            'status' => FALSE,
            'message' => 'Internal server error.'
        ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
    }
}

   public function bank_list_get() {
        log_message('debug', 'bank_list_get called');
        // Your provided code for bank_list_get
        $id = $this->get('id');
        $bank_name = $this->get('bank_name');
        $status = $this->get('status');
        $del_status = $this->get('del_status');
        $wordtype = $this->get('wordtype');

        if (empty($wordtype)) {
            $wordtype = 'anyword';
        }

        if ($wordtype === 'anyword') {
            $banks = $this->user->get_bank($id, $bank_name, $status, $del_status);
            if (!empty($banks)) {
                $this->response($banks, REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => FALSE,
                    'message' => 'No Record found.'
                ], REST_Controller::HTTP_NOT_FOUND);
            }
            return;
        }

        if ($wordtype === 'exact') {
            $banks = $this->user->get_exact_bank($id, $bank_name, $status, $del_status);
            if (!empty($banks)) {
                $this->response($banks, REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => FALSE,
                    'message' => 'No Record found.'
                ], REST_Controller::HTTP_NOT_FOUND);
            }
            return;
        }

        $this->response([
            'status' => FALSE,
            'message' => 'Invalid wordtype parameter.'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }

    public function ed_list_get() {
        log_message('debug', 'ed_list_get called with params: ' . print_r($this->get(), true));

        // Get parameters
        $address = $this->get('address', TRUE);
        $tehsil = $this->get('tehsil', TRUE);
        $state_id = $this->get('state_id', TRUE);
        $city_id = $this->get('city_id', TRUE);
        $wordtype = $this->get('wordtype', TRUE);
        $page = $this->get('page', TRUE) ? (int)$this->get('page', TRUE) : 1;
        $per_page = $this->get('per_page', TRUE) ? (int)$this->get('per_page', TRUE) : 5;
        $search_tag  = $this->get('search_tag', TRUE);

        // Validate page parameter
        if ($page < 1) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid page number. Page must be 1 or greater.'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        // Validate per_page parameter
        if ($per_page < 1) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid per_page value. It must be 1 or greater.'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        // Default to 'anyword' if wordtype is not provided
        if (empty($wordtype)) {
            $wordtype = 'anyword';
        }

        // Validate wordtype
        if (!in_array($wordtype, ['anyword', 'exact'])) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid wordtype parameter. Use "anyword" or "exact".'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        // Check if at least one search parameter is provided
        $search_params = array_filter([
            'address' => $address,
            'tehsil' => $tehsil,
            'state_id' => $state_id,
            'city_id' => $city_id,
            'search_tag'  => $search_tag
        ]);

        if (empty($search_params)) {
            $this->response([
                'status' => FALSE,
                'message' => 'Provide at least one parameter to search.'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        try {
            // Calculate offset
            $offset = ($page - 1) * $per_page;

            // Call model method based on wordtype
            if ($wordtype === 'anyword') {
                $result = $this->user->get_ed_list(
                    $address, $tehsil, $state_id, $city_id, $per_page, $offset, $search_tag
                );
            } else {
                $result = $this->user->get_exact_ed_list(
                    $address, $tehsil, $state_id, $city_id, $per_page, $offset, $search_tag
                );
            }

            $ed_records = $result['data'];
            $total_records = $result['total'];

            if (!empty($ed_records)) {
                $total_pages = ceil($total_records / $per_page);
                $this->response([
                    'status' => TRUE,
                    'data' => $ed_records,
                    'pagination' => [
                        'current_page' => $page,
                        'total_pages' => $total_pages,
                        'total_records' => $total_records,
                        'per_page' => $per_page
                    ]
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => FALSE,
                    'message' => 'No Record found.'
                ], REST_Controller::HTTP_NOT_FOUND);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in ed_list_get: ' . $e->getMessage());
            $this->response([
                'status' => FALSE,
                'message' => 'Internal server error.'
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

public function tncp_list_get() {
    log_message('debug', 'tncp_list_get called with params: ' . print_r($this->get(), true));

    // Get parameters
    $user_id   = $this->get('user_id', TRUE); // ✅ Added user_id for unlock check
    $name      = $this->get('name', TRUE);
    $plot_no   = $this->get('plot_no', TRUE);
    $khasra_no = $this->get('khasra_no', TRUE);
    $colony_name = $this->get('colony_name', TRUE);
    $town      = $this->get('town', TRUE);
    $tehsil    = $this->get('tehsil', TRUE);
    $state_id  = $this->get('state_id', TRUE);
    $city_id   = $this->get('city_id', TRUE);
    $address   = $this->get('address', TRUE);
    $wordtype  = $this->get('wordtype', TRUE);
    $search_tag = $this->get('search_tag', TRUE);
    $page      = $this->get('page', TRUE) ? (int)$this->get('page', TRUE) : 1;
    $per_page  = $this->get('per_page', TRUE) ? (int)$this->get('per_page', TRUE) : 10;

    // Validate page and per_page
    if ($page < 1) {
        return $this->response([
            'status' => FALSE,
            'message' => 'Invalid page number. Page must be 1 or greater.'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }

    if ($per_page < 1) {
        return $this->response([
            'status' => FALSE,
            'message' => 'Invalid per_page value. It must be 1 or greater.'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }

    // Default wordtype
    if (empty($wordtype)) {
        $wordtype = 'anyword';
    }

    // Validate wordtype
    if (!in_array($wordtype, ['anyword', 'exact'])) {
        return $this->response([
            'status' => FALSE,
            'message' => 'Invalid wordtype parameter. Use "anyword" or "exact".'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }

    // Ensure at least one parameter is provided
    $search_params = array_filter([
        'name' => $name,
        'plot_no' => $plot_no,
        'khasra_no' => $khasra_no,
        'colony_name' => $colony_name,
        'town' => $town,
        'tehsil' => $tehsil,
        'state_id' => $state_id,
        'city_id' => $city_id,
        'address' => $address,
        'search_tag'  => $search_tag
    ]);

    if (empty($search_params)) {
        return $this->response([
            'status' => FALSE,
            'message' => 'Provide at least one parameter to search.'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }

    try {
        $offset = ($page - 1) * $per_page;

        // Fetch data using model
        if ($wordtype === 'anyword') {
            $result = $this->user->get_tncp(
                $name, $plot_no, $khasra_no, $colony_name, $town, $tehsil,
                $state_id, $city_id, $address, $per_page, $offset,$search_tag
            );
        } else {
            $result = $this->user->get_exact_tncp(
                $name, $plot_no, $khasra_no, $colony_name, $town, $tehsil,
                $state_id, $city_id, $address, $per_page, $offset,$search_tag
            );
        }

        $tncp_records = $result['data'] ?? [];
        $total_records = $result['total'] ?? 0;

        if (!empty($tncp_records)) {

            // ✅ Loop through TNCP projects and append unlock info
            foreach ($tncp_records as &$project) {
                $project['is_unlocked'] = false;
                $project['has_generated_report'] = false;

                if (!empty($user_id)) {
                    // Check Service Payment (category_id = 7)
                    $service_payment = $this->Mainmodel->gettablerow('tbl_service_payment', [
                        'user_id' => $user_id,
                        'category_id' => 7, // TNCP
                        's_id' => $project['id'],
                        'payment_status' => 1,
                        'status' => 1
                    ]);

                    // Check Paid Data TNCP
                    $paid_data = $this->Mainmodel->gettablerow('tbl_paid_data_tncp', [
                        'user_id' => $user_id,
                        'tncp_id' => $project['id'],
                        'payment_status' => 1,
                        'status' => 1
                    ]);

                    if (!empty($service_payment) || !empty($paid_data)) {
                        $project['is_unlocked'] = true;
                    }

                    if (!empty($paid_data) && $paid_data->generated_report === 'yes') {
                        $project['has_generated_report'] = true;
                    }
                }
            }

            $total_pages = ceil($total_records / $per_page);

            return $this->response([
                'status' => TRUE,
                'data' => $tncp_records,
                'pagination' => [
                    'current_page' => $page,
                    'total_pages' => $total_pages,
                    'total_records' => $total_records,
                    'per_page' => $per_page
                ]
            ], REST_Controller::HTTP_OK);
        } else {
            return $this->response([
                'status' => FALSE,
                'message' => 'No Record found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

    } catch (Exception $e) {
        log_message('error', 'Error in tncp_list_get: ' . $e->getMessage());
        return $this->response([
            'status' => FALSE,
            'message' => 'Internal server error.'
        ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
    }
}

 public function generate_certificate_post()
{
    // DEBUG: raw input + post
    log_message('debug', 'Raw input: ' . file_get_contents('php://input'));
    log_message('debug', 'POST data: ' . print_r($this->input->post(), true));

    // Accept JSON or form-encoded
    $content_type = $this->input->server('CONTENT_TYPE') ?: '';
    if (strpos($content_type, 'application/json') !== false) {
        $data = json_decode(file_get_contents('php://input'), true) ?: [];
    } else {
        $data = $this->input->post() ?: [];
    }

    date_default_timezone_set("Asia/Kolkata");
    $date = date("Y-m-d H:i:s");

    // Required fields
    $required = ['uname','email','mobile','sel_plot_no','sel_town','sel_city_id'];
    $missing = [];
    foreach ($required as $f) {
        if (empty($data[$f])) $missing[] = $f;
    }
    if (!empty($missing)) {
        return $this->output
            ->set_status_header(400)
            ->set_content_type('application/json')
            ->set_output(json_encode(['status'=>'error','message'=>'Missing fields: '.implode(', ',$missing)]));
    }

    // Detect paid vs free
    $is_paid = !empty($data['payment_id']) && !empty($data['order_id']) && isset($data['amount']);

    // Optional user id (recommended but not required)
    $user_id = !empty($data['user_id']) ? (int)$data['user_id'] : 0;

    // Build certificate_contact payload (mirror web fields)
    $final_data = [
        'user_id' => $user_id,
        'uname' => trim($data['uname']),
        'email' => trim($data['email']),
        'mobile' => trim($data['mobile']),
        'purpose' => !empty($data['purpose']) ? $data['purpose'] : 'Not Mentioned',
        'sel_plot_no' => trim($data['sel_plot_no']),
        'sel_khasra_no' => !empty($data['sel_khasra_no']) ? trim($data['sel_khasra_no']) : '',
        'sel_colony_name' => !empty($data['sel_colony_name']) ? trim($data['sel_colony_name']) : '',
        'sel_town' => trim($data['sel_town']),
        'sel_city_id' => trim($data['sel_city_id']),
        'created_at' => $date,
        'payment_status' => 1,
        'payment_id' => $is_paid ? trim($data['payment_id']) : ('FREE-'.uniqid()),
        'order_id' => $is_paid ? trim($data['order_id']) : NULL,
        'amount' => $is_paid ? (int)$data['amount'] : 0,
        'certificate_status' => 1
    ];

// ✅ Smart address handling
if (!empty($data['address'])) {
    // Use full address from frontend / search API
    $final_data['sel_address'] = trim($data['address']);
} else {
    // Fallback: build address manually if not provided
    $final_data['sel_address'] = trim($final_data['sel_colony_name'] . ', ' . $final_data['sel_town']);
}


    $this->db->insert('certificate_contact', $final_data);
    $insert_id = $this->db->insert_id();
    if (!$insert_id) {
        log_message('error', 'Insert certificate_contact failed: '.$this->db->last_query());
        return $this->output->set_status_header(500)->set_content_type('application/json')
            ->set_output(json_encode(['status'=>'error','message'=>'DB insert failed']));
    }

    // Generate identifiers and update (mirror web)
    $order_id = $final_data['order_id'] ?: 'Proclee-'.$insert_id;
    $certificate_no = "PROCLEE/".date('y')."-".date('y', strtotime('+1 year'))."/".$insert_id;
    $certificate_last_chars = base64_encode($insert_id);

    $this->Mainmodel->updatedata('certificate_contact', ['id'=>$insert_id], [
        'order_id' => $order_id,
        'certificate_no' => $certificate_no,
        'certificate_last_chars' => $certificate_last_chars
    ]);

    // Fetch same cert detail (mirror web)
    $certidetail = $this->Mainmodel->gettablerow('certificate_contact', ['id'=>$insert_id]);
    if (empty($certidetail)) {
        log_message('error', 'Unable to fetch certificate_contact after insert ID: '.$insert_id);
        return $this->output->set_status_header(500)->set_content_type('application/json')
            ->set_output(json_encode(['status'=>'error','message'=>'Certificate not found after insert']));
    }

    // Build condition arrays exactly like web version
    $condition = [];
    $merge_condition = [];
    if (!empty($final_data['sel_plot_no'])) {
        $condition['plot_no'] = $final_data['sel_plot_no'];
        $merge_condition['plot_no'] = $final_data['sel_plot_no'];
    }
    if (!empty($final_data['sel_khasra_no'])) {
        $condition['khasra_no'] = $final_data['sel_khasra_no'];
        $merge_condition['khasra_no'] = $final_data['sel_khasra_no'];
    }
    if (!empty($final_data['sel_colony_name'])) {
        $condition['colony_name'] = $final_data['sel_colony_name'];
    }
    if (!empty($final_data['sel_town'])) {
        $condition['town'] = $final_data['sel_town'];
        $merge_condition['town'] = $final_data['sel_town'];
    }
    if (!empty($final_data['sel_city_id'])) {
        $condition['city_id'] = $final_data['sel_city_id'];
        $merge_condition['city_id'] = $final_data['sel_city_id'];
    }

    log_message('debug','Certificate conditions: '.print_r($condition, true));

    // Helper closures same as web
    $merge_data_with_colony = function($table_name, $method_name = 'certificate_format_data') use ($condition, $merge_condition, $certidetail) {
        $primary_data = $this->Mainmodel->$method_name($condition, $table_name) ?? [];
        if (!empty($certidetail->sel_colony_name) && trim($certidetail->sel_colony_name) !== 'Not mentioned') {
            $merge_condition_with_colony = $merge_condition;
            $merge_condition_with_colony['colony_name'] = 'Not mentioned';
            $merge_data = $this->Mainmodel->$method_name($merge_condition_with_colony, $table_name) ?? [];
            return array_merge($primary_data, $merge_data);
        }
        return $primary_data;
    };

    $merge_notice_with_colony = function($table_name, $notice_type) use ($condition, $merge_condition, $certidetail) {
        $primary_data = $this->Mainmodel->certificate_format_notice($condition, $table_name, $notice_type) ?? [];
        if (!empty($certidetail->sel_colony_name) && trim($certidetail->sel_colony_name) !== 'Not mentioned') {
            $merge_condition_with_colony = $merge_condition;
            $merge_condition_with_colony['colony_name'] = 'Not mentioned';
            $merge_data = $this->Mainmodel->certificate_format_notice($merge_condition_with_colony, $table_name, $notice_type) ?? [];
            return array_merge($primary_data, $merge_data);
        }
        return $primary_data;
    };

    // Fetch all certificate data same as web
    $certificate_data = [];
    $certificate_data['courtcase'] = $merge_data_with_colony('tbl_property_courtcase','certificate_format_data');
    $certificate_data['eddata'] = $merge_data_with_colony('tbl_ed_list','certificate_format_data');
    $certificate_data['tncpdata'] = $merge_data_with_colony('tbl_tncp','certificate_format_data_tncp');
    $certificate_data['reradata'] = $merge_data_with_colony('tbl_rera','certificate_format_data_rera');
    $certificate_data['auctiondata'] = $merge_data_with_colony('tbl_auction_notice','certificate_format_data');

    // Noticetypes array (same)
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

    // Build status booleans same as web
    $notice_display = '';
    foreach ($notice_types as $key => $type) {
        if (!empty($certificate_data[$key])) $notice_display .= str_replace('_notice','',$key).', ';
    }
    $certificate_data['notice_display'] = !empty($notice_display) ? rtrim($notice_display,', ') : '';
    $certificate_data['notice_report'] = !empty($notice_types) ? array_merge(...array_map(fn($k)=>$certificate_data[$k] ?? [], array_keys($notice_types))) : [];
    $certificate_data['notice_display_yesno'] = !empty($certificate_data['notice_report']) ? 1 : 0;

    // Save to property_certificate (mirror web save)
    $property_certificate_payload = [
        'user_id' => $user_id,
        'certificate_no' => $certificate_no,
        'uname' => $certidetail->uname ?? $final_data['uname'],
        'plot_no' => $final_data['sel_plot_no'],
        'sel_address' => $final_data['sel_address'],
        'created_at' => $date,
        'certificate_status' => 1,
        'payment_id' => $final_data['payment_id'],
        'order_id' => $order_id,
        'certificate_last_chars' => $certificate_last_chars
    ];
    $this->db->insert('property_certificate', $property_certificate_payload);
    $prop_insert = $this->db->insert_id();
    if (!$prop_insert) {
        log_message('error','Failed property_certificate insert: '.$this->db->last_query());
    }

    // Build view data and render same template as web
    $is_no_data = !empty($certidetail->is_no_data) && $certidetail->is_no_data == 1;
    $view = $is_no_data ? 'superadmin/clear_formate' : 'superadmin/formate';

    ob_start();
    $data_template = [
        'certidetail' => $certidetail,
        'certificate_data' => $certificate_data,
        'Mainmodel' => $this->Mainmodel,
        'base_url' => base_url()
    ];
    extract($data_template);

    // IMPORTANT: include the exact same file as web *by path*
    include(APPPATH . 'views/superadmin/formate.php');
    $html = ob_get_clean();

    // SAVE DEBUG HTML for quick manual comparison (open in browser)
    $upload_path = FCPATH . 'uploads/main_certificate/';
    if (!is_dir($upload_path)) mkdir($upload_path, 0777, TRUE);
    $debug_html_path = $upload_path . 'debug_certificate_' . $insert_id . '.html';
    file_put_contents($debug_html_path, $html);

    // LOG certificate_data to help debug missing entries
    log_message('debug','Certificate data for id '.$insert_id.' : '.print_r($certificate_data, true));

    // ---------- PDF generation: use explicit DomPDF options (same as web) ----------
    try {
        // Ensure your $this->pdf helper exposes option() and load($options) that return Dompdf instance
        $options = $this->pdf->option();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        // choose font that supports your characters; DejaVu works well for many languages
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = $this->pdf->load($options); // should return Dompdf wrapper
        // If $this->pdf->load returns a wrapper that requires load_html, call it. We'll try both safe ways:
        if (method_exists($dompdf, 'loadHtml')) {
            $dompdf->loadHtml($html);
        } elseif (method_exists($dompdf, 'load_html')) {
            $dompdf->load_html($html);
        } else {
            // fallback: call generate directly (some wrappers accept html and filepath)
            // We'll still set output via DOMPDF if possible below
        }

        // Paper and render
        if (method_exists($dompdf, 'setPaper')) {
            $dompdf->setPaper('A4', 'portrait');
        }
        if (method_exists($dompdf, 'render')) {
            $dompdf->render();
        }

        // Save PDF file
        $file_path = $upload_path . 'certificate_' . $insert_id . '.pdf';
        // Dompdf -> output()
        if (method_exists($dompdf, 'output')) {
            $pdf_bytes = $dompdf->output();
            file_put_contents($file_path, $pdf_bytes);
        } else {
            // As fallback, try wrapper generate if available
            if (method_exists($this->pdf, 'generate')) {
                $this->pdf->generate($html, $file_path, FALSE);
            } else {
                log_message('error','No valid PDF output method available.');
            }
        }
    } catch (Exception $e) {
        log_message('error','PDF generation exception: '.$e->getMessage());
    }

    // Send SMS and Email (use same HTML/email as web)
    $cert_id_b64 = base64_encode($insert_id);
    $certificate_url = base_url("certificate/?$cert_id_b64");
    $msg = 'Dear '.$certidetail->uname.', Thanks for choosing Proclee.com. Your Proclee Property Verification Report is ready to download. Download: '.$certificate_url;
    $this->main_lib->send_sms($certidetail->mobile, $msg, '1707174607911964917');

    $subject = 'Proclee Property Verification Report';
    $message = '
<html>
<head><meta charset="UTF-8"><title>Your Property Verification Report</title></head>
<body style="font-family: Arial, sans-serif; color: #333333; line-height: 1.6; padding: 20px;">
  <p>Dear '.htmlspecialchars($certidetail->uname).',</p>
  <p>Thank you for choosing <strong>Proclee.com</strong> — we value your trust in securing your property decisions.</p>
  <p>We’re pleased to inform you that your <strong>Comprehensive Property Verification Report</strong> is now ready. We have also successfully received your payment (if any).</p>
  <p><a href="'.$certificate_url.'" style="display:inline-block;padding:10px 20px;background:#2980B9;color:#fff;text-decoration:none;border-radius:5px;">Download Your Report</a></p>
  <p>Warm regards,<br><strong>Team Proclee.com</strong></p>
  <p style="font-size:14px;">For queries or feedback, please visit: <a href="https://www.proclee.com/feedback-form">https://www.proclee.com/feedback-form</a></p>
</body>
</html>';

    $this->load->library('PHPMailer_Lib');
    $mailData = [
        'toid' => $final_data['email'],
        'name' => $final_data['uname'],
        'subject' => $subject,
        'message' => $message
    ];
    $this->phpmailer_lib->sendmailfun($mailData);

    // Return success JSON (same keys as web)
    $file_url = base_url('uploads/main_certificate/certificate_'.$insert_id.'.pdf');
    return $this->output->set_status_header(200)->set_content_type('application/json')
        ->set_output(json_encode([
            'status'=>'success',
            'message'=>'Certificate generated successfully',
            'certificate_id'=>$insert_id,
            'certificate_no'=>$certificate_no,
            'certificate_url'=>$certificate_url,
            'order_id'=>$order_id,
            'payment_id'=>$final_data['payment_id'],
            'amount'=>$final_data['amount'],
            'certificate_status'=>1
        ]));
}

     public function registration_details_get() {
        log_message('debug', 'registration_details_get called with params: ' . print_r($this->get(), true));
        
        // Get query parameters
        $address = $this->get('address', TRUE);
        $party_from = $this->get('party_from', TRUE);
        $party_to = $this->get('party_to', TRUE);
        $registration_no = $this->get('registration_no', TRUE);
        $registration_date = $this->get('registration_date', TRUE);
        $deed_type = $this->get('deed_type', TRUE);
        $state_id = $this->get('state_id', TRUE);
        $city_id = $this->get('city_id', TRUE);
        $wordtype = $this->get('wordtype', TRUE);

        // Default to 'anyword' if wordtype is not provided
        if (empty($wordtype)) {
            $wordtype = 'anyword';
        }

        // Validate wordtype
        if (!in_array($wordtype, ['anyword', 'exact'])) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid wordtype parameter. Use "anyword" or "exact".'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        // Check if at least one of address, party_from, or party_to is provided
        $required_params = array_filter([
            'address' => $address,
            'party_from' => $party_from,
            'party_to' => $party_to
        ]);

        if (empty($required_params)) {
            $this->response([
                'status' => FALSE,
                'message' => 'At least one of address, party_from, or party_to is required.'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        try {
            // Call model method based on wordtype
            if ($wordtype === 'anyword') {
                $registrations = $this->user->get_registration_details(
                    $address, $party_from, $party_to, $registration_no, 
                    $registration_date, $deed_type, $state_id, $city_id
                );
            } else {
                $registrations = $this->user->get_exact_registration_details(
                    $address, $party_from, $party_to, $registration_no, 
                    $registration_date, $deed_type, $state_id, $city_id
                );
            }

            if (!empty($registrations)) {
                $this->response([
                    'status' => TRUE,
                    'data' => $registrations
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => FALSE,
                    'message' => 'No registration details found.'
                ], REST_Controller::HTTP_NOT_FOUND);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in registration_details_get: ' . $e->getMessage());
            $this->response([
                'status' => FALSE,
                'message' => 'Internal server error.'
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function blog_get() {
        log_message('debug', 'blog_get called with params: ' . print_r($this->get(), true));
        
        // Get query parameters
        $title = $this->get('title', TRUE);
        $slug = $this->get('slug', TRUE);
        $content = $this->get('content', TRUE);
        $blogpic = $this->get('blogpic', TRUE);
        $cat = $this->get('cat', TRUE);
        $date1 = $this->get('date1', TRUE);
        $status = $this->get('status', TRUE);
        $wordtype = $this->get('wordtype', TRUE);

        // Default to 'anyword' if wordtype is not provided
        if (empty($wordtype)) {
            $wordtype = 'anyword';
        }

        // Validate wordtype
        if (!in_array($wordtype, ['anyword', 'exact'])) {
            $this->response([
                'status' => FALSE,
                'message' => 'Invalid wordtype parameter. Use "anyword" or "exact".'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        // For 'exact' search, require at least one of title, slug, or content
        $required_params = array_filter([
            'title' => $title,
            'slug' => $slug,
            'content' => $content
        ]);

        if ($wordtype === 'exact' && empty($required_params)) {
            $this->response([
                'status' => FALSE,
                'message' => 'At least one of title, slug, or content is required for exact search.'
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        try {
            // Call model method based on wordtype
            if ($wordtype === 'anyword') {
                $blogs = $this->user->get_blogs(
                    $title, $slug, $content, $blogpic, $cat, $date1, $status
                );
            } else {
                $blogs = $this->user->get_exact_blogs(
                    $title, $slug, $content, $blogpic, $cat, $date1, $status
                );
            }

            if (!empty($blogs)) {
                $this->response([
                    'status' => TRUE,
                    'data' => $blogs
                ], REST_Controller::HTTP_OK);
            } else {
                $this->response([
                    'status' => FALSE,
                    'message' => 'No blogs found.'
                ], REST_Controller::HTTP_NOT_FOUND);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in blog_get: ' . $e->getMessage());
            $this->response([
                'status' => FALSE,
                'message' => 'Internal server error.'
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

     public function feedback_post() {
        log_message('debug', 'feedback_post called with params: ' . print_r($this->post(), true));

        // Set form validation rules
        $this->form_validation->set_rules('name', 'Name', 'required|trim|min_length[2]|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'valid_email');
        $this->form_validation->set_rules('phone', 'Phone', 'required|numeric|exact_length[10]');
        $this->form_validation->set_rules('experience', 'Experience', 'required');
        $this->form_validation->set_rules('message', 'Message', 'trim|max_length[1000]');

        if ($this->form_validation->run() == FALSE) {
            $this->response([
                'status' => FALSE,
                'message' => validation_errors(),
                'csrfTokenName' => $this->security->get_csrf_token_name(),
                'csrfHash' => $this->security->get_csrf_hash()
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        // Prepare data for database
        $post_data = [
            'name' => $this->post('name', TRUE),
            'email' => $this->post('email', TRUE),
            'phone' => $this->post('phone', TRUE),
            'experience' => $this->post('experience', TRUE),
            'message' => $this->post('message', TRUE),
            'created_at' => date('Y-m-d H:i:s')
        ];

        // Handle captured image (base64-encoded)
        $image_path = null;
        $captured_image = $this->post('captured_image', TRUE);
        if (!empty($captured_image)) {
            $captured_data = str_replace('data:image/jpeg;base64,', '', $captured_image);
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
                $this->response([
                    'status' => FALSE,
                    'message' => 'Failed to save captured image.',
                    'csrfTokenName' => $this->security->get_csrf_token_name(),
                    'csrfHash' => $this->security->get_csrf_hash()
                ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
                return;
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
                $this->response([
                    'status' => FALSE,
                    'message' => $this->upload->display_errors(),
                    'csrfTokenName' => $this->security->get_csrf_token_name(),
                    'csrfHash' => $this->security->get_csrf_hash()
                ], REST_Controller::HTTP_BAD_REQUEST);
                return;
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
                    // Log the feedback submission
                    $this->Mainmodel->user_logs(
                        'Feedback Form Submission',
                        'User submitted feedback: ' . $post_data['experience'],
                        9 // Assuming category ID for feedback submissions
                    );
                    $this->response([
                        'status' => TRUE,
                        'message' => 'Feedback submitted successfully!',
                        'csrfTokenName' => $this->security->get_csrf_token_name(),
                        'csrfHash' => $this->security->get_csrf_hash()
                    ], REST_Controller::HTTP_OK);
                } else {
                    log_message('error', 'Failed to send email: ' . $result);
                    $this->response([
                        'status' => TRUE,
                        'message' => 'Feedback saved, but failed to send email notification.',
                        'csrfTokenName' => $this->security->get_csrf_token_name(),
                        'csrfHash' => $this->security->get_csrf_hash()
                    ], REST_Controller::HTTP_OK);
                }
            } catch (Exception $e) {
                log_message('error', 'PHPMailer Exception: ' . $e->getMessage());
                $this->response([
                    'status' => TRUE,
                    'message' => 'Feedback saved, but failed to send email notification.',
                    'csrfTokenName' => $this->security->get_csrf_token_name(),
                    'csrfHash' => $this->security->get_csrf_hash()
                ], REST_Controller::HTTP_OK);
            }
        } else {
            $this->response([
                'status' => FALSE,
                'message' => 'Failed to save feedback. Please try again.',
                'csrfTokenName' => $this->security->get_csrf_token_name(),
                'csrfHash' => $this->security->get_csrf_hash()
            ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

public function advocates_get() {
    header('Content-Type: application/json');
    log_message('debug', 'advocates_get called with params: ' . print_r($this->input->get(), true));

    try {
        $city_id = $this->input->get('city');
        if (empty($city_id)) {
            $this->response([
                'status' => false,
                'data' => [],
            ], REST_Controller::HTTP_BAD_REQUEST);
            return;
        }

        // Filters with table prefixes
        $filters = [
            'tbl_members.status' => 1,
            'tbl_members.delete_status' => 1,
            'tbl_members.city' => (int)$city_id
        ];

        // Optional filters
        $name = $this->input->get('name');
        if (!empty($name)) $filters['tbl_members.name LIKE'] = $name;

        $address = $this->input->get('address');
        if (!empty($address)) $filters['tbl_members.address LIKE'] = $address;

        // Experience filter
        $experience = $this->input->get('experience'); // "0-5", "5-10", "10-20", "20+"
        $current_year = date('Y');
        $experience_conditions = [];

        if (!empty($experience)) {
            if ($experience === '0-5') {
                $experience_conditions[] = "($current_year - tbl_members.operating_from) >= 0";
                $experience_conditions[] = "($current_year - tbl_members.operating_from) <= 5";
            } elseif ($experience === '5-10') {
                $experience_conditions[] = "($current_year - tbl_members.operating_from) >= 5";
                $experience_conditions[] = "($current_year - tbl_members.operating_from) <= 10";
            } elseif ($experience === '10-20') {
                $experience_conditions[] = "($current_year - tbl_members.operating_from) >= 10";
                $experience_conditions[] = "($current_year - tbl_members.operating_from) <= 20";
           } elseif (in_array(trim($experience), ['20+', '20', '20%2B'])) {
    $experience_conditions[] = "($current_year - tbl_members.operating_from) >= 20";
}


        }

        // Pagination
        $page = (int)$this->input->get('page') ?: 1;
        $per_page = (int)$this->input->get('per_page') ?: 10;
        $offset = ($page - 1) * $per_page;

        // Sorting
        $sort_by = $this->input->get('sort_by') ?: 'tbl_members.m_id';
        $sort_order = strtolower($this->input->get('sort_order')) === 'asc' ? 'asc' : 'desc';

        // Build query with JOINs
        $this->db->select('tbl_members.*, tbl_city.name as city_name, tbl_state.st_name as state_name');
        $this->db->from('tbl_members');
        $this->db->join('tbl_city', 'tbl_city.cid = tbl_members.city', 'left');
        $this->db->join('tbl_state', 'tbl_state.st_id = tbl_members.state_id', 'left');

        // Apply filters
        foreach ($filters as $key => $val) {
            if ($val === '' || $val === null) continue;
            if (strpos($key, 'LIKE') !== false) {
                $column = str_replace(' LIKE', '', $key);
                $this->db->like($column, $val, 'both');
            } else {
                $this->db->where($key, $val);
            }
        }

        // Apply experience conditions
        foreach ($experience_conditions as $cond) {
            $this->db->where($cond);
        }

        // Count total records
        $count_query = clone $this->db;
        $total_records = $count_query->count_all_results('', false);

        // Apply sorting and limit
        $this->db->order_by($sort_by, $sort_order);
        $this->db->limit($per_page, $offset);

        // Fetch data
        $advocates = $this->db->get()->result_array();

        // Calculate experience and remove numeric city/state fields
        foreach ($advocates as &$adv) {
            $adv['experience_years'] = $current_year - (int)$adv['operating_from'];
            
            // Remove old numeric IDs
            unset($adv['city']);
            unset($adv['state_id']);
        }

        $response = [
            'status' => true,
            'data' => $advocates,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $per_page,
                'total_records' => $total_records,
                'total_pages' => ceil($total_records / $per_page)
            ]
        ];

        $this->response($response, REST_Controller::HTTP_OK);

    } catch (Exception $e) {
        log_message('error', 'Error in advocates_get: ' . $e->getMessage());
        $this->response([
            'status' => false,
            'data' => [],
            'pagination' => null
        ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
    }
}

public function real_estate_consultant_get()
{
    try {
        // Get query parameters
        $params = $this->input->get();
        $page = isset($params['page']) ? max((int)$params['page'], 1) : 1;
        $per_page = isset($params['per_page']) ? max((int)$params['per_page'], 10) : 10;
        $offset = ($page - 1) * $per_page;

        // Default conditions
        $condition = ['delete_status' => 2]; 
        $like_conditions = [];

        // Filters
        if (!empty($params['name'])) {
            if (!empty($params['word_type']) && $params['word_type'] == 'anyword') {
                $like_conditions['name'] = $this->db->escape_like_str($params['name']);
            } else {
                $condition['name'] = $params['name'];
            }
        }
        if (!empty($params['state_id'])) {
            $condition['state_id'] = (int)$params['state_id'];
        }
        if (!empty($params['city_id'])) {
            $condition['city_id'] = (int)$params['city_id'];
        }
        if (!empty($params['address'])) {
            if (!empty($params['word_type']) && $params['word_type'] == 'anyword') {
                $like_conditions['address'] = $this->db->escape_like_str($params['address']);
            } else {
                $condition['address'] = $params['address'];
            }
        }

        // Count total
        $this->db->where($condition);
        foreach ($like_conditions as $field => $value) {
            $this->db->like($field, $value, 'both', TRUE);
        }
        $total_records = $this->Mainmodel->countdata('tbl_rera_agents', $condition);
        $total_pages = ceil($total_records / $per_page);

        // Fetch data
        if (!empty($like_conditions)) {
            $consultants = $this->Mainmodel->searchrealestate('tbl_rera_agents', array_merge($condition, $like_conditions), $per_page, $offset);
        } else {
            $consultants = $this->Mainmodel->ggetdata('tbl_rera_agents', $condition, $per_page, $offset);
        }

        // Log search
        $user_id = $this->session->userdata('userLoginID') ?: null;
        $searched_parameters = [
            'name' => $params['name'] ?? null,
            'state_id' => $params['state_id'] ?? null,
            'city_id' => $params['city_id'] ?? null,
            'address' => $params['address'] ?? null
        ];
        $this->db->insert('tbl_search_thing', [
            'user_id' => $user_id,
            'message' => 'Searched Real Estate Consultants',
            'searched_parameters' => json_encode($searched_parameters),
            'result_get' => count($consultants) . ' consultant(s) found.',
            'time' => date('Y-m-d H:i:s')
        ]);

        // Prepare response
        $result_data = [];
        foreach ($consultants as $c) {
            $city_name = $this->db->select('name')->where('cid', $c->city_id)->get('tbl_city')->row()->name ?? null;
            $state_name = $this->db->select('st_name')->where('st_id', $c->state_id)->get('tbl_state')->row()->st_name ?? null;

            $result_data[] = [
                'id' => $c->id,
                'name' => $c->name,
                'reg_no' => $c->reg_no,
                'state_name' => $state_name,
                'city_name' => $city_name,
                'address' => $c->address
            ];
        }

        // Return JSON
        echo json_encode([
            'status' => true,
            'data' => $result_data,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $per_page,
                'total_records' => $total_records,
                'total_pages' => $total_pages
            ]
        ], JSON_UNESCAPED_SLASHES);

    } catch (Exception $e) {
        log_message('error', 'Error in real_estate_consultant_get: ' . $e->getMessage());
        echo json_encode([
            'status' => false,
            'message' => 'An error occurred while processing your request.',
            'data' => [],
            'pagination' => []
        ]);
    }
}


public function loan_consultant_get()
{
    try {
        // Get query parameters
        $params = $this->input->get();

        $page = isset($params['page']) ? max((int)$params['page'], 1) : 1;
        $per_page = isset($params['per_page']) ? max((int)$params['per_page'], 10) : 10;
        $offset = ($page - 1) * $per_page;

        // Build base query with joins
        $this->db->select("d.id, d.dsa_name, d.contact_no, d.address, 
                           s.st_name as state_name, 
                           c.name as city_name");
        $this->db->from("tbl_dsa_list d");
        $this->db->join("tbl_state s", "s.st_id = d.state_id", "left");
        $this->db->join("tbl_city c", "c.cid = d.city_id", "left");
        $this->db->where("d.delete_status", 2);

        // Apply filters
        if (!empty($params['name'])) {
            $this->db->like("d.dsa_name", $params['name']);
        }
        if (!empty($params['state_id'])) {
            $this->db->where("d.state_id", (int)$params['state_id']);
        }
        if (!empty($params['city_id'])) {
            $this->db->where("d.city_id", (int)$params['city_id']);
        }
        if (!empty($params['address'])) {
            $this->db->like("d.address", $params['address']);
        }

        // Count total records
        $total_records = $this->db->count_all_results("", FALSE);
        $total_pages = ceil($total_records / $per_page);


        // Apply pagination
        $this->db->limit($per_page, $offset);
        $query = $this->db->get();
        $consultants = $query->result();

        // Return JSON
        echo json_encode([
            'status' => true,
            'data' => $consultants,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $per_page,
                'total_records' => $total_records,
                'total_pages' => $total_pages
            ]
        ], JSON_UNESCAPED_SLASHES);

    } catch (Exception $e) {
        log_message('error', 'Error in loan_consultant_get: ' . $e->getMessage());
        echo json_encode([
            'status' => false,
            'message' => 'An error occurred while processing your request.',
            'data' => [],
            'pagination' => []
        ]);
    }
}



public function live_auction_notice_get() {
    log_message('debug', 'live_auction_notice_get called with params: ' . print_r($this->get(), true));

    // Set timezone
    date_default_timezone_set("Asia/Kolkata");
    $current_date = date("Y-m-d H:i:s");

    // Get query parameters
    $user_id     = $this->get('user_id',TRUE);
    $plot_no     = $this->get('plot_no', TRUE);
    $khasra_no   = $this->get('khasra_no', TRUE);
    $bank_name   = $this->get('bank_name', TRUE);
    $colony_name = $this->get('colony_name', TRUE);
    $tehsil      = $this->get('tehsil', TRUE);
    $town        = $this->get('town', TRUE);
    $state_id    = $this->get('state_id', TRUE);
    $city_id     = $this->get('city_id', TRUE);
    $address     = $this->get('address', TRUE);
    $wordtype    = $this->get('wordtype', TRUE);
    $search_tag  = $this->get('search_tag', TRUE);
    $reserved_amount = $this->get('reserved_amount', TRUE);

    // Normalize "all" or empty to null for state and city filters
if ($state_id === 'all' || $state_id === '') {
    $state_id = null;
}
if ($city_id === 'all' || $city_id === '') {
    $city_id = null;
}


    // Pagination params
    $page     = (int) $this->get('page') ?: 1;
    $per_page = (int) $this->get('per_page') ?: 10;

    if (empty($wordtype)) {
        $wordtype = 'anyword';
    }

    if (!in_array($wordtype, ['anyword', 'exact'])) {
        $this->response([
            'status' => FALSE,
            'message' => 'Invalid wordtype parameter. Use "anyword" or "exact".'
        ], REST_Controller::HTTP_BAD_REQUEST);
        return;
    }

    $params = array_filter([
        'plot_no' => $plot_no,
        'khasra_no' => $khasra_no,
        'bank_name' => $bank_name,
        'colony_name' => $colony_name,
        'tehsil' => $tehsil,
        'town' => $town,
        'state_id' => $state_id,
        'city_id' => $city_id,
        'address' => $address
    ]);

    if ($wordtype === 'exact' && empty($params)) {
        $this->response([
            'status' => FALSE,
            'message' => 'Provide at least one parameter for exact search.'
        ], REST_Controller::HTTP_BAD_REQUEST);
        return;
    }

    try {
        // Call model method based on wordtype
        if ($wordtype === 'anyword') {
            $auctions = $this->user->get_live_auction_notice(
                $current_date, $plot_no, $khasra_no, $bank_name, $colony_name,
                $tehsil, $town, $state_id, $city_id, $address, $page, $per_page,$search_tag, $reserved_amount
            );
        } else {
            $auctions = $this->user->get_exact_live_auction_notice(
                $current_date, $plot_no, $khasra_no, $bank_name, $colony_name,
                $tehsil, $town, $state_id, $city_id, $address, $page, $per_page,$search_tag, $reserved_amount
            );
        }

        if (!empty($auctions)) {
            // Replace state_id, city_id, and newspaper_id with names in the response
            foreach ($auctions as &$auction) {
                // State name
                $auction['state_name'] = $this->db->select('st_name')
                    ->where('st_id', $auction['state_id'])
                    ->get('tbl_state')
                    ->row()->st_name ?? null;

                // City name
                $auction['city_name'] = $this->db->select('name')
                    ->where('cid', $auction['city_id'])
                    ->get('tbl_city')
                    ->row()->name ?? null;

                // Newspaper name (just for response, no filter applied)
                $auction['newspaper_name'] = $this->db->select('name')
                    ->where('news_id', $auction['news_id'])
                    ->get('tbl_newspaper')
                    ->row()->name ?? null;


                    if(!empty($user_id))  {

                        $paid = $this->db->select('id')
                        ->where('user_id',$user_id)
                        ->where('auction_id',$auction['id'])
                        ->where('payment_status',1)
                        ->get('tbl_paid_data_auction')
                        ->row();

                        $auction['is_unlocked'] = $paid ? true : false ;

                    }else {
                        $auction['is_unlocked'] = false ;
                    }

                // Remove numeric IDs from response
                unset($auction['state_id'], $auction['city_id'], $auction['news_id']);
            }

            $this->response([
                'status' => TRUE,
                'data' => $auctions,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $per_page
                ]
            ], REST_Controller::HTTP_OK);

        } else {
            $this->response([
                'status' => FALSE,
                'message' => 'No live auctions found.'
            ], REST_Controller::HTTP_NOT_FOUND);
        }

    } catch (Exception $e) {
        log_message('error', 'Error in live_auction_notice_get: ' . $e->getMessage());
        $this->response([
            'status' => FALSE,
            'message' => 'Internal server error.'
        ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
    }
}

public function save_live_auction_payment_post()
{
    $input = json_decode(file_get_contents('php://input'), true);
    $user_id = $input['user_id'] ?? '';
    $auction_id = $input['auction_id'] ?? '';
    $razorpay_order_id = $input['razorpay_order_id'] ?? '';
    $razorpay_payment_id = $input['razorpay_payment_id'] ?? '';
    $amount = $input['amount'] ?? '';

    if (empty($user_id) || empty($auction_id) || empty($razorpay_payment_id)) {
        return $this->response([
            'status' => false,
            'message' => 'Missing required fields'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }

    // ✅ Step 1: Check if already paid
    $existing = $this->db->where('user_id', $user_id)
                         ->where('auction_id', $auction_id)
                         ->where('payment_status', 1)
                         ->get('tbl_paid_data_auction')
                         ->row();

    if ($existing) {
        return $this->response([
            'status' => true,
            'message' => 'Payment already saved and auction already unlocked'
        ], REST_Controller::HTTP_OK);
    }

    // ✅ Step 2: Begin transaction
    $this->db->trans_start();

    // Insert into tbl_service_payment
    $service_payment_data = [
        'user_id' => $user_id,
        'category_id' => 4,
        'order_id' => $razorpay_order_id,
        'payment_id' => $razorpay_payment_id,
        'amount' => $amount,
        'status' => 1,
         'payment_status' => 1,
        'created_at' => date('Y-m-d H:i:s'),
    ];
    $this->db->insert('tbl_service_payment', $service_payment_data);

    // Insert into tbl_paid_data_auction
    $paid_data = [
        'user_id' => $user_id,
        'auction_id' => $auction_id,
        'payment_status' => 1,
        'status' => 1,
        'created_at' => date('Y-m-d H:i:s'),
    ];
    $this->db->insert('tbl_paid_data_auction', $paid_data);

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        return $this->response([
            'status' => false,
            'message' => 'Database error while saving payment'
        ], REST_Controller::HTTP_INTERNAL_SERVER_ERROR);
    }

    return $this->response([
        'status' => true,
        'message' => 'Payment saved successfully and auction unlocked'
    ], REST_Controller::HTTP_OK);
}


public function get_cities_by_state_get() {
    $state_id = $this->get('state_id', TRUE);

    if (empty($state_id)) {
        $this->response([
            'status' => FALSE,
            'message' => 'state_id parameter is required.'
        ], REST_Controller::HTTP_BAD_REQUEST);
        return;
    }

    $cities = $this->db->select('cid, name')
        ->where('st_id', $state_id)
        ->get('tbl_city')
        ->result_array();

    if (!empty($cities)) {
        $this->response([
            'status' => TRUE,
            'data' => $cities
        ], REST_Controller::HTTP_OK);
    } else {
        $this->response([
            'status' => FALSE,
            'message' => 'No cities found for this state.'
        ], REST_Controller::HTTP_NOT_FOUND);
    }
}


  public function rera_litigation_list_get()
    {
        // Collect GET params
        $p_tittle    = $this->input->get('p_tittle', TRUE);
        $plot_no     = $this->input->get('plot_no', TRUE);
        $khasra_no   = $this->input->get('khasra_no', TRUE);
        $colony_name = $this->input->get('colony_name', TRUE);
        $area        = $this->input->get('area', TRUE);
        $tehsil      = $this->input->get('tehsil', TRUE);
        $state_id    = $this->input->get('state_id', TRUE);
        $city_id     = $this->input->get('city_id', TRUE);
        $address     = $this->input->get('address', TRUE);
        $word_type   = $this->input->get('word_type', TRUE) ?: 'exact';
        $page        = (int)($this->input->get('page', TRUE) ?: 1);
        $per_page    = (int)($this->input->get('per_page', TRUE) ?: 10);

        // Base condition
        $condition = ['delete_status' => 2];
        if (!empty($state_id)) $condition['state_id'] = $state_id;
        if (!empty($city_id)) $condition['city_id'] = $city_id;

        // Filters for anyword search
        $filters = compact('p_tittle', 'plot_no', 'khasra_no', 'colony_name', 'area', 'tehsil', 'address', 'state_id', 'city_id');

        // Choose search type
        if ($word_type === 'anyword') {
            $results = $this->user->search_anyword_litigation($condition, $filters, $page, $per_page);
            $total_records = $this->user->count_anyword_litigation($condition, $filters);
        } else {
            if (!empty($p_tittle)) $condition['project_name'] = $p_tittle;
            if (!empty($khasra_no)) $condition['khasra_no'] = $khasra_no;
            if (!empty($colony_name)) $condition['colony_name'] = $colony_name;
            if (!empty($tehsil)) $condition['tehsil'] = $tehsil;
            if (!empty($address)) $condition['address'] = $address;

            $results = $this->user->search_exact_litigation($condition, $page, $per_page);
            $total_records = $this->user->count_exact_litigation($condition);
        }

        // Calculate total pages
        $total_pages = ceil($total_records / $per_page);

        // Response
        $response = [
            'status' => !empty($results),
            'pagination' => [
                'page' => $page,
                'per_page' => $per_page,
                'total_records' => $total_records,
                'total_pages' => $total_pages
            ],
            'data' => $results ?: []
        ];

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($response));
    }

    public function update_amount_post()
{
    // Load model
    $this->load->model('Mainmodel');

    // Parse JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate input
    if (empty($input['view_document_amount'])) {
        $response = array(
            'status' => false,
            'message' => 'Missing parameter: view_document_amount'
        );
        return $this->response($response, REST_Controller::HTTP_BAD_REQUEST);
    }

    $amount = $input['view_document_amount'];

    // Update in database
    $update_data = array(
        'view_document_amount' => $amount
    );

    $updated = $this->Mainmodel->updatedata('tbl_webconfig', array('id' => 1), $update_data);

    if ($updated) {
        $response = array(
            'status' => true,
            'message' => 'Subscription amount updated successfully.',
            'data' => array(
                'view_document_amount' => $amount
            )
        );
        return $this->response($response, REST_Controller::HTTP_OK);
    } else {
        $response = array(
            'status' => false,
            'message' => 'Failed to update amount or no changes detected.'
        );
        return $this->response($response, REST_Controller::HTTP_BAD_REQUEST);
    }
}

public function update_amount_master_post()
{
    // Parse JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    // Validate input
    if (empty($input['amount'])) {
        return $this->response([
            'status' => false,
            'message' => 'Missing parameter: amount'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }

    $amount = $input['amount'];

    // Load model
    $this->load->model('Mainmodel');

    // Update the database
    $update_data = ['amount' => $amount];
    $updated = $this->Mainmodel->updatedata('tbl_amount', ['id' => 1], $update_data);

    // Send response
    if ($updated) {
        return $this->response([
            'status' => true,
            'message' => 'Subsription amount updated successfully.',
            'data' => ['amount' => $amount]
        ], REST_Controller::HTTP_OK);
    } else {
        return $this->response([
            'status' => false,
            'message' => 'Update failed or no change detected.'
        ], REST_Controller::HTTP_BAD_REQUEST);
    }
}


public function individual_certificate_amount_get()
{
    // Fetch records directly from database
    $query = $this->db->get('tbl_webconfig');
    $result = $query->result();

    if (!empty($result)) {
        $response = [
            'status' => true,
            'message' => 'Web config data fetched successfully.',
            'data' => $result
        ];
    } else {
        $response = [
            'status' => false,
            'message' => 'No records found.',
            'data' => []
        ];
    }

    // Output JSON response
    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($response));
}

public function comprehensive_certificate_amount_get()
{
    // Fetch all records directly from tbl_amount
    $query = $this->db->get('tbl_amount');
    $result = $query->result();

    if (!empty($result)) {
        $response = [
            'status'  => true,
            'message' => 'Amount data fetched successfully.',
            'data'    => $result
        ];
    } else {
        $response = [
            'status'  => false,
            'message' => 'No records found.',
            'data'    => []
        ];
    }

    // Return JSON response
    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($response));
}





   public function auction_sendOtp_post()
{
    // Decode JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    if (empty($input['phone'])) {
        echo json_encode(['status' => false, 'message' => 'Invalid request']);
        return;
    }

    $name   = isset($input['name']) ? $input['name'] : '';
    $mobile = $input['phone'];

    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        echo json_encode(['status' => false, 'message' => 'Enter a valid 10-digit mobile number.']);
        return;
    }

    // Simple rate-limit: allow once per 60 seconds per session
   /* $last = $this->session->userdata('otp_time');
    if ($last && (time() - $last) < 60) {
        echo json_encode(['status' => false, 'message' => 'Please wait before requesting another OTP.']);
        return;
    }

    $otp_code = rand(1000, 9999);
    $this->session->set_userdata([
        'otp_code'  => $otp_code,
        'otp_phone' => $mobile,
        'otp_name'  => $name,
        'otp_time'  => time()
    ]);

    $msg = "Hi, $otp_code is your Mobile Verification Code for Proclee. Thanks";
    $send_sms = $this->main_lib->send_otp($mobile, $msg, '1707169771694706145');*/

    echo json_encode([
       // 'status'  => (bool)$send_sms,
        //'message' => $send_sms ? 'OTP sent successfully.' : 'Failed to send OTP. Try again.'
    ]);
}


    /** Step 2: Verify OTP and create/update base user record */
  public function auction_verifyOtp_post()
{
    // Decode JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    if (empty($input['otp']) || empty($input['phone'])) {
        echo json_encode(['status' => false, 'message' => 'Missing parameters.']);
        return;
    }

    $otp_input = $input['otp'];
    $mobile    = $input['phone'];
    $name      = isset($input['name']) ? $input['name'] : '';

    // Basic validation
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

    // Clear OTP data
    $this->session->unset_userdata(['otp_code', 'otp_time', 'otp_phone', 'otp_name']);

    echo json_encode(['status' => true, 'message' => 'OTP verified successfully']);
}


    /** Fetch Districts */
    public function getDistricts_get() {
        try {
            // Keeping your original filter (delete_status => 2, st_id => 1) and ordering
            $districts = $this->Mainmodel->getdata('tbl_city', ['delete_status' => 2, 'st_id' => 1], 'ASC', 'name');
            echo json_encode($districts);
        } catch (Exception $e) {
            echo json_encode(['status' => false, 'message' => 'Failed to fetch districts']);
        }
    }

  public function auction_submitForm_post() {
    log_message('debug', 'Session alert_record_id: ' . $this->session->userdata('alert_record_id'));

    // ✅ Decode JSON input if raw JSON is sent
    $json_input = json_decode(file_get_contents('php://input'), true);
    if (!empty($json_input)) {
        $_POST = $json_input; // Make it accessible via $this->input->post()
    }

    log_message('debug', 'POST data: ' . json_encode($_POST));

   /* if (!$this->session->userdata('otp_verified')) {
        echo json_encode(['status' => false, 'message' => 'OTP not verified']);
        return;
    }*/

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

    echo json_encode(['status' => true, 'message' => 'Alert details updated. Proceed to payment.']);
}


    /** Create Razorpay Order (keeps as-is but uses config if defined) */
 public function auctionPaymentSuccess_post() {
    // 1️⃣ Get input from frontend
     $input = json_decode(file_get_contents('php://input'), true);

    $orderId     = isset($input['razorpay_order_id']) ? $input['razorpay_order_id'] : null;
    $paymentId   = isset($input['razorpay_payment_id']) ? $input['razorpay_payment_id'] : null;
    $plan_type   = isset($input['plan_type']) ? $input['plan_type'] : null;
    $plan_amount = isset($input['plan_amount']) ? $input['plan_amount'] : null;

    if (empty($orderId) || empty($paymentId) || empty($plan_type) || empty($plan_amount)) {
        echo json_encode(['status' => false, 'message' => 'Missing required parameters.']);
        return;
    }

    // 2️⃣ Get alert record (user info already submitted)
    $alert_id = $this->session->userdata('alert_record_id');
    $alert = $this->db->from('tbl_auction_alerts')->where('id', $alert_id)->get()->row_array();

    if (!$alert) {
        echo json_encode(['status' => false, 'message' => 'Alert record not found.']);
        return;
    }

    $phone    = $alert['phone'];
    $email    = $alert['email'];
    $district = $alert['district'];
    $areas_input = $alert['specific_locations']; // can be comma separated or JSON

    // 3️⃣ Normalize areas
    $areas_arr = [];
    if (is_array($areas_input)) {
        $areas_arr = array_values($areas_input);
    } elseif (is_string($areas_input) && trim($areas_input) !== '') {
        $areas_arr = array_values(array_filter(array_map('trim', explode(',', $areas_input))));
    }
    $areas_json = json_encode($areas_arr);

    // 4️⃣ Plan duration mapping
    $months_map = [
        'monthly'   => 1,
        'quarterly' => 3,
        'halfyearly'=> 6,
        'yearly'    => 12
    ];
    $months = isset($months_map[$plan_type]) ? $months_map[$plan_type] : 1;

    $now = date('Y-m-d H:i:s');

    // 5️⃣ DB Transaction
    $this->db->trans_begin();

    // Check existing subscription
    $existing = $this->db->from('tbl_auction_alert_subscriptions')
        ->where([
            'user_phone' => $phone,
            'user_email' => $email,
            'district'   => $district,
            'status'     => 'active'
        ])->limit(1)->get()->row_array();

    if ($existing) {
        $existing_valid_until_ts = strtotime($existing['valid_until']);
        $now_ts = time();

        if ($existing_valid_until_ts > $now_ts) {
            // Extend active subscription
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

            $result_valid_until = $new_valid_until;
        } else {
            // Expired -> create new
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
                'updated_at'          => $now
            ]);

            $result_valid_until = $valid_until;
        }
    } else {
        // No existing subscription -> create new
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
            'updated_at'          => $now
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

    // Send confirmation email
    if ($this->isSubscriptionActive($phone, $email, $district)) {
        $this->sendUserAlertEmail($phone, $email);
    }

    // Response
  echo json_encode([
    'status' => true,
    'message' => 'Payment processed successfully',
    'plan_type' => $plan_type,
    'plan_amount' => $plan_amount
]);

}

    
//  Helper: Check if user has valid subscription (optionally by district)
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
    </table>

    <p style="margin:10px 0 0 0; font-size:12px;">Thank you for subscribing to our auction alerts.</p>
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
        $admin_email = "info@proclee.com";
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

    /////////////Forgot Password Api

    public function forgotpassword_sendOtp_post()
{
    // Decode JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    if (empty($input['phone_no'])) {
        echo json_encode(['status' => false, 'message' => 'Invalid request']);
        return;
    }

    $mobile = $input['phone_no'];

    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        echo json_encode(['status' => false, 'message' => 'Enter a valid 10-digit mobile number.']);
        return;
    }


    echo json_encode([
       // 'status'  => (bool)$send_sms,
        //'message' => $send_sms ? 'OTP sent successfully.' : 'Failed to send OTP. Try again.'
    ]);
}

 public function forgotpassword_verifyOtp_post()
{
    // Decode JSON input
    $input = json_decode(file_get_contents('php://input'), true);

    if (empty($input['otp']) || empty($input['phone_no'])) {
        echo json_encode(['status' => false, 'message' => 'Missing parameters.']);
        return;
    }

    $otp_input = $input['otp'];
    $mobile    = $input['phone_no'];

    // Basic validation
    if ($otp_input != $this->session->userdata('otp_code') || $mobile != $this->session->userdata('otp_phone')) {
        echo json_encode(['status' => false, 'message' => 'Invalid OTP']);
        return;
    }

    $this->session->set_userdata('otp_verified', true);

    // Insert or update base user record
    $exists = $this->Mainmodel->getdata('tbl_user', ['phone' => $mobile]);
    $now = date('Y-m-d H:i:s');


    // Clear OTP data
    $this->session->unset_userdata(['otp_code', 'otp_time', 'otp_phone', 'otp_name']);

    echo json_encode(['status' => true, 'message' => 'OTP verified successfully']);
}

 public function forgotpassword_submitForm_post() {
    log_message('debug', 'Session alert_record_id: ' . $this->session->userdata('alert_record_id'));

    // ✅ Decode JSON input if raw JSON is sent
    $json_input = json_decode(file_get_contents('php://input'), true);
    if (!empty($json_input)) {
        $_POST = $json_input; // Make it accessible via $this->input->post()
    }

    log_message('debug', 'POST data: ' . json_encode($_POST));

   /* if (!$this->session->userdata('otp_verified')) {
        echo json_encode(['status' => false, 'message' => 'OTP not verified']);
        return;
    }*/

    $this->form_validation->set_rules('npassword', 'New Password', 'trim|required');
    $this->form_validation->set_rules('cnpassword', 'Confirm Password', 'trim|required|valid_email');


    if ($this->form_validation->run() == FALSE) {
        echo json_encode(['status' => false, 'message' => strip_tags(validation_errors())]);
        return;
    }

    $data = [
        'password'           => $this->input->post('npassword', true),
        'updated_at'         => date('Y-m-d H:i:s')
    ];

    $record_id = $this->session->userdata('alert_record_id');
    if (!$record_id) {
        $existing = $this->Mainmodel->getdata('tbl_user', ['phone' => $data['phone']]);
        if (!empty($existing)) $record_id = $existing[0]->id;
    }

    if ($record_id) {
        $this->Mainmodel->updatedata('tbl_user', ['id' => $record_id], $data);
    } else {
        $record_id = $this->Mainmodel->adddata('tbl_user', $data);
    }

    $this->session->set_userdata('user_id', $record_id);
 
    echo json_encode(['status' => true, 'message' => 'Password updated. Proceed to payment.']);
  redirect(base_url('user-login'));
}




}

?>