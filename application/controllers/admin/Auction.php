<?php
defined('BASEPATH') or exit('No direct script access allowed');
require_once("assets/admins/vendor/autoload.php");
require_once("assets/admins/config-cloud.php");

class Auction extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		if (!$this->session->userdata('superid')) {
			redirect(base_url());
		}
		$this->load->model('mainmodel');
	}

	function index()
	{
		$con = array("cat_id" => AUCTION_ID);
		$data['res'] = $this->mainmodel->gettablerow("tbl_legal_service", $con);
		$this->load->view('superadmin/auction/index', $data);
	}

	public function resetFilterPublicAuction(){  
        $page_id= $this->uri->segment(4);
      if($page_id==1){ $url_page="auction"; }
        unset($_SESSION['search_name'],$_SESSION['search_pn_status'],$_SESSION['search_plot'],$_SESSION['search_khasra'],$_SESSION['search_state_id'],$_SESSION['search_city_id'],$_SESSION['search_colony_name'],$_SESSION['search_town']);
        redirect(admin_url().'auction/'.$url_page); 
    }

	public function fileuplod($filename, $config)
	{
		// echo $filename;
		// die();
		$CI =& get_instance();
		$CI->load->library('upload', $config);
		if (!$CI->upload->do_upload($filename)) {
			$error = array('error' => $CI->upload->display_errors());
			$CI->session->set_flashdata('form_err', $error);
			return $error;
		} else {
			$data = $CI->upload->data();
			return $data['file_name'];
		}
	}
	function saveBioPublicauction()
	{
		if ($this->input->post('title')) {
			$title = $this->input->post('title');
			$caption = $this->input->post('caption');
			$desc = $this->input->post('desc');
			$cat_id = AUCTION_ID;
			$this->form_validation->set_rules('title', 'Title', 'required');

			if ($this->form_validation->run() == FALSE) {
				$response['code'] = 'error_msg';
				$response['respdata'] = "Enter all required fileds !";
			} else {
				if (!empty($_FILES['files']['name'])) {
					$img = $this->fileuplod('files', array('upload_path' => './allimgs/legalServices/auctionNotice/', 'allowed_types' => 'gif|jpg|png|jpeg', 'max_size' => '50000'));

					// 	$filnename = $_FILES['files']['tmp_name'];
					// 	$slug = rand();
					// 	$resss = \Cloudinary\Uploader::upload($filnename,array('public_id' => $slug,"folder" => "proclee/Publicauction/"));
					// 	$img  = $resss['public_id'];
					// 	$dd=$this->input->post('old_img');
					// 	if(!empty($dd))
					// 	{
					// 		\Cloudinary\Uploader::destroy($dd);
					// 	}

				}
				if ($this->input->post('old_img')) {
					if (empty($img)) {
						$img = $this->input->post('old_img');
					}
				}
				$savedata = array(
					'title' => $title,
					'description' => $desc,
					"caption" => $caption,
					"img" => $img
				);

				if ($this->input->post('edit_id')) {
					$whe = array("cat_id" => $cat_id);
					$update_id = $this->mainmodel->updatedata("tbl_legal_service", $whe, $savedata);
					if ($update_id) {
						$response['code'] = 'suc_msg';
						$response['respdata'] = "Record updated successfully";
					} else {
						$response['code'] = 'error_msg';
						$response['respdata'] = "Invaild Request";
					}
				} else {

					$savedata['cat_id'] = $cat_id;
					$insert_id = $this->mainmodel->adddata("tbl_legal_service", $savedata);
					$response['code'] = 'suc_msg';
					$response['respdata'] = "Record added successfully";

				}
			}
			$this->session->set_flashdata('response', $response);
		}
		redirect(admin_url() . 'auction/index/');
	}

	function services()
	{
		if ($this->uri->segment(4)) {
			$edit_id = $this->uri->segment(4);
			$d_id = base64_decode($edit_id);
			$con = array("d_id" => $d_id);
			$row = $this->mainmodel->gettablerow("tbl_legal_service_data", $con);
			$data['row'] = $row;
		} else {
			$con = array("sid" => AUCTION_ID, 'd_status' => 2);
			$data['legal_service_list'] = $this->mainmodel->getdata("tbl_legal_service_data", $con, "desc", "s_order");
		}
		$data['del_url'] = admin_url() . "auction/deleteData/1/";
		$data['status_url'] = admin_url() . "auction/statusUpdate/1/";
		$data['order_url'] = admin_url() . "auction/updateOrder/1/";
		$data['img_type'] = 'accept="image/*"';
		$data['type'] = 1;
		$data['file_type'] = "Image";
		$data['status_array'] = $this->config->item('status_array');
		$this->load->view('superadmin/auction/service', $data);
	}

	function auctionType()
	{
		if ($this->uri->segment(4)) {
			$edit_id = $this->uri->segment(4);
			$d_id = base64_decode($edit_id);
			$con = array("d_id" => $d_id);
			$row = $this->mainmodel->gettablerow("tbl_legal_service_cat", $con);
			$data['row'] = $row;
		} else {
			$con = array("sid" => AUCTION_ID, 'd_status' => 2);
			$data['legal_service_list'] = $this->mainmodel->getdata("tbl_legal_service_cat", $con, "desc", "s_order");
		}
		$data['del_url'] = admin_url() . "auction/deleteData/2/";
		$data['status_url'] = admin_url() . "auction/statusUpdate/2/";
		$data['order_url'] = admin_url() . "auction/updateOrder/2/";
		$data['type'] = 2;
		$data['file_type'] = "Image";
		$data['img_type'] = 'accept="image/*"';
		$data['status_array'] = $this->config->item('status_array');
		$this->load->view('superadmin/auction/auction_type', $data);
	}

	function testimonial()
	{
		if ($this->uri->segment(4)) {
			$edit_id = $this->uri->segment(4);
			$d_id = base64_decode($edit_id);
			$con = array("d_id" => $d_id);
			$row = $this->mainmodel->gettablerow("tbl_legal_testimonial", $con);
			$data['row'] = $row;
		} else {
			$con = array("sid" => AUCTION_ID, 'd_status' => 2);
			$data['legal_service_list'] = $this->mainmodel->getdata("tbl_legal_testimonial", $con, "desc", "s_order");
		}
		$data['del_url'] = admin_url() . "auction/deleteData/3/";
		$data['status_url'] = admin_url() . "auction/statusUpdate/3/";
		$data['order_url'] = admin_url() . "auction/updateOrder/3/";
		$data['type'] = 3;
		$data['file_type'] = "Image";
		$data['img_type'] = 'accept="image/*"';
		$data['status_array'] = $this->config->item('status_array');
		$this->load->view('superadmin/auction/testimonial', $data);
	}


	function saveServices()
	{
		if ($this->input->post('title')) {
			$titles = $this->input->post('title');
			$type = $this->input->post('type');
			$desc = $this->input->post('desc');

			if ($type == 1) {
				$tabl = "tbl_legal_service_data";
				$pg = "services";
			} else if ($type == 2) {
				$tabl = "tbl_legal_service_cat";
				$pg = "auctionType";
			} else if ($type == 3) {
				$tabl = "tbl_legal_testimonial";
				$pg = "testimonial";
			}
			$this->load->library('upload', $config);
			$i = 0;
			if (!empty($titles)) {
				foreach ($titles as $title) {
					$img = "";
					if (!empty($_FILES['files']['name'][$i])) {
						$filesCount = count($_FILES['files']['name']);

						$_FILES['file']['name'] = $_FILES['files']['name'][$i];
						$_FILES['file']['type'] = $_FILES['files']['type'][$i];
						$_FILES['file']['tmp_name'] = $_FILES['files']['tmp_name'][$i];
						$_FILES['file']['error'] = $_FILES['files']['error'][$i];
						$_FILES['file']['size'] = $_FILES['files']['size'][$i];

						// File upload configuration 
						$uploadPath = './allimgs/legalServices/' . $pg . '/';
						$config['upload_path'] = $uploadPath;
						$config['allowed_types'] = 'jpg|jpeg|png';
						$config['max_size'] = '50000';
						//$config['max_width'] = '1024'; 
						//$config['max_height'] = '768'; 

						// Load and initialize upload library 
						$this->load->library('upload', $config);
						$this->upload->initialize($config);

						// Upload file to server 
						if ($this->upload->do_upload('file')) {
							// Uploaded file data 
							$fileData = $this->upload->data();
							$img = $fileData['file_name'];

						} else {
							$errorUploadType .= $_FILES['file']['name'] . ' | ';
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
					$description = $desc[$i];
					$savedata = array(
						'title' => $title,
						'description' => $description,
						'img' => $img
					);

					if ($this->input->post('d_id')) {
						$d_id = $this->input->post('d_id');
						$d_id = base64_decode($d_id);
						$whe = array("d_id" => $d_id);
						if ($this->input->post('old_img')) {
							if (empty($img)) {
								$img = $this->input->post('old_img');
								$savedata['img'] = $img;
							}
						}
						$update_id = $this->mainmodel->updatedata($tabl, $whe, $savedata);
						if ($update_id) {
							$response['code'] = 'suc_msg';
							$response['respdata'] = "Record updated successfully";
						} else {
							$response['code'] = 'info_msg';
							$response['respdata'] = "Record not updated !";
						}
					} else {
						$cat_id = AUCTION_ID;
						$con = array("sid" => $cat_id, 'd_status' => 2);
						$s_order = $this->mainmodel->getMaxServiceOrder($tabl, $con);
						$savedata = array(
							'sid' => $cat_id,
							'title' => $title,
							'description' => $description,
							'img' => $img,
							's_order' => $s_order
						);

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
		redirect(admin_url() . 'auction/' . $pg . "/");
	}

	function statusUpdate($type, $id)
	{
		$data_id = base64_decode($id);
		$status = $this->input->get('status');
		if ($type == 1) {
			$tabl = "tbl_legal_service_data";
		} else if ($type == 2) {
			$tabl = "tbl_legal_service_cat";
		} else if ($type == 3) {
			$tabl = "tbl_legal_testimonial";
		}
		$whe = array("d_id" => $data_id);
		$savedata = array('status' => $status);
		$update_id = $this->mainmodel->updatedata($tabl, $whe, $savedata);
		if ($update_id) {
			$response['code'] = 'suc_msg';
			$response['status'] = 200;
			$response['respdata'] = "Record update successfully";
		} else {
			$response['code'] = 'error_msg';
			$response['status'] = 400;
			$response['respdata'] = "Record did not update ";
		}
		$this->session->set_flashdata('response', $response);
		echo json_encode($response);
	}

	function deleteData($type, $id)
	{
		$data_id = base64_decode($id);
		if ($type == 1) {
			$tabl = "tbl_legal_service_data";
		} else if ($type == 2) {
			$tabl = "tbl_legal_service_cat";
		} else if ($type == 3) {
			$tabl = "tbl_legal_testimonial";
		}
		$whe = array("d_id" => $data_id);
		$savedata = array('d_status' => 1);
		$update_id = $this->mainmodel->updatedata($tabl, $whe, $savedata);
		if ($update_id) {
			$response['code'] = 'suc_msg';
			$response['status'] = 200;
			$response['respdata'] = "Record deleted successfully";
		} else {
			$response['code'] = 'error_msg';
			$response['status'] = 400;
			$response['respdata'] = "Record did not delete ";
		}
		$this->session->set_flashdata('response', $response);
		echo json_encode($response);
	}

	public function getCites($id)
	{
		$con = array("st_id" => $id, "delete_status" => 2);
		$cites = $this->mainmodel->getdata("tbl_city", $con, "desc", "name");
		$city_opt = "<option value=''>Select</option>";
		foreach ($cites as $city) {
			$city_opt .= "<option value='" . $city->cid . "'>" . $city->name . "</option>";
		}
		echo $city_opt;
	}

	public function auction()
	{
		$con = array("sid" => AUCTION_ID, 'd_status' => 2);
		$data['auctionTypes'] = $this->mainmodel->getdata("tbl_legal_service_cat", $con, "desc", "s_order");
		$con = array("delete_status" => 2);
		$data['states'] = $this->mainmodel->getdata("tbl_state", $con, "desc", "st_name");
		$state_id = 1;
		$con['st_id'] = $state_id; //cites of MP default set
		$data['state_id'] = $state_id;
		$conn = array("del_status" => 2);
		$data['bank'] = $this->mainmodel->getdata("tbl_bank", $conn, "ASC", "bank_name");

		$city_con = $con;
		$data['end_dt'] = date("d-M-Y");
		$data['del_url'] = admin_url() . "auction/deletePublicauction/";
		$data['status_url'] = admin_url() . "auction/statusUpdatePublicauction/";
		$data['status_array'] = $this->config->item('status_array');
	if ($this->input->get('edit_id')) {

    $edit_id = $this->input->get('edit_id');
    $id = base64_decode($edit_id);

    $con = array("id" => $id);
    $row = $this->mainmodel->gettablerow("tbl_auction_notice", $con);

    // Format new fields for form
    if (!empty($row->date_of_inspection)) {
        $row->date_of_inspection = date("d-m-Y", strtotime($row->date_of_inspection));
    }

    if (!empty($row->date_of_bid)) {
        $row->date_of_bid = date("d-m-Y", strtotime($row->date_of_bid));
    }

    // Format existing auction final date if needed
    if (!empty($row->finaldate_auction)) {
        $row->finaldate_auction = date("d-m-Y", strtotime($row->finaldate_auction));
    }

    $data['row'] = $row;
}
 else {
			if(!empty($this->input->post('search_name'))){ $this->session->set_userdata(array('search_name' => $this->input->post('search_name') )); }
			else if(!empty($this->session->userdata('search_name'))){ $this->session->set_userdata(array('search_name' =>$this->session->userdata('search_name'))); }
			else{  $this->session->set_userdata(array('search_name' =>'')); }
			
			if(!empty($this->input->post('search_colony_name'))){ $this->session->set_userdata(array('search_colony_name' => $this->input->post('search_colony_name') )); }
			else if(!empty($this->session->userdata('search_colony_name'))){ $this->session->set_userdata(array('search_colony_name' =>$this->session->userdata('search_colony_name'))); }
			else{  $this->session->set_userdata(array('search_colony_name' =>'')); }

			if(!empty($this->input->post('search_town'))){ $this->session->set_userdata(array('search_town' => $this->input->post('search_town') )); }
			else if(!empty($this->session->userdata('search_town'))){ $this->session->set_userdata(array('search_town' =>$this->session->userdata('search_pn_status'))); }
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

			$count= $this->mainmodel->getPublicAuctionPaggi('', '', $count=true); 
			$config['base_url'] = admin_url()."auction/auction/";;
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
			$data['results'] = $this->mainmodel->getPublicAuctionPaggi($config['per_page'],$this->uri->segment(4), $count=false);
		}
		$co=array('nt_status'=>1);
		$data['published'] = $this->mainmodel->getdata("tbl_newspaper", $co, "desc", "");
		$data['cites'] = $this->mainmodel->getdata("tbl_city", $city_con, "ASC", "name");
		$this->load->view('superadmin/auction/public_auction', $data);
	}

	function details()
	{
		if ($this->uri->segment(4)) {
			$id = $this->uri->segment(4);
			$id = base64_decode($id);
			$data['status_array'] = $this->config->item('status_array');
			$row = $this->mainmodel->getPublicauctionById($id);
			$data['row'] = $row;
			$this->load->view('superadmin/auction/details', $data);
		} else {
			$response['code'] = 'error_msg';
			$response['respdata'] = "Invaild Request";
			$this->session->set_flashdata('response', $response);
			redirect(admin_url() . 'auction/auction/');
		}
	}




public function savePublicauction()
{
    $this->load->library('form_validation');
    //$this->form_validation->set_rules('name', 'Name', 'required|trim');

  /*  if ($this->form_validation->run() == FALSE) {
        $this->session->set_flashdata('error', 'Validation failed.');
        redirect($_SERVER['HTTP_REFERER']);
        return;
    }*/

    // Decode edit ID
    $id = !empty($this->input->post('edit_id')) ? base64_decode($this->input->post('edit_id')) : null;

    // Make news_id nullable
    $news_id = $this->input->post('news_id');
    //$news_id = !empty($news_id) ? $news_id : null;

    // Build data array
    $data = [
        'name'                => $this->input->post('name'),
        'address'             => $this->input->post('address'),
       // 'news_id'             => $news_id,
		'news_id'             => $this->input->post('news_id'),
        'state_id'            => $this->input->post('state_id'),
        'city_id'             => $this->input->post('city_id'),

        'date_of_notice'      => !empty($this->input->post('date_of_notice')) 
                                    ? date('Y-m-d', strtotime($this->input->post('date_of_notice'))) 
                                    : null,

        'finaldate_auction'   => !empty($this->input->post('finaldate_auction')) 
                                    ? date('Y-m-d', strtotime($this->input->post('finaldate_auction'))) 
                                    : null,

        'date_of_inspection'  => !empty($this->input->post('date_of_inspection')) 
                                    ? date('Y-m-d', strtotime($this->input->post('date_of_inspection'))) 
                                    : null,

        'date_of_bid'         => !empty($this->input->post('date_of_bid')) 
                                    ? date('Y-m-d', strtotime($this->input->post('date_of_bid'))) 
                                    : null,

        'type_of_property'    => $this->input->post('type_of_property') ?? null ,
        'boundary_of_notice'  => $this->input->post('boundary_of_notice'),
        'reserved_auction_amt'=> $this->input->post('reserved_auction_amt'),
        'emd_amt'             => $this->input->post('emd_amt'),
        'increase_slab'       => $this->input->post('increase_slab'),
        'location_of_property'=> $this->input->post('location_of_property'),
        'bank_name'           => $this->input->post('bank_name'),
        'bank_acc'            => $this->input->post('bank_acc'),
        'bank_email'          => $this->input->post('bank_email'),
        'bank_possession'     => $this->input->post('bank_possession'),
        'bank_address'        => $this->input->post('bank_address'),
        'plot_no'             => $this->input->post('plot_no'),
        'khasra_no'           => $this->input->post('khasra_no'),
        'colony_name'         => $this->input->post('colony_name'),
        'tehsil'              => $this->input->post('tehsil'),
        'district'            => $this->input->post('district'),
        'town'                => $this->input->post('town'),
        'pn_status'           => $this->input->post('pn_status'),
        'delete_status'       => 1,
        'updatedatetime'      => date('Y-m-d H:i:s'),
    ];

    // Generate auction number for new record
    if (empty($id)) {
        $maxAuctionNo = $this->db->select_max('auction_no')->get('tbl_auction_notice')->row()->auction_no;
        $newAuctionNo = (!empty($maxAuctionNo) && $maxAuctionNo >= 100001) 
                        ? $maxAuctionNo + 1 
                        : 100001;
        $data['auction_no'] = $newAuctionNo;
        $data['insertdatetime'] = date('Y-m-d H:i:s');
    }

    // Load upload library once
    $this->load->library('upload');

    // Upload main PN image
    if (!empty($_FILES['pn_img']['name'])) {
        $config = [
            'upload_path'   => './allimgs/legalServices/auctionNotice/',
            'allowed_types' => 'jpg|jpeg|png|gif|webp',
            'encrypt_name'  => TRUE,
        ];

        $this->upload->initialize($config);

        if ($this->upload->do_upload('pn_img')) {
            $upload_data = $this->upload->data();
            $data['pn_img'] = $upload_data['file_name'];
            $data['path']   = base_url("allimgs/legalServices/auctionNotice/" . $upload_data['file_name']);
        } else {
            $this->session->set_flashdata('error', 'PN Image Upload Failed: ' . $this->upload->display_errors());
            redirect($_SERVER['HTTP_REFERER']);
            return;
        }
    }

    // Upload multiple full images
    $uploaded_full_imgs = [];
    if (!empty($_FILES['full_img']['name'][0])) {
        $files = $_FILES['full_img'];
        $count = count($files['name']);

        for ($i = 0; $i < $count; $i++) {
            $_FILES['file'] = [
                'name'     => $files['name'][$i],
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];

            $config = [
                'upload_path'   => './allimgs/legalServices/auctionNotice/fullimg_auction/',
                'allowed_types' => 'jpg|jpeg|png|gif|webp',
                'encrypt_name'  => TRUE,
            ];

            $this->upload->initialize($config);

            if ($this->upload->do_upload('file')) {
                $upload_data = $this->upload->data();
                $uploaded_full_imgs[] = $upload_data['file_name'];
            }
        }

        if (!empty($uploaded_full_imgs)) {
            $data['full_img'] = implode(',', $uploaded_full_imgs);
        }
    }

    // Save or Update
// Save or Update
if (!empty($id)) {

    log_message('error', 'POST edit_id: ' . $this->input->post('edit_id'));
    log_message('error', 'Decoded ID: ' . $id);

    $this->mainmodel->updatedata('tbl_auction_notice', ['id' => $id], $data);

    $this->session->set_flashdata('success', 'Data updated successfully.');

} else {

    $this->mainmodel->insertdata('tbl_auction_notice', $data);
    $this->session->set_flashdata('success', 'Data added successfully.');
}

    redirect('admin/auction/auction/');
}


	function savePublicauctiondata()
	{


		if ($this->input->post()) {
			$name = $this->input->post('name');
			$email = $this->input->post('email');
			$phone = $this->input->post('phone');
			$news_name = $this->input->post('news_name');
			$language = $this->input->post('language');
			$auction_date = $this->input->post('auction_date');
			$address = $this->input->post('address');


			// $this->form_validation->set_rules('name', 'Name', 'required');
			// $this->form_validation->set_rules('date_of_notice', 'Publish Date', 'required');
			// $this->form_validation->set_rules('finaldate_auction', 'Final Date Of Auction', 'required');
			// $this->form_validation->set_rules('state_id', 'State', 'required');
			// $this->form_validation->set_rules('cid', 'City', 'required');
			// $this->form_validation->set_rules('address', 'Address', 'required');
			// $this->form_validation->set_rules('pn_status', 'Status', 'required');
			// $this->form_validation->set_rules('boundary_of_notice', 'Boundary Of Notice', 'required');
			// $this->form_validation->set_rules('reserved_auction_amt', 'Reserved Auction Amount', 'required|regex_match[/^[0-9,]+$/]');
			// $this->form_validation->set_rules('emd_amt', 'Emd Amount', 'required|regex_match[/^[0-9,]+$/]');
			// $this->form_validation->set_rules('increase_slab', 'Increase Slab', 'required|regex_match[/^[0-9,]+$/]');
			// $this->form_validation->set_rules('location_of_property', 'Location Of Property', 'required');
			// $this->form_validation->set_rules('bank_name', 'Bank Name', 'required');
			// $this->form_validation->set_rules('bank_acc', 'Bank Account Number', 'required',"<p>");
			// $this->form_validation->set_rules('bank_email', 'Bank Email', 'required|valid_email',"<p>");
			// $this->form_validation->set_rules('bank_address', 'Bank Address', 'required',"<p>");
			// $this->form_validation->set_rules('bank_possession', 'Bank Possession', 'required',"<p>");
			// $this->form_validation->set_rules('plot_no', 'Plot Number', 'required',"<p>");
			// $this->form_validation->set_rules('khasra_no', 'Khasra Number', 'required',"<p>");
			// $this->form_validation->set_rules('colony_name', 'Colony Number', 'required',"<p>");
			// $this->form_validation->set_rules('tehsil', 'Tehsil Number', 'required',"<p>");
			// $this->form_validation->set_rules('district', 'District Number', 'required',"<p>");
			// $this->form_validation->set_rules('town', 'Town Number', 'required',"<p>");



			if (false) {
				$response['code'] = 'error_msg';
				$response['respdata'] = validation_errors(); //"Enter all required fileds !";
			} else {

				// $date_of_notice=date("Y-m-d",strtotime($date_of_notice));

				$savedata = array(
					'reporter_name' => $name,
					'email' => $email,
					'mobile_no' => $phone,
					'news_paper_name' => $news_name,
					'news_paper_type' => $language,
					'auction_notice_date' => $auction_date,
					'address_of_reporter' => $address,
				);
				// auction_property_img



				if (!empty($_FILES['tncppic']['name'])) {
					$filnename = $_FILES['tncppic']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['tncppic'] = $resss['tncppic'];

					$img = $this->fileuplod('tncppic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['tncp'] = $img;
				}

				if (!empty($_FILES['rera_approvalpic']['name'])) {
					$filnename = $_FILES['rera_approvalpic']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['rera_approvalpic'] = $resss['rera_approvalpic'];

					$img = $this->fileuplod('rera_approvalpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['rera'] = $img;
				}


				if (!empty($_FILES['builder_projectpic']['name'])) {
					$filnename = $_FILES['builder_projectpic']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['builder_projectpic'] = $resss['builder_projectpic'];

					$img = $this->fileuplod('builder_projectpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['buider_project'] = $img;
				}


				if (!empty($_FILES['building_permissionpic']['name'])) {
					$filnename = $_FILES['building_permissionpic']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['building_permissionpic'] = $resss['building_permissionpic'];

					$img = $this->fileuplod('building_permissionpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['project_permission'] = $img;
				}

				$table = "tbl_auction_update_data";
				$insert_id = $this->mainmodel->adddata($table, $savedata);

				if ($insert_id) {
					$this->session->set_flashdata('msg',"Records Added Succesfully");

				} else {
					$this->session->set_flashdata('msg',"Records Recods Not Uploaded ");
				}

			}
			$this->session->set_flashdata('response', $response);
		}

		redirect(base_url('legal/auction-notices'));
	}


	function savereraprojectupdate()
	{
		if ($this->input->post()) {
			$name = $this->input->post('name');
			$ptype = $this->input->post('ptype');
			$state_id = $this->input->post('state_id');
			$city_id = $this->input->post('city_id');
			$tehsil = $this->input->post('tehsil');
			$address = $this->input->post('address');
			// $tncp_lay_out_status = $this->input->post('tncp_lay_out');
			// $rera_approval_status = $this->input->post('rera_approval');
			// $builder_project_status = $this->input->post('builder_project_brochure');
			// $building_permission_status = $this->input->post('rera_approval');
			$declaration = $this->input->post('declaration');


			// $this->form_validation->set_rules('name', 'Name', 'required');
			// $this->form_validation->set_rules('date_of_notice', 'Publish Date', 'required');
			// $this->form_validation->set_rules('finaldate_auction', 'Final Date Of Auction', 'required');
			// $this->form_validation->set_rules('state_id', 'State', 'required');
			// $this->form_validation->set_rules('cid', 'City', 'required');
			// $this->form_validation->set_rules('address', 'Address', 'required');
			// $this->form_validation->set_rules('pn_status', 'Status', 'required');
			// $this->form_validation->set_rules('boundary_of_notice', 'Boundary Of Notice', 'required');
			// $this->form_validation->set_rules('reserved_auction_amt', 'Reserved Auction Amount', 'required|regex_match[/^[0-9,]+$/]');
			// $this->form_validation->set_rules('emd_amt', 'Emd Amount', 'required|regex_match[/^[0-9,]+$/]');
			// $this->form_validation->set_rules('increase_slab', 'Increase Slab', 'required|regex_match[/^[0-9,]+$/]');
			// $this->form_validation->set_rules('location_of_property', 'Location Of Property', 'required');
			// $this->form_validation->set_rules('bank_name', 'Bank Name', 'required');
			// $this->form_validation->set_rules('bank_acc', 'Bank Account Number', 'required',"<p>");
			// $this->form_validation->set_rules('bank_email', 'Bank Email', 'required|valid_email',"<p>");
			// $this->form_validation->set_rules('bank_address', 'Bank Address', 'required',"<p>");
			// $this->form_validation->set_rules('bank_possession', 'Bank Possession', 'required',"<p>");
			// $this->form_validation->set_rules('plot_no', 'Plot Number', 'required',"<p>");
			// $this->form_validation->set_rules('khasra_no', 'Khasra Number', 'required',"<p>");
			// $this->form_validation->set_rules('colony_name', 'Colony Number', 'required',"<p>");
			// $this->form_validation->set_rules('tehsil', 'Tehsil Number', 'required',"<p>");
			// $this->form_validation->set_rules('district', 'District Number', 'required',"<p>");
			// $this->form_validation->set_rules('town', 'Town Number', 'required',"<p>");

			// $r = $this->form_validation->run();

			if (false) {
				$response['code'] = 'error_msg';
				$response['respdata'] = validation_errors(); //"Enter all required fileds !";
			} else {

				// $date_of_notice=date("Y-m-d",strtotime($date_of_notice));

				$savedata = array(
					'name' => $name,
					'city_id' => $city_id,
					'state_id' => $state_id,
					'address' => $address,
					'tehsil' => $tehsil,
					'declaration' => $declaration,
					'type_page' => $ptype,
				);

				// "builder_project_status" => $builder_project_status,
				// "building_permission_status" => $building_permission_status,
				// 'tncp_lay_out_status' => $tncp_lay_out_status,
				// 'rera_approval_status' => $rera_approval_status,

				// "rera_approval" => $rera_approval,
				// 	"builder_project" => $builder_project,
				// 	"building_permission" => $building_permission,




				// for tncp
				if (!empty($_FILES['tncppic']['name'])) {
					$filnename = $_FILES['tncppic']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['tncppic'] = $resss['tncppic'];

					$img = $this->fileuplod('tncppic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['tncp_lay_out'] = $img;
				}

				// for  rera_approvalpic 
				if (!empty($_FILES['rera_approvalpic']['name'])) {
					$filnename = $_FILES['rera_approvalpic']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['rera_approvalpic'] = $resss['rera_approvalpic'];

					$img = $this->fileuplod('rera_approvalpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['rera_approval'] = $img;
				}

				// for  builder_project_brochure 
				if (!empty($_FILES['builder_projectpic']['name'])) {
					$filnename = $_FILES['builder_projectpic']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['builder_projectpic'] = $resss['builder_projectpic'];

					$img = $this->fileuplod('builder_projectpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['builder_project'] = $img;
				}

				// for  building_permissionpic 
				if (!empty($_FILES['building_permissionpic']['name'])) {
					$filnename = $_FILES['building_permissionpic']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['building_permissionpic'] = $resss['building_permissionpic'];

					$img = $this->fileuplod('building_permissionpic', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['building_permission'] = $img;
				}

				$table = "tbl_rera_project_updation";
				$insert_id = $this->mainmodel->adddata($table, $savedata);

				if ($insert_id) {

					if($ptype==2){
						$this->session->set_flashdata('msg', 'Record added successfully');
						redirect(base_url('legal/rera-approved-projects'));
					}else{
						$this->session->set_flashdata('msg', 'Record added successfully');
						redirect(base_url('legal/tncp-approved-projects'));
						
					}
					$this->session->set_flashdata('msg', 'Record added successfully');

					$response['code'] = 'suc_msg';
					$response['respdata'] = "Record added successfully";



				} else {
					$this->session->set_flashdata('msg', 'Record not added');

					$response['code'] = 'error_msg';
					$response['respdata'] = "Record did not add";
				}

			}
			$this->session->set_flashdata('response', $response);
		}

		redirect(base_url('legal/auction-notices'));
	}



function save_enquiry()
{


	echo "ok";
	die;
	if ($this->input->post()) {
		$name = $this->input->post('name');
		$mobile = $this->input->post('mobile');
		$email = $this->input->post('email');
		$location = $this->input->post('location');
		$otp = $this->input->post('otp');
	

		// $this->form_validation->set_rules('name', 'Name', 'required');
		// $this->form_validation->set_rules('date_of_notice', 'Publish Date', 'required');
		// $this->form_validation->set_rules('finaldate_auction', 'Final Date Of Auction', 'required');
		// $this->form_validation->set_rules('state_id', 'State', 'required');
		// $this->form_validation->set_rules('cid', 'City', 'required');
		// $this->form_validation->set_rules('address', 'Address', 'required');
		// $this->form_validation->set_rules('pn_status', 'Status', 'required');
		// $this->form_validation->set_rules('boundary_of_notice', 'Boundary Of Notice', 'required');
		// $this->form_validation->set_rules('reserved_auction_amt', 'Reserved Auction Amount', 'required|regex_match[/^[0-9,]+$/]');
		// $this->form_validation->set_rules('emd_amt', 'Emd Amount', 'required|regex_match[/^[0-9,]+$/]');
		// $this->form_validation->set_rules('increase_slab', 'Increase Slab', 'required|regex_match[/^[0-9,]+$/]');
		// $this->form_validation->set_rules('location_of_property', 'Location Of Property', 'required');
		// $this->form_validation->set_rules('bank_name', 'Bank Name', 'required');
		// $this->form_validation->set_rules('bank_acc', 'Bank Account Number', 'required',"<p>");
		// $this->form_validation->set_rules('bank_email', 'Bank Email', 'required|valid_email',"<p>");
		// $this->form_validation->set_rules('bank_address', 'Bank Address', 'required',"<p>");
		// $this->form_validation->set_rules('bank_possession', 'Bank Possession', 'required',"<p>");
		// $this->form_validation->set_rules('plot_no', 'Plot Number', 'required',"<p>");
		// $this->form_validation->set_rules('khasra_no', 'Khasra Number', 'required',"<p>");
		// $this->form_validation->set_rules('colony_name', 'Colony Number', 'required',"<p>");
		// $this->form_validation->set_rules('tehsil', 'Tehsil Number', 'required',"<p>");
		// $this->form_validation->set_rules('district', 'District Number', 'required',"<p>");
		// $this->form_validation->set_rules('town', 'Town Number', 'required',"<p>");

		// $r = $this->form_validation->run();

		if (false) {
			$response['code'] = 'error_msg';
			$response['respdata'] = validation_errors(); //"Enter all required fileds !";
		} else {

			// $date_of_notice=date("Y-m-d",strtotime($date_of_notice));

			$savedata = array(
				'name' => $name,
				'mobile' => $mobile,
				'email' => $email,
				'location' => $location,
			);

	
			$table = "tbl_enquiry_dialog";
			$insert_id = $this->mainmodel->adddata("tbl_enquiry_dialog", $savedata);

			if ($insert_id) {
				$response['code'] = 'suc_msg';
				$response['respdata'] = "Record added successfully";
			} else {
				$response['code'] = 'error_msg';
				$response['respdata'] = "Record did not add";
			}
		}
		$this->session->set_flashdata('response', $response);
	}
	redirect(base_url('welcome/search_property_consultant') );
}


	function save_public_news_updatedata_form()
	{
		echo "ok";

		if ($this->input->post()) {
			$name = $this->input->post('name');
			$email = $this->input->post('email');
			$mobile = $this->input->post('phone');
			$plot_no = $this->input->post('plot_no');
			$state_id = $this->input->post('state_id');
			$news_paper_name = $this->input->post('news_paper_name');
			$coloy_name = $this->input->post('coloy_name');
			$city_id = $this->input->post('city_id');
			$tehsil = $this->input->post('tehsil');
			$news_publication_date = $this->input->post('news_publication_date');
			$proparty_address = $this->input->post('proparty_address');
			$address = $this->input->post('address');
			$declaration = $this->input->post('declaration');

			// status
			$proparty_dispute_status = $this->input->post('disputecheck');
			$document_loss_and_found_status = $this->input->post('doc_loss_check');
			$property_mortgaged_notice_status = $this->input->post('proparty_mortgaged_notice_check');
			$property_possession_notice_status = $this->input->post('proparty_possion_notice_check');
			$forged_fake_documents_notice_status = $this->input->post('forget_and_fake_doc_check');
			$power_of_attorney_notice_status = $this->input->post('power_of_attorny_notice_check');
			$court_notice_status = $this->input->post('court_notice_check');
			$property_purchase_notice_status = $this->input->post('property_purchase_notice_check');
			$nomination_notice_status = $this->input->post('nomination_check');
			$other_notice_status = $this->input->post('other_check');

			// photo
			// $mobile = $this->input->post('disputecheck');
			// $plot_no = $this->input->post('doc_loss_photo');
			// $state_id = $this->input->post('proparty_mortgaged_notice_photo');
			// $news_paper_name = $this->input->post('proparty_possion_notice_photo');
			// $coloy_name = $this->input->post('forget_and_fake_doc_photo');
			// $city_id = $this->input->post('power_of_attorny_notice_photo');
			// $tehsil = $this->input->post('court_notice_photo');
			// $news_publication_date = $this->input->post('proparty_purchase_photo');
			// $proparty_address = $this->input->post('nomination_photo');
			// $address = $this->input->post('other_photo');


			



			// $this->form_validation->set_rules('name', 'Name', 'required');
			// $this->form_validation->set_rules('date_of_notice', 'Publish Date', 'required');
			// $this->form_validation->set_rules('finaldate_auction', 'Final Date Of Auction', 'required');
			// $this->form_validation->set_rules('state_id', 'State', 'required');
			// $this->form_validation->set_rules('cid', 'City', 'required');
			// $this->form_validation->set_rules('address', 'Address', 'required');
			// $this->form_validation->set_rules('pn_status', 'Status', 'required');
			// $this->form_validation->set_rules('boundary_of_notice', 'Boundary Of Notice', 'required');
			// $this->form_validation->set_rules('reserved_auction_amt', 'Reserved Auction Amount', 'required|regex_match[/^[0-9,]+$/]');
			// $this->form_validation->set_rules('emd_amt', 'Emd Amount', 'required|regex_match[/^[0-9,]+$/]');
			// $this->form_validation->set_rules('increase_slab', 'Increase Slab', 'required|regex_match[/^[0-9,]+$/]');
			// $this->form_validation->set_rules('location_of_property', 'Location Of Property', 'required');
			// $this->form_validation->set_rules('bank_name', 'Bank Name', 'required');
			// $this->form_validation->set_rules('bank_acc', 'Bank Account Number', 'required',"<p>");
			// $this->form_validation->set_rules('bank_email', 'Bank Email', 'required|valid_email',"<p>");
			// $this->form_validation->set_rules('bank_address', 'Bank Address', 'required',"<p>");
			// $this->form_validation->set_rules('bank_possession', 'Bank Possession', 'required',"<p>");
			// $this->form_validation->set_rules('plot_no', 'Plot Number', 'required',"<p>");
			// $this->form_validation->set_rules('khasra_no', 'Khasra Number', 'required',"<p>");
			// $this->form_validation->set_rules('colony_name', 'Colony Number', 'required',"<p>");
			// $this->form_validation->set_rules('tehsil', 'Tehsil Number', 'required',"<p>");
			// $this->form_validation->set_rules('district', 'District Number', 'required',"<p>");
			// $this->form_validation->set_rules('town', 'Town Number', 'required',"<p>");

			// $r = $this->form_validation->run();

			if (false) {
				$response['code'] = 'error_msg';
				$response['respdata'] = validation_errors(); //"Enter all required fileds !";
			} else {

				// $date_of_notice=date("Y-m-d",strtotime($date_of_notice));

				$savedata = array(
					'name' => $name,
					'mobile' => $mobile,
					'newspaper_publocation_date' => $news_publication_date,
					'email' => $email,
					'news_paper_name' => $news_paper_name,
					"plot_no" => $plot_no,
					"colony_name" => $coloy_name,
					'tehsil' => $tehsil,
					'address_of_property_under_notice' => $proparty_address,
					// 'proparty_dispute_status' => $proparty_dispute_status,
					// 'document_loss_and_found_status' => $document_loss_and_found_status,
					// 'property_mortgaged_notice_status' => $property_mortgaged_notice_status,
					// 'property_possession_notice_status' => $property_possession_notice_status,
					// "forged_fake_documents_notice_status" => $forged_fake_documents_notice_status,
					// "power_of_attorney_notice_status" => $power_of_attorney_notice_status,
					// 'court_notice_status' => $court_notice_status,
					// 'property_purchase_notice_status' => $property_purchase_notice_status,
					// 'nomination_notice_status'=>$nomination_notice_status,
					// 'other_notice_status'=>$other_notice_status,
				);

				print_r($savedata);
				// 'town' => $city_id,
				// 	'state_id' => $declaration,

				// "rera_approval" => $rera_approval,
				// 	"builder_project" => $builder_project,
				// 	"building_permission" => $building_permission,




				// for tncp1
				if (!empty($_FILES['dispute_photo']['name'])) {
					$filnename = $_FILES['dispute_photo']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['dispute_photo'] = $resss['dispute_photo'];

					$img = $this->fileuplod('dispute_photo', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['proparty_dispute_photo'] = $img;
				}

				// for  rera_approvalpic 2
				if (!empty($_FILES['doc_loss_photo']['name'])) {
					$filnename = $_FILES['doc_loss_photo']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['doc_loss_photo'] = $resss['doc_loss_photo'];

					$img = $this->fileuplod('doc_loss_photo', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['document_loss_and_found_photo'] = $img;
				}


				// for  builder_project_brochure 3
				if (!empty($_FILES['proparty_mortgaged_notice_photo']['name'])) {
					$filnename = $_FILES['proparty_mortgaged_notice_photo']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['proparty_mortgaged_notice_photo'] = $resss['proparty_mortgaged_notice_photo'];

					$img = $this->fileuplod('proparty_mortgaged_notice_photo', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['property_mortgaged_notice_photo'] = $img;
				}


				// for  building_permissionpic 4
				if (!empty($_FILES['proparty_possion_notice_photo']['name'])) {
					$filnename = $_FILES['proparty_possion_notice_photo']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['proparty_possion_notice_photo'] = $resss['proparty_possion_notice_photo'];

					$img = $this->fileuplod('proparty_possion_notice_photo', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['property_possession_notice_photo'] = $img;
				}



				// for tncp 5
				if (!empty($_FILES['forget_and_fake_doc_photo']['name'])) {
					$filnename = $_FILES['forget_and_fake_doc_photo']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['forget_and_fake_doc_photo'] = $resss['forget_and_fake_doc_photo'];

					$img = $this->fileuplod('forget_and_fake_doc_photo', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['forged_fake_documents_notice_photo'] = $img;
				}

				// for  rera_approvalpic 6
				if (!empty($_FILES['power_of_attorny_notice_photo']['name'])) {
					$filnename = $_FILES['power_of_attorny_notice_photo']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['power_of_attorny_notice_photo'] = $resss['power_of_attorny_notice_photo'];

					$img = $this->fileuplod('power_of_attorny_notice_photo', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['power_of_attorney_notice_photo'] = $img;
				}


				// for  builder_project_brochure 7
				if (!empty($_FILES['court_notice_photo']['name'])) {
					$filnename = $_FILES['court_notice_photo']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['court_notice_photo'] = $resss['court_notice_photo'];

					$img = $this->fileuplod('court_notice_photo', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['court_notice_photo'] = $img;
				}


				// for  building_permissionpic 8
				if (!empty($_FILES['proparty_purchase_photo']['name'])) {
					$filnename = $_FILES['proparty_purchase_photo']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['proparty_purchase_photo'] = $resss['proparty_purchase_photo'];

					$img = $this->fileuplod('proparty_purchase_photo', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['property_purchase_notice_photo'] = $img;
				}


				if (!empty($_FILES['nomination_photo']['name'])) {
					$filnename = $_FILES['nomination_photo']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['nomination_photo'] = $resss['nomination_photo'];

					$img = $this->fileuplod('nomination_photo', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['nomination_notice_photo'] = $img;
				}


				if (!empty($_FILES['other_photo']['name'])) {
					$filnename = $_FILES['other_photo']['tmp_name'];
					$slug = rand();
					$resss = \Cloudinary\Uploader::upload($filnename, array("folder" => "proclee/"));
					$data['other_photo'] = $resss['other_photo'];

					$img = $this->fileuplod('other_photo', array('upload_path' => './allimgs/home_images/blog/', 'allowed_types' => 'gif|jpg|png|jpeg|pdf', 'max_size' => '50000'));
					$savedata['other_notice_photo'] = $img;
				}



				print_r($savedata);


				$table = "tbl_public_notice_update_data";
				$insert_id = $this->mainmodel->adddata('tbl_public_notice_update_data', $savedata);

				if ($insert_id) {
					$response['code'] = 'suc_msg';
					$response['respdata'] = "Record added successfully";

				} else {
					$response['code'] = 'error_msg';
					$response['respdata'] = "Record did not add";
				}

			}
			$this->session->set_flashdata('response', $response);
		}

		redirect(base_url('legal/auction-notices'));
	}

	function deletePublicauction($id)
	{
		$id = base64_decode($id);
		$whe = array("id" => $id);
		$savedata = array('delete_status' => 2);
		$update_id = $this->mainmodel->updatedata("tbl_auction_notice", $whe, $savedata);
		if ($update_id) {
			$response['code'] = 'suc_msg';
			$response['status'] = 200;
			$response['respdata'] = "Record deleted successfully";
		} else {
			$response['code'] = 'error_msg';
			$response['status'] = 400;
			$response['respdata'] = "Record did not delete ";
		}
		$this->session->set_flashdata('response', $response);
		echo json_encode($response);
	}

	function statusUpdatePublicauction($id)
	{
		$data_id = base64_decode($id);
		$status = $this->input->get('status');
		$tabl = "tbl_auction_notice";

		$whe = array("id" => $data_id);
		$savedata = array('pn_status' => $status);
		$update_id = $this->mainmodel->updatedata($tabl, $whe, $savedata);
		if ($update_id) {
			$response['code'] = 'suc_msg';
			$response['status'] = 200;
			$response['respdata'] = "Record update successfully";
		} else {
			$response['code'] = 'error_msg';
			$response['status'] = 400;
			$response['respdata'] = "Record did not update ";
		}
		$this->session->set_flashdata('response', $response);
		echo json_encode($response);
	}

	function updateOrder($type)
	{
		$tr_id = $this->input->get('tr_id');
		$s_order = $this->input->get('s_order');
		$i = 0;

		if (!empty($tr_id)) {
			$tr_ids = explode(",", $tr_id);
			$s_orders = explode(",", $s_order);
			foreach ($tr_ids as $id) {
				$data_id = base64_decode($id);
				$s_order = $s_orders[$i];
				if ($type == 1) {
					$tabl = "tbl_legal_service_data";
				} else if ($type == 2) {
					$tabl = "tbl_legal_service_cat";
				} else if ($type == 3) {
					$tabl = "tbl_legal_testimonial";
				}
				//echo $tabl."==".$data_id."<br>";
				$whe = array("d_id" => $data_id);
				$savedata = array('s_order' => $s_order);
				$update_id = $this->mainmodel->updatedata($tabl, $whe, $savedata);
				if ($update_id) {
					$response['code'] = 'suc_msg';
					$response['status'] = 200;
					$response['respdata'] = "Record sorted successfully";
				} else {
					$response['code'] = 'error_msg';
					$response['status'] = 400;
					$response['respdata'] = "Record did not sorted ";
				}
				$i++;
			}
		} else {
			$response['code'] = 'error_msg';
			$response['status'] = 400;
			$response['respdata'] = "Record did not sorted ";
		}
		//$this->session->set_flashdata('response',$response);
		echo json_encode($response);

	}

	function newspaper()
	{
		$con = array("nt_status" => 1);
		$data['results'] = $this->mainmodel->getdata("tbl_newspaper", $con);
		$data['action_heading'] = "Add";
		$data['end_dt'] = date("d-M-Y");
		$data['del_url'] = admin_url() . "auction/deleteNewspaper/";
		$this->load->view('superadmin/auction/newspaper', $data);
	}

	function EditNewsPaper()
	{
		$data['action_heading'] = "Add";
		if ($this->input->get('edit_id')) {
			$edit_id = $this->input->get('edit_id');
			$news_id = base64_decode($edit_id);
			$con = array("news_id" => $news_id);
			$row = $this->mainmodel->gettablerow("tbl_newspaper", $con);
			if (!empty($row)) {
				$data['row'] = $row;
				$data['action_heading'] = "Edit";
			} else {
				$response = array('code' => 'error_msg', "respdata" => 'Invaild Request');
				$this->session->set_flashdata('response', $response);
			}
		} else {
			$response = array('code' => 'error_msg', "respdata" => 'Invaild Request');
			$this->session->set_flashdata('response', $response);
		}
		$data['del_url'] = admin_url() . "auction/deleteNewspaper/";
		$con = array("nt_status" => 1);
		$data['results'] = $this->mainmodel->getdata("tbl_newspaper", $con);
		$this->load->view('superadmin/auction/newspaper', $data);
	}

	function saveNewsPaper()
	{
		if ($this->input->post('name')) {
			$name = $this->input->post('name');
			$this->form_validation->set_rules('name', 'Name', 'required');
			if ($this->form_validation->run() == FALSE) {
				$response['code'] = 'error_msg';
				$response['respdata'] = "Enter all required fileds !";
			} else {
				$savedata = array('name' => $name);
				if ($this->input->post('news_id')) {
					$news_id = base64_decode($this->input->post('news_id'));
					if (!empty($news_id)) {
						$whe = array("news_id" => $news_id);
						$update_id = $this->mainmodel->updatedata("tbl_newspaper", $whe, $savedata);
						if ($update_id) {
							$response['code'] = 'suc_msg';
							$response['respdata'] = "Record updated successfully";
						}
					} else {
						$response['code'] = 'error_msg';
						$response['respdata'] = "Invaild Request";
					}
				} else {
					$insert_id = $this->mainmodel->adddata("tbl_newspaper", $savedata);
					if ($insert_id) {
						$response['code'] = 'suc_msg';
						$response['respdata'] = "Record added successfully";
					} else {
						$response['code'] = 'error_msg';
						$response['respdata'] = "Record did not add";
					}
				}
			}
			$this->session->set_flashdata('response', $response);
		}
		redirect(admin_url() . 'auction/newspaper');
	}

	function deleteNewspaper($id)
	{
		$news_id = base64_decode($id);
		$whe = array("news_id" => $news_id);
		$savedata = array('nt_status' => 2);
		$update_id = $this->mainmodel->updatedata("tbl_newspaper", $whe, $savedata);
		if ($update_id) {
			$response['code'] = 'suc_msg';
			$response['status'] = 200;
			$response['respdata'] = "Record deleted successfully";
		} else {
			$response['code'] = 'error_msg';
			$response['status'] = 400;
			$response['respdata'] = "Record did not delete ";
		}
		$this->session->set_flashdata('response', $response);
		echo json_encode($response);
	}


/**************************18-02-2025 *********************************************/
	function payment_service(){
    $con=array("cat_id"=>PUBLIC_NOTICE_ID);
    $service_data = [
        'category_id' => '8',
        'status'=>'1',
        'payment_status'=>'1'
    ];

    $data['results'] = $this->Mainmodel->getdata('tbl_service_payment', $service_data);	
		// $data['del_url']=admin_url()."notice/payment_service/";
		$this->load->view('superadmin/auction/manage_payment',$data);    
	}

	public function service_detail()
	{
	    // Check if pn_id is provided
	    if ($this->input->get('pn_id')) {
	        $pn_id = $this->input->get('pn_id');

	        // Fetch the details using your model
	        $row = $this->mainmodel->getPublicauctionById($pn_id);
	        
	        if ($row) {
	            // Fetch state and city details using their IDs
	            $state = $this->mainmodel->gettablerow('tbl_state', array('st_id' => $row->state_id));
	            $city = $this->mainmodel->gettablerow('tbl_city', array('cid' => $row->city_id));
	            
	            // Format the date
	            $public_date = date('d-m-Y', strtotime($row->date_of_notice));
	            $final_date = date('d-m-Y', strtotime($row->finaldate_auction));
	            
	            // Generate the table rows as HTML
	            $tableRows = "";
	            $tableRows .= "<tr><th>Name</th><td>{$row->name}</td></tr>";
	            $tableRows .= "<tr><th>Plot No</th><td>" . ($row->plot_no ? $row->plot_no : 'Not mentioned') . "</td></tr>";
	            $tableRows .= "<tr><th>Khasra No</th><td>{$row->khasra_no}</td></tr>";
	            $tableRows .= "<tr><th>Colony Name</th><td>{$row->colony_name}</td></tr>";
	            $tableRows .= "<tr><th>Town</th><td>{$row->town}</td></tr>";
	            $tableRows .= "<tr><th>Tehsil</th><td>{$row->tehsil}</td></tr>";
	            $tableRows .= "<tr><th>District</th><td>{$row->district}</td></tr>";
	            $tableRows .= "<tr><th>Location of Property</th><td>{$row->location_of_property}</td></tr>";
	            $tableRows .= "<tr><th>Boundary of Notice</th><td>{$row->boundary_of_notice}</td></tr>";
	            $tableRows .= "<tr><th>Reserved Auction Amount</th><td>{$row->reserved_auction_amt}</td></tr>";
	            $tableRows .= "<tr><th>EMD Amount</th><td>{$row->emd_amt}</td></tr>";
	            $tableRows .= "<tr><th>Increase Slab</th><td>{$row->increase_slab}</td></tr>";
	            $tableRows .= "<tr><th>Bank Name</th><td>{$row->bank_name}</td></tr>";
	            $tableRows .= "<tr><th>Bank Account</th><td>" . ($row->bank_acc ? $row->bank_acc : 'Not mentioned') . "</td></tr>";
	            $tableRows .= "<tr><th>Bank Email</th><td>" . ($row->bank_email ? $row->bank_email : 'Not mentioned') . "</td></tr>";
	            $tableRows .= "<tr><th>Bank Possession</th><td>" . ($row->bank_possession ? $row->bank_possession : 'Not mentioned') . "</td></tr>";
	            $tableRows .= "<tr><th>Bank Address</th><td>{$row->bank_address}</td></tr>";
	            $tableRows .= "<tr><th>Final Auction Date</th><td>{$final_date}</td></tr>";
	            $tableRows .= "<tr><th>Status</th><td>" . ($row->pn_status == 1 ? 'Active' : 'Inactive') . "</td></tr>";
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
    $result = $this->Mainmodel->deletedata('tbl_auction_notice', ['id' => $id]);

    if ($result) {
        echo json_encode(['status' => 'success', 'message' => 'Record deleted successfully.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to delete record.']);
    }
}
}