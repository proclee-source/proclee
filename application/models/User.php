<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class User extends CI_Model {

    public function __construct() {
        parent::__construct();
        
        // Load the database library
        $this->load->database();
        
        $this->tbl_user = 'tbl_user';
    }

    /*
     * Get rows from the users table
     */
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
     
//      public function get_auction_notice($plot_no='',$khasraNo='',$colony_name='',$tehsil='',$town='',$name='',$bank_name='',$state='',$city='',$from_date='',$to_date='',$address='')
//     {
//      $arr=explode(',',$plot_no);
//      $arr1=explode(',',$khasraNo);
	 
//      $this->db->select('*');
//      $this->db->from('tbl_auction_notice');
//      if(!empty($plot_no))
//      {  
//         for($i=0; $i< COUNT($arr);$i++)
//         {

//       if($i==0)
//       {
//        $this->db->where("FIND_IN_SET('$arr[$i]',plot_no)!=",0);
//       }else
//       {
//         $this->db->where("FIND_IN_SET('$arr[$i]',plot_no)!=",0);
//       }
     
    
//       }
        
//      }  
//      if(!empty($khasraNo))
//      {
//          for($i=0; $i< COUNT($arr1);$i++)
//         {

//       if($i==0)
//       {
//        $this->db->where("FIND_IN_SET('$arr1[$i]',khasra_no)!=",0);
//       }else
//       {
//         $this->db->where("FIND_IN_SET('$arr1[$i]',khasra_no)!=",0);
//       }
     
    
//       }
      
//      } 
//      if(!empty($tehsil))
//      {
//         $this->db->like('tehsil',$tehsil,'both');
//      }   
//      if(!empty($town))
//      {
//         $this->db->like('town',$town,'both');
//      } 
  
//      if(!empty($name))
//      {
//         $this->db->like('name',$name,'both');
//      } 
//      if(!empty($bank_name))
//      {
//         $this->db->like('bank_name',$bank_name,'both');
//      } 
//      if(!empty($state))
//      {
//         $this->db->where('state_id',$state);
//      } 
//      if(!empty($city))
//      {
//         $this->db->where('city_id',$city);
//      } 
     
//      if(!empty($address))
//      {
//         $this->db->like('address',$address,'both');
//      } 
//      if(!empty($from_date) && !empty($to_date))
//      {
//         $this->db->where('final_dateauction>=',$from_date);
//         $this->db->where('final_dateauction<=',$to_date);
//      } 
     
//      $res=$this->db->get();
//      //echo $this->db->last_query();
//      //exit;
//      return $res->result();     

//     } 

//     public function get_exact_auction_notice($plot_no='',$khasraNo='',$colony_name='',$tehsil='',$town='',$name='',$bank_name='',$state='',$city='',$from_date='',$to_date='',$address='')
//     {
    
//      $this->db->select('*');
//      $this->db->from('tbl_auction_notice');
//      if(!empty($plot_no))
//      {
//         $this->db->where('plot_no',$plot_no);
//      }  
//      if(!empty($khasraNo))
//      {
//         $this->db->where('khasra_no',$khasraNo);
//      }    
//      if(!empty($colony_name))
//      {
//         $this->db->where('colony_name',$colony_name);
//      }  
//      if(!empty($tehsil))
//      {
//         $this->db->where('tehsil',$tehsil);
//      }   
//      if(!empty($town))
//      {
//         $this->db->where('town',$town);
//      } 
//      if(!empty($name))
//      {
//         $this->db->where('name',$name);
//      }   
//      if(!empty($bank_name))
//      {
//         $this->db->where('bank_name',$bank_name);
//      }  
     
//      if(!empty($from_date) && !empty($to_date))
//      {
//         $this->db->where('final_dateauction>=',$from_date);
//         $this->db->where('final_dateauction<=',$to_date);
//      } 
//      if(!empty($state))
//      {
//         $this->db->where('state_id',$state);
//      } 
//      if(!empty($city))
//      {
//         $this->db->where('city_id',$city);
//      } 
//      if(!empty($address))
//      {
//         $this->db->like('address',$address,'match');
//      } 

//      $res=$this->db->get();
//    // echo $this->db->last_query();
//    // exit;
//      return $res->result();     

//     }
     
     public function get_court_notice($respondant='',$khasraNo='',$case_no='',$crn_no='',$court_name='',$colony_name='',$tehsil='',$town='',$petitioner='',$state='',$city='')
    {
     //$arr=explode(',',$plot_no);
     $arr1=explode(',',$khasraNo);
	 
     $this->db->select('*');
     $this->db->from('tbl_e_property_courtcase');
     
     if(!empty($khasraNo))
     {
         for($i=0; $i< COUNT($arr1);$i++)
        {

      if($i==0)
      {
       $this->db->where("FIND_IN_SET('$arr1[$i]',khasra_no)!=",0);
      }else
      {
        $this->db->where("FIND_IN_SET('$arr1[$i]',khasra_no)!=",0);
      }
     
    
      }
      
     }    
	 if(!empty($respondant))
     {
        $this->db->like('respondant',$respondant,'both');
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
     if(!empty($petitioner))
     {
        $this->db->like('name',$petitioner,'both');
     } 
     if(!empty($court_name))
     {
        $this->db->like('court_name',$court_name,'both');
     } 
    //  if(!empty($state))
    //  {
    //     $this->db->like('state_id',$state,'match');
    //  } 
    //  if(!empty($city))
    //  {
    //     $this->db->like('city_id',$city,'match');
    //  } 
    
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

    public function get_exact_court_notice($respondant='',$khasraNo='',$case_no='',$crn_no='',$court_name='',$colony_name='',$tehsil='',$town='',$petitioner='',$state='',$city='')
    {
    
     $this->db->select('*');
     $this->db->from('tbl_e_property_courtcase');
     if(!empty($respondant))
     {
        $this->db->where('respondant',$respondant);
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
     if(!empty($petitioner))
     {
        $this->db->where('name',$petitioner);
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

     public function get_tncp_notice($plot_no='',$khasraNo='',$colony_name='',$tehsil='',$town='',$project_name='',$state='',$city='',$project_address='')
    {
     $arr=explode(',',$plot_no);
     $arr1=explode(',',$khasraNo);
     $this->db->select('*');
     $this->db->from('tbl_tncp');
     if(!empty($plot_no))
     {  
        for($i=0; $i< COUNT($arr);$i++)
        {

      if($i==0)
      {
       $this->db->where("FIND_IN_SET('$arr[$i]',plot_no)!=",0);
      }else
      {
        $this->db->where("FIND_IN_SET('$arr[$i]',plot_no)!=",0);
      }
     
    
      }
        
     }  
     if(!empty($khasraNo))
     {
         for($i=0; $i< COUNT($arr1);$i++)
        {

      if($i==0)
      {
       $this->db->where("FIND_IN_SET('$arr1[$i]',khasra_no)!=",0);
      }else
      {
        $this->db->where("FIND_IN_SET('$arr1[$i]',khasra_no)!=",0);
      }
     
    
      }
      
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
      
     if(!empty($project_name))
     {
        $this->db->like('name',$project_name,'both');
     } 
	 if(!empty($state))
     {
        $this->db->where('state_id',$state);
     }  
	 if(!empty($city))
     {
        $this->db->where('city_id',$city);
     }  
	 if(!empty($project_address))
     {
        $this->db->like('address',$project_address,'both');
     } 
     //echo $this->db->last_query();
	 //die();
     $res=$this->db->get();
     
     return $res->result();     

    } 

    public function get_exact_tncp_notice($plot_no='',$khasraNo='',$colony_name='',$tehsil='',$town='',$project_name='',$state='',$city='',$project_address='')
    {
    
     $this->db->select('*');
     $this->db->from('tbl_tncp');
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
       
     if(!empty($project_name))
     {
        $this->db->where('name',$project_name);
     }   
	 if(!empty($state))
     {
        $this->db->where('state_id',$state);
     }  
	 if(!empty($city))
     {
        $this->db->where('city_id',$city);
     }  
	 if(!empty($project_address))
     {
        $this->db->where('name',$project_address);
     }  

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
     
     
    function getRows($params = array()){
        $this->db->select('*');
        $this->db->from($this->tbl_user);
        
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
        $this->db->from($this->tbl_user);
        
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
      //   if(!array_key_exists("created", $data)){
      //       $data['created'] = date("Y-m-d H:i:s");
      //   }
      //   if(!array_key_exists("modified", $data)){
      //       $data['modified'] = date("Y-m-d H:i:s");
      //   }
        
        //insert user data to users table
        $insert = $this->db->insert($this->tbl_user, $data);
        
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
        $update = $this->db->update($this->tbl_user, $data, array('id'=>$id));
        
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

public function get_news_paper($news_id = null, $name = null, $nt_status = null, $wordtype = 'exact')
{
    $this->db->select('news_id, name, nt_status, logo');
    $this->db->from('tbl_newspaper');

    if (!empty($news_id)) {
        $this->db->where('news_id', $news_id);
    }

    if (!empty($name)) {
        if ($wordtype == 'anyword') {
            $this->db->like('LOWER(name)', strtolower($name), 'both');
        } else {
            $this->db->where('LOWER(name)', strtolower($name));
        }
    }

    if (!is_null($nt_status)) {
        $this->db->where('nt_status', $nt_status);
    }

    $query = $this->db->get();
    log_message('debug', 'News Paper Query: ' . $this->db->last_query());
    
    $response = array();
    if ($query === FALSE) {
        $response['success'] = false;
        $response['status'] = 'Query failed: ' . $this->db->error()['message'];
        $response['data'] = [];
    } else {
        $response['success'] = true;
        $response['status'] = 'Query successful';
        $response['data'] = $query->result();
    }
    
    return $response;
}

    public function get_public_notice1($likecon){
      $this->db->select('*');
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
//       print_r($this->db->last_query());    
// die();
//    $this->db->getLastQuery()->getQuery();
   
      return $query->result();
   }

   

public function get_public_notice($plot_no = null, $khasra_no = null, $news_id = null, 
                                  $colony_name = null, $tehsil = null, $town = null, 
                                  $state_id = null, $city_id = null, $nt_id = null, $address = null, 
                                  $name = null, $from_date = null, $to_date = null, 
                                  $purpose = null, $per_page = null, $offset = null,
                                  $search_tag = null) 
                                  {
    // Base query with join
    $this->db->select('pn.*, n.name AS newspaper_name');
    $this->db->from('tbl_public_notice pn');
    $this->db->join('tbl_newspaper n', 'pn.news_id = n.news_id', 'left');

    // LIKE filters
    if (!empty($plot_no)) $this->db->like('LOWER(pn.plot_no)', strtolower($plot_no), 'both');
    if (!empty($khasra_no)) $this->db->like('LOWER(pn.khasra_no)', strtolower($khasra_no), 'both');
    if (!empty($news_id)) $this->db->like('pn.news_id', $news_id);
    if (!empty($colony_name)) $this->db->like('LOWER(pn.colony_name)', strtolower($colony_name), 'both');
    if (!empty($tehsil)) $this->db->like('LOWER(pn.tehsil)', strtolower($tehsil), 'both');
    if (!empty($town)) $this->db->like('LOWER(pn.town)', strtolower($town), 'both');
    if (!empty($state_id)) $this->db->where('pn.state_id', $state_id);
    if (!empty($city_id)) $this->db->where('pn.city_id', $city_id);
    if (!empty($nt_id)) $this->db->like('pn.nt_id', $nt_id);
    if (!empty($address)) $this->db->like('LOWER(pn.address)', strtolower($address), 'both');
    if (!empty($name)) $this->db->like('LOWER(pn.name)', strtolower($name), 'both');
    if (!empty($from_date)) $this->db->where('pn.date >=', $from_date);
    if (!empty($to_date)) $this->db->where('pn.date <=', $to_date);
    if (!empty($purpose) && strtolower($purpose) !== 'all') {
        $this->db->where('pn.purpose', $purpose);
    }

    // 🔍 Global Keyword Search (same structure as auction method)
    if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->like('LOWER(pn.plot_no)', $search_tag);
        $this->db->or_like('LOWER(pn.khasra_no)', $search_tag);
        $this->db->or_like('LOWER(pn.colony_name)', $search_tag);
        $this->db->or_like('LOWER(pn.tehsil)', $search_tag);
        $this->db->or_like('LOWER(pn.town)', $search_tag);
        $this->db->or_like('LOWER(pn.address)', $search_tag);
        $this->db->or_like('LOWER(pn.name)', $search_tag);
        $this->db->or_like('LOWER(n.name)', $search_tag); // newspaper
        $this->db->group_end();
    }

    // Clone for count before applying limit
    $count_builder = clone $this->db;

    // Pagination
    if ($per_page !== null && $offset !== null) {
        $this->db->limit($per_page, $offset);
    }

    // Execute main query
    $query = $this->db->get();
    if (!$query) {
        log_message('error', 'SQL ERROR in get_public_notice: ' . $this->db->error()['message']);
        log_message('error', 'FAILED QUERY: ' . $this->db->last_query());
        return ['data' => [], 'total' => 0];
    }

    $data = $query->result_array();

    // Total count (includes search filters)
    $total_records = $count_builder->count_all_results();

    return ['data' => $data, 'total' => $total_records];
}


public function get_exact_public_notice($plot_no = null, $khasra_no = null, $news_id = null, 
    $colony_name = null, $tehsil = null, $town = null, 
    $state_id = null, $city_id = null, $nt_id = null, $address = null, 
    $name = null, $from_date = null, $to_date = null, 
    $purpose = null, $per_page = null, $offset = null,
    $search_tag = null)
{
    // Base query
    $this->db->select('pn.*, n.name AS newspaper_name');
    $this->db->from('tbl_public_notice pn');
    $this->db->join('tbl_newspaper n', 'pn.news_id = n.news_id', 'left');

    // Exact filters
    if (!empty($plot_no)) $this->db->where('LOWER(pn.plot_no)', strtolower($plot_no));
    if (!empty($khasra_no)) $this->db->where('LOWER(pn.khasra_no)', strtolower($khasra_no));
    if (!empty($news_id)) $this->db->where('pn.news_id', $news_id);
    if (!empty($colony_name)) $this->db->where('LOWER(pn.colony_name)', strtolower($colony_name));
    if (!empty($tehsil)) $this->db->where('LOWER(pn.tehsil)', strtolower($tehsil));
    if (!empty($town)) $this->db->where('LOWER(pn.town)', strtolower($town));
    if (!empty($state_id)) $this->db->where('pn.state_id', $state_id);
    if (!empty($city_id)) $this->db->where('pn.city_id', $city_id);
    if (!empty($nt_id)) $this->db->where('pn.nt_id', $nt_id);
    if (!empty($address)) $this->db->where('LOWER(pn.address)', strtolower($address));
    if (!empty($name)) $this->db->where('LOWER(pn.name)', strtolower($name));
    if (!empty($from_date)) $this->db->where('pn.date >=', $from_date);
    if (!empty($to_date)) $this->db->where('pn.date <=', $to_date);
    if (!empty($purpose) && strtolower($purpose) !== 'all') {
        $this->db->where('pn.purpose', $purpose);
    }

    // EXACT match search_tag
    if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->where('LOWER(pn.plot_no)', $search_tag);
        $this->db->or_where('LOWER(pn.khasra_no)', $search_tag);
        $this->db->or_where('LOWER(pn.colony_name)', $search_tag);
        $this->db->or_where('LOWER(pn.tehsil)', $search_tag);
        $this->db->or_where('LOWER(pn.town)', $search_tag);
        $this->db->or_where('LOWER(pn.address)', $search_tag);
        $this->db->or_where('LOWER(pn.name)', $search_tag);
        $this->db->or_where('LOWER(n.name)', $search_tag);  // Newspaper exact match
        $this->db->group_end();
    }

    // Clone builder for total count BEFORE limit
    $count_builder = clone $this->db;

    // Pagination
    if ($per_page !== null && $offset !== null) {
        $this->db->limit($per_page, $offset);
    }

    // Execute
    $query = $this->db->get();
    if (!$query) {
        log_message('error', 'SQL ERROR in get_exact_public_notice: ' . $this->db->error()['message']);
        log_message('error', 'FAILED QUERY: ' . $this->db->last_query());
        return ['data' => [], 'total' => 0];
    }

    $data = $query->result_array();

    // Count total
    $total_records = $count_builder->count_all_results();

    return ['data' => $data, 'total' => $total_records];
}




   public function get_rera_notice($plot_no='',$khasraNo='',$rera_regno='',$colony_name='',$tehsil='',$town='',$project_name='',$state='',$city='',$address='')
    {
     $arr=explode(',',$plot_no);
     $arr1=explode(',',$khasraNo); 
     $this->db->select('*');
     $this->db->from('tbl_rera');
     if(!empty($plot_no))
     {  
        for($i=0; $i< COUNT($arr);$i++)
        {

      if($i==0)
      {
       $this->db->where("FIND_IN_SET('$arr[$i]',plot_no)!=",0);
      }else
      {
        $this->db->where("FIND_IN_SET('$arr[$i]',plot_no)!=",0);
      }
     
    
      }
        
     }  
     if(!empty($khasraNo))
     {
         for($i=0; $i< COUNT($arr1);$i++)
        {

      if($i==0)
      {
       $this->db->where("FIND_IN_SET('$arr1[$i]',khasra_no)!=",0);
      }else
      {
        $this->db->where("FIND_IN_SET('$arr1[$i]',khasra_no)!=",0);
      }
     
    
      }
      
     }    
     if(!empty($colony_name))
     {
		//$this->db->like('colony_name', $colony_name . ',', 'after');
        //$this->db->or_like('colony_name', ',' . $colony_name . ',');
        //$this->db->or_like('colony_name', ',' . $colony_name, 'before'); 
		 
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
     if(!empty($rera_regno))
     {
        $this->db->like('rera_regno',$rera_regno,'both');
     }   
     if(!empty($project_name))
     {
        $this->db->like('name',$project_name,'both');
     } 
     if(!empty($state))
     {
        $this->db->like('state_id',$state);
     } 
     if(!empty($city))
     {
        $this->db->like('city_id',$city);
     } 
	 if(!empty($address))
     {
        $this->db->like('address',$address,'both');
     } 

     $res=$this->db->get();
     //echo $this->db->last_query();
     //die();
     return $res->result();     

    } 

    public function get_exact_rera_notice($plot_no='',$khasraNo='',$rera_regno='',$colony_name='',$tehsil='',$town='',$project_name='',$state='',$city='',$address='')
    {
    
     $this->db->select('*');
     $this->db->from('tbl_rera');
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
     if(!empty($rera_regno))
     {
        $this->db->where('rera_regno',$rera_regno);
     }   
     if(!empty($project_name))
     {
        $this->db->where('name',$project_name);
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
        $this->db->where('address',$address);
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
    $this->db->select('tm.*, ts.st_name as state_name, tc.name as city_name');
    $this->db->from('tbl_members tm');
    $this->db->join('tbl_state ts', 'ts.st_id = tm.state_id');
    $this->db->join('tbl_city tc', 'tc.cid = tm.city');
    
    $res = $this->db->get();
    log_message('debug', 'Advocate Query: ' . $this->db->last_query());
    
    $response = array();
    if ($res === FALSE) {
        $response['success'] = false;
        $response['status'] = 'Query failed: ' . $this->db->error()['message'];
        $response['data'] = [];
    } else {
        $response['success'] = true;
        $response['status'] = 'Query successful';
        $response['data'] = $res->result();
    }
    
    return $response;
}

public function get_advocate_by_city($city)
{
    $this->db->select('tm.*, ts.st_name as state_name, tc.name as city_name');
    $this->db->where('city', $city);
    $this->db->from('tbl_members tm');
    $this->db->join('tbl_state ts', 'ts.st_id = tm.state_id');
    $this->db->join('tbl_city tc', 'tc.cid = tm.city');
    
    $res = $this->db->get();
    log_message('debug', 'Advocate By City Query: ' . $this->db->last_query());
    
    $response = array();
    if ($res === FALSE) {
        $response['success'] = false;
        $response['status'] = 'Query failed: ' . $this->db->error()['message'];
        $response['data'] = [];
    } else {
        $response['success'] = true;
        $response['status'] = 'Query successful';
        $response['data'] = $res->result();
    }
    
    return $response;
}

public function get_legal_services_cat($sid)
{
    $this->db->select('*');
    $this->db->where('sid', $sid);
    $this->db->from('tbl_legal_service_cat');
    
    $res = $this->db->get();
    log_message('debug', 'Legal Services Cat Query: ' . $this->db->last_query());
    
    $response = array();
    if ($res === FALSE) {
        $response['success'] = false;
        $response['status'] = 'Query failed: ' . $this->db->error()['message'];
        $response['data'] = [];
    } else {
        $response['success'] = true;
        $response['status'] = 'Query successful';
        $response['data'] = $res->result();
    }
    
    return $response;
}

public function get_property_news($title='', $news_id='', $city='')
{
    $this->db->select('ten.*, tn.name as news_id_name, tc.name as city_name');
    $this->db->from('tbl_property_news ten');
    $this->db->join('tbl_newspaper tn', 'tn.news_id = ten.news_id', 'left');
    $this->db->join('tbl_city tc', 'tc.cid = ten.city_id', 'left');
    $this->db->where('ten.pn_status', '1');
    $this->db->where('ten.del_status', '2');
    $this->db->where('tc.delete_status', '2');

    if (!empty($title)) {
        $this->db->like('ten.title', $title, 'both');
    }
    if (!empty($news_id)) {
        $this->db->like('ten.news_id', $news_id, 'match');
    }
    if (!empty($city)) {
        $this->db->like('tc.name', $city, 'both');
    }

    $res = $this->db->get();
    log_message('debug', 'Property News Query: ' . $this->db->last_query());
    
    $response = array();
    if ($res === FALSE) {
        $response['success'] = false;
        $response['status'] = 'Query failed: ' . $this->db->error()['message'];
        $response['data'] = [];
    } else {
        $response['success'] = true;
        $response['status'] = 'Query successful';
        $response['data'] = $res->result();
    }
    
    return $response;
}

public function get_exact_property_news($title='', $news_id='', $city='')
{
    $this->db->select('ten.*, tn.name as news_id_name, tc.name as city_name');
    $this->db->from('tbl_property_news ten');
    $this->db->join('tbl_newspaper tn', 'tn.news_id = ten.news_id', 'left');
    $this->db->join('tbl_city tc', 'tc.cid = ten.city_id', 'left');
    $this->db->where('ten.pn_status', '1');
    $this->db->where('ten.del_status', '2');
    $this->db->where('tc.delete_status', '2');

    if (!empty($title)) {
        $this->db->where('ten.title', $title);
    }
    if (!empty($news_id)) {
        $this->db->where('ten.news_id', $news_id);
    }
    if (!empty($city)) {
        $this->db->where('tc.name', $city);
    }

    $res = $this->db->get();
    log_message('debug', 'Exact Property News Query: ' . $this->db->last_query());
    
    $response = array();
    if ($res === FALSE) {
        $response['success'] = false;
        $response['status'] = 'Query failed: ' . $this->db->error()['message'];
        $response['data'] = [];
    } else {
        $response['success'] = true;
        $response['status'] = 'Query successful';
        $response['data'] = $res->result();
    }
    
    return $response;
}

public function get_legal_service_cat($sid='', $title='')
{
    $this->db->select('ten.*');
    $this->db->from('tbl_legal_service_cat ten');
    $this->db->where('ten.status', '1');
    $this->db->where('ten.d_status', '2');

    if (!empty($sid)) {
        $this->db->like('ten.sid', $sid, 'match');
    }
    if (!empty($title)) {
        $this->db->like('ten.title', $title, 'both');
    }

    $res = $this->db->get();
    log_message('debug', 'Legal Service Cat Query: ' . $this->db->last_query());
    
    $response = array();
    if ($res === FALSE) {
        $response['success'] = false;
        $response['status'] = 'Query failed: ' . $this->db->error()['message'];
        $response['data'] = [];
    } else {
        $response['success'] = true;
        $response['status'] = 'Query successful';
        $response['data'] = $res->result();
    }
    
    return $response;
}

public function get_exact_legal_service_cat($sid='', $title='')
{
    $this->db->select('ten.*');
    $this->db->from('tbl_legal_service_cat ten');
    $this->db->where('ten.status', '1');
    $this->db->where('ten.d_status', '2');

    if (!empty($sid)) {
        $this->db->where('ten.sid', $sid);
    }
    if (!empty($title)) {
        $this->db->where('ten.title', $title);
    }

    $res = $this->db->get();
    log_message('debug', 'Exact Legal Service Cat Query: ' . $this->db->last_query());
    
    $response = array();
    if ($res === FALSE) {
        $response['success'] = false;
        $response['status'] = 'Query failed: ' . $this->db->error()['message'];
        $response['data'] = [];
    } else {
        $response['success'] = true;
        $response['status'] = 'Query successful';
        $response['data'] = $res->result();
    }
    
    return $response;
}


//***************************** */ USERS PROFILE DATA ************************************


 public function get_user($city_id='',$name='',$email='',$id='')
    {
        $this->db->select('ten.id, ten.name, ten.city_id, ten.state_id, ten.email, ten.phone, ten.status, ten.created_at, ten.updated_at, tc.name as city_name, ts.st_name as state_name');
        $this->db->from('tbl_user ten');
        $this->db->join('tbl_city tc', 'tc.cid = ten.city_id', 'left');
        $this->db->join('tbl_state ts', 'ts.st_id = ten.state_id', 'left');
        $this->db->where('ten.status', '1');
        $this->db->where('tc.delete_status', '2');
        $this->db->where('ts.delete_status', '2');

        if (!empty($city_id)) {
            $this->db->like('ten.city_id', $city_id, 'match');
        }
        if (!empty($name)) {
            $this->db->like('ten.name', $name, 'both');
        }
        if (!empty($email)) {
            $this->db->like('ten.email', $email, 'both');
        }
        if (!empty($id)) {
            $this->db->like('ten.id', $id, 'both');
        }
        $res = $this->db->get();
        log_message('debug', 'User Query: ' . $this->db->last_query());
        return $res->result();
    }

    public function get_exact_user($city_id='',$name='',$email='',$id='')
    {
        $this->db->select('ten.id, ten.name, ten.city_id, ten.state_id, ten.email, ten.phone, ten.status, ten.created_at, ten.updated_at, tc.name as city_name, ts.st_name as state_name');
        $this->db->from('tbl_user ten');
        $this->db->join('tbl_city tc', 'tc.cid = ten.city_id', 'left');
        $this->db->join('tbl_state ts', 'ts.st_id = ten.state_id', 'left');
        $this->db->where('ten.status', '1');
        $this->db->where('tc.delete_status', '2');
        $this->db->where('ts.delete_status', '2');

        if (!empty($city_id)) {
            $this->db->where('ten.city_id', $city_id);
        }
        if (!empty($name)) {
            $this->db->where('ten.name', $name);
        }
        if (!empty($email)) {
            $this->db->where('ten.email', $email);
        }
        if (!empty($id)) {
            $this->db->where('ten.id', $id);
        }

        $res = $this->db->get();
        log_message('debug', 'Exact User Query: ' . $this->db->last_query());
        return $res->result();
    }
//***************************** */ SUBSCRIPTION DATA ************************************

     public function get_subscription($user_id='',$plan_id='',$status='')
    {
        $this->db->select('s.id, s.user_id, s.plan_id, s.razorpay_subscription_id, s.status, s.current_start, s.current_end, s.created_at, s.updated_at, s.free_payment_limit, s.free_payment_used, s.free_certificate_limit, s.free_certificate_used, u.name as user_name, u.email as user_email, p.name as plan_name, p.price as plan_price, p.currency as plan_currency, p.interval as plan_interval');
        $this->db->from('subscriptions s');
        $this->db->join('tbl_user u', 'u.id = s.user_id', 'left');
        $this->db->join('plans p', 'p.id = s.plan_id', 'left');
        // $this->db->where('s.status', 'active');
        $this->db->where('u.status', '1');

         if (!empty($user_id)) {
            $this->db->where('s.user_id', $user_id);
        }
        if (!empty($plan_id)) {
            $this->db->where('s.plan_id', $plan_id);
        }
        if (!empty($status)) {
            $this->db->where('s.status', $status);
        }

        $res = $this->db->get();
        log_message('debug', 'Subscription Query: ' . $this->db->last_query());
        return $res->result();
    }

    public function get_exact_subscription($user_id='',$plan_id='',$status='')
    {
        $this->db->select('s.id, s.user_id, s.plan_id, s.razorpay_subscription_id, s.status, s.current_start, s.current_end, s.created_at, s.updated_at, s.free_payment_limit, s.free_payment_used, s.free_certificate_limit, s.free_certificate_used, u.name as user_name, u.email as user_email, p.name as plan_name, p.price as plan_price, p.currency as plan_currency, p.interval as plan_interval');
        $this->db->from('subscriptions s');
        $this->db->join('tbl_user u', 'u.id = s.user_id', 'left');
        $this->db->join('plans p', 'p.id = s.plan_id', 'left');
        // $this->db->where('s.status', 'active');
        $this->db->where('u.status', '1');

        if (!empty($user_id)) {
            $this->db->where('s.user_id', $user_id);
        }
        if (!empty($plan_id)) {
            $this->db->where('s.plan_id', $plan_id);
        }
        if (!empty($status)) {
            $this->db->where('s.status', $status);
        }

        $res = $this->db->get();
        log_message('debug', 'Exact Subscription Query: ' . $this->db->last_query());
        return $res->result();
    }
//***************************** */ PROPERTY CERTIFICATE DATA ************************************

     public function get_certificate($user_id='',$certificate_no='')
    {
        $this->db->select('pc.id, pc.user_id, pc.certificate_no, pc.uname, pc.plot_no, pc.sel_address, pc.created_at, pc.certificate_status, pc.payment_id, pc.order_id, pc.certificate_last_chars, u.name as user_name, u.email as user_email');
        $this->db->from('property_certificate pc');
        $this->db->join('tbl_user u', 'u.id = pc.user_id', 'left');
        $this->db->where('u.status', '1');

        if (!empty($user_id)) {
            $this->db->like('pc.user_id', $user_id, 'match');
        }
        if (!empty($certificate_no)) {
            $this->db->like('pc.certificate_no', $certificate_no, 'both');
        }
    //      if ($certificate_status !== '' && $certificate_status !== null) {
    //     $this->db->where('pc.certificate_status', (int)$certificate_status);
    // }

        $this->db->order_by('pc.created_at', 'DESC');

        $res = $this->db->get();
        log_message('debug', 'Certificate Query: ' . $this->db->last_query());
        return $res->result();
    }

public function get_exact_certificate($user_id = '', $certificate_no = '')
{
    $this->db->select('pc.id, pc.user_id, pc.certificate_no, pc.uname, pc.plot_no, pc.sel_address, 
                       pc.created_at, pc.certificate_status, pc.payment_id, pc.order_id, 
                       pc.certificate_last_chars, u.name as user_name, u.email as user_email');
    $this->db->from('property_certificate pc');
    $this->db->join('tbl_user u', 'u.id = pc.user_id', 'left');
    $this->db->where('u.status', '1');

    if (!empty($user_id)) {
        $this->db->where('pc.user_id', $user_id);
    }
    if (!empty($certificate_no)) {
        $this->db->where('pc.certificate_no', $certificate_no);


    }
        $this->db->order_by('pc.created_at', 'DESC');
    
    //  if ($certificate_status !== '' && $certificate_status !== null) {
    //     $this->db->where('pc.certificate_status', (int)$certificate_status);
    // }
    $res = $this->db->get();
    log_message('debug', 'Exact Certificate Query: ' . $this->db->last_query());
    return $res->result();
}

//***************************** */ INDIVIDUAL CERTIFICATE DATA ************************************

    public function get_user_certificate($user_id='',$certificate_type='',$certificate_name='')
    {
        $this->db->select('uc.id, uc.user_id, uc.certificate_type, uc.certificate_name, uc.file_path, uc.created_at, uc.user_email, uc.user_name, uc.report_id, uc.user_input, uc.property_address, uc.plot_no, u.name as tbl_user_name, u.email as tbl_user_email');
        $this->db->from('user_certificates uc');
        $this->db->join('tbl_user u', 'u.id = uc.user_id', 'left');
        $this->db->where('u.status', '1');

        if (!empty($user_id)) {
            $this->db->like('uc.user_id', $user_id, 'match');
        }
        if (!empty($certificate_type)) {
            $this->db->like('LOWER(uc.certificate_type)', strtolower($certificate_type), 'both');
        }
        if (!empty($certificate_name)) {
            $this->db->like('LOWER(uc.certificate_name)', strtolower($certificate_name), 'both');
        }

        $this->db->order_by('uc.created_at', 'DESC');


        $res = $this->db->get();
        log_message('debug', 'User Certificate Query: ' . $this->db->last_query());
        return $res->result();
    }

    public function get_exact_user_certificate($user_id='',$certificate_type='',$certificate_name='')
    {
        $this->db->select('uc.id, uc.user_id, uc.certificate_type, uc.certificate_name, uc.file_path, uc.created_at, uc.user_email, uc.user_name, uc.report_id, uc.user_input, uc.property_address, uc.plot_no, u.name as tbl_user_name, u.email as tbl_user_email');
        $this->db->from('user_certificates uc');
        $this->db->join('tbl_user u', 'u.id = uc.user_id', 'left');
        $this->db->where('u.status', '1');

        if (!empty($user_id)) {
            $this->db->where('uc.user_id', $user_id);
        }
        if (!empty($certificate_type)) {
            $this->db->where('LOWER(uc.certificate_type)', strtolower($certificate_type));
        }
        if (!empty($certificate_name)) {
            $this->db->where('LOWER(uc.certificate_name)', strtolower($certificate_name));
        }

        $this->db->order_by('uc.created_at', 'DESC');

        $res = $this->db->get();
        log_message('debug', 'Exact User Certificate Query: ' . $this->db->last_query());
        return $res->result();
    }
    
 public function get_rera($name = '', $plot_no = '', $khasra_no = '', $colony_name = '', $town = '', $tehsil = '', $rera_regno = '', $state_id = '', $city_id = '', $address = '', $per_page = null, $offset = null, $search_tag = null) {
        // Count total records (without limit)
        $this->db->from('tbl_rera');
        $this->db->join('tbl_state ts', 'ts.st_id = tbl_rera.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = tbl_rera.city_id', 'left');

        // Apply LIKE filters for anyword search
        if (!empty($name)) {
            $this->db->like('LOWER(tbl_rera.name)', strtolower($name), 'both');
        }
        if (!empty($plot_no)) {
            $this->db->like('LOWER(tbl_rera.plot_no)', strtolower($plot_no), 'both');
        }
        if (!empty($khasra_no)) {
            $this->db->like('LOWER(tbl_rera.khasra_no)', strtolower($khasra_no), 'both');
        }
        if (!empty($colony_name)) {
            $this->db->like('LOWER(tbl_rera.colony_name)', strtolower($colony_name), 'both');
        }
        if (!empty($town)) {
            $this->db->like('LOWER(tbl_rera.town)', strtolower($town), 'both');
        }
        if (!empty($tehsil)) {
            $this->db->like('LOWER(tbl_rera.tehsil)', strtolower($tehsil), 'both');
        }
        if (!empty($rera_regno)) {
            $this->db->like('LOWER(tbl_rera.rera_regno)', strtolower($rera_regno), 'both');
        }
        if (!empty($state_id)) {
            $this->db->where('tbl_rera.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('tbl_rera.city_id', $city_id);
        }
        if (!empty($address)) {
            $this->db->like('LOWER(tbl_rera.address)', strtolower($address), 'both');
        }

          if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->like('LOWER(tbl_rera.name)', $search_tag);
        $this->db->or_like('LOWER(tbl_rera.plot_no)', $search_tag);
        $this->db->or_like('LOWER(tbl_rera.khasra_no)', $search_tag);
        $this->db->or_like('LOWER(tbl_rera.colony_name)', $search_tag);
        $this->db->or_like('LOWER(tbl_rera.town)', $search_tag);
        $this->db->or_like('LOWER(tbl_rera.tehsil)', $search_tag);
        $this->db->or_like('LOWER(tbl_rera.rera_regno)', $search_tag);
        $this->db->or_like('LOWER(tbl_rera.address)', $search_tag);
        $this->db->or_like('LOWER(ts.st_name)', $search_tag);
        $this->db->or_like('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }
        $total_records = $this->db->count_all_results();

        // Fetch paginated data
        $this->db->select('tbl_rera.*, ts.st_name as state_name, tc.name as city_name');
        $this->db->from('tbl_rera');
        $this->db->join('tbl_state ts', 'ts.st_id = tbl_rera.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = tbl_rera.city_id', 'left');

        // Reapply LIKE filters
        if (!empty($name)) {
            $this->db->like('LOWER(tbl_rera.name)', strtolower($name), 'both');
        }
        if (!empty($plot_no)) {
            $this->db->like('LOWER(tbl_rera.plot_no)', strtolower($plot_no), 'both');
        }
        if (!empty($khasra_no)) {
            $this->db->like('LOWER(tbl_rera.khasra_no)', strtolower($khasra_no), 'both');
        }
        if (!empty($colony_name)) {
            $this->db->like('LOWER(tbl_rera.colony_name)', strtolower($colony_name), 'both');
        }
        if (!empty($town)) {
            $this->db->like('LOWER(tbl_rera.town)', strtolower($town), 'both');
        }
        if (!empty($tehsil)) {
            $this->db->like('LOWER(tbl_rera.tehsil)', strtolower($tehsil), 'both');
        }
        if (!empty($rera_regno)) {
            $this->db->like('LOWER(tbl_rera.rera_regno)', strtolower($rera_regno), 'both');
        }
        if (!empty($state_id)) {
            $this->db->where('tbl_rera.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('tbl_rera.city_id', $city_id);
        }
        if (!empty($address)) {
            $this->db->like('LOWER(tbl_rera.address)', strtolower($address), 'both');
        }



          if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->like('LOWER(tbl_rera.name)', $search_tag);
        $this->db->or_like('LOWER(tbl_rera.plot_no)', $search_tag);
        $this->db->or_like('LOWER(tbl_rera.khasra_no)', $search_tag);
        $this->db->or_like('LOWER(tbl_rera.colony_name)', $search_tag);
        $this->db->or_like('LOWER(tbl_rera.town)', $search_tag);
        $this->db->or_like('LOWER(tbl_rera.tehsil)', $search_tag);
        $this->db->or_like('LOWER(tbl_rera.rera_regno)', $search_tag);
        $this->db->or_like('LOWER(tbl_rera.address)', $search_tag);
        $this->db->or_like('LOWER(ts.st_name)', $search_tag);
        $this->db->or_like('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }

        if ($per_page !== null && $offset !== null) {
            $this->db->limit($per_page, $offset);
        }

        $data = $this->db->get()->result_array();
        log_message('debug', 'RERA Query: ' . $this->db->last_query());

        return [
            'data' => $data,
            'total' => $total_records
        ];
    }

    public function get_exact_rera($name = '', $plot_no = '', $khasra_no = '', $colony_name = '', $town = '', $tehsil = '', $rera_regno = '', $state_id = '', $city_id = '', $address = '', $per_page = null, $offset = null, $search_tag = null) {
        // Count total records (without limit)
        $this->db->from('tbl_rera');
        $this->db->join('tbl_state ts', 'ts.st_id = tbl_rera.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = tbl_rera.city_id', 'left');

        // Apply exact match filters
        if (!empty($name)) {
            $this->db->where('LOWER(tbl_rera.name)', strtolower($name));
        }
        if (!empty($plot_no)) {
            $this->db->where('LOWER(tbl_rera.plot_no)', strtolower($plot_no));
        }
        if (!empty($khasra_no)) {
            $this->db->where('LOWER(tbl_rera.khasra_no)', strtolower($khasra_no));
        }
        if (!empty($colony_name)) {
            $this->db->where('LOWER(tbl_rera.colony_name)', strtolower($colony_name));
        }
        if (!empty($town)) {
            $this->db->where('LOWER(tbl_rera.town)', strtolower($town));
        }
        if (!empty($tehsil)) {
            $this->db->where('LOWER(tbl_rera.tehsil)', strtolower($tehsil));
        }
        if (!empty($rera_regno)) {
            $this->db->where('LOWER(tbl_rera.rera_regno)', strtolower($rera_regno));
        }
        if (!empty($state_id)) {
            $this->db->where('tbl_rera.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('tbl_rera.city_id', $city_id);
        }
        if (!empty($address)) {
            $this->db->where('LOWER(tbl_rera.address)', strtolower($address));
        }


        if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->where('LOWER(tbl_rera.name)', $search_tag);
        $this->db->or_where('LOWER(tbl_rera.plot_no)', $search_tag);
        $this->db->or_where('LOWER(tbl_rera.khasra_no)', $search_tag);
        $this->db->or_where('LOWER(tbl_rera.colony_name)', $search_tag);
        $this->db->or_where('LOWER(tbl_rera.town)', $search_tag);
        $this->db->or_where('LOWER(tbl_rera.tehsil)', $search_tag);
        $this->db->or_where('LOWER(tbl_rera.rera_regno)', $search_tag);
        $this->db->or_where('LOWER(tbl_rera.address)', $search_tag);
        $this->db->or_where('LOWER(ts.st_name)', $search_tag);
        $this->db->or_where('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }


        $total_records = $this->db->count_all_results();

        // Fetch paginated data
        $this->db->select('tbl_rera.*, ts.st_name as state_name, tc.name as city_name');
        $this->db->from('tbl_rera');
        $this->db->join('tbl_state ts', 'ts.st_id = tbl_rera.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = tbl_rera.city_id', 'left');

        // Reapply exact match filters
        if (!empty($name)) {
            $this->db->where('LOWER(tbl_rera.name)', strtolower($name));
        }
        if (!empty($plot_no)) {
            $this->db->where('LOWER(tbl_rera.plot_no)', strtolower($plot_no));
        }
        if (!empty($khasra_no)) {
            $this->db->where('LOWER(tbl_rera.khasra_no)', strtolower($khasra_no));
        }
        if (!empty($colony_name)) {
            $this->db->where('LOWER(tbl_rera.colony_name)', strtolower($colony_name));
        }
        if (!empty($town)) {
            $this->db->where('LOWER(tbl_rera.town)', strtolower($town));
        }
        if (!empty($tehsil)) {
            $this->db->where('LOWER(tbl_rera.tehsil)', strtolower($tehsil));
        }
        if (!empty($rera_regno)) {
            $this->db->where('LOWER(tbl_rera.rera_regno)', strtolower($rera_regno));
        }
        if (!empty($state_id)) {
            $this->db->where('tbl_rera.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('tbl_rera.city_id', $city_id);
        }
        if (!empty($address)) {
            $this->db->where('LOWER(tbl_rera.address)', strtolower($address));
        }


        if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->where('LOWER(tbl_rera.name)', $search_tag);
        $this->db->or_where('LOWER(tbl_rera.plot_no)', $search_tag);
        $this->db->or_where('LOWER(tbl_rera.khasra_no)', $search_tag);
        $this->db->or_where('LOWER(tbl_rera.colony_name)', $search_tag);
        $this->db->or_where('LOWER(tbl_rera.town)', $search_tag);
        $this->db->or_where('LOWER(tbl_rera.tehsil)', $search_tag);
        $this->db->or_where('LOWER(tbl_rera.rera_regno)', $search_tag);
        $this->db->or_where('LOWER(tbl_rera.address)', $search_tag);
        $this->db->or_where('LOWER(ts.st_name)', $search_tag);
        $this->db->or_where('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }
        if ($per_page !== null && $offset !== null) {
            $this->db->limit($per_page, $offset);
        }

        $data = $this->db->get()->result_array();
        log_message('debug', 'Exact RERA Query: ' . $this->db->last_query());

        return [
            'data' => $data,
            'total' => $total_records
        ];
    }

public function get_courtcase(
    $khasra_no = '', $petitioner = '', $respondant = '', $property_address = '', 
    $case_no = '', $crn_no = '', $court_name = '', $town = '', $tehsil = '', 
    $state_id = '', $city_id = '', $per_page = null, $offset = null, $search_tag = null
) {
    // Common WHERE clauses
    $base_conditions = [
        'pc.pn_status' => '1',
        'pc.delete_status' => 1,
        'ts.delete_status' => '2',
        'tc.delete_status' => '2'
    ];

    // Count total records
    $this->db->from('tbl_property_courtcase pc');
    $this->db->join('tbl_state ts', 'ts.st_id = pc.state_id', 'left');
    $this->db->join('tbl_city tc', 'tc.cid = pc.city_id', 'left');
    $this->db->where($base_conditions);

    // Apply individual LIKE filters
    if (!empty($khasra_no)) $this->db->like('LOWER(pc.khasra_no)', strtolower($khasra_no));
    if (!empty($petitioner)) $this->db->like('LOWER(pc.name)', strtolower($petitioner));
    if (!empty($respondant)) $this->db->like('LOWER(pc.respondant)', strtolower($respondant));
    if (!empty($property_address)) $this->db->like('LOWER(pc.property_address)', strtolower($property_address));
    if (!empty($case_no)) $this->db->like('LOWER(pc.case_no)', strtolower($case_no));
    if (!empty($crn_no)) $this->db->like('LOWER(pc.crn_no)', strtolower($crn_no));
    if (!empty($court_name)) $this->db->like('LOWER(pc.court_name)', strtolower($court_name));
    if (!empty($town)) $this->db->like('LOWER(pc.town)', strtolower($town));
    if (!empty($tehsil)) $this->db->like('LOWER(pc.tehsil)', strtolower($tehsil));
    if (!empty($state_id)) $this->db->where('pc.state_id', $state_id);
    if (!empty($city_id)) $this->db->where('pc.city_id', $city_id);

    // ✅ Add Search Tag (combined keyword search)
    if (!empty($search_tag)) {
        $search_tag = strtolower(trim($search_tag));
        $this->db->group_start();
        $this->db->like('LOWER(pc.khasra_no)', $search_tag);
        $this->db->or_like('LOWER(pc.name)', $search_tag);
        $this->db->or_like('LOWER(pc.respondant)', $search_tag);
        $this->db->or_like('LOWER(pc.property_address)', $search_tag);
        $this->db->or_like('LOWER(pc.case_no)', $search_tag);
        $this->db->or_like('LOWER(pc.crn_no)', $search_tag);
        $this->db->or_like('LOWER(pc.court_name)', $search_tag);
        $this->db->or_like('LOWER(pc.town)', $search_tag);
        $this->db->or_like('LOWER(pc.tehsil)', $search_tag);
        $this->db->or_like('LOWER(ts.st_name)', $search_tag); // state name
        $this->db->or_like('LOWER(tc.name)', $search_tag);    // city name
        $this->db->group_end();
    }

    $total_records = $this->db->count_all_results();

    // Fetch paginated data
    $this->db->select('pc.*, ts.st_name as state_name, tc.name as city_name');
    $this->db->from('tbl_property_courtcase pc');
    $this->db->join('tbl_state ts', 'ts.st_id = pc.state_id', 'left');
    $this->db->join('tbl_city tc', 'tc.cid = pc.city_id', 'left');
    $this->db->where($base_conditions);

    // Reapply same filters for actual data query
    if (!empty($khasra_no)) $this->db->like('LOWER(pc.khasra_no)', strtolower($khasra_no));
    if (!empty($petitioner)) $this->db->like('LOWER(pc.name)', strtolower($petitioner));
    if (!empty($respondant)) $this->db->like('LOWER(pc.respondant)', strtolower($respondant));
    if (!empty($property_address)) $this->db->like('LOWER(pc.property_address)', strtolower($property_address));
    if (!empty($case_no)) $this->db->like('LOWER(pc.case_no)', strtolower($case_no));
    if (!empty($crn_no)) $this->db->like('LOWER(pc.crn_no)', strtolower($crn_no));
    if (!empty($court_name)) $this->db->like('LOWER(pc.court_name)', strtolower($court_name));
    if (!empty($town)) $this->db->like('LOWER(pc.town)', strtolower($town));
    if (!empty($tehsil)) $this->db->like('LOWER(pc.tehsil)', strtolower($tehsil));
    if (!empty($state_id)) $this->db->where('pc.state_id', $state_id);
    if (!empty($city_id)) $this->db->where('pc.city_id', $city_id);

    // ✅ Reapply search tag for paginated result set
    if (!empty($search_tag)) {
        $this->db->group_start();
        $this->db->like('LOWER(pc.khasra_no)', $search_tag);
        $this->db->or_like('LOWER(pc.name)', $search_tag);
        $this->db->or_like('LOWER(pc.respondant)', $search_tag);
        $this->db->or_like('LOWER(pc.property_address)', $search_tag);
        $this->db->or_like('LOWER(pc.case_no)', $search_tag);
        $this->db->or_like('LOWER(pc.crn_no)', $search_tag);
        $this->db->or_like('LOWER(pc.court_name)', $search_tag);
        $this->db->or_like('LOWER(pc.town)', $search_tag);
        $this->db->or_like('LOWER(pc.tehsil)', $search_tag);
        $this->db->or_like('LOWER(ts.st_name)', $search_tag);
        $this->db->or_like('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }

    if ($per_page !== null && $offset !== null) {
        $this->db->limit($per_page, $offset);
    }

    $data = $this->db->get()->result_array();
    log_message('debug', 'Court Case Query: ' . $this->db->last_query());

    return [
        'data' => $data,
        'total' => $total_records
    ];
}


public function get_exact_courtcase(
    $khasra_no = '', $petitioner = '', $respondant = '', $property_address = '', 
    $case_no = '', $crn_no = '', $court_name = '', $town = '', $tehsil = '', 
    $state_id = '', $city_id = '', $per_page = null, $offset = null, $search_tag = null
) {
    // ---------- COUNT TOTAL RECORDS ----------
    $this->db->from('tbl_property_courtcase pc');
    $this->db->join('tbl_state ts', 'ts.st_id = pc.state_id', 'left');
    $this->db->join('tbl_city tc', 'tc.cid = pc.city_id', 'left');
    $this->db->where('pc.pn_status', '1');
    $this->db->where('pc.delete_status', 1);
    $this->db->where('ts.delete_status', '2');
    $this->db->where('tc.delete_status', '2');

    // Apply exact match filters
    if (!empty($khasra_no)) $this->db->where('LOWER(pc.khasra_no)', strtolower($khasra_no));
    if (!empty($petitioner)) $this->db->where('LOWER(pc.name)', strtolower($petitioner));
    if (!empty($respondant)) $this->db->where('LOWER(pc.respondant)', strtolower($respondant));
    if (!empty($property_address)) $this->db->where('LOWER(pc.property_address)', strtolower($property_address));
    if (!empty($case_no)) $this->db->where('LOWER(pc.case_no)', strtolower($case_no));
    if (!empty($crn_no)) $this->db->where('LOWER(pc.crn_no)', strtolower($crn_no));
    if (!empty($court_name)) $this->db->where('LOWER(pc.court_name)', strtolower($court_name));
    if (!empty($town)) $this->db->where('LOWER(pc.town)', strtolower($town));
    if (!empty($tehsil)) $this->db->where('LOWER(pc.tehsil)', strtolower($tehsil));
    if (!empty($state_id)) $this->db->where('pc.state_id', $state_id);
    if (!empty($city_id)) $this->db->where('pc.city_id', $city_id);

  
    if (!empty($search_tag)) {
        $search_tag = strtolower(trim($search_tag));
        $this->db->group_start();
        $this->db->like('LOWER(pc.khasra_no)', $search_tag);
        $this->db->or_like('LOWER(pc.name)', $search_tag);
        $this->db->or_like('LOWER(pc.respondant)', $search_tag);
        $this->db->or_like('LOWER(pc.property_address)', $search_tag);
        $this->db->or_like('LOWER(pc.case_no)', $search_tag);
        $this->db->or_like('LOWER(pc.crn_no)', $search_tag);
        $this->db->or_like('LOWER(pc.court_name)', $search_tag);
        $this->db->or_like('LOWER(pc.town)', $search_tag);
        $this->db->or_like('LOWER(pc.tehsil)', $search_tag);
        $this->db->or_like('LOWER(ts.st_name)', $search_tag);
        $this->db->or_like('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }

    $total_records = $this->db->count_all_results();

    // ---------- FETCH PAGINATED DATA ----------
    $this->db->select('pc.id, pc.name, pc.respondant, pc.plot_no, pc.khasra_no, pc.colony_name, 
                       pc.town, pc.tehsil, pc.district, pc.state_id, pc.city_id, 
                       pc.property_address, pc.case_no, pc.crn_no, pc.court_name, 
                       pc.case_reg_no, pc.pn_img, pc.delete_status, pc.pn_status, 
                       pc.insertdatetime, pc.updatedattime, pc.path, 
                       ts.st_name as state_name, tc.name as city_name');
    $this->db->from('tbl_property_courtcase pc');
    $this->db->join('tbl_state ts', 'ts.st_id = pc.state_id', 'left');
    $this->db->join('tbl_city tc', 'tc.cid = pc.city_id', 'left');
    $this->db->where('pc.pn_status', '1');
    $this->db->where('pc.delete_status', 1);
    $this->db->where('ts.delete_status', '2');
    $this->db->where('tc.delete_status', '2');

    // Reapply exact match filters
    if (!empty($khasra_no)) $this->db->where('LOWER(pc.khasra_no)', strtolower($khasra_no));
    if (!empty($petitioner)) $this->db->where('LOWER(pc.name)', strtolower($petitioner));
    if (!empty($respondant)) $this->db->where('LOWER(pc.respondant)', strtolower($respondant));
    if (!empty($property_address)) $this->db->where('LOWER(pc.property_address)', strtolower($property_address));
    if (!empty($case_no)) $this->db->where('LOWER(pc.case_no)', strtolower($case_no));
    if (!empty($crn_no)) $this->db->where('LOWER(pc.crn_no)', strtolower($crn_no));
    if (!empty($court_name)) $this->db->where('LOWER(pc.court_name)', strtolower($court_name));
    if (!empty($town)) $this->db->where('LOWER(pc.town)', strtolower($town));
    if (!empty($tehsil)) $this->db->where('LOWER(pc.tehsil)', strtolower($tehsil));
    if (!empty($state_id)) $this->db->where('pc.state_id', $state_id);
    if (!empty($city_id)) $this->db->where('pc.city_id', $city_id);

    if (!empty($search_tag)) {
        $this->db->group_start();
        $this->db->like('LOWER(pc.khasra_no)', $search_tag);
        $this->db->or_like('LOWER(pc.name)', $search_tag);
        $this->db->or_like('LOWER(pc.respondant)', $search_tag);
        $this->db->or_like('LOWER(pc.property_address)', $search_tag);
        $this->db->or_like('LOWER(pc.case_no)', $search_tag);
        $this->db->or_like('LOWER(pc.crn_no)', $search_tag);
        $this->db->or_like('LOWER(pc.court_name)', $search_tag);
        $this->db->or_like('LOWER(pc.town)', $search_tag);
        $this->db->or_like('LOWER(pc.tehsil)', $search_tag);
        $this->db->or_like('LOWER(ts.st_name)', $search_tag);
        $this->db->or_like('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }

   
    $this->db->order_by('pc.insertdatetime', 'DESC');

    if ($per_page !== null && $offset !== null) {
        $this->db->limit($per_page, $offset);
    }

    $data = $this->db->get()->result_array();
    log_message('debug', 'Exact Court Case Query: ' . $this->db->last_query());

    return [
        'data' => $data,
        'total' => $total_records
    ];
}


public function get_rera_litigation($project_name = '', $khasra_no = '', $town = '', $colony_name = '', $tehsil = '', $state_id = '', $city_id = '', $address = '', $per_page = null, $offset = null) {
        // Count total records (without limit)
        $this->db->from('tbl_rera_litigation rl');
        $this->db->join('tbl_state ts', 'ts.st_id = rl.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = rl.city_id', 'left');
        // Comment out status filters for debugging; adjust based on your schema
        // $this->db->where('rl.pn_status', '1');
        // $this->db->where('rl.delete_status', '1');
        // $this->db->where('ts.delete_status', '2');
        // $this->db->where('tc.delete_status', '2');

        // Apply LIKE filters for anyword search
        if (!empty($project_name)) {
            $this->db->like('LOWER(rl.project_name)', strtolower(trim($project_name)), 'both');
        }
        if (!empty($khasra_no)) {
            $this->db->like('LOWER(rl.khasra_no)', strtolower(trim($khasra_no)), 'both');
        }
        if (!empty($town)) {
            $this->db->like('LOWER(rl.town)', strtolower(trim($town)), 'both');
        }
        if (!empty($colony_name)) {
            $this->db->like('LOWER(rl.colony_name)', strtolower(trim($colony_name)), 'both');
        }
        if (!empty($tehsil)) {
            $this->db->like('LOWER(rl.tehsil)', strtolower(trim($tehsil)), 'both');
        }
        if (!empty($state_id)) {
            $this->db->where('rl.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('rl.city_id', $city_id);
        }
        if (!empty($address)) {
            $this->db->like('LOWER(rl.address)', strtolower(trim($address)), 'both');
        }

        $total_records = $this->db->count_all_results();

        // Fetch paginated data
        $this->db->select('rl.id, rl.project_name, rl.address, rl.colony_name, rl.khasra_no, rl.town, rl.tehsil, rl.district, rl.state_id, rl.city_id, rl.last_update_date, rl.rera_ref_no, rl.rera_id, rl.pn_img, rl.promoter_name, rl.pn_status, rl.add_date, rl.delete_status, rl.path, ts.st_name as state_name, tc.name as city_name');
        $this->db->from('tbl_rera_litigation rl');
        $this->db->join('tbl_state ts', 'ts.st_id = rl.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = rl.city_id', 'left');
        // Comment out status filters for debugging; adjust based on your schema
        // $this->db->where('rl.pn_status', '1');
        // $this->db->where('rl.delete_status', '1');
        // $this->db->where('ts.delete_status', '2');
        // $this->db->where('tc.delete_status', '2');

        // Reapply LIKE filters
        if (!empty($project_name)) {
            $this->db->like('LOWER(rl.project_name)', strtolower(trim($project_name)), 'both');
        }
        if (!empty($khasra_no)) {
            $this->db->like('LOWER(rl.khasra_no)', strtolower(trim($khasra_no)), 'both');
        }
        if (!empty($town)) {
            $this->db->like('LOWER(rl.town)', strtolower(trim($town)), 'both');
        }
        if (!empty($colony_name)) {
            $this->db->like('LOWER(rl.colony_name)', strtolower(trim($colony_name)), 'both');
        }
        if (!empty($tehsil)) {
            $this->db->like('LOWER(rl.tehsil)', strtolower(trim($tehsil)), 'both');
        }
        if (!empty($state_id)) {
            $this->db->where('rl.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('rl.city_id', $city_id);
        }
        if (!empty($address)) {
            $this->db->like('LOWER(rl.address)', strtolower(trim($address)), 'both');
        }

        if ($per_page !== null && $offset !== null) {
            $this->db->limit($per_page, $offset);
        }

        $data = $this->db->get()->result_array();
        $last_query = $this->db->last_query();
        log_message('debug', 'RERA Litigation Query: ' . $last_query);

        return [
            'data' => $data,
            'total' => $total_records,
            'last_query' => $last_query
        ];
    }

    public function get_exact_rera_litigation($project_name = '', $khasra_no = '', $town = '', $colony_name = '', $tehsil = '', $state_id = '', $city_id = '', $address = '', $per_page = null, $offset = null) {
        // Count total records (without limit)
        $this->db->from('tbl_rera_litigation rl');
        $this->db->join('tbl_state ts', 'ts.st_id = rl.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = rl.city_id', 'left');
        // Comment out status filters for debugging; adjust based on your schema
        // $this->db->where('rl.pn_status', '1');
        // $this->db->where('rl.delete_status', '1');
        // $this->db->where('ts.delete_status', '2');
        // $this->db->where('tc.delete_status', '2');

        // Apply exact match filters
        if (!empty($project_name)) {
            $this->db->where('LOWER(rl.project_name)', strtolower(trim($project_name)));
        }
        if (!empty($khasra_no)) {
            $this->db->where('LOWER(rl.khasra_no)', strtolower(trim($khasra_no)));
        }
        if (!empty($town)) {
            $this->db->where('LOWER(rl.town)', strtolower(trim($town)));
        }
        if (!empty($colony_name)) {
            $this->db->where('LOWER(rl.colony_name)', strtolower(trim($colony_name)));
        }
        if (!empty($tehsil)) {
            $this->db->where('LOWER(rl.tehsil)', strtolower(trim($tehsil)));
        }
        if (!empty($state_id)) {
            $this->db->where('rl.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('rl.city_id', $city_id);
        }
        if (!empty($address)) {
            $this->db->where('LOWER(rl.address)', strtolower(trim($address)));
        }

        $total_records = $this->db->count_all_results();

        // Fetch paginated data
        $this->db->select('rl.id, rl.project_name, rl.address, rl.colony_name, rl.khasra_no, rl.town, rl.tehsil, rl.district, rl.state_id, rl.city_id, rl.last_update_date, rl.rera_ref_no, rl.rera_id, rl.pn_img, rl.promoter_name, rl.pn_status, rl.add_date, rl.delete_status, rl.path, ts.st_name as state_name, tc.name as city_name');
        $this->db->from('tbl_rera_litigation rl');
        $this->db->join('tbl_state ts', 'ts.st_id = rl.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = rl.city_id', 'left');
        // Comment out status filters for debugging; adjust based on your schema
        // $this->db->where('rl.pn_status', '1');
        // $this->db->where('rl.delete_status', '1');
        // $this->db->where('ts.delete_status', '2');
        // $this->db->where('tc.delete_status', '2');

        // Reapply exact match filters
        if (!empty($project_name)) {
            $this->db->where('LOWER(rl.project_name)', strtolower(trim($project_name)));
        }
        if (!empty($khasra_no)) {
            $this->db->where('LOWER(rl.khasra_no)', strtolower(trim($khasra_no)));
        }
        if (!empty($town)) {
            $this->db->where('LOWER(rl.town)', strtolower(trim($town)));
        }
        if (!empty($colony_name)) {
            $this->db->where('LOWER(rl.colony_name)', strtolower(trim($colony_name)));
        }
        if (!empty($tehsil)) {
            $this->db->where('LOWER(rl.tehsil)', strtolower(trim($tehsil)));
        }
        if (!empty($state_id)) {
            $this->db->where('rl.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('rl.city_id', $city_id);
        }
        if (!empty($address)) {
            $this->db->where('LOWER(rl.address)', strtolower(trim($address)));
        }

        if ($per_page !== null && $offset !== null) {
            $this->db->limit($per_page, $offset);
        }

        $data = $this->db->get()->result_array();
        $last_query = $this->db->last_query();
        log_message('debug', 'Exact RERA Litigation Query: ' . $last_query);

        return [
            'data' => $data,
            'total' => $total_records,
            'last_query' => $last_query
        ];
    }

 public function get_auction_notice(
    $plot_no = '', $khasra_no = '', $name = '', $bank_name = '', 
    $date_of_notice_from = '', $date_of_notice_to = '', 
    $colony_name = '', $town = '', $tehsil = '', 
    $state_id = '', $city_id = '', $address = '', 
    $per_page = null, $offset = null, $search_tag = null
) {

    // ----------------------------------------
    // COUNT QUERY
    // ----------------------------------------
    $this->db->from('tbl_auction_notice an');
    $this->db->join('tbl_state ts', 'ts.st_id = an.state_id', 'left');
    $this->db->join('tbl_city tc', 'tc.cid = an.city_id', 'left');
    $this->db->join('tbl_newspaper tn','tn.news_id = an.news_id','left');

    $this->db->where('an.pn_status', '1');
    $this->db->where('an.delete_status', 1);
    $this->db->where('ts.delete_status', '2');
    $this->db->where('tc.delete_status', '2');

    // Filters
    if (!empty($plot_no))      $this->db->like('LOWER(an.plot_no)', strtolower($plot_no));
    if (!empty($khasra_no))    $this->db->like('LOWER(an.khasra_no)', strtolower($khasra_no));
    if (!empty($name))         $this->db->like('LOWER(an.name)', strtolower($name));
    if (!empty($bank_name))    $this->db->like('LOWER(an.bank_name)', strtolower($bank_name));
    if (!empty($date_of_notice_from)) $this->db->where('an.date_of_notice >=', $date_of_notice_from);
    if (!empty($date_of_notice_to))   $this->db->where('an.date_of_notice <=', $date_of_notice_to);
    if (!empty($colony_name))  $this->db->like('LOWER(an.colony_name)', strtolower($colony_name));
    if (!empty($town))         $this->db->like('LOWER(an.town)', strtolower($town));
    if (!empty($tehsil))       $this->db->like('LOWER(an.tehsil)', strtolower($tehsil));
    if (!empty($state_id))     $this->db->where('an.state_id', $state_id);
    if (!empty($city_id))      $this->db->where('an.city_id', $city_id);
    if (!empty($address))      $this->db->like('LOWER(an.address)', strtolower($address));

    // 🔍 Global Search Tag
    if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);
        $this->db->group_start();
        $this->db->like('LOWER(an.plot_no)', $search_tag);
        $this->db->or_like('LOWER(an.khasra_no)', $search_tag);
        $this->db->or_like('LOWER(an.colony_name)', $search_tag);
        $this->db->or_like('LOWER(an.tehsil)', $search_tag);
        $this->db->or_like('LOWER(an.town)', $search_tag);
        $this->db->or_like('LOWER(an.address)', $search_tag);
        $this->db->or_like('LOWER(an.name)', $search_tag);
        $this->db->or_like('LOWER(an.bank_name)', $search_tag);
        $this->db->or_like('LOWER(ts.st_name)', $search_tag);
        $this->db->or_like('LOWER(tc.name)', $search_tag);
        $this->db->or_like('LOWER(tn.name)', $search_tag);
        $this->db->group_end();
    }

    $total_records = $this->db->count_all_results();


    // ----------------------------------------
    // DATA QUERY (with select fields)
    // ----------------------------------------
    $this->db->select('an.id, an.name, an.address, an.news_id, an.state_id, an.city_id, 
        an.date_of_notice, an.boundary_of_notice, an.reserved_auction_amt, an.emd_amt, 
        an.increase_slab, an.location_of_property, an.bank_name, an.bank_acc, an.bank_email, 
        an.bank_possession, an.bank_address, an.pn_img, an.full_img, an.finaldate_auction, 
        an.delete_status, an.pn_status, an.insertdatetime, an.updatedatetime, an.plot_no, 
        an.khasra_no, an.colony_name, an.tehsil, an.district, an.town, an.path, 
        ts.st_name as state_name, tc.name as city_name, tn.name as newspaper_name');

    $this->db->from('tbl_auction_notice an');
    $this->db->join('tbl_state ts', 'ts.st_id = an.state_id', 'left');
    $this->db->join('tbl_city tc', 'tc.cid = an.city_id', 'left');
    $this->db->join('tbl_newspaper tn', 'tn.news_id = an.news_id', 'left');

    $this->db->where('an.pn_status', '1');
    $this->db->where('an.delete_status', 1);
    $this->db->where('ts.delete_status', '2');
    $this->db->where('tc.delete_status', '2');

    // Filters again
    if (!empty($plot_no))      $this->db->like('LOWER(an.plot_no)', strtolower($plot_no));
    if (!empty($khasra_no))    $this->db->like('LOWER(an.khasra_no)', strtolower($khasra_no));
    if (!empty($name))         $this->db->like('LOWER(an.name)', strtolower($name));
    if (!empty($bank_name))    $this->db->like('LOWER(an.bank_name)', strtolower($bank_name));
    if (!empty($date_of_notice_from)) $this->db->where('an.date_of_notice >=', $date_of_notice_from);
    if (!empty($date_of_notice_to))   $this->db->where('an.date_of_notice <=', $date_of_notice_to);
    if (!empty($colony_name))  $this->db->like('LOWER(an.colony_name)', strtolower($colony_name));
    if (!empty($town))         $this->db->like('LOWER(an.town)', strtolower($town));
    if (!empty($tehsil))       $this->db->like('LOWER(an.tehsil)', strtolower($tehsil));
    if (!empty($state_id))     $this->db->where('an.state_id', $state_id);
    if (!empty($city_id))      $this->db->where('an.city_id', $city_id);
    if (!empty($address))      $this->db->like('LOWER(an.address)', strtolower($address));

    // 🔍 Global Search again (same as count)
    if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);
        $this->db->group_start();
        $this->db->like('LOWER(an.plot_no)', $search_tag);
        $this->db->or_like('LOWER(an.khasra_no)', $search_tag);
        $this->db->or_like('LOWER(an.colony_name)', $search_tag);
        $this->db->or_like('LOWER(an.tehsil)', $search_tag);
        $this->db->or_like('LOWER(an.town)', $search_tag);
        $this->db->or_like('LOWER(an.address)', $search_tag);
        $this->db->or_like('LOWER(an.name)', $search_tag);
        $this->db->or_like('LOWER(an.bank_name)', $search_tag);
        $this->db->or_like('LOWER(ts.st_name)', $search_tag);
        $this->db->or_like('LOWER(tc.name)', $search_tag);
        $this->db->or_like('LOWER(tn.name)', $search_tag);
        $this->db->group_end();
    }

    // Pagination
    if ($per_page !== null && $offset !== null) {
        $this->db->limit($per_page, $offset);
    }

    $data = $this->db->get()->result_array();
    log_message('debug', 'Auction Notice Query: ' . $this->db->last_query());

    return [
        'data' => $data,
        'total' => $total_records
    ];
}


  public function get_exact_auction_notice(
    $plot_no = '', $khasra_no = '', $name = '', $bank_name = '',
    $date_of_notice_from = '', $date_of_notice_to = '',
    $colony_name = '', $town = '', $tehsil = '',
    $state_id = '', $city_id = '', $address = '',
    $per_page = null, $offset = null, $search_tag = null
) {

    // ----------------------------------------
    // COUNT QUERY
    // ----------------------------------------
    $this->db->from('tbl_auction_notice an');
    $this->db->join('tbl_state ts', 'ts.st_id = an.state_id', 'left');
    $this->db->join('tbl_city tc', 'tc.cid = an.city_id', 'left');
    $this->db->join('tbl_newspaper tn', 'tn.news_id = an.news_id', 'left');

    $this->db->where('an.pn_status', '1');
    $this->db->where('an.delete_status', 1);
    $this->db->where('ts.delete_status', '2');
    $this->db->where('tc.delete_status', '2');

    // EXact Filters
    if (!empty($plot_no))      $this->db->where('LOWER(an.plot_no)', strtolower($plot_no));
    if (!empty($khasra_no))    $this->db->where('LOWER(an.khasra_no)', strtolower($khasra_no));
    if (!empty($name))         $this->db->where('LOWER(an.name)', strtolower($name));
    if (!empty($bank_name))    $this->db->where('LOWER(an.bank_name)', strtolower($bank_name));
    if (!empty($date_of_notice_from)) $this->db->where('an.date_of_notice >=', $date_of_notice_from);
    if (!empty($date_of_notice_to))   $this->db->where('an.date_of_notice <=', $date_of_notice_to);
    if (!empty($colony_name))  $this->db->where('LOWER(an.colony_name)', strtolower($colony_name));
    if (!empty($town))         $this->db->where('LOWER(an.town)', strtolower($town));
    if (!empty($tehsil))       $this->db->where('LOWER(an.tehsil)', strtolower($tehsil));
    if (!empty($state_id))     $this->db->where('an.state_id', $state_id);
    if (!empty($city_id))      $this->db->where('an.city_id', $city_id);
    if (!empty($address))      $this->db->where('LOWER(an.address)', strtolower($address));

    // 🔍 EXACT GLOBAL SEARCH
    if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->where('LOWER(an.plot_no)', $search_tag);
        $this->db->or_where('LOWER(an.khasra_no)', $search_tag);
        $this->db->or_where('LOWER(an.colony_name)', $search_tag);
        $this->db->or_where('LOWER(an.tehsil)', $search_tag);
        $this->db->or_where('LOWER(an.town)', $search_tag);
        $this->db->or_where('LOWER(an.address)', $search_tag);
        $this->db->or_where('LOWER(an.name)', $search_tag);
        $this->db->or_where('LOWER(an.bank_name)', $search_tag);
        $this->db->or_where('LOWER(ts.st_name)', $search_tag);
        $this->db->or_where('LOWER(tc.name)', $search_tag);
        $this->db->or_where('LOWER(tn.name)', $search_tag);
        $this->db->group_end();
    }

    $total_records = $this->db->count_all_results();


    // ----------------------------------------
    // DATA QUERY
    // ----------------------------------------
    $this->db->select('an.id, an.name, an.address, an.news_id, an.state_id, an.city_id,
        an.date_of_notice, an.boundary_of_notice, an.reserved_auction_amt, an.emd_amt,
        an.increase_slab, an.location_of_property, an.bank_name, an.bank_acc, an.bank_email,
        an.bank_possession, an.bank_address, an.pn_img, an.full_img, an.finaldate_auction,
        an.delete_status, an.pn_status, an.insertdatetime, an.updatedatetime, an.plot_no,
        an.khasra_no, an.colony_name, an.tehsil, an.district, an.town, an.path,
        ts.st_name as state_name, tc.name as city_name, tn.name as newspaper_name');

    $this->db->from('tbl_auction_notice an');
    $this->db->join('tbl_state ts', 'ts.st_id = an.state_id', 'left');
    $this->db->join('tbl_city tc', 'tc.cid = an.city_id', 'left');
    $this->db->join('tbl_newspaper tn', 'tn.news_id = an.news_id', 'left');

    $this->db->where('an.pn_status', '1');
    $this->db->where('an.delete_status', 1);
    $this->db->where('ts.delete_status', '2');
    $this->db->where('tc.delete_status', '2');

    // Reapply EXact Filters
    if (!empty($plot_no))      $this->db->where('LOWER(an.plot_no)', strtolower($plot_no));
    if (!empty($khasra_no))    $this->db->where('LOWER(an.khasra_no)', strtolower($khasra_no));
    if (!empty($name))         $this->db->where('LOWER(an.name)', strtolower($name));
    if (!empty($bank_name))    $this->db->where('LOWER(an.bank_name)', strtolower($bank_name));
    if (!empty($date_of_notice_from)) $this->db->where('an.date_of_notice >=', $date_of_notice_from);
    if (!empty($date_of_notice_to))   $this->db->where('an.date_of_notice <=', $date_of_notice_to);
    if (!empty($colony_name))  $this->db->where('LOWER(an.colony_name)', strtolower($colony_name));
    if (!empty($town))         $this->db->where('LOWER(an.town)', strtolower($town));
    if (!empty($tehsil))       $this->db->where('LOWER(an.tehsil)', strtolower($tehsil));
    if (!empty($state_id))     $this->db->where('an.state_id', $state_id);
    if (!empty($city_id))      $this->db->where('an.city_id', $city_id);
    if (!empty($address))      $this->db->where('LOWER(an.address)', strtolower($address));

    // 🔍 EXACT GLOBAL SEARCH again for DATA
    if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->where('LOWER(an.plot_no)', $search_tag);
        $this->db->or_where('LOWER(an.khasra_no)', $search_tag);
        $this->db->or_where('LOWER(an.colony_name)', $search_tag);
        $this->db->or_where('LOWER(an.tehsil)', $search_tag);
        $this->db->or_where('LOWER(an.town)', $search_tag);
        $this->db->or_where('LOWER(an.address)', $search_tag);
        $this->db->or_where('LOWER(an.name)', $search_tag);
        $this->db->or_where('LOWER(an.bank_name)', $search_tag);
        $this->db->or_where('LOWER(ts.st_name)', $search_tag);
        $this->db->or_where('LOWER(tc.name)', $search_tag);
        $this->db->or_where('LOWER(tn.name)', $search_tag);
        $this->db->group_end();
    }

    // Pagination
    if ($per_page !== null && $offset !== null) {
        $this->db->limit($per_page, $offset);
    }

    $data = $this->db->get()->result_array();
    log_message('debug', 'Exact Auction Notice Query: ' . $this->db->last_query());

    return [
        'data' => $data,
        'total' => $total_records
    ];
}

    
    public function get_bank($id='', $bank_name='', $status='', $del_status='')
{
    $this->db->select('b.id, b.bank_name, b.status, b.del_status');
    $this->db->from('tbl_bank b');
    $this->db->where('b.status', '1');
    $this->db->where('b.del_status', '2');

    if (!empty($id)) {
        $this->db->like('b.id', $id, 'match');
    }
    if (!empty($bank_name)) {
        $this->db->like('LOWER(b.bank_name)', strtolower($bank_name), 'both');
    }
    if (!empty($status)) {
        $this->db->like('b.status', $status, 'match');
    }
    if (!empty($del_status)) {
        $this->db->like('b.del_status', $del_status, 'match');
    }

    $res = $this->db->get();
    log_message('debug', 'Bank Query: ' . $this->db->last_query());
    
    $response = array();
    if ($res === FALSE) {
        $response['success'] = false;
        $response['status'] = 'Query failed: ' . $this->db->error()['message'];
        $response['data'] = [];
    } else {
        $response['success'] = true;
        $response['status'] = 'Query successful';
        $response['data'] = $res->result();
    }
    
    return $response;
}

public function get_exact_bank($id='', $bank_name='', $status='', $del_status='')
{
    $this->db->select('b.id, b.bank_name, b.status, b.del_status');
    $this->db->from('tbl_bank b');
    $this->db->where('b.status', '1');
    $this->db->where('b.del_status', '2');

    if (!empty($id)) {
        $this->db->where('b.id', $id);
    }
    if (!empty($bank_name)) {
        $this->db->where('LOWER(b.bank_name)', strtolower($bank_name));
    }
    if (!empty($status)) {
        $this->db->where('b.status', $status);
    }
    if (!empty($del_status)) {
        $this->db->where('b.del_status', $del_status);
    }

    $res = $this->db->get();
    log_message('debug', 'Exact Bank Query: ' . $this->db->last_query());
    
    $response = array();
    if ($res === FALSE) {
        $response['success'] = false;
        $response['status'] = 'Query failed: ' . $this->db->error()['message'];
        $response['data'] = [];
    } else {
        $response['success'] = true;
        $response['status'] = 'Query successful';
        $response['data'] = $res->result();
    }
    
    return $response;
}


     public function get_ed_list($address = '', $tehsil = '', $state_id = '', $city_id = '', $per_page = null, $offset = null,$search_tag = null) {
        // Count total records (without limit)
        $this->db->from('tbl_ed_list el');
        $this->db->join('tbl_state ts', 'ts.st_id = el.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = el.city_id', 'left');
        $this->db->where('el.pn_status', '1');
        $this->db->where('el.del_status', '2');
        $this->db->where('ts.delete_status', '2');
        $this->db->where('tc.delete_status', '2');

        // Apply LIKE filters for anyword search
        if (!empty($address)) {
            $this->db->like('LOWER(el.address)', strtolower($address), 'both');
        }
        if (!empty($tehsil)) {
            $this->db->like('LOWER(el.tehsil)', strtolower($tehsil), 'both');
        }
        if (!empty($state_id)) {
            $this->db->where('el.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('el.city_id', $city_id);
        }

         if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->like('LOWER(el.address)', $search_tag);
        $this->db->or_like('LOWER(el.tehsil)', $search_tag);
        $this->db->or_like('LOWER(el.colony_name)', $search_tag);
        $this->db->or_like('LOWER(el.plot_no)', $search_tag);
        $this->db->or_like('LOWER(el.khasra_no)', $search_tag);
        $this->db->or_like('LOWER(el.town)', $search_tag);
        $this->db->or_like('LOWER(el.zone)', $search_tag);
        $this->db->or_like('LOWER(ts.st_name)', $search_tag);
        $this->db->or_like('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }

        $total_records = $this->db->count_all_results();

        // Fetch paginated data
        $this->db->select('el.id, el.pao_no, el.date, el.address, el.colony_name, el.plot_no, el.khasra_no, el.town, el.tehsil, el.city_id, el.zone, el.del_status, el.pn_status, el.state_id, el.district, el.add_date, el.pn_img, ts.st_name as state_name, tc.name as city_name');
        $this->db->from('tbl_ed_list el');
        $this->db->join('tbl_state ts', 'ts.st_id = el.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = el.city_id', 'left');
        $this->db->where('el.pn_status', '1');
        $this->db->where('el.del_status', '2');
        $this->db->where('ts.delete_status', '2');
        $this->db->where('tc.delete_status', '2');

        // Reapply LIKE filters
        if (!empty($address)) {
            $this->db->like('LOWER(el.address)', strtolower($address), 'both');
        }
        if (!empty($tehsil)) {
            $this->db->like('LOWER(el.tehsil)', strtolower($tehsil), 'both');
        }
        if (!empty($state_id)) {
            $this->db->where('el.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('el.city_id', $city_id);
        }

          if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->like('LOWER(el.address)', $search_tag);
        $this->db->or_like('LOWER(el.tehsil)', $search_tag);
        $this->db->or_like('LOWER(el.colony_name)', $search_tag);
        $this->db->or_like('LOWER(el.plot_no)', $search_tag);
        $this->db->or_like('LOWER(el.khasra_no)', $search_tag);
        $this->db->or_like('LOWER(el.town)', $search_tag);
        $this->db->or_like('LOWER(el.zone)', $search_tag);
        $this->db->or_like('LOWER(ts.st_name)', $search_tag);
        $this->db->or_like('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }


        if ($per_page !== null && $offset !== null) {
            $this->db->limit($per_page, $offset);
        }

        $data = $this->db->get()->result_array();
        log_message('debug', 'ED List Query: ' . $this->db->last_query());

        return [
            'data' => $data,
            'total' => $total_records
        ];
    }

    public function get_exact_ed_list($address = '', $tehsil = '', $state_id = '', $city_id = '', $per_page = null, $offset = null,$search_tag = null) {
        // Count total records (without limit)
        $this->db->from('tbl_ed_list el');
        $this->db->join('tbl_state ts', 'ts.st_id = el.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = el.city_id', 'left');
        $this->db->where('el.pn_status', '1');
        $this->db->where('el.del_status', '2');
        $this->db->where('ts.delete_status', '2');
        $this->db->where('tc.delete_status', '2');

        // Apply exact match filters
        if (!empty($address)) {
            $this->db->where('LOWER(el.address)', strtolower($address));
        }
        if (!empty($tehsil)) {
            $this->db->where('LOWER(el.tehsil)', strtolower($tehsil));
        }
        if (!empty($state_id)) {
            $this->db->where('el.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('el.city_id', $city_id);
        }

        if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->where('LOWER(el.address)', $search_tag);
        $this->db->or_where('LOWER(el.tehsil)', $search_tag);
        $this->db->or_where('LOWER(el.colony_name)', $search_tag);
        $this->db->or_where('LOWER(el.plot_no)', $search_tag);
        $this->db->or_where('LOWER(el.khasra_no)', $search_tag);
        $this->db->or_where('LOWER(el.town)', $search_tag);
        $this->db->or_where('LOWER(el.zone)', $search_tag);
        $this->db->or_where('LOWER(ts.st_name)', $search_tag);
        $this->db->or_where('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }

        $total_records = $this->db->count_all_results();

        // Fetch paginated data
        $this->db->select('el.id, el.pao_no, el.date, el.address, el.colony_name, el.plot_no, el.khasra_no, el.town, el.tehsil, el.city_id, el.zone, el.del_status, el.pn_status, el.state_id, el.district, el.add_date, el.pn_img, ts.st_name as state_name, tc.name as city_name');
        $this->db->from('tbl_ed_list el');
        $this->db->join('tbl_state ts', 'ts.st_id = el.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = el.city_id', 'left');
        $this->db->where('el.pn_status', '1');
        $this->db->where('el.del_status', '2');
        $this->db->where('ts.delete_status', '2');
        $this->db->where('tc.delete_status', '2');

        // Reapply exact match filters
        if (!empty($address)) {
            $this->db->where('LOWER(el.address)', strtolower($address));
        }
        if (!empty($tehsil)) {
            $this->db->where('LOWER(el.tehsil)', strtolower($tehsil));
        }
        if (!empty($state_id)) {
            $this->db->where('el.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('el.city_id', $city_id);
        }

         if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->where('LOWER(el.address)', $search_tag);
        $this->db->or_where('LOWER(el.tehsil)', $search_tag);
        $this->db->or_where('LOWER(el.colony_name)', $search_tag);
        $this->db->or_where('LOWER(el.plot_no)', $search_tag);
        $this->db->or_where('LOWER(el.khasra_no)', $search_tag);
        $this->db->or_where('LOWER(el.town)', $search_tag);
        $this->db->or_where('LOWER(el.zone)', $search_tag);
        $this->db->or_where('LOWER(ts.st_name)', $search_tag);
        $this->db->or_where('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }

        if ($per_page !== null && $offset !== null) {
            $this->db->limit($per_page, $offset);
        }

        $data = $this->db->get()->result_array();
        log_message('debug', 'Exact ED List Query: ' . $this->db->last_query());

        return [
            'data' => $data,
            'total' => $total_records
        ];
    }

  public function get_tncp($name = '', $plot_no = '', $khasra_no = '', $colony_name = '', $town = '', $tehsil = '', $state_id = '', $city_id = '', $address = '', $per_page = null, $offset = null,$search_tag = null) {
        // Count total records (without limit)
        $this->db->from('tbl_tncp t');
        $this->db->join('tbl_state ts', 'ts.st_id = t.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = t.city_id', 'left');
        $this->db->where('t.pn_status', '1');
        $this->db->where('t.delete_status', '1');
        $this->db->where('ts.delete_status', '2');
        $this->db->where('tc.delete_status', '2');

        // Apply LIKE filters for anyword search
        if (!empty($name)) {
            $this->db->like('LOWER(t.name)', strtolower($name), 'both');
        }
        if (!empty($plot_no)) {
            $this->db->like('LOWER(t.plot_no)', strtolower($plot_no), 'both');
        }
        if (!empty($khasra_no)) {
            $this->db->like('LOWER(t.khasra_no)', strtolower($khasra_no), 'both');
        }
        if (!empty($colony_name)) {
            $this->db->like('LOWER(t.colony_name)', strtolower($colony_name), 'both');
        }
        if (!empty($town)) {
            $this->db->like('LOWER(t.town)', strtolower($town), 'both');
        }
        if (!empty($tehsil)) {
            $this->db->like('LOWER(t.tehsil)', strtolower($tehsil), 'both');
        }
        if (!empty($state_id)) {
            $this->db->where('t.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('t.city_id', $city_id);
        }
        if (!empty($address)) {
            $this->db->like('LOWER(t.address)', strtolower($address), 'both');
        }

        if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->like('LOWER(t.name)', $search_tag);
        $this->db->or_like('LOWER(t.plot_no)', $search_tag);
        $this->db->or_like('LOWER(t.khasra_no)', $search_tag);
        $this->db->or_like('LOWER(t.colony_name)', $search_tag);
        $this->db->or_like('LOWER(t.town)', $search_tag);
        $this->db->or_like('LOWER(t.tehsil)', $search_tag);
        $this->db->or_like('LOWER(t.address)', $search_tag);
        $this->db->or_like('LOWER(ts.st_name)', $search_tag);
        $this->db->or_like('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }

        

        $total_records = $this->db->count_all_results();

        // Fetch paginated data
        $this->db->select('t.id, t.name, t.address, t.p_tittle, t.architect_name, t.approval_date, t.proprietor_name, t.pn_img, t.state_id, t.city_id, t.pn_status, t.add_date, t.delete_status, t.insertdatetime, t.plot_no, t.khasra_no, t.colony_name, t.tehsil, t.district, t.town, t.dev_name, t.total, t.path, ts.st_name as state_name, tc.name as city_name');
        $this->db->from('tbl_tncp t');
        $this->db->join('tbl_state ts', 'ts.st_id = t.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = t.city_id', 'left');
        $this->db->where('t.pn_status', '1');
        $this->db->where('t.delete_status', '1');
        $this->db->where('ts.delete_status', '2');
        $this->db->where('tc.delete_status', '2');

        // Reapply LIKE filters
        if (!empty($name)) {
            $this->db->like('LOWER(t.name)', strtolower($name), 'both');
        }
        if (!empty($plot_no)) {
            $this->db->like('LOWER(t.plot_no)', strtolower($plot_no), 'both');
        }
        if (!empty($khasra_no)) {
            $this->db->like('LOWER(t.khasra_no)', strtolower($khasra_no), 'both');
        }
        if (!empty($colony_name)) {
            $this->db->like('LOWER(t.colony_name)', strtolower($colony_name), 'both');
        }
        if (!empty($town)) {
            $this->db->like('LOWER(t.town)', strtolower($town), 'both');
        }
        if (!empty($tehsil)) {
            $this->db->like('LOWER(t.tehsil)', strtolower($tehsil), 'both');
        }
        if (!empty($state_id)) {
            $this->db->where('t.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('t.city_id', $city_id);
        }
        if (!empty($address)) {
            $this->db->like('LOWER(t.address)', strtolower($address), 'both');
        }

         if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->like('LOWER(t.name)', $search_tag);
        $this->db->or_like('LOWER(t.plot_no)', $search_tag);
        $this->db->or_like('LOWER(t.khasra_no)', $search_tag);
        $this->db->or_like('LOWER(t.colony_name)', $search_tag);
        $this->db->or_like('LOWER(t.town)', $search_tag);
        $this->db->or_like('LOWER(t.tehsil)', $search_tag);
        $this->db->or_like('LOWER(t.address)', $search_tag);
        $this->db->or_like('LOWER(ts.st_name)', $search_tag);
        $this->db->or_like('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }

        if ($per_page !== null && $offset !== null) {
            $this->db->limit($per_page, $offset);
        }

        $data = $this->db->get()->result_array();
        log_message('debug', 'TNCP Query: ' . $this->db->last_query());

        return [
            'data' => $data,
            'total' => $total_records
        ];
    }

    public function get_exact_tncp($name = '', $plot_no = '', $khasra_no = '', $colony_name = '', $town = '', $tehsil = '', $state_id = '', $city_id = '', $address = '', $per_page = null, $offset = null,$search_tag = null) {
        // Count total records (without limit)
        $this->db->from('tbl_tncp t');
        $this->db->join('tbl_state ts', 'ts.st_id = t.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = t.city_id', 'left');
        $this->db->where('t.pn_status', '1');
        $this->db->where('t.delete_status', '1');
        $this->db->where('ts.delete_status', '2');
        $this->db->where('tc.delete_status', '2');

        // Apply exact match filters
        if (!empty($name)) {
            $this->db->where('LOWER(t.name)', strtolower($name));
        }
        if (!empty($plot_no)) {
            $this->db->where('LOWER(t.plot_no)', strtolower($plot_no));
        }
        if (!empty($khasra_no)) {
            $this->db->where('LOWER(t.khasra_no)', strtolower($khasra_no));
        }
        if (!empty($colony_name)) {
            $this->db->where('LOWER(t.colony_name)', strtolower($colony_name));
        }
        if (!empty($town)) {
            $this->db->where('LOWER(t.town)', strtolower($town));
        }
        if (!empty($tehsil)) {
            $this->db->where('LOWER(t.tehsil)', strtolower($tehsil));
        }
        if (!empty($state_id)) {
            $this->db->where('t.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('t.city_id', $city_id);
        }
        if (!empty($address)) {
            $this->db->where('LOWER(t.address)', strtolower($address));
        }

        if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->where('LOWER(t.name)', $search_tag);
        $this->db->or_where('LOWER(t.plot_no)', $search_tag);
        $this->db->or_where('LOWER(t.khasra_no)', $search_tag);
        $this->db->or_where('LOWER(t.colony_name)', $search_tag);
        $this->db->or_where('LOWER(t.town)', $search_tag);
        $this->db->or_where('LOWER(t.tehsil)', $search_tag);
        $this->db->or_where('LOWER(t.address)', $search_tag);
        $this->db->or_where('LOWER(ts.st_name)', $search_tag);
        $this->db->or_where('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }


        $total_records = $this->db->count_all_results();

        // Fetch paginated data
        $this->db->select('t.id, t.name, t.address, t.p_tittle, t.architect_name, t.approval_date, t.proprietor_name, t.pn_img, t.state_id, t.city_id, t.pn_status, t.add_date, t.delete_status, t.insertdatetime, t.plot_no, t.khasra_no, t.colony_name, t.tehsil, t.district, t.town, t.dev_name, t.total, t.path, ts.st_name as state_name, tc.name as city_name');
        $this->db->from('tbl_tncp t');
        $this->db->join('tbl_state ts', 'ts.st_id = t.state_id', 'left');
        $this->db->join('tbl_city tc', 'tc.cid = t.city_id', 'left');
        $this->db->where('t.pn_status', '1');
        $this->db->where('t.delete_status', '1');
        $this->db->where('ts.delete_status', '2');
        $this->db->where('tc.delete_status', '2');

        // Reapply exact match filters
        if (!empty($name)) {
            $this->db->where('LOWER(t.name)', strtolower($name));
        }
        if (!empty($plot_no)) {
            $this->db->where('LOWER(t.plot_no)', strtolower($plot_no));
        }
        if (!empty($khasra_no)) {
            $this->db->where('LOWER(t.khasra_no)', strtolower($khasra_no));
        }
        if (!empty($colony_name)) {
            $this->db->where('LOWER(t.colony_name)', strtolower($colony_name));
        }
        if (!empty($town)) {
            $this->db->where('LOWER(t.town)', strtolower($town));
        }
        if (!empty($tehsil)) {
            $this->db->where('LOWER(t.tehsil)', strtolower($tehsil));
        }
        if (!empty($state_id)) {
            $this->db->where('t.state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('t.city_id', $city_id);
        }
        if (!empty($address)) {
            $this->db->where('LOWER(t.address)', strtolower($address));
        }

        if (!empty($search_tag)) {
        $search_tag = strtolower($search_tag);

        $this->db->group_start();
        $this->db->where('LOWER(t.name)', $search_tag);
        $this->db->or_where('LOWER(t.plot_no)', $search_tag);
        $this->db->or_where('LOWER(t.khasra_no)', $search_tag);
        $this->db->or_where('LOWER(t.colony_name)', $search_tag);
        $this->db->or_where('LOWER(t.town)', $search_tag);
        $this->db->or_where('LOWER(t.tehsil)', $search_tag);
        $this->db->or_where('LOWER(t.address)', $search_tag);
        $this->db->or_where('LOWER(ts.st_name)', $search_tag);
        $this->db->or_where('LOWER(tc.name)', $search_tag);
        $this->db->group_end();
    }


        if ($per_page !== null && $offset !== null) {
            $this->db->limit($per_page, $offset);
        }

        $data = $this->db->get()->result_array();
        log_message('debug', 'Exact TNCP Query: ' . $this->db->last_query());

        return [
            'data' => $data,
            'total' => $total_records
        ];
    }
    
public function get_live_auction_notice(
    $current_date = null, 
    $plot_no = null, 
    $khasra_no = null, 
    $bank_name = null, 
    $colony_name = null, 
    $tehsil = null, 
    $town = null, 
    $state_id = null, 
    $city_id = null, 
    $address = null,
    $page = null, 
    $per_page = null,
    $search_tag = null,
    $reserved_amount = null,
//     $min_amount = null,
// $max_amount = null,
     $type_of_property = null,
    $date_of_bid = null
) {

    if (is_null($current_date)) {
        date_default_timezone_set("Asia/Kolkata");
        $current_date = date("Y-m-d");
    }

    /** STEP 1: Get latest unique IDs grouped */
    $this->db->select("MAX(id) AS id");
    $this->db->from("tbl_auction_notice");
    $this->db->where('delete_status', 1);
    $this->db->where('pn_status', 1);
    $this->db->where('finaldate_auction >=', $current_date);

    // Filters
    if (!empty($state_id)) $this->db->where('state_id', $state_id);
    if (!empty($city_id)) $this->db->where('city_id', $city_id);
    if (!empty($plot_no)) $this->db->like('plot_no', $plot_no);
    if (!empty($khasra_no)) $this->db->like('khasra_no', $khasra_no);
    if (!empty($bank_name)) $this->db->like('bank_name', $bank_name);
    if (!empty($colony_name)) $this->db->like('colony_name', $colony_name);
    if (!empty($tehsil)) $this->db->like('tehsil', $tehsil);
    if (!empty($town)) $this->db->like('town', $town);
    if (!empty($address)) $this->db->like('address', $address);
   if (!empty($type_of_property) && $type_of_property !== 'all') $this->db->where('type_of_property', $type_of_property);
    if (!empty($date_of_bid)) $this->db->where('date_of_bid >=', $date_of_bid); 


   
    if (!empty($reserved_amount) && $reserved_amount !== 'all') {
        $field = 'CAST(REPLACE(reserved_auction_amt, ",", "") AS DECIMAL(15,2))';
        switch ($reserved_amount) {
            case 'upto_2000000': $this->db->where("$field <=", 2000000); break;
            case '2000000_4000000': $this->db->where("$field >", 2000000)->where("$field <=", 4000000); break;
            case '4000000_6000000': $this->db->where("$field >", 4000000)->where("$field <=", 6000000); break;
            case '6000000_8000000': $this->db->where("$field >", 6000000)->where("$field <=", 8000000); break;
            case '8000000_10000000': $this->db->where("$field >", 8000000)->where("$field <=", 10000000); break;
            case 'above_10000000': $this->db->where("$field >", 10000000); break;
        }
    }

//     $field = 'CAST(REPLACE(reserved_auction_amt, ",", "") AS DECIMAL(15,2))';

// if ($min_amount !== '' && $min_amount !== null) {
//     $this->db->where("$field >=", (int)$min_amount);
// }
// if ($max_amount !== '' && $max_amount !== null) {
//     $this->db->where("$field <=", (int)$max_amount);
// }


    // Search filter
    if (!empty($search_tag)) {
        $this->db->group_start();
        $this->db->like('name', $search_tag);
        $this->db->or_like('address', $search_tag);
        $this->db->or_like('bank_name', $search_tag);
        $this->db->or_like('reserved_auction_amt', $search_tag);
        $this->db->group_end();
    }

    // Grouping
    $this->db->group_by(['plot_no','khasra_no','city_id','colony_name','town']);
    $grouped_ids_query = $this->db->get();

    if (!$grouped_ids_query) {
        log_message('error', 'QUERY FAILED: '.$this->db->last_query());
        return ['total'=>0,'records'=>[]];
    }

    $ids = array_column($grouped_ids_query->result_array(), 'id');

    if (empty($ids)) {
        return ['total'=>0,'records'=>[]];
    }

    /** STEP 2: Fetch full auction records */
    $this->db->select('*');
    $this->db->from('tbl_auction_notice');
    $this->db->where_in('id', $ids);
    $this->db->order_by('date_of_notice', 'DESC');

    $records = $this->db->get()->result_array();

    /** STEP 3: Pagination */
    $total_count = count($records);

    if ($page && $per_page) {
        $offset = ($page - 1) * $per_page;
        $records = array_slice($records, $offset, $per_page);
    }

    /** STEP 4: Add missing keys: state_name, city_name, newspaper_name, is_unlocked */
    foreach ($records as &$auction) {

        $auction['state_name'] = $this->db->select('st_name')->where('st_id', $auction['state_id'])->get('tbl_state')->row()->st_name ?? null;
        $auction['city_name'] = $this->db->select('name')->where('cid', $auction['city_id'])->get('tbl_city')->row()->name ?? null;
        $auction['newspaper_name'] = $this->db->select('name')->where('news_id', $auction['news_id'])->get('tbl_newspaper')->row()->name ?? null;
        $auction['type_of_property'] = $auction['type_of_property'] ?? null;
        $auction['date_of_inspection'] = $auction['date_of_inspection'] ?? null;

$auction['date_of_bid'] = !empty($auction['date_of_bid'])
    ? date("d-m-Y", strtotime($auction['date_of_bid']))
    : null;


        // Unlock flag handling
        if (!empty($_GET['user_id'])) {
            $paid = $this->db->select('id')
                ->where('user_id', $_GET['user_id'])
                ->where('auction_id', $auction['id'])
                ->where('payment_status', 1)
                ->get('tbl_paid_data_auction')
                ->row();

            $auction['is_unlocked'] = $paid ? true : false;
        } else {
            $auction['is_unlocked'] = false;
        }
    }

    return [
        'total' => $total_count,
        'records' => array_values($records)
    ];
}





public function get_exact_live_auction_notice(
    $current_date = null, 
    $plot_no = null, 
    $khasra_no = null, 
    $bank_name = null, 
    $colony_name = null, 
    $tehsil = null, 
    $town = null, 
    $state_id = null, 
    $city_id = null, 
    $address = null,
    $page = null, 
    $per_page = null,
    $search_tag = null,
    $reserved_amount = null, 
//     $min_amount = null,
// $max_amount = null,
    $type_of_property = null,
    $date_of_bid = null
) {

    if (is_null($current_date)) {
        date_default_timezone_set("Asia/Kolkata");
        $current_date = date("Y-m-d");
    }

    /** STEP 1: Fetch unique latest IDs using exact match filters */
    $this->db->select("MAX(id) AS id");
    $this->db->from("tbl_auction_notice");
    $this->db->where('delete_status', 1);
    $this->db->where('pn_status', 1);
    $this->db->where('finaldate_auction >=', $current_date);

    // Exact filters
    if (!empty($state_id)) $this->db->where('state_id', $state_id);
    if (!empty($city_id)) $this->db->where('city_id', $city_id);
    if (!empty($plot_no)) $this->db->where('plot_no', $plot_no);
    if (!empty($khasra_no)) $this->db->where('khasra_no', $khasra_no);
    if (!empty($bank_name)) $this->db->where('bank_name', $bank_name);
    if (!empty($colony_name)) $this->db->where('colony_name', $colony_name);
    if (!empty($tehsil)) $this->db->where('tehsil', $tehsil);
    if (!empty($town)) $this->db->where('town', $town);
    if (!empty($address)) $this->db->where('address', $address);
   if (!empty($type_of_property) && $type_of_property !== 'all') $this->db->where('type_of_property', $type_of_property);
    if (!empty($date_of_bid)) $this->db->where('date_of_bid >=', $date_of_bid);


    // Exact keyword match
    if (!empty($search_tag)) {
        $search_tag = strtolower(trim($search_tag));
        $this->db->group_start();
        $this->db->where('LOWER(name) =', $search_tag);
        $this->db->or_where('LOWER(address) =', $search_tag);
        $this->db->or_where('LOWER(bank_name) =', $search_tag);
        $this->db->or_where('LOWER(location_of_property) =', $search_tag);
        $this->db->group_end();
    }

    // Price filter
    if (!empty($reserved_amount) && $reserved_amount !== 'all') {
        $field = 'CAST(REPLACE(reserved_auction_amt, ",", "") AS DECIMAL(15,2))';
        switch ($reserved_amount) {
            case 'upto_2000000': $this->db->where("$field <=", 2000000); break;
            case '2000000_4000000': $this->db->where("$field >", 2000000)->where("$field <=", 4000000); break;
            case '4000000_6000000': $this->db->where("$field >", 4000000)->where("$field <=", 6000000); break;
            case '6000000_8000000': $this->db->where("$field >", 6000000)->where("$field <=", 8000000); break;
            case '8000000_10000000': $this->db->where("$field >", 8000000)->where("$field <=", 10000000); break;
            case 'above_10000000': $this->db->where("$field >", 10000000); break;
        }
    }

//     // $field = 'CAST(REPLACE(reserved_auction_amt, ",", "") AS DECIMAL(15,2))';

// if ($min_amount !== '' && $min_amount !== null) {
//     $this->db->where("$field >=", (int)$min_amount);
// }
// if ($max_amount !== '' && $max_amount !== null) {
//     $this->db->where("$field <=", (int)$max_amount);
// }


    // Group records
    $this->db->group_by(['plot_no', 'khasra_no', 'city_id', 'colony_name', 'town']);
    $grouped_ids_query = $this->db->get();

    if (!$grouped_ids_query) {
        log_message('error', 'QUERY FAILED: '.$this->db->last_query());
        return ['total'=>0,'records'=>[]];
    }

    $ids = array_column($grouped_ids_query->result_array(), 'id');

    if (empty($ids)) {
        return ['total'=>0,'records'=>[]];
    }

    /** STEP 2: Fetch full records for these IDs */
    $this->db->select('*');
    $this->db->from('tbl_auction_notice');
    $this->db->where_in('id', $ids);
    $this->db->order_by('date_of_notice', 'DESC');
    
    $records = $this->db->get()->result_array();

    /** STEP 3: Pagination */
    $total_count = count($records);

    if ($page && $per_page) {
        $offset = ($page - 1) * $per_page;
        $records = array_slice($records, $offset, $per_page);
    }

    /** STEP 4: Add state, city, newspaper + unlock flag */
    foreach ($records as &$auction) {

        $auction['state_name'] = $this->db->select('st_name')->where('st_id', $auction['state_id'])->get('tbl_state')->row()->st_name ?? null;
        $auction['city_name'] = $this->db->select('name')->where('cid', $auction['city_id'])->get('tbl_city')->row()->name ?? null;
        $auction['newspaper_name'] = $this->db->select('name')->where('news_id', $auction['news_id'])->get('tbl_newspaper')->row()->name ?? null;
        $auction['type_of_property'] = $auction['type_of_property'] ?? null;
          $auction['date_of_inspection'] = $auction['date_of_inspection'] ?? null;

$auction['date_of_bid'] = !empty($auction['date_of_bid'])
    ? date("d-m-Y", strtotime($auction['date_of_bid']))
    : null;


        if (!empty($_GET['user_id'])) {
            $paid = $this->db->select('id')
                ->where('user_id', $_GET['user_id'])
                ->where('auction_id', $auction['id'])
                ->where('payment_status', 1)
                ->get('tbl_paid_data_auction')
                ->row();

            $auction['is_unlocked'] = $paid ? true : false;
        } else {
            $auction['is_unlocked'] = false;
        }
    }

    return [
        'total' => $total_count,
        'records' => array_values($records)
    ];
}




     public function get_registration_details($address = null, $party_from = null, $party_to = null, 
                                           $registration_no = null, $registration_date = null, 
                                           $deed_type = null, $state_id = null, $city_id = null) {
        $this->db->select('*');
        $this->db->from('registration_details');
        $this->db->where('pn_status', '1'); // Active records

        // Apply LIKE filters for anyword search
        if (!empty($address)) {
            $this->db->like('Address', $address);
        }
        if (!empty($party_from)) {
            $this->db->like('Party_From', $party_from);
        }
        if (!empty($party_to)) {
            $this->db->like('Party_To', $party_to);
        }
        if (!empty($registration_no)) {
            $this->db->like('Registration_No', $registration_no);
        }
        if (!empty($registration_date)) {
            $this->db->where('Registration_Date', $registration_date);
        }
        if (!empty($deed_type)) {
            $this->db->like('Deed_Type', $deed_type);
        }
        if (!empty($state_id)) {
            $this->db->where('state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('city_id', $city_id);
        }

        return $this->db->get()->result_array();
    }

    public function get_exact_registration_details($address = null, $party_from = null, $party_to = null, 
                                                 $registration_no = null, $registration_date = null, 
                                                 $deed_type = null, $state_id = null, $city_id = null) {
        $this->db->select('*');
        $this->db->from('registration_details');
        $this->db->where('pn_status', '1'); // Active records

        // Apply exact match filters
        if (!empty($address)) {
            $this->db->where('Address', $address);
        }
        if (!empty($party_from)) {
            $this->db->where('Party_From', $party_from);
        }
        if (!empty($party_to)) {
            $this->db->where('Party_To', $party_to);
        }
        if (!empty($registration_no)) {
            $this->db->where('Registration_No', $registration_no);
        }
        if (!empty($registration_date)) {
            $this->db->where('Registration_Date', $registration_date);
        }
        if (!empty($deed_type)) {
            $this->db->where('Deed_Type', $deed_type);
        }
        if (!empty($state_id)) {
            $this->db->where('state_id', $state_id);
        }
        if (!empty($city_id)) {
            $this->db->where('city_id', $city_id);
        }

        return $this->db->get()->result_array();
    }

    public function get_blogs($title = null, $slug = null, $content = null, 
                             $blogpic = null, $cat = null, $date1 = null, $status = null) {
        $this->db->select('*');
        $this->db->from('tbl_blog');
        $this->db->where('status', 1); // Active blogs

        // Apply LIKE filters for anyword search
        if (!empty($title)) {
            $this->db->like('title', $title);
        }
        if (!empty($slug)) {
            $this->db->like('slug', $slug);
        }
        if (!empty($content)) {
            $this->db->like('content', $content);
        }
        if (!empty($blogpic)) {
            $this->db->like('blogpic', $blogpic);
        }
        if (!empty($cat)) {
            $this->db->like('cat', $cat);
        }
        if (!empty($date1)) {
            $this->db->where('date1', $date1);
        }
        if (!empty($status)) {
            $this->db->where('status', $status);
        }

        return $this->db->get()->result_array();
    }

    public function get_exact_blogs($title = null, $slug = null, $content = null, 
                                   $blogpic = null, $cat = null, $date1 = null, $status = null) {
        $this->db->select('*');
        $this->db->from('tbl_blog');
        $this->db->where('status', 1); // Active blogs

        // Apply exact match filters
        if (!empty($title)) {
            $this->db->where('title', $title);
        }
        if (!empty($slug)) {
            $this->db->where('slug', $slug);
        }
        if (!empty($content)) {
            $this->db->where('content', $content);
        }
        if (!empty($blogpic)) {
            $this->db->where('blogpic', $blogpic);
        }
        if (!empty($cat)) {
            $this->db->where('cat', $cat);
        }
        if (!empty($date1)) {
            $this->db->where('date1', $date1);
        }
        if (!empty($status)) {
            $this->db->where('status', $status);
        }

        return $this->db->get()->result_array();
    }


     public function search_exact_litigation($condition, $page = 1, $per_page = 10)
    {
        $offset = ($page - 1) * $per_page;
        $this->db->where($condition);
        $this->db->limit($per_page, $offset);
        $query = $this->db->get('tbl_rera_litigation');
        return $query->result();
    }

    public function count_exact_litigation($condition)
    {
        $this->db->where($condition);
        return $this->db->count_all_results('tbl_rera_litigation');
    }

    // Any word / partial search (with pagination)
    public function search_anyword_litigation($condition, $filters, $page = 1, $per_page = 10)
    {
        $offset = ($page - 1) * $per_page;
        $this->db->where('delete_status', 2);

        if (!empty($filters['p_tittle'])) $this->db->like('project_name', $filters['p_tittle']);
        if (!empty($filters['colony_name'])) {
            $this->db->group_start();
            $this->db->like('colony_name', $filters['colony_name']);
            $this->db->or_like('address', $filters['colony_name']);
            $this->db->group_end();
        }
        if (!empty($filters['area'])) {
            $this->db->group_start();
            $this->db->like('town', $filters['area']);
            $this->db->or_like('colony_name', $filters['area']);
            $this->db->group_end();
        }
        if (!empty($filters['khasra_no'])) $this->db->like('khasra_no', $filters['khasra_no']);
        if (!empty($filters['tehsil'])) $this->db->like('tehsil', $filters['tehsil']);
        if (!empty($filters['address'])) $this->db->like('address', $filters['address']);
        if (!empty($filters['state_id'])) $this->db->where('state_id', $filters['state_id']);
        if (!empty($filters['city_id'])) $this->db->where('city_id', $filters['city_id']);

        $this->db->limit($per_page, $offset);
        $query = $this->db->get('tbl_rera_litigation');
        return $query->result();
    }

    public function count_anyword_litigation($condition, $filters)
    {
        $this->db->where('delete_status', 2);

        if (!empty($filters['p_tittle'])) $this->db->like('project_name', $filters['p_tittle']);
        if (!empty($filters['colony_name'])) {
            $this->db->group_start();
            $this->db->like('colony_name', $filters['colony_name']);
            $this->db->or_like('address', $filters['colony_name']);
            $this->db->group_end();
        }
        if (!empty($filters['area'])) {
            $this->db->group_start();
            $this->db->like('town', $filters['area']);
            $this->db->or_like('colony_name', $filters['area']);
            $this->db->group_end();
        }
        if (!empty($filters['khasra_no'])) $this->db->like('khasra_no', $filters['khasra_no']);
        if (!empty($filters['tehsil'])) $this->db->like('tehsil', $filters['tehsil']);
        if (!empty($filters['address'])) $this->db->like('address', $filters['address']);
        if (!empty($filters['state_id'])) $this->db->where('state_id', $filters['state_id']);
        if (!empty($filters['city_id'])) $this->db->where('city_id', $filters['city_id']);

        return $this->db->count_all_results('tbl_rera_litigation');
    }
}
?>