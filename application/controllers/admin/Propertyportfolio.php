<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");

class Propertyportfolio extends CI_Controller {
	public function __construct(){
		parent::__construct();
		if(!$this->session->userdata('superid')){
			redirect(base_url());
		}
		$this->load->model('Mainmodel');
	}
	
	function index()
	{ 
		$con=array("cat_id"=>PROPERTY_PORTFOLIO_MANAGEMENT_ID);
		$data['res']=$this->Mainmodel->gettablerow("tbl_property_services",$con);	
		$this->load->view('superadmin/propertyportfolio/index',$data);
	}
	
		public function fileuplod($filename,$config){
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
			
			$cat_id=1;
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
				    
				    $img  = $this->fileuplod('files',array('upload_path'=>'./allimgs/propertyServices/propertyPortfolio/','allowed_types'=>'gif|jpg|png|jpeg','max_size'=>'50000'));
					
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
					$update_id=$this->Mainmodel->updatedata("tbl_property_services",$whe,$savedata);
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
					$insert_id=$this->Mainmodel->adddata("tbl_property_services",$savedata);
					$response['code']='suc_msg';
					$response['respdata']="Record added successfully";							
				}
				
			}
			$this->session->set_flashdata('response',$response);
		}
		redirect(admin_url().'propertyportfolio/index');
		
	}
	
	public function services()
	 { 
		if($this->uri->segment(4))
		{
		   
			$edit_id=$this->uri->segment(4);
			$d_id=base64_decode($edit_id);
			$con=array("d_id"=>$d_id);
			$row=$this->Mainmodel->gettablerow("tbl_property_service_data",$con);
			$data['row']=$row;
		}
		else
		{
		   
			$con=array("sid"=>1,'d_status'=>2);
			$data['legal_service_list']=$this->Mainmodel->getdata("tbl_property_service_data",$con,"desc","s_order");	
			
			
		}
		
		$data['del_url']=admin_url()."propertyportfolio/deleteData/1/";
		$data['status_url']=admin_url()."propertyportfolio/statusUpdate/1/";
		$data['order_url']=admin_url()."propertyportfolio/updateOrder/1/";
		$data['img_type']='accept="image/*"';
		$data['type']=1;
		$data['file_type']="Image";
		$data['status_array']=$this->config->item('status_array');		
		$this->load->view('superadmin/propertyportfolio/service',$data);
	}

	function property_usp()
	 { 
		if($this->uri->segment(4))
		{
			$edit_id=$this->uri->segment(4);
			$d_id=base64_decode($edit_id);
			$con=array("d_id"=>$d_id);
			$row=$this->Mainmodel->gettablerow("tbl_property_usp",$con);
			$data['row']=$row;
		}
		else
		{
			$con=array("sid"=>PROPERTY_PORTFOLIO_SERVICE_ID,'d_status'=>2);
			$data['legal_service_list']=$this->Mainmodel->getdata("tbl_property_usp",$con,"desc","s_order");			
		}
		
		$data['del_url']=admin_url()."propertyportfolio/deleteData/4/";
		$data['status_url']=admin_url()."propertyportfolio/statusUpdate/4/";
		$data['order_url']=admin_url()."propertyportfolio/updateOrder/1/";
		$data['img_type']='accept="image/*"';
		$data['type']=1;
		$data['file_type']="Image";
		$data['status_array']=$this->config->item('status_array');		
		$this->load->view('superadmin/propertyportfolio/usp',$data);
	}

	function property_process()
	 { 
		if($this->uri->segment(4))
		{
			$edit_id=$this->uri->segment(4);
			$d_id=base64_decode($edit_id);
			$con=array("d_id"=>$d_id);
			$row=$this->Mainmodel->gettablerow("tbl_property_process",$con);
			$data['row']=$row;
		}
		else
		{
			$con=array("sid"=>PROPERTY_PORTFOLIO_SERVICE_ID,'d_status'=>2);
			$data['legal_service_list']=$this->Mainmodel->getdata("tbl_property_process",$con,"desc","s_order");			
		}
		
		$data['del_url']=admin_url()."propertyportfolio/deleteData/9/";
		$data['status_url']=admin_url()."propertyportfolio/statusUpdate/5/";
		$data['order_url']=admin_url()."propertyportfolio/updateOrder/1/";
		$data['img_type']='accept="image/*"';
		$data['type']=1;
		$data['file_type']="Image";
		$data['status_array']=$this->config->item('status_array');		
		$this->load->view('superadmin/propertyportfolio/propertyprocess',$data);
	}

	
	function testimonial()
	{		//echo $ff= $this->uri->segment(4);
		
		if($this->uri->segment(4))
		{
			$edit_id=$this->uri->segment(4);
			$d_id=base64_decode($edit_id);
			$con=array("d_id"=>$d_id);
			$row=$this->Mainmodel->gettablerow("tbl_property_testimonial",$con);
			$data['row']=$row;
		}
		else
		{
			$con=array("sid"=>PROPERTY_PORTFOLIO_SERVICE_ID,'d_status'=>2);
			$data['legal_service_list']=$this->Mainmodel->getdata("tbl_property_testimonial",$con,"desc","s_order");	
		}
		$data['del_url']=admin_url()."propertyportfolio/deleteData/3/";
		$data['status_url']=admin_url()."propertyportfolio/statusUpdate/3/";
		$data['order_url']=admin_url()."propertyportfolio/updateOrder/3/";
		$data['type']=3;
		$data['file_type']="Image";
		$data['img_type']='accept="image/*"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/propertyportfolio/testimonial',$data);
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
				$tabl="tbl_property_service_data";
				$pg="services";
				
			}		
			else if($type==2)
			{
				$tabl="tbl_property_service_cat";
				$pg="category";
				
			}
			else if($type==3)
			{
				$tabl="tbl_property_testimonial";
				$pg="testimonial";
				
			}

			$i=0;		
			if(!empty($titles))
			{
				foreach($titles as $title)
				{   
					  
					$img="";
					if($type==1|| $type=3){
					if(!empty($_FILES['files']['name'][$i]))
					{
						$filesCount = count($_FILES['files']['name']); 
                		
							$_FILES['file']['name']     = $_FILES['files']['name'][$i]; 
							$_FILES['file']['type']     = $_FILES['files']['type'][$i]; 
							$_FILES['file']['tmp_name'] = $_FILES['files']['tmp_name'][$i]; 
							$_FILES['file']['error']     = $_FILES['files']['error'][$i]; 
							$_FILES['file']['size']     = $_FILES['files']['size'][$i]; 
							
							// File upload configuration 
							$uploadPath = './allimgs/propertyServices/propertyPortfolio/'; 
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
					    $img  = $this->fileuplod('files',array('upload_path'=>'./uploads/','allowed_types'=>'pdf','max_size'=>'500000'));
					}
					if(isset($img['error'])){
						die($img['error']);
				      $response['code']='error_msg';
					  $response['respdata']= $img['error'];	
				      $this->session->set_flashdata('response',$response);
				      redirect(admin_url().'propertyportfolio/'.$pg."/");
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
						
						$update_id=$this->Mainmodel->updatedata($tabl,$whe,$savedata);
					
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
						
						$cat_id=PROPERTY_PORTFOLIO_MANAGEMENT_ID;
						$con=array("sid"=>$cat_id,'d_status'=>2);
						//$s_order=$this->Mainmodel->getMaxServiceOrder($tabl,$con);
						
						$savedata = array(
							'sid'=>$cat_id,
							'title'=>$title,
							'description'=>$description,
							'img'=>$img
							//'s_order'=>$s_order
						);
						
						$insert_id=$this->Mainmodel->adddata($tabl,$savedata);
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
		redirect(admin_url().'propertyportfolio/'.$pg."/");
	}
	function saveUsp()
	{ 
		if($this->input->post('d_id')=='')
	{ $this->Mainmodel->truncatedata('tbl_property_usp','1'); }
		if($this->input->post('title'))
		{
			$titles=$this->input->post('title');	
			$type=$this->input->post('type');
			$desc=$this->input->post('desc');
			
			if($type==1)
			{					
				$tabl="tbl_property_usp";
				$pg="property_usp";
				
			}		
			else if($type==2)
			{
				$tabl="tbl_property_service_cat";
				$pg="category";
				
			}
			else if($type==3)
			{
				$tabl="tbl_property_testimonial";
				$pg="testimonial";
				
			}
			else if($type==4)
			{
				$tabl="tbl_why_investment";
				$pg="why_invest";
				
			}

			$i=0;		
			if(!empty($titles))
			{ 
				
				foreach($titles as $title)
				{   
					  
					$img="";
					if($type==1){
					if(!empty($_FILES['files']['name'][$i]))
					{
						$filesCount = count($_FILES['files']['name']); 
                		
							$_FILES['file']['name']     = $_FILES['files']['name'][$i]; 
							$_FILES['file']['type']     = $_FILES['files']['type'][$i]; 
							$_FILES['file']['tmp_name'] = $_FILES['files']['tmp_name'][$i]; 
							$_FILES['file']['error']     = $_FILES['files']['error'][$i]; 
							$_FILES['file']['size']     = $_FILES['files']['size'][$i]; 
							
							// File upload configuration 
							$uploadPath = './allimgs/propertyServices/propertyPortfolio/'; 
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
					    $img  = $this->fileuplod('files',array('upload_path'=>'./uploads/','allowed_types'=>'pdf','max_size'=>'500000'));
					}
					if(isset($img['error'])){
						die($img['error']);
				      $response['code']='error_msg';
					  $response['respdata']= $img['error'];	
				      $this->session->set_flashdata('response',$response);
				      redirect(admin_url().'propertyportfolio/'.$pg."/");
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
						
						$update_id=$this->Mainmodel->updatedata($tabl,$whe,$savedata);
					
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
							$cat_id=PROPERTY_PORTFOLIO_MANAGEMENT_ID;
							$con=array("sid"=>$cat_id,'d_status'=>2);
							//$s_order=$this->Mainmodel->getMaxServiceOrder($tabl,$con);
							
							$savedata = array(
								'sid'=>$cat_id,
								'title'=>$title,
								'description'=>$description,
								'img'=>$img
								//'s_order'=>$s_order
							);
							
							$insert_id=$this->Mainmodel->adddata($tabl,$savedata);
							
							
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
		redirect(admin_url().'propertyportfolio/'.$pg."/");
	}
	function saveProcess()
	{ 
		if($this->input->post('title'))
		{
			$titles=$this->input->post('title');	
			$type=$this->input->post('type');
			$desc=$this->input->post('desc');
			
			if($type==1)
			{					
				$tabl="tbl_property_process";
				$pg="property_process";
				$f = "propertyPortfolio";
				
			}		
			else if($type==2)
			{
				$tabl="tbl_property_service_cat";
				$pg="category";
				
			}
			else if($type==3)
			{
				$tabl="tbl_property_testimonial";
				$pg="testimonial";
				
			}

			else if($type==4)
			{
				$tabl="tbl_investment_process";
				$pg="how_to_invest";
				$f = "propertyInvestment";
				
			}
			else if($type==5)
			{
				$tabl="tbl_why_investment";
				$pg="why_invest";
				$f = "propertyInvestment";
				
			}

			else if($type==6)
			{
				$tabl="tbl_investment_testimonial";
				$pg="invest_testimonial";
				$f = "propertyInvestment";
				
			}

			$i=0;		
			if(!empty($titles))
			{
				foreach($titles as $title)
				{   
					  
					$img="";
					if($type==1 || $type==4 || $type==5 || $type==6){
					if(!empty($_FILES['files']['name'][$i]))
					{
						$filesCount = count($_FILES['files']['name']); 
                		
							$_FILES['file']['name']     = $_FILES['files']['name'][$i]; 
							$_FILES['file']['type']     = $_FILES['files']['type'][$i]; 
							$_FILES['file']['tmp_name'] = $_FILES['files']['tmp_name'][$i]; 
							$_FILES['file']['error']     = $_FILES['files']['error'][$i]; 
							$_FILES['file']['size']     = $_FILES['files']['size'][$i]; 
							
							// File upload configuration 
							$uploadPath = './allimgs/propertyServices/'.$f.'/'; 
							$config['upload_path'] = $uploadPath; 
							$config['allowed_types'] = 'jpg|jpeg|png|webp'; 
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
					    $img  = $this->fileuplod('files',array('upload_path'=>'./uploads/','allowed_types'=>'pdf','max_size'=>'500000'));
					}
					if(isset($img['error'])){
						die($img['error']);
				      $response['code']='error_msg';
					  $response['respdata']= $img['error'];	
				      $this->session->set_flashdata('response',$response);
				      redirect(admin_url().'propertyportfolio/'.$pg."/");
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
						
						$update_id=$this->Mainmodel->updatedata($tabl,$whe,$savedata);
					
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
						
						$cat_id=1;
						$con=array("sid"=>$cat_id,'d_status'=>2);
						//$s_order=$this->Mainmodel->getMaxServiceOrder($tabl,$con);
						
						$savedata = array(
							'sid'=>$cat_id,
							'title'=>$title,
							'description'=>$description,
							'img'=>$img
							//'s_order'=>$s_order
						);
						
						$insert_id=$this->Mainmodel->adddata($tabl,$savedata);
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
		redirect(admin_url().'propertyportfolio/'.$pg."/");
	}
	
	function statusUpdate($type,$id)
	{
		$data_id=base64_decode($id);
		$status=$this->input->get('status');
		if($type==1)
		{
			$tabl="tbl_property_service_data";
		}
		else if($type==2)
		{
			$tabl="tbl_property_service_cat";
		}
		else if($type==3)
		{
			$tabl="tbl_property_testimonial";
		}
		else if($type==4)
		{
			$tabl="tbl_property_usp";
		}
		else if($type==5)
		{
			$tabl="tbl_property_process";
		}
		else if($type==6)
		{
			$tabl="tbl_property_investment_data";
		}
			else if($type==7)
		{
		  $tabl="tbl_investment_process";
		}
			else if($type==8)
		{
			$tabl="tbl_why_investment";
		}
			else if($type==9)
		{
			$tabl="tbl_investment_testimonial";
		}
		$whe=array("d_id"=>$data_id);
		$savedata=array('status'=>$status);
		$update_id=$this->Mainmodel->updatedata($tabl,$whe,$savedata);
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
			$tabl="tbl_property_service_data";
		}
		else if($type==2)
		{
			$tabl="tbl_property_service_cat";
		}
		else if($type==3)
		{
			$tabl="tbl_property_testimonial";
		}
		else if($type==4){
			$tabl="tbl_property_usp";
		}
		else if($type==5){
			$tabl="tbl_property_investment_data";
		}
		else if($type==6){
			$tabl="tbl_investment_process";
		}
		else if($type==7){
			$tabl="tbl_why_investment";
		}
		else if($type==8){
			$tabl="tbl_investment_testimonial";
		}
		else if($type==9){
			$tabl="tbl_property_process";
		}
		$whe=array("d_id"=>$data_id);
		$savedata=array('d_status'=>1);
		$update_id=$this->Mainmodel->updatedata($tabl,$whe,$savedata);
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
					$tabl="tbl_property_service_data";
				}
				else if($type==2)
				{
					$tabl="tbl_property_service_cat";
				}
				else if($type==3)
				{
					$tabl="tbl_property_testimonial";
				}
				$whe=array("d_id"=>$data_id);
				$savedata=array('s_order'=>$s_order);
				$update_id=$this->Mainmodel->updatedata($tabl,$whe,$savedata);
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

	public function enquiry(){
		$data['property_enquiry']=$this->Mainmodel->getdata("tbl_enquiry",array('status'=>1,'section'=>'Property','subject'=>'Portfolio'),'desc','id');
		$this->load->view('superadmin/propertyportfolio/enquiry_detail',$data);	
		
	}
		public function enquiry_management(){
		$data['property_enquiry']=$this->Mainmodel->getdata("tbl_enquiry",array('status'=>1,'section'=>'Property','subject'=>'Management'),'desc','id');
		$this->load->view('superadmin/propertyportfolio/enquiry_detail',$data);	
		
	}

	///////  Investment ///////////////////////

	public function propertyinvestment(){
		$con=array("cat_id"=>1);
		$data['res']=$this->Mainmodel->gettablerow("tbl_property_investment",$con);	
		$this->load->view('superadmin/propertyinvestment/index',$data);
	}

	function savePropertyinvestment()
	{
		if($this->input->post('title'))
		{
			$title=$this->input->post('title');	
			$caption=$this->input->post('caption');
			$desc=$this->input->post('desc');	
			
			$cat_id=1;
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
					$img  = $this->fileuplod('files',array('upload_path'=>'./allimgs/propertyServices/propertyInvestment/','allowed_types'=>'gif|jpg|png|jpeg','max_size'=>'50000'));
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
					$update_id=$this->Mainmodel->updatedata("tbl_property_investment",$whe,$savedata);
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
					$insert_id=$this->Mainmodel->adddata("tbl_property_investment",$savedata);
					$response['code']='suc_msg';
					$response['respdata']="Record added successfully";							
				}
				
			}
			$this->session->set_flashdata('response',$response);
		}
		redirect(admin_url().'propertyportfolio/propertyinvestment');
		
	}

	public function invest_in(){
		
		if($this->uri->segment(4))
		{
			$edit_id=$this->uri->segment(4);
			$d_id=base64_decode($edit_id);
			$con=array("d_id"=>$d_id);
			$row=$this->Mainmodel->gettablerow("tbl_property_investment_data",$con);
			$data['row']=$row;
		}
		else
		{
			$con=array("sid"=>1,'d_status'=>2);
			$data['legal_service_list']=$this->Mainmodel->getdata("tbl_property_investment_data",$con,"desc","s_order");			
		}

		$data['del_url']=admin_url()."propertyportfolio/deleteData/5/";
		$data['status_url']=admin_url()."propertyportfolio/statusUpdate/6/";
		$data['order_url']=admin_url()."propertyportfolio/updateOrder/1/";
		$data['img_type']='accept="image/*"';
		$data['type']=1;
		$data['file_type']="Image";
		$data['status_array']=$this->config->item('status_array');		
		$this->load->view('superadmin/propertyinvestment/service',$data);
	}

	function saveInvest()
	{ 
		if($this->input->post('title'))
		{
			$titles=$this->input->post('title');	
			$type=$this->input->post('type');
			$desc=$this->input->post('desc');
			
			if($type==1)
			{					
				$tabl="tbl_property_investment_data";
				$pg="invest_in";
				
			}	
			else if($type==3)
			{
				$tabl="tbl_property_testimonial";
				$pg="testimonial";
				
			}

			$i=0;		
			if(!empty($titles))
			{
				foreach($titles as $title)
				{   
					  
					$img="";
					if($type==1|| $type=3){
					if(!empty($_FILES['files']['name'][$i]))
					{
						$filesCount = count($_FILES['files']['name']); 
                		
							$_FILES['file']['name']     = $_FILES['files']['name'][$i]; 
							$_FILES['file']['type']     = $_FILES['files']['type'][$i]; 
							$_FILES['file']['tmp_name'] = $_FILES['files']['tmp_name'][$i]; 
							$_FILES['file']['error']     = $_FILES['files']['error'][$i]; 
							$_FILES['file']['size']     = $_FILES['files']['size'][$i]; 
							
							// File upload configuration 
							$uploadPath = './allimgs/propertyServices/propertyInvestment/'; 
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
					    $img  = $this->fileuplod('files',array('upload_path'=>'./uploads/','allowed_types'=>'pdf','max_size'=>'500000'));
					}
					if(isset($img['error'])){
						die($img['error']);
				      $response['code']='error_msg';
					  $response['respdata']= $img['error'];	
				      $this->session->set_flashdata('response',$response);
				      redirect(admin_url().'propertyportfolio/'.$pg."/");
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
						
						$update_id=$this->Mainmodel->updatedata($tabl,$whe,$savedata);
					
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
						
						$cat_id=PROPERTY_PORTFOLIO_MANAGEMENT_ID;
						$con=array("sid"=>$cat_id,'d_status'=>2);
						//$s_order=$this->Mainmodel->getMaxServiceOrder($tabl,$con);
						
						$savedata = array(
							'sid'=>$cat_id,
							'title'=>$title,
							'description'=>$description,
							'img'=>$img
							//'s_order'=>$s_order
						);
						
						$insert_id=$this->Mainmodel->adddata($tabl,$savedata);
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
		redirect(admin_url().'propertyportfolio/'.$pg."/");
	}


	function how_to_invest()
	{ 
		if($this->uri->segment(4))
		{
			$edit_id=$this->uri->segment(4);
			$d_id=base64_decode($edit_id);
			$con=array("d_id"=>$d_id);
			$row=$this->Mainmodel->gettablerow("tbl_investment_process",$con);
			$data['row']=$row;
		}
		else
		{
			$con=array("sid"=>1,'d_status'=>2);
			$data['legal_service_list']=$this->Mainmodel->getdata("tbl_investment_process",$con,"desc","s_order");			
		}
		
		$data['del_url']=admin_url()."propertyportfolio/deleteData/6/";
		$data['status_url']=admin_url()."propertyportfolio/statusUpdate/7/";
		$data['order_url']=admin_url()."propertyportfolio/updateOrder/1/";
		$data['img_type']='accept="image/*"';
		$data['type']=1;
		$data['file_type']="Image";
		$data['status_array']=$this->config->item('status_array');		
		$this->load->view('superadmin/propertyinvestment/how_to_invest',$data);
	}

	function why_invest()
	{ 
		if($this->uri->segment(4))
		{
			$edit_id=$this->uri->segment(4);
			$d_id=base64_decode($edit_id);
			$con=array("d_id"=>$d_id);
			$row=$this->Mainmodel->gettablerow("tbl_why_investment",$con);
			$data['row']=$row;
		}
		else
		{
			$con=array("sid"=>1,'d_status'=>2);
			$data['legal_service_list']=$this->Mainmodel->getdata("tbl_why_investment",$con,"desc","s_order");			
		}
		
		$data['del_url']=admin_url()."propertyportfolio/deleteData/7/";
		$data['status_url']=admin_url()."propertyportfolio/statusUpdate/8/";
		$data['order_url']=admin_url()."propertyportfolio/updateOrder/1/";
		$data['img_type']='accept="image/*"';
		$data['type']=1;
		$data['file_type']="Image";
		$data['status_array']=$this->config->item('status_array');		
		$this->load->view('superadmin/propertyinvestment/why_invest',$data);
	}

	function invest_testimonial()
	{		//echo $ff= $this->uri->segment(4);
		
		if($this->uri->segment(4))
		{
			$edit_id=$this->uri->segment(4);
			$d_id=base64_decode($edit_id);
			$con=array("d_id"=>$d_id);
			$row=$this->Mainmodel->gettablerow("tbl_investment_testimonial",$con);
			$data['row']=$row;
		}
		else
		{
			$con=array("sid"=>1,'d_status'=>2);
			$data['legal_service_list']=$this->Mainmodel->getdata("tbl_investment_testimonial",$con,"desc","s_order");	
		}
		$data['del_url']=admin_url()."propertyportfolio/deleteData/8/";
		$data['status_url']=admin_url()."propertyportfolio/statusUpdate/9/";
		$data['order_url']=admin_url()."propertyportfolio/updateOrder/3/";
		$data['type']=3;
		$data['file_type']="Image";
		$data['img_type']='accept="image/*"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/propertyinvestment/testimonial',$data);
	}
	public function invest_enquiry(){
		$data['property_enquiry']=$this->Mainmodel->getdata("tbl_enquiry",array('status'=>1,'section'=>'Property Investment'),'desc','id');
		$this->load->view('superadmin/propertyinvestment/enquiry_detail',$data);	
		
	}
	
}