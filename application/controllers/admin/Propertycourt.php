<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");

class Propertycourt extends CI_Controller {
	public function __construct(){
		parent::__construct();
		if(!$this->session->userdata('superid')){
			redirect(base_url());
		}
		$this->load->model('mainmodel');
	}

	function index()
	{
		$con=array("cat_id"=>PROPERTYCOURT_ID);
		$data['res']=$this->mainmodel->gettablerow("tbl_legal_service",$con);	
		$this->load->view('superadmin/propertycourt/index',$data);
	}

	public function resetFilterPropertyCourt(){  
        $page_id= $this->uri->segment(4);
      if($page_id==1){ $url_page="propertycourt"; }
        unset($_SESSION['search_name'],$_SESSION['search_pn_status'],$_SESSION['search_plot'],$_SESSION['search_khasra'],$_SESSION['search_state_id'],$_SESSION['search_city_id'],$_SESSION['search_respondant'],$_SESSION['search_town']);
        redirect(admin_url().'propertycourt/'.$url_page); 
    }
	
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
	
	function saveBioPublicpropertycourt()
	{
		if($this->input->post('title'))
		{
			$title=$this->input->post('title');	
			$caption=$this->input->post('caption');
			$desc=$this->input->post('desc');	
			$cat_id=PROPERTYCOURT_ID;
			$this->form_validation->set_rules('title', 'Title', 'required');
		
			if ($this->form_validation->run() == FALSE)
			{
				$response['code']='error_msg';
				$response['respdata']="Enter all required fileds !";
			}
			else
			{
				if(!empty($_FILES['files']['name']))
				{
					$img  = $this->fileuplod('files',array('upload_path'=>'./allimgs/legalServices/courtNotice/','allowed_types'=>'gif|jpg|png|jpeg','max_size'=>'50000'));
					
				// 	$filnename = $_FILES['files']['tmp_name'];
				// 	$slug = rand();
				// 	$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/Publicpropertycourt/"));
				// 	$img  = $resss['public_id'];
				// 	$dd=$this->input->post('old_img');
				// 	if(!empty($dd))
				// 	{
				// 		\Cloudinary\Uploader::destroy($dd);
				// 	}
					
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
		redirect(admin_url().'propertycourt/index/');		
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
			$con=array("sid"=>PROPERTYCOURT_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_data",$con,"desc","s_order");	
		}		
		$data['del_url']=admin_url()."propertycourt/deleteData/1/";
		$data['status_url']=admin_url()."propertycourt/statusUpdate/1/";
		$data['order_url']=admin_url()."propertycourt/updateOrder/1/";
		$data['img_type']='accept="image/*"';
		$data['type']=1;
		$data['file_type']="Image";
		$data['status_array']=$this->config->item('status_array');		
		$this->load->view('superadmin/propertycourt/service',$data);
	}
	
	function propertycourtType()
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
			$con=array("sid"=>PROPERTYCOURT_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_cat",$con,"desc","s_order");	
		}
		$data['del_url']=admin_url()."propertycourt/deleteData/2/";
		$data['status_url']=admin_url()."propertycourt/statusUpdate/2/";
		$data['order_url']=admin_url()."propertycourt/updateOrder/2/";
		$data['type']=2;
		$data['file_type']="Image";
		$data['img_type']='accept="image/*"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/propertycourt/propertycourt_type',$data);		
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
			$con=array("sid"=>PROPERTYCOURT_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_testimonial",$con,"desc","s_order");	
		}
		$data['del_url']=admin_url()."propertycourt/deleteData/3/";
		$data['status_url']=admin_url()."propertycourt/statusUpdate/3/";
		$data['order_url']=admin_url()."propertycourt/updateOrder/3/";
		$data['type']=3;
		$data['file_type']="Image";
		$data['img_type']='accept="image/*"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/propertycourt/testimonial',$data);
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
				$pg="propertycourtType";			
			}
			else if($type==3)
			{
				$tabl="tbl_legal_testimonial";
				$pg="testimonial";				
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
						
				// 		$filnename = $_FILES['files']['tmp_name'][$i];
				// 		$slug = rand();
				// 		$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/".$pg."/"));
				// 		$img  = $resss['public_id'];
				// 		$dd=$this->input->post('old_img');
				// 		if(!empty($dd))
				// 		{
				// 			\Cloudinary\Uploader::destroy($dd);
				// 		}
				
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
						$cat_id=PROPERTYCOURT_ID;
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
		redirect(admin_url().'propertycourt/'.$pg."/");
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
		$cites=$this->mainmodel->getdata("tbl_city",$con,"desc","name");
		$city_opt="<option value=''>Select</option>";
		foreach($cites as $city)
		{
			$city_opt.="<option value='".$city->cid."'>".$city->name."</option>";
		}
		echo $city_opt;		
	}
	
	public function propertycourt($offset=0)
	{
		$con=array("sid"=>PROPERTYCOURT_ID,'d_status'=>1);
		$data['propertycourtTypes']=$this->mainmodel->getdata("tbl_legal_service_cat",$con,"desc","s_order");
		$con=array("delete_status"=>2);
		$state_id = 1;
		$con['st_id'] = $state_id; //cites of MP default set
		$data['state_id'] = $state_id;
		$city_con=$con;
		$data['end_dt']=date("d-M-Y");
		$data['del_url']=admin_url()."propertycourt/deletePublicpropertycourt/";
		$data['status_url']=admin_url()."propertycourt/statusUpdatePublicpropertycourt/";
		$data['status_array']=$this->config->item('status_array');
		if($this->input->get('edit_id'))
		{
			
			$edit_id=$this->input->get('edit_id');
			
			$id=base64_decode($edit_id);
			
			$con=array("id"=>$id);
			$row=$this->mainmodel->gettablerow("tbl_property_courtcase",$con);
			
			$data['row']=$row;
		}
		else
		{
			if(!empty($this->input->post('search_name'))){ $this->session->set_userdata(array('search_name' => $this->input->post('search_name') )); }
			else if(!empty($this->session->userdata('search_name'))){ $this->session->set_userdata(array('search_name' =>$this->session->userdata('search_name'))); }
			else{  $this->session->set_userdata(array('search_name' =>'')); }
			
			if(!empty($this->input->post('search_respondant'))){ $this->session->set_userdata(array('search_respondant' => $this->input->post('search_respondant') )); }
			else if(!empty($this->session->userdata('search_respondant'))){ $this->session->set_userdata(array('search_respondant' =>$this->session->userdata('search_respondant'))); }
			else{  $this->session->set_userdata(array('search_respondant' =>'')); }

			if(!empty($this->input->post('search_town'))){ $this->session->set_userdata(array('search_town' => $this->input->post('search_town') )); }
			else if(!empty($this->session->userdata('search_town'))){ $this->session->set_userdata(array('search_town' =>$this->session->userdata('search_town'))); }
			else{  $this->session->set_userdata(array('search_town' =>'')); }

			if(!empty($this->input->post('search_pn_status'))){ $this->session->set_userdata(array('search_pn_status' => $this->input->post('search_pn_status') )); }
			else if(!empty($this->session->userdata('search_pn_status'))){ $this->session->set_userdata(array('search_pn_status' =>$this->session->userdata('search_pn_status'))); }
			else{  $this->session->set_userdata(array('search_pn_status' =>'')); }

			if(!empty($this->input->post('search_plot'))){ $this->session->set_userdata(array('search_plot' => $this->input->post('search_plot') )); }
			else if(!empty($this->session->userdata('search_plot'))){ $this->session->set_userdata(array('search_plot' =>$this->session->userdata('search_plot'))); }
			else{  $this->session->set_userdata(array('search_plot' =>'')); }
			
			if(!empty($this->input->post('search_khasra'))){ $this->session->set_userdata(array('search_khasra' => $this->input->post('search_khasra') )); }
			else if(!empty($this->session->userdata('search_khasra'))){ $this->session->set_userdata(array('search_khasra' =>$this->session->userdata('search_khasra'))); }
			else{  $this->session->set_userdata(array('search_khasra' =>'')); }

			if(!empty($this->input->post('search_state_id'))){ $this->session->set_userdata(array('search_state_id' => $this->input->post('search_state_id') )); }
			else if(!empty($this->session->userdata('search_state_id'))){ $this->session->set_userdata(array('search_state_id' =>$this->session->userdata('search_state_id'))); }
			else{  $this->session->set_userdata(array('search_state_id' =>'')); }

			if(!empty($this->input->post('search_city_id'))){ $this->session->set_userdata(array('search_city_id' => $this->input->post('search_city_id') )); }
			else if(!empty($this->session->userdata('search_city_id'))){ $this->session->set_userdata(array('search_city_id' =>$this->session->userdata('search_city_id'))); }
			else{  $this->session->set_userdata(array('search_city_id' =>'')); }

			$count= $this->mainmodel->getPropertyCourtPaggi('', '', $count=true); 
			$config['base_url'] = admin_url()."propertycourt/propertycourt/";;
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
			$data['results'] = $this->mainmodel->getPropertyCourtPaggi($config['per_page'],$this->uri->segment(4), $count=false);	
		}
		$data['cites']=$this->mainmodel->getdata("tbl_city",$city_con,"ASC","name");
		$this->load->view('superadmin/propertycourt/public_propertycourt',$data);
	}
	
	function details()
	{
		if($this->uri->segment(4))
		{
			$id=$this->uri->segment(4);
			$id=base64_decode($id);			
			$data['status_array']=$this->config->item('status_array');
			$row=$this->mainmodel->gettablerow('tbl_property_courtcase',array('id'=>$id));
			$data['row']=$row;
			$this->load->view('superadmin/propertycourt/details',$data);
		}
		else
		{
			$response['code']='error_msg';
			$response['respdata']="Invaild Request";
			$this->session->set_flashdata('response',$response);
			redirect(admin_url().'propertycourt/propertycourt/');
		}
	}
	
	function savePublicpropertycourt()
	{
		if($this->input->post())
		{
			$name=$this->input->post('name');
			$respondant=$this->input->post('respondant');	
			$property_address=$this->input->post('property_address');	
			$crn_no=$this->input->post('crn_no');	
			$case_no=$this->input->post('case_no');	
			$court_name=$this->input->post('court_name');	
			$pn_status=$this->input->post('pn_status');	
						
			$this->form_validation->set_rules('name', 'Name', 'required');
			$this->form_validation->set_rules('respondant', 'Respondant', 'required');
			$this->form_validation->set_rules('property_address', 'Property Address', 'required');
			$this->form_validation->set_rules('crn_no', 'CRN Number', 'required');
			$this->form_validation->set_rules('case_no', 'Case Number', 'required');
			$this->form_validation->set_rules('court_name', 'Court Name', 'required');
			$this->form_validation->set_rules('pn_status', 'Status', 'required');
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
				$i=0;
				if (!empty($_FILES['files']['name'])) {
					
					$pn_img  = $this->fileuplod('files',array('upload_path'=>'./allimgs/legalServices/courtNotice/','allowed_types'=>'pdf|gif|jpg|png|jpeg','max_size'=>'50000'));
				// 	$filnename = $_FILES['files']['tmp_name'];
				// 	$slug = rand();
				// 	$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/Publicpropertycourt/"));
				// 	$pn_img  = $resss['public_id'];
				// 	$dd=$this->input->post('old_img');
				// 	if(!empty($dd))
				// 	{
				// 		\Cloudinary\Uploader::destroy($dd);
				// 	}
				}
				if($this->input->post('old_img'))
				{
					if(empty($pn_img))
					{
						$old_img=$this->input->post('old_img');
						$pn_img=$old_img;
					}
				}
				
				
				$savedata=array(
					'name'=>$name,
					'respondant'=>$respondant,
					'property_address'=>$property_address,
					'court_name'=>$court_name,
					'case_no'=>$case_no,
					'crn_no'=>$crn_no,								
					'pn_status'=>$pn_status,
					'pn_img'=>$pn_img,
					"plot_no"=>$this->input->post("plot_no"),
						"khasra_no"=>$this->input->post("khasra_no"),
						"colony_name"=>$this->input->post("colony_name"),
						"tehsil"=>$this->input->post("tehsil"),
						"district"=>$this->input->post("district"),
						"town"=>$this->input->post("town"),

				);	
				if($this->input->post('edit_id'))
				{
					$id=base64_decode($this->input->post('edit_id'));
					if(!empty($id))
					{
						$whe=array("id"=>$id);
						$update_id=$this->mainmodel->updatedata("tbl_property_courtcase",$whe,$savedata);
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
					$insert_id=$this->mainmodel->adddata("tbl_property_courtcase",$savedata);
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
		redirect(admin_url().'propertycourt/propertycourt');
	}
	
	function deletePublicpropertycourt($id)
	{
		$id=base64_decode($id);
		$whe=array("id"=>$id);
		$savedata=array('delete_status'=>2);
		$update_id=$this->mainmodel->updatedata("tbl_property_courtcase",$whe,$savedata);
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
	
	function statusUpdatePublicpropertycourt($id)
	{
		$data_id=base64_decode($id);
		$status=$this->input->get('status');
		$tabl="tbl_property_courtcase";
		
		$whe=array("id"=>$data_id);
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
		$data['del_url']=admin_url()."propertycourt/deleteNewspaper/";
		$this->load->view('superadmin/propertycourt/newspaper',$data);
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
		$data['del_url']=admin_url()."propertycourt/deleteNewspaper/";
		$con=array("nt_status"=>1);
		$data['results']=$this->mainmodel->getdata("tbl_newspaper",$con);
		$this->load->view('superadmin/propertycourt/newspaper',$data);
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
		redirect(admin_url().'propertycourt/newspaper');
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

/**************************18-02-2025 *********************************************/
	function payment_service(){
    $con=array("cat_id"=>PUBLIC_NOTICE_ID);
    $service_data = [
        'category_id' => '9',
        'status'=>'1',
        'payment_status'=>'1'
    ];

    $data['results'] = $this->Mainmodel->getdata('tbl_service_payment', $service_data);	
		// $data['del_url']=admin_url()."notice/payment_service/";
		$this->load->view('superadmin/propertycourt/manage_payment',$data);    
	}

	public function service_detail()
	{
	    // Check if pn_id is provided
	    if ($this->input->get('pn_id')) {
	        $pn_id = $this->input->get('pn_id');
	        
	        // Fetch the property details using pn_id
	        $con = array("id" => $pn_id);
	        $row = $this->mainmodel->gettablerow("tbl_property_courtcase", $con);

	        if ($row) {
	            // Fetch state and city details using their IDs
	            $state = $this->mainmodel->gettablerow('tbl_state', array('st_id' => $row->state_id));
	            $city = $this->mainmodel->gettablerow('tbl_city', array('cid' => $row->city_id));
	            
	            // Generate the table rows as HTML
	            $tableRows = "";
	            $tableRows .= "<tr><th>Name</th><td>{$row->name}</td></tr>";
	            $tableRows .= "<tr><th>Respondent</th><td>{$row->respondant}</td></tr>";
	            $tableRows .= "<tr><th>Plot No</th><td>" . ($row->plot_no ? $row->plot_no : 'Not mentioned') . "</td></tr>";
	            $tableRows .= "<tr><th>Khasra No</th><td>{$row->khasra_no}</td></tr>";
	            $tableRows .= "<tr><th>Colony Name</th><td>" . ($row->colony_name ? $row->colony_name : 'Not mentioned') . "</td></tr>";
	            $tableRows .= "<tr><th>Town</th><td>{$row->town}</td></tr>";
	            $tableRows .= "<tr><th>Tehsil</th><td>{$row->tehsil}</td></tr>";
	            $tableRows .= "<tr><th>District</th><td>{$row->district}</td></tr>";
	            $tableRows .= "<tr><th>Property Address</th><td>{$row->property_address}</td></tr>";
	            $tableRows .= "<tr><th>Case No</th><td>{$row->case_no}</td></tr>";
	            $tableRows .= "<tr><th>CRN No</th><td>{$row->crn_no}</td></tr>";
	            $tableRows .= "<tr><th>Case Register No</th><td>{$row->case_reg_no}</td></tr>";
	            $tableRows .= "<tr><th>Court Name</th><td>{$row->court_name}</td></tr>";
	            $tableRows .= "<tr><th>Status</th><td>" . ($row->pn_status == 1 ? 'Active' : 'Inactive') . "</td></tr>";
	            $tableRows .= "<tr><th>Final Auction Date</th><td>{$final_date}</td></tr>";
	            $tableRows .= "<tr><th>Add Date</th><td>{$row->insertdatetime}</td></tr>";
	            $tableRows .= "<tr><th>Delete Status</th><td>" . ($row->delete_status == 1 ? 'Deleted' : 'Active') . "</td></tr>";
	            $tableRows .= "<tr><th>State</th><td>{$state->st_name}</td></tr>";  // Mapping state ID to actual state name
	            $tableRows .= "<tr><th>City</th><td>{$city->name}</td></tr>";      // Mapping city ID to actual city name

	            // Return the generated table rows as the response
	            echo $tableRows;
	        } else {
	            echo "<tr><td colspan='2'>Notice not found</td></tr>";
	        }
	    } else {
	        echo "<tr><td colspan='2'>Invalid pn_id</td></tr>";
	    }
	}
public function delete()
{
    $id_encoded = $this->input->post('id');
    $id = base64_decode($id_encoded);

    if (!$id) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid ID.']);
        return;
    }

    $this->load->model('Mainmodel');
    $result = $this->Mainmodel->deletedata('tbl_property_courtcase', ['id' => $id]);

    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Record deleted successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete record.']);
    }
}

}