<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");

class Notice extends CI_Controller {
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
		$this->load->view('superadmin/notice/index',$data);
	}
	
	function saveBioPublicNotice()
	{
		if($this->input->post('title'))
		{
			$title=$this->input->post('title');	
			$caption=$this->input->post('caption');
			$desc=$this->input->post('desc');	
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
						redirect(admin_url().'notice/index/');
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
		redirect(admin_url().'notice/index/');		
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
			$con=array("sid"=>PUBLIC_NOTICE_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_data",$con,"ASC","s_order");	
		}		
		$data['del_url']=admin_url()."notice/deleteData/1/";
		$data['status_url']=admin_url()."notice/statusUpdate/1/";
		$data['order_url']=admin_url()."notice/updateOrder/1/";
		$data['img_type']='accept="image/*"';
		$data['type']=1;
		$data['file_type']="Image";
		$data['status_array']=$this->config->item('status_array');		
		$this->load->view('superadmin/notice/service',$data);
	}
	
	function noticeType()
	{		
		if($this->uri->segment(4))
		{
			$edit_id=$this->uri->segment(4);
			$d_id=base64_decode($edit_id);
			$con=array("d_id"=>$d_id);
			$row=$this->mainmodel->gettablerow("tbl_legal_service_cat",$con);
			$data['row']=$row;
		}
		else
		{
			$con=array("sid"=>PUBLIC_NOTICE_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_cat",$con,"ASC","s_order");	
		}
		$data['del_url']=admin_url()."notice/deleteData/2/";
		$data['status_url']=admin_url()."notice/statusUpdate/2/";
		$data['order_url']=admin_url()."notice/updateOrder/2/";
		$data['type']=2;
		$data['file_type']="Image";
		$data['img_type']='accept="image/*"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/notice/notice_type',$data);		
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
			$con=array("sid"=>PUBLIC_NOTICE_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_testimonial",$con,"ASC","s_order");	
		}
		$data['del_url']=admin_url()."notice/deleteData/3/";
		$data['status_url']=admin_url()."notice/statusUpdate/3/";
		$data['order_url']=admin_url()."notice/updateOrder/3/";
		$data['type']=3;
		$data['file_type']="Image";
		$data['img_type']='accept="image/*"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/notice/testimonial',$data);
	}
	
	
	function saveServices()
	{
		if($this->input->post('title'))
		{
			$titles=$this->input->post('title');	
			$type=$this->input->post('type');
			$desc=$this->input->post('desc');
			$config['allowed_types']= 'jpg|jpeg|png';
			if($type==1)
			{				
				$tabl="tbl_legal_service_data";
				$pg="services";
				$config['upload_path']= "./service";				
			}		
			else if($type==2)
			{
				$tabl="tbl_legal_service_cat";
				$pg="noticeType";
				$config['upload_path']= "./category";				
			}
			else if($type==3)
			{
				$tabl="tbl_legal_testimonial";
				$pg="testimonial";
				$config['upload_path']= "./testimonial";				
			}
			$this->load->library('upload', $config);			
			$i=0;			
			if(!empty($titles))
			{
				foreach($titles as $title)
				{
					$img="";
					if(!empty($_FILES['files']['name'][$i]))
					{
						  $_FILES['file']['name'] = $_FILES['files']['name'][$i];  
						  $_FILES['file']['type'] = $_FILES['files']['type'][$i];  
						  $_FILES['file']['tmp_name'] = $_FILES['files']['tmp_name'][$i];  
						  $_FILES['file']['error'] = $_FILES['files']['error'][$i];  
						  $_FILES['file']['size'] = $_FILES['files']['size'][$i];  
						
						if ($this->upload->do_upload('file'))
						{
							$up_data = array('upload_data' => $this->upload->data());
							$img=$up_data['upload_data']['file_name'];
						}
						else
						{
							$error =$this->upload->display_errors()." unable to uploaded file ". $_FILES['file']['name'];
							$response_file['code'][$i]="error_msg";
							$response_file['respdata'][$i]=$error;
							$this->session->set_flashdata('response_file',$response_file);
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
						$update_id=$this->mainmodel->updatedata($tabl,$whe,$savedata);
						if($update_id)
						{
							$response['code']='suc_msg';
							$response['respdata']="Record updated successfully";
						}	
						else
						{
							$response['code']='info_msg';
							$response['respdata']="Record not updated !";
						}				
					}
					else
					{
						$cat_id=PUBLIC_NOTICE_ID;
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
		redirect(admin_url().'notice/'.$pg."/");
	}
	
	function statusUpdate($type,$id)
	{
		$data_id=base64_decode($id);
		$status=$this->input->get('status');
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
		$savedata=array('status'=>$status);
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
	
	public function getCites($id)
	{
		$con=array("st_id"=>$id,"delete_status"=>2);
		$cites=$this->mainmodel->getdata("tbl_city",$con,"ASC","name");
		$city_opt="<option value=''>Select</option>";
		foreach($cites as $city)
		{
			$city_opt.="<option value='".$city->cid."'>".$city->name."</option>";
		}
		echo $city_opt;		
	}
	
	public function notice()
	{
		//$con=array("nt_status"=>1);
		//$data['noticeTypes']=$this->mainmodel->getdata("tbl_notice_type",$con);
		$con=array("sid"=>PUBLIC_NOTICE_ID,'d_status'=>2);
		$data['noticeTypes']=$this->mainmodel->getdata("tbl_legal_service_cat",$con,"ASC","s_order");
		$con=array("nt_status"=>1);
		$data['newspapers']=$this->mainmodel->getdata("tbl_newspaper",$con,"ASC","name");
		$con=array("delete_status"=>2);
		$data['states']=$this->mainmodel->getdata("tbl_state",$con,"ASC","st_name");	
		$state_id=1;
		$con['st_id']=$state_id;//cites of MP default set
		$data['state_id']=$state_id;
		$city_con=$con;
		$data['end_dt']=date("d-M-Y");
		$data['del_url']=admin_url()."notice/deletePublicNotice/";
		$data['status_url']=admin_url()."notice/statusUpdatePublicNotice/";
		$data['status_array']=$this->config->item('status_array');
		if($this->input->get('edit_id'))
		{
			
			$edit_id=$this->input->get('edit_id');
			
			$pn_id=base64_decode($edit_id);
			
			$con=array("pn_id"=>$pn_id);
			$row=$this->mainmodel->gettablerow("tbl_public_notice",$con);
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
			$data['results']=$this->mainmodel->getPublicNotice();	
		}
		$data['cites']=$this->mainmodel->getdata("tbl_city",$city_con,"ASC","name");
		$this->load->view('superadmin/notice/public_notice',$data);
	}
	
	function details()
	{
		if($this->uri->segment(4))
		{
			$pn_id=$this->uri->segment(4);
			$pn_id=base64_decode($pn_id);			
			$data['status_array']=$this->config->item('status_array');
			$row=$this->mainmodel->getPublicNoticeById($pn_id);
			$data['row']=$row;
			$this->load->view('superadmin/notice/details',$data);
		}
		else
		{
			$response['code']='error_msg';
			$response['respdata']="Invaild Request";
			$this->session->set_flashdata('response',$response);
			redirect(admin_url().'notice/notice/');
		}
	}
	
	function savePublicNotice()
	{
		if($this->input->post('name'))
		{
			$name=$this->input->post('name');	
			$nt_id=$this->input->post('nt_id');	
			$news_id=$this->input->post('news_id');	
			$publish_date=$this->input->post('publish_date');	
			$state_id=$this->input->post('state_id');	
			$cid=$this->input->post('cid');	
			$address=$this->input->post('address');	
			$pn_status=$this->input->post('pn_status');	
			
			$land_type=$this->input->post('land_type');	
			$advo_name=$this->input->post('advo_name');	
			$advo_cno=$this->input->post('advo_cno');	
			
			$this->form_validation->set_rules('name', 'Name', 'required');
			$this->form_validation->set_rules('nt_id', 'Notice Type', 'required');
			$this->form_validation->set_rules('news_id', 'News Paper', 'required');
			$this->form_validation->set_rules('publish_date', 'Publish Date', 'required');
			$this->form_validation->set_rules('state_id', 'State', 'required');
			$this->form_validation->set_rules('cid', 'City', 'required');
			$this->form_validation->set_rules('address', 'Address', 'required');
			$this->form_validation->set_rules('pn_status', 'Status', 'required');
			$this->form_validation->set_rules('land_type', 'Land Type', 'required');
			$this->form_validation->set_rules('advo_name', 'Advocate Name', 'required');
			$this->form_validation->set_rules('advo_cno', 'Advocate Number', 'required',"<p>");
			$r=$this->form_validation->run();
			
			if ($this->form_validation->run() == FALSE)
			{
				$response['code']='error_msg';
				$response['respdata']=validation_errors();//"Enter all required fileds !";
			}
			else
			{
				$old_img='';
				$pn_img="";
				if($this->input->post('old_img'))
				{
					$old_img=$this->input->post('old_img');
					$pn_img=$old_img;
				}
				$file_name=str_replace(" ","_",$name);
				$file_name=str_replace("-","_",$name);
				$config['upload_path']          = "./publicNotice";
				$config['allowed_types']        = 'jpg|png|PDF|pdf';
				/*$config['max_size']             = 100;
				$config['max_width']            = 1024;
				$config['max_height']           = 768;*/
				 $config['file_name'] 			= $file_name.date("Ymdhis");
				$this->load->library('upload', $config);
				$i=0;
				if (!empty($_FILES['file']['name'])) {
					
					if ( ! $this->upload->do_upload('file'))
					{
						
						$error =$this->upload->display_errors()." unable to uploaded file ". $_FILES['file']['name'];
						$response_file['code'][$i]="error_msg";
						$response_file['respdata'][$i]=$error;
						$this->session->set_flashdata('response_file',$response_file);
					}
					else
					{
							$up_data = array('upload_data' => $this->upload->data());
							$pn_img=$up_data['upload_data']['file_name'];
					}
				}
				/*if(!empty($_FILES['file']['tmp_name'])){
				$filnename = $_FILES['file']['tmp_name'];
				$slug = rand();
				$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "allimgs/publicNotice/"));
				$pn_img  = $resss['public_id'];
					if(!empty($pn_img))
					{
						 \Cloudinary\Uploader::destroy($old_img);
					}
				}
				else 
				{
					$pn_img=$old_img;
				}*/
				$publish_date=date("Y-m-d",strtotime($publish_date));
				
				$savedata=array(
								'name'=>$name,
								'nt_id'=>$nt_id,
								'news_id'=>$news_id,
								'publish_date'=>$publish_date,
								'state_id'=>$state_id,
								'city_id'=>$cid,
								'address'=>$address,
								'pn_status'=>$pn_status,
								'pn_img'=>$pn_img,
								"land_type"=>$land_type,
								"advo_name"=>$advo_name,
								"advo_cno"=>$advo_cno
								);	
				if($this->input->post('edit_id'))
				{
					$pn_id=base64_decode($this->input->post('edit_id'));
					if(!empty($pn_id))
					{
						$whe=array("pn_id"=>$pn_id);
						$update_id=$this->mainmodel->updatedata("tbl_public_notice",$whe,$savedata);
						if($update_id)
						{
							$response['code']='suc_msg';
							$response['respdata']="Record updated successfully";
						}	
						else
					{
						$response['code']='info_msg';
						$response['respdata']="Record not updated";	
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
					$insert_id=$this->mainmodel->adddata("tbl_public_notice",$savedata);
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
		redirect(admin_url().'notice/notice');
	}
	
	function deletePublicNotice($id)
	{
		$pn_id=base64_decode($id);
		$whe=array("pn_id"=>$pn_id);
		$savedata=array('delete_status'=>1);
		$update_id=$this->mainmodel->updatedata("tbl_public_notice",$whe,$savedata);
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
	
	function statusUpdatePublicNotice($id)
	{
		$data_id=base64_decode($id);
		$status=$this->input->get('status');
		$tabl="tbl_public_notice";
		
		$whe=array("pn_id"=>$data_id);
		$savedata=array('pn_status'=>$status);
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
	
	function newspaper()
	{	
		$con=array("nt_status"=>1);
		$data['results']=$this->mainmodel->getdata("tbl_newspaper",$con);
		$data['action_heading']="Add";
		$data['end_dt']=date("d-M-Y");
		$data['del_url']=admin_url()."notice/deleteNewspaper/";
		$this->load->view('superadmin/notice/newspaper',$data);
	}
	
	function EditNewsPaper()
	{
		$data['action_heading']="Add";
		if($this->input->get('edit_id'))
		{
			$edit_id=$this->input->get('edit_id');
			$news_id=base64_decode($edit_id);
			$con=array("news_id"=>$news_id);
			$row=$this->mainmodel->gettablerow("tbl_newspaper",$con);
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
		$data['del_url']=admin_url()."notice/deleteNewspaper/";
		$con=array("nt_status"=>1);
		$data['results']=$this->mainmodel->getdata("tbl_newspaper",$con);
		$this->load->view('superadmin/notice/newspaper',$data);
	}
	
	function saveNewsPaper()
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
				$savedata=array('name'=>$name);
				if($this->input->post('news_id'))
				{
					$news_id=base64_decode($this->input->post('news_id'));
					if(!empty($news_id))
					{
						$whe=array("news_id"=>$news_id);
						$update_id=$this->mainmodel->updatedata("tbl_newspaper",$whe,$savedata);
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
					$insert_id=$this->mainmodel->adddata("tbl_newspaper",$savedata);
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
		redirect(admin_url().'notice/newspaper');
	}
	
	function deleteNewspaper($id)
	{
		$news_id=base64_decode($id);
		$whe=array("news_id"=>$news_id);
		$savedata=array('nt_status'=>2);
		$update_id=$this->mainmodel->updatedata("tbl_newspaper",$whe,$savedata);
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