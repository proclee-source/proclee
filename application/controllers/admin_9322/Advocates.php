<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");

class Advocates extends CI_Controller {
	public function __construct(){
		parent::__construct();
		if(!$this->session->userdata('superid')){
			redirect(base_url());
		}
		$this->load->model('mainmodel');
	}

	function index()
	{
		$con=array("cat_id"=>VERIFIED_MEMBER_ID);
		$data['res']=$this->mainmodel->gettablerow("tbl_legal_service",$con);	
		$this->load->view('superadmin/advocates/index',$data);
	}
	
	function saveBioMember()
	{
		if($this->input->post('title'))
		{
			$title=$this->input->post('title');	
			$desc=$this->input->post('desc');	
			$caption=$this->input->post('caption');
			$cat_id=VERIFIED_MEMBER_ID;
			$this->form_validation->set_rules('title', 'Title', 'required');
		
			if ($this->form_validation->run() == FALSE)
			{
				$response['code']='error_msg';
				$response['respdata']="Enter all required fileds !";
			}
			else
			{
				$config['upload_path']= "./bio";				
				$config['allowed_types']= 'jpg|jpeg|png';
				$this->load->library('upload', $config);			
				$img="";
				//print_r($_FILES['files']);
				if(!empty($_FILES['files']['name']))
				{
					if ($this->upload->do_upload('files'))
					{
						$up_data = array('upload_data' => $this->upload->data());
						$img=$up_data['upload_data']['file_name'];
					}
					else
					{
						$error =$this->upload->display_errors();
						$response['code']="error_msg";
						$response['respdata']=$error;
						$this->session->set_flashdata('response',$response);
						redirect(admin_url().'advocates/index/');
					}
				}
				if($this->input->post('old_img'))
				{
					if(empty($img))
					{
						$img=$this->input->post('old_img');
						$savedata['img']=$img;
					}
				}
				$savedata=array(
							'title'=>$title,
							'description'=>$desc,
							"caption"=>$caption,
							"img"=>$img
							);
				if($this->input->post('edit_id'))
				{
					$whe=array("cat_id"=>$cat_id);
					$update_id=$this->mainmodel->updatedata("tbl_legal_service",$whe,$savedata);
					if($update_id)
					{
						$response['code']='suc_msg';
						$response['respdata']="Record updated successfully";
					}	
					else
					{
						$response['code']='error_msg';
						$response['respdata']="Invaild Request";	
					}				
				}
				else
				{
					
					$savedata['cat_id']=$cat_id;
								
					$insert_id=$this->mainmodel->adddata("tbl_legal_service",$savedata);
					$response['code']='suc_msg';
					$response['respdata']="Record added successfully";							
					
				}
			}
			$this->session->set_flashdata('response',$response);
		}
		redirect(admin_url().'advocates/index');		
	}
	
	function members()
	{
		$con=array("delete_status"=>2);
		$data['states']=$this->mainmodel->getdata("tbl_state",$con);	
		$state_id=1;
		$con['st_id']=$state_id;//cites of MP default set
		$data['state_id']=$state_id;
		$city_con=$con;
		$data['intrested_member_array']=$this->config->item('intrested_member_array');
		$data['del_url']=admin_url()."advocates/deleteMember/";
		$data['status_url']=admin_url()."advocates/statusUpdate/";
		if($this->input->get('edit_id'))
		{
			$edit_id=$this->input->get('edit_id');
			$m_id=base64_decode($edit_id);
			$con=array("m_id"=>$m_id);
			$row=$this->mainmodel->gettablerow("tbl_members",$con);
			if(!empty($row))
			{
				$st_id=$row->state_id;
				if($st_id!=0)
				{
					$data['state_id']=$state_id;
					$city_con['st_id']=$st_id;
				}
			}
			$data['row']=$row;
		}
		else
		{
			$str="";
			if($this->uri->segment(4))
			{
				$status=$this->uri->segment(4);
				$str=" and verify_status =".$status;
				$data['verify_status_pg']=$status;
			}
			
			$data['results']=$this->mainmodel->getMembers($str);	
		}
		
		$data['cites']=$this->mainmodel->getdata("tbl_city",$city_con,"ASC","name");
		$this->load->view('superadmin/advocates/members',$data);
	}
	function saveMembers()
	{
		if($this->input->post('name'))
		{
			$name=$this->input->post('name');	
			$email_id=$this->input->post('email_id');	
			$cno=$this->input->post('cno');	
			$company=$this->input->post('company');	
			$city=$this->input->post('city');	
			$intrest_id=$this->input->post('intrest_id');	
			$state_id=$this->input->post('state_id');
			$address=$this->input->post('address');			
			$adhar_no=$this->input->post('adhar_no');
			$pan=$this->input->post('pan');
			$ssn=$this->input->post('ssn');	
			$operating_from=$this->input->post('operating_from');
			$verify_status=2;			
			if($this->input->post('verify_status'))
			{
				$verify_status=1;
			}	
			$editpg='';
			if($this->input->post('m_id'))
			{
				$mid=$this->input->post('m_id');
				$editpg="?edit_id=".$mid;
			}
			
			$this->form_validation->set_rules('name', 'Name', 'required');			
			$this->form_validation->set_rules('cno', 'Mobile NO', 'required');
			$this->form_validation->set_rules('city', 'City', 'required');
			$this->form_validation->set_rules('state_id', 'State', 'required');
			$this->form_validation->set_rules('address', 'Address', 'required');
			$this->form_validation->set_rules('adhar_no', 'Adhar Number', 'required');
			$this->form_validation->set_rules('pan', 'PAN', 'required');
			$this->form_validation->set_rules('ssn', 'Saviour Number', 'required');
			if ($this->form_validation->run() == FALSE)
			{
				$response['code']='error_msg';
				$response['respdata']="Enter all required fileds !";
			}
			else
			{
				$old_img='';
				$upload_file="";
				if($this->input->post('old_img'))
				{
					$old_img=$this->input->post('old_img');
					$upload_file=$old_img;
				}
				$old_img_adhar='';
				$adhar_file="";
				if($this->input->post('old_img_adhar'))
				{
					$old_img_adhar=$this->input->post('old_img_adhar');
					$adhar_file=$old_img_adhar;
				}
				$old_img_pan='';
				$pan_file="";
				if($this->input->post('old_img_pan'))
				{
					$old_img_pan=$this->input->post('old_img_pan');
					$pan_file=$old_img_pan;
				}
				$old_img_ssn='';
				$ssn_file="";
				if($this->input->post('old_img_ssn'))
				{
					$old_img_ssn=$this->input->post('old_img_ssn');
					$ssn_file=$old_img_ssn;
				}
				$old_img_logo='';
				$logo_file="";
				if($this->input->post('old_img_logo'))
				{
					$old_img_logo=$this->input->post('old_img_logo');
					$logo_file=$old_img_logo;
				}
				$config['upload_path']          = "./members";
				$config['allowed_types']        = 'jpg|png|JPEG';
				$this->load->library('upload', $config);
				$i=0;
				if (!empty($_FILES['file']['name'])) {
					
					if ( ! $this->upload->do_upload('file'))
					{							
						$error =$this->upload->display_errors()." unable to uploaded Photo ". $_FILES['file']['name'];
						$response_file['code'][$i]="error_msg";
						$response_file['respdata'][$i]=$error;
						$this->session->set_flashdata('response_file',$response_file);
					}
					else
					{
						$up_data = array('upload_data' => $this->upload->data());
						$upload_file=$up_data['upload_data']['file_name'];
					}
				}
				
				$config['allowed_types']= 'jpg|png|JPEG|PDF|pdf';
				$this->load->library('upload', $config);
				if (!empty($_FILES['file_adhar']['name'])) {
					
					if ( ! $this->upload->do_upload('file_adhar'))
					{							
						$i++;
						$error =$this->upload->display_errors()." unable to uploaded Adhar ". $_FILES['file']['name'];
						$response_file['code'][$i]="error_msg";
						$response_file['respdata'][$i]=$error;
						$this->session->set_flashdata('response_file',$response_file);
					}
					else
					{
						$up_data = array('upload_data' => $this->upload->data());
						$adhar_file=$up_data['upload_data']['file_name'];
					}
				}
				
				if (!empty($_FILES['file_pan']['name'])) {
					
					if ( ! $this->upload->do_upload('file_pan'))
					{		
						$i++;
						$error =$this->upload->display_errors()." unable to uploaded PAN ". $_FILES['file']['name'];
						$response_file['code'][$i]="error_msg";
						$response_file['respdata'][$i]=$error;
						$this->session->set_flashdata('response_file',$response_file);
					}
					else
					{
						$up_data = array('upload_data' => $this->upload->data());
						$pan_file=$up_data['upload_data']['file_name'];
					}
				}
				if (!empty($_FILES['file_ssn']['name'])) {
					
					if ( ! $this->upload->do_upload('file_ssn'))
					{							
						$i++;
						$error =$this->upload->display_errors()." unable to uploaded Saviour ". $_FILES['file']['name'];
						$response_file['code'][$i]="error_msg";
						$response_file['respdata'][$i]=$error;
						$this->session->set_flashdata('response_file',$response_file);
					}
					else
					{
						$up_data = array('upload_data' => $this->upload->data());
						$ssn_file=$up_data['upload_data']['file_name'];
					}
				}
				$config['upload_path']= "./members";
				$config['allowed_types']= 'jpg|png|JPEG';
				$this->load->library('upload', $config);
				if (!empty($_FILES['company_logo']['name'])) {
					
					if ( ! $this->upload->do_upload('company_logo'))
					{
						
						$i++;
						$error =$this->upload->display_errors()." unable to uploaded Company Logo ". $_FILES['file']['name'];
						$response_file['code'][$i]="error_msg";
						$response_file['respdata'][$i]=$error;
						$this->session->set_flashdata('response_file',$response_file);
					}
					else
					{
						$up_data = array('upload_data' => $this->upload->data());
						$logo_file=$up_data['upload_data']['file_name'];
					}
				}		
				if(!empty($intrest_id))
				{
					if(is_array($intrest_id))
					{
						$intrest_ids=implode(",",$intrest_id);
					}
					else
					{
						$intrest_ids=$intrest_id;
					}
				}
				$savedata=array(
								'name'=>$name,
								'cno'=>$cno,
								'email_id'=>$email_id,
								'state_id'=>$state_id,
								'city'=>$city,
								'address'=>$address,								
								'upload_file'=>$upload_file,
								'adhar_no'=>$adhar_no,
								'pan'=>$pan,
								'ssn'=>$ssn,
								'adhar_file'=>$adhar_file,
								'pan_file'=>$pan_file,
								'ssn_file'=>$ssn_file,
								'logo_file'=>$logo_file,
								'company'=>$company,
								'operating_from'=>$operating_from,
								'intrest_id'=>$intrest_ids,
								'verify_status'=>$verify_status,
								);
				
				if($this->input->post('m_id'))
				{
					$m_id=base64_decode($this->input->post('m_id'));
					if(!empty($m_id))
					{
						$whe=array("m_id"=>$m_id);
						$update_id=$this->mainmodel->updatedata("tbl_members",$whe,$savedata);
						$editpg='';
						if($update_id)
						{
							$response['code']='suc_msg';
							$response['respdata']="Record updated successfully";
							$editpg='';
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
					$insert_id=$this->mainmodel->adddata("tbl_members",$savedata);
					if($insert_id)
					{
						$response['code']='suc_msg';
						$response['respdata']="Record added successfully";	
						$editpg='';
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
		redirect(admin_url().'advocates/members/'.$editpg);
	}
	
	function details()
	{
		if($this->uri->segment(4))
		{
			$m_id=$this->uri->segment(4);
			$m_id=base64_decode($m_id);			
			$data['intrested_member_array']=$this->config->item('intrested_member_array');
			$row=$this->mainmodel->getMemberById($m_id);
			$data['row']=$row;
			$this->load->view('superadmin/advocates/details',$data);
		}
		else
		{
			$response['code']='error_msg';
			$response['respdata']="Invaild Request";
			$this->session->set_flashdata('response',$response);
			redirect(admin_url().'advocates/members/');
		}
	}
	
	function verification()
	{
		if($this->uri->segment(4))
		{
			$m_id=$this->uri->segment(4);
			$m_id=base64_decode($m_id);			
			$data['intrested_member_array']=$this->config->item('intrested_member_array');
			$row=$this->mainmodel->getMemberById($m_id);
			$data['row']=$row;
			$this->load->view('superadmin/advocates/verification',$data);
		}
		else
		{
			$response['code']='error_msg';
			$response['respdata']="Invaild Request";
			$this->session->set_flashdata('response',$response);
			redirect(admin_url().'advocates/members/');
		}		
	}
	function verificationProcess()
	{
		if($this->input->post('m_id'))
		{
			$mid=$this->input->post('m_id');
			$m_id=base64_decode($mid);
			$verify_status=2;			
			if($this->input->post('verify_status'))
			{
				$verify_status=1;
			}
			$verify_adhar=2;			
			if($this->input->post('verify_adhar'))
			{
				$verify_adhar=1;
			}
			$verify_pan=2;			
			if($this->input->post('verify_pan'))
			{
				$verify_pan=1;
			}			
			$verify_ssn=2;			
			if($this->input->post('verify_ssn'))
			{
				$verify_ssn=1;
			}
			$doc_verify=$verify_adhar."_".$verify_pan."_".$verify_ssn;
			
			$savedata=array('verify_status'=>$verify_status,'doc_verify'=>$doc_verify);
			if(!empty($m_id))
			{
				$whe=array("m_id"=>$m_id);
				$update_id=$this->mainmodel->updatedata("tbl_members",$whe,$savedata);
				if($update_id)
				{
					$response['code']='suc_msg';
					$response['respdata']="Record updated successfully";
					redirect(admin_url().'advocates/members/');
				}					
			}
			else
			{
				$response['code']='error_msg';
				$response['respdata']="Invaild Request";	
				redirect(admin_url().'advocates/verification/'.$mid);
			}
			
		}
		else
		{
			$response['code']='error_msg';
			$response['respdata']="Invaild Request";
			$this->session->set_flashdata('response',$response);
			redirect(admin_url().'advocates/members/');
		}		
	}
	
	
	function deleteMember($id)
	{
		$m_id=base64_decode($id);
		$whe=array("m_id"=>$m_id);
		$savedata=array('delete_status'=>1);
		$update_id=$this->mainmodel->updatedata("tbl_members",$whe,$savedata);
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
	
	function statusUpdate($id)
	{
		$data_id=base64_decode($id);
		$status=$this->input->get('status');
		$tabl="tbl_members";
		
		$whe=array("m_id"=>$data_id);
		$savedata=array('verify_status'=>$status);
		$update_id=$this->mainmodel->updatedata($tabl,$whe,$savedata);
		if($update_id)
		{
			$response['code']='suc_msg';
			$response['status']=200; 
			$response['respdata']="Record update successfully";
		}					
		else
		{
			$response['code']='error_msg'; 
			$response['status']=400; 
			$response['respdata']="Record did not update ";	
		}
		$this->session->set_flashdata('response',$response);
		echo json_encode($response);
	}
	
	
}