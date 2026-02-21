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
		
		$con=array("cat_id"=>PUBLIC_NOTICE_ID);
		$data['res']=$this->mainmodel->gettablerow("tbl_legal_service",$con);	
		$this->load->view('superadmin/notice/index',$data);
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

	public function resetFilterPublicNotice(){  
        $page_id= $this->uri->segment(4);
      if($page_id==1){ $url_page="notice"; }
        unset($_SESSION['search_name'],$_SESSION['search_nt_id'],$_SESSION['search_news_id'],$_SESSION['search_pn_status'],$_SESSION['search_plot'],$_SESSION['search_khasra'],$_SESSION['search_state_id'],$_SESSION['search_city_id'],$_SESSION['search_colony_name'],$_SESSION['search_town']);
        redirect(admin_url().'notice/'.$url_page); 
    }
	
	function saveBioPublicNotice()
	{
		if($this->input->post('title'))
		{
			$title=$this->input->post('title');	
			$caption=$this->input->post('caption');
			$desc=$this->input->post('desc');	
			$cat_id=PUBLIC_NOTICE_ID;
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
					
					
				// 	$filnename = $_FILES['files']['tmp_name'];
				// 	$slug = rand();
				// 	$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/PublicNotice/"));
				// 	$img  = $resss['public_id'];
				// 	$dd=$this->input->post('old_img');
				// 	if(!empty($dd))
				// 	{
				// 		\Cloudinary\Uploader::destroy($dd);
				// 	}
				
				$img  = $this->fileuplod('files',array('upload_path'=>'./allimgs/legalServices/publicNotice/','allowed_types'=>'gif|jpg|png|jpeg|webp','max_size'=>'50000'));
					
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
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_data",$con,"desc","s_order");	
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
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_service_cat",$con,"desc","s_order");	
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
			$data['legal_service_list']=$this->mainmodel->getdata("tbl_legal_testimonial",$con,"desc","s_order");	
		}
		$data['del_url']=admin_url()."notice/deleteData/3/";
		$data['status_url']=admin_url()."notice/statusUpdate/3/";
		$data['order_url']=admin_url()."notice/updateOrder/3/";
		$data['type']=3;
		$data['file_type']="Image";
		$data['img_type']='accept="image/*,image/webp"';
		$data['status_array']=$this->config->item('status_array');	
		$this->load->view('superadmin/notice/testimonial',$data);
	}
	
	
function saveServices()
{
    if ($this->input->post('title')) {
        $titles = $this->input->post('title');
        $type = $this->input->post('type');
        $desc = $this->input->post('desc');

        // Determine table and page
        if ($type == 1) {
            $tabl = "tbl_legal_service_data";
            $pg = "services";
        } else if ($type == 2) {
            $tabl = "tbl_legal_service_cat";
            $pg = "noticeType";
        } else if ($type == 3) {
            $tabl = "tbl_legal_testimonial";
            $pg = "testimonial";
        }

        $i = 0;

        if (!empty($titles)) {
            foreach ($titles as $title) {
                $img = "";
                if (!empty($_FILES['files']['name'][$i])) {
                    $_FILES['file']['name']     = $_FILES['files']['name'][$i];
                    $_FILES['file']['type']     = $_FILES['files']['type'][$i];
                    $_FILES['file']['tmp_name'] = $_FILES['files']['tmp_name'][$i];
                    $_FILES['file']['error']    = $_FILES['files']['error'][$i];
                    $_FILES['file']['size']     = $_FILES['files']['size'][$i];

                    $uploadPath = './allimgs/legalServices/' . $pg . '/';
                    $config['upload_path']   = $uploadPath;
                    $config['allowed_types'] = 'jpg|jpeg|png|webp';
                    $config['max_size']      = '50000';

                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('file')) {
                        $fileData = $this->upload->data();
                        $img = $fileData['file_name'];
                    }
                }

                $description = $desc[$i];

                // Base savedata
                $savedata = array(
                    'title' => $title,
                    'description' => $description,
                    'img' => $img
                );

                if ($this->input->post('d_id')) {
                    $d_id = base64_decode($this->input->post('d_id'));
                    $whe = array("d_id" => $d_id);

                    if ($this->input->post('old_img') && empty($img)) {
                        $img = $this->input->post('old_img');
                        $savedata['img'] = $img;
                    }

            $update_id = $this->mainmodel->updatedatauspNotice($tabl, $whe, $savedata);

if ($update_id !== false) {
    $response['code'] = 'suc_msg';
    $response['respdata'] = "Record updated successfully";
} else {
    $response['code'] = 'error_msg';
    $response['respdata'] = "Record not updated!";
}

                } else {
                    $cat_id = PUBLIC_NOTICE_ID;
                    $con = array("sid" => $cat_id, 'd_status' => 2);
                    $s_order = $this->mainmodel->getMaxServiceOrder($tabl, $con);

                    $savedata['sid'] = $cat_id;
                    $savedata['s_order'] = $s_order;

                    $insert_id = $this->mainmodel->adddata($tabl, $savedata);
                    if ($insert_id) {
                        $response['code'] = 'suc_msg';
                        $response['respdata'] = "Record added successfully";
                    } else {
                        $response['code'] = 'error_msg';
                        $response['respdata'] = "Record did not add";
                    }
                }
                $i++;
            }

            $this->session->set_flashdata('response', $response);
        }
    }

    redirect(admin_url() . 'notice/' . $pg . "/");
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
		$cites=$this->mainmodel->getdata("tbl_city",$con,"asc","name");
		$city_opt="<option value=''>Select</option>";
		foreach($cites as $city)
		{
			$city_opt.="<option value='".$city->cid."'>".$city->name."</option>";
		}
		echo $city_opt;		
	}
	
	public function notice_old()
	{
		//$con=array("nt_status"=>1);
		//$data['noticeTypes']=$this->mainmodel->getdata("tbl_notice_type",$con);
		$con=array("sid"=>PUBLIC_NOTICE_ID,'d_status'=>2);
		$data['noticeTypes']=$this->mainmodel->getdata("tbl_legal_service_cat",$con,"desc","s_order");
		$con=array("nt_status"=>1);
		$data['newspapers']=$this->mainmodel->getdata("tbl_newspaper",$con,"desc","name");
		$con=array("delete_status"=>2);
		$data['states']=$this->mainmodel->getdata("tbl_state",$con,"desc","st_name");	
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
		$data['cites']=$this->mainmodel->getdata("tbl_city",$city_con,"desc","name");
		$this->load->view('superadmin/notice/public_notice',$data);
	}


	public function notice($offset=0)
	{	
		$con=array("sid"=>PUBLIC_NOTICE_ID,'d_status'=>2);
		$data['noticeTypes']=$this->mainmodel->getdata("tbl_legal_service_cat",$con,"desc","s_order");
		$con=array("nt_status"=>1);
		$data['newspapers']=$this->mainmodel->getdata("tbl_newspaper",$con,"desc","name");
		$con=array("delete_status"=>2);
		$data['states']=$this->mainmodel->getdata("tbl_state",$con,"desc","st_name");	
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
			if(!empty($this->input->post('search_name'))){ $this->session->set_userdata(array('search_name' => $this->input->post('search_name') )); }
			else if(!empty($this->session->userdata('search_name'))){ $this->session->set_userdata(array('search_name' =>$this->session->userdata('search_name'))); }
			else{  $this->session->set_userdata(array('search_name' =>'')); }
			
			if(!empty($this->input->post('search_nt_id'))){ $this->session->set_userdata(array('search_nt_id' => $this->input->post('search_nt_id') )); }
			else if(!empty($this->session->userdata('search_nt_id'))){ $this->session->set_userdata(array('search_nt_id' =>$this->session->userdata('search_nt_id'))); }
			else{  $this->session->set_userdata(array('search_nt_id' =>'')); }

			if(!empty($this->input->post('search_news_id'))){ $this->session->set_userdata(array('search_news_id' => $this->input->post('search_news_id') )); }
			else if(!empty($this->session->userdata('search_news_id'))){ $this->session->set_userdata(array('search_news_id' =>$this->session->userdata('search_news_id'))); }
			else{  $this->session->set_userdata(array('search_news_id' =>'')); }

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

			$count= $this->mainmodel->getPublicNoticePaggi('', '', $count=true); 
			$config['base_url'] = admin_url()."notice/notice/";;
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
			$data['results'] = $this->mainmodel->getPublicNoticePaggi($config['per_page'],$this->uri->segment(4), $count=false);
		}
		$data['cites']=$this->mainmodel->getdata("tbl_city",$city_con,"asc","name");
			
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
	
	function savePublicNotice(){
	    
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
			
			/*$this->form_validation->set_rules('name', 'Name', 'required');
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
			$this->form_validation->set_rules('plot_no', 'Plot Number', 'required',"<p>");
			$this->form_validation->set_rules('khasra_no', 'Khasra Number', 'required',"<p>");
			$this->form_validation->set_rules('colony_name', 'Colony Number', 'required',"<p>");
			$this->form_validation->set_rules('tehsil', 'Tehsil Number', 'required',"<p>");
			$this->form_validation->set_rules('district', 'District Number', 'required',"<p>");
			$this->form_validation->set_rules('town', 'Town Number', 'required',"<p>");
			$this->form_validation->set_rules('purpose', 'Purpose', 'required',"<p>");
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
					
					
					$filnename = $_FILES['files']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/PublicNotice/"));
					$pn_img  = $resss['public_id'];
					$dd=$this->input->post('old_img');
					if(!empty($dd))
					{
						\Cloudinary\Uploader::destroy($dd);
					}
					$pn_img  = $this->fileuplod('files',array('upload_path'=>'./allimgs/legalServices/publicNotice/notice/','allowed_types'=>'gif|jpg|png|jpeg|pdf|webp','max_size'=>'50000'));
				}

				if (!empty($_FILES['files']['name'])) {
					
					
					$filnename = $_FILES['fullimg']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/PublicNotice/"));
					$fullimg  = $resss['public_id'];
				
					$fullimg  = $this->fileuplod('files',array('upload_path'=>'./allimgs/legalServices/publicNotice/notice/','allowed_types'=>'gif|jpg|png|jpeg|pdf|webp','max_size'=>'50000'));
				}

				if($this->input->post('old_img'))
				{
					if(empty($pn_img))
					{
						$old_img=$this->input->post('old_img');
						$pn_img=$old_img;
					}
				}
				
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
						"advo_cno"=>$advo_cno,
						"plot_no"=>$this->input->post("plot_no"),
						"khasra_no"=>$this->input->post("khasra_no"),
						"colony_name"=>$this->input->post("colony_name"),
						"tehsil"=>$this->input->post("tehsil"),
						"district"=>$this->input->post("district"),
						"purpose"=>$this->input->post("purpose"),
						"town"=>$this->input->post("town"),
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
			//}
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


	 function table_delete_record_service()
	{
		print_r(get_id); exit;

		
		$get_id = $this->input->get('id');
		$get_table = $this->input->get('table');
		$auto_id = $this->input->get('auto_id');

		// Decode the ID if necessary
		$decoded_id = base64_decode($get_id);

		
		$result = $this->Mainmodel->deleterrow($get_table, $auto_id, $decoded_id);
		if ($result) {
			$this->session->set_flashdata('msg', '<p  style="color: green;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record deleted successfully!</p>');
			redirect(admin_url().'notice/notice');
			
		} else {
			$this->session->set_flashdata('msg', '<p  style="color: red;font-size: 14px;text-transform: uppercase;font-weight: 600;">Record did not delete!</p>');
			redirect(admin_url().'notice/notice');
			
		}
		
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
/**************************18-02-2025 *********************************************/
	function payment_service(){
    $con=array("cat_id"=>PUBLIC_NOTICE_ID);
    $service_data = [
        'category_id' => '2',
        'status'=>'1',
        'payment_status'=>'1'
    ];

    $data['results'] = $this->Mainmodel->getdata('tbl_service_payment', $service_data);	
		// $data['del_url']=admin_url()."notice/payment_service/";
		$this->load->view('superadmin/notice/manage_payment',$data);    
	}

	public function service_detail()
	{
	  
	    if ($this->input->get('pn_id')) {
	        $pn_id = $this->input->get('pn_id');

	        // Fetch the details using your model
	        $row = $this->mainmodel->getPublicNoticeById($pn_id);
          $public_date = date('d-m-Y',strtotime($row->publish_date));
	        if ($row) {
	            // Generate the table rows as HTML
	            $tableRows = "<tr><th>Name</th><td>{$row->name}</td></tr>";
	            $tableRows .= "<tr><th>Plot No</th><td>{$row->plot_no}</td></tr>";
	            $tableRows .= "<tr><th>Khasra No</th><td>{$row->khasra_no}</td></tr>";
	            $tableRows .= "<tr><th>Colony Name</th><td>{$row->colony_name}</td></tr>";
	            $tableRows .= "<tr><th>Town</th><td>{$row->town}</td></tr>";
	            $tableRows .= "<tr><th>Tehsil</th><td>{$row->tehsil}</td></tr>";
	            $tableRows .= "<tr><th>District</th><td>{$row->district}</td></tr>";
	            $tableRows .= "<tr><th>Purpose</th><td>{$row->purpose}</td></tr>";
	            $tableRows .= "<tr><th>Address</th><td>{$row->address}</td></tr>";
	            $tableRows .= "<tr><th>Advo Name</th><td>{$row->advo_name}</td></tr>";
	            $tableRows .= "<tr><th>Advo Contact No</th><td>{$row->advo_cno}</td></tr>";
	            $tableRows .= "<tr><th>Status</th><td>" . ($row->pn_status == 1 ? 'Active' : 'Inactive') . "</td></tr>";
	            $tableRows .= "<tr><th>Publish Date</th><td>{$public_date}</td></tr>";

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


	
}