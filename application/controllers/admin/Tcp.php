<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");

class Tcp extends CI_Controller {
	public function __construct(){
		parent::__construct();
		if(!$this->session->userdata('superid')){
			redirect(base_url());
		}
		$this->load->model('mainmodel');
	}

	function index()
	{
		$con=array("cat_id"=>TCP_ID);
		$data['res']=$this->mainmodel->gettablerow("tbl_legal_service",$con);	
		$this->load->view('superadmin/tcp/index',$data);
	}
	public function resetFilterTcp(){  
        $page_id= $this->uri->segment(4);
      if($page_id==1){ $url_page="tcp"; }
        unset($_SESSION['search_name'],$_SESSION['search_proprietor_name'],$_SESSION['search_pn_status'],$_SESSION['search_plot'],$_SESSION['search_khasra'],$_SESSION['search_city_id'],$_SESSION['search_town']);
        redirect(admin_url().'tcp/'.$url_page); 
    }
	
	public function fileuplod($filename, $config) {
    $CI =& get_instance();
    $CI->load->library('upload', $config);
    if (!$CI->upload->do_upload($filename)) {
        $error = $CI->upload->display_errors();
        log_message('error', 'File upload failed: ' . $error);
        return ['error' => $error]; // Return error array
    } else {
        $data = $CI->upload->data();
        log_message('debug', 'File uploaded: ' . $data['file_name']);
        return $data['file_name']; // Return string (file name)
    }
}
	
	function saveBioPublictcp()
	{
		if($this->input->post('title'))
		{
			$title=$this->input->post('title');	
			$caption=$this->input->post('caption');
			$desc=$this->input->post('desc');	
			$cat_id=TCP_ID;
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
					$img  = $this->fileuplod('files',array('upload_path'=>'./allimgs/legalServices/tncpNotice/','allowed_types' => 'pdf|PDF','max_size'=>'50000'));
					
				// 	$filnename = $_FILES['files']['tmp_name'];
				// 	$slug = rand();
				// 	$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/Publictcp/"));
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
		redirect(admin_url().'tcp/index/');		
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
			$con=array("sid"=>TCP_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_data",$con,"desc","s_order");	
		}		
		$data['del_url']=admin_url()."tcp/deleteData/1/";
		$data['status_url']=admin_url()."tcp/statusUpdate/1/";
		$data['order_url']=admin_url()."tcp/updateOrder/1/";
		$data['img_type']='accept="image/*"';
		$data['type']=1;
		$data['file_type']="Image";
		$data['status_array']=$this->config->item('status_array');		
		$this->load->view('superadmin/tcp/service',$data);
	}
	
	function tcpType()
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
			$con=array("sid"=>TCP_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_cat",$con,"desc","s_order");	
		}
		$data['del_url']=admin_url()."tcp/deleteData/2/";
		$data['status_url']=admin_url()."tcp/statusUpdate/2/";
		$data['order_url']=admin_url()."tcp/updateOrder/2/";
		$data['type']=2;
		$data['file_type']="Image";
		$data['img_type']='accept="image/*"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/tcp/tcp_type',$data);		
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
			$con=array("sid"=>TCP_ID,'d_status'=>2);
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_testimonial",$con,"desc","s_order");	
		}
		$data['del_url']=admin_url()."tcp/deleteData/3/";
		$data['status_url']=admin_url()."tcp/statusUpdate/3/";
		$data['order_url']=admin_url()."tcp/updateOrder/3/";
		$data['type']=3;
		$data['file_type']="Image";
		$data['img_type']='accept="image/*"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/tcp/testimonial',$data);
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
				$pg="tcpType";			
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
							$config['allowed_types'] = 'pdf|PDF'; 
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
						$cat_id=TCP_ID;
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
		redirect(admin_url().'tcp/'.$pg."/");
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
    // Validate state ID
    if (empty($id)) {
        $response = array(
            'status' => 'error',
            'message' => 'State ID is required'
        );
        echo json_encode($response);
        return;
    }

    $con = array("st_id" => $id, "delete_status" => 2);
    $cites = $this->mainmodel->getdata("tbl_city", $con, "ASC", "name");
    
    if ($cites) {
        $city_array = array();
        foreach ($cites as $city) {
            $city_array[] = array(
                'cid' => $city->cid,
                'name' => ucfirst($city->name)
            );
        }
        $response = array(
            'status' => 'success',
            'data' => $city_array
        );
    } else {
        $response = array(
            'status' => 'error',
            'message' => 'No cities found for this state'
        );
    }
    // Set JSON header and output response
    $this->output
        ->set_content_type('application/json')
        ->set_output(json_encode($response));
}
	
	public function tcp()
{
    $con = array("sid" => TCP_ID, 'd_status' => 2);
    $data['tcpTypes'] = $this->mainmodel->getdata("tbl_legal_service_cat", $con, "desc", "s_order");
    $data['end_dt'] = date("d-M-Y");
    $data['del_url'] = admin_url() . "tcp/deletePublictcp/";
    $data['status_url'] = admin_url() . "tcp/statusUpdatePublictcp/";
    $data['status_array'] = $this->config->item('status_array');

    // Fetch states for the state dropdown
    $state_con = array("delete_status" => 2);
    $data['states'] = $this->mainmodel->getdata("tbl_state", $state_con, "ASC", "st_name");

    // Fetch cities for the city dropdown (optional, for pre-population)
    $city_con = array("delete_status" => 2);
    $data['cites'] = $this->mainmodel->getdata("tbl_city", $city_con, "ASC", "name");

    if ($this->input->get('edit_id')) {
        $edit_id = $this->input->get('edit_id');
        $id = base64_decode($edit_id);
        $con = array("id" => $id);
        $row = $this->mainmodel->gettablerow("tbl_tncp", $con);
        $data['row'] = $row;
        $data['state_id'] = $row->state_id ?? '';
        $data['city_id'] = $row->city_id ?? '';
    } else {
        // Search filters
        if (!empty($this->input->post('search_name'))) {
            $this->session->set_userdata(array('search_name' => $this->input->post('search_name')));
        } else if (!empty($this->session->userdata('search_name'))) {
            $this->session->set_userdata(array('search_name' => $this->session->userdata('search_name')));
        } else {
            $this->session->set_userdata(array('search_name' => ''));
        }

		if (!empty($this->input->post('search_town'))) {
            $this->session->set_userdata(array('search_town' => $this->input->post('search_town')));
        } else if (!empty($this->session->userdata('search_town'))) {
            $this->session->set_userdata(array('search_town' => $this->session->userdata('search_town')));
        } else {
            $this->session->set_userdata(array('search_town' => ''));
        }


       /* if (!empty($this->input->post('search_proprietor_name'))) {
            $this->session->set_userdata(array('search_proprietor_name' => $this->input->post('search_proprietor_name')));
        } else if (!empty($this->session->userdata('search_proprietor_name'))) {
            $this->session->set_userdata(array('search_proprietor_name' => $this->session->userdata('search_proprietor_name')));
        } else {
            $this->session->set_userdata(array('search_proprietor_name' => ''));
        }

        if (!empty($this->input->post('search_pn_status'))) {
            $this->session->set_userdata(array('search_pn_status' => $this->input->post('search_pn_status')));
        } else if (!empty($this->session->userdata('search_pn_status'))) {
            $this->session->set_userdata(array('search_pn_status' => $this->session->userdata('search_pn_status')));
        } else {
            $this->session->set_userdata(array('search_pn_status' => ''));
        }*/

        if (!empty($this->input->post('search_plot'))) {
            $this->session->set_userdata(array('search_plot' => $this->input->post('search_plot')));
        } else if (!empty($this->session->userdata('search_plot'))) {
            $this->session->set_userdata(array('search_plot' => $this->session->userdata('search_plot')));
        } else {
            $this->session->set_userdata(array('search_plot' => ''));
        }

        if (!empty($this->input->post('search_khasra'))) {
            $this->session->set_userdata(array('search_khasra' => $this->input->post('search_khasra')));
        } else if (!empty($this->session->userdata('search_khasra'))) {
            $this->session->set_userdata(array('search_khasra' => $this->session->userdata('search_khasra')));
        } else {
            $this->session->set_userdata(array('search_khasra' => ''));
        }

        if (!empty($this->input->post('search_city_id'))) {
            $this->session->set_userdata(array('search_city_id' => $this->input->post('search_city_id')));
        } else if (!empty($this->session->userdata('search_city_id'))) {
            $this->session->set_userdata(array('search_city_id' => $this->session->userdata('search_city_id')));
        } else {
            $this->session->set_userdata(array('search_city_id' => ''));
        }

        $count = $this->mainmodel->getTcpPaggi('', '', $count = true);
        $config['base_url'] = admin_url() . "tcp/tcp/";
        $config['per_page'] = 10;
        $config['total_rows'] = $count;
        $start = ($count == 0) ? (int)$this->uri->segment(4) : (int)$this->uri->segment(4) + 1;
        $data['counting'] = $start;
        $end = ($this->uri->segment(4) == floor($config['total_rows'] / $config['per_page'])) ? $config['total_rows'] : (int)$this->uri->segment(4) + $config['per_page'];
        $data['result_count'] = "Showing " . $start . " - " . $end . " of " . $config['total_rows'] . " Records";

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
        $data['results'] = $this->mainmodel->getTcpPaggi($config['per_page'], $this->uri->segment(4), $count = false);
    }
    $this->load->view('superadmin/tcp/public_tcp', $data);
}
	
	function details()
	{
		if($this->uri->segment(4))
		{
			$id=$this->uri->segment(4);
			$id=base64_decode($id);			
			$data['status_array']=$this->config->item('status_array');
			$row= $this->mainmodel->gettablerow('tbl_tncp',array('delete_status'=>1));
			$data['row']=$row;
			$this->load->view('superadmin/tcp/details',$data);
		}
		else
		{
			$response['code']='error_msg';
			$response['respdata']="Invaild Request";
			$this->session->set_flashdata('response',$response);
			redirect(admin_url().'tcp/tcp/');
		}
	}
	
	function savePublictcp()
{
    if ($this->input->post('name')) {
        // Load form inputs
        $name = $this->input->post('name');
        $state_id = $this->input->post('state_id');
        $city_id = $this->input->post('cid');
        $address = $this->input->post('address');
        $pn_status = $this->input->post('pn_status');
        $architect_name = $this->input->post('architect_name');
        $proprietor_name = $this->input->post('proprietor_name');
        $p_tittle = $this->input->post('p_tittle');
        $plot_no = $this->input->post('plot_no');
        $khasra_no = $this->input->post('khasra_no');
        $colony_name = $this->input->post('colony_name');
        $tehsil = $this->input->post('tehsil');
        $district = $this->input->post('district');
        $town = $this->input->post('town');
        $dev_name = $this->input->post('dev_name');
        $total = $this->input->post('total');
        $approval_date = $this->input->post('approval_date');

        // Set form validation rules
       /* $this->form_validation->set_rules('name', 'Name', 'required|trim');
        $this->form_validation->set_rules('state_id', 'State', 'required|numeric');
        $this->form_validation->set_rules('cid', 'City', 'required|numeric');
        $this->form_validation->set_rules('address', 'Address', 'required|trim');
        $this->form_validation->set_rules('pn_status', 'Status', 'required|in_list[1,2]');
        $this->form_validation->set_rules('architect_name', 'Architect Name', 'required|trim');
        $this->form_validation->set_rules('proprietor_name', 'Proprietor Name', 'required|trim');
        $this->form_validation->set_rules('p_tittle', 'Project Title', 'required|trim');
        $this->form_validation->set_rules('plot_no', 'Plot Number', 'trim');
        $this->form_validation->set_rules('khasra_no', 'Khasra Number', 'trim');
        $this->form_validation->set_rules('colony_name', 'Colony Name', 'trim');
        $this->form_validation->set_rules('tehsil', 'Tehsil', 'trim');
        $this->form_validation->set_rules('district', 'District', 'trim');
        $this->form_validation->set_rules('town', 'Town', 'trim');
        $this->form_validation->set_rules('dev_name', 'Developer Name', 'trim');
        $this->form_validation->set_rules('total', 'Total', 'numeric');
        $this->form_validation->set_rules('approval_date', 'Approval Date', 'required|callback_validate_date');

        if ($this->form_validation->run() == FALSE) {
            $response['code'] = 'error_msg';
            $response['respdata'] = validation_errors();
            log_message('debug', 'Validation Errors: ' . validation_errors());
        } else {*/
            $pn_img = 'default.pdf'; // Default value for NOT NULL column
            // Handle file upload (PDF)
            if (!empty($_FILES['files']['name'])) {
                $upload_path = FCPATH . 'allimgs/legalServices/tncpNotice/';
                $upload_result = $this->fileuplod('files', array(
                    'upload_path' => $upload_path,
                    'allowed_types' => 'pdf|PDF|application/pdf|application/x-pdf|application/octet-stream',
                    'max_size' => '50000'
                ));
                if (is_array($upload_result) && isset($upload_result['error'])) {
                    $response['code'] = 'error_msg';
                    $response['respdata'] = $upload_result['error'];
                    log_message('error', 'File upload error: ' . $upload_result['error']);
                    $this->session->set_flashdata('response', $response);
                    redirect(admin_url() . 'tcp/tcp');
                    return; // Stop execution if upload fails
                } else {
                    $pn_img = $upload_result; // String: file name
                }
            } elseif ($this->input->post('old_img')) {
                $pn_img = $this->input->post('old_img');
            }

            // Prepare data for saving
            $savedata = array(
                'name' => $name,
                'state_id' => $state_id,
                'city_id' => $city_id,
                'address' => $address,
                'pn_status' => $pn_status,
                'pn_img' => $pn_img, // Always a string
                'architect_name' => $architect_name,
                'proprietor_name' => $proprietor_name,
                'p_tittle' => $p_tittle,
                'plot_no' => $plot_no,
                'khasra_no' => $khasra_no,
                'colony_name' => $colony_name,
                'tehsil' => $tehsil,
                'district' => $district,
                'town' => $town,
                'dev_name' => $dev_name,
                'total' => $total,
                'approval_date' => date('d-m-Y', strtotime($approval_date)),
                'path' => $upload_path . $pn_img,
                'add_date' => date('d-m-Y'),
                'insertdatetime' => date('d-m-Y H:i:s')
            );

            if ($this->input->post('edit_id')) {
                // Update existing record
                $id = base64_decode($this->input->post('edit_id'));
                if (!empty($id)) {
                    $whe = array("id" => $id);
                    $update_id = $this->mainmodel->updatedata("tbl_tncp", $whe, $savedata);
                    if ($update_id) {
                        $response['code'] = 'suc_msg';
                        $response['respdata'] = "Record updated successfully";
                        log_message('success', 'Update successful for ID: ' . $id);
                    } else {
                        $response['code'] = 'error_msg';
                        $response['respdata'] = "Failed to update record";
                        log_message('error', 'Update failed for tbl_tncp with ID: ' . $id . ' - Data: ' . print_r($savedata, true));
                    }
                } else {
                    $response['code'] = 'error_msg';
                    $response['respdata'] = "Invalid Request";
                    log_message('error', 'Invalid edit_id in savePublictcp');
                }
            } else {
                // Insert new record
                $insert_id = $this->mainmodel->adddata("tbl_tncp", $savedata);
                if ($insert_id) {
                    $response['code'] = 'suc_msg';
                    $response['respdata'] = "Record added successfully";
                    log_message('success', 'Insert successful, ID: ' . $insert_id);
                } else {
                    $response['code'] = 'error_msg';
                    $response['respdata'] = "Failed to add record";
                    log_message('error', 'Insert failed for tbl_tncp - Data: ' . print_r($savedata, true));
                }
            }
      //  }
        $this->session->set_flashdata('response', $response);
    }
    redirect(admin_url() . 'tcp/tcp');
}

// Custom date validation
public function validate_date($date) {
    if (empty($date) || !strtotime($date)) {
        $this->form_validation->set_message('validate_date', 'The Approval Date is invalid.');
        return FALSE;
    }
    return TRUE;
}
	
	function deletePublictcp($id)
	{
		$id=base64_decode($id);
		$whe=array("id"=>$id);
		$savedata=array('delete_status'=>2);
		$update_id=$this->mainmodel->updatedata("tbl_tncp",$whe,$savedata);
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
	
	function statusUpdatePublictcp($id)
	{
		$data_id=base64_decode($id);
		$status=$this->input->get('status');
		$tabl="tbl_tncp";
		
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
	
/**************************18-02-2025 *********************************************/
	function payment_service(){
    $con=array("cat_id"=>PUBLIC_NOTICE_ID);
    $service_data = [
        'category_id' => '7',
        'status'=>'1',
        'payment_status'=>'1'
    ];

    $data['results'] = $this->Mainmodel->getdata('tbl_service_payment', $service_data);	
		// $data['del_url']=admin_url()."notice/payment_service/";
		$this->load->view('superadmin/tcp/manage_payment',$data);    
	}

	public function service_detail()
	{
	  
	    if ($this->input->get('pn_id')) {
	        $pn_id = $this->input->get('pn_id');

	        // Fetch the details using your model
	        $row = $this->mainmodel->gettablerow('tbl_tncp',array('id'=>$pn_id));
	        $state = $this->mainmodel->gettablerow('tbl_state',array('st_id'=>$row->state_id));
	        $city = $this->mainmodel->gettablerow('tbl_city',array('cid'=>$row->city_id));
	
          $public_date = date('d-m-Y',strtotime($row->publish_date));
					if ($row) {
					    // Prepare the response data
	            $tableRows = "";
	            $tableRows .= "<tr><th>Name</th><td>{$row->name}</td></tr>";
	            $tableRows .= "<tr><th>Plot No</th><td>{$row->plot_no}</td></tr>";
	            $tableRows .= "<tr><th>Khasra No</th><td>{$row->khasra_no}</td></tr>";
	            $tableRows .= "<tr><th>Colony Name</th><td>{$row->colony_name}</td></tr>";
	            $tableRows .= "<tr><th>Town</th><td>{$row->town}</td></tr>";
	            $tableRows .= "<tr><th>Tehsil</th><td>{$row->tehsil}</td></tr>";
	            $tableRows .= "<tr><th>District</th><td>{$row->district}</td></tr>";
	            $tableRows .= "<tr><th>Purpose</th><td>{$row->p_tittle}</td></tr>";
	            $tableRows .= "<tr><th>Address</th><td>{$row->address}</td></tr>";
	            $tableRows .= "<tr><th>Architect Name</th><td>{$row->architect_name}</td></tr>";
	            $tableRows .= "<tr><th>Approval Date</th><td>{$row->approval_date}</td></tr>";
	            $tableRows .= "<tr><th>Proprietor Name</th><td>{$row->proprietor_name}</td></tr>";
	            $tableRows .= "<tr><th>State</th><td>{$state->st_name}</td></tr>"; // You can map state_id to actual state name if needed
	            $tableRows .= "<tr><th>City</th><td>{$city->name}</td></tr>"; // Similarly, map city_id to actual city name
	            $tableRows .= "<tr><th>Status</th><td>" . ($row->pn_status == 1 ? 'Active' : 'Inactive') . "</td></tr>";
	            $tableRows .= "<tr><th>Add Date</th><td>{$row->add_date}</td></tr>";
	            $tableRows .= "<tr><th>Delete Status</th><td>{$row->delete_status}</td></tr>";
	            $tableRows .= "<tr><th>Insert DateTime</th><td>{$row->insertdatetime}</td></tr>";

	            // Return the generated table rows as the response
	            echo $tableRows;
	        } else {
	            // If no data is found
	            echo '<tr><td colspan="2">Notice not found</td></tr>';
	        }
	    } else {
	        echo '<tr><td colspan="2">Invalid pn_id</td></tr>';
	    }
	}
	
	public function deleteRecord($encoded_id = null, $table = null)
	{
		$id = base64_decode($encoded_id);

		if ($id && $table) {
			$this->db->where('id', $id);
			$deleted = $this->db->delete($table);

			if ($deleted) {
				$this->session->set_flashdata('response', [
					'code' => 'suc_msg',
					'status' => 200,
					'respdata' => 'Record deleted successfully'
				]);
			} else {
				$this->session->set_flashdata('response', [
					'code' => 'error_msg',
					'status' => 400,
					'respdata' => 'Failed to delete record'
				]);
			}
		}

		redirect($_SERVER['HTTP_REFERER']);
	}


	
}