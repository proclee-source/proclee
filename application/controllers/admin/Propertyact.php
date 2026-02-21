<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");

class Propertyact extends CI_Controller {
	public function __construct(){
		parent::__construct();
		if(!$this->session->userdata('superid')){
			redirect(base_url());
		}
		$this->load->model('mainmodel');
	}
	
	function index()
	{
		$con=array("cat_id"=>PROPERTY_ACT_ID);
		$data['res']=$this->mainmodel->gettablerow("tbl_legal_service",$con);	
		$this->load->view('superadmin/propertyact/index',$data);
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
	function savePropertyAct()
	{
		if($this->input->post('title'))
		{
			$title=$this->input->post('title');	
			$caption=$this->input->post('caption');
			$desc=$this->input->post('desc');	
			
			$cat_id=PROPERTY_ACT_ID;
			$this->form_validation->set_rules('title', 'Title', 'required');
			if ($this->form_validation->run() == FALSE)
			{
				$response['code']='error_msg';
				$response['respdata']="Enter all required fileds !";
			}
			else
			{		
				$img="";
				//print_r($_FILES['files']);
				if(!empty($_FILES['files']['name']))
				{
				    
				    $img  = $this->fileuplod('files',array('upload_path'=>'./allimgs/legalServices/propertyAct/','allowed_types'=>'gif|jpg|png|jpeg','max_size'=>'50000'));
				// 	$filnename = $_FILES['files']['tmp_name'];
				// 	$slug = rand();
				// 	$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/propertyAct/"));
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
		redirect(admin_url().'propertyact/index');
		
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
			$con=array("sid"=>PROPERTY_ACT_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_data",$con,"desc","s_order");			
		}
		
		$data['del_url']=admin_url()."propertyact/deleteData/1/";
		$data['status_url']=admin_url()."propertyact/statusUpdate/1/";
		$data['order_url']=admin_url()."propertyact/updateOrder/1/";
		$data['img_type']='accept="image/*"';
		$data['type']=1;
		$data['file_type']="Image";
		$data['status_array']=$this->config->item('status_array');		
		$this->load->view('superadmin/propertyact/service',$data);
	}
	function categorybio()
	{
		if($this->input->post('title'))
		{
			$title=$this->input->post('title');	
			$caption=$this->input->post('caption');
			$cat_id=PROPERTY_ACT__SERVICE_ID;
			$this->form_validation->set_rules('title', 'Title', 'required');
			if ($this->form_validation->run() == FALSE)
			{
				$response['code']='error_msg';
				$response['respdata']="Enter all required fileds !";
			}
			else
			{
				
				$savedata=array(
							'title'=>$title,
							"caption"=>$caption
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
			redirect(admin_url().'propertyact/categorybio/');
		}
		else
		{
			$con=array("cat_id"=>PROPERTY_ACT__SERVICE_ID);
			$data['serveice_intro']=$this->mainmodel->gettablerow("tbl_legal_service",$con);	
			$this->load->view('superadmin/propertyact/category_bio',$data);
		}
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
			$con=array("sid"=>PROPERTY_ACT_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_cat",$con,"desc","s_order");	
		}
		
		$data['del_url']=admin_url()."propertyact/deleteData/2/";
		$data['status_url']=admin_url()."propertyact/statusUpdate/2/";
		$data['order_url']=admin_url()."propertyact/updateOrder/2/";
		$data['type']=2;
		$data['file_type']="PDF";
		$data['img_type']='accept="application/pdf"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/propertyact/category',$data);
		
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
			$con=array("sid"=>PROPERTY_ACT_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_testimonial",$con,"desc","s_order");	
		}
		$data['del_url']=admin_url()."propertyact/deleteData/3/";
		$data['status_url']=admin_url()."propertyact/statusUpdate/3/";
		$data['order_url']=admin_url()."propertyact/updateOrder/3/";
		$data['type']=3;
		$data['file_type']="Image";
		$data['img_type']='accept="image/*"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/propertyact/testimonial',$data);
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
				if($type==1 || $type == 3){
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

				 }else if($type==2){
			
					if(!empty($_FILES['files']['name'])){
					    $img  = $this->fileuplod('files',array('upload_path'=>'./uploads/','allowed_types'=>'pdf|doc|docx','max_size'=>'500000'));
					}
					if(isset($img['error'])){
						die($img['error']);
				      $response['code']='error_msg';
					  $response['respdata']= $img['error'];	
				      $this->session->set_flashdata('response',$response);
				      redirect(admin_url().'propertyact/'.$pg."/");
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
							$response['code']='error_msg';
							$response['respdata']="Invaild Request";	
						}				
					}
					else
					{
						
						$cat_id=PROPERTY_ACT_ID;
						$con=array("sid"=>$cat_id,'d_status'=>2);
						//$s_order=$this->mainmodel->getMaxServiceOrder($tabl,$con);
						
						$savedata = array(
							'sid'=>$cat_id,
							'title'=>$title,
							'description'=>$description,
							'img'=>$img
							//'s_order'=>$s_order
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
		//echo $pg;
		}
		redirect(admin_url().'propertyact/'.$pg."/");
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
	
	public function deleteData($type, $id)
{
    $data_id = base64_decode($id);
    
    if ($type == 1) {
        $tabl = "tbl_legal_service_data";
    } elseif ($type == 2) {
        $tabl = "tbl_legal_service_cat";
    } elseif ($type == 3) {
        $tabl = "tbl_legal_testimonial";
    }

    $whe = array("d_id" => $data_id);
    $savedata = array('d_status' => 1);

    $update_id = $this->mainmodel->updatedata($tabl, $whe, $savedata);

    if ($update_id) {
        $response = [
            'code' => 'suc_msg',
            'status' => 200,
            'respdata' => "Record deleted successfully"
        ];
    } else {
        $response = [
            'code' => 'suc_msg',
            'status' => 400,
            'respdata' => "Record deleted successfully"
        ];
    }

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
		$this->session->set_flashdata('response',$response);
		echo json_encode($response);	
		
	}
}