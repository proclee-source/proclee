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

	public function resetAdvocate(){  
        $page_id= $this->uri->segment(4);
      if($page_id==1){ $url_page="members"; }
        unset($_SESSION['search_name'],$_SESSION['search_mobile'],$_SESSION['search_state_id'],$_SESSION['search_city_id'],$_SESSION['search_verify_status']);
        redirect(admin_url().'advocates/'.$url_page); 
    }
	
	public function fileuplod($filename,$config){
// 		echo $filename;
// 		die();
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
			    $img="";
				if(!empty($_FILES['files']['name']))
				{
					$img  = $this->fileuplod('files',array('upload_path'=>'./allimgs/legalServices/members/','allowed_types'=>'gif|jpg|png|jpeg|webp','max_size'=>'50000'));
					
					
				}
				if($this->input->post('old_img'))
				{
					if(empty($img))
					{
						$img=$this->input->post('old_img');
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

	function members_old()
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
		
		$data['cites']=$this->mainmodel->getdata("tbl_city",$city_con,"asc","name");
		$this->load->view('superadmin/advocates/members',$data);
	}


	

	
	function members($offset=0)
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
			if(!empty($this->input->post('search_name'))){ $this->session->set_userdata(array('search_name' => $this->input->post('search_name') )); }
			else if(!empty($this->session->userdata('search_name'))){ $this->session->set_userdata(array('search_name' =>$this->session->userdata('search_name'))); }
			else{  $this->session->set_userdata(array('search_name' =>'')); }

			if(!empty($this->input->post('search_mobile'))){ $this->session->set_userdata(array('search_mobile' => $this->input->post('search_mobile') )); }
			else if(!empty($this->session->userdata('search_mobile'))){ $this->session->set_userdata(array('search_mobile' =>$this->session->userdata('search_mobile'))); }
			else{  $this->session->set_userdata(array('search_mobile' =>'')); }

			if(!empty($this->input->post('search_verify_status'))){ $this->session->set_userdata(array('search_verify_status' => $this->input->post('search_verify_status') )); }
			else if(!empty($this->session->userdata('search_verify_status'))){ $this->session->set_userdata(array('search_verify_status' =>$this->session->userdata('search_verify_status'))); }
			else{  $this->session->set_userdata(array('search_verify_status' =>'')); }

			if(!empty($this->input->post('search_state_id'))){ $this->session->set_userdata(array('search_state_id' => $this->input->post('search_state_id') )); }
			else if(!empty($this->session->userdata('search_state_id'))){ $this->session->set_userdata(array('search_state_id' =>$this->session->userdata('search_state_id'))); }
			else{  $this->session->set_userdata(array('search_state_id' =>'')); }

			if(!empty($this->input->post('search_city_id'))){ $this->session->set_userdata(array('search_city_id' => $this->input->post('search_city_id') )); }
			else if(!empty($this->session->userdata('search_city_id'))){ $this->session->set_userdata(array('search_city_id' =>$this->session->userdata('search_city_id'))); }
			else{  $this->session->set_userdata(array('search_city_id' =>'')); }

			

			$count= $this->mainmodel->getAdvocatePaggi('', '', $count=true); 
			$config['base_url'] = admin_url()."advocates/members/";;
			$config['per_page'] = 10;
			$config['total_rows'] = $count; 
			// Showing 1 to 10 of 51 Results start
			if ($count==0) { $start= (int)$this->uri->segment(4);
			}
			else { $start= (int)$this->uri->segment(4)+1;
			}
			
			$data['counting']=$start;
			$end = ($this->uri->segment(4) == floor($config['total_rows']/ $config['per_page']))? $config['total_rows'] : (int)$this->uri->segment(4) + $config['per_page'];
			$data['result_count']= "Showing ".$start." - ".$end." of ".$config['total_rows']." Records";
			// Showing 1 to 10 of 51 Results end

			$config['num_tag_open'] = '<li class="btn page-link">';
			$config['num_tag_close'] = '</li>';
			$config['cur_tag_open'] = '<li class="active btn btn-info page-link"><a href="#!" style="color: #fff;">';
			$config['cur_tag_close'] = '</a></li>';
			$config['next_link'] = 'Next';
			$config['prev_link'] = 'Previous';
			$config['next_tag_open'] = '<li class="pg-next btn page-link">';
			$config['next_tag_close'] = '</li>';
			$config['prev_tag_open'] = '<li class="pg-prev btn page-link">';
			$config['prev_tag_close'] = '</li>';
			$config['first_tag_open'] = '<li class="btn page-link">';
			$config['first_tag_close'] = '</li>';
			$config['last_tag_open'] = '<li class="btn page-link">';
			$config['last_tag_close'] = '</li>'; 
			$this->pagination->initialize($config);
			$data['results'] = $this->mainmodel->getAdvocatePaggi($config['per_page'],$this->uri->segment(4), $count=false);
		}
		
		$data['cites']=$this->mainmodel->getdata("tbl_city",$city_con,"desc","name");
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
				
				$i=0;
				if (!empty($_FILES['file']['name'])) {
					
					
						$filnename = $_FILES['file']['tmp_name'];
				// 		$slug = rand();
				// 		$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/members/"));
				// 		$upload_file  = $resss['public_id'];
				
				$upload_file  = $this->fileuplod('file',array('upload_path'=>'./allimgs/legalServices/members/','allowed_types'=>'gif|jpg|png|jpeg','max_size'=>'50000'));
					
				}
				if (!empty($_FILES['file_adhar']['name'])) {
					
					
						$filnename = $_FILES['file_adhar']['tmp_name'];
				// 		$slug = rand();
				// 		$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/members/"));
				$adhar_file  = $this->fileuplod('file_adhar',array('upload_path'=>'./allimgs/legalServices/members/','allowed_types'=>'gif|jpg|png|jpeg','max_size'=>'50000'));
					//	$adhar_file  = $resss['public_id'];
				}
				
				if (!empty($_FILES['file_pan']['name'])) {
					$filnename = $_FILES['file_pan']['tmp_name'];
					$pan_file  = $this->fileuplod('file_pan',array('upload_path'=>'./allimgs/legalServices/members/','allowed_types'=>'gif|jpg|png|jpeg','max_size'=>'50000'));
					//$pan_file  = $resss['public_id'];
				}
				if (!empty($_FILES['file_ssn']['name'])) {
					
					$filnename = $_FILES['file_ssn']['tmp_name'];
				// 	$slug = rand();
				// 	$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/members/"));
				// 	$ssn_file  = $resss['public_id'];
				
				$ssv_file  = $this->fileuplod('file_ssn',array('upload_path'=>'./allimgs/legalServices/members/','allowed_types'=>'gif|jpg|png|jpeg','max_size'=>'50000'));
				}
				if (!empty($_FILES['company_logo']['name'])) {
					
					$filnename = $_FILES['company_logo']['tmp_name'];
				// 	$slug = rand();
				// 	$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/members/"));
				// 	$logo_file  = $resss['public_id'];
				
				$logo_file  = $this->fileuplod('company_logo',array('upload_path'=>'./allimgs/legalServices/members/','allowed_types'=>'gif|jpg|png|jpeg','max_size'=>'50000'));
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
		$savedata=array('delete_status'=>2);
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
	
	
	
	function services()
	{
		if($this->uri->segment(4))
		{
			$edit_id=$this->uri->segment(4);
			$d_id=base64_decode($edit_id);
			$con=array("d_id"=>$d_id);
			$row=$this->mainmodel->gettablerow("tbl_legal_service_data",$con);
			$data['row']=$row;
		}
		else
		{
			$con=array("sid"=>VERIFIED_MEMBER_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_data",$con,"desc","s_order");	
		}
		
		$data['del_url']=admin_url()."advocates/deleteData/1/";
		$data['status_url']=admin_url()."advocates/statusUpdate/1/";
		$data['order_url']=admin_url()."advocates/updateOrder/1/";
		$data['img_type']='accept="image/*"';
		$data['type']=1;
		$data['file_type']="Image";
		$data['status_array']=$this->config->item('status_array');		
		$this->load->view('superadmin/advocates/service',$data);
	}
	function testimonial()
	{
		
		if($this->uri->segment(4))
		{
			$edit_id=$this->uri->segment(4);
			$d_id=base64_decode($edit_id);
			$con=array("d_id"=>$d_id);
			$row=$this->mainmodel->gettablerow("tbl_legal_testimonial",$con);
			$data['row']=$row;
		}
		else
		{
			$con=array("sid"=>VERIFIED_MEMBER_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_testimonial",$con,"desc","s_order");	
		}
		$data['del_url']=admin_url()."advocates/deleteData/3/";
		$data['status_url']=admin_url()."advocates/statusUpdate/3/";
		$data['order_url']=admin_url()."advocates/updateOrder/3/";
		$data['type']=3;
		$data['file_type']="Image";
		$data['img_type']='accept="image/*"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/advocates/testimonial',$data);
	}
	
	function saveServices()
	{
		if($this->input->post('title'))
		{
			
			$titles=$this->input->post('title');	
			$type=$this->input->post('type');
			$desc=$this->input->post('desc');
			
			if($type==1)
			{				
				$tabl="tbl_legal_service_data";
				$pg="services";
			}		
			else if($type==2)
			{
				$tabl="tbl_legal_service_cat";
				$pg="category";
				
			}
			else if($type==3)
			{
				$tabl="tbl_legal_testimonial";
				$pg="testimonial";
			}
			
			$i=0;			
			if(!empty($titles))
			{
				foreach($titles as $title)
				{
					$img="";
					if(!empty($_FILES['files']['name'][$i]))
					{
						
						
						$filesCount = count($_FILES['files']['name']); 
                		
							$_FILES['file']['name']     = $_FILES['files']['name'][$i]; 
							$_FILES['file']['type']     = $_FILES['files']['type'][$i]; 
							$_FILES['file']['tmp_name'] = $_FILES['files']['tmp_name'][$i]; 
							$_FILES['file']['error']     = $_FILES['files']['error'][$i]; 
							$_FILES['file']['size']     = $_FILES['files']['size'][$i]; 
							
							// File upload configuration 
							$uploadPath = './allimgs/legalServices/'.$pg.'/'; 
							$config['upload_path'] = $uploadPath; 
							$config['allowed_types'] = 'jpg|jpeg|png'; 
							$config['max_size']    = '50000'; 
							//$config['max_width'] = '1024'; 
							//$config['max_height'] = '768'; 
                     
							// Load and initialize upload library 
							$this->load->library('upload', $config); 
							$this->upload->initialize($config); 
							
							// Upload file to server 
							if($this->upload->do_upload('file')){ 
								// Uploaded file data 
							$fileData = $this->upload->data(); 
							$img = $fileData['file_name']; 
							 
							}else{  
								$errorUploadType .= $_FILES['file']['name'].' | ';  
							} 
					}
					$description=$desc[$i];
					$savedata=array(
							'title'=>$title,
							'description'=>$description,
							'img'=>$img
							);
					
					if($this->input->post('d_id'))
					{
						$d_id=$this->input->post('d_id');
						$d_id=base64_decode($d_id);
						$whe=array("d_id"=>$d_id);
						if($this->input->post('old_img'))
						{
							if(empty($img))
							{
								$img=$this->input->post('old_img');
								$savedata['img']=$img;
							}
						}
						//print_r($savedata);
						$update_id=$this->mainmodel->updatedata($tabl,$whe,$savedata);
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
						$cat_id=VERIFIED_MEMBER_ID;
						$con=array("sid"=>$cat_id,'d_status'=>2);
						$s_order=$this->mainmodel->getMaxServiceOrder($tabl,$con);
						$savedata=array(
										'sid'=>$cat_id,
										'title'=>$title,
										'description'=>$description,
										'img'=>$img,
										's_order'=>$s_order
									);
						
						$insert_id=$this->mainmodel->adddata($tabl,$savedata);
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
					$i++;
				}
				$this->session->set_flashdata('response',$response);
			}
		}
		redirect(admin_url().'advocates/'.$pg."/");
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
	function deleteData($type,$id)
	{
		$data_id=base64_decode($id);
		if($type==1)
		{
			$tabl="tbl_legal_service_data";
		}
		else if($type==2)
		{
			$tabl="tbl_legal_service_cat";
		}
		else if($type==3)
		{
			$tabl="tbl_legal_testimonial";
		}
		$whe=array("d_id"=>$data_id);
		$savedata=array('d_status'=>1);
		$update_id=$this->mainmodel->updatedata($tabl,$whe,$savedata);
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
	
	function updateOrder($type)
	{
		$tr_id=$this->input->get('tr_id');
		$s_order=$this->input->get('s_order');
		$i=0;
		
		if(!empty($tr_id))
		{
			$tr_ids=explode(",",$tr_id);
			$s_orders=explode(",",$s_order);
			foreach($tr_ids as $id)
			{
				$data_id=base64_decode($id);
				$s_order=$s_orders[$i];
				if($type==1)
				{
					$tabl="tbl_legal_service_data";
				}
				else if($type==2)
				{
					$tabl="tbl_legal_service_cat";
				}
				else if($type==3)
				{
					$tabl="tbl_legal_testimonial";
				}
				//echo $tabl."==".$data_id."<br>";
				$whe=array("d_id"=>$data_id);
				$savedata=array('s_order'=>$s_order);
				$update_id=$this->mainmodel->updatedata($tabl,$whe,$savedata);
				if($update_id)
				{
					$response['code']='suc_msg';
					$response['status']=200; 
					$response['respdata']="Record sorted successfully";
				}					
				else
				{
					$response['code']='error_msg'; 
					$response['status']=400; 
					$response['respdata']="Record did not sorted ";	
				}
				$i++;
			}
		}
		else
		{
			$response['code']='error_msg'; 
			$response['status']=400; 
			$response['respdata']="Record did not sorted ";	
		}
		//$this->session->set_flashdata('response',$response);
		echo json_encode($response);	
		
	}
	
}