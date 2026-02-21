<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Mainmodel extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	

	public function user_logs($message = null, $remark = null, $categoryid = null) 
    {   

        if($this->session->userdata('userLoginID')) {
            $user_id = $this->session->userdata('userLoginID');
            if ($user_id == NULL) {
                $user_id = "";
            }
            $data=array();
            $data['user_id']=$user_id;
            $data['browser'] = $this->agent->browser()." ".$this->agent->version();
            $data['platform'] = $this->agent->platform();
            $data['ip_address'] = $this->input->ip_address();
            $data['message']=$message;
			$data['remark']=$remark;
			$data['categoryid']=$categoryid;
            $data['log_date_time']= date('Y-m-d H:m:s');
            $data['log_source']="1";   // use Website =1 AND Mobile =2 
            $this->db->insert('tbl_user_logs', $data);
            //return $data;
            // echo "Ok";
            //exit;
        }      

    }

	public function updatedata($table, $con, $data)
	{
		$this->db->where($con);
		$this->db->update($table, $data);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}
	
    public function updatedatauspNotice($table, $con, $data)
{
    $this->db->where($con);
    $this->db->update($table, $data);
    return ($this->db->affected_rows() >= 0);
}


	public function deleteTableRowDataAjax($table, $pid, $record_id){
        $this->db->where($pid, $record_id);
        $this->db->delete($table);
        return 1;
    }

	function downloadCSVData($table) {
        $this->db->select('*');
        $this->db->from($table);
        $query = $this->db->get();
        return $query->result_array();
    }

	// status check
	

	public function state($id){

		$this->db->select('*');
		$this->db->from('tbl_state');
		$this->db->where('st_id',$id);
		$query = $this->db->get();
		return $query->row();
		  
	}

	public function dashboard_count($table, $con=""){

		$this->db->select('count(*) as count');
		$this->db->from($table);
		if (!empty($con)) {
			$this->db->where($con);
		}
		$query = $this->db->get();
		return $query->row();
		  
	}

	public function dashboard_counter($table, $field){

		$this->db->select('SUM('.$field.') as count');
		$this->db->from($table);
		$query = $this->db->get();
		return $query->row();
		  
	}
	
	public function getDataByPriority($table, $con = '', $order = 'asc') {
        $this->db->select('*');
        $this->db->from($table);
        
        if (!empty($con)) {
            $this->db->where($con);
        }
        $this->db->order_by('priority', $order); 

        $query = $this->db->get();
        return $query->result();  
    }
	
	public function getdataLimit($table, $con = '', $order = "", $order_by = "", $limit = null)
	{
		$this->db->select('*');
		$this->db->from($table);
		
		if (!empty($con)) {
			$this->db->where($con);
		}

		if (!empty($order)) {
			$this->db->order_by($order_by, $order);
		}

		if (!empty($limit)) {
			$this->db->limit($limit);
		}

		$query = $this->db->get();
		return $query->result();
	}

	public function getGroupedCities($table, $where = [])
	{
		$this->db->select('city_id');
		$this->db->from($table);
		if (!empty($where)) {
			$this->db->where($where);
		}
		$this->db->group_by('city_id');
		$query = $this->db->get();
		return $query->result();
	}

	public function dashboard_count_total($table, $con=""){

		$this->db->select('SUM(total) as count');
		$this->db->from($table);
		if (!empty($con)) {
			$this->db->where($con);
		}
		$query = $this->db->get();
		return $query->row();
		  
	}

	public function news($id){

		$this->db->select('*');
		$this->db->from('tbl_newspaper');
		$this->db->where('news_id',$id);
		$query = $this->db->get();
		return $query->row();
		  
	}
	
	public function city($id){

		$this->db->select('*');
		$this->db->from('tbl_city');
		$this->db->where('cid',$id);
		$query = $this->db->get();
		return $query->row();
		  
	}

	public function gettablerow($table, $con)
	{
		$this->db->select('*');
		$this->db->from($table);
		$this->db->where($con);
		$query = $this->db->get();
		return $query->row();
	}
	public function getstatusrow($table, $con)
	{
		 //print_r($con);
		 //die();
		$this->db->select('*');
		$this->db->from($table);
		$this->db->where($con);
		$query = $this->db->get();
		return $query->row();
	}

	public function getmytable($table)
	{
		$this->db->select('*');
		$this->db->from($table);
		$query = $this->db->get();
		return $query->result();
	}


	public function getable($table)
	{
		$this->db->select('*');
		$this->db->from($table);
		$query = $this->db->get();
		return $query->row();
	}
	public function get_data($table, $con, $id = 'id', $order = 'desc')
	{
		$this->db->select('*');
		$this->db->where($con);
		$this->db->order_by($id, $order);
		$data = $this->db->get($table);
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return false;
		}
	}
	public function get_more($table, $likecon, $from_limit, $to_limit)
	{
		$this->db->select('*');
		if (array_key_exists('adv_name', $likecon)) {
			if ($likecon['adv_name'] != '') {
				$this->db->where("name LIKE '%".$likecon['adv_name']."%'");     
			}
		}
		
		if (array_key_exists('city', $likecon)) {
			if ($likecon['city'] != '') {
				$this->db->where('city', $likecon['city']);
			}
		}

		$this->db->where('status', $likecon['status']);
		$this->db->where('delete_status', $likecon['status']);
		
		$this->db->limit($to_limit, $from_limit);
		$query = $this->db->get($table);
		
		return $query->result();
	}

	function searchadvocatebtn($table, $likecon ,$limit = 24,$offset=0) {
    $this->db->select('*');
    
    if (array_key_exists('adv_name', $likecon) && !empty($likecon['adv_name'])) {
        $this->db->where("name LIKE '%" . $this->db->escape_like_str($likecon['adv_name']) . "%'");
    }
    
    if (array_key_exists('city', $likecon) && !empty($likecon['city'])) {
        $this->db->where('city', $likecon['city']);
    }
    
    if (array_key_exists('address', $likecon) && !empty($likecon['address'])) {
        $this->db->where("address LIKE '%" . $this->db->escape_like_str($likecon['address']) . "%'");
    }
    
    if (array_key_exists('experience', $likecon) && !empty($likecon['experience'])) {
        // Parse experience range (e.g., "5-10" or "20+")
        $current_year = 2025;
        if ($likecon['experience'] === '20+') {
            $this->db->where("($current_year - operating_from) >= 20");
        } else {
            list($min, $max) = explode('-', $likecon['experience']);
            $this->db->where("($current_year - operating_from) >= " . (int)$min);
            if ($max) {
                $this->db->where("($current_year - operating_from) <= " . (int)$max);
            }
        }
        // Ensure operating_from is numeric to avoid invalid calculations
        $this->db->where('operating_from REGEXP "^[0-9]{4}$"');
    }
    
    $this->db->where('status', 1);
    $this->db->where('delete_status', 1);
    $this->db->limit((int)$limit, (int)$offset);
    
    $query = $this->db->get($table);
    return $query->result();
}


	public function getablerow($table, $con)
	{
		$this->db->select('*');
		$this->db->from($table);
		$this->db->where($con);
		$query = $this->db->get();
		return $query->row();
	}

public function getdata($table, $where = [], $order = '', $order_by = '', $limit = '', $offset = '')
{
    if (!empty($where)) {
        $this->db->where($where);
    }
    if (!empty($order_by)) {
        $this->db->order_by($order_by, $order);
    }
    if ($limit !== '' && $offset !== '') {
        $this->db->limit($limit, $offset);
    } elseif ($limit !== '') {
        $this->db->limit($limit);
    }
    $query = $this->db->get($table);
    return $query->result();
}

public function getdatah($table, $con = '', $order = 'desc', $order_by = 'id')
{
    $this->db->select('*');
    $this->db->from($table);
    if (!empty($con)) {
        $this->db->where($con);
    }
    $this->db->order_by($order_by, $order);
    $query = $this->db->get();
    return $query->result();
}
	public function getdata1($table, $con = '', $order = "", $order_by = "")
	{
		$this->db->select('*');
		$this->db->from($table);
		$this->db->like('name', "name", 'before');
		if (!empty($con)) {
			$this->db->where($con);
		}
		if (!empty($order)) {
			$this->db->order_by($order_by, $order);
		}
		$query = $this->db->get();
		// 	print_r($this->db->last_query());    
// 		die();
		return $query->result();
	}

	public function adddata($table, $data)
	{
	
		$this->db->insert($table, $data);
		if ($this->db->affected_rows() > 0) {
			return $this->db->insert_id();
		} else {
			return false;
		}
	}

	public function truncatedata($table, $con)
	{
		$this->db->where('sid', $con);
		$this->db->delete($table);

		// 		$this->db->truncate($table);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}

	public function getCity()
	{
		$sql = "SELECT tbl_state.st_name,tbl_city.st_id,tbl_city.name as city_name,tbl_city.cid FROM `tbl_city`
		INNER JOIN tbl_state ON tbl_city.st_id=tbl_state.st_id
		WHERE tbl_city.delete_status=2 order by tbl_city.name ASC";
		$query = $this->db->query($sql);
		$result = $query->result();
		return $result;
	}

	public function getPublicNotice()
	{
		$sql = "SELECT tbl_public_notice.name,tbl_public_notice.pn_status,tbl_public_notice.pn_id,tbl_public_notice.pn_img,tbl_public_notice.publish_date,tbl_legal_service_cat.title as notice_name,tbl_newspaper.name as newspaper,tbl_state.st_name,tbl_city.name as city_name FROM `tbl_public_notice`
		INNER JOIN tbl_legal_service_cat ON tbl_public_notice.nt_id=tbl_legal_service_cat.d_id
		INNER JOIN tbl_newspaper ON tbl_public_notice.news_id=tbl_newspaper.news_id
		INNER JOIN tbl_state ON tbl_public_notice.state_id=tbl_state.st_id
		INNER JOIN tbl_city ON tbl_public_notice.city_id=tbl_city.cid
		WHERE tbl_public_notice.delete_status=2";
		$query = $this->db->query($sql);
		$result = $query->result();
		return $result;
	}



	function getPublicNoticePaggi($limit, $offset, $count=false)
    {   
		if($this->session->userdata('search_name')!=''){ 
            $this->db->where("tpn.name LIKE '%".$this->session->userdata('search_name')."%'");   
        }
		if($this->session->userdata('search_plot')!=''){ 
            $this->db->where("tpn.plot_no LIKE '%".$this->session->userdata('search_plot')."%'");   
        }
        if($this->session->userdata('search_colony_name')!=''){ 
            $this->db->where("tpn.colony_name LIKE '%".$this->session->userdata('search_colony_name')."%'");   
        }
         if($this->session->userdata('search_town')!=''){ 
            $this->db->where("tpn.town LIKE '%".$this->session->userdata('search_town')."%'");   
        }
        if($this->session->userdata('search_plot')!=''){ 
            $this->db->where("tpn.plot_no LIKE '%".$this->session->userdata('search_plot')."%'");   
        }
		if($this->session->userdata('search_khasra')!=''){ 
            $this->db->where("tpn.khasra_no LIKE '%".$this->session->userdata('search_khasra')."%'");   
        }
		if($this->session->userdata('search_nt_id')!=''){ 
            $this->db->where('tpn.nt_id', $this->session->userdata('search_nt_id'));   
        }
		if($this->session->userdata('search_news_id')!=''){ 
            $this->db->where('tpn.news_id', $this->session->userdata('search_news_id'));   
        }
		if($this->session->userdata('search_pn_status')!=''){ 
            $this->db->where('tpn.pn_status', $this->session->userdata('search_pn_status'));   
        }
		if($this->session->userdata('search_state_id')!=''){ 
            $this->db->where('tpn.state_id', $this->session->userdata('search_state_id'));   
        }
		if($this->session->userdata('search_city_id')!=''){ 
            $this->db->where('tpn.city_id', $this->session->userdata('search_city_id'));   
        }

		$this->db->select('tpn.name,tpn.plot_no,tpn.khasra_no,tpn.pn_status,tpn.pn_id,tpn.pn_img,tpn.publish_date,tpn.colony_name,tpn.town,tc.name as city_name,,ts.st_name,tn.name as newspaper,tlsc.title as notice_name');
		$this->db->join('tbl_city as tc','tpn.city_id=tc.cid', 'left');
		$this->db->join('tbl_state as ts','tpn.state_id=ts.st_id', 'left');
		$this->db->join('tbl_newspaper as tn','tpn.news_id=tn.news_id', 'left');
		$this->db->join('tbl_legal_service_cat as tlsc','tpn.nt_id=tlsc.d_id', 'left');
        $this->db->order_by('tpn.pn_id', 'DESC');
        if($count === false)
		{
			$this->db->limit($limit,$offset);
		}
        
        $query=$this->db->get('tbl_public_notice as tpn'); 
        
        if($count === true)
		{
			return $query->num_rows();
		}
        if($query->num_rows()>0) { 
            return $query->result();
        }else{
            return 0;
        } 
    }

		function getReraPaggi($limit, $offset, $count = false)
{   
    if($this->session->userdata('search_name') != '') { 
        $this->db->where("tpn.name LIKE '%".$this->session->userdata('search_name')."%'");   
    }
    if($this->session->userdata('search_plot') != '') { 
        $this->db->where("tpn.plot_no LIKE '%".$this->session->userdata('search_plot')."%'");   
    }
    if($this->session->userdata('search_khasra') != '') { 
        $this->db->where("tpn.khasra_no LIKE '%".$this->session->userdata('search_khasra')."%'");   
    }
    if($this->session->userdata('search_reg_no') != '') { 
        $this->db->where("tpn.rera_regno LIKE '%".$this->session->userdata('search_reg_no')."%'");   
    }
    if($this->session->userdata('search_pn_status') != '') { 
        $this->db->where('tpn.pn_status', $this->session->userdata('search_pn_status'));   
    }
    if($this->session->userdata('search_city_id') != '') { 
        $this->db->where('tpn.city_id', $this->session->userdata('search_city_id'));   
    }

     if($this->session->userdata('search_town') != '') { 
        $this->db->where('tpn.town', $this->session->userdata('search_town'));   
    }

    // ✅ Added tpn.rera_regno in select, and kept existing structure untouched
    $this->db->select('
        tpn.id,
        tpn.name,
        tpn.plot_no,
        tpn.khasra_no,
        tpn.rera_regno,
        tpn.town,
        tpn.pn_status,
        tpn.pn_img,
        tc.name as city_name,
        ts.st_name
    ');

    $this->db->join('tbl_city as tc', 'tpn.city_id = tc.cid', 'left');
    $this->db->join('tbl_state as ts', 'tpn.state_id = ts.st_id', 'left');
    $this->db->order_by('tpn.id', 'DESC');

    if($count === false) {
        $this->db->limit($limit, $offset);
    }

    $query = $this->db->get('tbl_rera as tpn');

    if($count === true) {
        return $query->num_rows();
    }

    if($query->num_rows() > 0) { 
        return $query->result();
    } else {
        return 0;
    }
}

	function getAdvocatePaggi($limit, $offset, $count=false)
    {   
		if($this->session->userdata('search_name')!=''){ 
            $this->db->where("tpn.name LIKE '%".$this->session->userdata('search_name')."%'");   
        }

		if($this->session->userdata('search_mobile')!=''){ 
            $this->db->where("tpn.cno LIKE '%".$this->session->userdata('search_mobile')."%'");   
        }

		if($this->session->userdata('search_verify_status')!=''){ 
            $this->db->where('tpn.verify_status', $this->session->userdata('search_verify_status'));   
        }
		
		if($this->session->userdata('search_city_id')!=''){ 
            $this->db->where('tpn.city', $this->session->userdata('search_city_id'));   
        }

		$this->db->select('tpn.name, tpn.cno as mobile, tpn.verify_status, tpn.m_id, tpn.upload_file, tc.name as city_name, ts.st_name');
		$this->db->join('tbl_city as tc','tpn.city=tc.cid', 'left');
		$this->db->join('tbl_state as ts','tpn.state_id=ts.st_id', 'left');
        $this->db->order_by('tpn.m_id', 'DESC');
        if($count === false)
		{
			$this->db->limit($limit,$offset);
		}
        
        $query=$this->db->get('tbl_members as tpn'); 
        
        if($count === true)
		{
			return $query->num_rows();
		}
        if($query->num_rows()>0) { 
            return $query->result();
        }else{
            return 0;
        } 
    }


	function getCertificateContactList($limit, $offset, $count=false)
    {   
		if($this->session->userdata('search_name')!=''){ 
            $this->db->where("tpn.uname LIKE '%".$this->session->userdata('search_name')."%'");   
        }

		if($this->session->userdata('search_mobile')!=''){ 
            $this->db->where("tpn.mobile LIKE '%".$this->session->userdata('search_mobile')."%'");   
        }

		if($this->session->userdata('search_verify_status')!=''){ 
            $this->db->where('tpn.payment_status', $this->session->userdata('search_verify_status'));   
        }
		if($this->session->userdata('search_city_id')!=''){ 
            $this->db->where("tpn.city LIKE '%".$this->session->userdata('search_city_id')."%'");   
        }

		$this->db->select('tpn.*');
		
		
        $this->db->order_by('tpn.id', 'DESC');
        if($count === false)
		{
			$this->db->limit($limit,$offset);
		}
        
        $query=$this->db->get('certificate_contact as tpn'); 
        
        if($count === true)
		{
			return $query->num_rows();
		}
        if($query->num_rows()>0) { 
            return $query->result();
        }else{
            return 0;
        } 
    }


	function getTcpPaggi($limit, $offset, $count=false)
    {   
		if($this->session->userdata('search_name')!=''){ 
            $this->db->where("tpn.name LIKE '%".$this->session->userdata('search_name')."%'");   
        }
		if($this->session->userdata('search_plot')!=''){ 
            $this->db->where("tpn.plot_no LIKE '%".$this->session->userdata('search_plot')."%'");   
        }
		if($this->session->userdata('search_khasra')!=''){ 
            $this->db->where("tpn.khasra_no LIKE '%".$this->session->userdata('search_khasra')."%'");   
        }
		/*if($this->session->userdata('search_proprietor_name')!=''){ 
            $this->db->where("tpn.proprietor_name LIKE '%".$this->session->userdata('search_proprietor_name')."%'");   
        }
		if($this->session->userdata('search_pn_status')!=''){ 
            $this->db->where('tpn.pn_status', $this->session->userdata('search_pn_status'));   
        }*/
        if($this->session->userdata('search_town')!=''){ 
            $this->db->where("tpn.town LIKE '%".$this->session->userdata('search_town')."%'");   
        } 
		
		if($this->session->userdata('search_city_id')!=''){ 
            $this->db->where('tpn.city_id', $this->session->userdata('search_city_id'));   
        }

		$this->db->select('tpn.name, tpn.khasra_no, tpn.pn_status, tpn.id, tpn.approval_date,tpn.town, tpn.dev_name, tpn.p_tittle, tpn.proprietor_name, tc.name as city_name, ts.st_name');
		$this->db->join('tbl_city as tc','tpn.city_id=tc.cid', 'left');
		$this->db->join('tbl_state as ts','tpn.state_id=ts.st_id', 'left');
        $this->db->order_by('tpn.id', 'DESC');
        if($count === false)
		{
			$this->db->limit($limit,$offset);
		}
        
        $query=$this->db->get('tbl_tncp as tpn'); 
        
        if($count === true)
		{
			return $query->num_rows();
		}
        if($query->num_rows()>0) { 
            return $query->result();
        }else{
            return 0;
        } 
    }
function getPublicAuctionPaggi($limit, $offset, $count=false)
{   
    // Filters
    if($this->session->userdata('search_name')!=''){ 
        $this->db->like('tpn.name', $this->session->userdata('search_name'));
    }
    if($this->session->userdata('search_plot')!=''){ 
        $this->db->like('tpn.plot_no', $this->session->userdata('search_plot'));
    }
    if($this->session->userdata('search_khasra')!=''){ 
        $this->db->like('tpn.khasra_no', $this->session->userdata('search_khasra'));
    }
    if($this->session->userdata('search_pn_status')!=''){ 
        $this->db->where('tpn.pn_status', $this->session->userdata('search_pn_status'));
    }
    if($this->session->userdata('search_state_id')!=''){ 
        $this->db->where('tpn.state_id', $this->session->userdata('search_state_id'));
    }
    if($this->session->userdata('search_colony_name')!=''){ 
        $this->db->like('tpn.colony_name', $this->session->userdata('search_colony_name'));
    }
    if($this->session->userdata('search_town')!=''){ 
        $this->db->like('tpn.town', $this->session->userdata('search_town'));
    }
    if($this->session->userdata('search_city_id')!=''){ 
        $this->db->where('tpn.city_id', $this->session->userdata('search_city_id'));
    }

    // Updated select with new fields
    $this->db->select('
        tpn.name,
        tpn.plot_no,
        tpn.khasra_no,
        tpn.pn_status,
        tpn.id as id,
        tpn.date_of_notice,
        tpn.bank_name,
tpn.colony_name,
tpn.town,
        tpn.date_of_inspection,
        tpn.date_of_bid,
        tpn.type_of_property,

        tc.name as city_name,
        ts.st_name
    ');

    $this->db->join('tbl_city as tc','tpn.city_id=tc.cid', 'left');
    $this->db->join('tbl_state as ts','tpn.state_id=ts.st_id', 'left');
    $this->db->order_by('tpn.id', 'DESC');

    if($count === false){
        $this->db->limit($limit,$offset);
    }
    
    $query = $this->db->get('tbl_auction_notice as tpn'); 
    
    return ($count === true) 
        ? $query->num_rows() 
        : ($query->num_rows() > 0 ? $query->result() : 0);
}


	function getPropertyCourtPaggi($limit, $offset, $count=false)
    {   
		if($this->session->userdata('search_name')!=''){ 
            $this->db->where("tpn.name LIKE '%".$this->session->userdata('search_name')."%'");   
        }
        if($this->session->userdata('search_respondant')!=''){ 
            $this->db->where("tpn.respondant LIKE '%".$this->session->userdata('search_respondant')."%'");   
        }
        if($this->session->userdata('search_town')!=''){ 
            $this->db->where("tpn.town LIKE '%".$this->session->userdata('search_town')."%'");   
        }
		if($this->session->userdata('search_plot')!=''){ 
            $this->db->where("tpn.plot_no LIKE '%".$this->session->userdata('search_plot')."%'");   
        }
		if($this->session->userdata('search_khasra')!=''){ 
            $this->db->where("tpn.khasra_no LIKE '%".$this->session->userdata('search_khasra')."%'");   
        }
		
		if($this->session->userdata('search_pn_status')!=''){ 
            $this->db->where('tpn.pn_status', $this->session->userdata('search_pn_status'));   
        }
		if($this->session->userdata('search_state_id')!=''){ 
            $this->db->where('tpn.state_id', $this->session->userdata('search_state_id'));   
        }
		if($this->session->userdata('search_city_id')!=''){ 
            $this->db->where('tpn.city_id', $this->session->userdata('search_city_id'));   
        }

		$this->db->select('tpn.name, tpn.plot_no, tpn.khasra_no, tpn.pn_status, tpn.id as id, tpn.court_name, tpn.respondant,tpn.town, tc.name as city_name, ts.st_name');
		$this->db->join('tbl_city as tc','tpn.city_id=tc.cid', 'left');
		$this->db->join('tbl_state as ts','tpn.state_id=ts.st_id', 'left');
        $this->db->order_by('tpn.id', 'DESC');
        if($count === false)
		{
			$this->db->limit($limit,$offset);
		}
        
        $query=$this->db->get('tbl_property_courtcase as tpn'); 
        
        if($count === true)
		{
			return $query->num_rows();
		}
        if($query->num_rows()>0) { 
            return $query->result();
        }else{
            return 0;
        } 
    }

	

	public function getPublicrera()
	{
		$sql = "SELECT tbl_rera.name,tbl_rera.pn_status,tbl_rera.pn_id,tbl_rera.pn_img,tbl_rera.publish_date,tbl_legal_service_cat.title as notice_name,tbl_newspaper.name as newspaper,tbl_state.st_name,tbl_city.name as city_name FROM `tbl_rera`
		INNER JOIN tbl_legal_service_cat ON tbl_rera.nt_id=tbl_legal_service_cat.d_id
		INNER JOIN tbl_newspaper ON tbl_rera.news_id=tbl_newspaper.news_id
		INNER JOIN tbl_state ON tbl_rera.state_id=tbl_state.st_id
		INNER JOIN tbl_city ON tbl_rera.city_id=tbl_city.cid
		WHERE tbl_rera.delete_status=2";
		$query = $this->db->query($sql);
		$result = $query->result();
		return $result;
	}

	public function getPublicNoticeById($pn_id)
	{
		$sql = "SELECT tbl_public_notice.*,tbl_legal_service_cat.title as notice_name,tbl_newspaper.name as newspaper,tbl_state.st_name,tbl_city.name as city_name FROM `tbl_public_notice`
		INNER JOIN tbl_legal_service_cat ON tbl_public_notice.nt_id=tbl_legal_service_cat.d_id
		INNER JOIN tbl_newspaper ON tbl_public_notice.news_id=tbl_newspaper.news_id
		INNER JOIN tbl_state ON tbl_public_notice.state_id=tbl_state.st_id
		INNER JOIN tbl_city ON tbl_public_notice.city_id=tbl_city.cid
		WHERE tbl_public_notice.delete_status=2 and pn_id=" . $pn_id;
		$query = $this->db->query($sql);
		$row = $query->row();
		return $row;
	}



	function getMembers($str = "")
	{

		$sql = "SELECT tbl_members.*,tbl_city.name as city_name,tbl_state.st_name FROM `tbl_members`
		LEFT JOIN tbl_city ON tbl_members.city=tbl_city.cid
		LEFT JOIN tbl_state ON tbl_members.state_id=tbl_state.st_id
		WHERE tbl_members.delete_status=1" . $str;

		$query = $this->db->query($sql);
		$result = $query->result();
		return $result;
	}
	function getMemberById($m_id)
	{
		$sql = "SELECT tbl_members.*,tbl_city.name as city_name,tbl_state.st_name FROM `tbl_members`
		LEFT JOIN tbl_city ON tbl_members.city=tbl_city.cid
		LEFT JOIN tbl_state ON tbl_members.state_id=tbl_state.st_id
		WHERE tbl_members.delete_status=1 and m_id=" . $m_id;
		$query = $this->db->query($sql);
		$row = $query->row();
		return $row;
	}
	function getMaxServiceOrder($tabl, $con)
	{
		$this->db->select_max('s_order');
		$this->db->where($con);
		$query = $this->db->get($tabl);
		$row = $query->row();
		$max_order = $row->s_order + 1;
		return $max_order;
	}

	function search_category($table, $keyval, $sid)
	{
		$this->db->select('*');
		$this->db->where('sid', 1);
		$this->db->where('d_status', 2);
		$this->db->like('title', $keyval, 'both');
		$query = $this->db->get($table);
		return $query->result();
	}
	function search_legal_category($table, $keyval)
	{
		$this->db->select('*');
		$this->db->where('d_status', 2);
		$this->db->like('title', $keyval, 'both');
		$query = $this->db->get($table);
		return $query->result();
	}
	function search_advocate($table, $value)
	{
		$this->db->select('*');
		$this->db->where('city', $value);
		$query = $this->db->get($table);
		return $query->result();
	}

	public function deleterrow($table, $col, $id)
	{
		$this->db->where($col, $id);
		$this->db->delete($table);
		if ($this->db->affected_rows() > 0) {
			return true;
		} else {
			return false;
		}
	}
	

	function search($table, $keyval, $con)
	{
		$this->db->select('*');
		$this->db->where($con);
		$this->db->like('address', $keyval, 'both');
		$query = $this->db->get($table);
		return $query->result();
	}
	public function getauction()
	{
		$this->db->select('tbl_auction_notice.*,tbl_city.name as city_name, tbl_state.st_name');
		$this->db->join('tbl_city', 'tbl_city.cid = tbl_auction_notice.city_id ', 'inner');
		$this->db->join('tbl_state', 'tbl_state.st_id = tbl_auction_notice.state_id', 'inner');
		$this->db->where('tbl_auction_notice.delete_status', 1);
		$data = $this->db->get('tbl_auction_notice');
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return false;
		}

	}


	public function getPublicauctionById($id)
	{
		$this->db->select('tbl_auction_notice.*,tbl_city.name as city_name, tbl_state.st_name');
		$this->db->join('tbl_city', 'tbl_city.cid = tbl_auction_notice.city_id ', 'inner');
		$this->db->join('tbl_state', 'tbl_state.st_id = tbl_auction_notice.state_id', 'inner');
		$this->db->where('tbl_auction_notice.delete_status', 1);
		$this->db->where('tbl_auction_notice.id', $id);
		$data = $this->db->get('tbl_auction_notice');
		if ($data->num_rows() > 0) {
			return $data->row();
		} else {
			return false;
		}
	}

	function search_property_CourtCase($table, $likecon)
	{

		$this->db->select('*');

		if (array_key_exists('name', $likecon)) {
			if ($likecon['name'] != '') {
				$this->db->or_like('name', $likecon['name'], 'both');
			}
		}
		if (array_key_exists('state_id', $likecon)) {
			if ($likecon['state_id'] != '') {
				$this->db->where('state_id', $likecon['state_id']);
			}
		}
		if (array_key_exists('city_id', $likecon)) {
			if ($likecon['city_id'] != '') {
				$this->db->where('city_id', $likecon['city_id']);
			}
		}


		if (array_key_exists('case_no', $likecon)) {
			if ($likecon['case_no'] != '') {
				$this->db->where('case_no', $likecon['case_no']);
			}
		}
		if (array_key_exists('crn_no', $likecon)) {
			if ($likecon['crn_no'] != '') {
				$this->db->where('crn_no', $likecon['crn_no']);
			}
		}

		if (array_key_exists('khasra_no', $likecon)) {
			if ($likecon['khasra_no'] != '') {
				$find_con = $likecon['khasra_no'];
				//$this->db->where("find_in_set('$find_con', khasra_no)");
				$this->db->like('khasra_no',$likecon['khasra_no'],'both');
			}
		}
		
		if (array_key_exists('respondant', $likecon)) {
			if ($likecon['respondant'] != '') {
				$this->db->like('respondant', $likecon['respondant'], 'both');
			}
		}

		if (array_key_exists('property_address', $likecon)) {
			if ($likecon['property_address'] != '') {
				$this->db->like('property_address', $likecon['property_address'], 'both');
			}
		}

		if (array_key_exists('court_name', $likecon)) {
			if ($likecon['court_name'] != '') {
				$this->db->like('court_name', $likecon['court_name'], 'both');
			}
		}
		if (array_key_exists('colony_name', $likecon)) {
			if ($likecon['colony_name'] != '') {
				$this->db->like('colony_name', $likecon['colony_name'], 'both');
			}
		}
		if (array_key_exists('town', $likecon)) {
			if ($likecon['town'] != '') {
				$this->db->like('town', $likecon['town'], 'both');
			}
		}
		if (array_key_exists('tehsil', $likecon)) {
			if ($likecon['tehsil'] != '') {
				$this->db->like('tehsil', $likecon['tehsil'], 'both');
			}
		}
		if (array_key_exists('address', $likecon)) {
			if ($likecon['address'] != '') {
				$this->db->like('address', $likecon['address'], 'both');
			}
		}
		$query = $this->db->get($table);
		//	print_r($this->db->last_query());    
//         die();
		return $query->result();

	}
	function searchadvacerera($table, $likecon)
	{
		$this->db->select('*');
		if (array_key_exists('name', $likecon)) {

			$this->db->like('name', $likecon['name'], 'both');
		}
		
		if (array_key_exists('state_id', $likecon)) {
			if ($likecon['state_id'] != '') {
				$this->db->where('state_id', $likecon['state_id']);
			}
		}
		if (array_key_exists('city_id', $likecon)) {
			if ($likecon['city_id'] != '') {
				$this->db->where('city_id', $likecon['city_id']);
			}
		}

        if (!empty($likecon['plot_or_khasra'] ?? '')) {
        $this->db->group_start();
        $this->db->like('plot_no', $likecon['plot_or_khasra'], 'both');
        $this->db->or_like('khasra_no', $likecon['plot_or_khasra'], 'both');
        $this->db->group_end();
    }

		if (array_key_exists('plot_no', $likecon)) {
			if ($likecon['plot_no'] != '') {
				$this->db->like('plot_no', $likecon['plot_no'], 'both');
			}
		}
		if (array_key_exists('khasra_no', $likecon)) {
			if ($likecon['khasra_no'] != '') {
				$this->db->like('khasra_no', $likecon['khasra_no'], 'both');
			}
		}
    
        if (!empty($likecon['colony_or_town'] ?? '')) {
        $val = strtolower($likecon['colony_or_town']);
        $this->db->group_start();
        $this->db->like('colony_name', $val, 'both');
        $this->db->or_like('LOWER(town)', $val, 'both');
        $this->db->or_like('LOWER(address)', $val, 'both');
        $this->db->group_end();
    }
		if (array_key_exists('colony_name', $likecon)) {
			if ($likecon['colony_name'] != '') {
				$this->db->like('colony_name', $likecon['colony_name'], 'both');
			}
		}
		if (array_key_exists('town', $likecon)) {
			if ($likecon['town'] != '') {
				$this->db->like('town', $likecon['town'], 'both');
			}
		}
    
		if (array_key_exists('tehsil', $likecon)) {
			if ($likecon['tehsil'] != '') {
				$this->db->like('tehsil', $likecon['tehsil'], 'both');
			}
		}
        
		if (array_key_exists('address', $likecon)) {
			if ($likecon['address'] != '') {
				$this->db->like('address', $likecon['address'], 'both');
			}
		}
    

		$query = $this->db->get($table);
		
		return $query->result();

	}


function searchadvacenotice($table, $likecon)
{
    $this->db->select('*');
    if (array_key_exists('news_id', $likecon)) {
        $this->db->where('news_id', $likecon['news_id']);
    }
    if (array_key_exists('nt_id', $likecon)) {
        $this->db->where('nt_id', $likecon['nt_id']);
    }
    if (array_key_exists('name', $likecon)) {
        if ($likecon['name'] != '') {
            $this->db->like('name', $likecon['name'], 'both');
        }
    }
    if (array_key_exists('state_id', $likecon)) {
        if ($likecon['state_id'] != '') {
            $this->db->where('state_id', $likecon['state_id']);
        }
    }
    if (array_key_exists('city_id', $likecon)) {
        if ($likecon['city_id'] != '') {
            $this->db->where('city_id', $likecon['city_id']);
        }
    }
    if (array_key_exists('publish_date>=', $likecon)) {
        if ($likecon['publish_date>='] != '') {
            $this->db->where('publish_date>=', $likecon['publish_date>=']);
        }
    }
    if (array_key_exists('publish_date<=', $likecon)) {
        if ($likecon['publish_date<='] != '') {
            $this->db->where('publish_date<=', $likecon['publish_date<=']);
        }
    }
    if (array_key_exists('plot_no', $likecon)) {
        if ($likecon['plot_no'] != '') {
            $this->db->like('plot_no', $likecon['plot_no'], 'both');
        }
    }
    if (array_key_exists('khasra_no', $likecon)) {
        if ($likecon['khasra_no'] != '') {
            $this->db->like('khasra_no', $likecon['khasra_no'], 'both');
        }
    }
    if (array_key_exists('colony_name', $likecon)) {
        if ($likecon['colony_name'] != '') {
            $this->db->group_start()
                ->like('colony_name', $likecon['colony_name'], 'both')
                ->or_like('address', $likecon['colony_name'], 'both')
                ->group_end();
        }
    }
    if (array_key_exists('town', $likecon)) {
        if ($likecon['town'] != '') {
            $this->db->group_start()
                ->like('town', $likecon['town'], 'both')
                ->or_like('address', $likecon['town'], 'both')
                ->group_end();
        }
    }
    if (array_key_exists('tehsil', $likecon)) {
        if ($likecon['tehsil'] != '') {
            $this->db->like('tehsil', $likecon['tehsil'], 'both');
        }
    }
    if (array_key_exists('address', $likecon)) {
        if ($likecon['address'] != '') {
            $this->db->like('address', $likecon['address'], 'both');
        }
    }
    $query = $this->db->get($table);
    log_message('debug', 'SQL Query: ' . $this->db->last_query());
    return $query->result();
}

	function searchadvaceauction($table, $likecon)
	{
		// print_r($likecon);
		// die();

		$this->db->select('*');
		if (array_key_exists('name', $likecon)) {
			if ($likecon['name'] != '') {
				$this->db->like('name', $likecon['name'], 'both');
			}
		}

		if (array_key_exists('bank_name', $likecon)) {
			if ($likecon['bank_name'] != '') {
				$this->db->like('bank_name', $likecon['bank_name'], 'both');
			}
		}
		/*	if(array_key_exists('state_id',$likecon)){
			if($likecon['state_id']!=''){
				$this->db->like('state_id',$likecon['state_id'],'both');
			}
		}
		
		*/
		if (array_key_exists('state_id', $likecon)) {
			if ($likecon['state_id'] != '') {
				$this->db->where('state_id', $likecon['state_id']);
			}
		}
		if (array_key_exists('city_id', $likecon)) {
			if ($likecon['city_id'] != '') {
				$this->db->where('city_id', $likecon['city_id']);
			}
		}
		if (array_key_exists('date_of_notice>=', $likecon)) {
			if ($likecon['date_of_notice>='] != '') {
				$this->db->where('date_of_notice>=', $likecon['date_of_notice>=']);
			}
		}
		if (array_key_exists('date_of_notice<=', $likecon)) {
			if ($likecon['date_of_notice<='] != '') {
				$this->db->where('date_of_notice<=', $likecon['date_of_notice<=']);
			}
		}
		if (array_key_exists('plot_no', $likecon)) {
			if ($likecon['plot_no'] != '') {
				$this->db->like('plot_no', $likecon['plot_no'], 'both');
			}
		}
		if (array_key_exists('khasra_no', $likecon)) {
			if ($likecon['khasra_no'] != '') {
				$this->db->like('khasra_no', $likecon['khasra_no'], 'both');
			}
		}
		if (array_key_exists('colony_name', $likecon)) {
			if ($likecon['colony_name'] != '') {
				$this->db->like('colony_name', $likecon['colony_name'], 'both');
			}
		}
	if (array_key_exists('town', $likecon)) {
    if ($likecon['town'] != '') {
        $this->db->like('town', $likecon['town'], 'both');
    }
}
		if (array_key_exists('address', $likecon)) {
			if ($likecon['address'] != '') {
				$this->db->like('address', $likecon['address'], 'both');
			}
		}
		
		if (array_key_exists('tehsil', $likecon)) {
			if ($likecon['tehsil'] != '') {
				$this->db->like('tehsil', $likecon['tehsil'], 'both');
			}
		}
		$query = $this->db->get($table);
		// 		echo $this->db->last_query();    
//          die();
		return $query->result();


	}


	function searchadvacelitigation($table, $likecon)
	{
		// print_r($likecon);
		// die();

		$this->db->select('*');
		if (array_key_exists('project_name', $likecon)) {
			if ($likecon['project_name'] != '') {
				$this->db->where("project_name LIKE '%".$likecon['project_name']."%'");     
			}
		}

		if (array_key_exists('khasra_no', $likecon)) {
			$this->db->or_like('khasra_no', $likecon['khasra_no']);
		}
		
		if (array_key_exists('state_id', $likecon)) {
			if ($likecon['state_id'] != '') {
				$this->db->where('state_id', $likecon['state_id']);
			}
		}
		if (array_key_exists('city_id', $likecon)) {
			if ($likecon['city_id'] != '') {
				$this->db->where('city_id', $likecon['city_id']);
			}
		}
		
		if (array_key_exists('colony_name', $likecon)) {
			if ($likecon['colony_name'] != '') {
				$this->db->like('colony_name', $likecon['colony_name'], 'both');
			}
		}
		if (array_key_exists('town', $likecon)) {
			if ($likecon['town'] != '') {
				$this->db->like('town', $likecon['town'], 'both');
			}
		}
		if (array_key_exists('tehsil', $likecon)) {
			if ($likecon['tehsil'] != '') {
				$this->db->like('tehsil', $likecon['tehsil'], 'both');
			}
		}
		if (array_key_exists('address', $likecon)) {
			if ($likecon['address'] != '') {
				$this->db->like('address', $likecon['address'], 'both');
			}
		}
		$query = $this->db->get($table);
		
		return $query->result();


	}

	

	
	function searchloanconsultant($table, $likecon)
	{
		

		$this->db->select('*');

		if (array_key_exists('dsa_name', $likecon)) {
			if ($likecon['dsa_name'] != '') {
				$this->db->like('dsa_name', $likecon['dsa_name']);
			}
		}
		if (array_key_exists('contact_no', $likecon)) {
			if ($likecon['contact_no'] != '') {
				$this->db->like('contact_no', $likecon['contact_no']);
			}
		}

		if (array_key_exists('city_id', $likecon)) {
			if ($likecon['city_id'] != '') {
				$this->db->where('city_id', $likecon['city_id']);
			}
		}

		if (array_key_exists('state_id', $likecon)) {
			if ($likecon['state_id'] != '') {
				$this->db->where('state_id', $likecon['state_id']);
			}
		}

		if (array_key_exists('colony_name', $likecon)) {
			if ($likecon['colony_name'] != '') {
				$this->db->like('colony_name', $likecon['colony_name']);
			}
		}

		if(array_key_exists('plot_no',$likecon)){
			if($likecon['plot_no']!=''){
				$this->db->like('plot_no',$likecon['plot_no']);
			}
		}

		if(array_key_exists('email_id',$likecon)){
			if($likecon['email_id']!=''){
				$this->db->like('email_id',$likecon['email_id']);
			}
		}

		if(array_key_exists('tehsil',$likecon)){
			if($likecon['tehsil']!=''){
				$this->db->like('tehsil',$likecon['tehsil']);
			}
		}if(array_key_exists('address',$likecon)){
			if($likecon['address']!=''){
				$this->db->like('address',$likecon['address']);
			}
		}

		$query = $this->db->get($table);

		return $query->result();


	}

	function searchrealestate($table, $likecon)
	{
		

		$this->db->select('*');

		if (array_key_exists('name', $likecon)) {
			if ($likecon['name'] != '') {
				$this->db->like('name', $likecon['name']);
			}
		}
		if (array_key_exists('contact_no', $likecon)) {
			if ($likecon['contact_no'] != '') {
				$this->db->like('contact_no', $likecon['contact_no']);
			}
		}

		if (array_key_exists('city_id', $likecon)) {
			if ($likecon['city_id'] != '') {
				$this->db->where('city_id', $likecon['city_id']);
			}
		}

		if (array_key_exists('state_id', $likecon)) {
			if ($likecon['state_id'] != '') {
				$this->db->where('state_id', $likecon['state_id']);
			}
		}

		if (array_key_exists('colony_name', $likecon)) {
			if ($likecon['colony_name'] != '') {
				$this->db->like('colony_name', $likecon['colony_name']);
			}
		}

		if(array_key_exists('plot_no',$likecon)){
			if($likecon['plot_no']!=''){
				$this->db->like('plot_no',$likecon['plot_no']);
			}
		}

		if(array_key_exists('email_id',$likecon)){
			if($likecon['email_id']!=''){
				$this->db->like('email_id',$likecon['email_id']);
			}
		}

		if(array_key_exists('tehsil',$likecon)){
			if($likecon['tehsil']!=''){
				$this->db->like('tehsil',$likecon['tehsil']);
			}
		}if(array_key_exists('address',$likecon)){
			if($likecon['address']!=''){
				$this->db->like('address',$likecon['address']);
			}
		}

		$query = $this->db->get($table);

		return $query->result();


	}

	

	

	function searchadvace($table, $likecon)
	{
		$this->db->select('*');
		$this->db->like($likecon, 'both');
		if ($likecon)
			$query = $this->db->get($table);
		//print_r($this->db->last_query());    
		// die();
		return $query->result();
	}

	public function getrera()
	{
		$this->db->select('tbl_rera.*,tbl_city.name as city_name, tbl_state.st_name');
		$this->db->join('tbl_city', 'tbl_city.cid = tbl_rera.city_id ', 'inner');
		$this->db->join('tbl_state', 'tbl_state.st_id = tbl_rera.state_id', 'inner');
		$this->db->where('tbl_rera.delete_status', 2);
		$data = $this->db->get('tbl_rera');
		if ($data->num_rows() > 0) {
			return $data->result();
		} else {
			return false;
		}

	}

	public function getPublicreraById($id)
	{
		$this->db->select('tbl_rera.*,tbl_city.name as city_name, tbl_state.st_name');
		$this->db->join('tbl_city', 'tbl_city.cid = tbl_rera.city_id ', 'inner');
		$this->db->join('tbl_state', 'tbl_state.st_id = tbl_rera.state_id', 'inner');
		$this->db->where('tbl_rera.delete_status', 2);
		$this->db->where('tbl_rera.id', $id);
		$data = $this->db->get('tbl_rera');
		if ($data->num_rows() > 0) {
			return $data->row();
		} else {
			return false;
		}
	}

	public function gettncpbyid($id)
	{
		$this->db->select('tbl_tncp.*,tbl_city.naddressame as city_name, tbl_state.st_name');
		$this->db->join('tbl_city', 'tbl_city.cid = tbl_tncp.city_id ', 'inner');
		$this->db->join('tbl_state', 'tbl_state.st_id = tbl_tncp.state_id', 'inner');
		$this->db->where('tbl_tncp.delete_status', 1);
		$this->db->where('tbl_tncp.id', $id);
		$data = $this->db->get('tbl_tncp');
		if ($data->num_rows() > 0) {
			return $data->row();
		} else {
			return false;
		}
	}



	public function certificatedatapulic($likecon, $nt_id)
{
    $this->db->select('LOWER(mt.address) as address, LOWER(mt.plot_no) as plot_no, LOWER(mt.khasra_no) as khasra_no, mt.name as name, mt.colony_name as colony_name, mt.tehsil as tehsil, LOWER(mt.district) as district, ct.name as city_name, ct.cid as city_id, mt.town as town,nt.name as news_name,nt.news_id as news_id,
    mt.purpose as purpose');
   
     if (!empty($likecon[0]['plot_no'] ?? '')) {
        $this->db->like('mt.plot_no', $likecon[0]['plot_no'], 'both');
    }
    if (!empty($likecon[0]['khasra_no'] ?? '')) {
        $this->db->like('mt.khasra_no', $likecon[0]['khasra_no'], 'both');
    }

       if (!empty($likecon[0]['plot_or_khasra'] ?? '')) {
        $v = $this->db->escape_like_str($likecon[0]['plot_or_khasra']);
        $this->db->where("(
            mt.plot_no LIKE '%{$v}%'
            OR mt.khasra_no LIKE '%{$v}%'
        )");
    }
  if (!empty($likecon[0]['colony_or_town'] ?? '')) {
        $v = strtolower($this->db->escape_like_str($likecon[0]['colony_or_town']));
        $this->db->where("(
            LOWER(mt.colony_name) LIKE '%{$v}%'
            OR LOWER(mt.town) LIKE '%{$v}%'
            OR LOWER(mt.address) LIKE '%{$v}%'
        )");
    }
    
if (!empty($likecon[0]['news_id'] ?? '')) {
    $this->db->where('mt.news_id', $likecon[0]['news_id']);
}


    if (!empty($likecon[0]['colony_name'] ?? '') || !empty($likecon[0]['town'] ?? '')) {
        $this->db->group_start();
        if (!empty($likecon[0]['colony_name'] ?? '')) {
            $this->db->like('mt.colony_name', $likecon[0]['colony_name'], 'both');
            $this->db->or_like('LOWER(mt.town)', strtolower($likecon[0]['colony_name']), 'both');
            $this->db->or_like('LOWER(mt.address)', strtolower($likecon[0]['colony_name']), 'both');

        }
        if (!empty($likecon[0]['town'] ?? '')) {
            $this->db->or_like('mt.colony_name', $likecon[0]['town'], 'both');
            $this->db->or_like('LOWER(mt.town)', strtolower($likecon[0]['town']), 'both');
            $this->db->or_like('LOWER(mt.address)', strtolower($likecon[0]['town']), 'both');

        }
        $this->db->group_end();
    }

    if (!empty($likecon[0]['city_id'] ?? '')) {
        $this->db->where('mt.city_id', $likecon[0]['city_id']);
    }
    if (!empty($likecon[0]['district'] ?? '')) {
        $this->db->like('LOWER(mt.district)', strtolower($likecon[0]['district']), 'both');
    }
    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $this->db->join('tbl_newspaper as nt', 'mt.news_id = nt.news_id', 'left');
    $this->db->where('mt.nt_id', $nt_id);
    $query = $this->db->get('tbl_public_notice as mt');
    return $query->result();
}

public function certificatedatatncp($likecon)
{
    $this->db->select('LOWER(mt.address) as address, LOWER(mt.plot_no) as plot_no, LOWER(mt.khasra_no) as khasra_no, mt.name as name, mt.colony_name as colony_name, mt.tehsil as tehsil, LOWER(mt.district) as district, ct.name as city_name, ct.cid as city_id, mt.town as town');
   
       if (!empty($likecon[0]['plot_or_khasra'] ?? '')) {
        $v = $this->db->escape_like_str($likecon[0]['plot_or_khasra']);
        $this->db->where("(
            mt.plot_no LIKE '%{$v}%'
            OR mt.khasra_no LIKE '%{$v}%'
        )");
    }
  if (!empty($likecon[0]['colony_or_town'] ?? '')) {
        $v = strtolower($this->db->escape_like_str($likecon[0]['colony_or_town']));
        $this->db->where("(
            LOWER(mt.colony_name) LIKE '%{$v}%'
            OR LOWER(mt.town) LIKE '%{$v}%'
            OR LOWER(mt.address) LIKE '%{$v}%'
        )");
    }

 if (!empty($likecon[0]['plot_no'] ?? '')) {
        $this->db->like('mt.plot_no', $likecon[0]['plot_no'], 'both');
    }
    if (!empty($likecon[0]['khasra_no'] ?? '')) {
        $this->db->like('mt.khasra_no', $likecon[0]['khasra_no'], 'both');
    }

    if (!empty($likecon[0]['colony_name'] ?? '') || !empty($likecon[0]['town'] ?? '')) {
        $this->db->group_start();
        if (!empty($likecon[0]['colony_name'] ?? '')) {
            $this->db->like('mt.colony_name', $likecon[0]['colony_name'], 'both');
            $this->db->or_like('LOWER(mt.town)', strtolower($likecon[0]['colony_name']), 'both');
            $this->db->or_like('LOWER(mt.address)', strtolower($likecon[0]['colony_name']), 'both');
        }
        if (!empty($likecon[0]['town'] ?? '')) {
            $this->db->or_like('mt.colony_name', $likecon[0]['town'], 'both');
            $this->db->or_like('LOWER(mt.town)', strtolower($likecon[0]['town']), 'both');
            $this->db->or_like('LOWER(mt.address)', strtolower($likecon[0]['town']), 'both');

        }
        $this->db->group_end();
    }

    if (!empty($likecon[0]['city_id'] ?? '')) {
        $this->db->where('mt.city_id', $likecon[0]['city_id']);
    }
    if (!empty($likecon[0]['district'] ?? '')) {
        $this->db->like('LOWER(mt.district)', strtolower($likecon[0]['district']), 'both');
    }
    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $query = $this->db->get('tbl_tncp as mt');
    return $query->result();
}

public function certificatedataauction($likecon)
{
    $this->db->select('LOWER(mt.address) as address, LOWER(mt.plot_no) as plot_no, LOWER(mt.khasra_no) as khasra_no, mt.name as name, mt.colony_name as colony_name, mt.tehsil as tehsil, LOWER(mt.district) as district, ct.name as city_name, ct.cid as city_id, mt.town as town,nt.name as news_name,nt.news_id as news_id');


    if (!empty($likecon[0]['plot_no'] ?? '')) {
        $this->db->like('mt.plot_no', $likecon[0]['plot_no'], 'both');
    }
    if (!empty($likecon[0]['khasra_no'] ?? '')) {
        $this->db->like('mt.khasra_no', $likecon[0]['khasra_no'], 'both');
    }

    if (!empty($likecon[0]['news_id'] ?? '')) {
    $this->db->where('mt.news_id', (int)$likecon[0]['news_id']);
    }

   if (!empty($likecon[0]['colony_name'] ?? '') || !empty($likecon[0]['town'] ?? '')) {
        $this->db->group_start();
        if (!empty($likecon[0]['colony_name'] ?? '')) {
            $this->db->like('mt.colony_name', $likecon[0]['colony_name'], 'both');
            $this->db->or_like('LOWER(mt.town)', strtolower($likecon[0]['colony_name']), 'both');
            $this->db->or_like('LOWER(mt.address)', strtolower($likecon[0]['colony_name']), 'both');

        }
        if (!empty($likecon[0]['town'] ?? '')) {
            $this->db->or_like('mt.colony_name', $likecon[0]['town'], 'both');
            $this->db->or_like('LOWER(mt.town)', strtolower($likecon[0]['town']), 'both');
            $this->db->or_like('LOWER(mt.address)', strtolower($likecon[0]['town']), 'both');
        }
        $this->db->group_end();
    }

       if (!empty($likecon[0]['plot_or_khasra'] ?? '')) {
        $v = $this->db->escape_like_str($likecon[0]['plot_or_khasra']);
        $this->db->where("(
            mt.plot_no LIKE '%{$v}%'
            OR mt.khasra_no LIKE '%{$v}%'
        )");
    }
  if (!empty($likecon[0]['colony_or_town'] ?? '')) {
        $v = strtolower($this->db->escape_like_str($likecon[0]['colony_or_town']));
        $this->db->where("(
            LOWER(mt.colony_name) LIKE '%{$v}%'
            OR LOWER(mt.town) LIKE '%{$v}%'
            OR LOWER(mt.address) LIKE '%{$v}%'
        )");
    }

    if (!empty($likecon[0]['city_id'] ?? '')) {
        $this->db->where('mt.city_id', $likecon[0]['city_id']);
    }
    if (!empty($likecon[0]['district'] ?? '')) {
        $this->db->like('LOWER(mt.district)', strtolower($likecon[0]['district']), 'both');
    }
    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $this->db->join('tbl_newspaper as nt', 'mt.news_id = nt.news_id', 'left');
    $query = $this->db->get('tbl_auction_notice as mt');
    return $query->result();
}

public function certificatedatarera($likecon)
{
    $this->db->select('LOWER(mt.address) as address, LOWER(mt.plot_no) as plot_no, LOWER(mt.khasra_no) as khasra_no, mt.name as name, mt.colony_name as colony_name, mt.tehsil as tehsil, LOWER(mt.district) as district, ct.name as city_name, ct.cid as city_id, mt.town as town');

       if (!empty($likecon[0]['plot_or_khasra'] ?? '')) {
        $v = $this->db->escape_like_str($likecon[0]['plot_or_khasra']);
        $this->db->where("(
            mt.plot_no LIKE '%{$v}%'
            OR mt.khasra_no LIKE '%{$v}%'
        )");
    }
  if (!empty($likecon[0]['colony_or_town'] ?? '')) {
        $v = strtolower($this->db->escape_like_str($likecon[0]['colony_or_town']));
        $this->db->where("(
            LOWER(mt.colony_name) LIKE '%{$v}%'
            OR LOWER(mt.town) LIKE '%{$v}%'
            OR LOWER(mt.address) LIKE '%{$v}%'
        )");
    }

       if (!empty($likecon[0]['plot_no'] ?? '')) {
        $this->db->like('mt.plot_no', $likecon[0]['plot_no'], 'both');
    }
    if (!empty($likecon[0]['khasra_no'] ?? '')) {
        $this->db->like('mt.khasra_no', $likecon[0]['khasra_no'], 'both');
    }

   if (!empty($likecon[0]['colony_name'] ?? '') || !empty($likecon[0]['town'] ?? '')) {
        $this->db->group_start();
        if (!empty($likecon[0]['colony_name'] ?? '')) {
            $this->db->like('mt.colony_name', $likecon[0]['colony_name'], 'both');
            $this->db->or_like('LOWER(mt.town)', strtolower($likecon[0]['colony_name']), 'both');
            $this->db->or_like('LOWER(mt.address)', strtolower($likecon[0]['colony_name']), 'both');

        }
        if (!empty($likecon[0]['town'] ?? '')) {
            $this->db->or_like('mt.colony_name', $likecon[0]['town'], 'both');
            $this->db->or_like('LOWER(mt.town)', strtolower($likecon[0]['town']), 'both');
            $this->db->or_like('LOWER(mt.address)', strtolower($likecon[0]['town']), 'both');

        }
        $this->db->group_end();
    }

    if (!empty($likecon[0]['city_id'] ?? '')) {
        $this->db->where('mt.city_id', $likecon[0]['city_id']);
    }
    if (!empty($likecon[0]['district'] ?? '')) {
        $this->db->like('LOWER(mt.district)', strtolower($likecon[0]['district']), 'both');
    }
    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $query = $this->db->get('tbl_rera as mt');
    return $query->result();
}

public function certificatedisputenotice($likecon)
{
    $this->db->select('LOWER(mt.address) as address, LOWER(mt.plot_no) as plot_no, LOWER(mt.khasra_no) as khasra_no, mt.name as name, mt.colony_name as colony_name, mt.tehsil as tehsil, LOWER(mt.district) as district, ct.name as city_name, ct.cid as city_id, mt.town as town');
    if (!empty($likecon[0]['plot_no'] ?? '')) {
        $this->db->like('mt.plot_no', $likecon[0]['plot_no'], 'both');
    }
    if (!empty($likecon[0]['khasra_no'] ?? '')) {
        $this->db->like('mt.khasra_no', $likecon[0]['khasra_no'], 'both');
    }
    if (!empty($likecon[0]['colony_name'] ?? '') || !empty($likecon[0]['town'] ?? '')) {
        $this->db->group_start();
        if (!empty($likecon[0]['colony_name'] ?? '')) {
            $this->db->like('mt.colony_name', $likecon[0]['colony_name'], 'both');
            $this->db->or_like('LOWER(mt.town)', strtolower($likecon[0]['colony_name']), 'both');
            $this->db->or_like('LOWER(mt.address)', strtolower($likecon[0]['colony_name']), 'both');

        }
        if (!empty($likecon[0]['town'] ?? '')) {
            $this->db->or_like('mt.colony_name', $likecon[0]['town'], 'both');
            $this->db->or_like('LOWER(mt.town)', strtolower($likecon[0]['town']), 'both');
            $this->db->or_like('LOWER(mt.address)', strtolower($likecon[0]['town']), 'both');

        }
        $this->db->group_end();
    }
    if (!empty($likecon[0]['city_id'] ?? '')) {
        $this->db->where('mt.city_id', $likecon[0]['city_id']);
    }
    if (!empty($likecon[0]['district'] ?? '')) {
        $this->db->like('LOWER(mt.district)', strtolower($likecon[0]['district']), 'both');
    }
    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $query = $this->db->get('tbl_public_notice as mt');
    return $query->result();
}

public function certificatedatacourtcase($likecon)
{
    $this->db->select('LOWER(mt.property_address) as address, LOWER(mt.plot_no) as plot_no, LOWER(mt.khasra_no) as khasra_no, mt.name as name, mt.colony_name as colony_name, mt.tehsil as tehsil, LOWER(mt.district) as district, ct.name as city_name, ct.cid as city_id, mt.town as town');

        if (!empty($likecon[0]['plot_no'] ?? '')) {
        $this->db->like('mt.plot_no', $likecon[0]['plot_no'], 'both');
    }
    if (!empty($likecon[0]['khasra_no'] ?? '')) {
        $this->db->like('mt.khasra_no', $likecon[0]['khasra_no'], 'both');
    }


    if (!empty($likecon[0]['colony_name'] ?? '') || !empty($likecon[0]['town'] ?? '')) {
        $this->db->group_start();
        if (!empty($likecon[0]['colony_name'] ?? '')) {
            $this->db->like('mt.colony_name', $likecon[0]['colony_name'], 'both');
            $this->db->or_like('LOWER(mt.town)', strtolower($likecon[0]['colony_name']), 'both');
            $this->db->or_like('LOWER(mt.property_address)', strtolower($likecon[0]['colony_name']), 'both');

        }
        if (!empty($likecon[0]['town'] ?? '')) {
            $this->db->or_like('mt.colony_name', $likecon[0]['town'], 'both');
            $this->db->or_like('LOWER(mt.town)', strtolower($likecon[0]['town']), 'both');
            $this->db->or_like('LOWER(mt.property_address)', strtolower($likecon[0]['town']), 'both');

        }
        $this->db->group_end();
    }

       if (!empty($likecon[0]['plot_or_khasra'] ?? '')) {
        $v = $this->db->escape_like_str($likecon[0]['plot_or_khasra']);
        $this->db->where("(
            mt.plot_no LIKE '%{$v}%'
            OR mt.khasra_no LIKE '%{$v}%'
        )");
    }
  if (!empty($likecon[0]['colony_or_town'] ?? '')) {
        $v = strtolower($this->db->escape_like_str($likecon[0]['colony_or_town']));
        $this->db->where("(
            LOWER(mt.colony_name) LIKE '%{$v}%'
            OR LOWER(mt.town) LIKE '%{$v}%'
            OR LOWER(mt.property_address) LIKE '%{$v}%'
        )");
    }

    if (!empty($likecon[0]['city_id'] ?? '')) {
        $this->db->where('mt.city_id', $likecon[0]['city_id']);
    }
    if (!empty($likecon[0]['district'] ?? '')) {
        $this->db->like('LOWER(mt.district)', strtolower($likecon[0]['district']), 'both');
    }
    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $query = $this->db->get('tbl_property_courtcase as mt');
    return $query->result();
}

public function certificatedataed($likecon)
{
    $this->db->select('LOWER(mt.address) as address, LOWER(mt.plot_no) as plot_no, LOWER(mt.khasra_no) as khasra_no, mt.colony_name as colony_name, mt.tehsil as tehsil, LOWER(mt.district) as district, ct.name as city_name, ct.cid as city_id, mt.town as town');

        if (!empty($likecon[0]['plot_no'] ?? '')) {
        $this->db->like('mt.plot_no', $likecon[0]['plot_no'], 'both');
    }
    if (!empty($likecon[0]['khasra_no'] ?? '')) {
        $this->db->like('mt.khasra_no', $likecon[0]['khasra_no'], 'both');
    }

   if (!empty($likecon[0]['colony_name'] ?? '') || !empty($likecon[0]['town'] ?? '')) {
        $this->db->group_start();
        if (!empty($likecon[0]['colony_name'] ?? '')) {
            $this->db->like('mt.colony_name', $likecon[0]['colony_name'], 'both');
            $this->db->or_like('LOWER(mt.town)', strtolower($likecon[0]['colony_name']), 'both');
            $this->db->or_like('LOWER(mt.address)', strtolower($likecon[0]['colony_name']), 'both');

        }
        if (!empty($likecon[0]['town'] ?? '')) {
            $this->db->or_like('mt.colony_name', $likecon[0]['town'], 'both');
            $this->db->or_like('LOWER(mt.town)', strtolower($likecon[0]['town']), 'both');
            $this->db->or_like('LOWER(mt.address)', strtolower($likecon[0]['town']), 'both');

        }
        $this->db->group_end();
    }

       if (!empty($likecon[0]['plot_or_khasra'] ?? '')) {
        $v = $this->db->escape_like_str($likecon[0]['plot_or_khasra']);
        $this->db->where("(
            mt.plot_no LIKE '%{$v}%'
            OR mt.khasra_no LIKE '%{$v}%'
        )");
    }
  if (!empty($likecon[0]['colony_or_town'] ?? '')) {
        $v = strtolower($this->db->escape_like_str($likecon[0]['colony_or_town']));
        $this->db->where("(
            LOWER(mt.colony_name) LIKE '%{$v}%'
            OR LOWER(mt.town) LIKE '%{$v}%'
            OR LOWER(mt.address) LIKE '%{$v}%'
        )");
    }

    if (!empty($likecon[0]['city_id'] ?? '')) {
        $this->db->where('mt.city_id', $likecon[0]['city_id']);
    }
    if (!empty($likecon[0]['district'] ?? '')) {
        $this->db->like('LOWER(mt.district)', strtolower($likecon[0]['district']), 'both');
    }
    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $query = $this->db->get('tbl_ed_list as mt');
    return $query->result();
}

public function certificatedatapulic_exact($wherecon, $nt_id)
{
    $this->db->select('LOWER(mt.address) as address, LOWER(mt.plot_no) as plot_no, LOWER(mt.khasra_no) as khasra_no, mt.name as name, mt.colony_name as colony_name, mt.tehsil as tehsil, LOWER(mt.district) as district, ct.name as city_name, ct.cid as city_id, mt.town as town');

    if (!empty($wherecon[0]['plot_no'] ?? '')) {
        $this->db->where('LOWER(mt.plot_no)', strtolower($wherecon[0]['plot_no']));
    }
    if (!empty($wherecon[0]['khasra_no'] ?? '')) {
        $this->db->where('LOWER(mt.khasra_no)', strtolower($wherecon[0]['khasra_no']));
    }
    if (!empty($wherecon[0]['colony_name'] ?? '')) {
        $this->db->where('LOWER(mt.colony_name)', strtolower($wherecon[0]['colony_name']));
    }
    if (!empty($wherecon[0]['town'] ?? '')) {
        $this->db->where('LOWER(mt.town)', strtolower($wherecon[0]['town']));
    }
    if (!empty($wherecon[0]['city_id'] ?? '')) {
        $this->db->where('mt.city_id', $wherecon[0]['city_id']);
    }
    if (!empty($wherecon[0]['district'] ?? '')) {
        $this->db->where('LOWER(mt.district)', strtolower($wherecon[0]['district']));
    }

    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $this->db->where('mt.nt_id', $nt_id);
    $query = $this->db->get('tbl_public_notice as mt');
    return $query->result();
}

public function certificatedatatncp_exact($wherecon)
{
    $this->db->select('LOWER(mt.address) as address, LOWER(mt.plot_no) as plot_no, LOWER(mt.khasra_no) as khasra_no, mt.name as name, mt.colony_name as colony_name, mt.tehsil as tehsil, LOWER(mt.district) as district, ct.name as city_name, ct.cid as city_id, mt.town as town');

    if (!empty($wherecon[0]['plot_no'] ?? '')) {
        $this->db->where('LOWER(mt.plot_no)', strtolower($wherecon[0]['plot_no']));
    }
    if (!empty($wherecon[0]['khasra_no'] ?? '')) {
        $this->db->where('LOWER(mt.khasra_no)', strtolower($wherecon[0]['khasra_no']));
    }
    if (!empty($wherecon[0]['colony_name'] ?? '')) {
        $this->db->where('LOWER(mt.colony_name)', strtolower($wherecon[0]['colony_name']));
    }
    if (!empty($wherecon[0]['town'] ?? '')) {
        $this->db->where('LOWER(mt.town)', strtolower($wherecon[0]['town']));
    }
    if (!empty($wherecon[0]['city_id'] ?? '')) {
        $this->db->where('mt.city_id', $wherecon[0]['city_id']);
    }
    if (!empty($wherecon[0]['district'] ?? '')) {
        $this->db->where('LOWER(mt.district)', strtolower($wherecon[0]['district']));
    }

    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $query = $this->db->get('tbl_tncp as mt');
    return $query->result();
}

public function certificatedataauction_exact($wherecon)
{
    $this->db->select('LOWER(mt.address) as address, LOWER(mt.plot_no) as plot_no, LOWER(mt.khasra_no) as khasra_no, mt.name as name, mt.colony_name as colony_name, mt.tehsil as tehsil, LOWER(mt.district) as district, ct.name as city_name, ct.cid as city_id, mt.town as town');

    if (!empty($wherecon[0]['plot_no'] ?? '')) {
        $this->db->where('LOWER(mt.plot_no)', strtolower($wherecon[0]['plot_no']));
    }
    if (!empty($wherecon[0]['khasra_no'] ?? '')) {
        $this->db->where('LOWER(mt.khasra_no)', strtolower($wherecon[0]['khasra_no']));
    }
    if (!empty($wherecon[0]['colony_name'] ?? '')) {
        $this->db->where('LOWER(mt.colony_name)', strtolower($wherecon[0]['colony_name']));
    }
    if (!empty($wherecon[0]['town'] ?? '')) {
        $this->db->where('LOWER(mt.town)', strtolower($wherecon[0]['town']));
    }
    if (!empty($wherecon[0]['city_id'] ?? '')) {
        $this->db->where('mt.city_id', $wherecon[0]['city_id']);
    }
    if (!empty($wherecon[0]['district'] ?? '')) {
        $this->db->where('LOWER(mt.district)', strtolower($wherecon[0]['district']));
    }

    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $query = $this->db->get('tbl_auction_notice as mt');
    return $query->result();
}

public function certificatedatarera_exact($wherecon)
{
    $this->db->select('LOWER(mt.address) as address, LOWER(mt.plot_no) as plot_no, LOWER(mt.khasra_no) as khasra_no, mt.name as name, mt.colony_name as colony_name, mt.tehsil as tehsil, LOWER(mt.district) as district, ct.name as city_name, ct.cid as city_id, mt.town as town');

    if (!empty($wherecon[0]['plot_no'] ?? '')) {
        $this->db->where('LOWER(mt.plot_no)', strtolower($wherecon[0]['plot_no']));
    }
    if (!empty($wherecon[0]['khasra_no'] ?? '')) {
        $this->db->where('LOWER(mt.khasra_no)', strtolower($wherecon[0]['khasra_no']));
    }
    if (!empty($wherecon[0]['colony_name'] ?? '')) {
        $this->db->where('LOWER(mt.colony_name)', strtolower($wherecon[0]['colony_name']));
    }
    if (!empty($wherecon[0]['town'] ?? '')) {
        $this->db->where('LOWER(mt.town)', strtolower($wherecon[0]['town']));
    }
    if (!empty($wherecon[0]['city_id'] ?? '')) {
        $this->db->where('mt.city_id', $wherecon[0]['city_id']);
    }
    if (!empty($wherecon[0]['district'] ?? '')) {
        $this->db->where('LOWER(mt.district)', strtolower($wherecon[0]['district']));
    }

    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $query = $this->db->get('tbl_rera as mt');
    return $query->result();
}


public function certificatedatacourtcase_exact($wherecon)
{
    $this->db->select('LOWER(mt.property_address) as address, LOWER(mt.plot_no) as plot_no, LOWER(mt.khasra_no) as khasra_no, mt.name as name, mt.colony_name as colony_name, mt.tehsil as tehsil, LOWER(mt.district) as district, ct.name as city_name, ct.cid as city_id, mt.town as town');

    if (!empty($wherecon[0]['plot_no'] ?? '')) {
        $this->db->where('LOWER(mt.plot_no)', strtolower($wherecon[0]['plot_no']));
    }
    if (!empty($wherecon[0]['khasra_no'] ?? '')) {
        $this->db->where('LOWER(mt.khasra_no)', strtolower($wherecon[0]['khasra_no']));
    }
    if (!empty($wherecon[0]['colony_name'] ?? '')) {
        $this->db->where('LOWER(mt.colony_name)', strtolower($wherecon[0]['colony_name']));
    }
    if (!empty($wherecon[0]['town'] ?? '')) {
        $this->db->where('LOWER(mt.town)', strtolower($wherecon[0]['town']));
    }
    if (!empty($wherecon[0]['city_id'] ?? '')) {
        $this->db->where('mt.city_id', $wherecon[0]['city_id']);
    }
    if (!empty($wherecon[0]['district'] ?? '')) {
        $this->db->where('LOWER(mt.district)', strtolower($wherecon[0]['district']));
    }

    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $query = $this->db->get('tbl_property_courtcase as mt');
    return $query->result();
}
public function certificatedataed_exact($wherecon)
{
    $this->db->select('LOWER(mt.address) as address, LOWER(mt.plot_no) as plot_no, LOWER(mt.khasra_no) as khasra_no, mt.colony_name as colony_name, mt.tehsil as tehsil, LOWER(mt.district) as district, ct.name as city_name, ct.cid as city_id, mt.town as town');

    if (!empty($wherecon[0]['plot_no'] ?? '')) {
        $this->db->where('LOWER(mt.plot_no)', strtolower($wherecon[0]['plot_no']));
    }
    if (!empty($wherecon[0]['khasra_no'] ?? '')) {
        $this->db->where('LOWER(mt.khasra_no)', strtolower($wherecon[0]['khasra_no']));
    }
    if (!empty($wherecon[0]['colony_name'] ?? '')) {
        $this->db->where('LOWER(mt.colony_name)', strtolower($wherecon[0]['colony_name']));
    }
    if (!empty($wherecon[0]['town'] ?? '')) {
        $this->db->where('LOWER(mt.town)', strtolower($wherecon[0]['town']));
    }
    if (!empty($wherecon[0]['city_id'] ?? '')) {
        $this->db->where('mt.city_id', $wherecon[0]['city_id']);
    }
    if (!empty($wherecon[0]['district'] ?? '')) {
        $this->db->where('LOWER(mt.district)', strtolower($wherecon[0]['district']));
    }

    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $query = $this->db->get('tbl_ed_list as mt');
    return $query->result();
}


	public function courtcase($likecon)
	{
		$this->db->select('tbl_property_courtcase.*');
		$this->db->like($likecon, 'both');
		$query = $this->db->get('tbl_property_courtcase');
		return $query->row();
	}


public function certificate_format_data($condition, $table)
{
    $this->db->select('*')->from($table);

    if (!empty($condition)) {
        foreach ($condition as $key => $value) {
            // Use LIKE for text fields
            //if (in_array($key, ['colony_name', 'plot_no', 'khasra_no', 'town'])) {
             if (in_array($key, ['colony_name', 'plot_no', 'khasra_no'])) {
                $this->db->like($key, $value, 'both');
            }
            else {
                // Use exact match for numeric or strict fields
                $this->db->where($key, $value);
            }
        }
    }

    $query = $this->db->get();
    return $query->result();
}

public function certificate_format_data_c($condition, $table)
{
    $this->db->select('*')->from($table);

    if (!empty($condition)) {
        foreach ($condition as $key => $value) {
            // Use LIKE for text fields
            if (in_array($key, ['colony_name', 'plot_no', 'khasra_no', 'town'])) {
            // if (in_array($key, ['colony_name', 'plot_no', 'khasra_no'])) {
                $this->db->like($key, $value, 'both');
            }
            else {
                // Use exact match for numeric or strict fields
                $this->db->where($key, $value);
            }
        }
    }

    $query = $this->db->get();
    return $query->result();
}

	public function certificate_format_data_notice($condition, $table)
	{
		$this->db->select('*');
		$this->db->like($condition, 'both');
		$query = $this->db->get($table);
		return $query->row();
	}

	public function certificate_format_notice($condition, $table, $nt_id)
	{
		$this->db->select('*');
		$this->db->where($condition, 'both');
		$this->db->where('nt_id', $nt_id);
		$query = $this->db->get($table);
		//return $query->row();
		return $query->result();
	}


	public function certificate_format_data_tncp($condition, $table)
{
    $this->db->select('mt.*');
    if (!empty($condition['plot_no'])) {
        $this->db->like('mt.plot_no', $condition['plot_no']);
    }
    if (!empty($condition['khasra_no'])) {
        $this->db->like('mt.khasra_no', $condition['khasra_no']);
    }
    if (!empty($condition['colony_name'])) {
        $this->db->like('mt.colony_name', $condition['colony_name']);
    }
    if (!empty($condition['city_id'])) {
        $this->db->like('mt.city_id', $condition['city_id'], 'both');
    }
    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $query = $this->db->get('tbl_tncp as mt');
    return $query->result();
}

	public function certificate_format_data_rera($condition, $table)
{
    $this->db->select('mt.*');

    if (!empty($condition['plot_no'])) {
        $this->db->like('mt.plot_no', $condition['plot_no'], 'both');
    }
    if (!empty($condition['khasra_no'])) {
        $this->db->like('mt.khasra_no', $condition['khasra_no'], 'both');
    }
    if (!empty($condition['colony_name'])) {
        $this->db->like('mt.colony_name', $condition['colony_name'], 'both');
    }
    if (!empty($condition['city_id'])) {
        $this->db->like('mt.city_id', $condition['city_id'], 'both');
    }

    $this->db->join('tbl_city as ct', 'mt.city_id=ct.cid');
    $query = $this->db->get('tbl_rera as mt');
    return $query->result();
}

	
		// Mainmodel.php
public function get_colony_names($searchTerm)
{
    $this->db->select('DISTINCT(colony_name)');
    $this->db->from('tbl_rera_litigation');
    $this->db->like('colony_name', $searchTerm);
    $this->db->where('colony_name IS NOT NULL');
    $this->db->where('colony_name !=', '');
    $query = $this->db->get();
    return $query->result_array();
}
public function deletedata($table, $where) {
    return $this->db->delete($table, $where);
}

public function insertdata($table, $data)
{
    return $this->db->insert($table, $data);
}
public function getActiveNewspapers()
{
    return $this->db
        ->where('nt_status', 1)
        ->order_by('news_id', 'ASC')
        ->get('tbl_newspapers')  // replace with your actual table name if different
        ->result();
}
public function getalldata($table)
{
    return $this->db->get($table)->result();
}
public function getAllEdList() {
    return $this->db->get('tbl_ed_list')->result();
}

public function getEdById($id) {
    return $this->db->where('id', $id)->get('tbl_ed_list')->row();
}

    // Insert new record
    public function insertEd($data) {
        return $this->db->insert('tbl_ed_list', $data);
    }

    // Update existing record by ID
    public function updateEd($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('tbl_ed_list', $data);
    }

    // Delete record by ID (soft delete or hard delete)
    public function deleteEd($id) {
        // You can do soft delete by updating del_status if you want, or hard delete:
        // return $this->db->delete('tbl_ed_list', ['id' => $id]);

        // Soft delete example:
        $this->db->where('id', $id);
        return $this->db->update('tbl_ed_list', ['del_status' => '2']); // 2 means deleted
    }
public function insert_temp_certificate_request($data) {
        try {
            $result = $this->db->insert('certificate_requests', $data);
            if (!$result) {
                log_message('error', 'Insert temp failed: ' . $this->db->last_query());
            }
            return $result;
        } catch (Exception $e) {
            log_message('error', 'Database exception: ' . $e->getMessage());
            return false;
        }
    }

   public function save_certificate_request($data) {
    try {
        $result = $this->db->insert('certificate_requests', $data);
        if (!$result) {
            log_message('error', 'Insert failed: ' . $this->db->last_query());
        }
        return $result;
    } catch (Exception $e) {
        log_message('error', 'Database exception: ' . $e->getMessage());
        return false;
    }
}

public function get_states() {
    $query = $this->db->get('tbl_state'); // Adjust table name as per your database
    return $query->result();
}
public function get_certificate_requests() {
    $this->db->select('cr.id, cr.plot_no, cr.razorpay_payment_id, c.name as city_name');
    $this->db->from('certificate_requests cr');
    $this->db->join('tbl_city c', 'cr.city_id = c.cid', 'left');
    $this->db->where('c.delete_status', '2'); // Only active cities
    $this->db->order_by('cr.created_at', 'DESC');
    $query = $this->db->get();
    return $query->result();
}


public function get_certificate_request_by_id($id) {
    $this->db->select('cr.*, c.name as city_name, s.st_name as state_name');
    $this->db->from('certificate_requests cr');
    $this->db->join('tbl_city c', 'cr.city_id = c.cid', 'left');
    $this->db->join('tbl_state s', 'cr.state_id = s.st_id', 'left');
    // $this->db->where('c.delete_status', '2'); // Keep commented as per your code
    $this->db->where('s.delete_status', '2'); // Add for active states
    $this->db->where('cr.id', $id);
    $query = $this->db->get();
    return $query->row();
}
public function get_single_row($table, $where = [])
{
    return $this->db->get_where($table, $where)->row();
}

public function get_certificates_by_user($user_id)
{
    $this->db->where('user_id', $user_id);
    $this->db->order_by('created_at', 'DESC');
    // Add user_input and property_address to the select if not already
    return $this->db->get('user_certificates')->result();
}
public function save_user_certificate($data)
{
    $this->db->insert('user_certificates', $data);
    return $this->db->insert_id();
}
public function get_property_certificates_by_user($user_id, $limit, $offset) {
        $this->db->where('user_id', $user_id);
        $this->db->limit($limit, $offset);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('property_certificate');
        return $query->result();
    }

    // Method to get total count of property certificates
    public function get_property_certificates_count($user_id) {
        $this->db->where('user_id', $user_id);
        return $this->db->count_all_results('property_certificate');
    }

    // Existing methods (e.g., get_contact_certificates_by_user, updatedata, save_property_certificate, etc.)
    public function get_contact_certificates_by_user($user_id, $limit, $offset) {
        $this->db->where('user_id', $user_id);
        $this->db->limit($limit, $offset);
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('certificate_contact');
        return $query->result();
    }

    public function get_contact_certificates_count($user_id) {
        $this->db->where('user_id', $user_id);
        return $this->db->count_all_results('certificate_contact');
    }

    public function save_property_certificate($certificate_data) {
        $property_certificate_data = [
            'user_id' => $certificate_data->user_id,
            'certificate_no' => $certificate_data->certificate_no,
            'uname' => $certificate_data->uname,
            'plot_no' => $certificate_data->plot_no,
            'sel_address' => $certificate_data->sel_address,
            'created_at' => $certificate_data->created_at,
            'certificate_status' =>1,
            'payment_id' => $certificate_data->payment_id,
            'order_id' => $certificate_data->order_id,
            'certificate_last_chars' => $certificate_data->certificate_last_chars
        ];

        $this->db->insert('property_certificate', $property_certificate_data);
        $insert_id = $this->db->insert_id();

        if ($insert_id) {
            log_message('debug', 'Successfully inserted into property_certificate for certificate_contact ID: ' . $certificate_data->id);
            return $insert_id;
        } else {
            log_message('error', 'Failed to insert into property_certificate: ' . $this->db->last_query());
            return false;
        }
    }
    public function get_single_data($table, $where)
{
    return $this->db->get_where($table, $where)->row();
}
public function updatetable($table, $where, $data) {
        $this->db->where($where);
        return $this->db->update($table, $data);
    }
    public function insert($table, $data) {
    $this->db->insert($table, $data);
    return $this->db->insert_id();
}
public function update($table, $data, $conditions) {
        $this->db->where($conditions);
        return $this->db->update($table, $data);
    }
    public function getdatha($table, $condition = array())
{
    $this->db->select('*');
    $this->db->from($table);
    if (!empty($condition)) {
        $this->db->where($condition);
    }
    return $this->db->get();
}
public function get_certificate_contact_count() {
        $this->db->from('certificate_contact');
        return $this->db->count_all_results();
    }
	public function insert_data($table, $data) {
    $this->db->insert($table, $data);
    return $this->db->insert_id();
}
public function countdata($table, $condition) {
    $this->db->where($condition);
    return $this->db->count_all_results($table);
}
public function ggetdata($table, $condition = [], $limit = null, $offset = null) {
    $this->db->where($condition);
    if (!is_null($limit) && !is_null($offset)) {
        $this->db->limit($limit, $offset);
    }
    return $this->db->get($table)->result();
}
public function getdata_paginated($table, $where, $order, $limit, $offset) {
    $this->db->select('*');
    $this->db->from($table);
    $this->db->where($where);
    $this->db->order_by('m_id', $order);
    $this->db->limit($limit, $offset);
    return $this->db->get()->result();
}
 public function insert_litigation($data)
    {
        $this->db->insert('tbl_rera_litigation', $data);
        return $this->db->affected_rows() > 0;
    }
	
public function insert_notice($data)
{
    return $this->db->insert('tbl_auction_notice', $data);
}

public function insert_registration($data) {
    return $this->db->insert('registration_details', $data);
}

// ---------------------- USERS FETCH ---------------------- //
public function get_active_auction_alert_users_batch($limit, $offset) {
    return $this->db->select('*')
        ->from('tbl_auction_alert_subscriptions')
        ->where('status', 'active')
        ->limit($limit, $offset)
        ->get()
        ->result_array();
}

// ---------------------- LIVE AUCTIONS FETCH ---------------------- //
public function get_live_auctions_for_user($user) {
    $today = date('Y-m-d');
    $this->db->from('tbl_auction_notice');
    $this->db->where('date_of_notice <=', $today);
    $this->db->where('finaldate_auction >=', $today);

    if (!empty($user['district'])) {
        $this->db->where('district', $user['district']);
    }

    // ✅ price range logic
    if (!empty($user['price_range']) && strcasecmp(trim($user['price_range']), 'Any Range') !== 0) {
        $range = $user['price_range'];
        if (stripos($range, 'Above') !== false) {
            $min = 10000000;
            $this->db->where('reserved_auction_amt >=', $min);
        } else {
            $parts = explode('-', $range);
            $min = (int) str_replace(',', '', trim($parts[0]));
            $max = (int) str_replace(',', '', trim($parts[1]));
            $min = (strpos($parts[0], 'Cr') !== false) ? $min * 10000000 : $min * 100000;
            $max = (strpos($parts[1], 'Cr') !== false) ? $max * 10000000 : $max * 100000;
            $this->db->where('reserved_auction_amt >=', $min);
            $this->db->where('reserved_auction_amt <=', $max);
        }
    }

    // ✅ specific locations
    if (!empty($user['specific_locations'])) {
        $locations = explode(',', $user['specific_locations']);
        $this->db->group_start();
        foreach ($locations as $loc) {
            $loc = trim($loc);
            if ($loc != '') {
                //$normalizedLoc = strtolower(str_replace(' ', '', $loc));
                $normalizedLoc = strtolower(preg_replace('/\s+/', '', $loc));
                $this->db->or_where("LOWER(REPLACE(address,' ','')) LIKE '%{$normalizedLoc}%'");
            }
        }
        $this->db->group_end();
    }

    $this->db->select('address, finaldate_auction, MAX(reserved_auction_amt) as reserved_auction_amt, MAX(id) as id');
    $this->db->group_by(['address', 'finaldate_auction']);
    $query = $this->db->get();
    return $query->result_array();
}

// ---------------------- NEW AUCTIONS FETCH ---------------------- //
public function get_new_live_auctions_for_user($user) {
    $today = date('Y-m-d');
    $this->db->select('id, address, reserved_auction_amt, finaldate_auction')
        ->from('tbl_auction_notice')
        ->where('date_of_notice <=', $today)
        ->where('finaldate_auction >=', $today);

    if (!empty($user['district'])) {
        $this->db->where('district', $user['district']);
    }

    // ✅ price range filter
    if (!empty($user['price_range']) && strcasecmp(trim($user['price_range']), 'Any Range') !== 0) {
        $range = $user['price_range'];
        if (stripos($range, 'Above') !== false) {
            $min = 10000000;
            $this->db->where('reserved_auction_amt >=', $min);
        } else {
            $parts = explode('-', $range);
            //$min = floatval(trim($parts[0]));
            //$max = floatval(trim($parts[1]));
            $min = (int) str_replace(',', '', trim($parts[0]));
            $max = (int) str_replace(',', '', trim($parts[1]));
            $min = (strpos($parts[0], 'Cr') !== false) ? $min * 10000000 : $min * 100000;
            $max = (strpos($parts[1], 'Cr') !== false) ? $max * 10000000 : $max * 100000;
            $this->db->where('reserved_auction_amt >=', $min);
            $this->db->where('reserved_auction_amt <=', $max);
        }
    }

    // ✅ location filter
    if (!empty($user['specific_locations'])) {
        $locations = explode(',', $user['specific_locations']);
        $this->db->group_start();
        foreach ($locations as $loc) {
            $loc = trim($loc);
            if ($loc != '') {
               // $normalizedLoc = strtolower(str_replace(' ', '', $loc));
                $normalizedLoc = strtolower(preg_replace('/\s+/', '', $loc));
                $this->db->or_where("LOWER(REPLACE(address,' ','')) LIKE '%{$normalizedLoc}%'");
            }
        }
        $this->db->group_end();
    }

    // ✅ exclude already sent auctions
    $this->db->where("id NOT IN (SELECT auction_id FROM tbl_user_auction_alerts WHERE user_id=" . $this->db->escape($user['id']) . ")", NULL, FALSE);

    $this->db->group_by(['address', 'reserved_auction_amt', 'finaldate_auction']);
    $query = $this->db->get();
    return $query->result_array();
}

// ---------------------- STORE SENT ALERT ---------------------- //
public function store_user_auction_alert($user_id, $auction_id) {
    return $this->db->insert('tbl_user_auction_alerts', [
        'user_id' => $user_id,
        'auction_id' => $auction_id,
        'sent_at' => date('Y-m-d H:i:s')
    ]);
}

// In your Mainmodel.php (Model file)

public function fetchRow($table, $where) {
    return $this->db->select('*')
                    ->from($table)
                    ->where($where)
                    ->limit(1)
                    ->get()
                    ->row_array(); // fetch single row as associative array
}

 // Check if user already active on same plan
    public function isPlanActive($user_id, $plan_name) {

        $this->db->where('user_id', $user_id);
        $this->db->where('plan_name', $plan_name);
        $this->db->where('status', 'active');  
        $this->db->where('valid_until >=', date('Y-m-d')); // active only  
        $query = $this->db->get('tbl_live_auction_subscriptions');  
        // If active plan exists return true
        return ($query->num_rows() > 0);
    }

    public function searchadvocateCount($table, $likecon)
{
    $this->db->select('COUNT(*) as total');

    // Advocate name search (DB column = name)
    if (!empty($likecon['adv_name'])) {
        $this->db->like('name', $likecon['adv_name']);
    }

    // City filter
    if (!empty($likecon['city'])) {
        $this->db->where('city', $likecon['city']);
    }

    // Address search
    if (!empty($likecon['address'])) {
        $this->db->like('address', $likecon['address']); 
        // ⚠️ if column is property_address, change here
    }

    // Experience filter
    if (!empty($likecon['experience'])) {
        $current_year = date('Y');

        // only valid years
        $this->db->where('operating_from IS NOT NULL', null, false);
        $this->db->where('operating_from REGEXP "^[0-9]{4}$"');

        if ($likecon['experience'] === '20+') {
            $this->db->where("($current_year - operating_from) >=", 20);
        } elseif (strpos($likecon['experience'], '-') !== false) {
            list($min, $max) = explode('-', $likecon['experience']);
            $this->db->where("($current_year - operating_from) >=", (int)$min);
            $this->db->where("($current_year - operating_from) <=", (int)$max);
        }
    }

    // Common conditions
    $this->db->where('status', 1);
    $this->db->where('delete_status', 1);

    $query = $this->db->get($table);
    return (int) $query->row()->total;
}

public function get_row($table, $where)
{
    return $this->db->where($where)->get($table)->row();
}

public function getProjectNameSuggestions($keyword)
{
    if (empty($keyword)) {
        return [];
    }
    $this->db->select('
        tbl_tncp.name AS project_name,
        tbl_tncp.state_id,
        tbl_tncp.city_id,
        tbl_city.name AS city_name
    ');
    $this->db->from('tbl_tncp');
    $this->db->join('tbl_city', 'tbl_city.cid = tbl_tncp.city_id', 'left');
    $this->db->like('tbl_tncp.name', $keyword);
    return $this->db->get()->result();
}



public function getProjectNameSuggestions_r($keyword)
{
    if (empty($keyword)) {
        return [];
    }
     $this->db->select('
        tbl_rera.name AS project_name,
        tbl_rera.state_id,
        tbl_rera.city_id,
        tbl_city.name AS city_name
    ');
    $this->db->from('tbl_rera');
    $this->db->join('tbl_city', 'tbl_city.cid = tbl_rera.city_id', 'left');
    $this->db->like('tbl_rera.name', $keyword);
    return $this->db->get()->result();
}

public function getProjectNameSuggestions_rl($keyword)
{
    if (empty($keyword)) {
        return [];
    }
$this->db->select('
        tbl_rera_litigation.project_name AS project_name,
        tbl_rera_litigation.state_id,
        tbl_rera_litigation.city_id,
        tbl_city.name AS city_name');
    $this->db->from('tbl_rera_litigation');
    $this->db->join('tbl_city', 'tbl_city.cid = tbl_rera_litigation.city_id', 'left');
    $this->db->like('tbl_rera_litigation.project_name', $keyword);
    return $this->db->get()->result();
}

public function getaddressSuggestions($keyword)
{
    if (empty($keyword)) {
        return [];
    }
    $keyword = trim($keyword);
    // ✅ break input into words (space, /, comma, dot, dash)
    $words = preg_split('/[\s\/,.\-]+/', $keyword);
    $this->db->from('tbl_ed_list');
    // ✅ all words must match (AND condition)
    foreach ($words as $w) {
        $w = trim($w);
        // ignore empty & very small words like "no"
        if ($w != '' && strlen($w) >= 2) {
            $this->db->like('address', $w);
        }
    }
    $this->db->limit(20);
    return $this->db->get()->result();
}


}