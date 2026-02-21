<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");

class Location extends CI_Controller {
	public function __construct(){
		parent::__construct();
		if(!$this->session->userdata('superid')){
			redirect(base_url());
		}
		$this->load->model('mainmodel');
	}


	
	function index()
	{
		$con=array("delete_status"=>2);
		$data['results']=$this->mainmodel->getdata("tbl_state",$con);	
		$data['action_heading']="Add";
		$data['type']=1;
		$this->load->view('superadmin/location/state',$data);
	}
	
	function EditState()
	{
		$data['action_heading']="Add";
		if($this->input->get('edit_id'))
		{
			$edit_id=$this->input->get('edit_id');
			$st_id=base64_decode($edit_id);
			$con=array("st_id"=>$st_id);
			$row=$this->mainmodel->gettablerow("tbl_state",$con);
			if(!empty($row))
			{
				$data['row']=$row;
				$data['action_heading']="Edit";
			}
			else
			{
				$response=array('code'=>'error_msg',"respdata"=>'Invaild Request');
				$this->session->set_flashdata('response',$response);
			}
		}
		else
		{
			$response=array('code'=>'error_msg',"respdata"=>'Invaild Request');
			$this->session->set_flashdata('response',$response);
		}
		$data['type']=1;
		
		$con=array("delete_status"=>2);
		$data['results']=$this->mainmodel->getdata("tbl_state",$con);	
		$this->load->view('superadmin/location/state',$data);
	}
	
	function saveState()
	{
		if($this->input->post('name'))
		{
			$name=$this->input->post('name');	
			$this->form_validation->set_rules('name', 'Name', 'required');
			if ($this->form_validation->run() == FALSE)
			{
				$response['code']='error_msg';
				$response['respdata']="Enter all required fileds !";
			}
			else
			{
				$savedata=array('st_name'=>$name);
				if($this->input->post('st_id'))
				{
					$st_id=base64_decode($this->input->post('st_id'));
					if(!empty($st_id))
					{
						$whe=array("st_id"=>$st_id);
						$update_id=$this->mainmodel->updatedata("tbl_state",$whe,$savedata);
						if($update_id)
						{
							$response['code']='suc_msg';
							$response['respdata']="Record updated successfully";
						}					
					}
					else
					{
						$response['code']='error_msg';
						$response['respdata']="Invaild Request";	
					}
				}
				else
				{
					$insert_id=$this->mainmodel->adddata("tbl_state",$savedata);
					if($insert_id)
					{
						$response['code']='suc_msg';
						$response['respdata']="Record added successfully";					
					}
					else
					{
						$response['code']='error_msg';
						$response['respdata']="Record did not add";					
					}
				}
			}
			$this->session->set_flashdata('response',$response);
		}
		redirect(admin_url().'location/index');
	}
	
	
	function city()
	{
		$con=array("delete_status"=>2);
		$data['states']=$this->mainmodel->getdata("tbl_state",$con);	
		$data['results']=$this->mainmodel->getCity();
		$data['action_heading']="Add";
		$data['type']=2;
		$this->load->view('superadmin/location/city',$data);
	}
	
	function EditCity()
	{
		$data['action_heading']="Add";
		if($this->input->get('edit_id'))
		{
			$edit_id=$this->input->get('edit_id');
			$cid=base64_decode($edit_id);
			$con=array("cid"=>$cid);
			$row=$this->mainmodel->gettablerow("tbl_city",$con);
			if(!empty($row))
			{
				$data['row']=$row;
				$data['action_heading']="Edit";
			}
			else
			{
				$response=array('code'=>'error_msg',"respdata"=>'Invaild Request');
				$this->session->set_flashdata('response',$response);
			}
		}
		else
		{
			$response=array('code'=>'error_msg',"respdata"=>'Invaild Request');
			$this->session->set_flashdata('response',$response);
		}
		$data['type']=2;
		$data['results']=$this->mainmodel->getCity();
		$con=array("delete_status"=>2);
		$data['states']=$this->mainmodel->getdata("tbl_state",$con);	
		$this->load->view('superadmin/location/city',$data);
	}
	
	function saveCity()
	{
		if($this->input->post('name'))
		{
			$name=$this->input->post('name');	
			$st_id=$this->input->post('st_id');
			$this->form_validation->set_rules('name', 'Name', 'required');
			$this->form_validation->set_rules('st_id', 'State', 'required');
			if ($this->form_validation->run() == FALSE)
			{
				$response['code']='error_msg';
				$response['respdata']="Enter all required fileds !";
			}
			else
			{
				$savedata=array('name'=>$name,"st_id"=>$st_id);
				if($this->input->post('cid'))
				{
					$cid=base64_decode($this->input->post('cid'));
					if(!empty($cid))
					{
						$whe=array("cid"=>$cid);
						$update_id=$this->mainmodel->updatedata("tbl_city",$whe,$savedata);
						if($update_id)
						{
							$response['code']='suc_msg';
							$response['respdata']="Record updated successfully";
						}					
					}
					else
					{
						$response['code']='error_msg';
						$response['respdata']="Invaild Request";	
					}
				}
				else
				{
					$insert_id=$this->mainmodel->adddata("tbl_city",$savedata);
					if($insert_id)
					{
						$response['code']='suc_msg';
						$response['respdata']="Record added successfully";					
					}
					else
					{
						$response['code']='error_msg';
						$response['respdata']="Record did not add";					
					}
				}
			}
			$this->session->set_flashdata('response',$response);
		}
		redirect(admin_url().'location/city');
	}
	
	function deleteLocation($id,$type)
	{
		$item_id=base64_decode($id);
		if($type==1)
		{
			$tbl="tbl_state";
			$whe=array("st_id"=>$item_id);
		}
		else if($type==2)
		{
			$tbl="tbl_city";
			$whe=array("cid"=>$item_id);
		}
		
		$savedata=array('delete_status'=>1);
		$update_id=$this->mainmodel->updatedata($tbl,$whe,$savedata);
		if($update_id)
		{
			$response['code']='suc_msg';
			$response['status']=200; 
			$response['respdata']="Record deleted successfully";
		}					
		else
		{
			$response['code']='error_msg'; 
			$response['status']=400; 
			$response['respdata']="Record did not delete ";	
		}
		$this->session->set_flashdata('response',$response);
		echo json_encode($response);	
	}
}