<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");

class legalformat extends CI_Controller {
	public function __construct(){
		parent::__construct();
		if(!$this->session->userdata('superid')){
			redirect(base_url());
		}
		$this->load->model('mainmodel');
	}
	
	public function index()
	{
		$con=array("cat_id"=>LEGAL_FORMAT_ID);
		$data['res']=$this->mainmodel->gettablerow("tbl_legal_service",$con);	
		$this->load->view('superadmin/legalformat/index',$data);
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
	function saveLegalformat()
	{
		if($this->input->post('title'))
		{
			$title=$this->input->post('title');	
			$desc=$this->input->post('desc');
			$caption=$this->input->post('caption');
			$cat_id=LEGAL_FORMAT_ID;
			$this->form_validation->set_rules('title', 'Title', 'required');
		
			if ($this->form_validation->run() == FALSE)
			{
				$response['code']='error_msg';
				$response['respdata']="Enter all required fileds !";
			}
			else
			{
				$img="";
				
				if(!empty($_FILES['files']['name'])){
				    $img  = $this->fileuplod('files',array('upload_path'=>'./allimgs/legalServices/legalformat/','allowed_types'=>'gif|jpg|png|jpeg','max_size'=>'50000'));
				// 	$filnename = $_FILES['files']['tmp_name'];
				// 	$slug = rand();
				// 	$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/legalFormate/"));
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
		redirect(admin_url().'legalformat/index');
		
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
			$con=array("sid"=>LEGAL_FORMAT_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_data",$con,"DESC","s_order");	
		}
		
		$data['del_url']=admin_url()."legalformat/deleteData/1/";
		$data['status_url']=admin_url()."legalformat/statusUpdate/1/";
		$data['order_url']=admin_url()."legalformat/updateOrder/1/";
		$data['img_type']='accept="image/*"';
		$data['type']=1;
		$data['file_type']="Image";
		$data['status_array']=$this->config->item('status_array');		
		$this->load->view('superadmin/legalformat/service',$data);
	}
	
	function category()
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
			$con=array("sid"=>LEGAL_FORMAT_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_cat",$con,"DESC","s_order");	
		}
		$data['del_url']=admin_url()."legalformat/deleteData/2/";
		$data['status_url']=admin_url()."legalformat/statusUpdate/2/";
		$data['order_url']=admin_url()."legalformat/updateOrder/2/";
		$data['type']=2;
		$data['file_type']="Image";
		$data['img_type']='accept="application/image"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/legalformat/category',$data);
		
	}
		function manage_category()
	{
		if($this->uri->segment(4))
		{
			$edit_id=$this->uri->segment(4);
			$d_id=base64_decode($edit_id);
			$con=array("d_id"=>$d_id);
			$row=$this->mainmodel->gettablerow("tbl_category_document",$con);
			$data['row']=$row;
		
			$con2=array("sid"=>LEGAL_FORMAT_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_cat",$con2,"DESC","s_order");	
			
		}
		else
		{
			$con=array("sid"=>LEGAL_FORMAT_ID,'d_status'=>2);
			$con2=array('d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_cat",$con,"DESC","s_order");	
			$data['legal_category']=$this->mainmodel->getdata("tbl_category_document",$con2,"DESC","d_id");
		}
		$data['del_url']=admin_url()."legalformat/deleteData/4/";
		$data['status_url']=admin_url()."legalformat/statusUpdate/4/";
		$data['order_url']=admin_url()."legalformat/updateOrder/2/";
		$data['type']=4;
		$data['file_type']="PDF";
		$data['img_type']='accept="application/pdf"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/legalformat/manage_cat',$data);
		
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
			$con=array("sid"=>LEGAL_FORMAT_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_testimonial",$con,"DESC","s_order");	
		}
		$data['del_url']=admin_url()."legalformat/deleteData/3/";
		$data['status_url']=admin_url()."legalformat/statusUpdate/3/";
		$data['order_url']=admin_url()."legalformat/updateOrder/3/";
		$data['type']=3;
		$data['file_type']="Image";
		$data['img_type']='accept="image/*"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/legalformat/testimonial',$data);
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
						
				// 		$filnename = $_FILES['files']['tmp_name'][$i];
				// 		$slug = rand();
				// 		$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/".$pg."/"));
				// 		var_dump($resss); die();
				// 		$img  = $resss['public_id'];
				// 		$dd=$this->input->post('old_img');
				// 		if(!empty($dd))
				// 		{
				// 			\Cloudinary\Uploader::destroy($dd);
				// 		}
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
						$cat_id=LEGAL_FORMAT_ID;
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
		redirect(admin_url().'legalformat/'.$pg."/");
	}
	
	function saveDocument()
	{
		if($this->input->post('title'))
		{
			
			$titles=$this->input->post('title');	
			$type=$this->input->post('type');
			$ct_id=$this->input->post('ct_id');
			
	
				$tabl="tbl_category_document";
				$pg="manage_category";
			
			
			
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
							$config['allowed_types'] = 'docx|doc|pdf|jpg|jpeg|png'; 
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
						
				// 		$filnename = $_FILES['files']['tmp_name'][$i];
				// 		$slug = rand();
				// 		$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/".$pg."/"));
				// 		var_dump($resss); die();
				// 		$img  = $resss['public_id'];
				// 		$dd=$this->input->post('old_img');
				// 		if(!empty($dd))
				// 		{
				// 			\Cloudinary\Uploader::destroy($dd);
				// 		}
					}
					$savedata=array(
					        'ct_id'=>$ct_id,
							'title'=>$title,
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
						$con=array('status'=>2);
						//$s_order=$this->mainmodel->getMaxServiceOrder($tabl,$con);
						$savedata=array(
										'ct_id'=>$ct_id,
										'title'=>$title,
										'img'=>$img,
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
		redirect(admin_url().'legalformat/'.$pg."/");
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
		else if($type==4)
		{
			$tabl="tbl_category_document";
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
		else if($type==4)
		{
			$tabl="tbl_category_document";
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