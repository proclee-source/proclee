<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");

class Rera extends CI_Controller {
	public function __construct(){
		parent::__construct();
		if(!$this->session->userdata('superid')){
			redirect(base_url());
		}
		$this->load->model('mainmodel');
	}

	function index()
	{
		$con=array("cat_id"=>RERA_ID);
		$data['res']=$this->mainmodel->gettablerow("tbl_legal_service",$con);	
		$this->load->view('superadmin/rera/index',$data);
	}

	public function resetFilterPublicRera(){  
        $page_id= $this->uri->segment(4);
      if($page_id==1){ $url_page="rera"; }
        unset($_SESSION['search_name'],$_SESSION['search_reg_no'],$_SESSION['search_town'],$_SESSION['search_pn_status'],$_SESSION['search_plot'],$_SESSION['search_khasra'],$_SESSION['search_city_id']);
        redirect(admin_url().'rera/'.$url_page); 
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
	
	function saveBioPublicrera()
	{
		if($this->input->post('title'))
		{
			$title=$this->input->post('title');	
			$caption=$this->input->post('caption');
			$desc=$this->input->post('desc');	
			$cat_id=RERA_ID;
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
					
					$img  = $this->fileuplod('files',array('upload_path'=>'./allimgs/legalServices/reraNotice/','allowed_types'=>'gif|jpg|png|jpeg','max_size'=>'50000'));
				// 	$filnename = $_FILES['files']['tmp_name'];
				// 	$slug = rand();
				// 	$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/Publicrera/"));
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
		redirect(admin_url().'rera/index/');		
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
			$con=array("sid"=>RERA_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_data",$con,"desc","s_order");	
		}		
		$data['del_url']=admin_url()."rera/deleteData/1/";
		$data['status_url']=admin_url()."rera/statusUpdate/1/";
		$data['order_url']=admin_url()."rera/updateOrder/1/";
		$data['img_type']='accept="image/*"';
		$data['type']=1;
		$data['file_type']="Image";
		$data['status_array']=$this->config->item('status_array');		
		$this->load->view('superadmin/rera/service',$data);
	}
	
	function reraType()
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
			$con=array("sid"=>RERA_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_cat",$con,"desc","s_order");	
		}
		$data['del_url']=admin_url()."rera/deleteData/2/";
		$data['status_url']=admin_url()."rera/statusUpdate/2/";
		$data['order_url']=admin_url()."rera/updateOrder/2/";
		$data['type']=2;
		$data['file_type']="Image";
		$data['img_type']='accept="image/*"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/rera/rera_type',$data);		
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
			$con=array("sid"=>RERA_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_testimonial",$con,"desc","s_order");	
		}
		$data['del_url']=admin_url()."rera/deleteData/3/";
		$data['status_url']=admin_url()."rera/statusUpdate/3/";
		$data['order_url']=admin_url()."rera/updateOrder/3/";
		$data['type']=3;
		$data['file_type']="Image";
		$data['img_type']='accept="image/*"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/rera/testimonial',$data);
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
				$pg="reraType";			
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
						$cat_id=RERA_ID;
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
		redirect(admin_url().'rera/'.$pg."/");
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
	
	public function rera($offset=0)
	{
		$con=array("sid"=>RERA_ID,'d_status'=>2);
		$data['reraTypes']=$this->mainmodel->getdata("tbl_legal_service_cat",$con,"desc","s_order");
		$con=array("nt_status"=>1);
		$data['newspapers']=$this->mainmodel->getdata("tbl_newspaper",$con,"desc","name");
		$con=array("delete_status"=>2);
		$data['states']=$this->mainmodel->getdata("tbl_state",$con,"desc","st_name");
		$state_id=1;
		$con['st_id']=$state_id;//cites of MP default set
		$data['state_id']=$state_id;
		$city_con=$con;
		$data['end_dt']=date("d-M-Y");
		$data['del_url']=admin_url()."rera/deletePublicrera/";
		$data['status_url']=admin_url()."rera/statusUpdatePublicrera/";
		$data['status_array']=$this->config->item('status_array');
		if($this->input->get('edit_id'))
		{
			
			$edit_id=$this->input->get('edit_id');
			
			$id=base64_decode($edit_id);
			
			$con=array("id"=>$id);
			$row=$this->mainmodel->gettablerow("tbl_rera",$con);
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
			
			if(!empty($this->input->post('search_reg_no'))){ $this->session->set_userdata(array('search_reg_no' => $this->input->post('search_reg_no') )); }
			else if(!empty($this->session->userdata('search_reg_no'))){ $this->session->set_userdata(array('search_reg_no' =>$this->session->userdata('search_reg_no'))); }
			else{  $this->session->set_userdata(array('search_reg_no' =>'')); }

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

			

			if(!empty($this->input->post('search_city_id'))){ $this->session->set_userdata(array('search_city_id' => $this->input->post('search_city_id') )); }
			else if(!empty($this->session->userdata('search_city_id'))){ $this->session->set_userdata(array('search_city_id' =>$this->session->userdata('search_city_id'))); }
			else{  $this->session->set_userdata(array('search_city_id' =>'')); }

			$count= $this->mainmodel->getReraPaggi('', '', $count=true); 
			$config['base_url'] = admin_url()."rera/rera/";;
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

		// --- Bootstrap 5 Compatible Pagination ---
$config['full_tag_open'] = '<ul class="pagination justify-content-end my-2">';
$config['full_tag_close'] = '</ul>';

$config['num_tag_open'] = '<li class="page-item">';
$config['num_tag_close'] = '</li>';

$config['cur_tag_open'] = '<li class="page-item active"><a class="page-link" href="#">';
$config['cur_tag_close'] = '</a></li>';

$config['next_tag_open'] = '<li class="page-item">';
$config['next_tag_close'] = '</li>';

$config['prev_tag_open'] = '<li class="page-item">';
$config['prev_tag_close'] = '</li>';

$config['first_tag_open'] = '<li class="page-item">';
$config['first_tag_close'] = '</li>';

$config['last_tag_open'] = '<li class="page-item">';
$config['last_tag_close'] = '</li>';

// Apply Bootstrap link styling
$config['attributes'] = ['class' => 'page-link'];

			$this->pagination->initialize($config);
			$data['results'] = $this->mainmodel->getReraPaggi($config['per_page'],$this->uri->segment(4), $count=false);
		}
		$data['cites']=$this->mainmodel->getdata("tbl_city",$city_con,"ASC","name");
		$this->load->view('superadmin/rera/public_rera',$data);
	}
	
	function details()
	{
		if($this->uri->segment(4))
		{
			$id=$this->uri->segment(4);
			$id=base64_decode($id);			
			$data['status_array']=$this->config->item('status_array');
			$row = $this->mainmodel->getPublicreraById($id);
			$data['row']=$row;
			$this->load->view('superadmin/rera/details',$data);
		}
		else
		{
			$response['code']='error_msg';
			$response['respdata']="Invaild Request";
			$this->session->set_flashdata('response',$response);
			redirect(admin_url().'rera/rera/');
		}
	}
	
	function savePublicrera()
	{
		if($this->input->post())
		{
			$name=$this->input->post('name');	
			$rera_regno=$this->input->post('rera_regno');	
			$district=$this->input->post('district');	
			$state_id=$this->input->post('state_id');	
			$city_id=$this->input->post('city_id');	
			$address=$this->input->post('address');	
			$pn_status=$this->input->post('pn_status');	

			/*$this->form_validation->set_rules('name', 'Name', 'required');
			$this->form_validation->set_rules('rera_regno', 'Rera Registration number', 'required');
			$this->form_validation->set_rules('state_id', 'State', 'required');
			$this->form_validation->set_rules('city_id', 'City', 'required');
			$this->form_validation->set_rules('district', 'district', 'required');
			$this->form_validation->set_rules('address', 'Address', 'required');
			$this->form_validation->set_rules('pn_status', 'Status', 'required');
			
			$this->form_validation->set_rules('plot_no', 'Plot Number', 'required',"<p>");
			$this->form_validation->set_rules('khasra_no', 'Khasra Number', 'required',"<p>");
			$this->form_validation->set_rules('colony_name', 'Colony Number', 'required',"<p>");
			$this->form_validation->set_rules('tehsil', 'Tehsil Number', 'required',"<p>");
			$this->form_validation->set_rules('district', 'District Number', 'required',"<p>");
			$this->form_validation->set_rules('town', 'Town Number', 'required',"<p>");
			$this->form_validation->set_rules('type_of_project', 'Type Of Project', 'required',"<p>");
			$r=$this->form_validation->run();
			
			if ($this->form_validation->run() == FALSE)
			{
				$response['code']='error_msg';
				$response['respdata']=validation_errors();//"Enter all required fileds !";
			}
			else
			{*/
				$old_img='';
				$pn_img="";
				$i=0;
				if (!empty($_FILES['files']['name'])) {
					
						
					$pn_img  = $this->fileuplod('files',array('upload_path'=>'./allimgs/legalServices/reraNotice/','allowed_types'=>'gif|jpg|png|jpeg|pdf','max_size'=>'50000'));
				// 	$filnename = $_FILES['files']['tmp_name'];
				// 	$slug = rand();
				// 	$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/Publicrera/"));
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
					'rera_regno'=>$rera_regno,
					'district'=>$district,
					'state_id'=>$state_id,
					'city_id'=>$city_id,
					'address'=>$address,
					'pn_status'=>$pn_status,
					'pn_img'=>$pn_img,
					"plot_no"=>$this->input->post("plot_no"),
						"khasra_no"=>$this->input->post("khasra_no"),
						"colony_name"=>$this->input->post("colony_name"),
						"tehsil"=>$this->input->post("tehsil"),
						"district"=>$this->input->post("district"),
						"type_of_project"=>$this->input->post("type_of_project"),
						"town"=>$this->input->post("town"),
						"total"=>$this->input->post("total"),
						
					);	
				if($this->input->post('edit_id'))
				{
					$id=base64_decode($this->input->post('edit_id'));
					if(!empty($id))
					{
						$whe=array("id"=>$id);
						$update_id=$this->mainmodel->updatedata("tbl_rera",$whe,$savedata);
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
					$insert_id=$this->mainmodel->adddata("tbl_rera",$savedata);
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
			//}
			$this->session->set_flashdata('response',$response);
		}
		redirect(admin_url().'rera/rera');
	}
	
	function deletePublicrera($id)
	{
		$id=base64_decode($id);
		$whe=array("id"=>$id);
		$savedata=array('delete_status'=>1);
		$update_id=$this->mainmodel->updatedata("tbl_rera",$whe,$savedata);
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
	
	function statusUpdatePublicrera($id)
	{
		$data_id=base64_decode($id);
		$status=$this->input->get('status');
		$tabl="tbl_rera";
		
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
		$data['del_url']=admin_url()."rera/deleteNewspaper/";
		$this->load->view('superadmin/rera/newspaper',$data);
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
		$data['del_url']=admin_url()."rera/deleteNewspaper/";
		$con=array("nt_status"=>1);
		$data['results']=$this->mainmodel->getdata("tbl_newspaper",$con);
		$this->load->view('superadmin/rera/newspaper',$data);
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
		redirect(admin_url().'rera/newspaper');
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
	public function delete_notice()
{
    $id = base64_decode($this->input->post('id'));
    $result = $this->Mainmodel->deletedata('tbl_rera', array('id' => $id));

    if ($result) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
}

	
}