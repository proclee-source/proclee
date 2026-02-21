<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class User extends CI_Model {

    public function __construct() {
        parent::__construct();
        
        // Load the database library
        $this->load->database();
        
        $this->userTbl = 'users';
    }

    /*
     * Get rows from the users table
     */
	  public function certificate_Enquiry($userData)
  {
        //add created and modified date if not exists
       /* if(!array_key_exists("created", $data)){
            $data['created'] = date("Y-m-d H:i:s");
        }
        if(!array_key_exists("modified", $data)){
            $data['modified'] = date("Y-m-d H:i:s");
        }
        */
        //insert user data to users table
        $insert = $this->db->insert('certificate_contact', $userData);
        
        //return the status
        return $insert?$this->db->insert_id():false;
    } 
	 
	 
	 public function save_laws_enquiry($userData)
  {
        //add created and modified date if not exists
       /* if(!array_key_exists("created", $data)){
            $data['created'] = date("Y-m-d H:i:s");
        }
        if(!array_key_exists("modified", $data)){
            $data['modified'] = date("Y-m-d H:i:s");
        }
        */
        //insert user data to users table
        $insert = $this->db->insert('tbl_dwnload_list', $userData);
        
        //return the status
        return $insert?$this->db->insert_id():false;
    } 
	 
	 public function insert_Enquiry($userData)
  {
        //add created and modified date if not exists
       /* if(!array_key_exists("created", $data)){
            $data['created'] = date("Y-m-d H:i:s");
        }
        if(!array_key_exists("modified", $data)){
            $data['modified'] = date("Y-m-d H:i:s");
        }
        */
        //insert user data to users table
        $insert = $this->db->insert('tbl_dwnload_list', $userData);
        
        //return the status
        return $insert?$this->db->insert_id():false;
    } 
	 
	 
	 public function certificatedatapulic($likecon){
        $this->db->select('LOWER(name) as name, LOWER(address) as address, LOWER(plot_no) as plot_no, LOWER(khasra_no) as khasra_no, LOWER(colony_name) as colony_name, LOWER(tehsil) as tehsil, LOWER(district) as district');
            if($likecon[0]['plot_no']!=''){
                
                $find_con =  $likecon[0]['plot_no'];
                $find_col = "plot_no";
                $this->db->where("find_in_set('$find_con', plot_no)");
            }
            if($likecon[0]['khasra_no']!=''){
                $find_con =  $likecon[0]['khasra_no'];
                $find_col = "khasra_no";
                $this->db->where("find_in_set('$find_con', khasra_no)");
            }
            if($likecon[0]['name']!=''){
                $find_con =  $likecon[0]['name'];
                $find_col = "name";
                $this->db->like('name', $likecon[0]['name'], 'both');
                // $this->db->where("find_in_set('$find_con', name)");
            }
             if($likecon[0]['colony_name']!=''){
                $find_con =  $likecon[0]['colony_name'];
                $find_col = "colony_name";
                $this->db->like('colony_name', $likecon[0]['colony_name'], 'both');
                // $this->db->where("find_in_set('$find_con', colony_name)");
            }
             if($likecon[0]['address']!=''){
                $find_con =  $likecon[0]['address'];
                $find_col = "address";
                // $this->db->where("find_in_set('$find_con', address)");
                $this->db->like('address', $likecon[0]['address'], 'both');
            }
            
            if($likecon[0]['district']!=''){
                // $this->db->where("find_in_set('$find_con', address)");
                $this->db->where('district', $likecon[0]['district']);
            }
        
        // $this->db->like($likecon);
        $query = $this->db->get('tbl_public_notice');
//      print_r($this->db->last_query());    
// die();
//  $this->db->getLastQuery()->getQuery();
    
        return $query->result();
    }

    public function certificatedatarera($likecon){
        $this->db->select('LOWER(name) as name, LOWER(address) as address, LOWER(plot_no) as plot_no, LOWER(khasra_no) as khasra_no, LOWER(colony_name) as colony_name, LOWER(tehsil) as tehsil, LOWER(district) as district');
        if($likecon[0]['plot_no']!=''){
                
            $find_con =  $likecon[0]['plot_no'];
            $find_col = "plot_no";
            $this->db->where("find_in_set('$find_con', plot_no)");
        }
        if($likecon[0]['khasra_no']!=''){
            $find_con =  $likecon[0]['khasra_no'];
            $find_col = "khasra_no";
            $this->db->where("find_in_set('$find_con', khasra_no)");
        }
        if($likecon[0]['name']!=''){
            $find_con =  $likecon[0]['name'];
            $find_col = "name";
            $this->db->like('name', $likecon[0]['name'], 'both');
            // $this->db->where("find_in_set('$find_con', name)");
        }
         if($likecon[0]['colony_name']!=''){
            $find_con =  $likecon[0]['colony_name'];
            $find_col = "colony_name";
            $this->db->like('colony_name', $likecon[0]['colony_name'], 'both');
            // $this->db->where("find_in_set('$find_con', colony_name)");
        }
         if($likecon[0]['address']!=''){
            $find_con =  $likecon[0]['address'];
            $find_col = "address";
            // $this->db->where("find_in_set('$find_con', address)");
            $this->db->like('address', $likecon[0]['address'], 'both');
        }
        if($likecon[0]['district']!=''){
                // $this->db->where("find_in_set('$find_con', address)");
                $this->db->where('district', $likecon[0]['district']);
            }
        // $this->db->like($likecon,'both');
        $query = $this->db->get('tbl_rera');
        return $query->result();
    }
        public function certificatedisputenotice($likecon){
        $this->db->select('tbl_public_notice.*');
        $this->db->like($likecon);
        $query = $this->db->get('tbl_public_notice');
        return $query->row();
    }
    
    public function certificatedatacourtcase($likecon){
      $this->db->select('LOWER(name) as name, LOWER(property_address) as address, LOWER(plot_no) as plot_no, LOWER(khasra_no) as khasra_no, LOWER(colony_name) as colony_name, LOWER(tehsil) as tehsil, LOWER(district) as district');
        if($likecon[0]['plot_no']!=''){
                
            $find_con =  $likecon[0]['plot_no'];
            $find_col = "plot_no";
            $this->db->where("find_in_set('$find_con', plot_no)");
        }
        if($likecon[0]['khasra_no']!=''){
            $find_con =  $likecon[0]['khasra_no'];
            $find_col = "khasra_no";
            $this->db->where("find_in_set('$find_con', khasra_no)");
        }
        if($likecon[0]['name']!=''){
            $find_con =  $likecon[0]['name'];
            $find_col = "name";
            $this->db->like('name', $likecon[0]['name'], 'both');
            // $this->db->where("find_in_set('$find_con', name)");
        }
         if($likecon[0]['colony_name']!=''){
            $find_con =  $likecon[0]['colony_name'];
            $find_col = "colony_name";
            $this->db->like('colony_name', $likecon[0]['colony_name'], 'both');
            // $this->db->where("find_in_set('$find_con', colony_name)");
        }
         if($likecon[0]['address']!=''){
            $find_con =  $likecon[0]['address'];
            $find_col = "property_address";
            // $this->db->where("find_in_set('$find_con', address)");
            $this->db->like('property_address', $likecon[0]['address'], 'both');
        }
        if($likecon[0]['district']!=''){
                // $this->db->where("find_in_set('$find_con', address)");
                $this->db->where('district', $likecon[0]['district']);
            }
        
        // $this->db->where($plot_qry);

        // $this->db->like($likecon,'both');
        $query = $this->db->get('tbl_property_courtcase');
//      print_r($this->db->last_query());    
// die();
        return $query->result();
     
        
        
    }
    public function courtcase($likecon){
        $this->db->select('tbl_property_courtcase.*');
        $this->db->like($likecon,'both');
        $query = $this->db->get('tbl_property_courtcase');
        return $query->row();
    }
    public function certificatedatatncp($likecon){
        $this->db->select('LOWER(name) as name, LOWER(address) as address, LOWER(plot_no) as plot_no, LOWER(khasra_no) as khasra_no, LOWER(colony_name) as colony_name, LOWER(tehsil) as tehsil, LOWER(district) as district');
        if($likecon[0]['plot_no']!=''){
                
            $find_con =  $likecon[0]['plot_no'];
            $find_col = "plot_no";
            $this->db->where("find_in_set('$find_con', plot_no)");
        }
        if($likecon[0]['khasra_no']!=''){
            $find_con =  $likecon[0]['khasra_no'];
            $find_col = "khasra_no";
            $this->db->where("find_in_set('$find_con', khasra_no)");
        }
        if($likecon[0]['name']!=''){
            $find_con =  $likecon[0]['name'];
            $find_col = "name";
            $this->db->like('name', $likecon[0]['name'], 'both');
            // $this->db->where("find_in_set('$find_con', name)");
        }
         if($likecon[0]['colony_name']!=''){
            $find_con =  $likecon[0]['colony_name'];
            $find_col = "colony_name";
            $this->db->like('colony_name', $likecon[0]['colony_name'], 'both');
            // $this->db->where("find_in_set('$find_con', colony_name)");
        }
         if($likecon[0]['address']!=''){
            $find_con =  $likecon[0]['address'];
            $find_col = "address";
            // $this->db->where("find_in_set('$find_con', address)");
            $this->db->like('address', $likecon[0]['address'], 'both');
        }
        if($likecon[0]['district']!=''){
                // $this->db->where("find_in_set('$find_con', address)");
                $this->db->where('district', $likecon[0]['district']);
            }
        // $this->db->like($likecon,'both');
        $query = $this->db->get('tbl_tncp');
        return $query->result();
    }
    public function certificatedataauction($likecon){
    $this->db->select('LOWER(name) as name, LOWER(address) as address, LOWER(plot_no) as plot_no, LOWER(khasra_no) as khasra_no, LOWER(colony_name) as colony_name, LOWER(tehsil) as tehsil, LOWER(district) as district');
        if($likecon[0]['plot_no']!=''){
                
            $find_con =  $likecon[0]['plot_no'];
            $find_col = "plot_no";
            $this->db->where("find_in_set('$find_con', plot_no)");
        }
        if($likecon[0]['khasra_no']!=''){
            $find_con =  $likecon[0]['khasra_no'];
            $find_col = "khasra_no";
            $this->db->where("find_in_set('$find_con', khasra_no)");
        }
        if($likecon[0]['name']!=''){
            $find_con =  $likecon[0]['name'];
            $find_col = "name";
            $this->db->like('name', $likecon[0]['name'], 'both');
            // $this->db->where("find_in_set('$find_con', name)");
        }
         if($likecon[0]['colony_name']!=''){
            $find_con =  $likecon[0]['colony_name'];
            $find_col = "colony_name";
            $this->db->like('colony_name', $likecon[0]['colony_name'], 'both');
            // $this->db->where("find_in_set('$find_con', colony_name)");
        }
         if($likecon[0]['address']!=''){
            $find_con =  $likecon[0]['address'];
            $find_col = "address";
            // $this->db->where("find_in_set('$find_con', address)");
            $this->db->like('address', $likecon[0]['address'], 'both');
        }
        if($likecon[0]['district']!=''){
                // $this->db->where("find_in_set('$find_con', address)");
                $this->db->where('district', $likecon[0]['district']);
            }
        // $this->db->like($likecon,'both');
        $query = $this->db->get('tbl_auction_notice');
        return $query->result();
    }
	 
	 public function get_auction_notice($plot_no='',$khasraNo='',$colony_name='',$tehsil='',$town='',$name='',$bank_name='',$state='',$city='',$from_date='',$to_date='',$address='')
    {
    
     $this->db->select('*');
     $this->db->from('tbl_e_auction_notice');
     if(!empty($plot_no))
     {
        //$this->db->where("FIND_IN_SET('plot_no',$plot_no)");
		$this->db->like('plot_no',$plot_no,'both');
     }  
     if(!empty($khasraNo))
     {
        $this->db->like('khasra_no',$khasraNo,'match');
     }    
     if(!empty($colony_name))
     {
        $this->db->like('colony_name',$colony_name,'both');
     }  
     if(!empty($tehsil))
     {
        $this->db->like('tehsil',$tehsil,'both');
     }   
     if(!empty($town))
     {
        $this->db->like('town',$town,'both');
     } 
  
     if(!empty($name))
     {
        $this->db->like('name',$name,'both');
     } 
     if(!empty($bank_name))
     {
        $this->db->like('bank_name',$bank_name,'both');
     } 
     if(!empty($state))
     {
        $this->db->like('state_id',$state,'match');
     } 
     if(!empty($city))
     {
        $this->db->like('city_id',$city,'match');
     } 
	 
	 if(!empty($address))
     {
        $this->db->like('address',$address,'match');
     } 
	 if(!empty($from_date) && !empty($to_date))
     {
        $this->db->where('final_dateauction>=',$from_date);
        $this->db->where('final_dateauction<=',$to_date);
     } 
	 
	 
     $res=$this->db->get();
     //echo $this->db->last_query();
     //exit;
     return $res->result();     

    } 

    public function get_exact_auction_notice($plot_no='',$khasraNo='',$colony_name='',$tehsil='',$town='',$name='',$bank_name='',$state='',$city='',$from_date='',$to_date='',$address='')
    {
    
     $this->db->select('*');
     $this->db->from('tbl_e_auction_notice');
     if(!empty($plot_no))
     {
        $this->db->where('plot_no',$plot_no);
     }  
     if(!empty($khasraNo))
     {
        $this->db->where('khasra_no',$khasraNo);
     }    
     if(!empty($colony_name))
     {
        $this->db->where('colony_name',$colony_name);
     }  
     if(!empty($tehsil))
     {
        $this->db->where('tehsil',$tehsil);
     }   
     if(!empty($town))
     {
        $this->db->where('town',$town);
     } 
     if(!empty($name))
     {
        $this->db->where('name',$name);
     }   
     if(!empty($bank_name))
     {
        $this->db->where('bank_name',$bank_name);
     }  
     
     if(!empty($from_date) && !empty($to_date))
     {
        $this->db->where('final_dateauction>=',$from_date);
        $this->db->where('final_dateauction<=',$to_date);
     } 
     if(!empty($state))
     {
        $this->db->where('state_id',$state);
     } 
     if(!empty($city))
     {
        $this->db->where('city_id',$city);
     } 
	 if(!empty($address))
     {
        $this->db->like('address',$address,'match');
     } 

     $res=$this->db->get();
   // echo $this->db->last_query();
   // exit;
     return $res->result();     

    }
	 
	 public function get_court_notice($plot_no='',$khasraNo='',$case_no='',$crn_no='',$court_name='',$colony_name='',$tehsil='',$town='',$name='',$state='',$city='')
    {
    
     $this->db->select('*');
     $this->db->from('tbl_e_property_courtcase');
     if(!empty($plot_no))
     {
        $this->db->like('plot_no',$plot_no,'both');
     }  
     if(!empty($khasraNo))
     {
        $this->db->like('khasra_no',$khasraNo,'match');
     }    
     if(!empty($colony_name))
     {
        $this->db->like('colony_name',$colony_name,'both');
     }  
     if(!empty($tehsil))
     {
        $this->db->like('tehsil',$tehsil,'both');
     }   
     if(!empty($town))
     {
        $this->db->like('town',$town,'both');
     } 
     if(!empty($case_no))
     {
        $this->db->like('case_no',$case_no,'both');
     }   
     if(!empty($crn_no))
     {
        $this->db->like('crn_no',$crn_no,'both');
     }  
     if(!empty($name))
     {
        $this->db->like('name',$name,'both');
     } 
     if(!empty($court_name))
     {
        $this->db->like('court_name',$court_name,'both');
     } 
     if(!empty($state))
     {
        $this->db->like('state_id',$state,'match');
     } 
     if(!empty($city))
     {
        $this->db->like('city_id',$city,'match');
     } 
     $res=$this->db->get();
     //echo $this->db->last_query();
     //exit;
     return $res->result();     

    } 

    public function get_exact_court_notice($plot_no='',$khasraNo='',$case_no='',$crn_no='',$court_name='',$colony_name='',$tehsil='',$town='',$name='',$state='',$city='')
    {
    
     $this->db->select('*');
     $this->db->from('tbl_e_property_courtcase');
     if(!empty($plot_no))
     {
        $this->db->where('plot_no',$plot_no);
     }  
     if(!empty($khasraNo))
     {
        $this->db->where('khasra_no',$khasraNo);
     }    
     if(!empty($colony_name))
     {
        $this->db->where('colony_name',$colony_name);
     }  
     if(!empty($tehsil))
     {
        $this->db->where('tehsil',$tehsil);
     }   
     if(!empty($town))
     {
        $this->db->where('town',$town);
     } 
     if(!empty($case_no))
     {
        $this->db->where('case_no',$case_no);
     }   
     if(!empty($crn_no))
     {
        $this->db->where('crn_no',$crn_no);
     }  
     if(!empty($name))
     {
        $this->db->where('name',$name);
     } 
     if(!empty($court_name))
     {
        $this->db->where('court_name',$court_name);
     } 
     if(!empty($state))
     {
        $this->db->where('state_id',$state);
     } 
     if(!empty($city))
     {
        $this->db->where('city_id',$city);
     } 
	 

     $res=$this->db->get();
    //echo $this->db->last_query();
    //exit;
     return $res->result();     

    }

	 public function get_tncp_notice($plot_no='',$khasraNo='',$colony_name='',$tehsil='',$town='',$project_name='')
    {
    
     $this->db->select('*');
     $this->db->from('tbl_e_tncp');
     if(!empty($plot_no))
     {
        $this->db->like('plot_no',$plot_no,'both');
     }  
     if(!empty($khasraNo))
     {
        $this->db->like('khasra_no',$khasraNo,'both');
     }    
     if(!empty($colony_name))
     {
        $this->db->where('colony_name',$colony_name,'both');
     }  
     if(!empty($tehsil))
     {
        $this->db->where('tehsil',$tehsil,'both');
     }   
     if(!empty($town))
     {
        $this->db->where('town',$town,'both');
     } 
      
     if(!empty($project_name))
     {
        $this->db->where('name',$project_name,'both');
     } 

     $res=$this->db->get();
     
     return $res->result();     

    } 

    public function get_exact_tncp_notice($plot_no='',$khasraNo='',$colony_name='',$tehsil='',$town='', $project_name='')
    {
    
     $this->db->select('*');
     $this->db->from('tbl_e_tncp');
     if(!empty($plot_no))
     {
        $this->db->like('plot_no',$plot_no,'both');
     }  
     if(!empty($khasraNo))
     {
        $this->db->like('khasra_no',$khasraNo,'both');
     }    
     if(!empty($colony_name))
     {
        $this->db->where('colony_name',$colony_name,'both');
     }  
     if(!empty($tehsil))
     {
        $this->db->where('tehsil',$tehsil,'both');
     }   
     if(!empty($town))
     {
        $this->db->where('town',$town,'both');
     } 
       
     if(!empty($project_name))
     {
        $this->db->where('name',$project_name,'both');
     }   

     $res=$this->db->get();
    //echo $this->db->last_query();
    //exit;
     return $res->result();     

    }
	 
	 
	 
    function getRows($params = array()){
        $this->db->select('*');
        $this->db->from($this->userTbl);
        
        //fetch data by conditions
        if(array_key_exists("conditions",$params)){
            foreach($params['conditions'] as $key => $value){
                $this->db->where($key,$value);
            }
        }
        
        if(array_key_exists("id",$params)){
            $this->db->where('id',$params['id']);
            $query = $this->db->get();
            $result = $query->row_array();
        }else{
            //set start and limit
            if(array_key_exists("start",$params) && array_key_exists("limit",$params)){
                $this->db->limit($params['limit'],$params['start']);
            }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
                $this->db->limit($params['limit']);
            }
            
            if(array_key_exists("returnType",$params) && $params['returnType'] == 'count'){
                $result = $this->db->count_all_results();    
            }elseif(array_key_exists("returnType",$params) && $params['returnType'] == 'single'){
                $query = $this->db->get();
                $result = ($query->num_rows() > 0)?$query->row_array():false;
            }else{
                $query = $this->db->get();
                $result = ($query->num_rows() > 0)?$query->result_array():false;
            }
        }

        //return fetched data
        return $result;
    }
    
    /*

    

     * Insert user data
     */
  public function getdata($table,$con='',$order="",$order_by=""){
        $this->db->select('*');
        $this->db->from('tbl_e_public_notice');

        if(!empty($con))
        {
            $this->db->where($con); 
        }
         if(!empty($con['plot_no']))
        {
            $this->db->like('plot_no',$con['plot_no'], 'before');
        }
        if(!empty($order))
        {
            $this->db->order_by($order_by,$order);
        }

      //echo $this->db->last_query();
     // exit;
        $query = $this->db->get();
    
        return $query->result();
    }


   function getRows1($params = array()){
        $this->db->select('*');
        $this->db->from($this->userTbl);
        
        //fetch data by conditions
        if(array_key_exists("conditions",$params)){
            foreach($params['conditions'] as $key => $value){
                $this->db->where($key,$value);
            }
        }
        
        if(array_key_exists("id",$params)){
            $this->db->where('id',$params['id']);
            $query = $this->db->get();
            $result = $query->row_array();
        }else{
            //set start and limit
            if(array_key_exists("start",$params) && array_key_exists("limit",$params)){
                $this->db->limit($params['limit'],$params['start']);
            }elseif(!array_key_exists("start",$params) && array_key_exists("limit",$params)){
                $this->db->limit($params['limit']);
            }
            
            if(array_key_exists("returnType",$params) && $params['returnType'] == 'count'){
                $result = $this->db->count_all_results();    
            }elseif(array_key_exists("returnType",$params) && $params['returnType'] == 'single'){
                $query = $this->db->get();
                $result = ($query->num_rows() > 0)?$query->row_array():false;
            }else{
                $query = $this->db->get();
                $result = ($query->num_rows() > 0)?$query->result_array():false;
            }
        }

        //return fetched data
        return $result;
    }


    public function insert($data){
        //add created and modified date if not exists
        if(!array_key_exists("created", $data)){
            $data['created'] = date("Y-m-d H:i:s");
        }
        if(!array_key_exists("modified", $data)){
            $data['modified'] = date("Y-m-d H:i:s");
        }
        
        //insert user data to users table
        $insert = $this->db->insert($this->userTbl, $data);
        
        //return the status
        return $insert?$this->db->insert_id():false;
    }
     
    public function insert_ContactUs($data){
        //add created and modified date if not exists
       /* if(!array_key_exists("created", $data)){
            $data['created'] = date("Y-m-d H:i:s");
        }
        if(!array_key_exists("modified", $data)){
            $data['modified'] = date("Y-m-d H:i:s");
        }
        */
        //insert user data to users table
        $insert = $this->db->insert('tbl_contact', $data);
        
        //return the status
        return $insert?$this->db->insert_id():false;
    }    
 

    /*
     * Update user data
     */
    public function update($data, $id){
        //add modified date if not exists
        if(!array_key_exists('modified', $data)){
            $data['modified'] = date("Y-m-d H:i:s");
        }
        
        //update user data in users table
        $update = $this->db->update($this->userTbl, $data, array('id'=>$id));
        
        //return the status
        return $update?true:false;
    }
    
    /*
     * Delete user data
     */
    public function delete($id){
        //update user from users table
        $delete = $this->db->delete('users',array('id'=>$id));
        //return the status
        return $delete?true:false;
    }

    public function get_enquiry()
    {
     $this->db->select('*');
     $this->db->from('tbl_enquiry');
     $res=$this->db->get();
     return $res->result();     

    }

    public function get_state_list()
    {
     $this->db->select('*');
     $this->db->from('tbl_state');
	 $this->db->where('delete_status',2);
     $res=$this->db->get();
     return $res->result();     
    }

    public function get_city_list($sid)
    {
     $this->db->select('*');
     $this->db->where('st_id',$sid);
     $this->db->from('tbl_city');
     $res=$this->db->get();
     //echo $this->db->last_query();
     //exit;
     return $res->result();     

    }
	public function get_doc_category($ct_id)
	{
     $this->db->select('*');
     $this->db->where('ct_id',$ct_id);
     $this->db->from('tbl_category_document');
     $res=$this->db->get();
     //echo $this->db->last_query();
     //exit;
     return $res->result();     

    }

    public function get_news_paper()
    {
     $this->db->select('*');
     $this->db->from('tbl_newspaper');
     $res=$this->db->get();
     return $res->result();     

    }

    public function get_public_notice($plot_no='',$khasraNo='',$news_id='',$colony_name='',$tehsil='',$town='',$state='',$city='')
    {
    
     $this->db->select('*');
     $this->db->from('tbl_e_public_notice');
     if(!empty($plot_no))
     {
        $this->db->like('plot_no',$plot_no,'both');
     }  
     if(!empty($khasraNo))
     {
        $this->db->like('khasra_no',$khasraNo,'both');
     }    
     if(!empty($news_id))
     {
        $this->db->like('news_id',$news_id,'match');
     }   
     if(!empty($colony_name))
     {
        $this->db->like('colony_name',$colony_name,'both');
     }  
     if(!empty($tehsil))
     {
        $this->db->like('tehsil',$tehsil,'both');
     }  
     if(!empty($town))
     {
        $this->db->like('town',$town,'both');
     }  
     if(!empty($state))
     {
        $this->db->like('state_id',$state,'match');
     }
     if(!empty($city))
     {
        $this->db->like('city_id',$city,'match');
     }  
     

     $res=$this->db->get();
     //echo $this->db->last_query();
     //exit;
     return $res->result();     

    }
    
    public function get_exact_public_notice($plot_no='',$khasraNo='',$news_id='',$colony_name='',$tehsil='',$town='',$state='',$city='')
    {
    
     $this->db->select('*');
     $this->db->from('tbl_e_public_notice');
     if(!empty($plot_no))
     {
        $this->db->where('plot_no',$plot_no);
     }  
     if(!empty($khasraNo))
     {
        $this->db->where('khasra_no',$khasraNo);
     }   
     if(!empty($news_id))
     {
        $this->db->where('news_id',$news_id);
     }  
     if(!empty($colony_name))
     {
        $this->db->where('colony_name',$colony_name);
     }  
     if(!empty($tehsil))
     {
        $this->db->where('tehsil',$tehsil);
     }   
     if(!empty($town))
     {
        $this->db->where('town',$town);
     } 
     if(!empty($state))
     {
        $this->db->where('state_id',$state);
     }
     if(!empty($city))
     {
        $this->db->where('city_id',$city);
     }  
     
     $res=$this->db->get();
     //echo $this->db->last_query();
     //exit;
     return $res->result();     

    }

   public function get_rera_notice($plot_no='',$khasraNo='',$rera_regno='',$colony_name='',$tehsil='',$town='', $project_name='',$state='',$city='')
    {
    
     $this->db->select('*');
     $this->db->from('tbl_e_rera');
     if(!empty($plot_no))
     {
        $this->db->like('plot_no',$plot_no,'both');
     }  
     if(!empty($khasraNo))
     {
        $this->db->like('khasra_no',$khasraNo,'both');
     }    
     if(!empty($colony_name))
     {
        $this->db->where('colony_name',$colony_name,'both');
     }  
     if(!empty($tehsil))
     {
        $this->db->where('tehsil',$tehsil,'both');
     }   
     if(!empty($town))
     {
        $this->db->where('town',$town,'both');
     } 
     if(!empty($rera_regno))
     {
        $this->db->where('rera_regno',$rera_regno,'both');
     }   
     if(!empty($project_name))
     {
        $this->db->where('name',$project_name,'both');
     } 
	 if(!empty($state))
     {
        $this->db->where('state_id',$state,'both');
     } 
	 if(!empty($city))
     {
        $this->db->where('city_id',$city,'both');
     } 

     $res=$this->db->get();
     //echo $this->db->last_query();
	 //die();
     return $res->result();     

    } 

    public function get_exact_rera_notice($plot_no='',$khasraNo='',$rera_regno='',$colony_name='',$tehsil='',$town='', $project_name='')
    {
    
     $this->db->select('*');
     $this->db->from('tbl_e_rera');
     if(!empty($plot_no))
     {
        $this->db->like('plot_no',$plot_no,'both');
     }  
     if(!empty($khasraNo))
     {
        $this->db->like('khasra_no',$khasraNo,'both');
     }    
     if(!empty($colony_name))
     {
        $this->db->where('colony_name',$colony_name,'both');
     }  
     if(!empty($tehsil))
     {
        $this->db->where('tehsil',$tehsil,'both');
     }   
     if(!empty($town))
     {
        $this->db->where('town',$town,'both');
     } 
     if(!empty($rera_regno))
     {
        $this->db->where('rera_regno',$rera_regno,'both');
     }   
     if(!empty($project_name))
     {
        $this->db->where('name',$project_name,'both');
     }   

     $res=$this->db->get();
    //echo $this->db->last_query();
    //exit;
     return $res->result();     

    }


    public function get_tncp_notices()
    {
     $this->db->select('*');
     $this->db->from('tbl_tncp');
     $res=$this->db->get();
     return $res->result();     

    }

    public function get_legal_services()
    {
     $this->db->select('*');
     $this->db->where('status','1');
     $this->db->from('tbl_legal_service');
     $res=$this->db->get();
     return $res->result();     

    }
	
	public function get_advocate()
    {
     $this->db->select('tm.*,ts.st_name as state_name,tc.name as city_name');
     //$this->db->where('status','1');
     $this->db->from('tbl_members tm');
     $this->db->join('tbl_state ts','ts.st_id=tm.state_id');
     $this->db->join('tbl_city tc','tc.cid=tm.city');
     
     $res=$this->db->get();
     return $res->result();     
	 

    }
    public function get_legal_services_cat($sid)
    {
     
     $this->db->select('*');
     $this->db->where('sid',$sid);     
     //$this->db->where('sid',$sid);
     //$this->db->where('status','1');
     //$this->db->where('d_status','2');
     $this->db->from('tbl_legal_service_cat');
     
     $res=$this->db->get();
     //echo $this->db->last_query();
     //exit;

     return $res->result();     

    }

    


}
?>